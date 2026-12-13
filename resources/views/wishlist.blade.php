@extends('layouts.app')

@section('title', 'Wishlist')

@section('content')

<section class="page-header py-4">
  <div class="container">
    <h1 class="h3 fw-bold mb-1">My Wishlist</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active">Wishlist</li>
      </ol>
    </nav>
  </div>
</section>

<section class="py-5">
  <div class="container">

    @if ($products->isEmpty())
      <div class="text-center py-5 empty-state">
        <i class="bi bi-heart"></i>
        <h3 class="h5 mt-3">Your wishlist is empty</h3>
        <p class="text-muted">Save the products you love and find them here later.</p>
        <a href="{{ url('/shop') }}" class="btn btn-primary"><i class="bi bi-bag me-1"></i> Browse Products</a>
      </div>
    @else
      <div class="row g-4" id="wishlistGrid">
        @foreach ($products as $product)
          @include('partials.product-card')
        @endforeach
      </div>

      <div class="text-center mt-5">
        <form action="{{ url('/wishlist/clear') }}" method="POST">
          @csrf
          <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i> Clear Wishlist</button>
        </form>
      </div>
    @endif

  </div>
</section>

@endsection
