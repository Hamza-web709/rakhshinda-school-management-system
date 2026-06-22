@extends('layouts.app')
@section('title', $parent->full_name)
@section('content')
<div class="ss-profile-header">
    <div>
        <span class="ss-kicker">Parent Profile</span>
        <h1>{{ $parent->full_name }}</h1>
        <p>{{ $parent->branch?->name ?? 'No branch' }} | {{ ucfirst($parent->relationship) }} | {{ $parent->phone ?? 'No phone added' }}</p>
        <x-status-badge :value="$parent->status" />
    </div>
    <a href="{{ route('admin.parents.edit', $parent) }}" class="btn ss-btn-primary"><i class="bi bi-pencil me-1"></i>Edit Parent</a>
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="ss-card h-100">
            <h2>Contact Information</h2>
            <div class="ss-detail-list">
                <div><span>Email</span><strong>{{ $parent->email ?? 'N/A' }}</strong></div>
                <div><span>Phone</span><strong>{{ $parent->phone ?? 'N/A' }}</strong></div>
                <div><span>Branch</span><strong>{{ $parent->branch?->name ?? 'N/A' }}</strong></div>
                <div><span>CNIC</span><strong>{{ $parent->cnic ?? 'N/A' }}</strong></div>
                <div><span>Address</span><strong>{{ $parent->address ?? 'N/A' }}</strong></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="ss-card">
            <div class="ss-card-head">
                <div><span class="ss-kicker">Linked Children</span><h2>Student access and records</h2></div>
                <span class="ss-badge ss-badge-blue">{{ $parent->students->count() }} linked</span>
            </div>
            <div class="row g-3">
                @forelse($parent->students as $student)
                    <div class="col-md-6">
                        <a class="ss-student-link-card" href="{{ route('admin.students.show', $student) }}">
                            <img src="{{ $student->photo_url }}" class="ss-avatar" alt="{{ $student->full_name }}">
                            <span>{{ $student->full_name }}<small>{{ $student->class?->name }} - {{ $student->section?->name }}</small></span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                @empty
                    <div class="col-12"><x-empty-state title="No linked students" /></div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
