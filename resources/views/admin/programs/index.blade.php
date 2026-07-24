@extends('layouts.dashboard')

@section('title', 'Programs')

@section('content')

  <div class="container-fluid">

    <!-- Header -->
    <div class="page-header mb-4">

      <div>

        <h2>Programs</h2>

        <p>Manage all institute programs.</p>

      </div>

      <a href="{{ route('admin.programs.create') }}" class="btn-add">
        <i class="fas fa-plus me-2"></i>Add Program
      </a>

    </div>

    <div class="row g-4 mb-5">
      <div class="col-xl-4 col-md-6">
        <div class="premium-stat-card blue-card">
          <div class="card-top">
            <div>
              <span>Total Programs</span>
              <h2>{{ $totalPrograms }}</h2>
            </div>
            <div class="stat-circle">
              <i class="fas fa-book-medical"></i>
            </div>
          </div>
          <div class="card-bottom">
            <span>Medical Programs</span>
          </div>
        </div>
      </div>


      <div class="col-xl-4 col-md-6">

        <div class="premium-stat-card green-card">

          <div class="card-top">

            <div>

              <span>Admissions Open</span>

              <h2>{{ $openPrograms }}</h2>

            </div>

            <div class="stat-circle">

              <i class="fas fa-circle-check"></i>

            </div>

          </div>

          <div class="card-bottom">
            <span>Accepting Students</span>
          </div>

        </div>

      </div>


      <div class="col-xl-4 col-md-6">

        <div class="premium-stat-card red-card">

          <div class="card-top">

            <div>

              <span>Admissions Closed</span>

              <h2>{{ $closedPrograms }}</h2>

            </div>

            <div class="stat-circle">

              <i class="fas fa-lock"></i>

            </div>

          </div>

          <div class="card-bottom">
            <span>Currently Closed</span>
          </div>

        </div>

      </div>

    </div>

    <!-- Cards -->
    <div class="row g-4">

      @forelse($programs as $program)

        <div class="modal fade" id="deleteModal{{ $program->id }}" tabindex="-1">

          <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content rounded-4 border-0">

              <div class="modal-body text-center p-5">

                <i class="fas fa-triangle-exclamation text-danger fa-4x mb-4"></i>

                <h4 class="fw-bold">
                  Delete Program?
                </h4>

                <p class="text-muted">

                  This action cannot be undone.

                </p>

                <form action="{{ route('admin.programs.destroy', $program) }}" method="POST">

                  @csrf

                  @method('DELETE')

                  <button class="btn btn-danger px-4">

                    Delete

                  </button>

                  <button class="btn btn-light px-4" data-bs-dismiss="modal" type="button">

                    Cancel

                  </button>

                </form>

              </div>

            </div>

          </div>

        </div>

        <div class="col-xl-4 col-lg-6">

          <div class="program-card">

            <div class="program-image">

              <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->name }}">

            </div>

            <div class="program-body">

              <div class="d-flex justify-content-between align-items-start">

                <h4>{{ $program->name }}</h4>

                @if($program->is_open)

                  <span class="bg-success text-light" style="border-radius: 10px; padding: 3px 6px; font-size: small;">
                    Open
                  </span>
                @else
                  <span class="bg-danger text-light" style="border-radius: 10px; padding: 3px 6px; font-size: small;">
                    Closed
                  </span>
                @endif

              </div>

              <div class="program-meta">

                <span>

                  <i class="fas fa-clock"></i>

                  {{ $program->duration }}

                </span>

                <span>

                  <i class="fas fa-user-graduate"></i>

                  {{ $program->study_mode }}

                </span>

              </div>

              <p>

                {{ Str::limit($program->description, 120) }}

              </p>

              <div class="program-actions mt-0">

                <a href="{{ route('admin.programs.show', $program) }}" class="action-btn blue">
                  <i class="fas fa-eye"></i>
                </a>

                <a href="{{ route('admin.programs.edit', $program) }}" class="action-btn green">
                  <i class="fas fa-pen"></i>
                </a>

                <button class="action-btn red" data-bs-toggle="modal"
                  data-bs-target="#deleteModal{{ $program->id }}">
                  <i class="fas fa-trash"></i>
                </button>

              </div>

            </div>

          </div>

        </div>

      @empty

        <div class="col-12">

          <div class="empty-state">

            <i class="fas fa-book-medical"></i>

            <h3>No Programs Found</h3>

            <p>Create your first medical program.</p>

          </div>

        </div>

      @endforelse

    </div>

    <div class="mt-5">

      {{ $programs->links() }}

    </div>

  </div>

@endsection