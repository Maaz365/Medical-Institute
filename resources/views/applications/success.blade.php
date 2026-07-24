@extends('layouts.website')

@section('content')

<section class="success-section">

    <div class="container">

        <div class="success-card">

            <div class="success-icon">

                <i class="fas fa-circle-check"></i>

            </div>

            <h1>

                Application Submitted Successfully!

            </h1>

            <p>

                Thank you for applying to our institute.
                We have successfully received your application.
                Our admissions team will review your documents and contact you soon.

            </p>

            <div class="application-box">

                <span>Your Application Number</span>

                <h3>

                    {{ $number }}

                </h3>

            </div>

            <a href="{{ route('home') }}" class="btn-primary-custom">

                <i class="fas fa-house me-2"></i>

                Back to Home

            </a>

        </div>

    </div>

</section>

@endsection