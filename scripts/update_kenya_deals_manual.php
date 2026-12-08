<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../bootstrap/app.php';

use App\Models\Deal;
use Illuminate\Support\Str;

$updates = [
    21005 => ['to_code'=>'WIL','to_name'=>'Wilson Airport','dest_country'=>'Kenya'],
    21505 => ['to_code'=>'WIL','to_name'=>'Wilson Airport','dest_country'=>'Kenya'],
    23150 => ['to_code'=>'ASV','to_name'=>'Amboseli Airport','dest_country'=>'Kenya'],
    23151 => ['to_code'=>'NYK','to_name'=>'Nanyuki Airport','dest_country'=>'Kenya'],
    23001 => ['to_code'=>'WIL','to_name'=>'Wilson Airport','dest_country'=>'Kenya'],
    23007 => ['to_code'=>'WIL','to_name'=>'Wilson Airport','dest_country'=>'Kenya'],
    23518 => ['to_code'=>'WIL','to_name'=>'Wilson Airport','dest_country'=>'Kenya'],
];

$updated = 0;
foreach ($updates as $id => $vals) {
    $deal = Deal::find($id);
    if (! $deal) {
        echo "Deal {$id} not found, skipping.\n";
        continue;
    }

    $deal->to_code = $vals['to_code'];
    $deal->to_name = $vals['to_name'];
    $deal->dest_country = $vals['dest_country'];
    $deal->save();
    echo "Updated deal {$id} -> {$vals['to_code']} ({$vals['to_name']}).\n";
    $updated++;
}

echo "Done. Updated: {$updated}\n";
