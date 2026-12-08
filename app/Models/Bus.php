<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    protected $fillable = [
        // Basic info
        'name',
        'route_from',
        'route_to',
        'description',
        'price',
        'total_seats',
        'available_seats',
        'bus_number',
        'operator',
        'departure_time',
        'arrival_time',
        'duration_hours',
        'image',
        'is_active',
        'agent_id',
        
        // Vehicle & Operator Details
        'operator_name',
        'bus_type',
        'plate_number',
        'amenities',
        
        // Route & Logistics
        'origin_city_id',
        'origin_city',
        'origin_country_id',
        'destination_city_id',
        'destination_city',
        'destination_country_id',
        'boarding_points',
        'dropoff_points',
        'distance_km',
        
        // Schedule & Timing
        'days_of_operation',
        'checkin_policy',
        'duration_minutes',
        
        // Pricing & Inventory
        'currency_id',
        'currency_code',
        'vip_price',
        'child_price',
        'child_age_max',
        'luggage_policy',
        'free_luggage_kg',
        'extra_luggage_rate',
        
        // Seat Layout
        'seat_layout',
        'seat_map',
        'seat_rows',
        'vip_seats',
        
        // Payment & Operator
        'mpesa_till_number',
        'mpesa_paybill',
        'mpesa_account_name',
        'bank_name',
        'bank_account',
        'use_global_gateway',
        
        // Contact & Operational
        'contact_phone',
        'contact_email',
        'contact_whatsapp',
        'booking_office',
        
        // API & Tracking
        'is_manual',
        'api_id',
        'provider_id',
        
        // Featured/Status
        'is_featured',
        'featured_order',
        
        // Images
        'interior_images',
        'exterior_images',
        
        // Policies
        'cancellation_policy',
        'refund_policy',
        
        // Rating
        'rating',
        'reviews_count',
    ];

    protected $casts = [
        // Decimals
        'price' => 'decimal:2',
        'vip_price' => 'decimal:2',
        'child_price' => 'decimal:2',
        'duration_hours' => 'decimal:2',
        'distance_km' => 'decimal:2',
        'extra_luggage_rate' => 'decimal:2',
        'rating' => 'decimal:2',
        
        // Integers
        'total_seats' => 'integer',
        'available_seats' => 'integer',
        'duration_minutes' => 'integer',
        'free_luggage_kg' => 'integer',
        'seat_rows' => 'integer',
        'vip_seats' => 'integer',
        'child_age_max' => 'integer',
        'featured_order' => 'integer',
        'reviews_count' => 'integer',
        
        // Booleans
        'is_active' => 'boolean',
        'is_manual' => 'boolean',
        'is_featured' => 'boolean',
        'use_global_gateway' => 'boolean',
        
        // Arrays (JSON)
        'amenities' => 'array',
        'boarding_points' => 'array',
        'dropoff_points' => 'array',
        'days_of_operation' => 'array',
        'seat_map' => 'array',
        'interior_images' => 'array',
        'exterior_images' => 'array',
        
        // Times
        'departure_time' => 'datetime:H:i',
        'arrival_time' => 'datetime:H:i',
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

    public function originCountry()
    {
        return $this->belongsTo(Country::class, 'origin_country_id');
    }

    public function destinationCountry()
    {
        return $this->belongsTo(Country::class, 'destination_country_id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function originCityRelation()
    {
        return $this->belongsTo(City::class, 'origin_city_id');
    }

    public function destinationCityRelation()
    {
        return $this->belongsTo(City::class, 'destination_city_id');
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
        return $query->where('bus_type', $type);
    }

    public function scopeFromCity($query, $city)
    {
        return $query->where('origin_city', 'like', "%{$city}%")
                     ->orWhere('route_from', 'like', "%{$city}%");
    }

    public function scopeToCity($query, $city)
    {
        return $query->where('destination_city', 'like', "%{$city}%")
                     ->orWhere('route_to', 'like', "%{$city}%");
    }

    public function scopeRoute($query, $from, $to)
    {
        return $query->fromCity($from)->toCity($to);
    }

    public function scopeOperatesOn($query, $day)
    {
        return $query->whereJsonContains('days_of_operation', strtolower($day));
    }

    public function scopeWithAmenity($query, $amenity)
    {
        return $query->whereJsonContains('amenities', $amenity);
    }

    // ==================== ACCESSORS ====================

    /**
     * Get route display string
     */
    public function getRouteDisplayAttribute()
    {
        $from = $this->origin_city ?: $this->route_from;
        $to = $this->destination_city ?: $this->route_to;
        return "{$from} → {$to}";
    }

    /**
     * Get formatted duration
     */
    public function getFormattedDurationAttribute()
    {
        if ($this->duration_minutes) {
            $hours = floor($this->duration_minutes / 60);
            $mins = $this->duration_minutes % 60;
            return $hours > 0 ? "{$hours}h {$mins}m" : "{$mins}m";
        }
        
        if ($this->duration_hours) {
            return $this->duration_hours . ' hours';
        }
        
        return null;
    }

    /**
     * Get bus type label
     */
    public function getBusTypeLabelAttribute()
    {
        $types = self::getBusTypes();
        return $types[$this->bus_type] ?? ucfirst($this->bus_type);
    }

    /**
     * Get seat layout label
     */
    public function getSeatLayoutLabelAttribute()
    {
        $layouts = self::getSeatLayouts();
        return $layouts[$this->seat_layout] ?? $this->seat_layout;
    }

    /**
     * Check if bus has M-Pesa payment
     */
    public function getHasMpesaAttribute()
    {
        return !empty($this->mpesa_till_number) || !empty($this->mpesa_paybill);
    }

    /**
     * Get available amenities as labels
     */
    public function getAmenityLabelsAttribute()
    {
        if (empty($this->amenities)) {
            return [];
        }
        
        $allAmenities = self::getCommonAmenities();
        $labels = [];
        
        foreach ($this->amenities as $amenity) {
            $labels[] = $allAmenities[$amenity] ?? ucfirst(str_replace('_', ' ', $amenity));
        }
        
        return $labels;
    }

    /**
     * Check if bus operates on a specific day
     */
    public function operatesOn($day)
    {
        if (empty($this->days_of_operation)) {
            return true; // Operates all days if not specified
        }
        
        return in_array(strtolower($day), array_map('strtolower', $this->days_of_operation));
    }

    // ==================== STATIC METHODS ====================

    /**
     * Get available bus types
     */
    public static function getBusTypes()
    {
        return [
            'luxury' => 'Luxury',
            'semi_luxury' => 'Semi-Luxury',
            'executive' => 'Executive',
            'standard' => 'Standard',
            'sleeper' => 'Sleeper',
            'mini_bus' => 'Mini Bus',
            'shuttle' => 'Shuttle',
            'double_decker' => 'Double Decker',
        ];
    }

    /**
     * Get seat layout options
     */
    public static function getSeatLayouts()
    {
        return [
            '2x2' => '2+2 Standard (4 seats/row)',
            '2x1' => '2+1 VIP (3 seats/row)',
            '1x1x1' => '1+1+1 Sleeper',
            '2x2x2' => '2+2+2 Double Decker',
            '3x2' => '3+2 Mini Bus',
            'custom' => 'Custom Layout',
        ];
    }

    /**
     * Get common amenities
     */
    public static function getCommonAmenities()
    {
        return [
            'wifi' => 'Wi-Fi',
            'usb_charging' => 'USB Charging Ports',
            'ac' => 'Air Conditioning (A/C)',
            'washroom' => 'On-board Washroom',
            'reclining_seats' => 'Reclining Seats',
            'refreshments' => 'Refreshments/Water',
            'blankets' => 'Blankets & Pillows',
            'entertainment' => 'Entertainment System',
            'legroom' => 'Extra Legroom',
            'power_outlets' => 'Power Outlets',
            'snacks' => 'Snack Service',
            'luggage_space' => 'Large Luggage Space',
        ];
    }

    /**
     * Generate default seat map based on layout
     */
    public static function generateSeatMap($layout, $rows)
    {
        $seatMap = [];
        $rowLabels = range('A', 'Z');
        
        $seatsPerRow = [
            '2x2' => ['L1', 'L2', 'R1', 'R2'],
            '2x1' => ['L1', 'L2', 'R1'],
            '1x1x1' => ['L1', 'M1', 'R1'],
            '2x2x2' => ['L1', 'L2', 'R1', 'R2'], // Simplified
            '3x2' => ['L1', 'L2', 'L3', 'R1', 'R2'],
        ];
        
        $seats = $seatsPerRow[$layout] ?? $seatsPerRow['2x2'];
        
        for ($r = 0; $r < $rows && $r < 26; $r++) {
            $rowLabel = $rowLabels[$r];
            foreach ($seats as $seat) {
                $seatMap[] = [
                    'id' => $rowLabel . substr($seat, 1),
                    'row' => $rowLabel,
                    'position' => $seat,
                    'type' => 'standard', // standard, vip, disabled, reserved
                    'available' => true,
                ];
            }
        }
        
        return $seatMap;
    }

    /**
     * Calculate duration in minutes from departure and arrival times
     */
    public function calculateDuration()
    {
        if ($this->departure_time && $this->arrival_time) {
            $departure = \Carbon\Carbon::parse($this->departure_time);
            $arrival = \Carbon\Carbon::parse($this->arrival_time);
            
            // Handle overnight trips
            if ($arrival->lt($departure)) {
                $arrival->addDay();
            }
            
            return $departure->diffInMinutes($arrival);
        }
        
        return null;
    }

    // ==================== BOOT ====================

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($bus) {
            // Auto-calculate duration if not set
            if (empty($bus->duration_minutes) && $bus->departure_time && $bus->arrival_time) {
                $bus->duration_minutes = $bus->calculateDuration();
            }
            
            // Set available seats from total if not set
            if (empty($bus->available_seats) && $bus->total_seats) {
                $bus->available_seats = $bus->total_seats;
            }
            
            // Set origin/destination from route_from/route_to if not set
            if (empty($bus->origin_city) && $bus->route_from) {
                $bus->origin_city = $bus->route_from;
            }
            if (empty($bus->destination_city) && $bus->route_to) {
                $bus->destination_city = $bus->route_to;
            }
        });
    }
}
