@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
@php
    $today = now();

    $studentsCount = $stats['students'] ?? 0;
    $activeStudentsCount = $stats['activeStudents'] ?? $studentsCount;
    $teachersCount = $stats['teachers'] ?? 0;
    $parentsCount = $stats['parents'] ?? 0;
    $classesCount = $stats['classes'] ?? 0;

    $attendancePercent = $stats['attendance'] ?? 0;
    $pendingFees = $stats['pendingFees'] ?? 0;
    $monthlyFee = $stats['monthlyFee'] ?? 0;

    $noticesCount = isset($recentNotices) ? $recentNotices->count() : 0;
    $admissionsCount = isset($recentAdmissions) ? $recentAdmissions->count() : 0;

    $adminInitials = strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 2));
@endphp

<div class="rgs-dashboard">

    {{-- Production Header --}}
    <section class="rgs-school-card">
        <div>
            <span class="rgs-kicker maroon">School Administration Panel</span>
            <h1>{{ $school->name ?? 'Rakhshinda Group of School' }}</h1>
            <p>
                Academic year: <strong>{{ $stats['activeSession'] ?? 'Not configured' }}</strong>
                <span>|</span>
                Today: <strong>{{ $today->format('Y-m-d') }}</strong>
            </p>
        </div>

        <div class="rgs-school-actions">
            <span class="rgs-status-badge success">
                <i class="bi bi-shield-check me-1"></i>
                Active System
            </span>

            <span class="rgs-status-badge cream">
                <i class="bi bi-person-circle me-1"></i>
                {{ auth()->user()->name ?? 'Admin' }}
            </span>
        </div>
    </section>

    {{-- Live Clock --}}
    <section class="rgs-clock-card">
        <div>
            <span class="rgs-kicker">Live Digital Clock</span>
            <h2 id="rgsMainClock">{{ now()->format('H:i:s') }}</h2>
            <p>{{ $today->format('l, F d, Y') }}</p>
        </div>

        <div class="rgs-clock-side">
            <span>Admin Control Room</span>
            <strong>{{ $adminInitials }}</strong>
        </div>
    </section>

    {{-- Main Stats --}}
    <div class="rgs-stat-grid">
        <a href="{{ route('admin.students.index') }}" class="rgs-stat-card maroon">
            <span>Total Students</span>
            <h3>{{ $studentsCount }}</h3>
            <p>{{ $activeStudentsCount }} active students</p>
            <i class="bi bi-mortarboard"></i>
        </a>

        <a href="{{ route('admin.teachers.index') }}" class="rgs-stat-card gold">
            <span>Staff</span>
            <h3>{{ $teachersCount }}</h3>
            <p>{{ $teachersCount }} active staff members</p>
            <i class="bi bi-person-workspace"></i>
        </a>

        <a href="{{ route('admin.classes.index') }}" class="rgs-stat-card deep">
            <span>Classes / Subjects</span>
            <h3>{{ $classesCount }} / {{ $stats['subjects'] ?? 0 }}</h3>
            <p>Academic setup status</p>
            <i class="bi bi-building"></i>
        </a>

        <a href="{{ route('admin.exams.index') }}" class="rgs-stat-card purple">
            <span>Exams</span>
            <h3>{{ $stats['exams'] ?? 0 }}</h3>
            <p>{{ $stats['upcomingPapers'] ?? 0 }} upcoming papers</p>
            <i class="bi bi-journal-check"></i>
        </a>

        <a href="{{ route('admin.attendance.index') }}" class="rgs-stat-card green">
            <span>Attendance Pending</span>
            <h3>{{ $stats['attendancePending'] ?? 0 }}</h3>
            <p>{{ $stats['attendanceMarked'] ?? 0 }} marked today</p>
            <i class="bi bi-clipboard-check"></i>
        </a>

        <a href="{{ route('admin.attendance.index') }}" class="rgs-stat-card teal">
            <span>Present Today</span>
            <h3>{{ $stats['presentToday'] ?? 0 }} <small>({{ $attendancePercent }}%)</small></h3>
            <p>{{ $stats['absentToday'] ?? 0 }} absent today</p>
            <i class="bi bi-person-check"></i>
        </a>

        <a href="{{ route('admin.fees.index') }}" class="rgs-stat-card red">
            <span>Pending Fees</span>
            <h3>Rs {{ number_format($pendingFees) }}</h3>
            <p>{{ $stats['defaulters'] ?? 0 }} defaulter(s)</p>
            <i class="bi bi-cash-stack"></i>
        </a>

        <a href="{{ route('admin.fees.index') }}" class="rgs-stat-card blue">
            <span>This Month Net</span>
            <h3>Rs {{ number_format($monthlyFee) }}</h3>
            <p>Total collection {{ number_format($stats['totalCollection'] ?? 0) }}</p>
            <i class="bi bi-graph-up-arrow"></i>
        </a>
    </div>

    {{-- Alerts + Health --}}
    <div class="row g-4 mt-1">
        <div class="col-xl-8">
            <div class="rgs-panel h-100">
                <div class="rgs-panel-head">
                    <div>
                        <h2>Smart Alerts</h2>
                        <p>Important school management alerts and pending actions.</p>
                    </div>

                    <a href="{{ route('admin.reports.index') }}" class="rgs-mini-btn">
                        View Reports
                    </a>
                </div>

                <div class="rgs-alert-stack">
                    @if(($stats['attendancePending'] ?? 0) > 0)
                        <div class="rgs-alert-box warning">
                            <i class="bi bi-clock-history"></i>
                            <span>{{ $stats['attendancePending'] }} attendance records are still pending.</span>
                        </div>
                    @endif

                    @if(($stats['defaulters'] ?? 0) > 0)
                        <div class="rgs-alert-box danger">
                            <i class="bi bi-exclamation-triangle"></i>
                            <span>{{ $stats['defaulters'] }} student(s) have pending fee dues.</span>
                        </div>
                    @endif

                    @if(($stats['upcomingPapers'] ?? 0) > 0)
                        <div class="rgs-alert-box info">
                            <i class="bi bi-journal-text"></i>
                            <span>{{ $stats['upcomingPapers'] }} upcoming exam paper(s) need review.</span>
                        </div>
                    @endif

                    @if(
                        (($stats['attendancePending'] ?? 0) == 0) &&
                        (($stats['defaulters'] ?? 0) == 0) &&
                        (($stats['upcomingPapers'] ?? 0) == 0)
                    )
                        <div class="rgs-alert-box success">
                            <i class="bi bi-check-circle"></i>
                            <span>No critical alerts right now. System activity looks stable.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="rgs-panel h-100">
                <div class="rgs-panel-head">
                    <div>
                        <h2>System Health</h2>
                        <p>Current database and usage summary.</p>
                    </div>
                </div>

                <div class="rgs-health-list">
                    <div>
                        <span>Session Records</span>
                        <strong>{{ $stats['sessionRecords'] ?? 0 }}</strong>
                    </div>

                    <div>
                        <span>Total Parents</span>
                        <strong>{{ $parentsCount }}</strong>
                    </div>

                    <div>
                        <span>Active Students</span>
                        <strong>{{ $activeStudentsCount }} of {{ $studentsCount }}</strong>
                    </div>

                    <div>
                        <span>Queue Jobs</span>
                        <strong>{{ $stats['queueJobs'] ?? 0 }}</strong>
                    </div>

                    <div>
                        <span>Last Updated</span>
                        <strong>{{ now()->format('M d, Y h:i A') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <section class="rgs-panel mt-4">
        <div class="rgs-panel-head">
            <div>
                <h2>Quick Actions</h2>
                <p>Frequently used admin operations.</p>
            </div>
        </div>

        <div class="rgs-action-grid">
            <a href="{{ route('admin.students.create') }}" class="rgs-action-card maroon">
                <strong>Add Student</strong>
                <span>New admission entry</span>
            </a>

            <a href="{{ route('admin.attendance.index') }}" class="rgs-action-card green">
                <strong>Mark Attendance</strong>
                <span>Student daily attendance</span>
            </a>

            <a href="{{ route('admin.fees.create') }}" class="rgs-action-card gold">
                <strong>Create Fee</strong>
                <span>Assign student dues</span>
            </a>

            <a href="{{ route('admin.fees.index') }}" class="rgs-action-card red">
                <strong>Fee Defaulters</strong>
                <span>Review pending dues</span>
            </a>

            <a href="{{ route('admin.marks.index') }}" class="rgs-action-card purple">
                <strong>Marks Entry</strong>
                <span>Enter or update marks</span>
            </a>

            <a href="{{ route('admin.results.index') }}" class="rgs-action-card blue">
                <strong>Result Sheet</strong>
                <span>Review result summaries</span>
            </a>

            <a href="{{ route('admin.teachers.index') }}" class="rgs-action-card orange">
                <strong>Teacher Assignments</strong>
                <span>Review teacher setup</span>
            </a>

            <a href="{{ route('admin.notices.create') }}" class="rgs-action-card deep">
                <strong>Create Notice</strong>
                <span>Publish announcement</span>
            </a>
        </div>
    </section>

    {{-- Fee + Attendance Summary --}}
    <div class="row g-4 mt-1">
        <div class="col-xl-6">
            <div class="rgs-panel h-100">
                <div class="rgs-panel-head">
                    <div>
                        <h2>Fee Summary</h2>
                        <p>Collection and dues health.</p>
                    </div>

                    <a href="{{ route('admin.fees.index') }}" class="rgs-status-badge cream">
                        Student Dues
                    </a>
                </div>

                <div class="rgs-mini-stat-grid">
                    <div class="rgs-mini-stat green">
                        <span>Month Collection</span>
                        <h3>Rs {{ number_format($monthlyFee) }}</h3>
                        <p>Student fee payments</p>
                    </div>

                    <div class="rgs-mini-stat blue">
                        <span>Total Collection</span>
                        <h3>Rs {{ number_format($stats['totalCollection'] ?? $monthlyFee) }}</h3>
                        <p>All fee payments</p>
                    </div>

                    <div class="rgs-mini-stat red">
                        <span>Pending Dues</span>
                        <h3>Rs {{ number_format($pendingFees) }}</h3>
                        <p>{{ $stats['defaulters'] ?? 0 }} defaulter(s)</p>
                    </div>

                    <div class="rgs-mini-stat maroon">
                        <span>Recovery Rate</span>
                        <h3>{{ $stats['recoveryRate'] ?? 0 }}%</h3>
                        <p>Collected against assigned fees</p>
                    </div>
                </div>

                <div class="rgs-progress-line">
                    <span style="width: {{ min($stats['recoveryRate'] ?? 0, 100) }}%"></span>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="rgs-panel h-100">
                <div class="rgs-panel-head">
                    <div>
                        <h2>Attendance Summary</h2>
                        <p>Status for {{ $today->format('Y-m-d') }}</p>
                    </div>
                </div>

                <div class="rgs-mini-stat-grid">
                    <div class="rgs-mini-stat green">
                        <span>Present</span>
                        <h3>{{ $stats['presentToday'] ?? 0 }}</h3>
                        <p>{{ $attendancePercent }}% of active students</p>
                    </div>

                    <div class="rgs-mini-stat red">
                        <span>Absent</span>
                        <h3>{{ $stats['absentToday'] ?? 0 }}</h3>
                        <p>Marked absent today</p>
                    </div>

                    <div class="rgs-mini-stat gold">
                        <span>Not Marked</span>
                        <h3>{{ $stats['notMarked'] ?? 0 }}</h3>
                        <p>Rows still pending</p>
                    </div>

                    <div class="rgs-mini-stat blue">
                        <span>Leave</span>
                        <h3>{{ $stats['leaveToday'] ?? 0 }}</h3>
                        <p>{{ $stats['lateToday'] ?? 0 }} late today</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Panels --}}
    <div class="row g-4 mt-1">
        <div class="col-xl-4">
            <div class="rgs-panel h-100">
                <div class="rgs-panel-head">
                    <div>
                        <h2>Academic Panel</h2>
                        <p>Current academic setup.</p>
                    </div>
                </div>

                <div class="rgs-info-list">
                    <div>
                        <span>Academic Year</span>
                        <strong>{{ $stats['activeSession'] ?? 'Not configured' }}</strong>
                    </div>

                    <div>
                        <span>Classes</span>
                        <strong>{{ $classesCount }}</strong>
                    </div>

                    <div>
                        <span>Subjects</span>
                        <strong>{{ $stats['subjects'] ?? 0 }}</strong>
                    </div>

                    <div>
                        <span>Upcoming Papers</span>
                        <strong>{{ $stats['upcomingPapers'] ?? 0 }}</strong>
                    </div>
                </div>

                @if(isset($todayTimetable) && $todayTimetable->count())
                    <div class="rgs-info-list mt-3">
                        @foreach($todayTimetable->take(3) as $period)
                            <div>
                                <span>{{ $period->subject?->name ?? 'Subject' }}</span>
                                <strong>{{ \Illuminate\Support\Carbon::parse($period->start_time)->format('h:i A') }}</strong>
                            </div>
                        @endforeach
                    </div>
                @endif

                <a href="{{ route('admin.timetable.index') }}" class="rgs-full-btn">
                    Open Timetable
                </a>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="rgs-panel h-100">
                <div class="rgs-panel-head">
                    <div>
                        <h2>Recent Admissions</h2>
                        <p>Latest enrolled students.</p>
                    </div>

                    <a href="{{ route('admin.students.index') }}" class="rgs-mini-btn">
                        View all
                    </a>
                </div>

                <div class="rgs-feed-list">
                    @forelse($recentAdmissions as $student)
                        <div class="rgs-feed-item">
                            <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}">

                            <div>
                                <strong>{{ $student->full_name }}</strong>
                                <span>
                                    {{ $student->admission_number }}
                                    | {{ $student->class?->name ?? 'N/A' }}
                                    - {{ $student->section?->name ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="rgs-empty">No students yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="rgs-panel h-100">
                <div class="rgs-panel-head">
                    <div>
                        <h2>Recent Notices</h2>
                        <p>Notice board activity.</p>
                    </div>

                    <a href="{{ route('admin.notices.create') }}" class="rgs-mini-btn">
                        Create
                    </a>
                </div>

                <div class="rgs-feed-list text-only">
                    @forelse($recentNotices as $notice)
                        <div class="rgs-feed-item">
                            <span class="rgs-feed-dot"></span>

                            <div>
                                <strong>{{ $notice->title }}</strong>
                                <span>
                                    {{ $notice->notice_date?->format('M d, Y') }}
                                    | {{ ucfirst($notice->audience) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="rgs-empty">No notices yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Chart + Activity --}}
    <div class="row g-4 mt-1">
        <div class="col-xl-8">
            <div class="rgs-panel h-100">
                <div class="rgs-panel-head">
                    <div>
                        <h2>Attendance Overview</h2>
                        <p>Attendance trend based on recent records.</p>
                    </div>

                    <span class="rgs-status-badge success">Live Data</span>
                </div>

                <canvas id="attendanceChart" height="115"></canvas>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="rgs-panel h-100">
                <div class="rgs-panel-head">
                    <div>
                        <h2>Activity Feed</h2>
                        <p>Recent system activity.</p>
                    </div>
                </div>

                <div class="rgs-feed-list text-only">
                    @foreach(($activityFeed ?? collect()) as $activity)
                        <div class="rgs-feed-item">
                            <span class="rgs-feed-dot"></span>
                            <div>
                                <strong>{{ $activity['title'] ?? 'System activity' }}</strong>
                                <span>{{ $activity['detail'] ?? now()->format('M d, Y h:i A') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function updateRgsClock() {
        const now = new Date();
        const time = now.toLocaleTimeString('en-GB');

        const mainClock = document.getElementById('rgsMainClock');

        if (mainClock) {
            mainClock.textContent = time;
        }
    }

    updateRgsClock();
    setInterval(updateRgsClock, 1000);

    const attendanceLabels = @json(isset($attendanceTrend) ? $attendanceTrend->pluck('label') : []);
    const attendanceData = @json(isset($attendanceTrend) ? $attendanceTrend->pluck('value') : []);

    if (window.Chart && document.getElementById('attendanceChart')) {
        new Chart(document.getElementById('attendanceChart'), {
            type: 'line',
            data: {
                labels: attendanceLabels,
                datasets: [{
                    label: 'Attendance %',
                    data: attendanceData,
                    borderColor: '#7A1E2C',
                    backgroundColor: 'rgba(122, 30, 44, .12)',
                    pointBackgroundColor: '#D97706',
                    pointBorderColor: '#FFFFFF',
                    borderWidth: 3,
                    pointRadius: 4,
                    tension: .35,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: { color: 'rgba(31, 41, 55, .08)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
});
</script>
@endpush
