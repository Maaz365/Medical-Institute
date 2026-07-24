@extends('layouts.dashboard')
@section('title', 'Edit News')

@section('content')

  <div class="container-fluid">
    <div class="page-header mb-4">
      <h2 class="fw-bold">
        Edit News
      </h2>
      <p class="text-muted">
        Publish announcements and institute news.
      </p>
    </div>

    <div class="form-card">
      <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
          <!-- LEFT -->
          <div class="col-lg-8">
            <div class="mb-4">
              <label class="form-label">
                News Title
              </label>
              <input type="text" name="title" class="form-control" value="{{ old('title', $news->title) }}">
            </div>
            <div class="mb-4">
              <label class="form-label">
                Short Description
              </label>
              <textarea name="short_description" rows="3"
                class="form-control">{{ old('short_description', $news->short_description) }}</textarea>
            </div>
            <div class="setting-card mt-4">
              <label class="form-label">Status</label>

              <select name="status" class="form-select">

                <option value="draft" {{ $news->status == 'draft' ? 'selected' : '' }}>
                  Draft
                </option>
                <option value="published" {{ $news->status == 'published' ? 'selected' : '' }}>
                  Published
                </option>
              </select>

              <label class="form-label mt-4">Update News</label>
              <input type="date" name="published_at" class="form-control">
            </div>
          </div>

          <!-- RIGHT -->
          <div class="col-lg-4">
            <div class="image-card">
              <label class="form-label">
                Featured Image
              </label>
              <img id="preview" src="{{ asset('storage/' . $news->image) }}" class="preview-image">
              <input type="file" id="image" name="image" class="form-control mt-3">
            </div>
          </div>

        </div>

        <div class="d-flex justify-content-end gap-3 mt-5">
          <a href="{{ route('admin.news.index') }}" class="btn btn-light">
            Cancel
          </a>
          <button class="btn btn-warning px-4">
            <i class="fas fa-pen me-2"></i>
            Update News
          </button>
        </div>
      </form>
    </div>

  </div>

  <script>
    document.getElementById('image').addEventListener('change', function (e) {
      preview.src = URL.createObjectURL(e.target.files[0]);
    });
  </script>
@endsection