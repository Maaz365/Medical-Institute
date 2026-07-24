@extends('layouts.website')
@section('content')
  <section class="apply-hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7">
          <span class="hero-badge">
            <i class="fas fa-graduation-cap me-2"></i>
            Online Admission
          </span>
          <h1>
            Your Healthcare Career
            Starts Here.
          </h1>
          <p>
            Join one of Afghanistan's leading medical institutes.
            Complete your application in just a few minutes.
          </p>
          <div class="hero-stats">
            <div>
              <h3>{{ $about->graduates ?? '1200+' }}</h3>
              <span>Graduates</span>
            </div>
            <div>
              <h3>{{ $programs->count() }}</h3>
              <span>Programs</span>
            </div>
            <div>
              <h3>98%</h3>
              <span>Success Rate</span>
            </div>
          </div>
        </div>
        <div class="col-lg-5 text-center">
          <div class="hero-circle">
            <i class="fas fa-user-doctor"></i>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="progress-section">
    <div class="container">
      <div class="application-progress">
        <div class="step active">
          <div class="circle">
            1
          </div>
          <p>Personal</p>
        </div>
        <div class="line"></div>
        <div class="step">
          <div class="circle">
            2
          </div>
          <p>Academic</p>
        </div>
        <div class="line"></div>
        <div class="step">
          <div class="circle">
            3
          </div>
          <p>Documents</p>
        </div>
        <div class="line"></div>
        <div class="step">
          <div class="circle">
            4
          </div>
          <p>Review</p>
        </div>
      </div>
    </div>
  </section>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-9 col-lg-10">
        <!-- All form steps go here -->
        <form action="{{ route('applications.store') }}" method="POST" enctype="multipart/form-data">

          @csrf
          {{-- step 1 --}}
          <div class="form-step active" id="step1">
            <div class="premium-card">
              <div class="step-header">
                <div class="step-icon">
                  <i class="fas fa-user-graduate"></i>
                </div>
                <div>
                  <span class="step-number">
                    STEP 01
                  </span>
                  <h2>
                    Personal Information
                  </h2>
                  <p>
                    Tell us a little about yourself before continuing to the academic information.
                  </p>
                </div>
              </div>
              <div class="row g-4 mt-2">
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="full_name" name="full_name" placeholder="Full Name"
                      required>
                    <label for="full_name">
                      Full Name
                    </label>
                  </div>
                  <small class="text-danger d-none" id="full_name_error">
                    Please enter your full name.
                  </small>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="father_name" name="father_name" placeholder="Father Name"
                      required>
                    <label for="father_name">
                      Father's Name
                    </label>
                  </div>
                  <small class="text-danger d-none" id="father_name_error">
                    Please enter your father's name.
                  </small>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone">
                    <label for="phone">
                      Phone Number
                    </label>
                  </div>
                  <small class="text-danger d-none" id="phone_error">
                    Phone number is required.
                  </small>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email">
                    <label for="email">
                      Email Address
                    </label>
                  </div>
                  <small class="text-danger d-none" id="email_error">
                    Email Address is required.
                  </small>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <select class="form-select" id="gender" name="gender">
                      <option value="">Select Gender</option>
                      <option>Male</option>
                      <option>Female</option>
                    </select>
                    <label for="gender">
                      Gender
                    </label>
                  </div>
                  <small class="text-danger d-none" id="gender_error">
                    Please select your gender.
                  </small>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="date" class="form-control" id="dob" name="date_of_birth">
                    <label for="dob">
                      Date of Birth
                    </label>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-floating">
                    <textarea class="form-control address-box" placeholder="Address" id="address"
                      name="address"></textarea>
                    <label for="address">
                      Home Address
                    </label>
                  </div>
                </div>
              </div>
              <div class="text-end mt-5">
                <button type="button" class="btn-next" data-next="2">
                  Continue
                  <i class="fas fa-arrow-right ms-2"></i>
                </button>
              </div>
            </div>
          </div>

          {{-- step 2 --}}
          <div class="form-step" id="step2">
            <div class="premium-card">
              <div class="step-header">
                <div class="step-icon">
                  <i class="fas fa-book-medical"></i>
                </div>
                <div>
                  <span class="step-number">STEP 02</span>
                  <h2>Academic Information</h2>
                  <p>
                    Select your desired program and provide your educational background.
                  </p>
                </div>
              </div>
              <h5 class="mb-4">
                Choose Your Program
              </h5>
              <div class="row g-4">
                @foreach($programs as $program)
                  <div class="col-lg-4 col-md-6">
                    <label class="program-card">
                      <input type="radio" name="program_id" id="program" value="{{ $program->id }}" hidden>
                      <div class="program-card-body">
                        <div class="program-icon">
                          <i class="fas fa-user-doctor"></i>
                        </div>
                        <h4>
                          {{ $program->name }}
                        </h4>
                        <span class="duration">
                          {{ $program->duration }}
                        </span>
                        <small>
                          {{ $program->study_mode }}
                        </small>
                      </div>
                    </label>
                  </div>
                  <small class="text-danger d-none" id="program_error">
                    Please choose a program.
                  </small>
                @endforeach
              </div>
              <div class="row mt-5 g-4">
                <div class="col-md-6">
                  <div class="form-floating">
                    <input class="form-control" id="education_level" name="education_level" placeholder="Education Level">
                    <label>
                      Education Level
                    </label>
                  </div>
                  <small class="text-danger d-none" id="education_error">
                    Please enter your education level.
                  </small>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input class="form-control" id="graduation_year" name="graduation_year" type="number">
                    <label>
                      Graduation Year
                    </label>
                  </div>
                  <small class="text-danger d-none" id="graduation_error">
                    Please enter your graduation year.
                  </small>
                </div>
              </div>
              <div class="d-flex justify-content-between mt-5">
                <button type="button" class="btn-back" data-back="1">
                  <i class="fas fa-arrow-left me-2"></i>
                  Back
                </button>
                <button type="button" class="btn-next" data-next="3">
                  Continue
                  <i class="fas fa-arrow-right ms-2"></i>
                </button>
              </div>
            </div>
          </div>

          {{-- STEP 3 --}}
          <div class="form-step" id="step3">
            <div class="premium-card">
              <div class="step-header">
                <div class="step-icon">
                  <i class="fas fa-file-upload"></i>
                </div>
                <div>
                  <span class="step-number">
                    STEP 03
                  </span>
                  <h2>
                    Upload Documents
                  </h2>
                  <p>
                    Please upload clear and readable copies of your required documents.
                  </p>
                </div>
              </div>
              <div class="row g-4">
                <!-- Passport Photo -->
                <div class="col-md-6">
                  <div class="upload-card">
                    <i class="fas fa-image"></i>
                    <h5>Photo</h5>
                    <small>JPG, PNG</small>
                    <input type="file" name="photo" class="form-control mt-3" id="photo" accept="image/*">
                    <small class="text-danger d-none" id="photo_error">
                      Photo is required.
                    </small>
                  </div>
                </div>
                <!-- Tazkira -->
                <div class="col-md-6">
                  <div class="upload-card">
                    <i class="fas fa-id-card"></i>
                    <h5>Tazkira</h5>
                    <small>PDF / JPG</small>
                    <input type="file" name="tazkira" id="tazkira" class="form-control mt-3">
                    <small class="text-danger d-none" id="tazkira_error">
                      Tazkira is required.
                    </small>
                  </div>
                </div>
                <!-- Transcript -->
                <div class="col-md-6">
                  <div class="upload-card">
                    <i class="fas fa-file-lines"></i>
                    <h5>Transcript</h5>
                    <small>PDF</small>
                    <input type="file" name="transcript" id="transcript" class="form-control mt-3">
                    <small class="text-danger d-none" id="transcript_error">
                      Transcript is required.
                    </small>
                  </div>
                </div>
                <!-- Certificate -->
                <div class="col-md-6">
                  <div class="upload-card">
                    <i class="fas fa-certificate"></i>
                    <h5>Certificate (Optional)</h5>
                    <small>PDF</small>
                    <input type="file" name="certificate" class="form-control mt-3">
                  </div>
                </div>
              </div>
              <div class="d-flex justify-content-between mt-5">
                <button type="button" class="btn-back" data-back="2">
                  <i class="fas fa-arrow-left me-2"></i>
                  Back
                </button>
                <button type="button" class="btn-next" data-next="4">
                  Continue
                  <i class="fas fa-arrow-right ms-2"></i>
                </button>
              </div>
            </div>
          </div>

          {{-- STEP 4 --}}
          <div class="form-step" id="step4">
            <div class="premium-card">
              <div class="step-header">
                <div class="step-icon">
                  <i class="fas fa-circle-check"></i>
                </div>
                <div>
                  <span class="step-number">STEP 04</span>
                  <h2>Review & Submit</h2>
                  <p>
                    Please review your information before submitting your application.
                  </p>
                </div>
              </div>
              <div class="review-box">
                <div class="review-item">
                  <strong>Full Name</strong>
                  <span id="review_full_name"></span>
                </div>
                <div class="review-item">
                  <strong>Father's Name</strong>
                  <span id="review_father_name"></span>
                </div>
                <div class="review-item">
                  <strong>Phone</strong>
                  <span id="review_phone"></span>
                </div>
                <div class="review-item">
                  <strong>Email</strong>
                  <span id="review_email"></span>
                </div>
                <div class="review-item">
                  <strong>Gender</strong>
                  <span id="review_gender"></span>
                </div>
                <div class="review-item">
                  <strong>Date of Birth</strong>
                  <span id="review_dob"></span>
                </div>
                <div class="review-item">
                  <strong>Address</strong>
                  <span id="review_address"></span>
                </div>
                <div class="review-item">
                  <strong>Education Level</strong>
                  <span id="review_education"></span>
                </div>
                <div class="review-item">
                  <strong>Graduation Year</strong>
                  <span id="review_year"></span>
                </div>
                <div class="review-item">
                  <strong>Selected Program</strong>
                  <span id="review_program"></span>
                </div>
              </div>
              <div class="form-check mt-5">
                <input class="form-check-input" type="checkbox" id="agree" required>
                <label class="form-check-label" for="agree">
                  I confirm that all information provided is accurate.
                </label>
              </div>
              <div class="d-flex justify-content-between mt-5">
                <button type="button" class="btn-back" data-back="3">
                  <i class="fas fa-arrow-left me-2"></i>
                  Back
                </button>
                <button type="submit" class="btn-next">
                  <i class="fas fa-paper-plane me-2"></i>
                  Submit Application
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>

  </div>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const steps = document.querySelectorAll(".form-step");

      // REVIEW
      function fillReview() {

        const ids = [
          "full_name",
          "father_name",
          "phone",
          "email",
          "gender",
          "dob",
          "address",
          "education_level",
          "graduation_year"
        ];

        ids.forEach(id => {
          const input = document.getElementById(id);
          const review = document.getElementById(
            "review_" +
            (id == "dob" ? "dob" :
              id == "education_level" ? "education" :
                id == "graduation_year" ? "year" : id)
          );

          if (input && review)
            review.textContent = input.value;
        });

        const program = document.querySelector("input[name='program_id']:checked");
        document.getElementById("review_program").textContent =
          program
            ? program.closest(".program-card").querySelector("h4").innerText
            : "Not Selected";
      }

      // VALIDATION
      function validateFields(fields) {

        let valid = true;

        fields.forEach(field => {
          const input = document.getElementById(field.id);
          const error = document.getElementById(field.error);
          const empty =
            input.type === "file"
              ? input.files.length === 0
              : input.value.trim() === "";

          if (empty) {
            input.classList.add("is-invalid");
            input.classList.remove("is-valid");
            if (error) error.classList.remove("d-none");
            valid = false;
          } else {
            input.classList.remove("is-invalid");
            input.classList.add("is-valid");
            if (error) error.classList.add("d-none");
          }
        });
        return valid;
      }

      function validateStep1() {
        return validateFields([
          { id: "full_name", error: "full_name_error" },
          { id: "father_name", error: "father_name_error" },
          { id: "phone", error: "phone_error" },
          { id: "email", error: "email_error" },
          { id: "gender", error: "gender_error" }
        ]);
      }

      function validateStep2() {
        let valid = validateFields([
          { id: "education_level", error: "education_error" },
          { id: "graduation_year", error: "graduation_error" }
        ]);

        const program = document.querySelector("input[name='program_id']:checked");
        const error = document.getElementById("program_error");

        if (!program) {
          error.classList.remove("d-none");
          valid = false;
        } else {
          error.classList.add("d-none");
        }
        return valid;
      }

      function validateStep3() {
        return validateFields([
          { id: "photo", error: "photo_error" },
          { id: "tazkira", error: "tazkira_error" },
          { id: "transcript", error: "transcript_error" }
        ]);
      }
      // STEP NAVIGATION
      function showStep(number) {
        if (number == 4)
          fillReview();
        steps.forEach(step => step.classList.remove("active"));
        document.getElementById("step" + number).classList.add("active");
        updateProgress(number);
        window.scrollTo({
          top: 0,
          behavior: "smooth"
        });

      }

      document.querySelectorAll(".btn-next").forEach(btn => {
        btn.onclick = () => {
          const next = Number(btn.dataset.next);
          if (next == 2 && !validateStep1()) return;
          if (next == 3 && !validateStep2()) return;
          if (next == 4 && !validateStep3()) return;
          if (next)
            showStep(next);
        };
      });
      document.querySelectorAll(".btn-back").forEach(btn => {
        btn.onclick = () => showStep(Number(btn.dataset.back));
      });
      /* ==========================
          PROGRESS BAR
      ========================== */
      function updateProgress(current) {
        document.querySelectorAll(".step").forEach((step, index) => {
          step.classList.remove("active", "completed");
          if (index + 1 < current)
            step.classList.add("completed");
          else if (index + 1 === current)
            step.classList.add("active");
        });
      }
    });
  </script>

@endsection