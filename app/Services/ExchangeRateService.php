<?php

namespace App\Services;

use App\Models\Currency;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ExchangeRateService
{
    /**
     * Cache key for exchange rates
     */
    protected const CACHE_KEY = 'exchange_rates';
    
    /**
     * Cache duration in seconds (1 hour)
     */
    protected const CACHE_DURATION = 3600;

    /**
     * Get exchange rate from one currency to another
     * 
     * @param string $from Source currency code (e.g., 'USD')
     * @param string $to Target currency code (e.g., 'KES')
     * @return float
     */
    public function getRate(string $from, string $to): float
    {
        $from = strtoupper($from);
        $to = strtoupper($to);
        
        // Same currency
        if ($from === $to) {
            return 1.0;
        }
        
        // Try to get from database first
        $rate = $this->getRateFromDatabase($from, $to);
        if ($rate !== null) {
            return $rate;
        }
        
        // Fall back to API
        $rate = $this->getRateFromApi($from, $to);
        if ($rate !== null) {
            return $rate;
        }
        
        // Fall back to default rates
        return $this->getDefaultRate($from, $to);
    }

    /**
     * Get rate from database currencies table
     */
    protected function getRateFromDatabase(string $from, string $to): ?float
    {
        try {
            // Get both currencies
            $fromCurrency = Currency::where('code', $from)->where('is_active', true)->first();
            $toCurrency = Currency::where('code', $to)->where('is_active', true)->first();
            
            if (!$fromCurrency || !$toCurrency) {
                return null;
            }
            
            // Rates are stored relative to USD (base currency)
            // So if from=USD, to=KES, and KES.exchange_rate = 129
            // Then rate = 129
            
            // If both have exchange_rate to USD:
            // from=EUR (0.92 per USD), to=KES (129 per USD)
            // 1 EUR = 1/0.92 USD = 1.087 USD
            // 1.087 USD = 1.087 * 129 KES = 140.22 KES
            
            $fromRate = (float) $fromCurrency->exchange_rate;
            $toRate = (float) $toCurrency->exchange_rate;
            
            if ($fromRate <= 0) {
                $fromRate = 1;
            }
            
            // Convert: from -> USD -> to
            return $toRate / $fromRate;
            
        } catch (\Exception $e) {
            Log::warning('Failed to get exchange rate from database', [
                'from' => $from,
                'to' => $to,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Get rate from external API with caching
     */
    protected function getRateFromApi(string $from, string $to): ?float
    {
        $cacheKey = self::CACHE_KEY . "_{$from}_{$to}";
        
        return Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($from, $to) {
            // Try multiple APIs in order of reliability
            $rate = $this->fetchFromExchangeRateApi($from, $to);
            
            if ($rate === null) {
                $rate = $this->fetchFromFrankfurter($from, $to);
            }
            
            if ($rate !== null) {
                // Update database for future use
                $this->updateDatabaseRate($to, $rate, $from);
            }
            
            return $rate;
        });
    }

    /**
     * Fetch from exchangerate-api.com (more accurate, uses multiple sources)
     */
    protected function fetchFromExchangeRateApi(string $from, string $to): ?float
    {
        try {
            // Free tier: api.exchangerate-api.com/v4/latest/{base}
            $response = Http::timeout(10)
                ->get("https://api.exchangerate-api.com/v4/latest/{$from}");
            
            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['rates'][$to])) {
                    return (float) $data['rates'][$to];
                }
            }
            
            Log::warning('ExchangeRate-API failed', [
                'from' => $from,
                'to' => $to,
                'response' => $response->status()
            ]);
            
            return null;
            
        } catch (\Exception $e) {
            Log::warning('ExchangeRate-API exception', [
                'from' => $from,
                'to' => $to,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Fetch from frankfurter.app (fallback, uses ECB data)
     */
    protected function fetchFromFrankfurter(string $from, string $to): ?float
    {
        try {
            $response = Http::timeout(10)
                ->get("https://api.frankfurter.app/latest", [
                    'from' => $from,
                    'to' => $to
                ]);
            
            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['rates'][$to])) {
                    return (float) $data['rates'][$to];
                }
            }
            
            return null;
            
        } catch (\Exception $e) {
            Log::warning('Frankfurter API exception', [
                'from' => $from,
                'to' => $to,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Update database with fetched rate
     */
    protected function updateDatabaseRate(string $code, float $rate, string $baseCode = 'USD'): void
    {
        try {
            // Only update if base is USD (our standard)
            if ($baseCode !== 'USD') {
                return;
            }
            
            Currency::where('code', $code)->update([
                'exchange_rate' => $rate,
                'updated_at' => now()
            ]);
            
        } catch (\Exception $e) {
            Log::warning('Failed to update database rate', [
                'code' => $code,
                'rate' => $rate,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Default fallback rates (hardcoded)
     */
    protected function getDefaultRate(string $from, string $to): float
    {
        // Default rates relative to USD
        $defaultRates = [
            'USD' => 1,
            'KES' => 129,
            'EUR' => 0.92,
            'GBP' => 0.79,
            'ZAR' => 18.5,
            'NGN' => 1550,
            'TZS' => 2500,
            'UGX' => 3750,
            'RWF' => 1250,
            'AED' => 3.67,
            'INR' => 83,
            'CNY' => 7.2,
            'JPY' => 148,
            'AUD' => 1.53,
            'CAD' => 1.35,
        ];
        
        $fromRate = $defaultRates[$from] ?? 1;
        $toRate = $defaultRates[$to] ?? 1;
        
        return $toRate / $fromRate;
    }

    /**
     * Convert amount from one currency to another
     */
    public function convert(float $amount, string $from, string $to): float
    {
        $rate = $this->getRate($from, $to);
        return round($amount * $rate, 2);
    }

    /**
     * Get rate to KES (convenience method for M-Pesa)
     */
    public function getKesRate(string $fromCurrency): float
    {
        return $this->getRate($fromCurrency, 'KES');
    }

    /**
     * Convert to KES (convenience method for M-Pesa)
     */
    public function convertToKes(float $amount, string $fromCurrency): int
    {
        // M-Pesa only accepts whole numbers
        return (int) round($this->convert($amount, $fromCurrency, 'KES'));
    }

    /**
     * Fetch and update all currency rates from API
     */
    public function updateAllRates(): array
    {
        $results = ['success' => [], 'failed' => []];
        
        $currencies = Currency::where('is_active', true)
            ->where('code', '!=', 'USD')
            ->get();
        
        // First, fetch all rates from the better API in one call
        try {
            $response = Http::timeout(15)
                ->get("https://api.exchangerate-api.com/v4/latest/USD");
            
            if ($response->successful()) {
                $data = $response->json();
                $apiRates = $data['rates'] ?? [];
                
                foreach ($currencies as $currency) {
                    if (isset($apiRates[$currency->code])) {
                        $currency->exchange_rate = $apiRates[$currency->code];
                        $currency->save();
                        $results['success'][] = $currency->code;
                    } else {
                        $results['failed'][] = $currency->code;
                    }
                }
            } else {
                // Fallback to individual requests
                foreach ($currencies as $currency) {
                    $rate = $this->fetchFromExchangeRateApi('USD', $currency->code);
                    if ($rate !== null) {
                        $currency->exchange_rate = $rate;
                        $currency->save();
                        $results['success'][] = $currency->code;
                    } else {
                        $results['failed'][] = $currency->code;
                    }
                    usleep(100000); // 100ms delay
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to fetch bulk exchange rates', ['error' => $e->getMessage()]);
            
            // Try individual currency updates as fallback
            foreach ($currencies as $currency) {
                try {
                    $rate = $this->fetchFromExchangeRateApi('USD', $currency->code);
                    if ($rate !== null) {
                        $currency->exchange_rate = $rate;
                        $currency->save();
                        $results['success'][] = $currency->code;
                    } else {
                        $results['failed'][] = $currency->code;
                    }
                } catch (\Exception $e2) {
                    $results['failed'][] = $currency->code;
                }
            }
        }
        
        // Clear all exchange rate cache
        $this->clearCache();
        
        return $results;
    }

    /**
     * Clear exchange rate cache
     */
    public function clearCache(): void
    {
        // Clear the main cache key pattern
        Cache::forget(self::CACHE_KEY);
        
        // Clear individual rate caches
        $currencies = Currency::where('is_active', true)->pluck('code');
        foreach ($currencies as $from) {
            foreach ($currencies as $to) {
                Cache::forget(self::CACHE_KEY . "_{$from}_{$to}");
            }
        }
    }
}
