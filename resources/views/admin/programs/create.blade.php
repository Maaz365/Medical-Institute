@extends('layouts.dashboard')

@section('title', 'Add Program')

@section('content')

  <div class="container-fluid">

    <div class="page-header mb-4">
      <h2>Add New Program</h2>
      <p class="text-muted">Create a new medical program.</p>
    </div>

    <div class="form-card">

      <form action="{{ route('admin.programs.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="row g-4">

          <div class="col-lg-8">

            <div class="mb-3">
              <label>Program Name</label>
              <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            </div>

            <div class="mb-3">
              <label>Description</label>
              <textarea name="description" rows="6" class="form-control">{{ old('description') }}</textarea>
            </div>

            <div class="row">

              <div class="col-md-6 mb-3">
                <label>Duration</label>
                <input type="text" name="duration" class="form-control" value="{{ old('duration') }}">
              </div>

              <div class="col-md-6 mb-3">
                <label>Study Mode</label>
                <input type="text" name="study_mode" class="form-control" value="{{ old('study_mode') }}">
              </div>

            </div>

            <div class="mb-3">
              <label>Status</label>

              <select name="is_open" class="form-select">

                <option value="1">Open</option>

                <option value="0">Closed</option>

              </select>

            </div>

          </div>

          <div class="col-lg-4">

            <div class="image-upload">

              <img id="preview" src="https://placehold.co/400x300?text=Program+Image">

              <input type="file" id="image" name="image" class="form-control mt-3">

            </div>

          </div>

        </div>

        <div class="d-flex justify-content-end gap-3 mt-4">

          <a href="{{ route('admin.programs.index') }}" class="btn btn-light">

            Cancel

          </a>

          <button class="btn btn-primary">
            <i class="fas fa-save me-2"></i>
            Save Program
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    image.onchange = e => {
      preview.src = URL.createObjectURL(e.target.files[0]);
    };
  </script>
@endpush