<?php

namespace App\Http\Controllers;

use App\Support\HttpClientOptions;
use Illuminate\Http\Request;
use App\Models\{Hotel, Review, Faq, Booking, HotelCityCode, Promotion, UserPromotion};
use App\Services\{HybridHotelService, AmadeusHotelService};
use App\Mail\DuffelAccessDetails;
use Illuminate\Support\Facades\{Log, Mail, URL, Cache, Http, Auth};
use Carbon\Carbon;

class HotelBookingController extends Controller
{
    protected $hotelService;

    public function __construct(HybridHotelService $hotelService)
    {
        $this->hotelService = $hotelService;
    }

    /**
     * Helper to clean 'undefined' strings and handle session storage
     */
    private function syncSearchParameters(Request $request)
    {
        $params = ['destination', 'destination_iata', 'checkin', 'checkout', 'rooms', 'adults', 'children', 'infants', 'min_price', 'max_price'];

        // Default values for parameters
        $defaults = [
            'destination' => null,
            'destination_iata' => null,
            'checkin' => null,
            'checkout' => null,
            'rooms' => 1,
            'adults' => 1,
            'children' => 0,
            'infants' => 0,
            'min_price' => null,
            'max_price' => null,
        ];

        foreach ($params as $param) {
            $value = $request->get($param);

            // Critical fix: Convert literal "undefined" string to null
            if ($value === 'undefined' || empty($value)) {
                $value = null;
            }

            // If no value from request, check session, otherwise use default
            if ($value === null) {
                $value = $request->session()->get("hotel_$param", $defaults[$param]);
            } else {
                // Convert dates if necessary
                if (in_array($param, ['checkin', 'checkout'])) {
                    $value = $this->convertDateFormat($value);
                }
            }

            // Store in session (always store a value, using defaults if needed)
            $request->session()->put("hotel_$param", $value ?: $defaults[$param]);
        }

        // Return unified array prioritized by Request, then Session, then Defaults
        return [
            'destination' => $request->get('destination') ?: $request->session()->get('hotel_destination'),
            'city_code'   => $request->get('destination_iata') ?: $request->session()->get('hotel_destination_iata'),
            'checkin'     => $request->session()->get('hotel_checkin'),
            'checkout'    => $request->session()->get('hotel_checkout'),
            'adults'      => (int)($request->get('adults') ?: $request->session()->get('hotel_adults', 1)),
            'rooms'       => (int)($request->get('rooms') ?: $request->session()->get('hotel_rooms', 1)),
            'children'    => (int)($request->get('children') ?: $request->session()->get('hotel_children', 0)),
            'infants'     => (int)($request->get('infants') ?: $request->session()->get('hotel_infants', 0)),
            'min_price'   => $request->session()->get('hotel_min_price'),
            'max_price'   => $request->session()->get('hotel_max_price'),
            'page'        => (int)$request->get('page', 1),
        ];
    }

    /**
     * Convert date from DD-MM-YYYY to YYYY-MM-DD format
     */
    private function convertDateFormat($date)
    {
        if (!$date || preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return $date;

        if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $date, $matches)) {
            return "{$matches[3]}-{$matches[2]}-{$matches[1]}";
        }
        return $date;
    }

    private function emptyResultState($data)
    {
        return array_merge($data, [
            'hotels' => [],
            'apiCount' => 0,
            'dbCount' => 0,
            'amadeusCount' => 0,
            'duffelCount' => 0,
            'filterData' => ['prices' => [], 'ratings' => [], 'amenities' => []]
        ]);
    }

    /**
     * Hotels landing page - Trip.com style with featured destinations and search
     */
    public function index(Request $request)
    {
        // Get popular hotel destinations
        $popularDestinations = $this->getPopularHotelDestinations();
        
        // Get featured hotels from database or API
        $featuredHotels = $this->getFeaturedHotels();
        
        // Get promotional offers
        $promotions = $this->getHotelPromotions();
        
        // Get inspiration destinations (places you may like)
        $inspirationDestinations = $this->getInspirationDestinations();
        
        return view('hotels', [
            'popularDestinations' => $popularDestinations,
            'featuredHotels' => $featuredHotels,
            'promotions' => $promotions,
            'inspirationDestinations' => $inspirationDestinations,
        ]);
    }

    /**
     * API endpoint to get user's location based on IP address
     * Uses free IP geolocation service
     */
    public function getUserLocation(Request $request)
    {
        // Try to get from browser geolocation first (if coordinates provided)
        $latitude = $request->get('latitude');
        $longitude = $request->get('longitude');
        
        if ($latitude && $longitude) {
            // Reverse geocode to get country
            $country = $this->reverseGeocodeCountry($latitude, $longitude);
            return response()->json([
                'success' => true,
                'source' => 'coordinates',
                'latitude' => $latitude,
                'longitude' => $longitude,
                'country' => $country,
                'country_code' => $this->getCountryCode($country),
            ]);
        }
        
        // Fallback to IP-based geolocation
        $ip = $request->ip();
        
        // Handle localhost/development - default to Kenya for testing
        if ($ip === '127.0.0.1' || $ip === '::1' || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return response()->json([
                'success' => true,
                'source' => 'default_local',
                'country' => 'Kenya',
                'country_code' => 'KE',
                'city' => 'Nairobi',
            ]);
        }
        
        // Use free IP geolocation API
        try {
            $response = Http::withOptions([
                'verify' => HttpClientOptions::verify(),
                'timeout' => 5,
            ])->get("http://ip-api.com/json/{$ip}");
            
            if ($response->successful()) {
                $data = $response->json();
                if ($data['status'] === 'success') {
                    return response()->json([
                        'success' => true,
                        'source' => 'ip',
                        'country' => $data['country'],
                        'country_code' => $data['countryCode'],
                        'city' => $data['city'] ?? null,
                        'latitude' => $data['lat'] ?? null,
                        'longitude' => $data['lon'] ?? null,
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::warning('IP geolocation failed: ' . $e->getMessage());
        }
        
        // Default fallback
        return response()->json([
            'success' => true,
            'source' => 'default',
            'country' => 'Kenya',
            'country_code' => 'KE',
        ]);
    }
    
    /**
     * Reverse geocode coordinates to get country name
     */
    private function reverseGeocodeCountry($latitude, $longitude)
    {
        try {
            $apiKey = config('services.google.places.api_key');
            if ($apiKey) {
                $response = Http::withOptions(['verify' => HttpClientOptions::verify(), 'timeout' => 5])
                    ->get('https://maps.googleapis.com/maps/api/geocode/json', [
                        'latlng' => "$latitude,$longitude",
                        'key' => $apiKey,
                        'result_type' => 'country',
                    ]);
                
                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['results'][0]['address_components'])) {
                        foreach ($data['results'][0]['address_components'] as $component) {
                            if (in_array('country', $component['types'])) {
                                return $component['long_name'];
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('Reverse geocoding failed: ' . $e->getMessage());
        }
        
        return 'Kenya'; // Default
    }
    
    /**
     * Get country code from country name
     */
    private function getCountryCode($countryName)
    {
        $codes = [
            'Kenya' => 'KE', 'Tanzania' => 'TZ', 'Uganda' => 'UG', 'Rwanda' => 'RW', 'Ethiopia' => 'ET',
            'United States' => 'US', 'USA' => 'US', 'United Kingdom' => 'GB', 'UK' => 'GB',
            'France' => 'FR', 'Germany' => 'DE', 'Japan' => 'JP', 'South Korea' => 'KR',
            'United Arab Emirates' => 'AE', 'UAE' => 'AE', 'South Africa' => 'ZA', 'Egypt' => 'EG',
            'Nigeria' => 'NG', 'Ghana' => 'GH', 'Morocco' => 'MA', 'India' => 'IN',
            'China' => 'CN', 'Australia' => 'AU', 'Canada' => 'CA', 'Brazil' => 'BR',
        ];
        
        return $codes[$countryName] ?? 'KE';
    }
    
    /**
     * API endpoint for popular destinations with geolocation support
     */
    public function getPopularDestinationsApi(Request $request)
    {
        $country = $request->get('country', 'Kenya');
        $countryCode = $request->get('country_code', 'KE');
        
        $destinations = $this->getPopularHotelDestinationsGeo($country, $countryCode);
        
        return response()->json([
            'success' => true,
            'destinations' => $destinations,
            'user_country' => $country,
        ]);
    }
    
    /**
     * API endpoint for inspiration destinations with geolocation support
     */
    public function getInspirationDestinationsApi(Request $request)
    {
        $country = $request->get('country', 'Kenya');
        $countryCode = $request->get('country_code', 'KE');
        
        $destinations = $this->getInspirationDestinationsGeo($country, $countryCode);
        
        return response()->json([
            'success' => true,
            'destinations' => $destinations,
            'user_country' => $country,
        ]);
    }
    
    /**
     * Get popular destinations with geolocation-based prioritization
     * Shows local destinations first, then global mix
     */
    private function getPopularHotelDestinationsGeo($userCountry = 'Kenya', $countryCode = 'KE')
    {
        $cacheKey = 'popular_hotel_destinations_geo_' . md5($userCountry);
        
        return Cache::remember($cacheKey, 3600, function () use ($userCountry, $countryCode) {
            // Define regional groupings for better recommendations
            $regions = [
                'East Africa' => ['Kenya', 'Tanzania', 'Uganda', 'Rwanda', 'Ethiopia', 'Burundi'],
                'Southern Africa' => ['South Africa', 'Zimbabwe', 'Zambia', 'Botswana', 'Namibia', 'Mozambique'],
                'North Africa' => ['Egypt', 'Morocco', 'Tunisia', 'Algeria'],
                'West Africa' => ['Nigeria', 'Ghana', 'Senegal', 'Ivory Coast'],
                'Middle East' => ['United Arab Emirates', 'UAE', 'Saudi Arabia', 'Qatar', 'Oman', 'Bahrain'],
                'Europe' => ['United Kingdom', 'UK', 'France', 'Germany', 'Italy', 'Spain', 'Netherlands'],
                'Asia' => ['Japan', 'South Korea', 'China', 'Thailand', 'Singapore', 'Malaysia', 'India'],
                'Americas' => ['United States', 'USA', 'Canada', 'Brazil', 'Mexico', 'Argentina'],
            ];
            
            // Find user's region
            $userRegion = null;
            foreach ($regions as $region => $countries) {
                if (in_array($userCountry, $countries)) {
                    $userRegion = $region;
                    break;
                }
            }
            
            $destinations = collect();
            
            // 1. Get local destinations (same country) - 4 max
            $localDests = HotelCityCode::where('is_active', true)
                ->where('country', $userCountry)
                ->inRandomOrder()
                ->limit(4)
                ->get();
            $destinations = $destinations->merge($localDests);
            
            // 2. Get regional destinations (same region, different country) - 3 max
            if ($userRegion) {
                $regionalCountries = array_filter($regions[$userRegion], fn($c) => $c !== $userCountry);
                if (!empty($regionalCountries)) {
                    $regionalDests = HotelCityCode::where('is_active', true)
                        ->whereIn('country', $regionalCountries)
                        ->whereNotIn('id', $destinations->pluck('id'))
                        ->inRandomOrder()
                        ->limit(3)
                        ->get();
                    $destinations = $destinations->merge($regionalDests);
                }
            }
            
            // 3. Get global popular destinations - fill remaining to reach 12
            $remaining = 12 - $destinations->count();
            if ($remaining > 0) {
                // Popular global cities to always include
                $popularCities = ['Dubai', 'London', 'Paris', 'New York', 'Tokyo', 'Singapore', 'Bangkok', 'Sydney'];
                
                $globalDests = HotelCityCode::where('is_active', true)
                    ->whereNotIn('id', $destinations->pluck('id'))
                    ->whereNotIn('country', [$userCountry])
                    ->orderByRaw("CASE WHEN city_name IN ('" . implode("','", $popularCities) . "') THEN 0 ELSE 1 END")
                    ->inRandomOrder()
                    ->limit($remaining)
                    ->get();
                $destinations = $destinations->merge($globalDests);
            }
            
            // Build curated images map
            $curatedImages = $this->getCuratedDestinationImages();
            
            return $destinations->map(function ($dest) use ($curatedImages, $userCountry) {
                $image = $this->getGooglePlacesCityImage($dest->city_name, $dest->country, 'popular_geo_' . $dest->city_code);
                $image = $image ?: ($curatedImages[$dest->city_name] ?? 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400&q=80');
                
                return [
                    'city' => $dest->city_name,
                    'country' => $dest->country,
                    'city_code' => $dest->city_code,
                    'image' => $image,
                    'is_local' => $dest->country === $userCountry,
                ];
            })->toArray();
        });
    }
    
    /**
     * Get inspiration destinations with geolocation-based prioritization
     * Shows mix of local and international destinations
     */
    private function getInspirationDestinationsGeo($userCountry = 'Kenya', $countryCode = 'KE')
    {
        $cacheKey = 'inspiration_destinations_geo_' . md5($userCountry);
        
        return Cache::remember($cacheKey, 3600, function () use ($userCountry) {
            // Define haul types based on user's country
            $haulTypes = $this->getHaulTypesForCountry($userCountry);
            
            // Start with "Anywhere" option
            $inspirations = [[
                'name' => 'Anywhere',
                'type' => 'flexible',
                'image' => 'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?w=200&q=80',
                'selected' => true,
            ]];
            
            // 1. Get local destinations (short haul) - 2 max
            $localDests = HotelCityCode::where('is_active', true)
                ->where('country', $userCountry)
                ->inRandomOrder()
                ->limit(2)
                ->get();
            
            foreach ($localDests as $dest) {
                $image = $this->getGooglePlacesCityImage($dest->city_name, $dest->country, 'inspiration_geo_' . $dest->city_code);
                $image = $image ?: $this->getCuratedCityImage($dest->city_name);
                
                $inspirations[] = [
                    'name' => $dest->city_name,
                    'type' => 'Short haul',
                    'image' => $image,
                    'city_code' => $dest->city_code,
                    'is_local' => true,
                ];
            }
            
            // 2. Get medium haul destinations - 2 max
            $mediumHaulCountries = $this->getMediumHaulCountries($userCountry);
            if (!empty($mediumHaulCountries)) {
                $mediumDests = HotelCityCode::where('is_active', true)
                    ->whereIn('country', $mediumHaulCountries)
                    ->inRandomOrder()
                    ->limit(2)
                    ->get();
                
                foreach ($mediumDests as $dest) {
                    $image = $this->getGooglePlacesCityImage($dest->city_name, $dest->country, 'inspiration_geo_' . $dest->city_code);
                    $image = $image ?: $this->getCuratedCityImage($dest->city_name);
                    
                    $inspirations[] = [
                        'name' => $dest->city_name,
                        'type' => 'Medium haul',
                        'image' => $image,
                        'city_code' => $dest->city_code,
                    ];
                }
            }
            
            // 3. Get long haul destinations - 2 max
            $longHaulCountries = $this->getLongHaulCountries($userCountry);
            if (!empty($longHaulCountries)) {
                $longDests = HotelCityCode::where('is_active', true)
                    ->whereIn('country', $longHaulCountries)
                    ->inRandomOrder()
                    ->limit(2)
                    ->get();
                
                foreach ($longDests as $dest) {
                    $image = $this->getGooglePlacesCityImage($dest->city_name, $dest->country, 'inspiration_geo_' . $dest->city_code);
                    $image = $image ?: $this->getCuratedCityImage($dest->city_name);
                    
                    $inspirations[] = [
                        'name' => $dest->city_name,
                        'type' => 'Long haul',
                        'image' => $image,
                        'city_code' => $dest->city_code,
                    ];
                }
            }
            
            return $inspirations;
        });
    }
    
    /**
     * Get medium haul countries relative to user's country
     */
    private function getMediumHaulCountries($userCountry)
    {
        $mediumHaulMap = [
            // East African users
            'Kenya' => ['United Arab Emirates', 'UAE', 'South Africa', 'Egypt', 'Ethiopia', 'India'],
            'Tanzania' => ['United Arab Emirates', 'UAE', 'South Africa', 'Kenya', 'Egypt', 'India'],
            'Uganda' => ['United Arab Emirates', 'UAE', 'South Africa', 'Kenya', 'Ethiopia', 'India'],
            'Rwanda' => ['United Arab Emirates', 'UAE', 'South Africa', 'Kenya', 'Ethiopia', 'India'],
            // Middle East users
            'United Arab Emirates' => ['India', 'Thailand', 'Kenya', 'Egypt', 'Turkey', 'Maldives'],
            'UAE' => ['India', 'Thailand', 'Kenya', 'Egypt', 'Turkey', 'Maldives'],
            // European users
            'United Kingdom' => ['Morocco', 'Egypt', 'Turkey', 'United Arab Emirates', 'UAE'],
            'UK' => ['Morocco', 'Egypt', 'Turkey', 'United Arab Emirates', 'UAE'],
            'France' => ['Morocco', 'Egypt', 'Turkey', 'United Arab Emirates', 'UAE'],
            'Germany' => ['Morocco', 'Egypt', 'Turkey', 'United Arab Emirates', 'UAE'],
            // American users
            'United States' => ['Mexico', 'Caribbean', 'Costa Rica', 'Colombia', 'United Kingdom'],
            'USA' => ['Mexico', 'Caribbean', 'Costa Rica', 'Colombia', 'United Kingdom'],
            // Asian users
            'Japan' => ['South Korea', 'Thailand', 'Singapore', 'Malaysia', 'Taiwan'],
            'South Korea' => ['Japan', 'Thailand', 'Singapore', 'Malaysia', 'Vietnam'],
        ];
        
        return $mediumHaulMap[$userCountry] ?? ['United Arab Emirates', 'South Africa', 'India', 'Thailand'];
    }
    
    /**
     * Get long haul countries relative to user's country
     */
    private function getLongHaulCountries($userCountry)
    {
        $longHaulMap = [
            // East African users - Americas, Europe, Far East
            'Kenya' => ['United States', 'USA', 'United Kingdom', 'UK', 'France', 'Japan', 'Australia'],
            'Tanzania' => ['United States', 'USA', 'United Kingdom', 'UK', 'France', 'Japan', 'Australia'],
            'Uganda' => ['United States', 'USA', 'United Kingdom', 'UK', 'France', 'Japan', 'Australia'],
            'Rwanda' => ['United States', 'USA', 'United Kingdom', 'UK', 'France', 'Japan', 'Australia'],
            // Middle East users
            'United Arab Emirates' => ['United States', 'USA', 'Australia', 'Japan', 'South Africa'],
            'UAE' => ['United States', 'USA', 'Australia', 'Japan', 'South Africa'],
            // European users
            'United Kingdom' => ['United States', 'USA', 'Japan', 'Australia', 'Thailand', 'South Africa'],
            'UK' => ['United States', 'USA', 'Japan', 'Australia', 'Thailand', 'South Africa'],
            'France' => ['United States', 'USA', 'Japan', 'Australia', 'Thailand', 'Kenya'],
            'Germany' => ['United States', 'USA', 'Japan', 'Australia', 'Thailand', 'Kenya'],
            // American users
            'United States' => ['Japan', 'Australia', 'Thailand', 'South Africa', 'Kenya', 'United Kingdom'],
            'USA' => ['Japan', 'Australia', 'Thailand', 'South Africa', 'Kenya', 'United Kingdom'],
            // Asian users
            'Japan' => ['United States', 'USA', 'United Kingdom', 'UK', 'France', 'Australia'],
            'South Korea' => ['United States', 'USA', 'United Kingdom', 'UK', 'France', 'Australia'],
        ];
        
        return $longHaulMap[$userCountry] ?? ['United States', 'United Kingdom', 'Japan', 'France', 'Australia'];
    }
    
    /**
     * Get haul types for destinations relative to user's country
     */
    private function getHaulTypesForCountry($userCountry)
    {
        $haulTypes = [
            'Kenya' => 'Short haul', 'Tanzania' => 'Short haul', 'Uganda' => 'Short haul', 'Rwanda' => 'Short haul',
            'United Arab Emirates' => 'Medium haul', 'UAE' => 'Medium haul', 'South Africa' => 'Medium haul', 'Egypt' => 'Medium haul',
            'United Kingdom' => 'Long haul', 'UK' => 'Long haul', 'France' => 'Long haul', 'Japan' => 'Long haul', 
            'South Korea' => 'Long haul', 'United States' => 'Long haul', 'USA' => 'Long haul',
        ];
        
        // If user is from a different country, adjust the haul types
        return $haulTypes;
    }
    
    /**
     * Get curated images for popular destinations
     */
    private function getCuratedDestinationImages()
    {
        return [
            'Nairobi' => 'https://images.unsplash.com/photo-1611348524140-53c9a25263d6?w=400&q=80',
            'Mombasa' => 'https://images.unsplash.com/photo-1596005554384-d293674c91d7?w=400&q=80',
            'Diani' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=400&q=80',
            'Malindi' => 'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?w=400&q=80',
            'Kisumu' => 'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=400&q=80',
            'Nakuru' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=400&q=80',
            'Dubai' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=400&q=80',
            'London' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=400&q=80',
            'Paris' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=400&q=80',
            'Kigali' => 'https://images.unsplash.com/photo-1614531341773-3bff8b7cb3fc?w=400&q=80',
            'Entebbe' => 'https://images.unsplash.com/photo-1619451334792-150fd785ee74?w=400&q=80',
            'Kampala' => 'https://images.unsplash.com/photo-1619451334792-150fd785ee74?w=400&q=80',
            'Dar es Salaam' => 'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=400&q=80',
            'Zanzibar' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=400&q=80',
            'Arusha' => 'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=400&q=80',
            'Seoul' => 'https://images.unsplash.com/photo-1538485399081-7191377e8241?w=400&q=80',
            'Tokyo' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=400&q=80',
            'Cape Town' => 'https://images.unsplash.com/photo-1580060839134-75a5edca2e99?w=400&q=80',
            'Johannesburg' => 'https://images.unsplash.com/photo-1577948000111-9c970dfe3743?w=400&q=80',
            'Cairo' => 'https://images.unsplash.com/photo-1572252009286-268acec5ca0a?w=400&q=80',
            'New York' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=400&q=80',
            'Las Vegas' => 'https://images.unsplash.com/photo-1605833556294-ea5c7a74f57d?w=400&q=80',
            'Miami' => 'https://images.unsplash.com/photo-1506966953602-c20cc11f75e3?w=400&q=80',
            'Los Angeles' => 'https://images.unsplash.com/photo-1515896769750-31548aa180ed?w=400&q=80',
            'Dallas' => 'https://images.unsplash.com/photo-1545194445-dddb8f4487c6?w=400&q=80',
            'Singapore' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=400&q=80',
            'Bangkok' => 'https://images.unsplash.com/photo-1508009603885-50cf7c579365?w=400&q=80',
            'Sydney' => 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?w=400&q=80',
        ];
    }

    /**
     * Get popular hotel destinations for the landing page
     */
    private function getPopularHotelDestinations()
    {
        return Cache::remember('popular_hotel_destinations_v2', 3600, function () {
            // Get destinations with hotel city codes - prioritize cities with hotels in database
            $citiesWithHotels = Hotel::select('city_code')
                ->whereNotNull('city_code')
                ->distinct()
                ->pluck('city_code')
                ->toArray();
            
            // First get cities that have hotels uploaded
            $destinations = HotelCityCode::where('is_active', true)
                ->when(!empty($citiesWithHotels), function ($query) use ($citiesWithHotels) {
                    return $query->orderByRaw('FIELD(city_code, ?) DESC', [implode(',', $citiesWithHotels)]);
                })
                ->limit(12)
                ->get();

            $curatedImages = [
                'Nairobi' => 'https://images.unsplash.com/photo-1611348524140-53c9a25263d6?w=400&q=80',
                'Mombasa' => 'https://images.unsplash.com/photo-1596005554384-d293674c91d7?w=400&q=80',
                'Dubai' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=400&q=80',
                'London' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=400&q=80',
                'Paris' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=400&q=80',
                'Kigali' => 'https://images.unsplash.com/photo-1614531341773-3bff8b7cb3fc?w=400&q=80',
                'Entebbe' => 'https://images.unsplash.com/photo-1619451334792-150fd785ee74?w=400&q=80',
                'Seoul' => 'https://images.unsplash.com/photo-1538485399081-7191377e8241?w=400&q=80',
                'Tokyo' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=400&q=80',
                'Cape Town' => 'https://images.unsplash.com/photo-1580060839134-75a5edca2e99?w=400&q=80',
                'Johannesburg' => 'https://images.unsplash.com/photo-1577948000111-9c970dfe3743?w=400&q=80',
                'Cairo' => 'https://images.unsplash.com/photo-1572252009286-268acec5ca0a?w=400&q=80',
                'Zanzibar' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=400&q=80',
                'Dar es Salaam' => 'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=400&q=80',
                'New York' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=400&q=80',
                'Miami' => 'https://images.unsplash.com/photo-1506966953602-c20cc11f75e3?w=400&q=80',
                'Los Angeles' => 'https://images.unsplash.com/photo-1515896769750-31548aa180ed?w=400&q=80',
            ];

            return $destinations->map(function ($dest) use ($curatedImages) {
                // Try Google Places API first, then curated fallback
                $image = $this->getGooglePlacesCityImage($dest->city_name, $dest->country, 'popular_dest_' . $dest->city_code);
                $image = $image ?: ($curatedImages[$dest->city_name] ?? 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400&q=80');
                
                return [
                    'city' => $dest->city_name,
                    'country' => $dest->country,
                    'city_code' => $dest->city_code,
                    'image' => $image,
                ];
            })->toArray();
        });
    }

    /**
     * Get featured hotels for the landing page
     */
    private function getFeaturedHotels()
    {
        return Cache::remember('featured_hotels_landing_v2', 3600, function () {
            // Get from database - hotels with rating >= 4 (using new rating column)
            try {
                $hotels = Hotel::where('rating', '>=', 4)
                    ->orderBy('rating', 'desc')
                    ->limit(8)
                    ->get();

                if ($hotels->isNotEmpty()) {
                    return $hotels->map(function ($hotel) {
                        // Try to get real image from Google Places API first
                        $image = $this->getGooglePlacesHotelImage(
                            $hotel->name,
                            $hotel->city_name ?? explode(',', $hotel->location)[0],
                            $hotel->country,
                            'featured_hotel_' . $hotel->id
                        );
                        
                        // Fallback to stored images if Google Places fails
                        if (!$image && !empty($hotel->images) && is_array($hotel->images)) {
                            $firstImage = $hotel->images[0] ?? null;
                            if (is_array($firstImage)) {
                                $image = $firstImage['url'] ?? $firstImage[0] ?? null;
                            } else {
                                $image = $firstImage;
                            }
                            // Handle relative paths
                            if ($image && strpos($image, 'http') !== 0 && strpos($image, '//') !== 0) {
                                $image = url($image);
                            }
                        }
                        
                        // Final fallback to curated image based on city
                        $image = $image ?: $this->getCuratedHotelImage($hotel->city_name ?? 'default');
                        
                        // Determine badge based on rating and stars
                        $badge = 'Featured';
                        if ($hotel->rating >= 4.7) {
                            $badge = 'Top Rated';
                        } elseif ($hotel->stars >= 5) {
                            $badge = 'Luxury';
                        }
                        
                        return [
                            'id' => $hotel->id,
                            'name' => $hotel->name,
                            'city' => $hotel->city_name ?? explode(',', $hotel->location)[0] ?? 'Unknown',
                            'city_code' => $hotel->city_code ?? '',
                            'country' => $hotel->country ?? '',
                            'image' => $image,
                            'rating' => $hotel->rating ?? 4.5,
                            'review_count' => $hotel->review_count ?? rand(500, 3000),
                            'price_from' => $hotel->price_per_night ?? $hotel->price ?? 100,
                            'currency' => 'USD',
                            'badge' => $badge,
                            'stars' => $hotel->stars ?? 4,
                        ];
                    })->toArray();
                }
            } catch (\Exception $e) {
                Log::error('Error fetching featured hotels: ' . $e->getMessage());
            }

            // Return curated fallback data if no hotels in database
            return [
                    [
                        'id' => 1,
                        'name' => 'Serena Hotel Nairobi',
                        'city' => 'Nairobi',
                        'country' => 'Kenya',
                        'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&q=80',
                        'rating' => 4.7,
                        'review_count' => 2517,
                        'price_from' => 180,
                        'currency' => 'USD',
                        'badge' => 'Top Rated',
                    ],
                    [
                        'id' => 2,
                        'name' => 'Diani Reef Beach Resort',
                        'city' => 'Mombasa',
                        'country' => 'Kenya',
                        'image' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=400&q=80',
                        'rating' => 4.8,
                        'review_count' => 1834,
                        'price_from' => 220,
                        'currency' => 'USD',
                        'badge' => 'Beach Resort',
                    ],
                    [
                        'id' => 3,
                        'name' => 'Kigali Marriott Hotel',
                        'city' => 'Kigali',
                        'country' => 'Rwanda',
                        'image' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=400&q=80',
                        'rating' => 4.6,
                        'review_count' => 1290,
                        'price_from' => 165,
                        'currency' => 'USD',
                        'badge' => 'Business',
                    ],
                    [
                        'id' => 4,
                        'name' => 'Burj Al Arab Jumeirah',
                        'city' => 'Dubai',
                        'country' => 'UAE',
                        'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=400&q=80',
                        'rating' => 4.9,
                        'review_count' => 8721,
                        'price_from' => 1200,
                        'currency' => 'USD',
                        'badge' => 'Luxury',
                    ],
                    [
                        'id' => 5,
                        'name' => 'The Ritz London',
                        'city' => 'London',
                        'country' => 'UK',
                        'image' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=400&q=80',
                        'rating' => 4.8,
                        'review_count' => 5432,
                        'price_from' => 650,
                        'currency' => 'USD',
                        'badge' => 'Historic',
                    ],
                    [
                        'id' => 6,
                        'name' => 'Park Hyatt Tokyo',
                        'city' => 'Tokyo',
                        'country' => 'Japan',
                        'image' => 'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=400&q=80',
                        'rating' => 4.7,
                        'review_count' => 3891,
                        'price_from' => 450,
                        'currency' => 'USD',
                        'badge' => 'City View',
                    ],
                    [
                        'id' => 7,
                        'name' => 'One&Only Cape Town',
                        'city' => 'Cape Town',
                        'country' => 'South Africa',
                        'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=400&q=80',
                        'rating' => 4.8,
                        'review_count' => 2156,
                        'price_from' => 380,
                        'currency' => 'USD',
                        'badge' => 'Waterfront',
                    ],
                    [
                        'id' => 8,
                        'name' => 'Zanzibar Serena Hotel',
                        'city' => 'Zanzibar',
                        'country' => 'Tanzania',
                        'image' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=400&q=80',
                        'rating' => 4.6,
                        'review_count' => 1678,
                        'price_from' => 195,
                        'currency' => 'USD',
                        'badge' => 'Island Resort',
                    ],
                ];
        });
    }

    /**
     * Get hotel promotions for the landing page
     * Now loads from database with user-specific status
     */
    private function getHotelPromotions()
    {
        $user = Auth::user();
        
        // Load active promotions from database
        $promotions = Promotion::active()
            ->valid()
            ->forService('hotels')
            ->ordered()
            ->get();
        
        // If no promotions in DB, return empty array (fallback data removed)
        if ($promotions->isEmpty()) {
            return [];
        }
        
        return $promotions->map(function ($promo) use ($user) {
            $status = $promo->getStatusForUser($user);
            
            return [
                'id' => $promo->id,
                'code' => $promo->code,
                'title' => $promo->title,
                'description' => $promo->description,
                'long_description' => $promo->long_description,
                'button_text' => $status['is_claimed'] ? 'Claimed' : $promo->button_text,
                'icon' => $promo->icon,
                'color' => $promo->color,
                'discount_type' => $promo->discount_type,
                'discount_value' => $promo->discount_value,
                'formatted_discount' => $promo->formatted_discount,
                'min_booking_amount' => $promo->min_booking_amount,
                'max_discount_amount' => $promo->max_discount_amount,
                'new_users_only' => $promo->new_users_only,
                'requires_login' => $promo->requires_login,
                'valid_until' => $promo->valid_until?->format('M d, Y'),
                // User-specific status
                'is_claimed' => $status['is_claimed'],
                'can_claim' => $status['can_claim'],
                'can_use' => $status['can_use'],
                'is_eligible' => $status['is_eligible'],
                'status_message' => $status['message'],
            ];
        })->toArray();
    }
    
    /**
     * API: Claim a promotion for the current user
     */
    public function claimPromotion(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Please sign in to claim this offer.',
                'require_login' => true,
            ], 401);
        }
        
        $promotionId = $request->input('promotion_id');
        $promotion = Promotion::find($promotionId);
        
        if (!$promotion) {
            return response()->json([
                'success' => false,
                'message' => 'Promotion not found.',
            ], 404);
        }
        
        // Check eligibility
        if (!$promotion->isEligibleFor($user)) {
            $status = $promotion->getStatusForUser($user);
            return response()->json([
                'success' => false,
                'message' => $status['message'],
            ], 400);
        }
        
        // Check if already claimed
        if ($promotion->isClaimedBy($user)) {
            return response()->json([
                'success' => false,
                'message' => 'You have already claimed this offer.',
                'already_claimed' => true,
                'code' => $promotion->code,
            ], 400);
        }
        
        // Claim the promotion
        UserPromotion::create([
            'user_id' => $user->id,
            'promotion_id' => $promotion->id,
            'claimed_at' => now(),
            'times_used' => 0,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Offer claimed successfully! Use code: ' . $promotion->code,
            'code' => $promotion->code,
            'formatted_discount' => $promotion->formatted_discount,
        ]);
    }
    
    /**
     * API: Get user's claimed promotions
     */
    public function getUserPromotions(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Please sign in to view your promotions.',
                'promotions' => [],
            ], 401);
        }
        
        $userPromos = UserPromotion::with('promotion')
            ->where('user_id', $user->id)
            ->get()
            ->filter(function ($userPromo) {
                return $userPromo->canBeUsed();
            })
            ->map(function ($userPromo) {
                return [
                    'code' => $userPromo->promotion->code,
                    'title' => $userPromo->promotion->title,
                    'description' => $userPromo->promotion->description,
                    'formatted_discount' => $userPromo->promotion->formatted_discount,
                    'times_used' => $userPromo->times_used,
                    'usage_limit' => $userPromo->promotion->usage_limit_per_user,
                    'remaining_uses' => $userPromo->promotion->usage_limit_per_user - $userPromo->times_used,
                    'valid_until' => $userPromo->promotion->valid_until?->format('M d, Y'),
                    'claimed_at' => $userPromo->claimed_at->format('M d, Y'),
                ];
            });
        
        return response()->json([
            'success' => true,
            'promotions' => $userPromos->values(),
        ]);
    }
    
    /**
     * API: Validate and apply a promo code
     */
    public function validatePromoCode(Request $request)
    {
        $code = strtoupper($request->input('code'));
        $bookingAmount = $request->input('booking_amount', 0);
        $user = Auth::user();
        
        $promotion = Promotion::where('code', $code)->first();
        
        if (!$promotion) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid promo code.',
            ], 400);
        }
        
        if (!$promotion->isValid()) {
            return response()->json([
                'success' => false,
                'message' => 'This promo code has expired or is no longer valid.',
            ], 400);
        }
        
        if (!$promotion->isEligibleFor($user)) {
            $status = $promotion->getStatusForUser($user);
            return response()->json([
                'success' => false,
                'message' => $status['message'],
            ], 400);
        }
        
        // For logged in users, check if claimed
        if ($user && !$promotion->isClaimedBy($user)) {
            // Auto-claim if not claimed
            UserPromotion::create([
                'user_id' => $user->id,
                'promotion_id' => $promotion->id,
                'claimed_at' => now(),
                'times_used' => 0,
            ]);
        }
        
        $discount = $promotion->calculateDiscount($bookingAmount);
        
        if ($discount <= 0 && $promotion->min_booking_amount) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum booking amount of $' . number_format($promotion->min_booking_amount, 2) . ' required for this code.',
            ], 400);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Promo code applied successfully!',
            'code' => $promotion->code,
            'discount_type' => $promotion->discount_type,
            'discount_value' => $promotion->discount_value,
            'discount_amount' => $discount,
            'formatted_discount' => $promotion->formatted_discount,
            'new_total' => max(0, $bookingAmount - $discount),
        ]);
    }

    /**
     * Get inspiration destinations (places you may like) - DYNAMIC
     * Loads from hotel_city_codes table with Google Places API images
     */
    private function getInspirationDestinations()
    {
        return Cache::remember('inspiration_destinations_v2', 3600, function () {
            // Define haul types based on country
            $haulTypes = [
                'Kenya' => 'Short haul', 'Tanzania' => 'Short haul', 'Uganda' => 'Short haul', 'Rwanda' => 'Short haul',
                'United Arab Emirates' => 'Medium haul', 'UAE' => 'Medium haul', 'South Africa' => 'Medium haul', 'Egypt' => 'Medium haul',
                'United Kingdom' => 'Long haul', 'UK' => 'Long haul', 'France' => 'Long haul', 'Japan' => 'Long haul', 
                'South Korea' => 'Long haul', 'United States' => 'Long haul', 'USA' => 'Long haul',
            ];
            
            // Start with "Anywhere" option
            $inspirations = [[
                'name' => 'Anywhere',
                'type' => 'flexible',
                'image' => 'https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?w=200&q=80',
                'selected' => true,
            ]];
            
            // Get diverse destinations from hotel_city_codes (prioritize different countries)
            $destinations = HotelCityCode::where('is_active', true)
                ->inRandomOrder()
                ->limit(6)
                ->get();
            
            foreach ($destinations as $dest) {
                // Try Google Places API for city image
                $image = $this->getGooglePlacesCityImage($dest->city_name, $dest->country, 'inspiration_' . $dest->city_code);
                
                // Fallback to curated images
                if (!$image) {
                    $image = $this->getCuratedCityImage($dest->city_name);
                }
                
                $inspirations[] = [
                    'name' => $dest->city_name,
                    'type' => $haulTypes[$dest->country] ?? 'Medium haul',
                    'image' => $image,
                    'city_code' => $dest->city_code,
                ];
            }
            
            return $inspirations;
        });
    }
    
    /**
     * Get city image from Google Places API (for destinations, not specific hotels)
     */
    private function getGooglePlacesCityImage($cityName, $country, $cacheKey = null)
    {
        $apiKey = config('services.google.places.api_key');
        
        if (!$apiKey) {
            return null;
        }

        $cacheKey = $cacheKey ?? 'google_places_city_' . md5($cityName . '_' . $country);
        
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $searchQuery = "$cityName $country landmarks";
            $searchUrl = 'https://maps.googleapis.com/maps/api/place/textsearch/json';
            
            $searchResponse = Http::withOptions([
                'verify' => HttpClientOptions::verify(),
                'timeout' => 10,
            ])->get($searchUrl, [
                'query' => $searchQuery,
                'key' => $apiKey,
            ]);

            if (!$searchResponse->successful()) {
                return null;
            }

            $searchData = $searchResponse->json();
            
            if (empty($searchData['results'])) {
                return null;
            }

            // Find a result with photos
            $place = null;
            foreach ($searchData['results'] as $result) {
                if (!empty($result['photos'])) {
                    $place = $result;
                    break;
                }
            }
            
            if (!$place || empty($place['photos'])) {
                return null;
            }

            $photoReference = $place['photos'][0]['photo_reference'] ?? null;
            if (!$photoReference) {
                return null;
            }

            $photoUrl = 'https://maps.googleapis.com/maps/api/place/photo?' . http_build_query([
                'maxwidth' => 400,
                'photo_reference' => $photoReference,
                'key' => $apiKey,
            ]);

            // Cache for 7 days
            Cache::put($cacheKey, $photoUrl, 3600 * 24 * 7);
            
            return $photoUrl;

        } catch (\Exception $e) {
            Log::error('Google Places API error for city image: ' . $e->getMessage());
        }

        return null;
    }
    
    /**
     * Get curated fallback image for a city
     */
    private function getCuratedCityImage($cityName)
    {
        $curatedImages = [
            'Nairobi' => 'https://images.unsplash.com/photo-1611348524140-53c9a25263d6?w=200&q=80',
            'Mombasa' => 'https://images.unsplash.com/photo-1596005554384-d293674c91d7?w=200&q=80',
            'Dubai' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=200&q=80',
            'London' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=200&q=80',
            'Paris' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=200&q=80',
            'Kigali' => 'https://images.unsplash.com/photo-1614531341773-3bff8b7cb3fc?w=200&q=80',
            'Entebbe' => 'https://images.unsplash.com/photo-1619451334792-150fd785ee74?w=200&q=80',
            'Seoul' => 'https://images.unsplash.com/photo-1538485399081-7191377e8241?w=200&q=80',
            'Tokyo' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=200&q=80',
            'Cape Town' => 'https://images.unsplash.com/photo-1580060839134-75a5edca2e99?w=200&q=80',
            'New York' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=200&q=80',
            'Miami' => 'https://images.unsplash.com/photo-1506966953602-c20cc11f75e3?w=200&q=80',
            'Los Angeles' => 'https://images.unsplash.com/photo-1515896769750-31548aa180ed?w=200&q=80',
            'default' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=200&q=80',
        ];
        
        return $curatedImages[$cityName] ?? $curatedImages['default'];
    }

    /**
     * Get hotel image from Google Places API
     * Similar to HomeController implementation for consistency
     */
    private function getGooglePlacesHotelImage($hotelName, $cityName, $country, $cacheKey = null)
    {
        $apiKey = config('services.google.places.api_key');
        
        if (!$apiKey) {
            Log::debug('Google Places API key not configured for featured hotels');
            return null;
        }

        // Create a unique cache key
        $cacheKey = $cacheKey ?? 'google_places_featured_' . md5($hotelName . '_' . $cityName);
        
        // Check cache first (cache for 7 days since hotel photos don't change often)
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            // Search for the specific hotel first
            $searchQuery = "$hotelName $cityName $country";
            $searchUrl = 'https://maps.googleapis.com/maps/api/place/textsearch/json';
            
            $searchResponse = Http::withOptions([
                'verify' => HttpClientOptions::verify(),
                'timeout' => 10,
            ])->get($searchUrl, [
                'query' => $searchQuery,
                'type' => 'lodging',
                'key' => $apiKey,
            ]);

            if (!$searchResponse->successful()) {
                Log::warning('Google Places Text Search failed for featured hotels', [
                    'status' => $searchResponse->status(),
                    'query' => $searchQuery
                ]);
                return null;
            }

            $searchData = $searchResponse->json();
            
            if (empty($searchData['results'])) {
                // Fallback: search for any luxury hotel in the city
                $fallbackQuery = "luxury hotel $cityName $country";
                $searchResponse = Http::withOptions([
                    'verify' => HttpClientOptions::verify(),
                    'timeout' => 10,
                ])->get($searchUrl, [
                    'query' => $fallbackQuery,
                    'type' => 'lodging',
                    'key' => $apiKey,
                ]);
                
                if ($searchResponse->successful()) {
                    $searchData = $searchResponse->json();
                }
            }
            
            if (empty($searchData['results'])) {
                Log::debug('No Google Places results found for featured hotels', ['query' => $searchQuery]);
                return null;
            }

            // Get the first result with photos
            $place = null;
            foreach ($searchData['results'] as $result) {
                if (!empty($result['photos'])) {
                    $place = $result;
                    break;
                }
            }
            
            if (!$place || empty($place['photos'])) {
                return null;
            }

            // Get photo reference
            $photoReference = $place['photos'][0]['photo_reference'] ?? null;
            if (!$photoReference) {
                return null;
            }

            // Build photo URL
            $photoUrl = 'https://maps.googleapis.com/maps/api/place/photo?' . http_build_query([
                'maxwidth' => 800,
                'photo_reference' => $photoReference,
                'key' => $apiKey,
            ]);

            // Cache for 7 days
            Cache::put($cacheKey, $photoUrl, 3600 * 24 * 7);
            
            Log::info('Google Places image fetched for featured hotel', [
                'hotel' => $hotelName,
                'city' => $cityName,
                'place_name' => $place['name'] ?? 'Unknown'
            ]);

            return $photoUrl;

        } catch (\Exception $e) {
            Log::error('Google Places API error for featured hotels: ' . $e->getMessage(), [
                'hotel' => $hotelName,
                'city' => $cityName
            ]);
        }

        return null;
    }

    /**
     * Get curated fallback image for a city
     */
    private function getCuratedHotelImage($cityName)
    {
        $curatedImages = [
            'Nairobi' => 'https://images.unsplash.com/photo-1611348524140-53c9a25263d6?w=400&q=80',
            'New York' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&q=80',
            'London' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=400&q=80',
            'Miami' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=400&q=80',
            'Dubai' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=400&q=80',
            'Paris' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=400&q=80',
            'Tokyo' => 'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=400&q=80',
            'Cape Town' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=400&q=80',
            'Mombasa' => 'https://images.unsplash.com/photo-1596005554384-d293674c91d7?w=400&q=80',
            'Kigali' => 'https://images.unsplash.com/photo-1614531341773-3bff8b7cb3fc?w=400&q=80',
            'default' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&q=80',
        ];
        
        return $curatedImages[$cityName] ?? $curatedImages['default'];
    }

    public function grid(Request $request)
    {
        $data = $this->syncSearchParameters($request);

        // Additional sanitization: Convert "undefined" string to null
        if ($data['city_code'] === 'undefined') {
            $data['city_code'] = null;
        }

        // Validation: Require either a valid destination or valid city code
        if (empty($data['destination']) && (!$data['city_code'] || strlen($data['city_code']) !== 3)) {
            Log::warning('Invalid hotel search parameters', [
                'received_code' => $data['city_code'],
                'destination'   => $data['destination']
            ]);

            $emptyState = $this->emptyResultState($data);
            return view('hotel-grid', array_merge($emptyState, [
                'destination' => (string)($data['destination'] ?? ''),
                'checkin' => (string)($data['checkin'] ?? ''),
                'checkout' => (string)($data['checkout'] ?? ''),
                'adults' => (int)($data['adults'] ?? 1),
                'rooms' => (int)($data['rooms'] ?? 1),
                'children' => (int)($data['children'] ?? 0),
                'infants' => (int)($data['infants'] ?? 0),
                'min_price' => $data['min_price'],
                'max_price' => $data['max_price'],
            ]))->with('error', 'Please select a valid destination from the dropdown list.');
        }

        try {
            $apiResponse = $this->hotelService->searchHotels($data);
            $hotels = $this->hotelService->parseSearchResults($apiResponse);

            // Enrich each hotel with all required modal fields
            $enrichedHotels = array_map(function($hotel) {
                // Room types: ensure at least one room type with all fields
                if (!isset($hotel['room_types']) || !is_array($hotel['room_types']) || count($hotel['room_types']) === 0) {
                    $hotel['room_types'] = [[
                        'type' => $hotel['type'] ?? 'Standard Room',
                        'description' => $hotel['description'] ?? 'Comfortable room with modern amenities.',
                        'beds' => 1,
                        'bedType' => 'Standard',
                        'boardType' => '',
                        'guarantee' => 'Not Required',
                        'amenities' => isset($hotel['amenities']) && is_array($hotel['amenities']) ? $hotel['amenities'] : ['City View', 'Free WiFi', 'Air Conditioning', 'Room Service'],
                    ]];
                } else {
                    // Ensure all fields in first room type
                    $hotel['room_types'][0]['type'] = $hotel['room_types'][0]['type'] ?? ($hotel['type'] ?? 'Standard Room');
                    $hotel['room_types'][0]['description'] = $hotel['room_types'][0]['description'] ?? ($hotel['description'] ?? 'Comfortable room with modern amenities.');
                    $hotel['room_types'][0]['beds'] = $hotel['room_types'][0]['beds'] ?? 1;
                    $hotel['room_types'][0]['bedType'] = $hotel['room_types'][0]['bedType'] ?? 'Standard';
                    $hotel['room_types'][0]['boardType'] = $hotel['room_types'][0]['boardType'] ?? '';
                    $hotel['room_types'][0]['guarantee'] = $hotel['room_types'][0]['guarantee'] ?? 'Not Required';
                    $hotel['room_types'][0]['amenities'] = isset($hotel['room_types'][0]['amenities']) && is_array($hotel['room_types'][0]['amenities']) ? $hotel['room_types'][0]['amenities'] : (isset($hotel['amenities']) && is_array($hotel['amenities']) ? $hotel['amenities'] : ['City View', 'Free WiFi', 'Air Conditioning', 'Room Service']);
                }

                // Price and currency: always set a valid price if available
                $price = 0;
                if (isset($hotel['offers'][0]['price']['total']) && $hotel['offers'][0]['price']['total'] > 0) {
                    $price = $hotel['offers'][0]['price']['total'];
                } elseif (isset($hotel['price_per_night']) && $hotel['price_per_night'] > 0) {
                    $price = $hotel['price_per_night'];
                }
                $hotel['price_per_night'] = $price;
                $hotel['currency'] = $hotel['currency'] ?? (isset($hotel['offers'][0]['price']['currency']) ? $hotel['offers'][0]['price']['currency'] : 'USD');

                // Amenities
                $hotel['amenities'] = isset($hotel['amenities']) && is_array($hotel['amenities']) && count($hotel['amenities']) > 0 ? $hotel['amenities'] : ['City View', 'Free WiFi', 'Air Conditioning', 'Room Service'];

                // Images: always set at least one valid image
                if (!isset($hotel['images']) || !is_array($hotel['images']) || count($hotel['images']) === 0) {
                    $hotel['images'] = [
                        ['url' => url('build/img/hotels/hotel-large-01.jpg'), 'caption' => 'Hotel Image'],
                    ];
                } else {
                    // Remove any empty or invalid images
                    $hotel['images'] = array_filter($hotel['images'], function($img) {
                        return isset($img['url']) && !empty($img['url']);
                    });
                    if (count($hotel['images']) === 0) {
                        $hotel['images'] = [
                            ['url' => url('build/img/hotels/hotel-large-01.jpg'), 'caption' => 'Hotel Image'],
                        ];
                    }
                }

                // Rating and reviews
                $hotel['rating'] = $hotel['rating'] ?? 'N/A';
                $hotel['review_count'] = $hotel['review_count'] ?? 0;

                return $hotel;
            }, $hotels);

            $amadeusCount = $apiResponse['amadeus_count'] ?? 0;
            $duffelCount  = $apiResponse['duffel_count'] ?? 0;
            $dbCount      = $apiResponse['database_count'] ?? 0;
            $apiCount     = $amadeusCount + $duffelCount;

            $request->session()->put('hotel_search_results', $enrichedHotels);
            $filterData = $this->generateHotelFilters($enrichedHotels);

            return view('hotel-grid', array_merge($data, [
                'hotels' => $enrichedHotels,
                'amadeusCount' => $amadeusCount,
                'duffelCount' => $duffelCount,
                'apiCount' => $apiCount,
                'dbCount' => $dbCount,
                'filterData' => $filterData,
                'destination' => (string)($data['destination'] ?? ''),
                'checkin' => (string)($data['checkin'] ?? ''),
                'checkout' => (string)($data['checkout'] ?? ''),
                'adults' => (int)($data['adults'] ?? 1),
                'rooms' => (int)($data['rooms'] ?? 1),
                'children' => (int)($data['children'] ?? 0),
                'infants' => (int)($data['infants'] ?? 0),
                'min_price' => $data['min_price'],
                'max_price' => $data['max_price'],
            ]));

        } catch (\Exception $e) {
            Log::error('Hotel grid search error: ' . $e->getMessage());
            $emptyState = $this->emptyResultState($data);
            return view('hotel-grid', array_merge($emptyState, [
                'destination' => (string)($data['destination'] ?? ''),
                'checkin' => (string)($data['checkin'] ?? ''),
                'checkout' => (string)($data['checkout'] ?? ''),
                'adults' => (int)($data['adults'] ?? 1),
                'rooms' => (int)($data['rooms'] ?? 1),
                'children' => (int)($data['children'] ?? 0),
                'infants' => (int)($data['infants'] ?? 0),
                'min_price' => $data['min_price'],
                'max_price' => $data['max_price'],
            ]))->with('error', 'Search failed. Please try again.');
        }
    }

    /**
     * Display hotel list view
     */
    public function list(Request $request)
    {
        $data = $this->syncSearchParameters($request);

        // If no search parameters, just show empty results
        if (empty($data['destination']) && empty($data['checkin']) && empty($data['checkout'])) {
            $emptyState = $this->emptyResultState($data);
            return view('hotel-list', array_merge($emptyState, [
                'destination' => (string)($data['destination'] ?? ''),
                'checkin' => (string)($data['checkin'] ?? ''),
                'checkout' => (string)($data['checkout'] ?? ''),
                'adults' => (int)($data['adults'] ?? 1),
                'rooms' => (int)($data['rooms'] ?? 1),
                'children' => (int)($data['children'] ?? 0),
                'infants' => (int)($data['infants'] ?? 0),
            ]));
        }

        // Additional sanitization: Convert "undefined" string to null
        if ($data['city_code'] === 'undefined') {
            $data['city_code'] = null;
        }

        // Validation: Require either a valid destination or valid city code
        if (empty($data['destination']) && (!$data['city_code'] || strlen($data['city_code']) !== 3)) {
            Log::warning('Invalid hotel search parameters', [
                'received_code' => $data['city_code'],
                'destination'   => $data['destination']
            ]);

            $emptyState = $this->emptyResultState($data);
            return view('hotel-list', array_merge($emptyState, [
                'destination' => (string)($data['destination'] ?? ''),
                'checkin' => (string)($data['checkin'] ?? ''),
                'checkout' => (string)($data['checkout'] ?? ''),
                'adults' => (int)($data['adults'] ?? 1),
                'rooms' => (int)($data['rooms'] ?? 1),
                'children' => (int)($data['children'] ?? 0),
                'infants' => (int)($data['infants'] ?? 0),
            ]))->with('error', 'Please select a valid destination from the dropdown list.');
        }

        try {
            $apiResponse = $this->hotelService->searchHotels($data);
            $hotels = $this->hotelService->parseSearchResults($apiResponse);

            $amadeusCount = $apiResponse['amadeus_count'] ?? 0;
            $duffelCount  = $apiResponse['duffel_count'] ?? 0;
            $dbCount      = $apiResponse['database_count'] ?? 0;
            $apiCount     = $amadeusCount + $duffelCount;

            $request->session()->put('hotel_search_results', $hotels);
            $filterData = $this->generateHotelFilters($hotels);

            return view('hotel-list', array_merge($data, [
                'hotels' => $hotels,
                'amadeusCount' => $amadeusCount,
                'duffelCount' => $duffelCount,
                'apiCount' => $apiCount,
                'dbCount' => $dbCount,
                'filterData' => $filterData,
                'destination' => (string)($data['destination'] ?? ''),
                'checkin' => (string)($data['checkin'] ?? ''),
                'checkout' => (string)($data['checkout'] ?? ''),
                'adults' => (int)($data['adults'] ?? 1),
                'rooms' => (int)($data['rooms'] ?? 1),
                'children' => (int)($data['children'] ?? 0),
                'infants' => (int)($data['infants'] ?? 0),
            ]));

        } catch (\Exception $e) {
            Log::error('Hotel list search error: ' . $e->getMessage());
            $emptyState = $this->emptyResultState($data);
            return view('hotel-list', array_merge($emptyState, [
                'destination' => (string)($data['destination'] ?? ''),
                'checkin' => (string)($data['checkin'] ?? ''),
                'checkout' => (string)($data['checkout'] ?? ''),
                'adults' => (int)($data['adults'] ?? 1),
                'rooms' => (int)($data['rooms'] ?? 1),
                'children' => (int)($data['children'] ?? 0),
                'infants' => (int)($data['infants'] ?? 0),
            ]))->with('error', 'Search failed. Please try again.');
        }
    }

    /**
     * Display hotel map view
     */
    public function map(Request $request)
    {
        // Get search parameters from session
        $destination = $request->session()->get('hotel_destination');
        $checkin = $request->session()->get('hotel_checkin');
        $checkout = $request->session()->get('hotel_checkout');
        $adults = $request->session()->get('hotel_adults', 1);
        $rooms = $request->session()->get('hotel_rooms', 1);
        $children = $request->session()->get('hotel_children', 0);

        // Search using Amadeus API + Database (hybrid)
        if ($destination && $checkin && $checkout) {
            try {
                $searchParams = [
                    'destination' => $destination,
                    'city_code' => $destination,
                    'checkin' => $checkin,
                    'checkout' => $checkout,
                    'adults' => $adults,
                    'rooms' => $rooms,
                    'children' => $children,
                ];

                // Validate we have either a valid city_code or destination
                if (empty($searchParams['city_code']) || strlen($searchParams['city_code']) !== 3 || $searchParams['city_code'] === 'undefined') {
                    if (empty($destination)) {
                        Log::warning('Invalid hotel search parameters', [
                            'city_code' => $searchParams['city_code'] ?? 'empty',
                            'destination' => $destination
                        ]);
                        $hotels = [];
                        $apiCount = 0;
                        $dbCount = 0;
                        return view('hotel-map', compact('hotels', 'destination', 'checkin', 'checkout', 'apiCount', 'dbCount'))
                            ->with('error', 'Please select a city from the suggested list.');
                    }
                }

                $apiResponse = $this->hotelService->searchHotels($searchParams);
                $hotels = $this->hotelService->parseSearchResults($apiResponse);
                $apiCount = $apiResponse['api_count'] ?? 0;
                $dbCount = $apiResponse['database_count'] ?? 0;
            } catch (\Exception $e) {
                Log::error('Hotel map search error: ' . $e->getMessage());
                $hotels = [];
                $apiCount = 0;
                $dbCount = 0;
            }
        } else {
            $hotels = [];
            $apiCount = 0;
            $dbCount = 0;
        }

        return view('hotel-map', compact('hotels', 'destination', 'checkin', 'checkout', 'apiCount', 'dbCount'));
    }

    /**
     * Display hotel details
     */
    public function details(Request $request, $id)
    {
        // Sync search parameters from query string to session
        $searchParams = $this->syncSearchParameters($request);

        try {
            // Special handling for trending hotels (generated IDs)
            if (is_numeric($id) && $id <= 10) { // Trending hotels have IDs 1-6
                return $this->showTrendingHotel($id);
            }

            // First try to get hotel details from API with search parameters
            $hotelData = $this->hotelService->getHotelDetails($id, $searchParams);

            if ($hotelData) {
                // API returned data successfully
                $hotel = $hotelData['data'] ?? $hotelData;
                // Enrich with additional data
                $hotel = $this->enrichHotelData($hotel);

                // Fetch reviews for this hotel
                $reviews = $this->getHotelReviews($hotel['id']);
                $reviewStats = $this->getReviewStats(\App\Models\Hotel::class, $hotel['id']);

                // Fetch FAQs for hotels (general FAQs, not hotel-specific)
                $faqs = Faq::active()->ordered()->get();

                return view('hotel-details', compact('hotel', 'reviews', 'reviewStats', 'faqs'));
            }

            // If API fails, try to find from search results or database
            // Check if we have this hotel in the current search results
            $hotels = session('hotel_search_results', []);
            $hotel = null;

            foreach ($hotels as $h) {
                if (($h['id'] ?? null) === $id) {
                    $hotel = $h;
                    break;
                }
            }

            // If not in search results, try database
            if (!$hotel) {
                $dbHotel = Hotel::find($id);
                if (!$dbHotel) {
                    // Try finding by any ID format
                    $dbHotel = Hotel::where('api_id', $id)
                        ->orWhere('name', 'LIKE', '%' . $id . '%')
                        ->first();
                }

                if ($dbHotel) {
                    $hotel = [
                        'id' => $dbHotel->id,
                        'name' => $dbHotel->name,
                        'address' => $dbHotel->location,
                        'rating' => $dbHotel->stars,
                        'review_count' => $dbHotel->reviews_count ?? 0,
                        'price_per_night' => $dbHotel->price_per_night,
                        'currency' => 'USD',
                        'images' => [
                            ['url' => URL::asset('build/img/hotels/hotel-default.jpg'), 'caption' => 'Hotel Image'],
                        ],
                        'description' => $dbHotel->description ?? 'Hotel Details',
                        'amenities' => [],
                        'location_details' => [
                            'address' => $dbHotel->location,
                            'latitude' => $dbHotel->latitude ?? null,
                            'longitude' => $dbHotel->longitude ?? null,
                        ],
                    ];
                }
            }

            if (!$hotel) {
                abort(404, 'Hotel not found');
            }

            // Enrich hotel data with search context
            $hotel = $this->enrichHotelData($hotel);

            // Fetch reviews for this hotel
            $reviews = $this->getHotelReviews($hotel['id']);
            $reviewStats = $this->getReviewStats(\App\Models\Hotel::class, $hotel['id']);

            // Fetch FAQs for hotels (general FAQs, not hotel-specific)
            $faqs = Faq::active()->ordered()->get();

            return view('hotel-details', compact('hotel', 'reviews', 'reviewStats', 'faqs'));
        } catch (\Exception $e) {
            Log::error('Error fetching hotel details: ' . $e->getMessage());
            abort(500, 'Error loading hotel details');
        }
    }

    /**
     * Show trending hotel details (for hotels clicked from homepage)
     */
    private function showTrendingHotel($id)
    {
        try {
            // Get trending hotels from cache
            $trendingHotels = Cache::remember('trending_hotels', 1800, function () {
                $homeController = new \App\Http\Controllers\HomeController(
                    new \App\Services\ViatorService(),
                    new \App\Services\ImageService(),
                    new \App\Services\FlightApiService()
                );
                return $homeController->getTrendingHotels();
            });

            // Find the specific hotel by ID
            $selectedHotel = null;
            foreach ($trendingHotels as $hotel) {
                if ($hotel['id'] == $id) {
                    $selectedHotel = $hotel;
                    break;
                }
            }

            if (!$selectedHotel) {
                abort(404, 'Hotel not found');
            }

            // Create a mock hotel structure for the template
            $hotel = [
                'id' => $selectedHotel['id'],
                'name' => $selectedHotel['name'],
                'description' => 'A luxurious hotel offering exceptional comfort and service. Perfect for your stay with modern amenities and excellent location.',
                'location' => $selectedHotel['location'],
                'address' => $selectedHotel['location'],
                'rating' => $selectedHotel['rating'],
                'reviews_count' => $selectedHotel['reviews'],
                'price_per_night' => $selectedHotel['price'],
                'currency' => 'USD',
                'images' => $this->formatHotelImages($selectedHotel['images'] ?? []),
                'amenities' => [
                    'Free WiFi', 'Swimming Pool', 'Fitness Center', 'Restaurant', 'Room Service',
                    'Air Conditioning', 'Television', 'Mini Bar', 'Safe', 'Laundry Service'
                ],
                'rooms' => [
                    [
                        'id' => 1,
                        'name' => 'Standard Room',
                        'description' => 'Comfortable room with all essential amenities',
                        'price' => $selectedHotel['price'],
                        'max_occupancy' => 2,
                        'bed_type' => 'Queen Bed',
                        'size' => '25 m²',
                        'images' => [['url' => asset('build/img/hotels/hotel-01.jpg')]]
                    ],
                    [
                        'id' => 2,
                        'name' => 'Deluxe Room',
                        'description' => 'Spacious room with premium amenities',
                        'price' => $selectedHotel['price'] * 1.5,
                        'max_occupancy' => 2,
                        'bed_type' => 'King Bed',
                        'size' => '35 m²',
                        'images' => [['url' => asset('build/img/hotels/hotel-02.jpg')]]
                    ]
                ],
                'policies' => [
                    'Check-in: 2:00 PM',
                    'Check-out: 11:00 AM',
                    'No smoking',
                    'Pets not allowed'
                ],
                'coordinates' => [
                    'latitude' => 40.7128, // Default NYC coordinates
                    'longitude' => -74.0060,
                ],
            ];

            // Mock reviews and stats
            $reviews = collect([]);
            $reviewStats = [
                'average_rating' => $selectedHotel['rating'],
                'total_reviews' => $selectedHotel['reviews'],
                'rating_distribution' => [
                    5 => rand(10, 50),
                    4 => rand(5, 30),
                    3 => rand(2, 15),
                    2 => rand(0, 5),
                    1 => rand(0, 3),
                ]
            ];

            // Fetch FAQs for hotels (general FAQs, not hotel-specific)
            $faqs = \App\Models\Faq::active()->ordered()->get();

            return view('hotel-details', compact('hotel', 'reviews', 'reviewStats', 'faqs'));

        } catch (\Exception $e) {
            Log::error('Error loading trending hotel details: ' . $e->getMessage());
            abort(500, 'Error loading hotel details');
        }
    }

    /**
     * Enrich hotel data with search context and additional details
     */
    private function enrichHotelData($hotel)
    {
        // Get search parameters from session
        $checkin = session('hotel_checkin');
        $checkout = session('hotel_checkout');
        $adults = session('hotel_adults', 1);
        $children = session('hotel_children', 0);
        $rooms = session('hotel_rooms', 1);
        
        // Ensure all required fields exist and are properly typed
        $hotel = array_merge([
            'id' => '',
            'name' => 'Hotel Name',
            'type' => 'Hotel',
            'address' => '',
            'rating' => 'N/A',
            'review_count' => 0,
            'price_per_night' => 0,
            'currency' => 'USD',
            'images' => [],
            'description' => '',
            'amenities' => [],
            'policies' => [],
            'room_types' => [],
            'location_details' => [
                'address' => '',
                'latitude' => null,
                'longitude' => null,
                'city' => '',
                'country' => '',
            ],
            'contact' => [
                'phone' => '',
                'email' => '',
                'website' => '',
            ],
        ], $hotel);

        // Ensure rating and review_count are properly set
        $hotel['rating'] = $hotel['rating'] ?? $hotel['stars'] ?? 'N/A';
        $hotel['review_count'] = $hotel['review_count'] ?? $hotel['reviews_count'] ?? $hotel['reviews'] ?? 0;

        // Ensure string fields are actually strings
        $hotel['name'] = is_string($hotel['name']) ? $hotel['name'] : 'Hotel Name';
        $hotel['description'] = is_string($hotel['description']) ? $hotel['description'] : '';
        $hotel['type'] = is_string($hotel['type']) ? $hotel['type'] : 'Hotel';
        $hotel['location_details']['address'] = is_string($hotel['location_details']['address']) ? $hotel['location_details']['address'] : '';
        $hotel['location_details']['city'] = is_string($hotel['location_details']['city']) ? $hotel['location_details']['city'] : '';
        $hotel['location_details']['country'] = is_string($hotel['location_details']['country']) ? $hotel['location_details']['country'] : '';
        $hotel['contact']['phone'] = is_string($hotel['contact']['phone']) ? $hotel['contact']['phone'] : '';
        $hotel['contact']['email'] = is_string($hotel['contact']['email']) ? $hotel['contact']['email'] : '';
        $hotel['contact']['website'] = is_string($hotel['contact']['website']) ? $hotel['contact']['website'] : '';
        
        // Add search context - CRITICAL FIX: Ensure this is properly structured
        $hotel['search_context'] = [
            'checkin' => $checkin ? \Carbon\Carbon::createFromFormat('Y-m-d', $checkin)->format('d-m-Y') : '',
            'checkout' => $checkout ? \Carbon\Carbon::createFromFormat('Y-m-d', $checkout)->format('d-m-Y') : '',
            'checkin_raw' => $checkin,
            'checkout_raw' => $checkout,
            'nights' => $checkin && $checkout ? \Carbon\Carbon::createFromFormat('Y-m-d', $checkout)->diffInDays(\Carbon\Carbon::createFromFormat('Y-m-d', $checkin)) : 0,
            'adults' => $adults,
            'children' => $children,
            'rooms' => $rooms,
            'total_guests' => $adults + $children,
        ];
        
        // Ensure images array is populated
        if (empty($hotel['images'])) {
            $hotel['images'] = [
                ['url' => URL::asset('build/img/hotels/hotel-large-01.jpg'), 'caption' => 'Hotel Image'],
                ['url' => URL::asset('build/img/hotels/hotel-large-02.jpg'), 'caption' => 'Hotel Image'],
                ['url' => URL::asset('build/img/hotels/hotel-large-03.jpg'), 'caption' => 'Hotel Image'],
            ];
        }
        
        // Calculate total price
        $hotel['total_price'] = ($hotel['price_per_night'] ?? 0) * ($hotel['search_context']['nights'] ?? 1) * ($rooms ?? 1);
        
        return $hotel;
    }

    /**
     * Display hotel booking form
     */
    public function booking(Request $request, $id)
    {
        // Sync search parameters from query string to session
        $searchParams = $this->syncSearchParameters($request);

        try {
            $hotelData = $this->hotelService->getHotelDetails($id, $searchParams);
            
            if (!$hotelData) {
                $hotel = Hotel::find($id);
                if (!$hotel) {
                    abort(404, 'Hotel not found');
                }
                // Convert to array if it's a model
                $hotel = $hotel->toArray();
            } else {
                $hotel = $hotelData['data'] ?? $hotelData;
            }

            // Enrich hotel data with search context
            $hotel = $this->enrichHotelData($hotel);

            // Get booking details from session
            $checkin = session('hotel_checkin');
            $checkout = session('hotel_checkout');
            $adults = session('hotel_adults', 1);
            $children = session('hotel_children', 0);
            $rooms = session('hotel_rooms', 1);

            return view('hotel-booking', compact('hotel', 'checkin', 'checkout', 'adults', 'children', 'rooms'));
        } catch (\Exception $e) {
            Log::error('Error loading booking form: ' . $e->getMessage());
            abort(500, 'Error loading booking form');
        }
    }

    /**
     * Store booking
     */
    public function store(Request $request)
    {
        $request->validate([
            'hotel_id' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'checkin' => 'required|date',
            'checkout' => 'required|date|after:checkin',
        ]);

        try {
            // Get search parameters from session
            $searchParams = [
                'checkin' => session('hotel_checkin'),
                'checkout' => session('hotel_checkout'),
                'adults' => session('hotel_adults', 1),
                'rooms' => session('hotel_rooms', 1),
                'children' => session('hotel_children', 0),
            ];

            // Get hotel details from service with search parameters
            $hotelDetails = $this->hotelService->getHotelDetails($request->hotel_id, $searchParams);
            
            $bookingData = [
                'offer_id' => $request->hotel_id,
                'email' => $request->email,
                'phone' => $request->phone,
                'guests' => [
                    [
                        'first_name' => $request->first_name,
                        'last_name' => $request->last_name,
                        'email' => $request->email,
                    ]
                ],
            ];

            // Create booking via API (Amadeus or Duffel)
            $response = $this->hotelService->createBooking($bookingData);

            // Prepare comprehensive booking data for session
            $checkInDate = \Carbon\Carbon::createFromFormat('Y-m-d', $request->checkin);
            $checkOutDate = \Carbon\Carbon::createFromFormat('Y-m-d', $request->checkout);
            $nights = $checkOutDate->diffInDays($checkInDate);

            // Handle provider-specific data
            $provider = $response['provider'] ?? 'amadeus';
            $accessDetails = $response['access_details'] ?? [];

            // Determine payment method and status
            $paymentMethod = $request->input('payment_method', 'card');
            $paymentStatus = 'Pending';
            $paymentProviderDetails = [];

            // Handle Stripe payment confirmation
            if (!empty($request->stripe_payment_intent)) {
                try {
                    $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
                    $pi = $stripe->paymentIntents->retrieve($request->stripe_payment_intent);
                    
                    if ($pi->status === 'succeeded') {
                        $paymentStatus = 'confirmed';
                        $paymentProviderDetails = [
                            'provider' => 'stripe',
                            'payment_intent_id' => $request->stripe_payment_intent,
                            'amount_received' => ($pi->amount_received ?? $pi->amount) / 100,
                            'currency' => $pi->currency ?? null,
                            'paid_at' => date('c'),
                        ];
                        \Log::info('Stripe payment confirmed for hotel booking', [
                            'payment_intent' => $request->stripe_payment_intent
                        ]);
                    }
                } catch (\Exception $e) {
                    \Log::error('Stripe payment verification failed for hotel: ' . $e->getMessage());
                }
            }

            // Handle Bank Transfer
            if ($paymentMethod === 'bank' || $request->input('payment_status') === 'pending_bank_transfer') {
                $paymentStatus = 'Pending Bank Transfer';
                $paymentProviderDetails = [
                    'provider' => 'bank_transfer',
                    'status' => 'pending',
                    'awaiting_confirmation' => true,
                    'created_at' => date('c'),
                ];
            }

            // Handle M-Pesa confirmed
            if ($paymentMethod === 'mpesa' && $request->input('mpesa_confirmed') === '1') {
                $paymentStatus = 'confirmed';
                $paymentProviderDetails = [
                    'provider' => 'mpesa',
                    'checkout_request_id' => $request->input('mpesa_checkout_id'),
                    'paid_at' => date('c'),
                ];
            }

            $bookingSessionData = [
                'reference_code' => $response['data']['id'] ?? $request->input('booking_reference'),
                'provider' => $provider,
                'hotel' => $hotelDetails['hotel'] ?? [
                    'id' => $request->hotel_id,
                    'name' => 'Hotel Name',
                    'type' => 'Hotel',
                    'address' => '',
                    'rating' => 'N/A',
                    'reviews' => 0,
                ],
                'room' => $hotelDetails['room'] ?? [
                    'type' => 'Standard Room',
                    'count' => 1,
                    'price' => 0,
                    'guests' => $request->guests ?? 'N/A',
                ],
                'booking_info' => [
                    'booked_on' => now()->format('d M Y'),
                    'check_in' => $checkInDate->format('d M Y, h:i A'),
                    'checkout' => $checkOutDate->format('d M Y, h:i A'),
                    'nights' => $nights,
                ],
                'guest_info' => [
                    'name' => $request->first_name . ' ' . $request->last_name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => $request->address ?? '',
                ],
                'payment' => array_merge([
                    'method' => ucfirst($paymentMethod),
                    'status' => $paymentStatus,
                    'date' => now()->format('d M Y, h:i A'),
                    'total' => $hotelDetails['price_per_night'] ?? 0,
                    'currency' => 'USD',
                    'tax' => '',
                    'discount' => '',
                    'fees' => '',
                ], $paymentProviderDetails),
                'accommodation_access' => $accessDetails, // Duffel-specific access details
            ];

            // Store booking reference and data in session
            session()->put('hotel_booking_reference', $response['data']['id'] ?? null);
            session()->put('hotel_booking_data', $bookingSessionData);

            // Send access details email if Duffel booking with access details
            if ($provider === 'duffel' && !empty($accessDetails)) {
                try {
                    Mail::to($request->email)->send(new DuffelAccessDetails($bookingSessionData, $accessDetails));
                    Log::info('Access details email sent to customer', [
                        'booking_id' => $response['data']['id'] ?? null,
                        'email' => $request->email
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to send access details email: ' . $e->getMessage(), [
                        'booking_id' => $response['data']['id'] ?? null,
                        'email' => $request->email
                    ]);
                    // Don't fail the booking if email fails - just log it
                }
            }

            return redirect()->route('hotel-booking-confirmation')
                ->with('success', 'Hotel booking confirmed successfully!');
        } catch (\Exception $e) {
            Log::error('Hotel booking error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to create booking: ' . $e->getMessage());
        }
    }

    /**
     * Show booking confirmation page with dynamic booking data
     */
    public function confirmation()
    {
        // Get the latest booking from the session or database
        $bookingReference = session('hotel_booking_reference');
        $booking = null;
        
        if ($bookingReference) {
            // Try to fetch booking from database
            $booking = Booking::where('reference_code', $bookingReference)
                ->orWhere('details->reference_code', $bookingReference)
                ->first();
        }
        
        // If no booking in DB, use session data
        if (!$booking) {
            $booking = session('hotel_booking_data', []);
        }
        
        // Prepare data for view
        $confirmationData = [];
        
        if ($booking instanceof \App\Models\Booking) {
            // Database booking
            $hotelDetails = $booking->details['hotel'] ?? [];
            $roomDetails = $booking->details['room'] ?? [];
            $guestDetails = $booking->details['guest'] ?? [];
            $paymentDetails = $booking->details['payment'] ?? [];
            
            $confirmationData = [
                'booking_id' => $booking->id,
                'order_id' => $booking->reference_code ?? '#' . str_pad($booking->id, 5, '0', STR_PAD_LEFT),
                'hotel' => [
                    'id' => $hotelDetails['id'] ?? '',
                    'name' => $hotelDetails['name'] ?? 'Hotel Name',
                    'type' => $hotelDetails['type'] ?? 'Hotel',
                    'address' => $hotelDetails['address'] ?? '',
                    'rating' => $hotelDetails['rating'] ?? 'N/A',
                    'reviews' => $hotelDetails['reviews'] ?? $hotelDetails['review_count'] ?? 0,
                    'image' => $hotelDetails['image'] ?? $hotelDetails['primary_image'] ?? '',
                ],
                'room' => [
                    'type' => $roomDetails['type'] ?? 'Standard Room',
                    'count' => $roomDetails['count'] ?? $roomDetails['number_of_rooms'] ?? 1,
                    'price' => $roomDetails['price'] ?? $roomDetails['price_per_night'] ?? 0,
                    'guests' => $roomDetails['guests'] ?? $roomDetails['guest_info'] ?? 'N/A',
                    'services' => $roomDetails['services'] ?? $roomDetails['extra_services'] ?? [],
                ],
                'booking_info' => [
                    'booked_on' => $booking->created_at->format('d M Y'),
                    'check_in' => $booking->check_in ? \Carbon\Carbon::parse(explode(' ', $booking->check_in)[0])->format('d M Y, h:i A') : '',
                    'checkout' => $booking->check_out ? \Carbon\Carbon::parse(explode(' ', $booking->check_out)[0])->format('d M Y, h:i A') : '',
                    'nights' => $booking->check_out ? \Carbon\Carbon::parse(explode(' ', $booking->check_out)[0])->diffInDays(\Carbon\Carbon::parse(explode(' ', $booking->check_in)[0])) : 0,
                ],
                'guest_info' => [
                    'name' => $guestDetails['name'] ?? (($guestDetails['first_name'] ?? '') . ' ' . ($guestDetails['last_name'] ?? '')) ?: 'Guest Name',
                    'email' => $guestDetails['email'] ?? '',
                    'phone' => $guestDetails['phone'] ?? $guestDetails['mobile'] ?? '',
                    'address' => $guestDetails['address'] ?? '',
                ],
                'payment' => [
                    'method' => $paymentDetails['method'] ?? $booking->details['payment_method'] ?? 'Credit Card',
                    'status' => $booking->status ?? 'Pending',
                    'date' => $booking->updated_at->format('d M Y, h:i A'),
                    'total' => $booking->total_price ?? 0,
                    'currency' => $booking->currency->code ?? 'USD',
                    'tax' => $paymentDetails['tax'] ?? $paymentDetails['tax_amount'] ?? '',
                    'discount' => $paymentDetails['discount'] ?? $paymentDetails['discount_amount'] ?? '',
                    'fees' => $paymentDetails['fees'] ?? $paymentDetails['booking_fees'] ?? '',
                ],
            ];
        } elseif (is_array($booking) && !empty($booking)) {
            // Session data
            $confirmationData = [
                'booking_id' => $booking['id'] ?? null,
                'order_id' => $booking['reference_code'] ?? '#45669',
                'provider' => $booking['provider'] ?? 'amadeus',
                'hotel' => [
                    'id' => $booking['hotel']['id'] ?? '',
                    'name' => $booking['hotel']['name'] ?? 'Hotel Name',
                    'type' => $booking['hotel']['type'] ?? 'Hotel',
                    'address' => $booking['hotel']['address'] ?? '',
                    'rating' => $booking['hotel']['rating'] ?? 'N/A',
                    'reviews' => $booking['hotel']['reviews'] ?? $booking['hotel']['review_count'] ?? 0,
                    'image' => $booking['hotel']['image'] ?? $booking['hotel']['primary_image'] ?? '',
                ],
                'room' => [
                    'type' => $booking['room']['type'] ?? 'Standard Room',
                    'count' => $booking['room']['count'] ?? $booking['room']['number_of_rooms'] ?? 1,
                    'price' => $booking['room']['price'] ?? $booking['room']['price_per_night'] ?? 0,
                    'guests' => $booking['room']['guests'] ?? $booking['room']['guest_info'] ?? 'N/A',
                    'services' => $booking['room']['services'] ?? $booking['room']['extra_services'] ?? [],
                ],
                'booking_info' => $booking['booking_info'] ?? [
                    'booked_on' => 'N/A',
                    'check_in' => 'N/A',
                    'checkout' => 'N/A',
                    'nights' => 0,
                ],
                'guest_info' => [
                    'name' => $booking['guest_info']['name'] ?? 'Guest Name',
                    'email' => $booking['guest_info']['email'] ?? '',
                    'phone' => $booking['guest_info']['phone'] ?? '',
                    'address' => $booking['guest_info']['address'] ?? '',
                ],
                'payment' => [
                    'method' => $booking['payment']['method'] ?? 'Credit Card',
                    'status' => $booking['payment']['status'] ?? 'Pending',
                    'date' => $booking['payment']['date'] ?? 'N/A',
                    'total' => $booking['payment']['total'] ?? 0,
                    'currency' => $booking['payment']['currency'] ?? 'USD',
                    'tax' => $booking['payment']['tax'] ?? '',
                    'discount' => $booking['payment']['discount'] ?? '',
                    'fees' => $booking['payment']['fees'] ?? '',
                ],
                'accommodation_access' => $booking['accommodation_access'] ?? [], // Duffel-specific access details
            ];
        }
        
        return view('booking-confirmation', compact('confirmationData', 'booking'));
    }

    /**
     * Auto-suggest locations for hotels
     */
    public function autosuggestLocations(Request $request)
    {
        try {
            $term = $request->get('term', '');

            if (strlen($term) < 2) {
                return response()->json([]);
            }

            try {
                $suggestions = $this->hotelService->getCitySearch($term);

                // Format for auto-suggest dropdown
                $formatted = [];
                if (!empty($suggestions) && is_array($suggestions)) {
                    $formatted = array_map(function ($item) {
                        if (!is_array($item)) {
                            return null;
                        }

                        $name = $item['name'] ?? '';
                        $city = $item['address']['cityName'] ?? '' ?? '';
                        $country = $item['address']['countryName'] ?? '';
                        $iata = $item['iataCode'] ?? '';

                        return [
                            'name' => $name,
                            'city' => $city,
                            'country' => $country,
                            'iata' => $iata,
                            'display' => trim($name . ' ' . $city . ' ' . $country),
                            'value' => $iata ?: $city,
                        ];
                    }, $suggestions);

                    // Remove null entries
                    $formatted = array_filter($formatted);
                }

                if (!empty($formatted)) {
                    return response()->json(array_slice($formatted, 0, 10));
                }

                // If API returned empty results, use fallback
                throw new \Exception('No results from API');
            } catch (\Exception $e) {
                Log::warning('Hotel auto-suggest API error: ' . $e->getMessage());

                // Fallback to basic city suggestions if API fails
                $fallbackCities = [
                    ['name' => 'New York', 'city' => 'New York', 'country' => 'USA', 'value' => 'NYC', 'display' => 'New York New York USA'],
                    ['name' => 'London', 'city' => 'London', 'country' => 'UK', 'value' => 'LON', 'display' => 'London London UK'],
                    ['name' => 'Paris', 'city' => 'Paris', 'country' => 'France', 'value' => 'PAR', 'display' => 'Paris Paris France'],
                    ['name' => 'Tokyo', 'city' => 'Tokyo', 'country' => 'Japan', 'value' => 'TYO', 'display' => 'Tokyo Tokyo Japan'],
                    ['name' => 'Dubai', 'city' => 'Dubai', 'country' => 'UAE', 'value' => 'DXB', 'display' => 'Dubai Dubai UAE'],
                    ['name' => 'Nairobi', 'city' => 'Nairobi', 'country' => 'Kenya', 'value' => 'NBO', 'display' => 'Nairobi Nairobi Kenya'],
                    ['name' => 'Cairo', 'city' => 'Cairo', 'country' => 'Egypt', 'value' => 'CAI', 'display' => 'Cairo Cairo Egypt'],
                    ['name' => 'Barcelona', 'city' => 'Barcelona', 'country' => 'Spain', 'value' => 'BCN', 'display' => 'Barcelona Barcelona Spain'],
                    ['name' => 'Rome', 'city' => 'Rome', 'country' => 'Italy', 'value' => 'FCO', 'display' => 'Rome Rome Italy'],
                    ['name' => 'Amsterdam', 'city' => 'Amsterdam', 'country' => 'Netherlands', 'value' => 'AMS', 'display' => 'Amsterdam Amsterdam Netherlands'],
                ];

                $filtered = array_filter($fallbackCities, function ($city) use ($term) {
                    return stripos($city['city'], $term) !== false || stripos($city['country'], $term) !== false;
                });

                return response()->json(array_slice(array_values($filtered), 0, 10));
            }
        } catch (\Exception $e) {
            Log::error('Hotel auto-suggest error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            // Return empty array as last resort fallback
            return response()->json([], 200);
        }
    }

    /**
     * Get city suggestions for autocomplete
     */
    public function getCitySuggestions(Request $request)
    {
        $keyword = $request->query('keyword');
        if (strlen($keyword) < 3) return response()->json([]);

        try {
            // Use database instead of API for city suggestions
            $cities = \App\Models\HotelCityCode::where('is_active', true)
                ->where(function($query) use ($keyword) {
                    $query->where('city_name', 'LIKE', '%' . $keyword . '%')
                          ->orWhere('country', 'LIKE', '%' . $keyword . '%')
                          ->orWhere('aliases', 'LIKE', '%' . $keyword . '%')
                          ->orWhere('city_code', 'LIKE', '%' . $keyword . '%');
                })
                ->limit(10)
                ->get();

            // Format to match frontend expectations
            $formatted = $cities->map(function($city) {
                return [
                    'name' => $city->city_name,
                    'iataCode' => $city->city_code,
                    'address' => [
                        'cityName' => $city->city_name,
                        'countryName' => $city->country,
                    ]
                ];
            });

            return response()->json($formatted);
        } catch (\Exception $e) {
            Log::error('City suggestions error: ' . $e->getMessage());
            return response()->json([]);
        }
    }

    /**
     * Generate dynamic filter data from hotels
     */
    private function generateHotelFilters($hotels)
    {
        $filterData = [
            'hotelTypes' => [],
            'amenities' => [],
            'priceRange' => ['min' => 0, 'max' => 10000],
            'starRatings' => [],
            'popularFilters' => [],
        ];

        if (empty($hotels)) {
            return $filterData;
        }

        $hotelTypeCounts = [];
        $amenityCounts = [];
        $prices = [];
        $ratingCounts = [];

        foreach ($hotels as $hotel) {
            // Count hotel types
            $hotelType = $hotel['type'] ?? $hotel['category'] ?? 'Hotel';
            if (!isset($hotelTypeCounts[$hotelType])) {
                $hotelTypeCounts[$hotelType] = 0;
            }
            $hotelTypeCounts[$hotelType]++;

            // Count amenities
            if (isset($hotel['amenities']) && is_array($hotel['amenities'])) {
                foreach ($hotel['amenities'] as $amenity) {
                    $amenityKey = strtolower(str_replace([' ', '_'], '-', $amenity));
                    if (!isset($amenityCounts[$amenityKey])) {
                        $amenityCounts[$amenityKey] = [
                            'name' => $amenity,
                            'count' => 0
                        ];
                    }
                    $amenityCounts[$amenityKey]['count']++;
                }
            }

            // Collect prices
            if (isset($hotel['price_per_night'])) {
                $prices[] = (float) $hotel['price_per_night'];
            }

            // Count star ratings
            if (isset($hotel['rating'])) {
                $rating = floor((float) $hotel['rating']);
                if ($rating >= 1 && $rating <= 5) {
                    if (!isset($ratingCounts[$rating])) {
                        $ratingCounts[$rating] = 0;
                    }
                    $ratingCounts[$rating]++;
                }
            }
        }

        // Format hotel types
        $filterData['hotelTypes'] = array_map(function($count, $type) {
            return [
                'name' => $type,
                'count' => $count,
                'slug' => strtolower(str_replace([' ', '_'], '-', $type))
            ];
        }, array_values($hotelTypeCounts), array_keys($hotelTypeCounts));

        // Sort hotel types by count (descending)
        usort($filterData['hotelTypes'], function($a, $b) {
            return $b['count'] <=> $a['count'];
        });

        // Format amenities (top 10 most common)
        $filterData['amenities'] = array_slice(array_values($amenityCounts), 0, 10);

        // Sort amenities by count (descending)
        usort($filterData['amenities'], function($a, $b) {
            return $b['count'] <=> $a['count'];
        });

        // Calculate price range
        if (!empty($prices)) {
            $filterData['priceRange'] = [
                'min' => floor(min($prices)),
                'max' => ceil(max($prices))
            ];
        }

        // Format star ratings
        ksort($ratingCounts);
        $filterData['starRatings'] = array_map(function($count, $rating) {
            return [
                'rating' => $rating,
                'count' => $count
            ];
        }, array_values($ratingCounts), array_keys($ratingCounts));

        // Popular filters (static for now, but could be made dynamic)
        $filterData['popularFilters'] = [
            ['name' => 'Breakfast Included', 'slug' => 'breakfast-included'],
            ['name' => 'Free WiFi', 'slug' => 'free-wifi'],
            ['name' => 'Pool', 'slug' => 'pool'],
            ['name' => 'Free Parking', 'slug' => 'free-parking'],
            ['name' => 'Spa', 'slug' => 'spa'],
            ['name' => 'Gym', 'slug' => 'gym'],
        ];

        return $filterData;
    }

    /**
     * Get reviews for a specific hotel
     */
    private function getHotelReviews($hotelId, $limit = 10)
    {
        return Review::where('reviewable_type', \App\Models\Hotel::class)
            ->where('reviewable_id', $hotelId)
            ->with('user:id,name,avatar')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get review statistics for a specific hotel
     */
    private function getReviewStats($reviewableType, $reviewableId)
    {
        $reviews = Review::where([
            'reviewable_type' => $reviewableType,
            'reviewable_id' => $reviewableId,
        ])->get();

        $totalReviews = $reviews->count();
        $averageRating = $totalReviews > 0 ? $reviews->avg('rating') : 0;

        // Rating distribution
        $ratingDistribution = [
            5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0
        ];

        foreach ($reviews as $review) {
            $rating = (int) $review->rating;
            if (isset($ratingDistribution[$rating])) {
                $ratingDistribution[$rating]++;
            }
        }

        return [
            'total_reviews' => $totalReviews,
            'average_rating' => round($averageRating, 1),
            'rating_distribution' => $ratingDistribution,
        ];
    }

    /**
     * Format hotel images array for template compatibility
     */
    private function formatHotelImages($images)
    {
        if (empty($images)) {
            return [
                ['url' => asset('build/img/hotels/hotel-01.jpg')],
                ['url' => asset('build/img/hotels/hotel-02.jpg')],
                ['url' => asset('build/img/hotels/hotel-03.jpg')],
            ];
        }

        $formattedImages = [];
        foreach ($images as $image) {
            if (is_array($image) && isset($image['url'])) {
                $formattedImages[] = $image;
            } elseif (is_string($image)) {
                $formattedImages[] = ['url' => $image];
            }
        }

        // Ensure we have at least 3 images
        while (count($formattedImages) < 3) {
            $formattedImages[] = ['url' => asset('build/img/hotels/hotel-0' . (count($formattedImages) + 1) . '.jpg')];
        }

        return array_slice($formattedImages, 0, 6); // Limit to 6 images max
    }
}
