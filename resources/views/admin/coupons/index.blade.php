@extends('layouts.admin')

@section('title', 'Coupons')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h4 fw-bold mb-0">Coupons</h1>
  <a href="{{ url('/admin/coupons/create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg me-1"></i> Add Coupon
  </a>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Code</th>
          <th>Discount</th>
          <th>Min Order</th>
          <th class="text-center">Used</th>
          <th>Valid</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($coupons as $coupon)
          <tr>
            <td class="fw-semibold">{{ $coupon->code }}</td>
            <td>
              @if ($coupon->type == 'percent')
                {{ rtrim(rtrim(number_format($coupon->value, 2), '0'), '.') }}%
                @if ($coupon->max_discount)
                  <small class="text-muted">(max ৳{{ number_format($coupon->max_discount) }})</small>
                @endif
              @else
                ৳{{ number_format($coupon->value) }}
              @endif
            </td>
            <td>{{ $coupon->min_order > 0 ? '৳' . number_format($coupon->min_order) : '-' }}</td>
            <td class="text-center">
              {{ $coupon->used_count }}{{ $coupon->max_uses ? ' / ' . $coupon->max_uses : '' }}
            </td>
            <td class="small">
              @if ($coupon->starts_at || $coupon->expires_at)
                {{ $coupon->starts_at ? $coupon->starts_at->format('d M Y') : 'Any time' }}
                &rarr;
                {{ $coupon->expires_at ? $coupon->expires_at->format('d M Y') : 'No end' }}
              @else
                Always
              @endif
            </td>
            <td>
              @if ($coupon->is_active)
                <span class="badge text-bg-success">Active</span>
              @else
                <span class="badge text-bg-secondary">Off</span>
              @endif
            </td>
            <td>
              <div class="d-flex gap-1 justify-content-end">
                <a href="{{ url('/admin/coupons/' . $coupon->id . '/edit') }}" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ url('/admin/coupons/' . $coupon->id . '/delete') }}" method="POST"
                      onsubmit="return confirm('Delete this coupon?')">
                  @csrf
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-5">No coupons yet</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
