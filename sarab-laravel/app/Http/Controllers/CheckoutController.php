<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Exception\ApiErrorException;
use Stripe\Stripe;

class CheckoutController extends Controller
{
    private const TAX_RATE = 0.10;
    private const DELIVERY_FEE = 4.99;

    /**
     * Checkout landing page: choose delivery vs takeaway.
     */
    public function index()
    {
        $cartItems = $this->cartItems();
        $isEmpty = empty($cartItems);

        return view('cart.checkout', compact('cartItems', 'isEmpty'));
    }

    /**
     * Takeaway details form (name/phone, then pay).
     */
    public function takeawayForm()
    {
        $cartItems = $this->cartItems();
        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('success', 'Your cart is empty. Add items before checkout.');
        }

        $subtotal = $this->subtotal($cartItems);
        $taxTotal = round($subtotal * self::TAX_RATE, 2);
        $grandTotal = round($subtotal + $taxTotal, 2);

        return view('cart.takeaway', compact('cartItems', 'subtotal', 'taxTotal', 'grandTotal'));
    }

    /**
     * Delivery details form (name/phone/address, then pay).
     */
    public function deliveryForm()
    {
        $cartItems = $this->cartItems();
        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('success', 'Your cart is empty. Add items before checkout.');
        }

        $subtotal = $this->subtotal($cartItems);
        $taxTotal = round($subtotal * self::TAX_RATE, 2);
        $deliveryFee = self::DELIVERY_FEE;
        $grandTotal = round($subtotal + $taxTotal + $deliveryFee, 2);

        return view('cart.delivery', compact('cartItems', 'subtotal', 'taxTotal', 'deliveryFee', 'grandTotal'));
    }

    /**
     * Create the Order + OrderItems from the cart, open a Stripe Checkout
     * Session for it, and send the customer there to pay.
     */
    public function pay(Request $request)
    {
        $data = $request->validate([
            'fulfillment_type' => ['required', 'in:takeaway,delivery'],
            'customer_name'    => ['required', 'string', 'max:255'],
            'customer_email'   => ['nullable', 'email', 'max:255'],
            'customer_phone'   => ['required', 'string', 'max:30'],
            'address_line_1'   => ['required_if:fulfillment_type,delivery', 'nullable', 'string', 'max:255'],
            'address_line_2'   => ['nullable', 'string', 'max:255'],
            'city'             => ['required_if:fulfillment_type,delivery', 'nullable', 'string', 'max:120'],
            'postal_code'      => ['required_if:fulfillment_type,delivery', 'nullable', 'string', 'max:20'],
            'customer_note'    => ['nullable', 'string', 'max:500'],
        ]);

        $cartItems = $this->cartItems();
        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('success', 'Your cart is empty.');
        }

        $subtotal = $this->subtotal($cartItems);
        $taxTotal = round($subtotal * self::TAX_RATE, 2);
        $deliveryFee = $data['fulfillment_type'] === 'delivery' ? self::DELIVERY_FEE : 0;
        $grandTotal = round($subtotal + $taxTotal + $deliveryFee, 2);

        $order = DB::transaction(function () use ($data, $cartItems, $subtotal, $taxTotal, $deliveryFee, $grandTotal) {
            $order = Order::create([
                'order_number'     => Order::generateOrderNumber(),
                'user_id'          => Auth::id(),
                'customer_name'    => $data['customer_name'],
                'customer_email'   => $data['customer_email'] ?? Auth::user()?->email,
                'customer_phone'   => $data['customer_phone'],
                'fulfillment_type' => $data['fulfillment_type'],
                'status'           => 'pending',
                'payment_status'   => 'pending',
                'currency'         => 'USD',
                'subtotal'         => $subtotal,
                'tax_total'        => $taxTotal,
                'delivery_fee'     => $deliveryFee,
                'grand_total'      => $grandTotal,
                'delivery_address' => $data['fulfillment_type'] === 'delivery' ? [
                    'address_line_1' => $data['address_line_1'],
                    'address_line_2' => $data['address_line_2'] ?? null,
                    'city'           => $data['city'],
                    'postal_code'    => $data['postal_code'],
                ] : null,
                'customer_note' => $data['customer_note'] ?? null,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'menu_item_id' => $item->id,
                    'item_name'    => $item->name,
                    'sku'          => $item->sku,
                    'unit_price'   => $item->price,
                    'quantity'     => $item->quantity,
                    'line_total'   => $item->total,
                ]);
            }

            return $order;
        });

        try {
            Stripe::setApiKey(config('services.stripe.secret'));

            $lineItems = $order->items->map(fn ($item) => [
                'price_data' => [
                    'currency'     => strtolower($order->currency),
                    'product_data' => ['name' => $item->item_name],
                    'unit_amount'  => (int) round($item->unit_price * 100),
                ],
                'quantity' => $item->quantity,
            ])->all();

            if ($order->tax_total > 0) {
                $lineItems[] = [
                    'price_data' => [
                        'currency'     => strtolower($order->currency),
                        'product_data' => ['name' => 'Tax'],
                        'unit_amount'  => (int) round($order->tax_total * 100),
                    ],
                    'quantity' => 1,
                ];
            }

            if ($order->delivery_fee > 0) {
                $lineItems[] = [
                    'price_data' => [
                        'currency'     => strtolower($order->currency),
                        'product_data' => ['name' => 'Delivery Fee'],
                        'unit_amount'  => (int) round($order->delivery_fee * 100),
                    ],
                    'quantity' => 1,
                ];
            }

            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'mode'                 => 'payment',
                'line_items'           => $lineItems,
                'customer_email'       => $order->customer_email,
                'success_url'          => route('checkout.success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'           => route('checkout.cancel', ['order' => $order->order_number]),
                'metadata'             => [
                    'order_id'     => $order->id,
                    'order_number' => $order->order_number,
                ],
            ]);

            Payment::create([
                'order_id'              => $order->id,
                'provider'              => 'stripe',
                'method'                => 'card',
                'status'                => 'pending',
                'transaction_reference' => $session->id,
                'amount'                => $order->grand_total,
                'currency'              => $order->currency,
                'provider_payload'      => ['checkout_session_id' => $session->id],
            ]);

            return redirect($session->url);
        } catch (ApiErrorException $e) {
            Log::error('Stripe checkout session creation failed', ['order' => $order->order_number, 'error' => $e->getMessage()]);

            $order->update(['status' => 'cancelled', 'payment_status' => 'failed', 'cancelled_at' => now()]);

            return redirect()->route('cart.index')
                ->with('error', 'We could not start the payment. Please check the Stripe keys in .env and try again.');
        }
    }

    /**
     * Stripe redirects here after a successful payment. The webhook is the
     * real source of truth, but we also confirm here for instant UX.
     */
    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');
        if (! $sessionId) {
            return redirect()->route('cart.index');
        }

        $payment = Payment::where('transaction_reference', $sessionId)->firstOrFail();
        $order = $payment->order;

        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            $session = StripeSession::retrieve($sessionId);

            if ($session->payment_status === 'paid' && $order->payment_status !== 'paid') {
                $this->markPaid($order, $payment, $session->toArray());
            }
        } catch (ApiErrorException $e) {
            Log::warning('Could not verify Stripe session on success redirect', ['error' => $e->getMessage()]);
        }

        $order->refresh();
        $readyInMinutes = $order->fulfillment_type === 'delivery' ? 45 : 20;

        return view('cart.confirmation', compact('order', 'readyInMinutes'));
    }

    /**
     * Stripe redirects here if the customer abandons checkout.
     */
    public function cancel(Request $request)
    {
        $orderNumber = $request->query('order');

        if ($orderNumber) {
            $order = Order::where('order_number', $orderNumber)->first();
            if ($order && $order->payment_status === 'pending') {
                $order->update(['status' => 'cancelled', 'payment_status' => 'failed', 'cancelled_at' => now()]);
            }
        }

        return redirect()->route('cart.index')->with('error', 'Payment was cancelled. Your cart is still saved, so you can try again.');
    }

    /**
     * Mark an order + its payment as paid, and empty the session cart.
     * Shared by both the success redirect and the webhook.
     */
    public static function markPaid(Order $order, Payment $payment, array $stripePayload = []): void
    {
        if ($payment->status !== 'paid') {
            $payment->update([
                'status'           => 'paid',
                'paid_at'          => now(),
                'provider_payload' => $stripePayload ?: $payment->provider_payload,
            ]);
        }

        if ($order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'status'         => 'confirmed',
                'placed_at'      => now(),
                'confirmed_at'   => now(),
            ]);
        }

        session()->forget('cart');
    }

    private function subtotal(array $cartItems): float
    {
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->total;
        }

        return round($total, 2);
    }

    private function cartItems(): array
    {
        $cart = session()->get('cart', []);
        $items = [];

        foreach ($cart as $itemId => $quantity) {
            $item = MenuItem::find($itemId);
            if ($item && $item->is_available) {
                $item->quantity = $quantity;
                $item->total = $item->price * $quantity;
                $items[] = $item;
            }
        }

        return $items;
    }
}
