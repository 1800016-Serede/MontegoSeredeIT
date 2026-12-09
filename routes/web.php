<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Home/Destination routes
Route::get('/api/destinations/featured', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getFeaturedDestinations());
})->name('api.destinations.featured');

Route::get('/api/destinations/fresh', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getFeaturedDestinations());
})->name('api.destinations.fresh');

Route::get('/api/destinations/api', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getAllDestinations());
})->name('api.destinations.api');

// Trending places routes
Route::get('/api/trending/flights', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getTrendingFlights());
})->name('api.trending.flights');

Route::get('/api/trending/hotels', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getTrendingHotels());
})->name('api.trending.hotels');

Route::get('/api/trending/tours', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getTrendingTours());
})->name('api.trending.tours');

Route::get('/api/statistics', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getStatistics());
})->name('api.statistics');

Route::match(['get', 'post'], '/flights/search', [App\Http\Controllers\FlightController::class, 'search'])->name('flights.search');

// (Debug routes removed)

Route::get('/dashboard', [App\Http\Controllers\UserDashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('index');

// =================================================================
// NEWSLETTER ROUTES
// =================================================================
Route::prefix('newsletter')->name('newsletter.')->group(function () {
    Route::post('/subscribe', [App\Http\Controllers\NewsletterController::class, 'subscribe'])->name('subscribe');
    Route::get('/unsubscribe/{token?}', [App\Http\Controllers\NewsletterController::class, 'unsubscribe'])->name('unsubscribe');
    Route::post('/unsubscribe', [App\Http\Controllers\NewsletterController::class, 'unsubscribe'])->name('unsubscribe.post');
    Route::get('/verify/{token}', [App\Http\Controllers\NewsletterController::class, 'verify'])->name('verify');
});

// =================================================================
// PREFERENCES ROUTES (Language, Currency, Wishlist)
// =================================================================
Route::prefix('preferences')->name('preferences.')->group(function () {
    // Language switching
    Route::post('/language', [App\Http\Controllers\PreferencesController::class, 'switchLanguage'])->name('language');
    Route::get('/languages', [App\Http\Controllers\PreferencesController::class, 'getLanguages'])->name('languages');
    
    // Currency switching
    Route::post('/currency', [App\Http\Controllers\PreferencesController::class, 'switchCurrency'])->name('currency');
    Route::get('/currencies', [App\Http\Controllers\PreferencesController::class, 'getCurrencies'])->name('currencies');
    Route::post('/convert-price', [App\Http\Controllers\PreferencesController::class, 'convertPrice'])->name('convert-price');
    
    // Wishlist
    Route::post('/wishlist/add', [App\Http\Controllers\PreferencesController::class, 'addToWishlist'])->name('wishlist.add');
    Route::post('/wishlist/remove', [App\Http\Controllers\PreferencesController::class, 'removeFromWishlist'])->name('wishlist.remove');
    Route::post('/wishlist/toggle', [App\Http\Controllers\PreferencesController::class, 'toggleWishlist'])->name('wishlist.toggle');
    Route::get('/wishlist/count', [App\Http\Controllers\PreferencesController::class, 'getWishlistCount'])->name('wishlist.count');
    Route::post('/wishlist/check', [App\Http\Controllers\PreferencesController::class, 'checkWishlist'])->name('wishlist.check');
    
    // Get all preferences
    Route::get('/', [App\Http\Controllers\PreferencesController::class, 'getPreferences'])->name('get');
});

Route::get('/index', function () {
    return redirect()->route('index');
});

// Temporary debug endpoint to echo posted flight search data (no CSRF) — remove after debugging
Route::post('/debug/flights/echo', function (Request $request) {
    return response()->json([
        'received' => $request->all(),
        'headers' => $request->headers->all()
    ]);
})->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

// DEBUG: Test seat map API endpoints
Route::get('/debug/seat-map-test', [App\Http\Controllers\FlightController::class, 'testSeatMapApi'])->name('debug.seat-map-test');
Route::post('/debug/seat-map-test', [App\Http\Controllers\FlightController::class, 'testSeatMapApiPost'])->name('debug.seat-map-test-post');

// DEBUG: Duffel fare payload samples (local only, add ?debug=1 to force)
Route::get('/debug/duffel-fares', [App\Http\Controllers\FlightController::class, 'debugDuffelFares'])->name('debug.duffel-fares');

Route::get('/index-2', [App\Http\Controllers\HomeController::class, 'alternateIndex'])
    ->defaults('view', 'index-2')
    ->name('index-2');

Route::get('/index-3', [App\Http\Controllers\HomeController::class, 'alternateIndex'])
    ->defaults('view', 'index-3')
    ->name('index-3');

Route::get('/index-4', [App\Http\Controllers\HomeController::class, 'alternateIndex'])
    ->defaults('view', 'index-4')
    ->name('index-4');

Route::get('/index-5', [App\Http\Controllers\HomeController::class, 'alternateIndex'])
    ->defaults('view', 'index-5')
    ->name('index-5');

Route::get('/index-6', [App\Http\Controllers\HomeController::class, 'alternateIndex'])
    ->defaults('view', 'index-6')
    ->name('index-6');

Route::get('/index-7', [App\Http\Controllers\HomeController::class, 'alternateIndex'])
    ->defaults('view', 'index-7')
    ->name('index-7');

Route::get('/add-flight', function () {
    return view('add-flight');
})->name('add-flight');

Route::get('/flight-grid', [App\Http\Controllers\FlightController::class, 'grid'])->name('flight-grid');

Route::get('/flight-list', [App\Http\Controllers\FlightController::class, 'list'])->name('flight-list');

Route::get('/flight-details/{provider}/{flightId}', [App\Http\Controllers\FlightController::class, 'show'])->name('flight-details');
Route::post('/flight-fare-selection/{provider}/{fareId}', [App\Http\Controllers\FlightController::class, 'selectFare'])->name('flight-fare-selection.select');

Route::post('/flight-booking-confirmation', [App\Http\Controllers\FlightController::class, 'confirmation'])->name('flight-booking-confirmation');

// Boarding Pass download
Route::get('/flight-booking/{bookingId}/boarding-passes', [App\Http\Controllers\FlightController::class, 'downloadBoardingPasses'])->name('flight.boarding-passes');

// Multi-city selection endpoints
Route::post('/flights/select-leg', [App\Http\Controllers\FlightController::class, 'selectLeg'])->name('flights.select_leg');
Route::get('/flights/multiway/review', [App\Http\Controllers\FlightController::class, 'multiwayReview'])->name('flights.multiway.review');
Route::get('/flights/multiway/cart', [App\Http\Controllers\FlightController::class, 'multiwayCart'])->name('flights.multiway.cart');
Route::post('/flights/multiway/cart/remove', [App\Http\Controllers\FlightController::class, 'removeMultiwayLeg'])->name('flights.multiway.cart.remove');

// Round trip selection endpoints
Route::post('/flights/select-outbound', [App\Http\Controllers\FlightController::class, 'selectOutbound'])->name('flights.select_outbound');
Route::get('/flights/return-options', [App\Http\Controllers\FlightController::class, 'showReturnOptions'])->name('flights.return_options');
Route::post('/flights/select-return', [App\Http\Controllers\FlightController::class, 'selectReturn'])->name('flights.select_return');
Route::get('/flights/roundtrip-summary', [App\Http\Controllers\FlightController::class, 'roundTripSummary'])->name('flights.roundtrip_summary');
Route::post('/flights/start-roundtrip-booking', [App\Http\Controllers\FlightController::class, 'startRoundTripBooking'])->name('flights.start_roundtrip_booking');

// Test route for debugging auth redirects
Route::get('/test-no-auth', function() {
    return 'No auth middleware - this should work for anyone';
})->name('test-no-auth');

// Test POST route for debugging
Route::post('/test-post-no-auth', function(\Illuminate\Http\Request $request) {
    return 'POST request works - data: ' . json_encode($request->all());
})->name('test-post-no-auth');

// Test form for debugging POST requests
Route::get('/test-form', function() {
    return '
    <html><body>
    <h1>Test POST Form</h1>
    <form action="' . route('test-post-no-auth') . '" method="POST">
        <input type="hidden" name="_token" value="' . csrf_token() . '">
        <input type="text" name="test_field" value="test_value">
        <button type="submit">Submit POST</button>
    </form>
    <p><a href="' . route('test-no-auth') . '">Test GET route</a></p>
    </body></html>';
})->name('test-form');
// AJAX endpoint to create booking (returns JSON) used by booking page to start payments
Route::post('/booking/create-ajax', [App\Http\Controllers\FlightController::class, 'createBookingAjax'])->name('booking.create.ajax');
Route::get('/booking/status/{id}', [App\Http\Controllers\FlightController::class, 'bookingStatusAjax'])->name('booking.status.ajax');

// Payment gateway endpoints
Route::post('/payment/stripe/create', [App\Http\Controllers\PaymentController::class, 'createStripeSession'])->name('payment.stripe.create');
Route::post('/payment/stripe/create-intent', [App\Http\Controllers\PaymentController::class, 'createPaymentIntent'])->name('payment.stripe.create_intent');
Route::post('/payment/stripe/confirm', [App\Http\Controllers\PaymentController::class, 'confirmStripePayment'])->name('payment.stripe.confirm');
Route::post('/payment/paypal/create', [App\Http\Controllers\PaymentController::class, 'createPayPalOrder'])->name('payment.paypal.create');
Route::post('/payment/mpesa/create', [App\Http\Controllers\PaymentController::class, 'createMpesaPayment'])->name('payment.mpesa.create');
// Pesapal payment routes
Route::post('/payment/pesapal/create', [App\Http\Controllers\Payments\PesapalController::class, 'create'])->name('payment.pesapal.create');
Route::match(['get','post'], '/payment/pesapal/callback', [App\Http\Controllers\Payments\PesapalController::class, 'callback'])->name('payment.pesapal.callback');

// Stripe webhook to handle checkout.session.completed
Route::post('/payment/stripe/webhook', [App\Http\Controllers\PaymentController::class, 'handleStripeWebhook'])->name('payment.stripe.webhook');

// PayPal return/capture
Route::get('/payment/paypal/return', [App\Http\Controllers\PaymentController::class, 'capturePayPalReturn'])->name('payment.paypal.return');

// M-Pesa callback endpoint (flights, hotels, vacation packages)
Route::post('/payment/mpesa/callback', [App\Http\Controllers\PaymentController::class, 'mpesaCallback'])->name('payment.mpesa.callback');
// NOTE: /payments/events/mpesa/callback used to be aliased to the handler above.
// Laravel matches the first registered route, so the alias shadowed the event
// ticketing callback registered further down and event bookings were never
// confirmed by M-Pesa. The alias is gone; the event callback lives in the
// EVENT TICKETING MODULE section below.

// Payment success route
Route::get('/payment/success', function (\Illuminate\Http\Request $request) {
    $bookingId = $request->get('booking_id');
    $status = $request->get('status', 'success');
    $booking = null;
    if ($bookingId) {
        $booking = App\Models\Booking::find($bookingId);
    }
    return view('payment.success', compact('booking', 'status'));
})->name('payment.success');

// Checkout & multiway cart flows
Route::get('/checkout', [App\Http\Controllers\FlightController::class, 'checkoutEntry'])->name('checkout.entry');
Route::post('/checkout', [App\Http\Controllers\FlightController::class, 'checkoutSubmit'])->name('checkout.submit');
Route::get('/checkout/signin', [App\Http\Controllers\FlightController::class, 'checkoutSignin'])->name('checkout.signin');
Route::post('/checkout/guest', [App\Http\Controllers\FlightController::class, 'checkoutGuest'])->name('checkout.guest');
Route::get('/checkout/traveller-details', [App\Http\Controllers\FlightController::class, 'checkoutTravellerDetails'])->name('checkout.traveller_details');

// Seats & Extras step for multiway
Route::get('/checkout/seats', [App\Http\Controllers\FlightController::class, 'checkoutSeats'])->name('checkout.seats');
Route::post('/checkout/seats', [App\Http\Controllers\FlightController::class, 'checkoutSeatsSave'])->name('checkout.seats.save');
Route::get('/checkout/seats/leg/{index}/{provider}/{flightId}', [App\Http\Controllers\FlightController::class, 'checkoutSeatLeg'])->name('checkout.seats.leg');
Route::post('/checkout/seats/leg/{index}', [App\Http\Controllers\FlightController::class, 'checkoutSaveSeatLeg'])->name('checkout.seats.leg.save');

// Checkout review and confirm
Route::get('/checkout/review', [App\Http\Controllers\FlightController::class, 'checkoutReview'])->name('checkout.review');
Route::post('/checkout/confirm', [App\Http\Controllers\FlightController::class, 'checkoutConfirm'])->name('checkout.confirm');

// Hotel booking routes
Route::get('/hotels', [App\Http\Controllers\HotelBookingController::class, 'index'])->name('hotels');
Route::get('/hotel-grid', [App\Http\Controllers\HotelBookingController::class, 'grid'])->name('hotel-grid');
Route::get('/hotel-list', [App\Http\Controllers\HotelBookingController::class, 'list'])->name('hotel-list');
Route::get('/hotel-map', [App\Http\Controllers\HotelBookingController::class, 'map'])->name('hotel-map');
Route::get('/hotel-details/{id}', [App\Http\Controllers\HotelBookingController::class, 'details'])->name('hotel-details');
Route::get('/hotel-booking/{id}', [App\Http\Controllers\HotelBookingController::class, 'booking'])->name('hotel-booking');
Route::post('/hotel-booking', [App\Http\Controllers\HotelBookingController::class, 'store'])->name('hotel-booking.store');

// Car rental booking routes (Amadeus hybrid)
Route::get('/car-grid', [App\Http\Controllers\AmadeusCarBookingController::class, 'grid'])->name('car-grid');
Route::get('/car-list', [App\Http\Controllers\AmadeusCarBookingController::class, 'list'])->name('car-list');
Route::get('/car-map', [App\Http\Controllers\AmadeusCarBookingController::class, 'map'])->name('car-map');
Route::get('/car-details/{id}', [App\Http\Controllers\AmadeusCarBookingController::class, 'details'])->name('car-details');
Route::get('/car-booking/{id}', [App\Http\Controllers\AmadeusCarBookingController::class, 'booking'])->name('car-booking');

Route::get('/booking-confirmation', [App\Http\Controllers\HotelBookingController::class, 'confirmation'])->name('booking-confirmation');

// General booking route for destinations
Route::get('/booking/{destination?}', function ($destination = null) {
    if ($destination) {
        // Redirect to destination page with booking intent
        return redirect()->route('destination')->with('booking_destination', $destination);
    }
    return redirect()->route('destination');
})->name('booking');

Route::get('/add-hotel', function () {
    return view('add-hotel');
})->name('add-hotel');

// Old car rental routes (deprecated - use /car-grid instead)
// Route::post('/cars/search', [App\Http\Controllers\CarRentalController::class, 'search'])->name('cars.search');
Route::get('/cars/results/{sessionToken?}', [App\Http\Controllers\CarRentalController::class, 'results'])->name('car-rental.results');
Route::get('/cars/poll/{sessionToken}', [App\Http\Controllers\CarRentalController::class, 'pollResults'])->name('car-rental.poll');
Route::get('/cars/{sessionToken}/{carId}', [App\Http\Controllers\CarRentalController::class, 'show'])->name('car-rental.show');
Route::get('/cars/{sessionToken}/{carId}/booking', [App\Http\Controllers\CarRentalController::class, 'booking'])->name('car-rental.booking');
Route::post('/cars/{sessionToken}/{carId}/confirm', [App\Http\Controllers\CarRentalController::class, 'confirmBooking'])->name('car-rental.confirm');

Route::get('/car-booking-confirmation', function () {
    return view('car-booking-confirmation');
})->name('car-booking-confirmation');

Route::get('/add-car', function () {
    return view('add-car');
})->name('add-car');

// Cruise booking routes
Route::get('/cruise-grid', [App\Http\Controllers\CruiseBookingController::class, 'grid'])->name('cruise-grid');
Route::get('/cruise-list', [App\Http\Controllers\CruiseBookingController::class, 'list'])->name('cruise-list');
Route::get('/cruise-map', [App\Http\Controllers\CruiseBookingController::class, 'map'])->name('cruise-map');
Route::get('/cruise-details/{id}', [App\Http\Controllers\CruiseBookingController::class, 'details'])->name('cruise-details');
Route::get('/cruise-booking/{id}', [App\Http\Controllers\CruiseBookingController::class, 'booking'])->name('cruise-booking');
Route::post('/cruise-booking', [App\Http\Controllers\CruiseBookingController::class, 'store'])->name('cruise-booking.store');

Route::get('/cruise-booking-confirmation', function () {
    return view('cruise-booking-confirmation');
})->name('cruise-booking-confirmation');

Route::get('/add-cruise', function () {
    return view('add-cruise');
})->name('add-cruise');

// Villa/Stays routes (using slug-based URLs for SEO-friendly links)
Route::get('/stays', [App\Http\Controllers\VillaController::class, 'index'])->name('stays.index');
Route::get('/stays/{villa}', [App\Http\Controllers\VillaController::class, 'show'])->name('stays.show');
Route::post('/stays/{villa}/check-availability', [App\Http\Controllers\VillaController::class, 'checkAvailability'])->name('stays.check-availability');
Route::post('/stays/{villa}/book', [App\Http\Controllers\VillaController::class, 'processBooking'])->name('stays.book');
Route::get('/stays/{villa}/payment', [App\Http\Controllers\VillaController::class, 'showPayment'])->name('stays.payment');
Route::post('/stays/{villa}/confirm', [App\Http\Controllers\VillaController::class, 'confirmBooking'])->name('stays.confirm');
Route::get('/stays/{villa}/confirmation', [App\Http\Controllers\VillaController::class, 'showConfirmation'])->name('stays.confirmation');

// M-Pesa payment routes
Route::post('/mpesa/stk-push', [App\Http\Controllers\MpesaController::class, 'stkPush'])->name('mpesa.stk-push');
Route::post('/mpesa/query', [App\Http\Controllers\MpesaController::class, 'query'])->name('mpesa.query');
Route::post('/mpesa/callback', [App\Http\Controllers\MpesaController::class, 'callback'])->name('mpesa.callback');

// Tour booking routes
Route::get('/tour-grid', [App\Http\Controllers\TourBookingController::class, 'grid'])->name('tour-grid');
Route::get('/tour-list', [App\Http\Controllers\TourBookingController::class, 'list'])->name('tour-list');
Route::get('/tour-map', [App\Http\Controllers\TourBookingController::class, 'map'])->name('tour-map');
Route::get('/tour/{slug}', [App\Http\Controllers\TourBookingController::class, 'details'])->name('tour-details');
// Legacy route for backward compatibility
Route::get('/tour-details/{id}/{oldSlug?}', function($id, $oldSlug = null) {
    return redirect()->route('tour-details', ['slug' => $id]);
});
// Handle tour-booking without ID - redirect to tour grid
Route::get('/tour-booking', function () {
    return redirect()->route('tour-grid')->with('error', 'Please select a tour to book first.');
})->name('tour-booking.index');
Route::get('/book-tour/{slug}', [App\Http\Controllers\TourBookingController::class, 'booking'])->name('tour-booking');
Route::post('/tour-booking/process', [App\Http\Controllers\TourBookingController::class, 'process'])->name('tour-booking.process');
Route::get('/tour-booking/confirm-payment', [App\Http\Controllers\TourBookingController::class, 'confirmPayment'])->name('tour-booking.confirm-payment');
Route::post('/tour-booking/store', [App\Http\Controllers\TourBookingController::class, 'store'])->name('tour-booking.store');
Route::post('/tour-booking/validate-coupon', [App\Http\Controllers\TourBookingController::class, 'validateCoupon'])->name('tour-booking.validate-coupon');

Route::get('/tour-booking-confirmation', function () {
    return view('tour-booking-confirmation');
})->name('tour-booking-confirmation');

Route::get('/add-tour', function () {
    return view('add-tour');
})->name('add-tour');

// Bus booking routes
Route::post('/bus/search', [App\Http\Controllers\BusBookingController::class, 'list'])->name('bus.search');
Route::get('/bus-list', [App\Http\Controllers\BusBookingController::class, 'list'])->name('bus-list');
Route::get('/bus-details/{id}', [App\Http\Controllers\BusBookingController::class, 'details'])->name('bus-details');
Route::get('/bus-booking/{id}', [App\Http\Controllers\BusBookingController::class, 'booking'])->name('bus-booking');
Route::post('/bus-booking', [App\Http\Controllers\BusBookingController::class, 'store'])->name('bus-booking.store');
Route::get('/bus-booking-confirmation', function () {
    return view('bus-booking-confirmation');
})->name('bus-booking-confirmation');

Route::get('/about-us', function () {
    return view('about-us');
})->name('about-us');

Route::get('/gallery', function () {
    return view('gallery');
})->name('gallery');

// =================================================================
// ESIM ROUTES (eSIM Go API Integration)
// =================================================================
Route::prefix('esim')->name('esim.')->group(function () {
    Route::get('/', [App\Http\Controllers\EsimController::class, 'index'])->name('index');
    Route::get('/destination/{countryCode}', [App\Http\Controllers\EsimController::class, 'destination'])->name('destination');
    Route::get('/bundle/{bundleName}', [App\Http\Controllers\EsimController::class, 'showBundle'])->name('bundle');
    Route::post('/purchase', [App\Http\Controllers\EsimController::class, 'purchase'])->name('purchase');
    Route::get('/payment/{order}', [App\Http\Controllers\EsimController::class, 'payment'])->name('payment');
    Route::post('/payment/{order}', [App\Http\Controllers\EsimController::class, 'completePayment'])->name('complete-payment');
    Route::get('/order/{order}', [App\Http\Controllers\EsimController::class, 'order'])->name('order');
    Route::get('/order/{order}/usage', [App\Http\Controllers\EsimController::class, 'usage'])->name('usage');
    Route::get('/my-orders', [App\Http\Controllers\EsimController::class, 'myOrders'])->middleware('auth')->name('my-orders');
    
    // Payment gateway routes
    Route::post('/stripe/confirm', [App\Http\Controllers\EsimController::class, 'confirmStripePayment'])->name('stripe.confirm');
    Route::post('/paypal/create', [App\Http\Controllers\EsimController::class, 'createPayPalOrder'])->name('paypal.create');
    Route::get('/paypal/success/{order}', [App\Http\Controllers\EsimController::class, 'paypalSuccess'])->name('paypal.success');
    Route::get('/paypal/cancel/{order}', [App\Http\Controllers\EsimController::class, 'paypalCancel'])->name('paypal.cancel');
    Route::post('/mpesa/stk-push', [App\Http\Controllers\EsimController::class, 'mpesaStkPush'])->name('mpesa.stk-push');
    Route::post('/mpesa/query', [App\Http\Controllers\EsimController::class, 'mpesaQuery'])->name('mpesa.query');
    
    // API endpoints for admin/sync
    Route::post('/sync-bundles', [App\Http\Controllers\EsimController::class, 'syncBundles'])->middleware('auth')->name('sync-bundles');
    Route::get('/test-connection', [App\Http\Controllers\EsimController::class, 'testConnection'])->middleware('auth')->name('test-connection');
});

// Keep old route for backward compatibility
Route::get('/esims', function () {
    return redirect()->route('esim.index');
});

Route::get('/testimonial', function () {
    return view('testimonial');
})->name('testimonial');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::get('/montego-vacations', function () {
    return view('montego-vacations');
})->name('montego-vacations');

Route::get('/montego-foods', [App\Http\Controllers\MontegoFoodsController::class, 'index'])
    ->name('montego-foods');

// Vacation Package Routes (Flight + Hotel combinations)
Route::prefix('vacation-packages')->name('vacation-packages.')->group(function () {
    Route::match(['get', 'post'], '/search', [App\Http\Controllers\VacationPackageController::class, 'search'])->name('search');
    Route::post('/filter', [App\Http\Controllers\VacationPackageController::class, 'filter'])->name('filter');
    Route::get('/details/{packageId}', [App\Http\Controllers\VacationPackageController::class, 'show'])->name('details');
    Route::post('/book', [App\Http\Controllers\VacationPackageController::class, 'book'])->name('book');
    Route::get('/confirm-flights', [App\Http\Controllers\VacationPackageController::class, 'confirmFlights'])->name('confirm-flights');
    Route::get('/checkout', [App\Http\Controllers\VacationPackageController::class, 'checkout'])->name('checkout');
    Route::post('/process-booking', [App\Http\Controllers\VacationPackageController::class, 'processBooking'])->name('process-booking');
    Route::get('/confirmation', [App\Http\Controllers\VacationPackageController::class, 'confirmation'])->name('confirmation');
    Route::post('/price-check', [App\Http\Controllers\VacationPackageController::class, 'priceCheck'])->name('price-check');
});

Route::get('/team', function () {
    return view('team');
})->name('team');

Route::get('/invoices/{id}', function ($id) {
    $invoice = \App\Models\Invoice::with(['booking.bookable', 'user', 'currency'])->findOrFail($id);

    // Check if user can view this invoice
    if (auth()->check() && (auth()->id() !== $invoice->user_id && !auth()->user()->is_admin)) {
        abort(403);
    }

    return view('invoices', compact('invoice'));
})->name('invoices');

Route::get('/invoices', function () {
    // Redirect to dashboard if user is logged in, or show a general invoice page
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('invoices');
})->name('invoices.index');

Route::get('/blog-grid', function () {
    return view('blog-grid');
})->name('blog-grid');

Route::get('/blog-list', function () {
    return view('blog-list');
})->name('blog-list');

Route::get('/blog-details', function () {
    return view('blog-details');
})->name('blog-details');

Route::get('/contact-us', function () {
    return view('contact-us');
})->name('contact-us');

Route::get('/destination', function () {
    // Try to get cached destinations first for fast page load
    $destinations = \Illuminate\Support\Facades\Cache::get('all_destinations');
    
    // If cache is empty, use fallback data (run php artisan cache:warm-homepage for full data)
    if (empty($destinations)) {
        // Quick fallback - use database destinations directly
        $destinations = \App\Models\HotelCityCode::where('is_active', true)
            ->inRandomOrder()
            ->limit(12)
            ->get()
            ->map(function($city) {
                return [
                    'name' => $city->city_name,
                    'country' => $city->country,
                    'iata_code' => $city->city_code,
                    'image' => 'https://images.unsplash.com/photo-1488085061387-422e29b40080?w=800&q=80',
                    'rating' => number_format(mt_rand(35, 50) / 10, 1),
                    'reviews' => mt_rand(200, 800),
                    'services' => ['flights', 'hotels'],
                ];
            })->toArray();
    }

    return view('destination', [
        'featuredDestinations' => $destinations,
    ]);
})->name('destination');

Route::get('/terms-conditions', function () {
    return view('terms-conditions');
})->name('terms-conditions');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');

Route::get('/error-404', function () {
    return view('error-404');
})->name('error-404');

Route::get('/error-500', function () {
    return view('error-500');
})->name('error-500');

Route::get('/under-maintenance', function () {
    return view('under-maintenance');
})->name('under-maintenance');

Route::get('/coming-soon', function () {
    return view('coming-soon');
})->name('coming-soon');

Route::get('/index-rtl', [App\Http\Controllers\HomeController::class, 'alternateIndex'])
    ->defaults('view', 'index-rtl')
    ->name('index-rtl');

Route::get('/customer-flight-booking', [App\Http\Controllers\UserBookingController::class, 'flights'])->middleware('auth')->name('customer-flight-booking');

Route::get('/review', [App\Http\Controllers\UserController::class, 'reviews'])->middleware('auth')->name('review');

Route::get('/chat', [App\Http\Controllers\UserController::class, 'messages'])->middleware('auth')->name('chat');

Route::get('/wishlist', [App\Http\Controllers\UserController::class, 'wishlist'])->middleware('auth')->name('wishlist');

Route::get('/wallet', [App\Http\Controllers\UserController::class, 'wallet'])->middleware('auth')->name('wallet');

Route::get('/payment', [App\Http\Controllers\UserController::class, 'payments'])->middleware('auth')->name('payment');

Route::get('/profile-settings', function () {
    $user = auth()->user();
    return view('profile-settings', compact('user'));
})->middleware('auth')->name('profile-settings');

Route::get('/notification-settings', [App\Http\Controllers\UserController::class, 'notificationSettings'])->middleware('auth')->name('notification-settings');
Route::post('/notification-settings', [App\Http\Controllers\UserController::class, 'updateNotificationSettings'])->middleware('auth')->name('notification-settings.update');

Route::get('/my-profile', [App\Http\Controllers\UserController::class, 'profile'])->middleware('auth')->name('my-profile');

// User Security Settings with 2FA and Linked Accounts
Route::get('/security-settings', [App\Http\Controllers\UserSecuritySettingsController::class, 'index'])->middleware('auth')->name('security-settings');
Route::post('/security-settings/change-password', [App\Http\Controllers\UserSecuritySettingsController::class, 'changePassword'])->middleware('auth')->name('security-settings.change-password');
Route::post('/security-settings/2fa/send/{type}', [App\Http\Controllers\UserSecuritySettingsController::class, 'sendTwoFactorCode'])->middleware('auth')->name('security-settings.2fa.send');
Route::post('/security-settings/2fa/verify/{type}', [App\Http\Controllers\UserSecuritySettingsController::class, 'verifyTwoFactorCode'])->middleware('auth')->name('security-settings.2fa.verify');
Route::post('/security-settings/2fa/toggle/{type}', [App\Http\Controllers\UserSecuritySettingsController::class, 'toggleTwoFactor'])->middleware('auth')->name('security-settings.2fa.toggle');
Route::post('/security-settings/2fa/disable/{type}', [App\Http\Controllers\UserSecuritySettingsController::class, 'disableTwoFactor'])->middleware('auth')->name('security-settings.2fa.disable');
Route::post('/security-settings/phone/send-code', [App\Http\Controllers\UserSecuritySettingsController::class, 'sendPhoneVerificationCode'])->middleware('auth')->name('security-settings.phone.send-code');
Route::post('/security-settings/phone/verify', [App\Http\Controllers\UserSecuritySettingsController::class, 'verifyPhoneNumber'])->middleware('auth')->name('security-settings.phone.verify');
Route::post('/security-settings/phone/remove', [App\Http\Controllers\UserSecuritySettingsController::class, 'removePhoneNumber'])->middleware('auth')->name('security-settings.phone.remove');
Route::post('/security-settings/email/send-code', [App\Http\Controllers\UserSecuritySettingsController::class, 'sendEmailVerificationCode'])->middleware('auth')->name('security-settings.email.send-code');
Route::post('/security-settings/email/verify', [App\Http\Controllers\UserSecuritySettingsController::class, 'verifyEmailChange'])->middleware('auth')->name('security-settings.email.verify');
Route::post('/security-settings/linked-accounts/connect/{provider}', [App\Http\Controllers\UserSecuritySettingsController::class, 'connectLinkedAccount'])->middleware('auth')->name('security-settings.linked.connect');
Route::post('/security-settings/linked-accounts/disconnect/{provider}', [App\Http\Controllers\UserSecuritySettingsController::class, 'disconnectLinkedAccount'])->middleware('auth')->name('security-settings.linked.disconnect');
Route::post('/security-settings/social-profiles', [App\Http\Controllers\UserSecuritySettingsController::class, 'updateSocialProfiles'])->middleware('auth')->name('security-settings.social-profiles');

// Device Management
Route::get('/security-settings/devices', [App\Http\Controllers\UserSecuritySettingsController::class, 'getDevices'])->middleware('auth')->name('security-settings.devices');
Route::post('/security-settings/devices/{deviceId}/revoke', [App\Http\Controllers\UserSecuritySettingsController::class, 'revokeDevice'])->middleware('auth')->name('security-settings.devices.revoke');
Route::post('/security-settings/devices/revoke-all', [App\Http\Controllers\UserSecuritySettingsController::class, 'revokeAllDevices'])->middleware('auth')->name('security-settings.devices.revoke-all');

// Account Activity
Route::get('/security-settings/activity', [App\Http\Controllers\UserSecuritySettingsController::class, 'getAccountActivity'])->middleware('auth')->name('security-settings.activity');

// Delete Account
Route::post('/security-settings/delete-account', [App\Http\Controllers\UserSecuritySettingsController::class, 'deleteAccount'])->middleware('auth')->name('security-settings.delete-account');

// Agent Routes
Route::middleware(['auth'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AgentController::class, 'dashboard'])->middleware('role:agent')->name('dashboard');
    Route::get('/profile', [App\Http\Controllers\AgentController::class, 'profile'])->middleware('role:agent')->name('profile');
    Route::post('/profile', [App\Http\Controllers\AgentController::class, 'updateProfile'])->middleware('role:agent')->name('profile.update');
    Route::post('/change-password', [App\Http\Controllers\AgentController::class, 'changePassword'])->middleware('role:agent')->name('change-password');
    Route::get('/bookings', [App\Http\Controllers\AgentController::class, 'bookings'])->middleware('role:agent')->name('bookings');
    Route::get('/earnings', [App\Http\Controllers\AgentController::class, 'earnings'])->middleware('role:agent')->name('earnings');
    Route::get('/enquiries', [App\Http\Controllers\AgentController::class, 'enquiries'])->middleware('role:agent')->name('enquiries');
    Route::get('/enquiry-details/{id?}', [App\Http\Controllers\AgentController::class, 'enquiryDetails'])->middleware('role:agent')->name('enquiry-details');
    Route::get('/reviews', [App\Http\Controllers\AgentController::class, 'reviews'])->middleware('role:agent')->name('reviews');

    // Listings
    Route::get('/listings', [App\Http\Controllers\AgentController::class, 'listings'])->middleware('role:agent')->name('listings');

    // Settings
    Route::get('/settings', [App\Http\Controllers\AgentController::class, 'settings'])->middleware('role:agent')->name('settings');
    Route::get('/plans-settings', [App\Http\Controllers\AgentController::class, 'plansSettings'])->middleware('role:agent')->name('plans-settings');
    Route::get('/security-settings', [App\Http\Controllers\AgentController::class, 'securitySettings'])->middleware('role:agent')->name('security-settings');

    // Subscription & Billing Routes
    Route::get('/subscription/plans', [App\Http\Controllers\AgentSubscriptionController::class, 'plans'])->middleware('role:agent')->name('subscription.plans');
    Route::get('/subscription/checkout/{plan}', [App\Http\Controllers\AgentSubscriptionController::class, 'checkout'])->middleware('role:agent')->name('subscription.checkout');
    Route::post('/subscription/subscribe/{plan}', [App\Http\Controllers\AgentSubscriptionController::class, 'subscribe'])->middleware('role:agent')->name('subscription.subscribe');
    Route::get('/subscription/status', [App\Http\Controllers\AgentSubscriptionController::class, 'checkSubscriptionStatus'])->middleware('role:agent')->name('subscription.status');
    Route::get('/subscription/success', [App\Http\Controllers\AgentSubscriptionController::class, 'stripeSuccess'])->middleware('role:agent')->name('subscription.success');
    Route::get('/subscription/cancel', [App\Http\Controllers\AgentSubscriptionController::class, 'stripeCancel'])->middleware('role:agent')->name('subscription.cancel');
    Route::post('/subscription/cancel', [App\Http\Controllers\AgentSubscriptionController::class, 'cancel'])->middleware('role:agent')->name('subscription.cancel.post');
    Route::get('/wallet', [App\Http\Controllers\AgentSubscriptionController::class, 'wallet'])->middleware('role:agent')->name('wallet');
    Route::post('/wallet/topup', [App\Http\Controllers\AgentSubscriptionController::class, 'topUpWallet'])->middleware('role:agent')->name('wallet.topup');
    Route::get('/wallet/transaction-status', [App\Http\Controllers\AgentSubscriptionController::class, 'checkTransactionStatus'])->middleware('role:agent')->name('wallet.transaction.status');

    // Account Settings with 2FA and Linked Accounts
    Route::get('/account-settings', [App\Http\Controllers\AgentAccountSettingsController::class, 'index'])->middleware('role:agent')->name('account-settings');
    Route::post('/account-settings/2fa/send/{type}', [App\Http\Controllers\AgentAccountSettingsController::class, 'sendTwoFactorCode'])->middleware('role:agent')->name('account-settings.2fa.send');
    Route::post('/account-settings/2fa/verify/{type}', [App\Http\Controllers\AgentAccountSettingsController::class, 'verifyTwoFactorCode'])->middleware('role:agent')->name('account-settings.2fa.verify');
    Route::post('/account-settings/2fa/disable/{type}', [App\Http\Controllers\AgentAccountSettingsController::class, 'disableTwoFactor'])->middleware('role:agent')->name('account-settings.2fa.disable');
    Route::post('/account-settings/linked-accounts/connect/{provider}', [App\Http\Controllers\AgentAccountSettingsController::class, 'connectLinkedAccount'])->middleware('role:agent')->name('account-settings.linked.connect');
    Route::post('/account-settings/linked-accounts/disconnect/{provider}', [App\Http\Controllers\AgentAccountSettingsController::class, 'disconnectLinkedAccount'])->middleware('role:agent')->name('account-settings.linked.disconnect');
    Route::post('/account-settings/social-profiles', [App\Http\Controllers\AgentAccountSettingsController::class, 'updateSocialProfiles'])->middleware('role:agent')->name('account-settings.social-profiles');

    // Booking Management
    Route::get('/hotel-booking', [App\Http\Controllers\AgentHotelController::class, 'bookings'])->middleware('role:agent')->name('hotel-booking');
    Route::get('/car-booking', [App\Http\Controllers\AgentCarController::class, 'bookings'])->middleware('role:agent')->name('car-booking');
    Route::get('/cruise-booking', [App\Http\Controllers\AgentCruiseController::class, 'bookings'])->middleware('role:agent')->name('cruise-booking');
    Route::get('/tour-booking', [App\Http\Controllers\AgentTourController::class, 'bookings'])->middleware('role:agent')->name('tour-booking');
    Route::get('/flight-booking', [App\Http\Controllers\AgentFlightController::class, 'bookings'])->middleware('role:agent')->name('flight-booking');
    Route::get('/bus-booking', [App\Http\Controllers\AgentBusController::class, 'bookings'])->middleware('role:agent')->name('bus-booking');

    // Add Services Routes
    Route::get('/add-hotel', [App\Http\Controllers\AgentHotelController::class, 'create'])->middleware('role:agent')->name('add-hotel');
    Route::post('/add-hotel', [App\Http\Controllers\AgentHotelController::class, 'store'])->middleware('role:agent')->name('add-hotel.store');
    Route::get('/hotel/{id}/edit', [App\Http\Controllers\AgentHotelController::class, 'edit'])->middleware('role:agent')->name('hotel.edit');
    Route::put('/hotel/{id}', [App\Http\Controllers\AgentHotelController::class, 'update'])->middleware('role:agent')->name('hotel.update');
    Route::delete('/hotel/{id}', [App\Http\Controllers\AgentHotelController::class, 'destroy'])->middleware('role:agent')->name('hotel.destroy');
    Route::get('/add-car', [App\Http\Controllers\AgentCarController::class, 'create'])->middleware('role:agent')->name('add-car');
    Route::post('/add-car', [App\Http\Controllers\AgentCarController::class, 'store'])->middleware('role:agent')->name('add-car.store');
    Route::get('/car/{id}/edit', [App\Http\Controllers\AgentCarController::class, 'edit'])->middleware('role:agent')->name('car.edit');
    Route::put('/car/{id}', [App\Http\Controllers\AgentCarController::class, 'update'])->middleware('role:agent')->name('car.update');
    Route::delete('/car/{id}', [App\Http\Controllers\AgentCarController::class, 'destroy'])->middleware('role:agent')->name('car.destroy');
    Route::get('/add-flight', [App\Http\Controllers\AgentFlightController::class, 'create'])->middleware('role:agent')->name('add-flight');
    Route::post('/add-flight', [App\Http\Controllers\AgentFlightController::class, 'store'])->middleware('role:agent')->name('add-flight.store');
    Route::get('/add-tour', [App\Http\Controllers\AgentTourController::class, 'create'])->middleware('role:agent')->name('add-tour');
    Route::post('/add-tour', [App\Http\Controllers\AgentTourController::class, 'store'])->middleware('role:agent')->name('add-tour.store');
    Route::get('/tour/{id}/edit', [App\Http\Controllers\AgentTourController::class, 'edit'])->middleware('role:agent')->name('tour.edit');
    Route::put('/tour/{id}', [App\Http\Controllers\AgentTourController::class, 'update'])->middleware('role:agent')->name('tour.update');
    Route::delete('/tour/{id}', [App\Http\Controllers\AgentTourController::class, 'destroy'])->middleware('role:agent')->name('tour.destroy');
    Route::get('/add-cruise', [App\Http\Controllers\AgentCruiseController::class, 'create'])->middleware('role:agent')->name('add-cruise');
    Route::post('/add-cruise', [App\Http\Controllers\AgentCruiseController::class, 'store'])->middleware('role:agent')->name('add-cruise.store');
    Route::get('/add-bus', [App\Http\Controllers\AgentBusController::class, 'create'])->middleware('role:agent')->name('add-bus');
    Route::post('/add-bus', [App\Http\Controllers\AgentBusController::class, 'store'])->middleware('role:agent')->name('add-bus.store');
    Route::get('/bus/{id}/edit', [App\Http\Controllers\AgentBusController::class, 'edit'])->middleware('role:agent')->name('bus.edit');
    Route::put('/bus/{id}', [App\Http\Controllers\AgentBusController::class, 'update'])->middleware('role:agent')->name('bus.update');
    Route::delete('/bus/{id}', [App\Http\Controllers\AgentBusController::class, 'destroy'])->middleware('role:agent')->name('bus.destroy');
    
    // Airbnb / Villa Routes
    Route::get('/add-airbnb', [App\Http\Controllers\AgentAirbnbController::class, 'create'])->middleware('role:agent')->name('add-airbnb');
    Route::post('/add-airbnb', [App\Http\Controllers\AgentAirbnbController::class, 'store'])->middleware('role:agent')->name('add-airbnb.store');
    Route::get('/airbnb/{id}/edit', [App\Http\Controllers\AgentAirbnbController::class, 'edit'])->middleware('role:agent')->name('airbnb.edit');
    Route::put('/airbnb/{id}', [App\Http\Controllers\AgentAirbnbController::class, 'update'])->middleware('role:agent')->name('airbnb.update');
    Route::delete('/airbnb/{id}', [App\Http\Controllers\AgentAirbnbController::class, 'destroy'])->middleware('role:agent')->name('airbnb.destroy');

    // Chat/Messages
    Route::get('/chat', [App\Http\Controllers\AgentMessageController::class, 'index'])->middleware('role:agent')->name('chat');
    Route::post('/chat/send', [App\Http\Controllers\AgentMessageController::class, 'send'])->middleware('role:agent')->name('chat.send');
    Route::get('/chat/messages/{userId}', [App\Http\Controllers\AgentMessageController::class, 'getMessages'])->middleware('role:agent')->name('chat.messages');
    Route::post('/chat/new', [App\Http\Controllers\AgentMessageController::class, 'newConversation'])->middleware('role:agent')->name('chat.new');

    // Agent Notifications
    Route::get('/notifications', [App\Http\Controllers\AgentNotificationController::class, 'index'])->middleware('role:agent')->name('notifications');
    Route::post('/notifications/mark-read/{id}', [App\Http\Controllers\AgentNotificationController::class, 'markAsRead'])->middleware('role:agent')->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\AgentNotificationController::class, 'markAllAsRead'])->middleware('role:agent')->name('notifications.mark-all-read');
    Route::delete('/notifications/{id}', [App\Http\Controllers\AgentNotificationController::class, 'destroy'])->middleware('role:agent')->name('notifications.destroy');
    Route::delete('/notifications', [App\Http\Controllers\AgentNotificationController::class, 'destroyAll'])->middleware('role:agent')->name('notifications.destroy-all');
    Route::get('/notifications/unread-count', [App\Http\Controllers\AgentNotificationController::class, 'unreadCount'])->middleware('role:agent')->name('notifications.unread-count');

    Route::get('/plans', function () {
        $agent = \App\Models\Agent::where('user_id', auth()->id())->first();
        return view('agent-plans', compact('agent'));
    })->middleware('role:agent')->name('plans');
});

// Legacy agent routes (redirects to new structure)
Route::get('/agent-dashboard', function () {
    return redirect()->route('agent.dashboard');
})->middleware(['auth', 'role:agent'])->name('agent-dashboard');
Route::get('/agent-listings', function () {
    return redirect()->route('agent.listings');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-settings', function () {
    return redirect()->route('agent.settings');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-hotel-booking', function () {
    return redirect()->route('agent.hotel-booking');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-car-booking', function () {
    return redirect()->route('agent.car-booking');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-cruise-booking', function () {
    return redirect()->route('agent.cruise-booking');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-tour-booking', function () {
    return redirect()->route('agent.tour-booking');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-flight-booking', function () {
    return redirect()->route('agent.flight-booking');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-bus-booking', function () {
    return redirect()->route('agent.bus-booking');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-account-settings', function () {
    return redirect()->route('agent.account-settings');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-plans-settings', function () {
    return redirect()->route('agent.plans-settings');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-security-settings', function () {
    return redirect()->route('agent.security-settings');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-chat', function () {
    return redirect()->route('agent.chat');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-notifications', function () {
    return redirect()->route('agent.notifications');
})->middleware(['auth', 'role:agent']);
Route::get('/agent-plans', function () {
    return redirect()->route('agent.plans');
})->middleware(['auth', 'role:agent']);

Route::get('/admin-dashboard', [App\Http\Controllers\AdminDashboardController::class, 'index'])->middleware(['auth', 'admin'])->name('admin-dashboard');

Route::get('/admin-staff', function () {
    return view('admin-staff');
})->middleware(['auth', 'admin'])->name('admin-staff');

// Montego Foods Management
Route::get('/admin-montego-foods', [App\Http\Controllers\Admin\AdminMontegoFoodsController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin-montego-foods');

Route::get('/api/admin-montego-foods/stats', [App\Http\Controllers\Admin\AdminMontegoFoodsController::class, 'getStats'])
    ->middleware(['auth', 'admin'])
    ->name('admin-montego-foods.stats');

Route::get('/admin-montego-foods/meals', [App\Http\Controllers\Admin\AdminMontegoFoodsController::class, 'mealsIndex'])
    ->middleware(['auth', 'admin'])
    ->name('admin-montego-foods.meals.index');

Route::post('/admin-montego-foods/meals', [App\Http\Controllers\Admin\AdminMontegoFoodsController::class, 'mealsStore'])
    ->middleware(['auth', 'admin'])
    ->name('admin-montego-foods.meals.store');

Route::put('/admin-montego-foods/meals/{meal}', [App\Http\Controllers\Admin\AdminMontegoFoodsController::class, 'mealsUpdate'])
    ->middleware(['auth', 'admin'])
    ->name('admin-montego-foods.meals.update');

Route::delete('/admin-montego-foods/meals/{meal}', [App\Http\Controllers\Admin\AdminMontegoFoodsController::class, 'mealsDestroy'])
    ->middleware(['auth', 'admin'])
    ->name('admin-montego-foods.meals.destroy');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin-settings', [App\Http\Controllers\AdminSettingsController::class, 'index'])->name('admin-settings');
    Route::post('/admin-settings', [App\Http\Controllers\AdminSettingsController::class, 'update'])->name('admin-settings.update');

    // Account Settings
    Route::get('/admin-account-settings', [App\Http\Controllers\AdminAccountSettingsController::class, 'index'])->name('admin-account-settings');
    Route::post('/admin-account-settings/social-profiles', [App\Http\Controllers\AdminAccountSettingsController::class, 'updateSocialProfiles'])->name('admin-account-settings.social-profiles');

    // Two-Factor Authentication
    Route::post('/admin-account-settings/2fa/send/{type}', [App\Http\Controllers\AdminAccountSettingsController::class, 'sendTwoFactorCode'])->name('admin-account-settings.2fa.send');
    Route::post('/admin-account-settings/2fa/verify/{type}', [App\Http\Controllers\AdminAccountSettingsController::class, 'verifyTwoFactorCode'])->name('admin-account-settings.2fa.verify');
    Route::post('/admin-account-settings/2fa/disable/{type}', [App\Http\Controllers\AdminAccountSettingsController::class, 'disableTwoFactor'])->name('admin-account-settings.2fa.disable');

    // Linked Accounts
    Route::post('/admin-account-settings/linked-accounts/connect/{provider}', [App\Http\Controllers\AdminAccountSettingsController::class, 'connectLinkedAccount'])->name('admin-account-settings.linked.connect');
    Route::post('/admin-account-settings/linked-accounts/disconnect/{provider}', [App\Http\Controllers\AdminAccountSettingsController::class, 'disconnectLinkedAccount'])->name('admin-account-settings.linked.disconnect');

    // Currencies
    Route::get('/admin-currencies', [App\Http\Controllers\AdminCurrenciesController::class, 'index'])->name('admin-currencies');
    Route::post('/admin-currencies', [App\Http\Controllers\AdminCurrenciesController::class, 'store'])->name('admin-currencies.store');
    Route::put('/admin-currencies/{currency}', [App\Http\Controllers\AdminCurrenciesController::class, 'update'])->name('admin-currencies.update');
    Route::delete('/admin-currencies/{currency}', [App\Http\Controllers\AdminCurrenciesController::class, 'destroy'])->name('admin-currencies.destroy');
    Route::patch('/admin-currencies/{currency}/toggle', [App\Http\Controllers\AdminCurrenciesController::class, 'toggleStatus'])->name('admin-currencies.toggle');
    Route::post('/admin-currencies/update-rates', [App\Http\Controllers\AdminCurrenciesController::class, 'updateExchangeRates'])->name('admin-currencies.update-rates');
    Route::post('/admin-currencies/fetch-rates', [App\Http\Controllers\AdminCurrenciesController::class, 'fetchExchangeRates'])->name('admin-currencies.fetch-rates');
    Route::get('/api/currencies/exchange-rate/{from}/{to}', [App\Http\Controllers\AdminCurrenciesController::class, 'getExchangeRate'])->name('api.currencies.exchange-rate');

    // Promotions
    Route::get('/admin-promotions', [App\Http\Controllers\AdminPromotionsController::class, 'index'])->name('admin-promotions');
    Route::post('/admin-promotions', [App\Http\Controllers\AdminPromotionsController::class, 'store'])->name('admin-promotions.store');
    Route::get('/admin-promotions/export', [App\Http\Controllers\AdminPromotionsController::class, 'export'])->name('admin-promotions.export');
    Route::get('/admin-promotions/{promotion}', [App\Http\Controllers\AdminPromotionsController::class, 'show'])->name('admin-promotions.show');
    Route::put('/admin-promotions/{promotion}', [App\Http\Controllers\AdminPromotionsController::class, 'update'])->name('admin-promotions.update');
    Route::delete('/admin-promotions/{promotion}', [App\Http\Controllers\AdminPromotionsController::class, 'destroy'])->name('admin-promotions.destroy');
    Route::patch('/admin-promotions/{promotion}/toggle', [App\Http\Controllers\AdminPromotionsController::class, 'toggleStatus'])->name('admin-promotions.toggle');
    Route::post('/admin-promotions/{promotion}/duplicate', [App\Http\Controllers\AdminPromotionsController::class, 'duplicate'])->name('admin-promotions.duplicate');
    Route::get('/admin-promotions/{promotion}/stats', [App\Http\Controllers\AdminPromotionsController::class, 'getUsageStats'])->name('admin-promotions.stats');

    // Countries
    Route::get('/admin-countries', [App\Http\Controllers\AdminCountriesController::class, 'index'])->name('admin-countries');
    Route::post('/admin-countries', [App\Http\Controllers\AdminCountriesController::class, 'store'])->name('admin-countries.store');
    Route::put('/admin-countries/{country}', [App\Http\Controllers\AdminCountriesController::class, 'update'])->name('admin-countries.update');
    Route::delete('/admin-countries/{country}', [App\Http\Controllers\AdminCountriesController::class, 'destroy'])->name('admin-countries.destroy');
    Route::get('/admin-countries/{country}/states', [App\Http\Controllers\AdminCountriesController::class, 'getStates'])->name('admin-countries.states');
    Route::get('/admin-countries/{country}/cities', [App\Http\Controllers\AdminCountriesController::class, 'getCities'])->name('admin-countries.cities');
    Route::get('/admin-countries/currencies', [App\Http\Controllers\AdminCountriesController::class, 'getCurrencies'])->name('admin-countries.currencies');
});

Route::get('/admin-settings/states/{countryId}', [App\Http\Controllers\AdminSettingsController::class, 'getStates'])->name('admin-settings.states');
Route::get('/admin-settings/cities/{stateId}', [App\Http\Controllers\AdminSettingsController::class, 'getCities'])->name('admin-settings.cities');

Route::post('/admin/system/logo/update', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'type' => 'required|in:dark,light',
    ]);

    $type = $request->input('type');
    $key = 'system_logo_' . $type;

    if ($request->hasFile('logo')) {
        $file = $request->file('logo');
        $filename = 'logo_' . $type . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('logos', $filename, 'public');

        // Store the asset path in database (Laravel will handle the URL)
        $logoPath = 'storage/logos/' . $filename;
        \App\Models\Setting::setValue($key, $logoPath, 'appearance', 'System logo ' . $type . ' path');

        return redirect()->back()->with('success', ucfirst($type) . ' logo updated successfully!');
    }

    return redirect()->back()->with('error', 'No file uploaded.');
})->middleware(['auth', 'admin'])->name('admin.system.logo.update');

Route::post('/admin/system/title/update', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'system_title' => 'required|string|max:255',
    ]);

    \App\Models\Setting::setValue('system_title', $request->system_title, 'appearance', 'System title for frontend pages');

    return redirect()->back()->with('success', 'System title updated successfully!');
})->middleware(['auth', 'admin'])->name('admin.system.title.update');

Route::post('/admin/system/favicon/update', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'favicon' => 'required|image|mimes:ico,png,jpg,jpeg|max:1024',
    ]);

    if ($request->hasFile('favicon')) {
        $file = $request->file('favicon');
        $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('favicons', $filename, 'public');

        // Store the asset path in database (Laravel will handle the URL)
        $faviconPath = 'storage/favicons/' . $filename;
        \App\Models\Setting::setValue('system_favicon', $faviconPath, 'appearance', 'System favicon path');

        return redirect()->back()->with('success', 'Favicon updated successfully!');
    }

    return redirect()->back()->with('error', 'No file uploaded.');
})->middleware(['auth', 'admin'])->name('admin.system.favicon.update');

Route::post('/admin/system/contact/update', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'header_phone' => 'required|string|max:255',
        'footer_phone' => 'required|string|max:255',
        'contact_email' => 'required|email|max:255',
        'copyright_text' => 'required|string|max:255',
    ]);

    \App\Models\Setting::setValue('header_phone', $request->header_phone, 'contact', 'Header phone number');
    \App\Models\Setting::setValue('footer_phone', $request->footer_phone, 'contact', 'Footer phone number');
    \App\Models\Setting::setValue('contact_email', $request->contact_email, 'contact', 'Contact email address');
    \App\Models\Setting::setValue('copyright_text', $request->copyright_text, 'contact', 'Copyright text');

    return redirect()->back()->with('success', 'Contact information updated successfully!');
})->middleware(['auth', 'admin'])->name('admin.system.contact.update');

Route::post('/admin/system/company/update', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'company_name' => 'required|string|max:255',
        'company_address' => 'required|string|max:500',
        'company_signatory' => 'required|string|max:255',
        'company_signatory_title' => 'required|string|max:255',
        'company_website' => 'nullable|url|max:255',
        'tax_id' => 'nullable|string|max:255',
        'registration_number' => 'nullable|string|max:255',
        'bank_name' => 'nullable|string|max:255',
        'account_number' => 'nullable|string|max:255',
        'ifsc_code' => 'nullable|string|max:255',
    ]);

    \App\Models\Setting::setValue('company_name', $request->company_name, 'company', 'Company name for invoices');
    \App\Models\Setting::setValue('company_address', $request->company_address, 'company', 'Company address for invoices');
    \App\Models\Setting::setValue('company_signatory', $request->company_signatory, 'company', 'Company signatory name');
    \App\Models\Setting::setValue('company_signatory_title', $request->company_signatory_title, 'company', 'Signatory title');
    \App\Models\Setting::setValue('company_website', $request->company_website, 'company', 'Company website');
    \App\Models\Setting::setValue('tax_id', $request->tax_id, 'company', 'Tax ID/VAT number');
    \App\Models\Setting::setValue('registration_number', $request->registration_number, 'company', 'Company registration number');
    \App\Models\Setting::setValue('bank_name', $request->bank_name, 'company', 'Bank name');
    \App\Models\Setting::setValue('account_number', $request->account_number, 'company', 'Bank account number');
    \App\Models\Setting::setValue('ifsc_code', $request->ifsc_code, 'company', 'IFSC/SWIFT code');

    return redirect()->back()->with('success', 'Company information updated successfully!');
})->middleware(['auth', 'admin'])->name('admin.system.company.update');

Route::post('/admin/system/tour-service-fee/update', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'tour_service_fee' => 'required|numeric|min:0|max:999999.99',
        'tour_service_fee_description' => 'nullable|string|max:255',
    ]);

    \App\Models\Setting::setValue('tour_service_fee', $request->tour_service_fee, 'tour', 'Tour service fee amount');
    \App\Models\Setting::setValue('tour_service_fee_description', $request->tour_service_fee_description, 'tour', 'Tour service fee description');

    return redirect()->back()->with('success', 'Tour service fee updated successfully!');
})->middleware(['auth', 'admin'])->name('admin.system.tour-service-fee.update');

Route::post('/admin/system/stays-service-fee/update', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'stays_service_fee' => 'required|numeric|min:0|max:999999.99',
        'stays_cleaning_fee' => 'required|numeric|min:0|max:999999.99',
        'stays_tax_percent' => 'required|numeric|min:0|max:100',
    ]);

    \App\Models\Setting::setValue('stays_service_fee', $request->stays_service_fee, 'stays', 'Stays service fee amount');
    \App\Models\Setting::setValue('stays_cleaning_fee', $request->stays_cleaning_fee, 'stays', 'Stays cleaning fee amount');
    \App\Models\Setting::setValue('stays_tax_percent', $request->stays_tax_percent, 'stays', 'Stays tax percentage');

    return redirect()->back()->with('success', 'Stays service fees updated successfully!');
})->middleware(['auth', 'admin'])->name('admin.system.stays-service-fee.update');



Route::get('/admin-agents', function () {
    return redirect()->route('admin.agents.index');
})->middleware(['auth', 'admin'])->name('admin-agents');

Route::get('/admin-security-settings', [App\Http\Controllers\AdminSecuritySettingsController::class, 'index'])->middleware(['auth', 'admin'])->name('admin-security-settings');
Route::post('/admin-security-settings/change-password', [App\Http\Controllers\AdminSecuritySettingsController::class, 'changePassword'])->middleware(['auth', 'admin'])->name('admin-security-settings.change-password');

// Two-Factor Authentication
Route::post('/admin-security-settings/2fa/send/{type}', [App\Http\Controllers\AdminSecuritySettingsController::class, 'sendTwoFactorCode'])->middleware(['auth', 'admin'])->name('admin-security-settings.2fa.send');
Route::post('/admin-security-settings/2fa/verify/{type}', [App\Http\Controllers\AdminSecuritySettingsController::class, 'verifyTwoFactorCode'])->middleware(['auth', 'admin'])->name('admin-security-settings.2fa.verify');
Route::post('/admin-security-settings/2fa/toggle/{type}', [App\Http\Controllers\AdminSecuritySettingsController::class, 'toggleTwoFactor'])->middleware(['auth', 'admin'])->name('admin-security-settings.2fa.toggle');
Route::post('/admin-security-settings/2fa/disable/{type}', [App\Http\Controllers\AdminSecuritySettingsController::class, 'disableTwoFactor'])->middleware(['auth', 'admin'])->name('admin-security-settings.2fa.disable');

// Phone Number Verification
Route::post('/admin-security-settings/phone/send-code', [App\Http\Controllers\AdminSecuritySettingsController::class, 'sendPhoneVerificationCode'])->middleware(['auth', 'admin'])->name('admin-security-settings.phone.send-code');
Route::post('/admin-security-settings/phone/verify', [App\Http\Controllers\AdminSecuritySettingsController::class, 'verifyPhoneNumber'])->middleware(['auth', 'admin'])->name('admin-security-settings.phone.verify');
Route::post('/admin-security-settings/phone/remove', [App\Http\Controllers\AdminSecuritySettingsController::class, 'removePhoneNumber'])->middleware(['auth', 'admin'])->name('admin-security-settings.phone.remove');

// Email Verification
Route::post('/admin-security-settings/email/send-code', [App\Http\Controllers\AdminSecuritySettingsController::class, 'sendEmailVerificationCode'])->middleware(['auth', 'admin'])->name('admin-security-settings.email.send-code');
Route::post('/admin-security-settings/email/verify', [App\Http\Controllers\AdminSecuritySettingsController::class, 'verifyEmailChange'])->middleware(['auth', 'admin'])->name('admin-security-settings.email.verify');
Route::post('/admin-security-settings/email/remove-verification', [App\Http\Controllers\AdminSecuritySettingsController::class, 'removeEmailVerification'])->middleware(['auth', 'admin'])->name('admin-security-settings.email.remove-verification');

// Account Activity
Route::get('/admin-security-settings/activity', [App\Http\Controllers\AdminSecuritySettingsController::class, 'getAccountActivity'])->middleware(['auth', 'admin'])->name('admin-security-settings.activity');

// Device Management
Route::get('/admin-security-settings/devices', [App\Http\Controllers\AdminSecuritySettingsController::class, 'getDevices'])->middleware(['auth', 'admin'])->name('admin-security-settings.devices');
Route::post('/admin-security-settings/devices/{deviceId}/revoke', [App\Http\Controllers\AdminSecuritySettingsController::class, 'revokeDevice'])->middleware(['auth', 'admin'])->name('admin-security-settings.devices.revoke');

// Account Deletion
Route::post('/admin-security-settings/delete-account', [App\Http\Controllers\AdminSecuritySettingsController::class, 'deleteAccount'])->middleware(['auth', 'admin'])->name('admin-security-settings.delete-account');

// Corner Notifications Admin
Route::prefix('admin/corner-notifications')->middleware(['auth', 'admin'])->name('admin.corner-notifications.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\CornerNotificationController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\Admin\CornerNotificationController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\Admin\CornerNotificationController::class, 'store'])->name('store');
    Route::get('/{cornerNotification}/edit', [App\Http\Controllers\Admin\CornerNotificationController::class, 'edit'])->name('edit');
    Route::put('/{cornerNotification}', [App\Http\Controllers\Admin\CornerNotificationController::class, 'update'])->name('update');
    Route::delete('/{cornerNotification}', [App\Http\Controllers\Admin\CornerNotificationController::class, 'destroy'])->name('destroy');
    Route::post('/{cornerNotification}/toggle', [App\Http\Controllers\Admin\CornerNotificationController::class, 'toggle'])->name('toggle');
    Route::post('/{cornerNotification}/reset-stats', [App\Http\Controllers\Admin\CornerNotificationController::class, 'resetStats'])->name('reset-stats');
    Route::get('/{cornerNotification}/duplicate', [App\Http\Controllers\Admin\CornerNotificationController::class, 'duplicate'])->name('duplicate');
    Route::post('/settings', [App\Http\Controllers\Admin\CornerNotificationController::class, 'updateSettings'])->name('update-settings');
});

// Corner Notifications API (public for frontend)
Route::get('/api/corner-notifications', [App\Http\Controllers\Admin\CornerNotificationController::class, 'api'])->name('api.corner-notifications');
Route::post('/api/corner-notifications/track-display', [App\Http\Controllers\Admin\CornerNotificationController::class, 'trackDisplay'])->name('api.corner-notifications.track-display');
Route::post('/api/corner-notifications/track-click', [App\Http\Controllers\Admin\CornerNotificationController::class, 'trackClick'])->name('api.corner-notifications.track-click');

// Admin Plans & Billing Management
Route::get('/admin-plans-settings', [App\Http\Controllers\AdminPlanController::class, 'index'])
    ->middleware(['auth', 'admin'])->name('admin-plans-settings');
Route::post('/admin/plans', [App\Http\Controllers\AdminPlanController::class, 'store'])
    ->middleware(['auth', 'admin'])->name('admin.plans.store');
Route::get('/admin/plans/{plan}', [App\Http\Controllers\AdminPlanController::class, 'show'])
    ->middleware(['auth', 'admin'])->name('admin.plans.show');
Route::put('/admin/plans/{plan}', [App\Http\Controllers\AdminPlanController::class, 'update'])
    ->middleware(['auth', 'admin'])->name('admin.plans.update');
Route::delete('/admin/plans/{plan}', [App\Http\Controllers\AdminPlanController::class, 'destroy'])
    ->middleware(['auth', 'admin'])->name('admin.plans.destroy');
Route::post('/admin/plans/{plan}/toggle-active', [App\Http\Controllers\AdminPlanController::class, 'toggleActive'])
    ->middleware(['auth', 'admin'])->name('admin.plans.toggle-active');
Route::post('/admin/plans/seed', [App\Http\Controllers\AdminPlanController::class, 'seedDefaultPlans'])
    ->middleware(['auth', 'admin'])->name('admin.plans.seed');
Route::post('/admin/settings/wallet', function (Illuminate\Http\Request $request) {
    \App\Models\Setting::setValue('mpesa_shortcode', $request->mpesa_shortcode ?? '');
    \App\Models\Setting::setValue('mpesa_account_prefix', $request->mpesa_account_prefix ?? 'AGENT');
    \App\Models\Setting::setValue('min_topup_amount', $request->min_topup_amount ?? '500');
    \App\Models\Setting::setValue('low_balance_threshold', $request->low_balance_threshold ?? '500');
    \App\Models\Setting::setValue('auto_deduct_subscription', $request->has('auto_deduct_subscription') ? 'true' : 'false');
    \App\Models\Setting::setValue('hide_listings_on_zero', $request->has('hide_listings_on_zero') ? 'true' : 'false');
    return redirect()->back()->with('success', 'Wallet settings updated successfully');
})->middleware(['auth', 'admin'])->name('admin.settings.wallet.update');

Route::get('/admin-flight-booking', function () {
    $providers = App\Models\Provider::all();
    return view('admin-flight-booking', compact('providers'));
})->middleware(['auth', 'admin'])->name('admin-flight-booking');

// Admin Payment Gateways management
Route::get('/admin-payment-gateways', function () {
    $gatewayService = new App\Services\PaymentGatewayService();
    $gatewayService->initializeDefaults();
    $gateways = App\Models\PaymentGateway::orderBy('sort_order')->get();
    return view('admin-payment-gateways', compact('gateways'));
})->middleware(['auth', 'admin'])->name('admin-payment-gateways');

Route::post('/admin-payment-gateways', function (\Illuminate\Http\Request $request) {
    $gatewayService = new App\Services\PaymentGatewayService();
    $defaultGateways = $gatewayService->getDefaultGateways();
    $errors = [];

    foreach ($defaultGateways as $gatewayName => $gatewayConfig) {
        $data = $request->input($gatewayName, []);
        
        // Validate required fields when enabled
        $enabled = isset($data['enabled']) && $data['enabled'];
        if ($enabled) {
            foreach ($gatewayConfig['fields'] ?? [] as $fieldKey => $fieldConfig) {
                if (($fieldConfig['required'] ?? false) && empty($data[$fieldKey])) {
                    $errors[] = ucfirst($gatewayName) . ' requires ' . ($fieldConfig['label'] ?? $fieldKey) . '.';
                }
            }
        }

        // Update gateway
        $gatewayService->updateGateway($gatewayName, $data);
    }

    // Handle any installed modules
    $modules = App\Models\PaymentGateway::where('is_module', true)->get();
    foreach ($modules as $module) {
        $data = $request->input($module->name, []);
        $enabled = isset($data['enabled']) && $data['enabled'];
        $module->enabled = $enabled;
        $module->is_active = $enabled;
        $module->save();
    }

    if (!empty($errors)) {
        return redirect('/admin-payment-gateways')->with('error', implode(' ', $errors));
    }

    return redirect('/admin-payment-gateways')->with('status', 'Payment gateways updated successfully');
})->middleware(['auth', 'admin']);

// Module upload route
Route::post('/admin-payment-gateways/upload-module', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'module_file' => 'required|file|mimes:zip|max:10240',
    ]);

    $file = $request->file('module_file');
    $tempPath = $file->store('temp');
    $fullPath = storage_path('app/' . $tempPath);

    $gatewayService = new App\Services\PaymentGatewayService();
    $result = $gatewayService->installModule($fullPath);

    // Clean up temp file
    \Illuminate\Support\Facades\Storage::delete($tempPath);

    if ($result['success']) {
        return redirect('/admin-payment-gateways')->with('status', $result['message']);
    } else {
        return redirect('/admin-payment-gateways')->with('error', $result['message']);
    }
})->middleware(['auth', 'admin']);

// Module uninstall route
Route::delete('/admin-payment-gateways/uninstall/{name}', function ($name) {
    $gatewayService = new App\Services\PaymentGatewayService();
    $result = $gatewayService->uninstallModule($name);

    if ($result['success']) {
        return redirect('/admin-payment-gateways')->with('status', $result['message']);
    } else {
        return redirect('/admin-payment-gateways')->with('error', $result['message']);
    }
})->middleware(['auth', 'admin']);

// Flutterwave payment routes
Route::post('/payment/flutterwave/initialize', [App\Http\Controllers\PaymentController::class, 'initializeFlutterwave'])->name('payment.flutterwave.initialize');
Route::get('/payment/flutterwave/callback', [App\Http\Controllers\PaymentController::class, 'flutterwaveCallback'])->name('payment.flutterwave.callback');
Route::post('/payment/flutterwave/webhook', [App\Http\Controllers\PaymentController::class, 'flutterwaveWebhook'])->name('payment.flutterwave.webhook');

// Admin Provider Management Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('providers', App\Http\Controllers\Admin\ProviderController::class);
        Route::post('providers/{provider}/test-connection', [App\Http\Controllers\Admin\ProviderController::class, 'testConnection'])->name('providers.test-connection');

        // Admin User Management Routes
        Route::resource('users', App\Http\Controllers\Admin\AdminUsersController::class);
        Route::patch('users/{user}/toggle-status', [App\Http\Controllers\Admin\AdminUsersController::class, 'toggleStatus'])->name('users.toggle-status');

        // Admin Agent Management Routes
        Route::resource('agents', App\Http\Controllers\Admin\AdminAgentsController::class);
        Route::patch('agents/{agent}/toggle-status', [App\Http\Controllers\Admin\AdminAgentsController::class, 'toggleStatus'])->name('agents.toggle-status');

        // Admin Agent Permissions Routes
        Route::get('agent-permissions', [App\Http\Controllers\AdminAgentPermissionsController::class, 'index'])->name('agent-permissions.index');
        Route::patch('agent-permissions/{agent}', [App\Http\Controllers\AdminAgentPermissionsController::class, 'update'])->name('agent-permissions.update');
        Route::post('agent-permissions/bulk-update', [App\Http\Controllers\AdminAgentPermissionsController::class, 'bulkUpdate'])->name('agent-permissions.bulk-update');

        // Admin Expert Applications Routes
        Route::resource('expert-applications', App\Http\Controllers\AdminExpertApplicationsController::class)->only(['index', 'show', 'update']);

        // Admin Mail Settings Routes
        Route::get('mail-settings', [App\Http\Controllers\AdminMailSettingsController::class, 'index'])->name('mail-settings.index');
        Route::post('mail-settings', [App\Http\Controllers\AdminMailSettingsController::class, 'update'])->name('mail-settings.update');
        Route::post('mail-settings/test', [App\Http\Controllers\AdminMailSettingsController::class, 'test'])->name('mail-settings.test');

        // Admin Email Templates Routes
        Route::get('email-templates', [App\Http\Controllers\AdminEmailTemplatesController::class, 'index'])->name('email-templates.index');
        Route::get('email-templates/{id}/edit', [App\Http\Controllers\AdminEmailTemplatesController::class, 'edit'])->name('email-templates.edit');
        Route::put('email-templates/{id}', [App\Http\Controllers\AdminEmailTemplatesController::class, 'update'])->name('email-templates.update');
        Route::get('email-templates/{id}/preview', [App\Http\Controllers\AdminEmailTemplatesController::class, 'preview'])->name('email-templates.preview');
        Route::get('email-templates/{id}/reset', [App\Http\Controllers\AdminEmailTemplatesController::class, 'reset'])->name('email-templates.reset');
        Route::post('email-templates/{id}/send-test', [App\Http\Controllers\AdminEmailTemplatesController::class, 'sendTest'])->name('email-templates.send-test');

        // Admin Authentication Settings Routes  
        Route::get('auth-settings', [App\Http\Controllers\AdminAuthSettingsController::class, 'index'])->name('auth-settings.index');
        Route::post('auth-settings', [App\Http\Controllers\AdminAuthSettingsController::class, 'update'])->name('auth-settings.update');
        Route::post('auth-settings/test/{provider}', [App\Http\Controllers\AdminAuthSettingsController::class, 'testConnection'])->name('auth-settings.test');

        // Debug route to test admin routes
        Route::get('debug-test', function() {
            return 'Admin routes are working!';
        })->name('debug-test');

        // === PRODUCT MANAGEMENT ROUTES ===
        
        // Product Dashboard
        Route::get('products/dashboard', function () { return view('admin.products.dashboard'); })->name('marketplace.dashboard');
        
        // === PRODUCTS SUBMENU ===
        Route::name('marketplace.')->group(function () {
            // All Products
            Route::get('products/all', [App\Http\Controllers\Admin\AdminMarketplaceProductsController::class, 'allProducts'])->name('products.all');
            
            // In-house Products
            Route::get('products/in-house', [App\Http\Controllers\Admin\AdminMarketplaceProductsController::class, 'inHouseProducts'])->name('products.in-house');
            
            // Marketplace Products (seller products)
            Route::get('products/marketplace', [App\Http\Controllers\Admin\AdminMarketplaceProductsController::class, 'marketplaceProducts'])->name('products.marketplace');
            
            // Create Product
            Route::get('products/create', [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('products.create');
            Route::post('products', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('products.store');

            // Edit Product
            Route::get('products/admin', [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.admin');
            Route::get('products/{id}/admin-edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('products.admin.edit');
            Route::post('products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('products.update');
            Route::delete('products/{id}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('products.destroy');
            Route::get('products/{product}/edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('products.edit');

            // Product AJAX actions
            Route::get('products/filter', [App\Http\Controllers\Admin\ProductController::class, 'filter'])->name('products.filter');
            Route::post('products/store-as-draft', [App\Http\Controllers\Admin\ProductController::class, 'storeAsDraft'])->name('products.store_as_draft');
            Route::post('products/sku-combination', [App\Http\Controllers\Admin\ProductController::class, 'skuCombination'])->name('products.sku_combination');
            Route::post('products/sku-combination-edit', [App\Http\Controllers\Admin\ProductController::class, 'skuCombinationEdit'])->name('products.sku_combination_edit');
            Route::post('products/add-more-choice-option', [App\Http\Controllers\Admin\ProductController::class, 'addMoreChoiceOption'])->name('products.add-more-choice-option');
            Route::post('products/published', [App\Http\Controllers\Admin\ProductController::class, 'updatePublished'])->name('products.published');
            Route::post('products/featured', [App\Http\Controllers\Admin\ProductController::class, 'updateFeatured'])->name('products.featured');
            Route::post('products/todays-deal', [App\Http\Controllers\Admin\ProductController::class, 'updateTodaysDeal'])->name('products.todays_deal');
            Route::post('products/approved', [App\Http\Controllers\Admin\ProductController::class, 'updateApproved'])->name('products.approved');
            Route::post('products/duplicate/{id}', [App\Http\Controllers\Admin\ProductController::class, 'duplicate'])->name('products.duplicate');
            Route::post('products/generate-with-ai', [App\Http\Controllers\Admin\ProductController::class, 'generateWithAI'])->name('products.generate-with-ai');
            Route::post('products/check-refundable-category', [App\Http\Controllers\Admin\ProductController::class, 'checkRefundableCategory'])->name('admin.products.check_refundable_category');

            // Bulk actions
            Route::post('bulk-product-delete', [App\Http\Controllers\Admin\ProductController::class, 'bulkDelete'])->name('bulk-product-delete');
            Route::post('bulk-product-publish', [App\Http\Controllers\Admin\ProductController::class, 'bulkPublish'])->name('bulk-product-publish');
            Route::post('bulk-product-featured', [App\Http\Controllers\Admin\ProductController::class, 'bulkFeatured'])->name('bulk-product-featured');
            Route::post('bulk-product-todays-deal', [App\Http\Controllers\Admin\ProductController::class, 'bulkTodaysDeal'])->name('bulk-product-todays-deal');
            Route::post('bulk-product-stock-update', [App\Http\Controllers\Admin\ProductController::class, 'bulkStockUpdate'])->name('bulk-product-stock-update');

            // Stock show
            Route::get('stock/{id}', [App\Http\Controllers\Admin\ProductController::class, 'stockShow'])->name('stock.show');

            // Product search modals
            Route::post('product-search', [App\Http\Controllers\Admin\ProductController::class, 'productSearch'])->name('product.search');
            Route::post('products-search', [App\Http\Controllers\Admin\ProductController::class, 'productsSearch'])->name('products.search');
            Route::post('get-selected-products', [App\Http\Controllers\Admin\ProductController::class, 'getSelectedProducts'])->name('get-selected-products');

            // Notes
            Route::get('notes/create', [App\Http\Controllers\Admin\ProductController::class, 'createNote'])->name('note.create');
            Route::post('get-notes', [App\Http\Controllers\Admin\ProductController::class, 'getNotes'])->name('get_notes');

            // Stub routes referenced by views but not yet implemented
            Route::get('shipping-method', fn() => back())->name('shipping_configuration.shipping_method');
            Route::get('activation', fn() => back())->name('activation.index');

        // ── Short-name aliases for AIZ blade views moved outside named groups below ──
            Route::get('digital-products/create', function () { return view('admin.products.digital.create'); })->name('digital-products.create');
            Route::get('digital-products/{id}/edit', function ($id) { return view('admin.products.digital.edit'); })->name('digital-products.edit');
        });
        
        // === PRODUCT SETUP ROUTES ===
        // Categories
        Route::get('product-categories', function () { return view('admin.products.categories.index', ['categories' => \App\Models\Category::orderBy('name')->paginate(25)]); })->name('product-categories.index');
        Route::get('product-categories/create', function () { return view('admin.products.categories.create'); })->name('product-categories.create');
        Route::get('product-categories/{id}/edit', function ($id) { return view('admin.products.categories.edit'); })->name('product-categories.edit');
        
        // Brands
        Route::get('product-brands', function () { return view('admin.products.brands.index'); })->name('product-brands.index');
        Route::get('product-brands/create', function () { return view('admin.products.brands.create'); })->name('product-brands.create');
        Route::get('product-brands/{id}/edit', function ($id) { return view('admin.products.brands.edit'); })->name('product-brands.edit');
        Route::get('product-brands/bulk-import', function () { return view('admin.products.brands.bulk-import'); })->name('product-brands.bulk-import');
        
        // Colors
        Route::get('product-colors', function () { return view('admin.products.colors.index'); })->name('product-colors.index');
        Route::get('product-colors/create', function () { return view('admin.products.colors.create'); })->name('product-colors.create');
        Route::get('product-colors/{id}/edit', function ($id) { return view('admin.products.colors.edit'); })->name('product-colors.edit');
        
        // Product Attributes
        Route::get('product-attributes', function () { return view('admin.products.attributes.index'); })->name('product-attributes.index');
        Route::get('product-attributes/create', function () { return view('admin.products.attributes.create'); })->name('product-attributes.create');
        Route::get('product-attributes/{id}/edit', function ($id) { return view('admin.products.attributes.edit'); })->name('product-attributes.edit');
        
        // Size Charts
        Route::get('size-charts', function () { return view('admin.products.size-charts.index'); })->name('size-charts.index');
        Route::get('size-charts/create', function () { return view('admin.products.size-charts.create'); })->name('size-charts.create');
        Route::get('size-charts/{id}/edit', function ($id) { return view('admin.products.size-charts.edit'); })->name('size-charts.edit');
        
        // Measurement Points
        Route::get('measurement-points', function () { return view('admin.products.measurement-points.index'); })->name('measurement-points.index');
        Route::get('measurement-points/create', function () { return view('admin.products.measurement-points.create'); })->name('measurement-points.create');
        Route::get('measurement-points/{id}/edit', function ($id) { return view('admin.products.measurement-points.edit'); })->name('measurement-points.edit');
        
        // Product Warranties
        Route::get('product-warranties', function () { return view('admin.products.warranties.index'); })->name('product-warranties.index');
        Route::get('product-warranties/create', function () { return view('admin.products.warranties.create'); })->name('product-warranties.create');
        Route::get('product-warranties/{id}/edit', function ($id) { return view('admin.products.warranties.edit'); })->name('product-warranties.edit');
        
        // Product Notes
        Route::get('product-notes', function () { return view('admin.products.notes.index'); })->name('product-notes.index');
        Route::get('product-notes/create', function () { return view('admin.products.notes.create'); })->name('product-notes.create');
        Route::get('product-notes/{id}/edit', function ($id) { return view('admin.products.notes.edit'); })->name('product-notes.edit');
        
        // === PRODUCT OPERATIONS ROUTES ===
        // Product Reviews
        Route::get('product-reviews', function () { return view('admin.products.reviews.index', ['reviews' => \App\Models\Review::with('user')->latest()->paginate(25)]); })->name('marketplace.reviews.index');
        Route::get('product-reviews/{id}', function ($id) { return view('admin.products.reviews.show'); })->name('marketplace.reviews.show');
        
        // Smart Bar
        Route::get('smart-bar', function () { return view('admin.products.smart-bar'); })->name('smart-bar');
        
        // Custom Labels
        Route::get('custom-labels', function () { return view('admin.products.custom-labels.index'); })->name('custom-labels.index');
        Route::get('custom-labels/create', function () { return view('admin.products.custom-labels.create'); })->name('custom-labels.create');
        Route::get('custom-labels/{id}/edit', function ($id) { return view('admin.products.custom-labels.edit'); })->name('custom-labels.edit');
        
        // Bulk Import
        Route::get('products/bulk-import', function () { return view('admin.products.bulk-import'); })->name('marketplace.products.bulk-import');
        Route::post('products/bulk-import-store', [App\Http\Controllers\Admin\AdminMarketplaceProductsController::class, 'storeBulkImport'])->name('marketplace.products.bulk-import-store');
        
        // Bulk Export
        Route::get('products/bulk-export', function () { return view('admin.products.bulk-export'); })->name('marketplace.products.bulk-export');
        
        // Inventory Management
        Route::get('products/inventory', function () { return view('admin.products.inventory.index'); })->name('marketplace.inventory.index');
        Route::patch('products/inventory/{id}', function ($id) { return view('admin.products.inventory.edit'); })->name('marketplace.inventory.update');
        
        // Destinations (Product Related)
        Route::get('destinations', function () { return view('admin.products.destinations.index', ['destinations' => \App\Models\ViatorDestination::orderBy('name')->paginate(25)]); })->name('destinations.index');
        Route::get('destinations/create', function () { return view('admin.products.destinations.create'); })->name('destinations.create');
        Route::get('destinations/{id}/edit', function ($id) { return view('admin.products.destinations.edit'); })->name('destinations.edit');
        
        // Tags for products
        Route::get('product-tags', function () { return view('admin.products.tags.index'); })->name('product-tags.index');
        Route::get('product-tags/create', function () { return view('admin.products.tags.create'); })->name('product-tags.create');
        Route::get('product-tags/{id}/edit', function ($id) { return view('admin.products.tags.edit'); })->name('product-tags.edit');
        
        // === POST/PUT/DELETE ROUTES FOR PRODUCT MANAGEMENT ===
        // Categories
        Route::post('product-categories', function () { return response()->json(['status' => 'success']); })->name('product-categories.store');
        Route::put('product-categories/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-categories.update');
        Route::delete('product-categories/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-categories.destroy');
        
        // Brands
        Route::post('product-brands', function () { return response()->json(['status' => 'success']); })->name('product-brands.store');
        Route::put('product-brands/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-brands.update');
        Route::delete('product-brands/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-brands.destroy');
        
        // Colors
        Route::post('product-colors', function () { return response()->json(['status' => 'success']); })->name('product-colors.store');
        Route::put('product-colors/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-colors.update');
        Route::delete('product-colors/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-colors.destroy');
        
        // Attributes
        Route::post('product-attributes', function () { return response()->json(['status' => 'success']); })->name('product-attributes.store');
        Route::put('product-attributes/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-attributes.update');
        Route::delete('product-attributes/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-attributes.destroy');
        
        // Size Charts
        Route::post('size-charts', function () { return response()->json(['status' => 'success']); })->name('size-charts.store');
        Route::put('size-charts/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('size-charts.update');
        Route::delete('size-charts/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('size-charts.destroy');
        
        // Measurement Points
        Route::post('measurement-points', function () { return response()->json(['status' => 'success']); })->name('measurement-points.store');
        Route::put('measurement-points/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('measurement-points.update');
        Route::delete('measurement-points/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('measurement-points.destroy');
        
        // Warranties
        Route::post('product-warranties', function () { return response()->json(['status' => 'success']); })->name('product-warranties.store');
        Route::put('product-warranties/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-warranties.update');
        Route::delete('product-warranties/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-warranties.destroy');
        
        // Notes
        Route::post('product-notes', function () { return response()->json(['status' => 'success']); })->name('product-notes.store');
        Route::put('product-notes/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-notes.update');
        Route::delete('product-notes/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-notes.destroy');
        
        // Custom Labels
        Route::post('custom-labels', function () { return response()->json(['status' => 'success']); })->name('custom-labels.store');
        Route::put('custom-labels/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('custom-labels.update');
        Route::delete('custom-labels/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('custom-labels.destroy');
        
        // Destinations
        Route::post('destinations', function () { return response()->json(['status' => 'success']); })->name('destinations.store');
        Route::put('destinations/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('destinations.update');
        Route::delete('destinations/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('destinations.destroy');
        
        // Tags
        Route::post('product-tags', function () { return response()->json(['status' => 'success']); })->name('product-tags.store');
        Route::put('product-tags/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-tags.update');
        Route::delete('product-tags/{id}', function ($id) { return response()->json(['status' => 'success']); })->name('product-tags.destroy');
    });

// Admin Service Management Routes
Route::middleware(['auth', 'admin'])->group(function () {
    // Hotels
    Route::get('/add-hotel', [App\Http\Controllers\AdminHotelController::class, 'create'])->name('add-hotel');
    Route::post('/add-hotel', [App\Http\Controllers\AdminHotelController::class, 'store'])->name('add-hotel.store');

    // Cars
    Route::get('/add-car', [App\Http\Controllers\AdminCarController::class, 'create'])->name('add-car');
    Route::post('/add-car', [App\Http\Controllers\AdminCarController::class, 'store'])->name('add-car.store');

    // Tours
    Route::get('/add-tour', [App\Http\Controllers\AdminTourController::class, 'create'])->name('add-tour');
    Route::post('/add-tour', [App\Http\Controllers\AdminTourController::class, 'store'])->name('add-tour.store');

    // Cruises
    Route::get('/add-cruise', [App\Http\Controllers\AdminCruiseController::class, 'create'])->name('add-cruise');
    Route::post('/add-cruise', [App\Http\Controllers\AdminCruiseController::class, 'store'])->name('add-cruise.store');

    // Flights
    Route::get('/add-flight', [App\Http\Controllers\AdminFlightController::class, 'create'])->name('add-flight');
    Route::post('/add-flight', [App\Http\Controllers\AdminFlightController::class, 'store'])->name('add-flight.store');

    // Admin Booking Management Routes
    Route::get('/admin-hotel-booking', [App\Http\Controllers\AdminHotelBookingController::class, 'index'])->name('admin-hotel-booking');
    Route::get('/admin-car-booking', [App\Http\Controllers\AdminCarBookingController::class, 'index'])->name('admin-car-booking');
    Route::get('/admin-cruise-booking', [App\Http\Controllers\AdminCruiseBookingController::class, 'index'])->name('admin-cruise-booking');
    Route::get('/admin-tour-booking', [App\Http\Controllers\AdminTourBookingController::class, 'index'])->name('admin-tour-booking');
    Route::get('/admin-tour-booking/{id}', [App\Http\Controllers\AdminTourBookingController::class, 'show'])->name('admin-tour-booking.show');
    Route::get('/admin-tour-booking/{id}/edit', [App\Http\Controllers\AdminTourBookingController::class, 'edit'])->name('admin-tour-booking.edit');
    Route::put('/admin-tour-booking/{id}', [App\Http\Controllers\AdminTourBookingController::class, 'update'])->name('admin-tour-booking.update');
    Route::post('/admin-tour-booking/{id}/confirm', [App\Http\Controllers\AdminTourBookingController::class, 'confirm'])->name('admin-tour-booking.confirm');
    Route::post('/admin-tour-booking/{id}/cancel', [App\Http\Controllers\AdminTourBookingController::class, 'cancel'])->name('admin-tour-booking.cancel');
    Route::get('/admin-tour-booking/{id}/invoice', [App\Http\Controllers\AdminTourBookingController::class, 'invoice'])->name('admin-tour-booking.invoice');
    
    // Invoice routes for other booking types
    Route::get('/admin-hotel-booking/{id}/invoice', [App\Http\Controllers\AdminHotelBookingController::class, 'invoice'])->name('admin-hotel-booking.invoice');
    Route::get('/admin-car-booking/{id}/invoice', [App\Http\Controllers\AdminCarBookingController::class, 'invoice'])->name('admin-car-booking.invoice');
    Route::get('/admin-cruise-booking/{id}/invoice', [App\Http\Controllers\AdminCruiseBookingController::class, 'invoice'])->name('admin-cruise-booking.invoice');
    Route::get('/admin-bus-booking/{id}/invoice', [App\Http\Controllers\AdminBusBookingController::class, 'invoice'])->name('admin-bus-booking.invoice');
    
    Route::get('/admin-flight-booking', function () {
        return view('admin-flight-booking');
    })->name('admin-flight-booking');
    Route::get('/admin-bus-booking', [App\Http\Controllers\AdminBusBookingController::class, 'index'])->name('admin-bus-booking');

    // Website Settings Routes
    Route::get('/admin/website-settings', [App\Http\Controllers\WebsiteSettingsController::class, 'index'])->name('admin.website-settings');
    Route::post('/admin/website-settings/slider-content', [App\Http\Controllers\WebsiteSettingsController::class, 'updateSliderContent'])->name('admin.website-settings.slider-content.update');
Route::post('/admin/website-settings/flight-pricing', [App\Http\Controllers\WebsiteSettingsController::class, 'updateFlightPricing'])->name('admin.website-settings.flight-pricing.update');
    Route::post('/admin/website-settings/sliders/{page}', [App\Http\Controllers\WebsiteSettingsController::class, 'updateSliders'])->name('admin.website-settings.sliders.update');
    Route::delete('/admin/website-settings/sliders/{page}/{index}', [App\Http\Controllers\WebsiteSettingsController::class, 'deleteSlider'])->name('admin.website-settings.sliders.delete');
    Route::post('/admin/website-settings/backgrounds', [App\Http\Controllers\WebsiteSettingsController::class, 'updateBackgrounds'])->name('admin.website-settings.backgrounds.update');
    Route::delete('/admin/website-settings/backgrounds/{backgroundKey}', [App\Http\Controllers\WebsiteSettingsController::class, 'deleteBackground'])->name('admin.website-settings.backgrounds.delete');
    Route::post('/admin/website-settings/theme', [App\Http\Controllers\WebsiteSettingsController::class, 'updateTheme'])->name('admin.website-settings.theme.update');
    Route::post('/admin/website-settings/homepage-theme', [App\Http\Controllers\WebsiteSettingsController::class, 'updateHomepageTheme'])->name('admin.website-settings.homepage-theme.update');
    Route::post('/admin/website-settings/montego-hero', [App\Http\Controllers\WebsiteSettingsController::class, 'updateMontegoHero'])->name('admin.website-settings.montego-hero.update');
    Route::delete('/admin/website-settings/montego-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'deleteMontegoHeroImage'])->name('admin.website-settings.montego-hero-image.delete');

    // Flight Grid Hero Image Routes
    Route::post('/admin/website-settings/flight-grid-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'updateFlightGridHeroImage'])->name('admin.website-settings.flight-grid-hero-image.update');
    Route::delete('/admin/website-settings/flight-grid-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'deleteFlightGridHeroImage'])->name('admin.website-settings.flight-grid-hero-image.delete');

    // Flight List Hero Image Routes
    Route::post('/admin/website-settings/flight-list-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'updateFlightListHeroImage'])->name('admin.website-settings.flight-list-hero-image.update');
    Route::delete('/admin/website-settings/flight-list-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'deleteFlightListHeroImage'])->name('admin.website-settings.flight-list-hero-image.delete');

    // Hotels Hero Image Routes
    Route::post('/admin/website-settings/hotels-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'updateHotelsHeroImage'])->name('admin.website-settings.hotels-hero-image.update');
    Route::delete('/admin/website-settings/hotels-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'deleteHotelsHeroImage'])->name('admin.website-settings.hotels-hero-image.delete');

    // Car Grid Hero Image Routes
    Route::post('/admin/website-settings/car-grid-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'updateCarGridHeroImage'])->name('admin.website-settings.car-grid-hero-image.update');
    Route::delete('/admin/website-settings/car-grid-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'deleteCarGridHeroImage'])->name('admin.website-settings.car-grid-hero-image.delete');

    // Car List Hero Image Routes
    Route::post('/admin/website-settings/car-list-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'updateCarListHeroImage'])->name('admin.website-settings.car-list-hero-image.update');
    Route::delete('/admin/website-settings/car-list-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'deleteCarListHeroImage'])->name('admin.website-settings.car-list-hero-image.delete');

    // Tour Grid Hero Image Routes
    Route::post('/admin/website-settings/tour-grid-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'updateTourGridHeroImage'])->name('admin.website-settings.tour-grid-hero-image.update');
    Route::delete('/admin/website-settings/tour-grid-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'deleteTourGridHeroImage'])->name('admin.website-settings.tour-grid-hero-image.delete');

    // Tour List Hero Image Routes
    Route::post('/admin/website-settings/tour-list-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'updateTourListHeroImage'])->name('admin.website-settings.tour-list-hero-image.update');
    Route::delete('/admin/website-settings/tour-list-hero-image', [App\Http\Controllers\WebsiteSettingsController::class, 'deleteTourListHeroImage'])->name('admin.website-settings.tour-list-hero-image.delete');

    // Partners (Airline Logos) Management Routes
    Route::get('/admin/partners', [App\Http\Controllers\AdminPartnersController::class, 'index'])->name('admin.partners.index');
    Route::get('/admin/partners/create', [App\Http\Controllers\AdminPartnersController::class, 'create'])->name('admin.partners.create');
    Route::post('/admin/partners', [App\Http\Controllers\AdminPartnersController::class, 'store'])->name('admin.partners.store');
    Route::get('/admin/partners/{partner}/edit', [App\Http\Controllers\AdminPartnersController::class, 'edit'])->name('admin.partners.edit');
    Route::put('/admin/partners/{partner}', [App\Http\Controllers\AdminPartnersController::class, 'update'])->name('admin.partners.update');
    Route::delete('/admin/partners/{partner}', [App\Http\Controllers\AdminPartnersController::class, 'destroy'])->name('admin.partners.destroy');
    Route::post('/admin/partners/update-order', [App\Http\Controllers\AdminPartnersController::class, 'updateOrder'])->name('admin.partners.update-order');
    Route::post('/admin/partners/{partner}/toggle-status', [App\Http\Controllers\AdminPartnersController::class, 'toggleStatus'])->name('admin.partners.toggle-status');

    // Marketing Banners Routes
    Route::get('/admin/marketing-banners', [App\Http\Controllers\AdminMarketingBannerController::class, 'index'])->name('admin.marketing-banners.index');
    Route::get('/admin/marketing-banners/create', [App\Http\Controllers\AdminMarketingBannerController::class, 'create'])->name('admin.marketing-banners.create');
    Route::post('/admin/marketing-banners', [App\Http\Controllers\AdminMarketingBannerController::class, 'store'])->name('admin.marketing-banners.store');
    Route::get('/admin/marketing-banners/{marketingBanner}/edit', [App\Http\Controllers\AdminMarketingBannerController::class, 'edit'])->name('admin.marketing-banners.edit');
    Route::put('/admin/marketing-banners/{marketingBanner}', [App\Http\Controllers\AdminMarketingBannerController::class, 'update'])->name('admin.marketing-banners.update');
    Route::delete('/admin/marketing-banners/{marketingBanner}', [App\Http\Controllers\AdminMarketingBannerController::class, 'destroy'])->name('admin.marketing-banners.destroy');
    Route::post('/admin/marketing-banners/{marketingBanner}/toggle-status', [App\Http\Controllers\AdminMarketingBannerController::class, 'toggleStatus'])->name('admin.marketing-banners.toggle-status');
    Route::post('/admin/marketing-banners/{marketingBanner}/delete-image', [App\Http\Controllers\AdminMarketingBannerController::class, 'deleteImage'])->name('admin.marketing-banners.delete-image');

    // eSIM Destinations Routes
    Route::get('/admin/esim-destinations', [App\Http\Controllers\AdminEsimDestinationController::class, 'index'])->name('admin.esim-destinations.index');
    Route::get('/admin/esim-destinations/create', [App\Http\Controllers\AdminEsimDestinationController::class, 'create'])->name('admin.esim-destinations.create');
    Route::post('/admin/esim-destinations', [App\Http\Controllers\AdminEsimDestinationController::class, 'store'])->name('admin.esim-destinations.store');
    Route::get('/admin/esim-destinations/{esimDestination}/edit', [App\Http\Controllers\AdminEsimDestinationController::class, 'edit'])->name('admin.esim-destinations.edit');
    Route::put('/admin/esim-destinations/{esimDestination}', [App\Http\Controllers\AdminEsimDestinationController::class, 'update'])->name('admin.esim-destinations.update');
    Route::delete('/admin/esim-destinations/{esimDestination}', [App\Http\Controllers\AdminEsimDestinationController::class, 'destroy'])->name('admin.esim-destinations.destroy');
    Route::post('/admin/esim-destinations/{esimDestination}/toggle-status', [App\Http\Controllers\AdminEsimDestinationController::class, 'toggleStatus'])->name('admin.esim-destinations.toggle-status');
    Route::post('/admin/esim-destinations/quick-add', [App\Http\Controllers\AdminEsimDestinationController::class, 'quickAdd'])->name('admin.esim-destinations.quick-add');

    // Section Settings Routes
    Route::get('/admin/section-settings', [App\Http\Controllers\Admin\SectionSettingsController::class, 'index'])->name('admin.section-settings.index');
    Route::post('/admin/section-settings/update', [App\Http\Controllers\Admin\SectionSettingsController::class, 'update'])->name('admin.section-settings.update');
    Route::post('/admin/section-settings/delete', [App\Http\Controllers\Admin\SectionSettingsController::class, 'delete'])->name('admin.section-settings.delete');
    Route::post('/admin/section-settings/get-settings', [App\Http\Controllers\Admin\SectionSettingsController::class, 'getSettings'])->name('admin.section-settings.get-settings');
    Route::post('/admin/section-settings/reset', [App\Http\Controllers\Admin\SectionSettingsController::class, 'resetDefaults'])->name('admin.section-settings.reset');



Route::get('/marketplace', [App\Http\Controllers\MarketplaceController::class, 'index'])->name('marketplace');
Route::get('/marketplace/cart', [App\Http\Controllers\MarketplaceController::class, 'cart'])->name('marketplace.cart');
Route::get('/marketplace/checkout', [App\Http\Controllers\MarketplaceController::class, 'checkout'])->name('marketplace.checkout');
Route::get('/marketplace/product/{slug}', [App\Http\Controllers\MarketplaceController::class, 'show'])->name('marketplace.product.show');

Route::get('/marketplace/product', function () {
    return redirect()->route('marketplace');
})->name('marketplace.product');

Route::get('/become-an-expert', [App\Http\Controllers\BecomeAnExpertController::class, 'show'])->name('become-an-expert');
Route::post('/become-an-expert', [App\Http\Controllers\BecomeAnExpertController::class, 'store'])->name('become-an-expert.store');

Route::get('/car-booking', function () {
    return redirect()->route('car-grid');
})->name('car-booking.view');

Route::get('/customer-car-booking', [App\Http\Controllers\UserBookingController::class, 'cars'])->middleware('auth')->name('customer-car-booking');

Route::get('/customer-cruise-booking', [App\Http\Controllers\UserBookingController::class, 'cruises'])->middleware('auth')->name('customer-cruise-booking');

Route::get('/customer-hotel-booking', [App\Http\Controllers\UserBookingController::class, 'hotels'])->middleware('auth')->name('customer-hotel-booking');

Route::get('/customer-tour-booking', [App\Http\Controllers\UserBookingController::class, 'tours'])->middleware('auth')->name('customer-tour-booking');

Route::get('/edit-car', function () {
    return view('edit-car');
})->name('edit-car');

Route::get('/edit-cruise', function () {
    return view('edit-cruise');
})->name('edit-cruise');

Route::get('/edit-flight', function () {
    return view('edit-flight');
})->name('edit-flight');

Route::get('/edit-hotel', function () {
    return view('edit-hotel');
})->name('edit-hotel');

Route::get('/edit-tour', function () {
    return view('edit-tour');
})->name('edit-tour');

Route::get('/flight-booking/{provider}/{flightId}', [App\Http\Controllers\FlightController::class, 'booking'])->name('flight-booking');
Route::get('/flight-seat-selection/{provider}/{flightId}', [App\Http\Controllers\FlightController::class, 'seatSelection'])->name('flight-seat-selection');
Route::post('/flight-seat-selection/save', [App\Http\Controllers\FlightController::class, 'saveSeatSelection'])->name('flight-seat-selection.save');

Route::get('/hotel-booking', function () {
    return redirect()->route('hotel-grid');
})->name('hotel-booking.view');

Route::get('/preferences-settings', function () {
    return view('preferences-settings');
})->name('preferences-settings');

// Redirect old cruise-booking to proper route
Route::get('/cruise-booking', function () {
    return redirect()->route('cruise-listing');
})->name('cruise-booking-redirect');

Route::get('/integration-settings', [App\Http\Controllers\UserController::class, 'integrationSettings'])->middleware('auth')->name('integration-settings');
Route::post('/integration-settings', [App\Http\Controllers\UserController::class, 'updateIntegrationSettings'])->middleware('auth')->name('integration-settings.update');

Route::get('/notification', [App\Http\Controllers\UserController::class, 'notifications'])->middleware('auth')->name('notification');

Route::get('/add-bus', function () {
    return view('add-bus');
})->name('add-bus');

Route::get('/edit-bus', function () {
    return view('edit-bus');
})->name('edit-bus');

// Fallback bus booking view (renamed to avoid conflict)
Route::get('/bus-booking-view', function () {
    return view('bus-booking');
})->name('bus-booking-view');

Route::get('/bus-details', function () {
    return view('bus-details');
})->name('bus-details');

Route::get('/bus-booking-confirmation', function () {
    return view('bus-booking-confirmation');
})->name('bus-booking-confirmation');

// Note: bus-list route defined earlier with BusBookingController

Route::get('/bus-left-sidebar', function () {
    return view('bus-left-sidebar');
})->name('bus-left-sidebar');

Route::get('/bus-right-sidebar', function () {
    return view('bus-right-sidebar');
})->name('bus-right-sidebar');

Route::get('/customer-bus-booking', [App\Http\Controllers\UserBookingController::class, 'buses'])->middleware('auth')->name('customer-bus-booking');

// Review routes
Route::middleware('auth')->group(function () {
    Route::post('/reviews', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews', [App\Http\Controllers\ReviewController::class, 'getReviews'])->name('reviews.get');
    Route::put('/reviews/{review}', [App\Http\Controllers\ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [App\Http\Controllers\ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::post('/reviews/{review}/helpful', [App\Http\Controllers\ReviewController::class, 'markHelpful'])->name('reviews.helpful');
});
}); // Close Admin Service Management Routes

// Deals routes (public)
// NOTE: /deals/search and /deals/create must be declared BEFORE the {id}
// wildcard, otherwise they are swallowed by the show route.
Route::get('/deals', [App\Http\Controllers\DealController::class, 'index'])->name('deals.index');
Route::get('/deals/search', [App\Http\Controllers\DealController::class, 'search'])->name('deals.search');
Route::get('/deals/{id}', [App\Http\Controllers\DealController::class, 'show'])
    ->whereNumber('id')
    ->name('deals.show');

// Deal management (admin only)
Route::middleware(['auth', 'admin'])->prefix('admin/deals')->name('admin.deals.')->group(function () {
    Route::get('/', [App\Http\Controllers\DealController::class, 'manage'])->name('index');
    Route::get('/create', [App\Http\Controllers\DealController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\DealController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [App\Http\Controllers\DealController::class, 'edit'])
        ->whereNumber('id')->name('edit');
    Route::put('/{id}', [App\Http\Controllers\DealController::class, 'update'])
        ->whereNumber('id')->name('update');
    Route::delete('/{id}', [App\Http\Controllers\DealController::class, 'destroy'])
        ->whereNumber('id')->name('destroy');
});

Route::get('/support-fixes', function () {
    return view('support-fixes');
})->name('support-fixes');

// Test deals section
Route::get('/test-deals', function () {
    return view('test-deals');
})->name('test-deals');

// AJAX Login route (needs session middleware, so it's in web routes)
Route::post('/ajax/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'ajaxLogin'])->name('ajax.login');

require __DIR__.'/auth.php';

// =================================================================
// AIZ route-name aliases (outside ALL named route groups)
// =================================================================
Route::middleware(['auth', 'admin'])->group(function () {
    // Short-name aliases for AIZ blade views (outside all named groups so no prefix is added)
    // NOTE: do NOT re-register routes that already exist inside the marketplace. group
    // (products.store, products.store_as_draft, products.sku_combination, etc.) because
    // registering them here would overwrite the admin.marketplace.* name that other views need.
    Route::get('/admin/products',                             [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.all');
    Route::get('/admin/products/admin',                       [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('products.admin');
    Route::get('/admin/notes/create',                         [App\Http\Controllers\Admin\ProductController::class, 'createNote'])->name('note.create');
    Route::post('/admin/get-notes',                           [App\Http\Controllers\Admin\ProductController::class, 'getNotes'])->name('get_notes');
    Route::post('/admin/get-selected-products',               [App\Http\Controllers\Admin\ProductController::class, 'getSelectedProducts'])->name('get-selected-products');
    Route::post('/admin/product-search',                      [App\Http\Controllers\Admin\ProductController::class, 'productSearch'])->name('product.search');
    Route::post('/admin/products-search',                     [App\Http\Controllers\Admin\ProductController::class, 'productsSearch'])->name('products.search');
    Route::post('/admin/products/add-more-choice-option',     [App\Http\Controllers\Admin\ProductController::class, 'addMoreChoiceOption'])->name('products.add-more-choice-option');
    Route::post('/admin/products/check-refundable-category',  [App\Http\Controllers\Admin\ProductController::class, 'checkRefundableCategory'])->name('admin.products.check_refundable_category');
    
    // Shipping configuration route alias (needed by product create/edit views)
    Route::get('/admin/shipping-method', function() { return back(); })->name('shipping_configuration.shipping_method');
    
    // Activation route alias (needed by product create/edit views)
    Route::get('/admin/activation', function() { return back(); })->name('activation.index');
    
    // Product SKU combination route alias (needed by product create/edit views)
    Route::post('/admin/products/sku-combination', [App\Http\Controllers\Admin\ProductController::class, 'skuCombination'])->name('products.sku_combination');
    Route::post('/admin/products/sku-combination-edit', [App\Http\Controllers\Admin\ProductController::class, 'skuCombinationEdit'])->name('products.sku_combination_edit');
    Route::post('/admin/products/add-more-choice-option', [App\Http\Controllers\Admin\ProductController::class, 'addMoreChoiceOption'])->name('products.add-more-choice-option');
    Route::post('/admin/products/duplicate/{id}', [App\Http\Controllers\Admin\ProductController::class, 'duplicate'])->name('products.duplicate');
    Route::post('/admin/products/store-as-draft', [App\Http\Controllers\Admin\ProductController::class, 'storeAsDraft'])->name('products.store_as_draft');
    Route::post('/admin/products/generate-with-ai', [App\Http\Controllers\Admin\ProductController::class, 'generateWithAI'])->name('products.generate-with-ai');
});



// =================================================================
// EVENT TICKETING MODULE
// =================================================================

// Public event pages
Route::get('/events', [App\Http\Controllers\EventController::class, 'index'])->name('events.index');
Route::get('/events/{event:slug}', [App\Http\Controllers\EventController::class, 'show'])->name('events.show');

// Public ticket scan page (QR code target — no auth required, ref is unguessable)
Route::get('/ticket/{ref}', [App\Http\Controllers\EventBookingController::class, 'publicTicket'])->name('events.ticket.public');
Route::get('/ticket/{ref}/download', [App\Http\Controllers\EventBookingController::class, 'publicDownload'])->name('events.ticket.public.download');

// ── Awards: nominations + paid voting ─────────────────────────────
// One place for every awards event: linked from the main navigation.
Route::get('/awards', [App\Http\Controllers\AwardController::class, 'hub'])->name('awards.hub');

// Categories hang off an event, so a gala is just an event with awards.
Route::prefix('events/{event:slug}/awards')->name('awards.')->group(function () {
    Route::get('/', [App\Http\Controllers\AwardController::class, 'index'])->name('index');

    // Nomination flow
    Route::get('/{category}/nominate', [App\Http\Controllers\AwardController::class, 'createNomination'])->name('nominate');
    Route::post('/{category}/nominate', [App\Http\Controllers\AwardController::class, 'storeNomination'])
        ->middleware('throttle:10,1')
        ->name('nominate.store');

    // Vote checkout: choose votes, then pay.
    Route::get('/{category}/vote/{nominee}', [App\Http\Controllers\AwardVoteController::class, 'create'])
        ->name('vote.create');

    // Category ballot
    Route::get('/{category}', [App\Http\Controllers\AwardController::class, 'show'])->name('category');
    Route::post('/{category}/vote', [App\Http\Controllers\AwardVoteController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('vote.store');
});

// Award payment status + callbacks (refs are unguessable, no auth needed)
Route::get('/awards/payment/{ref}', [App\Http\Controllers\AwardVoteController::class, 'pending'])->name('awards.payment.pending');
Route::get('/awards/payment/{ref}/status', [App\Http\Controllers\AwardVoteController::class, 'status'])->name('awards.payment.status');
Route::get('/awards/payment/card/success/{ref}', [App\Http\Controllers\AwardVoteController::class, 'cardSuccess'])->name('awards.payment.card.success');
Route::get('/awards/payment/card/cancel/{ref}', [App\Http\Controllers\AwardVoteController::class, 'cardCancel'])->name('awards.payment.card.cancel');

Route::post('/payments/awards/mpesa/callback', [App\Http\Controllers\AwardVoteController::class, 'mpesaCallback'])
    ->name('awards.payment.mpesa.callback')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

// Checkout (guest + auth)
Route::get('/events/{event:slug}/checkout', [App\Http\Controllers\EventBookingController::class, 'checkout'])->name('events.checkout');
Route::post('/events/{event:slug}/checkout', [App\Http\Controllers\EventBookingController::class, 'store'])->name('events.checkout.store');

// Booking status pages
Route::get('/events/booking/{ref}/pending', [App\Http\Controllers\EventBookingController::class, 'pending'])->name('events.booking.pending');
Route::get('/events/booking/{ref}/status', [App\Http\Controllers\EventBookingController::class, 'status'])->name('events.booking.status');
Route::get('/events/booking/{ref}/confirmation', [App\Http\Controllers\EventBookingController::class, 'confirmation'])->name('events.booking.confirmation');

// My tickets (auth required)
Route::middleware('auth')->group(function () {
    Route::get('/my-tickets', [App\Http\Controllers\EventBookingController::class, 'myTickets'])->name('events.my-tickets');
    Route::get('/my-tickets/{ref}/download', [App\Http\Controllers\EventBookingController::class, 'downloadTicket'])->name('events.ticket.download');
    Route::post('/my-tickets/{ref}/transfer', [App\Http\Controllers\EventBookingController::class, 'transferTicket'])->name('events.ticket.transfer');
});

// Payment callbacks (no CSRF — external webhooks)
Route::post('/payments/events/mpesa/callback', [App\Http\Controllers\EventPaymentController::class, 'mpesaCallback'])
    ->name('events.payment.mpesa.callback')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

Route::post('/payments/events/jenga/callback', [App\Http\Controllers\EventPaymentController::class, 'jengaCallback'])
    ->name('events.payment.jenga.callback')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

Route::post('/payments/events/card/callback', [App\Http\Controllers\EventPaymentController::class, 'cardCallback'])
    ->name('events.payment.card.callback')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

Route::match(['get', 'post'], '/payments/events/pesapal/callback', [App\Http\Controllers\EventPaymentController::class, 'pesapalCallback'])
    ->name('events.payment.pesapal.callback')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

// Admin event management
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.events.')->group(function () {
    Route::get('/events', [App\Http\Controllers\Admin\AdminEventController::class, 'index'])->name('index');
    Route::get('/events/create', [App\Http\Controllers\Admin\AdminEventController::class, 'create'])->name('create');
    Route::post('/events', [App\Http\Controllers\Admin\AdminEventController::class, 'store'])->name('store');
    Route::get('/events/{event}/edit', [App\Http\Controllers\Admin\AdminEventController::class, 'edit'])->name('edit');
    Route::put('/events/{event}', [App\Http\Controllers\Admin\AdminEventController::class, 'update'])->name('update');
    Route::delete('/events/{event}', [App\Http\Controllers\Admin\AdminEventController::class, 'destroy'])->name('destroy');

    // Ticket tiers
    Route::get('/events/{event}/tiers', [App\Http\Controllers\Admin\AdminEventController::class, 'tiers'])->name('tiers');
    Route::post('/events/{event}/tiers', [App\Http\Controllers\Admin\AdminEventController::class, 'storeTier'])->name('tiers.store');
    Route::put('/events/{event}/tiers/{tier}', [App\Http\Controllers\Admin\AdminEventController::class, 'updateTier'])->name('tiers.update');
    Route::delete('/events/{event}/tiers/{tier}', [App\Http\Controllers\Admin\AdminEventController::class, 'destroyTier'])->name('tiers.destroy');

    // Bookings
    Route::get('/event-bookings', [App\Http\Controllers\Admin\AdminEventController::class, 'bookings'])->name('bookings');
    Route::get('/event-bookings/export', [App\Http\Controllers\Admin\AdminEventController::class, 'exportBookings'])->name('bookings.export');
    Route::post('/event-bookings/{booking}/refund', [App\Http\Controllers\Admin\AdminEventController::class, 'refundBooking'])->name('bookings.refund');
    Route::post('/event-bookings/{booking}/confirm', [App\Http\Controllers\Admin\AdminEventController::class, 'confirmBooking'])->name('bookings.confirm');
 Route::get('/event-bookings/{booking}/ticket', [App\Http\Controllers\Admin\AdminEventController::class, 'viewTicket'])->name('bookings.ticket');
    Route::get('/event-bookings/{booking}/download', [App\Http\Controllers\Admin\AdminEventController::class, 'downloadTicket'])->name('bookings.ticket.download');
    Route::post('/event-bookings/{booking}/resend', [App\Http\Controllers\Admin\AdminEventController::class, 'resendTicket'])->name('bookings.resend');

    // Revenue & check-in
    Route::get('/events-revenue', [App\Http\Controllers\Admin\AdminEventController::class, 'revenue'])->name('revenue');
    Route::get('/event-checkin', [App\Http\Controllers\Admin\AdminEventController::class, 'checkin'])->name('checkin');
    Route::post('/event-checkin', [App\Http\Controllers\Admin\AdminEventController::class, 'processCheckin'])
        ->name('checkin.process')
        ->middleware('throttle:120,1'); // 120 scans/min per IP — enough for a busy gate, blocks brute-force

    // Gate link management
    Route::post('/events/{event}/gate-links', [App\Http\Controllers\Admin\AdminEventController::class, 'generateGateLink'])->name('gate-links.generate');
    Route::get('/events/{event}/gate-links', [App\Http\Controllers\Admin\AdminEventController::class, 'gateLinks'])->name('gate-links.index');
    Route::patch('/gate-links/{gateLink}/revoke', [App\Http\Controllers\Admin\AdminEventController::class, 'revokeGateLink'])->name('gate-links.revoke');

    // Generic tickets
    Route::get('/events/{event}/generic-tickets', [App\Http\Controllers\Admin\AdminGenericTicketController::class, 'index'])->name('generic-tickets.index');
    Route::get('/events/{event}/generic-tickets/create', [App\Http\Controllers\Admin\AdminGenericTicketController::class, 'create'])->name('generic-tickets.create');
    Route::post('/events/{event}/generic-tickets', [App\Http\Controllers\Admin\AdminGenericTicketController::class, 'store'])->name('generic-tickets.store');
    Route::get('/events/{event}/generic-tickets/{ticket}', [App\Http\Controllers\Admin\AdminGenericTicketController::class, 'show'])->name('generic-tickets.show');
    Route::get('/events/{event}/generic-tickets/{ticket}/edit', [App\Http\Controllers\Admin\AdminGenericTicketController::class, 'edit'])->name('generic-tickets.edit');
    Route::put('/events/{event}/generic-tickets/{ticket}', [App\Http\Controllers\Admin\AdminGenericTicketController::class, 'update'])->name('generic-tickets.update');
    Route::post('/events/{event}/generic-tickets/{ticket}/deactivate', [App\Http\Controllers\Admin\AdminGenericTicketController::class, 'deactivate'])->name('generic-tickets.deactivate');
    Route::delete('/events/{event}/generic-tickets/{ticket}', [App\Http\Controllers\Admin\AdminGenericTicketController::class, 'destroy'])->name('generic-tickets.destroy');
    Route::get('/events/{event}/generic-tickets/{ticket}/pdf', [App\Http\Controllers\Admin\AdminGenericTicketController::class, 'downloadPdf'])->name('generic-tickets.downloadPdf');
    Route::get('/events/{event}/generic-tickets/{ticket}/pdf-multi', [App\Http\Controllers\Admin\AdminGenericTicketController::class, 'downloadMultiPdf'])->name('generic-tickets.downloadMultiPdf');
    Route::get('/events/{event}/generic-tickets/export', [App\Http\Controllers\Admin\AdminGenericTicketController::class, 'export'])->name('generic-tickets.export');
});

// Awards management
Route::middleware(['auth', 'admin'])->prefix('admin/awards')->name('admin.awards.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\AdminAwardController::class, 'index'])->name('index');

    Route::post('/categories', [App\Http\Controllers\Admin\AdminAwardController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category:id}', [App\Http\Controllers\Admin\AdminAwardController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category:id}', [App\Http\Controllers\Admin\AdminAwardController::class, 'destroy'])->name('categories.destroy');

    Route::get('/categories/{category:id}/nominees', [App\Http\Controllers\Admin\AdminAwardController::class, 'nominees'])->name('nominees');
    Route::post('/categories/{category:id}/nominees', [App\Http\Controllers\Admin\AdminAwardController::class, 'storeNominee'])->name('nominees.store');
    Route::get('/categories/{category:id}/export', [App\Http\Controllers\Admin\AdminAwardController::class, 'exportVotes'])->name('votes.export');
    Route::post('/categories/{category:id}/packages', [App\Http\Controllers\Admin\AdminAwardController::class, 'storePackage'])->name('packages.store');

    Route::post('/votes/{vote:id}/flag', [App\Http\Controllers\Admin\AdminAwardController::class, 'flagVote'])->name('votes.flag');

    Route::post('/nominees/{nominee:id}/approve', [App\Http\Controllers\Admin\AdminAwardController::class, 'approve'])->name('nominees.approve');
    Route::post('/nominees/{nominee:id}/reject', [App\Http\Controllers\Admin\AdminAwardController::class, 'reject'])->name('nominees.reject');
    Route::delete('/nominees/{nominee:id}', [App\Http\Controllers\Admin\AdminAwardController::class, 'destroyNominee'])->name('nominees.destroy');

    Route::delete('/packages/{package:id}', [App\Http\Controllers\Admin\AdminAwardController::class, 'destroyPackage'])->name('packages.destroy');
});

// ── Public gate check-in (signed URL, no login required) ──────────────────
// The 'signed' middleware verifies the HMAC + expiry baked into the URL.
// 'gate.notrevoked' checks the token hasn't been manually revoked by admin.
Route::middleware(['signed', 'gate.notrevoked'])->group(function () {
    Route::get('/gate/{event:slug}', [App\Http\Controllers\GateCheckInController::class, 'show'])
        ->name('gate.checkin');

    Route::post('/gate/{event:slug}/scan', [App\Http\Controllers\GateCheckInController::class, 'scan'])
        ->name('gate.checkin.scan')
        ->middleware('throttle:120,1');
});
