@extends('layouts.app')
@section('title', $student->full_name)
@section('content')
<div class="ss-profile-header">
    <div class="d-flex align-items-center gap-3">
        <img src="{{ $student->photo_url }}" class="ss-avatar ss-avatar-xl" alt="{{ $student->full_name }}">
        <div>
            <span class="ss-kicker">Student Profile</span>
            <h1>{{ $student->full_name }}</h1>
            <p>{{ $student->admission_number }} | {{ $student->branch?->name ?? 'No branch' }} | {{ $student->class?->name }} - {{ $student->section?->name }} | Roll {{ $student->roll_number ?? 'N/A' }}</p>
            <x-status-badge :value="$student->status" />
        </div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.students.edit', $student) }}" class="btn ss-btn-soft"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('admin.reports.student-profile', $student) }}" class="btn ss-btn-soft"><i class="bi bi-file-earmark-pdf me-1"></i>Profile PDF</a>
        @if($exam)
            <a href="{{ route('admin.reports.result-card', [$student, $exam]) }}" class="btn ss-btn-primary"><i class="bi bi-download me-1"></i>Report Card</a>
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="ss-card h-100">
            <h2>Parent Details</h2>
            <div class="ss-detail-list">
                <div><span>Father</span><strong>{{ $student->father_name ?? 'N/A' }}</strong></div>
                <div><span>Mother</span><strong>{{ $student->mother_name ?? 'N/A' }}</strong></div>
                <div><span>Phone</span><strong>{{ $student->phone ?? 'N/A' }}</strong></div>
                <div><span>Email</span><strong>{{ $student->email ?? 'N/A' }}</strong></div>
                <div><span>Address</span><strong>{{ $student->address ?? 'N/A' }}</strong></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row g-3 mb-4">
            <div class="col-md-4"><x-stat-card icon="bi bi-calendar-check" label="Attendance Summary" value="{{ $student->attendancePercentage(now()->format('Y-m')).'%' }}" /></div>
            <div class="col-md-4"><x-stat-card icon="bi bi-award" label="Result Records" :value="$student->marks->count()" /></div>
            <div class="col-md-4"><x-stat-card icon="bi bi-cash-coin" label="Fee Summary" :value="$student->fees->count()" /></div>
        </div>
        <div class="ss-card mb-4">
            <h2>Academic Details</h2>
            <div class="row g-3">
                <div class="col-md-4"><div class="ss-mini-metric"><strong>{{ $student->class?->name ?? 'N/A' }}</strong><span>Class</span></div></div>
                <div class="col-md-4"><div class="ss-mini-metric"><strong>{{ $student->section?->name ?? 'N/A' }}</strong><span>Section</span></div></div>
                <div class="col-md-4"><div class="ss-mini-metric"><strong>{{ $student->branch?->name ?? 'N/A' }}</strong><span>Branch</span></div></div>
                <div class="col-md-4"><div class="ss-mini-metric"><strong>{{ $student->admission_date?->format('M d, Y') ?? 'N/A' }}</strong><span>Admission Date</span></div></div>
            </div>
        </div>
        <div class="ss-card mb-4">
            <h2>Linked Parents</h2>
            @forelse($student->parents as $parent)
                <span class="ss-badge ss-badge-blue me-2 mb-2">{{ $parent->full_name }} - {{ $parent->relationship }}</span>
            @empty
                <p class="text-muted mb-0">No linked parent.</p>
            @endforelse
        </div>
        <div class="ss-card">
            <h2>Recent Activity Timeline</h2>
            <div class="ss-timeline ss-timeline-compact">
                @forelse($notices as $notice)
                    <div class="ss-timeline-item">
                        <strong>{{ $notice->title }}</strong>
                        <p>{{ $notice->body }}</p>
                    </div>
                @empty
                    <x-empty-state title="No recent activity" />
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
