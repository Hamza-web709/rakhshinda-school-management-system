<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rakhshinda Public Secondary School')</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/rps-logo.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/sidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/admin-dashboard.css') }}" rel="stylesheet">
    
    @stack('styles')
</head>
<body class="ss-admin-body role-{{ match(auth()->user()->role?->slug) { 'teacher' => 'teacher', 'student' => 'student', 'parent' => 'parent', default => 'admin' } }}">
@php
    $role = auth()->user()->role?->slug;
    $prefix = match($role) {
        'admin' => 'admin',
        'teacher' => 'teacher',
        'student' => 'student',
        'parent' => 'parent',
        default => 'admin',
    };
    $menus = [
        'admin' => [
            ['Overview', [['admin.dashboard', 'Dashboard', 'bi-speedometer2'], ['admin.reports.index', 'Reports', 'bi-file-earmark-bar-graph']]],
            ['People', [['admin.students.index', 'Students', 'bi-mortarboard'], ['admin.students.import.index', 'Bulk Import', 'bi-upload'], ['admin.students.photos.import.index', 'Bulk Photos', 'bi-card-image'], ['admin.teachers.index', 'Teachers', 'bi-person-workspace'], ['admin.parents.index', 'Parents', 'bi-people'], ['admin.admissions.index', 'Admissions', 'bi-person-plus']]],
            ['Academics', [['admin.classes.index', 'Classes & Sections', 'bi-building'], ['admin.subjects.index', 'Subjects', 'bi-journal-bookmark'], ['admin.attendance.index', 'Attendance', 'bi-calendar-check'], ['admin.exams.index', 'Exams', 'bi-award'], ['admin.results.index', 'Results', 'bi-bar-chart-line'], ['admin.timetable.index', 'Timetable', 'bi-calendar3']]],
            ['Operations', [['admin.fees.index', 'Fees', 'bi-cash-coin'], ['admin.notices.index', 'Notices', 'bi-megaphone'], ['admin.leaves.index', 'Leave Requests', 'bi-calendar2-week'], ['admin.settings.index', 'Settings', 'bi-gear']]],
        ],
        'teacher' => [
            ['Classroom', [['teacher.dashboard', 'Dashboard', 'bi-speedometer2'], ['teacher.classes', 'My Classes', 'bi-building'], ['teacher.subjects', 'My Subjects', 'bi-journal-bookmark'], ['teacher.students', 'Students', 'bi-mortarboard']]],
            ['Teaching Tools', [['teacher.attendance.index', 'Mark Attendance', 'bi-calendar-check'], ['teacher.marks.index', 'Add Marks', 'bi-pencil-square'], ['teacher.notices.index', 'Notices', 'bi-megaphone'], ['teacher.leaves.index', 'Leave Requests', 'bi-calendar2-week']]],
        ],
        'student' => [
            ['Learning', [['student.dashboard', 'Dashboard', 'bi-speedometer2'], ['student.profile', 'My Profile', 'bi-person-badge'], ['student.attendance', 'Attendance', 'bi-calendar-check'], ['student.marks', 'Marks', 'bi-award']]],
            ['School Life', [['student.fees', 'Fees', 'bi-cash-coin'], ['student.notices', 'Notices', 'bi-megaphone'], ['student.leaves.index', 'Leave Request', 'bi-calendar-plus']]],
        ],
        'parent' => [
            ['Monitoring', [['parent.dashboard', 'Dashboard', 'bi-speedometer2'], ['parent.notices', 'Notices', 'bi-megaphone'], ['parent.leaves.index', 'Leave Requests', 'bi-calendar2-week']]],
        ],
    ];
@endphp
<div class="ss-app-shell">
    @include('partials.admin-sidebar')
    <div class="ss-sidebar-overlay" data-sidebar-overlay></div>
    <main class="ss-main">
        @include('partials.admin-topbar')
        <section class="ss-content page-fade">
            @include('partials.flash-messages')
            @yield('content')
        </section>
    </main>
</div>
@include('partials.ui-feedback')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="{{ asset('assets/js/sidebar.js') }}" defer></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script>window.AOS && AOS.init({ once: true, duration: 520, offset: 70 });</script>
@stack('scripts')


</body>
</html>
