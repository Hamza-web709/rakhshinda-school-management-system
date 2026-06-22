@extends('layouts.app')

@section('title', 'Edit Branch')

@section('content')
@include('admin.branches.form', [
    'title' => 'Edit Branch / Campus',
    'subtitle' => 'Update campus details and active status.',
    'action' => route('admin.branches.update', $branch),
    'method' => 'PUT',
])
@endsection
