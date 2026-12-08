<?php 
$page="vacation-packages"; 
use App\Services\GooglePlacesService;

// Initialize Google Places Service for hotel images
$googlePlaces = app(GooglePlacesService::class);
$googlePlacesEnabled = $googlePlaces->isConfigured();

// Calculate nights
$departureDate = \Carbon\Carbon::parse($params['departure_date']);
$returnDate = \Carbon\Carbon::parse($params['return_date']);
$nights = $departureDate->diffInDays($returnDate);

// Get hotel and flight data
$hotel = $package['hotel'] ?? [];
$flight = $package['flight'] ?? [];

// Get Google Places hotel image if enabled
$googlePlaceData = null;
$hotelImage = $hotel['image'] ?? null;

if ($googlePlacesEnabled && empty($hotelImage)) {
    $hotelCity = $hotel['city'] ?? ($destination['name'] ?? '');
    $hotelName = $hotel['name'] ?? 'Hotel';
    $hotelCountry = $destination['country'] ?? '';
    
    $googlePlaceData = $googlePlaces->getPlaceDetails($hotelName, $hotelCity, $hotelCountry);
    
    if ($googlePlaceData && !empty($googlePlaceData['photos'][0]['medium'])) {
        $hotelImage = $googlePlaceData['photos'][0]['medium'];
    }
}

// Fallback image
if (empty($hotelImage)) {
    $hotelImage = asset('build/img/hotels/hotel-01.jpg');
}

// Get Google Places API key for frontend autocomplete
$googlePlacesApiKey = $googlePlaces->getApiKey();

// Extract outbound flight info
$outbound = $flight['outbound'] ?? [];
$outboundSegments = $outbound['segments'] ?? [];
$firstOutboundSeg = $outboundSegments[0] ?? [];
$lastOutboundSeg = end($outboundSegments) ?: $firstOutboundSeg;

// Extract return flight info  
$returnFlight = $flight['return'] ?? [];
$returnSegments = $returnFlight['segments'] ?? [];
$firstReturnSeg = $returnSegments[0] ?? [];
$lastReturnSeg = end($returnSegments) ?: $firstReturnSeg;

// Get carrier info
$carrier = $flight['carrier'] ?? 'Airline';
$carrierLogo = $flight['carrier_logo'] ?? '';

// Fallback: Use origin/destination from params if segments are empty
$originCode = $params['origin'] ?? 'XXX';
$destinationCode = $params['destination'] ?? 'XXX';

// Helper function to format duration
function formatFlightDuration($duration) {
    if (!$duration) return '';
    // ISO 8601 duration format PT2H30M
    preg_match('/PT(\d+H)?(\d+M)?/', $duration, $matches);
    $hours = isset($matches[1]) ? intval($matches[1]) : 0;
    $minutes = isset($matches[2]) ? intval($matches[2]) : 0;
    return ($hours > 0 ? "{$hours}h " : '') . ($minutes > 0 ? "{$minutes}m" : '');
}

// Helper to get airport info from segment - with fallback to params
function getAirportCode($segment, $type = 'departure', $fallbackOrigin = null, $fallbackDest = null) {
    if (empty($segment)) {
        return $type === 'departure' ? ($fallbackOrigin ?? 'XXX') : ($fallbackDest ?? 'XXX');
    }
    
    if ($type === 'departure') {
        // Try multiple possible keys for origin airport
        $code = $segment['origin'] 
            ?? $segment['departure']['iataCode'] 
            ?? $segment['departing_at_airport'] 
            ?? $segment['origin_airport']
            ?? $segment['departure_airport']
            ?? ($fallbackOrigin ?? 'XXX');
    } else {
        // Try multiple possible keys for destination airport
        $code = $segment['destination'] 
            ?? $segment['arrival']['iataCode'] 
            ?? $segment['arriving_at_airport'] 
            ?? $segment['destination_airport']
            ?? $segment['arrival_airport']
            ?? ($fallbackDest ?? 'XXX');
    }
    
    // Handle case where code might be an array
    if (is_array($code)) {
        return $code['iataCode'] ?? $code['code'] ?? $code['iata'] ?? $code['airport_code'] ?? (string)($code[0] ?? 'XXX');
    }
    return (string)$code;
}

function getDateTime($segment, $type = 'departure') {
    if (empty($segment)) return null;
    
    if ($type === 'departure') {
        $dt = $segment['departing_at'] ?? $segment['departure']['at'] ?? $segment['departure_time'] ?? null;
    } else {
        $dt = $segment['arriving_at'] ?? $segment['arrival']['at'] ?? $segment['arrival_time'] ?? null;
    }
    // Handle case where datetime might be an array
    if (is_array($dt)) {
        return $dt['dateTime'] ?? $dt['at'] ?? $dt[0] ?? null;
    }
    return $dt;
}

function getFlightNumber($segment) {
    if (empty($segment)) return 'TBD';
    
    $carrierCode = $segment['carrierCode'] ?? $segment['marketing_carrier']['iata_code'] ?? $segment['airline_code'] ?? 'XX';
    $number = $segment['number'] ?? $segment['marketing_carrier_flight_number'] ?? $segment['flight_number'] ?? '';
    // Handle arrays
    if (is_array($carrierCode)) {
        $carrierCode = $carrierCode['code'] ?? $carrierCode['iata_code'] ?? 'XX';
    }
    if (is_array($number)) {
        $number = $number[0] ?? '';
    }
    return $number ? "{$carrierCode}{$number}" : 'TBD';
}

function getAircraftType($segment) {
    if (empty($segment)) return 'Aircraft TBD';
    
    $aircraft = $segment['aircraft'] ?? $segment['aircraft_type'] ?? null;
    if (is_array($aircraft)) {
        return $aircraft['code'] ?? $aircraft['name'] ?? 'Aircraft';
    }
    return $aircraft ?: 'Aircraft';
}

// Get dynamic settings
$footerPhone = \App\Models\Setting::getValue('footer_phone', '+1 800-555-0199');

// Get countries for dropdown
$countries = \App\Models\Country::orderBy('name')->get();
?>
@extends('layout.mainlayout')

@push('styles')
<style>
/* Vacation Packages Hero Section */
.vacation-packages-hero {
    background: linear-gradient(135deg, #1a3a5c 0%, #0d2137 100%);
    padding: 100px 0 30px 0;
    position: relative;
    overflow: hidden;
}

.vacation-packages-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 60%;
    height: 200%;
    background: radial-gradient(circle, rgba(207,52,37,0.15) 0%, transparent 50%);
}

.hero-booking-flow {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
}

.booking-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    position: relative;
}

.booking-step-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
    border: 2px solid rgba(255,255,255,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    transition: all 0.3s ease;
}

.booking-step-icon i {
    font-size: 28px;
    color: white;
}

.booking-step.active .booking-step-icon {
    background: #CF3425;
    border-color: #CF3425;
    transform: scale(1.1);
    box-shadow: 0 0 20px rgba(207,52,37,0.5);
}

.booking-step.completed .booking-step-icon {
    background: #28a745;
    border-color: #28a745;
}

.booking-step.completed .booking-step-icon i {
    color: white;
}

.booking-step-label {
    color: rgba(255,255,255,0.7);
    font-size: 13px;
    font-weight: 500;
    max-width: 80px;
}

.booking-step.active .booking-step-label {
    color: white;
    font-weight: 600;
}

.booking-step.completed .booking-step-label {
    color: #90EE90;
}

.booking-step-connector {
    width: 40px;
    height: 2px;
    background: rgba(255,255,255,0.2);
    margin-bottom: 25px;
}

.booking-step-connector.completed {
    background: #28a745;
}

.hero-title {
    color: white;
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 5px;
}

.hero-subtitle {
    color: rgba(255,255,255,0.8);
    font-size: 14px;
}

.hero-deal-badge {
    display: inline-block;
    background: #CF3425;
    color: white;
    padding: 5px 15px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 10px;
}

/* Checkout Styles */
.checkout-section {
    padding: 40px 0;
}

.checkout-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 20px;
}

.checkout-card h4 {
    font-size: 18px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.trip-summary-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #f0f0f0;
}

.trip-summary-item:last-child {
    border-bottom: none;
}

.trip-summary-label {
    color: #666;
    font-size: 14px;
}

.trip-summary-value {
    font-weight: 600;
    color: #1a3a5c;
    font-size: 14px;
}

.price-breakdown-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 14px;
}

.price-breakdown-total {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-top: 2px solid #1a3a5c;
    margin-top: 10px;
    font-size: 18px;
    font-weight: 700;
    color: #1a3a5c;
}

.form-label {
    font-weight: 600;
    color: #1a3a5c;
    font-size: 14px;
}

.form-control {
    border-radius: 8px;
    padding: 12px 15px;
    border: 1px solid #ddd;
}

.form-control:focus {
    border-color: #1a3a5c;
    box-shadow: 0 0 0 3px rgba(26, 58, 92, 0.1);
}

.traveler-section {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 15px;
}

.traveler-section h5 {
    font-size: 16px;
    font-weight: 600;
    color: #1a3a5c;
    margin-bottom: 15px;
}

.btn-complete-booking {
    background: #CF3425;
    color: white;
    border: none;
    padding: 15px 40px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 16px;
    width: 100%;
    transition: all 0.3s ease;
}

.btn-complete-booking:hover {
    background: #b02d20;
    color: white;
}

.secure-badge {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 15px;
    color: #28a745;
    font-size: 13px;
}

.hotel-mini-card {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}

.hotel-mini-image {
    width: 100px;
    height: 80px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
}

.hotel-mini-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hotel-mini-info h5 {
    font-size: 15px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 3px;
}

.hotel-mini-info p {
    font-size: 12px;
    color: #666;
    margin-bottom: 0;
}

.flight-mini-info {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 0;
    font-size: 13px;
    color: #666;
}

.flight-mini-info i {
    color: #1a3a5c;
}

/* Timer Banner */
.booking-timer-banner {
    background: linear-gradient(90deg, #ff6b35 0%, #f5a623 100%);
    color: white;
    padding: 12px 20px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 20px;
    font-weight: 600;
}

.booking-timer-banner i {
    font-size: 20px;
}

.booking-timer-banner .timer-text {
    font-size: 15px;
}

.booking-timer-banner .timer-countdown {
    font-size: 18px;
    font-weight: 700;
    background: rgba(255,255,255,0.2);
    padding: 4px 12px;
    border-radius: 4px;
    min-width: 80px;
    text-align: center;
}

/* Itinerary Section */
.itinerary-section {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
}

.itinerary-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e0e0e0;
}

.itinerary-header h5 {
    margin: 0;
    color: #1a3a5c;
    font-weight: 700;
    font-size: 16px;
}

.itinerary-header .badge {
    background: #1a3a5c;
    color: white;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
}

/* Flight Itinerary Card */
.flight-itinerary-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 15px;
}

.flight-itinerary-card .flight-route {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    font-size: 13px;
    color: #666;
}

.flight-itinerary-card .flight-route i {
    color: #1a3a5c;
}

.flight-itinerary-card .flight-date-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.flight-itinerary-card .flight-date-info .date {
    font-weight: 600;
    color: #1a3a5c;
}

.flight-itinerary-card .flight-date-info .tickets {
    font-size: 12px;
    color: #666;
}

.flight-details-row {
    display: flex;
    gap: 15px;
    margin-bottom: 10px;
    font-size: 13px;
}

.flight-details-row .detail-item {
    display: flex;
    align-items: center;
    gap: 5px;
}

.flight-details-row .detail-item i {
    color: #1a3a5c;
    font-size: 14px;
}

.flight-time-block {
    display: flex;
    align-items: stretch;
    gap: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    margin-top: 10px;
}

.flight-time {
    text-align: center;
    min-width: 80px;
}

.flight-time .time {
    font-size: 20px;
    font-weight: 700;
    color: #1a3a5c;
}

.flight-time .date {
    font-size: 11px;
    color: #666;
}

.flight-time .airport {
    font-size: 11px;
    color: #999;
    margin-top: 3px;
}

.flight-duration-line {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 0 10px;
}

.flight-duration-line .duration-text {
    font-size: 12px;
    color: #666;
    margin-bottom: 5px;
}

.flight-duration-line .line {
    width: 100%;
    height: 2px;
    background: #1a3a5c;
    position: relative;
}

.flight-duration-line .line::after {
    content: '';
    position: absolute;
    right: 0;
    top: -3px;
    width: 8px;
    height: 8px;
    background: #1a3a5c;
    border-radius: 50%;
}

.flight-duration-line .stops-text {
    font-size: 11px;
    color: #28a745;
    margin-top: 5px;
}

/* Seat Selection Card */
.seat-selection-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 15px;
}

.seat-selection-card h6 {
    font-size: 14px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.seat-selection-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 10px;
}

.seat-selection-row .flight-info {
    font-size: 13px;
}

.seat-selection-row .flight-info .route {
    font-weight: 600;
    color: #1a3a5c;
}

.seat-selection-row .flight-info .date {
    font-size: 12px;
    color: #666;
}

.btn-select-seats {
    background: transparent;
    border: 1px solid #1a3a5c;
    color: #1a3a5c;
    padding: 6px 16px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-select-seats:hover {
    background: #1a3a5c;
    color: white;
}

/* Baggage Info Card */
.baggage-info-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 15px;
}

.baggage-info-card h6 {
    font-size: 14px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.baggage-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 10px;
}

.baggage-item i {
    font-size: 24px;
    color: #1a3a5c;
}

.baggage-item .baggage-info h6 {
    margin: 0 0 2px 0;
    font-size: 13px;
}

.baggage-item .baggage-info p {
    margin: 0;
    font-size: 12px;
    color: #666;
}

.baggage-included {
    color: #28a745;
    font-size: 12px;
    font-weight: 600;
}

/* Hotel Details Card */
.hotel-detail-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 15px;
}

.hotel-detail-card h6 {
    font-size: 14px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.hotel-detail-content {
    display: flex;
    gap: 15px;
}

.hotel-detail-image {
    width: 120px;
    height: 90px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
}

.hotel-detail-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hotel-detail-info {
    flex: 1;
}

.hotel-detail-info h5 {
    font-size: 15px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 5px;
}

.hotel-detail-info .address {
    font-size: 12px;
    color: #666;
    margin-bottom: 8px;
}

.hotel-detail-info .room-type {
    font-size: 13px;
    font-weight: 600;
    color: #CF3425;
    margin-bottom: 5px;
}

.hotel-detail-list {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #eee;
}

.hotel-detail-list .detail-row {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    padding: 4px 0;
}

.hotel-detail-list .detail-row .label {
    color: #666;
}

.hotel-detail-list .detail-row .value {
    font-weight: 600;
    color: #1a3a5c;
}

.hotel-bonuses {
    margin-top: 12px;
    padding: 10px;
    background: #e8f5e9;
    border-radius: 6px;
}

.hotel-bonuses h6 {
    font-size: 12px;
    color: #28a745;
    margin-bottom: 5px !important;
}

.hotel-bonuses ul {
    margin: 0;
    padding-left: 20px;
    font-size: 12px;
    color: #2e7d32;
}

/* Traveler Form Enhancements */
.name-warning {
    background: #fff3cd;
    border: 1px solid #ffc107;
    border-radius: 6px;
    padding: 10px 12px;
    margin-bottom: 15px;
    font-size: 12px;
    color: #856404;
    display: flex;
    align-items: center;
    gap: 8px;
}

.name-warning i {
    font-size: 16px;
}

.expandable-field {
    margin-top: 10px;
}

.expandable-toggle {
    background: none;
    border: none;
    color: #1a3a5c;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 0;
}

.expandable-toggle:hover {
    text-decoration: underline;
}

.expandable-content {
    display: none;
    margin-top: 10px;
}

.expandable-content.show {
    display: block;
}

/* Address Section */
.address-section {
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.address-section h6 {
    font-size: 14px;
    font-weight: 600;
    color: #1a3a5c;
    margin-bottom: 15px;
}

/* Questions Section */
.questions-section {
    background: #e3f2fd;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    margin-top: 20px;
}

.questions-section h5 {
    font-size: 16px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 10px;
}

.questions-section p {
    font-size: 13px;
    color: #666;
    margin-bottom: 15px;
}

.questions-section .phone-number {
    font-size: 20px;
    font-weight: 700;
    color: #1a3a5c;
}

.questions-section .hours {
    font-size: 12px;
    color: #666;
    margin-top: 5px;
}
</style>
@endpush

@section('content')

    <!-- Hero Section with Booking Flow -->
    <section class="vacation-packages-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 text-center text-lg-start mb-3 mb-lg-0">
                    <span class="hero-deal-badge">
                        <i class="ti ti-discount-2 me-1"></i> Save up to 20% when you bundle
                    </span>
                    <h1 class="hero-title">
                        <i class="ti ti-plane me-1"></i> Flight + <i class="ti ti-building ms-1 me-1"></i> Hotel
                    </h1>
                    <p class="hero-subtitle mb-0">
                        {{ $params['origin'] }} <i class="ti ti-arrow-right mx-1"></i> {{ $destination['name'] ?? $params['destination'] }}
                        <span class="text-white-50 d-block fs-12">
                            {{ \Carbon\Carbon::parse($params['departure_date'])->format('M d') }} - {{ \Carbon\Carbon::parse($params['return_date'])->format('M d, Y') }}
                            • {{ $params['adults'] + $params['children'] }} Travelers
                        </span>
                    </p>
                </div>
                <div class="col-lg-7">
                    <!-- Booking Flow Illustration -->
                    <div class="hero-booking-flow">
                        <div class="booking-step completed">
                            <div class="booking-step-icon">
                                <i class="ti ti-search"></i>
                            </div>
                            <span class="booking-step-label">Search</span>
                        </div>
                        
                        <div class="booking-step-connector completed"></div>
                        
                        <div class="booking-step completed">
                            <div class="booking-step-icon">
                                <i class="ti ti-building"></i>
                            </div>
                            <span class="booking-step-label">Select Hotel</span>
                        </div>
                        
                        <div class="booking-step-connector completed"></div>
                        
                        <div class="booking-step completed">
                            <div class="booking-step-icon">
                                <i class="ti ti-bed"></i>
                            </div>
                            <span class="booking-step-label">Choose Room</span>
                        </div>
                        
                        <div class="booking-step-connector completed"></div>
                        
                        <div class="booking-step completed">
                            <div class="booking-step-icon">
                                <i class="ti ti-plane"></i>
                            </div>
                            <span class="booking-step-label">Confirm Flights</span>
                        </div>
                        
                        <div class="booking-step-connector completed"></div>
                        
                        <div class="booking-step active">
                            <div class="booking-step-icon">
                                <i class="ti ti-credit-card"></i>
                            </div>
                            <span class="booking-step-label">Checkout</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Checkout Section -->
    <div class="checkout-section">
        <div class="container">
            <!-- Timer Banner -->
            <div class="booking-timer-banner">
                <i class="ti ti-clock"></i>
                <span class="timer-text">You have</span>
                <span class="timer-countdown" id="bookingTimer">15:00</span>
                <span class="timer-text">to complete this booking before prices may change</span>
            </div>

            <div class="row">
                <!-- Left Column - Itinerary & Forms -->
                <div class="col-lg-8">
                    
                    <!-- Itinerary Section -->
                    <div class="checkout-card">
                        <h4><i class="ti ti-route me-2"></i> Your Itinerary</h4>
                        
                        <div class="itinerary-section">
                            <div class="itinerary-header">
                                <h5><i class="ti ti-plane me-2"></i> Flights</h5>
                                <span class="badge">{{ ($package['flight_stops'] ?? 0) == 0 ? 'Non-stop' : ($package['flight_stops'] ?? 0) . ' stop(s)' }}</span>
                            </div>

                            <!-- Outbound Flight -->
                            <div class="flight-itinerary-card">
                                <div class="flight-route">
                                    <i class="ti ti-plane-departure"></i>
                                    <span>{{ $params['origin'] }} → {{ $params['destination'] }}</span>
                                    <span class="ms-auto text-primary fw-bold">Outbound</span>
                                </div>
                                <div class="flight-date-info">
                                    <span class="date">{{ \Carbon\Carbon::parse($params['departure_date'])->format('l, F d, Y') }}</span>
                                    <span class="tickets">{{ $params['adults'] + $params['children'] }} ticket{{ ($params['adults'] + $params['children']) > 1 ? 's' : '' }}</span>
                                </div>
                                <div class="flight-details-row">
                                    <div class="detail-item">
                                        <i class="ti ti-plane"></i>
                                        <span>{{ getFlightNumber($firstOutboundSeg) }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="ti ti-dashboard"></i>
                                        <span>{{ getAircraftType($firstOutboundSeg) }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="ti ti-armchair"></i>
                                        <span>{{ ucfirst($flight['cabin_class'] ?? 'Economy') }}</span>
                                    </div>
                                </div>
                                
                                <div class="flight-time-block">
                                    <div class="flight-time">
                                        @php
                                            $outDeparture = getDateTime($firstOutboundSeg, 'departure');
                                        @endphp
                                        <div class="time">{{ $outDeparture ? \Carbon\Carbon::parse($outDeparture)->format('g:i A') : '--:--' }}</div>
                                        <div class="date">{{ $outDeparture ? \Carbon\Carbon::parse($outDeparture)->format('M d') : '' }}</div>
                                        <div class="airport">{{ getAirportCode($firstOutboundSeg, 'departure', $originCode, $destinationCode) }}</div>
                                    </div>
                                    <div class="flight-duration-line">
                                        <div class="duration-text">{{ formatFlightDuration($outbound['duration'] ?? null) ?: 'Duration TBD' }}</div>
                                        <div class="line"></div>
                                        <div class="stops-text">{{ ($outbound['stops'] ?? 0) == 0 ? 'Non-stop' : ($outbound['stops'] ?? 0) . ' stop(s)' }}</div>
                                    </div>
                                    <div class="flight-time">
                                        @php
                                            $outArrival = getDateTime($lastOutboundSeg, 'arrival');
                                        @endphp
                                        <div class="time">{{ $outArrival ? \Carbon\Carbon::parse($outArrival)->format('g:i A') : '--:--' }}</div>
                                        <div class="date">{{ $outArrival ? \Carbon\Carbon::parse($outArrival)->format('M d') : '' }}</div>
                                        <div class="airport">{{ getAirportCode($lastOutboundSeg, 'arrival', $originCode, $destinationCode) }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Return Flight -->
                            @if(!empty($returnFlight))
                            <div class="flight-itinerary-card">
                                <div class="flight-route">
                                    <i class="ti ti-plane-arrival"></i>
                                    <span>{{ $params['destination'] }} → {{ $params['origin'] }}</span>
                                    <span class="ms-auto text-success fw-bold">Return</span>
                                </div>
                                <div class="flight-date-info">
                                    <span class="date">{{ \Carbon\Carbon::parse($params['return_date'])->format('l, F d, Y') }}</span>
                                    <span class="tickets">{{ $params['adults'] + $params['children'] }} ticket{{ ($params['adults'] + $params['children']) > 1 ? 's' : '' }}</span>
                                </div>
                                <div class="flight-details-row">
                                    <div class="detail-item">
                                        <i class="ti ti-plane"></i>
                                        <span>{{ getFlightNumber($firstReturnSeg) }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="ti ti-dashboard"></i>
                                        <span>{{ getAircraftType($firstReturnSeg) }}</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="ti ti-armchair"></i>
                                        <span>{{ ucfirst($flight['cabin_class'] ?? 'Economy') }}</span>
                                    </div>
                                </div>
                                
                                <div class="flight-time-block">
                                    <div class="flight-time">
                                        @php
                                            $retDeparture = getDateTime($firstReturnSeg, 'departure');
                                        @endphp
                                        <div class="time">{{ $retDeparture ? \Carbon\Carbon::parse($retDeparture)->format('g:i A') : '--:--' }}</div>
                                        <div class="date">{{ $retDeparture ? \Carbon\Carbon::parse($retDeparture)->format('M d') : '' }}</div>
                                        <div class="airport">{{ getAirportCode($firstReturnSeg, 'departure', $destinationCode, $originCode) }}</div>
                                    </div>
                                    <div class="flight-duration-line">
                                        <div class="duration-text">{{ formatFlightDuration($returnFlight['duration'] ?? null) ?: 'Duration TBD' }}</div>
                                        <div class="line"></div>
                                        <div class="stops-text">{{ ($returnFlight['stops'] ?? 0) == 0 ? 'Non-stop' : ($returnFlight['stops'] ?? 0) . ' stop(s)' }}</div>
                                    </div>
                                    <div class="flight-time">
                                        @php
                                            $retArrival = getDateTime($lastReturnSeg, 'arrival');
                                        @endphp
                                        <div class="time">{{ $retArrival ? \Carbon\Carbon::parse($retArrival)->format('g:i A') : '--:--' }}</div>
                                        <div class="date">{{ $retArrival ? \Carbon\Carbon::parse($retArrival)->format('M d') : '' }}</div>
                                        <div class="airport">{{ getAirportCode($lastReturnSeg, 'arrival', $destinationCode, $originCode) }}</div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Seat Selection Section -->
                        <div class="seat-selection-card">
                            <h6><i class="ti ti-armchair-2"></i> Seat Selection</h6>
                            <p class="text-muted small mb-3">Choose your preferred seats for each flight segment</p>
                            
                            <div class="seat-selection-row">
                                <div class="flight-info">
                                    <div class="route">{{ $params['origin'] }} → {{ $params['destination'] }}</div>
                                    <div class="date">{{ \Carbon\Carbon::parse($params['departure_date'])->format('M d, Y') }}</div>
                                </div>
                                <a href="#" class="btn-select-seats" data-flight="outbound">
                                    <i class="ti ti-plus me-1"></i> Select Seats
                                </a>
                            </div>
                            
                            @if(!empty($returnFlight))
                            <div class="seat-selection-row">
                                <div class="flight-info">
                                    <div class="route">{{ $params['destination'] }} → {{ $params['origin'] }}</div>
                                    <div class="date">{{ \Carbon\Carbon::parse($params['return_date'])->format('M d, Y') }}</div>
                                </div>
                                <a href="#" class="btn-select-seats" data-flight="return">
                                    <i class="ti ti-plus me-1"></i> Select Seats
                                </a>
                            </div>
                            @endif
                        </div>

                        <!-- Baggage Info Section -->
                        <div class="baggage-info-card">
                            <h6><i class="ti ti-luggage"></i> Baggage Information</h6>
                            
                            <div class="baggage-item">
                                <i class="ti ti-briefcase"></i>
                                <div class="baggage-info">
                                    <h6>Personal Item</h6>
                                    <p>Small bag that fits under the seat (e.g., purse, laptop bag)</p>
                                </div>
                                <span class="baggage-included ms-auto"><i class="ti ti-check me-1"></i> Included</span>
                            </div>
                            
                            <div class="baggage-item">
                                <i class="ti ti-backpack"></i>
                                <div class="baggage-info">
                                    <h6>Carry-On Bag</h6>
                                    <p>22" x 14" x 9" bag that fits in overhead bin</p>
                                </div>
                                <span class="baggage-included ms-auto"><i class="ti ti-check me-1"></i> Included</span>
                            </div>
                            
                            <div class="baggage-item">
                                <i class="ti ti-luggage"></i>
                                <div class="baggage-info">
                                    <h6>Checked Bag</h6>
                                    <p>Up to 50 lbs (23 kg) - First bag</p>
                                </div>
                                <span class="text-muted ms-auto" style="font-size: 12px;">$35/person each way</span>
                            </div>
                        </div>

                        <!-- Hotel Details Section -->
                        <div class="hotel-detail-card">
                            <h6><i class="ti ti-building"></i> Hotel Details</h6>
                            
                            <div class="hotel-detail-content">
                                <div class="hotel-detail-image">
                                    <img src="{{ $hotelImage }}" alt="{{ $hotel['name'] ?? 'Hotel' }}">
                                </div>
                                <div class="hotel-detail-info">
                                    <h5>{{ $hotel['name'] ?? 'Hotel Name' }}</h5>
                                    <p class="address">
                                        <i class="ti ti-map-pin me-1"></i>
                                        {{ $hotel['address'] ?? ($hotel['city'] ?? $destination['name'] ?? 'Hotel Address') }}
                                        @if(!empty($hotel['city']))
                                            , {{ $hotel['city'] }}
                                        @endif
                                    </p>
                                    @if(isset($package['room_type']))
                                        <p class="room-type"><i class="ti ti-bed me-1"></i> {{ $package['room_type'] }}</p>
                                    @endif
                                    
                                    @if($hotel['rating'] ?? 0)
                                        <div class="d-flex align-items-center gap-1 mb-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="ti ti-star{{ $i <= ($hotel['rating'] ?? 0) ? '-filled' : '' }} text-warning" style="font-size: 14px;"></i>
                                            @endfor
                                            <span class="text-muted ms-1" style="font-size: 12px;">{{ $hotel['rating'] ?? 0 }} Stars</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="hotel-detail-list">
                                <div class="detail-row">
                                    <span class="label">Check-in</span>
                                    <span class="value">{{ \Carbon\Carbon::parse($params['departure_date'])->format('D, M d, Y') }} • After 3:00 PM</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Check-out</span>
                                    <span class="value">{{ \Carbon\Carbon::parse($params['return_date'])->format('D, M d, Y') }} • Before 11:00 AM</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Duration</span>
                                    <span class="value">{{ $nights }} Night{{ $nights > 1 ? 's' : '' }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Guests</span>
                                    <span class="value">{{ $params['adults'] }} Adult{{ $params['adults'] > 1 ? 's' : '' }}{{ $params['children'] > 0 ? ', ' . $params['children'] . ' Child' . ($params['children'] > 1 ? 'ren' : '') : '' }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="label">Cancellation</span>
                                    <span class="value {{ ($hotel['is_refundable'] ?? true) ? 'text-success' : 'text-danger' }}">
                                        {{ ($hotel['is_refundable'] ?? true) ? 'Free cancellation available' : 'Non-refundable' }}
                                    </span>
                                </div>
                            </div>

                            <div class="hotel-bonuses">
                                <h6><i class="ti ti-gift me-1"></i> Package Bonuses Included</h6>
                                <ul>
                                    <li>Complimentary breakfast for all guests</li>
                                    <li>Free WiFi throughout your stay</li>
                                    <li>Resort credit: $50 per room</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Trip Summary Card (Existing, kept for quick reference) -->
                    <div class="checkout-card">
                        <h4><i class="ti ti-list-details me-2"></i> Trip Summary</h4>
                        
                        <!-- Hotel Info -->
                        <div class="hotel-mini-card">
                            <div class="hotel-mini-image">
                                <img src="{{ $hotelImage }}" alt="{{ $hotel['name'] ?? 'Hotel' }}">
                            </div>
                            <div class="hotel-mini-info">
                                <h5>{{ $hotel['name'] ?? 'Hotel Name' }}</h5>
                                <p>{{ $hotel['city'] ?? '' }} • {{ $nights }} nights</p>
                                @if(isset($package['room_type']))
                                    <p class="text-primary fw-500">{{ $package['room_type'] }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Flight Info -->
                        <div class="flight-mini-info">
                            <i class="ti ti-plane-departure"></i>
                            <span>{{ $flight['carrier'] ?? 'Airline' }} • {{ ($package['flight_stops'] ?? 0) == 0 ? 'Non-stop' : ($package['flight_stops'] ?? 0) . ' stop(s)' }}</span>
                        </div>

                        <div class="trip-summary-item">
                            <span class="trip-summary-label">Departure</span>
                            <span class="trip-summary-value">{{ \Carbon\Carbon::parse($params['departure_date'])->format('D, M d, Y') }}</span>
                        </div>
                        <div class="trip-summary-item">
                            <span class="trip-summary-label">Return</span>
                            <span class="trip-summary-value">{{ \Carbon\Carbon::parse($params['return_date'])->format('D, M d, Y') }}</span>
                        </div>
                        <div class="trip-summary-item">
                            <span class="trip-summary-label">Travelers</span>
                            <span class="trip-summary-value">{{ $params['adults'] }} Adult{{ $params['adults'] > 1 ? 's' : '' }}{{ $params['children'] > 0 ? ', ' . $params['children'] . ' Child' . ($params['children'] > 1 ? 'ren' : '') : '' }}</span>
                        </div>
                    </div>

                    <!-- Traveler Information -->
                    <div class="checkout-card">
                        <h4><i class="ti ti-users me-2"></i> Traveler Information</h4>
                        
                        <!-- Name Warning -->
                        <div class="name-warning">
                            <i class="ti ti-alert-triangle"></i>
                            <span><strong>Important:</strong> Enter names exactly as they appear on each traveler's government-issued ID or passport. Name changes are not permitted after booking.</span>
                        </div>
                        
                        <form action="#" method="POST" id="checkoutForm">
                            @csrf
                            
                            @for($t = 1; $t <= $params['adults']; $t++)
                                <div class="traveler-section">
                                    <h5>Adult {{ $t }} {{ $t === 1 ? '(Primary Contact)' : '' }}</h5>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">First Name *</label>
                                            <input type="text" class="form-control" name="travelers[{{ $t }}][first_name]" placeholder="As on ID/passport" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Middle Name</label>
                                            <input type="text" class="form-control" name="travelers[{{ $t }}][middle_name]" placeholder="Optional">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Last Name *</label>
                                            <input type="text" class="form-control" name="travelers[{{ $t }}][last_name]" placeholder="As on ID/passport" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Date of Birth *</label>
                                            <input type="date" class="form-control" name="travelers[{{ $t }}][dob]" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Gender *</label>
                                            <select class="form-control" name="travelers[{{ $t }}][gender]" required>
                                                <option value="">Select</option>
                                                <option value="M">Male</option>
                                                <option value="F">Female</option>
                                            </select>
                                        </div>
                                        
                                        @if($t === 1)
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Email *</label>
                                                <input type="email" class="form-control" name="email" placeholder="For confirmation & updates" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Phone *</label>
                                                <input type="tel" class="form-control" name="phone" placeholder="+1 (XXX) XXX-XXXX" required>
                                            </div>
                                            
                                            <!-- Primary Contact Address -->
                                            <div class="col-12">
                                                <div class="address-section">
                                                    <h6><i class="ti ti-home me-1"></i> Mailing Address</h6>
                                                    <div class="row">
                                                        <div class="col-12 mb-3">
                                                            <label class="form-label">Street Address *</label>
                                                            <input type="text" class="form-control" name="address[street]" id="streetAddressInput" placeholder="Start typing your address..." autocomplete="off" required>
                                                            <small class="text-muted"><i class="ti ti-map-pin me-1"></i>Powered by Google Places</small>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Country *</label>
                                                            <select class="form-control" name="address[country]" id="countrySelect" required>
                                                                <option value="">Select Country</option>
                                                                @foreach($countries as $country)
                                                                    <option value="{{ $country->id }}" data-code="{{ $country->code }}" {{ $country->code == 'US' ? 'selected' : '' }}>
                                                                        {{ $country->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">State/Province *</label>
                                                            <select class="form-control" name="address[state]" id="stateSelect" required>
                                                                <option value="">Select State/Province</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">City *</label>
                                                            <select class="form-control" name="address[city]" id="citySelect" required>
                                                                <option value="">Select City</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">ZIP/Postal Code *</label>
                                                            <input type="text" class="form-control" name="address[zip]" placeholder="00000" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        
                                        <!-- Optional Traveler Details (Expandable) -->
                                        <div class="col-12">
                                            <div class="expandable-field">
                                                <button type="button" class="expandable-toggle" onclick="toggleExpand(this)">
                                                    <i class="ti ti-plus-circle"></i> Add Loyalty Program & TSA Information
                                                </button>
                                                <div class="expandable-content">
                                                    <div class="row mt-3">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Loyalty Program</label>
                                                            <select class="form-control" name="travelers[{{ $t }}][loyalty_program]">
                                                                <option value="">Select Program (optional)</option>
                                                                <option value="aa_advantage">AAdvantage (American Airlines)</option>
                                                                <option value="delta_skymiles">SkyMiles (Delta)</option>
                                                                <option value="united_mileage">MileagePlus (United)</option>
                                                                <option value="jetblue_trueblue">TrueBlue (JetBlue)</option>
                                                                <option value="southwest_rr">Rapid Rewards (Southwest)</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Loyalty Number</label>
                                                            <input type="text" class="form-control" name="travelers[{{ $t }}][loyalty_number]" placeholder="Membership number">
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Known Traveler Number (KTN)</label>
                                                            <input type="text" class="form-control" name="travelers[{{ $t }}][known_traveler_id]" placeholder="TSA PreCheck / Global Entry">
                                                            <small class="text-muted">For TSA PreCheck, Global Entry, SENTRI, or NEXUS</small>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Redress Number</label>
                                                            <input type="text" class="form-control" name="travelers[{{ $t }}][redress_number]" placeholder="DHS Redress Number">
                                                            <small class="text-muted">If you've been repeatedly delayed at security</small>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Seating Preference</label>
                                                            <select class="form-control" name="travelers[{{ $t }}][seating_preference]">
                                                                <option value="">No preference</option>
                                                                <option value="window">Window</option>
                                                                <option value="aisle">Aisle</option>
                                                                <option value="middle">Middle</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Special Assistance</label>
                                                            <select class="form-control" name="travelers[{{ $t }}][special_assistance]">
                                                                <option value="">None required</option>
                                                                <option value="wheelchair_ramp">Wheelchair (Ramp)</option>
                                                                <option value="wheelchair_aisle">Wheelchair (Aisle)</option>
                                                                <option value="blind">Visual impairment</option>
                                                                <option value="deaf">Hearing impairment</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endfor

                            @for($c = 1; $c <= $params['children']; $c++)
                                <div class="traveler-section">
                                    <h5>Child {{ $c }}</h5>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">First Name *</label>
                                            <input type="text" class="form-control" name="children[{{ $c }}][first_name]" placeholder="As on ID/passport" required>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Middle Name</label>
                                            <input type="text" class="form-control" name="children[{{ $c }}][middle_name]" placeholder="Optional">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label">Last Name *</label>
                                            <input type="text" class="form-control" name="children[{{ $c }}][last_name]" placeholder="As on ID/passport" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Date of Birth *</label>
                                            <input type="date" class="form-control" name="children[{{ $c }}][dob]" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Gender *</label>
                                            <select class="form-control" name="children[{{ $c }}][gender]" required>
                                                <option value="">Select</option>
                                                <option value="M">Male</option>
                                                <option value="F">Female</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </form>
                    </div>

                    @php
                        // Calculate prices for payment section
                        $basePrice = $package['total_price'] ?? 0;
                        $roomExtra = $package['room_extra_total'] ?? 0;
                        $taxes = round($basePrice * 0.12, 2);
                        $totalPrice = $basePrice + $taxes;
                        $kesRate = 129; // KES exchange rate
                        $kesAmount = round($totalPrice * $kesRate);
                        $bookingRef = 'VP-' . strtoupper(substr(md5(time()), 0, 8));
                    @endphp

                    <!-- Payment Method Section -->
                    <div class="checkout-card">
                        <h4><i class="ti ti-credit-card me-2"></i> Payment Method</h4>
                        
                        <!-- Payment Flow Info -->
                        <div class="alert alert-info py-2 mb-3" id="payment-flow-info">
                            <small>
                                <i class="ti ti-info-circle me-1"></i>
                                <span id="payment-flow-text">After clicking "Proceed to Payment", you'll be securely redirected to complete your card payment.</span>
                            </small>
                        </div>
                        
                        <!-- Hidden inputs for JS access -->
                        <input type="hidden" id="vacation-booking-ref" value="{{ $bookingRef }}">
                        <input type="hidden" id="vacation-total-price" value="{{ $totalPrice }}">
                        <input type="hidden" id="vacation-kes-amount" value="{{ $kesAmount }}">
                        
                        @include('partials.payment-methods', [
                            'bookingRef' => $bookingRef,
                            'totalAmount' => $totalPrice,
                            'currencySymbol' => '$',
                            'currencyCode' => 'USD',
                            'kesRate' => $kesRate,
                        ])
                    </div>

                    <!-- Questions Section -->
                    <div class="questions-section">
                        <h5><i class="ti ti-help-circle me-2"></i> Questions about your booking?</h5>
                        <p>Our travel specialists are available 24/7 to help with your vacation package.</p>
                        <div class="phone-number">
                            <i class="ti ti-phone me-2"></i> {{ $footerPhone }}
                        </div>
                        <div class="hours">Mon-Sun: 24 hours a day</div>
                    </div>
                </div>

                <!-- Right Column - Price Summary -->
                <div class="col-lg-4">
                    <div class="checkout-card" style="position: sticky; top: 100px;">
                        <h4><i class="ti ti-receipt me-2"></i> Price Summary</h4>
                        
                        @php
                            $basePrice = $package['total_price'] ?? 0;
                            $roomExtra = $package['room_extra_total'] ?? 0;
                            $taxes = round($basePrice * 0.12, 2);
                            $totalPrice = $basePrice + $taxes;
                        @endphp

                        <div class="price-breakdown-item">
                            <span>Flights ({{ $params['adults'] + $params['children'] }} travelers)</span>
                            <span>${{ number_format(($package['flight']['total_price'] ?? $basePrice * 0.6), 2) }}</span>
                        </div>
                        <div class="price-breakdown-item">
                            <span>Hotel ({{ $nights }} nights)</span>
                            <span>${{ number_format(($package['hotel']['total_price'] ?? $basePrice * 0.4), 2) }}</span>
                        </div>
                        @if($roomExtra > 0)
                            <div class="price-breakdown-item">
                                <span>Room Upgrade</span>
                                <span>${{ number_format($roomExtra, 2) }}</span>
                            </div>
                        @endif
                        <div class="price-breakdown-item">
                            <span>Taxes & Fees</span>
                            <span>${{ number_format($taxes, 2) }}</span>
                        </div>
                        @if(($package['savings'] ?? 0) > 0)
                            <div class="price-breakdown-item text-success">
                                <span>Package Savings</span>
                                <span>-${{ number_format($package['savings'], 2) }}</span>
                            </div>
                        @endif
                        
                        <div class="price-breakdown-total">
                            <span>Total</span>
                            <span>${{ number_format($totalPrice, 2) }}</span>
                        </div>

                        <button type="submit" form="checkoutForm" class="btn btn-complete-booking" id="mainSubmitBtn">
                            <i class="ti ti-lock me-2"></i> <span id="submitBtnText">Proceed to Payment</span>
                        </button>
                        
                        <!-- M-Pesa note: hidden by default, shown when M-Pesa selected -->
                        <div id="mpesa-submit-note" class="alert alert-success py-2 mt-3" style="display: none;">
                            <small>
                                <i class="ti ti-device-mobile me-1"></i>
                                <strong>M-Pesa Selected:</strong> Use the "Pay via M-Pesa" button in the payment section to complete your booking.
                            </small>
                        </div>

                        <div class="secure-badge">
                            <i class="ti ti-shield-check"></i>
                            <span>Secure checkout - Your information is protected</span>
                        </div>

                        <div class="mt-4 text-center">
                            <small class="text-muted">
                                By proceeding you agree to our 
                                <a href="#">Terms & Conditions</a> and 
                                <a href="#">Privacy Policy</a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<!-- Stripe.js for payment processing -->
<script src="https://js.stripe.com/v3/"></script>
<!-- Flutterwave Checkout Script -->
<script src="https://checkout.flutterwave.com/v3.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ===============================
    // STRIPE CARD ELEMENT INITIALIZATION
    // ===============================
    var stripePublicKey = '{{ env("STRIPE_KEY", "") }}';
    var stripe = null;
    var cardElement = null;
    var cardErrors = document.getElementById('stripe-card-errors');
    
    if (stripePublicKey && typeof Stripe !== 'undefined') {
        try {
            stripe = Stripe(stripePublicKey);
            var elements = stripe.elements();
            
            var style = {
                base: {
                    color: '#32325d',
                    fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                    fontSmoothing: 'antialiased',
                    fontSize: '16px',
                    '::placeholder': {
                        color: '#aab7c4'
                    }
                },
                invalid: {
                    color: '#fa755a',
                    iconColor: '#fa755a'
                }
            };
            
            var cardContainer = document.getElementById('stripe-card-element');
            if (cardContainer) {
                cardElement = elements.create('card', {style: style});
                cardElement.mount('#stripe-card-element');
                
                cardElement.on('change', function(event) {
                    if (cardErrors) {
                        cardErrors.textContent = event.error ? event.error.message : '';
                    }
                });
                console.log('Stripe card element initialized successfully');
            }
        } catch(e) {
            console.error('Stripe initialization error:', e);
        }
    }
    
    // Make stripe and cardElement available globally for the payment flow
    window.vacationStripe = stripe;
    window.vacationCardElement = cardElement;
    
    // ===============================
    // PAYMENT METHOD SWITCHING
    // ===============================
    var cardDetails = document.getElementById('card-details');
    var mpesaDetails = document.getElementById('mpesa-details');
    var paypalDetails = document.getElementById('paypal-details');
    var bankDetails = document.getElementById('bank-details');
    var flutterwaveDetails = document.getElementById('flutterwave-details');
    
    // UI elements for dynamic updates
    var mainSubmitBtn = document.getElementById('mainSubmitBtn');
    var submitBtnText = document.getElementById('submitBtnText');
    var mpesaSubmitNote = document.getElementById('mpesa-submit-note');
    var paymentFlowInfo = document.getElementById('payment-flow-info');
    var paymentFlowText = document.getElementById('payment-flow-text');
    
    // Payment method flow messages
    var flowMessages = {
        'card': 'After clicking "Proceed to Payment", you\'ll be securely redirected to Stripe to complete your card payment.',
        'paypal': 'After clicking "Proceed to Payment", you\'ll be redirected to PayPal to complete your payment.',
        'mpesa': 'Enter your M-Pesa phone number and click "Pay via M-Pesa" button below to receive the payment prompt on your phone.',
        'bank': 'After clicking "Confirm Booking", you\'ll see bank transfer details. Your booking will be confirmed once payment is received.',
        'flutterwave': 'After clicking "Proceed to Payment", you\'ll be redirected to Flutterwave to complete your payment.'
    };
    
    var buttonTexts = {
        'card': 'Proceed to Payment',
        'paypal': 'Proceed to PayPal',
        'mpesa': 'Review & Confirm Details',
        'bank': 'Confirm Booking',
        'flutterwave': 'Proceed to Payment'
    };
    
    function switchPaymentMethod(value) {
        if (cardDetails) cardDetails.style.display = 'none';
        if (mpesaDetails) mpesaDetails.style.display = 'none';
        if (paypalDetails) paypalDetails.style.display = 'none';
        if (bankDetails) bankDetails.style.display = 'none';
        if (flutterwaveDetails) flutterwaveDetails.style.display = 'none';
        
        if (value === 'card' && cardDetails) {
            cardDetails.style.display = 'block';
        } else if (value === 'mpesa' && mpesaDetails) {
            mpesaDetails.style.display = 'block';
        } else if (value === 'paypal' && paypalDetails) {
            paypalDetails.style.display = 'block';
        } else if (value === 'bank' && bankDetails) {
            bankDetails.style.display = 'block';
        } else if (value === 'flutterwave' && flutterwaveDetails) {
            flutterwaveDetails.style.display = 'block';
        }
        
        // Update flow info message
        if (paymentFlowText && flowMessages[value]) {
            paymentFlowText.textContent = flowMessages[value];
        }
        
        // Update button text
        if (submitBtnText && buttonTexts[value]) {
            submitBtnText.textContent = buttonTexts[value];
        }
        
        // Show/hide main button and M-Pesa note
        if (value === 'mpesa') {
            // For M-Pesa, hide main button and show note
            if (mainSubmitBtn) mainSubmitBtn.style.display = 'none';
            if (mpesaSubmitNote) mpesaSubmitNote.style.display = 'block';
        } else {
            // For other methods, show main button and hide note
            if (mainSubmitBtn) mainSubmitBtn.style.display = 'block';
            if (mpesaSubmitNote) mpesaSubmitNote.style.display = 'none';
        }
    }
    
    // Payment method button click handlers
    document.querySelectorAll('.payment-method-btn').forEach(function(label) {
        label.onclick = function(e) {
            var radioId = this.getAttribute('for');
            var radio = document.getElementById(radioId);
            if (radio) {
                radio.checked = true;
                switchPaymentMethod(radio.value);
            }
        };
    });
    
    document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
        radio.onchange = function() {
            switchPaymentMethod(this.value);
        };
    });
    
    // Initialize: set correct state based on currently selected payment method
    var initialPaymentMethod = document.querySelector('input[name="payment_method"]:checked');
    if (initialPaymentMethod) {
        switchPaymentMethod(initialPaymentMethod.value);
    }
    
    // ===============================
    // M-PESA STK PUSH INTEGRATION
    // ===============================
    var mpesaPhone = document.getElementById('mpesa-phone');
    var mpesaSendBtn = document.getElementById('mpesa-send-stk');
    var mpesaStepPhone = document.getElementById('mpesa-step-phone');
    var mpesaStepWaiting = document.getElementById('mpesa-step-waiting');
    var mpesaStepComplete = document.getElementById('mpesa-step-complete');
    var mpesaStepFailed = document.getElementById('mpesa-step-failed');
    var mpesaDisplayPhone = document.getElementById('mpesa-display-phone');
    var mpesaTimer = document.getElementById('mpesa-timer');
    var mpesaProgress = document.getElementById('mpesa-progress');
    var mpesaRetryBtn = document.getElementById('mpesa-retry');
    
    var mpesaTimerInterval = null;
    var mpesaPollInterval = null;
    
    if (mpesaPhone) {
        mpesaPhone.addEventListener('input', function(e) {
            var value = e.target.value.replace(/\D/g, '');
            e.target.value = value.substring(0, 9);
        });
    }
    
    // M-Pesa: Store booking ID once created
    var mpesaBookingId = null;
    
    if (mpesaSendBtn) {
        mpesaSendBtn.addEventListener('click', async function() {
            var phone = mpesaPhone.value.trim();
            
            if (phone.length !== 9) {
                alert('Please enter a valid 9-digit phone number');
                return;
            }
            
            // Validate the form first
            var form = document.getElementById('checkoutForm');
            var requiredFields = form.querySelectorAll('[required]');
            var isValid = true;
            
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                alert('Please fill in all required traveler details before proceeding with payment.');
                return;
            }
            
            var formattedPhone = '+254 ' + phone.substring(0, 3) + ' ' + phone.substring(3, 6) + ' ' + phone.substring(6);
            if (mpesaDisplayPhone) mpesaDisplayPhone.textContent = formattedPhone;
            
            mpesaSendBtn.disabled = true;
            mpesaSendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Creating booking...';
            
            try {
                // STEP 1: Create booking first (same as Stripe/PayPal flow)
                var formData = new FormData(form);
                formData.append('package_id', '{{ $params['package_id'] ?? '' }}');
                formData.append('origin', '{{ $params['origin'] ?? '' }}');
                formData.append('destination', '{{ $params['destination'] ?? '' }}');
                formData.append('departure_date', '{{ $params['departure_date'] ?? '' }}');
                formData.append('return_date', '{{ $params['return_date'] ?? '' }}');
                formData.append('adults', '{{ $params['adults'] ?? 2 }}');
                formData.append('children', '{{ $params['children'] ?? 0 }}');
                formData.append('rooms', '{{ $params['rooms'] ?? 1 }}');
                formData.append('room_type', '{{ $params['room_type'] ?? '' }}');
                formData.append('total_price', document.getElementById('vacation-total-price')?.value || '0');
                formData.append('payment_method', 'mpesa');
                
                var bookingResponse = await fetch('{{ route('vacation-packages.process-booking') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                
                var bookingData = await bookingResponse.json();
                
                if (!bookingData.success) {
                    throw new Error(bookingData.message || 'Failed to create booking');
                }
                
                mpesaBookingId = bookingData.booking_id;
                
                // STEP 2: Now send STK Push with the booking ID
                mpesaSendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending to phone...';
                
                var stkResponse = await fetch('{{ route("mpesa.stk-push") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        phone: '254' + phone,
                        amount: document.getElementById('mpesa-kes-amount').value,
                        booking_id: mpesaBookingId,
                        booking_reference: bookingData.booking_reference || mpesaBookingId,
                        account_reference: bookingData.booking_reference || mpesaBookingId
                    })
                });
                
                var stkData = await stkResponse.json();
                
                if (stkData.success) {
                    var checkoutIdInput = document.getElementById('mpesa-checkout-id');
                    if (checkoutIdInput) checkoutIdInput.value = stkData.checkout_request_id;
                    if (mpesaStepPhone) mpesaStepPhone.style.display = 'none';
                    if (mpesaStepWaiting) mpesaStepWaiting.style.display = 'block';
                    startMpesaTimer(120, stkData.checkout_request_id, mpesaBookingId);
                } else {
                    throw new Error(stkData.message || 'Failed to send STK Push');
                }
                
            } catch (error) {
                console.error('M-Pesa Error:', error);
                showMpesaError('Error', error.message || 'Failed to process. Please try again.');
                mpesaSendBtn.disabled = false;
                mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Pay via M-Pesa';
            }
        });
    }
    
    function startMpesaTimer(seconds, checkoutRequestId, bookingId) {
        var remaining = seconds;
        if (mpesaTimer) mpesaTimer.textContent = remaining;
        if (mpesaProgress) mpesaProgress.style.width = '100%';
        
        mpesaPollInterval = setInterval(function() {
            checkMpesaPaymentStatus(checkoutRequestId, bookingId);
        }, 5000);
        
        mpesaTimerInterval = setInterval(function() {
            remaining--;
            if (mpesaTimer) mpesaTimer.textContent = remaining;
            if (mpesaProgress) mpesaProgress.style.width = ((remaining / seconds) * 100) + '%';
            
            if (remaining <= 0) {
                clearInterval(mpesaTimerInterval);
                clearInterval(mpesaPollInterval);
                checkMpesaPaymentStatus(checkoutRequestId, bookingId, true);
            }
        }, 1000);
    }
    
    function checkMpesaPaymentStatus(checkoutRequestId, bookingId, isFinal) {
        fetch('{{ route("mpesa.query") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ checkout_request_id: checkoutRequestId })
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success && data.status === 'completed') {
                clearInterval(mpesaTimerInterval);
                clearInterval(mpesaPollInterval);
                
                if (mpesaStepWaiting) mpesaStepWaiting.style.display = 'none';
                if (mpesaStepComplete) mpesaStepComplete.style.display = 'block';
                
                var txIdEl = document.getElementById('mpesa-transaction-id');
                if (txIdEl) txIdEl.textContent = data.transaction_id || checkoutRequestId;
                
                var confirmedInput = document.getElementById('mpesa-confirmed');
                if (confirmedInput) confirmedInput.value = '1';
                
                // Redirect to confirmation page (booking already created, webhook will finalize)
                setTimeout(function() {
                    window.location.href = '{{ url('vacation-packages/confirmation') }}?booking_id=' + bookingId + '&payment_success=1';
                }, 2000);
            } else if (isFinal) {
                showMpesaError('Payment Timeout', 'The payment request has timed out. Please try again.');
            }
        })
        .catch(function(error) {
            console.error('M-Pesa query error:', error);
            if (isFinal) {
                showMpesaError('Connection Error', 'Could not verify payment status.');
            }
        });
    }
    
    function showMpesaError(title, message) {
        if (mpesaStepPhone) mpesaStepPhone.style.display = 'none';
        if (mpesaStepWaiting) mpesaStepWaiting.style.display = 'none';
        if (mpesaStepComplete) mpesaStepComplete.style.display = 'none';
        if (mpesaStepFailed) mpesaStepFailed.style.display = 'block';
        
        var errorTitle = document.getElementById('mpesa-error-title');
        var errorMessage = document.getElementById('mpesa-error-message');
        if (errorTitle) errorTitle.textContent = title;
        if (errorMessage) errorMessage.textContent = message;
    }
    
    if (mpesaRetryBtn) {
        mpesaRetryBtn.addEventListener('click', function() {
            clearInterval(mpesaTimerInterval);
            clearInterval(mpesaPollInterval);
            
            if (mpesaStepFailed) mpesaStepFailed.style.display = 'none';
            if (mpesaStepPhone) mpesaStepPhone.style.display = 'block';
            
            mpesaSendBtn.disabled = false;
            mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Pay via M-Pesa';
            mpesaPhone.value = '';
        });
    }
    // Countdown Timer
    let timeRemaining = 15 * 60; // 15 minutes in seconds
    const timerElement = document.getElementById('bookingTimer');
    
    function updateTimer() {
        const minutes = Math.floor(timeRemaining / 60);
        const seconds = timeRemaining % 60;
        timerElement.textContent = 
            String(minutes).padStart(2, '0') + ':' + 
            String(seconds).padStart(2, '0');
        
        if (timeRemaining <= 0) {
            clearInterval(timerInterval);
            timerElement.textContent = '00:00';
            timerElement.parentElement.classList.remove('booking-timer-banner');
            timerElement.parentElement.style.background = '#dc3545';
            timerElement.parentElement.querySelector('.timer-text:last-of-type').textContent = 
                '- Your session has expired. Please refresh to continue.';
        } else if (timeRemaining <= 120) {
            // Less than 2 minutes - make it red
            timerElement.parentElement.style.background = 'linear-gradient(90deg, #dc3545 0%, #ff6b6b 100%)';
        } else if (timeRemaining <= 300) {
            // Less than 5 minutes - make it orange
            timerElement.parentElement.style.background = 'linear-gradient(90deg, #ff6b35 0%, #dc3545 100%)';
        }
        
        timeRemaining--;
    }
    
    updateTimer();
    const timerInterval = setInterval(updateTimer, 1000);

    // Cascading Country/State/City dropdowns
    const countrySelect = document.getElementById('countrySelect');
    const stateSelect = document.getElementById('stateSelect');
    const citySelect = document.getElementById('citySelect');
    
    if (countrySelect && stateSelect && citySelect) {
        // Load states when country changes
        countrySelect.addEventListener('change', function() {
            const countryId = this.value;
            stateSelect.innerHTML = '<option value="">Loading states...</option>';
            citySelect.innerHTML = '<option value="">Select City</option>';
            
            if (!countryId) {
                stateSelect.innerHTML = '<option value="">Select State/Province</option>';
                return;
            }
            
            // Find the country's database ID from the countries array
            const countryCode = this.value;
            
            // Fetch states by country code
            fetch(`{{ url('admin-settings/states') }}/${countryId}`)
                .then(response => response.json())
                .then(states => {
                    stateSelect.innerHTML = '<option value="">Select State/Province</option>';
                    states.forEach(state => {
                        const option = document.createElement('option');
                        option.value = state.id;
                        option.textContent = state.name;
                        option.dataset.stateCode = state.code || '';
                        stateSelect.appendChild(option);
                    });
                    
                    // If no states found, allow manual entry
                    if (states.length === 0) {
                        const option = document.createElement('option');
                        option.value = 'manual';
                        option.textContent = '-- Enter manually --';
                        stateSelect.appendChild(option);
                    }
                })
                .catch(error => {
                    console.error('Error fetching states:', error);
                    stateSelect.innerHTML = '<option value="">Select State/Province</option>';
                });
        });
        
        // Load cities when state changes
        stateSelect.addEventListener('change', function() {
            const stateId = this.value;
            citySelect.innerHTML = '<option value="">Loading cities...</option>';
            
            if (!stateId || stateId === 'manual') {
                citySelect.innerHTML = '<option value="">Select City</option>';
                // If manual entry, convert city dropdown to input
                if (stateId === 'manual') {
                    const cityContainer = citySelect.parentElement;
                    const input = document.createElement('input');
                    input.type = 'text';
                    input.className = 'form-control';
                    input.name = 'address[city]';
                    input.placeholder = 'Enter city name';
                    input.required = true;
                    cityContainer.replaceChild(input, citySelect);
                }
                return;
            }
            
            fetch(`{{ url('admin-settings/cities') }}/${stateId}`)
                .then(response => response.json())
                .then(cities => {
                    citySelect.innerHTML = '<option value="">Select City</option>';
                    cities.forEach(city => {
                        const option = document.createElement('option');
                        option.value = city.name;
                        option.textContent = city.name;
                        citySelect.appendChild(option);
                    });
                    
                    // If no cities found, allow manual entry
                    if (cities.length === 0) {
                        const option = document.createElement('option');
                        option.value = 'manual';
                        option.textContent = '-- Enter manually --';
                        citySelect.appendChild(option);
                    }
                })
                .catch(error => {
                    console.error('Error fetching cities:', error);
                    citySelect.innerHTML = '<option value="">Select City</option>';
                });
        });
        
        // Handle city manual entry
        citySelect.addEventListener('change', function() {
            if (this.value === 'manual') {
                const cityContainer = this.parentElement;
                const input = document.createElement('input');
                input.type = 'text';
                input.className = 'form-control';
                input.name = 'address[city]';
                input.placeholder = 'Enter city name';
                input.required = true;
                input.id = 'cityInput';
                cityContainer.replaceChild(input, this);
            }
        });
        
        // Trigger initial load for US (default selected)
        if (countrySelect.value) {
            countrySelect.dispatchEvent(new Event('change'));
        }
    }

    // Get selected payment method
    function getSelectedPaymentMethod() {
        const selected = document.querySelector('input[name="payment_method"]:checked');
        return selected ? selected.value : 'card';
    }

    // Form validation and submission
    const form = document.getElementById('checkoutForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Basic validation
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                alert('Please fill in all required fields.');
                return;
            }

            // Get payment method
            const paymentMethod = getSelectedPaymentMethod();
            
            // Show loading state - button may be outside form with form="checkoutForm" attribute
            const submitBtn = form.querySelector('button[type="submit"]') || document.querySelector('button[form="checkoutForm"]');
            let originalBtnText = '';
            if (submitBtn) {
                originalBtnText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="ti ti-loader ti-spin me-2"></i> Processing...';
                submitBtn.disabled = true;
            }
            
            // Collect form data
            const formData = new FormData(form);
            
            // Add package details from session/URL
            formData.append('package_id', '{{ $params['package_id'] ?? '' }}');
            formData.append('origin', '{{ $params['origin'] ?? '' }}');
            formData.append('destination', '{{ $params['destination'] ?? '' }}');
            formData.append('departure_date', '{{ $params['departure_date'] ?? '' }}');
            formData.append('return_date', '{{ $params['return_date'] ?? '' }}');
            formData.append('adults', '{{ $params['adults'] ?? 2 }}');
            formData.append('children', '{{ $params['children'] ?? 0 }}');
            formData.append('rooms', '{{ $params['rooms'] ?? 1 }}');
            formData.append('room_type', '{{ $params['room_type'] ?? '' }}');
            formData.append('total_price', '{{ $totalPrice ?? 0 }}');
            formData.append('payment_method', paymentMethod);
            
            // Step 1: Create booking first
            fetch('{{ route('vacation-packages.process-booking') }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const bookingId = data.booking_id;
                    const totalAmount = {{ round($totalPrice * 100) }}; // Amount in cents
                    
                    // Step 2: Process payment based on selected method
                    if (paymentMethod === 'card') {
                        // Stripe payment - redirect to Stripe Checkout
                        processStripePayment(bookingId, totalAmount, originalBtnText, submitBtn);
                    } else if (paymentMethod === 'paypal') {
                        // PayPal payment
                        processPayPalPayment(bookingId, totalAmount, originalBtnText, submitBtn);
                    } else if (paymentMethod === 'mpesa') {
                        // M-Pesa - handled by payment-methods partial
                        alert('M-Pesa payment: Please check your phone for the STK push notification.');
                        if (submitBtn) {
                            submitBtn.innerHTML = originalBtnText;
                            submitBtn.disabled = false;
                        }
                    } else {
                        // Default: go to confirmation (for demo/testing purposes)
                        window.location.href = data.redirect_url || '{{ route('vacation-packages.confirmation') }}?booking_id=' + bookingId;
                    }
                } else {
                    alert(data.message || 'An error occurred while processing your booking. Please try again.');
                    if (submitBtn) {
                        submitBtn.innerHTML = originalBtnText;
                        submitBtn.disabled = false;
                    }
                }
            })
            .catch(error => {
                console.error('Booking error:', error);
                alert('An error occurred while processing your booking. Please try again.');
                if (submitBtn) {
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;
                }
            });
        });
    }

    // Stripe Payment Processing
    function processStripePayment(bookingId, amountCents, originalBtnText, submitBtn) {
        fetch('{{ route('payment.stripe.create') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                amount: amountCents,
                currency: 'usd',
                description: 'Vacation Package Booking #' + bookingId,
                booking_id: bookingId,
                success_url: '{{ url('vacation-packages/confirmation') }}?booking_id=' + bookingId + '&payment_success=1',
                cancel_url: window.location.href + '&payment_cancelled=1'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.id) {
                // Redirect to Stripe Checkout
                const stripe = Stripe('{{ env('STRIPE_KEY') }}');
                stripe.redirectToCheckout({ sessionId: data.id });
            } else {
                alert(data.error || 'Unable to process payment. Please try again.');
                if (submitBtn) {
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;
                }
            }
        })
        .catch(error => {
            console.error('Stripe error:', error);
            alert('Payment processing failed. Please try again.');
            if (submitBtn) {
                submitBtn.innerHTML = originalBtnText;
                submitBtn.disabled = false;
            }
        });
    }

    // PayPal Payment Processing
    function processPayPalPayment(bookingId, amountCents, originalBtnText, submitBtn) {
        fetch('{{ route('payment.paypal.create') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                amount: amountCents,
                currency: 'USD',
                booking_id: bookingId,
                success_url: '{{ url('vacation-packages/confirmation') }}?booking_id=' + bookingId + '&payment_success=1',
                cancel_url: window.location.href + '&payment_cancelled=1'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.redirect_url) {
                // Redirect to PayPal
                window.location.href = data.redirect_url;
            } else {
                alert(data.error || 'Unable to process PayPal payment. Please try again.');
                if (submitBtn) {
                    submitBtn.innerHTML = originalBtnText;
                    submitBtn.disabled = false;
                }
            }
        })
        .catch(error => {
            console.error('PayPal error:', error);
            alert('Payment processing failed. Please try again.');
            if (submitBtn) {
                submitBtn.innerHTML = originalBtnText;
                submitBtn.disabled = false;
            }
        });
    }

    // Seat Selection Click Handler
    document.querySelectorAll('.btn-select-seats').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const flightType = this.getAttribute('data-flight');
            alert('Seat selection for ' + flightType + ' flight will be implemented. This opens a seat map modal.');
            // TODO: Implement seat selection modal/page
        });
    });
});

// Toggle expandable sections
function toggleExpand(btn) {
    const content = btn.nextElementSibling;
    const icon = btn.querySelector('i');
    
    if (content.classList.contains('show')) {
        content.classList.remove('show');
        icon.classList.remove('ti-minus-circle');
        icon.classList.add('ti-plus-circle');
        btn.innerHTML = '<i class="ti ti-plus-circle"></i> Add Loyalty Program & TSA Information';
    } else {
        content.classList.add('show');
        icon.classList.remove('ti-plus-circle');
        icon.classList.add('ti-minus-circle');
        btn.innerHTML = '<i class="ti ti-minus-circle"></i> Hide Loyalty Program & TSA Information';
    }
}
</script>

@if(!empty($googlePlacesApiKey))
<!-- Google Places Autocomplete -->
<script src="https://maps.googleapis.com/maps/api/js?key={{ $googlePlacesApiKey }}&libraries=places&callback=initAutocomplete" async defer></script>
<script>
let addressAutocomplete;

function initAutocomplete() {
    const streetInput = document.getElementById('streetAddressInput');
    
    if (!streetInput) return;
    
    // Initialize autocomplete with address type restrictions
    addressAutocomplete = new google.maps.places.Autocomplete(streetInput, {
        types: ['address'],
        componentRestrictions: { country: ['us', 'ca', 'mx', 'gb', 'au', 'jm', 'bs', 'do', 'aw'] }, // Common travel countries
        fields: ['address_components', 'formatted_address', 'geometry']
    });
    
    // Update country restrictions when country dropdown changes
    const countrySelect = document.getElementById('countrySelect');
    if (countrySelect) {
        countrySelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const countryCode = selectedOption.dataset.code;
            
            if (countryCode) {
                addressAutocomplete.setComponentRestrictions({
                    country: countryCode.toLowerCase()
                });
            }
        });
    }
    
    // Handle place selection
    addressAutocomplete.addListener('place_changed', function() {
        const place = addressAutocomplete.getPlace();
        
        if (!place.address_components) {
            console.log('No address details available');
            return;
        }
        
        // Parse address components
        let streetNumber = '';
        let route = '';
        let city = '';
        let state = '';
        let stateShort = '';
        let country = '';
        let countryShort = '';
        let postalCode = '';
        
        for (const component of place.address_components) {
            const type = component.types[0];
            
            switch (type) {
                case 'street_number':
                    streetNumber = component.long_name;
                    break;
                case 'route':
                    route = component.long_name;
                    break;
                case 'locality':
                case 'postal_town':
                    city = component.long_name;
                    break;
                case 'administrative_area_level_1':
                    state = component.long_name;
                    stateShort = component.short_name;
                    break;
                case 'country':
                    country = component.long_name;
                    countryShort = component.short_name;
                    break;
                case 'postal_code':
                    postalCode = component.long_name;
                    break;
            }
        }
        
        // Set street address
        const fullStreet = streetNumber ? `${streetNumber} ${route}` : route;
        streetInput.value = fullStreet;
        
        // Try to auto-select country if it matches
        const countrySelectEl = document.getElementById('countrySelect');
        if (countrySelectEl && countryShort) {
            const countryOptions = countrySelectEl.options;
            for (let i = 0; i < countryOptions.length; i++) {
                if (countryOptions[i].dataset.code === countryShort) {
                    countrySelectEl.value = countryOptions[i].value;
                    // Trigger change to load states
                    countrySelectEl.dispatchEvent(new Event('change'));
                    
                    // Wait for states to load, then try to match state
                    setTimeout(() => {
                        autoSelectState(state, stateShort, city);
                    }, 800);
                    break;
                }
            }
        }
        
        // Set ZIP code
        const zipInput = document.querySelector('input[name="address[zip]"]');
        if (zipInput && postalCode) {
            zipInput.value = postalCode;
        }
    });
}

function autoSelectState(stateName, stateShort, cityName) {
    const stateSelect = document.getElementById('stateSelect');
    if (!stateSelect) return;
    
    const stateOptions = stateSelect.options;
    for (let i = 0; i < stateOptions.length; i++) {
        const optionText = stateOptions[i].textContent.trim();
        const optionCode = stateOptions[i].dataset.stateCode;
        
        // Match by name or code
        if (optionText === stateName || optionCode === stateShort) {
            stateSelect.value = stateOptions[i].value;
            // Trigger change to load cities
            stateSelect.dispatchEvent(new Event('change'));
            
            // Wait for cities to load, then try to match city
            setTimeout(() => {
                autoSelectCity(cityName);
            }, 800);
            break;
        }
    }
}

function autoSelectCity(cityName) {
    const citySelect = document.getElementById('citySelect');
    if (!citySelect) return;
    
    const cityOptions = citySelect.options;
    for (let i = 0; i < cityOptions.length; i++) {
        if (cityOptions[i].textContent.trim() === cityName || cityOptions[i].value === cityName) {
            citySelect.value = cityOptions[i].value;
            break;
        }
    }
    
    // If city not found in dropdown, check if there's a manual input
    if (citySelect.value !== cityName) {
        const cityInput = document.getElementById('cityInput');
        if (cityInput) {
            cityInput.value = cityName;
        }
    }
}
</script>
@endif
@endpush
