<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('manage products');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $productId = $this->route('product');
        
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\s\-\.\&]+$/' // Allow letters, numbers, spaces, hyphens, dots, and ampersands
            ],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'unique:products,slug,' . $productId,
                'regex:/^[a-z0-9\-]+$/' // Only lowercase letters, numbers, and hyphens
            ],
            'description' => [
                'required',
                'string',
                'min:10',
                'max:5000',
                'not_regex:/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/' // Prevent XSS
            ],
            'price' => [
                'required',
                'numeric',
                'min:0.01',
                'max:999999.99'
            ],
            'stock' => [
                'required',
                'integer',
                'min:0',
                'max:999999'
            ],
            'category_id' => [
                'required',
                'exists:categories,id'
            ],
            'sku' => [
                'nullable',
                'string',
                'max:100',
                'unique:products,sku,' . $productId,
                'regex:/^[A-Za-z0-9\-_]+$/' // Letters, numbers, hyphens, underscores
            ],
            'weight' => [
                'nullable',
                'numeric',
                'min:0.001',
                'max:999.999'
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048', // 2MB
                'dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000'
            ],
            'images.*' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048', // 2MB each
                'dimensions:min_width=100,min_height=100,max_width=2000,max_height=2000'
            ],
            'remove_images' => [
                'nullable',
                'array',
                'max:10' // Max 10 images to remove at once
            ],
            'remove_images.*' => [
                'string'
            ],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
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
            'name.required' => 'Product name is required.',
            'name.max' => 'Product name must not exceed 255 characters.',
            'name.regex' => 'Product name contains invalid characters.',
            
            'slug.unique' => 'This product slug already exists.',
            'slug.regex' => 'Slug must contain only lowercase letters, numbers, and hyphens.',
            
            'description.required' => 'Product description is required.',
            'description.min' => 'Description must be at least 10 characters long.',
            'description.max' => 'Description must not exceed 5000 characters.',
            'description.not_regex' => 'Description contains invalid content.',
            
            'price.required' => 'Product price is required.',
            'price.numeric' => 'Price must be a valid number.',
            'price.min' => 'Price must be at least ₱0.01.',
            'price.max' => 'Price must not exceed ₱999,999.99.',
            
            'stock.required' => 'Stock quantity is required.',
            'stock.integer' => 'Stock must be a whole number.',
            'stock.min' => 'Stock cannot be negative.',
            'stock.max' => 'Stock cannot exceed 999,999 units.',
            
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category does not exist.',
            
            'sku.unique' => 'This SKU already exists.',
            'sku.regex' => 'SKU can only contain letters, numbers, hyphens, and underscores.',
            
            'weight.numeric' => 'Weight must be a valid number.',
            'weight.min' => 'Weight must be at least 0.001 kg.',
            'weight.max' => 'Weight cannot exceed 999.999 kg.',
            
            'image.image' => 'Main image must be an image file.',
            'image.mimes' => 'Main image must be a file of type: jpeg, png, jpg, gif, webp.',
            'image.max' => 'Main image must not be larger than 2MB.',
            'image.dimensions' => 'Main image must be between 100x100 and 2000x2000 pixels.',
            
            'images.*.image' => 'Each gallery image must be an image file.',
            'images.*.mimes' => 'Each gallery image must be a file of type: jpeg, png, jpg, gif, webp.',
            'images.*.max' => 'Each gallery image must not be larger than 2MB.',
            'images.*.dimensions' => 'Each gallery image must be between 100x100 and 2000x2000 pixels.',
            
            'remove_images.array' => 'Invalid image removal data.',
            'remove_images.max' => 'Cannot remove more than 10 images at once.',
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
            'name' => 'product name',
            'slug' => 'URL slug',
            'description' => 'product description',
            'price' => 'product price',
            'stock' => 'stock quantity',
            'category_id' => 'category',
            'sku' => 'SKU',
            'weight' => 'product weight',
            'image' => 'main image',
            'images.*' => 'gallery image',
            'remove_images.*' => 'image to remove',
            'is_active' => 'active status',
            'is_featured' => 'featured status',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Generate slug from name if not provided
        if (!$this->slug && $this->name) {
            $this->merge([
                'slug' => Str::slug($this->name)
            ]);
        }

        // Ensure numeric values are properly formatted
        if ($this->price) {
            $this->merge([
                'price' => number_format((float) $this->price, 2, '.', '')
            ]);
        }

        if ($this->weight) {
            $this->merge([
                'weight' => number_format((float) $this->weight, 3, '.', '')
            ]);
        }

        if ($this->stock) {
            $this->merge([
                'stock' => (int) $this->stock
            ]);
        }
    }
}