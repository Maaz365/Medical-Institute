<section class="contact-hero" data-aos="zoom-in">
    <div class="container">
        <span class="section-badge bg-white text-primary" data-aos="fade-left">
            {{ $contact->hero_badge }}
        </span>
        <h1 class="mt-4" data-aos="fade-left">
            {{ $contact->hero_title }}
        </h1>
        <p class="mt-4">
            {{ $contact->hero_description }}
        </p>
    </div>
</section>


<section class="quick-contact">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-4">
                <div class="quick-contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <small>Call Us</small>
                        <h5>{{ $contact->phone }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="quick-contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <small>Email</small>
                        <h5>{{ $contact->email }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="quick-contact-item">
                    <i class="fas fa-location-dot"></i>
                    <div>
                        <small>Visit Us</small>
                        <h5>{{ $contact->location }}</h5>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="contact-main section-padding">

    <div class="container">

        <div class="text-center mb-5">
            <h1>
                {{ $contact->hero_badge }}
            </h1>
            <h2 class="section-title mt-3" data-aos="fade-left">
                {{ $contact->form_title }}
            </h2>
            <p class="section-description mx-auto">
                {{ $contact->form_description }}
            </p>
        </div>

        <div class="row g-5 align-items-stretch d-flex align-items-center justify-content-center">
            <div class="col-lg-9">

                <div class="contact-info-showcase h-100">

                    <span class="section-badge mb-3">
                        Get In Touch
                    </span>

                    <h2 class="mb-3">
                        We're Ready to Help You
                    </h2>

                    <p class="text-muted mb-5">
                        Whether you're interested in admissions, professional healthcare
                        training, or simply need more information, our team is always
                        available to assist you.
                    </p>

                    <div class="row g-4">

                        <div class="col-md-6">

                            <div class="contact-feature-card">

                                <div class="feature-icon">
                                    <i class="fas fa-phone"></i>
                                </div>

                                <h5>Call Us</h5>

                                <p>
                                    Speak directly with our admissions office.
                                </p>

                                <a href="tel:{{ $contact->phone }}" class="btn btn-primary rounded-pill px-4">

                                    {{ $contact->phone }}

                                </a>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="contact-feature-card">

                                <div class="feature-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>

                                <h5>Email Us</h5>

                                <p>
                                    Send us your questions anytime.
                                </p>

                                <a href="mailto:{{ $contact->email }}"
                                    class="btn btn-outline-primary rounded-pill px-4">

                                    {{ $contact->email }}

                                </a>

                            </div>

                        </div>

                        <div class="col-12">

                            <div class="visit-card">

                                <i class="fas fa-location-dot"></i>

                                <div>

                                    <h5 class="mb-2">

                                        Visit Our Campus

                                    </h5>

                                    <p class="mb-2">

                                        {{ $contact->address }}

                                    </p>

                                    <small class="text-muted">

                                        {{ $contact->office_days }} • {{ $contact->office_hours }}

                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>