@extends('layouts.app')
@section('title', 'Bulk Import Students')
@section('content')
<div class="ss-page-header">
    <div>
        <span class="ss-kicker">Students</span>
        <h1 class="page-title mb-1">Bulk Import Students</h1>
        <p class="text-muted mb-0">Upload a CSV file to create student and parent portal accounts in bulk.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.students.index') }}" class="btn ss-btn-soft"><i class="bi bi-arrow-left me-1"></i>All Students</a>
        <a href="{{ route('admin.students.import.template') }}" class="btn ss-btn-primary"><i class="bi bi-download me-1"></i>Download CSV Template</a>
    </div>
</div>

@unless($schoolAvailable)
    <div class="alert ss-alert ss-alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>Bulk import needs an admin account with an assigned school.
    </div>
@endunless

<div class="row g-4">
    <div class="col-lg-7">
        <div class="ss-form-card h-100">
            <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                <div>
                    <span class="ss-kicker">CSV Upload</span>
                    <h2 class="h5 fw-bold mb-1">Upload and Preview</h2>
                    <p class="text-muted mb-0">The system validates every row first. Nothing is imported until you confirm the preview.</p>
                </div>
                <span class="ss-card-icon"><i class="bi bi-filetype-csv"></i></span>
            </div>

            <form method="POST" action="{{ route('admin.students.import.preview') }}" enctype="multipart/form-data" class="row g-3" data-loading-message="Validating CSV rows, please wait...">
                @csrf
                @if(($branches ?? collect())->isNotEmpty())
                    <div class="col-12">
                        <label class="form-label" for="school_branch_id">Default Branch / Campus</label>
                        <select id="school_branch_id" name="school_branch_id" class="form-select @error('school_branch_id') is-invalid @enderror">
                            <option value="">Use branch_code from CSV{{ $branches->count() === 1 ? ' or default to '.$branches->first()->name : '' }}</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" @selected(old('school_branch_id') == $branch->id)>{{ $branch->name }} ({{ $branch->code }})</option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-1">Rows with branch_code use that campus; rows without it use this selected branch.</small>
                        @error('school_branch_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                @endif
                <div class="col-12">
                    <label class="form-label required" for="csv_file">CSV File</label>
                    <div class="ss-upload-box">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <input id="csv_file" type="file" name="csv_file" class="form-control" accept=".csv,.txt,text/csv" required @disabled(! $schoolAvailable)>
                        <span>Use the downloaded template. Supported file types: CSV or TXT, up to 5 MB.</span>
                    </div>
                    @error('csv_file')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <div class="ss-form-actions">
                        <a href="{{ route('admin.students.import.template') }}" class="btn ss-btn-soft"><i class="bi bi-download me-1"></i>Template</a>
                        <button class="btn ss-btn-primary" type="submit" @disabled(! $schoolAvailable)><i class="bi bi-eye me-1"></i>Upload & Preview</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="ss-card h-100">
            <div class="ss-card-icon mb-3"><i class="bi bi-list-check"></i></div>
            <h2>Import Instructions</h2>
            <div class="ss-check-list">
                <span><i class="bi bi-check-circle"></i>Download the CSV template and keep the header row unchanged.</span>
                <span><i class="bi bi-check-circle"></i>Do not add username, email, or password columns; the system generates them automatically.</span>
                <span><i class="bi bi-check-circle"></i>Class and section names must already exist in the admin panel.</span>
                <span><i class="bi bi-check-circle"></i>Use branch_code for row-level campus assignment, or select one default branch before upload.</span>
                <span><i class="bi bi-check-circle"></i>Empty status values are imported as Active.</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-4">
        <div class="ss-card h-100">
            <div class="ss-card-icon mb-3"><i class="bi bi-key"></i></div>
            <h2>Auto Credential Format</h2>
            <p class="mb-2"><strong>Student username:</strong> meaningfulname@admissionnumber</p>
            <p class="mb-2"><strong>Parent username:</strong> parent_meaningfulname@admissionnumber</p>
            <p class="mb-2"><strong>Email:</strong> meaningfulname.admissionnumber@student.rgs.local</p>
            <p class="mb-3"><strong>Password:</strong> admission_number@DDMM</p>
            <div class="p-3 rounded border bg-light">
                <strong>Muhammad Usman Ali + 00876 + 19-04-2007</strong>
                <small class="d-block text-muted mt-1">Student: usman@00876 / usman.00876@student.rgs.local</small>
                <small class="d-block text-muted">Parent: parent_usman@00876 / parent.usman.00876@parent.rgs.local</small>
                <small class="d-block text-muted">Password: 00876@1904</small>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="ss-card h-100">
            <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                <div>
                    <div class="ss-card-icon mb-3"><i class="bi bi-columns-gap"></i></div>
                    <h2>Required Columns</h2>
                    <p>These CSV headers must be present. Optional columns can be empty; status may be omitted and will default to Active.</p>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @foreach($requiredHeaders as $header)
                    <span class="badge badge-active">{{ $header }}</span>
                @endforeach
            </div>
            <div class="mt-3">
                <span class="d-block fw-bold mb-2">Template Headers</span>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($headers as $header)
                        <span class="badge badge-normal">{{ $header }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
