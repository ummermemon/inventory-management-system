@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="mb-4">
            <h2 class="mb-1">Edit Category</h2>
            <p class="text-muted">Update category information</p>
        </div>

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <form action="{{ route('categories.update', $category->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label for="name" class="form-label">
                            Category Name
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $category->name) }}">

                        @error('name')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-primary">
                            Update Category
                        </button>

                        <a href="{{ route('categories.index') }}"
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