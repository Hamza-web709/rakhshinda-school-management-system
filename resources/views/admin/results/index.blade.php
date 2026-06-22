@extends('layouts.app')

@section('title', 'Results')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Results</span>
        <h1 class="page-title mb-1">Result Management</h1>
        <p class="text-muted mb-0">Review exam summaries, enter marks, and generate student result cards.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.marks.index') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-pencil-square me-1"></i>Marks Entry</a>
        <a href="{{ route('admin.marks.results') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-table me-1"></i>Marks Report</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-card-checklist" label="Mark Records" :value="$stats['records'] ?? 0" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-people" label="Students" :value="$stats['students'] ?? 0" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-check-circle" label="Pass Rows" :value="$stats['pass'] ?? 0" /></div>
    <div class="col-md-6 col-xl-3"><x-stat-card icon="bi bi-percent" label="Average Score" value="{{ $stats['percentage'] ?? 0 }}%" /></div>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3" data-class-section-filter>
        <div class="col-md-3">
            <label class="form-label" for="exam_id">Exam</label>
            <select id="exam_id" name="exam_id" class="form-select">
                <option value="">All exams</option>
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" @selected(request('exam_id') == $exam->id)>{{ $exam->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="class_id">Class</label>
            <select id="class_id" name="class_id" class="form-select" data-class-select>
                <option value="">All classes</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="section_id">Section</label>
            <select id="section_id" name="section_id" class="form-select" data-section-select>
                <option value="">All sections</option>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" data-section-class-id="{{ $section->class_id }}" data-section-name="{{ $section->name }}" @selected(request('section_id') == $section->id)>Section {{ $section->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="student_id">Student</label>
            <select id="student_id" name="student_id" class="form-select">
                <option value="">All students</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" @selected(request('student_id') == $student->id)>{{ $student->full_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
    </form>
</div>

<div class="row g-4">
    <div class="col-xl-5">
        <div class="ss-table-card rgs-table-card h-100">
            <div class="rgs-panel-head">
                <div>
                    <h2>Result Cards</h2>
                    <p>Student-wise totals for selected filters.</p>
                </div>
            </div>
            <div class="rgs-feed-list text-only">
                @forelse($studentSummaries as $summary)
                    @php
                        $percentage = $summary->total_marks > 0 ? round(($summary->obtained_marks / $summary->total_marks) * 100, 1) : 0;
                    @endphp
                    <div class="rgs-feed-item">
                        <span class="rgs-feed-dot"></span>
                        <div class="flex-grow-1">
                            <strong>{{ $summary->student?->full_name ?? 'Student' }}</strong>
                            <span>
                                {{ $summary->exam?->name ?? 'Exam' }}
                                |
                                {{ number_format($summary->obtained_marks, 1) }}/{{ number_format($summary->total_marks, 1) }}
                                |
                                {{ $percentage }}%
                            </span>
                        </div>
                        @if($summary->student && $summary->exam)
                            <a href="{{ route('admin.reports.result-card', [$summary->student, $summary->exam]) }}" class="btn btn-sm rgs-btn rgs-btn-soft"><i class="bi bi-file-earmark-pdf"></i></a>
                        @endif
                    </div>
                @empty
                    <x-empty-state title="No result summaries" message="Enter marks to generate result cards." />
                @endforelse
            </div>
            <div class="rgs-pagination mt-3">{{ $studentSummaries->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>

    <div class="col-xl-7">
        <div class="ss-table-card rgs-table-card h-100">
            <div class="rgs-panel-head">
                <div>
                    <h2>Marks Detail</h2>
                    <p>Subject-level result rows.</p>
                </div>
                <a href="{{ route('admin.reports.marks', request()->query()) }}" class="btn btn-sm rgs-btn rgs-btn-soft"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
            </div>
            <div class="table-responsive">
                <table class="table ss-table rgs-table align-middle">
                    <thead>
                        <tr>
                            <th>Exam</th>
                            <th>Student</th>
                            <th>Subject</th>
                            <th>Marks</th>
                            <th>Grade</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($marks as $mark)
                            <tr>
                                <td data-label="Exam">{{ $mark->exam?->name ?? 'N/A' }}</td>
                                <td data-label="Student">{{ $mark->student?->full_name ?? 'N/A' }}</td>
                                <td data-label="Subject">{{ $mark->subject?->name ?? 'N/A' }}</td>
                                <td data-label="Marks"><strong>{{ $mark->obtained_marks }}/{{ $mark->total_marks }}</strong></td>
                                <td data-label="Grade"><span class="rgs-badge rgs-badge-info">{{ $mark->grade ?? 'N/A' }}</span></td>
                                <td data-label="Result"><x-status-badge :value="$mark->result" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><x-empty-state title="No marks found" message="Adjust filters or enter marks first." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="rgs-pagination">{{ $marks->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>
@endsection
