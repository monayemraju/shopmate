@extends('layouts.admin')

@section('title', 'Categories')

@section('content')

<h1 class="h4 fw-bold mb-4">Categories</h1>

<div class="row g-4">

  <div class="col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Name</th>
              <th>Slug</th>
              <th class="text-center">Products</th>
              <th class="text-center">Active</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @forelse ($categories as $category)
              <tr>
                <td>
                  <input type="text" name="name" form="cat{{ $category->id }}"
                         class="form-control form-control-sm" value="{{ $category->name }}" required>
                </td>
                <td class="text-muted small">{{ $category->slug }}</td>
                <td class="text-center">{{ $category->products_count }}</td>
                <td class="text-center">
                  <input type="checkbox" name="is_active" value="1" form="cat{{ $category->id }}"
                         class="form-check-input" {{ $category->is_active ? 'checked' : '' }}>
                </td>
                <td>
                  <div class="d-flex gap-1 justify-content-end">
                    <form id="cat{{ $category->id }}" action="{{ url('/admin/categories/' . $category->id) }}" method="POST">
                      @csrf
                      <button class="btn btn-sm btn-primary">Save</button>
                    </form>
                    <form action="{{ url('/admin/categories/' . $category->id . '/delete') }}" method="POST"
                          onsubmit="return confirm('Delete this category?')">
                      @csrf
                      <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted py-4">No categories yet</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Add Category</h6>
        <form action="{{ url('/admin/categories') }}" method="POST">
          @csrf
          <input type="text" name="name" class="form-control mb-3 @error('name') is-invalid @enderror"
                 placeholder="Category name" required>
          @error('name')
            <div class="invalid-feedback d-block mb-3">{{ $message }}</div>
          @enderror
          <button class="btn btn-primary w-100">Add</button>
        </form>
      </div>
    </div>
  </div>

</div>

@endsection
