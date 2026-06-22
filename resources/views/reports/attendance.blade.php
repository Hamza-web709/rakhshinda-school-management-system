@extends('reports.base')
@section('body')
<div class="title">Attendance Report</div>
<table>
    <thead><tr><th>Date</th><th>Student</th><th>Branch</th><th>Class</th><th>Section</th><th>Status</th></tr></thead>
    <tbody>
        @forelse($attendances as $attendance)
            <tr><td>{{ $attendance->attendance_date?->format('M d, Y') }}</td><td>{{ $attendance->student?->full_name }}</td><td>{{ $attendance->branch?->name }}</td><td>{{ $attendance->class?->name }}</td><td>{{ $attendance->section?->name }}</td><td>{{ $attendance->status }}</td></tr>
        @empty
            <tr><td colspan="6">No attendance records found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
