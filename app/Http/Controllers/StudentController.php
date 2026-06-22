<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\SchoolParent;
use App\Models\Section;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $students = Student::with(['class', 'section', 'parents'])
            ->with('branch')
            ->where('school_id', $this->schoolId())
            ->when($request->school_branch_id, fn ($q, $id) => $q->where('school_branch_id', $id))
            ->when($request->q, fn ($q, $term) => $q->where(fn ($sub) => $sub
                ->where('full_name', 'like', "%{$term}%")
                ->orWhere('admission_number', 'like', "%{$term}%")
                ->orWhere('father_name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('roll_number', 'like', "%{$term}%")))
            ->when($request->class_id, fn ($q, $id) => $q->where('class_id', $id))
            ->when($request->section_id, fn ($q, $id) => $q->where('section_id', $id))
            ->when($request->gender, fn ($q, $gender) => $q->where('gender', $gender))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.resources.index', $this->resourceIndexPayload($students));
    }

    public function create(): View
    {
        return view('admin.resources.form', $this->formPayload(new Student(), route('admin.students.store'), 'POST', 'Add Student'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $parentIds = $data['parent_ids'] ?? [];
        unset($data['parent_ids']);

        $student = DB::transaction(function () use ($request, $data, $parentIds) {
            $data['school_id'] = $this->schoolId();
            $data['photo'] = $this->storeUploadedImage($request, 'photo', 'students');

            $user = User::create([
                'school_id' => $this->schoolId(),
                'school_branch_id' => $data['school_branch_id'] ?? null,
                'role_id' => Role::where('slug', 'student')->value('id'),
                'name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make('password'),
                'status' => $data['status'],
            ]);

            $student = Student::create($data + ['user_id' => $user->id]);
            $student->parents()->sync($parentIds);

            return $student;
        });

        return redirect()->route('admin.students.show', $student)->with('success', 'Student created. Default password is password.');
    }

    public function show(Student $student): View
    {
        $student->load(['branch', 'class', 'section', 'parents', 'attendances', 'marks.exam', 'marks.subject', 'fees.payments']);
        abort_if($student->school_id !== $this->schoolId(), 403);

        return view('admin.students.show', [
            'student' => $student,
            'notices' => Notice::where('school_id', $student->school_id)->whereIn('audience', ['all', 'student'])->latest('notice_date')->take(5)->get(),
            'exam' => Exam::where('school_id', $student->school_id)->latest('exam_date')->first(),
        ]);
    }

    public function edit(Student $student): View
    {
        abort_if($student->school_id !== $this->schoolId(), 403);
        return view('admin.resources.form', $this->formPayload($student, route('admin.students.update', $student), 'PUT', 'Edit Student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        abort_if($student->school_id !== $this->schoolId(), 403);
        $data = $this->validated($request, $student);
        $parentIds = $data['parent_ids'] ?? [];
        unset($data['parent_ids']);

        DB::transaction(function () use ($request, $student, $data, $parentIds) {
            $data['photo'] = $this->storeUploadedImage($request, 'photo', 'students', $student->photo);
            $student->update($data);
            $student->parents()->sync($parentIds);

            $student->user?->update([
                'name' => $student->full_name,
                'school_branch_id' => $student->school_branch_id,
                'email' => $student->email,
                'phone' => $student->phone,
                'status' => $student->status,
            ]);
        });

        return redirect()->route('admin.students.show', $student)->with('success', 'Student updated.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        abort_if($student->school_id !== $this->schoolId(), 403);
        DB::transaction(function () use ($student) {
            $user = $student->user;
            $student->delete();
            $user?->delete();
        });

        return redirect()->route('admin.students.index')->with('success', 'Student deleted.');
    }

    public function export()
    {
        $students = Student::with(['branch', 'class', 'section'])->where('school_id', $this->schoolId())->get();

        return response()->streamDownload(function () use ($students) {
            echo "Admission Number,Name,Branch,Class,Section,Roll Number,Phone,Status\n";
            foreach ($students as $student) {
                echo implode(',', [
                    $student->admission_number,
                    $student->full_name,
                    $student->branch?->name,
                    $student->class?->name,
                    $student->section?->name,
                    $student->roll_number,
                    $student->phone,
                    $student->status,
                ]) . "\n";
            }
        }, 'students.csv', ['Content-Type' => 'text/csv']);
    }

    public function portalProfile(): View
    {
        return $this->portalView('student.profile');
    }

    public function portalAttendance(Request $request): View
    {
        $student = $this->studentPortalProfile(['class', 'section']);

        if (! $student) {
            return view('student.missing-profile');
        }

        $query = $student->attendances()
            ->with(['class', 'section'])
            ->where('school_id', $student->school_id)
            ->when($request->month, fn ($q, $month) => $q->where('attendance_date', 'like', "{$month}%"))
            ->when($request->from_date, fn ($q, $date) => $q->whereDate('attendance_date', '>=', $date))
            ->when($request->to_date, fn ($q, $date) => $q->whereDate('attendance_date', '<=', $date));

        $summaryQuery = clone $query;
        $summaryRecords = $summaryQuery->get();

        return view('student.attendance', [
            'student' => $student,
            'attendances' => $query->latest('attendance_date')->paginate(15)->withQueryString(),
            'attendanceSummary' => [
                'total' => $summaryRecords->count(),
                'present' => $summaryRecords->where('status', 'present')->count(),
                'absent' => $summaryRecords->where('status', 'absent')->count(),
                'late' => $summaryRecords->where('status', 'late')->count(),
                'leave' => $summaryRecords->where('status', 'leave')->count(),
                'percentage' => $summaryRecords->count()
                    ? round((($summaryRecords->whereIn('status', ['present', 'late'])->count()) / $summaryRecords->count()) * 100, 1)
                    : 0,
            ],
        ]);
    }

    public function portalMarks(Request $request): View
    {
        $student = $this->studentPortalProfile(['class', 'section']);

        if (! $student) {
            return view('student.missing-profile');
        }

        $marksQuery = $student->marks()
            ->with(['exam', 'subject'])
            ->where('school_id', $student->school_id)
            ->when($request->exam_id, fn ($q, $id) => $q->where('exam_id', $id))
            ->when($request->subject_id, fn ($q, $id) => $q->where('subject_id', $id));
        $summaryMarks = (clone $marksQuery)->get();
        $totalMarks = $summaryMarks->sum('total_marks');
        $obtainedMarks = $summaryMarks->sum('obtained_marks');

        return view('student.marks', [
            'student' => $student,
            'marks' => $marksQuery->latest()->paginate(15)->withQueryString(),
            'exams' => Exam::where('school_id', $student->school_id)
                ->whereHas('marks', fn ($q) => $q->where('student_id', $student->id))
                ->latest('exam_date')
                ->get(),
            'subjects' => \App\Models\Subject::where('school_id', $student->school_id)
                ->whereHas('marks', fn ($q) => $q->where('student_id', $student->id))
                ->orderBy('name')
                ->get(),
            'resultSummary' => [
                'total' => $totalMarks,
                'obtained' => $obtainedMarks,
                'percentage' => $totalMarks ? round(($obtainedMarks / $totalMarks) * 100, 1) : 0,
                'result' => $summaryMarks->isEmpty() ? 'pending' : ($summaryMarks->contains(fn (Mark $mark) => $mark->result === 'fail') ? 'fail' : 'pass'),
            ],
            'selectedExam' => $request->exam_id ? Exam::where('school_id', $student->school_id)->find($request->exam_id) : null,
        ]);
    }

    public function portalFees(Request $request): View
    {
        $student = $this->studentPortalProfile(['class', 'section']);

        if (! $student) {
            return view('student.missing-profile');
        }

        $feesQuery = $student->fees()
            ->with('payments')
            ->where('school_id', $student->school_id)
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->month, fn ($q, $month) => $q->where('month', $month));
        $allFees = $student->fees()->with('payments')->where('school_id', $student->school_id)->get();

        return view('student.fees', [
            'student' => $student,
            'fees' => $feesQuery->latest()->paginate(15)->withQueryString(),
            'feeSummary' => [
                'total' => $allFees->sum(fn (Fee $fee) => (float) $fee->amount),
                'paid' => $allFees->sum(fn (Fee $fee) => $fee->paidAmount()),
                'pending' => $allFees->sum(fn (Fee $fee) => $fee->balance()),
                'overdue' => $allFees
                    ->filter(fn (Fee $fee) => $fee->status === 'overdue' || ($fee->due_date && $fee->due_date->isPast() && $fee->balance() > 0))
                    ->sum(fn (Fee $fee) => $fee->balance()),
            ],
        ]);
    }

    public function portalNotices(): View
    {
        $student = $this->studentPortalProfile(['class', 'section']);

        if (! $student) {
            return view('student.missing-profile');
        }

        $notices = Notice::where('school_id', $student->school_id)
            ->where('status', 'published')
            ->where(fn ($q) => $q->whereIn('audience', ['all', 'student'])->orWhere('class_id', $student->class_id))
            ->latest('notice_date')
            ->paginate(10);
        return view('student.notices', compact('student', 'notices'));
    }

    private function portalView(string $view): View
    {
        $student = $this->studentPortalProfile(['class', 'section', 'parents']);

        if (! $student) {
            return view('student.missing-profile');
        }

        return view($view, compact('student'));
    }

    private function studentPortalProfile(array $with = []): ?Student
    {
        return Student::with($with)
            ->where('user_id', auth()->id())
            ->where('school_id', $this->schoolId())
            ->first();
    }

    private function validated(Request $request, ?Student $student = null): array
    {
        $studentId = $student?->id;
        $userId = $student?->user_id;

        $data = $request->validate([
            'admission_number' => ['required', 'string', 'max:50', Rule::unique('students')->where('school_id', $this->schoolId())->ignore($studentId)],
            'school_branch_id' => [$this->branchSelectOptions()->isNotEmpty() ? 'required' : 'nullable', Rule::exists('school_branches', 'id')->where('school_id', $this->schoolId())],
            'full_name' => ['required', 'string', 'max:255'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'address' => ['nullable', 'string'],
            'class_id' => ['required', Rule::exists('classes', 'id')->where('school_id', $this->schoolId())],
            'section_id' => ['required', Rule::exists('sections', 'id')->where('school_id', $this->schoolId())],
            'roll_number' => ['nullable', 'string', 'max:30'],
            'admission_date' => ['nullable', 'date'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:active,inactive'],
            'parent_ids' => ['nullable', 'array'],
            'parent_ids.*' => [Rule::exists('parents', 'id')->where('school_id', $this->schoolId())],
        ]);

        $sectionMatchesClass = Section::where('school_id', $this->schoolId())
            ->where('class_id', $data['class_id'])
            ->where('id', $data['section_id'])
            ->exists();

        if (! $sectionMatchesClass) {
            back()->withInput()->withErrors(['section_id' => 'Selected section does not belong to the selected class.'])->throwResponse();
        }

        return $data;
    }

    private function resourceIndexPayload($students): array
    {
        $sectionOptions = Section::where('school_id', $this->schoolId())
            ->when(request('class_id'), fn ($query, $classId) => $query->where('class_id', $classId))
            ->orderBy('name')
            ->get()
            ->unique('name')
            ->pluck('name', 'id');

        return [
            'title' => 'Students',
            'subtitle' => 'Manage admissions, class placement, guardians, and student records.',
            'items' => $students,
            'routePrefix' => 'admin.students',
            'createLabel' => 'Add Student',
            'createRoute' => route('admin.students.create'),
            'exportRoute' => route('admin.students.export'),
            'extraActions' => [
                [
                    'label' => 'Bulk Import',
                    'url' => route('admin.students.import.index'),
                    'icon' => 'bi-upload',
                    'class' => 'ss-btn-soft',
                ],
                [
                    'label' => 'Bulk Photos',
                    'url' => route('admin.students.photos.import.index'),
                    'icon' => 'bi-card-image',
                    'class' => 'ss-btn-soft',
                ],
            ],
            'columns' => [
                ['key' => 'admission_number', 'label' => 'Admission #'],
                ['key' => 'full_name', 'label' => 'Student'],
                ['key' => 'branch.name', 'label' => 'Branch'],
                ['key' => 'father_name', 'label' => 'Father Name'],
                ['key' => 'class.name', 'label' => 'Class'],
                ['key' => 'section.name', 'label' => 'Section'],
                ['key' => 'roll_number', 'label' => 'Roll'],
                ['key' => 'phone', 'label' => 'Phone'],
                ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ],
            'filters' => [
                'q' => ['type' => 'search', 'label' => 'Search students'],
                'school_branch_id' => ['type' => 'select', 'label' => 'Branch', 'options' => $this->branchSelectOptions()],
                'class_id' => ['type' => 'select', 'label' => 'Class', 'options' => SchoolClass::where('school_id', $this->schoolId())->pluck('name', 'id')],
                'section_id' => ['type' => 'select', 'label' => 'Section', 'options' => $sectionOptions],
                'gender' => ['type' => 'select', 'label' => 'Gender', 'options' => ['male' => 'Male', 'female' => 'Female', 'other' => 'Other']],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
            ],
        ];
    }

    private function formPayload(Student $student, string $action, string $method, string $title): array
    {
        $parents = SchoolParent::where('school_id', $this->schoolId())->pluck('full_name', 'id');
        $sections = Section::where('school_id', $this->schoolId())->orderBy('name')->get();
        return [
            'title' => $title,
            'subtitle' => 'Student record, portal login, class assignment, and guardian links.',
            'action' => $action,
            'method' => $method,
            'model' => $student,
            'backRoute' => route('admin.students.index'),
            'enctype' => true,
            'fields' => [
                ['name' => 'admission_number', 'label' => 'Admission Number', 'required' => true],
                ['name' => 'school_branch_id', 'label' => 'Branch / Campus', 'type' => 'select', 'required' => $this->branchSelectOptions()->isNotEmpty(), 'options' => $this->branchSelectOptions()],
                ['name' => 'full_name', 'label' => 'Full Name', 'required' => true],
                ['name' => 'email', 'label' => 'Portal Email', 'type' => 'email', 'required' => true],
                ['name' => 'phone', 'label' => 'Phone'],
                ['name' => 'father_name', 'label' => 'Father Name'],
                ['name' => 'mother_name', 'label' => 'Mother Name'],
                ['name' => 'gender', 'label' => 'Gender', 'type' => 'select', 'options' => ['male' => 'Male', 'female' => 'Female', 'other' => 'Other']],
                ['name' => 'date_of_birth', 'label' => 'Date of Birth', 'type' => 'date'],
                ['name' => 'class_id', 'label' => 'Class', 'type' => 'select', 'required' => true, 'options' => SchoolClass::where('school_id', $this->schoolId())->pluck('name', 'id')],
                [
                    'name' => 'section_id',
                    'label' => 'Section',
                    'type' => 'select',
                    'required' => true,
                    'options' => $sections->mapWithKeys(fn ($section) => [$section->id => 'Section '.$section->name])->all(),
                    'optionData' => $sections->mapWithKeys(fn ($section) => [$section->id => ['section-class-id' => $section->class_id, 'section-name' => $section->name]])->all(),
                ],
                ['name' => 'roll_number', 'label' => 'Roll Number'],
                ['name' => 'admission_date', 'label' => 'Admission Date', 'type' => 'date'],
                ['name' => 'parent_ids[]', 'label' => 'Linked Parents', 'type' => 'select', 'multiple' => true, 'options' => $parents, 'selected' => $student->exists ? $student->parents()->pluck('parents.id')->all() : []],
                ['name' => 'address', 'label' => 'Address', 'type' => 'textarea', 'span' => 12],
                ['name' => 'photo', 'label' => 'Student Photo', 'type' => 'file', 'span' => 6],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
            ],
        ];
    }
}
