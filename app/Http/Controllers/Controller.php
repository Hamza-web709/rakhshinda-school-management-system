<?php

namespace App\Http\Controllers;

use App\Models\SchoolBranch;
use App\Models\Section;
use App\Models\SchoolParent;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

abstract class Controller
{
    protected function schoolId(): ?int
    {
        return auth()->user()?->school_id;
    }

    protected function branchOptions()
    {
        return SchoolBranch::query()
            ->when($this->schoolId(), fn ($query, $schoolId) => $query->where('school_id', $schoolId))
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    protected function accessibleBranchIds(): Collection
    {
        $user = auth()->user();

        if (! $user) {
            return collect();
        }

        if ($user->hasRole('fee_manager')) {
            return $user->assignedBranchIds()->map(fn ($id) => (int) $id)->values();
        }

        if ($user->hasRole('admin') && ! $this->schoolId()) {
            return SchoolBranch::where('status', 'active')->pluck('id')->map(fn ($id) => (int) $id)->values();
        }

        return SchoolBranch::where('school_id', $this->schoolId())
            ->where('status', 'active')
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values();
    }

    protected function selectedBranchId(?Request $request = null): ?int
    {
        $request ??= request();
        $branchId = (int) $request->input('school_branch_id');

        if (! $branchId) {
            return null;
        }

        return $this->canAccessBranch($branchId) ? $branchId : abort(403);
    }

    protected function canAccessBranch(?int $branchId): bool
    {
        if (! $branchId) {
            return ! auth()->user()?->hasRole('fee_manager');
        }

        return $this->accessibleBranchIds()->contains((int) $branchId);
    }

    protected function scopeToAccessibleBranches($query, string $column = 'school_branch_id')
    {
        $branchIds = $this->accessibleBranchIds();

        if ($branchIds->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn($column, $branchIds);
    }

    protected function branchSelectOptions(): Collection
    {
        return $this->branchOptions()->pluck('name', 'id');
    }

    protected function dashboardPrefix(): string
    {
        return match (auth()->user()?->role?->slug) {
            'admin' => 'admin',
            'fee_manager' => 'fee-manager',
            'teacher' => 'teacher',
            'student' => 'student',
            'parent' => 'parent',
            default => 'admin',
        };
    }

    protected function currentTeacherProfile(): ?Teacher
    {
        if (! auth()->user()?->hasRole('teacher')) {
            return null;
        }

        return Teacher::where('user_id', auth()->id())
            ->where('school_id', $this->schoolId())
            ->first();
    }

    protected function currentStudentProfile(): ?Student
    {
        if (! auth()->user()?->hasRole('student')) {
            return null;
        }

        return Student::where('user_id', auth()->id())
            ->where('school_id', $this->schoolId())
            ->first();
    }

    protected function currentParentProfile(): ?SchoolParent
    {
        if (! auth()->user()?->hasRole('parent')) {
            return null;
        }

        return SchoolParent::with(['students' => fn ($query) => $query->where('students.school_id', $this->schoolId())])
            ->where('user_id', auth()->id())
            ->where('school_id', $this->schoolId())
            ->first();
    }

    protected function parentCanAccessStudent(?SchoolParent $parent, mixed $student): bool
    {
        if (! $parent || ! $student) {
            return false;
        }

        $studentId = $student instanceof Student ? $student->id : (int) $student;

        if (! $studentId) {
            return false;
        }

        if ($parent->relationLoaded('students') && $parent->students->contains('id', $studentId)) {
            return true;
        }

        return $parent->students()
            ->where('students.school_id', $parent->school_id)
            ->where('students.id', $studentId)
            ->exists();
    }

    protected function teacherAssignedClassIds(?Teacher $teacher = null): Collection
    {
        $teacher ??= $this->currentTeacherProfile();

        if (! $teacher) {
            return collect();
        }

        return DB::table('teacher_subjects')
            ->where('teacher_id', $teacher->id)
            ->whereNotNull('class_id')
            ->pluck('class_id')
            ->unique()
            ->values();
    }

    protected function teacherAssignedSubjectIds(?Teacher $teacher = null): Collection
    {
        $teacher ??= $this->currentTeacherProfile();

        if (! $teacher) {
            return collect();
        }

        return DB::table('teacher_subjects')
            ->where('teacher_id', $teacher->id)
            ->whereNotNull('subject_id')
            ->pluck('subject_id')
            ->unique()
            ->values();
    }

    protected function teacherAllowedSectionIds(?Teacher $teacher, int|string|null $classId = null): Collection
    {
        if (! $teacher || ! $classId) {
            return collect();
        }

        $explicitSectionIds = DB::table('teacher_subjects')
            ->where('teacher_id', $teacher->id)
            ->where('class_id', $classId)
            ->whereNotNull('section_id')
            ->pluck('section_id')
            ->unique()
            ->values();

        if ($explicitSectionIds->isNotEmpty()) {
            return $explicitSectionIds;
        }

        return Section::where('school_id', $teacher->school_id)
            ->where('class_id', $classId)
            ->pluck('id');
    }

    protected function teacherCanAccessClass(?Teacher $teacher, int|string|null $classId): bool
    {
        if (! $teacher || ! $classId) {
            return false;
        }

        return $this->teacherAssignedClassIds($teacher)->contains((int) $classId);
    }

    protected function teacherCanAccessSection(?Teacher $teacher, int|string|null $classId, int|string|null $sectionId): bool
    {
        if (! $this->teacherCanAccessClass($teacher, $classId) || ! $sectionId) {
            return false;
        }

        return $this->teacherAllowedSectionIds($teacher, $classId)->contains((int) $sectionId);
    }

    protected function teacherCanAccessSubject(?Teacher $teacher, int|string|null $subjectId, int|string|null $classId = null, int|string|null $sectionId = null): bool
    {
        if (! $teacher || ! $subjectId) {
            return false;
        }

        $query = DB::table('teacher_subjects')
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $subjectId);

        if ($classId) {
            $query->where(function ($sub) use ($classId) {
                $sub->whereNull('class_id')->orWhere('class_id', $classId);
            });
        }

        if ($sectionId) {
            $query->where(function ($sub) use ($sectionId) {
                $sub->whereNull('section_id')->orWhere('section_id', $sectionId);
            });
        }

        return $query->exists();
    }

    protected function storeUploadedImage(Request $request, string $field, string $directory, ?string $oldPath = null): ?string
    {
        if (! $request->hasFile($field)) {
            return $oldPath;
        }

        $newPath = $request->file($field)->store($directory, 'public');

        if ($newPath && $oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return $newPath;
    }
}
