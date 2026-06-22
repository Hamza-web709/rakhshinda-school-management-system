@extends('layouts.app')

@section('title', 'Notices')

@section('content')
@php
    $prefix = auth()->user()->hasRole('teacher') ? 'teacher' : 'admin';
@endphp

<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Communication</span>
        <h1 class="page-title mb-1">Notice Board</h1>
        <p class="text-muted mb-0">Published and draft announcements for roles and classes.</p>
    </div>
    @if(auth()->user()->hasRole(['admin','teacher']))
        <a href="{{ route($prefix.'.notices.create') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-plus-lg me-1"></i>Create Notice</a>
    @endif
</div>

@if(auth()->user()->hasRole('admin'))
    <div class="ss-form-card rgs-form-card mb-4">
        <form class="row g-3">
            <div class="col-md-3">
                <label class="form-label" for="audience">Audience</label>
                <select id="audience" name="audience" class="form-select">
                    <option value="">All audiences</option>
                    @foreach(['all','admin','teacher','student','parent'] as $audience)
                        <option value="{{ $audience }}" @selected(request('audience') === $audience)>{{ ucfirst($audience) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="priority">Priority</label>
                <select id="priority" name="priority" class="form-select">
                    <option value="">All priorities</option>
                    @foreach(['normal','important','urgent'] as $priority)
                        <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ ucfirst($priority) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach(['published','draft','archived'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
            </div>
        </form>
    </div>
@endif

<div class="row g-3">
    @forelse($notices as $notice)
        <div class="col-lg-6">
            <div class="ss-notice-card rgs-table-card h-100">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <span class="ss-kicker">{{ ucfirst($notice->audience) }}</span>
                        <h2>{{ $notice->title }}</h2>
                    </div>
                    <div class="d-flex gap-2 flex-wrap justify-content-end">
                        <x-status-badge :value="$notice->priority" />
                        <x-status-badge :value="$notice->status" />
                    </div>
                </div>
                <p class="text-muted small">
                    {{ $notice->notice_date?->format('M d, Y') ?? 'No date' }}
                    @if($notice->class) | {{ $notice->class->name }} @endif
                </p>
                <p>{{ \Illuminate\Support\Str::limit($notice->body, 180) }}</p>
                <div class="rgs-actions">
                    <a href="{{ route($prefix.'.notices.show', $notice) }}" class="btn btn-sm rgs-btn rgs-btn-soft"><i class="bi bi-eye me-1"></i>View</a>
                    @if(auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.notices.edit', $notice) }}" class="btn btn-sm ss-icon-btn" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.notices.destroy', $notice) }}" data-confirm-delete="true">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm ss-icon-btn text-danger" type="submit" title="Delete"><i class="bi bi-trash"></i></button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><x-empty-state title="No notices found" message="Create a notice or adjust filters." /></div>
    @endforelse
</div>
<div class="rgs-pagination mt-3">{{ $notices->links('pagination::bootstrap-5') }}</div>
@endsection
