@extends('layouts.dashboard')

@section('title', 'Edit Requirement')

@section('content')

  <div class="container-fluid">

    <div class="page-header mb-4">

      <h2>Edit Admission Requirement</h2>

    </div>

    <div class="form-card">

      <form action="{{ route('admin.requirements.update', $admission_requirement) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">

          <label class="form-label">

            Requirement

          </label>

          <input type="text" name="title" class="form-control" value="{{ old('title', $admission_requirement->title) }}">

        </div>

        <div class="mb-4">

          <label class="form-label">

            Display Order

          </label>

          <input type="number" name="sort_order" class="form-control"
            value="{{ old('sort_order', $admission_requirement->sort_order) }}">

        </div>

        <div class="mb-4">

          <label class="form-label">

            Status

          </label>

          <select name="status" class="form-select">

            <option value="1" {{ $admission_requirement->status ? 'selected' : '' }}>

              Active

            </option>

            <option value="0" {{ !$admission_requirement->status ? 'selected' : '' }}>

              Hidden

            </option>

          </select>

        </div>

        <button class="btn btn-warning">

          <i class="fas fa-pen me-2"></i>

          Update Requirement

        </button>

      </form>

    </div>

  </div>

@endsection