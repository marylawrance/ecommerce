<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchService
{
    /**
     * Search and filter products
     */
    public function searchProducts(Request $request)
    {
        $query = Product::with('category')
            ->where('is_active', true);

        // Text search
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%")
                  ->orWhereHas('category', function ($categoryQuery) use ($searchTerm) {
                      $categoryQuery->where('name', 'like', "%{$searchTerm}%");
                  });
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Price range filter
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Featured filter
        if ($request->filled('featured')) {
            $query->where('is_featured', $request->boolean('featured'));
        }

        // Stock filter
        if ($request->filled('in_stock')) {
            $query->where('stock', '>', 0);
        }

        // Sort options
        $sortBy = $request->get('sort', 'name');
        $sortOrder = $request->get('order', 'asc');

        switch ($sortBy) {
            case 'price':
                $query->orderBy('price', $sortOrder);
                break;
            case 'created':
                $query->orderBy('created_at', $sortOrder);
                break;
            case 'views':
                $query->orderBy('views', $sortOrder);
                break;
            case 'popular':
                $query->orderBy('views', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'name':
            default:
                $query->orderBy('name', $sortOrder);
                break;
        }

        return $query->paginate(12)->withQueryString();
    }

    /**
     * Get popular search terms (for autocomplete)
     */
    public function getPopularSearchTerms($limit = 10)
    {
        // This would typically come from a search logs table
        // For now, return some sample popular terms
        return [
            'laptop', 'phone', 'headphones', 'keyboard', 'mouse',
            'tablet', 'camera', 'watch', 'speaker', 'charger'
        ];
    }

    /**
     * Get search suggestions
     */
    public function getSearchSuggestions($term, $limit = 5)
    {
        if (strlen($term) < 2) {
            return collect();
        }

        return Product::where('is_active', true)
            ->where('name', 'like', "%{$term}%")
            ->select('id', 'name', 'slug', 'price')
            ->limit($limit)
            ->get();
    }

    /**
     * Get filter options for the search form
     */
    public function getFilterOptions()
    {
        return [
            'categories' => \App\Models\Category::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']),
            'price_ranges' => [
                ['label' => 'Under ₱25', 'min' => 0, 'max' => 25],
                ['label' => '₱25 to ₱50', 'min' => 25, 'max' => 50],
                ['label' => '₱50 to ₱100', 'min' => 50, 'max' => 100],
                ['label' => '₱100 to ₱250', 'min' => 100, 'max' => 250],
                ['label' => '₱250 to ₱500', 'min' => 250, 'max' => 500],
                ['label' => 'Over ₱500', 'min' => 500, 'max' => null],
            ],
            'sort_options' => [
                'name-asc' => 'Name (A-Z)',
                'name-desc' => 'Name (Z-A)',
                'price-asc' => 'Price (Low to High)',
                'price-desc' => 'Price (High to Low)',
                'newest' => 'Newest First',
                'popular' => 'Most Popular',
                'created-asc' => 'Oldest First',
            ]
        ];
    }
}
