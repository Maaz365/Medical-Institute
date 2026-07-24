@extends('layouts.dashboard')

@section('title', 'News')

@section('content')

  <div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-bold">News Management</h2>
        <p class="text-muted">
          Manage institute announcements and news.
        </p>
      </div>
      <a href="{{ route('admin.news.create') }}" class="btn-add">
        <i class="fas fa-plus me-2"></i>Add News
      </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
      <div class="card-body">
        <form method="GET">
          <div class="row g-3 align-items-center">
            <div class="col-lg-7">
              <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                placeholder="Search news...">
            </div>
            <div class="col-lg-3">
              <select name="status" class="form-select">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>
                  All Status
                </option>

                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>
                  Published
                </option>

                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                  Draft
                </option>
              </select>
            </div>
            <div class="col-lg-2">
              <button class="btn-search">
                Search
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>


    <div class="card border-0 shadow-sm rounded-4">

      {{-- Desktop Table --}}
      <div class="table-responsive d-none d-lg-block">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Image</th>
              <th>Title</th>
              <th width="320">Short Description</th>
              <th>Status</th>
              <th>Created</th>
              <th width="170">Actions</th>
            </tr>
          </thead>

          <tbody>
            @forelse($news as $item)
              <tr>
                <td>
                  <img src="{{ asset('storage/' . $item->image) }}" width="75" height="55"
                    class="rounded-3 object-fit-cover">
                </td>

                <td>
                  <strong>{{ $item->title }}</strong>
                </td>

                <td class="text-muted">
                  {{ Str::limit($item->short_description, 80) }}
                </td>

                <td>
                  @if($item->status == 'draft')
                    <span class="px-2 py-2 rounded text-light bg-secondary">
                      Draft
                    </span>
                  @else
                    <span class="px-2 py-2 rounded text-light bg-success">
                      Published
                    </span>
                  @endif
                </td>

                <td>
                  {{ $item->created_at->format('d M Y') }}
                </td>

                <td>
                  <div class="d-flex gap-2">
                    <a href="{{ route('admin.news.show', $item) }}" class="btn btn-sm btn-outline-info">
                      <i class="fas fa-eye"></i>
                    </a>

                    <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-sm btn-outline-warning">
                      <i class="fas fa-pen"></i>
                    </a>

                    <form action="{{ route('admin.news.destroy', $item) }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')

                      <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this news article?')">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-5">
                  No news found.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>


      {{-- Mobile Cards --}}
      <div class="d-lg-none p-3">

        @forelse($news as $item)

          <div class="card shadow-sm border-0 rounded-4 mb-3">

            <div class="card-body">

              <div class="d-flex">

                <img src="{{ asset('storage/' . $item->image) }}" width="90" height="70"
                  class="rounded-3 object-fit-cover me-3">

                <div class="flex-grow-1">

                  <h6 class="fw-bold mb-1">
                    {{ $item->title }}
                  </h6>

                  <p class="text-muted small mb-2">
                    {{ Str::limit($item->short_description, 80) }}
                  </p>

                  @if($item->status == 'draft')
                    <span class="badge bg-secondary mb-2">
                      Draft
                    </span>
                  @else
                    <span class="badge bg-success mb-2">
                      Published
                    </span>
                  @endif

                  <div class="small text-muted mb-3">
                    <i class="far fa-calendar-alt me-1"></i>
                    {{ $item->created_at->format('d M Y') }}
                  </div>

                </div>

              </div>

              <div class="d-flex gap-2 mt-2">

                <a href="{{ route('admin.news.show', $item) }}" class="btn btn-outline-info btn-sm flex-fill">
                  <i class="fas fa-eye"></i>
                </a>

                <a href="{{ route('admin.news.edit', $item) }}" class="btn btn-outline-warning btn-sm flex-fill">
                  <i class="fas fa-pen"></i>
                </a>

                <form action="{{ route('admin.news.destroy', $item) }}" method="POST" class="flex-fill">
                  @csrf
                  @method('DELETE')

                  <button class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Delete this news article?')">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>

              </div>

            </div>

          </div>

        @empty

          <div class="text-center py-5">
            No news found.
          </div>

        @endforelse

      </div>

    </div>

    <div class="mt-4">

      {{ $news->links() }}

    </div>

  </div>

@endsection