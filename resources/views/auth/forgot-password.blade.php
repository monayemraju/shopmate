@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')

<section class="page-header py-4">
  <div class="container">
    <h1 class="h3 fw-bold mb-1">Forgot Password</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ url('/login') }}">Login</a></li>
        <li class="breadcrumb-item active">Forgot password</li>
      </ol>
    </nav>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="auth-card p-4 p-md-5">
      <h1 class="h4 fw-bold text-center mb-1">Reset your password</h1>
      <p class="text-muted text-center small mb-4">
        Enter your email and we will send you a link to choose a new password.
      </p>

      <form class="row g-3" action="{{ url('/forgot-password') }}" method="POST">
        @csrf

        <div class="col-12">
          <label class="form-label">Email address</label>
          <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email') }}" required>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-12">
          <button class="btn btn-primary w-100 btn-lg">Send Reset Link</button>
        </div>
      </form>

      <p class="text-center small mt-4 mb-0">
        <a href="{{ url('/login') }}">Back to login</a>
      </p>
    </div>
  </div>
</section>

@endsection
