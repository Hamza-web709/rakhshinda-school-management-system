@extends('layouts.public')

@section('title', 'Admissions | Rakhshinda Group of School')

@section('content')

<section class="rgs-admissions-hero">
    <div class="rgs-admissions-hero-bg">
        <img src="{{ asset('assets/images/rps-building.webp') }}" alt="Rakhshinda Admissions">
    </div>

    <div class="rgs-admissions-hero-overlay"></div>
    <div class="rgs-admissions-hero-pattern"></div>

    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7" data-aos="fade-up">
                <div class="rgs-about-breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <i class="bi bi-chevron-right"></i>
                    <span>Admissions</span>
                </div>

                <span class="rgs-kicker rgs-kicker-light">Admissions Open</span>

                <h1>
                    Start your child’s
                    <span>academic journey with confidence.</span>
                </h1>

                <p>
                    Join Rakhshinda Group of School and give your child a disciplined,
                    supportive and structured learning environment focused on education,
                    character and progress.
                </p>

                <div class="rgs-admissions-hero-actions">
                    <a href="#admissionProcess" class="rgs-btn rgs-btn-gold">
                        <span>View Process</span>
                        <i class="bi bi-arrow-down"></i>
                    </a>

                    <a href="{{ route('contact') }}" class="rgs-btn rgs-btn-outline">
                        <span>Contact Admission Office</span>
                        <i class="bi bi-telephone"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5" data-aos="fade-left">
                <div class="rgs-admissions-hero-card">
                    <div class="rgs-admissions-hero-card-icon">
                        <i class="bi bi-send-check-fill"></i>
                    </div>

                    <span>Admission Support</span>
                    <strong>Simple Process</strong>
                    <p>
                        Visit the nearest branch, submit required documents, complete
                        admission steps and receive student portal access after registration.
                    </p>

                    <div class="rgs-admissions-mini-list">
                        <div><i class="bi bi-check-circle"></i> Branch-wise admission help</div>
                        <div><i class="bi bi-check-circle"></i> Document guidance</div>
                        <div><i class="bi bi-check-circle"></i> Student account creation</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="admissionProcess" class="rgs-admission-process-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Admission Process</span>
            <h2 class="rgs-section-title">A clear step-by-step process for parents.</h2>
            <p class="rgs-section-text">
                We keep the admission process simple, guided and parent-friendly so families
                can easily understand every step.
            </p>
        </div>

        <div class="rgs-admission-process-grid">
            @foreach([
                ['01', 'Visit Nearest Campus', 'Parents can visit the nearest Rakhshinda branch and meet the admission office.', 'bi-building'],
                ['02', 'Get Admission Guidance', 'School office will guide you about classes, requirements and admission availability.', 'bi-chat-dots'],
                ['03', 'Submit Documents', 'Provide required documents such as B-Form, photos, CNIC copy and previous school record.', 'bi-file-earmark-text'],
                ['04', 'Assessment / Interview', 'Student may be assessed according to class level and school admission policy.', 'bi-pencil-square'],
                ['05', 'Fee & Registration', 'Complete official registration and fee process through school office.', 'bi-receipt'],
                ['06', 'Portal Account Access', 'Student, parent and school records can be connected through the digital portal.', 'bi-person-check'],
            ] as [$num, $title, $text, $icon])
                <div class="rgs-process-card" data-aos="fade-up">
                    <div class="rgs-process-number">{{ $num }}</div>

                    <div class="rgs-process-icon">
                        <i class="bi {{ $icon }}"></i>
                    </div>

                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-documents-section">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="rgs-sticky-title">
                    <span class="rgs-kicker rgs-kicker-light">Required Documents</span>
                    <h2 class="rgs-section-title text-white">
                        Keep these documents ready before admission.
                    </h2>
                    <p class="rgs-section-text rgs-text-light">
                        Document requirements may vary by class and branch, but parents
                        should generally keep these documents ready for admission.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="rgs-documents-list">
                    @foreach([
                        ['Student B-Form / Birth Certificate', 'Student identity and date of birth verification.', 'bi-person-vcard'],
                        ['Parent / Guardian CNIC Copy', 'Required for student registration and parent record.', 'bi-credit-card-2-front'],
                        ['Student Recent Photographs', 'Passport-size photographs for school records.', 'bi-image'],
                        ['Previous School Leaving Certificate', 'Required for students transferring from another school.', 'bi-file-earmark-check'],
                        ['Previous Result Card', 'Helps understand student academic level and progress.', 'bi-award'],
                        ['Emergency Contact Details', 'Important for school communication and safety records.', 'bi-telephone'],
                    ] as [$title, $text, $icon])
                        <div class="rgs-document-item" data-aos="fade-up">
                            <i class="bi {{ $icon }}"></i>
                            <div>
                                <h3>{{ $title }}</h3>
                                <p>{{ $text }}</p>
                            </div>
                            <span>Required</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-admission-classes-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Classes & Learning Stages</span>
            <h2 class="rgs-section-title">Admissions for different learning levels.</h2>
            <p class="rgs-section-text">
                Students can join according to their age, previous academic record,
                class level and school admission policy.
            </p>
        </div>

        <div class="rgs-admission-class-grid">
            @foreach([
                ['Pre-Primary', 'Early learning, basic classroom habits and confidence building.', 'bi-balloon-heart'],
                ['Primary', 'Strong foundations in reading, writing, mathematics and discipline.', 'bi-book'],
                ['Secondary', 'Exam preparation, progress review and future readiness.', 'bi-mortarboard'],
            ] as [$title, $text, $icon])
                <div class="rgs-admission-class-card" data-aos="fade-up">
                    <i class="bi {{ $icon }}"></i>
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-admission-branch-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="rgs-kicker">Choose Your Campus</span>
                <h2 class="rgs-section-title">
                    Visit your nearest Rakhshinda branch.
                </h2>
                <p class="rgs-section-text">
                    Rakhshinda Group of School has multiple branches. Parents can visit
                    the nearest campus, ask about admission availability, and get guidance
                    from the school office.
                </p>

                <div class="rgs-admission-branch-points">
                    <div>
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>Branch-wise admission support</span>
                    </div>

                    <div>
                        <i class="bi bi-building-check"></i>
                        <span>Campus visit and office guidance</span>
                    </div>

                    <div>
                        <i class="bi bi-map-fill"></i>
                        <span>Google Maps location available</span>
                    </div>
                </div>

                <a href="{{ route('branches') }}" class="rgs-btn rgs-btn-gold mt-4">
                    <span>Explore Branches</span>
                    <i class="bi bi-building"></i>
                </a>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="rgs-admission-campus-board">
                    <div class="rgs-campus-board-top">
                        <span></span>
                        <span></span>
                        <span></span>
                        <strong>Campus Admission Desk</strong>
                    </div>

                    <div class="rgs-campus-board-grid">
                        @foreach([
                            ['Campus I', 'Main Branch', 'bi-geo-alt-fill'],
                            ['Campus II', 'Gulshan-e-Bihar', 'bi-geo-alt-fill'],
                            ['Campus III', 'North Karachi', 'bi-geo-alt-fill'],
                        ] as [$campus, $label, $icon])
                            <div>
                                <i class="bi {{ $icon }}"></i>
                                <strong>{{ $campus }}</strong>
                                <span>{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-fee-note-section">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="rgs-fee-note-card rgs-fee-note-main">
                    <span class="rgs-kicker rgs-kicker-light">Fee & Registration</span>
                    <h2>Admission details are confirmed at the school office.</h2>
                    <p>
                        Fee structure, class availability, admission requirements and final
                        registration details should be confirmed directly from the relevant
                        branch office.
                    </p>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <div class="rgs-fee-note-grid">
                    <div>
                        <i class="bi bi-cash-coin"></i>
                        <strong>Fee Details</strong>
                        <span>Confirm from branch office</span>
                    </div>

                    <div>
                        <i class="bi bi-calendar-check"></i>
                        <strong>Admission Dates</strong>
                        <span>Subject to campus schedule</span>
                    </div>

                    <div>
                        <i class="bi bi-person-lines-fill"></i>
                        <strong>Student Record</strong>
                        <span>Created after registration</span>
                    </div>

                    <div>
                        <i class="bi bi-key"></i>
                        <strong>Portal Login</strong>
                        <span>Generated by admin</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="rgs-admissions-faq-section">
    <div class="container">
        <div class="rgs-section-head text-center" data-aos="fade-up">
            <span class="rgs-kicker">Admission FAQ</span>
            <h2 class="rgs-section-title">Common admission questions.</h2>
        </div>

        <div class="accordion rgs-accordion" id="admissionFaq" data-aos="fade-up">
            @foreach([
                ['How can I apply for admission?', 'You can visit the nearest campus, contact the school office and follow the official admission process.'],
                ['Which documents are required?', 'Usually B-Form or birth certificate, parent CNIC copy, student photos, previous result card and leaving certificate are required.'],
                ['Is admission available in all branches?', 'Admission availability depends on class, section and campus capacity. Please confirm from the relevant branch office.'],
                ['Will student and parent portal accounts be created?', 'Yes. After registration, admin can generate login credentials for student and parent portal access.'],
            ] as $index => [$question, $answer])
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button {{ $index ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#admissionFaq{{ $index }}">
                            {{ $question }}
                        </button>
                    </h3>

                    <div id="admissionFaq{{ $index }}" class="accordion-collapse collapse {{ $index ? '' : 'show' }}" data-bs-parent="#admissionFaq">
                        <div class="accordion-body">
                            {{ $answer }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="rgs-admissions-cta-section">
    <div class="container">
        <div class="rgs-admissions-cta-box" data-aos="fade-up">
            <div>
                <span class="rgs-kicker rgs-kicker-light">Start Admission</span>
                <h2>Ready to begin the admission process?</h2>
                <p>
                    Visit the nearest campus, contact the admission office, or explore
                    branch locations to get complete admission guidance.
                </p>
            </div>

            <div class="rgs-admissions-cta-actions">
                <a href="{{ route('branches') }}" class="rgs-btn rgs-btn-gold">
                    <span>Find Nearest Branch</span>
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
