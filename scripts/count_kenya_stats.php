<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$c1 = \DB::selectOne("SELECT COUNT(*) as c FROM deals WHERE LOWER(dest_country)='kenya'")->c;
$c2 = \DB::selectOne("SELECT COUNT(*) as c FROM deals WHERE LOWER(dest_country)='kenya' AND to_code='NBO'")->c;
$c3 = \DB::selectOne("SELECT COUNT(*) as c FROM deals WHERE LOWER(dest_country)='kenya' AND to_code IN ('WIL','MBA','UKA','MYD','LAU','KIS','EDL','NYK','ASV','MRE')")->c;

echo "Total Kenya deals: {$c1}\n";
echo "Kenya deals with to_code NBO: {$c2}\n";
echo "Kenya deals with to_code in Kenyan IATAs (WIL,MBA,UKA,MYD,LAU,KIS,EDL,NYK,ASV,MRE): {$c3}\n";
