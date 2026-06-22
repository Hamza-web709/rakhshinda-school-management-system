<div class="ss-form-card rgs-form-card">
    <form method="POST" action="{{ $action }}" class="row g-3">
        @csrf
        @if($method !== 'POST')
            @method($method)
        @endif

        <div class="col-md-4">
            <label class="form-label required" for="school_branch_id">Branch / Campus</label>
            <select
                id="school_branch_id"
                name="school_branch_id"
                class="form-select @error('school_branch_id') is-invalid @enderror"
                data-branch-url="{{ $method === 'POST' ? route('fee-manager.fees.create') : route('fee-manager.fees.edit', $fee) }}"
                onchange="const url = new URL(this.dataset.branchUrl, window.location.origin); if (this.value) { url.searchParams.set('school_branch_id', this.value); } window.location.href = url.toString();"
                required
            >
                <option value="">Select branch</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" @selected((string) old('school_branch_id', request('school_branch_id', $fee->school_branch_id)) === (string) $branch->id)>{{ $branch->name }}</option>
                @endforeach
            </select>
            @error('school_branch_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-8">
            <label class="form-label required" for="student_id">Student</label>
            <div class="input-group mb-2">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input
                    id="student_search"
                    type="search"
                    class="form-control"
                    data-student-select-search="#student_id"
                    placeholder="Search admission #, student name, or branch"
                    autocomplete="off"
                    aria-label="Search students by admission number, name, or branch"
                >
            </div>
            <select id="student_id" name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                <option value="">Select student</option>
                @foreach($students as $student)
                    @php
                        $admissionNumber = $student->admission_number ?: 'No Admission #';
                        $branchName = $student->branch?->name;
                        $studentSearch = trim($admissionNumber . ' ' . $student->full_name . ' ' . $branchName);
                    @endphp
                    <option
                        value="{{ $student->id }}"
                        data-student-search="{{ $studentSearch }}"
                        @selected((string) old('student_id', $fee->student_id) === (string) $student->id)
                    >
                        {{ $admissionNumber }} &mdash; {{ $student->full_name }}@if($branchName) &mdash; {{ $branchName }}@endif
                    </option>
                @endforeach
            </select>
            <small id="student_search_empty" class="text-muted d-none">No students match this search in the selected branch.</small>
            @error('student_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="category">Category</label>
            <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
                @foreach(['monthly' => 'Monthly', 'exam' => 'Exam', 'transport' => 'Transport', 'custom' => 'Custom'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('category', $fee->category ?: 'monthly') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('category')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="title">Fee Title</label>
            <input id="title" name="title" value="{{ old('title', $fee->title) }}" class="form-control @error('title') is-invalid @enderror" required>
            @error('title')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label" for="month">Month</label>
            <input id="month" type="month" name="month" value="{{ old('month', $fee->month) }}" class="form-control @error('month') is-invalid @enderror">
            @error('month')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="amount">Amount</label>
            <input id="amount" type="number" min="1" step="0.01" name="amount" value="{{ old('amount', $fee->amount) }}" class="form-control @error('amount') is-invalid @enderror" required>
            @error('amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label" for="due_date">Due Date</label>
            <input id="due_date" type="date" name="due_date" value="{{ old('due_date', $fee->due_date?->toDateString()) }}" class="form-control @error('due_date') is-invalid @enderror">
            @error('due_date')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="status">Status</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                @foreach(['unpaid' => 'Unpaid', 'partial' => 'Partial', 'paid' => 'Paid', 'overdue' => 'Overdue'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $fee->status ?: 'unpaid') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <label class="form-label" for="notes">Notes</label>
            <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $fee->notes) }}</textarea>
            @error('notes')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <div class="ss-form-actions">
                <a href="{{ route('fee-manager.fees.index') }}" class="btn rgs-btn rgs-btn-soft">Cancel</a>
                <button class="btn rgs-btn rgs-btn-primary" type="submit"><i class="bi bi-check2 me-1"></i>Save Fee</button>
            </div>
        </div>
    </form>
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('[data-student-select-search]').forEach((input) => {
                    const select = document.querySelector(input.dataset.studentSelectSearch);
                    const emptyMessage = document.getElementById('student_search_empty');

                    if (!select) {
                        return;
                    }

                    const studentOptions = Array.from(select.options).filter((option) => option.value);
                    const normalize = (value) => String(value || '').toLowerCase().replace(/\s+/g, ' ').trim();

                    const filterStudents = () => {
                        const query = normalize(input.value);
                        const selectedValue = select.value;
                        let visibleCount = 0;

                        studentOptions.forEach((option) => {
                            const matches = !query || normalize(option.dataset.studentSearch || option.textContent).includes(query);
                            const keepSelectedVisible = selectedValue && option.value === selectedValue;

                            option.hidden = !matches && !keepSelectedVisible;
                            option.disabled = !matches && !keepSelectedVisible;

                            if (matches) {
                                visibleCount++;
                            }
                        });

                        emptyMessage?.classList.toggle('d-none', visibleCount > 0 || !query);
                    };

                    input.addEventListener('input', filterStudents);
                    filterStudents();
                });
            });
        </script>
    @endpush
@endonce
