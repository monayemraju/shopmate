@extends('layouts.admin')

@section('title', $message->subject)

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h4 fw-bold mb-0">Message</h1>
  <a href="{{ url('/admin/messages') }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Back
  </a>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <h5 class="fw-bold">{{ $message->subject }}</h5>
    <p class="text-muted small mb-3">
      From <strong>{{ $message->name }}</strong> &lt;{{ $message->email }}&gt;
      &middot; {{ $message->created_at->format('d M Y, h:i A') }}
    </p>

    <p class="mb-4">{!! nl2br(e($message->message)) !!}</p>

    <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}"
       class="btn btn-primary">
      <i class="bi bi-reply me-1"></i> Reply by email
    </a>
  </div>
</div>

@endsection
