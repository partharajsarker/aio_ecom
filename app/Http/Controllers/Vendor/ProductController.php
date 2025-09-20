<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class ProductController extends Controller
{
    /**
     * Display a listing of vendor's products.
     */
    public function index(Request $request)
    {
        $vendor = $request->user()->vendor;

        $products = Product::where('vendor_id', $vendor->id)
            ->with(['category', 'images'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('vendor.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = Category::all();

        return view('vendor.products.create', compact('categories'));
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'sku' => 'required|string|unique:products',
            'stock' => 'required|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $vendor = $request->user()->vendor;

        $product = Product::create([
            'vendor_id' => $vendor->id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title).'-'.Str::random(5),
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'sku' => $request->sku,
            'stock' => $request->stock,
            'weight' => $request->weight,
            'status' => 'pending', // Requires admin approval
        ]);

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $filename = $this->uploadImage($image);

                ProductImage::create([
                    'product_id' => $product->id,
                    'filename' => $filename,
                    'position' => $index,
                    'is_main' => $index === 0,
                ]);
            }
        }

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product created successfully and is pending approval.');
    }

    /**
     * Show the form for editing the product.
     */
    public function edit(Product $product)
    {
        // Check if vendor owns this product
        if ($product->vendor_id !== request()->user()->vendor->id) {
            abort(403);
        }

        $categories = Category::all();
        $product->load('images');

        return view('vendor.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, Product $product)
    {
        // Check if vendor owns this product
        if ($product->vendor_id !== $request->user()->vendor->id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'sku' => 'required|string|unique:products,sku,'.$product->id,
            'stock' => 'required|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title).'-'.$product->id,
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'sku' => $request->sku,
            'stock' => $request->stock,
            'weight' => $request->weight,
            'status' => 'pending', // Requires re-approval after edit
        ]);

        // Handle new image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $filename = $this->uploadImage($image);

                ProductImage::create([
                    'product_id' => $product->id,
                    'filename' => $filename,
                    'position' => $product->images()->max('position') + 1,
                    'is_main' => false,
                ]);
            }
        }

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product)
    {
        // Check if vendor owns this product
        if ($product->vendor_id !== request()->user()->vendor->id) {
            abort(403);
        }

        // Delete product images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete('products/'.$image->filename);
        }

        $product->delete();

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Delete a product image.
     */
    public function deleteImage(ProductImage $image)
    {
        // Check if vendor owns this product
        if ($image->product->vendor_id !== request()->user()->vendor->id) {
            abort(403);
        }

        Storage::disk('public')->delete('products/'.$image->filename);
        $image->delete();

        return back()->with('success', 'Image deleted successfully.');
    }

    /**
     * Upload and process image.
     */
    protected function uploadImage($image)
    {
        $filename = Str::random(40).'.'.$image->getClientOriginalExtension();
        $path = storage_path('app/public/products/'.$filename);

        // Create directory if it doesn't exist
        $directory = dirname($path);
        if (! file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        // Save original image
        $image->move(storage_path('app/public/products'), $filename);

        return $filename;
    }
}
