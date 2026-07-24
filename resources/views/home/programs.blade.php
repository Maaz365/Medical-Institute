<section class="programs section-padding bg-light-section">
    <div class="container">
        <div class="section-header">
            <h1 class="text-center" data-aos="fade-left">
                Academic Programs
            </h1>
            <h2 class="section-title mt-3 text-center" data-aos="fade-left">
                Your Professional Journey Starts Here
            </h2>
            <p class="section-description mx-auto mt-3 text-center">
                Discover our academic programs designed to prepare students
                with theoretical knowledge and practical healthcare experience.
            </p>
        </div>

        <div class="row g-4">
            @foreach($programs as $program)
                <div class="col-lg-3 col-md-6">
                    <div class="program-card" data-aos="fade-up">
                        <img src="{{ asset('storage/'.$program->image) }}"
                             class="program-image"
                             alt="{{ $program->name }}">
                        <div class="program-overlay"></div>
                        <div class="program-content">
                            <span class="duration-badge">
                                {{ $program->duration }}
                            </span>
                            <h4>
                                {{ $program->name }}
                            </h4>
                            <p>
                                {{ $program->description }}
                            </p>
                            <a href="{{ route('programs.show', $program) }}"
                               class="program-link">
                                Learn More
                                <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('programs') }}" class="btn-outline-custom">
                View All Programs
            </a>
        </div>

    </div>
</section>