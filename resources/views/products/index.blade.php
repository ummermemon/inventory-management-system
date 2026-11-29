<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">
        <h2>Products</h2>

        <a href="{{ route('products.create') }}"
           class="btn btn-primary">
            + Add Product
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search -->
    <form method="GET" action="{{ route('products.index') }}"
          class="mb-3">

        <div class="input-group">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search products..."
                   value="{{ request('search') }}">

            <button class="btn btn-dark" type="submit">
                Search
            </button>

            <a href="{{ route('products.index') }}"
               class="btn btn-secondary">
                Reset
            </a>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>
                            <td>{{ $product->id }}</td>

                            <td>{{ $product->name }}</td>

                            <td>{{ $product->category->name }}</td>

                            <td>₹{{ number_format($product->price, 2) }}</td>

                            <td>
                                @if($product->quantity <= 5)
                                    <span class="badge bg-danger">
                                        {{ $product->quantity }} (Low)
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        {{ $product->quantity }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this product?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No products found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>
    </div>

    <a href="{{ route('categories.index') }}"
       class="btn btn-outline-dark mt-3">
        Manage Categories
    </a>

</div>

</body>
</html>