<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$rows = \DB::select("SELECT id, destination, dest_country, from_code, to_code, LENGTH(dest_country) as len FROM deals WHERE LOWER(dest_country) = 'kenya' LIMIT 20");
foreach ($rows as $r) {
    $s = $r->dest_country ?? '';
    $hex = strtoupper(bin2hex($s));
    echo sprintf("%6d | %-30s | [%s] | len=%d | hex=%s | %s -> %s\n", $r->id, $r->destination, $s, $r->len, $hex, $r->from_code, $r->to_code);
}
