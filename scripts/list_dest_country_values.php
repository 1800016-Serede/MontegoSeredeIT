<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$rows = \DB::select("SELECT DISTINCT dest_country FROM deals ORDER BY dest_country");
foreach ($rows as $r) {
    echo "- " . ($r->dest_country ?? '<NULL>') . "\n";
}

echo "\nSearch for 'ken' variants:\n";
$rows = \DB::select("SELECT DISTINCT dest_country FROM deals WHERE LOWER(dest_country) LIKE '%ken%' ORDER BY dest_country");
foreach ($rows as $r) {
    echo "- " . ($r->dest_country ?? '<NULL>') . "\n";
}
