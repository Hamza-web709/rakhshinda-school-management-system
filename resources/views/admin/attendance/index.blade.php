@extends('layouts.app')
@section('title', 'Attendance')
@section('content')
<div class="ss-page-header">
    <div>
        <span class="ss-kicker">Daily Operations</span>
        <h1 class="page-title mb-1">Mark Attendance</h1>
        <p class="text-muted mb-0">Select class, section, and date to mark student attendance.</p>
    </div>
    @if(\Illuminate\Support\Facades\Route::has($prefix.'.attendance.report'))
        <a href="{{ route($prefix.'.attendance.report') }}" class="btn ss-btn-soft"><i class="bi bi-file-earmark-bar-graph me-1"></i>Attendance Report</a>
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><x-stat-card icon="bi bi-calendar2-check" label="Attendance Date" :value="\Illuminate\Support\Carbon::parse($date)->format('M d')" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-building" label="Selected Class" value="{{ $classId ? 'Loaded' : 'Pending' }}" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-grid" label="Selected Section" value="{{ $sectionId ? 'Loaded' : 'Pending' }}" /></div>
    <div class="col-md-3"><x-stat-card icon="bi bi-people" label="Students Loaded" :value="$students->count()" /></div>
</div>

<div class="ss-form-card mb-4">
    <form class="row g-3" data-class-section-filter>
        <div class="col-md-3">
            <label class="form-label" for="attendance_date">Date</label>
            <input id="attendance_date" type="date" name="attendance_date" value="{{ $date }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="class_id">Class</label>
            <select id="class_id" name="class_id" class="form-select" data-class-select>
                <option value="">Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" @selected($classId == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="section_id">Section</label>
            <select id="section_id" name="section_id" class="form-select" data-section-select>
                <option value="">Section</option>
                @php
                    $shownSectionNames = [];
                @endphp
                @foreach($sections as $section)
                    @php
                        $sectionName = $section->name ?? null;
                        $sectionClassId = $section->class_id ?? null;
                        $matchesClass = ! $classId || (string) $sectionClassId === (string) $classId;
                        $showSection = $sectionName && $matchesClass && ! in_array($sectionName, $shownSectionNames, true);

                        if ($showSection) {
                            $shownSectionNames[] = $sectionName;
                        }
                    @endphp
                    <option
                        value="{{ $section->id }}"
                        data-section-class-id="{{ $sectionClassId }}"
                        data-section-name="{{ $sectionName }}"
                        @selected($sectionId == $section->id)
                        @if(! $showSection) hidden disabled @endif
                    >{{ $sectionName }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn ss-btn-primary w-100" type="submit"><i class="bi bi-search me-1"></i>Load Students</button>
        </div>
    </form>
</div>

@if(!empty($accessDenied))
    <div class="rgs-alert-box danger mb-4">
        <i class="bi bi-shield-lock"></i>
        <span>You are not assigned to the selected class or section.</span>
    </div>
@endif

@if($students->count())
    <form method="POST" action="{{ route($prefix.'.attendance.store') }}">
        @csrf
        <input type="hidden" name="attendance_date" value="{{ $date }}">
        <input type="hidden" name="class_id" value="{{ $classId }}">
        <input type="hidden" name="section_id" value="{{ $sectionId }}">
        <div class="ss-table-card">
            <div class="ss-card-head mb-3">
                <div><span class="ss-kicker">Attendance Sheet</span><h2>Student status</h2></div>
                <div class="d-flex gap-2 flex-wrap">
                    <button class="btn rgs-btn rgs-btn-soft" type="button" data-attendance-set="present"><i class="bi bi-person-check me-1"></i>Mark All Present</button>
                    <button class="btn rgs-btn rgs-btn-soft" type="button" data-attendance-set="absent"><i class="bi bi-person-x me-1"></i>Mark All Absent</button>
                    <button class="btn rgs-btn rgs-btn-soft" type="button" data-attendance-reset><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
                    <button class="btn rgs-btn rgs-btn-primary" type="submit"><i class="bi bi-check2 me-1"></i>Save Attendance</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table ss-table align-middle">
                    <thead><tr><th>Roll</th><th>Student</th><th>Status</th><th>Remarks</th></tr></thead>
                    <tbody>
                    @foreach($students as $student)
                        @php
                            $status = $existing[$student->id]->status ?? 'present';
                        @endphp
                        <tr>
                            <td data-label="Roll">{{ $student->roll_number ?? 'N/A' }}</td>
                            <td data-label="Student">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $student->photo_url }}" class="ss-avatar" alt="{{ $student->full_name }}">
                                    <strong>{{ $student->full_name }}</strong>
                                </div>
                            </td>
                            <td data-label="Status">
                                <div class="ss-attendance-options">
                                    @foreach(['present'=>'Present','absent'=>'Absent','late'=>'Late','leave'=>'Leave'] as $value=>$label)
                                        <label>
                                            <input type="radio" name="statuses[{{ $student->id }}]" value="{{ $value }}" @checked($status === $value)>
                                            <span class="ss-attendance-{{ $value }}">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </td>
                            <td data-label="Remarks"><input name="remarks[{{ $student->id }}]" value="{{ $existing[$student->id]->remarks ?? '' }}" class="form-control form-control-sm" placeholder="Optional remarks"></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </form>
@else
    <x-empty-state title="Select a class and section" message="Students will appear here for attendance entry." />
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-attendance-set]').forEach(function (button) {
        button.addEventListener('click', function () {
            const status = button.dataset.attendanceSet;
            document.querySelectorAll('input[type="radio"][value="' + status + '"]').forEach(function (input) {
                input.checked = true;
            });
        });
    });

    document.querySelector('[data-attendance-reset]')?.addEventListener('click', function () {
        document.querySelectorAll('input[type="radio"][value="present"]').forEach(function (input) {
            input.checked = true;
        });
        document.querySelectorAll('input[name^="remarks"]').forEach(function (input) {
            input.value = '';
        });
    });
});
</script>
@endpush
