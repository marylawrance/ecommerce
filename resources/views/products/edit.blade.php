@extends('layouts.app')

@section('title', ' - Edit Product')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-maroon">
                <i class="fas fa-edit me-2"></i>Edit Product
            </h1>
            <p class="text-muted mb-0">Update your product details and images</p>
        </div>
        <div>
            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-maroon-outline btn-sm me-2">
                <i class="fas fa-eye me-1"></i>View Product
            </a>
            <a href="{{ route('products.my-products') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Back to My Products
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Product Form Card -->
    <div class="card shadow mb-4 border-maroon">
        <div class="card-header py-3 bg-maroon text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-box me-2"></i>Edit Product - {{ Str::limit($product->name, 40) }}
            </h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-8">
                        <!-- Basic Information -->
                        <div class="card mb-4 border-maroon">
                            <div class="card-header bg-maroon text-white">
                                <h6 class="m-0"><i class="fas fa-info-circle me-2"></i>Basic Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">Product Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $product->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="description" class="form-label">Description *</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="category_id" class="form-label">Category *</label>
                                    <select class="form-control @error('category_id') is-invalid @enderror" 
                                            id="category_id" name="category_id" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" 
                                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Pricing & Inventory -->
                        <div class="card mb-4 border-maroon">
                            <div class="card-header bg-maroon text-white">
                                <h6 class="m-0"><i class="fas fa-tags me-2"></i>Pricing & Inventory</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="price" class="form-label">Price (₱) *</label>
                                        <input type="number" step="0.01" min="0" 
                                               class="form-control @error('price') is-invalid @enderror" 
                                               id="price" name="price" value="{{ old('price', $product->price) }}" required>
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="stock" class="form-label">Stock Quantity *</label>
                                        <input type="number" min="0" 
                                               class="form-control @error('stock') is-invalid @enderror" 
                                               id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required>
                                        @error('stock')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-4">
                        <!-- Main Product Image -->
                        <div class="card mb-4 border-maroon">
                            <div class="card-header bg-maroon text-white">
                                <h6 class="m-0"><i class="fas fa-image me-2"></i>Main Product Image</h6>
                            </div>
                            <div class="card-body">
                                @if($product->image)
                                    <img src="{{ $product->main_image_url }}" class="img-thumbnail w-100 mb-3">
                                @endif
                                <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept="image/*">
                                <small class="text-muted">Recommended size: 800x800px (Max 2MB)</small>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Product Status -->
                        <div class="card mb-4 border-maroon">
                            <div class="card-header bg-maroon text-white">
                                <h6 class="m-0"><i class="fas fa-toggle-on me-2"></i>Product Status</h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <strong>Status:</strong> {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    <br><strong>Created:</strong> {{ $product->created_at->format('M d, Y') }}
                                    <br><strong>Updated:</strong> {{ $product->updated_at->format('M d, Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('products.my-products') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-maroon">
                        <i class="fas fa-save me-1"></i>Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image Preview (Optional)
});
</script>
@endpush
