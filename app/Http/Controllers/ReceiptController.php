<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\ReceiptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReceiptController extends Controller
{
    protected $receiptService;

    public function __construct(ReceiptService $receiptService)
    {
        $this->receiptService = $receiptService;
    }

    /**
     * Check if user is admin
     *
     * @return bool
     */
    private function isAdmin()
    {
        return Auth::user() && Auth::user()->email === 'admin@smartshephp.com';
    }

    /**
     * Display order receipt
     *
     * @param string $orderId
     * @return \Illuminate\View\View
     */
    public function show($orderId)
    {
        $order = Order::with(['user.profile', 'orderItems.product'])
            ->where('id', $orderId)
            ->firstOrFail();

        // Check if user owns this order or is admin
        if ($order->user_id !== Auth::id() && !$this->isAdmin()) {
            abort(403, 'Unauthorized access to this order.');
        }

        return view('orders.receipt', compact('order'));
    }

    /**
     * Generate and download receipt
     *
     * @param string $orderId
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function download($orderId)
    {
        $order = Order::with(['user.profile', 'orderItems.product'])
            ->where('id', $orderId)
            ->firstOrFail();

        // Check if user owns this order or is admin
        if ($order->user_id !== Auth::id() && !$this->isAdmin()) {
            abort(403, 'Unauthorized access to this order.');
        }

        // Generate receipt HTML
        $receiptHtml = $this->receiptService->generateReceiptHtml($order);
        
        // Create filename
        $filename = 'receipt_order_' . $order->order_number . '_' . date('Y-m-d') . '.html';
        
        // Return HTML as download
        return response($receiptHtml)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Print receipt
     *
     * @param string $orderId
     * @return \Illuminate\View\View
     */
    public function print($orderId)
    {
        $order = Order::with(['user.profile', 'orderItems.product'])
            ->where('id', $orderId)
            ->firstOrFail();

        // Check if user owns this order or is admin
        if ($order->user_id !== Auth::id() && !$this->isAdmin()) {
            abort(403, 'Unauthorized access to this order.');
        }

        return view('orders.print-receipt', compact('order'));
    }

    /**
     * Generate PDF receipt (placeholder for future implementation)
     *
     * @param string $orderId
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function pdf($orderId)
    {
        $order = Order::with(['user.profile', 'orderItems.product'])
            ->where('id', $orderId)
            ->firstOrFail();

        // Check if user owns this order or is admin
        if ($order->user_id !== Auth::id() && !$this->isAdmin()) {
            abort(403, 'Unauthorized access to this order.');
        }

        // Generate PDF receipt (requires additional PDF library)
        $filename = $this->receiptService->generatePdfReceipt($order);
        
        if ($filename) {
            return response()->download(storage_path('app/public/' . $filename));
        }

        return back()->with('error', 'PDF generation is not available. Please use the HTML receipt instead.');
    }

    /**
     * Email receipt to customer
     *
     * @param string $orderId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function email($orderId)
    {
        $order = Order::with(['user.profile', 'orderItems.product'])
            ->where('id', $orderId)
            ->firstOrFail();

        // Check if user owns this order or is admin
        if ($order->user_id !== Auth::id() && !$this->isAdmin()) {
            abort(403, 'Unauthorized access to this order.');
        }

        // Generate receipt HTML
        $receiptHtml = $this->receiptService->generateReceiptHtml($order);
        
        // TODO: Send email with receipt attachment
        // This would require implementing email functionality with PDF attachment
        
        return back()->with('info', 'Email receipt functionality will be implemented soon.');
    }

    /**
     * Get receipt as JSON (for API usage)
     *
     * @param string $orderId
     * @return \Illuminate\Http\JsonResponse
     */
    public function json($orderId)
    {
        $order = Order::with(['user.profile', 'orderItems.product'])
            ->where('id', $orderId)
            ->firstOrFail();

        // Check if user owns this order or is admin
        if ($order->user_id !== Auth::id() && !$this->isAdmin()) {
            abort(403, 'Unauthorized access to this order.');
        }

        return response()->json([
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'total' => $order->total,
                'created_at' => $order->created_at,
                'customer' => [
                    'name' => $order->user->name,
                    'email' => $order->user->email,
                    'address' => $this->formatCustomerAddress($order->user->profile),
                ],
                'items' => $order->orderItems->map(function ($item) {
                    return [
                        'name' => $item->product->name,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'total' => $item->quantity * $item->price,
                    ];
                }),
                'totals' => [
                    'subtotal' => $order->subtotal,
                    'tax' => $order->tax,
                    'shipping' => $order->shipping_cost,
                    'grand_total' => $order->total,
                ],
            ],
        ]);
    }

    /**
     * Format customer address
     *
     * @param $profile
     * @return string
     */
    private function formatCustomerAddress($profile)
    {
        if (!$profile) {
            return 'No address on file';
        }

        $address = [];
        if ($profile->address) $address[] = $profile->address;
        if ($profile->city) $address[] = $profile->city;
        if ($profile->state) $address[] = $profile->state;
        if ($profile->zip) $address[] = $profile->zip;
        if ($profile->country) $address[] = $profile->country;

        return implode(', ', $address) ?: 'No address on file';
    }
}