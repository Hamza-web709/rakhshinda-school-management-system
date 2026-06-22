@extends('layouts.app')

@section('title', 'Edit Fee Manager')

@section('content')
@include('admin.fee-managers.form', [
    'title' => 'Edit Fee Manager',
    'subtitle' => 'Update finance user details and assigned campuses.',
    'action' => route('admin.fee-managers.update', $feeManager),
    'method' => 'PUT',
])
@endsection
