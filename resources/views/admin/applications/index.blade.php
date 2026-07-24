@extends('layouts.dashboard')

@section('content')

    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="page-header mb-4">
            <div>
                <h2>Applications</h2>
                <p>
                    Manage, review and approve student admission applications.
                </p>
            </div>
        </div>

        {{-- search --}}
        {{-- Search --}}
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.applications.index') }}">
                    <div class="row g-3 align-items-center">

                        <div class="col-12 col-lg-8">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-primary"></i>
                                </span>

                                <input type="text" name="search" class="form-control border-start-0"
                                    placeholder="Search application, student or program..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="col-6 col-lg-2 d-grid">
                            <button class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>
                                Search
                            </button>
                        </div>

                        <div class="col-6 col-lg-2 d-grid">
                            <a href="{{ route('admin.applications.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-rotate me-2"></i>
                                Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>


        {{-- Desktop / Tablet Table --}}
        <div class="card shadow-sm border-0 rounded-4 d-none d-lg-block">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Application No</th>
                            <th>Student</th>
                            <th>Program</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($applications as $application)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $application->application_number }}</strong></td>
                                <td>{{ $application->full_name }}</td>
                                <td>{{ $application->program->name }}</td>
                                <td>{{ $application->phone }}</td>
                                <td>
                                    @if($application->status == 'Pending')
                                        <span class="py-1 px-2 rounded bg-warning text-dark">
                                            Pending
                                        </span>
                                    @elseif($application->status == 'Approved')
                                        <span class="py-1 px-2 rounded bg-success text-light">
                                            Approved
                                        </span>
                                    @else
                                        <span class="py-1 px-2 rounded bg-danger text-light">
                                            Rejected
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $application->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.applications.show', $application) }}"
                                        class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i>
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    No applications found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        {{-- Mobile Cards --}}
        <div class="d-lg-none">

            @forelse($applications as $application)

                <div class="card shadow-sm border-0 rounded-4 mb-3">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">

                            <h6 class="fw-bold mb-0">
                                {{ $application->full_name }}
                            </h6>

                            @if($application->status == 'Pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($application->status == 'Approved')
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-danger">Rejected</span>
                            @endif

                        </div>

                        <div class="row small gy-2">

                            <div class="col-12">
                                <strong>Application No:</strong><br>
                                {{ $application->application_number }}
                            </div>

                            <div class="col-6">
                                <strong>Program</strong><br>
                                {{ $application->program->name }}
                            </div>

                            <div class="col-6">
                                <strong>Phone</strong><br>
                                {{ $application->phone }}
                            </div>

                            <div class="col-12">
                                <strong>Date</strong><br>
                                {{ $application->created_at->format('d M Y') }}
                            </div>

                        </div>

                        <div class="mt-3">

                            <a href="{{ route('admin.applications.show', $application) }}" class="btn btn-primary w-100">

                                <i class="fas fa-eye me-2"></i>

                                View Application

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body text-center py-5">

                        No applications found.

                    </div>

                </div>

            @endforelse

        </div>

        <div class="mt-4">
            {{ $applications->links() }}
        </div>

    </div>
@endsection