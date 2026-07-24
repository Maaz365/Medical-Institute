@extends('layouts.dashboard')

@section('title', 'Contact Settings')

@section('content')

  <div class="container-fluid">

    @if(session('success'))

      <div class="alert alert-success">

        {{ session('success') }}

      </div>

    @endif

    <form action="{{ route('admin.settings.contact.update') }}" method="POST">

      @csrf
      @method('PUT')

      <div class="settings-card">

        <h4>Hero Section</h4>

        <div class="mb-3">

          <label>Badge</label>

          <input type="text" name="hero_badge" class="form-control" value="{{ old('hero_badge', $contact->hero_badge) }}">

        </div>

        <div class="mb-3">

          <label>Hero Title</label>

          <input type="text" name="hero_title" class="form-control" value="{{ old('hero_title', $contact->hero_title) }}">

        </div>

        <div class="mb-3">

          <label>Description</label>

          <textarea name="hero_description" rows="4"
            class="form-control">{{ old('hero_description', $contact->hero_description) }}</textarea>

        </div>

      </div>

      <div class="settings-card">

        <h4>Quick Contact</h4>

        <div class="row">

          <div class="col-md-4">

            <label>Phone</label>

            <input type="text" name="phone" class="form-control" value="{{ old('phone', $contact->phone) }}">

          </div>

          <div class="col-md-4">

            <label>Email</label>

            <input type="email" name="email" class="form-control" value="{{ old('email', $contact->email) }}">

          </div>

          <div class="col-md-4">

            <label>Location</label>

            <input type="text" name="location" class="form-control" value="{{ old('location', $contact->location) }}">

          </div>

        </div>

      </div>

      <div class="settings-card">

        <h4>Contact Form</h4>

        <div class="mb-3">

          <label>Badge</label>

          <input type="text" name="form_badge" class="form-control" value="{{ old('form_badge', $contact->form_badge) }}">

        </div>

        <div class="mb-3">

          <label>Title</label>

          <input type="text" name="form_title" class="form-control" value="{{ old('form_title', $contact->form_title) }}">

        </div>

        <div class="mb-3">

          <label>Description</label>

          <textarea rows="4" name="form_description"
            class="form-control">{{ old('form_description', $contact->form_description) }}</textarea>

        </div>

      </div>

      <div class="settings-card">

        <h4>Contact Information Card</h4>

        <div class="mb-3">

          <label>Card Title</label>

          <input type="text" name="details_title" class="form-control"
            value="{{ old('details_title', $contact->details_title) }}">

        </div>

        <div class="mb-3">

          <label>Card Description</label>

          <textarea rows="3" name="details_description"
            class="form-control">{{ old('details_description', $contact->details_description) }}</textarea>

        </div>

        <div class="mb-3">

          <label>Address</label>

          <input type="text" name="address" class="form-control" value="{{ old('address', $contact->address) }}">

        </div>

        <div class="row">

          <div class="col-md-6">

            <label>Office Days</label>

            <input type="text" name="office_days" class="form-control"
              value="{{ old('office_days', $contact->office_days) }}">

          </div>

          <div class="col-md-6">

            <label>Office Hours</label>

            <input type="text" name="office_hours" class="form-control"
              value="{{ old('office_hours', $contact->office_hours) }}">

          </div>

        </div>

      </div>

      <div class="text-end mt-4">

        <button class="btn btn-primary">

          Save Contact Page

        </button>

      </div>

    </form>

  </div>

@endsection