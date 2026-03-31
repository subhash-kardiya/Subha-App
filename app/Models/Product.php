<?php

namespace App\Models;

use App\ImagePath;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'short_description', 'description', 'category_id',
        'brand', 'price', 'compare_price', 'sku', 'stock', 'image',
        'images', 'is_featured', 'is_trending', 'status', 'views',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'images' => 'array',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'status' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function getDiscountPercentAttribute(): ?float
    {
        if ($this->compare_price && $this->compare_price > $this->price) {
            return round((($this->compare_price - $this->price) / $this->compare_price) * 100, 2);
        }
        return null;
    }

    public function getImageUrlAttribute(): string
    {
        return ImagePath::resolve($this->image, $this->image_fallback_url);
    }

    public function getImageFallbackUrlAttribute(): string
    {
        return ImagePath::placeholder($this->name ?: 'Product Image');
    }
}
