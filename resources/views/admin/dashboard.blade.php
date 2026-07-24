@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')

  <div class="dashboard-header">
    <div>
      <h1 class="fw-bold">
        Welcome Back, {{ auth()->user()->name }}
      </h1>
      <p>
        Here's what's happening in your medical institute today.
      </p>
    </div>
    <div class="dashboard-date">
      <i class="fas fa-calendar-days me-2"></i>
      {{ now()->format('d M Y') }}
    </div>
  </div>

  {{-- statistics --}}
  <div class="row g-4 mb-5">

    <div class="col-xl-3 col-md-6">

      <div class="premium-stat-card">

        <div class="bg-icon">
          <i class="fa-regular fa-file"></i>
        </div>

        <div class="card-header-stat">

          <div class="icon-circle blue">
            <i class="fas fa-file-signature"></i>
          </div>

          <span class="trend up">
            <i class="fas fa-arrow-trend-up"></i>
            +12%
          </span>

        </div>

        <h2>{{ $totalApplications ?? 0 }}</h2>

        <h6>All Applications</h6>

        <small>Applications received</small>

      </div>

    </div>



    <div class="col-xl-3 col-md-6">

      <div class="premium-stat-card">

        <div class="bg-icon">
          <i class="fas fa-hourglass-half"></i>
        </div>

        <div class="card-header-stat">

          <div class="icon-circle orange">
            <i class="fas fa-hourglass-half"></i>
          </div>

          <span class="trend warning">
            Pending
          </span>

        </div>

        <h2>{{ $pendingApplications ?? 0 }}</h2>

        <h6>Pending Review</h6>

        <small>Waiting for approval</small>

      </div>

    </div>



    <div class="col-xl-3 col-md-6">

      <div class="premium-stat-card">

        <div class="bg-icon">
          <i class="fa-regular fa-circle-check"></i>
        </div>

        <div class="card-header-stat">

          <div class="icon-circle green">
            <i class="fas fa-circle-check"></i>
          </div>

          <span class="trend success">

            Approved

          </span>

        </div>

        <h2>{{ $approvedApplications ?? 0 }}</h2>

        <h6>Approved</h6>

        <small>Successfully accepted</small>

      </div>

    </div>




    <div class="col-xl-3 col-md-6">

      <div class="premium-stat-card">

        <div class="bg-icon">
          <i class="fa-regular fa-circle-xmark"></i>
        </div>

        <div class="card-header-stat">

          <div class="icon-circle red">
            <i class="fas fa-circle-xmark"></i>
          </div>

          <span class="trend danger">
            Rejected
          </span>

        </div>

        <h2>{{ $rejectedApplications ?? 0 }}</h2>

        <h6>Rejected</h6>

        <small>Application declined</small>

      </div>

    </div>

  </div>

  {{-- quick actions --}}
  <div class="row mb-4">

    <div class="col-12">

      <div class="dashboard-panel">

        <div class="panel-header">

          <h5>

            <i class="fas fa-bolt me-2"></i> Quick Actions

          </h5>

        </div>

        <div class="quick-actions">

          <a href="{{ route('admin.applications.index') }}" class="action-card">

            <div class="action-left">
              <div class="action-icon">
                <i class="fas fa-file-signature"></i>
              </div>

              <div>
                <h6>Applications</h6>
                <small>Manage admissions</small>
              </div>
            </div>

            <i class="fas fa-chevron-right action-arrow"></i>

          </a>
          <a href="{{ route('admin.programs.index') }}" class="action-card">

            <div class="action-left">
              <div class="action-icon">
                <i class="fas fa-book-medical"></i>
              </div>

              <div>
                <h6>Programs</h6>
                <small>Manage programs</small>
              </div>
            </div>

            <i class="fas fa-chevron-right action-arrow"></i>

          </a>
          <a href="{{ route('admin.students.index') }}" class="action-card">

            <div class="action-left">
              <div class="action-icon">
                <i class="fas fa-users"></i>
              </div>

              <div>
                <h6>Students</h6>
                <small>Manage students</small>
              </div>
            </div>

            <i class="fas fa-chevron-right action-arrow"></i>

          </a>
          <a href="{{ route('admin.news.index') }}" class="action-card">

            <div class="action-left">
              <div class="action-icon">
                <i class="fas fa-newspaper"></i>
              </div>

              <div>
                <h6>News</h6>
                <small>Manage news</small>
              </div>
            </div>

            <i class="fas fa-chevron-right action-arrow"></i>

          </a>
          <a href="{{ route('admin.settings.homepage') }}" class="action-card">

            <div class="action-left">
              <div class="action-icon">
                <i class="fas fa-cog"></i>
              </div>

              <div>
                <h6>Settings</h6>
                <small>Manage settings</small>
              </div>
            </div>

            <i class="fas fa-chevron-right action-arrow"></i>

          </a>

        </div>

      </div>

    </div>

  </div>

  <div class="row my-5">

    <!-- Chart -->
    <div class="col-lg-8 mb-5">
      <div class="dashboard-panel">

        <div class="panel-header">
          <h4>Applications Overview</h4>
          <span>{{ date('Y') }}</span>
        </div>

        <div class="chart-container">
          <canvas id="applicationsChart"></canvas>
        </div>

      </div>
    </div>

    <!-- Program Stats -->
    <div class="col-lg-4">

      <div class="dashboard-panel">

        <div class="panel-header">

          <h4>Top Programs</h4>

          <a href="{{ route('programs') }}" class="view-all">

            View All

            <i class="fas fa-arrow-right ms-1"></i>

          </a>

        </div>

        @foreach($programStatistics as $program)

          <div class="program-widget">

            <div class="program-top">

              <div>

                <h6>{{ $program->name }}</h6>

                <small>{{ $program->applications_count }} Applications</small>

              </div>

              <span>

                {{ $program->percentage }}%

              </span>

            </div>

            <div class="progress modern-progress">

              <div class="progress-bar" style="width:{{ $program->percentage }}%">
              </div>

            </div>

          </div>

        @endforeach

      </div>

    </div>

  </div>

  <div class="row">

    <div class="col-12">

      <div class="dashboard-panel">

        <div class="panel-header">
          <h5>
            <i class="fas fa-clock-rotate-left me-2"></i>
            Recent Applications
          </h5>
        </div>

        {{-- Desktop & Tablet --}}
        <div class="table-responsive d-none d-md-block">
          <table class="table align-middle">
            <thead>
              <tr>
                <th>Name</th>
                <th>Program</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>

            <tbody>

              @forelse($recentApplications as $application)

                @php
                  if ($application->status == 'Pending') {
                    $color = 'warning';
                  } elseif ($application->status == 'Approved') {
                    $color = 'success';
                  } else {
                    $color = 'danger';
                  }
                @endphp

                <tr>
                  <td>{{ $application->full_name }}</td>
                  <td>{{ $application->program->name }}</td>
                  <td>
                    <span class="py-1 px-2 rounded bg-{{ $color }}">
                      {{ $application->status }}
                    </span>
                  </td>
                  <td>{{ $application->created_at->format('d M') }}</td>
                </tr>

              @empty

                <tr>
                  <td colspan="4" class="text-center py-5">
                    No applications yet.
                  </td>
                </tr>

              @endforelse

            </tbody>

          </table>
        </div>

        {{-- Mobile --}}
        <div class="d-block d-md-none">

          @forelse($recentApplications as $application)

            @php
              if ($application->status == 'Pending') {
                $color = 'warning';
              } elseif ($application->status == 'Approved') {
                $color = 'success';
              } else {
                $color = 'danger';
              }
            @endphp

            <div class="recent-card">

              <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0 fw-bold">
                  {{ $application->full_name }}
                </h6>

                <span class="bg-{{ $color }} py-1 px-2 rounded text-light">
                  {{ $application->status }}
                </span>
              </div>

              <div class="small text-muted mb-2">
                <i class="fas fa-graduation-cap me-1"></i>
                {{ $application->program->name }}
              </div>

              <div class="small text-muted">
                <i class="far fa-calendar me-1"></i>
                {{ $application->created_at->format('d M Y') }}
              </div>

            </div>

          @empty

            <div class="text-center py-5">
              No applications yet.
            </div>

          @endforelse

        </div>

      </div>

    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('applicationsChart');

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: [
          'Jan',
          'Feb',
          'Mar',
          'Apr',
          'May',
          'Jun',
          'Jul',
          'Aug',
          'Sep',
          'Oct',
          'Nov',
          'Dec'
        ],
        datasets: [{
          label: 'Applications',
          data: @json($monthlyApplications),
          borderColor: '#0095e4',
          backgroundColor: 'rgba(0,149,228,.12)',
          fill: true,
          tension: .4,
          borderWidth: 3,
          pointRadius: 5,
          pointHoverRadius: 8
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: {
              color: '#eef2f7'
            }
          },
          x: {
            grid: {
              display: false
            }
          }
        }
      }
    });

  </script>
@endsection