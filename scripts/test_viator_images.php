<?php
/**
 * Quick test of Viator API image fetching
 */
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\ViatorService;
use App\Models\Deal;
use App\Models\Provider;

// Check Viator provider status
$provider = Provider::where('name', 'LIKE', '%viator%')->orWhere('name', 'LIKE', '%Viator%')->first();
echo "=== Viator Provider Status ===\n";
if ($provider) {
    echo "Name: $provider->name\n";
    echo "Active: " . ($provider->is_active ? 'Yes' : 'No') . "\n";
    echo "Endpoint: $provider->endpoint\n";
    echo "Has API Key: " . (!empty($provider->api_key) ? 'Yes' : 'No') . "\n";
} else {
    echo "No Viator provider found!\n";
}
echo "\n";

$viatorService = app(ViatorService::class);

// Test destinations
$testDestinations = ['Paris', 'Tokyo', 'New York', 'Nairobi', 'Cape Town'];

foreach ($testDestinations as $dest) {
    echo "Testing: $dest\n";
    
    $results = $viatorService->searchActivities([
        'destination' => $dest,
        'limit' => 3,
    ]);
    
    echo "  API count: " . ($results['api_count'] ?? 0) . "\n";
    echo "  DB count: " . ($results['database_count'] ?? 0) . "\n";
    
    $activities = $results['data'] ?? [];
    if (!empty($activities)) {
        $first = $activities[0];
        echo "  First activity: " . ($first['name'] ?? $first['title'] ?? 'N/A') . "\n";
        echo "  Image: " . ($first['image'] ?? 'NO IMAGE') . "\n";
    } else {
        echo "  No activities found\n";
    }
    echo "\n";
}

// Check how many deals already have viator images
echo "=== Deal Image Stats ===\n";
echo "Total deals: " . Deal::count() . "\n";
echo "With viator_image_url: " . Deal::whereNotNull('viator_image_url')->where('viator_image_url', '!=', '')->count() . "\n";

// Show sample of images
echo "\nSample viator_image_url values:\n";
$samples = Deal::whereNotNull('viator_image_url')->where('viator_image_url', '!=', '')->limit(3)->get(['destination', 'viator_image_url']);
foreach ($samples as $s) {
    echo "  $s->destination: $s->viator_image_url\n";
}
