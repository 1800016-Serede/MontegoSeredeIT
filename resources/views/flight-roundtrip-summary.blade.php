<?php $page="flight-roundtrip-summary";?>
@extends('layout.mainlayout')
@section('content')

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-05 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Round Trip Summary</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item">Flight</li>
                            <li class="breadcrumb-item active" aria-current="page">Round Trip Summary</li>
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

            <div class="alert alert-success mb-4">
                <i class="isax isax-tick-circle me-2"></i>
                <strong>Your Round Trip Selection</strong> - Review your selected flights and proceed to booking.
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <!-- Outbound Flight Card -->
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white py-2">
                            <h6 class="mb-0"><i class="isax isax-arrow-right-3 me-2"></i> Outbound Flight</h6>
                        </div>
                        <div class="card-body py-2 px-3">
                            <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                                <div class="d-flex align-items-center">
                                    <img src="{{ filter_var($outboundFlight['airline_logo'] ?? '', FILTER_VALIDATE_URL) ? $outboundFlight['airline_logo'] : URL::asset($outboundFlight['airline_logo'] ?? 'build/img/icons/airindia.svg') }}" class="me-2" width="32" height="32" alt="{{ $outboundFlight['airline_name'] ?? 'Airline' }}">
                                    <div>
                                        <h6 class="mb-0">{{ $outboundFlight['airline_name'] ?? 'Unknown Airline' }}</h6>
                                        <small class="text-muted">{{ $outboundFlight['aircraft_type'] ?? 'Aircraft' }}</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="text-primary fw-bold">{{ $outboundFlight['currency'] ?? 'USD' }} {{ number_format($outboundFlight['raw_price'] ?? 0, 0) }}</span>
                                    <small class="text-muted d-block">per person</small>
                                </div>
                            </div>
                            
                            <div class="bg-light rounded p-2">
                                <div class="row align-items-center">
                                    <div class="col-4 text-center">
                                        <h5 class="mb-0">{{ $outboundFlight['origin_code'] ?? 'N/A' }}</h5>
                                        @php
                                            $depTime = $outboundFlight['departure_time'] ?? null;
                                            $depFormatted = $depTime ? \Carbon\Carbon::parse($depTime)->format('h:i A') : 'N/A';
                                            $depDate = $depTime ? \Carbon\Carbon::parse($depTime)->format('M d, Y') : ($searchParams['departure_date'] ?? '');
                                        @endphp
                                        <small class="text-muted d-block">{{ $depFormatted }}</small>
                                        <small class="text-muted">{{ $depDate }}</small>
                                    </div>
                                    <div class="col-4 text-center">
                                        <small class="text-muted d-block">{{ $outboundFlight['duration'] ?? 'N/A' }}</small>
                                        <div class="d-flex align-items-center justify-content-center my-1">
                                            <span class="border-top border-2 flex-grow-1"></span>
                                            <i class="isax isax-airplane rotate-90 mx-1 text-primary small"></i>
                                            <span class="border-top border-2 flex-grow-1"></span>
                                        </div>
                                        @php 
                                            $stops = $outboundFlight['stops'] ?? 0;
                                            $stopCities = $outboundFlight['stop_cities'] ?? [];
                                        @endphp
                                        <span class="badge {{ $stops == 0 ? 'bg-success' : 'bg-warning' }} badge-sm">
                                            {{ $stops == 0 ? 'Direct' : $stops . ' Stop' . ($stops > 1 ? 's' : '') }}
                                        </span>
                                        @if($stops > 0 && !empty($stopCities))
                                            <small class="text-muted d-block mt-1">via {{ implode(', ', $stopCities) }}</small>
                                        @endif
                                    </div>
                                    <div class="col-4 text-center">
                                        <h5 class="mb-0">{{ $outboundFlight['destination_code'] ?? 'N/A' }}</h5>
                                        @php
                                            $arrTime = $outboundFlight['arrival_time'] ?? null;
                                            $arrFormatted = $arrTime ? \Carbon\Carbon::parse($arrTime)->format('h:i A') : 'N/A';
                                        @endphp
                                        <small class="text-muted d-block">{{ $arrFormatted }}</small>
                                        <small class="text-muted">{{ $searchParams['destination_city'] ?? '' }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Return Flight Card -->
                    <div class="card mb-3">
                        <div class="card-header bg-success text-white py-2">
                            <h6 class="mb-0"><i class="isax isax-arrow-left-3 me-2"></i> Return Flight</h6>
                        </div>
                        <div class="card-body py-2 px-3">
                            <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                                <div class="d-flex align-items-center">
                                    <img src="{{ filter_var($returnFlight['airline_logo'] ?? '', FILTER_VALIDATE_URL) ? $returnFlight['airline_logo'] : URL::asset($returnFlight['airline_logo'] ?? 'build/img/icons/airindia.svg') }}" class="me-2" width="32" height="32" alt="{{ $returnFlight['airline_name'] ?? 'Airline' }}">
                                    <div>
                                        <h6 class="mb-0">{{ $returnFlight['airline_name'] ?? 'Unknown Airline' }}</h6>
                                        <small class="text-muted">{{ $returnFlight['aircraft_type'] ?? 'Aircraft' }}</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="text-success fw-bold">{{ $returnFlight['currency'] ?? 'USD' }} {{ number_format($returnFlight['raw_price'] ?? 0, 0) }}</span>
                                    <small class="text-muted d-block">per person</small>
                                </div>
                            </div>
                            
                            <div class="bg-light rounded p-2">
                                <div class="row align-items-center">
                                    <div class="col-4 text-center">
                                        <h5 class="mb-0">{{ $returnFlight['origin_code'] ?? 'N/A' }}</h5>
                                        @php
                                            $depTime = $returnFlight['departure_time'] ?? null;
                                            $depFormatted = $depTime ? \Carbon\Carbon::parse($depTime)->format('h:i A') : 'N/A';
                                            $depDate = $depTime ? \Carbon\Carbon::parse($depTime)->format('M d, Y') : ($searchParams['return_date'] ?? '');
                                        @endphp
                                        <small class="text-muted d-block">{{ $depFormatted }}</small>
                                        <small class="text-muted">{{ $depDate }}</small>
                                    </div>
                                    <div class="col-4 text-center">
                                        <small class="text-muted d-block">{{ $returnFlight['duration'] ?? 'N/A' }}</small>
                                        <div class="d-flex align-items-center justify-content-center my-1">
                                            <span class="border-top border-2 flex-grow-1"></span>
                                            <i class="isax isax-airplane rotate-90 mx-1 text-success small"></i>
                                            <span class="border-top border-2 flex-grow-1"></span>
                                        </div>
                                        @php 
                                            $stops = $returnFlight['stops'] ?? 0;
                                            $stopCities = $returnFlight['stop_cities'] ?? [];
                                        @endphp
                                        <span class="badge {{ $stops == 0 ? 'bg-success' : 'bg-warning' }} badge-sm">
                                            {{ $stops == 0 ? 'Direct' : $stops . ' Stop' . ($stops > 1 ? 's' : '') }}
                                        </span>
                                        @if($stops > 0 && !empty($stopCities))
                                            <small class="text-muted d-block mt-1">via {{ implode(', ', $stopCities) }}</small>
                                        @endif
                                    </div>
                                    <div class="col-4 text-center">
                                        <h5 class="mb-0">{{ $returnFlight['destination_code'] ?? 'N/A' }}</h5>
                                        @php
                                            $arrTime = $returnFlight['arrival_time'] ?? null;
                                            $arrFormatted = $arrTime ? \Carbon\Carbon::parse($arrTime)->format('h:i A') : 'N/A';
                                        @endphp
                                        <small class="text-muted d-block">{{ $arrFormatted }}</small>
                                        <small class="text-muted">{{ $searchParams['origin_city'] ?? '' }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Price Summary Sidebar -->
                <div class="col-lg-4">
                    <div class="card sticky-top" style="top: 100px;">
                        <div class="card-header py-2">
                            <h6 class="mb-0"><i class="isax isax-receipt-2 me-2"></i> Price Summary</h6>
                        </div>
                        <div class="card-body py-2">
                            <div class="d-flex justify-content-between mb-1">
                                <small>Outbound Flight</small>
                                <small>{{ $currency }} {{ number_format($outboundFlight['raw_price'] ?? 0, 2) }}</small>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <small>Return Flight</small>
                                <small>{{ $currency }} {{ number_format($returnFlight['raw_price'] ?? 0, 2) }}</small>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between mb-1">
                                <small>Total per Person</small>
                                <strong><small>{{ $currency }} {{ number_format($totalPerPerson, 2) }}</small></strong>
                            </div>
                            @if($passengerCount > 1)
                            <div class="d-flex justify-content-between mb-1">
                                <small>Passengers</small>
                                <small>x {{ $passengerCount }}</small>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold">Grand Total</span>
                                <strong class="text-primary">{{ $currency }} {{ number_format($totalPrice, 2) }}</strong>
                            </div>
                            @else
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold">Grand Total</span>
                                <strong class="text-primary">{{ $currency }} {{ number_format($totalPerPerson, 2) }}</strong>
                            </div>
                            @endif
                        </div>
                        <div class="card-footer py-2">
                            <form action="{{ route('flights.start_roundtrip_booking') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="isax isax-ticket me-2"></i> Continue to Booking
                                </button>
                            </form>
                            <div class="text-center mt-2">
                                <a href="{{ route('flights.return_options') }}" class="text-muted small">
                                    <i class="isax isax-arrow-left me-1"></i> Change Return Flight
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection
