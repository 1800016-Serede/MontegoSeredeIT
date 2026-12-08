<?php
/**
 * Backfill deal images using viator_destination_id (correct approach)
 * 
 * Usage: php scripts/backfill_deal_images_v2.php [limit] [--dry-run]
 */

require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Deal;
use App\Services\ViatorService;
use Illuminate\Support\Facades\Log;

$limit = isset($argv[1]) && is_numeric($argv[1]) ? (int)$argv[1] : 100;
$dryRun = in_array('--dry-run', $argv);

echo "=== Backfilling Deal Images using Viator Destination IDs ===\n";
echo "Limit: $limit | Dry Run: " . ($dryRun ? 'Yes' : 'No') . "\n\n";

// Get unique viator_destination_ids without images
$destIds = Deal::whereNotNull('viator_destination_id')
    ->where(function($q) {
        $q->whereNull('viator_image_url')
          ->orWhere('viator_image_url', '');
    })
    ->select('viator_destination_id', 'destination')
    ->distinct()
    ->limit($limit)
    ->get();

echo "Found {$destIds->count()} unique Viator destination IDs without images\n\n";

if ($destIds->isEmpty()) {
    echo "No destinations need images!\n";
    exit(0);
}

$viatorService = app(ViatorService::class);
$updated = 0;
$failed = 0;
$rateLimitDelay = 300000; // 300ms between API calls to avoid rate limits

// Cache for destination images
$imageCache = [];

foreach ($destIds as $index => $destRow) {
    $viatorId = $destRow->viator_destination_id;
    $destination = $destRow->destination;
    
    echo sprintf("[%d/%d] %s (Viator ID: %s)...", $index + 1, $destIds->count(), $destination, $viatorId);
    
    // Check cache first
    if (isset($imageCache[$viatorId])) {
        $imageUrl = $imageCache[$viatorId];
        echo " (cached)";
    } else {
        $imageUrl = null;
        
        // Fetch from Viator API using destination_id
        try {
            $results = $viatorService->searchActivities([
                'destination_id' => $viatorId,
                'limit' => 5, // Get a few to find one with image
            ]);
            
            $activities = $results['data'] ?? [];
            foreach ($activities as $activity) {
                if (!empty($activity['image'])) {
                    $imageUrl = $activity['image'];
                    break;
                }
            }
            
            usleep($rateLimitDelay);
        } catch (\Exception $e) {
            echo " [Error: " . $e->getMessage() . "]";
        }
        
        // Cache the result
        $imageCache[$viatorId] = $imageUrl;
    }
    
    if ($imageUrl) {
        if (!$dryRun) {
            // Update all deals with this viator_destination_id
            $affectedCount = Deal::where('viator_destination_id', $viatorId)
                ->where(function($q) {
                    $q->whereNull('viator_image_url')
                      ->orWhere('viator_image_url', '');
                })
                ->update(['viator_image_url' => $imageUrl]);
            
            echo " ✓ Updated ($affectedCount deals)\n";
            $updated += $affectedCount;
        } else {
            $count = Deal::where('viator_destination_id', $viatorId)
                ->where(function($q) {
                    $q->whereNull('viator_image_url')
                      ->orWhere('viator_image_url', '');
                })
                ->count();
            echo " [DRY-RUN] Would update $count deals\n";
            $updated += $count;
        }
    } else {
        echo " ✗ No image found\n";
        $failed++;
    }
}

echo "\n=== Summary ===\n";
echo "Processed: {$destIds->count()} unique Viator destination IDs\n";
echo "Updated: $updated deals\n";
echo "Failed: $failed destinations\n";

// Show remaining
$remaining = Deal::where(function($q) {
    $q->whereNull('viator_image_url')
      ->orWhere('viator_image_url', '');
})->count();
echo "Remaining without images: $remaining\n";
