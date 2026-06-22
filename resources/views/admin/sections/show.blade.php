@extends('layouts.app')
@section('title', 'Section '.$section->name)
@section('content')
<h1 class="page-title">Section {{ $section->name }}</h1>
<div class="card premium-card"><div class="card-body"><p>Class: {{ $section->class?->name }}</p><p>Capacity: {{ $section->capacity }}</p><p>Status: <x-status-badge :value="$section->status" /></p><a href="{{ route('admin.sections.edit', $section) }}" class="btn btn-primary">Edit</a></div></div>
@endsection