@extends('layouts.app')

@section('title', 'Branches / Campuses')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Campus Management</span>
        <h1 class="page-title mb-1">Branches / Campuses</h1>
        <p class="text-muted mb-0">Manage school campuses and branch-wise records.</p>
    </div>
    <a href="{{ route('admin.branches.create') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Branch</a>
</div>

<div class="ss-table-card rgs-table-card">
    <form class="ss-filter-bar rgs-filter-bar">
        <div class="ss-filter-wide">
            <label class="visually-hidden" for="q">Search branches</label>
            <div class="ss-input-icon">
                <i class="bi bi-search"></i>
                <input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by name, code, or campus number">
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
        <a href="{{ route('admin.branches.index') }}" class="btn rgs-btn rgs-btn-soft">Reset</a>
    </form>

    <div class="table-responsive">
        <table class="table ss-table rgs-table align-middle">
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>Code</th>
                    <th>Students</th>
                    <th>Teachers</th>
                    <th>Parents</th>
                    <th>Fee Managers</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($branches as $branch)
                    <tr>
                        <td data-label="Branch">
                            <strong>{{ $branch->name }}</strong>
                            <small class="d-block text-muted">{{ $branch->address ? \Illuminate\Support\Str::limit($branch->address, 58) : 'No address added' }}</small>
                        </td>
                        <td data-label="Code">{{ $branch->code }}</td>
                        <td data-label="Students">{{ $branch->students_count }}</td>
                        <td data-label="Teachers">{{ $branch->teachers_count }}</td>
                        <td data-label="Parents">{{ $branch->parents_count }}</td>
                        <td data-label="Fee Managers">{{ $branch->fee_managers_count }}</td>
                        <td data-label="Status"><x-status-badge :value="$branch->status" /></td>
                        <td class="text-end" data-label="Actions">
                            <div class="ss-action-group rgs-actions">
                                <a class="btn ss-icon-btn" href="{{ route('admin.branches.show', $branch) }}" title="View"><i class="bi bi-eye"></i></a>
                                <a class="btn ss-icon-btn" href="{{ route('admin.branches.edit', $branch) }}" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.branches.destroy', $branch) }}" data-confirm-delete="true">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn ss-icon-btn text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><x-empty-state title="No branches found" message="Add a campus to start assigning records branch-wise." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="rgs-pagination">{{ $branches->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
