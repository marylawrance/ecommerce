@extends('layouts.app')

@section('title', ' - Home')

@section('content')
<!-- Hero Section -->
<div class="bg-maroon text-white py-5 mb-5" style="background-color:#800000;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="mb-4">
                    
                </div>
                <h1 class="display-4 fw-bold mb-3">EMF_SHOP</h1>
                <p class="lead mb-4">Discover amazing products at unbeatable prices. Your one-stop destination for quality shopping experience.</p>
                <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i>Shop Now
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color:#800000;">Shop by Category</h2>
        <a href="{{ route('categories.index') }}" class="btn" style="border:1px solid #800000; color:#800000;">View All Categories</a>
    </div>
    
    <div class="row">
        @foreach($categories as $category)
            <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4">
                <div class="card h-100 text-center border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-tag display-4" style="color:#800000;"></i>
                        </div>
                        <h6 class="card-title">{{ $category->name }}</h6>
                        <a href="{{ route('categories.show', $category->slug) }}" class="stretched-link"></a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Featured Products Section -->
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 style="color:#800000;">Featured Products</h2>
        <a href="{{ route('products.index') }}" class="btn" style="border:1px solid #800000; color:#800000;">View All Products</a>
    </div>
    
    <div class="row">
        @foreach($featuredProducts as $product)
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
                        <p class="card-text text-truncate">{{ Str::limit($product->description, 50) }}</p>
                        
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold" style="color:#800000;">₱{{ number_format($product->price, 2) }}</span>
                                <small class="text-muted">Stock: {{ $product->stock }}</small>
                            </div>
                            
                            @auth
                                @if($product->stock > 0)
                                    <form method="POST" action="{{ route('cart.add') }}" class="add-to-cart-form">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn" style="background-color:#800000; color:white; width:100%;">
                                            <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary btn-sm w-100" disabled>
                                        <i class="fas fa-times me-1"></i>Out of Stock
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn" style="background-color:#800000; color:white; width:100%;">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login to Buy
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Features Section -->
<div class="bg-light py-5 mb-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 text-center mb-4">
                <div class="mb-3">
                    <i class="fas fa-shipping-fast display-4" style="color:#800000;"></i>
                </div>
                <h4>Fast Shipping</h4>
                <p>Quick and reliable delivery to your doorstep. Free shipping on orders over ₱50.</p>
            </div>
            <div class="col-lg-4 text-center mb-4">
                <div class="mb-3">
                    <i class="fas fa-shield-alt display-4" style="color:#800000;"></i>
                </div>
                <h4>Secure Payment</h4>
                <p>Your payment information is safe with our secure payment gateway.</p>
            </div>
            <div class="col-lg-4 text-center mb-4">
                <div class="mb-3">
                    <i class="fas fa-headset display-4" style="color:#800000;"></i>
                </div>
                <h4>24/7 Support</h4>
                <p>Our customer support team is always ready to help you with any questions.</p>
            </div>
        </div>
    </div>
</div>

<!-- Newsletter Section -->
<div class="py-4" style="background-color:#800000; color:white;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h4 class="mb-1">Stay Updated with Our Latest Offers</h4>
                <p class="mb-0">Subscribe to our newsletter and never miss out on great deals!</p>
            </div>
            <div class="col-lg-4">
                <form class="d-flex">
                    <input type="email" class="form-control me-2" placeholder="Enter your email">
                    <button type="submit" class="btn" style="background-color:white; color:#800000;">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</div>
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
