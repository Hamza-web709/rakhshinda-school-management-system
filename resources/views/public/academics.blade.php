@extends('layouts.public')

@section('title', 'Academics | Rakhshinda Group of School')

@section('content')

<section class="rgs-academics-hero">
    <div class="rgs-academics-hero-bg">
        <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Rakhshinda Academics">
    </div>

    <div class="rgs-academics-hero-overlay"></div>
    <div class="rgs-academics-hero-pattern"></div>

    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7" data-aos="fade-up">
                <div class="rgs-about-breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <i class="bi bi-chevron-right"></i>
                    <span>Academics</span>
                </div>

                <span class="rgs-kicker rgs-kicker-light">Academic Excellence</span>

                <h1>
                    Learning that builds
                    <span>knowledge, discipline and confidence.</span>
                </h1>

                <p>
                    Our academic system focuses on strong foundations, regular assessment,
                    classroom discipline, teacher guidance, and visible student progress.
                </p>

                <div class="rgs-academics-hero-actions">
                    <a href="#learningStages" class="rgs-btn rgs-btn-gold">
                        <span>Explore Academics</span>
                        <i class="bi bi-arrow-down"></i>
                    </a>

                    <a href="{{ route('admissions') }}" class="rgs-btn rgs-btn-outline">
                        <span>Admission Details</span>
                        <i class="bi bi-send-check"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="rgs-academics-hero-card">
                    <div class="rgs-academics-hero-card-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <span>Academic Focus</span>
                    <strong>Structured Learning</strong>
                    <p>
                        Classwork, homework, exams, attendance, result tracking and parent
                        communication work together for student growth.
                    </p>

                    <div class="rgs-academics-mini-list">
                        <div><i class="bi bi-check-circle"></i> Regular Assessment</div>
                        <div><i class="bi bi-check-circle"></i> Result Tracking</div>
                        <div><i class="bi bi-check-circle"></i> Teacher Guidance</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-academic-philosophy">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="rgs-academic-photo-panel">
                    <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Academic Environment">

                    <div class="rgs-academic-photo-badge">
                        <i class="bi bi-journal-check"></i>
                        <span>Focused learning with discipline</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <span class="rgs-kicker">Our Academic Philosophy</span>

                <h2 class="rgs-section-title">
                    We believe progress needs structure.
                </h2>

                <p class="rgs-section-text">
                    At Rakhshinda Group of School, academics are designed around clarity,
                    discipline and consistency. Students are guided through regular lessons,
                    classwork, homework, assessments and exams so their learning does not
                    remain hidden.
                </p>

                <p class="rgs-section-text mt-3">
                    Our goal is to build students who understand concepts, respect learning,
                    develop study habits, and gradually become confident in their academic journey.
                </p>

                <div class="rgs-academic-pill-row">
                    <span>Concept Clarity</span>
                    <span>Class Discipline</span>
                    <span>Regular Exams</span>
                    <span>Progress Review</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="learningStages" class="rgs-learning-stages">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Learning Stages</span>
            <h2 class="rgs-section-title">A complete academic journey.</h2>
            <p class="rgs-section-text">
                Every stage is designed to support age-appropriate learning, confidence,
                discipline and academic progress.
            </p>
        </div>

        <div class="rgs-stage-grid">
            @foreach([
                ['01', 'Pre-Primary', 'Early learning, basic communication, discipline, confidence and classroom habits.', 'bi-balloon-heart'],
                ['02', 'Primary Section', 'Strong foundations in reading, writing, mathematics, science and moral behavior.', 'bi-book'],
                ['04', 'Secondary Section', 'Exam preparation, subject focus, result improvement and future readiness.', 'bi-mortarboard'],
            ] as [$num, $title, $text, $icon])
                <div class="rgs-stage-card" data-aos="fade-up">
                    <div class="rgs-stage-number">{{ $num }}</div>

                    <div class="rgs-stage-icon">
                        <i class="bi {{ $icon }}"></i>
                    </div>

                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-curriculum-tabs-section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="rgs-kicker">Curriculum Pathways</span>
                <h2 class="rgs-section-title">Academic disclosures by learning level.</h2>
                <p class="rgs-section-text">
                    Parents can scan each school stage quickly and understand the focus,
                    support style and progress expectations for their child.
                </p>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="accordion rgs-accordion rgs-curriculum-accordion" id="curriculumAccordion">
                    <div class="accordion-item">
                        <h3 class="accordion-header" id="curriculumPrimaryHeading">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#curriculumPrimary" aria-expanded="true" aria-controls="curriculumPrimary">
                                Primary School Foundation
                            </button>
                        </h3>
                        <div id="curriculumPrimary" class="accordion-collapse collapse show" aria-labelledby="curriculumPrimaryHeading" data-bs-parent="#curriculumAccordion">
                            <div class="accordion-body">
                                Reading fluency, handwriting, mathematics foundations, classroom discipline,
                                confidence building, moral habits and regular parent communication.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header" id="curriculumMiddleHeading">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#curriculumMiddle" aria-expanded="false" aria-controls="curriculumMiddle">
                                Middle School Preparation
                            </button>
                        </h3>
                        <div id="curriculumMiddle" class="accordion-collapse collapse" aria-labelledby="curriculumMiddleHeading" data-bs-parent="#curriculumAccordion">
                            <div class="accordion-body">
                                Subject clarity, written work routines, homework accountability,
                                science and computer exposure, tests, projects and guided improvement plans.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header" id="curriculumHighHeading">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#curriculumHigh" aria-expanded="false" aria-controls="curriculumHigh">
                                High School Readiness
                            </button>
                        </h3>
                        <div id="curriculumHigh" class="accordion-collapse collapse" aria-labelledby="curriculumHighHeading" data-bs-parent="#curriculumAccordion">
                            <div class="accordion-body">
                                Board-exam discipline, result tracking, subject revision, attendance focus,
                                teacher mentoring and character-led preparation for the next academic stage.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-academic-system-section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="rgs-sticky-title">
                    <span class="rgs-kicker rgs-kicker-light">Academic System</span>
                    <h2 class="rgs-section-title text-white">
                        Organized learning, clear records and measurable progress.
                    </h2>
                    <p class="rgs-section-text rgs-text-light">
                        Our school system keeps academic activities structured so students,
                        teachers and parents can clearly understand performance and progress.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="rgs-system-flow">
                    @foreach([
                        ['Classes & Sections', 'Organized class and section structure for smooth academic management.', 'bi-building'],
                        ['Daily Attendance', 'Attendance records help monitor regularity and student presence.', 'bi-calendar-check'],
                        ['Homework & Classwork', 'Students build consistency through daily academic tasks.', 'bi-pencil-square'],
                        ['Exams & Marks', 'Regular exams and marks help evaluate academic understanding.', 'bi-award'],
                        ['Results & Reports', 'Result cards and reports make student progress visible.', 'bi-file-earmark-text'],
                    ] as [$title, $text, $icon])
                        <div class="rgs-system-flow-item" data-aos="fade-up">
                            <i class="bi {{ $icon }}"></i>
                            <div>
                                <h3>{{ $title }}</h3>
                                <p>{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-assessment-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="rgs-kicker">Assessment & Progress</span>
                <h2 class="rgs-section-title">
                    Students improve when progress becomes visible.
                </h2>
                <p class="rgs-section-text">
                    Regular assessment helps teachers identify student strengths, weak areas,
                    attendance gaps and learning needs. This makes academic support more clear
                    for students and parents.
                </p>

                <div class="rgs-assessment-points">
                    <div>
                        <strong>01</strong>
                        <span>Monthly academic review</span>
                    </div>

                    <div>
                        <strong>02</strong>
                        <span>Exam marks and grades</span>
                    </div>

                    <div>
                        <strong>03</strong>
                        <span>Attendance and performance reports</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="rgs-progress-board">
                    <div class="rgs-progress-board-top">
                        <span></span>
                        <span></span>
                        <span></span>
                        <strong>Academic Progress</strong>
                    </div>

                    <div class="rgs-progress-score">
                        <div>
                            <span>Overall Progress</span>
                            <strong>86%</strong>
                        </div>
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>

                    <div class="rgs-progress-bars">
                        <div>
                            <span>Attendance</span>
                            <em><b style="width: 92%"></b></em>
                        </div>

                        <div>
                            <span>Homework</span>
                            <em><b style="width: 78%"></b></em>
                        </div>

                        <div>
                            <span>Class Test</span>
                            <em><b style="width: 84%"></b></em>
                        </div>

                        <div>
                            <span>Exam Readiness</span>
                            <em><b style="width: 72%"></b></em>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-subjects-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Learning Areas</span>
            <h2 class="rgs-section-title">Subjects that build strong foundations.</h2>
            <p class="rgs-section-text">
                Students are guided through core subjects, communication skills,
                practical understanding and moral development.
            </p>
        </div>

        <div class="rgs-subject-grid">
            @foreach([
                ['English', 'Language, reading, writing and communication.', 'bi-translate'],
                ['Mathematics', 'Concepts, problem solving and practice.', 'bi-calculator'],
                ['Science', 'Observation, understanding and curiosity.', 'bi-lightbulb'],
                ['Urdu', 'Language, expression and cultural connection.', 'bi-journal-richtext'],
                ['Computer', 'Digital awareness and basic technology skills.', 'bi-pc-display'],
                ['Islamic / Moral Studies', 'Values, respect and responsible behavior.', 'bi-heart'],
            ] as [$title, $text, $icon])
                <div class="rgs-subject-card" data-aos="fade-up">
                    <i class="bi {{ $icon }}"></i>
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-support-section">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="rgs-support-main-card">
                    <span class="rgs-kicker rgs-kicker-light">Student Support</span>
                    <h2>Every student needs attention, not just instruction.</h2>
                    <p>
                        Our academic environment supports students through teacher guidance,
                        regular checking, parent communication, exam preparation and progress review.
                    </p>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="rgs-support-mini-grid">
                    <div>
                        <i class="bi bi-person-check"></i>
                        <strong>Teacher Guidance</strong>
                        <span>Students receive regular class support.</span>
                    </div>

                    <div>
                        <i class="bi bi-chat-dots"></i>
                        <strong>Parent Updates</strong>
                        <span>Families stay informed about progress.</span>
                    </div>

                    <div>
                        <i class="bi bi-journal-check"></i>
                        <strong>Homework Review</strong>
                        <span>Daily learning habits are encouraged.</span>
                    </div>

                    <div>
                        <i class="bi bi-clipboard-data"></i>
                        <strong>Progress Reports</strong>
                        <span>Academic growth becomes easier to track.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-academics-cta-section">
    <div class="container">
        <div class="rgs-academics-cta-box" data-aos="fade-up">
            <div>
                <span class="rgs-kicker rgs-kicker-light">Academic Admission</span>
                <h2>Give your child a structured learning environment.</h2>
                <p>
                    Visit the nearest campus or contact the school office to learn about
                    classes, subjects, admission process and academic support.
                </p>
            </div>

            <div class="rgs-academics-cta-actions">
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
