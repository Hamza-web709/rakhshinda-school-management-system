<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MarkController extends Controller
{
    public function index(Request $request): View
    {
        $students = collect();
        $existing = collect();
        $teacher = $this->currentTeacherProfile();
        $isTeacher = (bool) $teacher;
        $classIds = $isTeacher ? $this->teacherAssignedClassIds($teacher) : collect();
        $subjectIds = $isTeacher ? $this->teacherAssignedSubjectIds($teacher) : collect();
        $accessDenied = false;

        if ($isTeacher && $request->class_id && ! $this->teacherCanAccessClass($teacher, $request->class_id)) {
            $accessDenied = true;
        }

        if ($isTeacher && $request->class_id && $request->section_id && ! $this->teacherCanAccessSection($teacher, $request->class_id, $request->section_id)) {
            $accessDenied = true;
        }

        if ($isTeacher && $request->subject_id && ! $this->teacherCanAccessSubject($teacher, $request->subject_id, $request->class_id, $request->section_id)) {
            $accessDenied = true;
        }

        if ($request->filled(['exam_id', 'class_id', 'section_id', 'subject_id']) && ! $accessDenied) {
            $students = Student::where('school_id', $this->schoolId())
                ->where('class_id', $request->class_id)
                ->where('section_id', $request->section_id)
                ->orderBy('roll_number')
                ->get();
            $existing = Mark::where('exam_id', $request->exam_id)
                ->where('subject_id', $request->subject_id)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->keyBy('student_id');
        }

        return view('admin.marks.index', [
            'exams' => Exam::where('school_id', $this->schoolId())->latest('exam_date')->get(),
            'classes' => SchoolClass::where('school_id', $this->schoolId())->when($isTeacher, fn ($query) => $query->whereIn('id', $classIds))->orderBy('sort_order')->get(),
            'sections' => Section::where('school_id', $this->schoolId())->when($isTeacher, fn ($query) => $query->whereIn('class_id', $classIds))->get(),
            'subjects' => Subject::where('school_id', $this->schoolId())->when($isTeacher, fn ($query) => $query->whereIn('id', $subjectIds))->orderBy('name')->get(),
            'students' => $students,
            'existing' => $existing,
            'prefix' => auth()->user()?->hasRole('teacher') ? 'teacher' : 'admin',
            'accessDenied' => $accessDenied,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'exam_id' => ['required', Rule::exists('exams', 'id')->where('school_id', $this->schoolId())],
            'class_id' => ['required', Rule::exists('classes', 'id')->where('school_id', $this->schoolId())],
            'section_id' => ['required', Rule::exists('sections', 'id')->where('school_id', $this->schoolId())],
            'subject_id' => ['required', Rule::exists('subjects', 'id')->where('school_id', $this->schoolId())],
            'marks' => ['required', 'array'],
            'marks.*.student_id' => ['required', Rule::exists('students', 'id')->where('school_id', $this->schoolId())],
            'marks.*.total_marks' => ['required', 'numeric', 'min:1'],
            'marks.*.obtained_marks' => ['required', 'numeric', 'min:0'],
            'marks.*.remarks' => ['nullable', 'string'],
        ]);

        $exam = Exam::findOrFail($data['exam_id']);
        $teacher = $this->currentTeacherProfile();

        if ($teacher && (
            ! $this->teacherCanAccessSection($teacher, $data['class_id'], $data['section_id'])
            || ! $this->teacherCanAccessSubject($teacher, $data['subject_id'], $data['class_id'], $data['section_id'])
        )) {
            return back()->withInput()->withErrors(['class_id' => 'You are not assigned to this class, section, or subject.']);
        }

        foreach ($data['marks'] as $row) {
            if ((float) $row['obtained_marks'] > (float) $row['total_marks']) {
                return back()->withInput()->withErrors(['marks' => 'Obtained marks cannot be greater than total marks.']);
            }

            $student = Student::where('school_id', $this->schoolId())
                ->where('class_id', $data['class_id'])
                ->where('section_id', $data['section_id'])
                ->findOrFail($row['student_id']);
            $percentage = ((float) $row['obtained_marks'] / (float) $row['total_marks']) * 100;

            Mark::updateOrCreate(
                ['exam_id' => $exam->id, 'student_id' => $student->id, 'subject_id' => $data['subject_id']],
                [
                    'school_id' => $this->schoolId(),
                    'class_id' => $student->class_id,
                    'section_id' => $student->section_id,
                    'total_marks' => $row['total_marks'],
                    'obtained_marks' => $row['obtained_marks'],
                    'grade' => $this->grade($percentage),
                    'result' => $percentage >= 40 ? 'pass' : 'fail',
                    'remarks' => $row['remarks'] ?? null,
                    'exam_date' => $exam->exam_date,
                    'entered_by' => auth()->id(),
                ]
            );
        }

        return back()->with('success', 'Marks saved.');
    }

    public function results(Request $request): View
    {
        $teacher = $this->currentTeacherProfile();
        $isTeacher = (bool) $teacher;
        $classIds = $isTeacher ? $this->teacherAssignedClassIds($teacher) : collect();
        $subjectIds = $isTeacher ? $this->teacherAssignedSubjectIds($teacher) : collect();

        $marks = Mark::with(['student', 'exam', 'subject', 'class', 'section'])
            ->where('school_id', $this->schoolId())
            ->when($isTeacher, fn ($q) => $q->where('entered_by', auth()->id())->whereIn('class_id', $classIds)->whereIn('subject_id', $subjectIds))
            ->when($request->exam_id, fn ($q, $id) => $q->where('exam_id', $id))
            ->when($request->class_id, fn ($q, $id) => $q->where('class_id', $id))
            ->when($request->section_id, fn ($q, $id) => $q->where('section_id', $id))
            ->when($request->subject_id, fn ($q, $id) => $q->where('subject_id', $id))
            ->when($request->student_id, fn ($q, $id) => $q->where('student_id', $id))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.marks.results', [
            'marks' => $marks,
            'exams' => Exam::where('school_id', $this->schoolId())->latest('exam_date')->get(),
            'classes' => SchoolClass::where('school_id', $this->schoolId())->when($isTeacher, fn ($query) => $query->whereIn('id', $classIds))->orderBy('sort_order')->get(),
            'sections' => Section::where('school_id', $this->schoolId())->when($isTeacher, fn ($query) => $query->whereIn('class_id', $classIds))->get(),
            'subjects' => Subject::where('school_id', $this->schoolId())->when($isTeacher, fn ($query) => $query->whereIn('id', $subjectIds))->orderBy('name')->get(),
            'students' => Student::where('school_id', $this->schoolId())->when($isTeacher, fn ($query) => $query->whereIn('class_id', $classIds))->orderBy('full_name')->get(),
            'prefix' => auth()->user()?->hasRole('teacher') ? 'teacher' : 'admin',
        ]);
    }

    private function grade(float $percentage): string
    {
        return match (true) {
            $percentage >= 90 => 'A+',
            $percentage >= 80 => 'A',
            $percentage >= 70 => 'B',
            $percentage >= 60 => 'C',
            $percentage >= 50 => 'D',
            $percentage >= 40 => 'E',
            default => 'F',
        };
    }
}
