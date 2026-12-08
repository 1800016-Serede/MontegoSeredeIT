<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Car extends Model
{
    protected $fillable = [
        // Basic Info
        'name',
        'make',
        'model',
        'car_category',
        'sipp_code',
        'year',
        'transmission',
        'fuel_type',
        'engine_capacity_cc',
        'color',
        'description',
        
        // Capacity & Features
        'seats',
        'doors',
        'luggage_capacity',
        'large_bags',
        'small_bags',
        'features',
        'amenities',
        
        // Location
        'location',
        'city_id',
        'city_name',
        'country_id',
        'branch_name',
        'branch_address',
        'latitude',
        'longitude',
        'nearest_airport_code',
        'pickup_locations',
        'dropoff_locations',
        'airport_pickup',
        'hotel_delivery',
        
        // Pricing
        'price_per_day',
        'daily_rate',
        'weekly_rate',
        'monthly_rate',
        'currency_id',
        'weekly_discount_percent',
        'monthly_discount_percent',
        'security_deposit',
        'deposit_currency',
        'mpesa_deposit_accepted',
        
        // Mileage & Policies
        'mileage_policy',
        'daily_mileage_limit',
        'excess_mileage_rate',
        'minimum_rental_days',
        'minimum_driver_age',
        'minimum_license_years',
        
        // Chauffeur Options
        'chauffeur_available',
        'chauffeur_daily_rate',
        'self_drive_available',
        'cross_border_allowed',
        'allowed_countries',
        
        // Documentation (Admin only)
        'license_plate',
        'vin_number',
        'insurance_provider',
        'insurance_policy_number',
        'insurance_expiry',
        'inspection_expiry',
        'insurance_type',
        
        // Media
        'image',
        'images',
        'featured_image',
        'exterior_images',
        'interior_images',
        'video_url',
        
        // Status
        'is_active',
        'is_featured',
        'is_manual',
        'availability_status',
        'available_from',
        'available_until',
        'rating',
        
        // Contact & Terms
        'rental_terms',
        'pickup_instructions',
        'contact_phone',
        'contact_email',
        'contact_whatsapp',
        
        // System
        'agent_id',
        'api_id',
        'provider_id',
    ];

    protected $casts = [
        // Arrays/JSON
        'features' => 'array',
        'amenities' => 'array',
        'images' => 'array',
        'exterior_images' => 'array',
        'interior_images' => 'array',
        'pickup_locations' => 'array',
        'dropoff_locations' => 'array',
        'allowed_countries' => 'array',
        
        // Decimals
        'price_per_day' => 'decimal:2',
        'daily_rate' => 'decimal:2',
        'weekly_rate' => 'decimal:2',
        'monthly_rate' => 'decimal:2',
        'weekly_discount_percent' => 'decimal:2',
        'monthly_discount_percent' => 'decimal:2',
        'security_deposit' => 'decimal:2',
        'chauffeur_daily_rate' => 'decimal:2',
        'excess_mileage_rate' => 'decimal:2',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'rating' => 'decimal:1',
        
        // Booleans
        'airport_pickup' => 'boolean',
        'hotel_delivery' => 'boolean',
        'mpesa_deposit_accepted' => 'boolean',
        'chauffeur_available' => 'boolean',
        'self_drive_available' => 'boolean',
        'cross_border_allowed' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_manual' => 'boolean',
        
        // Dates
        'insurance_expiry' => 'date',
        'inspection_expiry' => 'date',
        'available_from' => 'date',
        'available_until' => 'date',
        
        // Integers
        'year' => 'integer',
        'seats' => 'integer',
        'doors' => 'integer',
        'large_bags' => 'integer',
        'small_bags' => 'integer',
        'engine_capacity_cc' => 'integer',
        'daily_mileage_limit' => 'integer',
        'minimum_rental_days' => 'integer',
        'minimum_driver_age' => 'integer',
        'minimum_license_years' => 'integer',
    ];

    /**
     * Get the full name of the car (Make + Model + Year)
     */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->make} {$this->model} ({$this->year})");
    }

    /**
     * Get the display price (daily_rate or price_per_day)
     */
    public function getDisplayPriceAttribute(): float
    {
        return $this->daily_rate ?? $this->price_per_day ?? 0;
    }

    /**
     * Check if insurance is expiring soon (within 30 days)
     */
    public function getInsuranceExpiringSoonAttribute(): bool
    {
        if (!$this->insurance_expiry) return false;
        return $this->insurance_expiry->diffInDays(now()) <= 30;
    }

    /**
     * Get all amenities combined with features
     */
    public function getAllAmenitiesAttribute(): array
    {
        return array_merge(
            $this->amenities ?? [],
            $this->features ?? []
        );
    }

    // Relationships
    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function nearestAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'nearest_airport_code', 'iata');
    }

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('availability_status', 'available');
    }

    public function scopeOfCategory($query, $category)
    {
        return $query->where('car_category', $category);
    }

    public function scopeWithChauffeur($query)
    {
        return $query->where('chauffeur_available', true);
    }

    public function scopeNearAirport($query, $iataCode)
    {
        return $query->where('nearest_airport_code', $iataCode);
    }

    /**
     * Get category options for forms
     */
    public static function getCategoryOptions(): array
    {
        return [
            'economy' => 'Economy',
            'compact' => 'Compact',
            'midsize' => 'Midsize',
            'fullsize' => 'Full Size',
            'luxury' => 'Luxury',
            'premium' => 'Premium',
            'suv' => 'SUV',
            'suv_4x4' => 'SUV 4x4 / Safari',
            'van' => 'Van',
            'minibus' => 'Minibus',
            'pickup' => 'Pickup Truck',
            'convertible' => 'Convertible',
        ];
    }

    /**
     * Get SIPP code based on category and features
     */
    public function generateSippCode(): string
    {
        // Size class
        $size = match($this->car_category) {
            'economy' => 'E',
            'compact' => 'C',
            'midsize' => 'I',
            'fullsize' => 'S',
            'luxury', 'premium' => 'P',
            'suv', 'suv_4x4' => 'F',
            'van', 'minibus' => 'V',
            'pickup' => 'T',
            'convertible' => 'S',
            default => 'E',
        };

        // Door type
        $door = $this->doors == 2 ? 'B' : 'D';

        // Transmission
        $trans = $this->transmission == 'automatic' ? 'A' : 'M';

        // A/C and fuel
        $ac = in_array('ac', $this->amenities ?? []) ? 'R' : 'N';

        return $size . $door . $trans . $ac;
    }
}
