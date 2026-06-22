<div class="ss-table-card rgs-table-card">
    <div class="table-responsive">
        <table class="table ss-table rgs-table align-middle">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Branch</th>
                    <th>Fee</th>
                    <th>Month</th>
                    <th>Amount</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fees as $fee)
                    <tr>
                        <td>{{ $fee->student?->full_name ?? 'N/A' }}</td>
                        <td>{{ $fee->branch?->name ?? 'N/A' }}</td>
                        <td>{{ $fee->title }}</td>
                        <td>{{ $fee->month ?? 'N/A' }}</td>
                        <td>{{ number_format($fee->amount, 2) }}</td>
                        <td>{{ number_format($fee->paidAmount(), 2) }}</td>
                        <td>{{ number_format($fee->balance(), 2) }}</td>
                        <td><x-status-badge :value="$fee->status" /></td>
                        <td class="text-end"><a href="{{ route('fee-manager.fees.show', $fee) }}" class="btn ss-icon-btn" title="View"><i class="bi bi-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="9"><x-empty-state :title="$emptyTitle" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
