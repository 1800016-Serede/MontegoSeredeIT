<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLoginSetting extends Model
{
    protected $fillable = [
        'provider',
        'client_id',
        'client_secret',
        'redirect_url',
        'is_enabled',
        'scopes',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'scopes' => 'array',
    ];

    /**
     * Hide sensitive data from serialization
     */
    protected $hidden = [
        'client_secret',
    ];

    /**
     * Get settings for a specific provider
     */
    public static function getProvider(string $provider): ?self
    {
        return self::where('provider', $provider)->first();
    }

    /**
     * Check if a provider is enabled
     */
    public static function isProviderEnabled(string $provider): bool
    {
        $setting = self::where('provider', $provider)->first();
        return $setting && $setting->is_enabled && !empty($setting->client_id) && !empty($setting->client_secret);
    }

    /**
     * Get all enabled providers
     */
    public static function getEnabledProviders(): array
    {
        return self::where('is_enabled', true)
            ->whereNotNull('client_id')
            ->whereNotNull('client_secret')
            ->pluck('provider')
            ->toArray();
    }

    /**
     * Get OAuth config array for a provider
     */
    public function getOAuthConfig(): array
    {
        return [
            'client_id' => $this->client_id,
            'client_secret' => $this->client_secret,
            'redirect' => $this->redirect_url ?: url('/auth/' . $this->provider . '/callback'),
        ];
    }

    /**
     * Get display name for provider
     */
    public function getDisplayNameAttribute(): string
    {
        return match($this->provider) {
            'google' => 'Google',
            'facebook' => 'Facebook',
            'twitter' => 'Twitter/X',
            'github' => 'GitHub',
            'apple' => 'Apple',
            default => ucfirst($this->provider),
        };
    }

    /**
     * Get icon class for provider
     */
    public function getIconClassAttribute(): string
    {
        return match($this->provider) {
            'google' => 'fab fa-google',
            'facebook' => 'fab fa-facebook-f',
            'twitter' => 'fab fa-x-twitter',
            'github' => 'fab fa-github',
            'apple' => 'fab fa-apple',
            default => 'fas fa-globe',
        };
    }

    /**
     * Get icon image path
     */
    public function getIconImageAttribute(): string
    {
        return match($this->provider) {
            'google' => 'build/img/icons/google-icon.svg',
            'facebook' => 'build/img/icons/fb-icon.svg',
            default => '',
        };
    }
}
