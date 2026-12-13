@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<h1 class="h4 fw-bold mb-4">Dashboard</h1>

<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Total Sales</div>
        <div class="h4 fw-bold mb-0">৳{{ number_format($sales) }}</div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Orders</div>
        <div class="h4 fw-bold mb-0">{{ $totalOrders }}</div>
        <div class="small text-muted">{{ $todayOrders }} today</div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Pending Orders</div>
        <div class="h4 fw-bold mb-0 text-warning">{{ $pendingOrders }}</div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Customers</div>
        <div class="h4 fw-bold mb-0">{{ $customerCount }}</div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">

  <div class="col-xl-8">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Recent Orders</strong>
        <a href="{{ url('/admin/orders') }}" class="small">View all</a>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Order</th>
              <th>Customer</th>
              <th>Total</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($recentOrders as $order)
              <tr>
                <td><a href="{{ url('/admin/orders/' . $order->id) }}">{{ $order->order_number }}</a></td>
                <td>{{ $order->name }}</td>
                <td>৳{{ number_format($order->total) }}</td>
                <td><span class="badge text-bg-{{ $order->statusColor() }}">{{ ucfirst($order->status) }}</span></td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-4">No orders yet</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-xl-4">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white"><strong>Low Stock</strong> <span class="text-muted small">(5 or less)</span></div>
      <ul class="list-group list-group-flush">
        @forelse ($lowStock as $product)
          <li class="list-group-item d-flex justify-content-between">
            <span>{{ $product->name }}</span>
            <span class="badge text-bg-{{ $product->stock == 0 ? 'danger' : 'warning' }}">{{ $product->stock }}</span>
          </li>
        @empty
          <li class="list-group-item text-muted">All products have enough stock</li>
        @endforelse
      </ul>
    </div>
  </div>

</div>

@endsection
