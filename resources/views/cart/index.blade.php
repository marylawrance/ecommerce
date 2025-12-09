@extends('layouts.app')

@section('title', ' - Shopping Cart')

@push('styles')
<style>
/* Maroon Theme */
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
.text-success {
    color: #800000 !important;
}
.text-success small {
    color: #800000 !important;
}
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4 text-primary">Shopping Cart</h1>
    </div>
</div>

@if($cartItems->count() > 0)
    <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-shopping-cart me-2 text-primary"></i>
                        Cart Items ({{ $cartItems->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                         alt="{{ $item->product->name }}" 
                                                         class="me-3 rounded" 
                                                         style="width: 60px; height: 60px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light d-flex align-items-center justify-content-center me-3 rounded" 
                                                         style="width: 60px; height: 60px;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h6 class="mb-0">{{ $item->product->name }}</h6>
                                                    <small class="text-muted">{{ $item->product->category->name }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold">₱{{ number_format($item->price, 2) }} Pesos</span>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('cart.update', $item->id) }}" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <div class="input-group" style="width: 120px;">
                                                    <button class="btn btn-outline-secondary btn-sm decrement-btn" type="button" data-item-id="{{ $item->id }}">-</button>
                                                    <input type="number" 
                                                           class="form-control form-control-sm text-center quantity-input" 
                                                           name="quantity" 
                                                           value="{{ $item->quantity }}" 
                                                           min="1" 
                                                           max="{{ $item->product->stock }}"
                                                           data-item-id="{{ $item->id }}">
                                                    <button class="btn btn-outline-secondary btn-sm increment-btn" type="button" data-item-id="{{ $item->id }}">+</button>
                                                </div>
                                            </form>
                                            <small class="text-muted d-block">Max: {{ $item->product->stock }}</small>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-primary">₱{{ number_format($item->total, 2) }} Pesos</span>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('cart.remove', $item->id) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                        onclick="return confirm('Are you sure you want to remove this item?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            <form method="POST" action="{{ route('cart.clear') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" 
                                        onclick="return confirm('Are you sure you want to clear your cart?')">
                                    <i class="fas fa-trash me-2"></i>Clear Cart
                                </button>
                            </form>
                        </div>
                        <div>
                            <a href="{{ route('products.index') }}" class="btn btn-primary">
                                <i class="fas fa-shopping-cart me-2"></i>Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-calculator me-2 text-primary"></i>
                        Order Summary
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span>₱{{ number_format($total, 2) }} Pesos</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (10%):</span>
                        <span>₱{{ number_format($total * 0.10, 2) }} Pesos</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <span class="text-success">Free</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="text-primary">₱{{ number_format($total * 1.10, 2) }} Pesos</strong>
                    </div>
                    
                    <div class="d-grid">
                        <a href="{{ route('checkout.index') }}" class="btn btn-success btn-lg" style="background-color: #800000; border-color: #800000;">
                            <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                        </a>
                    </div>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>
                            Secure checkout with SSL encryption
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <!-- Empty Cart -->
    <div class="row">
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
                <h3 class="text-primary">Your cart is empty</h3>
                <p class="text-muted mb-4">Looks like you haven't added any products to your cart yet.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                </a>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    function incrementQuantity(itemId) {
        const input = document.querySelector(`input[data-item-id="${itemId}"]`);
        const currentValue = parseInt(input.value);
        const maxValue = parseInt(input.max);
        if (currentValue < maxValue) {
            input.value = currentValue + 1;
            updateQuantity(itemId);
        }
    }
    function decrementQuantity(itemId) {
        const input = document.querySelector(`input[data-item-id="${itemId}"]`);
        const currentValue = parseInt(input.value);
        if (currentValue > 1) {
            input.value = currentValue - 1;
            updateQuantity(itemId);
        }
    }
    function updateQuantity(itemId) {
        const input = document.querySelector(`input[data-item-id="${itemId}"]`);
        const quantity = input.value;
        const form = input.closest('form');
        const formData = new FormData(form);
        formData.set('quantity', quantity);
        const method = form.querySelector('input[name="_method"]') ? 
            form.querySelector('input[name="_method"]').value.toUpperCase() : 'POST';
        fetch(form.action, {
            method: method,
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) location.reload();
            else { alert('Error: ' + data.message); location.reload(); }
        })
        .catch(error => { console.error(error); alert('Error updating quantity.'); location.reload(); });
    }
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('increment-btn')) incrementQuantity(e.target.dataset.itemId);
        if (e.target.classList.contains('decrement-btn')) decrementQuantity(e.target.dataset.itemId);
    });
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('quantity-input')) updateQuantity(e.target.dataset.itemId);
    });
});
</script>
@endpush
