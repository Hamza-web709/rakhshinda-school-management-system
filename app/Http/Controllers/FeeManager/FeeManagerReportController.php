<?php

namespace App\Http\Controllers\FeeManager;

use App\Models\Fee;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeManagerReportController extends BaseFeeManagerController
{
    public function index(): View
    {
        return view('fee-manager.reports.index', [
            'branches' => $this->assignedBranches(),
        ]);
    }

    public function feeSummary(Request $request): View
    {
        $fees = $this->filteredFees($request)->get();

        return view('fee-manager.reports.fee-summary', [
            'fees' => $fees,
            'branches' => $this->assignedBranches(),
            'summary' => [
                'total' => $fees->sum('amount'),
                'paid' => $fees->sum(fn (Fee $fee) => $fee->paidAmount()),
                'pending' => $fees->sum(fn (Fee $fee) => $fee->balance()),
                'records' => $fees->count(),
            ],
        ]);
    }

    public function paidFees(Request $request): View
    {
        return view('fee-manager.reports.paid-fees', [
            'fees' => $this->filteredFees($request)->where('status', 'paid')->get(),
            'branches' => $this->assignedBranches(),
        ]);
    }

    public function unpaidFees(Request $request): View
    {
        return view('fee-manager.reports.unpaid-fees', [
            'fees' => $this->filteredFees($request)->whereIn('status', ['unpaid', 'partial', 'overdue'])->get(),
            'branches' => $this->assignedBranches(),
        ]);
    }

    private function filteredFees(Request $request)
    {
        return $this->feeQuery()
            ->when($request->school_branch_id, fn ($query, $branchId) => $query->where('school_branch_id', $branchId))
            ->when($request->month, fn ($query, $month) => $query->where('month', $month))
            ->latest();
    }
}
