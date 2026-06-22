@extends('layouts.app')

@section('title', 'Child Result')

@push('styles')
<link href="{{ asset('assets/css/parent-panel.css') }}" rel="stylesheet">
@endpush

@section('content')
@php
    $summary = $resultSummary ?? ['subjects' => 0, 'total' => 0, 'obtained' => 0, 'percentage' => 0, 'result' => 'pending'];
    $cardExam = $selectedExam ?? $resultCardExam ?? null;
    $resultCardUrl = $cardExam ? route('parent.result-card', [$student, $cardExam]) : route('parent.result-card', $student);
@endphp

<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Academic Result</span>
        <h1 class="page-title mb-1">{{ $student->full_name ?? 'Child' }} Result</h1>
        <p class="text-muted mb-0">Marks and result card access for this linked child only.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('parent.dashboard', ['student_id' => $student->id]) }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
        <a href="{{ $resultCardUrl }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-file-earmark-pdf me-1"></i>Result Card</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><x-stat-card icon="bi bi-journal-check" label="Subjects" :value="$summary['subjects'] ?? 0" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-award" label="Obtained" value="{{ number_format($summary['obtained'] ?? 0, 0) }}" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-bar-chart" label="Total Marks" value="{{ number_format($summary['total'] ?? 0, 0) }}" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-percent" label="Percentage" :value="($summary['percentage'] ?? 0).'%'"/></div>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3 align-items-end">
        <div class="col-md-9">
            <label class="form-label" for="exam_id">Exam</label>
            <select id="exam_id" name="exam_id" class="form-select">
                <option value="">All exams</option>
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}" @selected(request('exam_id') == $exam->id)>
                        {{ $exam->name }}{{ $exam->exam_date ? ' - '.$exam->exam_date->format('M d, Y') : '' }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn rgs-btn rgs-btn-primary flex-fill" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
            <a href="{{ route('parent.child.result', $student) }}" class="btn rgs-btn rgs-btn-soft">Reset</a>
        </div>
    </form>
</div>

<div class="row g-4">
    <div class="col-xl-4">
        <div class="ss-panel-card h-100">
            <div class="ss-card-head">
                <div><span class="ss-kicker">Summary</span><h2>{{ $selectedExam?->name ?? 'Selected Result' }}</h2></div>
                <x-status-badge :value="$summary['result'] ?? 'pending'" />
            </div>
            <div class="rgs-parent-result">
                <div class="ss-progress-ring" style="--value: {{ min(100, max(0, (float) ($summary['percentage'] ?? 0))) }};">
                    <b>{{ $summary['percentage'] ?? 0 }}%</b>
                    <small>Score</small>
                </div>
                <div class="rgs-info-list flex-fill">
                    <div><span>Marks</span><strong>{{ number_format($summary['obtained'] ?? 0, 0) }}/{{ number_format($summary['total'] ?? 0, 0) }}</strong></div>
                    <div><span>Subjects</span><strong>{{ $summary['subjects'] ?? 0 }}</strong></div>
                    <div><span>Result</span><strong>{{ ucfirst($summary['result'] ?? 'pending') }}</strong></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="ss-table-card rgs-table-card h-100">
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
                                <td data-label="Total">{{ number_format($mark->total_marks, 0) }}</td>
                                <td data-label="Obtained"><strong>{{ number_format($mark->obtained_marks, 0) }}</strong></td>
                                <td data-label="Percentage">{{ $percentage }}%</td>
                                <td data-label="Grade"><span class="ss-badge ss-badge-info">{{ $mark->grade ?? 'N/A' }}</span></td>
                                <td data-label="Result"><x-status-badge :value="$mark->result ?? 'pending'" /></td>
                                <td data-label="Remarks">{{ $mark->remarks ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8"><x-empty-state title="No marks found" message="Marks will appear after teachers publish exam entries." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="rgs-pagination">{{ $marks->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>
@endsection
