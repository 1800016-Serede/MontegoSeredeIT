<?php
/**
 * Backfill deal images from Viator API
 * 
 * Usage: php scripts/backfill_deal_images.php [limit] [--dry-run]
 */

require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Deal;
use App\Services\ViatorService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

$limit = isset($argv[1]) && is_numeric($argv[1]) ? (int)$argv[1] : 100;
$dryRun = in_array('--dry-run', $argv);

echo "=== Backfilling Deal Images from Viator ===\n";
echo "Limit: $limit | Dry Run: " . ($dryRun ? 'Yes' : 'No') . "\n\n";

// Get unique destinations without images
$destinations = Deal::whereNull('viator_image_url')
    ->whereNull('image')
    ->whereNotNull('destination')
    ->select('destination', 'country', 'dest_country')
    ->distinct()
    ->limit($limit)
    ->get();

echo "Found {$destinations->count()} unique destinations without images\n\n";

if ($destinations->isEmpty()) {
    echo "No destinations need images!\n";
    exit(0);
}

$viatorService = app(ViatorService::class);
$updated = 0;
$failed = 0;
$rateLimitDelay = 200000; // 200ms between API calls

// Cache for destination images to avoid duplicate API calls
$imageCache = [];

foreach ($destinations as $index => $destRow) {
    $destination = $destRow->destination;
    $country = $destRow->country ?? $destRow->dest_country;
    
    echo sprintf("[%d/%d] %s, %s...", $index + 1, $destinations->count(), $destination, $country ?? 'N/A');
    
    // Check cache first
    $cacheKey = strtolower(trim($destination));
    if (isset($imageCache[$cacheKey])) {
        $imageUrl = $imageCache[$cacheKey];
        echo " (cached)";
    } else {
        $imageUrl = null;
        
        // Try Viator API first
        try {
            $searchQuery = $destination;
            if ($country && strtolower($country) !== strtolower($destination)) {
                $searchQuery .= ', ' . $country;
            }
            
            $results = $viatorService->searchActivities([
                'destination' => $searchQuery,
                'limit' => 3,
            ]);
            
            $activities = $results['activities'] ?? [];
            foreach ($activities as $activity) {
                if (!empty($activity['image'])) {
                    $imageUrl = $activity['image'];
                    break;
                }
            }
            
            usleep($rateLimitDelay);
        } catch (\Exception $e) {
            echo " [Viator Error: " . $e->getMessage() . "]";
        }
        
        // Fallback to Unsplash if no Viator image
        if (!$imageUrl) {
            try {
                $unsplashKey = config('services.unsplash.access_key');
                if ($unsplashKey) {
                    $response = Http::timeout(5)->get('https://api.unsplash.com/search/photos', [
                        'query' => $destination . ' travel destination',
                        'per_page' => 1,
                        'orientation' => 'landscape',
                        'client_id' => $unsplashKey,
                    ]);
                    
                    if ($response->successful()) {
                        $data = $response->json();
                        if (!empty($data['results'][0]['urls']['regular'])) {
                            $imageUrl = $data['results'][0]['urls']['regular'];
                        }
                    }
                    usleep($rateLimitDelay);
                }
            } catch (\Exception $e) {
                echo " [Unsplash Error: " . $e->getMessage() . "]";
            }
        }
        
        // Cache the result (even if null)
        $imageCache[$cacheKey] = $imageUrl;
    }
    
    if ($imageUrl) {
        if (!$dryRun) {
            // Update all deals with this destination at once
            $affectedCount = Deal::where('destination', $destination)
                ->whereNull('viator_image_url')
                ->whereNull('image')
                ->update(['viator_image_url' => $imageUrl]);
            
            echo " ✓ Updated ($affectedCount deals)\n";
            $updated += $affectedCount;
        } else {
            echo " [DRY-RUN] Would update\n";
            $updated++;
        }
    } else {
        echo " ✗ No image found\n";
        $failed++;
    }
}

echo "\n=== Summary ===\n";
echo "Processed: {$destinations->count()} unique destinations\n";
echo "Updated: $updated deals\n";
echo "Failed: $failed destinations\n";

// Show remaining deals without images
$remaining = Deal::whereNull('viator_image_url')->whereNull('image')->count();
echo "Remaining without images: $remaining\n";
