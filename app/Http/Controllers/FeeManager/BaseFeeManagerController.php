<?php

namespace App\Http\Controllers\FeeManager;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\SchoolBranch;
use App\Models\Student;
use Illuminate\Support\Collection;

abstract class BaseFeeManagerController extends Controller
{
    protected function assignedBranchIds(): Collection
    {
        return $this->accessibleBranchIds();
    }

    protected function assignedBranches(): Collection
    {
        $branchIds = $this->assignedBranchIds();

        if ($branchIds->isEmpty()) {
            return collect();
        }

        return SchoolBranch::whereIn('id', $branchIds)
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    protected function feeQuery()
    {
        return $this->scopeToAccessibleBranches(
            Fee::with(['branch', 'student.class', 'student.section', 'payments'])
                ->where('school_id', $this->schoolId())
        );
    }

    protected function studentQuery()
    {
        return $this->scopeToAccessibleBranches(
            Student::with(['branch', 'class', 'section'])
                ->where('school_id', $this->schoolId())
                ->where('status', 'active')
        );
    }

    protected function paymentQuery()
    {
        return $this->scopeToAccessibleBranches(
            FeePayment::with(['branch', 'fee.student', 'student', 'receiver'])
                ->where('school_id', $this->schoolId())
        );
    }

    protected function authorizeFee(Fee $fee): void
    {
        abort_if($fee->school_id !== $this->schoolId(), 403);
        abort_unless($this->canAccessBranch($fee->school_branch_id), 403);
    }

    protected function authorizePayment(FeePayment $payment): void
    {
        abort_if($payment->school_id !== $this->schoolId(), 403);
        abort_unless($this->canAccessBranch($payment->school_branch_id), 403);
    }
}
