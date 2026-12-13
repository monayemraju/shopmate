@extends('layouts.admin')

@section('title', 'Products')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h4 fw-bold mb-0">Products</h1>
  <a href="{{ url('/admin/products/create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg me-1"></i> Add Product
  </a>
</div>

<form action="{{ url('/admin/products') }}" method="GET" class="row g-2 mb-3">
  <div class="col-md-5">
    <input type="text" name="q" class="form-control form-control-sm"
           placeholder="Search by name or SKU" value="{{ request('q') }}">
  </div>
  <div class="col-md-4">
    <select name="category" class="form-select form-select-sm">
      <option value="">All categories</option>
      @foreach ($categories as $category)
        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
          {{ $category->name }}
        </option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3">
    <button class="btn btn-sm btn-dark w-100">Filter</button>
  </div>
</form>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:70px"></th>
          <th>Product</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($products as $product)
          <tr>
            <td>
              <img src="{{ asset($product->image) }}" alt="" class="rounded"
                   style="width:52px;height:52px;object-fit:cover">
            </td>
            <td>
              <div class="fw-semibold">{{ $product->name }}</div>
              @if ($product->sku)
                <small class="text-muted">{{ $product->sku }}</small>
              @endif
            </td>
            <td>{{ $product->category->name }}</td>
            <td>
              ৳{{ number_format($product->price) }}
              @if ($product->old_price)
                <br><small class="text-muted text-decoration-line-through">৳{{ number_format($product->old_price) }}</small>
              @endif
            </td>
            <td>
              <span class="badge text-bg-{{ $product->stock == 0 ? 'danger' : ($product->stock <= 5 ? 'warning' : 'success') }}">
                {{ $product->stock }}
              </span>
            </td>
            <td>
              @if ($product->is_active)
                <span class="badge text-bg-success">Active</span>
              @else
                <span class="badge text-bg-secondary">Hidden</span>
              @endif
              @if ($product->is_featured)
                <i class="bi bi-star-fill text-warning ms-1" title="Featured"></i>
              @endif
            </td>
            <td>
              <div class="d-flex gap-1 justify-content-end">
                <a href="{{ url('/admin/products/' . $product->id . '/edit') }}" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ url('/admin/products/' . $product->id . '/delete') }}" method="POST"
                      onsubmit="return confirm('Delete this product? This cannot be undone.')">
                  @csrf
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-5">No products found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-4 d-flex justify-content-center">
  {{ $products->links() }}
</div>

@endsection
