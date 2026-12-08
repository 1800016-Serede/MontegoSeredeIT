<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Session;
use App\Models\Currency;

class CurrencyHelper
{
    /**
     * Get the current currency from session
     */
    public static function getCurrentCurrency(): array
    {
        $currency = Session::get('currency');
        
        if (!$currency) {
            return [
                'id' => 0,
                'code' => 'USD',
                'symbol' => '$',
                'name' => 'US Dollar',
                'exchange_rate' => 1.00,
            ];
        }
        
        return $currency;
    }

    /**
     * Convert an amount from USD to the current currency
     *
     * @param float $amountInUsd The amount in USD
     * @param int $decimals Number of decimal places (default 2)
     * @return float The converted amount
     */
    public static function convert(float $amountInUsd, int $decimals = 2): float
    {
        $currency = self::getCurrentCurrency();
        $exchangeRate = (float) ($currency['exchange_rate'] ?? 1.00);
        
        return round($amountInUsd * $exchangeRate, $decimals);
    }

    /**
     * Format a price in the current currency
     *
     * @param float $amountInUsd The amount in USD
     * @param bool $showCode Whether to show the currency code
     * @param int $decimals Number of decimal places
     * @return string Formatted price string
     */
    public static function format(float $amountInUsd, bool $showCode = false, int $decimals = 2): string
    {
        $currency = self::getCurrentCurrency();
        $convertedAmount = self::convert($amountInUsd, $decimals);
        
        // Format the number with thousands separator
        $formattedNumber = number_format($convertedAmount, $decimals);
        
        // Build the price string
        $symbol = $currency['symbol'] ?? '$';
        $code = $currency['code'] ?? 'USD';
        
        // For currencies where symbol comes after the number (rare)
        $symbolAfter = in_array($code, ['PLN', 'CZK', 'SEK', 'NOK', 'DKK', 'HUF']);
        
        if ($symbolAfter) {
            $priceString = $formattedNumber . ' ' . $symbol;
        } else {
            $priceString = $symbol . $formattedNumber;
        }
        
        if ($showCode) {
            $priceString .= ' ' . $code;
        }
        
        return $priceString;
    }

    /**
     * Format a price with data attributes for JavaScript conversion
     * This allows client-side re-conversion when currency changes
     *
     * @param float $amountInUsd The amount in USD
     * @param bool $showCode Whether to show the currency code
     * @param int $decimals Number of decimal places
     * @param string $class Additional CSS classes
     * @return string HTML span with data attributes
     */
    public static function formatWithData(
        float $amountInUsd, 
        bool $showCode = false, 
        int $decimals = 2,
        string $class = ''
    ): string {
        $currency = self::getCurrentCurrency();
        $formattedPrice = self::format($amountInUsd, $showCode, $decimals);
        
        return sprintf(
            '<span class="price-display %s" data-price-usd="%s" data-decimals="%d" data-show-code="%s">%s</span>',
            htmlspecialchars($class),
            $amountInUsd,
            $decimals,
            $showCode ? 'true' : 'false',
            htmlspecialchars($formattedPrice)
        );
    }

    /**
     * Get all active currencies
     */
    public static function getActiveCurrencies(): \Illuminate\Database\Eloquent\Collection
    {
        return Currency::where('is_active', true)
            ->orderBy('code')
            ->get();
    }

    /**
     * Get popular currencies (commonly used)
     */
    public static function getPopularCurrencies(): \Illuminate\Database\Eloquent\Collection
    {
        $popularCodes = ['USD', 'EUR', 'GBP', 'KES', 'AED', 'NGN', 'ZAR', 'INR'];
        
        return Currency::whereIn('code', $popularCodes)
            ->where('is_active', true)
            ->orderByRaw("FIELD(code, '" . implode("','", $popularCodes) . "')")
            ->get();
    }

    /**
     * Convert from one currency to another
     *
     * @param float $amount The amount to convert
     * @param string $fromCode Source currency code
     * @param string $toCode Target currency code
     * @return float|null Converted amount or null if currencies not found
     */
    public static function convertBetween(float $amount, string $fromCode, string $toCode): ?float
    {
        $fromCurrency = Currency::where('code', strtoupper($fromCode))->first();
        $toCurrency = Currency::where('code', strtoupper($toCode))->first();
        
        if (!$fromCurrency || !$toCurrency) {
            return null;
        }
        
        // Convert to USD first, then to target currency
        $amountInUsd = $amount / (float) $fromCurrency->exchange_rate;
        $convertedAmount = $amountInUsd * (float) $toCurrency->exchange_rate;
        
        return round($convertedAmount, 2);
    }
}
