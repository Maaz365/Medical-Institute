@extends('layouts.dashboard')

@section('title', 'About Page Settings')

@section('content')

  <div class="container-fluid">

    <div class="page-header mb-4">

      <h2 class="fw-bold">
        About Page Settings
      </h2>

      <p class="text-muted">
        Manage the content displayed on the About page.
      </p>

    </div>

    @if(session('success'))

      <div class="alert alert-success">

        {{ session('success') }}

      </div>

    @endif

    <form action="{{ route('admin.settings.about.update') }}" method="POST" enctype="multipart/form-data">

      @csrf
      @method('PUT')

      {{-- HERO --}}

      <div class="settings-card mb-4">

        <h4>

          <i class="fas fa-image me-2"></i>

          Hero Section

        </h4>

        <div class="mb-3">

          <label>Hero Title</label>

          <input type="text" name="hero_title" class="form-control" value="{{ old('hero_title', $about->hero_title) }}">

        </div>

        <div class="mb-3">

          <label>Hero Subtitle</label>

          <textarea rows="3" name="hero_subtitle"
            class="form-control">{{ old('hero_subtitle', $about->hero_subtitle) }}</textarea>

        </div>

        <label>Hero Image</label>

        <input type="file" id="hero_image" name="hero_image" class="form-control">

        @if($about->hero_image)

          <img id="hero_preview" class="image-preview mt-3" src="{{ asset('storage/' . $about->hero_image) }}">

        @else

          <img id="hero_preview" class="image-preview mt-3" src="https://placehold.co/900x300">

        @endif

      </div>

      {{-- STORY --}}

      <div class="settings-card mb-4">

        <h4>

          <i class="fas fa-book-open me-2"></i>

          Our Story

        </h4>

        <div class="mb-3">

          <label>Story Title</label>

          <input type="text" name="story_title" class="form-control" value="{{ old('story_title', $about->story_title) }}">

        </div>

        <div class="mb-3">

          <label>Description</label>

          <textarea rows="5" name="story_description"
            class="form-control">{{ old('story_description', $about->story_description) }}</textarea>

        </div>

        <label>Story Image</label>

        <input type="file" id="story_image" name="story_image" class="form-control">

        @if($about->story_image)

          <img id="story_preview" class="image-preview mt-3" src="{{ asset('storage/' . $about->story_image) }}">

        @else

          <img id="story_preview" class="image-preview mt-3" src="https://placehold.co/600x500">

        @endif

      </div>

      {{-- Statistics --}}

      <div class="settings-card mb-4">

        <h4>

          <i class="fas fa-chart-line me-2"></i>

          Statistics

        </h4>

        <div class="row">

          <div class="col-md-3">

            <label>Years</label>

            <input type="text" name="years" class="form-control" value="{{ old('years', $about->years) }}">

          </div>

          <div class="col-md-3">

            <label>Graduates</label>

            <input type="text" name="graduates" class="form-control" value="{{ old('graduates', $about->graduates) }}">

          </div>

          <div class="col-md-3">

            <label>Faculty</label>

            <input type="text" name="faculty" class="form-control" value="{{ old('faculty', $about->faculty) }}">

          </div>

          <div class="col-md-3">

            <label>Satisfaction</label>

            <input type="text" name="satisfaction" class="form-control"
              value="{{ old('satisfaction', $about->satisfaction) }}">

          </div>

        </div>

      </div>

      {{-- Mission --}}

      <div class="settings-card mb-4">

        <h4>Mission</h4>

        <input type="text" name="mission_title" class="form-control mb-3"
          value="{{ old('mission_title', $about->mission_title) }}">

        <textarea rows="4" name="mission_description"
          class="form-control">{{ old('mission_description', $about->mission_description) }}</textarea>

      </div>

      {{-- Vision --}}

      <div class="settings-card mb-4">

        <h4>Vision</h4>

        <input type="text" name="vision_title" class="form-control mb-3"
          value="{{ old('vision_title', $about->vision_title) }}">

        <textarea rows="4" name="vision_description"
          class="form-control">{{ old('vision_description', $about->vision_description) }}</textarea>

      </div>

      {{-- Future --}}

      <div class="settings-card mb-4">

        <h4>Future Vision</h4>

        <input type="text" name="future_title" class="form-control mb-3" placeholder="Future 1"
          value="{{ old('future_title', $about->future_title) }}">

        <textarea rows="3" name="future_description"
          class="form-control mb-4">{{ old('future_description', $about->future_description) }}</textarea>

        <input type="text" name="future2_title" class="form-control mb-3" placeholder="Future 2"
          value="{{ old('future2_title', $about->future2_title) }}">

        <textarea rows="3" name="future2_description"
          class="form-control">{{ old('future2_description', $about->future2_description) }}</textarea>

      </div>

      {{-- CTA --}}

      <div class="settings-card">

        <h4>Call To Action</h4>

        <input type="text" name="cta_title" class="form-control mb-3" value="{{ old('cta_title', $about->cta_title) }}">

        <textarea rows="4" name="cta_description"
          class="form-control mb-3">{{ old('cta_description', $about->cta_description) }}</textarea>

        <div class="row">

          <div class="col-md-6">

            <input type="text" name="cta_button_text" class="form-control" placeholder="Button Text"
              value="{{ old('cta_button_text', $about->cta_button_text) }}">

          </div>

          <div class="col-md-6">

            <input type="text" name="cta_button_link" class="form-control" placeholder="Button Link"
              value="{{ old('cta_button_link', $about->cta_button_link) }}">

          </div>

        </div>

      </div>

      <div class="text-end mt-4">

        <button class="save-btn">

          <i class="fas fa-save me-2"></i>

          Save Changes

        </button>

      </div>

    </form>

  </div>

@endsection

@push('scripts')

  <script>

    function preview(input, img) {

      input.onchange = e => {

        img.src = URL.createObjectURL(e.target.files[0]);

      }

    }

    preview(hero_image, hero_preview);

    preview(story_image, story_preview);

  </script>

@endpush