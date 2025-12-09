@extends('layouts.admin')

@section('title', 'Edit Product')

@push('styles')
<style>
/* Maroon Theme */
.text-primary, .card-header h6 { color: #800000 !important; }
.btn-primary { background-color: #800000; border-color: #800000; color: #fff; }
.btn-primary:hover { background-color: #a00000; border-color: #a00000; }
.btn-secondary { background-color: #555555; border-color: #555555; color: #fff; }
.btn-secondary:hover { background-color: #666666; border-color: #666666; }
.btn-info { background-color: #800000; border-color: #800000; color: #fff; }
.btn-info:hover { background-color: #a00000; border-color: #a00000; }

.badge { background-color: #800000; color: #fff; }
.form-control:focus { border-color: #800000; box-shadow: 0 0 0 0.2rem rgba(128,0,0,0.25); }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Product</h1>
        <div>
            <a href="{{ route('admin.products.show', $product) }}" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm mr-2">
                <i class="fas fa-eye fa-sm text-white-50"></i> View Product
            </a>
            <a href="{{ route('admin.products.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                Back to Products
            </a>
        </div>
    </div>

    <!-- Product Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Product - {{ $product->name }}</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-8">
                        <!-- Basic Info -->
                        <div class="card mb-4">
                            <div class="card-header"><h6 class="m-0 font-weight-bold text-primary">Basic Information</h6></div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Product Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $product->name) }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Slug *</label>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                           id="slug" name="slug" value="{{ old('slug', $product->slug) }}" required>
                                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description *</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
                                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Category *</label>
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
                                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        <!-- Pricing & Inventory -->
                        <div class="card mb-4">
                            <div class="card-header"><h6 class="m-0 font-weight-bold text-primary">Pricing & Inventory</h6></div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Price (₱) *</label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" step="0.01" min="0" 
                                                       class="form-control @error('price') is-invalid @enderror" 
                                                       id="price" name="price" value="{{ old('price', $product->price) }}" required>
                                            </div>
                                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Stock Quantity *</label>
                                            <input type="number" min="0" 
                                                   class="form-control @error('stock') is-invalid @enderror" 
                                                   id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required>
                                            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">SKU</label>
                                            <input type="text" class="form-control @error('sku') is-invalid @enderror" 
                                                   id="sku" name="sku" value="{{ old('sku', $product->sku) }}">
                                            <small class="form-text text-muted">Stock Keeping Unit (optional)</small>
                                            @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Weight (kg)</label>
                                            <input type="number" step="0.01" min="0" 
                                                   class="form-control @error('weight') is-invalid @enderror" 
                                                   id="weight" name="weight" value="{{ old('weight', $product->weight) }}">
                                            @error('weight')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-4">
                        <!-- Main Image -->
                        <div class="card mb-4">
                            <div class="card-header"><h6 class="m-0 font-weight-bold text-primary">Product Image</h6></div>
                            <div class="card-body">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="img-thumbnail w-100 mb-3">
                                @endif
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div id="image-preview" class="mt-3"></div>
                            </div>
                        </div>

                        <!-- Additional Images -->
                        <div class="card mb-4">
                            <div class="card-header"><h6 class="m-0 font-weight-bold text-primary">Additional Images</h6></div>
                            <div class="card-body">
                                @if($product->images)
                                    <div class="row mb-2">
                                        @foreach($product->images as $index => $image)
                                            <div class="col-6 mb-2 position-relative">
                                                <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail w-100">
                                                <div class="form-check mt-1">
                                                    <input class="form-check-input" type="checkbox" name="remove_images[]" value="{{ $image }}" id="remove_image_{{ $index }}">
                                                    <label class="form-check-label text-danger small" for="remove_image_{{ $index }}">Remove</label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('images.*') is-invalid @enderror" name="images[]" id="images" accept="image/*" multiple>
                                @error('images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div id="gallery-preview" class="mt-3"></div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="card mb-4">
                            <div class="card-header"><h6 class="m-0 font-weight-bold text-primary">Status & Settings</h6></div>
                            <div class="card-body">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} id="is_active">
                                    <label class="form-check-label" for="is_active">Active Product</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} id="is_featured">
                                    <label class="form-check-label" for="is_featured">Featured Product</label>
                                </div>
                                <small class="text-muted">
                                    Created: {{ $product->created_at->format('M d, Y H:i') }}<br>
                                    Updated: {{ $product->updated_at->format('M d, Y H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate slug
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');

    nameInput.addEventListener('input', function() {
        if (!slugInput.dataset.manual) {
            slugInput.value = this.value.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim();
        }
    });
    slugInput.addEventListener('input', () => slugInput.dataset.manual = true);

    // Main image preview
    document.getElementById('image').addEventListener('change', function() {
        const preview = document.getElementById('image-preview');
        preview.innerHTML = '';
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => preview.innerHTML = `<img src="${e.target.result}" class="img-thumbnail" style="max-width:200px;">`;
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Gallery preview
    document.getElementById('images').addEventListener('change', function() {
        const gallery = document.getElementById('gallery-preview');
        gallery.innerHTML = '';
        Array.from(this.files).forEach(file => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = e => gallery.innerHTML += `<img src="${e.target.result}" class="img-thumbnail m-1" style="width:100px;">`;
                reader.readAsDataURL(file);
            }
        });
    });
});
</script>
@endpush
