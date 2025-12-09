@extends('layouts.admin')

@section('title', 'Edit Category')

@push('styles')
<style>
/* Maroon Theme */
.text-primary, .card-header h6 { color: #800000 !important; }

.btn-primary, .btn-info, .btn-warning, .btn-secondary {
    color: #fff !important;
}

.btn-primary { background-color: #800000; border-color: #800000; }
.btn-primary:hover { background-color: #a00000; border-color: #a00000; }

.btn-info { background-color: #800000; border-color: #800000; }
.btn-info:hover { background-color: #a00000; border-color: #a00000; }

.btn-warning { background-color: #a00000; border-color: #a00000; }
.btn-warning:hover { background-color: #b22222; border-color: #b22222; }

.btn-secondary { background-color: #555555; border-color: #555555; }
.btn-secondary:hover { background-color: #666666; border-color: #666666; }

.card { border-radius: 0.5rem; }

.form-control:focus, .form-select:focus {
    border-color: #800000;
    box-shadow: 0 0 0 0.2rem rgba(128,0,0,0.25);
}

#icon-preview i { color: #800000; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Category</h1>
        <div>
            <a href="{{ route('admin.categories.show', $category) }}" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm mr-2">
                <i class="fas fa-eye fa-sm text-white-50"></i> View Category
            </a>
            <a href="{{ route('admin.categories.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                Back to Categories
            </a>
        </div>
    </div>

    <!-- Category Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Category - {{ $category->name }}</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-8">
                        <!-- Basic Information -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Basic Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">Category Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $category->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="slug" class="form-label">Slug *</label>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                           id="slug" name="slug" value="{{ old('slug', $category->slug) }}" required>
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Category Settings -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Settings</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="parent_id" class="form-label">Parent Category</label>
                                    <select class="form-control @error('parent_id') is-invalid @enderror" 
                                            id="parent_id" name="parent_id">
                                        <option value="">No Parent (Top Level)</option>
                                        @foreach($parentCategories as $parentCategory)
                                            <option value="{{ $parentCategory->id }}" 
                                                    {{ old('parent_id', $category->parent_id) == $parentCategory->id ? 'selected' : '' }}
                                                    {{ $parentCategory->id == $category->id ? 'disabled' : '' }}>
                                                {{ $parentCategory->name }}
                                                {{ $parentCategory->id == $category->id ? '(Cannot select itself)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Select a parent category to create a subcategory</small>
                                    @error('parent_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="icon" class="form-label">Icon Class</label>
                                    <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                                           id="icon" name="icon" value="{{ old('icon', $category->icon) }}" 
                                           placeholder="e.g., fas fa-laptop">
                                    <small class="form-text text-muted">
                                        <a href="https://fontawesome.com/icons" target="_blank">FontAwesome icon class</a>
                                    </small>
                                    @error('icon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div id="icon-preview" class="mt-2">
                                        @if($category->icon)
                                            <i class="{{ $category->icon }} fa-2x text-primary"></i>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               id="is_active" name="is_active" value="1" 
                                               {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Active Category
                                        </label>
                                        <small class="form-text text-muted">Uncheck to hide from customers</small>
                                    </div>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="sort_order" class="form-label">Sort Order</label>
                                    <input type="number" min="0" 
                                           class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}">
                                    <small class="form-text text-muted">Lower numbers appear first (0 = highest priority)</small>
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <hr>
                                
                                <div class="form-group mb-3">
                                    <small class="text-muted">
                                        <strong>Created:</strong> {{ $category->created_at->format('M d, Y H:i') }}<br>
                                        <strong>Updated:</strong> {{ $category->updated_at->format('M d, Y H:i') }}<br>
                                        <strong>Products:</strong> {{ $category->products_count ?? 0 }}
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- SEO Information -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">SEO Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label for="meta_title" class="form-label">Meta Title</label>
                                    <input type="text" class="form-control @error('meta_title') is-invalid @enderror" 
                                           id="meta_title" name="meta_title" value="{{ old('meta_title', $category->meta_title) }}">
                                    <small class="form-text text-muted">SEO title for search engines (optional)</small>
                                    @error('meta_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="meta_description" class="form-label">Meta Description</label>
                                    <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                              id="meta_description" name="meta_description" rows="2">{{ old('meta_description', $category->meta_description) }}</textarea>
                                    <small class="form-text text-muted">SEO description for search engines (optional)</small>
                                    @error('meta_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Category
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
    // Auto-generate slug from name
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    
    nameInput.addEventListener('input', function() {
        if (!slugInput.value || slugInput.dataset.manuallyEdited !== 'true') {
            const slug = this.value
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim('-');
            slugInput.value = slug;
        }
    });
    
    slugInput.addEventListener('input', function() {
        this.dataset.manuallyEdited = 'true';
    });

    // Icon preview
    const iconInput = document.getElementById('icon');
    const iconPreview = document.getElementById('icon-preview');
    
    iconInput.addEventListener('input', function() {
        const iconClass = this.value.trim();
        
        if (iconClass) {
            iconPreview.innerHTML = `<i class="${iconClass} fa-2x text-primary"></i>`;
        } else {
            iconPreview.innerHTML = '';
        }
    });
});
</script>
@endpush
