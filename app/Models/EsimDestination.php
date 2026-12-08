<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EsimDestination extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'country_code',
        'flag_url',
        'price_per_day',
        'currency',
        'coverage_info',
        'type', // 'country', 'region', 'global'
        'countries_count',
        'is_popular',
        'is_best_value',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'is_popular' => 'boolean',
        'is_best_value' => 'boolean',
        'is_active' => 'boolean',
        'display_order' => 'integer',
        'countries_count' => 'integer',
    ];

    /**
     * Scope to get active destinations
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get countries
     */
    public function scopeCountries($query)
    {
        return $query->where('type', 'country');
    }

    /**
     * Scope to get regions
     */
    public function scopeRegions($query)
    {
        return $query->where('type', 'region');
    }

    /**
     * Scope to get global plans
     */
    public function scopeGlobal($query)
    {
        return $query->where('type', 'global');
    }

    /**
     * Scope to order by display order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order', 'asc');
    }

    /**
     * Get the flag URL (auto-generate from country code if not set)
     */
    public function getFlagUrlAttribute($value)
    {
        if ($value) {
            return $value;
        }

        if ($this->country_code && $this->type === 'country') {
            return 'https://flagcdn.com/w40/' . strtolower($this->country_code) . '.png';
        }

        return null;
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        $symbol = $this->currency === 'USD' ? '$' : $this->currency;
        return $symbol . number_format($this->price_per_day, 2);
    }
}
