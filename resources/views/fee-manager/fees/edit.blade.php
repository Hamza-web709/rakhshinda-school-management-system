@extends('layouts.fee-manager')

@section('title', 'Edit Fee')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Finance</span>
        <h1 class="page-title mb-1">Edit Fee</h1>
        <p class="text-muted mb-0">{{ $fee->student?->full_name ?? 'Student' }} | {{ $fee->branch?->name ?? 'Branch' }}</p>
    </div>
    <a href="{{ route('fee-manager.fees.show', $fee) }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

@include('fee-manager.fees.form', [
    'action' => route('fee-manager.fees.update', $fee),
    'method' => 'PUT',
])
@endsection
