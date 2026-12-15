@extends('layouts.app')

@section('title', 'Order ' . $order->order_number)

@section('content')

    @if (session('placed') || request('payment') == 'paid')
        <section class="pt-5">
            <div class="container">
                <div class="steps mb-4 justify-content-center">
                    <div class="step"><span class="num">1</span> Shopping Cart</div>
                    <span class="text-muted">&rsaquo;</span>
                    <div class="step"><span class="num">2</span> Checkout</div>
                    <span class="text-muted">&rsaquo;</span>
                    <div class="step active"><span class="num">3</span> Order Complete</div>
                </div>

                <div class="text-center py-3">
                    <i class="bi bi-check-circle-fill text-success" style="font-size:5rem"></i>
                    <h1 class="h3 fw-bold mt-3">Thank you for your order!</h1>
                    <p class="text-muted mb-0">Your order has been placed successfully.</p>
                </div>
            </div>
        </section>
    @else
        <section class="page-header py-4">
            <div class="container">
                <h1 class="h3 fw-bold mb-1">Order Details</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/account') }}">Account</a></li>
                        <li class="breadcrumb-item active">{{ $order->order_number }}</li>
                    </ol>
                </nav>
            </div>
        </section>
    @endif

    <section class="py-5">
        <div class="container">

            @if (request('payment') == 'failed')
                <div class="alert alert-danger">The payment was not successful. You can try again with the "Pay Now" button.
                </div>
            @elseif (request('payment') == 'cancelled')
                <div class="alert alert-warning">You cancelled the payment. You can pay any time with the "Pay Now" button.
                </div>
            @elseif (request('payment') == 'unconfirmed')
                <div class="alert alert-warning">We could not confirm your payment yet. If money was taken from you, please
                    contact us with your order number {{ $order->order_number }}.</div>
            @elseif (request('payment') == 'late')
                <div class="alert alert-warning">We received your payment, but this order was already cancelled. Please
                    contact us with your order number {{ $order->order_number }} for a refund.</div>
            @endif

            <div class="row g-4">

                <div class="col-lg-8">
                    <div class="table-responsive border rounded-3">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if ($item->image)
                                                    <img src="{{ asset($item->image) }}" class="cart-thumb"
                                                        alt="{{ $item->product_name }}">
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $item->product_name }}</div>
                                                    <small class="text-muted">
                                                        @if ($item->size)
                                                            Size: {{ $item->size }}
                                                        @endif
                                                        @if ($item->color)
                                                            &nbsp;<span class="d-inline-block rounded-circle align-middle"
                                                                style="width:12px;height:12px;background:{{ $item->color }};border:1px solid #cbd5e1"></span>
                                                        @endif
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">৳{{ number_format($item->price) }}</td>
                                        <td class="text-center">{{ $item->qty }}</td>
                                        <td class="text-end">৳{{ number_format($item->total) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="border rounded-3 p-4 mt-4">
                        <h6 class="fw-bold mb-3">Delivery Address</h6>
                        <p class="mb-1">{{ $order->name }}</p>
                        <p class="mb-1 text-muted">{{ $order->address }}, {{ $order->city }}</p>
                        <p class="mb-0 text-muted">{{ $order->phone }} &middot; {{ $order->email }}</p>
                        @if ($order->note)
                            <p class="mt-3 mb-0 small"><span class="text-muted">Note:</span> {{ $order->note }}</p>
                        @endif
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="border rounded-3 p-4">
                        <p class="mb-3">Order ID: <strong class="text-primary">{{ $order->order_number }}</strong></p>

                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Date</span>
                            <span>{{ $order->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Payment Method</span>
                            <span>{{ $order->paymentLabel() }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Payment Status</span>
                            <span>{{ $order->payment_status == 'paid' ? 'Paid' : 'Unpaid' }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Delivery Area</span>
                            <span>{{ $order->shipping_zone == 'dhaka' ? 'Inside Dhaka' : 'Outside Dhaka' }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-3">
                            <span class="text-muted">Status</span>
                            <span class="badge text-bg-{{ $order->statusColor() }}">{{ ucfirst($order->status) }}</span>
                        </div>

                        <ul class="list-group list-group-flush border-top pt-2">
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Subtotal</span>
                                <span>৳{{ number_format($order->subtotal) }}</span>
                            </li>
                            @if ($order->discount > 0)
                                <li class="list-group-item d-flex justify-content-between px-0 text-success">
                                    <span>Discount ({{ $order->coupon_code }})</span>
                                    <span>-৳{{ number_format($order->discount) }}</span>
                                </li>
                            @endif
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Shipping</span>
                                <span>{{ $order->shipping == 0 ? 'Free' : '৳' . number_format($order->shipping) }}</span>
                            </li>
                            @if ($order->tax > 0)
                                <li class="list-group-item d-flex justify-content-between px-0">
                                    <span class="text-muted">Tax</span>
                                    <span>৳{{ number_format($order->tax) }}</span>
                                </li>
                            @endif
                            <li class="list-group-item d-flex justify-content-between px-0 fw-bold fs-5">
                                <span>Total</span>
                                <span class="text-primary">৳{{ number_format($order->total) }}</span>
                            </li>
                        </ul>
                    </div>

                    @if ($order->payment_method == 'online' && $order->payment_status != 'paid' && $order->status != 'cancelled')
                        <div class="alert alert-warning mt-3 mb-0">
                            <p class="small mb-2">This order is not paid yet.</p>
                            <form action="{{ url('/orders/' . $order->order_number . '/pay') }}" method="POST">
                                @csrf
                                <button class="btn btn-warning w-100"><i class="bi bi-credit-card me-1"></i> Pay
                                    Now</button>
                            </form>
                        </div>
                    @endif

                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ url('/shop') }}" class="btn btn-primary">Continue Shopping</a>
                        <a href="{{ url('/account') }}" class="btn btn-outline-secondary">My Orders</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
