@extends('layouts.public')

@section('title', 'Facilities | Rakhshinda Group of School')

@section('content')

<section class="rgs-facilities-hero">
    <div class="rgs-facilities-hero-bg">
        <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Rakhshinda Facilities">
    </div>

    <div class="rgs-facilities-hero-overlay"></div>
    <div class="rgs-facilities-hero-pattern"></div>

    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7" data-aos="fade-up">
                <div class="rgs-about-breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <i class="bi bi-chevron-right"></i>
                    <span>Facilities</span>
                </div>

                <span class="rgs-kicker rgs-kicker-light">School Facilities</span>

                <h1>
                    A learning environment
                    <span>built for growth and confidence.</span>
                </h1>

                <p>
                    Rakhshinda Group of School provides a disciplined, active and supportive
                    school environment where students learn, participate, perform and grow
                    beyond textbooks.
                </p>

                <div class="rgs-facilities-hero-actions">
                    <a href="#facilitiesList" class="rgs-btn rgs-btn-gold">
                        <span>Explore Facilities</span>
                        <i class="bi bi-arrow-down"></i>
                    </a>

                    <a href="{{ route('gallery') }}" class="rgs-btn rgs-btn-outline">
                        <span>View Gallery</span>
                        <i class="bi bi-images"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="rgs-facilities-hero-card">
                    <div class="rgs-facilities-hero-card-icon">
                        <i class="bi bi-building-check"></i>
                    </div>

                    <span>Campus Life</span>
                    <strong>Learning Beyond Books</strong>
                    <p>
                        Classrooms, events, activities, awards, assemblies and digital support
                        help students develop discipline, confidence and responsibility.
                    </p>

                    <div class="rgs-facilities-mini-list">
                        <div><i class="bi bi-check-circle"></i> Classroom learning</div>
                        <div><i class="bi bi-check-circle"></i> Co-curricular activities</div>
                        <div><i class="bi bi-check-circle"></i> School events & awards</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="facilitiesList" class="rgs-facility-showcase-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Campus Facilities</span>
            <h2 class="rgs-section-title">Everything students need to learn with focus.</h2>
            <p class="rgs-section-text">
                Our school environment supports academic learning, personal discipline,
                communication, creativity and student confidence.
            </p>
        </div>

        <div class="rgs-facility-editorial-grid">
    @foreach([
        [
            'title' => 'Classrooms',
            'text' => 'Structured classrooms designed for daily lessons, discipline and focused learning.',
            'icon' => 'bi-easel2',
            'size' => 'featured',
            'image' => 'assets/images/gallery/children-day/img-2.jpg',
            'width' => 206,
            'height' => 206,
        ],
        [
            'title' => 'Computer Learning',
            'text' => 'Digital awareness and basic technology exposure for modern learning needs.',
            'icon' => 'bi-pc-display',
            'size' => 'medium',
            'image' => 'assets/images/gallery/exhibition-day/img-2.jpg',
            'width' => 206,
            'height' => 206,
        ],
        [
            'title' => 'Assembly Area',
            'text' => 'Morning assembly, discipline, confidence and student presentation habits.',
            'icon' => 'bi-megaphone',
            'size' => '',
            'image' => 'assets/images/gallery/indepandance-day/img-1.jpg',
            'width' => 206,
            'height' => 206,
        ],
        [
            'title' => 'Activity Space',
            'text' => 'School activities, presentations and student participation beyond books.',
            'icon' => 'bi-stars',
            'size' => '',
            'image' => 'assets/images/gallery/sports-day/img-2.jpg',
            'width' => 206,
            'height' => 206,
        ],
        [
            'title' => 'School Office',
            'text' => 'Admission guidance, parent support and organized school administration.',
            'icon' => 'bi-building',
            'size' => '',
            'image' => 'assets/images/campus-2.jpg',
            'width' => 382,
            'height' => 510,
        ],
        [
            'title' => 'Student Records',
            'text' => 'Digital school management for attendance, results, fees and notices.',
            'icon' => 'bi-folder-check',
            'size' => '',
            'image' => 'assets/images/campus-3.jpeg',
            'width' => 720,
            'height' => 745,
        ],
    ] as $facility)
        <article class="rgs-facility-editorial-card {{ $facility['size'] ? 'rgs-facility-editorial-' . $facility['size'] : '' }}" data-aos="fade-up">
            <div class="rgs-facility-editorial-media">
                <img src="{{ asset($facility['image']) }}" alt="{{ $facility['title'] }}" width="{{ $facility['width'] }}" height="{{ $facility['height'] }}" loading="lazy" decoding="async">
            </div>

            <div class="rgs-facility-editorial-body">
                <div class="rgs-facility-editorial-icon">
                    <i class="bi {{ $facility['icon'] }}"></i>
                </div>

                <h3>{{ $facility['title'] }}</h3>
                <p>{{ $facility['text'] }}</p>

                <a href="{{ route('facilities') }}" class="rgs-facility-editorial-btn">
                    <span>Explore Facility</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </article>
    @endforeach
</div>
    </div>
</section>

<section class="rgs-campus-experience-section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="rgs-sticky-title">
                    <span class="rgs-kicker rgs-kicker-light">Student Experience</span>
                    <h2 class="rgs-section-title text-white">
                        Facilities are not just spaces. They shape behavior.
                    </h2>
                    <p class="rgs-section-text rgs-text-light">
                        A good school environment helps students learn discipline, confidence,
                        manners, teamwork and responsibility through daily routines and school life.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="rgs-experience-list">
                    @foreach([
                        ['01', 'Discipline through routine', 'Assembly, classroom rules and daily structure help students build responsible habits.', 'bi-shield-check'],
                        ['02', 'Confidence through participation', 'Events, activities and presentations help students express themselves.', 'bi-person-arms-up'],
                        ['03', 'Learning through guidance', 'Teachers support students through lessons, homework, checking and feedback.', 'bi-person-video3'],
                        ['04', 'Progress through records', 'Attendance, results, notices and reports make school management more organized.', 'bi-graph-up-arrow'],
                    ] as [$num, $title, $text, $icon])
                        <div class="rgs-experience-item" data-aos="fade-up">
                            <span>{{ $num }}</span>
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

<section class="rgs-activities-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Co-Curricular Activities</span>
            <h2 class="rgs-section-title">Student life that builds confidence.</h2>
            <p class="rgs-section-text">
                Activities, performances, open days and award ceremonies help students grow
                socially, emotionally and confidently.
            </p>
        </div>

        <div class="rgs-activity-grid">
            @foreach([
                ['Annual Functions', 'Stage performance, teamwork and public confidence.', 'bi-mic'],
                ['Prize Distribution', 'Recognition for effort, achievement and improvement.', 'bi-trophy'],
                ['Open Day', 'Creative projects, student work and parent engagement.', 'bi-calendar-event'],
                ['National Events', 'School programs that build identity, respect and participation.', 'bi-flag'],
                ['Class Activities', 'Daily participation, learning tasks and confidence building.', 'bi-journal-check'],
                ['Student Performances', 'Expression, speaking skills and stage confidence.', 'bi-stars'],
            ] as [$title, $text, $icon])
                <div class="rgs-activity-card" data-aos="zoom-in">
                    <div class="rgs-activity-icon">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-safety-section">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="rgs-safety-main-card">
                    <span class="rgs-kicker rgs-kicker-light">Safe & Organized Environment</span>
                    <h2>Parents trust schools that stay organized.</h2>
                    <p>
                        A disciplined and organized environment gives parents confidence.
                        Rakhshinda focuses on student records, attendance visibility,
                        communication and daily school structure.
                    </p>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="rgs-safety-mini-grid">
                    <div>
                        <i class="bi bi-shield-lock"></i>
                        <strong>Discipline</strong>
                        <span>Clear school routine and behavior expectations.</span>
                    </div>

                    <div>
                        <i class="bi bi-calendar-check"></i>
                        <strong>Attendance</strong>
                        <span>Student presence and regularity tracking.</span>
                    </div>

                    <div>
                        <i class="bi bi-megaphone"></i>
                        <strong>Notices</strong>
                        <span>School updates for students and parents.</span>
                    </div>

                    <div>
                        <i class="bi bi-people"></i>
                        <strong>Parent Link</strong>
                        <span>Better communication between school and families.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-facility-gallery-strip">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="rgs-kicker">School Environment</span>
                <h2 class="rgs-section-title">
                    A visual culture of learning and participation.
                </h2>
                <p class="rgs-section-text">
                    Gallery images and event highlights help parents see the energy,
                    discipline and student life inside the school.
                </p>

                <a href="{{ route('gallery') }}" class="rgs-btn rgs-btn-gold mt-4">
                    <span>View School Gallery</span>
                    <i class="bi bi-images"></i>
                </a>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="rgs-facility-mosaic">
                    <a href="{{ route('gallery') }}" class="rgs-mosaic-card rgs-mosaic-card-1">
                        <img src="{{ asset('assets/images/gallery/final-functions/img-2.jpg') }}" alt="Annual Function" width="206" height="206" loading="lazy" decoding="async">
                        <span>Annual Functions</span>
                    </a>

                    <a href="{{ route('gallery') }}" class="rgs-mosaic-card rgs-mosaic-card-2">
                        <img src="{{ asset('assets/images/gallery/children-day/img-3.jpg') }}" alt="Classroom" width="206" height="206" loading="lazy" decoding="async">
                        <span>Classroom Life</span>
                    </a>

                    <a href="{{ route('gallery') }}" class="rgs-mosaic-card rgs-mosaic-card-3">
                        <img src="{{ asset('assets/images/gallery/exhibition-day/img-3.jpg') }}" alt="Open Day" width="206" height="206" loading="lazy" decoding="async">
                        <span>Open Day</span>
                    </a>

                    <a href="{{ route('gallery') }}" class="rgs-mosaic-card rgs-mosaic-card-4">
                        <img src="{{ asset('assets/images/gallery/prize-distribuition-ceremony/img-2.jpg') }}" alt="Awards" width="206" height="206" loading="lazy" decoding="async">
                        <span>Awards</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-facilities-cta-section">
    <div class="container">
        <div class="rgs-facilities-cta-box" data-aos="fade-up">
            <div>
                <span class="rgs-kicker rgs-kicker-light">Visit Our Campus</span>
                <h2>See the environment before admission.</h2>
                <p>
                    Visit your nearest Rakhshinda branch, meet the admission office,
                    explore the school environment and understand available facilities.
                </p>
            </div>

            <div class="rgs-facilities-cta-actions">
                <a href="{{ route('branches') }}" class="rgs-btn rgs-btn-gold">
                    <span>Find Branches</span>
                    <i class="bi bi-geo-alt-fill"></i>
                </a>

                <a href="{{ route('contact') }}" class="rgs-btn rgs-btn-outline">
                    <span>Contact Office</span>
                    <i class="bi bi-telephone"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
