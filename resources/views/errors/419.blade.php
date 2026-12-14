@extends('layouts.app')

@section('title', 'Page expired')

@section('content')

<section class="py-5">
  <div class="container text-center py-5">
    <h1 class="fw-bold text-primary" style="font-size:6rem;line-height:1">419</h1>
    <h2 class="h4 fw-bold">Page expired</h2>
    <p class="text-muted">Your session has timed out. Please go back, refresh the page and try again.</p>
    <div class="d-flex gap-2 justify-content-center flex-wrap mt-4">
      <a href="{{ url('/') }}" class="btn btn-primary btn-lg">Back to Home</a>
      <a href="javascript:history.back()" class="btn btn-outline-secondary btn-lg">Go back</a>
    </div>
  </div>
</section>

@endsection
