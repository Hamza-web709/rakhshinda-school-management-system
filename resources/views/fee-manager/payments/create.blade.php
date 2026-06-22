@extends('layouts.fee-manager')

@section('title', 'Add Payment')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Collections</span>
        <h1 class="page-title mb-1">Add Payment</h1>
        <p class="text-muted mb-0">Record a payment against an unpaid or partial fee.</p>
    </div>
    <a href="{{ route('fee-manager.payments.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3">
        <div class="col-md-8">
            <label class="form-label" for="school_branch_id">Filter Fees By Branch</label>
            <select id="school_branch_id" name="school_branch_id" class="form-select">
                <option value="">All assigned branches</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(request('school_branch_id') == $branch->id)>{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button class="btn rgs-btn rgs-btn-soft w-100" type="submit"><i class="bi bi-arrow-repeat me-1"></i>Load Fees</button>
        </div>
    </form>
</div>

<div class="ss-form-card rgs-form-card">
    <form method="POST" action="{{ route('fee-manager.payments.store') }}" class="row g-3">
        @csrf

        <div class="col-12">
            <label class="form-label required" for="fee_id">Fee</label>
            <select id="fee_id" name="fee_id" class="form-select @error('fee_id') is-invalid @enderror" required>
                <option value="">Select fee</option>
                @foreach($fees as $fee)
                    <option value="{{ $fee->id }}" @selected((string) old('fee_id', request('fee_id')) === (string) $fee->id)>
                        {{ $fee->student?->full_name ?? 'Student' }} - {{ $fee->title }} - {{ $fee->branch?->name ?? 'Branch' }} - Balance {{ number_format($fee->balance(), 2) }}
                    </option>
                @endforeach
            </select>
            @error('fee_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="amount_paid">Amount Paid</label>
            <input id="amount_paid" type="number" min="1" step="0.01" name="amount_paid" value="{{ old('amount_paid') }}" class="form-control @error('amount_paid') is-invalid @enderror" required>
            @error('amount_paid')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="payment_date">Payment Date</label>
            <input id="payment_date" type="date" name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}" class="form-control @error('payment_date') is-invalid @enderror" required>
            @error('payment_date')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="payment_method">Payment Method</label>
            <select id="payment_method" name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                @foreach(['cash' => 'Cash', 'bank_transfer' => 'Bank Transfer', 'card' => 'Card', 'cheque' => 'Cheque', 'online' => 'Online'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('payment_method', 'cash') === $value)>{{ $label }}</option>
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
            <div class="ss-form-actions">
                <a href="{{ route('fee-manager.payments.index') }}" class="btn rgs-btn rgs-btn-soft">Cancel</a>
                <button class="btn rgs-btn rgs-btn-primary" type="submit"><i class="bi bi-check2 me-1"></i>Record Payment</button>
            </div>
        </div>
    </form>
</div>
@endsection
