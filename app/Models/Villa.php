<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Villa extends Model
{
    protected $fillable = [
        // Basic Information
        'name',
        'slug',
        'property_type',
        'description',
        'neighborhood_description',
        'getting_around',
        
        // Location
        'location',
        'full_address',
        'postal_code',
        'city',
        'country',
        'country_id',
        'latitude',
        'longitude',
        'nearest_airport_code',
        
        // Media
        'image',
        'featured_image',
        'images',
        'video_url',
        
        // Property Details
        'max_guests',
        'bedrooms',
        'beds',
        'bathrooms',
        'property_size',
        'property_size_unit',
        
        // Pricing & Fees
        'price',
        'currency_id',
        'cleaning_fee',
        'service_fee_percent',
        'security_deposit',
        'minimum_nights',
        'maximum_nights',
        'check_in_time',
        'check_out_time',
        
        // Amenities & Highlights
        'amenities',
        'highlights',
        
        // Host/Contact
        'agent_id',
        'host_name',
        'contact_email',
        'contact_phone',
        
        // Policies
        'cancellation_policy',
        'house_rules',
        'pet_policy',
        'smoking_policy',
        'party_policy',
        
        // Reviews & Rankings
        'rating',
        'review_count',
        'saved_count',
        'ranking',
        'badge_text',
        
        // Status
        'is_manual',
        'is_featured',
        'is_active',
        'instant_book',
        
        // API Integration
        'api_id',
        'provider_id',
    ];

    protected $casts = [
        'amenities' => 'array',
        'highlights' => 'array',
        'images' => 'array',
        'house_rules' => 'array',
        'price' => 'decimal:2',
        'cleaning_fee' => 'decimal:2',
        'service_fee_percent' => 'decimal:2',
        'security_deposit' => 'decimal:2',
        'rating' => 'decimal:1',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'is_manual' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'instant_book' => 'boolean',
        'pet_policy' => 'boolean',
        'smoking_policy' => 'boolean',
        'party_policy' => 'boolean',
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

        static::creating(function ($villa) {
            if (empty($villa->slug)) {
                $villa->slug = static::generateUniqueSlug($villa->name);
            }
        });

        static::updating(function ($villa) {
            // Regenerate slug if name changed and slug wasn't manually set
            if ($villa->isDirty('name') && !$villa->isDirty('slug')) {
                $villa->slug = static::generateUniqueSlug($villa->name, $villa->id);
            }
        });
    }

    /**
     * Generate a unique slug for the villa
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
     * Get the agent/expert who posted this villa
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    /**
     * Get the currency
     */
    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    /**
     * Get the country
     */
    public function countryRelation(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    /**
     * Bookings relationship
     */
    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    /**
     * Scope for featured villas
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for active villas
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for villas by property type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('property_type', $type);
    }

    /**
     * Scope ordered by ranking
     */
    public function scopeRanked($query)
    {
        return $query->orderByRaw('ranking IS NULL, ranking ASC');
    }

    /**
     * Get star rating display (out of 5)
     */
    public function getStarRatingAttribute()
    {
        return min(5, round($this->rating / 2, 1));
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        $currency = $this->currency;
        $symbol = $currency ? $currency->symbol : '$';
        return $symbol . number_format($this->price, 0);
    }

    /**
     * Get main image
     */
    public function getMainImageAttribute()
    {
        if (!empty($this->images) && is_array($this->images)) {
            return $this->images[0];
        }
        return $this->image ?? asset('build/img/villas/villa-01.jpg');
    }
}

