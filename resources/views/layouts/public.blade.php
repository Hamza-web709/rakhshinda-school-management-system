<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rakhshinda Group of School')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Merriweather:wght@400;700;900&family=Playfair+Display:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/header.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/footer.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/home.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/about.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/branches.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/academics.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/admissions.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/facilities.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/gallery.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/events.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/staff.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/contact.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/login.css') }}" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('assets/images/rps-logo.png') }}" type="image/x-icon">
    @stack('styles')
</head>
<body class="ss-public-body">
@include('partials.public-navbar')
<main class="ss-public-main page-fade">
    @yield('content')
</main>
@include('partials.public-footer')
@include('partials.ui-feedback')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script>window.AOS && AOS.init({ once: true, duration: 620, offset: 80 });</script>
@stack('scripts')
</body>
</html>
