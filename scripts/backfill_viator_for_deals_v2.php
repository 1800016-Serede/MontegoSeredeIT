<?php
require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Deal;

echo "Starting enhanced backfill: fuzzy matching viator_destinations for deals (aliases + fuzzy) ...\n";

$service = app(\App\Services\DealsService::class);
$deals = Deal::whereNull('viator_destination_id')->limit(500)->get();
$updated = 0;
$skipped = 0;
$ambiguous = 0;

function normalize_str($s) {
    if (!$s) return '';
    // Transliterate and lower
    $s = iconv('UTF-8', 'ASCII//TRANSLIT', $s);
    $s = strtolower($s);
    // Remove punctuation and common tokens
    $s = preg_replace('/[^a-z0-9\s]/', ' ', $s);
    $s = preg_replace('/\s+/', ' ', $s);
    $s = trim($s);
    return $s;
}

// Preload alias map (alias_normalized => destinationId)
$aliasRows = DB::table('viator_destination_aliases')->get();
$aliasMap = [];
foreach ($aliasRows as $r) {
    $aliasMap[normalize_str($r->alias)] = $r->viator_destination_id;
}

// Preload candidate list (small memory footprint expected)
$candidates = DB::table('viator_destinations')->select('destinationId','name','parentDestinationId','type')->get()->map(function($r){ return (array)$r; })->toArray();

// Helper: resolve the country name for a given Viator destination by walking parentDestinationId
function resolve_viator_country_name($destinationId) {
    if (!$destinationId) return null;
    while ($destinationId) {
        $row = DB::table('viator_destinations')->where('destinationId', $destinationId)->first();
        if (!$row) break;
        if (isset($row->type) && strtoupper($row->type) === 'COUNTRY') {
            return $row->name;
        }
        $destinationId = $row->parentDestinationId ?? null;
    }
    return null;
}

foreach ($deals as $deal) {
    $origName = $deal->destination;
    if (!$origName) { $skipped++; continue; }

    $norm = normalize_str($origName);

    // 1) Alias lookup
    if ($norm && isset($aliasMap[$norm])) {
        $destId = $aliasMap[$norm];
        $match = DB::table('viator_destinations')->where('destinationId', $destId)->first();
        if ($match) {
            $deal->viator_destination_id = $match->destinationId;

            // Update destination to Viator's canonical name if our name is poor
            if (preg_match('/^(one|two|three|\d+|[a-z]{1,3})$/i', trim($origName))) {
                $deal->destination = $match->name;
            }

            // Prefer activity images for this destination via Viator API search by destination id
            try {
                $viatorSvc = app(\App\Services\ViatorService::class);
                $search = $viatorSvc->searchActivities(['destination_id' => $match->destinationId, 'limit' => 3]);
                $first = $search['data'][0] ?? null;
                if ($first && !empty($first['image'])) {
                    $deal->viator_image_url = $first['image'];
                } else {
                    // Fallback to the existing method which searches by name and falls back to Unsplash
                    $image = $service->fetchViatorImage($match->name, $deal->country);
                    if ($image) {
                        $deal->viator_image_url = $image;
                    }
                }
            } catch (\Exception $e) {
                // If Viator API fails, fall back safely
                $image = $service->fetchViatorImage($match->name, $deal->country);
                if ($image) {
                    $deal->viator_image_url = $image;
                }
            }

            // Resolve country name from Viator destination parents and write to deal
            $countryName = resolve_viator_country_name($match->destinationId);
            if ($countryName) {
                $deal->country = $countryName;
                $deal->dest_country = $countryName;
            }

            $deal->save();
            $updated++;
            echo "Alias matched deal {$deal->id} -> viator_destination_id={$match->destinationId} ({$match->name})\n";
            continue;
        }
    }

    // 2) Fuzzy match using similar_text against candidates
    $best = null;
    $bestScore = 0;
    foreach ($candidates as $c) {
        $cNorm = normalize_str($c['name']);
        if (!$cNorm) continue;
        similar_text($norm, $cNorm, $percent);
        if ($percent > $bestScore) {
            $bestScore = $percent;
            $best = $c;
        }
    }

    // Heuristic threshold
    if ($best && $bestScore >= 60) {
        $match = (object)$best;
        $deal->viator_destination_id = $match->destinationId;

        if (preg_match('/^(one|two|three|\d+|[a-z]{1,3})$/i', trim($origName)) || strlen(trim($origName)) < 4) {
            $deal->destination = $match->name;
        }

        // If confidence is high, add a permanent alias for future backfills
        if (!empty($bestScore) && $bestScore >= 80) {
            $aliasNorm = normalize_str($origName);
            if ($aliasNorm) {
                $exists = DB::table('viator_destination_aliases')
                    ->where('viator_destination_id', $match->destinationId)
                    ->whereRaw('LOWER(alias) = ?', [$aliasNorm])
                    ->exists();
                if (!$exists) {
                    DB::table('viator_destination_aliases')->insert([
                        'viator_destination_id' => $match->destinationId,
                        'alias' => $origName,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    echo "Inserted alias '{$origName}' -> {$match->destinationId}\n";
                }
            }
        }

        // Prefer activity images for this destination via Viator API search by destination id
        try {
            $viatorSvc = app(\App\Services\ViatorService::class);
            $search = $viatorSvc->searchActivities(['destination_id' => $match->destinationId, 'limit' => 3]);
            $first = $search['data'][0] ?? null;
            if ($first && !empty($first['image'])) {
                $deal->viator_image_url = $first['image'];
            } else {
                $image = $service->fetchViatorImage($match->name, $deal->country);
                if ($image) {
                    $deal->viator_image_url = $image;
                }
            }
        } catch (\Exception $e) {
            $image = $service->fetchViatorImage($match->name, $deal->country);
            if ($image) {
                $deal->viator_image_url = $image;
            }
        }

        // Resolve country name from Viator destination parents and write to deal
        $countryName = resolve_viator_country_name($match->destinationId);
        if ($countryName) {
            $deal->country = $countryName;
            $deal->dest_country = $countryName;
        }

        $deal->save();
        $updated++;
        echo "Fuzzy matched deal {$deal->id} -> viator_destination_id={$match->destinationId} ({$match->name}) score={$bestScore}\n";
        continue;
    }

    // 3) SQL contains / starts-with fallback
    $match = DB::table('viator_destinations')
        ->where('name', 'like', '%' . $origName . '%')
        ->orWhere('name', 'like', $origName . '%')
        ->first();

    if ($match) {
        $deal->viator_destination_id = $match->destinationId;
        if (preg_match('/^(one|two|three|\d+|[a-z]{1,3})$/i', trim($origName)) || strlen(trim($origName)) < 4) {
            $deal->destination = $match->name;
        }
        try {
            $viatorSvc = app(\App\Services\ViatorService::class);
            $search = $viatorSvc->searchActivities(['destination_id' => $match->destinationId, 'limit' => 3]);
            $first = $search['data'][0] ?? null;
            if ($first && !empty($first['image'])) {
                $deal->viator_image_url = $first['image'];
            } else {
                $image = $service->fetchViatorImage($match->name, $deal->country);
                if ($image) {
                    $deal->viator_image_url = $image;
                }
            }
        } catch (\Exception $e) {
            $image = $service->fetchViatorImage($match->name, $deal->country);
            if ($image) {
                $deal->viator_image_url = $image;
            }
        }

        // Resolve country name from Viator destination parents and write to deal
        $countryName = resolve_viator_country_name($match->destinationId);
        if ($countryName) {
            $deal->country = $countryName;
            $deal->dest_country = $countryName;
        }

        $deal->save();
        $updated++;
        echo "SQL matched deal {$deal->id} -> viator_destination_id={$match->destinationId} ({$match->name})\n";
        continue;
    }

    // No match
    $skipped++;
    echo "No match: deal {$deal->id} ({$origName})\n";
}

echo "Backfill complete: $updated updated, $skipped skipped, $ambiguous ambiguous.\n";
