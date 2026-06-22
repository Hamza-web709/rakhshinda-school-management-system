@extends('layouts.app')
@section('title', $exam->name)
@section('content')
<h1 class="page-title">{{ $exam->name }}</h1>
<div class="card premium-card"><div class="card-body"><p>Type: {{ str_replace('_', ' ', $exam->type) }}</p><p>Date: {{ $exam->exam_date?->format('M d, Y') }}</p><p>Status: <x-status-badge :value="$exam->status" /></p><a href="{{ route('admin.exams.edit', $exam) }}" class="btn btn-primary">Edit</a></div></div>
@endsection