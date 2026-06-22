<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function index(Request $request): View
    {
        $baseQuery = Mark::with(['student.class', 'student.section', 'exam', 'subject', 'class', 'section'])
            ->where('school_id', $this->schoolId())
            ->when($request->exam_id, fn ($q, $id) => $q->where('exam_id', $id))
            ->when($request->class_id, fn ($q, $id) => $q->where('class_id', $id))
            ->when($request->section_id, fn ($q, $id) => $q->where('section_id', $id))
            ->when($request->student_id, fn ($q, $id) => $q->where('student_id', $id));

        $totalMarks = (clone $baseQuery)->sum('total_marks');
        $obtainedMarks = (clone $baseQuery)->sum('obtained_marks');

        $studentSummaries = (clone $baseQuery)
            ->selectRaw('student_id, exam_id, SUM(total_marks) as total_marks, SUM(obtained_marks) as obtained_marks')
            ->groupBy('student_id', 'exam_id')
            ->with(['student.class', 'student.section', 'exam'])
            ->latest('exam_id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.results.index', [
            'studentSummaries' => $studentSummaries,
            'marks' => (clone $baseQuery)->latest()->paginate(20)->withQueryString(),
            'exams' => Exam::where('school_id', $this->schoolId())->latest('exam_date')->get(),
            'classes' => SchoolClass::where('school_id', $this->schoolId())->orderBy('sort_order')->get(),
            'sections' => Section::where('school_id', $this->schoolId())->get(),
            'students' => Student::where('school_id', $this->schoolId())->orderBy('full_name')->get(),
            'stats' => [
                'records' => (clone $baseQuery)->count(),
                'students' => (clone $baseQuery)->distinct('student_id')->count('student_id'),
                'pass' => (clone $baseQuery)->where('result', 'pass')->count(),
                'fail' => (clone $baseQuery)->where('result', 'fail')->count(),
                'percentage' => $totalMarks > 0 ? round(($obtainedMarks / $totalMarks) * 100, 1) : 0,
            ],
        ]);
    }
}
