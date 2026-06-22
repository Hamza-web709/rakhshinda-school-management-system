@extends('reports.base')
@section('body')
<div class="title">Marks Report</div>
<table>
    <thead><tr><th>Exam</th><th>Student</th><th>Branch</th><th>Subject</th><th>Marks</th><th>Grade</th><th>Result</th></tr></thead>
    <tbody>
        @forelse($marks as $mark)
            <tr><td>{{ $mark->exam?->name }}</td><td>{{ $mark->student?->full_name }}</td><td>{{ $mark->branch?->name }}</td><td>{{ $mark->subject?->name }}</td><td>{{ $mark->obtained_marks }}/{{ $mark->total_marks }}</td><td>{{ $mark->grade }}</td><td>{{ $mark->result }}</td></tr>
        @empty
            <tr><td colspan="7">No marks found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
