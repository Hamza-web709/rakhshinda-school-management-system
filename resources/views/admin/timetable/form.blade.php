@extends('layouts.app')

@section('title', $title)

@section('content')
@php
    $startTime = old('start_time', $timetable->start_time ? \Illuminate\Support\Carbon::parse($timetable->start_time)->format('H:i') : '');
    $endTime = old('end_time', $timetable->end_time ? \Illuminate\Support\Carbon::parse($timetable->end_time)->format('H:i') : '');
@endphp

<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Academic Schedule</span>
        <h1 class="page-title mb-1">{{ $title }}</h1>
        <p class="text-muted mb-0">Set a class period with a valid start and end time.</p>
    </div>
    <a href="{{ route('admin.timetable.index') }}" class="btn rgs-btn rgs-btn-soft"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="ss-form-card rgs-form-card">
    <form method="POST" action="{{ $action }}" class="row g-3" data-class-section-filter>
        @csrf
        @if(strtoupper($method) !== 'POST')
            @method($method)
        @endif

        <div class="col-md-4">
            <label class="form-label required" for="class_id">Class</label>
            <select id="class_id" name="class_id" class="form-select @error('class_id') is-invalid @enderror" data-class-select required>
                <option value="">Select class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected(old('class_id', $timetable->class_id) == $class->id)>{{ $class->name }}</option>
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
                        @selected(old('section_id', $timetable->section_id) == $section->id)
                    >{{ $section->class?->name }} - Section {{ $section->name }}</option>
                @endforeach
            </select>
            @error('section_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="subject_id">Subject</label>
            <select id="subject_id" name="subject_id" class="form-select @error('subject_id') is-invalid @enderror" required>
                <option value="">Select subject</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" @selected(old('subject_id', $timetable->subject_id) == $subject->id)>{{ $subject->name }}</option>
                @endforeach
            </select>
            @error('subject_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label" for="teacher_id">Teacher Optional</label>
            <select id="teacher_id" name="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror">
                <option value="">Select teacher</option>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" @selected(old('teacher_id', $timetable->teacher_id) == $teacher->id)>{{ $teacher->full_name }}</option>
                @endforeach
            </select>
            @error('teacher_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="day_of_week">Day</label>
            <select id="day_of_week" name="day_of_week" class="form-select @error('day_of_week') is-invalid @enderror" required>
                @foreach($days as $value => $label)
                    <option value="{{ $value }}" @selected(old('day_of_week', $timetable->day_of_week ?? 'monday') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('day_of_week')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-2">
            <label class="form-label required" for="start_time">Start Time</label>
            <input id="start_time" type="time" name="start_time" value="{{ $startTime }}" class="form-control @error('start_time') is-invalid @enderror" required>
            @error('start_time')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-2">
            <label class="form-label required" for="end_time">End Time</label>
            <input id="end_time" type="time" name="end_time" value="{{ $endTime }}" class="form-control @error('end_time') is-invalid @enderror" required>
            @error('end_time')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label" for="room">Room</label>
            <input id="room" name="room" value="{{ old('room', $timetable->room) }}" class="form-control @error('room') is-invalid @enderror" placeholder="Room 1, Lab, Hall">
            @error('room')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label required" for="status">Status</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="active" @selected(old('status', $timetable->status ?? 'active') === 'active')>Active</option>
                <option value="inactive" @selected(old('status', $timetable->status ?? 'active') === 'inactive')>Inactive</option>
            </select>
            @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="col-12">
            <div class="ss-form-actions">
                <a href="{{ route('admin.timetable.index') }}" class="btn rgs-btn rgs-btn-soft">Cancel</a>
                <button class="btn rgs-btn rgs-btn-primary" type="submit"><i class="bi bi-check2 me-1"></i>Save Period</button>
            </div>
        </div>
    </form>
</div>
@endsection
