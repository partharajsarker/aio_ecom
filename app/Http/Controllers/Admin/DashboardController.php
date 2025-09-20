<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index()
    {
        $totalUsers = User::count();
        $totalVendors = Vendor::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();

        $pendingVendors = Vendor::where('status', 'pending')->count();
        $pendingProducts = Product::where('status', 'pending')->count();

        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');

        // Recent activities
        $recentOrders = Order::with(['user', 'items'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentProducts = Product::with(['vendor.user'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalVendors',
            'totalProducts',
            'totalOrders',
            'pendingVendors',
            'pendingProducts',
            'totalRevenue',
            'recentOrders',
            'recentProducts'
        ));
    }
}
