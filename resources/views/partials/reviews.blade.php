<div class="row g-5">

  <div class="col-lg-7">
    @if ($reviews->isEmpty())
      <p class="text-muted mb-0">No reviews yet. Be the first to review this product.</p>
    @else
      @foreach ($reviews as $review)
        <div class="border-bottom pb-3 mb-3">
          <div class="d-flex justify-content-between align-items-center">
            <strong>{{ strtok($review->user->name, ' ') }}</strong>
            <small class="text-muted">{{ $review->created_at->format('d M Y') }}</small>
          </div>

          <div class="rating my-1">
            @include('partials.stars', ['rating' => $review->rating])
          </div>

          @if ($review->comment)
            <p class="mb-1 text-muted">{!! nl2br(e($review->comment)) !!}</p>
          @endif

          <span class="badge text-bg-light text-success">
            <i class="bi bi-patch-check me-1"></i>Verified buyer
          </span>
        </div>
      @endforeach
    @endif
  </div>

  <div class="col-lg-5">
    <h6 class="fw-bold mb-3">{{ $myReview ? 'Update your review' : 'Write a review' }}</h6>

    @auth
      @if ($canReview)
        <form action="{{ url('/product/' . $product->slug . '/review') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label class="form-label d-block">Your rating</label>
            <div class="d-flex flex-wrap gap-2">
              @for ($i = 1; $i <= 5; $i++)
                <input type="radio" class="btn-check" name="rating" id="rate{{ $i }}" value="{{ $i }}"
                       {{ old('rating', $myReview->rating ?? 0) == $i ? 'checked' : '' }} required>
                <label class="btn btn-outline-warning" for="rate{{ $i }}">
                  {{ $i }} <i class="bi bi-star-fill"></i>
                </label>
              @endfor
            </div>
            @error('rating')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Your review (optional)</label>
            <textarea name="comment" rows="4"
                      class="form-control @error('comment') is-invalid @enderror">{{ old('comment', $myReview->comment ?? '') }}</textarea>
            @error('comment')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <button class="btn btn-primary">Submit Review</button>
        </form>
      @else
        <p class="text-muted small mb-0">
          Only customers who have received this product can write a review.
        </p>
      @endif
    @else
      <p class="text-muted small mb-0">
        <a href="{{ url('/login') }}">Login</a> to write a review.
      </p>
    @endauth
  </div>

</div>
