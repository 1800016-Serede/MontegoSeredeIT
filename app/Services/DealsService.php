<?php

namespace App\Services;

use App\Models\Deal;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

/**
 * DealsService - Bridge Service for Geo-Intelligent Deals
 * 
 * Combines:
 * - User geolocation for personalized recommendations
 * - Viator API for destination images and metadata
 * - Duffel API for live flight pricing
 * - Database caching for fast page loads
 */
class DealsService
{
    protected $viatorService;
    protected $flightApiService;
    
    /**
     * Region mappings: country code => region identifier
     */
    protected const REGION_MAPPINGS = [
        // East Africa
        'KE' => 'east_africa', 'TZ' => 'east_africa', 'UG' => 'east_africa',
        'RW' => 'east_africa', 'BI' => 'east_africa', 'ET' => 'east_africa',
        'SS' => 'east_africa', 'SO' => 'east_africa', 'DJ' => 'east_africa',
        
        // West Africa
        'NG' => 'west_africa', 'GH' => 'west_africa', 'SN' => 'west_africa',
        'CI' => 'west_africa', 'ML' => 'west_africa', 'BF' => 'west_africa',
        
        // Southern Africa
        'ZA' => 'southern_africa', 'ZW' => 'southern_africa', 'BW' => 'southern_africa',
        'NA' => 'southern_africa', 'ZM' => 'southern_africa', 'MW' => 'southern_africa',
        
        // North Africa & Middle East
        'EG' => 'mena', 'MA' => 'mena', 'TN' => 'mena', 'AE' => 'mena',
        'SA' => 'mena', 'QA' => 'mena', 'KW' => 'mena', 'BH' => 'mena',
        
        // Europe
        'GB' => 'europe', 'FR' => 'europe', 'DE' => 'europe', 'IT' => 'europe',
        'ES' => 'europe', 'NL' => 'europe', 'BE' => 'europe', 'CH' => 'europe',
        'AT' => 'europe', 'PT' => 'europe', 'IE' => 'europe', 'SE' => 'europe',
        'NO' => 'europe', 'DK' => 'europe', 'FI' => 'europe', 'PL' => 'europe',
        'CZ' => 'europe', 'GR' => 'europe', 'TR' => 'europe',
        
        // Americas
        'US' => 'americas', 'CA' => 'americas', 'MX' => 'americas',
        'BR' => 'americas', 'AR' => 'americas', 'CO' => 'americas',
        'CL' => 'americas', 'PE' => 'americas',
        
        // Asia Pacific
        'IN' => 'asia_pacific', 'CN' => 'asia_pacific', 'JP' => 'asia_pacific',
        'KR' => 'asia_pacific', 'TH' => 'asia_pacific', 'SG' => 'asia_pacific',
        'MY' => 'asia_pacific', 'ID' => 'asia_pacific', 'PH' => 'asia_pacific',
        'VN' => 'asia_pacific', 'AU' => 'asia_pacific', 'NZ' => 'asia_pacific',
    ];
    
    /**
     * Major hub airports by region for origin detection
     */
    protected const REGION_HUBS = [
        'east_africa' => ['NBO', 'DAR', 'EBB', 'ADD', 'MBA', 'ZNZ'],
        'west_africa' => ['LOS', 'ACC', 'ABJ', 'DKR'],
        'southern_africa' => ['JNB', 'CPT', 'HRE', 'LUN'],
        'mena' => ['DXB', 'DOH', 'AUH', 'CAI', 'CMN', 'JED', 'RUH'],
        'europe' => ['LHR', 'CDG', 'FRA', 'AMS', 'MAD', 'FCO', 'IST'],
        'americas' => ['JFK', 'LAX', 'ORD', 'MIA', 'YYZ', 'MEX', 'GRU'],
        'asia_pacific' => ['SIN', 'HKG', 'BKK', 'NRT', 'ICN', 'SYD', 'DEL', 'BOM'],
    ];
    
    public function __construct()
    {
        $this->viatorService = app(ViatorService::class);
        $this->flightApiService = app(FlightApiService::class);
    }
    
    /**
     * Get personalized deals for a user based on their geolocation
     *
     * @param string|null $userIp
     * @param int $limit
     * @return \Illuminate\Support\Collection
     */
    public function getDealsForUser(?string $userIp = null, int $limit = 10)
    {
        // Get user's region, nearest airport and country
        $geoData = $this->detectUserLocation($userIp);
        $userRegion = $geoData['region'] ?? 'global';
        $nearestAirport = $geoData['nearest_airport'] ?? null;

        // Resolve country name from iso2 code when available to match deals.dest_country (which stores names)
        $userCountryName = null;
        $iso = $geoData['country_code'] ?? $geoData['countryCode'] ?? null;
        if ($iso) {
            try {
                $row = \DB::table('countries')->whereRaw('LOWER(iso2) = ?', [strtolower($iso)])->first();
                $userCountryName = $row->name ?? null;
            } catch (\Exception $e) {
                $userCountryName = null;
            }
        }
        if (!$userCountryName && !empty($geoData['country'])) {
            $userCountryName = $geoData['country'];
        }

        // Include country in cache key to avoid serving other-country deals from cache
        $countryKey = $userCountryName ? str_replace(' ', '_', strtolower($userCountryName)) : 'any';
        $cacheKey = "deals_region_{$userRegion}_{$limit}_{$countryKey}";

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($userRegion, $nearestAirport, $limit, $userCountryName) {
            return $this->fetchDealsForRegion($userRegion, $nearestAirport, $limit, $userCountryName);
        });
    }
    
    /**
     * Fetch deals for a specific region
     * Ensures a blend of local/regional deals AND global deals from other regions
     */
    protected function fetchDealsForRegion(string $region, ?string $originAirport, int $limit, ?string $userCountry = null)
    {
        // Calculate how many local vs global deals we want
        $localLimit = (int) ceil($limit * 0.6); // 60% local/regional
        $globalLimit = $limit - $localLimit;    // 40% global variety
        
        $localDeals = collect();
        $globalDeals = collect();

        try {
            // 1. Get LOCAL deals (from user's origin airport or country)
            $localQuery = Deal::where('is_active', true);
            
            if ($originAirport) {
                $localQuery->where('from_code', $originAirport);
            }
            
            // Prioritize deals TO user's country if known
            if ($userCountry) {
                $localQuery->orderByRaw('LOWER(dest_country) = ? DESC', [strtolower($userCountry)]);
            }
            
            $localDeals = $localQuery
                ->orderByRaw("COALESCE(cached_price, price) ASC")
                ->limit($localLimit)
                ->get();

            // 2. Get GLOBAL deals (from OTHER origin airports for variety)
            $excludeIds = $localDeals->pluck('id')->toArray();
            $globalQuery = Deal::where('is_active', true)
                ->whereNotIn('id', $excludeIds);
            
            // Exclude deals from the same origin to ensure variety
            if ($originAirport) {
                $globalQuery->where('from_code', '!=', $originAirport);
            }
            
            // Get deals from various global hubs
            $globalDeals = $globalQuery
                ->inRandomOrder()
                ->limit($globalLimit)
                ->get();

        } catch (\Exception $e) {
            Log::warning('Deals query failed: ' . $e->getMessage());
            // Fallback to simple query
            $localDeals = Deal::where('is_active', true)
                ->orderByRaw("COALESCE(cached_price, price) ASC")
                ->limit($limit)
                ->get();
        }
        
        // Merge local and global deals
        $deals = $localDeals->merge($globalDeals);
        
        // If not enough deals, fill with any active deals
        if ($deals->count() < $limit) {
            $existingIds = $deals->pluck('id')->toArray();
            $additionalDeals = Deal::where('is_active', true)
                ->whereNotIn('id', $existingIds)
                ->inRandomOrder()
                ->limit($limit - $deals->count())
                ->get();
            
            $deals = $deals->merge($additionalDeals);
        }
        
        return $deals->map(function ($deal) use ($originAirport) {
            return $this->formatDealForDisplay($deal, $originAirport);
        });
    }
    
    /**
     * Format a deal for frontend display
     */
    protected function formatDealForDisplay(Deal $deal, ?string $originAirport = null): array
    {
        // Use cached price if available (real prices from API), fallback to mock price
        $price = $deal->cached_price ?: $deal->price;
        
        $currency = $deal->cached_currency ?? $deal->currency ?? 'USD';
        
        // Get image - fetch from Viator if not cached
        $image = $this->getImageForDeal($deal);

        // Determine display origin: prefer user's nearest airport if provided
        $displayFromCode = $originAirport ?: $deal->from_code;
        $displayFromLocation = $deal->from_location;
        if ($originAirport && $originAirport !== $deal->from_code) {
            // Try to get airport row for nicer label
            try {
                $airport = \DB::table('airports')->where('iata', $originAirport)->first();
                if ($airport) {
                    $displayFromLocation = ($airport->city ?? $originAirport) . ' (' . $originAirport . ')';
                } else {
                    $displayFromLocation = $originAirport;
                }
            } catch (\Exception $e) {
                $displayFromLocation = $originAirport;
            }
        }
        
        // Build search URL that auto-fills the flight search form (use displayFromCode as origin)
        $searchUrl = $this->buildSearchUrl($deal, $displayFromCode);
        
        return [
            'id' => $deal->id,
            'destination' => $deal->destination,
            'country' => $deal->country,
            'from_location' => $displayFromLocation,
            'from_code' => $displayFromCode,
            'to_code' => $deal->to_code,
            'price' => $price,
            'currency' => $currency,
            'cached_price' => $deal->cached_price,
            'cached_currency' => $deal->cached_currency ?? $currency,
            'last_price_check' => $deal->last_price_check,
            'viator_destination_id' => $deal->viator_destination_id ?? null,
            'image' => $image,
            'url' => $searchUrl,
            'description' => $deal->description,
            'is_featured' => $deal->is_featured,
            'is_global_featured' => $deal->is_global_featured,
        ];
    }
    
    /**
     * Get image for a deal - returns cached image or placeholder (non-blocking)
     * Images are fetched asynchronously via AJAX endpoint
     */
    protected function getImageForDeal(Deal $deal): string
    {
        // 1. Return cached Viator image if we have one
        if (!empty($deal->viator_image_url)) {
            return $deal->viator_image_url;
        }
        
        // 2. Return stored image if we have one
        if (!empty($deal->image)) {
            return $deal->image;
        }
        
        // 3. Return a destination-specific placeholder (fast, non-blocking)
        // The frontend will call an API endpoint to fetch the real image
        return $this->getPlaceholderImage($deal->destination, $deal->country);
    }
    
    /**
     * Get a placeholder image based on destination (instant, no API calls)
     */
    protected function getPlaceholderImage(string $destination, ?string $country): string
    {
        // Use a hash of the destination to get consistent placeholder
        $hash = md5(strtolower($destination . ($country ?? '')));
        $imageId = hexdec(substr($hash, 0, 8)) % 1000;
        
        // Unsplash's source API provides instant placeholder images (no API key needed)
        return "https://source.unsplash.com/800x600/?{$destination},travel,{$country}";
    }
    
    /**
     * Fetch and cache image for a single deal (called via AJAX)
     * This is the async method that actually fetches from Viator/Unsplash
     */
    public function fetchImageForDeal(Deal $deal): ?string
    {
        // Already have an image cached
        if (!empty($deal->viator_image_url)) {
            return $deal->viator_image_url;
        }
        
        // Rate limit: only try to fetch if we haven't tried recently
        $rateLimitKey = "viator_image_attempt_{$deal->id}";
        if (Cache::has($rateLimitKey)) {
            return $deal->image ?? $this->getPlaceholderImage($deal->destination, $deal->country);
        }
        
        // Mark that we're attempting to fetch
        Cache::put($rateLimitKey, true, now()->addMinutes(30));
        
        try {
            // Search Viator for activities in this destination to get images
            $searchQuery = $deal->destination;
            if ($deal->country && $deal->country !== $deal->destination) {
                $searchQuery .= ', ' . $deal->country;
            }
            
            $results = $this->viatorService->searchActivities([
                'destination' => $searchQuery,
                'limit' => 3,
            ]);
            
            // Get image from search results
            $activities = $results['activities'] ?? [];
            foreach ($activities as $activity) {
                if (!empty($activity['image'])) {
                    $imageUrl = $activity['image'];
                    
                    // Cache in database
                    $deal->update(['viator_image_url' => $imageUrl]);
                    
                    Log::info("Cached Viator image for deal {$deal->id}: {$deal->destination}");
                    return $imageUrl;
                }
            }
            
            // Fallback to Unsplash
            return $this->fetchUnsplashImageForDeal($deal);
            
        } catch (\Exception $e) {
            Log::warning("Failed to fetch Viator image for deal {$deal->id}: " . $e->getMessage());
            return $this->fetchUnsplashImageForDeal($deal);
        }
    }
    
    /**
     * Fetch image from Unsplash as fallback (for async endpoint)
     */
    protected function fetchUnsplashImageForDeal(Deal $deal): ?string
    {
        $unsplashKey = config('services.unsplash.access_key');
        if (!$unsplashKey) {
            return null;
        }
        
        try {
            $query = $deal->destination . ' travel';
            
            $response = Http::timeout(5)->get('https://api.unsplash.com/search/photos', [
                'query' => $query,
                'per_page' => 1,
                'orientation' => 'landscape',
                'client_id' => $unsplashKey,
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data['results'][0]['urls']['regular'])) {
                    $imageUrl = $data['results'][0]['urls']['regular'];
                    
                    // Cache in database
                    $deal->update(['viator_image_url' => $imageUrl]);
                    
                    Log::info("Cached Unsplash image for deal {$deal->id}: {$deal->destination}");
                    return $imageUrl;
                }
            }
        } catch (\Exception $e) {
            Log::warning("Failed to fetch Unsplash image for deal {$deal->id}: " . $e->getMessage());
        }
        
        return null;
    }
    
    /**
     * Build a URL that auto-fills the flight search form
     */
    protected function buildSearchUrl(Deal $deal, ?string $originOverride = null): string
    {
        $origin = $originOverride ?? $deal->from_code;
        $params = [
            'origin' => $origin,
            'destination' => $deal->to_code,
            'departure_date' => now()->addDays(14)->format('Y-m-d'),
            'return_date' => now()->addDays(21)->format('Y-m-d'),
            'adults' => 1,
            'trip_type' => 'round_trip',
            'prefill' => 1, // Flag to indicate form should be pre-filled
        ];
        
        return route('flight-list', $params);
    }
    
    /**
     * Detect user's location from IP address
     */
    public function detectUserLocation(?string $ip = null): array
    {
        if (!$ip || $ip === '127.0.0.1' || $ip === '::1') {
            // Default to Nairobi for local development
            return [
                'country_code' => 'KE',
                'region' => 'east_africa',
                'nearest_airport' => 'NBO',
                'city' => 'Nairobi',
            ];
        }
        
        $cacheKey = "geo_location_{$ip}";
        
        return Cache::remember($cacheKey, now()->addHours(24), function () use ($ip) {
            try {
                $response = Http::timeout(3)->get("http://ip-api.com/json/{$ip}");
                
                if ($response->successful()) {
                    $data = $response->json();
                    $countryCode = $data['countryCode'] ?? null;
                    $region = $this->getRegionFromCountry($countryCode);
                    $nearestAirport = $this->getNearestAirportForRegion($region, $data);
                    
                    return [
                        'country_code' => $countryCode,
                        'region' => $region,
                        'nearest_airport' => $nearestAirport,
                        'city' => $data['city'] ?? null,
                        'lat' => $data['lat'] ?? null,
                        'lng' => $data['lon'] ?? null,
                    ];
                }
            } catch (\Exception $e) {
                Log::warning("Geolocation failed for IP {$ip}: " . $e->getMessage());
            }
            
            // Fallback
            return [
                'country_code' => null,
                'region' => 'global',
                'nearest_airport' => null,
                'city' => null,
            ];
        });
    }
    
    /**
     * Get region identifier from country code
     */
    protected function getRegionFromCountry(?string $countryCode): string
    {
        if (!$countryCode) {
            return 'global';
        }
        
        return self::REGION_MAPPINGS[strtoupper($countryCode)] ?? 'global';
    }
    
    /**
     * Get nearest major airport for a region
     */
    protected function getNearestAirportForRegion(string $region, array $geoData): ?string
    {
        // If we have coordinates, we could calculate distance to hubs
        // For now, attempt a country-aware hub choice, falling back to primary hub
        $hubs = self::REGION_HUBS[$region] ?? null;
        if (!$hubs) return null;

        // Try to prefer a hub in the same country as user (if we have country_code)
        $countryCode = $geoData['country_code'] ?? ($geoData['countryCode'] ?? null);
        if ($countryCode) {
            try {
                $countryRow = \DB::table('countries')->whereRaw('LOWER(iso2) = ?', [strtolower($countryCode)])->first();
                $countryName = $countryRow->name ?? null;

                if ($countryName) {
                    foreach ($hubs as $hub) {
                        $airport = \DB::table('airports')->where('iata', $hub)->first();
                        if ($airport && isset($airport->country) && strtolower($airport->country) === strtolower($countryName)) {
                            return $hub;
                        }
                    }
                }
            } catch (\Exception $e) {
                // ignore and fall back
            }
        }

        // default to primary hub
        return $hubs[0];
    }
    
    /**
     * Fetch fresh price from Duffel/Amadeus API for a deal
     */
    public function fetchLivePrice(Deal $deal): ?array
    {
        try {
            // Defensive: do not call external API for invalid slice (origin == destination)
            if (!empty($deal->from_code) && !empty($deal->to_code) && $deal->from_code === $deal->to_code) {
                Log::warning("Skipping live price fetch for deal {$deal->id} because origin equals destination: {$deal->from_code} -> {$deal->to_code}");
                return null;
            }

            $searchParams = [
                'origin' => $deal->from_code,
                'destination' => $deal->to_code,
                'departure_date' => now()->addDays(14)->format('Y-m-d'),
                'return_date' => now()->addDays(21)->format('Y-m-d'),
                'adults' => 1,
                'cabin_class' => 'economy',
            ];
            
            $results = $this->flightApiService->searchFlights($searchParams);
            
            // Try Duffel first
            if (!empty($results['duffel']['data']['offers'])) {
                $offers = $results['duffel']['data']['offers'];
                // Sort by price and get cheapest
                usort($offers, fn($a, $b) => floatval($a['total_amount'] ?? 0) <=> floatval($b['total_amount'] ?? 0));
                $cheapest = $offers[0] ?? null;
                
                if ($cheapest && isset($cheapest['total_amount'])) {
                    return [
                        'price' => floatval($cheapest['total_amount']),
                        'currency' => $cheapest['total_currency'] ?? 'USD',
                        'airline' => $cheapest['owner']['name'] ?? null,
                        'source' => 'duffel',
                    ];
                }
            }
            
            // Fallback to Amadeus
            if (!empty($results['amadeus']['data'])) {
                $flights = $results['amadeus']['data'];
                // Sort by price and get cheapest
                usort($flights, fn($a, $b) => floatval($a['price']['total'] ?? 0) <=> floatval($b['price']['total'] ?? 0));
                $cheapest = $flights[0] ?? null;
                
                if ($cheapest && isset($cheapest['price']['total'])) {
                    return [
                        'price' => floatval($cheapest['price']['total']),
                        'currency' => $cheapest['price']['currency'] ?? 'USD',
                        'airline' => $cheapest['validatingAirlineCodes'][0] ?? null,
                        'source' => 'amadeus',
                    ];
                }
            }
            
            Log::warning("No flight offers found for deal {$deal->id}: {$deal->from_code} -> {$deal->to_code}");
        } catch (\Exception $e) {
            Log::error("Failed to fetch live price for deal {$deal->id}: " . $e->getMessage());
        }
        
        return null;
    }
    
    /**
     * Fetch destination image from Viator API (for background job use)
     */
    public function fetchViatorImage(string $destinationName, ?string $country = null): ?string
    {
        try {
            $searchQuery = $destinationName;
            if ($country && $country !== $destinationName) {
                $searchQuery .= ', ' . $country;
            }
            
            // Search for activities in the destination to get images
            $results = $this->viatorService->searchActivities([
                'destination' => $searchQuery,
                'limit' => 3,
            ]);
            
            $activities = $results['activities'] ?? [];
            foreach ($activities as $activity) {
                if (!empty($activity['image'])) {
                    return $activity['image'];
                }
            }
            
            // Fallback to Unsplash
            $unsplashKey = config('services.unsplash.access_key');
            if ($unsplashKey) {
                $response = Http::timeout(5)->get('https://api.unsplash.com/search/photos', [
                    'query' => $destinationName . ' travel',
                    'per_page' => 1,
                    'orientation' => 'landscape',
                    'client_id' => $unsplashKey,
                ]);
                
                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['results'][0]['urls']['regular'])) {
                        return $data['results'][0]['urls']['regular'];
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning("Failed to fetch image for {$destinationName}: " . $e->getMessage());
        }
        
        return null;
    }
    
    /**
     * Refresh prices for all active deals (called by scheduled job)
     */
    public function refreshAllPrices(): array
    {
        $deals = Deal::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('last_price_check')
                  ->orWhere('last_price_check', '<', now()->subHours(12));
            })
            ->orderBy('display_order')
            ->limit(50) // Process in batches to avoid API rate limits
            ->get();
        
        $updated = 0;
        $failed = 0;
        
        foreach ($deals as $deal) {
            $priceData = $this->fetchLivePrice($deal);
            
            if ($priceData && $priceData['price']) {
                $deal->update([
                    'cached_price' => $priceData['price'],
                    'cached_currency' => $priceData['currency'],
                    'last_price_check' => now(),
                    'price_fetch_failed' => false,
                ]);
                $updated++;
            } else {
                $deal->update([
                    'last_price_check' => now(),
                    'price_fetch_failed' => true,
                ]);
                $failed++;
            }
            
            // Small delay to avoid rate limiting
            usleep(500000); // 0.5 seconds
        }
        
        // Clear region caches after price update
        $this->clearRegionCaches();
        
        return [
            'total' => $deals->count(),
            'updated' => $updated,
            'failed' => $failed,
        ];
    }
    
    /**
     * Refresh images for deals that don't have Viator images
     */
    public function refreshViatorImages(): array
    {
        $deals = Deal::where('is_active', true)
            ->whereNull('viator_image_url')
            ->limit(20)
            ->get();
        
        $updated = 0;
        
        foreach ($deals as $deal) {
            $imageUrl = $this->fetchViatorImage($deal->destination, $deal->country);
            
            if ($imageUrl) {
                $deal->update(['viator_image_url' => $imageUrl]);
                $updated++;
            }
            
            // Small delay
            usleep(300000); // 0.3 seconds
        }
        
        return [
            'total' => $deals->count(),
            'updated' => $updated,
        ];
    }
    
    /**
     * Clear cached deals for all regions
     */
    public function clearRegionCaches(): void
    {
        $regions = array_unique(array_values(self::REGION_MAPPINGS));
        $regions[] = 'global';
        
        foreach ($regions as $region) {
            for ($limit = 5; $limit <= 20; $limit += 5) {
                Cache::forget("deals_region_{$region}_{$limit}");
            }
        }
    }
    
    /**
     * Get all available regions
     */
    public function getAvailableRegions(): array
    {
        return array_unique(array_values(self::REGION_MAPPINGS));
    }
    
    /**
     * Get hub airports for a region
     */
    public function getRegionHubs(string $region): array
    {
        return self::REGION_HUBS[$region] ?? [];
    }
}
