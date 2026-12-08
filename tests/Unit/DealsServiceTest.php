<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\DealsService;
use App\Models\Deal;
use Illuminate\Support\Facades\DB;

class DealsServiceTest extends TestCase
{
    public function test_region_ranking_prefers_cached_price()
    {
        // Ensure a clean slate for deals
        Deal::query()->delete();

        // Create three deals in same region
        $d1 = Deal::create([ 'destination' => 'One', 'country' => 'KE', 'from_location' => 'Nairobi', 'from_code' => 'NBO', 'to_code' => 'LAX', 'price' => 1000.00, 'cached_price' => 900.00, 'cached_currency' => 'USD', 'last_price_check' => now(), 'geolocation_region' => 'east_africa', 'is_active' => true, 'is_featured' => true ]);
        $d2 = Deal::create([ 'destination' => 'Two', 'country' => 'KE', 'from_location' => 'Nairobi', 'from_code' => 'NBO', 'to_code' => 'JFK', 'price' => 800.00, 'cached_price' => 850.00, 'cached_currency' => 'USD', 'last_price_check' => now(), 'geolocation_region' => 'east_africa', 'is_active' => true, 'is_featured' => true ]);
        $d3 = Deal::create([ 'destination' => 'Three', 'country' => 'KE', 'from_location' => 'Nairobi', 'from_code' => 'NBO', 'to_code' => 'SFO', 'price' => 1200.00, 'cached_price' => null, 'cached_currency' => 'USD', 'last_price_check' => null, 'geolocation_region' => 'east_africa', 'is_active' => true, 'is_featured' => true ]);

        $service = app(DealsService::class);

        // Use public method to fetch deals for the default local user (detectUserLocation falls back to NBO/KE)
        // Clear any cached region results to ensure test determinism
        \Illuminate\Support\Facades\Cache::forget('deals_region_east_africa_10');
        $results = $service->getDealsForUser(null, 10);

        // Should prefer the deal with the lowest effective price (cached if present)
        $prices = array_map(function($r){ return $r['cached_price'] ?? $r['price']; }, $results->toArray());

        // Assert the first result is the one with lowest effective price (d2: 850)
        $this->assertEquals(850.00, $prices[0]);
    }
}
