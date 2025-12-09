@extends('layouts.admin')

@section('title', 'Order Details')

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
.btn-success { background-color: #800000; border-color: #800000; color: #fff; }
.btn-success:hover { background-color: #a00000; border-color: #a00000; }

.badge.bg-success { background-color: #800000; }
.badge.bg-warning { background-color: #a00000; }
.form-control:focus, .form-select:focus { border-color: #800000; box-shadow: 0 0 0 0.2rem rgba(128,0,0,0.25); }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Order Details</h1>
        <div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                Back to Orders
            </a>
            <a href="{{ route('admin.orders.index') }}?print={{ $order->id }}" class="btn btn-info" target="_blank">
                <i class="fas fa-print me-2"></i>Print Order
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Order Information -->
        <div class="col-lg-8 mb-4">
            <!-- Order Status Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Order {{ $order->order_number }}
                    </h6>
                    <div>
                        <span class="badge bg-{{ $order->status_color }} fs-6 me-2">
                            {{ ucfirst($order->status) }}
                        </span>
                        <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }} fs-6">
                            Payment: {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Order Date:</strong> {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
                            <p><strong>Customer:</strong> 
                                <a href="#" class="text-decoration-none">{{ $order->user->name }}</a>
                                <br><small class="text-muted">{{ $order->user->email }}</small>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Payment Method:</strong> 
                                @if($order->payment_method === 'paypal')
                                    <i class="fab fa-paypal text-primary"></i> PayPal
                                @elseif($order->payment_method === 'cash_on_delivery')
                                    <i class="fas fa-money-bill-wave text-success"></i> Cash on Delivery
                                @else
                                    {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
                                @endif
                            </p>
                            @if($order->payment_id)
                                <p><strong>Payment ID:</strong> {{ $order->payment_id }}</p>
                            @endif
                        </div>
                    </div>

                    @if($order->notes)
                        <div class="mt-3">
                            <h6>Order Notes</h6>
                            <p class="text-muted">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Update Order Status -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Update Order Status</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.orders.update-status', $order->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <label for="status" class="form-label">Order Status</label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Status
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Update Payment Status -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Update Payment Status</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.orders.update-payment-status', $order->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-4">
                                <label for="payment_status" class="form-label">Payment Status</label>
                                <select name="payment_status" id="payment_status" class="form-select" required>
                                    <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                                    <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="payment_id" class="form-label">Payment ID (Optional)</label>
                                <input type="text" name="payment_id" id="payment_id" 
                                       class="form-control" value="{{ $order->payment_id }}"
                                       placeholder="Enter payment transaction ID">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-credit-card me-2"></i>Update Payment
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Order Items</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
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
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center me-3 rounded" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $item->product->name }}</h6>
                                                <small class="text-muted">{{ $item->product->category->name }}</small>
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

            <!-- Customer Information -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Customer Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Billing Address</h6>
                            <address class="text-muted">
                                <strong>{{ $order->billing_name }}</strong><br>
                                {{ $order->billing_address }}<br>
                                {{ $order->billing_city }}, {{ $order->billing_state }} {{ $order->billing_zip }}<br>
                                {{ $order->billing_country }}<br><br>
                                <strong>Email:</strong> {{ $order->billing_email }}<br>
                                <strong>Phone:</strong> {{ $order->billing_phone }}
                            </address>
                        </div>
                        <div class="col-md-6">
                            <h6>Shipping Address</h6>
                            <address class="text-muted">
                                <strong>{{ $order->shipping_name }}</strong><br>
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
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Order Summary</h6>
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
                        <span>{{ ($order->shipping ?? 0) > 0 ? '₱'.number_format($order->shipping, 2) : 'Free' }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="text-primary h5">₱{{ number_format($order->total ?? 0, 2) }}</strong>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">
                            <strong>Order ID:</strong> {{ $order->id }}<br>
                            <strong>Created:</strong> {{ $order->created_at->format('M d, Y H:i') }}<br>
                            <strong>Updated:</strong> {{ $order->updated_at->format('M d, Y H:i') }}
                        </small>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="mailto:{{ $order->billing_email }}" class="btn btn-outline-primary">
                            <i class="fas fa-envelope me-2"></i>Email Customer
                        </a>
                        <button type="button" class="btn btn-outline-info" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>Print Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
