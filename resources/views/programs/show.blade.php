@extends('layouts.website')

@section('title', $program->name)

@section('content')

<section class="page-hero py-1 bg-primary text-white">
    <div class="container text-center">

        <h1>{{ $program->name }}</h1>

        <p class="lead mt-3">
            {{ $program->short_description }}
        </p>

    </div>
</section>

<section class="py-5">

    <div class="container">

        <div class="row g-5">

            <div class="col-lg-6">

                <img src="{{ asset('storage/'.$program->image) }}"
                     class="img-fluid rounded shadow">

            </div>

            <div class="col-lg-6">

                <h2>{{ $program->name }}</h2>

                <hr>

                <div class="mb-3">
                    <strong>Duration:</strong>
                    {{ $program->duration }}
                </div>

                @if(isset($program->study_mode))
                <div class="mb-3">
                    <strong>Study Mode:</strong>
                    {{ $program->study_mode }}
                </div>
                @endif

                <h4 class="mt-4">
                    Program Description
                </h4>

                <p>
                    {{ $program->description }}
                </p>

                <a href="{{ route('applications.create') }}"
                   class="btn btn-primary mt-4">
                    Apply Now
                </a>

            </div>

        </div>

    </div>

</section>

@endsection