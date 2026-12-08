<?php $page="flight-list";?>
@extends('layout.mainlayout')

@section('title', 'Flight Lists')

@section('content')

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Hero Image Section - Shows when uploaded (without breadcrumb) -->
    @php
        use App\Models\Setting;
        $flightListHeroImage = Setting::getValue('flight_list_hero_image');
    @endphp
    @if($flightListHeroImage)
    <div class="hero-section" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('{{ asset('storage/' . $flightListHeroImage) }}'); background-size: cover; background-position: center; height: 250px;">
        <div class="container h-100">
            <div class="row h-100 align-items-end pb-4">
                <div class="col-md-12 col-12 text-center">
                    <h2 class="breadcrumb-title mb-2 text-white">Flights</h2>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Breadcrumb - Only show when no hero image is uploaded -->
    @unless($flightListHeroImage)
    <div class="breadcrumb-bar breadcrumb-bg-05 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Flights</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item">Flight</li>
                            <li class="breadcrumb-item active" aria-current="page">Flight Lists</li>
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

            <!-- Flight Search -->
            <div class="card">
                <div class="card-body">
                    <div class="banner-form">
                        <form action="{{ route('flights.search') }}" method="post" id="flight-search-form">
                            @csrf
                            <!-- Trip Type -->
                            <input type="hidden" name="view_type" value="list">
                            <input type="hidden" name="trip_type" id="trip-type" value="{{ $searchParams['trip_type'] ?? 'oneway' }}">
                            <input type="hidden" name="passengers" id="passengers" value="{{ $searchParams['passengers'] ?? 1 }}">
                            <input type="hidden" name="cabin_class" id="cabin_class" value="{{ $searchParams['cabin_class'] ?? '' }}">
                            
                            <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                                <div class="d-flex align-items-center flex-wrap">
                                    <div class="dropdown me-3 mb-2">
                                        @php
                                            $tripTypeLabels = [
                                                'oneway' => 'One-way',
                                                'roundtrip' => 'Round Trip',
                                                'multiway' => 'Multi City'
                                            ];
                                            $currentTripType = $searchParams['trip_type'] ?? 'oneway';
                                            $currentTripLabel = $tripTypeLabels[$currentTripType] ?? 'One-way';
                                        @endphp
                                        <button class="btn btn-outline-secondary dropdown-toggle fs-14 py-1 px-3" type="button" id="tripTypeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="isax isax-arrow-swap-horizontal me-1"></i> <span class="trip-type-text">{{ $currentTripLabel }}</span>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="tripTypeDropdown">
                                            <li><a class="dropdown-item trip-type-option {{ $currentTripType == 'oneway' ? 'active' : '' }}" href="#" data-value="oneway">One-way</a></li>
                                            <li><a class="dropdown-item trip-type-option {{ $currentTripType == 'roundtrip' ? 'active' : '' }}" href="#" data-value="roundtrip">Round Trip</a></li>
                                            <li><a class="dropdown-item trip-type-option {{ $currentTripType == 'multiway' ? 'active' : '' }}" href="#" data-value="multiway">Multi City</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <h6 class="fw-medium fs-16 mb-2">Edit your search & find better flights</h6>
                            </div>

                            @if(!empty($isMultiway))
                                <div class="d-flex justify-content-center mb-2">
                                    <div class="alert alert-info mb-0 d-none d-lg-flex align-items-center justify-content-center" style="max-width:560px;">
                                        <div class="me-3"><strong>Flight {!! $currentLeg !!} of {!! $totalLegs !!}</strong></div>
                                        <div class="small text-muted">Confirm to view the next leg</div>
                                    </div>
                                    <div class="alert alert-info mb-0 d-lg-none w-100 text-center">Selecting flight <strong>#{!! $currentLeg !!}</strong> of <strong>{!! $totalLegs !!}</strong>. After you confirm, we'll show flights for the next leg.</div>
                                </div>
                            @endif

                            @if(!empty($isRoundTrip))
                                <div class="d-flex justify-content-center mb-2">
                                    @if(($roundTripPhase ?? 'outbound') === 'outbound')
                                        <div class="alert alert-info mb-0 d-none d-lg-flex align-items-center justify-content-center" style="max-width:660px;">
                                            <div class="me-3"><i class="isax isax-airplane me-2"></i><strong>Step 1 of 2: Select Your Departure Flight</strong></div>
                                            <div class="small text-muted">Choose your outbound flight, then select your return</div>
                                        </div>
                                        <div class="alert alert-info mb-0 d-lg-none w-100 text-center">
                                            <i class="isax isax-airplane me-2"></i><strong>Step 1 of 2</strong><br>
                                            <small>Select your departure flight</small>
                                        </div>
                                    @else
                                        <div class="alert alert-success mb-0 d-none d-lg-flex align-items-center justify-content-center" style="max-width:660px;">
                                            <div class="me-3"><i class="isax isax-airplane me-2"></i><strong>Step 2 of 2: Select Your Return Flight</strong></div>
                                            <div class="small text-muted">
                                                @if(!empty($outboundFlight))
                                                    Departure: {{ $outboundFlight['airline_name'] ?? '' }} {{ $outboundFlight['origin_code'] ?? '' }} → {{ $outboundFlight['destination_code'] ?? '' }}
                                                @endif
                                            </div>
                                        </div>
                                        <div class="alert alert-success mb-0 d-lg-none w-100 text-center">
                                            <i class="isax isax-airplane me-2"></i><strong>Step 2 of 2</strong><br>
                                            <small>Select your return flight</small>
                                            @if(!empty($outboundFlight))
                                                <br><small class="text-muted">Departure: {{ $outboundFlight['airline_name'] ?? '' }}</small>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="normal-trip">
                                <div class="d-lg-flex">
                                    <div class="d-flex  form-info">
                                        <div class="form-item dropdown">
                                            <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                <label class="form-label fs-14 text-default mb-1">From</label>
                                                <input type="text" class="form-control" name="origin_display" placeholder="Select Origin" readonly value="{{ $searchParams['origin_city'] ?? '' }}">
                                                <p class="fs-12 mb-0 origin-airport">{{ ($searchParams['origin_iata'] ?? '') }} {{ $searchParams['origin_airport'] ?? 'Airport' }}</p>
                                                <input type="hidden" name="origin" class="origin-value" value="{{ $searchParams['origin'] ?? '' }}">
                                            </div>
                                            <div class="dropdown-menu dropdown-md p-0">
                                                <div class="input-search p-3 border-bottom">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control origin-search" placeholder="Search Location">
                                                        <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                                    </div>
                                                </div>
                                                <ul class="origin-list">
                                                    @forelse($popularAirports as $airport)
                                                    <li class="border-bottom">
                                                        <a class="dropdown-item airport-option" href="#" data-iata="{{ $airport->iata }}" data-city="{{ $airport->city }}" data-country="{{ $airport->country }}">
                                                            <h6 class="fs-16 fw-medium">{{ $airport->city }} ({{ $airport->iata }})</h6>
                                                            <p>{{ $airport->name ?? $airport->country }}</p>
                                                        </a>
                                                    </li>
                                                    @empty
                                                    <li><p class="p-3 text-muted">No airports found</p></li>
                                                    @endforelse
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="form-item dropdown ps-2 ps-sm-3">
                                            <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                <label class="form-label fs-14 text-default mb-1">To</label>
                                                <input type="text" class="form-control" name="destination_display" placeholder="Select Destination" readonly value="{{ $searchParams['destination_city'] ?? '' }}">
                                                <p class="fs-12 mb-0 destination-airport">{{ ($searchParams['destination_iata'] ?? '') }} {{ $searchParams['destination_airport'] ?? 'Airport' }}</p>
                                                <span class="way-icon badge badge-primary rounded-pill translate-middle">
                                                    <i class="fa-solid fa-arrow-right-arrow-left"></i>
                                                </span>
                                                <input type="hidden" name="destination" class="destination-value" value="{{ $searchParams['destination'] ?? '' }}">
                                            </div>
                                            <div class="dropdown-menu dropdown-md p-0">
                                                <div class="input-search p-3 border-bottom">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control destination-search" placeholder="Search Location">
                                                        <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                                    </div>
                                                </div>
                                                <ul class="destination-list">
                                                    @forelse($popularAirports as $airport)
                                                    <li class="border-bottom">
                                                        <a class="dropdown-item airport-option" href="#" data-iata="{{ $airport->iata }}" data-city="{{ $airport->city }}" data-country="{{ $airport->country }}">
                                                            <h6 class="fs-16 fw-medium">{{ $airport->city }} ({{ $airport->iata }})</h6>
                                                            <p>{{ $airport->name ?? $airport->country }}</p>
                                                        </a>
                                                    </li>
                                                    @empty
                                                    <li><p class="p-3 text-muted">No airports found</p></li>
                                                    @endforelse
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="form-item">
                                            <label class="form-label fs-14 text-default mb-1">Departure</label>
                                            <?php
                                                $depDate = $searchParams['departure_date'] ?? null;
                                                $depFormatted = '';
                                                $depDay = 'Select date';
                                                if (!empty($depDate)) {
                                                    // Use the date directly since it's already in YYYY-MM-DD format
                                                    $depFormatted = $depDate;
                                                    $depDay = date('l', strtotime($depDate));
                                                }
                                            ?>
                                            <input type="text" class="form-control datetimepicker departure-date" placeholder="Select Date" name="departure_date" value="{{ $depFormatted }}" data-initial-date="{{ $depFormatted }}">
                                            <p class="fs-12 mb-0 departure-day">{{ $depDay }}</p>
                                        </div>
                                        <div class="form-item round-drip return-trip" style="display: {{ ($searchParams['trip_type'] ?? 'oneway') == 'roundtrip' ? 'block' : 'none' }};">
                                            <label class="form-label fs-14 text-default mb-1">Return</label>
                                            <?php
                                                $retDate = $searchParams['return_date'] ?? null;
                                                $retFormatted = '';
                                                $retDay = 'Select date';
                                                if (!empty($retDate)) {
                                                    // Use the date directly since it's already in YYYY-MM-DD format
                                                    $retFormatted = $retDate;
                                                    $retDay = date('l', strtotime($retDate));
                                                }
                                            ?>
                                            <input type="text" class="form-control datetimepicker return-date" placeholder="Select Date" name="return_date" value="{{ $retFormatted }}" data-initial-date="{{ $retFormatted }}">
                                            <p class="fs-12 mb-0 return-day">{{ $retDay }}</p>
                                        </div>
                                        <div class="form-item dropdown">
                                            <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                <label class="form-label fs-14 text-default mb-1">Travellers and cabin class</label>
                                                <h5><span class="total-persons">{{ $searchParams['passengers'] ?? 1 }}</span> <span class="fw-normal fs-14">Persons</span></h5>
                                                @php
                                                    $adults = $searchParams['adults'] ?? 1;
                                                    $children = $searchParams['children'] ?? 0;
                                                    $infants = $searchParams['infants'] ?? 0;
                                                    $travelerParts = [];
                                                    if ($adults > 0) {
                                                        $travelerParts[] = $adults . ' Adult' . ($adults != 1 ? 's' : '');
                                                    }
                                                    if ($children > 0) {
                                                        $travelerParts[] = $children . ' Child' . ($children != 1 ? 'ren' : '');
                                                    }
                                                    if ($infants > 0) {
                                                        $travelerParts[] = $infants . ' Infant' . ($infants != 1 ? 's' : '');
                                                    }
                                                    $travelerSummary = !empty($travelerParts) ? implode(', ', $travelerParts) : '1 Adult';
                                                    
                                                    $cabinClassMap = [
                                                        'economy' => 'Economy',
                                                        'premium_economy' => 'Premium Economy',
                                                        'business' => 'Business',
                                                        'first' => 'First Class'
                                                    ];
                                                    $cabinDisplay = isset($searchParams['cabin_class']) && isset($cabinClassMap[$searchParams['cabin_class']]) 
                                                        ? $cabinClassMap[$searchParams['cabin_class']] 
                                                        : 'Economy';
                                                @endphp
                                                <p class="fs-12 mb-0"><span class="traveller-summary">{{ $travelerSummary }}</span>, <span class="cabin-summary">{{ $cabinDisplay }}</span></p>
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
                                                                        <input type="text" name="adults" class="input-number adults-count" value="{{ $searchParams['adults'] ?? 1 }}" min="1" max="9">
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
                                                                <label class="form-label text-gray-9 mb-2">Children <span class="text-default fw-normal">( 2-12 Yrs )</span></label>
                                                                <div class="custom-increment">
                                                                    <div class="input-group">
                                                                        <span class="input-group-btn float-start">
                                                                            <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="children">
                                                                                  <span><i class="isax isax-minus"></i></span>
                                                                            </button>
                                                                        </span>
                                                                        <input type="text" name="children" class="input-number children-count" value="{{ $searchParams['children'] ?? 0 }}" min="0" max="9">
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
                                                                        <input type="text" name="infants" class="input-number infants-count" value="{{ $searchParams['infants'] ?? 0 }}" min="0" max="9">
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
                                                        <div class="form-check me-3 mb-3">
                                                            <input class="form-check-input cabin-class-radio" type="radio" value="economy" name="cabin_class_radio" id="economy" {{ $searchParams['cabin_class'] == 'economy' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="economy">
                                                                Economy
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 mb-3">
                                                            <input class="form-check-input cabin-class-radio" type="radio" value="premium_economy" name="cabin_class_radio" id="premium-economy" {{ $searchParams['cabin_class'] == 'premium_economy' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="premium-economy">
                                                                Premium Economy
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 mb-3">
                                                            <input class="form-check-input cabin-class-radio" type="radio" value="business" name="cabin_class_radio" id="business" {{ $searchParams['cabin_class'] == 'business' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="business">
                                                                Business
                                                            </label>
                                                        </div>
                                                        <div class="form-check mb-3">
                                                            <input class="form-check-input cabin-class-radio" type="radio" value="first" name="cabin_class_radio" id="first-class" {{ $searchParams['cabin_class'] == 'first' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="first-class">
                                                                First Class
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-end">
                                                    <button type="button" class="btn btn-light btn-sm me-2" data-bs-dismiss="dropdown">Cancel</button>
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
                                                <input type="text" class="form-control" value="Newyork">
                                                <p class="fs-12 mb-0">Ken International Airport</p>
                                            </div>
                                            <div class="dropdown-menu dropdown-md p-0">
                                                <div class="input-search p-3 border-bottom">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" placeholder="Search Location">
                                                        <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                                    </div>
                                                </div>
                                                <ul>
                                                    <li class="border-bottom">
                                                        <a class="dropdown-item" href="#">
                                                            <h6 class="fs-16 fw-medium">Newyork</h6>
                                                            <p>Ken International Airport</p>
                                                        </a>
                                                    </li>
                                                    <li class="border-bottom">
                                                        <a class="dropdown-item" href="#">
                                                            <h6 class="fs-16 fw-medium">Boston</h6>
                                                            <p>Boston Logan International Airport</p>
                                                        </a>
                                                    </li>
                                                    <li class="border-bottom">
                                                        <a class="dropdown-item" href="#">
                                                            <h6 class="fs-16 fw-medium">Northern Virginia</h6>
                                                            <p>Dulles International Airport</p>
                                                        </a>
                                                    </li>
                                                    <li class="border-bottom">
                                                        <a class="dropdown-item" href="#">
                                                            <h6 class="fs-16 fw-medium">Los Angeles</h6>
                                                            <p>Los Angeles International Airport</p>
                                                        </a>
                                                    </li>
                                                    <li class="border-bottom">
                                                        <a class="dropdown-item" href="#">
                                                            <h6 class="fs-16 fw-medium">Orlando</h6>
                                                            <p>Orlando International Airport</p>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="form-item dropdown ps-2 ps-sm-3">
                                            <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                                <label class="form-label fs-14 text-default mb-1">To</label>
                                                <h5>Las Vegas</h5>
                                                <p class="fs-12 mb-0">Martini International Airport</p>
                                                <span class="way-icon badge badge-primary rounded-pill translate-middle">
                                                    <i class="fa-solid fa-arrow-right-arrow-left"></i>
                                                </span>
                                            </div>
                                            <div class="dropdown-menu dropdown-md p-0">
                                                <div class="input-search p-3 border-bottom">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" placeholder="Search Location">
                                                        <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                                    </div>
                                                </div>
                                                <ul>
                                                    <li class="border-bottom">
                                                        <a class="dropdown-item" href="#">
                                                            <h6 class="fs-16 fw-medium">Newyork</h6>
                                                            <p>Ken International Airport</p>
                                                        </a>
                                                    </li>
                                                    <li class="border-bottom">
                                                        <a class="dropdown-item" href="#">
                                                            <h6 class="fs-16 fw-medium">Boston</h6>
                                                            <p>Boston Logan International Airport</p>
                                                        </a>
                                                    </li>
                                                    <li class="border-bottom">
                                                        <a class="dropdown-item" href="#">
                                                            <h6 class="fs-16 fw-medium">Northern Virginia</h6>
                                                            <p>Dulles International Airport</p>
                                                        </a>
                                                    </li>
                                                    <li class="border-bottom">
                                                        <a class="dropdown-item" href="#">
                                                            <h6 class="fs-16 fw-medium">Los Angeles</h6>
                                                            <p>Los Angeles International Airport</p>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="#">
                                                            <h6 class="fs-16 fw-medium">Orlando</h6>
                                                            <p>Orlando International Airport</p>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="form-item">
                                            <label class="form-label fs-14 text-default mb-1">Departure</label>
                                            <input type="text" class="form-control datetimepicker" value="21-10-2024">
                                            <p class="fs-12 mb-0">Monday</p>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary search-btn rounded">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- /Flight Search -->

            <!-- Flight Types -->
            <div class="mb-2">
                <div class="mb-3">
                    <h5 class="mb-2">Choose type of Flights you are interested</h5>
                </div>
                <div class="row">
                    @forelse($airlines as $airline)
                    <div class="col-xxl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="d-flex align-items-center hotel-type-item mb-3">
                            <a href="{{url('flight-grid')}}" class="avatar avatar-lg flex-shrink-0">
                                <img src="{{ filter_var($airline['logo'], FILTER_VALIDATE_URL) ? $airline['logo'] : URL::asset($airline['logo']) }}" class="rounded-circle" alt="{{ $airline['name'] }}">
                            </a>
                            <div class="ms-2" style="min-width: 0;">
                                <h6 class="fs-16 fw-medium" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><a href="{{url('flight-grid')}}" style="color: inherit; text-decoration: none;">{{ $airline['name'] }}</a></h6>
                                <p class="fs-14">{{ $airline['count'] }} Flights</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <p class="text-muted">No airlines available</p>
                    </div>
                    @endforelse
                </div>
            </div>
            <!-- /Flight Types -->

            <div class="row">

                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-3 theiaStickySidebar">
                    <div class="card filter-sidebar mb-4 mb-lg-0">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5>Filters</h5>
                            <a href="#" class="fs-14 link-primary">Reset</a>
                        </div>
                        <div class="card-body p-0">
                            <form action="{{url('search')}}">
                                <div class="p-3 border-bottom">
                                    <label class="form-label fs-16">Search by Airline Names</label>
                                    <div class="input-icon">
                                        <span class="input-icon-addon">
											<i class="isax isax-search-normal"></i>
										</span>
                                        <input type="text" class="form-control" placeholder="Search by Airline Names">
                                    </div>
                                </div>
                                <div class="accordion accordion-list">
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-populars" aria-expanded="true" aria-controls="accordion-populars" role="button">
                                                <i class="isax isax-ranking me-2 text-primary"></i>Popular
                                            </div>
                                        </div>
                                        <div id="accordion-populars" class="accordion-collapse collapse show">
                                            <div class="accordion-body pt-2">
                                                <div class="form-checkbox form-check form-check-inline d-inline-flex align-items-center mt-2 me-2">
                                                    <input class="form-check-input ms-0 mt-0" name="popular1" type="checkbox" id="popular1" checked>
                                                    <label class="form-check-label ms-2" for="popular1">
                                                        Breakfast Included
                                                    </label>
                                                </div>
                                                <div class="form-checkbox form-check form-check-inline d-inline-flex align-items-center mt-2 me-2">
                                                    <input class="form-check-input ms-0 mt-0" name="popular2" type="checkbox" id="popular2">
                                                    <label class="form-check-label ms-2" for="popular2">
                                                        Budget
                                                    </label>
                                                </div>
                                                <div class="form-checkbox form-check form-check-inline d-inline-flex align-items-center mt-2 me-2">
                                                    <input class="form-check-input ms-0 mt-0" name="popular3" type="checkbox" id="popular3">
                                                    <label class="form-check-label ms-2" for="popular3">
                                                        4 Star Hotels
                                                    </label>
                                                </div>
                                                <div class="form-checkbox form-check form-check-inline d-inline-flex align-items-center mt-2 me-2">
                                                    <input class="form-check-input ms-0 mt-0" name="popular4" type="checkbox" id="popular4">
                                                    <label class="form-check-label ms-2" for="popular4">
                                                        5 Star Hotels
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-price" aria-expanded="true" aria-controls="accordion-price" role="button">
                                                <i class="isax isax-coin me-2 text-primary"></i>Price Per Flight
                                            </div>
                                        </div>
                                        <div id="accordion-price" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                @php
                                                    $prices = array_map(function($f) { return floatval($f['raw_price'] ?? $f['price'] ?? 0); }, $results ?? []);
                                                    $minPrice = !empty($prices) ? floor(min($prices)) : 0;
                                                    $maxPrice = !empty($prices) ? ceil(max($prices)) : 10000;
                                                    $currency = !empty($results) ? ($results[0]['currency'] ?? '$') : '$';
                                                @endphp
                                                <div class="filter-range">
                                                    <input type="text" id="flight-price-range" 
                                                           data-min="{{ $minPrice }}" 
                                                           data-max="{{ $maxPrice }}" 
                                                           data-currency="{{ $currency }}">
                                                </div>
                                                <div class="filter-range-amount">
                                                    <p class="fs-14">Range : <span id="price-range-display" class="text-gray-9 fw-medium">{{ $currency }}{{ number_format($minPrice) }} - {{ $currency }}{{ number_format($maxPrice) }}</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-flight" aria-expanded="true" aria-controls="accordion-flight" role="button">
                                                <i class="isax isax-airplane4 me-2 text-primary"></i>Airline Names
                                            </div>
                                        </div>
                                        <div id="accordion-flight" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="more-content">
                                                    @forelse($airlines as $index => $airline)
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="airline_{{ $airline['code'] }}" type="checkbox" id="airline_{{ $index }}">
                                                        <label class="form-check-label ms-2" for="airline_{{ $index }}">
                                                            {{ $airline['name'] }}
                                                        </label>
                                                    </div>
                                                    @empty
                                                    <p class="text-muted">No airlines found</p>
                                                    @endforelse
                                                </div>
                                                <a href="#" class="more-view fw-medium fs-14">Show More</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-amenity" aria-expanded="true" aria-controls="accordion-amenity" role="button">
                                                <i class="isax isax-candle me-2 text-primary"></i>Amenities
                                            </div>
                                        </div>
                                        <div id="accordion-amenity" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="more-content">
                                                    @forelse($amenities as $index => $amenity)
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="amenity_{{ $index }}" type="checkbox" id="amenity_{{ $index }}">
                                                        <label class="form-check-label ms-2" for="amenity_{{ $index }}">
                                                            {{ $amenity }}
                                                        </label>
                                                    </div>
                                                    @empty
                                                    <p class="text-muted">No amenities available</p>
                                                    @endforelse
                                                </div>
                                                <a href="#" class="more-view fw-medium fs-14">Show More</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-cabin" aria-expanded="true" aria-controls="accordion-cabin" role="button">
                                                <i class="isax isax-home-2 me-2 text-primary"></i>Cabin Class
                                            </div>
                                        </div>
                                        <div id="accordion-cabin" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="more-content">
                                                    @forelse($cabinClassesFormatted as $index => $cabinClass)
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cabin_{{ $index }}" type="checkbox" id="cabin_{{ $index }}">
                                                        <label class="form-check-label ms-2" for="cabin_{{ $index }}">
                                                            {{ $cabinClass }}
                                                        </label>
                                                    </div>
                                                    @empty
                                                    <p class="text-muted">No cabin classes available</p>
                                                    @endforelse
                                                </div>
                                                <a href="#" class="more-view fw-medium fs-14">Show More</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-meal" aria-expanded="true" aria-controls="accordion-meal" role="button">
                                                <i class="isax isax-reserve me-2 text-primary"></i>Meal plans available
                                            </div>
                                        </div>
                                        <div id="accordion-meal" class="accordion-collapse collapse show">
                                            <div class="accordion-body pt-2">
                                                @forelse($mealPlans as $index => $mealPlan)
                                                <div class="form-checkbox form-check form-check-inline d-inline-flex align-items-center mt-2 me-2">
                                                    <input class="form-check-input ms-0 mt-0" name="meals{{ $index + 1 }}" type="checkbox" id="meals{{ $index + 1 }}">
                                                    <label class="form-check-label ms-2" for="meals{{ $index + 1 }}">
                                                        {{ $mealPlan }}
                                                    </label>
                                                </div>
                                                @empty
                                                <p class="text-muted">No meal plans available</p>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-brand" aria-expanded="true" aria-controls="accordion-brand" role="button">
                                                <i class="isax isax-discount-shape me-2 text-primary"></i>Reviews
                                            </div>
                                        </div>
                                        <div id="accordion-brand" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                    <input class="form-check-input ms-0 mt-0" name="review1" type="checkbox" id="review1">
                                                    <label class="form-check-label ms-2" for="review1">
                                                        <span class="rating d-flex align-items-center">
                                                            <i class="fas fa-star filled text-primary me-1"></i>
                                                            <i class="fas fa-star filled text-primary me-1"></i>
                                                            <i class="fas fa-star filled text-primary me-1"></i>
                                                            <i class="fas fa-star filled text-primary me-1"></i>
                                                            <i class="fas fa-star filled text-primary"></i>
                                                            <span class="ms-2">5 Star</span>
                                                        </span>
                                                    </label>
                                                </div>
                                                <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                    <input class="form-check-input ms-0 mt-0" name="review2" type="checkbox" id="review2">
                                                    <label class="form-check-label ms-2" for="review2">
                                                        <span class="rating d-flex align-items-center">
                                                            <i class="fas fa-star filled text-primary me-1"></i>
                                                            <i class="fas fa-star filled text-primary me-1"></i>
                                                            <i class="fas fa-star filled text-primary me-1"></i>
                                                            <i class="fas fa-star filled text-primary"></i>
                                                            <span class="ms-2">4 Star</span>
                                                        </span>
                                                    </label>
                                                </div>
                                                <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                    <input class="form-check-input ms-0 mt-0" name="review3" type="checkbox" id="review3">
                                                    <label class="form-check-label ms-2" for="review3">
                                                        <span class="rating d-flex align-items-center">
                                                            <i class="fas fa-star filled text-primary me-1"></i>
                                                            <i class="fas fa-star filled text-primary me-1"></i>
                                                            <i class="fas fa-star filled text-primary"></i>
                                                            <span class="ms-2">3 Star</span>
                                                        </span>
                                                    </label>
                                                </div>
                                                <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                    <input class="form-check-input ms-0 mt-0" name="review4" type="checkbox" id="review4">
                                                    <label class="form-check-label ms-2" for="review4">
                                                        <span class="rating d-flex align-items-center">
                                                            <i class="fas fa-star filled text-primary me-1"></i>
                                                            <i class="fas fa-star filled text-primary"></i>
                                                            <span class="ms-2">2 Star</span>
                                                        </span>
                                                    </label>
                                                </div>
                                                <div class="form-check d-flex align-items-center ps-0 mb-0">
                                                    <input class="form-check-input ms-0 mt-0" name="review5" type="checkbox" id="review5">
                                                    <label class="form-check-label ms-2" for="review5">
                                                        <span class="rating d-flex align-items-center">
                                                            <i class="fas fa-star filled text-primary"></i>
                                                            <span class="ms-2">1 Star</span>
                                                        </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-9">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <h6 class="mb-3">{{ isset($searchParams['total_results']) ? $searchParams['total_results'] : 0 }} Flights Found on Your Search</h6>
                        <div class="d-flex align-items-center flex-wrap">
                            <div class="list-item d-flex align-items-center mb-3">
                                <a href="{{url('flight-grid')}}" class="list-icon me-2"><i class="isax isax-grid-1"></i></a>
                                <a href="{{url('flight-list')}}" class="list-icon active me-2"><i class="isax isax-firstline"></i></a>
                            </div>
                            <div class="dropdown mb-3">
                                <a href="#" class="dropdown-toggle py-2" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="fw-medium text-gray-9">Sort By : </span>Recommended
                                </a>
                                <div class="dropdown-menu dropdown-sm">
                                    <form action="{{url('flight-grid')}}">
                                        <h6 class="fw-medium fs-16 mb-3">Sort By</h6>
                                        <div class="form-check d-flex align-items-center ps-0 mb-2">
                                            <input class="form-check-input ms-0 mt-0" name="recommend" type="checkbox" id="recommend1" checked>
                                            <label class="form-check-label ms-2" for="recommend1">Recommended</label>
                                        </div>
                                        <div class="form-check d-flex align-items-center ps-0 mb-2">
                                            <input class="form-check-input ms-0 mt-0" name="recommend" type="checkbox" id="recommend2">
                                            <label class="form-check-label ms-2" for="recommend2">Price: low to high</label>
                                        </div>
                                        <div class="form-check d-flex align-items-center ps-0 mb-2">
                                            <input class="form-check-input ms-0 mt-0" name="recommend" type="checkbox" id="recommend3">
                                            <label class="form-check-label ms-2" for="recommend3">Price: high to low</label>
                                        </div>
                                        <div class="form-check d-flex align-items-center ps-0 mb-2">
                                            <input class="form-check-input ms-0 mt-0" name="recommend" type="checkbox" id="recommend4">
                                            <label class="form-check-label ms-2" for="recommend4">Newest</label>
                                        </div>
                                        <div class="form-check d-flex align-items-center ps-0 mb-2">
                                            <input class="form-check-input ms-0 mt-0" name="recommend" type="checkbox" id="recommend5">
                                            <label class="form-check-label ms-2" for="recommend5">Ratings</label>
                                        </div>
                                        <div class="form-check d-flex align-items-center ps-0 mb-0">
                                            <input class="form-check-input ms-0 mt-0" name="recommend" type="checkbox" id="recommend6">
                                            <label class="form-check-label ms-2" for="recommend6">Reviews</label>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-end border-top pt-3 mt-3">
                                            <a href="#" class="btn btn-light btn-sm me-2">Reset</a>
                                            <button type="submit" class="btn btn-primary btn-sm">Apply</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-info br-10 p-3 pb-2 mb-4">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <p class="fs-14 fw-medium mb-2 d-inline-flex align-items-center"><i class="isax isax-info-circle me-2"></i>Save an average of 15% on thousands of flights when you're signed in</p>
                            <a href="{{url('login')}}" class="btn btn-white btn-sm mb-2">Sign In</a>
                        </div>
                    </div>

                    {{-- Flight List Styles --}}
                    <style>
                        .flight-list-card { transition: all 0.2s ease; border: 1px solid #e5e7eb !important; }
                        .flight-list-card:hover { border-color: #0d6efd !important; box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15); transform: translateY(-2px); }
                        .flight-list-card .route-line { position:relative; display:flex; align-items:center; overflow:hidden; padding:6px 0; width:100%; }
                        .flight-list-card .route-line .line { height:3px; background: linear-gradient(90deg, #e6eef8 0%, #d1e3f8 50%, #e6eef8 100%); width:100%; border-radius:3px; position:relative; z-index:1; }
                        .flight-list-card .route-line .plane { position:absolute; left:0%; top:50%; transform:translate(-50%,-50%); background:#fff; border:2px solid #0d6efd; color:#0d6efd; width:32px; height:32px; display:flex; align-items:center; justify-content:center; border-radius:50%; box-shadow:0 2px 8px rgba(13,110,253,0.25); animation:plane-slide-list 4s linear infinite; z-index:2; }
                        @keyframes plane-slide-list { 0%{ left:0%; transform:translate(-50%,-50%) rotate(-12deg);} 50%{ left:100%; transform:translate(-50%,-50%) rotate(12deg);} 100%{ left:0%; transform:translate(-50%,-50%) rotate(-12deg);} }
                        .flight-list-card .departure-inline, .flight-list-card .arrival-inline { width: 90px; min-width: 90px; max-width: 90px; flex: 0 0 90px; }
                        .flight-list-card .time-display { font-size: 1.1rem; font-weight: 700; color: #111827; white-space: nowrap; }
                        .flight-list-card .airport-code { font-size: 13px; color: #6b7280; font-weight: 500; }
                        .flight-list-card .duration-badge { background: #f0f9ff; color: #0369a1; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-block; }
                        .flight-list-card .stops-cities { font-size: 11px; color: #6b7280; margin-top: 4px; }
                        .flight-list-card .airline-info { display: flex; align-items: center; gap: 12px; min-width: 180px; max-width: 180px; flex: 0 0 180px; }
                        .flight-list-card .airline-logo { width: 44px; height: 44px; min-width: 44px; border-radius: 10px; border: 1px solid #e5e7eb; padding: 4px; background: #fff; display: flex; align-items: center; justify-content: center; }
                        .flight-list-card .airline-logo img { max-width: 100%; max-height: 100%; object-fit: contain; }
                        .flight-list-card .airline-name { font-weight: 600; font-size: 14px; color: #111827; line-height: 1.3; }
                        .flight-list-card .flight-number { font-size: 12px; color: #6b7280; }
                        .flight-list-card .route-section { flex: 1 1 auto; min-width: 280px; max-width: 420px; }
                        .flight-list-card .price-section { text-align: right; min-width: 130px; max-width: 150px; flex: 0 0 auto; }
                        .flight-list-card .price-amount { font-size: 1.35rem; font-weight: 700; color: #111827; }
                        .flight-list-card .price-currency { font-size: 14px; color: #6b7280; }
                        .flight-list-card .price-label { font-size: 11px; color: #9ca3af; }
                        .flight-list-card .btn-choose { padding: 8px 20px; font-weight: 600; border-radius: 8px; }
                        .flight-list-card .stops-section { min-width: 70px; max-width: 80px; flex: 0 0 70px; text-align: center; }
                        /* Badge helpers */
                        .bg-success-light { background-color: rgba(25, 135, 84, 0.1) !important; }
                        .bg-warning-light { background-color: rgba(255, 193, 7, 0.15) !important; }
                        .bg-info-light { background-color: rgba(13, 202, 240, 0.1) !important; }
                        .text-warning-dark { color: #b45309 !important; }
                        .stops-badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; white-space: nowrap; }
                        .aircraft-badge { font-size: 10px; padding: 2px 6px; border-radius: 6px; background: #f3f4f6; color: #374151; font-weight: 500; }
                        
                        @media (max-width: 992px) {
                            .flight-list-card .airline-info { min-width: 140px; max-width: 140px; flex: 0 0 140px; }
                            .flight-list-card .route-section { min-width: 220px; }
                            .flight-list-card .departure-inline, .flight-list-card .arrival-inline { width: 75px; min-width: 75px; max-width: 75px; flex: 0 0 75px; }
                            .flight-list-card .time-display { font-size: 1rem; }
                        }
                        @media (max-width: 768px) {
                            .flight-list-card .d-flex.flex-wrap { flex-direction: column; align-items: stretch !important; }
                            .flight-list-card .airline-info, .flight-list-card .route-section, .flight-list-card .stops-section, .flight-list-card .price-section { max-width: 100%; min-width: 100%; flex: 1 1 100%; }
                            .flight-list-card .route-section { order: 1; }
                            .flight-list-card .airline-info { order: 2; margin-top: 12px; }
                            .flight-list-card .price-section { order: 3; margin-top: 12px; text-align: left; display: flex; align-items: center; justify-content: space-between; }
                            .flight-list-card .stops-section { order: 0; margin-bottom: 8px; text-align: left; }
                        }
                    </style>

                    <div class="hotel-list">
                        <div class="row justify-content-center">
                            <div class="col-md-12">
                                @forelse($results as $flight)
                                <!-- Flight List Card -->
                                @php
                                    $dep = $flight['departure_time'] ?? null;
                                    $arr = $flight['arrival_time'] ?? null;
                                    try {
                                        $depTime = $dep ? \Carbon\Carbon::parse($dep)->format('h:i A') : '';
                                        $arrTime = $arr ? \Carbon\Carbon::parse($arr)->format('h:i A') : '';
                                        if ($dep && $arr) {
                                            $mins = \Carbon\Carbon::parse($dep)->diffInMinutes(\Carbon\Carbon::parse($arr));
                                            $h = intdiv($mins,60); $m = $mins % 60; $durationText = sprintf('%dh %02dm', $h, $m);
                                        } else {
                                            $durationText = $flight['duration'] ?? 'N/A';
                                        }
                                    } catch (\Exception $e) { $depTime = ''; $arrTime = ''; $durationText = $flight['duration'] ?? 'N/A'; }
                                    $stops = $flight['stops'] ?? (isset($flight['segments']) ? max(0, count($flight['segments']) - 1) : 0);
                                    
                                    // First try to use stop_cities from formatted flight data
                                    $stopCities = [];
                                    if (!empty($flight['stop_cities']) && is_array($flight['stop_cities'])) {
                                        $stopCities = array_map('strtoupper', $flight['stop_cities']);
                                    }
                                    // Fallback: try to extract from segments if stop_cities not provided
                                    elseif (isset($flight['segments']) && is_array($flight['segments']) && count($flight['segments']) > 1) {
                                        $segCount = count($flight['segments']);
                                        foreach ($flight['segments'] as $si => $seg) {
                                            if ($si < $segCount - 1) {
                                                $candidates = [];
                                                if (isset($seg['destination'])) {
                                                    if (is_array($seg['destination'])) {
                                                        $candidates[] = $seg['destination']['iata'] ?? null;
                                                        $candidates[] = $seg['destination']['iataCode'] ?? null;
                                                        $candidates[] = $seg['destination']['iata_code'] ?? null;
                                                        $candidates[] = $seg['destination']['code'] ?? null;
                                                        $candidates[] = $seg['destination_code'] ?? null;
                                                    } else {
                                                        $candidates[] = $seg['destination'];
                                                    }
                                                }
                                                if (isset($seg['arrival'])) {
                                                    if (is_array($seg['arrival'])) {
                                                        $candidates[] = $seg['arrival']['iataCode'] ?? null;
                                                        $candidates[] = $seg['arrival']['iata_code'] ?? null;
                                                        $candidates[] = $seg['arrival']['iata'] ?? null;
                                                    } else {
                                                        $candidates[] = $seg['arrival'];
                                                    }
                                                }
                                                $candidates[] = $seg['arrival_iata'] ?? null;
                                                $candidates[] = $seg['arriving_at_iata'] ?? null;
                                                if (isset($flight['segments'][$si+1])) {
                                                    $next = $flight['segments'][$si+1];
                                                    if (isset($next['origin'])) {
                                                        if (is_array($next['origin'])) {
                                                            $candidates[] = $next['origin']['iata'] ?? null;
                                                            $candidates[] = $next['origin']['iataCode'] ?? null;
                                                            $candidates[] = $next['origin']['iata_code'] ?? null;
                                                        } else {
                                                            $candidates[] = $next['origin'];
                                                        }
                                                    }
                                                    $candidates[] = $next['origin_code'] ?? null;
                                                }
                                                $found = null;
                                                foreach ($candidates as $cand) {
                                                    if (!empty($cand)) { $found = $cand; break; }
                                                }
                                                if (!empty($found)) $stopCities[] = strtoupper($found);
                                            }
                                        }
                                    }
                                    // Additional fallbacks
                                    if (empty($stopCities) && !empty($flight['stopovers']) && is_array($flight['stopovers'])) {
                                        foreach ($flight['stopovers'] as $s) {
                                            $code = $s['iata'] ?? $s['airport'] ?? $s['iata_code'] ?? $s['code'] ?? null;
                                            if (!empty($code)) $stopCities[] = strtoupper($code);
                                        }
                                    }
                                    if (empty($stopCities) && !empty($flight['via'])) {
                                        $viaCities = array_map('trim', explode(',', $flight['via']));
                                        $stopCities = array_map('strtoupper', array_filter($viaCities));
                                    }
                                @endphp

                                <div class="flight-list-card rounded-3 bg-white mb-3 p-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                        {{-- Airline Info --}}
                                        <div class="airline-info">
                                            <div class="airline-logo">
                                                <img src="{{ filter_var($flight['airline_logo'] ?? '', FILTER_VALIDATE_URL) ? $flight['airline_logo'] : URL::asset($flight['airline_logo'] ?? 'build/img/icons/airindia.svg') }}" alt="{{ $flight['airline_name'] ?? 'Airline' }}">
                                            </div>
                                            <div style="min-width: 0; overflow: hidden;">
                                                <div class="airline-name text-truncate">{{ $flight['airline_name'] ?? 'Airline' }}</div>
                                                <div class="d-flex align-items-center gap-2 mt-1">
                                                    @if(!empty($flight['flight_number']))
                                                    <span class="flight-number">{{ $flight['flight_number'] }}</span>
                                                    @endif
                                                    @if(!empty($flight['aircraft_type']))
                                                    <span class="aircraft-badge">{{ $flight['aircraft_type'] }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Route Section --}}
                                        <div class="route-section px-2">
                                            <div class="d-flex align-items-center justify-content-between">
                                                {{-- Departure --}}
                                                <div class="departure-inline text-start">
                                                    <div class="time-display">{{ $depTime }}</div>
                                                    <div class="airport-code">{{ $flight['origin_code'] ?? '' }}</div>
                                                </div>

                                                {{-- Route Line --}}
                                                <div class="flex-fill px-2">
                                                    <div class="text-center mb-2">
                                                        <span class="duration-badge">{{ $durationText }}</span>
                                                    </div>
                                                    <div class="route-line position-relative">
                                                        <div class="line"></div>
                                                        <div class="plane"><i class="isax isax-airplane"></i></div>
                                                    </div>
                                                    @if($stops > 0 && !empty($stopCities))
                                                    <div class="text-center stops-cities">via {{ implode(', ', $stopCities) }}</div>
                                                    @endif
                                                </div>

                                                {{-- Arrival --}}
                                                <div class="arrival-inline text-end">
                                                    <div class="time-display">{{ $arrTime }}</div>
                                                    <div class="airport-code">{{ $flight['destination_code'] ?? '' }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Stops Badge --}}
                                        <div class="stops-section">
                                            @if($stops == 0)
                                            <span class="stops-badge bg-success-light text-success">Direct</span>
                                            @else
                                            <span class="stops-badge bg-warning-light text-warning-dark">{{ $stops }} {{ $stops > 1 ? 'Stops' : 'Stop' }}</span>
                                            @endif
                                        </div>

                                        {{-- Price & Action --}}
                                        <div class="price-section">
                                            <div class="d-flex align-items-baseline justify-content-end gap-1">
                                                <span class="price-currency">{{ $flight['currency'] ?? '$' }}</span>
                                                <span class="price-amount">{{ number_format($flight['raw_price'] ?? ($flight['price'] ?? 0), 0) }}</span>
                                            </div>
                                            @php
                                                $passengerCount = $flight['passenger_count'] ?? 1;
                                            @endphp
                                            <div class="price-label mb-2">
                                                per passenger
                                                @if($passengerCount > 1)
                                                <br><small class="text-muted">({{ $flight['currency'] ?? '$' }} {{ number_format($flight['total_price'] ?? (($flight['raw_price'] ?? 0) * $passengerCount), 0) }} total for {{ $passengerCount }})</small>
                                                @endif
                                            </div>
                                            @if(!empty($isMultiway))
                                            <form action="{{ route('flights.select_leg') }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="provider" value="{{ $flight['provider'] }}">
                                                <input type="hidden" name="flightId" value="{{ $flight['id'] }}">
                                                <input type="hidden" name="current_leg" value="{{ $currentLeg }}">
                                                <button type="submit" class="btn btn-primary btn-choose">Select</button>
                                            </form>
                                            @elseif(!empty($isRoundTrip) && ($roundTripPhase ?? 'outbound') === 'outbound')
                                            {{-- Round trip: Select outbound flight --}}
                                            <form action="{{ route('flights.select_outbound') }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="provider" value="{{ $flight['provider'] }}">
                                                <input type="hidden" name="flightId" value="{{ $flight['id'] }}">
                                                <button type="submit" class="btn btn-primary btn-choose">Select Departure</button>
                                            </form>
                                            @elseif(!empty($isRoundTrip) && ($roundTripPhase ?? '') === 'return')
                                            {{-- Round trip: Select return flight --}}
                                            <form action="{{ route('flights.select_return') }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="provider" value="{{ $flight['provider'] }}">
                                                <input type="hidden" name="flightId" value="{{ $flight['id'] }}">
                                                <button type="submit" class="btn btn-primary btn-choose">Select Return</button>
                                            </form>
                                            @else
                                            <a href="{{ route('flight-details', ['provider' => $flight['provider'], 'flightId' => $flight['id']]) }}" class="btn btn-primary btn-choose">Choose</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <!-- /Flight List Card -->
                                @empty
                                <div class="alert alert-info mb-4">
                                    <div class="d-flex align-items-center">
                                        <i class="isax isax-info-circle me-2"></i>
                                        <p class="mb-0">No flights found. Please adjust your search criteria and try again.</p>
                                    </div>
                                </div>
                                @endforelse
                            </div>
                        </div>

                    </div>



                    <!-- Pagination -->
                    @php
                        $totalFlights = count($results ?? []);
                        $perPage = 10;
                        $totalPages = max(1, ceil($totalFlights / $perPage));
                    @endphp
                    <nav class="pagination-nav" id="flight-pagination" data-per-page="{{ $perPage }}" data-total="{{ $totalFlights }}">
                        <ul class="pagination justify-content-center">
                            <li class="page-item" id="prev-page">
                                <a class="page-link" href="#" aria-label="Previous">
                                    <span aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
                                </a>
                            </li>
                            <li class="page-item active" data-page="1"><a class="page-link" href="#">1</a></li>
                            @for($i = 2; $i <= min($totalPages, 5); $i++)
                            <li class="page-item" data-page="{{ $i }}"><a class="page-link" href="#">{{ $i }}</a></li>
                            @endfor
                            @if($totalPages > 5)
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                            <li class="page-item" data-page="{{ $totalPages }}"><a class="page-link" href="#">{{ $totalPages }}</a></li>
                            @endif
                            <li class="page-item" id="next-page">
                                <a class="page-link" href="#" aria-label="Next">
                                    <span aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                    <!-- /Pagination -->

                </div>

            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->
    
    <!-- ========================
        End Page Content
    ========================= -->

@endsection

@push('scripts')
<script src="{{ asset('build/js/flight-list-search.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========================================
    // Trip Type Dropdown Handler (jQuery delegated)
    // ========================================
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
        
        // Show/hide return date based on trip type
        if (value === 'roundtrip') {
            $('.return-trip, .round-drip').show();
        } else {
            $('.return-trip, .round-drip').hide();
        }
    });

    // ========================================
    // Initialize Date Pickers with Constraints
    // ========================================
    function initDatePickers() {
        const today = moment().startOf('day');

        console.log('Flight list - Date picker initialization:', {
            today: today.format('YYYY-MM-DD')
        });

        // Normalize any existing values in `.datetimepicker` flight inputs to ISO (YYYY-MM-DD)
        // - Skip unrelated unnamed inputs (reduces noise)
        // - Convert past dates for flight pickers to today to avoid 'invalid past date' behavior
        (function normalizeDatetimeInputs() {
            const formats = ['YYYY-MM-DD','YYYY/MM/DD','DD-MM-YYYY','DD/MM/YYYY','MM-DD-YYYY','MM/DD/YYYY'];
            $('.datetimepicker').each(function() {
                try {
                    const $input = $(this);

                    // Only normalize if this input is a flight picker or has a name (skip template or unrelated pickers)
                    if (!$input.attr('name') && !$input.hasClass('departure-date') && !$input.hasClass('return-date') && !$input.hasClass('multi-departure-date')) {
                        return;
                    }

                    const raw = ($input.val() || '').toString().trim();
                    if (!raw) return;

                    // If already ISO, set data-initial-date and enforce today's minimum where appropriate
                    if (/^\d{4}-\d{2}-\d{2}$/.test(raw)) {
                        // If this date is in the past and it's a flight picker, bump to today
                        const mRaw = moment(raw, 'YYYY-MM-DD', true);
                        if (($input.hasClass('departure-date') || $input.hasClass('return-date') || $input.hasClass('multi-departure-date')) && mRaw.isValid() && mRaw.isBefore(moment().startOf('day'))) {
                            const isoToday = moment().format('YYYY-MM-DD');
                            console.log('Adjusted past date to today during normalization', { raw, iso: isoToday, name: $input.attr('name'), classes: $input.attr('class') });
                            $input.val(isoToday);
                            $input.attr('data-initial-date', isoToday);
                            if ($input.hasClass('departure-date')) {
                                $input.closest('.form-item').find('.departure-day').text(moment().format('dddd'));
                            }
                        } else {
                            $input.attr('data-initial-date', raw);
                        }
                        return;
                    }

                    // Try parsing against known formats
                    let parsed = null;
                    for (let fmt of formats) {
                        const m = moment(raw, fmt, true);
                        if (m.isValid()) { parsed = m; break; }
                    }
                    if (parsed) {
                        // If parsed date is in the past and it's a flight picker, bump to today
                        let normalized = parsed;
                        if (( $input.hasClass('departure-date') || $input.hasClass('return-date') || $input.hasClass('multi-departure-date')) && parsed.isBefore(moment().startOf('day'))) {
                            normalized = moment().startOf('day');
                            console.log('Adjusted past date to today during normalization', { raw, iso: normalized.format('YYYY-MM-DD'), name: $input.attr('name'), classes: $input.attr('class') });
                        }

                        const iso = normalized.format('YYYY-MM-DD');
                        console.log('Normalized datetime input', { raw, iso, name: $input.attr('name'), classes: $input.attr('class') });
                        $input.val(iso);
                        $input.attr('data-initial-date', iso);
                        if ($input.hasClass('departure-date')) {
                            $input.closest('.form-item').find('.departure-day').text(normalized.format('dddd'));
                        }
                    } else {
                        // leave as-is but mark initial-date for downstream logic
                        $input.attr('data-initial-date', raw);
                    }
                } catch(e) { console.warn('Error normalizing datetime input', e); }
            });
        })();

        $('.datetimepicker').datetimepicker({
            format: 'YYYY-MM-DD',
            minDate: today,
            maxDate: false,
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
        });

        // Helper: check if this is a flight date picker (we want the dual-month view for flights)
        function isFlightDatePicker($el) {
            return $el.hasClass('departure-date') ||
                   $el.hasClass('return-date') ||
                   $el.hasClass('multi-departure-date') ||
                   $el.hasClass('multi-departure-date-2');
        }

        // Prevent selection of invalid dates and add dual-month where appropriate
        $(document).on('dp.show', '.datetimepicker', function() {
            const picker = $(this).data("DateTimePicker");
            if (picker) {
                const $el = $(this);
                // Re-enforce minDate when picker opens (disallow past dates only)
                picker.minDate(today);
                picker.maxDate(false);
                console.log('Flight list - Picker minDate set, maxDate disabled:', {
                    minDate: picker.minDate().format('YYYY-MM-DD')
                });

                // Add dual-month display for flight date pickers
                if (isFlightDatePicker($el)) {
                    setTimeout(() => {
                        addSecondMonthToCalendar($el, picker);
                    }, 50);
                }
            }
        });

        // Dual calendar state
        let dualMonthState = {
            firstMonth: null,
            secondMonth: null,
            $el: null,
            picker: null
        };

        // Create a month calendar table (replicated from index for consistency)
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

            // Get current view date
            const currentViewDate = picker.viewDate().clone();
            const nextMonth = currentViewDate.clone().add(1, 'month');

            // Store state for navigation
            dualMonthState.firstMonth = currentViewDate.clone();
            dualMonthState.secondMonth = nextMonth.clone();
            dualMonthState.$el = $el;
            dualMonthState.picker = picker;

            // Create both month calendars
            const $firstMonth = createMonthCalendar(currentViewDate, picker, 'first');
            const $secondMonth = createMonthCalendar(nextMonth, picker, 'second');

            // Wrap the existing days view and add both months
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
                e.stopPropagation();
                const dayNum = parseInt($(this).text());
                const selectedDate = dualMonthState.firstMonth.clone().date(dayNum);
                picker.date(selectedDate);
                $el.val(selectedDate.format('YYYY-MM-DD'));
                picker.hide();
            });

            // Handle date clicks on second month
            $secondMonthWrapper.on('click', 'td.day:not(.disabled):not(.old)', function(e) {
                e.stopPropagation();
                const dayNum = parseInt($(this).text());
                const selectedDate = dualMonthState.secondMonth.clone().date(dayNum);
                picker.date(selectedDate);
                $el.val(selectedDate.format('YYYY-MM-DD'));
                picker.hide();
            });

            // Fetch prices for both months after a short delay to ensure DOM is ready
            setTimeout(function() {
                fetchPricesForDualMonths();
            }, 100);
        }

        // Navigate dual calendar by specified number of months
        function navigateDualCalendar(direction) {
            if (!dualMonthState.picker) return;

            // Update month states
            dualMonthState.firstMonth.add(direction, 'month');
            dualMonthState.secondMonth.add(direction, 'month');

            // Update the picker's view date
            dualMonthState.picker.viewDate(dualMonthState.firstMonth.clone());

            // Clear stored prices for fresh fetch
            allCalendarPrices = {};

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
                const dayNum = parseInt($(this).text());
                const selectedDate = dualMonthState.firstMonth.clone().date(dayNum);
                dualMonthState.picker.date(selectedDate);
                dualMonthState.$el.val(selectedDate.format('YYYY-MM-DD'));
                dualMonthState.picker.hide();
            });

            $secondWrapper.off('click').on('click', 'th.next', function(e) {
                e.stopPropagation();
                e.preventDefault();
                navigateDualCalendar(1);
            });

            $secondWrapper.on('click', 'td.day:not(.disabled):not(.old)', function(e) {
                e.stopPropagation();
                const dayNum = parseInt($(this).text());
                const selectedDate = dualMonthState.secondMonth.clone().date(dayNum);
                dualMonthState.picker.date(selectedDate);
                dualMonthState.$el.val(selectedDate.format('YYYY-MM-DD'));
                dualMonthState.picker.hide();
            });

            // Fetch prices for the new months after a short delay
            setTimeout(function() {
                fetchPricesForDualMonths();
            }, 100);
        }

        // Store all received prices
        let allCalendarPrices = {};

        // Fetch prices for multiple months in dual calendar view (configurable amount)
        function fetchPricesForDualMonths() {
            if (!dualMonthState.$el) return;

            // Always clear prices before fetching new ones
            allCalendarPrices = {};

            const monthsAhead = (window.flightCalendarConfig && window.flightCalendarConfig.monthsAhead) ? parseInt(window.flightCalendarConfig.monthsAhead, 10) : 6;

            const $form = dualMonthState.$el.closest('form');
            let origin = $form.find('[name="origin"]').val() || 
                         $form.find('.airport-select[data-type="from"]').val() ||
                         $form.find('input[name="from"]').val() ||
                         $form.find('.from-input').val();
            let destination = $form.find('[name="destination"]').val() || 
                              $form.find('.airport-select[data-type="to"]').val() ||
                              $form.find('input[name="to"]').val() ||
                              $form.find('.to-input').val();
            console.log('fetchPricesForDualMonths - origin:', origin, 'destination:', destination);
            if (!origin || !destination) {
                console.warn('Missing origin or destination for price fetch');
                return;
            }
            const baseUrl = document.querySelector('meta[name="base-url"]')?.getAttribute('content') || '';

            // Build list of months to fetch starting from the current firstMonth
            const deferreds = [];
            const collected = {};

            for (let i = 0; i < monthsAhead; i++) {
                const m = dualMonthState.firstMonth.clone().add(i, 'month').format('YYYY-MM');
                (function(monthKey){
                    const d = $.Deferred();
                    $.ajax({
                        url: baseUrl + '/api/flights/cheapest-dates',
                        type: 'GET',
                        data: {
                            origin: origin,
                            destination: destination,
                            month: monthKey,
                            passengers: $form.find('[name="passengers"]').val() || 1,
                            cabin_class: $form.find('[name="cabin_class"]').val() || 'economy'
                        },
                        dataType: 'json',
                        success: function(response) {
                            console.log('Prices received for', monthKey, ':', response);
                            if (response && response.prices) {
                                Object.assign(collected, response.prices);
                            }
                            d.resolve();
                        },
                        error: function(xhr) {
                            console.error('Failed to fetch prices for', monthKey, xhr);
                            d.resolve();
                        }
                    });
                    deferreds.push(d);
                })(m);
            }

            // When all done, merge and apply
            $.when.apply($, deferreds).done(function() {
                allCalendarPrices = collected;
                setTimeout(function() {
                    applyPricesToDualCalendar(allCalendarPrices);
                }, 50);
            });
        }

        // Apply prices directly to the dual calendar
                function applyPricesToDualCalendar(prices) {
                    const $widget = $('.bootstrap-datetimepicker-widget:visible');
                    if ($widget.length === 0) return;
                    const $dualContainer = $widget.find('.dual-month-container');
                    if ($dualContainer.length === 0) return;
                    // Apply to each month wrapper
                    $dualContainer.find('.month-wrapper').each(function(index) {
                        const $monthWrapper = $(this);
                        const monthLabel = $monthWrapper.find('th.picker-switch').text();
                        $monthWrapper.find('td.day').not('.old').each(function() {
                            const $day = $(this);
                            let dateStr = $day.attr('data-date');
                            if (!dateStr) return;
                            const priceData = prices[dateStr];
                            // Debug: log mapping for each day
                            console.log('Month:', monthLabel, 'Cell date:', dateStr, 'Price:', priceData ? priceData.price : null);
                            $day.find('.day-price').remove();
                            if (priceData && priceData.price) {
                                const $priceLabel = $('<div>')
                                    .addClass('day-price')
                                    .text('$' + formatPriceValue(priceData.price));
                                $day.append($priceLabel);
                            }
                        });
                    });
                }

        // Validate date selection and prevent invalid dates
        $('.datetimepicker').on('dp.change', function(e) {
            if (e.date) {
                const selectedDate = e.date;
                console.log('Flight list - Date selected:', selectedDate.format('YYYY-MM-DD'));

                // Disallow selecting dates before today (allow any future date)
                if (selectedDate.isBefore(today, 'day')) {
                    console.log('Flight list - Selected past date, resetting to today');
                    const picker = $(this).data("DateTimePicker");
                    if (picker) {
                        picker.date(today);
                        $(this).val(today.format('YYYY-MM-DD'));
                    }
                    return;
                }

                // Ensure the input field has the correct YYYY-MM-DD format
                const formattedDate = selectedDate.format('YYYY-MM-DD');
                $(this).val(formattedDate);

                const dayName = selectedDate.format('dddd');

                if ($(this).hasClass('departure-date')) {
                    $(this).closest('.form-item').find('.departure-day').text(dayName);
                } else if ($(this).hasClass('return-date')) {
                    $(this).closest('.form-item').find('.return-day').text(dayName);
                }
            } else {
                // If no date is selected, set to today
                console.log('Flight list - No date selected, setting to today');
                const picker = $(this).data("DateTimePicker");
                if (picker) {
                    picker.date(today);
                }
            }
        });

        // First, prefer explicit query params from URL (e.g., ?origin=XXX&destination=YYY&departure_date=YYYY-MM-DD)
        try {
            const urlParams = new URLSearchParams(window.location.search);
            const qOrigin = urlParams.get('origin');
            const qDest = urlParams.get('destination');
            const qDep = urlParams.get('departure_date');

            if (qDep) {
                $('[name="departure_date"]').each(function() {
                    if (!$(this).val() || $(this).val().trim() === '') {
                        // Normalize date to YYYY-MM-DD when possible to avoid moment fallback warnings
                        const raw = qDep;
                        const formats = ['YYYY-MM-DD','YYYY/MM/DD','DD-MM-YYYY','DD/MM/YYYY','MM-DD-YYYY','MM/DD/YYYY'];
                        let norm = null;
                        for (let fmt of formats) {
                            const m = moment(raw, fmt, true);
                            if (m.isValid()) { norm = m; break; }
                        }
                        if (norm) {
                            const iso = norm.format('YYYY-MM-DD');
                            $(this).val(iso);
                            $(this).attr('data-initial-date', iso);
                            try { $(this).closest('.form-item').find('.departure-day').text(norm.format('dddd')); } catch(e){}
                        } else {
                            // If we can't parse, set but don't force a fallback parse
                            $(this).val(raw);
                            $(this).attr('data-initial-date', raw);
                        }
                    }
                });
            }
            if (qOrigin) {
                $('[name="origin"]').each(function() {
                    if (!$(this).val() || $(this).val().trim() === '') {
                        $(this).val(qOrigin);
                    }
                });
            }
            if (qDest) {
                $('[name="destination"]').each(function() {
                    if (!$(this).val() || $(this).val().trim() === '') {
                        $(this).val(qDest);
                    }
                });
            }
        } catch(e) { /* ignore */ }

        // If we have persisted search params from previous page, populate inputs before init
        try {
            const persisted = JSON.parse(window.localStorage.getItem('flightSearchParams') || '{}');
            if (persisted && persisted.departure_date) {
                // Fill any empty departure-date inputs and set data-initial-date for init
                $('[name="departure_date"]').each(function() {
                    if (!$(this).val() || $(this).val().trim() === '') {
                        const raw = persisted.departure_date;
                        const formats = ['YYYY-MM-DD','YYYY/MM/DD','DD-MM-YYYY','DD/MM/YYYY','MM-DD-YYYY','MM/DD/YYYY'];
                        let norm = null;
                        for (let fmt of formats) {
                            const m = moment(raw, fmt, true);
                            if (m.isValid()) { norm = m; break; }
                        }
                        if (norm) {
                            const iso = norm.format('YYYY-MM-DD');
                            $(this).val(iso);
                            $(this).attr('data-initial-date', iso);
                            try { $(this).closest('.form-item').find('.departure-day').text(norm.format('dddd')); } catch(e){}
                        } else {
                            $(this).val(raw);
                            $(this).attr('data-initial-date', raw);
                        }
                    }
                });
                // Also populate origin/destination if missing and set display inputs
                if (persisted.origin) {
                    $('[name="origin"]').each(function() {
                        if (!$(this).val() || $(this).val().trim() === '') {
                            $(this).val(persisted.origin);
                        }
                    });
                    // set visible display if empty
                    $('[name="origin_display"]').each(function() {
                        if (!$(this).val() || $(this).val().trim() === '') {
                            $(this).val(persisted.origin + ' (' + persisted.origin + ')');
                        }
                    });
                }
                if (persisted.destination) {
                    $('[name="destination"]').each(function() {
                        if (!$(this).val() || $(this).val().trim() === '') {
                            $(this).val(persisted.destination);
                        }
                    });
                    $('[name="destination_display"]').each(function() {
                        if (!$(this).val() || $(this).val().trim() === '') {
                            $(this).val(persisted.destination + ' (' + persisted.destination + ')');
                        }
                    });
                }
            }
        } catch(e) { /* ignore */ }

        // Set initial values for date pickers from their input values, avoid overwriting after user interaction
        $('.datetimepicker').each(function() {
            const $el = $(this);
            const picker = $el.data("DateTimePicker");
            const inputValue = $el.val();
            const initialDate = $el.data('initial-date');

            // mark as user-touched when the user interacts with the input
            $el.off('focus.dates touchstart.dates click.dates change.dates').on('focus.dates touchstart.dates click.dates change.dates', function() {
                $el.data('userTouched', true);
            });

            if (picker) {
                if (!$el.data('initialized')) {
                    if (inputValue && inputValue.trim() !== '') {
                        // Try strict format parsing against a list of common formats (avoid fallback to Date())
                        const formats = ['YYYY-MM-DD','YYYY/MM/DD','DD-MM-YYYY','DD/MM/YYYY','MM-DD-YYYY','MM/DD/YYYY'];
                        let parsedDate = null;
                        for (let fmt of formats) {
                            const m = moment(inputValue, fmt, true);
                            if (m.isValid()) { parsedDate = m; break; }
                        }
                        if (parsedDate && parsedDate.isValid() && parsedDate.isSameOrAfter(today)) {
                            const iso = parsedDate.format('YYYY-MM-DD');
                            console.log('Flight list - Setting picker to input value', {
                                name: $el.attr('name'),
                                classes: $el.attr('class'),
                                rawValue: inputValue,
                                initialDate: initialDate,
                                parsed: iso
                            });
                            picker.date(parsedDate);
                            // Normalize input to ISO to avoid future parsing issues
                            $el.val(iso);
                            $el.attr('data-initial-date', iso);
                            $el.closest('.form-item').find('.departure-day').text(parsedDate.format('dddd'));
                            $el.data('initialized', true);
                        } else {
                            // Only warn for named or flight-related inputs to reduce noise
                            if ($el.attr('name') || $el.hasClass('departure-date') || $el.hasClass('return-date') || $el.hasClass('multi-departure-date')) {
                                console.warn('Flight list - Invalid input value, leaving empty', {
                                    name: $el.attr('name'),
                                    classes: $el.attr('class'),
                                    rawValue: inputValue,
                                    initialDate: initialDate
                                });
                            }
                            // If it's a flight departure/return and the date is in the past, set to today
                            let parsedFallback = null;
                            for (let fmt of ['YYYY-MM-DD','YYYY/MM/DD','DD-MM-YYYY','DD/MM/YYYY','MM-DD-YYYY','MM/DD/YYYY']) {
                                const m = moment(inputValue, fmt, true);
                                if (m.isValid()) { parsedFallback = m; break; }
                            }
                            if (parsedFallback && ( $el.hasClass('departure-date') || $el.hasClass('return-date') || $el.hasClass('multi-departure-date') ) && parsedFallback.isBefore(moment().startOf('day'))) {
                                const isoToday = moment().format('YYYY-MM-DD');
                                $el.val(isoToday);
                                $el.attr('data-initial-date', isoToday);
                                if ($el.hasClass('departure-date')) $el.closest('.form-item').find('.departure-day').text(moment().format('dddd'));
                                console.log('Flight list - Past input replaced with today', { name: $el.attr('name'), iso: isoToday });
                            }

                            $el.data('initialized', true);
                        }
                    } else if (initialDate && initialDate.trim() !== '') {
                        // Use the data-initial-date attribute if available but try common formats
                        const formats = ['YYYY-MM-DD','YYYY/MM/DD','DD-MM-YYYY','DD/MM/YYYY','MM-DD-YYYY','MM/DD/YYYY'];
                        let parsedDate = null;
                        for (let fmt of formats) {
                            const m = moment(initialDate, fmt, true);
                            if (m.isValid()) { parsedDate = m; break; }
                        }
                        if (parsedDate && parsedDate.isValid() && parsedDate.isSameOrAfter(today)) {
                            const iso = parsedDate.format('YYYY-MM-DD');
                            console.log('Flight list - Setting picker to initial date', {
                                name: $el.attr('name'),
                                classes: $el.attr('class'),
                                rawValue: initialDate,
                                parsed: iso
                            });
                            picker.date(parsedDate);
                            $el.val(iso);
                            $el.attr('data-initial-date', iso);
                            $el.closest('.form-item').find('.departure-day').text(parsedDate.format('dddd'));
                            $el.data('initialized', true);
                        } else {
                            console.warn('Flight list - Invalid initial date, leaving empty', {
                                name: $el.attr('name'),
                                classes: $el.attr('class'),
                                rawValue: initialDate
                            });
                            $el.data('initialized', true);
                        }
                    } else if (!$el.data('userTouched')) {
                        // No value provided, leave empty for user to select
                        console.log('Flight list - No date value for input, leaving empty for user selection', {
                            name: $el.attr('name'),
                            classes: $el.attr('class'),
                            rawValue: inputValue,
                            initialDate: initialDate
                        });
                        $el.data('initialized', true);
                    }
                }
            }
        });
    }

    // Wait for jQuery and datetimepicker to be fully loaded
    if ($ && $.fn && $.fn.datetimepicker) {
        initDatePickers();
    } else {
        // Retry once after a short delay if not loaded yet (guard against multiple schedules)
        if (!window._flightlist_datetimepicker_init_scheduled) {
            window._flightlist_datetimepicker_init_scheduled = true;
            setTimeout(function() {
                if (window.jQuery && jQuery.fn && jQuery.fn.datetimepicker) {
                    initDatePickers();
                }
            }, 500);
        }
    }
});

// ========================================
// Flight Price Range Filter
// ========================================
$(document).ready(function() {
    var $priceRange = $('#flight-price-range');
    if ($priceRange.length && typeof $.fn.ionRangeSlider !== 'undefined') {
        var minPrice = parseInt($priceRange.data('min')) || 0;
        var maxPrice = parseInt($priceRange.data('max')) || 10000;
        var currency = $priceRange.data('currency') || '$';
        
        $priceRange.ionRangeSlider({
            type: 'double',
            grid: true,
            min: minPrice,
            max: maxPrice,
            from: minPrice,
            to: maxPrice,
            prefix: currency,
            onFinish: function(data) {
                filterFlightsByPrice(data.from, data.to);
                $('#price-range-display').text(currency + data.from.toLocaleString() + ' - ' + currency + data.to.toLocaleString());
            },
            onChange: function(data) {
                $('#price-range-display').text(currency + data.from.toLocaleString() + ' - ' + currency + data.to.toLocaleString());
            }
        });
    }
    
    // Store all flight cards for filtering/pagination
    var allFlightCards = $('.flight-list-card').toArray();
    var filteredCards = allFlightCards.slice();
    var currentPage = 1;
    var perPage = parseInt($('#flight-pagination').data('per-page')) || 10;
    
    function filterFlightsByPrice(minPrice, maxPrice) {
        filteredCards = [];
        $(allFlightCards).each(function() {
            var $card = $(this);
            var priceText = $card.find('.price-amount').first().text();
            var price = parseFloat(priceText.replace(/[^0-9.]/g, ''));
            
            if (!isNaN(price) && price >= minPrice && price <= maxPrice) {
                filteredCards.push(this);
            }
        });
        
        currentPage = 1;
        renderPagination();
        showPage(1);
    }
    
    function showPage(page) {
        currentPage = page;
        var start = (page - 1) * perPage;
        var end = start + perPage;
        
        // Hide all cards first
        $(allFlightCards).hide();
        
        // Show only cards for current page from filtered set
        $(filteredCards.slice(start, end)).show();
        
        // Update count display
        var $countDisplay = $('h6:contains("Flights Found")');
        if ($countDisplay.length) {
            $countDisplay.text(filteredCards.length + ' Flights Found on Your Search');
        }
        
        updatePaginationUI();
    }
    
    function renderPagination() {
        var totalPages = Math.max(1, Math.ceil(filteredCards.length / perPage));
        var $pagination = $('#flight-pagination .pagination');
        
        // Clear existing page numbers (keep prev/next)
        $pagination.find('li[data-page]').remove();
        $pagination.find('li.disabled').remove();
        
        var $nextBtn = $('#next-page');
        
        // Add page numbers
        var startPage = Math.max(1, currentPage - 2);
        var endPage = Math.min(totalPages, startPage + 4);
        if (endPage - startPage < 4) {
            startPage = Math.max(1, endPage - 4);
        }
        
        if (startPage > 1) {
            $('<li class="page-item" data-page="1"><a class="page-link" href="#">1</a></li>').insertBefore($nextBtn);
            if (startPage > 2) {
                $('<li class="page-item disabled"><span class="page-link">...</span></li>').insertBefore($nextBtn);
            }
        }
        
        for (var i = startPage; i <= endPage; i++) {
            var activeClass = (i === currentPage) ? ' active' : '';
            $('<li class="page-item' + activeClass + '" data-page="' + i + '"><a class="page-link" href="#">' + i + '</a></li>').insertBefore($nextBtn);
        }
        
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                $('<li class="page-item disabled"><span class="page-link">...</span></li>').insertBefore($nextBtn);
            }
            $('<li class="page-item" data-page="' + totalPages + '"><a class="page-link" href="#">' + totalPages + '</a></li>').insertBefore($nextBtn);
        }
        
        updatePaginationUI();
    }
    
    function updatePaginationUI() {
        var totalPages = Math.max(1, Math.ceil(filteredCards.length / perPage));
        
        // Update active state
        $('#flight-pagination li[data-page]').removeClass('active');
        $('#flight-pagination li[data-page="' + currentPage + '"]').addClass('active');
        
        // Update prev/next buttons
        $('#prev-page').toggleClass('disabled', currentPage <= 1);
        $('#next-page').toggleClass('disabled', currentPage >= totalPages);
    }
    
    // Page click handlers
    $(document).on('click', '#flight-pagination li[data-page] a', function(e) {
        e.preventDefault();
        var page = parseInt($(this).parent().data('page'));
        if (page && page !== currentPage) {
            showPage(page);
            $('html, body').animate({ scrollTop: $('.hotel-list').offset().top - 100 }, 300);
        }
    });
    
    $('#prev-page a').on('click', function(e) {
        e.preventDefault();
        if (currentPage > 1) {
            showPage(currentPage - 1);
            $('html, body').animate({ scrollTop: $('.hotel-list').offset().top - 100 }, 300);
        }
    });
    
    $('#next-page a').on('click', function(e) {
        e.preventDefault();
        var totalPages = Math.ceil(filteredCards.length / perPage);
        if (currentPage < totalPages) {
            showPage(currentPage + 1);
            $('html, body').animate({ scrollTop: $('.hotel-list').offset().top - 100 }, 300);
        }
    });
    
    // Initialize pagination on load
    if (allFlightCards.length > 0) {
        renderPagination();
        showPage(1);
    }
});
</script>
@endpush
    

@push('scripts')
