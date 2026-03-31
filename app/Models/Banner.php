<?php

namespace App\Models;

use App\ImagePath;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'image', 'link', 'status', 'sort_order',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function getImageUrlAttribute(): string
    {
        return ImagePath::resolve($this->image, $this->image_fallback_url);
    }

    public function getImageFallbackUrlAttribute(): string
    {
        return ImagePath::placeholder($this->title ?: 'Banner', '1200x400', '312E81', 'FFFFFF');
    }
}
