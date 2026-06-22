@extends('reports.base')
@section('body')
<div class="title">Student Profile Report</div>
<table>
    <tr><th>Admission Number</th><td>{{ $student->admission_number }}</td></tr>
    <tr><th>Name</th><td>{{ $student->full_name }}</td></tr>
    <tr><th>Class</th><td>{{ $student->class?->name }} - {{ $student->section?->name }}</td></tr>
    <tr><th>Father</th><td>{{ $student->father_name }}</td></tr>
    <tr><th>Mother</th><td>{{ $student->mother_name }}</td></tr>
    <tr><th>Phone</th><td>{{ $student->phone }}</td></tr>
    <tr><th>Address</th><td>{{ $student->address }}</td></tr>
</table>
@endsection
