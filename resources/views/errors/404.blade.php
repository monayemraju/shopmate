@extends('layouts.app')

@section('title', 'Page not found')

@section('content')

<section class="py-5">
  <div class="container text-center py-5">
    <h1 class="fw-bold text-primary" style="font-size:6rem;line-height:1">404</h1>
    <h2 class="h4 fw-bold">Page not found</h2>
    <p class="text-muted">The page you are looking for does not exist or has been moved.</p>
    <div class="d-flex gap-2 justify-content-center flex-wrap mt-4">
      <a href="{{ url('/') }}" class="btn btn-primary btn-lg">Back to Home</a>
      <a href="{{ url('/shop') }}" class="btn btn-outline-secondary btn-lg">Go to Shop</a>
    </div>
  </div>
</section>

@endsection
