@extends('layouts.dashboard')

@section('title', 'Change Password')

@section('content')

  <div class="container-fluid">

    <div class="mb-3">
      <h2 class="fw-bold h5">
        Change Password
      </h2>

      <p class="text-muted">
        Keep your account secure by updating your password regularly.
      </p>
    </div>

    @if(session('success'))
      <div class="alert alert-success shadow-sm">
        <i class="fas fa-circle-check me-2"></i>

        {{ session('success') }}
      </div>
    @endif

    <div class="row justify-content-center">

      <div class="col-lg-7">

        <div class="card border-0 shadow-sm rounded-4">

          <div class="card-body py-4 px-5">

            <div class="text-center mb-5">

              <div class="password-icon mx-auto mb-4">

                <i class="fas fa-lock"></i>

              </div>

              <h3 class="fw-bold">
                Update Password
              </h3>

              <p class="text-muted">
                Choose a strong password to protect your account.
              </p>

            </div>

            <form method="POST" action="{{ route('student.change-password.update') }}">

              @csrf
              @method('PUT')

              <div class="mb-4">

                <label class="form-label">

                  Current Password

                </label>

                <input type="password" name="current_password" class="form-control">

                @error('current_password')
                  <small class="text-danger">

                    {{ $message }}

                  </small>
                @enderror

              </div>

              <div class="mb-4">

                <label class="form-label">

                  New Password

                </label>

                <input type="password" name="password" class="form-control">

                @error('password')
                  <small class="text-danger">

                    {{ $message }}

                  </small>
                @enderror

              </div>

              <div class="mb-4">

                <label class="form-label">

                  Confirm Password

                </label>

                <input type="password" name="password_confirmation" class="form-control">

              </div>

              <button class="btn btn-outline-secondary btn-sm px-5">

                <i class="fas fa-save me-2"></i>

                Update Password

              </button>

            </form>

          </div>

        </div>

      </div>

    </div>

  </div>

@endsection