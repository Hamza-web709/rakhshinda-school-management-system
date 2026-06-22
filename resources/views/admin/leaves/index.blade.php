@extends('layouts.app')

@section('title', 'Leaves')

@section('content')
@php
    $isTeacher = auth()->user()->hasRole('teacher');
    $isStudent = auth()->user()->hasRole('student');
    $isParent = auth()->user()->hasRole('parent');
    $isAdminReviewer = auth()->user()->hasRole('admin');
    $pageDescription = match (true) {
        $isTeacher => 'Submit leave requests and track approval status.',
        $isStudent => 'Submit leave requests and track your approval status.',
        $isParent => 'Submit leave requests for linked students and track approval status.',
        default => 'Review, approve, and reject leave requests.',
    };
@endphp

<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Leave Requests</span>
        <h1 class="page-title mb-1">Leave Requests</h1>
        <p class="text-muted mb-0">{{ $pageDescription }}</p>
    </div>
    @if(auth()->user()->hasRole(['student','parent','teacher']))
        @php
            $createRoute = match (auth()->user()->role?->slug) {
                'teacher' => 'teacher.leaves.create',
                'student' => 'student.leaves.create',
                'parent' => 'parent.leaves.create',
                default => null,
            };
        @endphp
        @if($createRoute && \Illuminate\Support\Facades\Route::has($createRoute))
            <a href="{{ route($createRoute) }}" class="btn rgs-btn rgs-btn-primary"><i class="bi bi-plus-lg me-1"></i>Submit Leave</a>
        @endif
    @endif
</div>

@if($isAdminReviewer)
    <div class="ss-form-card rgs-form-card mb-4">
        <form class="row g-3">
            <div class="col-md-3">
                <label class="form-label" for="q">Student/User</label>
                <input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name">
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
            <div class="col-md-2">
                <label class="form-label" for="date">Date</label>
                <input id="date" type="date" name="date" value="{{ request('date') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach(['pending','approved','rejected'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
            </div>
        </form>
    </div>
@endif

<div class="ss-table-card rgs-table-card">
    <div class="table-responsive">
        <table class="table ss-table rgs-table align-middle">
            <thead>
                <tr>
                    <th>{{ $isTeacher ? 'Request Type' : 'Student' }}</th>
                    <th>Requested By</th>
                    <th>Dates</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Remarks</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaves as $leave)
                    <tr>
                        <td data-label="{{ $isTeacher ? 'Request Type' : 'Student' }}">{{ $leave->student?->full_name ?? ($isTeacher ? 'Staff Leave' : 'N/A') }}</td>
                        <td data-label="Requested By">{{ $leave->user?->name ?? 'N/A' }}</td>
                        <td data-label="Dates">{{ $leave->from_date?->format('M d') }} - {{ $leave->to_date?->format('M d, Y') }}</td>
                        <td data-label="Reason">{{ \Illuminate\Support\Str::limit($leave->reason, 80) }}</td>
                        <td data-label="Status"><x-status-badge :value="$leave->status" /></td>
                        <td data-label="Remarks">{{ $leave->remarks ?? 'N/A' }}</td>
                        <td data-label="Action" class="text-end">
                            @if($isAdminReviewer)
                                <form method="POST" action="{{ route('admin.leaves.status', $leave) }}" class="d-flex gap-2 justify-content-end flex-wrap">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm w-auto">
                                        @foreach(['approved' => 'Approve', 'rejected' => 'Reject', 'pending' => 'Pending'] as $value => $label)
                                            <option value="{{ $value }}" @selected($leave->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <input name="remarks" value="{{ $leave->remarks }}" class="form-control form-control-sm w-auto" placeholder="Remarks">
                                    <button class="btn btn-sm rgs-btn rgs-btn-primary" type="submit">Save</button>
                                </form>
                            @else
                                <span class="text-muted small">Submitted</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><x-empty-state title="No leave requests" message="Requests will appear here after submission." /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="rgs-pagination">{{ $leaves->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
