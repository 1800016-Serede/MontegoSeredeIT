<?php $page="cruise-grid";?>
@extends('layout.mainlayout')
@section('content')	

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-06 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Cruise</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item">Cruise</li>
                            <li class="breadcrumb-item active" aria-current="page">Cruise Grid</li>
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

            <!-- Cruise Search -->
            <div class="card">
                <div class="card-body">
                    <div class="banner-form">
                        <form class="d-lg-flex">
                            <div class="d-flex  form-info">
                                <div class="form-item dropdown">
                                    <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                        <label class="form-label fs-14 text-default mb-1">City, Property name or Location</label>
                                        <input type="text" class="form-control" value="Newyork">
                                        <p class="fs-12 mb-0">USA</p>
                                    </div>
                                    <div class="dropdown-menu dropdown-md p-0">
                                        <div class="input-search p-3 border-bottom">
                                            <div class="input-group">
                                                <input type="text" class="form-control" placeholder="Search for City, Property name or Location">
                                                <span class="input-group-text px-2 border-start-0"><i class="isax isax-search-normal"></i></span>
                                            </div>
                                        </div>
                                        <ul>
                                            <li class="border-bottom">
                                                <a class="dropdown-item" href="#">
                                                    <h6 class="fs-16 fw-medium">USA</h6>
                                                    <p>2000 Properties</p>
                                                </a>
                                            </li>
                                            <li class="border-bottom">
                                                <a class="dropdown-item" href="#">
                                                    <h6 class="fs-16 fw-medium">Japan</h6>
                                                    <p>3000 Properties</p>
                                                </a>
                                            </li>
                                            <li class="border-bottom">
                                                <a class="dropdown-item" href="#">
                                                    <h6 class="fs-16 fw-medium">Singapore</h6>
                                                    <p>8000 Properties</p>
                                                </a>
                                            </li>
                                            <li class="border-bottom">
                                                <a class="dropdown-item" href="#">
                                                    <h6 class="fs-16 fw-medium">Russia</h6>
                                                    <p>8000 Properties</p>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="#">
                                                    <h6 class="fs-16 fw-medium">Germany</h6>
                                                    <p>2000 Properties</p>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="form-item">
                                    <label class="form-label fs-14 text-default mb-1">Check In</label>
                                    <input type="text" class="form-control datetimepicker" value="21-10-2025">
                                    <p class="fs-12 mb-0">Monday</p>
                                </div>
                                <div class="form-item">
                                    <label class="form-label fs-14 text-default mb-1">Check Out</label>
                                    <input type="text" class="form-control datetimepicker" value="21-10-2025">
                                    <p class="fs-12 mb-0">Monday</p>
                                </div>
                                <div class="form-item dropdown">
                                    <div data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" role="menu">
                                        <label class="form-label fs-14 text-default mb-1">Guests</label>
                                        <h5>4 <span class="fw-normal fs-14">Persons</span></h5>
                                        <p class="fs-12 mb-0">4 Adult, 2 Rooms</p>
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
                                                <div class="col-md-12">
                                                    <div class="mb-3 d-flex align-items-center justify-content-between">
                                                        <label class="form-label text-gray-9 mb-2">Adults</label>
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
                                                <div class="col-md-12">
                                                    <div class="mb-3 d-flex align-items-center justify-content-between">
                                                        <label class="form-label text-gray-9 mb-2">Children <span class="text-default fw-normal">( 2-12 Yrs )</span></label>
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
                                                <div class="col-md-12">
                                                    <div class="mb-3 d-flex align-items-center justify-content-between">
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
                                            <button type="submit" class="btn btn-primary btn-sm">Apply</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary search-btn rounded">Search</button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- /Cruise Search -->

            <!-- Cruise Types -->
            @if(isset($cruiseTypes) && count($cruiseTypes) > 0)
            <div class="mb-2">
                <div class="mb-3">
                    <h5 class="mb-2">Choose type of Cruise you are interested</h5>
                </div>
                <div class="row">
                    @foreach($cruiseTypes as $type)
                    <div class="col-xxl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="d-flex align-items-center hotel-type-item mb-3">
                            <a href="{{ url('cruise-grid?type=' . urlencode($type->name)) }}" class="avatar avatar-lg">
                                <img src="{{ $type->image ? URL::asset('storage/' . $type->image) : URL::asset('build/img/cruise/cruise-0' . (($loop->index % 6) + 1) . '.jpg') }}" class="rounded-circle" alt="{{ $type->name }}">
                            </a>
                            <div class="ms-2">
                                <h6 class="fs-16 fw-medium"><a href="{{ url('cruise-grid?type=' . urlencode($type->name)) }}">{{ $type->name }}</a></h6>
                                <p class="fs-14">{{ $type->cruises_count ?? 0 }} Cruises</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="mb-2">
                <div class="mb-3">
                    <h5 class="mb-2">Popular Cruise Types</h5>
                </div>
                <div class="row">
                    @php
                        $defaultTypes = [
                            ['name' => 'Luxury Cruise', 'image' => 'cruise-04.jpg'],
                            ['name' => 'Adventure Cruise', 'image' => 'cruise-02.jpg'],
                            ['name' => 'River Cruise', 'image' => 'cruise-03.jpg'],
                            ['name' => 'Family Cruise', 'image' => 'cruise-04.jpg'],
                            ['name' => 'Sailing Cruises', 'image' => 'cruise-05.jpg'],
                            ['name' => 'World Cruises', 'image' => 'cruise-06.jpg'],
                        ];
                    @endphp
                    @foreach($defaultTypes as $type)
                    <div class="col-xxl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="d-flex align-items-center hotel-type-item mb-3">
                            <a href="{{ url('cruise-grid?type=' . urlencode($type['name'])) }}" class="avatar avatar-lg">
                                <img src="{{ URL::asset('build/img/cruise/' . $type['image']) }}" class="rounded-circle" alt="{{ $type['name'] }}">
                            </a>
                            <div class="ms-2">
                                <h6 class="fs-16 fw-medium"><a href="{{ url('cruise-grid?type=' . urlencode($type['name'])) }}">{{ $type['name'] }}</a></h6>
                                <p class="fs-14 text-muted">Coming Soon</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            <!-- /Cruise Types -->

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
                                    <label class="form-label fs-16">Search by Cruise Type</label>
                                    <div class="input-icon">
                                        <span class="input-icon-addon">
											<i class="isax isax-search-normal"></i>
										</span>
                                        <input type="text" class="form-control" placeholder="Search by Cruise Type">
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
                                                        Wi-Fi
                                                    </label>
                                                </div>
                                                <div class="form-checkbox form-check form-check-inline d-inline-flex align-items-center mt-2 me-2">
                                                    <input class="form-check-input ms-0 mt-0" name="popular2" type="checkbox" id="popular2">
                                                    <label class="form-check-label ms-2" for="popular2">
                                                        Beverage Packages
                                                    </label>
                                                </div>
                                                <div class="form-checkbox form-check form-check-inline d-inline-flex align-items-center mt-2 me-2">
                                                    <input class="form-check-input ms-0 mt-0" name="popular3" type="checkbox" id="popular3">
                                                    <label class="form-check-label ms-2" for="popular3">
                                                        Adventure
                                                    </label>
                                                </div>
                                                <div class="form-checkbox form-check form-check-inline d-inline-flex align-items-center mt-2 me-2">
                                                    <input class="form-check-input ms-0 mt-0" name="popular4" type="checkbox" id="popular4">
                                                    <label class="form-check-label ms-2" for="popular4">
                                                        Spa & Wellness
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-popular" aria-expanded="true" aria-controls="accordion-popular" role="button">
                                                <i class="isax isax-coin me-2 text-primary"></i>Price Per Night
                                            </div>
                                        </div>
                                        <div id="accordion-popular" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="filter-range">
                                                    <input type="text" id="range_03">
                                                </div>
                                                <div class="filter-range-amount">
                                                    <p class="fs-14">Range : <span class="text-gray-9 fw-medium">$200 - $5695</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-cabin" aria-expanded="true" aria-controls="accordion-cabin" role="button">
                                                <i class="isax isax-airplane4 me-2 text-primary"></i>Cabin Types
                                            </div>
                                        </div>
                                        <div id="accordion-cabin" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="more-content">
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cabin1" type="checkbox" id="cabin1" checked>
                                                        <label class="form-check-label ms-2" for="cabin1">
                                                            Inside
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cabin2" type="checkbox" id="cabin2" checked>
                                                        <label class="form-check-label ms-2" for="cabin2">
                                                            Oceanview
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cabin3" type="checkbox" id="cabin3">
                                                        <label class="form-check-label ms-2" for="cabin3">
                                                            Balcony
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cabin4" type="checkbox" id="cabin4">
                                                        <label class="form-check-label ms-2" for="cabin4">
                                                            Suite
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cabin5" type="checkbox" id="cabin5">
                                                        <label class="form-check-label ms-2" for="cabin5">
                                                            Mini-Suite
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cabin6" type="checkbox" id="cabin6">
                                                        <label class="form-check-label ms-2" for="cabin6">
                                                            Family Cabin
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cabin7" type="checkbox" id="cabin7">
                                                        <label class="form-check-label ms-2" for="cabin7">
                                                            Penthouse Suite
                                                        </label>
                                                    </div>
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
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="amenity1" type="checkbox" id="amenity1" checked>
                                                        <label class="form-check-label ms-2" for="amenity1">
                                                            Free Wifi
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="amenity2" type="checkbox" id="amenity2">
                                                        <label class="form-check-label ms-2" for="amenity2">
                                                            Casinos
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="amenity3" type="checkbox" id="amenity3" checked>
                                                        <label class="form-check-label ms-2" for="amenity3">
                                                            Pool
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="amenity4" type="checkbox" id="amenity4">
                                                        <label class="form-check-label ms-2" for="amenity4">
                                                            Fitness Centers
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="amenity5" type="checkbox" id="amenity5">
                                                        <label class="form-check-label ms-2" for="amenity5">
                                                            Theaters
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="amenity6" type="checkbox" id="amenity6">
                                                        <label class="form-check-label ms-2" for="amenity6">
                                                            Complimentary meals
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="amenity7" type="checkbox" id="amenity7">
                                                        <label class="form-check-label ms-2" for="amenity7">
                                                            Play Areas
                                                        </label>
                                                    </div>
                                                </div>
                                                <a href="#" class="more-view fw-medium fs-14">Show More</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3 pb-2">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-daylist" aria-expanded="true" aria-controls="accordion-daylist" role="button">
                                                <i class="isax isax-timer me-2 text-primary"></i>Days
                                            </div>
                                        </div>
                                        <div id="accordion-daylist" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="">
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="daylist1" type="checkbox" id="daylist1">
                                                        <label class="form-check-label ms-2" for="daylist1">
                                                            1 - 2 days
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="daylist2" type="checkbox" id="daylist2">
                                                        <label class="form-check-label ms-2" for="daylist2">
                                                            3 - 5 days
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="daylist3" type="checkbox" id="daylist3">
                                                        <label class="form-check-label ms-2" for="daylist3">
                                                            6 - 9 days
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="daylist4" type="checkbox" id="daylist4">
                                                        <label class="form-check-label ms-2" for="daylist4">
                                                            10+ days
                                                        </label>
                                                    </div>
                                                </div>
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
                                                    <input class="form-check-input ms-0 mt-0" name="meals4" type="checkbox" id="meals4">
                                                    <label class="form-check-label ms-2" for="meals4">
                                                        Dinner
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-cruise" aria-expanded="true" aria-controls="accordion-cruise" role="button">
                                                <i class="isax isax-home-2 me-2 text-primary"></i>Cruise Types
                                            </div>
                                        </div>
                                        <div id="accordion-cruise" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="more-content">
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cruise1" type="checkbox" id="cruise1" checked>
                                                        <label class="form-check-label ms-2" for="cruise1">
                                                            Luxury Cruise
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cruise2" type="checkbox" id="cruise2" checked>
                                                        <label class="form-check-label ms-2" for="cruise2">
                                                            Adventure Cruise
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cruise3" type="checkbox" id="cruise3">
                                                        <label class="form-check-label ms-2" for="cruise3">
                                                            Expedition Cruise
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cruise4" type="checkbox" id="cruise4" checked>
                                                        <label class="form-check-label ms-2" for="cruise4">
                                                            River Cruise
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cruise5" type="checkbox" id="cruise5">
                                                        <label class="form-check-label ms-2" for="cruise5">
                                                            Family Cruise
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="cruise6" type="checkbox" id="cruise6">
                                                        <label class="form-check-label ms-2" for="cruise6">
                                                            Economic Cruise
                                                        </label>
                                                    </div>
                                                </div>
                                                <a href="#" class="more-view fw-medium fs-14">Show More</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-item border-bottom p-3 pb-2">
                                        <div class="accordion-header">
                                            <div class="accordion-button p-0" data-bs-toggle="collapse" data-bs-target="#accordion-guests" aria-expanded="true" aria-controls="accordion-guests" role="button">
                                                <i class="isax isax-timer me-2 text-primary"></i>Guests
                                            </div>
                                        </div>
                                        <div id="accordion-guests" class="accordion-collapse collapse show">
                                            <div class="accordion-body">
                                                <div class="">
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="guests1" type="checkbox" id="guests1">
                                                        <label class="form-check-label ms-2" for="guests1">
                                                            1 - 5
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="guests2" type="checkbox" id="guests2">
                                                        <label class="form-check-label ms-2" for="guests2">
                                                            5 - 10
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="guests3" type="checkbox" id="guests3">
                                                        <label class="form-check-label ms-2" for="guests3">
                                                            10 - 15
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="guests4" type="checkbox" id="guests4">
                                                        <label class="form-check-label ms-2" for="guests4">
                                                            15 - 20
                                                        </label>
                                                    </div>
                                                    <div class="form-check d-flex align-items-center ps-0 mb-2">
                                                        <input class="form-check-input ms-0 mt-0" name="guests5" type="checkbox" id="guests5">
                                                        <label class="form-check-label ms-2" for="guests5">
                                                            20+
                                                        </label>
                                                    </div>
                                                </div>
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

                <div class="col-xl-9 col-lg-8 theiaStickySidebar">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <h6 class="mb-3">{{ isset($cruises) && $cruises->count() > 0 ? $cruises->total() ?? $cruises->count() : 0 }} Cruises Found on Your Search</h6>
                        <div class="d-flex align-items-center flex-wrap">
                            <div class="list-item d-flex align-items-center mb-3">
                                <a href="{{url('cruise-grid')}}" class="list-icon active me-2"><i class="isax isax-grid-1"></i></a>
                                <a href="{{url('cruise-list')}}" class="list-icon me-2"><i class="isax isax-firstline"></i></a>
                                <a href="{{url('cruise-map')}}" class="list-icon me-2"><i class="isax isax-map-1"></i></a>
                            </div>
                            <div class="dropdown mb-3">
                                <a href="#" class="dropdown-toggle py-2" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="fw-medium text-gray-9">Sort By : </span>Recommended
                                </a>
                                <div class="dropdown-menu dropdown-sm">
                                    <form action="{{url('cruise-grid')}}">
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
                    @guest
                    <div class="bg-info br-10 p-3 pb-2 mb-4">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <p class="fs-14 fw-medium mb-2 d-inline-flex align-items-center"><i class="isax isax-info-circle me-2"></i>Save an average of 15% on thousands of cruises when you're signed in</p>
                            <a href="{{url('login')}}" class="btn btn-white btn-sm mb-2">Sign In</a>
                        </div>
                    </div>
                    @endguest

                    <div class="row justify-content-center">
                        @if(isset($cruises) && $cruises->count() > 0)
                            @foreach($cruises as $cruise)
                            <!-- Cruise Grid -->
                            <div class="col-xl-4 col-md-6 d-flex">
                                <div class="place-item mb-4 flex-fill">
                                    <div class="place-img">
                                        <a href="{{ url('cruise-details/' . $cruise->id) }}">
                                            <img src="{{ $cruise->image ? URL::asset('storage/' . $cruise->image) : URL::asset('build/img/cruise/cruise-05.jpg') }}" class="img-fluid" alt="{{ $cruise->name }}">
                                        </a>
                                        <div class="fav-item">
                                            <a href="#" class="fav-icon">
                                                <i class="isax isax-heart5"></i>
                                            </a>
                                            @if($cruise->is_featured ?? false)
                                            <span class="badge bg-info d-inline-flex align-items-center"><i class="isax isax-ranking me-1"></i>Featured</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="place-content">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-primary">{{ $cruise->cruise_line ?? 'Cruise Line' }}</span>
                                            <div class="d-flex align-items-center">
                                                <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-2">{{ number_format($cruise->rating ?? 4.5, 1) }}</span>
                                                <p class="fs-14 text-truncate">({{ $cruise->reviews_count ?? 0 }})</p>
                                            </div>
                                        </div>
                                        <h5 class="mb-1 text-truncate"><a href="{{ url('cruise-details/' . $cruise->id) }}">{{ $cruise->name ?? $cruise->ship_name }}</a></h5>
                                        <p class="d-flex align-items-center mb-3"><i class="isax isax-location5 me-2"></i>{{ $cruise->departure_port }} → {{ $cruise->destination_port }}</p>
                                        <div class="curise-details d-flex justify-content-between align-items-center mb-3">
                                            <div>
                                                <p class="mb-1"><i class="isax isax-calendar-2 text-gray-6 me-1"></i>Duration : <span class="text-dark fw-medium">{{ $cruise->duration_days }} days</span></p>
                                                <p><i class="isax isax-user me-1"></i>Cabins : <span class="text-dark fw-medium">{{ $cruise->available_cabins }} available</span></p>
                                            </div>
                                            <div>
                                                <p class="mb-1"><i class="isax isax-ship me-1"></i>Ship : <span class="text-dark fw-medium">{{ Str::limit($cruise->ship_name, 10) }}</span></p>
                                                <p><i class="isax isax-calendar me-1"></i>Departs : <span class="text-dark fw-medium">{{ \Carbon\Carbon::parse($cruise->departure_date)->format('M d') }}</span></p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                            <span class="badge bg-light text-dark">{{ $cruise->cabin_type ?? 'Standard' }}</span>
                                            <h5 class="text-primary text-nowrap me-2">${{ number_format($cruise->price, 0) }} <span class="fs-14 fw-normal text-default">/ person</span></h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Cruise Grid -->
                            @endforeach
                        @else
                            <!-- Coming Soon Section -->
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <div class="coming-soon-content">
                                        <div class="mb-4">
                                            <i class="fa-solid fa-ship fa-5x text-primary opacity-50"></i>
                                        </div>
                                        <h2 class="mb-3">Cruise Bookings Coming Soon!</h2>
                                        <p class="text-muted fs-16 mb-4 mx-auto" style="max-width: 600px;">
                                            We're working hard to bring you the best cruise deals and experiences. 
                                            Our team is integrating with top cruise lines to offer you amazing voyages around the world.
                                        </p>
                                        <div class="row justify-content-center mb-4">
                                            <div class="col-md-8">
                                                <div class="card bg-light border-0">
                                                    <div class="card-body">
                                                        <h5 class="mb-3"><i class="isax isax-notification me-2"></i>Get Notified When We Launch</h5>
                                                        <form id="cruise-notify-form" class="d-flex gap-2 flex-wrap justify-content-center">
                                                            @csrf
                                                            <input type="hidden" name="source" value="cruise_coming_soon">
                                                            <input type="hidden" name="interest" value="cruises">
                                                            <input type="email" name="email" class="form-control" placeholder="Enter your email" style="max-width: 300px;" required>
                                                            <button type="submit" class="btn btn-primary" id="cruise-notify-btn">
                                                                <span class="btn-text">Notify Me</span>
                                                                <span class="btn-loading d-none"><i class="fa-solid fa-spinner fa-spin me-1"></i>Subscribing...</span>
                                                            </button>
                                                        </form>
                                                        <div id="cruise-notify-message" class="mt-3 d-none"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const form = document.getElementById('cruise-notify-form');
                                            const btn = document.getElementById('cruise-notify-btn');
                                            const msgDiv = document.getElementById('cruise-notify-message');
                                            
                                            if (form) {
                                                form.addEventListener('submit', function(e) {
                                                    e.preventDefault();
                                                    
                                                    const formData = new FormData(form);
                                                    const email = form.querySelector('input[name="email"]').value;
                                                    
                                                    // Show loading state
                                                    btn.querySelector('.btn-text').classList.add('d-none');
                                                    btn.querySelector('.btn-loading').classList.remove('d-none');
                                                    btn.disabled = true;
                                                    msgDiv.classList.add('d-none');
                                                    
                                                    fetch('{{ route("newsletter.subscribe") }}', {
                                                        method: 'POST',
                                                        headers: {
                                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                            'Accept': 'application/json',
                                                            'Content-Type': 'application/json'
                                                        },
                                                        body: JSON.stringify({
                                                            email: email,
                                                            source: 'cruise_coming_soon',
                                                            interest: 'cruises'
                                                        })
                                                    })
                                                    .then(response => response.json())
                                                    .then(data => {
                                                        msgDiv.classList.remove('d-none');
                                                        if (data.success) {
                                                            msgDiv.innerHTML = '<div class="alert alert-success mb-0"><i class="fa-solid fa-check-circle me-2"></i>' + data.message + '</div>';
                                                            form.querySelector('input[name="email"]').value = '';
                                                        } else {
                                                            msgDiv.innerHTML = '<div class="alert alert-danger mb-0"><i class="fa-solid fa-exclamation-circle me-2"></i>' + (data.message || 'Something went wrong. Please try again.') + '</div>';
                                                        }
                                                    })
                                                    .catch(error => {
                                                        msgDiv.classList.remove('d-none');
                                                        msgDiv.innerHTML = '<div class="alert alert-danger mb-0"><i class="fa-solid fa-exclamation-circle me-2"></i>Something went wrong. Please try again.</div>';
                                                    })
                                                    .finally(() => {
                                                        btn.querySelector('.btn-text').classList.remove('d-none');
                                                        btn.querySelector('.btn-loading').classList.add('d-none');
                                                        btn.disabled = false;
                                                    });
                                                });
                                            }
                                        });
                                        </script>
                                        <div class="d-flex flex-wrap justify-content-center gap-4 mt-4">
                                            <div class="text-center">
                                                <i class="fa-solid fa-anchor fa-2x text-info mb-2"></i>
                                                <p class="mb-0 fw-medium">Caribbean Cruises</p>
                                            </div>
                                            <div class="text-center">
                                                <i class="fa-solid fa-mountain-sun fa-2x text-success mb-2"></i>
                                                <p class="mb-0 fw-medium">Alaska Adventures</p>
                                            </div>
                                            <div class="text-center">
                                                <i class="fa-solid fa-sun fa-2x text-warning mb-2"></i>
                                                <p class="mb-0 fw-medium">Mediterranean</p>
                                            </div>
                                            <div class="text-center">
                                                <i class="fa-solid fa-water fa-2x text-primary mb-2"></i>
                                                <p class="mb-0 fw-medium">River Cruises</p>
                                            </div>
                                        </div>
                                        <div class="mt-5">
                                            <p class="text-muted mb-2">In the meantime, explore our other offerings:</p>
                                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                                <a href="{{ url('flight-grid') }}" class="btn btn-outline-primary"><i class="fa-solid fa-plane me-2"></i>Flights</a>
                                                <a href="{{ url('hotel-grid') }}" class="btn btn-outline-primary"><i class="fa-solid fa-hotel me-2"></i>Hotels</a>
                                                <a href="{{ url('tour-grid') }}" class="btn btn-outline-primary"><i class="fa-solid fa-umbrella-beach me-2"></i>Tours</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Coming Soon Section -->
                        @endif

                    </div>

                    <!-- Pagination -->
                    @if(isset($cruises) && $cruises->count() > 0 && method_exists($cruises, 'hasPages') && $cruises->hasPages())
                    <nav class="pagination-nav">
                        {{ $cruises->links() }}
                    </nav>
                    @endif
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