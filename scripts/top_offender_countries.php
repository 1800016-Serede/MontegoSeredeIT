<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Top offending destination countries where deal.to_code airport country != dest_country\n\n";

$sql = <<<'SQL'
SELECT TRIM(COALESCE(d.dest_country, '')) AS dest_country, COUNT(1) as mismatches
FROM deals d
LEFT JOIN airports a ON a.iata = d.to_code
WHERE TRIM(LOWER(COALESCE(a.country,''))) != TRIM(LOWER(COALESCE(d.dest_country,'')))
GROUP BY TRIM(COALESCE(d.dest_country, ''))
ORDER BY mismatches DESC
LIMIT 20;
SQL;

$rows = DB::select($sql);

$top = array_slice($rows, 0, 10);
$index = 1;
foreach ($top as $r) {
    $country = $r->dest_country ?: '(blank)';
    echo sprintf("%2d. %-30s : %d mismatches\n", $index, $country, $r->mismatches);
    // Show top offending to_codes for this country
    $codes = DB::select("SELECT d.to_code, COUNT(1) as cnt FROM deals d LEFT JOIN airports a ON a.iata = d.to_code WHERE TRIM(LOWER(COALESCE(a.country,''))) != TRIM(LOWER(COALESCE(d.dest_country,''))) AND TRIM(COALESCE(d.dest_country,'')) = ? GROUP BY d.to_code ORDER BY cnt DESC LIMIT 10", [$country]);
    foreach ($codes as $c) {
        echo sprintf("     - %4s : %d\n", $c->to_code, $c->cnt);
    }
    // Check if we have any airports for this country
    $airports = DB::select("SELECT iata, name FROM airports WHERE LOWER(country) = ? LIMIT 10", [strtolower($country)]);
    if (count($airports) === 0) {
        echo "     -> No airports found in DB for this country.\n";
    } else {
        echo "     -> Airports in DB: ";
        $list = array_map(fn($a)=>$a->iata, $airports);
        echo implode(', ', $list) . "\n";
    }
    $index++;
}

echo "\nDone.\n";