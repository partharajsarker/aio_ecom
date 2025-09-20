@extends('layouts.app')

@section('title', $product->title)

@section('content')
<div class="container py-4">
    <div class="row">
        <!-- Product Images -->
        <div class="col-lg-6">
            @if($product->images->count() > 0)
                <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($product->images as $index => $image)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <img src="{{ $image->url }}" class="d-block w-100" alt="{{ $product->title }}" style="height: 400px; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                    @if($product->images->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    @endif
                </div>
                
                <!-- Thumbnail Images -->
                @if($product->images->count() > 1)
                    <div class="row mt-3">
                        @foreach($product->images as $index => $image)
                            <div class="col-3">
                                <img src="{{ $image->url }}" class="img-thumbnail" alt="{{ $product->title }}" 
                                     style="height: 80px; object-fit: cover; cursor: pointer;"
                                     onclick="document.querySelector('#productCarousel .carousel-item:nth-child({{ $index + 1 }})').click()">
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                <img src="https://via.placeholder.com/500x400/e9ecef/6c757d?text=No+Image" class="img-fluid" alt="{{ $product->title }}">
            @endif
        </div>

        <!-- Product Details -->
        <div class="col-lg-6">
            <h1>{{ $product->title }}</h1>
            
            <!-- Price -->
            <div class="mb-3">
                @if($product->sale_price)
                    <span class="text-decoration-line-through text-muted h5">${{ number_format($product->price, 2) }}</span>
                    <span class="h4 text-danger fw-bold ms-2">${{ number_format($product->sale_price, 2) }}</span>
                    <span class="badge bg-danger ms-2">{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}% OFF</span>
                @else
                    <span class="h4 fw-bold">${{ number_format($product->price, 2) }}</span>
                @endif
            </div>

            <!-- Stock Status -->
            <div class="mb-3">
                @if($product->stock > 0)
                    <span class="badge bg-success">{{ $product->stock }} in stock</span>
                @else
                    <span class="badge bg-danger">Out of stock</span>
                @endif
            </div>

            <!-- Vendor Info -->
            <div class="card mb-3">
                <div class="card-body">
                    <h6>Sold by</h6>
                    <div class="d-flex align-items-center">
                        <div>
                            <strong>{{ $product->vendor->store_name }}</strong>
                            <p class="text-muted mb-0">{{ Str::limit($product->vendor->description, 100) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add to Cart -->
            @if($product->stock > 0)
                <form action="{{ route('cart.store') }}" method="POST" class="mb-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <!-- Variants -->
                    @if($product->variants->count() > 0)
                        <div class="mb-3">
                            <label class="form-label">Variant</label>
                            <select class="form-select" name="variant_id" required>
                                <option value="">Select a variant</option>
                                @foreach($product->variants as $variant)
                                    <option value="{{ $variant->id }}" {{ $variant->stock <= 0 ? 'disabled' : '' }}>
                                        {{ json_encode($variant->options) }} - ${{ number_format($variant->price, 2) }}
                                        @if($variant->stock <= 0) (Out of stock) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-4">
                            <label class="form-label">Quantity</label>
                            <input type="number" class="form-control" name="quantity" value="1" min="1" max="{{ $product->stock }}">
                        </div>
                        <div class="col-8 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </form>
            @else
                <button class="btn btn-secondary btn-lg w-100" disabled>Out of Stock</button>
            @endif

            <!-- Product Details -->
            <div class="mt-4">
                <h5>Product Details</h5>
                <ul class="list-unstyled">
                    <li><strong>SKU:</strong> {{ $product->sku }}</li>
                    <li><strong>Category:</strong> {{ $product->category->name }}</li>
                    @if($product->weight)
                        <li><strong>Weight:</strong> {{ $product->weight }} kg</li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <!-- Product Description -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Description</h5>
                </div>
                <div class="card-body">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Reviews ({{ $totalReviews }})</h5>
                    @if($averageRating)
                        <div>
                            <span class="h6">{{ number_format($averageRating, 1) }}</span>
                            <div class="d-inline-block">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $averageRating)
                                        <i class="bi bi-star-fill text-warning"></i>
                                    @else
                                        <i class="bi bi-star text-muted"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                    @endif
                </div>
                <div class="card-body">
                    <!-- Add Review Form -->
                    @auth
                        @if(auth()->user()->isCustomer())
                            <form action="{{ route('products.reviews.store', $product) }}" method="POST" class="mb-4">
                                @csrf
                                <h6>Write a Review</h6>
                                <div class="row">
                                    <div class="col-md-2">
                                        <label class="form-label">Rating</label>
                                        <select class="form-select" name="rating" required>
                                            <option value="">Rate</option>
                                            <option value="5">5 Stars</option>
                                            <option value="4">4 Stars</option>
                                            <option value="3">3 Stars</option>
                                            <option value="2">2 Stars</option>
                                            <option value="1">1 Star</option>
                                        </select>
                                    </div>
                                    <div class="col-md-10">
                                        <label class="form-label">Title</label>
                                        <input type="text" class="form-control" name="title" required>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <label class="form-label">Review</label>
                                    <textarea class="form-control" name="body" rows="3" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary mt-3">Submit Review</button>
                            </form>
                        @endif
                    @else
                        <p><a href="{{ route('login') }}">Login</a> to write a review.</p>
                    @endauth

                    <!-- Reviews List -->
                    @if($product->reviews->count() > 0)
                        @foreach($product->reviews as $review)
                            <div class="border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>{{ $review->user->name }}</strong>
                                        <div>
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                @else
                                                    <i class="bi bi-star text-muted"></i>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $review->created_at->format('M j, Y') }}</small>
                                </div>
                                <h6 class="mt-2">{{ $review->title }}</h6>
                                <p>{{ $review->body }}</p>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">No reviews yet. Be the first to review this product!</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h4>Related Products</h4>
                <div class="row">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100">
                                @if($relatedProduct->images->count() > 0)
                                    <img src="{{ $relatedProduct->images->first()->url }}" class="card-img-top" alt="{{ $relatedProduct->title }}" style="height: 200px; object-fit: cover;">
                                @else
                                    <img src="https://via.placeholder.com/300x200/e9ecef/6c757d?text=No+Image" class="card-img-top" alt="{{ $relatedProduct->title }}" style="height: 200px; object-fit: cover;">
                                @endif
                                
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">{{ Str::limit($relatedProduct->title, 50) }}</h6>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold">${{ number_format($relatedProduct->effective_price, 2) }}</span>
                                            <a href="{{ route('products.show', $relatedProduct->slug) }}" class="btn btn-primary btn-sm">View</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection