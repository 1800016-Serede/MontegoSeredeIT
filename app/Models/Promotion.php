<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'description',
        'long_description',
        'button_text',
        'icon',
        'color',
        'discount_type',
        'discount_value',
        'min_booking_amount',
        'max_discount_amount',
        'new_users_only',
        'requires_login',
        'usage_limit_per_user',
        'total_usage_limit',
        'total_claimed',
        'applicable_services',
        'applicable_destinations',
        'valid_from',
        'valid_until',
        'is_active',
        'display_order',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_booking_amount' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'new_users_only' => 'boolean',
        'requires_login' => 'boolean',
        'is_active' => 'boolean',
        'applicable_services' => 'array',
        'applicable_destinations' => 'array',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
    ];

    /**
     * Get users who have claimed this promotion
     */
    public function userPromotions()
    {
        return $this->hasMany(UserPromotion::class);
    }

    /**
     * Get users who have claimed this promotion
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_promotions')
            ->withPivot(['claimed_at', 'used_at', 'discount_applied', 'times_used'])
            ->withTimestamps();
    }

    /**
     * Scope: Active promotions
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Currently valid promotions
     */
    public function scopeValid($query)
    {
        $now = Carbon::now();
        return $query->where(function ($q) use ($now) {
            $q->whereNull('valid_from')
              ->orWhere('valid_from', '<=', $now);
        })->where(function ($q) use ($now) {
            $q->whereNull('valid_until')
              ->orWhere('valid_until', '>=', $now);
        });
    }

    /**
     * Scope: Order by display order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order', 'asc');
    }

    /**
     * Scope: For a specific service
     */
    public function scopeForService($query, $service)
    {
        return $query->where(function ($q) use ($service) {
            $q->whereNull('applicable_services')
              ->orWhereJsonContains('applicable_services', $service);
        });
    }

    /**
     * Check if promotion is currently valid
     */
    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = Carbon::now();

        if ($this->valid_from && $now->lt($this->valid_from)) {
            return false;
        }

        if ($this->valid_until && $now->gt($this->valid_until)) {
            return false;
        }

        // Check total usage limit
        if ($this->total_usage_limit && $this->total_claimed >= $this->total_usage_limit) {
            return false;
        }

        return true;
    }

    /**
     * Check if a user is eligible for this promotion
     */
    public function isEligibleFor(?User $user): bool
    {
        if (!$this->isValid()) {
            return false;
        }

        // If requires login and user not logged in
        if ($this->requires_login && !$user) {
            return false;
        }

        // If new users only, check booking count
        if ($this->new_users_only && $user) {
            $bookingCount = $user->bookings()->count();
            if ($bookingCount > 0) {
                return false;
            }
        }

        // Check if user has already reached usage limit
        if ($user) {
            $userPromo = $this->userPromotions()->where('user_id', $user->id)->first();
            if ($userPromo && $userPromo->times_used >= $this->usage_limit_per_user) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check if user has claimed this promotion
     */
    public function isClaimedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $this->userPromotions()->where('user_id', $user->id)->exists();
    }

    /**
     * Calculate discount amount for a booking
     */
    public function calculateDiscount(float $bookingAmount): float
    {
        if ($this->min_booking_amount && $bookingAmount < $this->min_booking_amount) {
            return 0;
        }

        if ($this->discount_type === 'percentage') {
            $discount = ($bookingAmount * $this->discount_value) / 100;
        } else {
            $discount = $this->discount_value;
        }

        // Apply max discount cap if set
        if ($this->max_discount_amount && $discount > $this->max_discount_amount) {
            $discount = $this->max_discount_amount;
        }

        return round($discount, 2);
    }

    /**
     * Format discount for display
     */
    public function getFormattedDiscountAttribute(): string
    {
        if ($this->discount_type === 'percentage') {
            return $this->discount_value . '% off';
        }
        return '$' . number_format($this->discount_value, 2) . ' off';
    }

    /**
     * Get status for a user
     */
    public function getStatusForUser(?User $user): array
    {
        $status = [
            'is_valid' => $this->isValid(),
            'is_eligible' => $this->isEligibleFor($user),
            'is_claimed' => $this->isClaimedBy($user),
            'can_claim' => false,
            'can_use' => false,
            'message' => '',
        ];

        if (!$status['is_valid']) {
            $status['message'] = 'This promotion has expired or is no longer available.';
            return $status;
        }

        if (!$user && $this->requires_login) {
            $status['message'] = 'Sign in to claim this offer.';
            $status['can_claim'] = false;
            return $status;
        }

        if (!$status['is_eligible']) {
            if ($this->new_users_only) {
                $status['message'] = 'This offer is for new users only.';
            } else {
                $status['message'] = 'You are not eligible for this promotion.';
            }
            return $status;
        }

        if ($status['is_claimed']) {
            $userPromo = $this->userPromotions()->where('user_id', $user->id)->first();
            if ($userPromo->times_used >= $this->usage_limit_per_user) {
                $status['message'] = 'You have already used this promotion.';
            } else {
                $status['can_use'] = true;
                $status['message'] = 'Claimed! Use code: ' . $this->code;
            }
            return $status;
        }

        $status['can_claim'] = true;
        $status['message'] = 'Click to claim this offer!';
        return $status;
    }
}
