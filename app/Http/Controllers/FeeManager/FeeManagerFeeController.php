<?php

namespace App\Http\Controllers\FeeManager;

use App\Models\Fee;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeeManagerFeeController extends BaseFeeManagerController
{
    public function index(Request $request): View
    {
        $fees = $this->feeQuery()
            ->when($request->school_branch_id, fn ($query, $branchId) => $query->where('school_branch_id', $branchId))
            ->when($request->q, fn ($query, $term) => $query->where(function ($search) use ($term) {
                $search->whereHas('student', fn ($student) => $student
                    ->where('full_name', 'like', "%{$term}%")
                    ->orWhere('admission_number', 'like', "%{$term}%"))
                    ->orWhereHas('branch', fn ($branch) => $branch->where('name', 'like', "%{$term}%"));
            }))
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->month, fn ($query, $month) => $query->where('month', $month))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('fee-manager.fees.index', [
            'fees' => $fees,
            'branches' => $this->assignedBranches(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('fee-manager.fees.create', [
            'fee' => new Fee(),
            'branches' => $this->assignedBranches(),
            'students' => $this->studentsForForm($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $student = $this->studentQuery()
            ->where('school_branch_id', $data['school_branch_id'])
            ->findOrFail($data['student_id']);

        if (! empty($data['school_branch_id']) && (int) $data['school_branch_id'] !== (int) $student->school_branch_id) {
            return back()->withInput()->withErrors(['student_id' => 'Selected student does not belong to the selected branch.']);
        }

        Fee::create([
            'school_id' => $student->school_id,
            'school_branch_id' => $student->school_branch_id,
            'student_id' => $student->id,
            'category' => $data['category'],
            'title' => $data['title'],
            'month' => $data['month'] ?? null,
            'amount' => $data['amount'],
            'due_date' => $data['due_date'] ?? null,
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('fee-manager.fees.index', ['school_branch_id' => $student->school_branch_id])->with('success', 'Fee assigned.');
    }

    public function show(Fee $fee): View
    {
        $this->authorizeFee($fee);
        $fee->load(['branch', 'student.class', 'student.section', 'payments.receiver']);

        return view('fee-manager.fees.show', compact('fee'));
    }

    public function edit(Request $request, Fee $fee): View
    {
        $this->authorizeFee($fee);

        return view('fee-manager.fees.edit', [
            'fee' => $fee,
            'branches' => $this->assignedBranches(),
            'students' => $this->studentsForForm($request, $fee),
        ]);
    }

    public function update(Request $request, Fee $fee): RedirectResponse
    {
        $this->authorizeFee($fee);
        $data = $this->validated($request);
        $student = $this->studentQuery()
            ->where('school_branch_id', $data['school_branch_id'])
            ->findOrFail($data['student_id']);

        if (! empty($data['school_branch_id']) && (int) $data['school_branch_id'] !== (int) $student->school_branch_id) {
            return back()->withInput()->withErrors(['student_id' => 'Selected student does not belong to the selected branch.']);
        }

        $fee->update([
            'school_branch_id' => $student->school_branch_id,
            'student_id' => $student->id,
            'category' => $data['category'],
            'title' => $data['title'],
            'month' => $data['month'] ?? null,
            'amount' => $data['amount'],
            'due_date' => $data['due_date'] ?? null,
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('fee-manager.fees.show', $fee)->with('success', 'Fee updated.');
    }

    public function destroy(Fee $fee): RedirectResponse
    {
        $this->authorizeFee($fee);

        if ($fee->status === 'paid' || $fee->payments()->exists()) {
            return back()->with('error', 'Paid fee records or fees with payments cannot be deleted.');
        }

        $fee->delete();

        return redirect()->route('fee-manager.fees.index')->with('success', 'Fee deleted.');
    }

    private function validated(Request $request): array
    {
        $assignedBranchIds = $this->assignedBranchIds()->all();

        $validator = Validator::make($request->all(), [
            'school_branch_id' => ['required', Rule::in($assignedBranchIds)],
            'student_id' => [
                'required',
                Rule::exists('students', 'id')->where(function ($query) use ($assignedBranchIds) {
                    $query->where('school_id', $this->schoolId())
                        ->where('status', 'active')
                        ->whereIn('school_branch_id', $assignedBranchIds);
                }),
            ],
            'category' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:150'],
            'month' => ['nullable', 'string', 'max:20'],
            'amount' => ['required', 'numeric', 'min:1'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', 'in:paid,unpaid,partial,overdue'],
            'notes' => ['nullable', 'string'],
        ]);

        $validator->after(function ($validator) use ($request, $assignedBranchIds) {
            if ($validator->errors()->has('school_branch_id') || $validator->errors()->has('student_id')) {
                return;
            }

            $student = Student::where('school_id', $this->schoolId())
                ->where('status', 'active')
                ->whereIn('school_branch_id', $assignedBranchIds)
                ->find($request->input('student_id'));

            if (! $student) {
                return;
            }

            if ((int) $student->school_branch_id !== (int) $request->input('school_branch_id')) {
                $validator->errors()->add('student_id', 'Selected student does not belong to the selected branch.');
            }
        });

        return $validator->validate();
    }

    private function studentsForForm(Request $request, ?Fee $fee = null)
    {
        $branchId = $request->integer('school_branch_id')
            ?: (int) $request->old('school_branch_id')
            ?: $fee?->school_branch_id;

        return $this->studentQuery()
            ->when($branchId, fn ($query) => $query->where('school_branch_id', $branchId))
            ->orderBy('admission_number')
            ->orderBy('full_name')
            ->get();
    }
}
