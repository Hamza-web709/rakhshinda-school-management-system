@extends('layouts.fee-manager')

@section('title', 'Fee Reports')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Reports</span>
        <h1 class="page-title mb-1">Fee Reports</h1>
        <p class="text-muted mb-0">Branch-wise fee, paid, and unpaid summaries.</p>
    </div>
</div>

<div class="row g-4">
    @foreach([
        ['title' => 'Fee Summary', 'icon' => 'bi bi-file-earmark-bar-graph', 'route' => route('fee-manager.reports.fee-summary')],
        ['title' => 'Paid Fees', 'icon' => 'bi bi-check-circle', 'route' => route('fee-manager.reports.paid-fees')],
        ['title' => 'Unpaid Fees', 'icon' => 'bi bi-hourglass-split', 'route' => route('fee-manager.reports.unpaid-fees')],
    ] as $report)
        <div class="col-md-6 col-xl-4">
            <div class="ss-report-card rgs-form-card h-100">
                <div class="ss-card-icon"><i class="{{ $report['icon'] }}"></i></div>
                <h2>{{ $report['title'] }}</h2>
                <form action="{{ $report['route'] }}" class="row g-2 mt-3">
                    <div class="col-12">
                        <select name="school_branch_id" class="form-select form-select-sm">
                            <option value="">All assigned branches</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <input type="month" name="month" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-sm rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-search me-1"></i>Open Report</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
