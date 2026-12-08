<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Fuzzy fill for missing or mismatched to_code values (pass)\n";

$deals = DB::select("SELECT id, destination, dest_country, to_code FROM deals WHERE to_code = '' OR to_code IS NULL OR to_code NOT IN (SELECT iata FROM airports)");

$updated = 0;
$skipped = 0;

foreach ($deals as $d) {
    $dest = trim($d->destination ?: '');
    $country = trim($d->dest_country ?: '');

    // Candidate airports: those with country exactly matching, or country LIKE, or name/city contains destination parts
    $candidates = DB::select("SELECT iata, name, city, country FROM airports WHERE LOWER(country) = ?", [strtolower($country)]);
    if (count($candidates) === 0) {
        $candidates = DB::select("SELECT iata, name, city, country FROM airports WHERE LOWER(country) LIKE ?", ['%' . strtolower($country) . '%']);
    }

    if (count($candidates) === 0) {
        // Try partial match on city or name
        $candidates = DB::select("SELECT iata, name, city, country FROM airports WHERE LOWER(name) LIKE ? OR LOWER(city) LIKE ? LIMIT 10", ['%' . strtolower($dest) . '%', '%' . strtolower($dest) . '%']);
    }

    $best = null;
    $bestScore = 0;
    foreach ($candidates as $c) {
        $scoreName = 0; $scoreCity = 0;
        if (!empty($c->name)) similar_text(strtolower($dest), strtolower($c->name), $scoreName);
        if (!empty($c->city)) similar_text(strtolower($dest), strtolower($c->city), $scoreCity);
        $score = max($scoreName, $scoreCity);
        if ($score > $bestScore) {
            $bestScore = $score;
            $best = $c;
        }
    }

    if ($best && $bestScore >= 40) {
        DB::table('deals')->where('id', $d->id)->update(['to_code' => $best->iata]);
        echo "Updated deal {$d->id} ({$dest}) -> {$best->iata} (score={$bestScore})\n";
        $updated++;
    } else {
        $skipped++;
    }
}

echo "\nFuzzy fill complete. to_code updated: {$updated}, skipped: {$skipped}\n";