<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Deal;

$limit = $argv[1] ?? 20;
$limit = intval($limit);

echo "Refreshing live prices for up to {$limit} deals with valid airports...\n";

$deals = Deal::where('is_active', true)
    ->where(function($q){
        $q->whereNull('last_price_check')->orWhere('last_price_check', '<', now()->subHours(12));
    })
    ->whereNotNull('from_code')
    ->whereNotNull('to_code')
    ->limit($limit)
    ->get();

$validDeals = [];
foreach ($deals as $d) {
    $hasFrom = DB::table('airports')->where('iata', $d->from_code)->exists();
    $hasTo = DB::table('airports')->where('iata', $d->to_code)->exists();
    if ($hasFrom && $hasTo && strlen($d->from_code) === 3 && strlen($d->to_code) === 3) {
        $validDeals[] = $d;
    } else {
        echo "Skipping deal {$d->id} ({$d->destination}) due to invalid/missing airport codes: {$d->from_code} -> {$d->to_code}\n";
    }
}

$service = app(App\Services\DealsService::class);
$updated = 0;
$failed = 0;
foreach ($validDeals as $deal) {
    // Skip if origin == destination (invalid slice)
    if ($deal->from_code === $deal->to_code) {
        echo "Skipping deal {$deal->id} ({$deal->destination}) because origin equals destination: {$deal->from_code} -> {$deal->to_code}\n";
        DB::table('deals')->where('id', $deal->id)->update([
            'last_price_check' => now(),
            'price_fetch_failed' => true,
        ]);
        $skipped++;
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
    // small sleep
    usleep(500000);
}

echo "Done. Updated: {$updated}, Failed: {$failed}\n";