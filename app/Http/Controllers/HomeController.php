<?php

namespace App\Http\Controllers;

use App\Support\HttpClientOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Models\HotelCityCode;
use App\Models\Partner;
use App\Models\MarketingBanner;
use App\Services\ViatorService;
use App\Services\ImageService;
use App\Services\FlightApiService;
use App\Services\DestinationRecommendationService;
use App\Services\DealsService;
use App\Models\Villa;
use App\Models\Faq;

class HomeController extends Controller
{
    /**
     * Homepage controller: provides recommended destinations for carousel
     */
    public function index(Request $request)
    {
        // Get user region from geolocation or default to global
        $userRegion = $this->getUserRegion($request);

        // Get recommended destinations for the carousel (fast, cached)
        $recommendedDestinations = $this->getRecommendedDestinations($userRegion);

        // For now, use getRandomFeaturedDestinations (fast, cached)
        $featuredDestinations = $this->getRandomFeaturedDestinations();

        // Get popular airports for flight search dropdowns (fast, cached or static)
        $popularAirports = $this->getPopularAirports();

        // Get trending data with error handling - these make external API calls
        // First try cached data, if empty then fetch live (slower but ensures content)
        $trendingFlights = [];
        $trendingHotels = [];
        $trendingTours = [];
        $deals = [];
        
        // Try to get cached data first, fall back to live fetch if cache is empty
        try {
            $trendingFlights = Cache::get('trending_flights', []);
            $trendingHotels = Cache::get('trending_hotels', []);
            $trendingTours = Cache::get('trending_tours', []);
            $deals = Cache::get('homepage_deals_' . ($userRegion ?: 'global'), []);
            
            // If cache is empty, fetch live data (run cache:warm-homepage for better performance)
            if (empty($trendingFlights)) {
                $trendingFlights = $this->getTrendingFlights();
                Cache::put('trending_flights', $trendingFlights, 1800);
            }
            if (empty($trendingHotels)) {
                $trendingHotels = $this->getTrendingHotels();
                Cache::put('trending_hotels', $trendingHotels, 1800);
            }
            if (empty($trendingTours)) {
                $trendingTours = $this->getTrendingTours();
                Cache::put('trending_tours', $trendingTours, 1800);
            }
            if (empty($deals)) {
                $deals = $this->getDeals();
                Cache::put('homepage_deals_' . ($userRegion ?: 'global'), $deals, 1800);
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to get trending data: ' . $e->getMessage());
        }

        // Get statistics for the homepage (database query, should be fast)
        $statistics = $this->getStatistics();

        // Get fallback destinations for the carousel (static data)
        $fallbackDestinations = $this->getFallbackDestinations();
        
        return view('index', $this->getIndexViewData($recommendedDestinations, $featuredDestinations, $popularAirports, $trendingFlights, $trendingHotels, $trendingTours, $statistics, $fallbackDestinations, $deals));
    }

    /**
     * Alternate homepage layouts (index-2 through index-7, index-rtl)
     * These receive the same dynamic data as the main index
     */
    public function alternateIndex(Request $request, string $view)
    {
        // Validate that the view exists and is an allowed alternate index
        $allowedViews = ['index-2', 'index-3', 'index-4', 'index-5', 'index-6', 'index-7', 'index-rtl'];
        if (!in_array($view, $allowedViews)) {
            abort(404);
        }

        // Get all the same data as the main index
        $userRegion = $this->getUserRegion($request);
        $recommendedDestinations = $this->getRecommendedDestinations($userRegion);
        $featuredDestinations = $this->getRandomFeaturedDestinations();
        $popularAirports = $this->getPopularAirports();
        $trendingFlights = $this->getTrendingFlights();
        $trendingHotels = $this->getTrendingHotels();
        $trendingTours = $this->getTrendingTours();
        $statistics = $this->getStatistics();
        $deals = $this->getDeals();
        $fallbackDestinations = $this->getFallbackDestinations();

        return view($view, $this->getIndexViewData($recommendedDestinations, $featuredDestinations, $popularAirports, $trendingFlights, $trendingHotels, $trendingTours, $statistics, $fallbackDestinations, $deals));
    }

    /**
     * Get the common view data for index pages
     */
    protected function getIndexViewData($recommendedDestinations, $featuredDestinations, $popularAirports, $trendingFlights, $trendingHotels, $trendingTours, $statistics, $fallbackDestinations, $deals)
    {
        return [
            'recommendedDestinations' => $recommendedDestinations,
            'featuredDestinations' => $featuredDestinations,
            'popularAirports' => $popularAirports,
            'trendingFlights' => $trendingFlights,
            'trendingHotels' => $trendingHotels,
            'trendingTours' => $trendingTours,
            'statistics' => $statistics,
            'fallbackDestinations' => $fallbackDestinations,
            'deals' => $deals,
            'featuredVillas' => $this->getFeaturedVillas(),
            'partners' => Partner::active()->ordered()->get(),
            'marketingBanner' => MarketingBanner::getActiveBanner(),
            'faqs' => Faq::active()->whereNull('hotel_id')->where('category', 'general')->orderBy('sort_order')->limit(5)->get(),
        ];
    }

    /**
     * Get fallback destinations for carousel
     */
    protected function getFallbackDestinations()
    {
        return [
            [
                'title' => 'Mombasa Getaway',
                'destination_city' => 'Mombasa',
                'origin_city' => 'Nairobi',
                'origin_code' => 'NBO',
                'country' => 'Kenya',
                'price' => '365',
                'currency' => 'USD',
                'description' => 'Relax on beautiful beaches with crystal clear waters',
                'image_url' => 'https://images.unsplash.com/photo-1544620347-c4fd4a357927?q=80&w=2070&auto=format&fit=crop',
                'search_url' => '#'
            ],
            [
                'title' => 'Zanzibar Adventure',
                'destination_city' => 'Zanzibar',
                'origin_city' => 'Nairobi',
                'origin_code' => 'NBO',
                'country' => 'Tanzania',
                'price' => '700',
                'currency' => 'USD',
                'description' => 'Explore historic Stone Town and pristine beaches',
                'image_url' => 'https://images.unsplash.com/photo-1516534775068-0a91dc411ca4?q=80&w=2070&auto=format&fit=crop',
                'search_url' => '#'
            ],
            [
                'title' => 'Victoria Falls',
                'destination_city' => 'Victoria Falls',
                'origin_city' => 'Nairobi',
                'origin_code' => 'NBO',
                'country' => 'Zimbabwe',
                'price' => '850',
                'currency' => 'USD',
                'description' => 'Witness the majestic power of the world\'s largest waterfall',
                'image_url' => 'https://images.unsplash.com/photo-1566070356293-447f741b9571?q=80&w=2070&auto=format&fit=crop',
                'search_url' => '#'
            ],
            [
                'title' => 'Cape Town Escape',
                'destination_city' => 'Cape Town',
                'origin_city' => 'Nairobi',
                'origin_code' => 'NBO',
                'country' => 'South Africa',
                'price' => '950',
                'currency' => 'USD',
                'description' => 'Table Mountain, beaches, and vibrant city life',
                'image_url' => 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?q=80&w=2070&auto=format&fit=crop',
                'search_url' => '#'
            ],
            [
                'title' => 'Dubai Luxury',
                'destination_city' => 'Dubai',
                'origin_city' => 'Nairobi',
                'origin_code' => 'NBO',
                'country' => 'UAE',
                'price' => '1200',
                'currency' => 'USD',
                'description' => 'Modern marvels and desert adventures',
                'image_url' => 'https://images.unsplash.com/photo-1518508985523-2e19882c473f?q=80&w=2070&auto=format&fit=crop',
                'search_url' => '#'
            ],
            [
                'title' => 'Lagos Experience',
                'destination_city' => 'Lagos',
                'origin_city' => 'Nairobi',
                'origin_code' => 'NBO',
                'country' => 'Nigeria',
                'price' => '650',
                'currency' => 'USD',
                'description' => 'Vibrant city with rich culture and nightlife',
                'image_url' => 'https://images.unsplash.com/photo-1594631252845-29fc4cc8cde9?q=80&w=2070&auto=format&fit=crop',
                'search_url' => '#'
            ]
        ];
    }
    
    protected $viatorService;
    protected $imageService;
    protected $flightApiService;
    protected $destinationRecommendationService;
    protected $dealsService;

    public function __construct(
        ViatorService $viatorService, 
        ImageService $imageService, 
        FlightApiService $flightApiService,
        DestinationRecommendationService $destinationRecommendationService,
        DealsService $dealsService
    ) {
        $this->viatorService = $viatorService;
        $this->imageService = $imageService;
        $this->flightApiService = $flightApiService;
        $this->destinationRecommendationService = $destinationRecommendationService;
        $this->dealsService = $dealsService;
    }

    /**
     * Get featured villas and airbnbs for homepage
     */
    protected function getFeaturedVillas()
    {
        return Cache::remember('featured_villas', 3600, function () {
            $villas = Villa::where('is_active', true)
                ->where('is_featured', true)
                ->orderByRaw('ranking IS NULL, ranking ASC')
                ->limit(30)
                ->get();
            
            // Enhance villas with Google Places images if needed
            foreach ($villas as $villa) {
                if (empty($villa->images) && empty($villa->image)) {
                    $googleImage = $this->getGooglePlacesVillaImage($villa->name, $villa->city, $villa->country, $villa->property_type);
                    if ($googleImage) {
                        $villa->images = [$googleImage];
                    }
                }
            }
            
            return $villas;
        });
    }

    /**
     * Get Google Places image for a villa/airbnb
     */
    private function getGooglePlacesVillaImage($villaName, $city, $country, $propertyType = 'villa')
    {
        $apiKey = config('services.google.places.api_key');
        
        if (!$apiKey) {
            return null;
        }

        $cacheKey = 'google_places_villa_' . md5($villaName . '_' . $city . '_' . $country);
        
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            // Search for the property type in the location
            $searchQuery = "$propertyType $city $country";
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
                return null;
            }

            $searchData = $searchResponse->json();
            
            if (empty($searchData['results'])) {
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

            $photoReference = $place['photos'][0]['photo_reference'] ?? null;
            if (!$photoReference) {
                return null;
            }

            $photoUrl = 'https://maps.googleapis.com/maps/api/place/photo?' . http_build_query([
                'maxwidth' => 800,
                'photo_reference' => $photoReference,
                'key' => $apiKey,
            ]);

            // Cache for 7 days
            Cache::put($cacheKey, $photoUrl, 3600 * 24 * 7);
            
            return $photoUrl;
        } catch (\Exception $e) {
            \Log::warning('Google Places villa image fetch failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get featured destinations for homepage
     */
    public function getFeaturedDestinations()
    {
        return Cache::remember('featured_destinations', 3600, function () {
            return $this->getRandomFeaturedDestinations();
        });
    }

    /**
     * Get all destinations for destination page (more than homepage)
     */
    public function getAllDestinations()
    {
        return Cache::remember('all_destinations', 3600, function () {
            return $this->getAllFeaturedDestinations();
        });
    }

    /**
     * Get random featured destinations for homepage
     */
    private function getRandomFeaturedDestinations()
    {
        // Try to get Viator destinations first
        $viatorDestinations = $this->getViatorDestinations();

        if (!empty($viatorDestinations)) {
            return $viatorDestinations;
        }

        // Fallback to database destinations
        return $this->getDatabaseDestinations();
    }

    /**
     * Get all featured destinations for destination page
     */
    private function getAllFeaturedDestinations()
    {
        // Try to get all Viator destinations first
        $viatorDestinations = $this->getAllViatorDestinations();

        if (!empty($viatorDestinations)) {
            return $viatorDestinations;
        }

        // Fallback to database destinations
        return $this->getAllDatabaseDestinations();
    }

    /**
     * Get destination image - uses curated Unsplash images for popular destinations
     */
    private function getDestinationImage($city, $country)
    {
        // Curated high-quality images for popular destinations (these are known good images)
        $curatedImages = [
            'Nairobi' => 'https://images.unsplash.com/photo-1611348524140-53c9a25263d6?w=800&q=80',
            'Mombasa' => 'https://images.unsplash.com/photo-1596005554384-d293674c91d7?w=800&q=80',
            'Cairo' => 'https://images.unsplash.com/photo-1572252009286-268acec5ca0a?w=800&q=80',
            'Johannesburg' => 'https://images.unsplash.com/photo-1577948000111-9c970dfe3743?w=800&q=80',
            'Cape Town' => 'https://images.unsplash.com/photo-1580060839134-75a5edca2e99?w=800&q=80',
            'Lagos' => 'https://images.unsplash.com/photo-1618828665011-0abd973f7bb8?w=800&q=80',
            'New York' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=800&q=80',
            'London' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=800&q=80',
            'Paris' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&q=80',
            'Tokyo' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800&q=80',
            'Dubai' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800&q=80',
            'Barcelona' => 'https://images.unsplash.com/photo-1583422409516-2895a77efded?w=800&q=80',
            'Rome' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=800&q=80',
            'Amsterdam' => 'https://images.unsplash.com/photo-1534351590666-13e3e96b5017?w=800&q=80',
            'Berlin' => 'https://images.unsplash.com/photo-1560969184-10fe8719e047?w=800&q=80',
            'Singapore' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=800&q=80',
            'Zanzibar' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80',
            'Dar es Salaam' => 'https://images.unsplash.com/photo-1489392191049-fc10c97e64b6?w=800&q=80',
            'Accra' => 'https://images.unsplash.com/photo-1567359781514-3b964e2b04d6?w=800&q=80',
            'Addis Ababa' => 'https://images.unsplash.com/photo-1578357078586-491adf1aa5ba?w=800&q=80',
            'Casablanca' => 'https://images.unsplash.com/photo-1569383746724-6f1b882b8f46?w=800&q=80',
            'Kigali' => 'https://images.unsplash.com/photo-1614531341773-3bff8b7cb3fc?w=800&q=80',
            'Entebbe' => 'https://images.unsplash.com/photo-1619451334792-150fd785ee74?w=800&q=80',
            'Mauritius' => 'https://images.unsplash.com/photo-1589979481223-deb893043163?w=800&q=80',
            'Seychelles' => 'https://images.unsplash.com/photo-1589979481223-deb893043163?w=800&q=80',
            'Victoria Falls' => 'https://images.unsplash.com/photo-1568134746867-cfe7201c0f1f?w=800&q=80',
            'Marrakech' => 'https://images.unsplash.com/photo-1597212618440-806262de4f6b?w=800&q=80',
            'Bangkok' => 'https://images.unsplash.com/photo-1508009603885-50cf7c8dd0d5?w=800&q=80',
            'Bali' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&q=80',
            'Sydney' => 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?w=800&q=80',
            'Mumbai' => 'https://images.unsplash.com/photo-1566552881560-0be862a7c445?w=800&q=80',
            'Delhi' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?w=800&q=80',
            'Istanbul' => 'https://images.unsplash.com/photo-1541432901042-2d8bd64b4a9b?w=800&q=80',
            'Athens' => 'https://images.unsplash.com/photo-1555993539-1732b0258235?w=800&q=80',
            'Santorini' => 'https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?w=800&q=80',
            'Maldives' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=800&q=80',
        ];

        // Check if we have a curated image for this city
        if (isset($curatedImages[$city])) {
            return $curatedImages[$city];
        }

        // Fallback curated images by region/country - guaranteed to work
        $fallbackByCountry = [
            'Kenya' => 'https://images.unsplash.com/photo-1547970810-dc1eac37d174?w=800&q=80',
            'Tanzania' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80',
            'South Africa' => 'https://images.unsplash.com/photo-1580060839134-75a5edca2e99?w=800&q=80',
            'Egypt' => 'https://images.unsplash.com/photo-1572252009286-268acec5ca0a?w=800&q=80',
            'Morocco' => 'https://images.unsplash.com/photo-1597212618440-806262de4f6b?w=800&q=80',
            'Nigeria' => 'https://images.unsplash.com/photo-1618828665011-0abd973f7bb8?w=800&q=80',
            'Ghana' => 'https://images.unsplash.com/photo-1567359781514-3b964e2b04d6?w=800&q=80',
            'Ethiopia' => 'https://images.unsplash.com/photo-1578357078586-491adf1aa5ba?w=800&q=80',
            'Rwanda' => 'https://images.unsplash.com/photo-1614531341773-3bff8b7cb3fc?w=800&q=80',
            'Uganda' => 'https://images.unsplash.com/photo-1619451334792-150fd785ee74?w=800&q=80',
            'UAE' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800&q=80',
            'United Arab Emirates' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800&q=80',
            'United Kingdom' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=800&q=80',
            'France' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&q=80',
            'USA' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=800&q=80',
            'United States' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=800&q=80',
            'Japan' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800&q=80',
            'Spain' => 'https://images.unsplash.com/photo-1583422409516-2895a77efded?w=800&q=80',
            'Italy' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=800&q=80',
            'Netherlands' => 'https://images.unsplash.com/photo-1534351590666-13e3e96b5017?w=800&q=80',
            'Germany' => 'https://images.unsplash.com/photo-1560969184-10fe8719e047?w=800&q=80',
            'Singapore' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=800&q=80',
            'Thailand' => 'https://images.unsplash.com/photo-1508009603885-50cf7c8dd0d5?w=800&q=80',
            'Indonesia' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800&q=80',
            'Australia' => 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?w=800&q=80',
            'India' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?w=800&q=80',
            'Turkey' => 'https://images.unsplash.com/photo-1541432901042-2d8bd64b4a9b?w=800&q=80',
            'Greece' => 'https://images.unsplash.com/photo-1555993539-1732b0258235?w=800&q=80',
            'Maldives' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=800&q=80',
            'Mauritius' => 'https://images.unsplash.com/photo-1589979481223-deb893043163?w=800&q=80',
            'Seychelles' => 'https://images.unsplash.com/photo-1589979481223-deb893043163?w=800&q=80',
            'China' => 'https://images.unsplash.com/photo-1536599018102-9f803c140fc1?w=800&q=80',
            'Malaysia' => 'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=800&q=80',
            'Brazil' => 'https://images.unsplash.com/photo-1547212371-eb5e6a4b590c?w=800&q=80',
            'Mexico' => 'https://images.unsplash.com/photo-1518659526054-190340b32735?w=800&q=80',
            'Canada' => 'https://images.unsplash.com/photo-1517090504586-fde19ea6066f?w=800&q=80',
            'Qatar' => 'https://images.unsplash.com/photo-1559564484-e48b3e040ff4?w=800&q=80',
            'Saudi Arabia' => 'https://images.unsplash.com/photo-1586724237569-f3d0c1dee8c6?w=800&q=80',
            'Oman' => 'https://images.unsplash.com/photo-1578922746465-3a80a228f223?w=800&q=80',
            'Zimbabwe' => 'https://images.unsplash.com/photo-1568134746867-cfe7201c0f1f?w=800&q=80',
            'Zambia' => 'https://images.unsplash.com/photo-1568134746867-cfe7201c0f1f?w=800&q=80',
            'Namibia' => 'https://images.unsplash.com/photo-1547970810-dc1eac37d174?w=800&q=80',
            'Botswana' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80',
        ];

        // Try country-based fallback
        if ($country && isset($fallbackByCountry[$country])) {
            return $fallbackByCountry[$country];
        }

        // Generic travel fallback images array - always works
        $genericFallbacks = [
            'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800&q=80', // Travel
            'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&q=80', // Paris
            'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80', // Beach
            'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&q=80', // Nature
            'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=800&q=80', // Lake
            'https://images.unsplash.com/photo-1530789253388-582c481c54b0?w=800&q=80', // City
        ];

        // Use consistent fallback based on city name hash for variety
        $hash = crc32($city . ($country ?? ''));
        $index = abs($hash) % count($genericFallbacks);
        return $genericFallbacks[$index];
    }

    /**
     * Get unique destination image - ensures each destination gets a different image
     */
    private function getUniqueDestinationImage($city, $country, $index, $usedImages = [])
    {
        // First try to get curated image for this specific city
        $curatedImages = [
            'Nairobi' => 'https://images.unsplash.com/photo-1611348524140-53c9a25263d6?w=800&q=80',
            'Mombasa' => 'https://images.unsplash.com/photo-1596005554384-d293674c91d7?w=800&q=80',
            'Cairo' => 'https://images.unsplash.com/photo-1572252009286-268acec5ca0a?w=800&q=80',
            'Johannesburg' => 'https://images.unsplash.com/photo-1577948000111-9c970dfe3743?w=800&q=80',
            'Cape Town' => 'https://images.unsplash.com/photo-1580060839134-75a5edca2e99?w=800&q=80',
            'Lagos' => 'https://images.unsplash.com/photo-1618828665011-0abd973f7bb8?w=800&q=80',
            'New York' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=800&q=80',
            'London' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=800&q=80',
            'Paris' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&q=80',
            'Tokyo' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800&q=80',
            'Dubai' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800&q=80',
            'Barcelona' => 'https://images.unsplash.com/photo-1583422409516-2895a77efded?w=800&q=80',
            'Rome' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?w=800&q=80',
            'Amsterdam' => 'https://images.unsplash.com/photo-1534351590666-13e3e96b5017?w=800&q=80',
            'Berlin' => 'https://images.unsplash.com/photo-1560969184-10fe8719e047?w=800&q=80',
            'Singapore' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=800&q=80',
            'Zanzibar' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80',
            'Bangkok' => 'https://images.unsplash.com/photo-1508009603885-50cf7c8dd0d5?w=800&q=80',
            'Sydney' => 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?w=800&q=80',
            'Mumbai' => 'https://images.unsplash.com/photo-1566552881560-0be862a7c445?w=800&q=80',
            'Istanbul' => 'https://images.unsplash.com/photo-1541432901042-2d8bd64b4a9b?w=800&q=80',
        ];

        // If we have a curated image for this city and it's not used, return it
        if (isset($curatedImages[$city]) && !in_array($curatedImages[$city], $usedImages)) {
            return $curatedImages[$city];
        }

        // Extended fallback images for destinations (20+ unique images)
        $allDestinationImages = [
            'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800&q=80', // Travel suitcase
            'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80', // Beach
            'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&q=80', // Mountains
            'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=800&q=80', // Lake
            'https://images.unsplash.com/photo-1530789253388-582c481c54b0?w=800&q=80', // City skyline
            'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=800&q=80', // Kyoto
            'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?w=800&q=80', // Venice
            'https://images.unsplash.com/photo-1506197603052-3cc9c3a201bd?w=800&q=80', // Santorini
            'https://images.unsplash.com/photo-1519677100203-a0e668c92439?w=800&q=80', // Prague
            'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?w=800&q=80', // Paris alt
            'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=800&q=80', // European
            'https://images.unsplash.com/photo-1533105079780-92b9be482077?w=800&q=80', // Greek
            'https://images.unsplash.com/photo-1528702748617-c64d49f918af?w=800&q=80', // Tokyo alt
            'https://images.unsplash.com/photo-1555993539-1732b0258235?w=800&q=80', // Athens
            'https://images.unsplash.com/photo-1559827291-72ee739d0d9a?w=800&q=80', // Tropical
            'https://images.unsplash.com/photo-1596005554384-d293674c91d7?w=800&q=80', // Beach resort
            'https://images.unsplash.com/photo-1547970810-dc1eac37d174?w=800&q=80', // Safari
            'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=800&q=80', // Malaysia
            'https://images.unsplash.com/photo-1547212371-eb5e6a4b590c?w=800&q=80', // Rio
            'https://images.unsplash.com/photo-1518659526054-190340b32735?w=800&q=80', // Mexico
        ];

        // Find an unused image
        foreach ($allDestinationImages as $i => $image) {
            $offsetIndex = ($index + $i) % count($allDestinationImages);
            $candidateImage = $allDestinationImages[$offsetIndex];
            if (!in_array($candidateImage, $usedImages)) {
                return $candidateImage;
            }
        }

        // Fallback: return based on index (should rarely happen)
        return $allDestinationImages[$index % count($allDestinationImages)];
    }

    /**
     * Get destination description
     */
    private function getDestinationDescription($city, $country)
    {
        $descriptions = [
            'Nairobi' => 'Experience the vibrant culture and wildlife of Kenya\'s capital city.',
            'Cairo' => 'Discover the ancient pyramids and rich history of Egypt\'s bustling metropolis.',
            'Johannesburg' => 'Explore South Africa\'s economic hub with world-class dining and entertainment.',
            'Cape Town' => 'Enjoy stunning beaches and mountain views in this coastal paradise.',
            'Lagos' => 'Experience the energy and culture of Nigeria\'s largest city.',
            'New York' => 'The city that never sleeps - endless opportunities and iconic landmarks.',
            'London' => 'Historic charm meets modern sophistication in England\'s capital.',
            'Paris' => 'The city of love, art, and gastronomy.',
            'Tokyo' => 'Where tradition meets cutting-edge technology and culture.',
            'Dubai' => 'Luxury and innovation in the heart of the Middle East.',
            'Barcelona' => 'Mediterranean charm with Gaudí\'s architectural masterpieces.',
            'Rome' => 'Ancient history meets modern Italian culture.',
            'Amsterdam' => 'Canals, culture, and cycling through a beautiful European city.',
            'Berlin' => 'Vibrant art scene and rich history in Germany\'s capital.',
            'Singapore' => 'Clean, green, and incredibly modern Asian metropolis.',
        ];

        return $descriptions[$city] ?? "Discover the beauty and culture of {$city}, {$country}.";
    }

    /**
     * Get deals for popular destinations section
     * Uses DealsService for geo-intelligent deal recommendations
     */
    public function getDeals()
    {
        // Use DealsService for geo-intelligent deals with Viator images + Duffel prices
        try {
            $userIp = request()->ip();
            $deals = $this->dealsService->getDealsForUser($userIp, 16);

            // Count explicitly: an object is never "empty" to empty(), so an
            // empty collection used to short-circuit the fallbacks below and
            // the homepage deals strip rendered with nothing in it.
            $hasDeals = $deals instanceof \Countable ? count($deals) > 0 : !empty($deals);

            if ($hasDeals) {
                return $deals;
            }
        } catch (\Exception $e) {
            \Log::warning('DealsService failed: ' . $e->getMessage());
        }

        // Fallback to simple database query
        try {
            $deals = \App\Models\Deal::where('is_featured', true)
                ->where('is_active', true)
                ->orderBy('price', 'asc')
                ->limit(12)
                ->get();

            if ($deals->isNotEmpty()) {
                return $deals->map(function ($deal) {
                    return [
                        'id' => $deal->id,
                        'destination' => $deal->destination,
                        'country' => $deal->country,
                        'from_location' => $deal->from_location,
                        'from_code' => $deal->from_code,
                        'to_code' => $deal->to_code,
                        'price' => $deal->effective_price,
                        'currency' => $deal->effective_currency,
                        'cached_price' => $deal->cached_price,
                        'cached_currency' => $deal->cached_currency,
                        'last_price_check' => $deal->last_price_check,
                        'viator_destination_id' => $deal->viator_destination_id,
                        'image' => $deal->display_image,
                        'url' => $deal->search_url,
                        'is_active' => $deal->is_active,
                    ];
                })->toArray();
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to get deals from database: ' . $e->getMessage());
        }

        // Final fallback to hardcoded deals
        return $this->getFallbackDeals();
    }

    /**
     * Fallback hardcoded deals when database and API fail
     */
    private function getFallbackDeals()
    {
        return [
            [
                'destination' => 'Dar es Salaam',
                'country' => 'Tanzania',
                'from_location' => 'from: Nairobi (NBO)',
                'from_code' => 'NBO',
                'to_code' => 'DAR',
                'price' => 365,
                'currency' => 'USD',
                'image' => 'https://c.animaapp.com/mkuajxuwsECjP0/assets/DAR_0_SquareSmall_290_290.jpg',
                'url' => '/search-flights?from=NBO&to=DAR&currency=USD',
                'is_active' => true,
            ],
            [
                'destination' => 'Dubai',
                'country' => 'United Arab Emirates',
                'from_location' => 'from: Nairobi (NBO)',
                'from_code' => 'NBO',
                'to_code' => 'DXB',
                'price' => 412,
                'currency' => 'USD',
                'image' => null,
                'url' => '/search-flights?from=NBO&to=DXB&currency=USD',
                'is_active' => true,
            ],
            [
                'destination' => 'London',
                'country' => 'United Kingdom',
                'from_location' => 'from: Nairobi (NBO)',
                'from_code' => 'NBO',
                'to_code' => 'LHR',
                'price' => 680,
                'currency' => 'USD',
                'image' => null,
                'url' => '/search-flights?from=NBO&to=LHR&currency=USD',
                'is_active' => true,
            ],
            [
                'destination' => 'Cape Town',
                'country' => 'South Africa',
                'from_location' => 'from: Nairobi (NBO)',
                'from_code' => 'NBO',
                'to_code' => 'CPT',
                'price' => 620,
                'currency' => 'USD',
                'image' => null,
                'url' => '/search-flights?from=NBO&to=CPT&currency=USD',
                'is_active' => true,
            ],
            [
                'destination' => 'Zanzibar',
                'country' => 'Tanzania',
                'from_location' => 'from: Nairobi (NBO)',
                'from_code' => 'NBO',
                'to_code' => 'ZNZ',
                'price' => 550,
                'currency' => 'USD',
                'image' => null,
                'url' => '/search-flights?from=NBO&to=ZNZ&currency=USD',
                'is_active' => true,
            ],
            [
                'destination' => 'Johannesburg',
                'country' => 'South Africa',
                'from_location' => 'from: Nairobi (NBO)',
                'from_code' => 'NBO',
                'to_code' => 'JNB',
                'price' => 580,
                'currency' => 'USD',
                'image' => null,
                'url' => '/search-flights?from=NBO&to=JNB&currency=USD',
                'is_active' => true,
            ],
        ];
    }

    /**
     * Get Viator destinations
     */
    private function getViatorDestinations()
    {
        // Use fallback destinations to avoid slow API calls during page load
        // Viator destination data can be refreshed via background job
        return $this->getDatabaseDestinations();
    }

    /**
     * Get database destinations
     */
    private function getDatabaseDestinations()
    {
        $destinations = [];

        // Get random cities from hotel_city_codes table - ensure distinct
        $randomCities = HotelCityCode::where('is_active', true)
            ->inRandomOrder()
            ->limit(8) // Get exactly 8 distinct cities
            ->get();
        
        // Track used images to ensure uniqueness
        $usedImages = [];

        foreach ($randomCities as $index => $city) {
            // Get unique destination image
            $imageUrl = $this->getUniqueDestinationImage($city->city_name, $city->country, $index, $usedImages);
            $usedImages[] = $imageUrl;
            
            $destinations[] = [
                'name' => $city->city_name,
                'country' => $city->country,
                'iata_code' => $city->city_code,
                'image' => $imageUrl,
                'rating' => number_format(mt_rand(35, 50) / 10, 1),
                'reviews' => mt_rand(200, 800),
                'services' => ['flights', 'hotels', 'cruises'],
                'description' => $this->getDestinationDescription($city->city_name, $city->country)
            ];
        }

        return $destinations;
    }

    /**
     * Format Viator destinations for homepage display
     */
    private function formatViatorDestinations($viatorDestinations)
    {
        $formatted = [];

        foreach (array_slice($viatorDestinations, 0, 5) as $dest) {
            $formatted[] = [
                'name' => $dest['name'] ?? 'Unknown',
                'country' => $dest['country'] ?? '',
                'iata_code' => $dest['iataCode'] ?? '',
                'destinationId' => $dest['destinationId'] ?? null,
                'image' => $this->getDestinationImage($dest['name'] ?? '', $dest['country'] ?? ''),
                'rating' => $dest['rating'] ?? number_format(mt_rand(35, 50) / 10, 1),
                'reviews' => $dest['reviewCount'] ?? mt_rand(200, 800),
                'activityCount' => $dest['activityCount'] ?? 0,
                'services' => ['flights', 'hotels', 'tours'], // Viator focuses on tours
                'description' => $dest['description'] ?? $this->getDestinationDescription($dest['name'] ?? '', $dest['country'] ?? '')
            ];
        }

        return $formatted;
    }

    /**
     * Get all Viator destinations (more than homepage)
     */
    private function getAllViatorDestinations()
    {
        try {
            $viatorDestinations = $this->viatorService->getPopularDestinations();
            if (!empty($viatorDestinations)) {
                return $this->formatAllViatorDestinations($viatorDestinations);
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to get all Viator destinations: ' . $e->getMessage());
        }
        return [];
    }

    /**
     * Get all database destinations (more than homepage)
     */
    private function getAllDatabaseDestinations()
    {
        $destinations = [];

        // Get random cities from hotel_city_codes table - more for destination page
        $randomCities = HotelCityCode::where('is_active', true)
            ->inRandomOrder()
            ->limit(15) // Get more cities for destination page
            ->get();
        
        // Track used images to ensure uniqueness
        $usedImages = [];

        foreach ($randomCities as $index => $city) {
            // Get unique destination image
            $imageUrl = $this->getUniqueDestinationImage($city->city_name, $city->country, $index, $usedImages);
            $usedImages[] = $imageUrl;
            
            $destinations[] = [
                'name' => $city->city_name,
                'country' => $city->country,
                'iata_code' => $city->city_code,
                'image' => $imageUrl,
                'rating' => number_format(mt_rand(35, 50) / 10, 1),
                'reviews' => mt_rand(200, 800),
                'services' => ['flights', 'hotels', 'cruises'],
                'description' => $this->getDestinationDescription($city->city_name, $city->country)
            ];
        }

        return $destinations;
    }

    /**
     * Format all Viator destinations for destination page display (more than homepage)
     */
    private function formatAllViatorDestinations($viatorDestinations)
    {
        $formatted = [];

        foreach (array_slice($viatorDestinations, 0, 10) as $dest) { // Get more Viator destinations
            $formatted[] = [
                'name' => $dest['name'] ?? 'Unknown',
                'country' => $dest['country'] ?? '',
                'iata_code' => $dest['iataCode'] ?? '',
                'destinationId' => $dest['destinationId'] ?? null,
                'image' => $this->getDestinationImage($dest['name'] ?? '', $dest['country'] ?? ''),
                'rating' => $dest['rating'] ?? number_format(mt_rand(35, 50) / 10, 1),
                'reviews' => $dest['reviewCount'] ?? mt_rand(200, 800),
                'activityCount' => $dest['activityCount'] ?? 0,
                'services' => ['flights', 'hotels', 'tours'], // Viator focuses on tours
                'description' => $dest['description'] ?? $this->getDestinationDescription($dest['name'] ?? '', $dest['country'] ?? '')
            ];
        }

        return $formatted;
    }

    /**
     * Get trending flights for homepage using real Duffel API data
     */
    public function getTrendingFlights()
    {
        return Cache::remember('trending_flights', 1800, function () {
            $flights = [];
            $usedImages = [];

            // Define popular routes for trending flights
            $popularRoutes = [
                ['origin' => 'LHR', 'destination' => 'JFK'], // London to New York
                ['origin' => 'CDG', 'destination' => 'DXB'], // Paris to Dubai
                ['origin' => 'NBO', 'destination' => 'LHR'], // Nairobi to London
                ['origin' => 'JNB', 'destination' => 'LHR'], // Johannesburg to London
                ['origin' => 'FRA', 'destination' => 'JFK'], // Frankfurt to New York
                ['origin' => 'AMS', 'destination' => 'SIN'], // Amsterdam to Singapore
            ];

            // Shuffle routes for variety
            shuffle($popularRoutes);

            // Take first 6 routes
            $selectedRoutes = array_slice($popularRoutes, 0, 6);

            foreach ($selectedRoutes as $index => $route) {
                try {
                    // Search for flights on this route for next week
                    $searchParams = [
                        'origin' => $route['origin'],
                        'destination' => $route['destination'],
                        'departure_date' => now()->addDays(7)->format('Y-m-d'),
                        'passengers' => 1,
                        'adults' => 1,
                        'children' => 0,
                        'infants' => 0,
                        'cabin_class' => 'economy',
                        'trip_type' => 'oneway'
                    ];

                    $apiResults = $this->flightApiService->searchFlights($searchParams);

                    // Get the cheapest Duffel offer if available
                    if (isset($apiResults['duffel']['data']['offers']) && !empty($apiResults['duffel']['data']['offers'])) {
                        $cheapestOffer = $this->getCheapestOffer($apiResults['duffel']['data']['offers']);
                        if ($cheapestOffer) {
                            $formattedFlight = $this->formatTrendingFlight($cheapestOffer, $route, $index, $usedImages);
                            if ($formattedFlight) {
                                $usedImages[] = $formattedFlight['image'];
                                $flights[] = $formattedFlight;
                            }
                        }
                    }

                    // If no Duffel results, try Amadeus
                    elseif (isset($apiResults['amadeus']['data']) && !empty($apiResults['amadeus']['data'])) {
                        $cheapestFlight = $this->getCheapestAmadeusFlight($apiResults['amadeus']['data']);
                        if ($cheapestFlight) {
                            $formattedFlight = $this->formatTrendingAmadeusFlight($cheapestFlight, $route, $index, $usedImages);
                            if ($formattedFlight) {
                                $usedImages[] = $formattedFlight['image'];
                                $flights[] = $formattedFlight;
                            }
                        }
                    }

                } catch (\Exception $e) {
                    \Log::warning('Failed to get trending flight for route ' . $route['origin'] . '-' . $route['destination'] . ': ' . $e->getMessage());
                }
            }

            // If we don't have enough real flights, fill with fallback data
            while (count($flights) < 6) {
                $flights[] = $this->getFallbackFlight(count($flights) + 1);
            }

            return array_slice($flights, 0, 6);
        });
    }

    /**
     * Get the cheapest offer from Duffel API results
     */
    private function getCheapestOffer($offers)
    {
        if (empty($offers)) {
            return null;
        }

        // Sort offers by total amount
        usort($offers, function($a, $b) {
            return floatval($a['total_amount'] ?? 0) <=> floatval($b['total_amount'] ?? 0);
        });

        return $offers[0] ?? null;
    }

    /**
     * Format Duffel flight offer for trending flights display
     */
    private function formatTrendingFlight($offer, $route, $index = 0, $usedImages = [])
    {
        if (!$offer) {
            return null;
        }

        $firstSlice = $offer['slices'][0] ?? [];
        $lastSlice = end($offer['slices']) ?: $firstSlice;
        $firstSegment = $firstSlice['segments'][0] ?? [];
        $lastSegment = $lastSlice['segments'][count($lastSlice['segments'] ?? []) - 1] ?? [];

        // Get airport names
        $originAirport = \App\Models\Airport::where('iata', $route['origin'])->first();
        $destinationAirport = \App\Models\Airport::where('iata', $route['destination'])->first();

        return [
            'id' => $offer['id'] ?? uniqid(),
            'flight_number' => $firstSegment['operating_carrier']['iata_code'] ?? 'XX' . rand(100, 999),
            'airline' => $firstSegment['operating_carrier']['name'] ?? 'Unknown Airline',
            'airline_logo' => $offer['owner']['logo_symbol_url'] ?? null,
            'departure_city' => $originAirport ? $originAirport->city : $route['origin'],
            'departure_code' => $route['origin'],
            'arrival_city' => $destinationAirport ? $destinationAirport->city : $route['destination'],
            'arrival_code' => $route['destination'],
            'price' => floatval($offer['total_amount'] ?? 0),
            'rating' => number_format(mt_rand(35, 50) / 10, 1),
            'seats_left' => rand(5, 50),
            'stops' => count($firstSlice['segments'] ?? []) - 1,
            'duration' => $this->formatDuration($firstSlice['duration'] ?? null),
            'departure_date' => now()->addDays(7)->format('M d, Y'),
            'return_date' => now()->addDays(14)->format('M d, Y'),
            'image' => $this->getUniqueAviationImage($index, $usedImages),
        ];
    }

    /**
     * Get the cheapest Amadeus flight
     */
    private function getCheapestAmadeusFlight($flights)
    {
        if (empty($flights)) {
            return null;
        }

        // Sort flights by price
        usort($flights, function($a, $b) {
            return floatval($a['price']['total'] ?? 0) <=> floatval($b['price']['total'] ?? 0);
        });

        return $flights[0] ?? null;
    }

    /**
     * Format Amadeus flight for trending flights display
     */
    private function formatTrendingAmadeusFlight($flight, $route, $index = 0, $usedImages = [])
    {
        if (!$flight) {
            return null;
        }

        $firstItinerary = $flight['itineraries'][0] ?? [];
        $firstSegment = $firstItinerary['segments'][0] ?? [];
        $lastSegment = $firstItinerary['segments'][count($firstItinerary['segments'] ?? []) - 1] ?? [];

        // Get airport names
        $originAirport = \App\Models\Airport::where('iata', $route['origin'])->first();
        $destinationAirport = \App\Models\Airport::where('iata', $route['destination'])->first();

        return [
            'id' => $flight['id'] ?? uniqid(),
            'flight_number' => $firstSegment['carrierCode'] ?? 'XX' . rand(100, 999),
            'airline' => $firstSegment['operating_carrierCode'] ?? 'Unknown Airline',
            'departure_city' => $originAirport ? $originAirport->city : $route['origin'],
            'departure_code' => $route['origin'],
            'arrival_city' => $destinationAirport ? $destinationAirport->city : $route['destination'],
            'arrival_code' => $route['destination'],
            'price' => floatval($flight['price']['total'] ?? 0),
            'rating' => number_format(mt_rand(35, 50) / 10, 1),
            'seats_left' => rand(5, 50),
            'stops' => count($firstItinerary['segments'] ?? []) - 1,
            'duration' => $this->formatDuration($firstItinerary['duration'] ?? null),
            'departure_date' => now()->addDays(7)->format('M d, Y'),
            'return_date' => now()->addDays(14)->format('M d, Y'),
            'image' => $this->getUniqueAviationImage($index, $usedImages),
        ];
    }

    /**
     * Get fallback flight data when API fails
     */
    private function getFallbackFlight($id)
    {
        static $fallbackUsedImages = [];
        
        $airports = \App\Models\Airport::where('is_active', true)->inRandomOrder()->limit(2)->get();
        $departure = $airports->first();
        $arrival = $airports->last();

        $airlines = ['Indigo', 'Air India', 'Emirates', 'Qatar Airways', 'British Airways', 'Lufthansa', 'Delta', 'United Airlines'];
        
        // Get unique aviation image for this fallback flight
        $image = $this->getUniqueAviationImage($id - 1, $fallbackUsedImages);
        $fallbackUsedImages[] = $image;

        return [
            'id' => $id,
            'flight_number' => strtoupper(substr($airlines[array_rand($airlines)], 0, 3)) . rand(100, 999),
            'airline' => $airlines[array_rand($airlines)],
            'departure_city' => $departure ? $departure->city : 'Unknown',
            'departure_code' => $departure ? $departure->iata : 'XXX',
            'arrival_city' => $arrival ? $arrival->city : 'Unknown',
            'arrival_code' => $arrival ? $arrival->iata : 'XXX',
            'price' => rand(200, 1500),
            'rating' => number_format(mt_rand(35, 50) / 10, 1),
            'seats_left' => rand(5, 50),
            'stops' => rand(0, 2),
            'duration' => rand(3, 24) . 'h ' . rand(0, 59) . 'm',
            'departure_date' => now()->addDays(rand(1, 30))->format('M d, Y'),
            'return_date' => now()->addDays(rand(31, 60))->format('M d, Y'),
            'image' => $image,
        ];
    }

    /**
     * Get unique aviation-themed image for flights
     * Uses beautiful airplane, airport, and sky images
     */
    private function getUniqueAviationImage($index, $usedImages = [])
    {
        // Curated aviation-themed images - airplanes, airports, sky views
        $aviationImages = [
            // Airplanes in flight
            'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=800&q=80', // Airplane wing sunset
            'https://images.unsplash.com/photo-1464037866556-6812c9d1c72e?w=800&q=80', // Airplane in clouds
            'https://images.unsplash.com/photo-1569629743817-70d8db6c323b?w=800&q=80', // Airplane taking off
            'https://images.unsplash.com/photo-1556388158-158ea5ccacbd?w=800&q=80', // Airplane silhouette
            'https://images.unsplash.com/photo-1529074963764-98f45c47344b?w=800&q=80', // Plane window view
            'https://images.unsplash.com/photo-1570710891163-6d3b5c47248b?w=800&q=80', // Airplane on runway
            // Airport scenes
            'https://images.unsplash.com/photo-1583418855528-9de2d9b44903?w=800&q=80', // Modern airport terminal
            'https://images.unsplash.com/photo-1540339832862-474599807836?w=800&q=80', // Airport at dusk
            'https://images.unsplash.com/photo-1606768666853-403c90a981ad?w=800&q=80', // Airport lounge
            'https://images.unsplash.com/photo-1517400508447-f8dd518b86db?w=800&q=80', // Airport terminal interior
            // Sky and clouds
            'https://images.unsplash.com/photo-1534088568595-a066f410bcda?w=800&q=80', // Golden hour sky
            'https://images.unsplash.com/photo-1500835556837-99ac94a94552?w=800&q=80', // Travel/passport aesthetic
        ];

        // Find unused image starting from the index
        foreach ($aviationImages as $i => $image) {
            $offsetIndex = ($index + $i) % count($aviationImages);
            $candidateImage = $aviationImages[$offsetIndex];
            if (!in_array($candidateImage, $usedImages)) {
                return $candidateImage;
            }
        }

        // Fallback: return based on index
        return $aviationImages[$index % count($aviationImages)];
    }

    /**
     * Format duration string
     */
    private function formatDuration($duration)
    {
        if (!$duration) {
            return rand(3, 24) . 'h ' . rand(0, 59) . 'm';
        }

        // Parse ISO 8601 duration (e.g., PT8H35M)
        if (preg_match('/PT(?:(\d+)H)?(?:(\d+)M)?/', $duration, $matches)) {
            $hours = $matches[1] ?? 0;
            $minutes = $matches[2] ?? 0;
            return $hours . 'h ' . $minutes . 'm';
        }

        return $duration;
    }

    /**
     * Get trending hotels for homepage
     */
    public function getTrendingHotels()
    {
        return Cache::remember('trending_hotels_v3', 3600, function () {
            $hotels = [];

            // Get hotel cities - take exactly 6 distinct cities to avoid duplicates
            $cities = \App\Models\HotelCityCode::where('is_active', true)
                ->inRandomOrder()
                ->limit(6)
                ->get();

            $hotelNames = [
                'Grand Plaza Hotel', 'Luxury Resort & Spa', 'City Center Inn', 'Beachfront Paradise',
                'Mountain View Lodge', 'Historic Boutique Hotel', 'Modern Business Hotel', 'Garden Resort'
            ];
            
            // Shuffle hotel names to avoid duplicates
            shuffle($hotelNames);

            $facilities = ['wifi', 'parking', 'pool', 'gym', 'spa', 'restaurant'];
            
            // Track used images to ensure uniqueness
            $usedImages = [];

            foreach ($cities as $i => $city) {
                if ($i >= 6) break;
                
                // Try Google Places API first for real hotel images
                $hotelImageUrl = $this->getGooglePlacesHotelImage(
                    $hotelNames[$i % count($hotelNames)], 
                    $city->city_name, 
                    $city->country,
                    'trending_hotel_' . $city->city_code . '_' . $i
                );
                
                // Fallback to curated images if Google Places fails
                if (!$hotelImageUrl) {
                    $hotelImageUrl = $this->getUniqueHotelImage($city->city_name, $city->country, $i, $usedImages);
                }
                
                $usedImages[] = $hotelImageUrl;
                
                // Try to get real hotel prices from Amadeus API
                // Pass full location (city + country) for regional price fallback matching
                $fullLocation = $city->city_name . ', ' . $city->country;
                $realPriceData = $this->getRealHotelPrice($city->city_code, $fullLocation);

                $hotels[] = [
                    'id' => $i + 1,
                    'name' => $realPriceData['hotel_name'] ?? $hotelNames[$i % count($hotelNames)],
                    'description' => 'Experience luxury and comfort at this premier hotel offering exceptional service and modern amenities in the heart of the city.',
                    'location' => $city->city_name . ', ' . $city->country,
                    'city_code' => $city->city_code, // Include city code for search
                    'city_name' => $city->city_name, // Include city name for display
                    'rating' => $realPriceData['rating'] ?? number_format(mt_rand(35, 50) / 10, 1),
                    'reviews' => rand(50, 500),
                    'price' => $realPriceData['price'] ?? null,
                    'price_from' => true, // Indicates this is a "from" price
                    'currency' => $realPriceData['currency'] ?? 'USD',
                    'amenities' => array_slice($facilities, 0, rand(4, 8)),
                    'stars' => $realPriceData['stars'] ?? rand(3, 5),
                    'distance_from_center' => rand(5, 25) . ' km from city center',
                    'checkin_time' => '2:00 PM',
                    'checkout_time' => '11:00 AM',
                    'images' => [$hotelImageUrl], // Must be an array for the view template
                    'image' => $hotelImageUrl,    // Also provide single image fallback
                    'host' => 'Hotel Manager',
                ];
            }

            return $hotels;
        });
    }

    /**
     * Get real hotel price from Amadeus API for a city
     * Returns the lowest price found for hotels in that city
     */
    private function getRealHotelPrice($cityCode, $cityName)
    {
        $cacheKey = 'real_hotel_price_' . $cityCode;
        
        // Check cache first (cache for 6 hours since prices change)
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $amadeusService = app(\App\Services\AmadeusHotelService::class);
            
            // Search for hotels with dates 7 days from now
            $checkin = now()->addDays(7)->format('Y-m-d');
            $checkout = now()->addDays(8)->format('Y-m-d');
            
            $result = $amadeusService->searchHotels([
                'cityCode' => $cityCode,
                'destination' => $cityName, // Add destination to filter database results
                'checkInDate' => $checkin,
                'checkOutDate' => $checkout,
                'adults' => 1,
                'rooms' => 1,
            ]);

            $hotels = $result['hotels'] ?? $result['data'] ?? [];
            
            if (!empty($hotels)) {
                // Only consider API results for "From" prices, skip database results
                // to ensure we're showing real market prices
                $apiHotels = array_filter($hotels, function($hotel) {
                    $source = $hotel['source'] ?? 'api';
                    return $source === 'api';
                });
                
                // If no API hotels, fall back to all hotels
                if (empty($apiHotels)) {
                    $apiHotels = $hotels;
                }
                
                // Find the lowest price among hotels
                $lowestPrice = null;
                $hotelWithLowestPrice = null;
                
                foreach ($apiHotels as $hotel) {
                    $price = $hotel['price_per_night'] ?? $hotel['price'] ?? null;
                    if ($price && (!$lowestPrice || $price < $lowestPrice)) {
                        $lowestPrice = $price;
                        $hotelWithLowestPrice = $hotel;
                    }
                }
                
                if ($lowestPrice && $hotelWithLowestPrice) {
                    $priceData = [
                        'price' => round($lowestPrice),
                        'currency' => $hotelWithLowestPrice['currency'] ?? 'USD',
                        'hotel_name' => $hotelWithLowestPrice['name'] ?? null,
                        'rating' => $hotelWithLowestPrice['rating'] ?? null,
                        'stars' => $hotelWithLowestPrice['star_rating'] ?? null,
                    ];
                    
                    // Cache for 6 hours
                    Cache::put($cacheKey, $priceData, 3600 * 6);
                    
                    \Log::info('Real hotel price fetched', [
                        'city' => $cityName,
                        'price' => $lowestPrice,
                        'source' => $hotelWithLowestPrice['source'] ?? 'unknown'
                    ]);
                    
                    return $priceData;
                }
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to fetch real hotel price: ' . $e->getMessage(), [
                'city_code' => $cityCode
            ]);
        }

        // Fallback: Return estimated regional price when API fails
        // These are realistic starting prices based on typical hotel rates in each region
        $regionalPrices = $this->getRegionalHotelPrice($cityName);
        if ($regionalPrices) {
            \Log::info('Using regional price estimate', [
                'city' => $cityName,
                'price' => $regionalPrices['price']
            ]);
            
            // Cache regional price for 1 hour (shorter since it's an estimate)
            Cache::put($cacheKey, $regionalPrices, 3600);
            return $regionalPrices;
        }

        // Return null data if all else fails - view will handle gracefully
        return [
            'price' => null,
            'currency' => 'USD',
            'hotel_name' => null,
            'rating' => null,
            'stars' => null,
        ];
    }

    /**
     * Get estimated regional hotel prices when API is unavailable
     * These are realistic "from" prices based on typical 3-star hotel rates
     */
    private function getRegionalHotelPrice($cityName)
    {
        // Regional pricing based on typical 3-star hotel starting rates
        $regionalPrices = [
            // Africa
            'Nairobi' => 65, 'Cairo' => 45, 'Johannesburg' => 55, 'Cape Town' => 70,
            'Lagos' => 50, 'Dar es Salaam' => 55, 'Casablanca' => 60, 'Marrakech' => 75,
            'Addis Ababa' => 45, 'Kigali' => 60, 'Accra' => 65, 'Mombasa' => 50,
            'Tunis' => 50, 'Algiers' => 55, 'Dakar' => 60, 'Kampala' => 55,
            
            // Europe
            'London' => 120, 'Paris' => 130, 'Amsterdam' => 110, 'Barcelona' => 95,
            'Rome' => 100, 'Berlin' => 85, 'Madrid' => 90, 'Vienna' => 95,
            'Prague' => 70, 'Lisbon' => 85, 'Dublin' => 110, 'Edinburgh' => 100,
            'Munich' => 100, 'Frankfurt' => 95, 'Milan' => 110, 'Zurich' => 180,
            'Geneva' => 170, 'Brussels' => 95, 'Copenhagen' => 140, 'Stockholm' => 130,
            'Oslo' => 150, 'Helsinki' => 120, 'Warsaw' => 65, 'Budapest' => 60,
            'Athens' => 80, 'Nice' => 120, 'Lyon' => 90, 'Marseille' => 85,
            
            // North America
            'New York' => 180, 'Los Angeles' => 150, 'Chicago' => 120, 'Miami' => 140,
            'San Francisco' => 170, 'Toronto' => 130, 'Vancouver' => 140, 'Montreal' => 110,
            'Boston' => 160, 'Washington' => 150, 'Seattle' => 140, 'Denver' => 120,
            'Las Vegas' => 90, 'Phoenix' => 100, 'Atlanta' => 110, 'Dallas' => 100,
            'Houston' => 95, 'Orlando' => 120, 'San Diego' => 130, 'Austin' => 110,
            'Nashville' => 120, 'New Orleans' => 130, 'Philadelphia' => 140, 'Detroit' => 90,
            
            // Asia
            'Tokyo' => 120, 'Singapore' => 140, 'Hong Kong' => 130, 'Bangkok' => 50,
            'Kuala Lumpur' => 55, 'Delhi' => 45, 'Mumbai' => 60, 'Bali' => 70,
            'Seoul' => 90, 'Taipei' => 80, 'Manila' => 50, 'Ho Chi Minh City' => 45,
            'Jakarta' => 55, 'Phuket' => 65, 'Hanoi' => 40, 'Osaka' => 100,
            'Kyoto' => 110, 'Beijing' => 80, 'Shanghai' => 90, 'Chengdu' => 60,
            'Colombo' => 50, 'Kathmandu' => 40, 'Dhaka' => 45, 'Yangon' => 50,
            
            // Middle East
            'Dubai' => 150, 'Abu Dhabi' => 140, 'Doha' => 130, 'Tel Aviv' => 160,
            'Istanbul' => 70, 'Amman' => 65, 'Riyadh' => 100, 'Muscat' => 90,
            'Jeddah' => 90, 'Kuwait City' => 100, 'Bahrain' => 95, 'Beirut' => 80,
            
            // South America
            'Buenos Aires' => 65, 'Rio de Janeiro' => 80, 'São Paulo' => 75, 'Lima' => 60,
            'Bogotá' => 55, 'Santiago' => 70, 'Cartagena' => 85, 'Medellín' => 50,
            'Montevideo' => 70, 'Quito' => 55, 'Cusco' => 65, 'La Paz' => 45,
            
            // Oceania
            'Sydney' => 140, 'Melbourne' => 130, 'Auckland' => 120, 'Brisbane' => 110,
            'Perth' => 120, 'Wellington' => 110, 'Fiji' => 150, 'Queenstown' => 180,
            'Gold Coast' => 120, 'Cairns' => 130, 'Adelaide' => 100, 'Christchurch' => 100,
            
            // Caribbean/Mexico
            'Cancun' => 110, 'Mexico City' => 70, 'Jamaica' => 130, 'Bahamas' => 180,
            'Punta Cana' => 140, 'Havana' => 80, 'San Juan' => 150, 'Aruba' => 160,
            'Barbados' => 150, 'St. Lucia' => 160, 'Curaçao' => 120, 'Cayman Islands' => 200,
        ];

        // Try to find exact match first
        foreach ($regionalPrices as $city => $price) {
            if (stripos($cityName, $city) !== false) {
                return [
                    'price' => $price,
                    'currency' => 'USD',
                    'hotel_name' => null,
                    'rating' => null,
                    'stars' => null,
                    'is_estimate' => true,
                ];
            }
        }

        // Fallback: Regional default prices by common country patterns
        $countryDefaults = [
            // Africa default
            'Kenya' => 60, 'Tanzania' => 55, 'South Africa' => 65, 'Morocco' => 65,
            'Egypt' => 50, 'Nigeria' => 55, 'Ghana' => 60, 'Ethiopia' => 45,
            'Botswana' => 80, 'Namibia' => 85, 'Zimbabwe' => 55, 'Zambia' => 60,
            'Uganda' => 50, 'Rwanda' => 60, 'Senegal' => 55, 'Ivory Coast' => 55,
            
            // Europe default
            'United Kingdom' => 110, 'France' => 100, 'Germany' => 90, 'Italy' => 95,
            'Spain' => 85, 'Portugal' => 80, 'Netherlands' => 100, 'Belgium' => 90,
            'Switzerland' => 160, 'Austria' => 90, 'Czech Republic' => 65, 'Poland' => 60,
            'Greece' => 75, 'Ireland' => 100, 'Sweden' => 120, 'Norway' => 140,
            
            // Americas default
            'United States' => 120, 'Canada' => 120, 'Mexico' => 70, 'Brazil' => 75,
            'Argentina' => 65, 'Colombia' => 55, 'Peru' => 60, 'Chile' => 70,
            
            // Asia default
            'Japan' => 110, 'China' => 70, 'India' => 50, 'Thailand' => 55,
            'Vietnam' => 45, 'Indonesia' => 60, 'Malaysia' => 55, 'Philippines' => 50,
            'South Korea' => 85, 'Taiwan' => 75, 'Sri Lanka' => 50, 'Nepal' => 40,
            
            // Middle East default
            'UAE' => 140, 'Saudi Arabia' => 95, 'Qatar' => 120, 'Israel' => 150,
            'Turkey' => 65, 'Jordan' => 65, 'Oman' => 85, 'Bahrain' => 90,
            
            // Oceania default
            'Australia' => 130, 'New Zealand' => 110, 'Fiji' => 140,
        ];

        foreach ($countryDefaults as $country => $price) {
            if (stripos($cityName, $country) !== false) {
                return [
                    'price' => $price,
                    'currency' => 'USD',
                    'hotel_name' => null,
                    'rating' => null,
                    'stars' => null,
                    'is_estimate' => true,
                ];
            }
        }

        // Ultimate fallback: Global average
        return [
            'price' => 85,
            'currency' => 'USD',
            'hotel_name' => null,
            'rating' => null,
            'stars' => null,
            'is_estimate' => true,
        ];
    }

    /**
     * Fetch hotel image from Google Places API
     * Returns actual hotel photo for a city
     */
    private function getGooglePlacesHotelImage($hotelName, $cityName, $country, $cacheKey = null)
    {
        $apiKey = config('services.google.places.api_key');
        
        if (!$apiKey) {
            \Log::debug('Google Places API key not configured for trending hotels');
            return null;
        }

        // Create a unique cache key
        $cacheKey = $cacheKey ?? 'google_places_trending_' . md5($hotelName . '_' . $cityName);
        
        // Check cache first (cache for 7 days since hotel photos don't change often)
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            // Search for hotels in the city
            $searchQuery = "luxury hotel $cityName $country";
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
                \Log::warning('Google Places Text Search failed for trending hotels', [
                    'status' => $searchResponse->status(),
                    'query' => $searchQuery
                ]);
                return null;
            }

            $searchData = $searchResponse->json();
            
            if (empty($searchData['results'])) {
                \Log::debug('No Google Places results found for trending hotels', ['query' => $searchQuery]);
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
            
            \Log::info('Google Places image fetched for trending hotel', [
                'city' => $cityName,
                'place_name' => $place['name'] ?? 'Unknown'
            ]);

            return $photoUrl;

        } catch (\Exception $e) {
            \Log::error('Google Places API error for trending hotels: ' . $e->getMessage(), [
                'city' => $cityName
            ]);
        }

        return null;
    }

    /**
     * Get trending tours for homepage
     */
    public function getTrendingTours()
    {
        return Cache::remember('trending_tours', 1800, function () {
            // Use fallback tours to avoid slow API calls during page load
            // Viator tour data can be fetched via background job if needed
            $tourData = [
                ['name' => 'Rainbow Mountain Valley', 'category' => 'Adventure Tour', 'location' => 'Peru'],
                ['name' => 'Ancient City Exploration', 'category' => 'Cultural Tour', 'location' => 'Egypt'],
                ['name' => 'Wildlife Safari Adventure', 'category' => 'Nature Tour', 'location' => 'Kenya'],
                ['name' => 'Cultural Heritage Tour', 'category' => 'City Tour', 'location' => 'Japan'],
                ['name' => 'Beach Paradise Getaway', 'category' => 'Beach Tour', 'location' => 'Maldives'],
                ['name' => 'Mountain Hiking Expedition', 'category' => 'Mountain Tour', 'location' => 'Nepal']
            ];

            $tours = [];

            foreach ($tourData as $i => $tour) {
                // Get unique tour images for each tour
                $tourImages = $this->getUniqueTourImages($i);
                $duration = rand(1, 7);
                
                $tours[] = [
                    'id' => 1000 + $i,
                    'title' => $tour['name'],
                    'description' => 'Discover the beauty and culture of this amazing destination with our expertly crafted tour experience.',
                    'category' => $tour['category'],
                    'rating' => number_format(mt_rand(35, 50) / 10, 1),
                    'review_count' => rand(10, 200),
                    'price' => rand(100, 1000),
                    'original_price' => rand(150, 1300),
                    'duration' => $duration . ' Day' . ($duration > 1 ? 's' : ''),
                    'guests' => rand(8, 20),
                    'location' => $tour['location'],
                    'highlights' => ['Professional guides', 'Cultural immersion', 'Local cuisine', 'Photo opportunities'],
                    'languages' => ['English', 'Spanish'],
                    'images' => $tourImages,
                    'agent_image' => asset('build/img/users/user-0' . (($i % 9) + 1) . '.jpg'),
                ];
            }

            return $tours;
        });
    }

    /**
     * Get flight image - uses curated Unsplash images for flight destinations
     */
    private function getFlightImage($from, $to)
    {
        // Curated flight/travel images for popular routes
        $curatedFlightImages = [
            'JFK' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?w=800&q=80',
            'LHR' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=800&q=80',
            'CDG' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=800&q=80',
            'DXB' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800&q=80',
            'NBO' => 'https://images.unsplash.com/photo-1611348524140-53c9a25263d6?w=800&q=80',
            'SIN' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?w=800&q=80',
            'HND' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800&q=80',
            'SYD' => 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?w=800&q=80',
            'JNB' => 'https://images.unsplash.com/photo-1577948000111-9c970dfe3743?w=800&q=80',
            'AMS' => 'https://images.unsplash.com/photo-1534351590666-13e3e96b5017?w=800&q=80',
            'FRA' => 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=800&q=80',
            'BKK' => 'https://images.unsplash.com/photo-1508009603885-50cf7c8dd0d5?w=800&q=80',
            'LAX' => 'https://images.unsplash.com/photo-1534190760961-74e8c1c5c3da?w=800&q=80',
        ];

        // Try to get image for destination airport
        if (isset($curatedFlightImages[$to])) {
            return $curatedFlightImages[$to];
        }

        // Generic flight/travel images - always works
        $genericFlightImages = [
            'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=800&q=80',
            'https://images.unsplash.com/photo-1464037866556-6812c9d1c72e?w=800&q=80',
            'https://images.unsplash.com/photo-1488085061387-422e29b40080?w=800&q=80',
            'https://images.unsplash.com/photo-1529074963764-98f45c47344b?w=800&q=80',
            'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80',
            'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=800&q=80',
        ];

        // Use consistent image based on route
        $hash = crc32($from . $to);
        $index = abs($hash) % count($genericFlightImages);
        return $genericFlightImages[$index];
    }

    /**
     * Get hotel image - uses curated Unsplash images for hotels
     */
    private function getHotelImage($city, $country)
    {
        // Curated hotel images for popular cities
        $curatedHotelImages = [
            'Nairobi' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800&q=80',
            'Mombasa' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=800&q=80',
            'Cairo' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80',
            'Cape Town' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=800&q=80',
            'Johannesburg' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800&q=80',
            'Lagos' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=800&q=80',
            'Dubai' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
            'London' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80',
            'Paris' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80',
            'New York' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=800&q=80',
            'Tokyo' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&q=80',
            'Singapore' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800&q=80',
            'Bangkok' => 'https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=800&q=80',
            'Bali' => 'https://images.unsplash.com/photo-1570213489059-0aac6626cade?w=800&q=80',
            'Maldives' => 'https://images.unsplash.com/photo-1439066615861-d1af74d74000?w=800&q=80',
            'Zanzibar' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=800&q=80',
            'Mauritius' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=800&q=80',
            'Seychelles' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=800&q=80',
        ];

        // Check for curated image
        if (isset($curatedHotelImages[$city])) {
            return $curatedHotelImages[$city];
        }

        // Generic hotel images array - always works
        $genericHotelImages = [
            'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800&q=80',
            'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=800&q=80',
            'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=800&q=80',
            'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=800&q=80',
            'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=800&q=80',
            'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=800&q=80',
        ];

        // Use consistent image based on city name hash
        $hash = crc32($city . ($country ?? ''));
        $index = abs($hash) % count($genericHotelImages);
        return $genericHotelImages[$index];
    }

    /**
     * Get unique hotel image - ensures each hotel gets a different image
     */
    private function getUniqueHotelImage($city, $country, $index, $usedImages = [])
    {
        // Expanded curated hotel images for variety (18 unique images)
        $allHotelImages = [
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
            // Beach/Tropical style
            'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=800&q=80',
            'https://images.unsplash.com/photo-1439066615861-d1af74d74000?w=800&q=80',
            'https://images.unsplash.com/photo-1570213489059-0aac6626cade?w=800&q=80',
            // City/Urban style
            'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&q=80',
            'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80',
            'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800&q=80',
            // Boutique style
            'https://images.unsplash.com/photo-1522798514-97ceb8c4f1c8?w=800&q=80',
            'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=800&q=80',
            'https://images.unsplash.com/photo-1551016043-0c8a42f27315?w=800&q=80',
        ];

        // Use index directly to ensure unique image for each hotel
        $selectedImage = $allHotelImages[$index % count($allHotelImages)];
        
        // If this image was already used, find next available
        $attempts = 0;
        while (in_array($selectedImage, $usedImages) && $attempts < count($allHotelImages)) {
            $selectedImage = $allHotelImages[($index + $attempts + 1) % count($allHotelImages)];
            $attempts++;
        }

        return $selectedImage;
    }

    /**
     * Get unique tour images - returns 3 unique images for a tour based on its index
     */
    private function getUniqueTourImages($tourIndex)
    {
        // Expanded curated tour images organized by category (30 unique images)
        $tourImageSets = [
            // Adventure/Mountain (tour 0)
            [
                'https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=800&q=80',
                'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=800&q=80',
                'https://images.unsplash.com/photo-1454496522488-7a8e488e8606?w=800&q=80',
            ],
            // Cultural/Historical (tour 1)
            [
                'https://images.unsplash.com/photo-1539650116574-8efeb43e2750?w=800&q=80',
                'https://images.unsplash.com/photo-1568322445389-f64ac2515020?w=800&q=80',
                'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=800&q=80',
            ],
            // Safari/Wildlife (tour 2)
            [
                'https://images.unsplash.com/photo-1547970810-dc1eac37d174?w=800&q=80',
                'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800&q=80',
                'https://images.unsplash.com/photo-1534177616064-ef6d6e7fe6c9?w=800&q=80',
            ],
            // City/Urban (tour 3)
            [
                'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=800&q=80',
                'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?w=800&q=80',
                'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=800&q=80',
            ],
            // Beach/Island (tour 4)
            [
                'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80',
                'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=800&q=80',
                'https://images.unsplash.com/photo-1559827291-72ee739d0d9a?w=800&q=80',
            ],
            // Nature/Trekking (tour 5)
            [
                'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&q=80',
                'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=800&q=80',
                'https://images.unsplash.com/photo-1503220317375-aaad61436b1b?w=800&q=80',
            ],
        ];

        return $tourImageSets[$tourIndex % count($tourImageSets)];
    }

    /**
     * Get tour image - uses curated Unsplash images for tours
     */
    private function getTourImage()
    {
        // Curated tour/adventure images - always works
        $tourImages = [
            'https://images.unsplash.com/photo-1547970810-dc1eac37d174?w=800&q=80', // Safari
            'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=800&q=80', // Nature
            'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=800&q=80', // Lake
            'https://images.unsplash.com/photo-1503220317375-aaad61436b1b?w=800&q=80', // Adventure
            'https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=800&q=80', // Mountain
            'https://images.unsplash.com/photo-1530789253388-582c481c54b0?w=800&q=80', // Travel
            'https://images.unsplash.com/photo-1517760444937-f6397edcbbcd?w=800&q=80', // Culture
            'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?w=800&q=80', // Camping
        ];

        return $tourImages[array_rand($tourImages)];
    }

    /**
     * Get popular airports for flight search dropdowns
     */
    private function getPopularAirports()
    {
        return Cache::remember('popular_airports', 1800, function () {
            // Get popular airports from database - airports marked as popular
            $airports = \App\Models\Airport::where('is_active', true)
                ->where('is_popular', true)
                ->orderBy('name')
                ->limit(20)
                ->get();

            // If no popular airports in database, return fallback airports
            if ($airports->isEmpty()) {
                $fallbackAirports = [
                    (object)['iata' => 'LHR', 'city' => 'London', 'country' => 'United Kingdom', 'name' => 'Heathrow Airport', 'is_popular' => true],
                    (object)['iata' => 'JFK', 'city' => 'New York', 'country' => 'United States', 'name' => 'John F. Kennedy International Airport', 'is_popular' => true],
                    (object)['iata' => 'CDG', 'city' => 'Paris', 'country' => 'France', 'name' => 'Charles de Gaulle Airport', 'is_popular' => true],
                    (object)['iata' => 'DXB', 'city' => 'Dubai', 'country' => 'United Arab Emirates', 'name' => 'Dubai International Airport', 'is_popular' => true],
                    (object)['iata' => 'NBO', 'city' => 'Nairobi', 'country' => 'Kenya', 'name' => 'Jomo Kenyatta International Airport', 'is_popular' => true],
                    (object)['iata' => 'AMS', 'city' => 'Amsterdam', 'country' => 'Netherlands', 'name' => 'Amsterdam Schiphol Airport', 'is_popular' => true],
                    (object)['iata' => 'FRA', 'city' => 'Frankfurt', 'country' => 'Germany', 'name' => 'Frankfurt Airport', 'is_popular' => true],
                    (object)['iata' => 'SIN', 'city' => 'Singapore', 'country' => 'Singapore', 'name' => 'Singapore Changi Airport', 'is_popular' => true],
                    (object)['iata' => 'LAX', 'city' => 'Los Angeles', 'country' => 'United States', 'name' => 'Los Angeles International Airport', 'is_popular' => true],
                    (object)['iata' => 'HND', 'city' => 'Tokyo', 'country' => 'Japan', 'name' => 'Haneda Airport', 'is_popular' => true],
                    (object)['iata' => 'SYD', 'city' => 'Sydney', 'country' => 'Australia', 'name' => 'Sydney Airport', 'is_popular' => true],
                    (object)['iata' => 'HKG', 'city' => 'Hong Kong', 'country' => 'Hong Kong', 'name' => 'Hong Kong International Airport', 'is_popular' => true],
                    (object)['iata' => 'PEK', 'city' => 'Beijing', 'country' => 'China', 'name' => 'Beijing Capital International Airport', 'is_popular' => true],
                    (object)['iata' => 'MAD', 'city' => 'Madrid', 'country' => 'Spain', 'name' => 'Adolfo Suárez Madrid–Barajas Airport', 'is_popular' => true],
                    (object)['iata' => 'IST', 'city' => 'Istanbul', 'country' => 'Turkey', 'name' => 'Istanbul Airport', 'is_popular' => true],
                    (object)['iata' => 'GRU', 'city' => 'São Paulo', 'country' => 'Brazil', 'name' => 'São Paulo/Guarulhos International Airport', 'is_popular' => true],
                    (object)['iata' => 'MEX', 'city' => 'Mexico City', 'country' => 'Mexico', 'name' => 'Mexico City International Airport', 'is_popular' => true],
                    (object)['iata' => 'BKK', 'city' => 'Bangkok', 'country' => 'Thailand', 'name' => 'Suvarnabhumi Airport', 'is_popular' => true],
                    (object)['iata' => 'DEL', 'city' => 'Delhi', 'country' => 'India', 'name' => 'Indira Gandhi International Airport', 'is_popular' => true],
                ];

                return collect($fallbackAirports);
            }

            return $airports;
        });
    }

    /**
     * Get homepage statistics
     */
    public function getStatistics()
    {
        return Cache::remember('homepage_statistics', 3600, function () {
            // Use reasonable defaults to avoid slow API calls during page load
            // Actual counts can be refreshed via background job
            return [
                'destinations_worldwide' => 3000, // Viator has ~3000+ destinations
                'booking_completed' => \App\Models\Booking::where('status', 'completed')->count() ?: 150,
                'clients_globally' => \App\Models\User::count() ?: 500,
                'providers_registered' => \App\Models\Provider::where('is_active', true)->count() ?: 12,
            ];
        });
    }

    /**
     * Get user region based on geolocation or IP
     */
    private function getUserRegion(Request $request)
    {
        // Try to get region from request headers (if frontend sends it)
        $region = $request->header('X-User-Region');
        if ($region) {
            return strtolower($region);
        }

        // Try to get from session
        $region = session('user_region');
        if ($region) {
            return $region;
        }

        // Try to get from IP geolocation
        $ip = $request->ip();
        $region = $this->getRegionFromIP($ip);
        
        if ($region) {
            session(['user_region' => $region]);
            return $region;
        }

        // Default to global
        return 'global';
    }

    /**
     * Get region from IP address
     */
    private function getRegionFromIP($ip)
    {
        try {
            // Use a simple IP geolocation service
            $response = Http::get("http://ip-api.com/json/{$ip}");
            
            if ($response->successful()) {
                $data = $response->json();
                $country = $data['countryCode'] ?? '';
                
                // Map countries to regions
                if ($country === 'KE' || $country === 'TZ' || $country === 'UG' || $country === 'RW' || $country === 'BI') {
                    return 'kenya'; // Use 'kenya' as the main region for East Africa
                } elseif ($country === 'GB' || $country === 'US' || $country === 'FR' || $country === 'DE' || $country === 'NL') {
                    return 'global';
                }
            }
        } catch (\Exception $e) {
            \Log::warning('IP geolocation failed: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Get recommended destinations for the carousel
     */
    private function getRecommendedDestinations($userRegion)
    {
        return $this->destinationRecommendationService->getRecommendedDestinations($userRegion, 6);
    }
}
