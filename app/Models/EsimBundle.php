<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EsimBundle extends Model
{
    use HasFactory;

    protected $fillable = [
        'bundle_name',
        'description',
        'data_amount_gb',
        'validity_days',
        'countries',
        'region',
        'price',
        'price_currency',
        'retail_price',
        'retail_currency',
        'image_url',
        'speed',
        'is_active',
        'is_popular',
        'features',
        'display_order',
        'last_synced_at',
    ];

    protected $casts = [
        'data_amount_gb' => 'decimal:2',
        'price' => 'decimal:2',
        'retail_price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
        'countries' => 'array',
        'features' => 'array',
        'last_synced_at' => 'datetime',
    ];

    /**
     * Scope to get active bundles
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get popular bundles
     */
    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    /**
     * Scope to get bundles by region
     */
    public function scopeByRegion($query, string $region)
    {
        return $query->where('region', $region);
    }

    /**
     * Scope to get bundles covering a specific country
     */
    public function scopeForCountry($query, string $countryCode)
    {
        return $query->whereJsonContains('countries', strtoupper($countryCode));
    }

    /**
     * Get orders for this bundle
     */
    public function orders()
    {
        return $this->hasMany(EsimOrder::class);
    }

    /**
     * Get formatted data display (e.g., "5 GB")
     */
    public function getFormattedDataAttribute(): string
    {
        if ($this->data_amount_gb >= 1) {
            return number_format($this->data_amount_gb, $this->data_amount_gb == floor($this->data_amount_gb) ? 0 : 1) . ' GB';
        }
        return number_format($this->data_amount_gb * 1024, 0) . ' MB';
    }

    /**
     * Get formatted validity (e.g., "7 Days")
     */
    public function getFormattedValidityAttribute(): string
    {
        if ($this->validity_days == 1) {
            return '1 Day';
        }
        return $this->validity_days . ' Days';
    }

    /**
     * Get formatted retail price
     */
    public function getFormattedPriceAttribute(): string
    {
        $symbol = $this->retail_currency === 'USD' ? '$' : $this->retail_currency . ' ';
        return $symbol . number_format($this->retail_price ?? $this->price, 2);
    }

    /**
     * Calculate price per day
     */
    public function getPricePerDayAttribute(): float
    {
        if ($this->validity_days > 0) {
            return ($this->retail_price ?? $this->price) / $this->validity_days;
        }
        return $this->retail_price ?? $this->price;
    }

    /**
     * Get countries count
     */
    public function getCountriesCountAttribute(): int
    {
        return count($this->countries ?? []);
    }
}
