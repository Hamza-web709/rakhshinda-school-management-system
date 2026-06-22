<header class="rgs-topbar">
    <div class="rgs-topbar-left">
        <button class="btn rgs-icon-btn d-lg-none" id="sidebarMobileToggle" type="button" data-toggle-sidebar aria-label="Open sidebar">
    <i class="bi bi-list"></i>
</button>

        <button class="btn rgs-icon-btn d-none d-lg-inline-flex"  id="sidebarDesktopToggle" type="button" data-collapse-sidebar aria-label="Collapse sidebar">
            <i class="bi bi-layout-sidebar-inset"></i>
        </button>

        <div class="rgs-topbar-title-wrap">
            <p class="rgs-topbar-kicker mb-1">Rakhshinda Group of School</p>
            <h1 class="rgs-topbar-title mb-0">@yield('title', 'Dashboard')</h1>
        </div>
    </div>

    <div class="rgs-topbar-actions">
        <form class="rgs-topbar-search d-none d-md-flex" role="search">
            <i class="bi bi-search"></i>
            <input type="search" aria-label="Search dashboard" placeholder="Search students, classes, fees...">
        </form>

        <button class="btn rgs-icon-btn" type="button" data-theme-toggle aria-label="Toggle theme">
            <i class="bi bi-moon-stars"></i>
        </button>

        <button class="btn rgs-icon-btn position-relative" type="button" aria-label="Notifications">
            <i class="bi bi-bell"></i>
            <span class="rgs-notification-dot"></span>
        </button>

        <div class="dropdown">
            <button class="btn rgs-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="rgs-avatar rgs-avatar-sm">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </span>

                <span class="rgs-profile-meta d-none d-sm-flex">
                    <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                   <small>{{ str_replace('_', ' ', auth()->user()->role?->name ?? auth()->user()->role?->slug ?? 'User') }}</small>
                </span>
            </button>

            <div class="dropdown-menu dropdown-menu-end rgs-dropdown">
                <div class="rgs-dropdown-user">
                    <span class="rgs-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </span>
                    <div>
                        <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                        <small>{{ auth()->user()->email ?? 'admin@school.com' }}</small>
                    </div>
                </div>

                <div class="dropdown-divider"></div>

                <a class="dropdown-item" href="{{ route('profile.show') }}">
                    <i class="bi bi-person me-2"></i>
                    Profile
                </a>

                <a class="dropdown-item" href="{{ route(auth()->user()->dashboardRoute()) }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dropdown-item text-danger" type="submit">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
