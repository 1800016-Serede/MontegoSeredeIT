<?php 
$page="vacation-packages"; 
use App\Services\GooglePlacesService;

// Calculate nights
$departureDate = \Carbon\Carbon::parse($params['departure_date']);
$returnDate = \Carbon\Carbon::parse($params['return_date']);
$nights = $departureDate->diffInDays($returnDate);

// Get hotel and flight data
$hotel = $package['hotel'] ?? [];
$flight = $package['flight'] ?? [];

// Get outbound and return flights
$outboundFlight = $flight['outbound'] ?? $flight;
$returnFlight = $flight['return'] ?? null;

// Room selection data - use package data set by controller
$roomType = $package['room_type'] ?? $params['room_type'] ?? 'Standard Room';
$roomExtra = floatval($package['room_extra_per_night'] ?? $params['room_extra'] ?? 0);

// Calculate prices - use the package total which already includes room extra
$totalPrice = $package['total_price'] ?? 0;
$pricePerPerson = ($params['adults'] + $params['children']) > 0 
    ? $totalPrice / ($params['adults'] + $params['children']) 
    : $totalPrice;

// Determine current step
$currentStep = session('flight_confirmation_step', 'departure');
$departureConfirmed = session('departure_flight_confirmed', false);
$returnConfirmed = session('return_flight_confirmed', false);
?>
@extends('layout.mainlayout')

@push('styles')
<style>
/* Hero Section */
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

/* Itinerary Summary */
.itinerary-summary {
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    margin: 20px 0;
}

.itinerary-header {
    padding: 15px 20px;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
}

.itinerary-header h5 {
    margin: 0;
    font-size: 14px;
    color: #1a3a5c;
    font-weight: 600;
}

.itinerary-header i {
    color: #1a3a5c;
    transition: transform 0.3s ease;
}

.itinerary-header.collapsed i {
    transform: rotate(-180deg);
}

.itinerary-body {
    padding: 20px;
}

.itinerary-section {
    border-right: 1px solid #e0e0e0;
    padding-right: 20px;
}

.itinerary-section:last-child {
    border-right: none;
    padding-right: 0;
}

.itinerary-section-title {
    font-size: 12px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.itinerary-section-title a {
    color: #1a3a5c;
    font-size: 12px;
    text-decoration: none;
}

.itinerary-section-title a:hover {
    text-decoration: underline;
}

.flight-info {
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.flight-info:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.airline-logo {
    font-size: 11px;
    color: #0033a0;
    font-weight: 600;
    margin-bottom: 5px;
}

.flight-route {
    font-size: 14px;
    font-weight: 600;
    color: #1a3a5c;
    margin-bottom: 3px;
}

.flight-times {
    font-size: 13px;
    color: #666;
    margin-bottom: 3px;
}

.flight-details {
    font-size: 12px;
    color: #888;
}

.hotel-info h6 {
    font-size: 15px;
    font-weight: 600;
    color: #1a3a5c;
    margin-bottom: 5px;
}

.hotel-info p {
    font-size: 13px;
    color: #666;
    margin-bottom: 3px;
}

/* Upsell Cards */
.upsell-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    height: 100%;
}

.upsell-card h6 {
    font-size: 16px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 15px;
}

.upsell-card img {
    max-height: 60px;
    margin-bottom: 15px;
}

.upsell-card .btn {
    border: 1px solid #1a3a5c;
    color: #1a3a5c;
    font-size: 13px;
    padding: 8px 20px;
}

.upsell-card .btn:hover {
    background: #1a3a5c;
    color: white;
}

/* Protection Banner */
.protection-banner {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 20px;
    background: #f0f7ff;
    border-radius: 8px;
    margin: 15px 0;
}

.protection-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #4a90d9 0%, #1a5fb4 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.protection-icon i {
    color: white;
    font-size: 24px;
}

.protection-text {
    font-size: 14px;
    color: #1a3a5c;
}

/* Bottom Bar */
.itinerary-bottom-bar {
    padding: 15px 20px;
    border-top: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.cancel-policy-link {
    color: #1a3a5c;
    text-decoration: underline;
    font-size: 13px;
}

.price-guarantee {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #1a3a5c;
    font-size: 13px;
    font-weight: 500;
}

.price-guarantee i {
    color: #28a745;
}

.total-price {
    font-size: 14px;
    color: #666;
}

.total-price strong {
    font-size: 18px;
    color: #1a3a5c;
}

.btn-checkout {
    background: #1a3a5c;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 14px;
}

.btn-checkout:hover {
    background: #CF3425;
    color: white;
}

.btn-checkout:disabled {
    background: #ccc;
    cursor: not-allowed;
}

/* Flight Selection Section */
.flight-selection-section {
    padding: 30px 0;
}

.flight-selection-title {
    font-size: 28px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 5px;
}

.flight-selection-subtitle {
    font-size: 16px;
    color: #666;
    margin-bottom: 20px;
}

.travel-notice {
    background: #e8f4fd;
    padding: 12px 20px;
    border-radius: 6px;
    margin-bottom: 25px;
    font-size: 13px;
    color: #1a5fb4;
}

.travel-notice a {
    color: #1a3a5c;
    font-weight: 600;
}

/* Filters Sidebar */
.filters-sidebar {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 20px;
}

.filters-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.filters-header h5 {
    font-size: 18px;
    font-weight: 700;
    color: #1a3a5c;
    margin: 0;
}

.filters-count {
    font-size: 13px;
    color: #666;
}

.reset-filters {
    color: #1a3a5c;
    text-decoration: none;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.reset-filters:hover {
    text-decoration: underline;
}

.filter-group {
    padding: 20px 0;
    border-top: 1px solid #eee;
}

.filter-group h6 {
    font-size: 14px;
    font-weight: 600;
    color: #1a3a5c;
    margin-bottom: 15px;
}

.filter-label {
    font-size: 13px;
    color: #666;
    margin-bottom: 5px;
}

/* Sort Tabs */
.sort-tabs {
    display: flex;
    gap: 5px;
    margin-bottom: 20px;
    flex-wrap: wrap;
    border-bottom: 1px solid #e0e0e0;
    padding-bottom: 15px;
}

.sort-tab {
    padding: 8px 15px;
    font-size: 13px;
    color: #666;
    background: transparent;
    border: none;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    transition: all 0.2s ease;
}

.sort-tab:hover {
    color: #1a3a5c;
}

.sort-tab.active {
    color: #1a3a5c;
    font-weight: 600;
    border-bottom-color: #1a3a5c;
}

/* Flight Card */
.flight-card {
    background: white;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    margin-bottom: 15px;
    overflow: hidden;
    transition: all 0.2s ease;
}

.flight-card:hover {
    border-color: #1a3a5c;
}

.flight-card.selected {
    border-color: #1a3a5c;
    box-shadow: 0 0 0 1px #1a3a5c;
}

.flight-card-body {
    display: flex;
    padding: 20px;
}

.flight-card-main {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 30px;
}

.flight-airline {
    min-width: 60px;
}

.flight-airline-logo {
    font-size: 11px;
    color: #0033a0;
    font-weight: 700;
    text-transform: lowercase;
}

.flight-times-block {
    display: flex;
    align-items: center;
    gap: 20px;
    flex: 1;
}

.flight-time {
    text-align: center;
}

.flight-time-value {
    font-size: 20px;
    font-weight: 700;
    color: #1a3a5c;
}

.flight-time-airport {
    font-size: 13px;
    color: #888;
}

.flight-line {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
}

.flight-line-bar {
    width: 100%;
    height: 2px;
    background: #e0e0e0;
    position: relative;
}

.flight-line-bar::before,
.flight-line-bar::after {
    content: '';
    position: absolute;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #1a3a5c;
    top: 50%;
    transform: translateY(-50%);
}

.flight-line-bar::before {
    left: 0;
}

.flight-line-bar::after {
    right: 0;
}

.flight-stops {
    font-size: 13px;
    color: #666;
    margin-top: 5px;
}

.flight-duration-block {
    text-align: center;
    min-width: 80px;
}

.flight-duration-value {
    font-size: 14px;
    color: #666;
}

.flight-duration-value i {
    margin-right: 5px;
}

.flight-card-price {
    min-width: 180px;
    padding-left: 20px;
    border-left: 1px solid #e0e0e0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-end;
}

.flight-selected-badge {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #28a745;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 5px;
}

.flight-price-label {
    font-size: 12px;
    color: #888;
}

.flight-price-value {
    font-size: 24px;
    font-weight: 800;
    color: #1a3a5c;
}

.flight-price-sub {
    font-size: 12px;
    color: #888;
}

.flight-total-price {
    font-size: 13px;
    color: #666;
    margin-top: 5px;
}

.flight-points {
    font-size: 12px;
    color: #888;
    margin-top: 3px;
}

.btn-keep-flight {
    background: #1a3a5c;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 13px;
    margin-top: 10px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn-keep-flight:hover {
    background: #CF3425;
    color: white;
}

.flight-card-details {
    padding: 0 20px 15px;
}

.flight-number {
    font-size: 13px;
    color: #666;
    margin-bottom: 5px;
}

.flight-savings {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #e8f5e9;
    color: #28a745;
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.view-details-link {
    display: inline-block;
    margin-top: 10px;
    color: #1a3a5c;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
}

.view-details-link:hover {
    text-decoration: underline;
}

/* Benefits Section */
.benefits-section {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 25px;
    margin-top: 25px;
}

.benefits-title {
    text-align: center;
    font-size: 18px;
    font-weight: 600;
    color: #1a3a5c;
    margin-bottom: 25px;
}

.benefits-title i {
    color: #ffc107;
}

.benefit-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
}

.benefit-icon {
    width: 40px;
    height: 40px;
    background: #f0f7ff;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.benefit-icon i {
    color: #1a3a5c;
    font-size: 20px;
}

.benefit-text {
    font-size: 13px;
    color: #1a3a5c;
}

.benefit-text sup {
    font-size: 10px;
}

/* Responsive */
@media (max-width: 991px) {
    .flight-card-body {
        flex-direction: column;
        gap: 20px;
    }
    
    .flight-card-price {
        border-left: none;
        border-top: 1px solid #e0e0e0;
        padding-left: 0;
        padding-top: 20px;
        align-items: flex-start;
    }
    
    .itinerary-section {
        border-right: none;
        border-bottom: 1px solid #e0e0e0;
        padding-right: 0;
        padding-bottom: 15px;
        margin-bottom: 15px;
    }
}
</style>
@endpush

@section('content')

    <!-- Hero Section with Booking Flow -->
    <section class="vacation-packages-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 text-center text-lg-start mb-3 mb-lg-0">
                    <span class="hero-deal-badge" style="display: inline-block; background: #CF3425; color: white; padding: 5px 15px; border-radius: 50px; font-size: 12px; font-weight: 600; margin-bottom: 10px;">
                        <i class="ti ti-plane me-1"></i> Confirm Your Flights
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
                        
                        <div class="booking-step active">
                            <div class="booking-step-icon">
                                <i class="ti ti-plane"></i>
                            </div>
                            <span class="booking-step-label">Confirm Flights</span>
                        </div>
                        
                        <div class="booking-step-connector"></div>
                        
                        <div class="booking-step">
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

    <div class="container">
        <!-- Trip Summary Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 py-3" style="border-bottom: 1px solid #e0e0e0;">
            <div style="font-size: 14px; color: #1a3a5c;">
                Your trip: <strong>{{ $params['origin'] }}</strong> to <strong>{{ $destination['name'] ?? $params['destination'] }} ({{ $params['destination'] }})</strong> | 
                {{ \Carbon\Carbon::parse($params['departure_date'])->format('m/d/y') }} - {{ \Carbon\Carbon::parse($params['return_date'])->format('m/d/y') }} | 
                {{ $params['adults'] + $params['children'] }} {{ ($params['adults'] + $params['children']) > 1 ? 'Adults' : 'Adult' }}
            </div>
            <a href="{{ route('montego-vacations') }}" class="btn btn-outline-primary btn-sm">
                <i class="ti ti-search me-1"></i> Modify search
            </a>
        </div>

        <!-- Collapsible Itinerary Summary -->
        <div class="itinerary-summary">
            <div class="itinerary-header" data-bs-toggle="collapse" data-bs-target="#itineraryContent">
                <h5><i class="ti ti-chevron-down me-2"></i> Hide Itinerary</h5>
            </div>
            
            <div class="collapse show" id="itineraryContent">
                <div class="itinerary-body">
                    <div class="row">
                        <!-- Flights Column -->
                        <div class="col-lg-4">
                            <div class="itinerary-section">
                                <div class="itinerary-section-title">
                                    <span>Flights</span>
                                    <a href="#flight-selection">Change</a>
                                </div>
                                
                                <!-- Outbound Flight -->
                                <div class="flight-info">
                                    <div class="airline-logo">
                                        {{ $outboundFlight['airline'] ?? 'Airline' }}
                                    </div>
                                    <div class="flight-route">
                                        {{ $outboundFlight['origin'] ?? $params['origin'] }} → {{ $outboundFlight['destination'] ?? $params['destination'] }}
                                    </div>
                                    <div class="flight-times">
                                        <i class="ti ti-plane-departure"></i> {{ $outboundFlight['departure_time'] ?? '10:00 AM' }} - {{ \Carbon\Carbon::parse($params['departure_date'])->format('D, m/d/y') }}
                                    </div>
                                    <div class="flight-times">
                                        <i class="ti ti-plane-arrival"></i> {{ $outboundFlight['arrival_time'] ?? '1:00 PM' }} - {{ \Carbon\Carbon::parse($params['departure_date'])->format('D, m/d/y') }}
                                    </div>
                                    <div class="flight-details">
                                        Total Travel Time: {{ $outboundFlight['duration'] ?? '3h 00m' }}<br>
                                        {{ $outboundFlight['stops'] ?? 0 }} {{ ($outboundFlight['stops'] ?? 0) == 0 ? 'Nonstop' : 'Stop(s)' }}, {{ $outboundFlight['cabin_class'] ?? 'Economy' }}
                                    </div>
                                </div>
                                
                                <!-- Return Flight -->
                                @if($returnFlight || true)
                                <div class="flight-info">
                                    <div class="airline-logo">
                                        {{ $returnFlight['airline'] ?? $outboundFlight['airline'] ?? 'Airline' }}
                                    </div>
                                    <div class="flight-route">
                                        {{ $params['destination'] }} → {{ $params['origin'] }}
                                    </div>
                                    <div class="flight-times">
                                        <i class="ti ti-plane-departure"></i> {{ $returnFlight['departure_time'] ?? '2:00 PM' }} - {{ \Carbon\Carbon::parse($params['return_date'])->format('D, m/d/y') }}
                                    </div>
                                    <div class="flight-times">
                                        <i class="ti ti-plane-arrival"></i> {{ $returnFlight['arrival_time'] ?? '5:00 PM' }} - {{ \Carbon\Carbon::parse($params['return_date'])->format('D, m/d/y') }}
                                    </div>
                                    <div class="flight-details">
                                        Total Travel Time: {{ $returnFlight['duration'] ?? '3h 00m' }}<br>
                                        {{ $returnFlight['stops'] ?? 0 }} {{ ($returnFlight['stops'] ?? 0) == 0 ? 'Nonstop' : 'Stop(s)' }}, {{ $returnFlight['cabin_class'] ?? 'Economy' }}
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Hotel Column -->
                        <div class="col-lg-3">
                            <div class="itinerary-section">
                                <div class="itinerary-section-title">
                                    <span>Hotel</span>
                                    <a href="{{ route('vacation-packages.details', array_merge(['packageId' => $package['id'] ?? ''], $params)) }}">Change</a>
                                </div>
                                
                                <div class="hotel-info">
                                    <h6>{{ $hotel['name'] ?? 'Hotel' }}</h6>
                                    <p>{{ $nights }} Nights</p>
                                    <p>{{ $hotel['city'] ?? $destination['name'] ?? '' }}</p>
                                    <p><strong>Room:</strong> {{ $roomType }}</p>
                                </div>
                                
                                <!-- Protection Banner -->
                                <div class="protection-banner mt-3">
                                    <div class="protection-icon">
                                        <i class="ti ti-shield-check"></i>
                                    </div>
                                    <div class="protection-text">
                                        Protect your vacation package with travel protection at checkout.
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Upsell Cards -->
                        <div class="col-lg-5">
                            <div class="row h-100">
                                <div class="col-6">
                                    <div class="upsell-card">
                                        <h6>Roll away with car rental savings.</h6>
                                        <div style="font-size: 40px; color: #1a3a5c; margin-bottom: 15px;">
                                            <i class="ti ti-car"></i>
                                        </div>
                                        <button class="btn btn-outline-secondary btn-sm">Add a car</button>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="upsell-card">
                                        <h6>Activities for your bucket list.</h6>
                                        <div style="font-size: 40px; color: #1a3a5c; margin-bottom: 15px;">
                                            <i class="ti ti-trees"></i>
                                        </div>
                                        <button class="btn btn-outline-secondary btn-sm">Add extras</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Bottom Bar -->
                <div class="itinerary-bottom-bar">
                    <a href="#" class="cancel-policy-link">Cancellation policy</a>
                    
                    <div class="price-guarantee">
                        <i class="ti ti-shield-check"></i>
                        <a href="#" style="color: #1a3a5c; text-decoration: underline;">Best Price Guaranteed!</a>
                    </div>
                    
                    <div class="total-price">
                        Your current trip total: <strong>${{ number_format($totalPrice, 2) }}</strong>
                    </div>
                    
                    <form action="{{ route('vacation-packages.checkout') }}" method="GET" class="d-inline">
                        <input type="hidden" name="package_id" value="{{ $package['id'] ?? '' }}">
                        <input type="hidden" name="room_type" value="{{ $roomType }}">
                        <input type="hidden" name="room_extra" value="{{ $roomExtra }}">
                        <input type="hidden" name="origin" value="{{ $params['origin'] }}">
                        <input type="hidden" name="destination" value="{{ $params['destination'] }}">
                        <input type="hidden" name="departure_date" value="{{ $params['departure_date'] }}">
                        <input type="hidden" name="return_date" value="{{ $params['return_date'] }}">
                        <input type="hidden" name="adults" value="{{ $params['adults'] }}">
                        <input type="hidden" name="children" value="{{ $params['children'] }}">
                        <input type="hidden" name="rooms" value="{{ $params['rooms'] }}">
                        <input type="hidden" name="flights_confirmed" value="1">
                        <button type="submit" class="btn btn-checkout" id="continueCheckoutBtn" disabled>
                            Continue to Checkout <i class="ti ti-arrow-right ms-1"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Flight Selection Section -->
        <div class="flight-selection-section" id="flight-selection">
            <!-- Departure Flight Selection -->
            <div id="departure-selection" class="{{ $departureConfirmed ? 'd-none' : '' }}">
                <h2 class="flight-selection-title">
                    Select your departure to {{ $destination['name'] ?? $params['destination'] }}
                    <span style="font-weight: 400; font-size: 18px;">{{ \Carbon\Carbon::parse($params['departure_date'])->format('l, F j') }}</span>
                </h2>
                
                <div class="travel-notice">
                    <i class="ti ti-info-circle me-2"></i>
                    Stay up to date on travel and health restrictions. <a href="#">Learn more <i class="ti ti-external-link"></i></a>
                </div>
                
                <div class="row">
                    <!-- Filters Sidebar -->
                    <div class="col-lg-3">
                        <div class="filters-sidebar">
                            <div class="filters-header">
                                <h5>Filters</h5>
                            </div>
                            <p class="filters-count">1 out of 1 flights displayed.</p>
                            <a href="#" class="reset-filters"><i class="ti ti-refresh"></i> Reset All Filters</a>
                            
                            <div class="filter-group">
                                <h6>Departs / Arrives</h6>
                                <p class="filter-label">Departure - {{ $params['origin'] }}</p>
                                <div class="d-flex justify-content-between mb-2">
                                    <small>{{ \Carbon\Carbon::parse($params['departure_date'])->format('m/d/y') }}</small>
                                </div>
                                <input type="range" class="form-range" min="0" max="24" value="12">
                                <div class="d-flex justify-content-between">
                                    <small>10:00 AM</small>
                                    <small>11:00 AM</small>
                                </div>
                                <a href="#" class="d-block mt-2" style="font-size: 12px; color: #1a3a5c;">Show arrival times</a>
                            </div>
                            
                            <div class="filter-group">
                                <h6>Max stops</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="nonstop">
                                    <label class="form-check-label" for="nonstop">
                                        Nonstop <span class="text-muted">(1)</span>
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="1stop">
                                    <label class="form-check-label" for="1stop">
                                        1 stop <span class="text-muted">(0)</span>
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="2stops">
                                    <label class="form-check-label" for="2stops">
                                        2 stops <span class="text-muted">(0)</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Flight Results -->
                    <div class="col-lg-9">
                        <!-- Sort Tabs -->
                        <div class="sort-tabs">
                            <span style="color: #666; font-size: 13px; padding: 8px 10px;">Sort by:</span>
                            <button class="sort-tab active">Price: low to high</button>
                            <button class="sort-tab">Price: high to low</button>
                            <button class="sort-tab">Number of Stops</button>
                            <button class="sort-tab">Earliest take-off ({{ $params['origin'] }})</button>
                            <button class="sort-tab">Latest take-off ({{ $params['origin'] }})</button>
                        </div>
                        
                        <!-- Flight Card (Departure) -->
                        <div class="flight-card selected" id="departure-flight-card">
                            <div class="flight-card-body">
                                <div class="flight-card-main">
                                    <div class="flight-airline">
                                        <div class="flight-airline-logo">{{ strtolower($outboundFlight['airline'] ?? 'airline') }}</div>
                                    </div>
                                    
                                    <div class="flight-times-block">
                                        <div class="flight-time">
                                            <div class="flight-time-value">{{ $outboundFlight['departure_time'] ?? '10:19 AM' }}</div>
                                            <div class="flight-time-airport">{{ $params['origin'] }}</div>
                                        </div>
                                        
                                        <div class="flight-line">
                                            <div class="flight-line-bar"></div>
                                            <div class="flight-stops">Nonstop</div>
                                        </div>
                                        
                                        <div class="flight-time">
                                            <div class="flight-time-value">{{ $outboundFlight['arrival_time'] ?? '1:10 PM' }}</div>
                                            <div class="flight-time-airport">{{ $params['destination'] }}</div>
                                        </div>
                                    </div>
                                    
                                    <div class="flight-duration-block">
                                        <div class="flight-duration-value">
                                            <i class="ti ti-clock"></i> {{ $outboundFlight['duration'] ?? '2h 51m' }}
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flight-card-price">
                                    <div class="flight-selected-badge">
                                        <i class="ti ti-circle-check-filled"></i> Selected
                                    </div>
                                    <div class="flight-price-label">Flights + hotel</div>
                                    <div class="flight-price-value">${{ number_format($pricePerPerson, 2) }}</div>
                                    <div class="flight-price-sub">avg/person</div>
                                    <div class="flight-total-price">${{ number_format($totalPrice, 2) }} Total package price</div>
                                    <div class="flight-points">Earn up to {{ number_format(floor($totalPrice * 1.25)) }} Points</div>
                                    <button class="btn btn-keep-flight" onclick="confirmDepartureFlight()">
                                        <i class="ti ti-circle-check"></i> Keep this flight
                                    </button>
                                </div>
                            </div>
                            
                            <div class="flight-card-details">
                                <div class="flight-number">
                                    {{ $outboundFlight['airline'] ?? 'Airline' }} Flight {{ $outboundFlight['flight_number'] ?? '1783' }} · {{ $outboundFlight['cabin_class'] ?? 'Economy' }}*
                                </div>
                                <div class="flight-savings">
                                    <i class="ti ti-circle-check"></i> Save 50% on this flight
                                </div>
                                <a href="#" class="view-details-link">View details <i class="ti ti-chevron-right"></i></a>
                            </div>
                        </div>
                        
                        <!-- Benefits Section -->
                        <div class="benefits-section">
                            <h5 class="benefits-title">
                                <i class="ti ti-sparkles"></i> Benefits of booking with MilesTour Vacations <i class="ti ti-sparkles"></i>
                            </h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="benefit-item">
                                        <div class="benefit-icon">
                                            <i class="ti ti-glass-full"></i>
                                        </div>
                                        <div class="benefit-text">Free in-flight drink<sup>1</sup></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="benefit-item">
                                        <div class="benefit-icon">
                                            <i class="ti ti-luggage"></i>
                                        </div>
                                        <div class="benefit-text">Free carry-on bag<sup>2</sup></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="benefit-item">
                                        <div class="benefit-icon">
                                            <i class="ti ti-ticket"></i>
                                        </div>
                                        <div class="benefit-text">Early boarding<sup>2</sup></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="benefit-item">
                                        <div class="benefit-icon">
                                            <i class="ti ti-armchair"></i>
                                        </div>
                                        <div class="benefit-text">Most legroom in coach<sup>3</sup></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="benefit-item">
                                        <div class="benefit-icon">
                                            <i class="ti ti-wifi"></i>
                                        </div>
                                        <div class="benefit-text">Free high-speed wifi, live TV<sup>4</sup></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="benefit-item">
                                        <div class="benefit-icon">
                                            <i class="ti ti-cookie"></i>
                                        </div>
                                        <div class="benefit-text">Free snack + drinks<sup>2</sup></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Return Flight Selection (initially hidden) -->
            <div id="return-selection" class="d-none">
                <h2 class="flight-selection-title">
                    Select your return to {{ $params['origin'] }}
                    <span style="font-weight: 400; font-size: 18px;">{{ \Carbon\Carbon::parse($params['return_date'])->format('l, F j') }}</span>
                </h2>
                
                <div class="travel-notice">
                    <i class="ti ti-info-circle me-2"></i>
                    Stay up to date on travel and health restrictions. <a href="#">Learn more <i class="ti ti-external-link"></i></a>
                </div>
                
                <div class="row">
                    <!-- Filters Sidebar -->
                    <div class="col-lg-3">
                        <div class="filters-sidebar">
                            <div class="filters-header">
                                <h5>Filters</h5>
                            </div>
                            <p class="filters-count">1 out of 1 flights displayed.</p>
                            <a href="#" class="reset-filters"><i class="ti ti-refresh"></i> Reset All Filters</a>
                            
                            <div class="filter-group">
                                <h6>Departs / Arrives</h6>
                                <p class="filter-label">Departure - {{ $params['destination'] }}</p>
                                <div class="d-flex justify-content-between mb-2">
                                    <small>{{ \Carbon\Carbon::parse($params['return_date'])->format('m/d/y') }}</small>
                                </div>
                                <input type="range" class="form-range" min="0" max="24" value="14">
                                <div class="d-flex justify-content-between">
                                    <small>2:00 PM</small>
                                    <small>3:00 PM</small>
                                </div>
                            </div>
                            
                            <div class="filter-group">
                                <h6>Max stops</h6>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="return-nonstop">
                                    <label class="form-check-label" for="return-nonstop">
                                        Nonstop <span class="text-muted">(1)</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Flight Results -->
                    <div class="col-lg-9">
                        <!-- Sort Tabs -->
                        <div class="sort-tabs">
                            <span style="color: #666; font-size: 13px; padding: 8px 10px;">Sort by:</span>
                            <button class="sort-tab active">Price: low to high</button>
                            <button class="sort-tab">Price: high to low</button>
                            <button class="sort-tab">Number of Stops</button>
                            <button class="sort-tab">Earliest take-off ({{ $params['destination'] }})</button>
                            <button class="sort-tab">Latest take-off ({{ $params['destination'] }})</button>
                        </div>
                        
                        <!-- Flight Card (Return) -->
                        <div class="flight-card selected" id="return-flight-card">
                            <div class="flight-card-body">
                                <div class="flight-card-main">
                                    <div class="flight-airline">
                                        <div class="flight-airline-logo">{{ strtolower($returnFlight['airline'] ?? $outboundFlight['airline'] ?? 'airline') }}</div>
                                    </div>
                                    
                                    <div class="flight-times-block">
                                        <div class="flight-time">
                                            <div class="flight-time-value">{{ $returnFlight['departure_time'] ?? '2:15 PM' }}</div>
                                            <div class="flight-time-airport">{{ $params['destination'] }}</div>
                                        </div>
                                        
                                        <div class="flight-line">
                                            <div class="flight-line-bar"></div>
                                            <div class="flight-stops">Nonstop</div>
                                        </div>
                                        
                                        <div class="flight-time">
                                            <div class="flight-time-value">{{ $returnFlight['arrival_time'] ?? '5:12 PM' }}</div>
                                            <div class="flight-time-airport">{{ $params['origin'] }}</div>
                                        </div>
                                    </div>
                                    
                                    <div class="flight-duration-block">
                                        <div class="flight-duration-value">
                                            <i class="ti ti-clock"></i> {{ $returnFlight['duration'] ?? '2h 57m' }}
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flight-card-price">
                                    <div class="flight-selected-badge">
                                        <i class="ti ti-circle-check-filled"></i> Selected
                                    </div>
                                    <div class="flight-price-label">Flights + hotel</div>
                                    <div class="flight-price-value">${{ number_format($pricePerPerson, 2) }}</div>
                                    <div class="flight-price-sub">avg/person</div>
                                    <div class="flight-total-price">${{ number_format($totalPrice, 2) }} Total package price</div>
                                    <div class="flight-points">Earn up to {{ number_format(floor($totalPrice * 1.25)) }} Points</div>
                                    <button class="btn btn-keep-flight" onclick="confirmReturnFlight()">
                                        <i class="ti ti-circle-check"></i> Keep this flight
                                    </button>
                                </div>
                            </div>
                            
                            <div class="flight-card-details">
                                <div class="flight-number">
                                    {{ $returnFlight['airline'] ?? $outboundFlight['airline'] ?? 'Airline' }} Flight {{ $returnFlight['flight_number'] ?? '1784' }} · {{ $returnFlight['cabin_class'] ?? 'Economy' }}*
                                </div>
                                <div class="flight-savings">
                                    <i class="ti ti-circle-check"></i> Save 50% on this flight
                                </div>
                                <a href="#" class="view-details-link">View details <i class="ti ti-chevron-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Both Flights Confirmed Message -->
            <div id="flights-confirmed-message" class="d-none">
                <div class="text-center py-5">
                    <div style="font-size: 60px; color: #28a745; margin-bottom: 20px;">
                        <i class="ti ti-circle-check-filled"></i>
                    </div>
                    <h3 style="color: #1a3a5c; margin-bottom: 10px;">Both flights confirmed!</h3>
                    <p class="text-muted mb-4">Your departure and return flights have been selected. Click "Continue to Checkout" to proceed.</p>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle itinerary header text
    const itineraryHeader = document.querySelector('.itinerary-header');
    const itineraryContent = document.getElementById('itineraryContent');
    
    if (itineraryContent) {
        itineraryContent.addEventListener('hide.bs.collapse', function() {
            itineraryHeader.querySelector('h5').innerHTML = '<i class="ti ti-chevron-up me-2"></i> Show Itinerary';
        });
        
        itineraryContent.addEventListener('show.bs.collapse', function() {
            itineraryHeader.querySelector('h5').innerHTML = '<i class="ti ti-chevron-down me-2"></i> Hide Itinerary';
        });
    }
    
    // Sort tab clicks
    document.querySelectorAll('.sort-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            this.closest('.sort-tabs').querySelectorAll('.sort-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });
});

// Track confirmation state
let departureConfirmed = false;
let returnConfirmed = false;

function confirmDepartureFlight() {
    departureConfirmed = true;
    
    // Hide departure selection, show return selection
    document.getElementById('departure-selection').classList.add('d-none');
    document.getElementById('return-selection').classList.remove('d-none');
    
    // Scroll to top of flight selection
    document.getElementById('flight-selection').scrollIntoView({ behavior: 'smooth' });
    
    // Update departure flight card to show confirmed state
    updateFlightConfirmationUI();
}

function confirmReturnFlight() {
    returnConfirmed = true;
    
    // Hide return selection, show confirmation message
    document.getElementById('return-selection').classList.add('d-none');
    document.getElementById('flights-confirmed-message').classList.remove('d-none');
    
    // Enable checkout button
    document.getElementById('continueCheckoutBtn').disabled = false;
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    updateFlightConfirmationUI();
}

function updateFlightConfirmationUI() {
    // Could add visual indicators to the itinerary summary
    if (departureConfirmed && returnConfirmed) {
        // Both flights confirmed - highlight checkout button
        const checkoutBtn = document.getElementById('continueCheckoutBtn');
        checkoutBtn.classList.add('btn-success');
        checkoutBtn.innerHTML = '<i class="ti ti-check me-1"></i> Continue to Checkout <i class="ti ti-arrow-right ms-1"></i>';
    }
}
</script>
@endpush
