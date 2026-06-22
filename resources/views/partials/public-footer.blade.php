    <footer class="rgs-footer">
    <div class="rgs-footer-glow rgs-footer-glow-one"></div>
    <div class="rgs-footer-glow rgs-footer-glow-two"></div>

    <div class="rgs-footer-container">

        <!-- Top CTA -->
        <div class="rgs-footer-cta">
            <div class="rgs-footer-cta-content">
                <span class="rgs-footer-badge">Admissions Open</span>
                <h2>Ready to give your child a better tomorrow?</h2>
                <p>
                    Explore Rakhshinda Group of School and connect with our admission office
                    for branch details, admission process and student guidance.
                </p>
            </div>

            <div class="rgs-footer-cta-actions">
                <a href="{{ route('admissions') ?? '#' }}" class="rgs-footer-primary-btn">
                    Apply for Admission
                </a>
                <a href="{{ route('contact') ?? '#' }}" class="rgs-footer-secondary-btn">
                    Contact Us
                </a>
            </div>
        </div>

        <!-- Main Footer Grid -->
        <div class="rgs-footer-grid">

            <!-- Brand Column -->
            <div class="rgs-footer-brand-col">
                <a href="{{ route('home') ?? '#' }}" class="rgs-footer-brand">
                    <img src="{{ asset('assets/images/rps-logo.png') }}" alt="Rakhshinda Group of School Logo">
                    <div>
                        <strong>Rakhshinda</strong>
                        <span>Group of School</span>
                    </div>
                </a>

                <p class="rgs-footer-about">
                    A trusted educational institution focused on discipline, confidence,
                    academic growth and character building for a better tomorrow.
                </p>

                <div class="rgs-footer-socials">
                    <a href="https://www.facebook.com/people/Rakhshinda-Public-School/100057570874302/" target="_blank" aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://www.youtube.com/@rakhshindagroupofschool7376" target="_blank" aria-label="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>
                    <a href="{{ route('contact') ?? '#' }}" aria-label="Contact">
                        <i class="bi bi-envelope-fill"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="rgs-footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="{{ route('home') ?? '#' }}">Home</a></li>
                    <li><a href="{{ route('about') ?? '#' }}">About Us</a></li>
                    <li><a href="{{ route('branches') ?? '#' }}">Our Branches</a></li>
                    <li><a href="{{ route('gallery') ?? '#' }}">Gallery</a></li>
                    <li><a href="{{ route('contact') ?? '#' }}">Contact</a></li>
                </ul>
            </div>

            <!-- School Links -->
            <div class="rgs-footer-col">
                <h3>School</h3>
                <ul>
                    <li><a href="{{ route('academics') ?? '#' }}">Academics</a></li>
                    <li><a href="{{ route('admissions') ?? '#' }}">Admissions</a></li>
                </ul>
            </div>

            <!-- Portal Links -->
            <div class="rgs-footer-col">
                <h3>Portal</h3>
                <ul>
                    <li><a href="{{ route('login') ?? '#' }}">Admin Login</a></li>
                    <li><a href="{{ route('login') ?? '#' }}">Student Login</a></li>
                    <li><a href="{{ route('login') ?? '#' }}">Teacher Login</a></li>
                    <li><a href="{{ route('login') ?? '#' }}">Parent Login</a></li>
                </ul>
            </div>

            <!-- Contact Column -->
            <div class="rgs-footer-col rgs-footer-contact">
                <h3>Contact Info</h3>

                <div class="rgs-footer-contact-item">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>3 campuses across Karachi, Pakistan</span>
                </div>

                <div class="rgs-footer-contact-item">
                    <i class="bi bi-telephone-fill"></i>
                    <span>Contact number will be updated soon</span>
                </div>

                <div class="rgs-footer-contact-item">
                    <i class="bi bi-envelope-fill"></i>
                    <span>info@rakhshindaschool.edu.pk</span>
                </div>

                <a href="{{ route('contact') ?? '#' }}" class="rgs-footer-map-link">
                    View Branch Details
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

        </div>

        <!-- Branch Strip -->
        <div class="rgs-footer-branches">
            <span>Campus I / Main Branch - Orangi Town, Sector 13/D Campus</span>
            <span>Campus II - Orangi Town, Gulshan-e-Bihar Campus</span>
            <span>Campus III - North Karachi, Sector 7D/2 Campus</span>
        </div>

        <!-- Bottom Bar -->
        <div class="rgs-footer-bottom">
            <p>
                &copy; <span id="rgsCurrentYear"></span> Rakhshinda Group of School. All rights reserved.
            </p>

            <div class="rgs-footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms & Conditions</a>
                <a href="{{ route('login') ?? '#' }}">Portal Login</a>
            </div>
        </div>

    </div>
</footer>
