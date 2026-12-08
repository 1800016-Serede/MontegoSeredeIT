<?php
/**
 * Quick verification script
 */
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Deal;

echo "=== Cached Price Verification ===\n\n";

$withoutCached = Deal::whereNull('cached_price')->count();
$withCached = Deal::whereNotNull('cached_price')->count();
$total = Deal::count();

echo "Deals without cached_price: {$withoutCached}\n";
echo "Deals with cached_price: {$withCached}\n";
echo "Total deals: {$total}\n\n";

echo "Sample deals with cached prices:\n";
echo str_repeat('-', 60) . "\n";

Deal::whereNotNull('cached_price')
    ->inRandomOrder()
    ->limit(10)
    ->get()
    ->each(function($d) {
        echo "{$d->from_code} -> {$d->to_code} ({$d->dest_country})\n";
        echo "  cached_price: \${$d->cached_price}, price: \${$d->price}\n";
    });

echo "\nPrice distribution:\n";
echo str_repeat('-', 60) . "\n";

$priceRanges = [
    '< $200' => Deal::whereNotNull('cached_price')->where('cached_price', '<', 200)->count(),
    '$200-$400' => Deal::whereNotNull('cached_price')->whereBetween('cached_price', [200, 400])->count(),
    '$400-$600' => Deal::whereNotNull('cached_price')->whereBetween('cached_price', [400, 600])->count(),
    '$600-$800' => Deal::whereNotNull('cached_price')->whereBetween('cached_price', [600, 800])->count(),
    '$800-$1000' => Deal::whereNotNull('cached_price')->whereBetween('cached_price', [800, 1000])->count(),
    '> $1000' => Deal::whereNotNull('cached_price')->where('cached_price', '>', 1000)->count(),
];

foreach ($priceRanges as $range => $count) {
    $bar = str_repeat('█', intval($count / 500));
    echo sprintf("%-12s %5d %s\n", $range, $count, $bar);
}
