<?php

namespace App\Services;

use App\Support\HttpClientOptions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GooglePlacesService
{
    protected ?string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.google.places.api_key');
    }

    /**
     * Check if API is configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->apiKey);
    }

    /**
     * Get the API key for frontend use
     */
    public function getApiKey(): ?string
    {
        return $this->apiKey;
    }

    /**
     * Search for a place and get comprehensive details
     */
    public function getPlaceDetails(string $name, ?string $city = null, ?string $country = null, ?float $lat = null, ?float $lng = null): ?array
    {
        if (!$this->isConfigured()) {
            Log::debug('Google Places API key not configured');
            return null;
        }

        // Build search query
        $searchQuery = $name;
        if ($city) {
            $searchQuery .= ' ' . $city;
        }
        if ($country) {
            $searchQuery .= ' ' . $country;
        }

        // Create cache key
        $cacheKey = 'google_places_details_' . md5($searchQuery);
        
        // Check cache (7 days)
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            // Step 1: Text Search to find the place
            $searchUrl = 'https://maps.googleapis.com/maps/api/place/textsearch/json';
            $searchParams = [
                'query' => $searchQuery,
                'key' => $this->apiKey,
            ];

            // Add location bias if coordinates available
            if ($lat && $lng) {
                $searchParams['location'] = "{$lat},{$lng}";
                $searchParams['radius'] = 5000; // 5km radius
            }

            $searchResponse = Http::withOptions([
                'verify' => HttpClientOptions::verify(),
                'timeout' => 15,
            ])->get($searchUrl, $searchParams);

            if (!$searchResponse->successful()) {
                Log::warning('Google Places Text Search failed', [
                    'status' => $searchResponse->status(),
                    'query' => $searchQuery
                ]);
                return null;
            }

            $searchData = $searchResponse->json();
            
            if (empty($searchData['results'])) {
                Log::debug('No Google Places results found', ['query' => $searchQuery]);
                return null;
            }

            // Get the first (best match) result
            $place = $searchData['results'][0];
            $placeId = $place['place_id'] ?? null;

            if (!$placeId) {
                return null;
            }

            // Step 2: Get detailed place information
            $detailsUrl = 'https://maps.googleapis.com/maps/api/place/details/json';
            $detailsResponse = Http::withOptions([
                'verify' => HttpClientOptions::verify(),
                'timeout' => 15,
            ])->get($detailsUrl, [
                'place_id' => $placeId,
                'fields' => 'name,formatted_address,geometry,photos,reviews,rating,user_ratings_total,types,opening_hours,website,formatted_phone_number,url',
                'key' => $this->apiKey,
            ]);

            if (!$detailsResponse->successful()) {
                Log::warning('Google Places Details failed', ['place_id' => $placeId]);
                return null;
            }

            $detailsData = $detailsResponse->json();
            $result = $detailsData['result'] ?? null;

            if (!$result) {
                return null;
            }

            // Build the response
            $placeDetails = [
                'place_id' => $placeId,
                'name' => $result['name'] ?? $name,
                'address' => $result['formatted_address'] ?? null,
                'rating' => $result['rating'] ?? null,
                'total_reviews' => $result['user_ratings_total'] ?? 0,
                'website' => $result['website'] ?? null,
                'phone' => $result['formatted_phone_number'] ?? null,
                'maps_url' => $result['url'] ?? null,
                'photos' => $this->buildPhotoUrls($result['photos'] ?? [], 5),
                'reviews' => $this->formatReviews($result['reviews'] ?? []),
                'geometry' => $result['geometry'] ?? null,
            ];

            // Cache for 7 days
            Cache::put($cacheKey, $placeDetails, 3600 * 24 * 7);

            return $placeDetails;

        } catch (\Exception $e) {
            Log::error('Google Places API error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get nearby places (restaurants, attractions, etc.)
     */
    public function getNearbyPlaces(float $lat, float $lng, string $type = 'tourist_attraction', int $radius = 3000, int $limit = 6): array
    {
        if (!$this->isConfigured()) {
            return [];
        }

        $cacheKey = "google_nearby_{$type}_" . md5("{$lat}_{$lng}_{$radius}");
        
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $url = 'https://maps.googleapis.com/maps/api/place/nearbysearch/json';
            $response = Http::withOptions([
                'verify' => HttpClientOptions::verify(),
                'timeout' => 15,
            ])->get($url, [
                'location' => "{$lat},{$lng}",
                'radius' => $radius,
                'type' => $type,
                'key' => $this->apiKey,
            ]);

            if (!$response->successful()) {
                return [];
            }

            $data = $response->json();
            $places = [];

            foreach (array_slice($data['results'] ?? [], 0, $limit) as $place) {
                $photo = null;
                if (!empty($place['photos'][0]['photo_reference'])) {
                    $photo = $this->buildPhotoUrl($place['photos'][0]['photo_reference'], 200);
                }

                $places[] = [
                    'name' => $place['name'] ?? 'Unknown',
                    'rating' => $place['rating'] ?? null,
                    'total_reviews' => $place['user_ratings_total'] ?? 0,
                    'vicinity' => $place['vicinity'] ?? null,
                    'types' => $place['types'] ?? [],
                    'photo' => $photo,
                    'place_id' => $place['place_id'] ?? null,
                    'is_open' => $place['opening_hours']['open_now'] ?? null,
                ];
            }

            // Cache for 24 hours
            Cache::put($cacheKey, $places, 3600 * 24);

            return $places;

        } catch (\Exception $e) {
            Log::error('Google Places Nearby Search error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get multiple types of nearby places
     */
    public function getAllNearbyPlaces(float $lat, float $lng): array
    {
        return [
            'restaurants' => $this->getNearbyPlaces($lat, $lng, 'restaurant', 2000, 4),
            'attractions' => $this->getNearbyPlaces($lat, $lng, 'tourist_attraction', 5000, 4),
            'shopping' => $this->getNearbyPlaces($lat, $lng, 'shopping_mall', 3000, 3),
            'entertainment' => $this->getNearbyPlaces($lat, $lng, 'night_club|bar', 2000, 3),
        ];
    }

    /**
     * Build photo URLs from photo references
     */
    protected function buildPhotoUrls(array $photos, int $limit = 5): array
    {
        $urls = [];
        foreach (array_slice($photos, 0, $limit) as $photo) {
            $photoRef = $photo['photo_reference'] ?? null;
            if (!$photoRef) continue;

            $urls[] = [
                'large' => $this->buildPhotoUrl($photoRef, 800),
                'medium' => $this->buildPhotoUrl($photoRef, 400),
                'thumbnail' => $this->buildPhotoUrl($photoRef, 200),
                'attribution' => $photo['html_attributions'][0] ?? null,
            ];
        }
        return $urls;
    }

    /**
     * Build a single photo URL
     */
    protected function buildPhotoUrl(string $photoReference, int $maxWidth = 800): string
    {
        return 'https://maps.googleapis.com/maps/api/place/photo?' . http_build_query([
            'maxwidth' => $maxWidth,
            'photo_reference' => $photoReference,
            'key' => $this->apiKey,
        ]);
    }

    /**
     * Format reviews for display
     */
    protected function formatReviews(array $reviews): array
    {
        $formatted = [];
        foreach (array_slice($reviews, 0, 5) as $review) {
            $formatted[] = [
                'author_name' => $review['author_name'] ?? 'Anonymous',
                'author_photo' => $review['profile_photo_url'] ?? null,
                'rating' => $review['rating'] ?? 0,
                'text' => $review['text'] ?? '',
                'time' => $review['relative_time_description'] ?? '',
                'timestamp' => $review['time'] ?? null,
            ];
        }
        return $formatted;
    }
}
