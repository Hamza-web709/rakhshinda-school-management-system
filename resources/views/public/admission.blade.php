@extends('layouts.public')
@section('title', 'Admission - Rakhshinda Public Secondary School')
@section('content')
<section class="ss-inner-hero admission-hero">
    <div class="ss-inner-hero-pattern"></div>
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-up">
                <nav class="ss-inner-hero-breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>/</span>
                    <span>Admission</span>
                </nav>
                <div class="ss-inner-hero-badge">
                    <img src="{{ asset('assets/images/rps-logo.png') }}" alt="Rakhshinda Public Secondary School logo">
                    <span>ADMISSIONS OPEN</span>
                </div>
                <h1 class="ss-inner-hero-title">Start your child's learning journey with confidence</h1>
                <p class="ss-inner-hero-text">Apply for admission through a simple process designed to guide parents clearly from application to enrollment.</p>
                <div class="ss-inner-hero-actions">
                    <a href="#admission-form" class="btn ss-btn-primary btn-lg"><i class="bi bi-send-check me-2"></i>Apply Now</a>
                    <a href="#documents" class="btn ss-btn-white btn-lg"><i class="bi bi-folder-check me-2"></i>Required Documents</a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="ss-inner-hero-visual ss-admission-visual">
                    <div class="ss-admission-process-card">
                        <span>Admission Process</span>
                        @foreach([
                            ['01', 'Submit Form'],
                            ['02', 'Document Review'],
                            ['03', 'Confirmation'],
                            ['04', 'Enrollment'],
                        ] as [$step, $label])
                            <div><strong>{{ $step }}</strong><p>{{ $label }}</p></div>
                        @endforeach
                    </div>
                    <div class="ss-form-preview-card">
                        <strong>Application Preview</strong>
                        <span>Student Name</span>
                        <span>Class Applying For</span>
                        <span>Phone Number</span>
                        <button type="button">Apply</button>
                    </div>
                    <div class="ss-inner-mini-card admission-mini-1"><i class="bi bi-ui-checks"></i>Simple Process</div>
                    <div class="ss-inner-mini-card admission-mini-2"><i class="bi bi-person-heart"></i>Parent Support</div>
                    <div class="ss-inner-mini-card admission-mini-3"><i class="bi bi-cash-coin"></i>Fee Guidance</div>
                    <div class="ss-inner-mini-card admission-mini-4"><i class="bi bi-lightning-charge"></i>Quick Response</div>
                </div>
            </div>
        </div>
    </div>
    <div class="ss-inner-hero-wave"></div>
</section>

<section class="ss-section">
    <div class="container">
        <div class="row g-4">
            @foreach([
                ['1', 'Submit Application', 'Share student and guardian details through the admission interest form.'],
                ['2', 'Office Review', 'The school office reviews class availability and applicant information.'],
                ['3', 'Interview and Documents', 'Bring required documents and complete the admission discussion.'],
                ['4', 'Confirmation', 'Complete fee formalities and receive school joining guidance.'],
            ] as [$step, $title, $text])
                <div class="col-md-6 col-lg-3" data-aos="fade-up">
                    <div class="ss-step-card">
                        <strong>{{ $step }}</strong>
                        <h2>{{ $title }}</h2>
                        <p>{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="ss-section ss-section-soft" id="documents">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="ss-card h-100">
                    <span class="ss-kicker">Documents</span>
                    <h2>Required documents</h2>
                    <div class="ss-check-list">
                        @foreach(['Student birth certificate or B-form', 'Parent or guardian CNIC copy', 'Previous school leaving certificate if applicable', 'Recent passport-size photographs', 'Previous academic result if available'] as $document)
                            <span><i class="bi bi-check-circle"></i>{{ $document }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="ss-card h-100">
                    <span class="ss-kicker">Fee Overview</span>
                    <h2>Transparent school office guidance</h2>
                    <div class="row g-3">
                        @foreach([
                            ['Admission', 'One-time office process'],
                            ['Monthly', 'Class-wise tuition guidance'],
                            ['Exam', 'As per academic schedule'],
                        ] as [$title, $text])
                            <div class="col-md-4"><div class="ss-mini-metric"><strong>{{ $title }}</strong><span>{{ $text }}</span></div></div>
                        @endforeach
                    </div>
                    <p class="text-muted mt-3 mb-0">Final fee details are confirmed by the school office according to class, section, and current policy.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ss-section" id="admission-form">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="col-lg-7" data-aos="fade-up">
                <div class="ss-form-card">
                    <span class="ss-kicker">Admission Form</span>
                    <h2>Submit admission interest</h2>
                    <form method="POST" action="#" data-placeholder-form class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label required" for="student_name">Student Name</label>
                            <input id="student_name" name="student_name" class="form-control" value="{{ old('student_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required" for="guardian_name">Parent/Guardian Name</label>
                            <input id="guardian_name" name="guardian_name" class="form-control" value="{{ old('guardian_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required" for="class_applying">Class Applying For</label>
                            <select id="class_applying" name="class_applying" class="form-select" required>
                                <option value="">Select class</option>
                                @foreach(['Nursery', 'KG', 'Class 1', 'Class 2', 'Class 3', 'Class 4', 'Class 5', 'Class 6', 'Class 7', 'Class 8', 'Class 9', 'Class 10'] as $class)
                                    <option value="{{ $class }}" @selected(old('class_applying') === $class)>{{ $class }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required" for="phone">Phone Number</label>
                            <input id="phone" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email Address</label>
                            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="previous_school">Previous School</label>
                            <input id="previous_school" name="previous_school" class="form-control" value="{{ old('previous_school') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="address">Address</label>
                            <textarea id="address" name="address" rows="3" class="form-control">{{ old('address') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="message">Message / Notes</label>
                            <textarea id="message" name="message" rows="4" class="form-control">{{ old('message') }}</textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn ss-btn-primary btn-lg" type="submit"><i class="bi bi-send-check me-2"></i>Submit Application</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5" data-aos="fade-left">
                <div class="ss-status-card">
                    <span class="ss-kicker">Application Status</span>
                    <h2>What happens after submission</h2>
                    <div class="ss-status-list">
                        <div><span></span><strong>Submitted</strong><small>Application details received</small></div>
                        <div><span></span><strong>Under Review</strong><small>Office checks availability</small></div>
                        <div><span></span><strong>Contacted</strong><small>Family invited for next steps</small></div>
                    </div>
                    <a href="{{ route('contact') }}" class="btn ss-btn-soft w-100 mt-3">Contact School Office</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
