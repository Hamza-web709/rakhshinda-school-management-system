@extends('layouts.app')
@section('title', 'Marks Entry')
@section('content')
<div class="ss-page-header">
    <div>
        <span class="ss-kicker">Exams & Results</span>
        <h1 class="page-title mb-1">Marks Entry</h1>
        <p class="text-muted mb-0">Select exam, class, section, and subject to add marks.</p>
    </div>
    <a href="{{ route($prefix.'.marks.results') }}" class="btn ss-btn-soft"><i class="bi bi-bar-chart-line me-1"></i>Result Report</a>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3" data-class-section-filter>
        <div class="col-md-3">
            <label class="form-label" for="exam_id">Exam</label>
            <select id="exam_id" name="exam_id" class="form-select"><option value="">Exam</option>@foreach($exams as $exam)<option value="{{ $exam->id }}" @selected(request('exam_id') == $exam->id)>{{ $exam->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="class_id">Class</label>
            <select id="class_id" name="class_id" class="form-select" data-class-select><option value="">Class</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="section_id">Section</label>
            <select id="section_id" name="section_id" class="form-select" data-section-select><option value="">Section</option>@foreach($sections as $section)<option value="{{ $section->id }}" data-section-class-id="{{ $section->class_id }}" data-section-name="{{ $section->name }}" @selected(request('section_id') == $section->id)>Section {{ $section->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="subject_id">Subject</label>
            <select id="subject_id" name="subject_id" class="form-select"><option value="">Subject</option>@foreach($subjects as $subject)<option value="{{ $subject->id }}" @selected(request('subject_id') == $subject->id)>{{ $subject->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn ss-btn-primary w-100" type="submit"><i class="bi bi-search me-1"></i>Load</button>
        </div>
    </form>
</div>

@if(!empty($accessDenied))
    <div class="rgs-alert-box danger mb-4">
        <i class="bi bi-shield-lock"></i>
        <span>You are not assigned to the selected class, section, or subject.</span>
    </div>
@endif

@if($errors->any())
    <div class="rgs-alert-box danger mb-4">
        <i class="bi bi-exclamation-triangle"></i>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

@if($students->count())
    <form method="POST" action="{{ route($prefix.'.marks.store') }}">
        @csrf
        <input type="hidden" name="exam_id" value="{{ request('exam_id') }}">
        <input type="hidden" name="class_id" value="{{ request('class_id') }}">
        <input type="hidden" name="section_id" value="{{ request('section_id') }}">
        <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">
        <div class="ss-table-card rgs-table-card">
            <div class="ss-card-head mb-3">
                <div><span class="ss-kicker">Marks Sheet</span><h2>Subject marks</h2></div>
                <button class="btn ss-btn-primary" type="submit"><i class="bi bi-check2 me-1"></i>Save Marks</button>
            </div>
            <div class="table-responsive">
                <table class="table ss-table rgs-table align-middle">
                    <thead><tr><th>Roll</th><th>Student</th><th>Total</th><th>Obtained</th><th>Remarks</th></tr></thead>
                    <tbody>
                    @foreach($students as $student)
                        @php($mark = $existing[$student->id] ?? null)
                        <tr>
                            <td data-label="Roll">{{ $student->roll_number ?? 'N/A' }}</td>
                            <td data-label="Student">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $student->photo_url }}" class="ss-avatar" alt="{{ $student->full_name }}">
                                    <strong>{{ $student->full_name }}</strong>
                                    <input type="hidden" name="marks[{{ $student->id }}][student_id]" value="{{ $student->id }}">
                                </div>
                            </td>
                            <td data-label="Total"><input type="number" step="0.01" min="1" name="marks[{{ $student->id }}][total_marks]" value="{{ $mark->total_marks ?? 100 }}" class="form-control form-control-sm"></td>
                            <td data-label="Obtained"><input type="number" step="0.01" min="0" name="marks[{{ $student->id }}][obtained_marks]" value="{{ $mark->obtained_marks ?? '' }}" class="form-control form-control-sm"></td>
                            <td data-label="Remarks"><input name="marks[{{ $student->id }}][remarks]" value="{{ $mark->remarks ?? '' }}" class="form-control form-control-sm"></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </form>
@else
    <x-empty-state title="Load students for marks entry" message="Marks table appears after selecting all filters." />
@endif
@endsection
