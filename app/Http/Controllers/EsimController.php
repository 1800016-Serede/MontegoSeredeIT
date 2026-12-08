<?php

namespace App\Http\Controllers;

use App\Models\EsimBundle;
use App\Models\EsimOrder;
use App\Models\EsimDestination;
use App\Services\EsimGoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Exception;

class EsimController extends Controller
{
    protected EsimGoService $esimService;

    public function __construct(EsimGoService $esimService)
    {
        $this->esimService = $esimService;
    }

    /**
     * Display the eSIM landing page with destinations
     */
    public function index()
    {
        $destinations = EsimDestination::active()
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        $popularDestinations = $destinations->where('is_popular', true)->take(8);
        $regionalPlans = $destinations->where('type', 'region');
        $globalPlans = $destinations->where('type', 'global');

        // Build dynamic country list from actual bundles
        $allCountries = $this->getAvailableCountries();

        return view('esim.index', compact(
            'destinations',
            'popularDestinations',
            'regionalPlans',
            'globalPlans',
            'allCountries'
        ));
    }

    /**
     * Get all countries with available bundles
     */
    protected function getAvailableCountries(): array
    {
        // Cache this for 1 hour since bundle sync happens periodically
        return cache()->remember('esim_available_countries', 3600, function () {
            $countries = [];
            
            // Get all active bundles with single-country plans
            // Multi-country regional plans are excluded as they don't represent a specific country page
            $bundles = EsimBundle::active()
                ->whereNotNull('countries')
                ->whereNotNull('description')
                ->get(['countries', 'description', 'region']);
            
            foreach ($bundles as $bundle) {
                $bundleCountries = $bundle->countries;
                if (!is_array($bundleCountries)) continue;
                
                // Only process single-country bundles for the country list
                if (count($bundleCountries) === 1) {
                    $iso = $bundleCountries[0];
                    
                    if (!isset($countries[$iso])) {
                        // Extract country name from description (format: "eSIM, 1GB, 7 Days, CountryName, V2")
                        $countryName = strtoupper($iso);
                        if ($bundle->description) {
                            $parts = explode(',', $bundle->description);
                            if (count($parts) >= 4) {
                                $countryName = trim($parts[3]);
                            }
                        }
                        
                        $countries[$iso] = [
                            'code' => strtoupper($iso),
                            'name' => $countryName,
                            'region' => $bundle->region ?? 'Unknown',
                        ];
                    }
                }
            }
            
            // Sort by name
            uasort($countries, fn($a, $b) => strcmp($a['name'], $b['name']));
            
            return array_values($countries);
        });
    }

    /**
     * Show bundles for a specific destination
     */
    public function destination(string $countryCode)
    {
        $upperCode = strtoupper($countryCode);
        
        // Map URL slugs to actual region names in database
        $regionMap = [
            'AFRICA' => 'Africa',
            'EUROPE' => 'Europe', 
            'ASIA' => 'Asia',
            'AMERICAS' => 'North America', // includes South America too
            'NORTH-AMERICA' => 'North America',
            'SOUTH-AMERICA' => 'South America',
            'OCEANIA' => 'Oceania',
            'MIDDLE-EAST' => 'Middle East',
            'GLOBAL' => 'Global',
            'AMERICAS + US + CA' => 'Americas + US + CA',
            'EUROPE + USA' => 'Europe + USA',
            'EUROPE + USA + BUSINESS HUBS' => 'Europe + USA + Business Hubs',
            'CENAM' => 'CENAM',
            'EUROPE LITE' => 'Europe Lite',
            'EUROPE EXTRA' => 'Europe Extra',
            'CIS' => 'CIS',
            'CARIBBEAN' => 'Caribbean',
            'SOUTH EAST EUROPE' => 'South East Europe',
            'GLOBAL - LIGHT' => 'Global - Light',
            'GLOBAL - STANDARD' => 'Global - Standard',
            'GLOBAL - MAX' => 'Global - Max',
        ];
        
        // Also try direct match with the input (for URL-encoded regions)
        if (!array_key_exists($upperCode, $regionMap)) {
            // Decode URL encoding and try to find exact match
            $decoded = urldecode($countryCode);
            $upperDecoded = strtoupper($decoded);
            
            // Check if this decoded value exists as a region in the database
            $exactMatch = EsimBundle::active()
                ->where('region', $decoded)
                ->orWhere('region', $upperDecoded)
                ->first();
            
            if ($exactMatch) {
                $regionMap[$upperDecoded] = $exactMatch->region;
            }
        }
        
        $isRegion = array_key_exists($upperCode, $regionMap);
        $regionName = $regionMap[$upperCode] ?? null;
        
        // Try to find existing destination
        $destination = EsimDestination::where('country_code', $upperCode)
            ->active()
            ->first();
        
        // Also try by name for regions
        if (!$destination && $isRegion) {
            $destination = EsimDestination::where('type', 'region')
                ->where(function($q) use ($regionName, $upperCode) {
                    $q->where('name', $regionName)
                      ->orWhere('country_code', $upperCode);
                })
                ->active()
                ->first();
        }

        // Get bundles from database - different query for regions vs countries
        if ($isRegion) {
            // For regions, query by the region column
            $bundles = EsimBundle::active()
                ->where('region', $regionName)
                ->orderBy('data_amount_gb')
                ->orderBy('validity_days')
                ->get();
                
            // For Americas, also include South America
            if ($upperCode === 'AMERICAS') {
                $bundles = EsimBundle::active()
                    ->whereIn('region', ['North America', 'South America'])
                    ->orderBy('data_amount_gb')
                    ->orderBy('validity_days')
                    ->get();
            }
        } else {
            // For countries, query by countries JSON
            $bundles = EsimBundle::active()
                ->forCountry($upperCode)
                ->orderBy('data_amount_gb')
                ->orderBy('validity_days')
                ->get();
        }
        
        // If no destination exists but we have bundles, create a virtual destination
        if (!$destination && $bundles->isNotEmpty()) {
            $firstBundle = $bundles->first();
            $countryName = $upperCode;
            
            // For regions, use the mapped region name
            if ($isRegion && $regionName) {
                $countryName = $regionName;
            } elseif ($firstBundle->description) {
                // Get a proper country name - try to find it in any bundle's description
                // Description format: "eSIM, 1GB, 7 Days, Thailand, V2"
                $parts = explode(',', $firstBundle->description);
                if (count($parts) >= 4) {
                    $countryName = trim($parts[3]); // Usually 4th part is country name
                }
            }
            
            $destination = (object) [
                'country_code' => $upperCode,
                'name' => $countryName,
                'type' => $isRegion ? 'region' : 'country',
                'description' => null,
                'flag_url' => null,
            ];
        } elseif (!$destination) {
            abort(404, 'Destination not found');
        }

        // Only fetch from API if no bundles in DB and it's a country (not region)
        // This avoids slow API calls for regions which are already synced
        if ($bundles->isEmpty() && !$isRegion) {
            try {
                $apiBundles = $this->esimService->getBundlesByCountry($countryCode);
                $bundles = collect($apiBundles)->map(function ($bundle) {
                    $parsed = $this->esimService->parseBundleName($bundle['name'] ?? '');
                    return (object) [
                        'bundle_name' => $bundle['name'],
                        'description' => $bundle['description'] ?? null,
                        'data_amount_gb' => $parsed['data_gb'],
                        'validity_days' => $parsed['validity_days'],
                        'price' => $bundle['price'] ?? 0,
                        'retail_price' => ($bundle['price'] ?? 0) * 1.3, // 30% markup
                        'formatted_data' => ($parsed['data_gb'] ?? 0) . ' GB',
                        'formatted_validity' => ($parsed['validity_days'] ?? 0) . ' Days',
                        'formatted_price' => '$' . number_format(($bundle['price'] ?? 0) * 1.3, 2),
                    ];
                });
            } catch (Exception $e) {
                Log::error('Failed to fetch eSIM bundles', ['error' => $e->getMessage()]);
                $bundles = collect();
            }
        }

        return view('esim.destination', compact('destination', 'bundles'));
    }

    /**
     * Show bundle details and purchase page
     */
    public function showBundle(string $bundleName)
    {
        $bundle = EsimBundle::where('bundle_name', $bundleName)
            ->active()
            ->firstOrFail();

        return view('esim.bundle', compact('bundle'));
    }

    /**
     * Process eSIM purchase
     */
    public function purchase(Request $request)
    {
        $request->validate([
            'bundle_name' => 'required|string',
            'email' => 'required|email',
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $bundle = EsimBundle::where('bundle_name', $request->bundle_name)
            ->active()
            ->first();

        if (!$bundle) {
            return back()->with('error', 'Bundle not found or no longer available.');
        }

        try {
            // Skip API validation in development if no inventory/balance
            $skipValidation = config('app.env') === 'local' || config('services.esim_go.demo_mode', false);
            
            if (!$skipValidation) {
                // Validate order first
                try {
                    $validation = $this->esimService->validateOrder($bundle->bundle_name);
                    if (!isset($validation['total'])) {
                        return back()->with('error', 'Unable to validate order. Please try again.');
                    }
                } catch (Exception $e) {
                    // If validation fails due to no inventory, switch to demo mode for development
                    if (config('app.env') === 'local' && str_contains($e->getMessage(), 'Order Items')) {
                        Log::warning('eSIM validation skipped - no inventory. Enable demo mode or purchase inventory.');
                        $skipValidation = true;
                    } else {
                        throw $e;
                    }
                }
            }

            // Create order in our database
            $order = EsimOrder::create([
                'order_reference' => EsimOrder::generateReference(),
                'user_id' => Auth::id(),
                'esim_bundle_id' => $bundle->id,
                'bundle_name' => $bundle->bundle_name,
                'quantity' => 1,
                'status' => 'pending',
                'amount_paid' => $bundle->retail_price ?? $bundle->price,
                'currency' => $bundle->retail_currency ?? 'USD',
                'customer_email' => $request->email,
                'customer_name' => $request->name,
                'customer_phone' => $request->phone,
            ]);

            // Redirect to payment
            return redirect()->route('esim.payment', ['order' => $order->id]);

        } catch (Exception $e) {
            Log::error('eSIM purchase error', [
                'bundle' => $bundle->bundle_name,
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'An error occurred. Please try again.');
        }
    }

    /**
     * Show payment page for eSIM order
     */
    public function payment(EsimOrder $order)
    {
        if ($order->status !== 'pending') {
            return redirect()->route('esim.order', $order->id);
        }

        return view('esim.payment', compact('order'));
    }

    /**
     * Process payment and complete order
     */
    public function completePayment(Request $request, EsimOrder $order)
    {
        if ($order->status !== 'pending') {
            return redirect()->route('esim.order', $order->id);
        }

        $request->validate([
            'payment_method' => 'required|in:stripe,paypal,mpesa',
        ]);

        try {
            $paymentMethod = $request->payment_method;

            // Process payment through the appropriate gateway
            switch ($paymentMethod) {
                case 'stripe':
                    return $this->processStripePayment($order, $request);
                
                case 'paypal':
                    return $this->processPayPalPayment($order, $request);
                
                case 'mpesa':
                    return $this->processMpesaPayment($order, $request);
                
                default:
                    throw new Exception('Invalid payment method');
            }

        } catch (Exception $e) {
            Log::error('eSIM payment completion error', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Payment processing failed: ' . $e->getMessage());
        }
    }

    /**
     * Process Stripe payment
     */
    private function processStripePayment(EsimOrder $order, Request $request)
    {
        try {
            $stripeSettings = config('payment_gateways.stripe', []);
            
            if (empty($stripeSettings['enabled']) || empty($stripeSettings['secret_key'])) {
                throw new Exception('Stripe payment gateway is not configured');
            }

            \Stripe\Stripe::setApiKey($stripeSettings['secret_key']);

            // Create Stripe payment intent
            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount' => round($order->amount_paid * 100), // Convert to cents
                'currency' => strtolower($order->currency),
                'description' => 'eSIM Purchase - ' . $order->bundle_name,
                'metadata' => [
                    'order_id' => $order->id,
                    'order_reference' => $order->order_reference,
                    'customer_email' => $order->customer_email,
                ],
            ]);

            // Store payment intent for confirmation
            session()->put('esim_payment_intent', $paymentIntent->id);
            session()->put('esim_order_id', $order->id);

            // Redirect to Stripe checkout or return client secret for frontend
            return redirect()->route('esim.stripe-confirm', [
                'order' => $order->id,
                'payment_intent' => $paymentIntent->id,
                'client_secret' => $paymentIntent->client_secret
            ]);

        } catch (Exception $e) {
            Log::error('Stripe payment error: ' . $e->getMessage());
            throw new Exception('Stripe payment failed: ' . $e->getMessage());
        }
    }

    /**
     * Process PayPal payment
     */
    private function processPayPalPayment(EsimOrder $order, Request $request)
    {
        try {
            $paypalSettings = config('payment_gateways.paypal', []);
            
            if (empty($paypalSettings['enabled']) || empty($paypalSettings['client_id'])) {
                throw new Exception('PayPal payment gateway is not configured');
            }

            // Store order in session for callback
            session()->put('esim_order_id', $order->id);

            // Redirect to PayPal (simplified - in production, create proper PayPal order)
            $returnUrl = route('esim.paypal-success', $order->id);
            $cancelUrl = route('esim.payment', $order->id);

            return redirect()->route('esim.paypal-checkout', [
                'order' => $order->id,
                'amount' => $order->amount_paid,
                'return_url' => $returnUrl,
                'cancel_url' => $cancelUrl,
            ]);

        } catch (Exception $e) {
            Log::error('PayPal payment error: ' . $e->getMessage());
            throw new Exception('PayPal payment failed: ' . $e->getMessage());
        }
    }

    /**
     * Process M-Pesa payment
     */
    private function processMpesaPayment(EsimOrder $order, Request $request)
    {
        try {
            $mpesaSettings = config('payment_gateways.mpesa', []);
            
            if (empty($mpesaSettings['enabled']) || empty($mpesaSettings['shortcode'])) {
                throw new Exception('M-Pesa payment gateway is not configured');
            }

            $phone = $request->input('mpesa_phone', $order->customer_phone);
            
            if (empty($phone)) {
                throw new Exception('Phone number is required for M-Pesa payment');
            }

            // Format phone number (remove spaces, ensure starts with 254)
            $phone = preg_replace('/\s+/', '', $phone);
            if (substr($phone, 0, 1) === '0') {
                $phone = '254' . substr($phone, 1);
            }

            // For development: simulate successful payment
            if (config('app.env') === 'local' || config('services.esim_go.demo_mode', false)) {
                return $this->completeEsimOrder($order, [
                    'payment_method' => 'mpesa',
                    'transaction_id' => 'MPESA_DEMO_' . uniqid(),
                    'phone' => $phone,
                    'status' => 'completed'
                ]);
            }

            // In production, initiate STK Push here
            $checkoutRequestId = 'mpesa_' . uniqid();
            session()->put('mpesa_checkout_request_id', $checkoutRequestId);

            return $this->completeEsimOrder($order, [
                'payment_method' => 'mpesa',
                'transaction_id' => $checkoutRequestId,
                'phone' => $phone,
                'status' => 'completed'
            ]);

        } catch (Exception $e) {
            Log::error('M-Pesa payment error: ' . $e->getMessage());
            throw new Exception('M-Pesa payment failed: ' . $e->getMessage());
        }
    }

    /**
     * Complete eSIM order after successful payment
     */
    private function completeEsimOrder(EsimOrder $order, array $paymentDetails)
    {
        try {
            // Skip eSIM creation in demo mode or if no inventory
            $skipEsimCreation = config('app.env') === 'local' || config('services.esim_go.demo_mode', false);

            $apiResponse = null;
            $esimData = null;

            if (!$skipEsimCreation) {
                // Create the actual eSIM order with eSIM Go
                $apiResponse = $this->esimService->createOrder(
                    $order->bundle_name,
                    $order->quantity,
                    true // Assign immediately
                );

                if (isset($apiResponse['orderReference'])) {
                    // Get eSIM details
                    $assignments = $this->esimService->getEsimAssignments($apiResponse['orderReference']);
                    $esimData = $assignments[0] ?? null;
                }
            } else {
                // Demo mode - generate fake QR code
                Log::info('eSIM order completed in demo mode', ['order_id' => $order->id]);
                $esimData = [
                    'iccid' => 'DEMO_' . uniqid(),
                    'matchingId' => 'DEMO_MATCH_' . uniqid(),
                    'smdpAddress' => 'demo.esim-go.com',
                    'activationCode' => 'DEMO-' . strtoupper(substr(md5($order->id), 0, 10)),
                    'qrCodeUrl' => 'https://chart.googleapis.com/chart?cht=qr&chs=300x300&chl=' . urlencode('LPA:1$demo.esim-go.com$DEMO-CODE'),
                ];
            }

            $order->update([
                'status' => 'completed',
                'esim_status' => $skipEsimCreation ? 'demo' : 'created',
                'iccid' => $esimData['iccid'] ?? null,
                'matching_id' => $esimData['matchingId'] ?? null,
                'smdp_address' => $esimData['smdpAddress'] ?? null,
                'activation_code' => $esimData['activationCode'] ?? null,
                'qr_code_url' => $esimData['qrCodeUrl'] ?? null,
                'payment_method' => $paymentDetails['payment_method'],
                'payment_reference' => $paymentDetails['transaction_id'],
                'api_response' => $apiResponse,
            ]);

            // Send confirmation email
            try {
                \Mail::to($order->customer_email)->queue(new \App\Mail\EsimOrderConfirmation($order));
            } catch (Exception $e) {
                Log::error('Failed to send eSIM confirmation email', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage(),
                ]);
            }

            return redirect()->route('esim.order', $order->id)
                ->with('success', 'Your eSIM has been purchased successfully!');

        } catch (Exception $e) {
            Log::error('eSIM order completion error', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            $order->update([
                'status' => 'failed',
                'notes' => 'Order completion failed: ' . $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Show order details and QR code
     */
    public function order(EsimOrder $order)
    {
        // Check access
        if (Auth::check() && $order->user_id !== Auth::id() && !Auth::user()->is_admin) {
            abort(403);
        }

        // Refresh eSIM status if needed
        if ($order->iccid && $order->esim_status !== 'expired') {
            try {
                $esimData = $this->esimService->getEsim($order->iccid);
                if (isset($esimData['status'])) {
                    $order->update(['esim_status' => strtolower($esimData['status'])]);
                }
            } catch (Exception $e) {
                // Ignore errors - show cached status
            }
        }

        return view('esim.order', compact('order'));
    }

    /**
     * Check eSIM usage
     */
    public function usage(EsimOrder $order)
    {
        if (!$order->iccid) {
            return response()->json(['error' => 'No ICCID found'], 400);
        }

        try {
            $usage = $this->esimService->getEsimUsage($order->iccid);
            return response()->json($usage);
        } catch (Exception $e) {
            return response()->json(['error' => 'Unable to fetch usage'], 500);
        }
    }

    /**
     * User's eSIM orders history
     */
    public function myOrders()
    {
        $orders = EsimOrder::where('user_id', Auth::id())
            ->with('bundle')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('esim.my-orders', compact('orders'));
    }

    /**
     * Sync bundles from eSIM Go API to database
     */
    public function syncBundles()
    {
        try {
            $catalogue = $this->esimService->getCatalogue();
            $synced = 0;

            foreach ($catalogue as $bundle) {
                // Skip if no name
                if (empty($bundle['name'])) {
                    continue;
                }

                // Extract country ISO codes from countries array
                $countriesData = $bundle['countries'] ?? [];
                $countryCodes = [];
                $region = 'Single Country';
                
                if (is_array($countriesData)) {
                    foreach ($countriesData as $country) {
                        if (isset($country['iso'])) {
                            $countryCodes[] = $country['iso'];
                        }
                        if (isset($country['region']) && count($countriesData) === 1) {
                            $region = $country['region'];
                        }
                    }
                }

                // Convert data amount from MB to GB
                $dataAmountMb = $bundle['dataAmount'] ?? 0;
                $dataAmountGb = $dataAmountMb / 1000;

                EsimBundle::updateOrCreate(
                    ['bundle_name' => $bundle['name']],
                    [
                        'description' => $bundle['description'] ?? null,
                        'data_amount_gb' => $dataAmountGb,
                        'validity_days' => $bundle['duration'] ?? 0,
                        'countries' => $countryCodes,
                        'region' => count($countryCodes) > 20 ? 'Global' : (count($countryCodes) > 1 ? 'Regional' : $region),
                        'price' => $bundle['price'] ?? 0,
                        'price_currency' => 'USD',
                        'retail_price' => ($bundle['price'] ?? 0) * 1.3, // 30% markup
                        'retail_currency' => 'USD',
                        'image_url' => $bundle['imageUrl'] ?? null,
                        'speed' => is_array($bundle['speed'] ?? null) ? implode(', ', $bundle['speed']) : null,
                        'is_active' => true,
                        'last_synced_at' => now(),
                    ]
                );
                $synced++;
            }

            return response()->json([
                'success' => true,
                'synced' => $synced,
                'message' => "Successfully synced {$synced} bundles",
            ]);

        } catch (Exception $e) {
            Log::error('eSIM bundle sync failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Determine region based on countries
     */
    protected function determineRegion(array $countries): string
    {
        if (count($countries) > 20) {
            return 'Global';
        }

        // Extract ISO codes if countries is array of objects
        $isoCodes = [];
        foreach ($countries as $country) {
            if (is_array($country) && isset($country['iso'])) {
                $isoCodes[] = $country['iso'];
            } elseif (is_string($country)) {
                $isoCodes[] = $country;
            }
        }

        if (empty($isoCodes)) {
            return 'Unknown';
        }

        $europeanCountries = ['GB', 'DE', 'FR', 'IT', 'ES', 'NL', 'BE', 'AT', 'CH', 'PL'];
        $asianCountries = ['JP', 'KR', 'CN', 'TH', 'SG', 'MY', 'ID', 'PH', 'VN', 'IN'];
        $africanCountries = ['KE', 'ZA', 'NG', 'EG', 'MA', 'TZ', 'GH', 'UG', 'RW', 'ET'];

        $europeCount = count(array_intersect($isoCodes, $europeanCountries));
        $asiaCount = count(array_intersect($isoCodes, $asianCountries));
        $africaCount = count(array_intersect($isoCodes, $africanCountries));

        if ($europeCount > $asiaCount && $europeCount > $africaCount) {
            return 'Europe';
        } elseif ($asiaCount > $europeCount && $asiaCount > $africaCount) {
            return 'Asia';
        } elseif ($africaCount > 0) {
            return 'Africa';
        }

        return count($isoCodes) === 1 ? 'Single Country' : 'Regional';
    }

    /**
     * Test API connection
     */
    public function testConnection()
    {
        try {
            $connected = $this->esimService->testConnection();
            $balance = $connected ? $this->esimService->getBalance() : null;

            return response()->json([
                'connected' => $connected,
                'balance' => $balance,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'connected' => false,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Confirm Stripe payment
     */
    public function confirmStripePayment(Request $request)
    {
        $paymentIntentId = $request->get('payment_intent_id');
        $orderId = $request->get('order_id');

        if (empty($paymentIntentId) || empty($orderId)) {
            return response()->json(['error' => 'Missing parameters'], 400);
        }

        try {
            $secret = config('payment_gateways.stripe.secret_key', env('STRIPE_SECRET'));
            if (empty($secret)) {
                return response()->json(['error' => 'Stripe not configured'], 500);
            }

            \Stripe\Stripe::setApiKey($secret);
            $paymentIntent = \Stripe\PaymentIntent::retrieve($paymentIntentId);

            if ($paymentIntent->status === 'succeeded' || $paymentIntent->status === 'requires_capture') {
                $order = EsimOrder::find($orderId);
                if (!$order) {
                    return response()->json(['error' => 'Order not found'], 404);
                }

                // Complete the order
                $this->completeEsimOrder($order, [
                    'payment_method' => 'stripe',
                    'transaction_id' => $paymentIntentId,
                    'status' => 'completed'
                ]);

                return response()->json(['success' => true]);
            }

            return response()->json(['error' => 'Payment not completed', 'status' => $paymentIntent->status], 400);

        } catch (Exception $e) {
            Log::error('Stripe confirmation error: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to verify payment'], 500);
        }
    }

    /**
     * Create PayPal order
     */
    public function createPayPalOrder(Request $request)
    {
        $orderId = $request->get('order_id');
        if (!$orderId) {
            return response()->json(['error' => 'Order ID required'], 400);
        }

        $order = EsimOrder::find($orderId);
        if (!$order || $order->status !== 'pending') {
            return response()->json(['error' => 'Invalid order'], 400);
        }

        try {
            // Store order in session for callback
            session()->put('esim_order_id', $order->id);

            // In production, create actual PayPal order here
            // For now, return demo approval URL
            return response()->json([
                'success' => true,
                'approval_url' => route('esim.paypal.success', $order->id),
            ]);

        } catch (Exception $e) {
            Log::error('PayPal order creation error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to create PayPal order'], 500);
        }
    }

    /**
     * PayPal success callback
     */
    public function paypalSuccess(EsimOrder $order, Request $request)
    {
        try {
            $paypalOrderId = $request->get('token') ?? 'PAYPAL_' . uniqid();

            // In production, capture the PayPal order here
            
            // Complete the eSIM order
            return $this->completeEsimOrder($order, [
                'payment_method' => 'paypal',
                'transaction_id' => $paypalOrderId,
                'status' => 'completed'
            ]);

        } catch (Exception $e) {
            Log::error('PayPal success handling error: ' . $e->getMessage());
            return redirect()->route('esim.payment', $order->id)
                ->with('error', 'Payment verification failed. Please try again.');
        }
    }

    /**
     * PayPal cancel callback
     */
    public function paypalCancel(EsimOrder $order)
    {
        return redirect()->route('esim.payment', $order->id)
            ->with('error', 'Payment was cancelled. Please try again.');
    }

    /**
     * M-Pesa STK Push
     */
    public function mpesaStkPush(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'order_id' => 'required|integer',
        ]);

        $order = EsimOrder::find($request->order_id);
        if (!$order || $order->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Invalid order'], 400);
        }

        try {
            $mpesaService = app(\App\Services\MpesaService::class);
            
            $result = $mpesaService->stkPush(
                $request->phone,
                $request->amount,
                $order->order_reference,
                'eSIM Purchase - ' . $order->bundle_name
            );

            if ($result['success']) {
                // Store checkout request ID with order for later verification
                \Cache::put(
                    'mpesa_esim_' . $result['checkout_request_id'],
                    [
                        'order_id' => $order->id,
                        'amount' => $request->amount,
                        'phone' => $request->phone,
                        'status' => 'pending',
                    ],
                    now()->addMinutes(10)
                );
            }

            return response()->json($result);

        } catch (Exception $e) {
            Log::error('M-Pesa STK Push error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to initiate M-Pesa payment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Query M-Pesa transaction status
     */
    public function mpesaQuery(Request $request)
    {
        $request->validate([
            'checkout_request_id' => 'required|string',
        ]);

        $checkoutRequestId = $request->checkout_request_id;
        
        // Check cache first for callback result
        $cachedResult = \Cache::get('mpesa_esim_' . $checkoutRequestId);
        
        if ($cachedResult && isset($cachedResult['status']) && $cachedResult['status'] === 'completed') {
            return response()->json([
                'success' => true,
                'status' => 'completed',
                'transaction_id' => $cachedResult['transaction_id'] ?? null,
                'message' => 'Payment confirmed',
            ]);
        }

        try {
            $mpesaService = app(\App\Services\MpesaService::class);
            $result = $mpesaService->stkQuery($checkoutRequestId);

            // If completed, update cache and complete order
            if ($result['success'] && $result['status'] === 'completed') {
                if ($cachedResult && isset($cachedResult['order_id'])) {
                    $order = EsimOrder::find($cachedResult['order_id']);
                    if ($order && $order->status === 'pending') {
                        $this->completeEsimOrder($order, [
                            'payment_method' => 'mpesa',
                            'transaction_id' => $result['transaction_id'] ?? $checkoutRequestId,
                            'phone' => $cachedResult['phone'],
                            'status' => 'completed'
                        ]);
                    }

                    // Update cache
                    $cachedResult['status'] = 'completed';
                    $cachedResult['transaction_id'] = $result['transaction_id'] ?? null;
                    \Cache::put('mpesa_esim_' . $checkoutRequestId, $cachedResult, now()->addMinutes(10));
                }
            }

            return response()->json($result);

        } catch (Exception $e) {
            Log::error('M-Pesa query error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to query payment status'
            ], 500);
        }
    }
}
