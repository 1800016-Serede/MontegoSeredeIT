<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketingBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'subtitle',
        'feature_tags',
        'background_image',
        'side_image',
        'qr_code_image',
        'qr_code_text',
        'stats',
        'app_store_url',
        'google_play_url',
        'cta_text',
        'cta_url',
        'is_active',
        'display_order',
    ];

    protected $casts = [
        'feature_tags' => 'array',
        'stats' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Scope to get active banners
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by display order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order', 'asc');
    }

    /**
     * Get the background image URL
     */
    public function getBackgroundImageUrlAttribute()
    {
        if (!$this->background_image) {
            return null;
        }

        if (filter_var($this->background_image, FILTER_VALIDATE_URL)) {
            return $this->background_image;
        }

        return asset('storage/' . $this->background_image);
    }

    /**
     * Get the side image URL
     */
    public function getSideImageUrlAttribute()
    {
        if (!$this->side_image) {
            return null;
        }

        if (filter_var($this->side_image, FILTER_VALIDATE_URL)) {
            return $this->side_image;
        }

        return asset('storage/' . $this->side_image);
    }

    /**
     * Get the QR code image URL
     */
    public function getQrCodeImageUrlAttribute()
    {
        if (!$this->qr_code_image) {
            return null;
        }

        if (filter_var($this->qr_code_image, FILTER_VALIDATE_URL)) {
            return $this->qr_code_image;
        }

        return asset('storage/' . $this->qr_code_image);
    }

    /**
     * Get the currently active banner
     */
    public static function getActiveBanner()
    {
        return static::active()->ordered()->first();
    }
}
