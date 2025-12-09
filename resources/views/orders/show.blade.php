@extends('layouts.app')

@section('title', ' - Order Details')

@section('content')
<div class="container py-4">

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 style="color:#800000;">Order {{ $order->order_number }}</h1>
                    <p class="text-muted mb-0">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
                </div>
                <div>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-primary">
                        Back to Orders
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Order Information -->
        <div class="col-lg-8 mb-4">
            <!-- Order Status -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-2" style="color:#800000;">Order Status</h5>
                            <span class="badge" style="background-color:#800000; color:#fff; font-size:1rem;">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-2" style="color:#800000;">Payment Status</h5>
                            <span class="badge" style="background-color:{{ $order->payment_status === 'paid' ? '#28a745' : '#800000' }}; color:#fff; font-size:1rem;">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                    </div>

                    @if($order->notes)
                        <div class="mt-3">
                            <h6 style="color:#800000;">Order Notes</h6>
                            <p class="text-muted mb-0">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div class="card mb-4">
                <div class="card-header" style="background-color:#f8e6e6; color:#800000;">
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr style="background-color:#fbeaea;">
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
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
                                                @if($item->product->category)
                                                    <small class="text-muted">{{ $item->product->category->name }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>₱{{ number_format($item->price ?? 0, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td><strong>₱{{ number_format($item->total ?? 0, 2) }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Shipping Information -->
            <div class="card">
                <div class="card-header" style="background-color:#f8e6e6; color:#800000;">
                    <h5 class="mb-0">Shipping Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 style="color:#800000;">Billing Address</h6>
                            <address class="text-muted">
                                {{ $order->billing_name }}<br>
                                {{ $order->billing_address }}<br>
                                {{ $order->billing_city }}, {{ $order->billing_state }} {{ $order->billing_zip }}<br>
                                {{ $order->billing_country }}<br>
                                <br>
                                <strong>Email:</strong> {{ $order->billing_email }}<br>
                                <strong>Phone:</strong> {{ $order->billing_phone }}
                            </address>
                        </div>
                        <div class="col-md-6">
                            <h6 style="color:#800000;">Shipping Address</h6>
                            <address class="text-muted">
                                {{ $order->shipping_name }}<br>
                                {{ $order->shipping_address }}<br>
                                {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}<br>
                                {{ $order->shipping_country }}
                            </address>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header" style="background-color:#f8e6e6; color:#800000;">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span>₱{{ number_format($order->subtotal ?? 0, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax:</span>
                        <span>₱{{ number_format($order->tax ?? 0, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <span>{{ ($order->shipping ?? 0) > 0 ? '₱' . number_format($order->shipping ?? 0, 2) : 'Free' }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="text-primary h5">₱{{ number_format($order->total ?? 0, 2) }}</strong>
                    </div>
                    
                    <div class="mb-3">
                        <h6 style="color:#800000;">Payment Method</h6>
                        <p class="text-muted mb-0">
                            @if($order->payment_method === 'paypal')
                                <i class="fab fa-paypal text-primary me-2"></i>PayPal
                            @elseif($order->payment_method === 'cash_on_delivery')
                                <i class="fas fa-money-bill-wave text-success me-2"></i>Cash on Delivery
                            @else
                                {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
                            @endif
                        </p>
                    </div>

                    @if($order->payment_status === 'pending' && $order->status !== 'cancelled')
                        <div class="d-grid gap-2">
                            @if($order->payment_method === 'paypal')
                                <a href="{{ route('payment.process', $order->id) }}" class="btn btn-primary">
                                    <i class="fab fa-paypal me-2"></i>Pay Now
                                </a>
                            @elseif($order->payment_method === 'cash_on_delivery')
                                <form action="{{ route('payment.cod', $order->id) }}" method="POST" class="d-grid">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check me-2"></i>Confirm Order
                                    </button>
                                </form>
                            @endif
                            
                            <form action="{{ route('payment.cancel', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100" 
                                        onclick="return confirm('Are you sure you want to cancel this order?')">
                                    <i class="fas fa-times me-2"></i>Cancel Order
                                </button>
                            </form>
                        </div>
                    @endif

                    @if($order->payment_id)
                        <div class="mt-3">
                            <small class="text-muted">
                                <strong>Payment ID:</strong> {{ $order->payment_id }}
                            </small>
                        </div>
                    @endif

                    <!-- Receipt Actions -->
                    <hr>
                    <div class="mt-3">
                        <h6 style="color:#800000;">Receipt</h6>
                        <div class="d-grid gap-2">
                            <a href="{{ route('orders.receipt', $order->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-file-invoice me-2"></i>View Receipt
                            </a>
                            <a href="{{ route('orders.receipt.print', $order->id) }}" class="btn btn-outline-secondary btn-sm" target="_blank">
                                <i class="fas fa-print me-2"></i>Print Receipt
                            </a>
                            <a href="{{ route('orders.receipt.download', $order->id) }}" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-download me-2"></i>Download Receipt
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
