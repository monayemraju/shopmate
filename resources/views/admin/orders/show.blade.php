@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number)

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h4 fw-bold mb-0">Order {{ $order->order_number }}</h1>
  <a href="{{ url('/admin/orders') }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Back to orders
  </a>
</div>

<div class="row g-4">

  <div class="col-lg-8">

    <div class="card border-0 shadow-sm mb-4">
      <div class="table-responsive">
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
                      <img src="{{ asset($item->image) }}" alt="" style="width:48px;height:48px;object-fit:cover" class="rounded">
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
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Customer & Delivery</h6>
        <p class="mb-1 fw-semibold">{{ $order->name }}</p>
        <p class="mb-1">{{ $order->address }}, {{ $order->city }}</p>
        <p class="mb-1 text-muted">{{ $order->phone }} &middot; {{ $order->email }}</p>
        <p class="mb-0 text-muted">{{ $order->shipping_zone == 'dhaka' ? 'Inside Dhaka' : 'Outside Dhaka' }}</p>
        @if ($order->note)
          <hr>
          <p class="mb-0"><span class="text-muted">Note:</span> {{ $order->note }}</p>
        @endif
      </div>
    </div>

  </div>

  <div class="col-lg-4">

    <div class="card border-0 shadow-sm mb-4">
      <div class="card-body">
        <h6 class="fw-bold mb-3">Update Order</h6>

        @if ($order->status == 'cancelled')
          <p class="text-muted small mb-0">This order is cancelled and cannot be changed.</p>
        @else
          <form action="{{ url('/admin/orders/' . $order->id) }}" method="POST">
            @csrf

            <div class="mb-3">
              <label class="form-label small">Order Status</label>
              <select name="status" class="form-select">
                @foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $s)
                  <option value="{{ $s }}" {{ $order->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label small">Payment Status</label>
              <select name="payment_status" class="form-select">
                @foreach (['pending' => 'Unpaid', 'paid' => 'Paid', 'failed' => 'Failed'] as $value => $label)
                  <option value="{{ $value }}" {{ $order->payment_status == $value ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
            </div>

            <button class="btn btn-primary w-100"
                    onclick="return document.querySelector('select[name=status]').value !== 'cancelled' || confirm('Cancel this order? Stock will be returned and this cannot be undone.')">
              Save
            </button>
          </form>
        @endif
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between small mb-2">
          <span class="text-muted">Date</span>
          <span>{{ $order->created_at->format('d M Y, h:i A') }}</span>
        </div>
        <div class="d-flex justify-content-between small mb-3">
          <span class="text-muted">Payment Method</span>
          <span>{{ $order->paymentLabel() }}</span>
        </div>

                @if ($order->transaction_id)
          <div class="d-flex justify-content-between small mb-3">
            <span class="text-muted">Transaction ID</span>
            <span class="text-break text-end">{{ $order->transaction_id }}</span>
          </div>
        @endif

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
            <span>৳{{ number_format($order->total) }}</span>
          </li>
        </ul>
      </div>
    </div>

  </div>

</div>

@endsection
