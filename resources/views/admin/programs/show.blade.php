@extends('layouts.dashboard')

@section('title', 'Program Details')

@section('content')

  <div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

      <div>
        <h2 class="fw-bold">{{ $program->name }}</h2>
        <p class="text-muted">
          Program Information
        </p>
      </div>

      <a href="{{ route('admin.programs.index') }}" class="btn btn-light">
        <i class="fas fa-arrow-left me-2"></i>
        Back
      </a>

    </div>

    <div class="row g-4">

      <div class="col-lg-5">

        <div class="card shadow-sm border-0 rounded-4">

          <div class="card-body text-center">

            <img src="{{ asset('storage/' . $program->image) }}" class="img-fluid rounded-3 mb-3" style="height: 290px;">

            @if($program->is_open)

              <span class="badge bg-success">
                Admissions Open
              </span>

            @else

              <span class="badge bg-danger">
                Admissions Closed
              </span>

            @endif

          </div>

        </div>

      </div>

      <div class="col-lg-7">

        <div class="card shadow-sm border-0 rounded-4">

          <div class="card-body">

            <table class="table">

              <tr>
                <th>Name</th>
                <td>{{ $program->name }}</td>
              </tr>

              <tr>
                <th>Duration</th>
                <td>{{ $program->duration }}</td>
              </tr>

              <tr>
                <th>Study Mode</th>
                <td>{{ $program->study_mode }}</td>
              </tr>
              <tr>
                <th>Description</th>
                <td>{{ $program->description }}</td>
              </tr>
              <tr>
                <th>Created</th>
                <td>{{ $program->created_at ? $program->created_at->format('d M Y') : '' }}</td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection