@extends('layouts.public')

@section('title', 'Events | Rakhshinda Group of School')

@section('content')

@php
    $eventCategories = [
        ['Annual Functions', 'Stage performances, speeches, awards and student confidence.', 'bi-mic'],
        ['Prize Distribution', 'Recognizing effort, improvement and academic achievement.', 'bi-trophy'],
        ['Open Day', 'Creative projects, parent engagement and student work display.', 'bi-calendar-event'],
        ['National Events', 'Programs that build respect, identity and participation.', 'bi-flag'],
        ['Academic Events', 'Exams, result days, assessment weeks and academic reviews.', 'bi-journal-check'],
        ['Student Activities', 'Class activities, presentations and confidence-building moments.', 'bi-stars'],
    ];

    $upcomingEvents = [
        ['Admission Guidance Week', 'Parents can visit campus for admission details, class information and required documents.', 'Admission', 'Upcoming'],
        ['Result & Progress Review', 'Students and parents receive academic feedback and progress direction.', 'Academics', 'Upcoming'],
        ['Open Day Preparation', 'Students prepare creative work, class projects and display activities.', 'Activity', 'Upcoming'],
        ['Annual Function Planning', 'Stage activities, performances and event preparation begin.', 'Event', 'Upcoming'],
    ];

    $recentEvents = [
        ['Annual Function Highlights', 'A memorable event filled with performances, discipline and student confidence.', 'annual-function'],
        ['Prize Distribution Ceremony', 'Students were appreciated for effort, improvement and achievement.', 'prize-distribution'],
        ['Open Day Activities', 'Students displayed creativity, projects and classroom learning.', 'open-day'],
        ['Classroom Activity Day', 'Daily participation and learning moments captured beautifully.', 'classroom'],
    ];

    $calendarEvents = [
        ['Jan - Feb', 'Admissions & Academic Planning', 'New sessions, class planning and parent guidance.'],
        ['Mar - Apr', 'Class Activities & Assessments', 'Regular learning, classwork, homework and assessments.'],
        ['Aug', 'Independence Day Programs', 'National spirit, performances and school participation.'],
        ['Oct - Nov', 'Open Day / Project Work', 'Creative activities, student projects and parent engagement.'],
        ['Dec', 'Annual Function & Awards', 'Stage confidence, recognition and school memories.'],
    ];
@endphp

<section class="rgs-events-hero">
    <div class="rgs-events-hero-bg">
        <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Rakhshinda Events">
    </div>

    <div class="rgs-events-hero-overlay"></div>
    <div class="rgs-events-hero-pattern"></div>

    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7" data-aos="fade-up">
                <div class="rgs-about-breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <i class="bi bi-chevron-right"></i>
                    <span>Events</span>
                </div>

                <span class="rgs-kicker rgs-kicker-light">School Events</span>

                <h1>
                    Events that build
                    <span>confidence, memories and character.</span>
                </h1>

                <p>
                    Rakhshinda Group of School events give students the opportunity to
                    perform, participate, express themselves, celebrate achievements and
                    grow beyond classroom learning.
                </p>

                <div class="rgs-events-hero-actions">
                    <a href="#upcomingEvents" class="rgs-btn rgs-btn-gold">
                        <span>Upcoming Events</span>
                        <i class="bi bi-arrow-down"></i>
                    </a>

                    <a href="{{ route('gallery') }}" class="rgs-btn rgs-btn-outline">
                        <span>View Gallery</span>
                        <i class="bi bi-images"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="rgs-events-hero-card">
                    <div class="rgs-events-hero-card-icon">
                        <i class="bi bi-calendar-event-fill"></i>
                    </div>

                    <span>Active School Culture</span>
                    <strong>Events & Activities</strong>
                    <p>
                        Annual functions, prize distribution, open day, national programs,
                        classroom activities and student performances all build confidence.
                    </p>

                    <div class="rgs-events-mini-list">
                        <div><i class="bi bi-check-circle"></i> Annual Functions</div>
                        <div><i class="bi bi-check-circle"></i> Prize Distribution</div>
                        <div><i class="bi bi-check-circle"></i> Open Day Activities</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-featured-event-section">
    <div class="container">
        <div class="rgs-featured-event-box" data-aos="fade-up">
            <div class="rgs-featured-event-image">
                <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Featured School Event">
                <div class="rgs-featured-event-badge">
                    <i class="bi bi-star-fill"></i>
                    Featured Event
                </div>
            </div>

            <div class="rgs-featured-event-content">
                <span class="rgs-kicker">Featured Highlight</span>
                <h2>Annual Function & Student Performances</h2>
                <p>
                    Annual functions are an important part of school life. They help students
                    build stage confidence, teamwork, discipline, expression and a sense of
                    achievement in front of parents and guests.
                </p>

                <div class="rgs-featured-event-meta">
                    <div>
                        <i class="bi bi-mic"></i>
                        <span>Stage Confidence</span>
                    </div>
                    <div>
                        <i class="bi bi-people"></i>
                        <span>Parent Engagement</span>
                    </div>
                    <div>
                        <i class="bi bi-trophy"></i>
                        <span>Student Recognition</span>
                    </div>
                </div>

                <a href="{{ route('gallery') }}" class="rgs-btn rgs-btn-gold mt-4">
                    <span>See Event Gallery</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="rgs-event-categories-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Event Categories</span>
            <h2 class="rgs-section-title">Every event has a purpose.</h2>
            <p class="rgs-section-text">
                Some events build confidence, some recognize achievement, and some connect
                parents with the school community.
            </p>
        </div>

        <div class="rgs-event-category-grid">
            @foreach($eventCategories as [$title, $text, $icon])
                <div class="rgs-event-category-card" data-aos="fade-up">
                    <i class="bi {{ $icon }}"></i>
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="upcomingEvents" class="rgs-upcoming-events-section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="rgs-sticky-title">
                    <span class="rgs-kicker rgs-kicker-light">Upcoming Events</span>
                    <h2 class="rgs-section-title text-white">
                        Stay connected with school activities.
                    </h2>
                    <p class="rgs-section-text rgs-text-light">
                        Events and announcements keep parents, students and teachers connected
                        with the school’s academic and co-curricular life.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="rgs-upcoming-timeline">
                    @foreach($upcomingEvents as $index => [$title, $text, $type, $status])
                        <div class="rgs-upcoming-event-item" data-aos="fade-up">
                            <div class="rgs-upcoming-event-date">
                                <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>

                            <div class="rgs-upcoming-event-content">
                                <div class="rgs-upcoming-event-tags">
                                    <span>{{ $type }}</span>
                                    <em>{{ $status }}</em>
                                </div>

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

<section class="rgs-recent-events-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Recent Highlights</span>
            <h2 class="rgs-section-title">Events that become school memories.</h2>
            <p class="rgs-section-text">
                These highlights show the energy, discipline, creativity and participation
                inside Rakhshinda’s school culture.
            </p>
        </div>

        <div class="rgs-recent-events-grid">
            @foreach($recentEvents as [$title, $text, $category])
                <a href="{{ route('gallery') }}" class="rgs-recent-event-card" data-aos="zoom-in">
                    <img src="{{ asset('assets/images/rps-building.webp') }}" alt="{{ $title }}">
                    <div class="rgs-recent-event-overlay"></div>

                    <div class="rgs-recent-event-content">
                        <span>{{ ucwords(str_replace('-', ' ', $category)) }}</span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                        <strong>View Gallery <i class="bi bi-arrow-up-right"></i></strong>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-event-calendar-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="rgs-kicker">Annual Event Flow</span>
                <h2 class="rgs-section-title">
                    A school year filled with learning and activities.
                </h2>
                <p class="rgs-section-text">
                    School events follow academic planning, national days, activity programs,
                    result reviews and annual celebrations.
                </p>

                <a href="{{ route('contact') }}" class="rgs-btn rgs-btn-gold mt-4">
                    <span>Ask Event Details</span>
                    <i class="bi bi-telephone"></i>
                </a>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="rgs-calendar-flow">
                    @foreach($calendarEvents as [$month, $title, $text])
                        <div class="rgs-calendar-flow-item">
                            <strong>{{ $month }}</strong>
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

<section class="rgs-events-media-section">
    <div class="container">
        <div class="rgs-events-media-box" data-aos="fade-up">
            <div>
                <span class="rgs-kicker rgs-kicker-light">Media Highlights</span>
                <h2>Watch school events and student performances.</h2>
                <p>
                    Follow Rakhshinda Group of School on YouTube to view annual functions,
                    student performances, school activities and event highlights.
                </p>
            </div>

            <div class="rgs-events-media-actions">
                <a href="https://www.youtube.com/@rakhshindagroupofschool7376" target="_blank" class="rgs-btn rgs-btn-gold">
                    <span>Visit YouTube Channel</span>
                    <i class="bi bi-youtube"></i>
                </a>

                <a href="{{ route('gallery') }}" class="rgs-btn rgs-btn-outline">
                    <span>Open Gallery</span>
                    <i class="bi bi-images"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="rgs-events-cta-section">
    <div class="container">
        <div class="rgs-events-cta-box" data-aos="fade-up">
            <div>
                <span class="rgs-kicker rgs-kicker-light">Join School Life</span>
                <h2>Let your child be part of an active school culture.</h2>
                <p>
                    From classroom learning to school events, Rakhshinda helps students
                    build confidence, discipline and unforgettable school memories.
                </p>
            </div>

            <div class="rgs-events-cta-actions">
                <a href="{{ route('admissions') }}" class="rgs-btn rgs-btn-gold">
                    <span>Apply for Admission</span>
                    <i class="bi bi-send-check"></i>
                </a>

                <a href="{{ route('branches') }}" class="rgs-btn rgs-btn-outline">
                    <span>Find Branches</span>
                    <i class="bi bi-geo-alt-fill"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection