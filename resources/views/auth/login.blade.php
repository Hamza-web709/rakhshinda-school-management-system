@extends('layouts.public')

@section('title', 'Login | Rakhshinda Group of Schools')

@section('content')

<section class="rgs-login-page">
    <div class="rgs-login-bg-pattern"></div>
    <div class="rgs-login-orb rgs-login-orb-one"></div>
    <div class="rgs-login-orb rgs-login-orb-two"></div>

    <div class="container">
        <div class="rgs-login-wrap">

            <div class="rgs-login-info" data-aos="fade-right">
                <div class="rgs-login-brand">
                    <img src="{{ asset('assets/images/rps-logo.jpg') }}" alt="Rakhshinda Group of School">
                    <div>
                        <span>Rakhshinda Group of School</span>
                        <strong>Secure Portal Access</strong>
                    </div>
                </div>

                <h1>
                    Welcome back to
                    <span>your school portal.</span>
                </h1>

                <p>
                    Login to access your dashboard, attendance, results, notices, fees,
                    academic records and school updates.
                </p>

                <div class="rgs-login-benefits">
                    <div>
                        <i class="bi bi-shield-check"></i>
                        <span>Secure role-based login</span>
                    </div>

                    <div>
                        <i class="bi bi-person-lock"></i>
                        <span>Admin, Teacher, Student & Parent access</span>
                    </div>

                    <div>
                        <i class="bi bi-clipboard-data"></i>
                        <span>Attendance, marks, fees and notices</span>
                    </div>
                </div>
            </div>

            <div class="rgs-login-card" data-aos="fade-left">
                <div class="rgs-login-card-top">
                    <div class="rgs-login-card-logo">
                        <img src="{{ asset('assets/images/rps-logo.png') }}" alt="Rakhshinda Group of School">
                    </div>
                    <span class="rgs-kicker">Portal Login</span>
                    <h2>Sign in to continue</h2>
                    <p>Use your school-provided username/email and password.</p>
                </div>

                @if(session('success'))
                    <div class="rgs-auth-alert rgs-auth-alert-success">
                        <i class="bi bi-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="rgs-auth-alert rgs-auth-alert-error">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="rgs-auth-alert rgs-auth-alert-error">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="rgs-login-form">
                    @csrf

                    <div class="rgs-form-group">
                        <label for="login">Email or Username</label>
                        <div class="rgs-input-wrap">
                            <i class="bi bi-person"></i>
                            <input
                                type="text"
                                id="login"
                                name="login"
                                value="{{ old('login') }}"
                                placeholder="Enter email or username"
                                autocomplete="username"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="rgs-form-group">
                        <label for="password">Password</label>
                        <div class="rgs-input-wrap">
                            <i class="bi bi-lock"></i>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter password"
                                autocomplete="current-password"
                                required
                            >

                            <button type="button" class="rgs-password-toggle" aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="rgs-login-options">
                        <label class="rgs-remember">
                            <input type="checkbox" name="remember">
                            <span>Remember me</span>
                        </label>

                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    </div>

                    <button type="submit" class="rgs-login-submit">
                        <span>Login to Portal</span>
                        <i class="bi bi-box-arrow-in-right"></i>
                    </button>
                </form>

                <div class="rgs-login-note">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Login credentials are generated by the admin after registration.
                    </span>
                </div>

                <div class="rgs-login-role-strip">
                    <span>Admin</span>
                    <span>Teacher</span>
                    <span>Student</span>
                    <span>Parent</span>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.body.classList.add('rgs-auth-standalone');

    const toggle = document.querySelector('.rgs-password-toggle');
    const password = document.querySelector('#password');

    if (toggle && password) {
        toggle.addEventListener('click', function () {
            const isPassword = password.getAttribute('type') === 'password';
            password.setAttribute('type', isPassword ? 'text' : 'password');

            const icon = this.querySelector('i');
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        });
    }
});
</script>
@endpush
