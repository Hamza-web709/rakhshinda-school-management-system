@extends('layouts.app')
@section('title', $teacher->full_name)
@section('content')
<div class="ss-profile-header">
    <div class="d-flex align-items-center gap-3">
        <img src="{{ $teacher->photo_url }}" class="ss-avatar ss-avatar-xl" alt="{{ $teacher->full_name }}">
        <div>
            <span class="ss-kicker">Teacher Profile</span>
            <h1>{{ $teacher->full_name }}</h1>
            <p>{{ $teacher->branch?->name ?? 'No branch' }} | {{ $teacher->specialization ?? 'Teacher' }} | {{ $teacher->qualification ?? 'Qualification not added' }}</p>
            <x-status-badge :value="$teacher->status" />
        </div>
    </div>
    <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn ss-btn-primary"><i class="bi bi-pencil me-1"></i>Edit Teacher</a>
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="ss-card h-100">
            <h2>Contact Information</h2>
            <div class="ss-detail-list">
                <div><span>Email</span><strong>{{ $teacher->email ?? 'N/A' }}</strong></div>
                <div><span>Phone</span><strong>{{ $teacher->phone ?? 'N/A' }}</strong></div>
                <div><span>Branch</span><strong>{{ $teacher->branch?->name ?? 'N/A' }}</strong></div>
                <div><span>Joining Date</span><strong>{{ $teacher->joining_date?->format('M d, Y') ?? 'N/A' }}</strong></div>
                <div><span>Salary</span><strong>{{ $teacher->salary ? number_format($teacher->salary) : 'N/A' }}</strong></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row g-3 mb-4">
            <div class="col-md-4"><x-stat-card label="Assigned Classes" icon="bi bi-building" :value="$teacher->classes->count()" /></div>
            <div class="col-md-4"><x-stat-card label="Subjects" icon="bi bi-journal-bookmark" :value="$teacher->subjects->count()" /></div>
            <div class="col-md-4"><x-stat-card label="Students" icon="bi bi-mortarboard" :value="$studentsCount" /></div>
        </div>
        <div class="ss-card">
            <h2>Assignments</h2>
            <div class="mb-3">
                <span class="ss-kicker">Subjects</span>
                <div class="mt-2">
                    @forelse($teacher->subjects as $subject)
                        <span class="ss-badge ss-badge-blue me-2 mb-2">{{ $subject->name }}</span>
                    @empty
                        <p class="text-muted">No subjects assigned.</p>
                    @endforelse
                </div>
            </div>
            <div>
                <span class="ss-kicker">Classes</span>
                <div class="mt-2">
                    @forelse($teacher->classes as $class)
                        <span class="ss-badge ss-badge-gold me-2 mb-2">{{ $class->name }}</span>
                    @empty
                        <p class="text-muted mb-0">No classes assigned.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
