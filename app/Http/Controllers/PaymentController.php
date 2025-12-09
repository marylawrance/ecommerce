<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $payPalService;

    public function __construct(PayPalService $payPalService)
    {
        $this->payPalService = $payPalService;
    }

    public function processPayPalPayment(Request $request, $orderId)
    {
        $order = Order::with('orderItems.product')
            ->where('user_id', Auth::id())
            ->findOrFail($orderId);

        if ($order->payment_status !== 'pending') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Payment already processed for this order.');
        }

        try {
            // Check if this is a PayPal approval response
            if ($request->has('token') && $request->token) {
                return $this->handlePayPalReturn($request, $order);
            }

            // Create PayPal order
            $orderData = [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'total' => $order->total
            ];

            $paypalOrder = $this->payPalService->createOrder($orderData);

            if ($paypalOrder && isset($paypalOrder['id'])) {
                // Find the approval URL
                $approvalUrl = null;
                foreach ($paypalOrder['links'] as $link) {
                    if ($link['rel'] === 'approve') {
                        $approvalUrl = $link['href'];
                        break;
                    }
                }

                if ($approvalUrl) {
                    // Store PayPal order ID in session for later verification
                    session(['paypal_order_id' => $paypalOrder['id']]);
                    session(['local_order_id' => $order->id]);

                    return redirect()->away($approvalUrl);
                }
            }

            // Fallback to demo mode if PayPal integration fails
            return $this->processDemoPayment($order);

        } catch (\Exception $e) {
            Log::error('PayPal payment processing failed: ' . $e->getMessage());
            
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Payment processing failed. Please try again.');
        }
    }

    protected function handlePayPalReturn(Request $request, Order $order)
    {
        try {
            $paypalOrderId = session('paypal_order_id');
            $localOrderId = session('local_order_id');

            if (!$paypalOrderId || $localOrderId != $order->id) {
                throw new \Exception('Invalid PayPal session data');
            }

            // Capture the PayPal payment
            $captureResult = $this->payPalService->captureOrder($paypalOrderId);

            if ($captureResult && $captureResult['status'] === 'COMPLETED') {
                // Payment successful
                $order->update([
                    'payment_status' => 'paid',
                    'payment_id' => $paypalOrderId,
                    'status' => 'processing'
                ]);

                // Clear session
                session()->forget(['paypal_order_id', 'local_order_id']);

                return redirect()->route('orders.show', $order->id)
                    ->with('success', 'Payment processed successfully! Order is now being processed.');
            } else {
                throw new \Exception('PayPal payment capture failed');
            }

        } catch (\Exception $e) {
            Log::error('PayPal payment capture failed: ' . $e->getMessage());
            
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Payment processing failed. Please try again.');
        }
    }

    protected function processDemoPayment(Order $order)
    {
        // For demo purposes when PayPal is not configured
        $paymentId = 'DEMO-' . uniqid();
        
        $order->update([
            'payment_status' => 'paid',
            'payment_id' => $paymentId,
            'status' => 'processing'
        ]);

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Demo payment processed successfully! Order is now being processed.');
    }

    public function processCashOnDelivery(Request $request, $orderId)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        if ($order->payment_status !== 'pending') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Order already processed.');
        }

        $order->update([
            'payment_status' => 'pending',
            'status' => 'processing'
        ]);

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order confirmed! You will pay on delivery.');
    }

    public function cancelPayment($orderId)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Cannot cancel a paid order.');
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order cancelled successfully.');
    }

    public function paymentSuccess(Request $request)
    {
        // This route is used as return URL for PayPal
        $token = $request->get('token');
        
        if ($token) {
            $localOrderId = session('local_order_id');
            if ($localOrderId) {
                $order = Order::find($localOrderId);
                if ($order) {
                    return $this->handlePayPalReturn($request, $order);
                }
            }
        }

        return redirect()->route('home')->with('error', 'Payment verification failed.');
    }

    public function paymentCancel(Request $request)
    {
        // Clear PayPal session data
        session()->forget(['paypal_order_id', 'local_order_id']);
        
        $localOrderId = session('local_order_id');
        if ($localOrderId) {
            $order = Order::find($localOrderId);
            if ($order && $order->payment_status === 'pending') {
                return redirect()->route('orders.show', $order->id)
                    ->with('info', 'Payment was cancelled. You can try again or choose a different payment method.');
            }
        }

        return redirect()->route('cart.index')->with('info', 'Payment was cancelled.');
    }
}