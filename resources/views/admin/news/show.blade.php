@extends('layouts.dashboard')

@section('title','View News')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                News Details

            </h2>

            <p class="text-muted">

                View news information.

            </p>

        </div>

        <div>

            <a href="{{ route('admin.news.index') }}"
               class="btn btn-light">

                <i class="fas fa-arrow-left me-2"></i>

                Back

            </a>

            <a href="{{ route('admin.news.edit',$news) }}"
               class="btn btn-primary">

                <i class="fas fa-pen me-2"></i>

                Edit

            </a>

        </div>

    </div>

    <div class="card border-0 shadow-sm rounded-4">

        <img
            src="{{ asset('storage/'.$news->image) }}"
            class="news-cover">

        <div class="card-body p-4">

            <div class="mb-3">

                <span class="badge bg-{{ $news->status=='published' ? 'success':'secondary' }}">

                    {{ ucfirst($news->status) }}

                </span>

            </div>

            <h2 class="fw-bold mb-3">

                {{ $news->title }}

            </h2>

            <p class="lead text-muted">

                {{ $news->short_description }}

            </p>

            <hr>
            <div class="row">

                <div class="col-md-6">

                    <strong>Created:</strong>

                    {{ $news->created_at->format('d M Y h:i A') }}

                </div>

                <div class="col-md-6">

                    <strong>Updated:</strong>

                    {{ $news->updated_at->format('d M Y h:i A') }}

                </div>

            </div>

        </div>

    </div>

</div>

@endsection