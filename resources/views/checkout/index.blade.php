@extends('layouts.app')

@section('title', ' - Checkout')

@section('styles')
@parent
<style>
/* Maroon Theme Styles */
.card-header {
    background-color: #800000;
    color: #fff;
}
.card-header h5 {
    margin: 0;
}
.btn-success {
    background-color: #800000;
    border-color: #800000;
}
.btn-success:hover {
    background-color: #a00000;
    border-color: #a00000;
}
.text-primary {
    color: #800000 !important;
}
.form-check-input:checked {
    background-color: #800000;
    border-color: #800000;
}
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="text-primary">Checkout</h1>
            <a href="{{ route('cart.index') }}" class="btn btn-outline-primary">
                Back to Cart
            </a>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('checkout.store') }}">
    @csrf
    <div class="row">
        <!-- Checkout Form -->
        <div class="col-lg-8 mb-4">
            <!-- Customer Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="billing_name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control @error('billing_name') is-invalid @enderror" 
                                   id="billing_name" name="billing_name" 
                                   value="{{ old('billing_name', $profile?->full_name ?? '') }}" required>
                            @error('billing_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="billing_email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control @error('billing_email') is-invalid @enderror" 
                                   id="billing_email" name="billing_email" 
                                   value="{{ old('billing_email', $user->email) }}" required>
                            @error('billing_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="billing_phone" class="form-label">Phone Number *</label>
                            <input type="text" class="form-control @error('billing_phone') is-invalid @enderror" 
                                   id="billing_phone" name="billing_phone" 
                                   value="{{ old('billing_phone', $profile?->phone ?? '') }}" required>
                            @error('billing_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Billing Address -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Billing Address</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="billing_address" class="form-label">Street Address *</label>
                        <textarea class="form-control @error('billing_address') is-invalid @enderror" 
                                  id="billing_address" name="billing_address" rows="3" required>{{ old('billing_address', $profile?->address ?? '') }}</textarea>
                        @error('billing_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="billing_city" class="form-label">Municipal *</label>
                            <input type="text" class="form-control @error('billing_city') is-invalid @enderror" 
                                   id="billing_city" name="billing_city" 
                                   value="{{ old('billing_city', $profile?->city ?? '') }}" required>
                            @error('billing_city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="billing_province" class="form-label">Province *</label>
                            <input type="text" class="form-control @error('billing_province') is-invalid @enderror" 
                                   id="billing_province" name="billing_province" 
                                   value="{{ old('billing_province', $profile?->province ?? '') }}" required>
                            @error('billing_province')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="billing_zip" class="form-label">ZIP Code *</label>
                            <input type="text" class="form-control @error('billing_zip') is-invalid @enderror" 
                                   id="billing_zip" name="billing_zip" 
                                   value="{{ old('billing_zip', $profile?->zip ?? '') }}" required>
                            @error('billing_zip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Shipping Address</h5>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="same_as_billing" name="same_as_billing" value="1" checked>
                        <label class="form-check-label" for="same_as_billing">
                            Same as billing address
                        </label>
                    </div>
                </div>
                <div class="card-body" id="shipping_address_section" style="display: none;">
                    <div class="mb-3">
                        <label for="shipping_name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control @error('shipping_name') is-invalid @enderror" 
                               id="shipping_name" name="shipping_name" 
                               value="{{ old('shipping_name') }}">
                        @error('shipping_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="shipping_address" class="form-label">Street Address *</label>
                        <textarea class="form-control @error('shipping_address') is-invalid @enderror" 
                                  id="shipping_address" name="shipping_address" rows="3">{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Payment Method</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" 
                                   id="paypal" value="paypal" checked>
                            <label class="form-check-label" for="paypal">
                                <i class="fab fa-paypal text-primary me-2"></i>
                                <strong>PayPal</strong>
                                <small class="text-muted d-block">Pay securely with your PayPal account</small>
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" 
                                   id="cash_on_delivery" value="cash_on_delivery">
                            <label class="form-check-label" for="cash_on_delivery">
                                <i class="fas fa-money-bill-wave text-success me-2"></i>
                                <strong>Cash on Delivery</strong>
                                <small class="text-muted d-block">Pay when you receive your order</small>
                            </label>
                        </div>
                    </div>
                    @error('payment_method')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Order Summary</h5>
                </div>
                <div class="card-body">
                    <!-- Order Items -->
                    @foreach($cartItems as $item)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="flex-grow-1">
                                <small class="fw-bold">{{ $item->product->name }}</small>
                                <small class="text-muted d-block">Qty: {{ $item->quantity }} × ₱{{ number_format($item->price, 2) }} Pesos</small>
                            </div>
                            <small class="fw-bold">₱{{ number_format($item->total, 2) }} Pesos</small>
                        </div>
                    @endforeach
                    
                    <hr>
                    
                    <!-- Order Totals -->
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
                        <strong class="text-primary h5">₱{{ number_format($total * 1.10, 2) }} Pesos</strong>
                    </div>
                    
                    <!-- Place Order Button -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg" id="placeOrderBtn">
                            <i class="fas fa-lock me-2"></i>Place Order
                        </button>
                    </div>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>
                            Your payment information is secure and encrypted
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sameAsBillingCheckbox = document.getElementById('same_as_billing');
    const shippingSection = document.getElementById('shipping_address_section');
    const checkoutForm = document.querySelector('form[action*="checkout.store"]');
    const placeOrderButton = document.getElementById('placeOrderBtn');

    function toggleShippingSection() {
        if (sameAsBillingCheckbox.checked) {
            shippingSection.style.display = 'none';
            ['name','address'].forEach(field => {
                const el = document.getElementById('shipping_' + field);
                if(el) el.value = '';
            });
        } else {
            shippingSection.style.display = 'block';
        }
    }

    if (sameAsBillingCheckbox) {
        sameAsBillingCheckbox.addEventListener('change', toggleShippingSection);
        toggleShippingSection(); // initialize on load
    }

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            if(placeOrderButton){
                placeOrderButton.disabled = true;
                placeOrderButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing Order...';
                placeOrderButton.style.opacity = '0.7';
            }
        });
    }
});
</script>
@endpush
