<?php

use App\Helpers\CurrencyHelper;

// Make CoreComponentRepository available globally in blade @php blocks
if (!class_exists('CoreComponentRepository')) {
    class_alias(\App\Repositories\CoreComponentRepository::class, 'CoreComponentRepository');
}

if (!function_exists('get_setting')) {
    function get_setting(string $key, $default = null)
    {
        return \App\Models\Setting::where('type', $key)->value('value') ?? $default;
    }
}

if (!function_exists('uploaded_asset')) {
    function uploaded_asset($id): string
    {
        if (!$id) return asset('assets/img/placeholder.jpg');
        $upload = \App\Models\Upload::find($id);
        return $upload ? asset('storage/' . $upload->file_name) : asset('assets/img/placeholder.jpg');
    }
}

if (!function_exists('get_all_active_language')) {
    function get_all_active_language()
    {
        return collect([['code' => 'en', 'name' => 'English']])->map(fn($l) => (object)$l);
    }
}

if (!function_exists('format_price')) {
    /**
     * Format a price in the current session currency
     *
     * @param float $amountInUsd The amount in USD
     * @param bool $showCode Whether to show the currency code
     * @param int $decimals Number of decimal places
     * @return string Formatted price string
     */
    function format_price(float $amountInUsd, bool $showCode = false, int $decimals = 2): string
    {
        return CurrencyHelper::format($amountInUsd, $showCode, $decimals);
    }
}

if (!function_exists('convert_price')) {
    /**
     * Convert a price from USD to the current session currency
     *
     * @param float $amountInUsd The amount in USD
     * @param int $decimals Number of decimal places
     * @return float Converted amount
     */
    function convert_price(float $amountInUsd, int $decimals = 2): float
    {
        return CurrencyHelper::convert($amountInUsd, $decimals);
    }
}

if (!function_exists('price_html')) {
    /**
     * Format a price with data attributes for JavaScript conversion
     *
     * @param float $amountInUsd The amount in USD
     * @param bool $showCode Whether to show the currency code
     * @param int $decimals Number of decimal places
     * @param string $class Additional CSS classes
     * @return string HTML span element
     */
    function price_html(float $amountInUsd, bool $showCode = false, int $decimals = 2, string $class = ''): string
    {
        return CurrencyHelper::formatWithData($amountInUsd, $showCode, $decimals, $class);
    }
}

if (!function_exists('current_currency')) {
    /**
     * Get the current currency from session
     *
     * @return array Currency data
     */
    function current_currency(): array
    {
        return CurrencyHelper::getCurrentCurrency();
    }
}

if (!function_exists('current_currency_code')) {
    /**
     * Get the current currency code
     *
     * @return string Currency code (e.g., 'USD', 'EUR')
     */
    function current_currency_code(): string
    {
        return CurrencyHelper::getCurrentCurrency()['code'] ?? 'USD';
    }
}

if (!function_exists('current_currency_symbol')) {
    /**
     * Get the current currency symbol
     *
     * @return string Currency symbol (e.g., '$', '€')
     */
    function current_currency_symbol(): string
    {
        return CurrencyHelper::getCurrentCurrency()['symbol'] ?? '$';
    }
}

if (!function_exists('translate')) {
    function translate(string $key, $fields = null, bool $clean = false): string
    {
        return $key;
    }
}

if (!function_exists('static_asset')) {
    function static_asset(string $path): string
    {
        return asset($path);
    }
}

if (!function_exists('addon_is_activated')) {
    function addon_is_activated(string $addon): bool
    {
        return false;
    }
}

if (!function_exists('areActiveRoutes')) {
    function areActiveRoutes(array $routes, string $active = 'active'): string
    {
        foreach ($routes as $route) {
            try {
                if (request()->routeIs($route)) return $active;
            } catch (\Exception $e) {}
        }
        return '';
    }
}

if (!function_exists('t')) {
    /**
     * Shorthand for translation with 'messages.' prefix
     *
     * @param string $key Translation key
     * @param array $replace Replacements
     * @param string|null $locale Locale to use
     * @return string Translated string
     */
    function t(string $key, array $replace = [], ?string $locale = null): string
    {
        return __('messages.' . $key, $replace, $locale);
    }
}
