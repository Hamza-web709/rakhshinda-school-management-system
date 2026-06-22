@extends('layouts.auth')
@section('title', 'Forgot Password - Rakhshinda Public Secondary School')
@section('content')
<section class="ss-auth-grid ss-auth-grid-simple">
    <aside class="ss-auth-brand-panel">
        <a class="ss-brand ss-auth-brand" href="{{ route('home') }}">
            <img src="{{ asset('assets/images/rps-logo.jpg') }}" alt="Rakhshinda Public Secondary School logo">
            <span>
                <strong>Rakhshinda Public</strong>
                <small>Secondary School</small>
            </span>
        </a>
        <div class="ss-auth-copy">
            <span class="ss-kicker text-info">Account Support</span>
            <h1>Need help accessing your school portal?</h1>
            <p>The school office can help reset portal credentials for admins, teachers, students, and parents.</p>
        </div>
    </aside>
    <section class="ss-auth-form-panel">
        <div class="ss-auth-card">
            <img src="{{ asset('assets/images/rps-logo.jpg') }}" class="ss-auth-logo" alt="Rakhshinda Public Secondary School logo">
            <h2>Forgot Password</h2>
            <p>Password reset mail transport is ready to be connected. For the seeded demo, use password for every account.</p>
            <a href="{{ route('login') }}" class="btn ss-btn-primary w-100"><i class="bi bi-arrow-left me-2"></i>Back to login</a>
        </div>
    </section>
</section>
@endsection
