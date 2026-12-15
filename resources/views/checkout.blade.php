@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

    <section class="page-header py-4">
        <div class="container">
            <h1 class="h3 fw-bold mb-1">Checkout</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/cart') }}">Cart</a></li>
                    <li class="breadcrumb-item active">Checkout</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">

            <div class="steps mb-4">
                <div class="step"><span class="num">1</span> Shopping Cart</div>
                <span class="text-muted">&rsaquo;</span>
                <div class="step active"><span class="num">2</span> Checkout</div>
                <span class="text-muted">&rsaquo;</span>
                <div class="step"><span class="num">3</span> Order Complete</div>
            </div>

            <form action="{{ url('/checkout') }}" method="POST" class="row g-4">
                @csrf

                <!-- left side -->
                <div class="col-lg-8">

                    <div class="border rounded-3 p-4 mb-4">
                        <h5 class="fw-bold mb-3">Delivery Details</h5>
                        <div class="row g-3">

                            <div class="col-12">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="tel" name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone', $user->phone) }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Address <span class="text-danger">*</span></label>
                                <input type="text" name="address"
                                    class="form-control @error('address') is-invalid @enderror"
                                    placeholder="House, road, area" value="{{ old('address') }}" required>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">City / District <span class="text-danger">*</span></label>
                                <input type="text" name="city"
                                    class="form-control @error('city') is-invalid @enderror" value="{{ old('city') }}"
                                    required>
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Order Notes (optional)</label>
                                <textarea name="note" class="form-control" rows="3" placeholder="Any special instruction for delivery">{{ old('note') }}</textarea>
                            </div>

                        </div>
                    </div>

                    <div class="border rounded-3 p-4 mb-4">
                        <h5 class="fw-bold mb-3">Delivery Area</h5>

                        <div class="form-check border rounded p-3 ps-5 mb-2">
                            <input class="form-check-input" type="radio" name="zone" id="zoneDhaka" value="dhaka"
                                {{ old('zone', 'dhaka') == 'dhaka' ? 'checked' : '' }}>
                            <label class="form-check-label d-flex justify-content-between w-100" for="zoneDhaka">
                                <strong>Inside Dhaka</strong>
                                <span class="fw-semibold">৳{{ number_format(config('shop.shipping_dhaka')) }}</span>
                            </label>
                        </div>

                        <div class="form-check border rounded p-3 ps-5">
                            <input class="form-check-input" type="radio" name="zone" id="zoneOutside" value="outside"
                                {{ old('zone') == 'outside' ? 'checked' : '' }}>
                            <label class="form-check-label d-flex justify-content-between w-100" for="zoneOutside">
                                <strong>Outside Dhaka</strong>
                                <span class="fw-semibold">৳{{ number_format(config('shop.shipping_outside')) }}</span>
                            </label>
                        </div>

                        @error('zone')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="border rounded-3 p-4">
                        <h5 class="fw-bold mb-3">Payment Method</h5>

                        <div class="form-check border rounded p-3 ps-5 mb-2">
                            <input class="form-check-input" type="radio" name="payment_method" id="payCod"
                                value="cod" {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="payCod">
                                <i class="bi bi-cash-coin me-1"></i> Cash on Delivery
                            </label>
                        </div>

                        @if ($onlineEnabled)
                            <div class="form-check border rounded p-3 ps-5">
                                <input class="form-check-input" type="radio" name="payment_method" id="payOnline"
                                    value="online" {{ old('payment_method') == 'online' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="payOnline">
                                    <i class="bi bi-phone me-1"></i> Online Payment (bKash / Nagad / Card)
                                </label>
                            </div>
                        @endif
                    </div>

                </div>

                <!-- right side -->
                <div class="col-lg-4">
                    <div class="summary-card p-4">
                        <h5 class="fw-bold mb-3">Your Order</h5>

                        <ul class="list-group list-group-flush mb-3">
                            @foreach ($lines as $line)
                                <li class="list-group-item d-flex justify-content-between px-0 small">
                                    <span>{{ $line['product']->name }} &times; {{ $line['qty'] }}</span>
                                    <span>৳{{ number_format($line['total']) }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <ul class="list-group list-group-flush mb-3 border-top pt-2">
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
                                <span id="sumShipping">-</span>
                            </li>
                            @if ($totals['tax'] > 0)
                                <li class="list-group-item d-flex justify-content-between px-0">
                                    <span class="text-muted">Tax ({{ config('shop.tax_rate') }}%)</span>
                                    <span>৳{{ number_format($totals['tax']) }}</span>
                                </li>
                            @endif
                            <li class="list-group-item d-flex justify-content-between px-0 fw-bold fs-5">
                                <span>Total</span>
                                <span class="text-primary" id="sumTotal">-</span>
                            </li>
                        </ul>

                        <div class="form-check mb-3">
                            <input class="form-check-input @error('agree') is-invalid @enderror" type="checkbox"
                                name="agree" id="agree" required>
                            <label class="form-check-label small" for="agree">
                                I agree to the <a href="#">terms and conditions</a>
                            </label>
                            @error('agree')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-lock-fill me-1"></i> Place Order
                        </button>
                        <a href="{{ url('/cart') }}" class="btn btn-link w-100 mt-2">Back to cart</a>
                    </div>
                </div>

            </form>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        var subtotal = {{ $totals['subtotal'] - $totals['discount'] }};
        var tax = {{ $totals['tax'] }};
        var freeOver = {{ config('shop.free_shipping_over') }};
        var charges = {
            dhaka: {{ config('shop.shipping_dhaka') }},
            outside: {{ config('shop.shipping_outside') }}
        };

        function money(n) {
            return '৳' + Math.round(n).toLocaleString('en-US');
        }

        // এলাকা বদলালে ডেলিভারি চার্জ আর মোট দাম বদলাবে (সার্ভার আবার নিজে হিসাব করে নেবে)
        function updateTotal() {
            var zone = document.querySelector('input[name="zone"]:checked').value;
            var shipping = subtotal >= freeOver ? 0 : charges[zone];

            document.getElementById('sumShipping').textContent = shipping === 0 ? 'Free' : money(shipping);
            document.getElementById('sumTotal').textContent = money(subtotal + shipping + tax);
        }

        document.querySelectorAll('input[name="zone"]').forEach(function(radio) {
            radio.addEventListener('change', updateTotal);
        });

        updateTotal();
    </script>
@endpush
