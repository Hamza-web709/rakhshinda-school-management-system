@extends('layouts.app')

@section('title', 'My Marks')

@section('content')
@php
    $summary = $resultSummary ?? ['total' => 0, 'obtained' => 0, 'percentage' => 0, 'result' => 'pending'];
    $resultCardUrl = $selectedExam ? route('student.result-card', [$student, $selectedExam]) : route('student.result-card', $student);
@endphp

<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Results</span>
        <h1 class="page-title mb-1">My Marks</h1>
        <p class="text-muted mb-0">Read-only marks and result summary for your admission record.</p>
    </div>
    <a href="{{ $resultCardUrl }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-file-earmark-pdf me-1"></i>Result Card</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><x-stat-card icon="bi bi-award" label="Obtained" value="{{ number_format($summary['obtained'] ?? 0, 0) }}" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-journal-check" label="Total Marks" value="{{ number_format($summary['total'] ?? 0, 0) }}" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-percent" label="Percentage" :value="($summary['percentage'] ?? 0).'%'" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-patch-check" label="Result" :value="ucfirst($summary['result'] ?? 'pending')" /></div>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3">
        <div class="col-md-5">
            <label class="form-label" for="exam_id">Exam</label>
            <select id="exam_id" name="exam_id" class="form-select">
                <option value="">All exams</option>
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" @selected(request('exam_id') == $exam->id)>{{ $exam->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label" for="subject_id">Subject</label>
            <select id="subject_id" name="subject_id" class="form-select">
                <option value="">All subjects</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected(request('subject_id') == $subject->id)>{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
    </form>
</div>

<div class="ss-table-card rgs-table-card">
    <div class="table-responsive">
        <table class="table ss-table rgs-table align-middle">
            <thead><tr><th>Exam</th><th>Subject</th><th>Total</th><th>Obtained</th><th>Percentage</th><th>Grade</th><th>Result</th><th>Remarks</th></tr></thead>
            <tbody>
                @forelse($marks as $mark)
                    @php
                        $percentage = (float) $mark->total_marks > 0 ? round(((float) $mark->obtained_marks / (float) $mark->total_marks) * 100, 1) : 0;
                    @endphp
                    <tr>
                        <td data-label="Exam">{{ $mark->exam?->name ?? 'N/A' }}</td>
                        <td data-label="Subject">{{ $mark->subject?->name ?? 'N/A' }}</td>
                        <td data-label="Total">{{ $mark->total_marks ?? 0 }}</td>
                        <td data-label="Obtained"><strong>{{ $mark->obtained_marks ?? 0 }}</strong></td>
                        <td data-label="Percentage">{{ $percentage }}%</td>
                        <td data-label="Grade"><span class="ss-badge ss-badge-blue">{{ $mark->grade ?? 'N/A' }}</span></td>
                        <td data-label="Result"><x-status-badge :value="$mark->result ?? 'pending'" /></td>
                        <td data-label="Remarks">{{ $mark->remarks ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8"><x-empty-state title="No marks found" message="Marks will appear after teachers enter results." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="rgs-pagination">{{ $marks->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
