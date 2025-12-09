<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        $products = [
            // Electronics
            [
                'name' => 'iPhone 15 Pro',
                'description' => 'Latest iPhone with titanium design and advanced camera system',
                'price' => 999.99,
                'stock' => 50,
                'category_id' => $categories->where('name', 'Electronics')->first()->id,
                'sku' => 'IPH15PRO001'
            ],
            [
                'name' => 'MacBook Air M2',
                'description' => 'Ultra-thin laptop with Apple M2 chip and 18-hour battery life',
                'price' => 1199.99,
                'stock' => 25,
                'category_id' => $categories->where('name', 'Electronics')->first()->id,
                'sku' => 'MBA-M2-001'
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Industry-leading noise canceling wireless headphones',
                'price' => 349.99,
                'stock' => 100,
                'category_id' => $categories->where('name', 'Electronics')->first()->id,
                'sku' => 'SONY-WH1000XM5'
            ],

            // Clothing
            [
                'name' => 'Classic White T-Shirt',
                'description' => 'Comfortable cotton t-shirt, perfect for everyday wear',
                'price' => 24.99,
                'stock' => 200,
                'category_id' => $categories->where('name', 'Clothing')->first()->id,
                'sku' => 'TEE-WHT-001'
            ],
            [
                'name' => 'Designer Jeans',
                'description' => 'Premium denim jeans with modern fit',
                'price' => 89.99,
                'stock' => 75,
                'category_id' => $categories->where('name', 'Clothing')->first()->id,
                'sku' => 'JEANS-DES-001'
            ],

            // Books
            [
                'name' => 'The Laravel Book',
                'description' => 'Complete guide to Laravel framework development',
                'price' => 49.99,
                'stock' => 150,
                'category_id' => $categories->where('name', 'Books')->first()->id,
                'sku' => 'BOOK-LARAVEL'
            ],
            [
                'name' => 'Clean Code',
                'description' => 'A handbook of agile software craftsmanship',
                'price' => 39.99,
                'stock' => 100,
                'category_id' => $categories->where('name', 'Books')->first()->id,
                'sku' => 'BOOK-CLEANCOD'
            ],





            // Home & Garden
            [
                'name' => 'LED Desk Lamp',
                'description' => 'Adjustable LED desk lamp with USB charging port',
                'price' => 34.99,
                'stock' => 80,
                'category_id' => $categories->where('name', 'Home & Garden')->first()->id,
                'sku' => 'LAMP-LED-DESK'
            ],
            [
                'name' => 'Garden Tool Set',
                'description' => 'Complete 8-piece garden tool set with carrying case',
                'price' => 59.99,
                'stock' => 40,
                'category_id' => $categories->where('name', 'Home & Garden')->first()->id,
                'sku' => 'GARDEN-TOOLSET'
            ],

            // Sports & Outdoors
            [
                'name' => 'Yoga Mat',
                'description' => 'Non-slip yoga mat with carrying strap',
                'price' => 29.99,
                'stock' => 60,
                'category_id' => $categories->where('name', 'Sports & Outdoors')->first()->id,
                'sku' => 'YOGA-MAT-001'
            ],
            [
                'name' => 'Camping Tent',
                'description' => '4-person waterproof camping tent',
                'price' => 149.99,
                'stock' => 30,
                'category_id' => $categories->where('name', 'Sports & Outdoors')->first()->id,
                'sku' => 'TENT-4PERSON'
            ],

            // Beauty & Health
            [
                'name' => 'Vitamin C Serum',
                'description' => 'Anti-aging vitamin C facial serum',
                'price' => 34.99,
                'stock' => 120,
                'category_id' => $categories->where('name', 'Beauty & Health')->first()->id,
                'sku' => 'VITC-SERUM'
            ],
            [
                'name' => 'Protein Powder',
                'description' => 'Whey protein powder, chocolate flavor',
                'price' => 49.99,
                'stock' => 90,
                'category_id' => $categories->where('name', 'Beauty & Health')->first()->id,
                'sku' => 'PROTEIN-WHEY'
            ]
        ];

        foreach ($products as $product) {
            Product::create([
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'description' => $product['description'],
                'price' => $product['price'],
                'stock' => $product['stock'],
                'category_id' => $product['category_id'],
                'sku' => $product['sku'],
                'is_active' => true,
                'is_featured' => true
            ]);
        }
    }
}