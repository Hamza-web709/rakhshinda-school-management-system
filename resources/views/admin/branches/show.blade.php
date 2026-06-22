@extends('layouts.app')

@section('title', $branch->name)

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Campus Management</span>
        <h1 class="page-title mb-1">{{ $branch->name }}</h1>
        <p class="text-muted mb-0">{{ $branch->code }}{{ $branch->campus_number ? ' | Campus '.$branch->campus_number : '' }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.branches.edit', $branch) }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="{{ route('admin.branches.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-mortarboard" label="Students" :value="$branch->students_count" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-person-workspace" label="Teachers" :value="$branch->teachers_count" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-people" label="Parents" :value="$branch->parents_count" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-cash-stack" label="Fee Records" :value="$branch->fees_count" /></div>
</div>

<div class="row g-4">
    <div class="col-xl-6">
        <div class="rgs-panel">
            <div class="rgs-panel-head"><div><h2>Branch Details</h2><p>Campus contact and administrative information.</p></div><x-status-badge :value="$branch->status" /></div>
            <div class="rgs-info-list">
                <div><span>Name</span><strong>{{ $branch->name }}</strong></div>
                <div><span>Code</span><strong>{{ $branch->code }}</strong></div>
                <div><span>Campus Number</span><strong>{{ $branch->campus_number ?? 'N/A' }}</strong></div>
                <div><span>Principal</span><strong>{{ $branch->principal_name ?? 'N/A' }}</strong></div>
                <div><span>Phone</span><strong>{{ $branch->phone ?? 'N/A' }}</strong></div>
                <div><span>Email</span><strong>{{ $branch->email ?? 'N/A' }}</strong></div>
                <div><span>Address</span><strong>{{ $branch->address ?? 'N/A' }}</strong></div>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="ss-table-card rgs-table-card h-100">
            <div class="rgs-panel-head"><div><h2>Assigned Fee Managers</h2><p>{{ $branch->fee_managers_count }} user(s) assigned to this branch.</p></div></div>
            <div class="table-responsive">
                <table class="table ss-table rgs-table align-middle">
                    <thead><tr><th>Name</th><th>Email</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($branch->feeManagers as $manager)
                            <tr>
                                <td>{{ $manager->name }}</td>
                                <td>{{ $manager->email }}</td>
                                <td><x-status-badge :value="$manager->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><x-empty-state title="No fee managers assigned" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
