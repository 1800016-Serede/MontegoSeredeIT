<?php
/**
 * Batch Update Cached Prices Script
 * 
 * Fast bulk update using regional estimates only (no API calls).
 * Use this when you need to quickly populate cached prices for many deals.
 * 
 * Usage: php scripts/batch_update_cached_prices.php [batch_size] [--dry-run]
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Deal;

$batchSize = isset($argv[1]) && is_numeric($argv[1]) ? intval($argv[1]) : 1000;
$dryRun = in_array('--dry-run', $argv);

echo "===========================================\n";
echo "Batch Update Cached Prices (Estimates Only)\n";
echo "===========================================\n";
echo "Batch Size: {$batchSize}\n";
echo "Mode: " . ($dryRun ? "DRY RUN" : "LIVE") . "\n";
echo "-------------------------------------------\n\n";

// Regional price estimates by continent pairs
$continentPrices = [
    'africa-europe' => ['min' => 350, 'max' => 600],
    'africa-asia' => ['min' => 500, 'max' => 900],
    'africa-north_america' => ['min' => 700, 'max' => 1200],
    'africa-south_america' => ['min' => 800, 'max' => 1400],
    'africa-oceania' => ['min' => 900, 'max' => 1600],
    'africa-africa' => ['min' => 150, 'max' => 400],
    'europe-asia' => ['min' => 400, 'max' => 800],
    'europe-north_america' => ['min' => 350, 'max' => 700],
    'europe-south_america' => ['min' => 600, 'max' => 1000],
    'europe-oceania' => ['min' => 800, 'max' => 1400],
    'europe-europe' => ['min' => 80, 'max' => 300],
    'asia-north_america' => ['min' => 500, 'max' => 1000],
    'asia-south_america' => ['min' => 900, 'max' => 1500],
    'asia-oceania' => ['min' => 300, 'max' => 700],
    'asia-asia' => ['min' => 150, 'max' => 500],
    'north_america-south_america' => ['min' => 400, 'max' => 800],
    'north_america-oceania' => ['min' => 600, 'max' => 1200],
    'north_america-north_america' => ['min' => 150, 'max' => 400],
    'south_america-oceania' => ['min' => 900, 'max' => 1500],
    'south_america-south_america' => ['min' => 200, 'max' => 500],
    'oceania-oceania' => ['min' => 200, 'max' => 500],
];

$countryContinent = [
    // Africa
    'kenya' => 'africa', 'tanzania' => 'africa', 'uganda' => 'africa', 'rwanda' => 'africa',
    'ethiopia' => 'africa', 'south africa' => 'africa', 'egypt' => 'africa', 'morocco' => 'africa',
    'nigeria' => 'africa', 'ghana' => 'africa', 'senegal' => 'africa', 'tunisia' => 'africa',
    'algeria' => 'africa', 'namibia' => 'africa', 'botswana' => 'africa', 'zimbabwe' => 'africa',
    'mozambique' => 'africa', 'zambia' => 'africa', 'malawi' => 'africa', 'mauritius' => 'africa',
    'seychelles' => 'africa', 'madagascar' => 'africa', 'democratic republic of congo' => 'africa',
    'democratic republic of the congo' => 'africa', 'gabon' => 'africa', 'niger' => 'africa',
    'cape verde' => 'africa', 'liberia' => 'africa', 'angola' => 'africa', 'lesotho' => 'africa',
    // Europe
    'united kingdom' => 'europe', 'england' => 'europe', 'scotland' => 'europe', 'wales' => 'europe',
    'northern ireland' => 'europe', 'france' => 'europe', 'germany' => 'europe', 'italy' => 'europe',
    'spain' => 'europe', 'portugal' => 'europe', 'netherlands' => 'europe', 'belgium' => 'europe',
    'switzerland' => 'europe', 'austria' => 'europe', 'greece' => 'europe', 'poland' => 'europe',
    'czech republic' => 'europe', 'sweden' => 'europe', 'norway' => 'europe', 'denmark' => 'europe',
    'finland' => 'europe', 'ireland' => 'europe', 'hungary' => 'europe', 'romania' => 'europe',
    'croatia' => 'europe', 'turkey' => 'europe', 'russia' => 'europe', 'ukraine' => 'europe',
    'iceland' => 'europe', 'greenland' => 'europe', 'cyprus' => 'europe', 'latvia' => 'europe',
    'lithuania' => 'europe', 'montenegro' => 'europe', 'slovakia' => 'europe', 'moldova' => 'europe',
    'bulgaria' => 'europe', 'liechtenstein' => 'europe', 'luxembourg' => 'europe',
    // Asia  
    'japan' => 'asia', 'china' => 'asia', 'south korea' => 'asia', 'india' => 'asia',
    'thailand' => 'asia', 'vietnam' => 'asia', 'indonesia' => 'asia', 'malaysia' => 'asia',
    'singapore' => 'asia', 'philippines' => 'asia', 'uae' => 'asia', 'united arab emirates' => 'asia',
    'qatar' => 'asia', 'saudi arabia' => 'asia', 'israel' => 'asia', 'jordan' => 'asia',
    'azerbaijan' => 'asia', 'georgia' => 'asia', 'armenia' => 'asia', 'pakistan' => 'asia',
    'nepal' => 'asia', 'sri lanka' => 'asia', 'cambodia' => 'asia', 'laos' => 'asia',
    'brunei' => 'asia', 'bhutan' => 'asia', 'uzbekistan' => 'asia', 'solomon islands' => 'asia',
    // North America
    'united states' => 'north_america', 'usa' => 'north_america', 'canada' => 'north_america',
    'mexico' => 'north_america', 'costa rica' => 'north_america', 'panama' => 'north_america',
    'cuba' => 'north_america', 'jamaica' => 'north_america', 'bahamas' => 'north_america',
    'dominican republic' => 'north_america', 'puerto rico' => 'north_america', 'belize' => 'north_america',
    'nicaragua' => 'north_america', 'aruba' => 'north_america', 'us virgin islands' => 'north_america',
    'trinidad and tobago' => 'north_america', 'st lucia' => 'north_america', 'st maarten' => 'north_america',
    'barbados' => 'north_america', 'guyana' => 'north_america',
    // South America
    'brazil' => 'south_america', 'argentina' => 'south_america', 'chile' => 'south_america',
    'peru' => 'south_america', 'colombia' => 'south_america', 'ecuador' => 'south_america',
    'venezuela' => 'south_america', 'bolivia' => 'south_america', 'uruguay' => 'south_america',
    // Oceania
    'australia' => 'oceania', 'new zealand' => 'oceania', 'fiji' => 'oceania',
];

$africanAirports = ['NBO', 'JNB', 'CPT', 'ADD', 'DAR', 'EBB', 'KGL', 'LOS', 'ACC', 'CMN', 'CAI', 'TUN', 'ALG'];

function getContinent($country) {
    global $countryContinent;
    $country = strtolower(trim($country ?? ''));
    return $countryContinent[$country] ?? 'europe';
}

function getOriginContinent($airportCode) {
    global $africanAirports;
    return in_array(strtoupper($airportCode), $africanAirports) ? 'africa' : 'europe';
}

function getRegionalEstimate($fromCode, $destCountry) {
    global $continentPrices;
    
    $originContinent = getOriginContinent($fromCode);
    $destContinent = getContinent($destCountry);
    
    $key1 = "{$originContinent}-{$destContinent}";
    $key2 = "{$destContinent}-{$originContinent}";
    
    $range = $continentPrices[$key1] ?? $continentPrices[$key2] ?? ['min' => 400, 'max' => 800];
    
    return rand($range['min'], $range['max']);
}

// Count and process
$totalNullCached = Deal::whereNull('cached_price')->count();
echo "Deals without cached_price: {$totalNullCached}\n\n";

if ($totalNullCached === 0) {
    echo "✓ All deals have cached prices!\n";
    exit(0);
}

$processed = 0;
$startTime = microtime(true);

Deal::whereNull('cached_price')
    ->select('id', 'from_code', 'to_code', 'dest_country')
    ->chunkById($batchSize, function ($deals) use (&$processed, $dryRun, $batchSize) {
        $updates = [];
        
        foreach ($deals as $deal) {
            $price = getRegionalEstimate($deal->from_code, $deal->dest_country);
            $updates[] = [
                'id' => $deal->id,
                'cached_price' => $price,
                'cached_currency' => 'USD',
                'last_price_check' => now(),
            ];
        }
        
        if (!$dryRun && !empty($updates)) {
            // Bulk update using CASE statement for efficiency
            $ids = array_column($updates, 'id');
            $cases = [];
            foreach ($updates as $u) {
                $cases[] = "WHEN {$u['id']} THEN {$u['cached_price']}";
            }
            $caseSql = implode(' ', $cases);
            $idList = implode(',', $ids);
            
            DB::statement("UPDATE deals SET cached_price = CASE id {$caseSql} END, cached_currency = 'USD', last_price_check = NOW() WHERE id IN ({$idList})");
        }
        
        $processed += count($deals);
        echo "Processed: {$processed} deals...\r";
    });

$elapsed = round(microtime(true) - $startTime, 2);

echo "\n\n===========================================\n";
echo "Summary:\n";
echo "  Processed: {$processed} deals\n";
echo "  Time: {$elapsed} seconds\n";
echo "  Rate: " . round($processed / max($elapsed, 0.1)) . " deals/sec\n";
if ($dryRun) {
    echo "\n[DRY RUN - No changes were made]\n";
}
echo "===========================================\n";
