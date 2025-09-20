<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index()
    {
        $cartItems = $this->getCartItems();
        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->price_snapshot;
        });

        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * Add item to cart.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $product = Product::findOrFail($request->product_id);
        $variant = $request->variant_id ? ProductVariant::findOrFail($request->variant_id) : null;

        // Check stock
        $stock = $variant ? $variant->stock : $product->stock;
        if ($request->quantity > $stock) {
            return back()->with('error', 'Not enough stock available.');
        }

        $price = $variant ? $variant->price : $product->effective_price;

        // Check if item already exists in cart
        $existingItem = CartItem::where('user_id', $request->user()?->id)
            ->orWhere('session_id', Session::getId())
            ->where('product_id', $product->id)
            ->where('variant_id', $request->variant_id)
            ->first();

        if ($existingItem) {
            $newQuantity = $existingItem->quantity + $request->quantity;
            if ($newQuantity > $stock) {
                return back()->with('error', 'Not enough stock available.');
            }
            $existingItem->update(['quantity' => $newQuantity]);
        } else {
            CartItem::create([
                'user_id' => $request->user()?->id,
                'session_id' => Session::getId(),
                'product_id' => $product->id,
                'variant_id' => $request->variant_id,
                'quantity' => $request->quantity,
                'price_snapshot' => $price,
            ]);
        }

        return back()->with('success', 'Item added to cart successfully!');
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        // Check if user owns this cart item
        if ($cartItem->user_id !== $request->user()?->id && $cartItem->session_id !== Session::getId()) {
            abort(403);
        }

        // Check stock
        $product = $cartItem->product;
        $variant = $cartItem->variant;
        $stock = $variant ? $variant->stock : $product->stock;

        if ($request->quantity > $stock) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated successfully!');
    }

    /**
     * Remove item from cart.
     */
    public function destroy(CartItem $cartItem)
    {
        // Check if user owns this cart item
        if ($cartItem->user_id !== request()->user()?->id && $cartItem->session_id !== Session::getId()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Item removed from cart!');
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
     * Get cart item count.
     */
    public function count()
    {
        $count = CartItem::where(function ($query) {
            $query->where('user_id', request()->user()?->id)
                ->orWhere('session_id', Session::getId());
        })
            ->sum('quantity');

        return response()->json(['count' => $count]);
    }
}
