@extends('layouts.app')

@section('title', $student->full_name ?? 'Child Profile')

@push('styles')
<link href="{{ asset('assets/css/parent-panel.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Child Profile</span>
        <h1 class="page-title mb-1">{{ $student->full_name ?? 'Student' }}</h1>
        <p class="text-muted mb-0">Read-only admission, class, and guardian information for this linked child.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('parent.dashboard', ['student_id' => $student->id]) }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
        <a href="{{ route('parent.result-card', $student) }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-file-earmark-pdf me-1"></i>Result Card</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="rgs-table-card text-center h-100">
            <img src="{{ $student->photo_url }}" class="avatar-lg mb-3" alt="{{ $student->full_name }}">
            <h2 class="h4 fw-bold mb-1">{{ $student->full_name ?? 'Student' }}</h2>
            <p class="text-muted mb-2">{{ $student->admission_number ?? 'Admission not set' }}</p>
            <x-status-badge :value="$student->status ?? 'active'" />
            <div class="rgs-info-list mt-4 text-start">
                <div><span>Class</span><strong>{{ $student->class?->name ?? 'N/A' }}</strong></div>
                <div><span>Section</span><strong>{{ $student->section?->name ?? 'N/A' }}</strong></div>
                <div><span>Roll No</span><strong>{{ $student->roll_number ?? 'N/A' }}</strong></div>
                <div><span>Admission Date</span><strong>{{ $student->admission_date?->format('M d, Y') ?? 'N/A' }}</strong></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="rgs-form-card mb-4">
            <div class="rgs-panel-head">
                <div><span class="ss-kicker">Student Record</span><h2>Personal details</h2></div>
            </div>
            <div class="row g-3">
                @foreach([
                    'Full Name' => $student->full_name ?? 'N/A',
                    'Gender' => ucfirst($student->gender ?? 'N/A'),
                    'Date of Birth' => $student->date_of_birth?->format('M d, Y') ?? 'N/A',
                    'Phone' => $student->phone ?? 'N/A',
                    'Email' => $student->email ?? 'N/A',
                    'Father Name' => $student->father_name ?? 'N/A',
                    'Mother Name' => $student->mother_name ?? 'N/A',
                    'Address' => $student->address ?? 'N/A',
                ] as $label => $value)
                    <div class="{{ $label === 'Address' ? 'col-12' : 'col-md-6' }}">
                        <div class="rgs-mobile-card">
                            <span class="text-muted small d-block">{{ $label }}</span>
                            <strong>{{ $value }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rgs-table-card">
            <div class="rgs-panel-head">
                <div><span class="ss-kicker">Guardian Information</span><h2>Linked parents</h2></div>
            </div>
            <div class="table-responsive">
                <table class="table ss-table rgs-table align-middle">
                    <thead><tr><th>Name</th><th>Relationship</th><th>Phone</th><th>Email</th><th>CNIC</th></tr></thead>
                    <tbody>
                        @forelse($student->parents as $guardian)
                            <tr>
                                <td data-label="Name">{{ $guardian->full_name ?? 'N/A' }}</td>
                                <td data-label="Relationship">{{ ucfirst($guardian->relationship ?? 'guardian') }}</td>
                                <td data-label="Phone">{{ $guardian->phone ?? 'N/A' }}</td>
                                <td data-label="Email">{{ $guardian->email ?? 'N/A' }}</td>
                                <td data-label="CNIC">{{ $guardian->cnic ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state title="No guardians linked" message="Guardian records will appear after school office linking." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
