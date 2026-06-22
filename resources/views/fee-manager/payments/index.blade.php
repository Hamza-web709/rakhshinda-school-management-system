@extends('layouts.fee-manager')

@section('title', 'Payments')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Collections</span>
        <h1 class="page-title mb-1">Payments</h1>
        <p class="text-muted mb-0">Collection records from assigned branches.</p>
    </div>
    <a href="{{ route('fee-manager.payments.create') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-cash-coin me-1"></i>Add Payment</a>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3">
        <div class="col-md-4">
            <label class="form-label" for="school_branch_id">Branch</label>
            <select id="school_branch_id" name="school_branch_id" class="form-select">
                <option value="">All assigned branches</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(request('school_branch_id') == $branch->id)>{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="from_date">From</label>
            <input id="from_date" type="date" name="from_date" value="{{ request('from_date') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="to_date">To</label>
            <input id="to_date" type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
    </form>
</div>

<div class="ss-table-card rgs-table-card">
    <div class="table-responsive">
        <table class="table ss-table rgs-table align-middle">
            <thead>
                <tr>
                    <th>Receipt</th>
                    <th>Student</th>
                    <th>Branch</th>
                    <th>Fee</th>
                    <th>Date</th>
                    <th>Method</th>
                    <th>Amount</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->receipt_number }}</td>
                        <td>{{ $payment->student?->full_name ?? 'N/A' }}</td>
                        <td>{{ $payment->branch?->name ?? 'N/A' }}</td>
                        <td>{{ $payment->fee?->title ?? 'N/A' }}</td>
                        <td>{{ $payment->payment_date?->format('M d, Y') }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</td>
                        <td>{{ number_format($payment->amount_paid, 2) }}</td>
                        <td class="text-end">
                            <div class="ss-action-group rgs-actions">
                                <a href="{{ route('fee-manager.payments.show', $payment) }}" class="btn ss-icon-btn" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('fee-manager.payments.receipt', $payment) }}" class="btn ss-icon-btn" title="Receipt"><i class="bi bi-receipt"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><x-empty-state title="No payments found" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="rgs-pagination">{{ $payments->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
