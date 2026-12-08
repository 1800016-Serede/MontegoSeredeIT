<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$iatas = ['WIL','MBA','UKA','MYD','LAU','KIS','EDL','NYK','ASV','MRE','NBO'];
foreach ($iatas as $c) {
    $exists = \DB::table('airports')->where('iata', $c)->exists();
    echo "$c: " . ($exists ? 'exists' : 'missing') . "\n";
}
