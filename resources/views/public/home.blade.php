@extends('layouts.public')

@section('title', 'Rakhshinda Group of School')

@section('content')
<span class="visually-hidden">SchoolSphere</span>

<section class="rgs-cinematic-hero rgs-hero-v2">
    <div class="rgs-hero-bg">
        <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Rakhshinda Group of School">
    </div>

    <div class="rgs-hero-overlay"></div>
    <div class="rgs-hero-grain"></div>

    <div class="rgs-hero-marquee">
        <span>Discipline</span>
        <span>Education</span>
        <span>Character</span>
        <span>Progress</span>
        <span>Future</span>
    </div>

    <div class="container">
        <div class="row align-items-center g-5 position-relative">
            
            <!-- Left Content -->
            <div class="col-lg-6" data-aos="fade-up">
                <div class="rgs-hero-content rgs-hero-content-v2">
                    <div class="rgs-hero-school-mark">
                        <img src="{{ asset('assets/images/rps-logo.png') }}" alt="Rakhshinda logo">
                        <span>Rakhshinda Group of School</span>
                    </div>

                    <h1>
                        Where Education Builds Discipline, Character & The Future
                    </h1>

                    <p>
                        A trusted school environment where academic learning, moral values,
                        confidence, and digital school management come together for every student.
                    </p>

                    <div class="rgs-hero-buttons">
                        <a href="{{ route('admissions') }}" class="rgs-btn rgs-btn-gold">
                            <span>Apply for Admission</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="{{ route('login') }}" class="rgs-btn rgs-btn-outline">
                            <span>Portal Login</span>
                            <i class="bi bi-box-arrow-in-right"></i>
                        </a>
                    </div>

                    <div class="rgs-hero-mini-trust">
                        <div>
                            <i class="bi bi-shield-check"></i>
                            <span>Disciplined Environment</span>
                        </div>

                        <div>
                            <i class="bi bi-mortarboard"></i>
                            <span>Academic Focus</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Visual -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="rgs-hero-visual-v2">
                    <div class="rgs-visual-ring"></div>
                    <div class="rgs-visual-glow"></div>

                    <div class="rgs-school-photo-card">
                        <div class="rgs-photo-frame">
                            <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Rakhshinda School Campus">
                        </div>

                        <div class="rgs-photo-caption">
                            <span>Rakhshinda Campus</span>
                            <strong>Learning with values, discipline and confidence.</strong>
                        </div>
                    </div>

                    <div class="rgs-visual-card rgs-visual-card-top">
                        <i class="bi bi-stars"></i>
                        <div>
                            <strong>Since 1981</strong>
                            <span>Educational Legacy</span>
                        </div>
                    </div>

                    <div class="rgs-visual-card rgs-visual-card-mid">
                        <i class="bi bi-building-check"></i>
                        <div>
                            <strong>3 Branches</strong>
                            <span>One School Vision</span>
                        </div>
                    </div>

                    <div class="rgs-portal-mini-panel">
                        <div class="rgs-mini-panel-top">
                            <span></span>
                            <span></span>
                            <span></span>
                            <strong>Student Portal</strong>
                        </div>

                        <div class="rgs-mini-panel-grid">
                            <div>
                                <i class="bi bi-calendar-check"></i>
                                <span>Attendance</span>
                            </div>

                            <div>
                                <i class="bi bi-award"></i>
                                <span>Results</span>
                            </div>

                            <div>
                                <i class="bi bi-megaphone"></i>
                                <span>Notices</span>
                            </div>

                            <div>
                                <i class="bi bi-people"></i>
                                <span>Parents</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="col-12">
                <div class="rgs-hero-bottom rgs-hero-bottom-v2" data-aos="fade-up" data-aos-delay="200">
                    <div>
                        <strong>1981</strong>
                        <span>Established Legacy</span>
                    </div>

                    <div>
                        <strong>3</strong>
                        <span>School Branches</span>
                    </div>

                    <div>
                        <strong>4</strong>
                        <span>Digital Portals</span>
                    </div>

                    <div>
                        <strong>100%</strong>
                        <span>Responsive System</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="legacy" class="rgs-legacy-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="rgs-legacy-year">
                    <span>Since</span>
                    <strong>1981</strong>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <span class="rgs-kicker">Our Legacy</span>
                <h2 class="rgs-section-title">
                    Built on discipline, education, and character.
                </h2>
                <p class="rgs-section-text">
                    Rakhshinda Group of School has always focused on building students who are
                    not only academically prepared, but also disciplined, confident, respectful,
                    and ready for the future.
                </p>

                <div class="rgs-legacy-points">
                    <div>
                        <i class="bi bi-shield-check"></i>
                        <span>Disciplined Learning Environment</span>
                    </div>

                    <div>
                        <i class="bi bi-mortarboard"></i>
                        <span>Academic Growth & Assessment</span>
                    </div>

                    <div>
                        <i class="bi bi-stars"></i>
                        <span>Character & Confidence Building</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-home-branch-preview-section">
    <div class="container">
        <div class="rgs-home-branch-heading text-center" data-aos="fade-up">
            <span class="rgs-kicker">Our Campuses</span>
            <h2 class="rgs-section-title">Three branches. One vision.</h2>
            <p class="rgs-section-text">
                Each campus carries the same commitment: disciplined education, parent trust,
                and steady student progress.
            </p>
        </div>

        <div class="rgs-home-branch-card-grid">
            @foreach([
                [
                    'title' => 'Campus I / Main Branch',
                    'description' => 'A trusted academic campus in Orangi Town, focused on discipline, quality education, and confident student growth.',
                    'address' => 'Orangi Town, Sector 13/D Campus',
                    'image' => 'assets/images/campus-1.jpg',
                    'width' => 1000,
                    'height' => 1400,
                    'directions' => 'https://www.google.com/maps/dir/24.9473859,67.0107154/Rakhshanda+Public+High+School,+Sector+13-C,+Orangi+Town,+Sector+13+D+Orangi+Town,+Karachi,+74200,+Pakistan/@24.9492269,67.00148,16z/data=!3m1!4b1!4m9!4m8!1m1!4e1!1m5!1m1!1s0x3eb3401c3069d8cf:0x7a3f0c2a28e12cb4!2m2!1d67.0024378!2d24.9508032?entry=ttu&g_ep=EgoyMDI2MDYwMy4xIKXMDSoASAFQAw%3D%3D',
                ],
                [
                    'title' => 'Campus II',
                    'description' => 'A supportive learning branch where students build strong basics, good manners, and a positive school routine.',
                    'address' => 'Orangi Town, Gulshan-e-Bihar Campus',
                    'image' => 'assets/images/campus-2.jpg',
                    'width' => 382,
                    'height' => 510,
                    'directions' => 'https://www.google.com/maps?q=24.977500,66.991667',
                ],
                [
                    'title' => 'Campus III',
                    'description' => 'A growing North Karachi campus providing structured education, student care, and a friendly learning environment.',
                    'address' => 'North Karachi, Sector 7D/2 Campus',
                    'image' => 'assets/images/campus-3.jpeg',
                    'width' => 720,
                    'height' => 745,
                    'directions' => 'https://www.google.com/maps/search/?api=1&query=L-S-6%20ST-1%20Sector%207D%2F2%20Near%20Masjid%20Sidiq-e-Akbar%20North%20Karachi%20Karachi%20Pakistan',
                ],
            ] as $campus)
                <article class="rgs-home-branch-card" data-aos="fade-up">
                    <a href="{{ route('branches') }}" class="rgs-home-branch-image-wrap" aria-label="Explore {{ $campus['title'] }}">
                        <img src="{{ asset($campus['image']) }}" alt="{{ $campus['title'] }}" width="{{ $campus['width'] }}" height="{{ $campus['height'] }}" loading="lazy" decoding="async">
                    </a>

                    <div class="rgs-home-branch-card-body">
                        <div>
                            <span class="rgs-home-branch-label">Rakhshinda Group of School</span>
                            <h3>{{ $campus['title'] }}</h3>
                            <p>{{ $campus['description'] }}</p>
                            <p class="rgs-home-branch-address">
                                <i class="bi bi-geo-alt"></i>
                                <span>{{ $campus['address'] }}</span>
                            </p>
                        </div>

                        <div class="rgs-home-branch-actions">
                            <a href="{{ route('branches') }}" class="rgs-home-branch-btn rgs-home-branch-btn-primary">
                                <span>Explore Campus</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>

                            <a href="{{ $campus['directions'] }}" target="_blank" rel="noopener" class="rgs-home-branch-btn rgs-home-branch-btn-outline">
                                <span>Get Directions</span>
                                <i class="bi bi-geo-alt"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-build-section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="rgs-sticky-title">
                    <span class="rgs-kicker">What We Build</span>
                    <h2 class="rgs-section-title">More than marks. More than books.</h2>
                    <p class="rgs-section-text">
                        A school should not only teach subjects. It should shape habits,
                        confidence, discipline, and responsibility.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="rgs-build-list">
                    @foreach([
                        ['01', 'Discipline', 'Students learn structure, punctuality, respect, and responsible behavior.'],
                        ['02', 'Confidence', 'Classroom participation, activities, and guidance help students speak and grow.'],
                        ['03', 'Academic Strength', 'Regular study habits, assessments, and teacher support keep progress visible.'],
                        ['04', 'Responsible Future', 'Students are prepared with values, manners, and purpose.'],
                    ] as [$num, $title, $text])
                        <div class="rgs-build-item" data-aos="fade-up">
                            <span>{{ $num }}</span>
                            <div>
                                <h3>{{ $title }}</h3>
                                <p>{{ $text }}</p>
                            </div>
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-portal-section">
    <div class="rgs-portal-bg-text">PORTAL</div>

    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="rgs-kicker rgs-kicker-light">Digital School System</span>
                <h2 class="rgs-section-title text-white">
                    One secure portal for the whole school.
                </h2>
                <p class="rgs-section-text rgs-text-light">
                    Admin, teachers, students, and parents stay connected through role-based
                    dashboards for attendance, results, fees, notices, and reports.
                </p>

                <a href="{{ route('login') }}" class="rgs-btn rgs-btn-gold">
                    <span>Login to Portal</span>
                    <i class="bi bi-box-arrow-in-right"></i>
                </a>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="rgs-portal-board">
                    <div class="rgs-board-top">
                        <span></span>
                        <span></span>
                        <span></span>
                        <strong>Rakhshinda Command Center</strong>
                    </div>

                    <div class="rgs-portal-cards">
                        @foreach([
                            ['Admin', 'Manage school records', 'bi-speedometer2'],
                            ['Teacher', 'Attendance & marks', 'bi-person-video3'],
                            ['Student', 'Results & notices', 'bi-mortarboard'],
                            ['Parent', 'Child progress', 'bi-people'],
                        ] as [$title, $text, $icon])
                            <div>
                                <i class="bi {{ $icon }}"></i>
                                <strong>{{ $title }}</strong>
                                <span>{{ $text }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="rgs-portal-chart">
                        <span style="height: 55%"></span>
                        <span style="height: 78%"></span>
                        <span style="height: 45%"></span>
                        <span style="height: 90%"></span>
                        <span style="height: 66%"></span>
                        <span style="height: 82%"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-life-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Life at Rakhshinda</span>
            <h2 class="rgs-section-title">A school culture students remember.</h2>
            <p class="rgs-section-text">
                Classroom learning, school events, performances, open days, awards,
                and daily discipline create a complete student experience.
            </p>
        </div>

        <div class="rgs-life-grid">
            @foreach([
                [
                    'alt' => 'Students performing at Rakhshinda final functions',
                    'image' => 'assets/images/gallery/final-functions/img-4.jpg',
                ],
                [
                    'alt' => 'Children Day celebration at Rakhshinda',
                    'image' => 'assets/images/gallery/children-day/img-3.jpg',
                ],
                [
                    'alt' => 'Rakhshinda exhibition day classroom project',
                    'image' => 'assets/images/gallery/exhibition-day/img-4.jpg',
                ],
                [
                    'alt' => 'Independence Day activity at Rakhshinda',
                    'image' => 'assets/images/gallery/indepandance-day/img-1.jpg',
                ],
                [
                    'alt' => 'Sports day activity at Rakhshinda',
                    'image' => 'assets/images/gallery/sports-day/img-5.jpg',
                ],
                [
                    'alt' => 'Picnic day students from Rakhshinda',
                    'image' => 'assets/images/gallery/picnic-day/img-2.jpg',
                ],
            ] as $index => $item)
                <a href="{{ route('gallery') }}" class="rgs-life-card rgs-life-card-{{ $index + 1 }}" aria-label="View school gallery photo {{ $index + 1 }}" data-aos="zoom-in">
                    <img src="{{ asset($item['image']) }}" alt="{{ $item['alt'] }}" width="206" height="206" loading="lazy" decoding="async" sizes="(max-width: 575px) 50vw, (max-width: 991px) 45vw, 33vw">
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-parent-section">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="rgs-parent-card rgs-parent-card-main">
                    <span class="rgs-kicker">Parent Confidence</span>
                    <h2>Parents need clarity. Students need guidance.</h2>
                    <p>
                        The school portal makes academic records, attendance, fee details,
                        notices, and progress easier to access for families.
                    </p>
                    <a href="{{ route('contact') }}" class="rgs-inline-link">
                        Contact School Office <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="rgs-parent-grid">
                    <div class="rgs-parent-mini">
                        <i class="bi bi-calendar-check"></i>
                        <strong>Attendance</strong>
                        <span>Daily progress visibility</span>
                    </div>

                    <div class="rgs-parent-mini">
                        <i class="bi bi-award"></i>
                        <strong>Results</strong>
                        <span>Academic performance</span>
                    </div>

                    <div class="rgs-parent-mini">
                        <i class="bi bi-megaphone"></i>
                        <strong>Notices</strong>
                        <span>School updates</span>
                    </div>

                    <div class="rgs-parent-mini">
                        <i class="bi bi-cash-coin"></i>
                        <strong>Fees</strong>
                        <span>Fee record access</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-admission-cta">
    <div class="container">
        <div class="rgs-cta-box" data-aos="fade-up">
            <div>
                <span class="rgs-kicker rgs-kicker-light">Admissions</span>
                <h2>Ready to start your child’s journey?</h2>
                <p>
                    Visit the nearest campus or contact the school office to learn about
                    admission process, required documents, classes, and branch details.
                </p>
            </div>

            <div class="rgs-cta-actions">
                <a href="{{ route('admissions') }}" class="rgs-btn rgs-btn-gold">
                    <span>Apply Now</span>
                    <i class="bi bi-send-check"></i>
                </a>

                <a href="{{ route('contact') }}" class="rgs-btn rgs-btn-outline">
                    <span>Contact Us</span>
                    <i class="bi bi-telephone"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="rgs-faq-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">FAQ</span>
            <h2 class="rgs-section-title">Common questions</h2>
        </div>

        <div class="accordion rgs-accordion" id="homeFaq" data-aos="fade-up">
            @foreach([
                ['How do parents access the portal?', 'Parents can use school-provided login details to view attendance, results, notices, and fee records.'],
                ['Can students see their progress?', 'Yes. Student dashboards can show marks, attendance, notices, fee details, and academic records.'],
                ['How do admissions work?', 'Families can contact the school office, visit the nearest branch, submit documents, and complete the official admission process.'],
            ] as $index => [$question, $answer])
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button {{ $index ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $index }}">
                            {{ $question }}
                        </button>
                    </h3>

                    <div id="faq{{ $index }}" class="accordion-collapse collapse {{ $index ? '' : 'show' }}" data-bs-parent="#homeFaq">
                        <div class="accordion-body">
                            {{ $answer }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
