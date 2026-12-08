<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGateway extends Model
{
    // Support alternative schema: older migrations used 'config' and 'is_active'
    protected $fillable = [
        'name', 
        'display_name',
        'description',
        'icon',
        'enabled', 
        'settings', 
        'provider', 
        'config', 
        'is_active',
        'module_path',
        'module_class',
        'is_module',
        'supports_cards',
        'supports_mobile',
        'supports_bank',
        'countries',
        'currencies',
        'sort_order',
        'version',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'settings' => 'array',
        'is_active' => 'boolean',
        'config' => 'array',
        'is_module' => 'boolean',
        'supports_cards' => 'boolean',
        'supports_mobile' => 'boolean',
        'supports_bank' => 'boolean',
        'countries' => 'array',
        'currencies' => 'array',
    ];

    /**
     * Check if gateway is enabled
     */
    public function isEnabled(): bool
    {
        return $this->enabled || $this->is_active;
    }

    /**
     * Get gateway settings (unified accessor)
     */
    public function getSettings(): array
    {
        return $this->settings ?? $this->config ?? [];
    }

    /**
     * Get a specific setting value
     */
    public function getSetting(string $key, $default = null)
    {
        $settings = $this->getSettings();
        return $settings[$key] ?? $default;
    }

    /**
     * Scope for enabled gateways
     */
    public function scopeEnabled($query)
    {
        return $query->where(function ($q) {
            $q->where('enabled', true)->orWhere('is_active', true);
        });
    }

    /**
     * Scope for card-supporting gateways
     */
    public function scopeSupportsCards($query)
    {
        return $query->where('supports_cards', true);
    }

    /**
     * Scope for mobile-supporting gateways
     */
    public function scopeSupportsMobile($query)
    {
        return $query->where('supports_mobile', true);
    }

    /**
     * Scope for bank-supporting gateways
     */
    public function scopeSupportsBank($query)
    {
        return $query->where('supports_bank', true);
    }
}
