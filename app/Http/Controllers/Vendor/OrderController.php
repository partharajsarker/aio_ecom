<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the vendor's orders.
     */
    public function index(Request $request)
    {
        $vendor = $request->user()->vendor;

        if (! $vendor) {
            return redirect()->route('vendor.register');
        }

        $orders = OrderItem::where('vendor_id', $vendor->id)
            ->with(['order.user', 'product'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('vendor.orders.index', compact('orders', 'vendor'));
    }

    /**
     * Display the specified order.
     */
    public function show(Request $request, Order $order)
    {
        $vendor = $request->user()->vendor;

        if (! $vendor) {
            return redirect()->route('vendor.register');
        }

        // Check if vendor has items in this order
        $orderItems = $order->items()->where('vendor_id', $vendor->id)->with(['product'])->get();
        
        if ($orderItems->isEmpty()) {
            abort(404);
        }

        $order->load(['user', 'payments']);

        return view('vendor.orders.show', compact('order', 'orderItems', 'vendor'));
    }
}
