<section class="featured-programs section-padding mt-5">

    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title mt-2" data-aos="fade-left">
                Our Most Popular Programs
            </h2>
        </div>

        <div class="row g-4">
            @foreach($featuredPrograms as $program)
                <div class="col-lg-3">
                    <div class="featured-program-card" data-aos="fade-up">

                        <div class="program-image">
                            <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->name }}">
                            <span class="program-duration">
                                {{ $program->duration }}
                            </span>
                        </div>

                        <div class="program-body">
                            <div class="program-meta">
                                <span>
                                    <i class="fas fa-laptop-house"></i>
                                    {{ $program->study_mode }}
                                </span>
                            </div>
                            <h3>
                                {{ $program->name }}
                            </h3>
                            <p>
                                {{ Str::limit($program->description, 120) }}
                            </p>
                            <a href="{{ route('programs.show', $program) }}" class="btn-primary-custom">
                                Program Details
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>

    </div>

</section>