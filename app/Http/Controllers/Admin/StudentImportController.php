<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\SchoolBranch;
use App\Models\SchoolClass;
use App\Models\SchoolParent;
use App\Models\Section;
use App\Models\Student;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class StudentImportController extends Controller
{
    private const SESSION_KEY = 'student_import';

    private const HEADERS = [
        'admission_number',
        'branch_code',
        'student_name',
        'father_name',
        'mother_name',
        'gender',
        'date_of_birth',
        'class',
        'section',
        'roll_number',
        'admission_date',
        'student_phone',
        'address',
        'profile_photo',
        'parent_name',
        'parent_phone',
        'parent_cnic',
        'relationship',
        'status',
    ];

    private const REQUIRED_HEADERS = [
        'admission_number',
        'student_name',
        'class',
        'section',
        'parent_name',
    ];

    private const STATUS_LABELS = [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'pending' => 'Pending',
    ];

    public function index(): View
    {
        return view('admin.students.import.index', [
            'headers' => self::HEADERS,
            'requiredHeaders' => self::REQUIRED_HEADERS,
            'schoolAvailable' => (bool) $this->schoolId(),
            'branches' => SchoolBranch::where('school_id', $this->schoolId())->where('status', 'active')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function downloadTemplate(): StreamedResponse
    {
        $rows = [
            [
                '00876',
                'MAIN',
                'Muhammad Usman Ali',
                'Muhammad Ali',
                'Ayesha Ali',
                'Male',
                '19-04-2007',
                'Class 5',
                'A',
                '12',
                now()->toDateString(),
                '03001234567',
                'Karachi',
                '00876.jpg',
                'Muhammad Ali',
                '03009876543',
                '42101-1234567-1',
                'Father',
                'Active',
            ],
            [
                '00877',
                'MAIN',
                'Usman Ali',
                'Muhammad Ali',
                'Sadia Khan',
                'Male',
                '2007-04-19',
                'Class 5',
                'B',
                '13',
                '',
                '03001234567',
                'Karachi',
                '',
                'Muhammad Ali',
                '03009876543',
                '',
                'Father',
                '',
            ],
        ];

        return $this->streamCsv('student_import_template.csv', self::HEADERS, $rows);
    }

    public function preview(Request $request): View|RedirectResponse
    {
        if (! $this->schoolId()) {
            return back()->with('error', 'Bulk import needs an admin account with an assigned school.');
        }

        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
            'school_branch_id' => ['nullable', Rule::exists('school_branches', 'id')->where('school_id', $this->schoolId())->where('status', 'active')],
        ]);

        $parsedRows = $this->parseCsv($request->file('csv_file')->getRealPath());
        $previewRows = $this->buildPreviewRows($parsedRows, $request->integer('school_branch_id') ?: null);
        $summary = $this->previewSummary($previewRows);
        $token = (string) Str::uuid();

        $request->session()->put(self::SESSION_KEY, [
            'token' => $token,
            'rows' => $previewRows,
            'summary' => $summary,
            'credentials' => [],
            'failed_rows' => $this->failedRowsFromPreview($previewRows),
        ]);

        return view('admin.students.import.preview', [
            'rows' => $previewRows,
            'summary' => $summary,
            'token' => $token,
        ]);
    }

    public function confirm(Request $request): View|RedirectResponse
    {
        if (! $this->schoolId()) {
            return redirect()->route('admin.students.import.index')
                ->with('error', 'Bulk import needs an admin account with an assigned school.');
        }

        $request->validate([
            'import_token' => ['required', 'string'],
        ]);

        $batch = $request->session()->get(self::SESSION_KEY);

        if (! $batch || ! hash_equals((string) ($batch['token'] ?? ''), (string) $request->input('import_token'))) {
            return redirect()->route('admin.students.import.index')
                ->with('error', 'The import preview expired. Please upload the CSV again.');
        }

        $studentRoleId = Role::where('slug', 'student')->value('id');
        $parentRoleId = Role::where('slug', 'parent')->value('id');

        if (! $studentRoleId || ! $parentRoleId) {
            return redirect()->route('admin.students.import.index')
                ->with('error', 'Student and parent roles must exist before importing records.');
        }

        $validRows = collect($batch['rows'] ?? [])->where('is_valid', true)->values();
        $failedRows = $this->failedRowsFromPreview($batch['rows'] ?? []);
        $credentials = [];
        $parentCache = [];
        $stats = [
            'total_rows' => (int) ($batch['summary']['total_rows'] ?? 0),
            'valid_rows' => (int) ($batch['summary']['valid_rows'] ?? 0),
            'invalid_rows' => (int) ($batch['summary']['invalid_rows'] ?? 0),
            'imported_students' => 0,
            'created_student_accounts' => 0,
            'created_parent_accounts' => 0,
            'linked_existing_parents' => 0,
            'auto_student_usernames' => 0,
            'auto_parent_usernames' => 0,
            'auto_student_emails' => 0,
            'auto_parent_emails' => 0,
            'auto_passwords' => 0,
            'failed_rows' => count($failedRows),
            'duplicate_emails' => (int) ($batch['summary']['duplicate_emails'] ?? 0),
        ];

        foreach ($validRows as $row) {
            try {
                $credential = DB::transaction(function () use ($row, $studentRoleId, $parentRoleId, &$parentCache, &$stats) {
                    return $this->importRow($row, $studentRoleId, $parentRoleId, $parentCache, $stats);
                });

                $credentials[] = $credential;
            } catch (Throwable $exception) {
                $message = $exception->getMessage() ?: 'Unable to import this row.';
                $failedRows[] = $this->failedRowPayload($row['original'] ?? [], $message);
                $stats['failed_rows']++;

                if (str_contains(Str::lower($message), 'email')) {
                    $stats['duplicate_emails']++;
                }
            }
        }

        $request->session()->put(self::SESSION_KEY, [
            'token' => $batch['token'],
            'rows' => $batch['rows'],
            'summary' => $stats,
            'credentials' => $credentials,
            'failed_rows' => $failedRows,
        ]);
        $request->session()->flash('success', 'Import completed successfully.');

        return view('admin.students.import.summary', [
            'summary' => $stats,
            'credentialsCount' => count($credentials),
            'failedRowsCount' => count($failedRows),
        ]);
    }

    public function downloadCredentials(Request $request): StreamedResponse|RedirectResponse
    {
        $credentials = $request->session()->get(self::SESSION_KEY . '.credentials', []);

        if (empty($credentials)) {
            return redirect()->route('admin.students.import.index')
                ->with('error', 'No import credentials are available for download.');
        }

        $headers = [
            'student_name',
            'student_username',
            'student_email',
            'student_password',
            'parent_name',
            'parent_username',
            'parent_email',
            'parent_password',
            'class',
            'section',
            'roll_number',
            'admission_number',
            'status',
            'branch',
        ];

        return $this->streamCsv('student_login_credentials.csv', $headers, $credentials);
    }

    public function downloadFailedRows(Request $request): StreamedResponse|RedirectResponse
    {
        $failedRows = $request->session()->get(self::SESSION_KEY . '.failed_rows', []);

        if (empty($failedRows)) {
            return redirect()->route('admin.students.import.index')
                ->with('success', 'There are no failed rows to download.');
        }

        return $this->streamCsv('student_import_failed_rows.csv', array_merge(self::HEADERS, ['error_message']), $failedRows);
    }

    private function importRow(array $row, int $studentRoleId, int $parentRoleId, array &$parentCache, array &$stats): array
    {
        $data = $row['normalized'];
        $schoolId = $this->schoolId();
        $branchId = $data['school_branch_id'] ?? null;

        if (Student::where('school_id', $schoolId)->where('admission_number', $data['admission_number'])->exists()) {
            throw new \RuntimeException('Duplicate admission number: ' . $data['admission_number'] . '.');
        }

        $data['student_username'] = $this->ensureUniqueUsername($data['student_username']);
        $data['student_email'] = $this->ensureUniqueEmail($data['student_email']);

        $studentUser = User::create([
            'school_id' => $schoolId,
            'school_branch_id' => $branchId,
            'role_id' => $studentRoleId,
            'name' => $data['student_name'],
            'username' => $data['student_username'],
            'email' => $data['student_email'],
            'phone' => $data['student_phone'] ?: null,
            'password' => Hash::make($data['student_password']),
            'status' => $data['status'],
        ]);

        $student = Student::create([
            'school_id' => $schoolId,
            'school_branch_id' => $branchId,
            'user_id' => $studentUser->id,
            'class_id' => $data['class_id'],
            'section_id' => $data['section_id'],
            'admission_number' => $data['admission_number'],
            'full_name' => $data['student_name'],
            'father_name' => $data['father_name'],
            'mother_name' => $data['mother_name'],
            'gender' => $data['gender'] ?: null,
            'date_of_birth' => $data['date_of_birth'],
            'phone' => $data['student_phone'] ?: null,
            'email' => $data['student_email'],
            'address' => $data['address'] ?: null,
            'roll_number' => $data['roll_number'] ?: null,
            'admission_date' => $data['admission_date'],
            'photo' => $data['profile_photo'] ?: null,
            'status' => $data['status'],
        ]);

        $parentResult = $this->resolveParent($data, $parentRoleId, $parentCache, $stats);
        $student->parents()->syncWithoutDetaching([$parentResult['parent']->id]);

        $stats['imported_students']++;
        $stats['created_student_accounts']++;
        $stats['auto_student_usernames']++;

        if ($data['student_email_generated']) {
            $stats['auto_student_emails']++;
        }

        if ($data['parent_email_generated']) {
            $stats['auto_parent_emails']++;
        }

        if ($data['student_password_generated']) {
            $stats['auto_passwords']++;
        }

        if ($parentResult['password_counted']) {
            $stats['auto_passwords']++;
        }

        return [
            $data['student_name'],
            $data['student_username'],
            $data['student_email'],
            $data['student_password'],
            $data['parent_name'],
            $parentResult['username'],
            $data['parent_email'],
            $parentResult['plain_password'],
            $data['class_name'],
            $data['section_name'],
            $data['roll_number'],
            $data['admission_number'],
            $data['status_label'],
            $data['branch_name'] ?? '',
        ];
    }

    private function resolveParent(array $data, int $parentRoleId, array &$parentCache, array &$stats): array
    {
        $data['parent_username'] = $this->ensureUniqueUsername($data['parent_username']);
        $data['parent_email'] = $this->ensureUniqueEmail($data['parent_email']);
        $email = $data['parent_email'];

        if (isset($parentCache[$email])) {
            return [
                'parent' => SchoolParent::findOrFail($parentCache[$email]['id']),
                'username' => $parentCache[$email]['username'] ?? '',
                'plain_password' => '',
                'password_counted' => false,
            ];
        }

        $existingUser = User::with('role')->where('email', $email)->first();

        if ($existingUser) {
            if ($existingUser->role?->slug !== 'parent') {
                throw new \RuntimeException('Parent email already belongs to a non-parent user: ' . $email . '.');
            }

            $parent = SchoolParent::where('school_id', $this->schoolId())
                ->where(function ($query) use ($existingUser, $email) {
                    $query->where('user_id', $existingUser->id)->orWhere('email', $email);
                })
                ->first();

            if (! $parent) {
                $parent = SchoolParent::create([
                    'school_id' => $this->schoolId(),
                    'school_branch_id' => $data['school_branch_id'] ?? null,
                    'user_id' => $existingUser->id,
                    'full_name' => $data['parent_name'],
                    'email' => $email,
                    'phone' => $data['parent_phone'] ?: null,
                    'cnic' => $data['parent_cnic'] ?: null,
                    'address' => $data['address'] ?: null,
                    'relationship' => $data['relationship'],
                    'status' => 'active',
                ]);
            } elseif (! $parent->user_id) {
                $parent->update(['user_id' => $existingUser->id]);
            }

            $stats['linked_existing_parents']++;
            $parentCache[$email] = ['id' => $parent->id, 'created' => false, 'username' => $existingUser->username ?? ''];

            return [
                'parent' => $parent,
                'username' => $existingUser->username ?? '',
                'plain_password' => '',
                'password_counted' => false,
            ];
        }

        $parentUser = User::create([
            'school_id' => $this->schoolId(),
            'school_branch_id' => $data['school_branch_id'] ?? null,
            'role_id' => $parentRoleId,
            'name' => $data['parent_name'],
            'username' => $data['parent_username'],
            'email' => $email,
            'phone' => $data['parent_phone'] ?: null,
            'password' => Hash::make($data['parent_password']),
            'status' => 'active',
        ]);

        $parent = SchoolParent::create([
            'school_id' => $this->schoolId(),
            'school_branch_id' => $data['school_branch_id'] ?? null,
            'user_id' => $parentUser->id,
            'full_name' => $data['parent_name'],
            'email' => $email,
            'phone' => $data['parent_phone'] ?: null,
            'cnic' => $data['parent_cnic'] ?: null,
            'address' => $data['address'] ?: null,
            'relationship' => $data['relationship'],
            'status' => 'active',
        ]);

        $stats['created_parent_accounts']++;
        $stats['auto_parent_usernames']++;
        $parentCache[$email] = ['id' => $parent->id, 'created' => true, 'username' => $data['parent_username']];

        return [
            'parent' => $parent,
            'username' => $data['parent_username'],
            'plain_password' => $data['parent_password'],
            'password_counted' => $data['parent_password_generated'],
        ];
    }

    private function parseCsv(string $path): array
    {
        $handle = fopen($path, 'rb');

        if (! $handle) {
            throw ValidationException::withMessages(['csv_file' => 'Unable to read the uploaded CSV file.']);
        }

        $rawHeaders = fgetcsv($handle);

        if (! is_array($rawHeaders)) {
            fclose($handle);
            throw ValidationException::withMessages(['csv_file' => 'The CSV file is empty.']);
        }

        $headers = array_map(fn ($header) => $this->normalizeHeader((string) $header), $rawHeaders);
        $headers = array_values($headers);
        $duplicateHeaders = collect($headers)->filter()->duplicates()->unique()->values()->all();

        if ($duplicateHeaders) {
            fclose($handle);
            throw ValidationException::withMessages(['csv_file' => 'Duplicate CSV headers found: ' . implode(', ', $duplicateHeaders) . '.']);
        }

        $missingHeaders = array_values(array_diff(self::REQUIRED_HEADERS, $headers));

        if ($missingHeaders) {
            fclose($handle);
            throw ValidationException::withMessages(['csv_file' => 'Missing required CSV headers: ' . implode(', ', $missingHeaders) . '.']);
        }

        $rows = [];
        $lineNumber = 1;

        while (($values = fgetcsv($handle)) !== false) {
            $lineNumber++;

            if ($this->isEmptyCsvRow($values)) {
                continue;
            }

            $row = [];

            foreach ($headers as $index => $header) {
                if ($header === '') {
                    continue;
                }

                $row[$header] = $this->cleanCell($values[$index] ?? '');
            }

            $original = [];
            foreach (self::HEADERS as $header) {
                $original[$header] = $row[$header] ?? '';
            }

            $rows[] = [
                'row_number' => $lineNumber,
                'raw' => $row,
                'original' => $original,
            ];
        }

        fclose($handle);

        if (! $rows) {
            throw ValidationException::withMessages(['csv_file' => 'The CSV file does not contain any student rows.']);
        }

        return $rows;
    }

    private function buildPreviewRows(array $parsedRows, ?int $selectedBranchId = null): array
    {
        $schoolId = $this->schoolId();
        $branches = SchoolBranch::where('school_id', $schoolId)
            ->where('status', 'active')
            ->get()
            ->keyBy(fn (SchoolBranch $branch) => $this->lookupKey($branch->code));
        $selectedBranch = $selectedBranchId
            ? $branches->firstWhere('id', $selectedBranchId)
            : ($branches->count() === 1 ? $branches->first() : null);
        $classes = SchoolClass::where('school_id', $schoolId)->get()->keyBy(fn (SchoolClass $class) => $this->lookupKey($class->name));
        $sections = Section::where('school_id', $schoolId)
            ->whereIn('name', $this->allowedSectionNames())
            ->get()
            ->groupBy('class_id')
            ->map(fn ($items) => $items->keyBy(fn (Section $section) => $this->lookupKey($section->name)));

        $seenAdmissionNumbers = [];
        $reservedUsernames = [];
        $reservedEmails = [];
        $previewRows = [];

        foreach ($parsedRows as $parsedRow) {
            $row = $parsedRow['raw'];
            $errors = [];
            $rowNumber = $parsedRow['row_number'];
            $studentName = $this->cleanText($row['student_name'] ?? '');
            $parentName = $this->cleanText($row['parent_name'] ?? '');
            $admissionNumber = $this->cleanText($row['admission_number'] ?? '');
            $dateValue = $this->cleanText($row['date_of_birth'] ?? '');
            $dateOfBirth = $this->parseDateValue($dateValue);
            $admissionDateValue = $this->cleanText($row['admission_date'] ?? '');
            $admissionDate = $this->parseDateValue($admissionDateValue);
            $className = $this->cleanText($row['class'] ?? '');
            $branchCode = $this->cleanText($row['branch_code'] ?? '');
            $branch = $branchCode !== '' ? $branches->get($this->lookupKey($branchCode)) : $selectedBranch;
            $sectionName = $this->cleanText($row['section'] ?? '');
            $normalizedSectionName = $this->normalizeSectionName($sectionName);
            $class = null;
            $section = null;

            if ($branches->isNotEmpty() && ! $branch) {
                $errors[] = $branchCode !== ''
                    ? 'Branch code "' . $branchCode . '" does not exist.'
                    : 'Branch is required. Select a branch before upload or add branch_code in the CSV.';
            }

            if ($studentName === '') {
                $errors[] = 'Student name is required.';
            }

            if ($admissionDateValue !== '' && ! $admissionDate) {
                $errors[] = 'Invalid admission date format. Use DD-MM-YYYY, DD/MM/YYYY, or YYYY-MM-DD.';
            }

            if ($className === '') {
                $errors[] = 'Class is required.';
            } else {
                $class = $classes->get($this->lookupKey($className));

                if (! $class) {
                    $errors[] = 'Class "' . $className . '" does not exist.';
                }
            }

            if ($sectionName === '') {
                $errors[] = 'Section is required.';
            } elseif (! in_array($normalizedSectionName, $this->allowedSectionNames(), true)) {
                $errors[] = 'Invalid section. Only A and B are allowed.';
            } elseif ($class) {
                $section = $sections->get($class->id, collect())->get($this->lookupKey($normalizedSectionName));

                if (! $section) {
                    $errors[] = 'Section "' . $sectionName . '" does not exist for ' . $class->name . '.';
                }
            }

            if ($parentName === '') {
                $errors[] = 'Parent name is required.';
            }

            if ($admissionNumber === '') {
                $errors[] = 'Admission number is required.';
            } else {
                $admissionKey = Str::lower($admissionNumber);

                if (Student::where('school_id', $schoolId)->where('admission_number', $admissionNumber)->exists()) {
                    $errors[] = 'Duplicate admission number: ' . $admissionNumber . '.';
                }

                if (isset($seenAdmissionNumbers[$admissionKey])) {
                    $errors[] = 'Duplicate admission number in CSV: ' . $admissionNumber . '.';
                }

                $seenAdmissionNumbers[$admissionKey] = $rowNumber;
            }

            $studentUsername = ($studentName !== '' && $admissionNumber !== '')
                ? $this->uniqueUsername($this->generateStudentUsername($studentName, $admissionNumber), $reservedUsernames)
                : '';
            $studentEmail = ($studentName !== '' && $admissionNumber !== '')
                ? $this->uniqueGeneratedEmail($this->meaningfulNamePart($studentName), $admissionNumber, 'student.rgs.local', $reservedEmails)
                : '';
            $parentUsername = ($studentName !== '' && $admissionNumber !== '')
                ? $this->uniqueUsername($this->generateParentUsername($studentName, $admissionNumber), $reservedUsernames)
                : '';
            $parentEmail = ($studentName !== '' && $admissionNumber !== '')
                ? $this->uniqueGeneratedEmail('parent.' . $this->meaningfulNamePart($studentName), $admissionNumber, 'parent.rgs.local', $reservedEmails)
                : '';

            if ($studentUsername === '') {
                $errors[] = 'Student username could not be generated because student name or admission number is missing.';
            }

            if ($studentEmail === '' || ! $this->isValidEmail($studentEmail)) {
                $errors[] = 'Student email could not be generated.';
            }

            if ($parentUsername === '') {
                $errors[] = 'Parent username could not be generated because student name or admission number is missing.';
            }

            if ($parentEmail === '' || ! $this->isValidEmail($parentEmail)) {
                $errors[] = 'Parent email could not be generated.';
            }

            $existingParentUser = User::with('role')->where('email', $parentEmail)->first();

            $status = $this->normalizeStatus($row['status'] ?? '');
            if (! $status['valid']) {
                $errors[] = 'Invalid status. Allowed values are Active, Inactive, Pending.';
            }

            $defaultPassword = $admissionNumber !== '' ? $this->generateDefaultPassword($admissionNumber, $dateOfBirth) : '';
            $studentPassword = $defaultPassword;
            $parentPassword = $defaultPassword;

            if ($studentPassword === '') {
                $errors[] = 'Student password could not be generated.';
            }

            if (! $existingParentUser && $parentPassword === '') {
                $errors[] = 'Parent password could not be generated.';
            }

            $relationship = $this->normalizeRelationship($row['relationship'] ?? '');
            $fatherName = $this->cleanText($row['father_name'] ?? '');
            $motherName = $this->cleanText($row['mother_name'] ?? '');

            if ($fatherName === '' && $relationship === 'father') {
                $fatherName = $parentName;
            }

            if ($motherName === '' && $relationship === 'mother') {
                $motherName = $parentName;
            }

            $normalized = [
                'student_name' => $studentName,
                'school_branch_id' => $branch?->id,
                'branch_name' => $branch?->name ?? '',
                'branch_code' => $branch?->code ?? $branchCode,
                'student_username' => $studentUsername,
                'student_email' => $studentEmail,
                'student_email_generated' => true,
                'student_password' => $studentPassword,
                'student_password_generated' => true,
                'student_phone' => $this->cleanPhone($row['student_phone'] ?? ''),
                'gender' => $this->normalizeGender($row['gender'] ?? ''),
                'date_of_birth' => $dateOfBirth?->toDateString(),
                'admission_date' => $admissionDate?->toDateString(),
                'class_id' => $class?->id,
                'class_name' => $class?->name ?? $className,
                'section_id' => $section?->id,
                'section_name' => $section?->name ?? ($normalizedSectionName ?: $sectionName),
                'roll_number' => $this->cleanText($row['roll_number'] ?? ''),
                'admission_number' => $admissionNumber,
                'address' => $this->cleanText($row['address'] ?? ''),
                'profile_photo' => $this->normalizePhotoPath($row['profile_photo'] ?? ''),
                'parent_name' => $parentName,
                'parent_username' => $parentUsername,
                'parent_email' => $parentEmail,
                'parent_email_generated' => true,
                'parent_password' => $existingParentUser ? '' : $parentPassword,
                'parent_password_generated' => ! $existingParentUser,
                'parent_existing_account' => (bool) $existingParentUser,
                'parent_phone' => $this->cleanPhone($row['parent_phone'] ?? ''),
                'parent_cnic' => $this->cleanText($row['parent_cnic'] ?? ''),
                'relationship' => $relationship,
                'status' => $status['value'],
                'status_label' => $status['label'],
                'father_name' => $fatherName ?: null,
                'mother_name' => $motherName ?: null,
            ];

            $previewRows[] = [
                'row_number' => $rowNumber,
                'original' => $parsedRow['original'],
                'normalized' => $normalized,
                'is_valid' => empty($errors),
                'errors' => $errors,
            ];
        }

        return $previewRows;
    }

    private function previewSummary(array $rows): array
    {
        $valid = collect($rows)->where('is_valid', true)->count();

        return [
            'total_rows' => count($rows),
            'valid_rows' => $valid,
            'invalid_rows' => count($rows) - $valid,
            'duplicate_emails' => collect($rows)->filter(fn ($row) => $this->rowHasEmailConflict($row))->count(),
        ];
    }

    private function failedRowsFromPreview(array $rows): array
    {
        return collect($rows)
            ->reject(fn ($row) => $row['is_valid'])
            ->map(fn ($row) => $this->failedRowPayload($row['original'] ?? [], implode(' | ', $row['errors'] ?? [])))
            ->values()
            ->all();
    }

    private function failedRowPayload(array $original, string $error): array
    {
        $payload = [];

        foreach (self::HEADERS as $header) {
            $payload[] = $original[$header] ?? '';
        }

        $payload[] = $error;

        return $payload;
    }

    private function rowHasEmailConflict(array $row): bool
    {
        return collect($row['errors'] ?? [])->contains(function ($error) {
            $message = Str::lower($error);

            return str_contains($message, 'email') && (str_contains($message, 'duplicate') || str_contains($message, 'already'));
        });
    }

    private function normalizeHeader(string $header): string
    {
        $header = preg_replace('/^\xEF\xBB\xBF/', '', $header);
        $header = Str::lower(trim($header));
        $header = preg_replace('/[^a-z0-9]+/', '_', $header);

        return trim((string) $header, '_');
    }

    private function isEmptyCsvRow(array $values): bool
    {
        foreach ($values as $value) {
            if ($this->hasValue((string) $value)) {
                return false;
            }
        }

        return true;
    }

    private function cleanCell(mixed $value): string
    {
        return trim((string) $value);
    }

    private function cleanText(mixed $value): string
    {
        return preg_replace('/\s+/', ' ', trim((string) $value));
    }

    private function cleanPhone(mixed $value): string
    {
        return preg_replace('/\s+/', '', trim((string) $value));
    }

    private function hasValue(mixed $value): bool
    {
        return trim((string) $value) !== '';
    }

    private function parseDateValue(string $value): ?CarbonImmutable
    {
        foreach (['d-m-Y', 'd/m/Y', 'Y-m-d'] as $format) {
            try {
                $date = CarbonImmutable::createFromFormat('!' . $format, $value);
                $errors = CarbonImmutable::getLastErrors();
            } catch (Throwable) {
                continue;
            }

            $hasErrors = is_array($errors) && (($errors['warning_count'] ?? 0) > 0 || ($errors['error_count'] ?? 0) > 0);

            if ($date && ! $hasErrors && $date->format($format) === $value) {
                return $date;
            }
        }

        return null;
    }

    private function normalizeStatus(mixed $value): array
    {
        $status = Str::lower(trim((string) $value));

        if ($status === '') {
            $status = 'active';
        }

        if (! array_key_exists($status, self::STATUS_LABELS)) {
            return ['valid' => false, 'value' => $status, 'label' => $value];
        }

        return ['valid' => true, 'value' => $status, 'label' => self::STATUS_LABELS[$status]];
    }

    private function normalizeEmail(mixed $email): string
    {
        return preg_replace('/\s+/', '', Str::lower(trim((string) $email)));
    }

    private function isValidEmail(string $email): bool
    {
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    private function meaningfulNamePart(string $fullName): string
    {
        $normalized = Str::lower(Str::ascii($fullName));
        $normalized = preg_replace('/[^a-z0-9\s.]+/', ' ', $normalized);
        $parts = preg_split('/[\s.]+/', trim((string) $normalized)) ?: [];
        $parts = array_values(array_filter(array_map(fn ($part) => $this->normalizeNamePart($part), $parts)));

        if (! $parts) {
            return 'student';
        }

        $prefixes = ['muhammad', 'mohammad', 'mohammed', 'mohd', 'm', 'syed', 'sayed'];

        foreach ($parts as $part) {
            if (! in_array($part, $prefixes, true)) {
                return $part;
            }
        }

        return $parts[0];
    }

    private function normalizeNamePart(string $value): string
    {
        $value = Str::lower(Str::ascii($value));

        return preg_replace('/[^a-z0-9]+/', '', $value) ?: '';
    }

    private function generateStudentUsername(string $studentName, string $admissionNumber): string
    {
        return Str::lower($this->meaningfulNamePart($studentName) . '@' . $this->usernameAdmissionPart($admissionNumber));
    }

    private function generateParentUsername(string $studentName, string $admissionNumber): string
    {
        return Str::lower('parent_' . $this->meaningfulNamePart($studentName) . '@' . $this->usernameAdmissionPart($admissionNumber));
    }

    private function usernameAdmissionPart(string $admissionNumber): string
    {
        $admissionNumber = preg_replace('/\s+/', '', $this->cleanText($admissionNumber));

        return Str::lower($admissionNumber);
    }

    private function uniqueUsername(string $baseUsername, array &$reservedUsernames): string
    {
        $baseUsername = Str::lower(trim($baseUsername));
        $candidate = $baseUsername;
        $counter = 2;

        while ($candidate === '' || isset($reservedUsernames[$candidate]) || User::where('username', $candidate)->exists()) {
            $candidate = $this->usernameWithCounter($baseUsername, $counter);
            $counter++;
        }

        $reservedUsernames[$candidate] = true;

        return $candidate;
    }

    private function ensureUniqueUsername(string $username): string
    {
        $reserved = [];

        return $this->uniqueUsername($username, $reserved);
    }

    private function usernameWithCounter(string $username, int $counter): string
    {
        if (str_contains($username, '@')) {
            [$name, $admission] = explode('@', $username, 2);

            return $name . $counter . '@' . $admission;
        }

        return $username . $counter;
    }

    private function uniqueGeneratedEmail(string $namePart, string $admissionNumber, string $domain, array &$reservedEmails): string
    {
        return $this->uniqueEmailCandidate($this->emailLocalPart($namePart, $admissionNumber), $domain, $reservedEmails);
    }

    private function ensureUniqueEmail(string $email): string
    {
        if (! str_contains($email, '@')) {
            return $email;
        }

        [$localPart, $domain] = explode('@', $email, 2);
        $reserved = [];

        return $this->uniqueEmailCandidate($localPart, $domain, $reserved);
    }

    private function uniqueEmailCandidate(string $localPart, string $domain, array &$reservedEmails): string
    {
        $localPart = $this->emailSafePart($localPart);
        $domain = Str::lower(trim($domain));
        $candidate = $localPart . '@' . $domain;
        $counter = 2;

        while (isset($reservedEmails[$candidate]) || User::where('email', $candidate)->exists()) {
            $candidate = $localPart . '.' . $counter . '@' . $domain;
            $counter++;
        }

        $reservedEmails[$candidate] = true;

        return $candidate;
    }

    private function emailLocalPart(string $namePart, string $admissionNumber): string
    {
        return $this->emailSafePart($namePart) . '.' . $this->emailAdmissionPart($admissionNumber);
    }

    private function emailAdmissionPart(string $admissionNumber): string
    {
        $value = Str::lower(Str::ascii($this->cleanText($admissionNumber)));
        $value = preg_replace('/[^a-z0-9]+/', '', $value);

        return $value ?: 'student';
    }

    private function emailSafePart(string $value): string
    {
        $value = Str::lower(Str::ascii($value));
        $value = preg_replace('/[^a-z0-9.]+/', '.', $value);
        $value = preg_replace('/[.]+/', '.', trim((string) $value, '.'));

        return $value ?: 'student';
    }

    private function generateDefaultPassword(string $admissionNumber, ?CarbonImmutable $dateOfBirth): string
    {
        return $this->cleanText($admissionNumber) . '@' . $this->dobToPasswordPart($dateOfBirth);
    }

    private function dobToPasswordPart(?CarbonImmutable $dateOfBirth): string
    {
        return $dateOfBirth?->format('dm') ?: '1234';
    }

    private function normalizeGender(mixed $gender): string
    {
        $value = Str::lower($this->cleanText($gender));

        return in_array($value, ['male', 'female', 'other'], true) ? $value : $this->cleanText($gender);
    }

    private function normalizeSectionName(mixed $section): string
    {
        $section = strtoupper($this->cleanText($section));
        $section = preg_replace('/^SECTION[\s:-]+/', '', $section);

        return trim((string) $section);
    }

    private function allowedSectionNames(): array
    {
        return ['A', 'B'];
    }

    private function normalizeRelationship(mixed $relationship): string
    {
        $value = Str::lower($this->cleanText($relationship));

        return match ($value) {
            'father', 'dad' => 'father',
            'mother', 'mom', 'mum' => 'mother',
            default => 'guardian',
        };
    }

    private function normalizePhotoPath(mixed $photo): ?string
    {
        $photo = $this->cleanText($photo);

        if ($photo === '') {
            return null;
        }

        $basename = basename(str_replace('\\', '/', $photo));
        $basename = preg_replace('/[^A-Za-z0-9._-]/', '', $basename);

        return $basename ? 'students/' . $basename : null;
    }

    private function lookupKey(string $value): string
    {
        return Str::lower(preg_replace('/\s+/', ' ', trim($value)));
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
