<?php
/**
 * Update Mock Prices ($1000) Script
 * 
 * Finds all deals with mock price of $1000 and updates them with real prices
 * from Duffel API or regional estimates.
 * 
 * Usage: php scripts/update_mock_prices.php [--dry-run] [--estimates]
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

// Parse arguments
$dryRun = in_array('--dry-run', $argv);
$useEstimates = in_array('--estimates', $argv);

echo "===========================================\n";
echo "Update Mock Prices (\$1000) Script\n";
echo "===========================================\n";
echo "Mode: " . ($dryRun ? "DRY RUN (no changes)" : "LIVE") . "\n";
echo "Estimates: " . ($useEstimates ? "Yes (fallback for API failures)" : "No") . "\n";
echo "-------------------------------------------\n\n";

// Count mock prices
$mockDeals = DB::table('deals')
    ->where('price', 1000)
    ->select('id', 'from_code', 'to_code', 'dest_country', 'destination', 'price')
    ->get();

$totalDeals = DB::table('deals')->count();

echo "Found " . count($mockDeals) . " deals with mock price \$1000 (out of {$totalDeals} total)\n\n";

if (count($mockDeals) === 0) {
    echo "✓ No mock prices to update!\n";
    exit(0);
}

// Regional price estimates by continent pairs
$continentPrices = [
    // Africa to other continents
    'africa-europe' => ['min' => 350, 'max' => 600],
    'africa-asia' => ['min' => 500, 'max' => 900],
    'africa-north_america' => ['min' => 700, 'max' => 1200],
    'africa-south_america' => ['min' => 800, 'max' => 1400],
    'africa-oceania' => ['min' => 900, 'max' => 1600],
    'africa-africa' => ['min' => 150, 'max' => 400],
    
    // Europe to other continents
    'europe-asia' => ['min' => 400, 'max' => 800],
    'europe-north_america' => ['min' => 350, 'max' => 700],
    'europe-south_america' => ['min' => 600, 'max' => 1000],
    'europe-oceania' => ['min' => 800, 'max' => 1400],
    'europe-europe' => ['min' => 80, 'max' => 300],
    
    // Asia
    'asia-north_america' => ['min' => 500, 'max' => 1000],
    'asia-south_america' => ['min' => 900, 'max' => 1500],
    'asia-oceania' => ['min' => 300, 'max' => 700],
    'asia-asia' => ['min' => 150, 'max' => 500],
    
    // Americas
    'north_america-south_america' => ['min' => 400, 'max' => 800],
    'north_america-oceania' => ['min' => 600, 'max' => 1200],
    'north_america-north_america' => ['min' => 150, 'max' => 400],
    'south_america-oceania' => ['min' => 900, 'max' => 1500],
    'south_america-south_america' => ['min' => 200, 'max' => 500],
    
    // Oceania
    'oceania-oceania' => ['min' => 200, 'max' => 500],
];

// Country to continent mapping
$countryContinent = [
    // Africa
    'kenya' => 'africa', 'tanzania' => 'africa', 'uganda' => 'africa', 'rwanda' => 'africa',
    'ethiopia' => 'africa', 'south africa' => 'africa', 'egypt' => 'africa', 'morocco' => 'africa',
    'nigeria' => 'africa', 'ghana' => 'africa', 'senegal' => 'africa', 'tunisia' => 'africa',
    'algeria' => 'africa', 'namibia' => 'africa', 'botswana' => 'africa', 'zimbabwe' => 'africa',
    'mozambique' => 'africa', 'zambia' => 'africa', 'malawi' => 'africa', 'mauritius' => 'africa',
    'seychelles' => 'africa', 'madagascar' => 'africa', 'democratic republic of the congo' => 'africa',
    'ivory coast' => 'africa', 'cameroon' => 'africa', 'angola' => 'africa',
    
    // Europe
    'united kingdom' => 'europe', 'france' => 'europe', 'germany' => 'europe', 'italy' => 'europe',
    'spain' => 'europe', 'portugal' => 'europe', 'netherlands' => 'europe', 'belgium' => 'europe',
    'switzerland' => 'europe', 'austria' => 'europe', 'greece' => 'europe', 'poland' => 'europe',
    'czech republic' => 'europe', 'sweden' => 'europe', 'norway' => 'europe', 'denmark' => 'europe',
    'finland' => 'europe', 'ireland' => 'europe', 'hungary' => 'europe', 'romania' => 'europe',
    'croatia' => 'europe', 'turkey' => 'europe', 'russia' => 'europe', 'ukraine' => 'europe',
    'iceland' => 'europe', 'malta' => 'europe', 'cyprus' => 'europe', 'luxembourg' => 'europe',
    
    // Asia
    'japan' => 'asia', 'china' => 'asia', 'south korea' => 'asia', 'india' => 'asia',
    'thailand' => 'asia', 'vietnam' => 'asia', 'indonesia' => 'asia', 'malaysia' => 'asia',
    'singapore' => 'asia', 'philippines' => 'asia', 'uae' => 'asia', 'united arab emirates' => 'asia',
    'qatar' => 'asia', 'saudi arabia' => 'asia', 'israel' => 'asia', 'jordan' => 'asia',
    'lebanon' => 'asia', 'oman' => 'asia', 'bahrain' => 'asia', 'kuwait' => 'asia',
    'pakistan' => 'asia', 'bangladesh' => 'asia', 'sri lanka' => 'asia', 'nepal' => 'asia',
    'maldives' => 'asia', 'cambodia' => 'asia', 'myanmar' => 'asia', 'laos' => 'asia',
    'taiwan' => 'asia', 'hong kong' => 'asia', 'macau' => 'asia', 'mongolia' => 'asia',
    'azerbaijan' => 'asia', 'georgia' => 'asia', 'armenia' => 'asia', 'kazakhstan' => 'asia',
    
    // North America
    'united states' => 'north_america', 'usa' => 'north_america', 'canada' => 'north_america',
    'mexico' => 'north_america', 'costa rica' => 'north_america', 'panama' => 'north_america',
    'cuba' => 'north_america', 'jamaica' => 'north_america', 'bahamas' => 'north_america',
    'dominican republic' => 'north_america', 'puerto rico' => 'north_america',
    'guatemala' => 'north_america', 'honduras' => 'north_america', 'el salvador' => 'north_america',
    'nicaragua' => 'north_america', 'belize' => 'north_america',
    
    // South America
    'brazil' => 'south_america', 'argentina' => 'south_america', 'chile' => 'south_america',
    'peru' => 'south_america', 'colombia' => 'south_america', 'ecuador' => 'south_america',
    'venezuela' => 'south_america', 'bolivia' => 'south_america', 'paraguay' => 'south_america',
    'uruguay' => 'south_america',
    
    // Oceania
    'australia' => 'oceania', 'new zealand' => 'oceania', 'fiji' => 'oceania',
    'papua new guinea' => 'oceania', 'samoa' => 'oceania', 'tonga' => 'oceania',
    'vanuatu' => 'oceania', 'solomon islands' => 'oceania', 'french polynesia' => 'oceania',
    'new caledonia' => 'oceania', 'guam' => 'oceania',
];

// African airport codes (origin airports are mostly in Africa for this dataset)
$africanAirports = ['NBO', 'JNB', 'CPT', 'ADD', 'DAR', 'EBB', 'KGL', 'LOS', 'ACC', 'CMN', 'CAI', 'TUN', 'ALG'];

function getContinent($country) {
    global $countryContinent;
    $country = strtolower(trim($country ?? ''));
    return $countryContinent[$country] ?? 'europe'; // Default to Europe
}

function getOriginContinent($airportCode) {
    global $africanAirports;
    return in_array(strtoupper($airportCode), $africanAirports) ? 'africa' : 'europe';
}

function getRegionalEstimate($fromCode, $destCountry) {
    global $continentPrices;
    
    $originContinent = getOriginContinent($fromCode);
    $destContinent = getContinent($destCountry);
    
    // Try both directions for the key
    $key1 = "{$originContinent}-{$destContinent}";
    $key2 = "{$destContinent}-{$originContinent}";
    
    $range = $continentPrices[$key1] ?? $continentPrices[$key2] ?? ['min' => 400, 'max' => 800];
    
    // Generate a realistic price within the range
    return rand($range['min'], $range['max']);
}

function getDuffelPrice($fromCode, $toCode) {
    $duffelToken = env('DUFFEL_ACCESS_TOKEN');
    if (!$duffelToken) {
        return null;
    }
    
    $departureDate = now()->addDays(30)->format('Y-m-d');
    
    try {
        $response = Http::timeout(20)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $duffelToken,
                'Duffel-Version' => 'v2',
                'Content-Type' => 'application/json',
            ])
            ->post('https://api.duffel.com/air/offer_requests', [
                'data' => [
                    'slices' => [
                        [
                            'origin' => $fromCode,
                            'destination' => $toCode,
                            'departure_date' => $departureDate,
                        ]
                    ],
                    'passengers' => [
                        ['type' => 'adult']
                    ],
                    'cabin_class' => 'economy',
                    'return_offers' => true,
                    'max_connections' => 2,
                ]
            ]);
        
        if ($response->successful()) {
            $data = $response->json();
            $offers = $data['data']['offers'] ?? [];
            
            if (!empty($offers)) {
                // Get the cheapest offer
                $prices = array_map(function($offer) {
                    return floatval($offer['total_amount'] ?? 0);
                }, $offers);
                
                $minPrice = min(array_filter($prices));
                if ($minPrice > 0) {
                    return round($minPrice, 2);
                }
            }
        }
    } catch (\Exception $e) {
        // Timeout or other error
        return null;
    }
    
    return null;
}

// Process deals
$updated = 0;
$estimated = 0;
$failed = 0;

foreach ($mockDeals as $index => $deal) {
    $progress = ($index + 1) . "/" . count($mockDeals);
    echo "[{$progress}] [{$deal->id}] {$deal->from_code} -> {$deal->to_code} ({$deal->dest_country})... ";
    
    $newPrice = null;
    $source = '';
    
    // Try Duffel API first
    $newPrice = getDuffelPrice($deal->from_code, $deal->to_code);
    
    if ($newPrice) {
        $source = 'duffel';
    } elseif ($useEstimates) {
        // Fall back to regional estimate
        $newPrice = getRegionalEstimate($deal->from_code, $deal->dest_country);
        $source = 'estimate';
    }
    
    if ($newPrice) {
        if (!$dryRun) {
            DB::table('deals')
                ->where('id', $deal->id)
                ->update(['price' => $newPrice]);
        }
        
        if ($source === 'duffel') {
            echo "✓ \${$newPrice} ({$source})\n";
            $updated++;
        } else {
            echo "≈ \${$newPrice} ({$source})\n";
            $estimated++;
        }
    } else {
        echo "✗ No price found\n";
        $failed++;
    }
    
    // Small delay to avoid rate limiting
    usleep(100000); // 100ms
}

echo "\n===========================================\n";
echo "Summary:\n";
echo "  ✓ Updated with real prices: {$updated}\n";
echo "  ≈ Updated with estimates: {$estimated}\n";
echo "  ✗ Failed: {$failed}\n";
if ($dryRun) {
    echo "\n[DRY RUN - No changes were made]\n";
}
echo "===========================================\n";
