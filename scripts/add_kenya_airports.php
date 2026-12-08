<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$airports = [
    ['iata'=>'WIL','icao'=>'HKNW','name'=>'Wilson Airport','city'=>'Nairobi','country'=>'Kenya','latitude'=>-1.321, 'longitude'=>36.820, 'timezone'=>'Africa/Nairobi'],
    ['iata'=>'MBA','icao'=>'HKMO','name'=>'Moi International Airport','city'=>'Mombasa','country'=>'Kenya','latitude'=>-4.0344,'longitude'=>39.5942,'timezone'=>'Africa/Nairobi'],
    ['iata'=>'UKA','icao'=>'HKUK','name'=>'Ukunda Airstrip','city'=>'Ukunda','country'=>'Kenya','latitude'=>-4.3186,'longitude'=>39.5733,'timezone'=>'Africa/Nairobi'],
    ['iata'=>'MYD','icao'=>'HKML','name'=>'Malindi Airport','city'=>'Malindi','country'=>'Kenya','latitude'=>-3.2164,'longitude'=>40.0992,'timezone'=>'Africa/Nairobi'],
    ['iata'=>'LAU','icao'=>'HKLU','name'=>'Lamu Airport','city'=>'Lamu','country'=>'Kenya','latitude'=>-2.2681,'longitude'=>40.9122,'timezone'=>'Africa/Nairobi'],
    ['iata'=>'KIS','icao'=>'HKKI','name'=>'Kisumu International Airport','city'=>'Kisumu','country'=>'Kenya','latitude'=>-0.0867,'longitude'=>34.7283,'timezone'=>'Africa/Nairobi'],
    ['iata'=>'EDL','icao'=>'HKEL','name'=>'Eldoret Airport','city'=>'Eldoret','country'=>'Kenya','latitude'=>0.4003,'longitude'=>35.2531,'timezone'=>'Africa/Nairobi'],
    ['iata'=>'NYK','icao'=>'HKNY','name'=>'Nanyuki Airport','city'=>'Nanyuki','country'=>'Kenya','latitude'=>0.0167,'longitude'=>37.0667,'timezone'=>'Africa/Nairobi'],
];

$inserted = 0;
foreach ($airports as $ap) {
    $exists = DB::table('airports')->where('iata', $ap['iata'])->first();
    if ($exists) {
        echo "Airport {$ap['iata']} already exists ({$exists->name}).\n";
        continue;
    }
    DB::table('airports')->insert([
        'name' => $ap['name'],
        'city' => $ap['city'],
        'country' => $ap['country'],
        'iata' => $ap['iata'],
        'icao' => $ap['icao'],
        'latitude' => $ap['latitude'],
        'longitude' => $ap['longitude'],
        'timezone' => $ap['timezone'],
        'is_active' => 1,
        'is_popular' => 0,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "Inserted airport {$ap['iata']} - {$ap['name']}.\n";
    $inserted++;
}

echo "\nDone. Inserted: {$inserted}.\n";