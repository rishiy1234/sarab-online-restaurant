@extends('layouts.master')

@section('content')
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 250px; display: flex; align-items: center;">
    <div class="container text-white">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="mb-3" style="font-family: 'Playfair Display', serif; font-size: 3.5rem; font-weight: 700;">Checkout Options</h1>
                <p class="fs-5">Choose how you'd like to receive your order.</p>
            </div>
        </div>
    </div>
</section>

<div class="py-5" style="background: #f8f9fa; min-height: 500px;">
    <div class="container">
        <div class="row mb-4 justify-content-center">
            <div class="col-lg-10">
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <h4 class="mb-3">Order Summary</h4>
                    @if($isEmpty)
                        <div class="alert alert-warning mb-0">
                            Your cart is empty. Add items first, then choose a checkout option.
                        </div>
                    @else
                        <div class="list-group">
                            @foreach($cartItems as $item)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $item->name }}</strong>
                                        <div class="text-muted">Qty: {{ $item->quantity }}</div>
                                    </div>
                                    <span>${{ number_format($item->total, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-5">
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <div class="card-body text-center">
                        <h3 class="mb-3">Home Delivery</h3>
                        <p class="text-muted">Get your order delivered to your address. We'll bring it to you soon.</p>
                        <a href="{{ $isEmpty ? '#' : route('checkout.delivery') }}" class="btn btn-lg w-100 btn-primary{{ $isEmpty ? ' disabled' : '' }}" style="border-radius: 8px;" {{ $isEmpty ? 'aria-disabled="true" tabindex="-1"' : '' }}>Continue to Delivery Details</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <div class="card-body text-center">
                        <h3 class="mb-3">Take Away</h3>
                        <p class="text-muted">Pick up your order from the counter. We'll have it ready for you.</p>
                        <a href="{{ $isEmpty ? '#' : route('checkout.takeaway') }}" class="btn btn-lg w-100 btn-light text-primary{{ $isEmpty ? ' disabled' : '' }}" style="border-radius: 8px;" {{ $isEmpty ? 'aria-disabled="true" tabindex="-1"' : '' }}>Pick Up at Counter</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-lg" style="border-radius: 8px;">Back to Cart</a>
            <a href="/" class="btn btn-outline-primary btn-lg" style="border-radius: 8px;">Back to Menu</a>
        </div>
    </div>
</div>
@endsection
