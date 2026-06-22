<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\Role;
use App\Models\SchoolParent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ParentController extends Controller
{
    public function index(Request $request): View
    {
        $parents = SchoolParent::with(['branch', 'students'])
            ->where('school_id', $this->schoolId())
            ->when($request->school_branch_id, fn ($q, $id) => $q->where('school_branch_id', $id))
            ->when($request->q, fn ($q, $term) => $q->where(fn ($sub) => $sub
                ->where('full_name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.resources.index', [
            'title' => 'Parents',
            'subtitle' => 'Manage guardian profiles, portal logins, and student links.',
            'items' => $parents,
            'routePrefix' => 'admin.parents',
            'createLabel' => 'Add Parent',
            'createRoute' => route('admin.parents.create'),
            'columns' => [
                ['key' => 'full_name', 'label' => 'Parent'],
                ['key' => 'branch.name', 'label' => 'Branch'],
                ['key' => 'email', 'label' => 'Email'],
                ['key' => 'phone', 'label' => 'Phone'],
                ['key' => 'relationship', 'label' => 'Relationship'],
                ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ],
            'filters' => [
                'q' => ['type' => 'search', 'label' => 'Search parents'],
                'school_branch_id' => ['type' => 'select', 'label' => 'Branch', 'options' => $this->branchSelectOptions()],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.resources.form', $this->formPayload(new SchoolParent(), route('admin.parents.store'), 'POST', 'Add Parent'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $studentIds = $data['student_ids'] ?? [];
        unset($data['student_ids']);

        $parent = DB::transaction(function () use ($data, $studentIds) {
            $data['school_id'] = $this->schoolId();

            $user = User::create([
                'school_id' => $this->schoolId(),
                'school_branch_id' => $data['school_branch_id'] ?? null,
                'role_id' => Role::where('slug', 'parent')->value('id'),
                'name' => $data['full_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make('password'),
                'status' => $data['status'],
            ]);

            $parent = SchoolParent::create($data + ['user_id' => $user->id]);
            $parent->students()->sync($studentIds);

            return $parent;
        });

        return redirect()->route('admin.parents.show', $parent)->with('success', 'Parent created. Default password is password.');
    }

    public function show(SchoolParent $parent): View
    {
        abort_if($parent->school_id !== $this->schoolId(), 403);
        $parent->load(['branch', 'students.class', 'students.section']);

        return view('admin.parents.show', compact('parent'));
    }

    public function edit(SchoolParent $parent): View
    {
        abort_if($parent->school_id !== $this->schoolId(), 403);
        return view('admin.resources.form', $this->formPayload($parent, route('admin.parents.update', $parent), 'PUT', 'Edit Parent'));
    }

    public function update(Request $request, SchoolParent $parent): RedirectResponse
    {
        abort_if($parent->school_id !== $this->schoolId(), 403);
        $data = $this->validated($request, $parent);
        $studentIds = $data['student_ids'] ?? [];
        unset($data['student_ids']);

        DB::transaction(function () use ($parent, $data, $studentIds) {
            $parent->update($data);
            $parent->students()->sync($studentIds);

            $parent->user?->update([
                'name' => $parent->full_name,
                'school_branch_id' => $parent->school_branch_id,
                'email' => $parent->email,
                'phone' => $parent->phone,
                'status' => $parent->status,
            ]);
        });

        return redirect()->route('admin.parents.show', $parent)->with('success', 'Parent updated.');
    }

    public function destroy(SchoolParent $parent): RedirectResponse
    {
        abort_if($parent->school_id !== $this->schoolId(), 403);
        DB::transaction(function () use ($parent) {
            $user = $parent->user;
            $parent->delete();
            $user?->delete();
        });

        return redirect()->route('admin.parents.index')->with('success', 'Parent deleted.');
    }

    public function childProfile(Student $student): View
    {
        $parent = $this->portalParent();
        if (! $parent) {
            return view('parent.missing-profile');
        }

        $student = $this->authorizedChild($student, $parent, ['class', 'section', 'parents']);

        return view('parent.child-profile', compact('parent', 'student'));
    }

    public function childAttendance(Request $request, Student $student): View
    {
        $parent = $this->portalParent();
        if (! $parent) {
            return view('parent.missing-profile');
        }

        $student = $this->authorizedChild($student, $parent, ['class', 'section']);

        $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $baseQuery = Attendance::with(['class', 'section'])
            ->where('school_id', $parent->school_id)
            ->where('student_id', $student->id)
            ->when($request->month, fn ($query, $month) => $query->where('attendance_date', 'like', "{$month}%"))
            ->when($request->from_date, fn ($query, $date) => $query->whereDate('attendance_date', '>=', $date))
            ->when($request->to_date, fn ($query, $date) => $query->whereDate('attendance_date', '<=', $date));

        $summaryRecords = (clone $baseQuery)->get();
        $total = $summaryRecords->count();
        $attendanceSummary = [
            'total' => $total,
            'present' => $summaryRecords->where('status', 'present')->count(),
            'absent' => $summaryRecords->where('status', 'absent')->count(),
            'late' => $summaryRecords->where('status', 'late')->count(),
            'leave' => $summaryRecords->where('status', 'leave')->count(),
            'percentage' => $total ? round(($summaryRecords->whereIn('status', ['present', 'late'])->count() / $total) * 100, 1) : 0,
        ];

        $attendances = $baseQuery->latest('attendance_date')->paginate(15)->withQueryString();

        return view('parent.child-attendance', compact('parent', 'student', 'attendances', 'attendanceSummary'));
    }

    public function childResult(Request $request, Student $student): View
    {
        $parent = $this->portalParent();
        if (! $parent) {
            return view('parent.missing-profile');
        }

        $student = $this->authorizedChild($student, $parent, ['class', 'section']);

        $request->validate([
            'exam_id' => ['nullable', Rule::exists('exams', 'id')->where('school_id', $parent->school_id)],
        ]);

        $exams = Exam::where('school_id', $parent->school_id)->latest('exam_date')->get();
        $selectedExam = $request->exam_id ? $exams->firstWhere('id', (int) $request->exam_id) : null;

        $baseQuery = Mark::with(['exam', 'subject'])
            ->where('school_id', $parent->school_id)
            ->where('student_id', $student->id)
            ->when($request->exam_id, fn ($query, $examId) => $query->where('exam_id', $examId));

        $summaryMarks = (clone $baseQuery)->get();
        $totalMarks = (float) $summaryMarks->sum('total_marks');
        $obtainedMarks = (float) $summaryMarks->sum('obtained_marks');
        $resultSummary = [
            'subjects' => $summaryMarks->count(),
            'total' => $totalMarks,
            'obtained' => $obtainedMarks,
            'percentage' => $totalMarks > 0 ? round(($obtainedMarks / $totalMarks) * 100, 1) : 0,
            'result' => $summaryMarks->isEmpty() ? 'pending' : ($summaryMarks->contains(fn (Mark $mark) => $mark->result === 'fail') ? 'fail' : 'pass'),
        ];

        $marks = $baseQuery->latest()->paginate(15)->withQueryString();
        $resultCardExam = $selectedExam ?? $summaryMarks->first()?->exam ?? $exams->first();

        return view('parent.child-result', compact('parent', 'student', 'marks', 'exams', 'selectedExam', 'resultSummary', 'resultCardExam'));
    }

    public function childFees(Request $request, Student $student): View
    {
        $parent = $this->portalParent();
        if (! $parent) {
            return view('parent.missing-profile');
        }

        $student = $this->authorizedChild($student, $parent, ['class', 'section']);

        $request->validate([
            'month' => ['nullable', 'string', 'max:20'],
            'status' => ['nullable', 'in:paid,partial,unpaid,overdue'],
        ]);

        $allFees = Fee::with('payments')
            ->where('school_id', $parent->school_id)
            ->where('student_id', $student->id)
            ->get();

        $feeSummary = [
            'total' => (float) $allFees->sum('amount'),
            'paid' => (float) $allFees->sum(fn (Fee $fee) => $fee->paidAmount()),
            'pending' => (float) $allFees->sum(fn (Fee $fee) => $fee->balance()),
            'overdue' => (float) $allFees->where('status', 'overdue')->sum(fn (Fee $fee) => $fee->balance()),
        ];

        $fees = Fee::with('payments')
            ->where('school_id', $parent->school_id)
            ->where('student_id', $student->id)
            ->when($request->month, fn ($query, $month) => $query->where('month', $month))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('parent.child-fees', compact('parent', 'student', 'fees', 'feeSummary'));
    }

    public function notices(Request $request): View
    {
        $parent = $this->portalParent();
        if (! $parent) {
            return view('parent.missing-profile');
        }

        $request->validate([
            'priority' => ['nullable', 'in:normal,important,urgent'],
            'audience' => ['nullable', 'in:all,parent,student'],
        ]);

        $classIds = $parent->students->pluck('class_id')->filter()->unique()->values();

        $notices = Notice::with('class')
            ->where('school_id', $parent->school_id)
            ->where('status', 'published')
            ->where(function ($query) use ($classIds) {
                $query->whereIn('audience', ['all', 'parent']);

                if ($classIds->isNotEmpty()) {
                    $query->orWhereIn('class_id', $classIds);
                }
            })
            ->when($request->priority, fn ($query, $priority) => $query->where('priority', $priority))
            ->when($request->audience, fn ($query, $audience) => $query->where('audience', $audience))
            ->latest('notice_date')
            ->paginate(10);

        return view('parent.notices', compact('parent', 'notices'));
    }

    private function portalParent(): ?SchoolParent
    {
        return $this->currentParentProfile()?->loadMissing(['students.class', 'students.section']);
    }

    private function authorizedChild(Student $student, SchoolParent $parent, array $relations = []): Student
    {
        abort_unless($student->school_id === $parent->school_id && $this->parentCanAccessStudent($parent, $student), 403);

        return $student->load($relations);
    }

    private function validated(Request $request, ?SchoolParent $parent = null): array
    {
        return $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'school_branch_id' => [$this->branchSelectOptions()->isNotEmpty() ? 'required' : 'nullable', Rule::exists('school_branches', 'id')->where('school_id', $this->schoolId())],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($parent?->user_id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'cnic' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'relationship' => ['required', 'in:father,mother,guardian'],
            'status' => ['required', 'in:active,inactive'],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => [Rule::exists('students', 'id')->where('school_id', $this->schoolId())],
        ]);
    }

    private function formPayload(SchoolParent $parent, string $action, string $method, string $title): array
    {
        return [
            'title' => $title,
            'subtitle' => 'Guardian record, portal access, and linked children.',
            'action' => $action,
            'method' => $method,
            'model' => $parent,
            'backRoute' => route('admin.parents.index'),
            'fields' => [
                ['name' => 'full_name', 'label' => 'Full Name', 'required' => true],
                ['name' => 'school_branch_id', 'label' => 'Branch / Campus', 'type' => 'select', 'required' => $this->branchSelectOptions()->isNotEmpty(), 'options' => $this->branchSelectOptions()],
                ['name' => 'email', 'label' => 'Portal Email', 'type' => 'email', 'required' => true],
                ['name' => 'phone', 'label' => 'Phone'],
                ['name' => 'cnic', 'label' => 'CNIC'],
                ['name' => 'relationship', 'label' => 'Relationship', 'type' => 'select', 'options' => ['father' => 'Father', 'mother' => 'Mother', 'guardian' => 'Guardian']],
                ['name' => 'student_ids[]', 'label' => 'Linked Students', 'type' => 'select', 'multiple' => true, 'options' => Student::where('school_id', $this->schoolId())->pluck('full_name', 'id'), 'selected' => $parent->exists ? $parent->students()->pluck('students.id')->all() : []],
                ['name' => 'address', 'label' => 'Address', 'type' => 'textarea', 'span' => 12],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
            ],
        ];
    }
}
