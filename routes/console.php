<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Cache;
use App\Jobs\RefreshDealPrices;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

/**
 * Warm up homepage cache - pre-fetch trending data so homepage loads instantly
 */
Artisan::command('cache:warm-homepage', function () {
    $this->info('Warming homepage cache...');
    
    try {
        $homeController = app(\App\Http\Controllers\HomeController::class);
        
        $this->info('Fetching trending flights...');
        $flights = $homeController->getTrendingFlights();
        Cache::put('trending_flights', $flights, 1800); // 30 min cache
        $this->info('Cached ' . count($flights) . ' trending flights');
        
        $this->info('Fetching trending hotels...');
        $hotels = $homeController->getTrendingHotels();
        Cache::put('trending_hotels', $hotels, 1800);
        $this->info('Cached ' . count($hotels) . ' trending hotels');
        
        $this->info('Fetching trending tours...');
        $tours = $homeController->getTrendingTours();
        Cache::put('trending_tours', $tours, 1800);
        $this->info('Cached ' . count($tours) . ' trending tours');
        
        $this->info('Fetching deals...');
        $deals = $homeController->getDeals();
        Cache::put('homepage_deals_global', $deals, 1800);
        $this->info('Cached ' . count($deals) . ' deals');
        
        $this->info('Fetching all destinations...');
        $destinations = $homeController->getAllDestinations();
        Cache::put('all_destinations', $destinations, 3600); // 1 hour cache
        $this->info('Cached ' . count($destinations) . ' destinations');
        
        $this->info('Homepage cache warmed successfully!');
    } catch (\Exception $e) {
        $this->error('Error warming cache: ' . $e->getMessage());
    }
})->purpose('Warm up homepage cache with trending data');

/**
 * Schedule the deal prices refresh job to run every 6 hours
 * This fetches live prices from Duffel API and caches them
 */
Schedule::job(new RefreshDealPrices)->everySixHours()->withoutOverlapping();

/**
 * Alternative: Run the artisan command synchronously
 * This is useful if queue workers aren't running
 */
Schedule::command('deals:refresh --sync --prices')->everySixHours()->withoutOverlapping()->runInBackground();

/**
 * Warm homepage cache every 30 minutes to ensure fast page loads
 */
Schedule::command('cache:warm-homepage')->everyThirtyMinutes()->withoutOverlapping()->runInBackground();

/**
 * Expire pending event bookings that haven't been paid within 30 minutes.
 * Releases tickets back to inventory so other customers can purchase them.
 */
Schedule::command('events:expire-bookings --minutes=30')->everyFiveMinutes()->withoutOverlapping()->runInBackground();

// Artisan helper to test M-Pesa STK Push from the server (bypasses CSRF/session)
Artisan::command('mpesa:test-stk {phone} {amount} {bookingRef} {accountRef}', function ($phone, $amount, $bookingRef, $accountRef) {
    $this->info('Triggering M-Pesa STK Push...');

    try {
        $mpesaService = app(\App\Services\MpesaService::class);

        $result = $mpesaService->stkPush($phone, $amount, $accountRef, 'Booking ' . $bookingRef);

        $this->info('Result: ' . json_encode($result));
    } catch (\Exception $e) {
        $this->error('Error triggering STK Push: ' . $e->getMessage());
    }
})->purpose('Trigger a test M-Pesa STK Push from the server');

// Artisan helper to query STK Push status
Artisan::command('mpesa:query {checkoutRequestId}', function ($checkoutRequestId) {
    $this->info('Querying M-Pesa STK Push status for: ' . $checkoutRequestId);

    try {
        $mpesaService = app(\App\Services\MpesaService::class);

        $result = $mpesaService->stkQuery($checkoutRequestId);

        $this->info('Result: ' . json_encode($result));
    } catch (\Exception $e) {
        $this->error('Error querying STK Push: ' . $e->getMessage());
    }
})->purpose('Query M-Pesa STK Push status by CheckoutRequestID');
