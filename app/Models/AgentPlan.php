<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AgentPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'best_for',
        'monthly_price',
        'yearly_price',
        'currency',
        'max_listings',
        'max_hotels',
        'max_cars',
        'max_tours',
        'max_flights',
        'max_cruises',
        'max_buses',
        'commission_rate',
        'features',
        'has_featured_badge',
        'has_analytics',
        'has_api_access',
        'has_account_manager',
        'has_priority_support',
        'has_instant_payouts',
        'is_active',
        'is_featured',
        'is_free',
        'sort_order',
        'trial_days'
    ];

    protected $casts = [
        'monthly_price' => 'decimal:2',
        'yearly_price' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'features' => 'array',
        'has_featured_badge' => 'boolean',
        'has_analytics' => 'boolean',
        'has_api_access' => 'boolean',
        'has_account_manager' => 'boolean',
        'has_priority_support' => 'boolean',
        'has_instant_payouts' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_free' => 'boolean',
    ];

    /**
     * Get agents currently on this plan
     */
    public function agents()
    {
        return $this->hasMany(Agent::class, 'current_plan_id');
    }

    /**
     * Get all subscriptions for this plan
     */
    public function subscriptions()
    {
        return $this->hasMany(AgentSubscription::class);
    }

    /**
     * Scope for active plans
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for free plans
     */
    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    /**
     * Scope ordered by sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Check if plan is unlimited listings
     */
    public function hasUnlimitedListings(): bool
    {
        return $this->max_listings === -1;
    }

    /**
     * Get the effective max listings
     */
    public function getMaxListingsAttribute($value)
    {
        return $value === -1 ? PHP_INT_MAX : $value;
    }

    /**
     * Get feature list as array
     */
    public function getFeaturesList(): array
    {
        $features = [];
        
        // Add limits
        if ($this->attributes['max_listings'] == -1) {
            $features[] = 'Unlimited Listings';
        } else {
            $features[] = "Up to {$this->attributes['max_listings']} Listings";
        }
        
        // Add commission rate
        $features[] = "{$this->commission_rate}% Commission";
        
        // Add feature flags
        if ($this->has_featured_badge) $features[] = 'Featured Badge';
        if ($this->has_analytics) $features[] = 'Advanced Analytics';
        if ($this->has_api_access) $features[] = 'API Access';
        if ($this->has_account_manager) $features[] = 'Dedicated Account Manager';
        if ($this->has_priority_support) $features[] = 'Priority Support';
        if ($this->has_instant_payouts) $features[] = 'Instant Payouts';
        
        // Add custom features
        if ($this->features) {
            $features = array_merge($features, $this->features);
        }
        
        return $features;
    }

    /**
     * Get formatted price
     */
    public function getFormattedMonthlyPrice(): string
    {
        if ($this->is_free) {
            return 'Free';
        }
        return $this->currency . ' ' . number_format($this->monthly_price, 0);
    }

    public function getFormattedYearlyPrice(): string
    {
        if ($this->is_free) {
            return 'Free';
        }
        return $this->currency . ' ' . number_format($this->yearly_price, 0);
    }

    /**
     * Calculate yearly savings
     */
    public function getYearlySavings(): float
    {
        return ($this->monthly_price * 12) - $this->yearly_price;
    }

    /**
     * Get the default starter plan
     */
    public static function getStarterPlan()
    {
        return static::where('slug', 'starter')->first() 
            ?? static::where('is_free', true)->first()
            ?? static::active()->ordered()->first();
    }
}
