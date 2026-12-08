<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Deal;
use App\Services\DealsService;
use Illuminate\Support\Facades\Log;

$ids = array_slice($argv, 1);
if (empty($ids)) {
    echo "Usage: php refresh_prices_for_ids.php <id1> <id2> ...\n";
    exit(1);
}

$service = app(DealsService::class);

foreach ($ids as $id) {
    $deal = Deal::find($id);
    if (! $deal) {
        echo "Deal {$id} not found, skipping.\n";
        continue;
    }

    echo "Refreshing deal {$deal->id}: {$deal->from_code} -> {$deal->to_code} ({$deal->destination})...\n";
    try {
        $priceInfo = $service->fetchLivePrice($deal);
        if ($priceInfo && isset($priceInfo['amount'])) {
            echo "  -> Updated cached_price: {$priceInfo['amount']} {$priceInfo['currency']}\n";
        } else {
            echo "  -> No live price available (skipped/failed).\n";
        }
    } catch (Exception $e) {
        echo "  -> Exception: " . $e->getMessage() . "\n";
    }
}

echo "Done.\n";
