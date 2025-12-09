@extends('layouts.app')

@section('title', ' - ' . $category->name)

@section('styles')
@parent
<style>
/* Maroon Theme Colors */
.text-primary {
    color: #800000 !important;
}
.btn-primary {
    background-color: #800000;
    border-color: #800000;
}
.btn-primary:hover {
    background-color: #a00000;
    border-color: #a00000;
}
.btn-outline-primary {
    color: #800000;
    border-color: #800000;
}
.btn-outline-primary:hover {
    background-color: #800000;
    color: #fff;
}

.badge.bg-warning {
    background-color: #800000;
    color: #fff;
}

.card-header {
    background-color: #800000;
    color: #fff;
}

.filter-sort-card {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.form-select-sm {
    padding: 0.5rem 2.5rem 0.5rem 0.75rem;
    font-size: 0.875rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}
.form-select-sm:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.product-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}
</style>
@endsection

@section('content')
<div class="container my-4">

    <!-- Category Title and Description -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-5 fw-bold text-primary mb-3">{{ $category->name }}</h1>
            @if($category->description)
                <p class="lead text-muted">{{ $category->description }}</p>
            @endif
        </div>
    </div>

    <!-- Filters and Sort -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm filter-sort-card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3 mb-md-0">
                                <i class="fas fa-filter text-primary me-2"></i>
                                <label class="form-label mb-0 fw-medium text-muted">Filter by:</label>
                            </div>
                            <div class="d-flex flex-wrap gap-3">
                                <select class="form-select form-select-sm">
                                    <option value="" selected disabled>Price Range</option>
                                    <option value="0-50">₱0 - ₱50</option>
                                    <option value="50-100">₱50 - ₱100</option>
                                    <option value="100-200">₱100 - ₱200</option>
                                    <option value="200+">₱200+</option>
                                </select>
                                <select class="form-select form-select-sm">
                                    <option value="" selected disabled>Availability</option>
                                    <option value="in-stock">In Stock</option>
                                    <option value="out-of-stock">Out of Stock</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <div class="d-inline-flex align-items-center">
                                <i class="fas fa-sort-amount-down-alt text-primary me-2"></i>
                                <label class="form-label mb-0 me-3 fw-medium text-muted">Sort by:</label>
                                <select class="form-select form-select-sm" style="max-width: 220px;">
                                    <option value="latest" selected>Latest</option>
                                    <option value="price-low">Price: Low to High</option>
                                    <option value="price-high">Price: High to Low</option>
                                    <option value="name">Name: A to Z</option>
                                    <option value="rating">Highest Rated</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    @if($products->count() > 0)
        <div class="row">
            @foreach($products as $product)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm product-card">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-image text-muted fa-3x"></i>
                            </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title text-truncate">{{ $product->name }}</h6>
                            <p class="text-muted small mb-2">{{ $product->category->name }}</p>
                            <p class="card-text text-truncate">{{ Str::limit($product->description, 80) }}</p>

                            <div class="mb-2">
                                <div class="d-flex align-items-center text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= round($product->average_rating)) 
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                    <small class="text-muted ms-2">({{ $product->reviews_count ?? 0 }})</small>
                                </div>
                            </div>

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold text-primary fs-5">₱{{ number_format($product->price ?? 0, 2) }}</span>
                                    @if($product->original_price && $product->original_price > ($product->price ?? 0))
                                        <small class="text-muted text-decoration-line-through">₱{{ number_format($product->original_price ?? 0, 2) }}</small>
                                    @endif
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <small class="text-muted">Stock: {{ $product->stock }}</small>
                                    @if($product->is_featured)
                                        <span class="badge bg-warning">Featured</span>
                                    @endif
                                </div>

                                @auth
                                    @if($product->stock > 0)
                                        <form method="POST" action="{{ route('cart.add') }}" class="add-to-cart-form">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-primary btn-sm w-100">Add to Cart</button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary btn-sm w-100" disabled>Out of Stock</button>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm w-100">Login to Buy</a>
                                @endauth
                            </div>
                        </div>

                        <div class="card-footer bg-transparent border-0 pt-0">
                            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-primary btn-sm w-100">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="row">
            <div class="col-12 text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h3 class="text-muted">No products found</h3>
                <p class="text-muted mb-4">We couldn't find any products in the {{ $category->name }} category.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Browse All Products</a>
            </div>
        </div>
    @endif

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    @endif

    <!-- Related Categories -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4 text-primary">Explore Other Categories</h3>
            <div class="row">
                @php
                    $relatedCategories = \App\Models\Category::where('is_active', true)
                        ->where('id', '!=', $category->id)
                        ->withCount('products')
                        ->orderBy('products_count', 'desc')
                        ->take(4)
                        ->get();
                @endphp

                @foreach($relatedCategories as $relatedCategory)
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-tag display-6 text-primary mb-2"></i>
                                <h6 class="card-title">{{ $relatedCategory->name }}</h6>
                                <p class="text-muted small mb-3">{{ $relatedCategory->products_count }} products</p>
                                <a href="{{ route('categories.show', $relatedCategory->slug) }}" class="btn btn-outline-primary btn-sm">View Products</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('.add-to-cart-form').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        var formData = new FormData(this);

        $.ajax({
            url: '{{ route("api.cart.add") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            success: function(response) {
                if(response.success) {
                    $('.nav-link .badge').text(response.cart_count);
                    showAlert('success', response.message);
                    var button = form.find('button');
                    button.prop('disabled', true).html('Added!');
                    setTimeout(function() { button.prop('disabled', false).html('Add to Cart'); }, 2000);
                } else { showAlert('error', response.message); }
            },
            error: function() { showAlert('error', 'An error occurred.'); }
        });
    });

    function showAlert(type, message) {
        var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        var alert = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                    '<i class="fas ' + icon + ' me-2"></i>' + message +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        $('.container').prepend(alert);
        setTimeout(function() { $('.alert').fadeOut(); }, 5000);
    }
});
</script>
@endpush
@endsection
