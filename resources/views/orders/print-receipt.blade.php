<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt - Order #{{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background: white;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #800000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #800000;
            margin-bottom: 5px;
        }

        .company-info {
            font-size: 11px;
            color: #666;
        }

        .receipt-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .customer-info, .receipt-details {
            width: 48%;
        }

        .customer-info h3, .receipt-details h3 {
            font-size: 14px;
            margin-bottom: 5px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th, td {
            padding: 6px 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f0e6e6; /* light maroon shade */
            font-weight: bold;
            font-size: 11px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .totals-section {
            margin-top: 15px;
            display: flex;
            justify-content: flex-end;
        }

        .totals-table {
            width: 250px;
        }

        .totals-table td {
            padding: 3px 8px;
            border-bottom: 1px solid #eee;
        }

        .totals-table .label {
            text-align: right;
            font-weight: bold;
        }

        .totals-table .value {
            text-align: right;
        }

        .grand-total {
            border-top: 2px solid #800000;
            font-size: 14px;
            font-weight: bold;
        }

        .payment-info {
            background-color: #f0e6e6;
            padding: 10px;
            border-radius: 3px;
            margin: 15px 0;
        }

        .payment-info h3 {
            font-size: 12px;
            margin-bottom: 5px;
            color: #800000;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }

            .container {
                max-width: none;
                margin: 0;
                padding: 10px;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="company-name">EMF-SHOP</div>
            <div class="company-info">
                Your Online Shopping Destination<br>
                Email: admin@emfshop.com | Phone: 0951-8760-638<br>
                Website: www.emfshop.com
            </div>
        </div>

        <!-- Receipt Information -->
        <div class="receipt-info">
            <div class="customer-info">
                <h3>Bill To:</h3>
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
            <div class="receipt-details">
                <h3>Receipt Details</h3>
                <strong>Order Number:</strong> {{ $order->order_number }}<br>
                <strong>Order Date:</strong> {{ $order->created_at->format('F j, Y g:i A') }}<br>
                <strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}<br>
                <strong>Order Status:</strong> {{ ucfirst($order->status) }}
            </div>
        </div>

        <!-- Order Items -->
        <table>
            <thead>
                <tr>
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

        <!-- Totals -->
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td class="label">Subtotal:</td>
                    <td class="value">₱{{ number_format($order->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Tax:</td>
                    <td class="value">₱{{ number_format($order->tax, 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Shipping:</td>
                    <td class="value">₱{{ number_format($order->shipping_cost, 2) }}</td>
                </tr>
                <tr class="grand-total">
                    <td class="label">Grand Total:</td>
                    <td class="value">₱{{ number_format($order->total, 2) }}</td>
                </tr>
            </table>
        </div>

        <!-- Payment Information -->
        <div class="payment-info">
            <h3>Payment Information</h3>
            <strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}<br>
            <strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}<br>
            <strong>Transaction ID:</strong> {{ $order->transaction_id ?: 'N/A' }}
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Thank you for shopping with SmartShopPH!</strong></p>
            <p>This is a computer-generated receipt. No signature is required.</p>
            <p>For any queries, please contact our customer service at info@smartshephp.com</p>
        </div>
    </div>

    <script>
        // Optional: Auto-print when page loads
        // window.onload = function() { window.print(); }

        function printReceipt() {
            window.print();
        }
    </script>
</body>
</html>
