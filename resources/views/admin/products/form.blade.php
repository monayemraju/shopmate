@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Product' : 'Add Product')

@section('content')

    @php
        // ভুল হয়ে ফর্ম ফেরত এলে আগের টিক চিহ্ন ধরে রাখে
        $hadErrors = session()->hasOldInput();
        $isActive = $hadErrors ? old('is_active') : ($product->exists ? $product->is_active : true);
        $isFeatured = $hadErrors ? old('is_featured') : $product->is_featured;
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">{{ $product->exists ? 'Edit Product' : 'Add Product' }}</h1>
        <a href="{{ url('/admin/products') }}" class="btn btn-outline-secondary btn-sm">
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

    <form action="{{ $product->exists ? url('/admin/products/' . $product->id) : url('/admin/products') }}" method="POST"
        enctype="multipart/form-data" class="row g-4">
        @csrf

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $product->name) }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="5">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Price (৳) <span class="text-danger">*</span></label>
                            <input type="number" name="price" step="0.01" min="0" class="form-control"
                                value="{{ old('price', $product->price) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Old Price (৳)</label>
                            <input type="number" name="old_price" step="0.01" min="0" class="form-control"
                                value="{{ old('old_price', $product->old_price) }}">
                            <div class="form-text">Shows as a cut-off price</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Stock <span class="text-danger">*</span></label>
                            <input type="number" name="stock" step="1" min="0" class="form-control"
                                value="{{ old('stock', $product->stock ?? 0) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">SKU</label>
                            <input type="text" name="sku" class="form-control"
                                value="{{ old('sku', $product->sku) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Badge</label>
                            <input type="text" name="badge" class="form-control" placeholder="Sale, New, Hot"
                                value="{{ old('badge', $product->badge) }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Sizes</label>
                            <input type="text" name="sizes" class="form-control" placeholder="S, M, L, XL"
                                value="{{ old('sizes', implode(', ', $product->sizes ?? [])) }}">
                            <div class="form-text">Separate with commas. Shoes: 39, 40, 41. Leave empty if there is no size
                                choice.</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Colors</label>
                            <div id="colorList" class="d-flex flex-wrap gap-2 mb-2">
                                @foreach (old('colors', $product->colors ?? []) as $color)
                                    <div class="input-group input-group-sm w-auto color-item">
                                        <input type="color" name="colors[]" class="form-control form-control-color"
                                            value="{{ $color }}">
                                        <button type="button" class="btn btn-outline-danger"
                                            onclick="this.closest('.color-item').remove()">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addColor()">
                                <i class="bi bi-plus"></i> Add color
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Choose...</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Brand</label>
                        <select name="brand_id" class="form-select">
                            <option value="">No brand</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}"
                                    {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <label class="form-label">
                        Main Image @if (!$product->exists)
                            <span class="text-danger">*</span>
                        @endif
                    </label>

                    @if ($product->image)
                        <img src="{{ asset($product->image) }}" alt="" class="img-fluid rounded mb-3 d-block"
                            style="max-height:180px">
                    @endif

                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp"
                        {{ $product->exists ? '' : 'required' }}>
                    <div class="form-text">JPG, PNG or WebP, up to 2 MB.
                        {{ $product->exists ? 'Leave empty to keep the current image.' : '' }}</div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <label class="form-label">Extra Images</label>
                            @if ($product->exists && $product->images->count() > 0)
                                <div class="row g-2 mb-3">
                                    @foreach ($product->images as $image)
                                        <div class="col-4 position-relative">
                                            <img src="{{ asset($image->path) }}" alt=""
                                                class="img-fluid rounded" style="aspect-ratio:1/1;object-fit:cover">
                                            <button type="submit" form="imageDeleteForm"
                                                formaction="{{ url('/admin/product-images/' . $image->id . '/delete') }}"
                                                class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 py-0 px-1"
                                                onclick="return confirm('Remove this image?')">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <input type="file" name="gallery[]" class="form-control" accept=".jpg,.jpeg,.png,.webp"
                                multiple>
                            <div class="form-text">Up to 6 extra images, 2 MB each. Hold Ctrl to pick more than one.</div>
                        </div>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
                            {{ $isActive ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">Visible in shop</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured"
                            value="1" {{ $isFeatured ? 'checked' : '' }}>
                        <label class="form-check-label" for="isFeatured">Show in Featured on home page</label>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary w-100 btn-lg">
                {{ $product->exists ? 'Save Changes' : 'Add Product' }}
            </button>

        </div>
    </form>

    <form id="imageDeleteForm" method="POST">
        @csrf
    </form>

@endsection

@push('scripts')
    <script>
        function addColor() {
            var item = document.createElement('div');
            item.className = 'input-group input-group-sm w-auto color-item';
            item.innerHTML =
                '<input type="color" name="colors[]" class="form-control form-control-color" value="#0f172a">' +
                '<button type="button" class="btn btn-outline-danger" onclick="this.closest(\'.color-item\').remove()">' +
                '<i class="bi bi-x"></i></button>';

            document.getElementById('colorList').appendChild(item);
        }
    </script>
@endpush
