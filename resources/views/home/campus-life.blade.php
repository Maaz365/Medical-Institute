<section class="campus-life section-padding">
  <div class="container">
    <div class="row align-items-center g-5">
      <!-- Left Content -->
      <div class="col-lg-5">
        <span class="section-badge" data-aos="fade-left">
          Discover Our Institute
        </span>
        <h2 class="section-title mt-3" data-aos="fade-left">
          {{$homepage->video_title}}
        </h2>
        <p class="section-description mt-4">
          {{$homepage->video_description}}
        </p>
        <div class="feature-list mt-4">
          <div class="feature-item">
            <i class="fas fa-circle-check"></i>
            <span>Modern Classrooms & Laboratories</span>
          </div>
          <div class="feature-item">
            <i class="fas fa-circle-check"></i>
            <span>Experienced Medical Faculty</span>
          </div>
          <div class="feature-item">
            <i class="fas fa-circle-check"></i>
            <span>Quality Education & Practical Learning</span>
          </div>
        </div>
      </div>

      <!-- Right Video -->
      <div class="col-lg-7">
        <div class="video-box">
          <video id="campusVideo" class="w-100 rounded-4" controls preload="metadata"
            poster="{{ asset('storage/'.$homepage->video_poster) }}">
            <source src="{{ asset('storage/'.$homepage->video_file) }}" type="video/mp4">
          </video>
          <button id="playVideo" class="play-button">
            <i class="fas fa-play"></i>
          </button>
        </div>
      </div>
    </div>
  </div>

</section>

@push('scripts')
  <script>
    const video = document.getElementById('campusVideo');
    const button = document.getElementById('playVideo');

    button.addEventListener('click', () => {
      video.play();
      button.style.display = 'none';
    });

    video.addEventListener('pause', () => {
      button.style.display = 'flex';
    });

    video.addEventListener('ended', () => {
      button.style.display = 'flex';
    });

  </script>
@endpush