<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Cleaning Kenya deals where to_code is not a Kenyan airport (or same as from_code)\n";

// Load Kenyan airports
$kenAirports = DB::table('airports')->whereRaw('LOWER(country) LIKE ?', ['%kenya%'])->get();
$kenIatas = array_map(fn($a)=>$a->iata, $kenAirports->toArray());

echo "Kenyan airports in DB: " . count($kenIatas) . "\n";

// Authoritative mapping for common Kenyan destinations (keyword => iata)
$authoritative = [
    'diani' => 'UKA',
    'ukunda' => 'UKA',
    'mombasa' => 'MBA',
    'malindi' => 'MYD',
    'lamu' => 'LAU',
    'kisumu' => 'KIS',
    'eldoret' => 'EDL',
    'nanyuki' => 'NYK',
    'naivasha' => 'WIL',
    'narok' => 'NBO',
    'nakuru' => 'NUK', // fallback may not exist
    'masai' => 'MRE', // Maasai Mara / MRE used earlier
    'maasai' => 'MRE',
    'amboseli' => 'ASV',
    'amboseli national' => 'ASV',
    'lake nakuru' => 'NUK',
    'rural taita' => 'WIL'
];

// Normalize authoritative mapping to only include airports present in DB
$authoritative = array_filter($authoritative, function($iata) use ($kenIatas) {
    return in_array($iata, $kenIatas);
});

// Find candidates: dest_country='Kenya' and (to_code not in kenIatas OR from_code = to_code)
$rows = DB::select("SELECT id, destination, from_code, to_code FROM deals WHERE LOWER(dest_country) = 'kenya'");

$updated = 0;
$unchanged = 0;
$manual = [];

foreach ($rows as $r) {
    $id = $r->id;
    $dest = strtolower(trim($r->destination ?? ''));
    $from = $r->from_code;
    $to = $r->to_code;

    $needsFix = (!in_array($to, $kenIatas)) || ($from === $to);
    if (!$needsFix) {
        $unchanged++;
        continue;
    }

    $suggest = null;

    // 1) authoritative keyword mapping
    foreach ($authoritative as $k => $iata) {
        if (strpos($dest, $k) !== false) { $suggest = $iata; break; }
    }

    // 2) if no match, try token-based match restricted to Kenyan airports
    if (!$suggest) {
        $tokens = preg_split('/[^a-zA-Z0-9]+/', $dest);
        $tokens = array_filter($tokens, fn($t) => strlen($t) > 2);
        foreach ($tokens as $t) {
            $a = DB::table('airports')
                ->whereRaw('LOWER(country) LIKE ?', ['%kenya%'])
                ->where(function($q) use ($t){
                    $q->whereRaw('LOWER(city) LIKE ?', ['%' . $t . '%'])
                      ->orWhereRaw('LOWER(name) LIKE ?', ['%' . $t . '%']);
                })
                ->first();
            if ($a) { $suggest = $a->iata; break; }
        }
    }

    // 3) if still none, try fuzzy partial match on airport city/name across Kenya
    if (!$suggest) {
        $a = DB::table('airports')
            ->whereRaw('LOWER(country) LIKE ?', ['%kenya%'])
            ->whereRaw('LOWER(name) LIKE ?', ['%' . substr($dest,0,6) . '%'])
            ->orWhereRaw('LOWER(city) LIKE ?', ['%' . substr($dest,0,6) . '%'])
            ->first();
        if ($a) $suggest = $a->iata;
    }

    if ($suggest && $suggest !== $to) {
        DB::table('deals')->where('id',$id)->update(['to_code' => $suggest]);
        echo "Updated {$id}: {$r->destination} -> {$suggest} (was {$to})\n";
        $updated++;
    } else {
        echo "No confident suggestion for {$id}: {$r->destination} (was {$to}). Mark for manual review.\n";
        $manual[] = ['id'=>$id,'destination'=>$r->destination,'from'=>$from,'to'=>$to];
    }
}

echo "\nCompleted. Updated: {$updated}. Manual: " . count($manual) . "\n";
if (count($manual)) {
    echo "Manual list (first 50):\n";
    foreach (array_slice($manual,0,50) as $m) {
        echo "  {$m['id']} | {$m['destination']} | from={$m['from']} | to={$m['to']}\n";
    }
}

// Re-run fuzzy fill using full path (idempotent)
$fillScript = __DIR__ . DIRECTORY_SEPARATOR . 'fill_missing_to_code_v2.php';
if (file_exists($fillScript)) {
    echo "\nRe-running fuzzy fill script...\n";
    passthru(PHP_BINARY . " " . escapeshellarg($fillScript));
} else {
    echo "\nfill_missing_to_code_v2.php not found; skipping fuzzy fill step.\n";
}

echo "Done.\n";