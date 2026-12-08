<?php
/**
 * Check viator_destination_id in deals and fetch images using it
 */
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Deal;
use App\Services\ViatorService;
use Illuminate\Support\Facades\DB;

// Check deals with viator_destination_id
$withViatorId = Deal::whereNotNull('viator_destination_id')->count();
$withoutViatorId = Deal::whereNull('viator_destination_id')->count();
$withImage = Deal::whereNotNull('viator_image_url')->where('viator_image_url', '!=', '')->count();
$total = Deal::count();

echo "=== Deal Statistics ===\n";
echo "Total deals: $total\n";
echo "With viator_destination_id: $withViatorId\n";
echo "Without viator_destination_id: $withoutViatorId\n";
echo "With viator_image_url: $withImage\n";
echo "\n";

// Sample destinations with viator IDs
echo "=== Sample Viator Destination IDs ===\n";
$samples = Deal::whereNotNull('viator_destination_id')
    ->select('destination', 'viator_destination_id')
    ->distinct()
    ->limit(10)
    ->get();

foreach ($samples as $s) {
    echo "  {$s->destination}: {$s->viator_destination_id}\n";
}
echo "\n";

// Test fetching images directly by destination_id
echo "=== Testing Viator API with destination_id ===\n";
$viatorService = app(ViatorService::class);

// Get a deal with viator_destination_id
$testDeal = Deal::whereNotNull('viator_destination_id')->first();
if ($testDeal) {
    echo "Testing: {$testDeal->destination} (ID: {$testDeal->viator_destination_id})\n";
    
    $results = $viatorService->searchActivities([
        'destination_id' => $testDeal->viator_destination_id,
        'limit' => 3,
    ]);
    
    echo "  API count: " . ($results['api_count'] ?? 0) . "\n";
    echo "  DB count: " . ($results['database_count'] ?? 0) . "\n";
    
    if (!empty($results['data'])) {
        $first = $results['data'][0];
        echo "  First activity: " . ($first['name'] ?? $first['title'] ?? 'N/A') . "\n";
        echo "  Image: " . ($first['image'] ?? 'NO IMAGE') . "\n";
    } else {
        echo "  No activities found\n";
    }
}
