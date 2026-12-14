@extends('layouts.app')

@section('title', 'About Us')

@section('content')

<section class="page-header py-4">
  <div class="container">
    <h1 class="h3 fw-bold mb-1">About Us</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active">About</li>
      </ol>
    </nav>
  </div>
</section>

<section class="py-5">
  <div class="container">

    <div class="row g-5 align-items-center mb-5">
      <div class="col-lg-6">
        <h2 class="fw-bold mb-3">About {{ config('app.name') }}</h2>
        <p class="text-muted">{!! nl2br(e(config('shop.about'))) !!}</p>
        <a href="{{ url('/shop') }}" class="btn btn-primary mt-2">
          Start Shopping <i class="bi bi-arrow-right"></i>
        </a>
      </div>
      <div class="col-lg-6">
        <img src="{{ asset('assets/img/promo1.svg') }}" class="img-fluid rounded-4" alt="{{ config('app.name') }}">
      </div>
    </div>

    <h3 class="fw-bold text-center mb-4">Why shop with us</h3>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="border rounded-3 p-4 h-100 text-center">
          <i class="bi bi-cash-coin fs-1 text-primary"></i>
          <h6 class="fw-bold mt-3">Cash on Delivery</h6>
          <p class="text-muted small mb-0">Pay when your order arrives at your door.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="border rounded-3 p-4 h-100 text-center">
          <i class="bi bi-truck fs-1 text-primary"></i>
          <h6 class="fw-bold mt-3">Delivery Inside & Outside Dhaka</h6>
          <p class="text-muted small mb-0">The delivery charge is shown before you place your order.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="border rounded-3 p-4 h-100 text-center">
          <i class="bi bi-people fs-1 text-primary"></i>
          <h6 class="fw-bold mt-3">Friendly Support</h6>
          <p class="text-muted small mb-0">Call or write to us any time, we are happy to help.</p>
        </div>
      </div>
    </div>

  </div>
</section>

@endsection
