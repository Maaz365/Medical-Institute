@extends('layouts.dashboard')

@section('title',$news->title)

@section('content')

<div class="container-fluid">

    <a href="{{ route('student.announcements') }}"
        class="btn btn-outline-primary rounded-pill mb-4">

        <i class="fas fa-arrow-left me-2"></i>

        Back to Announcements

    </a>

    <div class="row">

        {{-- Main Article --}}

        <div class="col-lg-8">

            <div class="card border-0 shadow rounded-4 overflow-hidden">

                <img
                    src="{{ asset('storage/'.$news->image) }}"
                    class="w-100"
                    style="height:420px;object-fit:cover;">

                <div class="card-body p-5">

                    <small class="text-muted">

                        <i class="fas fa-calendar-alt text-primary me-2"></i>

                        {{ $news->created_at->format('d F Y') }}

                        •

                        {{ $news->created_at->diffForHumans() }}

                    </small>

                    <h2 class="fw-bold mt-3 mb-4">

                        {{ $news->title }}

                    </h2>

                    <hr>

                    <div class="announcement-content">

                        {!! $news->content !!}

                    </div>

                </div>

            </div>

        </div>

        {{-- Sidebar --}}

        <div class="col-lg-4">

            <div class="card border-0 shadow rounded-4">

                <div class="card-header bg-white fw-bold">

                    <i class="fas fa-newspaper me-2 text-primary"></i>

                    Latest Announcements

                </div>

                <div class="list-group list-group-flush">

                    @foreach($latestNews as $item)

                    <a
                        href="{{ route('student.announcements.show',$item) }}"
                        class="list-group-item list-group-item-action py-3">

                        <div class="fw-bold">

                            {{ $item->title }}

                        </div>

                        <small class="text-muted">

                            {{ $item->created_at->diffForHumans() }}

                        </small>

                    </a>

                    @endforeach

                </div>

            </div>

            <div class="card border-0 shadow rounded-4 mt-4">

                <div class="card-body text-center">

                    <i class="fas fa-bell fa-3x text-primary mb-3"></i>

                    <h5>

                        Stay Updated

                    </h5>

                    <p class="text-muted mb-0">

                        Check this section regularly for institute news,
                        class schedules, workshops, holidays, and important
                        student announcements.

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
