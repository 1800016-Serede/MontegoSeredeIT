<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GenericTicket extends Model
{
    protected $fillable = [
        'ticket_code',
        'event_id',
        'tier_id',
        'label',
        'max_uses',
        'used_count',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'max_uses'   => 'integer',
        'used_count' => 'integer',
        'is_active'  => 'boolean',
    ];

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function tier(): BelongsTo
    {
        return $this->belongsTo(TicketTier::class);
    }

    public function scans(): HasMany
    {
        return $this->hasMany(GenericTicketScan::class);
    }

    // -------------------------------------------------------
    // Helpers & Accessors
    // -------------------------------------------------------
    public function getRemainingAttribute(): int
    {
        return max(0, $this->max_uses - $this->used_count);
    }

    public function getIsExhaustedAttribute(): bool
    {
        return $this->used_count >= $this->max_uses;
    }

    public function getProgressPercentageAttribute(): float
    {
        if ($this->max_uses === 0) {
            return 0;
        }
        return round(($this->used_count / $this->max_uses) * 100, 2);
    }

    // -------------------------------------------------------
    // Scopes
    // -------------------------------------------------------
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForEvent($query, int $eventId)
    {
        return $query->where('event_id', $eventId);
    }
}
