<?php

namespace App\Services;

use App\Models\CachedFlightPrice;
use App\Models\Airport;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class DestinationRecommendationService
{
    /**
     * Get recommended destinations for the homepage carousel.
     *
     * @param string|null $userRegion The user's region (e.g., 'kenya', 'global')
     * @param int $limit Number of destinations to return
     * @return array
     */
    public function getRecommendedDestinations($userRegion = null, $limit = 6)
    {
        // If no region specified, try to get from user location or default to global
        $region = $userRegion ?? 'global';

        // Try to get cached destinations for the region
        $destinations = $this->getCachedDestinations($region, $limit);

        // If we don't have enough cached destinations, fall back to popular destinations
        if (count($destinations) < $limit) {
            $fallbackDestinations = $this->getFallbackDestinations($region, $limit - count($destinations));
            $destinations = array_merge($destinations, $fallbackDestinations);
        }

        // If still not enough, get global trending destinations
        if (count($destinations) < $limit) {
            $globalDestinations = $this->getFallbackDestinations('global', $limit - count($destinations));
            $destinations = array_merge($destinations, $globalDestinations);
        }

        return array_slice($destinations, 0, $limit);
    }

    /**
     * Get cached destinations for a specific region.
     */
    protected function getCachedDestinations($region, $limit)
    {
        return CachedFlightPrice::forRegion($region)
            ->withValidPrices()
            ->recent(12) // Only use prices cached within last 12 hours
            ->limit($limit)
            ->get()
            ->map(function ($price) {
                return $this->formatDestinationData($price);
            })
            ->toArray();
    }

    /**
     * Get fallback destinations when cached data is insufficient.
     */
    protected function getFallbackDestinations($region, $limit)
    {
        $destinations = [];
        $popularDestinations = $this->getPopularDestinationsByRegion($region);
        $used = [];
        foreach ($popularDestinations as $destination) {
            if (count($destinations) >= $limit) break;
            $key = $destination['destination_city_code'] . '-' . $destination['origin_city_code'];
            if (isset($used[$key])) continue; // skip duplicates
            $used[$key] = true;
            // Always push fallback destination (do not check for cache)
            $destinations[] = $this->createFallbackDestination($destination);
        }
        return $destinations;
    }

    /**
     * Format destination data for the frontend.
     */
    protected function formatDestinationData($price)
    {
        return [
            'id' => $price->id,
            'origin_city' => $price->origin_city_name,
            'origin_code' => substr($price->origin_city_code, 0, 3), // Use first 3 chars as airport code
            'origin_country' => 'Kenya', // Default, can be made dynamic
            'destination_city' => $price->destination_city_name,
            'destination_code' => substr($price->destination_city_code, 0, 3), // Use first 3 chars as airport code
            'country' => $price->country_code,
            'price' => intval($price->formatted_price),
            'currency' => $price->currency,
            'airline' => $price->airline_name,
            'duration' => $price->formatted_duration,
            'image_url' => $price->image_url ?: $this->getImageForDestination($price->destination_city_name),
            'geolocation_region' => $price->geolocation_region,
            'priority' => $price->priority,
            'cached_at' => $price->cached_at,
            'search_url' => $this->buildSearchUrl($price->origin_city_code, $price->destination_city_code),
        ];
    }

    /**
     * Create fallback destination data when no cached price is available.
     */
    protected function createFallbackDestination($destination)
    {
        // Generate estimated price based on distance
        $estimatedPrice = $this->estimatePrice($destination['origin_city_code'], $destination['destination_city_code']);

        return [
            'id' => null,
            'origin_city' => $destination['origin_city_name'],
            'origin_code' => substr($destination['origin_city_code'], 0, 3),
            'origin_country' => 'Kenya', // Can be made dynamic
            'destination_city' => $destination['destination_city_name'],
            'destination_code' => substr($destination['destination_city_code'], 0, 3),
            'country' => $destination['country_code'],
            'price' => intval($estimatedPrice),
            'currency' => $destination['currency'],
            'airline' => $destination['airline_name'] ?? 'Multiple Airlines',
            'duration' => $destination['duration'] ?? null,
            'image_url' => $destination['image_url'] ?? $this->getImageForDestination($destination['destination_city_name']),
            'geolocation_region' => $destination['geolocation_region'],
            'priority' => $destination['priority'],
            'cached_at' => null,
            'search_url' => $this->buildSearchUrl($destination['origin_city_code'], $destination['destination_city_code']),
        ];
    }

    /**
     * Get popular destinations based on region.
     */
    protected function getPopularDestinationsByRegion($region)
    {
        $destinations = [];

        if ($region === 'kenya' || $region === 'global') {
            // Popular routes from Nairobi (NBO)
            $destinations = [
                [
                    'origin_city_code' => 'NBO',
                    'origin_city_name' => 'Nairobi',
                    'destination_city_code' => 'UKA',
                    'destination_city_name' => 'Ukunda',
                    'country_code' => 'KE',
                    'currency' => 'KES',
                    'airline_name' => 'Kenya Airways',
                    'duration' => '45',
                    'geolocation_region' => 'kenya',
                    'priority' => 10,
                    'image_url' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800&q=80',
                ],
                [
                    'origin_city_code' => 'NBO',
                    'origin_city_name' => 'Nairobi',
                    'destination_city_code' => 'MBA',
                    'destination_city_name' => 'Mombasa',
                    'country_code' => 'KE',
                    'currency' => 'KES',
                    'airline_name' => 'Kenya Airways',
                    'duration' => '50',
                    'geolocation_region' => 'kenya',
                    'priority' => 9,
                    'image_url' => 'https://images.unsplash.com/photo-1566084729330-dee7be1a3654?w=800&q=80',
                ],
                [
                    'origin_city_code' => 'NBO',
                    'origin_city_name' => 'Nairobi',
                    'destination_city_code' => 'ZNZ',
                    'destination_city_name' => 'Zanzibar',
                    'country_code' => 'TZ',
                    'currency' => 'KES',
                    'airline_name' => 'Multiple Airlines',
                    'duration' => '120',
                    'geolocation_region' => 'global',
                    'priority' => 8,
                    'image_url' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=800&q=80',
                ],
                [
                    'origin_city_code' => 'NBO',
                    'origin_city_name' => 'Nairobi',
                    'destination_city_code' => 'LON',
                    'destination_city_name' => 'London',
                    'country_code' => 'GB',
                    'currency' => 'KES',
                    'airline_name' => 'Multiple Airlines',
                    'duration' => '840',
                    'geolocation_region' => 'global',
                    'priority' => 7,
                    'image_url' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?w=800&q=80',
                ],
                [
                    'origin_city_code' => 'NBO',
                    'origin_city_name' => 'Nairobi',
                    'destination_city_code' => 'DXB',
                    'destination_city_name' => 'Dubai',
                    'country_code' => 'AE',
                    'currency' => 'KES',
                    'airline_name' => 'Emirates',
                    'duration' => '360',
                    'geolocation_region' => 'global',
                    'priority' => 6,
                    'image_url' => 'https://images.unsplash.com/photo-1516570101029-179775b6a154?w=800&q=80',
                ],
                [
                    'origin_city_code' => 'NBO',
                    'origin_city_name' => 'Nairobi',
                    'destination_city_code' => 'CPT',
                    'destination_city_name' => 'Cape Town',
                    'country_code' => 'ZA',
                    'currency' => 'KES',
                    'airline_name' => 'Multiple Airlines',
                    'duration' => '360',
                    'geolocation_region' => 'global',
                    'priority' => 5,
                    'image_url' => 'https://images.unsplash.com/photo-1574936243645-4bd8f461f348?w=800&q=80',
                ],
            ];
        }

        // Add global trending destinations if needed
        if ($region === 'global') {
            $destinations = array_merge($destinations, [
                [
                    'origin_city_code' => 'NBO',
                    'origin_city_name' => 'Nairobi',
                    'destination_city_code' => 'PAR',
                    'destination_city_name' => 'Paris',
                    'country_code' => 'FR',
                    'currency' => 'KES',
                    'airline_name' => 'Multiple Airlines',
                    'duration' => '600',
                    'geolocation_region' => 'global',
                    'priority' => 4,
                    'image_url' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&q=80',
                ],
                [
                    'origin_city_code' => 'NBO',
                    'origin_city_name' => 'Nairobi',
                    'destination_city_code' => 'NYC',
                    'destination_city_name' => 'New York',
                    'country_code' => 'US',
                    'currency' => 'KES',
                    'airline_name' => 'Multiple Airlines',
                    'duration' => '720',
                    'geolocation_region' => 'global',
                    'priority' => 3,
                    'image_url' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=800&q=80',
                ],
            ]);
        }

        return $destinations;
    }

    /**
     * Estimate price based on destination distance.
     */
    protected function estimatePrice($originCode, $destinationCode)
    {
        // Simple estimation based on destination
        $estimates = [
            'UKA' => 8000,  // Ukunda
            'MBA' => 12000, // Mombasa
            'ZNZ' => 25000, // Zanzibar
            'LON' => 65000, // London
            'DXB' => 35000, // Dubai
            'CPT' => 45000, // Cape Town
            'PAR' => 55000, // Paris
            'NYC' => 85000, // New York
        ];

        return $estimates[$destinationCode] ?? 20000;
    }


    /**
     * Build search URL for flight search
     */
    protected function buildSearchUrl($originCode, $destinationCode)
    {
        // Build URL for flight search with pre-filled parameters
        $params = [
            'origin' => $originCode,
            'destination' => $destinationCode,
            'departure_date' => now()->addDays(7)->format('Y-m-d'),
            'return_date' => now()->addDays(14)->format('Y-m-d'),
            'passengers' => 1,
            'adults' => 1,
            'children' => 0,
            'infants' => 0,
            'cabin_class' => 'economy',
            'trip_type' => 'oneway'
        ];
        
        return route('flights.search') . '?' . http_build_query($params);
    }

    /**
     * Get flight price from Duffel API.
     */
    protected function getDuffelPrice($originCode, $destinationCode)
    {
        try {
            // This would integrate with your existing Duffel API service
            // For now, return mock data
            return [
                'price' => $this->estimatePrice($originCode, $destinationCode),
                'currency' => 'KES',
                'airline_code' => 'KQ',
                'airline_name' => 'Kenya Airways',
                'duration' => rand(45, 840),
            ];
        } catch (\Exception $e) {
            Log::warning("Duffel API failed for route {$originCode}-{$destinationCode}: " . $e->getMessage());
            return null;
        }
    }
}