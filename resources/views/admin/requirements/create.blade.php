@extends('layouts.dashboard')

@section('title', 'Add Requirement')

@section('content')

  <div class="container-fluid">

    <div class="page-header mb-4">

      <h2>Add Admission Requirement</h2>

      <p class="text-muted">
        Create a new admission requirement.
      </p>

    </div>

    <div class="form-card">

      <form action="{{ route('admin.requirements.store') }}" method="POST">

        @csrf

        <div class="mb-4">

          <label class="form-label">

            Requirement

          </label>

          <input type="text" name="title" class="form-control" value="{{ old('title') }}">

        </div>

        <div class="mb-4">

          <label class="form-label">

            Display Order

          </label>

          <input type="number" name="sort_order" class="form-control" value="1">

        </div>

        <div class="mb-4">

          <label class="form-label">

            Status

          </label>

          <select name="status" class="form-select">

            <option value="1">

              Active

            </option>

            <option value="0">

              Hidden

            </option>

          </select>

        </div>

        <button class="btn btn-primary">

          <i class="fas fa-save me-2"></i>

          Save Requirement

        </button>

      </form>

    </div>

  </div>

@endsection