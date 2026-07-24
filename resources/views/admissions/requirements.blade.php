<section class="requirements py-5">

  <div class="container">

    <div class="text-center mb-4">

      <h1 data-aos="fade-left">

        Admissions

      </h1>

      <h2 class="section-title mt-2" data-aos="fade-left">

        Admission Requirements

      </h2>

      <p class="section-description mx-auto">

        Begin your educational journey by preparing the required documents
        and completing a simple registration process.

      </p>

    </div>

    <div class="row g-4 justify-content-center">

      <!-- Required Documents -->
        <div class="col-lg-8">
          <div class="requirement-card">
            <div class="requirement-header">
              <div class="requirement-icon">
                <i class="fas fa-file-alt"></i>
              </div>
              <h3>Required Documents</h3>
            </div>
            <ul class="requirement-list">
              @foreach($requirements as $requirement)
                <li>
                  <i class="fas fa-circle-check"></i>
                  {{ $requirement->title }}
                </li>
              @endforeach
            </ul>
          </div>
        </div>

    </div>

  </div>

</section>