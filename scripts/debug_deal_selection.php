<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Deal;

$originAirport = 'NBO';
$region = 'east_africa';
$userCountry = 'Kenya';
$limit = 12;

$hasGeoColumn = \Illuminate\Support\Facades\Schema::hasColumn('deals', 'geolocation_region');

$query = Deal::where('is_active', true);
$query->where(function($q) use ($originAirport, $region, $userCountry) {
    $q->where('from_code', $originAirport)
      ->orWhere('geolocation_region', $region)
      ->orWhere('is_global_featured', true)
      ->orWhereRaw('LOWER(dest_country) = ?', [strtolower($userCountry)]);
});

// Promote local country and origin before final ordering
if (!empty($userCountry)) {
    $query = $query->orderByRaw('LOWER(dest_country) = ? DESC', [strtolower($userCountry)]);
}
if (!empty($originAirport)) {
    $query = $query->orderByRaw('from_code = ? DESC', [$originAirport]);
}

$deals = $query->orderBy('is_featured','desc')
    ->orderBy('display_order')
    ->orderByRaw("COALESCE(cached_price, price) ASC")
    ->limit($limit * 3)
    ->get();

$total = $deals->count();
$kenyaCount = $deals->filter(fn($d)=> stripos($d->dest_country ?? '', 'kenya') !== false)->count();

echo "Initial fetched deals: {$total}\n";
echo "Of those, with 'Kenya' in dest_country: {$kenyaCount}\n";

echo "Sample Kenya deals (ids):\n";
foreach ($deals->filter(fn($d)=> stripos($d->dest_country ?? '', 'kenya') !== false)->take(20) as $d) {
    echo "  {$d->id} | {$d->destination} | {$d->from_code} -> {$d->to_code}\n";
}

echo "\nTop 40 fetched destinations: \n";
$i=0;
foreach ($deals as $d) {
    if ($i++ >= 40) break;
    echo sprintf("%3d | %6s -> %6s | %-30s | %-20s | price: %s\n", $i, $d->from_code, $d->to_code, $d->destination, $d->dest_country, $d->cached_price ?? $d->price);
}
