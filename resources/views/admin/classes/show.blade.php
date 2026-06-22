@extends('layouts.app')
@section('title', $class->name)
@section('content')
<h1 class="page-title">{{ $class->name }}</h1>
<div class="card premium-card"><div class="card-body"><p>Code: {{ $class->code }}</p><p>Status: <x-status-badge :value="$class->status" /></p><a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-primary">Edit</a></div></div>
@endsection