<?php $page="flight-booking";?>
@extends('layout.mainlayout')
@section('content')	

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-05 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Flight Booking</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Flight Booking</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Address Toggle Functions - must be defined before the onclick handlers -->
    <script>
    function toggleManualAddress() {
        console.log('toggleManualAddress called');
        var fields = document.getElementById('manual-address-fields');
        var link = document.getElementById('toggle-manual-address');
        if (fields) {
            fields.style.cssText = 'display: flex !important;';
            fields.classList.remove('manual-address-hidden');
            fields.classList.add('keep-open');
            console.log('Fields displayed');
        }
        if (link) {
            link.innerHTML = '<i class="isax isax-tick-circle me-1"></i>Manual entry enabled';
            link.style.color = '#198754';
        }
    }

    function hideManualAddress() {
        console.log('hideManualAddress called');
        var fields = document.getElementById('manual-address-fields');
        var link = document.getElementById('toggle-manual-address');
        if (fields) {
            fields.style.cssText = 'display: none !important;';
            fields.classList.add('manual-address-hidden');
            fields.classList.remove('keep-open');
            console.log('Fields hidden');
        }
        if (link) {
            link.innerHTML = '<i class="isax isax-edit-2 me-1"></i>Enter address manually';
            link.style.color = '';
        }
    }
    </script>

    <!-- Page Wrapper -->
    <div class="content content-two">
        <div class="container">
            <!-- Cart -->
            <form action="{{ route('flight-booking-confirmation') }}" method="POST" id="booking-form">
                @csrf
                <div class="row">
                    <div class="col-lg-8">
                    <div class="card checkout-card">
                        <div class="card-header">
                            <h5>Secure Checkout</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $selectedSeats = session('selected_seats', []);
                                $hasSeats = false;
                                $outboundSeatsCount = 0;
                                $returnSeatsCount = 0;
                                
                                if (!empty($selectedSeats)) {
                                    if (isset($selectedSeats['outbound']) || isset($selectedSeats['return'])) {
                                        // Round trip structure
                                        $outboundSeatsCount = count($selectedSeats['outbound'] ?? []);
                                        $returnSeatsCount = count($selectedSeats['return'] ?? []);
                                        $hasSeats = ($outboundSeatsCount + $returnSeatsCount) > 0;
                                    } else {
                                        // Flat array for one-way
                                        $hasSeats = count($selectedSeats) > 0;
                                    }
                                }
                            @endphp
                            
                            @if($hasSeats)
                            <!-- Selected Seats Info -->
                            <div class="alert alert-success mb-4" role="alert">
                                <div class="d-flex align-items-start">
                                    <i class="isax isax-check-circle text-success me-2 mt-1"></i>
                                    <div>
                                        <h6 class="mb-1">Seats Selected</h6>
                                        @if($outboundSeatsCount > 0 || $returnSeatsCount > 0)
                                            @if($outboundSeatsCount > 0)
                                                <p class="mb-1"><strong>Outbound:</strong> {{ $outboundSeatsCount }} {{ $outboundSeatsCount == 1 ? 'seat' : 'seats' }}</p>
                                            @endif
                                            @if($returnSeatsCount > 0)
                                                <p class="mb-1"><strong>Return:</strong> {{ $returnSeatsCount }} {{ $returnSeatsCount == 1 ? 'seat' : 'seats' }}</p>
                                            @endif
                                        @else
                                            <p class="mb-2">You have successfully selected {{ count($selectedSeats) }} {{ count($selectedSeats) == 1 ? 'seat' : 'seats' }} for this flight.</p>
                                        @endif
                                        <small class="text-muted">Your seat selection will be confirmed during booking.</small>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div>
                                <div class="checkout-title">
                                    <h6 class="mb-2">Contact Info</h6>
                                </div>
                                <div class="checkout-details pb-2 border-bottom mb-4">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" name="email">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Phone</label>
                                                <input type="text" class="form-control" name="phone">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Address Autocomplete Section -->
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <div class="address-autocomplete-wrapper">
                                                <div class="mb-3">
                                                    <div class="position-relative">
                                                        <input type="text" 
                                                               class="form-control form-control-lg" 
                                                               id="address-autocomplete" 
                                                               placeholder="Start typing your address"
                                                               autocomplete="off">
                                                        <i class="isax isax-location position-absolute" style="right: 15px; top: 50%; transform: translateY(-50%); color: #6c757d;"></i>
                                                    </div>
                                                    <div id="address-suggestions" class="address-suggestions-dropdown"></div>
                                                </div>
                                                <a href="javascript:void(0)" id="toggle-manual-address" class="text-primary text-decoration-underline d-inline-block mb-3" onclick="toggleManualAddress(); return false;">
                                                    <i class="isax isax-edit-2 me-1"></i>Enter address manually
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Manual Address Fields (Hidden by default) -->
                                    <div id="manual-address-fields" class="row manual-address-hidden" style="display:none;">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Country</label>
                                                <select class="form-select" name="country" id="address-country">
                                                    <option value="">Select Country</option>
                                                    @foreach($countries as $country)
                                                        <option value="{{ $country->id }}" data-code="{{ $country->code ?? '' }}">{{ $country->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Zip/Postal Code</label>
                                                <input type="text" class="form-control" name="zip_code" id="address-zip">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label class="form-label">Address Line 1</label>
                                                <input type="text" class="form-control" name="address_line_1" id="address-line1">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label class="form-label">Address Line 2 <small class="text-muted">(Optional)</small></label>
                                                <input type="text" class="form-control" name="address_line_2" id="address-line2">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">City</label>
                                                <input type="text" class="form-control" name="city" id="address-city">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">State/Region</label>
                                                <input type="text" class="form-control" name="state" id="address-state">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3 d-flex align-items-end h-100">
                                                <a href="javascript:void(0)" id="hide-manual-address" class="text-muted text-decoration-underline mb-2" onclick="hideManualAddress(); return false;">
                                                    <i class="isax isax-arrow-up-2 me-1"></i>Hide manual entry
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <p class="text-muted small mb-0">
                                        <i class="isax isax-info-circle me-1"></i>
                                        By providing your phone number, you agree to receive flight updates and SMS notifications.
                                    </p>
                                </div>
                            </div>
                            <div>
                                <div class="checkout-title">
                                    <h6 class="mb-2">Traveler info</h6>
                                </div>
                                <div class="checkout-details">
                                    <div class="row">
                                        @php
                                            $searchParams = session('flight_search_params', []);
                                            $adults = (int)($searchParams['adults'] ?? 1);
                                            $children = (int)($searchParams['children'] ?? 0);
                                            $infants = (int)($searchParams['infants'] ?? 0);
                                            $totalPassengers = max(1, $adults + $children + $infants);
                                        @endphp

                                        @for($p = 0; $p < $totalPassengers; $p++)
                                        @php
                                            if ($p < $adults) {
                                                $ptype = 'adult';
                                                $pdefaultAge = 30;
                                            } elseif ($p < $adults + $children) {
                                                $ptype = 'child';
                                                $pdefaultAge = 10;
                                            } else {
                                                $ptype = 'infant';
                                                $pdefaultAge = 1;
                                            }
                                            $pSelectedAge = old("passengers.{$p}.age", $pdefaultAge);
                                        @endphp

                                        <div class="col-12 passenger-block mb-3 border rounded p-3">
                                            <h6 class="mb-2">Passenger {{ $p + 1 }} <small class="text-muted">({{ ucfirst($ptype) }})</small></h6>
                                            <div class="row g-2 align-items-center">
                                                <div class="col-md-4">
                                                    <label class="form-label">First Name</label>
                                                    <input type="text" class="form-control" name="passengers[{{ $p }}][first_name]" value="{{ old("passengers.{$p}.first_name") }}">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Last Name</label>
                                                    <input type="text" class="form-control" name="passengers[{{ $p }}][last_name]" value="{{ old("passengers.{$p}.last_name") }}">
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Age</label>
                                                    <select class="form-select age-select" name="passengers[{{ $p }}][age]" data-index="{{ $p }}">
                                                        <option value="">Select</option>
                                                        @for($i = 0; $i <= 100; $i++)
                                                        <option value="{{ $i }}" @if($i == $pSelectedAge) selected @endif>{{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Type</label>
                                                    <input type="text" readonly class="form-control" value="{{ ucfirst($ptype) }}">
                                                    <input type="hidden" name="passengers[{{ $p }}][passenger_type]" class="passenger-type-input" value="{{ old("passengers.{$p}.passenger_type", $ptype) }}">
                                                </div>
                                                <div class="col-12 mt-2">
                                                    <div class="row g-2">
                                                        <div class="col-md-3">
                                                            <label class="form-label">Date of Birth</label>
                                                            <input type="date" class="form-control" name="passengers[{{ $p }}][date_of_birth]" value="{{ old("passengers.{$p}.date_of_birth") }}">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <label class="form-label">Gender</label>
                                                            <select class="form-select" name="passengers[{{ $p }}][gender]">
                                                                <option value="">Select</option>
                                                                <option value="male" @if(old("passengers.{$p}.gender")=='male') selected @endif>Male</option>
                                                                <option value="female" @if(old("passengers.{$p}.gender")=='female') selected @endif>Female</option>
                                                                <option value="other" @if(old("passengers.{$p}.gender")=='other') selected @endif>Other</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Nationality</label>
                                                            <select class="form-select" name="passengers[{{ $p }}][nationality]">
                                                                <option value="">Select</option>
                                                                @foreach($countries as $c)
                                                                <option value="{{ $c->id }}" @if(old("passengers.{$p}.nationality") == $c->id) selected @endif>{{ $c->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Passport Number</label>
                                                            <input type="text" class="form-control" name="passengers[{{ $p }}][passport_number]" value="{{ old("passengers.{$p}.passport_number") }}">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Passport Country</label>
                                                            <select class="form-select" name="passengers[{{ $p }}][passport_country]">
                                                                <option value="">Select</option>
                                                                @foreach($countries as $c)
                                                                <option value="{{ $c->id }}" @if(old("passengers.{$p}.passport_country") == $c->id) selected @endif>{{ $c->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Passport Expiry</label>
                                                            <input type="date" class="form-control" name="passengers[{{ $p }}][passport_expiry]" value="{{ old("passengers.{$p}.passport_expiry") }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endfor

                                        <div class="col-lg-12">
                                            <div class="mb-0">
                                                <label class="form-label">Additional Info <small class="text-muted">(Optional)</small></label>
                                                <textarea class="form-control" rows="3" name="additional_info" placeholder="Any special requests or notes for your booking..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card coupoun">
                        <div class="card-header">
                            <h5>Coupon</h5>
                        </div>
                        <div class="card-body">
                            <div>
                                <div class="d-flex align-items-center mb-3">
                                    <input type="text" class="form-control me-2" placeholder="Coupon Code" name="coupon_code">
                                    <button type="button" class="btn btn-primary flex-shrink-0 apply-coupon">Apply Coupon</button>
                                </div>
                                <div class="coupon-messages" style="display: none;">
                                    <div class="coupon-success alert alert-success mb-3" style="display: none;">
                                        <p class="text-center mb-0">Coupon Code <span class="coupon-code-text"></span> has been applied successfully <a href="#" class="ms-2 text-primary text-decoration-underline remove-coupon">Remove</a></p>
                                    </div>
                                    <div class="coupon-error alert alert-danger mb-3" style="display: none;">
                                        <p class="text-center mb-0">Invalid coupon code <a href="#" class="ms-2 text-primary text-decoration-underline close-error">Close</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card payment-details">
                        <div class="card-header">
                            <h5>Payment Details</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $bookingRef = 'FB-' . strtoupper(uniqid());
                                // Use $total passed from controller (already includes subtotal + tax + fees - discount)
                                $totalAmount = $total ?? ($subtotal + $taxAmount + $fees - $discountAmount);
                                $currencySymbol = '$';
                                $currencyCode = 'USD';
                                // Get KES exchange rate for M-Pesa
                                $exchangeRateService = new \App\Services\ExchangeRateService();
                                $kesRate = $exchangeRateService->getKesRate($currencyCode);
                                $kesAmount = round($totalAmount * $kesRate);
                            @endphp
                            <input type="hidden" name="booking_reference" value="{{ $bookingRef }}">
                            
                            @include('partials.payment-methods', [
                                'bookingRef' => $bookingRef,
                                'totalAmount' => $totalAmount,
                                'currencySymbol' => $currencySymbol,
                                'currencyCode' => $currencyCode,
                                'kesRate' => $kesRate,
                            ])

                            <button type="submit" id="pay-now-button" class="btn btn-primary btn-lg w-100">
                                <i class="isax isax-card me-2"></i>Confirm & Pay {{ $currencySymbol }}{{ number_format($totalAmount, 2) }}
                            </button>
                        </div>
                    </div>
                </div>

                

                <!-- Review Order Details -->
                <div class="col-lg-4 theiaStickySidebar">
                    <div class="card order-details">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between header-content">
                                <h5>Review Order Details</h5>
                                <a href="{{ route('flight-details', ['provider' => $provider, 'flightId' => $flight['id']]) }}" class="rounded-circle p-2 btn btn-light d-flex align-items-center justify-content-center"><span class="fs-16 d-flex align-items-center justify-content-center"><i class="isax isax-edit-2"></i></span></a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="pb-3 border-bottom">
                                <!-- Tours Advertisement Banner -->
                                <div class="mb-3 tour-promo-banner position-relative overflow-hidden rounded-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <a href="{{ url('tour-list') }}" class="d-block text-decoration-none">
                                        <div class="p-3 text-white">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="isax isax-map text-warning me-2" style="font-size: 1.5rem;"></i>
                                                <span class="badge bg-warning text-dark small">EXPLORE</span>
                                            </div>
                                            <h6 class="text-white mb-1 fw-bold">Discover Amazing Tours</h6>
                                            <p class="mb-2 small opacity-75">Book unforgettable experiences at your destination</p>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span class="small"><i class="isax isax-discount-shape me-1"></i>Save up to 20%</span>
                                                <span class="btn btn-sm btn-light px-3">View Tours <i class="isax isax-arrow-right-3 ms-1"></i></span>
                                            </div>
                                        </div>
                                        <div class="position-absolute" style="right: -20px; bottom: -20px; opacity: 0.1;">
                                            <i class="isax isax-airplane" style="font-size: 8rem;"></i>
                                        </div>
                                    </a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="mb-2">{{ $flight['aircraft_type'] }} - {{ ucwords(str_replace('_', ' ', $flight['cabin_class'] ?? 'economy')) }}</h6>
                                        <p class="fs-14 "><span class="badge badge-warning text-gray-9 fs-13 fw-medium me-2">{{ $flight['rating'] }}</span>(400 Reviews)</p>
                                    </div>
                                    <h6 class="fs-14 fw-normal text-gray-9">${{ $flight['price'] }}</h6>
                                </div>
                            </div>
                            <div class="mt-3 pb-3 border-bottom">
                                <h6 class="text-primary mb-3">Order Info</h6>
                                
                                @if(!empty($isRoundTrip) && !empty($outboundFlight) && !empty($returnFlight))
                                    <!-- Round Trip: Show Both Flights -->
                                    <div class="mb-3">
                                        <span class="badge bg-primary mb-2">Outbound Flight</span>
                                        <div class="d-flex align-items-center details-info">
                                            <h6 class="fs-16">Departure</h6>
                                            <p class="fs-16">{{ $outboundFlight['origin_code'] }} - {{ $outboundFlight['departure_time'] ? date('d M Y', strtotime($outboundFlight['departure_time'])) . ' at ' . date('H:i', strtotime($outboundFlight['departure_time'])) : 'N/A' }}</p>
                                        </div>
                                        <div class="d-flex align-items-center details-info">
                                            <h6 class="fs-16">Arrival</h6>
                                            <p class="fs-16">{{ $outboundFlight['destination_code'] }} - {{ $outboundFlight['arrival_time'] ? date('d M Y', strtotime($outboundFlight['arrival_time'])) . ' at ' . date('H:i', strtotime($outboundFlight['arrival_time'])) : 'N/A' }}</p>
                                        </div>
                                        <div class="d-flex align-items-center details-info">
                                            <h6 class="fs-16">Duration</h6>
                                            <p class="fs-16">{{ $outboundFlight['duration'] ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <span class="badge bg-success mb-2">Return Flight</span>
                                        <div class="d-flex align-items-center details-info">
                                            <h6 class="fs-16">Departure</h6>
                                            <p class="fs-16">{{ $returnFlight['origin_code'] }} - {{ $returnFlight['departure_time'] ? date('d M Y', strtotime($returnFlight['departure_time'])) . ' at ' . date('H:i', strtotime($returnFlight['departure_time'])) : 'N/A' }}</p>
                                        </div>
                                        <div class="d-flex align-items-center details-info">
                                            <h6 class="fs-16">Arrival</h6>
                                            <p class="fs-16">{{ $returnFlight['destination_code'] }} - {{ $returnFlight['arrival_time'] ? date('d M Y', strtotime($returnFlight['arrival_time'])) . ' at ' . date('H:i', strtotime($returnFlight['arrival_time'])) : 'N/A' }}</p>
                                        </div>
                                        <div class="d-flex align-items-center details-info">
                                            <h6 class="fs-16">Duration</h6>
                                            <p class="fs-16">{{ $returnFlight['duration'] ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                @else
                                    <!-- One-Way: Show Single Flight -->
                                    <div class="d-flex align-items-center details-info">
                                        <h6 class="fs-16">Departure</h6>
                                        <p class="fs-16">{{ $flight['origin_code'] }} - {{ $flight['departure_time'] ? date('d M Y', strtotime($flight['departure_time'])) . ' at ' . date('H:i', strtotime($flight['departure_time'])) : 'N/A' }}</p>
                                    </div>
                                    <div class="d-flex align-items-center details-info">
                                        <h6 class="fs-16">Arrival</h6>
                                        <p class="fs-16">{{ $flight['destination_code'] }} - {{ $flight['arrival_time'] ? date('d M Y', strtotime($flight['arrival_time'])) . ' at ' . date('H:i', strtotime($flight['arrival_time'])) : 'N/A' }}</p>
                                    </div>
                                    <div class="d-flex align-items-center  details-info">
                                        <h6 class="fs-16">Travel Time</h6>
                                        <p class="fs-16">{{ $flight['duration'] ?? 'N/A' }}</p>
                                    </div>
                                @endif
                                
                                <div class="d-flex align-items-center  details-info">
                                    <h6 class="fs-16">Adults</h6>
                                    <p class="fs-16">{{ session('flight_search_params')['adults'] ?? 1 }}</p>
                                </div>
                                <div class="d-flex align-items-center  details-info">
                                    <h6 class="fs-16">Children</h6>
                                    <p class="fs-16">{{ session('flight_search_params')['children'] ?? 0 }}</p>
                                </div>
                                <div class="d-flex align-items-center details-info">
                                    <h6 class="fs-16">No of Seats</h6>
                                    <p class="fs-16">{{ (session('flight_search_params')['adults'] ?? 1) + (session('flight_search_params')['children'] ?? 0) }}</p>
                                </div>
                                <div class="d-flex align-items-center details-info">
                                    <h6 class="fs-16">Preferred Class</h6>
                                    <p class="fs-16">{{ ucwords(str_replace('_', ' ', session('flight_search_params')['cabin_class'] ?? 'economy')) }}</p>
                                </div>
                                @if(!empty($isRoundTrip))
                                <div class="d-flex align-items-center details-info">
                                    <h6 class="fs-16">Trip Type</h6>
                                    <p class="fs-16"><span class="badge bg-info">Round Trip</span></p>
                                </div>
                                @endif
                            </div>
                            <div class="mt-3 border-bottom">
                                <h6 class="text-primary mb-3">Payment Info</h6>
                                @if(!empty($isRoundTrip) && !empty($outboundFlight) && !empty($returnFlight))
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <h6 class="fs-16">Outbound Flight <small class="text-muted">(x{{ $passengersCount }})</small></h6>
                                        <p class="fs-16">${{ number_format(($outboundFlight['raw_price'] ?? 0) * $passengersCount, 2) }}</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <h6 class="fs-16">Return Flight <small class="text-muted">(x{{ $passengersCount }})</small></h6>
                                        <p class="fs-16">${{ number_format(($returnFlight['raw_price'] ?? 0) * $passengersCount, 2) }}</p>
                                    </div>
                                @else
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <h6 class="fs-16">Sub Total</h6>
                                        <p class="fs-16">${{ number_format($subtotal, 2) }}</p>
                                    </div>
                                @endif
                                @if($taxRate > 0)
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="fs-16">Tax <span class="text-gray-6"> ({{ $taxRate }}%)</span></h6>
                                    <p class="fs-16">${{ number_format($taxAmount, 2) }}</p>
                                </div>
                                @endif
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="fs-16">Service Fee</h6>
                                    <p class="fs-16">${{ number_format($fees, 2) }}</p>
                                </div>
                                @if(($seatFee ?? 0) > 0)
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="fs-16">Seat Selection</h6>
                                    <p class="fs-16">${{ number_format($seatFee, 2) }}</p>
                                </div>
                                @endif
                                @if($hasDiscount && $discountAmount > 0)
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="fs-16">Discount <span class="text-gray-6"> ({{ $discountRate }}%)</span></h6>
                                    <p class="fs-16">-${{ number_format($discountAmount, 2) }}</p>
                                </div>
                                @endif
                            </div>
                            <div class="mt-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h6>Amount to Pay</h6>
                                    <h6 class="text-primary">${{ number_format($total ?? ($subtotal + $taxAmount + $fees - $discountAmount), 2) }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Review Order Details -->

                </div>

                <!-- / Cart -->
            </form>

            <!-- M-Pesa Wait Modal (moved outside columns to avoid layout issues) -->
            <div class="modal fade" id="mpesa-wait-modal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body text-center p-4">
                            <div class="spinner-border text-primary mb-3" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <h5 id="mpesa-wait-title">Waiting for M-Pesa payment confirmation</h5>
                            <p id="mpesa-wait-msg" class="text-muted">An STK Push has been sent to your phone. Please complete the prompt on your device.</p>
                            <div class="mt-3">
                                <button type="button" class="btn btn-secondary" id="mpesa-wait-cancel">Cancel</button>
                            </div>
                        </div>
                    </div>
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
<!-- Define Google Places callback BEFORE loading the API -->
<script>
// Address Autocomplete functionality - must be global for Google callback
let autocompleteService = null;
let placesService = null;
let sessionToken = null;

function initAddressAutocomplete() {
    if (typeof google === 'undefined' || !google.maps || !google.maps.places) {
        console.warn('Google Places API not loaded, using fallback');
        initFallbackAutocomplete();
        return;
    }

    autocompleteService = new google.maps.places.AutocompleteService();
    placesService = new google.maps.places.PlacesService(document.createElement('div'));
    sessionToken = new google.maps.places.AutocompleteSessionToken();

    const input = document.getElementById('address-autocomplete');
    const suggestionsContainer = document.getElementById('address-suggestions');
    
    if (!input || !suggestionsContainer) {
        console.warn('Address autocomplete elements not found');
        return;
    }
    
    let debounceTimer = null;
    let selectedIndex = -1;

    input.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const query = this.value.trim();

        if (query.length < 3) {
            suggestionsContainer.classList.remove('show');
            suggestionsContainer.innerHTML = '';
            return;
        }

        debounceTimer = setTimeout(() => {
            fetchAddressSuggestions(query, suggestionsContainer);
        }, 300);
    });

    // Keyboard navigation
    input.addEventListener('keydown', function(e) {
        const items = suggestionsContainer.querySelectorAll('.address-suggestion-item');
        
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            selectedIndex = Math.min(selectedIndex + 1, items.length - 1);
            updateSelection(items, selectedIndex);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            selectedIndex = Math.max(selectedIndex - 1, 0);
            updateSelection(items, selectedIndex);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (selectedIndex >= 0 && items[selectedIndex]) {
                items[selectedIndex].click();
            }
        } else if (e.key === 'Escape') {
            suggestionsContainer.classList.remove('show');
            selectedIndex = -1;
        }
    });

    // Close on outside click
    document.addEventListener('click', function(e) {
        if (!input.contains(e.target) && !suggestionsContainer.contains(e.target)) {
            suggestionsContainer.classList.remove('show');
            selectedIndex = -1;
        }
    });
    
    console.log('Google Places Address Autocomplete initialized');
}

function updateSelection(items, index) {
    items.forEach((item, i) => {
        item.classList.toggle('active', i === index);
    });
    if (items[index]) {
        items[index].scrollIntoView({ block: 'nearest' });
    }
}

function fetchAddressSuggestions(query, container) {
    const request = {
        input: query,
        types: ['address'],
        sessionToken: sessionToken
    };

    autocompleteService.getPlacePredictions(request, (predictions, status) => {
        if (status !== google.maps.places.PlacesServiceStatus.OK || !predictions) {
            container.classList.remove('show');
            return;
        }

        renderSuggestions(predictions, container);
    });
}

function renderSuggestions(predictions, container) {
    container.innerHTML = predictions.map((prediction, index) => {
        const mainText = prediction.structured_formatting.main_text;
        const secondaryText = prediction.structured_formatting.secondary_text || '';
        
        return `
            <div class="address-suggestion-item" data-place-id="${prediction.place_id}" data-index="${index}">
                <i class="isax isax-location"></i>
                <div>
                    <div class="address-suggestion-main">${mainText}</div>
                    <div class="address-suggestion-secondary">${secondaryText}</div>
                </div>
            </div>
        `;
    }).join('');

    // Add Google attribution
    container.innerHTML += `
        <div class="powered-by-google">
            <img src="https://maps.gstatic.com/mapfiles/api-3/images/powered-by-google-on-white3.png" alt="Powered by Google">
        </div>
    `;

    container.classList.add('show');

    // Add click handlers
    container.querySelectorAll('.address-suggestion-item').forEach(item => {
        item.addEventListener('click', function() {
            const placeId = this.dataset.placeId;
            selectPlace(placeId, container);
        });
    });
}

function selectPlace(placeId, container) {
    const request = {
        placeId: placeId,
        fields: ['address_components', 'formatted_address'],
        sessionToken: sessionToken
    };

    placesService.getDetails(request, (place, status) => {
        if (status !== google.maps.places.PlacesServiceStatus.OK || !place) {
            console.error('Failed to get place details');
            return;
        }

        fillAddressFields(place);
        container.classList.remove('show');
        
        // Create new session token for next search
        sessionToken = new google.maps.places.AutocompleteSessionToken();
    });
}

function fillAddressFields(place) {
    const input = document.getElementById('address-autocomplete');
    const components = place.address_components;
    
    let streetNumber = '';
    let route = '';
    let city = '';
    let state = '';
    let country = '';
    let countryCode = '';
    let postalCode = '';

    components.forEach(component => {
        const types = component.types;
        
        if (types.includes('street_number')) {
            streetNumber = component.long_name;
        } else if (types.includes('route')) {
            route = component.long_name;
        } else if (types.includes('locality') || types.includes('postal_town')) {
            city = component.long_name;
        } else if (types.includes('administrative_area_level_1')) {
            state = component.long_name;
        } else if (types.includes('country')) {
            country = component.long_name;
            countryCode = component.short_name;
        } else if (types.includes('postal_code')) {
            postalCode = component.long_name;
        }
    });

    // Build address line 1
    const addressLine1 = streetNumber ? `${streetNumber} ${route}` : route;

    // Fill the fields
    document.getElementById('address-line1').value = addressLine1;
    document.getElementById('address-city').value = city;
    document.getElementById('address-state').value = state;
    document.getElementById('address-zip').value = postalCode;

    // Try to match country from dropdown
    const countrySelect = document.getElementById('address-country');
    const countryOptions = countrySelect.options;
    for (let i = 0; i < countryOptions.length; i++) {
        const optionText = countryOptions[i].text.toLowerCase();
        const optionCode = countryOptions[i].dataset.code?.toLowerCase() || '';
        if (optionText === country.toLowerCase() || optionCode === countryCode.toLowerCase()) {
            countrySelect.value = countryOptions[i].value;
            break;
        }
    }

    // Update the autocomplete input with formatted address
    input.value = place.formatted_address;
    input.classList.add('address-filled');

    // Show the manual fields briefly to indicate they're filled
    var $manualFields = $('#manual-address-fields');
    $manualFields.removeClass('manual-address-hidden').hide().slideDown(300);
    setTimeout(function() {
        if (!$manualFields.hasClass('keep-open')) {
            $manualFields.slideUp(300, function() {
                $(this).addClass('manual-address-hidden');
            });
        }
    }, 2000);

    // Show success indicator
    showAddressFilledIndicator();
}

function showAddressFilledIndicator() {
    const wrapper = document.querySelector('.address-autocomplete-wrapper .position-relative');
    
    // Remove existing badge
    const existingBadge = wrapper.querySelector('.address-filled-badge');
    if (existingBadge) existingBadge.remove();

    // Add new badge
    const badge = document.createElement('span');
    badge.className = 'address-filled-badge';
    badge.innerHTML = '<i class="isax isax-tick-circle"></i> Address filled';
    wrapper.appendChild(badge);
}

// Fallback autocomplete (without Google API)
function initFallbackAutocomplete() {
    console.log('Using fallback address input (Google API not available)');
    if (typeof toggleManualAddress === 'function') {
        toggleManualAddress();
    }
    var toggleLink = document.getElementById('toggle-manual-address');
    if (toggleLink) {
        toggleLink.style.display = 'none';
    }
}
</script>

<!-- Google Places API for address autocomplete -->
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_PLACES_API_KEY', '') }}&libraries=places&callback=initAddressAutocomplete" async defer></script>

<style>
/* Address Autocomplete Styles */
.address-autocomplete-wrapper {
    position: relative;
}

#address-autocomplete {
    padding-right: 40px;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

#address-autocomplete:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
}

#address-autocomplete::placeholder {
    color: #6c757d;
    font-style: italic;
}

.address-suggestions-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #dee2e6;
    border-top: none;
    border-radius: 0 0 8px 8px;
    max-height: 280px;
    overflow-y: auto;
    z-index: 1050;
    display: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.address-suggestions-dropdown.show {
    display: block;
}

.address-suggestion-item {
    padding: 12px 15px;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
    transition: background-color 0.2s ease;
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.address-suggestion-item:last-child {
    border-bottom: none;
}

.address-suggestion-item:hover,
.address-suggestion-item.active {
    background-color: #f8f9fa;
}

.address-suggestion-item i {
    color: #0d6efd;
    margin-top: 2px;
    flex-shrink: 0;
}

.address-suggestion-main {
    font-weight: 500;
    color: #212529;
}

.address-suggestion-secondary {
    font-size: 0.85em;
    color: #6c757d;
    margin-top: 2px;
}

#toggle-manual-address,
#hide-manual-address {
    font-size: 0.9rem;
    transition: all 0.2s ease;
}

#toggle-manual-address:hover,
#hide-manual-address:hover {
    opacity: 0.8;
}

#manual-address-fields {
    animation: slideDown 0.3s ease;
}

#manual-address-fields.manual-address-hidden,
.manual-address-hidden#manual-address-fields,
div.manual-address-hidden {
    display: none !important;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Filled address indicator */
.address-filled {
    border-color: #198754 !important;
    background-color: #f8fff8;
}

.address-filled-badge {
    position: absolute;
    right: 40px;
    top: 50%;
    transform: translateY(-50%);
    background: #198754;
    color: white;
    font-size: 0.7rem;
    padding: 2px 8px;
    border-radius: 12px;
}

/* Loading state */
.address-loading::after {
    content: '';
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    border: 2px solid #dee2e6;
    border-top-color: #0d6efd;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: translateY(-50%) rotate(360deg); }
}

/* Tour Promo Banner */
.tour-promo-banner {
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.tour-promo-banner:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.tour-promo-banner .btn-light {
    transition: all 0.2s ease;
}

.tour-promo-banner:hover .btn-light {
    background: #fff;
    transform: translateX(3px);
}

/* Google attribution */
.powered-by-google {
    padding: 8px 15px;
    text-align: right;
    background: #f8f9fa;
    border-top: 1px solid #dee2e6;
}

.powered-by-google img {
    height: 14px;
    opacity: 0.7;
}
</style>

<script>
$(document).ready(function() {
    $('.apply-coupon').on('click', function() {
        var couponCode = $('input[name="coupon_code"]').val().trim();
        var couponMessages = $('.coupon-messages');
        var successDiv = $('.coupon-success');
        var errorDiv = $('.coupon-error');

        // Hide all messages initially
        successDiv.hide();
        errorDiv.hide();

        if (couponCode === '') {
            return;
        }

        // For demo purposes, let's assume 'SAVE10' is a valid coupon
        if (couponCode.toUpperCase() === 'SAVE10') {
            $('.coupon-code-text').text(couponCode.toUpperCase());
            successDiv.show();
            couponMessages.show();
        } else {
            errorDiv.show();
            couponMessages.show();
        }
    });

    // Remove coupon
    $('.remove-coupon').on('click', function(e) {
        e.preventDefault();
        $('.coupon-messages').hide();
        $('.coupon-success').hide();
        $('input[name="coupon_code"]').val('');
    });

    // Close error
    $('.close-error').on('click', function(e) {
        e.preventDefault();
        $('.coupon-messages').hide();
        $('.coupon-error').hide();
    });

    // Map age to passenger_type (infant, child, adult) for multiple passenger blocks
    function ageToType(age) {
        if (age === '' || age === null) return '';
        age = parseInt(age, 10);
        if (age <= 1) return 'infant';
        if (age >= 2 && age <= 17) return 'child';
        return 'adult';
    }

    // Initialize all passenger-type hidden inputs based on current age selects
    $('.age-select').each(function() {
        var age = $(this).val();
        var type = ageToType(age);
        $(this).closest('.passenger-block').find('.passenger-type-input').val(type);
    });

    // When any age select changes, update the corresponding passenger_type
    $(document).on('change', '.age-select', function() {
        var age = $(this).val();
        var type = ageToType(age);
        $(this).closest('.passenger-block').find('.passenger-type-input').val(type);
    });

    // Payment method switching is handled by payment-methods-js partial
    // The partial handles showing/hiding payment detail sections
    // and hiding the submit button when M-Pesa is selected
});
</script>
<script src="https://js.stripe.com/v3/"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    console.log('Payment script loaded - JavaScript is working!');
    const payNowBtn = document.getElementById('pay-now-button');
    const statusEl = document.getElementById('payment-status');
    const form = document.querySelector('form');

    console.log('payNowBtn found:', !!payNowBtn);
    console.log('statusEl found:', !!statusEl);
    console.log('form found:', !!form);

    if (!payNowBtn || !form) {
        console.error('Missing required elements for payment processing');
        return;
    }

    console.log('Payment processing initialized successfully');

    // Initialize Stripe Elements for credit card capture
    // Uses global window variables so payment-methods-js can share the same instance
    var stripePublicKey = '{{ env("STRIPE_KEY", "") }}';
    var stripe = window.stripeInstance || null;
    var card = window.stripeCardElement || null;
    var cardErrors = document.getElementById('stripe-card-errors');
    var cardContainer = document.getElementById('stripe-card-element');

    function initializeStripeElements() {
        // Check if already initialized globally
        if (window.stripeCardElement) {
            card = window.stripeCardElement;
            stripe = window.stripeInstance;
            return;
        }
        if (card || !stripePublicKey) return; // Already initialized locally or no key
        try {
            stripe = Stripe(stripePublicKey);
            window.stripeInstance = stripe;
            var elements = stripe.elements();
            var style = {
                base: {
                    color: '#32325d',
                    fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                    fontSmoothing: 'antialiased',
                    fontSize: '16px',
                    '::placeholder': { color: '#aab7c4' }
                },
                invalid: { color: '#fa755a', iconColor: '#fa755a' }
            };
            
            if (cardContainer && !cardContainer.classList.contains('StripeElement')) {
                card = elements.create('card', {style: style});
                card.mount('#stripe-card-element');
                window.stripeCardElement = card;
                window.cardComplete = false;
                card.on('change', function(event) {
                    window.cardComplete = !!event.complete;
                    if (cardErrors) {
                        cardErrors.textContent = event.error ? event.error.message : '';
                    }
                });
                console.log('Stripe Elements initialized successfully');
            }
        } catch (e) {
            console.warn('Stripe Elements init failed', e);
            if (cardContainer) {
                cardContainer.innerHTML = '<div class="text-danger py-2"><i class="isax isax-warning-2 me-1"></i>Failed to initialize card payment.</div>';
            }
        }
    }
    
    // Initialize Stripe on page load
    initializeStripeElements();

    async function createBooking() {
        statusEl.textContent = 'Creating booking...';
        const fd = new FormData(form);
        try {
            const resp = await fetch('{{ route('booking.create.ajax') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: fd
            });
            const data = await resp.json();
            if (!resp.ok) throw new Error(data.error || 'Unable to create booking');
            return data;
        } catch (err) {
            throw err;
        }
    }

    console.log('Attaching event listener to button');
    payNowBtn.addEventListener('click', async function(e){
        e.preventDefault();
        console.log('Event listener fired - processing payment');
        payNowBtn.disabled = true;
        statusEl.textContent = 'Processing...';
        
        // Initialize Stripe Elements if not already initialized
        if (!card) {
            initializeStripeElements();
        }

        // Determine selected payment method early to run client-side validations before creating booking
        const pmEarly = document.querySelector('input[name="payment_method"]:checked');
        const methodEarly = pmEarly ? pmEarly.value : 'card';

        console.log('Payment method selected:', methodEarly);

        // client-side validations
        if (methodEarly === 'card') {
            const holder = form.querySelector('input[name="card_holder"]');
            if (!holder || !holder.value.trim()) {
                statusEl.textContent = 'Please enter the card holder name.';
                payNowBtn.disabled = false;
                return;
            }
            // Check if Stripe card element is initialized (local or global)
            if (!card && !window.stripeCardElement) {
                statusEl.textContent = 'Card input not initialized. Please refresh the page.';
                payNowBtn.disabled = false;
                return;
            }
            if (typeof window.cardComplete === 'undefined' || !window.cardComplete) {
                statusEl.textContent = 'Please enter valid card details.';
                payNowBtn.disabled = false;
                return;
            }
        }
        // Note: M-Pesa is handled separately via the STK button in payment-methods partial
        // The pay-now-button is hidden when M-Pesa is selected

        try {
            console.log('Creating booking...');
            const bookingResp = await createBooking();
            console.log('Booking created:', bookingResp);
            const bookingId = bookingResp.booking_id;
            const amountCents = bookingResp.total_cents;
            const currency = (bookingResp.currency || 'USD').toLowerCase();
            // Determine selected payment method
            const pm = document.querySelector('input[name="payment_method"]:checked');
            const method = pm ? pm.value : 'card';

            if (method === 'paypal') {
                statusEl.textContent = 'Creating PayPal order...';
                const resp = await fetch('/payment/paypal/create', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        amount: amountCents,
                        currency: currency.toUpperCase(),
                        description: 'Flight booking #' + bookingId,
                        booking_id: bookingId,
                        success_url: '{{ url('/payment/success') }}?booking_id=' + bookingId,
                        cancel_url: window.location.href
                    })
                });
                const data = await resp.json();
                if (!resp.ok) throw new Error(data.error || 'PayPal create failed');
                if (data.approve_link) {
                    statusEl.textContent = 'Redirecting to PayPal...';
                    window.location.href = data.approve_link;
                    return;
                }
                throw new Error('No approval link returned');
            }

            if (method === 'mpesa') {
                // initiate M-Pesa STK Push
                statusEl.textContent = 'Initiating M-Pesa STK Push...';
                const phone = document.getElementById('mpesa-phone') ? document.getElementById('mpesa-phone').value.trim() : '';
                if (!phone) throw new Error('M-Pesa phone number is required');
                const mpResp = await fetch('/payment/mpesa/create', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        amount: Math.round(bookingResp.total),
                        phone: phone,
                        booking_id: bookingResp.booking_id,
                        account_reference: bookingResp.booking_id,
                        callback_url: '{{ url('/payment/mpesa/callback') }}'
                    })
                });
                const mpData = await mpResp.json();
                if (!mpResp.ok) throw new Error(mpData.error || 'M-Pesa initiation failed');
                // show modal and poll booking status
                statusEl.textContent = '';
                $('#mpesa-wait-modal').modal('show');
                let attempts = 0;
                const maxAttempts = 24; // ~2 minutes
                const interval = 5000;
                const poll = setInterval(async function(){
                    attempts++;
                    try {
                        const sresp = await fetch('/booking/status/' + bookingResp.booking_id);
                        const sdata = await sresp.json();
                        if (sresp.ok && sdata.status === 'confirmed') {
                            clearInterval(poll);
                            $('#mpesa-wait-modal').modal('hide');
                            window.location.href = '{{ url('/payment/success') }}?booking_id=' + bookingResp.booking_id;
                        } else if (sresp.ok && sdata.status && sdata.status !== 'pending' && sdata.status !== 'pending_payment') {
                            // failure or other state
                            clearInterval(poll);
                            $('#mpesa-wait-modal').modal('hide');
                            statusEl.textContent = 'Payment not completed: ' + (sdata.status || 'unknown');
                            payNowBtn.disabled = false;
                        } else if (attempts >= maxAttempts) {
                            clearInterval(poll);
                            $('#mpesa-wait-modal').modal('hide');
                            statusEl.textContent = 'Timed out waiting for M-Pesa confirmation. Please check your phone or try again.';
                            payNowBtn.disabled = false;
                        }
                    } catch (e) {
                        clearInterval(poll);
                        $('#mpesa-wait-modal').modal('hide');
                        statusEl.textContent = 'Error polling payment status';
                        payNowBtn.disabled = false;
                    }
                }, interval);
                // allow user to cancel
                document.getElementById('mpesa-wait-cancel').onclick = function(){
                    clearInterval(poll);
                    $('#mpesa-wait-modal').modal('hide');
                    statusEl.textContent = 'M-Pesa payment canceled';
                    payNowBtn.disabled = false;
                };
                return;
            }
            // If user chose inline card payment, use Stripe Elements + PaymentIntent
            if (method === 'card') {
                // Get the latest Stripe instances from global scope
                var stripeCard = card || window.stripeCardElement;
                var stripeObj = stripe || window.stripeInstance;
                
                if (!stripeCard || !stripeObj) {
                    throw new Error('Stripe not initialized. Please refresh the page.');
                }
                
                statusEl.textContent = 'Creating payment intent...';
                const intentResp = await fetch('/payment/stripe/create-intent', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        amount: amountCents,
                        currency: currency,
                        booking_id: bookingId
                    })
                });
                const intentData = await intentResp.json();
                if (!intentResp.ok) throw new Error(intentData.error || 'Unable to create payment intent');
                const clientSecret = intentData.client_secret;
                statusEl.textContent = 'Confirming card payment...';

                const billingNameEl = form.querySelector('input[name="passengers[0][first_name]"]');
                const billingLastEl = form.querySelector('input[name="passengers[0][last_name]"]');
                const billingName = (billingNameEl ? billingNameEl.value : '') + ' ' + (billingLastEl ? billingLastEl.value : '');
                const billingEmail = form.querySelector('input[name="email"]') ? form.querySelector('input[name="email"]').value : '';

                const result = await stripeObj.confirmCardPayment(clientSecret, {
                    payment_method: {
                        card: stripeCard,
                        billing_details: { name: billingName.trim(), email: billingEmail }
                    }
                });

                if (result.error) {
                    statusEl.textContent = result.error.message || 'Card payment failed';
                    payNowBtn.disabled = false;
                    return;
                }

                if (result.paymentIntent && (result.paymentIntent.status === 'succeeded' || result.paymentIntent.status === 'requires_capture')) {
                    // verify server-side and update booking
                    const conf = await fetch('/payment/stripe/confirm', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ payment_intent_id: result.paymentIntent.id, booking_id: bookingId })
                    });
                    const confData = await conf.json();
                    if (!conf.ok) throw new Error(confData.error || 'Unable to confirm payment');
                    window.location.href = '{{ url('/payment/success') }}?booking_id=' + bookingId;
                    return;
                }

                statusEl.textContent = 'Payment not completed';
                payNowBtn.disabled = false;
                return;
            }



        } catch (err) {
            statusEl.textContent = err.message || 'Payment error';
            payNowBtn.disabled = false;
        }
    });
});
</script>

<!-- Payment Method Switching (inline like tour-booking) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var cardDetails = document.getElementById('card-details');
    var mpesaDetails = document.getElementById('mpesa-details');
    var paypalDetails = document.getElementById('paypal-details');
    var bankDetails = document.getElementById('bank-details');
    var flutterwaveDetails = document.getElementById('flutterwave-details');
    var submitBtn = document.getElementById('pay-now-button');
    
    function switchPaymentMethod(value) {
        console.log('Switching payment method to:', value);
        
        if (cardDetails) cardDetails.style.display = 'none';
        if (mpesaDetails) mpesaDetails.style.display = 'none';
        if (paypalDetails) paypalDetails.style.display = 'none';
        if (bankDetails) bankDetails.style.display = 'none';
        if (flutterwaveDetails) flutterwaveDetails.style.display = 'none';
        
        if (submitBtn) submitBtn.style.display = 'block';
        
        if (value === 'card' && cardDetails) {
            cardDetails.style.display = 'block';
        } else if (value === 'mpesa' && mpesaDetails) {
            mpesaDetails.style.display = 'block';
            if (submitBtn) submitBtn.style.display = 'none';
        } else if (value === 'paypal' && paypalDetails) {
            paypalDetails.style.display = 'block';
        } else if (value === 'bank' && bankDetails) {
            bankDetails.style.display = 'block';
        } else if (value === 'flutterwave' && flutterwaveDetails) {
            flutterwaveDetails.style.display = 'block';
        }
    }
    
    document.querySelectorAll('.payment-method-btn').forEach(function(label) {
        label.onclick = function(e) {
            var radioId = this.getAttribute('for');
            var radio = document.getElementById(radioId);
            if (radio) {
                radio.checked = true;
                switchPaymentMethod(radio.value);
            }
        };
    });
    
    document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
        radio.onchange = function() {
            switchPaymentMethod(this.value);
        };
    });
    
    // Initialize: show correct payment method on page load
    var initialRadio = document.querySelector('input[name="payment_method"]:checked');
    if (initialRadio) {
        switchPaymentMethod(initialRadio.value);
    }
});
</script>

<!-- Stripe.js -->
<script src="https://js.stripe.com/v3/"></script>
<!-- Flutterwave -->
<script src="https://checkout.flutterwave.com/v3.js"></script>

<!-- Stripe Initialization -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var stripePublicKey = '{{ env("STRIPE_KEY", "") }}';
    var stripe = null;
    var cardElement = null;
    var cardErrors = document.getElementById('stripe-card-errors');
    var cardContainer = document.getElementById('stripe-card-element');
    
    if (!stripePublicKey) {
        if (cardContainer) {
            cardContainer.innerHTML = '<div class="text-danger py-2"><i class="isax isax-warning-2 me-1"></i>Card payments not configured.</div>';
        }
    } else if (typeof Stripe !== 'undefined') {
        try {
            stripe = Stripe(stripePublicKey);
            var elements = stripe.elements();
            var style = {
                base: {
                    color: '#32325d',
                    fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                    fontSmoothing: 'antialiased',
                    fontSize: '16px',
                    '::placeholder': { color: '#aab7c4' }
                },
                invalid: { color: '#fa755a', iconColor: '#fa755a' }
            };
            
            if (cardContainer) {
                cardElement = elements.create('card', {style: style});
                cardElement.mount('#stripe-card-element');
                cardElement.on('change', function(event) {
                    if (cardErrors) {
                        cardErrors.textContent = event.error ? event.error.message : '';
                    }
                });
            }
            
            // Store for form submission
            window.stripeInstance = stripe;
            window.stripeCardElement = cardElement;
        } catch(e) {
            console.error('Stripe initialization error:', e);
        }
    }
});
</script>

<!-- M-Pesa Payment Handling -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var mpesaSendBtn = document.getElementById('mpesa-send-stk');
    var mpesaRetryBtn = document.getElementById('mpesa-retry');
    
    if (mpesaSendBtn) {
        mpesaSendBtn.onclick = function() {
            var phoneInput = document.getElementById('mpesa-phone');
            var phone = phoneInput ? phoneInput.value.trim() : '';
            
            if (!/^[0-9]{9}$/.test(phone)) {
                alert('Please enter a valid 9-digit phone number (e.g., 712345678)');
                return;
            }
            
            var fullPhone = '254' + phone;
            var amount = document.getElementById('mpesa-kes-amount')?.value || 0;
            var bookingRef = '{{ $bookingRef ?? "" }}';
            
            // Show waiting state
            document.getElementById('mpesa-step-phone').style.display = 'none';
            document.getElementById('mpesa-step-waiting').style.display = 'block';
            document.getElementById('mpesa-display-phone').textContent = '+254 ' + phone;
            
            // Start timer
            var timerEl = document.getElementById('mpesa-timer');
            var progressEl = document.getElementById('mpesa-progress');
            var timeLeft = 120;
            var timerId = setInterval(function() {
                timeLeft--;
                if (timerEl) timerEl.textContent = timeLeft;
                if (progressEl) progressEl.style.width = (timeLeft / 120 * 100) + '%';
                if (timeLeft <= 0) {
                    clearInterval(timerId);
                    showMpesaError('Payment Timeout', 'The payment request timed out.');
                }
            }, 1000);
            
            // Send STK push
            fetch('{{ route("mpesa.stk-push") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    phone: fullPhone,
                    amount: amount,
                    booking_reference: bookingRef,
                    account_reference: bookingRef
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.checkout_request_id) {
                    document.getElementById('mpesa-checkout-id').value = data.checkout_request_id;
                    checkMpesaStatus(data.checkout_request_id, timerId);
                } else {
                    clearInterval(timerId);
                    showMpesaError('STK Push Failed', data.message || 'Could not send payment request');
                }
            })
            .catch(err => {
                clearInterval(timerId);
                showMpesaError('Connection Error', 'Could not connect to payment server');
            });
        };
    }
    
    if (mpesaRetryBtn) {
        mpesaRetryBtn.onclick = function() {
            document.getElementById('mpesa-step-failed').style.display = 'none';
            document.getElementById('mpesa-step-phone').style.display = 'block';
        };
    }
    
    function checkMpesaStatus(checkoutRequestId, timerId) {
        fetch('{{ route("mpesa.query") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ checkout_request_id: checkoutRequestId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'completed') {
                clearInterval(timerId);
                document.getElementById('mpesa-step-waiting').style.display = 'none';
                document.getElementById('mpesa-step-complete').style.display = 'block';
                document.getElementById('mpesa-transaction-id').textContent = data.transaction_id || '-';
                document.getElementById('mpesa-confirmed').value = '1';
                // Auto-submit the form
                setTimeout(function() {
                    document.getElementById('booking-form').submit();
                }, 1500);
            } else if (data.status === 'failed' || data.status === 'cancelled') {
                clearInterval(timerId);
                showMpesaError('Payment ' + (data.status === 'cancelled' ? 'Cancelled' : 'Failed'), data.message || 'Payment was not completed');
            } else {
                // Still pending, check again in 3 seconds
                setTimeout(function() { checkMpesaStatus(checkoutRequestId, timerId); }, 3000);
            }
        })
        .catch(err => {
            // Network error, try again
            setTimeout(function() { checkMpesaStatus(checkoutRequestId, timerId); }, 5000);
        });
    }
    
    function showMpesaError(title, message) {
        document.getElementById('mpesa-step-waiting').style.display = 'none';
        document.getElementById('mpesa-step-failed').style.display = 'block';
        document.getElementById('mpesa-error-title').textContent = title;
        document.getElementById('mpesa-error-message').textContent = message;
    }
    
    window.showMpesaError = showMpesaError;
});
</script>

@endpush
