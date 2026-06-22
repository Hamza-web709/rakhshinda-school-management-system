@extends('reports.base')
@section('body')
<div class="title">Teacher List</div>
<table>
    <thead><tr><th>Name</th><th>Branch</th><th>Email</th><th>Phone</th><th>Specialization</th><th>Status</th></tr></thead>
    <tbody>
        @forelse($teachers as $teacher)
            <tr><td>{{ $teacher->full_name }}</td><td>{{ $teacher->branch?->name }}</td><td>{{ $teacher->email }}</td><td>{{ $teacher->phone }}</td><td>{{ $teacher->specialization }}</td><td>{{ $teacher->status }}</td></tr>
        @empty
            <tr><td colspan="6">No teachers found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
