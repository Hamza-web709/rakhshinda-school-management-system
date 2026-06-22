@extends('reports.base')
@section('body')
<div class="title">Class-wise Student List</div>
<table>
    <thead><tr><th>Admission</th><th>Name</th><th>Branch</th><th>Class</th><th>Section</th><th>Roll</th><th>Status</th></tr></thead>
    <tbody>
        @forelse($students as $student)
            <tr><td>{{ $student->admission_number }}</td><td>{{ $student->full_name }}</td><td>{{ $student->branch?->name }}</td><td>{{ $student->class?->name }}</td><td>{{ $student->section?->name }}</td><td>{{ $student->roll_number }}</td><td>{{ $student->status }}</td></tr>
        @empty
            <tr><td colspan="7">No students found.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="signature"><div class="box">Prepared By</div><div class="box">Principal</div></div>
@endsection
