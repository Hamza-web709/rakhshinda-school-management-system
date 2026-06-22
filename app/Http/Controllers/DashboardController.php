<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\LeaveRequest;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\SchoolClass;
use App\Models\SchoolParent;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function redirect(): RedirectResponse
{
    $user = auth()->user();

    $user->loadMissing('role');

    $dashboardRoute = $user->dashboardRoute();

    if ($dashboardRoute === 'login') {
        abort(403, 'Your account role is missing or invalid.');
    }

    return redirect()->route($dashboardRoute);
}

    public function admin(): View
    {
        $schoolId = $this->schoolId();
        $school = auth()->user()->school;
        $today = now()->toDateString();
        $activeStudents = Student::where('school_id', $schoolId)->where('status', 'active')->count();

        $todayAttendance = Attendance::where('school_id', $schoolId)->whereDate('attendance_date', $today);
        $attendanceMarked = (clone $todayAttendance)->distinct('student_id')->count('student_id');
        $presentToday = (clone $todayAttendance)->where('status', 'present')->count();
        $lateToday = (clone $todayAttendance)->where('status', 'late')->count();
        $absentToday = (clone $todayAttendance)->where('status', 'absent')->count();
        $leaveToday = (clone $todayAttendance)->where('status', 'leave')->count();
        $notMarked = max(0, $activeStudents - $attendanceMarked);
        $attendancePercentage = $activeStudents
            ? round((($presentToday + $lateToday) / $activeStudents) * 100, 1)
            : 0;

        $pendingFeeRecords = Fee::with('payments')
            ->where('school_id', $schoolId)
            ->whereIn('status', ['unpaid', 'partial', 'overdue'])
            ->get();

        $pendingFees = $pendingFeeRecords->sum(fn (Fee $fee) => $fee->balance());
        $defaulters = $pendingFeeRecords
            ->filter(fn (Fee $fee) => $fee->balance() > 0)
            ->pluck('student_id')
            ->unique()
            ->count();
        $totalCollection = FeePayment::where('school_id', $schoolId)->sum('amount_paid');
        $monthlyCollection = FeePayment::where('school_id', $schoolId)
            ->whereYear('payment_date', now()->year)
            ->whereMonth('payment_date', now()->month)
            ->sum('amount_paid');
        $totalFeeAmount = Fee::where('school_id', $schoolId)->sum('amount');
        $recoveryRate = $totalFeeAmount > 0 ? round(($totalCollection / $totalFeeAmount) * 100, 1) : 0;

        $period = CarbonPeriod::create(now()->subDays(6), now());
        $attendanceTrend = collect($period)->map(function ($date) use ($schoolId, $activeStudents) {
            $query = Attendance::where('school_id', $schoolId)->whereDate('attendance_date', $date);
            $total = $activeStudents;
            return [
                'label' => $date->format('D'),
                'value' => $total ? round(((clone $query)->whereIn('status', ['present', 'late'])->count() / $total) * 100, 1) : 0,
            ];
        });

        $classCounts = SchoolClass::where('school_id', $schoolId)
            ->withCount('students')
            ->orderBy('sort_order')
            ->get();

        $examPerformance = Exam::where('school_id', $schoolId)
            ->latest('exam_date')
            ->take(5)
            ->get()
            ->reverse()
            ->map(function (Exam $exam) {
                $total = Mark::where('school_id', $exam->school_id)->where('exam_id', $exam->id)->sum('total_marks');
                $obtained = Mark::where('school_id', $exam->school_id)->where('exam_id', $exam->id)->sum('obtained_marks');
                return ['label' => $exam->name, 'value' => $total ? round(($obtained / $total) * 100, 1) : 0];
            });

        $todayTimetable = Schema::hasTable('timetables')
            ? Timetable::with(['class', 'section', 'subject', 'teacher'])
                ->where('school_id', $schoolId)
                ->where('day_of_week', strtolower(now()->format('l')))
                ->where('status', 'active')
                ->orderBy('start_time')
                ->take(6)
                ->get()
            : collect();

        return view('dashboards.admin', [
            'school' => $school,
            'stats' => [
                'students' => Student::where('school_id', $schoolId)->count(),
                'activeStudents' => $activeStudents,
                'teachers' => Teacher::where('school_id', $schoolId)->count(),
                'parents' => SchoolParent::where('school_id', $schoolId)->count(),
                'classes' => SchoolClass::where('school_id', $schoolId)->count(),
                'sections' => Section::where('school_id', $schoolId)->count(),
                'subjects' => Subject::where('school_id', $schoolId)->count(),
                'exams' => Exam::where('school_id', $schoolId)->count(),
                'upcomingPapers' => Exam::where('school_id', $schoolId)->whereDate('exam_date', '>=', $today)->count(),
                'attendance' => $attendancePercentage,
                'presentToday' => $presentToday,
                'absentToday' => $absentToday,
                'lateToday' => $lateToday,
                'leaveToday' => $leaveToday,
                'attendanceMarked' => $attendanceMarked,
                'attendancePending' => $notMarked,
                'notMarked' => $notMarked,
                'monthlyFee' => $monthlyCollection,
                'pendingFees' => $pendingFees,
                'totalCollection' => $totalCollection,
                'defaulters' => $defaulters,
                'recoveryRate' => $recoveryRate,
                'activeSession' => $school?->academic_year ?? 'Not configured',
                'sessionRecords' => Schema::hasTable('sessions') ? DB::table('sessions')->count() : 0,
                'queueJobs' => Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0,
                'studentLimit' => 500,
                'staffLimit' => 50,
                'staffPresent' => Teacher::where('school_id', $schoolId)->where('status', 'active')->count(),
                'staffLeave' => LeaveRequest::where('school_id', $schoolId)->whereDate('from_date', '<=', $today)->whereDate('to_date', '>=', $today)->where('status', 'approved')->count(),
                'staffAbsent' => 0,
            ],
            'classCounts' => $classCounts,
            'attendanceTrend' => $attendanceTrend,
            'examPerformance' => $examPerformance,
            'recentNotices' => Notice::where('school_id', $schoolId)->latest('notice_date')->take(5)->get(),
            'recentAdmissions' => Student::with(['class', 'section'])->where('school_id', $schoolId)->orderByDesc('admission_date')->latest()->take(5)->get(),
            'todayTimetable' => $todayTimetable,
            'activityFeed' => collect([
                ['title' => 'Attendance status updated', 'detail' => $attendanceMarked . ' student attendance record(s) marked today.'],
                ['title' => 'Fee recovery calculated', 'detail' => number_format($pendingFees) . ' pending fee balance tracked.'],
                ['title' => 'Academic data available', 'detail' => $examPerformance->count() . ' exam performance set(s) summarized.'],
            ]),
        ]);
    }

    public function teacher(): View
    {
        $teacher = Teacher::with(['subjects', 'classes.sections'])
            ->where('user_id', auth()->id())
            ->where('school_id', $this->schoolId())
            ->firstOrFail();
        $classIds = $this->teacherAssignedClassIds($teacher);
        $subjectIds = $this->teacherAssignedSubjectIds($teacher);
        $today = now()->toDateString();

        $assignedClasses = SchoolClass::with('sections')
            ->withCount('students')
            ->where('school_id', $teacher->school_id)
            ->whereIn('id', $classIds)
            ->orderBy('sort_order')
            ->get();

        $assignedSubjects = Subject::where('school_id', $teacher->school_id)
            ->whereIn('id', $subjectIds)
            ->orderBy('name')
            ->get();

        $studentQuery = Student::where('school_id', $teacher->school_id)
            ->where('status', 'active')
            ->whereIn('class_id', $classIds);
        $studentCount = (clone $studentQuery)->count();

        $todayAttendance = Attendance::where('school_id', $teacher->school_id)
            ->whereDate('attendance_date', $today)
            ->whereIn('class_id', $classIds);
        $attendanceMarked = (clone $todayAttendance)->distinct('student_id')->count('student_id');
        $presentToday = (clone $todayAttendance)->where('status', 'present')->count();
        $absentToday = (clone $todayAttendance)->where('status', 'absent')->count();
        $lateToday = (clone $todayAttendance)->where('status', 'late')->count();
        $leaveToday = (clone $todayAttendance)->where('status', 'leave')->count();
        $pendingAttendance = max(0, $studentCount - $attendanceMarked);

        $marksToday = Mark::where('school_id', $teacher->school_id)
            ->where('entered_by', auth()->id())
            ->whereDate('created_at', $today)
            ->count();
        $marksThisMonth = Mark::where('school_id', $teacher->school_id)
            ->where('entered_by', auth()->id())
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $teacherLeaves = LeaveRequest::where('school_id', $teacher->school_id)
            ->where('user_id', auth()->id());

        $todayTimetable = Schema::hasTable('timetables')
            ? Timetable::with(['class', 'section', 'subject'])
                ->where('school_id', $teacher->school_id)
                ->where('day_of_week', strtolower(now()->format('l')))
                ->where('status', 'active')
                ->where(function ($query) use ($teacher, $classIds, $subjectIds) {
                    $query->where('teacher_id', $teacher->id)
                        ->orWhere(function ($sub) use ($classIds, $subjectIds) {
                            $sub->whereIn('class_id', $classIds)
                                ->whereIn('subject_id', $subjectIds);
                        });
                })
                ->orderBy('start_time')
                ->take(6)
                ->get()
            : collect();

        return view('dashboards.teacher', [
            'teacher' => $teacher,
            'assignedClasses' => $assignedClasses,
            'assignedSubjects' => $assignedSubjects,
            'studentCount' => $studentCount,
            'teacherStats' => [
                'assignedClasses' => $assignedClasses->count(),
                'assignedSubjects' => $assignedSubjects->count(),
                'studentCount' => $studentCount,
                'attendanceMarked' => $attendanceMarked,
                'pendingAttendance' => $pendingAttendance,
                'presentToday' => $presentToday,
                'absentToday' => $absentToday,
                'lateToday' => $lateToday,
                'leaveToday' => $leaveToday,
                'marksToday' => $marksToday,
                'marksThisMonth' => $marksThisMonth,
                'pendingLeaves' => (clone $teacherLeaves)->where('status', 'pending')->count(),
                'approvedLeaves' => (clone $teacherLeaves)->where('status', 'approved')->count(),
                'rejectedLeaves' => (clone $teacherLeaves)->where('status', 'rejected')->count(),
            ],
            'notices' => Notice::where('school_id', $teacher->school_id)->where('status', 'published')->whereIn('audience', ['all', 'teacher'])->latest('notice_date')->take(5)->get(),
            'recentMarks' => Mark::with(['student', 'subject', 'exam'])
                ->where('school_id', $teacher->school_id)
                ->where('entered_by', auth()->id())
                ->latest()
                ->take(5)
                ->get(),
            'recentLeaves' => LeaveRequest::where('school_id', $teacher->school_id)
                ->where('user_id', auth()->id())
                ->latest()
                ->take(5)
                ->get(),
            'todayTimetable' => $todayTimetable,
        ]);
    }

    public function student(): View
    {
        $student = Student::with(['class', 'section', 'marks.exam', 'marks.subject', 'fees.payments', 'leaves'])
            ->where('user_id', auth()->id())
            ->where('school_id', $this->schoolId())
            ->first();

        if (! $student) {
            return view('student.missing-profile');
        }

        $attendanceQuery = Attendance::where('school_id', $student->school_id)->where('student_id', $student->id);
        $presentCount = (clone $attendanceQuery)->where('status', 'present')->count();
        $absentCount = (clone $attendanceQuery)->where('status', 'absent')->count();
        $lateCount = (clone $attendanceQuery)->where('status', 'late')->count();
        $leaveCount = (clone $attendanceQuery)->where('status', 'leave')->count();
        $attendanceTotal = (clone $attendanceQuery)->count();
        $attendancePercentage = $attendanceTotal ? round((($presentCount + $lateCount) / $attendanceTotal) * 100, 1) : 0;

        $fees = Fee::with('payments')
            ->where('school_id', $student->school_id)
            ->where('student_id', $student->id)
            ->latest()
            ->take(6)
            ->get();
        $allFees = Fee::with('payments')
            ->where('school_id', $student->school_id)
            ->where('student_id', $student->id)
            ->get();
        $totalFees = $allFees->sum(fn (Fee $fee) => (float) $fee->amount);
        $paidFees = $allFees->sum(fn (Fee $fee) => $fee->paidAmount());
        $pendingFees = $allFees->sum(fn (Fee $fee) => $fee->balance());
        $overdueFees = $allFees
            ->filter(fn (Fee $fee) => $fee->status === 'overdue' || ($fee->due_date && $fee->due_date->isPast() && $fee->balance() > 0))
            ->sum(fn (Fee $fee) => $fee->balance());

        $recentMarks = $student->marks()->with(['exam', 'subject'])->latest()->take(6)->get();
        $latestExam = $recentMarks->first()?->exam ?? Exam::where('school_id', $student->school_id)->latest('exam_date')->first();
        $latestExamMarks = $latestExam
            ? Mark::with('subject')->where('school_id', $student->school_id)->where('student_id', $student->id)->where('exam_id', $latestExam->id)->get()
            : collect();
        $marksTotal = $latestExamMarks->sum('total_marks');
        $marksObtained = $latestExamMarks->sum('obtained_marks');
        $marksPercentage = $marksTotal ? round(($marksObtained / $marksTotal) * 100, 1) : 0;

        return view('dashboards.student', [
            'student' => $student,
            'attendancePercentage' => $attendancePercentage,
            'studentStats' => [
                'presentCount' => $presentCount,
                'absentCount' => $absentCount,
                'lateCount' => $lateCount,
                'leaveCount' => $leaveCount,
                'attendanceTotal' => $attendanceTotal,
                'totalFees' => $totalFees,
                'paidFees' => $paidFees,
                'pendingFees' => $pendingFees,
                'overdueFees' => $overdueFees,
                'marksObtained' => $marksObtained,
                'marksTotal' => $marksTotal,
                'marksPercentage' => $marksPercentage,
                'latestResult' => $latestExamMarks->isEmpty() ? 'pending' : ($latestExamMarks->contains(fn (Mark $mark) => $mark->result === 'fail') ? 'fail' : 'pass'),
            ],
            'latestExam' => $latestExam,
            'latestExamMarks' => $latestExamMarks,
            'recentMarks' => $recentMarks,
            'fees' => $fees,
            'notices' => Notice::where('school_id', $student->school_id)
                ->where('status', 'published')
                ->where(function ($query) use ($student) {
                    $query->whereIn('audience', ['all', 'student'])
                        ->orWhere('class_id', $student->class_id);
                })
                ->latest('notice_date')
                ->take(5)
                ->get(),
            'latestLeave' => LeaveRequest::where('school_id', $student->school_id)
                ->where('student_id', $student->id)
                ->latest()
                ->first(),
        ]);
    }

    public function parentDashboard(): View
    {
        $parent = $this->currentParentProfile();

        if (! $parent) {
            return view('parent.missing-profile');
        }

        $parent->loadMissing(['students.class', 'students.section']);
        $students = $parent->students->sortBy('full_name')->values();
        $childIds = $students->pluck('id')->filter()->values();
        $selectedChildId = (int) request('student_id');
        $primaryChild = $students->firstWhere('id', $selectedChildId) ?? $students->first();

        $attendanceRecords = collect();
        if ($primaryChild) {
            $attendanceRecords = Attendance::where('school_id', $parent->school_id)
                ->where('student_id', $primaryChild->id)
                ->where('attendance_date', 'like', now()->format('Y-m') . '%')
                ->get();
        }

        $attendanceTotal = $attendanceRecords->count();
        $attendanceSummary = [
            'total' => $attendanceTotal,
            'present' => $attendanceRecords->where('status', 'present')->count(),
            'absent' => $attendanceRecords->where('status', 'absent')->count(),
            'late' => $attendanceRecords->where('status', 'late')->count(),
            'leave' => $attendanceRecords->where('status', 'leave')->count(),
            'percentage' => $attendanceTotal ? round(($attendanceRecords->whereIn('status', ['present', 'late'])->count() / $attendanceTotal) * 100, 1) : 0,
        ];

        $feeRecords = $childIds->isEmpty()
            ? collect()
            : Fee::with('payments')
                ->where('school_id', $parent->school_id)
                ->whereIn('student_id', $childIds)
                ->get();

        $primaryFeeRecords = $primaryChild
            ? $feeRecords->where('student_id', $primaryChild->id)
            : collect();

        $feeSummary = [
            'total' => (float) $feeRecords->sum('amount'),
            'paid' => (float) $feeRecords->sum(fn (Fee $fee) => $fee->paidAmount()),
            'pending' => (float) $feeRecords->sum(fn (Fee $fee) => $fee->balance()),
            'primaryPending' => (float) $primaryFeeRecords->sum(fn (Fee $fee) => $fee->balance()),
            'overdue' => (float) $feeRecords->where('status', 'overdue')->sum(fn (Fee $fee) => $fee->balance()),
        ];

        $latestExam = null;
        $latestMarks = collect();
        if ($primaryChild) {
            $latestExam = Exam::where('school_id', $parent->school_id)
                ->whereHas('marks', fn ($query) => $query->where('student_id', $primaryChild->id))
                ->latest('exam_date')
                ->first();

            $latestMarks = $latestExam
                ? Mark::with(['exam', 'subject'])
                    ->where('school_id', $parent->school_id)
                    ->where('student_id', $primaryChild->id)
                    ->where('exam_id', $latestExam->id)
                    ->get()
                : collect();
        }

        $marksTotal = (float) $latestMarks->sum('total_marks');
        $marksObtained = (float) $latestMarks->sum('obtained_marks');
        $resultSummary = [
            'exam' => $latestExam,
            'subjects' => $latestMarks->count(),
            'total' => $marksTotal,
            'obtained' => $marksObtained,
            'percentage' => $marksTotal > 0 ? round(($marksObtained / $marksTotal) * 100, 1) : 0,
            'result' => $latestMarks->isEmpty() ? 'pending' : ($latestMarks->contains(fn (Mark $mark) => $mark->result === 'fail') ? 'fail' : 'pass'),
        ];

        $classIds = $students->pluck('class_id')->filter()->unique()->values();
        $notices = Notice::with('class')
            ->where('school_id', $parent->school_id)
            ->where('status', 'published')
            ->where(function ($query) use ($classIds) {
                $query->whereIn('audience', ['all', 'parent']);

                if ($classIds->isNotEmpty()) {
                    $query->orWhereIn('class_id', $classIds);
                }
            })
            ->latest('notice_date')
            ->take(5)
            ->get();

        $latestLeave = $childIds->isEmpty()
            ? null
            : LeaveRequest::with('student')
                ->where('school_id', $parent->school_id)
                ->whereIn('student_id', $childIds)
                ->latest()
                ->first();

        $childCards = $students->map(function (Student $student) {
            $attendanceRecords = Attendance::where('school_id', $student->school_id)
                ->where('student_id', $student->id)
                ->where('attendance_date', 'like', now()->format('Y-m') . '%')
                ->get();

            $total = $attendanceRecords->count();
            $attendancePercentage = $total
                ? round(($attendanceRecords->whereIn('status', ['present', 'late'])->count() / $total) * 100, 1)
                : 0;

            $fees = Fee::with('payments')
                ->where('school_id', $student->school_id)
                ->where('student_id', $student->id)
                ->get();

            return [
                'student' => $student,
                'attendancePercentage' => $attendancePercentage,
                'pendingFees' => (float) $fees->sum(fn (Fee $fee) => $fee->balance()),
            ];
        });

        return view('dashboards.parent', [
            'parent' => $parent,
            'students' => $students,
            'primaryChild' => $primaryChild,
            'childCards' => $childCards,
            'attendanceSummary' => $attendanceSummary,
            'feeSummary' => $feeSummary,
            'resultSummary' => $resultSummary,
            'latestMarks' => $latestMarks,
            'latestLeave' => $latestLeave,
            'notices' => $notices,
        ]);
    }
}
