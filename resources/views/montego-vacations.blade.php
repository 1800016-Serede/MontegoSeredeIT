<?php 
$page="montego-vacations";
use App\Models\Setting;
use App\Services\GooglePlacesService;

// Load Montego Hero Settings
$montegoHeroImage = Setting::getValue('montego_hero_image');
$montegoHeroUseImage = Setting::getValue('montego_hero_use_image', false);
$montegoHeroBadgeText = Setting::getValue('montego_hero_badge_text', 'SITEWIDE DEAL!');
$montegoHeroPriceLabel = Setting::getValue('montego_hero_price_label', 'Up to');
$montegoHeroPriceAmount = Setting::getValue('montego_hero_price_amount', '$1,200');
$montegoHeroPriceSubtext = Setting::getValue('montego_hero_price_subtext', 'off flights + hotel');
$montegoHeroSecondaryLabel = Setting::getValue('montego_hero_secondary_label', 'Only');
$montegoHeroSecondaryAmount = Setting::getValue('montego_hero_secondary_amount', '$99');
$montegoHeroSecondarySubtext = Setting::getValue('montego_hero_secondary_subtext', 'deposit');
$montegoHeroSubtitle = Setting::getValue('montego_hero_subtitle', 'Love is in the air and so are the savings. Plus, get up to 50% off the flight portion of your package.');
$montegoHeroButtonText = Setting::getValue('montego_hero_button_text', 'Book now');
$montegoHeroButtonUrl = Setting::getValue('montego_hero_button_url', '');
$montegoHeroDisclaimer = Setting::getValue('montego_hero_disclaimer', 'Book by 2/11 for travel 2/6 - 12/31. Min. spend required for up to $1,200 off promotion. Deposits are non-refundable.');

// Initialize Google Places Service for fallback images
$googlePlaces = app(GooglePlacesService::class);
$googlePlacesEnabled = $googlePlaces->isConfigured();
$googlePlacesApiKey = $googlePlaces->getApiKey();

// Pre-fetch place images for bus routes (cached for 7 days)
$busRouteImages = [];
$busRoutes = [
    ['name' => 'Port Authority Bus Terminal', 'city' => 'New York', 'fallback' => 'build/img/bus/bus-img-01.jpg'],
    ['name' => 'Union Station', 'city' => 'Los Angeles', 'fallback' => 'build/img/bus/bus-img-02.jpg'],
    ['name' => 'South Station', 'city' => 'Boston', 'fallback' => 'build/img/bus/bus-img-03.jpg'],
    ['name' => 'Miami Central Station', 'city' => 'Miami', 'fallback' => 'build/img/bus/bus-img-04.jpg'],
];

foreach ($busRoutes as $index => $route) {
    $imageUrl = asset($route['fallback']);
    
    // Try to get Google Places image if available
    if ($googlePlacesEnabled) {
        $placeData = $googlePlaces->getPlaceDetails($route['name'], $route['city']);
        if ($placeData && !empty($placeData['photos'][0]['medium'])) {
            $imageUrl = $placeData['photos'][0]['medium'];
        }
    }
    
    $busRouteImages[$index] = $imageUrl;
}

// Pre-fetch hotel images for deals section
$hotelImages = [];
$hotelLocations = [
    ['name' => 'The Grove Resort', 'city' => 'Orlando', 'fallback' => 'build/img/hotels/hotel-01.jpg'],
    ['name' => 'Fontainebleau', 'city' => 'Las Vegas', 'fallback' => 'build/img/hotels/hotel-02.jpg'],
    ['name' => 'Hyatt Regency', 'city' => 'Cartagena', 'fallback' => 'build/img/hotels/hotel-03.jpg'],
    ['name' => 'Grand Palladium', 'city' => 'Punta Cana', 'fallback' => 'build/img/hotels/hotel-04.jpg'],
];

foreach ($hotelLocations as $index => $hotel) {
    $imageUrl = asset($hotel['fallback']);
    
    if ($googlePlacesEnabled) {
        $placeData = $googlePlaces->getPlaceDetails($hotel['name'] . ' Hotel', $hotel['city']);
        if ($placeData && !empty($placeData['photos'][0]['medium'])) {
            $imageUrl = $placeData['photos'][0]['medium'];
        }
    }
    
    $hotelImages[$index] = $imageUrl;
}

// Pre-fetch family hotel images
$familyHotelImages = [];
$familyHotels = [
    ['name' => 'Melia Caribe Beach Resort', 'city' => 'Punta Cana', 'fallback' => 'build/img/hotels/hotel-05.jpg'],
    ['name' => 'Wyndham Alltra', 'city' => 'Punta Cana', 'fallback' => 'build/img/hotels/hotel-06.jpg'],
    ['name' => 'Sonesta Maho Beach Resort', 'city' => 'St Maarten', 'fallback' => 'build/img/hotels/hotel-07.jpg'],
    ['name' => 'Royalton Blue Waters', 'city' => 'Montego Bay', 'fallback' => 'build/img/hotels/hotel-08.jpg'],
];

foreach ($familyHotels as $index => $hotel) {
    $imageUrl = asset($hotel['fallback']);
    
    if ($googlePlacesEnabled) {
        $placeData = $googlePlaces->getPlaceDetails($hotel['name'], $hotel['city']);
        if ($placeData && !empty($placeData['photos'][0]['medium'])) {
            $imageUrl = $placeData['photos'][0]['medium'];
        }
    }
    
    $familyHotelImages[$index] = $imageUrl;
}

// Pre-fetch all-inclusive resort images
$resortImages = [];
$resorts = [
    ['name' => 'Secrets Royal Beach', 'city' => 'Punta Cana', 'fallback' => 'build/img/hotels/hotel-09.jpg'],
    ['name' => 'Sandals Royal Caribbean', 'city' => 'Montego Bay', 'fallback' => 'build/img/hotels/hotel-10.jpg'],
    ['name' => 'Excellence Playa Mujeres', 'city' => 'Cancun', 'fallback' => 'build/img/hotels/hotel-11.jpg'],
    ['name' => 'Riu Palace', 'city' => 'Aruba', 'fallback' => 'build/img/hotels/hotel-12.jpg'],
];

foreach ($resorts as $index => $resort) {
    $imageUrl = asset($resort['fallback']);
    
    if ($googlePlacesEnabled) {
        $placeData = $googlePlaces->getPlaceDetails($resort['name'] . ' Resort', $resort['city']);
        if ($placeData && !empty($placeData['photos'][0]['medium'])) {
            $imageUrl = $placeData['photos'][0]['medium'];
        }
    }
    
    $resortImages[$index] = $imageUrl;
}
?>
@extends('layout.mainlayout')

@push('styles')
<style>
/* Hero Banner Styles */
.vacation-hero {
    @if($montegoHeroUseImage && $montegoHeroImage)
    background: linear-gradient(135deg, rgba(138,31,20,0.85) 0%, rgba(207,52,37,0.8) 50%, rgba(224,85,69,0.75) 100%), url('{{ asset('storage/' . $montegoHeroImage) }}');
    background-size: cover;
    background-position: center;
    @else
    background: linear-gradient(135deg, #8a1f14 0%, #CF3425 50%, #e05545 100%);
    @endif
    position: relative;
    overflow: hidden;
    padding: 120px 0 60px 0;
    min-height: 500px;
}

@if(!$montegoHeroUseImage || !$montegoHeroImage)
.vacation-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 80%;
    height: 200%;
    background: radial-gradient(circle, rgba(207,52,37,0.3) 0%, transparent 50%);
    animation: floatBubble 15s ease-in-out infinite;
}

.vacation-hero::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: 10%;
    width: 60%;
    height: 150%;
    background: radial-gradient(circle, rgba(152,170,48,0.25) 0%, transparent 50%);
    animation: floatBubble 20s ease-in-out infinite reverse;
}
@endif

@keyframes floatBubble {
    0%, 100% { transform: translateY(0) scale(1); }
    50% { transform: translateY(-30px) scale(1.1); }
}

.hero-hearts {
    position: absolute;
    top: 20%;
    right: 35%;
    z-index: 1;
}

.hero-hearts .heart {
    font-size: 40px;
    color: #CF3425;
    animation: pulse 2s infinite;
}

.hero-hearts .heart:nth-child(2) {
    font-size: 30px;
    color: #e05545;
    margin-left: 10px;
    animation-delay: 0.5s;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.deal-badge {
    background: #CF3425;
    color: white;
    padding: 8px 20px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
    display: inline-block;
    margin-bottom: 20px;
}

.hero-price {
    font-size: 90px;
    font-weight: 800;
    color: white;
    line-height: 1;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.2);
}

.hero-price-small {
    font-size: 60px;
    font-weight: 800;
    color: white;
}

.hero-price span {
    font-size: 24px;
    font-weight: 400;
    vertical-align: top;
}

.hero-subtitle {
    color: rgba(255,255,255,0.9);
    font-size: 18px;
    margin-bottom: 30px;
}

.hero-search-card {
    background: white;
    border-radius: 12px;
    padding: 18px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    position: relative;
    z-index: 2;
    max-width: 400px;
    margin-left: auto;
}

/* Feature Pills */
.feature-pills {
    background: #3d1812;
    padding: 20px 0;
}

.feature-pills .row {
    display: flex;
    justify-content: center;
}

.feature-pills .row > div {
    display: flex;
    justify-content: center;
}

.feature-pill {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #e05545;
    font-weight: 500;
    transition: all 0.3s ease;
    text-align: center;
    width: 100%;
    padding: 10px 15px;
}

.feature-pill:hover {
    color: #98AA30;
}

.feature-pill i:first-child {
    font-size: 32px;
    margin-right: 12px;
    flex-shrink: 0;
}

.feature-pill span {
    white-space: nowrap;
}

@media (max-width: 991px) {
    .feature-pill {
        justify-content: flex-start;
    }
    .feature-pill span {
        white-space: normal;
    }
}

/* Section Styles */
.section-title {
    font-size: 32px;
    font-weight: 700;
    color: #3d1812;
    margin-bottom: 30px;
}

/* Filter Tabs */
.filter-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 30px;
}

.filter-tab {
    padding: 10px 24px;
    border-radius: 50px;
    border: 2px solid #e0e0e0;
    background: white;
    color: #333;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.filter-tab:hover,
.filter-tab.active {
    background: #CF3425;
    color: white;
    border-color: #CF3425;
}

/* Package Cards */
.package-card {
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
    background: white;
}

.package-card:hover {
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    transform: translateY(-5px);
}

.package-card-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.package-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.package-card:hover .package-card-image img {
    transform: scale(1.1);
}

.vip-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: rgba(0,0,0,0.7);
    color: #ffd700;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
}

.save-badge {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: #CF3425;
    color: white;
    padding: 8px 15px;
    font-size: 13px;
    font-weight: 600;
    text-align: center;
}

.save-badge.green {
    background: #28a745;
}

.save-badge.gold {
    background: #ffd700;
    color: #3d1812;
}

.package-card-body {
    padding: 20px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.package-title {
    font-size: 18px;
    font-weight: 700;
    color: #3d1812;
    margin-bottom: 5px;
}

.package-rating {
    color: #ffc107;
    font-size: 14px;
    margin-bottom: 10px;
}

.package-date {
    color: #666;
    font-size: 14px;
    margin-bottom: 5px;
}

.package-route {
    color: #666;
    font-size: 14px;
    margin-bottom: 15px;
}

.package-details {
    font-size: 13px;
    color: #888;
    margin-bottom: 10px;
}

.package-price-section {
    margin-top: auto;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.price-label {
    font-size: 13px;
    color: #888;
}

.package-price {
    font-size: 36px;
    font-weight: 800;
    color: #CF3425;
}

.package-price span {
    font-size: 16px;
    font-weight: 400;
    color: #666;
}

.price-total {
    font-size: 14px;
    color: #888;
    text-decoration: line-through;
}

.offer-link {
    color: #CF3425;
    font-size: 13px;
    text-decoration: underline;
}

.package-perks {
    font-size: 12px;
    color: #666;
    margin-top: 10px;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}

.package-perks i {
    color: #ffd700;
}

.btn-package {
    background: #CF3425;
    color: white;
    border: none;
    padding: 14px 30px;
    border-radius: 8px;
    font-weight: 600;
    width: 100%;
    margin-top: 15px;
    transition: all 0.3s ease;
}

.btn-package:hover {
    background: #8a1f14;
    color: white;
    transform: translateY(-2px);
}

/* Cruise Card Specific */
.cruise-card {
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
    background: white;
    display: flex;
    flex-direction: column;
}

.cruise-card:hover {
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
}

.cruise-card-body {
    padding: 15px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.cruise-card-content {
    flex-grow: 1;
}

.cruise-card-footer {
    margin-top: auto;
}

.cruise-card-image {
    height: 180px;
    overflow: hidden;
    flex-shrink: 0;
}

.cruise-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cruise-brand {
    height: 40px;
    margin-bottom: 10px;
}

.cruise-brand img {
    height: 100%;
    object-fit: contain;
}

.cruise-title {
    font-size: 18px;
    font-weight: 700;
    color: #3d1812;
    margin-bottom: 15px;
}

.cruise-info {
    font-size: 13px;
    color: #666;
    margin-bottom: 8px;
    display: flex;
    align-items: flex-start;
}

.cruise-info i {
    color: #CF3425;
    margin-right: 8px;
    margin-top: 3px;
}

.btn-cruise {
    background: #CF3425;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 8px;
    font-weight: 600;
    width: 100%;
    transition: all 0.3s ease;
}

.btn-cruise:hover {
    background: #8a1f14;
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-price {
        font-size: 60px;
    }
    .hero-price-small {
        font-size: 40px;
    }
    .vacation-hero {
        padding: 40px 0;
        min-height: auto;
    }
}

/* Search Loading Screen Styles */
.search-loading-screen {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: white;
    z-index: 99999;
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: opacity 0.5s ease;
}

.search-loading-screen.active {
    display: flex;
}

.search-loading-screen.fade-out {
    opacity: 0;
    pointer-events: none;
}

.loading-icon-container {
    position: relative;
    width: 120px;
    height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 30px;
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
</style>
@endpush

@section('content')

    <!-- Search Loading Screen -->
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
            <p class="loading-trip-info" id="loadingTripInfo"></p>
        </div>
    </div>

    <!-- Hero Banner -->
    <section class="vacation-hero">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="deal-badge">
                        <i class="ti ti-bolt me-1"></i> {{ $montegoHeroBadgeText }}
                    </span>
                    
                    <div class="d-flex align-items-end flex-wrap mb-3">
                        <div class="me-4">
                            <p class="text-white mb-0 fs-18">{{ $montegoHeroPriceLabel }}</p>
                            <div class="hero-price">{{ $montegoHeroPriceAmount }}</div>
                            <p class="text-white mb-0">{{ $montegoHeroPriceSubtext }}</p>
                        </div>
                        @if($montegoHeroSecondaryAmount)
                        <div class="d-flex align-items-center mb-2">
                            <span class="text-white fs-18 me-2">+</span>
                        </div>
                        <div>
                            <p class="text-white mb-0 fs-18">{{ $montegoHeroSecondaryLabel }}</p>
                            <div class="hero-price-small">{{ $montegoHeroSecondaryAmount }}</div>
                            <p class="text-white mb-0">{{ $montegoHeroSecondarySubtext }}</p>
                        </div>
                        @endif
                    </div>
                    
                    <p class="hero-subtitle">
                        {{ $montegoHeroSubtitle }}
                    </p>
                    
                    <a href="{{ $montegoHeroButtonUrl ?: route('hotel-grid') }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold">
                        {{ $montegoHeroButtonText }}
                    </a>
                    
                    @if($montegoHeroDisclaimer)
                    <p class="text-white-50 mt-3 fs-12">
                        {{ $montegoHeroDisclaimer }}
                    </p>
                    @endif
                </div>
                
                <div class="col-lg-5 mt-4 mt-lg-0">
                    <div class="hero-search-card">
                        <!-- Search Tabs -->
                        <ul class="nav nav-tabs border-0 mb-2" role="tablist" style="font-size: 12px;">
                            <li class="nav-item">
                                <a class="nav-link active fw-semibold py-1 px-2" data-bs-toggle="tab" href="#searchFlightsHotel">
                                    <i class="ti ti-plane me-1"></i> Flights + Hotel
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fw-semibold py-1 px-2" data-bs-toggle="tab" href="#searchFlightsCruise">
                                    <i class="ti ti-ship me-1"></i> Flights + Cruise
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link fw-semibold py-1 px-2" data-bs-toggle="tab" href="#searchCruises">
                                    <i class="ti ti-anchor me-1"></i> Cruises
                                </a>
                            </li>
                        </ul>
                        
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="searchFlightsHotel">
                                <form action="{{ route('vacation-packages.search') }}" method="GET" id="montego-hotel-search-form">
                                    <!-- Origin (Departure City) -->
                                    <div class="mb-2 position-relative">
                                        <label class="form-label text-muted small mb-1">Flying From</label>
                                        <input type="text" id="montego-origin-display" class="form-control form-control-sm" placeholder="Start typing (e.g. New York)..." autocomplete="off">
                                        <input type="hidden" name="origin" id="montego-origin-code" required>
                                        <div id="montego-origin-suggestions" class="dropdown-menu w-100" style="max-height: 200px; overflow-y: auto;"></div>
                                    </div>
                                    <!-- Destination -->
                                    <div class="mb-2 position-relative">
                                        <label class="form-label text-muted small mb-1">Destination</label>
                                        <input type="text" id="montego-city-display" class="form-control form-control-sm" placeholder="Start typing (e.g. Montego Bay)..." autocomplete="off">
                                        <input type="hidden" name="destination" id="montego-city-code" required>
                                        <div id="montego-suggestions" class="dropdown-menu w-100" style="max-height: 200px; overflow-y: auto;"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mb-2">
                                            <label class="form-label text-muted small mb-1">Departure</label>
                                            <input type="text" class="form-control form-control-sm datetimepicker" name="departure_date" placeholder="Select date" required>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <label class="form-label text-muted small mb-1">Return</label>
                                            <input type="text" class="form-control form-control-sm datetimepicker" name="return_date" placeholder="Select date" required>
                                        </div>
                                    </div>
                                    <div class="mb-2 position-relative">
                                        <label class="form-label text-muted small mb-1">Guests</label>
                                        <div class="dropdown montego-guests-dropdown">
                                            <div class="form-control form-control-sm d-flex align-items-center justify-content-between" 
                                                 data-bs-toggle="dropdown" data-bs-auto-close="outside" 
                                                 style="cursor: pointer;" role="button">
                                                <span class="montego-guests-summary">1 Room, 2 Adults</span>
                                                <i class="ti ti-chevron-down"></i>
                                            </div>
                                            <div class="dropdown-menu w-100 p-3" style="min-width: 280px;">
                                                <h6 class="mb-3 fw-semibold">Select Guests</h6>
                                                <div class="mb-3 d-flex align-items-center justify-content-between">
                                                    <label class="form-label mb-0">Rooms</label>
                                                    <div class="d-flex align-items-center">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm montego-decrement" data-field="montego-rooms">
                                                            <i class="ti ti-minus"></i>
                                                        </button>
                                                        <input type="text" name="rooms" id="montego-rooms" class="form-control form-control-sm text-center mx-2" value="1" readonly style="width: 50px;">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm montego-increment" data-field="montego-rooms">
                                                            <i class="ti ti-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="mb-3 d-flex align-items-center justify-content-between">
                                                    <label class="form-label mb-0">Adults</label>
                                                    <div class="d-flex align-items-center">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm montego-decrement" data-field="montego-adults">
                                                            <i class="ti ti-minus"></i>
                                                        </button>
                                                        <input type="text" name="adults" id="montego-adults" class="form-control form-control-sm text-center mx-2" value="2" readonly style="width: 50px;">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm montego-increment" data-field="montego-adults">
                                                            <i class="ti ti-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="mb-3 d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <label class="form-label mb-0">Children</label>
                                                        <small class="text-muted d-block">Ages 2-12</small>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm montego-decrement" data-field="montego-children">
                                                            <i class="ti ti-minus"></i>
                                                        </button>
                                                        <input type="text" name="children" id="montego-children" class="form-control form-control-sm text-center mx-2" value="0" readonly style="width: 50px;">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm montego-increment" data-field="montego-children">
                                                            <i class="ti ti-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn btn-primary btn-sm w-100 montego-guests-apply">Apply</button>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm w-100 py-2">
                                        <i class="ti ti-search me-1"></i> Search Flights + Hotels
                                    </button>
                                </form>
                            </div>
                            <div class="tab-pane fade" id="searchFlightsCruise">
                                <p class="text-muted text-center py-3">
                                    <i class="ti ti-ship fs-3 d-block mb-1"></i>
                                    Coming Soon! Search for cruise + flight packages.
                                </p>
                            </div>
                            <div class="tab-pane fade" id="searchCruises">
                                <p class="text-muted text-center py-3">
                                    <i class="ti ti-anchor fs-3 d-block mb-1"></i>
                                    Coming Soon! Search for cruise-only packages.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Floating Hearts Animation -->
        <div style="position: absolute; top: 15%; right: 40%; z-index: 1;">
            <i class="ti ti-heart-filled" style="font-size: 50px; color: #CF3425; animation: pulse 2s infinite;"></i>
            <i class="ti ti-heart-filled" style="font-size: 35px; color: #e05545; margin-left: 15px; animation: pulse 2s infinite 0.5s;"></i>
        </div>
    </section>

    <!-- Feature Pills -->
    <section class="feature-pills">
        <div class="container">
            <div class="row justify-content-center align-items-stretch">
                <div class="col-lg-4 col-md-4 mb-3 mb-lg-0 d-flex">
                    <a href="#" class="feature-pill">
                        <i class="ti ti-luggage"></i>
                        <span>Free carry-on bag + exclusive perks <i class="ti ti-chevron-right ms-2"></i></span>
                    </a>
                </div>
                <div class="col-lg-4 col-md-4 mb-3 mb-lg-0 d-flex">
                    <a href="#" class="feature-pill">
                        <i class="ti ti-certificate"></i>
                        <span>Best Price Guarantee <i class="ti ti-chevron-right ms-2"></i></span>
                    </a>
                </div>
                <div class="col-lg-4 col-md-4 d-flex">
                    <a href="#" class="feature-pill">
                        <i class="ti ti-headset"></i>
                        <span>Free 24/7 trip planning + support <i class="ti ti-chevron-right ms-2"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Buses Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Featured buses</h2>
            
            <div class="filter-tabs">
                <button class="filter-tab active" data-filter="popular">Most popular</button>
                <button class="filter-tab" data-filter="express">Express Routes</button>
                <button class="filter-tab" data-filter="luxury">Luxury Coaches</button>
                <button class="filter-tab" data-filter="overnight">Overnight Trips</button>
                <button class="filter-tab" data-filter="economy">Budget Friendly</button>
                <button class="filter-tab" data-filter="scenic">Scenic Routes</button>
            </div>
            
            <div class="row g-4">
                <!-- Bus Card 1 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="cruise-card">
                        <div class="cruise-card-image">
                            <img src="{{ $busRouteImages[0] ?? asset('build/img/bus/bus-img-01.jpg') }}" alt="Bus" onerror="this.src='{{ asset('build/img/bus/bus-img-01.jpg') }}'">
                        </div>
                        <div class="cruise-card-body">
                            <div class="cruise-card-content">
                                <div class="cruise-brand">
                                    <span class="fw-bold text-danger fs-18">🚌 Greyhound</span>
                                </div>
                                <h5 class="cruise-title">New York to Washington DC Express</h5>
                                
                                <div class="cruise-info">
                                    <i class="ti ti-bus"></i>
                                    <span><strong>Bus Type:</strong> Luxury Coach</span>
                                </div>
                                <div class="cruise-info">
                                    <i class="ti ti-clock"></i>
                                    <span><strong>Duration:</strong> 4 hours 30 min</span>
                                </div>
                                <div class="cruise-info">
                                    <i class="ti ti-map-pin"></i>
                                    <span><strong>Departure:</strong> Port Authority, NYC</span>
                                </div>
                                <div class="cruise-info">
                                    <i class="ti ti-route"></i>
                                    <span><strong>Route:</strong> NYC - Philadelphia - Baltimore - Washington DC</span>
                                </div>
                                
                                <a href="#" class="offer-link d-block mb-3">Offer details & terms</a>
                            </div>
                            
                            <div class="cruise-card-footer">
                                <div class="border-top pt-3">
                                    <p class="price-label mb-0">One-way ticket starting at</p>
                                    <div class="d-flex align-items-baseline">
                                        <span class="package-price">$35</span>
                                        <span class="ms-2">per person</span>
                                    </div>
                                    <p class="price-total">WiFi & Power outlets included</p>
                                </div>
                                
                                <a href="{{ route('bus-list') }}" class="btn btn-cruise">Book this route</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Bus Card 2 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="cruise-card">
                        <div class="cruise-card-image">
                            <img src="{{ $busRouteImages[1] ?? asset('build/img/bus/bus-img-02.jpg') }}" alt="Bus" onerror="this.src='{{ asset('build/img/bus/bus-img-02.jpg') }}'">
                        </div>
                        <div class="cruise-card-body">
                            <div class="cruise-card-content">
                                <div class="cruise-brand">
                                    <span class="fw-bold text-danger fs-18">🚌 FlixBus</span>
                                </div>
                                <h5 class="cruise-title">Los Angeles to Las Vegas Weekend Trip</h5>
                                
                                <div class="cruise-info">
                                    <i class="ti ti-bus"></i>
                                    <span><strong>Bus Type:</strong> Double Decker</span>
                                </div>
                                <div class="cruise-info">
                                    <i class="ti ti-clock"></i>
                                    <span><strong>Duration:</strong> 5 hours</span>
                                </div>
                                <div class="cruise-info">
                                    <i class="ti ti-map-pin"></i>
                                    <span><strong>Departure:</strong> Union Station, LA</span>
                                </div>
                                <div class="cruise-info">
                                    <i class="ti ti-route"></i>
                                    <span><strong>Route:</strong> Los Angeles - Barstow - Las Vegas Strip</span>
                                </div>
                                
                                <a href="#" class="offer-link d-block mb-3">Offer details & terms</a>
                            </div>
                            
                            <div class="cruise-card-footer">
                                <div class="border-top pt-3">
                                    <p class="price-label mb-0">One-way ticket starting at</p>
                                    <div class="d-flex align-items-baseline">
                                        <span class="package-price">$29</span>
                                        <span class="ms-2">per person</span>
                                    </div>
                                    <p class="price-total">Free cancellation up to 3hrs before</p>
                                </div>
                                
                                <a href="{{ route('bus-list') }}" class="btn btn-cruise">Book this route</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Bus Card 3 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="cruise-card">
                        <div class="cruise-card-image">
                            <img src="{{ $busRouteImages[2] ?? asset('build/img/bus/bus-img-03.jpg') }}" alt="Bus" onerror="this.src='{{ asset('build/img/bus/bus-img-03.jpg') }}'">
                        </div>
                        <div class="cruise-card-body">
                            <div class="cruise-card-content">
                                <div class="cruise-brand">
                                    <span class="fw-bold text-danger fs-18">🚌 Megabus</span>
                                </div>
                                <h5 class="cruise-title">Boston to New York City Express</h5>
                                
                                <div class="cruise-info">
                                    <i class="ti ti-bus"></i>
                                    <span><strong>Bus Type:</strong> Premium Coach</span>
                                </div>
                                <div class="cruise-info">
                                    <i class="ti ti-clock"></i>
                                    <span><strong>Duration:</strong> 4 hours 15 min</span>
                                </div>
                                <div class="cruise-info">
                                    <i class="ti ti-map-pin"></i>
                                    <span><strong>Departure:</strong> South Station, Boston</span>
                                </div>
                                <div class="cruise-info">
                                    <i class="ti ti-route"></i>
                                    <span><strong>Route:</strong> Boston - Hartford - New York City</span>
                                </div>
                                
                                <a href="#" class="offer-link d-block mb-3">Offer details & terms</a>
                            </div>
                            
                            <div class="cruise-card-footer">
                                <div class="border-top pt-3">
                                    <p class="price-label mb-0">One-way ticket starting at</p>
                                    <div class="d-flex align-items-baseline">
                                        <span class="package-price">$25</span>
                                        <span class="ms-2">per person</span>
                                    </div>
                                    <p class="price-total">Extra legroom seats available</p>
                                </div>
                                
                                <a href="{{ route('bus-list') }}" class="btn btn-cruise">Book this route</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Bus Card 4 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="cruise-card">
                        <div class="cruise-card-image">
                            <img src="{{ $busRouteImages[3] ?? asset('build/img/bus/bus-img-04.jpg') }}" alt="Bus" onerror="this.src='{{ asset('build/img/bus/bus-img-04.jpg') }}'">
                        </div>
                        <div class="cruise-card-body">
                            <div class="cruise-card-content">
                                <div class="cruise-brand">
                                    <span class="fw-bold text-danger fs-18">🚌 BoltBus</span>
                                </div>
                                <h5 class="cruise-title">Miami to Orlando Theme Parks</h5>
                                
                                <div class="cruise-info">
                                    <i class="ti ti-bus"></i>
                                    <span><strong>Bus Type:</strong> Luxury Coach</span>
                                </div>
                                <div class="cruise-info">
                                    <i class="ti ti-clock"></i>
                                    <span><strong>Duration:</strong> 3 hours 45 min</span>
                                </div>
                                <div class="cruise-info">
                                    <i class="ti ti-map-pin"></i>
                                    <span><strong>Departure:</strong> Miami Central Station</span>
                                </div>
                                <div class="cruise-info">
                                    <i class="ti ti-route"></i>
                                    <span><strong>Route:</strong> Miami - Fort Lauderdale - West Palm Beach - Orlando</span>
                                </div>
                                
                                <a href="#" class="offer-link d-block mb-3">Offer details & terms</a>
                            </div>
                            
                            <div class="cruise-card-footer">
                                <div class="border-top pt-3">
                                    <p class="price-label mb-0">One-way ticket starting at</p>
                                    <div class="d-flex align-items-baseline">
                                        <span class="package-price">$32</span>
                                        <span class="ms-2">per person</span>
                                    </div>
                                    <p class="price-total">USB charging & entertainment</p>
                                </div>
                                
                                <a href="{{ route('bus-list') }}" class="btn btn-cruise">Book this route</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Deals Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex align-items-center flex-wrap mb-4">
                <h2 class="section-title mb-0 me-3">Popular deals on flights + hotel from</h2>
                <select class="form-select w-auto border-0 border-bottom rounded-0 bg-transparent fw-bold fs-20" style="border-bottom-width: 2px !important;">
                    <option>Anywhere</option>
                    <option>New York</option>
                    <option>Los Angeles</option>
                    <option>Miami</option>
                    <option>Chicago</option>
                </select>
            </div>
            
            <div class="row g-4">
                <!-- Package Card 1 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="package-card-image">
                            <img src="{{ $hotelImages[0] ?? asset('build/img/hotels/hotel-01.jpg') }}" alt="Hotel" onerror="this.src='{{ asset('build/img/hotels/hotel-01.jpg') }}'">
                            <div class="vip-badge">
                                <i class="ti ti-crown"></i> Very Important Perks!
                            </div>
                            <div class="save-badge">Save Up To 30%!</div>
                        </div>
                        <div class="package-card-body">
                            <h5 class="package-title">The Grove Resort & Water Park</h5>
                            <div class="package-rating">
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-half-filled"></i>
                                <i class="ti ti-star"></i>
                            </div>
                            <p class="package-date">Sat, May 16 - Wed, May 20, 2026</p>
                            <p class="package-route">Richmond, VA (RIC) to Orlando, FL (MCO)</p>
                            <p class="package-details">Roundtrip flights + 4 nights from</p>
                            
                            <div class="package-price-section">
                                <div class="d-flex align-items-baseline justify-content-between">
                                    <div>
                                        <span class="package-price">$416</span>
                                        <span>/person</span>
                                    </div>
                                </div>
                                <p class="price-total">$832 total</p>
                                <a href="#" class="offer-link">Offer details & terms</a>
                            </div>
                            
                            <div class="package-perks">
                                <p class="mb-1"><i class="ti ti-crown me-1"></i> <strong>Exclusive VIP treatment</strong> (4 nights min.)</p>
                                <p class="mb-0 small">Complimentary Parking - $35 value per night. $40 Credit Towards Room Upgrade.</p>
                            </div>
                            
                            <a href="{{ route('vacation-packages.search', [
                                'origin' => 'RIC',
                                'destination' => 'MCO',
                                'departure_date' => now()->addMonths(3)->format('Y-m-d'),
                                'return_date' => now()->addMonths(3)->addDays(4)->format('Y-m-d'),
                                'adults' => 2,
                                'children' => 0,
                                'rooms' => 1
                            ]) }}" class="btn btn-package">View hotel details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Package Card 2 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="package-card-image">
                            <img src="{{ $hotelImages[1] ?? asset('build/img/hotels/hotel-02.jpg') }}" alt="Hotel" onerror="this.src='{{ asset('build/img/hotels/hotel-02.jpg') }}'">
                            <div class="save-badge green">$50 per day F&B Credit, Up to $350 Credit per Stay!</div>
                        </div>
                        <div class="package-card-body">
                            <h5 class="package-title">Fontainebleau Las Vegas</h5>
                            <div class="package-rating">
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                            </div>
                            <p class="package-date">Sun, Mar 29 - Thu, Apr 2, 2026</p>
                            <p class="package-route">Boston, MA (BOS) to Las Vegas, NV (LAS)</p>
                            <p class="package-details">Roundtrip flights + 4 nights from</p>
                            
                            <div class="package-price-section">
                                <div class="d-flex align-items-baseline justify-content-between">
                                    <div>
                                        <span class="package-price">$452</span>
                                        <span>/person</span>
                                    </div>
                                </div>
                                <p class="price-total">$904 total</p>
                                <a href="#" class="offer-link">Offer details & terms</a>
                            </div>
                            
                            <a href="{{ route('vacation-packages.search', [
                                'origin' => 'BOS',
                                'destination' => 'LAS',
                                'departure_date' => now()->addMonths(4)->format('Y-m-d'),
                                'return_date' => now()->addMonths(4)->addDays(4)->format('Y-m-d'),
                                'adults' => 2,
                                'children' => 0,
                                'rooms' => 1
                            ]) }}" class="btn btn-package">View hotel details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Package Card 3 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="package-card-image">
                            <img src="{{ $hotelImages[2] ?? asset('build/img/hotels/hotel-03.jpg') }}" alt="Hotel" onerror="this.src='{{ asset('build/img/hotels/hotel-03.jpg') }}'">
                        </div>
                        <div class="package-card-body">
                            <h5 class="package-title">Hyatt Regency Cartagena</h5>
                            <div class="package-rating">
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-half-filled"></i>
                            </div>
                            <p class="package-date">Sat, Apr 11 - Wed, Apr 15, 2026</p>
                            <p class="package-route">Syracuse, NY (SYR) to Cartagena, Colombia (CTG)</p>
                            <p class="package-details">Roundtrip flights + 4 nights from</p>
                            
                            <div class="package-price-section">
                                <div class="d-flex align-items-baseline justify-content-between">
                                    <div>
                                        <span class="package-price">$704</span>
                                        <span>/person</span>
                                    </div>
                                </div>
                                <p class="price-total">$1408 total</p>
                                <a href="#" class="offer-link">Offer details & terms</a>
                            </div>
                            
                            <a href="{{ route('vacation-packages.search', [
                                'origin' => 'SYR',
                                'destination' => 'CTG',
                                'departure_date' => now()->addMonths(5)->format('Y-m-d'),
                                'return_date' => now()->addMonths(5)->addDays(4)->format('Y-m-d'),
                                'adults' => 2,
                                'children' => 0,
                                'rooms' => 1
                            ]) }}" class="btn btn-package">View hotel details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Package Card 4 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="package-card-image">
                            <img src="{{ $hotelImages[3] ?? asset('build/img/hotels/hotel-04.jpg') }}" alt="Hotel" onerror="this.src='{{ asset('build/img/hotels/hotel-04.jpg') }}'">
                            <div class="vip-badge">
                                <i class="ti ti-crown"></i> Very Important Perks!
                            </div>
                            <div class="save-badge">Save Up To 55%!</div>
                        </div>
                        <div class="package-card-body">
                            <h5 class="package-title">Grand Palladium Select Bavaro</h5>
                            <div class="package-rating">
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-half-filled"></i>
                            </div>
                            <p class="package-date">Tue, Sep 1 - Sat, Sep 5, 2026</p>
                            <p class="package-route">San Juan, Puerto Rico (SJU) to Punta Cana, DR (PUJ)</p>
                            <p class="package-details">Roundtrip flights + 4 nights from</p>
                            
                            <div class="package-price-section">
                                <div class="d-flex align-items-baseline justify-content-between">
                                    <div>
                                        <span class="package-price">$714</span>
                                        <span>/person</span>
                                    </div>
                                </div>
                                <p class="price-total">$1428 total</p>
                                <a href="#" class="offer-link">Offer details & terms</a>
                            </div>
                            
                            <div class="package-perks">
                                <p class="mb-1"><i class="ti ti-crown me-1"></i> <strong>Exclusive VIP treatment</strong> (4 nights min.)</p>
                                <p class="mb-0 small">45 Minutes of Hydrotherapy for 2 Adults. Guaranteed 2-Hour, Late Check-Out at 3pm. A Bottle of wine.</p>
                            </div>
                            
                            <a href="{{ route('vacation-packages.search', [
                                'origin' => 'SJU',
                                'destination' => 'PUJ',
                                'departure_date' => now()->addMonths(6)->format('Y-m-d'),
                                'return_date' => now()->addMonths(6)->addDays(4)->format('Y-m-d'),
                                'adults' => 2,
                                'children' => 0,
                                'rooms' => 1
                            ]) }}" class="btn btn-package">View hotel details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Family Friendly Stays Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Family Friendly Stays</h2>
            
            <div class="row g-4">
                <!-- Family Card 1 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="package-card-image">
                            <img src="{{ $familyHotelImages[0] ?? asset('build/img/hotels/hotel-05.jpg') }}" alt="Hotel" onerror="this.src='{{ asset('build/img/hotels/hotel-05.jpg') }}'">
                            <div class="save-badge green">November Escape Sale!</div>
                        </div>
                        <div class="package-card-body">
                            <h5 class="package-title">Melia Caribe Beach Resort, All Inclusive</h5>
                            <div class="package-rating">
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-half-filled"></i>
                            </div>
                            <p class="package-date">Mon, Aug 24 - Fri, Aug 28, 2026</p>
                            <p class="package-route">San Juan, Puerto Rico (SJU) to Punta Cana, DR (PUJ)</p>
                            <p class="package-details">Roundtrip flights + 4 nights from</p>
                            
                            <div class="package-price-section">
                                <div class="d-flex align-items-baseline justify-content-between">
                                    <div>
                                        <span class="package-price">$640</span>
                                        <span>/person</span>
                                    </div>
                                </div>
                                <p class="price-total">$1280 total</p>
                                <a href="#" class="offer-link">Offer details & terms</a>
                            </div>
                            
                            <a href="{{ route('hotel-grid') }}" class="btn btn-package">View hotel details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Family Card 2 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="package-card-image">
                            <img src="{{ $familyHotelImages[1] ?? asset('build/img/hotels/hotel-06.jpg') }}" alt="Hotel" onerror="this.src='{{ asset('build/img/hotels/hotel-06.jpg') }}'">
                        </div>
                        <div class="package-card-body">
                            <h5 class="package-title">Wyndham Alltra Punta Cana All Inclusive Resort</h5>
                            <div class="package-rating">
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                            </div>
                            <p class="package-date">Mon, Sep 7 - Fri, Sep 11, 2026</p>
                            <p class="package-route">San Juan, Puerto Rico (SJU) to Punta Cana, DR (PUJ)</p>
                            <p class="package-details">Roundtrip flights + 4 nights from</p>
                            
                            <div class="package-price-section">
                                <div class="d-flex align-items-baseline justify-content-between">
                                    <div>
                                        <span class="package-price">$706</span>
                                        <span>/person</span>
                                    </div>
                                </div>
                                <p class="price-total">$1412 total</p>
                                <a href="#" class="offer-link">Offer details & terms</a>
                            </div>
                            
                            <a href="{{ route('hotel-grid') }}" class="btn btn-package">View hotel details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Family Card 3 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="package-card-image">
                            <img src="{{ $familyHotelImages[2] ?? asset('build/img/hotels/hotel-07.jpg') }}" alt="Hotel" onerror="this.src='{{ asset('build/img/hotels/hotel-07.jpg') }}'">
                            <div class="vip-badge">
                                <i class="ti ti-crown"></i> Very Important Perks!
                            </div>
                            <div class="save-badge gold">$150 Resort Credit!</div>
                        </div>
                        <div class="package-card-body">
                            <h5 class="package-title">Sonesta Maho Beach Resort, Casino & Spa</h5>
                            <div class="package-rating">
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-half-filled"></i>
                            </div>
                            <p class="package-date">Sun, Sep 27 - Thu, Oct 1, 2026</p>
                            <p class="package-route">New York, NY (JFK) to St. Maarten (SXM)</p>
                            <p class="package-details">Roundtrip flights + 4 nights from</p>
                            
                            <div class="package-price-section">
                                <div class="d-flex align-items-baseline justify-content-between">
                                    <div>
                                        <span class="package-price">$858</span>
                                        <span>/person</span>
                                    </div>
                                </div>
                                <p class="price-total">$1716 total</p>
                                <a href="#" class="offer-link">Offer details & terms</a>
                            </div>
                            
                            <div class="package-perks">
                                <p class="mb-1"><i class="ti ti-crown me-1"></i> <strong>Exclusive VIP treatment</strong> (4 nights min.)</p>
                                <p class="mb-0 small">$150 Resort Credit, per room per stay.</p>
                            </div>
                            
                            <a href="{{ route('hotel-grid') }}" class="btn btn-package">View hotel details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Family Card 4 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="package-card-image">
                            <img src="{{ $familyHotelImages[3] ?? asset('build/img/hotels/hotel-08.jpg') }}" alt="Hotel" onerror="this.src='{{ asset('build/img/hotels/hotel-08.jpg') }}'">
                        </div>
                        <div class="package-card-body">
                            <h5 class="package-title">Royalton Blue Waters Montego Bay, All Inclusive</h5>
                            <div class="package-rating">
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-half-filled"></i>
                            </div>
                            <p class="package-date">Fri, Sep 25 - Tue, Sep 29, 2026</p>
                            <p class="package-route">New York, NY (JFK) to Montego Bay, Jamaica (MBJ)</p>
                            <p class="package-details">Roundtrip flights + 4 nights from</p>
                            
                            <div class="package-price-section">
                                <div class="d-flex align-items-baseline justify-content-between">
                                    <div>
                                        <span class="package-price">$931</span>
                                        <span>/person</span>
                                    </div>
                                </div>
                                <p class="price-total">$1862 total</p>
                                <a href="#" class="offer-link">Offer details & terms</a>
                            </div>
                            
                            <a href="{{ route('hotel-grid') }}" class="btn btn-package">View hotel details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- All Inclusive Resorts Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title">All-Inclusive Resorts</h2>
            
            <div class="row g-4">
                <!-- Resort Card 1 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="package-card-image">
                            <img src="{{ $resortImages[0] ?? asset('build/img/hotels/hotel-09.jpg') }}" alt="Hotel" onerror="this.src='{{ asset('build/img/hotels/hotel-09.jpg') }}'">
                            <div class="save-badge">Adults Only Paradise!</div>
                        </div>
                        <div class="package-card-body">
                            <h5 class="package-title">Secrets Royal Beach Punta Cana</h5>
                            <div class="package-rating">
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                            </div>
                            <p class="package-date">Sat, Oct 10 - Wed, Oct 14, 2026</p>
                            <p class="package-route">New York, NY (JFK) to Punta Cana, DR (PUJ)</p>
                            <p class="package-details">Roundtrip flights + 4 nights from</p>
                            
                            <div class="package-price-section">
                                <span class="package-price">$899</span>
                                <span>/person</span>
                                <p class="price-total">$1798 total</p>
                            </div>
                            
                            <a href="{{ route('hotel-grid') }}" class="btn btn-package">View hotel details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Resort Card 2 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="package-card-image">
                            <img src="{{ $resortImages[1] ?? asset('build/img/hotels/hotel-10.jpg') }}" alt="Hotel" onerror="this.src='{{ asset('build/img/hotels/hotel-10.jpg') }}'">
                            <div class="vip-badge">
                                <i class="ti ti-crown"></i> Very Important Perks!
                            </div>
                            <div class="save-badge green">Save Up To 40%!</div>
                        </div>
                        <div class="package-card-body">
                            <h5 class="package-title">Sandals Royal Caribbean</h5>
                            <div class="package-rating">
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                            </div>
                            <p class="package-date">Mon, Nov 2 - Fri, Nov 6, 2026</p>
                            <p class="package-route">Miami, FL (MIA) to Montego Bay, Jamaica (MBJ)</p>
                            <p class="package-details">Roundtrip flights + 4 nights from</p>
                            
                            <div class="package-price-section">
                                <span class="package-price">$1,245</span>
                                <span>/person</span>
                                <p class="price-total">$2490 total</p>
                            </div>
                            
                            <div class="package-perks">
                                <p class="mb-0"><i class="ti ti-crown me-1"></i> <strong>Unlimited premium spirits, 24hr room service, water sports included</strong></p>
                            </div>
                            
                            <a href="{{ route('hotel-grid') }}" class="btn btn-package">View hotel details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Resort Card 3 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="package-card-image">
                            <img src="{{ $resortImages[2] ?? asset('build/img/hotels/hotel-11.jpg') }}" alt="Hotel" onerror="this.src='{{ asset('build/img/hotels/hotel-11.jpg') }}'">
                            <div class="save-badge">Honeymoon Special!</div>
                        </div>
                        <div class="package-card-body">
                            <h5 class="package-title">Excellence Playa Mujeres</h5>
                            <div class="package-rating">
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                            </div>
                            <p class="package-date">Thu, Dec 10 - Mon, Dec 14, 2026</p>
                            <p class="package-route">Chicago, IL (ORD) to Cancun, Mexico (CUN)</p>
                            <p class="package-details">Roundtrip flights + 4 nights from</p>
                            
                            <div class="package-price-section">
                                <span class="package-price">$1,089</span>
                                <span>/person</span>
                                <p class="price-total">$2178 total</p>
                            </div>
                            
                            <a href="{{ route('hotel-grid') }}" class="btn btn-package">View hotel details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Resort Card 4 -->
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="package-card">
                        <div class="package-card-image">
                            <img src="{{ $resortImages[3] ?? asset('build/img/hotels/hotel-12.jpg') }}" alt="Hotel" onerror="this.src='{{ asset('build/img/hotels/hotel-12.jpg') }}'">
                            <div class="vip-badge">
                                <i class="ti ti-crown"></i> Very Important Perks!
                            </div>
                        </div>
                        <div class="package-card-body">
                            <h5 class="package-title">Riu Palace Aruba</h5>
                            <div class="package-rating">
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-filled"></i>
                                <i class="ti ti-star-half-filled"></i>
                            </div>
                            <p class="package-date">Fri, Jan 15 - Tue, Jan 19, 2027</p>
                            <p class="package-route">Atlanta, GA (ATL) to Aruba (AUA)</p>
                            <p class="package-details">Roundtrip flights + 4 nights from</p>
                            
                            <div class="package-price-section">
                                <span class="package-price">$1,156</span>
                                <span>/person</span>
                                <p class="price-total">$2312 total</p>
                            </div>
                            
                            <div class="package-perks">
                                <p class="mb-0"><i class="ti ti-crown me-1"></i> <strong>Free room upgrade & $100 spa credit</strong></p>
                            </div>
                            
                            <a href="{{ route('hotel-grid') }}" class="btn btn-package">View hotel details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Banner -->
    <section class="py-5" style="background: linear-gradient(135deg, #3d1812 0%, #CF3425 100%);">
        <div class="container text-center">
            <h2 class="text-white mb-3 display-6 fw-bold">Ready for Your Dream Vacation?</h2>
            <p class="text-white-50 fs-18 mb-4">Book now and save big on flights + hotel packages. Best price guaranteed!</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('hotel-grid') }}" class="btn btn-light btn-lg px-5 rounded-pill">
                    <i class="ti ti-building me-2"></i> Browse Hotels
                </a>
                <a href="{{ route('flight-list') }}" class="btn btn-outline-light btn-lg px-5 rounded-pill">
                    <i class="ti ti-plane me-2"></i> Search Flights
                </a>
                <a href="{{ route('cruise-grid') }}" class="btn btn-outline-light btn-lg px-5 rounded-pill">
                    <i class="ti ti-ship me-2"></i> Explore Cruises
                </a>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter tabs functionality
    const filterTabs = document.querySelectorAll('.filter-tab');
    filterTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            filterTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            // Add actual filtering logic here when needed
        });
    });

    // ========================================
    // City Auto-suggest for Montego Vacations
    // ========================================
    let montegoCurrentFocus = -1;
    const montegoCityInput = document.getElementById('montego-city-display');
    const montegoSuggestionsDiv = document.getElementById('montego-suggestions');
    const montegoCityCode = document.getElementById('montego-city-code');

    if (montegoCityInput) {
        montegoCityInput.addEventListener('input', function(e) {
            const keyword = this.value;
            montegoCurrentFocus = -1;

            if (keyword.length < 3) {
                montegoSuggestionsDiv.innerHTML = '';
                montegoSuggestionsDiv.classList.remove('show');
                return;
            }

            fetch(`{{ url('/api/cities') }}?keyword=${encodeURIComponent(keyword)}`)
                .then(response => response.json())
                .then(data => {
                    montegoSuggestionsDiv.innerHTML = '';

                    if (data.length > 0) {
                        data.forEach((city, index) => {
                            const item = document.createElement('div');
                            item.className = 'dropdown-item';
                            item.style.cursor = 'pointer';
                            item.textContent = `${city.name} (${city.iataCode})`;
                            item.setAttribute('data-index', index);
                            item.onclick = function() {
                                montegoCityInput.value = `${city.name} (${city.iataCode})`;
                                montegoCityCode.value = city.iataCode;
                                montegoSuggestionsDiv.classList.remove('show');
                                montegoSuggestionsDiv.innerHTML = '';
                            };
                            montegoSuggestionsDiv.appendChild(item);
                        });
                        montegoSuggestionsDiv.classList.add('show');
                    } else {
                        montegoSuggestionsDiv.classList.remove('show');
                    }
                })
                .catch(error => {
                    console.error('City suggestions error:', error);
                    montegoSuggestionsDiv.innerHTML = '';
                    montegoSuggestionsDiv.classList.remove('show');
                });
        });

        // Handle keyboard navigation
        montegoCityInput.addEventListener('keydown', function(e) {
            const items = montegoSuggestionsDiv.querySelectorAll('.dropdown-item');

            if (e.keyCode === 40) { // Down arrow
                e.preventDefault();
                montegoCurrentFocus++;
                if (montegoCurrentFocus >= items.length) montegoCurrentFocus = 0;
                setMontegoActive(items, montegoCurrentFocus);
            } else if (e.keyCode === 38) { // Up arrow
                e.preventDefault();
                montegoCurrentFocus--;
                if (montegoCurrentFocus < 0) montegoCurrentFocus = items.length - 1;
                setMontegoActive(items, montegoCurrentFocus);
            } else if (e.keyCode === 13) { // Enter
                e.preventDefault();
                if (montegoCurrentFocus > -1 && items[montegoCurrentFocus]) {
                    items[montegoCurrentFocus].click();
                }
            }
        });
    }

    function setMontegoActive(items, index) {
        items.forEach(item => item.classList.remove('active'));
        if (items[index]) {
            items[index].classList.add('active');
            items[index].style.backgroundColor = '#e9ecef';
        }
        items.forEach((item, i) => {
            if (i !== index) item.style.backgroundColor = '';
        });
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (montegoCityInput && montegoSuggestionsDiv) {
            if (e.target !== montegoCityInput && !montegoSuggestionsDiv.contains(e.target)) {
                montegoSuggestionsDiv.classList.remove('show');
                montegoSuggestionsDiv.innerHTML = '';
                montegoCurrentFocus = -1;
            }
        }
        // Also close origin suggestions
        const originSuggestions = document.getElementById('montego-origin-suggestions');
        const originInput = document.getElementById('montego-origin-display');
        if (originInput && originSuggestions) {
            if (e.target !== originInput && !originSuggestions.contains(e.target)) {
                originSuggestions.classList.remove('show');
                originSuggestions.innerHTML = '';
            }
        }
    });

    // ========================================
    // Origin (Departure City) Auto-suggest
    // ========================================
    const montegoOriginInput = document.getElementById('montego-origin-display');
    const montegoOriginSuggestions = document.getElementById('montego-origin-suggestions');
    const montegoOriginCode = document.getElementById('montego-origin-code');
    let montegoOriginFocus = -1;

    if (montegoOriginInput) {
        montegoOriginInput.addEventListener('input', function(e) {
            const keyword = this.value;
            montegoOriginFocus = -1;

            if (keyword.length < 2) {
                montegoOriginSuggestions.innerHTML = '';
                montegoOriginSuggestions.classList.remove('show');
                return;
            }

            fetch(`{{ url('/api/cities') }}?keyword=${encodeURIComponent(keyword)}`)
                .then(response => response.json())
                .then(data => {
                    montegoOriginSuggestions.innerHTML = '';

                    if (data.length > 0) {
                        data.forEach((city, index) => {
                            const item = document.createElement('div');
                            item.className = 'dropdown-item';
                            item.style.cursor = 'pointer';
                            item.textContent = `${city.name} (${city.iataCode})`;
                            item.setAttribute('data-index', index);
                            item.onclick = function() {
                                montegoOriginInput.value = `${city.name} (${city.iataCode})`;
                                montegoOriginCode.value = city.iataCode;
                                montegoOriginSuggestions.classList.remove('show');
                                montegoOriginSuggestions.innerHTML = '';
                            };
                            montegoOriginSuggestions.appendChild(item);
                        });
                        montegoOriginSuggestions.classList.add('show');
                    } else {
                        montegoOriginSuggestions.classList.remove('show');
                    }
                })
                .catch(error => {
                    console.error('Origin suggestions error:', error);
                    montegoOriginSuggestions.innerHTML = '';
                    montegoOriginSuggestions.classList.remove('show');
                });
        });

        // Handle keyboard navigation for origin
        montegoOriginInput.addEventListener('keydown', function(e) {
            const items = montegoOriginSuggestions.querySelectorAll('.dropdown-item');

            if (e.keyCode === 40) { // Down arrow
                e.preventDefault();
                montegoOriginFocus++;
                if (montegoOriginFocus >= items.length) montegoOriginFocus = 0;
                setOriginActive(items, montegoOriginFocus);
            } else if (e.keyCode === 38) { // Up arrow
                e.preventDefault();
                montegoOriginFocus--;
                if (montegoOriginFocus < 0) montegoOriginFocus = items.length - 1;
                setOriginActive(items, montegoOriginFocus);
            } else if (e.keyCode === 13) { // Enter
                e.preventDefault();
                if (montegoOriginFocus > -1 && items[montegoOriginFocus]) {
                    items[montegoOriginFocus].click();
                }
            }
        });
    }

    function setOriginActive(items, index) {
        items.forEach(item => item.classList.remove('active'));
        if (items[index]) {
            items[index].classList.add('active');
            items[index].style.backgroundColor = '#e9ecef';
        }
        items.forEach((item, i) => {
            if (i !== index) item.style.backgroundColor = '';
        });
    }

    // ========================================
    // Form Validation for Vacation Package Search
    // ========================================
    const montegoHotelForm = document.getElementById('montego-hotel-search-form');
    if (montegoHotelForm) {
        montegoHotelForm.addEventListener('submit', function(e) {
            const originCode = montegoOriginCode ? montegoOriginCode.value : '';
            const cityCode = montegoCityCode.value;
            
            // Validate origin
            if (!originCode || originCode === 'undefined' || originCode.length !== 3) {
                e.preventDefault();
                alert('Please select a departure city from the dropdown suggestions.');
                return false;
            }
            
            // Validate destination
            if (!cityCode || cityCode === 'undefined' || cityCode.length !== 3) {
                e.preventDefault();
                alert('Please select a destination from the dropdown suggestions.');
                return false;
            }
            
            // Check that origin and destination are different
            if (originCode === cityCode) {
                e.preventDefault();
                alert('Origin and destination cannot be the same. Please select different cities.');
                return false;
            }
        });
    }

    // ========================================
    // Guests Dropdown Functionality
    // ========================================
    // Increment buttons
    document.querySelectorAll('.montego-increment').forEach(btn => {
        btn.addEventListener('click', function() {
            const fieldId = this.getAttribute('data-field');
            const input = document.getElementById(fieldId);
            let value = parseInt(input.value) || 0;
            if (value < 9) {
                input.value = value + 1;
            }
        });
    });

    // Decrement buttons
    document.querySelectorAll('.montego-decrement').forEach(btn => {
        btn.addEventListener('click', function() {
            const fieldId = this.getAttribute('data-field');
            const input = document.getElementById(fieldId);
            let value = parseInt(input.value) || 0;
            const minValue = (fieldId === 'montego-rooms' || fieldId === 'montego-adults') ? 1 : 0;
            if (value > minValue) {
                input.value = value - 1;
            }
        });
    });

    // Apply button
    const montegoGuestsApply = document.querySelector('.montego-guests-apply');
    if (montegoGuestsApply) {
        montegoGuestsApply.addEventListener('click', function() {
            updateMontegoGuestsSummary();
            // Close dropdown
            const dropdown = this.closest('.dropdown-menu');
            if (dropdown) {
                const bsDropdown = bootstrap.Dropdown.getInstance(dropdown.previousElementSibling);
                if (bsDropdown) {
                    bsDropdown.hide();
                } else {
                    dropdown.classList.remove('show');
                }
            }
        });
    }

    function updateMontegoGuestsSummary() {
        const rooms = parseInt(document.getElementById('montego-rooms').value) || 1;
        const adults = parseInt(document.getElementById('montego-adults').value) || 1;
        const children = parseInt(document.getElementById('montego-children').value) || 0;

        let summary = `${rooms} Room${rooms > 1 ? 's' : ''}, ${adults} Adult${adults > 1 ? 's' : ''}`;
        if (children > 0) {
            summary += `, ${children} Child${children > 1 ? 'ren' : ''}`;
        }

        document.querySelector('.montego-guests-summary').textContent = summary;
    }

    // ========================================
    // Search Loading Screen Animation
    // ========================================
    const loadingScreen = document.getElementById('searchLoadingScreen');
    const progressFill = document.getElementById('loadingProgressFill');
    const loadingStatus = document.getElementById('loadingStatus');
    const loadingSubtitle = document.getElementById('loadingSubtitle');
    const loadingIconContainer = document.getElementById('loadingIconContainer');
    const loadingTripInfo = document.getElementById('loadingTripInfo');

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
    let messageInterval = null;
    let progressInterval = null;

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

    function startLoadingAnimation(tripInfoText) {
        // Show loading screen
        loadingScreen.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        // Set trip info
        if (loadingTripInfo && tripInfoText) {
            loadingTripInfo.innerHTML = tripInfoText;
        }
        
        // Reset state
        currentStateIndex = 0;
        progress = 0;
        progressFill.style.width = '0%';
        
        // Start with first state immediately
        updateLoadingState();
        
        // Rotate messages every 1.5 seconds
        messageInterval = setInterval(() => {
            updateLoadingState();
        }, 1500);
        
        // Animate progress bar (slower since we're waiting for page navigation)
        progressInterval = setInterval(() => {
            progress += Math.random() * 8 + 3;
            if (progress > 95) progress = 95; // Cap at 95% while waiting
            progressFill.style.width = progress + '%';
        }, 500);
    }

    // Attach to vacation packages search form
    const montegoSearchForm = document.getElementById('montego-hotel-search-form');
    if (montegoSearchForm) {
        montegoSearchForm.addEventListener('submit', function(e) {
            // Get form values for trip info display
            const cityDisplay = document.getElementById('montego-city-display');
            const departDate = document.getElementById('montego-departure-date');
            const returnDate = document.getElementById('montego-return-date');
            
            let tripInfo = '';
            if (cityDisplay && cityDisplay.value) {
                tripInfo += cityDisplay.value + '<br>';
            }
            if (departDate && departDate.value && returnDate && returnDate.value) {
                const dept = new Date(departDate.value);
                const ret = new Date(returnDate.value);
                tripInfo += `Departure: ${dept.toLocaleDateString('en-US', {month: '2-digit', day: '2-digit', year: '2-digit'})} • Return: ${ret.toLocaleDateString('en-US', {month: '2-digit', day: '2-digit', year: '2-digit'})}`;
            }
            
            startLoadingAnimation(tripInfo);
        });
    }

    // Attach to all vacation package links (deal cards)
    document.querySelectorAll('a[href*="vacation-packages/search"]').forEach(link => {
        link.addEventListener('click', function(e) {
            // Extract destination from URL or link text
            const href = this.getAttribute('href');
            const destinationMatch = href.match(/destination=([^&]+)/);
            let tripInfo = '';
            
            if (destinationMatch) {
                tripInfo = decodeURIComponent(destinationMatch[1]);
            }
            
            startLoadingAnimation(tripInfo);
        });
    });
});
</script>
@endpush
