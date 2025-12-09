<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        $user = Auth::user();
        $profile = $user->profile;

        return view('checkout.index', compact('cartItems', 'total', 'user', 'profile'));
    }

    public function store(Request $request)
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        // Validate cart items and stock
        foreach ($cartItems as $item) {
            if ($item->product->stock < $item->quantity) {
                return back()->with('error', 
                    "Insufficient stock for {$item->product->name}. Available: {$item->product->stock}");
            }
        }

        $request->validate([
            'billing_name' => 'required|string|max:255',
            'billing_email' => 'required|string|email|max:255',
            'billing_phone' => 'required|string|max:20',
            'billing_address' => 'required|string',
            'billing_city' => 'required|string|max:100',
            'billing_province' => 'required|string|max:100',
            'billing_zip' => 'required|string|max:20',
            'payment_method' => 'required|in:paypal,cash_on_delivery',
        ]);

        // Validate shipping fields only if not same as billing
        if (!$request->has('same_as_billing')) {
            $request->validate([
                'shipping_name' => 'required|string|max:255',
                'shipping_address' => 'required|string',
            ]);
        }

        try {
            DB::beginTransaction();

            // Calculate totals
            $subtotal = $cartItems->sum(function ($item) {
                return $item->quantity * $item->price;
            });
            
            $tax = $subtotal * 0.10; // 10% tax
            $shipping = 0; // Free shipping for now
            $total = $subtotal + $tax + $shipping;

            // Handle shipping address (use billing if same as billing)
            $shippingName = $request->shipping_name ?: $request->billing_name;
            $shippingAddress = $request->shipping_address ?: $request->billing_address;
            $shippingCity = $request->billing_city;
            $shippingState = $request->billing_province;
            $shippingZip = $request->billing_zip;

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping' => $shipping,
                'total' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'billing_name' => $request->billing_name,
                'billing_email' => $request->billing_email,
                'billing_phone' => $request->billing_phone,
                'billing_address' => $request->billing_address,
                'billing_city' => $request->billing_city,
                'billing_state' => $request->billing_province,
                'billing_zip' => $request->billing_zip,
                'billing_country' => 'Philippines', // Default country
                'shipping_name' => $shippingName,
                'shipping_address' => $shippingAddress,
                'shipping_city' => $shippingCity,
                'shipping_state' => $shippingState,
                'shipping_zip' => $shippingZip,
                'shipping_country' => 'Philippines', // Default country
            ]);

            // Create order items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                    'total' => $cartItem->quantity * $cartItem->price,
                ]);

                // Update product stock
                $cartItem->product->decrement('stock', $cartItem->quantity);
            }

            // Clear cart
            CartItem::where('user_id', Auth::id())->delete();

            DB::commit();

            if ($request->payment_method === 'paypal') {
                // Redirect to PayPal payment
                return redirect()->route('payment.process', $order->id);
            } else {
                // Cash on delivery
                return redirect()->route('orders.show', $order->id)
                    ->with('success', 'Order placed successfully! You will pay on delivery.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process order. Please try again.');
        }
    }

    public function payment($orderId)
    {
        $order = Order::with('orderItems.product')
            ->where('user_id', Auth::id())
            ->findOrFail($orderId);

        if ($order->payment_status !== 'pending') {
            return redirect()->route('orders.show', $order->id)
                ->with('error', 'Payment already processed for this order.');
        }

        return view('checkout.payment', compact('order'));
    }
}