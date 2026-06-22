@extends('layouts.fee-manager')

@section('title', 'Paid Fees')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Reports</span>
        <h1 class="page-title mb-1">Paid Fees</h1>
        <p class="text-muted mb-0">Paid fee records from assigned branches.</p>
    </div>
    <a href="{{ route('fee-manager.reports.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

@include('fee-manager.reports.partials.filters')

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-4"><x-stat-card icon="bi bi-check-circle" label="Paid Records" :value="$fees->count()" /></div>
    <div class="col-md-6 col-xl-4"><x-stat-card icon="bi bi-cash-coin" label="Collected" value="{{ number_format($fees->sum(fn($fee) => $fee->paidAmount()), 2) }}" /></div>
    <div class="col-md-6 col-xl-4"><x-stat-card icon="bi bi-cash-stack" label="Billed" value="{{ number_format($fees->sum('amount'), 2) }}" /></div>
</div>

@include('fee-manager.reports.partials.fee-table', ['fees' => $fees, 'emptyTitle' => 'No paid fees found'])
@endsection
