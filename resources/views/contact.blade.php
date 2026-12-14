@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

    <section class="page-header py-4">
        <div class="container">
            <h1 class="h3 fw-bold mb-1">Contact Us</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">Contact</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">

            <div class="row g-4 mb-5">
                @if (config('shop.address'))
                    <div class="col-md-4">
                        <div class="border rounded-3 p-4 text-center h-100">
                            <i class="bi bi-geo-alt fs-1 text-primary"></i>
                            <h6 class="fw-bold mt-3">Our Address</h6>
                            <p class="text-muted small mb-0">{{ config('shop.address') }}</p>
                        </div>
                    </div>
                @endif

                @if (config('shop.phone'))
                    <div class="col-md-4">
                        <div class="border rounded-3 p-4 text-center h-100">
                            <i class="bi bi-telephone fs-1 text-primary"></i>
                            <h6 class="fw-bold mt-3">Call Us</h6>
                            <p class="text-muted small mb-0">
                                {{ config('shop.phone') }}
                                @if (config('shop.hours'))
                                    <br>{{ config('shop.hours') }}
                                @endif
                            </p>
                        </div>
                    </div>
                @endif

                @if (config('shop.email'))
                    <div class="col-md-4">
                        <div class="border rounded-3 p-4 text-center h-100">
                            <i class="bi bi-envelope fs-1 text-primary"></i>
                            <h6 class="fw-bold mt-3">Email Us</h6>
                            <p class="text-muted small mb-0">{{ config('shop.email') }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="row g-5">

                <div class="col-lg-7">
                    <h3 class="fw-bold mb-3">Send us a message</h3>

                    <form action="{{ url('/contact') }}" method="POST" class="row g-3">
                        @csrf

                        {{-- বট ধরার ফাঁদ, মানুষ এটা দেখতে পায় না --}}
                        <div style="position:absolute;left:-9999px" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', auth()->user()->name ?? '') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Your Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', auth()->user()->email ?? '') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                                value="{{ old('subject') }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea name="message" rows="5" class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary btn-lg">
                                <i class="bi bi-send me-1"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>

                <div class="col-lg-5">
                    <h3 class="fw-bold mb-3">Frequently asked</h3>
                    <div class="accordion" id="faq">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#q1">
                                    How much is the delivery charge?
                                </button>
                            </h2>
                            <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faq">
                                <div class="accordion-body small text-muted">
                                    It is ৳{{ number_format(config('shop.shipping_dhaka')) }} inside Dhaka and
                                    ৳{{ number_format(config('shop.shipping_outside')) }} outside Dhaka.
                                    Orders over ৳{{ number_format(config('shop.free_shipping_over')) }} get free delivery.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#q2">
                                    Which payment methods do you accept?
                                </button>
                            </h2>
                            <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faq">
                                <div class="accordion-body small text-muted">
                                    You can pay with cash on delivery.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#q3">
                                    How can I check my order status?
                                </button>
                            </h2>
                            <div id="q3" class="accordion-collapse collapse" data-bs-parent="#faq">
                                <div class="accordion-body small text-muted">
                                    Login to your account and open "My Orders". You can see the status of every order there.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
