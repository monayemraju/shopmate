@extends('layouts.app')

@section('title', $product->name)

@section('content')

    <section class="page-header py-4">
        <div class="container">
            <h1 class="h3 fw-bold mb-1">Product Details</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/shop') }}">Shop</a></li>
                    <li class="breadcrumb-item active">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-5">

                <!-- picture -->
                <!-- picture -->
                <div class="col-lg-6">
                    <div class="gallery-main mb-3">
                        <img src="{{ asset($product->image) }}" id="mainImage" alt="{{ $product->name }}">
                    </div>

                    @if ($product->images->count() > 0)
                        <div class="row g-2 gallery-thumbs">
                            <div class="col-3">
                                <img src="{{ asset($product->image) }}" class="active" alt=""
                                    onclick="pickThumb(this)">
                            </div>
                            @foreach ($product->images as $image)
                                <div class="col-3">
                                    <img src="{{ asset($image->path) }}" alt="" onclick="pickThumb(this)">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- info -->
                <div class="col-lg-6">
                    @if ($product->brand)
                        <span class="badge text-bg-light text-muted mb-2">{{ $product->brand->name }}</span>
                    @endif
                    <h1 class="h3 fw-bold mb-2">{{ $product->name }}</h1>

                    <div class="d-flex align-items-center gap-2 mb-3">
                        @if ($product->reviews_count > 0)
                            <span class="rating">
                                @include('partials.stars', ['rating' => $product->rating])
                            </span>
                            <span class="text-muted small">
                                {{ $product->rating }} ({{ $product->reviews_count }}
                                {{ $product->reviews_count == 1 ? 'review' : 'reviews' }})
                            </span>
                        @else
                            <span class="text-muted small">No reviews yet</span>
                        @endif
                        @if ($product->stock > 0)
                            <span class="text-success small ms-2"><i class="bi bi-check-circle"></i> In Stock</span>
                        @else
                            <span class="text-danger small ms-2"><i class="bi bi-x-circle"></i> Out of Stock</span>
                        @endif
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <span class="h3 price mb-0">৳{{ number_format($product->price) }}</span>
                        @if ($product->old_price)
                            <span class="price-old">৳{{ number_format($product->old_price) }}</span>
                        @endif
                    </div>

                    <p class="text-muted">{{ $product->description }}</p>
                    <hr>

                    @if (!empty($product->sizes))
                        <div class="mb-3">
                            <label class="fw-semibold d-block mb-2">
                                Size: <span class="text-muted fw-normal" id="sizeLabel">{{ $product->sizes[0] }}</span>
                            </label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($product->sizes as $i => $size)
                                    <input type="radio" class="btn-check" name="size" id="size{{ $i }}"
                                        value="{{ $size }}" {{ $i == 0 ? 'checked' : '' }}>
                                    <label class="btn btn-outline-secondary size-option"
                                        for="size{{ $i }}">{{ $size }}</label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if (!empty($product->colors))
                        <div class="mb-4">
                            <label class="fw-semibold d-block mb-2">Color</label>
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                @foreach ($product->colors as $i => $color)
                                    <input type="radio" class="btn-check" name="color" id="color{{ $i }}"
                                        value="{{ $color }}" {{ $i == 0 ? 'checked' : '' }}>
                                    <label class="color-swatch" for="color{{ $i }}"
                                        style="background: {{ $color }}" title="{{ $color }}"></label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap gap-3 align-items-center mb-4">
                        <div class="input-group qty-box">
                            <button class="btn btn-outline-secondary" type="button" onclick="stepQty(-1)">-</button>
                            <input type="text" class="form-control" id="qtyInput" value="1" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="stepQty(1)">+</button>
                        </div>
                        <button class="btn btn-primary btn-lg flex-grow-1" onclick="addCurrentToCart()"
                            {{ $product->stock > 0 ? '' : 'disabled' }}>
                            <i class="bi bi-cart-plus me-1"></i> Add to Cart
                        </button>
                        @php $inWish = in_array($product->id, session('wishlist', [])); @endphp
                        <button class="btn btn-outline-danger btn-lg {{ $inWish ? 'is-active' : '' }}"
                            onclick="toggleWishlist({{ $product->id }}, this)">
                            <i class="bi bi-heart{{ $inWish ? '-fill' : '' }}"></i>
                        </button>
                    </div>

                    <a href="{{ url('/checkout') }}"
                        class="btn btn-dark btn-lg w-100 mb-4 {{ $product->stock > 0 ? '' : 'disabled' }}"
                        onclick="buyNow(event)">Buy It Now</a>

                    <ul class="list-unstyled small text-muted d-grid gap-2">
                        <li><i class="bi bi-truck me-2"></i>Cash on delivery available</li>
                        <li><i class="bi bi-arrow-counterclockwise me-2"></i>30 days easy return</li>
                        <li><i class="bi bi-shield-check me-2"></i>2 years warranty</li>
                    </ul>
                </div>
            </div>

            <!-- tabs -->
            <div class="mt-5">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab"
                            data-bs-target="#tabDesc">Description</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab"
                            data-bs-target="#tabInfo">Additional Info</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabRev">Reviews
                            ({{ $product->reviews_count }})</button></li>
                </ul>
                <div class="tab-content border border-top-0 rounded-bottom p-4">

                    <div class="tab-pane fade show active" id="tabDesc">
                        <p class="text-muted mb-0">{{ $product->description }}</p>
                    </div>

                    <div class="tab-pane fade" id="tabInfo">
                        <table class="table table-sm mb-0">
                            <tbody>
                                <tr>
                                    <th class="w-25">Brand</th>
                                    <td>{{ $product->brand->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Category</th>
                                    <td>{{ $product->category->name }}</td>
                                </tr>
                                <tr>
                                    <th>Available Sizes</th>
                                    <td>{{ implode(', ', $product->sizes ?? []) }}</td>
                                </tr>
                                <tr>
                                    <th>SKU</th>
                                    <td>{{ $product->sku }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="tab-pane fade" id="tabRev">
                        @include('partials.reviews')
                    </div>

                </div>
            </div>

            <!-- related -->
            <div class="mt-5 pt-4">
                <h2 class="h4 fw-bold mb-4">Related Products</h2>
                <div class="row g-4">
                    @foreach ($related as $item)
                        @include('partials.product-card', ['product' => $item])
                    @endforeach
                </div>
            </div>

        </div>
    </section>

@endsection

@push('scripts')
    <script>
        // যে সাইজ/রঙ টিক দেওয়া আছে সেটা বের করে
        function chosen(name) {
            var box = document.querySelector('input[name="' + name + '"]:checked');
            return box ? box.value : null;
        }

        // সাইজ বদলালে উপরের লেখা বদলে যাবে
        document.querySelectorAll('input[name="size"]').forEach(function(box) {
            box.addEventListener('change', function() {
                document.getElementById('sizeLabel').textContent = this.value;
            });
        });

        // ছোট ছবিতে ক্লিক করলে বড় ছবি বদলে যাবে
        function pickThumb(el) {
            document.querySelectorAll('.gallery-thumbs img').forEach(function(i) {
                i.classList.remove('active');
            });
            el.classList.add('active');
            document.getElementById('mainImage').src = el.src;
        }

          // রিভিউ জমা দেওয়ার পর বা ভুল হলে রিভিউয়ের ট্যাবটাই খোলা থাকবে
        @if (session('review_done') || $errors->has('rating') || $errors->has('comment'))
            new bootstrap.Tab(document.querySelector('[data-bs-target="#tabRev"]')).show();
        @endif

        function stepQty(delta) {
            var input = document.getElementById('qtyInput');
            input.value = Math.max(1, Number(input.value) + delta);
        }

        function addCurrentToCart() {
            var qty = Number(document.getElementById('qtyInput').value);
            return addToCart({{ $product->id }}, qty, chosen('size'), chosen('color'));
        }

        // কার্টে যোগ হলে তবেই চেকআউটে নিয়ে যাবে
        function buyNow(event) {
            event.preventDefault();
            addCurrentToCart().then(function(ok) {
                if (ok) {
                    window.location = '{{ url('/checkout') }}';
                }
            });
        }
    </script>
@endpush
