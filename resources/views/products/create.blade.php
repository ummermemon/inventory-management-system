@extends('layouts.app')

@section('title', 'Add Product')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="mb-4">
            <h2 class="mb-1">Add Product</h2>
            <p class="text-muted">Add a new product to your inventory</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form action="{{ route('products.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Product Name</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter product name"
                               value="{{ old('name') }}">

                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>

                        <select name="category_id" class="form-select">
                            <option value="">Select Category</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (₹)</label>

                            <input type="number"
                                   name="price"
                                   class="form-control"
                                   step="0.01"
                                   min="0"
                                   placeholder="0.00"
                                   value="{{ old('price') }}">

                            @error('price')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantity</label>

                            <input type="number"
                                   name="quantity"
                                   class="form-control"
                                   min="0"
                                   placeholder="Enter stock quantity"
                                   value="{{ old('quantity', 0) }}">

                            @error('quantity')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Enter product description">{{ old('description') }}</textarea>

                        @error('description')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Save Product
                        </button>

                        <a href="{{ route('products.index') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection