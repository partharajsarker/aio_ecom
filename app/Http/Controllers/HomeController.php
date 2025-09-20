<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Show the homepage.
     */
    public function index()
    {
        $featuredProducts = Product::where('status', 'published')
            ->with(['images', 'vendor'])
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::whereNull('parent_id')
            ->withCount('products')
            ->take(6)
            ->get();

        return view('home', compact('featuredProducts', 'categories'));
    }
}
