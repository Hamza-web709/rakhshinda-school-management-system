@extends('reports.base')
@section('body')
<div class="title">Result Card - {{ $exam?->name ?? 'Latest Exam' }}</div>
<p><strong>Student:</strong> {{ $student->full_name }} | <strong>Admission:</strong> {{ $student->admission_number }} | <strong>Class:</strong> {{ $student->class?->name }} - {{ $student->section?->name }}</p>
<table>
    <thead><tr><th>Subject</th><th>Total</th><th>Obtained</th><th>Grade</th><th>Result</th><th>Remarks</th></tr></thead>
    <tbody>
        @forelse($marks as $mark)
            <tr><td>{{ $mark->subject?->name }}</td><td>{{ $mark->total_marks }}</td><td>{{ $mark->obtained_marks }}</td><td>{{ $mark->grade }}</td><td>{{ $mark->result }}</td><td>{{ $mark->remarks }}</td></tr>
        @empty
            <tr><td colspan="6">No marks found for this exam.</td></tr>
        @endforelse
    </tbody>
</table>
@php
    $total = $marks->sum('total_marks');
    $obtained = $marks->sum('obtained_marks');
@endphp
<p><strong>Total:</strong> {{ $obtained }}/{{ $total }} | <strong>Percentage:</strong> {{ $total ? round(($obtained / $total) * 100, 2) : 0 }}%</p>
<div class="signature"><div class="box">Class Teacher</div><div class="box">Principal</div></div>
@endsection
