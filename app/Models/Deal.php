<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Deal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'destination',
        'country',
        'from_location',
        'from_code',
        'to_code',
        'geolocation_region',
        'origin_country',
        'dest_country',
        'viator_destination_id',
        'viator_image_url',
        'price',
        'cached_price',
        'cached_currency',
        'last_price_check',
        'price_fetch_failed',
        'currency',
        'image',
        'url',
        'is_active',
        'is_featured',
        'is_global_featured',
        'display_order',
        'description',
        'start_date',
        'end_date',
        'provider',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_global_featured' => 'boolean',
        'price_fetch_failed' => 'boolean',
        'price' => 'float',
        'cached_price' => 'float',
        'last_price_check' => 'datetime',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the user who created the deal
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the deal
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope a query to only include active deals
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include featured deals
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to only include global featured deals
     */
    public function scopeGlobalFeatured($query)
    {
        return $query->where('is_global_featured', true);
    }

    /**
     * Scope a query to filter by geolocation region
     */
    public function scopeForRegion($query, string $region)
    {
        return $query->where(function ($q) use ($region) {
            $q->where('geolocation_region', $region)
              ->orWhere('is_global_featured', true);
        });
    }

    /**
     * Scope a query to filter by origin airport code
     */
    public function scopeFromOrigin($query, string $originCode)
    {
        return $query->where('from_code', strtoupper($originCode));
    }

    /**
     * Scope a query to get deals with fresh prices (checked within hours)
     */
    public function scopeWithFreshPrices($query, int $hours = 24)
    {
        return $query->where('last_price_check', '>=', now()->subHours($hours));
    }

    /**
     * Scope a query to get deals needing price refresh
     */
    public function scopeNeedsPriceRefresh($query, int $hours = 12)
    {
        return $query->where(function ($q) use ($hours) {
            $q->whereNull('last_price_check')
              ->orWhere('last_price_check', '<', now()->subHours($hours));
        });
    }

    /**
     * Scope a query to order by price ascending
     */
    public function scopeOrderByPriceAsc($query)
    {
        return $query->orderBy('price', 'asc');
    }

    /**
     * Scope a query to order by display order
     */
    public function scopeOrderByDisplayOrder($query)
    {
        return $query->orderBy('display_order', 'asc');
    }

    /**
     * Get the effective price (cached if available, otherwise base price)
     */
    public function getEffectivePriceAttribute(): float
    {
        // Prefer cached_price (real API price) when available
        return $this->cached_price ?: ($this->price ?? 0);
    }

    /**
     * Get the effective currency
     */
    public function getEffectiveCurrencyAttribute(): string
    {
        // Prefer cached_currency when available
        return $this->cached_currency ?: ($this->currency ?? 'USD');
    }

    /**
     * Get the best image URL (Viator > stored image > placeholder)
     */
    public function getDisplayImageAttribute(): string
    {
        return $this->viator_image_url 
            ?? $this->image 
            ?? 'https://via.placeholder.com/310x310?text=' . urlencode($this->destination);
    }

    /**
     * Build a URL that auto-fills the flight search form
     */
    public function getSearchUrlAttribute(): string
    {
        $params = http_build_query([
            'origin' => $this->from_code,
            'destination' => $this->to_code,
            'departure_date' => now()->addDays(14)->format('Y-m-d'),
            'return_date' => now()->addDays(21)->format('Y-m-d'),
            'adults' => 1,
            'trip_type' => 'round_trip',
            'prefill' => 1,
        ]);
        
        return route('flight-list') . '?' . $params;
    }
}