<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$toInsert = [
    'Portugal' => [
        ['iata'=>'LIS','icao'=>'LPPT','name'=>'Humberto Delgado Airport','city'=>'Lisbon','latitude'=>38.7742,'longitude'=>-9.1342,'timezone'=>'Europe/Lisbon'],
        ['iata'=>'OPO','icao'=>'LPPR','name'=>'Francisco Sá Carneiro Airport','city'=>'Porto','latitude'=>41.2375,'longitude'=>-8.6706,'timezone'=>'Europe/Lisbon'],
        ['iata'=>'FAO','icao'=>'LPFR','name'=>'Faro Airport','city'=>'Faro','latitude'=>37.0219,'longitude'=>-7.9659,'timezone'=>'Europe/Lisbon'],
    ],
    'Indonesia' => [
        ['iata'=>'CGK','icao'=>'WIII','name'=>'Soekarno–Hatta International Airport','city'=>'Jakarta','latitude'=>-6.1275,'longitude'=>106.6531,'timezone'=>'Asia/Jakarta'],
        ['iata'=>'DPS','icao'=>'WADD','name'=>'Ngurah Rai International Airport','city'=>'Denpasar','latitude'=>-8.7481,'longitude'=>115.1675,'timezone'=>'Asia/Makassar'],
        ['iata'=>'SUB','icao'=>'WARR','name'=>'Juanda International Airport','city'=>'Surabaya','latitude'=>-7.3797,'longitude'=>112.6625,'timezone'=>'Asia/Jakarta'],
    ],
    'Croatia' => [
        ['iata'=>'ZAG','icao'=>'LDZA','name'=>'Zagreb Airport','city'=>'Zagreb','latitude'=>45.7429,'longitude'=>16.0688,'timezone'=>'Europe/Zagreb'],
        ['iata'=>'DBV','icao'=>'LDDU','name'=>'Dubrovnik Airport','city'=>'Dubrovnik','latitude'=>42.5617,'longitude'=>18.2681,'timezone'=>'Europe/Zagreb'],
        ['iata'=>'SPU','icao'=>'LDSP','name'=>'Split Airport','city'=>'Split','latitude'=>43.5386,'longitude'=>16.2978,'timezone'=>'Europe/Zagreb'],
    ],
    'Romania' => [
        ['iata'=>'OTP','icao'=>'LROP','name'=>'Henri Coandă International Airport','city'=>'Bucharest','latitude'=>44.5711,'longitude'=>26.0853,'timezone'=>'Europe/Bucharest'],
        ['iata'=>'CLJ','icao'=>'LRCL','name'=>'Cluj-Napoca International Airport','city'=>'Cluj-Napoca','latitude'=>46.7858,'longitude'=>23.6861,'timezone'=>'Europe/Bucharest'],
        ['iata'=>'TSR','icao'=>'LRTR','name'=>'Timișoara Traian Vuia Airport','city'=>'Timișoara','latitude'=>45.8091,'longitude'=>21.3378,'timezone'=>'Europe/Bucharest'],
    ],
    'Sri Lanka' => [
        ['iata'=>'CMB','icao'=>'VCBI','name'=>'Bandaranaike International Airport','city'=>'Colombo','latitude'=>7.1804,'longitude'=>79.8847,'timezone'=>'Asia/Colombo'],
        ['iata'=>'HRI','icao'=>'VCRI','name'=>'Mattala Rajapaksa International Airport','city'=>'Mattala','latitude'=>6.1681,'longitude'=>81.1167,'timezone'=>'Asia/Colombo'],
    ],
    'Norway' => [
        ['iata'=>'OSL','icao'=>'ENGM','name'=>'Oslo Gardermoen Airport','city'=>'Oslo','latitude'=>60.1939,'longitude'=>11.1004,'timezone'=>'Europe/Oslo'],
        ['iata'=>'BGO','icao'=>'ENBR','name'=>'Bergen Airport','city'=>'Bergen','latitude'=>60.2930,'longitude'=>5.2181,'timezone'=>'Europe/Oslo'],
        ['iata'=>'TRD','icao'=>'ENVA','name'=>'Trondheim Airport','city'=>'Trondheim','latitude'=>63.4578,'longitude'=>10.9238,'timezone'=>'Europe/Oslo'],
    ],
    'Cape Verde' => [
        ['iata'=>'RAI','icao'=>'GVPA','name'=>'Praia International Airport','city'=>'Praia','latitude'=>14.9245,'longitude'=>-23.4930,'timezone'=>'Atlantic/Cape_Verde'],
        ['iata'=>'SID','icao'=>'GVSM','name'=>'Amílcar Cabral International Airport (Sal)','city'=>'Espargos','latitude'=>16.7411,'longitude'=>-22.9494,'timezone'=>'Atlantic/Cape_Verde'],
        ['iata'=>'BVC','icao'=>'GVBR','name'=>'Aristides Pereira International Airport (Boa Vista)','city'=>'Boa Vista','latitude'=>16.1380,'longitude'=>-22.9056,'timezone'=>'Atlantic/Cape_Verde'],
    ],
    'Kenya' => [
        ['iata'=>'WIL','icao'=>'HKWK','name'=>'Wilson Airport','city'=>'Nairobi','latitude'=>-1.3217,'longitude'=>36.8147,'timezone'=>'Africa/Nairobi'],
        ['iata'=>'MBA','icao'=>'HKMO','name'=>'Moi International Airport','city'=>'Mombasa','latitude'=>-4.0344,'longitude'=>39.5942,'timezone'=>'Africa/Nairobi'],
        ['iata'=>'UKA','icao'=>'HKUK','name'=>'Ukunda (Diani) Airport','city'=>'Ukunda','latitude'=>-4.3125,'longitude'=>39.5733,'timezone'=>'Africa/Nairobi'],
        ['iata'=>'MYD','icao'=>'HKMY','name'=>'Malindi Airport','city'=>'Malindi','latitude'=>-3.2164,'longitude'=>40.0992,'timezone'=>'Africa/Nairobi'],
        ['iata'=>'LAU','icao'=>'HKLU','name'=>'Lamu Airport','city'=>'Lamu','latitude'=>-2.2681,'longitude'=>40.9122,'timezone'=>'Africa/Nairobi'],
        ['iata'=>'KIS','icao'=>'HKKI','name'=>'Kisumu International Airport','city'=>'Kisumu','latitude'=>-0.0867,'longitude'=>34.7283,'timezone'=>'Africa/Nairobi'],
        ['iata'=>'EDL','icao'=>'HKEL','name'=>'Eldoret Airport','city'=>'Eldoret','latitude'=>0.4003,'longitude'=>35.2531,'timezone'=>'Africa/Nairobi'],
        ['iata'=>'NYK','icao'=>'HNYK','name'=>'Nanyuki Airport','city'=>'Nanyuki','latitude'=>0.0167,'longitude'=>37.0667,'timezone'=>'Africa/Nairobi'],
        ['iata'=>'ASV','icao'=>'HASA','name'=>'Amboseli Airport','city'=>'Amboseli','latitude'=>-2.6458,'longitude'=>37.2528,'timezone'=>'Africa/Nairobi'],
        ['iata'=>'MRE','icao'=>'HKMR','name'=>'Mara North (MRE) Airport','city'=>'Maasai Mara','latitude'=>-1.3667,'longitude'=>35.1333,'timezone'=>'Africa/Nairobi'],
    ],
    'Portugal_alt' => [],
];

$inserted = 0;
foreach ($toInsert as $country => $list) {
    if (empty($list)) continue;
    foreach ($list as $ap) {
        $exists = DB::table('airports')->where('iata', $ap['iata'])->first();
        if ($exists) {
            echo "Airport {$ap['iata']} already exists ({$exists->name}), skipping.\n";
            continue;
        }
        DB::table('airports')->insert([
            'name' => $ap['name'],
            'city' => $ap['city'],
            'country' => $country, // use the key country string so it matches deals' dest_country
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
        echo "Inserted {$ap['iata']} for country {$country}.\n";
        $inserted++;
    }
}

echo "\nDone. Inserted: {$inserted}.\n";