<?php

namespace App\Services;

use App\Models\Provider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FlightApiService
{
    protected $duffelProvider;
    protected $amadeusProvider;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->duffelProvider = Provider::where('name', 'Duffel')->where('type', 'flights')->first();
        $this->amadeusProvider = Provider::where('name', 'Amadeus')->where('type', 'flights')->first();
    }

    /**
     * Search flights from all available providers
     */
    public function searchFlights(array $searchParams)
    {
        // Build cache key from search parameters
        $cacheKey = 'flight_search_' . md5(json_encode([
            'origin' => $searchParams['origin'] ?? '',
            'destination' => $searchParams['destination'] ?? '',
            'departure_date' => $searchParams['departure_date'] ?? '',
            'return_date' => $searchParams['return_date'] ?? '',
            'adults' => $searchParams['adults'] ?? 1,
            'children' => $searchParams['children'] ?? 0,
            'infants' => $searchParams['infants'] ?? 0,
            'cabin_class' => $searchParams['cabin_class'] ?? 'economy',
        ]));

        // Check cache first (5 minute TTL)
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            Log::debug('Flight search cache hit for ' . ($searchParams['origin'] ?? '') . '-' . ($searchParams['destination'] ?? ''));
            return $cached;
        }

        $results = [];

        // Search from Duffel if configured
        if ($this->duffelProvider && $this->duffelProvider->is_active) {
            try {
                $duffelResults = $this->searchFlightsFromDuffel($searchParams);
                $results['duffel'] = $duffelResults;
            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                // Timeout or connection error - log but don't fail
                Log::warning('Duffel API timeout: ' . $e->getMessage());
                $results['duffel'] = ['data' => ['offers' => []]];
            } catch (\Exception $e) {
                Log::error('Duffel API Error: ' . $e->getMessage());
                $results['duffel'] = ['data' => ['offers' => []]];
            }
        }

        // Search from Amadeus if configured
        if ($this->amadeusProvider && $this->amadeusProvider->is_active) {
            try {
                $amadeusResults = $this->searchFlightsFromAmadeus($searchParams);
                $results['amadeus'] = $amadeusResults;
            } catch (\Exception $e) {
                Log::error('Amadeus API Error: ' . $e->getMessage());
            }
        }

        // Cache results for 5 minutes if we got any offers
        $hasOffers = !empty($results['duffel']['data']['offers']) || !empty($results['amadeus']['data']);
        if ($hasOffers) {
            Cache::put($cacheKey, $results, now()->addMinutes(5));
        }

        return $results;
    }

    /**
     * Search flights from Duffel API
     * For round trips, this only searches the OUTBOUND leg - return is searched separately
     * after user selects their outbound flight. This avoids massive API responses.
     */
    protected function searchFlightsFromDuffel(array $params)
    {
        if (!$this->duffelProvider) {
            return [];
        }

        // IMPORTANT: Always search as ONE-WAY to avoid massive response sizes
        // Round trip return flights are searched separately after outbound selection
        $slices = [
            [
                'origin' => $params['origin'],
                'destination' => $params['destination'],
                'departure_date' => $params['departure_date'],
            ]
        ];

        // Build passengers array
        $passengers = [];
        $adults = $params['adults'] ?? $params['passengers'] ?? 1;
        $children = $params['children'] ?? 0;
        $infants = $params['infants'] ?? 0;

        for ($i = 0; $i < $adults; $i++) {
            $passengers[] = ['type' => 'adult'];
        }
        for ($i = 0; $i < $children; $i++) {
            $passengers[] = ['type' => 'child'];
        }
        for ($i = 0; $i < $infants; $i++) {
            $passengers[] = ['type' => 'infant_without_seat'];
        }

        $response = Http::timeout(45)->withHeaders([
            'Authorization' => 'Bearer ' . $this->duffelProvider->api_key,
            'Content-Type' => 'application/json',
            'Duffel-Version' => 'v2',
        ])->post($this->duffelProvider->endpoint . "/air/offer_requests?supplier_timeout=20000&max_connections=3", [
            'data' => [
                'slices' => $slices,
                'passengers' => $passengers,
                'cabin_class' => $params['cabin_class'] ?? 'economy',
            ]
        ]);

        if ($response->successful()) {
            $result = $response->json();
            
            // Check if we got an offer_request ID for async retrieval
            $offerId = $result['data']['id'] ?? null;
            if ($offerId && empty($result['data']['offers'])) {
                // Poll for offers if not immediately available
                return $this->pollDuffelOffers($offerId);
            }
            
            return $result;
        }

        throw new \Exception('Duffel API request failed: ' . $response->body());
    }

    /**
     * Poll Duffel for offer results (handles async requests)
     */
    protected function pollDuffelOffers($offerRequestId, $maxAttempts = 5)
    {
        for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
            sleep(3); // Wait 3 seconds between polls
            
            $response = Http::timeout(30)->withHeaders([
                'Authorization' => 'Bearer ' . $this->duffelProvider->api_key,
                'Content-Type' => 'application/json',
                'Duffel-Version' => 'v2',
            ])->get($this->duffelProvider->endpoint . '/air/offers', [
                'offer_request_id' => $offerRequestId,
                'limit' => 30, // Limit results to speed up response
                'sort' => 'total_amount',
            ]);
            
            if ($response->successful()) {
                $result = $response->json();
                if (!empty($result['data'])) {
                    return ['data' => ['offers' => $result['data']]];
                }
            }
        }
        
        return ['data' => ['offers' => []]];
    }

    /**
     * Search flights from Amadeus API
     */
    protected function searchFlightsFromAmadeus(array $params)
    {
        if (!$this->amadeusProvider) {
            return [];
        }

        // First get access token
        $tokenResponse = Http::asForm()->post($this->amadeusProvider->endpoint . '/security/oauth2/token', [
            'grant_type' => 'client_credentials',
            'client_id' => $this->amadeusProvider->api_key,
            'client_secret' => $this->amadeusProvider->api_secret,
        ]);

        if (!$tokenResponse->successful()) {
            throw new \Exception('Amadeus token request failed');
        }

        $accessToken = $tokenResponse->json()['access_token'];

        // Search flights
        $searchResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
        ])->get($this->amadeusProvider->endpoint . '/shopping/flight-offers', [
            'originLocationCode' => $params['origin'],
            'destinationLocationCode' => $params['destination'],
            'departureDate' => $params['departure_date'],
            'adults' => $params['passengers'] ?? 1,
            'travelClass' => strtoupper($params['cabin_class'] ?? 'economy'),
        ]);

        if ($searchResponse->successful()) {
            return $searchResponse->json();
        }

        throw new \Exception('Amadeus search request failed: ' . $searchResponse->body());
    }

    /**
     * Get flight details from a specific provider
     */
    public function getFlightDetails($provider, $flightId)
    {
        switch ($provider) {
            case 'duffel':
                return $this->getDuffelFlightDetails($flightId);
            case 'amadeus':
                return $this->getAmadeusFlightDetails($flightId);
            default:
                throw new \Exception('Unknown provider');
        }
    }

    protected function getDuffelFlightDetails($offerId)
    {
        if (!$this->duffelProvider) {
            throw new \Exception('Duffel provider not configured');
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->duffelProvider->api_key,
            'Content-Type' => 'application/json',
            'Duffel-Version' => 'v2',
        ])->get($this->duffelProvider->endpoint . '/air/offers/' . $offerId);

        return $response->successful() ? $response->json()['data'] ?? null : null;
    }

    protected function getAmadeusFlightDetails($flightId)
    {
        // Similar implementation for Amadeus
        return [];
    }

    /**
     * Get seat map for a flight offer (Duffel only)
     */
    public function getSeatMap($offerId)
    {
        if (!$this->duffelProvider) {
            throw new \Exception('Duffel provider not configured');
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->duffelProvider->api_key,
                'Content-Type' => 'application/json',
                'Duffel-Version' => 'v2',
            ])->get($this->duffelProvider->endpoint . '/air/seat_maps', [
                'offer_id' => $offerId,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                // Duffel returns seat maps in data array
                $seatMaps = $data['data'] ?? [];
                return $seatMaps;
            }

            // Log the error response
            Log::warning('Failed to fetch seat map for offer: ' . $offerId, [
                'status' => $response->status(),
                'body' => $response->body(),
                'offer_id' => $offerId
            ]);
            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching seat map: ' . $e->getMessage(), [
                'offer_id' => $offerId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return [];
        }
    }

    /**
     * Process Duffel seat map data for custom UI rendering
     * Returns structured array of cabins with rows and seats
     */
    public function processDuffelSeatMap($seatMaps)
    {
        if (empty($seatMaps)) {
            return [];
        }

        $processedCabins = [];

        foreach ($seatMaps as $seatMap) {
            if (!isset($seatMap['cabins'])) {
                continue;
            }

            foreach ($seatMap['cabins'] as $cabin) {
                $cabinClass = $cabin['cabin_class'] ?? 'economy';
                
                if (!isset($processedCabins[$cabinClass])) {
                    $processedCabins[$cabinClass] = [
                        'cabin_class' => $cabinClass,
                        'rows' => [],
                        'stats' => [
                            'total' => 0,
                            'available' => 0,
                            'occupied' => 0,
                        ]
                    ];
                }

                // Process rows and sections
                foreach ($cabin['rows'] as $row) {
                    $rowData = [
                        'row_number' => null,
                        'sections' => []
                    ];

                    // First pass: collect all seats to determine row number
                    $rowSeats = [];
                    foreach ($row['sections'] as $section) {
                        foreach ($section['elements'] as $element) {
                            if ($element['type'] === 'seat' && !empty($element['designator'])) {
                                $rowSeats[] = $element['designator'];
                            }
                        }
                    }

                    // Extract row number from first seat designator
                    if (!empty($rowSeats)) {
                        // Seat designator format: "28A", "29B", etc. Extract numeric part
                        $firstSeat = $rowSeats[0];
                        $rowNumber = (int)preg_replace('/[^0-9]/', '', $firstSeat);
                        $rowData['row_number'] = $rowNumber > 0 ? $rowNumber : null;
                    }

                    // Second pass: process sections and seats
                    foreach ($row['sections'] as $section) {
                        $sectionData = [
                            'name' => $section['name'] ?? '',
                            'seats' => []
                        ];

                        foreach ($section['elements'] as $element) {
                            // Only process seat elements, skip lavatory, galley, etc.
                            if ($element['type'] === 'seat') {
                                $isAvailable = !empty($element['available_services']);
                                $seatInfo = [
                                    'designator' => $element['designator'] ?? 'N/A',
                                    'position_in_cabin' => $element['seat']['position_in_cabin'] ?? 'standard',
                                    'available' => $isAvailable,
                                    'services' => $element['available_services'] ?? [],
                                    'characteristics' => $element['seat']['characteristics'] ?? [],
                                ];

                                // Extract service ID if available (used for booking)
                                if ($isAvailable && !empty($element['available_services'])) {
                                    $service = $element['available_services'][0];
                                    $seatInfo['service_id'] = $service['id'] ?? null;
                                    
                                    // Handle price - can be object or array
                                    $priceAmount = null;
                                    if (isset($service['total_amount'])) {
                                        if (is_array($service['total_amount'])) {
                                            $priceAmount = $service['total_amount']['amount'] ?? 0;
                                        } elseif (is_object($service['total_amount'])) {
                                            $priceAmount = $service['total_amount']->amount ?? 0;
                                        } else {
                                            $priceAmount = (float)$service['total_amount'];
                                        }
                                    }
                                    
                                    $seatInfo['price'] = (float)$priceAmount;
                                    $seatInfo['currency'] = $service['total_currency'] ?? 'USD';
                                } else {
                                    // Unavailable seats still need price structure
                                    $seatInfo['price'] = 0;
                                    $seatInfo['currency'] = 'USD';
                                }

                                $sectionData['seats'][] = $seatInfo;

                                // Update stats
                                $processedCabins[$cabinClass]['stats']['total']++;
                                if ($isAvailable) {
                                    $processedCabins[$cabinClass]['stats']['available']++;
                                } else {
                                    $processedCabins[$cabinClass]['stats']['occupied']++;
                                }
                            }
                        }

                        if (!empty($sectionData['seats'])) {
                            $rowData['sections'][] = $sectionData;
                        }
                    }

                    // Only add rows that have actual seats (not just lavatories/galleys)
                    if (!empty($rowData['sections']) && !empty($rowSeats)) {
                        $processedCabins[$cabinClass]['rows'][] = $rowData;
                    }
                }
            }
        }

        return $processedCabins;
    }

    /**
     * Create an order with Duffel after successful payment
     * This is required to get PNR and enable boarding pass generation
     */
    public function createDuffelOrder($offerId, array $passengers, array $selectedSeats = [])
    {
        if (!$this->duffelProvider) {
            throw new \Exception('Duffel provider not configured');
        }

        try {
            Log::info('Creating Duffel order', ['offer_id' => $offerId, 'passenger_count' => count($passengers)]);

            // Prepare passenger data for Duffel order
            $orderPassengers = [];
            foreach ($passengers as $index => $passenger) {
                $orderPassengers[] = [
                    'id' => 'pas_' . ($index + 1),
                    'given_name' => $passenger['first_name'] ?? '',
                    'family_name' => $passenger['last_name'] ?? '',
                    'gender' => $passenger['gender'] ?? 'm',
                    'born_on' => $passenger['date_of_birth'] ?? null,
                    'title' => $this->getPassengerTitle($passenger),
                    'email' => $passenger['email'] ?? null,
                    'phone_number' => $passenger['phone'] ?? null,
                ];
            }

            // Prepare services (selected seats)
            $services = [];
            if (!empty($selectedSeats)) {
                foreach ($selectedSeats as $seat) {
                    if (isset($seat['service_id'])) {
                        $services[] = [
                            'id' => $seat['service_id'],
                            'quantity' => 1,
                        ];
                    }
                }
            }

            $orderData = [
                'data' => [
                    'selected_offers' => [$offerId],
                    'passengers' => $orderPassengers,
                    'type' => 'instant',
                ]
            ];

            // Add services if any seats were selected
            if (!empty($services)) {
                $orderData['data']['services'] = $services;
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->duffelProvider->api_key,
                'Content-Type' => 'application/json',
                'Duffel-Version' => 'v2',
            ])->post($this->duffelProvider->endpoint . '/air/orders', $orderData);

            if ($response->successful()) {
                $order = $response->json();
                Log::info('Duffel order created successfully', [
                    'order_id' => $order['data']['id'] ?? null,
                    'booking_reference' => $order['data']['booking_reference'] ?? null
                ]);
                return $order['data'];
            }

            Log::error('Duffel order creation failed', [
                'offer_id' => $offerId,
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            throw new \Exception('Failed to create Duffel order: ' . $response->body());

        } catch (\Exception $e) {
            Log::error('Error creating Duffel order: ' . $e->getMessage(), [
                'offer_id' => $offerId,
                'exception' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Get passenger title based on age and gender
     */
    private function getPassengerTitle($passenger)
    {
        $age = $passenger['age'] ?? 30;
        $gender = strtolower($passenger['gender'] ?? 'm');

        if ($age < 18) {
            return ''; // Children don't have titles in most booking systems
        }

        if ($gender === 'f' || $gender === 'female') {
            return 'ms'; // Use 'ms' as default for females
        }

        return 'mr'; // Default for males
    }

    /**
     * Get boarding passes for an order
     */
    public function getBoardingPasses($orderId)
    {
        if (!$this->duffelProvider) {
            throw new \Exception('Duffel provider not configured');
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->duffelProvider->api_key,
                'Content-Type' => 'application/json',
                'Duffel-Version' => 'v2',
            ])->get($this->duffelProvider->endpoint . '/air/orders/' . $orderId . '/boarding_passes');

            if ($response->successful()) {
                return $response->json()['data'] ?? [];
            }

            Log::warning('Failed to fetch boarding passes for order: ' . $orderId);
            return [];

        } catch (\Exception $e) {
            Log::error('Error fetching boarding passes: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get Amadeus access token
     */
    private function getAmadeusAccessToken()
    {
        if (!$this->amadeusProvider) {
            throw new \Exception('Amadeus provider not configured');
        }

        $tokenResponse = Http::asForm()->post($this->amadeusProvider->endpoint . '/security/oauth2/token', [
            'grant_type' => 'client_credentials',
            'client_id' => $this->amadeusProvider->api_key,
            'client_secret' => $this->amadeusProvider->api_secret,
        ]);

        if (!$tokenResponse->successful()) {
            throw new \Exception('Amadeus token request failed: ' . $tokenResponse->body());
        }

        return $tokenResponse->json()['access_token'];
    }

    /**
     * Create an order with Amadeus after successful payment
     * This is required to get PNR and enable ticket issuance
     * 
     * @param string $flightOfferId The flight offer ID from search results
     * @param array $passengers Array of passenger data
     * @param array $contact Contact information (email, phone)
     * @param array $selectedSeats Optional selected seats
     * @return array Order data including PNR
     */
    public function createAmadeusOrder($flightOfferId, array $passengers, array $contact = [], array $selectedSeats = [])
    {
        if (!$this->amadeusProvider) {
            throw new \Exception('Amadeus provider not configured');
        }

        try {
            Log::info('Creating Amadeus order', ['offer_id' => $flightOfferId, 'passenger_count' => count($passengers)]);

            $accessToken = $this->getAmadeusAccessToken();

            // Prepare traveler data for Amadeus order
            $travelers = [];
            foreach ($passengers as $index => $passenger) {
                $travelerId = 'T' . ($index + 1);
                
                // Determine traveler type based on age
                $age = $passenger['age'] ?? 30;
                $travelerType = 'ADULT';
                if ($age < 2) {
                    $travelerType = 'HELD_INFANT';
                } elseif ($age < 12) {
                    $travelerType = 'CHILD';
                }

                $traveler = [
                    'id' => $travelerId,
                    'dateOfBirth' => $passenger['date_of_birth'] ?? date('Y-m-d', strtotime('-' . $age . ' years')),
                    'name' => [
                        'firstName' => strtoupper($passenger['first_name'] ?? ''),
                        'lastName' => strtoupper($passenger['last_name'] ?? ''),
                    ],
                    'gender' => strtoupper(substr($passenger['gender'] ?? 'MALE', 0, 1)) === 'F' ? 'FEMALE' : 'MALE',
                    'contact' => [
                        'emailAddress' => $contact['email'] ?? $passenger['email'] ?? null,
                        'phones' => [],
                    ],
                    'documents' => [],
                ];

                // Add phone if available
                $phone = $contact['phone'] ?? $passenger['phone'] ?? null;
                if ($phone) {
                    // Clean phone number and extract country code
                    $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
                    $traveler['contact']['phones'][] = [
                        'deviceType' => 'MOBILE',
                        'countryCallingCode' => '1', // Default to US, adjust as needed
                        'number' => $cleanPhone,
                    ];
                }

                // Add passport/document if available
                if (!empty($passenger['passport_number'])) {
                    $traveler['documents'][] = [
                        'documentType' => 'PASSPORT',
                        'birthPlace' => $passenger['birth_place'] ?? null,
                        'issuanceLocation' => $passenger['passport_country_name'] ?? null,
                        'issuanceDate' => $passenger['passport_issue_date'] ?? null,
                        'number' => $passenger['passport_number'],
                        'expiryDate' => $passenger['passport_expiry'] ?? null,
                        'issuanceCountry' => $passenger['passport_country_code'] ?? null,
                        'validityCountry' => $passenger['passport_country_code'] ?? null,
                        'nationality' => $passenger['nationality_code'] ?? null,
                        'holder' => true,
                    ];
                }

                $travelers[] = $traveler;
            }

            // Prepare remarks
            $remarks = [
                'general' => [
                    [
                        'subType' => 'GENERAL_MISCELLANEOUS',
                        'text' => 'ONLINE BOOKING VIA MILESTOUR',
                    ],
                ],
            ];

            // Build order request
            $orderData = [
                'data' => [
                    'type' => 'flight-order',
                    'flightOffers' => [
                        ['type' => 'flight-offer', 'id' => $flightOfferId],
                    ],
                    'travelers' => $travelers,
                    'remarks' => $remarks,
                    'ticketingAgreement' => [
                        'option' => 'DELAY_TO_QUEUE', // Allows time for payment confirmation
                        'dateTime' => date('Y-m-d\TH:i:s', strtotime('+24 hours')),
                    ],
                    'contacts' => [
                        [
                            'addresseeName' => [
                                'firstName' => strtoupper($passengers[0]['first_name'] ?? 'CUSTOMER'),
                                'lastName' => strtoupper($passengers[0]['last_name'] ?? ''),
                            ],
                            'companyName' => 'MILESTOUR',
                            'purpose' => 'STANDARD',
                            'phones' => [],
                            'emailAddress' => $contact['email'] ?? $passengers[0]['email'] ?? null,
                        ],
                    ],
                ],
            ];

            // Add phone to contacts
            $contactPhone = $contact['phone'] ?? $passengers[0]['phone'] ?? null;
            if ($contactPhone) {
                $cleanPhone = preg_replace('/[^0-9]/', '', $contactPhone);
                $orderData['data']['contacts'][0]['phones'][] = [
                    'deviceType' => 'MOBILE',
                    'countryCallingCode' => '1',
                    'number' => $cleanPhone,
                ];
            }

            // Create the order
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post($this->amadeusProvider->endpoint . '/booking/flight-orders', $orderData);

            if ($response->successful()) {
                $order = $response->json();
                $orderData = $order['data'] ?? [];
                
                Log::info('Amadeus order created successfully', [
                    'order_id' => $orderData['id'] ?? null,
                    'pnr' => $orderData['associatedRecords'][0]['reference'] ?? null,
                ]);

                // Return standardized order data
                return [
                    'id' => $orderData['id'] ?? null,
                    'booking_reference' => $orderData['associatedRecords'][0]['reference'] ?? null, // This is the PNR
                    'created_at' => $orderData['createdAt'] ?? date('c'),
                    'total_amount' => $orderData['flightOffers'][0]['price']['total'] ?? null,
                    'total_currency' => $orderData['flightOffers'][0]['price']['currency'] ?? 'USD',
                    'ticketing_deadline' => $orderData['ticketingAgreement']['dateTime'] ?? null,
                    'travelers' => $orderData['travelers'] ?? [],
                    'raw_response' => $orderData,
                ];
            }

            // Handle errors
            $errorBody = $response->json();
            $errorMessage = 'Failed to create Amadeus order';
            
            if (isset($errorBody['errors']) && !empty($errorBody['errors'])) {
                $errorDetails = array_map(function($err) {
                    return ($err['title'] ?? '') . ': ' . ($err['detail'] ?? '');
                }, $errorBody['errors']);
                $errorMessage .= ': ' . implode('; ', $errorDetails);
            }

            Log::error('Amadeus order creation failed', [
                'offer_id' => $flightOfferId,
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            throw new \Exception($errorMessage);

        } catch (\Exception $e) {
            Log::error('Error creating Amadeus order: ' . $e->getMessage(), [
                'offer_id' => $flightOfferId,
                'exception' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Issue tickets for an Amadeus order (finalize after payment)
     */
    public function issueAmadeusTickets($orderId)
    {
        if (!$this->amadeusProvider) {
            throw new \Exception('Amadeus provider not configured');
        }

        try {
            $accessToken = $this->getAmadeusAccessToken();

            // Amadeus requires a separate API call to issue/confirm tickets
            // This changes the order from "held" to "ticketed"
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post($this->amadeusProvider->endpoint . '/booking/flight-orders/' . $orderId . '/ticketing', [
                'data' => [
                    'type' => 'ticket',
                    'ticketingOption' => 'CONFIRM',
                ],
            ]);

            if ($response->successful()) {
                Log::info('Amadeus tickets issued successfully', ['order_id' => $orderId]);
                return $response->json()['data'] ?? [];
            }

            Log::error('Failed to issue Amadeus tickets', [
                'order_id' => $orderId,
                'response' => $response->body(),
            ]);

            throw new \Exception('Failed to issue tickets: ' . $response->body());

        } catch (\Exception $e) {
            Log::error('Error issuing Amadeus tickets: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get Amadeus order details (for retrieving tickets/documents)
     */
    public function getAmadeusOrder($orderId)
    {
        if (!$this->amadeusProvider) {
            throw new \Exception('Amadeus provider not configured');
        }

        try {
            $accessToken = $this->getAmadeusAccessToken();

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get($this->amadeusProvider->endpoint . '/booking/flight-orders/' . $orderId);

            if ($response->successful()) {
                return $response->json()['data'] ?? [];
            }

            Log::warning('Failed to fetch Amadeus order: ' . $orderId);
            return null;

        } catch (\Exception $e) {
            Log::error('Error fetching Amadeus order: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get seat map from Amadeus (alternative provider)
     */
    public function getAmadeusSeatMap($flightOfferId)
    {
        if (!$this->amadeusProvider) {
            throw new \Exception('Amadeus provider not configured');
        }

        try {
            // First get access token
            $tokenResponse = Http::asForm()->post($this->amadeusProvider->endpoint . '/security/oauth2/token', [
                'grant_type' => 'client_credentials',
                'client_id' => $this->amadeusProvider->api_key,
                'client_secret' => $this->amadeusProvider->api_secret,
            ]);

            if (!$tokenResponse->successful()) {
                throw new \Exception('Amadeus token request failed');
            }

            $accessToken = $tokenResponse->json()['access_token'];

            // Get seat map using flight offer ID
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get($this->amadeusProvider->endpoint . '/shopping/seatmaps', [
                'flightOfferId' => $flightOfferId,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('Failed to fetch Amadeus seat map for offer: ' . $flightOfferId);
            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching Amadeus seat map: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Process Amadeus seat map into unified format
     */
    public function processAmadeusSeatMap($seatMaps)
    {
        if (empty($seatMaps)) {
            return [];
        }

        $processedCabins = [];

        foreach ($seatMaps as $seatMap) {
            if (!isset($seatMap['decks'])) {
                continue;
            }

            foreach ($seatMap['decks'] as $deck) {
                foreach ($deck['seats'] as $seat) {
                    $cabinClass = $seat['cabin'] ?? 'economy';
                    
                    if (!isset($processedCabins[$cabinClass])) {
                        $processedCabins[$cabinClass] = [
                            'cabin_class' => $cabinClass,
                            'rows' => [],
                            'stats' => [
                                'total' => 0,
                                'available' => 0,
                                'occupied' => 0,
                            ]
                        ];
                    }

                    $rowNumber = (int)preg_replace('/[^0-9]/', '', $seat['seat']);
                    
                    // Create row if doesn't exist
                    $rowKey = array_search($rowNumber, array_column($processedCabins[$cabinClass]['rows'], 'row_number'));
                    if ($rowKey === false) {
                        $rowKey = count($processedCabins[$cabinClass]['rows']);
                        $processedCabins[$cabinClass]['rows'][] = [
                            'row_number' => $rowNumber,
                            'sections' => [['name' => 'main', 'seats' => []]]
                        ];
                    }

                    $isAvailable = $seat['isAvailable'] ?? false;
                    $seatInfo = [
                        'designator' => $seat['seat'],
                        'position_in_cabin' => $seat['seat'],
                        'available' => $isAvailable,
                        'services' => [],
                        'characteristics' => $seat['amenities'] ?? [],
                    ];

                    if ($isAvailable) {
                        $seatInfo['service_id'] = $seat['seat']; // Amadeus uses seat designator as ID
                        $seatInfo['price'] = $seat['price']['total'] ?? null;
                        $seatInfo['currency'] = $seat['price']['currency'] ?? 'USD';
                    }

                    $processedCabins[$cabinClass]['rows'][$rowKey]['sections'][0]['seats'][] = $seatInfo;

                    // Update stats
                    $processedCabins[$cabinClass]['stats']['total']++;
                    if ($isAvailable) {
                        $processedCabins[$cabinClass]['stats']['available']++;
                    } else {
                        $processedCabins[$cabinClass]['stats']['occupied']++;
                    }
                }
            }
        }

        return $processedCabins;
    }

    /**
     * Smart seating algorithm: Find groups of adjacent seats (for families)
     */
    public function findGroupSeating($processedCabins, $groupSize = 2)
    {
        $recommendations = [];

        foreach ($processedCabins as $cabinClass => $cabin) {
            foreach ($cabin['rows'] as $row) {
                foreach ($row['sections'] as $section) {
                    $availableSeats = array_filter($section['seats'], fn($s) => $s['available']);
                    
                    // Look for consecutive empty seats
                    for ($i = 0; $i < count($availableSeats) - ($groupSize - 1); $i++) {
                        $group = array_slice($availableSeats, $i, $groupSize);
                        
                        // Check if all seats are consecutive (same row)
                        $isConsecutive = true;
                        for ($j = 1; $j < count($group); $j++) {
                            // Simple check: seats should have similar position
                            if (abs(ord($group[$j]['designator'][-1]) - ord($group[$j-1]['designator'][-1])) > 1) {
                                $isConsecutive = false;
                                break;
                            }
                        }

                        if ($isConsecutive) {
                            // Calculate total price - handle both array and numeric formats
                            $totalPrice = 0;
                            foreach ($group as $seat) {
                                if (isset($seat['price'])) {
                                    if (is_array($seat['price']) && isset($seat['price']['amount'])) {
                                        $totalPrice += (float)$seat['price']['amount'];
                                    } elseif (is_numeric($seat['price'])) {
                                        $totalPrice += (float)$seat['price'];
                                    }
                                }
                            }

                            $recommendations[] = [
                                'cabin_class' => $cabinClass,
                                'row' => $row['row_number'],
                                'seats' => array_map(function($s) {
                                    // Extract price value safely
                                    $price = 0;
                                    if (isset($s['price'])) {
                                        if (is_array($s['price']) && isset($s['price']['amount'])) {
                                            $price = (float)$s['price']['amount'];
                                        } elseif (is_numeric($s['price'])) {
                                            $price = (float)$s['price'];
                                        }
                                    }
                                    return [
                                        'designator' => $s['designator'],
                                        'service_id' => $s['service_id'] ?? null,
                                        'price' => $price,
                                    ];
                                }, $group),
                                'total_price' => $totalPrice,
                                'group_type' => $groupSize == 2 ? 'couple' : 'family',
                            ];
                        }
                    }
                }
            }
        }

        return $recommendations;
    }

    /**
     * Validate seat selection against airline rules
     */
    public function validateSeatSelection($selectedSeats, $passengers)
    {
        $errors = [];

        foreach ($selectedSeats as $seatIndex => $seat) {
            if ($seatIndex >= count($passengers)) {
                $errors[] = "Seat assigned to non-existent passenger";
                continue;
            }

            $passenger = $passengers[$seatIndex];
            $seatDesignator = $seat['designator'] ?? '';

            // Extract row number from seat (e.g., "14A" -> 14)
            $rowNumber = (int)preg_replace('/[^0-9]/', '', $seatDesignator);

            // Check if child/infant in exit row (most airlines don't allow)
            if (in_array($passenger['type'] ?? 'adult', ['child', 'infant'])) {
                if (in_array($rowNumber, [1, 10, 15])) { // Common exit rows
                    $errors[] = "Children/Infants cannot sit in exit rows (Seat: $seatDesignator)";
                }
            }

            // Check if infant has seat (some airlines allow lap infants)
            if (($passenger['type'] ?? 'adult') === 'infant') {
                $errors[] = "Infants typically sit on parent's lap. Assign seat to accompanying adult instead.";
            }
        }

        return $errors;
    }

    /**
     * Get cheapest prices for all dates in a given month
     * Optimized: Uses server-side caching and fetches sample dates then interpolates
     * Cache TTL: 30 minutes for real prices, prevents excessive API calls
     */
    public function getCheapestPricesForMonth(array $params)
    {
        // Build a cache key from the search parameters
        $cacheKey = 'flight_calendar_' . md5(json_encode([
            'origin' => $params['origin'],
            'destination' => $params['destination'],
            'month' => substr($params['start_date'], 0, 7),
            'passengers' => $params['passengers'] ?? 1,
            'cabin_class' => $params['cabin_class'] ?? 'economy'
        ]));

        // Try to get from cache first (30 minute TTL)
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

        // If Duffel provider not configured or inactive, log but continue and use fallback pricing
        $duffelEnabled = true;
        if (!$this->duffelProvider || !$this->duffelProvider->is_active) {
            Log::warning('Duffel provider not configured or inactive — using fallback prices for month');
            $duffelEnabled = false;
        }

        $startDate = \Carbon\Carbon::createFromFormat('Y-m-d', $params['start_date']);
        $endDate = \Carbon\Carbon::createFromFormat('Y-m-d', $params['end_date']);
        $today = \Carbon\Carbon::now()->startOfDay();
        $prices = [];
        $samplePrices = [];

        // Determine if month is entirely in the past, future, or partial
        if ($endDate->lt($today)) {
            // Entirely in the past: fill with null prices
            $currentDate = $startDate->clone();
            while ($currentDate->lte($endDate)) {
                $dateStr = $currentDate->format('Y-m-d');
                $prices[$dateStr] = [
                    'price' => null,
                    'available' => false,
                    'day' => $currentDate->format('d'),
                    'date' => $dateStr,
                    'reason' => 'past_date'
                ];
                $currentDate->addDay();
            }
            return $prices;
        }

        // If month is entirely in the future, sample all days
        $futureDates = [];
        $currentDate = $startDate->clone();
        while ($currentDate->lte($endDate)) {
            if ($currentDate->gt($today)) {
                $futureDates[] = $currentDate->clone();
            }
            $currentDate->addDay();
        }
        $futureDatesCount = count($futureDates);

        $sampleDates = [];
        if ($futureDatesCount > 0) {
            // Sample at most 4 dates spread across the future dates
            if ($futureDatesCount <= 4) {
                $sampleDates = $futureDates;
            } else {
                $step = max(1, floor($futureDatesCount / 4));
                for ($i = 0; $i < $futureDatesCount && count($sampleDates) < 4; $i += $step) {
                    $sampleDates[] = $futureDates[$i];
                }
            }
        }

        // Track rate limit errors to avoid log spam
        $rateLimitHit = false;

        // Fetch prices for sample dates only if Duffel is enabled; otherwise skip and rely on fallback
        foreach ($sampleDates as $sampleDate) {
            $dateStr = $sampleDate->format('Y-m-d');

            if (!$duffelEnabled) {
                continue;
            }

            try {
                $searchParams = [
                    'origin' => $params['origin'],
                    'destination' => $params['destination'],
                    'departure_date' => $dateStr,
                    'passengers' => $params['passengers'] ?? 1,
                    'cabin_class' => $params['cabin_class'] ?? 'economy'
                ];

                $results = $this->searchFlightsFromDuffel($searchParams);

                // Duffel returns offers nested in data.offers
                $offers = $results['data']['offers'] ?? $results['data'] ?? $results['offers'] ?? [];

                if (!empty($offers)) {
                    $cheapest = null;
                    $minPrice = PHP_INT_MAX;

                    foreach ($offers as $offer) {
                        if (!is_array($offer)) {
                            continue; // Skip non-array items
                        }

                        // Try different price paths
                        $price = null;
                        if (isset($offer['total_amount']['amount'])) {
                            $price = (float)$offer['total_amount']['amount'];
                        } elseif (isset($offer['total_amount']) && is_numeric($offer['total_amount'])) {
                            $price = (float)$offer['total_amount'];
                        } elseif (isset($offer['price']['total'])) {
                            $price = (float)$offer['price']['total'];
                        }

                        if ($price !== null && $price > 0 && $price < $minPrice) {
                            $minPrice = $price;
                            $cheapest = $offer;
                        }
                    }

                    if ($cheapest && $minPrice < PHP_INT_MAX) {
                        $samplePrices[$dateStr] = $minPrice;
                    }
                }
            } catch (\Exception $e) {
                // Only log non-rate-limit errors, track rate limits separately
                if (str_contains($e->getMessage(), 'rate_limit') || str_contains($e->getMessage(), 'Rate limit')) {
                    $rateLimitHit = true;
                } else {
                    Log::debug('Error fetching sample price for ' . $dateStr . ': ' . $e->getMessage());
                }
            }
        }

        // Log rate limit warning once instead of per-request
        if ($rateLimitHit) {
            Log::debug('Rate limit hit while fetching calendar prices for ' . $params['origin'] . '-' . $params['destination']);
        }

        // Average price from samples (if we got any)
        $avgPrice = !empty($samplePrices) ? array_sum($samplePrices) / count($samplePrices) : null;
        // Fallback: if no sample prices, use a static fallback (e.g., 500)
        if ($avgPrice === null && $startDate->gt($today)) {
            $avgPrice = 500; // fallback static price for demo
            Log::debug('Using fallback price for future month ' . $startDate->format('Y-m') . ': ' . $avgPrice);
        }

        // Now populate all dates in the month
        $currentDate = $startDate->clone();
        while ($currentDate->lte($endDate)) {
            $dateStr = $currentDate->format('Y-m-d');
            
            // Past dates: null price
            if ($currentDate->lte($today)) {
                $prices[$dateStr] = [
                    'price' => null,
                    'available' => false,
                    'day' => $currentDate->format('d'),
                    'date' => $dateStr,
                    'reason' => 'past_date'
                ];
            } 
            // Dates we fetched: actual prices
            else if (isset($samplePrices[$dateStr])) {
                $prices[$dateStr] = [
                    'price' => $samplePrices[$dateStr],
                    'currency' => 'USD',
                    'day' => $currentDate->format('d'),
                    'date' => $dateStr
                ];
            }
            // Other future dates: use average price (variation would require more API calls)
            else if ($avgPrice) {
                // Add small variation based on day of month (peak days slightly more expensive)
                $dayOfMonth = (int)$currentDate->format('d');
                $variation = 1 + (($dayOfMonth % 7) / 50); // ±14% variation
                $variedPrice = round($avgPrice * $variation);
                
                $prices[$dateStr] = [
                    'price' => $variedPrice,
                    'currency' => 'USD',
                    'day' => $currentDate->format('d'),
                    'date' => $dateStr
                ];
            } else {
                // No price data available
                $prices[$dateStr] = [
                    'price' => null,
                    'available' => false,
                    'day' => $currentDate->format('d'),
                    'date' => $dateStr
                ];
            }

            $currentDate->addDay();
        }

        // Cache the results for 30 minutes to speed up subsequent requests
        Cache::put($cacheKey, $prices, now()->addMinutes(30));

        return $prices;
    }
}
