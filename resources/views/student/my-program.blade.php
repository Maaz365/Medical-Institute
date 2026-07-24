@extends('layouts.dashboard')

@section('title', 'My Program')

@section('content')

  <div class="container-fluid">

    <div class="mb-4">
      <h2 class="fw-bold">
        My Program
      </h2>

      <p class="text-muted">
        View details about the program you are currently enrolled in.
      </p>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

      <div class="row g-0">

        <!-- LEFT -->

        <div class="col-lg-5">

          <img src="{{ asset('storage/' . $application->program->image) }}" class="program-cover">

        </div>

        <!-- RIGHT -->

        <div class="col-lg-7">

          <div class="card-body p-5">

            <span class="badge bg-primary mb-3">

              Enrolled Program

            </span>

            <h2 class="fw-bold mb-4">

              {{ $application->program->name }}

            </h2>

            <div class="row g-4 mb-4">

              <div class="col-md-6">

                <div class="info-box">

                  <i class="fas fa-clock"></i>

                  <div>

                    <small>Duration</small>

                    <h6>

                      {{ $application->program->duration }}

                    </h6>

                  </div>

                </div>

              </div>

              <div class="col-md-6">

                <div class="info-box">

                  <i class="fas fa-laptop-house"></i>

                  <div>

                    <small>Study Mode</small>

                    <h6>

                      {{ $application->program->study_mode }}

                    </h6>

                  </div>

                </div>

              </div>

              <div class="col-md-6">

                <div class="info-box">

                  <i class="fas fa-calendar-check"></i>

                  <div>

                    <small>Admission Date</small>

                    <h6>

                      {{ $application->created_at->format('d M Y') }}

                    </h6>

                  </div>

                </div>

              </div>

              <div class="col-md-6">

                <div class="info-box">

                  <i class="fas fa-user-check"></i>

                  <div>

                    <small>Status</small>

                    <h6>

                      <span class="py-1 px-2 bg-secondary text-light rounded fw-normal">

                        {{ $application->status }}

                      </span>

                    </h6>

                  </div>

                </div>

              </div>

            </div>

            <hr>

            <h5 class="fw-bold mb-3">

              Program Description

            </h5>

            <p class="text-muted lh-lg">

              {{ $application->program->description }}

            </p>

          </div>

        </div>

      </div>

    </div>

    <!-- Help Card -->

    <div class="card border-0 shadow-sm rounded-4 mt-4">

      <div class="card-body">

        <div class="d-flex align-items-center">

          <div class="help-icon">

            <i class="fas fa-headset"></i>

          </div>

          <div class="ms-3">

            <h5 class="fw-bold mb-1">

              Need Assistance?

            </h5>

            <p class="text-muted mb-3">

              If you have questions regarding your classes,
              schedule, or training, please contact the institute.

            </p>

            <a href="{{ route('contact') }}" class="btn btn-primary">

              Contact Institute

            </a>

          </div>

        </div>

      </div>

    </div>

  </div>

@endsection