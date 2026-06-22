@extends('reports.base')
@section('body')
<div class="title">Fee Report</div>
<table>
    <thead><tr><th>Student</th><th>Branch</th><th>Title</th><th>Month</th><th>Amount</th><th>Paid</th><th>Status</th></tr></thead>
    <tbody>
        @forelse($fees as $fee)
            <tr><td>{{ $fee->student?->full_name }}</td><td>{{ $fee->branch?->name }}</td><td>{{ $fee->title }}</td><td>{{ $fee->month }}</td><td>{{ number_format($fee->amount, 2) }}</td><td>{{ number_format($fee->paidAmount(), 2) }}</td><td>{{ $fee->status }}</td></tr>
        @empty
            <tr><td colspan="7">No fees found.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
