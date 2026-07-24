@php

$testimonials = [

    [
        'name' => 'Ahmad Khan',
        'program' => 'Nursing Graduate',
        'image' => 'images/student1.jpg',
        'message' => 'The instructors were supportive, and the practical training helped me become confident in my profession.'
    ],

    [
        'name' => 'Fatima Ahmad',
        'program' => 'Midwifery Student',
        'image' => 'images/student2.jpg',
        'message' => 'Studying here has been an amazing experience. The modern classrooms and practical sessions made learning enjoyable.'
    ],

    [
        'name' => 'Ali Rahman',
        'program' => 'Nursing Student',
        'image' => 'images/student3.jpg',
        'message' => 'This institute gave me both theoretical knowledge and practical skills that prepared me for my future career.'
    ]

];

@endphp

<section class="testimonials py-5">
    <div class="container">
        <div class="section-header">
            <h1 class="text-center" data-aos="fade-left">
                Testimonials
            </h1>
            <h2 class="section-title mt-3 text-center" data-aos="fade-left">
                What Our Students Say
            </h2>
            <p class="section-description mx-auto mt-3 text-center">
                Hear from students and graduates about their experiences,
                learning journey, and professional growth.
            </p>
        </div>

        <div class="row g-4">
            @foreach($testimonials as $testimonial)
            <div class="col-lg-4" data-aos="zoom-in">
                <div class="testimonial-card">
                    <div class="stars mb-3">
                        @for($i=0;$i<5;$i++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <p class="testimonial-text">
                        "{{ $testimonial['message'] }}"
                    </p>
                    <div class="testimonial-user">
                        <img src="{{ asset($testimonial['image']) }}"
                             alt="{{ $testimonial['name'] }}">
                        <div>
                            <h5>{{ $testimonial['name'] }}</h5>
                            <span>{{ $testimonial['program'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>