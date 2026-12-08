<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CachedFlightPrice extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'origin_city_code',
        'destination_city_code',
        'origin_city_name',
        'destination_city_name',
        'country_code',
        'price',
        'currency',
        'airline_code',
        'airline_name',
        'flight_duration',
        'image_url',
        'geolocation_region',
        'priority',
        'cached_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'price' => 'decimal:2',
        'flight_duration' => 'integer',
        'priority' => 'integer',
        'cached_at' => 'datetime',
    ];

    /**
     * Get the formatted price with currency symbol.
     */
    public function getFormattedPriceAttribute()
    {
        return $this->currency . ' ' . number_format($this->price, 0);
    }

    /**
     * Get the flight duration in hours and minutes.
     */
    public function getFormattedDurationAttribute()
    {
        if (!$this->flight_duration) {
            return null;
        }

        $hours = floor($this->flight_duration / 60);
        $minutes = $this->flight_duration % 60;

        if ($hours > 0 && $minutes > 0) {
            return $hours . 'h ' . $minutes . 'm';
        } elseif ($hours > 0) {
            return $hours . 'h';
        } else {
            return $minutes . 'm';
        }
    }

    /**
     * Scope to get recommended destinations for a specific region.
     */
    public function scopeForRegion($query, $region = 'global')
    {
        return $query->where('geolocation_region', $region)
                     ->orWhere('geolocation_region', 'global')
                     ->orderBy('priority', 'desc')
                     ->orderBy('cached_at', 'desc');
    }

    /**
     * Scope to get destinations from a specific origin.
     */
    public function scopeFromOrigin($query, $originCityCode)
    {
        return $query->where('origin_city_code', $originCityCode);
    }

    /**
     * Scope to get destinations with valid prices.
     */
    public function scopeWithValidPrices($query)
    {
        return $query->where('price', '>', 0)
                     ->whereNotNull('price');
    }

    /**
     * Scope to get recently cached prices (within last 12 hours).
     */
    public function scopeRecent($query, $hours = 12)
    {
        return $query->where('cached_at', '>=', now()->subHours($hours));
    }
}
