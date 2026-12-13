<!-- ============ FOOTER ============ -->
<footer class="pt-5 pb-4">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <h5 class="text-white fw-bold mb-3"><i class="bi bi-bag-check-fill me-1"></i>{{ config('app.name') }}</h5>
        <p class="small">Quality products, simple shopping and fast delivery.</p>
        <div class="d-flex gap-2 mt-3">
          <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
          <a href="#" class="social-link"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="social-link"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="mb-3">Shop</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <li><a href="{{ url('/shop?cat=men') }}">Men</a></li>
          <li><a href="{{ url('/shop?cat=women') }}">Women</a></li>
          <li><a href="{{ url('/shop?cat=shoes') }}">Shoes</a></li>
          <li><a href="{{ url('/shop?cat=bags') }}">Bags</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="mb-3">Account</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <li><a href="{{ url('/login') }}">Login</a></li>
          <li><a href="{{ url('/register') }}">Register</a></li>
          <li><a href="{{ url('/cart') }}">My Cart</a></li>
          <li><a href="{{ url('/wishlist') }}">Wishlist</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="mb-3">Company</h6>
        <ul class="list-unstyled small d-grid gap-2">
          <li><a href="{{ url('/about') }}">About Us</a></li>
          <li><a href="{{ url('/contact') }}">Contact</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h6 class="mb-3">We Accept</h6>
        <div class="d-flex flex-wrap gap-2 fs-3">
          <i class="bi bi-wallet2"></i>
          <i class="bi bi-cash-coin"></i>
        </div>
      </div>
    </div>

    <hr class="border-secondary my-4">
    <div class="d-flex flex-column flex-md-row justify-content-between small">
      <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
    </div>
  </div>
</footer>
