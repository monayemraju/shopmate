@extends('layouts.app')

@section('title', 'Register')

@section('content')

<section class="page-header py-4">
  <div class="container">
    <h1 class="h3 fw-bold mb-1">Create Account</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active">Register</li>
      </ol>
    </nav>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="auth-card p-4 p-md-5">
      <h1 class="h4 fw-bold text-center mb-1">Create an account</h1>
      <p class="text-muted text-center small mb-4">It only takes a minute</p>

      <form class="row g-3" action="{{ url('/register') }}" method="POST">
        @csrf

        <div class="col-md-6">
          <label class="form-label">First Name</label>
          <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                 value="{{ old('first_name') }}" required>
          @error('first_name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Last Name</label>
          <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                 value="{{ old('last_name') }}" required>
          @error('last_name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-12">
          <label class="form-label">Email address</label>
          <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email') }}" required>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-12">
          <label class="form-label">Phone</label>
          <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                 placeholder="01712345678" value="{{ old('phone') }}" required>
          @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                 minlength="8" required>
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @else
            <div class="form-text">At least 8 characters.</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Confirm Password</label>
          <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <div class="col-12">
          <div class="form-check">
            <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" required>
            <label class="form-check-label small" for="terms">
              I agree to the <a href="#">terms and privacy policy</a>
            </label>
            @error('terms')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="col-12">
          <button class="btn btn-primary w-100 btn-lg">Create Account</button>
        </div>
      </form>

      <p class="text-center small mt-4 mb-0">
        Already have an account? <a href="{{ url('/login') }}">Login here</a>
      </p>
    </div>
  </div>
</section>

@endsection
