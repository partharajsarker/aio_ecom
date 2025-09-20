@extends('layouts.app')

@section('title', 'Vendor Dashboard')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Vendor Dashboard</h1>
                    <p class="text-muted">Welcome back, {{ $vendor->user->name }}! Manage your store: {{ $vendor->store_name }}</p>
                </div>
                <div>
                    <span class="badge bg-{{ $vendor->status === 'active' ? 'success' : ($vendor->status === 'pending' ? 'warning' : 'secondary') }} fs-6">
                        <i class="bi bi-{{ $vendor->status === 'active' ? 'check-circle' : ($vendor->status === 'pending' ? 'clock' : 'x-circle') }}"></i> 
                        {{ ucfirst($vendor->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50">Total Products</h6>
                            <h2 class="mb-0">{{ number_format($totalProducts) }}</h2>
                        </div>
                        <div class="text-white-50">
                            <i class="bi bi-box-seam" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-primary-dark border-0">
                    <small class="text-white-50">
                        <i class="bi bi-info-circle"></i> All your products
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50">Published Products</h6>
                            <h2 class="mb-0">{{ number_format($publishedProducts) }}</h2>
                        </div>
                        <div class="text-white-50">
                            <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-success-dark border-0">
                    <small class="text-white-50">
                        <i class="bi bi-info-circle"></i> Live in store
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-dark h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Pending Products</h6>
                            <h2 class="mb-0">{{ number_format($pendingProducts) }}</h2>
                        </div>
                        <div class="text-muted">
                            <i class="bi bi-clock" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-warning-dark border-0">
                    <small class="text-muted">
                        <i class="bi bi-info-circle"></i> Awaiting approval
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50">Total Orders</h6>
                            <h2 class="mb-0">{{ number_format($totalOrders) }}</h2>
                            <small class="text-white-75">
                                Revenue: ${{ number_format($totalRevenue, 2) }}
                            </small>
                        </div>
                        <div class="text-white-50">
                            <i class="bi bi-cart-check" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-info-dark border-0">
                    <small class="text-white-50">
                        <i class="bi bi-info-circle"></i> All time sales
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('vendor.products.create') }}" class="btn btn-outline-primary w-100 p-3">
                                <i class="bi bi-plus-circle d-block mb-2" style="font-size: 2rem;"></i>
                                <strong>Add New Product</strong>
                                <small class="d-block text-muted">Create a new listing</small>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('vendor.products.index') }}" class="btn btn-outline-success w-100 p-3">
                                <i class="bi bi-box-seam d-block mb-2" style="font-size: 2rem;"></i>
                                <strong>Manage Products</strong>
                                <small class="d-block text-muted">Edit existing products</small>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('vendor.orders.index') }}" class="btn btn-outline-info w-100 p-3">
                                <i class="bi bi-receipt d-block mb-2" style="font-size: 2rem;"></i>
                                <strong>View Orders</strong>
                                <small class="d-block text-muted">Track sales & shipments</small>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <a href="{{ route('vendor.profile') }}" class="btn btn-outline-warning w-100 p-3">
                                <i class="bi bi-shop d-block mb-2" style="font-size: 2rem;"></i>
                                <strong>Store Settings</strong>
                                <small class="d-block text-muted">Update store info</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Orders -->
        <div class="col-lg-8 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Orders</h5>
                    <a href="{{ route('vendor.orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    @if($recentOrders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order</th>
                                        <th>Customer</th>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOrders as $orderItem)
                                        <tr>
                                            <td>
                                                <a href="{{ route('vendor.orders.show', $orderItem->order) }}" class="text-decoration-none">
                                                    #{{ $orderItem->order->id }}
                                                </a>
                                            </td>
                                            <td>{{ $orderItem->order->user->name ?? 'Unknown' }}</td>
                                            <td>
                                                @if($orderItem->product)
                                                    <div class="d-flex align-items-center">
                                                        @if($orderItem->product->images->count() > 0)
                                                            <img src="{{ asset('storage/' . $orderItem->product->images->first()->path) }}" 
                                                                 alt="{{ $orderItem->product->title }}" 
                                                                 class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold">{{ \Illuminate\Support\Str::limit($orderItem->product->title, 25) }}</div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-muted">Product removed</span>
                                                @endif
                                            </td>
                                            <td>{{ $orderItem->qty }}</td>
                                            <td class="fw-bold">${{ number_format($orderItem->total_price, 2) }}</td>
                                            <td>
                                                <small class="text-muted">{{ $orderItem->created_at->format('M d, Y') }}</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-cart-x text-muted" style="font-size: 3rem;"></i>
                            <h6 class="text-muted mt-2">No Orders Yet</h6>
                            <p class="text-muted">Orders from customers will appear here</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Store Information & Performance -->
        <div class="col-lg-4">
            <!-- Store Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-shop"></i> Store Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Store Name</label>
                        <div class="fw-bold">{{ $vendor->store_name }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Store Slug</label>
                        <div>
                            <code>{{ $vendor->slug }}</code>
                            <a href="{{ route('shop.vendor', $vendor->slug) }}" target="_blank" class="btn btn-outline-primary btn-sm ms-2">
                                <i class="bi bi-eye"></i> View
                            </a>
                        </div>
                    </div>
                    @if($vendor->description)
                        <div class="mb-3">
                            <label class="text-muted small">Description</label>
                            <div>{{ \Illuminate\Support\Str::limit($vendor->description, 100) }}</div>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="text-muted small">Member Since</label>
                        <div>{{ $vendor->created_at->format('M d, Y') }}</div>
                    </div>
                    <div class="d-grid">
                        <a href="{{ route('vendor.profile') }}" class="btn btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit Store Info
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Performance</h5>
                </div>
                <div class="card-body">
                    @php
                        $publishedPercentage = $totalProducts > 0 ? ($publishedProducts / $totalProducts) * 100 : 0;
                        $approvalPercentage = $totalProducts > 0 ? (($totalProducts - $pendingProducts) / $totalProducts) * 100 : 0;
                    @endphp
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Published Products</span>
                            <span class="fw-bold">{{ $publishedProducts }}/{{ $totalProducts }}</span>
                        </div>
                        <div class="progress mt-1" style="height: 5px;">
                            <div class="progress-bar bg-success" data-width="{{ $publishedPercentage }}"></div>
                        </div>
                    </div>
                    
                    @if($pendingProducts > 0)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>Approval Rate</span>
                                <span class="fw-bold">{{ $totalProducts > 0 ? round(($publishedProducts / $totalProducts) * 100) : 0 }}%</span>
                            </div>
                            <div class="progress mt-1" style="height: 5px;">
                                <div class="progress-bar bg-warning" data-width="{{ $approvalPercentage }}"></div>
                            </div>
                        </div>
                    @endif

                    <div class="text-center mt-4">
                        <h4 class="text-success mb-0">${{ number_format($totalRevenue, 2) }}</h4>
                        <small class="text-muted">Total Revenue</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set progress bar widths
    document.querySelectorAll('[data-width]').forEach(function(element) {
        const width = element.getAttribute('data-width');
        element.style.width = width + '%';
    });
});
</script>
@endpush

@push('styles')
<style>
.bg-primary-dark {
    background-color: rgba(13, 110, 253, 0.2) !important;
}
.bg-success-dark {
    background-color: rgba(25, 135, 84, 0.2) !important;
}
.bg-info-dark {
    background-color: rgba(13, 202, 240, 0.2) !important;
}
.bg-warning-dark {
    background-color: rgba(255, 193, 7, 0.2) !important;
}
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}
.card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    transition: box-shadow 0.15s ease-in-out;
}
.text-white-75 {
    color: rgba(255, 255, 255, 0.75) !important;
}
</style>
@endpush
@endsection