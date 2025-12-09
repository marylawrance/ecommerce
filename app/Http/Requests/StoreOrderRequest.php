<?php

namespace App\HttpRequests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && ($this->user()->can('manage orders') || $this->user()->id === $this->user_id);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'exists:users,id'
            ],
            'items' => [
                'required',
                'array',
                'min:1'
            ],
            'items.*.product_id' => [
                'required',
                'exists:products,id',
                function ($attribute, $value, $fail) {
                    // Check if product is active
                    $product = \App\Models\Product::find($value);
                    if (!$product || !$product->is_active) {
                        $fail('Selected product is not available.');
                    }
                }
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) {
                    // Check stock availability
                    $productId = $this->input(str_replace('.quantity', '.product_id', $attribute));
                    $product = \App\Models\Product::find($productId);
                    if ($product && $product->stock < $value) {
                        $fail("Insufficient stock for product '{$product->name}'. Available: {$product->stock}");
                    }
                }
            ],
            'payment_method' => [
                'required',
                'string',
                'in:paypal,cash_on_delivery,stripe'
            ],
            'payment_status' => [
                'nullable',
                'string',
                'in:pending,paid,failed,refunded'
            ],
            'status' => [
                'nullable',
                'string',
                'in:pending,processing,completed,cancelled,refunded'
            ],
            'shipping_address' => [
                'required',
                'array'
            ],
            'shipping_address.first_name' => [
                'required',
                'string',
                'max:255'
            ],
            'shipping_address.last_name' => [
                'required',
                'string',
                'max:255'
            ],
            'shipping_address.email' => [
                'required',
                'email',
                'max:255'
            ],
            'shipping_address.phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[\+]?[1-9][\d]{0,15}$/'
            ],
            'shipping_address.address' => [
                'required',
                'string',
                'max:500'
            ],
            'shipping_address.city' => [
                'required',
                'string',
                'max:100'
            ],
            'shipping_address.state' => [
                'nullable',
                'string',
                'max:100'
            ],
            'shipping_address.zip' => [
                'required',
                'string',
                'max:20'
            ],
            'shipping_address.country' => [
                'required',
                'string',
                'max:100'
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'User ID is required.',
            'user_id.exists' => 'Selected user does not exist.',
            
            'items.required' => 'Order must contain at least one item.',
            'items.min' => 'Order must contain at least one item.',
            
            'items.*.product_id.required' => 'Product ID is required for each item.',
            'items.*.product_id.exists' => 'Selected product does not exist.',
            
            'items.*.quantity.required' => 'Quantity is required for each item.',
            'items.*.quantity.integer' => 'Quantity must be a whole number.',
            'items.*.quantity.min' => 'Quantity must be at least 1.',
            
            'payment_method.required' => 'Payment method is required.',
            'payment_method.in' => 'Invalid payment method selected.',
            
            'payment_status.in' => 'Invalid payment status.',
            'status.in' => 'Invalid order status.',
            
            'shipping_address.required' => 'Shipping address is required.',
            'shipping_address.first_name.required' => 'First name is required.',
            'shipping_address.last_name.required' => 'Last name is required.',
            'shipping_address.email.required' => 'Email address is required.',
            'shipping_address.email.email' => 'Please provide a valid email address.',
            'shipping_address.phone.regex' => 'Please provide a valid phone number.',
            'shipping_address.address.required' => 'Street address is required.',
            'shipping_address.city.required' => 'Municipal is required.',
            'shipping_address.zip.required' => 'ZIP/Postal code is required.',
            'shipping_address.country.required' => 'Country is required.',
            
            'notes.max' => 'Order notes must not exceed 1000 characters.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'customer',
            'items' => 'order items',
            'items.*.product_id' => 'product',
            'items.*.quantity' => 'quantity',
            'payment_method' => 'payment method',
            'payment_status' => 'payment status',
            'status' => 'order status',
            'shipping_address' => 'shipping address',
            'shipping_address.first_name' => 'first name',
            'shipping_address.last_name' => 'last name',
            'shipping_address.email' => 'email address',
            'shipping_address.phone' => 'phone number',
            'shipping_address.address' => 'street address',
            'shipping_address.city' => 'municipal',
            'shipping_address.state' => 'state/province',
            'shipping_address.zip' => 'ZIP/postal code',
            'shipping_address.country' => 'country',
            'notes' => 'order notes',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Set default values
        $this->merge([
            'payment_status' => $this->payment_status ?? 'pending',
            'status' => $this->status ?? 'pending',
        ]);
    }
}