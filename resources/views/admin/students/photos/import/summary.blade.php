@extends('layouts.app')
@section('title', 'Bulk Photo Upload Summary')
@section('content')
<div class="ss-page-header">
    <div>
        <span class="ss-kicker">Students</span>
        <h1 class="page-title mb-1">Bulk Photo Upload Summary</h1>
        <p class="text-muted mb-0">Matched student photos were saved and student profile records were updated.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.students.index') }}" class="btn ss-btn-soft"><i class="bi bi-mortarboard me-1"></i>Back to Students</a>
        <a href="{{ route('admin.students.photos.import.index') }}" class="btn ss-btn-soft"><i class="bi bi-upload me-1"></i>Upload Another ZIP</a>
        @if($reportRowsCount > 0)
            <a href="{{ route('admin.students.photos.import.report') }}" class="btn ss-btn-primary"><i class="bi bi-download me-1"></i>Download Report CSV</a>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-md-3"><x-stat-card icon="bi bi-images" label="Total Photos Found" :value="$summary['total_photos_found']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-file-image" label="Valid Image Files" :value="$summary['valid_image_files']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-person-check" label="Matched Students" :value="$summary['matched_students']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-card-image" label="Updated Photos" :value="$summary['updated_photos']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-question-circle" label="Unmatched Photos" :value="$summary['unmatched_photos']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-file-earmark-x" label="Invalid Files" :value="$summary['invalid_files']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-exclamation-triangle" label="Failed Uploads" :value="$summary['failed_uploads']" /></div>
</div>

<div class="ss-table-card mt-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
        <div>
            <span class="ss-kicker">Next Steps</span>
            <h2 class="h5 fw-bold mb-1">Review Results</h2>
            <p class="text-muted mb-0">Updated photos now use the same student photo field as manual uploads and will appear on student lists, dashboards, and profile pages.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap align-items-start">
            <a href="{{ route('admin.students.index') }}" class="btn ss-btn-soft">Back to Students</a>
            @if($reportRowsCount > 0)
                <a href="{{ route('admin.students.photos.import.report') }}" class="btn ss-btn-primary"><i class="bi bi-download me-1"></i>Report CSV</a>
            @endif
        </div>
    </div>
</div>
@endsection
