@extends('layouts.app')
@section('title', $subject->name)
@section('content')
<h1 class="page-title">{{ $subject->name }}</h1>
<div class="card premium-card"><div class="card-body"><p>Code: {{ $subject->code }}</p><p>Type: {{ ucfirst($subject->type) }}</p><p>Status: <x-status-badge :value="$subject->status" /></p><a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-primary">Edit</a></div></div>
@endsection