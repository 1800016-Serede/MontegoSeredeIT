<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class CornerNotification extends Model
{
    protected $fillable = [
        'name',
        'type',
        'title',
        'text',
        'icon',
        'image',
        'discount',
        'promo_code',
        'cta_text',
        'cta_link',
        'display_duration',
        'priority',
        'is_active',
        'start_date',
        'end_date',
        'target_pages',
        'excluded_pages',
        'display_count',
        'click_count',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'target_pages' => 'array',
        'excluded_pages' => 'array',
        'display_duration' => 'integer',
        'priority' => 'integer',
        'display_count' => 'integer',
        'click_count' => 'integer',
    ];

    /**
     * Scope for active notifications
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for currently valid notifications (within date range)
     */
    public function scopeValid(Builder $query): Builder
    {
        $now = now();
        return $query->where(function ($q) use ($now) {
            $q->whereNull('start_date')
              ->orWhere('start_date', '<=', $now);
        })->where(function ($q) use ($now) {
            $q->whereNull('end_date')
              ->orWhere('end_date', '>=', $now);
        });
    }

    /**
     * Scope by type
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Scope ordered by priority
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('priority', 'desc')->orderBy('created_at', 'desc');
    }

    /**
     * Get notifications for a specific page
     */
    public static function forPage(string $page): \Illuminate\Database\Eloquent\Collection
    {
        return static::active()
            ->valid()
            ->ordered()
            ->get()
            ->filter(function ($notification) use ($page) {
                // Check target pages
                if (!empty($notification->target_pages)) {
                    $match = false;
                    foreach ($notification->target_pages as $pattern) {
                        if (fnmatch($pattern, $page)) {
                            $match = true;
                            break;
                        }
                    }
                    if (!$match) return false;
                }

                // Check excluded pages
                if (!empty($notification->excluded_pages)) {
                    foreach ($notification->excluded_pages as $pattern) {
                        if (fnmatch($pattern, $page)) {
                            return false;
                        }
                    }
                }

                return true;
            });
    }

    /**
     * Increment display count
     */
    public function incrementDisplayCount(): void
    {
        $this->increment('display_count');
    }

    /**
     * Increment click count
     */
    public function incrementClickCount(): void
    {
        $this->increment('click_count');
    }

    /**
     * Get click-through rate
     */
    public function getClickThroughRateAttribute(): float
    {
        if ($this->display_count === 0) return 0;
        return round(($this->click_count / $this->display_count) * 100, 2);
    }

    /**
     * Get type label
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'flash_deal' => 'Flash Deal',
            'social_proof' => 'Social Proof',
            'promo' => 'Promo',
            'info' => 'Info',
            default => ucfirst($this->type),
        };
    }

    /**
     * Get type color
     */
    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'flash_deal' => 'danger',
            'social_proof' => 'success',
            'promo' => 'warning',
            'info' => 'info',
            default => 'secondary',
        };
    }
}
