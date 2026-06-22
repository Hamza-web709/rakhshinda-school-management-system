@extends('layouts.app')

@section('title', 'Admissions')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Admissions</span>
        <h1 class="page-title mb-1">Admissions Overview</h1>
        <p class="text-muted mb-0">Admission activity is managed from student records and import tools.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.students.create') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-person-plus me-1"></i>Add Student</a>
        <a href="{{ route('admin.students.import.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-upload me-1"></i>Bulk Import</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-person-plus" label="Filtered Admissions" :value="$stats['total'] ?? 0" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-calendar-month" label="This Month" :value="$stats['thisMonth'] ?? 0" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-check-circle" label="Active Students" :value="$stats['active'] ?? 0" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-pause-circle" label="Inactive Students" :value="$stats['inactive'] ?? 0" /></div>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3">
        <div class="col-md-3">
            <label class="form-label" for="date_from">From</label>
            <input id="date_from" type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="date_to">To</label>
            <input id="date_to" type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="class_id">Class</label>
            <select id="class_id" name="class_id" class="form-select">
                <option value="">All classes</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button class="btn rgs-btn rgs-btn-primary w-100" type="submit" title="Filter"><i class="bi bi-funnel"></i></button>
        </div>
    </form>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="ss-table-card rgs-table-card h-100">
            <div class="rgs-panel-head">
                <div>
                    <h2>Latest Admissions</h2>
                    <p>Students ordered by admission date.</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table ss-table rgs-table align-middle">
                    <thead>
                        <tr>
                            <th>Admission #</th>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Section</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($admissions as $student)
                            <tr>
                                <td data-label="Admission #">{{ $student->admission_number }}</td>
                                <td data-label="Student">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $student->photo_url }}" class="ss-avatar" alt="{{ $student->full_name }}">
                                        <div>
                                            <strong>{{ $student->full_name }}</strong>
                                            <small class="d-block text-muted">{{ $student->father_name ?? 'Father not recorded' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Class">{{ $student->class?->name ?? 'N/A' }}</td>
                                <td data-label="Section">{{ $student->section?->name ?? 'N/A' }}</td>
                                <td data-label="Date">{{ $student->admission_date?->format('M d, Y') ?? 'N/A' }}</td>
                                <td data-label="Status"><x-status-badge :value="$student->status" /></td>
                                <td data-label="Actions" class="text-end">
                                    <div class="rgs-actions">
                                        <a href="{{ route('admin.students.show', $student) }}" class="btn ss-icon-btn" title="View"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('admin.students.edit', $student) }}" class="btn ss-icon-btn" title="Edit"><i class="bi bi-pencil"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7"><x-empty-state title="No admissions found" message="Add a student or adjust filters." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="rgs-pagination">{{ $admissions->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="rgs-panel h-100">
            <div class="rgs-panel-head">
                <div>
                    <h2>Class-Wise Admissions</h2>
                    <p>Filtered student counts by class.</p>
                </div>
            </div>
            <div class="rgs-info-list">
                @forelse($classWiseAdmissions as $class)
                    <div>
                        <span>{{ $class->name }}</span>
                        <strong>{{ $class->admissions_count }}</strong>
                    </div>
                @empty
                    <div class="rgs-empty">No classes configured.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
