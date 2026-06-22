@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
@php
    $stats = $studentStats ?? [];
    $recentMarks = $recentMarks ?? collect();
    $fees = $fees ?? collect();
    $notices = $notices ?? collect();
    $latestExamMarks = $latestExamMarks ?? collect();
    $latestMark = $recentMarks->first();
    $pendingFees = $stats['pendingFees'] ?? 0;
    $resultCardUrl = route('student.result-card', $student);
@endphp

<div class="ss-role-hero ss-student-hero">
    <div class="ss-role-hero-content">
        <span class="ss-kicker text-info">Student Portal</span>
        <h1>{{ $student->full_name ?? auth()->user()->name ?? 'Student' }}</h1>
        <p>Track attendance, marks, fee records, notices, and leave requests for your own admission record.</p>
        <div class="ss-role-hero-actions">
            <a href="{{ route('student.profile') }}" class="btn ss-btn-role-primary"><i class="bi bi-person-badge me-2"></i>Profile</a>
            <a href="{{ route('student.marks') }}" class="btn ss-btn-role-secondary"><i class="bi bi-award me-2"></i>Marks</a>
        </div>
    </div>
    <div class="ss-student-profile-orbit">
        <img src="{{ $student->photo_url }}" alt="{{ $student->full_name }}">
        <strong>{{ $student->full_name }}</strong>
        <span>{{ $student->class?->name ?? 'Class not set' }} / {{ $student->section?->name ?? 'Section not set' }} | Roll {{ $student->roll_number ?? 'N/A' }}</span>
        <div class="ss-progress-ring" style="--value: {{ min(100, max(0, (float) $attendancePercentage)) }};"><b>{{ $attendancePercentage }}%</b><small>Attendance</small></div>
        <em>{{ ucfirst($student->status ?? 'active') }} | Admission {{ $student->admission_number ?? 'N/A' }}</em>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-calendar-check" label="Attendance" :value="$attendancePercentage.'%'" /></div>
    <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-person-check" label="Present" :value="$stats['presentCount'] ?? 0" /></div>
    <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-person-x" label="Absent" :value="$stats['absentCount'] ?? 0" /></div>
    <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-cash-coin" label="Pending Fees" value="{{ number_format($pendingFees) }}" /></div>
    <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-award" label="Latest Result" :value="ucfirst($stats['latestResult'] ?? 'Pending')" /></div>
    <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-calendar-plus" label="Leave Status" :value="ucfirst($latestLeave?->status ?? 'None')" /></div>
</div>

<div class="row g-4">
    <div class="col-xl-5">
        <div class="ss-panel-card h-100">
            <div class="ss-card-head">
                <div><span class="ss-kicker">Academic Summary</span><h2>Latest Result</h2></div>
                <a href="{{ $resultCardUrl }}" class="btn btn-sm ss-btn-soft"><i class="bi bi-file-earmark-pdf me-1"></i>Result Card</a>
            </div>
            <div class="ss-progress-stack">
                <div><span>Attendance</span><strong>{{ $attendancePercentage }}%</strong><div><em style="width: {{ min(100, max(0, (float) $attendancePercentage)) }}%"></em></div></div>
                <div><span>{{ $latestExam?->name ?? 'Latest exam' }}</span><strong>{{ number_format($stats['marksObtained'] ?? 0, 0) }}/{{ number_format($stats['marksTotal'] ?? 0, 0) }}</strong><div><em style="width: {{ min(100, max(0, (float) ($stats['marksPercentage'] ?? 0))) }}%"></em></div></div>
                <div><span>Fee balance</span><strong>{{ $pendingFees > 0 ? 'Pending' : 'Clear' }}</strong><div><em style="width: {{ $pendingFees > 0 ? 45 : 100 }}%"></em></div></div>
            </div>
            <div class="mt-3">
                <x-status-badge :value="$stats['latestResult'] ?? 'pending'" />
                <span class="text-muted small ms-2">{{ $latestExamMarks->count() }} subject mark(s) found.</span>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="ss-panel-card h-100">
            <div class="ss-card-head">
                <div><span class="ss-kicker">Notices</span><h2>Recent Notices</h2></div>
                <a href="{{ route('student.notices') }}" class="btn btn-sm ss-btn-soft">Read all</a>
            </div>
            <div class="ss-feed-list">
                @forelse($notices as $notice)
                    <div>
                        <span class="ss-feed-dot"></span>
                        <div>
                            <strong>{{ $notice->title }}</strong>
                            <small>{{ $notice->notice_date?->format('M d, Y') ?? 'No date' }} | {{ ucfirst($notice->audience ?? 'student') }}</small>
                            <p class="text-muted small mb-1">{{ \Illuminate\Support\Str::limit($notice->body ?? '', 85) }}</p>
                            <x-status-badge :value="$notice->priority ?? 'normal'" />
                        </div>
                    </div>
                @empty
                    <x-empty-state title="No notices" message="Relevant notices will appear here." />
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-3">
        <div class="ss-panel-card h-100">
            <div class="ss-card-head">
                <div><span class="ss-kicker">Profile</span><h2>Admission Details</h2></div>
            </div>
            <div class="rgs-info-list">
                <div><span>Admission</span><strong>{{ $student->admission_number ?? 'N/A' }}</strong></div>
                <div><span>Class</span><strong>{{ $student->class?->name ?? 'N/A' }}</strong></div>
                <div><span>Section</span><strong>{{ $student->section?->name ?? 'N/A' }}</strong></div>
                <div><span>Roll No</span><strong>{{ $student->roll_number ?? 'N/A' }}</strong></div>
                <div><span>Status</span><strong>{{ ucfirst($student->status ?? 'active') }}</strong></div>
            </div>
        </div>
    </div>

    <div class="col-xl-7">
        <div class="ss-table-card h-100">
            <div class="ss-card-head mb-3">
                <div><span class="ss-kicker">Marks</span><h2>Recent Marks</h2></div>
                <a href="{{ route('student.marks') }}" class="btn btn-sm ss-btn-soft">Open</a>
            </div>
            <div class="table-responsive">
                <table class="table ss-table rgs-table align-middle">
                    <thead><tr><th>Exam</th><th>Subject</th><th>Marks</th><th>Grade</th><th>Result</th></tr></thead>
                    <tbody>
                        @forelse($recentMarks as $mark)
                            <tr>
                                <td data-label="Exam">{{ $mark->exam?->name ?? 'N/A' }}</td>
                                <td data-label="Subject">{{ $mark->subject?->name ?? 'N/A' }}</td>
                                <td data-label="Marks"><strong>{{ $mark->obtained_marks }}/{{ $mark->total_marks }}</strong></td>
                                <td data-label="Grade"><span class="ss-badge ss-badge-blue">{{ $mark->grade ?? 'N/A' }}</span></td>
                                <td data-label="Result"><x-status-badge :value="$mark->result ?? 'pending'" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state title="No marks yet" message="Marks entered by teachers will appear here." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="ss-panel-card h-100">
            <div class="ss-card-head">
                <div><span class="ss-kicker">Quick Access</span><h2>Student Tools</h2></div>
            </div>
            <div class="d-grid gap-2">
                <a class="ss-action-card" href="{{ route('student.profile') }}"><span><i class="bi bi-person-badge"></i>Profile</span><i class="bi bi-arrow-right"></i></a>
                <a class="ss-action-card" href="{{ route('student.attendance') }}"><span><i class="bi bi-calendar-check"></i>Attendance</span><i class="bi bi-arrow-right"></i></a>
                <a class="ss-action-card" href="{{ route('student.fees') }}"><span><i class="bi bi-cash-coin"></i>Fees</span><i class="bi bi-arrow-right"></i></a>
                <a class="ss-action-card" href="{{ route('student.notices') }}"><span><i class="bi bi-megaphone"></i>Notices</span><i class="bi bi-arrow-right"></i></a>
                <a class="ss-action-card" href="{{ route('student.leaves.create') }}"><span><i class="bi bi-calendar-plus"></i>Submit Leave</span><i class="bi bi-arrow-right"></i></a>
                <a class="ss-action-card" href="{{ $resultCardUrl }}"><span><i class="bi bi-file-earmark-pdf"></i>Result Card</span><i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection
