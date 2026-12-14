@extends('layouts.app')

@section('title', 'Home')

@section('content')

    <!-- ============ HERO SLIDER ============ -->
    @if ($banners->count() > 0)
        <section class="hero">
            <div id="heroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">

                @if ($banners->count() > 1)
                    <div class="carousel-indicators">
                        @foreach ($banners as $i => $banner)
                            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="{{ $i }}"
                                class="{{ $i == 0 ? 'active' : '' }}"></button>
                        @endforeach
                    </div>
                @endif

                <div class="carousel-inner">
                    @foreach ($banners as $i => $banner)
                        <div class="carousel-item {{ $i == 0 ? 'active' : '' }}">
                            <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}">
                            <div class="carousel-caption">
                                @if ($banner->badge)
                                    <span class="badge text-bg-warning mb-2">{{ $banner->badge }}</span>
                                @endif
                                <h2 class="display-5 fw-bold">{{ $banner->title }}</h2>
                                @if ($banner->subtitle)
                                    <p class="d-none d-md-block">{{ $banner->subtitle }}</p>
                                @endif
                                <a href="{{ url($banner->link) }}" class="btn btn-light btn-lg">
                                    {{ $banner->button_text }} <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($banners->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                @endif
            </div>
        </section>
    @endif

    <!-- ============ FEATURE STRIP ============ -->
    <section class="py-4 border-bottom">
        <div class="container">
            <div class="row g-4 text-center text-md-start">
                <div class="col-6 col-lg-3">
                    <div
                        class="feature-box d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
                        <i class="bi bi-truck"></i>
                        <div>
                            <h6 class="mb-0 fw-bold">Free Shipping</h6><small class="text-muted">On orders over
                                ৳{{ number_format(config('shop.free_shipping_over')) }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div
                        class="feature-box d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <div>
                            <h6 class="mb-0 fw-bold">Easy Returns</h6><small class="text-muted">30 days return
                                policy</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div
                        class="feature-box d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
                        <i class="bi bi-shield-check"></i>
                        <div>
                            <h6 class="mb-0 fw-bold">Secure Payment</h6><small class="text-muted">100% protected</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div
                        class="feature-box d-flex align-items-center gap-3 justify-content-center justify-content-md-start">
                        <i class="bi bi-headset"></i>
                        <div>
                            <h6 class="mb-0 fw-bold">24/7 Support</h6><small class="text-muted">Always here to help</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ CATEGORY PROMO ============ -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <a href="{{ url('/shop?cat=men') }}" class="promo-card">
                        <img src="{{ asset('assets/img/promo1.svg') }}" alt="Men's fashion">
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ url('/shop?cat=women') }}" class="promo-card">
                        <img src="{{ asset('assets/img/promo2.svg') }}" alt="Women's picks">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FEATURED PRODUCTS ============ -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="h3 fw-bold mb-1">Featured Products</h2>
                    <p class="text-muted mb-0">Hand-picked items our customers love</p>
                </div>
                <a href="{{ url('/shop') }}" class="btn btn-outline-primary btn-sm">View All <i
                        class="bi bi-arrow-right"></i></a>
            </div>

            <!-- products are injected by JS -->
            <div class="row g-4">
                @foreach ($featured as $product)
                    @include('partials.product-card')
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============ MID BANNER ============ -->
    <section class="py-5">
        <div class="container">
            <div class="p-5 rounded-4 text-white" style="background:linear-gradient(135deg,#4f46e5,#7c3aed)">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8">
                        <h3 class="fw-bold mb-2">Get 20% off your first order</h3>
                        <p class="mb-0 opacity-75">Use coupon code <strong>WELCOME20</strong> at checkout.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ url('/shop') }}" class="btn btn-light btn-lg">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ LATEST PRODUCTS ============ -->
    <section class="pb-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="h3 fw-bold mb-1">Latest Arrivals</h2>
                    <p class="text-muted mb-0">Just landed in the store</p>
                </div>
                <a href="{{ url('/shop') }}" class="btn btn-outline-primary btn-sm">View All <i
                        class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-4">
                @foreach ($latest as $product)
                    @include('partials.product-card')
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============ NEWSLETTER ============ -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-lg-6">
                    <h3 class="fw-bold mb-1">Subscribe to our newsletter</h3>
                    <p class="mb-0 opacity-75">Get the latest offers and new arrivals in your inbox.</p>
                </div>
                <div class="col-lg-6">
                    <form class="d-flex gap-2"
                        onsubmit="event.preventDefault(); showToast('Thanks for subscribing!'); this.reset();">
                        <input type="email" class="form-control form-control-lg" placeholder="Your email address"
                            required>
                        <button class="btn btn-dark btn-lg px-4">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection
