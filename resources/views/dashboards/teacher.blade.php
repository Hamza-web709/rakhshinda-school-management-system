@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
@php
    $stats = $teacherStats ?? [];
    $assignedClasses = $assignedClasses ?? collect();
    $assignedSubjects = $assignedSubjects ?? collect();
    $notices = $notices ?? collect();
    $recentMarks = $recentMarks ?? collect();
    $recentLeaves = $recentLeaves ?? collect();
    $todayTimetable = $todayTimetable ?? collect();
@endphp

<div class="ss-role-hero ss-teacher-hero">
    <div class="ss-role-hero-content">
        <span class="ss-kicker text-warning">Teacher Workspace</span>
        <h1>{{ $teacher->full_name ?? auth()->user()->name ?? 'Teacher' }}</h1>
        <p>Manage assigned classes, mark attendance, enter marks, and follow school communication from one focused panel.</p>
        <div class="ss-role-hero-actions">
            <a href="{{ route('teacher.attendance.index') }}" class="btn ss-btn-role-secondary"><i class="bi bi-calendar-check me-2"></i>Mark Attendance</a>
            <a href="{{ route('teacher.marks.index') }}" class="btn ss-btn-role-primary"><i class="bi bi-pencil-square me-2"></i>Enter Marks</a>
        </div>
    </div>
    <div class="ss-role-hero-visual">
        <div class="ss-role-mini-card ss-hero-card-main">
            <span>Assigned Load</span>
            <strong>{{ $stats['assignedClasses'] ?? 0 }} class(es), {{ $stats['assignedSubjects'] ?? 0 }} subject(s)</strong>
            <div class="ss-chip-row">
                @forelse($assignedSubjects->take(3) as $subject)
                    <em>{{ $subject->name }}</em>
                @empty
                    <em>No subjects assigned</em>
                @endforelse
            </div>
        </div>
        <div class="ss-role-floating-card teacher-float-1"><i class="bi bi-people"></i>{{ $stats['studentCount'] ?? 0 }} Students</div>
        <div class="ss-role-floating-card teacher-float-2"><i class="bi bi-clipboard-check"></i>{{ $stats['attendanceMarked'] ?? 0 }} Marked Today</div>
        <div class="ss-role-floating-card teacher-float-3"><i class="bi bi-award"></i>{{ $stats['marksToday'] ?? 0 }} Marks Today</div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-building" label="Classes" :value="$stats['assignedClasses'] ?? 0" /></div>
    <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-journal-bookmark" label="Subjects" :value="$stats['assignedSubjects'] ?? 0" /></div>
    <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-mortarboard" label="Students" :value="$stats['studentCount'] ?? 0" /></div>
    <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-calendar-check" label="Marked Today" :value="$stats['attendanceMarked'] ?? 0" /></div>
    <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-hourglass-split" label="Pending Attendance" :value="$stats['pendingAttendance'] ?? 0" /></div>
    <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-pencil-square" label="Marks This Month" :value="$stats['marksThisMonth'] ?? 0" /></div>
</div>

<div class="row g-4">
    <div class="col-xl-5">
        <div class="ss-panel-card h-100">
            <div class="ss-card-head">
                <div><span class="ss-kicker">Today</span><h2>Timetable</h2></div>
                <a href="{{ route('teacher.classes') }}" class="btn btn-sm ss-btn-soft">Classes</a>
            </div>
            <div class="ss-schedule-list">
                @forelse($todayTimetable as $period)
                    <div>
                        <strong>{{ $period->start_time?->format('H:i') ?? 'N/A' }}</strong>
                        <span>{{ $period->class?->name ?? 'Class' }} @if($period->section) / {{ $period->section->name }} @endif</span>
                        <small>{{ $period->subject?->name ?? 'Subject' }} @if($period->room) | {{ $period->room }} @endif</small>
                    </div>
                @empty
                    <x-empty-state title="No periods today" message="Today’s assigned timetable will appear here once configured." />
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="ss-panel-card h-100">
            <div class="ss-card-head">
                <div><span class="ss-kicker">Communication</span><h2>Recent Notices</h2></div>
                <a href="{{ route('teacher.notices.index') }}" class="btn btn-sm ss-btn-soft">View all</a>
            </div>
            <div class="ss-feed-list">
                @forelse($notices as $notice)
                    <div>
                        <span class="ss-feed-dot"></span>
                        <div>
                            <strong>{{ $notice->title }}</strong>
                            <small>{{ $notice->notice_date?->format('M d, Y') ?? 'No date' }} | {{ ucfirst($notice->audience ?? 'all') }}</small>
                            <x-status-badge :value="$notice->priority ?? 'normal'" />
                        </div>
                    </div>
                @empty
                    <x-empty-state title="No notices" message="Published teacher notices will appear here." />
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-3">
        <div class="ss-panel-card h-100">
            <div class="ss-card-head">
                <div><span class="ss-kicker">Actions</span><h2>Quick Actions</h2></div>
            </div>
            <div class="d-grid gap-2">
                <a class="ss-action-card" href="{{ route('teacher.students') }}"><span><i class="bi bi-mortarboard"></i>Students</span><i class="bi bi-arrow-right"></i></a>
                <a class="ss-action-card" href="{{ route('teacher.attendance.index') }}"><span><i class="bi bi-calendar-check"></i>Attendance</span><i class="bi bi-arrow-right"></i></a>
                <a class="ss-action-card" href="{{ route('teacher.marks.index') }}"><span><i class="bi bi-pencil-square"></i>Marks Entry</span><i class="bi bi-arrow-right"></i></a>
                <a class="ss-action-card" href="{{ route('teacher.marks.results') }}"><span><i class="bi bi-bar-chart-line"></i>Results</span><i class="bi bi-arrow-right"></i></a>
                <a class="ss-action-card" href="{{ route('teacher.leaves.create') }}"><span><i class="bi bi-calendar2-week"></i>Submit Leave</span><i class="bi bi-arrow-right"></i></a>
                @if(\Illuminate\Support\Facades\Route::has('teacher.notices.create'))
                    <a class="ss-action-card" href="{{ route('teacher.notices.create') }}"><span><i class="bi bi-megaphone"></i>Create Notice</span><i class="bi bi-arrow-right"></i></a>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-7">
        <div class="ss-table-card h-100">
            <div class="ss-card-head mb-3">
                <div><span class="ss-kicker">Marks</span><h2>Recent Entries</h2></div>
                <a href="{{ route('teacher.marks.results') }}" class="btn btn-sm ss-btn-soft">Result Report</a>
            </div>
            <div class="table-responsive">
                <table class="table ss-table rgs-table align-middle">
                    <thead><tr><th>Student</th><th>Exam</th><th>Subject</th><th>Marks</th><th>Grade</th></tr></thead>
                    <tbody>
                    @forelse($recentMarks as $mark)
                        <tr>
                            <td data-label="Student">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="ss-avatar">{{ strtoupper(substr($mark->student?->full_name ?? 'S', 0, 1)) }}</span>
                                    <strong>{{ $mark->student?->full_name ?? 'Student' }}</strong>
                                </div>
                            </td>
                            <td data-label="Exam">{{ $mark->exam?->name ?? 'N/A' }}</td>
                            <td data-label="Subject">{{ $mark->subject?->name ?? 'N/A' }}</td>
                            <td data-label="Marks"><strong>{{ $mark->obtained_marks ?? 0 }}/{{ $mark->total_marks ?? 0 }}</strong></td>
                            <td data-label="Grade"><span class="ss-badge ss-badge-blue">{{ $mark->grade ?? 'N/A' }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><x-empty-state title="No marks entered" message="Recent marks will appear after entry." /></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="ss-panel-card h-100">
            <div class="ss-card-head">
                <div><span class="ss-kicker">Leave Status</span><h2>My Leave Requests</h2></div>
                <a href="{{ route('teacher.leaves.index') }}" class="btn btn-sm ss-btn-soft">Open</a>
            </div>
            <div class="rgs-mini-stat-grid mb-3">
                <div class="rgs-mini-stat maroon">
                    <h3>{{ $stats['pendingLeaves'] ?? 0 }}</h3>
                    <p>Pending</p>
                </div>
                <div class="rgs-mini-stat gold">
                    <h3>{{ $stats['approvedLeaves'] ?? 0 }}</h3>
                    <p>Approved</p>
                </div>
            </div>
            <div class="rgs-feed-list">
                @forelse($recentLeaves as $leave)
                    <div class="rgs-feed-item">
                        <span class="rgs-feed-dot"></span>
                        <div>
                            <strong>{{ $leave->from_date?->format('M d') }} - {{ $leave->to_date?->format('M d, Y') }}</strong>
                            <span>{{ ucfirst($leave->status) }} | {{ \Illuminate\Support\Str::limit($leave->reason, 50) }}</span>
                        </div>
                    </div>
                @empty
                    <x-empty-state title="No leave requests" message="Submitted leave requests will appear here." />
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="ss-panel-card">
            <div class="ss-card-head">
                <div><span class="ss-kicker">Assignments</span><h2>Classes & Subjects</h2></div>
                <a href="{{ route('teacher.subjects') }}" class="btn btn-sm ss-btn-soft">Subjects</a>
            </div>
            <div class="ss-chip-row mt-3">
                @forelse($assignedClasses as $class)
                    <span class="ss-role-chip">{{ $class->name }} | {{ $class->students_count ?? 0 }} students</span>
                @empty
                    <span class="text-muted small">No assigned classes</span>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
