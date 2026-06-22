<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;
use ZipArchive;

class StudentPhotoImportController extends Controller
{
    private const SESSION_KEY = 'student_photo_import';
    private const PREVIEW_ROOT = 'students/photo-import-previews';
    private const FINAL_DIRECTORY = 'students/photos';
    private const MAX_IMAGE_BYTES = 10_485_760;
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];
    private const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp'];

    public function index(): View
    {
        return view('admin.students.photos.import.index', [
            'schoolAvailable' => (bool) $this->schoolId(),
            'allowedExtensions' => self::ALLOWED_EXTENSIONS,
            'maxUploadMb' => 100,
        ]);
    }

    public function preview(Request $request): View|RedirectResponse
    {
        if (! $this->schoolId()) {
            return back()->with('error', 'Bulk photo upload needs an admin account with an assigned school.');
        }

        $request->validate([
            'photos_zip' => ['required', 'file', 'mimes:zip', 'max:102400'],
        ]);

        if (! class_exists(ZipArchive::class)) {
            return back()->with('error', 'ZIP support is not enabled on this server.');
        }

        $this->cleanupPreviousPreview($request);

        $token = (string) Str::uuid();
        $tempDirectory = self::PREVIEW_ROOT . '/' . $token;
        $zip = new ZipArchive();
        $zipPath = $request->file('photos_zip')->getRealPath();

        if ($zip->open($zipPath) !== true) {
            throw ValidationException::withMessages([
                'photos_zip' => 'The uploaded file could not be opened as a valid ZIP archive.',
            ]);
        }

        [$studentsByAdmission, $studentsByPhoto] = $this->studentLookupMaps();
        $rows = [];
        $seenFilenames = [];
        $matchedStudentIds = [];
        $summary = $this->emptySummary();

        for ($index = 0; $index < $zip->numFiles; $index++) {
            $entryName = $zip->getNameIndex($index);

            if (! is_string($entryName) || $entryName === '' || str_ends_with($entryName, '/')) {
                continue;
            }

            $summary['total_photos_found']++;
            $originalFilename = basename(str_replace('\\', '/', $entryName));
            $sanitizedFilename = $this->sanitizeFilename($originalFilename);
            $extension = $this->extension($sanitizedFilename);
            $filenameKey = $this->normalizedFilenameKey($sanitizedFilename);

            if ($sanitizedFilename === '' || $extension === '') {
                $rows[] = $this->invalidRow($originalFilename ?: $entryName, 'Missing photo filename.');
                $summary['invalid_files']++;
                continue;
            }

            if (isset($seenFilenames[$filenameKey])) {
                $rows[] = $this->invalidRow($sanitizedFilename, 'Duplicate photo filename.');
                $summary['invalid_files']++;
                continue;
            }

            $seenFilenames[$filenameKey] = true;

            if (! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
                $rows[] = $this->invalidRow($sanitizedFilename, 'Invalid image extension.');
                $summary['invalid_files']++;
                continue;
            }

            $contents = $zip->getFromIndex($index);

            if (! is_string($contents) || $contents === '') {
                $rows[] = $this->invalidRow($sanitizedFilename, 'Unable to read image from ZIP.');
                $summary['invalid_files']++;
                continue;
            }

            if (strlen($contents) > self::MAX_IMAGE_BYTES) {
                $rows[] = $this->invalidRow($sanitizedFilename, 'Image is larger than 10 MB.');
                $summary['invalid_files']++;
                continue;
            }

            $imageInfo = @getimagesizefromstring($contents);
            $mime = is_array($imageInfo) ? (string) ($imageInfo['mime'] ?? '') : '';

            if (! $imageInfo || ! in_array($mime, self::ALLOWED_MIMES, true) || ! $this->mimeMatchesExtension($mime, $extension)) {
                $rows[] = $this->invalidRow($sanitizedFilename, 'Invalid image file.');
                $summary['invalid_files']++;
                continue;
            }

            $summary['valid_image_files']++;

            $tempPath = $tempDirectory . '/' . str_pad((string) count($rows), 4, '0', STR_PAD_LEFT) . '-' . $sanitizedFilename;

            if (! Storage::disk('public')->put($tempPath, $contents)) {
                $rows[] = $this->invalidRow($sanitizedFilename, 'Failed to store preview image.');
                $summary['invalid_files']++;
                continue;
            }

            [$student, $matchMethod] = $this->matchStudent($sanitizedFilename, $studentsByAdmission, $studentsByPhoto);

            if (! $student) {
                $summary['unmatched_photos']++;
                $rows[] = $this->unmatchedRow(
                    filename: $sanitizedFilename,
                    tempPath: $tempPath,
                    reason: 'No student found with admission_number ' . pathinfo($sanitizedFilename, PATHINFO_FILENAME) . ' or stored profile photo filename.'
                );
                continue;
            }

            if (isset($matchedStudentIds[$student->id])) {
                $summary['unmatched_photos']++;
                $rows[] = $this->unmatchedRow(
                    filename: $sanitizedFilename,
                    tempPath: $tempPath,
                    reason: 'Another photo in this ZIP already matches admission number ' . $student->admission_number . '.',
                    student: $student,
                    matchMethod: $matchMethod
                );
                continue;
            }

            $matchedStudentIds[$student->id] = true;
            $summary['matched_students']++;
            $rows[] = $this->matchedRow($sanitizedFilename, $tempPath, $extension, $student, $matchMethod);
        }

        $zip->close();

        if ($summary['total_photos_found'] === 0) {
            Storage::disk('public')->deleteDirectory($tempDirectory);

            return back()->with('error', 'The ZIP file is empty or only contains folders.');
        }

        $reportRows = $this->reportRowsFromPreview($rows);

        $request->session()->put(self::SESSION_KEY, [
            'token' => $token,
            'temp_directory' => $tempDirectory,
            'rows' => $rows,
            'summary' => $summary,
            'report_rows' => $reportRows,
        ]);

        return view('admin.students.photos.import.preview', [
            'rows' => $rows,
            'summary' => $summary,
            'token' => $token,
            'reportRowsCount' => count($reportRows),
        ]);
    }

    public function confirm(Request $request): View|RedirectResponse
    {
        if (! $this->schoolId()) {
            return redirect()->route('admin.students.photos.import.index')
                ->with('error', 'Bulk photo upload needs an admin account with an assigned school.');
        }

        $request->validate([
            'upload_token' => ['required', 'string'],
        ]);

        $batch = $request->session()->get(self::SESSION_KEY);

        if (! $batch || ! hash_equals((string) ($batch['token'] ?? ''), (string) $request->input('upload_token'))) {
            return redirect()->route('admin.students.photos.import.index')
                ->with('error', 'The photo upload preview expired. Please upload the ZIP again.');
        }

        $rows = $batch['rows'] ?? [];
        $summary = array_merge($this->emptySummary(), $batch['summary'] ?? []);
        $reportRows = $batch['report_rows'] ?? [];

        foreach ($rows as $row) {
            if (($row['status'] ?? '') !== 'matched') {
                continue;
            }

            try {
                $student = Student::where('school_id', $this->schoolId())->find($row['student_id']);

                if (! $student) {
                    throw new \RuntimeException('Matched student no longer exists.');
                }

                $tempPath = (string) ($row['temp_path'] ?? '');

                if ($tempPath === '' || ! Storage::disk('public')->exists($tempPath)) {
                    throw new \RuntimeException('Preview image is no longer available.');
                }

                $contents = Storage::disk('public')->get($tempPath);
                $finalPath = self::FINAL_DIRECTORY . '/' . $this->finalFilename($student, (string) $row['extension']);

                if (! Storage::disk('public')->put($finalPath, $contents)) {
                    throw new \RuntimeException('Failed to save photo to storage.');
                }

                $oldPath = $student->photo;
                $student->update(['photo' => $finalPath]);
                $this->deletePreviousPhoto($oldPath, $finalPath, $student->id);

                $summary['updated_photos']++;
            } catch (Throwable $exception) {
                $summary['failed_uploads']++;
                $reportRows[] = [
                    $row['filename'] ?? 'unknown',
                    $exception->getMessage() ?: 'Failed to save file.',
                ];
            }
        }

        if (! empty($batch['temp_directory'])) {
            Storage::disk('public')->deleteDirectory($batch['temp_directory']);
        }

        $request->session()->put(self::SESSION_KEY, [
            'token' => $batch['token'],
            'temp_directory' => null,
            'rows' => [],
            'summary' => $summary,
            'report_rows' => $reportRows,
        ]);
        $request->session()->flash('success', 'Bulk photo upload completed successfully.');

        return view('admin.students.photos.import.summary', [
            'summary' => $summary,
            'reportRowsCount' => count($reportRows),
        ]);
    }

    public function downloadReport(Request $request): StreamedResponse|RedirectResponse
    {
        $reportRows = $request->session()->get(self::SESSION_KEY . '.report_rows', []);

        if (empty($reportRows)) {
            return redirect()->route('admin.students.photos.import.index')
                ->with('success', 'There are no unmatched or failed photo rows to download.');
        }

        return $this->streamCsv('student_photo_upload_report.csv', ['photo_filename', 'reason'], $reportRows);
    }

    private function studentLookupMaps(): array
    {
        $students = Student::with(['class', 'section'])
            ->where('school_id', $this->schoolId())
            ->get();

        $studentsByAdmission = $students->keyBy(fn (Student $student) => $this->normalizedIdentityKey($student->admission_number));
        $photoKeyCounts = [];

        foreach ($students as $student) {
            if (! $student->photo) {
                continue;
            }

            $key = $this->normalizedStoredPhotoKey($student->photo);
            $photoKeyCounts[$key] = ($photoKeyCounts[$key] ?? 0) + 1;
        }

        $studentsByPhoto = [];

        foreach ($students as $student) {
            if (! $student->photo) {
                continue;
            }

            $key = $this->normalizedStoredPhotoKey($student->photo);

            if (($photoKeyCounts[$key] ?? 0) === 1) {
                $studentsByPhoto[$key] = $student;
            }
        }

        return [$studentsByAdmission, collect($studentsByPhoto)];
    }

    private function matchStudent(string $filename, $studentsByAdmission, $studentsByPhoto): array
    {
        $baseName = pathinfo($filename, PATHINFO_FILENAME);
        $student = $studentsByAdmission->get($this->normalizedIdentityKey($baseName));

        if ($student) {
            return [$student, 'admission_number'];
        }

        $student = $studentsByPhoto->get($this->normalizedStoredPhotoKey($filename));

        return [$student, $student ? 'profile_photo' : null];
    }

    private function matchedRow(string $filename, string $tempPath, string $extension, Student $student, string $matchMethod): array
    {
        return [
            'filename' => $filename,
            'extension' => $extension,
            'temp_path' => $tempPath,
            'preview_url' => Storage::disk('public')->url($tempPath),
            'student_id' => $student->id,
            'student_name' => $student->full_name,
            'admission_number' => $student->admission_number,
            'class' => $student->class?->name,
            'section' => $student->section?->name,
            'current_photo_status' => $student->photo ? 'Has photo' : 'No photo',
            'current_photo_url' => $student->photo_url,
            'match_method' => $matchMethod,
            'status' => 'matched',
            'status_label' => 'Matched',
            'error' => '',
        ];
    }

    private function unmatchedRow(string $filename, string $tempPath, string $reason, ?Student $student = null, ?string $matchMethod = null): array
    {
        return [
            'filename' => $filename,
            'extension' => $this->extension($filename),
            'temp_path' => $tempPath,
            'preview_url' => Storage::disk('public')->url($tempPath),
            'student_id' => $student?->id,
            'student_name' => $student?->full_name,
            'admission_number' => $student?->admission_number,
            'class' => $student?->class?->name,
            'section' => $student?->section?->name,
            'current_photo_status' => $student ? ($student->photo ? 'Has photo' : 'No photo') : 'N/A',
            'current_photo_url' => $student?->photo_url,
            'match_method' => $matchMethod,
            'status' => 'unmatched',
            'status_label' => 'Unmatched',
            'error' => $reason,
        ];
    }

    private function invalidRow(string $filename, string $reason): array
    {
        return [
            'filename' => $filename,
            'extension' => $this->extension($filename),
            'temp_path' => null,
            'preview_url' => null,
            'student_id' => null,
            'student_name' => null,
            'admission_number' => null,
            'class' => null,
            'section' => null,
            'current_photo_status' => 'N/A',
            'current_photo_url' => null,
            'match_method' => null,
            'status' => 'invalid',
            'status_label' => 'Invalid File',
            'error' => $reason,
        ];
    }

    private function reportRowsFromPreview(array $rows): array
    {
        return collect($rows)
            ->reject(fn (array $row) => ($row['status'] ?? '') === 'matched')
            ->map(fn (array $row) => [$row['filename'] ?? 'unknown', $row['error'] ?? 'Not imported.'])
            ->values()
            ->all();
    }

    private function emptySummary(): array
    {
        return [
            'total_photos_found' => 0,
            'valid_image_files' => 0,
            'matched_students' => 0,
            'updated_photos' => 0,
            'unmatched_photos' => 0,
            'invalid_files' => 0,
            'failed_uploads' => 0,
        ];
    }

    private function sanitizeFilename(string $filename): string
    {
        $filename = trim(basename(str_replace('\\', '/', $filename)));

        if ($filename === '') {
            return '';
        }

        $extension = $this->extension($filename);
        $baseName = pathinfo($filename, PATHINFO_FILENAME);
        $baseName = Str::ascii($baseName);
        $baseName = preg_replace('/[^A-Za-z0-9._ -]/', '', $baseName);
        $baseName = preg_replace('/\s+/', '-', trim((string) $baseName));
        $baseName = trim((string) $baseName, '.-_');

        if ($baseName === '' || $extension === '') {
            return '';
        }

        return $baseName . '.' . $extension;
    }

    private function extension(string $filename): string
    {
        return Str::lower(pathinfo($filename, PATHINFO_EXTENSION));
    }

    private function normalizedFilenameKey(string $filename): string
    {
        return Str::lower(preg_replace('/\s+/', '', Str::ascii($filename)));
    }

    private function normalizedStoredPhotoKey(string $filename): string
    {
        $basename = basename(str_replace('\\', '/', $filename));
        $extension = $this->extension($basename);
        $baseName = pathinfo($basename, PATHINFO_FILENAME);

        return $this->normalizedIdentityKey($baseName) . ($extension ? '.' . $extension : '');
    }

    private function normalizedIdentityKey(string $value): string
    {
        $value = Str::lower(Str::ascii($value));

        return preg_replace('/[^a-z0-9]/', '', $value);
    }

    private function mimeMatchesExtension(string $mime, string $extension): bool
    {
        return match ($extension) {
            'jpg', 'jpeg' => $mime === 'image/jpeg',
            'png' => $mime === 'image/png',
            'webp' => $mime === 'image/webp',
            default => false,
        };
    }

    private function finalFilename(Student $student, string $extension): string
    {
        $baseName = $this->normalizedIdentityKey($student->admission_number) ?: 'student' . $student->id;

        return $student->id . '-' . $baseName . '-' . now()->format('YmdHis') . '.' . $extension;
    }

    private function deletePreviousPhoto(?string $oldPath, string $newPath, int $studentId): void
    {
        if (! $oldPath || $oldPath === $newPath) {
            return;
        }

        $sharedPhotoExists = Student::where('photo', $oldPath)
            ->where('id', '!=', $studentId)
            ->exists();

        if (! $sharedPhotoExists && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }
    }

    private function cleanupPreviousPreview(Request $request): void
    {
        $previousDirectory = $request->session()->get(self::SESSION_KEY . '.temp_directory');

        if ($previousDirectory) {
            Storage::disk('public')->deleteDirectory($previousDirectory);
        }
    }

    private function streamCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $output = fopen('php://output', 'wb');
            fputcsv($output, $headers);

            foreach ($rows as $row) {
                fputcsv($output, array_values($row));
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
