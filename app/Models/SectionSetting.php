<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SectionSetting extends Model
{
    protected $fillable = [
        'page', 'section', 'key', 'value', 'type', 'order', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get a setting value by page, section, and key
     */
    public static function getValue(string $page, string $section, string $key, $default = null)
    {
        $cacheKey = "section_setting_{$page}_{$section}_{$key}";
        
        return Cache::rememberForever($cacheKey, function () use ($page, $section, $key, $default) {
            $setting = self::where('page', $page)
                ->where('section', $section)
                ->where('key', $key)
                ->where('is_active', true)
                ->first();
            
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Set a setting value
     */
    public static function setValue(string $page, string $section, string $key, $value, string $type = 'text', int $order = 0)
    {
        $setting = self::updateOrCreate(
            [
                'page' => $page,
                'section' => $section,
                'key' => $key,
            ],
            [
                'value' => $value,
                'type' => $type,
                'order' => $order,
                'is_active' => true,
            ]
        );

        // Clear cache
        Cache::forget("section_setting_{$page}_{$section}_{$key}");

        return $setting;
    }

    /**
     * Get all settings for a specific page and section
     */
    public static function getByPageAndSection(string $page, string $section)
    {
        $cacheKey = "section_settings_{$page}_{$section}";
        
        return Cache::rememberForever($cacheKey, function () use ($page, $section) {
            return self::where('page', $page)
                ->where('section', $section)
                ->where('is_active', true)
                ->orderBy('order')
                ->pluck('value', 'key')
                ->toArray();
        });
    }

    /**
     * Get all settings for a specific page
     */
    public static function getByPage(string $page)
    {
        $cacheKey = "section_settings_page_{$page}";
        
        return Cache::rememberForever($cacheKey, function () use ($page) {
            return self::where('page', $page)
                ->where('is_active', true)
                ->orderBy('section')
                ->orderBy('order')
                ->get()
                ->groupBy('section')
                ->map(function ($sectionSettings) {
                    return $sectionSettings->pluck('value', 'key')->toArray();
                })
                ->toArray();
        });
    }

    /**
     * Delete a setting
     */
    public static function deleteSetting(string $page, string $section, string $key)
    {
        $setting = self::where('page', $page)
            ->where('section', $section)
            ->where('key', $key)
            ->first();

        if ($setting) {
            $setting->delete();
            Cache::forget("section_setting_{$page}_{$section}_{$key}");
            return true;
        }

        return false;
    }

    /**
     * Bulk update settings for a page and section
     */
    public static function bulkUpdate(string $page, string $section, array $settings)
    {
        foreach ($settings as $key => $value) {
            if (is_array($value)) {
                self::setValue($page, $section, $key, $value['value'] ?? null, $value['type'] ?? 'text', $value['order'] ?? 0);
            } else {
                self::setValue($page, $section, $key, $value);
            }
        }
    }
}
