<section class="page-hero" style="background-image:
    linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)),
    url('{{ asset('storage/' . $about->hero_image) }}');" data-aos="zoom-in">

    <div class="page-overlay"></div>

    <div class="container">

        <div class="page-hero-content" data-aos="fade-left">

            <h1>
                {{ $about->hero_title }}
            </h1>
            <span class="section-title text-light mb-2" data-aos="fade-left">
                {{ $about->hero_subtitle }}
            </span>
            <p>
                Learn about our journey, our vision, and our commitment to
                preparing compassionate and highly skilled healthcare professionals.
            </p>

            <nav>
                <ol class="breadcrumb justify-content-center mt-4">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">
                            Home
                        </a>
                    </li>
                    <li class="breadcrumb-item active">
                        About
                    </li>
                </ol>
            </nav>

        </div>
    </div>

</section>