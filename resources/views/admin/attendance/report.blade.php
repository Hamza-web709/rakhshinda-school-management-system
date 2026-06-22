@extends('layouts.app')

@section('title', 'Attendance Report')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Daily Operations</span>
        <h1 class="page-title mb-1">Attendance Report</h1>
        <p class="text-muted mb-0">Filter by month, class, section, student, or status.</p>
    </div>
    <a href="{{ route('admin.reports.attendance', request()->query()) }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3" data-class-section-filter>
        <div class="col-md-2">
            <label class="form-label" for="month">Month</label>
            <input id="month" type="month" name="month" value="{{ request('month') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label" for="class_id">Class</label>
            <select id="class_id" name="class_id" class="form-select" data-class-select>
                <option value="">All classes</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="section_id">Section</label>
            <select id="section_id" name="section_id" class="form-select" data-section-select>
                <option value="">All sections</option>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" data-section-class-id="{{ $section->class_id }}" data-section-name="{{ $section->name }}" @selected(request('section_id') == $section->id)>Section {{ $section->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="student_id">Student</label>
            <select id="student_id" name="student_id" class="form-select">
                <option value="">All students</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" @selected(request('student_id') == $student->id)>{{ $student->full_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach(['present','absent','late','leave'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button class="btn rgs-btn rgs-btn-primary w-100" type="submit" title="Filter"><i class="bi bi-funnel"></i></button>
        </div>
    </form>
</div>

<div class="ss-table-card rgs-table-card">
    <div class="table-responsive">
        <table class="table ss-table rgs-table align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>Status</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                    <tr>
                        <td data-label="Date">{{ $attendance->attendance_date?->format('M d, Y') }}</td>
                        <td data-label="Student">{{ $attendance->student?->full_name ?? 'N/A' }}</td>
                        <td data-label="Class">{{ $attendance->class?->name ?? 'N/A' }}</td>
                        <td data-label="Section">{{ $attendance->section?->name ?? 'N/A' }}</td>
                        <td data-label="Status"><x-status-badge :value="$attendance->status" /></td>
                        <td data-label="Remarks">{{ $attendance->remarks ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty-state title="No attendance records" message="Mark attendance or adjust filters." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="rgs-pagination">{{ $attendances->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
