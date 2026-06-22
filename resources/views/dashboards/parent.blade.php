@extends('layouts.app')

@section('title', 'Parent Dashboard')

@push('styles')
<link href="{{ asset('assets/css/parent-panel.css') }}" rel="stylesheet">
@endpush

@section('content')
@php
    $students = $students ?? collect();
    $childCards = $childCards ?? collect();
    $primaryChild = $primaryChild ?? $students->first();
    $attendance = $attendanceSummary ?? ['total' => 0, 'present' => 0, 'absent' => 0, 'late' => 0, 'leave' => 0, 'percentage' => 0];
    $fees = $feeSummary ?? ['total' => 0, 'paid' => 0, 'pending' => 0, 'primaryPending' => 0, 'overdue' => 0];
    $result = $resultSummary ?? ['exam' => null, 'subjects' => 0, 'total' => 0, 'obtained' => 0, 'percentage' => 0, 'result' => 'pending'];
    $latestMarks = $latestMarks ?? collect();
    $notices = $notices ?? collect();
    $resultCardUrl = null;

    if ($primaryChild) {
        $resultCardUrl = $result['exam'] ?? null
            ? route('parent.result-card', [$primaryChild, $result['exam']])
            : route('parent.result-card', $primaryChild);
    }
@endphp

<div class="ss-role-hero ss-parent-hero rgs-parent-hero">
    <div class="ss-role-hero-content">
        <span class="ss-kicker">Parent Portal</span>
        <h1>{{ $parent->full_name ?? auth()->user()->name ?? 'Parent' }}</h1>
        <p>Monitor linked children, attendance, fees, academic results, notices, and leave requests from a secure parent dashboard.</p>
        <div class="ss-role-hero-actions">
            @if($primaryChild)
                <a href="{{ route('parent.child.profile', $primaryChild) }}" class="btn ss-btn-role-primary"><i class="bi bi-person-badge me-2"></i>Child Profile</a>
                <a href="{{ route('parent.child.attendance', $primaryChild) }}" class="btn ss-btn-role-secondary"><i class="bi bi-calendar-check me-2"></i>Attendance</a>
            @endif
            <a href="{{ route('parent.leaves.create') }}" class="btn ss-btn-white"><i class="bi bi-calendar-plus me-2"></i>Submit Leave</a>
        </div>
    </div>
    <div class="rgs-parent-hero-card">
        @if($primaryChild)
            <img src="{{ $primaryChild->photo_url }}" alt="{{ $primaryChild->full_name }}" class="rgs-parent-photo">
            <strong>{{ $primaryChild->full_name }}</strong>
            <span>{{ $primaryChild->class?->name ?? 'Class not set' }} / {{ $primaryChild->section?->name ?? 'Section not set' }}</span>
            <div class="ss-progress-ring" style="--value: {{ min(100, max(0, (float) ($attendance['percentage'] ?? 0))) }};">
                <b>{{ $attendance['percentage'] ?? 0 }}%</b>
                <small>Attendance</small>
            </div>
            <em>{{ ucfirst($primaryChild->status ?? 'active') }} | Admission {{ $primaryChild->admission_number ?? 'N/A' }}</em>
        @else
            <div class="rgs-parent-photo rgs-parent-photo-empty"><i class="bi bi-person-hearts"></i></div>
            <strong>No Linked Child</strong>
            <span>Contact the school office to link student records to this parent account.</span>
        @endif
    </div>
</div>

@if($students->isEmpty())
    <div class="rgs-table-card">
        <x-empty-state title="No linked children" message="Your parent account is active, but no student record is linked yet. The school office can connect your child profile." />
    </div>
@else
    @if($students->count() > 1)
        <div class="ss-form-card rgs-form-card mb-4">
            <form method="GET" action="{{ route('parent.dashboard') }}" class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label" for="student_id">Selected child</label>
                    <select id="student_id" name="student_id" class="form-select">
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" @selected($primaryChild?->id === $student->id)>
                                {{ $student->full_name }} - {{ $student->class?->name ?? 'No class' }} / {{ $student->section?->name ?? 'No section' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button class="btn rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-arrow-repeat me-1"></i>Load Child</button>
                </div>
            </form>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-mortarboard" label="Children" :value="$students->count()" /></div>
        <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-graph-up" label="Attendance" :value="($attendance['percentage'] ?? 0).'%'"/></div>
        <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-person-check" label="Present" :value="$attendance['present'] ?? 0" /></div>
        <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-cash-coin" label="Pending Fees" value="{{ number_format($fees['pending'] ?? 0, 0) }}" /></div>
        <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-award" label="Latest Result" :value="ucfirst($result['result'] ?? 'pending')" /></div>
        <div class="col-md-6 col-xl-2"><x-stat-card icon="bi bi-calendar-plus" label="Leave Status" :value="ucfirst($latestLeave?->status ?? 'None')" /></div>
    </div>

    <div class="row g-4">
        <div class="col-xl-5">
            <div class="ss-panel-card h-100">
                <div class="ss-card-head">
                    <div><span class="ss-kicker">Children</span><h2>Linked Child Records</h2></div>
                    <span class="ss-badge ss-badge-info">{{ $students->count() }} linked</span>
                </div>
                <div class="rgs-parent-child-list">
                    @foreach($childCards as $card)
                        @php
                            $child = $card['student'];
                        @endphp
                        <article class="rgs-parent-child-card">
                            <img src="{{ $child->photo_url }}" alt="{{ $child->full_name }}">
                            <div>
                                <strong>{{ $child->full_name }}</strong>
                                <span>{{ $child->class?->name ?? 'No class' }} / {{ $child->section?->name ?? 'No section' }} | Roll {{ $child->roll_number ?? 'N/A' }}</span>
                                <small>Attendance {{ $card['attendancePercentage'] ?? 0 }}% | Pending fees {{ number_format($card['pendingFees'] ?? 0, 0) }}</small>
                            </div>
                            <a href="{{ route('parent.child.profile', $child) }}" class="btn btn-sm rgs-btn rgs-btn-soft">View</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="ss-panel-card h-100">
                <div class="ss-card-head">
                    <div><span class="ss-kicker">Attendance</span><h2>{{ $primaryChild?->full_name ?? 'Child' }}</h2></div>
                    <a href="{{ route('parent.child.attendance', $primaryChild) }}" class="btn btn-sm ss-btn-soft">Open</a>
                </div>
                <div class="ss-progress-stack">
                    <div><span>Attendance percentage</span><strong>{{ $attendance['percentage'] ?? 0 }}%</strong><div><em style="width: {{ min(100, max(0, (float) ($attendance['percentage'] ?? 0))) }}%"></em></div></div>
                    <div><span>Present / late</span><strong>{{ ($attendance['present'] ?? 0) + ($attendance['late'] ?? 0) }}</strong><div><em style="width: {{ min(100, max(0, (float) ($attendance['percentage'] ?? 0))) }}%"></em></div></div>
                    <div><span>Absent / leave</span><strong>{{ ($attendance['absent'] ?? 0) + ($attendance['leave'] ?? 0) }}</strong><div><em style="width: {{ min(100, (($attendance['absent'] ?? 0) + ($attendance['leave'] ?? 0)) * 12) }}%"></em></div></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3">
            <div class="ss-panel-card h-100">
                <div class="ss-card-head">
                    <div><span class="ss-kicker">Fees</span><h2>Fee Summary</h2></div>
                    <x-status-badge :value="($fees['pending'] ?? 0) > 0 ? 'pending' : 'paid'" />
                </div>
                <div class="rgs-info-list">
                    <div><span>Total assigned</span><strong>{{ number_format($fees['total'] ?? 0, 0) }}</strong></div>
                    <div><span>Paid</span><strong>{{ number_format($fees['paid'] ?? 0, 0) }}</strong></div>
                    <div><span>Pending</span><strong>{{ number_format($fees['pending'] ?? 0, 0) }}</strong></div>
                    <div><span>Overdue</span><strong>{{ number_format($fees['overdue'] ?? 0, 0) }}</strong></div>
                </div>
                <a href="{{ route('parent.child.fees', $primaryChild) }}" class="btn rgs-btn rgs-btn-primary w-100 mt-3">View Fees</a>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="ss-panel-card h-100">
                <div class="ss-card-head">
                    <div><span class="ss-kicker">Academic Result</span><h2>{{ $result['exam']?->name ?? 'Latest Result' }}</h2></div>
                    @if($resultCardUrl)
                        <a href="{{ $resultCardUrl }}" class="btn btn-sm ss-btn-soft"><i class="bi bi-file-earmark-pdf me-1"></i>Result Card</a>
                    @endif
                </div>
                <div class="rgs-parent-result">
                    <div class="ss-progress-ring" style="--value: {{ min(100, max(0, (float) ($result['percentage'] ?? 0))) }};">
                        <b>{{ $result['percentage'] ?? 0 }}%</b>
                        <small>Score</small>
                    </div>
                    <div class="rgs-info-list flex-fill">
                        <div><span>Subjects</span><strong>{{ $result['subjects'] ?? 0 }}</strong></div>
                        <div><span>Marks</span><strong>{{ number_format($result['obtained'] ?? 0, 0) }}/{{ number_format($result['total'] ?? 0, 0) }}</strong></div>
                        <div><span>Result</span><strong>{{ ucfirst($result['result'] ?? 'pending') }}</strong></div>
                    </div>
                </div>
                <a href="{{ route('parent.child.result', $primaryChild) }}" class="btn rgs-btn rgs-btn-soft w-100 mt-3">Open Result Details</a>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="ss-panel-card h-100">
                <div class="ss-card-head">
                    <div><span class="ss-kicker">Notices</span><h2>Recent Notices</h2></div>
                    <a href="{{ route('parent.notices') }}" class="btn btn-sm ss-btn-soft">Read all</a>
                </div>
                <div class="ss-feed-list">
                    @forelse($notices as $notice)
                        <div>
                            <span class="ss-feed-dot"></span>
                            <div>
                                <strong>{{ $notice->title }}</strong>
                                <small>{{ $notice->notice_date?->format('M d, Y') ?? 'No date' }} | {{ ucfirst($notice->audience ?? 'all') }}</small>
                                <p class="text-muted small mb-1">{{ \Illuminate\Support\Str::limit($notice->body ?? '', 85) }}</p>
                                <x-status-badge :value="$notice->priority ?? 'normal'" />
                            </div>
                        </div>
                    @empty
                        <x-empty-state title="No notices" message="Relevant school notices will appear here." />
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-xl-3">
            <div class="ss-panel-card h-100">
                <div class="ss-card-head">
                    <div><span class="ss-kicker">Actions</span><h2>Quick Links</h2></div>
                </div>
                <div class="d-grid gap-2">
                    <a class="ss-action-card" href="{{ route('parent.child.profile', $primaryChild) }}"><span><i class="bi bi-person-badge"></i>Profile</span><i class="bi bi-arrow-right"></i></a>
                    <a class="ss-action-card" href="{{ route('parent.child.attendance', $primaryChild) }}"><span><i class="bi bi-calendar-check"></i>Attendance</span><i class="bi bi-arrow-right"></i></a>
                    <a class="ss-action-card" href="{{ route('parent.child.fees', $primaryChild) }}"><span><i class="bi bi-cash-coin"></i>Fees</span><i class="bi bi-arrow-right"></i></a>
                    <a class="ss-action-card" href="{{ route('parent.child.result', $primaryChild) }}"><span><i class="bi bi-award"></i>Result</span><i class="bi bi-arrow-right"></i></a>
                    <a class="ss-action-card" href="{{ route('parent.notices') }}"><span><i class="bi bi-megaphone"></i>Notices</span><i class="bi bi-arrow-right"></i></a>
                    <a class="ss-action-card" href="{{ route('parent.leaves.create') }}"><span><i class="bi bi-calendar-plus"></i>Submit Leave</span><i class="bi bi-arrow-right"></i></a>
                </div>
                @if($latestLeave)
                    <div class="rgs-mobile-card mt-3">
                        <span class="text-muted small d-block">Latest leave</span>
                        <strong>{{ $latestLeave->student?->full_name ?? 'Child' }}</strong>
                        <div class="mt-2"><x-status-badge :value="$latestLeave->status" /></div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif
@endsection
