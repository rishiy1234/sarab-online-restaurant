<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    /**
     * Handle incoming Stripe webhook events. This is the authoritative
     * place order/payment status gets confirmed — the browser redirect in
     * CheckoutController::success() is only for immediate UX and can be
     * missed (closed tab, network blip, etc).
     */
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');
        $webhookSecret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $signature, $webhookSecret);
        } catch (UnexpectedValueException|SignatureVerificationException $e) {
            Log::warning('Stripe webhook rejected', ['error' => $e->getMessage()]);

            return response()->json(['error' => 'Invalid payload or signature.'], 400);
        }

        if ($event->type === 'checkout.session.completed' || $event->type === 'checkout.session.async_payment_succeeded') {
            $session = $event->data->object;

            $payment = Payment::where('transaction_reference', $session->id)->first();

            if ($payment && $session->payment_status === 'paid') {
                CheckoutController::markPaid($payment->order, $payment, $session->toArray());
            }
        }

        if ($event->type === 'checkout.session.async_payment_failed') {
            $session = $event->data->object;
            $payment = Payment::where('transaction_reference', $session->id)->first();

            if ($payment && $payment->status !== 'paid') {
                $payment->update(['status' => 'failed']);
                $payment->order?->update(['payment_status' => 'failed']);
            }
        }

        return response()->json(['received' => true]);
    }
}
