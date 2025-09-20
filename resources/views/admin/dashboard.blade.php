@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">Admin Dashboard</h1>
                    <p class="text-muted">Platform overview and management</p>
                </div>
                <div>
                    <span class="badge bg-success fs-6">
                        <i class="bi bi-shield-check"></i> Administrator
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
                            <h6 class="card-title text-white-50">Total Users</h6>
                            <h2 class="mb-0">{{ number_format($totalUsers) }}</h2>
                        </div>
                        <div class="text-white-50">
                            <i class="bi bi-people" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-primary-dark border-0">
                    <small class="text-white-50">
                        <i class="bi bi-info-circle"></i> All registered users
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50">Total Vendors</h6>
                            <h2 class="mb-0">{{ number_format($totalVendors) }}</h2>
                            @if($pendingVendors > 0)
                                <small class="text-warning">
                                    <i class="bi bi-clock"></i> {{ $pendingVendors }} pending
                                </small>
                            @endif
                        </div>
                        <div class="text-white-50">
                            <i class="bi bi-shop" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-success-dark border-0">
                    <small class="text-white-50">
                        <i class="bi bi-info-circle"></i> Active sellers
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-white-50">Total Products</h6>
                            <h2 class="mb-0">{{ number_format($totalProducts) }}</h2>
                            @if($pendingProducts > 0)
                                <small class="text-warning">
                                    <i class="bi bi-clock"></i> {{ $pendingProducts }} pending review
                                </small>
                            @endif
                        </div>
                        <div class="text-white-50">
                            <i class="bi bi-box-seam" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-info-dark border-0">
                    <small class="text-white-50">
                        <i class="bi bi-info-circle"></i> Listed products
                    </small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-dark h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Orders</h6>
                            <h2 class="mb-0">{{ number_format($totalOrders) }}</h2>
                            <small class="text-muted">
                                Revenue: ${{ number_format($totalRevenue, 2) }}
                            </small>
                        </div>
                        <div class="text-muted">
                            <i class="bi bi-cart-check" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-warning-dark border-0">
                    <small class="text-muted">
                        <i class="bi bi-info-circle"></i> All time orders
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
                        <div class="col-md-3">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary w-100">
                                <i class="bi bi-box-seam"></i><br>
                                Manage Products
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-success w-100">
                                <i class="bi bi-people"></i><br>
                                Manage Users
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-info w-100">
                                <i class="bi bi-shop"></i><br>
                                Manage Vendors
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-warning w-100">
                                <i class="bi bi-graph-up"></i><br>
                                View Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <!-- Recent Orders -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Orders</h5>
                    <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    @if($recentOrders->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentOrders as $order)
                                <div class="list-group-item d-flex justify-content-between align-items-start">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold">Order #{{ $order->id }}</div>
                                        <small class="text-muted">
                                            by {{ $order->user->name ?? 'Unknown' }} • {{ $order->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                        <div class="small text-muted">${{ number_format($order->total_amount, 2) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-cart-x text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2">No recent orders</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Pending Products -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Pending Products</h5>
                    <a href="{{ route('admin.products.index') }}?status=pending" class="btn btn-sm btn-outline-warning">Review All</a>
                </div>
                <div class="card-body">
                    @if($recentProducts->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentProducts as $product)
                                <div class="list-group-item d-flex justify-content-between align-items-start">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold">{{ \Illuminate\Support\Str::limit($product->title ?? 'Untitled', 30) }}</div>
                                        <small class="text-muted">
                                            by {{ optional($product->vendor)->user->name ?? 'Unknown' }} • {{ $product->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-warning">Pending</span>
                                        <div class="small text-muted">${{ number_format($product->price, 2) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-check-circle text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2">No pending products</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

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
</style>
@endpush
@endsection