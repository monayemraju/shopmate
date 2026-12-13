@if (session('success'))
  <div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show mb-0">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  </div>
@endif

@if (session('error'))
  <div class="container mt-3">
    <div class="alert alert-danger alert-dismissible fade show mb-0">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  </div>
@endif
