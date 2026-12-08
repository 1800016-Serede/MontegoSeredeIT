<?php $page="flight-seat-selection";?>
@if(empty($in_modal))
@extends('layout.mainlayout')
@section('content')
@endif

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-05 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">
                        Select Your Seats
                        @if(!empty($isRoundTrip))
                            - {{ $legLabel ?? 'Flight' }}
                        @endif
                    </h2>
                    @if(!empty($isRoundTrip))
                        <div class="mb-2">
                            <span class="badge {{ ($roundTripLeg ?? 'outbound') === 'outbound' ? 'bg-primary' : 'bg-light text-dark' }} me-1">
                                1. Outbound
                            </span>
                            <i class="isax isax-arrow-right-3 text-white mx-1"></i>
                            <span class="badge {{ ($roundTripLeg ?? 'outbound') === 'return' ? 'bg-success' : 'bg-light text-dark' }}">
                                2. Return
                            </span>
                        </div>
                    @endif
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item">Flight</li>
                            <li class="breadcrumb-item active" aria-current="page">Seat Selection</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Page Wrapper -->
    @if(empty($in_modal))
    <div class="content content-two">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card checkout-card">
                        <div class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                @if(!empty($isRoundTrip))
                                    <span class="badge {{ ($roundTripLeg ?? 'outbound') === 'outbound' ? 'bg-primary' : 'bg-success' }} me-2">
                                        {{ $legLabel ?? 'Flight' }}
                                    </span>
                                @endif
                                Select Your Seats
                            </h6>
                            @if(!empty($isRoundTrip))
                                <small class="text-muted">
                                    Step {{ ($roundTripLeg ?? 'outbound') === 'outbound' ? '1' : '2' }} of 2
                                </small>
                            @endif
                        </div>
                        <div class="card-body p-2">
    @else
        <div class="seat-selection-modal-body">
    @endif
                            <!-- Flight Summary -->
                            <div class="mb-2 p-2 bg-light-200 rounded" style="font-size: 13px;">
                                <div class="row align-items-center g-2">
                                    <div class="col-md-4">
                                        <h6 class="mb-0" style="font-size: 12px;">Flight</h6>
                                        <p class="mb-0" style="font-size: 12px;"><strong>{{ $flight['airline_name'] }}</strong> {{ $flight['airline_code'] }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-0" style="font-size: 12px;">Route</h6>
                                        <p class="mb-0" style="font-size: 12px;"><strong>{{ $flight['origin_code'] }}</strong> → <strong>{{ $flight['destination_code'] }}</strong></p>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="mb-0" style="font-size: 12px;">Passengers</h6>
                                        <p class="mb-0" style="font-size: 12px;"><strong>{{ $totalPassengers }}</strong> {{ $totalPassengers == 1 ? 'Passenger' : 'Passengers' }}</p>
                                    </div>
                                </div>
                            </div>

                            @if($noSeatMapMessage)
                                <!-- No Seat Map Available -->
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    <i class="isax isax-info-circle me-2"></i>
                                    <strong>Seat Selection Unavailable</strong>
                                    <p class="mb-0 mt-2">{{ $noSeatMapMessage }}</p>
                                </div>

                                <form action="{{ route('flight-seat-selection.save') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="skip_seats" value="1">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('flight-details', ['provider' => $provider, 'flightId' => $flight['id']]) }}" class="btn btn-outline-primary btn-lg flex-grow-1">
                                            <i class="isax isax-arrow-left-3 me-2"></i>
                                            Back
                                        </a>
                                        <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                            @if(!empty($isRoundTrip) && ($roundTripLeg ?? 'outbound') === 'outbound')
                                                Continue to Return Flight
                                            @else
                                                Continue to Booking
                                            @endif
                                            <i class="isax isax-arrow-right-3 ms-2"></i>
                                        </button>
                                    </div>
                                </form>
                            @else
                                <!-- Custom Seat Map Display -->
                                <form action="{{ route('flight-seat-selection.save') }}" method="POST" id="seatSelectionForm">
                                    @csrf

                                    <!-- Group Recommendations -->
                                    @if(!empty($groupRecommendations))
                                    <div class="family-recommendations-card mb-3">
                                        <div class="card border-success">
                                            <div class="card-header bg-success bg-opacity-10 border-success py-2">
                                                <h6 class="mb-0 text-success" style="font-size: 14px;">
                                                    <i class="isax isax-people-group me-2"></i>
                                                    Perfect for Families
                                                </h6>
                                            </div>
                                            <div class="card-body p-3">
                                                <div class="row g-3">
                                                    @foreach($groupRecommendations as $rec)
                                                    <div class="col-md-6 col-lg-4">
                                                        <div class="family-group-option p-3 bg-light rounded border h-100">
                                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                                <div class="group-info">
                                                                    <h6 class="mb-1" style="font-size: 13px; font-weight: 600;">
                                                                        Row {{ $rec['row'] }}
                                                                    </h6>
                                                                    <span class="badge bg-primary bg-opacity-75" style="font-size: 10px;">
                                                                        {{ ucfirst($rec['group_type']) }}
                                                                    </span>
                                                                </div>
                                                                @if($rec['total_price'] > 0)
                                                                <div class="price-tag">
                                                                    <span class="fw-bold text-success" style="font-size: 12px;">
                                                                        ${{ number_format($rec['total_price'], 2) }}
                                                                    </span>
                                                                </div>
                                                                @endif
                                                            </div>

                                                            <div class="seats-preview mb-2">
                                                                <small class="text-muted d-block mb-1" style="font-size: 10px;">Seats:</small>
                                                                <div class="d-flex flex-wrap gap-1">
                                                                    @foreach($rec['seats'] as $seat)
                                                                    <span class="badge bg-light text-dark border" style="font-size: 10px; padding: 2px 6px;">
                                                                        {{ $seat['designator'] }}
                                                                    </span>
                                                                    @endforeach
                                                                </div>
                                                            </div>

                                                            <button type="button"
                                                                    class="btn btn-success btn-sm w-100 select-group-btn"
                                                                    data-seats="{{ json_encode($rec['seats']) }}"
                                                                    style="font-size: 11px;">
                                                                <i class="isax isax-tick-circle me-1"></i>
                                                                Select This Group
                                                            </button>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Seat Legend -->
                                    <div class="seat-legend-container mb-3">
                                        <div class="d-flex flex-wrap justify-content-center gap-3 py-2 px-3 bg-light rounded-3">
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-seat available me-2">
                                                    <i class="seat-icon"></i>
                                                </span>
                                                <span class="legend-label">Available</span>
                                            </div>
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-seat occupied me-2">
                                                    <i class="seat-icon"></i>
                                                </span>
                                                <span class="legend-label">Occupied</span>
                                            </div>
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-seat extra-legroom me-2">
                                                    <i class="seat-icon"></i>
                                                </span>
                                                <span class="legend-label">Extra Legroom</span>
                                            </div>
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-seat selected me-2">
                                                    <i class="seat-icon"></i>
                                                </span>
                                                <span class="legend-label">Selected</span>
                                            </div>
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-seat exit-row me-2">
                                                    <i class="seat-icon"></i>
                                                </span>
                                                <span class="legend-label">Exit Row</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Selected Seats Summary -->
                                    <div class="selected-seats-card mb-3">
                                        <div class="card border-primary border-opacity-25">
                                            <div class="card-header bg-primary bg-opacity-10 py-2">
                                                <h6 class="mb-0 text-primary d-flex align-items-center" style="font-size: 13px;">
                                                    <i class="isax isax-tick-circle me-2"></i>
                                                    Selected Seats 
                                                    <span class="badge bg-primary ms-2" id="seatCountBadge">0 / {{ $totalPassengers }}</span>
                                                </h6>
                                            </div>
                                            <div class="card-body p-3">
                                                <div id="selectedSeatsSummary">
                                                    <div class="text-center text-muted py-2">
                                                        <i class="isax isax-airplane fs-3 d-block mb-2 opacity-50"></i>
                                                        <p class="mb-0" style="font-size: 12px;">Click on seats to select</p>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="selected_seats" id="selectedSeatsInput" value="[]">
                                            </div>
                                        </div>
                                    </div>
                                </form>

                                <!-- Cabin Sections -->
                                @forelse($processedCabins as $cabinClass => $cabin)
                                <div class="cabin-section mb-4">
                                    <div class="cabin-header d-flex align-items-center justify-content-between mb-3">
                                        <h6 class="mb-0 text-uppercase d-flex align-items-center">
                                            <span class="cabin-icon me-2">
                                                @if($cabinClass === 'business' || $cabinClass === 'first')
                                                <i class="isax isax-crown-1 text-warning"></i>
                                                @else
                                                <i class="isax isax-airplane text-primary"></i>
                                                @endif
                                            </span>
                                            {{ ucfirst(str_replace('_', ' ', $cabinClass)) }} Class
                                        </h6>
                                        <span class="badge bg-secondary">
                                            {{ $cabin['stats']['available'] }} available / {{ $cabin['stats']['total'] }} seats
                                        </span>
                                    </div>

                                    <!-- Scroll Hint -->
                                    <div class="seat-map-scroll-hint d-flex align-items-center justify-content-center mb-2">
                                        <i class="isax isax-mouse me-2"></i>
                                        <small class="text-muted">Scroll to view all seats</small>
                                    </div>

                                    <!-- Scrollable Airplane Container -->
                                    <div class="airplane-scroll-container">
                                        <!-- Airplane Body Container -->
                                        <div class="airplane-body">
                                            <!-- Nose Section -->
                                            <div class="airplane-nose">
                                                <div class="nose-tip"></div>
                                                <div class="cockpit-windows">
                                                    <span></span><span></span>
                                                </div>
                                            </div>
                                            
                                            <!-- Seat Map Grid -->
                                            <div class="airplane-cabin">
                                                <!-- Column Headers -->
                                                <div class="column-headers">
                                                <div class="row-label-header"></div>
                                                <div class="columns-container">
                                                    @php
                                                        // Get column letters from first row
                                                        $firstRow = $cabin['rows'][0] ?? null;
                                                        $columnLetters = [];
                                                        if ($firstRow) {
                                                            foreach ($firstRow['sections'] as $section) {
                                                                foreach ($section['seats'] as $seat) {
                                                                    $letter = substr($seat['designator'], -1);
                                                                    if (!in_array($letter, $columnLetters)) {
                                                                        $columnLetters[] = $letter;
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    @endphp
                                                    @foreach($firstRow['sections'] ?? [] as $sectionIndex => $section)
                                                        <div class="column-section">
                                                            @foreach($section['seats'] as $seat)
                                                                <span class="column-letter">{{ substr($seat['designator'], -1) }}</span>
                                                            @endforeach
                                                        </div>
                                                        @if(!$loop->last)
                                                            <div class="aisle-header">
                                                                <i class="isax isax-arrow-down-1" style="font-size: 10px; color: #aaa;"></i>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                                <div class="row-label-header"></div>
                                            </div>

                                            <!-- Desktop/Tablet Seat Rows -->
                                            <div class="seat-map-grid d-none d-md-block">
                                                @foreach($cabin['rows'] as $rowIndex => $row)
                                                @php
                                                    // Check if this is an exit row (usually rows 10-15 or special rows)
                                                    $isExitRow = false;
                                                    foreach ($row['sections'] as $section) {
                                                        foreach ($section['seats'] as $seat) {
                                                            if (in_array('exit_row', $seat['characteristics'] ?? [])) {
                                                                $isExitRow = true;
                                                                break 2;
                                                            }
                                                        }
                                                    }
                                                @endphp
                                                <div class="seat-row {{ $isExitRow ? 'exit-row-indicator' : '' }}" data-row="{{ $row['row_number'] }}">
                                                    @if($isExitRow)
                                                    <div class="exit-door left">
                                                        <span class="exit-sign">EXIT</span>
                                                    </div>
                                                    @endif
                                                    <div class="row-label">{{ $row['row_number'] }}</div>
                                                    <div class="sections-container">
                                                        @foreach($row['sections'] as $sectionIndex => $section)
                                                        <div class="section-block">
                                                            @foreach($section['seats'] as $seat)
                                                            @php
                                                                $isWindow = str_contains($seat['position_in_cabin'] ?? '', 'window') || 
                                                                           in_array(substr($seat['designator'], -1), ['A', 'F', 'K']);
                                                                $isAisle = str_contains($seat['position_in_cabin'] ?? '', 'aisle') ||
                                                                          in_array(substr($seat['designator'], -1), ['C', 'D', 'G', 'H']);
                                                                $hasExtraLegroom = in_array('extra_legroom', $seat['characteristics'] ?? []) ||
                                                                                   in_array('exit_row', $seat['characteristics'] ?? []);
                                                                $seatPrice = $seat['price'] ?? 0;
                                                            @endphp
                                                            <div class="seat-wrapper" 
                                                                 data-bs-toggle="tooltip" 
                                                                 data-bs-placement="top"
                                                                 title="Seat {{ $seat['designator'] }}{{ $seatPrice > 0 ? ' - $' . number_format($seatPrice, 2) : '' }}{{ $isWindow ? ' (Window)' : '' }}{{ $isAisle ? ' (Aisle)' : '' }}{{ $hasExtraLegroom ? ' - Extra Legroom' : '' }}">
                                                                @if($seat['available'])
                                                                <button type="button"
                                                                        class="seat available-seat {{ $hasExtraLegroom ? 'extra-legroom' : '' }} {{ $isWindow ? 'window-seat' : '' }} {{ $isAisle ? 'aisle-seat' : '' }}"
                                                                        data-seat-id="{{ $seat['service_id'] ?? $seat['designator'] }}"
                                                                        data-designator="{{ $seat['designator'] }}"
                                                                        data-price="{{ $seatPrice }}"
                                                                        data-window="{{ $isWindow ? '1' : '0' }}"
                                                                        data-aisle="{{ $isAisle ? '1' : '0' }}"
                                                                        data-legroom="{{ $hasExtraLegroom ? '1' : '0' }}">
                                                                    <span class="seat-letter">{{ substr($seat['designator'], -1) }}</span>
                                                                    @if($seatPrice > 0)
                                                                    <span class="seat-price-indicator">$</span>
                                                                    @endif
                                                                </button>
                                                                @else
                                                                <div class="seat occupied">
                                                                    <span class="seat-letter">{{ substr($seat['designator'], -1) }}</span>
                                                                </div>
                                                                @endif
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                        @if(!$loop->last)
                                                        <div class="aisle-gap">
                                                            <span class="aisle-line"></span>
                                                        </div>
                                                        @endif
                                                        @endforeach
                                                    </div>
                                                    <div class="row-label">{{ $row['row_number'] }}</div>
                                                    @if($isExitRow)
                                                    <div class="exit-door right">
                                                        <span class="exit-sign">EXIT</span>
                                                    </div>
                                                    @endif
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Tail Section -->
                                        <div class="airplane-tail">
                                            <div class="tail-section">
                                                <i class="isax isax-airplane" style="transform: rotate(90deg);"></i>
                                            </div>
                                        </div>

                                        <!-- Wings (decorative) -->
                                        <div class="airplane-wing left-wing"></div>
                                        <div class="airplane-wing right-wing"></div>
                                    </div>
                                    </div><!-- End airplane-scroll-container -->

                                    <!-- Mobile Layout -->
                                    <div class="d-md-none">
                                        <div class="mobile-seat-scroll-container">
                                            <div class="mobile-seat-cards">
                                            @foreach($cabin['rows'] as $row)
                                            @php
                                                $isExitRow = false;
                                                foreach ($row['sections'] as $section) {
                                                    foreach ($section['seats'] as $seat) {
                                                        if (in_array('exit_row', $seat['characteristics'] ?? [])) {
                                                            $isExitRow = true;
                                                            break 2;
                                                        }
                                                    }
                                                }
                                            @endphp
                                            <div class="seat-row-card mb-2 {{ $isExitRow ? 'exit-row-card' : '' }}">
                                                <div class="card border {{ $isExitRow ? 'border-warning' : '' }}">
                                                    <div class="card-header py-2 d-flex align-items-center justify-content-between {{ $isExitRow ? 'bg-warning bg-opacity-10' : '' }}">
                                                        <h6 class="mb-0" style="font-size: 14px;">
                                                            Row {{ $row['row_number'] }}
                                                            @if($isExitRow)
                                                            <span class="badge bg-warning text-dark ms-2" style="font-size: 10px;">EXIT ROW</span>
                                                            @endif
                                                        </h6>
                                                        <small class="text-muted">Tap to select</small>
                                                    </div>
                                                    <div class="card-body p-3">
                                                        <div class="mobile-row-layout">
                                                            @foreach($row['sections'] as $sectionIndex => $section)
                                                            <div class="mobile-section {{ $loop->first ? 'left-section' : 'right-section' }}">
                                                                @foreach($section['seats'] as $seat)
                                                                @php
                                                                    $isWindow = str_contains($seat['position_in_cabin'] ?? '', 'window') || 
                                                                               in_array(substr($seat['designator'], -1), ['A', 'F', 'K']);
                                                                    $hasExtraLegroom = in_array('extra_legroom', $seat['characteristics'] ?? []) ||
                                                                                       in_array('exit_row', $seat['characteristics'] ?? []);
                                                                    $seatPrice = $seat['price'] ?? 0;
                                                                @endphp
                                                                <div class="mobile-seat-item">
                                                                    @if($seat['available'])
                                                                    <button type="button"
                                                                            class="seat available-seat mobile-seat {{ $hasExtraLegroom ? 'extra-legroom' : '' }}"
                                                                            data-seat-id="{{ $seat['service_id'] ?? $seat['designator'] }}"
                                                                            data-designator="{{ $seat['designator'] }}"
                                                                            data-price="{{ $seatPrice }}">
                                                                        <span class="seat-letter">{{ substr($seat['designator'], -1) }}</span>
                                                                    </button>
                                                                    <div class="mobile-seat-info">
                                                                        <span class="seat-name">{{ $seat['designator'] }}</span>
                                                                        @if($seatPrice > 0)
                                                                        <span class="seat-price">${{ number_format($seatPrice, 0) }}</span>
                                                                        @else
                                                                        <span class="seat-price free">Free</span>
                                                                        @endif
                                                                        @if($isWindow)
                                                                        <span class="seat-type"><i class="isax isax-sun-1"></i></span>
                                                                        @endif
                                                                    </div>
                                                                    @else
                                                                    <div class="seat occupied mobile-seat">
                                                                        <span class="seat-letter">{{ substr($seat['designator'], -1) }}</span>
                                                                    </div>
                                                                    <div class="mobile-seat-info">
                                                                        <span class="seat-name text-muted">{{ $seat['designator'] }}</span>
                                                                        <span class="seat-price text-muted">Taken</span>
                                                                    </div>
                                                                    @endif
                                                                </div>
                                                                @endforeach
                                                            </div>
                                                            @if(!$loop->last)
                                                            <div class="mobile-aisle">
                                                                <div class="aisle-divider"></div>
                                                                <span class="aisle-text">AISLE</span>
                                                                <div class="aisle-divider"></div>
                                                            </div>
                                                            @endif
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                            </div>
                                        </div><!-- End mobile-seat-scroll-container -->
                                    </div>
                                </div>
                                @empty
                                <div class="alert alert-warning d-flex align-items-center">
                                    <i class="isax isax-warning-2 fs-4 me-3"></i>
                                    <div>
                                        <strong>No Seat Map Available</strong>
                                        <p class="mb-0 mt-1">This airline does not provide a digital seat map. You can select seats on the airline website after booking.</p>
                                    </div>
                                </div>
                                @endforelse

                                <!-- Action Buttons -->
                                <form action="{{ route('flight-seat-selection.save') }}" method="POST" id="seatSelectionForm2" style="margin-top: 20px;">
                                    @csrf
                                    <input type="hidden" name="selected_seats" id="selectedSeatsInput2" value="[]">

                                    @if($errors->has('seats'))
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <strong>Seat Selection Error:</strong>
                                        {{ $errors->first('seats') }}
                                    </div>
                                    @endif

                                    <div class="d-flex gap-2">
                                        <a href="{{ route('flight-details', ['provider' => $provider, 'flightId' => $flight['id']]) }}" class="btn btn-outline-primary btn-lg flex-grow-1">
                                            <i class="isax isax-arrow-left-3 me-2"></i>
                                            Back
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-lg flex-grow-1" id="skipSeatsBtn">
                                            Skip Seat Selection
                                        </button>
                                        <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                            @if(!empty($isRoundTrip) && ($roundTripLeg ?? 'outbound') === 'outbound')
                                                Continue to Return Flight
                                            @else
                                                Continue to Booking
                                            @endif
                                            <i class="isax isax-arrow-right-3 ms-2"></i>
                                        </button>
                                    </div>
                                </form>

                                <!-- Seat Selection Script -->
                                <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const totalPassengers = {{ $totalPassengers }};
                                    const selectedSeats = [];
                                    const form = document.getElementById('seatSelectionForm');
                                    const seatButtons = document.querySelectorAll('.available-seat');
                                    const summary = document.getElementById('selectedSeatsSummary');
                                    const seatsInput = document.getElementById('selectedSeatsInput');
                                    const skipBtn = document.getElementById('skipSeatsBtn');
                                    const seatCountBadge = document.getElementById('seatCountBadge');

                                    // Initialize tooltips
                                    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                                    tooltipTriggerList.map(function (tooltipTriggerEl) {
                                        return new bootstrap.Tooltip(tooltipTriggerEl);
                                    });

                                    // Handle seat clicks
                                    seatButtons.forEach(btn => {
                                        btn.addEventListener('click', function(e) {
                                            e.preventDefault();

                                            const seat = {
                                                service_id: this.dataset.seatId,
                                                designator: this.dataset.designator,
                                                price: parseFloat(this.dataset.price) || 0,
                                                isWindow: this.dataset.window === '1',
                                                isAisle: this.dataset.aisle === '1',
                                                hasExtraLegroom: this.dataset.legroom === '1'
                                            };

                                            // Check if seat already selected
                                            const existingIndex = selectedSeats.findIndex(s => s.service_id === seat.service_id);

                                            if (existingIndex > -1) {
                                                // Deselect
                                                selectedSeats.splice(existingIndex, 1);
                                                this.classList.remove('selected');
                                                
                                                // Add pulse animation on deselect
                                                this.classList.add('deselect-pulse');
                                                setTimeout(() => this.classList.remove('deselect-pulse'), 300);
                                            } else {
                                                // Only allow selecting required number of seats
                                                if (selectedSeats.length < totalPassengers) {
                                                    selectedSeats.push(seat);
                                                    this.classList.add('selected');
                                                    
                                                    // Add bounce animation on select
                                                    this.classList.add('select-bounce');
                                                    setTimeout(() => this.classList.remove('select-bounce'), 400);
                                                } else {
                                                    // Shake animation on error
                                                    this.classList.add('shake-error');
                                                    setTimeout(() => this.classList.remove('shake-error'), 500);
                                                    
                                                    // Show toast notification
                                                    showToast(`Maximum ${totalPassengers} seat(s) allowed`, 'warning');
                                                }
                                            }

                                            updateSummary();
                                        });
                                    });

                                    // Toast notification function
                                    function showToast(message, type = 'info') {
                                        const toastContainer = document.getElementById('seatToastContainer') || createToastContainer();
                                        const toast = document.createElement('div');
                                        toast.className = `seat-toast ${type}`;
                                        toast.innerHTML = `<i class="isax isax-${type === 'warning' ? 'warning-2' : 'info-circle'} me-2"></i>${message}`;
                                        toastContainer.appendChild(toast);
                                        
                                        setTimeout(() => toast.classList.add('show'), 100);
                                        setTimeout(() => {
                                            toast.classList.remove('show');
                                            setTimeout(() => toast.remove(), 300);
                                        }, 3000);
                                    }

                                    function createToastContainer() {
                                        const container = document.createElement('div');
                                        container.id = 'seatToastContainer';
                                        container.className = 'seat-toast-container';
                                        document.body.appendChild(container);
                                        return container;
                                    }

                                    // Update summary display
                                    function updateSummary() {
                                        seatsInput.value = JSON.stringify(selectedSeats);
                                        
                                        // Update both form inputs
                                        const seatsInput2 = document.getElementById('selectedSeatsInput2');
                                        if (seatsInput2) {
                                            seatsInput2.value = JSON.stringify(selectedSeats);
                                        }
                                        
                                        const baseFare = {{ $flight['raw_price'] ?? 0 }};
                                        let totalSeatCharges = 0;

                                        // Update seat count badge
                                        if (seatCountBadge) {
                                            seatCountBadge.textContent = `${selectedSeats.length} / ${totalPassengers}`;
                                            seatCountBadge.className = selectedSeats.length === totalPassengers 
                                                ? 'badge bg-success ms-2' 
                                                : 'badge bg-primary ms-2';
                                        }

                                        if (selectedSeats.length > 0) {
                                            let html = '<div class="selected-seats-list">';

                                            selectedSeats.forEach((seat, idx) => {
                                                const passType = idx < {{ $searchParams['adults'] ?? 1 }} ? 'Adult' : (idx < ({{ $searchParams['adults'] ?? 1 }} + {{ $searchParams['children'] ?? 0 }}) ? 'Child' : 'Infant');
                                                totalSeatCharges += seat.price;
                                                
                                                html += `
                                                    <div class="selected-seat-item">
                                                        <div class="seat-badge">
                                                            <span class="seat-designator">${seat.designator}</span>
                                                        </div>
                                                        <div class="seat-details">
                                                            <span class="passenger-type">${passType}</span>
                                                            <div class="seat-features">
                                                                ${seat.isWindow ? '<span class="feature-tag"><i class="isax isax-sun-1"></i> Window</span>' : ''}
                                                                ${seat.isAisle ? '<span class="feature-tag"><i class="isax isax-routing"></i> Aisle</span>' : ''}
                                                                ${seat.hasExtraLegroom ? '<span class="feature-tag legroom"><i class="isax isax-maximize-2"></i> Extra Legroom</span>' : ''}
                                                            </div>
                                                        </div>
                                                        <div class="seat-cost">
                                                            ${seat.price > 0 ? '<span class="price">$' + seat.price.toFixed(2) + '</span>' : '<span class="free">Free</span>'}
                                                        </div>
                                                    </div>
                                                `;
                                            });

                                            html += '</div>';
                                            
                                            if (totalSeatCharges > 0) {
                                                html += `
                                                    <div class="seat-charges-total mt-3 pt-2 border-top">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="text-muted">Total Seat Charges</span>
                                                            <strong class="text-primary">$${totalSeatCharges.toFixed(2)}</strong>
                                                        </div>
                                                    </div>
                                                `;
                                            }

                                            if (selectedSeats.length < totalPassengers) {
                                                html += `
                                                    <div class="seats-remaining mt-2">
                                                        <small class="text-warning">
                                                            <i class="isax isax-info-circle me-1"></i>
                                                            ${totalPassengers - selectedSeats.length} more seat(s) needed
                                                        </small>
                                                    </div>
                                                `;
                                            } else {
                                                html += `
                                                    <div class="seats-complete mt-2">
                                                        <small class="text-success">
                                                            <i class="isax isax-tick-circle me-1"></i>
                                                            All seats selected!
                                                        </small>
                                                    </div>
                                                `;
                                            }

                                            summary.innerHTML = html;
                                        } else {
                                            summary.innerHTML = `
                                                <div class="text-center text-muted py-2">
                                                    <i class="isax isax-airplane fs-3 d-block mb-2 opacity-50"></i>
                                                    <p class="mb-0" style="font-size: 12px;">Click on seats to select</p>
                                                </div>
                                            `;
                                            totalSeatCharges = 0;
                                        }

                                        // Update Price Summary sidebar
                                        const seatChargeAmount = document.getElementById('seatChargeAmount');
                                        const totalPerPassenger = document.getElementById('totalPerPassenger');
                                        const grandTotal = document.getElementById('grandTotal');

                                        if (seatChargeAmount) {
                                            seatChargeAmount.textContent = '$' + totalSeatCharges.toFixed(2);
                                        }

                                        if (totalPerPassenger) {
                                            const totalPerPerson = baseFare + (totalSeatCharges / Math.max(selectedSeats.length, 1));
                                            totalPerPassenger.textContent = '$' + totalPerPerson.toFixed(2);
                                        }

                                        if (grandTotal) {
                                            const total = (baseFare + totalSeatCharges) * {{ $totalPassengers }};
                                            grandTotal.textContent = '$' + total.toFixed(2);
                                        }
                                    }

                                    // Handle group recommendations
                                    document.querySelectorAll('.select-group-btn').forEach(btn => {
                                        btn.addEventListener('click', function(e) {
                                            e.preventDefault();
                                            
                                            // Clear existing selections visually
                                            document.querySelectorAll('.seat.selected').forEach(s => s.classList.remove('selected'));
                                            
                                            const groupSeats = JSON.parse(this.dataset.seats);
                                            selectedSeats.length = 0; // Clear existing

                                            groupSeats.forEach(seat => {
                                                selectedSeats.push({
                                                    service_id: seat.service_id || seat.designator,
                                                    designator: seat.designator,
                                                    price: parseFloat(seat.price) || 0,
                                                    isWindow: false,
                                                    isAisle: false,
                                                    hasExtraLegroom: false
                                                });

                                                // Mark seat as selected
                                                const seatBtn = document.querySelector(`[data-designator="${seat.designator}"]`);
                                                if (seatBtn) {
                                                    seatBtn.classList.add('selected');
                                                }
                                            });

                                            updateSummary();
                                            showToast('Group seats selected!', 'info');
                                            document.querySelector('.cabin-section').scrollIntoView({ behavior: 'smooth' });
                                        });
                                    });

                                    // Handle skip seats
                                    if (skipBtn) {
                                        skipBtn.addEventListener('click', function() {
                                            if (confirm('Are you sure you want to skip seat selection? You can choose your seats on the airline website after booking.')) {
                                                const skipForm = document.createElement('form');
                                                skipForm.method = 'POST';
                                                skipForm.action = '{{ route("flight-seat-selection.save") }}';
                                                skipForm.innerHTML = `
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="skip_seats" value="1">
                                                `;
                                                document.body.appendChild(skipForm);
                                                skipForm.submit();
                                            }
                                        });
                                    }
                                });
                                </script>

                                <style>
                                    /* ========================================
                                       SEAT SELECTION - AIRPLANE STYLE LAYOUT
                                       ======================================== */

                                    /* Scroll Hint */
                                    .seat-map-scroll-hint {
                                        padding: 8px;
                                        background: rgba(var(--bs-primary-rgb), 0.05);
                                        border-radius: 8px;
                                        color: var(--bs-primary);
                                    }
                                    
                                    .seat-map-scroll-hint i {
                                        animation: scrollBounce 2s ease-in-out infinite;
                                    }
                                    
                                    @keyframes scrollBounce {
                                        0%, 100% { transform: translateY(0); }
                                        50% { transform: translateY(-4px); }
                                    }

                                    /* Scrollable Airplane Container */
                                    .airplane-scroll-container {
                                        max-height: 420px;
                                        overflow-y: auto;
                                        overflow-x: hidden;
                                        border-radius: 12px;
                                        background: #f8fafc;
                                        border: 1px solid #e9ecef;
                                        /* Custom scrollbar */
                                        scrollbar-width: thin;
                                        scrollbar-color: var(--bs-primary) #e9ecef;
                                    }
                                    
                                    .airplane-scroll-container::-webkit-scrollbar {
                                        width: 8px;
                                    }
                                    
                                    .airplane-scroll-container::-webkit-scrollbar-track {
                                        background: #e9ecef;
                                        border-radius: 4px;
                                    }
                                    
                                    .airplane-scroll-container::-webkit-scrollbar-thumb {
                                        background: var(--bs-primary);
                                        border-radius: 4px;
                                    }
                                    
                                    .airplane-scroll-container::-webkit-scrollbar-thumb:hover {
                                        background: #0056b3;
                                    }
                                    
                                    /* Mobile scroll container */
                                    .mobile-seat-scroll-container {
                                        max-height: 450px;
                                        overflow-y: auto;
                                        padding-right: 5px;
                                        scrollbar-width: thin;
                                        scrollbar-color: var(--bs-primary) #e9ecef;
                                    }
                                    
                                    .mobile-seat-scroll-container::-webkit-scrollbar {
                                        width: 6px;
                                    }
                                    
                                    .mobile-seat-scroll-container::-webkit-scrollbar-track {
                                        background: #e9ecef;
                                        border-radius: 3px;
                                    }
                                    
                                    .mobile-seat-scroll-container::-webkit-scrollbar-thumb {
                                        background: var(--bs-primary);
                                        border-radius: 3px;
                                    }

                                    /* Seat Legend Styles */
                                    .seat-legend-container {
                                        border: 1px solid #e9ecef;
                                        border-radius: 12px;
                                        overflow: hidden;
                                    }
                                    
                                    .legend-item {
                                        padding: 4px 8px;
                                    }
                                    
                                    .legend-seat {
                                        width: 28px;
                                        height: 32px;
                                        border-radius: 6px 6px 4px 4px;
                                        display: inline-flex;
                                        align-items: center;
                                        justify-content: center;
                                        position: relative;
                                        border: 2px solid;
                                    }
                                    
                                    .legend-seat::before {
                                        content: '';
                                        position: absolute;
                                        top: 2px;
                                        left: 50%;
                                        transform: translateX(-50%);
                                        width: 60%;
                                        height: 4px;
                                        background: rgba(255,255,255,0.5);
                                        border-radius: 2px;
                                    }
                                    
                                    .legend-seat.available {
                                        background: linear-gradient(180deg, #b8e986 0%, #7cb342 100%);
                                        border-color: #689f38;
                                    }
                                    
                                    .legend-seat.occupied {
                                        background: linear-gradient(180deg, #90a4ae 0%, #607d8b 100%);
                                        border-color: #546e7a;
                                    }
                                    
                                    .legend-seat.extra-legroom {
                                        background: linear-gradient(180deg, #ffe082 0%, #ffc107 100%);
                                        border-color: #ffa000;
                                    }
                                    
                                    .legend-seat.selected {
                                        background: linear-gradient(180deg, #64b5f6 0%, #1976d2 100%);
                                        border-color: #1565c0;
                                    }
                                    
                                    .legend-seat.exit-row {
                                        background: linear-gradient(180deg, #ef9a9a 0%, #e57373 100%);
                                        border-color: #d32f2f;
                                    }
                                    
                                    .legend-label {
                                        font-size: 12px;
                                        color: #555;
                                        font-weight: 500;
                                    }

                                    /* Cabin Section */
                                    .cabin-section {
                                        background: white;
                                        border-radius: 16px;
                                        overflow: hidden;
                                        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
                                    }
                                    
                                    .cabin-header {
                                        padding: 16px 20px;
                                        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                                        border-bottom: 1px solid #e0e0e0;
                                    }
                                    
                                    .cabin-icon {
                                        width: 36px;
                                        height: 36px;
                                        background: white;
                                        border-radius: 10px;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                                    }

                                    /* Airplane Body Design - Compact Version */
                                    .airplane-body {
                                        position: relative;
                                        background: linear-gradient(180deg, #f0f4f8 0%, #e8eef3 100%);
                                        border-radius: 60px 60px 15px 15px;
                                        padding: 15px;
                                        margin: 30px auto 10px;
                                        max-width: 380px;
                                        border: 2px solid #d0d8e0;
                                        transform: scale(0.9);
                                        transform-origin: top center;
                                    }
                                    
                                    .airplane-nose {
                                        position: absolute;
                                        top: -30px;
                                        left: 50%;
                                        transform: translateX(-50%);
                                        width: 90px;
                                        height: 35px;
                                        background: linear-gradient(180deg, #e0e8f0 0%, #d0d8e0 100%);
                                        border-radius: 50% 50% 0 0;
                                        border: 2px solid #d0d8e0;
                                        border-bottom: none;
                                    }
                                    
                                    .nose-tip {
                                        position: absolute;
                                        top: -10px;
                                        left: 50%;
                                        transform: translateX(-50%);
                                        width: 30px;
                                        height: 14px;
                                        background: linear-gradient(180deg, #d0d8e0 0%, #c0c8d0 100%);
                                        border-radius: 50% 50% 0 0;
                                    }
                                    
                                    .cockpit-windows {
                                        position: absolute;
                                        bottom: 6px;
                                        left: 50%;
                                        transform: translateX(-50%);
                                        display: flex;
                                        gap: 10px;
                                    }
                                    
                                    .cockpit-windows span {
                                        width: 14px;
                                        height: 8px;
                                        background: linear-gradient(180deg, #64b5f6 0%, #1976d2 100%);
                                        border-radius: 50%;
                                        border: 1px solid #1565c0;
                                    }
                                    
                                    .airplane-tail {
                                        text-align: center;
                                        padding: 8px 0 3px;
                                        color: #90a4ae;
                                        font-size: 14px;
                                    }
                                    
                                    .airplane-wing {
                                        position: absolute;
                                        top: 40%;
                                        width: 45px;
                                        height: 15px;
                                        background: linear-gradient(180deg, #d0d8e0 0%, #b0b8c0 100%);
                                        border: 1px solid #a0a8b0;
                                    }
                                    
                                    .airplane-wing.left-wing {
                                        left: -55px;
                                        border-radius: 10px 0 0 10px;
                                        transform: skewY(-5deg);
                                    }
                                    
                                    .airplane-wing.right-wing {
                                        right: -55px;
                                        border-radius: 0 10px 10px 0;
                                        transform: skewY(5deg);
                                    }

                                    /* Airplane Cabin Interior */
                                    .airplane-cabin {
                                        background: #f8fafc;
                                        border-radius: 8px;
                                        padding: 15px 10px;
                                        margin-top: 30px;
                                    }
                                    
                                    /* Column Headers */
                                    .column-headers {
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        padding: 6px 0 8px;
                                        border-bottom: 1px dashed #d0d0d0;
                                        margin-bottom: 8px;
                                    }
                                    
                                    .row-label-header {
                                        min-width: 26px;
                                    }
                                    
                                    .columns-container {
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        gap: 3px;
                                    }
                                    
                                    .column-section {
                                        display: flex;
                                        gap: 3px;
                                    }
                                    
                                    .column-letter {
                                        width: 30px;
                                        text-align: center;
                                        font-size: 10px;
                                        font-weight: 600;
                                        color: #666;
                                    }
                                    
                                    .aisle-header {
                                        width: 20px;
                                        text-align: center;
                                    }

                                    /* Seat Map Grid */
                                    .seat-map-grid {
                                        display: flex;
                                        flex-direction: column;
                                        gap: 6px;
                                    }

                                    /* Seat Row */
                                    .seat-row {
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        gap: 4px;
                                        padding: 4px 0;
                                        position: relative;
                                    }
                                    
                                    .seat-row.exit-row-indicator {
                                        background: linear-gradient(90deg, transparent 0%, rgba(255,193,7,0.1) 20%, rgba(255,193,7,0.1) 80%, transparent 100%);
                                        margin: 8px 0;
                                        padding: 8px 0;
                                    }
                                    
                                    .exit-door {
                                        position: absolute;
                                        top: 50%;
                                        transform: translateY(-50%);
                                        background: #ffc107;
                                        padding: 2px 6px;
                                        border-radius: 3px;
                                        font-size: 8px;
                                        font-weight: 700;
                                        color: #333;
                                    }
                                    
                                    .exit-door.left { left: -40px; }
                                    .exit-door.right { right: -40px; }

                                    .row-label {
                                        min-width: 26px;
                                        text-align: center;
                                        font-size: 10px;
                                        font-weight: 600;
                                        color: #888;
                                    }

                                    .sections-container {
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        gap: 3px;
                                    }

                                    .section-block {
                                        display: flex;
                                        gap: 3px;
                                        align-items: center;
                                    }
                                    
                                    .aisle-gap {
                                        width: 20px;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                    }
                                    
                                    .aisle-line {
                                        width: 100%;
                                        height: 2px;
                                        background: repeating-linear-gradient(90deg, #ccc, #ccc 4px, transparent 4px, transparent 8px);
                                    }

                                    /* Individual Seat Styling - Compact */
                                    .seat-wrapper {
                                        position: relative;
                                    }
                                    
                                    .seat {
                                        width: 30px;
                                        height: 34px;
                                        border-radius: 6px 6px 4px 4px;
                                        border: 2px solid;
                                        cursor: pointer;
                                        display: flex;
                                        flex-direction: column;
                                        align-items: center;
                                        justify-content: center;
                                        transition: all 0.2s ease;
                                        position: relative;
                                        padding: 0;
                                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                    }
                                    
                                    /* Seat back rest effect */
                                    .seat::before {
                                        content: '';
                                        position: absolute;
                                        top: 2px;
                                        left: 50%;
                                        transform: translateX(-50%);
                                        width: 70%;
                                        height: 4px;
                                        background: rgba(255,255,255,0.4);
                                        border-radius: 2px;
                                    }
                                    
                                    .seat-letter {
                                        font-size: 11px;
                                        font-weight: 700;
                                        color: white;
                                        text-shadow: 0 1px 1px rgba(0,0,0,0.2);
                                    }
                                    
                                    .seat-price-indicator {
                                        position: absolute;
                                        bottom: 2px;
                                        right: 2px;
                                        font-size: 8px;
                                        color: rgba(255,255,255,0.8);
                                    }

                                    /* Available Seat */
                                    .seat.available-seat {
                                        background: linear-gradient(180deg, #b8e986 0%, #7cb342 100%);
                                        border-color: #689f38;
                                    }
                                    
                                    .seat.available-seat:hover {
                                        transform: translateY(-2px);
                                        box-shadow: 0 4px 8px rgba(124, 179, 66, 0.4);
                                        background: linear-gradient(180deg, #c5f29a 0%, #8bc34a 100%);
                                    }

                                    /* Occupied Seat */
                                    .seat.occupied {
                                        background: linear-gradient(180deg, #90a4ae 0%, #607d8b 100%);
                                        border-color: #546e7a;
                                        cursor: not-allowed;
                                        opacity: 0.7;
                                    }

                                    /* Selected Seat */
                                    .seat.selected {
                                        background: linear-gradient(180deg, #64b5f6 0%, #1976d2 100%);
                                        border-color: #1565c0;
                                        transform: translateY(-2px);
                                        box-shadow: 0 4px 12px rgba(25, 118, 210, 0.4);
                                    }

                                    /* Extra Legroom Seat */
                                    .seat.extra-legroom {
                                        background: linear-gradient(180deg, #ffe082 0%, #ffc107 100%);
                                        border-color: #ffa000;
                                    }
                                    
                                    .seat.extra-legroom:hover {
                                        background: linear-gradient(180deg, #ffecb3 0%, #ffd54f 100%);
                                    }
                                    
                                    .seat.extra-legroom.selected {
                                        background: linear-gradient(180deg, #64b5f6 0%, #1976d2 100%);
                                        border-color: #1565c0;
                                    }

                                    /* Window/Aisle indicators */
                                    .seat.window-seat::after,
                                    .seat.aisle-seat::after {
                                        content: '';
                                        position: absolute;
                                        bottom: -4px;
                                        width: 6px;
                                        height: 3px;
                                        border-radius: 3px;
                                    }

                                    /* Animation Classes */
                                    .seat.select-bounce {
                                        animation: selectBounce 0.4s ease;
                                    }
                                    
                                    .seat.deselect-pulse {
                                        animation: deselectPulse 0.3s ease;
                                    }
                                    
                                    .seat.shake-error {
                                        animation: shakeError 0.5s ease;
                                    }
                                    
                                    @keyframes selectBounce {
                                        0%, 100% { transform: translateY(-2px); }
                                        50% { transform: translateY(-8px); }
                                    }
                                    
                                    @keyframes deselectPulse {
                                        0% { transform: scale(1.1); }
                                        100% { transform: scale(1); }
                                    }
                                    
                                    @keyframes shakeError {
                                        0%, 100% { transform: translateX(0); }
                                        25% { transform: translateX(-4px); }
                                        75% { transform: translateX(4px); }
                                    }

                                    /* Selected Seats Summary */
                                    .selected-seats-list {
                                        display: flex;
                                        flex-direction: column;
                                        gap: 10px;
                                    }
                                    
                                    .selected-seat-item {
                                        display: flex;
                                        align-items: center;
                                        padding: 12px;
                                        background: #f8f9fa;
                                        border-radius: 10px;
                                        border: 1px solid #e9ecef;
                                        transition: all 0.2s;
                                    }
                                    
                                    .selected-seat-item:hover {
                                        background: #f0f4f8;
                                    }
                                    
                                    .seat-badge {
                                        width: 44px;
                                        height: 44px;
                                        background: linear-gradient(135deg, var(--bs-primary), #0056b3);
                                        border-radius: 10px;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        margin-right: 14px;
                                        box-shadow: 0 3px 8px rgba(0, 123, 255, 0.3);
                                    }
                                    
                                    .seat-designator {
                                        color: white;
                                        font-weight: 700;
                                        font-size: 15px;
                                    }
                                    
                                    .seat-details {
                                        flex: 1;
                                    }
                                    
                                    .passenger-type {
                                        font-weight: 600;
                                        color: #333;
                                        font-size: 14px;
                                    }
                                    
                                    .seat-features {
                                        display: flex;
                                        gap: 6px;
                                        margin-top: 4px;
                                        flex-wrap: wrap;
                                    }
                                    
                                    .feature-tag {
                                        font-size: 10px;
                                        padding: 2px 6px;
                                        background: #e9ecef;
                                        border-radius: 4px;
                                        color: #666;
                                        display: inline-flex;
                                        align-items: center;
                                        gap: 3px;
                                    }
                                    
                                    .feature-tag.legroom {
                                        background: #fff3cd;
                                        color: #856404;
                                    }
                                    
                                    .seat-cost .price {
                                        font-weight: 600;
                                        color: var(--bs-primary);
                                        font-size: 14px;
                                    }
                                    
                                    .seat-cost .free {
                                        font-weight: 500;
                                        color: #28a745;
                                        font-size: 14px;
                                    }

                                    /* Toast Notifications */
                                    .seat-toast-container {
                                        position: fixed;
                                        top: 20px;
                                        right: 20px;
                                        z-index: 9999;
                                        display: flex;
                                        flex-direction: column;
                                        gap: 10px;
                                    }
                                    
                                    .seat-toast {
                                        padding: 12px 20px;
                                        background: white;
                                        border-radius: 8px;
                                        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
                                        display: flex;
                                        align-items: center;
                                        font-size: 13px;
                                        transform: translateX(100%);
                                        opacity: 0;
                                        transition: all 0.3s ease;
                                    }
                                    
                                    .seat-toast.show {
                                        transform: translateX(0);
                                        opacity: 1;
                                    }
                                    
                                    .seat-toast.warning {
                                        border-left: 4px solid #ffc107;
                                    }
                                    
                                    .seat-toast.info {
                                        border-left: 4px solid var(--bs-primary);
                                    }

                                    /* Mobile Layout */
                                    .mobile-seat-cards {
                                        display: flex;
                                        flex-direction: column;
                                        gap: 12px;
                                    }
                                    
                                    .seat-row-card.exit-row-card .card {
                                        border-color: #ffc107 !important;
                                    }
                                    
                                    .mobile-row-layout {
                                        display: flex;
                                        align-items: stretch;
                                        justify-content: center;
                                        gap: 10px;
                                    }
                                    
                                    .mobile-section {
                                        display: flex;
                                        flex-direction: column;
                                        gap: 10px;
                                    }
                                    
                                    .mobile-aisle {
                                        display: flex;
                                        flex-direction: column;
                                        align-items: center;
                                        justify-content: center;
                                        padding: 0 8px;
                                    }
                                    
                                    .aisle-divider {
                                        width: 2px;
                                        flex: 1;
                                        background: repeating-linear-gradient(180deg, #ccc, #ccc 4px, transparent 4px, transparent 8px);
                                    }
                                    
                                    .aisle-text {
                                        font-size: 9px;
                                        color: #999;
                                        font-weight: 600;
                                        writing-mode: vertical-rl;
                                        text-orientation: mixed;
                                        padding: 8px 0;
                                    }
                                    
                                    .mobile-seat-item {
                                        display: flex;
                                        flex-direction: column;
                                        align-items: center;
                                        gap: 4px;
                                    }
                                    
                                    .mobile-seat-info {
                                        text-align: center;
                                        font-size: 10px;
                                    }
                                    
                                    .mobile-seat-info .seat-name {
                                        display: block;
                                        font-weight: 600;
                                    }
                                    
                                    .mobile-seat-info .seat-price {
                                        color: var(--bs-primary);
                                        font-weight: 500;
                                    }
                                    
                                    .mobile-seat-info .seat-price.free {
                                        color: #28a745;
                                    }
                                    
                                    .mobile-seat-info .seat-type {
                                        color: #ffc107;
                                    }
                                    
                                    .mobile-seat {
                                        width: 44px !important;
                                        height: 48px !important;
                                    }

                                    /* Responsive Adjustments */
                                    @media (max-width: 1200px) {
                                        .seat {
                                            width: 32px;
                                            height: 36px;
                                        }
                                        
                                        .seat-letter {
                                            font-size: 11px;
                                        }
                                        
                                        .column-letter {
                                            width: 32px;
                                            font-size: 10px;
                                        }
                                        
                                        .airplane-body {
                                            max-width: 420px;
                                        }
                                    }
                                    
                                    @media (max-width: 992px) {
                                        .seat {
                                            width: 30px;
                                            height: 34px;
                                        }
                                        
                                        .row-label {
                                            min-width: 28px;
                                            font-size: 11px;
                                        }
                                        
                                        .column-letter {
                                            width: 30px;
                                        }
                                        
                                        .airplane-wing {
                                            display: none;
                                        }
                                        
                                        .airplane-body {
                                            max-width: 380px;
                                        }
                                    }
                                    
                                    @media (max-width: 768px) {
                                        .airplane-body,
                                        .airplane-nose,
                                        .airplane-tail,
                                        .airplane-wing,
                                        .column-headers {
                                            display: none;
                                        }
                                        
                                        .airplane-cabin {
                                            margin-top: 0;
                                        }
                                        
                                        .legend-seat {
                                            width: 24px;
                                            height: 28px;
                                        }
                                        
                                        .legend-label {
                                            font-size: 11px;
                                        }
                                        
                                        .selected-seat-item {
                                            padding: 10px;
                                        }
                                        
                                        .seat-badge {
                                            width: 38px;
                                            height: 38px;
                                            margin-right: 10px;
                                        }
                                        
                                        .seat-designator {
                                            font-size: 13px;
                                        }
                                    }
                                    
                                    @media (max-width: 576px) {
                                        .mobile-seat {
                                            width: 40px !important;
                                            height: 44px !important;
                                        }
                                        
                                        .mobile-row-layout {
                                            gap: 8px;
                                        }
                                        
                                        .cabin-header {
                                            padding: 12px 15px;
                                        }
                                    }
                                    
                                    @media (max-width: 480px) {
                                        .mobile-seat {
                                            width: 36px !important;
                                            height: 40px !important;
                                        }
                                        
                                        .seat-legend-container .d-flex {
                                            gap: 8px !important;
                                        }
                                        
                                        .legend-seat {
                                            width: 22px;
                                            height: 26px;
                                        }
                                        
                                        .legend-label {
                                            font-size: 10px;
                                        }
                                    }
                                </style>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="card sticky-top">
                        <div class="card-header bg-white border-bottom py-2">
                            <h6 class="mb-0" style="font-size: 13px;">Price Summary</h6>
                        </div>
                        <div class="card-body p-2" style="font-size: 12px;">
                            <div class="mb-2">
                                <h6 class="d-flex justify-content-between mb-0" style="font-size: 11px;">
                                    <span>Base Fare</span>
                                    <span>${{ number_format($flight['raw_price'] ?? 0, 2) }}</span>
                                </h6>
                            </div>
                            @if(!$noSeatMapMessage && !empty($processedCabins))
                            <div class="mb-2">
                                <h6 class="d-flex justify-content-between mb-0" style="font-size: 11px;">
                                    <span>Seat Charges</span>
                                    <span id="seatChargeAmount">$0.00</span>
                                </h6>
                                <small class="text-muted" style="font-size: 10px;">Selected seats pricing</small>
                            </div>
                            @endif
                            <hr class="my-1">
                            <div class="mb-1">
                                <h6 class="d-flex justify-content-between text-primary mb-0" style="font-size: 12px;">
                                    <span>Total per Passenger</span>
                                    <span id="totalPerPassenger">${{ number_format($flight['raw_price'] ?? 0, 2) }}</span>
                                </h6>
                            </div>
                            <small class="text-muted" style="font-size: 10px;">x {{ $totalPassengers }} passenger{{ $totalPassengers != 1 ? 's' : '' }} = <strong id="grandTotal">${{ number_format(($flight['raw_price'] ?? 0) * $totalPassengers, 2) }}</strong></small>
                        </div>
                    </div>

                    <!-- Important Info -->
                    <div class="card mt-2 border-0">
                        <div class="card-header bg-white border-bottom py-2">
                            <h6 class="mb-0" style="font-size: 12px;">Important Information</h6>
                        </div>
                        <div class="card-body p-2" style="font-size: 11px;">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="isax isax-info-circle text-primary me-2"></i>
                                    <small>Seat selection is optional. You can skip this step.</small>
                                </li>
                                <li class="mb-2">
                                    <i class="isax isax-info-circle text-primary me-2"></i>
                                    <small>Premium seats (extra legroom) may have additional charges.</small>
                                </li>
                                <li class="mb-2">
                                    <i class="isax isax-info-circle text-primary me-2"></i>
                                    <small>You can modify seat selection after booking.</small>
                                </li>
                                <li class="mb-2">
                                    <i class="isax isax-info-circle text-primary me-2"></i>
                                    <small>Children cannot sit in exit row seats.</small>
                                </li>
                                <li>
                                    <i class="isax isax-info-circle text-primary me-2"></i>
                                    <small>Infants typically sit on parent's lap and don't require separate seats.</small>
                                </li>
                            </ul>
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
