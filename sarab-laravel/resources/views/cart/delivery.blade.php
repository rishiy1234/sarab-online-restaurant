@extends('layouts.master')

@section('content')
<section class="py-5" style="background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%); min-height: 220px; display: flex; align-items: center;">
    <div class="container text-white">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="mb-3" style="font-family: 'Playfair Display', serif; font-size: 3rem; font-weight: 700;">Delivery Details</h1>
                <p class="fs-5">Tell us where to bring it, then pay securely by card.</p>
            </div>
        </div>
    </div>
</section>

<div class="py-5" style="background: #f8f9fa; min-height: 500px;">
    <div class="container">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <h4 class="mb-4">Your Details</h4>
                    <form method="POST" action="{{ route('checkout.pay') }}">
                        @csrf
                        <input type="hidden" name="fulfillment_type" value="delivery">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name</label>
                            <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required style="border-radius: 8px;">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Phone</label>
                                <input type="tel" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" required style="border-radius: 8px;">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email (for receipt)</label>
                                <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email', auth()->user()->email ?? '') }}" style="border-radius: 8px;">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Address Line 1</label>
                            <input type="text" name="address_line_1" class="form-control" value="{{ old('address_line_1') }}" required style="border-radius: 8px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Address Line 2 (optional)</label>
                            <input type="text" name="address_line_2" class="form-control" value="{{ old('address_line_2') }}" style="border-radius: 8px;">
                        </div>
                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label class="form-label fw-semibold">City</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city') }}" required style="border-radius: 8px;">
                            </div>
                            <div class="col-md-5 mb-3">
                                <label class="form-label fw-semibold">Postal Code</label>
                                <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code') }}" required style="border-radius: 8px;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Delivery note (optional)</label>
                            <textarea name="customer_note" class="form-control" rows="2" style="border-radius: 8px;">{{ old('customer_note') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-lg w-100 text-white" style="background:#185a9d; border:none; border-radius: 8px; font-weight: 600;">
                            <i class="fas fa-lock me-2"></i>Pay ${{ number_format($grandTotal, 2) }} Securely
                        </button>
                        <p class="text-muted small text-center mt-2 mb-0">You'll be redirected to Stripe to complete payment.</p>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <h5 class="mb-3">Order Summary</h5>
                    <div class="list-group mb-3">
                        @foreach($cartItems as $item)
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <strong>{{ $item->name }}</strong>
                                    <div class="text-muted small">Qty: {{ $item->quantity }}</div>
                                </div>
                                <span>${{ number_format($item->total, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="d-flex justify-content-between small text-muted mb-1"><span>Subtotal</span><span>${{ number_format($subtotal, 2) }}</span></div>
                    <div class="d-flex justify-content-between small text-muted mb-1"><span>Tax (10%)</span><span>${{ number_format($taxTotal, 2) }}</span></div>
                    <div class="d-flex justify-content-between small text-muted mb-2"><span>Delivery Fee</span><span>${{ number_format($deliveryFee, 2) }}</span></div>
                    <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-2"><span>Total</span><span>${{ number_format($grandTotal, 2) }}</span></div>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100 mt-4" style="border-radius: 8px;">Back to Cart</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
