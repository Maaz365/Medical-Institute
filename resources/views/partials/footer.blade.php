<footer class="footer">

    <div class="container">

        <div class="row gy-5">

            <!-- Institute Info -->
            <div class="col-lg-5">

                <div class="footer-logo d-flex align-items-center mb-3">

                    <img src="{{ asset('images/logo.png') }}" alt="Logo">

                    <div class="ms-3">

                        <h4>Medical Institute</h4>

                        <span>Today's Knowledge, Tomorrow's Success</span>

                    </div>

                </div>

                <p class="footer-text">

                    Preparing future healthcare professionals through quality education,
                    practical training, and academic excellence. Our mission is to empower
                    students with the knowledge and practical skills needed to serve society.

                </p>

                <h6 class="mt-4 text-light mb-3">Follow Us</h6>

                <div class="social-icons">

                    <a href="https://www.facebook.com/profile.php?id=100068310900053" target="_blank"><i class="fab fa-facebook-f"></i></a>

                    <a href="https://www.youtube.com/@kabulOnline.Institute" target="_blank"><i class="fab fa-youtube"></i></a>

                    <a href="#"><i class="fab fa-instagram"></i></a>

                    <a href="#"><i class="fab fa-linkedin-in"></i></a>

                </div>

            </div>

            <!-- Quick Links -->
            <div class="col-lg-3">

                <h4 class="footer-title">

                    Quick Links

                </h4>

                <ul class="footer-links list-unstyled">

                    <li>
                        <a href="{{ route('home') }}">
                            <i class="fas fa-house"></i>
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('about') }}">
                            <i class="fas fa-circle-info"></i>
                            About Us
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('programs') }}">
                            <i class="fas fa-user-graduate"></i>
                            Programs
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('news') }}">
                            <i class="fas fa-newspaper"></i>
                            News
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('contact') }}">
                            <i class="fas fa-phone"></i>
                            Contact
                        </a>
                    </li>

                </ul>

            </div>

            <!-- Contact -->
            <div class="col-lg-4">

                <h4 class="footer-title">

                    Contact Information

                </h4>

                <div class="contact-list">

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-location-dot"></i>
                        </div>
                        <div>
                            {{ $contact?->address }}
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            {{ $contact?->phone }}
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            {{ $contact?->email }}
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            {{ $contact?->office_days }} <br>
                            {{ $contact?->office_hours }}
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <hr>

        <div class="footer-bottom d-flex justify-content-between flex-wrap">

            <p>

                © {{ date('Y') }} Medical Institute. All Rights Reserved.

            </p>

            <div>

                <a href="#">Privacy Policy</a>

                <span class="mx-2">|</span>

                <a href="#">Terms & Conditions</a>

            </div>

        </div>

    </div>

</footer>