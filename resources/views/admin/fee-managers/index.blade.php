@extends('layouts.app')

@section('title', 'Fee Managers')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Finance Access</span>
        <h1 class="page-title mb-1">Fee Managers</h1>
        <p class="text-muted mb-0">Create finance users and assign one or more campuses.</p>
    </div>
    <a href="{{ route('admin.fee-managers.create') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Fee Manager</a>
</div>

<div class="ss-table-card rgs-table-card">
    <form class="ss-filter-bar rgs-filter-bar">
        <div class="ss-filter-wide">
            <label class="visually-hidden" for="q">Search fee managers</label>
            <div class="ss-input-icon">
                <i class="bi bi-search"></i>
                <input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by name, email, username, or phone">
            </div>
        </div>
        <div>
            <label class="visually-hidden" for="status">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
        </div>
        <button class="btn rgs-btn rgs-btn-primary"><i class="bi bi-funnel me-1"></i>Filter</button>
        <a href="{{ route('admin.fee-managers.index') }}" class="btn rgs-btn rgs-btn-soft">Reset</a>
    </form>

    <div class="table-responsive">
        <table class="table ss-table rgs-table align-middle">
            <thead>
                <tr>
                    <th>Manager</th>
                    <th>Username</th>
                    <th>Phone</th>
                    <th>Assigned Branches</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($feeManagers as $manager)
                    <tr>
                        <td data-label="Manager">
                            <strong>{{ $manager->name }}</strong>
                            <small class="d-block text-muted">{{ $manager->email }}</small>
                        </td>
                        <td data-label="Username">{{ $manager->username ?? 'N/A' }}</td>
                        <td data-label="Phone">{{ $manager->phone ?? 'N/A' }}</td>
                        <td data-label="Assigned Branches">
                            @forelse($manager->assignedBranches as $branch)
                                <span class="ss-badge ss-badge-blue d-inline-block mb-1">{{ $branch->name }}</span>
                            @empty
                                <span class="text-muted">No branches assigned</span>
                            @endforelse
                        </td>
                        <td data-label="Status"><x-status-badge :value="$manager->status" /></td>
                        <td class="text-end" data-label="Actions">
                            <div class="ss-action-group rgs-actions">
                                <a class="btn ss-icon-btn" href="{{ route('admin.fee-managers.edit', $manager) }}" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.fee-managers.reset-password', $manager) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn ss-icon-btn" title="Reset Password"><i class="bi bi-key"></i></button>
                                </form>
                                <form method="POST" action="{{ route('admin.fee-managers.destroy', $manager) }}" data-confirm-delete="true">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn ss-icon-btn text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty-state title="No fee managers found" message="Create a finance user and assign campuses." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="rgs-pagination">{{ $feeManagers->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
