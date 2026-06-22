@extends('layouts.app')
@section('title', 'Bulk Photo Upload Preview')
@section('content')
<div class="ss-page-header">
    <div>
        <span class="ss-kicker">Students</span>
        <h1 class="page-title mb-1">Bulk Photo Upload Preview</h1>
        <p class="text-muted mb-0">Review matched, unmatched, and invalid photo files before updating student records.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.students.photos.import.index') }}" class="btn ss-btn-soft"><i class="bi bi-arrow-left me-1"></i>Upload Another ZIP</a>
        @if($reportRowsCount > 0)
            <a href="{{ route('admin.students.photos.import.report') }}" class="btn ss-btn-soft"><i class="bi bi-download me-1"></i>Download Report CSV</a>
        @endif
        @if($summary['matched_students'] > 0)
            <form method="POST" action="{{ route('admin.students.photos.import.confirm') }}" data-loading-message="Saving matched student photos, please wait...">
                @csrf
                <input type="hidden" name="upload_token" value="{{ $token }}">
                <button class="btn ss-btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i>Confirm Photo Upload</button>
            </form>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><x-stat-card icon="bi bi-images" label="Total Photos Found" :value="$summary['total_photos_found']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-file-image" label="Valid Image Files" :value="$summary['valid_image_files']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-person-check" label="Matched Students" :value="$summary['matched_students']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-exclamation-triangle" label="Unmatched / Invalid" :value="$summary['unmatched_photos'] + $summary['invalid_files']" /></div>
</div>

<div class="ss-table-card">
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
        <div>
            <span class="ss-kicker">Preview</span>
            <h2 class="h5 fw-bold mb-1">Photo Match Results</h2>
            <p class="text-muted mb-0">Only matched valid images will be applied when you confirm the upload.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table ss-table align-middle">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Filename</th>
                    <th>Matched Student</th>
                    <th>Admission #</th>
                    <th>Class</th>
                    <th>Section</th>
                    <th>Current Photo</th>
                    <th>Status</th>
                    <th>Error</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td data-label="Photo">
                            @if($row['preview_url'])
                                <img src="{{ $row['preview_url'] }}" class="ss-avatar" alt="{{ $row['filename'] }}">
                            @else
                                <span class="ss-avatar"><i class="bi bi-file-earmark-x"></i></span>
                            @endif
                        </td>
                        <td data-label="Filename">
                            <strong>{{ $row['filename'] }}</strong>
                            @if($row['match_method'])
                                <small class="d-block text-muted">Matched by {{ str_replace('_', ' ', $row['match_method']) }}</small>
                            @endif
                        </td>
                        <td data-label="Matched Student">{{ $row['student_name'] ?? 'N/A' }}</td>
                        <td data-label="Admission #">{{ $row['admission_number'] ?? 'N/A' }}</td>
                        <td data-label="Class">{{ $row['class'] ?? 'N/A' }}</td>
                        <td data-label="Section">{{ $row['section'] ?? 'N/A' }}</td>
                        <td data-label="Current Photo">{{ $row['current_photo_status'] }}</td>
                        <td data-label="Status">
                            @if($row['status'] === 'matched')
                                <span class="badge badge-active">Matched</span>
                            @elseif($row['status'] === 'unmatched')
                                <span class="badge badge-pending">Unmatched</span>
                            @else
                                <span class="badge badge-inactive">Invalid File</span>
                            @endif
                        </td>
                        <td data-label="Error">
                            @if($row['error'])
                                <span class="text-danger fw-semibold">{{ $row['error'] }}</span>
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
        <a href="{{ route('admin.students.photos.import.index') }}" class="btn ss-btn-soft">Upload Another ZIP</a>
        @if($reportRowsCount > 0)
            <a href="{{ route('admin.students.photos.import.report') }}" class="btn ss-btn-soft"><i class="bi bi-download me-1"></i>Report CSV</a>
        @endif
        @if($summary['matched_students'] > 0)
            <form method="POST" action="{{ route('admin.students.photos.import.confirm') }}" data-loading-message="Saving matched student photos, please wait...">
                @csrf
                <input type="hidden" name="upload_token" value="{{ $token }}">
                <button class="btn ss-btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i>Confirm Photo Upload</button>
            </form>
        @endif
    </div>
</div>
@endsection
