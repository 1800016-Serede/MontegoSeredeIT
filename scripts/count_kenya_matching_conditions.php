<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$c = \DB::selectOne("SELECT COUNT(*) as c FROM deals WHERE is_active = 1 AND LOWER(dest_country) = 'kenya' AND (from_code = 'NBO' OR geolocation_region = 'east_africa' OR is_global_featured = 1)")->c;
echo "Kenya deals matching conditions: {$c}\n";