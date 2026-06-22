<?php

namespace App\Http\Controllers\FeeManager;

use App\Models\Fee;
use App\Models\FeePayment;
use Illuminate\View\View;

class FeeManagerDashboardController extends BaseFeeManagerController
{
    public function index(): View
    {
        $fees = $this->feeQuery()->get();
        $payments = $this->paymentQuery()->get();

        return view('fee-manager.dashboard', [
            'branches' => $this->assignedBranches(),
            'stats' => [
                'branches' => $this->assignedBranchIds()->count(),
                'students' => $this->studentQuery()->count(),
                'fees' => $fees->count(),
                'collected' => $payments->sum('amount_paid'),
                'pending' => $fees->sum(fn (Fee $fee) => $fee->balance()),
                'todayCollection' => FeePayment::where('school_id', $this->schoolId())
                    ->whereIn('school_branch_id', $this->assignedBranchIds())
                    ->whereDate('payment_date', now()->toDateString())
                    ->sum('amount_paid'),
                'monthCollection' => FeePayment::where('school_id', $this->schoolId())
                    ->whereIn('school_branch_id', $this->assignedBranchIds())
                    ->whereYear('payment_date', now()->year)
                    ->whereMonth('payment_date', now()->month)
                    ->sum('amount_paid'),
            ],
            'recentPayments' => $this->paymentQuery()->latest()->take(8)->get(),
            'unpaidFees' => $this->feeQuery()
                ->whereIn('status', ['unpaid', 'partial', 'overdue'])
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
