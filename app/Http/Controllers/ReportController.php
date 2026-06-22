<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Teacher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index', [
            'students' => Student::where('school_id', $this->schoolId())->count(),
            'attendance' => Attendance::where('school_id', $this->schoolId())->count(),
            'marks' => Mark::where('school_id', $this->schoolId())->count(),
            'fees' => Fee::where('school_id', $this->schoolId())->count(),
            'classes' => SchoolClass::where('school_id', $this->schoolId())->orderBy('sort_order')->get(),
            'sections' => Section::where('school_id', $this->schoolId())->orderBy('name')->get(),
            'exams' => Exam::where('school_id', $this->schoolId())->latest('exam_date')->get(),
            'branches' => $this->branchSelectOptions(),
            'studentsList' => Student::with('branch')->where('school_id', $this->schoolId())->orderBy('full_name')->get(),
            'feesList' => Fee::with(['branch', 'student'])->where('school_id', $this->schoolId())->latest()->take(50)->get(),
        ]);
    }

    public function students(Request $request)
    {
        $students = Student::with(['branch', 'class', 'section'])->where('school_id', $this->schoolId())
            ->when($request->school_branch_id, fn ($q, $id) => $q->where('school_branch_id', $id))
            ->when($request->class_id, fn ($q, $id) => $q->where('class_id', $id))
            ->when($request->section_id, fn ($q, $id) => $q->where('section_id', $id))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->orderBy('full_name')
            ->get();

        return Pdf::loadView('reports.students', ['students' => $students, 'school' => auth()->user()->school])->download('student-list.pdf');
    }

    public function attendance(Request $request)
    {
        $attendances = Attendance::with(['branch', 'student', 'class', 'section'])->where('school_id', $this->schoolId())
            ->when($request->school_branch_id, fn ($q, $id) => $q->where('school_branch_id', $id))
            ->when($request->month, fn ($q, $month) => $q->where('attendance_date', 'like', "{$month}%"))
            ->when($request->class_id, fn ($q, $id) => $q->where('class_id', $id))
            ->when($request->section_id, fn ($q, $id) => $q->where('section_id', $id))
            ->when($request->student_id, fn ($q, $id) => $q->where('student_id', $id))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest('attendance_date')
            ->get();

        return Pdf::loadView('reports.attendance', ['attendances' => $attendances, 'school' => auth()->user()->school])->download('attendance-report.pdf');
    }

    public function marks(Request $request)
    {
        $marks = Mark::with(['branch', 'student', 'exam', 'subject'])->where('school_id', $this->schoolId())
            ->when($request->school_branch_id, fn ($q, $id) => $q->where('school_branch_id', $id))
            ->when($request->exam_id, fn ($q, $id) => $q->where('exam_id', $id))
            ->when($request->class_id, fn ($q, $id) => $q->where('class_id', $id))
            ->when($request->section_id, fn ($q, $id) => $q->where('section_id', $id))
            ->when($request->student_id, fn ($q, $id) => $q->where('student_id', $id))
            ->latest()
            ->get();

        return Pdf::loadView('reports.marks', ['marks' => $marks, 'school' => auth()->user()->school])->download('marks-report.pdf');
    }

    public function fees(Request $request)
    {
        $fees = Fee::with(['branch', 'student', 'payments'])->where('school_id', $this->schoolId())
            ->when($request->school_branch_id, fn ($q, $id) => $q->where('school_branch_id', $id))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->month, fn ($q, $month) => $q->where('month', $month))
            ->when($request->class_id, fn ($q, $id) => $q->whereHas('student', fn ($student) => $student->where('class_id', $id)))
            ->when($request->section_id, fn ($q, $id) => $q->whereHas('student', fn ($student) => $student->where('section_id', $id)))
            ->latest()
            ->get();

        return Pdf::loadView('reports.fees', ['fees' => $fees, 'school' => auth()->user()->school])->download('fee-report.pdf');
    }

    public function teachers(Request $request)
    {
        $teachers = Teacher::with(['branch', 'subjects', 'classes'])->where('school_id', $this->schoolId())
            ->when($request->school_branch_id, fn ($q, $id) => $q->where('school_branch_id', $id))
            ->orderBy('full_name')
            ->get();

        return Pdf::loadView('reports.teachers', ['teachers' => $teachers, 'school' => auth()->user()->school])->download('teacher-list.pdf');
    }

    public function resultCard(Student $student, ?Exam $exam = null)
    {
        if (auth()->user()->hasRole('student')) {
            abort_unless($student->user_id === auth()->id(), 403);
        } elseif (auth()->user()->hasRole('parent')) {
            $parent = $this->currentParentProfile();
            abort_unless($parent && $this->parentCanAccessStudent($parent, $student), 403);
        } else {
            abort_if($student->school_id !== $this->schoolId(), 403);
        }

        if ($exam) {
            abort_if($exam->school_id !== $student->school_id, 403);
        }

        $exam ??= Exam::where('school_id', $student->school_id)->latest('exam_date')->first();
        $marks = $exam ? Mark::with('subject')->where('student_id', $student->id)->where('exam_id', $exam->id)->get() : collect();

        return Pdf::loadView('reports.result-card', [
            'student' => $student->load(['school', 'branch', 'class', 'section']),
            'exam' => $exam,
            'marks' => $marks,
        ])->download('result-card-' . $student->admission_number . '.pdf');
    }

    public function studentProfile(Student $student)
    {
        abort_if($student->school_id !== $this->schoolId(), 403);
        return Pdf::loadView('reports.student-profile', ['student' => $student->load(['school', 'branch', 'class', 'section', 'parents'])])->download('student-profile.pdf');
    }

    public function feeReceipt(Fee $fee)
    {
        if (auth()->user()->hasRole('student')) {
            abort_unless($fee->student?->user_id === auth()->id(), 403);
        } elseif (auth()->user()->hasRole('parent')) {
            $parent = $this->currentParentProfile();
            abort_unless($parent && $this->parentCanAccessStudent($parent, $fee->student_id), 403);
        } else {
            abort_if($fee->school_id !== $this->schoolId(), 403);
        }

        return Pdf::loadView('reports.fee-receipt', ['fee' => $fee->load(['school', 'branch', 'student', 'payments.receiver'])])->download('fee-receipt.pdf');
    }
}
