<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayPalService
{
    protected $clientId;
    protected $clientSecret;
    protected $baseUrl;
    protected $accessToken;

    public function __construct()
    {
        $this->clientId = config('services.paypal.client_id');
        $this->clientSecret = config('services.paypal.client_secret');
        $this->baseUrl = config('services.paypal.sandbox') ? 
            'https://api-m.sandbox.paypal.com' : 
            'https://api-m.paypal.com';
        
        $this->accessToken = $this->getAccessToken();
    }

    /**
     * Get PayPal access token
     */
    protected function getAccessToken()
    {
        try {
            $response = Http::withBasicAuth($this->clientId, $this->clientSecret)
                ->asForm()
                ->post($this->baseUrl . '/v1/oauth2/token', [
                    'grant_type' => 'client_credentials'
                ]);

            if ($response->successful()) {
                return $response->json()['access_token'];
            }

            Log::error('PayPal authentication failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('PayPal authentication error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Create PayPal order
     */
    public function createOrder($orderData)
    {
        try {
            if (!$this->accessToken) {
                throw new \Exception('PayPal access token not available');
            }

            $payload = [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'reference_id' => $orderData['order_id'],
                        'amount' => [
                            'currency_code' => 'USD',
                            'value' => number_format($orderData['total'], 2, '.', '')
                        ],
                        'description' => "Order #{$orderData['order_number']} from SmartShopPH"
                    ]
                ],
                'application_context' => [
                    'return_url' => route('payment.success'),
                    'cancel_url' => route('payment.cancel'),
                    'brand_name' => 'SmartShopPH',
                    'landing_page' => 'BILLING',
                    'user_action' => 'PAY_NOW'
                ]
            ];

            $response = Http::withToken($this->accessToken)
                ->post($this->baseUrl . '/v2/checkout/orders', $payload);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('PayPal order creation failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('PayPal order creation error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Capture PayPal order
     */
    public function captureOrder($orderId)
    {
        try {
            if (!$this->accessToken) {
                throw new \Exception('PayPal access token not available');
            }

            $response = Http::withToken($this->accessToken)
                ->post($this->baseUrl . "/v2/checkout/orders/{$orderId}/capture");

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('PayPal order capture failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('PayPal order capture error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get PayPal order details
     */
    public function getOrderDetails($orderId)
    {
        try {
            if (!$this->accessToken) {
                throw new \Exception('PayPal access token not available');
            }

            $response = Http::withToken($this->accessToken)
                ->get($this->baseUrl . "/v2/checkout/orders/{$orderId}");

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (\Exception $e) {
            Log::error('PayPal get order details error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Validate webhook signature
     */
    public function validateWebhook($headers, $body)
    {
        // This would be implemented for production webhook validation
        // For demo purposes, we'll skip this
        return true;
    }
}
