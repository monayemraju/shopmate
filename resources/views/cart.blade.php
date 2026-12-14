@extends('layouts.app')

@section('title', 'Cart')

@section('content')

    <section class="page-header py-4">
        <div class="container">
            <h1 class="h3 fw-bold mb-1">Shopping Cart</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">Cart</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">

            @if (count($lines) == 0)
                <div class="text-center py-5 empty-state">
                    <i class="bi bi-cart-x"></i>
                    <h3 class="h5 mt-3">Your cart is empty</h3>
                    <p class="text-muted">Looks like you have not added anything yet.</p>
                    <a href="{{ url('/shop') }}" class="btn btn-primary"><i class="bi bi-bag me-1"></i> Continue
                        Shopping</a>
                </div>
            @else
                <div class="row g-4">

                    <div class="col-lg-8">
                        <div class="table-responsive border rounded-3">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-center">Price</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($lines as $line)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="{{ asset($line['product']->image) }}" class="cart-thumb"
                                                        alt="{{ $line['product']->name }}">
                                                    <div>
                                                        <a href="{{ url('/product/' . $line['product']->slug) }}"
                                                            class="product-title d-block">{{ $line['product']->name }}</a>
                                                        <small class="text-muted">
                                                            @if ($line['size'])
                                                                Size: {{ $line['size'] }}
                                                            @endif
                                                            @if ($line['color'])
                                                                &nbsp;<span
                                                                    class="d-inline-block rounded-circle align-middle"
                                                                    style="width:12px;height:12px;background:{{ $line['color'] }};border:1px solid #cbd5e1"></span>
                                                            @endif
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">৳{{ number_format($line['product']->price) }}</td>
                                            <td class="text-center">
                                                <form action="{{ url('/cart/update') }}" method="POST"
                                                    class="btn-group btn-group-sm">
                                                    @csrf
                                                    <input type="hidden" name="key" value="{{ $line['key'] }}">
                                                    <button name="qty" value="{{ $line['qty'] - 1 }}"
                                                        class="btn btn-outline-secondary">-</button>
                                                    <span
                                                        class="btn btn-outline-secondary disabled">{{ $line['qty'] }}</span>
                                                    <button name="qty" value="{{ $line['qty'] + 1 }}"
                                                        class="btn btn-outline-secondary">+</button>
                                                </form>
                                            </td>
                                            <td class="text-center fw-semibold">৳{{ number_format($line['total']) }}</td>
                                            <td class="text-end">
                                                <form action="{{ url('/cart/remove') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="key" value="{{ $line['key'] }}">
                                                    <button class="btn btn-sm btn-outline-danger"><i
                                                            class="bi bi-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between gap-2 mt-3">
                            <a href="{{ url('/shop') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Continue Shopping
                            </a>
                            <form action="{{ url('/cart/clear') }}" method="POST">
                                @csrf
                                <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i> Clear Cart</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="summary-card p-4">
                            <h5 class="fw-bold mb-3">Order Summary</h5>
                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item d-flex justify-content-between px-0">
                                    <span class="text-muted">Subtotal</span>
                                    <span>৳{{ number_format($totals['subtotal']) }}</span>
                                </li>
                                @if ($totals['discount'] > 0)
                                    <li class="list-group-item d-flex justify-content-between px-0 text-success">
                                        <span>Discount ({{ $totals['coupon'] }})</span>
                                        <span>-৳{{ number_format($totals['discount']) }}</span>
                                    </li>
                                @endif
                                <li class="list-group-item d-flex justify-content-between px-0">
                                    <span class="text-muted">Shipping</span>
                                    <span class="small text-muted">Calculated at checkout</span>
                                </li>
                                @if ($totals['tax'] > 0)
                                    <li class="list-group-item d-flex justify-content-between px-0">
                                        <span class="text-muted">Tax ({{ config('shop.tax_rate') }}%)</span>
                                        <span>৳{{ number_format($totals['tax']) }}</span>
                                    </li>
                                @endif
                                <li class="list-group-item d-flex justify-content-between px-0 fw-bold fs-5">
                                    <span>Total</span>
                                    <span class="text-primary">৳{{ number_format($totals['total']) }}</span>
                                </li>
                            </ul>
                            @if ($totals['coupon'])
                                <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-3">
                                    <span>
                                        <i class="bi bi-tag me-1"></i><strong>{{ $totals['coupon'] }}</strong>
                                        @if ($totals['coupon_error'])
                                            <br><small class="text-danger">{{ $totals['coupon_error'] }}</small>
                                        @endif
                                    </span>
                                    <form action="{{ url('/cart/coupon/remove') }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
                                </div>
                            @else
                                <form action="{{ url('/cart/coupon') }}" method="POST" class="input-group mb-3">
                                    @csrf
                                    <input type="text" name="code" class="form-control" placeholder="Coupon code"
                                        required>
                                    <button class="btn btn-outline-primary">Apply</button>
                                </form>
                            @endif
                            <a href="{{ url('/checkout') }}" class="btn btn-primary btn-lg w-100">
                                Proceed to Checkout <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                </div>
            @endif

        </div>
    </section>

@endsection
