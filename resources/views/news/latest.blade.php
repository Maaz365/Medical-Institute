<section class="news-section section-padding mt-5">

  <div class="container">

    <div class="text-center mb-5" data-aos="fade-left">

      <h1>

        Latest Updates

      </h1>

      <h2 class="section-title mt-3" data-aos="fade-left">

        Recent Announcements

      </h2>

      <p class="section-description mx-auto">

        Explore the latest registration opportunities,
        educational programs, and important updates
        from our institute.

      </p>

    </div>

    <div class="row g-4">

      <!-- Announcement 1 -->

      <div class="col-lg-4" data-aos="fade-up">

        <div class="announcement-card" data-bs-toggle="modal" data-bs-target="#announcementModal"
          data-image="{{ asset('images/news/news1.jpg') }}">

          <img src="{{ asset('images/news/news1.jpg') }}" alt="Announcement" class="announcement-image">

          <div class="announcement-overlay">

            <i class="fas fa-eye"></i>

            <span>
              View Announcement</span>

          </div>

        </div>

      </div>

      <!-- Announcement 2 -->

      <div class="col-lg-4" data-aos="fade-up">

        <div class="announcement-card" data-bs-toggle="modal" data-bs-target="#announcementModal"
          data-image="{{ asset('images/news/news2.jpg') }}">

          <img src="{{ asset('images/news/news2.jpg') }}" alt="Announcement" class="announcement-image">

          <div class="announcement-overlay">

            <i class="fas fa-eye"></i>

            <span>
              View Announcement</span>
          </div>

        </div>

      </div>

      <!-- Announcement 3 -->
      <div class="col-lg-4" data-aos="fade-up">
        <div class="announcement-card" data-bs-toggle="modal" data-bs-target="#announcementModal"
          data-image="{{ asset('images/news/news3.jpg') }}">
          <img src="{{ asset('images/news/news3.jpg') }}" alt="Announcement" class="announcement-image">
          <div class="announcement-overlay">
            <i class="fas fa-eye"></i>
            <span>
              View Announcement</span>
          </div>
        </div>
      </div>
      
    </div>


    <div class="text-center mt-5">
      <a href="{{ route('applications.create') }}" class="btn-primary-custom me-3">
        Apply Now
      </a>
      <a href="{{ route('contact') }}" class="btn-outline-custom">
        Contact Admissions
      </a>
    </div>

  </div>
</section>



<div class="modal fade" id="announcementModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content border-0 bg-transparent">
      <button type="button" class="btn-close btn-close-white ms-auto m-3" data-bs-dismiss="modal">
      </button>
      <img id="modalAnnouncementImage" src="" class="img-fluid rounded-4">
    </div>

  </div>

</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('announcementModal');
    modal.addEventListener('show.bs.modal', function (event) {
      const card = event.relatedTarget;
      const image = card.getAttribute('data-image');
      document.getElementById('modalAnnouncementImage').src = image;
    });
  });
</script>