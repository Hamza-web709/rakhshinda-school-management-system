@extends('layouts.app')

@section('title', 'Child Attendance')

@push('styles')
<link href="{{ asset('assets/css/parent-panel.css') }}" rel="stylesheet">
@endpush

@section('content')
@php
    $summary = $attendanceSummary ?? ['total' => 0, 'present' => 0, 'absent' => 0, 'late' => 0, 'leave' => 0, 'percentage' => 0];
@endphp

<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Attendance</span>
        <h1 class="page-title mb-1">{{ $student->full_name ?? 'Child' }} Attendance</h1>
        <p class="text-muted mb-0">Attendance records scoped to this linked child only.</p>
    </div>
    <a href="{{ route('parent.dashboard', ['student_id' => $student->id]) }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-xl-2"><x-stat-card icon="bi bi-graph-up" label="Attendance" :value="($summary['percentage'] ?? 0).'%'"/></div>
    <div class="col-md-4 col-xl-2"><x-stat-card icon="bi bi-calendar3" label="Records" :value="$summary['total'] ?? 0" /></div>
    <div class="col-md-4 col-xl-2"><x-stat-card icon="bi bi-person-check" label="Present" :value="$summary['present'] ?? 0" /></div>
    <div class="col-md-4 col-xl-2"><x-stat-card icon="bi bi-person-x" label="Absent" :value="$summary['absent'] ?? 0" /></div>
    <div class="col-md-4 col-xl-2"><x-stat-card icon="bi bi-clock-history" label="Late" :value="$summary['late'] ?? 0" /></div>
    <div class="col-md-4 col-xl-2"><x-stat-card icon="bi bi-calendar-minus" label="Leave" :value="$summary['leave'] ?? 0" /></div>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3">
        <div class="col-md-3">
            <label class="form-label" for="month">Month</label>
            <input id="month" type="month" name="month" value="{{ request('month') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="from_date">From</label>
            <input id="from_date" type="date" name="from_date" value="{{ request('from_date') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="to_date">To</label>
            <input id="to_date" type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">
        </div>
        <div class="col-md-3 d-flex align-items-end gap-2">
            <button class="btn rgs-btn rgs-btn-primary flex-fill" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
            <a href="{{ route('parent.child.attendance', $student) }}" class="btn rgs-btn rgs-btn-soft">Reset</a>
        </div>
    </form>
</div>

<div class="ss-table-card rgs-table-card">
    <div class="table-responsive">
        <table class="table ss-table rgs-table align-middle">
            <thead><tr><th>Date</th><th>Class</th><th>Section</th><th>Status</th><th>Remarks</th></tr></thead>
            <tbody>
                @forelse($attendances as $attendance)
                    <tr>
                        <td data-label="Date">{{ $attendance->attendance_date?->format('M d, Y') ?? 'N/A' }}</td>
                        <td data-label="Class">{{ $attendance->class?->name ?? $student->class?->name ?? 'N/A' }}</td>
                        <td data-label="Section">{{ $attendance->section?->name ?? $student->section?->name ?? 'N/A' }}</td>
                        <td data-label="Status"><x-status-badge :value="$attendance->status ?? 'pending'" /></td>
                        <td data-label="Remarks">{{ $attendance->remarks ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5"><x-empty-state title="No attendance records" message="Attendance will appear after it is marked by the school." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="rgs-pagination">{{ $attendances->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
