<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Top offending destination countries (extended)\n\n";

$rows = DB::select(<<<'SQL'
SELECT TRIM(COALESCE(d.dest_country, '')) AS dest_country, COUNT(1) as mismatches
FROM deals d
LEFT JOIN airports a ON a.iata = d.to_code
WHERE TRIM(LOWER(COALESCE(a.country,''))) != TRIM(LOWER(COALESCE(d.dest_country,'')))
GROUP BY TRIM(COALESCE(d.dest_country, ''))
ORDER BY mismatches DESC
LIMIT 20;
SQL
);

$top = array_slice($rows, 0, 10);
$idx = 1;
foreach ($top as $r) {
    $country = $r->dest_country ?: '(blank)';
    echo sprintf("%2d) %s — %d mismatches\n", $idx, $country, $r->mismatches);

    // Try to find canonical country row
    $canonical = DB::select("SELECT * FROM countries WHERE LOWER(name) = ? LIMIT 1", [strtolower($country)]);
    if (!$canonical) {
        $canonical = DB::select("SELECT * FROM countries WHERE name LIKE ? LIMIT 1", ["%{$country}%"]);
    }

    if ($canonical) {
        $c = $canonical[0];
        echo "   Canonical country found: {$c->name} (iso2: {$c->iso2})\n";
        $airports = DB::select("SELECT iata, name FROM airports WHERE LOWER(country) = ? LIMIT 10", [strtolower($c->name)]);
        if (count($airports) > 0) {
            echo "   Airports present: " . implode(', ', array_map(fn($a)=>$a->iata, $airports)) . "\n";
        } else {
            echo "   No airports present with country = {$c->name}.\n";
        }
    } else {
        echo "   No canonical country found in countries table. Will match by partial names.\n";
        $ap = DB::select("SELECT iata, name, country FROM airports WHERE LOWER(country) LIKE ? LIMIT 10", ["%" . strtolower($country) . "%"]);
        if (count($ap) > 0) {
            echo "   Airports found by partial match: " . implode(', ', array_map(fn($a)=>$a->iata . '(' . $a->country . ')', $ap)) . "\n";
        } else {
            echo "   No airports found by partial match.\n";
        }
    }

    // Show top offending to_codes
    $codes = DB::select("SELECT d.to_code, COUNT(1) as cnt FROM deals d LEFT JOIN airports a ON a.iata = d.to_code WHERE TRIM(LOWER(COALESCE(a.country,''))) != TRIM(LOWER(COALESCE(d.dest_country,''))) AND TRIM(COALESCE(d.dest_country,'')) = ? GROUP BY d.to_code ORDER BY cnt DESC LIMIT 10", [$country]);
    echo "   Top offending to_codes:\n";
    foreach ($codes as $c2) {
        echo sprintf("      - %-4s : %d\n", $c2->to_code, $c2->cnt);
    }

    echo "\n";
    $idx++;
}

echo "Done.\n";