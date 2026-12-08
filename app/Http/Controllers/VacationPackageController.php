<?php

namespace App\Http\Controllers;

use App\Services\VacationPackageService;
use App\Services\GooglePlacesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * VacationPackageController - Handles Flight + Hotel vacation package searches
 * 
 * This controller implements the "Dynamic Packaging" workflow:
 * 1. Receives search parameters from montego-vacations or other pages
 * 2. Orchestrates the VacationPackageService for combined search
 * 3. Renders results in a unified vacation package view
 */
class VacationPackageController extends Controller
{
    protected VacationPackageService $packageService;
    protected GooglePlacesService $placesService;

    public function __construct(
        VacationPackageService $packageService,
        GooglePlacesService $placesService
    ) {
        $this->packageService = $packageService;
        $this->placesService = $placesService;
    }

    /**
     * Display the vacation package search results
     */
    public function search(Request $request)
    {
        // Validate and extract search parameters
        $validated = $request->validate([
            'origin' => 'required|string|size:3',
            'destination' => 'required|string|size:3',
            'departure_date' => 'required|date|after_or_equal:today',
            'return_date' => 'required|date|after:departure_date',
            'adults' => 'nullable|integer|min:1|max:9',
            'children' => 'nullable|integer|min:0|max:8',
            'rooms' => 'nullable|integer|min:1|max:5',
            'cabin_class' => 'nullable|string|in:economy,premium_economy,business,first',
        ]);

        $params = [
            'origin' => strtoupper($validated['origin']),
            'destination' => strtoupper($validated['destination']),
            'departure_date' => $validated['departure_date'],
            'return_date' => $validated['return_date'],
            'adults' => $validated['adults'] ?? 2,
            'children' => $validated['children'] ?? 0,
            'rooms' => $validated['rooms'] ?? 1,
            'cabin_class' => $validated['cabin_class'] ?? 'economy',
        ];

        Log::info('VacationPackageController: Search initiated', $params);

        // Perform the combined search
        $results = $this->packageService->searchPackages($params);

        // Get destination info for display
        $destinationInfo = $this->getDestinationInfo($params['destination']);

        // Calculate summary stats
        $stats = [
            'total_packages' => $results['packages_count'] ?? 0,
            'flights_found' => $results['flights_count'] ?? 0,
            'hotels_found' => $results['hotels_count'] ?? 0,
            'lead_price' => $results['lead_price'] ?? null,
            'nights' => $results['nights'] ?? 0,
        ];

        return view('vacation-packages.search', [
            'results' => $results,
            'params' => $params,
            'stats' => $stats,
            'destination' => $destinationInfo,
            'packages' => $results['packages'] ?? [],
            'flights' => $results['flights'] ?? [],
            'hotels' => $results['hotels'] ?? [],
        ]);
    }

    /**
     * AJAX endpoint for filtering/sorting packages
     */
    public function filter(Request $request)
    {
        $params = $request->all();
        
        // Re-run the search with filter params
        $results = $this->packageService->searchPackages($params);

        // Apply additional filters
        $packages = $results['packages'] ?? [];

        // Filter by price range
        if ($request->has('min_price')) {
            $minPrice = floatval($request->min_price);
            $packages = array_filter($packages, fn($p) => $p['total_price'] >= $minPrice);
        }
        if ($request->has('max_price')) {
            $maxPrice = floatval($request->max_price);
            $packages = array_filter($packages, fn($p) => $p['total_price'] <= $maxPrice);
        }

        // Filter by hotel rating
        if ($request->has('min_rating')) {
            $minRating = floatval($request->min_rating);
            $packages = array_filter($packages, fn($p) => $p['hotel_rating'] >= $minRating);
        }

        // Filter by flight stops
        if ($request->has('max_stops')) {
            $maxStops = intval($request->max_stops);
            $packages = array_filter($packages, fn($p) => $p['flight_stops'] <= $maxStops);
        }

        // Sort
        $sortBy = $request->get('sort', 'price_asc');
        $packages = array_values($packages);
        
        switch ($sortBy) {
            case 'price_desc':
                usort($packages, fn($a, $b) => $b['total_price'] <=> $a['total_price']);
                break;
            case 'rating':
                usort($packages, fn($a, $b) => $b['hotel_rating'] <=> $a['hotel_rating']);
                break;
            case 'stops':
                usort($packages, fn($a, $b) => $a['flight_stops'] <=> $b['flight_stops']);
                break;
            case 'price_asc':
            default:
                usort($packages, fn($a, $b) => $a['total_price'] <=> $b['total_price']);
                break;
        }

        return response()->json([
            'success' => true,
            'packages' => $packages,
            'count' => count($packages),
        ]);
    }

    /**
     * Show package details page
     */
    public function show(Request $request, string $packageId)
    {
        $params = [
            'origin' => $request->get('origin'),
            'destination' => $request->get('destination'),
            'departure_date' => $request->get('departure_date'),
            'return_date' => $request->get('return_date'),
            'adults' => $request->get('adults', 2),
            'children' => $request->get('children', 0),
            'rooms' => $request->get('rooms', 1),
        ];

        Log::info('VacationPackageController: Showing package details', [
            'packageId' => $packageId,
            'params' => $params
        ]);

        $package = $this->packageService->getPackage($packageId, $params);

        if (!$package) {
            Log::warning('VacationPackageController: Package not found, redirecting to search', [
                'packageId' => $packageId
            ]);
            return redirect()->route('vacation-packages.search', $params)
                ->with('error', 'Package no longer available. Please select a new package.');
        }

        Log::info('VacationPackageController: Package found', [
            'package_id' => $package['id'] ?? 'unknown',
            'hotel' => $package['hotel']['name'] ?? 'unknown'
        ]);

        $destinationInfo = $this->getDestinationInfo($params['destination'] ?? '');

        return view('vacation-packages.details', [
            'package' => $package,
            'params' => $params,
            'destination' => $destinationInfo,
        ]);
    }

    /**
     * Begin booking flow for a package - redirects to details page
     */
    public function book(Request $request)
    {
        $validated = $request->validate([
            'package_id' => 'required|string',
            'origin' => 'required|string|size:3',
            'destination' => 'required|string|size:3',
            'departure_date' => 'required|date',
            'return_date' => 'required|date',
            'adults' => 'required|integer|min:1',
            'children' => 'nullable|integer|min:0',
            'rooms' => 'required|integer|min:1',
        ]);

        // Redirect to package details page with all params
        return redirect()->route('vacation-packages.details', [
            'packageId' => $validated['package_id'],
            'origin' => $validated['origin'],
            'destination' => $validated['destination'],
            'departure_date' => $validated['departure_date'],
            'return_date' => $validated['return_date'],
            'adults' => $validated['adults'],
            'children' => $validated['children'] ?? 0,
            'rooms' => $validated['rooms'],
        ]);
    }

    /**
     * Checkout page for vacation package
     */
    public function checkout(Request $request)
    {
        // Get countries for address dropdown
        $countries = \App\Models\Country::orderBy('name')->get();
        
        // Check if coming from room selection (GET with params)
        if ($request->has('package_id')) {
            $params = [
                'package_id' => $request->get('package_id'),
                'origin' => $request->get('origin'),
                'destination' => $request->get('destination'),
                'departure_date' => $request->get('departure_date'),
                'return_date' => $request->get('return_date'),
                'adults' => $request->get('adults', 2),
                'children' => $request->get('children', 0),
                'rooms' => $request->get('rooms', 1),
                'room_type' => $request->get('room_type'),
                'room_extra' => $request->get('room_extra', 0),
            ];

            // Store in session
            session([
                'vacation_package' => [
                    'package_id' => $params['package_id'],
                    'params' => $params,
                    'selected_at' => now()->toIso8601String(),
                ]
            ]);

            $package = $this->packageService->getPackage($params['package_id'], $params);

            if (!$package) {
                return redirect()->route('montego-vacations')
                    ->with('error', 'Package is no longer available. Please search again.');
            }

            // Add room extra to package price
            $roomExtra = floatval($params['room_extra'] ?? 0);
            $nights = \Carbon\Carbon::parse($params['departure_date'])->diffInDays(\Carbon\Carbon::parse($params['return_date']));
            $totalRoomExtra = $roomExtra * $nights * intval($params['rooms']);
            $package['room_type'] = $params['room_type'];
            $package['room_extra_per_night'] = $roomExtra;
            $package['room_extra_total'] = $totalRoomExtra;
            $package['total_price'] = ($package['total_price'] ?? 0) + $totalRoomExtra;

            $destinationInfo = $this->getDestinationInfo($params['destination']);

            return view('vacation-packages.checkout', [
                'package' => $package,
                'params' => $params,
                'destination' => $destinationInfo,
                'countries' => $countries,
            ]);
        }

        // Check session for existing package selection
        $sessionData = session('vacation_package');

        if (!$sessionData) {
            return redirect()->route('montego-vacations')
                ->with('error', 'Please select a package first.');
        }

        $params = $sessionData['params'];
        $package = $this->packageService->getPackage($sessionData['package_id'], $params);

        if (!$package) {
            session()->forget('vacation_package');
            return redirect()->route('montego-vacations')
                ->with('error', 'Package is no longer available. Please search again.');
        }

        $destinationInfo = $this->getDestinationInfo($params['destination'] ?? '');

        return view('vacation-packages.checkout', [
            'package' => $package,
            'params' => $params,
            'destination' => $destinationInfo ?? [],
            'countries' => $countries,
        ]);
    }

    /**
     * Get destination info for display
     */
    protected function getDestinationInfo(string $code): array
    {
        // Map of common airport codes to city info
        $destinations = [
            'CUN' => ['name' => 'Cancun', 'country' => 'Mexico', 'image' => 'cancun.jpg'],
            'PUJ' => ['name' => 'Punta Cana', 'country' => 'Dominican Republic', 'image' => 'punta-cana.jpg'],
            'MBJ' => ['name' => 'Montego Bay', 'country' => 'Jamaica', 'image' => 'montego-bay.jpg'],
            'NAS' => ['name' => 'Nassau', 'country' => 'Bahamas', 'image' => 'nassau.jpg'],
            'SXM' => ['name' => 'St. Maarten', 'country' => 'Caribbean', 'image' => 'st-maarten.jpg'],
            'AUA' => ['name' => 'Aruba', 'country' => 'Caribbean', 'image' => 'aruba.jpg'],
            'LAS' => ['name' => 'Las Vegas', 'country' => 'USA', 'image' => 'las-vegas.jpg'],
            'HNL' => ['name' => 'Honolulu', 'country' => 'Hawaii', 'image' => 'hawaii.jpg'],
            'MCO' => ['name' => 'Orlando', 'country' => 'Florida', 'image' => 'orlando.jpg'],
            'MIA' => ['name' => 'Miami', 'country' => 'Florida', 'image' => 'miami.jpg'],
        ];

        $info = $destinations[strtoupper($code)] ?? [
            'name' => $code,
            'country' => 'Unknown',
            'image' => null,
        ];

        $info['code'] = strtoupper($code);

        // Try to get a Google Places image if configured
        if ($this->placesService->isConfigured() && !$info['image']) {
            $placeData = $this->placesService->getPlaceDetails($info['name'], null, $info['country']);
            if ($placeData && !empty($placeData['photos'][0]['medium'])) {
                $info['image'] = $placeData['photos'][0]['medium'];
            }
        }

        return $info;
    }

    /**
     * Confirm flights page - allows users to confirm departure and return flights
     */
    public function confirmFlights(Request $request)
    {
        $params = [
            'package_id' => $request->get('package_id'),
            'origin' => $request->get('origin'),
            'destination' => $request->get('destination'),
            'departure_date' => $request->get('departure_date'),
            'return_date' => $request->get('return_date'),
            'adults' => $request->get('adults', 2),
            'children' => $request->get('children', 0),
            'rooms' => $request->get('rooms', 1),
            'room_type' => $request->get('room_type', 'Standard Room'),
            'room_extra' => $request->get('room_extra', 0),
        ];

        Log::info('VacationPackageController: Confirm flights page', $params);

        $package = $this->packageService->getPackage($params['package_id'], $params);

        if (!$package) {
            return redirect()->route('montego-vacations')
                ->with('error', 'Package is no longer available. Please search again.');
        }

        // Add room extra to package price
        $roomExtra = floatval($params['room_extra'] ?? 0);
        $nights = \Carbon\Carbon::parse($params['departure_date'])->diffInDays(\Carbon\Carbon::parse($params['return_date']));
        $totalRoomExtra = $roomExtra * $nights * intval($params['rooms']);
        $package['room_type'] = $params['room_type'];
        $package['room_extra_per_night'] = $roomExtra;
        $package['room_extra_total'] = $totalRoomExtra;
        $package['total_price'] = ($package['total_price'] ?? 0) + $totalRoomExtra;

        $destinationInfo = $this->getDestinationInfo($params['destination']);

        // Store in session for checkout
        session([
            'vacation_package' => [
                'package_id' => $params['package_id'],
                'params' => $params,
                'selected_at' => now()->toIso8601String(),
            ]
        ]);

        return view('vacation-packages.confirm-flights', [
            'package' => $package,
            'params' => $params,
            'destination' => $destinationInfo,
        ]);
    }

    /**
     * API endpoint for package price check (real-time validation)
     */
    public function priceCheck(Request $request)
    {
        $validated = $request->validate([
            'package_id' => 'required|string',
            'origin' => 'required|string',
            'destination' => 'required|string',
            'departure_date' => 'required|date',
            'return_date' => 'required|date',
            'adults' => 'required|integer',
        ]);

        $params = [
            'origin' => $validated['origin'],
            'destination' => $validated['destination'],
            'departure_date' => $validated['departure_date'],
            'return_date' => $validated['return_date'],
            'adults' => $validated['adults'],
            'children' => $request->get('children', 0),
            'rooms' => $request->get('rooms', 1),
        ];

        $package = $this->packageService->getPackage($validated['package_id'], $params);

        if (!$package) {
            return response()->json([
                'success' => false,
                'available' => false,
                'message' => 'This package is no longer available.',
            ]);
        }

        return response()->json([
            'success' => true,
            'available' => true,
            'package' => $package,
            'price' => $package['total_price'],
            'price_per_person' => $package['price_per_person'],
        ]);
    }

    /**
     * Process booking submission
     */
    public function processBooking(Request $request)
    {
        try {
            // Manual validation to return JSON errors
            $validator = \Validator::make($request->all(), [
                'package_id' => 'required|string',
                'origin' => 'required|string',
                'destination' => 'required|string',
                'departure_date' => 'required|date',
                'return_date' => 'required|date',
                'adults' => 'required|integer|min:1',
                'total_price' => 'required|numeric|min:0',
                'travelers' => 'required|array|min:1',
                'travelers.*.first_name' => 'required|string|max:255',
                'travelers.*.last_name' => 'required|string|max:255',
                'travelers.*.dob' => 'required|date',
                'travelers.*.gender' => 'required|in:M,F',
                'email' => 'required|email', // Primary contact email
                'phone' => 'required|string', // Primary contact phone
                'address' => 'required|array',
                'address.street' => 'required|string|max:255',
                'address.city' => 'required|string|max:255',
                'address.country' => 'required|string',
                'address.zip' => 'required|string|max:20',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed: ' . $validator->errors()->first(),
                    'errors' => $validator->errors()->toArray(),
                ], 422);
            }

            $validated = $validator->validated();

            // Get package details from session or rebuild
            $params = [
                'origin' => $validated['origin'],
                'destination' => $validated['destination'],
                'departure_date' => $validated['departure_date'],
                'return_date' => $validated['return_date'],
                'adults' => $validated['adults'],
                'children' => $request->get('children', 0),
                'rooms' => $request->get('rooms', 1),
            ];

            $package = $this->packageService->getPackage($validated['package_id'], $params);

            if (!$package) {
                return response()->json([
                    'success' => false,
                    'message' => 'This package is no longer available. Please search again.',
                ]);
            }

            // Get state info
            $stateId = $request->input('address.state');
            $stateName = '';
            if (is_numeric($stateId)) {
                $state = \App\Models\State::find($stateId);
                $stateName = $state ? $state->name : '';
            } else {
                $stateName = $stateId ?: '';
            }

            // Get country info
            $countryId = $validated['address']['country'];
            $countryName = '';
            if (is_numeric($countryId)) {
                $country = \App\Models\Country::find($countryId);
                $countryName = $country ? $country->name : '';
            } else {
                $countryName = $countryId;
            }

            // Process travelers - add email/phone to first traveler
            $travelers = $validated['travelers'];
            $firstTravelerKey = array_key_first($travelers);
            if ($firstTravelerKey !== null) {
                $travelers[$firstTravelerKey]['email'] = $validated['email'];
                $travelers[$firstTravelerKey]['phone'] = $validated['phone'];
            }

            // Prepare booking details
            $bookingDetails = [
                'package_type' => 'vacation_package',
                'package_id' => $validated['package_id'],
                'origin' => $validated['origin'],
                'destination' => $validated['destination'],
                'travelers' => $travelers,
                'contact_email' => $validated['email'],
                'contact_phone' => $validated['phone'],
                'address' => [
                    'street' => $validated['address']['street'],
                    'city' => $validated['address']['city'],
                    'state' => $stateName,
                    'country' => $countryName,
                    'zip' => $validated['address']['zip'],
                ],
                'flight' => $package['flight'] ?? null,
                'hotel' => $package['hotel'] ?? null,
                'adults' => $validated['adults'],
                'children' => $request->get('children', 0),
                'rooms' => $request->get('rooms', 1),
                'room_type' => $request->get('room_type', 'standard'),
                'special_requests' => $request->get('special_requests', ''),
                'payment_status' => 'pending', // Will be updated after payment
            ];

            // Get default currency
            $currency = \App\Models\Currency::where('is_default', true)->first();
            $currencyId = $currency ? $currency->id : 1;

            // Create booking with pending payment status
            $booking = \App\Models\Booking::create([
                'user_id' => auth()->id(),
                'bookable_type' => 'vacation_package',
                'bookable_id' => 0, // No specific model for vacation packages
                'departure_date' => $validated['departure_date'],
                'return_date' => $validated['return_date'],
                'status' => 'pending_payment',
                'total_price' => $validated['total_price'],
                'currency_id' => $currencyId,
                'details' => $bookingDetails,
            ]);

            // Store booking in session for confirmation page
            session(['vacation_package_booking' => [
                'booking_id' => $booking->id,
                'package' => $package,
                'travelers' => $travelers,
                'address' => $bookingDetails['address'],
                'total_price' => $validated['total_price'],
            ]]);

            return response()->json([
                'success' => true,
                'booking_id' => $booking->id,
                'message' => 'Booking created successfully!',
                'redirect_url' => route('vacation-packages.confirmation', ['booking_id' => $booking->id]),
            ]);

        } catch (\Exception $e) {
            \Log::error('Vacation package booking error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your booking. Please try again.',
            ], 500);
        }
    }

    /**
     * Display booking confirmation page
     */
    public function confirmation(Request $request)
    {
        $bookingId = $request->get('booking_id');
        
        // Try to get booking from database
        $booking = null;
        if ($bookingId) {
            $booking = \App\Models\Booking::find($bookingId);
        }

        // Try to get from session
        $sessionBooking = session('vacation_package_booking');

        if (!$booking && !$sessionBooking) {
            return redirect()->route('vacation-packages.search')
                ->with('error', 'Booking not found. Please try again.');
        }

        // If we have a booking from DB, use its details
        if ($booking) {
            $bookingData = [
                'booking_id' => $booking->id,
                'status' => $booking->status,
                'total_price' => $booking->total_price,
                'departure_date' => $booking->departure_date,
                'return_date' => $booking->return_date,
                'details' => $booking->details,
                'created_at' => $booking->created_at,
            ];
        } else {
            $bookingData = $sessionBooking;
        }

        // Clear session data
        session()->forget('vacation_package_booking');

        return view('vacation-packages.confirmation', [
            'booking' => $bookingData,
        ]);
    }
}
