<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | {{ config('app.name') }} Admin</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
        }

        .admin-side {
            background: #0f172a;
        }

        .admin-side a,
        .admin-side button {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: .6rem 1rem;
            border-radius: .5rem;
        }

        .admin-side a:hover,
        .admin-side button:hover,
        .admin-side a.active {
            background: #1e293b;
            color: #fff;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <aside class="col-md-3 col-lg-2 admin-side p-3 min-vh-100">
                <a href="{{ url('/admin') }}" class="fs-5 fw-bold text-white mb-3">
                    <i class="bi bi-bag-check-fill me-1"></i>{{ config('app.name') }}
                </a>

                <nav class="d-grid gap-1">
                    <a href="{{ url('/admin') }}" class="{{ request()->is('admin') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a href="{{ url('/admin/orders') }}" class="{{ request()->is('admin/orders*') ? 'active' : '' }}">
                        <i class="bi bi-receipt me-2"></i>Orders
                    </a>

                    <a href="{{ url('/admin/products') }}"
                        class="{{ request()->is('admin/products*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam me-2"></i>Products
                    </a>
                    <a href="{{ url('/admin/categories') }}"
                        class="{{ request()->is('admin/categories*') ? 'active' : '' }}">
                        <i class="bi bi-tags me-2"></i>Categories
                    </a>
                    <a href="{{ url('/admin/brands') }}" class="{{ request()->is('admin/brands*') ? 'active' : '' }}">
                        <i class="bi bi-award me-2"></i>Brands
                    </a>

                    <a href="{{ url('/admin/banners') }}"
                        class="{{ request()->is('admin/banners*') ? 'active' : '' }}">
                        <i class="bi bi-images me-2"></i>Banners
                    </a>

                    <a href="{{ url('/admin/coupons') }}"
                        class="{{ request()->is('admin/coupons*') ? 'active' : '' }}">
                        <i class="bi bi-ticket-perforated me-2"></i>Coupons
                    </a>

                    <a href="{{ url('/admin/customers') }}"
                        class="{{ request()->is('admin/customers*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i>Customers
                    </a>

                    <a href="{{ url('/admin/reviews') }}"
                        class="{{ request()->is('admin/reviews*') ? 'active' : '' }}">
                        <i class="bi bi-star me-2"></i>Reviews
                    </a>

                    <a href="{{ url('/admin/messages') }}"
                        class="{{ request()->is('admin/messages*') ? 'active' : '' }}">
                        <i class="bi bi-envelope me-2"></i>Messages
                        @if ($unreadMessages > 0)
                            <span class="badge text-bg-danger ms-1">{{ $unreadMessages }}</span>
                        @endif
                    </a>
                    <a href="{{ url('/admin/settings') }}"
                        class="{{ request()->is('admin/settings*') ? 'active' : '' }}">
                        <i class="bi bi-gear me-2"></i>Settings
                    </a>

                    <hr class="border-secondary my-2">

                    <a href="{{ url('/') }}" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>View
                        Site</a>
                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-link w-100 text-start"><i
                                class="bi bi-box-arrow-right me-2"></i>Logout</button>
                    </form>
                </nav>
            </aside>

            <main class="col-md-9 col-lg-10 p-4">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')

            </main>

        </div>
    </div>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')

</body>

</html>
