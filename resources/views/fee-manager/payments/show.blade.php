@extends('layouts.fee-manager')

@section('title', 'Payment Details')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Collections</span>
        <h1 class="page-title mb-1">{{ $payment->receipt_number }}</h1>
        <p class="text-muted mb-0">{{ $payment->student?->full_name ?? 'Student' }} | {{ $payment->branch?->name ?? 'Branch' }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('fee-manager.payments.receipt', $payment) }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-receipt me-1"></i>Receipt</a>
        <a href="{{ route('fee-manager.payments.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="rgs-panel h-100">
            <div class="rgs-panel-head"><div><h2>Payment Info</h2><p>Receipt and collection details.</p></div></div>
            <div class="rgs-info-list">
                <div><span>Receipt</span><strong>{{ $payment->receipt_number }}</strong></div>
                <div><span>Date</span><strong>{{ $payment->payment_date?->format('M d, Y') }}</strong></div>
                <div><span>Method</span><strong>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</strong></div>
                <div><span>Amount</span><strong>{{ number_format($payment->amount_paid, 2) }}</strong></div>
                <div><span>Received By</span><strong>{{ $payment->receiver?->name ?? 'N/A' }}</strong></div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="rgs-panel h-100">
            <div class="rgs-panel-head"><div><h2>Fee Info</h2><p>Linked fee and student details.</p></div><x-status-badge :value="$payment->fee?->status" /></div>
            <div class="rgs-info-list">
                <div><span>Student</span><strong>{{ $payment->student?->full_name ?? 'N/A' }}</strong></div>
                <div><span>Branch</span><strong>{{ $payment->branch?->name ?? 'N/A' }}</strong></div>
                <div><span>Fee</span><strong>{{ $payment->fee?->title ?? 'N/A' }}</strong></div>
                <div><span>Month</span><strong>{{ $payment->fee?->month ?? 'N/A' }}</strong></div>
                <div><span>Total Fee</span><strong>{{ number_format($payment->fee?->amount ?? 0, 2) }}</strong></div>
                <div><span>Balance</span><strong>{{ number_format($payment->fee?->balance() ?? 0, 2) }}</strong></div>
            </div>
        </div>
    </div>

    @if($payment->notes)
        <div class="col-12">
            <div class="rgs-panel">
                <div class="rgs-panel-head"><div><h2>Notes</h2><p>Internal collection note.</p></div></div>
                <p class="mb-0">{{ $payment->notes }}</p>
            </div>
        </div>
    @endif
</div>
@endsection
