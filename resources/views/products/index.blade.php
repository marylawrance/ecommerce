@extends('layouts.app')

@section('title', ' - Products')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h1 class="text-maroon">Products</h1>
</div>

<div class="row">
    <!-- Sidebar Filters -->
    <div class="col-lg-3 mb-4">
        <div class="card border-maroon shadow-sm">
            <div class="card-header bg-maroon text-white">
                <h5 class="mb-0">Filters</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('products.index') }}">
                    <!-- Category Filter -->
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select border-maroon" name="category">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ $category->products_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="mb-3">
                        <label class="form-label">Price Range</label>
                        <div class="row">
                            <div class="col-6">
                                <input type="number" class="form-control border-maroon" name="min_price" value="{{ request('min_price') }}" placeholder="Min">
                            </div>
                            <div class="col-6">
                                <input type="number" class="form-control border-maroon" name="max_price" value="{{ request('max_price') }}" placeholder="Max">
                            </div>
                        </div>
                    </div>

                    <!-- Sort -->
                    <div class="mb-3">
                        <div class="d-flex align-items-center">
                            <label class="form-label me-2 mb-0">Sort By</label>
                            <select class="form-select border-maroon" name="sort">
                                <option value="">Default</option>
                                <option value="name-asc" {{ request('sort') == 'name-asc' ? 'selected' : '' }}>Name A-Z</option>
                                <option value="name-desc" {{ request('sort') == 'name-desc' ? 'selected' : '' }}>Name Z-A</option>
                                <option value="price-asc" {{ request('sort') == 'price-asc' ? 'selected' : '' }}>Price Low to High</option>
                                <option value="price-desc" {{ request('sort') == 'price-desc' ? 'selected' : '' }}>Price High to Low</option>
                                <option value="created-desc" {{ request('sort') == 'created-desc' ? 'selected' : '' }}>Newest First</option>
                                <option value="views-desc" {{ request('sort') == 'views-desc' ? 'selected' : '' }}>Most Popular</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-maroon">
                            <i class="fas fa-filter me-2"></i>Apply Filters
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="col-lg-9">
        @if($products->count() > 0)
            <div class="row">
                @foreach($products as $product)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 shadow-sm border-maroon product-card">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-image text-muted fa-3x"></i>
                                </div>
                            @endif
                            
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title text-truncate text-maroon">{{ $product->name }}</h6>
                                <p class="text-muted small mb-2">{{ $product->category->name }}</p>
                                <p class="card-text text-truncate">{{ Str::limit($product->description, 60) }}</p>
                                
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-bold text-maroon">₱{{ number_format($product->price, 2) }}</span>
                                        <small class="text-muted">Stock: {{ $product->stock }}</small>
                                    </div>
                                    
                                    @auth
                                        @if($product->stock > 0)
                                            <form method="POST" action="{{ route('cart.add') }}" class="add-to-cart-form">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-maroon btn-sm w-100">
                                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-secondary btn-sm w-100" disabled>
                                                <i class="fas fa-times me-1"></i>Out of Stock
                                            </button>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-maroon btn-sm w-100">
                                            <i class="fas fa-sign-in-alt me-1"></i>Login to Buy
                                        </a>
                                    @endauth
                                    
                                    <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-maroon btn-sm w-100 mt-2">
                                        <i class="fas fa-eye me-1"></i>View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        @else
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4>No products found</h4>
                <p class="text-muted">Try adjusting your search or filter criteria.</p>
                <a href="{{ route('products.index') }}" class="btn btn-maroon">Clear Filters</a>
            </div>
        @endif

        <!-- Simple Pagination -->
        @if($products->hasPages())
            <div class="d-flex justify-content-center mt-4">
                <nav aria-label="Product pagination">
                    <ul class="pagination">
                        @if($products->previousPageUrl())
                            <li class="page-item">
                                <a class="page-link text-maroon" href="{{ $products->previousPageUrl() }}" aria-label="Previous">
                                    &laquo; Previous
                                </a>
                            </li>
                        @endif
                        
                        @if($products->nextPageUrl())
                            <li class="page-item">
                                <a class="page-link text-maroon" href="{{ $products->nextPageUrl() }}" aria-label="Next">
                                    Next &raquo;
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
        @endif
    </div>
</div>
@endsection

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
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if(response.success) {
                    $('.nav-link .badge').text(response.cart_count);
                    showAlert('success', response.message);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function() { showAlert('error', 'An error occurred.'); }
        });
    });
    
    function showAlert(type, message) {
        var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        var alert = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                    '<i class="fas ' + icon + ' me-2"></i>' + message +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>';
        $('.container').prepend(alert);
        setTimeout(function() { $('.alert').fadeOut(); }, 5000);
    }
});
</script>
@endpush
