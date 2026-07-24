@extends('layouts.dashboard')

@section('title', 'Student Details')

@section('content')

  <div class="container-fluid">

    {{-- Header --}}
    <div class="profile-banner">

      <div class="row align-items-center">

        <div class="col-lg-12">

          <div class="d-flex align-items-center justify-content-evenly flex-wrap">
            <img
              src="{{ $student->application?->photo ? asset('storage/' . $student->application->photo) : asset('images/default-user.png') }}"
              class="profile-photo">

            <div>
              <a href="{{ route('admin.students.index') }}" class="back-link">
                <i class="fas fa-arrow-left me-2"></i>
                Back to Students
              </a>
              <h2 class="mt-3 mb-1">
                {{ $student->name }}
              </h2>

              <p class="mb-2">
                {{ $student->email }}
              </p>

              <small>
                Student ID:
                <strong>#{{ $student->id }}</strong>
                • Joined
                {{ $student->created_at->format('d M Y') }}
              </small>

            </div>

            <div class="text-lg-end mt-4 mt-lg-0">

              @if($student->status == 'active')

                <span class="status-badge active-status">

                  <i class="fas fa-circle me-2"></i>

                  Active Student

                </span>

              @else

                <span class="status-badge inactive-status">

                  <i class="fas fa-circle me-2"></i>

                  Inactive Student

                </span>

              @endif

            </div>

          </div>

        </div>

      </div>

    </div>

    {{-- Information --}}
    <div class="row g-4 mt-4">

      <div class="col-lg-6">

        <div class="profile-card">

          <h5>

            <i class="fas fa-user me-2"></i>

            Personal Information

          </h5>

          <div class="info-row">

            <span>Full Name</span>

            <strong>{{ $student->name }}</strong>

          </div>

          <div class="info-row">

            <span>Email</span>

            <strong>{{ $student->email }}</strong>

          </div>

          <div class="info-row">

            <span>Phone</span>

            <strong>{{ $student->application?->phone ?? '-' }}</strong>

          </div>

          <div class="info-row">

            <span>Address</span>

            <strong>{{ $student->application?->address ?? '-' }}</strong>

          </div>

        </div>

      </div>

      <div class="col-lg-6">

        <div class="profile-card">

          <h5>

            <i class="fas fa-graduation-cap me-2"></i>

            Academic Information

          </h5>

          <div class="info-row">

            <span>Program</span>

            <strong>{{ $student->application?->program?->name ?? '-' }}</strong>

          </div>

          <div class="info-row">

            <span>Duration</span>

            <strong>{{ $student->application?->program?->duration ?? '-' }}</strong>

          </div>

          <div class="info-row">

            <span>Study Mode</span>

            <strong>{{ $student->application?->program?->study_mode ?? '-' }}</strong>

          </div>

          <div class="info-row">

            <span>Application No.</span>

            <strong>{{ $student->application?->application_number ?? '-' }}</strong>

          </div>

        </div>

      </div>

    </div>

    {{-- Actions --}}
    <div class="action-card mt-4">

      <h5 class="mb-4">

        <i class="fas fa-bolt me-2"></i>

        Quick Actions

      </h5>

      <div class="d-flex align-items-center  flex-wrap gap-3">

        <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-primary">

          <i class="fas fa-pen me-2"></i>

          Edit Student

        </a>

        <form action="{{ route('admin.students.toggle-status', $student) }}" method="POST">

          @csrf
          @method('PATCH')

          <button class="btn {{ $student->status == 'active' ? 'btn-danger' : 'btn-success' }}">

            @if($student->status == 'active')

              <i class="fas fa-user-slash me-2"></i>

              Deactivate

            @else

              <i class="fas fa-user-check me-2"></i>

              Activate

            @endif

          </button>

        </form>

        <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-light">

          <i class="fas fa-arrow-left me-2"></i>

          Back

        </a>

      </div>

    </div>

  </div>

@endsection