@extends('layouts.fee-manager')

@section('title', 'Fees')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Finance</span>
        <h1 class="page-title mb-1">Fees</h1>
        <p class="text-muted mb-0">Fee records from assigned branches.</p>
    </div>
    <a href="{{ route('fee-manager.fees.create') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Fee</a>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3">
        <div class="col-md-3">
            <label class="form-label" for="q">Student</label>
            <input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Name or admission #">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="school_branch_id">Branch</label>
            <select id="school_branch_id" name="school_branch_id" class="form-select">
                <option value="">All assigned branches</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(request('school_branch_id') == $branch->id)>{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="month">Month</label>
            <input id="month" type="month" name="month" value="{{ request('month') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach(['paid','unpaid','partial','overdue'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn rgs-btn rgs-btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
    </form>
</div>

<div class="ss-table-card rgs-table-card">
    <div class="table-responsive">
        <table class="table ss-table rgs-table align-middle">
            <thead><tr><th>Student</th><th>Branch</th><th>Fee</th><th>Month</th><th>Amount</th><th>Paid</th><th>Balance</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @forelse($fees as $fee)
                    <tr>
                        <td>{{ $fee->student?->full_name ?? 'N/A' }}</td>
                        <td>{{ $fee->branch?->name ?? 'N/A' }}</td>
                        <td>{{ $fee->title }}</td>
                        <td>{{ $fee->month ?? 'N/A' }}</td>
                        <td>{{ number_format($fee->amount, 2) }}</td>
                        <td>{{ number_format($fee->paidAmount(), 2) }}</td>
                        <td>{{ number_format($fee->balance(), 2) }}</td>
                        <td><x-status-badge :value="$fee->status" /></td>
                        <td class="text-end">
                            <div class="ss-action-group rgs-actions">
                                <a href="{{ route('fee-manager.fees.show', $fee) }}" class="btn ss-icon-btn" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('fee-manager.fees.edit', $fee) }}" class="btn ss-icon-btn" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('fee-manager.fees.destroy', $fee) }}" data-confirm-delete="true">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn ss-icon-btn text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9"><x-empty-state title="No fee records found" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="rgs-pagination">{{ $fees->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
