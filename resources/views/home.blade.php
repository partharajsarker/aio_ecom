@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold">Welcome to {{ config('app.name') }}</h1>
                <p class="lead">Discover amazing products from trusted vendors around the world. Shop with confidence and enjoy great deals!</p>
                <a href="{{ route('shop.index') }}" class="btn btn-light btn-lg">Shop Now</a>
            </div>
            <div class="col-lg-6">
                <img src="https://via.placeholder.com/500x300/0d6efd/ffffff?text=Multivendor+Marketplace" class="img-fluid rounded" alt="Marketplace">
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Shop by Category</h2>
        <div class="row">
            @foreach($categories as $category)
                <div class="col-lg-2 col-md-4 col-6 mb-4">
                    <a href="{{ route('shop.category', $category->slug) }}" class="text-decoration-none">
                        <div class="card text-center h-100">
                            <div class="card-body">
                                <i class="bi bi-tag-fill text-primary" style="font-size: 2rem;"></i>
                                <h6 class="card-title mt-2">{{ $category->name }}</h6>
                                <small class="text-muted">{{ $category->products_count }} products</small>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Featured Products</h2>
        <div class="row">
            @foreach($featuredProducts as $product)
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card product-card h-100">
                        @if($product->images->count() > 0)
                            <img src="{{ $product->images->first()->url }}" class="card-img-top" alt="{{ $product->title }}" style="height: 200px; object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/300x200/e9ecef/6c757d?text=No+Image" class="card-img-top" alt="{{ $product->title }}" style="height: 200px; object-fit: cover;">
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">{{ Str::limit($product->title, 50) }}</h6>
                            <p class="card-text text-muted small">{{ Str::limit($product->description, 80) }}</p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        @if($product->sale_price)
                                            <span class="text-decoration-line-through text-muted">${{ number_format($product->price, 2) }}</span>
                                            <span class="fw-bold text-danger">${{ number_format($product->sale_price, 2) }}</span>
                                        @else
                                            <span class="fw-bold">${{ number_format($product->price, 2) }}</span>
                                        @endif
                                    </div>
                                    <small class="text-muted">by {{ $product->vendor->store_name }}</small>
                                </div>
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-primary btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('shop.index') }}" class="btn btn-outline-primary">View All Products</a>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <h3>Start Selling Today</h3>
                <p>Join thousands of vendors and start selling your products on our platform.</p>
                <a href="#" class="btn btn-light">Become a Vendor</a>
            </div>
            <div class="col-lg-6">
                <h3>Customer Support</h3>
                <p>Need help? Our customer support team is here to assist you 24/7.</p>
                <a href="#" class="btn btn-outline-light">Contact Support</a>
            </div>
        </div>
    </div>
</section>
@endsection