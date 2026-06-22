@extends('layouts.app')

@section('title', 'My Classes')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Teaching Load</span>
        <h1 class="page-title mb-1">My Classes</h1>
        <p class="text-muted mb-0">Classes and sections assigned to {{ $teacher->full_name ?? auth()->user()->name }}.</p>
    </div>
    <a href="{{ route('teacher.students') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-mortarboard me-1"></i>View Students</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><x-stat-card icon="bi bi-building" label="Assigned Classes" :value="$classes->total()" /></div>
    <div class="col-md-4"><x-stat-card icon="bi bi-grid" label="Visible Sections" :value="$classes->getCollection()->sum(fn($class) => $class->sections->count())" /></div>
    <div class="col-md-4"><x-stat-card icon="bi bi-people" label="Students" :value="$classes->getCollection()->sum('students_count')" /></div>
</div>

<div class="row g-3">
    @forelse($classes as $class)
        <div class="col-lg-4 col-md-6">
            <div class="rgs-table-card h-100">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                    <div>
                        <span class="ss-kicker">Class</span>
                        <h2 class="h5 fw-bold mb-1">{{ $class->name }}</h2>
                        <p class="text-muted mb-0">{{ $class->students_count }} student(s)</p>
                    </div>
                    <x-status-badge :value="$class->status" />
                </div>
                <div class="ss-chip-row mb-3">
                    @forelse($class->sections as $section)
                        <span class="ss-role-chip">Section {{ $section->name }}</span>
                    @empty
                        <span class="text-muted small">No sections configured</span>
                    @endforelse
                </div>
                <div class="rgs-actions">
                    <a href="{{ route('teacher.students', ['class_id' => $class->id]) }}" class="btn btn-sm rgs-btn rgs-btn-soft"><i class="bi bi-people me-1"></i>Students</a>
                    <a href="{{ route('teacher.attendance.index', ['class_id' => $class->id]) }}" class="btn btn-sm rgs-btn rgs-btn-soft"><i class="bi bi-calendar-check me-1"></i>Attendance</a>
                    <a href="{{ route('teacher.marks.index', ['class_id' => $class->id]) }}" class="btn btn-sm rgs-btn rgs-btn-primary"><i class="bi bi-pencil-square me-1"></i>Marks</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <x-empty-state title="No assigned classes" message="Your assigned classes will appear here after administration assigns subjects and classes." />
        </div>
    @endforelse
</div>

<div class="rgs-pagination mt-3">{{ $classes->links('pagination::bootstrap-5') }}</div>
@endsection
