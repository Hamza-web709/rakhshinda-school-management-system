@extends('layouts.app')

@section('title', 'Timetable')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Academic Schedule</span>
        <h1 class="page-title mb-1">Weekly Timetable</h1>
        <p class="text-muted mb-0">Manage periods by class, section, subject, teacher, day, time, and room.</p>
    </div>
    <a href="{{ route('admin.timetable.create') }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Period</a>
</div>

<div class="ss-form-card rgs-form-card mb-4">
    <form class="row g-3" data-class-section-filter>
        <div class="col-md-4">
            <label class="form-label" for="class_id">Class</label>
            <select id="class_id" name="class_id" class="form-select" data-class-select>
                <option value="">All classes</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="section_id">Section</label>
            <select id="section_id" name="section_id" class="form-select" data-section-select>
                <option value="">All sections</option>
                @foreach($sections as $section)
                    <option
                        value="{{ $section->id }}"
                        data-section-class-id="{{ $section->class_id }}"
                        data-section-name="{{ $section->name }}"
                        @selected(request('section_id') == $section->id)
                    >Section {{ $section->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="day">Day</label>
            <select id="day" name="day" class="form-select">
                <option value="">All days</option>
                @foreach($days as $value => $label)
                    <option value="{{ $value }}" @selected(request('day') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button class="btn rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
    </form>
</div>

<div class="ss-timetable-grid rgs-timetable-grid">
    @foreach($days as $dayValue => $dayLabel)
        <div class="ss-timetable-day rgs-panel">
            <div class="rgs-panel-head mb-2">
                <div>
                    <h2>{{ $dayLabel }}</h2>
                    <p>{{ ($periodsByDay[$dayValue] ?? collect())->count() }} period(s)</p>
                </div>
            </div>

            @forelse(($periodsByDay[$dayValue] ?? collect()) as $period)
                <div class="ss-period-card rgs-period-card">
                    <div class="d-flex justify-content-between gap-2">
                        <strong>{{ $period->subject?->name ?? 'Subject' }}</strong>
                        <x-status-badge :value="$period->status" />
                    </div>
                    <span>
                        {{ \Illuminate\Support\Carbon::parse($period->start_time)->format('h:i A') }}
                        -
                        {{ \Illuminate\Support\Carbon::parse($period->end_time)->format('h:i A') }}
                    </span>
                    <small>
                        {{ $period->class?->name ?? 'Class' }}
                        @if($period->section) - Section {{ $period->section->name }} @endif
                        @if($period->teacher) | {{ $period->teacher->full_name }} @endif
                        @if($period->room) | {{ $period->room }} @endif
                    </small>
                    <div class="rgs-actions mt-2">
                        <a href="{{ route('admin.timetable.edit', $period) }}" class="btn ss-icon-btn" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.timetable.destroy', $period) }}" data-confirm-delete="true">
                            @csrf
                            @method('DELETE')
                            <button class="btn ss-icon-btn text-danger" type="submit" title="Delete"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rgs-empty">No periods scheduled.</div>
            @endforelse
        </div>
    @endforeach
</div>
@endsection
