@extends('layouts.admin')

@section('title', 'Settings')

@section('content')

<h1 class="h4 fw-bold mb-4">Shop Settings</h1>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ url('/admin/settings') }}" method="POST" class="row g-4">
  @csrf

  <div class="col-lg-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Contact Information</h6>

        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control"
                 value="{{ old('phone', config('shop.phone')) }}">
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control"
                 value="{{ old('email', config('shop.email')) }}">
        </div>

        <div>
          <label class="form-label">Address</label>
          <input type="text" name="address" class="form-control"
                 value="{{ old('address', config('shop.address')) }}">
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Delivery & Tax</h6>

        <div class="mb-3">
          <label class="form-label">Delivery charge, inside Dhaka (৳)</label>
          <input type="number" name="shipping_dhaka" min="0" step="1" class="form-control"
                 value="{{ old('shipping_dhaka', config('shop.shipping_dhaka')) }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Delivery charge, outside Dhaka (৳)</label>
          <input type="number" name="shipping_outside" min="0" step="1" class="form-control"
                 value="{{ old('shipping_outside', config('shop.shipping_outside')) }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Free delivery on orders over (৳)</label>
          <input type="number" name="free_shipping_over" min="0" step="1" class="form-control"
                 value="{{ old('free_shipping_over', config('shop.free_shipping_over')) }}" required>
          <div class="form-text">Set a very high number if you never want free delivery.</div>
        </div>

        <div>
          <label class="form-label">Tax / VAT (%)</label>
          <input type="number" name="tax_rate" min="0" max="100" step="0.01" class="form-control"
                 value="{{ old('tax_rate', config('shop.tax_rate')) }}" required>
          <div class="form-text">0 means no tax line is shown. If your prices already include VAT, keep this 0.</div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <button class="btn btn-primary btn-lg">Save Settings</button>
  </div>
</form>

@endsection
