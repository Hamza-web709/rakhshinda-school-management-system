@extends('layouts.auth')
@section('title', 'Register - Rakhshinda Public Secondary School')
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
            <span class="ss-kicker text-info">Portal Registration</span>
            <h1>Accounts are created by the school office</h1>
            <p>Please contact administration for student, parent, teacher, or staff portal access.</p>
        </div>
    </aside>
    <section class="ss-auth-form-panel">
        <div class="ss-auth-card">
            <img src="{{ asset('assets/images/rps-logo.jpg') }}" class="ss-auth-logo" alt="Rakhshinda Public Secondary School logo">
            <h2>Registration Managed by School</h2>
            <p>Portal accounts are issued after admission or staff onboarding so each user is linked to the correct school records.</p>
            <a href="{{ route('contact') }}" class="btn ss-btn-primary w-100">Contact School Office</a>
        </div>
    </section>
</section>
@endsection
