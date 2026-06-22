<?php

namespace App\Http\Controllers\FeeManager;

use App\Models\Fee;
use App\Models\FeePayment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeeManagerPaymentController extends BaseFeeManagerController
{
    public function index(Request $request): View
    {
        $payments = $this->paymentQuery()
            ->when($request->school_branch_id, fn ($query, $branchId) => $query->where('school_branch_id', $branchId))
            ->when($request->from_date, fn ($query, $date) => $query->whereDate('payment_date', '>=', $date))
            ->when($request->to_date, fn ($query, $date) => $query->whereDate('payment_date', '<=', $date))
            ->latest('payment_date')
            ->paginate(15)
            ->withQueryString();

        return view('fee-manager.payments.index', [
            'payments' => $payments,
            'branches' => $this->assignedBranches(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('fee-manager.payments.create', [
            'branches' => $this->assignedBranches(),
            'fees' => $this->feesForPayment($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'fee_id' => ['required', Rule::exists('fees', 'id')->where('school_id', $this->schoolId())],
            'amount_paid' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,bank_transfer,card,cheque,online'],
            'notes' => ['nullable', 'string'],
        ]);

        $fee = $this->feeQuery()->findOrFail($data['fee_id']);
        $balance = $fee->balance();

        if ($balance <= 0) {
            return back()->withInput()->withErrors(['fee_id' => 'This fee has already been paid in full.']);
        }

        if ((float) $data['amount_paid'] > $balance) {
            return back()->withInput()->withErrors(['amount_paid' => 'Payment cannot exceed the remaining balance of ' . number_format($balance, 2) . '.']);
        }

        $payment = DB::transaction(function () use ($data, $fee) {
            $payment = FeePayment::create($data + [
                'school_id' => $fee->school_id,
                'school_branch_id' => $fee->school_branch_id,
                'fee_id' => $fee->id,
                'student_id' => $fee->student_id,
                'receipt_number' => 'RCPT-' . now()->format('YmdHis') . '-' . $fee->id,
                'received_by' => auth()->id(),
            ]);

            $paid = $fee->fresh()->paidAmount();
            $fee->update(['status' => $paid >= (float) $fee->amount ? 'paid' : 'partial']);

            return $payment;
        });

        return redirect()->route('fee-manager.payments.show', $payment)->with('success', 'Payment recorded.');
    }

    public function show(FeePayment $payment): View
    {
        $this->authorizePayment($payment);
        $payment->load(['branch', 'fee.student', 'receiver']);

        return view('fee-manager.payments.show', compact('payment'));
    }

    public function receipt(FeePayment $payment)
    {
        $this->authorizePayment($payment);
        $fee = $payment->fee()->with(['school', 'branch', 'student', 'payments.receiver'])->firstOrFail();

        return Pdf::loadView('reports.fee-receipt', compact('fee'))->download('fee-receipt-' . $payment->receipt_number . '.pdf');
    }

    private function feesForPayment(Request $request)
    {
        return $this->feeQuery()
            ->when($request->school_branch_id, fn ($query, $branchId) => $query->where('school_branch_id', $branchId))
            ->whereIn('status', ['unpaid', 'partial', 'overdue'])
            ->latest()
            ->get();
    }
}
