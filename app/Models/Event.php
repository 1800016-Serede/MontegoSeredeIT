<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'short_description',
        'venue',
        'city',
        'country',
        'start_date',
        'end_date',
        'organiser',
        'organiser_email',
        'thumbnail',
        'banner',
        'gallery',
        'what_to_expect',
        'is_active',
        'is_featured',
        'has_awards',
        'awards_nominations_open_at',
        'awards_nominations_close_at',
        'awards_voting_open_at',
        'awards_voting_close_at',
        'created_by',
    ];

    protected $casts = [
        'start_date'     => 'datetime',
        'end_date'       => 'datetime',
        'awards_nominations_open_at'  => 'datetime',
        'awards_nominations_close_at' => 'datetime',
        'awards_voting_open_at'       => 'datetime',
        'awards_voting_close_at'      => 'datetime',
        'gallery'        => 'array',
        'what_to_expect' => 'array',
        'is_active'      => 'boolean',
        'is_featured'    => 'boolean',
        'has_awards'     => 'boolean',
    ];

    // -------------------------------------------------------
    // Boot
    // -------------------------------------------------------
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Event $event) {
            if (empty($event->slug)) {
                $event->slug = static::generateUniqueSlug($event->name);
            }
        });
    }

    public static function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i    = 1;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    // -------------------------------------------------------
    // Route model binding
    // -------------------------------------------------------
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // -------------------------------------------------------
    // Relationships
    // -------------------------------------------------------
    public function ticketTiers(): HasMany
    {
        return $this->hasMany(TicketTier::class)->orderBy('sort_order')->orderBy('price');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(EventBooking::class);
    }

    public function confirmedBookings(): HasMany
    {
        return $this->hasMany(EventBooking::class)->where('status', 'confirmed');
    }

    public function genericTickets(): HasMany
    {
        return $this->hasMany(GenericTicket::class);
    }

    /**
     * Awards categories attached to this event (gala / awards nights).
     */
    public function awardCategories(): HasMany
    {
        return $this->hasMany(AwardCategory::class)->orderBy('sort_order')->orderBy('name');
    }

    public function hasAwards(): bool
    {
        return $this->awardCategories()->where('is_active', true)->exists();
    }

    // -------------------------------------------------------
    // Accessors / helpers
    // -------------------------------------------------------
    public function getMinPriceAttribute(): float
    {
        return (float) $this->ticketTiers()->where('is_active', true)->min('price') ?? 0;
    }

    public function getTotalCapacityAttribute(): int
    {
        return (int) $this->ticketTiers()->sum('capacity');
    }

    public function getTotalSoldAttribute(): int
    {
        return (int) $this->ticketTiers()->sum('tickets_sold');
    }

    public function getIsEndedAttribute(): bool
    {
        return $this->end_date !== null
            ? $this->end_date->isPast()
            : $this->start_date->isPast();
    }

    public function getAvailabilityLabelAttribute(): string
    {
        if ($this->is_ended) {
            return 'Ended';
        }

        $total    = $this->total_capacity;
        $sold     = $this->total_sold;
        $remaining = $total - $sold;

        if ($remaining <= 0) {
            return 'Sold Out';
        }
        if ($remaining <= 10) {
            return 'Almost Full';
        }
        return 'Available';
    }

    public function getAvailabilityClassAttribute(): string
    {
        return match ($this->availability_label) {
            'Ended'       => 'secondary',
            'Sold Out'    => 'danger',
            'Almost Full' => 'warning',
            default       => 'success',
        };
    }

    public function getCategoryEmojiAttribute(): string
    {
        return match (strtolower($this->category)) {
            'sports'      => '⚽',
            'travel'      => '✈️',
            'music'       => '🎵',
            'networking'  => '🤝',
            'corporate'   => '💼',
            'awards'      => '🏆',
            default       => '🎟️',
        };
    }

    // -------------------------------------------------------
    // Scopes
    // -------------------------------------------------------
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now());
    }

    public function scopeOfCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}
