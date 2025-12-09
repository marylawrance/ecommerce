<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Services\SearchService;
use App\Services\ImageUploadService;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    
    protected $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    /**
     * Get the image service instance (lazy loading)
     */
    protected function getImageService()
    {
        return app(ImageUploadService::class);
    }

    public function index(Request $request)
    {
        $products = $this->searchService->searchProducts($request);
        $filterOptions = $this->searchService->getFilterOptions();

        return view('products.index', [
            'products' => $products,
            'categories' => $filterOptions['categories'],
            'priceRanges' => $filterOptions['price_ranges'],
            'sortOptions' => $filterOptions['sort_options']
        ]);
    }

    public function show($slug)
    {
        $product = Product::with('category', 'user')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Increment view count
        $product->incrementViews();

        // Get related products
        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    // Public product posting methods
    public function sell()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to sell products.');
        }
        
        $categories = Category::where('is_active', true)->get();
        return view('products.sell', compact('categories'));
    }

    public function storeForSale(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to sell products.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'sku' => ['nullable', 'string', 'max:50'],
        ]);

        try {
            $productData = [
                'name' => $request->name,
                'slug' => Str::slug($request->name) . '-' . time(),
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock,
                'category_id' => $request->category_id,
                'user_id' => Auth::id(),
                'sku' => $request->sku,
                'weight' => $request->weight,
                'is_active' => true, // Auto-activate user posted products
                'is_featured' => false,
            ];

            // Handle main image upload
            if ($request->hasFile('image')) {
                $productData['image'] = $this->getImageService()->uploadImage($request->file('image'), 'products');
            }

            // Handle additional images
            if ($request->hasFile('images')) {
                $images = $request->file('images');
                $uploadedImages = [];
                
                foreach ($images as $image) {
                    $uploadedImages[] = $this->getImageService()->uploadImage($image, 'products');
                }
                
                $productData['images'] = $uploadedImages;
            }

            $product = Product::create($productData);

            return redirect()->route('products.show', $product->slug)
                ->with('success', 'Your product has been posted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to post product: ' . $e->getMessage());
        }
    }

    public function myProducts()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to view your products.');
        }

        $products = Product::with('category', 'orderItems')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('products.my-products', compact('products'));
    }

    /**
     * Remove the specified resource from storage.
     */
    
    public function destroy($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to delete products.');
        }

        $product = Product::where('user_id', Auth::id())->findOrFail($id);
        
        // Check if product has any orders
        if ($product->orderItems()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete product with existing orders. Please contact support if you need to remove this product.');
        }
        
        // Delete associated images
        try {
            if ($product->image) {
                $this->getImageService()->deleteImage($product->image);
            }
            
            if ($product->images && is_array($product->images)) {
                $this->getImageService()->deleteMultipleImages($product->images);
            }
        } catch (\Exception $e) {
            Log::warning('Failed to delete product images: ' . $e->getMessage());
        }

        $product->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully!'
            ]);
        }

        return redirect()->route('products.my-products')
            ->with('success', 'Product deleted successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to edit products.');
        }

        $product = Product::where('user_id', Auth::id())->findOrFail($id);
        $categories = Category::where('is_active', true)->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to edit products.');
        }

        $product = Product::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'sku' => ['nullable', 'string', 'max:50'],
        ]);

        try {
            $updateData = [
                'name' => $request->name,
                'slug' => Str::slug($request->name) . '-' . time(),
                'description' => $request->description,
                'price' => $request->price,
                'stock' => $request->stock,
                'category_id' => $request->category_id,
                'sku' => $request->sku,
                'weight' => $request->weight,
                // Keep the product active and not featured by default
                'is_active' => true,
                'is_featured' => false,
            ];

            // Handle main image upload
            if ($request->hasFile('image')) {
                try {
                    $updateData['image'] = $this->getImageService()->uploadImage(
                        $request->file('image'), 
                        'products', 
                        $product->image
                    );
                } catch (\Exception $e) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Failed to upload main image: ' . $e->getMessage());
                }
            }

            // Handle additional images
            if ($request->hasFile('images')) {
                try {
                    $images = $request->file('images');
                    $existingImages = $product->images ?? [];
                    
                    $uploadedImages = $this->getImageService()->uploadMultipleImages(
                        $images, 
                        'products', 
                        $existingImages
                    );
                    
                    $updateData['images'] = $uploadedImages;
                } catch (\Exception $e) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Failed to upload additional images: ' . $e->getMessage());
                }
            }

            // Handle image removal
            if ($request->filled('remove_images')) {
                $imagesToRemove = $request->remove_images;
                $currentImages = $product->images ?? [];
                
                // Remove specified images
                $remainingImages = array_filter($currentImages, function($image) use ($imagesToRemove) {
                    return !in_array($image, $imagesToRemove);
                });
                
                // Delete removed images from storage
                foreach ($imagesToRemove as $imageToRemove) {
                    $this->getImageService()->deleteImage($imageToRemove);
                }
                
                $updateData['images'] = array_values($remainingImages);
            }

            $product->update($updateData);

            return redirect()->route('products.show', $product->slug)
                ->with('success', 'Product updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update product: ' . $e->getMessage());
        }
    }

    // Admin methods
    public function adminIndex(Request $request)
    {
        $query = Product::with('category', 'orderItems');

        // Search functionality for admin
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%")
                  ->orWhere('sku', 'like', "%{$searchTerm}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('is_active', $request->boolean('status'));
        }

        // Featured filter
        if ($request->filled('featured')) {
            $query->where('is_featured', $request->boolean('featured'));
        }

        // Add counts
        $query->withCount('orderItems as order_items_count');

        // Sort
        $query->orderBy('created_at', 'desc');

        $products = $query->paginate(15);
        $categories = Category::where('is_active', true)->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function adminShow($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    public function adminCreate()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function adminStore(StoreProductRequest $request)
    {

        $productData = [
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'sku' => $request->sku,
            'weight' => $request->weight,
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ];

        // Handle main image upload
        if ($request->hasFile('image')) {
            try {
                $productData['image'] = $this->getImageService()->uploadImage($request->file('image'), 'products');
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Failed to upload main image: ' . $e->getMessage());
            }
        }

        // Handle additional images
        if ($request->hasFile('images')) {
            try {
                $images = $request->file('images');
                $uploadedImages = [];
                
                foreach ($images as $image) {
                    $uploadedImages[] = $this->getImageService()->uploadImage($image, 'products');
                }
                
                $productData['images'] = $uploadedImages;
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Failed to upload additional images: ' . $e->getMessage());
            }
        }

        $product = Product::create($productData);

        return redirect()->route('admin.products.show', $product->id)
            ->with('success', 'Product created successfully!');
    }

    public function adminEdit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::where('is_active', true)->get();
        
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function adminUpdate(UpdateProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        $updateData = [
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'sku' => $request->sku,
            'weight' => $request->weight,
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ];

        // Handle main image upload
        if ($request->hasFile('image')) {
            try {
                $updateData['image'] = $this->getImageService()->uploadImage(
                    $request->file('image'), 
                    'products', 
                    $product->image
                );
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Failed to upload main image: ' . $e->getMessage());
            }
        }

        // Handle additional images
        if ($request->hasFile('images')) {
            try {
                $images = $request->file('images');
                $existingImages = $product->images ?? [];
                
                $uploadedImages = $this->getImageService()->uploadMultipleImages(
                    $images, 
                    'products', 
                    $existingImages
                );
                
                $updateData['images'] = $uploadedImages;
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Failed to upload additional images: ' . $e->getMessage());
            }
        }

        // Handle image removal
        if ($request->filled('remove_images')) {
            $imagesToRemove = $request->remove_images;
            $currentImages = $product->images ?? [];
            
            // Remove specified images
            $remainingImages = array_filter($currentImages, function($image) use ($imagesToRemove) {
                return !in_array($image, $imagesToRemove);
            });
            
            // Delete removed images from storage
            foreach ($imagesToRemove as $imageToRemove) {
                $this->getImageService()->deleteImage($imageToRemove);
            }
            
            $updateData['images'] = array_values($remainingImages);
        }

        $product->update($updateData);

        return redirect()->route('admin.products.show', $product->id)
            ->with('success', 'Product updated successfully!');
    }

    public function adminDestroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Delete associated images
        try {
            if ($product->image) {
                $this->getImageService()->deleteImage($product->image);
            }
            
            if ($product->images && is_array($product->images)) {
                $this->getImageService()->deleteMultipleImages($product->images);
            }
        } catch (\Exception $e) {
            Log::warning('Failed to delete product images: ' . $e->getMessage());
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }
}