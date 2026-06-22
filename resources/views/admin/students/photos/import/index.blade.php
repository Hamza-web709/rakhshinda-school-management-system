@extends('layouts.app')
@section('title', 'Bulk Student Photo Upload')
@section('content')
<div class="ss-page-header">
    <div>
        <span class="ss-kicker">Students</span>
        <h1 class="page-title mb-1">Bulk Student Photo Upload</h1>
        <p class="text-muted mb-0">Upload a ZIP file of student photos and match them automatically using admission numbers.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.students.index') }}" class="btn ss-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back to Students</a>
    </div>
</div>

@unless($schoolAvailable)
    <div class="alert ss-alert ss-alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>Bulk photo upload needs an admin account with an assigned school.
    </div>
@endunless

<div class="row g-4">
    <div class="col-lg-7">
        <div class="ss-form-card h-100">
            <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                <div>
                    <span class="ss-kicker">ZIP Upload</span>
                    <h2 class="h5 fw-bold mb-1">Upload and Preview</h2>
                    <p class="text-muted mb-0">Photos are previewed and matched before any student record is updated.</p>
                </div>
                <span class="ss-card-icon"><i class="bi bi-file-zip"></i></span>
            </div>

            <form method="POST" action="{{ route('admin.students.photos.import.preview') }}" enctype="multipart/form-data" class="row g-3" data-loading-message="Reading ZIP and matching photos, please wait...">
                @csrf
                <div class="col-12">
                    <label class="form-label required" for="photos_zip">Student Photos ZIP</label>
                    <div class="ss-upload-box">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <input id="photos_zip" type="file" name="photos_zip" class="form-control" accept=".zip,application/zip" required @disabled(! $schoolAvailable)>
                        <span>Upload a ZIP file up to {{ $maxUploadMb }} MB. Supported image formats: {{ strtoupper(implode(', ', $allowedExtensions)) }}.</span>
                    </div>
                    @error('photos_zip')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <div class="ss-form-actions">
                        <a href="{{ route('admin.students.index') }}" class="btn ss-btn-soft">Cancel</a>
                        <button class="btn ss-btn-primary" type="submit" @disabled(! $schoolAvailable)><i class="bi bi-eye me-1"></i>Upload & Preview</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="ss-card h-100">
            <div class="ss-card-icon mb-3"><i class="bi bi-card-image"></i></div>
            <h2>Photo Naming Rules</h2>
            <div class="ss-check-list">
                <span><i class="bi bi-check-circle"></i>Name each photo using the student admission number.</span>
                <span><i class="bi bi-check-circle"></i>Example filename: <strong>ADM-001.jpg</strong></span>
                <span><i class="bi bi-check-circle"></i>Folders inside the ZIP are ignored safely.</span>
                <span><i class="bi bi-check-circle"></i>The system previews matches before applying updates.</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-4">
        <div class="ss-card h-100">
            <div class="ss-card-icon mb-3"><i class="bi bi-person-vcard"></i></div>
            <h2>Naming Example</h2>
            <div class="ss-detail-list">
                <div><span>Student</span><strong>Usman Ali</strong></div>
                <div><span>Admission Number</span><strong>ADM-001</strong></div>
                <div><span>Photo Filename</span><strong>ADM-001.jpg</strong></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="ss-card h-100">
            <div class="ss-card-icon mb-3"><i class="bi bi-shield-check"></i></div>
            <h2>Matching and Security</h2>
            <p>Admission number matching ignores case and separators, so <strong>ADM-001.jpg</strong>, <strong>adm-001.png</strong>, <strong>ADM 001.jpeg</strong>, and <strong>ADM_001.webp</strong> can match the same student. If admission number matching fails, the importer checks the student’s existing stored profile photo filename.</p>
            <p class="mt-3">Only valid image files are stored. ZIP paths are not trusted, and filenames are sanitized before preview or upload.</p>
        </div>
    </div>
</div>
@endsection
