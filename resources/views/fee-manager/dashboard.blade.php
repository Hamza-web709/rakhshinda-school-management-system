@extends('layouts.fee-manager')

@section('title', 'Fee Manager Dashboard')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Branch Finance</span>
        <h1 class="page-title mb-1">Fee Manager Dashboard</h1>
        <p class="text-muted mb-0">Assigned branches: {{ $branches->pluck('name')->join(', ') ?: 'None' }}</p>
    </div>
    <a href="{{ route('fee-manager.payments.create') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-cash-coin me-1"></i>Add Payment</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-building" label="Assigned Branches" :value="$stats['branches']" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-mortarboard" label="Students" :value="$stats['students']" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-cash-stack" label="Fee Records" :value="$stats['fees']" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-check-circle" label="Collected" value="{{ number_format($stats['collected']) }}" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-hourglass-split" label="Pending" value="{{ number_format($stats['pending']) }}" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-calendar-day" label="Today" value="{{ number_format($stats['todayCollection']) }}" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-calendar-month" label="This Month" value="{{ number_format($stats['monthCollection']) }}" /></div>
</div>

<div class="row g-4">
    <div class="col-xl-6">
        <div class="ss-table-card rgs-table-card h-100">
            <div class="rgs-panel-head"><div><h2>Recent Payments</h2><p>Latest collection entries.</p></div></div>
            <div class="table-responsive">
                <table class="table ss-table rgs-table align-middle">
                    <thead><tr><th>Receipt</th><th>Student</th><th>Branch</th><th>Amount</th></tr></thead>
                    <tbody>
                        @forelse($recentPayments as $payment)
                            <tr>
                                <td>{{ $payment->receipt_number }}</td>
                                <td>{{ $payment->student?->full_name ?? 'N/A' }}</td>
                                <td>{{ $payment->branch?->name ?? 'N/A' }}</td>
                                <td>{{ number_format($payment->amount_paid, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-empty-state title="No payments yet" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="ss-table-card rgs-table-card h-100">
            <div class="rgs-panel-head"><div><h2>Unpaid Fees</h2><p>Open balances from assigned branches.</p></div></div>
            <div class="table-responsive">
                <table class="table ss-table rgs-table align-middle">
                    <thead><tr><th>Student</th><th>Branch</th><th>Fee</th><th>Balance</th></tr></thead>
                    <tbody>
                        @forelse($unpaidFees as $fee)
                            <tr>
                                <td>{{ $fee->student?->full_name ?? 'N/A' }}</td>
                                <td>{{ $fee->branch?->name ?? 'N/A' }}</td>
                                <td><a href="{{ route('fee-manager.fees.show', $fee) }}">{{ $fee->title }}</a></td>
                                <td>{{ number_format($fee->balance(), 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-empty-state title="No unpaid fees" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
