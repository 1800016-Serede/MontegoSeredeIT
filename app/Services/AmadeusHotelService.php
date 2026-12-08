<?php

namespace App\Services;

use App\Models\Provider;
use App\Models\Hotel;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

class AmadeusHotelService
{
    protected $provider;
    protected $accessToken;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->provider = Provider::where('name', 'Amadeus')
            ->where('type', 'hotels')
            ->first();
    }

    /**
     * Get or refresh access token from Amadeus OAuth2
     */
    protected function getAccessToken()
    {
        $cacheKey = 'amadeus_hotel_token_' . ($this->provider->id ?? 'default');

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        if (!$this->provider || !$this->provider->api_key || !$this->provider->api_secret) {
            Log::error('Amadeus credentials missing in database.');
            return null;
        }

        try {
            // CLEANUP: Ensure endpoint doesn't have a trailing slash
            $baseUrl = rtrim($this->provider->endpoint, '/');

            // IMPORTANT: Removed the forced production fallback.
            // Test keys ONLY work on test.api.amadeus.com

            $options = [
                'verify' => false, // TEMPORARY: Skip SSL verification for local testing
                'timeout' => 60, // Increased total timeout
                'connect_timeout' => 60, // Increased connect timeout
            ];

            if (env('HTTP_PROXY')) {
                $options['proxy'] = env('HTTP_PROXY');
            }

            $response = Http::asForm()->retry(3, 100)->withOptions($options)->post($baseUrl . '/v1/security/oauth2/token', [
                'grant_type'    => 'client_credentials',
                'client_id'     => trim($this->provider->api_key),
                'client_secret' => trim($this->provider->api_secret),
            ]);

            // Check for DNS resolution errors in token response
            if (!$response->successful()) {
                $responseBody = $response->body();
                $statusCode = $response->status();

                // Check if this is a DNS resolution failure
                if ($statusCode === 0 || strpos($responseBody, 'Could not resolve host') !== false ||
                    strpos($responseBody, 'DNS resolution failed') !== false ||
                    strpos($responseBody, 'Name resolution failure') !== false) {

                    Log::warning('DNS resolution failed for Amadeus token API, attempting fallback mechanisms', [
                        'endpoint' => $baseUrl,
                        'status' => $statusCode,
                        'response_body' => substr($responseBody, 0, 200)
                    ]);

                    goto token_dns_fallback;
                }

                Log::error('Amadeus Hotel Token Error', [
                    'status' => $statusCode,
                    'body' => $response->json() // JSON is easier to read in logs
                ]);

                // If 401, don't just disable it, alert the dev.
                if ($statusCode === 401) {
                    Log::error('Check Amadeus Dashboard: Are these Test or Live keys?');
                }

                return null;
            }

            $tokenData = $response->json();
            $accessToken = $tokenData['access_token'];
            $expiresIn = $tokenData['expires_in'] ?? 1799;

            Cache::put($cacheKey, $accessToken, $expiresIn - 60);

            return trim($accessToken);

            // Token DNS Fallback Mechanisms
            token_dns_fallback:

            // Method 1: Try with direct IP resolution for token
            try {
                Log::info('Attempting token DNS fallback: Direct IP resolution');

                $ipTokenResponse = Http::asForm()->withOptions([
                    'verify' => false,
                    'timeout' => 60,
                    'connect_timeout' => 30,
                    'curl' => [
                        CURLOPT_RESOLVE => ['test.api.amadeus.com:443:18.192.38.254'],
                        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                        CURLOPT_DNS_CACHE_TIMEOUT => 0,
                    ],
                ])->post($baseUrl . '/v1/security/oauth2/token', [
                    'grant_type' => 'client_credentials',
                    'client_id' => trim($this->provider->api_key),
                    'client_secret' => trim($this->provider->api_secret),
                ]);

                if ($ipTokenResponse->successful()) {
                    Log::info('Token DNS fallback successful: Direct IP resolution worked');
                    $tokenData = $ipTokenResponse->json();
                    $accessToken = $tokenData['access_token'];
                    $expiresIn = $tokenData['expires_in'] ?? 1799;
                    Cache::put($cacheKey, $accessToken, $expiresIn - 60);
                    return $accessToken;
                }

                Log::warning('Token DNS fallback failed: Direct IP resolution', [
                    'status' => $ipTokenResponse->status(),
                    'body' => substr($ipTokenResponse->body(), 0, 200)
                ]);

            } catch (\Exception $e) {
                Log::warning('Token DNS fallback exception: Direct IP resolution', [
                    'error' => $e->getMessage()
                ]);
            }

            // Method 2: Try with IPv4 forcing for token
            try {
                Log::info('Attempting token DNS fallback: IPv4 forcing');

                $ipv4TokenResponse = Http::asForm()->withOptions([
                    'verify' => false,
                    'timeout' => 60,
                    'connect_timeout' => 30,
                    'curl' => [
                        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                        CURLOPT_DNS_CACHE_TIMEOUT => 0,
                        CURLOPT_DNS_USE_GLOBAL_CACHE => false,
                    ],
                ])->post($baseUrl . '/v1/security/oauth2/token', [
                    'grant_type' => 'client_credentials',
                    'client_id' => trim($this->provider->api_key),
                    'client_secret' => trim($this->provider->api_secret),
                ]);

                if ($ipv4TokenResponse->successful()) {
                    Log::info('Token DNS fallback successful: IPv4 forcing worked');
                    $tokenData = $ipv4TokenResponse->json();
                    $accessToken = $tokenData['access_token'];
                    $expiresIn = $tokenData['expires_in'] ?? 1799;
                    Cache::put($cacheKey, $accessToken, $expiresIn - 60);
                    return $accessToken;
                }

                Log::warning('Token DNS fallback failed: IPv4 forcing', [
                    'status' => $ipv4TokenResponse->status(),
                    'body' => substr($ipv4TokenResponse->body(), 0, 200)
                ]);

            } catch (\Exception $e) {
                Log::warning('Token DNS fallback exception: IPv4 forcing', [
                    'error' => $e->getMessage()
                ]);
            }

            // All token fallback methods failed
            Log::error('All DNS fallback mechanisms failed for Amadeus token API');
            return null;

        } catch (\Exception $e) {
            Log::error("Amadeus Auth Exception: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Search hotels by location, dates, and guests
     * Searches both API and database for hybrid results
     * @param array $params - Must contain: city_code|destination, checkin, checkout, adults, rooms
     */
    public function searchHotels(array $params)
    {
        $apiResults = [];
        $dbResults = [];

        // Try API search if enabled
        if ($this->provider && $this->provider->is_active) {
            try {
                $apiData = $this->searchHotelsFromAPI($params);
                // Pass the entire apiData to preserve fallback flag
                $apiResults = $this->parseSearchResults($apiData);
                Log::info('Amadeus Hotel API Search Success', [
                    'results_count' => count($apiResults),
                    'is_fallback' => $apiData['fallback'] ?? false
                ]);
            } catch (\Exception $e) {
                // "Nothing found" (code 895) is a valid response, not an error
                if (str_contains($e->getMessage(), 'NOTHING FOUND') || str_contains($e->getMessage(), 'code 895')) {
                    Log::debug('Amadeus Hotel API: No hotels found for criteria');
                } else {
                    Log::warning('Amadeus Hotel API Search Failed: ' . $e->getMessage());
                }
                $apiResults = [];
            }
        }

        // Always search database for agent-added hotels
        try {
            $dbResults = $this->searchHotelsFromDatabase($params);
            Log::info('Hotel Database Search Success', [
                'results_count' => count($dbResults)
            ]);
        } catch (\Exception $e) {
            Log::warning('Hotel Database Search Failed: ' . $e->getMessage());
        }

        // Combine results: API first, then database
        $combinedData = [];
        
        // Add API results with source flag
        foreach ($apiResults as $hotel) {
            $hotel['source'] = 'api';
            $hotel['source_name'] = 'Amadeus';
            $combinedData[] = $hotel;
        }

        // Add database results with source flag
        foreach ($dbResults as $hotel) {
            $hotel['source'] = 'database';
            $hotel['source_name'] = 'Direct Booking';
            $combinedData[] = $hotel;
        }

        return [
            'data' => $combinedData,
            'api_count' => count($apiResults),
            'database_count' => count($dbResults),
            'total' => count($combinedData),
        ];
    }

    /**
     * Search hotels from Amadeus API only
     */
    private function searchHotelsFromAPI(array $params)
    {
        // Normalize parameter names (support both checkin/checkout and checkInDate/checkOutDate)
        if (!isset($params['checkin']) && isset($params['checkInDate'])) {
            $params['checkin'] = $params['checkInDate'];
        }
        if (!isset($params['checkout']) && isset($params['checkOutDate'])) {
            $params['checkout'] = $params['checkOutDate'];
        }
        // Provide default dates if not specified (7-8 days from now)
        if (empty($params['checkin'])) {
            $params['checkin'] = now()->addDays(7)->format('Y-m-d');
        }
        if (empty($params['checkout'])) {
            $params['checkout'] = now()->addDays(8)->format('Y-m-d');
        }

        if (!$this->provider || !$this->provider->is_active) {
            return ['data' => []];
        }

        $token = $this->getAccessToken();

        if (!$token) {
            throw new \Exception('Amadeus API authentication failed');
        }

        // Get city code for hotel list search
        $cityCode = null;
        if (isset($params['city_code']) && !empty($params['city_code']) && strlen($params['city_code']) >= 3) {
            $cityCode = strtoupper($params['city_code']);
        } else if (isset($params['destination']) && !empty($params['destination'])) {
            // If destination looks like "City (CODE)", extract the code
            if (preg_match('/\(([A-Z]{3})\)$/', $params['destination'], $matches)) {
                $cityCode = $matches[1];
            } else {
                // Look up the city code from hotel_city_codes table
                $cityCode = \App\Models\HotelCityCode::findCityCode($params['destination']);
                
                if (!$cityCode) {
                    Log::warning('Could not find city code for destination', [
                        'destination' => $params['destination']
                    ]);
                }
            }
        }

        if (!$cityCode || $cityCode === 'undefined') {
            Log::error('Amadeus Search aborted: cityCode is undefined or missing.');
            return ['data' => []];
        }

        $endpoint = $this->provider->endpoint;

        // Step 1: Get Hotel IDs for the city
        $hotelListResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->retry(3, 100)->withOptions([
            'verify' => false, // TEMPORARY: Skip SSL verification for local testing
            'timeout' => 30,
            'connect_timeout' => 15,
            'curl' => [
                CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4, // Force IPv4
            ],
        ])->get($endpoint . '/v1/reference-data/locations/hotels/by-city', [
            'cityCode' => $cityCode,
        ]);

        // Check for DNS resolution errors in hotel list response
        if (!$hotelListResponse->successful()) {
            $responseBody = $hotelListResponse->body();
            $statusCode = $hotelListResponse->status();

            // Check if this is a DNS resolution failure
            if ($statusCode === 0 || strpos($responseBody, 'Could not resolve host') !== false ||
                strpos($responseBody, 'DNS resolution failed') !== false ||
                strpos($responseBody, 'Name resolution failure') !== false) {

                Log::warning('DNS resolution failed for Amadeus hotel list API, attempting fallback mechanisms', [
                    'endpoint' => $endpoint,
                    'status' => $statusCode,
                    'response_body' => substr($responseBody, 0, 200)
                ]);

                goto hotel_list_dns_fallback;
            }

            Log::error('Failed to get hotel list for city', [
                'cityCode' => $cityCode,
                'status' => $statusCode
            ]);
            return ['data' => []];
        }

        $hotelData = $hotelListResponse->json();
        if (!isset($hotelData['data']) || empty($hotelData['data'])) {
            Log::warning('No hotels found for city', ['cityCode' => $cityCode]);
            return ['data' => []];
        }

        // Take up to 20 hotel IDs
        $hotelIds = collect($hotelData['data'])->pluck('hotelId')->take(20)->toArray();

        if (empty($hotelIds)) {
            Log::warning('No hotel IDs extracted from response', ['cityCode' => $cityCode]);
            return ['data' => []];
        }

        goto skip_hotel_list_fallback;

        // Hotel List DNS Fallback Mechanisms
        hotel_list_dns_fallback:

        // Method 1: Try with direct IP resolution for hotel list
        try {
            Log::info('Attempting hotel list DNS fallback: Direct IP resolution');

            $ipHotelListResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->withOptions([
                'verify' => false,
                'timeout' => 60,
                'connect_timeout' => 30,
                'curl' => [
                    CURLOPT_RESOLVE => ['test.api.amadeus.com:443:18.192.38.254'],
                    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    CURLOPT_DNS_CACHE_TIMEOUT => 0,
                ],
            ])->get($endpoint . '/v1/reference-data/locations/hotels/by-city', [
                'cityCode' => $cityCode,
            ]);

            if ($ipHotelListResponse->successful()) {
                Log::info('Hotel list DNS fallback successful: Direct IP resolution worked');
                $hotelData = $ipHotelListResponse->json();
                goto process_hotel_data;
            }

            Log::warning('Hotel list DNS fallback failed: Direct IP resolution', [
                'status' => $ipHotelListResponse->status(),
                'body' => substr($ipHotelListResponse->body(), 0, 200)
            ]);

        } catch (\Exception $e) {
            Log::warning('Hotel list DNS fallback exception: Direct IP resolution', [
                'error' => $e->getMessage()
            ]);
        }

        // Method 2: Try with IPv4 forcing for hotel list
        try {
            Log::info('Attempting hotel list DNS fallback: IPv4 forcing');

            $ipv4HotelListResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->withOptions([
                'verify' => false,
                'timeout' => 60,
                'connect_timeout' => 30,
                'curl' => [
                    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    CURLOPT_DNS_CACHE_TIMEOUT => 0,
                    CURLOPT_DNS_USE_GLOBAL_CACHE => false,
                ],
            ])->get($endpoint . '/v1/reference-data/locations/hotels/by-city', [
                'cityCode' => $cityCode,
            ]);

            if ($ipv4HotelListResponse->successful()) {
                Log::info('Hotel list DNS fallback successful: IPv4 forcing worked');
                $hotelData = $ipv4HotelListResponse->json();
                goto process_hotel_data;
            }

            Log::warning('Hotel list DNS fallback failed: IPv4 forcing', [
                'status' => $ipv4HotelListResponse->status(),
                'body' => substr($ipv4HotelListResponse->body(), 0, 200)
            ]);

        } catch (\Exception $e) {
            Log::warning('Hotel list DNS fallback exception: IPv4 forcing', [
                'error' => $e->getMessage()
            ]);
        }

        // All hotel list fallback methods failed
        Log::error('All DNS fallback mechanisms failed for Amadeus hotel list API');
        return ['data' => []];

        process_hotel_data:
        if (!isset($hotelData['data']) || empty($hotelData['data'])) {
            Log::warning('No hotels found for city after fallback', ['cityCode' => $cityCode]);
            return ['data' => []];
        }

        // Take up to 20 hotel IDs
        $hotelIds = collect($hotelData['data'])->pluck('hotelId')->take(20)->toArray();

        if (empty($hotelIds)) {
            Log::warning('No hotel IDs extracted from response after fallback', ['cityCode' => $cityCode]);
            return ['data' => []];
        }

        skip_hotel_list_fallback:

        // Store hotel list data for fallback in case offers API fails
        $hotelListData = $hotelData['data'] ?? [];

        // Step 2: Search for offers using those hotel IDs
        $searchParams = [
            'hotelIds' => implode(',', $hotelIds),
            'adults' => $params['adults'] ?? 1,
            'checkInDate' => $params['checkin'],
            'checkOutDate' => $params['checkout'],
        ];

        // Add optional parameters
        if (isset($params['children'])) {
            $searchParams['children'] = $params['children'];
        }
        if (isset($params['rooms'])) {
            $searchParams['roomQuantity'] = $params['rooms'];
        }

        // Note: Don't use retry() here as 400 errors shouldn't be retried
        // and we want to handle them gracefully for fallback
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->withOptions([
            'verify' => false, // TEMPORARY: Skip SSL verification for local testing
            'timeout' => 30,
            'connect_timeout' => 15,
            'curl' => [
                CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4, // Force IPv4
            ],
        ])->get($endpoint . '/v3/shopping/hotel-offers', $searchParams);

        // Check for DNS resolution errors in response body
        if (!$response->successful()) {
            $responseBody = $response->body();
            $statusCode = $response->status();

            // Check if this is a DNS resolution failure
            if ($statusCode === 0 || strpos($responseBody, 'Could not resolve host') !== false ||
                strpos($responseBody, 'DNS resolution failed') !== false ||
                strpos($responseBody, 'Name resolution failure') !== false) {

                Log::warning('DNS resolution failed for Amadeus API, attempting fallback mechanisms', [
                    'endpoint' => $endpoint,
                    'status' => $statusCode,
                    'response_body' => substr($responseBody, 0, 200)
                ]);

                goto dns_fallback;
            }

            // Handle "no availability" errors gracefully - return hotel list without prices
            if ($statusCode === 400) {
                $errorData = json_decode($responseBody, true);
                $errorCode = $errorData['errors'][0]['code'] ?? null;
                
                // Error codes that indicate "no availability" but hotels exist
                // 3494: ROOM OR RATE NOT AVAILABLE OR RESTRICTED
                // 1257: PROVIDER_TIMEOUT - temporary issue
                $noAvailabilityCodes = [3494, 1257, 477];
                
                if (in_array($errorCode, $noAvailabilityCodes) && !empty($hotelListData)) {
                    Log::info('Amadeus offers not available for dates, returning hotel list without prices', [
                        'cityCode' => $cityCode,
                        'errorCode' => $errorCode,
                        'hotelCount' => count($hotelListData)
                    ]);
                    
                    // Return hotel list data formatted as basic hotel info (without offers/prices)
                    return $this->formatHotelListAsFallback($hotelListData, $params);
                }
            }

            throw new \Exception('Amadeus API v3 request failed: ' . $statusCode . ' - ' . $responseBody);
        }

        return $response->json();

        // DNS Fallback Mechanisms
        dns_fallback:

        // Method 1: Try with direct IP resolution
        try {
            Log::info('Attempting DNS fallback: Direct IP resolution');

            $ipResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->withOptions([
                'verify' => false,
                'timeout' => 60,
                'connect_timeout' => 30,
                'curl' => [
                    CURLOPT_RESOLVE => ['test.api.amadeus.com:443:18.192.38.254'],
                    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    CURLOPT_DNS_CACHE_TIMEOUT => 0,
                ],
            ])->get($endpoint . '/v3/shopping/hotel-offers', $searchParams);

            if ($ipResponse->successful()) {
                Log::info('DNS fallback successful: Direct IP resolution worked');
                return $ipResponse->json();
            }

            Log::warning('DNS fallback failed: Direct IP resolution', [
                'status' => $ipResponse->status(),
                'body' => substr($ipResponse->body(), 0, 200)
            ]);

        } catch (\Exception $e) {
            Log::warning('DNS fallback exception: Direct IP resolution', [
                'error' => $e->getMessage()
            ]);
        }

        // Method 2: Try with IPv4 forcing and DNS cache bypass
        try {
            Log::info('Attempting DNS fallback: IPv4 forcing with DNS cache bypass');

            $ipv4Response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->withOptions([
                'verify' => false,
                'timeout' => 60,
                'connect_timeout' => 30,
                'curl' => [
                    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    CURLOPT_DNS_CACHE_TIMEOUT => 0,
                    CURLOPT_DNS_USE_GLOBAL_CACHE => false,
                ],
            ])->get($endpoint . '/v3/shopping/hotel-offers', $searchParams);

            if ($ipv4Response->successful()) {
                Log::info('DNS fallback successful: IPv4 forcing worked');
                return $ipv4Response->json();
            }

            Log::warning('DNS fallback failed: IPv4 forcing', [
                'status' => $ipv4Response->status(),
                'body' => substr($ipv4Response->body(), 0, 200)
            ]);

        } catch (\Exception $e) {
            Log::warning('DNS fallback exception: IPv4 forcing', [
                'error' => $e->getMessage()
            ]);
        }

        // Method 3: Try with different DNS servers (if available)
        try {
            Log::info('Attempting DNS fallback: Alternative DNS approach');

            $altResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->withOptions([
                'verify' => false,
                'timeout' => 60,
                'connect_timeout' => 30,
                'curl' => [
                    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                    CURLOPT_DNS_CACHE_TIMEOUT => 0,
                    CURLOPT_DNS_SERVERS => '8.8.8.8,8.8.4.4', // Google DNS
                ],
            ])->get($endpoint . '/v3/shopping/hotel-offers', $searchParams);

            if ($altResponse->successful()) {
                Log::info('DNS fallback successful: Alternative DNS worked');
                return $altResponse->json();
            }

            Log::warning('DNS fallback failed: Alternative DNS', [
                'status' => $altResponse->status(),
                'body' => substr($altResponse->body(), 0, 200)
            ]);

        } catch (\Exception $e) {
            Log::warning('DNS fallback exception: Alternative DNS', [
                'error' => $e->getMessage()
            ]);
        }

        // All fallback methods failed
        Log::error('All DNS fallback mechanisms failed for Amadeus API');
        throw new \Exception('DNS resolution failed for Amadeus API after trying all fallback methods');
    }

    /**
     * Format hotel list data as fallback when offers are not available
     * This returns basic hotel info without pricing
     */
    private function formatHotelListAsFallback(array $hotelListData, array $params)
    {
        $formattedHotels = [];
        
        foreach ($hotelListData as $hotel) {
            $formattedHotels[] = [
                'type' => 'hotel-offers',
                'hotel' => [
                    'type' => 'hotel',
                    'hotelId' => $hotel['hotelId'] ?? '',
                    'chainCode' => $hotel['chainCode'] ?? '',
                    'dupeId' => $hotel['dupeId'] ?? '',
                    'name' => $hotel['name'] ?? 'Hotel',
                    'cityCode' => $hotel['iataCode'] ?? '',
                    'latitude' => $hotel['geoCode']['latitude'] ?? null,
                    'longitude' => $hotel['geoCode']['longitude'] ?? null,
                    'address' => [
                        'countryCode' => $hotel['address']['countryCode'] ?? '',
                    ],
                ],
                'available' => false, // Mark as availability unknown
                'offers' => [], // No offers available
                // Provide estimated price range based on destination
                'price_unavailable' => true,
                'price_message' => 'Price varies - check availability',
            ];
        }
        
        return [
            'data' => $formattedHotels,
            'fallback' => true,
            'fallback_reason' => 'No room availability for selected dates',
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
                $q->where('location', 'like', '%' . $params['destination'] . '%')
                  ->orWhere('name', 'like', '%' . $params['destination'] . '%');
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
                'price' => $hotel->price_per_night,
                'currency' => $currencyCode,
                'rating' => $hotel->stars, // Use stars field from hotels table
                'image' => $hotel->images ? (is_array($hotel->images) ? $hotel->images[0] ?? null : (json_decode($hotel->images, true)[0] ?? null)) : null,
                'address' => [
                    'streetAddress' => $hotel->location, // Use location field
                    'city' => $hotel->location, // Use location as city
                    'countryCode' => 'US', // Default, could be improved with country relationship
                ],
                'checkin' => $params['checkin'] ?? null,
                'checkout' => $params['checkout'] ?? null,
                'db_id' => $hotel->id,
            ];
        })->toArray();

        return $hotels;
    }

    /**
     * Get detailed information about a specific hotel
     * @param string $hotelId The hotel ID
     * @param array $searchParams Optional search parameters (checkin, checkout, adults, rooms)
     */
    public function getHotelDetails($hotelId, $searchParams = [])
    {
        if (!$this->provider || !$this->provider->is_active) {
            throw new \Exception('Amadeus Hotel provider not configured');
        }

        try {
            $token = $this->getAccessToken();
            $endpoint = rtrim($this->provider->endpoint, '/');

            // 1. Handle Database Hotels
            if (strpos($hotelId, 'db_') === 0) {
                $dbHotelId = str_replace('db_', '', $hotelId);
                $hotel = Hotel::find($dbHotelId);
                if ($hotel) {
                    $currencyCode = 'USD';
                    if ($hotel->currency) {
                        $currencyCode = $hotel->currency->code ?? 'USD';
                    }
                    return [
                        'data' => [
                            'id' => 'db_' . $hotel->id,
                            'hotel' => [
                                'hotelId' => 'db_' . $hotel->id,
                                'name' => $hotel->name,
                                'type' => 'Hotel',
                                'rating' => $hotel->stars,
                                'address' => [
                                    'lines' => [$hotel->location],
                                    'cityName' => $hotel->location,
                                    'countryCode' => 'US',
                                ],
                                'contact' => [
                                    'phone' => $hotel->phone ?? '',
                                    'email' => $hotel->email ?? '',
                                    'website' => '',
                                ],
                                'media' => $hotel->images ? (is_array($hotel->images) ? $hotel->images : json_decode($hotel->images, true)) : [],
                            ],
                            'offers' => [
                                [
                                    'id' => 'db_offer_' . $hotel->id,
                                    'room' => [
                                        'type' => 'Standard Room',
                                        'description' => $hotel->description ?? 'Comfortable room with modern amenities',
                                        'typeEstimated' => [
                                            'category' => 'Standard Room',
                                            'beds' => 1,
                                            'bedType' => 'Standard',
                                        ],
                                        'amenities' => ['Free WiFi', 'Air Conditioning', 'Room Service'],
                                    ],
                                    'price' => [
                                        'total' => $hotel->price_per_night,
                                        'currency' => $currencyCode,
                                    ],
                                    'boardType' => '',
                                    'policies' => [
                                        'cancellation' => [
                                            'description' => 'Standard cancellation policy',
                                        ],
                                        'guarantee' => [
                                            'description' => 'Credit card guarantee required',
                                        ],
                                    ],
                                    'guests' => [
                                        'adults' => 1,
                                        'childAges' => [],
                                    ],
                                ]
                            ],
                            'checkInDate' => $searchParams['checkin'] ?? date('Y-m-d', strtotime('+1 day')),
                            'checkOutDate' => $searchParams['checkout'] ?? date('Y-m-d', strtotime('+2 days')),
                            'roomQuantity' => $searchParams['rooms'] ?? 1,
                        ]
                    ];
                }
                Log::warning('Database hotel not found', ['hotel_id' => $hotelId]);
                return null;
            }

            // 2. Format Dates for Amadeus
            $checkInDate = isset($searchParams['checkin']) ? date('Y-m-d', strtotime($searchParams['checkin'])) : date('Y-m-d', strtotime('+2 days'));
            $checkOutDate = isset($searchParams['checkout']) ? date('Y-m-d', strtotime($searchParams['checkout'])) : date('Y-m-d', strtotime('+3 days'));
            if ($checkInDate < date('Y-m-d')) $checkInDate = date('Y-m-d', strtotime('+1 day'));
            if ($checkOutDate <= $checkInDate) $checkOutDate = date('Y-m-d', strtotime($checkInDate . ' +1 day'));

            // 3. Prepare Parameters
            $cleanHotelId = str_replace('db_', '', $hotelId);
            $baseUrl = rtrim($endpoint, '/') . "/v3/shopping/hotel-offers";
            
            // Use the original hotel ID - don't fallback to hardcoded IDs
            // The system should only use hotel IDs that are returned by the API
            $targetId = $cleanHotelId;
            
            // Use USD as default currency for all hotels
            // Currency will be determined by the API response
            $currencyCode = 'USD';
            
            // Build query parameters
            $queryParams = [
                'hotelIds' => $targetId,
                'adults' => $searchParams['adults'] ?? 1,
                'checkInDate' => $checkInDate,
                'checkOutDate' => $checkOutDate,
                'roomQuantity' => $searchParams['rooms'] ?? 1,
                'currencyCode' => $currencyCode,
            ];
            
            // If the target ID is a city code (like 'LON'), we need to use a different approach
            if (strlen($targetId) === 3 && ctype_upper($targetId)) {
                // This is likely a city code, so we need to first get hotel IDs for this city
                $hotelListResponse = $this->getHotelsByCity($targetId, $token, $endpoint);
                
                if ($hotelListResponse && isset($hotelListResponse['data']) && !empty($hotelListResponse['data'])) {
                    // Get the first hotel ID from the list
                    $firstHotel = $hotelListResponse['data'][0];
                    $queryParams['hotelIds'] = $firstHotel['hotelId'];
                    Log::info('Using hotel ID from city search', ['city' => $targetId, 'hotel_id' => $firstHotel['hotelId']]);
                } else {
                    Log::warning('No hotels found for city', ['city' => $targetId]);
                    return null;
                }
            }
            
            // Build the URL
            $queryString = http_build_query($queryParams);
            $fullUrl = $baseUrl . "?" . $queryString;
            Log::info('Raw Request Attempt', ['url' => $fullUrl, 'currency' => $currencyCode, 'hotel_id' => $queryParams['hotelIds']]);

            // Use clean cURL request to eliminate Laravel Http wrapper interference
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $fullUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Authorization: Bearer " . $token,
                "Accept: application/json"
            ]);
            // Force IPv4 and skip SSL for local testing
            curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            
            $responseBody = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                return json_decode($responseBody, true);
            }

            // Log the error but don't throw exception - return null instead
            Log::error("Amadeus Final Debug", [
                "status" => $httpCode,
                "body" => $responseBody,
                "url_used" => $fullUrl,
                "hotel_id" => $queryParams['hotelIds']
            ]);
            
            // Return null instead of throwing exception to allow graceful fallback
            return null;

        } catch (\Exception $e) {
            Log::error("Error fetching hotel details: " . $e->getMessage(), ['hotel_id' => $hotelId]);
            return null;
        }
    }

    /**
     * Get hotels by city code
     */
    private function getHotelsByCity($cityCode, $token, $endpoint)
    {
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $endpoint . "/v1/reference-data/locations/hotels/by-city?cityCode=" . $cityCode);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Authorization: Bearer " . $token,
                "Accept: application/json"
            ]);
            curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            
            $responseBody = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200) {
                return json_decode($responseBody, true);
            }

            Log::error("Failed to get hotels by city", [
                "status" => $httpCode,
                "body" => $responseBody,
                "city_code" => $cityCode
            ]);
            
            return null;
        } catch (\Exception $e) {
            Log::error("Error getting hotels by city: " . $e->getMessage(), ['city_code' => $cityCode]);
            return null;
        }
    }

    /**
     * Create a booking for a hotel offer
     */
    public function createBooking(array $bookingData)
    {
        if (!$this->provider || !$this->provider->is_active) {
            throw new \Exception('Amadeus Hotel provider not configured');
        }

        try {
            $token = $this->getAccessToken();

            // Structure booking payload according to Amadeus requirements
            $payload = [
                'data' => [
                    'offerId' => $bookingData['offer_id'],
                    'guests' => $this->formatGuests($bookingData['guests'] ?? []),
                    'contactInformation' => [
                        'email' => $bookingData['email'],
                        'phone' => $bookingData['phone'] ?? null,
                    ],
                    'remarks' => $bookingData['remarks'] ?? null,
                ]
            ];

            // Add payment info if provided
            if (isset($bookingData['payment'])) {
                $payload['data']['payments'] = [$bookingData['payment']];
            }

            $endpoint = $this->provider->endpoint;

            // Use the endpoint exactly as configured - no forced fallback

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->retry(3, 100)->withOptions([
                'verify' => false, // TEMPORARY: Skip SSL verification for local testing
                'timeout' => 30,
                'connect_timeout' => 15,
            ])->post($endpoint . '/v1/booking/hotel-bookings', $payload);

            if ($response->successful()) {
                Log::info('Hotel booking created', [
                    'offer_id' => $bookingData['offer_id'],
                    'booking_id' => $response->json()['data']['id'] ?? null
                ]);
                return $response->json();
            }

            Log::error('Hotel booking failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            throw new \Exception('Hotel booking creation failed: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Hotel booking exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Format guest information for Amadeus API
     */
    protected function formatGuests(array $guests)
    {
        return array_map(function ($guest) {
            return [
                'title' => $guest['title'] ?? 'MR',
                'firstName' => $guest['first_name'] ?? $guest['firstName'],
                'lastName' => $guest['last_name'] ?? $guest['lastName'],
                'email' => $guest['email'] ?? null,
                'phone' => $guest['phone'] ?? null,
                'address' => $guest['address'] ?? [
                    'countryCode' => $guest['country_code'] ?? 'US',
                ],
            ];
        }, $guests);
    }

    /**
     * Test API keys by fetching hotel list for a city (doesn't require specific hotel ID)
     * This helps verify if the API keys are working properly
     */
    public function testApiKeys()
    {
        if (!$this->provider || !$this->provider->is_active) {
            Log::error('Amadeus Hotel provider not configured');
            return ['success' => false, 'message' => 'Amadeus Hotel provider not configured'];
        }

        try {
            $token = $this->getAccessToken();

            if (!$token) {
                return ['success' => false, 'message' => 'Failed to get access token'];
            }

            // Test the hotel list endpoint that doesn't require a specific hotel ID
            $testUrl = "https://test.api.amadeus.com/v1/reference-data/locations/hotels/by-city?cityCode=LON";

            // Use clean cURL for this test as well
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $testUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "Authorization: Bearer " . $token,
                "Accept: application/json"
            ]);
            curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            
            $responseBody = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            Log::info('API Key Test Result', [
                'url' => $testUrl,
                'status' => $httpCode,
                'body' => $responseBody
            ]);

            if ($httpCode === 200) {
                $data = json_decode($responseBody, true);
                $hotelCount = count($data['data'] ?? []);
                return [
                    'success' => true,
                    'message' => 'API keys are working! Hotel list endpoint accessible.',
                    'hotel_count' => $hotelCount,
                    'data' => $data
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'API keys may not be authorized for Hotel data',
                    'status' => $httpCode,
                    'response' => $responseBody
                ];
            }

        } catch (\Exception $e) {
            Log::error('API Key Test Exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Exception during API key test: ' . $e->getMessage()];
        }
    }

    /**
     * Get available cities for auto-complete
     */
    public function getCitySearch(string $keyword)
    {
        if (!$this->provider || !$this->provider->is_active) {
            return [];
        }

        try {
            $token = $this->getAccessToken();

            $endpoint = $this->provider->endpoint;

            // Use the endpoint exactly as configured - no forced fallback

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->retry(3, 100)->withOptions([
                'verify' => false, // TEMPORARY: Skip SSL verification for local testing
                'timeout' => 30,
                'connect_timeout' => 15,
            ])->get($endpoint . '/v1/reference-data/locations', [
                'subType' => 'CITY,AIRPORT',
                'keyword' => $keyword,
            ]);

            if ($response->successful()) {
                return $response->json()['data'] ?? [];
            }

            return [];
        } catch (\Exception $e) {
            Log::error('City search error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Parse Amadeus v3 HotelOffer response for display in views
     */
    public function parseSearchResults($apiResponse)
    {
        $hotels = [];
        $isFallback = $apiResponse['fallback'] ?? false;

        if (!isset($apiResponse['data'])) {
            return $hotels;
        }

        foreach ($apiResponse['data'] as $hotelData) {
            try {
            // Check if this is a fallback hotel (no offers available)
            $isPriceUnavailable = $hotelData['price_unavailable'] ?? false;
            
            // Each item in data[] represents a hotel with its offers
            $hotel = $hotelData['hotel'];
            $offers = $hotelData['offers'] ?? [];

            // Use the first offer for basic hotel info
            $firstOffer = $offers[0] ?? [];

            // For fallback hotels, generate a simpler result
            if ($isFallback || $isPriceUnavailable) {
                $hotelId = $hotel['hotelId'] ?? 'hotel_' . uniqid();
                $hotelImages = $this->fetchHotelImages(
                    $hotel['name'] ?? 'Hotel',
                    ['city' => $hotel['cityCode'] ?? null],
                    $hotelId
                );
                
                $parsedHotel = [
                    'id' => $hotelId,
                    'name' => $hotel['name'] ?? 'Hotel Name',
                    'price_per_night' => null,
                    'currency' => 'USD',
                    'price_unavailable' => true,
                    'price_message' => $hotelData['price_message'] ?? 'Price varies - check availability',
                    'rating' => $hotel['rating'] ?? null,
                    'images' => $hotelImages,
                    'address' => [
                        'city' => $hotel['cityCode'] ?? 'Unknown City',
                        'countryCode' => $hotel['address']['countryCode'] ?? 'US',
                    ],
                    'offers' => [],
                    'checkInDate' => null,
                    'checkOutDate' => null,
                    'roomQuantity' => 1,
                    'rateCode' => null,
                    'boardType' => null,
                    'room' => [],
                    'policies' => [],
                    'guests' => [],
                    'room_types' => [[
                        'type' => 'Standard Room',
                        'description' => 'Room details available upon booking',
                        'beds' => 1,
                        'bedType' => 'Standard',
                        'boardType' => '',
                        'guarantee' => 'Not Required',
                        'price' => 0,
                        'price_per_night' => 0,
                        'currency' => 'USD',
                        'occupancy' => '2 Adults',
                        'amenities' => ['Free WiFi', 'Air Conditioning'],
                    ]],
                    'amenities' => ['Free WiFi', 'Air Conditioning'],
                    'source' => 'api',
                    'source_name' => 'Amadeus',
                    'latitude' => $hotel['latitude'] ?? null,
                    'longitude' => $hotel['longitude'] ?? null,
                ];
                
                $hotels[] = $parsedHotel;
                continue;
            }

            // Get hotel ID for image fetching
            $hotelId = $firstOffer['id'] ?? $hotel['hotelId'] ?? 'hotel_' . uniqid();
            
            // Fetch images for this hotel with unique ID
            $hotelImages = $this->fetchHotelImages(
                $hotel['name'] ?? 'Hotel',
                ['city' => $hotel['cityCode'] ?? null],
                $hotelId
            );

            // Extract room types from offers
            $roomTypes = [];
            foreach ($offers as $offer) {
                if (isset($offer['room'])) {
                    $room = $offer['room'];
                    $guests = $offer['guests'] ?? [];
                    $adults = 1;
                    $children = 0;

                    if (is_array($guests)) {
                        $adults = $guests['adults'] ?? 1;
                        $childAges = $guests['childAges'] ?? [];
                        $children = is_array($childAges) ? count($childAges) : 0;
                    }

                    $occupancy = $adults . ' Adult' . ($adults > 1 ? 's' : '');
                    if ($children > 0) {
                        $occupancy .= ', ' . $children . ' Child' . ($children > 1 ? 'ren' : '');
                    }

                    $roomType = [
                        'type' => $room['type'] ?? ($room['typeEstimated']['category'] ?? 'Standard Room'),
                        'description' => $room['description'] ?? 'Comfortable room with modern amenities',
                        'beds' => $room['typeEstimated']['beds'] ?? 1,
                        'bedType' => $room['typeEstimated']['bedType'] ?? 'Standard',
                        'boardType' => $offer['boardType'] ?? '',
                        'guarantee' => (isset($offer['guarantee']) && $offer['guarantee']) ? 'Required' : 'Not Required',
                        'price' => $offer['price']['total'] ?? 0,
                        'price_per_night' => $offer['price']['total'] ?? 0,
                        'currency' => $offer['price']['currency'] ?? 'USD',
                        'occupancy' => $occupancy,
                        'amenities' => isset($room['description']) && is_array($room['description']) && isset($room['description']['text']) ? [$room['description']['text']] : (isset($room['description']) && is_string($room['description']) ? [$room['description']] : ['Free WiFi', 'Air Conditioning']),
                    ];
                    $roomTypes[] = $roomType;
                }
            }

            // If no room types from offers, create a basic one
            if (empty($roomTypes)) {
                $roomTypes[] = [
                    'type' => 'Standard Room',
                    'description' => 'Comfortable room with modern amenities',
                    'beds' => 1,
                    'bedType' => 'Standard',
                    'boardType' => $firstOffer['boardType'] ?? '',
                    'guarantee' => 'Not Required',
                    'price' => $firstOffer['price']['total'] ?? 0,
                    'price_per_night' => $firstOffer['price']['total'] ?? 0,
                    'currency' => $firstOffer['price']['currency'] ?? 'USD',
                    'occupancy' => '2 Adults',
                    'amenities' => ['Free WiFi', 'Air Conditioning', 'Room Service'],
                ];
            }

            // Extract amenities from room descriptions and policies
            $amenities = ['Free WiFi', 'Air Conditioning']; // Default amenities

            // Add amenities from room descriptions if available
            foreach ($roomTypes as $roomType) {
                if (isset($roomType['amenities']) && is_array($roomType['amenities'])) {
                    $amenities = array_merge($amenities, $roomType['amenities']);
                }
            }

            // Add policy-based amenities
            if (isset($firstOffer['policies'])) {
                $policies = $firstOffer['policies'];
                if (isset($policies['cancellation']) && strpos(strtolower($policies['cancellation']), 'free') !== false) {
                    $amenities[] = 'Free Cancellation';
                }
                if (isset($policies['paymentPreference']) && strpos(strtolower($policies['paymentPreference']), 'guarantee') !== false) {
                    $amenities[] = 'Credit Card Guarantee';
                }
            }

            // Remove duplicates and clean up - ensure all are strings
            $amenities = array_map(function($amenity) {
                return is_array($amenity) ? ($amenity['name'] ?? json_encode($amenity)) : (string)$amenity;
            }, $amenities);
            $amenities = array_unique($amenities);

            // CRITICAL FIX: Validate hotel ID before adding to results
            $hotelId = $firstOffer['id'] ?? $hotel['hotelId'] ?? 'unknown';
            
            // Skip hotels with invalid/fake IDs that don't exist in test environment
            $invalidHotelIds = [
                'XM0EJ23OBA', 'SEP54H4KQ1', 'YA535S8JN0', 'U7MM1QM8Z0',
                'TEST123', 'FAKE123', 'INVALID123'
            ];
            
            if (in_array($hotelId, $invalidHotelIds)) {
                Log::warning('Skipping hotel with invalid ID', ['hotel_id' => $hotelId]);
                continue;
            }

            // Additional validation: ensure hotel ID follows expected format
            // Real Amadeus hotel IDs are typically 8-10 alphanumeric characters
            if (strlen($hotelId) < 6 || strlen($hotelId) > 12 || !ctype_alnum($hotelId)) {
                Log::warning('Skipping hotel with invalid ID format', ['hotel_id' => $hotelId]);
                continue;
            }

            $parsedHotel = [
                'id' => $hotelId,
                'name' => $hotel['name'] ?? 'Hotel Name',
                'price_per_night' => $firstOffer['price']['total'] ?? ($hotelData['price_unavailable'] ?? false ? null : '0'),
                'currency' => $firstOffer['price']['currency'] ?? 'USD',
                'price_unavailable' => $hotelData['price_unavailable'] ?? false,
                'price_message' => $hotelData['price_message'] ?? null,
                'rating' => $hotel['rating'] ?? null,
                'images' => $hotelImages, // Add fetched images
                'address' => [
                    'city' => $hotel['cityCode'] ?? 'Unknown City',
                    'countryCode' => 'US', // Default
                ],
                'offers' => $offers, // Keep all offers
                'checkInDate' => $firstOffer['checkInDate'] ?? null,
                'checkOutDate' => $firstOffer['checkOutDate'] ?? null,
                'roomQuantity' => $firstOffer['roomQuantity'] ?? 1,
                'rateCode' => $firstOffer['rateCode'] ?? null,
                'boardType' => $firstOffer['boardType'] ?? null,
                'room' => $firstOffer['room'] ?? [],
                'policies' => $firstOffer['policies'] ?? [],
                'guests' => $firstOffer['guests'] ?? [],
                'room_types' => $roomTypes, // Add extracted room types
                'amenities' => $amenities, // Add extracted amenities
                'source' => 'api',
                'source_name' => 'Amadeus',
            ];

            $hotels[] = $parsedHotel;
            } catch (\Exception $e) {
                Log::error('Error parsing hotel data: ' . $e->getMessage(), [
                    'hotel_data' => $hotelData,
                    'exception' => $e
                ]);
                // Skip this hotel and continue with others
                continue;
            }
        }

        return $hotels;
    }

    /**
     * Fetch hotel images - tries Google Places first, then Unsplash, then curated fallback
     */
    protected function fetchHotelImages($hotelName, $location = null, $hotelId = null)
    {
        // First, try Google Places API for actual hotel photos
        $googleImages = $this->fetchGooglePlacesImages($hotelName, $location, $hotelId);
        if (!empty($googleImages)) {
            return $googleImages;
        }
        
        // Fall back to curated images based on hotel ID for variety
        if ($hotelId) {
            $curatedImages = $this->getCuratedHotelImages($hotelId);
            if (!empty($curatedImages)) {
                return $curatedImages;
            }
        }
        
        $unsplashAccessKey = config('services.unsplash.access_key');
        
        if (!$unsplashAccessKey) {
            Log::warning('Unsplash access key not configured, using placeholder images');
            // Use curated images based on hotel name hash for variety
            return $this->getCuratedHotelImages($hotelName ?? uniqid());
        }

        try {
            // Create multiple search queries, from most specific to most generic
            $searchQueries = $this->buildImageSearchQueries($hotelName, $location);
            
            foreach ($searchQueries as $searchQuery) {
                // Include a unique identifier in cache key to prevent same images
                $cacheKey = 'unsplash_images_' . md5($searchQuery . '_' . ($hotelId ?? $hotelName));
                
                // Check cache first
                if (Cache::has($cacheKey)) {
                    return Cache::get($cacheKey);
                }

                $response = Http::withOptions([
                    'verify' => false,
                    'timeout' => 10,
                ])->get('https://api.unsplash.com/search/photos', [
                    'query' => $searchQuery,
                    'per_page' => 10, // Get more images for variety
                    'orientation' => 'landscape',
                    'client_id' => $unsplashAccessKey,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    
                    $images = [];

                    if (isset($data['results']) && count($data['results']) > 0) {
                        // Use hotel ID hash to pick different images from the result set
                        $offset = $hotelId ? (crc32($hotelId) % max(1, count($data['results']) - 3)) : 0;
                        $selectedResults = array_slice($data['results'], $offset, 3);
                        
                        // If not enough images after offset, wrap around
                        if (count($selectedResults) < 3) {
                            $selectedResults = array_merge($selectedResults, array_slice($data['results'], 0, 3 - count($selectedResults)));
                        }
                        
                        foreach ($selectedResults as $result) {
                            $images[] = [
                                'url' => $result['urls']['regular'] ?? $result['urls']['small'],
                                'thumbnail' => $result['urls']['thumb'],
                                'caption' => $result['description'] ?? $result['alt_description'] ?? $hotelName,
                                'photographer' => $result['user']['name'] ?? 'Unknown',
                                'source' => 'unsplash'
                            ];
                        }
                    }

                    if (!empty($images)) {
                        Cache::put($cacheKey, $images, 3600 * 24); // Cache for 24 hours
                        return $images;
                    }
                }

                Log::warning('Failed to fetch images from Unsplash', [
                    'query' => $searchQuery,
                    'status' => $response->status()
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Unsplash API error: ' . $e->getMessage());
        }

        // Use curated images as fallback with variety based on hotel identifier
        return $this->getCuratedHotelImages($hotelId ?? $hotelName ?? uniqid());
    }

    /**
     * Get curated hotel images with variety based on identifier
     */
    protected function getCuratedHotelImages($identifier)
    {
        // 30 curated high-quality hotel images from Unsplash
        $allImages = [
            // Luxury/Resort style
            'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800&q=80',
            'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=800&q=80',
            'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80',
            'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=800&q=80',
            'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=800&q=80',
            'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=800&q=80',
            // Modern/Business style
            'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800&q=80',
            'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80',
            'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800&q=80',
            'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&q=80',
            // Beach/Tropical style
            'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=800&q=80',
            'https://images.unsplash.com/photo-1439066615861-d1af74d74000?w=800&q=80',
            'https://images.unsplash.com/photo-1570213489059-0aac6626cade?w=800&q=80',
            'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=800&q=80',
            // City/Urban style
            'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80',
            'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
            'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80',
            'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&q=80',
            // Boutique style
            'https://images.unsplash.com/photo-1522798514-97ceb8c4f1c8?w=800&q=80',
            'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=800&q=80',
            'https://images.unsplash.com/photo-1551016043-0c8a42f27315?w=800&q=80',
            'https://images.unsplash.com/photo-1596436889106-be35e843f974?w=800&q=80',
            // Interior style
            'https://images.unsplash.com/photo-1590381105924-c72589b9ef3f?w=800&q=80',
            'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=800&q=80',
            'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&q=80',
            'https://images.unsplash.com/photo-1595576508898-0ad5c879a061?w=800&q=80',
            // Pool/Spa style
            'https://images.unsplash.com/photo-1573052905904-34ad8c27f0cc?w=800&q=80',
            'https://images.unsplash.com/photo-1610641818989-c2051b5e2cfd?w=800&q=80',
            'https://images.unsplash.com/photo-1551918120-9739cb430c6d?w=800&q=80',
            'https://images.unsplash.com/photo-1568084680786-a84f91d1153c?w=800&q=80',
        ];
        
        // Use crc32 hash of identifier to get consistent but varied index
        $hash = is_string($identifier) ? crc32($identifier) : $identifier;
        $startIndex = abs($hash) % count($allImages);
        
        // Get 3 consecutive images starting from the hash-based index
        $images = [];
        for ($i = 0; $i < 3; $i++) {
            $imgIndex = ($startIndex + $i) % count($allImages);
            $images[] = [
                'url' => $allImages[$imgIndex],
                'thumbnail' => str_replace('w=800', 'w=400', $allImages[$imgIndex]),
                'caption' => 'Hotel Image',
                'source' => 'curated'
            ];
        }
        
        return $images;
    }

    /**
     * Fetch hotel images from Google Places API
     * This provides actual photos of the specific hotel
     */
    protected function fetchGooglePlacesImages($hotelName, $location = null, $hotelId = null)
    {
        $apiKey = config('services.google.places.api_key');
        
        if (!$apiKey) {
            Log::debug('Google Places API key not configured');
            return [];
        }

        // Create a unique cache key for this hotel
        $cacheKey = 'google_places_images_' . md5($hotelName . '_' . ($hotelId ?? ''));
        
        // Check cache first (cache for 7 days since hotel photos don't change often)
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            // Build search query with hotel name and location
            $searchQuery = $hotelName;
            if ($location) {
                if (is_array($location) && isset($location['city'])) {
                    $searchQuery .= ' ' . $location['city'];
                } elseif (is_string($location)) {
                    $searchQuery .= ' ' . $location;
                }
            }
            $searchQuery .= ' hotel';

            // Step 1: Find the place using Text Search
            $searchUrl = 'https://maps.googleapis.com/maps/api/place/textsearch/json';
            $searchResponse = Http::withOptions([
                'verify' => false,
                'timeout' => 10,
            ])->get($searchUrl, [
                'query' => $searchQuery,
                'type' => 'lodging',
                'key' => $apiKey,
            ]);

            if (!$searchResponse->successful()) {
                Log::warning('Google Places Text Search failed', [
                    'status' => $searchResponse->status(),
                    'query' => $searchQuery
                ]);
                return [];
            }

            $searchData = $searchResponse->json();
            
            if (empty($searchData['results'])) {
                Log::debug('No Google Places results found', ['query' => $searchQuery]);
                return [];
            }

            // Get the first (best match) result
            $place = $searchData['results'][0];
            $placeId = $place['place_id'] ?? null;
            
            // Check if we have photos in the search result
            $photos = $place['photos'] ?? [];
            
            if (empty($photos) && $placeId) {
                // Step 2: Get Place Details for more photos
                $detailsUrl = 'https://maps.googleapis.com/maps/api/place/details/json';
                $detailsResponse = Http::withOptions([
                    'verify' => false,
                    'timeout' => 10,
                ])->get($detailsUrl, [
                    'place_id' => $placeId,
                    'fields' => 'photos,name',
                    'key' => $apiKey,
                ]);

                if ($detailsResponse->successful()) {
                    $detailsData = $detailsResponse->json();
                    $photos = $detailsData['result']['photos'] ?? [];
                }
            }

            if (empty($photos)) {
                Log::debug('No photos found for place', ['place_id' => $placeId]);
                return [];
            }

            // Build image URLs from photo references (get up to 3 photos)
            $images = [];
            foreach (array_slice($photos, 0, 3) as $photo) {
                $photoReference = $photo['photo_reference'] ?? null;
                if (!$photoReference) continue;

                // Google Places Photo URL
                $photoUrl = 'https://maps.googleapis.com/maps/api/place/photo?' . http_build_query([
                    'maxwidth' => 800,
                    'photo_reference' => $photoReference,
                    'key' => $apiKey,
                ]);
                
                $thumbnailUrl = 'https://maps.googleapis.com/maps/api/place/photo?' . http_build_query([
                    'maxwidth' => 400,
                    'photo_reference' => $photoReference,
                    'key' => $apiKey,
                ]);

                $images[] = [
                    'url' => $photoUrl,
                    'thumbnail' => $thumbnailUrl,
                    'caption' => $place['name'] ?? $hotelName,
                    'photographer' => $photo['html_attributions'][0] ?? 'Google Places',
                    'source' => 'google_places'
                ];
            }

            if (!empty($images)) {
                // Cache for 7 days
                Cache::put($cacheKey, $images, 3600 * 24 * 7);
                Log::info('Google Places images fetched successfully', [
                    'hotel' => $hotelName,
                    'images_count' => count($images)
                ]);
                return $images;
            }

        } catch (\Exception $e) {
            Log::error('Google Places API error: ' . $e->getMessage(), [
                'hotel' => $hotelName
            ]);
        }

        return [];
    }

    /**
     * Build multiple search queries from most specific to most generic
     */
    protected function buildImageSearchQueries($hotelName, $location = null)
    {
        $queries = [];
        
        // Extract location
        $city = '';
        if ($location && is_array($location) && isset($location['city'])) {
            $city = $location['city'];
        } elseif ($location && is_string($location)) {
            $city = $location;
        }
        
        // 1. Full hotel name + city + hotel
        $queries[] = $hotelName . ($city ? ' ' . $city : '') . ' hotel';
        
        // 2. Extract brand name + city + hotel
        $brand = $this->extractHotelBrand($hotelName);
        if ($brand) {
            $queries[] = $brand . ($city ? ' ' . $city : '') . ' hotel';
        }
        
        // 3. Just city + hotel
        if ($city) {
            $queries[] = $city . ' hotel';
        }
        
        // 4. Generic hotel images
        $queries[] = 'luxury hotel';
        
        return array_unique($queries);
    }

    /**
     * Extract hotel brand from hotel name
     */
    protected function extractHotelBrand($hotelName)
    {
        $brands = [
            'Marriott', 'Hilton', 'Hyatt', 'Sheraton', 'Westin', 'Waldorf',
            'Ritz', 'Four Seasons', 'InterContinental', 'Holiday Inn',
            'Best Western', 'Courtyard', 'Fairfield', 'SpringHill',
            'Residence Inn', 'TownePlace', 'Aloft', 'AC Hotels',
            'Ibis', 'Novotel', 'Mercure', 'Pullman', 'Sofitel'
        ];
        
        foreach ($brands as $brand) {
            if (stripos($hotelName, $brand) !== false) {
                return $brand;
            }
        }
        
        return null;
    }

    /**
     * Get placeholder images when API fails
     */
    protected function getPlaceholderImages()
    {
        return [
            [
                'url' => URL::asset('build/img/hotels/hotel-01.jpg'),
                'thumbnail' => URL::asset('build/img/hotels/hotel-01.jpg'),
                'caption' => 'Hotel Image',
                'source' => 'placeholder'
            ],
            [
                'url' => URL::asset('build/img/hotels/hotel-02.jpg'),
                'thumbnail' => URL::asset('build/img/hotels/hotel-02.jpg'),
                'caption' => 'Hotel Image',
                'source' => 'placeholder'
            ],
            [
                'url' => URL::asset('build/img/hotels/hotel-03.jpg'),
                'thumbnail' => URL::asset('build/img/hotels/hotel-03.jpg'),
                'caption' => 'Hotel Image',
                'source' => 'placeholder'
            ]
        ];
    }
}

