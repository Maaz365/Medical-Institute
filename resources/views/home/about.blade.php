<section class="about section-padding py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <!-- Left Image -->
            <div class="col-lg-6">
                <div class="about-image" data-aos="fade-up">
                    <img src="{{ asset('storage/'.$homepage->about_image) }}"
                        class="img-fluid rounded-4"
                        alt="About Institute">
                    <div class="experience-box">
                        <h2>10+</h2>
                        <p>Years of Excellence</p>
                    </div>
                </div>
            </div>

            <!-- Right Content -->
            <div class="col-lg-6">
                <span class="section-badge" data-aos="fade-left">
                    About Our Institute
                </span>
                <h2 class="section-title mt-3" data-aos="fade-left">
                    {{$homepage->about_title}}
                </h2>
                <p class="section-text mt-4">
                    {{$homepage->about_description}}

                </p>
                <div class="about-features mt-4">
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Experienced & Qualified Faculty</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Modern Laboratories & Equipment</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Practical Clinical Training</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Supportive Learning Environment</span>
                    </div>
                </div>

                <a href="{{ route('about') }}" class="btn-primary-custom mt-4 d-inline-block">
                    Learn More
                </a>

            </div>
        </div>
    </div>
</section>