@extends('layouts.app')

@section('title', 'Child Fees')

@push('styles')
<link href="{{ asset('assets/css/parent-panel.css') }}" rel="stylesheet">
@endpush

@section('content')
@php
    $summary = $feeSummary ?? ['total' => 0, 'paid' => 0, 'pending' => 0, 'overdue' => 0];
@endphp

<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Fee Ledger</span>
        <h1 class="page-title mb-1">{{ $student->full_name ?? 'Child' }} Fees</h1>
        <p class="text-muted mb-0">Read-only fee records and receipts for this linked child.</p>
    </div>
    <a href="{{ route('parent.dashboard', ['student_id' => $student->id]) }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><x-stat-card icon="bi bi-receipt" label="Total Fees" value="{{ number_format($summary['total'] ?? 0, 0) }}" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-check-circle" label="Paid" value="{{ number_format($summary['paid'] ?? 0, 0) }}" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-hourglass-split" label="Pending" value="{{ number_format($summary['pending'] ?? 0, 0) }}" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-exclamation-circle" label="Overdue" value="{{ number_format($summary['overdue'] ?? 0, 0) }}" /></div>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3">
        <div class="col-md-5">
            <label class="form-label" for="month">Month</label>
            <input id="month" type="month" name="month" value="{{ request('month') }}" class="form-control">
        </div>
        <div class="col-md-5">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach(['paid','partial','unpaid','overdue'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end gap-2">
            <button class="btn rgs-btn rgs-btn-primary flex-fill" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
    </form>
</div>

<div class="ss-table-card rgs-table-card">
    <div class="table-responsive">
        <table class="table ss-table rgs-table align-middle">
            <thead><tr><th>Fee</th><th>Category</th><th>Month</th><th>Amount</th><th>Paid</th><th>Balance</th><th>Due Date</th><th>Status</th><th class="text-end">Receipt</th></tr></thead>
            <tbody>
                @forelse($fees as $fee)
                    @php
                        $paid = $fee->paidAmount();
                        $balance = $fee->balance();
                    @endphp
                    <tr>
                        <td data-label="Fee"><strong>{{ $fee->title ?? 'Fee' }}</strong><small class="d-block text-muted">{{ $fee->notes ? \Illuminate\Support\Str::limit($fee->notes, 42) : '' }}</small></td>
                        <td data-label="Category">{{ ucfirst($fee->category ?? 'general') }}</td>
                        <td data-label="Month">{{ $fee->month ?? 'N/A' }}</td>
                        <td data-label="Amount">{{ number_format($fee->amount, 2) }}</td>
                        <td data-label="Paid">{{ number_format($paid, 2) }}</td>
                        <td data-label="Balance">{{ number_format($balance, 2) }}</td>
                        <td data-label="Due Date">{{ $fee->due_date?->format('M d, Y') ?? 'N/A' }}</td>
                        <td data-label="Status"><x-status-badge :value="$fee->status ?? 'unpaid'" /></td>
                        <td data-label="Receipt" class="text-end">
                            @if($paid > 0)
                                <a href="{{ route('parent.fees.receipt', $fee) }}" class="btn btn-sm rgs-btn rgs-btn-soft"><i class="bi bi-download me-1"></i>Receipt</a>
                            @else
                                <span class="text-muted small">Not paid</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9"><x-empty-state title="No fee records" message="Assigned fee records will appear here." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="rgs-pagination">{{ $fees->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
