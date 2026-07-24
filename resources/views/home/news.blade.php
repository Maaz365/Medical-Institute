<section class="news section-padding">
    <div class="container">
        <div class="section-header">
            <h1 class="text-center" data-aos="fade-left">
                Latest News
            </h1>
            <h2 class="section-title mt-3 text-center" data-aos="fade-left">
                News & Announcements
            </h2>
            <p class="section-description mx-auto mt-3 text-center">
                Stay informed about the latest events, announcements,
                workshops, and activities happening at our institute.
            </p>
        </div>

        <div class="row g-4">
            @foreach($news as $item)
                <div class="col-lg-4 col-md-6">
                    <div class="news-card" data-aos="fade-up">
                        <div class="news-image">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}">
                        </div>
                        <div class="news-content">
                            <span class="news-date">
                                <i class="fas fa-calendar-alt me-2"></i>
                                {{ $item->published_at && '' }}
                            </span>
                            <h4>
                                {{ $item->title }}
                            </h4>
                            <p>
                                {{ $item->short_description }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('news') }}" class="btn-outline-custom">
                View All News
            </a>
        </div>
    </div>
</section>