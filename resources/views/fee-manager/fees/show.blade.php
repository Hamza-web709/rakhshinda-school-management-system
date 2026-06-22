@extends('layouts.fee-manager')

@section('title', 'Fee Details')

@section('content')
@php($balance = $fee->balance())
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Finance</span>
        <h1 class="page-title mb-1">{{ $fee->title }}</h1>
        <p class="text-muted mb-0">{{ $fee->student?->full_name ?? 'Student' }} | {{ $fee->branch?->name ?? 'Branch' }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('fee-manager.payments.create', ['school_branch_id' => $fee->school_branch_id, 'fee_id' => $fee->id]) }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-cash-coin me-1"></i>Add Payment</a>
        <a href="{{ route('fee-manager.fees.edit', $fee) }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-pencil me-1"></i>Edit</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-4">
        <div class="rgs-panel h-100">
            <div class="rgs-panel-head"><div><h2>Fee Info</h2><p>Billing and branch details.</p></div><x-status-badge :value="$fee->status" /></div>
            <div class="rgs-info-list">
                <div><span>Student</span><strong>{{ $fee->student?->full_name ?? 'N/A' }}</strong></div>
                <div><span>Admission</span><strong>{{ $fee->student?->admission_number ?? 'N/A' }}</strong></div>
                <div><span>Branch</span><strong>{{ $fee->branch?->name ?? 'N/A' }}</strong></div>
                <div><span>Month</span><strong>{{ $fee->month ?? 'N/A' }}</strong></div>
                <div><span>Total</span><strong>{{ number_format($fee->amount, 2) }}</strong></div>
                <div><span>Paid</span><strong>{{ number_format($fee->paidAmount(), 2) }}</strong></div>
                <div><span>Balance</span><strong>{{ number_format($balance, 2) }}</strong></div>
            </div>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="ss-table-card rgs-table-card h-100">
            <div class="rgs-panel-head"><div><h2>Payment History</h2><p>{{ $fee->payments->count() }} recorded payment(s).</p></div></div>
            <div class="table-responsive">
                <table class="table ss-table rgs-table align-middle">
                    <thead><tr><th>Receipt</th><th>Date</th><th>Amount</th><th>Method</th><th>Received By</th></tr></thead>
                    <tbody>
                        @forelse($fee->payments as $payment)
                            <tr>
                                <td>{{ $payment->receipt_number }}</td>
                                <td>{{ $payment->payment_date?->format('M d, Y') }}</td>
                                <td>{{ number_format($payment->amount_paid, 2) }}</td>
                                <td>{{ str_replace('_', ' ', ucfirst($payment->payment_method)) }}</td>
                                <td>{{ $payment->receiver?->name ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state title="No payments yet" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
