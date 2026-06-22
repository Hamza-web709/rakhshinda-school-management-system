@extends('layouts.app')

@section('title', 'Fees')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Finance</span>
        <h1 class="page-title mb-1">Fee Management</h1>
        <p class="text-muted mb-0">Create fees, generate monthly dues, record payments, and download receipts.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.fees.generate.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-calendar-plus me-1"></i>Generate Monthly</a>
        <a href="{{ route('admin.fees.create') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-plus-lg me-1"></i>Create Fee</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-cash-stack" label="Listed Amount" value="{{ number_format($fees->sum('amount')) }}" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-check-circle" label="Collected" value="{{ number_format($fees->sum(fn($fee) => $fee->paidAmount())) }}" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-hourglass-split" label="Balance" value="{{ number_format($fees->sum(fn($fee) => $fee->balance())) }}" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-receipt" label="Records Shown" :value="$fees->count()" /></div>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3" data-class-section-filter>
        <div class="col-md-3">
            <label class="form-label" for="q">Student</label>
            <input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Name or admission #">
        </div>
        <div class="col-md-2">
            <label class="form-label" for="school_branch_id">Branch</label>
            <select id="school_branch_id" name="school_branch_id" class="form-select">
                <option value="">All branches</option>
                @foreach($branches as $id => $name)
                    <option value="{{ $id }}" @selected(request('school_branch_id') == $id)>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="class_id">Class</label>
            <select id="class_id" name="class_id" class="form-select" data-class-select>
                <option value="">All classes</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="section_id">Section</label>
            <select id="section_id" name="section_id" class="form-select" data-section-select>
                <option value="">All sections</option>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" data-section-class-id="{{ $section->class_id }}" data-section-name="{{ $section->name }}" @selected(request('section_id') == $section->id)>Section {{ $section->name }}</option>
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
        <div class="col-md-1 d-flex align-items-end">
            <button class="btn rgs-btn rgs-btn-primary w-100" type="submit" title="Filter"><i class="bi bi-funnel"></i></button>
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse($fees as $fee)
        @php($percent = $fee->amount ? min(100, ($fee->paidAmount() / $fee->amount) * 100) : 0)
        <div class="col-lg-4">
            <div class="ss-fee-card rgs-table-card h-100">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <h2>{{ $fee->title }}</h2>
                        <p>{{ $fee->student?->full_name ?? 'Student' }} | {{ $fee->branch?->name ?? 'No branch' }} | {{ $fee->month ?? 'No month' }}</p>
                    </div>
                    <x-status-badge :value="$fee->status" />
                </div>
                <strong class="ss-fee-amount">{{ number_format($fee->amount, 2) }}</strong>
                <div class="ss-fee-progress"><span style="width: {{ $percent }}%"></span></div>
                <p class="text-muted small mb-3">Paid: {{ number_format($fee->paidAmount(), 2) }} | Balance: {{ number_format($fee->balance(), 2) }}</p>
                <div class="rgs-actions">
                    <a href="{{ route('admin.fees.show', $fee) }}" class="btn btn-sm rgs-btn rgs-btn-soft"><i class="bi bi-eye me-1"></i>View</a>
                    <a href="{{ route('admin.fees.receipt', $fee) }}" class="btn btn-sm rgs-btn rgs-btn-primary"><i class="bi bi-receipt me-1"></i>Receipt</a>
                    <a href="{{ route('admin.fees.edit', $fee) }}" class="btn btn-sm ss-icon-btn" title="Edit"><i class="bi bi-pencil"></i></a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><x-empty-state title="No fee records found" message="Create a fee or generate monthly dues." /></div>
    @endforelse
</div>

<div class="rgs-pagination mt-3">{{ $fees->links('pagination::bootstrap-5') }}</div>
@endsection
