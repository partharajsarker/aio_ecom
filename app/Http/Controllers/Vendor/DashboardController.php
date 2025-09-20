<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the vendor dashboard.
     */
    public function index(Request $request)
    {
        $vendor = $request->user()->vendor;

        if (! $vendor) {
            return redirect()->route('vendor.register');
        }

        // Get vendor statistics
        $totalProducts = Product::where('vendor_id', $vendor->id)->count();
        $publishedProducts = Product::where('vendor_id', $vendor->id)
            ->where('status', 'published')
            ->count();
        $pendingProducts = Product::where('vendor_id', $vendor->id)
            ->where('status', 'pending')
            ->count();

        $totalOrders = OrderItem::where('vendor_id', $vendor->id)->count();
        $totalRevenue = OrderItem::where('vendor_id', $vendor->id)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid');
            })
            ->sum('total_price');

        // Recent orders
        $recentOrders = OrderItem::where('vendor_id', $vendor->id)
            ->with(['order.user', 'product'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('vendor.dashboard', compact(
            'vendor',
            'totalProducts',
            'publishedProducts',
            'pendingProducts',
            'totalOrders',
            'totalRevenue',
            'recentOrders'
        ));
    }
}
