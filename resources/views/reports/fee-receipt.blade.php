@extends('reports.base')
@section('body')
<div class="title">Fee Receipt</div>
<p><strong>Student:</strong> {{ $fee->student?->full_name }} | <strong>Branch:</strong> {{ $fee->branch?->name ?? 'N/A' }} | <strong>Fee:</strong> {{ $fee->title }} | <strong>Month:</strong> {{ $fee->month }}</p>
<table>
    <thead><tr><th>Receipt</th><th>Date</th><th>Method</th><th>Amount</th></tr></thead>
    <tbody>
        @forelse($fee->payments as $payment)
            <tr><td>{{ $payment->receipt_number }}</td><td>{{ $payment->payment_date?->format('M d, Y') }}</td><td>{{ $payment->payment_method }}</td><td>{{ number_format($payment->amount_paid, 2) }}</td></tr>
        @empty
            <tr><td colspan="4">No payments recorded.</td></tr>
        @endforelse
    </tbody>
</table>
<p><strong>Total Fee:</strong> {{ number_format($fee->amount, 2) }} | <strong>Paid:</strong> {{ number_format($fee->paidAmount(), 2) }} | <strong>Balance:</strong> {{ number_format($fee->balance(), 2) }}</p>
<div class="signature"><div class="box">Received By</div><div class="box">Accounts</div></div>
@endsection
