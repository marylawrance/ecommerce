@extends('layouts.app')

@section('title', ' - ' . $product->name)

@section('content')
<div class="row">
    <!-- Product Images -->
    <div class="col-lg-6 mb-4">
        <div class="card border-maroon shadow-sm">
            <div class="card-body">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 400px;">
                        <i class="fas fa-image text-muted fa-5x"></i>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Product Details -->
    <div class="col-lg-6">
        <div class="card border-maroon shadow-sm">
            <div class="card-body">
                <h1 class="h3 mb-3 text-maroon">{{ $product->name }}</h1>
                
                <div class="d-flex align-items-center mb-3">
                    <span class="badge bg-maroon me-2">{{ $product->category->name }}</span>
                    <small class="text-muted">
                        <i class="fas fa-eye me-1"></i>{{ $product->views }} views
                    </small>
                </div>

                <div class="mb-4">
                    <h2 class="text-maroon fw-bold">₱{{ number_format($product->price ?? 0, 2) }}</h2>
                    <p class="text-muted mb-0">
                        <i class="fas fa-boxes me-1"></i>
                        {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}
                    </p>
                </div>

                <div class="mb-4">
                    <h5 class="text-maroon">Description</h5>
                    <p class="text-muted">{{ $product->description }}</p>
                </div>

                @if($product->sku)
                    <div class="mb-3">
                        <strong>SKU:</strong> {{ $product->sku }}
                    </div>
                @endif

                @if($product->weight)
                    <div class="mb-3">
                        <strong>Weight:</strong> {{ $product->weight }} kg
                    </div>
                @endif

                <!-- Add to Cart Form -->
                @auth
                    @if($product->stock > 0)
                        <form method="POST" action="{{ route('cart.add') }}" class="add-to-cart-form mb-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="quantity" class="form-label">Quantity</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}">
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex">
                                <button type="submit" class="btn btn-maroon btn-lg flex-fill">
                                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                </button>
                                <a href="{{ route('cart.index') }}" class="btn btn-outline-maroon btn-lg">
                                    <i class="fas fa-shopping-cart me-2"></i>View Cart
                                </a>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            This product is currently out of stock.
                        </div>
                    @endif
                @else
                    <div class="alert alert-info d-flex align-items-center justify-content-between">
                        <div>
                            <i class="fas fa-info-circle me-2"></i>
                            Please login to purchase this product.
                        </div>
                        <a href="{{ route('login') }}" class="btn btn-maroon btn-sm">
                            <i class="fas fa-sign-in-alt me-1"></i>Login Now
                        </a>
                    </div>
                @endauth

                <!-- Product Features -->
                <div class="row mt-4">
                    <div class="col-md-4 text-center mb-3">
                        <i class="fas fa-shipping-fast text-maroon fa-2x mb-2"></i>
                        <h6>Fast Shipping</h6>
                        <small class="text-muted">Free delivery on orders over ₱50</small>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <i class="fas fa-shield-alt text-maroon fa-2x mb-2"></i>
                        <h6>Secure Payment</h6>
                        <small class="text-muted">100% secure transactions</small>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <i class="fas fa-undo text-maroon fa-2x mb-2"></i>
                        <h6>Easy Returns</h6>
                        <small class="text-muted">30-day return policy</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Products -->
@if($relatedProducts->count() > 0)
<div class="row mt-5">
    <div class="col-12">
        <h3 class="mb-4 text-maroon">Related Products</h3>
        <div class="row">
            @foreach($relatedProducts as $relatedProduct)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm border-maroon">
                        @if($relatedProduct->image)
                            <img src="{{ asset('storage/' . $relatedProduct->image) }}" class="card-img-top" alt="{{ $relatedProduct->name }}" style="height: 150px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                                <i class="fas fa-image text-muted fa-2x"></i>
                            </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title text-truncate text-maroon">{{ $relatedProduct->name }}</h6>
                            <p class="text-muted small mb-2">{{ $relatedProduct->category->name }}</p>
                            
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold text-maroon">₱{{ number_format($relatedProduct->price ?? 0, 2) }}</span>
                                </div>
                                
                                <a href="{{ route('products.show', $relatedProduct->slug) }}" class="btn btn-outline-maroon btn-sm w-100">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Add to cart functionality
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
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if(response.success) {
                    // Update cart count in navbar
                    $('.nav-link .badge').text(response.cart_count);
                    showAlert('success', response.message);
                } else {
                    showAlert('error', response.message);
                }
            },
            error: function() {
                showAlert('error', 'An error occurred. Please try again.');
            }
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
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);
    }
});
</script>
@endpush
