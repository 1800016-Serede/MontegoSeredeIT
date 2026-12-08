<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Home/Destination API routes
Route::get('/destinations/featured', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getFeaturedDestinations());
})->name('api.destinations.featured');

Route::get('/destinations/fresh', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getFreshDestinations());
})->name('api.destinations.fresh');

Route::get('/destinations/api', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getApiDestinations());
})->name('api.destinations.api');

// Deal image API (async image fetching for deals carousel)
Route::get('/deals/{id}/image', function($id) {
    $deal = \App\Models\Deal::find($id);
    if (!$deal) {
        return response()->json(['error' => 'Deal not found'], 404);
    }
    
    $dealsService = app(\App\Services\DealsService::class);
    $imageUrl = $dealsService->fetchImageForDeal($deal);
    
    return response()->json([
        'id' => $deal->id,
        'image' => $imageUrl ?? "https://source.unsplash.com/800x600/?{$deal->destination},travel",
    ]);
})->name('api.deals.image');

// Flight related API routes
Route::get('/airports/search', [App\Http\Controllers\FlightController::class, 'searchAirports'])->name('api.airports.search');
Route::get('/airports/nearest', [App\Http\Controllers\FlightController::class, 'nearestAirport'])->name('api.airports.nearest');
Route::get('/flights/cheapest-dates', [App\Http\Controllers\FlightController::class, 'getCheapestDates'])->name('api.flights.cheapest-dates');
Route::post('/flights/verify-price', [App\Http\Controllers\FlightController::class, 'verifyFlightPrice'])->name('api.flights.verify-price');
Route::get('/flight-calendar', [App\Http\Controllers\FlightCalendarController::class, 'getMonthlyFares'])->name('api.flights.calendar');

// Car rental API routes
Route::get('/cars/locations/search', [App\Http\Controllers\CarRentalController::class, 'searchLocations'])->name('api.cars.locations.search');
Route::get('/cars/locations/autosuggest', [App\Http\Controllers\CarRentalController::class, 'autosuggestLocations'])->name('api.cars.locations.autosuggest');

// Hotel API routes
Route::get('/hotels/locations/autosuggest', [App\Http\Controllers\HotelBookingController::class, 'autosuggestLocations'])->name('api.hotels.locations.autosuggest');
Route::get('/cities', [App\Http\Controllers\HotelBookingController::class, 'getCitySuggestions'])->name('api.cities.suggestions');

// Additional car API routes
Route::get('/cars/locations/autosuggest', [App\Http\Controllers\AmadeusCarBookingController::class, 'autosuggestLocations'])->name('api.cars.locations.autosuggest.amadeus');

// Tour routes
Route::get('/tours/destinations/autosuggest', [App\Http\Controllers\TourBookingController::class, 'autosuggestDestinations'])->name('api.tours.destinations.autosuggest');

// Cruise routes
Route::get('/cruises/ports/autosuggest', [App\Http\Controllers\CruiseBookingController::class, 'autosuggestPorts'])->name('api.cruises.ports.autosuggest');

// Bus routes
Route::get('/bus/cities/autosuggest', [App\Http\Controllers\BusBookingController::class, 'autosuggestCities'])->name('api.bus.cities.autosuggest');

// Hotel geolocation routes - for dynamic destination suggestions based on user location
Route::get('/hotels/destinations/popular', [App\Http\Controllers\HotelBookingController::class, 'getPopularDestinationsApi'])->name('api.hotels.popular-destinations');
Route::get('/hotels/destinations/inspiration', [App\Http\Controllers\HotelBookingController::class, 'getInspirationDestinationsApi'])->name('api.hotels.inspiration-destinations');
Route::get('/user/location', [App\Http\Controllers\HotelBookingController::class, 'getUserLocation'])->name('api.user.location');

// Promotion routes
Route::post('/promotions/claim', [App\Http\Controllers\HotelBookingController::class, 'claimPromotion'])->name('api.promotions.claim');
Route::get('/promotions/user', [App\Http\Controllers\HotelBookingController::class, 'getUserPromotions'])->name('api.promotions.user');
Route::post('/promotions/validate', [App\Http\Controllers\HotelBookingController::class, 'validatePromoCode'])->name('api.promotions.validate');

// AJAX Login route - MOVED TO web.php (needs session middleware)
// Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'ajaxLogin'])->name('api.login');

// Agent Subscription M-Pesa Callbacks (no auth needed - called by Safaricom)
Route::post('/agent/subscription/mpesa-callback', [App\Http\Controllers\AgentSubscriptionController::class, 'mpesaCallback'])->name('api.agent.subscription.mpesa-callback');
Route::post('/agent/wallet/mpesa-callback', [App\Http\Controllers\AgentSubscriptionController::class, 'walletMpesaCallback'])->name('api.agent.wallet.mpesa-callback');

// Homepage trending data endpoints (lazy loaded via AJAX)
Route::get('/trending/flights', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getTrendingFlights());
})->name('api.trending.flights');

Route::get('/trending/hotels', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getTrendingHotels());
})->name('api.trending.hotels');

Route::get('/trending/tours', function() {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getTrendingTours());
})->name('api.trending.tours');

Route::get('/trending/deals', function(Illuminate\Http\Request $request) {
    $homeController = app(\App\Http\Controllers\HomeController::class);
    return response()->json($homeController->getDeals());
})->name('api.trending.deals');

// =====================================================================
// MONTEGO FOODS API ROUTES
// =====================================================================
Route::prefix('montego')->name('montego.')->group(function () {
    // Meals endpoints
    Route::get('/meals', [App\Http\Controllers\Api\MontegMealController::class, 'index'])->name('meals.index');
    Route::get('/meals/featured', [App\Http\Controllers\Api\MontegMealController::class, 'featured'])->name('meals.featured');
    Route::get('/meals/category/{category}', [App\Http\Controllers\Api\MontegMealController::class, 'byCategory'])->name('meals.category');
    Route::get('/meals/{id}', [App\Http\Controllers\Api\MontegMealController::class, 'show'])->name('meals.show');
    
    // Admin meal routes (require authentication)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/meals', [App\Http\Controllers\Api\MontegMealController::class, 'store'])->name('meals.store');
        Route::put('/meals/{id}', [App\Http\Controllers\Api\MontegMealController::class, 'update'])->name('meals.update');
        Route::delete('/meals/{id}', [App\Http\Controllers\Api\MontegMealController::class, 'destroy'])->name('meals.destroy');
    });

    // Rider delete (proxied to Node backend)
    Route::delete('/riders/{uid}', function (\Illuminate\Http\Request $request, string $uid) {
        $nodeUrl = rtrim(env('NODE_BACKEND_URL', 'http://localhost:3000'), '/') . '/montego/riders/' . $uid;
        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'Authorization' => $request->header('Authorization', ''),
        ])->delete($nodeUrl);
        return response($response->body(), $response->status())
            ->header('Content-Type', 'application/json');
    })->name('riders.delete');

    // Orders endpoints
    Route::post('/orders', [App\Http\Controllers\Api\MontegoOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}', [App\Http\Controllers\Api\MontegoOrderController::class, 'show'])->name('orders.show');

    // Montego M-Pesa payment endpoints
    Route::post('/payments/mpesa/create', [App\Http\Controllers\Api\MontegoMpesaPaymentController::class, 'create'])->name('payments.mpesa.create');
    Route::post('/payments/mpesa/callback', [App\Http\Controllers\Api\MontegoMpesaPaymentController::class, 'callback'])->name('payments.mpesa.callback');
    Route::get('/payments/mpesa/status/{checkoutRequestId}', [App\Http\Controllers\Api\MontegoMpesaPaymentController::class, 'status'])->name('payments.mpesa.status');
    Route::post('/payments/mpesa/resend', [App\Http\Controllers\Api\MontegoMpesaPaymentController::class, 'resend'])->name('payments.mpesa.resend');
    
    // Admin order routes (require authentication)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/orders', [App\Http\Controllers\Api\MontegoOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/today', [App\Http\Controllers\Api\MontegoOrderController::class, 'today'])->name('orders.today');
        Route::get('/orders/statistics', [App\Http\Controllers\Api\MontegoOrderController::class, 'statistics'])->name('orders.statistics');
        Route::get('/orders/top-meals', [App\Http\Controllers\Api\MontegoOrderController::class, 'topMeals'])->name('orders.topMeals');
        Route::put('/orders/{id}', [App\Http\Controllers\Api\MontegoOrderController::class, 'update'])->name('orders.update');
    });
});