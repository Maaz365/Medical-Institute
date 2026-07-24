<section class="about-story section-padding">

  <div class="container">

    <div class="row align-items-center gx-5">

      <h2 class="text-center" data-aos="fade-left">
        Our Story
      </h2>
      <!-- Left Image -->
      <div class="col-lg-6 mt-3">

        <div class="story-image">

          <img src="{{ asset('storage/'.$about->story_image) }}" alt="Our Institute">

          <div class="experience-badge">

            <h2>15+</h2>

            <span>Years of Excellence</span>

          </div>

        </div>

      </div>

      <!-- Right Content -->
      <div class="col-lg-6 mb-3">
        <h2 class="section-title mt-3" data-aos="fade-left">
          {{ $about->story_title }}
        </h2>
        
        <p class="section-description mt-3">
          {{ $about->story_description }}
        </p>

        <div class="row mt-3">

          <div class="col-sm-6 mb-2">

            <div class="story-feature">

              <i class="fas fa-user-doctor"></i>

              <span>Experienced Faculty</span>

            </div>

          </div>

          <div class="col-sm-6 mb-2">

            <div class="story-feature">

              <i class="fas fa-flask"></i>

              <span>Modern Laboratories</span>

            </div>

          </div>

          <div class="col-sm-6 mb-2">

            <div class="story-feature">

              <i class="fas fa-stethoscope"></i>

              <span>Practical Training</span>

            </div>

          </div>

          <div class="col-sm-6 mb-2">

            <div class="story-feature">

              <i class="fas fa-heart"></i>

              <span>Student-Centered Learning</span>

            </div>

          </div>

        </div>

        <div class="row text-center mt-4">

          <div class="col-3">

            <h3>{{$about->years}}</h3>

            <small>Years</small>

          </div>

          <div class="col-3">

            <h3>{{$about->graduates}}</h3>

            <small>Graduates</small>

          </div>

          <div class="col-3">

            <h3>{{$about->faculty}}</h3>

            <small>Faculty</small>

          </div>

          <div class="col-3">

            <h3>{{$about->satisfaction}}</h3>

            <small>Satisfaction</small>

          </div>

        </div>

      </div>

    </div>

  </div>

</section>