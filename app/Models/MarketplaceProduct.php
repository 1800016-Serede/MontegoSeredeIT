<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MarketplaceProduct extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'category',
        'price', 'original_price', 'image_url', 'badge',
        'rating', 'review_count', 'is_featured', 'is_flash_deal',
        'is_best_seller', 'is_active', 'stock', 'sort_order',
    ];

    protected $casts = [
        'is_featured'   => 'boolean',
        'is_flash_deal' => 'boolean',
        'is_best_seller'=> 'boolean',
        'is_active'     => 'boolean',
    ];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name) . '-' . Str::random(4);
            }
        });
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if ($this->original_price && $this->original_price > $this->price) {
            return round((1 - $this->price / $this->original_price) * 100);
        }
        return null;
    }

    public function getImageAttribute(): string
    {
        return $this->image_url ?: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&q=70';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCategory($query, string $cat)
    {
        return $query->where('category', $cat);
    }
}
