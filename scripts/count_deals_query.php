<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$count = \App\Models\Deal::where('is_active',true)->where(function($q){
    $q->where('from_code','NBO')
      ->orWhere('geolocation_region','east_africa')
      ->orWhere('is_global_featured',1)
      ->orWhereRaw('LOWER(dest_country) = ?', ['kenya']);
})->count();

echo "Matching deals: {$count}\n";