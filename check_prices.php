<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Deal URL Test ===\n\n";

$deal = App\Models\Deal::whereNotNull('to_code')->first();
if ($deal) {
    echo "Deal: " . $deal->destination . "\n";
    echo "From: " . $deal->from_code . "\n";
    echo "To: " . $deal->to_code . "\n";
    echo "URL: " . $deal->search_url . "\n";
}

echo "\n=== Deals with Cached Prices ===\n\n";

$deals = App\Models\Deal::whereNotNull('cached_price')->take(10)->get();

foreach ($deals as $deal) {
    $destination = is_string($deal->destination) ? $deal->destination : 'Unknown';
    echo sprintf("%-25s -> %-15s \$%s %s\n", 
        $deal->origin_city ?? 'Any',
        $destination,
        number_format($deal->cached_price, 2),
        $deal->cache_currency ?? 'USD'
    );
}

echo "\n--- Summary ---\n";
echo "Total deals: " . App\Models\Deal::count() . "\n";
echo "With cached prices: " . App\Models\Deal::whereNotNull('cached_price')->count() . "\n";
echo "Without prices: " . App\Models\Deal::whereNull('cached_price')->count() . "\n";

// Show which one failed
$failed = App\Models\Deal::whereNull('cached_price')->first();
if ($failed) {
    $dest = is_string($failed->destination) ? $failed->destination : 'Unknown';
    echo "\nFailed to get price for: " . ($failed->origin_city ?? 'Any') . " -> " . $dest . "\n";
}
