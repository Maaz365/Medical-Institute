@extends('layouts.dashboard')

@section('title', 'Students')

@section('content')

  <div class="container-fluid">

    <div class="page-header mb-4">
      <h2 class="fw-bold">Students</h2>
      <p class="text-muted">Manage enrolled students.</p>
    </div>

    {{-- stats --}}
    <div class="row g-4 mb-5">

      <div class="col-xl-4 col-md-6">
        <div class="student-stat-card primary">

          <div>
            <span>Total Students</span>
            <h2>{{ $totalStudents }}</h2>
            <small>Registered students</small>
          </div>

          <div class="student-icon">
            <i class="fas fa-user-graduate"></i>
          </div>

        </div>
      </div>

      <div class="col-xl-4 col-md-6">
        <div class="student-stat-card success">

          <div>
            <span>Active Students</span>
            <h2>{{ $activeStudents }}</h2>
            <small>Can access portal</small>
          </div>

          <div class="student-icon">
            <i class="fas fa-user-check"></i>
          </div>

        </div>
      </div>

      <div class="col-xl-4 col-md-6">
        <div class="student-stat-card danger">

          <div>
            <span>Inactive Students</span>
            <h2>{{ $inactiveStudents }}</h2>
            <small>Login disabled</small>
          </div>

          <div class="student-icon">
            <i class="fas fa-user-slash"></i>
          </div>

        </div>
      </div>

    </div>

    {{-- search --}}
    <div class="search-card mb-4">

      <form method="GET">

        <div class="row g-3 align-items-end">

          <div class="col-lg-5">

            <label class="form-label">Search</label>

            <input type="text" name="search" class="form-control" placeholder="Student name or email"
              value="{{ request('search') }}">

          </div>

          <div class="col-lg-3">

            <label class="form-label">Status</label>

            <select name="status" class="form-select">

              <option value="all">All</option>

              <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>

                Active

              </option>

              <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>

                Inactive

              </option>

            </select>

          </div>

          <div class="col-lg-2">

            <label class="form-label">Program</label>

            <select name="program" class="form-select">

              <option value="all">All</option>

              @foreach($programs as $program)

                <option value="{{ $program->id }}" {{ request('program') == $program->id ? 'selected' : '' }}>

                  {{ $program->name }}

                </option>

              @endforeach

            </select>

          </div>

          <div class="col-lg-2">

            <button class="btn btn-primary w-100">

              <i class="fas fa-search me-2"></i>

              Search

            </button>

          </div>

        </div>

      </form>

    </div>

    {{-- table --}}
    <div class="table-card">

      {{-- ================= Desktop Table ================= --}}
      <div class="table-responsive d-none d-lg-block">

        <table class="table student-table align-middle">

          <thead>

            <tr>
              <th>Student</th>
              <th>Program</th>
              <th>Phone</th>
              <th>Status</th>
              <th>Joined</th>
              <th width="180">Actions</th>
            </tr>

          </thead>

          <tbody>

            @forelse($students as $student)

                    <tr>

                      <td>
                        <div class="student-info d-flex align-items-center">

                          <img src="{{ $student->application
              ? asset('storage/' . $student->application->photo)
              : asset('images/default-user.png') }}" class="student-avatar rounded-circle me-3">

                          <div>
                            <h6 class="mb-0">{{ $student->name }}</h6>
                            <small class="text-muted">
                              {{ $student->email }}
                            </small>
                          </div>

                        </div>
                      </td>

                      <td>{{ $student->application?->program?->name ?? 'N/A' }}</td>

                      <td>{{ $student->application->phone ?? 'N/A' }}</td>

                      <td>
                        @if($student->status == 'active')
                          <span class="badge bg-success">Active</span>
                        @else
                          <span class="badge bg-secondary">Inactive</span>
                        @endif
                      </td>

                      <td>{{ $student->created_at->format('d M Y') }}</td>

                      <td>

                        <div class="d-flex gap-2">

                          <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-outline-info">
                            <i class="fas fa-eye"></i>
                          </a>

                          <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-outline-warning">
                            <i class="fas fa-pen"></i>
                          </a>

                          <form action="{{ route('admin.students.toggle-status', $student) }}" method="POST">

                            @csrf
                            @method('PATCH')

                            <button class="btn btn-sm btn-outline-{{ $student->status == 'active' ? 'danger' : 'success' }}">

                              @if($student->status == 'active')
                                <i class="fas fa-user-slash"></i>
                              @else
                                <i class="fas fa-user-check"></i>
                              @endif

                            </button>

                          </form>

                        </div>

                      </td>

                    </tr>

            @empty

              <tr>
                <td colspan="6" class="text-center py-5">
                  No students found.
                </td>
              </tr>

            @endforelse

          </tbody>

        </table>

      </div>


      {{-- ================= Mobile Cards ================= --}}
      <div class="d-lg-none p-3">

        @forelse($students as $student)

            <div class="card border-0 shadow-sm rounded-4 mb-3">

              <div class="card-body">

                <div class="d-flex">

                  <img src="{{ $student->application
          ? asset('storage/' . $student->application->photo)
          : asset('images/default-user.png') }}" class="rounded-circle me-3" width="100"
                    height="50" style="object-fit:cover;">

                  <div class="flex-grow-1">

                    <h5 class="mb-1">
                      {{ $student->name }}
                    </h5>

                    <small class="text-muted d-block mb-2">
                      {{ $student->email }}
                    </small>

                    <p class="mb-1">
                      <strong>Program:</strong>
                      {{ $student->application?->program?->name ?? 'N/A' }}
                    </p>

                    <p class="mb-1">
                      <strong>Phone:</strong>
                      {{ $student->application->phone ?? 'N/A' }}
                    </p>

                    <p class="mb-1">
                      <strong>Joined:</strong>
                      {{ $student->created_at->format('d M Y') }}
                    </p>

                   
                  </div>

                </div>

                <hr>

                <div class="d-flex gap-2">

                  <a href="{{ route('admin.students.show', $student) }}" class="btn btn-outline-info flex-fill">
                    <i class="fas fa-eye"></i>
                  </a>

                  <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-outline-warning flex-fill">
                    <i class="fas fa-pen"></i>
                  </a>

                  <form action="{{ route('admin.students.toggle-status', $student) }}" method="POST" class="flex-fill">

                    @csrf
                    @method('PATCH')

                    <button class="btn btn-outline-{{ $student->status == 'active' ? 'danger' : 'success' }} w-100">

                      @if($student->status == 'active')
                        <i class="fas fa-user-slash"></i>
                      @else
                        <i class="fas fa-user-check"></i>
                      @endif

                    </button>

                  </form>

                </div>

              </div>

            </div>

        @empty

          <div class="text-center py-5">
            No students found.
          </div>

        @endforelse

      </div>

    </div>

    <div class="mt-4">

      {{ $students->links() }}

    </div>

  </div>

@endsection