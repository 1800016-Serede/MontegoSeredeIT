<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketTier extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'description',
        'inclusions',
        'price',
        'currency',
        'capacity',
        'tickets_sold',
        'max_per_order',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'inclusions'    => 'array',
        'price'         => 'decimal:2',
        'capacity'      => 'integer',
        'tickets_sold'  => 'integer',
        'max_per_order' => 'integer',
        'is_active'     => 'boolean',
        'sort_order'    => 'integer',
    ];

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(EventBooking::class);
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------
    public function getRemainingAttribute(): int
    {
        return max(0, $this->capacity - $this->tickets_sold);
    }

    public function getIsSoldOutAttribute(): bool
    {
        return $this->remaining <= 0;
    }

    /**
     * Check if a given quantity can still be booked (without locking).
     */
    public function canBook(int $qty): bool
    {
        return !$this->is_sold_out && $this->remaining >= $qty;
    }

    // -------------------------------------------------------
    // Scopes
    // -------------------------------------------------------
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
