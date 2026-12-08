<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Deal;
use Illuminate\Support\Facades\DB;

$startId = intval($argv[1] ?? 0);
$limit = intval($argv[2] ?? 200);

if ($startId <= 0) {
    echo "Usage: php refresh_east_africa_deal_prices_from.php <start_id> [limit=200]\n";
    exit(1);
}

echo "Resuming price refresh from deal id >= {$startId}, limit {$limit}...\n";

$deals = Deal::where('is_active', true)
    ->where(function($q){
        $q->where('geolocation_region', 'east_africa')
          ->orWhereRaw('LOWER(dest_country) = ?', ['kenya']);
    })
    ->where('id', '>=', $startId)
    ->where(function ($q){
        $q->whereNull('last_price_check')->orWhere('last_price_check', '<', now()->subHours(12));
    })
    ->orderBy('id')
    ->limit($limit)
    ->get();

$service = app(App\Services\DealsService::class);
$updated = 0;
$failed = 0;
$skipped = 0;

foreach ($deals as $deal) {
    // ensure airport existence
    $hasFrom = DB::table('airports')->where('iata', $deal->from_code)->exists();
    $hasTo = DB::table('airports')->where('iata', $deal->to_code)->exists();
    if (!($hasFrom && $hasTo && strlen($deal->from_code) === 3 && strlen($deal->to_code) === 3)) {
        echo "Skipping deal {$deal->id} ({$deal->destination}) due to invalid/missing airport codes: {$deal->from_code} -> {$deal->to_code}\n";
        $skipped++;
        DB::table('deals')->where('id', $deal->id)->update(['last_price_check' => now(), 'price_fetch_failed' => true]);
        continue;
    }

    // Skip same-origin
    if ($deal->from_code === $deal->to_code) {
        echo "Skipping deal {$deal->id} ({$deal->destination}) origin == destination: {$deal->from_code}\n";
        $skipped++;
        DB::table('deals')->where('id', $deal->id)->update(['last_price_check' => now(), 'price_fetch_failed' => true]);
        continue;
    }

    echo "Processing deal {$deal->id}: {$deal->from_code} -> {$deal->to_code} ({$deal->destination})...\n";
    $price = $service->fetchLivePrice($deal);

    if ($price && $price['price']) {
        DB::table('deals')->where('id', $deal->id)->update([
            'cached_price' => $price['price'],
            'cached_currency' => $price['currency'] ?? 'USD',
            'last_price_check' => now(),
            'price_fetch_failed' => false,
        ]);
        echo "  -> success: {$price['price']} {$price['currency']} (source: {$price['source']})\n";
        $updated++;
    } else {
        DB::table('deals')->where('id', $deal->id)->update([
            'last_price_check' => now(),
            'price_fetch_failed' => true,
        ]);
        echo "  -> no offers found or failed.\n";
        $failed++;
    }

    usleep(400000);
}

echo "Done. Updated: {$updated}, Failed: {$failed}, Skipped: {$skipped}\n";