@extends('layouts.dashboard')

@section('title', 'Admission Requirements')

@section('content')

  <div class="container-fluid">

    <div class="page-header d-flex justify-content-between align-items-center mb-4">

      <div>

        <h2 class="fw-bold">Admission Requirements</h2>

        <p class="text-muted">
          Manage admission requirements displayed on the website.
        </p>

      </div>

      <a href="{{ route('admin.requirements.create') }}" class="btn btn-primary">

        <i class="fas fa-plus me-2"></i>

        Add Requirement

      </a>

    </div>

    @if(session('success'))

      <div class="alert alert-success">

        {{ session('success') }}

      </div>

    @endif


    {{-- Desktop Table --}}
    <div class="card shadow-sm border-0 rounded-4 d-none d-lg-block">

      <div class="card-body">

        <div class="table-responsive">

          <table class="table align-middle">

            <thead>
              <tr>
                <th>#</th>
                <th>Requirement</th>
                <th>Order</th>
                <th>Status</th>
                <th width="180">Action</th>
              </tr>
            </thead>

            <tbody>

              @forelse($requirements as $item)

                <tr>

                  <td>{{ $loop->iteration }}</td>

                  <td>{{ $item->title }}</td>

                  <td>{{ $item->sort_order }}</td>

                  <td>
                    @if($item->status)
                      <span class="py-1 px-2 rounded text-light bg-success">Active</span>
                    @else
                      <span class="py-1 px-2 rounded text-light bg-secondary">Hidden</span>
                    @endif
                  </td>

                  <td>

                    <a href="{{ route('admin.requirements.edit', $item) }}" class="btn btn-warning btn-sm">
                      <i class="fas fa-edit"></i>
                    </a>

                    <form action="{{ route('admin.requirements.destroy', $item) }}" method="POST" class="d-inline">

                      @csrf
                      @method('DELETE')

                      <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this requirement?')">

                        <i class="fas fa-trash"></i>

                      </button>

                    </form>

                  </td>

                </tr>

              @empty

                <tr>
                  <td colspan="5" class="text-center py-5">
                    No Requirements Found.
                  </td>
                </tr>

              @endforelse

            </tbody>

          </table>

        </div>

      </div>

    </div>


    {{-- Mobile Cards --}}
    <div class="d-lg-none">

      @forelse($requirements as $item)

        <div class="card shadow-sm border-0 rounded-4 mb-3">

          <div class="card-body">

            <div class="d-flex justify-content-between align-items-start">

              <div>

                <h5 class="fw-bold mb-2">
                  {{ $item->title }}
                </h5>

                <p class="mb-1">
                  <strong>Order:</strong>
                  {{ $item->sort_order }}
                </p>

                <p class="mb-0">
                  <strong>Status:</strong>

                  @if($item->status)
                    <span class="px-2 rounded text-light bg-success">
                      Active
                    </span>
                  @else
                    <span class="px-2 rounded text-light bg-secondary">
                      Hidden
                    </span>
                  @endif

                </p>

              </div>

            </div>

            <hr>

            <div class="d-flex gap-2">

              <a href="{{ route('admin.requirements.edit', $item) }}" class="btn btn-warning btn-sm flex-fill">

                <i class="fas fa-edit me-1"></i>

                Edit

              </a>

              <form action="{{ route('admin.requirements.destroy', $item) }}" method="POST" class="flex-fill">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm w-100" onclick="return confirm('Delete this requirement?')">

                  <i class="fas fa-trash me-1"></i>

                  Delete

                </button>

              </form>

            </div>

          </div>

        </div>

      @empty

        <div class="alert alert-light text-center">
          No Requirements Found.
        </div>

      @endforelse

    </div>

    <div class="mt-4">
      {{ $requirements->links() }}
    </div>

  </div>

@endsection