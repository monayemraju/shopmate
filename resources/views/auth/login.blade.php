@extends('layouts.app')

@section('title', 'Login')

@section('content')

    <section class="page-header py-4">
        <div class="container">
            <h1 class="h3 fw-bold mb-1">Login</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">Login</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="auth-card p-4 p-md-5">
                <h1 class="h4 fw-bold text-center mb-1">Welcome back</h1>
                <p class="text-muted text-center small mb-4">Login to your {{ config('app.name') }} account</p>

                <form class="row g-3" action="{{ url('/login') }}" method="POST">
                    @csrf

                    <div class="col-12">
                        <label class="form-label">Email address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                placeholder="you@example.com" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" id="loginPass"
                                placeholder="••••••••" required>
                            <button class="btn btn-outline-secondary" type="button"
                                onclick="const p = document.getElementById('loginPass'); p.type = p.type === 'password' ? 'text' : 'password';">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Remember me</label>
                        </div>
                        <a href="{{ url('/forgot-password') }}" class="small">Forgot password?</a>
                    </div>

                    <div class="col-12">
                        <button class="btn btn-primary w-100 btn-lg">Login</button>
                    </div>
                </form>

                <p class="text-center small mt-4 mb-0">
                    Don't have an account? <a href="{{ url('/register') }}">Create one</a>
                </p>
            </div>
        </div>
    </section>

@endsection
