@extends('layouts.app')

@section('title', 'Parent Notices')

@push('styles')
<link href="{{ asset('assets/css/parent-panel.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Communication</span>
        <h1 class="page-title mb-1">School Notices</h1>
        <p class="text-muted mb-0">Notices for parents, all users, and classes linked to your children.</p>
    </div>
    <a href="{{ route('parent.dashboard') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label" for="audience">Audience</label>
            <select id="audience" name="audience" class="form-select">
                <option value="">Relevant notices</option>
                @foreach(['all' => 'All', 'parent' => 'Parent', 'student' => 'Student/Class'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('audience') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label" for="priority">Priority</label>
            <select id="priority" name="priority" class="form-select">
                <option value="">All priorities</option>
                @foreach(['normal','important','urgent'] as $priority)
                    <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ ucfirst($priority) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn rgs-btn rgs-btn-primary flex-fill" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
            <a href="{{ route('parent.notices') }}" class="btn rgs-btn rgs-btn-soft">Reset</a>
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse($notices as $notice)
        <div class="col-lg-6">
            <article class="rgs-table-card h-100">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                    <div>
                        <span class="ss-kicker">{{ $notice->notice_date?->format('M d, Y') ?? 'No date' }}</span>
                        <h2 class="h5 fw-bold mb-1">{{ $notice->title ?? 'Notice' }}</h2>
                        <p class="text-muted small mb-0">
                            {{ ucfirst($notice->audience ?? 'all') }}
                            @if($notice->class)
                                | {{ $notice->class->name }}
                            @endif
                        </p>
                    </div>
                    <x-status-badge :value="$notice->priority ?? 'normal'" />
                </div>
                <p class="mb-0">{{ $notice->body ?? 'No details provided.' }}</p>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="rgs-table-card">
                <x-empty-state title="No notices" message="Relevant notices from the school will appear here." />
            </div>
        </div>
    @endforelse
</div>

<div class="rgs-pagination mt-3">{{ $notices->links('pagination::bootstrap-5') }}</div>
@endsection
