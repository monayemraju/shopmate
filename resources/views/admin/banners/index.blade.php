@extends('layouts.admin')

@section('title', 'Banners')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h4 fw-bold mb-0">Home Banners</h1>
  <a href="{{ url('/admin/banners/create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg me-1"></i> Add Banner
  </a>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th style="width:140px"></th>
          <th>Title</th>
          <th class="text-center">Order</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($banners as $banner)
          <tr>
            <td>
              <img src="{{ asset($banner->image) }}" alt="" class="rounded"
                   style="width:120px;height:48px;object-fit:cover">
            </td>
            <td>
              <div class="fw-semibold">{{ $banner->title }}</div>
              <small class="text-muted">{{ $banner->link }}</small>
            </td>
            <td class="text-center">{{ $banner->sort_order }}</td>
            <td>
              @if ($banner->is_active)
                <span class="badge text-bg-success">Active</span>
              @else
                <span class="badge text-bg-secondary">Hidden</span>
              @endif
            </td>
            <td>
              <div class="d-flex gap-1 justify-content-end">
                <a href="{{ url('/admin/banners/' . $banner->id . '/edit') }}" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ url('/admin/banners/' . $banner->id . '/delete') }}" method="POST"
                      onsubmit="return confirm('Delete this banner?')">
                  @csrf
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted py-5">No banners yet</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<p class="text-muted small mt-3">
  Banners show on the home page slider, lowest order number first.
</p>

@endsection
