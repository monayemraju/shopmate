@extends('layouts.admin')

@section('title', $banner->exists ? 'Edit Banner' : 'Add Banner')

@section('content')

@php
  $hadErrors = session()->hasOldInput();
  $isActive = $hadErrors ? old('is_active') : ($banner->exists ? $banner->is_active : true);
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h4 fw-bold mb-0">{{ $banner->exists ? 'Edit Banner' : 'Add Banner' }}</h1>
  <a href="{{ url('/admin/banners') }}" class="btn btn-outline-secondary btn-sm">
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

<form action="{{ $banner->exists ? url('/admin/banners/' . $banner->id) : url('/admin/banners') }}"
      method="POST" enctype="multipart/form-data" class="row g-4">
  @csrf

  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="row g-3">

          <div class="col-12">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $banner->title) }}" required>
          </div>

          <div class="col-12">
            <label class="form-label">Subtitle</label>
            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $banner->subtitle) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Small Badge</label>
            <input type="text" name="badge" class="form-control" placeholder="New In, Sale..."
                   value="{{ old('badge', $banner->badge) }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Button Text <span class="text-danger">*</span></label>
            <input type="text" name="button_text" class="form-control"
                   value="{{ old('button_text', $banner->button_text ?: 'Shop Now') }}" required>
          </div>

          <div class="col-md-8">
            <label class="form-label">Button Link <span class="text-danger">*</span></label>
            <input type="text" name="link" class="form-control"
                   value="{{ old('link', $banner->link ?: '/shop') }}" required>
            <div class="form-text">Example: /shop or /shop?cat=men</div>
          </div>

          <div class="col-md-4">
            <label class="form-label">Order</label>
            <input type="number" name="sort_order" min="0" class="form-control"
                   value="{{ old('sort_order', $banner->sort_order ?? 0) }}">
          </div>

        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">

    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body">
        <label class="form-label">
          Image @if (!$banner->exists)<span class="text-danger">*</span>@endif
        </label>

        @if ($banner->image)
          <img src="{{ asset($banner->image) }}" alt="" class="img-fluid rounded mb-3 d-block">
        @endif

        <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp"
               {{ $banner->exists ? '' : 'required' }}>
        <div class="form-text">
          Best size: 1400 x 560 pixels. JPG, PNG or WebP, up to 3 MB.
          {{ $banner->exists ? 'Leave empty to keep the current image.' : '' }}
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
                 {{ $isActive ? 'checked' : '' }}>
          <label class="form-check-label" for="isActive">Show on home page</label>
        </div>
      </div>
    </div>

    <button class="btn btn-primary w-100 btn-lg">
      {{ $banner->exists ? 'Save Changes' : 'Add Banner' }}
    </button>

  </div>
</form>

@endsection
