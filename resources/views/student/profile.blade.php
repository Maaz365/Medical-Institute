@extends('layouts.dashboard')

@section('title', 'My Profile')

@section('content')



<div class="container-fluid">

    <!-- Hero -->

    <div class="profile-hero">

        <div class="row align-items-center">

            <div class="col-lg-2 text-center">

                <img src="{{ auth()->user()->application && auth()->user()->application->photo
                    ? asset('storage/'.auth()->user()->application->photo)
                    : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=ffffff&color=0D6EFD&size=300' }}"
                    class="profile-avatar">

            </div>

            <div class="col-lg-10 mt-4 mt-lg-0">

                <div class="profile-name">
                    {{ $application->full_name }}
                </div>

                <div class="profile-email mb-3">
                    <i class="fas fa-envelope me-2"></i>
                    {{ $application->email }}
                </div>

                <span class="status-badge">
                    {{ ucfirst($application->status) }}
                </span>

            </div>

        </div>

    </div>


    <!-- Personal Information -->

    <div class="info-section">

        <h4 class="section-title">
            <i class="fas fa-user-circle text-primary me-2"></i>
            Personal Information
        </h4>

        <div class="row g-4">

            <div class="col-md-6 col-xl-4">
                <div class="info-item">
                    <small>Application Number</small>
                    <h6>{{ $application->application_number }}</h6>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="info-item">
                    <small>Program</small>
                    <h6>{{ $application->program->name }}</h6>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="info-item">
                    <small>Phone Number</small>
                    <h6>{{ $application->phone }}</h6>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="info-item">
                    <small>Father Name</small>
                    <h6>{{ $application->father_name }}</h6>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="info-item">
                    <small>Gender</small>
                    <h6>{{ $application->gender }}</h6>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="info-item">
                    <small>Date of Birth</small>
                    <h6>{{ optional($application->dob)->format('d F, Y') }}</h6>
                </div>
            </div>

        </div>

    </div>


    <!-- Address -->

    <div class="info-section">

        <h4 class="section-title">
            <i class="fas fa-map-marker-alt text-danger me-2"></i>
            Address
        </h4>

        <div class="address-box">

            {{ $application->address ?: 'No address available.' }}

        </div>

    </div>

</div>

@endsection