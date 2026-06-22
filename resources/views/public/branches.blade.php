@extends('layouts.public')

@section('title', 'Branches | Rakhshinda Group of School')

@section('content')

@php
    $branches = [
        [
            'name' => 'Campus I / Main Branch',
            'label' => 'Campus I',
            'address' => 'Orangi Town, Sector 13/D Campus',
            'description' => 'Rakhshanda Public High School is the main campus and the foundation of Rakhshinda’s educational legacy.',
            'map' => 'https://www.google.com/maps/dir/24.9473859,67.0107154/Rakhshanda+Public+High+School,+Sector+13-C,+Orangi+Town,+Sector+13+D+Orangi+Town,+Karachi,+74200,+Pakistan/@24.9492269,67.00148,16z/data=!3m1!4b1!4m9!4m8!1m1!4e1!1m5!1m1!1s0x3eb3401c3069d8cf:0x7a3f0c2a28e12cb4!2m2!1d67.0024378!2d24.9508032?entry=ttu&g_ep=EgoyMDI2MDYwMy4xIKXMDSoASAFQAw%3D%3D',
            'image' => 'assets/images/campus-1.jpg',
            'width' => 1000,
            'height' => 1400,
        ],
        [
            'name' => 'Campus II',
            'label' => 'Campus II',
            'address' => 'Orangi Town, Gulshan-e-Bihar Campus',
                    'description' => 'A supportive learning branch where students build strong basics, good manners, and a positive school routine.',
            'map' => 'https://www.google.com/maps?q=24.977500,66.991667',
            'image' => 'assets/images/campus-2.jpg',
            'width' => 382,
            'height' => 510,
        ],
        [
            'name' => 'Campus III',
            'label' => 'Campus III',
            'address' => 'North Karachi, Sector 7D/2 Campus',
            'description' => 'A campus built around classroom discipline, student confidence, parent trust and steady academic development.',
            'map' => 'https://www.google.com/maps/search/?api=1&query=L-S-6%20ST-1%20Sector%207D%2F2%20Near%20Masjid%20Sidiq-e-Akbar%20North%20Karachi%20Karachi%20Pakistan',
            'image' => 'assets/images/campus-3.jpeg',
            'width' => 720,
            'height' => 745,
        ],
    ];
@endphp

<section class="rgs-branches-hero">
    <div class="rgs-branches-hero-bg">
        <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Rakhshinda Group of School Branches">
    </div>

    <div class="rgs-branches-hero-overlay"></div>
    <div class="rgs-branches-hero-pattern"></div>

    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7" data-aos="fade-up">
                <div class="rgs-about-breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <i class="bi bi-chevron-right"></i>
                    <span>Branches</span>
                </div>

                <span class="rgs-kicker rgs-kicker-light">Our Campuses</span>

                <h1>
                    Three branches.
                    <span>One educational vision.</span>
                </h1>

                <p>
                    Rakhshinda Group of School operates through multiple branches with
                    the same commitment to discipline, education, character building,
                    parent trust and student progress.
                </p>

                <div class="rgs-branches-hero-actions">
                    <a href="#branchList" class="rgs-btn rgs-btn-gold">
                        <span>Explore Branches</span>
                        <i class="bi bi-arrow-down"></i>
                    </a>

                    <a href="{{ route('contact') }}" class="rgs-btn rgs-btn-outline">
                        <span>Contact School</span>
                        <i class="bi bi-telephone"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="rgs-branches-hero-card">
                    <div class="rgs-branches-hero-card-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>

                    <span>Branch Network</span>
                    <strong>3 Campuses</strong>
                    <p>
                        Select your nearest campus and open its location directly in Google Maps.
                    </p>

                    <div class="rgs-branch-dot-list">
                        <span>Campus I</span>
                        <span>Campus II</span>
                        <span>Campus III</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="branchList" class="rgs-branches-list-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Branch Locations</span>
            <h2 class="rgs-section-title">Choose your nearest campus.</h2>
            <p class="rgs-section-text">
                Each campus follows the same educational values: disciplined learning,
                academic focus, parent communication and student confidence.
            </p>
        </div>

        <div class="rgs-branch-grid">
            @foreach($branches as $index => $branch)
                <article class="rgs-branch-card" data-aos="fade-up" data-aos-delay="{{ $index * 80 }}">
                    <div class="rgs-branch-image">
                        <img src="{{ asset($branch['image']) }}" alt="{{ $branch['name'] }}" width="{{ $branch['width'] }}" height="{{ $branch['height'] }}" loading="lazy" decoding="async">
                        <div class="rgs-branch-image-overlay"></div>

                        <div class="rgs-branch-number">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>

                        <div class="rgs-branch-label">
                            {{ $branch['label'] }}
                        </div>
                    </div>

                    <div class="rgs-branch-content">
                        <h3>{{ $branch['name'] }}</h3>
                        @if(!empty($branch['school']))
                            <span class="rgs-branch-school">{{ $branch['school'] }}</span>
                        @endif
                        <p>{{ $branch['description'] }}</p>

                        <div class="rgs-branch-info">
                            <div>
                                <i class="bi bi-geo-alt"></i>
                                <span>{{ $branch['address'] }}</span>
                            </div>
                        </div>

                        <div class="rgs-branch-actions">
                            <a href="{{ $branch['map'] }}" target="_blank" class="rgs-map-btn {{ $branch['map'] === '#' ? 'disabled' : '' }}">
                                <i class="bi bi-map-fill"></i>
                                <span>Open Google Maps</span>
                            </a>

                            <a href="{{ route('contact') }}" class="rgs-branch-contact-btn">
                                <i class="bi bi-chat-dots"></i>
                                <span>Ask Details</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-branch-map-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="rgs-kicker">Map Access</span>
                <h2 class="rgs-section-title">
                    Every branch is easy to locate.
                </h2>
                <p class="rgs-section-text">
                    Parents can open each campus location directly through Google Maps,
                    get directions, and visit the nearest branch for admission or school details.
                </p>

                <div class="rgs-map-feature-list">
                    <div>
                        <i class="bi bi-compass"></i>
                        <span>Open directions instantly</span>
                    </div>

                    <div>
                        <i class="bi bi-geo"></i>
                        <span>Find nearest campus easily</span>
                    </div>

                    <div>
                        <i class="bi bi-building"></i>
                        <span>Branch-wise campus information</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="rgs-map-panel">
                    <div class="rgs-map-panel-top">
                        <span></span>
                        <span></span>
                        <span></span>
                        <strong>Rakhshinda Branch Locator</strong>
                    </div>

                    <div class="rgs-map-panel-body">
                        @foreach($branches as $branch)
                            <a href="{{ $branch['map'] }}" target="_blank" class="{{ $branch['map'] === '#' ? 'disabled' : '' }}">
                                <div>
                                    <i class="bi bi-geo-alt-fill"></i>
                                    <strong>{{ $branch['label'] }}</strong>
                                </div>

                                <span>{{ $branch['address'] }}</span>

                                <em>
                                    View Map
                                    <i class="bi bi-arrow-up-right"></i>
                                </em>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-branches-values-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Same Standard</span>
            <h2 class="rgs-section-title">Every campus follows one school culture.</h2>
            <p class="rgs-section-text">
                No matter which branch a student joins, the core focus remains discipline,
                learning, confidence and parent trust.
            </p>
        </div>

        <div class="rgs-branches-values-grid">
            @foreach([
                ['Disciplined Environment', 'Students learn punctuality, respect and responsibility.', 'bi-shield-check'],
                ['Academic Planning', 'Structured classes, regular assessment and teacher guidance.', 'bi-journal-check'],
                ['Parent Communication', 'Clear updates through school office and digital portal.', 'bi-people'],
                ['Student Confidence', 'Activities, classroom learning and character building.', 'bi-stars'],
            ] as [$title, $text, $icon])
                <div class="rgs-branch-value-card" data-aos="fade-up">
                    <i class="bi {{ $icon }}"></i>
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-branches-cta-section">
    <div class="container">
        <div class="rgs-branches-cta-box" data-aos="fade-up">
            <div>
                <span class="rgs-kicker rgs-kicker-light">Visit a Campus</span>
                <h2>Find the nearest Rakhshinda branch.</h2>
                <p>
                    Open the Google Maps location, visit the school office, and learn about
                    admission process, classes, required documents and branch details.
                </p>
            </div>

            <div class="rgs-branches-cta-actions">
                <a href="{{ $branches[0]['map'] }}" target="_blank" class="rgs-btn rgs-btn-gold">
                    <span>Main Branch Map</span>
                    <i class="bi bi-map-fill"></i>
                </a>

                <a href="{{ route('admissions') }}" class="rgs-btn rgs-btn-outline">
                    <span>Admission Details</span>
                    <i class="bi bi-send-check"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
