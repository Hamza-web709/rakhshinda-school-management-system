<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fee Manager')</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/rps-logo.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/sidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/admin-dashboard.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="ss-admin-body role-admin">
<div class="ss-app-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <a href="{{ route('fee-manager.dashboard') }}" class="brand-link">
                <span class="brand-logo"><img src="{{ asset('assets/images/rps-logo.png') }}" alt="Rakhshinda Group of School Logo"></span>
                <span class="brand-text">
                    <strong>Fee Manager</strong>
                    <small>Branch Finance Panel</small>
                </span>
            </a>
        </div>

        <div class="sidebar-menu-wrap">
            <nav class="sidebar-menu">
                <a href="{{ route('fee-manager.dashboard') }}" class="sidebar-link {{ request()->routeIs('fee-manager.dashboard') ? 'active' : '' }}"><i class="bi bi-grid"></i><span>Dashboard</span></a>
                <a href="{{ route('fee-manager.fees.index') }}" class="sidebar-link {{ request()->routeIs('fee-manager.fees.index', 'fee-manager.fees.show', 'fee-manager.fees.edit') ? 'active' : '' }}"><i class="bi bi-cash-stack"></i><span>Fees</span></a>
                <a href="{{ route('fee-manager.fees.create') }}" class="sidebar-link {{ request()->routeIs('fee-manager.fees.create') ? 'active' : '' }}"><i class="bi bi-plus-square"></i><span>Add Fee</span></a>
                <a href="{{ route('fee-manager.payments.index') }}" class="sidebar-link {{ request()->routeIs('fee-manager.payments.index', 'fee-manager.payments.show') ? 'active' : '' }}"><i class="bi bi-receipt"></i><span>Payments</span></a>
                <a href="{{ route('fee-manager.payments.create') }}" class="sidebar-link {{ request()->routeIs('fee-manager.payments.create') ? 'active' : '' }}"><i class="bi bi-cash-coin"></i><span>Add Payment</span></a>
                <a href="{{ route('fee-manager.reports.index') }}" class="sidebar-link {{ request()->routeIs('fee-manager.reports.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-bar-graph"></i><span>Fee Reports</span></a>
                <a href="{{ route('fee-manager.reports.paid-fees') }}" class="sidebar-link {{ request()->routeIs('fee-manager.reports.paid-fees') ? 'active' : '' }}"><i class="bi bi-check-circle"></i><span>Paid Fees</span></a>
                <a href="{{ route('fee-manager.reports.unpaid-fees') }}" class="sidebar-link {{ request()->routeIs('fee-manager.reports.unpaid-fees') ? 'active' : '' }}"><i class="bi bi-hourglass-split"></i><span>Unpaid Fees</span></a>
                <form method="POST" action="{{ route('logout') }}" class="sidebar-logout-form">
                    @csrf
                    <button type="submit" class="sidebar-link logout-btn"><i class="bi bi-box-arrow-right"></i><span>Logout</span></button>
                </form>
            </nav>
        </div>
    </aside>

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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/js/sidebar.js') }}" defer></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
