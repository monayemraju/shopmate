<!-- ============ TOP BAR ============ -->
<div class="topbar d-none d-md-block">
    <div class="container d-flex justify-content-between">
        <span>
            @if (config('shop.phone'))
                <i class="bi bi-telephone me-1"></i> {{ config('shop.phone') }}
            @endif
            @if (config('shop.phone') && config('shop.email'))
                &nbsp;|&nbsp;
            @endif
            @if (config('shop.email'))
                <i class="bi bi-envelope me-1"></i> {{ config('shop.email') }}
            @endif
        </span>
        <span>
            @auth
                @if (auth()->user()->role == 'admin')
                    <a href="{{ url('/admin') }}" class="me-3"><i class="bi bi-gear me-1"></i>Admin Panel</a>
                @endif
                <a href="{{ url('/account') }}" class="me-3"><i class="bi bi-person me-1"></i>{{ auth()->user()->name }}</a>
                <form action="{{ url('/logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-link p-0 text-reset text-decoration-none align-baseline">Logout</button>
                </form>
            @else
                <a href="{{ url('/login') }}" class="me-3"><i class="bi bi-person me-1"></i>Login</a>
                <a href="{{ url('/register') }}">Register</a>
            @endauth
        </span>
    </div>
</div>

<!-- ============ NAVBAR ============ -->
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand text-primary" href="{{ url('/') }}">
            <i class="bi bi-bag-check-fill me-1"></i>{{ config('app.name') }}
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                        href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('shop*') ? 'active' : '' }}"
                        href="{{ url('/shop') }}">Shop</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Categories</a>
                    <ul class="dropdown-menu">
                        @foreach ($menuCategories as $menuCategory)
                            <li><a class="dropdown-item"
                                    href="{{ url('/shop?cat=' . $menuCategory->slug) }}">{{ $menuCategory->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link {{ request()->is('about') ? 'active' : '' }}"
                        href="{{ url('/about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('contact') ? 'active' : '' }}"
                        href="{{ url('/contact') }}">Contact</a></li>
            </ul>

            <!-- search -->
            <form class="d-flex me-lg-3 my-2 my-lg-0" action="{{ url('/shop') }}" method="GET">
                <div class="input-group input-group-sm">
                    <input class="form-control" type="search" name="q" placeholder="Search products..."
                        value="{{ request('q') }}">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>

            <!-- icons -->
            <div class="d-flex align-items-center">
                <a href="{{ url('/wishlist') }}" class="icon-btn">
                    <i class="bi bi-heart fs-5"></i>
                    <span
                        class="badge rounded-pill text-bg-danger wish-count {{ $wishCount > 0 ? '' : 'd-none' }}">{{ $wishCount }}</span>
                </a>
                <a href="{{ url('/cart') }}" class="icon-btn">
                    <i class="bi bi-cart3 fs-5"></i>
                    <span
                        class="badge rounded-pill text-bg-primary cart-count {{ $cartCount > 0 ? '' : 'd-none' }}">{{ $cartCount }}</span>
                </a>
                <a href="{{ url(auth()->check() ? '/account' : '/login') }}" class="icon-btn d-lg-none"><i
                        class="bi bi-person fs-5"></i></a>
            </div>
        </div>
    </div>
</nav>
