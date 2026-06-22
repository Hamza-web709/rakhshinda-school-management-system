@extends('layouts.app')
@section('title', $notice->title)
@section('content')
<div class="card premium-card"><div class="card-body p-4"><div class="d-flex justify-content-between"><h1 class="page-title">{{ $notice->title }}</h1><x-status-badge :value="$notice->priority" /></div><p class="text-muted">{{ $notice->notice_date?->format('M d, Y') }} | Audience: {{ ucfirst($notice->audience) }}</p><p class="lead">{{ $notice->body }}</p>@if(auth()->user()->hasRole('admin'))<a href="{{ route('admin.notices.edit', $notice) }}" class="btn btn-primary">Edit Notice</a>@endif</div></div>
@endsection
