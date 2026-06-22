@extends('layouts.fee-manager')

@section('title', 'Add Fee')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Finance</span>
        <h1 class="page-title mb-1">Add Fee</h1>
        <p class="text-muted mb-0">Assign a fee to a student in an assigned branch.</p>
    </div>
    <a href="{{ route('fee-manager.fees.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

@include('fee-manager.fees.form', [
    'action' => route('fee-manager.fees.store'),
    'method' => 'POST',
])
@endsection
