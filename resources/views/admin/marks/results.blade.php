@extends('layouts.app')
@section('title', 'Result Report')
@section('content')
<div class="ss-page-header">
    <div>
        <span class="ss-kicker">Academic Performance</span>
        <h1 class="page-title mb-1">Result Report</h1>
        <p class="text-muted mb-0">Search exam, class, and student performance.</p>
    </div>
    @if(auth()->user()->hasRole('admin') && \Illuminate\Support\Facades\Route::has('admin.reports.marks'))
        <a href="{{ route('admin.reports.marks', request()->query()) }}" class="btn ss-btn-primary"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
    @endif
</div>
<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3" data-class-section-filter>
        <div class="col-md-2"><label class="form-label" for="exam_id">Exam</label><select id="exam_id" name="exam_id" class="form-select"><option value="">Exam</option>@foreach($exams as $exam)<option value="{{ $exam->id }}" @selected(request('exam_id') == $exam->id)>{{ $exam->name }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label" for="class_id">Class</label><select id="class_id" name="class_id" class="form-select" data-class-select><option value="">Class</option>@foreach($classes as $class)<option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label" for="section_id">Section</label><select id="section_id" name="section_id" class="form-select" data-section-select><option value="">Section</option>@foreach($sections as $section)<option value="{{ $section->id }}" data-section-class-id="{{ $section->class_id }}" data-section-name="{{ $section->name }}" @selected(request('section_id') == $section->id)>Section {{ $section->name }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label" for="subject_id">Subject</label><select id="subject_id" name="subject_id" class="form-select"><option value="">Subject</option>@foreach($subjects ?? collect() as $subject)<option value="{{ $subject->id }}" @selected(request('subject_id') == $subject->id)>{{ $subject->name }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label" for="student_id">Student</label><select id="student_id" name="student_id" class="form-select"><option value="">Student</option>@foreach($students as $student)<option value="{{ $student->id }}" @selected(request('student_id') == $student->id)>{{ $student->full_name }}</option>@endforeach</select></div>
        <div class="col-md-2 d-flex align-items-end"><button class="btn ss-btn-primary w-100" type="submit">Filter</button></div>
    </form>
</div>
<div class="ss-table-card rgs-table-card">
    <div class="table-responsive">
        <table class="table ss-table rgs-table align-middle">
            <thead><tr><th>Exam</th><th>Student</th><th>Subject</th><th>Marks</th><th>Grade</th><th>Result</th></tr></thead>
            <tbody>
                @forelse($marks as $mark)
                    <tr>
                        <td data-label="Exam">{{ $mark->exam?->name ?? 'N/A' }}</td>
                        <td data-label="Student">{{ $mark->student?->full_name ?? 'N/A' }}</td>
                        <td data-label="Subject">{{ $mark->subject?->name ?? 'N/A' }}</td>
                        <td data-label="Marks"><strong>{{ $mark->obtained_marks }}/{{ $mark->total_marks }}</strong></td>
                        <td data-label="Grade"><span class="ss-badge ss-badge-blue">{{ $mark->grade ?? 'N/A' }}</span></td>
                        <td data-label="Result"><x-status-badge :value="$mark->result" /></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty-state /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="ss-pagination">{{ $marks->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
