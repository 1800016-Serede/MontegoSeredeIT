<?php
$page="index";
use App\Models\Setting;
?>
@extends('layout.mainlayout')

@section('meta_description', 'Compare live flight, hotel, car and tour fares across 3,000+ destinations, then book in one place. Miles Montego: travel booking without the runaround.')

@push('styles')
    <link rel="stylesheet" href="{{ URL::asset('build/css/home-hero.css') }}">
@endpush

@push('scripts')
    <script src="{{ URL::asset('build/js/home-hero.js') }}" defer></script>
@endpush

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />
<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

@section('content')	

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Hero Section -->
    @php
        $heroSliders = json_decode(\App\Models\Setting::getValue('homepage_sliders', '[]'), true) ?: [];
        $heroSliders = array_values(array_filter($heroSliders));
        $heroMedia   = $heroSliders[0] ?? null;
        $heroBoard   = collect($deals ?? [])
            ->filter(fn ($deal) => !empty($deal['destination']))
            ->take(6);
        $heroStats   = $statistics ?? [];
    @endphp

    <section class="hero-section mm-hero" aria-labelledby="mm-hero-title">
        <div class="mm-hero__media">
            @if ($heroMedia && pathinfo($heroMedia, PATHINFO_EXTENSION) === 'mp4')
                <video autoplay muted loop playsinline aria-hidden="true">
                    <source src="{{ asset('storage/' . $heroMedia) }}" type="video/mp4">
                </video>
            @elseif ($heroMedia)
                <img src="{{ asset('storage/' . $heroMedia) }}" alt="" aria-hidden="true"
                     fetchpriority="high" decoding="async" onerror="this.remove()">
            @endif
            <div class="mm-hero__scrim"></div>
        </div>

        <div class="container">
            <div class="hero-content">
                <div class="row align-items-center">
                    {{-- No wow/fadeInUp here: wow.js leaves the block invisible if
                         its script fails, which would hide the whole hero. --}}
                    <div class="col-md-12 mx-auto">

                        <div class="mm-hero__inner">
                            <div class="mm-hero__copy">
                                <p class="mm-hero__eyebrow">
                                    <span class="mm-dot"></span>
                                    {{ now()->format('F Y') }} fares
                                </p>

                                <h1 class="mm-hero__title" id="mm-hero-title">{!! \App\Models\Setting::getValue('slider_title', 'Explore More: Save 25%+ this') !!} <em>{{ now()->format('F') }}</em></h1>

                                <p class="mm-hero__lede">{!! \App\Models\Setting::getValue('slider_description', 'Discover flights, hotels, tours & unforgettable experiences worldwide.') !!}</p>

                                <ul class="mm-hero__stats">
                                    <li>
                                        <strong>{{ number_format((int) ($heroStats['destinations_worldwide'] ?? 3000)) }}+</strong>
                                        Destinations
                                    </li>
                                    <li>
                                        <strong>{{ number_format((int) ($heroStats['booking_completed'] ?? 0)) }}+</strong>
                                        Trips booked
                                    </li>
                                    <li>
                                        <strong>{{ number_format((int) ($heroStats['clients_globally'] ?? 0)) }}+</strong>
                                        Travellers
                                    </li>
                                    <li>
                                        <strong>{{ number_format((int) ($heroStats['providers_registered'] ?? 0)) }}</strong>
                                        Suppliers
                                    </li>
                                </ul>
                            </div>

                            @if ($heroBoard->isNotEmpty())
                                <div class="mm-board" data-mm-board aria-label="Live fares">
                                    <div class="mm-board__head">
                                        <span>Live departures</span>
                                        <span class="mm-board__live">Fares</span>
                                    </div>

                                    <ul class="mm-board__rows" data-mm-board-rows>
                                        @foreach ($heroBoard as $deal)
                                            <li>
                                                <a class="mm-board__row" href="{{ $deal['url'] ?? url('/deals') }}">
                                                    <span class="mm-board__code">{{ $deal['to_code'] ?? '---' }}</span>
                                                    <span class="mm-board__city">
                                                        {{ $deal['destination'] }}
                                                        @if (!empty($deal['country']))
                                                            <small>{{ $deal['country'] }}</small>
                                                        @endif
                                                    </span>
                                                    <span class="mm-board__price">
                                                        {{ $deal['currency'] ?? 'USD' }} {{ number_format((float) ($deal['price'] ?? 0)) }}
                                                        <small>from</small>
                                                    </span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <p class="mm-board__foot">
                                        Fares move as suppliers publish them.
                                        <a href="{{ route('deals.index') }}">See every deal</a>
                                    </p>
                                </div>
                            @endif
                        </div>

                        <!-- Tabs moved outside the form card to reduce height -->
                        <ul class="nav search-tabs mb-2">
                            <li>
                                <a href="#" class="nav-link active" data-bs-toggle="tab" data-bs-target="#flight">
                                    <i class="isax isax-airplane5 me-2"></i>Flights
                                </a>
                            </li>
                            <li>
                                <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#Hotels">
                                    <i class="isax isax-buildings5 me-2"></i>Hotels
                                </a>
                            </li>
                            <li>
                                <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#Cars">
                                    <i class="isax isax-car5 me-2"></i>Cars
                                </a>
                            </li>
                            <li>
                                <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#Cruise">
                                    <i class="fa-solid fa-ship me-2"></i>Cruise
                                </a>
                            </li>
                            <li>
                                <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#Tour">
                                    <i class="isax isax-camera5 me-2"></i>Tour
                                </a>
                            </li>
                            <li>
                                <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#Bus">
                                    <i class="isax isax-bus5 me-2"></i>Bus
                                </a>
                            </li>
                        </ul>
                        <div class="banner-form card mb-0" style="padding: 0 !important;">
                            <div class="card-body p-2">
                                <div>
                                    <div class="tab-content">
                                        <div class="tab-pane fade active show" id="flight">
                                            <form action="{{ route('flights.search') }}" method="POST" id="flight-search-form">
                                                @csrf
                                                <!-- Trip Type -->
                                                <input type="hidden" name="trip_type" id="trip-type" value="oneway">
                                                
                                                <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                                                    <div class="d-flex align-items-center flex-wrap">
                                                        <div class="dropdown me-3 mb-2">
                                                            <button class="btn btn-outline-secondary dropdown-toggle fs-14 py-1 px-3" type="button" id="tripTypeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="isax isax-arrow-swap-horizontal me-1"></i> <span class="trip-type-text">One-way</span>
                                                            </button>
                                                            <ul class="dropdown-menu" aria-labelledby="tripTypeDropdown">
                                                                <li><a class="dropdown-item trip-type-option active" href="#" data-value="oneway">One-way</a></li>
                                                                <li><a class="dropdown-item trip-type-option" href="#" data-value="roundtrip">Round Trip</a></li>
                                                                <li><a class="dropdown-item trip-type-option" href="#" data-value="multiway">Multi Trip</a></li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <h6 class="fw-medium fs-16 mb-2">Millions of cheap flights. One simple search</h6>
                                                </div>
                                                <div class="normal-trip">
                                                    <div class="d-lg-flex">
                                                        <div class="d-flex  form-info">
                                                            <div class="form-item dropdown">
                                                                <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                    <label class="form-label fs-14 text-default mb-1">From</label>
                                                                    <input type="text" class="form-control" name="origin_display" placeholder="Select Origin" readonly>
                                                                    <p class="fs-12 mb-0 origin-airport">Airport</p>
                                                                    <input type="hidden" name="origin" class="origin-value">
                                                                </div>
                                                                <div class="dropdown-menu dropdown-md p-0">
                                                                    <div class="input-search p-3 border-bottom">
                                                                        <div class="input-group">
                                                                            <input type="text" class="form-control origin-search" placeholder="Search Location">
                                                                            <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                                                        </div>
                                                                    </div>
                                                                    <ul class="origin-list">
                                                                        @foreach($popularAirports as $airport)
                                                                        <li class="border-bottom">
                                                                            <a class="dropdown-item airport-option" href="#" data-iata="{{ $airport->iata }}" data-city="{{ $airport->city }}" data-country="{{ $airport->country }}">
                                                                                <h6 class="fs-16 fw-medium">{{ $airport->city }} ({{ $airport->iata }})</h6>
                                                                                <p>{{ $airport->name ?? $airport->country }}</p>
                                                                            </a>
                                                                        </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="form-item dropdown ps-2 ps-sm-3">
                                                                <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                    <label class="form-label fs-14 text-default mb-1">To</label>
                                                                    <input type="text" class="form-control" name="destination_display" placeholder="Select Destination" readonly>
                                                                    <p class="fs-12 mb-0 destination-airport">Airport</p>
                                                                    <span class="way-icon badge badge-primary rounded-pill translate-middle">
                                                                        <i class="fa-solid fa-arrow-right-arrow-left"></i>
                                                                    </span>
                                                                    <input type="hidden" name="destination" class="destination-value">
                                                                </div>
                                                                <div class="dropdown-menu dropdown-md p-0">
                                                                    <div class="input-search p-3 border-bottom">
                                                                        <div class="input-group">
                                                                            <input type="text" class="form-control destination-search" placeholder="Search Location">
                                                                            <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                                                        </div>
                                                                    </div>
                                                                    <ul class="destination-list">
                                                                        @foreach($popularAirports as $airport)
                                                                        <li class="border-bottom">
                                                                            <a class="dropdown-item airport-option" href="#" data-iata="{{ $airport->iata }}" data-city="{{ $airport->city }}" data-country="{{ $airport->country }}">
                                                                                <h6 class="fs-16 fw-medium">{{ $airport->city }} ({{ $airport->iata }})</h6>
                                                                                <p>{{ $airport->name ?? $airport->country }}</p>
                                                                            </a>
                                                                        </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="form-item">
                                                                <label class="form-label fs-14 text-default mb-1">Departure</label>
                                                                <input type="text" class="form-control datetimepicker departure-date" placeholder="Select Date" name="departure_date">
                                                                <p class="fs-12 mb-0 departure-day">Select date</p>
                                                            </div>
                                                            <div class="form-item round-drip">
                                                                <label class="form-label fs-14 text-default mb-1">Return</label>
                                                                <input type="text" class="form-control datetimepicker return-date" placeholder="Select Date" name="return_date">
                                                                <p class="fs-12 mb-0 return-day">Select date</p>
                                                            </div>
                                                            <div class="form-item dropdown">
                                                                <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                    <label class="form-label fs-14 text-default mb-1">Travellers and cabin class</label>
                                                                    <h5><span class="total-persons">1</span> <span class="fw-normal fs-14">Persons</span></h5>
                                                                    <p class="fs-12 mb-0"><span class="traveller-summary">1 Adult</span>, <span class="cabin-summary">economy</span></p>
                                                                    <!-- Hidden input for total passengers -->
                                                                    <input type="hidden" name="passengers" id="passengers" value="1">
                                                                    <input type="hidden" name="cabin_class" id="cabin_class" value="economy">
                                                                </div>
                                                                <div class="dropdown-menu dropdown-menu-end dropdown-xl">
                                                                    <h5 class="mb-3">Select Travelers &  Class</h5>
                                                                    <div class="mb-3 border br-10 info-item pb-1">
                                                                        <h6 class="fs-16 fw-medium mb-2">Travellers</h6>
                                                                        <div class="row">
                                                                            <div class="col-md-4">
                                                                                <div class="mb-3">
                                                                                    <label class="form-label text-gray-9 mb-2">Adults <span class="text-default fw-normal">( 12+ Yrs )</span></label>
                                                                                    <div class="custom-increment">
                                                                                        <div class="input-group">
                                                                                            <span class="input-group-btn float-start">
                                                                                                <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="adults">
                                                                                                <span><i class="isax isax-minus"></i></span>
                                                                                            </button>
                                                                                            </span>
                                                                                            <input type="text" name="adults" class="input-number adults-count" value="1" min="1" max="9">
                                                                                            <span class="input-group-btn float-end">
                                                                                                <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="adults">
                                                                                                    <span><i class="isax isax-add"></i></span>
                                                                                            </button>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <div class="mb-3">
                                                                                    <label class="form-label text-gray-9 mb-2">Childrens <span class="text-default fw-normal">( 2-12 Yrs )</span></label>
                                                                                    <div class="custom-increment">
                                                                                        <div class="input-group">
                                                                                            <span class="input-group-btn float-start">
                                                                                                <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="children">
                                                                                                <span><i class="isax isax-minus"></i></span>
                                                                                            </button>
                                                                                            </span>
                                                                                            <input type="text" name="children" class="input-number children-count" value="0" min="0" max="9">
                                                                                            <span class="input-group-btn float-end">
                                                                                                <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="children">
                                                                                                    <span><i class="isax isax-add"></i></span>
                                                                                            </button>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <div class="mb-3">
                                                                                    <label class="form-label text-gray-9 mb-2">Infants<span class="text-default fw-normal">( 0-12 Yrs )</span></label>
                                                                                    <div class="custom-increment">
                                                                                        <div class="input-group">
                                                                                            <span class="input-group-btn float-start">
                                                                                                <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="infants">
                                                                                                <span><i class="isax isax-minus"></i></span>
                                                                                            </button>
                                                                                            </span>
                                                                                            <input type="text" name="infants" class="input-number infants-count" value="0" min="0" max="9">
                                                                                            <span class="input-group-btn float-end">
                                                                                                <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="infants">
                                                                                                    <span><i class="isax isax-add"></i></span>
                                                                                            </button>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mb-3 border br-10 info-item pb-1">
                                                                        <h6 class="fs-16 fw-medium mb-2">Cabin Class</h6>
                                                                        <div class="d-flex align-items-center flex-wrap">
                                                                            <div class="form-check mb-3">
                                                                                <input class="form-check-input cabin-class-radio" type="radio" value="economy" name="cabin_class_radio" id="economy" checked>
                                                                                <label class="form-check-label" for="economy">
                                                                                    Economy
                                                                                </label>
                                                                            </div>
                                                                            <div class="form-check me-3 mb-3">
                                                                                <input class="form-check-input cabin-class-radio" type="radio" value="premium_economy" name="cabin_class_radio" id="premium-economy">
                                                                                <label class="form-check-label" for="premium-economy">
                                                                                    Premium Economy
                                                                                </label>
                                                                            </div>
                                                                            <div class="form-check me-3 mb-3">
                                                                                <input class="form-check-input cabin-class-radio" type="radio" value="business" name="cabin_class_radio" id="business">
                                                                                <label class="form-check-label" for="business">
                                                                                    Business
                                                                                </label>
                                                                            </div>
                                                                            <div class="form-check mb-3">
                                                                                <input class="form-check-input cabin-class-radio" type="radio" value="first" name="cabin_class_radio" id="first-class">
                                                                                <label class="form-check-label" for="first-class">
                                                                                    First Class
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="d-flex justify-content-end">
                                                                        <a href="#" class="btn btn-light btn-sm me-2">Cancel</a>
                                                                        <button type="button" class="btn btn-primary btn-sm apply-travelers">Apply</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary search-btn rounded">Search</button>
                                                    </div>
                                                </div>
                                                <div class="multi-trip">
                                                    <div class="multi-legs">
                                                        @for ($leg = 1; $leg <= 2; $leg++)
                                                        <div class="multi-leg" data-leg="{{ $leg }}">
                                                            <h6 class="leg-title fs-14 mb-1">Flight {{ $leg }}</h6>
                                                            <div class="d-lg-flex">
                                                                <div class="d-flex  form-info">
                                                                    <div class="form-item dropdown">
                                                                        <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                            <label class="form-label fs-14 text-default mb-1">From</label>
                                                                            <input type="text" class="form-control" name="multi_origin_display[]" placeholder="Select Origin" readonly>
                                                                            <p class="fs-12 mb-0 multi-origin-airport">Airport</p>
                                                                            <input type="hidden" name="multi_origin[]" class="multi-origin-value">
                                                                        </div>
                                                                        <div class="dropdown-menu dropdown-md p-0">
                                                                            <div class="input-search p-3 border-bottom">
                                                                                <div class="input-group">
                                                                                    <input type="text" class="form-control multi-origin-search" placeholder="Search Location">
                                                                                    <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                                                                </div>
                                                                            </div>
                                                                            <ul class="multi-origin-list">
                                                                                @foreach($popularAirports as $airport)
                                                                                <li class="border-bottom">
                                                                                    <a class="dropdown-item airport-option" href="#" data-iata="{{ $airport->iata }}" data-city="{{ $airport->city }}" data-country="{{ $airport->country }}">
                                                                                        <h6 class="fs-16 fw-medium">{{ $airport->city }} ({{ $airport->iata }})</h6>
                                                                                        <p>{{ $airport->name ?? $airport->country }}</p>
                                                                                    </a>
                                                                                </li>
                                                                                @endforeach
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                    <div class="form-item dropdown ps-2 ps-sm-3">
                                                                        <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                            <label class="form-label fs-14 text-default mb-1">To</label>
                                                                            <input type="text" class="form-control" name="multi_destination_display[]" placeholder="Select Destination" readonly>
                                                                            <p class="fs-12 mb-0 multi-destination-airport">Airport</p>
                                                                            <input type="hidden" name="multi_destination[]" class="multi-destination-value">
                                                                        </div>
                                                                        <div class="dropdown-menu dropdown-md p-0">
                                                                            <div class="input-search p-3 border-bottom">
                                                                                <div class="input-group">
                                                                                    <input type="text" class="form-control multi-destination-search" placeholder="Search Location">
                                                                                    <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                                                                </div>
                                                                            </div>
                                                                            <ul class="multi-destination-list">
                                                                                @foreach($popularAirports as $airport)
                                                                                <li class="border-bottom">
                                                                                    <a class="dropdown-item airport-option" href="#" data-iata="{{ $airport->iata }}" data-city="{{ $airport->city }}" data-country="{{ $airport->country }}">
                                                                                        <h6 class="fs-16 fw-medium">{{ $airport->city }} ({{ $airport->iata }})</h6>
                                                                                        <p>{{ $airport->name ?? $airport->country }}</p>
                                                                                    </a>
                                                                                </li>
                                                                                @endforeach
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                    <div class="form-item">
                                                                        <label class="form-label fs-14 text-default mb-1">Departure</label>
                                                                        <input type="text" class="form-control datetimepicker multi-departure-date" placeholder="Select Date" name="multi_departure_date[]">
                                                                        <p class="fs-12 mb-0 multi-departure-day">Select date</p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endfor
                                                    </div>
                                                    <button type="submit" class="btn btn-primary search-btn rounded mt-2">Search</button>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="Hotels">
                                            <form action="{{ route('hotel-grid') }}" method="GET">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                                                    <h6 class="fw-medium fs-16 mb-2">Book Hotel - Villas, Apartments & more.</h6>
                                                </div>
                                                <div class="d-lg-flex">
                                                    <div class="d-flex  form-info">
                                                        <div class="form-item dropdown">
                                                            <label class="form-label fs-14 text-default mb-1">Destination</label>
                                                            <input type="text" id="city-display" name="destination" class="form-control dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" placeholder="Start typing (e.g. New York)..." autocomplete="off">
                                                            <input type="hidden" name="destination_iata" id="city-code-real">
                                                            <div id="suggestions" class="dropdown-menu w-100" style="max-height: 200px; overflow-y: auto;"></div>
                                                            <p class="fs-12 mb-0">e.g., New York, Paris, Tokyo</p>
                                                        </div>
                                                        <div class="form-item">
                                                            <label class="form-label fs-14 text-default mb-1">Check In</label>
                                                            <input type="text" class="form-control datetimepicker" name="checkin" placeholder="Select check-in date" required>
                                                            <p class="fs-12 mb-0">Date</p>
                                                        </div>
                <div class="form-item">
                    <label class="form-label fs-14 text-default mb-1">Check Out</label>
                    <input type="text" class="form-control datetimepicker" name="checkout" value="{{ old('checkout', '') }}" placeholder="Select check-out date" required>
                    <p class="fs-12 mb-0">{{ old('checkout', 'Date') }}</p>
                </div>
                                                        <div class="form-item dropdown">
                                                            <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                <label class="form-label fs-14 text-default mb-1">Guests</label>
                                                                <h5><span class="hotel-total-persons">1</span> <span class="fw-normal fs-14">Persons</span></h5>
                                                                <p class="fs-12 mb-0"><span class="hotel-guests-summary">1 Adult, 1 Room</span></p>
                                                            </div>
                                                            <div class="dropdown-menu dropdown-menu-end dropdown-xl">
                                                                <h5 class="mb-3">Select Travelers &  Class</h5>
                                                                <div class="mb-3 border br-10 info-item pb-1">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="mb-3 d-flex align-items-center justify-content-between">
                                                                                <label class="form-label text-gray-9 mb-2">Rooms</label>
                                                                                <div class="custom-increment">
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-btn float-start">
                                                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number"  data-type="minus" data-field="rooms">
                                                                                            <span><i class="isax isax-minus"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                        <input type="text" name="rooms" class=" input-number" value="01">
                                                                                        <span class="input-group-btn float-end">
                                                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="rooms">
                                                                                                <span><i class="isax isax-add"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <div class="mb-3 d-flex align-items-center justify-content-between">
                                                                                <label class="form-label text-gray-9 mb-2">Adults</label>
                                                                                <div class="custom-increment">
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-btn float-start">
                                                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number"  data-type="minus" data-field="adults">
                                                                                            <span><i class="isax isax-minus"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                        <input type="text" name="adults" class=" input-number" value="01">
                                                                                        <span class="input-group-btn float-end">
                                                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="adults">
                                                                                                <span><i class="isax isax-add"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <div class="mb-3 d-flex align-items-center justify-content-between">
                                                                                <label class="form-label text-gray-9 mb-2">Children <span class="text-default fw-normal">( 2-12 Yrs )</span></label>
                                                                                <div class="custom-increment">
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-btn float-start">
                                                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number"  data-type="minus" data-field="children">
                                                                                            <span><i class="isax isax-minus"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                        <input type="text" name="children" class=" input-number" value="01">
                                                                                        <span class="input-group-btn float-end">
                                                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="children">
                                                                                                <span><i class="isax isax-add"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12">
                                                                            <div class="mb-3 d-flex align-items-center justify-content-between">
                                                                                <label class="form-label text-gray-9 mb-2">Infants <span class="text-default fw-normal">( 0-12 Yrs )</span></label>
                                                                                <div class="custom-increment">
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-btn float-start">
                                                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number"  data-type="minus" data-field="infants">
                                                                                            <span><i class="isax isax-minus"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                        <input type="text" name="infants" class=" input-number" value="01">
                                                                                        <span class="input-group-btn float-end">
                                                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="infants">
                                                                                                <span><i class="isax isax-add"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 border br-10 info-item pb-1">
                                                                    <h6 class="fs-16 fw-medium mb-2">Travellers</h6>
                                                                    <div class="d-flex align-items-center flex-wrap">
                                                                        <div class="form-check me-3 mb-3">
                                                                            <input class="form-check-input" type="radio" name="room" id="room1" checked>
                                                                            <label class="form-check-label" for="room1">
                                                                                Single
                                                                            </label>
                                                                        </div>
                                                                        <div class="form-check me-3 mb-3">
                                                                            <input class="form-check-input" type="radio" name="room" id="room2">
                                                                            <label class="form-check-label" for="room2">
                                                                                Double
                                                                            </label>
                                                                        </div>
                                                                        <div class="form-check me-3 mb-3">
                                                                            <input class="form-check-input" type="radio" name="room" id="room3">
                                                                            <label class="form-check-label" for="room3">
                                                                                Delux
                                                                            </label>
                                                                        </div>
                                                                        <div class="form-check mb-3">
                                                                            <input class="form-check-input" type="radio" name="room" id="room4">
                                                                            <label class="form-check-label" for="room4">
                                                                                Suite
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 border br-10 info-item pb-1">
                                                                    <h6 class="fs-16 fw-medium mb-2">Property Type</h6>
                                                                    <div class="d-flex align-items-center flex-wrap">
                                                                        <div class="form-check me-3 mb-3">
                                                                            <input class="form-check-input" type="radio" name="property" id="property1" checked>
                                                                            <label class="form-check-label" for="property1">
                                                                                Villa
                                                                            </label>
                                                                        </div>
                                                                        <div class="form-check me-3 mb-3">
                                                                            <input class="form-check-input" type="radio" name="property" id="property2">
                                                                            <label class="form-check-label" for="property2">
                                                                                Condo
                                                                            </label>
                                                                        </div>
                                                                        <div class="form-check me-3 mb-3">
                                                                            <input class="form-check-input" type="radio" name="property" id="property3">
                                                                            <label class="form-check-label" for="property3">
                                                                                Cabin
                                                                            </label>
                                                                        </div>
                                                                        <div class="form-check mb-3">
                                                                            <input class="form-check-input" type="radio" name="property" id="property4">
                                                                            <label class="form-check-label" for="property4">
                                                                                Apartments
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex justify-content-end">
                                                                    <a href="#" class="btn btn-light btn-sm me-2">Cancel</a>
                                                                    <button type="button" class="btn btn-primary btn-sm hotel-guests-apply">Apply</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-item dropdown">
                                                            <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                <label class="form-label fs-14 text-default mb-1">Price per Night</label>
                                                                <input type="text" class="form-control hotel-price-display" value="Any Price" readonly>
                                                                <p class="fs-12 mb-0 hotel-price-offers">Select price range</p>
                                                            </div>
                                                            <div class="dropdown-menu dropdown-md p-3">
                                                                <div class="mb-3">
                                                                    <label class="form-label fs-12 text-default mb-2">Min Price ($)</label>
                                                                    <input type="number" class="form-control hotel-min-price" name="min_price" placeholder="0" min="0">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label fs-12 text-default mb-2">Max Price ($)</label>
                                                                    <input type="number" class="form-control hotel-max-price" name="max_price" placeholder="50000" min="0">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <h6 class="fs-12 fw-medium mb-2">Quick Select:</h6>
                                                                    <div class="d-flex flex-wrap gap-2">
                                                                        <a href="#" class="hotel-price-preset btn btn-sm btn-outline-primary" data-min="500" data-max="2000">
                                                                            <span class="fs-11">$500 - $2K</span>
                                                                        </a>
                                                                        <a href="#" class="hotel-price-preset btn btn-sm btn-outline-primary" data-min="2000" data-max="5000">
                                                                            <span class="fs-11">$2K - $5K</span>
                                                                        </a>
                                                                        <a href="#" class="hotel-price-preset btn btn-sm btn-outline-primary" data-min="5000" data-max="8000">
                                                                            <span class="fs-11">$5K - $8K</span>
                                                                        </a>
                                                                        <a href="#" class="hotel-price-preset btn btn-sm btn-outline-primary" data-min="8000" data-max="15000">
                                                                            <span class="fs-11">$8K - $15K</span>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="text-center pt-2 border-top">
                                                                    <small class="text-muted">Prices are per night</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary search-btn rounded">Search</button>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="Cars">
                                            <form action="{{ route('car-grid') }}" method="GET">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                                                    <div class="d-flex align-items-center flex-wrap">
                                                        <div class="form-check d-flex align-items-center me-3 mb-2">
                                                            <input class="form-check-input mt-0 car-drop-type" type="radio" name="drop_type" id="same-drop" value="same" checked>
                                                            <label class="form-check-label fs-14 ms-2" for="same-drop">
                                                                Same drop-off
                                                            </label>
                                                        </div>
                                                        <div class="form-check d-flex align-items-center me-3 mb-2">
                                                            <input class="form-check-input mt-0 car-drop-type" type="radio" name="drop_type" id="different-drop" value="different">
                                                            <label class="form-check-label fs-14 ms-2" for="different-drop">
                                                                Different drop-off
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <h6 class="fw-medium fs-16 mb-2">Find the perfect car rental for your journey</h6>
                                                </div>
                                                <div class="d-lg-flex">
                                                    <div class="d-flex form-info">
                                                        <!-- Pickup Location -->
                                                        <div class="form-item dropdown">
                                                            <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                <label class="form-label fs-14 text-default mb-1">Pickup Location</label>
                                                                <input type="text" class="form-control car-pickup-location-search" name="location" placeholder="Enter pickup location" required>
                                                                <input type="hidden" name="pickup_location_id" class="car-pickup-location-id">
                                                                <p class="fs-12 mb-0 car-pickup-location-info">e.g., Nairobi, New York</p>
                                                            </div>
                                                            <div class="dropdown-menu dropdown-md p-0">
                                                                <div class="input-search p-3 border-bottom">
                                                                    <div class="input-group">
                                                                        <input type="text" class="form-control car-location-search-input" placeholder="Search for pickup location">
                                                                        <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                                                    </div>
                                                                </div>
                                                                <ul class="car-location-list">
                                                                    <!-- Auto-suggested locations will be populated here -->
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="form-item">
                                                            <label class="form-label fs-14 text-default mb-1">Pickup Date</label>
                                                            <input type="text" class="form-control datetimepicker" name="pickup_date" placeholder="Select date" required>
                                                            <p class="fs-12 mb-0">Date</p>
                                                        </div>
                                                        <div class="form-item">
                                                            <label class="form-label fs-14 text-default mb-1">Dropoff Date</label>
                                                            <input type="text" class="form-control datetimepicker" name="dropoff_date" placeholder="Select date" required>
                                                            <p class="fs-12 mb-0">Date</p>
                                                        </div>
                                                        <div class="form-item">
                                                            <label class="form-label fs-14 text-default mb-1">Driver Age</label>
                                                            <input type="number" class="form-control" name="driver_age" value="25" min="18" max="99">
                                                            <p class="fs-12 mb-0">18-99 years</p>
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary search-btn rounded">Search Cars</button>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="Cruise">                                          
                                            <form action="{{ route('cruise-grid') }}" method="GET">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                                                    <h6 class="fw-medium fs-16 mb-2">Search For Cruise</h6>
                                                </div>
                                                <div class="d-lg-flex">
                                                    <div class="d-flex  form-info">
                                                        <div class="form-item">
                                                            <label class="form-label fs-14 text-default mb-1">Destination</label>
                                                            <input type="text" class="form-control" name="destination" placeholder="Enter destination or port" required>
                                                            <p class="fs-12 mb-0">e.g., Miami, Barcelona</p>
                                                        </div>
                                                        <div class="form-item">
                                                            <label class="form-label fs-14 text-default mb-1">Start Date</label>
                                                            <input type="text" class="form-control datetimepicker" name="start_date" placeholder="Select start date" required>
                                                            <p class="fs-12 mb-0">Date</p>
                                                        </div>
                                                        <div class="form-item">
                                                            <label class="form-label fs-14 text-default mb-1">End Date</label>
                                                            <input type="text" class="form-control datetimepicker" name="end_date" placeholder="Select end date" required>
                                                            <p class="fs-12 mb-0">Date</p>
                                                        </div>
                                                        <div class="form-item dropdown">
                                                            <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                <label class="form-label fs-14 text-default mb-1">Travellers & Cabin </label>
                                                                <h5>4 <span class="fw-normal fs-14">Persons</span></h5>
                                                                <p class="fs-12 mb-0">4 Adult, 2 Rooms</p>
                                                            </div>
                                                            <div class="dropdown-menu dropdown-menu-end dropdown-xl">
                                                                <h5 class="mb-3">Select Travelers &  Class</h5>
                                                                <div class="mb-3 border br-10 info-item pb-1">
                                                                    <h6 class="fs-16 fw-medium mb-2">Travellers</h6>
                                                                    <div class="row">
                                                                        <div class="col-md-4">
                                                                            <div class="mb-3">
                                                                                <label class="form-label text-gray-9 mb-2">Adults <span class="text-default fw-normal">( 12+ Yrs )</span></label>
                                                                                <div class="custom-increment">
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-btn float-start">
                                                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number"  data-type="minus" data-field="">
                                                                                            <span><i class="isax isax-minus"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                        <input type="text" name="quantity" class=" input-number" value="01">
                                                                                        <span class="input-group-btn float-end">
                                                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="">
                                                                                                <span><i class="isax isax-add"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="mb-3">
                                                                                <label class="form-label text-gray-9 mb-2">Childrens <span class="text-default fw-normal">( 2-12 Yrs )</span></label>
                                                                                <div class="custom-increment">
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-btn float-start">
                                                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number"  data-type="minus" data-field="">
                                                                                            <span><i class="isax isax-minus"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                        <input type="text" name="quantity" class=" input-number" value="01">
                                                                                        <span class="input-group-btn float-end">
                                                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="">
                                                                                                <span><i class="isax isax-add"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="mb-3">
                                                                                <label class="form-label text-gray-9 mb-2">Infants <span class="text-default fw-normal">( 0-12 Yrs )</span></label>
                                                                                <div class="custom-increment">
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-btn float-start">
                                                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number"  data-type="minus" data-field="">
                                                                                            <span><i class="isax isax-minus"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                        <input type="text" name="quantity" class=" input-number" value="01">
                                                                                        <span class="input-group-btn float-end">
                                                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="">
                                                                                                <span><i class="isax isax-add"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 border br-10 info-item pb-1">
                                                                    <h6 class="fs-16 fw-medium mb-2">Select Cabin</h6>
                                                                    <div class="d-flex align-items-center flex-wrap">
                                                                        <div class="form-check me-3 mb-3">
                                                                            <input class="form-check-input" type="radio" name="cabin" id="cabin1" checked>
                                                                            <label class="form-check-label" for="cabin1">
                                                                                Solo cabins
                                                                            </label>
                                                                        </div>
                                                                        <div class="form-check me-3 mb-3">
                                                                            <input class="form-check-input" type="radio" name="cabin" id="cabin2">
                                                                            <label class="form-check-label" for="cabin2">
                                                                                Balcony
                                                                            </label>
                                                                        </div>
                                                                        <div class="form-check me-3 mb-3">
                                                                            <input class="form-check-input" type="radio" value="Business" name="cabin" id="cabin3">
                                                                            <label class="form-check-label" for="cabin3">
                                                                                Oceanview
                                                                            </label>
                                                                        </div>
                                                                        <div class="form-check mb-3">
                                                                            <input class="form-check-input" type="radio" name="cabin" id="cabin4">
                                                                            <label class="form-check-label" for="cabin4">
                                                                                Balcony rooms
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex justify-content-end">
                                                                    <a href="#" class="btn btn-light btn-sm me-2">Cancel</a>
                                                                    <button type="submit" class="btn btn-primary btn-sm">Apply</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary search-btn rounded">Search</button>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="Tour">                                          
                                            <form action="{{ route('tour-grid') }}" method="GET">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                                                    <h6 class="fw-medium fs-16 mb-2">Search holiday packages & trips</h6>
                                                </div>
                                                <div class="d-lg-flex">
                                                    <div class="d-flex  form-info">
                                                        <div class="form-item dropdown">
                                                            <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                <label class="form-label fs-14 text-default mb-1">Where would like to go?</label>
                                                                <input type="text" class="form-control tour-destination-search" name="destination" placeholder="Enter destination or attraction" required>
                                                                <p class="fs-12 mb-0 tour-destination-info">e.g., Rome, Kyoto</p>
                                                            </div>
                                                            <div class="dropdown-menu dropdown-md p-0">
                                                                <div class="input-search p-3 border-bottom">
                                                                    <div class="input-group">
                                                                        <input type="text" class="form-control tour-location-search-input" placeholder="Search for tour destination">
                                                                        <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                                                    </div>
                                                                </div>
                                                                <ul class="tour-destination-list">
                                                                    <!-- Auto-suggested destinations will be populated here -->
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="form-item">
                                                            <label class="form-label fs-14 text-default mb-1">Start Date</label>
                                                            <input type="text" class="form-control datetimepicker" name="start_date" placeholder="Select start date" required>
                                                            <p class="fs-12 mb-0">Date</p>
                                                        </div>
                                                        <div class="form-item">
                                                            <label class="form-label fs-14 text-default mb-1">End Date</label>
                                                            <input type="text" class="form-control datetimepicker" name="end_date" placeholder="Select end date" required>
                                                            <p class="fs-12 mb-0">Date</p>
                                                        </div>
                                                        <!-- removed hardcoded Check Out field -->
                                                        <div class="form-item dropdown">
                                                            <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                <label class="form-label fs-14 text-default mb-1">Travellers</label>
                                                                <h5><span class="tour-total-persons">2</span> <span class="fw-normal fs-14">Persons</span></h5>
                                                                <p class="fs-12 mb-0"><span class="tour-traveller-summary">2 Adults</span></p>
                                                            </div>
                                                            <div class="dropdown-menu dropdown-menu-end dropdown-xl">
                                                                <h5 class="mb-3">Select Travelers</h5>
                                                                <div class="mb-3 border br-10 info-item pb-1">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="mb-3 d-flex align-items-center justify-content-between">
                                                                                <label class="form-label text-gray-9 mb-2">Adults <span class="text-default fw-normal">( 12+ Yrs )</span></label>
                                                                                <div class="custom-increment">
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-btn float-start">
                                                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="tour_adults">
                                                                                            <span><i class="isax isax-minus"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                        <input type="text" name="tour_adults" class="input-number tour-adults-count" value="2" min="1" max="9">
                                                                                        <span class="input-group-btn float-end">
                                                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="tour_adults">
                                                                                                <span><i class="isax isax-add"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="mb-3 d-flex align-items-center justify-content-between">
                                                                                <label class="form-label text-gray-9 mb-2">Childrens <span class="text-default fw-normal">( 2-12 Yrs )</span></label>
                                                                                <div class="custom-increment">
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-btn float-start">
                                                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="tour_children">
                                                                                            <span><i class="isax isax-minus"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                        <input type="text" name="tour_children" class="input-number tour-children-count" value="0" min="0" max="9">
                                                                                        <span class="input-group-btn float-end">
                                                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="tour_children">
                                                                                                <span><i class="isax isax-add"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="mb-3 d-flex align-items-center justify-content-between">
                                                                                <label class="form-label text-gray-9 mb-2">Infants <span class="text-default fw-normal">( 0-2 Yrs )</span></label>
                                                                                <div class="custom-increment">
                                                                                    <div class="input-group">
                                                                                        <span class="input-group-btn float-start">
                                                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="tour_infants">
                                                                                            <span><i class="isax isax-minus"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                        <input type="text" name="tour_infants" class="input-number tour-infants-count" value="0" min="0" max="9">
                                                                                        <span class="input-group-btn float-end">
                                                                                            <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="tour_infants">
                                                                                                <span><i class="isax isax-add"></i></span>
                                                                                        </button>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="d-flex justify-content-end">
                                                                    <a href="#" class="btn btn-light btn-sm me-2 tour-travellers-cancel">Cancel</a>
                                                                    <button type="button" class="btn btn-primary btn-sm tour-travellers-apply">Apply</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary search-btn rounded">Search</button>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="Bus">
                                            <form action="{{ route('bus-list') }}" method="GET">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                                                    <div class="d-flex align-items-center">
                                                        <div class="form-check d-flex align-items-center me-3 mb-2">
                                                            <input class="form-check-input mt-0" type="radio" name="tripType" id="oneways" value="oneway" checked>
                                                            <label class="form-check-label fs-14 ms-2" for="oneways">Oneway</label>
                                                        </div>

                                                        <div class="form-check d-flex align-items-center me-3 mb-2">
                                                            <input class="form-check-input mt-0" type="radio" name="tripType" id="roundedtrip" value="roundtrip">
                                                            <label class="form-check-label fs-14 ms-2" for="roundedtrip">Round Trip</label>
                                                        </div>
                                                    </div>
                                                    <h6 class="fw-medium fs-16 mb-2">Low cost Buses in One simple search</h6>
                                                </div>
                                                <div class="normal-trip">
                                                    <div class="d-lg-flex">
                                                        <div class="d-flex  form-info">
                                                                <div class="form-item">
                                                                    <label class="form-label fs-14 text-default mb-1">From</label>
                                                                    <input type="text" class="form-control" name="from" placeholder="Enter origin city or station" required>
                                                                    <p class="fs-12 mb-0">e.g., Nairobi, New York</p>
                                                                </div>
                                                            <div class="form-item ps-2 ps-sm-3">
                                                                <label class="form-label fs-14 text-default mb-1">To</label>
                                                                <input type="text" class="form-control" name="to" placeholder="Enter destination city or station" required>
                                                                <p class="fs-12 mb-0">e.g., Mombasa, Mombasa Bus Station</p>
                                                            </div>
                                                            <div class="form-item">
                                                                <label class="form-label fs-14 text-default mb-1">Departure</label>
                                                                <input type="text" class="form-control datetimepicker departure-date" name="departure_date" placeholder="Select departure date" required>
                                                                <p class="fs-12 mb-0 departure-day">Date</p>
                                                            </div>
                                                            <div class="form-item round-drip">
                                                                <label class="form-label fs-14 text-default mb-1">Return</label>
                                                                <input type="text" class="form-control datetimepicker return-date" name="return_date" placeholder="Select return date (optional)">
                                                                <p class="fs-12 mb-0 return-day">Date</p>
                                                            </div>
                                                            <div class="form-item dropdown">
                                                                <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                    <label class="form-label fs-14 text-default mb-1">Travellers</label>
                                                                    <h5>4 <span class="fw-normal fs-14">Persons</span></h5>
                                                                    <p class="fs-12 mb-0">2 Adult, 2 children</p>
                                                                </div>
                                                                <div class="dropdown-menu dropdown-menu-end dropdown-xl">
                                                                    <h5 class="mb-3">Select Travelers &  Class</h5>
                                                                    <div class="mb-3 border br-10 info-item pb-1">
                                                                        <h6 class="fs-16 fw-medium mb-2">Travellers</h6>
                                                                        <div class="row">
                                                                            <div class="col-md-4">
                                                                                <div class="mb-3">
                                                                                    <label class="form-label text-gray-9 mb-2">Adults <span class="text-default fw-normal">( 12+ Yrs )</span></label>
                                                                                    <div class="custom-increment">
                                                                                        <div class="input-group">
                                                                                            <span class="input-group-btn float-start">
                                                                                                <button type="button" class="quantity-left-minus btn btn-light btn-number"  data-type="minus" data-field="">
                                                                                                <span><i class="isax isax-minus"></i></span>
                                                                                                </button>
                                                                                            </span>
                                                                                            <input type="text" name="quantity" class=" input-number" value="01">
                                                                                            <span class="input-group-btn float-end">
                                                                                                <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="">
                                                                                                    <span><i class="isax isax-add"></i></span>
                                                                                                </button>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <div class="mb-3">
                                                                                    <label class="form-label text-gray-9 mb-2">Childrens <span class="text-default fw-normal">( 2-12 Yrs )</span></label>
                                                                                    <div class="custom-increment">
                                                                                        <div class="input-group">
                                                                                            <span class="input-group-btn float-start">
                                                                                                <button type="button" class="quantity-left-minus btn btn-light btn-number"  data-type="minus" data-field="">
                                                                                                    <span><i class="isax isax-minus"></i></span>
                                                                                                </button>
                                                                                            </span>
                                                                                            <input type="text" name="quantity" class=" input-number" value="01">
                                                                                            <span class="input-group-btn float-end">
                                                                                                <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="">
                                                                                                    <span><i class="isax isax-add"></i></span>
                                                                                                </button>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <div class="mb-3">
                                                                                    <label class="form-label text-gray-9 mb-2">Infants<span class="text-default fw-normal">( 0-12 Yrs )</span></label>
                                                                                    <div class="custom-increment">
                                                                                        <div class="input-group">
                                                                                            <span class="input-group-btn float-start">
                                                                                                <button type="button" class="quantity-left-minus btn btn-light btn-number"  data-type="minus" data-field="">
                                                                                                <span><i class="isax isax-minus"></i></span>
                                                                                                </button>
                                                                                            </span>
                                                                                            <input type="text" name="quantity" class=" input-number" value="01">
                                                                                            <span class="input-group-btn float-end">
                                                                                                <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="">
                                                                                                    <span><i class="isax isax-add"></i></span>
                                                                                                </button>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mb-3 border br-10 info-item pb-1">
                                                                        <h6 class="fs-16 fw-medium mb-2">Travellers</h6>
                                                                        <div class="d-flex align-items-center flex-wrap">
                                                                            <div class="form-check me-3 mb-3">
                                                                                <input class="form-check-input" type="radio" value="Economy" name="cabin-class" id="economys" checked>
                                                                                <label class="form-check-label" for="economys">
                                                                                    Seater
                                                                                </label>
                                                                            </div>
                                                                            <div class="form-check me-3 mb-3">
                                                                                <input class="form-check-input" type="radio" value="Economy" name="cabin-class" id="premium-economys">
                                                                                <label class="form-check-label" for="premium-economys">
                                                                                    Sleeper
                                                                                </label>
                                                                            </div>
                                                                            <div class="form-check me-3 mb-3">
                                                                                <input class="form-check-input" type="radio" value="Business" name="cabin-class" id="businesses">
                                                                                <label class="form-check-label" for="businesses">
                                                                                    AC Sleeper
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="d-flex justify-content-end">
                                                                        <a href="#" class="btn btn-light btn-sm me-2">Cancel</a>
                                                                        <button type="submit" class="btn btn-primary btn-sm">Apply</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary search-btn rounded">Search</button>
                                                    </div>
                                                </div>
                                                <div class="multi-trip">
                                                    <div class="d-lg-flex">
                                                        <div class="d-flex  form-info">
                                                            <div class="form-item dropdown">
                                                                <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                    <label class="form-label fs-14 text-default mb-1">From</label>
                                                                    <input type="text" class="form-control" name="multi_origin_display_2" placeholder="Select Origin" readonly>
                                                                    <p class="fs-12 mb-0 multi-origin-airport-2">Airport</p>
                                                                    <input type="hidden" name="multi_origin_2" class="multi-origin-value-2">
                                                                </div>
                                                                <div class="dropdown-menu dropdown-md p-0">
                                                                    <div class="input-search p-3 border-bottom">
                                                                        <div class="input-group">
                                                                            <input type="text" class="form-control multi-origin-search-2" placeholder="Search Location">
                                                                            <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                                                        </div>
                                                                    </div>
                                                                    <ul class="multi-origin-list-2">
                                                                        @foreach($popularAirports as $airport)
                                                                        <li class="border-bottom">
                                                                            <a class="dropdown-item airport-option" href="#" data-iata="{{ $airport->iata }}" data-city="{{ $airport->city }}" data-country="{{ $airport->country }}">
                                                                                <h6 class="fs-16 fw-medium">{{ $airport->city }} ({{ $airport->iata }})</h6>
                                                                                <p>{{ $airport->name ?? $airport->country }}</p>
                                                                            </a>
                                                                        </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="form-item dropdown ps-2 ps-sm-3">
                                                                <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                                    <label class="form-label fs-14 text-default mb-1">To</label>
                                                                    <input type="text" class="form-control" name="multi_destination_display_2" placeholder="Select Destination" readonly>
                                                                    <p class="fs-12 mb-0 multi-destination-airport-2">Airport</p>
                                                                    <span class="way-icon badge badge-primary rounded-pill translate-middle">
                                                                        <i class="fa-solid fa-arrow-right-arrow-left"></i>
                                                                    </span>
                                                                    <input type="hidden" name="multi_destination_2" class="multi-destination-value-2">
                                                                </div>
                                                                <div class="dropdown-menu dropdown-md p-0">
                                                                    <div class="input-search p-3 border-bottom">
                                                                        <div class="input-group">
                                                                            <input type="text" class="form-control multi-destination-search-2" placeholder="Search Location">
                                                                            <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                                                        </div>
                                                                    </div>
                                                                    <ul class="multi-destination-list-2">
                                                                        @foreach($popularAirports as $airport)
                                                                        <li class="border-bottom">
                                                                            <a class="dropdown-item airport-option" href="#" data-iata="{{ $airport->iata }}" data-city="{{ $airport->city }}" data-country="{{ $airport->country }}">
                                                                                <h6 class="fs-16 fw-medium">{{ $airport->city }} ({{ $airport->iata }})</h6>
                                                                                <p>{{ $airport->name ?? $airport->country }}</p>
                                                                            </a>
                                                                        </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="form-item">
                                                                <label class="form-label fs-14 text-default mb-1">Departure</label>
                                                                <input type="text" class="form-control datetimepicker multi-departure-date-2" placeholder="Select Date" name="multi_departure_date_2">
                                                                <p class="fs-12 mb-0 multi-departure-day-2">Select date</p>
                                                            </div>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary search-btn rounded">Search</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Hero Section -->
    <!-- Destination Section -->
    <section class="section destination-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-10 text-center wow fadeInUp" data-wow-delay="0.2s">
                    <div class="section-header text-center">
                        <h2 class="mb-2">{!! App\Models\SectionSetting::getValue('index', 'destinations', 'title', 'Search by  <span class="text-primary  text-decoration-underline">Destinations</span> Around the World') !!}</h2>
                        <p class="sub-title">{!! App\Models\SectionSetting::getValue('index', 'destinations', 'description', 'Miles Montego Marketplace is a platform designed to connect fans with exclusive experiences related to a specific tour') !!}</p>
                    </div>
                </div>
            </div>
            <div class="owl-carousel destination-slider nav-center">
                @if(isset($featuredDestinations) && !empty($featuredDestinations))
                    @foreach($featuredDestinations as $index => $destination)
                        <!-- Destination Item-->
                        <div class="destination-item mb-4 wow fadeInUp" data-wow-delay="0.{{ $index + 2 }}s">
                @if(isset($destination['image']) && !empty($destination['image']) && strpos($destination['image'], 'http') === 0)
                    <!-- External image URL (Unsplash) -->
                    <img src="{{ $destination['image'] }}" alt="{{ $destination['name'] ?? 'Destination' }}" class="destination-main-img">
                @elseif(isset($destination['image']) && !empty($destination['image']))
                    <!-- Local image file -->
                    <img src="{{URL::asset('build/img/destination/' . $destination['image'])}}" alt="{{ $destination['name'] ?? 'Destination' }}" class="destination-main-img">
                @else
                    <!-- Fallback image -->
                    <img src="{{URL::asset('build/img/destination/destination-01.jpg')}}" alt="{{ $destination['name'] ?? 'Destination' }}" class="destination-main-img">
                @endif
                            <div class="destination-info text-center">
                                <div class="destination-content">
                                    <h5 class="mb-1 text-white">{{ $destination['name'] ?? 'Destination' }}</h5>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <div class="rating d-flex align-items-center me-2">
                                            @php
                                                $rating = $destination['rating'] ?? 4.5;
                                                $fullStars = floor($rating);
                                                $hasHalfStar = ($rating - $fullStars) >= 0.5;
                                            @endphp
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $fullStars)
                                                    <i class="fa-solid fa-star filled me-1"></i>
                                                @elseif($i == $fullStars + 1 && $hasHalfStar)
                                                    <i class="fa-solid fa-star-half-stroke filled me-1"></i>
                                                @else
                                                    <i class="fa-solid fa-star me-1"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <p class="fs-14 text-white">{{ number_format($destination['reviews'] ?? 0) }} Reviews</p>
                                    </div>
                                </div>
                                <div class="destination-overlay bg-white mt-2">
                                    <div class="d-flex">
                                        @if(isset($destination['activityCount']) && $destination['activityCount'] > 0)
                                            <!-- Show tour/activity count for Viator destinations -->
                                            <div class="col text-center">
                                                <div class="count-info">
                                                    <span class="d-block mb-1 text-success">
                                                        <i class="isax isax-camera"></i>
                                                    </span>
                                                    <h6 class="fs-13 fw-medium">{{ number_format($destination['activityCount']) }} Tours</h6>
                                                </div>
                                            </div>
                                        @else
                                            <!-- Show services for database destinations -->
                                            @if(isset($destination['services']) && in_array('flights', $destination['services']))
                                                <div class="col border-end">
                                                    <div class="count-info text-center">
                                                        <span class="d-block mb-1 text-indigo">
                                                            <i class="isax isax-airplane"></i>
                                                        </span>
                                                        <h6 class="fs-13 fw-medium">Flights</h6>
                                                    </div>
                                                </div>
                                            @endif
                                            @if(isset($destination['services']) && in_array('hotels', $destination['services']))
                                                <div class="col {{ isset($destination['services']) && in_array('flights', $destination['services']) ? 'border-end' : '' }}">
                                                    <div class="count-info text-center">
                                                        <span class="d-block mb-1 text-cyan">
                                                            <i class="isax isax-buildings"></i>
                                                        </span>
                                                        <h6 class="fs-13 fw-medium">Hotels</h6>
                                                    </div>
                                                </div>
                                            @endif
                                            @if(isset($destination['services']) && (in_array('cruises', $destination['services']) || in_array('tours', $destination['services'])))
                                                <div class="col">
                                                    <div class="count-info text-center">
                                                        <span class="d-block mb-1 text-success">
                                                            @if(in_array('tours', $destination['services']))
                                                                <i class="isax isax-camera"></i>
                                                            @else
                                                                <i class="isax isax-ship"></i>
                                                            @endif
                                                        </span>
                                                        <h6 class="fs-13 fw-medium">{{ in_array('tours', $destination['services']) ? 'Tours' : 'Cruises' }}</h6>
                                                    </div>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <a href="{{url('destination')}}" class="overlay-circle-link"><i class="isax isax-arrow-right-1"></i></a>
                        </div>
                        <!-- /Destination Item-->
                    @endforeach
                @else
                    <!-- Fallback static destinations if dynamic ones are not available -->
                    <!-- Destination Item-->
                    <div class="destination-item mb-4 wow fadeInUp" data-wow-delay="0.2s">
                        <img src="{{URL::asset('build/img/destination/destination-01.jpg')}}" alt="img" class="destination-main-img">
                        <div class="destination-info text-center">
                            <div class="destination-content">
                                <h5 class="mb-1 text-white">Turkey</h5>
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="rating d-flex align-items-center me-2">
                                        <i class="fa-solid fa-star filled me-1"></i>
                                        <i class="fa-solid fa-star filled me-1"></i>
                                        <i class="fa-solid fa-star filled me-1"></i>
                                        <i class="fa-solid fa-star filled me-1"></i>
                                        <i class="fa-solid fa-star filled"></i>
                                    </div>
                                    <p class="fs-14 text-white">452 Reviews</p>
                                </div>
                            </div>
                            <div class="destination-overlay bg-white mt-2">
                                <div class="d-flex">
                                    <div class="col border-end">
                                        <div class="count-info text-center">
                                            <span class="d-block mb-1 text-indigo">
                                                <i class="isax isax-airplane"></i>
                                            </span>
                                            <h6 class="fs-13 fw-medium">Flights</h6>
                                        </div>
                                    </div>
                                    <div class="col border-end">
                                        <div class="count-info text-center">
                                            <span class="d-block mb-1 text-cyan">
                                                <i class="isax isax-buildings"></i>
                                            </span>
                                            <h6 class="fs-13 fw-medium">Hotels</h6>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="count-info text-center">
                                            <span class="d-block mb-1 text-success">
                                                <i class="isax isax-ship"></i>
                                            </span>
                                            <h6 class="fs-13 fw-medium">Cruises</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="{{url('destination')}}" class="overlay-circle-link"><i class="isax isax-arrow-right-1"></i></a>
                    </div>
                    <!-- /Destination Item-->
                @endif
            </div>
            <div class="text-center view-all wow fadeInUp">
                <a href="{{url('destination')}}" class="btn btn-dark d-inline-flex align-items-center">View All Locations<i class="isax isax-arrow-right-3 ms-2"></i></a>
            </div>
        </div>
    </section>
    <!-- /Destination Section -->

    <!-- Popular Destinations Carousel Section -->
    <section class="deals-section">
        <div class="container">
            <div class="advertisement">
                <div class="ad-container">
                    <div class="ad-label">Popular Destinations</div>
                </div>
            </div>
        </div>

        <div class="deals-carousel-wrapper">
            @php
                $hasDeals = isset($deals) && count($deals) > 0;
                $dealCollection = $hasDeals
                    ? ($deals instanceof \Illuminate\Support\Collection ? $deals : collect($deals))
                    : collect($fallbackDestinations ?? []);
                
                // Shuffle the deals so different destinations get featured as big tile
                $dealCollection = $dealCollection->shuffle();
                
                // Alternating pattern: slide 1 = 5 tiles (1 wide + 4), slide 2 = 6 tiles (all normal), etc.
                // Pattern: 5, 6, 5, 6...
                $dealChunks = collect();
                $remaining = $dealCollection->values();
                $slideIndex = 0;
                
                while ($remaining->count() > 0) {
                    // Odd slides (0, 2, 4...) get 5 tiles, even slides (1, 3, 5...) get 6 tiles
                    $chunkSize = ($slideIndex % 2 === 0) ? 5 : 6;
                    $chunk = $remaining->take($chunkSize);
                    $remaining = $remaining->slice($chunkSize)->values();
                    
                    if ($chunk->count() > 0) {
                        $dealChunks->push($chunk);
                    }
                    $slideIndex++;
                }
            @endphp

            @if($dealChunks->isNotEmpty())
                <div class="smart-carousel-wrapper">
                    <div class="carousel deals-carousel">
                        <div class="greyed-area left"></div>
                        <div class="strip">
                            @foreach($dealChunks as $chunkIndex => $chunk)
                                @php
                                    // Odd slides (0, 2, 4...) have wide tile, even slides (1, 3, 5...) have all normal
                                    $hasWideTile = ($chunkIndex % 2 === 0);
                                @endphp
                                <div class="slide">
                                    @foreach($chunk as $index => $deal)
                                        @php
                                            // First tile is big only on wide-tile slides (0, 2, 4...)
                                            $isBig = ($hasWideTile && $index === 0);
                                            
                                            // Support both Eloquent models and plain arrays
                                            $destination    = is_array($deal)
                                                ? ($deal['destination'] ?? ($deal['destination_city'] ?? ''))
                                                : ($deal->destination ?? ($deal->destination_city ?? ''));
                                            $country        = is_array($deal)
                                                ? ($deal['country'] ?? '')
                                                : ($deal->country ?? '');
                                            $fromCode       = is_array($deal)
                                                ? ($deal['from_code'] ?? 'NBO')
                                                : ($deal->from_code ?? 'NBO');
                                            $fromLocation   = is_array($deal)
                                                ? ($deal['from_location'] ?? ('Nairobi (' . $fromCode . ')'))
                                                : ($deal->from_location ?? ('Nairobi (' . $fromCode . ')'));
                                            // Strip any existing 'from:' or 'From:' prefix to avoid duplication
                                            $fromLocation = preg_replace('/^from:\s*/i', '', $fromLocation);
                                            $price          = is_array($deal)
                                                ? ($deal['price'] ?? null)
                                                : ($deal->price ?? null);
                                            $currency       = is_array($deal)
                                                ? ($deal['currency'] ?? 'USD')
                                                : ($deal->currency ?? 'USD');
                                            // Use display_image accessor for Eloquent models, fallback chain for arrays
                                            $image          = is_array($deal)
                                                ? ($deal['viator_image_url'] ?? $deal['image'] ?? $deal['image_url'] ?? null)
                                                : ($deal->display_image ?? null);
                                            $url            = is_array($deal)
                                                ? ($deal['url'] ?? ($deal['search_url'] ?? null))
                                                : ($deal->url ?? ($deal->search_url ?? null));

                                            if ($image && strpos($image, 'http') !== 0) {
                                                $image = asset('storage/' . ltrim($image, '/'));
                                            }

                                            // Inline SVG placeholder: no external host to depend on,
                                            // and it can also back the onerror fallback below.
                                            $placeholder = 'data:image/svg+xml;charset=utf-8,' . rawurlencode(
                                                '<svg xmlns="http://www.w3.org/2000/svg" width="310" height="310">'
                                                . '<rect width="310" height="310" fill="#eef1f5"/>'
                                                . '<text x="155" y="160" font-family="sans-serif" font-size="18" fill="#8a94a6" text-anchor="middle">Miles Montego</text>'
                                                . '</svg>'
                                            );

                                            if (!$image) {
                                                $image = $placeholder;
                                            }

                                            if (!$url) {
                                                $id = is_array($deal) ? ($deal['id'] ?? null) : ($deal->id ?? null);
                                                if ($id) {
                                                    $url = route('deals.show', $id);
                                                }
                                            }

                                        @endphp

                                        <div class="tile {{ $isBig ? 'big-left' : '' }}">
                                            <a href="{{ $url ?? '#' }}"
                                               class="link"
                                               title="Deals from {{ $fromLocation }} to {{ $destination }}">
                                                <img src="{{ $image }}"
                                                     alt="{{ $destination ?: 'Destination' }}"
                                                     class="deal-image"
                                                     loading="lazy"
                                                     decoding="async"
                                                     onerror="this.onerror=null;this.src='{{ $placeholder }}';">
                                                <div class="cover"></div>
                                                <div class="tile-content">
                                                    @if(!empty($country))
                                                        <div class="arrival-country">{{ $country }}</div>
                                                    @endif
                                                    <div class="inner">
                                                        <div class="arrival-city">{{ $destination }}</div>

                                                        <p class="departure"><i class="ti ti-plane-departure hide-small"></i> From: {{ $fromLocation }}</p>

                                                        @if(!is_null($price))
                                                            <div class="price">
                                                                <span class="price-prefix">from</span>
                                                                <span class="price-amount">{{ number_format($price) }}</span>
                                                                <span class="currency-code">{{ $currency }}</span>
                                                            </div>
                                                        @endif

                                                        <span class="btn normal function mt-2">Check details</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                    <div style="clear: both;"></div>
                                </div>
                            @endforeach
                        </div>
                        <div class="greyed-area right"></div>
                        <div class="prev">&#10094;</div>
                        <div class="next">&#10095;</div>
                    </div>
                </div>
            @endif
        </div>

        <div class="container">
            <div class="horizontal-divider"></div>
        </div>
    </section>
    <!-- /Popular Destinations Carousel Section -->

    <!-- Popular Destinations Deals Section -->
    <!-- Using classic .carousel/.strip/.slide tile layout from style.css -->

    <!-- Place Section -->
    <section class="section place-section bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-10 text-center wow fadeInUp" data-wow-delay="0.2s">
                    <div class="section-header mb-4 text-center">
                        <h2 class="mb-2">{!! App\Models\SectionSetting::getValue('index', 'trending', 'title', 'Our <span class="text-primary  text-decoration-underline">Trending</span> Places') !!}</h2>
                        <p class="sub-title">{!! App\Models\SectionSetting::getValue('index', 'trending', 'description', 'Discover amazing deals and recommendations for Flights, Hotels, and Tours from our integrated APIs') !!}</p>
                    </div>
                </div>
            </div>
            <div class="place-nav">
                <ul class="nav justify-content-center">
                    <li>
                        <a href="#" class="nav-link active" data-bs-toggle="tab" data-bs-target="#flight-list">
							<i class="isax isax-airplane me-2"></i>Flights
						</a>
                    </li>
                    <li>
                        <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#Hotels-list">
							<i class="isax isax-buildings me-2"></i>Hotels
						</a>
                    </li>
                    <li>
                        <a href="#" class="nav-link" data-bs-toggle="tab" data-bs-target="#Tour-list">
							<i class="isax isax-camera me-2"></i>Tours
						</a>
                    </li>
                </ul>
            </div>
            <div class="tab-content">

                <!-- Hotels List -->
                <div class="tab-pane fade" id="Hotels-list">
                    <div class="owl-carousel place-slider nav-center" id="hotels-carousel">

                        @if(isset($trendingHotels) && !empty($trendingHotels))
                            @foreach($trendingHotels as $hotel)
                                @php
                                    $trendingCheckin = now()->addDays(7)->format('Y-m-d');
                                    $trendingCheckout = now()->addDays(9)->format('Y-m-d');
                                    $hotelGridUrl = route('hotel-grid', ['destination' => $hotel['city_name'] ?? explode(',', $hotel['location'])[0], 'destination_iata' => $hotel['city_code'] ?? '', 'checkin' => $trendingCheckin, 'checkout' => $trendingCheckout, 'adults' => 2, 'rooms' => 1]);
                                @endphp
                                <!-- Hotel Item-->
                                <div class="place-item mb-4 d-flex flex-column" style="height: 480px;">
                                    <div class="place-img">
                                        @php
                                            $hotelImage = isset($hotel['images']) && is_array($hotel['images']) && !empty($hotel['images'])
                                                ? (is_array($hotel['images'][0]) ? $hotel['images'][0]['url'] ?? $hotel['images'][0] : $hotel['images'][0])
                                                : (isset($hotel['image']) ? $hotel['image'] : null);
                                        @endphp
                                        @if($hotelImage && strpos($hotelImage, 'http') === 0)
                                            <a href="{{ $hotelGridUrl }}">
                                                <img src="{{ $hotelImage }}" class="img-fluid" alt="Hotel {{ $hotel['name'] }}" style="height: 200px; object-fit: cover;">
                                            </a>
                                        @else
                                            <a href="{{ $hotelGridUrl }}">
                                                <img src="{{URL::asset('build/img/hotels/hotel-0' . rand(1, 4) . '.jpg')}}" class="img-fluid" alt="Hotel" style="height: 200px; object-fit: cover;">
                                            </a>
                                        @endif
                                        <div class="fav-item">
                                            <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                            <a href="#" class="fav-icon selected">
                                                <i class="isax isax-heart5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="place-content flex-grow-1 d-flex flex-column">
                                        <div class="d-flex align-items-center mb-1">
                                            <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-2">{{ $hotel['rating'] }}</span>
                                            <p class="fs-14">({{ $hotel['reviews'] }} Reviews)</p>
                                        </div>
                                        <h5 class="mb-1 text-truncate" style="min-height: 24px;"><a href="{{ $hotelGridUrl }}">{{ $hotel['name'] }}</a></h5>
                                        <p class="d-flex align-items-center mb-2" style="min-height: 24px;"><i class="isax isax-location5 me-2"></i>{{ $hotel['location'] ?? 'Location not available' }}</p>
                                        <div class="border-top pt-2 mb-2 flex-grow-1">
                                            @if(isset($hotel['description']) && !empty($hotel['description']))
                                                <p class="fs-13 text-gray-7 mb-2">{{ Str::limit($hotel['description'], 80) }}</p>
                                            @endif
                                            @if(isset($hotel['stars']) && $hotel['stars'])
                                                <div class="d-flex align-items-center mb-2">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="isax isax-star{{ $i <= $hotel['stars'] ? '5' : '1' }} fs-12 me-1 {{ $i <= $hotel['stars'] ? 'text-warning' : 'text-gray-4' }}"></i>
                                                    @endfor
                                                    <span class="fs-12 text-gray-6 ms-1">{{ $hotel['stars'] }} Star Hotel</span>
                                                </div>
                                            @endif
                                            @if(isset($hotel['distance_from_center']))
                                                <p class="fs-12 text-gray-6 mb-1"><i class="isax isax-location5 me-1"></i>{{ $hotel['distance_from_center'] }}</p>
                                            @endif
                                            @if(isset($hotel['amenities']) && is_array($hotel['amenities']) && count($hotel['amenities']) > 0)
                                                <div class="d-flex flex-wrap">
                                                    @foreach(array_slice($hotel['amenities'], 0, 4) as $amenity)
                                                        <span class="badge badge-light badge-xs me-1 mb-1">{{ ucfirst($amenity) }}</span>
                                                    @endforeach
                                                    @if(count($hotel['amenities']) > 4)
                                                        <span class="badge badge-light badge-xs">+{{ count($hotel['amenities']) - 4 }}</span>
                                                    @endif
                                                </div>
                                            @else
                                                <h6 class="d-flex align-items-center">Facilities :<i class="isax isax-wifi ms-2 me-2 text-primary"></i><i class="isax isax-scissor me-2 text-primary"></i><i class="isax isax-profile-2user me-2 text-primary"></i><i class="isax isax-wind-2 me-2 text-primary"></i><a href="#" class="fs-14 fw-normal text-default d-inline-block">+2</a></h6>
                                            @endif
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between border-top pt-3 mt-auto">
                                            @if(isset($hotel['price']) && $hotel['price'])
                                                <h5 class="text-primary"><span class="fs-12 fw-normal text-default">From </span>${{ number_format($hotel['price']) }} <span class="fs-14 fw-normal text-default">/ Night</span></h5>
                                            @else
                                                <h5 class="text-primary"><span class="fs-14 fw-normal text-muted">Price on request</span></h5>
                                            @endif
                                            <a href="#" class="d-flex align-items-center">
                                                <span class="avatar avatar-md me-2">
                                                    <img src="{{URL::asset('build/img/users/user-' . rand(1, 6) . '.jpg')}}" class="rounded-circle" alt="img">
                                                </span>
                                                <p class="fs-14">{{ $hotel['host'] }}</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Hotel Item-->
                            @endforeach
                        @else
                            <!-- Place Item-->
                            <div class="place-item mb-4 d-flex flex-column" style="height: 480px;">
                                <div class="place-img">
                                    <div class="img-slider image-slide owl-carousel nav-center">
                                        <div class="slide-images">
                                            <a href="{{url('hotel-details')}}">
                                                <img src="{{URL::asset('build/img/hotels/hotel-01.jpg')}}" class="img-fluid" alt="img" style="height: 200px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="slide-images">
                                            <a href="{{url('hotel-details')}}">
                                                <img src="{{URL::asset('build/img/hotels/hotel-02.jpg')}}" class="img-fluid" alt="img" style="height: 200px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="slide-images">
                                            <a href="{{url('hotel-details')}}">
                                                <img src="{{URL::asset('build/img/hotels/hotel-03.jpg')}}" class="img-fluid" alt="img" style="height: 200px; object-fit: cover;">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="fav-item">
                                        <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                        <a href="#" class="fav-icon selected">
                                            <i class="isax isax-heart5"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="place-content flex-grow-1 d-flex flex-column">
                                    <div class="d-flex align-items-center mb-1">
                                        <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-2">5.0</span>
                                        <p class="fs-14">(400 Reviews)</p>
                                    </div>
                                    <h5 class="mb-1 text-truncate" style="min-height: 24px;"><a href="{{url('hotel-details')}}">Hotel Plaza Athenee</a></h5>
                                    <p class="d-flex align-items-center mb-2" style="min-height: 24px;"><i class="isax isax-location5 me-2"></i>Ciutat Vella, Barcelona</p>
                                    <div class="border-top pt-2 mb-2 flex-grow-1">
                                        <p class="fs-13 text-gray-7 mb-2">Experience luxury and comfort at this premier hotel offering exceptional service and modern amenities.</p>
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="isax isax-star5 fs-12 me-1 text-warning"></i>
                                            <i class="isax isax-star5 fs-12 me-1 text-warning"></i>
                                            <i class="isax isax-star5 fs-12 me-1 text-warning"></i>
                                            <i class="isax isax-star5 fs-12 me-1 text-warning"></i>
                                            <i class="isax isax-star1 fs-12 me-1 text-gray-4"></i>
                                            <span class="fs-12 text-gray-6 ms-1">4 Star Hotel</span>
                                        </div>
                                        <p class="fs-12 text-gray-6 mb-1"><i class="isax isax-location5 me-1"></i>2.5 km from city center</p>
                                        <div class="d-flex flex-wrap">
                                            <span class="badge badge-light badge-xs me-1 mb-1">Free WiFi</span>
                                            <span class="badge badge-light badge-xs me-1 mb-1">Pool</span>
                                            <span class="badge badge-light badge-xs me-1 mb-1">Gym</span>
                                            <span class="badge badge-light badge-xs me-1 mb-1">Spa</span>
                                            <span class="badge badge-light badge-xs">+3</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between border-top pt-3 mt-auto">
                                        <h5 class="text-primary">$500 <span class="fs-14 fw-normal text-default">/ Night</span></h5>
                                        <a href="#" class="d-flex align-items-center">
                                            <span class="avatar avatar-md me-2">
                                                <img src="{{URL::asset('build/img/users/user-01.jpg')}}" class="rounded-circle" alt="img">
                                            </span>
                                            <p class="fs-14">Beth Williams</p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- /Place Item-->
                        @endif









                    </div>
                </div>
                <!-- /Hotels List -->

                <!-- Flight List -->
                <div class="tab-pane fade active show" id="flight-list">
                    <div class="owl-carousel place-slider nav-center" id="flights-carousel">
                        @if(isset($trendingFlights) && !empty($trendingFlights))
                            @foreach($trendingFlights as $flight)
                                <!-- Flight Item-->
                                <div class="place-item mb-4">
                                    <div class="place-img">
                                        @if(isset($flight['image']) && strpos($flight['image'], 'http') === 0)
                                            <a href="{{ route('flight-details', ['provider' => 'duffel', 'flightId' => $flight['id']]) }}">
                                                <img src="{{ $flight['image'] }}" class="img-fluid" alt="Flight from {{ $flight['departure_city'] }} to {{ $flight['arrival_city'] }}">
                                            </a>
                                        @else
                                            <a href="{{ route('flight-details', ['provider' => 'duffel', 'flightId' => $flight['id']]) }}">
                                                <img src="{{URL::asset('build/img/flight/flight-0' . rand(1, 7) . '.jpg')}}" class="img-fluid" alt="Flight">
                                            </a>
                                        @endif
                                        <div class="fav-item">
                                            <div class="d-flex align-items-center">
                                                <a href="#" class="fav-icon me-2">
                                                    <i class="isax isax-heart5"></i>
                                                </a>
                                                <span class="badge bg-indigo">Cheapest</span>
                                            </div>
                                            <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium rounded">{{ $flight['rating'] }}</span>
                                        </div>
                                    </div>
                                    <div class="place-content">
                                        <div class="flight-loc d-flex align-items-center justify-content-between mb-2">
                                            <span class="loc-name d-inline-flex align-items-center"><i class="isax isax-airplane rotate-45 me-2"></i>{{ $flight['departure_code'] }}</span>
                                            <span class="arrow-icon"><i class="isax isax-arrow-2"></i></span>
                                            <span class="loc-name d-inline-flex align-items-center"><i class="isax isax-airplane rotate-135 me-2"></i>{{ $flight['arrival_code'] }}</span>
                                        </div>
                                        <h5 class="text-truncate mb-1"><a href="{{ route('flight-details', ['provider' => 'duffel', 'flightId' => $flight['id']]) }}">{{ $flight['flight_number'] }}</a></h5>
                                        <div class="d-flex align-items-center mb-2">
                                            @php $airlineLogo = $flight['airline_logo'] ?? $flight['airline_code_logo'] ?? null; @endphp
                                            <span class="avatar avatar-sm me-2">
                                                @if(!empty($airlineLogo) && strpos($airlineLogo, 'http') === 0)
                                                    <img src="{{ $airlineLogo }}" class="rounded-circle" alt="{{ $flight['airline'] }}">
                                                @elseif(!empty($airlineLogo))
                                                    <img src="{{ URL::asset($airlineLogo) }}" class="rounded-circle" alt="{{ $flight['airline'] }}">
                                                @else
                                                    <img src="{{ URL::asset('build/img/icons/airindia.svg') }}" class="rounded-circle" alt="{{ $flight['airline'] }}">
                                                @endif
                                            </span>
                                            <p class="fs-14 mb-0">{{ $flight['airline'] }}</p>
                                            <p class="fs-14 mb-0">{{ $flight['stops'] }} stop{{ $flight['stops'] != 1 ? 's' : '' }}</p>
                                        </div>
                                        <div class="date-info p-2 mb-3">
                                            <p class="d-flex align-items-center"><i class="isax isax-calendar-2 me-2"></i>{{ $flight['departure_date'] }} - {{ $flight['return_date'] }}</p>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                            <h6 class="text-primary"><span class="fs-14 fw-normal text-default">From </span>${{ number_format($flight['price']) }}</h6>
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-outline-success fs-10 fw-medium p-2 me-2">{{ $flight['seats_left'] }} Seats Left</span>
                                                <a href="#" class="avatar avatar-sm">
                                                    <img src="{{URL::asset('build/img/users/user-' . rand(11, 15) . '.jpg')}}" class="rounded-circle" alt="img">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Flight Item-->
                            @endforeach
                        @else
                            <!-- Fallback static flights -->
                            <div class="place-item mb-4">
                                <div class="place-img">
                                    <a href="{{url('flight-details')}}">
                                        <img src="{{URL::asset('build/img/flight/flight-01.jpg')}}" class="img-fluid" alt="img">
                                    </a>
                                    <div class="fav-item">
                                        <div class="d-flex align-items-center">
                                            <a href="#" class="fav-icon me-2">
                                                <i class="isax isax-heart5"></i>
                                            </a>
                                            <span class="badge bg-indigo">Cheapest</span>
                                        </div>
                                        <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium rounded">4.3</span>
                                    </div>
                                </div>
                                <div class="place-content">
                                    <div class="flight-loc d-flex align-items-center justify-content-between mb-2">
                                        <span class="loc-name d-inline-flex align-items-center"><i class="isax isax-airplane rotate-45 me-2"></i>Toronto</span>
                                        <span class="arrow-icon"><i class="isax isax-arrow-2"></i></span>
                                        <span class="loc-name d-inline-flex align-items-center"><i class="isax isax-airplane rotate-135 me-2"></i>Bangkok</span>
                                    </div>
                                    <h5 class="text-truncate mb-1"><a href="{{url('flight-details')}}">AstraFlight 215</a></h5>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="avatar avatar-sm me-2">
                                            <img src="{{URL::asset('build/img/icons/airindia.svg')}}" class="rounded-circle" alt="icon">
                                        </span>
                                        <p class="fs-14 mb-0">Indigo</p>
                                        <p class="fs-14 mb-0">1-stop at Frankfurt</p>
                                    </div>
                                    <div class="date-info p-2 mb-3">
                                        <p class="d-flex align-items-center"><i class="isax isax-calendar-2 me-2"></i>Sep 04, 2024 - Sep 07, 2024</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                        <h6 class="text-primary"><span class="fs-14 fw-normal text-default">From </span>$300</h6>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-outline-success fs-10 fw-medium p-2 me-2">22 Seats Left</span>
                                            <a href="#" class="avatar avatar-sm">
                                                <img src="{{URL::asset('build/img/users/user-11.jpg')}}" class="rounded-circle" alt="img">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <!-- /Flight List -->

                <!-- Cars List -->
                <div class="tab-pane fade" id="Cars-list">
                    <div class="owl-carousel place-slider nav-center">

                        <!-- Car Item-->
                        <div class="place-item mb-4 flex-fill">
                            <div class="place-img">
                                <div class="img-slider image-slide owl-carousel nav-center">
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-06.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-07.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-08.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                </div>
                                <div class="fav-item">
                                    <a href="#" class="fav-icon selected">
                                        <i class="isax isax-heart5"></i>
                                    </a>
                                    <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <a href="#" class="avatar avatar-md ms-3 car-avatar-image">
                                    <img src="{{URL::asset('build/img/users/user-08.jpg')}}" class="rounded-circle" alt="img">
                                </a>
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="d-flex flex-wrap align-items-center">
                                        <span class="badge badge-secondary  fs-10 fw-medium me-1">Sedan</span>
                                    </div>
                                </div>
                                <h5 class="mb-1 text-truncate"><a href="{{url('car-details')}}">Toyota Camry SE 400</a></h5>
                                <p class="d-flex align-items-center mb-3"><i class="isax isax-location5 me-2"></i>Ciutat Vella, Barcelona</p>
                                <div class="mb-3 p-2 border rounded d-flex align-items-center justify-content-between">
                                    <div class="pe-4 border-end">
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-gas-station me-1"></i>Fuel</span>
                                        <p class="text-dark fs-14">Hybrid</p>
                                    </div>
                                    <div class="pe-4 border-end">
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-kanban me-1"></i>Gear</span>
                                        <p class="text-dark fs-14">Manual</p>
                                    </div>
                                    <div>
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-routing-2 me-1"></i>Travelled</span>
                                        <p class="text-dark fs-14">14,000 KM</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                    <div class="d-flex flex-wrap align-items-center me-2">
                                        <h5 class="text-primary">$500 <span class="fs-14 text-gray-6 fw-normal">/ day</span></h5>
                                    </div>
                                    <div class="ms-2 d-flex align-items-center">
                                        <div class="d-flex align-items-center flex-wrap">
                                            <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-1">5.0</span>
                                            <p class="fs-14">(400 Reviews)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Car Item-->

                        <!-- Car Item-->
                        <div class="place-item mb-4 flex-fill">
                            <div class="place-img">
                                <div class="img-slider image-slide owl-carousel nav-center">
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-07.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-08.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-09.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                </div>
                                <div class="fav-item">
                                    <a href="#" class="fav-icon">
                                        <i class="isax isax-heart5"></i>
                                    </a>
                                    <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <a href="#" class="avatar avatar-md ms-3 car-avatar-image">
                                    <img src="{{URL::asset('build/img/users/user-09.jpg')}}" class="rounded-circle" alt="img">
                                </a>
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="d-flex flex-wrap align-items-center">
                                        <span class="badge badge-secondary  fs-10 fw-medium me-1">Sedan</span>
                                    </div>
                                </div>
                                <h5 class="mb-1 text-truncate"><a href="{{url('car-details')}}">Ford Mustang 4.0 AT</a></h5>
                                <p class="d-flex align-items-center mb-3"><i class="isax isax-location5 me-2"></i>Oxford Street, London</p>
                                <div class="mb-3 p-2 border rounded d-flex align-items-center justify-content-between">
                                    <div class="pe-4 border-end">
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-gas-station me-1"></i>Fuel</span>
                                        <p class="text-dark fs-14">Hybrid</p>
                                    </div>
                                    <div class="pe-4 border-end">
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-kanban me-1"></i>Gear</span>
                                        <p class="text-dark fs-14">Auto</p>
                                    </div>
                                    <div>
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-routing-2 me-1"></i>Travelled</span>
                                        <p class="text-dark fs-14">12,000 KM</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                    <div class="d-flex flex-wrap align-items-center me-2">
                                        <h5 class="text-primary">$600 <span class="fs-14 text-gray-6 fw-normal">/ day</span></h5>
                                    </div>
                                    <div class="ms-2 d-flex align-items-center">
                                        <div class="d-flex align-items-center flex-wrap">
                                            <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-1">4.7</span>
                                            <p class="fs-14">(300 Reviews)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Car Item-->

                        <!-- Car Item-->
                        <div class="place-item mb-4 flex-fill">
                            <div class="place-img">
                                <div class="img-slider image-slide owl-carousel nav-center">
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-08.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-09.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-10.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                </div>
                                <div class="fav-item">
                                    <a href="#" class="fav-icon">
                                        <i class="isax isax-heart5"></i>
                                    </a>
                                    <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <a href="#" class="avatar avatar-md ms-3 car-avatar-image">
                                    <img src="{{URL::asset('build/img/users/user-10.jpg')}}" class="rounded-circle" alt="img">
                                </a>
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="d-flex flex-wrap align-items-center">
                                        <span class="badge badge-secondary  fs-10 fw-medium me-1">Sedan</span>
                                    </div>
                                </div>
                                <h5 class="mb-1 text-truncate"><a href="{{url('car-details')}}">Ferrari 458 MM Special</a></h5>
                                <p class="d-flex align-items-center mb-3"><i class="isax isax-location5 me-2"></i>Princes Street, Edinburgh</p>
                                <div class="mb-3 p-2 border rounded d-flex align-items-center justify-content-between">
                                    <div class="pe-4 border-end">
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-gas-station me-1"></i>Fuel</span>
                                        <p class="text-dark fs-14">Hybrid</p>
                                    </div>
                                    <div class="pe-4 border-end">
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-kanban me-1"></i>Gear</span>
                                        <p class="text-dark fs-14">Auto</p>
                                    </div>
                                    <div>
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-routing-2 me-1"></i>Travelled</span>
                                        <p class="text-dark fs-14">13,000 KM</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                    <div class="d-flex flex-wrap align-items-center me-2">
                                        <h5 class="text-primary">$300 <span class="fs-14 text-gray-6 fw-normal">/ day</span></h5>
                                    </div>
                                    <div class="ms-2 d-flex align-items-center">
                                        <div class="d-flex align-items-center flex-wrap">
                                            <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-1">4.0</span>
                                            <p class="fs-14">(320 Reviews)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Car Item-->

                        <!-- Car Item-->
                        <div class="place-item mb-4 flex-fill">
                            <div class="place-img">
                                <div class="img-slider image-slide owl-carousel nav-center">
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-10.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-11.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-12.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                </div>
                                <div class="fav-item">
                                    <a href="#" class="fav-icon">
                                        <i class="isax isax-heart5"></i>
                                    </a>
                                    <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <a href="#" class="avatar avatar-md ms-3 car-avatar-image">
                                    <img src="{{URL::asset('build/img/users/user-12.jpg')}}" class="rounded-circle" alt="img">
                                </a>
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="d-flex flex-wrap align-items-center">
                                        <span class="badge badge-secondary  fs-10 fw-medium me-1">Sedan</span>
                                    </div>
                                </div>
                                <h5 class="mb-1 text-truncate"><a href="{{url('car-details')}}">BMW 3.0 Gran Turismo</a></h5>
                                <p class="d-flex align-items-center mb-3"><i class="isax isax-location5 me-2"></i>Kingâ€™s Road, Chelsea</p>
                                <div class="mb-3 p-2 border rounded d-flex align-items-center justify-content-between">
                                    <div class="pe-4 border-end">
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-gas-station me-1"></i>Fuel</span>
                                        <p class="text-dark fs-14">Petrol</p>
                                    </div>
                                    <div class="pe-4 border-end">
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-kanban me-1"></i>Gear</span>
                                        <p class="text-dark fs-14">Manual</p>
                                    </div>
                                    <div>
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-routing-2 me-1"></i>Travelled</span>
                                        <p class="text-dark fs-14">12,800 KM</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                    <div class="d-flex flex-wrap align-items-center me-2">
                                        <h5 class="text-primary">$550 <span class="fs-14 text-gray-6 fw-normal">/ day</span></h5>
                                    </div>
                                    <div class="ms-2 d-flex align-items-center">
                                        <div class="d-flex align-items-center flex-wrap">
                                            <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-1">4.3</span>
                                            <p class="fs-14">(300 Reviews)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Car Item-->

                        <!-- Car Item-->
                        <div class="place-item mb-4 flex-fill">
                            <div class="place-img">
                                <div class="img-slider image-slide owl-carousel nav-center">
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-11.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-12.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('car-details')}}">
                                            <img src="{{URL::asset('build/img/cars/car-13.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                </div>
                                <div class="fav-item">
                                    <a href="#" class="fav-icon">
                                        <i class="isax isax-heart5"></i>
                                    </a>
                                    <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <a href="#" class="avatar avatar-md ms-3 car-avatar-image">
                                    <img src="{{URL::asset('build/img/users/user-13.jpg')}}" class="rounded-circle" alt="img">
                                </a>
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="d-flex flex-wrap align-items-center">
                                        <span class="badge badge-secondary  fs-10 fw-medium me-1">Sedan</span>
                                    </div>
                                </div>
                                <h5 class="mb-1 text-truncate"><a href="{{url('car-details')}}">Infiniti QX60 </a></h5>
                                <p class="d-flex align-items-center mb-3"><i class="isax isax-location5 me-2"></i>Bold Street, Liverpool</p>
                                <div class="mb-3 p-2 border rounded d-flex align-items-center justify-content-between">
                                    <div class="pe-4 border-end">
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-gas-station me-1"></i>Fuel</span>
                                        <p class="text-dark fs-14">Diesel</p>
                                    </div>
                                    <div class="pe-4 border-end">
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-kanban me-1"></i>Gear</span>
                                        <p class="text-dark fs-14">Auto</p>
                                    </div>
                                    <div>
                                        <span class="fs-14 d-flex align-items-center text-dark"><i class="isax isax-routing-2 me-1"></i>Travelled</span>
                                        <p class="text-dark fs-14">13,500 KM</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                    <div class="d-flex flex-wrap align-items-center me-2">
                                        <h5 class="text-primary">$450 <span class="fs-14 text-gray-6 fw-normal">/ day</span></h5>
                                    </div>
                                    <div class="ms-2 d-flex align-items-center">
                                        <div class="d-flex align-items-center flex-wrap">
                                            <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-1">4.1</span>
                                            <p class="fs-14">(450 Reviews)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Car Item-->

                    </div>

                </div>
                <!-- /Cars List -->

                <!-- Cruise List -->
                <div class="tab-pane fade" id="Cruise-list">
                    <div class="owl-carousel place-slider nav-center">

                        <!-- Place Item-->
                        <div class="place-item mb-4 flex-fill">
                            <div class="place-img">
                                <div class="img-slider image-slide owl-carousel nav-center">
                                    <div class="slide-images">
                                        <a href="{{url('cruise-details')}}">
                                            <img src="{{URL::asset('build/img/cruise/cruise-05.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('cruise-details')}}">
                                            <img src="{{URL::asset('build/img/cruise/cruise-02.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('cruise-details')}}">
                                            <img src="{{URL::asset('build/img/cruise/cruise-04.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                </div>
                                <div class="fav-item">
                                    <a href="#" class="fav-icon selected">
                                        <i class="isax isax-heart5"></i>
                                    </a>
                                    <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <a href="#" class="d-flex align-items-center overflow-hidden me-2">
                                        <span class="avatar avatar-md flex-shrink-0 me-2">
												<img src="{{URL::asset('build/img/users/user-08.jpg')}}" class="rounded-circle" alt="img">
											</span>
                                        <p class="fs-14 text-truncate">Beth Williams</p>
                                    </a>
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-2">4.9</span>
                                        <p class="fs-14 text-truncate">(400)</p>
                                    </div>
                                </div>
                                <h5 class="mb-1 text-truncate"><a href="{{url('cruise-details')}}">Super Aquamarine</a></h5>
                                <p class="d-flex align-items-center mb-3"><i class="isax isax-location5 me-2"></i>Ciutat Vella, Barcelona</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <p class="mb-1"><i class="isax isax-calendar-2 text-gray-6 me-1"></i>Year : <span class="text-dark fw-medium">2021</span></p>
                                        <p><i class="isax isax-user me-1"></i>Guests : <span class="text-dark fw-medium">4</span></p>
                                    </div>
                                    <div>
                                        <p class="mb-1"><i class="isax isax-fatrows text-gray-6 me-1"></i>Width : <span class="text-dark fw-medium">88.47 m</span></p>
                                        <p><i class="isax isax-flash-1 me-1"></i>Speed : <span class="text-dark fw-medium">19 Knots</span></p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                    <h6 class="d-flex align-items-center"><i class="isax isax-home-wifi ms-2 me-2"></i><i class="isax isax-scissor me-2"></i><i class="isax isax-profile-2user me-2"></i><i class="isax isax-wind-2 me-2"></i><a href="#" class="fs-14 fw-normal text-default d-inline-block">+2</a></h6>
                                    <h5 class="text-primary text-nowrap me-2">$500 <span class="fs-14 fw-normal text-default">/ day</span></h5>
                                </div>
                            </div>
                        </div>
                        <!-- /Place Item-->

                        <!-- Place Item-->
                        <div class="place-item mb-4 flex-fill">
                            <div class="place-img">
                                <a href="{{url('cruise-details')}}">
                                    <img src="{{URL::asset('build/img/cruise/cruise-12.jpg')}}" class="img-fluid" alt="img">
                                </a>
                                <div class="fav-item">
                                    <a href="#" class="fav-icon">
                                        <i class="isax isax-heart5"></i>
                                    </a>
                                    <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <a href="#" class="d-flex align-items-center overflow-hidden me-2">
                                        <span class="avatar avatar-md flex-shrink-0 me-2">
											<img src="{{URL::asset('build/img/users/user-09.jpg')}}" class="rounded-circle" alt="img">
										</span>
                                        <p class="fs-14 text-truncate">Tom Andrews</p>
                                    </a>
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-2">4.7</span>
                                        <p class="fs-14 text-truncate">(300)</p>
                                    </div>
                                </div>
                                <h5 class="mb-1 text-truncate"><a href="{{url('cruise-details')}}">Bonnie Yacht</a></h5>
                                <p class="d-flex align-items-center mb-3"><i class="isax isax-location5 me-2"></i>Oxford Street, London</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <p class="mb-1"><i class="isax isax-calendar-2 text-gray-6 me-1"></i>Year : <span class="text-dark fw-medium">2020</span></p>
                                        <p><i class="isax isax-user me-1"></i>Guests : <span class="text-dark fw-medium">3</span></p>
                                    </div>
                                    <div>
                                        <p class="mb-1"><i class="isax isax-fatrows text-gray-6 me-1"></i>Width : <span class="text-dark fw-medium">70.63 m</span></p>
                                        <p><i class="isax isax-flash-1 me-1"></i>Speed : <span class="text-dark fw-medium">17 Knots</span></p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                    <h6 class="d-flex align-items-center"><i class="isax isax-home-wifi ms-2 me-2"></i><i class="isax isax-scissor me-2"></i><i class="isax isax-profile-2user me-2"></i><i class="isax isax-wind-2 me-2"></i><a href="#" class="fs-14 fw-normal text-default d-inline-block">+2</a></h6>
                                    <h5 class="text-primary text-nowrap me-2">$600 <span class="fs-14 fw-normal text-default">/ day</span></h5>

                                </div>
                            </div>
                        </div>
                        <!-- /Place Item-->

                        <!-- Place Item-->
                        <div class="place-item mb-4 flex-fill">
                            <div class="place-img">
                                <a href="{{url('cruise-details')}}">
                                    <img src="{{URL::asset('build/img/cruise/cruise-09.jpg')}}" class="img-fluid" alt="img">
                                </a>
                                <div class="fav-item">
                                    <a href="#" class="fav-icon">
                                        <i class="isax isax-heart5"></i>
                                    </a>
                                    <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <a href="#" class="d-flex align-items-center overflow-hidden me-2">
                                        <span class="avatar avatar-md flex-shrink-0 me-2">
											<img src="{{URL::asset('build/img/users/user-10.jpg')}}" class="rounded-circle" alt="img">
										</span>
                                        <p class="fs-14 text-truncate ">Robert Cogswell</p>
                                    </a>
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-2">4.5</span>
                                        <p class="fs-14 text-truncate">(320)</p>
                                    </div>
                                </div>
                                <h5 class="mb-1 text-truncate"><a href="{{url('cruise-details')}}">Coral Cruiser</a></h5>
                                <p class="d-flex align-items-center mb-3"><i class="isax isax-location5 me-2"></i>Princes Street, Edinburgh</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <p class="mb-1"><i class="isax isax-calendar-2 text-gray-6 me-1"></i>Year : <span class="text-dark fw-medium">2021</span></p>
                                        <p><i class="isax isax-user me-1"></i>Guests : <span class="text-dark fw-medium">4</span></p>
                                    </div>
                                    <div>
                                        <p class="mb-1"><i class="isax isax-fatrows text-gray-6 me-1"></i>Width : <span class="text-dark fw-medium">88.47 m</span></p>
                                        <p><i class="isax isax-flash-1 me-1"></i>Speed : <span class="text-dark fw-medium">19 Knots</span></p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                    <h6 class="d-flex align-items-center"><i class="isax isax-home-wifi ms-2 me-2"></i><i class="isax isax-scissor me-2"></i><i class="isax isax-profile-2user me-2"></i><i class="isax isax-wind-2 me-2"></i><a href="#" class="fs-14 fw-normal text-default d-inline-block">+2</a></h6>
                                    <h5 class="text-primary text-nowrap me-2">$500 <span class="fs-14 fw-normal text-default">/ day</span></h5>

                                </div>
                            </div>
                        </div>
                        <!-- /Place Item-->

                        <!-- Place Item-->
                        <div class="place-item mb-4 flex-fill">
                            <div class="place-img">
                                <a href="{{url('cruise-details')}}">
                                    <img src="{{URL::asset('build/img/cruise/cruise-10.jpg')}}" class="img-fluid" alt="img">
                                </a>
                                <div class="fav-item">
                                    <a href="#" class="fav-icon">
                                        <i class="isax isax-heart5"></i>
                                    </a>
                                    <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <a href="#" class="d-flex align-items-center overflow-hidden me-2">
                                        <span class="avatar avatar-md flex-shrink-0 me-2">
											<img src="{{URL::asset('build/img/users/user-11.jpg')}}" class="rounded-circle" alt="img">
										</span>
                                        <p class="fs-14 text-truncate ">Kenneth Palmer</p>
                                    </a>
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-2">4.3</span>
                                        <p class="fs-14 text-truncate">(380)</p>
                                    </div>
                                </div>
                                <h5 class="mb-1 text-truncate"><a href="{{url('cruise-details')}}">Harbor Haven</a></h5>
                                <p class="d-flex align-items-center mb-3"><i class="isax isax-location5 me-2"></i>Princes Street, Edinburgh</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <p class="mb-1"><i class="isax isax-calendar-2 text-gray-6 me-1"></i>Year : <span class="text-dark fw-medium">2016</span></p>
                                        <p><i class="isax isax-user me-1"></i>Guests : <span class="text-dark fw-medium">6</span></p>
                                    </div>
                                    <div>
                                        <p class="mb-1"><i class="isax isax-fatrows text-gray-6 me-1"></i>Width : <span class="text-dark fw-medium">98.15 m</span></p>
                                        <p><i class="isax isax-flash-1 me-1"></i>Speed : <span class="text-dark fw-medium">14 Knots</span></p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                    <h6 class="d-flex align-items-center"><i class="isax isax-home-wifi ms-2 me-2"></i><i class="isax isax-scissor me-2"></i><i class="isax isax-profile-2user me-2"></i><i class="isax isax-wind-2 me-2"></i><a href="#" class="fs-14 fw-normal text-default d-inline-block">+2</a></h6>
                                    <h5 class="text-primary text-nowrap me-2">$300 <span class="fs-14 fw-normal text-default">/ day</span></h5>
                                </div>
                            </div>
                        </div>
                        <!-- /Place Item-->

                        <!-- Place Item-->
                        <div class="place-item mb-4 flex-fill">
                            <div class="place-img">
                                <div class="img-slider image-slide owl-carousel nav-center">
                                    <div class="slide-images">
                                        <a href="{{url('cruise-details')}}">
                                            <img src="{{URL::asset('build/img/cruise/cruise-01.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('cruise-details')}}">
                                            <img src="{{URL::asset('build/img/cruise/cruise-07.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                    <div class="slide-images">
                                        <a href="{{url('cruise-details')}}">
                                            <img src="{{URL::asset('build/img/cruise/cruise-05.jpg')}}" class="img-fluid" alt="img">
                                        </a>
                                    </div>
                                </div>
                                <div class="fav-item">
                                    <a href="#" class="fav-icon">
                                        <i class="isax isax-heart5"></i>
                                    </a>
                                    <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <a href="#" class="d-flex align-items-center overflow-hidden me-2">
                                        <span class="avatar avatar-md flex-shrink-0 me-2">
											<img src="{{URL::asset('build/img/users/user-12.jpg')}}" class="rounded-circle" alt="img">
										</span>
                                        <p class="fs-14 text-truncate ">Timothy Brewer</p>
                                    </a>
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-2">4.1</span>
                                        <p class="fs-14 text-truncate">(300)</p>
                                    </div>
                                </div>
                                <h5 class="mb-1 text-truncate"><a href="{{url('cruise-details')}}">Albert Yacht</a></h5>
                                <p class="d-flex align-items-center mb-3"><i class="isax isax-location5 me-2"></i>Kingâ€™s Road, Chelsea</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <p class="mb-1"><i class="isax isax-calendar-2 text-gray-6 me-1"></i>Year : <span class="text-dark fw-medium">2018</span></p>
                                        <p><i class="isax isax-user me-1"></i>Guests : <span class="text-dark fw-medium">3</span></p>
                                    </div>
                                    <div>
                                        <p class="mb-1"><i class="isax isax-fatrows text-gray-6 me-1"></i>Width : <span class="text-dark fw-medium">90.25 m</span></p>
                                        <p><i class="isax isax-flash-1 me-1"></i>Speed : <span class="text-dark fw-medium">25 Knots</span></p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                    <h6 class="d-flex align-items-center"><i class="isax isax-home-wifi ms-2 me-2"></i><i class="isax isax-scissor me-2"></i><i class="isax isax-profile-2user me-2"></i><i class="isax isax-wind-2 me-2"></i><a href="#" class="fs-14 fw-normal text-default d-inline-block">+2</a></h6>
                                    <h5 class="text-primary text-nowrap me-2">$550 <span class="fs-14 fw-normal text-default">/ day</span></h5>
                                </div>
                            </div>
                        </div>
                        <!-- /Place Item-->

                    </div>

                </div>
                <!-- /Cruise List -->

                <!-- Tour List -->
                <div class="tab-pane fade" id="Tour-list">
                    <div class="owl-carousel place-slider nav-center">
                        @if(isset($trendingTours) && count($trendingTours) > 0)
                            @foreach($trendingTours as $tour)
                                @php
                                    $tourSlug = $tour['id'] . '-' . \Illuminate\Support\Str::slug($tour['title'] ?? 'tour');
                                    $tourUrl = route('tour-details', ['slug' => $tourSlug]);
                                @endphp
                                <!-- Place Item-->
                                <div class="place-item mb-4 flex-fill d-flex flex-column" style="height: 480px;">
                                    <div class="place-img">
                                        <div class="img-slider image-slide owl-carousel nav-center">
                                            @if(isset($tour['images']) && count($tour['images']) > 0)
                                                @foreach(array_slice($tour['images'], 0, 3) as $image)
                                                    <div class="slide-images">
                                                        <a href="{{ $tourUrl }}">
                                                            <img src="{{ $image }}" class="img-fluid" alt="img" style="height: 200px; object-fit: cover;">
                                                        </a>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="slide-images">
                                                    <a href="{{ $tourUrl }}">
                                                        <img src="{{ URL::asset('build/img/tours/tours-07.jpg') }}" class="img-fluid" alt="img" style="height: 200px; object-fit: cover;">
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="fav-item">
                                            <a href="#" class="fav-icon">
                                                <i class="isax isax-heart5"></i>
                                            </a>
                                            <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                        </div>
                                    </div>
                                    <div class="place-content flex-grow-1 d-flex flex-column">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <div class="d-flex flex-wrap align-items-center">
                                                <span class="me-1"><i class="ti ti-receipt text-primary"></i></span>
                                                <p class="fs-14 text-gray-9 text-truncate">{{ $tour['category'] ?? 'Tour' }}</p>
                                            </div>
                                            <span class="d-inline-block border vertical-splits">
                                                <span class="bg-light text-light d-flex align-items-center justify-content-center"></span>
                                            </span>
                                            <div class="d-flex align-items-center flex-wrap">
                                                <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-1">{{ number_format($tour['rating'] ?? 4.5, 1) }}</span>
                                                <p class="fs-14">({{ $tour['review_count'] ?? 0 }} Reviews)</p>
                                            </div>
                                        </div>
                                        <h5 class="mb-1 text-truncate" style="min-height: 24px;"><a href="{{ $tourUrl }}">{{ $tour['title'] ?? 'Tour Title' }}</a></h5>
                                        <p class="d-flex align-items-center mb-3" style="min-height: 24px;"><i class="isax isax-location5 me-2"></i>{{ $tour['location'] ?? 'Location' }}</p>
                                        <div class="mb-3 flex-grow-1">
                                            <h6 class="d-flex align-items-center text-gray-6 fs-14 fw-normal mb-2">
                                                Starts From
                                                <span class="ms-1 fs-18 fw-semibold text-primary">${{ number_format($tour['price'] ?? 500, 0) }}</span>
                                                @if(isset($tour['original_price']) && $tour['original_price'] > $tour['price'])
                                                    <span class="ms-1 fs-18 fw-semibold text-gray-3 text-decoration-line-through">${{ number_format($tour['original_price'], 0) }}</span>
                                                @endif
                                            </h6>
                                            @if(isset($tour['description']) && !empty($tour['description']))
                                                <p class="fs-13 text-gray-7 mb-2">{{ Str::limit($tour['description'], 60) }}</p>
                                            @endif
                                            @if(isset($tour['highlights']) && is_array($tour['highlights']) && count($tour['highlights']) > 0)
                                                <div class="d-flex flex-wrap mb-2">
                                                    @foreach(array_slice($tour['highlights'], 0, 2) as $highlight)
                                                        <span class="badge badge-light badge-xs me-1 mb-1">{{ Str::limit($highlight, 15) }}</span>
                                                    @endforeach
                                                    @if(count($tour['highlights']) > 2)
                                                        <span class="badge badge-light badge-xs">+{{ count($tour['highlights']) - 2 }}</span>
                                                    @endif
                                                </div>
                                            @endif
                                            @if(isset($tour['languages']) && is_array($tour['languages']) && count($tour['languages']) > 0)
                                                <p class="fs-12 text-gray-6 mb-0">
                                                    <i class="isax isax-language-circle me-1"></i>
                                                    {{ implode(', ', array_slice($tour['languages'], 0, 2)) }}
                                                    @if(count($tour['languages']) > 2)
                                                        +{{ count($tour['languages']) - 2 }}
                                                    @endif
                                                </p>
                                            @endif
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between border-top pt-3 mt-auto">
                                            <div class="d-flex flex-wrap align-items-center me-2">
                                                <span class="me-1"><i class="isax isax-calendar-tick text-gray-6"></i></span>
                                                <p class="fs-14 text-gray-9">{{ $tour['duration'] ?? '3 Day, 2 Night' }}</p>
                                            </div>
                                            <span class="d-inline-block border vertical-splits">
                                                <span class="bg-light text-light d-flex align-items-center justify-content-center"></span>
                                            </span>
                                            <div class="ms-2 d-flex align-items-center">
                                                <p class="fs-14 text-gray-9 mb-0 text-truncate d-flex align-items-center">
                                                    <i class="isax isax-profile-2user me-1"></i>{{ $tour['guests'] ?? 10 }} Guests
                                                </p>
                                                <a href="#" class="avatar avatar-sm ms-3">
                                                    <img src="{{ $tour['agent_image'] ?? URL::asset('build/img/users/user-08.jpg') }}" class="rounded-circle" alt="img">
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Place Item-->
                            @endforeach
                        @else
                            <!-- Fallback static content when no dynamic data -->
                            <!-- Place Item-->
                            <div class="place-item mb-4 flex-fill d-flex flex-column" style="height: 480px;">
                                <div class="place-img">
                                    <div class="img-slider image-slide owl-carousel nav-center">
                                        <div class="slide-images">
                                            <a href="{{ route('tour-details', ['slug' => '1-rainbow-mountain-valley']) }}">
                                                <img src="{{URL::asset('build/img/tours/tours-07.jpg')}}" class="img-fluid" alt="img" style="height: 200px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="slide-images">
                                            <a href="{{ route('tour-details', ['slug' => '1-rainbow-mountain-valley']) }}">
                                                <img src="{{URL::asset('build/img/tours/tours-08.jpg')}}" class="img-fluid" alt="img" style="height: 200px; object-fit: cover;">
                                            </a>
                                        </div>
                                        <div class="slide-images">
                                            <a href="{{ route('tour-details', ['slug' => '1-rainbow-mountain-valley']) }}">
                                                <img src="{{URL::asset('build/img/tours/tours-09.jpg')}}" class="img-fluid" alt="img" style="height: 200px; object-fit: cover;">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="fav-item">
                                        <a href="#" class="fav-icon selected">
                                            <i class="isax isax-heart5"></i>
                                        </a>
                                        <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                    </div>
                                </div>
                                <div class="place-content flex-grow-1 d-flex flex-column">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <div class="d-flex flex-wrap align-items-center">
                                            <span class="me-1"><i class="ti ti-receipt text-primary"></i></span>
                                            <p class="fs-14 text-gray-9">Ecotourism</p>
                                        </div>
                                        <span class="d-inline-block border vertical-splits">
                                            <span class="bg-light text-light d-flex align-items-center justify-content-center"></span>
                                        </span>
                                        <div class="d-flex align-items-center flex-wrap">
                                            <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-1">5.0</span>
                                            <p class="fs-14">(105 Reviews)</p>
                                        </div>
                                    </div>
                                    <h5 class="mb-1 text-truncate" style="min-height: 24px;"><a href="{{ route('tour-details', ['slug' => '1-rainbow-mountain-valley']) }}">Rainbow Mountain Valley</a></h5>
                                    <p class="d-flex align-items-center mb-3" style="min-height: 24px;"><i class="isax isax-location5 me-2"></i>Ciutat Vella, Barcelona</p>
                                    <div class="mb-3 flex-grow-1">
                                        <h6 class="d-flex align-items-center text-gray-6 fs-14 fw-normal mb-2">Starts From <span class="ms-1 fs-18 fw-semibold text-primary">$500</span><span class="ms-1 fs-18 fw-semibold text-gray-3 text-decoration-line-through">$789</span></h6>
                                        <p class="fs-13 text-gray-7 mb-2">Discover the beauty and culture of this amazing destination with our expertly crafted tour experience.</p>
                                        <div class="d-flex flex-wrap mb-2">
                                            <span class="badge badge-light badge-xs me-1 mb-1">Expert guides</span>
                                            <span class="badge badge-light badge-xs me-1 mb-1">Stunning views</span>
                                            <span class="badge badge-light badge-xs">+2</span>
                                        </div>
                                        <p class="fs-12 text-gray-6 mb-0">
                                            <i class="isax isax-language-circle me-1"></i>English, Spanish
                                        </p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between border-top pt-3 mt-auto">
                                        <div class="d-flex flex-wrap align-items-center me-2">
                                            <span class="me-1"><i class="isax isax-calendar-tick text-gray-6"></i></span>
                                            <p class="fs-14 text-gray-9">4 Day,3 Night</p>
                                        </div>
                                        <span class="d-inline-block border vertical-splits">
                                            <span class="bg-light text-light d-flex align-items-center justify-content-center"></span>
                                        </span>
                                        <div class="ms-2 d-flex align-items-center">
                                            <p class="fs-14 text-gray-9 mb-0 text-truncate d-flex align-items-center">
                                                <i class="isax isax-profile-2user me-1"></i>14 Guests
                                            </p>
                                            <a href="#" class="avatar avatar-sm ms-3">
                                                <img src="{{URL::asset('build/img/users/user-08.jpg')}}" class="rounded-circle" alt="img">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Place Item-->
                        @endif
                    </div>
                </div>
                <!-- /Tour List -->

                <!-- Bus List -->
                <div class="tab-pane fade" id="Bus-list">
                    <div class="owl-carousel place-slider nav-center">

                        <!-- 1. Red Bird Luxury -->
                        <div class="place-item mb-4 flex-fill bus-grid">
                            <div class="place-img">
                                <a href="{{url('bus-details')}}">
                                    <img src="{{URL::asset('build/img/bus/grid/bus-grid-img-1.jpg')}}" class="img-fluid" alt="img">
                                </a>
                                <div class="fav-item">
                                    <div class="d-flex align-items-center">
                                        <a href="#" class="fav-icon me-2 selected">
                                            <i class="isax isax-heart5"></i>
                                        </a>
                                        <span class="badge bg-indigo">Cheapest</span>
                                    </div>
                                    <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium rounded">5.0</span>
                                </div>
                            </div>

                            <div class="place-content">
                                <h5 class="text-truncate mb-1"><a href="{{url('bus-details')}}">Red Bird Luxury</a></h5>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="avatar avatar-sm me-2">
                                        <img src="{{URL::asset('build/img/bus/bus-logo-01.svg')}}" class="rounded-circle" alt="icon">
                                    </span>
                                    <p class="fs-14 mb-0 me-2">Tata</p>
                                    <p class="fs-14 mb-0">
                                        <i class="ti ti-point-filled text-primary me-2"></i>Seater
                                    </p>
                                </div>

                                <div class="date-info p-2 mb-3">
                                    <div class="bus-title d-flex align-items-center justify-content-between gap-2">
                                        <div class="bus-title-item">
                                            <h5 class="text-truncate mb-1 fs-14 fw-semibold">Chicago</h5>
                                            <p class="fs-14 text-default mt-1">09:30 AM</p>
                                        </div>
                                        <div class="dot-line"><span><small class="text-muted">10h 40m</small></span></div>
                                        <div class="bus-title-item">
                                            <h5 class="text-truncate mb-1 fs-14 fw-semibold">Miami</h5>
                                            <p class="fs-14 text-default mt-1">10:40 PM</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                    <div class="d-flex align-items-center">
                                        <img src="{{URL::asset('build/img/users/user-08.jpg')}}" class="avatar avatar-sm rounded-circle" alt="img">
                                        <span class="badge bg-outline-success fs-10 fw-medium ms-2">20 Seats Left</span>
                                    </div>
                                    <h6 class="text-primary"><span class="fs-14 text-default">From </span>$280</h6>
                                </div>
                            </div>
                        </div>
                                    
                        <!-- 2. Elite Ride -->
                        <div class="place-item mb-4 flex-fill bus-grid">
                            <div class="place-img">
                                <a href="{{url('bus-details')}}">
                                    <img src="{{URL::asset('build/img/bus/grid/bus-grid-img-2.jpg')}}" class="img-fluid" alt="img">
                                </a>
                                <div class="fav-item">
                                    <div class="d-flex align-items-center">
                                        <a href="#" class="fav-icon me-2">
                                            <i class="isax isax-heart5"></i>
                                        </a>
                                        <span class="badge bg-indigo">Cheapest</span>
                                    </div>
                                    <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium rounded">4.0</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <h5 class="text-truncate mb-1"><a href="{{url('bus-details')}}">Elite Ride</a></h5>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="avatar avatar-sm me-2"><img src="{{URL::asset('build/img/bus/bus-logo-02.svg')}}"></span>
                                    <p class="fs-14 mb-0 me-2">Ashok Leyland</p>
                                    <p class="fs-14 mb-0"><i class="ti ti-point-filled text-primary me-2"></i>AC Sleeper</p>
                                </div>
                                <div class="date-info p-2 mb-3">
                                    <div class="bus-title d-flex justify-content-between align-items-center">
                                        <div class="bus-title-item">
                                            <h5 class="fs-14 mb-1">Toronto</h5>
                                            <p class="fs-14 text-default">02:25 PM</p>
                                        </div>
                                        <div class="dot-line"><span><small class="text-muted">14h 10m</small></span></div>
                                        <div class="bus-title-item">
                                            <h5 class="fs-14 mb-1">Bangkok</h5>
                                            <p class="fs-14 text-default">04:15 PM</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                    <div class="d-flex align-items-center">
                                        <img src="{{URL::asset('build/img/users/user-09.jpg')}}" class="avatar avatar-sm rounded-circle">
                                        <span class="badge bg-outline-success fs-10 fw-medium ms-2">12 Seats Left</span>
                                    </div>
                                    <h6 class="text-primary"><span class="fs-14 text-default">From </span>$300</h6>
                                </div>
                            </div>
                        </div>
                                    
                        <!-- 3. Urban Glide -->
                        <div class="place-item mb-4 flex-fill bus-grid">
                            <div class="place-img">
                                <a href="{{url('bus-details')}}">
                                    <img src="{{URL::asset('build/img/bus/grid/bus-grid-img-3.jpg')}}" class="img-fluid">
                                </a>
                                <div class="fav-item">
                                    <div class="d-flex align-items-center">
                                        <a href="#" class="fav-icon me-2 selected">
                                            <i class="isax isax-heart5"></i>
                                        </a>
                                        <span class="badge bg-indigo">Cheapest</span>
                                    </div>
                                    <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium rounded">5.0</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <h5 class="mb-1"><a href="{{url('bus-details')}}">Urban Glide</a></h5>
                                <div class="d-flex mb-3">
                                    <span class="avatar avatar-sm me-2"><img src="{{URL::asset('build/img/bus/bus-logo-03.svg')}}"></span>
                                    <p class="fs-14 me-2 mb-0">Volvo</p>
                                    <p class="fs-14"><i class="ti ti-point-filled text-primary me-2"></i>Sleeper</p>
                                </div>

                                <div class="date-info p-2 mb-3">
                                    <div class="bus-title d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="fs-14 mb-1">Dallas</h5>
                                            <p class="fs-14 text-default">04:45 PM</p>
                                        </div>
                                        <div class="dot-line"><span><small class="text-muted">19h 10m</small></span></div>
                                        <div>
                                            <h5 class="fs-14 mb-1">Atlanta</h5>
                                            <p class="fs-14 text-default">08:15 AM</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                    <div class="d-flex align-items-center">
                                        <img src="{{URL::asset('build/img/users/user-10.jpg')}}" class="avatar avatar-sm rounded-circle">
                                        <span class="badge bg-outline-success fs-10 fw-medium ms-2">11 Seats Left</span>
                                    </div>
                                    <h6 class="text-primary"><span class="fs-14 text-default">From </span>$400</h6>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Route Max -->
                        <div class="place-item mb-4 flex-fill bus-grid">
                            <div class="place-img">
                                <a href="{{url('bus-details')}}">
                                    <img src="{{URL::asset('build/img/bus/grid/bus-grid-img-4.jpg')}}" class="img-fluid">
                                </a>
                                <div class="fav-item">
                                    <div class="d-flex align-items-center">
                                        <a href="#" class="fav-icon me-2">
                                            <i class="isax isax-heart5"></i>
                                        </a>
                                        <span class="badge bg-indigo">Cheapest</span>
                                    </div>
                                    <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium rounded">4.0</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <h5 class="mb-1"><a href="{{url('bus-details')}}">Route Max</a></h5>
                                <div class="d-flex mb-3">
                                    <span class="avatar avatar-sm me-2"><img src="{{URL::asset('build/img/bus/bus-logo-01.svg')}}"></span>
                                    <p class="fs-14 me-2 mb-0">Tata</p>
                                    <p class="fs-14 mb-0"><i class="ti ti-point-filled text-primary me-2"></i>Seater</p>
                                </div>
                                <div class="date-info p-2 mb-3">
                                    <div class="bus-title d-flex justify-content-between align-items-center">
                                        <div><h5 class="fs-14 mb-1">New York</h5><p class="fs-14">07:00 AM</p></div>
                                        <div class="dot-line"><span><small class="text-muted">11h 10m</small></span></div>
                                        <div><h5 class="fs-14 mb-1">Boston</h5><p class="fs-14">08:25 PM</p></div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                    <div class="d-flex align-items-center">
                                        <img src="{{URL::asset('build/img/users/user-11.jpg')}}" class="avatar avatar-sm rounded-circle">
                                        <span class="badge bg-outline-success fs-10 fw-medium ms-2">20 Seats Left</span>
                                    </div>
                                    <h6 class="text-primary"><span>From </span>$280</h6>
                                </div>
                            </div>
                        </div>

                        <!-- 5. Trail Star -->
                        <div class="place-item mb-4 flex-fill bus-grid">
                            <div class="place-img">
                                <a href="{{url('bus-details')}}">
                                    <img src="{{URL::asset('build/img/bus/grid/bus-grid-img-5.jpg')}}" class="img-fluid">
                                </a>
                                <div class="fav-item">
                                    <div class="d-flex align-items-center">
                                        <a href="#" class="fav-icon me-2">
                                            <i class="isax isax-heart5"></i>
                                        </a>
                                        <span class="badge bg-indigo">Cheapest</span>
                                    </div>
                                    <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium rounded">5.0</span>
                                </div>
                            </div>
                            <div class="place-content">
                                <h5 class="mb-1"><a href="{{url('bus-details')}}">Trail Star</a></h5>
                                <div class="d-flex mb-3">
                                    <span class="avatar avatar-sm me-2"><img src="{{URL::asset('build/img/bus/bus-logo-01.svg')}}"></span>
                                    <p class="fs-14 me-2 mb-0">Tata</p>
                                    <p class="fs-14 mb-0"><i class="ti ti-point-filled text-primary me-2"></i>AC Sleeper</p>
                                </div>
                                <div class="date-info p-2 mb-3">
                                    <div class="bus-title d-flex justify-content-between align-items-center">
                                        <div><h5 class="mb-1 fs-14">Seattle</h5><p>06:00 PM</p></div>
                                        <div class="dot-line"><span><small>13h 20m</small></span></div>
                                        <div><h5 class="mb-1 fs-14">Denver</h5><p>07:20 AM</p></div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <div class="d-flex align-items-center">
                                        <img src="{{URL::asset('build/img/users/user-12.jpg')}}" class="avatar avatar-sm rounded-circle">
                                        <span class="badge bg-outline-success fs-10 fw-medium ms-2">14 Seats Left</span>
                                    </div>
                                    <h6 class="text-primary"><span>From </span>$510</h6>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- /BUs List -->

            </div>
            <div class="text-center view-all wow fadeInUp">
                <a href="{{url('hotel-grid')}}" class="btn btn-dark d-inline-flex align-items-center">View All Places<i class="isax isax-arrow-right-3 ms-2"></i></a>
            </div>
        </div>
    </section>
    <!-- /Place Section -->

    <!-- Trending Hotels Section -->
    <section class="section trending-hotels-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10 text-center wow fadeInUp" data-wow-delay="0.2s">
                    <div class="section-header text-center mb-4">
                        <h6 class="text-primary fs-14 fw-medium mb-2">Get a glimpse of what's trending now</h6>
                        <h2 class="display-6 mb-2">Discover Amazing Hotels Worldwide</h2>
                        <p class="sub-title">Explore handpicked hotels from around the world with exceptional amenities and unbeatable prices</p>
                    </div>
                </div>
            </div>
            
            <div class="row g-4">
                @forelse($trendingHotels as $hotel)
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="{{ 0.1 * $loop->index }}s">
                    <div class="card border-0 shadow-sm h-100 hotel-trending-card" style="border-radius: 16px; overflow: hidden; transition: transform 0.3s;">
                        <div class="position-relative">
                            <img src="{{ $hotel['image'] ?? $hotel['images'][0] ?? asset('build/img/hotels/hotel-01.jpg') }}" 
                                 alt="{{ $hotel['name'] }}" 
                                 class="card-img-top" style="height: 220px; object-fit: cover;">
                            
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge bg-primary">
                                    <i class="isax isax-star-1 me-1"></i>{{ $hotel['stars'] ?? 4 }} Stars
                                </span>
                            </div>
                            
                            <div class="position-absolute top-0 end-0 m-3">
                                <button class="btn btn-light btn-sm rounded-circle" style="width: 36px; height: 36px;">
                                    <i class="isax isax-heart"></i>
                                </button>
                            </div>
                            
                            <div class="position-absolute bottom-0 start-0 end-0 p-3" style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                                <div class="d-flex justify-content-between align-items-end">
                                    <div>
                                        <h5 class="text-white mb-1">{{ $hotel['name'] }}</h5>
                                        <p class="text-white-50 mb-0"><i class="isax isax-location me-1"></i>{{ $hotel['location'] }}</p>
                                    </div>
                                    <div class="text-end">
                                        @if(isset($hotel['price']) && $hotel['price'])
                                            <p class="text-white-50 mb-0 small">from</p>
                                            <span class="badge bg-success fs-14">${{ number_format($hotel['price']) }}</span>
                                            <p class="text-white-50 mb-0 small">/night</p>
                                        @else
                                            <span class="badge bg-secondary fs-12">Price on request</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-warning text-dark me-2">{{ $hotel['rating'] }}</span>
                                    <span class="text-muted small">({{ $hotel['reviews'] }} reviews)</span>
                                </div>
                                <span class="text-muted small"><i class="isax isax-location me-1"></i>{{ $hotel['distance_from_center'] ?? 'Near center' }}</span>
                            </div>
                            
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @foreach(array_slice($hotel['amenities'] ?? ['wifi', 'pool', 'parking'], 0, 4) as $amenity)
                                <span class="badge bg-light text-dark">
                                    @if($amenity == 'wifi')
                                        <i class="isax isax-wifi me-1"></i>WiFi
                                    @elseif($amenity == 'pool')
                                        <i class="isax isax-drop me-1"></i>Pool
                                    @elseif($amenity == 'parking')
                                        <i class="isax isax-car me-1"></i>Parking
                                    @elseif($amenity == 'gym')
                                        <i class="isax isax-weight me-1"></i>Gym
                                    @elseif($amenity == 'spa')
                                        <i class="isax isax-lovely me-1"></i>Spa
                                    @elseif($amenity == 'restaurant')
                                        <i class="isax isax-coffee me-1"></i>Restaurant
                                    @else
                                        {{ ucfirst($amenity) }}
                                    @endif
                                </span>
                                @endforeach
                            </div>
                            
                            @php
                                $defaultCheckin = now()->addDays(7)->format('Y-m-d');
                                $defaultCheckout = now()->addDays(9)->format('Y-m-d');
                            @endphp
                            <a href="{{ route('hotel-grid', ['destination' => $hotel['city_name'] ?? explode(',', $hotel['location'])[0], 'destination_iata' => $hotel['city_code'] ?? '', 'checkin' => $defaultCheckin, 'checkout' => $defaultCheckout, 'adults' => 2, 'rooms' => 1]) }}" 
                               class="btn btn-outline-primary w-100">
                                <i class="isax isax-search-normal me-2"></i>View Hotels
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="isax isax-building-4 text-muted" style="font-size: 64px;"></i>
                    <p class="text-muted mt-3">No trending hotels available at the moment</p>
                </div>
                @endforelse
            </div>
            
            <div class="text-center mt-5 wow fadeInUp">
                <a href="{{ route('hotels') }}" class="btn btn-primary d-inline-flex align-items-center">
                    <i class="isax isax-building-4 me-2"></i>Explore All Hotels
                </a>
            </div>
        </div>
    </section>
    <!-- /Trending Hotels Section -->

    <!-- Handpicked Villas & Airbnbs Section -->
    <section class="villas-deals-section">
        <div class="container">
            <div class="advertisement">
                <div class="ad-container">
                    <div class="ad-label" style="color: #f4a261;">Handpicked Stays</div>
                </div>
            </div>
        </div>

        <div class="villas-carousel-wrapper">
            @php
                $hasVillas = isset($featuredVillas) && $featuredVillas->count() > 0;
                $villaCollection = $hasVillas ? $featuredVillas : collect();
                
                // Chunk villas into slides: 3 tiles per slide (1 big + 2 small)
                $villaChunks = $villaCollection->chunk(3);
            @endphp

            @if($villaChunks->isNotEmpty())
                <div class="villas-carousel" id="villas-carousel">
                    <div class="strip">
                        @foreach($villaChunks as $chunkIndex => $chunk)
                            @php
                                // All slides use big-left layout for consistency
                                $bigOnLeft = true;
                            @endphp
                            <div class="slide" data-index="{{ $chunkIndex }}" data-tiles="{{ $chunk->count() }}">
                                @foreach($chunk as $villa)
                                    @php
                                        // First tile (index 0) is the big one
                                        $tileIndex = $loop->index;
                                        $isBig = ($tileIndex === 0);
                                        
                                        // Get villa image
                                        $villaImage = null;
                                        if (is_array($villa->images) && !empty($villa->images)) {
                                            $villaImage = $villa->images[0];
                                        } elseif ($villa->image) {
                                            $villaImage = $villa->image;
                                        }
                                        
                                        if (!$villaImage) {
                                            $villaImage = 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80';
                                        }
                                        
                                        // Use slug-based route for SEO-friendly URLs
                                        $villaUrl = route('stays.show', $villa);
                                        
                                        // Grid positioning for small tiles
                                        // When big is on left: small tiles go to column 2, rows 1 and 2
                                        // When big is on right: small tiles go to column 1, rows 1 and 2
                                        $gridStyle = '';
                                        if (!$isBig) {
                                            $smallTileColumn = $bigOnLeft ? 2 : 1;
                                            $smallTileRow = $tileIndex; // 1 or 2
                                            $gridStyle = 'grid-column: ' . $smallTileColumn . '; grid-row: ' . $smallTileRow . ';';
                                        }
                                    @endphp

                                        <div class="villa-tile {{ $isBig ? ($bigOnLeft ? 'big-left' : 'big-right') : '' }}" style="{{ $gridStyle }}">
                                            <a href="{{ $villaUrl }}" class="link" title="{{ $villa->name }}">
                                                <img src="{{ $villaImage }}" 
                                                     alt="{{ $villa->name }}" 
                                                     class="villa-image"
                                                     loading="lazy"
                                                     decoding="async"
                                                     onerror="this.src='https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80'">
                                                <div class="cover"></div>
                                                
                                                <!-- Ranking Badge -->
                                                @if($villa->ranking)
                                                <div class="villa-ranking">
                                                    <span>#{{ $villa->ranking }}</span>
                                                </div>
                                                @endif
                                                
                                                <!-- Property Type Badge -->
                                                <div class="villa-type-badge {{ $villa->property_type === 'airbnb' ? 'airbnb' : 'villa' }}">
                                                    <i class="isax isax-{{ $villa->property_type === 'airbnb' ? 'home-2' : 'building' }}"></i>
                                                    {{ ucfirst($villa->property_type) }}
                                                </div>
                                                
                                                <!-- Favorite Icon -->
                                                <div class="villa-favorite">
                                                    <i class="isax isax-heart5"></i>
                                                    <span>{{ number_format($villa->saved_count) }}</span>
                                                </div>
                                                
                                                <div class="villa-tile-content">
                                                    <!-- Country Label -->
                                                    <div class="villa-country">{{ $villa->country }}</div>
                                                    
                                                    <div class="inner">
                                                        <!-- Villa Name -->
                                                        <div class="villa-name">{{ Str::limit($villa->name, $isBig ? 40 : 25) }}</div>
                                                        
                                                        <!-- Location -->
                                                        <p class="villa-location">
                                                            <i class="isax isax-location"></i> {{ $villa->city }}
                                                        </p>
                                                        
                                                        <!-- Rating -->
                                                        <div class="villa-rating">
                                                            @for($i = 0; $i < 5; $i++)
                                                                <i class="isax isax-star{{ $i < round($villa->rating / 2) ? '5' : '1' }}"></i>
                                                            @endfor
                                                            <span class="rating-score">{{ number_format($villa->rating, 1) }}</span>
                                                        </div>
                                                        
                                                        <!-- Room Info (only on big tiles) -->
                                                        @if($isBig && ($villa->bedrooms || $villa->bathrooms))
                                                        <div class="villa-amenities">
                                                            @if($villa->bedrooms)
                                                            <span><i class="isax isax-status"></i> {{ $villa->bedrooms }} Beds</span>
                                                            @endif
                                                            @if($villa->bathrooms)
                                                            <span><i class="isax isax-drop"></i> {{ $villa->bathrooms }} Baths</span>
                                                            @endif
                                                        </div>
                                                        @endif
                                                        
                                                        <!-- Price -->
                                                        <div class="villa-price">
                                                            <span class="price-prefix">from</span>
                                                            <span class="price-amount">${{ number_format($villa->price) }}</span>
                                                            <span class="price-suffix">/night</span>
                                                        </div>
                                                        
                                                        <!-- CTA Button -->
                                                        <span class="btn normal function mt-2">View Details</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                        <div class="prev">&#10094;</div>
                        <div class="next">&#10095;</div>
                    </div>
            @else
                <!-- Fallback when no villas -->
                <div class="text-center py-5">
                    <i class="isax isax-home-2 text-muted" style="font-size: 64px;"></i>
                    <h5 class="mt-3">Coming Soon</h5>
                    <p class="text-muted">Our experts are curating the best villas and Airbnbs for you.</p>
                </div>
            @endif
        </div>

        <div class="container">
            <div class="text-center mt-4">
                <a href="{{ url('villas') }}" class="btn btn-warning btn-lg rounded-pill px-5">
                    View All Properties <i class="isax isax-arrow-right-3 ms-2"></i>
                </a>
            </div>
            <div class="horizontal-divider"></div>
        </div>
    </section>
    <!-- /Handpicked Villas & Airbnbs Section -->
    <!-- Video Section -->
    @php
        $videoUrl = Setting::getValue('video_video_url', '');
        $videoBgImage = Setting::getValue('video_bg_image');
    @endphp
    @if(!empty($videoUrl))
    <div class="video-wrap" @if($videoBgImage) style="background-image: url('{{ asset('storage/' . $videoBgImage) }}');" @endif>
        <a class="video-btn video-effect" data-fancybox="" href="{{ $videoUrl }}"><i class="isax isax-play5"></i></a>
    </div>
    @endif
    <!-- /Video Section -->

    <!-- Partners Section (Airline Logos) -->
    <style>
        .airline-text-logo {
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 8px 16px;
            border-radius: 6px;
            white-space: nowrap;
            max-width: 140px;
            overflow: hidden;
            text-overflow: ellipsis;
            text-decoration: none;
            border: 1px solid #dee2e6;
            transition: all 0.3s ease;
        }
        .airline-text-logo:hover {
            background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        a .airline-text-logo {
            color: #333;
        }
        a:hover .airline-text-logo {
            color: #0d6efd;
        }
    </style>
    @php
        // The fallback used to point at build/img/bg/client-bg.jpg, which is not
        // in the repository, so the section always logged a 404. Use an existing
        // asset when no background has been uploaded.
        $clientBg = Setting::getValue('client_section_bg')
            ? asset('storage/' . Setting::getValue('client_section_bg'))
            : asset('build/img/bg/testimonial-bg-01.png');
    @endphp
    <section class="section client-section" style="background-image: url('{{ $clientBg }}'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 text-center wow fadeInUp" data-wow-delay="0.2s">
                    <h6 class="fs-16 fw-medium mb-4">1000s of Travel Deals — Flights, Hotels, Tours & Beyond</h6>
                </div>
            </div>
            <div class="owl-carousel client-slider">
                @if(isset($partners) && $partners->count() > 0)
                    @foreach($partners as $partner)
                        <div class="client-img">
                            @if($partner->website_url)
                                <a href="{{ $partner->website_url }}" target="_blank" rel="noopener noreferrer" title="{{ $partner->name }}">
                                    @if($partner->logo)
                                        <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" style="max-height: 40px; max-width: 120px; object-fit: contain;">
                                    @else
                                        <span class="airline-text-logo">{{ $partner->name }}</span>
                                    @endif
                                </a>
                            @else
                                @if($partner->logo)
                                    <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" title="{{ $partner->name }}" style="max-height: 40px; max-width: 120px; object-fit: contain;">
                                @else
                                    <span class="airline-text-logo">{{ $partner->name }}</span>
                                @endif
                            @endif
                        </div>
                    @endforeach
                @else
                    {{-- Fallback static logos if no partners in database --}}
                    <div class="client-img">
                        <img src="{{URL::asset('build/img/clients/client-01.svg')}}" alt="Partner" style="max-height: 40px; max-width: 120px; object-fit: contain;">
                    </div>
                    <div class="client-img">
                        <img src="{{URL::asset('build/img/clients/client-02.svg')}}" alt="Partner" style="max-height: 40px; max-width: 120px; object-fit: contain;">
                    </div>
                    <div class="client-img">
                        <img src="{{URL::asset('build/img/clients/client-03.svg')}}" alt="Partner" style="max-height: 40px; max-width: 120px; object-fit: contain;">
                    </div>
                    <div class="client-img">
                        <img src="{{URL::asset('build/img/clients/client-04.svg')}}" alt="Partner" style="max-height: 40px; max-width: 120px; object-fit: contain;">
                    </div>
                    <div class="client-img">
                        <img src="{{URL::asset('build/img/clients/client-05.svg')}}" alt="Partner" style="max-height: 40px; max-width: 120px; object-fit: contain;">
                    </div>
                    <div class="client-img">
                        <img src="{{URL::asset('build/img/clients/client-06.svg')}}" alt="Partner" style="max-height: 40px; max-width: 120px; object-fit: contain;">
                    </div>
                    <div class="client-img">
                        <img src="{{URL::asset('build/img/clients/client-07.svg')}}" alt="Partner" style="max-height: 40px; max-width: 120px; object-fit: contain;">
                    </div>
                @endif
            </div>
        </div>
    </section>
    <!-- /Partners Section -->

    <!-- Marketing Banner Section (App Download / Promotions) -->
    @if(isset($marketingBanner) && $marketingBanner)
    <section class="section marketing-banner-section position-relative overflow-hidden" style="background: linear-gradient(135deg, #CF3425 0%, #9B1E14 100%); min-height: 300px;">
        @if($marketingBanner->background_image_url)
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background-image: url('{{ $marketingBanner->background_image_url }}'); background-size: cover; background-position: center;"></div>
        @endif
        <div class="container position-relative py-5">
            <div class="row align-items-center">
                <div class="col-lg-7 text-white mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-3 display-5 wow fadeInUp" data-wow-delay="0.1s">{{ $marketingBanner->title }}</h2>
                    
                    @if($marketingBanner->feature_tags && count($marketingBanner->feature_tags) > 0)
                    <div class="d-flex flex-wrap gap-3 mb-4 wow fadeInUp" data-wow-delay="0.2s">
                        @foreach($marketingBanner->feature_tags as $tag)
                        <span class="d-inline-flex align-items-center">
                            <i class="fas fa-check-circle me-2 text-success"></i>
                            <span class="fw-medium">{{ $tag }}</span>
                        </span>
                        @endforeach
                    </div>
                    @endif
                    
                    @if($marketingBanner->subtitle)
                    <p class="mb-4 fs-5 opacity-90 wow fadeInUp" data-wow-delay="0.3s">{{ $marketingBanner->subtitle }}</p>
                    @endif
                    
                    <div class="d-flex flex-wrap align-items-center gap-4 wow fadeInUp" data-wow-delay="0.4s">
                        @if($marketingBanner->qr_code_image_url)
                        <div class="qr-code-wrapper bg-white rounded p-2" style="width: 120px; height: 120px;">
                            <img src="{{ $marketingBanner->qr_code_image_url }}" alt="QR Code" class="w-100 h-100 object-fit-contain">
                        </div>
                        @endif
                        
                        <div class="d-flex flex-column">
                            @if($marketingBanner->stats && count($marketingBanner->stats) > 0)
                            <div class="d-flex gap-4 mb-3">
                                @foreach($marketingBanner->stats as $stat)
                                <div class="text-center border-end pe-4" style="border-color: rgba(255,255,255,0.3) !important;">
                                    <div class="fw-bold fs-3">{{ $stat['value'] }}</div>
                                    <div class="small opacity-75">{{ $stat['label'] }}</div>
                                </div>
                                @endforeach
                            </div>
                            @endif
                            
                            @if($marketingBanner->app_store_url || $marketingBanner->google_play_url)
                            <div class="d-flex gap-2">
                                @if($marketingBanner->app_store_url)
                                <a href="{{ $marketingBanner->app_store_url }}" target="_blank" rel="noopener" class="app-store-btn">
                                    <img src="{{ asset('build/img/icons/app-store.svg') }}" alt="App Store" style="height: 40px;" 
                                         onerror="this.outerHTML='<span class=\'btn btn-dark btn-sm\'><i class=\'fab fa-apple me-2\'></i>App Store</span>'">
                                </a>
                                @endif
                                @if($marketingBanner->google_play_url)
                                <a href="{{ $marketingBanner->google_play_url }}" target="_blank" rel="noopener" class="google-play-btn">
                                    <img src="{{ asset('build/img/icons/google-play.svg') }}" alt="Google Play" style="height: 40px;"
                                         onerror="this.outerHTML='<span class=\'btn btn-dark btn-sm\'><i class=\'fab fa-google-play me-2\'></i>Google Play</span>'">
                                </a>
                                @endif
                            </div>
                            @endif
                            
                            @if($marketingBanner->qr_code_text)
                            <p class="small mt-2 mb-0 opacity-75">{{ $marketingBanner->qr_code_text }}</p>
                            @endif
                        </div>
                    </div>
                    
                    @if($marketingBanner->cta_text && $marketingBanner->cta_url)
                    <div class="mt-4 wow fadeInUp" data-wow-delay="0.5s">
                        <a href="{{ $marketingBanner->cta_url }}" class="btn btn-light btn-lg px-4">
                            {{ $marketingBanner->cta_text }}
                            <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                    @endif
                </div>
                
                @if($marketingBanner->side_image_url)
                <div class="col-lg-5 wow fadeInRight" data-wow-delay="0.3s">
                    <div class="marketing-side-image position-relative">
                        <img src="{{ $marketingBanner->side_image_url }}" alt="{{ $marketingBanner->title }}" 
                             class="img-fluid rounded-4 shadow-lg" style="max-height: 350px; object-fit: cover;">
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
    @else
    <!-- Default Marketing Banner (when no active banner) -->
    <section class="section marketing-banner-section position-relative overflow-hidden" style="background: linear-gradient(135deg, #CF3425 0%, #9B1E14 100%); min-height: 250px;">
        <div class="container position-relative py-5">
            <div class="row align-items-center justify-content-center text-center">
                <div class="col-lg-8 text-white">
                    <h2 class="fw-bold mb-3 display-5">Download Our Travel App</h2>
                    <p class="mb-4 fs-5 opacity-90">Get exclusive deals and book your trips on the go</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" class="btn btn-light btn-lg">
                            <i class="fab fa-apple me-2"></i>App Store
                        </a>
                        <a href="#" class="btn btn-outline-light btn-lg">
                            <i class="fab fa-google-play me-2"></i>Google Play
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif
    <!-- /Marketing Banner Section -->

    <!-- Update Section -->
    <section class="update-section">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="update-sec">
                    <div class="section-header text-center">
                        <h2 class="mb-2">Need <span class="text-primary text-decoration-underline">Help?</span></h2>
                        <p class="sub-title">Find answers to common questions about flights, hotels, bookings, and more</p>
                    </div>
                        <form action="{{ url('faq') }}" method="GET" class="help-search-form">
                            <div class="input-group justify-content-center mx-auto position-relative">
                                <span class="input-group-text px-3"><i class="isax isax-search-normal-1"></i></span>
                                <input type="text" name="q" id="help-search-input" class="form-control" placeholder="Search for answers..." autocomplete="off">
                                <button type="submit" class="btn btn-primary"><i class="isax isax-search-normal me-2"></i>Search</button>
                                <!-- Auto-suggest dropdown -->
                                <div id="help-suggestions" class="help-suggestions-dropdown"></div>
                            </div>
                        </form>
                        <div class="popular-help-topics mt-3 text-center">
                            <span class="text-muted small">Popular topics: </span>
                            <a href="{{ url('faq?q=baggage') }}" class="badge bg-light text-dark me-1">Baggage</a>
                            <a href="{{ url('faq?q=unaccompanied+minors') }}" class="badge bg-light text-dark me-1">Unaccompanied Minors</a>
                            <a href="{{ url('faq?q=pets') }}" class="badge bg-light text-dark me-1">Traveling with Pets</a>
                            <a href="{{ url('faq?q=refund') }}" class="badge bg-light text-dark me-1">Refunds</a>
                            <a href="{{ url('faq?q=check-in') }}" class="badge bg-light text-dark me-1">Check-in</a>
                        </div>
                        <div class="update-bg">
                            <img src="{{ Setting::getValue('update_section_bg') ? asset('storage/' . Setting::getValue('update_section_bg')) : asset('build/img/bg/update-bg.png') }}" alt="img">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Update Section -->

    <!-- FAQ Section -->
    <section class="faq-section section">
        <div class="container">
            <div class="faq-sec">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-10 text-center wow fadeInUp" data-wow-delay="0.2s">
                    <div class="section-header text-center">
                        <h2 class="mb-2">{!! App\Models\SectionSetting::getValue('index', 'faq', 'title', 'Frequently Asked <span class="text-primary  text-decoration-underline">Questions</span>') !!}</h2>
                        <p class="sub-title">{!! App\Models\SectionSetting::getValue('index', 'faq', 'description', 'Miles Montego, a tour operator specializing in dream destinations, offers a variety of benefits for travelers.') !!}</p>
                    </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="accordion accordion-flush" id="accordionFaq">
                            @forelse($faqs ?? [] as $index => $faq)
                            <div class="accordion-item {{ $index === 0 ? 'show' : '' }} mb-3 pb-3 wow fadeInUp" data-wow-delay="{{ 0.2 + ($index * 0.2) }}s">
                                <h2 class="accordion-header">
									<button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-{{ $faq->id }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="faq-collapse-{{ $faq->id }}">
										{{ $faq->question }}
									</button>
								</h2>
                                <div id="faq-collapse-{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#accordionFaq">
                                    <div class="accordion-body">
                                        {!! nl2br($faq->answer) !!}
                                    </div>
                                </div>
                            </div>
                            @empty
                            {{-- Fallback static FAQs if no database entries --}}
                            <div class="accordion-item show mb-3 pb-3 wow fadeInUp" data-wow-delay="0.2s">
                                <h2 class="accordion-header">
									<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapseOne" aria-expanded="false" aria-controls="faq-collapseOne">
										What types of tours do you offer?
									</button>
								</h2>
                                <div id="faq-collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionFaq">
                                    <div class="accordion-body">
                                        <p class="mb-0">We offer a wide range of tours, including cultural, adventure, luxury, and customized itineraries.</p>
                                        <p>Popular destinations include Europe, Africa (e.g., Morocco), and more.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item mb-3 pb-3 wow fadeInUp" data-wow-delay="0.4s">
                                <h2 class="accordion-header">
									 <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapsetwo" aria-expanded="false" aria-controls="faq-collapsetwo">
										Are the tours customizable?
								  </button>
								</h2>
                                <div id="faq-collapsetwo" class="accordion-collapse collapse" data-bs-parent="#accordionFaq">
                                    <div class="accordion-body">
                                        <p>Yes! We offer customized itineraries tailored to your preferences, budget, and travel dates.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item mb-3 pb-3 wow fadeInUp" data-wow-delay="0.6s">
                                <h2 class="accordion-header">
									  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapsthree" aria-expanded="false" aria-controls="faq-collapsthree">
										What safety measures do you follow?
									  </button>
								</h2>
                                <div id="faq-collapsthree" class="accordion-collapse collapse" data-bs-parent="#accordionFaq">
                                    <div class="accordion-body">
                                        <p>We prioritize your safety with vetted guides, secure transportation, and 24/7 support during your trip.</p>
                                    </div>
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /FAQ Section -->

    <!-- Popular with Travellers Section -->
    <section class="section popular-travellers-section pt-0">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10 text-center wow fadeInUp" data-wow-delay="0.2s">
                    <div class="section-header text-center">
                        <h2 class="mb-2">Popular with travellers from <span class="text-primary text-decoration-underline user-country-name">your area</span></h2>
                        <p class="sub-title">Discover recommended destinations, hotels, villas, and stays based on your location</p>
                    </div>
                </div>
            </div>
            
            <!-- Tab Navigation -->
            <div class="row justify-content-center mb-4">
                <div class="col-xl-10">
                    <ul class="nav nav-pills traveller-tabs justify-content-center flex-wrap gap-2" id="travellerTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="domestic-cities-tab" data-bs-toggle="pill" data-bs-target="#domestic-cities" type="button" role="tab" aria-controls="domestic-cities" aria-selected="true">
                                <i class="isax isax-building-4 me-2"></i>Domestic Cities
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="international-cities-tab" data-bs-toggle="pill" data-bs-target="#international-cities" type="button" role="tab" aria-controls="international-cities" aria-selected="false">
                                <i class="isax isax-global me-2"></i>International Cities
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="hotels-tab" data-bs-toggle="pill" data-bs-target="#hotels-content" type="button" role="tab" aria-controls="hotels-content" aria-selected="false">
                                <i class="isax isax-building me-2"></i>Hotels
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="villas-tab" data-bs-toggle="pill" data-bs-target="#villas-content" type="button" role="tab" aria-controls="villas-content" aria-selected="false">
                                <i class="isax isax-house-2 me-2"></i>Villas
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="airbnbs-tab" data-bs-toggle="pill" data-bs-target="#airbnbs-content" type="button" role="tab" aria-controls="airbnbs-content" aria-selected="false">
                                <i class="isax isax-home me-2"></i>Airbnbs
                            </button>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="tab-content" id="travellerTabsContent">
                <!-- Domestic Cities Tab -->
                <div class="tab-pane fade show active" id="domestic-cities" role="tabpanel" aria-labelledby="domestic-cities-tab">
                    <div class="row traveller-destinations-grid" id="domestic-cities-list">
                        <div class="col-12 text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Loading domestic destinations...</p>
                        </div>
                    </div>
                </div>

                <!-- International Cities Tab -->
                <div class="tab-pane fade" id="international-cities" role="tabpanel" aria-labelledby="international-cities-tab">
                    <div class="row traveller-destinations-grid" id="international-cities-list">
                        <div class="col-12 text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Loading international destinations...</p>
                        </div>
                    </div>
                </div>

                <!-- Hotels Tab -->
                <div class="tab-pane fade" id="hotels-content" role="tabpanel" aria-labelledby="hotels-tab">
                    <div class="row traveller-destinations-grid" id="hotels-list">
                        <div class="col-12 text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Loading recommended hotels...</p>
                        </div>
                    </div>
                </div>

                <!-- Villas Tab -->
                <div class="tab-pane fade" id="villas-content" role="tabpanel" aria-labelledby="villas-tab">
                    <div class="row traveller-destinations-grid" id="villas-list">
                        <div class="col-12 text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Loading recommended villas...</p>
                        </div>
                    </div>
                </div>

                <!-- Airbnbs Tab -->
                <div class="tab-pane fade" id="airbnbs-content" role="tabpanel" aria-labelledby="airbnbs-tab">
                    <div class="row traveller-destinations-grid" id="airbnbs-list">
                        <div class="col-12 text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Loading recommended Airbnbs...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links Footer -->
            <div class="row mt-4 pt-3 border-top">
                <div class="col-12">
                    <div class="traveller-quick-links text-center">
                        <span class="text-muted me-2">Quick links:</span>
                        <a href="{{ url('hotels') }}" class="badge bg-light text-dark me-2 mb-2">Hotels</a>
                        <a href="{{ url('flights') }}" class="badge bg-light text-dark me-2 mb-2">Flights</a>
                        <a href="{{ url('tours') }}" class="badge bg-light text-dark me-2 mb-2">Tours</a>
                        <a href="{{ url('car-rentals') }}" class="badge bg-light text-dark me-2 mb-2">Car Rentals</a>
                        <a href="{{ url('destinations') }}" class="badge bg-light text-dark me-2 mb-2">All Destinations</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Popular with Travellers Section -->

    <!-- Support Section -->
    <section class="support-section bg-primary py-4">
        <div class="container">
            <div class="d-flex justify-content-center align-items-center">
                <a href="#search-form" class="text-white text-decoration-none d-flex align-items-center planning-link" onclick="scrollToSearch(event)" style="font-size: 1.75rem; font-weight: 600;">
                    <span>Where To Next?</span>
                    <i class="isax isax-arrow-up-2 ms-3" style="font-size: 2rem;"></i>
                </a>
            </div>
        </div>
    </section>
    <script>
        function scrollToSearch(e) {
            e.preventDefault();
            const heroSection = document.querySelector('.hero-section');
            if (heroSection) {
                heroSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
    </script>
    <style>
        .planning-link {
            transition: all 0.3s ease;
        }
        .planning-link:hover {
            transform: translateY(-3px);
            text-shadow: 0 2px 10px rgba(255,255,255,0.3);
        }
        .planning-link i {
            animation: bounce-up 1.5s infinite;
        }
        @keyframes bounce-up {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
    </style>
    <!-- /Support Section -->
    
    <!-- ========================
        End Page Content
    ========================= -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========================================
    // Initialize Date Pickers with Constraints
    // ========================================
    function initDatePickers() {
        const today = moment().startOf('day');

        console.log('Date picker initialization:', {
            today: today.format('YYYY-MM-DD')
        });

        $('.datetimepicker').each(function() {
            const $el = $(this);
            const inputValue = $el.val();
            const hasValue = inputValue && inputValue.trim() !== '';

            const options = {
                format: 'YYYY-MM-DD',
                // minDate removed to allow selecting past dates
                maxDate: false,
                // Do not force a default date; if input has a value use it, otherwise leave empty
                defaultDate: hasValue ? moment(inputValue, 'YYYY-MM-DD') : false,
                useCurrent: false,
                stepping: 1,
                ignoreReadonly: true,
                sideBySide: false,
                showTodayButton: true,
                showClear: false,
                showClose: true,
                widgetPositioning: {
                    horizontal: 'auto',
                    vertical: 'auto'
                },
                keepInvalid: false,
                debug: false,
                daysOfWeekDisabled: [],
                disabledDates: false,
                enabledDates: false,
                viewMode: 'days',
                toolbarPlacement: 'default',
                extraFormats: ['YYYY-MM-DD', 'YYYY/MM/DD', 'DD-MM-YYYY', 'DD/MM/YYYY', 'MM-DD-YYYY', 'MM/DD/YYYY']
            };

            $el.datetimepicker(options);
        });

        // Datepicker opened: enforce a dynamic minDate.
        // - If the input has no prior value, prevent selecting dates before today.
        // - If the input already contains a past date, allow that date but prevent selecting dates earlier than it.
        // Helper: check if this is a flight date picker (we want the dual-month view for flights)
        function isFlightDatePicker($el) {
            return $el.hasClass('departure-date') ||
                   $el.hasClass('return-date') ||
                   $el.hasClass('multi-departure-date') ||
                   $el.hasClass('multi-departure-date-2');
        }

        // Dual calendar state
        let dualMonthState = {
            firstMonth: null,
            secondMonth: null,
            $el: null,
            picker: null,
            isClosing: false
        };

        // Global click handler for dual calendar date selection (using capture to get events first)
        document.addEventListener('click', function(e) {
            // Only handle if we have an active dual calendar
            if (!dualMonthState.picker || !dualMonthState.$el) return;
            
            const $target = $(e.target);
            
            // Check if clicked on a day cell
            if ($target.is('td.day:not(.disabled):not(.old)')) {
                const $wrapper = $target.closest('.month-wrapper');
                if ($wrapper.length === 0) return;
                
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                
                if (dualMonthState.isClosing) return;
                
                dualMonthState.isClosing = true;
                
                const dayNum = parseInt($target.text());
                let selectedDate;
                
                if ($wrapper.hasClass('first-month')) {
                    selectedDate = dualMonthState.firstMonth.clone().date(dayNum);
                } else if ($wrapper.hasClass('second-month')) {
                    selectedDate = dualMonthState.secondMonth.clone().date(dayNum);
                } else {
                    dualMonthState.isClosing = false;
                    return;
                }
                
                // Set value
                dualMonthState.$el.val(selectedDate.format('YYYY-MM-DD'));
                dualMonthState.$el.data('hasValue', true);
                
                // Remove widget from DOM
                dualMonthState.$el.blur();
                $('.bootstrap-datetimepicker-widget').remove();
                $('.calendar-footer').remove();
                
                // Reset state after delay
                setTimeout(function() {
                    dualMonthState.firstMonth = null;
                    dualMonthState.secondMonth = null;
                    dualMonthState.$el = null;
                    dualMonthState.picker = null;
                    dualMonthState.isClosing = false;
                }, 150);
            }
        }, true); // true = capture phase

        // Create a month calendar table
        function createMonthCalendar(monthDate, picker, position) {
            const startOfMonth = monthDate.clone().startOf('month');
            const startDay = startOfMonth.day(); // 0 = Sunday
            const daysInMonth = monthDate.daysInMonth();
            const monthName = monthDate.format('MMMM YYYY');

            let html = '<table class="table-condensed">';
            html += '<thead>';
            html += '<tr>';
            
            // Only show prev arrow on first month, next arrow on second month
            if (position === 'first') {
                html += '<th class="prev" data-action="previous"><span class="fa fa-chevron-left"></span></th>';
            } else {
                html += '<th class="prev disabled"></th>';
            }
            
            html += '<th class="picker-switch" colspan="5">' + monthName + '</th>';
            
            if (position === 'second') {
                html += '<th class="next" data-action="next"><span class="fa fa-chevron-right"></span></th>';
            } else {
                html += '<th class="next disabled"></th>';
            }
            
            html += '</tr>';
            html += '<tr>';
            ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'].forEach(day => {
                html += '<th class="dow">' + day + '</th>';
            });
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';

            let dayCount = 1;
            const minDate = picker.minDate();
            
            for (let week = 0; week < 6; week++) {
                html += '<tr>';
                for (let dayOfWeek = 0; dayOfWeek < 7; dayOfWeek++) {
                    if ((week === 0 && dayOfWeek < startDay) || dayCount > daysInMonth) {
                        html += '<td class="day old"></td>';
                    } else {
                        const currentDate = monthDate.clone().date(dayCount);
                        let classes = 'day';
                        
                        // Check if date is before minDate
                        if (minDate && currentDate.isBefore(minDate, 'day')) {
                            classes += ' disabled';
                        }
                        
                        // Check if it's today
                        if (currentDate.isSame(moment(), 'day')) {
                            classes += ' today';
                        }

                        html += '<td class="' + classes + '" data-day="' + dayCount + '" data-date="' + currentDate.format('YYYY-MM-DD') + '">' + dayCount + '</td>';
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

        // Function to add a second month calendar to the widget
        function addSecondMonthToCalendar($el, picker) {
            const $widget = $('.bootstrap-datetimepicker-widget:visible');
            if ($widget.length === 0) return;

            // Check if already has dual month
            if ($widget.hasClass('dual-month-calendar')) return;

            $widget.addClass('dual-month-calendar');

            // Get the current datepicker-days container
            const $daysView = $widget.find('.datepicker-days');
            if ($daysView.length === 0) return;

            // Always start from the current month (today) for consistent UX
            // This prevents issues where selecting a future month date causes
            // the calendar to restart from that month on next open
            const currentViewDate = moment().startOf('month');
            const nextMonth = currentViewDate.clone().add(1, 'month');
            
            // Update picker's view date to match
            picker.viewDate(currentViewDate.clone());

            // Store state for navigation
            dualMonthState.firstMonth = currentViewDate.clone();
            dualMonthState.secondMonth = nextMonth.clone();
            dualMonthState.$el = $el;
            dualMonthState.picker = picker;

            // Create both month calendars
            const $firstMonth = createMonthCalendar(currentViewDate, picker, 'first');
            const $secondMonth = createMonthCalendar(nextMonth, picker, 'second');

            // Get the existing table
            const $existingTable = $daysView.find('table').first();
            if ($existingTable.length === 0) return;

            // Create a container for both months
            const $dualContainer = $('<div class="dual-month-container"></div>');
            
            const $firstMonthWrapper = $('<div class="month-wrapper first-month"></div>');
            $firstMonthWrapper.append($firstMonth);
            
            const $secondMonthWrapper = $('<div class="month-wrapper second-month"></div>');
            $secondMonthWrapper.append($secondMonth);

            $dualContainer.append($firstMonthWrapper);
            $dualContainer.append($secondMonthWrapper);

            // Replace the original table with the dual container
            $existingTable.replaceWith($dualContainer);

            // Add footer with Today and Done buttons
            const $footerWrapper = $('<div class="calendar-footer"></div>');
            const $todayBtn = $('<button type="button" class="calendar-today-btn">Today</button>');
            const $doneBtn = $('<button type="button" class="calendar-done-btn">Done</button>');
            $footerWrapper.append($todayBtn);
            $footerWrapper.append($doneBtn);
            $dualContainer.after($footerWrapper);
            
            // Handle Today button click
            $todayBtn.on('click', function(e) {
                e.stopPropagation();
                e.preventDefault();
                const todayDate = moment();
                picker.date(todayDate);
                $el.val(todayDate.format('YYYY-MM-DD'));
                picker.hide();
            });
            
            // Handle Done button click
            $doneBtn.on('click', function(e) {
                e.stopPropagation();
                e.preventDefault();
                picker.hide();
            });

            // Handle navigation - Previous on first month
            $firstMonthWrapper.on('click', 'th.prev', function(e) {
                e.stopPropagation();
                e.preventDefault();
                navigateDualCalendar(-1);
            });

            // Handle navigation - Next on second month
            $secondMonthWrapper.on('click', 'th.next', function(e) {
                e.stopPropagation();
                e.preventDefault();
                navigateDualCalendar(1);
            });

            // Handle date clicks on first month
            $firstMonthWrapper.on('click', 'td.day:not(.disabled):not(.old)', function(e) {
                console.log('[DUAL-CAL] First month day clicked');
                e.stopPropagation();
                e.preventDefault();
                if (dualMonthState.isClosing) {
                    console.log('[DUAL-CAL] Already closing, ignoring click');
                    return;
                }
                dualMonthState.isClosing = true;
                console.log('[DUAL-CAL] Set isClosing = true');
                const dayNum = parseInt($(this).text());
                const selectedDate = dualMonthState.firstMonth.clone().date(dayNum);
                console.log('[DUAL-CAL] Selected date:', selectedDate.format('YYYY-MM-DD'));
                // Set value and forcefully close
                $el.val(selectedDate.format('YYYY-MM-DD'));
                $el.data('hasValue', true);
                console.log('[DUAL-CAL] About to blur and remove widget');
                $el.blur();
                // Remove widget from DOM to prevent any re-render
                const widgetCount = $('.bootstrap-datetimepicker-widget').length;
                console.log('[DUAL-CAL] Widgets before remove:', widgetCount);
                $('.bootstrap-datetimepicker-widget').remove();
                $('.calendar-footer').remove();
                console.log('[DUAL-CAL] Widgets after remove:', $('.bootstrap-datetimepicker-widget').length);
            });

            // Handle date clicks on second month
            $secondMonthWrapper.on('click', 'td.day:not(.disabled):not(.old)', function(e) {
                console.log('[DUAL-CAL] Second month day clicked');
                e.stopPropagation();
                e.preventDefault();
                if (dualMonthState.isClosing) {
                    console.log('[DUAL-CAL] Already closing, ignoring click');
                    return;
                }
                dualMonthState.isClosing = true;
                console.log('[DUAL-CAL] Set isClosing = true');
                const dayNum = parseInt($(this).text());
                const selectedDate = dualMonthState.secondMonth.clone().date(dayNum);
                console.log('[DUAL-CAL] Selected date:', selectedDate.format('YYYY-MM-DD'));
                // Set value and forcefully close
                $el.val(selectedDate.format('YYYY-MM-DD'));
                $el.data('hasValue', true);
                console.log('[DUAL-CAL] About to blur and remove widget');
                $el.blur();
                // Remove widget from DOM to prevent any re-render
                const widgetCount = $('.bootstrap-datetimepicker-widget').length;
                console.log('[DUAL-CAL] Widgets before remove:', widgetCount);
                $('.bootstrap-datetimepicker-widget').remove();
                $('.calendar-footer').remove();
                console.log('[DUAL-CAL] Widgets after remove:', $('.bootstrap-datetimepicker-widget').length);
            });
        }

        // Navigate dual calendar by specified number of months
        function navigateDualCalendar(direction) {
            if (!dualMonthState.picker) return;

            // Update month states
            dualMonthState.firstMonth.add(direction, 'month');
            dualMonthState.secondMonth.add(direction, 'month');

            // Update the picker's view date
            dualMonthState.picker.viewDate(dualMonthState.firstMonth.clone());

            // Rebuild the calendar display
            rebuildDualCalendar();
        }

        // Rebuild dual calendar with current state
        function rebuildDualCalendar() {
            const $widget = $('.bootstrap-datetimepicker-widget:visible');
            if ($widget.length === 0) return;

            const $dualContainer = $widget.find('.dual-month-container');
            if ($dualContainer.length === 0) return;

            // Create new month tables
            const $firstMonth = createMonthCalendar(dualMonthState.firstMonth, dualMonthState.picker, 'first');
            const $secondMonth = createMonthCalendar(dualMonthState.secondMonth, dualMonthState.picker, 'second');

            // Update the wrappers
            const $firstWrapper = $dualContainer.find('.first-month');
            const $secondWrapper = $dualContainer.find('.second-month');

            $firstWrapper.empty().append($firstMonth);
            $secondWrapper.empty().append($secondMonth);

            // Re-attach event handlers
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
                // Set value and forcefully close
                dualMonthState.$el.val(selectedDate.format('YYYY-MM-DD'));
                dualMonthState.$el.data('hasValue', true);
                dualMonthState.$el.blur();
                // Remove widget from DOM to prevent any re-render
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
                // Set value and forcefully close
                dualMonthState.$el.val(selectedDate.format('YYYY-MM-DD'));
                dualMonthState.$el.data('hasValue', true);
                dualMonthState.$el.blur();
                // Remove widget from DOM to prevent any re-render
                $('.bootstrap-datetimepicker-widget').remove();
                $('.calendar-footer').remove();
            });

            // Trigger price update for newly visible months
            // The flightCalendarPrices module fetches prices on dp.show, but after navigation
            // we need to manually trigger price population for the new months
            if (window.flightCalendarPrices) {
                const month1 = dualMonthState.firstMonth.format('YYYY-MM');
                const month2 = dualMonthState.secondMonth.format('YYYY-MM');
                console.log('Navigation: fetching prices for', month1, 'and', month2);
                
                // Get search params from the form
                const $form = dualMonthState.$el.closest('form');
                const origin = $form.find('.origin-value').val() || $form.find('[name="origin"]').val();
                const destination = $form.find('.destination-value').val() || $form.find('[name="destination"]').val();
                
                if (origin && destination) {
                    // Fetch prices for both visible months
                    [month1, month2].forEach(function(month) {
                        window.flightCalendarPrices.fetchCheapestPrices({
                            origin: origin,
                            destination: destination,
                            month: month,
                            passengers: $form.find('[name="passengers"]').val() || 1,
                            cabin_class: $form.find('[name="cabin_class"]').val() || 'economy'
                        }, dualMonthState.$el);
                    });
                }
            }
        }

        $(document).on('dp.show', '.datetimepicker', function() {
            // Prevent showing if we're in the middle of closing
            if (dualMonthState.isClosing) {
                const picker = $(this).data("DateTimePicker");
                if (picker) picker.hide();
                return;
            }
            
            const picker = $(this).data("DateTimePicker");
            if (picker) {
                const $el = $(this);
                console.log('[DUAL-CAL] dp.show proceeding for:', $el.attr('class'));
                const hasValue = $el.data('hasValue');
                let enforceMin = today; // default minimum

                if (hasValue) {
                    // parse the current input value; if it's before today, allow that as minDate (so user can't pick earlier than the stored value)
                    const cur = moment($el.val(), 'YYYY-MM-DD', true);
                    if (cur.isValid() && cur.isBefore(today, 'day')) {
                        enforceMin = cur;
                    }
                }

                picker.minDate(enforceMin);

                // Add dual-month display for flight date pickers
                if (isFlightDatePicker($el)) {
                    setTimeout(() => {
                        addSecondMonthToCalendar($el, picker);
                    }, 50);
                }
            }
        });

        // Reset dual calendar state when picker closes
        $(document).on('dp.hide', '.datetimepicker', function() {
            // Reset dual month state so next open starts fresh
            dualMonthState.firstMonth = null;
            dualMonthState.secondMonth = null;
            dualMonthState.$el = null;
            dualMonthState.picker = null;
            // Reset closing flag after a short delay to allow event chain to complete
            setTimeout(function() {
                dualMonthState.isClosing = false;
            }, 100);
        });

        // Validate and format selected dates; safeguard against new past-date selection
        $('.datetimepicker').on('dp.change', function(e) {
            if (e.date) {
                const $el = $(this);
                const selectedDate = e.date;

                // If this input started empty and the user somehow picked a past date, reset to today
                const startedWithValue = !!$el.data('hasValue');
                if (!startedWithValue && selectedDate.isBefore(today, 'day')) {
                    const picker = $el.data("DateTimePicker");
                    if (picker) {
                        picker.date(today);
                        $el.val(today.format('YYYY-MM-DD'));
                    }
                    return;
                }

                // Ensure the input field has the correct YYYY-MM-DD format
                const formattedDate = selectedDate.format('YYYY-MM-DD');
                $el.val(formattedDate);

                // update hasValue flag â€” now it definitely has a value
                $el.data('hasValue', true);

                const dayName = selectedDate.format('dddd');

                if ($el.hasClass('departure-date')) {
                    $el.closest('.form-item').find('.departure-day').text(dayName);
                } else if ($el.hasClass('return-date')) {
                    $el.closest('.form-item').find('.return-day').text(dayName);
                } else if ($el.hasClass('multi-departure-date')) {
                    $el.closest('.form-item').find('.multi-departure-day').text(dayName);
                }
            }
        });

        // Initialization: track initial state but do not auto-set to today
        $('.datetimepicker').each(function() {
            const $el = $(this);
            const picker = $el.data("DateTimePicker");
            const inputValue = $el.val();

            // mark as user-touched when the user interacts with the input
            $el.off('focus.dates touchstart.dates click.dates change.dates').on('focus.dates touchstart.dates click.dates change.dates', function() {
                $el.data('userTouched', true);
            });

            // store initial value flags so we can decide whether to enforce minDate
            $el.data('initialValue', inputValue);
            $el.data('hasValue', !!(inputValue && inputValue.trim() !== ''));

            if (picker && !$el.data('initialized')) {
                $el.data('initialized', true);
            }
        });
    }

    // Wait for jQuery and datetimepicker to be fully loaded
    if ($ && $.fn && $.fn.datetimepicker) {
        initDatePickers();
    } else {
        // Retry once after a short delay if not loaded yet (guard against multiple schedules)
        if (!window._datetimepicker_init_scheduled) {
            window._datetimepicker_init_scheduled = true;
            setTimeout(function() {
                if (window.jQuery && jQuery.fn && jQuery.fn.datetimepicker) {
                    initDatePickers();
                }
            }, 500);
        }
    }

    // ========================================
    // Trip Type Dropdown Handler
    // ========================================
    // Initial state: hide return date and multi-trip for one-way
    $('.round-drip').hide();
    $('.multi-trip').hide();
    
    $(document).on('click', '.trip-type-option', function(e) {
        e.preventDefault();
        const $this = $(this);
        const value = $this.data('value');
        const text = $this.text();
        
        // Update hidden input
        $('#trip-type').val(value);
        
        // Update dropdown button text
        $('.trip-type-text').text(text);
        
        // Update active state
        $('.trip-type-option').removeClass('active');
        $this.addClass('active');
        
        // Show/hide appropriate form sections
        if (value === 'multiway') {
            $('.normal-trip').hide();
            $('.multi-trip').show();
        } else {
            $('.multi-trip').hide();
            $('.normal-trip').show();
            
            // Show/hide return date based on trip type
            if (value === 'roundtrip') {
                $('.round-drip').show();
            } else {
                $('.round-drip').hide();
            }
        }
    });

    // ========================================
    // Traveler Count Controls
    // ========================================
    $(document).on('click', '.quantity-left-minus', function(e) {
        e.preventDefault();
        const field = $(this).attr('data-field');
        
        if (field) {
            const input = $(this).closest('.custom-increment').find('input[name="' + field + '"]');
            let value = parseInt(input.val());
            const minValue = parseInt(input.attr('min')) || 0;
            
            // Validate input value
            if (isNaN(value) || value < minValue) {
                value = minValue;
            }
            
            if (value > minValue) {
                value--;
                input.val(value);
                input.trigger('change');
            }
        }
    });

    $(document).on('click', '.quantity-right-plus', function(e) {
        e.preventDefault();
        const field = $(this).attr('data-field');
        
        if (field) {
            const input = $(this).closest('.custom-increment').find('input[name="' + field + '"]');
            let value = parseInt(input.val());
            const maxValue = parseInt(input.attr('max')) || 9;
            
            // Validate input value
            if (isNaN(value)) {
                value = 0;
            }
            
            if (value < maxValue) {
                value++;
                input.val(value);
                input.trigger('change');
            }
        }
    });

    // Update traveler summary when values change (listen to both 'input' and 'change' for +/- buttons)
    $(document).on('input change', '.adults-count, .children-count, .infants-count, .tour-adults-count, .tour-children-count, .tour-infants-count', function() {
        if ($(this).hasClass('tour-adults-count') || $(this).hasClass('tour-children-count') || $(this).hasClass('tour-infants-count')) {
            updateTourTravellerSummary();
        } else {
            updateTravelerSummary();
        }
    });

    function updateTravelerSummary() {
        // Always strip leading zeros from input values
        let adults = parseInt($('.adults-count').val().replace(/^0+/, '')) || 1;
        let children = parseInt($('.children-count').val().replace(/^0+/, '')) || 0;
        let infants = parseInt($('.infants-count').val().replace(/^0+/, '')) || 0;
        let rooms = parseInt($('.rooms-count').val().replace(/^0+/, '')) || 1;

        // Validate minimum values
        if (adults < 1) adults = 1;
        if (children < 0) children = 0;
        if (infants < 0) infants = 0;
        if (rooms < 1) rooms = 1;

        // Always update input fields to show plain numbers
        $('.adults-count').val(adults);
        $('.children-count').val(children);
        $('.infants-count').val(infants);
        $('.rooms-count').val(rooms);

        const totalPersons = adults + children + infants;

        // Build summary text
        let summary = '';
        if (adults > 0) {
            summary += adults + (adults === 1 ? ' Adult' : ' Adults');
        }
        if (children > 0) {
            if (summary) summary += ', ';
            summary += children + (children === 1 ? ' Child' : ' Children');
        }
        if (infants > 0) {
            if (summary) summary += ', ';
            summary += infants + (infants === 1 ? ' Infant' : ' Infants');
        }
        // Update display
        $('.total-persons, .hotel-total-persons').text(totalPersons);
        $('.traveller-summary').text(summary.replace(', 1 Room', '') || '1 Adult'); // Remove room from flight summary
        $('.hotel-guests-summary').text(summary || '1 Adult');

        // Error logging if summary and input values mismatch
        if (parseInt($('.hotel-total-persons').text()) !== totalPersons) {
            console.error('Mismatch: hotel-total-persons display does not match input values!', {
                adults, children, infants, rooms, totalPersons,
                display: $('.hotel-total-persons').text()
            });
        }
        if ($('.hotel-guests-summary').text().indexOf(adults) === -1) {
            console.error('Mismatch: hotel-guests-summary does not include correct adults count!', {
                adults, summary: $('.hotel-guests-summary').text()
            });
        }
    }

    // ========================================
    // Cabin Class Selection
    // ========================================
    $(document).on('change', '.cabin-class-radio', function() {
        const cabinClass = $(this).val();
        // Format cabin class for display (e.g., 'economy' -> 'Economy', 'premium_economy' -> 'Premium Economy')
        const displayText = cabinClass ? cabinClass.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()) : 'Economy';
        $('.cabin-summary').text(displayText);
        // Also update hidden input if exists
        $('input[name="cabin_class"]').val(cabinClass);
    });

    // Apply button click handler
    $(document).on('click', '.apply-travelers', function(e) {
        e.preventDefault();
        // Close the dropdown
        const dropdown = $(this).closest('.dropdown-menu');
        const dropdownToggle = dropdown.prev('[data-bs-toggle="dropdown"]');
        const bsDropdown = new bootstrap.Dropdown(dropdownToggle[0]);
        bsDropdown.hide();
    });

    // ========================================
    // Handle Origin airport selection
    // ========================================
    document.querySelectorAll('.origin-list .airport-option').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const iata = this.dataset.iata;
            const city = this.dataset.city;
            const country = this.dataset.country;
            
            document.querySelector('.origin-value').value = iata;
            document.querySelector('input[name="origin_display"]').value = city + ', ' + country;
            document.querySelector('.origin-airport').textContent = iata + ' Airport';
            
            // Close the dropdown
            const dropdownButton = document.querySelector('.origin-list').closest('.dropdown-menu').previousElementSibling;
            const bsDropdown = new bootstrap.Dropdown(dropdownButton);
            bsDropdown.hide();
        });
    });

    // ========================================
    // Handle Destination airport selection
    // ========================================
    document.querySelectorAll('.destination-list .airport-option').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const iata = this.dataset.iata;
            const city = this.dataset.city;
            const country = this.dataset.country;
            
            document.querySelector('.destination-value').value = iata;
            document.querySelector('input[name="destination_display"]').value = city + ', ' + country;
            document.querySelector('.destination-airport').textContent = iata + ' Airport';
            
            // Close the dropdown
            const dropdownButton = document.querySelector('.destination-list').closest('.dropdown-menu').previousElementSibling;
            const bsDropdown = new bootstrap.Dropdown(dropdownButton);
            bsDropdown.hide();
        });
    });

    // ========================================
    // Handle Multi-trip Origin airport selection - Second Set
    // ========================================
    document.querySelectorAll('.multi-origin-list-2 .airport-option').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const iata = this.dataset.iata;
            const city = this.dataset.city;
            const country = this.dataset.country;
            
            document.querySelector('.multi-origin-value-2').value = iata;
            document.querySelector('input[name="multi_origin_display_2"]').value = city + ', ' + country;
            document.querySelector('.multi-origin-airport-2').textContent = iata + ' Airport';
            
            // Close the dropdown
            const dropdownButton = document.querySelector('.multi-origin-list-2').closest('.dropdown-menu').previousElementSibling;
            const bsDropdown = new bootstrap.Dropdown(dropdownButton);
            bsDropdown.hide();
        });
    });

    // ========================================
    // Handle Multi-trip Destination airport selection - Second Set
    // ========================================
    document.querySelectorAll('.multi-destination-list-2 .airport-option').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const iata = this.dataset.iata;
            const city = this.dataset.city;
            const country = this.dataset.country;
            
            document.querySelector('.multi-destination-value-2').value = iata;
            document.querySelector('input[name="multi_destination_display_2"]').value = city + ', ' + country;
            document.querySelector('.multi-destination-airport-2').textContent = iata + ' Airport';
            
            // Close the dropdown
            const dropdownButton = document.querySelector('.multi-destination-list-2').closest('.dropdown-menu').previousElementSibling;
            const bsDropdown = new bootstrap.Dropdown(dropdownButton);
            bsDropdown.hide();
        });
    });

    // ========================================
    // Handle search functionality - Simplified and robust
    // ========================================

    // Origin search
    $(document).on('keyup', '.origin-search', function() {
        const searchTerm = $(this).val().toLowerCase();
        $(this).closest('.dropdown-menu').find('.origin-list li').each(function() {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Destination search
    $(document).on('keyup', '.destination-search', function() {
        const searchTerm = $(this).val().toLowerCase();
        $(this).closest('.dropdown-menu').find('.destination-list li').each(function() {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Multi-trip Origin search
    $(document).on('keyup', '.multi-origin-search', function() {
        const searchTerm = $(this).val().toLowerCase();
        $(this).closest('.dropdown-menu').find('.multi-origin-list li').each(function() {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Multi-trip Origin search - Second set
    $(document).on('keyup', '.multi-origin-search-2', function() {
        const searchTerm = $(this).val().toLowerCase();
        $(this).closest('.dropdown-menu').find('.multi-origin-list-2 li').each(function() {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Multi-trip Destination search
    $(document).on('keyup', '.multi-destination-search', function() {
        const searchTerm = $(this).val().toLowerCase();
        $(this).closest('.dropdown-menu').find('.multi-destination-list li').each(function() {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Multi-trip Destination search - Second set
    $(document).on('keyup', '.multi-destination-search-2', function() {
        const searchTerm = $(this).val().toLowerCase();
        $(this).closest('.dropdown-menu').find('.multi-destination-list-2 li').each(function() {
            const text = $(this).text().toLowerCase();
            if (text.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // ========================================
    // Update traveler summary and hidden inputs
    // ========================================
    function updateTravelerSummary() {
        let adults = parseInt($('.adults-count').val()) || 1;
        let children = parseInt($('.children-count').val()) || 0;
        let infants = parseInt($('.infants-count').val()) || 0;

        const totalPersons = adults + children + infants;

        // Update hidden passengers input
        $('#passengers').val(totalPersons);

        // Build summary text
        let summary = '';
        if (adults > 0) {
            summary += adults + (adults === 1 ? ' Adult' : ' Adults');
        }
        if (children > 0) {
            if (summary) summary += ', ';
            summary += children + (children === 1 ? ' Child' : ' Children');
        }
        if (infants > 0) {
            if (summary) summary += ', ';
            summary += infants + (infants === 1 ? ' Infant' : ' Infants');
        }
        if (!summary) summary = '1 Adult';

        $('.total-persons').text(totalPersons);
        $('.traveller-summary').text(summary);
    }

    // Update cabin class when radio changes
    $(document).on('change', '.cabin-class-radio', function() {
        const cabinClass = $(this).val();
        $('#cabin_class').val(cabinClass);
        $('.cabin-summary').text(cabinClass.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()));
    });

    // ========================================
    // Geolocation - Auto-select nearest airport
    // ========================================
    function autoSelectNearestAirport() {
        console.log('ðŸ” autoSelectNearestAirport function called');

        if (navigator.geolocation) {
            console.log('âœ“ Geolocation API available');
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;
                    console.log('ðŸ“ User location obtained:', latitude, longitude);

                    // Fetch nearest airport from API
                    const apiUrl = `{{ url('/api/airports/nearest') }}?latitude=${latitude}&longitude=${longitude}`;
                    console.log('ðŸŒ Calling API:', apiUrl);

                    fetch(apiUrl)
                        .then(response => {
                            console.log('âœ“ API response status:', response.status);
                            return response.json();
                        })
                        .then(data => {
                            console.log('âœ“ API response data:', data);
                            if (data.airport) {
                                const airport = data.airport;
                                console.log('âœˆï¸ Nearest airport found:', airport.city, '(' + airport.iata + ')');

                                // Auto-select origin airport (only if not already selected)
                                const originValue = document.querySelector('.origin-value');
                                console.log('Looking for .origin-value:', originValue);

                                if (originValue && !originValue.value) {
                                    console.log('Setting origin value to:', airport.iata);
                                    originValue.value = airport.iata;

                                    const originDisplay = document.querySelector('input[name="origin_display"]');
                                    if (originDisplay) {
                                        const displayText = `${airport.city} (${airport.iata})`;
                                        console.log('Setting origin display to:', displayText);
                                        originDisplay.value = displayText;
                                    }

                                    const originAirport = document.querySelector('.origin-airport');
                                    if (originAirport) {
                                        const airportText = `${airport.name}, ${airport.country}`;
                                        console.log('Setting origin airport text to:', airportText);
                                        originAirport.textContent = airportText;
                                    }
                                    console.log('âœ“ Oneway origin auto-selected');
                                } else {
                                    console.log('Origin already has a value or element not found');
                                }

                                // Also auto-select multi-trip origins if not selected
                                const multiOriginValue = document.querySelector('.multi-origin-value');
                                if (multiOriginValue && !multiOriginValue.value) {
                                    multiOriginValue.value = airport.iata;
                                    const multiOriginDisplay = document.querySelector('input[name="multi_origin_display"]');
                                    if (multiOriginDisplay) {
                                        multiOriginDisplay.value = `${airport.city} (${airport.iata})`;
                                    }
                                    const multiOriginAirport = document.querySelector('.multi-origin-airport');
                                    if (multiOriginAirport) {
                                        multiOriginAirport.textContent = `${airport.name}, ${airport.country}`;
                                    }
                                    console.log('âœ“ Multi-trip origin auto-selected');
                                }

                                // Also auto-select multi-trip second variant origins if not selected
                                const multiOriginValue2 = document.querySelector('.multi-origin-value-2');
                                if (multiOriginValue2 && !multiOriginValue2.value) {
                                    multiOriginValue2.value = airport.iata;
                                    const multiOriginDisplay2 = document.querySelector('input[name="multi_origin_display_2"]');
                                    if (multiOriginDisplay2) {
                                        multiOriginDisplay2.value = `${airport.city} (${airport.iata})`;
                                    }
                                    const multiOriginAirport2 = document.querySelector('.multi-origin-airport-2');
                                    if (multiOriginAirport2) {
                                        multiOriginAirport2.textContent = `${airport.name}, ${airport.country}`;
                                    }
                                    console.log('âœ“ Multi-trip origin (variant 2) auto-selected');
                                }

                                console.log('âœ“âœ“âœ“ Nearest airport auto-selected: ' + airport.city +
                                    ' (' + airport.iata + '), Distance: ' + data.distance + ' km');
                            } else {
                                console.log('âŒ No airport data in response');
                            }
                        })
                        .catch(error => {
                            console.error('âŒ Error fetching nearest airport:', error);
                        });
                },
                function(error) {
                    console.log('âŒ Geolocation error (' + error.code + '): ' + error.message);
                    console.log('Error codes: 1=Permission denied, 2=Position unavailable, 3=Timeout');
                }
            );
        } else {
            console.log('âŒ Geolocation not supported by browser');
        }
    }

    // Call geolocation on page load with a small delay to ensure DOM is ready
    console.log('Scheduling autoSelectNearestAirport in 500ms');
    setTimeout(autoSelectNearestAirport, 500);

    // ========================================
    // Handle form submission
    // ========================================
    const flightForm = document.querySelector('form[action*="flights.search"]');
    if (flightForm) {
        flightForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const originValue = document.querySelector('.origin-value')?.value;
            const destinationValue = document.querySelector('.destination-value')?.value;
            const tripType = document.getElementById('trip-type')?.value || 'oneway';

            // Get and format dates
            const departureInput = document.querySelector('.departure-date');
            let departureDate = departureInput?.value || '';
            if (departureDate && !/^\d{4}-\d{2}-\d{2}$/.test(departureDate)) {
                const date = new Date(departureDate);
                if (!isNaN(date.getTime())) {
                    departureDate = date.toISOString().split('T')[0];
                }
            }

            const returnInput = document.querySelector('.return-date');
            let returnDate = returnInput?.value || '';
            if (returnDate && !/^\d{4}-\d{2}-\d{2}$/.test(returnDate)) {
                const date = new Date(returnDate);
                if (!isNaN(date.getTime())) {
                    returnDate = date.toISOString().split('T')[0];
                }
            }

            // Ensure passengers count is updated
            updateTravelerSummary();

            // Build search params
            const searchParams = {
                origin: originValue || '',
                destination: destinationValue || '',
                departure_date: departureDate,
                passengers: document.getElementById('passengers')?.value || '1',
                cabin_class: document.getElementById('cabin_class')?.value || 'economy',
                trip_type: tripType
            };

            // Include return_date for round trips
            if (tripType === 'roundtrip' && returnDate) {
                searchParams.return_date = returnDate;
            }

            // Redirect with GET params
            const action = flightForm.getAttribute('action') || '/flights/search';
            const qs = new URLSearchParams(searchParams);

            // Multi-city legs are sent as arrays; the controller validates
            // multi_origin[], multi_destination[] and multi_departure_date[].
            if (tripType === 'multiway') {
                qs.delete('origin');
                qs.delete('destination');
                qs.delete('departure_date');
                qs.delete('return_date');

                const legs = [
                    { origin: '.multi-origin-value', destination: '.multi-destination-value', date: '.multi-departure-date' },
                    { origin: '.multi-origin-value-2', destination: '.multi-destination-value-2', date: '.multi-departure-date-2' },
                ];

                let found = 0;
                legs.forEach(function (leg) {
                    const o = document.querySelector(leg.origin)?.value || '';
                    const d = document.querySelector(leg.destination)?.value || '';
                    const dt = document.querySelector(leg.date)?.value || '';
                    if (!o || !d || !dt) return;
                    found++;
                    qs.append('multi_origin[]', o);
                    qs.append('multi_destination[]', d);
                    qs.append('multi_departure_date[]', dt);
                });

                if (found === 0) {
                    alert('Please select both legs of your multi-city trip.');
                    return;
                }
            }

            window.location.href = action + '?' + qs.toString();
        });
    }
    // ========================================
    // Car Pickup Location Auto-suggest
    // ========================================
    $(document).on('input', '.car-location-search-input', function() {
        const searchTerm = $(this).val().trim();

        if (searchTerm.length < 2) {
            $('.car-location-list').empty();
            return;
        }

        // Call car autosuggest API
        fetch(`{{ url('/api/cars/locations/autosuggest') }}?term=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(data => {
                $('.car-location-list').empty();

                if (data && data.length > 0) {
                    data.forEach(location => {
                        const locationHtml = `
                            <li class="border-bottom">
                                <a class="dropdown-item car-location-option" href="#"
                                   data-name="${location.name}"
                                   data-city="${location.city}"
                                   data-country="${location.country}"
                                   data-value="${location.value}">
                                    <h6 class="fs-16 fw-medium">${location.display}</h6>
                                    <p class="mb-0">${location.city}, ${location.country}</p>
                                </a>
                            </li>
                        `;
                        $('.car-location-list').append(locationHtml);
                    });
                } else {
                    $('.car-location-list').append(`
                        <li class="text-center py-3 text-muted">
                            <small>No locations found</small>
                        </li>
                    `);
                }
            })
            .catch(error => {
                console.error('Car location search error:', error);
                $('.car-location-list').empty().append(`
                    <li class="text-center py-3 text-muted">
                        <small>Error searching locations</small>
                    </li>
                `);
            });
    });

    // Handle car location selection
    $(document).on('click', '.car-location-option', function(e) {
        e.preventDefault();
        const name = $(this).data('name');
        const city = $(this).data('city');
        const country = $(this).data('country');
        const value = $(this).data('value');

        $('.car-pickup-location-search').val(`${name}, ${country}`);
        $('.car-pickup-location-info').text(`${name}, ${country}`);

        // Close dropdown
        const dropdown = $(this).closest('.dropdown-menu');
        const dropdownToggle = dropdown.prev('[data-bs-toggle="dropdown"]');
        const bsDropdown = new bootstrap.Dropdown(dropdownToggle[0]);
        bsDropdown.hide();
    });

    // Handle dropoff location search
    $(document).on('input', '.dropoff-location-search', function() {
        const searchTerm = $(this).val().trim();

        if (searchTerm.length < 2) {
            $('.dropoff-location-list').empty();
            return;
        }

        // Call Skyscanner autosuggest API
        fetch(`{{ url('/api/cars/locations/autosuggest') }}?term=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(data => {
                $('.dropoff-location-list').empty();

                if (data && data.length > 0) {
                    data.forEach(location => {
                        const locationHtml = `
                            <li class="border-bottom">
                                <a class="dropdown-item location-option" href="#"
                                   data-entity-id="${location.entityId}"
                                   data-name="${location.name}"
                                   data-city="${location.city}">
                                    <h6 class="fs-16 fw-medium">${location.name}</h6>
                                    <p>${location.city}, ${location.country}</p>
                                </a>
                            </li>
                        `;
                        $('.dropoff-location-list').append(locationHtml);
                    });
                } else {
                    $('.dropoff-location-list').append(`
                        <li class="text-center py-3 text-muted">
                            <small>No locations found</small>
                        </li>
                    `);
                }
            })
            .catch(error => {
                console.error('Location search error:', error);
                $('.dropoff-location-list').empty().append(`
                    <li class="text-center py-3 text-muted">
                        <small>Error searching locations</small>
                    </li>
                `);
            });
    });

    // Handle location selection for pickup
    $(document).on('click', '.pickup-location .location-option', function(e) {
        e.preventDefault();
        const entityId = $(this).data('entity-id');
        const name = $(this).data('name');
        const city = $(this).data('city');

        $('.pickup-entity-id').val(entityId);
        $('.pickup-location-display').val(`${name}, ${city}`);
        $('.pickup-location-info').text(`${name}, ${city}`);

        // Close dropdown
        const dropdown = $(this).closest('.dropdown-menu');
        const dropdownToggle = dropdown.prev('[data-bs-toggle="dropdown"]');
        const bsDropdown = new bootstrap.Dropdown(dropdownToggle[0]);
        bsDropdown.hide();
    });

    // Handle location selection for dropoff
    $(document).on('click', '.dropoff-location .location-option', function(e) {
        e.preventDefault();
        const entityId = $(this).data('entity-id');
        const name = $(this).data('name');
        const city = $(this).data('city');

        $('.dropoff-entity-id').val(entityId);
        $('.dropoff-location-display').val(`${name}, ${city}`);
        $('.dropoff-location-info').text(`${name}, ${city}`);

        // Close dropdown
        const dropdown = $(this).closest('.dropdown-menu');
        const dropdownToggle = dropdown.prev('[data-bs-toggle="dropdown"]');
        const bsDropdown = new bootstrap.Dropdown(dropdownToggle[0]);
        bsDropdown.hide();
    });

    // Handle same/different drop-off selection
    $(document).on('change', '.car-drop-type', function() {
        const isSameDropoff = $(this).val() === 'same';

        if (isSameDropoff) {
            $('.dropoff-location').hide();
            $('.dropoff-entity-id').val('');
            $('.dropoff-location-display').val('');
            $('.dropoff-location-info').text('Select location');
        } else {
            $('.dropoff-location').show();
        }
    });

    // Handle driver age selection
    $(document).on('click', '.driver-age-radio', function() {
        const ageValue = $(this).val();
        $('.driver-age-display').val(`${ageValue}+ years`);
        $('input[name="driver_age"]').val(ageValue);

        // Close dropdown
        const dropdown = $(this).closest('.dropdown-menu');
        const dropdownToggle = dropdown.prev('[data-bs-toggle="dropdown"]');
        const bsDropdown = new bootstrap.Dropdown(dropdownToggle[0]);
        bsDropdown.hide();
    });

    // Handle date picker changes for cars
    $('.pickup-date').on('dp.change', function(e) {
        if (e.date) {
            const dayName = e.date.format('dddd');
            $('.pickup-date-info').text(dayName);
        }
    });

    $('.dropoff-date').on('dp.change', function(e) {
        if (e.date) {
            const dayName = e.date.format('dddd');
            $('.dropoff-date-info').text(dayName);
        }
    });

    // Initialize car form dates
    $('.pickup-date, .dropoff-date').each(function() {
        const $el = $(this);
        if (!$el.data('hasValue')) {
            const tomorrow = moment().add(1, 'days');
            $el.data("DateTimePicker").date(tomorrow);
            $el.val(tomorrow.format('YYYY-MM-DD'));
            $el.data('hasValue', true);
        }
    });

    // ========================================
    // Hotel City Auto-suggest
    // ========================================
    let currentFocus = -1;

    document.getElementById('city-display').addEventListener('input', function(e) {
        const keyword = this.value;
        const suggestionsDiv = document.getElementById('suggestions');
        currentFocus = -1;

        if (keyword.length < 3) {
            suggestionsDiv.innerHTML = '';
            suggestionsDiv.classList.remove('show');
            return;
        }

        fetch(`{{ url('/api/cities') }}?keyword=${encodeURIComponent(keyword)}`)
            .then(response => response.json())
            .then(data => {
                suggestionsDiv.innerHTML = '';

                if (data.length > 0) {
                    data.forEach((city, index) => {
                        const item = document.createElement('div');
                        item.className = 'dropdown-item';
                        item.textContent = `${city.name} (${city.iataCode})`;
                        item.setAttribute('data-index', index);
                        item.onclick = function() {
                            document.getElementById('city-display').value = `${city.name} (${city.iataCode})`;
                            document.getElementById('city-code-real').value = city.iataCode;
                            suggestionsDiv.classList.remove('show');
                            suggestionsDiv.innerHTML = '';
                        };
                        suggestionsDiv.appendChild(item);
                    });
                    suggestionsDiv.classList.add('show');
                } else {
                    suggestionsDiv.classList.remove('show');
                }
            })
            .catch(error => {
                console.error('City suggestions error:', error);
                suggestionsDiv.innerHTML = '';
                suggestionsDiv.classList.remove('show');
            });
    });

    // Handle keyboard navigation
    document.getElementById('city-display').addEventListener('keydown', function(e) {
        const suggestionsDiv = document.getElementById('suggestions');
        const items = suggestionsDiv.querySelectorAll('.dropdown-item');

        if (e.keyCode === 40) { // Down arrow
            e.preventDefault();
            currentFocus++;
            if (currentFocus >= items.length) currentFocus = 0;
            setActive(items, currentFocus);
        } else if (e.keyCode === 38) { // Up arrow
            e.preventDefault();
            currentFocus--;
            if (currentFocus < 0) currentFocus = items.length - 1;
            setActive(items, currentFocus);
        } else if (e.keyCode === 13) { // Enter
            e.preventDefault();
            if (currentFocus > -1 && items[currentFocus]) {
                items[currentFocus].click();
            }
        }
    });

    function setActive(items, index) {
        // Remove active class from all items
        items.forEach(item => item.classList.remove('active'));
        // Add active class to current item
        if (items[index]) {
            items[index].classList.add('active');
        }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const suggestionsDiv = document.getElementById('suggestions');
        const cityDisplay = document.getElementById('city-display');

        if (e.target !== cityDisplay && !suggestionsDiv.contains(e.target)) {
            suggestionsDiv.classList.remove('show');
            suggestionsDiv.innerHTML = '';
            currentFocus = -1;
        }
    });

    // ========================================
    // Form Validation for Hotel Search
    // ========================================
    const hotelForm = document.querySelector('form[action*="hotel-grid"]');
    if (hotelForm) {
        hotelForm.addEventListener('submit', function(e) {
            const cityCode = document.getElementById('city-code-real').value;
            if (!cityCode || cityCode === 'undefined' || cityCode.length !== 3) {
                e.preventDefault();
                alert('Please select a city from the dropdown suggestions.');
                return false;
            }
        });
    }

    // ========================================
    // Hotel Guests Apply Button Handler
    // ========================================
    $(document).on('click', '.hotel-guests-apply', function(e) {
        e.preventDefault();
        updateHotelGuestsDisplay();
        // Close the dropdown
        const dropdownToggle = $(this).closest('.dropdown').find('[data-bs-toggle="dropdown"]');
        if (dropdownToggle.length) {
            $(dropdownToggle).dropdown('hide');
        }
    });

    // ========================================
    // Hotel Guests Display Update Function
    // ========================================
    function updateHotelGuestsDisplay() {
    const adults = parseInt($('.hotel-guests-dropdown input[name="adults"]').val()) || 1;
    const children = parseInt($('.hotel-guests-dropdown input[name="children"]').val()) || 0;
    const infants = parseInt($('.hotel-guests-dropdown input[name="infants"]').val()) || 0;
    const rooms = parseInt($('.hotel-guests-dropdown input[name="rooms"]').val()) || 1;
        const totalPersons = adults + children + infants;

        // Update total persons
        $('.hotel-total-persons').text(totalPersons);

        // Build guests summary
        let summary = '';
        if (adults > 0) {
            summary += adults + (adults === 1 ? ' Adult' : ' Adults');
        }
        if (children > 0) {
            if (summary) summary += ', ';
            summary += children + (children === 1 ? ' Child' : ' Children');
        }
        if (infants > 0) {
            if (summary) summary += ', ';
            summary += infants + (infants === 1 ? ' Infant' : ' Infants');
        }
        if (rooms > 0) {
            if (summary) summary += ', ';
            summary += rooms + (rooms === 1 ? ' Room' : ' Rooms');
        }

        $('.hotel-guests-summary').text(summary || '1 Adult, 1 Room');
    }

    // Update hotel guests display when values change
    $(document).on('input', '.hotel-guests-dropdown input[name="adults"], .hotel-guests-dropdown input[name="children"], .hotel-guests-dropdown input[name="infants"], .hotel-guests-dropdown input[name="rooms"]', function() {
        updateHotelGuestsDisplay();
    });

    // Initialize hotel guests display on page load
    updateHotelGuestsDisplay();

    // ========================================
    // Hotel Price Range Handler
    // ========================================
    function updateHotelPriceDisplay() {
        const minPrice = $('.hotel-min-price').val();
        const maxPrice = $('.hotel-max-price').val();
        const displayField = $('.hotel-price-display');
        const offersField = $('.hotel-price-offers');

        if (minPrice || maxPrice) {
            const min = minPrice ? `$${parseInt(minPrice).toLocaleString()}` : 'Any';
            const max = maxPrice ? `$${parseInt(maxPrice).toLocaleString()}` : 'Any';
            displayField.val(`${min} - ${max}`);
            offersField.text('Custom price range');
        } else {
            displayField.val('Any Price');
            offersField.text('Select price range');
        }
    }

    $(document).on('change', '.hotel-min-price, .hotel-max-price', function() {
        updateHotelPriceDisplay();
    });

    $(document).on('click', '.hotel-price-preset', function(e) {
        e.preventDefault();
        const minPrice = $(this).data('min');
        const maxPrice = $(this).data('max');

        $('.hotel-min-price').val(minPrice);
        $('.hotel-max-price').val(maxPrice);
        updateHotelPriceDisplay();
    });

    // ========================================
    // Tour Destination Auto-suggest
    // ========================================
    $(document).on('input', '.tour-destination-search', function() {
        const searchTerm = $(this).val().trim();

        if (searchTerm.length < 2) {
            $('.tour-destination-list').empty();
            return;
        }

        // Call tour autosuggest API
        fetch(`{{ url('/api/tours/destinations/autosuggest') }}?term=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(data => {
                $('.tour-destination-list').empty();

                if (data && data.length > 0) {
                    data.forEach(destination => {
                        const destinationHtml = `
                            <li class="border-bottom">
                                <a class="dropdown-item tour-destination-option" href="#"
                                   data-name="${destination.name}"
                                   data-country="${destination.country}"
                                   data-value="${destination.value}">
                                    <h6 class="fs-16 fw-medium">${destination.display}</h6>
                                    ${destination.country ? `<p class="mb-0">${destination.country}</p>` : ''}
                                </a>
                            </li>
                        `;
                        $('.tour-destination-list').append(destinationHtml);
                    });
                } else {
                    $('.tour-destination-list').append(`
                        <li class="text-center py-3 text-muted">
                            <small>No destinations found</small>
                        </li>
                    `);
                }
            })
            .catch(error => {
                console.error('Tour destination search error:', error);
                $('.tour-destination-list').empty().append(`
                    <li class="text-center py-3 text-muted">
                        <small>Error searching destinations</small>
                    </li>
                `);
            });
    });

    // Handle tour destination selection
    $(document).on('click', '.tour-destination-option', function(e) {
        e.preventDefault();
        const name = $(this).data('name');
        const country = $(this).data('country');
        const value = $(this).data('value');

        const displayValue = country ? `${name}, ${country}` : name;
        $('.tour-destination-search').val(displayValue);
        $('.tour-destination-info').text(displayValue);

        // Close dropdown
        const dropdown = $(this).closest('.dropdown-menu');
        const dropdownToggle = dropdown.prev('[data-bs-toggle="dropdown"]');
        const bsDropdown = new bootstrap.Dropdown(dropdownToggle[0]);
        bsDropdown.hide();
    });

    // ========================================
    // Cruise Port Auto-suggest
    // ========================================
    $(document).on('input', '.cruise-destination-search', function() {
        const searchTerm = $(this).val().trim();

        if (searchTerm.length < 2) {
            $('.cruise-destination-list').empty();
            return;
        }

        // Call cruise autosuggest API
        fetch(`{{ url('/api/cruises/ports/autosuggest') }}?term=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(data => {
                $('.cruise-destination-list').empty();

                if (data && data.length > 0) {
                    data.forEach(port => {
                        const portHtml = `
                            <li class="border-bottom">
                                <a class="dropdown-item cruise-destination-option" href="#"
                                   data-name="${port.name}"
                                   data-country="${port.country}"
                                   data-region="${port.region}"
                                   data-value="${port.value}">
                                    <h6 class="fs-16 fw-medium">${port.display}</h6>
                                    <p class="mb-0">${port.region}</p>
                                </a>
                            </li>
                        `;
                        $('.cruise-destination-list').append(portHtml);
                    });
                } else {
                    $('.cruise-destination-list').append(`
                        <li class="text-center py-3 text-muted">
                            <small>No ports found</small>
                        </li>
                    `);
                }
            })
            .catch(error => {
                console.error('Cruise port search error:', error);
                $('.cruise-destination-list').empty().append(`
                    <li class="text-center py-3 text-muted">
                        <small>Error searching ports</small>
                    </li>
                `);
            });
    });

    // Handle cruise destination selection
    $(document).on('click', '.cruise-destination-option', function(e) {
        e.preventDefault();
        const name = $(this).data('name');
        const country = $(this).data('country');
        const value = $(this).data('value');

        $('.cruise-destination-search').val(`${name}, ${country}`);
        $('.cruise-destination-info').text(`${name}, ${country}`);

        // Close dropdown
        const dropdown = $(this).closest('.dropdown-menu');
        const dropdownToggle = dropdown.prev('[data-bs-toggle="dropdown"]');
        const bsDropdown = new bootstrap.Dropdown(dropdownToggle[0]);
        bsDropdown.hide();
    });

    // ========================================
    // Bus City Auto-suggest
    // ========================================
    $(document).on('input', '.bus-from-search', function() {
        const searchTerm = $(this).val().trim();

        if (searchTerm.length < 2) {
            $('.bus-from-list').empty();
            return;
        }

        // Call bus autosuggest API
        fetch(`{{ url('/api/bus/cities/autosuggest') }}?term=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(data => {
                $('.bus-from-list').empty();

                if (data && data.length > 0) {
                    data.forEach(city => {
                        const cityHtml = `
                            <li class="border-bottom">
                                <a class="dropdown-item bus-from-option" href="#"
                                   data-name="${city.name}"
                                   data-country="${city.country}"
                                   data-region="${city.region}"
                                   data-value="${city.value}">
                                    <h6 class="fs-16 fw-medium">${city.display}</h6>
                                    <p class="mb-0">${city.region}</p>
                                </a>
                            </li>
                        `;
                        $('.bus-from-list').append(cityHtml);
                    });
                } else {
                    $('.bus-from-list').append(`
                        <li class="text-center py-3 text-muted">
                            <small>No cities found</small>
                        </li>
                    `);
                }
            })
            .catch(error => {
                console.error('Bus from city search error:', error);
                $('.bus-from-list').empty().append(`
                    <li class="text-center py-3 text-muted">
                        <small>Error searching cities</small>
                    </li>
                `);
            });
    });

    $(document).on('input', '.bus-to-search', function() {
        const searchTerm = $(this).val().trim();

        if (searchTerm.length < 2) {
            $('.bus-to-list').empty();
            return;
        }

        // Call bus autosuggest API
        fetch(`{{ url('/api/bus/cities/autosuggest') }}?term=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(data => {
                $('.bus-to-list').empty();

                if (data && data.length > 0) {
                    data.forEach(city => {
                        const cityHtml = `
                            <li class="border-bottom">
                                <a class="dropdown-item bus-to-option" href="#"
                                   data-name="${city.name}"
                                   data-country="${city.country}"
                                   data-region="${city.region}"
                                   data-value="${city.value}">
                                    <h6 class="fs-16 fw-medium">${city.display}</h6>
                                    <p class="mb-0">${city.region}</p>
                                </a>
                            </li>
                        `;
                        $('.bus-to-list').append(cityHtml);
                    });
                } else {
                    $('.bus-to-list').append(`
                        <li class="text-center py-3 text-muted">
                            <small>No cities found</small>
                        </li>
                    `);
                }
            })
            .catch(error => {
                console.error('Bus to city search error:', error);
                $('.bus-to-list').empty().append(`
                    <li class="text-center py-3 text-muted">
                        <small>Error searching cities</small>
                    </li>
                `);
            });
    });

    // Handle bus city selection
    $(document).on('click', '.bus-from-option', function(e) {
        e.preventDefault();
        const name = $(this).data('name');
        const country = $(this).data('country');
        const value = $(this).data('value');

        $('.bus-from-search').val(`${name}, ${country}`);
        $('.bus-from-info').text(`${name}, ${country}`);

        // Close dropdown
        const dropdown = $(this).closest('.dropdown-menu');
        const dropdownToggle = dropdown.prev('[data-bs-toggle="dropdown"]');
        const bsDropdown = new bootstrap.Dropdown(dropdownToggle[0]);
        bsDropdown.hide();
    });

    $(document).on('click', '.bus-to-option', function(e) {
        e.preventDefault();
        const name = $(this).data('name');
        const country = $(this).data('country');
        const value = $(this).data('value');

        $('.bus-to-search').val(`${name}, ${country}`);
        $('.bus-to-info').text(`${name}, ${country}`);

        // Close dropdown
        const dropdown = $(this).closest('.dropdown-menu');
        const dropdownToggle = dropdown.prev('[data-bs-toggle="dropdown"]');
        const bsDropdown = new bootstrap.Dropdown(dropdownToggle[0]);
        bsDropdown.hide();
    });

    // ========================================
    // Tour Traveller Count Controls
    // ========================================
    $(document).on('click', '.quantity-left-minus', function(e) {
        e.preventDefault();
        const field = $(this).attr('data-field');

        if (field && field.startsWith('tour_')) {
            const input = $(this).closest('.custom-increment').find('input[name="' + field + '"]');
            let value = parseInt(input.val());
            const minValue = parseInt(input.attr('min')) || 0;

            // Validate input value
            if (isNaN(value) || value < minValue) {
                value = minValue;
            }

            if (value > minValue) {
                value--;
                input.val(value);
                input.trigger('change');
            }
        }
    });

    $(document).on('click', '.quantity-right-plus', function(e) {
        e.preventDefault();
        const field = $(this).attr('data-field');

        if (field && field.startsWith('tour_')) {
            const input = $(this).closest('.custom-increment').find('input[name="' + field + '"]');
            let value = parseInt(input.val());
            const maxValue = parseInt(input.attr('max')) || 9;

            // Validate input value
            if (isNaN(value)) {
                value = 0;
            }

            if (value < maxValue) {
                value++;
                input.val(value);
                input.trigger('change');
            }
        }
    });

    // Update tour traveller summary when values change
    $(document).on('change', '.tour-adults-count, .tour-children-count, .tour-infants-count', function() {
        updateTourTravellerSummary();
    });

    function updateTourTravellerSummary() {
        let adults = parseInt($('.tour-adults-count').val()) || 2;
        let children = parseInt($('.tour-children-count').val()) || 0;
        let infants = parseInt($('.tour-infants-count').val()) || 0;

        // Validate minimum values
        if (adults < 1) adults = 1;
        if (children < 0) children = 0;
        if (infants < 0) infants = 0;

        const totalPersons = adults + children + infants;

        // Build summary text
        let summary = '';
        if (adults > 0) {
            summary += adults + (adults === 1 ? ' Adult' : ' Adults');
        }
        if (children > 0) {
            if (summary) summary += ', ';
            summary += children + (children === 1 ? ' Child' : ' Children');
        }
        if (infants > 0) {
            if (summary) summary += ', ';
            summary += infants + (infants === 1 ? ' Infant' : ' Infants');
        }

        // Update display
        $('.tour-total-persons').text(totalPersons);
        $('.tour-traveller-summary').text(summary || '2 Adults');
    }

    // Tour travellers apply button handler
    $(document).on('click', '.tour-travellers-apply', function(e) {
        e.preventDefault();
        updateTourTravellerSummary();
        // Close the dropdown
        const dropdown = $(this).closest('.dropdown-menu');
        const dropdownToggle = dropdown.prev('[data-bs-toggle="dropdown"]');
        const bsDropdown = new bootstrap.Dropdown(dropdownToggle[0]);
        bsDropdown.hide();
    });

    // Tour travellers cancel button handler
    $(document).on('click', '.tour-travellers-cancel', function(e) {
        e.preventDefault();
        // Close the dropdown without resetting values
        const dropdown = $(this).closest('.dropdown-menu');
        const dropdownToggle = dropdown.prev('[data-bs-toggle="dropdown"]');
        const bsDropdown = new bootstrap.Dropdown(dropdownToggle[0]);
        bsDropdown.hide();
    });

    // Initialize tour traveller summary on page load
    updateTourTravellerSummary();
});
</script>

<!-- Global API Configuration -->
<script>
    // Set global API base URL for consistent URL construction across the app
    window.apiBase = "{{ url('/') }}";
</script>

<!-- Dynamic Destination Refresh -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Function to refresh destinations
    function refreshDestinations() {
        fetch(window.apiBase + '/api/destinations/fresh')
            .then(response => response.json())
            .then(data => {
                updateDestinationsCarousel(data);
            })
            .catch(error => {
                console.log('Failed to refresh destinations:', error);
            });
    }

    // Function to update the destinations carousel
    function updateDestinationsCarousel(destinations) {
        const carousel = document.querySelector('.destination-slider');
        if (!carousel || !destinations.length) return;

        // Create new carousel items
        let newItems = '';
        destinations.forEach((destination, index) => {
            const delay = (index + 2) * 0.1;
            const rating = parseFloat(destination.rating);
            const fullStars = Math.floor(rating);
            const hasHalfStar = (rating - fullStars) >= 0.5;

            let starsHtml = '';
            for (let i = 1; i <= 5; i++) {
                if (i <= fullStars) {
                    starsHtml += '<i class="fa-solid fa-star filled me-1"></i>';
                } else if (i === fullStars + 1 && hasHalfStar) {
                    starsHtml += '<i class="fa-solid fa-star-half-stroke filled me-1"></i>';
                } else {
                    starsHtml += '<i class="fa-solid fa-star me-1"></i>';
                }
            }

            // Determine overlay content
            let overlayContent = '';
            if (destination.activityCount && destination.activityCount > 0) {
                overlayContent = `
                    <div class="col text-center">
                        <div class="count-info">
                            <span class="d-block mb-1 text-success">
                                <i class="isax isax-camera"></i>
                            </span>
                            <h6 class="fs-13 fw-medium">${destination.activityCount.toLocaleString()} Tours</h6>
                        </div>
                    </div>`;
            } else {
                // Default services display
                overlayContent = `
                    <div class="col border-end">
                        <div class="count-info text-center">
                            <span class="d-block mb-1 text-indigo">
                                <i class="isax isax-airplane"></i>
                            </span>
                            <h6 class="fs-13 fw-medium">Flights</h6>
                        </div>
                    </div>
                    <div class="col border-end">
                        <div class="count-info text-center">
                            <span class="d-block mb-1 text-cyan">
                                <i class="isax isax-buildings"></i>
                            </span>
                            <h6 class="fs-13 fw-medium">Hotels</h6>
                        </div>
                    </div>
                    <div class="col">
                        <div class="count-info text-center">
                            <span class="d-block mb-1 text-success">
                                <i class="isax isax-camera"></i>
                            </span>
                            <h6 class="fs-13 fw-medium">Tours</h6>
                        </div>
                    </div>`;
            }

            newItems += `
                <div class="destination-item mb-4 wow fadeInUp" data-wow-delay="${delay}s">
                    <img src="${destination.image}" alt="${destination.name}">
                    <div class="destination-info text-center">
                        <div class="destination-content">
                            <h5 class="mb-1 text-white">${destination.name}</h5>
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="rating d-flex align-items-center me-2">
                                    ${starsHtml}
                                </div>
                                <p class="fs-14 text-white">${destination.reviews.toLocaleString()} Reviews</p>
                            </div>
                        </div>
                        <div class="destination-overlay bg-white mt-2">
                            <div class="d-flex">
                                ${overlayContent}
                            </div>
                        </div>
                    </div>
                    <a href="${window.apiBase}/destination" class="overlay-circle-link"><i class="isax isax-arrow-right-1"></i></a>
                </div>`;
        });

        // Update carousel content
        carousel.innerHTML = newItems;

        // Reinitialize carousel if using Owl Carousel
        if (typeof $.fn.owlCarousel === 'function') {
            $('.destination-slider').owlCarousel('destroy');
            $('.destination-slider').owlCarousel({
                loop: true,
                margin: 20,
                nav: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                responsive: {
                    0: { items: 1 },
                    768: { items: 2 },
                    1200: { items: 3 },
                    1600: { items: 4 }
                }
            });
        }
    }

    // Refresh destinations every 10 minutes (600000 ms)
    setInterval(refreshDestinations, 600000);

    // Also refresh on page visibility change (when user returns to tab)
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            refreshDestinations();
        }
    });

    // ========================================
    // Deals Carousel - with cloned slides on left/right
    // Shows peek of prev/next slides with greyed overlay
    // ========================================
    (function() {
        const wrapper = document.querySelector('.deals-carousel-wrapper .carousel');
        if (!wrapper) return;

        const strip = wrapper.querySelector('.strip');
        if (!strip) return;

        const originalSlides = Array.from(strip.querySelectorAll('.slide'));
        if (!originalSlides.length) return;

        const prev = wrapper.querySelector('.prev');
        const next = wrapper.querySelector('.next');
        const greyedLeft = wrapper.querySelector('.greyed-area.left');
        const greyedRight = wrapper.querySelector('.greyed-area.right');

        // On mobile (≤640px) skip carousel JS entirely — CSS handles flat grid layout
        function isMobile() {
            return window.innerWidth <= 640;
        }

        function initMobileLayout() {
            strip.style.transform = '';
            strip.style.transition = '';
            if (prev) prev.style.display = 'none';
            if (next) next.style.display = 'none';
            if (greyedLeft) greyedLeft.style.display = 'none';
            if (greyedRight) greyedRight.style.display = 'none';
            // Remove clones so they don't show as extra tiles
            strip.querySelectorAll('.clone').forEach(el => el.remove());
        }

        if (isMobile()) {
            initMobileLayout();
            window.addEventListener('resize', function() {
                if (isMobile()) initMobileLayout();
            });
            return;
        }

        // Clone last slide and prepend it (for left peek)
        const lastClone = originalSlides[originalSlides.length - 1].cloneNode(true);
        lastClone.classList.add('clone', 'clone-left');
        strip.insertBefore(lastClone, strip.firstChild);

        // Clone first slide and append it (for right peek)
        const firstClone = originalSlides[0].cloneNode(true);
        firstClone.classList.add('clone', 'clone-right');
        strip.appendChild(firstClone);

        // Get all slides including clones
        const allSlides = strip.querySelectorAll('.slide');
        const totalSlides = originalSlides.length;
        
        // Start at index 1 (first real slide, after the clone)
        let currentIndex = 1;

        function getSlideWidth() {
            return allSlides[0].getBoundingClientRect().width;
        }

        function updateCarousel(animate = true) {
            if (isMobile()) { initMobileLayout(); return; }
            const slideWidth = getSlideWidth();
            const offset = -(currentIndex * slideWidth);
            
            if (animate) {
                strip.style.transition = 'transform 0.4s ease-in-out';
            } else {
                strip.style.transition = 'none';
            }
            
            strip.style.transform = `translateX(${offset}px)`;

            // Update navigation visibility
            // Hide prev on first real slide, hide next on last real slide
            if (prev) {
                prev.classList.toggle('hidden', currentIndex <= 1);
            }
            if (next) {
                next.classList.toggle('hidden', currentIndex >= totalSlides);
            }
        }

        if (prev) {
            prev.addEventListener('click', function() {
                if (currentIndex > 1) {
                    currentIndex--;
                    updateCarousel();
                }
            });
        }

        if (next) {
            next.addEventListener('click', function() {
                if (currentIndex < totalSlides) {
                    currentIndex++;
                    updateCarousel();
                }
            });
        }

        // Initial position (no animation)
        updateCarousel(false);

        // Handle window resize
        window.addEventListener('resize', function() {
            if (isMobile()) { initMobileLayout(); return; }
            updateCarousel(false);
        });
    })();
    
    // ========================================
    // Villas Carousel - Infinite with Clones
    // ========================================
    (function() {
        const carousel = document.getElementById('villas-carousel');
        if (!carousel) return;

        const strip = carousel.querySelector('.strip');
        if (!strip) return;

        const originalSlides = Array.from(strip.querySelectorAll('.slide'));
        if (!originalSlides.length) return;
        
        const totalOriginal = originalSlides.length;

        const prev = carousel.querySelector('.prev');
        const next = carousel.querySelector('.next');

        // On mobile (≤1010px) skip carousel JS — CSS handles stacked layout
        function isMobile() {
            return window.innerWidth <= 1010;
        }

        function initMobileLayout() {
            strip.style.transform = '';
            strip.style.transition = '';
            strip.style.width = '';
            if (prev) prev.style.display = 'none';
            if (next) next.style.display = 'none';
            // Remove clones so they don't show as extra cards
            strip.querySelectorAll('.clone').forEach(el => el.remove());
            // Fix wrapper/carousel heights so stacked slides aren't clipped
            const wrapper = carousel.closest('.villas-carousel-wrapper');
            if (wrapper) { wrapper.style.height = 'auto'; wrapper.style.overflow = 'visible'; }
            carousel.style.height = 'auto';
            carousel.style.overflow = 'visible';
            strip.style.display = 'block';
            strip.style.height = 'auto';
            // Make all slides visible, full-width, single-column grid
            strip.querySelectorAll('.slide').forEach(slide => {
                slide.classList.add('active');
                slide.style.display = 'grid';
                slide.style.gridTemplateColumns = '1fr';
                slide.style.gridTemplateRows = 'auto';
                slide.style.width = '100%';
                slide.style.minWidth = '0';
                slide.style.height = 'auto';
                slide.style.flex = 'none';
                slide.style.marginBottom = '12px';
                // Fix each tile's inline grid placement
                slide.querySelectorAll('.villa-tile').forEach(tile => {
                    tile.style.gridColumn = '1';
                    tile.style.gridRow = 'auto';
                    tile.style.width = '100%';
                    tile.style.minHeight = '260px';
                });
            });
        }

        if (isMobile()) {
            initMobileLayout();
            window.addEventListener('resize', function() {
                if (isMobile()) initMobileLayout();
            });
            return;
        }

        // Clone last slide and prepend, clone first slide and append
        const lastClone = originalSlides[totalOriginal - 1].cloneNode(true);
        const firstClone = originalSlides[0].cloneNode(true);
        lastClone.classList.add('clone');
        firstClone.classList.add('clone');
        
        strip.insertBefore(lastClone, originalSlides[0]);
        strip.appendChild(firstClone);
        
        // Now get all slides including clones
        const allSlides = Array.from(strip.querySelectorAll('.slide'));
        
        const SLIDE_WIDTH = 940;
        const SLIDE_MARGIN = 10;
        const SLIDE_TOTAL_WIDTH = SLIDE_WIDTH + (SLIDE_MARGIN * 2);
        
        // Start at index 1 (first real slide, after the prepended clone)
        let currentIndex = 1;
        let isTransitioning = false;

        function updateCarousel(animate = true) {
            if (isMobile()) { initMobileLayout(); return; }
            const viewportWidth = window.innerWidth;
            
            // Center the current slide
            const centerPosition = (viewportWidth - SLIDE_WIDTH) / 2;
            const slideLeftPosition = currentIndex * SLIDE_TOTAL_WIDTH;
            const offset = centerPosition - slideLeftPosition - SLIDE_MARGIN;
            
            if (animate) {
                strip.style.transition = 'transform 0.5s ease-in-out';
            } else {
                strip.style.transition = 'none';
            }
            
            strip.style.transform = `translateX(${offset}px)`;

            // Update active class on all slides
            allSlides.forEach((slide, index) => {
                if (index === currentIndex) {
                    slide.classList.add('active');
                } else {
                    slide.classList.remove('active');
                }
            });
        }

        function handleTransitionEnd() {
            isTransitioning = false;
            
            // If we're at the first clone (index 0), jump to last real slide
            if (currentIndex === 0) {
                currentIndex = totalOriginal;
                updateCarousel(false);
            }
            // If we're at the last clone (index = totalOriginal + 1), jump to first real slide
            else if (currentIndex === totalOriginal + 1) {
                currentIndex = 1;
                updateCarousel(false);
            }
        }

        strip.addEventListener('transitionend', handleTransitionEnd);

        function goToNext() {
            if (isTransitioning) return;
            isTransitioning = true;
            currentIndex++;
            updateCarousel(true);
        }

        function goToPrev() {
            if (isTransitioning) return;
            isTransitioning = true;
            currentIndex--;
            updateCarousel(true);
        }

        if (prev) {
            prev.addEventListener('click', goToPrev);
        }

        if (next) {
            next.addEventListener('click', goToNext);
        }

        // Initial position (no animation)
        setTimeout(function() {
            updateCarousel(false);
        }, 50);

        // Handle window resize
        window.addEventListener('resize', function() {
            if (isMobile()) { initMobileLayout(); return; }
            updateCarousel(false);
        });
        
        // Auto-advance every 5 seconds
        let autoPlay = setInterval(goToNext, 5000);
        
        // Pause on hover
        carousel.addEventListener('mouseenter', function() {
            clearInterval(autoPlay);
        });
        
        carousel.addEventListener('mouseleave', function() {
            autoPlay = setInterval(goToNext, 5000);
        });
    })();
});
</script>

<!-- Flight Calendar, Villas Carousel, Trending Hotels, and Popular Travellers styles are in resources/css/style.css -->

<!-- Destination Data for Popular Travellers Section (loaded from external file) -->
<script src="{{ asset('build/js/destination-data.js') }}"></script>

<!-- Popular with Travellers Section Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // User location data
    let userCountry = 'your area';
    let userCountryCode = '';
    
    // Use the destinationData from the external file (window.destinationData)
    const destinationData = window.destinationData || {
        // Fallback default data if external file fails to load
        'default': {
            domestic: [
                { name: 'Hotels near me', destination: '' },
                { name: 'City center hotels', destination: 'city center' },
                { name: 'Beach hotels', destination: 'beach' }
            ],
            international: [
                { name: 'Hotels in Dubai', destination: 'Dubai' },
                { name: 'Hotels in London', destination: 'London' },
                { name: 'Hotels in Paris', destination: 'Paris' },
                { name: 'Hotels in New York', destination: 'New York' }
            ],
            hotels: [
                { name: 'Luxury Hotels', destination: 'luxury', type: 'luxury' },
                { name: 'Budget Hotels', destination: 'budget', type: 'budget' }
            ],
            villas: [
                { name: 'Beach Villas', destination: 'beach', type: 'villa' },
                { name: 'Luxury Villas', destination: 'luxury', type: 'villa' }
            ],
            airbnbs: [
                { name: 'Entire homes', destination: 'home', type: 'airbnb' },
                { name: 'Apartments', destination: 'apartment', type: 'airbnb' }
            ]
        }
    };
    
    // Function to render destination links
    function renderDestinationLinks(containerId, destinations) {
        const container = document.getElementById(containerId);
        if (!container || !destinations || destinations.length === 0) {
            container.innerHTML = '<div class="col-12 text-center py-4"><p class="text-muted">No recommendations available</p></div>';
            return;
        }
        
        // Build proper URL using window.apiBase and hotel-grid route
        const baseUrl = window.apiBase || '';
        
        // Calculate default check-in (7 days from now) and check-out (8 days from now) dates
        const today = new Date();
        const checkInDate = new Date(today);
        checkInDate.setDate(today.getDate() + 7);
        const checkOutDate = new Date(today);
        checkOutDate.setDate(today.getDate() + 8);
        
        // Format dates as DD/MM/YYYY (matching the hotel search form format)
        const formatDate = (date) => {
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        };
        
        const checkIn = formatDate(checkInDate);
        const checkOut = formatDate(checkOutDate);
        
        let html = '<div class="col-12"><div class="destination-links-grid">';
        destinations.forEach(dest => {
            // Construct URL: baseUrl + /hotel-grid?destination=X (with dates, guests, and optional extras)
            let fullUrl = baseUrl + '/hotel-grid?destination=' + encodeURIComponent(dest.destination || dest.name.replace(' hotels', '').replace('Hotels in ', '').replace('Airbnbs in ', '').replace('Villas in ', ''));
            
            // Add check-in and check-out dates
            fullUrl += '&check_in=' + encodeURIComponent(checkIn);
            fullUrl += '&check_out=' + encodeURIComponent(checkOut);
            
            // Add default guest counts (2 adults, 0 children, 1 room)
            fullUrl += '&adults=2&children=0&rooms=1';
            
            // Add optional parameters if present
            if (dest.type) fullUrl += '&type=' + encodeURIComponent(dest.type);
            if (dest.brand) fullUrl += '&brand=' + encodeURIComponent(dest.brand);
            if (dest.name_filter) fullUrl += '&name=' + encodeURIComponent(dest.name_filter);
            
            html += `
                <div class="traveller-destination-item">
                    <a href="${fullUrl}">${dest.name}</a>
                </div>
            `;
        });
        html += '</div></div>';
        container.innerHTML = html;
    }
    
    // Function to load destinations for a country
    function loadDestinationsForCountry(countryCode) {
        const data = destinationData[countryCode] || destinationData['default'];
        
        renderDestinationLinks('domestic-cities-list', data.domestic);
        renderDestinationLinks('international-cities-list', data.international);
        renderDestinationLinks('hotels-list', data.hotels);
        renderDestinationLinks('villas-list', data.villas);
        renderDestinationLinks('airbnbs-list', data.airbnbs);
    }
    
    // Fetch user location and update section
    async function initPopularTravellersSection() {
        try {
            const response = await fetch('{{ url("/api/user/location") }}');
            const data = await response.json();
            
            if (data.success && data.country) {
                userCountry = data.country;
                userCountryCode = data.country_code || '';
                
                // Update the heading with user's country
                const countrySpan = document.querySelector('.user-country-name');
                if (countrySpan) {
                    countrySpan.textContent = userCountry;
                }
                
                // Load destinations for this country
                loadDestinationsForCountry(userCountryCode);
            } else {
                // Use default data
                loadDestinationsForCountry('default');
            }
        } catch (error) {
            console.log('Could not fetch user location, using defaults');
            loadDestinationsForCountry('default');
        }
    }
    
    // Initialize the section
    initPopularTravellersSection();
});
</script>

<!-- Flight Calendar Prices Script -->
<script>
    // Set API URLs globally BEFORE the script loads
    // Construct URLs using the global apiBase for maximum flexibility
    // Prices are fetched from Duffel API and cached server-side for 30 minutes
    window.flightCalendarConfig = {
        // Primary endpoint for calendar prices (Duffel-based with server caching)
        cheapestDatesUrl: window.apiBase + '/api/flights/cheapest-dates',
        // Fallback calendar endpoint
        calendarUrl: window.apiBase + '/api/flight-calendar',
        // Client-side cache TTL (30 minutes to match server)
        cacheTTL: 1800000
    };
</script>
<script src="{{ asset('build/js/flight-calendar-prices.js') }}"></script>

<!-- Help Search Auto-suggest Styles -->
<style>
    .update-sec {
        overflow: visible !important;
    }
    .help-search-form {
        position: relative;
        z-index: 100;
    }
    .help-search-form .input-group {
        position: relative;
    }
    .help-suggestions-dropdown {
        position: absolute;
        top: calc(100% + 8px);
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 512px;
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        z-index: 9999;
        display: none;
        max-height: 400px;
        overflow-y: auto;
    }
    .help-suggestions-dropdown.show {
        display: block;
    }
    .help-suggestion-category {
        padding: 10px 16px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        position: sticky;
        top: 0;
    }
    .help-suggestion-item {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        cursor: pointer;
        transition: background 0.2s;
        border-bottom: 1px solid #f0f0f0;
    }
    .help-suggestion-item:last-child {
        border-bottom: none;
    }
    .help-suggestion-item:hover,
    .help-suggestion-item.active {
        background: #fff5f4;
    }
    .help-suggestion-item i {
        font-size: 18px;
        color: #CF3425;
        margin-right: 12px;
        width: 24px;
        text-align: center;
    }
    .help-suggestion-content {
        flex: 1;
    }
    .help-suggestion-title {
        font-weight: 500;
        color: #333;
        margin-bottom: 2px;
    }
    .help-suggestion-title mark {
        background: #fff3cd;
        padding: 0 2px;
        border-radius: 2px;
    }
    .help-suggestion-desc {
        font-size: 12px;
        color: #6c757d;
    }
    .popular-help-topics {
        position: relative;
        z-index: 1;
    }
    .popular-help-topics .badge {
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        padding: 6px 12px;
    }
    .popular-help-topics .badge:hover {
        background: #CF3425 !important;
        color: #fff !important;
    }
    .update-bg {
        position: relative;
        z-index: 0;
    }
</style>

<!-- Help Search Auto-suggest Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const helpSearchInput = document.getElementById('help-search-input');
    const suggestionsDropdown = document.getElementById('help-suggestions');
    
    if (!helpSearchInput || !suggestionsDropdown) return;

    // Comprehensive FAQ topics database
    const faqTopics = [
        // Flights - Baggage
        { category: 'Flights', icon: 'fa-solid fa-suitcase', title: 'Baggage allowance', desc: 'Checked bags, carry-on limits & fees', keywords: ['bag', 'baggage', 'luggage', 'suitcase', 'carry', 'checked', 'allowance', 'weight', 'kg', 'pounds'] },
        { category: 'Flights', icon: 'fa-solid fa-suitcase-rolling', title: 'Carry-on baggage rules', desc: 'Size limits and what you can bring', keywords: ['carry', 'hand', 'cabin', 'bag', 'size', 'dimensions'] },
        { category: 'Flights', icon: 'fa-solid fa-ban', title: 'Prohibited items', desc: 'What you cannot bring on a plane', keywords: ['prohibited', 'banned', 'restricted', 'not allowed', 'forbidden', 'dangerous'] },
        { category: 'Flights', icon: 'fa-solid fa-guitar', title: 'Sports & musical equipment', desc: 'Transporting oversized items', keywords: ['sports', 'musical', 'instrument', 'guitar', 'golf', 'ski', 'surfboard', 'bicycle'] },
        
        // Flights - Special Passengers
        { category: 'Flights', icon: 'fa-solid fa-child', title: 'Unaccompanied minors', desc: 'Children traveling alone policies', keywords: ['unaccompanied', 'minor', 'child', 'alone', 'kid', 'young', 'teen', 'UM'] },
        { category: 'Flights', icon: 'fa-solid fa-baby', title: 'Traveling with infants', desc: 'Baby bassinet, strollers & essentials', keywords: ['infant', 'baby', 'toddler', 'newborn', 'bassinet', 'stroller', 'car seat'] },
        { category: 'Flights', icon: 'fa-solid fa-person-pregnant', title: 'Pregnant travelers', desc: 'Flying while pregnant guidelines', keywords: ['pregnant', 'pregnancy', 'expecting', 'maternity'] },
        { category: 'Flights', icon: 'fa-solid fa-wheelchair', title: 'Special assistance', desc: 'Wheelchair, medical & mobility assistance', keywords: ['wheelchair', 'disabled', 'disability', 'mobility', 'assistance', 'special needs', 'medical'] },
        
        // Flights - Pets
        { category: 'Flights', icon: 'fa-solid fa-dog', title: 'Traveling with pets', desc: 'Pet policies, carriers & requirements', keywords: ['pet', 'dog', 'cat', 'animal', 'carrier', 'cabin', 'cargo'] },
        { category: 'Flights', icon: 'fa-solid fa-paw', title: 'Pet carrier requirements', desc: 'Approved carriers and sizing', keywords: ['carrier', 'crate', 'kennel', 'pet', 'size', 'approved'] },
        { category: 'Flights', icon: 'fa-solid fa-file-medical', title: 'Pet documentation', desc: 'Health certificates & vaccinations', keywords: ['pet', 'health', 'certificate', 'vaccination', 'vet', 'documentation'] },
        
        // Flights - Check-in & Boarding
        { category: 'Flights', icon: 'fa-solid fa-desktop', title: 'Online check-in', desc: 'How to check in online before your flight', keywords: ['check-in', 'checkin', 'online', 'web', 'app', 'mobile'] },
        { category: 'Flights', icon: 'fa-solid fa-ticket', title: 'Boarding pass', desc: 'Get and print your boarding pass', keywords: ['boarding', 'pass', 'ticket', 'print', 'mobile', 'digital'] },
        { category: 'Flights', icon: 'fa-solid fa-chair', title: 'Seat selection', desc: 'Choose your preferred seat', keywords: ['seat', 'selection', 'choose', 'window', 'aisle', 'legroom', 'extra'] },
        { category: 'Flights', icon: 'fa-solid fa-clock', title: 'Airport arrival time', desc: 'When to arrive at the airport', keywords: ['arrival', 'time', 'early', 'how long', 'before', 'hours'] },
        
        // Flights - Changes & Cancellations
        { category: 'Flights', icon: 'fa-solid fa-rotate', title: 'Change my flight', desc: 'Modify dates, times or destination', keywords: ['change', 'modify', 'reschedule', 'different', 'date', 'time'] },
        { category: 'Flights', icon: 'fa-solid fa-ban', title: 'Cancel my booking', desc: 'Flight cancellation process', keywords: ['cancel', 'cancellation', 'void', 'stop'] },
        { category: 'Flights', icon: 'fa-solid fa-money-bill-wave', title: 'Refund policy', desc: 'Get a refund for your booking', keywords: ['refund', 'money back', 'reimburse', 'return', 'credit'] },
        { category: 'Flights', icon: 'fa-solid fa-plane-slash', title: 'Flight delay or cancellation', desc: 'What to do if your flight is affected', keywords: ['delay', 'delayed', 'cancelled', 'disruption', 'compensation'] },
        
        // Flights - Documents
        { category: 'Flights', icon: 'fa-solid fa-passport', title: 'Passport requirements', desc: 'Passport validity and rules', keywords: ['passport', 'document', 'id', 'identity', 'valid', 'expire'] },
        { category: 'Flights', icon: 'fa-solid fa-stamp', title: 'Visa requirements', desc: 'Do I need a visa?', keywords: ['visa', 'entry', 'requirement', 'travel document'] },
        { category: 'Flights', icon: 'fa-solid fa-file-lines', title: 'Travel documents', desc: 'Required documents for travel', keywords: ['document', 'paperwork', 'required', 'need'] },
        
        // Hotels
        { category: 'Hotels', icon: 'fa-solid fa-bed', title: 'Hotel check-in/check-out times', desc: 'Standard hotel arrival and departure', keywords: ['hotel', 'check-in', 'check-out', 'time', 'early', 'late', 'arrival'] },
        { category: 'Hotels', icon: 'fa-solid fa-ban', title: 'Hotel cancellation policy', desc: 'Cancel or modify hotel booking', keywords: ['hotel', 'cancel', 'cancellation', 'free', 'policy', 'deadline'] },
        { category: 'Hotels', icon: 'fa-solid fa-credit-card', title: 'Hotel payment', desc: 'Payment methods and timing', keywords: ['hotel', 'payment', 'pay', 'credit card', 'deposit'] },
        { category: 'Hotels', icon: 'fa-solid fa-bell-concierge', title: 'Hotel amenities', desc: 'WiFi, parking, breakfast & more', keywords: ['hotel', 'amenities', 'wifi', 'parking', 'breakfast', 'pool', 'gym'] },
        
        // Bookings & Payments
        { category: 'Bookings', icon: 'fa-solid fa-receipt', title: 'View my booking', desc: 'Find and manage your reservation', keywords: ['booking', 'reservation', 'view', 'find', 'confirmation', 'itinerary'] },
        { category: 'Bookings', icon: 'fa-solid fa-envelope', title: 'Confirmation email', desc: 'Resend booking confirmation', keywords: ['confirmation', 'email', 'resend', 'not received', 'missing'] },
        { category: 'Bookings', icon: 'fa-solid fa-credit-card', title: 'Payment methods', desc: 'Accepted payment options', keywords: ['payment', 'pay', 'credit', 'debit', 'card', 'mpesa', 'paypal'] },
        { category: 'Bookings', icon: 'fa-solid fa-shield', title: 'Price guarantee', desc: 'Best price guarantee policy', keywords: ['price', 'guarantee', 'match', 'best', 'cheaper'] },
        
        // Tours & Activities
        { category: 'Tours', icon: 'fa-solid fa-camera', title: 'Tour booking', desc: 'How to book tours and activities', keywords: ['tour', 'activity', 'excursion', 'booking', 'experience'] },
        { category: 'Tours', icon: 'fa-solid fa-ticket', title: 'Tour voucher', desc: 'Using your tour voucher', keywords: ['tour', 'voucher', 'ticket', 'confirmation', 'redeem'] },
        { category: 'Tours', icon: 'fa-solid fa-rotate-left', title: 'Tour cancellation', desc: 'Cancel or reschedule tours', keywords: ['tour', 'cancel', 'reschedule', 'refund', 'change'] },
        
        // Account & Support
        { category: 'Account', icon: 'fa-solid fa-user', title: 'Create an account', desc: 'Register for benefits and rewards', keywords: ['account', 'register', 'sign up', 'create', 'new'] },
        { category: 'Account', icon: 'fa-solid fa-key', title: 'Reset password', desc: 'Forgot or change your password', keywords: ['password', 'forgot', 'reset', 'change', 'login'] },
        { category: 'Support', icon: 'fa-solid fa-headset', title: 'Contact support', desc: 'Get help from our team', keywords: ['contact', 'support', 'help', 'customer service', 'call', 'phone', 'email'] }
    ];

    let currentFocus = -1;

    // Search and filter topics
    function searchTopics(query) {
        if (!query || query.length < 2) return [];
        
        const lowerQuery = query.toLowerCase();
        const words = lowerQuery.split(/\s+/);
        
        return faqTopics.filter(topic => {
            // Check title
            if (topic.title.toLowerCase().includes(lowerQuery)) return true;
            // Check description
            if (topic.desc.toLowerCase().includes(lowerQuery)) return true;
            // Check keywords
            return topic.keywords.some(keyword => 
                words.some(word => keyword.includes(word) || word.includes(keyword))
            );
        }).slice(0, 8); // Limit to 8 results
    }

    // Highlight matching text
    function highlightMatch(text, query) {
        if (!query) return text;
        const regex = new RegExp(`(${query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
        return text.replace(regex, '<mark>$1</mark>');
    }

    // Render suggestions
    function renderSuggestions(topics, query) {
        if (!topics.length) {
            suggestionsDropdown.classList.remove('show');
            return;
        }

        let html = '';
        let currentCategory = '';
        
        topics.forEach((topic, index) => {
            if (topic.category !== currentCategory) {
                currentCategory = topic.category;
                html += `<div class="help-suggestion-category">${currentCategory}</div>`;
            }
            html += `
                <div class="help-suggestion-item" data-index="${index}" data-query="${encodeURIComponent(topic.title)}">
                    <i class="${topic.icon}"></i>
                    <div class="help-suggestion-content">
                        <div class="help-suggestion-title">${highlightMatch(topic.title, query)}</div>
                        <div class="help-suggestion-desc">${topic.desc}</div>
                    </div>
                </div>
            `;
        });

        suggestionsDropdown.innerHTML = html;
        suggestionsDropdown.classList.add('show');
        currentFocus = -1;

        // Add click handlers
        document.querySelectorAll('.help-suggestion-item').forEach(item => {
            item.addEventListener('click', function() {
                const query = decodeURIComponent(this.dataset.query);
                helpSearchInput.value = query;
                suggestionsDropdown.classList.remove('show');
                helpSearchInput.closest('form').submit();
            });
        });
    }

    // Input event handler with debounce
    let debounceTimer;
    helpSearchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = this.value.trim();
        
        debounceTimer = setTimeout(() => {
            const results = searchTopics(query);
            renderSuggestions(results, query);
        }, 150);
    });

    // Keyboard navigation
    helpSearchInput.addEventListener('keydown', function(e) {
        const items = suggestionsDropdown.querySelectorAll('.help-suggestion-item');
        
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            currentFocus++;
            if (currentFocus >= items.length) currentFocus = 0;
            setActiveItem(items);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            currentFocus--;
            if (currentFocus < 0) currentFocus = items.length - 1;
            setActiveItem(items);
        } else if (e.key === 'Enter' && currentFocus > -1) {
            e.preventDefault();
            items[currentFocus]?.click();
        } else if (e.key === 'Escape') {
            suggestionsDropdown.classList.remove('show');
        }
    });

    function setActiveItem(items) {
        items.forEach((item, index) => {
            item.classList.toggle('active', index === currentFocus);
        });
        if (items[currentFocus]) {
            items[currentFocus].scrollIntoView({ block: 'nearest' });
        }
    }

    // Close on click outside
    document.addEventListener('click', function(e) {
        if (!helpSearchInput.contains(e.target) && !suggestionsDropdown.contains(e.target)) {
            suggestionsDropdown.classList.remove('show');
        }
    });

    // Show suggestions on focus if there's text
    helpSearchInput.addEventListener('focus', function() {
        const query = this.value.trim();
        if (query.length >= 2) {
            const results = searchTopics(query);
            renderSuggestions(results, query);
        }
    });
});
</script>

@endsection
