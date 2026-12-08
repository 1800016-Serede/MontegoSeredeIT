<?php 
$page="vacation-packages"; 
use App\Services\GooglePlacesService;

// Initialize Google Places Service
$googlePlaces = app(GooglePlacesService::class);
$googlePlacesEnabled = $googlePlaces->isConfigured();

// Calculate nights
$departureDate = \Carbon\Carbon::parse($params['departure_date']);
$returnDate = \Carbon\Carbon::parse($params['return_date']);
$nights = $departureDate->diffInDays($returnDate);

// Get hotel and flight data
$hotel = $package['hotel'] ?? [];
$flight = $package['flight'] ?? [];

// Fetch comprehensive Google Places data for the hotel
$googlePlaceData = null;
$nearbyPlaces = null;
$fallbackImage = asset('build/img/hotels/hotel-01.jpg');

if ($googlePlacesEnabled) {
    $hotelCity = $hotel['city'] ?? ($destination['name'] ?? '');
    $hotelName = $hotel['name'] ?? 'Hotel';
    $hotelCountry = $destination['country'] ?? '';
    
    // Get full place details from Google
    $googlePlaceData = $googlePlaces->getPlaceDetails($hotelName, $hotelCity, $hotelCountry);
    
    // Get nearby restaurants and attractions if we have coordinates
    if ($googlePlaceData && !empty($googlePlaceData['geometry']['location'])) {
        $lat = $googlePlaceData['geometry']['location']['lat'];
        $lng = $googlePlaceData['geometry']['location']['lng'];
        $nearbyPlaces = $googlePlaces->getAllNearbyPlaces($lat, $lng);
    }
}

// Extract data from Google Places or use fallbacks
$displayName = $googlePlaceData['name'] ?? $hotel['name'] ?? 'Hotel';
$displayAddress = $googlePlaceData['address'] ?? $hotel['address'] ?? '';
$googleRating = $googlePlaceData['rating'] ?? null;
$totalReviews = $googlePlaceData['total_reviews'] ?? 0;
$hotelWebsite = $googlePlaceData['website'] ?? null;
$hotelPhone = $googlePlaceData['phone'] ?? null;
$mapsUrl = $googlePlaceData['maps_url'] ?? null;
$googleReviews = $googlePlaceData['reviews'] ?? [];
$googlePhotos = $googlePlaceData['photos'] ?? [];

// Build gallery images from Google Places or fallbacks
$displayImage = !empty($googlePhotos[0]['large']) ? $googlePhotos[0]['large'] : ($hotel['image'] ?? $fallbackImage);
$galleryImages = [];
if (!empty($googlePhotos)) {
    // Use Google Places photos (skip first one as it's the main image)
    for ($i = 1; $i < min(count($googlePhotos), 5); $i++) {
        $galleryImages[] = $googlePhotos[$i]['medium'] ?? $googlePhotos[$i]['large'] ?? $fallbackImage;
    }
}
// Fill remaining slots with fallbacks if needed
while (count($galleryImages) < 4) {
    $galleryImages[] = asset('build/img/hotels/hotel-0' . ((count($galleryImages) % 12) + 2) . '.jpg');
}

// Extract nearby restaurants and attractions
$nearbyRestaurants = $nearbyPlaces['restaurants'] ?? [];
$nearbyAttractions = $nearbyPlaces['attractions'] ?? [];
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

/* Trip Summary Bar */
.trip-summary-bar {
    background: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
    padding: 15px 0;
}

.trip-summary-bar .trip-info {
    font-size: 14px;
    color: #1a3a5c;
    font-weight: 500;
}

.trip-summary-bar .back-link {
    color: #1a3a5c;
    font-weight: 600;
    text-decoration: none;
}

.trip-summary-bar .back-link:hover {
    color: #CF3425;
}

.trip-summary-bar .modify-btn {
    border: 1px solid #1a3a5c;
    color: #1a3a5c;
    padding: 6px 15px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
}

.trip-summary-bar .modify-btn:hover {
    background: #1a3a5c;
    color: white;
}

/* Hotel Header */
.hotel-header {
    padding: 30px 0 20px;
    border-bottom: 1px solid #eee;
}

.hotel-name {
    font-size: 28px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 5px;
}

.hotel-address {
    color: #666;
    font-size: 14px;
    margin-bottom: 10px;
}

.hotel-address a {
    color: #1a3a5c;
    text-decoration: none;
    font-weight: 500;
}

.hotel-address a:hover {
    text-decoration: underline;
}

.star-rating {
    color: #ffc107;
    font-size: 18px;
    margin-bottom: 8px;
}

/* Google Rating Styles */
.google-rating {
    background: #f8f9fa;
    border-radius: 6px;
    padding: 6px 12px;
    display: inline-flex;
}

.hotel-contact a {
    color: #1a3a5c;
    transition: color 0.2s ease;
}

.hotel-contact a:hover {
    color: #CF3425;
}

.tripadvisor-rating {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 13px;
    color: #00aa6c;
}

.tripadvisor-rating .dots {
    display: flex;
    gap: 2px;
}

.tripadvisor-rating .dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #00aa6c;
}

.tripadvisor-rating .dot.half {
    background: linear-gradient(90deg, #00aa6c 50%, #e0e0e0 50%);
}

.tripadvisor-rating .dot.empty {
    background: #e0e0e0;
}

/* Price Box */
.price-box {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    position: sticky;
    top: 100px;
}

.price-guarantee {
    color: #1a3a5c;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.price-guarantee i {
    color: #28a745;
}

.price-label {
    font-size: 13px;
    color: #666;
    margin-bottom: 5px;
}

.price-amount {
    font-size: 32px;
    font-weight: 800;
    color: #1a3a5c;
}

.price-sub {
    font-size: 13px;
    color: #666;
    margin-bottom: 15px;
}

.btn-select-room {
    background: #1a3a5c;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 8px;
    font-weight: 600;
    width: 100%;
    transition: all 0.3s ease;
}

.btn-select-room:hover {
    background: #CF3425;
    color: white;
}

/* Gallery */
.hotel-gallery {
    margin: 30px 0;
}

.gallery-main {
    border-radius: 12px;
    overflow: hidden;
    height: 400px;
}

.gallery-main img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.gallery-thumbs {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.gallery-thumb {
    border-radius: 8px;
    overflow: hidden;
    height: 125px;
    cursor: pointer;
    position: relative;
}

.gallery-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-thumb:hover img {
    transform: scale(1.1);
}

.gallery-thumb-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(0,0,0,0.6);
    color: white;
    padding: 8px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

/* Accordion Sections */
.detail-accordion {
    margin: 30px 0;
}

.detail-accordion .accordion-item {
    border: none;
    border-bottom: 1px solid #eee;
}

.detail-accordion .accordion-button {
    font-size: 18px;
    font-weight: 600;
    color: #1a3a5c;
    padding: 20px 0;
    background: transparent;
    box-shadow: none;
}

.detail-accordion .accordion-button:not(.collapsed) {
    color: #1a3a5c;
    background: transparent;
}

.detail-accordion .accordion-button::after {
    background-size: 16px;
}

.detail-accordion .accordion-body {
    padding: 0 0 20px 0;
    color: #666;
    font-size: 14px;
    line-height: 1.6;
}

/* Amenities Sidebar */
.amenities-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
}

.amenities-card h5 {
    font-size: 16px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.amenity-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    font-size: 13px;
    color: #444;
}

.amenity-item i {
    color: #1a3a5c;
    font-size: 16px;
    width: 20px;
}

.policies-item {
    font-size: 13px;
    color: #666;
    margin-bottom: 5px;
}

/* Trip Details Section */
.trip-details-section {
    background: white;
    border-top: 1px solid #eee;
    padding: 30px 0;
    margin-top: 30px;
}

.trip-details-section h3 {
    font-size: 22px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #1a3a5c;
}

.trip-summary {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
}

.trip-summary-text {
    font-size: 15px;
    color: #666;
}

.trip-total-price {
    text-align: right;
}

.trip-total-label {
    font-size: 12px;
    color: #888;
}

.trip-total-amount {
    font-size: 28px;
    font-weight: 800;
    color: #1a3a5c;
}

/* Room Selection Section */
.room-selection-section {
    padding: 30px 0;
}

.room-selection-section h3 {
    font-size: 22px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #1a3a5c;
}

.room-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
}

.room-card-header {
    margin-bottom: 15px;
}

.room-name {
    font-size: 18px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 3px;
}

.room-availability {
    font-size: 13px;
    color: #e67e22;
    font-weight: 500;
}

.room-details-link {
    color: #1a3a5c;
    font-size: 13px;
    text-decoration: none;
}

.room-details-link:hover {
    text-decoration: underline;
}

.room-content {
    display: flex;
    gap: 20px;
}

.room-image {
    width: 200px;
    height: 150px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
    position: relative;
}

.room-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.room-image-count {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: rgba(0,0,0,0.7);
    color: white;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11px;
}

.room-options {
    flex-grow: 1;
}

.room-option {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 15px;
    border: 1px solid #eee;
    border-radius: 8px;
    margin-bottom: 10px;
    background: #fafafa;
}

.room-option:hover {
    border-color: #1a3a5c;
    background: white;
}

.room-option-details {
    flex-grow: 1;
}

.room-specials-label {
    font-size: 11px;
    font-weight: 700;
    color: #1a3a5c;
    text-transform: uppercase;
    margin-bottom: 5px;
}

.room-specials-list {
    font-size: 13px;
    color: #444;
    margin-bottom: 5px;
}

.room-cancel-policy {
    font-size: 12px;
    color: #28a745;
    margin-bottom: 5px;
}

.room-cancel-link {
    color: #1a3a5c;
    font-size: 12px;
    text-decoration: none;
}

.room-cancel-link:hover {
    text-decoration: underline;
}

.room-option-price {
    text-align: right;
    min-width: 100px;
}

.room-price-extra {
    font-size: 18px;
    font-weight: 700;
    color: #28a745;
}

.room-price-label {
    font-size: 11px;
    color: #888;
}

.btn-book-room {
    background: #1a3a5c;
    color: white;
    border: none;
    padding: 8px 25px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 13px;
    margin-top: 10px;
    transition: all 0.3s ease;
}

.btn-book-room:hover {
    background: #CF3425;
    color: white;
}

.show-more-options {
    text-align: center;
    margin-top: 15px;
}

.show-more-btn {
    border: 1px solid #1a3a5c;
    color: #1a3a5c;
    background: white;
    padding: 8px 20px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
}

.show-more-btn:hover {
    background: #f0f0f0;
}

/* Similar Hotels Section */
.similar-hotels-section {
    padding: 30px 0;
    background: #f8f9fa;
}

.similar-hotels-section h3 {
    font-size: 22px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #1a3a5c;
}

.similar-hotel-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.similar-hotel-card:hover {
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transform: translateY(-3px);
}

.similar-hotel-image {
    height: 180px;
    overflow: hidden;
}

.similar-hotel-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.similar-hotel-body {
    padding: 15px;
}

.similar-hotel-name {
    font-size: 15px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 3px;
}

.similar-hotel-location {
    font-size: 12px;
    color: #888;
    margin-bottom: 8px;
}

.similar-hotel-rating {
    color: #ffc107;
    font-size: 12px;
    margin-bottom: 5px;
}

.similar-hotel-price-label {
    font-size: 11px;
    color: #888;
    margin-top: 10px;
}

.similar-hotel-price {
    font-size: 18px;
    font-weight: 700;
    color: #1a3a5c;
}

.similar-hotel-price-sub {
    font-size: 11px;
    color: #888;
}

/* Reviews Section */
.reviews-section {
    padding: 30px 0;
}

.reviews-section h3 {
    font-size: 22px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #1a3a5c;
}

.review-item {
    display: flex;
    gap: 20px;
    padding: 20px 0;
    border-bottom: 1px solid #eee;
}

.review-rating {
    flex-shrink: 0;
}

.review-content {
    flex-grow: 1;
}

.review-title {
    font-size: 16px;
    font-weight: 700;
    color: #1a3a5c;
    margin-bottom: 5px;
}

.review-meta {
    font-size: 12px;
    color: #888;
    margin-bottom: 10px;
}

.review-text {
    font-size: 14px;
    color: #666;
    line-height: 1.6;
}

.review-show-more {
    color: #1a3a5c;
    font-weight: 600;
    text-decoration: none;
    font-size: 13px;
}

.review-show-more:hover {
    text-decoration: underline;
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
                        
                        <div class="booking-step active">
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
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="trip-info">
                    Your trip: {{ $params['origin'] }} to {{ $destination['name'] ?? $params['destination'] }} ({{ $params['destination'] }}) | 
                    {{ \Carbon\Carbon::parse($params['departure_date'])->format('m/d/y') }} - {{ \Carbon\Carbon::parse($params['return_date'])->format('m/d/y') }} | 
                    {{ $params['adults'] }} Adult{{ $params['adults'] > 1 ? 's' : '' }}{{ $params['children'] > 0 ? ', ' . $params['children'] . ' Child' . ($params['children'] > 1 ? 'ren' : '') : '' }}
                </div>
                <div class="d-flex gap-3">
                    <a href="{{ route('vacation-packages.search', $params) }}" class="back-link">
                        <i class="ti ti-arrow-left me-1"></i> Back to search results
                    </a>
                    <a href="{{ route('montego-vacations') }}" class="modify-btn">
                        <i class="ti ti-search me-1"></i> Modify search
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Hotel Header -->
    <div class="container">
        <div class="hotel-header">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="hotel-name">{{ $displayName }}</h1>
                    <p class="hotel-address">
                        {{ $displayAddress }}
                        @if($mapsUrl)
                            <a href="{{ $mapsUrl }}" target="_blank" class="ms-2"><i class="ti ti-map-pin"></i> View on map</a>
                        @else
                            <a href="#location-section" class="ms-2"><i class="ti ti-map-pin"></i> View map</a>
                        @endif
                    </p>
                    
                    <!-- Star Rating (from hotel API data) -->
                    <div class="star-rating mb-2">
                        @php $starRating = $hotel['rating'] ?? 4; @endphp
                        @for($i = 0; $i < floor($starRating); $i++)
                            <i class="ti ti-star-filled"></i>
                        @endfor
                        @if($starRating - floor($starRating) >= 0.5)
                            <i class="ti ti-star-half-filled"></i>
                        @endif
                    </div>

                    <!-- Google Rating -->
                    @if($googleRating)
                        <div class="google-rating d-flex align-items-center gap-2 mb-2">
                            <img src="https://www.google.com/images/branding/googlelogo/2x/googlelogo_color_92x30dp.png" alt="Google" height="16" style="height: 16px;">
                            <div class="d-flex align-items-center">
                                <span class="fw-bold text-dark me-1">{{ number_format($googleRating, 1) }}</span>
                                <div class="text-warning">
                                    @for($i = 0; $i < 5; $i++)
                                        @if($i < floor($googleRating))
                                            <i class="ti ti-star-filled" style="font-size: 14px;"></i>
                                        @elseif($i < $googleRating)
                                            <i class="ti ti-star-half-filled" style="font-size: 14px;"></i>
                                        @else
                                            <i class="ti ti-star" style="font-size: 14px; opacity: 0.3;"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-muted ms-1" style="font-size: 13px;">({{ number_format($totalReviews) }} reviews)</span>
                            </div>
                        </div>
                    @endif

                    <!-- Contact Info -->
                    <div class="hotel-contact d-flex flex-wrap gap-3 mt-2" style="font-size: 13px;">
                        @if($hotelPhone)
                            <a href="tel:{{ $hotelPhone }}" class="text-decoration-none text-dark">
                                <i class="ti ti-phone me-1"></i> {{ $hotelPhone }}
                            </a>
                        @endif
                        @if($hotelWebsite)
                            <a href="{{ $hotelWebsite }}" target="_blank" class="text-decoration-none text-primary">
                                <i class="ti ti-world me-1"></i> Visit Website
                            </a>
                        @endif
                    </div>
                </div>
                <div class="col-lg-4">
                    <!-- Price Box -->
                    <div class="price-box">
                        <div class="price-guarantee">
                            <i class="ti ti-shield-check"></i> Best Price Guaranteed!
                        </div>
                        <p class="price-label">Flights + hotel</p>
                        <div class="price-amount">${{ number_format($package['price_per_person'] ?? 0, 2) }}</div>
                        <p class="price-sub">avg/person</p>
                        <a href="#room-selection" class="btn btn-select-room">
                            <i class="ti ti-bed me-2"></i> Select Room
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hotel Gallery -->
    <div class="container">
        <div class="hotel-gallery">
            <div class="row">
                <div class="col-lg-9">
                    <div class="gallery-main">
                        <img src="{{ $displayImage }}" alt="{{ $displayName }}" id="mainGalleryImage" onerror="this.src='{{ $fallbackImage }}'">
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="gallery-thumbs">
                        @foreach($galleryImages as $index => $image)
                            <div class="gallery-thumb" onclick="changeMainImage('{{ $image }}')">
                                <img src="{{ $image }}" alt="Gallery {{ $index + 1 }}" onerror="this.src='{{ $fallbackImage }}'">
                                @if($index === 2)
                                    <div class="gallery-thumb-overlay">
                                        <i class="ti ti-photo"></i> {{ rand(15, 40) }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Details Section -->
    <div class="container">
        <div class="row">
            <!-- Left Column - Accordion Details -->
            <div class="col-lg-8">
                <div class="detail-accordion">
                    <div class="accordion" id="hotelDetailsAccordion">
                        <!-- Description -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#descriptionCollapse">
                                    Description
                                </button>
                            </h2>
                            <div id="descriptionCollapse" class="accordion-collapse collapse show" data-bs-parent="#hotelDetailsAccordion">
                                <div class="accordion-body">
                                    @if(!empty($hotel['description']))
                                        {{ $hotel['description'] }}
                                    @else
                                        <p>Experience a memorable stay at <strong>{{ $displayName }}</strong>. 
                                        @if($displayAddress)
                                            Located at {{ $displayAddress }}, this property offers comfortable accommodations with modern amenities.
                                        @endif
                                        </p>
                                        @if($googleRating)
                                            <p>With a Google rating of <strong>{{ number_format($googleRating, 1) }}/5</strong> based on {{ number_format($totalReviews) }} reviews, guests consistently praise the hotel for its service and facilities.</p>
                                        @endif
                                        <p>Perfect for both leisure and business travelers, the hotel provides easy access to local attractions, restaurants, and entertainment venues. Enjoy exceptional service and hospitality throughout your stay.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Room Description -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#roomDescCollapse">
                                    Room Description
                                </button>
                            </h2>
                            <div id="roomDescCollapse" class="accordion-collapse collapse" data-bs-parent="#hotelDetailsAccordion">
                                <div class="accordion-body">
                                    Our well-appointed rooms feature comfortable beds with premium linens, climate control, flat-screen TV with cable channels, complimentary Wi-Fi, work desk, and private bathroom with toiletries. Select rooms include additional amenities such as mini-fridge, coffee maker, and city or pool views.
                                </div>
                            </div>
                        </div>

                        <!-- Nearby Restaurants (from Google Places) -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#restaurantsCollapse">
                                    Nearby Restaurants
                                </button>
                            </h2>
                            <div id="restaurantsCollapse" class="accordion-collapse collapse" data-bs-parent="#hotelDetailsAccordion">
                                <div class="accordion-body">
                                    @if(!empty($nearbyRestaurants))
                                        <p class="mb-3">Discover nearby dining options within walking distance:</p>
                                        <div class="row g-3">
                                            @foreach($nearbyRestaurants as $restaurant)
                                                <div class="col-md-6">
                                                    <div class="d-flex align-items-start gap-2 p-2 border rounded">
                                                        @if(!empty($restaurant['photo']))
                                                            <img src="{{ $restaurant['photo'] }}" alt="{{ $restaurant['name'] }}" class="rounded" style="width: 60px; height: 60px; object-fit: cover;" onerror="this.style.display='none'">
                                                        @else
                                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; min-width: 60px;">
                                                                <i class="ti ti-tools-kitchen-2 text-muted" style="font-size: 24px;"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <h6 class="mb-0" style="font-size: 14px;">{{ $restaurant['name'] }}</h6>
                                                            @if($restaurant['rating'])
                                                                <div class="d-flex align-items-center gap-1 mt-1">
                                                                    <span class="text-warning"><i class="ti ti-star-filled" style="font-size: 12px;"></i></span>
                                                                    <span style="font-size: 12px;">{{ number_format($restaurant['rating'], 1) }}</span>
                                                                    @if($restaurant['total_reviews'] > 0)
                                                                        <span class="text-muted" style="font-size: 11px;">({{ $restaurant['total_reviews'] }})</span>
                                                                    @endif
                                                                </div>
                                                            @endif
                                                            @if(!empty($restaurant['vicinity']))
                                                                <small class="text-muted d-block" style="font-size: 11px;">{{ Str::limit($restaurant['vicinity'], 40) }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p>The hotel features on-site dining options serving a variety of cuisines. Our main restaurant offers breakfast, lunch, and dinner with both local and international dishes. A casual bar/lounge area is available for light bites and beverages throughout the day. Room service is available during select hours.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Nearby Attractions (from Google Places) -->
                        @if(!empty($nearbyAttractions))
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#attractionsCollapse">
                                    Nearby Attractions
                                </button>
                            </h2>
                            <div id="attractionsCollapse" class="accordion-collapse collapse" data-bs-parent="#hotelDetailsAccordion">
                                <div class="accordion-body">
                                    <p class="mb-3">Popular attractions near the hotel:</p>
                                    <div class="row g-3">
                                        @foreach($nearbyAttractions as $attraction)
                                            <div class="col-md-6">
                                                <div class="d-flex align-items-start gap-2 p-2 border rounded">
                                                    @if(!empty($attraction['photo']))
                                                        <img src="{{ $attraction['photo'] }}" alt="{{ $attraction['name'] }}" class="rounded" style="width: 60px; height: 60px; object-fit: cover;" onerror="this.style.display='none'">
                                                    @else
                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; min-width: 60px;">
                                                            <i class="ti ti-map-pin text-muted" style="font-size: 24px;"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <h6 class="mb-0" style="font-size: 14px;">{{ $attraction['name'] }}</h6>
                                                        @if($attraction['rating'])
                                                            <div class="d-flex align-items-center gap-1 mt-1">
                                                                <span class="text-warning"><i class="ti ti-star-filled" style="font-size: 12px;"></i></span>
                                                                <span style="font-size: 12px;">{{ number_format($attraction['rating'], 1) }}</span>
                                                                @if($attraction['total_reviews'] > 0)
                                                                    <span class="text-muted" style="font-size: 11px;">({{ $attraction['total_reviews'] }})</span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                        @if(!empty($attraction['vicinity']))
                                                            <small class="text-muted d-block" style="font-size: 11px;">{{ Str::limit($attraction['vicinity'], 40) }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Know Before You Go -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#knowBeforeCollapse">
                                    Know Before You Go
                                </button>
                            </h2>
                            <div id="knowBeforeCollapse" class="accordion-collapse collapse" data-bs-parent="#hotelDetailsAccordion">
                                <div class="accordion-body">
                                    <ul class="mb-0">
                                        <li>Valid government-issued photo ID required at check-in</li>
                                        <li>Credit card required for incidentals</li>
                                        <li>Special requests subject to availability upon check-in</li>
                                        <li>Front desk staff will greet guests on arrival</li>
                                        <li>No pets allowed</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Driving Directions -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#directionsCollapse">
                                    Driving directions
                                </button>
                            </h2>
                            <div id="directionsCollapse" class="accordion-collapse collapse" data-bs-parent="#hotelDetailsAccordion">
                                <div class="accordion-body">
                                    @if($mapsUrl)
                                        <p>
                                            <a href="{{ $mapsUrl }}" target="_blank" class="btn btn-outline-primary btn-sm mb-3">
                                                <i class="ti ti-map me-1"></i> Get Directions on Google Maps
                                            </a>
                                        </p>
                                    @endif
                                    <p>The hotel is conveniently located near the airport and major highways. From the airport, take the main road towards the city center. Parking is available on-site (fees may apply).</p>
                                </div>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="accordion-item" id="location-section">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#locationCollapse">
                                    Location
                                </button>
                            </h2>
                            <div id="locationCollapse" class="accordion-collapse collapse" data-bs-parent="#hotelDetailsAccordion">
                                <div class="accordion-body">
                                    <p><strong>Address:</strong> {{ $displayAddress ?: 'Address not available' }}</p>
                                    @if($mapsUrl)
                                        <p>
                                            <a href="{{ $mapsUrl }}" target="_blank" class="text-decoration-none">
                                                <i class="ti ti-external-link me-1"></i> View on Google Maps
                                            </a>
                                        </p>
                                    @endif
                                    <p>Located in {{ $hotel['city'] ?? $destination['name'] ?? 'the city' }}, the hotel offers easy access to popular attractions, shopping centers, and dining options. Public transportation is readily available nearby.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Amenities Sidebar -->
            <div class="col-lg-4">
                <!-- Hotel Amenities -->
                <div class="amenities-card">
                    <h5>Hotel amenities</h5>
                    @php
                        $defaultAmenities = [
                            ['icon' => 'ti-bus', 'name' => 'Airport shuttle'],
                            ['icon' => 'ti-coffee', 'name' => 'Continental meal plan'],
                            ['icon' => 'ti-parking', 'name' => 'Free parking'],
                            ['icon' => 'ti-barbell', 'name' => 'Gym'],
                            ['icon' => 'ti-users', 'name' => 'Meeting rooms'],
                            ['icon' => 'ti-tools-kitchen-2', 'name' => 'Restaurant onsite'],
                            ['icon' => 'ti-bath', 'name' => 'Spa'],
                            ['icon' => 'ti-pool', 'name' => 'Swimming pool'],
                            ['icon' => 'ti-smoking-no', 'name' => 'Smoke free'],
                            ['icon' => 'ti-wifi', 'name' => 'Wi-Fi'],
                        ];
                        $hotelAmenities = $hotel['amenities'] ?? [];
                    @endphp
                    @if(!empty($hotelAmenities))
                        @foreach($hotelAmenities as $amenity)
                            <div class="amenity-item">
                                <i class="ti ti-check"></i>
                                <span>{{ $amenity }}</span>
                            </div>
                        @endforeach
                    @else
                        @foreach($defaultAmenities as $amenity)
                            <div class="amenity-item">
                                <i class="ti {{ $amenity['icon'] }}"></i>
                                <span>{{ $amenity['name'] }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>

                <!-- Some rooms include -->
                <div class="amenities-card">
                    <h5>Some rooms include:</h5>
                    <div class="amenity-item">
                        <i class="ti ti-check text-success"></i>
                        <span>Internet Broadband</span>
                    </div>
                    <div class="amenity-item">
                        <i class="ti ti-check text-success"></i>
                        <span>Internet Wireless</span>
                    </div>
                    <div class="amenity-item">
                        <i class="ti ti-check text-success"></i>
                        <span>Air Conditioning</span>
                    </div>
                    <div class="amenity-item">
                        <i class="ti ti-check text-success"></i>
                        <span>Mini Refrigerator</span>
                    </div>
                </div>

                <!-- Guest Policies -->
                <div class="amenities-card">
                    <h5>Guest Policies</h5>
                    <p class="policies-item"><strong>Check-in:</strong> 3:00 PM</p>
                    <p class="policies-item"><strong>Check-out:</strong> 12:00 PM</p>
                    <p class="policies-item mt-3"><small class="text-muted">Early check-in and late check-out available upon request (fees may apply)</small></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Trip Details Section -->
    <div class="trip-details-section">
        <div class="container">
            <h3>Trip Details</h3>
            <div class="trip-summary">
                <div class="trip-summary-text">
                    <i class="ti ti-plane me-2"></i> Flights ({{ $params['adults'] + $params['children'] }} roundtrip tickets) + 
                    <i class="ti ti-building ms-2 me-2"></i> Hotel ({{ $nights }} Nights)
                </div>
                <div class="trip-total-price">
                    <p class="trip-total-label">Total price</p>
                    <div class="trip-total-amount">${{ number_format($package['total_price'] ?? 0, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Room Selection Section -->
    <div class="room-selection-section" id="room-selection">
        <div class="container">
            <h3>Room selection</h3>
            
            @php
                // Use Amadeus room data if available, otherwise generate sample room options
                $amadeusOffers = $hotel['offers'] ?? [];
                $amadeusRoomTypes = $hotel['room_types'] ?? [];
                
                // Helper function to format room type name
                function formatRoomTypeName($room) {
                    $category = $room['typeEstimated']['category'] ?? $room['type'] ?? 'Standard Room';
                    // Convert codes like DELUXE_ROOM to "Deluxe Room"
                    $name = str_replace('_', ' ', $category);
                    $name = ucwords(strtolower($name));
                    
                    // Add bed info if available
                    $beds = $room['typeEstimated']['beds'] ?? null;
                    $bedType = $room['typeEstimated']['bedType'] ?? null;
                    if ($beds && $bedType) {
                        $bedType = ucwords(strtolower(str_replace('_', ' ', $bedType)));
                        $name .= ", {$beds} {$bedType}";
                        if ($beds > 1) $name .= 's';
                    }
                    
                    return $name;
                }
                
                // Helper to extract room description
                function getRoomDescription($room) {
                    $desc = $room['description'] ?? null;
                    if (is_array($desc)) {
                        return $desc['text'] ?? '';
                    }
                    return $desc ?? '';
                }
                
                // Helper to parse cancellation policy
                function getCancellationInfo($offer) {
                    $policies = $offer['policies'] ?? [];
                    $cancellations = $policies['cancellations'] ?? [$policies['cancellation'] ?? []];
                    $firstCancel = $cancellations[0] ?? [];
                    
                    $deadline = $firstCancel['deadline'] ?? null;
                    $refundable = $policies['refundable']['cancellationRefund'] ?? 'UNKNOWN';
                    
                    $cancelDate = $deadline ? \Carbon\Carbon::parse($deadline)->format('m/d/y') : now()->addDays(7)->format('m/d/y');
                    $isRefundable = $refundable !== 'NON_REFUNDABLE';
                    
                    return [
                        'date' => $cancelDate,
                        'refundable' => $isRefundable,
                        'text' => $isRefundable 
                            ? "No hotel change or cancel penalties prior to {$cancelDate}."
                            : "Non-refundable rate",
                    ];
                }
                
                // Build room types from Amadeus offers if available
                if (!empty($amadeusOffers)) {
                    $roomTypes = [];
                    $basePrice = floatval($package['base_price'] ?? $package['total_price'] ?? 0);
                    
                    foreach ($amadeusOffers as $offerIndex => $offer) {
                        $room = $offer['room'] ?? [];
                        $price = $offer['price'] ?? [];
                        $roomPrice = floatval($price['total'] ?? 0);
                        
                        // Calculate extra cost compared to base price
                        $extra = max(0, ($roomPrice - $basePrice) / $nights);
                        
                        // Parse room info
                        $roomName = formatRoomTypeName($room);
                        $roomDesc = getRoomDescription($room);
                        $cancelInfo = getCancellationInfo($offer);
                        
                        // Extract specials from description
                        $specials = [];
                        if (stripos($roomDesc, 'wifi') !== false || stripos($roomDesc, 'wireless') !== false) {
                            $specials[] = 'Free WiFi';
                        }
                        if (stripos($roomDesc, 'breakfast') !== false) {
                            $specials[] = 'Free breakfast';
                        }
                        if ($cancelInfo['refundable']) {
                            $specials[] = 'Free cancellation';
                        }
                        if (empty($specials)) {
                            $specials[] = 'Book now and save';
                        }
                        
                        // Board type
                        $boardType = $offer['boardType'] ?? '';
                        if ($boardType && strtoupper($boardType) !== 'ROOM_ONLY') {
                            $boardTypeFormatted = ucwords(strtolower(str_replace('_', ' ', $boardType)));
                            $specials[] = $boardTypeFormatted;
                        }
                        
                        // Group by room category
                        $category = $room['typeEstimated']['category'] ?? $room['type'] ?? 'STANDARD';
                        
                        if (!isset($roomTypes[$category])) {
                            $roomTypes[$category] = [
                                'name' => $roomName,
                                'description' => $roomDesc,
                                'availability' => $offerIndex === 0 ? 'Only 3 rooms left at this price!' : '',
                                'options' => [],
                            ];
                        }
                        
                        $roomTypes[$category]['options'][] = [
                            'offer_id' => $offer['id'] ?? '',
                            'specials' => $specials,
                            'extra' => round($extra, 2),
                            'total_price' => $roomPrice,
                            'currency' => $price['currency'] ?? 'USD',
                            'cancel_date' => $cancelInfo['date'],
                            'cancel_text' => $cancelInfo['text'],
                            'refundable' => $cancelInfo['refundable'],
                            'description' => $roomDesc,
                        ];
                    }
                    
                    $roomTypes = array_values($roomTypes);
                } else {
                    // Fallback: Generate sample room options if no Amadeus data
                    $roomTypes = [
                        [
                            'name' => 'Standard Room, 1 King Bed',
                            'description' => 'Comfortable room with modern amenities, work desk, and city view.',
                            'availability' => 'Only 3 rooms left at this price!',
                            'options' => [
                                ['specials' => ['Book now and save', 'Free WiFi'], 'extra' => 0.00, 'cancel_date' => now()->addDays(7)->format('m/d/y'), 'refundable' => true, 'cancel_text' => 'No hotel change or cancel penalties prior to ' . now()->addDays(7)->format('m/d/y') . '.'],
                                ['specials' => ['Free breakfast', 'Free WiFi'], 'extra' => round(rand(50, 100) + rand(0, 99)/100, 2), 'cancel_date' => now()->addDays(10)->format('m/d/y'), 'refundable' => true, 'cancel_text' => 'No hotel change or cancel penalties prior to ' . now()->addDays(10)->format('m/d/y') . '.'],
                            ]
                        ],
                        [
                            'name' => 'Deluxe Room, 2 Queen Beds',
                            'description' => 'Spacious deluxe room with premium bedding, mini bar, and balcony.',
                            'availability' => '',
                            'options' => [
                                ['specials' => ['Book now and save', 'Free WiFi', 'Free parking'], 'extra' => round(rand(20, 50) + rand(0, 99)/100, 2), 'cancel_date' => now()->addDays(7)->format('m/d/y'), 'refundable' => true, 'cancel_text' => 'No hotel change or cancel penalties prior to ' . now()->addDays(7)->format('m/d/y') . '.'],
                                ['specials' => ['Free breakfast', 'Free WiFi', 'Free parking'], 'extra' => round(rand(80, 140) + rand(0, 99)/100, 2), 'cancel_date' => now()->addDays(10)->format('m/d/y'), 'refundable' => true, 'cancel_text' => 'No hotel change or cancel penalties prior to ' . now()->addDays(10)->format('m/d/y') . '.'],
                            ]
                        ],
                        [
                            'name' => 'Suite, 1 King Bed, City View',
                            'description' => 'Luxury suite with separate living area, jacuzzi, and panoramic city views.',
                            'availability' => 'Only 2 rooms left at this price!',
                            'options' => [
                                ['specials' => ['Book now and save', 'Free WiFi', 'Late checkout'], 'extra' => round(rand(60, 100) + rand(0, 99)/100, 2), 'cancel_date' => now()->addDays(7)->format('m/d/y'), 'refundable' => true, 'cancel_text' => 'No hotel change or cancel penalties prior to ' . now()->addDays(7)->format('m/d/y') . '.'],
                            ]
                        ],
                    ];
                }
            @endphp

            @foreach($roomTypes as $roomIndex => $room)
                <div class="room-card">
                    <div class="room-card-header">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h4 class="room-name">{{ $room['name'] }}</h4>
                                @if(!empty($room['description']))
                                    <p class="room-short-desc text-muted mb-0" style="font-size: 13px;">
                                        {{ \Illuminate\Support\Str::limit(str_replace("\n", ' ', $room['description']), 80) }}
                                    </p>
                                @endif
                                @if($room['availability'])
                                    <span class="room-availability">{{ $room['availability'] }}</span>
                                @endif
                            </div>
                            <a href="#" class="room-details-link">Room Details</a>
                        </div>
                    </div>
                    <div class="room-content">
                        <div class="room-image">
                            @php
                                // Use Google Places photos for room images if available, otherwise use fallback
                                $roomImageIndex = $roomIndex + 1; // Start from second Google photo
                                $roomImage = isset($googlePhotos[$roomImageIndex]['medium']) 
                                    ? $googlePhotos[$roomImageIndex]['medium'] 
                                    : asset('build/img/hotels/hotel-0' . (($roomIndex % 12) + 1) . '.jpg');
                            @endphp
                            <img src="{{ $roomImage }}" alt="{{ $room['name'] }}">
                            <span class="room-image-count"><i class="ti ti-photo"></i> {{ count($googlePhotos) > 0 ? count($googlePhotos) : rand(5, 12) }}</span>
                        </div>
                        <div class="room-options">
                            @foreach($room['options'] as $optionIndex => $option)
                                <div class="room-option">
                                    <div class="room-option-details">
                                        <p class="room-specials-label">Specials Available</p>
                                        <p class="room-specials-list">
                                            @foreach($option['specials'] as $special)
                                                {{ $special }}<br>
                                            @endforeach
                                        </p>
                                        @if(isset($option['description']) && !empty($option['description']))
                                            <p class="room-description text-muted small mb-2">
                                                {{ \Illuminate\Support\Str::limit(str_replace("\n", ' ', $option['description']), 100) }}
                                            </p>
                                        @endif
                                        <p class="room-cancel-policy {{ ($option['refundable'] ?? true) ? 'text-success' : 'text-warning' }}">
                                            <i class="ti ti-{{ ($option['refundable'] ?? true) ? 'check' : 'alert-circle' }}"></i> 
                                            {{ $option['cancel_text'] ?? 'No hotel change or cancel penalties prior to ' . $option['cancel_date'] . '.' }}
                                        </p>
                                        <a href="#" class="room-cancel-link">Cancellation policy</a>
                                    </div>
                                    <div class="room-option-price">
                                        <div class="room-price-extra">+${{ number_format($option['extra'], 2) }}</div>
                                        <div class="room-price-label">avg/night</div>
                                        @if(isset($option['total_price']) && $option['total_price'] > 0)
                                            <div class="room-total-price text-muted small">
                                                {{ $option['currency'] ?? 'USD' }} {{ number_format($option['total_price'], 2) }} total
                                            </div>
                                        @endif
                                        <form action="{{ route('vacation-packages.confirm-flights') }}" method="GET">
                                            <input type="hidden" name="package_id" value="{{ $package['id'] ?? '' }}">
                                            <input type="hidden" name="room_type" value="{{ $room['name'] }}">
                                            <input type="hidden" name="room_extra" value="{{ $option['extra'] }}">
                                            @if(isset($option['offer_id']))
                                                <input type="hidden" name="offer_id" value="{{ $option['offer_id'] }}">
                                            @endif
                                            <input type="hidden" name="origin" value="{{ $params['origin'] }}">
                                            <input type="hidden" name="destination" value="{{ $params['destination'] }}">
                                            <input type="hidden" name="departure_date" value="{{ $params['departure_date'] }}">
                                            <input type="hidden" name="return_date" value="{{ $params['return_date'] }}">
                                            <input type="hidden" name="adults" value="{{ $params['adults'] }}">
                                            <input type="hidden" name="children" value="{{ $params['children'] }}">
                                            <input type="hidden" name="rooms" value="{{ $params['rooms'] }}">
                                            <button type="submit" class="btn btn-book-room">Book</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                            @if(count($room['options']) > 1)
                                <div class="show-more-options">
                                    <button class="btn show-more-btn">Show {{ rand(1, 3) }} more options</button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Similar Hotels Section -->
    <div class="similar-hotels-section">
        <div class="container">
            <h3>You may also like</h3>
            <div class="row">
                @for($i = 0; $i < 4; $i++)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="similar-hotel-card">
                            <div class="similar-hotel-image">
                                <img src="{{ asset('build/img/hotels/hotel-0' . (($i + 5) % 12 + 1) . '.jpg') }}" alt="Similar Hotel">
                            </div>
                            <div class="similar-hotel-body">
                                <h5 class="similar-hotel-name">{{ ['GHL Corales de Indias', 'Hilton ' . ($destination['name'] ?? 'Resort'), 'Hotel Caribe by Faranda', 'Capilla del Mar'][$i] }}</h5>
                                <p class="similar-hotel-location">{{ $hotel['city'] ?? $destination['name'] ?? 'Destination' }}</p>
                                <div class="similar-hotel-rating">
                                    @for($s = 0; $s < rand(3, 5); $s++)
                                        <i class="ti ti-star-filled"></i>
                                    @endfor
                                </div>
                                <div class="tripadvisor-rating" style="font-size: 11px;">
                                    <img src="{{ asset('build/img/icons/tripadvisor.svg') }}" alt="TripAdvisor" width="16" height="16" onerror="this.style.display='none'">
                                    <div class="dots" style="gap: 1px;">
                                        @for($d = 0; $d < 5; $d++)
                                            <span class="dot" style="width: 8px; height: 8px; {{ $d >= rand(3, 5) ? 'background: #e0e0e0;' : '' }}"></span>
                                        @endfor
                                    </div>
                                    <span>Based on {{ number_format(rand(1000, 5000)) }} reviews</span>
                                </div>
                                <p class="similar-hotel-price-label">Flights + hotel</p>
                                <span class="similar-hotel-price">${{ number_format(rand(400, 800) + rand(0, 99)/100, 2) }}</span>
                                <span class="similar-hotel-price-sub">avg/person</span>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="reviews-section">
        <div class="container">
            <h3>
                Guest Reviews 
                @if($googleRating)
                    <span class="ms-2" style="font-size: 16px; font-weight: normal;">
                        <span class="text-warning"><i class="ti ti-star-filled"></i></span>
                        {{ number_format($googleRating, 1) }}/5 
                        <span class="text-muted">({{ number_format($totalReviews) }} reviews)</span>
                    </span>
                @endif
            </h3>
            
            @if(!empty($googleReviews))
                {{-- Real Google Reviews --}}
                @foreach($googleReviews as $review)
                    <div class="review-item">
                        <div class="review-rating" style="min-width: 100px;">
                            @if(!empty($review['author_photo']))
                                <img src="{{ $review['author_photo'] }}" alt="{{ $review['author_name'] }}" class="rounded-circle mb-2" style="width: 48px; height: 48px; object-fit: cover;" onerror="this.style.display='none'">
                            @else
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px; font-size: 18px;">
                                    {{ strtoupper(substr($review['author_name'] ?? 'G', 0, 1)) }}
                                </div>
                            @endif
                            <div class="d-flex align-items-center gap-1">
                                @for($i = 0; $i < 5; $i++)
                                    @if($i < ($review['rating'] ?? 0))
                                        <i class="ti ti-star-filled text-warning" style="font-size: 14px;"></i>
                                    @else
                                        <i class="ti ti-star text-muted" style="font-size: 14px; opacity: 0.3;"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <div class="review-content">
                            <h5 class="review-title">{{ $review['author_name'] ?? 'Google User' }}</h5>
                            <p class="review-meta">
                                <i class="ti ti-brand-google me-1" style="color: #4285f4;"></i>
                                Google Review • {{ $review['time'] ?? 'Recently' }}
                            </p>
                            @php
                                $reviewText = $review['text'] ?? '';
                                $isLong = strlen($reviewText) > 300;
                            @endphp
                            <p class="review-text">
                                {{ $isLong ? Str::limit($reviewText, 300) : $reviewText }}
                                @if($isLong)
                                    <a href="#" class="review-show-more" onclick="this.parentElement.innerHTML = '{{ addslashes($reviewText) }}'; return false;">...Show more</a>
                                @endif
                            </p>
                        </div>
                    </div>
                @endforeach
                
                {{-- Link to see all reviews on Google --}}
                @if($mapsUrl && $totalReviews > count($googleReviews))
                    <div class="text-center mt-4">
                        <a href="{{ $mapsUrl }}" target="_blank" class="btn btn-outline-primary">
                            <i class="ti ti-brand-google me-2"></i> See all {{ number_format($totalReviews) }} reviews on Google
                        </a>
                    </div>
                @endif
            @else
                {{-- Fallback sample reviews if no Google reviews --}}
                @php
                    $sampleReviews = [
                        ['title' => 'Amazing Experience!', 'author' => 'John D.', 'date' => now()->subDays(5)->format('m/d/y'), 'rating' => 5, 'text' => 'Had an incredible stay at this hotel. The staff was extremely friendly and helpful, the rooms were clean and spacious, and the location was perfect for exploring the area. Would definitely recommend!'],
                        ['title' => 'Great value for money', 'author' => 'Sarah M.', 'date' => now()->subDays(12)->format('m/d/y'), 'rating' => 4, 'text' => 'We really enjoyed our stay here. The breakfast was delicious with lots of options, and the pool area was beautiful. The only minor issue was slow elevator service during peak times.'],
                        ['title' => 'Perfect for families', 'author' => 'Mike T.', 'date' => now()->subDays(20)->format('m/d/y'), 'rating' => 5, 'text' => 'Traveled with my family and we had a wonderful time. Kids loved the pool, we loved the spa. Room was comfortable and clean. Staff went above and beyond to make our stay special.'],
                    ];
                @endphp
                @foreach($sampleReviews as $review)
                    <div class="review-item">
                        <div class="review-rating" style="min-width: 100px;">
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px; font-size: 18px;">
                                {{ strtoupper(substr($review['author'], 0, 1)) }}
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                @for($i = 0; $i < 5; $i++)
                                    @if($i < $review['rating'])
                                        <i class="ti ti-star-filled text-warning" style="font-size: 14px;"></i>
                                    @else
                                        <i class="ti ti-star text-muted" style="font-size: 14px; opacity: 0.3;"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <div class="review-content">
                            <h5 class="review-title">{{ $review['title'] }}</h5>
                            <p class="review-meta">{{ $review['author'] }} • {{ $review['date'] }}</p>
                            <p class="review-text">{{ $review['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gallery image change
    window.changeMainImage = function(imageSrc) {
        document.getElementById('mainGalleryImage').src = imageSrc;
    };

    // Smooth scroll to room selection
    document.querySelectorAll('a[href="#room-selection"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector('#room-selection').scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
});
</script>
@endpush
