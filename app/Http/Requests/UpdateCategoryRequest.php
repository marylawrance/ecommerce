<?php

namespace App\HttpRequests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('manage categories');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $categoryId = $this->route('category');
        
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
                'unique:categories,slug,' . $categoryId,
                'regex:/^[a-z0-9\-]+$/' // Only lowercase letters, numbers, and hyphens
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
                'not_regex:/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/' // Prevent XSS
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:2048', // 2MB
                'dimensions:min_width=50,min_height=50,max_width=1000,max_height=1000'
            ],
            'is_active' => ['boolean'],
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
            'name.required' => 'Category name is required.',
            'name.max' => 'Category name must not exceed 255 characters.',
            'name.regex' => 'Category name contains invalid characters.',
            
            'slug.unique' => 'This category slug already exists.',
            'slug.regex' => 'Slug must contain only lowercase letters, numbers, and hyphens.',
            
            'description.max' => 'Description must not exceed 1000 characters.',
            'description.not_regex' => 'Description contains invalid content.',
            
            'image.image' => 'Category image must be an image file.',
            'image.mimes' => 'Category image must be a file of type: jpeg, png, jpg, gif, webp.',
            'image.max' => 'Category image must not be larger than 2MB.',
            'image.dimensions' => 'Category image must be between 50x50 and 1000x1000 pixels.',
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
            'name' => 'category name',
            'slug' => 'URL slug',
            'description' => 'category description',
            'image' => 'category image',
            'is_active' => 'active status',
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
    }
}