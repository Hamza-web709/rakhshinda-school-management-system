@extends('layouts.public')
@section('title', 'Features - Rakhshinda Public Secondary School')
@section('content')
<section class="ss-page-hero">
    <div class="container">
        <span class="ss-kicker">School System Features</span>
        <h1>Modern tools for a disciplined school environment</h1>
        <p>Explore the same connected management experience used across academics, attendance, results, fees, notices, and portals.</p>
    </div>
</section>
<section class="ss-section">
    <div class="container">
        <div class="row g-4">
            @foreach(['Students', 'Teachers', 'Parents', 'Classes & Sections', 'Subjects', 'Attendance', 'Exams & Marks', 'Fees', 'Notices', 'Reports', 'Settings', 'Portals'] as $feature)
                <div class="col-md-4">
                    <div class="ss-feature-card"><i class="bi bi-check2-circle"></i><div><h3>{{ $feature }}</h3><p>Connected school management workflow.</p></div></div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
