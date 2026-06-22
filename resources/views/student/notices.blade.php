@extends('layouts.app')

@section('title', 'Notices')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Communication</span>
        <h1 class="page-title mb-1">Notices</h1>
        <p class="text-muted mb-0">Published notices for all students, your class, or your portal audience.</p>
    </div>
    <a href="{{ route('student.dashboard') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
</div>

<div class="row g-3">
    @forelse($notices as $notice)
        <div class="col-lg-6">
            <div class="ss-notice-card rgs-table-card h-100">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <span class="ss-kicker">{{ ucfirst($notice->audience ?? 'all') }}</span>
                        <h2>{{ $notice->title }}</h2>
                    </div>
                    <x-status-badge :value="$notice->priority ?? 'normal'" />
                </div>
                <p class="text-muted small mb-2">
                    {{ $notice->notice_date?->format('M d, Y') ?? 'No date' }}
                    @if($notice->class) | {{ $notice->class->name }} @endif
                </p>
                <p class="mb-0">{{ $notice->body }}</p>
            </div>
        </div>
    @empty
        <div class="col-12"><x-empty-state title="No notices" message="Relevant school notices will appear here." /></div>
    @endforelse
</div>

<div class="rgs-pagination mt-3">{{ $notices->links('pagination::bootstrap-5') }}</div>
@endsection
