@extends('layouts.dashboard')

@section('title', 'Homepage Settings')

@section('content')

  <div class="container-fluid">

    <div class="page-header mb-4">

      <h2>
        Homepage Settings
      </h2>

      <p class="text-muted">
        Manage the content displayed on your website homepage.
      </p>

    </div>

    @if(session('success'))

      <div class="alert alert-success">

        {{ session('success') }}

      </div>

    @endif

    <form action="{{ route('admin.settings.homepage.update') }}" method="POST" enctype="multipart/form-data">

      @csrf
      @method('PUT')

      {{-- HERO --}}

      <div class="settings-card">

        <h4>

          <i class="fas fa-house"></i>

          Hero Section

        </h4>

        <div class="row">

          <div class="col-md-6 mb-3">

            <label class="form-label">

              Hero Title

            </label>

            <input type="text" name="hero_title" class="form-control"
              value="{{ old('hero_title', $homepage->hero_title) }}">

          </div>

          <div class="col-md-6 mb-3">

            <label class="form-label">

              Hero Button Text

            </label>

            <input type="text" name="hero_button_text" class="form-control"
              value="{{ old('hero_button_text', $homepage->hero_button_text) }}">

          </div>

        </div>

        <div class="mb-3">

          <label class="form-label">

            Hero Subtitle

          </label>

          <textarea class="form-control" rows="4"
            name="hero_subtitle">{{ old('hero_subtitle', $homepage->hero_subtitle) }}</textarea>

        </div>

        <div class="mb-3">

          <label class="form-label">

            Hero Button Link

          </label>

          <input type="text" name="hero_button_link" class="form-control"
            value="{{ old('hero_button_link', $homepage->hero_button_link) }}">

        </div>

        <div class="mb-3">

          <label class="form-label">

            Hero Image

          </label>

          <input type="file" id="hero_image" name="hero_image" class="form-control">

        </div>

        @if($homepage->hero_image)

          <img id="hero_preview" src="{{ asset('storage/' . $homepage->hero_image) }}" class="image-preview">

        @else

          <img id="hero_preview" src="https://placehold.co/900x300?text=Hero+Image" class="image-preview">

        @endif

      </div>

      {{-- ABOUT --}}

      <div class="settings-card">

        <h4>

          <i class="fas fa-circle-info"></i>

          About Preview

        </h4>

        <div class="mb-3">

          <label>

            Title

          </label>

          <input type="text" name="about_title" class="form-control"
            value="{{ old('about_title', $homepage->about_title) }}">

        </div>

        <div class="mb-3">

          <label>

            Description

          </label>

          <textarea rows="5" class="form-control"
            name="about_description">{{ old('about_description', $homepage->about_description) }}</textarea>

        </div>

        <div class="mb-3">

          <label>

            About Image

          </label>

          <input type="file" id="about_image" name="about_image" class="form-control">

        </div>

        @if($homepage->about_image)

          <img id="about_preview" src="{{ asset('storage/' . $homepage->about_image) }}" class="image-preview">

        @else

          <img id="about_preview" src="https://placehold.co/600x400?text=About+Image" class="image-preview">

        @endif

      </div>

      {{-- VIDEO --}}

      <div class="settings-card">

        <h4>

          <i class="fas fa-video"></i>

          Promotional Video

        </h4>

        <div class="mb-3">

          <label>

            Video Title

          </label>

          <input type="text" class="form-control" name="video_title"
            value="{{ old('video_title', $homepage->video_title) }}">

        </div>

        <div class="mb-3">

          <label>

            Video Description

          </label>

          <textarea rows="4" class="form-control"
            name="video_description">{{ old('video_description', $homepage->video_description) }}</textarea>

        </div>

        <div class="mb-3">

          <label>

            Upload Video

          </label>

          <input type="file" name="video_file" class="form-control">

        </div>

        <div class="mb-3">

          <label>

            Poster Image

          </label>

          <input type="file" name="video_poster" class="form-control">

        </div>

      </div>

      {{-- CTA --}}

      <div class="settings-card">

        <h4>

          <i class="fas fa-bullhorn"></i>

          Call To Action

        </h4>

        <div class="mb-3">

          <label>

            CTA Title

          </label>

          <input type="text" class="form-control" name="cta_title" value="{{ old('cta_title', $homepage->cta_title) }}">

        </div>

        <div class="mb-3">

          <label>

            CTA Description

          </label>

          <textarea rows="4" class="form-control"
            name="cta_description">{{ old('cta_description', $homepage->cta_description) }}</textarea>

        </div>

        <div class="row">

          <div class="col-md-6">

            <label>

              Button Text

            </label>

            <input type="text" class="form-control" name="cta_button_text"
              value="{{ old('cta_button_text', $homepage->cta_button_text) }}">

          </div>

          <div class="col-md-6">

            <label>

              Button Link

            </label>

            <input type="text" class="form-control" name="cta_button_link"
              value="{{ old('cta_button_link', $homepage->cta_button_link) }}">

          </div>

        </div>

      </div>

      <div class="text-end">

        <button class="save-btn">

          <i class="fas fa-save me-2"></i>

          Save Homepage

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
    preview(about_image, about_preview);
  </script>

@endpush