@extends('layouts.dashboard')

@section('title', 'Student Dashboard')

@section('content')

  {{-- welcome --}}
  <div class="card border-0 shadow-sm rounded-4 py-3 mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
      <div>
        <h2 class="mb-2 h5">
          Welcome Back,
          <span class="fw-bold h4">{{ $student->name }}</span>
          👋
        </h2>
        <p class="text-muted mb-0">
          We're glad to see you again.
        </p>
      </div>
      <div>
        <div class="dashboard-date border-1">
          <i class="fas fa-calendar-days me-2"></i>
          {{ now()->format('d M Y') }}
        </div>
      </div>
    </div>
  </div>

  {{-- statistics --}}
  <div class="row g-4 mb-4">

    <div class="col-xl-3 col-md-6">

      <div class="student-card program-card">

        <div class="card-icon">
          <i class="fas fa-book-medical"></i>
        </div>

        <small>My Program</small>

        <h5>
          {{ $application->program->name ?? 'Not Assigned' }}
        </h5>

      </div>

    </div>

    <div class="col-xl-3 col-md-6">

      <div class="student-card status-card">

        <div class="card-icon">
          <i class="fas fa-circle-check"></i>
        </div>

        <small>Application Status</small>

        <h5>

          <span class="px-3 py-1" style="border: 2px solid green; border-radius: 20px;">

            {{ $application->status ?? 'Pending' }}

          </span>

        </h5>

      </div>

    </div>

    <div class="col-xl-3 col-md-6">

      <div class="student-card app-card">

        <div class="card-icon">
          <i class="fas fa-id-card"></i>
        </div>

        <small>Application No.</small>

        <h5>

          {{ $application->application_number ?? '-' }}

        </h5>

      </div>

    </div>

    <div class="col-xl-3 col-md-6">

      <div class="student-card date-card">

        <div class="card-icon">
          <i class="fas fa-calendar-days"></i>
        </div>

        <small>Registered On</small>

        <h5>

          {{ optional($application)->created_at?->format('d M Y') }}

        </h5>

      </div>

    </div>

  </div>

  {{-- quick actions --}}
  <div class="card border-0 shadow-sm rounded-4 mb-4">

    <div class="card-header bg-white fw-bold">
      <i class="fas fa-bolt text-warning me-2"></i>
      Quick Actions
    </div>

    <div class="card-body">

      <div class="row g-3">

        <div class="col-lg-3 col-md-6">
          <a href="{{ route('student.my-profile') }}" class="quick-btn">
            <i class="fas fa-user"></i>
            <span>My Profile</span>
          </a>
        </div>

        <div class="col-lg-3 col-md-6">
          <a href="{{ route('student.my-program') }}" class="quick-btn">
            <i class="fas fa-book-medical"></i>
            <span>My Program</span>
          </a>
        </div>

        <div class="col-lg-3 col-md-6">
          <a href="{{ route('student.announcements') }}" class="quick-btn">
            <i class="fas fa-bullhorn"></i>
            <span>Announcements</span>
          </a>
        </div>
        
        <div class="col-lg-3 col-md-6">
          <a href="{{ route('student.change-password') }}" class="quick-btn">
            <i class="fas fa-lock"></i>
            <span>Reset Password</span>
          </a>
        </div>

      </div>

    </div>

  </div>

  {{-- latest news and student info --}}
  <div class="row g-4 mb-4">
    <!-- Latest News -->
    <div class="col-lg-7">
      <div class="dashboard-box">

        <div class="dashboard-title">
          <i class="fas fa-bullhorn text-primary me-2"></i>
          Latest Announcements
        </div>
        <hr>

        @forelse($news as $item)
          <div class="announcement-item mt-3">
            <div>
              <h6>
                {{ $item->title }}
              </h6>
              <small>
                <i class="far fa-calendar me-1"></i>
                {{ $item->published_at?->format('d M Y') }}
              </small>
            </div>
            <a href="{{ route('student.announcements.show', $item) }}" class="btn btn-sm btn-outline-primary rounded-pill">
              Read
            </a>
          </div>
        @empty
          <p class="text-muted mb-0">
            No announcements available.
          </p>
        @endforelse

      </div>
    </div>

    <!-- Student Overview -->

    <div class="col-lg-5">
      <div class="dashboard-box">

        <div class="dashboard-title">
          <i class="fas fa-user-graduate text-success me-2"></i>
          Student Overview
        </div>
        <hr>
        <div class="overview-item mt-3">
          <i class="fas fa-user"></i>
          <div>
            <small>Name</small>
            <h6>{{ $student->name }}</h6>
          </div>
        </div>

        <div class="overview-item">
          <i class="fas fa-book-medical"></i>
          <div>
            <small>Program</small>
            <h6>
              {{ $application->program->name ?? 'Not Assigned' }}
            </h6>
          </div>
        </div>

        <div class="overview-item">
          <i class="fas fa-id-card"></i>
          <div>
            <small>Application No.</small>
            <h6>
              {{ $application->application_number }}
            </h6>
          </div>
        </div>

        <div class="overview-item">
          <i class="fas fa-circle-check"></i>
          <div>
            <small>Status</small>
            <span class="px-2" style="border: 2px solid green; border-radius: 20px;">
              {{ $application->status }}
            </span>
          </div>
        </div>

      </div>
    </div>

  </div>

@endsection