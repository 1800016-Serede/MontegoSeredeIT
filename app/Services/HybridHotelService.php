<?php

namespace App\Services;

use App\Models\Hotel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Concurrency;

class HybridHotelService
{
    /**
     * Create a new class instance with Dependency Injection.
     */
    public function __construct(
        protected AmadeusHotelService $amadeusService,
        protected DuffelHotelService $duffelService
    ) {}

    /**
     * Search hotels using both Amadeus and Duffel APIs plus database
     * @param array $params - Must contain: city_code|destination, checkin, checkout, adults, rooms
     */
    public function searchHotels(array $params)
    {
        // Fix: Stop the process if 'undefined' is passed as a string
        if (($params['city_code'] ?? '') === 'undefined' || ($params['destination'] ?? '') === 'undefined') {
            Log::error('HybridHotelService: Aborting search due to "undefined" destination.');
            return ['data' => [], 'amadeus_count' => 0, 'duffel_count' => 0, 'database_count' => 0, 'total' => 0];
        }

        // Ensure we have at least a city code OR a destination string
        $cityCode = $params['city_code'] ?? null;
        $destination = $params['destination'] ?? null;

        if (!$cityCode && !$destination) {
            Log::warning('Hotel search attempted without city code or destination', $params);
            return ['data' => [], 'amadeus_count' => 0, 'duffel_count' => 0, 'database_count' => 0, 'total' => 0];
        }

        // Only use Amadeus for hotel searches (Duffel disabled for performance)
        $amadeusData = $this->safeApiCall(fn() => $this->amadeusService->searchHotels($params), 'Amadeus');

        // Always search database for agent-added hotels (usually fast enough to run synchronously)
        $dbResults = $this->searchHotelsFromDatabase($params);

        // Extract and format results (Duffel disabled)
        $amadeusResults = $amadeusData['data'] ?? [];
        $duffelResults = []; // Duffel disabled for performance

        return $this->combineAndFormat($amadeusResults, $duffelResults, $dbResults);
    }

    /**
     * Helper to run API calls concurrently and handle failures gracefully
     * NOTE: Currently not used since Duffel is disabled, but kept for future use
     */
    private function runConcurrentApiCalls(array $params)
    {
        // Try concurrent execution, but fall back to sequential if there are issues
        // Laravel's Concurrency can have serialization issues with closures
        try {
            if (class_exists(Concurrency::class)) {
                $results = Concurrency::run([
                    fn () => $this->safeApiCall(fn() => $this->amadeusService->searchHotels($params), 'Amadeus'),
                    fn () => $this->safeApiCall(fn() => $this->duffelService->searchHotels($params), 'Duffel'),
                ]);
                
                // Ensure results are arrays (handle potential serialization issues)
                if (is_array($results) && count($results) >= 2) {
                    return [
                        is_array($results[0]) ? $results[0] : ['data' => []],
                        is_array($results[1]) ? $results[1] : ['data' => []],
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Concurrency failed, falling back to sequential API calls: ' . $e->getMessage());
        }
        
        // Fallback to sequential execution
        return [
            $this->safeApiCall(fn() => $this->amadeusService->searchHotels($params), 'Amadeus'),
            $this->safeApiCall(fn() => $this->duffelService->searchHotels($params), 'Duffel'),
        ];
    }

    /**
     * Helper to wrap API calls in try-catch to prevent one failure from killing the pool
     */
    private function safeApiCall(callable $callback, string $provider)
    {
        try {
            return $callback();
        } catch (\Exception $e) {
            Log::warning("$provider Hotel API Search Failed: " . $e->getMessage());
            return ['data' => []];
        }
    }

    /**
     * Combine and format results from all sources
     */
    private function combineAndFormat($amadeus, $duffel, $db)
    {
        $combinedData = [];

        foreach ($amadeus as $hotel) {
            $hotel['source'] = 'api';
            $hotel['source_name'] = 'Amadeus';
            $combinedData[] = $hotel;
        }

        foreach ($duffel as $hotel) {
            $hotel['source'] = 'api';
            $hotel['source_name'] = 'Duffel Stays';
            $combinedData[] = $hotel;
        }

        foreach ($db as $hotel) {
            $hotel['source'] = 'database';
            $hotel['source_name'] = 'Direct Booking';
            $combinedData[] = $hotel;
        }

        return [
            'data' => $combinedData,
            'amadeus_count' => count($amadeus),
            'duffel_count' => count($duffel),
            'database_count' => count($db),
            'total' => count($combinedData),
        ];
    }

    /**
     * Search hotels from database (added by agents)
     */
    private function searchHotelsFromDatabase(array $params)
    {
        $query = Hotel::query();

        // Filter by location/destination
        if (isset($params['destination']) && !empty($params['destination'])) {
            $query->where(function($q) use ($params) {
                $term = $params['destination'];
                $q->where('location', 'like', '%' . $term . '%')
                  ->orWhere('name', 'like', '%' . $term . '%');
                // Note: city_code column may not exist in hotels table
                // ->orWhere('city_code', $term); // Commented out - add column if needed
            });
        }

        // Filter by price range if provided
        if (isset($params['min_price'])) {
            $query->where('price_per_night', '>=', $params['min_price']);
        }
        if (isset($params['max_price'])) {
            $query->where('price_per_night', '<=', $params['max_price']);
        }

        // Filter by rating if provided
        if (isset($params['min_rating'])) {
            $query->where('rating', '>=', $params['min_rating']);
        }

        // Only get manually added hotels (agent-added hotels)
        $query->where('is_manual', true);

        $hotels = $query->get()->map(function ($hotel) use ($params) {
            // Get currency code from relationship
            $currencyCode = 'USD'; // default
            if ($hotel->currency) {
                $currencyCode = $hotel->currency->code ?? 'USD';
            }

            return [
                'id' => 'db_' . $hotel->id,
                'name' => $hotel->name,
                'price_per_night' => $hotel->price_per_night, // Normalize key name for view consistency
                'currency' => $currencyCode,
                'rating' => $hotel->stars, // Ensure this key matches what your Blade view uses
                'image' => $hotel->images ? (is_array($hotel->images) ? $hotel->images[0] ?? null : json_decode($hotel->images, true)[0] ?? null) : null,
                'images' => $hotel->images ? (is_array($hotel->images) ? $hotel->images : json_decode($hotel->images, true)) : [],
                'address' => [
                    'streetAddress' => $hotel->location,
                    'city' => $hotel->location,
                    'countryCode' => 'US',
                ],
                'checkin' => $params['checkin'] ?? null,
                'checkout' => $params['checkout'] ?? null,
                'db_id' => $hotel->id,
            ];
        })->toArray();

        return $hotels;
    }

    /**
     * Get detailed information about a specific hotel offer
     * Try Amadeus first, then Duffel with smart provider detection
     */
    public function getHotelDetails($hotelId, $searchParams = [])
    {
        // 1. Database Check (Already good)
        if (strpos($hotelId, 'db_') === 0) {
            return $this->handleDatabaseHotel($hotelId);
        }

        // 2. Identify Provider by ID format (Optimization)
        // Amadeus IDs are usually 8-10 chars (e.g., SEP54H4KQ1)
        // Duffel IDs are usually prefixed or UUID-like (acc_...)
        
        $result = null;

        try {
            // Try Amadeus ONLY if it looks like an Amadeus ID
            if (!str_starts_with($hotelId, 'acc_')) { 
                $result = $this->amadeusService->getHotelDetails($hotelId, $searchParams);
                if ($result) {
                    return $this->parseHotelDetails($result, 'amadeus');
                } else {
                    // Amadeus returned null (hotel not found), log and continue
                    Log::warning("Amadeus returned null for hotel ID: $hotelId", [
                        'hotel_id' => $hotelId,
                        'search_params' => $searchParams
                    ]);
                }
            }
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            Log::error("Amadeus detail fetch failed for $hotelId. Moving to next provider.", [
                'hotel_id' => $hotelId,
                'error' => $errorMessage
            ]);
        }

        try {
            // Only try Duffel if Amadeus failed OR if it's a Duffel ID
            $result = $this->duffelService->getHotelDetails($hotelId);
            if ($result) {
                return $this->parseHotelDetails($result, 'duffel');
            } else {
                // Duffel also returned null (hotel not found)
                Log::warning("Duffel returned null for hotel ID: $hotelId", [
                    'hotel_id' => $hotelId
                ]);
            }
        } catch (\Exception $e) {
            Log::warning("Duffel failed for $hotelId: " . $e->getMessage(), [
                'hotel_id' => $hotelId,
                'error' => $e->getMessage()
            ]);
        }

        return null; // Return null so the Controller can handle "Not Found"
    }

    /**
     * Handle database hotel details
     */
    private function handleDatabaseHotel($hotelId)
    {
        $dbHotelId = str_replace('db_', '', $hotelId);
        $hotel = \App\Models\Hotel::find($dbHotelId);
        
        if ($hotel) {
            // Convert database hotel to API format
            $currencyCode = 'USD'; // default
            if ($hotel->currency) {
                $currencyCode = $hotel->currency->code ?? 'USD';
            }

            return [
                'id' => 'db_' . $hotel->id,
                'name' => $hotel->name,
                'type' => 'Hotel',
                'rating' => $hotel->stars,
                'review_count' => 0,
                'description' => $hotel->description ?? 'Hotel Details',
                'location_details' => [
                    'address' => $hotel->location,
                    'city' => $hotel->location,
                    'country' => 'Kenya', // Default
                    'latitude' => $hotel->latitude ?? null,
                    'longitude' => $hotel->longitude ?? null,
                ],
                'contact' => [
                    'phone' => $hotel->phone ?? '',
                    'email' => $hotel->email ?? '',
                    'website' => '',
                ],
                'amenities' => [],
                'images' => $hotel->images ? (is_array($hotel->images) ? $hotel->images : json_decode($hotel->images, true)) : [],
                'policies' => [
                    'check_in_time' => '02:00 PM',
                    'check_out_time' => '11:00 AM',
                    'cancellation_policy' => 'Standard cancellation policy',
                    'children_policy' => 'Children policy applies',
                    'guarantee_policy' => 'Credit card guarantee required',
                    'late_checkout_policy' => 'Late checkout available upon request',
                ],
                'room_types' => [
                    [
                        'type' => 'Standard Room',
                        'description' => 'Comfortable room with modern amenities',
                        'beds' => 1,
                        'bedType' => 'Standard',
                        'boardType' => '',
                        'guarantee' => 'Not Required',
                        'amenities' => ['City View', 'Free WiFi', 'Air Conditioning', 'Room Service'],
                    ]
                ],
                'price_per_night' => $hotel->price_per_night,
                'currency' => $currencyCode,
                'provider' => 'database',
            ];
        }
        
        Log::warning('Database hotel not found', ['hotel_id' => $hotelId]);
        return null;
    }

    /**
     * Create a booking - determine provider based on hotel ID or source
     */
    public function createBooking(array $bookingData)
    {
        $hotelId = $bookingData['hotel_id'] ?? $bookingData['accommodation_id'] ?? null;

        // Try to determine provider from hotel details
        $hotelDetails = $this->getHotelDetails($hotelId);

        if ($hotelDetails && isset($hotelDetails['provider'])) {
            $provider = $hotelDetails['provider'];

            if ($provider === 'amadeus') {
                return $this->amadeusService->createBooking($bookingData);
            } elseif ($provider === 'duffel') {
                return $this->duffelService->createBooking($bookingData);
            }
        }

        // Default to Amadeus if provider cannot be determined
        Log::info('Could not determine hotel provider, defaulting to Amadeus');
        return $this->amadeusService->createBooking($bookingData);
    }

    /**
     * Get available cities for auto-complete
     * Combine results from both providers
     */
    public function getCitySearch(string $keyword)
    {
        $combinedResults = [];

        // Try Amadeus first
        try {
            $amadeusResults = $this->amadeusService->getCitySearch($keyword);
            if (!empty($amadeusResults)) {
                foreach ($amadeusResults as $result) {
                    $result['provider'] = 'amadeus';
                    $combinedResults[] = $result;
                }
            }
        } catch (\Exception $e) {
            Log::warning('Amadeus city search failed: ' . $e->getMessage());
        }

        // Try Duffel
        try {
            $duffelResults = $this->duffelService->getCitySearch($keyword);
            if (!empty($duffelResults)) {
                foreach ($duffelResults as $result) {
                    $result['provider'] = 'duffel';
                    $combinedResults[] = $result;
                }
            }
        } catch (\Exception $e) {
            Log::warning('Duffel city search failed: ' . $e->getMessage());
        }

        // Remove duplicates based on city name and return top results
        $uniqueResults = [];
        $seen = [];

        foreach ($combinedResults as $result) {
            $key = strtolower(($result['name'] ?? '') . ($result['city'] ?? '') . ($result['country'] ?? ''));
            if (!in_array($key, $seen)) {
                $seen[] = $key;
                $uniqueResults[] = $result;
            }
        }

        return array_slice($uniqueResults, 0, 10);
    }

    /**
     * Step 2: Fetch all available room rates for a search result (Duffel)
     */
    public function fetchRatesForSearchResult($searchResultId)
    {
        return $this->duffelService->fetchRatesForSearchResult($searchResultId);
    }

    /**
     * Step 3: Request final quote for selected rate (Duffel)
     */
    public function requestQuote($rateId)
    {
        return $this->duffelService->requestQuote($rateId);
    }

    /**
     * Parse hotel details from API response
     */
    private function parseHotelDetails($apiResponse, $provider)
    {
        if (!isset($apiResponse['data'])) {
            return null;
        }

        $data = $apiResponse['data'];

        // Handle different response structures based on provider
        if ($provider === 'amadeus') {
            return $this->parseAmadeusHotelDetails($data);
        } elseif ($provider === 'duffel') {
            return $this->parseDuffelHotelDetails($data);
        }

        return null;
    }

    /**
     * Parse Amadeus hotel details
     */
    private function parseAmadeusHotelDetails($data)
    {
        $hotel = $data['hotel'] ?? $data;

        $parsed = [
            'id' => $hotel['hotelId'] ?? $hotel['id'] ?? '',
            'name' => $hotel['name'] ?? 'Hotel Name',
            'type' => $hotel['type'] ?? 'Hotel',
            'rating' => $hotel['rating'] ?? null,
            'review_count' => $hotel['reviews'] ?? 0,
            'description' => $hotel['description'] ?? '',
            'location_details' => [
                'address' => isset($hotel['address']['lines']) && is_array($hotel['address']['lines']) && count($hotel['address']['lines']) > 0 ? implode(', ', $hotel['address']['lines']) : '',
                'city' => $hotel['address']['cityName'] ?? $hotel['address']['city'] ?? '',
                'country' => $hotel['address']['countryCode'] ?? '',
                'latitude' => $hotel['latitude'] ?? null,
                'longitude' => $hotel['longitude'] ?? null,
            ],
            'contact' => [
                'phone' => $hotel['contact']['phone'] ?? '',
                'email' => $hotel['contact']['email'] ?? '',
                'website' => $hotel['contact']['website'] ?? '',
            ],
            'amenities' => $hotel['amenities'] ?? [],
            'images' => [],
            'policies' => [
                'check_in_time' => $hotel['policies']['checkInOut']['checkIn'] ?? '02:00 PM',
                'check_out_time' => $hotel['policies']['checkInOut']['checkOut'] ?? '11:00 AM',
                'cancellation_policy' => $hotel['policies']['cancellation']['description'] ?? '',
                'children_policy' => $hotel['policies']['children']['description'] ?? '',
                'guarantee_policy' => $hotel['policies']['guarantee']['description'] ?? '',
                'late_checkout_policy' => $hotel['policies']['lateCheckOut']['description'] ?? '',
            ],
            'room_types' => [],
            'price_per_night' => 0,
            'currency' => 'USD',
            'provider' => 'amadeus',
        ];

        // Process images
        if (isset($hotel['media']) && is_array($hotel['media'])) {
            foreach ($hotel['media'] as $media) {
                if (isset($media['uri'])) {
                    $parsed['images'][] = [
                        'url' => $media['uri'],
                        'caption' => $media['category'] ?? 'Hotel Image',
                    ];
                }
            }
        }

        // Process room types and offers
        if (isset($data['offers']) && is_array($data['offers'])) {
            foreach ($data['offers'] as $offer) {
                if (isset($offer['room'])) {
                    $room = $offer['room'];
                    $parsed['room_types'][] = [
                        'type' => $room['type'] ?? $room['typeEstimated']['category'] ?? 'Standard Room',
                        'description' => $room['description'] ?? '',
                        'beds' => $room['typeEstimated']['beds'] ?? 1,
                        'bed_type' => $room['typeEstimated']['bedType'] ?? 'Unknown',
                        'price' => $offer['price']['total'] ?? $offer['price']['base'] ?? 0,
                        'currency' => $offer['price']['currency'] ?? 'USD',
                        'amenities' => $room['amenities'] ?? [],
                    ];
                }

                // Set base price from first offer
                if ($parsed['price_per_night'] == 0 && isset($offer['price']['base'])) {
                    $parsed['price_per_night'] = $offer['price']['base'];
                    $parsed['currency'] = $offer['price']['currency'] ?? 'USD';
                }
            }
        }

        return $parsed;
    }

    /**
     * Parse Duffel hotel details
     */
    private function parseDuffelHotelDetails($data)
    {
        $hotel = $data;

        $parsed = [
            'id' => $hotel['id'] ?? '',
            'name' => $hotel['name'] ?? 'Hotel Name',
            'type' => 'Hotel',
            'rating' => $hotel['rating'] ?? null,
            'review_count' => 0,
            'description' => $hotel['description'] ?? '',
            'location_details' => [
                'address' => is_array($hotel['address']) ? implode(', ', $hotel['address']) : ($hotel['address'] ?? ''),
                'city' => $hotel['city_name'] ?? '',
                'country' => $hotel['country_code'] ?? '',
                'latitude' => $hotel['latitude'] ?? null,
                'longitude' => $hotel['longitude'] ?? null,
            ],
            'contact' => [
                'phone' => $hotel['phone_number'] ?? '',
                'email' => $hotel['email'] ?? '',
                'website' => '',
            ],
            'amenities' => $hotel['amenities'] ?? [],
            'images' => [],
            'policies' => [
                'check_in_time' => $hotel['check_in_time'] ?? '02:00 PM',
                'check_out_time' => $hotel['check_out_time'] ?? '11:00 AM',
                'cancellation_policy' => '',
                'children_policy' => '',
                'guarantee_policy' => '',
                'late_checkout_policy' => '',
            ],
            'room_types' => [],
            'price_per_night' => 0,
            'currency' => 'USD',
            'provider' => 'duffel',
        ];

        // Process images
        if (isset($hotel['images']) && is_array($hotel['images'])) {
            foreach ($hotel['images'] as $image) {
                $parsed['images'][] = [
                    'url' => $image,
                    'caption' => 'Hotel Image',
                ];
            }
        }

        return $parsed;
    }

    /**
     * Parse hotel response for display in views
     */
    public function parseSearchResults($apiResponse)
    {
        $hotels = [];

        if (!isset($apiResponse['data'])) {
            return $hotels;
        }

        foreach ($apiResponse['data'] as $offer) {
            // Skip if already processed (hybrid results)
            if (isset($offer['source'])) {
                $hotels[] = $offer;
                continue;
            }

            // API results parsing
            $hotel = [
                'id' => $offer['id'],
                'name' => $offer['name'] ?? 'Hotel Name',
                'price_per_night' => $offer['price'] ?? '0',
                'currency' => $offer['currency'] ?? 'USD',
                'rating' => $offer['rating'] ?? null,
                'image' => $offer['image'] ?? null,
                'address' => $offer['address'] ?? [],
                'checkin' => $offer['checkin'] ?? null,
                'checkout' => $offer['checkout'] ?? null,
                'source' => 'api',
                'source_name' => isset($offer['source_name']) ? $offer['source_name'] : 'Hotel API',
            ];
            $hotels[] = $hotel;
        }

        return $hotels;
    }
}
