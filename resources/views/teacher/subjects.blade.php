@extends('layouts.app')

@section('title', 'My Subjects')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Subject Assignment</span>
        <h1 class="page-title mb-1">My Subjects</h1>
        <p class="text-muted mb-0">Subjects linked to your teaching timetable and marks entry permissions.</p>
    </div>
    <a href="{{ route('teacher.marks.index') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-pencil-square me-1"></i>Enter Marks</a>
</div>

<div class="row g-3">
    @forelse($subjects as $subject)
        @php
            $assignments = collect($subjectAssignments[$subject->id] ?? []);
            $linkedClasses = $assignments->filter(fn($item) => $item->class_id)->unique('class_id')->values();
        @endphp
        <div class="col-lg-4 col-md-6">
            <div class="rgs-table-card h-100">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                    <div>
                        <span class="ss-kicker">{{ ucfirst($subject->type ?? 'core') }}</span>
                        <h2 class="h5 fw-bold mb-1">{{ $subject->name }}</h2>
                        <p class="text-muted mb-0">{{ $subject->code ?? 'No code' }}</p>
                    </div>
                    <x-status-badge :value="$subject->status" />
                </div>
                <div class="mb-3">
                    <strong class="small text-muted text-uppercase">Linked Classes</strong>
                    <div class="ss-chip-row mt-2">
                        @forelse($linkedClasses as $assignment)
                            <span class="ss-role-chip">
                                {{ $assignment->class_name }}
                                @if($assignment->section_name)
                                    / {{ $assignment->section_name }}
                                @endif
                            </span>
                        @empty
                            <span class="text-muted small">No class link found</span>
                        @endforelse
                    </div>
                </div>
                <div class="rgs-actions">
                    <a href="{{ route('teacher.marks.index', ['subject_id' => $subject->id]) }}" class="btn btn-sm rgs-btn rgs-btn-primary"><i class="bi bi-pencil-square me-1"></i>Marks</a>
                    @if($linkedClasses->first())
                        <a href="{{ route('teacher.students', ['class_id' => $linkedClasses->first()->class_id]) }}" class="btn btn-sm rgs-btn rgs-btn-soft"><i class="bi bi-people me-1"></i>Students</a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <x-empty-state title="No assigned subjects" message="Subject assignments will appear here after administration updates your profile." />
        </div>
    @endforelse
</div>

<div class="rgs-pagination mt-3">{{ $subjects->links('pagination::bootstrap-5') }}</div>
@endsection
