@extends('layouts.app')
@section('title', 'Bulk Import Preview')
@section('content')
<div class="ss-page-header">
    <div>
        <span class="ss-kicker">Students</span>
        <h1 class="page-title mb-1">Bulk Import Preview</h1>
        <p class="text-muted mb-0">Review validation results before importing. Only valid rows will be created.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.students.import.index') }}" class="btn ss-btn-soft"><i class="bi bi-arrow-left me-1"></i>Upload Again</a>
        <a href="{{ route('admin.students.import.template') }}" class="btn ss-btn-soft"><i class="bi bi-download me-1"></i>Template</a>
        @if($summary['valid_rows'] > 0)
            <form method="POST" action="{{ route('admin.students.import.confirm') }}" data-loading-message="Importing valid student records, please wait...">
                @csrf
                <input type="hidden" name="import_token" value="{{ $token }}">
                <button class="btn ss-btn-primary" type="submit"><i class="bi bi-database-check me-1"></i>Import Valid Records</button>
            </form>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <x-stat-card icon="bi bi-table" label="Total Rows" :value="$summary['total_rows']" />
    </div>
    <div class="col-md-4">
        <x-stat-card icon="bi bi-check-circle" label="Valid Rows" :value="$summary['valid_rows']" />
    </div>
    <div class="col-md-4">
        <x-stat-card icon="bi bi-exclamation-triangle" label="Invalid Rows" :value="$summary['invalid_rows']" />
    </div>
</div>

<div class="ss-table-card">
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
        <div>
            <span class="ss-kicker">Validation Results</span>
            <h2 class="h5 fw-bold mb-1">CSV Row Preview</h2>
            <p class="text-muted mb-0">Generated usernames and emails are prepared for rows that pass validation. Passwords are available after import in the credentials CSV.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table ss-table align-middle">
            <thead>
                <tr>
                    <th>Row</th>
                    <th>Student</th>
                    <th>Student Username</th>
                    <th>Student Email</th>
                    <th>Student Password</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>Branch</th>
                    <th>Parent</th>
                    <th>Parent Username</th>
                    <th>Parent Email</th>
                    <th>Parent Password</th>
                    <th>Status</th>
                    <th>Validation</th>
                    <th>Errors</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    @php
                        $data = $row['normalized'];
                        $parentPasswordLabel = $data['parent_existing_account']
                            ? 'Existing'
                            : ($data['parent_password_generated'] ? 'Generated' : 'Provided');
                    @endphp
                    <tr>
                        <td data-label="Row">{{ $row['row_number'] }}</td>
                        <td data-label="Student">
                            <strong>{{ $data['student_name'] ?: 'N/A' }}</strong>
                            <small class="d-block text-muted">Admission: {{ $data['admission_number'] ?: 'N/A' }}</small>
                        </td>
                        <td data-label="Student Username">
                            <span class="d-block">{{ $data['student_username'] ?: 'N/A' }}</span>
                            <span class="badge badge-pending">Generated</span>
                        </td>
                        <td data-label="Student Email">
                            <span class="d-block">{{ $data['student_email'] ?: 'N/A' }}</span>
                            <span class="badge badge-pending">Generated</span>
                        </td>
                        <td data-label="Student Password">
                            <span class="badge badge-pending">Generated</span>
                        </td>
                        <td data-label="Class">{{ $data['class_name'] ?: 'N/A' }}</td>
                        <td data-label="Section">{{ $data['section_name'] ?: 'N/A' }}</td>
                        <td data-label="Branch">{{ $data['branch_name'] ?: 'N/A' }}</td>
                        <td data-label="Parent">
                            <strong>{{ $data['parent_name'] ?: 'N/A' }}</strong>
                            <small class="d-block text-muted text-capitalize">{{ $data['relationship'] ?: 'guardian' }}</small>
                        </td>
                        <td data-label="Parent Username">
                            <span class="d-block">{{ $data['parent_username'] ?: 'N/A' }}</span>
                            <span class="badge {{ $data['parent_existing_account'] ? 'badge-active' : 'badge-pending' }}">
                                {{ $data['parent_existing_account'] ? 'Existing' : 'Generated' }}
                            </span>
                        </td>
                        <td data-label="Parent Email">
                            <span class="d-block">{{ $data['parent_email'] ?: 'N/A' }}</span>
                            <span class="badge badge-pending">Generated</span>
                        </td>
                        <td data-label="Parent Password">
                            <span class="badge {{ $parentPasswordLabel === 'Generated' ? 'badge-pending' : ($parentPasswordLabel === 'Existing' ? 'badge-active' : 'badge-normal') }}">
                                {{ $parentPasswordLabel }}
                            </span>
                        </td>
                        <td data-label="Status">
                            <span class="badge badge-{{ $data['status'] }}">{{ $data['status_label'] }}</span>
                        </td>
                        <td data-label="Validation">
                            @if($row['is_valid'])
                                <span class="badge badge-active">Valid</span>
                            @else
                                <span class="badge badge-inactive">Invalid</span>
                            @endif
                        </td>
                        <td data-label="Errors">
                            @if($row['errors'])
                                <div class="d-grid gap-1">
                                    @foreach($row['errors'] as $error)
                                        <small class="text-danger fw-semibold">{{ $error }}</small>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted">None</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="ss-form-actions">
        <a href="{{ route('admin.students.import.index') }}" class="btn ss-btn-soft">Upload Another CSV</a>
        @if($summary['valid_rows'] > 0)
            <form method="POST" action="{{ route('admin.students.import.confirm') }}" data-loading-message="Importing valid student records, please wait...">
                @csrf
                <input type="hidden" name="import_token" value="{{ $token }}">
                <button class="btn ss-btn-primary" type="submit"><i class="bi bi-database-check me-1"></i>Import Valid Records</button>
            </form>
        @endif
    </div>
</div>
@endsection
