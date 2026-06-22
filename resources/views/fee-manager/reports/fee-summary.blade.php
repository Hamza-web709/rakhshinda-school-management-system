@extends('layouts.fee-manager')

@section('title', 'Fee Summary')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Reports</span>
        <h1 class="page-title mb-1">Fee Summary</h1>
        <p class="text-muted mb-0">Totals for assigned branch fee records.</p>
    </div>
    <a href="{{ route('fee-manager.reports.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

@include('fee-manager.reports.partials.filters')

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-cash-stack" label="Total Billed" value="{{ number_format($summary['total'], 2) }}" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-check-circle" label="Paid" value="{{ number_format($summary['paid'], 2) }}" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-hourglass-split" label="Pending" value="{{ number_format($summary['pending'], 2) }}" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-receipt" label="Records" :value="$summary['records']" /></div>
</div>

@include('fee-manager.reports.partials.fee-table', ['fees' => $fees, 'emptyTitle' => 'No fee records found'])
@endsection
