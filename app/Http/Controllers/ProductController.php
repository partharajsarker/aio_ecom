<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        Gate::authorize('view', $product);

        $product->load([
            'images',
            'vendor.user',
            'category',
            'variants',
            'reviews' => function ($query) {
                $query->where('approved', true)->with('user');
            },
        ]);

        $relatedProducts = Product::where('status', 'published')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['images', 'vendor'])
            ->take(4)
            ->get();

        $averageRating = $product->reviews->avg('rating');
        $totalReviews = $product->reviews->count();

        return view('products.show', compact(
            'product',
            'relatedProducts',
            'averageRating',
            'totalReviews'
        ));
    }

    /**
     * Store a review for the product.
     */
    public function storeReview(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:1000',
        ]);

        Gate::authorize('create', Review::class);

        // Check if user already reviewed this product
        $existingReview = Review::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this product.');
        }

        Review::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'rating' => $request->rating,
            'title' => $request->title,
            'body' => $request->body,
            'approved' => false, // Admin needs to approve
        ]);

        return back()->with('success', 'Your review has been submitted and is pending approval.');
    }
}
