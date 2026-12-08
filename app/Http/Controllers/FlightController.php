<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\Country;
use App\Models\Booking;
use App\Services\FlightApiService;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Mail\BookingConfirmation;

class FlightController extends Controller
{
    protected $flightApiService;
    protected $imageService;

    public function __construct(FlightApiService $flightApiService, ImageService $imageService)
    {
        $this->flightApiService = $flightApiService;
        $this->imageService = $imageService;
    }

    /**
     * Display the flight search form (index page)
     */
    public function index($theme = null)
    {
        $popularAirports = Airport::where('is_active', true)->get();

        // Determine which homepage theme to use
        $homepageTheme = $theme ?: \App\Models\Setting::getValue('homepage_theme', 'index');

        // Get dynamic featured destinations for the homepage
        $homeController = new \App\Http\Controllers\HomeController(
            new \App\Services\ViatorService(),
            new \App\Services\ImageService(),
            new \App\Services\FlightApiService()
        );
        $featuredDestinations = $homeController->getFeaturedDestinations();

        return view($homepageTheme, compact('popularAirports', 'featuredDestinations'));
    }

    /**
     * Search airports for autocomplete
     */
    public function searchAirports(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $airports = Airport::where('is_active', true)
            ->where(function($q) use ($query) {
                $q->where('city', 'LIKE', "%{$query}%")
                  ->orWhere('name', 'LIKE', "%{$query}%")
                  ->orWhere('iata', 'LIKE', "%{$query}%")
                  ->orWhere('country', 'LIKE', "%{$query}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'city', 'country', 'iata']);

        return response()->json($airports);
    }

    /**
     * Find nearest airport based on user's geolocation coordinates
     */
    public function nearestAirport(Request $request)
    {
        $latitude = $request->get('latitude');
        $longitude = $request->get('longitude');

        if (!$latitude || !$longitude) {
            return response()->json(['error' => 'Coordinates required'], 400);
        }

        // Get all active airports
        $airports = Airport::where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        if ($airports->isEmpty()) {
            return response()->json(['error' => 'No airports available'], 404);
        }

        // Calculate distance using Haversine formula
        $nearestAirport = null;
        $minDistance = PHP_INT_MAX;

        foreach ($airports as $airport) {
            $distance = $this->calculateDistance(
                $latitude,
                $longitude,
                $airport->latitude,
                $airport->longitude
            );

            if ($distance < $minDistance) {
                $minDistance = $distance;
                $nearestAirport = $airport;
            }
        }

        return response()->json([
            'airport' => $nearestAirport,
            'distance' => round($minDistance, 2)
        ]);
    }

    /**
     * Calculate distance between two coordinates using Haversine formula (in km)
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Earth's radius in kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        return $distance;
    }

    /**
     * Search for flights
     */
    public function search(Request $request)
    {
        $tripType = $request->get('trip_type', 'oneway');

        if ($tripType === 'multiway') {
            $request->validate([
                'multi_origin' => 'required|array|min:1',
                'multi_origin.*' => 'required|string|size:3',
                'multi_destination' => 'required|array|min:1',
                'multi_destination.*' => 'required|string|size:3',
                'multi_departure_date' => 'required|array|min:1',
                'multi_departure_date.*' => 'required|date|after_or_equal:today',
                'passengers' => 'required|integer|min:1|max:9',
                'cabin_class' => 'nullable|in:economy,premium_economy,business,first',
                'trip_type' => 'required|in:multiway',
                'view_type' => 'nullable|in:grid,list',
            ]);
        } else {
            $request->validate([
                'origin' => 'required|string|size:3',
                'destination' => 'required|string|size:3',
                'departure_date' => 'required|date|after_or_equal:today',
                'return_date' => 'nullable|date|after_or_equal:departure_date',
                'passengers' => 'required|integer|min:1|max:9',
                'adults' => 'nullable|integer|min:1|max:9',
                'children' => 'nullable|integer|min:0|max:9',
                'infants' => 'nullable|integer|min:0|max:9',
                'cabin_class' => 'nullable|in:economy,premium_economy,business,first',
                'trip_type' => 'nullable|in:oneway,roundtrip',
                'view_type' => 'nullable|in:grid,list',
            ]);
        }

        $viewType = $request->get('view_type', 'list'); // Default to list if not specified

        // Handle multiway separately
        if ($tripType === 'multiway') {
            $multiOrigins = $request->input('multi_origin', []);
            $multiDests = $request->input('multi_destination', []);
            $multiDates = $request->input('multi_departure_date', []);

            // Normalize legs into array of ['origin','destination','departure_date']
            $legs = [];
            $count = min(count($multiOrigins), count($multiDests), count($multiDates));
            for ($i = 0; $i < $count; $i++) {
                $legs[] = [
                    'origin' => strtoupper($multiOrigins[$i]),
                    'destination' => strtoupper($multiDests[$i]),
                    'departure_date' => $multiDates[$i]
                ];
            }

            if (empty($legs)) {
                return back()->withErrors(['error' => 'No valid multi-city legs provided']);
            }

            // Store pending legs (excluding the first which we'll search now)
            $firstLeg = array_shift($legs);
            session(['multiway.pending_legs' => $legs, 'multiway.selected_legs' => []]);

            // Build search params for the first leg
            $searchParams = [
                'origin' => $firstLeg['origin'],
                'destination' => $firstLeg['destination'],
                'departure_date' => $firstLeg['departure_date'],
                'passengers' => $request->input('passengers', 1),
                'cabin_class' => $request->input('cabin_class', 'economy'),
                'trip_type' => 'multiway'
            ];
            // Persist search params in session for subsequent legs
            session(['flight_search_params' => $searchParams]);
            // Set local flags for the view
            $isMultiway = true;
            $currentLeg = 1;
            $totalLegs = 1 + count(session('multiway.pending_legs'));
        } else {
            $searchParams = $request->only([
                'origin', 'destination', 'departure_date', 'return_date', 'passengers', 'adults', 'children', 'infants', 'cabin_class', 'trip_type'
            ]);

            // Set default values for traveler counts and cabin class
            $searchParams['cabin_class'] = $searchParams['cabin_class'] ?? 'economy';
            $searchParams['trip_type'] = $searchParams['trip_type'] ?? 'oneway';
            $searchParams['adults'] = isset($searchParams['adults']) ? intval($searchParams['adults']) : 1;
            $searchParams['children'] = isset($searchParams['children']) ? intval($searchParams['children']) : 0;
            $searchParams['infants'] = isset($searchParams['infants']) ? intval($searchParams['infants']) : 0;
            $searchParams['passengers'] = isset($searchParams['passengers']) ? intval($searchParams['passengers']) : ($searchParams['adults'] + $searchParams['children'] + $searchParams['infants']);

            $isMultiway = false;
            $currentLeg = null;
            $totalLegs = null;
        }

        // Dates are already in Y-m-d format from frontend
        $apiParams = $searchParams;

        // Fetch airport names for display
        $originAirport = Airport::where('iata', $searchParams['origin'])->first();
        $destinationAirport = Airport::where('iata', $searchParams['destination'])->first();

        if ($originAirport) {
            $searchParams['origin_city'] = $originAirport->city;
            $searchParams['origin_airport'] = $originAirport->name;
            $searchParams['origin_iata'] = $originAirport->iata;
        }
        if ($destinationAirport) {
            $searchParams['destination_city'] = $destinationAirport->city;
            $searchParams['destination_airport'] = $destinationAirport->name;
            $searchParams['destination_iata'] = $destinationAirport->iata;
        }

        try {
            \Log::info('Flight search API params:', $apiParams);
            $apiResults = $this->flightApiService->searchFlights($apiParams);
            \Log::info('Flight search API results:', $apiResults);

            // Flatten and normalize results from different providers into a single array
            $results = [];
            
            foreach ($apiResults as $provider => $providerResults) {
                if (!is_array($providerResults) || empty($providerResults)) {
                    continue;
                }

                // Handle Duffel API response format
                if ($provider === 'duffel' && isset($providerResults['data']['offers'])) {
                    foreach ($providerResults['data']['offers'] as $offer) {
                        $results[] = $this->formatDuffelFlight($offer, $provider);
                    }
                }
                // Handle Amadeus API response format
                elseif ($provider === 'amadeus' && isset($providerResults['data'])) {
                    foreach ($providerResults['data'] as $flight) {
                        $results[] = $this->formatAmadeusFlight($flight, $provider);
                    }
                }
            }

            // Sort results by price (low to high)
            usort($results, function($a, $b) {
                $priceA = floatval(str_replace(',', '', $a['price']));
                $priceB = floatval(str_replace(',', '', $b['price']));
                return $priceA <=> $priceB;
            });

            // Add dynamic images to each flight result
            foreach ($results as &$flight) {
                $flight['images'] = $this->getFlightImages($flight);
            }

            $searchParams['total_results'] = count($results);

            // Group airlines by code and count flights
            $airlines = [];
            $cabinClasses = [];
            $amenities = [];
            $mealPlans = [];

            foreach ($results as $flight) {
                $code = $flight['airline_code'];
                $name = $flight['airline_name'];
                if (!isset($airlines[$code])) {
                    // Use Duffel logo if available, otherwise fallback to static logo
                    $logo = $flight['airline_logo'] ?? $this->getAirlineLogo($code);
                    $airlines[$code] = [
                        'code' => $code,
                        'name' => $name,
                        'count' => 0,
                        'logo' => $logo
                    ];
                } elseif ($flight['airline_logo'] && !$airlines[$code]['logo']) {
                    // If we have a Duffel logo but the existing entry doesn't, update it
                    $airlines[$code]['logo'] = $flight['airline_logo'];
                }
                $airlines[$code]['count']++;

                // Collect unique cabin classes
                $cabinClass = $flight['cabin_class'] ?? 'economy';
                if (!in_array($cabinClass, $cabinClasses)) {
                    $cabinClasses[] = $cabinClass;
                }

                // Add some default amenities (since API doesn't provide this data)
                $amenities = ['Free Wifi', 'Charging Ports', 'Entertainment', 'Blankets & Pillows', 'Adjustable headrests', 'Complimentary meals', 'Privacy dividers'];

                // Add some default meal plans
                $mealPlans = ['All inclusive', 'Breakfast', 'Lunch', 'Dinner'];
            }

            // If this was a multiway initial search, set view flags
            if (isset($isMultiway) && $isMultiway) {
                // pass-through variables already set earlier
            }

            // Sort airlines by flight count (descending)
            uasort($airlines, function($a, $b) {
                return $b['count'] <=> $a['count'];
            });
            // Take top airlines (limit to 6 for display)
            $airlines = array_slice($airlines, 0, 6);

            // Format cabin classes for display
            $cabinClassesFormatted = [];
            foreach ($cabinClasses as $class) {
                $cabinClassesFormatted[] = ucwords(str_replace('_', ' ', $class));
            }

            // Get popular airports for the search form
            $popularAirports = Airport::where('is_active', true)->get();

            // Store search results and params in session for switching between views
            session([
                'flight_search_results' => $results,
                'flight_search_params' => $searchParams,
                'flight_search_airlines' => $airlines,
                'flight_search_cabin_classes' => $cabinClassesFormatted,
                'flight_search_amenities' => $amenities,
                'flight_search_meal_plans' => $mealPlans,
            ]);

            // Initialize round trip state variables
            $isRoundTrip = ($searchParams['trip_type'] ?? 'oneway') === 'roundtrip' && !empty($searchParams['return_date']);
            $roundTripPhase = $isRoundTrip ? 'outbound' : null;
            $outboundFlight = null;
            
            // Clear any previous round trip session data when starting a new search
            if ($isRoundTrip) {
                session()->forget(['roundtrip.outbound_flight', 'roundtrip.return_flight', 'roundtrip.selection_phase']);
                session(['roundtrip.selection_phase' => 'outbound']);
            }

            // Return appropriate view based on view_type
            if ($viewType === 'grid') {
                return view('flight-grid', compact('results', 'searchParams', 'popularAirports', 'airlines', 'cabinClassesFormatted', 'amenities', 'mealPlans', 'isMultiway', 'currentLeg', 'totalLegs', 'isRoundTrip', 'roundTripPhase', 'outboundFlight'));
            } else {
                return view('flight-list', compact('results', 'searchParams', 'popularAirports', 'airlines', 'cabinClassesFormatted', 'amenities', 'mealPlans', 'isMultiway', 'currentLeg', 'totalLegs', 'isRoundTrip', 'roundTripPhase', 'outboundFlight'));
            }
        } catch (\Exception $e) {
            Log::error('Flight search error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Flight search failed. Please try again.']);
        }
    }

    /**
     * Format Duffel API flight offer to standard format
     */
    public function selectLeg(Request $request)
    {
        $request->validate([
            'provider' => 'required|string',
            'flightId' => 'required|string',
            'current_leg' => 'nullable|integer|min:1'
        ]);

        // Append selected flight to session
        $selected = [
            'provider' => $request->provider,
            'flightId' => $request->flightId,
            'selected_at' => now()->toDateTimeString()
        ];

        $selectedLegs = session('multiway.selected_legs', []);

        // Try to enrich the selected leg with details from the current session results
        $flightResults = session('flight_search_results', []);
        $foundFlight = null;
        foreach ($flightResults as $fr) {
            if ((isset($fr['id']) && $fr['id'] == $request->flightId) || (isset($fr['provider']) && $fr['provider'] == $request->provider && isset($fr['id']) && $fr['id'] == $request->flightId)) {
                $foundFlight = $fr;
                break;
            }
        }
        if ($foundFlight) {
            $selected['flight'] = $foundFlight;
        }

        $selectedLegs[] = $selected;
        session(['multiway.selected_legs' => $selectedLegs]);

        // Check for pending legs
        $pending = session('multiway.pending_legs', []);
        if (empty($pending)) {
            // All legs selected - redirect to shopping cart
            return redirect()->route('flights.multiway.cart');
        }

        // Pop next leg and perform search for it
        $nextLeg = array_shift($pending);
        session(['multiway.pending_legs' => $pending]);

        $apiParams = [
            'origin' => $nextLeg['origin'],
            'destination' => $nextLeg['destination'],
            'departure_date' => $nextLeg['departure_date'],
            'passengers' => session('flight_search_params.passengers', 1),
            'cabin_class' => session('flight_search_params.cabin_class', 'economy')
        ];

        // Perform search
        try {
            $apiResults = $this->flightApiService->searchFlights($apiParams);

            $results = [];
            foreach ($apiResults as $provider => $providerResults) {
                if (!is_array($providerResults) || empty($providerResults)) continue;
                if ($provider === 'duffel' && isset($providerResults['data']['offers'])) {
                    foreach ($providerResults['data']['offers'] as $offer) {
                        $results[] = $this->formatDuffelFlight($offer, $provider);
                    }
                } elseif ($provider === 'amadeus' && isset($providerResults['data'])) {
                    foreach ($providerResults['data'] as $flight) {
                        $results[] = $this->formatAmadeusFlight($flight, $provider);
                    }
                }
            }

            // other normalization same as search() - collect airlines, amenities etc
            $airlines = [];
            $cabinClasses = [];
            $amenities = [];
            $mealPlans = [];
            foreach ($results as $flight) {
                $code = $flight['airline_code'];
                $name = $flight['airline_name'];
                if (!isset($airlines[$code])) {
                    $airlines[$code] = ['code'=>$code,'name'=>$name,'count'=>0,'logo'=>$flight['airline_logo'] ?? $this->getAirlineLogo($code)];
                }
                $airlines[$code]['count']++;
                $cabinClass = $flight['cabin_class'] ?? 'economy';
                if (!in_array($cabinClass, $cabinClasses)) $cabinClasses[] = $cabinClass;
                $amenities = ['Free Wifi','Charging Ports','Entertainment'];
                $mealPlans = ['All inclusive','Breakfast','Lunch','Dinner'];
            }

            // Save results to session for the leg
            session(['flight_search_results' => $results]);

            // Prepare view params
            $isMultiway = true;
            $currentLeg = count(session('multiway.selected_legs')) + 1; // next leg index
            $totalLegs = $currentLeg + count($pending);

            $popularAirports = Airport::where('is_active', true)->get();
            $searchParams = $apiParams;

            // Format cabin classes for display (consistent with search())
            $cabinClassesFormatted = [];
            foreach ($cabinClasses as $class) {
                $cabinClassesFormatted[] = ucwords(str_replace('_', ' ', $class));
            }

            return view('flight-list', compact('results', 'searchParams', 'popularAirports', 'airlines', 'cabinClasses', 'cabinClassesFormatted', 'amenities', 'mealPlans', 'isMultiway', 'currentLeg', 'totalLegs'));
        } catch (\Exception $e) {
            Log::error('Multi-leg search error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to fetch flights for next leg.']);
        }
    }

    /**
     * Select outbound flight for round trip
     * Now searches for return flights SEPARATELY (one-way) instead of using combined round trip search
     */
    public function selectOutbound(Request $request)
    {
        $request->validate([
            'provider' => 'required|string',
            'flightId' => 'required|string',
        ]);

        // Get the flight from session results
        $flightResults = session('flight_search_results', []);
        $searchParams = session('flight_search_params', []);
        
        $selectedFlight = null;
        foreach ($flightResults as $flight) {
            if ($flight['id'] === $request->flightId && $flight['provider'] === $request->provider) {
                $selectedFlight = $flight;
                break;
            }
        }

        if (!$selectedFlight) {
            return back()->withErrors(['error' => 'Selected flight not found. Please try again.']);
        }

        // Store the selected outbound flight in session
        session([
            'roundtrip.outbound_flight' => $selectedFlight,
            'roundtrip.selection_phase' => 'return',
        ]);

        // Get the return date
        $returnDate = $searchParams['return_date'] ?? null;
        if (!$returnDate) {
            return back()->withErrors(['error' => 'Return date not found. Please search again.']);
        }

        // Search for return flights SEPARATELY (one-way from destination to origin)
        // This avoids the massive response sizes of combined round trip searches
        $returnSearchParams = [
            'origin' => $searchParams['destination'],
            'destination' => $searchParams['origin'],
            'departure_date' => $returnDate,
            'adults' => $searchParams['adults'] ?? 1,
            'children' => $searchParams['children'] ?? 0,
            'infants' => $searchParams['infants'] ?? 0,
            'passengers' => $searchParams['passengers'] ?? 1,
            'cabin_class' => $searchParams['cabin_class'] ?? 'economy',
            'trip_type' => 'oneway', // Search as one-way for the return leg
        ];

        try {
            \Log::info('Searching for return flights', $returnSearchParams);
            $apiResults = $this->flightApiService->searchFlights($returnSearchParams);
            
            // Format return flights
            $returnFlights = [];
            foreach ($apiResults as $provider => $providerResults) {
                if (!is_array($providerResults) || empty($providerResults)) {
                    continue;
                }
                if ($provider === 'duffel' && isset($providerResults['data']['offers'])) {
                    foreach ($providerResults['data']['offers'] as $offer) {
                        $returnFlights[] = $this->formatDuffelFlight($offer, $provider);
                    }
                }
                elseif ($provider === 'amadeus' && isset($providerResults['data'])) {
                    foreach ($providerResults['data'] as $flight) {
                        $returnFlights[] = $this->formatAmadeusFlight($flight, $provider);
                    }
                }
            }

            // Sort by price
            usort($returnFlights, function($a, $b) {
                return ($a['raw_price'] ?? 0) <=> ($b['raw_price'] ?? 0);
            });

            // Store return flights in session
            session(['roundtrip.return_flights' => $returnFlights]);

            // Update search params for display (swapped origin/destination)
            $returnDisplayParams = $searchParams;
            $returnDisplayParams['origin'] = $searchParams['destination'];
            $returnDisplayParams['destination'] = $searchParams['origin'];
            $returnDisplayParams['origin_city'] = $searchParams['destination_city'] ?? '';
            $returnDisplayParams['destination_city'] = $searchParams['origin_city'] ?? '';
            $returnDisplayParams['origin_iata'] = $searchParams['destination_iata'] ?? $searchParams['destination'];
            $returnDisplayParams['destination_iata'] = $searchParams['origin_iata'] ?? $searchParams['origin'];
            $returnDisplayParams['origin_airport'] = $searchParams['destination_airport'] ?? '';
            $returnDisplayParams['destination_airport'] = $searchParams['origin_airport'] ?? '';
            $returnDisplayParams['departure_date'] = $returnDate;
            session(['roundtrip.return_search_params' => $returnDisplayParams]);

            // Redirect to the GET route for displaying return options
            return redirect()->route('flights.return_options');

        } catch (\Exception $e) {
            \Log::error('Error searching return flights: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to search for return flights. Please try again.']);
        }
    }

    /**
     * Display return flight options (GET route for proper navigation support)
     */
    public function showReturnOptions()
    {
        // Check if we have the required session data
        $outboundFlight = session('roundtrip.outbound_flight');
        $returnFlights = session('roundtrip.return_flights', []);
        $searchParams = session('roundtrip.return_search_params', []);

        if (!$outboundFlight) {
            return redirect()->route('index')->withErrors(['error' => 'Your session has expired. Please search for flights again.']);
        }

        // Get popular airports for the search form
        $popularAirports = Airport::where('is_active', true)->get();

        // Store in standard session keys for the view
        session(['flight_search_results' => $returnFlights]);
        session(['flight_search_params' => $searchParams]);

        // Collect airlines for filters
        $airlines = [];
        $cabinClasses = [];
        foreach ($returnFlights as $flight) {
            $code = $flight['airline_code'];
            $name = $flight['airline_name'];
            if (!isset($airlines[$code])) {
                $airlines[$code] = [
                    'code' => $code,
                    'name' => $name,
                    'count' => 0,
                    'logo' => $flight['airline_logo'] ?? null
                ];
            }
            $airlines[$code]['count']++;
        }

        $amenities = ['Free Wifi', 'Charging Ports', 'Entertainment'];
        $mealPlans = ['All inclusive', 'Breakfast', 'Lunch', 'Dinner'];
        $cabinClassesFormatted = ['Economy'];

        $isRoundTrip = true;
        $roundTripPhase = 'return';
        $isMultiway = false;
        $currentLeg = null;
        $totalLegs = null;

        return view('flight-list', compact(
            'popularAirports', 
            'airlines', 
            'cabinClasses',
            'cabinClassesFormatted', 
            'amenities', 
            'mealPlans',
            'isRoundTrip',
            'roundTripPhase',
            'outboundFlight',
            'isMultiway',
            'currentLeg',
            'totalLegs'
        ))->with('results', $returnFlights)->with('searchParams', $searchParams);
    }

    /**
     * Select return flight for round trip and proceed to booking
     */
    public function selectReturn(Request $request)
    {
        $request->validate([
            'provider' => 'required|string',
            'flightId' => 'required|string',
        ]);

        // Get the selected return flight and outbound flight from session
        $outboundFlight = session('roundtrip.outbound_flight');
        $flightResults = session('flight_search_results', []);
        
        if (!$outboundFlight) {
            return redirect()->route('index')->withErrors(['error' => 'Your session has expired. Please search for flights again.']);
        }

        $selectedReturnFlight = null;
        foreach ($flightResults as $flight) {
            if ($flight['id'] === $request->flightId && $flight['provider'] === $request->provider) {
                $selectedReturnFlight = $flight;
                break;
            }
        }

        if (!$selectedReturnFlight) {
            return back()->withErrors(['error' => 'Selected return flight not found. Please try again.']);
        }

        // Store both flights in session for the booking flow
        session([
            'roundtrip.return_flight' => $selectedReturnFlight,
            'roundtrip.selection_phase' => 'complete',
        ]);

        // Redirect to round trip summary/confirmation page
        // Now that we have two separate flights, show them together before booking
        return redirect()->route('flights.roundtrip_summary');
    }

    /**
     * Show round trip summary with both outbound and return flights
     */
    public function roundTripSummary()
    {
        $outboundFlight = session('roundtrip.outbound_flight');
        $returnFlight = session('roundtrip.return_flight');
        $searchParams = session('flight_search_params', []);

        if (!$outboundFlight || !$returnFlight) {
            return redirect()->route('index')->withErrors(['error' => 'Your session has expired. Please search for flights again.']);
        }

        // Calculate combined price
        $outboundPrice = floatval($outboundFlight['raw_price'] ?? 0);
        $returnPrice = floatval($returnFlight['raw_price'] ?? 0);
        $passengerCount = $outboundFlight['passenger_count'] ?? 1;
        $totalPerPerson = $outboundPrice + $returnPrice;
        $totalPrice = $totalPerPerson * $passengerCount;
        $currency = $outboundFlight['currency'] ?? 'USD';

        $popularAirports = Airport::where('is_active', true)->get();

        return view('flight-roundtrip-summary', compact(
            'outboundFlight',
            'returnFlight',
            'searchParams',
            'totalPerPerson',
            'totalPrice',
            'passengerCount',
            'currency',
            'popularAirports'
        ));
    }

    /**
     * Start round trip booking process
     * Store both flights for booking and redirect to seat selection
     */
    public function startRoundTripBooking(Request $request)
    {
        $outboundFlight = session('roundtrip.outbound_flight');
        $returnFlight = session('roundtrip.return_flight');
        
        if (!$outboundFlight || !$returnFlight) {
            return redirect()->route('index')->withErrors(['error' => 'Your session has expired. Please search for flights again.']);
        }

        // Store both flights for the booking process
        session([
            'roundtrip_booking' => true,
            'roundtrip_outbound' => $outboundFlight,
            'roundtrip_return' => $returnFlight,
        ]);

        $provider = $outboundFlight['provider'] ?? 'duffel';
        $flightId = $outboundFlight['id'];

        // Redirect to seat selection for the outbound flight first
        return redirect()->route('flight-seat-selection', [
            'provider' => $provider,
            'flightId' => $flightId
        ]);
    }

    public function multiwayReview()
    {
        $selected = session('multiway.selected_legs', []);
        $pending = session('multiway.pending_legs', []);

        return view('flight-multiway-review', compact('selected', 'pending'));
    }

    /**
     * Show shopping cart for multiway selected legs
     */
    public function multiwayCart()
    {
        $selected = session('multiway.selected_legs', []);
        $searchParams = session('flight_search_params', []);
        $passengers = isset($searchParams['passengers']) ? intval($searchParams['passengers']) : 1;

        // Compute totals
        $subtotal = 0.0;
        $currency = null;
        foreach ($selected as $leg) {
            if (isset($leg['flight']) && isset($leg['flight']['raw_price'])) {
                $price = floatval($leg['flight']['raw_price']);
                $subtotal += $price * $passengers;
                $currency = $leg['flight']['currency'] ?? $currency;
            }
        }

        $taxes = round($subtotal * 0.1, 2); // placeholder tax
        $total = round($subtotal + $taxes, 2);

        // Packages tile (placeholder data)
        $packageTile = [
            'title' => 'Holiday Stays & Packages',
            'description' => 'Add hotels & experiences to your itinerary',
            'cta' => route('hotel-list')
        ];

        return view('flight-multiway-cart', compact('selected', 'searchParams', 'passengers', 'subtotal', 'taxes', 'total', 'currency', 'packageTile'));
    }

    /**
     * Show checkout entry where users can add extras and choose sign-in/guest
     */
    public function checkoutEntry()
    {
        $selected = session('multiway.selected_legs', []);
        // For single-leg flows, try to pick current flight in session
        if (empty($selected) && session()->has('flight_search_results')) {
            $results = session('flight_search_results');
            if (!empty($results)) {
                // assume first result is selected when single flight flow was used
                $selected = [[ 'provider' => $results[0]['provider'] ?? null, 'flight' => $results[0], 'flightId' => $results[0]['id'] ?? null ]];
            }
        }

        $searchParams = session('flight_search_params', []);
        $extras = session('flight_cart_extras', ['checked_bags' => 0, 'priority_security' => false, 'pets' => false]);

        // Show simple progress steps
        $steps = ['Traveler Details', 'Seats & Extras', 'Review & Pay'];

        return view('checkout-entry', compact('selected', 'searchParams', 'extras', 'steps'));
    }

    /**
     * Save extras and redirect to signin/guest or travel details
     */
    public function checkoutSubmit(Request $request)
    {
        $request->validate([
            'checked_bags' => 'nullable|integer|min:0|max:5',
            'priority_security' => 'nullable|boolean',
            'pets' => 'nullable|boolean'
        ]);

        $extras = [
            'checked_bags' => intval($request->post('checked_bags', 0)),
            'priority_security' => $request->has('priority_security'),
            'pets' => $request->has('pets')
        ];
        session(['flight_cart_extras' => $extras]);

        if (auth()->check()) {
            return redirect()->route('checkout.traveller_details');
        }
        return redirect()->route('checkout.signin');
    }

    /**
     * Show signin/guest choice before checkout
     */
    public function checkoutSignin()
    {
        $selected = session('multiway.selected_legs', []);
        $searchParams = session('flight_search_params', []);
        return view('checkout-signin', compact('selected', 'searchParams'));
    }

    /**
     * Continue as guest and proceed
     */
    public function checkoutGuest(Request $request)
    {
        session(['checkout_guest' => true]);
        return redirect()->route('checkout.traveller_details');
    }

    /**
     * Traveller details step page (skeleton)
     */
    public function checkoutTravellerDetails()
    {
        $selected = session('multiway.selected_legs', []);
        $searchParams = session('flight_search_params', []);
        $extras = session('flight_cart_extras', []);

        $passengersCount = isset($searchParams['passengers']) ? intval($searchParams['passengers']) : 1;

        // prefill data if user is logged in
        $user = auth()->user();

        // If passenger details already saved in session, use them
        $passengers = session('checkout_passengers', null);

        // countries list for nationality/passport
        $countries = \App\Models\Country::orderBy('name')->get();

        // Compute price summary for sidebar
        $subtotal = 0; $currency = '$';
        foreach ($selected as $leg) {
            if (isset($leg['flight']['raw_price'])) {
                $subtotal += floatval($leg['flight']['raw_price']) * ($searchParams['passengers'] ?? 1);
                $currency = $leg['flight']['currency'] ?? $currency;
            }
        }
        $extrasCost = session('flight_cart_extras_cost', 0);
        $taxes = round(($subtotal + $extrasCost) * 0.1, 2);
        $total = round($subtotal + $extrasCost + $taxes, 2);

        return view('checkout-traveller-details', compact('selected', 'searchParams', 'extras', 'passengersCount', 'user', 'passengers', 'countries', 'subtotal', 'extrasCost', 'taxes', 'total', 'currency'));
    }

    /**
     * Seats & Extras step
     */
    public function checkoutSeats()
    {
        $selected = session('multiway.selected_legs', []);
        $searchParams = session('flight_search_params', []);
        $passengers = isset($searchParams['passengers']) ? intval($searchParams['passengers']) : 1;
        $extras = session('flight_cart_extras', ['checked_bags' => 0, 'priority_security' => false, 'pets' => false]);
        $selectedSeats = session('multiway.selected_seats', []);

        // Compute subtotal from selected legs
        $subtotal = 0.0;
        $currency = null;
        foreach ($selected as $leg) {
            if (isset($leg['flight']) && isset($leg['flight']['raw_price'])) {
                $price = floatval($leg['flight']['raw_price']);
                $subtotal += $price * $passengers;
                $currency = $leg['flight']['currency'] ?? $currency;
            }
        }

        // Extras pricing placeholders
        $bagPrice = 30.00; // per bag per passenger
        $priorityPrice = 15.00; // per passenger
        $petPrice = 50.00; // per pet

        $extrasCost = ($extras['checked_bags'] * $bagPrice * $passengers) + ($extras['priority_security'] ? ($priorityPrice * $passengers) : 0) + ($extras['pets'] ? ($petPrice * $passengers) : 0);
        $taxes = round(($subtotal + $extrasCost) * 0.1, 2);
        $total = round($subtotal + $extrasCost + $taxes, 2);

        return view('checkout-seats', compact('selected', 'searchParams', 'passengers', 'extras', 'selectedSeats', 'bagPrice', 'priorityPrice', 'petPrice', 'extrasCost', 'subtotal', 'taxes', 'total', 'currency'));
    }

    public function checkoutSeatLeg($index, $provider, $flightId)
    {
        // Reuse seatSelection code but render as modal fragment
        try {
            $offerId = $flightId;
            $searchParams = session('flight_search_params', []);
            $totalPassengers = ($searchParams['adults'] ?? 1) + ($searchParams['children'] ?? 0) + ($searchParams['infants'] ?? 0);

            $rawFlight = $this->flightApiService->getFlightDetails($provider, $offerId);
            if (!$rawFlight) {
                abort(404, 'Flight not found');
            }

            if ($provider === 'duffel') {
                $flight = $this->formatDuffelFlight($rawFlight, $provider);
            } elseif ($provider === 'amadeus') {
                $flight = $this->formatAmadeusFlight($rawFlight, $provider);
            } else {
                abort(404, 'Unknown provider');
            }

            // Fetch seat maps
            $processedCabins = [];
            $groupRecommendations = [];
            $noSeatMapMessage = null;
            if ($provider === 'duffel') {
                $rawSeatMaps = $this->flightApiService->getSeatMap($offerId);
                if (!empty($rawSeatMaps)) {
                    $processedCabins = $this->flightApiService->processDuffelSeatMap($rawSeatMaps);
                    $groupRecommendations = $this->flightApiService->findGroupSeating($processedCabins, $totalPassengers);
                } else {
                    $noSeatMapMessage = 'This airline does not provide digital seat selection.';
                }
            } elseif ($provider === 'amadeus') {
                $rawSeatMaps = $this->flightApiService->getAmadeusSeatMap($offerId);
                if (!empty($rawSeatMaps)) {
                    $processedCabins = $this->flightApiService->processAmadeusSeatMap($rawSeatMaps);
                    $groupRecommendations = $this->flightApiService->findGroupSeating($processedCabins, $totalPassengers);
                } else {
                    $noSeatMapMessage = 'Seat selection is not available for this flight on Amadeus.';
                }
            }

            // Render the seat selection fragment
            $legIndex = intval($index);
            return view('flight-seat-selection-custom', compact('flight', 'provider', 'processedCabins', 'groupRecommendations', 'searchParams', 'totalPassengers', 'noSeatMapMessage', 'in_modal', 'legIndex'));
        } catch (\Exception $e) {
            Log::error('Checkout seat fragment error: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to load seat map'], 500);
        }
    }

    public function checkoutSaveSeatLeg(Request $request, $index)
    {
        $validated = $request->validate([
            'selected_seats' => 'nullable|json',
        ]);

        $selectedSeatsPerLeg = session('multiway.selected_seats', []);
        $selectedSeatsPerLeg[intval($index)] = json_decode($validated['selected_seats'] ?? '[]', true) ?? [];

        // Basic validation using existing service
        $searchParams = session('flight_search_params', []);
        $passengers = [];
        for ($i = 0; $i < ($searchParams['adults'] ?? 1); $i++) $passengers[] = ['type' => 'adult'];
        for ($i = 0; $i < ($searchParams['children'] ?? 0); $i++) $passengers[] = ['type' => 'child'];
        for ($i = 0; $i < ($searchParams['infants'] ?? 0); $i++) $passengers[] = ['type' => 'infant'];

        try {
            $validationErrors = $this->flightApiService->validateSeatSelection($selectedSeatsPerLeg[intval($index)], $passengers);
            if (!empty($validationErrors)) {
                return back()->withErrors(['seats' => implode(', ', $validationErrors)]);
            }
        } catch (\Exception $e) {
            Log::warning('Seat validation failed for leg ' . $index . ': ' . $e->getMessage());
        }

        session(['multiway.selected_seats' => $selectedSeatsPerLeg]);
        return redirect()->route('checkout.seats')->with('success', 'Seats saved for leg ' . ($index+1));
    }

    public function checkoutSeatsSave(Request $request)
    {
        $request->validate([
            'checked_bags' => 'nullable|integer|min:0|max:10',
            'priority_security' => 'nullable|boolean',
            'pets' => 'nullable|boolean',
            // If passengers posted (from traveller details), validate their basic fields
            'passengers' => 'nullable|array|min:1',
            'passengers.*.name' => 'nullable|string|max:255',
            'passengers.*.email' => 'nullable|email|max:255',
            'passengers.*.age' => 'nullable|integer|min:0|max:120',
        ]);

        // Persist passenger info if provided
        if ($request->has('passengers')) {
            $passengersData = $request->post('passengers');
            // Normalize field names to first/last if 'name' provided
            foreach ($passengersData as $i => &$p) {
                if (isset($p['name']) && empty($p['first_name']) && empty($p['last_name'])) {
                    $parts = preg_split('/\s+/', trim($p['name']), 2);
                    $p['first_name'] = $parts[0] ?? '';
                    $p['last_name'] = $parts[1] ?? '';
                }
            }

            // Basic validation rules per passenger
            $baseRules = [
                'passengers' => 'required|array|min:1',
                'passengers.*.first_name' => 'required|string|max:255',
                'passengers.*.last_name' => 'required|string|max:255',
                'passengers.*.age' => 'required|integer|min:0|max:120',
                'passengers.*.date_of_birth' => 'nullable|date',
                'passengers.*.gender' => 'nullable|in:male,female,other',
                'passengers.*.nationality' => 'nullable|integer|exists:countries,id',
                'passengers.*.passport_number' => 'nullable|alpha_num|between:3,20',
                'passengers.*.passport_country' => 'nullable|integer|exists:countries,id',
                'passengers.*.passport_expiry' => 'nullable|date',
            ];

            $validator = \Validator::make(['passengers' => $passengersData], $baseRules);

            // Compute latest arrival across selected legs to validate passport expiry
            $selected = session('multiway.selected_legs', []);
            $latestArrival = null;
            foreach ($selected as $leg) {
                $f = $leg['flight'] ?? null;
                if ($f && !empty($f['arrival_time'])) {
                    try {
                        $dt = \Carbon\Carbon::parse($f['arrival_time']);
                        if (!$latestArrival || $dt->greaterThan($latestArrival)) $latestArrival = $dt;
                    } catch (\Exception $e) { }
                }
            }

            // Run base validation first
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            // Additional per-passenger checks
            $errors = [];
            foreach ($passengersData as $i => $p) {
                // If adult/child, require passport details
                $ptype = $p['passenger_type'] ?? 'adult';
                if ($ptype !== 'infant') {
                    if (empty($p['passport_number'])) {
                        $errors["passengers.$i.passport_number"] = 'Passport number is required for adult/child passengers.';
                    }
                    if (empty($p['passport_country'])) {
                        $errors["passengers.$i.passport_country"] = 'Passport country is required.';
                    }
                    if (empty($p['passport_expiry'])) {
                        $errors["passengers.$i.passport_expiry"] = 'Passport expiry is required.';
                    }
                }

                // Passport expiry must be after latest arrival
                if (!empty($p['passport_expiry']) && $latestArrival) {
                    try {
                        $pe = \Carbon\Carbon::parse($p['passport_expiry']);
                        if ($pe->lessThanOrEqualTo($latestArrival)) {
                            $errors["passengers.$i.passport_expiry"] = 'Passport expiry must be after the final arrival date (' . $latestArrival->format('Y-m-d') . ').';
                        }
                    } catch (\Exception $e) {
                        $errors["passengers.$i.passport_expiry"] = 'Invalid passport expiry date.';
                    }
                }

                // DOB vs age consistency (allow 1 year delta)
                if (!empty($p['date_of_birth']) && isset($p['age'])) {
                    try {
                        $dob = \Carbon\Carbon::parse($p['date_of_birth']);
                        $computedAge = $dob->age;
                        if (abs(intval($p['age']) - $computedAge) > 1) {
                            $errors["passengers.$i.date_of_birth"] = 'Date of birth does not match the provided age.';
                        }
                    } catch (\Exception $e) {
                        $errors["passengers.$i.date_of_birth"] = 'Invalid date of birth.';
                    }
                }
            }

            if (!empty($errors)) {
                return back()->withErrors($errors)->withInput();
            }

            session(['checkout_passengers' => $passengersData]);
        }

        // Persist contact email and phone if provided
        if ($request->has('contact_email')) session(['checkout_contact_email' => $request->post('contact_email')]);
        if ($request->has('phone')) session(['checkout_phone' => $request->post('phone')]);

        $extras = [
            'checked_bags' => intval($request->post('checked_bags', 0)),
            'priority_security' => $request->has('priority_security'),
            'pets' => $request->has('pets')
        ];
        session(['flight_cart_extras' => $extras]);

        // Calculate extras cost and store
        $selected = session('multiway.selected_legs', []);
        $searchParams = session('flight_search_params', []);
        $passengersCount = isset($searchParams['passengers']) ? intval($searchParams['passengers']) : (isset($passengersData) ? count($passengersData) : 1);

        $bagPrice = floatval($request->post('bag_price', 30));
        $priorityPrice = floatval($request->post('priority_price', 15));
        $petPrice = floatval($request->post('pet_price', 50));

        $extrasCost = ($extras['checked_bags'] * $bagPrice * $passengersCount) + ($extras['priority_security'] ? ($priorityPrice * $passengersCount) : 0) + ($extras['pets'] ? ($petPrice * $passengersCount) : 0);
        session(['flight_cart_extras_cost' => $extrasCost]);

        return redirect()->route('checkout.review');
    }

    public function checkoutReview()
    {
        $selected = session('multiway.selected_legs', []);
        $searchParams = session('flight_search_params', []);
        // prefer stored passengers in session (from traveller details)
        $passengersData = session('checkout_passengers', null);
        $passengersCount = isset($searchParams['passengers']) ? intval($searchParams['passengers']) : ($passengersData ? count($passengersData) : 1);
        $selectedSeats = session('multiway.selected_seats', []);
        $extras = session('flight_cart_extras', []);
        $extrasCost = session('flight_cart_extras_cost', 0);

        $subtotal = 0;
        $currency = null;
        foreach ($selected as $leg) {
            if (isset($leg['flight']['raw_price'])) {
                $subtotal += floatval($leg['flight']['raw_price']) * $passengersCount;
                $currency = $leg['flight']['currency'] ?? $currency;
            }
        }
        $taxes = round(($subtotal + $extrasCost) * 0.1, 2);
        $total = round($subtotal + $extrasCost + $taxes, 2);

        $contactEmail = session('checkout_contact_email', null);
        $contactPhone = session('checkout_phone', null);
        return view('checkout-review', compact('selected', 'selectedSeats', 'extras', 'extrasCost', 'subtotal', 'taxes', 'total', 'currency', 'passengersData', 'passengersCount', 'contactEmail', 'contactPhone'));
    }

    public function checkoutConfirm(Request $request)
    {
        // Ensure we have passenger data
        $passengers = session('checkout_passengers', []);
        if (empty($passengers)) {
            return redirect()->route('checkout.traveller_details')->withErrors(['passengers' => 'Please provide traveler details before completing checkout.']);
        }

        // Validate passenger data before creating booking
        $validatedPassengers = [];
        foreach ($passengers as $idx => $p) {
            if (empty($p['first_name']) || empty($p['last_name']) || !isset($p['age'])) {
                return redirect()->route('checkout.traveller_details')->withErrors(['passengers' => 'Please complete passenger details for all travelers.']);
            }
            $validatedPassengers[] = $p;
        }

        // For now, create a simple booking stub and redirect to payment success
        $booking = new \App\Models\Booking();
        $booking->user_id = auth()->id() ?: null;
        $booking->data = json_encode([
            'selected' => session('multiway.selected_legs', []),
            'seats' => session('multiway.selected_seats', []),
            'extras' => session('flight_cart_extras', []),
            'search' => session('flight_search_params', []),
            'passengers' => $validatedPassengers
        ]);
        $booking->status = 'pending';
        $booking->save();

        // Clear multiway session keys
        session()->forget(['multiway.pending_legs','multiway.selected_legs','multiway.selected_seats','flight_cart_extras','flight_cart_extras_cost','checkout_passengers']);

        return redirect()->route('payment.success', ['booking_id' => $booking->id, 'status' => 'success']);
    }

    /**
     * Remove a selected leg from multiway cart
     */
    public function removeMultiwayLeg(Request $request)
    {
        $index = $request->post('index');
        $selected = session('multiway.selected_legs', []);
        if (isset($selected[$index])) {
            array_splice($selected, $index, 1);
            session(['multiway.selected_legs' => $selected]);
        }
        // If no selected legs remain, clear session keys and redirect to search
        if (empty($selected)) {
            session()->forget(['multiway.selected_legs', 'multiway.pending_legs', 'flight_search_results', 'flight_search_params']);
            return redirect()->route('flight-list');
        }
        return redirect()->route('flights.multiway.cart');
    }

    private function formatDuffelFlight($offer, $provider)
    {
        // Extract flight details from Duffel offer
        // For round trips, we only show the FIRST slice (outbound) in the listing
        // The return slice will be shown separately after selecting outbound
        $firstSlice = $offer['slices'][0] ?? [];

        // Extract segments from first slice ONLY for consistent origin/destination
        $firstSliceSegments = $firstSlice['segments'] ?? [];
        $firstSegment = $firstSliceSegments[0] ?? [];
        $lastSegmentOfFirstSlice = end($firstSliceSegments) ?: $firstSegment;

        // Extract stop cities from first slice segments
        $stopCities = [];
        $segmentCount = count($firstSliceSegments);
        
        for ($i = 0; $i < $segmentCount; $i++) {
            $seg = $firstSliceSegments[$i];
            
            // Check for stops within the segment (technical stops)
            if (!empty($seg['stops']) && is_array($seg['stops'])) {
                foreach ($seg['stops'] as $stop) {
                    $stopCode = $stop['airport']['iata_code'] ?? null;
                    if ($stopCode) {
                        $stopCities[] = $stopCode;
                    }
                }
            }
            
            // If not the last segment, the destination of this segment is a connection point
            if ($i < $segmentCount - 1) {
                $connectionCode = $seg['destination']['iata_code'] ?? null;
                if ($connectionCode && !in_array($connectionCode, $stopCities)) {
                    $stopCities[] = $connectionCode;
                }
            }
        }

        // Calculate per-passenger price (Duffel total_amount is for ALL passengers)
        $totalAmount = floatval($offer['total_amount'] ?? 0);
        $passengerCount = count($offer['passengers'] ?? [1]); // Default to 1 if not specified
        $perPassengerPrice = $passengerCount > 0 ? $totalAmount / $passengerCount : $totalAmount;

        return [
            'provider' => $provider,
            'id' => $offer['id'] ?? uniqid(),
            'airline_name' => $firstSegment['operating_carrier']['name'] ?? 'Unknown Airline',
            'airline_code' => $firstSegment['operating_carrier']['iata_code'] ?? 'XX',
            'airline_logo' => $offer['owner']['logo_symbol_url'] ?? null,
            'aircraft_type' => $firstSegment['aircraft']['name'] ?? 'Aircraft',
            'origin_code' => $firstSegment['origin']['iata_code'] ?? ($firstSlice['origin']['iata_code'] ?? 'N/A'),
            'destination_code' => $lastSegmentOfFirstSlice['destination']['iata_code'] ?? ($firstSlice['destination']['iata_code'] ?? 'N/A'),
            'departure_time' => $firstSegment['departing_at'] ?? $firstSlice['departure_date'] ?? null,
            'arrival_time' => $lastSegmentOfFirstSlice['arriving_at'] ?? null,
            'stops' => max(0, $segmentCount - 1) + count(array_filter($firstSliceSegments, fn($s) => !empty($s['stops']))),
            'stop_cities' => $stopCities,
            'duration' => $firstSlice['duration'] ?? null,
            'price' => number_format($perPassengerPrice, 2),
            'currency' => $offer['total_currency'] ?? 'USD',
            'raw_price' => $perPassengerPrice,
            'total_price' => $totalAmount,
            'passenger_count' => $passengerCount,
            'seats_available' => $this->getDeterministicSeatCount($offer['id'] ?? uniqid()),
            'rating' => number_format(rand(40, 50) / 10, 1),
            'slices' => $offer['slices'] ?? [],
            'passengers' => $offer['passengers'] ?? [],
        ];
    }

    /**
     * Format Amadeus API flight to standard format
     */
    private function formatAmadeusFlight($flight, $provider)
    {
        $firstItinerary = $flight['itineraries'][0] ?? [];
        $firstSegment = $firstItinerary['segments'][0] ?? [];
        
        $lastItinerary = end($flight['itineraries']) ?: $firstItinerary;
        $lastSegment = $lastItinerary['segments'][count($lastItinerary['segments'] ?? []) - 1] ?? [];

        return [
            'provider' => $provider,
            'id' => $flight['id'] ?? uniqid(),
            'airline_name' => $firstSegment['operating_carrierCode'] ?? 'Unknown Airline',
            'airline_code' => $firstSegment['carrierCode'] ?? 'XX',
            'aircraft_type' => $firstSegment['aircraft']['code'] ?? 'Aircraft',
            'origin_code' => $firstSegment['departure']['iataCode'] ?? 'N/A',
            'destination_code' => $lastSegment['arrival']['iataCode'] ?? 'N/A',
            'departure_time' => $firstSegment['departure']['at'] ?? null,
            'arrival_time' => $lastSegment['arrival']['at'] ?? null,
            'stops' => count($firstItinerary['segments'] ?? []) - 1,
            'duration' => $firstItinerary['duration'] ?? null,
            'price' => number_format($flight['price']['total'] ?? 0, 2),
            'currency' => $flight['price']['currency'] ?? 'USD',
            'raw_price' => floatval($flight['price']['total'] ?? 0),
            'seats_available' => $this->getDeterministicSeatCount($flight['id'] ?? uniqid()),
            'rating' => number_format(rand(40, 50) / 10, 1),
            'itineraries' => $flight['itineraries'] ?? [],
            'validatingAirlineCodes' => $flight['validatingAirlineCodes'] ?? [],
        ];
    }

    /**
     * Show fare options for selected flight
     */
    public function show($provider, $flightId)
    {
        try {
            // Special handling for trending flights (Duffel offers without search session)
            if ($provider === 'duffel' && empty(session('flight_search_results', []))) {
                return $this->showTrendingFlight($flightId);
            }

            // Get all stored search results to find fare options for this flight
            $storedResults = session('flight_search_results', []);
            $searchParams = session('flight_search_params', []);


        if (empty($storedResults)) {
            return redirect()->route('index')->with('error', 'Your search session has expired. Please search for flights again.')->with('show_search', true);
        }

            // Find all fare options for this specific flight (same route, airline, time)
            // Filter by the cabin class that was originally searched
            $fareOptions = [];
            $baseFlight = null;
            $requestedCabinClass = $searchParams['cabin_class'] ?? 'economy';

            foreach ($storedResults as $flight) {
                // Match flights by provider, airline, route, and departure time
                if ($flight['provider'] === $provider &&
                    $flight['airline_code'] === $storedResults[0]['airline_code'] &&
                    $flight['origin_code'] === $searchParams['origin'] &&
                    $flight['destination_code'] === $searchParams['destination']) {

                    // Filter by the cabin class that was originally searched
                    // If user searched for "business", only show business fares
                    $flightCabinClass = strtolower($flight['cabin_class'] ?? 'economy');

                    // Allow related cabin classes (e.g., if searched for economy, show economy and premium_economy)
                    $showThisFare = false;
                    if ($requestedCabinClass === 'economy' && in_array($flightCabinClass, ['economy', 'premium_economy'])) {
                        $showThisFare = true;
                    } elseif ($requestedCabinClass === 'premium_economy' && in_array($flightCabinClass, ['premium_economy', 'business'])) {
                        $showThisFare = true;
                    } elseif ($requestedCabinClass === 'business' && in_array($flightCabinClass, ['business', 'first'])) {
                        $showThisFare = true;
                    } elseif ($requestedCabinClass === 'first' && $flightCabinClass === 'first') {
                        $showThisFare = true;
                    } elseif ($requestedCabinClass === $flightCabinClass) {
                        // Exact match
                        $showThisFare = true;
                    }

                    if ($showThisFare) {
                        if (!$baseFlight) {
                            $baseFlight = $flight;
                        }
                        $fareOptions[] = $flight;
                    }
                }
            }

            if (empty($fareOptions)) {
                return redirect()->back()->withErrors(['error' => 'Flight not found in search results.']);
            }

            // Add dynamic destination images to the base flight
            $baseFlight['images'] = $this->getFlightImages($baseFlight);

            // Group fare options by type and prepare for display
            $fareFamilies = $this->prepareFareFamilies($fareOptions, $searchParams);

            // Get popular airports for the search form
            $popularAirports = Airport::where('is_active', true)->get();

            // Check if this is a round trip and extract return flight info
            $isRoundTrip = !empty($searchParams['return_date']) && ($searchParams['trip_type'] ?? 'oneway') === 'roundtrip';
            $returnFlight = null;
            
            if ($isRoundTrip && !empty($baseFlight['slices']) && count($baseFlight['slices']) > 1) {
                $returnSlice = $baseFlight['slices'][1];
                $returnSegments = $returnSlice['segments'] ?? [];
                $firstReturnSeg = $returnSegments[0] ?? [];
                $lastReturnSeg = end($returnSegments) ?: $firstReturnSeg;
                
                $returnFlight = [
                    'origin_code' => $firstReturnSeg['origin']['iata_code'] ?? ($returnSlice['origin']['iata_code'] ?? 'N/A'),
                    'destination_code' => $lastReturnSeg['destination']['iata_code'] ?? ($returnSlice['destination']['iata_code'] ?? 'N/A'),
                    'departure_time' => $firstReturnSeg['departing_at'] ?? null,
                    'arrival_time' => $lastReturnSeg['arriving_at'] ?? null,
                    'duration' => $returnSlice['duration'] ?? null,
                    'stops' => max(0, count($returnSegments) - 1),
                    'airline_name' => $firstReturnSeg['operating_carrier']['name'] ?? $baseFlight['airline_name'],
                    'airline_logo' => $baseFlight['airline_logo'],
                ];
            }

            return view('flight-fare-selection', compact('baseFlight', 'fareFamilies', 'provider', 'searchParams', 'popularAirports', 'isRoundTrip', 'returnFlight'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Unable to load fare options.']);
        }
    }

    /**
     * Show trending flight details (for flights clicked from homepage)
     */
    private function showTrendingFlight($offerId)
    {
        try {
            // Get trending flights from cache
            $trendingFlights = Cache::remember('trending_flights', 1800, function () {
                $homeController = new \App\Http\Controllers\HomeController(
                    new \App\Services\ViatorService(),
                    new \App\Services\ImageService(),
                    new \App\Services\FlightApiService()
                );
                return $homeController->getTrendingFlights();
            });

            // Find the specific flight by ID
            $selectedFlight = null;
            foreach ($trendingFlights as $flight) {
                if ($flight['id'] === $offerId) {
                    $selectedFlight = $flight;
                    break;
                }
            }

            if (!$selectedFlight) {
                return redirect()->route('index')->with('error', 'Flight offer not found.');
            }

            // For trending flights, we create a mock offer structure
            // In a real implementation, you'd fetch the full offer from Duffel API
            $mockOffer = [
                'id' => $selectedFlight['id'],
                'total_amount' => $selectedFlight['price'],
                'slices' => [
                    [
                        'segments' => [
                            [
                                'operating_carrier' => [
                                    'name' => $selectedFlight['airline'],
                                    'iata_code' => substr($selectedFlight['flight_number'], 0, 2)
                                ]
                            ]
                        ]
                    ]
                ],
                'owner' => [
                    'logo_symbol_url' => $selectedFlight['airline_logo']
                ]
            ];

            // Format the offer for display
            $baseFlight = $this->formatDuffelFlight($mockOffer, 'duffel');

            // Create fare families from the single offer
            $fareFamilies = $this->prepareFareFamilies($mockOffer, 'duffel');

            // Create mock search params for the template
            $searchParams = [
                'origin' => $baseFlight['origin_code'],
                'destination' => $baseFlight['destination_code'],
                'departure_date' => $baseFlight['departure_date'],
                'return_date' => $baseFlight['return_date'] ?? null,
                'passengers' => 1,
                'cabin_class' => $baseFlight['cabin_class'] ?? 'economy',
                'trip_type' => isset($baseFlight['return_date']) ? 'roundtrip' : 'oneway'
            ];

            // Get popular airports for the search form
            $popularAirports = Airport::where('is_active', true)->get();

            $provider = 'duffel';
            $isRoundTrip = false;
            $returnFlight = null;

            return view('flight-fare-selection', compact('baseFlight', 'fareFamilies', 'provider', 'searchParams', 'popularAirports', 'isRoundTrip', 'returnFlight'));

        } catch (\Exception $e) {
            \Log::error('Error loading trending flight details: ' . $e->getMessage());
            return redirect()->route('index')->with('error', 'Unable to load flight details. Please try again.');
        }
    }

    /**

     * Prepare fare families for display using real Duffel fare conditions
     * Shows each distinct offer as a separate fare option
     */
    private function prepareFareFamilies($fareOptions, $searchParams)
    {
        $families = [];

        // Sort fares by price (low to high) first - robust against different Duffel shapes
        usort($fareOptions, function($a, $b) {
            $getPrice = function($f) {
                if (!is_array($f)) return null;
                if (isset($f['raw_price']) && is_numeric($f['raw_price'])) return (float)$f['raw_price'];
                if (isset($f['total_amount']['amount']) && is_numeric($f['total_amount']['amount'])) return (float)$f['total_amount']['amount'];
                if (isset($f['total_amount']) && is_numeric($f['total_amount'])) return (float)$f['total_amount'];
                if (isset($f['price']['total']) && is_numeric($f['price']['total'])) return (float)$f['price']['total'];
                if (isset($f['price']) && is_numeric($f['price'])) return (float)$f['price'];
                return null;
            };

            $pa = $getPrice($a);
            $pb = $getPrice($b);

            if ($pa === $pb) return 0;
            if ($pa === null) return 1;
            if ($pb === null) return -1;
            return $pa <=> $pb;
        });

        // Track seen fare groups to remove duplicates that differ only in presentation
        $seen = [];

        foreach ($fareOptions as $index => $fare) {
            // Extract monetary values robustly (Duffel responses vary)
            $rawPrice = null;
            if (isset($fare['raw_price'])) {
                $rawPrice = $fare['raw_price'];
            } elseif (isset($fare['total_amount']['amount'])) {
                $rawPrice = $fare['total_amount']['amount'];
            } elseif (isset($fare['total_amount']) && is_numeric($fare['total_amount'])) {
                $rawPrice = $fare['total_amount'];
            } elseif (isset($fare['price']['total'])) {
                $rawPrice = $fare['price']['total'];
            } elseif (isset($fare['price'])) {
                $rawPrice = $fare['price'];
            }

            // Normalize to float where possible
            $rawPriceFloat = is_numeric($rawPrice) ? (float)$rawPrice : null;
            // Ensure $fare['raw_price'] is present for downstream helpers
            $fare['raw_price'] = $rawPriceFloat;

            // Extract real fare conditions from Duffel offer
            // Start with offer-level conditions
            $conditions = [];
            if (isset($fare['conditions']) && is_array($fare['conditions'])) {
                $conditions = $fare['conditions'];
            }
            
            // Merge slice-level conditions (these often have more detail)
            $sliceConditions = $fare['slices'][0]['conditions'] ?? [];
            if (is_array($sliceConditions)) {
                foreach ($sliceConditions as $key => $value) {
                    // Prefer slice condition if offer condition is null/empty
                    if (!isset($conditions[$key]) || $conditions[$key] === null) {
                        $conditions[$key] = $value;
                    }
                }
            }
            
            // Extract baggage info from segment passengers
            $baggageInfo = $this->extractBaggageFromOffer($fare);
            if (!empty($baggageInfo)) {
                $conditions['baggage'] = $baggageInfo;
            }
            
            // Extract cabin amenities (wifi, seat, power) from first segment
            $amenities = $this->extractAmenitiesFromOffer($fare);
            if (!empty($amenities)) {
                $conditions['amenities'] = $amenities;
            }
            
            // Get fare brand name
            $fareBrandName = $fare['slices'][0]['fare_brand_name'] ?? null;
            if ($fareBrandName) {
                $conditions['fare_brand_name'] = $fareBrandName;
            }

            // Pull textual provider notes if present and attach to conditions for rendering
            $providerNotes = $fare['rules_text'] ?? $fare['fare_rules'] ?? $fare['conditions_text'] ?? $fare['notes'] ?? null;
            if ($providerNotes && !isset($conditions['provider_notes'])) {
                $conditions['provider_notes'] = $providerNotes;
                // Generate a sanitized HTML version for safe in-place rendering
                $conditions['provider_notes_html'] = $this->formatProviderNotes($providerNotes);
            }

            // Also create an HTML summary of structured conditions (change/refund/baggage) for direct rendering
            $conditions['conditions_html'] = $this->renderConditionsHtml($conditions);

            // Ensure we preserve provider's fare brand name when available (Duffel: slices[].fare_brand_name)
            if (empty($fare['name'])) {
                $fare['name'] = $fare['slices'][0]['fare_brand_name'] ?? $fare['offer_name'] ?? $fare['fare_name'] ?? null;
            }



            // Build a stable group key from conditions/price/cabin to identify duplicates
            $groupKey = $this->generateFareFamilyKey($conditions, $fare);

            // If an id exists, include it in the key only when necessary (keeps grouping by conditions primarily)
            if (!empty($fare['id'])) {
                // Some providers produce multiple identical offers with unique ids; grouping by generated key avoids repeated tiles
                // We still append a short hash of the id to avoid accidental full merges of truly different offers
                $groupKey = $groupKey . '|' . substr(md5($fare['id']), 0, 8);
            }

            if (isset($seen[$groupKey])) {
                // Duplicate family detected, skip it
                continue;
            }
            $seen[$groupKey] = true;

            // Parse conditions to determine inclusions
            $inclusions = $this->parseDuffelFareConditions($conditions, $fare);

            // Create descriptive fare name based on price position and conditions
            $fareName = $this->createDescriptiveFareName($fare, $conditions, $index);

            $family = [
                'id' => $fare['id'] ?? null,
                'provider' => $fare['provider'] ?? null,
                // Preserve provider's original fare name when available
                'provider_name' => $fare['name'] ?? $fare['offer_name'] ?? $fare['fare_name'] ?? null,
                'name' => $fareName,
                'price' => $fare['price'] ?? ($rawPriceFloat !== null ? number_format($rawPriceFloat, 2, '.', '') : null),
                'raw_price' => $rawPriceFloat,
                'currency' => $fare['currency'] ?? null,
                'inclusions' => $inclusions,
                'is_recommended' => $index === 0, // Cheapest is recommended
                'flight_data' => $fare,
                'conditions' => $conditions,
                'group_key' => $groupKey
            ];

            $families[] = $family;
        }

        return $families;
    }

    /**
     * Safely format provider textual notes into sanitized HTML (autolink URLs and preserve paragraphs)
     * This method escapes unsafe HTML and converts URLs to safe anchor tags.
     */
    private function formatProviderNotes($text)
    {
        if (empty($text)) return null;

        // Allow only a small, safe subset of HTML tags from provider notes
        $allowedInline = ['em','strong','b','i','a'];

        // 1) Remove script tags and any inline JS first, then remove tags not in allowlist
        $text = (string) preg_replace('#<script[^>]*>.*?<\/script>#is', '', $text);
        $stripped = strip_tags($text, '<em><strong><b><i><a>');

        // 2) Escape, then restore simple inline tags
        $escaped = htmlspecialchars($stripped, ENT_QUOTES, 'UTF-8');

        foreach (['em','strong','b','i'] as $tag) {
            $escaped = str_replace(["&lt;{$tag}&gt;", "&lt;/{$tag}&gt;"], ["<{$tag}>", "</{$tag}>"], $escaped);
        }

        $content = $escaped;

        // 3) Sanitize any existing anchors (they were allowed by strip_tags but escaped)
        $content = preg_replace_callback('/&lt;a\s+[^&>]*href=(\"|\')(.*?)\1[^&>]*&gt;(.*?)&lt;\/a&gt;/i', function ($m) {
            $href = $m[2];
            $inner = $m[3];
            $safeHref = filter_var($href, FILTER_SANITIZE_URL);
            if (strpos($safeHref, 'http') !== 0 && strpos($safeHref, 'mailto:') !== 0) {
                if (preg_match('#^www\.#i', $safeHref)) {
                    $safeHref = 'https://' . $safeHref;
                }
            }
            $inner = htmlspecialchars($inner, ENT_QUOTES, 'UTF-8');
            foreach (['em','strong','b','i'] as $tag) {
                $inner = str_replace(["&lt;{$tag}&gt;", "&lt;/{$tag}&gt;"], ["<{$tag}>", "</{$tag}>"], $inner);
            }
            return "<a href=\"" . htmlspecialchars($safeHref, ENT_QUOTES, 'UTF-8') . "\" target=\"_blank\" rel=\"noopener noreferrer\">{$inner}</a>";
        }, $content);

        // 4) Autolink remaining plain URLs
        $content = preg_replace_callback('#(?<!href=[\"\'])(https?://[^\s<]+|www\.[^\s<]+)#i', function ($m) {
            $url = $m[1];
            $href = $url;
            if (strpos($href, 'http') !== 0) {
                $href = 'https://' . $href;
            }
            $safeHref = htmlspecialchars(filter_var($href, FILTER_SANITIZE_URL), ENT_QUOTES, 'UTF-8');
            $label = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
            return "<a href=\"{$safeHref}\" target=\"_blank\" rel=\"noopener noreferrer\">{$label}</a>";
        }, $content);

        // 5) Paragraphize
        $paragraphs = preg_split('/\r?\n\r?\n/', $content);
        $htmlParts = array_map(function ($p) {
            $p = trim($p);
            if ($p === '') return '';
            $p = nl2br($p);
            return '<p class="mb-1">' . $p . '</p>';
        }, $paragraphs);

        return implode("\n", array_filter($htmlParts));
    }

    /**
     * Render structured conditions (change/refund/baggage) into readable HTML summary
     */
    private function renderConditionsHtml($conditions)
    {
        $parts = [];

        // Fare brand name if available
        if (!empty($conditions['fare_brand_name'])) {
            $parts[] = '<strong>Fare Type:</strong> ' . htmlspecialchars($conditions['fare_brand_name']);
        }

        // Changes before departure - handle both null and array cases
        if (array_key_exists('change_before_departure', $conditions)) {
            $c = $conditions['change_before_departure'];
            if ($c === null) {
                $parts[] = '<strong>Changes:</strong> Not allowed';
            } elseif (is_array($c)) {
                $allowed = $c['allowed'] ?? false;
                $penalty = $c['penalty_amount'] ?? $c['penalty'] ?? null;
                $penCurrency = $c['penalty_currency'] ?? ($c['currency'] ?? '');
                $s = '<strong>Changes:</strong> ' . ($allowed ? '✓ Allowed' : '✗ Not allowed');
                if ($allowed && $penalty) {
                    $s .= ' (Fee: ' . strtoupper($penCurrency) . ' ' . number_format((float)$penalty, 2) . ')';
                }
                $parts[] = $s;
            }
        }

        // Refunds before departure - handle both null and array cases
        if (array_key_exists('refund_before_departure', $conditions)) {
            $r = $conditions['refund_before_departure'];
            if ($r === null) {
                $parts[] = '<strong>Refunds:</strong> Not allowed';
            } elseif (is_array($r)) {
                $allowed = $r['allowed'] ?? false;
                $penalty = $r['penalty_amount'] ?? $r['penalty'] ?? null;
                $penCurrency = $r['penalty_currency'] ?? ($r['currency'] ?? '');
                $s = '<strong>Refunds:</strong> ' . ($allowed ? '✓ Allowed' : '✗ Not allowed');
                if ($allowed && $penalty) {
                    $s .= ' (Fee: ' . strtoupper($penCurrency) . ' ' . number_format((float)$penalty, 2) . ')';
                }
                $parts[] = $s;
            }
        }

        // Slice-level conditions (seat selection, priority boarding, etc.)
        if (!empty($conditions['advance_seat_selection'])) {
            $parts[] = '<strong>Seat Selection:</strong> ✓ Included';
        } elseif (array_key_exists('advance_seat_selection', $conditions) && $conditions['advance_seat_selection'] === null) {
            $parts[] = '<strong>Seat Selection:</strong> Extra fee may apply';
        }
        
        if (!empty($conditions['priority_boarding'])) {
            $parts[] = '<strong>Priority Boarding:</strong> ✓ Included';
        }
        
        if (!empty($conditions['priority_check_in'])) {
            $parts[] = '<strong>Priority Check-in:</strong> ✓ Included';
        }

        // Baggage summary - use our extracted format
        if (!empty($conditions['baggage'])) {
            $baggage = $conditions['baggage'];
            $baggageParts = [];
            
            if (is_array($baggage)) {
                // Our new format from extractBaggageFromOffer
                if (isset($baggage['carry_on']) && $baggage['carry_on'] > 0) {
                    $baggageParts[] = $baggage['carry_on'] . ' carry-on';
                }
                if (isset($baggage['checked']) && $baggage['checked'] > 0) {
                    $baggageParts[] = $baggage['checked'] . ' checked bag' . ($baggage['checked'] > 1 ? 's' : '');
                }
                
                // Legacy format support
                if (empty($baggageParts)) {
                    foreach ($baggage as $b) {
                        if (is_array($b)) {
                            if (isset($b['count']) && isset($b['unit'])) {
                                $baggageParts[] = $b['count'] . ' ' . $b['unit'];
                            } elseif (isset($b['quantity']) && isset($b['type'])) {
                                $baggageParts[] = $b['quantity'] . ' ' . $b['type'];
                            } elseif (isset($b['description'])) {
                                $baggageParts[] = $b['description'];
                            }
                        }
                    }
                }
            }
            
            if (!empty($baggageParts)) {
                $parts[] = '<strong>Baggage:</strong> ' . implode(', ', array_map('htmlspecialchars', $baggageParts));
            }
        }

        // Amenities (from our new extraction)
        if (!empty($conditions['amenities'])) {
            $amenities = $conditions['amenities'];
            $amenityParts = [];
            
            if (!empty($amenities['wifi'])) {
                $wifiText = '✓ WiFi';
                if (!empty($amenities['wifi_cost']) && $amenities['wifi_cost'] !== 'n/a') {
                    $wifiText .= ' (' . $amenities['wifi_cost'] . ')';
                }
                $amenityParts[] = $wifiText;
            }
            
            if (!empty($amenities['power'])) {
                $amenityParts[] = '✓ Power outlets';
            }
            
            if (!empty($amenities['seat_pitch'])) {
                $amenityParts[] = $amenities['seat_pitch'] . '" seat pitch';
            }
            
            if (!empty($amenityParts)) {
                $parts[] = '<strong>Amenities:</strong> ' . implode(', ', $amenityParts);
            }
        }

        if (empty($parts)) return null;

        return '<div class="fare-conditions-summary">' . implode('<br/>', $parts) . '</div>';
    }

    /**
     * Extract baggage information from Duffel offer
     * Baggage is in slices[].segments[].passengers[].baggages[]
     */
    private function extractBaggageFromOffer($offer)
    {
        $baggageInfo = [
            'carry_on' => 0,
            'checked' => 0,
            'carry_on_details' => null,
            'checked_details' => null
        ];
        
        $slices = $offer['slices'] ?? [];
        foreach ($slices as $slice) {
            $segments = $slice['segments'] ?? [];
            foreach ($segments as $segment) {
                $passengers = $segment['passengers'] ?? [];
                foreach ($passengers as $pax) {
                    $baggages = $pax['baggages'] ?? [];
                    foreach ($baggages as $bag) {
                        $type = $bag['type'] ?? '';
                        $quantity = $bag['quantity'] ?? 0;
                        
                        if ($type === 'carry_on') {
                            $baggageInfo['carry_on'] = max($baggageInfo['carry_on'], $quantity);
                        } elseif ($type === 'checked') {
                            $baggageInfo['checked'] = max($baggageInfo['checked'], $quantity);
                        }
                    }
                    // Only need first passenger's baggage (they should all be the same)
                    break 3;
                }
            }
        }
        
        // Create readable descriptions
        if ($baggageInfo['carry_on'] > 0) {
            $baggageInfo['carry_on_details'] = $baggageInfo['carry_on'] . ' carry-on bag' . ($baggageInfo['carry_on'] > 1 ? 's' : '');
        }
        if ($baggageInfo['checked'] > 0) {
            $baggageInfo['checked_details'] = $baggageInfo['checked'] . ' checked bag' . ($baggageInfo['checked'] > 1 ? 's' : '');
        }
        
        return $baggageInfo;
    }

    /**
     * Extract cabin amenities from Duffel offer
     * Amenities are in slices[].segments[].passengers[].cabin.amenities
     */
    private function extractAmenitiesFromOffer($offer)
    {
        $amenities = [
            'wifi' => false,
            'wifi_cost' => null,
            'power' => false,
            'seat_pitch' => null,
            'seat_type' => null,
            'seat_legroom' => null
        ];
        
        $slices = $offer['slices'] ?? [];
        foreach ($slices as $slice) {
            $segments = $slice['segments'] ?? [];
            foreach ($segments as $segment) {
                $passengers = $segment['passengers'] ?? [];
                foreach ($passengers as $pax) {
                    $cabin = $pax['cabin'] ?? [];
                    $cabinAmenities = $cabin['amenities'] ?? [];
                    
                    // WiFi
                    if (isset($cabinAmenities['wifi'])) {
                        $wifi = $cabinAmenities['wifi'];
                        $amenities['wifi'] = !empty($wifi['available']);
                        $amenities['wifi_cost'] = $wifi['cost'] ?? null;
                    }
                    
                    // Power
                    if (isset($cabinAmenities['power'])) {
                        $amenities['power'] = !empty($cabinAmenities['power']['available']);
                    }
                    
                    // Seat
                    if (isset($cabinAmenities['seat'])) {
                        $seat = $cabinAmenities['seat'];
                        $amenities['seat_pitch'] = $seat['pitch'] ?? null;
                        $amenities['seat_type'] = $seat['type'] ?? null;
                        $amenities['seat_legroom'] = $seat['legroom'] ?? null;
                    }
                    
                    // Only need first segment's amenities
                    break 3;
                }
            }
        }
        
        return $amenities;
    }

    /**
     * Generate a unique key for fare family grouping based on conditions and price
     */
    private function generateFareFamilyKey($conditions, $fare)
    {
        $keyParts = [];

        // Include cabin class
        $keyParts[] = strtolower($fare['cabin_class'] ?? 'economy');

        // Include baggage conditions
        if (isset($conditions['baggage'])) {
            $baggage = $conditions['baggage'];
            $keyParts[] = $baggage['carry_on'] ?? 'no_carry_on';
            $keyParts[] = $baggage['checked'] ?? 'no_checked';
        } else {
            $keyParts[] = 'no_baggage_info';
        }

        // Include change/cancellation policies
        $keyParts[] = $conditions['change_before_departure'] ?? 'change_unknown';
        $keyParts[] = $conditions['refund_before_departure'] ?? 'refund_unknown';

        // Include price range to differentiate similar fares
        $price = $fare['raw_price'];
        if ($price < 200) {
            $keyParts[] = 'budget';
        } elseif ($price < 400) {
            $keyParts[] = 'standard';
        } elseif ($price < 800) {
            $keyParts[] = 'premium';
        } else {
            $keyParts[] = 'luxury';
        }

        // Normalize keyParts to strings to avoid array-to-string issues
        $normalize = function($v) {
            if (is_null($v)) return 'null';
            if (is_bool($v)) return $v ? '1' : '0';
            if (is_array($v)) return md5(json_encode($v)); // use a short stable hash for complex parts
            return (string)$v;
        };

        $stringParts = array_map($normalize, $keyParts);

        // Create a hash of the key parts to ensure uniqueness
        return md5(implode('|', $stringParts));
    }

    /**
     * Create descriptive fare name based on position, conditions, and price
     */
    private function createDescriptiveFareName($fare, $conditions, $index)
    {
        $price = $fare['raw_price'];
        $cabinClass = strtolower($fare['cabin_class'] ?? 'economy');

        // Use cabin class as base for premium cabins
        if ($cabinClass === 'first') {
            return 'First Class';
        } elseif ($cabinClass === 'business') {
            return 'Business Class';
        } elseif ($cabinClass === 'premium_economy') {
            return 'Premium Economy';
        }

        // For economy fares, create different names based on price ranges and conditions
        if ($cabinClass === 'economy' || $cabinClass === 'basic_economy') {
            // Check baggage allowances to differentiate
            $hasCarryOn = isset($conditions['baggage']['carry_on']) && !empty($conditions['baggage']['carry_on']) && $conditions['baggage']['carry_on'] !== 'not_permitted';
            $hasChecked = isset($conditions['baggage']['checked']) && !empty($conditions['baggage']['checked']) && $conditions['baggage']['checked'] !== 'not_permitted';
            $hasChanges = isset($conditions['change_before_departure']) && !empty($conditions['change_before_departure']) && $conditions['change_before_departure'] !== 'not_permitted';
            $hasRefund = isset($conditions['refund_before_departure']) && !empty($conditions['refund_before_departure']) && $conditions['refund_before_departure'] !== 'not_permitted';

            // Basic Economy (cheapest, most restrictive)
            if ($index === 0 && !$hasCarryOn && !$hasChecked && !$hasChanges) {
                return 'Basic Economy';
            }

            // Create price-based tiers to ensure uniqueness
            if ($price < 200) {
                return $hasCarryOn ? 'Economy Light' : 'Economy Basic';
            } elseif ($price < 250) {
                return $hasChecked ? 'Main Cabin' : 'Economy Standard';
            } elseif ($price < 300) {
                return $hasChanges ? 'Main Cabin Flex' : 'Economy Flex';
            } elseif ($price < 400) {
                return 'Premium Economy';
            } elseif ($price < 500) {
                return 'Premium Economy Plus';
            } else {
                return 'Business Economy';
            }
        }

        // Fallback
        return 'Economy Fare';
    }

    /**
     * Parse Duffel fare conditions to determine inclusions
     */
    private function parseDuffelFareConditions($conditions, $fare)
    {
        $inclusions = [
            'carry_on_bag' => false,
            'checked_bag' => false,
            'seat_selection' => false,
            'refundable' => false,
            'flexible' => false,
            'priority_boarding' => false,
            'priority_check_in' => false,
            'lounge_access' => false,
            'wifi' => false,
            'power' => false,
            'miles_earned' => '100%' // Default
        ];

        // Check for baggage allowances from our extracted format
        if (isset($conditions['baggage'])) {
            $baggageConditions = $conditions['baggage'];

            // New format from extractBaggageFromOffer
            if (isset($baggageConditions['carry_on'])) {
                $inclusions['carry_on_bag'] = $baggageConditions['carry_on'] > 0;
            }
            if (isset($baggageConditions['checked'])) {
                $inclusions['checked_bag'] = $baggageConditions['checked'] > 0;
            }
        }

        // Check for change/cancellation conditions
        // Handle array format from Duffel (e.g., {allowed: true, penalty_amount: "70.00"})
        if (isset($conditions['change_before_departure'])) {
            $changeConditions = $conditions['change_before_departure'];
            if (is_array($changeConditions)) {
                $inclusions['flexible'] = !empty($changeConditions['allowed']);
            } else {
                $inclusions['flexible'] = !empty($changeConditions) && $changeConditions !== 'not_permitted';
            }
        }

        if (isset($conditions['refund_before_departure'])) {
            $refundConditions = $conditions['refund_before_departure'];
            if (is_array($refundConditions)) {
                $inclusions['refundable'] = !empty($refundConditions['allowed']);
            } else {
                $inclusions['refundable'] = !empty($refundConditions) && $refundConditions !== 'not_permitted';
            }
        }

        // Check slice-level conditions
        if (!empty($conditions['advance_seat_selection'])) {
            $inclusions['seat_selection'] = true;
        }
        if (!empty($conditions['priority_boarding'])) {
            $inclusions['priority_boarding'] = true;
        }
        if (!empty($conditions['priority_check_in'])) {
            $inclusions['priority_check_in'] = true;
        }

        // Check amenities from our extracted format
        if (isset($conditions['amenities'])) {
            $amenities = $conditions['amenities'];
            if (!empty($amenities['wifi'])) {
                $inclusions['wifi'] = true;
            }
            if (!empty($amenities['power'])) {
                $inclusions['power'] = true;
            }
        }

        // Fallback: Check for seat selection in segment amenities if not found above
        if (!$inclusions['seat_selection']) {
            $hasSeatServices = false;
            foreach ($fare['slices'] ?? [] as $slice) {
                foreach ($slice['segments'] ?? [] as $segment) {
                    if (!empty($segment['passengers'])) {
                        foreach ($segment['passengers'] as $passenger) {
                            if (!empty($passenger['cabin']['amenities'])) {
                                foreach ($passenger['cabin']['amenities'] as $amenity) {
                                    if (isset($amenity['type']) && $amenity['type'] === 'seat') {
                                        $hasSeatServices = true;
                                        break 4;
                                    }
                                }
                            }
                        }
                    }
                }
            }
            $inclusions['seat_selection'] = $hasSeatServices;
        }

        // Determine miles earned based on price tier (simplified logic)
        $price = null;
        if (isset($fare['raw_price']) && is_numeric($fare['raw_price'])) {
            $price = (float)$fare['raw_price'];
        } elseif (isset($fare['price']) && is_numeric($fare['price'])) {
            $price = (float)$fare['price'];
        } elseif (isset($fare['total_amount']['amount']) && is_numeric($fare['total_amount']['amount'])) {
            $price = (float)$fare['total_amount']['amount'];
        }

        if ($price === null) {
            $inclusions['miles_earned'] = '50%';
        } elseif ($price > 2000) {
            $inclusions['miles_earned'] = '300%'; // First class
        } elseif ($price > 1000) {
            $inclusions['miles_earned'] = '150%'; // Business
        } elseif ($price > 500) {
            $inclusions['miles_earned'] = '125%'; // Premium economy
        } elseif ($price > 200) {
            $inclusions['miles_earned'] = '100%'; // Main cabin
        } else {
            $inclusions['miles_earned'] = '50%'; // Basic economy
        }

        return $inclusions;
    }

    /**
     * Determine fare family name based on conditions and price
     */
    private function determineFareFamilyName($fare, $conditions, $index, $totalFares)
    {
        $price = $fare['raw_price'];
        $cabinClass = strtolower($fare['cabin_class'] ?? 'economy');

        // Use cabin class as base
        if ($cabinClass === 'first') {
            return 'First Class';
        } elseif ($cabinClass === 'business') {
            return 'Business Class';
        } elseif ($cabinClass === 'premium_economy') {
            return 'Premium Economy';
        }

        // For economy fares, differentiate by conditions and price
        if ($cabinClass === 'economy' || $cabinClass === 'basic_economy') {
            // Check if this is a basic economy fare (usually cheapest, most restrictive)
            if ($index === 0 && $totalFares > 1) {
                return 'Basic Economy';
            } elseif ($index === 1 || ($price > 150 && $price < 400)) {
                return 'Main Cabin';
            } elseif ($price >= 400) {
                return 'Main Cabin Plus';
            }
        }

        // Fallback names based on position
        if ($index === 0) {
            return 'Economy Basic';
        } elseif ($index === 1) {
            return 'Economy Flex';
        } else {
            return 'Economy Premium';
        }
    }

    /**
     * Create a fare family structure
     */
    private function createFareFamily($flight, $name, $inclusions)
    {
        return [
            'id' => $flight['id'],
            'provider' => $flight['provider'],
            'name' => $name,
            'price' => $flight['price'],
            'raw_price' => $flight['raw_price'],
            'currency' => $flight['currency'],
            'inclusions' => $inclusions,
            'is_recommended' => false, // Will be set based on logic
            'flight_data' => $flight
        ];
    }

    /**
     * Process fare selection and redirect to booking
     */
    public function selectFare(Request $request, $provider, $fareId)
    {
        try {
            // Get selected fare from stored results
            $storedResults = session('flight_search_results', []);
            $selectedFare = null;

            foreach ($storedResults as $flight) {
                if ($flight['provider'] === $provider && $flight['id'] === $fareId) {
                    $selectedFare = $flight;
                    break;
                }
            }

            if (!$selectedFare) {
                return back()->withErrors(['error' => 'Selected fare not found.']);
            }

            // Store selected fare in session
            session(['selected_fare' => $selectedFare]);

            // Redirect to seat selection first, then to booking
            return redirect()->route('flight-seat-selection', ['provider' => $provider, 'flightId' => $fareId]);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Unable to process fare selection.']);
        }
    }

    /**
     * Show flight details (legacy route - redirects to fare selection)
     */
    public function showDetails($provider, $flightId)
    {
        return redirect()->route('flight-details', ['provider' => $provider, 'flightId' => $flightId]);
    }

    /**
     * Display flight grid
     */
    public function grid()
    {
        // Check if we have stored search results from a previous search
        $storedResults = session('flight_search_results', []);
        $storedSearchParams = session('flight_search_params', []);

        // Initialize multiway variables
        $isMultiway = false;
        $currentLeg = null;
        $totalLegs = null;

        if (!empty($storedResults) && !empty($storedSearchParams)) {
            // Use the stored search results and parameters
            $results = $storedResults;
            $searchParams = $storedSearchParams;
            $airlines = session('flight_search_airlines', []);
            $cabinClassesFormatted = session('flight_search_cabin_classes', []);
            $amenities = session('flight_search_amenities', []);
            $mealPlans = session('flight_search_meal_plans', []);
            
            // Check for multiway trip
            if (($searchParams['trip_type'] ?? '') === 'multiway') {
                $isMultiway = true;
                $pendingLegs = session('multiway.pending_legs', []);
                $selectedLegs = session('multiway.selected_legs', []);
                $currentLeg = count($selectedLegs) + 1;
                $totalLegs = $currentLeg + count($pendingLegs);
            }
        } else {
            // Fallback: Try to fetch flights for a popular route (JFK to LAX) if providers are configured
            $results = [];
            $searchParams = [];
            $airlines = [];

            try {
                // Default search parameters for popular route
                $defaultSearch = [
                    'origin' => 'JFK',
                    'destination' => 'LAX',
                    'departure_date' => now()->addDays(7)->format('Y-m-d'),
                    'passengers' => 1,
                    'cabin_class' => 'economy',
                ];

                $apiResults = $this->flightApiService->searchFlights($defaultSearch);
                $searchParams = $defaultSearch;

                // Process results similar to search method
                foreach ($apiResults as $provider => $providerResults) {
                    if (!is_array($providerResults) || empty($providerResults)) {
                        continue;
                    }

                    if ($provider === 'duffel' && isset($providerResults['data']['offers'])) {
                        foreach ($providerResults['data']['offers'] as $offer) {
                            $results[] = $this->formatDuffelFlight($offer, $provider);
                        }
                    }
                    elseif ($provider === 'amadeus' && isset($providerResults['data'])) {
                        foreach ($providerResults['data'] as $flight) {
                            $results[] = $this->formatAmadeusFlight($flight, $provider);
                        }
                    }
                }

                // Add dynamic images to each flight result
                foreach ($results as &$flight) {
                    $flight['images'] = $this->getFlightImages($flight);
                }

                // Group airlines
                foreach ($results as $flight) {
                    $code = $flight['airline_code'];
                    $name = $flight['airline_name'];
                    if (!isset($airlines[$code])) {
                        // Use Duffel logo if available, otherwise fallback to static logo
                        $logo = $flight['airline_logo'] ?? $this->getAirlineLogo($code);
                        $airlines[$code] = [
                            'code' => $code,
                            'name' => $name,
                            'count' => 0,
                            'logo' => $logo
                        ];
                    } elseif ($flight['airline_logo'] && !$airlines[$code]['logo']) {
                        // If we have a Duffel logo but the existing entry doesn't, update it
                        $airlines[$code]['logo'] = $flight['airline_logo'];
                    }
                    $airlines[$code]['count']++;
                }
                uasort($airlines, function($a, $b) {
                    return $b['count'] <=> $a['count'];
                });
                $airlines = array_slice($airlines, 0, 6);

                // For the grid page, add default filter data
                $cabinClassesFormatted = ['Economy', 'Premium Economy', 'Business Class', 'First Class'];
                $amenities = ['Free Wifi', 'Charging Ports', 'Entertainment', 'Blankets & Pillows', 'Adjustable headrests', 'Complimentary meals', 'Privacy dividers'];
                $mealPlans = ['All inclusive', 'Breakfast', 'Lunch', 'Dinner'];

            } catch (\Exception $e) {
                // If API search fails, results will be empty and view will show static content
                Log::info('Flight grid API search failed, showing static content: ' . $e->getMessage());
            }
        }

        // Get popular airports for the search form
        $popularAirports = Airport::where('is_active', true)->get();

        // Check for round trip state
        $isRoundTrip = ($searchParams['trip_type'] ?? 'oneway') === 'roundtrip' && !empty($searchParams['return_date']);
        $roundTripPhase = session('roundtrip.selection_phase', $isRoundTrip ? 'outbound' : null);
        $outboundFlight = session('roundtrip.outbound_flight');

        return view('flight-grid', compact('results', 'searchParams', 'airlines', 'cabinClassesFormatted', 'amenities', 'mealPlans', 'popularAirports', 'isMultiway', 'currentLeg', 'totalLegs', 'isRoundTrip', 'roundTripPhase', 'outboundFlight'));
    }

    /**
     * Display flight list
     */
    public function list(Request $request)
    {
        // Check if user is coming from a deal click with prefill parameters
        $prefillData = [];
        if ($request->has('prefill') && $request->prefill == 1) {
            $prefillData = [
                'origin' => $request->input('origin'),
                'destination' => $request->input('destination'),
                'departure_date' => $request->input('departure_date'),
                'return_date' => $request->input('return_date'),
                'adults' => $request->input('adults', 1),
                'trip_type' => $request->input('trip_type', 'round_trip'),
            ];
            
            // If we have prefill data, auto-trigger a search
            if (!empty($prefillData['origin']) && !empty($prefillData['destination'])) {
                // Store as search params and trigger an automatic search
                $searchParams = [
                    'origin' => strtoupper($prefillData['origin']),
                    'destination' => strtoupper($prefillData['destination']),
                    'departure_date' => $prefillData['departure_date'] ?? now()->addDays(7)->format('Y-m-d'),
                    'passengers' => $prefillData['adults'] ?? 1,
                    'cabin_class' => 'economy',
                ];
                
                // Redirect to search with parameters to perform actual search
                session(['flight_search_prefill' => $prefillData]);
            }
        }
        
        // Check if we have stored search results from a previous search
        $storedResults = session('flight_search_results', []);
        $storedSearchParams = session('flight_search_params', []);

        // Initialize multiway variables
        $isMultiway = false;
        $currentLeg = null;
        $totalLegs = null;

        if (!empty($storedResults) && !empty($storedSearchParams)) {
            // Use the stored search results and parameters
            $results = $storedResults;
            $searchParams = $storedSearchParams;
            $airlines = session('flight_search_airlines', []);
            $cabinClassesFormatted = session('flight_search_cabin_classes', []);
            $amenities = session('flight_search_amenities', []);
            $mealPlans = session('flight_search_meal_plans', []);
            
            // Check for multiway trip
            if (($searchParams['trip_type'] ?? '') === 'multiway') {
                $isMultiway = true;
                $pendingLegs = session('multiway.pending_legs', []);
                $selectedLegs = session('multiway.selected_legs', []);
                $currentLeg = count($selectedLegs) + 1;
                $totalLegs = $currentLeg + count($pendingLegs);
            }
        } else {
            // Fallback: Try to fetch flights for a popular route (JFK to LAX) if providers are configured
            $results = [];
            $searchParams = [];
            $airlines = [];

            try {
                // Default search parameters for popular route
                $defaultSearch = [
                    'origin' => 'JFK',
                    'destination' => 'LAX',
                    'departure_date' => now()->addDays(7)->format('Y-m-d'),
                    'passengers' => 1,
                    'cabin_class' => 'economy',
                ];

                $apiResults = $this->flightApiService->searchFlights($defaultSearch);
                $searchParams = $defaultSearch;

                // Process results similar to search method
                foreach ($apiResults as $provider => $providerResults) {
                    if (!is_array($providerResults) || empty($providerResults)) {
                        continue;
                    }

                    if ($provider === 'duffel' && isset($providerResults['data']['offers'])) {
                        foreach ($providerResults['data']['offers'] as $offer) {
                            $results[] = $this->formatDuffelFlight($offer, $provider);
                        }
                    }
                    elseif ($provider === 'amadeus' && isset($providerResults['data'])) {
                        foreach ($providerResults['data'] as $flight) {
                            $results[] = $this->formatAmadeusFlight($flight, $provider);
                        }
                    }
                }

                // Add dynamic images to each flight result
                foreach ($results as &$flight) {
                    $flight['images'] = $this->getFlightImages($flight);
                }

                // Group airlines
                foreach ($results as $flight) {
                    $code = $flight['airline_code'];
                    $name = $flight['airline_name'];
                    if (!isset($airlines[$code])) {
                        // Use Duffel logo if available, otherwise fallback to static logo
                        $logo = $flight['airline_logo'] ?? $this->getAirlineLogo($code);
                        $airlines[$code] = [
                            'code' => $code,
                            'name' => $name,
                            'count' => 0,
                            'logo' => $logo
                        ];
                    } elseif ($flight['airline_logo'] && !$airlines[$code]['logo']) {
                        // If we have a Duffel logo but the existing entry doesn't, update it
                        $airlines[$code]['logo'] = $flight['airline_logo'];
                    }
                    $airlines[$code]['count']++;
                }
                uasort($airlines, function($a, $b) {
                    return $b['count'] <=> $a['count'];
                });
                $airlines = array_slice($airlines, 0, 6);

                // For the list page, add default filter data
                $cabinClassesFormatted = ['Economy', 'Premium Economy', 'Business Class', 'First Class'];
                $amenities = ['Free Wifi', 'Charging Ports', 'Entertainment', 'Blankets & Pillows', 'Adjustable headrests', 'Complimentary meals', 'Privacy dividers'];
                $mealPlans = ['All inclusive', 'Breakfast', 'Lunch', 'Dinner'];

            } catch (\Exception $e) {
                // If API search fails, results will be empty and view will show static content
                Log::info('Flight list API search failed, showing static content: ' . $e->getMessage());
            }
        }

        // Get popular airports for the search form
        $popularAirports = Airport::where('is_active', true)->get();
        
        // Merge prefill data into search params for form pre-population
        if (!empty($prefillData)) {
            $searchParams = array_merge($searchParams, $prefillData);
            
            // Resolve origin airport details from IATA code
            if (!empty($prefillData['origin']) && empty($searchParams['origin_city'])) {
                $originAirport = Airport::where('iata', strtoupper($prefillData['origin']))->first();
                if ($originAirport) {
                    $searchParams['origin_city'] = $originAirport->city;
                    $searchParams['origin_airport'] = $originAirport->name;
                    $searchParams['origin_iata'] = $originAirport->iata;
                }
            }
            
            // Resolve destination airport details from IATA code
            if (!empty($prefillData['destination']) && empty($searchParams['destination_city'])) {
                $destAirport = Airport::where('iata', strtoupper($prefillData['destination']))->first();
                if ($destAirport) {
                    $searchParams['destination_city'] = $destAirport->city;
                    $searchParams['destination_airport'] = $destAirport->name;
                    $searchParams['destination_iata'] = $destAirport->iata;
                }
            }
        }

        // Check for round trip state
        $isRoundTrip = ($searchParams['trip_type'] ?? 'oneway') === 'roundtrip' && !empty($searchParams['return_date']);
        $roundTripPhase = session('roundtrip.selection_phase', $isRoundTrip ? 'outbound' : null);
        $outboundFlight = session('roundtrip.outbound_flight');

        return view('flight-list', compact('results', 'searchParams', 'airlines', 'cabinClassesFormatted', 'amenities', 'mealPlans', 'popularAirports', 'prefillData', 'isMultiway', 'currentLeg', 'totalLegs', 'isRoundTrip', 'roundTripPhase', 'outboundFlight'));
    }

    /**
     * Display flight booking form
     */
    public function booking($provider, $flightId)
    {
        try {
            // Check if this is a round trip booking
            $isRoundTrip = session('roundtrip_booking', false);
            $outboundFlight = null;
            $returnFlight = null;
            
            if ($isRoundTrip) {
                $outboundFlight = session('roundtrip_outbound');
                $returnFlight = session('roundtrip_return');
                
                // Use the outbound flight as the primary flight for booking
                if ($outboundFlight) {
                    $flight = $outboundFlight;
                } else {
                    // Fallback to fetching from API
                    $rawFlight = $this->flightApiService->getFlightDetails($provider, $flightId);
                    if (!$rawFlight) {
                        abort(404, 'Flight not found');
                    }
                    $flight = $provider === 'duffel' 
                        ? $this->formatDuffelFlight($rawFlight, $provider) 
                        : $this->formatAmadeusFlight($rawFlight, $provider);
                }
            } else {
                $rawFlight = $this->flightApiService->getFlightDetails($provider, $flightId);

                if (!$rawFlight) {
                    abort(404, 'Flight not found');
                }

                // Format the flight data similar to search results
                if ($provider === 'duffel') {
                    $flight = $this->formatDuffelFlight($rawFlight, $provider);
                } elseif ($provider === 'amadeus') {
                    $flight = $this->formatAmadeusFlight($rawFlight, $provider);
                } else {
                    abort(404, 'Unknown provider');
                }
            }

            // Store flight data in session for confirmation page
            session(['current_flight' => $flight, 'current_provider' => $provider]);

            // Get countries for the form
            $countries = Country::orderBy('name')->get();

            // Get enabled payment gateways
            $paymentGateways = \App\Models\PaymentGateway::where(function($query) {
                $query->where('enabled', true)->orWhere('is_active', true);
            })->get();

            // Get search params
            $searchParams = session('flight_search_params', []);

            // Calculate pricing for display
            $passengersCount = ($searchParams['adults'] ?? 1) + ($searchParams['children'] ?? 0) + ($searchParams['infants'] ?? 0);
            
            // For round trips, calculate combined pricing
            if ($isRoundTrip && $outboundFlight && $returnFlight) {
                $outboundPrice = floatval($outboundFlight['raw_price'] ?? 0);
                $returnPrice = floatval($returnFlight['raw_price'] ?? 0);
                $baseSubtotal = ($outboundPrice + $returnPrice) * $passengersCount;
            } else {
                $baseSubtotal = ($flight['raw_price'] ?? 0) * $passengersCount;
            }

            // Get markup rate and apply to base price (this is your profit margin)
            $markupRate = (float) \App\Models\Setting::getValue('flight_markup_rate', 0);
            $markupAmount = $baseSubtotal * ($markupRate / 100);
            
            // Subtotal shown to customer includes markup (markup is hidden in the fare)
            $subtotal = $baseSubtotal + $markupAmount;

            // Get selected seats and calculate seat fee
            $selectedSeats = session('selected_seats', []);
            $seatFee = 0;
            if (!empty($selectedSeats)) {
                // Handle both flat array and roundtrip nested structure
                if (isset($selectedSeats['outbound']) || isset($selectedSeats['return'])) {
                    // Round trip seats structure
                    foreach (['outbound', 'return'] as $leg) {
                        if (!empty($selectedSeats[$leg])) {
                            foreach ($selectedSeats[$leg] as $seat) {
                                $seatFee += floatval($seat['price'] ?? 0);
                            }
                        }
                    }
                } else {
                    // Flat array for one-way
                    foreach ($selectedSeats as $seat) {
                        $seatFee += floatval($seat['price'] ?? 0);
                    }
                }
            }

            // Get tax settings from database (tax is calculated on the marked-up subtotal)
            $taxRate = (float) \App\Models\Setting::getValue('flight_tax_rate', 0); // Default 0% if not set
            $taxAmount = $subtotal * ($taxRate / 100);

            // Get discount settings (discount is calculated on the marked-up subtotal)
            $hasDiscount = !empty(\App\Models\Setting::getValue('flight_discount_enabled', false));
            $discountRate = $hasDiscount ? (float) \App\Models\Setting::getValue('flight_discount_rate', 0) : 0;
            $discountAmount = $hasDiscount ? $subtotal * ($discountRate / 100) : 0;

            // Get service fee
            $fees = (float) \App\Models\Setting::getValue('tour_service_fee', 15.50);

            // Calculate total (including seat fee)
            $total = $subtotal + $taxAmount + $fees + $seatFee - $discountAmount;

            return view('flight-booking', compact(
                'flight', 'provider', 'countries', 'paymentGateways', 'searchParams',
                'subtotal', 'taxRate', 'taxAmount', 'fees', 'hasDiscount',
                'discountRate', 'discountAmount', 'total', 'seatFee', 'selectedSeats', 'passengersCount',
                'isRoundTrip', 'outboundFlight', 'returnFlight'
            ));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Unable to load booking details.']);
        }
    }

    /**
     * Display seat selection page
     */
    public function seatSelection($provider, $flightId)
    {
        try {
            // The $flightId parameter IS the offer_id from the URL
            $offerId = $flightId;

            // Get search params for passenger count
            $searchParams = session('flight_search_params', []);
            $totalPassengers = ($searchParams['adults'] ?? 1) + ($searchParams['children'] ?? 0) + ($searchParams['infants'] ?? 0);

            // Check if this is a round trip booking
            $isRoundTrip = session('roundtrip_booking', false);
            $roundTripLeg = 'outbound'; // Default
            $legLabel = 'Flight';
            
            if ($isRoundTrip) {
                $outboundFlight = session('roundtrip_outbound');
                $returnFlight = session('roundtrip_return');
                
                // Determine which leg we're selecting seats for
                if ($outboundFlight && $flightId === $outboundFlight['id']) {
                    $roundTripLeg = 'outbound';
                    $legLabel = 'Outbound Flight';
                } elseif ($returnFlight && $flightId === $returnFlight['id']) {
                    $roundTripLeg = 'return';
                    $legLabel = 'Return Flight';
                }
            }

            // Fetch full flight details from API to get correct pricing
            $rawFlight = $this->flightApiService->getFlightDetails($provider, $offerId);

            if (!$rawFlight) {
                abort(404, 'Flight not found');
            }

            // Format the flight data similar to search results
            if ($provider === 'duffel') {
                $flight = $this->formatDuffelFlight($rawFlight, $provider);
            } elseif ($provider === 'amadeus') {
                $flight = $this->formatAmadeusFlight($rawFlight, $provider);
            } else {
                abort(404, 'Unknown provider');
            }

            // Fetch and process seat map based on provider
            $processedCabins = [];
            $groupRecommendations = [];
            $noSeatMapMessage = null;
            
            Log::info('Seat selection - Getting seat map', [
                'provider' => $provider,
                'offer_id' => $offerId,
                'flight_id_param' => $flightId
            ]);

            if ($provider === 'duffel') {
                try {
                    if (empty($offerId)) {
                        throw new \Exception('Offer ID is missing from flight data');
                    }
                    
                    $rawSeatMaps = $this->flightApiService->getSeatMap($offerId);
                    Log::info('Duffel seat map response', [
                        'offer_id' => $offerId,
                        'has_data' => !empty($rawSeatMaps),
                        'data_count' => count($rawSeatMaps ?? [])
                    ]);
                    
                    if (!empty($rawSeatMaps)) {
                        // Process raw seat map data for custom UI
                        $processedCabins = $this->flightApiService->processDuffelSeatMap($rawSeatMaps);
                        
                        Log::info('Processed cabins', [
                            'cabin_count' => count($processedCabins),
                            'cabins' => array_keys($processedCabins)
                        ]);
                        
                        // Get group/family seating recommendations
                        if (!empty($processedCabins)) {
                            $groupRecommendations = $this->flightApiService->findGroupSeating($processedCabins, $totalPassengers);
                        }
                    } else {
                        $noSeatMapMessage = 'This airline does not provide digital seat selection. You can select your seats on the airline website after booking.';
                    }
                } catch (\Exception $e) {
                    Log::warning('Failed to fetch Duffel seat map: ' . $e->getMessage(), [
                        'offer_id' => $offerId,
                        'error' => $e->getMessage()
                    ]);
                    $noSeatMapMessage = 'Seat selection is not available for this flight. You can select your seats on the airline website after booking.';
                }
            } elseif ($provider === 'amadeus') {
                try {
                    if (empty($offerId)) {
                        throw new \Exception('Flight ID is missing from flight data');
                    }
                    
                    $rawSeatMaps = $this->flightApiService->getAmadeusSeatMap($offerId);
                    
                    if (!empty($rawSeatMaps)) {
                        $processedCabins = $this->flightApiService->processAmadeusSeatMap($rawSeatMaps);
                        if (!empty($processedCabins)) {
                            $groupRecommendations = $this->flightApiService->findGroupSeating($processedCabins, $totalPassengers);
                        }
                    } else {
                        $noSeatMapMessage = 'Seat selection is not available for this flight on Amadeus.';
                    }
                } catch (\Exception $e) {
                    Log::warning('Failed to fetch Amadeus seat map: ' . $e->getMessage());
                    $noSeatMapMessage = 'Seat selection is currently unavailable. You can select your seats on the airline website after booking.';
                }
            } else {
                $noSeatMapMessage = 'Seat selection is only available for Duffel and Amadeus flights.';
            }

            // Store flight data in session for the save method
            session([
                'current_flight' => $flight, 
                'current_provider' => $provider,
                'current_roundtrip_leg' => $isRoundTrip ? $roundTripLeg : null
            ]);

            return view('flight-seat-selection-custom', compact(
                'flight',
                'provider',
                'processedCabins',
                'groupRecommendations',
                'searchParams',
                'totalPassengers',
                'noSeatMapMessage',
                'isRoundTrip',
                'roundTripLeg',
                'legLabel'
            ));
        } catch (\Exception $e) {
            Log::error('Seat selection error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Unable to load seat selection. Proceeding to booking.']);
        }
    }

    /**
     * Save selected seats and proceed to booking
     */
    public function saveSeatSelection(Request $request)
    {
        $validated = $request->validate([
            'selected_seats' => 'nullable|json',
            'skip_seats' => 'nullable|boolean',
        ]);

        $selectedSeats = [];
        $flight = session('current_flight', []);
        $provider = session('current_provider', '');
        $searchParams = session('flight_search_params', []);
        $isRoundTrip = session('roundtrip_booking', false);
        $currentLeg = session('current_roundtrip_leg');

        // Parse and validate selected seats (unless skipping)
        if (!($validated['skip_seats'] ?? false) && !empty($validated['selected_seats'])) {
            $selectedSeats = json_decode($validated['selected_seats'], true) ?? [];

            // Validate seat selection against airline rules
            $passengers = [];
            $totalPassengers = ($searchParams['adults'] ?? 1) + ($searchParams['children'] ?? 0) + ($searchParams['infants'] ?? 0);
            
            for ($i = 0; $i < ($searchParams['adults'] ?? 1); $i++) {
                $passengers[] = ['type' => 'adult'];
            }
            for ($i = 0; $i < ($searchParams['children'] ?? 0); $i++) {
                $passengers[] = ['type' => 'child'];
            }
            for ($i = 0; $i < ($searchParams['infants'] ?? 0); $i++) {
                $passengers[] = ['type' => 'infant'];
            }

            try {
                $validationErrors = $this->flightApiService->validateSeatSelection($selectedSeats, $passengers);
                if (!empty($validationErrors)) {
                    return back()->withErrors(['seats' => implode(', ', $validationErrors)]);
                }
            } catch (\Exception $e) {
                Log::error('Seat validation error: ' . $e->getMessage());
            }
        }

        // Handle round trip seat selection
        if ($isRoundTrip && $currentLeg === 'outbound') {
            // Save outbound seats and redirect to return flight seat selection
            session(['roundtrip_outbound_seats' => $selectedSeats]);
            
            $returnFlight = session('roundtrip_return');
            if ($returnFlight) {
                $returnProvider = $returnFlight['provider'] ?? 'duffel';
                $returnFlightId = $returnFlight['id'];
                
                return redirect()->route('flight-seat-selection', [
                    'provider' => $returnProvider,
                    'flightId' => $returnFlightId
                ]);
            }
        }

        if ($isRoundTrip && $currentLeg === 'return') {
            // Save return seats
            session(['roundtrip_return_seats' => $selectedSeats]);
            
            // Combine both seat selections for booking
            $outboundSeats = session('roundtrip_outbound_seats', []);
            session(['selected_seats' => [
                'outbound' => $outboundSeats,
                'return' => $selectedSeats
            ]]);
        } else {
            // Single flight - store seats normally
            session(['selected_seats' => $selectedSeats]);
        }

        // Redirect to booking
        if ($flight && $provider) {
            return redirect()->route('flight-booking', ['provider' => $provider, 'flightId' => $flight['id']]);
        }

        return redirect()->route('flight-list')->withErrors(['error' => 'Unable to proceed with booking.']);
    }

    /**
     * Display flight booking confirmation
     */
    public function confirmation(Request $request)
    {
        Log::info('=== CONFIRMATION METHOD STARTED ===');
        Log::info('Request method: ' . $request->method());
        Log::info('Request URL: ' . $request->fullUrl());
        Log::info('All request data: ', $request->all());
        Log::info('Route parameters: ', $request->route() ? $request->route()->parameters() : []);
        Log::info('Authenticated user ID: ' . auth()->id());
        Log::info('Session ID: ' . session()->getId());
        Log::info('CSRF token in request: ' . $request->input('_token'));
        Log::info('Session CSRF token: ' . session()->token());

        // Server-side validation and booking persistence
        $flight = session('current_flight', []);
        $provider = session('current_provider', '');

        Log::info('Session flight data: ', ['exists' => !empty($flight), 'provider' => $provider]);

        // If session data is missing (JavaScript disabled), try to get flight from URL or stored results
        if (empty($flight)) {
            $provider = $request->route('provider') ?? session('current_provider', '');
            $flightId = $request->route('flightId') ?? session('selected_fare.id', '');

            Log::info('Trying to fetch flight from API', ['provider' => $provider, 'flightId' => $flightId]);

            if ($provider && $flightId) {
                try {
                    $rawFlight = $this->flightApiService->getFlightDetails($provider, $flightId);
                    Log::info('Raw flight data received: ', ['data' => $rawFlight]);

                    if ($rawFlight) {
                        if ($provider === 'duffel') {
                            $flight = $this->formatDuffelFlight($rawFlight, $provider);
                        } elseif ($provider === 'amadeus') {
                            $flight = $this->formatAmadeusFlight($rawFlight, $provider);
                        }
                        Log::info('Flight formatted successfully: ', ['flight' => $flight]);
                    } else {
                        Log::error('No flight data returned from API');
                    }
                } catch (\Exception $e) {
                    Log::error('Could not fetch flight details for confirmation: ' . $e->getMessage(), [
                        'provider' => $provider,
                        'flightId' => $flightId,
                        'exception' => $e->getMessage()
                    ]);
                }
            } else {
                Log::error('Missing provider or flightId for API call');
            }
        }

        if (empty($flight)) {
            Log::error('No flight data available, redirecting to index');
            return redirect()->route('index')->withErrors(['error' => 'No flight data found. Please start over.']);
        }

        Log::info('Flight data validated, proceeding with booking creation');

        Log::info('Starting rate limit check and validation');

        // Rate limit booking attempts per IP to avoid abuse
        $rateKey = 'booking:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            Log::warning('Rate limit exceeded for IP: ' . $request->ip());
            return back()->withErrors(['error' => 'Too many booking attempts. Please try again later.']);
        }
        RateLimiter::hit($rateKey, 60);

        Log::info('Rate limit passed, starting validation');

        try {
            // Basic validation for billing and passenger data
            $request->validate([
                'email' => 'required|email',
                'first_name' => 'nullable|string|max:255', // Made optional for testing
                'last_name' => 'nullable|string|max:255',  // Made optional for testing
                'phone' => 'nullable|string|max:50',
                'country' => 'nullable|integer|exists:countries,id',
                'address_line_1' => 'nullable|string|max:255',
                'passengers' => 'required|array|min:1',
                'passengers.*.first_name' => 'required|string|max:255',
                'passengers.*.last_name' => 'required|string|max:255',
                'passengers.*.age' => 'required|integer|min:0|max:120',
                'passengers.*.passenger_type' => 'nullable|string|in:infant,child,adult',
                'passengers.*.date_of_birth' => 'nullable|date',
                'passengers.*.gender' => 'nullable|in:male,female,other',
                'passengers.*.nationality' => 'nullable|integer|exists:countries,id',
                'passengers.*.passport_number' => 'nullable|string|max:50',
                'passengers.*.passport_country' => 'nullable|integer|exists:countries,id',
                'passengers.*.passport_expiry' => 'nullable|date|after:today',
                'Radio' => 'nullable|string',
                'coupon_code' => 'nullable|string',
            ]);
            Log::info('Validation passed successfully');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            return back()->withErrors($e->errors())->withInput();
        }

        $bookingData = $request->all();

        // Basic sanitization for names (remove tags and suspicious characters)
        $bookingData['first_name'] = isset($bookingData['first_name']) ? Str::title(preg_replace('/[^\pL\pN\s\-]/u', '', strip_tags($bookingData['first_name']))) : null;
        $bookingData['last_name'] = isset($bookingData['last_name']) ? Str::title(preg_replace('/[^\pL\pN\s\-]/u', '', strip_tags($bookingData['last_name']))) : null;

        // Normalize and compute passenger types from ages
        $passengers = $bookingData['passengers'] ?? [];
        if (!is_array($passengers)) {
            $passengers = [];
        }
        if (empty($passengers) || !is_array($passengers)) {
            return back()->withInput()->withErrors(['passengers' => 'Please provide passenger details.']);
        }

        $computedCounts = ['adult' => 0, 'child' => 0, 'infant' => 0];
        // Duplicate detection (same full name + age)
        $seen = [];
        foreach ($passengers as $idx => &$p) {
            // sanitize passenger name fields
            $p['first_name'] = isset($p['first_name']) ? Str::title(preg_replace('/[^\pL\pN\s\-]/u', '', strip_tags($p['first_name']))) : '';
            $p['last_name'] = isset($p['last_name']) ? Str::title(preg_replace('/[^\pL\pN\s\-]/u', '', strip_tags($p['last_name']))) : '';
            $age = isset($p['age']) ? intval($p['age']) : null;
            $ptype = 'adult';
            if ($age === null) {
                return back()->withInput()->withErrors(["passengers.{$idx}.age" => 'Age is required for each passenger.']);
            }
            if ($age <= 1) {
                $ptype = 'infant';
            } elseif ($age >= 2 && $age <= 17) {
                $ptype = 'child';
            } else {
                $ptype = 'adult';
            }
            $p['passenger_type'] = $ptype;
            // duplicate detection key
            $dupKey = strtolower(trim($p['first_name'] . '|' . $p['last_name'] . '|' . ($p['age'] ?? '')));
            if (isset($seen[$dupKey])) {
                return back()->withInput()->withErrors(['passengers' => 'Duplicate passenger detected: ' . $p['first_name'] . ' ' . $p['last_name']]);
            }
            $seen[$dupKey] = true;
            $computedCounts[$ptype]++;

            // Ensure passport expiry is after departure date
            if (!empty($p['passport_expiry']) && !empty($flight['departure_time'])) {
                $passportExpiry = strtotime($p['passport_expiry']);
                $departureTs = strtotime($flight['departure_time']);
                if ($passportExpiry <= $departureTs) {
                    return back()->withInput()->withErrors(["passengers.{$idx}.passport_expiry" => 'Passport expiry must be after flight departure date.']);
                }
            }
        }
        unset($p);

        // Compare against search params counts
        $sAdults = (int) (session('flight_search_params.adults') ?? 1);
        $sChildren = (int) (session('flight_search_params.children') ?? 0);
        $sInfants = (int) (session('flight_search_params.infants') ?? 0);

        if ($computedCounts['adult'] !== $sAdults || $computedCounts['child'] !== $sChildren || $computedCounts['infant'] !== $sInfants) {
            return back()->withInput()->withErrors(['passengers' => 'Passenger types/counts do not match the original search selection.']);
        }

        // Check if this is a round trip booking
        $isRoundTrip = session('roundtrip_booking', false);
        $outboundFlight = session('roundtrip_outbound');
        $returnFlight = session('roundtrip_return');

        // Pricing calculations
        $passengersCount = $sAdults + $sChildren + $sInfants;
        
        // For round trips, calculate combined pricing
        if ($isRoundTrip && $outboundFlight && $returnFlight) {
            $outboundPrice = floatval($outboundFlight['raw_price'] ?? 0);
            $returnPrice = floatval($returnFlight['raw_price'] ?? 0);
            $baseSubtotal = ($outboundPrice + $returnPrice) * $passengersCount;
        } else {
            $baseSubtotal = ($flight['raw_price'] ?? 0) * $passengersCount;
        }

        // Get markup rate and apply to base price (this is your profit margin)
        $markupRate = (float) \App\Models\Setting::getValue('flight_markup_rate', 0);
        $markupAmount = $baseSubtotal * ($markupRate / 100);
        
        // Subtotal shown to customer includes markup (markup is hidden in the fare)
        $subtotal = $baseSubtotal + $markupAmount;

        // Get selected seats and calculate seat fee
        $selectedSeats = session('selected_seats', []);
        $seatFee = 0;
        if (!empty($selectedSeats)) {
            if (isset($selectedSeats['outbound']) || isset($selectedSeats['return'])) {
                foreach (['outbound', 'return'] as $leg) {
                    if (!empty($selectedSeats[$leg])) {
                        foreach ($selectedSeats[$leg] as $seat) {
                            $seatFee += floatval($seat['price'] ?? 0);
                        }
                    }
                }
            } else {
                foreach ($selectedSeats as $seat) {
                    $seatFee += floatval($seat['price'] ?? 0);
                }
            }
        }

        // Get tax settings from database
        $taxRate = (float) \App\Models\Setting::getValue('flight_tax_rate', 0); // Default 0% if not set
        $taxAmount = $subtotal * ($taxRate / 100);

        // Get discount settings
        $hasDiscount = !empty(\App\Models\Setting::getValue('flight_discount_enabled', false));
        $discountRate = $hasDiscount ? (float) \App\Models\Setting::getValue('flight_discount_rate', 0) : 0;
        $discountAmount = $hasDiscount ? $subtotal * ($discountRate / 100) : 0;

        // Get service fee
        $fees = \App\Models\Setting::getValue('tour_service_fee', 89);

        // Calculate total (including seat fee)
        $total = $subtotal + $taxAmount + $fees + $seatFee - $discountAmount;

        Log::info('Creating booking from form submission', [
            'flight_id' => $flight['id'] ?? null,
            'provider' => $provider,
            'passenger_count' => count($passengers),
            'total_amount' => $total,
            'payment_method' => $bookingData['Radio'] ?? 'unknown',
            'is_round_trip' => $isRoundTrip,
            'seat_fee' => $seatFee
        ]);

        // Prepare return date for round trips
        $returnDate = null;
        if ($isRoundTrip && $returnFlight) {
            $returnDate = isset($returnFlight['departure_time']) ? date('Y-m-d', strtotime($returnFlight['departure_time'])) : null;
        } elseif (isset($flight['return_time'])) {
            $returnDate = date('Y-m-d', strtotime($flight['return_time']));
        }

        // Persist booking (status pending until payment confirmation)
        $booking = Booking::create([
            'user_id' => auth()->id() ?? null,
            'agent_id' => null,
            'bookable_type' => 'App\\Models\\Flight',
            'bookable_id' => $flight['id'] ?? 0,
            'departure_date' => isset($flight['departure_time']) ? date('Y-m-d', strtotime($flight['departure_time'])) : null,
            'return_date' => $returnDate,
            'status' => 'pending',
            'total_price' => $total,
            'currency_id' => null,
            'details' => [
                'flight_snapshot' => $flight,
                'provider' => $provider,
                'passengers' => $passengers,
                'is_round_trip' => $isRoundTrip,
                'outbound_flight' => $isRoundTrip ? $outboundFlight : null,
                'return_flight' => $isRoundTrip ? $returnFlight : null,
                'selected_seats' => $selectedSeats,
                'seat_fee' => $seatFee,
                'billing' => [
                    'first_name' => $bookingData['first_name'] ?? null,
                    'last_name' => $bookingData['last_name'] ?? null,
                    'email' => $bookingData['email'] ?? null,
                    'phone' => $bookingData['phone'] ?? null,
                    'address_line_1' => $bookingData['address_line_1'] ?? null,
                    'address_line_2' => $bookingData['address_line_2'] ?? null,
                    'city' => $bookingData['city'] ?? null,
                    'state' => $bookingData['state'] ?? null,
                    'zip_code' => $bookingData['zip_code'] ?? null,
                    'country_id' => $bookingData['country'] ?? null,
                ],
                'pricing' => [
                    'subtotal' => $subtotal,
                    'tax' => $taxAmount,
                    'discount' => $discountAmount,
                    'fees' => $fees,
                    'seat_fee' => $seatFee,
                    'total' => $total,
                ],
                'payment_method' => $bookingData['payment_method'] ?? $bookingData['Radio'] ?? null,
                'mpesa_phone' => $bookingData['mpesa_phone'] ?? null,
            ],
            'payment_gateway_id' => null,
        ]);

        Log::info('Booking created successfully', [
            'booking_id' => $booking->id,
            'payment_method' => $bookingData['payment_method'] ?? $bookingData['Radio'] ?? null
        ]);

        // Handle payment processing for server-side fallback (when JavaScript is disabled)
        $paymentMethod = $bookingData['payment_method'] ?? $bookingData['Radio'] ?? null;

        // Handle Stripe payment confirmation
        if (!empty($bookingData['stripe_payment_intent'])) {
            try {
                $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
                $pi = $stripe->paymentIntents->retrieve($bookingData['stripe_payment_intent']);
                
                if ($pi->status === 'succeeded') {
                    $booking->status = 'confirmed';
                    $details = $booking->details ?? [];
                    $details['payment'] = [
                        'provider' => 'stripe',
                        'payment_intent_id' => $bookingData['stripe_payment_intent'],
                        'amount_received' => ($pi->amount_received ?? $pi->amount) / 100,
                        'currency' => $pi->currency ?? null,
                        'paid_at' => date('c'),
                    ];
                    $booking->details = $details;
                    $booking->save();
                    
                    Log::info('Stripe payment confirmed', [
                        'booking_id' => $booking->id,
                        'payment_intent' => $bookingData['stripe_payment_intent']
                    ]);

                    // Create actual airline order to get PNR
                    try {
                        $selectedSeats = session('selected_seats', []);
                        
                        if ($provider === 'duffel') {
                            $orderResult = $this->flightApiService->createDuffelOrder(
                                $flight['id'],
                                $passengers,
                                $selectedSeats
                            );
                            
                            if ($orderResult) {
                                $booking->pnr = $orderResult['booking_reference'] ?? null;
                                $booking->order_id = $orderResult['id'] ?? null;
                                $booking->seat_details = $selectedSeats;
                                
                                // Update details with airline order info
                                $details = $booking->details ?? [];
                                $details['airline_order'] = [
                                    'order_id' => $orderResult['id'] ?? null,
                                    'booking_reference' => $orderResult['booking_reference'] ?? null,
                                    'created_at' => $orderResult['created_at'] ?? date('c'),
                                    'total_amount' => $orderResult['total_amount'] ?? null,
                                    'total_currency' => $orderResult['total_currency'] ?? null,
                                ];
                                $booking->details = $details;
                                $booking->save();
                                
                                Log::info('Airline order created successfully', [
                                    'booking_id' => $booking->id,
                                    'pnr' => $booking->pnr,
                                    'order_id' => $booking->order_id
                                ]);
                                
                                $bookingData['pnr'] = $booking->pnr;
                                $bookingData['airline_order_created'] = true;
                            }
                        } elseif ($provider === 'amadeus') {
                            // Prepare contact info from booking data
                            $contact = [
                                'email' => $bookingData['email'] ?? null,
                                'phone' => $bookingData['phone'] ?? null,
                            ];
                            
                            $orderResult = $this->flightApiService->createAmadeusOrder(
                                $flight['id'],
                                $passengers,
                                $contact,
                                $selectedSeats
                            );
                            
                            if ($orderResult) {
                                $booking->pnr = $orderResult['booking_reference'] ?? null;
                                $booking->order_id = $orderResult['id'] ?? null;
                                $booking->seat_details = $selectedSeats;
                                
                                // Update details with airline order info
                                $details = $booking->details ?? [];
                                $details['airline_order'] = [
                                    'order_id' => $orderResult['id'] ?? null,
                                    'booking_reference' => $orderResult['booking_reference'] ?? null,
                                    'created_at' => $orderResult['created_at'] ?? date('c'),
                                    'total_amount' => $orderResult['total_amount'] ?? null,
                                    'total_currency' => $orderResult['total_currency'] ?? null,
                                    'ticketing_deadline' => $orderResult['ticketing_deadline'] ?? null,
                                ];
                                $booking->details = $details;
                                $booking->save();
                                
                                // Issue tickets immediately after payment confirmation
                                try {
                                    $this->flightApiService->issueAmadeusTickets($orderResult['id']);
                                    
                                    $details = $booking->details ?? [];
                                    $details['airline_order']['ticketed'] = true;
                                    $details['airline_order']['ticketed_at'] = date('c');
                                    $booking->details = $details;
                                    $booking->save();
                                } catch (\Exception $ticketEx) {
                                    Log::warning('Amadeus ticket issuance failed - will retry later', [
                                        'booking_id' => $booking->id,
                                        'order_id' => $orderResult['id'],
                                        'error' => $ticketEx->getMessage()
                                    ]);
                                }
                                
                                Log::info('Amadeus order created successfully', [
                                    'booking_id' => $booking->id,
                                    'pnr' => $booking->pnr,
                                    'order_id' => $booking->order_id
                                ]);
                                
                                $bookingData['pnr'] = $booking->pnr;
                                $bookingData['airline_order_created'] = true;
                            }
                        }
                    } catch (\Exception $orderEx) {
                        Log::error('Failed to create airline order after payment', [
                            'booking_id' => $booking->id,
                            'error' => $orderEx->getMessage()
                        ]);
                        // Don't fail the whole booking - payment was successful, we can retry order creation later
                        $bookingData['airline_order_error'] = 'Payment successful but airline booking pending. Our team will process your booking shortly.';
                    }
                }
            } catch (\Exception $e) {
                Log::error('Stripe payment verification failed', [
                    'booking_id' => $booking->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // Handle Bank Transfer
        if ($paymentMethod === 'bank' || ($bookingData['payment_status'] ?? '') === 'pending_bank_transfer') {
            $booking->status = 'pending';
            $details = $booking->details ?? [];
            $details['payment'] = [
                'provider' => 'bank_transfer',
                'status' => 'pending',
                'awaiting_confirmation' => true,
                'created_at' => date('c'),
            ];
            $booking->details = $details;
            $booking->save();
            
            $bookingData['bank_transfer_pending'] = true;
            $bookingData['bank_message'] = 'Please transfer the payment to our bank account. Your booking will be confirmed once we receive payment.';
            
            Log::info('Bank transfer booking created', [
                'booking_id' => $booking->id
            ]);
        }

        if ($paymentMethod === 'mpesa' && !empty($bookingData['mpesa_phone'])) {
            try {
                // Convert USD to KES for M-Pesa (assuming 1 USD = 130 KES rate)
                $usdToKesRate = 130; // This should ideally come from a currency conversion API
                $amountInKes = round($total * $usdToKesRate);

                // M-Pesa limit is 450,000 KES - if over limit, force credit card
                $mpesaMaxLimit = 450000;
                if ($amountInKes > $mpesaMaxLimit) {
                    Log::info('Amount exceeds M-Pesa limit, switching to credit card', [
                        'booking_id' => $booking->id,
                        'amount_usd' => $total,
                        'amount_kes' => $amountInKes,
                        'limit' => $mpesaMaxLimit
                    ]);

                    $bookingData['payment_error'] = 'Amount exceeds M-Pesa payment limit (450,000 KES). Please use credit card payment.';
                    $bookingData['force_credit_card'] = true;
                } else {
                    Log::info('Processing M-Pesa payment server-side', [
                        'booking_id' => $booking->id,
                        'phone' => $bookingData['mpesa_phone'],
                        'amount_usd' => $total,
                        'amount_kes' => $amountInKes
                    ]);

                    // Call M-Pesa STK Push API with KES amount
                    $mpesaResponse = app(\App\Http\Controllers\PaymentController::class)->createMpesaPayment(new \Illuminate\Http\Request([
                        'amount' => $amountInKes,
                        'phone' => $bookingData['mpesa_phone'],
                        'booking_id' => $booking->id,
                        'account_reference' => $booking->id,
                        'callback_url' => url('/payment/mpesa/callback'),
                        'transaction_desc' => 'Flight booking payment'
                    ]));

                    $mpesaData = $mpesaResponse->getData(true);

                    if (isset($mpesaData['response'])) {
                        Log::info('M-Pesa STK Push initiated server-side', [
                            'booking_id' => $booking->id,
                            'response' => $mpesaData['response']
                        ]);

                        // Update booking with M-Pesa request details
                        $booking->details = array_merge($booking->details ?? [], [
                            'mpesa_request' => [
                                'checkout_request_id' => $mpesaData['response']['CheckoutRequestID'] ?? null,
                                'merchant_request_id' => $mpesaData['response']['MerchantRequestID'] ?? null,
                                'initiated_at' => date('c'),
                                'processed_server_side' => true,
                                'amount_kes' => $amountInKes,
                                'amount_usd' => $total
                            ]
                        ]);
                        $booking->save();

                        // Add success message for M-Pesa
                        $bookingData['mpesa_initiated'] = true;
                        $bookingData['mpesa_message'] = 'M-Pesa STK Push has been sent to your phone. Please complete the prompt to finish payment.';
                    } else {
                        Log::error('M-Pesa server-side payment failed', [
                            'booking_id' => $booking->id,
                            'response' => $mpesaData
                        ]);
                        $bookingData['payment_error'] = 'Failed to initiate M-Pesa payment. Please try again.';
                    }
                }
            } catch (\Exception $e) {
                Log::error('M-Pesa server-side payment error', [
                    'booking_id' => $booking->id,
                    'error' => $e->getMessage()
                ]);
                $bookingData['payment_error'] = 'Payment processing error. Please contact support.';
            }
        } elseif ($paymentMethod === 'credit-card') {
            // For credit card, we'd need server-side processing
            // For now, show a message that JavaScript is required
            $bookingData['payment_error'] = 'Credit card payments require JavaScript. Please enable JavaScript or use M-Pesa.';
        }

        // Clear rate limiter on successful booking
        try {
            RateLimiter::clear($rateKey);
        } catch (\Exception $e) {
            Log::warning('RateLimiter clear failed: ' . $e->getMessage());
        }

        // Update bookingData to include the computed passengers and pricing so view shows correct info
        $bookingData['passengers'] = $passengers;
        $bookingData['pricing'] = [
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'fees' => $fees,
            'total' => $total,
        ];

        return view('flight-booking-confirmation', compact('flight', 'provider', 'bookingData', 'booking'));
    }

    /**
     * Download boarding passes for a confirmed booking
     */
    public function downloadBoardingPasses($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);
        
        // Check if user owns this booking or is admin
        if (auth()->id() !== $booking->user_id && !auth()->user()?->is_admin) {
            abort(403, 'Unauthorized access to booking');
        }
        
        if ($booking->status !== 'confirmed') {
            return back()->withErrors(['error' => 'Booking must be confirmed to download boarding passes.']);
        }
        
        if (empty($booking->order_id)) {
            return back()->withErrors(['error' => 'No airline order found for this booking. Please contact support.']);
        }
        
        try {
            $boardingPasses = $this->flightApiService->getBoardingPasses($booking->order_id);
            
            if (empty($boardingPasses)) {
                return back()->withErrors(['error' => 'Boarding passes are not yet available. They typically become available 24-48 hours before departure.']);
            }
            
            // If there's only one boarding pass, download it directly
            if (count($boardingPasses) === 1) {
                $pass = $boardingPasses[0];
                $pdfContent = base64_decode($pass['document'] ?? '');
                $filename = 'boarding_pass_' . $booking->pnr . '.pdf';
                
                return response($pdfContent)
                    ->header('Content-Type', 'application/pdf')
                    ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
            }
            
            // Multiple boarding passes - create a zip file
            $zipFilename = 'boarding_passes_' . $booking->pnr . '.zip';
            $tempPath = storage_path('app/temp/' . $zipFilename);
            
            // Ensure temp directory exists
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }
            
            $zip = new \ZipArchive();
            if ($zip->open($tempPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
                foreach ($boardingPasses as $index => $pass) {
                    $passengerName = $pass['passenger_name'] ?? ('passenger_' . ($index + 1));
                    $pdfContent = base64_decode($pass['document'] ?? '');
                    $zip->addFromString('boarding_pass_' . Str::slug($passengerName) . '.pdf', $pdfContent);
                }
                $zip->close();
            }
            
            return response()->download($tempPath, $zipFilename)->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            Log::error('Failed to download boarding passes', [
                'booking_id' => $bookingId,
                'error' => $e->getMessage()
            ]);
            return back()->withErrors(['error' => 'Failed to retrieve boarding passes. Please try again later.']);
        }
    }

    /**
     * Create booking via AJAX and return booking id + pricing (JSON)
     */
    public function createBookingAjax(Request $request)
    {
        // Very similar to confirmation but returns JSON for client-side payment flows
        $flight = session('current_flight', []);
        $provider = session('current_provider', '');

        if (empty($flight)) {
            return response()->json(['error' => 'No flight data found. Please start over.'], 400);
        }

        $rateKey = 'booking:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            return response()->json(['error' => 'Too many booking attempts. Please try again later.'], 429);
        }
        RateLimiter::hit($rateKey, 60);

        $request->validate([
            'email' => 'required|email',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'country' => 'nullable|integer|exists:countries,id',
            'address_line_1' => 'nullable|string|max:255',
            'passengers' => 'required|array|min:1',
            'passengers.*.first_name' => 'required|string|max:255',
            'passengers.*.last_name' => 'required|string|max:255',
            'passengers.*.age' => 'required|integer|min:0|max:120',
            'passengers.*.passenger_type' => 'nullable|string|in:infant,child,adult',
            'passengers.*.date_of_birth' => 'nullable|date',
            'passengers.*.gender' => 'nullable|in:male,female,other',
            'passengers.*.nationality' => 'nullable|integer|exists:countries,id',
            'passengers.*.passport_number' => 'nullable|string|max:50',
            'passengers.*.passport_country' => 'nullable|integer|exists:countries,id',
            'passengers.*.passport_expiry' => 'nullable|date|after:today',
            'Radio' => 'nullable|string',
            'coupon_code' => 'nullable|string',
        ]);

        $bookingData = $request->all();
        $bookingData['first_name'] = isset($bookingData['first_name']) ? Str::title(preg_replace('/[^\pL\pN\s\-]/u', '', strip_tags($bookingData['first_name']))) : null;
        $bookingData['last_name'] = isset($bookingData['last_name']) ? Str::title(preg_replace('/[^\pL\pN\s\-]/u', '', strip_tags($bookingData['last_name']))) : null;

        $passengers = $bookingData['passengers'] ?? [];
        if (!is_array($passengers) || empty($passengers)) {
            return response()->json(['error' => 'Please provide passenger details.'], 400);
        }

        $computedCounts = ['adult' => 0, 'child' => 0, 'infant' => 0];
        $seen = [];
        foreach ($passengers as $idx => &$p) {
            $p['first_name'] = isset($p['first_name']) ? Str::title(preg_replace('/[^\pL\pN\s\-]/u', '', strip_tags($p['first_name']))) : '';
            $p['last_name'] = isset($p['last_name']) ? Str::title(preg_replace('/[^\pL\pN\s\-]/u', '', strip_tags($p['last_name']))) : '';
            $age = isset($p['age']) ? intval($p['age']) : null;
            if ($age === null) {
                return response()->json(['error' => "Age is required for passenger {$idx}"], 400);
            }
            if ($age <= 1) {
                $ptype = 'infant';
            } elseif ($age >= 2 && $age <= 17) {
                $ptype = 'child';
            } else {
                $ptype = 'adult';
            }
            $p['passenger_type'] = $ptype;
            $dupKey = strtolower(trim($p['first_name'] . '|' . $p['last_name'] . '|' . ($p['age'] ?? '')));
            if (isset($seen[$dupKey])) {
                return response()->json(['error' => 'Duplicate passenger detected: ' . $p['first_name'] . ' ' . $p['last_name']], 400);
            }
            $seen[$dupKey] = true;
            $computedCounts[$ptype]++;

            if (!empty($p['passport_expiry']) && !empty($flight['departure_time'])) {
                $passportExpiry = strtotime($p['passport_expiry']);
                $departureTs = strtotime($flight['departure_time']);
                if ($passportExpiry <= $departureTs) {
                    return response()->json(['error' => "Passport expiry must be after flight departure date for passenger {$idx}"], 400);
                }
            }
        }
        unset($p);

        $sAdults = (int) (session('flight_search_params.adults') ?? 1);
        $sChildren = (int) (session('flight_search_params.children') ?? 0);
        $sInfants = (int) (session('flight_search_params.infants') ?? 0);

        if ($computedCounts['adult'] !== $sAdults || $computedCounts['child'] !== $sChildren || $computedCounts['infant'] !== $sInfants) {
            return response()->json(['error' => 'Passenger types/counts do not match the original search selection.'], 400);
        }

        $passengersCount = $sAdults + $sChildren + $sInfants;
        $subtotal = ($flight['raw_price'] ?? 0) * $passengersCount;
        $tax = 0; // Removed tax for testing
        $hasCoupon = !empty($bookingData['coupon_code']);
        $discount = $hasCoupon ? $tax : 0;
        // Fetch service fee from database tour_service_fee setting
        $fees = \App\Models\Setting::getValue('tour_service_fee', 25);
        $total = $subtotal + $tax + $fees - $discount;

        $booking = Booking::create([
            'user_id' => auth()->id() ?? null,
            'agent_id' => null,
            'bookable_type' => 'App\\Models\\Flight',
            'bookable_id' => $flight['id'] ?? 0,
            'departure_date' => isset($flight['departure_time']) ? date('Y-m-d', strtotime($flight['departure_time'])) : null,
            'return_date' => isset($flight['return_time']) ? date('Y-m-d', strtotime($flight['return_time'])) : null,
            'status' => 'pending',
            'total_price' => $total,
            'currency_id' => null,
            'details' => [
                'flight_snapshot' => $flight,
                'provider' => $provider,
                'passengers' => $passengers,
                'billing' => [
                    'first_name' => $bookingData['first_name'] ?? null,
                    'last_name' => $bookingData['last_name'] ?? null,
                    'email' => $bookingData['email'] ?? null,
                    'phone' => $bookingData['phone'] ?? null,
                ],
                'pricing' => [
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'discount' => $discount,
                    'fees' => $fees,
                    'total' => $total,
                ],
            ],
            'payment_gateway_id' => null,
        ]);

        try {
            RateLimiter::clear($rateKey);
        } catch (\Exception $e) {
            Log::warning('RateLimiter clear failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'booking_id' => $booking->id,
            'total' => round($total, 2),
            'total_cents' => (int) round($total * 100),
            'currency' => $flight['currency'] ?? 'USD',
        ]);
    }

    /**
     * Return booking status for polling
     */
    public function bookingStatusAjax($bookingId)
    {
        $booking = Booking::find($bookingId);
        if (!$booking) {
            return response()->json(['error' => 'Booking not found'], 404);
        }
        return response()->json([
            'status' => $booking->status,
            'details' => $booking->details ?? null,
        ]);
    }

    /**
     * Get deterministic seat count based on flight ID
     * This ensures consistent seat counts across different views
     */
    private function getDeterministicSeatCount($flightId)
    {
        // Use a hash of the flight ID to generate a consistent seat count
        $hash = crc32($flightId);
        // Generate a seat count between 8 and 45
        $seatCount = 8 + (abs($hash) % 38);
        return $seatCount;
    }

    /**
     * Get airline logo path based on airline code
     */
    private function getAirlineLogo($airlineCode)
    {
        // Map specific airline codes to unique logo files (6 logos available)
        $logoMap = [
            // Priority Airlines - Each gets unique logo
            'AA' => 'flight-company-01.svg', // American Airlines
            'BA' => 'flight-company-02.svg', // British Airways
            'HA' => 'flight-company-03.svg', // Hawaiian Airlines
            'AS' => 'flight-company-04.svg', // Alaska Airlines
            'IB' => 'flight-company-05.svg', // Iberia
            'DD' => 'flight-company-06.svg', // Duffel Airways

            // Other North American Airlines
            'UA' => 'flight-company-02.svg', // United Airlines
            'DL' => 'flight-company-03.svg', // Delta
            'WN' => 'flight-company-04.svg', // Southwest Airlines
            'B6' => 'flight-company-05.svg', // JetBlue
            'NK' => 'flight-company-06.svg', // Spirit Airlines
            'F9' => 'flight-company-01.svg', // Frontier Airlines
            'AC' => 'flight-company-02.svg', // Air Canada
            'FI' => 'flight-company-03.svg', // Icelandair

            // European Airlines
            'LH' => 'flight-company-03.svg', // Lufthansa
            'AF' => 'flight-company-04.svg', // Air France
            'KL' => 'flight-company-05.svg', // KLM
            'LX' => 'flight-company-06.svg', // Swiss International
            'OS' => 'flight-company-01.svg', // Austrian Airlines
            'SN' => 'flight-company-02.svg', // Brussels Airlines
            'TP' => 'flight-company-03.svg', // TAP Air Portugal
            'VY' => 'flight-company-04.svg', // Vueling
            'FR' => 'flight-company-05.svg', // Ryanair
            'U2' => 'flight-company-06.svg', // EasyJet
            'TK' => 'flight-company-01.svg', // Turkish Airlines
            'AT' => 'flight-company-02.svg', // Royal Air Maroc

            // Middle East & Asia
            'EK' => 'flight-company-03.svg', // Emirates
            'QR' => 'flight-company-04.svg', // Qatar Airways
            'SQ' => 'flight-company-05.svg', // Singapore Airlines
            'AI' => 'flight-company-06.svg', // Air India
            'VS' => 'flight-company-01.svg', // Virgin Atlantic
            'AZ' => 'flight-company-02.svg', // Alitalia

            // Duffel variants
            'DU' => 'flight-company-06.svg', // Duffel Airways alternative
            'D' => 'flight-company-06.svg',  // Single letter D for Duffel
            'DUFFEL' => 'flight-company-06.svg', // Duffel full name
            'XX' => 'flight-company-05.svg', // Unknown/Test airlines
        ];

        $upperCode = strtoupper($airlineCode);

        if (isset($logoMap[$upperCode])) {
            return 'build/img/flight/' . $logoMap[$upperCode];
        }

        // For unknown airlines, use a deterministic hash based on ASCII values
        // This ensures the same code always gets the same logo
        $codeSum = 0;
        for ($i = 0; $i < strlen($upperCode); $i++) {
            $codeSum += ord($upperCode[$i]);
        }

        $availableLogos = [
            'flight-company-01.svg',
            'flight-company-02.svg',
            'flight-company-03.svg',
            'flight-company-04.svg',
            'flight-company-05.svg',
            'flight-company-06.svg'
        ];

        $index = $codeSum % count($availableLogos);
        return 'build/img/flight/' . $availableLogos[$index];
    }

    /**
     * Get dynamic flight images based on route, airline, and destination
     */
    private function getFlightImages($flight)
    {
        $images = [];

        // Priority 1: Try to get real destination images from Unsplash API
        $destinationImages = $this->imageService->getDestinationImages($flight['destination_code']);
        if (!empty($destinationImages)) {
            $images = array_merge($images, $destinationImages);
        }

        // Priority 2: Try origin airport if destination failed
        if (empty($images)) {
            $originImages = $this->imageService->getDestinationImages($flight['origin_code']);
            if (!empty($originImages)) {
                $images = array_merge($images, $originImages);
            }
        }

        // Priority 3: Try flight/airplane images from Unsplash
        if (empty($images)) {
            $flightImage = $this->imageService->getFlightImage();
            if ($flightImage) {
                $images[] = $flightImage;
            }
        }

        // Fallback to local images if API fails or is not configured
        if (empty($images)) {
            // Map major airports to destination images (local fallbacks)
            $airportImageMap = [
                // North America
                'JFK' => 'destination-01.jpg', // New York
                'LGA' => 'destination-01.jpg', // New York
                'EWR' => 'destination-01.jpg', // New York
                'LAX' => 'destination-02.jpg', // Los Angeles
                'ORD' => 'destination-03.jpg', // Chicago
                'DFW' => 'destination-04.jpg', // Dallas
                'DEN' => 'destination-05.jpg', // Denver
                'LAS' => 'destination-06.jpg', // Las Vegas
                'MIA' => 'destination-07.jpg', // Miami
                'SEA' => 'destination-08.jpg', // Seattle
                'BOS' => 'destination-09.jpg', // Boston
                'ATL' => 'destination-10.jpg', // Atlanta
                'PHX' => 'destination-11.jpg', // Phoenix
                'SFO' => 'destination-12.jpg', // San Francisco
                'IAH' => 'destination-13.jpg', // Houston
                'MCO' => 'destination-14.jpg', // Orlando
                'MSP' => 'destination-15.jpg', // Minneapolis
                'DTW' => 'destination-16.jpg', // Detroit
                'CLT' => 'destination-17.jpg', // Charlotte
                'SAN' => 'destination-18.jpg', // San Diego
                'BNA' => 'destination-19.jpg', // Nashville
                'MSY' => 'destination-20.jpg', // New Orleans

                // Europe
                'LHR' => 'destination-21.jpg', // London
                'LGW' => 'destination-21.jpg', // London
                'DUB' => 'destination-30.jpg', // Dublin
                'EDI' => 'destination-31.jpg', // Edinburgh
                'CDG' => 'destination-32.jpg', // Paris
                'FRA' => 'destination-33.jpg', // Frankfurt
                'AMS' => 'destination-34.jpg', // Amsterdam
                'FCO' => 'destination-35.jpg', // Rome
                'BCN' => 'destination-36.jpg', // Barcelona
                'MAD' => 'destination-37.jpg', // Madrid
                'MUC' => 'destination-38.jpg', // Munich
                'ZRH' => 'destination-39.jpg', // Zurich

                // Asia
                'HND' => 'destination-40.jpg', // Tokyo
                'NRT' => 'destination-40.jpg', // Tokyo
                'SIN' => 'destination-41.jpg', // Singapore
                'ICN' => 'destination-42.jpg', // Seoul
                'DXB' => 'destination-43.jpg', // Dubai
                'AUH' => 'destination-43.jpg', // Abu Dhabi
                'BKK' => 'destination-44.jpg', // Bangkok
                'HKG' => 'destination-45.jpg', // Hong Kong
                'PVG' => 'destination-46.jpg', // Shanghai
                'PEK' => 'destination-46.jpg', // Beijing
                'BOM' => 'destination-47.jpg', // Mumbai
            ];

            // Priority 1: Destination airport image
            if (isset($airportImageMap[$flight['destination_code']])) {
                $images[] = 'build/img/destination/' . $airportImageMap[$flight['destination_code']];
            }

            // Priority 2: Origin airport image (if destination not found)
            if (empty($images) && isset($airportImageMap[$flight['origin_code']])) {
                $images[] = 'build/img/destination/' . $airportImageMap[$flight['origin_code']];
            }

            // Priority 3: Airline-specific images (if available)
            $airlineImageMap = [
                'AA' => ['flight-01.jpg', 'flight-02.jpg'], // American Airlines
                'BA' => ['flight-03.jpg', 'flight-04.jpg'], // British Airways
                'DL' => ['flight-05.jpg', 'flight-06.jpg'], // Delta
                'UA' => ['flight-07.jpg', 'flight-08.jpg'], // United
                'LH' => ['flight-09.jpg', 'flight-10.jpg'], // Lufthansa
                'AF' => ['flight-11.jpg', 'flight-12.jpg'], // Air France
                'KL' => ['flight-13.jpg'], // KLM
            ];

            if (isset($airlineImageMap[$flight['airline_code']])) {
                foreach ($airlineImageMap[$flight['airline_code']] as $img) {
                    $images[] = 'build/img/flight/' . $img;
                }
            }

            // Priority 4: Aircraft type images (if available)
            $aircraftImageMap = [
                'Boeing 737' => ['flight-01.jpg'],
                'Boeing 777' => ['flight-02.jpg'],
                'Boeing 787' => ['flight-03.jpg'],
                'Airbus A320' => ['flight-04.jpg'],
                'Airbus A330' => ['flight-05.jpg'],
                'Airbus A350' => ['flight-06.jpg'],
                'Airbus A380' => ['flight-07.jpg'],
            ];

            if (isset($aircraftImageMap[$flight['aircraft_type']])) {
                foreach ($aircraftImageMap[$flight['aircraft_type']] as $img) {
                    $images[] = 'build/img/flight/' . $img;
                }
            }

            // Fallback: Random flight images if no specific ones found
            if (empty($images)) {
                $availableFlightImages = [
                    'flight-01.jpg', 'flight-02.jpg', 'flight-03.jpg', 'flight-04.jpg',
                    'flight-05.jpg', 'flight-06.jpg', 'flight-07.jpg', 'flight-08.jpg',
                    'flight-09.jpg', 'flight-10.jpg', 'flight-11.jpg', 'flight-12.jpg',
                    'flight-13.jpg'
                ];

                // Use destination code hash to consistently select images
                $hash = crc32($flight['destination_code']);
                $startIndex = abs($hash) % (count($availableFlightImages) - 2);
                $images = [
                    'build/img/flight/' . $availableFlightImages[$startIndex],
                    'build/img/flight/' . $availableFlightImages[$startIndex + 1]
                ];
            }
        }

        // Ensure we have at least 2 images for the carousel
        while (count($images) < 2) {
            $availableFlightImages = [
                'flight-01.jpg', 'flight-02.jpg', 'flight-03.jpg', 'flight-04.jpg',
                'flight-05.jpg', 'flight-06.jpg', 'flight-07.jpg', 'flight-08.jpg',
                'flight-09.jpg', 'flight-10.jpg', 'flight-11.jpg', 'flight-12.jpg',
                'flight-13.jpg'
            ];
            $randomImage = 'build/img/flight/' . $availableFlightImages[array_rand($availableFlightImages)];
            if (!in_array($randomImage, $images)) {
                $images[] = $randomImage;
            }
        }

        return array_slice($images, 0, 4); // Return up to 4 images
    }

    /**
     * Get cheapest prices for all dates in a given month
     * Called when user opens the departure date picker
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCheapestDates(Request $request)
    {
        $request->validate([
            'origin' => 'required|string',
            'destination' => 'required|string',
            'month' => 'required|date_format:Y-m',
            'passengers' => 'nullable|integer|min:1',
            'cabin_class' => 'nullable|string'
        ]);

        try {
            $origin = $request->get('origin');
            $destination = $request->get('destination');
            $month = $request->get('month'); // Format: 2026-01
            $passengers = $request->get('passengers', 1);
            $cabinClass = $request->get('cabin_class', 'economy');

            // Parse the month to get start and end dates
            $startDate = \Carbon\Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            $endDate = $startDate->clone()->endOfMonth();

            // Get cheapest prices for each date in the month
            $cheapestPrices = $this->flightApiService->getCheapestPricesForMonth([
                'origin' => $origin,
                'destination' => $destination,
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'passengers' => $passengers,
                'cabin_class' => $cabinClass
            ]);

            // Ensure returned prices only include dates within the requested month (safety filter)
            $filteredPrices = [];
            foreach ($cheapestPrices as $dateKey => $value) {
                if (strpos($dateKey, $month) === 0) {
                    $filteredPrices[$dateKey] = $value;
                } else {
                    Log::warning("getCheapestDates: price for {$dateKey} does not match requested month {$month}", ['returned_date' => $dateKey, 'month' => $month]);
                }
            }

            return response()->json([
                'success' => true,
                'month' => $month,
                'prices' => $filteredPrices
            ]);
        } catch (\Exception $e) {
            Log::error('Get Cheapest Dates Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Unable to fetch price data'
            ], 400);
        }
    }

    /**
     * Verify/confirm price by making a real-time search for a specific date
     * Called when user clicks on a date with a displayed price
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyFlightPrice(Request $request)
    {
        $request->validate([
            'origin' => 'required|string',
            'destination' => 'required|string',
            'departure_date' => 'required|date_format:Y-m-d',
            'passengers' => 'nullable|integer|min:1',
            'cabin_class' => 'nullable|string',
            'return_date' => 'nullable|date_format:Y-m-d'
        ]);

        try {
            $searchParams = [
                'origin' => $request->get('origin'),
                'destination' => $request->get('destination'),
                'departure_date' => $request->get('departure_date'),
                'passengers' => $request->get('passengers', 1),
                'cabin_class' => $request->get('cabin_class', 'economy'),
                'return_date' => $request->get('return_date')
            ];

            // Make real-time search to confirm price
            $results = $this->flightApiService->searchFlights($searchParams);

            // Extract price information from results
            $cheapestPrice = null;
            if (isset($results['duffel']) && !empty($results['duffel'])) {
                // Duffel returns offers nested in data.offers
                $offers = $results['duffel']['data']['offers'] ?? $results['duffel']['data'] ?? $results['duffel']['offers'] ?? [];
                if (!empty($offers)) {
                    // Sort by total_amount to find cheapest
                    usort($offers, function($a, $b) {
                        $priceA = $a['total_amount']['amount'] ?? PHP_INT_MAX;
                        $priceB = $b['total_amount']['amount'] ?? PHP_INT_MAX;
                        return $priceA <=> $priceB;
                    });
                    $cheapestPrice = $offers[0];
                }
            }

            if (!$cheapestPrice) {
                return response()->json([
                    'success' => false,
                    'error' => 'No flights available for this date'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'price' => [
                    'amount' => $cheapestPrice['total_amount']['amount'] ?? null,
                    'currency' => $cheapestPrice['total_amount']['currency'] ?? 'USD',
                    'departure_date' => $searchParams['departure_date'],
                    'offer_id' => $cheapestPrice['id'] ?? null
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Verify Flight Price Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Unable to verify flight price'
            ], 400);
        }
    }

    /**
     * Create a demo seat map for testing and fallback purposes
     * This shows a realistic seat configuration without API data
     */
    private function createDemoSeatMap()
    {
        $processedCabins = [];

        // Economy Class - Standard aircraft configuration
        $processedCabins['economy'] = [
            'cabin_class' => 'economy',
            'rows' => [],
            'stats' => [
                'total' => 0,
                'available' => 0,
                'occupied' => 0,
            ]
        ];

        // Create 35 rows of economy seats
        for ($rowNum = 1; $rowNum <= 35; $rowNum++) {
            $row = [
                'row_number' => $rowNum,
                'sections' => []
            ];

            // First section (A, B, C)
            $section1 = ['name' => 'left', 'seats' => []];
            foreach (['A', 'B', 'C'] as $letter) {
                $seatId = $rowNum . $letter;
                $isOccupied = rand(1, 100) <= 12;
                
                $seatInfo = [
                    'designator' => $seatId,
                    'position_in_cabin' => 'window',
                    'available' => !$isOccupied,
                    'services' => [],
                    'characteristics' => []
                ];

                if (!$isOccupied) {
                    $seatInfo['service_id'] = 'seat_' . $seatId;
                    $seatInfo['price'] = ['amount' => 0];
                    $seatInfo['currency'] = 'USD';
                }

                $section1['seats'][] = $seatInfo;
                $processedCabins['economy']['stats']['total']++;
                if (!$isOccupied) {
                    $processedCabins['economy']['stats']['available']++;
                } else {
                    $processedCabins['economy']['stats']['occupied']++;
                }
            }

            // Second section (D, E, F)
            $section2 = ['name' => 'right', 'seats' => []];
            foreach (['D', 'E', 'F'] as $letter) {
                $seatId = $rowNum . $letter;
                $isOccupied = rand(1, 100) <= 12;
                
                $seatInfo = [
                    'designator' => $seatId,
                    'position_in_cabin' => 'window',
                    'available' => !$isOccupied,
                    'services' => [],
                    'characteristics' => []
                ];

                if (!$isOccupied) {
                    $seatInfo['service_id'] = 'seat_' . $seatId;
                    $seatInfo['price'] = ['amount' => 0];
                    $seatInfo['currency'] = 'USD';
                }

                $section2['seats'][] = $seatInfo;
                $processedCabins['economy']['stats']['total']++;
                if (!$isOccupied) {
                    $processedCabins['economy']['stats']['available']++;
                } else {
                    $processedCabins['economy']['stats']['occupied']++;
                }
            }

            $row['sections'][] = $section1;
            $row['sections'][] = $section2;
            $processedCabins['economy']['rows'][] = $row;
        }

        // Business Class - Premium seating
        $processedCabins['business'] = [
            'cabin_class' => 'business',
            'rows' => [],
            'stats' => [
                'total' => 0,
                'available' => 0,
                'occupied' => 0,
            ]
        ];

        for ($rowNum = 1; $rowNum <= 12; $rowNum++) {
            $row = [
                'row_number' => $rowNum,
                'sections' => []
            ];

            $section = ['name' => 'business', 'seats' => []];
            foreach (['A', 'B'] as $letter) {
                $seatId = $rowNum . $letter;
                $isOccupied = rand(1, 100) <= 20;
                
                $seatInfo = [
                    'designator' => $seatId,
                    'position_in_cabin' => 'aisle',
                    'available' => !$isOccupied,
                    'services' => [],
                    'characteristics' => ['extra_legroom']
                ];

                if (!$isOccupied) {
                    $seatInfo['service_id'] = 'seat_' . $seatId;
                    $seatInfo['price'] = ['amount' => 150];
                    $seatInfo['currency'] = 'USD';
                }

                $section['seats'][] = $seatInfo;
                $processedCabins['business']['stats']['total']++;
                if (!$isOccupied) {
                    $processedCabins['business']['stats']['available']++;
                } else {
                    $processedCabins['business']['stats']['occupied']++;
                }
            }

            $row['sections'][] = $section;
            $processedCabins['business']['rows'][] = $row;
        }

        return $processedCabins;
    }

    /**
     * Test Seat Map API - Display form
     */
    public function testSeatMapApi()
    {
        return view('debug.seat-map-test');
    }

    /**
     * Test Seat Map API - Process request
     */
    public function testSeatMapApiPost(Request $request)
    {
        $validated = $request->validate([
            'provider' => 'required|in:duffel,amadeus',
            'offer_id' => 'required|string',
        ]);

        $provider = $validated['provider'];
        $offerId = $validated['offer_id'];
        $results = [];
        $errors = [];

        try {
            if ($provider === 'duffel') {
                Log::info('Testing Duffel Seat Map API', ['offer_id' => $offerId]);
                
                $rawData = $this->flightApiService->getSeatMap($offerId);
                
                if (!empty($rawData)) {
                    $results['raw_response'] = $rawData;
                    $processed = $this->flightApiService->processDuffelSeatMap($rawData);
                    $results['processed'] = $processed;
                    
                    if (!empty($processed)) {
                        // Show cabin summary
                        $results['summary'] = [];
                        foreach ($processed as $cabinClass => $cabin) {
                            $results['summary'][$cabinClass] = $cabin['stats'] ?? [];
                        }
                        $results['status'] = '✅ SUCCESS - Seat map received and processed!';
                    } else {
                        $errors[] = '⚠️ Raw data received but processing returned empty';
                    }
                } else {
                    $errors[] = '❌ No seat map data returned from API (offer may not support seat selection)';
                }
            } elseif ($provider === 'amadeus') {
                Log::info('Testing Amadeus Seat Map API', ['flight_id' => $offerId]);
                
                $rawData = $this->flightApiService->getAmadeusSeatMap($offerId);
                
                if (!empty($rawData)) {
                    $results['raw_response'] = $rawData;
                    $processed = $this->flightApiService->processAmadeusSeatMap($rawData);
                    $results['processed'] = $processed;
                    
                    if (!empty($processed)) {
                        $results['summary'] = [];
                        foreach ($processed as $cabinClass => $cabin) {
                            $results['summary'][$cabinClass] = $cabin['stats'] ?? [];
                        }
                        $results['status'] = '✅ SUCCESS - Seat map received and processed!';
                    } else {
                        $errors[] = '⚠️ Raw data received but processing returned empty';
                    }
                } else {
                    $errors[] = '❌ No seat map data returned from Amadeus API';
                }

            }
        } catch (\Exception $e) {
            Log::error('Error testing seat map API: ' . $e->getMessage());
            $errors[] = 'Exception: ' . $e->getMessage();
        }

        // Render view with results
        return view('debug.seat-map-test', compact('results', 'errors'));
    }

    /**
     * Debug Duffel fare payloads (local only)
     */
    public function debugDuffelFares(Request $request)
    {
        if (!app()->environment('local') && !$request->query('debug')) {
            abort(403, 'Debug route restricted');
        }

        $sampleOffers = [
            [
                'id' => 'offer_test_1',
                'price' => '250.00',
                'raw_price' => 250.00,
                'currency' => 'USD',
                'provider' => 'duffel',
                'name' => 'Economy Saver',
                'offer_name' => 'Saver Promo',
                'slices' => [
                    [
                        'segments' => [
                            [
                                'operating_carrier' => ['name' => 'TestAir', 'iata_code' => 'TA'],
                                'passengers' => []
                            ]
                        ]
                    ]
                ],
                'conditions' => [
                    'baggage' => ['carry_on' => '1 item', 'checked' => '1 x 23kg', 'weight' => null],
                    'advance_seat_selection' => true,
                    'priority_check_in' => false,
                    'priority_boarding' => 'yes',
                    'change_before_departure' => 'Change allowed with fee',
                    'refund_before_departure' => 'Non-refundable',
                ],
                'rules_text' => "Flights are non-refundable. Changes subject to fee. See carrier terms.",
            ],
            [
                'id' => 'offer_test_2',
                'price' => '120.00',
                'raw_price' => 120.00,
                'currency' => 'USD',
                'provider' => 'duffel',
                'name' => 'Basic Economy',
                'slices' => [
                    [
                        'segments' => [
                            [
                                'operating_carrier' => ['name' => 'ValueAir', 'iata_code' => 'VA'],
                                'passengers' => []
                            ]
                        ]
                    ]
                ],
                // intentionally sparse/null conditions from provider
                'conditions' => [
                    'advance_seat_selection' => null,
                    'priority_check_in' => null,
                    'priority_boarding' => null,
                    'change_before_departure' => null,
                    'refund_before_departure' => null
                ],
            ],
            [
                'id' => 'offer_test_3',
                'price' => '650.00',
                'raw_price' => 650.00,
                'currency' => 'USD',
                'provider' => 'duffel',
                'name' => 'Premium Economy Plus',
                'slices' => [
                    [
                        'segments' => [
                            [
                                'operating_carrier' => ['name' => 'PremiumAir', 'iata_code' => 'PA'],
                                'passengers' => []
                            ]
                        ]
                    ]
                ],
                'conditions' => [
                    'baggage' => ['carry_on' => '1 item', 'checked' => '2 x 23kg'],
                    'advance_seat_selection' => 'included',
                    'priority_boarding' => 'included',
                    'change_before_departure' => 'Free changes',
                    'refund_before_departure' => 'Partially refundable',
                ],
                'fare_rules' => "Premium Flex: changes allowed without fee up to 24hrs before departure. Includes seat selection and priority boarding.",
            ],
        ];

        $families = $this->prepareFareFamilies($sampleOffers, []);

        return response()->json(['samples' => $sampleOffers, 'families' => $families]);

    }
}
