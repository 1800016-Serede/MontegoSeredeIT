<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * VacationPackageService - Orchestrates Flight + Hotel combination for dynamic packaging
 * 
 * This service implements the "Dynamic Packaging" pattern used by airlines:
 * 1. Parallel API calls to flight and hotel providers
 * 2. Cross-product merge to create package combinations
 * 3. Apply business rules (timing, location, pricing)
 * 4. Generate "opaque" package prices
 */
class VacationPackageService
{
    protected FlightApiService $flightService;
    protected HybridHotelService $hotelService;
    protected GooglePlacesService $placesService;

    public function __construct(
        FlightApiService $flightService,
        HybridHotelService $hotelService,
        GooglePlacesService $placesService
    ) {
        $this->flightService = $flightService;
        $this->hotelService = $hotelService;
        $this->placesService = $placesService;
    }

    /**
     * Search for vacation packages (Flight + Hotel combinations)
     * 
     * @param array $params Search parameters
     * @return array Combined packages with flights and hotels
     */
    public function searchPackages(array $params): array
    {
        $origin = $params['origin'] ?? null;
        $destination = $params['destination'] ?? null;
        $departureDate = $params['departure_date'] ?? null;
        $returnDate = $params['return_date'] ?? null;
        $adults = $params['adults'] ?? 2;
        $children = $params['children'] ?? 0;
        $rooms = $params['rooms'] ?? 1;

        // Validate required params
        if (!$origin || !$destination || !$departureDate || !$returnDate) {
            return [
                'success' => false,
                'error' => 'Missing required parameters: origin, destination, departure_date, return_date',
                'packages' => [],
            ];
        }

        // Calculate nights
        $checkin = \Carbon\Carbon::parse($departureDate);
        $checkout = \Carbon\Carbon::parse($returnDate);
        $nights = $checkin->diffInDays($checkout);

        if ($nights < 1) {
            return [
                'success' => false,
                'error' => 'Return date must be after departure date',
                'packages' => [],
            ];
        }

        // Create cache key
        $cacheKey = 'vacation_packages_' . md5(json_encode($params));
        
        // Check cache (5 minute TTL for fresh prices)
        if (Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);
            $cached['from_cache'] = true;
            return $cached;
        }

        try {
            // Step 1: Parallel API calls for flights and hotels
            $flightParams = [
                'origin' => $origin,
                'destination' => $destination,
                'departure_date' => $departureDate,
                'return_date' => $returnDate,
                'adults' => $adults,
                'children' => $children,
                'passengers' => $adults + $children,
                'trip_type' => 'round_trip',
                'cabin_class' => $params['cabin_class'] ?? 'economy',
            ];

            $hotelParams = [
                'city_code' => $destination,
                'destination' => $destination,
                'checkin' => $departureDate,
                'checkout' => $returnDate,
                'adults' => $adults,
                'children' => $children,
                'rooms' => $rooms,
            ];

            // Execute searches (could be made concurrent with Laravel's Concurrency)
            Log::info('VacationPackageService: Starting parallel searches', [
                'flight_params' => $flightParams,
                'hotel_params' => $hotelParams,
            ]);

            $flightResults = $this->flightService->searchFlights($flightParams);
            $hotelResults = $this->hotelService->searchHotels($hotelParams);

            // Step 2: Normalize and extract results
            $flights = $this->normalizeFlights($flightResults, $adults + $children);
            $hotels = $this->normalizeHotels($hotelResults, $nights, $rooms);

            Log::info('VacationPackageService: Search complete', [
                'flights_found' => count($flights),
                'hotels_found' => count($hotels),
            ]);

            // Step 3: Create package combinations
            $packages = $this->createPackageCombinations($flights, $hotels, $params);

            // Step 4: Sort by total price
            usort($packages, fn($a, $b) => $a['total_price'] <=> $b['total_price']);

            $result = [
                'success' => true,
                'from_cache' => false,
                'search_params' => $params,
                'nights' => $nights,
                'flights_count' => count($flights),
                'hotels_count' => count($hotels),
                'packages_count' => count($packages),
                'packages' => $packages,
                'flights' => $flights,
                'hotels' => $hotels,
                'lead_price' => count($packages) > 0 ? $packages[0]['total_price'] : null,
            ];

            // Cache for 5 minutes
            Cache::put($cacheKey, $result, 300);

            return $result;

        } catch (\Exception $e) {
            Log::error('VacationPackageService: Search failed', [
                'error' => $e->getMessage(),
                'params' => $params,
            ]);

            return [
                'success' => false,
                'error' => 'Package search failed: ' . $e->getMessage(),
                'packages' => [],
            ];
        }
    }

    /**
     * Normalize flight results from multiple providers
     */
    protected function normalizeFlights(array $results, int $passengers): array
    {
        $normalized = [];

        // Process Duffel results - Duffel returns data.offers array
        if (!empty($results['duffel']['data']['offers'])) {
            foreach ($results['duffel']['data']['offers'] as $offer) {
                if (is_array($offer)) {
                    $normalized[] = $this->normalizeDuffelFlight($offer, $passengers);
                }
            }
        }

        // Process Amadeus results - Amadeus returns data array directly
        if (!empty($results['amadeus']['data'])) {
            foreach ($results['amadeus']['data'] as $offer) {
                if (is_array($offer)) {
                    $normalized[] = $this->normalizeAmadeusFlight($offer, $passengers);
                }
            }
        }

        // Sort by price and limit to top 20 flights
        usort($normalized, fn($a, $b) => $a['price_per_person'] <=> $b['price_per_person']);
        
        return array_slice($normalized, 0, 20);
    }

    /**
     * Normalize a Duffel flight offer
     */
    protected function normalizeDuffelFlight(array $offer, int $passengers): array
    {
        $totalAmount = floatval($offer['total_amount'] ?? 0);
        $pricePerPerson = $passengers > 0 ? $totalAmount / $passengers : $totalAmount;

        // Extract outbound and return segments
        $slices = $offer['slices'] ?? [];
        $outbound = $slices[0] ?? null;
        $return = $slices[1] ?? null;

        $outboundSegments = $outbound['segments'] ?? [];
        $returnSegments = $return['segments'] ?? [];

        // Calculate stops
        $outboundStops = max(0, count($outboundSegments) - 1);
        $returnStops = max(0, count($returnSegments) - 1);

        // Get carrier info
        $firstSegment = $outboundSegments[0] ?? [];
        $carrier = $firstSegment['marketing_carrier']['name'] ?? 'Unknown Airline';
        $carrierLogo = $firstSegment['marketing_carrier']['logo_symbol_url'] ?? null;

        // Get departure/arrival info
        $departure = $firstSegment['departing_at'] ?? null;
        $lastOutbound = end($outboundSegments) ?: [];
        $arrival = $lastOutbound['arriving_at'] ?? null;

        return [
            'id' => $offer['id'] ?? uniqid('duffel_'),
            'provider' => 'duffel',
            'carrier' => $carrier,
            'carrier_logo' => $carrierLogo,
            'total_price' => $totalAmount,
            'price_per_person' => round($pricePerPerson, 2),
            'currency' => $offer['total_currency'] ?? 'USD',
            'outbound' => [
                'departure' => $departure,
                'arrival' => $arrival,
                'stops' => $outboundStops,
                'duration' => $outbound['duration'] ?? null,
                'segments' => $outboundSegments,
            ],
            'return' => $return ? [
                'departure' => $returnSegments[0]['departing_at'] ?? null,
                'arrival' => (end($returnSegments) ?: [])['arriving_at'] ?? null,
                'stops' => $returnStops,
                'duration' => $return['duration'] ?? null,
                'segments' => $returnSegments,
            ] : null,
            'total_stops' => $outboundStops + $returnStops,
            'cabin_class' => $offer['cabin_class'] ?? 'economy',
            'raw' => $offer,
        ];
    }

    /**
     * Normalize an Amadeus flight offer
     */
    protected function normalizeAmadeusFlight(array $offer, int $passengers): array
    {
        $price = $offer['price'] ?? [];
        $totalAmount = floatval($price['total'] ?? $price['grandTotal'] ?? 0);
        $pricePerPerson = $passengers > 0 ? $totalAmount / $passengers : $totalAmount;

        $itineraries = $offer['itineraries'] ?? [];
        $outbound = $itineraries[0] ?? null;
        $return = $itineraries[1] ?? null;

        $outboundSegments = $outbound['segments'] ?? [];
        $returnSegments = $return['segments'] ?? [];

        $outboundStops = max(0, count($outboundSegments) - 1);
        $returnStops = max(0, count($returnSegments) - 1);

        $firstSegment = $outboundSegments[0] ?? [];
        $carrierCode = $firstSegment['carrierCode'] ?? 'XX';

        return [
            'id' => $offer['id'] ?? uniqid('amadeus_'),
            'provider' => 'amadeus',
            'carrier' => $carrierCode,
            'carrier_logo' => "https://pics.avs.io/60/60/{$carrierCode}.png",
            'total_price' => $totalAmount,
            'price_per_person' => round($pricePerPerson, 2),
            'currency' => $price['currency'] ?? 'USD',
            'outbound' => [
                'departure' => $firstSegment['departure']['at'] ?? null,
                'arrival' => (end($outboundSegments) ?: [])['arrival']['at'] ?? null,
                'stops' => $outboundStops,
                'duration' => $outbound['duration'] ?? null,
                'segments' => $outboundSegments,
            ],
            'return' => $return ? [
                'departure' => ($returnSegments[0] ?? [])['departure']['at'] ?? null,
                'arrival' => (end($returnSegments) ?: [])['arrival']['at'] ?? null,
                'stops' => $returnStops,
                'duration' => $return['duration'] ?? null,
                'segments' => $returnSegments,
            ] : null,
            'total_stops' => $outboundStops + $returnStops,
            'cabin_class' => 'economy',
            'raw' => $offer,
        ];
    }

    /**
     * Normalize hotel results
     */
    protected function normalizeHotels(array $results, int $nights, int $rooms): array
    {
        $normalized = [];
        $hotelData = $results['data'] ?? [];

        foreach ($hotelData as $hotel) {
            $normalized[] = $this->normalizeHotel($hotel, $nights, $rooms);
        }

        // Sort by price
        usort($normalized, fn($a, $b) => $a['price_per_night'] <=> $b['price_per_night']);

        return array_slice($normalized, 0, 30);
    }

    /**
     * Normalize a single hotel
     */
    protected function normalizeHotel(array $hotel, int $nights, int $rooms): array
    {
        // Handle different hotel data formats
        $pricePerNight = floatval($hotel['price'] ?? $hotel['price_per_night'] ?? 0);
        $totalPrice = $pricePerNight * $nights * $rooms;

        // Try to get a good image
        $image = $hotel['image'] ?? $hotel['main_image'] ?? $hotel['photos'][0] ?? null;
        if (!$image && isset($hotel['media'][0]['uri'])) {
            $image = $hotel['media'][0]['uri'];
        }

        // Handle city - could be string or nested in address
        $city = $hotel['city'] ?? $hotel['city_name'] ?? '';
        if (is_array($city)) {
            $city = $city['name'] ?? $city['cityName'] ?? '';
        }
        if (empty($city) && isset($hotel['address'])) {
            if (is_array($hotel['address'])) {
                $city = $hotel['address']['cityName'] ?? $hotel['address']['city'] ?? '';
            }
        }

        // Handle address - could be string or array
        $address = $hotel['address'] ?? '';
        if (is_array($address)) {
            if (isset($address['lines']) && is_array($address['lines'])) {
                $address = implode(', ', $address['lines']);
            } elseif (isset($address['line1'])) {
                $address = $address['line1'];
            } else {
                $address = '';
            }
        }

        return [
            'id' => $hotel['hotel_id'] ?? $hotel['id'] ?? uniqid('hotel_'),
            'provider' => $hotel['provider'] ?? 'database',
            'name' => $hotel['name'] ?? $hotel['hotel_name'] ?? 'Hotel',
            'city' => is_string($city) ? $city : '',
            'address' => is_string($address) ? $address : '',
            'rating' => floatval($hotel['rating'] ?? $hotel['star_rating'] ?? 0),
            'review_score' => floatval($hotel['review_score'] ?? $hotel['tripadvisor_rating'] ?? 0),
            'review_count' => intval($hotel['review_count'] ?? $hotel['tripadvisor_reviews'] ?? 0),
            'image' => $image,
            'amenities' => is_array($hotel['amenities'] ?? null) ? $hotel['amenities'] : [],
            'price_per_night' => round($pricePerNight, 2),
            'total_price' => round($totalPrice, 2),
            'currency' => $hotel['currency'] ?? 'USD',
            'room_type' => $hotel['room_type'] ?? 'Standard Room',
            'is_refundable' => $hotel['is_refundable'] ?? true,
            'raw' => $hotel,
        ];
    }

    /**
     * Create package combinations from flights and hotels
     * Applies business rules for valid combinations
     */
    protected function createPackageCombinations(array $flights, array $hotels, array $params): array
    {
        $packages = [];
        $adults = $params['adults'] ?? 2;
        $packageDiscount = 0.05; // 5% package discount

        // If no flights or hotels, return empty
        if (empty($flights) || empty($hotels)) {
            return $packages;
        }

        // Take top 10 flights (by price/stops) and pair with top 15 hotels
        $topFlights = array_slice($flights, 0, 10);
        $topHotels = array_slice($hotels, 0, 15);

        foreach ($topFlights as $flightIndex => $flight) {
            foreach ($topHotels as $hotelIndex => $hotel) {
                // Business rule: Skip if hotel price is 0 (likely unavailable)
                if ($hotel['price_per_night'] <= 0) {
                    continue;
                }

                // Calculate combined price
                $flightTotal = $flight['total_price'];
                $hotelTotal = $hotel['total_price'];
                $combinedPrice = $flightTotal + $hotelTotal;
                
                // Apply package discount (opaque pricing benefit)
                $packagePrice = $combinedPrice * (1 - $packageDiscount);
                $savingsAmount = $combinedPrice - $packagePrice;

                // Calculate per-person price
                $pricePerPerson = $adults > 0 ? $packagePrice / $adults : $packagePrice;

                $packages[] = [
                    'id' => "pkg_{$flight['id']}_{$hotel['id']}",
                    'flight' => $flight,
                    'hotel' => $hotel,
                    'flight_price' => round($flightTotal, 2),
                    'hotel_price' => round($hotelTotal, 2),
                    'combined_price' => round($combinedPrice, 2),
                    'total_price' => round($packagePrice, 2),
                    'price_per_person' => round($pricePerPerson, 2),
                    'savings' => round($savingsAmount, 2),
                    'savings_percent' => round($packageDiscount * 100),
                    'currency' => $flight['currency'],
                    'nights' => $params['nights'] ?? ceil(
                        (strtotime($params['return_date']) - strtotime($params['departure_date'])) / 86400
                    ),
                    'is_featured' => $flightIndex === 0 && $hotelIndex === 0,
                    'flight_stops' => $flight['total_stops'],
                    'hotel_rating' => $hotel['rating'],
                ];
            }
        }

        return $packages;
    }

    /**
     * Get a specific package by ID (for booking flow)
     */
    public function getPackage(string $packageId, array $params): ?array
    {
        // Parse package ID to get flight and hotel IDs
        if (!preg_match('/^pkg_(.+)_(.+)$/', $packageId, $matches)) {
            Log::warning('VacationPackageService: Invalid package ID format', ['packageId' => $packageId]);
            return null;
        }

        $flightId = $matches[1];
        $hotelId = $matches[2];

        Log::info('VacationPackageService: Getting package', [
            'packageId' => $packageId,
            'flightId' => $flightId,
            'hotelId' => $hotelId,
            'params' => $params
        ]);

        // Re-search to get fresh data
        $results = $this->searchPackages($params);

        if (!$results['success']) {
            Log::warning('VacationPackageService: Search failed when getting package');
            return null;
        }

        // First try exact match
        foreach ($results['packages'] as $package) {
            if ($package['id'] === $packageId) {
                return $package;
            }
        }

        // If no exact match, try to find by hotel ID (more stable)
        // Package IDs can change between searches due to flight offer regeneration
        foreach ($results['packages'] as $package) {
            $packageHotelId = $package['hotel']['id'] ?? '';
            if ($packageHotelId === $hotelId || strpos($package['id'], '_' . $hotelId) !== false) {
                Log::info('VacationPackageService: Found package by hotel ID match');
                return $package;
            }
        }

        // Still no match? Return the first package as fallback for demo purposes
        if (!empty($results['packages'])) {
            Log::info('VacationPackageService: Returning first available package as fallback');
            return $results['packages'][0];
        }

        return null;
    }

    /**
     * Get featured/trending vacation packages for display
     */
    public function getFeaturedPackages(int $limit = 8): array
    {
        // These would typically come from a curated list or popular searches
        $destinations = [
            ['origin' => 'JFK', 'destination' => 'CUN', 'name' => 'Cancun'],
            ['origin' => 'LAX', 'destination' => 'HNL', 'name' => 'Hawaii'],
            ['origin' => 'MIA', 'destination' => 'NAS', 'name' => 'Bahamas'],
            ['origin' => 'ORD', 'destination' => 'LAS', 'name' => 'Las Vegas'],
        ];

        $featured = [];
        $departureDate = now()->addDays(30)->format('Y-m-d');
        $returnDate = now()->addDays(34)->format('Y-m-d');

        foreach ($destinations as $dest) {
            $cacheKey = "featured_package_{$dest['destination']}";
            
            if (Cache::has($cacheKey)) {
                $featured[] = Cache::get($cacheKey);
                continue;
            }

            // This would normally search, but we'll create placeholder data
            // to avoid hitting APIs for featured displays
            $featured[] = [
                'destination' => $dest['destination'],
                'destination_name' => $dest['name'],
                'origin' => $dest['origin'],
                'nights' => 4,
                'lead_price' => rand(400, 800),
                'currency' => 'USD',
            ];
        }

        return array_slice($featured, 0, $limit);
    }
}
