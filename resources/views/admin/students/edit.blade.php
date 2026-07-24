@extends('layouts.dashboard')

@section('title', 'Edit Student')

@section('content')

  <div class="container-fluid">

    {{-- Page Header --}}
    <div class="page-header mb-4">

      <h2>Edit Student</h2>

      <p class="text-muted">
        Update student information.
      </p>

    </div>

    <div class="form-card">

      <form action="{{ route('admin.students.update', $student) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row g-5">

          {{-- LEFT SIDE --}}
          <div class="col-lg-8">

            <div class="mb-3">

              <label class="form-label">
                Full Name
              </label>

              <input type="text" name="name" value="{{ old('name', $student->name) }}" class="form-control">

            </div>

            <div class="mb-3">

              <label class="form-label">
                Email
              </label>

              <input type="email" name="email" value="{{ old('email', $student->email) }}" class="form-control">

            </div>

            <div class="row">

              <div class="col-md-6 mb-3">

                <label class="form-label">

                  Phone

                </label>

                <input type="text" name="phone" value="{{ old('phone', $student->application?->phone) }}"
                  class="form-control">

              </div>

              <div class="col-md-6 mb-3">

                <label class="form-label">

                  Address

                </label>

                <input type="text" name="address" value="{{ old('address', $student->application?->address) }}"
                  class="form-control">

              </div>

            </div>

          </div>

          {{-- RIGHT SIDE --}}
          <div class="col-lg-4">

            <div class="image-upload-student">
              <img style="width: 280px; height: 270px; object-fit: cover; border-radius: 50%;" id="preview" src="{{ $student->application?->photo
    ? asset('storage/' . $student->application->photo)
    : asset('images/default-user.png') }}">

            </div>
            <input type="file" id="photo" name="photo" class="form-control mt-3">

          </div>

        </div>

        <div class="d-flex justify-content-end gap-3 mt-5">

          <a href="{{ route('admin.students.show', $student) }}" class="btn btn-light">

            Cancel

          </a>

          <button class="btn btn-primary">

            <i class="fas fa-save me-2"></i>

            Save Changes

          </button>

        </div>

      </form>

    </div>

  </div>

@endsection

@push('scripts')

  <script>

    photo.onchange = e => {

      preview.src = URL.createObjectURL(e.target.files[0]);

    }

  </script>

@endpush