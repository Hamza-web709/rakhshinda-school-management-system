@extends('layouts.app')

@section('title', 'Add Fee Manager')

@section('content')
@include('admin.fee-managers.form', [
    'title' => 'Add Fee Manager',
    'subtitle' => 'Create a finance login and assign branch-wise access.',
    'action' => route('admin.fee-managers.store'),
    'method' => 'POST',
])
@endsection
