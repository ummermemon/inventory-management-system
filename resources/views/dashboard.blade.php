@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <h2 class="mb-1">Dashboard</h2>
    <p class="text-muted mb-4">
        Inventory overview and stock information
    </p>

    <!-- Statistics -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Products</p>
                    <h2 class="fw-bold">{{ $totalProducts }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Categories</p>
                    <h2 class="fw-bold">{{ $totalCategories }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Stock Units</p>
                    <h2 class="fw-bold">{{ $totalStock }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Low Stock Products</p>
                    <h2 class="fw-bold text-danger">{{ $lowStockCount }}</h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Low Stock Table -->
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <h5 class="mb-3">Low Stock Alert</h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Remaining Stock</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($lowStockProducts as $product)

                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name }}</td>
                                <td>₹{{ number_format($product->price, 2) }}</td>

                                <td>
                                    <span class="badge bg-danger">
                                        {{ $product->quantity }} left
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center text-success py-4">
                                    All products are sufficiently stocked!
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <a href="{{ route('products.index') }}"
               class="btn btn-primary btn-sm">
                View Products
            </a>

        </div>

    </div>

    <!-- Quick Actions -->
    <div class="mt-4">

        <h5>Quick Actions</h5>

        <a href="{{ route('products.create') }}"
           class="btn btn-primary me-2">
            + Add Product
        </a>

        <a href="{{ route('categories.create') }}"
           class="btn btn-outline-dark">
            + Add Category
        </a>

    </div>

@endsection