<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tour extends Model
{
    protected $fillable = [
        // Basic info
        'name',
        'title',
        'description',
        'price',
        'image',
        'image_url',
        'location',
        'destination',
        'city',
        'duration',
        'duration_minutes',
        'type',
        'category',
        'is_active',
        'agent_id',
        'country_id',
        'currency_id',
        'currency',
        'rating',
        'reviews_count',
        'max_group_size',
        'languages',
        'highlights',
        'inclusions',
        'available_dates',
        'popularity_score',
        'images',
        'is_manual',
        'api_id',
        'provider_id',
        'start_date',
        'end_date',
        
        // Experience Identity
        'tour_type',
        'duration_value',
        'duration_unit',
        
        // Location & Logistics
        'city_id',
        'meeting_point',
        'meeting_point_lat',
        'meeting_point_lng',
        'meeting_point_instructions',
        'pickup_available',
        'pickup_areas',
        'pickup_time',
        'end_point',
        'ends_at_meeting_point',
        
        // Itinerary
        'itinerary',
        
        // Inclusions & Exclusions
        'exclusions',
        'what_to_bring',
        'accessibility_info',
        
        // Pricing Tiers
        'adult_price',
        'child_price',
        'child_age_min',
        'child_age_max',
        'infant_free',
        'infant_age_max',
        'private_tour_available',
        'private_tour_price',
        'group_discount_percent',
        'group_discount_min_size',
        'min_travelers',
        'max_travelers',
        
        // Booking Policies
        'instant_confirmation',
        'free_cancellation',
        'cancellation_policy',
        'cancellation_hours',
        
        // Availability
        'available_days',
        'departure_times',
        'blackout_dates',
        'seasonal_availability',
        
        // Media
        'hero_image',
        'gallery_images',
        'video_url',
        
        // Physical/Trust
        'physical_intensity',
        'age_restriction',
        'fitness_level',
        'weather_dependent',
        'wheelchair_accessible',
        'stroller_accessible',
        'service_animals_allowed',
        
        // Contact
        'contact_phone',
        'contact_email',
        'contact_whatsapp',
        'operator_name',
        'operator_license',
        
        // Featured/Status
        'is_featured',
        'featured_order',
        
        // SEO
        'slug',
        'meta_title',
        'meta_description',
        
        // Additional
        'special_requirements',
        'covid_safety_measures',
    ];

    protected $casts = [
        // Decimals
        'price' => 'decimal:2',
        'adult_price' => 'decimal:2',
        'child_price' => 'decimal:2',
        'private_tour_price' => 'decimal:2',
        'group_discount_percent' => 'decimal:2',
        'rating' => 'decimal:2',
        'duration_value' => 'decimal:1',
        'meeting_point_lat' => 'decimal:7',
        'meeting_point_lng' => 'decimal:7',
        
        // Integers
        'reviews_count' => 'integer',
        'max_group_size' => 'integer',
        'duration_minutes' => 'integer',
        'child_age_min' => 'integer',
        'child_age_max' => 'integer',
        'infant_age_max' => 'integer',
        'group_discount_min_size' => 'integer',
        'min_travelers' => 'integer',
        'max_travelers' => 'integer',
        'cancellation_hours' => 'integer',
        'featured_order' => 'integer',
        
        // Booleans
        'is_active' => 'boolean',
        'is_manual' => 'boolean',
        'is_featured' => 'boolean',
        'pickup_available' => 'boolean',
        'ends_at_meeting_point' => 'boolean',
        'infant_free' => 'boolean',
        'private_tour_available' => 'boolean',
        'instant_confirmation' => 'boolean',
        'free_cancellation' => 'boolean',
        'weather_dependent' => 'boolean',
        'wheelchair_accessible' => 'boolean',
        'stroller_accessible' => 'boolean',
        'service_animals_allowed' => 'boolean',
        
        // Arrays (JSON)
        'languages' => 'array',
        'highlights' => 'array',
        'inclusions' => 'array',
        'exclusions' => 'array',
        'what_to_bring' => 'array',
        'itinerary' => 'array',
        'available_dates' => 'array',
        'available_days' => 'array',
        'departure_times' => 'array',
        'blackout_dates' => 'array',
        'images' => 'array',
        'gallery_images' => 'array',
    ];

    // ==================== RELATIONSHIPS ====================

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function currencyRelation()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function cityRelation()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    // ==================== SCOPES ====================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->orderBy('featured_order');
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('tour_type', $type);
    }

    public function scopeWithPickup($query)
    {
        return $query->where('pickup_available', true);
    }

    public function scopeInstantBook($query)
    {
        return $query->where('instant_confirmation', true);
    }

    public function scopeFreeCancellation($query)
    {
        return $query->where('free_cancellation', true);
    }

    public function scopeByIntensity($query, $intensity)
    {
        return $query->where('physical_intensity', $intensity);
    }

    public function scopePrivateTour($query)
    {
        return $query->where('private_tour_available', true);
    }

    public function scopeInCity($query, $cityId)
    {
        return $query->where('city_id', $cityId);
    }

    // ==================== ACCESSORS ====================

    /**
     * Get the display title
     */
    public function getDisplayTitleAttribute()
    {
        return $this->title ?: $this->name;
    }

    /**
     * Format duration for display
     */
    public function getFormattedDurationAttribute()
    {
        if ($this->duration_value && $this->duration_unit) {
            $value = $this->duration_value;
            $unit = $this->duration_unit;
            
            if ($value == 1) {
                $unit = rtrim($unit, 's'); // Remove 's' for singular
            }
            
            return $value . ' ' . ucfirst($unit);
        }
        
        return $this->duration;
    }

    /**
     * Get the best price for display
     */
    public function getDisplayPriceAttribute()
    {
        return $this->adult_price ?: $this->price;
    }

    /**
     * Get traveler range text
     */
    public function getTravelerRangeAttribute()
    {
        $min = $this->min_travelers ?: 1;
        $max = $this->max_travelers ?: $this->max_group_size;
        
        if ($max) {
            return "Min {$min}, Max {$max}";
        }
        
        return "Min {$min}";
    }

    /**
     * Get the hero image URL
     */
    public function getHeroImageUrlAttribute()
    {
        if ($this->hero_image) {
            return asset('storage/' . $this->hero_image);
        }
        
        if ($this->image) {
            return asset($this->image);
        }
        
        return $this->image_url;
    }

    /**
     * Get gallery images as URLs
     */
    public function getGalleryImageUrlsAttribute()
    {
        $urls = [];
        
        if ($this->gallery_images) {
            foreach ($this->gallery_images as $image) {
                $urls[] = asset('storage/' . $image);
            }
        } elseif ($this->images) {
            foreach ($this->images as $image) {
                $urls[] = is_array($image) ? ($image['url'] ?? asset($image)) : asset($image);
            }
        }
        
        return $urls;
    }

    /**
     * Check if tour is available on a specific day
     */
    public function isAvailableOnDay($day)
    {
        if (empty($this->available_days)) {
            return true; // Available all days if not specified
        }
        
        return in_array(strtolower($day), array_map('strtolower', $this->available_days));
    }

    // ==================== STATIC METHODS ====================

    /**
     * Get available tour types
     */
    public static function getTourTypes()
    {
        return [
            'walking_tour' => 'Walking Tour',
            'safari' => 'Safari',
            'day_trip' => 'Day Trip',
            'multi_day' => 'Multi-Day Tour',
            'food_drink' => 'Food & Drink',
            'adventure' => 'Adventure',
            'cultural' => 'Cultural Experience',
            'private_tour' => 'Private Tour',
            'group_tour' => 'Group Tour',
            'water_activity' => 'Water Activity',
            'wildlife' => 'Wildlife',
            'city_tour' => 'City Tour',
            'photography' => 'Photography Tour',
            'wellness' => 'Wellness & Spa',
            'nightlife' => 'Nightlife',
            'workshop' => 'Workshop/Class',
            'other' => 'Other',
        ];
    }

    /**
     * Get physical intensity levels
     */
    public static function getIntensityLevels()
    {
        return [
            'easy' => 'Easy - Suitable for all fitness levels',
            'moderate' => 'Moderate - Some walking/activity required',
            'strenuous' => 'Strenuous - Good fitness level required',
            'extreme' => 'Extreme - Excellent fitness required',
        ];
    }

    /**
     * Get common inclusion options
     */
    public static function getCommonInclusions()
    {
        return [
            'professional_guide' => 'Professional Guide',
            'transport' => 'Transportation',
            'ac_vehicle' => 'Air-Conditioned Vehicle',
            'hotel_pickup' => 'Hotel Pickup & Drop-off',
            'airport_transfer' => 'Airport Transfer',
            'entry_fees' => 'Entry Fees',
            'park_fees' => 'Park/Conservation Fees',
            'lunch' => 'Lunch',
            'breakfast' => 'Breakfast',
            'dinner' => 'Dinner',
            'snacks' => 'Snacks',
            'bottled_water' => 'Bottled Water',
            'soft_drinks' => 'Soft Drinks',
            'equipment' => 'Equipment/Gear',
            'safety_gear' => 'Safety Gear',
            'first_aid' => 'First Aid Kit',
            'insurance' => 'Travel Insurance',
            'gratuities' => 'Gratuities (Tips)',
            'photos' => 'Photos/Video',
            'wifi' => 'Free WiFi',
        ];
    }

    /**
     * Get common exclusion options
     */
    public static function getCommonExclusions()
    {
        return [
            'flights' => 'Flights',
            'travel_insurance' => 'Travel Insurance',
            'tips' => 'Gratuities (Tips)',
            'personal_expenses' => 'Personal Expenses',
            'alcoholic_drinks' => 'Alcoholic Drinks',
            'optional_activities' => 'Optional Activities',
            'visa_fees' => 'Visa Fees',
            'extra_meals' => 'Meals Not Mentioned',
            'souvenirs' => 'Souvenirs',
            'laundry' => 'Laundry',
            'phone_calls' => 'Phone Calls',
        ];
    }

    /**
     * Generate slug from title
     */
    public function generateSlug()
    {
        $base = Str::slug($this->title ?: $this->name);
        $slug = $base;
        $count = 1;
        
        while (static::where('slug', $slug)->where('id', '!=', $this->id)->exists()) {
            $slug = $base . '-' . $count;
            $count++;
        }
        
        return $slug;
    }

    // ==================== BOOT ====================

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($tour) {
            if (empty($tour->slug)) {
                $tour->slug = $tour->generateSlug();
            }
            
            // Set adult_price from price if not set
            if (empty($tour->adult_price) && $tour->price) {
                $tour->adult_price = $tour->price;
            }
        });
        
        static::updating(function ($tour) {
            if ($tour->isDirty(['name', 'title']) && empty($tour->slug)) {
                $tour->slug = $tour->generateSlug();
            }
        });
    }
}
