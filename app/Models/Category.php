<?php

namespace App\Models;

use App\ImagePath;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'image', 'status', 'parent_id', 'sort_order',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function getImageUrlAttribute(): string
    {
        return ImagePath::resolve($this->image, $this->image_fallback_url);
    }

    public function getImageFallbackUrlAttribute(): string
    {
        return ImagePath::placeholder($this->name ?: 'Category', '400x400', 'DBEAFE', '1D4ED8');
    }
}
