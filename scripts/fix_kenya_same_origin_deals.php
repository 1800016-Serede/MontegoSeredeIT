<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Deal;

echo "Finding Kenya deals where from_code == to_code...\n";

$rows = DB::select("SELECT id, destination, from_code, to_code FROM deals WHERE LOWER(dest_country) = 'kenya' AND from_code = to_code");

echo "Found " . count($rows) . " candidate deals.\n";

// Heuristic mapping: keyword => iata
$heuristics = [
    'nanyuki' => 'NYK',
    'nanyuki' => 'NYK',
    'diani' => 'UKA',
    'ukunda' => 'UKA',
    'mombasa' => 'MBA',
    'malindi' => 'MYD',
    'lamu' => 'LAU',
    'kisumu' => 'KIS',
    'eldoret' => 'EDL',
    'arusha' => 'JRO', // note: Arusha is in Tanzania; we leave unless matched
    'masai' => 'MRE',
    'amboseli' => 'ASV',
    'naivasha' => 'WIL',
    'narok' => 'NBO',
    'nairobi' => 'NBO'
];

$updated = 0;
$skipped = 0;
$manual = [];

foreach ($rows as $r) {
    $id = $r->id;
    $dest = strtolower(trim($r->destination ?? ''));
    $suggest = null;

    // keyword heuristics
    foreach ($heuristics as $k => $iata) {
        if (strpos($dest, $k) !== false) {
            // Check airport exists
            $exists = DB::table('airports')->where('iata', $iata)->exists();
            if ($exists) {
                $suggest = $iata;
                break;
            }
        }
    }

    // If no heuristic match, try matching airports by city/name tokens
    if (!$suggest) {
        // Split destination into tokens and try matching
        $tokens = preg_split('/[^a-zA-Z0-9]+/', $dest);
        $tokens = array_filter($tokens, fn($t) => strlen($t) > 2);
        $found = null;
        foreach ($tokens as $t) {
            // Restrict token matching to Kenyan airports only to avoid global false-positives (e.g., 'Lake' => SLC)
            $a = DB::table('airports')
                ->where('country','Kenya')
                ->where(function($q) use ($t) {
                    $q->whereRaw('LOWER(city) LIKE ?', ['%' . $t . '%'])
                      ->orWhereRaw('LOWER(name) LIKE ?', ['%' . $t . '%']);
                })->first();
            if ($a) { $found = $a; break; }
        }
        if ($found) {
            $suggest = $found->iata;
        }
    }

    if ($suggest && $suggest !== $r->from_code) {
        DB::table('deals')->where('id', $id)->update(['to_code' => $suggest]);
        echo "Updated deal {$id}: {$r->destination} -> to_code set to {$suggest}\n";
        $updated++;
    } else {
        echo "No suggestion for deal {$id}: {$r->destination} (from={$r->from_code}) - manual review\n";
        $manual[] = ['id'=>$id, 'destination'=>$r->destination, 'from'=>$r->from_code];
        $skipped++;
    }
}

echo "\nDone. Updated: {$updated}, Skipped/Manual: {$skipped}\n";

if (count($manual) > 0) {
    echo "Manual review list (first 20):\n";
    foreach (array_slice($manual,0,20) as $m) {
        echo "  {$m['id']} | {$m['destination']} | from={$m['from']}\n";
    }
}

// Re-run fuzzy fill to catch any remaining blanks
echo "\nRunning fuzzy fill script to assign remaining to_code values...\n";
passthru('php scripts/fill_missing_to_code_v2.php');

echo "\nFinished.\n";
