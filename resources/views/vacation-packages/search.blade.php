<?php 
$page="vacation-packages"; 
use App\Services\GooglePlacesService;

// Initialize Google Places Service for fallback images
$googlePlaces = app(GooglePlacesService::class);
$googlePlacesEnabled = $googlePlaces->isConfigured();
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

/* Loading Screen Styles */
.search-loading-screen {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: white;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: opacity 0.5s ease;
}

.search-loading-screen.fade-out {
    opacity: 0;
    pointer-events: none;
}

.loading-illustration {
    width: 120px;
    height: 120px;
    margin-bottom: 30px;
    position: relative;
}

.loading-illustration svg {
    width: 100%;
    height: 100%;
}

.loading-icon-container {
    position: relative;
    width: 120px;
    height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.loading-icon-container i {
    font-size: 60px;
    color: #1a3a5c;
    animation: iconPulse 2s ease-in-out infinite;
}

.loading-icon-container .free-badge {
    position: absolute;
    top: 0;
    right: 0;
    background: #00d4aa;
    color: white;
    font-size: 10px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 4px;
}

@keyframes iconPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.loading-title {
    font-size: 28px;
    font-weight: 800;
    color: #1a3a5c;
    margin-bottom: 10px;
    text-align: center;
}

.loading-subtitle {
    font-size: 20px;
    color: #666;
    margin-bottom: 30px;
    text-align: center;
    line-height: 1.4;
}

.loading-promo {
    background: #e0f7fa;
    color: #1a3a5c;
    padding: 15px 30px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 40px;
    text-align: center;
}

.loading-progress-container {
    width: 300px;
    max-width: 90%;
}

.loading-progress-bar {
    height: 8px;
    background: #e0e0e0;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 15px;
}

.loading-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #1a3a5c 0%, #CF3425 100%);
    border-radius: 10px;
    width: 0%;
    transition: width 0.3s ease;
    position: relative;
    overflow: hidden;
}

.loading-progress-fill::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    animation: shimmer 1.5s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.loading-status {
    color: #888;
    font-size: 14px;
    text-align: center;
}

.loading-trip-info {
    color: #666;
    font-size: 13px;
    text-align: center;
    margin-top: 10px;
}

/* Vacation Packages Search Results Styles */
.trip-summary-bar {
    background: linear-gradient(135deg, #1a3a5c 0%, #0d2137 100%);
    padding: 12px 0;
    color: white;
}

.trip-summary-bar .trip-info {
    font-size: 13px;
}

.trip-summary-bar .modify-btn {
    color: #4dabf7;
    text-decoration: none;
    font-weight: 500;
}

.trip-summary-bar .modify-btn:hover {
    text-decoration: underline;
}

/* Package Card Styles */
.package-result-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
    margin-bottom: 10px;
}

.package-result-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    border-color: #CF3425;
}

.package-result-card .hotel-image {
    width: 220px;
    height: 120px;
    object-fit: cover;
    flex-shrink: 0;
}

.package-result-card .card-body {
    padding: 10px 12px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    gap: 1px;
    min-width: 0;
    flex: 1;
    overflow: visible;
}

.package-result-card .hotel-name {
    font-size: 14px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 2px;
    line-height: 1.2;
}

.package-result-card .hotel-location {
    color: #666;
    font-size: 11px;
    margin-bottom: 4px;
}

.package-result-card .star-rating {
    color: #ffc107;
    font-size: 11px;
}

.package-result-card .tripadvisor-rating {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 10px;
    color: #00aa6c;
}

.package-result-card .tripadvisor-rating .dots {
    display: flex;
    gap: 1px;
}

.package-result-card .tripadvisor-rating .dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #00aa6c;
}

.package-result-card .tripadvisor-rating .dot.half {
    background: linear-gradient(90deg, #00aa6c 50%, #e0e0e0 50%);
}

.package-result-card .tripadvisor-rating .dot.empty {
    background: #e0e0e0;
}

.package-result-card .deal-info {
    background: #fff8e6;
    border-radius: 4px;
    padding: 3px 8px;
    font-size: 10px;
    color: #856404;
    margin-top: 4px;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.package-result-card .amenities-list {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    margin-top: 4px;
}

.package-result-card .amenity-badge {
    background: #f1f3f5;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 10px;
    color: #495057;
}

.package-result-card .price-section {
    text-align: right;
    min-width: 150px;
    max-width: 170px;
    padding: 10px 12px;
    border-left: 1px solid #eee;
    display: flex;
    flex-direction: column;
    justify-content: center;
    flex-shrink: 0;
}

.package-result-card .price-label {
    font-size: 10px;
    color: #666;
    margin-bottom: 2px;
}

.package-result-card .price-main {
    font-size: 18px;
    font-weight: 800;
    color: #1a3a5c;
    line-height: 1;
}

.package-result-card .price-sub {
    font-size: 10px;
    color: #666;
}

.package-result-card .price-total {
    font-size: 11px;
    color: #888;
    margin-top: 2px;
}

.package-result-card .points-badge {
    background: #e8f5e9;
    color: #2e7d32;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 9px;
    display: inline-block;
    margin-top: 4px;
}

.package-result-card .btn-choose {
    background: #1a3a5c;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 5px;
    font-weight: 600;
    font-size: 12px;
    width: 100%;
    margin-top: 6px;
    transition: all 0.3s ease;
}

.package-result-card .btn-choose:hover {
    background: #CF3425;
    color: white;
}

/* VIP Badge */
.vip-badge-inline {
    background: linear-gradient(135deg, #1a3a5c 0%, #0d2137 100%);
    color: #ffd700;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 9px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 3px;
    margin-bottom: 4px;
}

.vip-badge-inline i {
    font-size: 10px;
}

/* Filters Sidebar */
.filters-sidebar {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.filters-sidebar .filter-section {
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.filters-sidebar .filter-section:last-child {
    border-bottom: none;
}

.filters-sidebar .filter-title {
    font-weight: 600;
    color: #1a3a5c;
    margin-bottom: 15px;
}

.filters-sidebar .filter-count {
    color: #888;
    font-size: 13px;
}

/* Price Range Slider */
.price-range-slider {
    padding: 10px 0;
}

.price-range-values {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    color: #666;
    margin-bottom: 10px;
}

/* Sort Tabs */
.sort-tabs {
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    gap: 8px;
    background: white;
    padding: 8px 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow-x: auto;
}

.sort-tab {
    padding: 6px 12px;
    border: none;
    background: transparent;
    color: #666;
    font-weight: 500;
    font-size: 13px;
    cursor: pointer;
    border-radius: 6px;
    transition: all 0.2s;
    white-space: nowrap;
}

.sort-tab:hover,
.sort-tab.active {
    background: #e8f4ff;
    color: #1a3a5c;
}

/* Benefits Banner */
.benefits-banner {
    background: #f8f9fa;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    padding: 15px 25px;
    margin: 20px 0;
}

.benefits-banner .benefit-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #1a3a5c;
}

.benefits-banner .benefit-icon {
    width: 40px;
    height: 40px;
    background: #e8f4ff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1a3a5c;
}

/* Loading State */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255,255,255,0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.loading-spinner {
    width: 50px;
    height: 50px;
    border: 4px solid #e0e0e0;
    border-top-color: #CF3425;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Responsive */
@media (max-width: 991px) {
    .package-result-card .d-flex {
        flex-direction: column;
    }
    
    .package-result-card .hotel-image {
        width: 100%;
        height: 200px;
    }
    
    .package-result-card .price-section {
        border-left: none;
        border-top: 1px solid #eee;
        padding-left: 0;
        padding-top: 15px;
        margin-top: 15px;
        text-align: left;
    }
}
</style>
@endpush

@section('content')

    <!-- Loading Screen -->
    <div class="search-loading-screen" id="searchLoadingScreen">
        <div class="loading-icon-container" id="loadingIconContainer">
            <i class="ti ti-luggage"></i>
            <span class="free-badge">FREE</span>
        </div>
        
        <h2 class="loading-title">Don't wander off...</h2>
        <p class="loading-subtitle" id="loadingSubtitle">Packing your free<br>carry-on bag.</p>
        
        <div class="loading-promo">
            <i class="ti ti-shield-check me-2"></i>
            Don't just wing it. Let Miles Montego Travel Protection be your wingman.
        </div>
        
        <div class="loading-progress-container">
            <div class="loading-progress-bar">
                <div class="loading-progress-fill" id="loadingProgressFill"></div>
            </div>
            <p class="loading-status" id="loadingStatus">Finding the best options for your trip...</p>
            <p class="loading-trip-info">
                {{ $destination['name'] ?? $params['destination'] }} ({{ $params['destination'] }})<br>
                Departure: {{ \Carbon\Carbon::parse($params['departure_date'])->format('m/d/y') }} • 
                Return: {{ \Carbon\Carbon::parse($params['return_date'])->format('m/d/y') }}
            </p>
        </div>
    </div>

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
                        
                        <div class="booking-step active">
                            <div class="booking-step-icon">
                                <i class="ti ti-building"></i>
                            </div>
                            <span class="booking-step-label">Select Hotel</span>
                        </div>
                        
                        <div class="booking-step-connector"></div>
                        
                        <div class="booking-step">
                            <div class="booking-step-icon">
                                <i class="ti ti-bed"></i>
                            </div>
                            <span class="booking-step-label">Choose Room</span>
                        </div>
                        
                        <div class="booking-step-connector"></div>
                        
                        <div class="booking-step">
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

    <!-- Trip Summary Bar -->
    <div class="trip-summary-bar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="trip-info">
                    <i class="ti ti-info-circle me-1"></i>
                    Packages include lowest-priced flights with fewest stops.
                    <a href="#" class="modify-btn ms-2" data-bs-toggle="modal" data-bs-target="#editFlightsModal">Edit your flights</a>
                </div>
                <div class="trip-info">
                    <strong>Your trip:</strong> 
                    {{ $params['origin'] }} to {{ $destination['name'] ?? $params['destination'] }} ({{ $params['destination'] }}) | 
                    {{ \Carbon\Carbon::parse($params['departure_date'])->format('m/d/y') }} - {{ \Carbon\Carbon::parse($params['return_date'])->format('m/d/y') }} | 
                    {{ $params['adults'] }} Adult{{ $params['adults'] > 1 ? 's' : '' }}{{ $params['children'] > 0 ? ', ' . $params['children'] . ' Child' . ($params['children'] > 1 ? 'ren' : '') : '' }}
                    <a href="{{ route('montego-vacations') }}" class="modify-btn ms-2">
                        <i class="ti ti-search"></i> Modify search
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Content -->
    <div class="content py-4">
        <div class="container">
            
            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <h1 class="h3 mb-1">Select hotel</h1>
                    <p class="text-muted mb-0">
                        @if($results['success'] && $stats['total_packages'] > 0)
                            {{ $stats['hotels_found'] }} hotels available • Prices include roundtrip flights
                        @else
                            Searching for the best deals...
                        @endif
                    </p>
                </div>
            </div>

            <div class="row">
                <!-- Filters Sidebar -->
                <div class="col-lg-3">
                    <div class="filters-sidebar sticky-top" style="top: 100px;">
                        
                        <!-- Map View Button -->
                        <div class="text-center mb-3">
                            <button class="btn btn-outline-primary w-100" id="mapViewBtn">
                                <i class="ti ti-map-pin me-2"></i> Map View
                            </button>
                        </div>

                        <h5 class="mb-3">Filters</h5>
                        <p class="text-muted fs-13">{{ $stats['hotels_found'] }} out of {{ $stats['hotels_found'] }} hotels displayed.</p>
                        
                        <a href="#" class="text-primary fs-13" id="resetFiltersBtn">
                            <i class="ti ti-refresh me-1"></i> Reset All Filters
                        </a>

                        <!-- Power Filter -->
                        <div class="filter-section">
                            <h6 class="filter-title">Power filter</h6>
                            <p class="fs-12 text-muted">Search by hotel name, amenities, etc.</p>
                            <input type="text" class="form-control" id="powerFilter" placeholder="Enter Hotel Name">
                        </div>

                        <!-- Promotions -->
                        <div class="filter-section">
                            <h6 class="filter-title">Promotions</h6>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="specialOffers">
                                <label class="form-check-label" for="specialOffers">Special offers or discounts</label>
                            </div>
                        </div>

                        <!-- Price Range -->
                        <div class="filter-section">
                            <h6 class="filter-title">Price range</h6>
                            <div class="price-range-values">
                                <span>$<span id="minPriceDisplay">{{ $stats['lead_price'] ?? 500 }}</span></span>
                                <span>$<span id="maxPriceDisplay">10,000</span></span>
                            </div>
                            <input type="range" class="form-range" id="priceRange" min="0" max="10000" value="10000">
                            <p class="fs-12 text-muted">Average price per person</p>
                        </div>

                        <!-- Star Rating -->
                        <div class="filter-section">
                            <h6 class="filter-title">Star Rating</h6>
                            @foreach([5, 4, 3, 2, 1] as $stars)
                            <div class="form-check d-flex justify-content-between">
                                <div>
                                    <input class="form-check-input star-filter" type="checkbox" value="{{ $stars }}" id="star{{ $stars }}">
                                    <label class="form-check-label" for="star{{ $stars }}">
                                        @for($i = 0; $i < $stars; $i++)
                                            <i class="ti ti-star-filled text-warning"></i>
                                        @endfor
                                    </label>
                                </div>
                                <span class="filter-count">{{ rand(5, 50) }}</span>
                            </div>
                            @endforeach
                        </div>

                        <!-- Flight Stops -->
                        <div class="filter-section">
                            <h6 class="filter-title">Flight Stops</h6>
                            <div class="form-check">
                                <input class="form-check-input stops-filter" type="checkbox" value="0" id="nonstop">
                                <label class="form-check-label" for="nonstop">Non-stop only</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input stops-filter" type="checkbox" value="1" id="oneStop">
                                <label class="form-check-label" for="oneStop">1 stop or less</label>
                            </div>
                        </div>

                        <!-- Amenities -->
                        <div class="filter-section">
                            <h6 class="filter-title">Amenities</h6>
                            @foreach(['Free WiFi', 'Pool', 'Gym', 'Spa', 'Restaurant', 'Parking'] as $amenity)
                            <div class="form-check">
                                <input class="form-check-input amenity-filter" type="checkbox" value="{{ strtolower(str_replace(' ', '_', $amenity)) }}" id="amenity{{ $loop->index }}">
                                <label class="form-check-label" for="amenity{{ $loop->index }}">{{ $amenity }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Results -->
                <div class="col-lg-9">
                    
                    <!-- Sort Tabs -->
                    <div class="sort-tabs">
                        <span class="me-2 text-muted">Sort by:</span>
                        <button class="sort-tab active" data-sort="our_picks">Our Picks</button>
                        <button class="sort-tab" data-sort="price_asc">Price: low to high</button>
                        <button class="sort-tab" data-sort="rating">Star Rating</button>
                        <button class="sort-tab" data-sort="name">Hotel name</button>
                    </div>

                    <!-- Results Container -->
                    <div id="packagesContainer">
                        @if($results['success'] && count($packages) > 0)
                            @foreach($packages as $index => $package)
                                @php
                                    $hotel = $package['hotel'];
                                    $flight = $package['flight'];
                                    $isVip = $index % 3 === 0; // Every 3rd package gets VIP badge for demo
                                    
                                    // Try to get hotel image from Google Places if no image available
                                    $hotelImage = $hotel['image'] ?? null;
                                    $fallbackImage = asset('build/img/hotels/hotel-0' . (($index % 12) + 1) . '.jpg');
                                    
                                    if (!$hotelImage && $googlePlacesEnabled) {
                                        $hotelCity = $hotel['city'] ?? '';
                                        $hotelName = $hotel['name'] ?? 'Hotel';
                                        $placeData = $googlePlaces->getPlaceDetails($hotelName, $hotelCity);
                                        if ($placeData && !empty($placeData['photos'][0]['medium'])) {
                                            $hotelImage = $placeData['photos'][0]['medium'];
                                        }
                                    }
                                    
                                    $displayImage = $hotelImage ?: $fallbackImage;
                                @endphp
                                <div class="package-result-card" data-price="{{ $package['total_price'] }}" data-rating="{{ $hotel['rating'] }}" data-stops="{{ $package['flight_stops'] }}">
                                    <div class="d-flex">
                                        <!-- Hotel Image -->
                                        <div class="position-relative">
                                            <img src="{{ $displayImage }}" alt="{{ $hotel['name'] }}" class="hotel-image" onerror="this.src='{{ $fallbackImage }}'">
                                            @if($hotel['review_count'] > 0)
                                                <span class="position-absolute bottom-0 end-0 m-2 bg-dark text-white px-2 py-1 rounded fs-12">
                                                    <i class="ti ti-photo"></i> {{ rand(5, 30) }}
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Hotel Info -->
                                        <div class="card-body flex-grow-1">
                                            @if($isVip)
                                                <div class="vip-badge-inline">
                                                    <i class="ti ti-crown"></i> Very Important Perks!
                                                </div>
                                            @endif

                                            <h5 class="hotel-name">{{ $hotel['name'] }}</h5>
                                            <p class="hotel-location">{{ $hotel['city'] }}{{ $hotel['address'] ? ', ' . $hotel['address'] : '' }}</p>

                                            <!-- Star Rating -->
                                            <div class="star-rating mb-2">
                                                @for($i = 0; $i < floor($hotel['rating']); $i++)
                                                    <i class="ti ti-star-filled"></i>
                                                @endfor
                                                @if($hotel['rating'] - floor($hotel['rating']) >= 0.5)
                                                    <i class="ti ti-star-half-filled"></i>
                                                @endif
                                            </div>

                                            <!-- TripAdvisor Rating -->
                                            @if($hotel['review_score'] > 0)
                                                <div class="tripadvisor-rating">
                                                    <img src="{{ asset('build/img/icons/tripadvisor.svg') }}" alt="TripAdvisor" width="20" height="20" onerror="this.style.display='none'">
                                                    <div class="dots">
                                                        @for($i = 0; $i < 5; $i++)
                                                            <span class="dot {{ $i < floor($hotel['review_score']) ? '' : ($i < $hotel['review_score'] ? 'half' : 'empty') }}"></span>
                                                        @endfor
                                                    </div>
                                                    <span>Based on {{ number_format($hotel['review_count']) }} reviews</span>
                                                </div>
                                            @endif

                                            <!-- Deal Info -->
                                            @if($package['savings'] > 0)
                                                <div class="deal-info">
                                                    <i class="ti ti-info-circle me-1"></i>
                                                    <strong>Save {{ $package['savings_percent'] }}%!</strong> 
                                                    Book now and save ${{ number_format($package['savings'], 2) }} on this package.
                                                </div>
                                            @endif

                                            <!-- Amenities -->
                                            @if(!empty($hotel['amenities']))
                                                <div class="amenities-list">
                                                    @foreach(array_slice($hotel['amenities'], 0, 4) as $amenity)
                                                        <span class="amenity-badge">
                                                            <i class="ti ti-check me-1"></i> {{ $amenity }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif

                                            <!-- Flight Info -->
                                            <div class="mt-2 fs-13 text-muted">
                                                <i class="ti ti-plane me-1"></i>
                                                {{ $flight['carrier'] }} • 
                                                {{ $package['flight_stops'] == 0 ? 'Non-stop' : $package['flight_stops'] . ' stop' . ($package['flight_stops'] > 1 ? 's' : '') }}
                                            </div>
                                        </div>

                                        <!-- Price Section -->
                                        <div class="price-section d-flex flex-column justify-content-center">
                                            @if($isVip)
                                                <span class="badge bg-info text-white mb-2 fs-11">Book now and save</span>
                                            @endif
                                            
                                            <p class="price-label mb-1">Flights + hotel</p>
                                            <div class="price-main">${{ number_format($package['price_per_person'], 2) }}</div>
                                            <p class="price-sub">avg/person</p>
                                            <p class="price-sub fs-11">(Includes taxes & fees)</p>
                                            
                                            <p class="price-total mt-2">
                                                Total price<br>
                                                <strong class="text-dark fs-16">${{ number_format($package['total_price'], 2) }}</strong>
                                            </p>

                                            <div class="points-badge">
                                                <i class="ti ti-award me-1"></i>
                                                Earn up to {{ number_format($package['total_price'] * 3) }} Points
                                            </div>

                                            <form action="{{ route('vacation-packages.book') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="package_id" value="{{ $package['id'] }}">
                                                <input type="hidden" name="origin" value="{{ $params['origin'] }}">
                                                <input type="hidden" name="destination" value="{{ $params['destination'] }}">
                                                <input type="hidden" name="departure_date" value="{{ $params['departure_date'] }}">
                                                <input type="hidden" name="return_date" value="{{ $params['return_date'] }}">
                                                <input type="hidden" name="adults" value="{{ $params['adults'] }}">
                                                <input type="hidden" name="children" value="{{ $params['children'] }}">
                                                <input type="hidden" name="rooms" value="{{ $params['rooms'] }}">
                                                <button type="submit" class="btn-choose">Choose this Deal</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @elseif(!$results['success'])
                            <!-- Error State -->
                            <div class="text-center py-5">
                                <i class="ti ti-alert-circle fs-1 text-warning mb-3"></i>
                                <h4>Search Error</h4>
                                <p class="text-muted">{{ $results['error'] ?? 'Unable to find vacation packages. Please try again.' }}</p>
                                <a href="{{ route('montego-vacations') }}" class="btn btn-primary">
                                    <i class="ti ti-arrow-left me-2"></i> Back to Search
                                </a>
                            </div>
                        @else
                            <!-- No Results -->
                            <div class="text-center py-5">
                                <i class="ti ti-mood-sad fs-1 text-muted mb-3"></i>
                                <h4>No Packages Found</h4>
                                <p class="text-muted">We couldn't find any vacation packages for your search criteria.<br>Try adjusting your dates or destination.</p>
                                <a href="{{ route('montego-vacations') }}" class="btn btn-primary">
                                    <i class="ti ti-arrow-left me-2"></i> Modify Search
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Benefits Banner -->
                    @if(count($packages) > 0)
                        <div class="benefits-banner">
                            <div class="row align-items-center">
                                <div class="col-12 text-center mb-2">
                                    <strong><i class="ti ti-sparkles text-warning me-1"></i> Benefits of booking with MilesTour Vacations <i class="ti ti-sparkles text-warning ms-1"></i></strong>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="benefit-item justify-content-center">
                                        <div class="benefit-icon">
                                            <i class="ti ti-currency-dollar"></i>
                                        </div>
                                        <span>Bundled savings</span>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="benefit-item justify-content-center">
                                        <div class="benefit-icon">
                                            <i class="ti ti-award"></i>
                                        </div>
                                        <span>Earn Reward Points</span>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="benefit-item justify-content-center">
                                        <div class="benefit-icon">
                                            <i class="ti ti-shield-check"></i>
                                        </div>
                                        <span>Best Price Guarantee</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Load More -->
                        @if(count($packages) >= 10)
                            <div class="text-center mt-4">
                                <button class="btn btn-outline-primary btn-lg" id="loadMoreBtn">
                                    <i class="ti ti-refresh me-2"></i> Load More Packages
                                </button>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sort functionality
    const sortTabs = document.querySelectorAll('.sort-tab');
    const packagesContainer = document.getElementById('packagesContainer');

    sortTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            sortTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const sortBy = this.dataset.sort;
            sortPackages(sortBy);
        });
    });

    function sortPackages(sortBy) {
        const cards = Array.from(packagesContainer.querySelectorAll('.package-result-card'));
        
        cards.sort((a, b) => {
            switch(sortBy) {
                case 'price_asc':
                    return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                case 'price_desc':
                    return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                case 'rating':
                    return parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating);
                case 'name':
                    return a.querySelector('.hotel-name').textContent.localeCompare(b.querySelector('.hotel-name').textContent);
                default:
                    return 0;
            }
        });

        cards.forEach(card => packagesContainer.appendChild(card));
    }

    // Filter functionality
    const starFilters = document.querySelectorAll('.star-filter');
    const stopsFilters = document.querySelectorAll('.stops-filter');
    const priceRange = document.getElementById('priceRange');
    const powerFilter = document.getElementById('powerFilter');

    function applyFilters() {
        const cards = packagesContainer.querySelectorAll('.package-result-card');
        const selectedStars = Array.from(starFilters).filter(cb => cb.checked).map(cb => parseInt(cb.value));
        const selectedStops = Array.from(stopsFilters).filter(cb => cb.checked).map(cb => parseInt(cb.value));
        const maxPrice = parseFloat(priceRange.value);
        const searchTerm = powerFilter.value.toLowerCase();

        cards.forEach(card => {
            let show = true;
            const price = parseFloat(card.dataset.price);
            const rating = parseFloat(card.dataset.rating);
            const stops = parseInt(card.dataset.stops);
            const hotelName = card.querySelector('.hotel-name').textContent.toLowerCase();

            // Price filter
            if (price > maxPrice) show = false;

            // Star rating filter
            if (selectedStars.length > 0 && !selectedStars.includes(Math.floor(rating))) show = false;

            // Stops filter
            if (selectedStops.length > 0 && !selectedStops.some(s => stops <= s)) show = false;

            // Search filter
            if (searchTerm && !hotelName.includes(searchTerm)) show = false;

            card.style.display = show ? 'block' : 'none';
        });
    }

    starFilters.forEach(filter => filter.addEventListener('change', applyFilters));
    stopsFilters.forEach(filter => filter.addEventListener('change', applyFilters));
    priceRange.addEventListener('input', function() {
        document.getElementById('maxPriceDisplay').textContent = parseInt(this.value).toLocaleString();
        applyFilters();
    });
    powerFilter.addEventListener('input', applyFilters);

    // Reset filters
    document.getElementById('resetFiltersBtn').addEventListener('click', function(e) {
        e.preventDefault();
        starFilters.forEach(cb => cb.checked = false);
        stopsFilters.forEach(cb => cb.checked = false);
        priceRange.value = priceRange.max;
        document.getElementById('maxPriceDisplay').textContent = parseInt(priceRange.max).toLocaleString();
        powerFilter.value = '';
        applyFilters();
    });

    // ========================================
    // Loading Screen Animation
    // ========================================
    const loadingScreen = document.getElementById('searchLoadingScreen');
    const progressFill = document.getElementById('loadingProgressFill');
    const loadingStatus = document.getElementById('loadingStatus');
    const loadingSubtitle = document.getElementById('loadingSubtitle');
    const loadingIconContainer = document.getElementById('loadingIconContainer');

    // Rotating messages and icons
    const loadingStates = [
        {
            icon: 'ti-luggage',
            badge: 'FREE',
            title: 'Packing your free<br>carry-on bag.',
            status: 'Finding the best flight options...'
        },
        {
            icon: 'ti-glass-cocktail',
            badge: null,
            title: 'Mixing in your free<br>in-flight drink.',
            status: 'Searching for hotel deals...'
        },
        {
            icon: 'ti-building',
            badge: 'SAVE',
            title: 'Finding perfect<br>hotel matches.',
            status: 'Combining packages for best prices...'
        },
        {
            icon: 'ti-discount-2',
            badge: '20%',
            title: 'Calculating your<br>bundle savings.',
            status: 'Almost there...'
        },
        {
            icon: 'ti-plane-departure',
            badge: null,
            title: 'Preparing your<br>dream vacation.',
            status: 'Finalizing results...'
        }
    ];

    let currentStateIndex = 0;
    let progress = 0;

    function updateLoadingState() {
        const state = loadingStates[currentStateIndex];
        
        // Update icon
        loadingIconContainer.innerHTML = `
            <i class="ti ${state.icon}"></i>
            ${state.badge ? `<span class="free-badge">${state.badge}</span>` : ''}
        `;
        
        // Update subtitle
        loadingSubtitle.innerHTML = state.title;
        
        // Update status
        loadingStatus.textContent = state.status;
        
        currentStateIndex = (currentStateIndex + 1) % loadingStates.length;
    }

    function animateProgress() {
        const interval = setInterval(() => {
            progress += Math.random() * 15 + 5;
            if (progress > 100) progress = 100;
            
            progressFill.style.width = progress + '%';
            
            if (progress >= 100) {
                clearInterval(interval);
                setTimeout(() => {
                    loadingScreen.classList.add('fade-out');
                    setTimeout(() => {
                        loadingScreen.style.display = 'none';
                    }, 500);
                }, 300);
            }
        }, 400);
    }

    // Start loading animation
    if (loadingScreen) {
        // Call immediately to show first state
        updateLoadingState();
        
        // Rotate messages every 1.5 seconds for more dynamic feel
        const messageInterval = setInterval(() => {
            updateLoadingState();
        }, 1500);
        
        // Start progress animation
        animateProgress();
        
        // Clear message interval when loading completes
        setTimeout(() => {
            clearInterval(messageInterval);
        }, 10000);
    }
});
</script>
@endpush
