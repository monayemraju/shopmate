@extends('layouts.admin')

@section('title', 'Customers')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
  <h1 class="h4 fw-bold mb-0">Customers</h1>

  <form action="{{ url('/admin/customers') }}" method="GET" class="d-flex gap-2">
    <input type="text" name="q" class="form-control form-control-sm"
           placeholder="Name, email or phone" value="{{ request('q') }}">
    <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
  </form>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Name</th>
          <th>Contact</th>
          <th class="text-center">Orders</th>
          <th>Total Spent</th>
          <th>Joined</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($customers as $customer)
          <tr>
            <td class="fw-semibold">{{ $customer->name }}</td>
            <td>
              {{ $customer->email }}<br>
              <small class="text-muted">{{ $customer->phone }}</small>
            </td>
            <td class="text-center">{{ $customer->orders_count }}</td>
            <td>৳{{ number_format($customer->spent ?? 0) }}</td>
            <td>{{ $customer->created_at->format('d M Y') }}</td>
            <td class="text-end">
              @if ($customer->orders_count > 0)
                <a href="{{ url('/admin/orders?q=' . urlencode($customer->email)) }}"
                   class="btn btn-sm btn-outline-primary">Orders</a>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-5">No customers found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-4 d-flex justify-content-center">
  {{ $customers->links() }}
</div>

@endsection
