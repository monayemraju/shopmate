@extends('layouts.app')

@section('title', 'Choose New Password')

@section('content')

<section class="page-header py-4">
  <div class="container">
    <h1 class="h3 fw-bold mb-1">New Password</h1>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="auth-card p-4 p-md-5">
      <h1 class="h4 fw-bold text-center mb-4">Choose a new password</h1>

      <form class="row g-3" action="{{ url('/reset-password') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="col-12">
          <label class="form-label">Email address</label>
          <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email', $email) }}" required>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-12">
          <label class="form-label">New password</label>
          <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                 minlength="8" required>
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @else
            <div class="form-text">At least 8 characters.</div>
          @enderror
        </div>

        <div class="col-12">
          <label class="form-label">Confirm new password</label>
          <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <div class="col-12">
          <button class="btn btn-primary w-100 btn-lg">Change Password</button>
        </div>
      </form>
    </div>
  </div>
</section>

@endsection
