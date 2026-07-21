@extends('layouts.master')

@section('content')
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 200px; display: flex; align-items: center;">
    <div class="container">
        <h1 class="text-white mb-2" style="font-family: 'Playfair Display', serif; font-size: 2.6rem; font-weight: 700;">Order {{ $order->order_number }}</h1>
        <p class="text-white-50">Placed {{ $order->created_at->format('M j, Y g:i A') }}</p>
    </div>
</section>

<div class="py-5" style="background: #f8f9fa; min-height: 500px;">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                        <span class="badge {{ $order->fulfillment_type === 'delivery' ? 'bg-info' : 'bg-warning text-dark' }} px-3 py-2">{{ ucfirst($order->fulfillment_type) }}</span>
                        <span class="badge {{ $order->status === 'completed' ? 'bg-success' : ($order->status === 'cancelled' ? 'bg-danger' : 'bg-secondary') }} px-3 py-2">Status: {{ ucfirst($order->status) }}</span>
                        <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-secondary' }} px-3 py-2">Payment: {{ ucfirst($order->payment_status) }}</span>
                    </div>

                    <div class="list-group mb-4">
                        @foreach($order->items as $item)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $item->item_name }}</strong>
                                    <div class="text-muted small">Qty: {{ $item->quantity }} &times; ${{ number_format($item->unit_price, 2) }}</div>
                                </div>
                                <span>${{ number_format($item->line_total, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    @if($order->fulfillment_type === 'delivery' && $order->delivery_address)
                        <div class="mb-4 p-3 bg-white rounded-3" style="border: 1px solid #e6e6e6;">
                            <h6 class="mb-2">Delivery Address</h6>
                            <p class="mb-0 text-muted">
                                {{ $order->delivery_address['address_line_1'] ?? '' }}
                                @if(!empty($order->delivery_address['address_line_2'])), {{ $order->delivery_address['address_line_2'] }}@endif<br>
                                {{ $order->delivery_address['city'] ?? '' }} {{ $order->delivery_address['postal_code'] ?? '' }}
                            </p>
                        </div>
                    @endif

                    <div class="p-4 bg-white rounded-3" style="border: 1px solid #e6e6e6;">
                        <div class="d-flex justify-content-between small text-muted mb-1"><span>Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                        <div class="d-flex justify-content-between small text-muted mb-1"><span>Tax</span><span>${{ number_format($order->tax_total, 2) }}</span></div>
                        @if($order->delivery_fee > 0)
                            <div class="d-flex justify-content-between small text-muted mb-1"><span>Delivery Fee</span><span>${{ number_format($order->delivery_fee, 2) }}</span></div>
                        @endif
                        <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-2 mt-2"><span>Total</span><span>${{ number_format($order->grand_total, 2) }}</span></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card p-4" style="border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
                    <h5 class="mb-3">Contact</h5>
                    <p class="mb-1"><strong>{{ $order->customer_name }}</strong></p>
                    <p class="mb-1 text-muted">{{ $order->customer_phone }}</p>
                    @if($order->customer_email)<p class="mb-3 text-muted">{{ $order->customer_email }}</p>@endif
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary w-100" style="border-radius: 8px;">Back to My Orders</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
