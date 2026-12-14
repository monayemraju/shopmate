@extends('layouts.admin')

@section('title', 'Reviews')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
  <h1 class="h4 fw-bold mb-0">Reviews</h1>

  <div class="d-flex gap-2">
    <a href="{{ url('/admin/reviews') }}"
       class="btn btn-sm {{ request('status') == 'hidden' ? 'btn-outline-secondary' : 'btn-dark' }}">All</a>
    <a href="{{ url('/admin/reviews?status=hidden') }}"
       class="btn btn-sm {{ request('status') == 'hidden' ? 'btn-dark' : 'btn-outline-secondary' }}">Hidden</a>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Product</th>
          <th>Customer</th>
          <th>Rating</th>
          <th>Review</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse ($reviews as $review)
          <tr>
            <td>
              <a href="{{ url('/product/' . $review->product->slug) }}" target="_blank">{{ $review->product->name }}</a>
            </td>
            <td>
              {{ $review->user->name }}<br>
              <small class="text-muted">{{ $review->created_at->format('d M Y') }}</small>
            </td>
            <td class="text-nowrap">
              <span class="rating">@include('partials.stars', ['rating' => $review->rating])</span>
            </td>
            <td style="max-width:320px">{{ $review->comment ?: '-' }}</td>
            <td>
              @if ($review->is_visible)
                <span class="badge text-bg-success">Visible</span>
              @else
                <span class="badge text-bg-secondary">Hidden</span>
              @endif
            </td>
            <td>
              <div class="d-flex gap-1 justify-content-end">
                <form action="{{ url('/admin/reviews/' . $review->id . '/toggle') }}" method="POST">
                  @csrf
                  <button class="btn btn-sm btn-outline-secondary">
                    {{ $review->is_visible ? 'Hide' : 'Show' }}
                  </button>
                </form>
                <form action="{{ url('/admin/reviews/' . $review->id . '/delete') }}" method="POST"
                      onsubmit="return confirm('Delete this review?')">
                  @csrf
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-5">No reviews found</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-4 d-flex justify-content-center">
  {{ $reviews->links() }}
</div>

@endsection
