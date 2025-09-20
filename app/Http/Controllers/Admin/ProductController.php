<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index(Request $request)
    {
        $query = Product::with(['vendor.user', 'category']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the specified product.
     */
    public function show(Product $product)
    {
        $product->load(['vendor.user', 'category', 'images', 'reviews']);

        return view('admin.products.show', compact('product'));
    }

    /**
     * Approve a product.
     */
    public function approve(Product $product)
    {
        $product->update(['status' => 'published']);

        // TODO: Send notification to vendor

        return back()->with('success', 'Product approved successfully.');
    }

    /**
     * Reject a product.
     */
    public function reject(Request $request, Product $product)
    {
        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $product->update(['status' => 'rejected']);

        // TODO: Send notification to vendor with rejection reason

        return back()->with('success', 'Product rejected.');
    }

    /**
     * Delete a product.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Product deleted successfully.');
    }
}
