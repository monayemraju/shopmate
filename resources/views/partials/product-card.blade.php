<div class="col-6 col-md-4 col-lg-3">
    <div class="product-card">
        <div class="product-thumb">
            @if ($product->badge)
                <span class="badge text-bg-danger product-badge">{{ $product->badge }}</span>
            @endif
            <a href="{{ url('/product/' . $product->slug) }}">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
            </a>
            <div class="product-actions">
                @php $inWish = in_array($product->id, $wishIds); @endphp
                <button class="btn wish-btn {{ $inWish ? 'is-active' : '' }}" title="Wishlist"
                    onclick="toggleWishlist({{ $product->id }}, this)">
                    <i class="bi bi-heart{{ $inWish ? '-fill' : '' }}"></i>
                </button>
                <a class="btn" href="{{ url('/product/' . $product->slug) }}" title="View details"><i
                        class="bi bi-eye"></i></a>
            </div>
        </div>
        <div class="p-3">
            <div class="rating mb-1" style="min-height:1.5rem">
                @if ($product->reviews_count > 0)
                    @include('partials.stars', ['rating' => $product->rating])
                    <small class="text-muted">({{ $product->reviews_count }})</small>
                @endif
            </div>
            <a href="{{ url('/product/' . $product->slug) }}"
                class="product-title d-block mb-2">{{ $product->name }}</a>
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="price">৳{{ number_format($product->price) }}</span>
                @if ($product->old_price)
                    <span class="price-old">৳{{ number_format($product->old_price) }}</span>
                @endif
            </div>
            <button class="btn btn-primary btn-sm w-100" onclick="addToCart({{ $product->id }})"
                {{ $product->stock > 0 ? '' : 'disabled' }}>
                <i class="bi bi-cart-plus me-1"></i> {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
            </button>
        </div>
    </div>
</div>
