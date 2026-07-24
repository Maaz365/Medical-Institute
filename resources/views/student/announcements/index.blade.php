@extends('layouts.dashboard')

@section('title', 'Announcements')

@section('content')

  <div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

      <div>

        <h2 class="fw-bold">
          <i class="fas fa-bullhorn text-primary me-2"></i>
          Announcements
        </h2>

        <p class="text-muted mb-0">
          Stay updated with the latest institute news and announcements.
        </p>

      </div>

    </div>

    {{-- Search --}}
    <div class="card shadow-sm border-0 rounded-4 mb-4">

      <div class="card-body">

        <form method="GET">

          <div class="input-group">

            <span class="input-group-text bg-white">

              <i class="fas fa-search text-primary"></i>

            </span>

            <input type="text" name="search" class="form-control" placeholder="Search announcements..."
              value="{{ request('search') }}">

          </div>

        </form>

      </div>

    </div>


    {{-- Cards --}}

    <div class="row">

      @forelse($announcements as $news)

        <div class="col-lg-4 col-md-6 mb-4">

          <div class="card announcement-card h-100 border-0">

            <img src="{{ asset('storage/' . $news->image) }}" class="announcement-image">

            <div class="card-body d-flex flex-column">

              <small class="text-muted mb-2">

                <i class="fas fa-calendar-alt me-1 text-primary"></i>

                {{ $news->created_at->format('d M Y') }}

                •

                {{ $news->created_at->diffForHumans() }}

              </small>

              <h5 class="fw-bold mb-3">

                {{ $news->title }}

              </h5>

              <p class="text-muted flex-grow-1">

                {{ Str::limit(strip_tags($news->content), 120) }}

              </p>

              <a href="{{ route('student.announcements.show', $news) }}" class="btn btn-outline-primary rounded-pill mt-3">

                Read More

                <i class="fas fa-arrow-right ms-2"></i>

              </a>

            </div>

          </div>

        </div>

      @empty

        <div class="col-12">

          <div class="card shadow-sm border-0 rounded-4">

            <div class="card-body text-center py-5">

              <i class="fas fa-bullhorn fa-4x text-muted mb-3"></i>

              <h4>

                No Announcements Found

              </h4>

              <p class="text-muted">

                There are currently no published announcements.

              </p>

            </div>

          </div>

        </div>

      @endforelse

    </div>

    <div class="mt-3">

      {{ $announcements->links() }}

    </div>

  </div>

@endsection