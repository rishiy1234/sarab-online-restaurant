@extends('layouts.master')

@section('content')
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 220px; display: flex; align-items: center;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="text-white mb-3" style="font-family: 'Playfair Display', serif; font-size: 3rem; font-weight: 700;">My Orders</h1>
                <p class="text-white-50 fs-5">
                    <a href="/" class="text-white-50" style="text-decoration: none;">Home</a>
                    <span class="mx-2">&rsaquo;</span>
                    <span class="text-white">Orders</span>
                </p>
            </div>
        </div>
    </div>
</section>

<div class="py-5" style="background: #f8f9fa; min-height: 500px;">
    <div class="container">
        @if($orders->isEmpty())
            <div class="text-center py-5">
                <div style="font-size: 70px; color: #ddd; margin-bottom: 20px;"><i class="fas fa-receipt"></i></div>
                <h3 style="color: #666;">No orders yet</h3>
                <p style="color: #999; margin-bottom: 30px;">Once you place an order, it'll show up here.</p>
                <a href="/" class="btn btn-lg" style="background: #667eea; color: white; border-radius: 8px; padding: 12px 40px; text-decoration: none; font-weight: 600;">Browse Menu</a>
            </div>
        @else
            <div class="card" style="border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-radius: 12px;">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th style="padding: 15px;">Order #</th>
                                <th style="padding: 15px;">Date</th>
                                <th style="padding: 15px;">Type</th>
                                <th style="padding: 15px;">Items</th>
                                <th style="padding: 15px;">Total</th>
                                <th style="padding: 15px;">Status</th>
                                <th style="padding: 15px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td style="padding: 15px;"><strong>{{ $order->order_number }}</strong></td>
                                    <td style="padding: 15px;">{{ $order->created_at->format('M j, Y g:i A') }}</td>
                                    <td style="padding: 15px;">{{ ucfirst($order->fulfillment_type) }}</td>
                                    <td style="padding: 15px;">{{ $order->items->count() }}</td>
                                    <td style="padding: 15px;">${{ number_format($order->grand_total, 2) }}</td>
                                    <td style="padding: 15px;">
                                        <span class="badge {{ $order->status === 'completed' ? 'bg-success' : ($order->status === 'cancelled' ? 'bg-danger' : 'bg-secondary') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td style="padding: 15px;">
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary" style="border-radius: 6px;">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">{{ $orders->links() }}</div>
        @endif
    </div>
</div>
@endsection
