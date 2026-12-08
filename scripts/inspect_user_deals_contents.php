<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$service = app(\App\Services\DealsService::class);
$deals = $service->getDealsForUser(null, 50);

echo "Total returned: " . count($deals) . "\n";

$countries = [];
$hasKenya = 0;
foreach ($deals as $d) {
    $countries[] = $d['country'] ?? '';
    if (stripos($d['country'] ?? '', 'kenya') !== false) $hasKenya++;
}
$countriesUnique = array_values(array_unique($countries));

echo "Unique destination countries in returned set: \n";
foreach ($countriesUnique as $c) echo " - {$c}\n";

echo "\nDeals with country containing 'Kenya': {$hasKenya}\n";

// Show top 20 destinations returned
echo "\nTop returned destinations (first 20):\n";
$i = 0;
foreach ($deals as $d) {
    if ($i++ >= 20) break;
    echo sprintf("%3d | %-40s | %-20s | %6s -> %6s | price: %s\n", $i, $d['destination'], $d['country'], $d['from_code'], $d['to_code'], isset($d['cached_price']) ? $d['cached_price'] : $d['price']);
}
