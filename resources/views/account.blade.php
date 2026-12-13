@extends('layouts.app')

@section('title', 'My Account')

@section('content')

<section class="page-header py-4">
  <div class="container">
    <h1 class="h3 fw-bold mb-1">My Account</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active">Account</li>
      </ol>
    </nav>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4">

      <div class="col-lg-4">
        <div class="border rounded-3 p-4 text-center">
          <i class="bi bi-person-circle display-3 text-muted"></i>
          <h5 class="fw-bold mt-2 mb-0">{{ $user->name }}</h5>
          <p class="text-muted small">{{ $user->email }}</p>
          <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Logout</button>
          </form>
        </div>
      </div>

      <div class="col-lg-8">

        <div class="border rounded-3 p-4">
          <h5 class="fw-bold mb-3">My Profile</h5>

          <form action="{{ url('/account') }}" method="POST" class="row g-3">
            @csrf

            <div class="col-12">
              <label class="form-label">Full Name</label>
              <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                     value="{{ old('name', $user->name) }}" required>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" value="{{ $user->email }}" disabled>
            </div>

            <div class="col-md-6">
              <label class="form-label">Phone</label>
              <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                     value="{{ old('phone', $user->phone) }}" required>
              @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12">
              <button class="btn btn-primary">Save Changes</button>
            </div>
          </form>
        </div>

        <div class="border rounded-3 p-4 mt-4">
          <h5 class="fw-bold mb-3">My Orders</h5>

          @if ($orders->isEmpty())
            <p class="text-muted mb-0">You have not placed any order yet.</p>
          @else
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Order</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($orders as $order)
                    <tr>
                      <td class="fw-semibold">{{ $order->order_number }}</td>
                      <td>{{ $order->created_at->format('d M Y') }}</td>
                      <td>৳{{ number_format($order->total) }}</td>
                      <td><span class="badge text-bg-{{ $order->statusColor() }}">{{ ucfirst($order->status) }}</span></td>
                      <td class="text-end">
                        <a href="{{ url('/orders/' . $order->order_number) }}" class="btn btn-sm btn-outline-primary">View</a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>

      </div>

    </div>
  </div>
</section>

@endsection
