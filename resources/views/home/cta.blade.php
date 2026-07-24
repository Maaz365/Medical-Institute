<section class="cta section-padding">
    <div class="container">
        <div class="cta-content" data-aos="flip-up">
            <span class="section-badge bg-white text-primary" data-aos="fade-left">
                Admissions Open
            </span>
            <h2 class="mt-4" data-aos="fade-left">
                {{$homepage->cta_title}}          
            </h2>
            <p class="mt-3">
                {{$homepage->cta_description}}
            </p>
            <div class="cta-buttons mt-5">
                <a href="{{ route('applications.create') }}" class="btn-light-custom">
                    Apply Now
                </a>
                <a href="{{ route('contact') }}" class="btn-outline-light-custom">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>