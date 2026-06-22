@extends('layouts.public')

@section('title', 'About Us | Rakhshinda Group of School')

@section('content')

<section class="rgs-about-hero">
    <div class="rgs-about-hero-bg">
        <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Rakhshinda Group of School">
    </div>

    <div class="rgs-about-hero-overlay"></div>
    <div class="rgs-about-hero-pattern"></div>

    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7" data-aos="fade-up">
                <div class="rgs-about-breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <i class="bi bi-chevron-right"></i>
                    <span>About Us</span>
                </div>

                <span class="rgs-kicker rgs-kicker-light">About Rakhshinda</span>

                <h1>
                    A school built on
                    <span>discipline, values and progress.</span>
                </h1>

                <p>
                    Rakhshinda Group of School is committed to quality education,
                    character building, academic discipline, and a learning environment
                    where students grow with confidence and purpose.
                </p>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="rgs-about-identity-card">
                    <img src="{{ asset('assets/images/rps-logo.png') }}" alt="Rakhshinda logo">

                    <div>
                        <span>Established Legacy</span>
                        <strong>Since 1981</strong>
                        <p>Serving families with discipline, education and trust.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-about-intro">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="rgs-about-photo-stack">
                    <div class="rgs-about-main-photo">
                        <img src="{{ asset('assets/images/campus-1.jpg') }}" alt="Rakhshinda School Campus">
                    </div>

                    <div class="rgs-about-floating-year">
                        <span>Since</span>
                        <strong>1981</strong>
                    </div>

                    <div class="rgs-about-floating-badge">
                        <i class="bi bi-shield-check"></i>
                        <span>Disciplined Learning Environment</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <span class="rgs-kicker">Our Story</span>

                <h2 class="rgs-section-title">
                    Education that shapes students beyond textbooks.
                </h2>

                <p class="rgs-section-text">
                    At Rakhshinda Group of School, education is not only about completing
                    books or preparing for exams. Our focus is to build students who are
                    disciplined, confident, respectful, responsible, and ready to face the
                    future with strong academic and moral foundations.
                </p>

                <p class="rgs-section-text mt-3">
                    With multiple branches and a modern school management vision, Rakhshinda
                    continues to serve families by combining traditional educational values
                    with digital academic support.
                </p>

                <div class="rgs-about-highlights">
                    <div>
                        <strong>4</strong>
                        <span>School Branches</span>
                    </div>

                    <div>
                        <strong>4</strong>
                        <span>Role-Based Portals</span>
                    </div>

                    <div>
                        <strong>1981</strong>
                        <span>Educational Legacy</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-mission-section">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="rgs-mission-card rgs-mission-card-dark">
                    <span class="rgs-kicker rgs-kicker-light">Our Mission</span>
                    <h2>To build confident, disciplined and capable students.</h2>
                    <p>
                        Our mission is to provide quality education with discipline,
                        values, academic planning, and regular guidance so every student
                        can grow with confidence and responsibility.
                    </p>

                    <div class="rgs-mission-icon">
                        <i class="bi bi-bullseye"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="rgs-mission-card rgs-mission-card-light">
                    <span class="rgs-kicker">Our Vision</span>
                    <h2>To prepare students for a better tomorrow.</h2>
                    <p>
                        Our vision is to become a trusted educational group where academic
                        progress, character building, parent confidence, and modern school
                        systems work together.
                    </p>

                    <div class="rgs-mission-icon">
                        <i class="bi bi-eye"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-values-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Core Values</span>
            <h2 class="rgs-section-title">The principles behind our school culture.</h2>
            <p class="rgs-section-text">
                These values shape our classrooms, student behavior, academic system,
                and relationship with parents.
            </p>
        </div>

        <div class="rgs-values-grid">
            @foreach([
                ['Discipline', 'Students learn punctuality, respect, manners and responsibility.', 'bi-shield-check'],
                ['Academic Excellence', 'Focused learning, assessment and teacher support for steady progress.', 'bi-mortarboard'],
                ['Character Building', 'We help students develop confidence, honesty and positive behavior.', 'bi-stars'],
                ['Parent Trust', 'Clear communication and digital records keep families connected.', 'bi-people'],
                ['Confidence', 'Activities and classroom participation help students express themselves.', 'bi-megaphone'],
                ['Future Readiness', 'Modern school systems prepare students for academic and personal growth.', 'bi-rocket-takeoff'],
            ] as [$title, $text, $icon])
                <div class="rgs-value-card" data-aos="fade-up">
                    <i class="bi {{ $icon }}"></i>
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-timeline-section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="rgs-timeline-title">
                    <span class="rgs-kicker rgs-kicker-light">Our Journey</span>
                    <h2 class="rgs-section-title text-white">A legacy moving toward a digital future.</h2>
                    <p class="rgs-section-text rgs-text-light">
                        Rakhshinda continues to grow with the same educational values,
                        now supported by modern systems and organized school management.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="rgs-timeline-list">
                    @foreach([
                        ['1981', 'Foundation of educational service with discipline and trust.'],
                        ['Growth', 'Expansion of school branches and student learning environment.'],
                        ['Modern System', 'Digital portals for admin, teachers, students and parents.'],
                        ['Future', 'A connected school experience focused on progress and transparency.'],
                    ] as [$year, $text])
                        <div class="rgs-timeline-item" data-aos="fade-up">
                            <strong>{{ $year }}</strong>
                            <p>{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-principal-message-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="rgs-principal-portrait">
                    <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Principal Message">
                    <div>
                        <span>Principal Desk</span>
                        <strong>Quality education with discipline.</strong>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <span class="rgs-kicker">Message from the Principal</span>
                <h2 class="rgs-section-title">
                    Every child deserves direction, discipline and confidence.
                </h2>

                <div class="rgs-principal-quote">
                    <i class="bi bi-quote"></i>
                    <p>
                        Our aim is to provide an environment where students learn with
                        discipline, teachers guide with responsibility, and parents stay
                        connected with their child’s academic journey.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-about-cta-section">
    <div class="container">
        <div class="rgs-about-cta-box" data-aos="fade-up">
            <div>
                <span class="rgs-kicker rgs-kicker-light">Join Rakhshinda</span>
                <h2>Start your child’s journey with confidence.</h2>
                <p>
                    Contact the nearest campus or visit the admission office to learn
                    about classes, admission process and required documents.
                </p>
            </div>

            <div class="rgs-about-cta-actions">
                <a href="{{ route('admissions') }}" class="rgs-btn rgs-btn-gold">
                    <span>Apply for Admission</span>
                    <i class="bi bi-send-check"></i>
                </a>

                <a href="{{ route('branches') }}" class="rgs-btn rgs-btn-outline">
                    <span>Explore Branches</span>
                    <i class="bi bi-building"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection