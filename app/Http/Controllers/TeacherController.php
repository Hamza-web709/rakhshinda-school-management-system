<?php

namespace App\Http\Controllers;

use App\Models\Mark;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(Request $request): View
    {
        $teachers = Teacher::with(['branch', 'subjects', 'classes'])
            ->where('school_id', $this->schoolId())
            ->when($request->school_branch_id, fn ($q, $id) => $q->where('school_branch_id', $id))
            ->when($request->q, fn ($q, $term) => $q->where(fn ($sub) => $sub
                ->where('full_name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('specialization', 'like', "%{$term}%")))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.resources.index', [
            'title' => 'Teachers',
            'subtitle' => 'Manage teachers, assigned subjects, classes, salaries, and portal accounts.',
            'items' => $teachers,
            'routePrefix' => 'admin.teachers',
            'createLabel' => 'Add Teacher',
            'createRoute' => route('admin.teachers.create'),
            'columns' => [
                ['key' => 'full_name', 'label' => 'Teacher'],
                ['key' => 'branch.name', 'label' => 'Branch'],
                ['key' => 'email', 'label' => 'Email'],
                ['key' => 'phone', 'label' => 'Phone'],
                ['key' => 'specialization', 'label' => 'Specialization'],
                ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ],
            'filters' => [
                'q' => ['type' => 'search', 'label' => 'Search teachers'],
                'school_branch_id' => ['type' => 'select', 'label' => 'Branch', 'options' => $this->branchSelectOptions()],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.resources.form', $this->formPayload(new Teacher(), route('admin.teachers.store'), 'POST', 'Add Teacher'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $subjectIds = $data['subject_ids'] ?? [];
        $classIds = $data['class_ids'] ?? [];
        unset($data['subject_ids'], $data['class_ids']);

        $teacher = DB::transaction(function () use ($request, $data, $subjectIds, $classIds) {
            $data['school_id'] = $this->schoolId();
            $data['photo'] = $this->storeUploadedImage($request, 'photo', 'teachers');

            $user = User::create([
                'school_id' => $this->schoolId(),
                'school_branch_id' => $data['school_branch_id'] ?? null,
                'role_id' => Role::where('slug', 'teacher')->value('id'),
                'name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make('password'),
                'status' => $data['status'],
            ]);

            $teacher = Teacher::create($data + ['user_id' => $user->id]);
            $this->syncAssignments($teacher, $subjectIds, $classIds);

            return $teacher;
        });

        return redirect()->route('admin.teachers.show', $teacher)->with('success', 'Teacher created. Default password is password.');
    }

    public function show(Teacher $teacher): View
    {
        abort_if($teacher->school_id !== $this->schoolId(), 403);
        $teacher->load(['branch', 'subjects', 'classes']);

        return view('admin.teachers.show', [
            'teacher' => $teacher,
            'studentsCount' => Student::whereIn('class_id', $teacher->classes->pluck('id'))->count(),
            'marksCount' => Mark::where('entered_by', $teacher->user_id)->count(),
        ]);
    }

    public function edit(Teacher $teacher): View
    {
        abort_if($teacher->school_id !== $this->schoolId(), 403);
        return view('admin.resources.form', $this->formPayload($teacher, route('admin.teachers.update', $teacher), 'PUT', 'Edit Teacher'));
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        abort_if($teacher->school_id !== $this->schoolId(), 403);
        $data = $this->validated($request, $teacher);
        $subjectIds = $data['subject_ids'] ?? [];
        $classIds = $data['class_ids'] ?? [];
        unset($data['subject_ids'], $data['class_ids']);

        DB::transaction(function () use ($request, $teacher, $data, $subjectIds, $classIds) {
            $data['photo'] = $this->storeUploadedImage($request, 'photo', 'teachers', $teacher->photo);
            $teacher->update($data);
            $this->syncAssignments($teacher, $subjectIds, $classIds);

            $teacher->user?->update([
                'name' => $teacher->full_name,
                'school_branch_id' => $teacher->school_branch_id,
                'email' => $teacher->email,
                'phone' => $teacher->phone,
                'status' => $teacher->status,
            ]);
        });

        return redirect()->route('admin.teachers.show', $teacher)->with('success', 'Teacher updated.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        abort_if($teacher->school_id !== $this->schoolId(), 403);
        DB::transaction(function () use ($teacher) {
            $user = $teacher->user;
            $teacher->delete();
            $user?->delete();
        });

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher deleted.');
    }

    public function myClasses(): View
    {
        $teacher = $this->currentTeacherProfile();
        abort_unless($teacher, 403);

        $classIds = $this->teacherAssignedClassIds($teacher);
        $classes = SchoolClass::with(['sections' => fn ($query) => $query->orderBy('name')])
            ->withCount('students')
            ->where('school_id', $teacher->school_id)
            ->whereIn('id', $classIds)
            ->orderBy('sort_order')
            ->paginate(12);

        return view('teacher.classes', compact('teacher', 'classes'));
    }

    public function mySubjects(): View
    {
        $teacher = $this->currentTeacherProfile();
        abort_unless($teacher, 403);

        $subjectIds = $this->teacherAssignedSubjectIds($teacher);
        $subjects = Subject::where('school_id', $teacher->school_id)
            ->whereIn('id', $subjectIds)
            ->orderBy('name')
            ->paginate(12);

        $subjectAssignments = DB::table('teacher_subjects')
            ->leftJoin('classes', 'classes.id', '=', 'teacher_subjects.class_id')
            ->leftJoin('sections', 'sections.id', '=', 'teacher_subjects.section_id')
            ->where('teacher_subjects.teacher_id', $teacher->id)
            ->select([
                'teacher_subjects.subject_id',
                'classes.id as class_id',
                'classes.name as class_name',
                'sections.name as section_name',
            ])
            ->get()
            ->groupBy('subject_id');

        return view('teacher.subjects', compact('teacher', 'subjects', 'subjectAssignments'));
    }

    public function students(Request $request): View
    {
        $teacher = $this->currentTeacherProfile();
        abort_unless($teacher, 403);

        $classIds = $this->teacherAssignedClassIds($teacher);
        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');
        $accessDenied = false;

        if ($classId && ! $this->teacherCanAccessClass($teacher, $classId)) {
            $accessDenied = true;
        }

        if ($classId && $sectionId && ! $this->teacherCanAccessSection($teacher, $classId, $sectionId)) {
            $accessDenied = true;
        }

        $students = Student::with(['class', 'section'])
            ->where('school_id', $teacher->school_id)
            ->whereIn('class_id', $classIds)
            ->when(! $accessDenied && $classId, fn ($q) => $q->where('class_id', $classId))
            ->when(! $accessDenied && $sectionId, fn ($q) => $q->where('section_id', $sectionId))
            ->when($request->q, fn ($q, $term) => $q->where(function ($sub) use ($term) {
                $sub->where('full_name', 'like', "%{$term}%")
                    ->orWhere('admission_number', 'like', "%{$term}%")
                    ->orWhere('father_name', 'like', "%{$term}%")
                    ->orWhere('roll_number', 'like', "%{$term}%");
            }))
            ->orderBy('class_id')
            ->orderBy('section_id')
            ->orderBy('roll_number')
            ->paginate(15)
            ->withQueryString();

        if ($accessDenied) {
            $students->setCollection(collect());
        }

        $classes = SchoolClass::where('school_id', $teacher->school_id)
            ->whereIn('id', $classIds)
            ->orderBy('sort_order')
            ->get();
        $sections = Section::where('school_id', $teacher->school_id)
            ->whereIn('class_id', $classIds)
            ->orderBy('name')
            ->get();

        return view('teacher.students', compact('teacher', 'students', 'classes', 'sections', 'classId', 'sectionId', 'accessDenied'));
    }

    private function validated(Request $request, ?Teacher $teacher = null): array
    {
        return $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'school_branch_id' => [$this->branchSelectOptions()->isNotEmpty() ? 'required' : 'nullable', Rule::exists('school_branches', 'id')->where('school_id', $this->schoolId())],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($teacher?->user_id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', 'string', 'max:30'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'specialization' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'joining_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:active,inactive'],
            'subject_ids' => ['nullable', 'array'],
            'subject_ids.*' => [Rule::exists('subjects', 'id')->where('school_id', $this->schoolId())],
            'class_ids' => ['nullable', 'array'],
            'class_ids.*' => [Rule::exists('classes', 'id')->where('school_id', $this->schoolId())],
        ]);
    }

    private function syncAssignments(Teacher $teacher, array $subjectIds, array $classIds): void
    {
        DB::table('teacher_subjects')->where('teacher_id', $teacher->id)->delete();

        foreach ($subjectIds as $subjectId) {
            $targets = $classIds ?: [null];
            foreach ($targets as $classId) {
                DB::table('teacher_subjects')->insert([
                    'teacher_id' => $teacher->id,
                    'subject_id' => $subjectId,
                    'class_id' => $classId,
                    'section_id' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function formPayload(Teacher $teacher, string $action, string $method, string $title): array
    {
        return [
            'title' => $title,
            'subtitle' => 'Teacher profile, portal login, subject specialization, and assignments.',
            'action' => $action,
            'method' => $method,
            'model' => $teacher,
            'backRoute' => route('admin.teachers.index'),
            'enctype' => true,
            'fields' => [
                ['name' => 'full_name', 'label' => 'Full Name', 'required' => true],
                ['name' => 'school_branch_id', 'label' => 'Branch / Campus', 'type' => 'select', 'required' => $this->branchSelectOptions()->isNotEmpty(), 'options' => $this->branchSelectOptions()],
                ['name' => 'email', 'label' => 'Portal Email', 'type' => 'email', 'required' => true],
                ['name' => 'phone', 'label' => 'Phone'],
                ['name' => 'gender', 'label' => 'Gender', 'type' => 'select', 'options' => ['male' => 'Male', 'female' => 'Female', 'other' => 'Other']],
                ['name' => 'qualification', 'label' => 'Qualification'],
                ['name' => 'specialization', 'label' => 'Subject Specialization'],
                ['name' => 'joining_date', 'label' => 'Joining Date', 'type' => 'date'],
                ['name' => 'salary', 'label' => 'Salary', 'type' => 'number'],
                ['name' => 'subject_ids[]', 'label' => 'Assigned Subjects', 'type' => 'select', 'multiple' => true, 'options' => Subject::where('school_id', $this->schoolId())->pluck('name', 'id'), 'selected' => $teacher->exists ? $teacher->subjects()->pluck('subjects.id')->unique()->all() : []],
                ['name' => 'class_ids[]', 'label' => 'Assigned Classes', 'type' => 'select', 'multiple' => true, 'options' => SchoolClass::where('school_id', $this->schoolId())->pluck('name', 'id'), 'selected' => $teacher->exists ? $teacher->classes()->pluck('classes.id')->unique()->all() : []],
                ['name' => 'address', 'label' => 'Address', 'type' => 'textarea', 'span' => 12],
                ['name' => 'photo', 'label' => 'Teacher Photo', 'type' => 'file'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
            ],
        ];
    }
}
