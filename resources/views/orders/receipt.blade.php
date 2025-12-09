@extends('layouts.app')

@section('title', ' - Receipt for Order #' . $order->order_number)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center no-print">
                    <h2 class="mb-0" style="color:#800000;">Order Receipt</h2>
                    <div class="btn-group">
                        <a href="{{ route('orders.receipt.print', $order->id) }}" class="btn btn-secondary" target="_blank">
                            <i class="fas fa-print me-1"></i>Print
                        </a>
                        <a href="{{ route('orders.receipt.download', $order->id) }}" class="btn btn-primary">
                            <i class="fas fa-download me-1"></i>Download
                        </a>
                        <form method="POST" action="{{ route('orders.receipt.email', $order->id) }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-info">
                                <i class="fas fa-envelope me-1"></i>Email
                            </button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Receipt Content -->
                    <div class="receipt-content">
                        <div class="text-center mb-4">
                            <h1 class="company-name" style="color:#800000;">EMF_SHOP</h1>
                            <p class="company-info">
                Your Online Shopping Destination<br>
                Email: admin@emfshop.com | Phone: 0951-8760-638<br>
                Website: www.emfshop.com
                            </p>
                        </div>

                        <div class="row mb-4">
                            <div class="col-6">
                                <h3 style="color:#800000;">Bill To:</h3>
                                <strong>{{ $order->user->name }}</strong><br>
                                @if($order->user->profile)
                                    {{ $order->user->profile->address }}<br>
                                    {{ $order->user->profile->city }}{{ $order->user->profile->state ? ', ' . $order->user->profile->state : '' }} {{ $order->user->profile->zip }}<br>
                                    @if($order->user->profile->country)
                                        {{ $order->user->profile->country }}
                                    @endif
                                @else
                                    No address on file
                                @endif
                            </div>
                            <div class="col-6 text-right">
                                <h3 style="color:#800000;">Receipt Details</h3>
                                <strong>Order Number:</strong> {{ $order->order_number }}<br>
                                <strong>Order Date:</strong> {{ $order->created_at->format('F j, Y g:i A') }}<br>
                                <strong>Payment Status:</strong>
                                <span class="badge" style="background-color: #800000; color: #fff;">
                                    {{ ucfirst($order->payment_status) }}
                                </span><br>
                                <strong>Order Status:</strong>
                                <span class="badge" style="background-color: #800000; color: #fff;">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>

                        <table class="table table-bordered">
                            <thead>
                                <tr style="background-color: #f8e6e6;">
                                    <th>Item</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-right">Unit Price</th>
                                    <th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-right">₱{{ number_format($item->price, 2) }}</td>
                                    <td class="text-right">₱{{ number_format($item->quantity * $item->price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="row justify-content-end">
                            <div class="col-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Subtotal:</strong></td>
                                        <td class="text-right">₱{{ number_format($order->subtotal, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tax:</strong></td>
                                        <td class="text-right">₱{{ number_format($order->tax, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Shipping:</strong></td>
                                        <td class="text-right">₱{{ number_format($order->shipping_cost, 2) }}</td>
                                    </tr>
                                    <tr class="border-top" style="border-top:2px solid #800000;">
                                        <td><strong>Grand Total:</strong></td>
                                        <td class="text-right"><strong>₱{{ number_format($order->total, 2) }}</strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="payment-info mt-4 p-3" style="background-color: #f8e6e6; border-radius: 5px;">
                            <h3 style="color:#800000;">Payment Information</h3>
                            <strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}<br>
                            <strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}<br>
                            <strong>Transaction ID:</strong> {{ $order->transaction_id ?: 'N/A' }}
                        </div>

                        <div class="text-center mt-4">
                            <p class="mb-1"><strong>Thank you for shopping with SmartShopPH!</strong></p>
                            <p class="text-muted">This is a computer-generated receipt. No signature is required.</p>
                            <p class="text-muted">For any queries, please contact our customer service at info@smartshephp.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .card-header {
        display: none !important;
    }
}
</style>
@endsection
