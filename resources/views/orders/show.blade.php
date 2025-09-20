@extends('layouts.app')

@section('title', 'Order #' . $order->id)

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Order #{{ $order->id }}</h1>
                    <p class="text-muted">Order details and tracking information</p>
                </div>
                <div>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Orders
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Status -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-2">Order Status</h5>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : ($order->status === 'processing' ? 'info' : 'secondary')) }} fs-6 me-3">
                                    {{ ucfirst($order->status) }}
                                </span>
                                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'pending' ? 'warning' : 'danger') }} fs-6">
                                    Payment: {{ ucfirst($order->payment_status) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <div class="text-muted small">
                                <div>Order Date: {{ $order->created_at->format('M d, Y \a\t g:i A') }}</div>
                                <div>Last Updated: {{ $order->updated_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Order Items -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-box-seam"></i> Order Items 
                        <span class="badge bg-secondary">{{ $order->items->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($order->items as $item)
                        <div class="d-flex align-items-center mb-4 pb-4 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <!-- Product Image -->
                            <div class="flex-shrink-0 me-4">
                                @if($item->product && $item->product->images->count() > 0)
                                    <img src="{{ asset('storage/' . $item->product->images->first()->path) }}" 
                                         alt="{{ $item->product->title ?? 'Product' }}" 
                                         class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                @else
                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                        <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Product Details -->
                            <div class="flex-grow-1">
                                <h6 class="mb-2">
                                    @if($item->product)
                                        <a href="{{ route('products.show', $item->product) }}" class="text-decoration-none">
                                            {{ $item->product->title }}
                                        </a>
                                    @else
                                        <span class="text-muted">Product no longer available</span>
                                    @endif
                                </h6>
                                
                                <div class="text-muted mb-2">
                                    @if($item->vendor && $item->vendor->user)
                                        <div><strong>Vendor:</strong> {{ $item->vendor->user->name }}</div>
                                    @endif
                                    @if($item->variant)
                                        <div><strong>Variant:</strong> {{ $item->variant->name ?? 'Default' }}</div>
                                    @endif
                                </div>
                                
                                <div class="row">
                                    <div class="col-sm-4">
                                        <small class="text-muted">Quantity</small>
                                        <div class="fw-bold">{{ $item->qty }}</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <small class="text-muted">Unit Price</small>
                                        <div class="fw-bold">${{ number_format($item->unit_price, 2) }}</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <small class="text-muted">Subtotal</small>
                                        <div class="fw-bold">${{ number_format($item->total_price, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Order Summary & Details -->
        <div class="col-lg-4">
            <!-- Order Summary -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal ({{ $order->items->count() }} {{ \Illuminate\Support\Str::plural('item', $order->items->count()) }}):</span>
                        <span>${{ number_format($order->items->sum('total_price'), 2) }}</span>
                    </div>
                    
                    @php
                        $subtotal = $order->items->sum('total_price');
                        $shipping = $order->total_amount - $subtotal;
                    @endphp
                    
                    @if($shipping > 0)
                        <div class="d-flex justify-content-between mb-3">
                            <span>Shipping:</span>
                            <span>${{ number_format($shipping, 2) }}</span>
                        </div>
                    @endif
                    
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total:</strong>
                        <strong class="text-primary fs-5">${{ number_format($order->total_amount, 2) }}</strong>
                    </div>
                </div>
            </div>

            <!-- Shipping Information -->
            @if($order->shipping_address)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-truck"></i> Shipping Address</h5>
                    </div>
                    <div class="card-body">
                        @if(is_array($order->shipping_address))
                            <address class="mb-0">
                                {{ $order->shipping_address['name'] ?? $order->user->name }}<br>
                                {{ $order->shipping_address['street'] ?? '' }}<br>
                                {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['zip'] ?? '' }}<br>
                                {{ $order->shipping_address['country'] ?? '' }}
                                @if(isset($order->shipping_address['phone']))
                                    <br>Phone: {{ $order->shipping_address['phone'] }}
                                @endif
                            </address>
                        @else
                            <address class="mb-0">{{ $order->shipping_address }}</address>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Billing Information -->
            @if($order->billing_address)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-credit-card"></i> Billing Address</h5>
                    </div>
                    <div class="card-body">
                        @if(is_array($order->billing_address))
                            <address class="mb-0">
                                {{ $order->billing_address['name'] ?? $order->user->name }}<br>
                                {{ $order->billing_address['street'] ?? '' }}<br>
                                {{ $order->billing_address['city'] ?? '' }}, {{ $order->billing_address['state'] ?? '' }} {{ $order->billing_address['zip'] ?? '' }}<br>
                                {{ $order->billing_address['country'] ?? '' }}
                                @if(isset($order->billing_address['phone']))
                                    <br>Phone: {{ $order->billing_address['phone'] }}
                                @endif
                            </address>
                        @else
                            <address class="mb-0">{{ $order->billing_address }}</address>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Payment Information -->
            @if($order->payments && $order->payments->count() > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-credit-card-2-front"></i> Payment Details</h5>
                    </div>
                    <div class="card-body">
                        @foreach($order->payments as $payment)
                            <div class="mb-3 {{ !$loop->last ? 'border-bottom pb-3' : '' }}">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Payment Method:</span>
                                    <span>{{ ucfirst($payment->method ?? 'Unknown') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Amount:</span>
                                    <span>${{ number_format($payment->amount ?? 0, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Status:</span>
                                    <span class="badge bg-{{ $payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($payment->status ?? 'Unknown') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Order Notes -->
            @if($order->notes)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-sticky"></i> Order Notes</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $order->notes }}</p>
                    </div>
                </div>
            @endif

            <!-- Order Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-gear"></i> Actions</h5>
                </div>
                <div class="card-body">
                    @if($order->status === 'pending')
                        <button class="btn btn-outline-danger btn-sm w-100 mb-2" onclick="confirmCancel('{{ $order->id }}')">
                            <i class="bi bi-x-circle"></i> Cancel Order
                        </button>
                    @endif
                    
                    <button class="btn btn-outline-primary btn-sm w-100 mb-2" onclick="window.print()">
                        <i class="bi bi-printer"></i> Print Order
                    </button>
                    
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-list"></i> View All Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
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
@media print {
    .btn, .card-header, nav, footer {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.badge {
    font-weight: 500;
}
</style>
@endpush
@endsection