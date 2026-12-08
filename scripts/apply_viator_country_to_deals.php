<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Deal;

function resolve_viator_country_name($destinationId) {
    if (!$destinationId) return null;
    while ($destinationId) {
        $row = DB::table('viator_destinations')->where('destinationId', $destinationId)->first();
        if (!$row) break;
        if (isset($row->type) && strtoupper($row->type) === 'COUNTRY') {
            return $row->name;
        }
        $destinationId = $row->parentDestinationId ?? null;
    }
    return null;
}

$deals = Deal::whereNotNull('viator_destination_id')->get();
$updated = 0;
foreach ($deals as $deal) {
    $destId = $deal->viator_destination_id;
    $countryName = resolve_viator_country_name($destId);
    if ($countryName && ($deal->country === 'KE' || is_null($deal->country) || $deal->country === '')) {
        $deal->country = $countryName;
        $deal->dest_country = $countryName;
        $deal->save();
        echo "Updated deal {$deal->id} country -> {$countryName}\n";
        $updated++;
    }
}

echo "Done. {$updated} deals updated.\n";