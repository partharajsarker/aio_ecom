<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    /**
     * Show the checkout form.
     */
    public function index()
    {
        $cartItems = $this->getCartItems();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->price_snapshot;
        });

        $shippingMethods = ShippingMethod::where('active', true)->get();
        $defaultShipping = $shippingMethods->first();

        return view('checkout.index', compact('cartItems', 'subtotal', 'shippingMethods', 'defaultShipping'));
    }

    /**
     * Process the checkout.
     */
    public function store(Request $request)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:255',
            'shipping_state' => 'required|string|max:255',
            'shipping_zip' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:255',
            'billing_same' => 'boolean',
            'billing_name' => 'required_if:billing_same,false|string|max:255',
            'billing_address' => 'required_if:billing_same,false|string|max:255',
            'billing_city' => 'required_if:billing_same,false|string|max:255',
            'billing_state' => 'required_if:billing_same,false|string|max:255',
            'billing_zip' => 'required_if:billing_same,false|string|max:20',
            'billing_country' => 'required_if:billing_same,false|string|max:255',
            'shipping_method_id' => 'required|exists:shipping_methods,id',
            'coupon_code' => 'nullable|string|exists:coupons,code',
            'payment_method' => 'required|in:stripe,manual',
        ]);

        $cartItems = $this->getCartItems();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        DB::beginTransaction();

        try {
            // Calculate totals
            $subtotal = $cartItems->sum(function ($item) {
                return $item->quantity * $item->price_snapshot;
            });

            $shippingMethod = ShippingMethod::findOrFail($request->shipping_method_id);
            $shippingCost = $shippingMethod->calculateCost(0, $subtotal);

            $discount = 0;
            if ($request->coupon_code) {
                $coupon = Coupon::where('code', $request->coupon_code)->first();
                if ($coupon && $coupon->isValid()) {
                    $discount = $coupon->calculateDiscount($subtotal);
                    $coupon->increment('used_count');
                }
            }

            $total = $subtotal + $shippingCost - $discount;

            // Create shipping address
            $shippingAddress = [
                'name' => $request->shipping_name,
                'address' => $request->shipping_address,
                'city' => $request->shipping_city,
                'state' => $request->shipping_state,
                'zip' => $request->shipping_zip,
                'country' => $request->shipping_country,
            ];

            // Create billing address
            $billingAddress = $request->billing_same ? $shippingAddress : [
                'name' => $request->billing_name,
                'address' => $request->billing_address,
                'city' => $request->billing_city,
                'state' => $request->billing_state,
                'zip' => $request->billing_zip,
                'country' => $request->billing_country,
            ];

            // Create order
            $order = Order::create([
                'user_id' => $request->user()->id,
                'total_amount' => $total,
                'status' => 'pending',
                'shipping_address' => $shippingAddress,
                'billing_address' => $billingAddress,
                'payment_status' => 'pending',
                'notes' => $request->notes,
            ]);

            // Create order items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'vendor_id' => $cartItem->product->vendor_id,
                    'variant_id' => $cartItem->variant_id,
                    'qty' => $cartItem->quantity,
                    'unit_price' => $cartItem->price_snapshot,
                    'total_price' => $cartItem->quantity * $cartItem->price_snapshot,
                ]);

                // Update stock
                if ($cartItem->variant) {
                    $cartItem->variant->decrement('stock', $cartItem->quantity);
                } else {
                    $cartItem->product->decrement('stock', $cartItem->quantity);
                }
            }

            // Process payment
            if ($request->payment_method === 'stripe') {
                // Handle Stripe payment (placeholder)
                $paymentResult = $this->processStripePayment($order, $request);
            } else {
                // Handle manual payment
                $paymentResult = $this->processManualPayment($order);
            }

            if ($paymentResult['success']) {
                // Clear cart
                $cartItems->each->delete();

                DB::commit();

                return redirect()->route('orders.show', $order)
                    ->with('success', 'Order placed successfully!');
            } else {
                DB::rollBack();

                return back()->with('error', $paymentResult['message']);
            }

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'An error occurred while processing your order.');
        }
    }

    /**
     * Apply coupon code.
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
        ]);

        $coupon = Coupon::where('code', $request->coupon_code)->first();

        if (! $coupon) {
            return response()->json(['success' => false, 'message' => 'Coupon not found.']);
        }

        if (! $coupon->isValid()) {
            return response()->json(['success' => false, 'message' => 'Coupon is not valid.']);
        }

        $cartItems = $this->getCartItems();
        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->price_snapshot;
        });

        $discount = $coupon->calculateDiscount($subtotal);

        if ($discount <= 0) {
            return response()->json(['success' => false, 'message' => 'This coupon cannot be applied to your order.']);
        }

        return response()->json([
            'success' => true,
            'discount' => $discount,
            'message' => 'Coupon applied successfully!',
        ]);
    }

    /**
     * Get cart items for current user or session.
     */
    protected function getCartItems()
    {
        return CartItem::with(['product.images', 'variant'])
            ->where(function ($query) {
                $query->where('user_id', request()->user()?->id)
                    ->orWhere('session_id', Session::getId());
            })
            ->get();
    }

    /**
     * Process Stripe payment (placeholder).
     */
    protected function processStripePayment(Order $order, Request $request)
    {
        // This is a placeholder for Stripe integration
        // In a real implementation, you would:
        // 1. Create a PaymentIntent with Stripe
        // 2. Confirm the payment
        // 3. Handle webhooks

        Payment::create([
            'order_id' => $order->id,
            'provider' => 'stripe',
            'provider_id' => 'pi_placeholder_'.$order->id,
            'amount' => $order->total_amount,
            'status' => 'completed',
            'meta' => ['test_mode' => true],
        ]);

        $order->update(['payment_status' => 'paid']);

        return ['success' => true];
    }

    /**
     * Process manual payment.
     */
    protected function processManualPayment(Order $order)
    {
        Payment::create([
            'order_id' => $order->id,
            'provider' => 'manual',
            'amount' => $order->total_amount,
            'status' => 'pending',
        ]);

        return ['success' => true];
    }
}
