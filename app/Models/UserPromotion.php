<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPromotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'promotion_id',
        'claimed_at',
        'used_at',
        'booking_id',
        'discount_applied',
        'times_used',
    ];

    protected $casts = [
        'claimed_at' => 'datetime',
        'used_at' => 'datetime',
        'discount_applied' => 'decimal:2',
    ];

    /**
     * Get the user who claimed this promotion
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the promotion
     */
    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    /**
     * Get the booking where this was applied
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Check if can still be used
     */
    public function canBeUsed(): bool
    {
        return $this->times_used < $this->promotion->usage_limit_per_user 
            && $this->promotion->isValid();
    }

    /**
     * Mark as used
     */
    public function markAsUsed($bookingId = null, $discountApplied = null)
    {
        $this->times_used++;
        $this->used_at = now();
        
        if ($bookingId) {
            $this->booking_id = $bookingId;
        }
        
        if ($discountApplied) {
            $this->discount_applied = $discountApplied;
        }
        
        $this->save();

        // Update total claimed on promotion
        $this->promotion->increment('total_claimed');
    }
}
