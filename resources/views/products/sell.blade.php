@extends('layouts.app')

@section('title', ' - Sell Product')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-maroon">
                <div class="card-header bg-maroon text-white">
                    <h2 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>Sell Your Product
                    </h2>
                    <p class="mb-0 mt-2">Create a listing to sell your product</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('products.store-for-sale') }}" enctype="multipart/form-data" id="sellProductForm">
                        @csrf
                        
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-8">
                                <h5 class="mb-3 text-maroon">Product Information</h5>
                                
                                <div class="mb-3">
                                    <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           required 
                                           placeholder="Enter product name">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="5" 
                                              required 
                                              placeholder="Describe your product in detail...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="price" class="form-label">Price (₱) <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-maroon text-white">₱</span>
                                                <input type="number" 
                                                       class="form-control @error('price') is-invalid @enderror" 
                                                       id="price" 
                                                       name="price" 
                                                       value="{{ old('price') }}" 
                                                       required 
                                                       min="0" 
                                                       step="0.01" 
                                                       placeholder="0.00">
                                                @error('price')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="stock" class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                                            <input type="number" 
                                                   class="form-control @error('stock') is-invalid @enderror" 
                                                   id="stock" 
                                                   name="stock" 
                                                   value="{{ old('stock', 1) }}" 
                                                   required 
                                                   min="0" 
                                                   placeholder="1">
                                            @error('stock')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                            <select class="form-control @error('category_id') is-invalid @enderror" 
                                                    id="category_id" 
                                                    name="category_id" 
                                                    required>
                                                <option value="">Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" 
                                                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('category_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="weight" class="form-label">Weight (kg)</label>
                                            <input type="number" 
                                                   class="form-control @error('weight') is-invalid @enderror" 
                                                   id="weight" 
                                                   name="weight" 
                                                   value="{{ old('weight') }}" 
                                                   min="0" 
                                                   step="0.01" 
                                                   placeholder="0.00">
                                            @error('weight')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="sku" class="form-label">SKU (Optional)</label>
                                    <input type="text" 
                                           class="form-control @error('sku') is-invalid @enderror" 
                                           id="sku" 
                                           name="sku" 
                                           value="{{ old('sku') }}" 
                                           placeholder="Product SKU">
                                    @error('sku')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Image Upload -->
                            <div class="col-md-4">
                                <h5 class="mb-3 text-maroon">Product Images</h5>
                                
                                <!-- Main Image -->
                                <div class="mb-3">
                                    <label for="image" class="form-label">Main Image <span class="text-danger">*</span></label>
                                    <div class="image-upload-container">
                                        <input type="file" 
                                               class="form-control @error('image') is-invalid @enderror" 
                                               id="image" 
                                               name="image" 
                                               accept="image/*" 
                                               required
                                               onchange="previewMainImage(this)">
                                        <div id="main-image-preview" class="mt-2"></div>
                                        @error('image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">Max file size: 2MB. Supported formats: JPG, PNG, GIF, WebP</small>
                                </div>

                                <!-- Additional Images -->
                                <div class="mb-3">
                                    <label for="images" class="form-label">Additional Images</label>
                                    <input type="file" 
                                           class="form-control @error('images.*') is-invalid @enderror" 
                                           id="images" 
                                           name="images[]" 
                                           accept="image/*" 
                                           multiple
                                           onchange="previewAdditionalImages(this)">
                                    <div id="additional-images-preview" class="mt-2"></div>
                                    @error('images.*')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">You can select multiple images. Max 5 additional images.</small>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('home') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-maroon">
                                <i class="fas fa-plus me-2"></i>Sell Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewMainImage(input) {
    const preview = document.getElementById('main-image-preview');
    preview.innerHTML = '';
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <div class="image-preview">
                    <img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                    <p class="text-muted mt-1">Main Image Preview</p>
                </div>
            `;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function previewAdditionalImages(input) {
    const preview = document.getElementById('additional-images-preview');
    preview.innerHTML = '';
    
    if (input.files && input.files.length > 0) {
        let html = '<div class="row">';
        for (let i = 0; i < Math.min(input.files.length, 5); i++) {
            const reader = new FileReader();
            reader.onload = (function(fileIndex) {
                return function(e) {
                    html += `
                        <div class="col-6 col-md-4 mb-2">
                            <img src="${e.target.result}" class="img-thumbnail" style="max-width: 100%; max-height: 150px;">
                        </div>
                    `;
                    if (fileIndex === input.files.length - 1) {
                        html += '</div>';
                        preview.innerHTML = html;
                    }
                };
            })(i);
            reader.readAsDataURL(input.files[i]);
        }
    }
}

// Form validation
document.getElementById('sellProductForm').addEventListener('submit', function(e) {
    const image = document.getElementById('image').files[0];
    const price = parseFloat(document.getElementById('price').value);
    const stock = parseInt(document.getElementById('stock').value);
    
    if (!image) {
        e.preventDefault();
        alert('Please select a main image for your product.');
        return false;
    }
    
    if (price <= 0) {
        e.preventDefault();
        alert('Please enter a valid price greater than 0.');
        return false;
    }
    
    if (stock < 0) {
        e.preventDefault();
        alert('Please enter a valid stock quantity.');
        return false;
    }
});
</script>
@endsection
