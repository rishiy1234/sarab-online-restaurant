@extends('layouts.master')

@section('content')
<section class="py-5" style="background: linear-gradient(135deg, #43cea2 0%, #185a9d 100%); min-height: 220px; display: flex; align-items: center;">
    <div class="container text-white">
        <div class="row">
            <div class="col-lg-8">
                @if($order->payment_status === 'paid')
                    <h1 class="mb-3" style="font-family: 'Playfair Display', serif; font-size: 3rem; font-weight: 700;"><i class="fas fa-check-circle me-2"></i>Payment Successful</h1>
                    <p class="fs-5">Thanks, {{ $order->customer_name }}! Your order is confirmed.</p>
                @else
                    <h1 class="mb-3" style="font-family: 'Playfair Display', serif; font-size: 3rem; font-weight: 700;">Confirming Payment&hellip;</h1>
                    <p class="fs-5">We're finalizing your payment. This page will update shortly.</p>
                @endif
            </div>
        </div>
    </div>
</section>

<div class="py-5" style="background: #f8f9fa; min-height: 500px;">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-8">
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
                            <div>
                                <h4 class="mb-1">Order {{ $order->order_number }}</h4>
                                <span class="badge {{ $order->fulfillment_type === 'delivery' ? 'bg-info' : 'bg-warning text-dark' }}">
                                    {{ ucfirst($order->fulfillment_type) }}
                                </span>
                            </div>
                            <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-secondary' }} px-3 py-2">
                                Payment: {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>

                        <div class="mb-4 text-muted">
                            @if($order->fulfillment_type === 'delivery')
                                Your order will arrive in approximately <strong>{{ $readyInMinutes }} minutes</strong>.
                            @else
                                Your order will be ready at the counter in about <strong>{{ $readyInMinutes }} minutes</strong>.
                            @endif
                        </div>

                        <div class="list-group mb-4">
                            @foreach($order->items as $item)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $item->item_name }}</strong>
                                        <div class="text-muted small">Qty: {{ $item->quantity }}</div>
                                    </div>
                                    <span>${{ number_format($item->line_total, 2) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="p-4 bg-white rounded-3" style="border: 1px solid #e6e6e6;">
                            <div class="d-flex justify-content-between small text-muted mb-1"><span>Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                            <div class="d-flex justify-content-between small text-muted mb-1"><span>Tax</span><span>${{ number_format($order->tax_total, 2) }}</span></div>
                            @if($order->delivery_fee > 0)
                                <div class="d-flex justify-content-between small text-muted mb-1"><span>Delivery Fee</span><span>${{ number_format($order->delivery_fee, 2) }}</span></div>
                            @endif
                            <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-2 mt-2"><span>Total Paid</span><span>${{ number_format($order->grand_total, 2) }}</span></div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="/" class="btn btn-primary" style="border-radius: 8px;">Back to Menu</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary ms-2" style="border-radius: 8px;">View My Orders</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
