@extends('layouts.app')

@section('title', 'Generate Monthly Fees')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Finance</span>
        <h1 class="page-title mb-1">Generate Monthly Fees</h1>
        <p class="text-muted mb-0">Create fee rows for active students and skip duplicates for the same month and title.</p>
    </div>
    <a href="{{ route('admin.fees.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back to Fees</a>
</div>

<div class="ss-form-card rgs-form-card">
    <form method="POST" action="{{ route('admin.fees.generate.store') }}" class="row g-3" data-class-section-filter>
        @csrf

        <div class="col-md-4">
            <label class="form-label required" for="school_branch_id">Branch / Campus</label>
            <select id="school_branch_id" name="school_branch_id" class="form-select @error('school_branch_id') is-invalid @enderror" required>
                <option value="">Select branch</option>
                @foreach($branches as $id => $name)
                    <option value="{{ $id }}" @selected(old('school_branch_id') == $id)>{{ $name }}</option>
                @endforeach
            </select>
            @error('school_branch_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="class_id">Class</label>
            <select id="class_id" name="class_id" class="form-select @error('class_id') is-invalid @enderror" data-class-select required>
                <option value="">Select class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
            @error('class_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label" for="section_id">Section Optional</label>
            <select id="section_id" name="section_id" class="form-select @error('section_id') is-invalid @enderror" data-section-select>
                <option value="">All sections</option>
                @foreach($sections as $section)
                    <option
                        value="{{ $section->id }}"
                        data-section-class-id="{{ $section->class_id }}"
                        data-section-name="{{ $section->name }}"
                        @selected(old('section_id') == $section->id)
                    >{{ $section->class?->name }} - Section {{ $section->name }}</option>
                @endforeach
            </select>
            @error('section_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="month">Month</label>
            <input id="month" type="month" name="month" value="{{ old('month', now()->format('Y-m')) }}" class="form-control @error('month') is-invalid @enderror" required>
            @error('month')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="category">Category</label>
            <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
                @foreach(['monthly' => 'Monthly', 'exam' => 'Exam', 'transport' => 'Transport', 'custom' => 'Custom'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('category', 'monthly') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('category')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="title">Fee Title</label>
            <input id="title" name="title" value="{{ old('title', 'Monthly Tuition Fee') }}" class="form-control @error('title') is-invalid @enderror" required>
            @error('title')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="amount">Amount</label>
            <input id="amount" type="number" min="1" step="0.01" name="amount" value="{{ old('amount') }}" class="form-control @error('amount') is-invalid @enderror" required>
            @error('amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="due_date">Due Date</label>
            <input id="due_date" type="date" name="due_date" value="{{ old('due_date', now()->endOfMonth()->toDateString()) }}" class="form-control @error('due_date') is-invalid @enderror" required>
            @error('due_date')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-8">
            <label class="form-label" for="notes">Notes</label>
            <input id="notes" name="notes" value="{{ old('notes') }}" class="form-control @error('notes') is-invalid @enderror" placeholder="Optional internal note">
            @error('notes')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <div class="ss-form-actions">
                <a href="{{ route('admin.fees.index') }}" class="btn rgs-btn rgs-btn-soft">Cancel</a>
                <button class="btn rgs-btn rgs-btn-primary" type="submit"><i class="bi bi-cash-coin me-1"></i>Generate Fees</button>
            </div>
        </div>
    </form>
</div>
@endsection
