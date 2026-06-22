<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeeController extends Controller
{
    public function index(Request $request): View
    {
        $this->refreshOverdueFees();

        $fees = Fee::with(['branch', 'student.class', 'payments'])
            ->where('school_id', $this->schoolId())
            ->when($request->school_branch_id, fn ($q, $id) => $q->where('school_branch_id', $id))
            ->when($request->q, fn ($q, $term) => $q->whereHas('student', fn ($s) => $s->where('full_name', 'like', "%{$term}%")->orWhere('admission_number', 'like', "%{$term}%")))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->month, fn ($q, $month) => $q->where('month', $month))
            ->when($request->class_id, fn ($q, $id) => $q->whereHas('student', fn ($s) => $s->where('class_id', $id)))
            ->when($request->section_id, fn ($q, $id) => $q->whereHas('student', fn ($s) => $s->where('section_id', $id)))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.fees.index', [
            'fees' => $fees,
            'branches' => $this->branchSelectOptions(),
            'classes' => SchoolClass::where('school_id', $this->schoolId())->orderBy('sort_order')->get(),
            'sections' => Section::where('school_id', $this->schoolId())->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.resources.form', $this->payload(new Fee(), route('admin.fees.store'), 'POST', 'Create Fee'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $student = Student::where('school_id', $this->schoolId())
            ->when($data['school_branch_id'] ?? null, fn ($query, $branchId) => $query->where('school_branch_id', $branchId))
            ->findOrFail($data['student_id']);

        $data['school_id'] = $this->schoolId();
        $data['school_branch_id'] = $student->school_branch_id;

        Fee::create($data);

        return redirect()->route('admin.fees.index')->with('success', 'Fee assigned.');
    }

    public function show(Fee $fee): View
    {
        abort_if($fee->school_id !== $this->schoolId(), 403);
        $this->refreshOverdueFees();
        $fee->refresh()->load(['branch', 'student.branch', 'student.class', 'payments.receiver']);
        return view('admin.fees.show', compact('fee'));
    }

    public function edit(Fee $fee): View
    {
        abort_if($fee->school_id !== $this->schoolId(), 403);
        return view('admin.resources.form', $this->payload($fee, route('admin.fees.update', $fee), 'PUT', 'Edit Fee'));
    }

    public function update(Request $request, Fee $fee): RedirectResponse
    {
        abort_if($fee->school_id !== $this->schoolId(), 403);
        $data = $this->validated($request);
        $student = Student::where('school_id', $this->schoolId())
            ->when($data['school_branch_id'] ?? null, fn ($query, $branchId) => $query->where('school_branch_id', $branchId))
            ->findOrFail($data['student_id']);

        $data['school_branch_id'] = $student->school_branch_id;

        $fee->update($data);

        return redirect()->route('admin.fees.show', $fee)->with('success', 'Fee updated.');
    }

    public function destroy(Fee $fee): RedirectResponse
    {
        abort_if($fee->school_id !== $this->schoolId(), 403);
        $fee->delete();
        return redirect()->route('admin.fees.index')->with('success', 'Fee deleted.');
    }

    public function pay(Request $request, Fee $fee): RedirectResponse
    {
        abort_if($fee->school_id !== $this->schoolId(), 403);

        $balance = $fee->balance();

        if ($balance <= 0) {
            return back()->withErrors(['amount_paid' => 'This fee has already been paid in full.']);
        }

        $data = $request->validate([
            'amount_paid' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,bank_transfer,card,cheque,online'],
            'notes' => ['nullable', 'string'],
        ]);

        if ((float) $data['amount_paid'] > $balance) {
            return back()->withErrors(['amount_paid' => 'Payment cannot exceed the remaining balance of ' . number_format($balance, 2) . '.']);
        }

        DB::transaction(function () use ($data, $fee) {
            FeePayment::create($data + [
                'school_id' => $fee->school_id,
                'school_branch_id' => $fee->school_branch_id,
                'fee_id' => $fee->id,
                'student_id' => $fee->student_id,
                'receipt_number' => 'RCPT-' . now()->format('YmdHis') . '-' . $fee->id,
                'received_by' => auth()->id(),
            ]);

            $paid = $fee->fresh()->paidAmount();
            $fee->update(['status' => $paid >= (float) $fee->amount ? 'paid' : 'partial']);
        });

        return back()->with('success', 'Payment recorded.');
    }

    public function generateIndex(): View
    {
        return view('admin.fees.generate', [
            'branches' => $this->branchSelectOptions(),
            'classes' => SchoolClass::where('school_id', $this->schoolId())->orderBy('sort_order')->get(),
            'sections' => Section::where('school_id', $this->schoolId())->orderBy('name')->get(),
        ]);
    }

    public function generateStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'class_id' => ['required', Rule::exists('classes', 'id')->where('school_id', $this->schoolId())],
            'section_id' => ['nullable', Rule::exists('sections', 'id')->where('school_id', $this->schoolId())],
            'school_branch_id' => [$this->branchSelectOptions()->isNotEmpty() ? 'required' : 'nullable', Rule::exists('school_branches', 'id')->where('school_id', $this->schoolId())->where('status', 'active')],
            'category' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:150'],
            'month' => ['required', 'date_format:Y-m'],
            'amount' => ['required', 'numeric', 'min:1'],
            'due_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        if (! empty($data['section_id'])) {
            $sectionBelongsToClass = Section::where('school_id', $this->schoolId())
                ->where('class_id', $data['class_id'])
                ->where('id', $data['section_id'])
                ->exists();

            if (! $sectionBelongsToClass) {
                return back()->withInput()->withErrors(['section_id' => 'Selected section does not belong to the selected class.']);
            }
        }

        $students = Student::where('school_id', $this->schoolId())
            ->where('status', 'active')
            ->when($data['school_branch_id'] ?? null, fn ($q, $id) => $q->where('school_branch_id', $id))
            ->where('class_id', $data['class_id'])
            ->when($data['section_id'] ?? null, fn ($q, $id) => $q->where('section_id', $id))
            ->get();

        $created = 0;
        $skipped = 0;

        DB::transaction(function () use ($students, $data, &$created, &$skipped) {
            foreach ($students as $student) {
                $exists = Fee::where('school_id', $student->school_id)
                    ->where('student_id', $student->id)
                    ->where('month', $data['month'])
                    ->where('title', $data['title'])
                    ->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                Fee::create([
                    'school_id' => $student->school_id,
                    'school_branch_id' => $student->school_branch_id,
                    'student_id' => $student->id,
                    'category' => $data['category'],
                    'title' => $data['title'],
                    'month' => $data['month'],
                    'amount' => $data['amount'],
                    'due_date' => $data['due_date'],
                    'status' => 'unpaid',
                    'notes' => $data['notes'] ?? null,
                ]);

                $created++;
            }
        });

        return redirect()->route('admin.fees.index', ['month' => $data['month'], 'school_branch_id' => $data['school_branch_id'] ?? null])
            ->with('success', "{$created} fee record(s) generated. {$skipped} duplicate record(s) skipped.");
    }

    public function receipt(Fee $fee)
    {
        if (auth()->user()->hasRole('student')) {
            abort_unless($fee->student?->user_id === auth()->id(), 403);
        } elseif (auth()->user()->hasRole('parent')) {
            $parent = $this->currentParentProfile();
            abort_unless($parent && $this->parentCanAccessStudent($parent, $fee->student_id), 403);
        } else {
            abort_if($fee->school_id !== $this->schoolId(), 403);
        }

        $fee->load(['school', 'branch', 'student.class', 'payments.receiver']);
        $pdf = Pdf::loadView('reports.fee-receipt', compact('fee'))->setPaper('a4');
        return $pdf->download('fee-receipt-' . $fee->id . '.pdf');
    }

    private function validated(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'school_branch_id' => ['nullable', Rule::exists('school_branches', 'id')->where('school_id', $this->schoolId())],
            'student_id' => ['required', Rule::exists('students', 'id')->where('school_id', $this->schoolId())],
            'category' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:150'],
            'month' => ['nullable', 'string', 'max:20'],
            'amount' => ['required', 'numeric', 'min:1'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', 'in:paid,unpaid,partial,overdue'],
            'notes' => ['nullable', 'string'],
        ]);

        $validator->after(function ($validator) use ($request) {
            if ($validator->errors()->has('school_branch_id') || $validator->errors()->has('student_id')) {
                return;
            }

            $branchId = $request->input('school_branch_id');

            if (! $branchId) {
                return;
            }

            $studentMatchesBranch = Student::where('school_id', $this->schoolId())
                ->where('id', $request->input('student_id'))
                ->where('school_branch_id', $branchId)
                ->exists();

            if (! $studentMatchesBranch) {
                $validator->errors()->add('student_id', 'Selected student does not belong to the selected branch.');
            }
        });

        return $validator->validate();
    }

    private function payload(Fee $fee, string $action, string $method, string $title): array
    {
        $students = Student::with('branch')
            ->where('school_id', $this->schoolId())
            ->orderBy('admission_number')
            ->orderBy('full_name')
            ->get();

        return [
            'title' => $title,
            'subtitle' => 'Assign monthly, exam, transport, or custom fees.',
            'action' => $action,
            'method' => $method,
            'model' => $fee,
            'backRoute' => route('admin.fees.index'),
            'fields' => [
                ['name' => 'school_branch_id', 'label' => 'Branch / Campus', 'type' => 'select', 'options' => $this->branchSelectOptions(), 'help' => 'Student branch is used for the saved fee record.'],
                [
                    'name' => 'student_id',
                    'label' => 'Student',
                    'type' => 'select',
                    'required' => true,
                    'searchable' => true,
                    'searchPlaceholder' => 'Search admission #, student name, or branch',
                    'dependsOn' => 'school_branch_id',
                    'options' => $students->mapWithKeys(function ($student) {
                        $admissionNumber = $student->admission_number ?: 'No Admission #';
                        $branchName = $student->branch?->name;

                        return [$student->id => $admissionNumber . ' — ' . $student->full_name . ($branchName ? ' — ' . $branchName : '')];
                    }),
                    'optionData' => $students->mapWithKeys(function ($student) {
                        $admissionNumber = $student->admission_number ?: 'No Admission #';
                        $branchName = $student->branch?->name;

                        return [$student->id => [
                            'branch-id' => $student->school_branch_id,
                            'search' => trim($admissionNumber . ' ' . $student->full_name . ' ' . $branchName),
                        ]];
                    })->all(),
                ],
                ['name' => 'category', 'label' => 'Category', 'required' => true],
                ['name' => 'title', 'label' => 'Fee Title', 'required' => true],
                ['name' => 'month', 'label' => 'Month', 'placeholder' => '2026-05'],
                ['name' => 'amount', 'label' => 'Amount', 'type' => 'number', 'required' => true],
                ['name' => 'due_date', 'label' => 'Due Date', 'type' => 'date'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['unpaid' => 'Unpaid', 'partial' => 'Partial', 'paid' => 'Paid', 'overdue' => 'Overdue']],
                ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea', 'span' => 12],
            ],
        ];
    }

    private function refreshOverdueFees(): void
    {
        Fee::where('school_id', $this->schoolId())
            ->when($this->accessibleBranchIds()->isNotEmpty(), fn ($query) => $query->whereIn('school_branch_id', $this->accessibleBranchIds()))
            ->whereIn('status', ['unpaid', 'partial'])
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->update(['status' => 'overdue']);
    }
}
