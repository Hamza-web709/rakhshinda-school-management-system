@extends('layouts.app')

@section('title', 'Parent Profile Pending')

@push('styles')
<link href="{{ asset('assets/css/parent-panel.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Parent Portal</span>
        <h1 class="page-title mb-1">Parent Profile Pending</h1>
        <p class="text-muted mb-0">Your login is active, but the guardian profile is not linked to this account yet.</p>
    </div>
    <a href="{{ route('profile.show') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-person-circle me-1"></i>Account Profile</a>
</div>

<div class="rgs-table-card">
    <x-empty-state
        title="No parent profile found"
        message="Please contact the school office so they can connect this login with the correct parent record and child profiles."
    />
</div>
@endsection
