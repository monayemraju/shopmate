@extends('layouts.admin')

@section('title', 'Orders')

@section('content')

<h1 class="h4 fw-bold mb-4">Orders</h1>

@php
  $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
@endphp

<div class="d-flex flex-wrap justify-content-between gap-3 mb-3">

  <div class="d-flex flex-wrap gap-2">
    <a href="{{ url('/admin/orders') }}"
       class="btn btn-sm {{ request('status') ? 'btn-outline-secondary' : 'btn-dark' }}">
      All ({{ $counts->sum() }})
    </a>
    @foreach ($statuses as $s)
      <a href="{{ url('/admin/orders?status=' . $s) }}"
         class="btn btn-sm {{ request('status') == $s ? 'btn-dark' : 'btn-outline-secondary' }}">
        {{ ucfirst($s) }} ({{ $counts[$s] ?? 0 }})
      </a>
    @endforeach
  </div>

  <form action="{{ url('/admin/orders') }}" method="GET" class="d-flex gap-2">
    @if (request('status'))
      <input type="hidden" name="status" value="{{ request('status') }}">
    @endif
    <input type="text" name="q" class="form-control form-control-sm"
           placeholder="Order no, name or phone" value="{{ request('q') }}">
    <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
  </form>

</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Order</th>
          <th>Date</th>
          <th>Customer</th>
          <th>Total</th>
          <th>Payment</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($orders as $order)
          <tr>
            <td class="fw-semibold">{{ $order->order_number }}</td>
            <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
            <td>
              {{ $order->name }}<br>
              <small class="text-muted">{{ $order->phone }}</small>
            </td>
            <td>৳{{ number_format($order->total) }}</td>
            <td>
              <small>{{ $order->paymentLabel() }}</small><br>
              <span class="badge text-bg-{{ $order->payment_status == 'paid' ? 'success' : ($order->payment_status == 'failed' ? 'danger' : 'warning') }}">
                {{ $order->payment_status == 'paid' ? 'Paid' : ucfirst($order->payment_status) }}
              </span>
            </td>
            <td><span class="badge text-bg-{{ $order->statusColor() }}">{{ ucfirst($order->status) }}</span></td>
            <td class="text-end">
              <a href="{{ url('/admin/orders/' . $order->id) }}" class="btn btn-sm btn-outline-primary">Open</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-5">No orders found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-4 d-flex justify-content-center">
  {{ $orders->links() }}
</div>

@endsection
