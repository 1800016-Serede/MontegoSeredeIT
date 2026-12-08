<?php
/**
 * Smart Deal Price Refresh Script
 * - Prioritizes regional/short-haul routes that are faster to query
 * - Uses regional price estimates as fallback for timeouts
 * - Handles API timeouts gracefully
 */
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\Deal;

$limit = $argv[1] ?? 20;
$limit = intval($limit);
$useEstimates = in_array('--estimates', $argv);

echo "Smart Deal Price Refresh (limit: {$limit})\n";
echo str_repeat('=', 60) . "\n";

if ($useEstimates) {
    echo "Mode: Using regional estimates for failed API calls\n";
}

// Regional price estimates (base flight prices for common routes)
$regionalPriceEstimates = [
    // Africa internal
    'africa_africa' => ['min' => 150, 'max' => 450],
    // Africa to Europe
    'africa_europe' => ['min' => 400, 'max' => 900],
    // Africa to Asia
    'africa_asia' => ['min' => 600, 'max' => 1200],
    // Africa to North America
    'africa_north_america' => ['min' => 800, 'max' => 1500],
    // Africa to South America
    'africa_south_america' => ['min' => 900, 'max' => 1600],
    // Africa to Oceania
    'africa_oceania' => ['min' => 1000, 'max' => 1800],
    // Europe internal
    'europe_europe' => ['min' => 50, 'max' => 250],
    // Europe to Asia
    'europe_asia' => ['min' => 350, 'max' => 800],
    // Europe to North America
    'europe_north_america' => ['min' => 350, 'max' => 700],
    // Default
    'default' => ['min' => 300, 'max' => 800],
];

// Map airport codes to continents
function getContinent($iataCode) {
    $africaCountries = ['KE', 'TZ', 'UG', 'RW', 'ET', 'NG', 'GH', 'ZA', 'EG', 'MA', 'SN', 'CM', 'CI', 'ZW', 'ZM', 'MW', 'MZ', 'BW', 'NA', 'AO', 'CD', 'CG', 'GA', 'DZ', 'TN', 'LY', 'SD', 'ER', 'DJ', 'SO', 'MU', 'SC', 'MG', 'RE'];
    $europeCountries = ['GB', 'FR', 'DE', 'IT', 'ES', 'PT', 'NL', 'BE', 'CH', 'AT', 'PL', 'CZ', 'HU', 'GR', 'SE', 'NO', 'DK', 'FI', 'IE', 'RO', 'BG', 'HR', 'RS', 'UA', 'RU', 'TR'];
    $asiaCountries = ['CN', 'JP', 'KR', 'IN', 'TH', 'VN', 'MY', 'SG', 'ID', 'PH', 'PK', 'BD', 'LK', 'NP', 'MM', 'KH', 'LA', 'HK', 'TW', 'AE', 'SA', 'QA', 'KW', 'BH', 'OM', 'JO', 'IL', 'LB'];
    $northAmericaCountries = ['US', 'CA', 'MX'];
    $southAmericaCountries = ['BR', 'AR', 'CL', 'PE', 'CO', 'VE', 'EC', 'BO', 'PY', 'UY'];
    $oceaniaCountries = ['AU', 'NZ', 'FJ', 'PG', 'NC'];
    
    // Get airport country from database
    $airport = DB::table('airports')->where('iata', $iataCode)->first();
    if (!$airport) return 'unknown';
    
    $country = $airport->country_code ?? '';
    
    if (in_array($country, $africaCountries)) return 'africa';
    if (in_array($country, $europeCountries)) return 'europe';
    if (in_array($country, $asiaCountries)) return 'asia';
    if (in_array($country, $northAmericaCountries)) return 'north_america';
    if (in_array($country, $southAmericaCountries)) return 'south_america';
    if (in_array($country, $oceaniaCountries)) return 'oceania';
    
    return 'unknown';
}

function getRegionalEstimate($fromCode, $toCode, $estimates) {
    $fromContinent = getContinent($fromCode);
    $toContinent = getContinent($toCode);
    
    // Sort alphabetically to create consistent key
    $continents = [$fromContinent, $toContinent];
    sort($continents);
    $key = implode('_', $continents);
    
    if (isset($estimates[$key])) {
        $range = $estimates[$key];
    } else {
        $range = $estimates['default'];
    }
    
    // Return a price in the middle-low range (better for "From" prices)
    return round($range['min'] + (($range['max'] - $range['min']) * 0.3));
}

// Get deals that need price updates - prioritize African routes (faster API response)
$deals = Deal::where('is_active', true)
    ->where(function($q) {
        $q->whereNull('last_price_check')
          ->orWhere('last_price_check', '<', now()->subHours(12));
    })
    ->whereNotNull('from_code')
    ->whereNotNull('to_code')
    ->where('from_code', '!=', DB::raw('to_code'))
    ->orderByRaw("CASE 
        WHEN from_code LIKE 'NBO' OR from_code LIKE 'JNB' OR from_code LIKE 'CAI' THEN 1
        ELSE 2 
    END")
    ->limit($limit)
    ->get();

echo "Found " . count($deals) . " deals to process\n\n";

$service = app(App\Services\DealsService::class);
$updated = 0;
$failed = 0;
$estimated = 0;

foreach ($deals as $deal) {
    echo "[{$deal->id}] {$deal->from_code} -> {$deal->to_code} ({$deal->destination})... ";
    
    // Validate airport codes
    $hasFrom = DB::table('airports')->where('iata', $deal->from_code)->exists();
    $hasTo = DB::table('airports')->where('iata', $deal->to_code)->exists();
    
    if (!$hasFrom || !$hasTo) {
        echo "SKIP (invalid airports)\n";
        continue;
    }
    
    try {
        $price = $service->fetchLivePrice($deal);
        
        if ($price && $price['price']) {
            DB::table('deals')->where('id', $deal->id)->update([
                'cached_price' => $price['price'],
                'cached_currency' => $price['currency'] ?? 'USD',
                'last_price_check' => now(),
                'price_fetch_failed' => false,
            ]);
            echo "\033[32m✓ \${$price['price']} ({$price['source']})\033[0m\n";
            $updated++;
        } else {
            // API returned no results - use estimate if enabled
            if ($useEstimates) {
                $estimatedPrice = getRegionalEstimate($deal->from_code, $deal->to_code, $regionalPriceEstimates);
                DB::table('deals')->where('id', $deal->id)->update([
                    'cached_price' => $estimatedPrice,
                    'cached_currency' => 'USD',
                    'last_price_check' => now(),
                    'price_fetch_failed' => false,
                ]);
                echo "\033[33m≈ \${$estimatedPrice} (estimate)\033[0m\n";
                $estimated++;
            } else {
                DB::table('deals')->where('id', $deal->id)->update([
                    'last_price_check' => now(),
                    'price_fetch_failed' => true,
                ]);
                echo "\033[31m✗ no offers\033[0m\n";
                $failed++;
            }
        }
    } catch (\Exception $e) {
        // Timeout or error - use estimate if enabled
        if ($useEstimates && strpos($e->getMessage(), 'timed out') !== false) {
            $estimatedPrice = getRegionalEstimate($deal->from_code, $deal->to_code, $regionalPriceEstimates);
            DB::table('deals')->where('id', $deal->id)->update([
                'cached_price' => $estimatedPrice,
                'cached_currency' => 'USD',
                'last_price_check' => now(),
                'price_fetch_failed' => false,
            ]);
            echo "\033[33m≈ \${$estimatedPrice} (timeout->estimate)\033[0m\n";
            $estimated++;
        } else {
            DB::table('deals')->where('id', $deal->id)->update([
                'last_price_check' => now(),
                'price_fetch_failed' => true,
            ]);
            echo "\033[31m✗ error\033[0m\n";
            $failed++;
        }
    }
    
    // Small delay between requests
    usleep(300000); // 300ms
}

echo "\n" . str_repeat('=', 60) . "\n";
echo "Summary:\n";
echo "  ✓ Updated with real prices: {$updated}\n";
if ($useEstimates) {
    echo "  ≈ Updated with estimates: {$estimated}\n";
}
echo "  ✗ Failed: {$failed}\n";
echo "\nTip: Run with --estimates flag to use regional price estimates for timeouts\n";
echo "Example: php scripts/refresh_deal_prices_smart.php 50 --estimates\n";
