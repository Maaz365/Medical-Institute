<section class="hero" data-aos="zoom-in">

    <div class="container">

        <div class="row align-items-center justify-content-center mt-5" style="min-height: 90vh">

            <!-- Left Content -->
            <div class="col-lg-6">

                <h1 data-aos="fade-left">
                    {{ $homepage->hero_title }}
                </h1>

                <span class="section-title mt-4" data-aos="fade-left">

                    {{ $homepage->hero_subtitle }}

                </span>

                <p class="hero-text mt-4">
                    We prepare future healthcare professionals through
                    modern education, experienced instructors,
                    practical training, and academic excellence.
                </p>

                <div class="hero-buttons mt-5">

                    <a href="{{ route('applications.create') }}" class="btn-primary-custom">

                        {{ $homepage->hero_button_text }}

                    </a>

                    <a href="{{ route('programs') }}" class="btn-outline-custom">

                        Explore Programs

                    </a>

                </div>

            </div>

            <!-- Right Image -->
            <div class="col-lg-6">
                <div class="hero-image-wrapper">
                    <img src="{{ asset('storage/'.$homepage->hero_image) }}" class="img-fluid hero-image" alt="Medical Students">
                </div>
            </div>

        </div>

    </div>

</section>