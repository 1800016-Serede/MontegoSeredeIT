<?php $page="hotels";?>
@extends('layout.mainlayout')
@section('content')

<!-- Hotels Landing Page - Trip.com Style -->

<!-- Hero Image Section - Shows when uploaded (without breadcrumb) -->
@php
    use App\Models\Setting;
    $hotelsHeroImage = Setting::getValue('hotels_hero_image');
@endphp
@if($hotelsHeroImage)
<div style="position: relative; height: 250px; overflow: hidden; margin-bottom: 0;">
    <img src="{{ asset('storage/' . $hotelsHeroImage) }}" alt="Hotels Hero" style="width: 100%; height: 100%; object-fit: cover;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.3); display: flex; align-items: flex-end; justify-content: center; padding-bottom: 20px;">
        <h2 class="text-white mb-0" style="font-size: 2rem; font-weight: 600;">Hotels</h2>
    </div>
</div>
@endif

<!-- Breadcrumb - Only show when no hero image is uploaded -->
@unless($hotelsHeroImage)
<div class="breadcrumb-bar breadcrumb-bg-01 text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-12">
                <h2 class="breadcrumb-title mb-2">Find Your Perfect Stay</h2>
                <p class="text-white-50 mb-0">Search from millions of hotels, homes & more worldwide</p>
                <nav aria-label="breadcrumb" class="mt-2">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Hotels</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
@endunless
<!-- /Breadcrumb -->

<!-- Page Wrapper -->
<div class="content">
    <div class="container">

        <!-- Hotel Search -->
        <div class="card">
            <div class="card-body">
                <div class="banner-form">
                    <form class="d-lg-flex" method="GET" action="{{ route('hotel-grid') }}">
                        <div class="d-flex form-info">
                            <div class="form-item dropdown">
                                <label class="form-label fs-14 text-default mb-1">City, Property name or Location</label>
                                <input type="text" id="city-display" name="destination" class="form-control dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" placeholder="Start typing (e.g. New York)..." autocomplete="off" value="">
                                <input type="hidden" name="destination_iata" id="city-code-real" value="">
                                <div id="suggestions" class="dropdown-menu w-100" style="max-height: 200px; overflow-y: auto;"></div>
                                <p class="fs-12 mb-0">e.g., New York, Paris, Tokyo</p>
                            </div>
                            <div class="form-item">
                                <label class="form-label fs-14 text-default mb-1">Check In</label>
                                <input type="text" class="form-control datetimepicker hotel-checkin-date" name="checkin" value="" placeholder="Select check-in date" required>
                                <p class="fs-12 mb-0 checkin-day">Select date</p>
                            </div>
                            <div class="form-item">
                                <label class="form-label fs-14 text-default mb-1">Check Out</label>
                                <input type="text" class="form-control datetimepicker hotel-checkout-date" name="checkout" value="" placeholder="Select check-out date" required>
                                <p class="fs-12 mb-0 checkout-day">Select date</p>
                            </div>
                            <div class="form-item dropdown">
                                <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                    <label class="form-label fs-14 text-default mb-1">Guests</label>
                                    <h5><span class="hotel-total-persons">1</span> <span class="fw-normal fs-14">Persons</span></h5>
                                    <p class="fs-12 mb-0"><span class="hotel-guests-summary">1 Adult</span></p>
                                </div>
                                <div class="dropdown-menu dropdown-menu-end dropdown-xl hotel-guests-dropdown">
                                    <h5 class="mb-3">Select Guests</h5>
                                    <div class="mb-3 border br-10 info-item pb-1">
                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label text-gray-9 mb-2">Rooms</label>
                                                <div class="custom-increment">
                                                    <div class="input-group">
                                                        <span class="input-group-btn float-start">
                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="rooms"><span><i class="isax isax-minus"></i></span></button>
                                                        </span>
                                                        <input type="number" name="rooms" class="input-number rooms-count" value="1" min="1" max="9">
                                                        <span class="input-group-btn float-end">
                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="rooms"><span><i class="isax isax-add"></i></span></button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label text-gray-9 mb-2">Adults <span class="text-default fw-normal">(12+ Yrs)</span></label>
                                                <div class="custom-increment">
                                                    <div class="input-group">
                                                        <span class="input-group-btn float-start">
                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="adults"><span><i class="isax isax-minus"></i></span></button>
                                                        </span>
                                                        <input type="number" name="adults" class="input-number adults-count" value="1" min="1" max="9">
                                                        <span class="input-group-btn float-end">
                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="adults"><span><i class="isax isax-add"></i></span></button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label text-gray-9 mb-2">Children <span class="text-default fw-normal">(2-12 Yrs)</span></label>
                                                <div class="custom-increment">
                                                    <div class="input-group">
                                                        <span class="input-group-btn float-start">
                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="children"><span><i class="isax isax-minus"></i></span></button>
                                                        </span>
                                                        <input type="number" name="children" class="input-number children-count" value="0" min="0" max="9">
                                                        <span class="input-group-btn float-end">
                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="children"><span><i class="isax isax-add"></i></span></button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label text-gray-9 mb-2">Infants <span class="text-default fw-normal">(0-2 Yrs)</span></label>
                                                <div class="custom-increment">
                                                    <div class="input-group">
                                                        <span class="input-group-btn float-start">
                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="infants"><span><i class="isax isax-minus"></i></span></button>
                                                        </span>
                                                        <input type="number" name="infants" class="input-number infants-count" value="0" min="0" max="9">
                                                        <span class="input-group-btn float-end">
                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="infants"><span><i class="isax isax-add"></i></span></button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary d-inline-flex align-items-center search-btn">
                            <i class="isax isax-search-normal me-2"></i>Search
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New User Exclusive Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">New user exclusive</h2>
            @auth
            <a href="#" class="text-primary text-decoration-none small" data-bs-toggle="modal" data-bs-target="#myPromotionsModal">
                <i class="isax isax-ticket-discount me-1"></i>My Promotions
            </a>
            @endauth
        </div>
        
        <div class="row g-3" id="promotions-container">
            @forelse($promotions as $index => $promo)
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm promo-card {{ $promo['is_claimed'] ?? false ? 'claimed' : '' }}" 
                     style="border-radius: 12px; overflow: hidden; {{ $index === 0 ? 'border-left: 4px solid #ff6b35 !important; border: 1px solid #ff6b35;' : '' }}"
                     data-promo-id="{{ $promo['id'] ?? '' }}"
                     data-promo-code="{{ $promo['code'] ?? '' }}">
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                @if($index === 0)
                                    <h5 class="fw-bold mb-1" style="color: #ff6b35;">{{ $promo['title'] }}</h5>
                                    <p class="text-muted mb-0 small">{{ $promo['description'] }}</p>
                                @else
                                    <h4 class="fw-bold mb-1 text-dark">{{ $promo['title'] }}</h4>
                                    <p class="text-muted mb-0">{{ $promo['description'] }}</p>
                                @endif
                                
                                @if(isset($promo['valid_until']))
                                    <p class="text-muted mb-0 small mt-1">
                                        <i class="isax isax-clock me-1"></i>Valid until {{ $promo['valid_until'] }}
                                    </p>
                                @endif
                            </div>
                            @if($promo['icon'] === 'gift')
                                <i class="isax isax-gift text-primary" style="font-size: 32px;"></i>
                            @elseif($promo['icon'] === 'building')
                                <i class="isax isax-building-4 text-primary" style="font-size: 32px;"></i>
                            @elseif($promo['icon'] === 'calendar')
                                <i class="isax isax-calendar text-success" style="font-size: 32px;"></i>
                            @elseif($promo['icon'] === 'map')
                                <i class="isax isax-map text-warning" style="font-size: 32px;"></i>
                            @else
                                <i class="isax isax-ticket-discount text-{{ $promo['color'] ?? 'primary' }}" style="font-size: 32px;"></i>
                            @endif
                        </div>
                        
                        @if($promo['is_claimed'] ?? false)
                            <div class="claimed-badge mb-2">
                                <span class="badge bg-success w-100 py-2">
                                    <i class="isax isax-tick-circle me-1"></i>Claimed
                                </span>
                            </div>
                            <div class="promo-code-display mb-2">
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control bg-light text-center fw-bold" value="{{ $promo['code'] }}" readonly>
                                    <button class="btn btn-outline-primary copy-code-btn" type="button" data-code="{{ $promo['code'] }}">
                                        <i class="isax isax-copy"></i>
                                    </button>
                                </div>
                            </div>
                        @else
                            @if($promo['new_users_only'] ?? false)
                                <span class="badge bg-warning text-dark mb-2">New Users Only</span>
                            @endif
                        @endif
                        
                        <button type="button" 
                                class="btn {{ $index === 0 ? 'btn-primary' : 'btn-outline-primary' }} btn-sm claim-promo-btn" 
                                style="border-radius: 8px;"
                                data-promo-id="{{ $promo['id'] ?? '' }}"
                                data-requires-login="{{ $promo['requires_login'] ?? true ? 'true' : 'false' }}"
                                {{ ($promo['is_claimed'] ?? false) ? 'disabled' : '' }}>
                            @if($promo['is_claimed'] ?? false)
                                <i class="isax isax-tick-circle me-1"></i>{{ $promo['button_text'] }}
                            @elseif(!auth()->check() && ($promo['requires_login'] ?? true))
                                <i class="isax isax-login me-1"></i>Sign In to Claim
                            @else
                                {{ $promo['button_text'] }}
                            @endif
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="isax isax-info-circle me-2"></i>No promotions available at the moment. Check back soon!
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- My Promotions Modal -->
<div class="modal fade" id="myPromotionsModal" tabindex="-1" aria-labelledby="myPromotionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="myPromotionsModalLabel">
                    <i class="isax isax-ticket-discount me-2 text-primary"></i>My Promotions
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="my-promotions-list">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Get Inspired Section -->
<section class="py-5" id="inspiration-section">
    <div class="container">
        <h2 class="fw-bold mb-4">Get inspired for your next trip</h2>
        
        <div class="d-flex flex-wrap gap-3 mb-5" id="inspiration-destinations-container">
            @foreach($inspirationDestinations as $dest)
            <a href="{{ route('hotel-grid', ['destination' => $dest['name'], 'destination_iata' => $dest['city_code'] ?? '']) }}" 
               class="inspiration-card text-decoration-none {{ $dest['selected'] ?? false ? 'selected' : '' }}"
               style="width: 140px; border-radius: 12px; overflow: hidden; transition: transform 0.2s;">
                <div class="position-relative" style="height: 100px;">
                    <img src="{{ $dest['image'] }}" alt="{{ $dest['name'] }}" 
                         class="w-100 h-100" style="object-fit: cover;">
                    @if(isset($dest['type']) && $dest['type'] !== 'flexible')
                        <span class="position-absolute badge bg-dark" style="top: 8px; left: 8px; font-size: 10px; border-radius: 4px;">
                            {{ $dest['type'] }}
                        </span>
                    @endif
                    @if($dest['selected'] ?? false)
                        <div class="position-absolute bottom-0 start-0 end-0 bg-primary text-white text-center py-2 fw-semibold">
                            {{ $dest['name'] }}
                        </div>
                    @else
                        <div class="position-absolute bottom-0 start-0 end-0 p-2">
                            <span class="text-white fw-semibold" style="text-shadow: 0 1px 3px rgba(0,0,0,0.8);">{{ $dest['name'] }}</span>
                        </div>
                    @endif
                </div>
            </a>
            @endforeach
            <a href="{{ route('hotel-grid') }}" class="d-flex align-items-center justify-content-center text-primary text-decoration-none" style="width: 40px;">
                <i class="isax isax-arrow-right-1" style="font-size: 24px;"></i>
            </a>
        </div>
    </div>
</section>

<!-- Places You May Like Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Places you may like</h2>
            <a href="{{ route('hotel-grid') }}" class="text-primary text-decoration-none fw-semibold">
                More <i class="isax isax-arrow-right-1"></i>
            </a>
        </div>
        
        <div class="row g-4">
            @foreach($featuredHotels as $hotel)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="{{ route('hotel-grid', ['destination' => $hotel['city']]) }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100 hotel-card" style="border-radius: 16px; overflow: hidden; transition: transform 0.3s;">
                        <div class="position-relative">
                            <img src="{{ $hotel['image'] }}" alt="{{ $hotel['name'] }}" 
                                 class="card-img-top" style="height: 200px; object-fit: cover;">
                            
                            @if(isset($hotel['badge']))
                            <span class="position-absolute badge" style="top: 12px; left: 12px; background: rgba(255,255,255,0.95); color: #ff6b35; font-weight: 600; border-radius: 6px; padding: 4px 8px; font-size: 11px;">
                                <i class="isax isax-medal-star me-1"></i>{{ $hotel['badge'] }}
                            </span>
                            @endif
                            
                            <button class="btn position-absolute wishlist-btn" style="top: 12px; right: 12px; background: rgba(255,255,255,0.9); border-radius: 50%; width: 36px; height: 36px; padding: 0;">
                                <i class="isax isax-heart text-dark"></i>
                            </button>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-light text-dark" style="font-size: 11px;">{{ $hotel['city'] }}</span>
                                @if($hotel['rating'] >= 4.7)
                                <span class="badge bg-danger text-white" style="font-size: 10px;">
                                    <i class="isax isax-like-1 me-1"></i>Top Rated
                                </span>
                                @endif
                            </div>
                            
                            <h6 class="card-title fw-bold text-dark mb-2" style="line-height: 1.4;">{{ $hotel['name'] }}</h6>
                            
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-bold text-dark">{{ $hotel['rating'] }}/5</span>
                                <span class="text-muted small">· {{ number_format($hotel['review_count']) }} reviews</span>
                            </div>
                            
                            <div class="mt-2">
                                <span class="text-muted small">From </span>
                                <span class="fw-bold text-primary" style="font-size: 1.1rem;">${{ number_format($hotel['price_from']) }}</span>
                                <span class="text-muted small">/night</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Popular Destinations Section -->
<section class="py-5" id="popular-destinations-section">
    <div class="container">
        <h2 class="fw-bold mb-4">Popular hotel destinations</h2>
        
        <div class="row g-3" id="popular-destinations-container">
            @foreach($popularDestinations as $index => $dest)
            <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                <a href="{{ route('hotel-grid', ['destination' => $dest['city'], 'destination_iata' => $dest['city_code']]) }}" 
                   class="text-decoration-none">
                    <div class="card border-0 shadow-sm destination-card" style="border-radius: 12px; overflow: hidden; transition: transform 0.2s;">
                        <div class="position-relative" style="height: 120px;">
                            <img src="{{ $dest['image'] }}" alt="{{ $dest['city'] }}" 
                                 class="w-100 h-100" style="object-fit: cover;">
                            <div class="position-absolute bottom-0 start-0 end-0 p-2" style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                                <h6 class="text-white fw-bold mb-0">{{ $dest['city'] }}</h6>
                                <small class="text-white-50">{{ $dest['country'] }}</small>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Why Book With Us Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="mb-3">
                    <i class="isax isax-shield-tick" style="font-size: 48px;"></i>
                </div>
                <h5 class="fw-bold">Secure Booking</h5>
                <p class="mb-0 opacity-75">Your payment is 100% secure with SSL encryption</p>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <i class="isax isax-tag-2" style="font-size: 48px;"></i>
                </div>
                <h5 class="fw-bold">Best Price Guarantee</h5>
                <p class="mb-0 opacity-75">We match any lower price you find</p>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <i class="isax isax-headphone" style="font-size: 48px;"></i>
                </div>
                <h5 class="fw-bold">24/7 Support</h5>
                <p class="mb-0 opacity-75">Get help anytime with our customer service</p>
            </div>
            <div class="col-md-3">
                <div class="mb-3">
                    <i class="isax isax-ticket-star" style="font-size: 48px;"></i>
                </div>
                <h5 class="fw-bold">Free Cancellation</h5>
                <p class="mb-0 opacity-75">Cancel for free on most bookings</p>
            </div>
        </div>
    </div>
</section>

<style>
/* Dual Calendar Styles */
.dual-month-calendar {
    min-width: 580px !important;
}

.dual-month-container {
    display: flex;
    gap: 20px;
    padding: 10px;
}

.month-wrapper {
    flex: 1;
}

.month-wrapper table {
    width: 100%;
}

.month-wrapper th.prev,
.month-wrapper th.next {
    cursor: pointer;
    width: 32px;
}

.month-wrapper th.prev:hover,
.month-wrapper th.next:hover {
    background-color: #f0f0f0;
    border-radius: 4px;
}

.month-wrapper th.picker-switch {
    font-weight: 600;
    font-size: 14px;
}

.month-wrapper th.dow {
    font-weight: normal;
    font-size: 12px;
    color: #6c757d;
    padding: 8px 0;
}

.month-wrapper td.day {
    padding: 8px;
    text-align: center;
    cursor: pointer;
    border-radius: 4px;
}

.month-wrapper td.day:hover:not(.disabled):not(.old) {
    background-color: var(--bs-primary);
    color: white;
}

.month-wrapper td.day.today {
    background-color: #fff3cd;
    font-weight: bold;
}

.month-wrapper td.day.disabled,
.month-wrapper td.day.old {
    color: #ccc;
    cursor: not-allowed;
}

.calendar-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 10px 15px;
    border-top: 1px solid #dee2e6;
}

.calendar-today-btn,
.calendar-done-btn {
    padding: 6px 16px;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
}

.calendar-today-btn {
    background: white;
    border: 1px solid #dee2e6;
    color: #333;
}

.calendar-today-btn:hover {
    background: #f8f9fa;
}

.calendar-done-btn {
    background: var(--bs-primary);
    border: 1px solid var(--bs-primary);
    color: white;
}

.calendar-done-btn:hover {
    background: #0056b3;
}

/* Hotels Landing Page Styles */
.hotel-card:hover,
.destination-card:hover,
.inspiration-card:hover {
    transform: translateY(-5px);
}

.promo-card {
    transition: all 0.3s ease;
}

.promo-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}

.inspiration-card.selected {
    box-shadow: 0 0 0 3px var(--bs-primary);
}

.wishlist-btn:hover {
    background: white !important;
}

.wishlist-btn:hover i {
    color: #ff4757 !important;
}

.qty-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 18px;
    line-height: 1;
}

.qty-btn:hover {
    background-color: var(--bs-primary) !important;
    border-color: var(--bs-primary) !important;
    color: white !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .hotels-hero-section {
        min-height: 300px !important;
    }
    
    .hotels-hero-section h1 {
        font-size: 1.75rem !important;
    }
    
    .inspiration-card {
        width: 110px !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hotel Guests Display Update Function
    function updateHotelGuestsDisplay() {
        const adults = parseInt($('.hotel-guests-dropdown input[name="adults"]').val()) || 1;
        const children = parseInt($('.hotel-guests-dropdown input[name="children"]').val()) || 0;
        const infants = parseInt($('.hotel-guests-dropdown input[name="infants"]').val()) || 0;
        const rooms = parseInt($('.hotel-guests-dropdown input[name="rooms"]').val()) || 1;
        const totalPersons = adults + children + infants;
        $('.hotel-total-persons').text(totalPersons);
        let summary = '';
        if (adults > 0) summary += adults + (adults === 1 ? ' Adult' : ' Adults');
        if (children > 0) summary += (summary ? ', ' : '') + children + (children === 1 ? ' Child' : ' Children');
        if (infants > 0) summary += (summary ? ', ' : '') + infants + (infants === 1 ? ' Infant' : ' Infants');
        if (rooms > 0) summary += (summary ? ', ' : '') + rooms + (rooms === 1 ? ' Room' : ' Rooms');
        $('.hotel-guests-summary').text(summary || '1 Adult, 1 Room');
    }

    // Listen for changes on guest inputs (triggered by +/- buttons via script.js)
    $(document).on('change input', '.hotel-guests-dropdown input[name="adults"], .hotel-guests-dropdown input[name="children"], .hotel-guests-dropdown input[name="infants"], .hotel-guests-dropdown input[name="rooms"]', function() {
        updateHotelGuestsDisplay();
    });

    // Initialize display on page load
    updateHotelGuestsDisplay();

    // ========================================
    // Dual Calendar for Hotel Date Pickers
    // ========================================
    const today = moment().startOf('day');
    
    // Dual calendar state
    let dualMonthState = {
        firstMonth: null,
        secondMonth: null,
        $el: null,
        picker: null,
        isClosing: false
    };

    // Helper: check if this is a hotel date picker
    function isHotelDatePicker($el) {
        return $el.hasClass('hotel-checkin-date') || $el.hasClass('hotel-checkout-date');
    }

    // Create a month calendar table
    function createMonthCalendar(monthDate, picker, position) {
        const startOfMonth = monthDate.clone().startOf('month');
        const startDay = startOfMonth.day();
        const daysInMonth = monthDate.daysInMonth();
        const monthName = monthDate.format('MMMM YYYY');
        const todayFormatted = moment().format('YYYY-MM-DD');

        let html = '<table class="table-condensed">';
        html += '<thead>';
        html += '<tr>';
        
        if (position === 'first') {
            html += '<th class="prev"><span class="isax isax-arrow-left-2"></span></th>';
        } else {
            html += '<th></th>';
        }
        
        html += '<th colspan="5" class="picker-switch">' + monthName + '</th>';
        
        if (position === 'second') {
            html += '<th class="next"><span class="isax isax-arrow-right-2"></span></th>';
        } else {
            html += '<th></th>';
        }
        
        html += '</tr>';
        html += '<tr>';
        ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'].forEach(function(day) {
            html += '<th class="dow">' + day + '</th>';
        });
        html += '</tr>';
        html += '</thead>';
        html += '<tbody>';

        let dayCount = 1;
        for (let week = 0; week < 6; week++) {
            html += '<tr>';
            for (let dayOfWeek = 0; dayOfWeek < 7; dayOfWeek++) {
                if ((week === 0 && dayOfWeek < startDay) || dayCount > daysInMonth) {
                    html += '<td class="day disabled old"></td>';
                } else {
                    const currentDate = monthDate.clone().date(dayCount);
                    const dateFormatted = currentDate.format('YYYY-MM-DD');
                    const isPast = currentDate.isBefore(today, 'day');
                    const isToday = dateFormatted === todayFormatted;
                    
                    let classes = 'day';
                    if (isPast) classes += ' disabled old';
                    if (isToday) classes += ' today';
                    
                    html += '<td class="' + classes + '" data-day="' + dayCount + '">' + dayCount + '</td>';
                    dayCount++;
                }
            }
            html += '</tr>';
            if (dayCount > daysInMonth) break;
        }

        html += '</tbody>';
        html += '</table>';

        return $(html);
    }

    // Add second month to calendar
    function addSecondMonthToCalendar($el, picker) {
        const $widget = $('.bootstrap-datetimepicker-widget:visible');
        if ($widget.length === 0) return;

        if ($widget.hasClass('dual-month-calendar')) return;
        $widget.addClass('dual-month-calendar');

        const $daysView = $widget.find('.datepicker-days');
        if ($daysView.length === 0) return;

        const currentViewDate = moment().startOf('month');
        const nextMonth = currentViewDate.clone().add(1, 'month');
        
        picker.viewDate(currentViewDate.clone());

        dualMonthState.firstMonth = currentViewDate.clone();
        dualMonthState.secondMonth = nextMonth.clone();
        dualMonthState.$el = $el;
        dualMonthState.picker = picker;

        const $firstMonth = createMonthCalendar(currentViewDate, picker, 'first');
        const $secondMonth = createMonthCalendar(nextMonth, picker, 'second');

        const $existingTable = $daysView.find('table').first();
        if ($existingTable.length === 0) return;

        const $dualContainer = $('<div class="dual-month-container"></div>');
        
        const $firstMonthWrapper = $('<div class="month-wrapper first-month"></div>');
        $firstMonthWrapper.append($firstMonth);
        
        const $secondMonthWrapper = $('<div class="month-wrapper second-month"></div>');
        $secondMonthWrapper.append($secondMonth);

        $dualContainer.append($firstMonthWrapper);
        $dualContainer.append($secondMonthWrapper);

        $existingTable.replaceWith($dualContainer);

        // Add footer
        const $footerWrapper = $('<div class="calendar-footer"></div>');
        const $todayBtn = $('<button type="button" class="calendar-today-btn">Today</button>');
        const $doneBtn = $('<button type="button" class="calendar-done-btn">Done</button>');
        $footerWrapper.append($todayBtn);
        $footerWrapper.append($doneBtn);
        $dualContainer.after($footerWrapper);
        
        $todayBtn.on('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            const todayDate = moment();
            picker.date(todayDate);
            $el.val(todayDate.format('YYYY-MM-DD'));
            updateDayLabel($el, todayDate);
            picker.hide();
        });
        
        $doneBtn.on('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            picker.hide();
        });

        // Navigation handlers
        $firstMonthWrapper.on('click', 'th.prev', function(e) {
            e.stopPropagation();
            e.preventDefault();
            navigateDualCalendar(-1);
        });

        $secondMonthWrapper.on('click', 'th.next', function(e) {
            e.stopPropagation();
            e.preventDefault();
            navigateDualCalendar(1);
        });

        // Date click handlers
        $firstMonthWrapper.on('click', 'td.day:not(.disabled):not(.old)', function(e) {
            e.stopPropagation();
            e.preventDefault();
            if (dualMonthState.isClosing) return;
            dualMonthState.isClosing = true;
            const dayNum = parseInt($(this).text());
            const selectedDate = dualMonthState.firstMonth.clone().date(dayNum);
            $el.val(selectedDate.format('YYYY-MM-DD'));
            $el.data('hasValue', true);
            updateDayLabel($el, selectedDate);
            $el.blur();
            $('.bootstrap-datetimepicker-widget').remove();
            $('.calendar-footer').remove();
        });

        $secondMonthWrapper.on('click', 'td.day:not(.disabled):not(.old)', function(e) {
            e.stopPropagation();
            e.preventDefault();
            if (dualMonthState.isClosing) return;
            dualMonthState.isClosing = true;
            const dayNum = parseInt($(this).text());
            const selectedDate = dualMonthState.secondMonth.clone().date(dayNum);
            $el.val(selectedDate.format('YYYY-MM-DD'));
            $el.data('hasValue', true);
            updateDayLabel($el, selectedDate);
            $el.blur();
            $('.bootstrap-datetimepicker-widget').remove();
            $('.calendar-footer').remove();
        });
    }

    // Update day label below input
    function updateDayLabel($el, date) {
        const dayName = date.format('dddd');
        if ($el.hasClass('hotel-checkin-date')) {
            $el.closest('.form-item').find('.checkin-day').text(dayName);
        } else if ($el.hasClass('hotel-checkout-date')) {
            $el.closest('.form-item').find('.checkout-day').text(dayName);
        }
    }

    // Navigate dual calendar
    function navigateDualCalendar(direction) {
        if (!dualMonthState.picker) return;

        dualMonthState.firstMonth.add(direction, 'month');
        dualMonthState.secondMonth.add(direction, 'month');
        dualMonthState.picker.viewDate(dualMonthState.firstMonth.clone());
        rebuildDualCalendar();
    }

    // Rebuild dual calendar
    function rebuildDualCalendar() {
        const $widget = $('.bootstrap-datetimepicker-widget:visible');
        if ($widget.length === 0) return;

        const $dualContainer = $widget.find('.dual-month-container');
        if ($dualContainer.length === 0) return;

        const $firstMonth = createMonthCalendar(dualMonthState.firstMonth, dualMonthState.picker, 'first');
        const $secondMonth = createMonthCalendar(dualMonthState.secondMonth, dualMonthState.picker, 'second');

        const $firstWrapper = $dualContainer.find('.first-month');
        const $secondWrapper = $dualContainer.find('.second-month');

        $firstWrapper.empty().append($firstMonth);
        $secondWrapper.empty().append($secondMonth);

        // Re-attach handlers
        $firstWrapper.off('click').on('click', 'th.prev', function(e) {
            e.stopPropagation();
            e.preventDefault();
            navigateDualCalendar(-1);
        });

        $firstWrapper.on('click', 'td.day:not(.disabled):not(.old)', function(e) {
            e.stopPropagation();
            e.preventDefault();
            if (dualMonthState.isClosing) return;
            dualMonthState.isClosing = true;
            const dayNum = parseInt($(this).text());
            const selectedDate = dualMonthState.firstMonth.clone().date(dayNum);
            dualMonthState.$el.val(selectedDate.format('YYYY-MM-DD'));
            dualMonthState.$el.data('hasValue', true);
            updateDayLabel(dualMonthState.$el, selectedDate);
            dualMonthState.$el.blur();
            $('.bootstrap-datetimepicker-widget').remove();
            $('.calendar-footer').remove();
        });

        $secondWrapper.off('click').on('click', 'th.next', function(e) {
            e.stopPropagation();
            e.preventDefault();
            navigateDualCalendar(1);
        });

        $secondWrapper.on('click', 'td.day:not(.disabled):not(.old)', function(e) {
            e.stopPropagation();
            e.preventDefault();
            if (dualMonthState.isClosing) return;
            dualMonthState.isClosing = true;
            const dayNum = parseInt($(this).text());
            const selectedDate = dualMonthState.secondMonth.clone().date(dayNum);
            dualMonthState.$el.val(selectedDate.format('YYYY-MM-DD'));
            dualMonthState.$el.data('hasValue', true);
            updateDayLabel(dualMonthState.$el, selectedDate);
            dualMonthState.$el.blur();
            $('.bootstrap-datetimepicker-widget').remove();
            $('.calendar-footer').remove();
        });
    }

    // Listen for datepicker show
    $(document).on('dp.show', '.hotel-checkin-date, .hotel-checkout-date', function() {
        if (dualMonthState.isClosing) {
            const picker = $(this).data("DateTimePicker");
            if (picker) picker.hide();
            return;
        }
        
        const picker = $(this).data("DateTimePicker");
        if (picker) {
            const $el = $(this);
            picker.minDate(today);

            setTimeout(() => {
                addSecondMonthToCalendar($el, picker);
            }, 50);
        }
    });

    // Reset state on hide
    $(document).on('dp.hide', '.hotel-checkin-date, .hotel-checkout-date', function() {
        dualMonthState.firstMonth = null;
        dualMonthState.secondMonth = null;
        dualMonthState.$el = null;
        dualMonthState.picker = null;
        setTimeout(function() {
            dualMonthState.isClosing = false;
        }, 100);
    });

    // Update day label on date change
    $(document).on('dp.change', '.hotel-checkin-date, .hotel-checkout-date', function(e) {
        if (e.date) {
            const $el = $(this);
            const selectedDate = e.date;
            $el.val(selectedDate.format('YYYY-MM-DD'));
            $el.data('hasValue', true);
            updateDayLabel($el, selectedDate);
        }
    });

    // City autocomplete for hotel search
    const cityInput = document.getElementById('city-display');
    const suggestionsDiv = document.getElementById('suggestions');
    const cityCodeInput = document.getElementById('city-code-real');

    if (cityInput) {
        let debounceTimer;
        
        cityInput.addEventListener('input', function() {
            const keyword = this.value.trim();
            
            // Clear previous timer
            clearTimeout(debounceTimer);
            
            if (keyword.length < 2) {
                suggestionsDiv.innerHTML = '';
                suggestionsDiv.classList.remove('show');
                return;
            }

            // Debounce API calls
            debounceTimer = setTimeout(() => {
                fetch(`{{ url('/api/cities') }}?keyword=${encodeURIComponent(keyword)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            suggestionsDiv.innerHTML = data.map(city => {
                                // Handle API response format
                                const cityName = city.name || city.address?.cityName || '';
                                const cityCode = city.iataCode || '';
                                const countryName = city.address?.countryName || '';
                                
                                return `
                                    <a class="dropdown-item city-suggestion" href="#" 
                                       data-city="${cityName}" 
                                       data-code="${cityCode}"
                                       data-country="${countryName}">
                                        <div class="d-flex align-items-center">
                                            <i class="isax isax-building-4 me-2 text-primary"></i>
                                            <div>
                                                <div class="fw-semibold">${cityName}</div>
                                                <small class="text-muted">${countryName}${cityCode ? ' · ' + cityCode : ''}</small>
                                            </div>
                                        </div>
                                    </a>
                                `;
                            }).join('');
                            suggestionsDiv.classList.add('show');
                            
                            // Attach click handlers
                            suggestionsDiv.querySelectorAll('.city-suggestion').forEach(function(item) {
                                item.addEventListener('click', function(e) {
                                    e.preventDefault();
                                    const city = this.dataset.city;
                                    const country = this.dataset.country;
                                    cityInput.value = city + (country ? ', ' + country : '');
                                    cityCodeInput.value = this.dataset.code;
                                    suggestionsDiv.classList.remove('show');
                                });
                            });
                        } else {
                            suggestionsDiv.innerHTML = '<div class="dropdown-item text-muted"><i class="isax isax-info-circle me-2"></i>No cities found</div>';
                            suggestionsDiv.classList.add('show');
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching cities:', error);
                        suggestionsDiv.classList.remove('show');
                    });
            }, 300); // 300ms debounce
        });

        // Close suggestions when clicking outside
        document.addEventListener('click', function(e) {
            if (!cityInput.contains(e.target) && !suggestionsDiv.contains(e.target)) {
                suggestionsDiv.classList.remove('show');
            }
        });
    }
    
    // ========================================
    // Geolocation - Load personalized destinations
    // ========================================
    initGeoDestinations();
});

/**
 * Initialize geolocation-based destination loading
 * Shows mix of local and global destinations based on user's location
 */
function initGeoDestinations() {
    console.log('🌍 Initializing geolocation for hotel destinations...');
    
    // Try browser geolocation first (more accurate)
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                console.log('📍 Browser location obtained:', position.coords.latitude, position.coords.longitude);
                
                // Get country from coordinates
                fetch(`{{ url('/api/user/location') }}?latitude=${position.coords.latitude}&longitude=${position.coords.longitude}`)
                    .then(response => response.json())
                    .then(data => {
                        console.log('✓ User location detected:', data);
                        loadPersonalizedDestinations(data.country, data.country_code);
                    })
                    .catch(error => {
                        console.warn('⚠️ Reverse geocoding failed, trying IP-based:', error);
                        loadFromIPLocation();
                    });
            },
            function(error) {
                console.log('⚠️ Browser geolocation unavailable:', error.message);
                loadFromIPLocation();
            },
            { timeout: 5000, maximumAge: 300000 }
        );
    } else {
        console.log('⚠️ Geolocation not supported, using IP-based');
        loadFromIPLocation();
    }
}

/**
 * Load user location from IP address
 */
function loadFromIPLocation() {
    fetch('{{ url('/api/user/location') }}')
        .then(response => response.json())
        .then(data => {
            console.log('✓ IP-based location detected:', data);
            loadPersonalizedDestinations(data.country, data.country_code);
        })
        .catch(error => {
            console.error('❌ Failed to detect location:', error);
            // Keep default destinations (server-side rendered)
        });
}

/**
 * Load personalized destinations based on user's country
 */
function loadPersonalizedDestinations(country, countryCode) {
    console.log(`🏨 Loading personalized destinations for ${country} (${countryCode})`);
    
    // Load inspiration destinations
    loadInspirationDestinations(country, countryCode);
    
    // Load popular destinations
    loadPopularDestinations(country, countryCode);
}

/**
 * Load inspiration destinations dynamically
 */
function loadInspirationDestinations(country, countryCode) {
    const container = document.getElementById('inspiration-destinations-container');
    if (!container) return;
    
    fetch(`{{ url('/api/hotels/destinations/inspiration') }}?country=${encodeURIComponent(country)}&country_code=${encodeURIComponent(countryCode)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.destinations && data.destinations.length > 0) {
                console.log('✓ Loaded', data.destinations.length, 'inspiration destinations');
                
                // Build HTML for destinations
                let html = '';
                data.destinations.forEach(dest => {
                    const isSelected = dest.selected ?? false;
                    const cityCode = dest.city_code || '';
                    const haulType = dest.type || '';
                    
                    html += `
                        <a href="{{ url('/hotel-grid') }}?destination=${encodeURIComponent(dest.name)}&destination_iata=${cityCode}" 
                           class="inspiration-card text-decoration-none ${isSelected ? 'selected' : ''}"
                           style="width: 140px; border-radius: 12px; overflow: hidden; transition: transform 0.2s;">
                            <div class="position-relative" style="height: 100px;">
                                <img src="${dest.image}" alt="${dest.name}" 
                                     class="w-100 h-100" style="object-fit: cover;">
                                ${haulType && haulType !== 'flexible' ? `
                                    <span class="position-absolute badge bg-dark" style="top: 8px; left: 8px; font-size: 10px; border-radius: 4px;">
                                        ${haulType}
                                    </span>
                                ` : ''}
                                ${isSelected ? `
                                    <div class="position-absolute bottom-0 start-0 end-0 bg-primary text-white text-center py-2 fw-semibold">
                                        ${dest.name}
                                    </div>
                                ` : `
                                    <div class="position-absolute bottom-0 start-0 end-0 p-2">
                                        <span class="text-white fw-semibold" style="text-shadow: 0 1px 3px rgba(0,0,0,0.8);">${dest.name}</span>
                                    </div>
                                `}
                            </div>
                        </a>
                    `;
                });
                
                // Add "more" arrow
                html += `
                    <a href="{{ route('hotel-grid') }}" class="d-flex align-items-center justify-content-center text-primary text-decoration-none" style="width: 40px;">
                        <i class="isax isax-arrow-right-1" style="font-size: 24px;"></i>
                    </a>
                `;
                
                container.innerHTML = html;
            }
        })
        .catch(error => {
            console.error('❌ Failed to load inspiration destinations:', error);
        });
}

/**
 * Load popular destinations dynamically
 */
function loadPopularDestinations(country, countryCode) {
    const container = document.getElementById('popular-destinations-container');
    if (!container) return;
    
    fetch(`{{ url('/api/hotels/destinations/popular') }}?country=${encodeURIComponent(country)}&country_code=${encodeURIComponent(countryCode)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.destinations && data.destinations.length > 0) {
                console.log('✓ Loaded', data.destinations.length, 'popular destinations for', data.user_country);
                
                // Build HTML for destinations
                let html = '';
                data.destinations.forEach(dest => {
                    const localBadge = dest.is_local ? '<span class="position-absolute badge bg-success" style="top: 8px; right: 8px; font-size: 9px;">Near You</span>' : '';
                    
                    html += `
                        <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                            <a href="{{ url('/hotel-grid') }}?destination=${encodeURIComponent(dest.city)}&destination_iata=${dest.city_code || ''}" 
                               class="text-decoration-none">
                                <div class="card border-0 shadow-sm destination-card" style="border-radius: 12px; overflow: hidden; transition: transform 0.2s;">
                                    <div class="position-relative" style="height: 120px;">
                                        <img src="${dest.image}" alt="${dest.city}" 
                                             class="w-100 h-100" style="object-fit: cover;"
                                             onerror="this.src='https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=400&q=80'">
                                        ${localBadge}
                                        <div class="position-absolute bottom-0 start-0 end-0 p-2" style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                                            <h6 class="text-white fw-bold mb-0">${dest.city}</h6>
                                            <small class="text-white-50">${dest.country}</small>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    `;
                });
                
                container.innerHTML = html;
            }
        })
        .catch(error => {
            console.error('❌ Failed to load popular destinations:', error);
        });
}

/**
 * ========================================
 * PROMOTION SYSTEM
 * ========================================
 */

// Handle promotion claim button clicks
document.addEventListener('click', function(e) {
    // Claim promotion button
    if (e.target.closest('.claim-promo-btn')) {
        const btn = e.target.closest('.claim-promo-btn');
        const promoId = btn.dataset.promoId;
        const requiresLogin = btn.dataset.requiresLogin === 'true';
        
        // Check if already claimed
        if (btn.disabled) return;
        
        // Check if user needs to login
        @guest
        if (requiresLogin) {
            // Store intended action and redirect to login
            sessionStorage.setItem('claimPromoAfterLogin', promoId);
            window.location.href = '{{ route("login") }}?redirect=' + encodeURIComponent(window.location.href);
            return;
        }
        @endguest
        
        claimPromotion(promoId, btn);
    }
    
    // Copy promo code button
    if (e.target.closest('.copy-code-btn')) {
        const btn = e.target.closest('.copy-code-btn');
        const code = btn.dataset.code;
        copyToClipboard(code, btn);
    }
});

// Claim a promotion via API
function claimPromotion(promoId, btn) {
    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Claiming...';
    
    fetch('{{ url("/api/promotions/claim") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ promotion_id: promoId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const card = btn.closest('.promo-card');
            const promoCode = card.dataset.promoCode;
            
            // Add claimed class to card
            card.classList.add('claimed');
            
            // Show success message with promo code
            const cardBody = card.querySelector('.card-body');
            const badgeContainer = document.createElement('div');
            badgeContainer.className = 'claimed-badge mb-2';
            badgeContainer.innerHTML = `
                <span class="badge bg-success w-100 py-2">
                    <i class="isax isax-tick-circle me-1"></i>Claimed
                </span>
            `;
            
            const codeDisplay = document.createElement('div');
            codeDisplay.className = 'promo-code-display mb-2';
            codeDisplay.innerHTML = `
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control bg-light text-center fw-bold" value="${promoCode}" readonly>
                    <button class="btn btn-outline-primary copy-code-btn" type="button" data-code="${promoCode}">
                        <i class="isax isax-copy"></i>
                    </button>
                </div>
            `;
            
            // Insert before the button
            btn.parentNode.insertBefore(badgeContainer, btn);
            btn.parentNode.insertBefore(codeDisplay, btn);
            
            // Update button
            btn.innerHTML = '<i class="isax isax-tick-circle me-1"></i>Claimed';
            btn.disabled = true;
            
            // Show toast notification
            showToast('Success!', `Promo code <strong>${promoCode}</strong> has been claimed. Use it at checkout!`, 'success');
        } else {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
            showToast('Unable to Claim', data.message || 'Could not claim this promotion.', 'warning');
        }
    })
    .catch(error => {
        console.error('Promotion claim error:', error);
        btn.innerHTML = originalHtml;
        btn.disabled = false;
        showToast('Error', 'Something went wrong. Please try again.', 'danger');
    });
}

// Copy promo code to clipboard
function copyToClipboard(text, btn) {
    navigator.clipboard.writeText(text).then(function() {
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="isax isax-tick-circle text-success"></i>';
        setTimeout(() => {
            btn.innerHTML = originalHtml;
        }, 2000);
        showToast('Copied!', `Promo code <strong>${text}</strong> copied to clipboard.`, 'info');
    }).catch(function() {
        // Fallback for older browsers
        const input = document.createElement('input');
        input.value = text;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        document.body.removeChild(input);
        showToast('Copied!', `Promo code <strong>${text}</strong> copied to clipboard.`, 'info');
    });
}

// Show toast notification
function showToast(title, message, type = 'info') {
    // Create toast container if it doesn't exist
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.className = 'position-fixed top-0 end-0 p-3';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }
    
    const toastId = 'toast-' + Date.now();
    const bgClass = type === 'success' ? 'bg-success' : type === 'warning' ? 'bg-warning' : type === 'danger' ? 'bg-danger' : 'bg-info';
    const textClass = type === 'warning' ? 'text-dark' : 'text-white';
    
    const toastHtml = `
        <div id="${toastId}" class="toast ${bgClass} ${textClass}" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header ${bgClass} ${textClass}">
                <strong class="me-auto">${title}</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: 5000 });
    toast.show();
    
    toastElement.addEventListener('hidden.bs.toast', function() {
        toastElement.remove();
    });
}

// Load user's promotions in modal
document.getElementById('myPromotionsModal')?.addEventListener('show.bs.modal', function() {
    loadUserPromotions();
});

function loadUserPromotions() {
    const container = document.getElementById('my-promotions-list');
    if (!container) return;
    
    container.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    
    fetch('{{ url("/api/promotions/user") }}', {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.promotions && data.promotions.length > 0) {
            let html = '<div class="list-group list-group-flush">';
            
            data.promotions.forEach(promo => {
                const usedBadge = promo.used_at 
                    ? '<span class="badge bg-secondary">Used</span>' 
                    : '<span class="badge bg-success">Available</span>';
                
                html += `
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1 fw-bold">${promo.promotion.title}</h6>
                            <p class="mb-1 text-muted small">${promo.promotion.description}</p>
                            <div class="d-flex align-items-center gap-2">
                                <code class="bg-light px-2 py-1 rounded">${promo.promotion.code}</code>
                                ${usedBadge}
                            </div>
                        </div>
                        ${!promo.used_at ? `
                            <button class="btn btn-sm btn-outline-primary copy-code-btn" data-code="${promo.promotion.code}">
                                <i class="isax isax-copy"></i>
                            </button>
                        ` : ''}
                    </div>
                `;
            });
            
            html += '</div>';
            container.innerHTML = html;
        } else {
            container.innerHTML = `
                <div class="text-center py-4">
                    <i class="isax isax-ticket-discount text-muted" style="font-size: 48px;"></i>
                    <p class="text-muted mt-3 mb-0">No promotions claimed yet.</p>
                    <p class="text-muted small">Claim promotions from the cards above!</p>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error loading user promotions:', error);
        container.innerHTML = `
            <div class="text-center py-4 text-danger">
                <i class="isax isax-warning-2" style="font-size: 48px;"></i>
                <p class="mt-3 mb-0">Failed to load promotions.</p>
            </div>
        `;
    });
}

// Check if we need to auto-claim a promotion after login
@auth
(function() {
    const pendingPromoId = sessionStorage.getItem('claimPromoAfterLogin');
    if (pendingPromoId) {
        sessionStorage.removeItem('claimPromoAfterLogin');
        // Wait for DOM to be ready, then find and click the claim button
        setTimeout(() => {
            const btn = document.querySelector(`.claim-promo-btn[data-promo-id="${pendingPromoId}"]`);
            if (btn && !btn.disabled) {
                claimPromotion(pendingPromoId, btn);
            }
        }, 500);
    }
})();
@endauth
</script>

@endsection
