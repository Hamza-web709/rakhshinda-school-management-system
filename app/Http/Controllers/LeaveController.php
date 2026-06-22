<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeaveController extends Controller
{
    public function index(Request $request): View
    {
        $role = auth()->user()->role?->slug;

        $query = LeaveRequest::with(['student.class', 'user', 'reviewer'])->where('school_id', $this->schoolId());

        if ($role === 'student') {
            $student = $this->currentStudentProfile();
            if (! $student) {
                return view('student.missing-profile');
            }
            $query->where('student_id', $student->id);
        } elseif ($role === 'parent') {
            $parent = $this->currentParentProfile();
            if (! $parent) {
                return view('parent.missing-profile');
            }
            $query->whereIn('student_id', $parent->students->pluck('id'));
        } elseif ($role === 'teacher') {
            $query->where('user_id', auth()->id());
        } else {
            $query->when($request->status, fn ($q, $status) => $q->where('status', $status))
                ->when($request->date, fn ($q, $date) => $q->whereDate('from_date', '<=', $date)->whereDate('to_date', '>=', $date))
                ->when($request->student_id, fn ($q, $id) => $q->where('student_id', $id))
                ->when($request->q, fn ($q, $term) => $q->where(function ($sub) use ($term) {
                    $sub->whereHas('student', fn ($student) => $student->where('full_name', 'like', "%{$term}%"))
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$term}%"));
                }));
        }

        $leaves = $query->latest()->paginate(12)->withQueryString();
        $students = $role === 'admin'
            ? Student::where('school_id', $this->schoolId())->orderBy('full_name')->get()
            : collect();

        return view('admin.leaves.index', compact('leaves', 'students'));
    }

    public function create(): View
    {
        $students = collect();
        if (auth()->user()->hasRole('student')) {
            $student = $this->currentStudentProfile();
            if (! $student) {
                return view('student.missing-profile');
            }
        } elseif (auth()->user()->hasRole('parent')) {
            $parent = $this->currentParentProfile();
            if (! $parent) {
                return view('parent.missing-profile');
            }
            $students = $parent->students->pluck('full_name', 'id');
        }

        $fields = [
            ['name' => 'from_date', 'label' => 'From Date', 'type' => 'date', 'required' => true],
            ['name' => 'to_date', 'label' => 'To Date', 'type' => 'date', 'required' => true],
            ['name' => 'reason', 'label' => 'Reason', 'type' => 'textarea', 'span' => 12, 'required' => true],
        ];

        if (auth()->user()->hasRole('parent')) {
            array_unshift($fields, ['name' => 'student_id', 'label' => 'Student', 'type' => 'select', 'required' => true, 'options' => $students]);
        }

        return view('admin.resources.form', [
            'title' => 'Submit Leave Request',
            'subtitle' => 'Select dates and provide a clear reason for approval.',
            'action' => route($this->dashboardPrefix() . '.leaves.store'),
            'method' => 'POST',
            'model' => new LeaveRequest(),
            'backRoute' => route($this->dashboardPrefix() . '.leaves.index'),
            'fields' => $fields,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
            'reason' => ['required', 'string'],
        ];

        if (auth()->user()->hasRole('parent')) {
            $rules['student_id'] = ['required', Rule::exists('students', 'id')->where('school_id', $this->schoolId())];
        }

        $data = $request->validate($rules);

        if (auth()->user()->hasRole('teacher')) {
            LeaveRequest::create($data + [
                'school_id' => $this->schoolId(),
                'student_id' => null,
                'user_id' => auth()->id(),
                'status' => 'pending',
            ]);

            return redirect()->route('teacher.leaves.index')->with('success', 'Leave request submitted.');
        }

        if (auth()->user()->hasRole('student')) {
            $student = $this->currentStudentProfile();
            if (! $student) {
                return redirect()->route('student.dashboard')->withErrors(['student' => 'Student profile is not linked to this account yet.']);
            }
            $data['student_id'] = $student->id;
        } else {
            $student = Student::findOrFail($data['student_id']);
        }

        if (auth()->user()->hasRole('parent')) {
            $parent = $this->currentParentProfile();
            if (! $parent) {
                return redirect()->route('parent.dashboard')->withErrors(['parent' => 'Parent profile is not linked to this account yet.']);
            }
            abort_unless($parent->students->contains('id', $student->id), 403);
        }

        LeaveRequest::create($data + [
            'school_id' => $student->school_id,
            'user_id' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route($this->dashboardPrefix() . '.leaves.index')->with('success', 'Leave request submitted.');
    }

    public function updateStatus(Request $request, LeaveRequest $leave): RedirectResponse
    {
        abort_if($leave->school_id !== $this->schoolId(), 403);

        if (auth()->user()->hasRole('teacher')) {
            $teacher = $this->currentTeacherProfile();
            $student = $leave->student;

            abort_unless($student && $this->teacherCanAccessSection($teacher, $student->class_id, $student->section_id), 403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected,pending'],
            'remarks' => ['nullable', 'string'],
        ]);

        $leave->update($data + ['reviewed_by' => auth()->id()]);

        return back()->with('success', 'Leave status updated.');
    }

    public function destroy(LeaveRequest $leave): RedirectResponse
    {
        abort_if($leave->school_id !== $this->schoolId(), 403);
        $leave->delete();
        return back()->with('success', 'Leave request deleted.');
    }
}
