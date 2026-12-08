<?php $page="flight-grid";?>
@extends('layout.mainlayout')
@section('content')	

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Hero Image Section - Shows when uploaded (without breadcrumb) -->
    @php use App\Models\Setting; $flightHeroImage = Setting::getValue('flight_grid_hero_image'); @endphp
    @if($flightHeroImage)
    <div class="hero-section" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('{{ asset('storage/' . $flightHeroImage) }}'); background-size: cover; background-position: center; height: 250px;">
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
    @unless($flightHeroImage)
    <div class="breadcrumb-bar breadcrumb-bg-05 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Flight</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item">Flight</li>
                            <li class="breadcrumb-item active" aria-current="page">Flight Grid</li>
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
                            <input type="hidden" name="view_type" value="grid">
                            <input type="hidden" name="trip_type" id="trip-type" value="{{ $searchParams['trip_type'] ?? 'oneway' }}">
                            <input type="hidden" name="passengers" id="passengers" value="{{ $searchParams['passengers'] ?? 1 }}">
                            <input type="hidden" name="cabin_class" id="cabin_class" value="{{ $searchParams['cabin_class'] ?? 'economy' }}">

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
                                                            <input class="form-check-input cabin-class-radio" type="radio" value="economy" name="cabin_class_radio" id="economy" {{ ($searchParams['cabin_class'] ?? 'economy') == 'economy' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="economy">
                                                                Economy
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 mb-3">
                                                            <input class="form-check-input cabin-class-radio" type="radio" value="premium_economy" name="cabin_class_radio" id="premium-economy" {{ ($searchParams['cabin_class'] ?? 'economy') == 'premium_economy' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="premium-economy">
                                                                Premium Economy
                                                            </label>
                                                        </div>
                                                        <div class="form-check me-3 mb-3">
                                                            <input class="form-check-input cabin-class-radio" type="radio" value="business" name="cabin_class_radio" id="business" {{ ($searchParams['cabin_class'] ?? 'economy') == 'business' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="business">
                                                                Business
                                                            </label>
                                                        </div>
                                                        <div class="form-check mb-3">
                                                            <input class="form-check-input cabin-class-radio" type="radio" value="first" name="cabin_class_radio" id="first-class" {{ ($searchParams['cabin_class'] ?? 'economy') == 'first' ? 'checked' : '' }}>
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
                <div class="col-xl-3 col-lg-4 theiaStickySidebar">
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

                <div class="col-xl-9 col-lg-8">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <h6 class="mb-3">{{ isset($searchParams['total_results']) ? $searchParams['total_results'] : 0 }} Flights Found on Your Search</h6>
                        <div class="d-flex align-items-center flex-wrap">
                            <div class="list-item d-flex align-items-center mb-3">
                                <a href="{{ route('flight-grid') }}" class="list-icon active me-2"><i class="isax isax-grid-1"></i></a>
                                <a href="{{ route('flight-list') }}" class="list-icon me-2"><i class="isax isax-firstline"></i></a>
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

                    {{-- Flight Grid Tile Styles --}}
                    <style>
                        .flight-grid-tile .route-line { position:relative; display:flex; align-items:center; overflow:hidden; padding:6px 0; }
                        .flight-grid-tile .route-line .line { height:3px; background:#e6eef8; width:100%; border-radius:3px; position:relative; z-index:1; }
                        .flight-grid-tile .route-line .plane { position:absolute; left:2%; top:50%; transform:translate(-50%,-50%); background:#fff; border:2px solid #e6f2ff; color:#0d6efd; width:28px; height:28px; display:flex; align-items:center; justify-content:center; border-radius:50%; box-shadow:0 1px 2px rgba(16,24,40,0.06); animation:plane-slide-grid 4s linear infinite; z-index:2; font-size:12px; }
                        @keyframes plane-slide-grid { 0%{ left:2%; transform:translate(-50%,-50%) rotate(-12deg);} 50%{ left:98%; transform:translate(-50%,-50%) rotate(12deg);} 100%{ left:2%; transform:translate(-50%,-50%) rotate(-12deg);} }
                        .flight-grid-tile .route { padding:8px 0; }
                        .flight-grid-tile .route .duration { font-size:11px; color:#6b7280; }
                        .flight-grid-tile .route .stops { font-size:11px; color:#6b7280; }
                        .flight-grid-tile .arrival-inline { min-width:70px; display:flex; flex-direction:column; justify-content:center; align-items:flex-end; }
                        .flight-grid-tile .departure-inline { min-width:70px; display:flex; flex-direction:column; justify-content:center; align-items:flex-start; }
                        .flight-grid-tile .aircraft-type { font-size:10px; padding:2px 6px; border-radius:999px; background:#f3f4f6; color:#374151; margin-left:6px; }
                        .flight-grid-tile .place-content { flex-direction:column !important; }
                        .flight-grid-tile .flight-info { width:100%; }
                        .flight-grid-tile .flight-price-section { width:100%; border-top:1px solid #e5e7eb; padding-top:12px; margin-top:12px; }
                        /* Badge helpers */
                        .bg-success-light { background-color: rgba(25, 135, 84, 0.1) !important; }
                        .bg-warning-light { background-color: rgba(255, 193, 7, 0.15) !important; }
                        .text-warning { color: #b45309 !important; }
                    </style>

                    <div class="row justify-content-center">
                        @forelse($results as $flight)
                        <!-- Flight Grid (compact card list) -->
                        @php
                            $dep = $flight['departure_time'] ?? null;
                            $arr = $flight['arrival_time'] ?? null;
                            try {
                                $depTime = $dep ? \Carbon\Carbon::parse($dep)->format('h:i A') : '';
                                $arrTime = $arr ? \Carbon\Carbon::parse($arr)->format('h:i A') : '';
                                if ($dep && $arr) {
                                    $mins = \Carbon\Carbon::parse($dep)->diffInMinutes(\Carbon\Carbon::parse($arr));
                                    $h = intdiv($mins,60); $m = $mins % 60; $durationText = sprintf('%02dh %02dmin', $h, $m);
                                } else { $durationText = $flight['duration'] ?? 'N/A'; }
                            } catch (\Exception $e) { $depTime=''; $arrTime=''; $durationText=$flight['duration'] ?? 'N/A'; }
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
                                                $candidates[] = $seg['destination_code'] ?? null;
                                            } else { $candidates[] = $seg['destination']; }
                                        }
                                        if (isset($seg['arrival'])) {
                                            if (is_array($seg['arrival'])) {
                                                $candidates[] = $seg['arrival']['iataCode'] ?? null;
                                                $candidates[] = $seg['arrival']['iata_code'] ?? null;
                                                $candidates[] = $seg['arrival']['iata'] ?? null;
                                            } else { $candidates[] = $seg['arrival']; }
                                        }
                                        $candidates[] = $seg['arrival_iata'] ?? null;
                                        $candidates[] = $seg['arriving_at_iata'] ?? null;
                                        if (isset($flight['segments'][$si+1])) {
                                            $next = $flight['segments'][$si+1];
                                            if (isset($next['origin'])) {
                                                if (is_array($next['origin'])) {
                                                    $candidates[] = $next['origin']['iata'] ?? null;
                                                    $candidates[] = $next['origin']['iataCode'] ?? null;
                                                } else { $candidates[] = $next['origin']; }
                                            }
                                            $candidates[] = $next['origin_code'] ?? null;
                                        }
                                        $found = null;
                                        foreach ($candidates as $cand) { if (!empty($cand)) { $found = $cand; break; } }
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

                        <div class="col-xxl-4 col-md-6 d-flex">
                            <div class="place-item flight-grid-tile mb-4 flex-fill">
                                <div class="place-content p-3 border rounded">
                                    {{-- Header: Airline info and logo --}}
                                    <div class="flight-info">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ filter_var($flight['airline_logo'] ?? '', FILTER_VALIDATE_URL) ? $flight['airline_logo'] : URL::asset($flight['airline_logo'] ?? 'build/img/icons/airindia.svg') }}" alt="logo" style="height:28px; object-fit:contain;" class="me-2">
                                                <div>
                                                    <h6 class="mb-0 fs-14">{{ $flight['airline_name'] ?? 'Airline' }}</h6>
                                                    @if(!empty($flight['aircraft_type']))
                                                    <span class="aircraft-type">{{ $flight['aircraft_type'] }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="badge {{ $stops == 0 ? 'bg-success-light text-success' : 'bg-warning-light text-warning' }}">
                                                @if($stops == 0)Direct @else {{ $stops }} {{ $stops>1 ? 'stops' : 'stop' }} @endif
                                            </div>
                                        </div>

                                        {{-- Route visualization --}}
                                        <div class="route">
                                            <div class="d-flex align-items-center">
                                                <div class="departure-inline text-start">
                                                    <div class="fw-bold fs-14">{{ $depTime }}</div>
                                                    <div class="small text-muted">{{ $flight['origin_code'] ?? '' }}</div>
                                                </div>
                                                <div class="flex-fill px-2">
                                                    <div class="w-100 text-center small text-muted mb-1 duration">{{ $durationText }}</div>
                                                    <div class="route-line position-relative mx-auto">
                                                        <div class="line"></div>
                                                        <div class="plane"><i class="isax isax-airplane"></i></div>
                                                    </div>
                                                    @if($stops > 0 && !empty($stopCities))
                                                    <div class="w-100 text-center small text-muted mt-1 stops">{{ implode(' → ', $stopCities) }}</div>
                                                    @endif
                                                </div>
                                                <div class="arrival-inline text-end">
                                                    <div class="fw-bold fs-14">{{ $arrTime }}</div>
                                                    <div class="small text-muted">{{ $flight['destination_code'] ?? '' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Price and action --}}
                                    <div class="flight-price-section">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <div class="fw-bold fs-16">{{ $flight['currency'] ?? '$' }} {{ number_format($flight['raw_price'] ?? ($flight['price'] ?? 0), 2) }}</div>
                                                <div class="small text-muted">per passenger</div>
                                            </div>
                                            <div>
                                                @if(!empty($isMultiway))
                                                <form action="{{ route('flights.select_leg') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="provider" value="{{ $flight['provider'] }}">
                                                    <input type="hidden" name="flightId" value="{{ $flight['id'] }}">
                                                    <input type="hidden" name="current_leg" value="{{ $currentLeg }}">
                                                    <button type="submit" class="btn btn-primary btn-sm">Select</button>
                                                </form>
                                                @else
                                                    <a href="{{ route('flight-details', ['provider' => $flight['provider'], 'flightId' => $flight['id']]) }}" class="btn btn-primary btn-sm">Choose</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Flight Grid -->
                        @empty
                        <div class="col-12">
                            <div class="alert alert-info mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="isax isax-info-circle me-2"></i>
                                    <p class="mb-0">No flights found. Please adjust your search criteria and try again.</p>
                                </div>
                            </div>
                        </div>
                        @endforelse

                    </div>

                    <!-- Pagination -->
                    @php
                        $totalFlights = count($results ?? []);
                        $perPage = 12; // 12 for grid (4x3)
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

        console.log('Flight grid - Date picker initialization:', {
            today: today.format('YYYY-MM-DD')
        });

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

        // Prevent selection of invalid dates
        $(document).on('dp.show', '.datetimepicker', function() {
            const picker = $(this).data("DateTimePicker");
            if (picker) {
                // Re-enforce minDate when picker opens (disallow past dates only)
                picker.minDate(today);
                picker.maxDate(false);
                console.log('Flight grid - Picker minDate set, maxDate disabled:', {
                    minDate: picker.minDate().format('YYYY-MM-DD')
                });
            }
        });

        // Validate date selection and prevent invalid dates
        $('.datetimepicker').on('dp.change', function(e) {
            if (e.date) {
                const selectedDate = e.date;
                console.log('Flight grid - Date selected:', selectedDate.format('YYYY-MM-DD'));

                // Disallow selecting dates before today (allow any future date)
                if (selectedDate.isBefore(today, 'day')) {
                    console.log('Flight grid - Selected past date, resetting to today');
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
                console.log('Flight grid - No date selected, setting to today');
                const picker = $(this).data("DateTimePicker");
                if (picker) {
                    picker.date(today);
                }
            }
        });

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
                        // Try to parse the existing input value
                        const parsedDate = moment(inputValue, 'YYYY-MM-DD', true);
                        if (parsedDate.isValid() && parsedDate.isSameOrAfter(today)) {
                            console.log('Flight grid - Setting picker to input value:', parsedDate.format('YYYY-MM-DD'));
                            picker.date(parsedDate);
                            $el.data('initialized', true);
                        } else {
                            console.log('Flight grid - Invalid input value, leaving empty');
                            $el.data('initialized', true);
                        }
                    } else if (initialDate && initialDate.trim() !== '') {
                        // Use the data-initial-date attribute if available
                        const parsedDate = moment(initialDate, 'YYYY-MM-DD', true);
                        if (parsedDate.isValid() && parsedDate.isSameOrAfter(today)) {
                            console.log('Flight grid - Setting picker to initial date:', parsedDate.format('YYYY-MM-DD'));
                            picker.date(parsedDate);
                            $el.data('initialized', true);
                        } else {
                            console.log('Flight grid - Invalid initial date, leaving empty');
                            $el.data('initialized', true);
                        }
                    } else if (!$el.data('userTouched')) {
                        // No value provided, leave empty for user to select
                        console.log('Flight grid - No date value, leaving empty for user selection');
                        $el.data('initialized', true);
                    }
                }
            }
        });
    }

    // ========================================
    // Geolocation - Auto-select nearest airport
    // ========================================
    function autoSelectNearestAirport() {
        console.log('🔍 autoSelectNearestAirport function called');

        if (navigator.geolocation) {
            console.log('✓ Geolocation API available');
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;
                    console.log('📍 User location obtained:', latitude, longitude);

                    // Fetch nearest airport from API
                    const apiUrl = `{{ url('/api/airports/nearest') }}?latitude=${latitude}&longitude=${longitude}`;
                    console.log('🌐 Calling API:', apiUrl);

                    fetch(apiUrl)
                        .then(response => {
                            console.log('✓ API response status:', response.status);
                            return response.json();
                        })
                        .then(data => {
                            console.log('✓ API response data:', data);
                            if (data.airport) {
                                const airport = data.airport;
                                console.log('✈️ Nearest airport found:', airport.city, '(' + airport.iata + ')');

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
                                    console.log('✓ Oneway origin auto-selected');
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
                                    console.log('✓ Multi-trip origin auto-selected');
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
                                    console.log('✓ Multi-trip origin (variant 2) auto-selected');
                                }

                                console.log('✓✓✓ Nearest airport auto-selected: ' + airport.city +
                                    ' (' + airport.iata + '), Distance: ' + data.distance + ' km');
                            } else {
                                console.log('❌ No airport data in response');
                            }
                        })
                        .catch(error => {
                            console.error('❌ Error fetching nearest airport:', error);
                        });
                },
                function(error) {
                    console.log('❌ Geolocation error (' + error.code + '): ' + error.message);
                    console.log('Error codes: 1=Permission denied, 2=Position unavailable, 3=Timeout');
                }
            );
        } else {
            console.log('❌ Geolocation not supported by browser');
        }
    }

    // Wait for jQuery and datetimepicker to be fully loaded
    if ($ && $.fn && $.fn.datetimepicker) {
        initDatePickers();
    } else {
        // Retry once after a short delay if not loaded yet (guard against multiple schedules)
        if (!window._flightgrid_datetimepicker_init_scheduled) {
            window._flightgrid_datetimepicker_init_scheduled = true;
            setTimeout(function() {
                if (window.jQuery && jQuery.fn && jQuery.fn.datetimepicker) {
                    initDatePickers();
                }
            }, 500);
        }
    }

    // Call geolocation on page load with a small delay to ensure DOM is ready
    console.log('Scheduling autoSelectNearestAirport in 500ms');
    setTimeout(autoSelectNearestAirport, 500);
});

// ========================================
// Flight Price Range Filter & Pagination
// ========================================
$(document).ready(function() {
    var $priceRange = $('#flight-price-range');
    
    // Store all flight cards for filtering/pagination
    // The structure is: .col-xxl-4.col-md-6 > .place-item.flight-grid-tile
    var allFlightCards = $('.flight-grid-tile').parent().toArray();
    var filteredCards = allFlightCards.slice();
    var currentPage = 1;
    var perPage = parseInt($('#flight-pagination').data('per-page')) || 12;
    
    console.log('Flight grid filter init - found cards:', allFlightCards.length);
    
    if ($priceRange.length && typeof $.fn.ionRangeSlider !== 'undefined') {
        var minPrice = parseInt($priceRange.data('min')) || 0;
        var maxPrice = parseInt($priceRange.data('max')) || 10000;
        var currency = $priceRange.data('currency') || '$';
        
        console.log('Price range slider init:', { min: minPrice, max: maxPrice, currency: currency });
        
        $priceRange.ionRangeSlider({
            type: 'double',
            grid: true,
            min: minPrice,
            max: maxPrice,
            from: minPrice,
            to: maxPrice,
            prefix: currency,
            onFinish: function(data) {
                console.log('Price filter applied:', data.from, '-', data.to);
                filterFlightsByPrice(data.from, data.to);
                $('#price-range-display').text(currency + data.from.toLocaleString() + ' - ' + currency + data.to.toLocaleString());
            },
            onChange: function(data) {
                $('#price-range-display').text(currency + data.from.toLocaleString() + ' - ' + currency + data.to.toLocaleString());
            }
        });
    } else {
        console.log('Price range slider NOT initialized. $priceRange.length:', $priceRange.length, 'ionRangeSlider:', typeof $.fn.ionRangeSlider);
    }
    
    function filterFlightsByPrice(minPrice, maxPrice) {
        filteredCards = [];
        $(allFlightCards).each(function() {
            var $card = $(this);
            var $tile = $card.find('.flight-grid-tile');
            // Price is in .flight-price-section > div > .fw-bold.fs-16
            var priceText = $tile.find('.flight-price-section .fw-bold.fs-16').first().text();
            if (!priceText) {
                priceText = $tile.find('.flight-price-section .fw-bold').first().text();
            }
            var price = parseFloat(priceText.replace(/[^0-9.]/g, ''));
            
            console.log('Card price check:', priceText, '->', price, 'in range?', price >= minPrice && price <= maxPrice);
            
            if (!isNaN(price) && price >= minPrice && price <= maxPrice) {
                filteredCards.push(this);
            }
        });
        
        console.log('Filtered cards:', filteredCards.length, 'of', allFlightCards.length);
        
        currentPage = 1;
        renderPagination();
        showPage(1);
    }
    
    function showPage(page) {
        currentPage = page;
        var start = (page - 1) * perPage;
        var end = start + perPage;
        
        console.log('showPage:', page, 'showing cards', start, '-', end, 'of', filteredCards.length);
        
        // Hide all cards first - add/remove class to avoid d-flex conflicts
        $(allFlightCards).each(function() {
            $(this).addClass('d-none').removeClass('d-flex');
        });
        
        // Show only cards for current page from filtered set
        $(filteredCards.slice(start, end)).each(function() {
            $(this).removeClass('d-none').addClass('d-flex');
        });
        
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
            $('html, body').animate({ scrollTop: $('.row.justify-content-center').first().offset().top - 100 }, 300);
        }
    });
    
    $('#prev-page a').on('click', function(e) {
        e.preventDefault();
        if (currentPage > 1) {
            showPage(currentPage - 1);
            $('html, body').animate({ scrollTop: $('.row.justify-content-center').first().offset().top - 100 }, 300);
        }
    });
    
    $('#next-page a').on('click', function(e) {
        e.preventDefault();
        var totalPages = Math.ceil(filteredCards.length / perPage);
        if (currentPage < totalPages) {
            showPage(currentPage + 1);
            $('html, body').animate({ scrollTop: $('.row.justify-content-center').first().offset().top - 100 }, 300);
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
