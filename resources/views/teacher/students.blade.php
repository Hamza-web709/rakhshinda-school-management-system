@extends('layouts.app')

@section('title', 'My Students')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Classroom Directory</span>
        <h1 class="page-title mb-1">My Students</h1>
        <p class="text-muted mb-0">Students from classes assigned to {{ $teacher->full_name ?? auth()->user()->name }}.</p>
    </div>
    <a href="{{ route('teacher.attendance.index') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-calendar-check me-1"></i>Mark Attendance</a>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3" data-class-section-filter>
        <div class="col-lg-4">
            <label class="form-label" for="q">Search</label>
            <input id="q" type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Name, admission no, father, roll">
        </div>
        <div class="col-lg-3">
            <label class="form-label" for="class_id">Class</label>
            <select id="class_id" name="class_id" class="form-select" data-class-select>
                <option value="">All assigned classes</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected((string) $classId === (string) $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-3">
            <label class="form-label" for="section_id">Section</label>
            <select id="section_id" name="section_id" class="form-select" data-section-select>
                <option value="">All sections</option>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" data-section-class-id="{{ $section->class_id }}" data-section-name="{{ $section->name }}" @selected((string) $sectionId === (string) $section->id)>Section {{ $section->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2 d-flex align-items-end">
            <button class="btn rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
    </form>
</div>

@if(!empty($accessDenied))
    <div class="rgs-alert-box danger mb-4">
        <i class="bi bi-shield-lock"></i>
        <span>You are not assigned to the selected class or section.</span>
    </div>
@endif

<div class="ss-table-card rgs-table-card">
    <div class="table-responsive">
        <table class="table ss-table rgs-table align-middle">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Admission No</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>Roll</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td data-label="Student">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $student->photo_url }}" class="ss-avatar" alt="{{ $student->full_name }}">
                                <div>
                                    <strong>{{ $student->full_name }}</strong>
                                    <small class="d-block text-muted">{{ $student->father_name ?? 'Father name not set' }}</small>
                                </div>
                            </div>
                        </td>
                        <td data-label="Admission No">{{ $student->admission_number ?? 'N/A' }}</td>
                        <td data-label="Class">{{ $student->class?->name ?? 'N/A' }}</td>
                        <td data-label="Section">{{ $student->section?->name ?? 'N/A' }}</td>
                        <td data-label="Roll">{{ $student->roll_number ?? 'N/A' }}</td>
                        <td data-label="Status"><x-status-badge :value="$student->status" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"><x-empty-state title="No students found" message="Adjust filters or confirm your class assignments." /></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="rgs-pagination">{{ $students->links() }}</div>
</div>
@endsection
