<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MontegMeal extends Model
{
    use HasFactory;

    protected $table = 'montego_meals';

    protected $fillable = [
        'name',
        'category',
        'price',
        'delivery_price',
        'delivery_minutes',
        'restaurant',
        'description',
        'image_url',
        'cuisine_tag',
        'customization_groups',
        'available',
        'featured',
        'most_loved',
        'today_offer',
        'is_new',
        'firebase_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'available' => 'boolean',
        'featured' => 'boolean',
        'most_loved' => 'boolean',
        'today_offer' => 'boolean',
        'is_new' => 'boolean',
        'customization_groups' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function scopeAvailable($query)
    {
        return $query->where('available', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
