<?php

namespace App\Http\Controllers;

use App\Models\Villa;
use App\Models\Booking;
use App\Services\GooglePlacesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class VillaController extends Controller
{
    protected GooglePlacesService $googlePlaces;

    public function __construct(GooglePlacesService $googlePlaces)
    {
        $this->googlePlaces = $googlePlaces;
    }

    /**
     * Display the villa/stay details page
     */
    public function show(Villa $villa)
    {
        // Ensure villa is active
        if (!$villa->is_active) {
            abort(404);
        }

        // Get similar villas (same city or country, excluding current)
        $similarVillas = Villa::active()
            ->where('id', '!=', $villa->id)
            ->where(function ($query) use ($villa) {
                $query->where('city', $villa->city)
                      ->orWhere('country', $villa->country);
            })
            ->limit(4)
            ->get();

        // Get currency info
        $currency = $villa->currency;
        $currencySymbol = $currency ? $currency->symbol : '$';
        $currencyCode = $currency ? $currency->code : 'USD';

        // Fetch Google Places data for enhanced information
        $googlePlacesData = null;
        $nearbyPlaces = null;
        
        if ($this->googlePlaces->isConfigured()) {
            // Get place details (photos, reviews, etc.)
            $googlePlacesData = $this->googlePlaces->getPlaceDetails(
                $villa->name,
                $villa->city,
                $villa->country,
                $villa->latitude,
                $villa->longitude
            );

            // Get nearby attractions if we have coordinates
            if ($villa->latitude && $villa->longitude) {
                $nearbyPlaces = $this->googlePlaces->getAllNearbyPlaces(
                    $villa->latitude,
                    $villa->longitude
                );
            }
        }

        return view('villa-details', [
            'villa' => $villa,
            'similarVillas' => $similarVillas,
            'currencySymbol' => $currencySymbol,
            'currencyCode' => $currencyCode,
            'googlePlacesData' => $googlePlacesData,
            'nearbyPlaces' => $nearbyPlaces,
            'googleMapsApiKey' => $this->googlePlaces->getApiKey(),
        ]);
    }

    /**
     * List all villas/stays
     */
    public function index(Request $request)
    {
        $query = Villa::active();

        // Filter by property type (villa/airbnb)
        if ($request->has('type') && in_array($request->type, ['villa', 'airbnb'])) {
            $query->ofType($request->type);
        }

        // Filter by country
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by guests
        if ($request->filled('guests')) {
            $query->where('max_guests', '>=', $request->guests);
        }

        // Sort options
        $sortOptions = [
            'price_asc' => ['price', 'asc'],
            'price_desc' => ['price', 'desc'],
            'rating' => ['rating', 'desc'],
            'popular' => ['saved_count', 'desc'],
        ];

        $sort = $request->get('sort', 'popular');
        if (isset($sortOptions[$sort])) {
            $query->orderBy($sortOptions[$sort][0], $sortOptions[$sort][1]);
        } else {
            $query->ranked();
        }

        $villas = $query->paginate(12);

        return view('villas-list', [
            'villas' => $villas,
            'filters' => $request->only(['type', 'country', 'city', 'min_price', 'max_price', 'guests', 'sort']),
        ]);
    }

    /**
     * Check availability and show booking page
     */
    public function checkAvailability(Request $request, Villa $villa)
    {
        // Validate dates
        $validator = Validator::make($request->all(), [
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1|max:' . ($villa->max_guests ?? 20),
        ], [
            'check_in.required' => 'Please select a check-in date',
            'check_in.after_or_equal' => 'Check-in date must be today or later',
            'check_out.required' => 'Please select a check-out date',
            'check_out.after' => 'Check-out must be after check-in',
            'guests.required' => 'Please select number of guests',
            'guests.max' => 'Maximum guests allowed is ' . ($villa->max_guests ?? 20),
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Parse dates
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $nights = $checkIn->diffInDays($checkOut);
        $guests = (int) $request->guests;

        // Calculate pricing
        $pricePerNight = $villa->price ?? 0;
        $subtotal = $pricePerNight * $nights;
        
        // Get fee amounts from settings
        $serviceFee = (float) \App\Models\Setting::getValue('stays_service_fee', 25);
        $cleaningFee = (float) \App\Models\Setting::getValue('stays_cleaning_fee', 50);
        $taxPercent = (float) \App\Models\Setting::getValue('stays_tax_percent', 8);
        $taxes = round($subtotal * ($taxPercent / 100));
        
        $total = $subtotal + $cleaningFee + $serviceFee + $taxes;

        // Get currency info
        $currency = $villa->currency;
        $currencySymbol = $currency ? $currency->symbol : '$';
        $currencyCode = $currency ? $currency->code : 'USD';

        // Check for any conflicting bookings (if booking system is in place)
        $existingBookings = Booking::where('bookable_type', Villa::class)
            ->where('bookable_id', $villa->id)
            ->whereIn('status', ['confirmed', 'pending'])
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->whereBetween('check_in', [$checkIn, $checkOut])
                    ->orWhereBetween('check_out', [$checkIn, $checkOut])
                    ->orWhere(function ($q) use ($checkIn, $checkOut) {
                        $q->where('check_in', '<=', $checkIn)
                          ->where('check_out', '>=', $checkOut);
                    });
            })
            ->exists();

        $isAvailable = !$existingBookings;

        return view('villa-booking', [
            'villa' => $villa,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'nights' => $nights,
            'guests' => $guests,
            'pricePerNight' => $pricePerNight,
            'subtotal' => $subtotal,
            'cleaningFee' => $cleaningFee,
            'serviceFee' => $serviceFee,
            'taxes' => $taxes,
            'total' => $total,
            'currencySymbol' => $currencySymbol,
            'currencyCode' => $currencyCode,
            'isAvailable' => $isAvailable,
            'billingAddress' => $request->billing_address ?? '',
        ]);
    }

    /**
     * Process villa booking
     */
    public function processBooking(Request $request, Villa $villa)
    {
        $validator = Validator::make($request->all(), [
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'billing_address' => 'nullable|string|max:500',
            'special_requests' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Parse dates and calculate totals
        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);
        $nights = $checkIn->diffInDays($checkOut);
        
        $pricePerNight = $villa->price ?? 0;
        $subtotal = $pricePerNight * $nights;
        
        // Get fee amounts from settings
        $serviceFee = (float) \App\Models\Setting::getValue('stays_service_fee', 25);
        $cleaningFee = (float) \App\Models\Setting::getValue('stays_cleaning_fee', 50);
        $taxPercent = (float) \App\Models\Setting::getValue('stays_tax_percent', 8);
        $taxes = round($subtotal * ($taxPercent / 100));
        
        $total = $subtotal + $cleaningFee + $serviceFee + $taxes;

        // Create booking using existing schema (uses `details` JSON for extra info)
        $bookingReference = 'VB-' . strtoupper(uniqid());
        $booking = Booking::create([
            'bookable_type' => Villa::class,
            'bookable_id' => $villa->id,
            'user_id' => Auth::id(),
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'total_price' => $total,
            'currency_id' => $villa->currency_id,
            'status' => 'pending',
            'details' => [
                'booking_reference' => $bookingReference,
                'guests' => $request->guests,
                'contact_name' => $request->first_name . ' ' . $request->last_name,
                'contact_email' => $request->email,
                'contact_phone' => $request->phone,
                'billing_address' => $request->billing_address,
                'special_requests' => $request->special_requests,
                'price_breakdown' => [
                    'per_night' => $pricePerNight,
                    'nights' => $nights,
                    'subtotal' => $subtotal,
                    'cleaning_fee' => $cleaningFee,
                    'service_fee' => $serviceFee,
                    'taxes' => $taxes,
                    'total' => $total,
                ],
            ],
        ]);

        // Redirect to payment page
        return redirect()->route('stays.payment', [
            'villa' => $villa,
            'booking' => $bookingReference,
        ]);
    }

    /**
     * Show payment page
     */
    public function showPayment(Request $request, Villa $villa)
    {
        $bookingRef = $request->query('booking');
        
        // Find booking using the booking_reference stored in details JSON
        $booking = Booking::where('bookable_type', Villa::class)
            ->where('bookable_id', $villa->id)
            ->where('status', 'pending')
            ->whereJsonContains('details->booking_reference', $bookingRef)
            ->firstOrFail();

        $currency = $villa->currency;
        $currencySymbol = $currency ? $currency->symbol : '$';
        $currencyCode = $currency ? $currency->code : 'USD';

        $details = $booking->details;
        $priceBreakdown = $details['price_breakdown'] ?? [];

        // Get KES exchange rate for M-Pesa
        $exchangeRateService = new \App\Services\ExchangeRateService();
        $kesRate = $exchangeRateService->getKesRate($currencyCode);
        
        return view('villa-payment', [
            'villa' => $villa,
            'booking' => $booking,
            'bookingRef' => $bookingRef,
            'details' => $details,
            'priceBreakdown' => $priceBreakdown,
            'currencySymbol' => $currencySymbol,
            'currencyCode' => $currencyCode,
            'kesRate' => $kesRate,
        ]);
    }

    /**
     * Confirm booking (after payment)
     */
    public function confirmBooking(Request $request, Villa $villa)
    {
        $bookingRef = $request->input('booking_reference');
        
        $booking = Booking::where('bookable_type', Villa::class)
            ->where('bookable_id', $villa->id)
            ->whereJsonContains('details->booking_reference', $bookingRef)
            ->firstOrFail();

        $paymentMethod = $request->input('payment_method', 'card');
        $details = $booking->details ?? [];
        
        // Handle Stripe payment confirmation
        if (!empty($request->stripe_payment_intent)) {
            try {
                $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
                $pi = $stripe->paymentIntents->retrieve($request->stripe_payment_intent);
                
                if ($pi->status === 'succeeded') {
                    $booking->status = 'confirmed';
                    $details['payment'] = [
                        'provider' => 'stripe',
                        'method' => 'Card',
                        'payment_intent_id' => $request->stripe_payment_intent,
                        'amount_received' => ($pi->amount_received ?? $pi->amount) / 100,
                        'currency' => $pi->currency ?? null,
                        'paid_at' => date('c'),
                    ];
                    \Log::info('Stripe payment confirmed for villa booking', [
                        'booking_ref' => $bookingRef,
                        'payment_intent' => $request->stripe_payment_intent
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('Stripe payment verification failed for villa: ' . $e->getMessage());
            }
        }

        // Handle Bank Transfer
        if ($paymentMethod === 'bank' || $request->input('payment_status') === 'pending_bank_transfer') {
            $booking->status = 'pending';
            $details['payment'] = [
                'provider' => 'bank_transfer',
                'method' => 'Bank Transfer',
                'status' => 'pending',
                'awaiting_confirmation' => true,
                'created_at' => date('c'),
            ];
            \Log::info('Bank transfer villa booking created', [
                'booking_ref' => $bookingRef
            ]);
        }

        // Handle M-Pesa confirmed
        if ($paymentMethod === 'mpesa' && $request->input('mpesa_confirmed') === '1') {
            $booking->status = 'confirmed';
            $details['payment'] = [
                'provider' => 'mpesa',
                'method' => 'M-Pesa',
                'checkout_request_id' => $request->input('mpesa_checkout_id'),
                'paid_at' => date('c'),
            ];
            \Log::info('M-Pesa villa booking confirmed', [
                'booking_ref' => $bookingRef
            ]);
        }

        // Handle PayPal - would be handled via return URL
        if ($paymentMethod === 'paypal') {
            $details['payment'] = [
                'provider' => 'paypal',
                'method' => 'PayPal',
                'status' => 'pending',
            ];
        }

        // Default to confirmed for card if not processed above
        if ($paymentMethod === 'card' && $booking->status !== 'confirmed') {
            $booking->status = 'confirmed';
            $details['payment'] = [
                'provider' => 'card',
                'method' => 'Card',
                'paid_at' => date('c'),
            ];
        }

        $booking->details = $details;
        $booking->save();

        return redirect()->route('stays.confirmation', [
            'villa' => $villa,
            'booking' => $bookingRef,
        ])->with('success', 'Your booking has been confirmed!');
    }

    /**
     * Show booking confirmation page
     */
    public function showConfirmation(Request $request, Villa $villa)
    {
        $bookingRef = $request->query('booking');
        
        $booking = Booking::where('bookable_type', Villa::class)
            ->where('bookable_id', $villa->id)
            ->whereJsonContains('details->booking_reference', $bookingRef)
            ->firstOrFail();

        $currency = $villa->currency;
        $currencySymbol = $currency ? $currency->symbol : '$';
        
        $details = $booking->details;
        $priceBreakdown = $details['price_breakdown'] ?? [];

        return view('villa-confirmation', [
            'villa' => $villa,
            'booking' => $booking,
            'bookingRef' => $bookingRef,
            'details' => $details,
            'priceBreakdown' => $priceBreakdown,
            'currencySymbol' => $currencySymbol,
        ]);
    }
}
