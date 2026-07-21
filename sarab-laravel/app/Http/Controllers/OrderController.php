<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    /**
     * "My Orders" — the signed-in customer's own order history.
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * A single order's detail/receipt page. Customers can only view their
     * own orders; admins can view any order.
     */
    public function show(Order $order)
    {
        abort_unless($order->user_id === Auth::id() || Gate::allows('manage-menu-items'), 403);

        $order->load('items', 'payments');

        return view('orders.show', compact('order'));
    }

    /**
     * Admin: update an order's kitchen/fulfillment status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        Gate::authorize('manage-menu-items');

        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', Order::STATUSES)],
        ]);

        $order->status = $data['status'];

        if ($data['status'] === 'completed' && ! $order->completed_at) {
            $order->completed_at = now();
        }
        if ($data['status'] === 'cancelled' && ! $order->cancelled_at) {
            $order->cancelled_at = now();
        }

        $order->save();

        return redirect()->route('dashboard')->with('inventory_success', "Order {$order->order_number} marked as {$data['status']}.");
    }
}
