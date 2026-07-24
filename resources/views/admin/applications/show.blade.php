@extends('layouts.dashboard')

@section('title', 'Application Details')

@section('content')

  <div class="container-fluid">

    <div class="application-banner">

      <div class="d-flex justify-content-between align-items-center flex-wrap">

        <div>

          <a href="{{ route('admin.applications.index') }}" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Back to Applications
          </a>

          <h2>

            {{ $application->full_name }}

          </h2>

          <p>

            Application #

            <strong>

              {{ $application->application_number }}

            </strong>

          </p>

          <small>

            Submitted

            {{ $application->created_at->format('d M Y') }}

          </small>

        </div>

        <div>

          @if($application->status == 'Pending')

            <span class="status-badge bg-warning">

              Pending Review

            </span>

          @elseif($application->status == 'Approved')

            <span class="status-badge bg-success">

              Approved

            </span>

          @else

            <span class="status-badge bg-danger">

              Rejected

            </span>

          @endif

        </div>

      </div>

    </div>



    <div class="row g-4 mt-2">

      <div class="col-lg-6">

        <div class="details-card">

          <div class="card-title">

            <i class="fas fa-user"></i>

            Applicant Information

          </div>

          <div class="detail-item">

            <span>Full Name</span>

            <strong>{{ $application->full_name }}</strong>

          </div>

          <div class="detail-item">

            <span>Email</span>

            <strong>{{ $application->email }}</strong>

          </div>

          <div class="detail-item">

            <span>Phone</span>

            <strong>{{ $application->phone }}</strong>

          </div>

          <div class="detail-item">

            <span>Address</span>

            <strong>{{ $application->address }}</strong>

          </div>

        </div>

      </div>



      <div class="col-lg-6">

        <div class="details-card">

          <div class="card-title">

            <i class="fas fa-graduation-cap"></i>

            Program Information

          </div>

          <div class="detail-item">

            <span>Program</span>

            <strong>{{ $application->program->name }}</strong>

          </div>

          <div class="detail-item">

            <span>Duration</span>

            <strong>{{ $application->program->duration }}</strong>

          </div>

          <div class="detail-item">

            <span>Study Mode</span>

            <strong>{{ $application->program->study_mode }}</strong>

          </div>

          <div class="detail-item">

            <span>Status</span>

            <strong>{{ ucfirst($application->status) }}</strong>

          </div>

        </div>

      </div>

    </div>



    @if($application->status === 'Pending')
      <div class="decision-card mt-4">
        <div class="decision-header">
          <div>
            <h4>
              <i class="fas fa-gavel me-2"></i>
              Admission Decision
            </h4>
            <p>
              Review all applicant information before approving or rejecting this application.
            </p>
          </div>
        </div>

        <div class="decision-actions">
          <form action="{{ route('admin.applications.approve', $application) }}" method="POST">
            @csrf
            <button class="approve-btn">
              <i class="fas fa-user-check me-2"></i>
              Approve & Create Account
            </button>
          </form>

          <button class="reject-btn" data-bs-toggle="modal" data-bs-target="#rejectModal">
            <i class="fas fa-circle-xmark me-2"></i>
            Reject Application
          </button>
        </div>

      </div>
    @endif

  </div>


  <div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content rounded-4 border-0">
        <form action="{{ route('admin.applications.reject', $application) }}" method="POST">
          @csrf
          @method('PATCH')
          <div class="modal-header">
            <h5>
              Reject Application
            </h5>

            <button class="btn-close" data-bs-dismiss="modal">
            </button>
          </div>

          <div class="modal-body">
            <label class="form-label">
              Rejection Reason
            </label>

            <textarea class="form-control" rows="5" name="rejection_reason"
              placeholder="Explain why the application was rejected..." required></textarea>

          </div>

          <div class="modal-footer">
            <button class="btn btn-light" data-bs-dismiss="modal">
              Cancel
            </button>

            <button class="btn btn-danger">
              Reject Application
            </button>

          </div>
        </form>

      </div>
    </div>
  </div>

  {{-- credentials model --}}
  @if(session('credentials'))

    <div class="modal fade" id="credentialsModal" tabindex="-1">

      <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4">

          <div class="modal-header bg-success text-white">

            <h5 class="modal-title">

              <i class="fas fa-circle-check me-2"></i>

              Student Account Created

            </h5>

          </div>

          <div class="modal-body">

            <p class="text-muted">

              Share these credentials with the student.

            </p>

            <div class="credential-box">

              <div>

                <label>Name</label>

                <strong>{{ session('credentials.name') }}</strong>

              </div>

              <div>

                <label>Email</label>

                <strong id="studentEmail">

                  {{ session('credentials.email') }}

                </strong>

              </div>

              <div>

                <label>Temporary Password</label>

                <strong id="studentPassword">

                  {{ session('credentials.password') }}

                </strong>

              </div>

            </div>

          </div>

          <div class="modal-footer">

            <button class="btn btn-primary" id="copyCredentials">

              <i class="fas fa-copy me-2"></i>

              Copy Credentials

            </button>

            <button class="btn btn-light" data-bs-dismiss="modal">

              Close

            </button>

          </div>

        </div>

      </div>

    </div>

  @endif
@endsection

@push('scripts')

  @if(session('credentials'))
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(
          document.getElementById('credentialsModal')
        ).show();
      });


      document.getElementById('copyCredentials').onclick = function () {
        navigator.clipboard.writeText(
          `
                Student Login
                Email: {{ session('credentials.email') }}
                Password: {{ session('credentials.password') }}
              `
        );
        this.innerHTML =
          '<i class="fas fa-check me-2"></i>Copied';
      };

    </script>
  @endif
@endpush