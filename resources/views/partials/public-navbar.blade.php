<header class="rgs-header">
        <nav class="rgs-navbar">
            <div class="rgs-nav-container">

                <!-- Brand / Logo -->
                <a href="{{ route('home') ?? '#' }}" class="rgs-brand">
                    <div class="rgs-logo-wrap">
                        <img src="{{ asset('assets/images/rps-logo.png') }}" alt="Rakhshinda Group of School Logo"
                            class="rgs-logo">
                    </div>

                    <div class="rgs-brand-text">
                        <span class="rgs-brand-title">Rakhshinda</span>
                        <span class="rgs-brand-subtitle">Group of School</span>
                    </div>
                </a>

                <!-- Mobile Toggle -->
                <button class="rgs-menu-toggle" id="rgsMenuToggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="rgsNavMenu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <!-- Navigation Links -->
                <div class="rgs-nav-menu" id="rgsNavMenu">
                    <ul class="rgs-nav-links">
                        <li><a href="{{ route('home') }}"
                                class="rgs-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                        <li><a href="{{ route('about') }}"
                                class="rgs-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
                        <li><a href="{{ route('branches') }}"
                                class="rgs-nav-link {{ request()->routeIs('branches') ? 'active' : '' }}">Branches</a>
                        </li>
                        <li><a href="{{ route('academics') }}"
                                class="rgs-nav-link {{ request()->routeIs('academics') ? 'active' : '' }}">Academics</a>
                        </li>
                        <li><a href="{{ route('admissions') }}"
                                class="rgs-nav-link {{ request()->routeIs('admissions') ? 'active' : '' }}">Admissions</a>
                        </li>
                        <li><a href="{{ route('gallery') }}"
                                class="rgs-nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}">Gallery</a>
                        </li>
                        <li><a href="{{ route('contact') }}"
                                class="rgs-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                        </li>
                    </ul>

                    <div class="rgs-nav-actions">
                        <a href="{{ route('login') ?? '#' }}" class="rgs-login-btn">
                            <span>Portal Login</span>
                        </a>
                    </div>
                </div>

            </div>
        </nav>
    </header>
