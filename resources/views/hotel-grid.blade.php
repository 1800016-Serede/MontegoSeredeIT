<?php $page="hotel-grid";?>
@extends('layout.mainlayout')
@section('content')	

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-01 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Hotels</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item">Hotels</li>
                            <li class="breadcrumb-item active" aria-current="page">Hotel Grid</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <!-- Hotel Search -->
            <div class="card">
                <div class="card-body">
                    <div class="banner-form">
                        <form class="d-lg-flex" method="GET" action="{{ route('hotel-grid') }}">
                            <div class="d-flex  form-info">
                                <div class="form-item dropdown">
                                    <label class="form-label fs-14 text-default mb-1">City, Property name or Location</label>
                                    <input type="text" id="city-display-grid" name="destination" class="form-control dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" placeholder="Start typing (e.g. New York)..." autocomplete="off" value="{{ old('destination', $destination ?? '') }}">
                                    <input type="hidden" name="destination_iata" id="city-code-real-grid" value="{{ $data['city_code'] ?? '' }}">
                                    <div id="suggestions-grid" class="dropdown-menu w-100" style="max-height: 200px; overflow-y: auto;"></div>
                                    <p class="fs-12 mb-0">e.g., New York, Paris, Tokyo</p>
                                </div>
                                <div class="form-item">
                                    <label class="form-label fs-14 text-default mb-1">Check In</label>
                                    <input type="text" class="form-control datetimepicker" name="checkin" value="{{ $checkin ? \Carbon\Carbon::createFromFormat('Y-m-d', $checkin)->format('d-m-Y') : '' }}" placeholder="Select check-in date" required>
                                    <p class="fs-12 mb-0">{{ $checkin ? \Carbon\Carbon::createFromFormat('Y-m-d', $checkin)->format('d-m-Y') : 'Select date' }}</p>
                                </div>
                                <div class="form-item">
                                    <label class="form-label fs-14 text-default mb-1">Check Out</label>
                                    <input type="text" class="form-control datetimepicker" name="checkout" value="{{ $checkout ? \Carbon\Carbon::createFromFormat('Y-m-d', $checkout)->format('d-m-Y') : '' }}" placeholder="Select check-out date" required>
                                    <p class="fs-12 mb-0">{{ $checkout ? \Carbon\Carbon::createFromFormat('Y-m-d', $checkout)->format('d-m-Y') : 'Select date' }}</p>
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
                                                            <input type="number" name="rooms" class="input-number rooms-count" value="{{ request('rooms', 1) }}" min="1" max="9">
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
                                                            <input type="number" name="adults" class="input-number adults-count" value="{{ request('adults', 1) }}" min="1" max="9">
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
                                                            <input type="number" name="children" class="input-number children-count" value="{{ request('children', 0) }}" min="0" max="9">
                                                            <span class="input-group-btn float-end">
                                                                <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="children"><span><i class="isax isax-add"></i></span></button>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label class="form-label text-gray-9 mb-2">Infants <span class="text-default fw-normal">(0-12 Yrs)</span></label>
                                                    <div class="custom-increment">
                                                        <div class="input-group">
                                                            <span class="input-group-btn float-start">
                                                                <button type="button" class="quantity-left-minus btn btn-light btn-number" data-type="minus" data-field="infants"><span><i class="isax isax-minus"></i></span></button>
                                                            </span>
                                                            <input type="number" name="infants" class="input-number infants-count" value="{{ request('infants', 0) }}" min="0" max="9">
                                                            <span class="input-group-btn float-end">
                                                                <button type="button" class="quantity-right-plus btn btn-light btn-number" data-type="plus" data-field="infants"><span><i class="isax isax-add"></i></span></button>
                                                            </span>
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
                                        <input type="text" class="form-control hotel-price-display" value="{{ ($min_price || $max_price) ? '$' . number_format($min_price ?? 0) . ' - $' . number_format($max_price ?? 50000) : 'Any Price' }}" readonly>
                                        <p class="fs-12 mb-0 hotel-price-offers">{{ ($min_price || $max_price) ? 'Custom price range' : 'Select price range' }}</p>
                                    </div>
                                    <div class="dropdown-menu dropdown-md p-0">
                                        <div class="mb-3">
                                            <label class="form-label fs-12 text-default mb-2">Min Price ($)</label>
                                            <input type="number" class="form-control hotel-min-price" name="min_price" value="{{ $min_price ?? '' }}" placeholder="0" min="0">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fs-12 text-default mb-2">Max Price ($)</label>
                                            <input type="number" class="form-control hotel-max-price" name="max_price" value="{{ $max_price ?? '' }}" placeholder="50000" min="0">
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
                        </form>
                    </div>
                </div>
            </div>
            <!-- /Hotel Search -->

            @php
            $allHotelImages = [];
            if(isset($hotels) && is_array($hotels)) {
                foreach($hotels as $hotel) {
                    if(isset($hotel['images']) && is_array($hotel['images'])) {
                        foreach($hotel['images'] as $image) {
                            if(is_array($image) && isset($image['url'])) {
                                $allHotelImages[] = $image['url'];
                            } elseif(is_string($image)) {
                                $allHotelImages[] = $image;
                            }
                        }
                    }
                }
            }
            @endphp

            <!-- Hotel Types -->
            @if(isset($filterData['hotelTypes']) && !empty($filterData['hotelTypes']))
            <div class="mb-2">
                <div class="mb-3">
                    <h5 class="mb-2">Choose type of Hotels you are interested</h5>
                </div>
                <div class="row">
                    @foreach(array_slice($filterData['hotelTypes'], 0, 6) as $index => $hotelType)
                    <div class="col-xxl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="d-flex align-items-center hotel-type-item mb-3">
                            <a href="{{url('hotel-grid')}}" class="avatar avatar-lg">
                                <img src="{{ !empty($allHotelImages) ? $allHotelImages[array_rand($allHotelImages)] : URL::asset('build/img/hotels/hotel-model-' . (($index % 6) + 1) . '.jpg') }}" class="rounded-circle" alt="img" onerror="this.src='{{ URL::asset('build/img/hotels/hotel-model-' . (($index % 6) + 1) . '.jpg') }}'">
                            </a>
                            <div class="ms-2">
                                <h6 class="fs-16 fw-medium"><a href="{{url('hotel-grid')}}">{{ $hotelType['name'] }}</a></h6>
                                <p class="fs-14">{{ $hotelType['count'] }} Hotels</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            <!-- /Hotel Types -->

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
                                    <label class="form-label fs-16">Search by Hotel Name</label>
                                    <div class="input-icon">
                                        <span class="input-icon-addon">
											<i class="isax isax-search-normal"></i>
										</span>
                                        <input type="text" class="form-control" placeholder="Search by Hotel Name">
                                    </div>
                                </div>
                                <div class="accordion accordion-list">
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#s" aria-expanded="true" aria-controls="accordion-populars" role="button">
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
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordions-popular" aria-expanded="true" aria-controls="accordions-popular" role="button">
                                                <i class="isax isax-coin me-2 text-primary"></i>Price Per Night
                                            </div>
                                        </div>
                                        <div id="accordions-popular" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="filter-range">
                                                    <input type="text" id="range_03" data-min="{{ $filterData['priceRange']['min'] ?? 0 }}" data-max="{{ $filterData['priceRange']['max'] ?? 10000 }}">
                                                </div>
                                                <div class="filter-range-amount">
                                                    <p class="fs-14">Range : <span class="text-gray-9 fw-medium">${{ number_format($filterData['priceRange']['min'] ?? 0) }} - ${{ number_format($filterData['priceRange']['max'] ?? 10000) }}</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-hotel" aria-expanded="true" aria-controls="accordion-hotel" role="button">
                                                <i class="isax isax-buildings me-2 text-primary"></i>Hotel Types
                                            </div>
                                        </div>
                                        <div id="accordion-hotel" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="more-content">
                                                    @forelse($filterData['hotelTypes'] ?? [] as $index => $hotelType)
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="hotel_type[]" type="checkbox" id="hotel{{ $index + 1 }}" value="{{ $hotelType['slug'] }}">
                                                        <label class="form-check-label ms-2" for="hotel{{ $index + 1 }}">
                                                            {{ $hotelType['name'] }} <span class="text-muted fs-12">({{ $hotelType['count'] }})</span>
                                                        </label>
                                                    </div>
                                                    @endforeach
                                                    @if(empty($filterData['hotelTypes']))
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="hotel1" type="checkbox" id="hotel1">
                                                        <label class="form-check-label ms-2" for="hotel1">
                                                            Hotels
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="hotel2" type="checkbox" id="hotel2">
                                                        <label class="form-check-label ms-2" for="hotel2">
                                                            Aparthotel
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="hotel3" type="checkbox" id="hotel3">
                                                        <label class="form-check-label ms-2" for="hotel3">
                                                            Villa
                                                        </label>
                                                    </div>
                                                    @endif
                                                </div>
                                                @if(count($filterData['hotelTypes'] ?? []) > 8)
                                                <a href="#" class="more-view fw-medium fs-14">Show More</a>
                                                @endif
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
                                                    @forelse($filterData['amenities'] ?? [] as $index => $amenity)
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="amenities[]" type="checkbox" id="amenity{{ $index + 1 }}" value="{{ strtolower(str_replace([' ', '_'], '-', $amenity['name'])) }}">
                                                        <label class="form-check-label ms-2" for="amenity{{ $index + 1 }}">
                                                            {{ $amenity['name'] }} <span class="text-muted fs-12">({{ $amenity['count'] }})</span>
                                                        </label>
                                                    </div>
                                                    @endforeach
                                                    @if(empty($filterData['amenities']))
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="amenity1" type="checkbox" id="amenity1">
                                                        <label class="form-check-label ms-2" for="amenity1">
                                                            Free Wifi
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="amenity2" type="checkbox" id="amenity2">
                                                        <label class="form-check-label ms-2" for="amenity2">
                                                            Breakfast Included
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="amenity3" type="checkbox" id="amenity3">
                                                        <label class="form-check-label ms-2" for="amenity3">
                                                            Pool
                                                        </label>
                                                    </div>
                                                    @endif
                                                </div>
                                                @if(count($filterData['amenities'] ?? []) > 7)
                                                <a href="#" class="more-view fw-medium fs-14">Show More</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-popular" aria-expanded="true" aria-controls="accordion-popular" role="button">
                                                <i class="isax isax-maximize me-2 text-primary"></i>Distance
                                            </div>
                                        </div>
                                        <div id="accordion-popular" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="filter-range-amount">
                                                    <p class="fs-14">25km</p>
                                                </div>
                                                <div class="filter-range">
                                                    <input type="text" id="range_01">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-cusine" aria-expanded="true" aria-controls="accordion-cusine" role="button">
                                                <i class="isax isax-receipt-item me-2 text-primary"></i>Cusine
                                            </div>
                                        </div>
                                        <div id="accordion-cusine" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="more-content">
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cusine1" type="checkbox" id="cusine1">
                                                        <label class="form-check-label ms-2" for="cusine1">
                                                            American
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cusine2" type="checkbox" id="cusine2">
                                                        <label class="form-check-label ms-2" for="cusine2">
                                                            Chinese
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cusine3" type="checkbox" id="cusine3">
                                                        <label class="form-check-label ms-2" for="cusine3">
                                                            Italian
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cusine4" type="checkbox" id="cusine4" checked>
                                                        <label class="form-check-label ms-2" for="cusine4">
                                                            Mexican
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cusine5" type="checkbox" id="cusine5">
                                                        <label class="form-check-label ms-2" for="cusine5">
                                                            Indian
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cusine6" type="checkbox" id="cusine6">
                                                        <label class="form-check-label ms-2" for="cusine6">
                                                            Australian
                                                        </label>
                                                    </div>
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
                                                <div class="form-checkbox form-check form-check-inline d-inline-flex align-items-center mt-2 me-2">
                                                    <input class="form-check-input ms-0 mt-0" name="meals1" type="checkbox" id="meals1">
                                                    <label class="form-check-label ms-2" for="meals1">
                                                        All inclusive
                                                    </label>
                                                </div>
                                                <div class="form-checkbox form-check form-check-inline d-inline-flex align-items-center mt-2 me-2">
                                                    <input class="form-check-input ms-0 mt-0" name="meals2" type="checkbox" id="meals2">
                                                    <label class="form-check-label ms-2" for="meals2">
                                                        Breakfast
                                                    </label>
                                                </div>
                                                <div class="form-checkbox form-check form-check-inline d-inline-flex align-items-center mt-2 me-2">
                                                    <input class="form-check-input ms-0 mt-0" name="meals3" type="checkbox" id="meals3">
                                                    <label class="form-check-label ms-2" for="meals3">
                                                        Lunch
                                                    </label>
                                                </div>
                                                <div class="form-checkbox form-check form-check-inline d-inline-flex align-items-center mt-2 me-2">
                                                    <input class="form-check-input ms-0 mt-0" name="meals4" type="checkbox" id="meals4" checked>
                                                    <label class="form-check-label ms-2" for="meals4">
                                                        Dinner
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-style" aria-expanded="true" aria-controls="accordion-style" role="button">
                                                <i class="isax isax-building me-2 text-primary"></i>Style
                                            </div>
                                        </div>
                                        <div id="accordion-style" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="more-content">
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="style1" type="checkbox" id="style1">
                                                        <label class="form-check-label ms-2" for="style1">
                                                            Budget
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="style2" type="checkbox" id="style2">
                                                        <label class="form-check-label ms-2" for="style2">
                                                            Midrange
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="style3" type="checkbox" id="style3">
                                                        <label class="form-check-label ms-2" for="style3">
                                                            Luxury
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="style4" type="checkbox" id="style4" checked>
                                                        <label class="form-check-label ms-2" for="style4">
                                                            Family Friendly
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="style5" type="checkbox" id="style5">
                                                        <label class="form-check-label ms-2" for="style5">
                                                            Business
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="style6" type="checkbox" id="style6">
                                                        <label class="form-check-label ms-2" for="style6">
                                                            Romantic
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="style7" type="checkbox" id="style7">
                                                        <label class="form-check-label ms-2" for="style7">
                                                            Modern
                                                        </label>
                                                    </div>
                                                </div>
                                                <a href="#" class="more-view fw-medium fs-14">Show More</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-brands" aria-expanded="true" aria-controls="accordion-brands" role="button">
                                                <i class="isax isax-discount-shape me-2 text-primary"></i>Reviews
                                            </div>
                                        </div>
                                        <div id="accordion-brands" class="accordion-collapse collapse show">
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
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-brand" aria-expanded="true" aria-controls="accordion-brand" role="button">
                                                <i class="isax isax-cd me-2 text-primary"></i>Brands
                                            </div>
                                        </div>
                                        <div id="accordion-brand" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="more-content">
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="brand1" type="checkbox" id="brand1">
                                                        <label class="form-check-label ms-2" for="brand1">
                                                            OYO
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="brand2" type="checkbox" id="brand2">
                                                        <label class="form-check-label ms-2" for="brand2">
                                                            Fab Hotels
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="brand3" type="checkbox" id="brand3">
                                                        <label class="form-check-label ms-2" for="brand3">
                                                            Treebo
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="brand4" type="checkbox" id="brand4" checked>
                                                        <label class="form-check-label ms-2" for="brand4">
                                                            The Park Hotels
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="brand5" type="checkbox" id="brand5">
                                                        <label class="form-check-label ms-2" for="brand5">
                                                            Hotel Taj
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="brand6" type="checkbox" id="brand6">
                                                        <label class="form-check-label ms-2" for="brand6">
                                                            Raddission
                                                        </label>
                                                    </div>
                                                </div>
                                                <a href="#" class="more-view fw-medium fs-14">Show More</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8 theiaStickySidebar">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <h6 class="mb-3">{{ count($hotels ?? []) }} Hotels Found on Your Search @if($apiCount ?? 0 > 0 || $dbCount ?? 0 > 0)<small class="text-muted">(API: {{ $apiCount ?? 0 }}, Database: {{ $dbCount ?? 0 }})</small>@endif</h6>
                        <div class="d-flex align-items-center flex-wrap">
                            <div class="list-item d-flex align-items-center mb-3">
                                <a href="{{url('hotel-grid')}}" class="list-icon active me-2"><i class="isax isax-grid-1"></i></a>
                                <a href="{{url('hotel-list')}}" class="list-icon me-2"><i class="isax isax-firstline"></i></a>
                                <a href="{{url('hotel-map')}}" class="list-icon me-2"><i class="isax isax-map-1"></i></a>
                            </div>
                            <div class="dropdown mb-3">
                                <a href="#" class="dropdown-toggle py-2" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="fw-medium text-gray-9">Sort By : </span>Recommended
                                </a>
                                <div class="dropdown-menu dropdown-sm">
                                    <form action="{{url('hotel-grid')}}">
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
                                        <div class="form-check d-flex align-items-center ps-0 mb-2">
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
                            <p class="fs-14 fw-medium mb-2 d-inline-flex align-items-center"><i class="isax isax-info-circle me-2"></i>Save an average of 15% on thousands of hotels when you're signed in</p>
                            <a href="{{url('login')}}" class="btn btn-white btn-sm mb-2">Sign In</a>
                        </div>
                    </div>
                        <div class="row justify-content-center">
                            @php
                                $hotelData = [];
                                foreach($hotels ?? [] as $index => $hotel) {
                                    // Normalize images to always have url/caption structure
                                    $normalizedImages = [];
                                    if (isset($hotel['images']) && is_array($hotel['images'])) {
                                        foreach (array_slice($hotel['images'], 0, 5) as $img) {
                                            if (is_array($img) && isset($img['url'])) {
                                                $normalizedImages[] = [
                                                    'url' => $img['url'],
                                                    'caption' => $img['caption'] ?? 'Hotel Image'
                                                ];
                                            } elseif (is_string($img) && strpos($img, 'http') === 0) {
                                                $normalizedImages[] = [
                                                    'url' => $img,
                                                    'caption' => 'Hotel Image'
                                                ];
                                            }
                                        }
                                    }
                                    if (empty($normalizedImages)) {
                                        $normalizedImages[] = [
                                            'url' => URL::asset('build/img/hotels/hotel-large-01.jpg'),
                                            'caption' => 'Hotel Image'
                                        ];
                                    }
                                    
                                    $hotelData[$index] = [
                                        'id' => $hotel['id'] ?? '',
                                        'room_types' => $hotel['room_types'] ?? [],
                                        'amenities' => $hotel['amenities'] ?? [],
                                        'images' => $normalizedImages
                                    ];
                                }
                            @endphp
                            <script>
                                window.hotelModalData = @json($hotelData);
                            </script>
                            @forelse($hotels ?? [] as $index => $hotel)
                            <!-- Hotel Grid -->
                            <div class="col-xl-4 col-md-6 d-flex">
                                <div class="place-item mb-4 flex-fill">
                                    <div class="place-img">
                                        @php
                                            $hotelImages = $hotel['images'] ?? [];
                                            $hasMultipleImages = is_array($hotelImages) && count($hotelImages) > 1;
                                            // Helper to extract URL from image (handles both array and string formats)
                                            $getImageUrl = function($img) {
                                                if (is_array($img) && isset($img['url'])) {
                                                    return $img['url'];
                                                } elseif (is_string($img) && strpos($img, 'http') === 0) {
                                                    return $img;
                                                }
                                                return null;
                                            };
                                            $defaultImage = URL::asset('build/img/hotels/hotel-01.jpg');
                                        @endphp
                                        @if($hasMultipleImages)
                                        <div class="img-slider image-slide owl-carousel nav-center">
                                            @foreach($hotelImages as $image)
                                            @php $imgUrl = $getImageUrl($image) ?? $defaultImage; @endphp
                                            <div class="slide-images">
                                                <a href="{{ url('hotel-details', $hotel['id'] ?? '') }}?{{ http_build_query(request()->only(['destination', 'destination_iata', 'checkin', 'checkout', 'rooms', 'adults', 'children', 'infants', 'min_price', 'max_price'])) }}">
                                                    <img src="{{ $imgUrl }}" class="img-fluid" alt="img" style="height: 250px; object-fit: cover;" onerror="this.src='{{ $defaultImage }}'">
                                                </a>
                                            </div>
                                            @endforeach
                                        </div>
                                        @else
                                        @php
                                            $singleImg = is_array($hotelImages) && count($hotelImages) > 0 ? $hotelImages[0] : null;
                                            $singleImgUrl = $singleImg ? ($getImageUrl($singleImg) ?? $defaultImage) : $defaultImage;
                                        @endphp
                                        <a href="{{ url('hotel-details', $hotel['id'] ?? '') }}?{{ http_build_query(request()->only(['destination', 'destination_iata', 'checkin', 'checkout', 'rooms', 'adults', 'children', 'infants', 'min_price', 'max_price'])) }}">
                                            <img src="{{ $singleImgUrl }}" class="img-fluid" alt="img" style="height: 250px; object-fit: cover;" onerror="this.src='{{ $defaultImage }}'">
                                        </a>
                                        @endif
                                        <div class="fav-item">
                                            @if($hotel['is_trending'] ?? false)
                                            <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Trending</span>
                                            @endif
                                            <a href="#" class="fav-icon {{ ($hotel['is_favorite'] ?? false) ? 'selected' : '' }}">
                                                <i class="isax isax-heart5"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="place-content">
                                        <div class="d-flex align-items-center mb-1">
                                            <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-2">{{ $hotel['rating'] ?? 'N/A' }}</span>
                                            <p class="fs-14">({{ $hotel['review_count'] ?? 0 }} Reviews)</p>
                                        </div>
                                        <h5 class="mb-1 text-truncate"><a href="{{ url('hotel-details', $hotel['id'] ?? '') }}?{{ http_build_query(request()->only(['destination', 'destination_iata', 'checkin', 'checkout', 'rooms', 'adults', 'children', 'infants', 'min_price', 'max_price'])) }}">{{ $hotel['name'] ?? 'Hotel Name' }}</a></h5>
                                        @if($hotel['address'] ?? false)
                                        <p class="d-flex align-items-center mb-2"><i class="isax isax-location5 me-2"></i><small>
                                            @if(is_array($hotel['address']))
                                                {{ $hotel['address']['city'] ?? 'Unknown City' }}, {{ $hotel['address']['countryCode'] ?? 'Unknown Country' }}
                                            @else
                                                {{ $hotel['address'] }}
                                            @endif
                                        </small></p>
                                        @endif
                                        
                                        <!-- Room Types -->
                                        @if(isset($hotel['room_types']) && is_array($hotel['room_types']) && count($hotel['room_types']) > 0)
                                            <small class="d-block mb-2 text-muted">
                                                @foreach(array_slice($hotel['room_types'], 0, 2) as $room)
                                                    <span class="badge bg-light text-dark me-1">{{ is_array($room) ? ($room['type'] ?? 'Standard') : $room }} - {{ is_array($room) ? ($room['occupancy'] ?? 'Room') : 'Room' }}</span>
                                                @endforeach
                                            </small>
                                        @endif
                                        
                                        <div class="border-top pt-2 mb-2">
                                            <h6 class="d-flex align-items-center">Facilities :
                                                @if(isset($hotel['amenities']) && is_array($hotel['amenities']) && count($hotel['amenities']) > 0)
                                                    @foreach(array_slice($hotel['amenities'], 0, 4) as $amenity)
                                                        @php
                                                            $amenityName = is_array($amenity) ? ($amenity['name'] ?? 'Amenity') : $amenity;
                                                            $iconMap = [
                                                                'wifi' => 'isax-home-wifi',
                                                                'parking' => 'isax-car',
                                                                'pool' => 'isax-drop',
                                                                'gym' => 'isax-dumbbell',
                                                                'spa' => 'isax-massage',
                                                                'restaurant' => 'isax-restaurant',
                                                                'bar' => 'isax-wine',
                                                                'air_conditioning' => 'isax-wind-2',
                                                                'room_service' => 'isax-call',
                                                            ];
                                                            $icon = $iconMap[strtolower($amenityName)] ?? 'isax-star';
                                                        @endphp
                                                        <i class="isax {{ $icon }} ms-2 me-2 text-primary" title="{{ $amenityName }}"></i>
                                                    @endforeach
                                                    @if(count($hotel['amenities']) > 4)
                                                        <button type="button" class="btn btn-link btn-sm fs-14 fw-normal text-default p-0" data-bs-toggle="modal" data-bs-target="#hotelDetailModal{{ $hotel['id'] }}">+{{ count($hotel['amenities']) - 4 }}</button>
                                                    @endif
                                                @else
                                                    <i class="isax isax-home-wifi ms-2 me-2 text-primary"></i><i class="isax isax-scissor me-2 text-primary"></i><i class="isax isax-profile-2user me-2 text-primary"></i><i class="isax isax-wind-2 me-2 text-primary"></i><span class="fs-14 fw-normal text-default ms-2">+2</span>
                                                @endif
                                            </h6>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                            <div>
                                                @if(isset($hotel['price_unavailable']) && $hotel['price_unavailable'])
                                                    <h5 class="text-muted text-nowrap me-2"><span class="fs-14 fw-normal">{{ $hotel['price_message'] ?? 'Price on request' }}</span></h5>
                                                @else
                                                    <h5 class="text-primary text-nowrap me-2">{{ $hotel['currency'] ?? 'USD' }} {{ number_format($hotel['price_per_night'] ?? 0, 2) }} <span class="fs-14 fw-normal text-default">/ Night</span></h5>
                                                @endif
                                            </div>
                                            @php
                                                $modalImages = [];
                                                if (isset($hotel['images']) && is_array($hotel['images']) && count($hotel['images']) > 0) {
                                                    foreach (array_slice($hotel['images'], 0, 5) as $img) {
                                                        if (is_array($img) && isset($img['url'])) {
                                                            $modalImages[] = ['url' => $img['url'], 'caption' => $img['caption'] ?? 'Room Image'];
                                                        } elseif (is_string($img) && strpos($img, 'http') === 0) {
                                                            $modalImages[] = ['url' => $img, 'caption' => 'Room Image'];
                                                        }
                                                    }
                                                }
                                                if (empty($modalImages)) {
                                                    $modalImages = [['url' => URL::asset('build/img/hotels/hotel-large-01.jpg'), 'caption' => 'Room Image']];
                                                }
                                            @endphp
                                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#room-details"
                                                data-hotel-index="{{ $index }}"
                                                data-hotel-name="{{ e($hotel['name'] ?? 'Hotel Name') }}"
                                                data-hotel-rating="{{ $hotel['rating'] ?? 'N/A' }}"
                                                data-hotel-reviews="{{ $hotel['review_count'] ?? 0 }}"
                                                data-hotel-images="{{ e(json_encode($modalImages)) }}"
                                                data-currency="{{ $hotel['currency'] ?? 'USD' }}"
                                            >
                                                View Room Details
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Hotel Grid -->
                            @empty
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <h4 class="mb-3">No hotels found</h4>
                                    <p class="text-muted">Try adjusting your search criteria or location.</p>
                                </div>
                            </div>
                            @endforelse
                        </div>

                        <!-- Hotel Detail Modals -->
                        @foreach($hotels as $hotel)
                        <div class="modal fade" id="hotelDetailModal{{ $hotel['id'] }}" tabindex="-1" aria-labelledby="hotelDetailLabel{{ $hotel['id'] }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="hotelDetailLabel{{ $hotel['id'] }}">{{ $hotel['name'] }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- Hotel Images Carousel -->
                                        @php
                                            $modalHotelImages = $hotel['images'] ?? [];
                                            $hasModalImages = is_array($modalHotelImages) && count($modalHotelImages) > 1;
                                            $defaultModalImg = URL::asset('build/img/hotels/hotel-01.jpg');
                                        @endphp
                                        @if($hasModalImages)
                                            <div id="hotelCarousel{{ $hotel['id'] }}" class="carousel slide mb-4" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    @foreach($modalHotelImages as $imgIndex => $image)
                                                        @php
                                                            $modalImgUrl = null;
                                                            $modalImgCaption = 'Hotel Image';
                                                            if (is_array($image) && isset($image['url'])) {
                                                                $modalImgUrl = $image['url'];
                                                                $modalImgCaption = $image['caption'] ?? 'Hotel Image';
                                                            } elseif (is_string($image) && strpos($image, 'http') === 0) {
                                                                $modalImgUrl = $image;
                                                            }
                                                            $modalImgUrl = $modalImgUrl ?? $defaultModalImg;
                                                        @endphp
                                                        <div class="carousel-item @if($imgIndex === 0) active @endif">
                                                            <img src="{{ $modalImgUrl }}" class="d-block w-100" alt="{{ $modalImgCaption }}" style="max-height: 400px; object-fit: cover;" onerror="this.src='{{ $defaultModalImg }}'">
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button class="carousel-control-prev" type="button" data-bs-target="#hotelCarousel{{ $hotel['id'] }}" data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                </button>
                                                <button class="carousel-control-next" type="button" data-bs-target="#hotelCarousel{{ $hotel['id'] }}" data-bs-slide="next">
                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                </button>
                                            </div>
                                        @else
                                            @php
                                                $singleModalImg = is_array($modalHotelImages) && count($modalHotelImages) > 0 ? $modalHotelImages[0] : null;
                                                $singleModalImgUrl = $defaultModalImg;
                                                if ($singleModalImg) {
                                                    if (is_array($singleModalImg) && isset($singleModalImg['url'])) {
                                                        $singleModalImgUrl = $singleModalImg['url'];
                                                    } elseif (is_string($singleModalImg) && strpos($singleModalImg, 'http') === 0) {
                                                        $singleModalImgUrl = $singleModalImg;
                                                    }
                                                }
                                            @endphp
                                            <img src="{{ $singleModalImgUrl }}" class="img-fluid w-100 mb-4" alt="{{ $hotel['name'] }}" style="max-height: 400px; object-fit: cover;" onerror="this.src='{{ $defaultModalImg }}'">
                                        @endif

                                        <!-- Basic Info -->
                                        <div class="mb-3">
                                            <h6>Rating: <span class="badge bg-warning">{{ $hotel['rating'] ?? 'N/A' }}</span></h6>
                                            <p class="text-muted">{{ $hotel['review_count'] ?? 0 }} Reviews</p>
                                        </div>

                                        <!-- Address & Location -->
                                        <div class="mb-3">
                                            <h6>Location</h6>
                                            @if($hotel['address'] ?? false)
                                            <p><i class="isax isax-location5"></i>
                                                @if(is_array($hotel['address']))
                                                    {{ $hotel['address']['city'] ?? 'Unknown City' }}, {{ $hotel['address']['countryCode'] ?? 'Unknown Country' }}
                                                @else
                                                    {{ $hotel['address'] }}
                                                @endif
                                            </p>
                                            @endif
                                            @if(isset($hotel['location_details']) && is_array($hotel['location_details']) && $hotel['location_details']['latitude'] && $hotel['location_details']['longitude'])
                                                <small class="text-muted">Coordinates: {{ $hotel['location_details']['latitude'] }}, {{ $hotel['location_details']['longitude'] }}</small>
                                            @endif
                                        </div>

                                        <!-- Contact Info -->
                                        @if(isset($hotel['contact']) && is_array($hotel['contact']) && ($hotel['contact']['phone'] || $hotel['contact']['email'] || $hotel['contact']['website']))
                                        <div class="mb-3">
                                            <h6>Contact Information</h6>
                                            @if($hotel['contact']['phone'])
                                                <p><i class="isax isax-call"></i> <a href="tel:{{ $hotel['contact']['phone'] }}">{{ $hotel['contact']['phone'] }}</a></p>
                                            @endif
                                            @if($hotel['contact']['email'])
                                                <p><i class="isax isax-sms"></i> <a href="mailto:{{ $hotel['contact']['email'] }}">{{ $hotel['contact']['email'] }}</a></p>
                                            @endif
                                            @if($hotel['contact']['website'])
                                                <p><i class="isax isax-link"></i> <a href="{{ $hotel['contact']['website'] }}" target="_blank">Visit Website</a></p>
                                            @endif
                                        </div>
                                        @endif

                                        <!-- Room Types -->
                                        @if($hotel['room_types'] ?? [])
                                        <div class="mb-3">
                                            <h6>Available Room Types</h6>
                                            @foreach($hotel['room_types'] as $room)
                                                <div class="badge bg-light text-dark me-2 mb-2">
                                                    {{ $room['type'] ?? 'Standard' }} - {{ $room['occupancy'] ?? 'Unknown' }}
                                                </div>
                                            @endforeach
                                        </div>
                                        @endif

                                        <!-- Amenities -->
                                        @if($hotel['amenities'] ?? [])
                                        <div class="mb-3">
                                            <h6>Facilities & Amenities</h6>
                                            <div class="row">
                                                @foreach($hotel['amenities'] as $amenity)
                                                    @php
                                                        $amenityName = is_array($amenity) ? ($amenity['name'] ?? 'Amenity') : $amenity;
                                                        $amenityDesc = is_array($amenity) ? ($amenity['description'] ?? '') : '';
                                                    @endphp
                                                    <div class="col-md-6 mb-2">
                                                        <small>
                                                            <i class="isax isax-star text-primary"></i> 
                                                            <strong>{{ $amenityName }}</strong>
                                                            @if($amenityDesc)
                                                                <br><span class="text-muted">{{ $amenityDesc }}</span>
                                                            @endif
                                                        </small>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif

                                        <!-- Pricing Details -->
                                        <div class="mb-3 border-top pt-3">
                                            <h6 class="mb-2">Pricing Details</h6>
                                            <div class="bg-light p-3 rounded">
                                                <p class="mb-0">
                                                    <span class="fs-5 text-muted">Total Price per Night</span><br>
                                                    @if(isset($hotel['price_unavailable']) && $hotel['price_unavailable'])
                                                        <span class="fs-4 text-muted">{{ $hotel['price_message'] ?? 'Price on request' }}</span>
                                                    @else
                                                        <span class="fs-3 fw-bold text-primary">{{ $hotel['currency'] ?? 'USD' }} {{ number_format($hotel['price_per_night'] ?? 0, 2) }}</span>
                                                    @endif
                                                </p>
                                            </div>
                                        @if($hotel['policies'] ?? [])
                                            <h6 class="mt-3 mb-2">Policies</h6>
                                            @if($hotel['policies']['cancellation'] ?? false)
                                                <p class="fs-6 mb-2"><strong>Cancellation:</strong> <br><span class="text-muted ps-3">{{ is_array($hotel['policies']['cancellation']) ? json_encode($hotel['policies']['cancellation']) : $hotel['policies']['cancellation'] }}</span></p>
                                            @endif
                                            @if($hotel['policies']['checkincheckout'] ?? false)
                                                <p class="fs-6 mb-2"><strong>Check-in/Out:</strong> <br><span class="text-muted ps-3">{{ is_array($hotel['policies']['checkincheckout']) ? json_encode($hotel['policies']['checkincheckout']) : $hotel['policies']['checkincheckout'] }}</span></p>
                                            @endif
                                        @endif
                                    </div>

                                    <!-- Google Attribution -->
                                    @php
                                        $hasGoogleImage = false;
                                        if (isset($hotel['images']) && is_array($hotel['images'])) {
                                            foreach ($hotel['images'] as $image) {
                                                if (isset($image['source']) && $image['source'] === 'google_places') {
                                                    $hasGoogleImage = true;
                                                    break;
                                                }
                                            }
                                        }
                                    @endphp
                                    @if($hasGoogleImage)
                                    <div class="text-center mt-2">
                                        <small class="text-muted">
                                            <img src="https://maps.gstatic.com/mapfiles/api-3/images/powered-by-google-on-white3_hdpi.png" alt="Powered by Google" style="height: 12px; vertical-align: middle;" class="me-1">
                                            Image data &copy; <a href="https://www.google.com/maps" target="_blank" class="text-muted">Google</a>
                                        </small>
                                    </div>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <a href="{{ url('hotel-details', $hotel['id'] ?? '') }}?{{ http_build_query(request()->only(['destination', 'destination_iata', 'checkin', 'checkout', 'rooms', 'adults', 'children', 'infants', 'min_price', 'max_price'])) }}" class="btn btn-primary">Book Hotel</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        <!-- /Hotel Detail Modals -->

                        <!-- Room Details Modal -->
                        <div class="modal fade" id="room-details" tabindex="-1" aria-labelledby="roomDetailsModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="roomDetailsModalLabel">Hotel Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <!-- Left Column: Image and Hotel Info -->
                                            <div class="col-lg-5 col-md-12 mb-4">
                                                <!-- Hotel Images Carousel -->
                                                <div class="mb-3">
                                                    <div id="room-image-carousel" class="owl-carousel room-image-carousel">
                                                        <!-- Images will be loaded dynamically -->
                                                        <div class="service-img">
                                                            <img src="{{ URL::asset('build/img/hotels/hotel-large-01.jpg') }}" class="img-fluid" alt="Hotel Image" style="height: 200px; width: 100%; object-fit: cover; border-radius: 8px;">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Hotel Info -->
                                                <div class="text-center">
                                                    <h4 id="hotel-name-display" class="mb-2">Hotel Name</h4>
                                                    <div class="d-flex align-items-center justify-content-center mb-2">
                                                        <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-2" id="hotel-rating-display">N/A</span>
                                                        <p class="fs-14 mb-0" id="hotel-reviews-display">(0 Reviews)</p>
                                                    </div>
                                                    <p class="text-primary fs-4 fw-bold" id="hotel-price-display">USD 0 / Night</p>
                                                </div>
                                            </div>

                                            <!-- Right Column: Room Types and Amenities -->
                                            <div class="col-lg-7 col-md-12">
                                                <div class="row g-4">
                                                    <!-- Room Types -->
                                                    <div class="col-lg-7 col-md-12">
                                                        <h6 class="mb-2">Available Room Types</h6>
                                                        <div id="room-types-list" class="row g-2">
                                                            <!-- Room types will be loaded dynamically -->
                                                        </div>
                                                    </div>

                                                    <!-- Categorized Amenities -->
                                                    <div class="col-lg-5 col-md-12">
                                                        <h6 class="mb-2">Facilities & Amenities</h6>
                                                        <div id="amenities-categories">
                                                            <!-- Categorized amenities will be loaded dynamically -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Room Details Modal -->
    <!-- /Page Wrapper -->
    
    <!-- ========================
        End Page Content
    ========================= -->

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ========================================
    // Hotel City Auto-suggest for Grid Page
    // ========================================
    let currentFocus = -1;

    document.getElementById('city-display-grid').addEventListener('input', function(e) {
        const keyword = this.value;
        const suggestionsDiv = document.getElementById('suggestions-grid');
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
                            document.getElementById('city-display-grid').value = `${city.name} (${city.iataCode})`;
                            document.getElementById('city-code-real-grid').value = city.iataCode;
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

    // Handle keyboard navigation for grid page
    document.getElementById('city-display-grid').addEventListener('keydown', function(e) {
        const suggestionsDiv = document.getElementById('suggestions-grid');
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

    // Close dropdown when clicking outside for grid page
    document.addEventListener('click', function(e) {
        const suggestionsDiv = document.getElementById('suggestions-grid');
        const cityDisplay = document.getElementById('city-display-grid');

        if (e.target !== cityDisplay && !suggestionsDiv.contains(e.target)) {
            suggestionsDiv.classList.remove('show');
            suggestionsDiv.innerHTML = '';
            currentFocus = -1;
        }
    });

    // ========================================
    // Form Validation for Hotel Search Grid
    // ========================================
    const hotelForm = document.querySelector('form[action*="hotel-grid"]');
    if (hotelForm) {
        hotelForm.addEventListener('submit', function(e) {
            const cityCode = document.getElementById('city-code-real-grid').value;
            const destination = document.getElementById('city-display-grid').value.trim();
            if (!cityCode || cityCode === 'undefined' || cityCode.length !== 3) {
                if (!destination) {
                    e.preventDefault();
                    alert('Please select a city from the dropdown suggestions.');
                    return false;
                }
            }
        });
    }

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
// --- Hotel Guests Increment/Decrement & Summary Logic ---
$(document).on('click', '.quantity-left-minus', function(e) {
    // Handled by global handler in script.js; no-op here to avoid double-handling
    e.preventDefault();
    return;
});

$(document).on('click', '.quantity-right-plus', function(e) {
    // Handled by global handler in script.js; no-op here to avoid double-handling
    e.preventDefault();
    return;
});

function updateHotelGuestsDisplay() {
    const adults = parseInt($('.hotel-guests-dropdown input[name="adults"]').val()) || 1;
    const children = parseInt($('.hotel-guests-dropdown input[name="children"]').val()) || 0;
    const infants = parseInt($('.hotel-guests-dropdown input[name="infants"]').val()) || 0;
    const rooms = parseInt($('.hotel-guests-dropdown input[name="rooms"]').val()) || 1;
    const totalPersons = adults + children + infants;
    $('.hotel-total-persons').text(totalPersons);
    let summary = '';
    if (adults > 0) summary += adults + (adults === 1 ? ' Adult' : ' Adults');
    if (children > 0) summary += (summary ? ', ' : '') + children + (children === 1 ? ' Child (2-12 Yrs)' : ' Children (2-12 Yrs)');
    if (infants > 0) summary += (summary ? ', ' : '') + infants + (infants === 1 ? ' Infant (0-12 Yrs)' : ' Infants (0-12 Yrs)');
    if (rooms > 0) summary += (summary ? ', ' : '') + rooms + (rooms === 1 ? ' Room' : ' Rooms');
    $('.hotel-guests-summary').text(summary || '1 Adult, 1 Room');
}

$(document).on('input', '.hotel-guests-dropdown input[name="adults"], .hotel-guests-dropdown input[name="children"], .hotel-guests-dropdown input[name="infants"], .hotel-guests-dropdown input[name="rooms"]', function() {
    updateHotelGuestsDisplay();
});
$(document).ready(function() {
    // Initialize hotel guests fields and summary from query params if present
    function getUrlParam(name) {
        const results = new RegExp('[?&]' + name + '=([^&#]*)').exec(window.location.search);
        return results ? decodeURIComponent(results[1].replace(/\+/g, ' ')) : null;
    }

    // Only set values if present in query params
    const adultsQ = getUrlParam('adults');
    const childrenQ = getUrlParam('children');
    const infantsQ = getUrlParam('infants');
    const roomsQ = getUrlParam('rooms');

    if (adultsQ !== null) $('.hotel-guests-dropdown input[name="adults"]').val(adultsQ);
    if (childrenQ !== null) $('.hotel-guests-dropdown input[name="children"]').val(childrenQ);
    if (infantsQ !== null) $('.hotel-guests-dropdown input[name="infants"]').val(infantsQ);
    if (roomsQ !== null) $('.hotel-guests-dropdown input[name="rooms"]').val(roomsQ);

    updateHotelGuestsDisplay();
});

    // --- Apply Button: Persist and Close Dropdown ---
    $(document).on('click', '.hotel-guests-apply', function(e) {
        e.preventDefault();
        updateHotelGuestsDisplay();
        const dropdownToggle = $(this).closest('.dropdown').find('[data-bs-toggle="dropdown"]');
        if (dropdownToggle.length) {
            $(dropdownToggle).dropdown('hide');
        }
    });

// Ensure summary and total persons update live and on apply
function updateHotelGuestsDisplay() {
    const adults = parseInt($('.hotel-guests-dropdown input[name="adults"]').val()) || 1;
    const children = parseInt($('.hotel-guests-dropdown input[name="children"]').val()) || 0;
    const infants = parseInt($('.hotel-guests-dropdown input[name="infants"]').val()) || 0;
    const rooms = parseInt($('.hotel-guests-dropdown input[name="rooms"]').val()) || 1;
    const totalPersons = adults + children + infants;
    $('.hotel-total-persons').text(totalPersons);
    let summary = '';
    if (adults > 0) summary += adults + (adults === 1 ? ' Adult' : ' Adults');
    if (children > 0) summary += (summary ? ', ' : '') + children + (children === 1 ? ' Child (2-12 Yrs)' : ' Children (2-12 Yrs)');
    if (infants > 0) summary += (summary ? ', ' : '') + infants + (infants === 1 ? ' Infant (0-12 Yrs)' : ' Infants (0-12 Yrs)');
    if (rooms > 0) summary += (summary ? ', ' : '') + rooms + (rooms === 1 ? ' Room' : ' Rooms');
    $('.hotel-guests-summary').text(summary || '1 Adult, 1 Room');
}

// Room Details Modal Script (no nested <script> tags)
$(document).ready(function() {
    $('#room-details').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var hotelIndex = parseInt(button.data('hotelIndex')) || 0;
        var hotelName = button.data('hotelName');
        var hotelRating = button.data('hotelRating');
        var hotelReviews = button.data('hotelReviews');
        var currency = button.data('currency') || 'USD';

        // Get room types, amenities, and images from window.hotelModalData
        var roomTypes = [];
        var amenities = [];
        var images = [];
        if (window.hotelModalData && window.hotelModalData[hotelIndex]) {
            roomTypes = window.hotelModalData[hotelIndex].room_types || [];
            amenities = window.hotelModalData[hotelIndex].amenities || [];
            images = window.hotelModalData[hotelIndex].images || [];
        }

        // Debug logging
        console.log('Modal data:', {
            hotelIndex: hotelIndex,
            hotelName: hotelName,
            hotelRating: hotelRating,
            hotelReviews: hotelReviews,
            roomTypes: roomTypes,
            amenities: amenities,
            images: images,
            currency: currency,
            roomTypesLength: roomTypes.length,
            amenitiesLength: amenities.length,
            imagesLength: images.length
        });

        // Update modal title
        $('#roomDetailsModalLabel').text(hotelName + ' - Details');

        // Update hotel info
        $('#hotel-name-display').text(hotelName || 'Hotel Name');
        $('#hotel-rating-display').text(hotelRating || 'N/A');
        $('#hotel-reviews-display').text('(' + (hotelReviews || 0) + ' Reviews)');

        // Calculate price from room types or use hotel price
        var displayPrice = '0';
        if (roomTypes.length > 0 && roomTypes[0]) {
            displayPrice = roomTypes[0].price || roomTypes[0].price_per_night || '0';
        }
        $('#hotel-price-display').text(currency + ' ' + displayPrice + ' / Night');

        // Generate image carousel
        var carouselHtml = '';
        if (images.length > 0) {
            images.forEach(function(image) {
                var imageUrl = image.url || image.large_url || '{{ URL::asset('build/img/hotels/hotel-large-01.jpg') }}';
                var imageAlt = image.caption || 'Hotel Image';
                carouselHtml += '<div class="service-img"><img src="' + imageUrl + '" class="img-fluid" alt="' + imageAlt + '" style="height: 250px; max-width: 100%; object-fit: cover; border-radius: 8px;"></div>';
            });
        } else {
            carouselHtml = '<div class="service-img"><img src="{{ URL::asset('build/img/hotels/hotel-large-01.jpg') }}" class="img-fluid" alt="Hotel Image" style="height: 300px; object-fit: cover;"></div>';
        }
        $('#room-image-carousel').html(carouselHtml);

        // Reinitialize Owl Carousel
        if ($('#room-image-carousel').hasClass('owl-carousel')) {
            $('#room-image-carousel').trigger('destroy.owl.carousel');
        }
        $('#room-image-carousel').owlCarousel({
            loop: images.length > 1,
            margin: 10,
            nav: true,
            dots: false,
            items: 1,
            navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>']
        });

        // Generate room types list
        var roomTypesHtml = '';
        if (roomTypes.length > 0) {
            roomTypes.forEach(function(room) {
                var type = room.type || room.name || 'Standard Room';
                var occupancy = room.occupancy || room.guests || '2 Guests';
                var price = room.price || room.price_per_night || 'N/A';

                // Handle description properly - it might be an object with text/lang
                var description = '';
                if (room.description) {
                    if (typeof room.description === 'string') {
                        description = room.description;
                    } else if (typeof room.description === 'object' && room.description.text) {
                        description = room.description.text;
                    } else if (typeof room.description === 'object') {
                        description = JSON.stringify(room.description);
                    }
                }

                roomTypesHtml += '<div class="col-md-6 mb-3">' +
                    '<div class="border rounded p-3">' +
                        '<h6 class="mb-2">' + type + '</h6>' +
                        '<p class="mb-1"><small><i class="isax isax-profile-2user me-1"></i>' + occupancy + '</small></p>' +
                        '<p class="mb-1"><small><i class="isax isax-dollar-circle me-1"></i>' + currency + ' ' + price + ' / Night</small></p>' +
                        (description ? '<p class="mb-0"><small>' + description.substring(0, 100) + (description.length > 100 ? '...' : '') + '</small></p>' : '') +
                    '</div>' +
                '</div>';
            });
        } else {
            roomTypesHtml = '<div class="col-12"><p class="text-muted">No room types available</p></div>';
        }
        $('#room-types-list').html(roomTypesHtml);

        // Categorize and display amenities
        function categorizeAmenity(amenity) {
            var name = typeof amenity === 'string' ? amenity : (amenity.name || amenity);
            var lowerName = name.toLowerCase();

            // Property Amenities
            var propertyKeywords = ['parking', 'pool', 'gym', 'spa', 'restaurant', 'bar', 'concierge', 'laundry', 'business center', 'meeting room', 'shuttle', 'airport transfer', 'breakfast', 'reception'];
            if (propertyKeywords.some(keyword => lowerName.includes(keyword))) {
                return 'Property Amenities';
            }

            // Room Amenities
            var roomKeywords = ['wifi', 'tv', 'television', 'ac', 'air conditioning', 'safe', 'minibar', 'coffee', 'balcony', 'view', 'bathroom', 'shower', 'jacuzzi', 'kitchen', 'microwave', 'fridge', 'desk', 'wardrobe'];
            if (roomKeywords.some(keyword => lowerName.includes(keyword))) {
                return 'Room Amenities';
            }

            // General Amenities
            return 'General Amenities';
        }

        var categories = {};
        amenities.forEach(function(amenity) {
            var category = categorizeAmenity(amenity);
            if (!categories[category]) {
                categories[category] = [];
            }
            categories[category].push(amenity);
        });

        var amenitiesHtml = '';
        Object.keys(categories).forEach(function(category) {
            amenitiesHtml += '<div class="mb-3">' +
                '<h6 class="text-primary mb-2">' + category + '</h6>' +
                '<div class="row">';
            categories[category].forEach(function(amenity, index) {
                var name = typeof amenity === 'string' ? amenity : (amenity.name || amenity);
                var desc = typeof amenity === 'object' && amenity.description ? '<br><small class="text-muted">' + amenity.description + '</small>' : '';
                amenitiesHtml += '<div class="col-md-6 mb-2">' +
                    '<small><i class="isax isax-tick-circle5 text-success me-2"></i>' + name + desc + '</small>' +
                '</div>';
                if ((index + 1) % 2 === 0) {
                    amenitiesHtml += '</div><div class="row">';
                }
            });
            amenitiesHtml += '</div></div>';
        });

        if (!amenitiesHtml) {
            amenitiesHtml = '<p class="text-muted">No amenities information available</p>';
        }
        $('#amenities-categories').html(amenitiesHtml);
    });
});
});
</script>
@endpush
