@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container py-4">
    <h2>Shopping Cart</h2>

    @if($cartItems->count() > 0)
        <div class="row">
            <div class="col-lg-8">
                @foreach($cartItems as $item)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    @if($item->product->images->count() > 0)
                                        <img src="{{ $item->product->images->first()->url }}" class="img-fluid" alt="{{ $item->product->title }}">
                                    @else
                                        <img src="https://via.placeholder.com/100x100/e9ecef/6c757d?text=No+Image" class="img-fluid" alt="{{ $item->product->title }}">
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <h6>{{ $item->product->title }}</h6>
                                    <p class="text-muted mb-0">by {{ $item->product->vendor->store_name }}</p>
                                    @if($item->variant)
                                        <small class="text-muted">Variant: {{ json_encode($item->variant->options) }}</small>
                                    @endif
                                </div>
                                <div class="col-md-2">
                                    <span class="fw-bold">${{ number_format($item->price_snapshot, 2) }}</span>
                                </div>
                                <div class="col-md-2">
                                    <form action="{{ route('cart.update', $item) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" class="form-control" name="quantity" value="{{ $item->quantity }}" min="1" max="10" onchange="this.form.submit()">
                                    </form>
                                </div>
                                <div class="col-md-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold">${{ number_format($item->total, 2) }}</span>
                                        <form action="{{ route('cart.destroy', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Remove this item?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span>Calculated at checkout</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong>${{ number_format($total, 2) }}</strong>
                        </div>
                        
                        @auth
                            <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100">Proceed to Checkout</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary w-100">Login to Checkout</a>
                        @endauth
                        
                        <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 4rem; color: #6c757d;"></i>
            <h4 class="mt-3">Your cart is empty</h4>
            <p class="text-muted">Add some products to get started!</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Start Shopping</a>
        </div>
    @endif
</div>
@endsection