@extends('layouts.app')

@section('title', 'Shop')

@section('content')

<section class="page-header py-4">
  <div class="container">
    <h1 class="h3 fw-bold mb-1">Shop</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active">Shop</li>
      </ol>
    </nav>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <form action="{{ url('/shop') }}" method="GET">

      @if (request('q'))
        <input type="hidden" name="q" value="{{ request('q') }}">
      @endif

      <div class="row g-4">

        <!-- filters -->
        <aside class="col-lg-3">

          <div class="border rounded-3 p-3 mb-4">
            <h6 class="fw-bold mb-3">Categories</h6>
            <div class="d-grid gap-2">
              @foreach ($categories as $category)
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="cat[]"
                         value="{{ $category->slug }}" id="cat-{{ $category->slug }}"
                         {{ in_array($category->slug, $selectedCats) ? 'checked' : '' }}>
                  <label class="form-check-label" for="cat-{{ $category->slug }}">{{ $category->name }}</label>
                </div>
              @endforeach
            </div>
          </div>

          <div class="border rounded-3 p-3 mb-4">
            <h6 class="fw-bold mb-3">Max Price</h6>
            <input type="range" class="form-range" name="max" id="priceRange"
                   min="0" max="{{ $maxPrice }}" step="100" value="{{ $currentMax }}"
                   oninput="document.getElementById('priceLabel').textContent = '৳' + this.value">
            <div class="d-flex justify-content-between small text-muted">
              <span>৳0</span><span id="priceLabel">৳{{ $currentMax }}</span>
            </div>
          </div>

          <div class="border rounded-3 p-3 mb-4">
            <h6 class="fw-bold mb-3">Brand</h6>
            <div class="d-grid gap-2">
              @foreach ($brands as $brand)
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="brand[]"
                         value="{{ $brand->slug }}" id="brand-{{ $brand->slug }}"
                         {{ in_array($brand->slug, $selectedBrands) ? 'checked' : '' }}>
                  <label class="form-check-label" for="brand-{{ $brand->slug }}">{{ $brand->name }}</label>
                </div>
              @endforeach
            </div>
          </div>

          <button type="submit" class="btn btn-primary w-100 mb-2">
            <i class="bi bi-funnel me-1"></i> Apply Filters
          </button>
          <a href="{{ url('/shop') }}" class="btn btn-outline-secondary w-100">
            <i class="bi bi-x-circle me-1"></i> Clear Filters
          </a>
        </aside>

        <!-- products -->
        <div class="col-lg-9">
          <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <span class="text-muted small">{{ $products->total() }} products found</span>
            <select class="form-select form-select-sm w-auto" name="sort" onchange="this.form.submit()">
              <option value="default" {{ $sort == 'default' ? 'selected' : '' }}>Sort by: Default</option>
              <option value="low" {{ $sort == 'low' ? 'selected' : '' }}>Price: Low to High</option>
              <option value="high" {{ $sort == 'high' ? 'selected' : '' }}>Price: High to Low</option>
              <option value="rating" {{ $sort == 'rating' ? 'selected' : '' }}>Top Rated</option>
              <option value="name" {{ $sort == 'name' ? 'selected' : '' }}>Name A-Z</option>
            </select>
          </div>

          <div class="row g-4">
            @forelse ($products as $product)
              @include('partials.product-card')
            @empty
              <div class="col-12 text-center py-5 empty-state">
                <i class="bi bi-search"></i>
                <p class="mt-3 text-muted">No product found.</p>
              </div>
            @endforelse
          </div>

          <div class="mt-5 d-flex justify-content-center">
            {{ $products->links() }}
          </div>
        </div>

      </div>
    </form>
  </div>
</section>

@endsection
