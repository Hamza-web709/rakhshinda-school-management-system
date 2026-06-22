@extends('layouts.app')

@section('title', 'Add Branch')

@section('content')
@include('admin.branches.form', [
    'title' => 'Add Branch / Campus',
    'subtitle' => 'Create a campus for branch-wise student, staff, and fee management.',
    'action' => route('admin.branches.store'),
    'method' => 'POST',
])
@endsection
