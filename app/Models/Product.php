<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'images',
        'category_id',
        'user_id',
        'is_active',
        'is_featured',
        'views',
        'weight',
        'sku'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'weight' => 'decimal:2',
        'images' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function incrementViews(): void
    {
        $this->increment('views');
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price ?? 0, 2);
    }

    public function getMainImageAttribute(): ?string
    {
        return $this->image ?: ($this->images ? $this->images[0] : null);
    }

    /**
     * Get the main image URL
     */
    public function getMainImageUrlAttribute(): ?string
    {
        $imagePath = $this->main_image;
        return $imagePath ? asset('storage/' . $imagePath) : null;
    }

    /**
     * Get thumbnail image URL
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        $imagePath = $this->main_image;
        return $imagePath ? asset('storage/' . $imagePath) : null;
    }

    /**
     * Get all image URLs
     */
    public function getImageUrlsAttribute(): array
    {
        $urls = [];
        
        // Add main image
        if ($this->image) {
            $urls[] = asset('storage/' . $this->image);
        }
        
        // Add gallery images
        if ($this->images && is_array($this->images)) {
            foreach ($this->images as $image) {
                $urls[] = asset('storage/' . $image);
            }
        }
        
        return $urls;
    }

    /**
     * Get image count
     */
    public function getImageCountAttribute(): int
    {
        $count = 0;
        
        if ($this->image) {
            $count++;
        }
        
        if ($this->images && is_array($this->images)) {
            $count += count($this->images);
        }
        
        return $count;
    }

    /**
     * Check if product has images
     */
    public function hasImages(): bool
    {
        return $this->image_count > 0;
    }
}