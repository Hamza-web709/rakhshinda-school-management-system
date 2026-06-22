@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="ss-page-header rgs-page-header">
    <div>
        <span class="ss-kicker">Export Center</span>
        <h1 class="page-title mb-1">Reports</h1>
        <p class="text-muted mb-0">Generate PDF-ready academic, attendance, fee, and people reports.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6 col-xl-4">
        <div class="ss-report-card rgs-form-card h-100">
            <div class="ss-card-icon"><i class="bi bi-mortarboard"></i></div>
            <h2>Students Report</h2>
            <p>Class-wise student list and admission details.</p>
            <span class="ss-badge ss-badge-blue">{{ $students }}</span>
            <form action="{{ route('admin.reports.students') }}" class="row g-2 mt-3">
                @if($branches->isNotEmpty())
                    <div class="col-12">
                        <select name="school_branch_id" class="form-select form-select-sm">
                            <option value="">All branches</option>
                            @foreach($branches as $id => $name)<option value="{{ $id }}">{{ $name }}</option>@endforeach
                        </select>
                    </div>
                @endif
                <div class="col-6">
                    <select name="class_id" class="form-select form-select-sm">
                        <option value="">All classes</option>
                        @foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-6">
                    <select name="section_id" class="form-select form-select-sm">
                        <option value="">All sections</option>
                        @foreach($sections as $section)<option value="{{ $section->id }}">{{ $section->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-12">
                    <button class="btn btn-sm rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="ss-report-card rgs-form-card h-100">
            <div class="ss-card-icon"><i class="bi bi-calendar-check"></i></div>
            <h2>Attendance Report</h2>
            <p>Monthly attendance by class, section, student, and status.</p>
            <span class="ss-badge ss-badge-blue">{{ $attendance }}</span>
            <form action="{{ route('admin.reports.attendance') }}" class="row g-2 mt-3">
                @if($branches->isNotEmpty())
                    <div class="col-12">
                        <select name="school_branch_id" class="form-select form-select-sm">
                            <option value="">All branches</option>
                            @foreach($branches as $id => $name)<option value="{{ $id }}">{{ $name }}</option>@endforeach
                        </select>
                    </div>
                @endif
                <div class="col-6"><input type="month" name="month" class="form-control form-control-sm"></div>
                <div class="col-6">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All statuses</option>
                        @foreach(['present','absent','late','leave'] as $status)<option value="{{ $status }}">{{ ucfirst($status) }}</option>@endforeach
                    </select>
                </div>
                <div class="col-6">
                    <select name="class_id" class="form-select form-select-sm">
                        <option value="">All classes</option>
                        @foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-6">
                    <select name="section_id" class="form-select form-select-sm">
                        <option value="">All sections</option>
                        @foreach($sections as $section)<option value="{{ $section->id }}">{{ $section->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-12"><button class="btn btn-sm rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</button></div>
            </form>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="ss-report-card rgs-form-card h-100">
            <div class="ss-card-icon"><i class="bi bi-award"></i></div>
            <h2>Marks Report</h2>
            <p>Exam marks, grades, and result rows.</p>
            <span class="ss-badge ss-badge-blue">{{ $marks }}</span>
            <form action="{{ route('admin.reports.marks') }}" class="row g-2 mt-3">
                @if($branches->isNotEmpty())
                    <div class="col-12">
                        <select name="school_branch_id" class="form-select form-select-sm">
                            <option value="">All branches</option>
                            @foreach($branches as $id => $name)<option value="{{ $id }}">{{ $name }}</option>@endforeach
                        </select>
                    </div>
                @endif
                <div class="col-12">
                    <select name="exam_id" class="form-select form-select-sm">
                        <option value="">All exams</option>
                        @foreach($exams as $exam)<option value="{{ $exam->id }}">{{ $exam->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-6">
                    <select name="class_id" class="form-select form-select-sm">
                        <option value="">All classes</option>
                        @foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-6">
                    <select name="section_id" class="form-select form-select-sm">
                        <option value="">All sections</option>
                        @foreach($sections as $section)<option value="{{ $section->id }}">{{ $section->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-12"><button class="btn btn-sm rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</button></div>
            </form>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="ss-report-card rgs-form-card h-100">
            <div class="ss-card-icon"><i class="bi bi-cash-coin"></i></div>
            <h2>Fee Report</h2>
            <p>Paid, pending, partial, and overdue fee records.</p>
            <span class="ss-badge ss-badge-blue">{{ $fees }}</span>
            <form action="{{ route('admin.reports.fees') }}" class="row g-2 mt-3">
                @if($branches->isNotEmpty())
                    <div class="col-12">
                        <select name="school_branch_id" class="form-select form-select-sm">
                            <option value="">All branches</option>
                            @foreach($branches as $id => $name)<option value="{{ $id }}">{{ $name }}</option>@endforeach
                        </select>
                    </div>
                @endif
                <div class="col-6"><input type="month" name="month" class="form-control form-control-sm"></div>
                <div class="col-6">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All statuses</option>
                        @foreach(['paid','unpaid','partial','overdue'] as $status)<option value="{{ $status }}">{{ ucfirst($status) }}</option>@endforeach
                    </select>
                </div>
                <div class="col-12"><button class="btn btn-sm rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</button></div>
            </form>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="ss-report-card rgs-form-card h-100">
            <div class="ss-card-icon"><i class="bi bi-person-workspace"></i></div>
            <h2>Teachers Report</h2>
            <p>Teacher directory and assignment overview.</p>
            <span class="ss-badge ss-badge-blue">PDF</span>
            <form action="{{ route('admin.reports.teachers') }}" class="row g-2 mt-3">
                @if($branches->isNotEmpty())
                    <div class="col-12">
                        <select name="school_branch_id" class="form-select form-select-sm">
                            <option value="">All branches</option>
                            @foreach($branches as $id => $name)<option value="{{ $id }}">{{ $name }}</option>@endforeach
                        </select>
                    </div>
                @endif
                <div class="col-12">
                    <button class="btn btn-sm rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="ss-report-card rgs-form-card h-100">
            <div class="ss-card-icon"><i class="bi bi-person-vcard"></i></div>
            <h2>Student Profile PDF</h2>
            <p>Printable individual student profile.</p>
            <form class="mt-3" action="" onsubmit="event.preventDefault(); if (this.student_id.value) window.location.href='{{ url('/admin/reports/students') }}/'+this.student_id.value+'/profile';">
                <select name="student_id" class="form-select form-select-sm mb-2" required>
                    <option value="">Select student</option>
                    @foreach($studentsList as $student)<option value="{{ $student->id }}">{{ $student->full_name }}{{ $student->branch ? ' - '.$student->branch->name : '' }}</option>@endforeach
                </select>
                <button class="btn btn-sm rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-file-earmark-pdf me-1"></i>Download Profile</button>
            </form>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="ss-report-card rgs-form-card h-100">
            <div class="ss-card-icon"><i class="bi bi-file-earmark-bar-graph"></i></div>
            <h2>Result Card PDF</h2>
            <p>Printable result card for a selected student and optional exam.</p>
            <form class="row g-2 mt-3" action="" onsubmit="event.preventDefault(); if (this.student_id.value) { const exam = this.exam_id.value ? '/' + this.exam_id.value : ''; window.location.href='{{ url('/admin/reports/students') }}/'+this.student_id.value+'/result-card'+exam; }">
                <div class="col-12">
                    <select name="student_id" class="form-select form-select-sm" required>
                        <option value="">Select student</option>
                        @foreach($studentsList as $student)<option value="{{ $student->id }}">{{ $student->full_name }}{{ $student->branch ? ' - '.$student->branch->name : '' }}</option>@endforeach
                    </select>
                </div>
                <div class="col-12">
                    <select name="exam_id" class="form-select form-select-sm">
                        <option value="">Latest exam</option>
                        @foreach($exams as $exam)<option value="{{ $exam->id }}">{{ $exam->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-12"><button class="btn btn-sm rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-file-earmark-pdf me-1"></i>Download Result Card</button></div>
            </form>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="ss-report-card rgs-form-card h-100">
            <div class="ss-card-icon"><i class="bi bi-receipt"></i></div>
            <h2>Fee Receipt PDF</h2>
            <p>Download a receipt for recent fee records.</p>
            <form class="mt-3" action="" onsubmit="event.preventDefault(); if (this.fee_id.value) window.location.href='{{ url('/admin/reports/fees') }}/'+this.fee_id.value+'/receipt';">
                <select name="fee_id" class="form-select form-select-sm mb-2" required>
                    <option value="">Select fee</option>
                    @foreach($feesList as $fee)<option value="{{ $fee->id }}">{{ $fee->student?->full_name }} - {{ $fee->title }} - {{ $fee->branch?->name ?? 'No branch' }} ({{ $fee->month ?? 'No month' }})</option>@endforeach
                </select>
                <button class="btn btn-sm rgs-btn rgs-btn-primary w-100" type="submit"><i class="bi bi-file-earmark-pdf me-1"></i>Download Receipt</button>
            </form>
        </div>
    </div>
</div>
@endsection
