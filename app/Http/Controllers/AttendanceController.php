<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->input('attendance_date', now()->toDateString());
        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');
        $teacher = $this->currentTeacherProfile();
        $isTeacher = (bool) $teacher;
        $classIds = $isTeacher ? $this->teacherAssignedClassIds($teacher) : collect();
        $accessDenied = false;

        $students = collect();
        $existing = collect();

        if ($isTeacher && $classId && ! $this->teacherCanAccessClass($teacher, $classId)) {
            $accessDenied = true;
        }

        if ($isTeacher && $classId && $sectionId && ! $this->teacherCanAccessSection($teacher, $classId, $sectionId)) {
            $accessDenied = true;
        }

        if ($classId && $sectionId && ! $accessDenied) {
            $students = Student::where('school_id', $this->schoolId())
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->orderBy('roll_number')
                ->get();
            $existing = Attendance::whereIn('student_id', $students->pluck('id'))
                ->whereDate('attendance_date', $date)
                ->get()
                ->keyBy('student_id');
        }

        $classes = SchoolClass::where('school_id', $this->schoolId())
            ->when($isTeacher, fn ($query) => $query->whereIn('id', $classIds))
            ->orderBy('sort_order')
            ->get();
        $sections = Section::where('school_id', $this->schoolId())
            ->when($isTeacher, fn ($query) => $query->whereIn('class_id', $classIds))
            ->orderBy('name')
            ->get();

        return view('admin.attendance.index', [
            'classes' => $classes,
            'sections' => $sections,
            'students' => $students,
            'existing' => $existing,
            'date' => $date,
            'classId' => $classId,
            'sectionId' => $sectionId,
            'prefix' => auth()->user()?->hasRole('teacher') ? 'teacher' : 'admin',
            'accessDenied' => $accessDenied,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'attendance_date' => ['required', 'date'],
            'class_id' => ['required', Rule::exists('classes', 'id')->where('school_id', $this->schoolId())],
            'section_id' => ['required', Rule::exists('sections', 'id')->where('school_id', $this->schoolId())],
            'statuses' => ['required', 'array'],
            'statuses.*' => ['in:present,absent,late,leave'],
            'remarks' => ['nullable', 'array'],
        ]);

        $sectionMatchesClass = Section::where('school_id', $this->schoolId())
            ->where('class_id', $data['class_id'])
            ->where('id', $data['section_id'])
            ->exists();

        if (! $sectionMatchesClass) {
            return back()->withInput()->withErrors(['section_id' => 'Selected section does not belong to the selected class.']);
        }

        $teacher = $this->currentTeacherProfile();
        if ($teacher && ! $this->teacherCanAccessSection($teacher, $data['class_id'], $data['section_id'])) {
            return back()->withInput()->withErrors(['class_id' => 'You are not assigned to this class or section.']);
        }

        $students = Student::where('school_id', $this->schoolId())
            ->where('class_id', $data['class_id'])
            ->where('section_id', $data['section_id'])
            ->whereIn('id', array_keys($data['statuses']))
            ->get();

        foreach ($students as $student) {
            Attendance::updateOrCreate(
                ['student_id' => $student->id, 'attendance_date' => $data['attendance_date']],
                [
                    'school_id' => $student->school_id,
                    'class_id' => $student->class_id,
                    'section_id' => $student->section_id,
                    'status' => $data['statuses'][$student->id],
                    'remarks' => $request->input("remarks.{$student->id}"),
                    'marked_by' => auth()->id(),
                ]
            );
        }

        return back()->with('success', 'Attendance saved.');
    }

    public function report(Request $request): View
    {
        $query = Attendance::with(['student', 'class', 'section'])
            ->where('school_id', $this->schoolId())
            ->when($request->class_id, fn ($q, $id) => $q->where('class_id', $id))
            ->when($request->section_id, fn ($q, $id) => $q->where('section_id', $id))
            ->when($request->student_id, fn ($q, $id) => $q->where('student_id', $id))
            ->when($request->month, fn ($q, $month) => $q->where('attendance_date', 'like', "{$month}%"))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->latest('attendance_date');

        return view('admin.attendance.report', [
            'attendances' => $query->paginate(20)->withQueryString(),
            'classes' => SchoolClass::where('school_id', $this->schoolId())->orderBy('sort_order')->get(),
            'sections' => Section::where('school_id', $this->schoolId())->get(),
            'students' => Student::where('school_id', $this->schoolId())->orderBy('full_name')->get(),
        ]);
    }
}
