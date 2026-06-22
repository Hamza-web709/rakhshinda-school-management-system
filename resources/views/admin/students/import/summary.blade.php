@extends('layouts.app')
@section('title', 'Bulk Import Summary')
@section('content')
<div class="ss-page-header">
    <div>
        <span class="ss-kicker">Students</span>
        <h1 class="page-title mb-1">Bulk Import Summary</h1>
        <p class="text-muted mb-0">Student and parent portal accounts were processed from the validated CSV rows.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.students.index') }}" class="btn ss-btn-soft"><i class="bi bi-mortarboard me-1"></i>All Students</a>
        <a href="{{ route('admin.students.import.index') }}" class="btn ss-btn-soft"><i class="bi bi-upload me-1"></i>New Import</a>
        @if($credentialsCount > 0)
            <a href="{{ route('admin.students.import.credentials') }}" class="btn ss-btn-primary"><i class="bi bi-key me-1"></i>Download Login Credentials CSV</a>
        @endif
        @if($failedRowsCount > 0)
            <a href="{{ route('admin.students.import.failed') }}" class="btn ss-btn-soft"><i class="bi bi-file-earmark-x me-1"></i>Download Failed Rows CSV</a>
        @endif
    </div>
</div>

<div class="alert ss-alert ss-alert-success" role="alert">
    <i class="bi bi-shield-check me-2"></i>Plain passwords were not saved to the database. They are only available from this import session through the credentials CSV.
</div>

<div class="row g-3">
    <div class="col-md-3"><x-stat-card icon="bi bi-table" label="Total Rows" :value="$summary['total_rows']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-check-circle" label="Valid Rows" :value="$summary['valid_rows']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-exclamation-triangle" label="Invalid Rows" :value="$summary['invalid_rows']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-person-check" label="Imported Students" :value="$summary['imported_students']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-person-badge" label="Created Student Accounts" :value="$summary['created_student_accounts']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-people" label="Created Parent Accounts" :value="$summary['created_parent_accounts']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-link-45deg" label="Linked Existing Parents" :value="$summary['linked_existing_parents']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-person-vcard" label="Generated Student Usernames" :value="$summary['auto_student_usernames'] ?? 0" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-person-lines-fill" label="Generated Parent Usernames" :value="$summary['auto_parent_usernames'] ?? 0" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-envelope-plus" label="Generated Student Emails" :value="$summary['auto_student_emails']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-envelope-check" label="Generated Parent Emails" :value="$summary['auto_parent_emails']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-key" label="Generated Passwords" :value="$summary['auto_passwords']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-file-earmark-x" label="Failed Rows" :value="$summary['failed_rows']" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-envelope-exclamation" label="Duplicate Emails" :value="$summary['duplicate_emails']" /></div>
</div>

<div class="ss-table-card mt-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
        <div>
            <span class="ss-kicker">Downloads</span>
            <h2 class="h5 fw-bold mb-1">Import Files</h2>
            <p class="text-muted mb-0">Download credentials immediately for distribution, and failed rows for correction and re-upload.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap align-items-start">
            @if($credentialsCount > 0)
                <a href="{{ route('admin.students.import.credentials') }}" class="btn ss-btn-primary"><i class="bi bi-download me-1"></i>Login Credentials</a>
            @endif
            @if($failedRowsCount > 0)
                <a href="{{ route('admin.students.import.failed') }}" class="btn ss-btn-soft"><i class="bi bi-download me-1"></i>Failed Rows</a>
            @endif
        </div>
    </div>
</div>
@endsection
