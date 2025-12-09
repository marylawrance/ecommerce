<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Storage;

class ReceiptService
{
    /**
     * Generate receipt HTML for an order
     *
     * @param Order $order
     * @return string
     */
    public function generateReceiptHtml(Order $order)
    {
        $order->load(['user.profile', 'orderItems.product']);
        
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Receipt - Order #' . $order->order_number . '</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; color: #333; }
                .header { text-align: center; border-bottom: 2px solid #f57224; padding-bottom: 20px; margin-bottom: 30px; }
                .company-name { font-size: 24px; font-weight: bold; color: #f57224; }
                .company-info { font-size: 12px; color: #666; }
                .receipt-info { display: flex; justify-content: space-between; margin-bottom: 30px; }
                .receipt-details { text-align: right; }
                .customer-info { text-align: left; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
                th { background-color: #f8f9fa; font-weight: bold; }
                .text-right { text-align: right; }
                .text-center { text-align: center; }
                .total-section { margin-top: 20px; }
                .total-row { display: flex; justify-content: flex-end; margin-bottom: 5px; }
                .total-label { width: 150px; text-align: right; font-weight: bold; }
                .total-value { width: 100px; text-align: right; }
                .grand-total { border-top: 2px solid #333; padding-top: 10px; font-size: 18px; }
                .footer { margin-top: 40px; text-align: center; font-size: 12px; color: #666; }
                .payment-info { background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; }
                @media print { body { margin: 0; } }
            </style>
        </head>
        <body>';

        $html .= $this->generateHeader($order);
        $html .= $this->generateOrderItems($order);
        $html .= $this->generateTotals($order);
        $html .= $this->generatePaymentInfo($order);
        $html .= $this->generateFooter();

        $html .= '
        </body>
        </html>';

        return $html;
    }

    /**
     * Generate receipt header
     *
     * @param Order $order
     * @return string
     */
    private function generateHeader(Order $order)
    {
        return '
        <div class="header">
            <div class="company-name">SmartShopPH</div>
            <div class="company-info">
                Your Online Shopping Destination<br>
                Email: info@smartshephp.com | Phone: +1 (555) 123-4567<br>
                Website: www.smartshephp.com
            </div>
        </div>

        <div class="receipt-info">
            <div class="customer-info">
                <h3>Bill To:</h3>
                <strong>' . htmlspecialchars($order->user->name) . '</strong><br>
                ' . $this->formatCustomerAddress($order->user->profile) . '
            </div>
            <div class="receipt-details">
                <h3>Receipt Details</h3>
                <strong>Order Number:</strong> ' . $order->order_number . '<br>
                <strong>Order Date:</strong> ' . $order->created_at->format('F j, Y g:i A') . '<br>
                <strong>Payment Status:</strong> ' . ucfirst($order->payment_status) . '<br>
                <strong>Order Status:</strong> ' . ucfirst($order->status) . '
            </div>
        </div>';
    }

    /**
     * Generate customer address
     *
     * @param UserProfile|null $profile
     * @return string
     */
    private function formatCustomerAddress($profile)
    {
        if (!$profile) {
            return 'No address on file';
        }

        $address = '';
        if ($profile->address) $address .= htmlspecialchars($profile->address) . '<br>';
        if ($profile->city) $address .= htmlspecialchars($profile->city);
        if ($profile->state) $address .= ', ' . htmlspecialchars($profile->state);
        if ($profile->zip) $address .= ' ' . htmlspecialchars($profile->zip) . '<br>';
        if ($profile->country) $address .= htmlspecialchars($profile->country);

        return $address ?: 'No address on file';
    }

    /**
     * Generate order items table
     *
     * @param Order $order
     * @return string
     */
    private function generateOrderItems(Order $order)
    {
        $html = '
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($order->orderItems as $item) {
            $html .= '
                <tr>
                    <td>' . htmlspecialchars($item->product->name) . '</td>
                    <td class="text-center">' . $item->quantity . '</td>
                    <td class="text-right">₱' . number_format($item->price ?? 0, 2) . '</td>
                    <td class="text-right">₱' . number_format($item->quantity * ($item->price ?? 0), 2) . '</td>
                </tr>';
        }

        $html .= '
            </tbody>
        </table>';

        return $html;
    }

    /**
     * Generate totals section
     *
     * @param Order $order
     * @return string
     */
    private function generateTotals(Order $order)
    {
        return '
        <div class="total-section">
            <div class="total-row">
                <div class="total-label">Subtotal:</div>
                <div class="total-value">₱' . number_format($order->subtotal ?? 0, 2) . '</div>
            </div>
            <div class="total-row">
                <div class="total-label">Tax:</div>
                <div class="total-value">₱' . number_format($order->tax ?? 0, 2) . '</div>
            </div>
            <div class="total-row">
                <div class="total-label">Shipping:</div>
                <div class="total-value">₱' . number_format($order->shipping_cost ?? 0, 2) . '</div>
            </div>
            <div class="total-row grand-total">
                <div class="total-label">Grand Total:</div>
                <div class="total-value">₱' . number_format($order->total ?? 0, 2) . '</div>
            </div>
        </div>';
    }

    /**
     * Generate payment information
     *
     * @param Order $order
     * @return string
     */
    private function generatePaymentInfo(Order $order)
    {
        return '
        <div class="payment-info">
            <h3>Payment Information</h3>
            <strong>Payment Method:</strong> ' . ucfirst(str_replace('_', ' ', $order->payment_method)) . '<br>
            <strong>Payment Status:</strong> ' . ucfirst($order->payment_status) . '<br>
            <strong>Transaction ID:</strong> ' . ($order->transaction_id ?: 'N/A') . '
        </div>';
    }

    /**
     * Generate footer
     *
     * @return string
     */
    private function generateFooter()
    {
        return '
        <div class="footer">
            <p>Thank you for shopping with SmartShopPH!</p>
            <p>This is a computer-generated receipt. No signature is required.</p>
            <p>For any queries, please contact our customer service at info@smartshephp.com</p>
        </div>';
    }

    /**
     * Save receipt to file
     *
     * @param Order $order
     * @return string|null
     */
    public function saveReceiptToFile(Order $order)
    {
        $html = $this->generateReceiptHtml($order);
        
        $filename = 'receipts/order_' . $order->order_number . '_' . time() . '.html';
        $path = 'public/' . $filename;
        
        Storage::put($path, $html);
        
        return $filename;
    }

    /**
     * Generate PDF receipt (placeholder for future implementation)
     *
     * @param Order $order
     * @return string|null
     */
    public function generatePdfReceipt(Order $order)
    {
        // This would require a PDF library like DomPDF or wkhtmltopdf
        // For now, we'll return the HTML path
        return $this->saveReceiptToFile($order);
    }

    /**
     * Get receipt URL
     *
     * @param string $filename
     * @return string
     */
    public function getReceiptUrl($filename)
    {
        return asset($filename);
    }

    /**
     * Clean up old receipt files
     *
     * @param int $daysOld
     * @return void
     */
    public function cleanupOldReceipts($daysOld = 30)
    {
        $files = Storage::allFiles('public/receipts');
        $cutoffDate = now()->subDays($daysOld);
        
        foreach ($files as $file) {
            $lastModified = Storage::lastModified($file);
            if ($lastModified < $cutoffDate->timestamp) {
                Storage::delete($file);
            }
        }
    }
}