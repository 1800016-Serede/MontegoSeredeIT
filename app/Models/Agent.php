<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'avatar',
        'email',
        'phone',
        'company',
        'address',
        'country',
        'state',
        'city',
        'postal_code',
        'user_id',
        'can_manage_hotels',
        'can_manage_cars',
        'can_manage_tours',
        'can_manage_cruises',
        'can_manage_buses',
        'can_manage_flights',
        // Billing Fields
        'business_name',
        'vat_pin_number',
        'billing_address',
        'billing_city',
        'billing_country',
        'billing_postal_code',
        'invoicing_email',
        'current_plan_id',
        'subscription_starts_at',
        'subscription_ends_at',
        'subscription_status',
        'default_payment_method',
        'stripe_customer_id',
        'pesapal_customer_id',
        'mpesa_phone_number'
    ];

    protected $casts = [
        'can_manage_hotels' => 'boolean',
        'can_manage_cars' => 'boolean',
        'can_manage_tours' => 'boolean',
        'can_manage_cruises' => 'boolean',
        'can_manage_buses' => 'boolean',
        'can_manage_flights' => 'boolean',
        'subscription_starts_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }

    public function cars()
    {
        return $this->hasMany(Car::class);
    }

    public function tours()
    {
        return $this->hasMany(Tour::class);
    }

    public function cruises()
    {
        return $this->hasMany(Cruise::class);
    }

    public function buses()
    {
        return $this->hasMany(Bus::class);
    }

    public function flights()
    {
        return $this->hasMany(Flight::class);
    }

    // ==========================================
    // BILLING & SUBSCRIPTION RELATIONSHIPS
    // ==========================================

    /**
     * Get the current plan
     */
    public function currentPlan()
    {
        return $this->belongsTo(AgentPlan::class, 'current_plan_id');
    }

    /**
     * Get all subscriptions
     */
    public function subscriptions()
    {
        return $this->hasMany(AgentSubscription::class);
    }

    /**
     * Get the active subscription
     */
    public function activeSubscription()
    {
        return $this->hasOne(AgentSubscription::class)
            ->whereIn('status', ['active', 'trialing'])
            ->latest();
    }

    /**
     * Get the wallet
     */
    public function wallet()
    {
        return $this->hasOne(AgentWallet::class);
    }

    /**
     * Get wallet transactions
     */
    public function walletTransactions()
    {
        return $this->hasMany(AgentWalletTransaction::class);
    }

    // ==========================================
    // SUBSCRIPTION HELPER METHODS
    // ==========================================

    /**
     * Check if agent has active subscription
     */
    public function hasActiveSubscription(): bool
    {
        return in_array($this->subscription_status, ['active', 'trialing']);
    }

    /**
     * Check if agent is on trial
     */
    public function onTrial(): bool
    {
        return $this->subscription_status === 'trialing';
    }

    /**
     * Check if subscription is past due
     */
    public function subscriptionPastDue(): bool
    {
        return $this->subscription_status === 'past_due';
    }

    /**
     * Get the commission rate for this agent
     */
    public function getCommissionRate(): float
    {
        return $this->currentPlan?->commission_rate ?? 15.00;
    }

    /**
     * Get max listings allowed
     */
    public function getMaxListings(): int
    {
        return $this->currentPlan?->max_listings ?? 2;
    }

    /**
     * Check if agent can add more listings
     */
    public function canAddMoreListings(): bool
    {
        $currentCount = $this->hotels()->count() 
            + $this->cars()->count() 
            + $this->tours()->count() 
            + $this->cruises()->count() 
            + $this->buses()->count();
            
        $max = $this->getMaxListings();
        
        // -1 means unlimited
        return $max === -1 || $currentCount < $max;
    }

    /**
     * Check if agent has specific feature
     */
    public function hasFeature(string $feature): bool
    {
        if (!$this->currentPlan) return false;
        
        return match($feature) {
            'featured_badge' => $this->currentPlan->has_featured_badge,
            'analytics' => $this->currentPlan->has_analytics,
            'api_access' => $this->currentPlan->has_api_access,
            'account_manager' => $this->currentPlan->has_account_manager,
            'priority_support' => $this->currentPlan->has_priority_support,
            'instant_payouts' => $this->currentPlan->has_instant_payouts,
            default => false,
        };
    }

    /**
     * Get or create wallet
     */
    public function getOrCreateWallet(): AgentWallet
    {
        return AgentWallet::getOrCreateForAgent($this);
    }

    /**
     * Get days until subscription ends
     */
    public function getSubscriptionDaysRemaining(): int
    {
        if (!$this->subscription_ends_at) return 0;
        return max(0, now()->diffInDays($this->subscription_ends_at, false));
    }

    /**
     * Subscribe to a plan
     */
    public function subscribeToPlan(AgentPlan $plan, string $billingCycle = 'monthly', string $paymentMethod = 'wallet'): AgentSubscription
    {
        $price = $billingCycle === 'yearly' ? $plan->yearly_price : $plan->monthly_price;
        $duration = $billingCycle === 'yearly' ? 1 : 1;
        $unit = $billingCycle === 'yearly' ? 'year' : 'month';

        // Create subscription
        $subscription = $this->subscriptions()->create([
            'agent_plan_id' => $plan->id,
            'billing_cycle' => $billingCycle,
            'price' => $price,
            'currency' => $plan->currency,
            'starts_at' => now(),
            'ends_at' => now()->add($unit, $duration),
            'trial_ends_at' => $plan->trial_days > 0 ? now()->addDays($plan->trial_days) : null,
            'status' => $plan->trial_days > 0 ? 'trialing' : 'active',
            'payment_method' => $paymentMethod,
        ]);

        // Update agent's current plan
        $this->update([
            'current_plan_id' => $plan->id,
            'subscription_starts_at' => $subscription->starts_at,
            'subscription_ends_at' => $subscription->ends_at,
            'subscription_status' => $subscription->status,
        ]);

        return $subscription;
    }
}

