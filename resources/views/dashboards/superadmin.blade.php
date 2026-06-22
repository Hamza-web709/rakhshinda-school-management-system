@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<h1 class="page-title mb-4">Admin Dashboard</h1>
<div class="row g-3 mb-4">
    <div class="col-md-4 col-xl-2"><x-stat-card icon="bi bi-building" label="Schools" :value="$stats['schools']" /></div>
    <div class="col-md-4 col-xl-2"><x-stat-card icon="bi bi-shield-check" label="Admins" :value="$stats['admins']" /></div>
    <div class="col-md-4 col-xl-2"><x-stat-card icon="bi bi-mortarboard" label="Students" :value="$stats['students']" /></div>
    <div class="col-md-4 col-xl-2"><x-stat-card icon="bi bi-person-workspace" label="Teachers" :value="$stats['teachers']" /></div>
    <div class="col-md-4 col-xl-2"><x-stat-card icon="bi bi-people" label="Parents" :value="$stats['parents']" /></div>
    <div class="col-md-4 col-xl-2"><x-stat-card icon="bi bi-cash-coin" label="Revenue" value="{{ number_format($stats['revenue']) }}" /></div>
</div>
<div class="card premium-card"><div class="card-body">
    <h2 class="h5 fw-bold">Schools</h2>
    <div class="table-responsive"><table class="table ss-table rgs-table align-middle">
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th></tr></thead>
        <tbody>@foreach($schools as $school)<tr><td data-label="Name">{{ $school->name }}</td><td data-label="Email">{{ $school->email }}</td><td data-label="Phone">{{ $school->phone }}</td><td data-label="Status"><x-status-badge :value="$school->status" /></td></tr>@endforeach</tbody>
    </table></div>{{ $schools->links() }}
</div></div>
@endsection
