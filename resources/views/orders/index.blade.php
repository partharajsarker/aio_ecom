@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">My Orders</h1>
                    <p class="text-muted">Track and manage your order history</p>
                </div>
                <div>
                    <a href="{{ route('shop.index') }}" class="btn btn-primary">
                        <i class="bi bi-shop"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($orders->count() > 0)
        <!-- Orders List -->
        <div class="row">
            @foreach($orders as $order)
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0">
                                        <i class="bi bi-receipt"></i> Order #{{ $order->id }}
                                    </h5>
                                    <small class="text-muted">
                                        Placed on {{ $order->created_at->format('M d, Y \a\t g:i A') }}
                                    </small>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : ($order->status === 'processing' ? 'info' : 'secondary')) }} fs-6">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'pending' ? 'warning' : 'danger') }} fs-6 ms-2">
                                        Payment: {{ ucfirst($order->payment_status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Order Items -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <h6 class="text-muted mb-3">Order Items ({{ $order->items->count() }} {{ \Illuminate\Support\Str::plural('item', $order->items->count()) }})</h6>
                                    
                                    @foreach($order->items as $item)
                                        <div class="d-flex align-items-center mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                            <!-- Product Image -->
                                            <div class="flex-shrink-0 me-3">
                                                @if($item->product && $item->product->images->count() > 0)
                                                    <img src="{{ asset('storage/' . $item->product->images->first()->path) }}" 
                                                         alt="{{ $item->product->title ?? 'Product' }}" 
                                                         class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                                        <i class="bi bi-image text-muted"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Product Details -->
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">
                                                    @if($item->product)
                                                        <a href="{{ route('products.show', $item->product) }}" class="text-decoration-none">
                                                            {{ $item->product->title }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted">Product no longer available</span>
                                                    @endif
                                                </h6>
                                                <div class="text-muted small">
                                                    @if($item->vendor && $item->vendor->user)
                                                        <span>Sold by: {{ $item->vendor->user->name }}</span>
                                                    @endif
                                                    <br>
                                                    <span>Quantity: {{ $item->qty }}</span>
                                                    <span class="mx-2">•</span>
                                                    <span>Unit Price: ${{ number_format($item->unit_price, 2) }}</span>
                                                </div>
                                            </div>
                                            
                                            <!-- Item Total -->
                                            <div class="text-end">
                                                <div class="fw-bold">
                                                    ${{ number_format($item->total_price, 2) }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Order Summary -->
                            <div class="row">
                                <div class="col-md-8">
                                    @if($order->shipping_address)
                                        <div class="mb-3">
                                            <h6 class="text-muted">Shipping Address</h6>
                                            <div class="small">
                                                @if(is_array($order->shipping_address))
                                                    {{ $order->shipping_address['street'] ?? '' }}<br>
                                                    {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['zip'] ?? '' }}<br>
                                                    {{ $order->shipping_address['country'] ?? '' }}
                                                @else
                                                    {{ $order->shipping_address }}
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                    
                                    @if($order->notes)
                                        <div class="mb-3">
                                            <h6 class="text-muted">Order Notes</h6>
                                            <div class="small">{{ $order->notes }}</div>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <div class="bg-light p-3 rounded">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Order Total:</span>
                                            <span class="fw-bold fs-5">${{ number_format($order->total_amount, 2) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">
                                        Last updated: {{ $order->updated_at->diffForHumans() }}
                                    </small>
                                </div>
                                <div>
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye"></i> View Details
                                    </a>
                                    @if($order->status === 'pending')
                                        <button class="btn btn-outline-danger btn-sm ms-2" onclick="confirmCancel('{{ $order->id }}')">
                                            <i class="bi bi-x-circle"></i> Cancel Order
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
        
    @else
        <!-- Empty State -->
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="bi bi-cart-x display-1 text-muted"></i>
                    </div>
                    <h3 class="text-muted mb-3">No Orders Yet</h3>
                    <p class="text-muted mb-4">You haven't placed any orders yet. Start shopping to see your orders here!</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-primary">
                        <i class="bi bi-shop"></i> Start Shopping
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
function confirmCancel(orderId) {
    if (confirm('Are you sure you want to cancel this order? This action cannot be undone.')) {
        // You can implement order cancellation logic here
        alert('Order cancellation feature will be implemented soon.');
    }
}
</script>
@endpush

@push('styles')
<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    transition: box-shadow 0.15s ease-in-out;
}

.badge {
    font-weight: 500;
}
</style>
@endpush
@endsection