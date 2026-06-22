@extends('layouts.public')

@section('title', 'Staff | Rakhshinda Group of School')

@section('content')

@php
    $leadership = [
        [
            'name' => 'Principal / Head of School',
            'role' => 'School Leadership',
            'desc' => 'Leading the school with discipline, academic planning and student-focused guidance.',
            'image' => 'assets/images/owner.jpg',
            'icon' => 'bi-person-badge',
        ],
        [
            'name' => 'Academic Coordinator',
            'role' => 'Academic Planning',
            'desc' => 'Supporting teachers, class planning, assessments and academic progress monitoring.',
            'image' => 'assets/images/owner.jpg',
            'icon' => 'bi-journal-check',
        ],
        [
            'name' => 'Administration Office',
            'role' => 'School Management',
            'desc' => 'Handling admissions, records, communication, fee information and parent support.',
            'image' => 'assets/images/owner.jpg',
            'icon' => 'bi-building-check',
        ],
    ];

    $departments = [
        [
            'title' => 'Primary Teachers',
            'text' => 'Foundation learning, classroom discipline and early academic growth.',
            'icon' => 'bi-book',
            'image' => 'assets/images/gallery/children-day/img-4.jpg',
        ],
        [
            'title' => 'Middle Section Teachers',
            'text' => 'Subject understanding, homework habits and regular assessments.',
            'icon' => 'bi-journal-text',
            'image' => 'assets/images/gallery/exhibition-day/img-4.jpg',
        ],
        [
            'title' => 'Secondary Teachers',
            'text' => 'Exam preparation, result improvement and academic confidence.',
            'icon' => 'bi-mortarboard',
            'image' => 'assets/images/gallery/final-functions/img-3.jpg',
        ],
        [
            'title' => 'Computer Faculty',
            'text' => 'Digital learning, basic technology awareness and computer skills.',
            'icon' => 'bi-pc-display',
            'image' => 'assets/images/gallery/exhibition-day/img-5.jpg',
        ],
        [
            'title' => 'Administrative Staff',
            'text' => 'Admissions, records, notices, fee support and parent communication.',
            'icon' => 'bi-clipboard-check',
            'image' => 'assets/images/campus-2.jpg',
        ],
        [
            'title' => 'Support Staff',
            'text' => 'Helping maintain an organized, safe and disciplined school environment.',
            'icon' => 'bi-people',
            'image' => 'assets/images/campus-3.jpeg',
        ],
    ];

    $staffMembers = [
        [
            'name' => 'Teacher Name',
            'role' => 'Primary Section',
            'desc' => 'Classroom learning and student discipline.',
            'image' => 'assets/images/owner.jpg',
        ],
        [
            'name' => 'Teacher Name',
            'role' => 'Middle Section',
            'desc' => 'Subject support and academic progress.',
            'image' => 'assets/images/owner.jpg',
        ],
        [
            'name' => 'Teacher Name',
            'role' => 'Secondary Section',
            'desc' => 'Exam preparation and result improvement.',
            'image' => 'assets/images/owner.jpg',
        ],
        [
            'name' => 'Teacher Name',
            'role' => 'Computer Faculty',
            'desc' => 'Digital awareness and computer learning.',
            'image' => 'assets/images/owner.jpg',
        ],
        [
            'name' => 'Teacher Name',
            'role' => 'Academic Support',
            'desc' => 'Homework review and student guidance.',
            'image' => 'assets/images/owner.jpg',
        ],
        [
            'name' => 'Teacher Name',
            'role' => 'Student Affairs',
            'desc' => 'Discipline, confidence and communication.',
            'image' => 'assets/images/owner.jpg',
        ],
    ];

    $qualities = [
        [
            'title' => 'Responsible Guidance',
            'text' => 'Teachers guide students with discipline, patience and academic responsibility.',
            'icon' => 'bi-shield-check',
        ],
        [
            'title' => 'Regular Assessment',
            'text' => 'Student progress is reviewed through classwork, homework, tests and exams.',
            'icon' => 'bi-clipboard-data',
        ],
        [
            'title' => 'Parent Communication',
            'text' => 'The school team supports parents through updates, records and office guidance.',
            'icon' => 'bi-chat-dots',
        ],
        [
            'title' => 'Student Confidence',
            'text' => 'Teachers encourage participation, discipline and respectful classroom behavior.',
            'icon' => 'bi-stars',
        ],
    ];
@endphp

<section class="rgs-staff-hero">
    <div class="rgs-staff-hero-bg">
        <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Rakhshinda Staff">
    </div>

    <div class="rgs-staff-hero-overlay"></div>
    <div class="rgs-staff-hero-pattern"></div>

    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7" data-aos="fade-up">
                <div class="rgs-about-breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <i class="bi bi-chevron-right"></i>
                    <span>Staff</span>
                </div>

                <span class="rgs-kicker rgs-kicker-light">Our Team</span>

                <h1>
                    Guided by teachers,
                    <span>discipline and responsibility.</span>
                </h1>

                <p>
                    Rakhshinda Group of School is supported by a dedicated team of leadership,
                    teachers, administrators and support staff who work together to build student
                    confidence, academic progress and disciplined school culture.
                </p>

                <div class="rgs-staff-hero-actions">
                    <a href="#staffTeam" class="rgs-btn rgs-btn-gold">
                        <span>Meet Our Team</span>
                        <i class="bi bi-arrow-down"></i>
                    </a>

                    <a href="{{ route('contact') }}" class="rgs-btn rgs-btn-outline">
                        <span>Contact School Office</span>
                        <i class="bi bi-telephone"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="rgs-staff-hero-card">
                    <div class="rgs-staff-hero-card-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <span>School Team</span>
                    <strong>Teachers & Staff</strong>
                    <p>
                        Academic planning, classroom guidance, administration and parent support
                        work together to create a better learning environment.
                    </p>

                    <div class="rgs-staff-mini-list">
                        <div><i class="bi bi-check-circle"></i> Academic guidance</div>
                        <div><i class="bi bi-check-circle"></i> Parent communication</div>
                        <div><i class="bi bi-check-circle"></i> Student discipline</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-leadership-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Leadership & Administration</span>
            <h2 class="rgs-section-title">A school grows when leadership stays responsible.</h2>
            <p class="rgs-section-text">
                School leadership, academic coordination and administration work together
                to keep students, teachers and parents connected.
            </p>
        </div>

        <div class="rgs-leadership-grid">
            @foreach($leadership as $person)
                <article class="rgs-leadership-card" data-aos="fade-up">
                    <div class="rgs-leadership-image">
                        <img src="{{ asset($person['image']) }}" alt="{{ $person['name'] }}">

                        <div class="rgs-leadership-icon">
                            <i class="bi {{ $person['icon'] }}"></i>
                        </div>
                    </div>

                    <div class="rgs-leadership-content">
                        <span>{{ $person['role'] }}</span>
                        <h3>{{ $person['name'] }}</h3>
                        <p>{{ $person['desc'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-staff-message-section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="rgs-staff-message-photo">
                    <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Principal Message">

                    <div class="rgs-staff-message-badge">
                        <i class="bi bi-quote"></i>
                        <span>Teachers shape the habits that shape the future.</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <span class="rgs-kicker">Staff Philosophy</span>

                <h2 class="rgs-section-title">
                    Teaching is not only instruction. It is direction.
                </h2>

                <p class="rgs-section-text">
                    At Rakhshinda Group of School, teachers are expected to guide students
                    with patience, discipline and responsibility. A good teacher does not
                    only explain lessons; they help students build study habits, confidence,
                    respectful behavior and academic direction.
                </p>

                <div class="rgs-staff-message-points">
                    <div>
                        <strong>01</strong>
                        <span>Classroom discipline and daily guidance</span>
                    </div>

                    <div>
                        <strong>02</strong>
                        <span>Homework, tests and academic checking</span>
                    </div>

                    <div>
                        <strong>03</strong>
                        <span>Student confidence and parent communication</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="staffTeam" class="rgs-staff-team-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Faculty Members</span>
            <h2 class="rgs-section-title">Meet the people behind student progress.</h2>
            <p class="rgs-section-text">
                Replace placeholder names and images with real staff details when available.
            </p>
        </div>

        <div class="rgs-staff-team-grid">
            @foreach($staffMembers as $staff)
                <article class="rgs-staff-card" data-aos="fade-up">
                    <div class="rgs-staff-card-image">
                        <img src="{{ asset($staff['image']) }}" alt="{{ $staff['name'] }}">

                        <div class="rgs-staff-card-social">
                            <a href="{{ route('contact') }}" aria-label="Contact">
                                <i class="bi bi-envelope"></i>
                            </a>
                        </div>
                    </div>

                    <div class="rgs-staff-card-content">
                        <span>{{ $staff['role'] }}</span>
                        <h3>{{ $staff['name'] }}</h3>
                        <p>{{ $staff['desc'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-teacher-qualities-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Teacher Qualities</span>
            <h2 class="rgs-section-title">What parents expect from a good school team.</h2>
            <p class="rgs-section-text">
                Responsible staff create a school environment where students feel guided,
                parents feel informed and learning stays organized.
            </p>
        </div>

        <div class="rgs-teacher-quality-grid">
            @foreach($qualities as $quality)
                <div class="rgs-teacher-quality-card" data-aos="zoom-in">
                    <i class="bi {{ $quality['icon'] }}"></i>
                    <h3>{{ $quality['title'] }}</h3>
                    <p>{{ $quality['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-staff-portal-section">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="rgs-staff-portal-main">
                    <span class="rgs-kicker rgs-kicker-light">Teacher Portal</span>

                    <h2>Teachers stay connected with school records.</h2>

                    <p>
                        The teacher portal helps staff manage attendance, marks, notices,
                        student records and academic updates in a more organized way.
                    </p>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="rgs-staff-portal-grid">
                    <div>
                        <i class="bi bi-calendar-check"></i>
                        <strong>Attendance</strong>
                        <span>Daily student attendance records</span>
                    </div>

                    <div>
                        <i class="bi bi-award"></i>
                        <strong>Marks</strong>
                        <span>Exam marks and academic tracking</span>
                    </div>

                    <div>
                        <i class="bi bi-megaphone"></i>
                        <strong>Notices</strong>
                        <span>School communication updates</span>
                    </div>

                    <div>
                        <i class="bi bi-clipboard-data"></i>
                        <strong>Reports</strong>
                        <span>Academic records and summaries</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-staff-cta-section">
    <div class="container">
        <div class="rgs-staff-cta-box" data-aos="fade-up">
            <div>
                <span class="rgs-kicker rgs-kicker-light">Join Our School Community</span>

                <h2>Have questions about our school team?</h2>

                <p>
                    Contact the school office to learn about branch details, admissions,
                    class sections, teacher guidance and parent communication.
                </p>
            </div>

            <div class="rgs-staff-cta-actions">
                <a href="{{ route('contact') }}" class="rgs-btn rgs-btn-gold">
                    <span>Contact School</span>
                    <i class="bi bi-telephone"></i>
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
