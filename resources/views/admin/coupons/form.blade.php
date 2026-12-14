@extends('layouts.admin')

@section('title', $coupon->exists ? 'Edit Coupon' : 'Add Coupon')

@section('content')

@php
  $hadErrors = session()->hasOldInput();
  $isActive = $hadErrors ? old('is_active') : ($coupon->exists ? $coupon->is_active : true);
  $oncePerUser = $hadErrors ? old('once_per_user') : ($coupon->exists ? $coupon->once_per_user : true);
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h4 fw-bold mb-0">{{ $coupon->exists ? 'Edit Coupon' : 'Add Coupon' }}</h1>
  <a href="{{ url('/admin/coupons') }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Back
  </a>
</div>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ $coupon->exists ? url('/admin/coupons/' . $coupon->id) : url('/admin/coupons') }}"
      method="POST" class="row g-4">
  @csrf

  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label">Code <span class="text-danger">*</span></label>
            <input type="text" name="code" class="form-control text-uppercase" placeholder="WELCOME10"
                   value="{{ old('code', $coupon->code) }}" required>
            <div class="form-text">Letters, numbers, dash or underscore.</div>
          </div>

          <div class="col-md-3">
            <label class="form-label">Type <span class="text-danger">*</span></label>
            <select name="type" class="form-select" required>
              <option value="percent" {{ old('type', $coupon->type) == 'percent' ? 'selected' : '' }}>Percent (%)</option>
              <option value="fixed" {{ old('type', $coupon->type) == 'fixed' ? 'selected' : '' }}>Fixed amount (৳)</option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">Value <span class="text-danger">*</span></label>
            <input type="number" name="value" step="0.01" min="0.01" class="form-control"
                   value="{{ old('value', $coupon->value) }}" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Minimum Order (৳)</label>
            <input type="number" name="min_order" step="1" min="0" class="form-control"
                   value="{{ old('min_order', $coupon->min_order) }}">
          </div>

          <div class="col-md-4">
            <label class="form-label">Maximum Discount (৳)</label>
            <input type="number" name="max_discount" step="1" min="0" class="form-control"
                   value="{{ old('max_discount', $coupon->max_discount) }}">
            <div class="form-text">Only for percent coupons. Empty means no limit.</div>
          </div>

          <div class="col-md-4">
            <label class="form-label">Total Uses Allowed</label>
            <input type="number" name="max_uses" step="1" min="1" class="form-control"
                   value="{{ old('max_uses', $coupon->max_uses) }}">
            <div class="form-text">Empty means unlimited.</div>
          </div>

          <div class="col-md-6">
            <label class="form-label">Starts On</label>
            <input type="date" name="starts_at" class="form-control"
                   value="{{ old('starts_at', optional($coupon->starts_at)->format('Y-m-d')) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Ends On</label>
            <input type="date" name="expires_at" class="form-control"
                   value="{{ old('expires_at', optional($coupon->expires_at)->format('Y-m-d')) }}">
            <div class="form-text">The coupon works through this whole day.</div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body">
        <div class="form-check form-switch mb-2">
          <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
                 {{ $isActive ? 'checked' : '' }}>
          <label class="form-check-label" for="isActive">Active</label>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="once_per_user" id="oncePerUser" value="1"
                 {{ $oncePerUser ? 'checked' : '' }}>
          <label class="form-check-label" for="oncePerUser">One use per customer</label>
        </div>
      </div>
    </div>

    <button class="btn btn-primary w-100 btn-lg">
      {{ $coupon->exists ? 'Save Changes' : 'Add Coupon' }}
    </button>
  </div>
</form>

@endsection
