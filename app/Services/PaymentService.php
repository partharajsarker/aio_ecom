<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class PaymentService
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Create a Stripe Payment Intent.
     */
    public function createPaymentIntent(Order $order): array
    {
        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => $order->total_amount * 100, // Stripe uses cents
                'currency' => 'usd',
                'metadata' => [
                    'order_id' => $order->id,
                ],
            ]);

            return [
                'success' => true,
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Confirm a payment and update the order.
     */
    public function confirmPayment(string $paymentIntentId, Order $order): bool
    {
        try {
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);

            if ($paymentIntent->status === 'succeeded') {
                Payment::create([
                    'order_id' => $order->id,
                    'provider' => 'stripe',
                    'provider_id' => $paymentIntentId,
                    'amount' => $order->total_amount,
                    'status' => 'completed',
                    'meta' => [
                        'payment_intent' => $paymentIntent->toArray(),
                    ],
                ]);

                $order->update(['payment_status' => 'paid']);

                return true;
            }

            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Handle webhook from Stripe.
     */
    public function handleWebhook(array $payload): bool
    {
        try {
            $event = $payload;

            switch ($event['type']) {
                case 'payment_intent.succeeded':
                    $paymentIntent = $event['data']['object'];
                    $orderId = $paymentIntent['metadata']['order_id'] ?? null;

                    if ($orderId) {
                        $order = Order::find($orderId);
                        if ($order) {
                            $this->confirmPayment($paymentIntent['id'], $order);
                        }
                    }
                    break;

                case 'payment_intent.payment_failed':
                    $paymentIntent = $event['data']['object'];
                    $orderId = $paymentIntent['metadata']['order_id'] ?? null;

                    if ($orderId) {
                        $order = Order::find($orderId);
                        if ($order) {
                            $order->update(['payment_status' => 'failed']);
                        }
                    }
                    break;
            }

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
