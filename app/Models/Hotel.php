<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Hotel extends Model
{
    protected $fillable = [
        // Basic Information
        'name',
        'slug',
        'hotel_type',
        'brand_chain',
        'description',
        'stars',
        
        // Location & Geodata
        'location',
        'full_address',
        'postal_code',
        'city_name',
        'city_code',
        'country',
        'country_id',
        'latitude',
        'longitude',
        'nearest_airport_code',
        'aliases',
        
        // Media
        'image',
        'featured_image',
        'images',
        'video_url',
        
        // Pricing & Inventory
        'price',
        'price_per_night',
        'currency_id',
        'total_rooms',
        'room_types',
        'check_in_time',
        'check_out_time',
        'minimum_nights',
        
        // Amenities
        'amenities',
        'property_amenities',
        'room_amenities',
        
        // Reviews
        'rating',
        'review_count',
        
        // Contact & Policies
        'contact_email',
        'contact_phone',
        'website_url',
        'cancellation_policy',
        'pet_policy',
        'smoking_policy',
        
        // Status
        'is_manual',
        'is_featured',
        'is_active',
        'verified_at',
        
        // Relations
        'agent_id',
        'api_id',
        'provider_id'
    ];

    protected $casts = [
        'amenities' => 'array',
        'property_amenities' => 'array',
        'room_amenities' => 'array',
        'room_types' => 'array',
        'images' => 'array',
        'price' => 'decimal:2',
        'price_per_night' => 'decimal:2',
        'rating' => 'decimal:1',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'review_count' => 'integer',
        'total_rooms' => 'integer',
        'minimum_nights' => 'integer',
        'is_manual' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'pet_policy' => 'boolean',
        'smoking_policy' => 'boolean',
        'verified_at' => 'datetime',
        'check_in_time' => 'datetime:H:i',
        'check_out_time' => 'datetime:H:i',
    ];

    /**
     * Get the route key for the model (use slug for URLs)
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Boot method to auto-generate slug on create
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($hotel) {
            if (empty($hotel->slug)) {
                $hotel->slug = static::generateUniqueSlug($hotel->name);
            }
            // Set defaults
            $hotel->is_manual = $hotel->is_manual ?? true;
            $hotel->is_active = $hotel->is_active ?? true;
        });

        static::updating(function ($hotel) {
            if ($hotel->isDirty('name') && !$hotel->isDirty('slug')) {
                $hotel->slug = static::generateUniqueSlug($hotel->name, $hotel->id);
            }
        });
    }

    /**
     * Generate a unique slug for the hotel
     */
    public static function generateUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        $query = static::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
            $query = static::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }

        return $slug;
    }

    /**
     * Get the agent that owns the hotel
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    /**
     * Get the country
     */
    public function countryRelation(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    /**
     * Get the currency
     */
    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    /**
     * Get the nearest airport
     */
    public function nearestAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'nearest_airport_code', 'iata');
    }

    /**
     * Get bookings
     */
    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    /**
     * Scope for active hotels
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for featured hotels
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for hotels by type
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('hotel_type', $type);
    }

    /**
     * Get formatted check-in time
     */
    public function getFormattedCheckInAttribute(): string
    {
        return $this->check_in_time ? date('H:i', strtotime($this->check_in_time)) : '14:00';
    }

    /**
     * Get formatted check-out time
     */
    public function getFormattedCheckOutAttribute(): string
    {
        return $this->check_out_time ? date('H:i', strtotime($this->check_out_time)) : '10:00';
    }

    /**
     * Get all property amenities as a list
     */
    public function getAllAmenities(): array
    {
        $amenities = $this->amenities ?? [];
        $property = $this->property_amenities ?? [];
        $room = $this->room_amenities ?? [];
        
        return array_unique(array_merge($amenities, $property, $room));
    }
}
