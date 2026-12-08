<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use GuzzleHttp\Client;
use App\Mail\BookingConfirmation;

class PaymentController extends Controller
{
    /**
     * Create a Stripe Checkout session and return the session id
     */
    public function createStripeSession(Request $request)
    {
        $secret = env('STRIPE_SECRET');
        if (empty($secret) || !class_exists('\\Stripe\\StripeClient')) {
            Log::error('Stripe SDK not available or STRIPE_SECRET missing.');
            return response()->json(['error' => 'Stripe not configured. Please set STRIPE_SECRET and install stripe/stripe-php.'], 500);
        }

        $stripe = new \Stripe\StripeClient($secret);

        // Expected payload: amount (in cents), currency, success_url, cancel_url
        $amount = $request->get('amount');
        $currency = $request->get('currency', 'usd');

        try {
            $metadata = [];
            if ($request->get('booking_id')) {
                $metadata['booking_id'] = $request->get('booking_id');
            }

            $session = $stripe->checkout->sessions->create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => $currency,
                        'product_data' => ['name' => $request->get('description', 'Booking')],
                        'unit_amount' => (int) $amount,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => $request->get('success_url'),
                'cancel_url' => $request->get('cancel_url'),
                'metadata' => $metadata,
            ]);

            return response()->json(['id' => $session->id]);
        } catch (\Exception $e) {
            Log::error('Stripe session create failed: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to create Stripe session'], 500);
        }
    }

    /**
     * Placeholder for PayPal create order. Requires PayPal SDK to be installed and configured.
     */
    public function createPayPalOrder(Request $request)
    {
        $clientId = env('PAYPAL_CLIENT_ID');
        $secret = env('PAYPAL_SECRET');
        if (empty($clientId) || empty($secret)) {
            return response()->json(['error' => 'PayPal not configured. Please set PAYPAL_CLIENT_ID and PAYPAL_SECRET.'], 500);
        }

        $amount = $request->get('amount'); // amount in cents
        $currency = strtoupper($request->get('currency', 'USD'));
        $returnUrl = $request->get('success_url', url('/payment/success'));
        $cancelUrl = $request->get('cancel_url', url()->current());

        $base = env('PAYPAL_ENVIRONMENT', 'sandbox') === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';

        try {
            $g = new Client();
            // Get access token
            $tokenResp = $g->post($base . '/v1/oauth2/token', [
                'auth' => [$clientId, $secret],
                'form_params' => ['grant_type' => 'client_credentials']
            ]);
            $tokenData = json_decode((string) $tokenResp->getBody(), true);
            $accessToken = $tokenData['access_token'] ?? null;
            if (!$accessToken) {
                return response()->json(['error' => 'Unable to obtain PayPal access token'], 500);
            }

            $orderAmount = number_format(((int)$amount) / 100, 2, '.', '');
            $orderPayload = [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'amount' => [
                        'currency_code' => $currency,
                        'value' => $orderAmount,
                    ]
                ]],
                'application_context' => [
                    'return_url' => $returnUrl,
                    'cancel_url' => $cancelUrl,
                ]
            ];

            $orderResp = $g->post($base . '/v2/checkout/orders', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json'
                ],
                'json' => $orderPayload,
            ]);

            $orderData = json_decode((string) $orderResp->getBody(), true);
            $approveLink = null;
            foreach ($orderData['links'] ?? [] as $l) {
                if (($l['rel'] ?? '') === 'approve') {
                    $approveLink = $l['href'];
                    break;
                }
            }

            return response()->json(['order' => $orderData, 'approve_link' => $approveLink]);
        } catch (\Exception $e) {
            Log::error('PayPal order creation failed: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to create PayPal order'], 500);
        }
    }

    /**
     * Placeholder for M-Pesa STK push integration.
     */
    public function createMpesaPayment(Request $request)
    {
        // Minimal Safaricom Daraja STK Push implementation (Sandbox)
        $consumerKey = env('MPESA_CONSUMER_KEY');
        $consumerSecret = env('MPESA_CONSUMER_SECRET');
        $shortcode = env('MPESA_SHORTCODE');
        $passkey = env('MPESA_PASSKEY');
        $env = env('MPESA_ENVIRONMENT', 'sandbox');

        if (empty($consumerKey) || empty($consumerSecret) || empty($shortcode) || empty($passkey)) {
            return response()->json(['error' => 'M-Pesa not configured. Please set MPESA_CONSUMER_KEY, MPESA_CONSUMER_SECRET, MPESA_SHORTCODE, MPESA_PASSKEY.'], 500);
        }

        $amount = $request->get('amount');
        $phone = $request->get('phone');
        if (empty($amount) || empty($phone)) {
            return response()->json(['error' => 'Amount and phone are required for STK Push.'], 400);
        }

        $base = $env === 'production' ? 'https://api.safaricom.co.ke' : 'https://sandbox.safaricom.co.ke';

        try {
            $g = new Client();
            // Get OAuth token
            $tokenResp = $g->get($base . '/oauth/v1/generate?grant_type=client_credentials', [
                'auth' => [$consumerKey, $consumerSecret]
            ]);
            $tokenData = json_decode((string) $tokenResp->getBody(), true);
            $accessToken = $tokenData['access_token'] ?? null;
            if (!$accessToken) {
                return response()->json(['error' => 'Unable to obtain M-Pesa access token'], 500);
            }

            $timestamp = date('YmdHis');
            $password = base64_encode($shortcode . $passkey . $timestamp);

            $payload = [
                'BusinessShortCode' => $shortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => (int)$amount,
                'PartyA' => $phone,
                'PartyB' => $shortcode,
                'PhoneNumber' => $phone,
                'CallBackURL' => $request->get('callback_url', url('/payment/mpesa/callback')),
                'AccountReference' => $request->get('account_reference', 'Booking'),
                'TransactionDesc' => $request->get('transaction_desc', 'Payment for booking'),
            ];

            $resp = $g->post($base . '/mpesa/stkpush/v1/processrequest', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json'
                ],
                'json' => $payload,
            ]);

            $data = json_decode((string) $resp->getBody(), true);

            // If booking_id passed, store mapping from CheckoutRequestID to booking for reconciliation
            $bookingId = $request->get('booking_id');
            if (!empty($bookingId) && isset($data['CheckoutRequestID'])) {
                try {
                    $booking = \App\Models\Booking::find($bookingId);
                    if ($booking) {
                        $details = $booking->details ?? [];
                        $details['mpesa_request'] = [
                            'checkout_request_id' => $data['CheckoutRequestID'] ?? null,
                            'merchant_request_id' => $data['MerchantRequestID'] ?? null,
                            'amount' => (int) $amount,
                            'phone' => $phone,
                            'initiated_at' => date('c'),
                        ];
                        $booking->details = $details;
                        $booking->save();
                    }
                } catch (\Exception $e) {
                    Log::warning('Failed to save M-Pesa request mapping: ' . $e->getMessage());
                }
            }

            return response()->json(['response' => $data]);
        } catch (\Exception $e) {
            Log::error('M-Pesa STK push failed: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to initiate M-Pesa payment'], 500);
        }
    }

    /**
     * Handle Stripe webhook events (checkout.session.completed)
     */
    public function handleStripeWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookSecret = env('STRIPE_WEBHOOK_SECRET');

        if (empty($webhookSecret)) {
            Log::error('Stripe webhook secret not configured');
            return response()->json(['error' => 'Webhook misconfigured'], 500);
        }

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
        } catch (\UnexpectedValueException $e) {
            // Invalid payload
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $bookingId = $session->metadata->booking_id ?? null;
            
            if ($bookingId) {
                Log::info('Stripe webhook received for booking', ['booking_id' => $bookingId]);
                
                $booking = \App\Models\Booking::find($bookingId);
                if ($booking) {
                    // Store payment info
                    $details = $booking->details ?? [];
                    $details['payment'] = [
                        'provider' => 'stripe',
                        'stripe_session_id' => $session->id ?? null,
                        'payment_status' => $session->payment_status ?? null,
                        'amount_total' => ($session->amount_total ?? 0) / 100,
                        'currency' => $session->currency ?? 'usd',
                        'paid_at' => date('c'),
                    ];
                    $booking->details = $details;
                    $booking->save();

                    // Check if this is a vacation package booking
                    $packageType = $details['package_type'] ?? null;
                    
                    if ($packageType === 'vacation_package') {
                        // Use BookingFinalizerService to finalize with flight/hotel APIs
                        try {
                            $finalizerService = app(\App\Services\BookingFinalizerService::class);
                            $result = $finalizerService->finalizeVacationPackageBooking($booking);
                            
                            Log::info('Vacation package finalization result', [
                                'booking_id' => $bookingId,
                                'success' => $result['success'],
                                'errors' => $result['errors'] ?? [],
                            ]);
                        } catch (\Exception $e) {
                            Log::error('Failed to finalize vacation package', [
                                'booking_id' => $bookingId,
                                'error' => $e->getMessage(),
                            ]);
                            // Still mark as confirmed even if API calls fail
                            $booking->status = 'confirmed_pending_supplier';
                            $booking->save();
                        }
                    } else {
                        // Regular booking - just confirm
                        $booking->status = 'confirmed';
                        $booking->save();

                        // Send confirmation email
                        try {
                            $email = $details['billing']['email'] ?? $details['contact_email'] ?? null;
                            if ($email) {
                                Mail::to($email)->queue(new BookingConfirmation($booking));
                            }
                        } catch (\Exception $e) {
                            Log::error('Failed to queue booking confirmation after webhook: ' . $e->getMessage());
                        }
                    }
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Create a Stripe PaymentIntent for inline card payments (Stripe Elements).
     */
    public function createPaymentIntent(Request $request)
    {
        $secret = env('STRIPE_SECRET');
        if (empty($secret) || !class_exists('\Stripe\StripeClient')) {
            Log::error('Stripe SDK not available or STRIPE_SECRET missing.');
            return response()->json(['error' => 'Stripe not configured.'], 500);
        }

        $bookingId = $request->get('booking_id');
        $amount = $request->get('amount'); // cents
        $currency = $request->get('currency', 'usd');

        try {
            $stripe = new \Stripe\StripeClient($secret);
            $pi = $stripe->paymentIntents->create([
                'amount' => (int) $amount,
                'currency' => strtolower($currency),
                'metadata' => ['booking_id' => $bookingId],
            ]);

            return response()->json(['client_secret' => $pi->client_secret, 'id' => $pi->id]);
        } catch (\Exception $e) {
            Log::error('Stripe createPaymentIntent failed: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to create payment intent'], 500);
        }
    }

    /**
     * Confirm payment intent server-side (verify succeeded) and update booking.
     */
    public function confirmStripePayment(Request $request)
    {
        $secret = env('STRIPE_SECRET');
        if (empty($secret) || !class_exists('\Stripe\StripeClient')) {
            Log::error('Stripe SDK not available or STRIPE_SECRET missing.');
            return response()->json(['error' => 'Stripe not configured.'], 500);
        }

        $paymentIntentId = $request->get('payment_intent_id');
        $bookingId = $request->get('booking_id');
        if (empty($paymentIntentId) || empty($bookingId)) {
            return response()->json(['error' => 'Missing parameters'], 400);
        }

        try {
            $stripe = new \Stripe\StripeClient($secret);
            $pi = $stripe->paymentIntents->retrieve($paymentIntentId, []);

            if ($pi->status === 'succeeded' || $pi->status === 'requires_capture') {
                $booking = \App\Models\Booking::find($bookingId);
                if ($booking) {
                    $booking->status = 'confirmed';
                    $details = $booking->details ?? [];
                    $details['payment'] = $details['payment'] ?? [];
                    $details['payment']['provider'] = 'stripe';
                    $details['payment']['payment_intent_id'] = $paymentIntentId;
                    $details['payment']['amount_received'] = ($pi->amount_received ?? $pi->amount) / 100;
                    $details['payment']['currency'] = $pi->currency ?? null;
                    $details['payment']['paid_at'] = date('c');
                    $booking->details = $details;
                    $booking->save();

                    try {
                        if (!empty($booking->details['billing']['email'])) {
                            Mail::to($booking->details['billing']['email'])->queue(new BookingConfirmation($booking));
                        }
                    } catch (\Exception $e) {
                        Log::error('Failed to queue booking confirmation after Stripe confirm: ' . $e->getMessage());
                    }
                }

                return response()->json(['success' => true]);
            }

            return response()->json(['error' => 'Payment not completed', 'status' => $pi->status], 400);
        } catch (\Exception $e) {
            Log::error('Stripe confirmPayment failed: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to verify payment intent'], 500);
        }
    }

    /**
     * Capture PayPal order after user returns from approval.
     */
    public function capturePayPalReturn(Request $request)
    {
        $orderId = $request->get('token') ?? $request->get('orderId');
        $bookingId = $request->get('booking_id');
        if (empty($orderId)) {
            return redirect()->route('payment.success', ['status' => 'error']);
        }

        $clientId = env('PAYPAL_CLIENT_ID');
        $secret = env('PAYPAL_SECRET');
        $base = env('PAYPAL_ENVIRONMENT', 'sandbox') === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';

        try {
            $g = new Client();
            $tokenResp = $g->post($base . '/v1/oauth2/token', [
                'auth' => [$clientId, $secret],
                'form_params' => ['grant_type' => 'client_credentials']
            ]);
            $tokenData = json_decode((string) $tokenResp->getBody(), true);
            $accessToken = $tokenData['access_token'] ?? null;
            if (!$accessToken) {
                return redirect()->route('payment.success', ['status' => 'error']);
            }

            // Capture the order
            $captureResp = $g->post($base . '/v2/checkout/orders/' . $orderId . '/capture', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json'
                ]
            ]);

            $captureData = json_decode((string) $captureResp->getBody(), true);

            if ($bookingId) {
                $booking = \App\Models\Booking::find($bookingId);
                if ($booking) {
                    $details = $booking->details ?? [];
                    $details['payment'] = [
                        'provider' => 'paypal',
                        'order_id' => $orderId,
                        'capture' => $captureData,
                        'paid_at' => date('c'),
                    ];
                    $booking->details = $details;
                    $booking->save();

                    // Check if this is a vacation package booking
                    $packageType = $details['package_type'] ?? ($details['type'] ?? null);
                    
                    if ($packageType === 'vacation_package') {
                        // Use BookingFinalizerService to finalize with Duffel/Amadeus APIs
                        try {
                            $finalizerService = app(\App\Services\BookingFinalizerService::class);
                            $finalizerService->finalizeVacationPackageBooking($booking, [
                                'provider' => 'paypal',
                                'order_id' => $orderId,
                                'capture' => $captureData,
                            ]);
                        } catch (\Exception $e) {
                            Log::error('Failed to finalize vacation package booking: ' . $e->getMessage(), [
                                'booking_id' => $booking->id,
                                'paypal_order_id' => $orderId,
                            ]);
                        }
                    } else {
                        // Standard booking - just confirm
                        $booking->status = 'confirmed';
                        $booking->save();

                        // send confirmation email
                        try {
                            if (!empty($booking->details['billing']['email'])) {
                                Mail::to($booking->details['billing']['email'])->queue(new BookingConfirmation($booking));
                            }
                        } catch (\Exception $e) {
                            Log::error('Failed to queue booking confirmation after PayPal capture: ' . $e->getMessage());
                        }
                    }
                }
            }

            return redirect()->route('payment.success', ['booking_id' => $bookingId, 'status' => 'success']);
        } catch (\Exception $e) {
            Log::error('PayPal capture failed: ' . $e->getMessage());
            return redirect()->route('payment.success', ['status' => 'error']);
        }
    }

    /**
     * Handle M-Pesa callback (STK Push result)
     */
    public function mpesaCallback(Request $request)
    {
        $payload = $request->all();
        Log::info('M-Pesa callback received: ' . json_encode($payload));

        // Try to extract stkCallback body
        $stk = $payload['Body']['stkCallback'] ?? null;
        if (!$stk) {
            return response()->json(['status' => 'ignored']);
        }

        $checkoutRequestID = $stk['CheckoutRequestID'] ?? null;
        $merchantRequestID = $stk['MerchantRequestID'] ?? null;

        // Find booking by matching checkoutRequestID stored earlier
        if ($checkoutRequestID) {
            $booking = \App\Models\Booking::whereJsonContains('details->mpesa_request->checkout_request_id', $checkoutRequestID)->first();

            if ($booking) {
                $details = $booking->details ?? [];
                $stored  = $details['mpesa_request'] ?? [];

                // Already paid: acknowledge and stop, so a replayed callback
                // cannot re-confirm or re-email a booking.
                if (($details['payment']['provider'] ?? null) === 'mpesa'
                    && !empty($details['payment']['paid_at'])) {
                    Log::info('M-Pesa callback: booking already paid', ['booking_id' => $booking->id]);
                    return response()->json(['status' => 'ok']);
                }

                // Never trust the posted ResultCode. Confirm with Daraja that
                // this checkout id was actually paid, and that the amount
                // collected is the amount we asked for.
                $verifier = app(\App\Services\PaymentCallbackVerifier::class);

                $expectedAmount = isset($stored['amount']) ? (float) $stored['amount'] : null;

                if ($expectedAmount === null) {
                    // Older bookings did not record the amount, so the amount
                    // gate cannot be applied. Daraja confirmation still is.
                    Log::warning('M-Pesa callback: booking has no stored amount, verifying with Daraja only', [
                        'booking_id'  => $booking->id,
                        'checkout_id' => $checkoutRequestID,
                    ]);
                }

                $verification = $verifier->verifyMpesaStk($stk, $stored['checkout_request_id'] ?? null, $expectedAmount);

                $details['mpesa_response'] = $stk;
                $details['mpesa_verification'] = $verification;

                if (!$verification['verified']) {
                    if ($verification['status'] === 'failed') {
                        $details['payment'] = array_merge($details['payment'] ?? [], [
                            'provider'    => 'mpesa',
                            'failed_at'   => date('c'),
                            'failure'     => $verification['reason'],
                        ]);
                    }

                    $booking->details = $details;
                    $booking->save();

                    Log::warning('M-Pesa callback not confirmed', [
                        'booking_id' => $booking->id,
                        'status'     => $verification['status'],
                        'reason'     => $verification['reason'],
                    ]);

                    return response()->json(['status' => 'ok']);
                }

                $details['payment'] = $details['payment'] ?? [];
                $details['payment']['provider'] = 'mpesa';
                $details['payment']['checkout_request_id'] = $checkoutRequestID;
                $details['payment']['merchant_request_id'] = $merchantRequestID;
                $details['payment']['receipt'] = $verification['receipt'];
                $details['payment']['amount'] = $verification['amount'];
                $details['payment']['verified_by'] = 'daraja_query';
                $details['payment']['paid_at'] = date('c');
                $booking->details = $details;
                $booking->save();

                // Check if this is a vacation package booking
                $packageType = $details['package_type'] ?? ($details['type'] ?? null);

                if ($packageType === 'vacation_package') {
                    // Use BookingFinalizerService to finalize with Duffel/Amadeus APIs
                    try {
                        $finalizerService = app(\App\Services\BookingFinalizerService::class);
                        $finalizerService->finalizeVacationPackageBooking($booking, [
                            'provider' => 'mpesa',
                            'checkout_request_id' => $checkoutRequestID,
                            'merchant_request_id' => $merchantRequestID,
                        ]);
                    } catch (\Exception $e) {
                        Log::error('Failed to finalize vacation package booking: ' . $e->getMessage(), [
                            'booking_id' => $booking->id,
                            'mpesa_checkout_id' => $checkoutRequestID,
                        ]);
                    }
                } else {
                    // Standard booking - just confirm
                    $booking->status = 'confirmed';
                    $booking->save();

                    // send confirmation email
                    try {
                        if (!empty($booking->details['billing']['email'])) {
                            Mail::to($booking->details['billing']['email'])->queue(new BookingConfirmation($booking));
                        }
                    } catch (\Exception $e) {
                        Log::error('Failed to queue booking confirmation after M-Pesa callback: ' . $e->getMessage());
                    }
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Read a value from Daraja's CallbackMetadata item list.
     */
    protected function mpesaMetadataValue(array $stk, string $name): mixed
    {
        foreach ($stk['CallbackMetadata']['Item'] ?? [] as $item) {
            if (($item['Name'] ?? null) === $name) {
                return $item['Value'] ?? null;
            }
        }

        return null;
    }

    /**
     * Initialize Flutterwave payment
     */
    public function initializeFlutterwave(Request $request)
    {
        try {
            $flutterwaveService = new \App\Services\FlutterwaveService();
            
            $amount = $request->get('amount');
            $currency = strtoupper($request->get('currency', 'USD'));
            $email = $request->get('email');
            $name = $request->get('name', 'Customer');
            $phone = $request->get('phone', '');
            $bookingRef = $request->get('booking_ref', 'BK' . time());
            
            if (empty($amount) || empty($email)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Amount and email are required'
                ], 400);
            }
            
            // Generate unique transaction reference
            $txRef = 'MT-' . $bookingRef . '-' . time();
            
            // Store transaction reference in session for verification
            session(['flutterwave_tx_ref' => $txRef, 'flutterwave_booking_ref' => $bookingRef]);
            
            $result = $flutterwaveService->initializePayment([
                'tx_ref' => $txRef,
                'amount' => $amount,
                'currency' => $currency,
                'redirect_url' => route('payment.flutterwave.callback'),
                'customer' => [
                    'email' => $email,
                    'phone_number' => $phone,
                    'name' => $name,
                ],
                'customizations' => [
                    'title' => config('app.name', 'MilesTour'),
                    'description' => 'Payment for booking ' . $bookingRef,
                ],
                'meta' => [
                    'booking_ref' => $bookingRef,
                ]
            ]);
            
            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'link' => $result['link'],
                    'tx_ref' => $txRef
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Failed to initialize payment'
                ], 500);
            }
            
        } catch (\Exception $e) {
            Log::error('Flutterwave initialization failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Payment initialization failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Handle Flutterwave payment callback
     */
    public function flutterwaveCallback(Request $request)
    {
        $transactionId = $request->get('transaction_id');
        $txRef = $request->get('tx_ref');
        $status = $request->get('status');
        
        Log::info('Flutterwave callback received', [
            'transaction_id' => $transactionId,
            'tx_ref' => $txRef,
            'status' => $status
        ]);
        
        // Verify the transaction
        if ($status === 'successful' && $transactionId) {
            try {
                $flutterwaveService = new \App\Services\FlutterwaveService();
                $verification = $flutterwaveService->verifyPayment($transactionId);
                
                if ($verification['success']) {
                    // Extract booking reference from tx_ref
                    $bookingRef = session('flutterwave_booking_ref');
                    
                    if (!$bookingRef && strpos($txRef, 'MT-') === 0) {
                        // Parse booking ref from tx_ref (MT-{bookingRef}-{timestamp})
                        $parts = explode('-', $txRef);
                        if (count($parts) >= 2) {
                            $bookingRef = $parts[1];
                        }
                    }
                    
                    // Update booking if found
                    if ($bookingRef) {
                        $booking = \App\Models\Booking::where('booking_reference', $bookingRef)->first();
                        if ($booking) {
                            $details = $booking->details ?? [];
                            $details['payment'] = [
                                'provider' => 'flutterwave',
                                'transaction_id' => $transactionId,
                                'tx_ref' => $txRef,
                                'amount' => $verification['data']['amount'] ?? null,
                                'currency' => $verification['data']['currency'] ?? null,
                                'paid_at' => date('c'),
                            ];
                            $booking->details = $details;
                            $booking->save();
                            
                            // Check if this is a vacation package booking
                            $packageType = $details['package_type'] ?? ($details['type'] ?? null);
                            
                            if ($packageType === 'vacation_package') {
                                // Use BookingFinalizerService to finalize with Duffel/Amadeus APIs
                                try {
                                    $finalizerService = app(\App\Services\BookingFinalizerService::class);
                                    $finalizerService->finalizeVacationPackageBooking($booking, [
                                        'provider' => 'flutterwave',
                                        'transaction_id' => $transactionId,
                                        'tx_ref' => $txRef,
                                        'amount' => $verification['data']['amount'] ?? null,
                                        'currency' => $verification['data']['currency'] ?? null,
                                    ]);
                                } catch (\Exception $e) {
                                    Log::error('Failed to finalize vacation package booking: ' . $e->getMessage(), [
                                        'booking_id' => $booking->id,
                                        'flutterwave_tx_id' => $transactionId,
                                    ]);
                                }
                            } else {
                                // Standard booking - just confirm
                                $booking->status = 'confirmed';
                                $booking->save();
                                
                                // Send confirmation email
                                try {
                                    if (!empty($details['billing']['email'])) {
                                        Mail::to($details['billing']['email'])->queue(new BookingConfirmation($booking));
                                    }
                                } catch (\Exception $e) {
                                    Log::error('Failed to send booking confirmation: ' . $e->getMessage());
                                }
                            }
                        }
                    }
                    
                    // Clear session
                    session()->forget(['flutterwave_tx_ref', 'flutterwave_booking_ref']);
                    
                    // Check if AJAX request
                    if ($request->wantsJson() || $request->ajax()) {
                        return response()->json([
                            'success' => true,
                            'message' => 'Payment verified successfully',
                            'transaction_id' => $transactionId,
                            'redirect' => $bookingRef ? url('/booking/confirmation/' . $bookingRef) : null
                        ]);
                    }
                    
                    // Redirect to confirmation page
                    if ($bookingRef) {
                        return redirect('/booking/confirmation/' . $bookingRef)
                            ->with('status', 'Payment successful! Your booking has been confirmed.');
                    }
                    
                    return redirect('/')->with('status', 'Payment successful!');
                    
                } else {
                    Log::error('Flutterwave verification failed', ['verification' => $verification]);
                    
                    if ($request->wantsJson() || $request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Payment verification failed'
                        ], 400);
                    }
                    
                    return redirect('/')->with('error', 'Payment verification failed. Please contact support.');
                }
                
            } catch (\Exception $e) {
                Log::error('Flutterwave callback error: ' . $e->getMessage());
                
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Payment processing error'
                    ], 500);
                }
                
                return redirect('/')->with('error', 'Payment processing error. Please contact support.');
            }
        }
        
        // Payment was cancelled or failed
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Payment was not completed'
            ], 400);
        }
        
        return redirect('/')->with('error', 'Payment was not completed.');
    }
    
    /**
     * Handle Flutterwave webhook
     */
    public function flutterwaveWebhook(Request $request)
    {
        // Verify webhook signature
        $secretHash = env('FLUTTERWAVE_SECRET_HASH');
        $signature = $request->header('verif-hash');
        
        if ($secretHash && $signature !== $secretHash) {
            Log::warning('Invalid Flutterwave webhook signature');
            return response()->json(['status' => 'error'], 401);
        }
        
        $payload = $request->all();
        Log::info('Flutterwave webhook received', $payload);
        
        $event = $payload['event'] ?? '';
        $data = $payload['data'] ?? [];
        
        if ($event === 'charge.completed' && ($data['status'] ?? '') === 'successful') {
            $transactionId = $data['id'] ?? null;
            $txRef = $data['tx_ref'] ?? '';
            
            // Parse booking ref from tx_ref
            if (strpos($txRef, 'MT-') === 0) {
                $parts = explode('-', $txRef);
                if (count($parts) >= 2) {
                    $bookingRef = $parts[1];
                    
                    $booking = \App\Models\Booking::where('booking_reference', $bookingRef)->first();
                    if ($booking && $booking->status !== 'confirmed') {
                        $details = $booking->details ?? [];
                        $details['payment'] = [
                            'provider' => 'flutterwave',
                            'transaction_id' => $transactionId,
                            'tx_ref' => $txRef,
                            'amount' => $data['amount'] ?? null,
                            'currency' => $data['currency'] ?? null,
                            'paid_at' => date('c'),
                            'webhook' => true,
                        ];
                        $booking->details = $details;
                        $booking->status = 'confirmed';
                        $booking->save();
                        
                        Log::info('Booking confirmed via Flutterwave webhook', ['booking_ref' => $bookingRef]);
                    }
                }
            }
        }
        
        return response()->json(['status' => 'ok']);
    }
}
