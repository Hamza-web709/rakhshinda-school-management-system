@extends('layouts.app')

@section('title', 'Fee Details')

@section('content')
@php
    $balance = $fee->balance();
@endphp

<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Finance</span>
        <h1 class="page-title mb-1">{{ $fee->title }}</h1>
        <p class="text-muted mb-0">{{ $fee->student?->full_name ?? 'Student' }} | {{ $fee->branch?->name ?? 'No branch' }} | Due {{ $fee->due_date?->format('M d, Y') ?? 'N/A' }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.fees.receipt', $fee) }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-file-earmark-pdf me-1"></i>Download Receipt</a>
        <a href="{{ route('admin.fees.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-4">
        <div class="rgs-panel mb-4">
            <div class="rgs-panel-head">
                <div>
                    <h2>Student Info</h2>
                    <p>Fee account owner.</p>
                </div>
            </div>
            <div class="rgs-info-list">
                <div><span>Name</span><strong>{{ $fee->student?->full_name ?? 'N/A' }}</strong></div>
                <div><span>Admission</span><strong>{{ $fee->student?->admission_number ?? 'N/A' }}</strong></div>
                <div><span>Branch</span><strong>{{ $fee->branch?->name ?? $fee->student?->branch?->name ?? 'N/A' }}</strong></div>
                <div><span>Class</span><strong>{{ $fee->student?->class?->name ?? 'N/A' }}</strong></div>
                <div><span>Status</span><strong>{{ ucfirst($fee->student?->status ?? 'N/A') }}</strong></div>
            </div>
        </div>

        <div class="rgs-panel">
            <div class="rgs-panel-head">
                <div>
                    <h2>Fee Info</h2>
                    <p>Billing and payment status.</p>
                </div>
            </div>
            <div class="rgs-info-list">
                <div><span>Category</span><strong>{{ ucfirst($fee->category) }}</strong></div>
                <div><span>Month</span><strong>{{ $fee->month ?? 'N/A' }}</strong></div>
                <div><span>Total</span><strong>{{ number_format($fee->amount, 2) }}</strong></div>
                <div><span>Paid</span><strong>{{ number_format($fee->paidAmount(), 2) }}</strong></div>
                <div><span>Balance</span><strong>{{ number_format($balance, 2) }}</strong></div>
                <div><span>Status</span><strong><x-status-badge :value="$fee->status" /></strong></div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="ss-form-card rgs-form-card h-100">
            <div class="rgs-panel-head">
                <div>
                    <h2>Record Payment</h2>
                    <p>Remaining balance: {{ number_format($balance, 2) }}</p>
                </div>
            </div>
            @if($balance > 0)
                <form method="POST" action="{{ route('admin.fees.pay', $fee) }}" class="row g-3">
                    @csrf
                    <div class="col-12">
                        <label class="form-label required" for="amount_paid">Amount</label>
                        <input id="amount_paid" type="number" min="1" max="{{ $balance }}" step="0.01" name="amount_paid" value="{{ old('amount_paid', $balance) }}" class="form-control @error('amount_paid') is-invalid @enderror" required>
                        @error('amount_paid')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label required" for="payment_date">Payment Date</label>
                        <input id="payment_date" type="date" name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}" class="form-control @error('payment_date') is-invalid @enderror" required>
                        @error('payment_date')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label required" for="payment_method">Method</label>
                        <select id="payment_method" name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                            @foreach(['cash','bank_transfer','card','cheque','online'] as $method)
                                <option value="{{ $method }}" @selected(old('payment_method', 'cash') === $method)>{{ str_replace('_', ' ', ucfirst($method)) }}</option>
                            @endforeach
                        </select>
                        @error('payment_method')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="notes">Notes</label>
                        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                        @error('notes')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <button class="btn rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-check2 me-1"></i>Save Payment</button>
                    </div>
                </form>
            @else
                <x-empty-state title="Fully paid" message="No remaining balance is available for this fee." />
            @endif
        </div>
    </div>

    <div class="col-xl-4">
        <div class="ss-table-card rgs-table-card h-100">
            <div class="rgs-panel-head">
                <div>
                    <h2>Payment History</h2>
                    <p>{{ $fee->payments->count() }} recorded payment(s).</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table ss-table rgs-table align-middle">
                    <thead>
                        <tr><th>Receipt</th><th>Date</th><th>Amount</th><th>Method</th></tr>
                    </thead>
                    <tbody>
                        @forelse($fee->payments as $payment)
                            <tr>
                                <td data-label="Receipt">{{ $payment->receipt_number }}</td>
                                <td data-label="Date">{{ $payment->payment_date?->format('M d, Y') }}</td>
                                <td data-label="Amount">{{ number_format($payment->amount_paid, 2) }}</td>
                                <td data-label="Method">{{ str_replace('_', ' ', ucfirst($payment->payment_method)) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-empty-state title="No payments yet" message="Record a payment when collection is received." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
