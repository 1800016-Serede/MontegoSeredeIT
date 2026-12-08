<?php $page="flight-seat-selection";?>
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
                    <h2 class="breadcrumb-title mb-2">Select Your Seats</h2>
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
    <div class="content content-two">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card checkout-card shadow-sm">
                        <div class="card-header bg-white border-bottom py-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <h5 class="mb-0 d-flex align-items-center">
                                    <i class="isax isax-airplane text-primary me-2"></i>
                                    Select Your Seats
                                </h5>
                                <span class="badge bg-primary bg-opacity-10 text-primary">
                                    {{ $totalPassengers }} {{ $totalPassengers == 1 ? 'Seat' : 'Seats' }} Needed
                                </span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <!-- Flight Summary -->
                            <div class="flight-summary-card mb-4">
                                <div class="row align-items-center g-3">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <div class="flight-icon me-3">
                                                <i class="isax isax-airplane fs-4 text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Flight</small>
                                                <strong>{{ $flight['airline_name'] }}</strong>
                                                <span class="badge bg-secondary ms-1">{{ $flight['airline_code'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="route-display text-center">
                                            <div class="d-flex align-items-center justify-content-center">
                                                <span class="airport-code">{{ $flight['origin_code'] }}</span>
                                                <div class="route-line mx-3">
                                                    <i class="isax isax-arrow-right-1"></i>
                                                </div>
                                                <span class="airport-code">{{ $flight['destination_code'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-md-end">
                                        <small class="text-muted d-block">Passengers</small>
                                        <strong class="fs-5">{{ $totalPassengers }}</strong>
                                        <span class="text-muted">{{ $totalPassengers == 1 ? 'Passenger' : 'Passengers' }}</span>
                                    </div>
                                </div>
                            </div>

                            @if($noSeatMapMessage)
                                <!-- No Seat Map Available -->
                                <div class="no-seatmap-card text-center py-5">
                                    <div class="no-seatmap-icon mb-4">
                                        <i class="isax isax-airplane-square fs-1 text-muted opacity-50"></i>
                                    </div>
                                    <h5 class="mb-3">Seat Selection Unavailable</h5>
                                    <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">{{ $noSeatMapMessage }}</p>
                                    <div class="alert alert-info d-inline-flex align-items-center px-4">
                                        <i class="isax isax-info-circle me-2"></i>
                                        <small>You can select seats on the airline website after booking.</small>
                                    </div>
                                </div>
                                <div class="mt-4 d-flex gap-3">
                                    <a href="{{ route('flight-details', ['provider' => $provider, 'flightId' => $flight['id']]) }}" class="btn btn-outline-primary btn-lg flex-grow-1">
                                        <i class="isax isax-arrow-left-3 me-2"></i>
                                        Back
                                    </a>
                                    <a href="{{ route('flight-booking', ['provider' => $provider, 'flightId' => $flight['id']]) }}" class="btn btn-primary btn-lg flex-grow-1">
                                        Continue to Booking
                                        <i class="isax isax-arrow-right-3 ms-2"></i>
                                    </a>
                                </div>
                            @else
                                <!-- Seat Map Display -->
                                <form action="{{ route('flight-seat-selection.save') }}" method="POST" id="seatSelectionForm">
                                    @csrf
                                    
                                    <!-- Seat Legend -->
                                    <div class="seat-legend-container mb-3">
                                        <div class="d-flex flex-wrap justify-content-center gap-2 py-2 px-3 bg-light rounded-3">
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-seat available me-1"></span>
                                                <span class="legend-label">Available</span>
                                            </div>
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-seat occupied me-1"></span>
                                                <span class="legend-label">Occupied</span>
                                            </div>
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-seat extra-legroom me-1"></span>
                                                <span class="legend-label">Extra Legroom</span>
                                            </div>
                                            <div class="legend-item d-flex align-items-center">
                                                <span class="legend-seat selected me-1"></span>
                                                <span class="legend-label">Selected</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Side by Side Layout: Seat Map + Selected Seats -->
                                    <div class="row g-3 mb-4">
                                        <!-- Seat Map Column -->
                                        <div class="col-lg-7">
                                            <div id="seatMapContainer" class="seat-map-wrapper h-100">
                                                <div class="seat-map-header d-flex align-items-center justify-content-between mb-2">
                                                    <small class="text-muted fw-medium">
                                                        <i class="isax isax-airplane me-1"></i> Cabin Layout
                                                    </small>
                                                    <small class="text-muted">
                                                        <i class="isax isax-mouse me-1"></i> Scroll to view
                                                    </small>
                                                </div>
                                                <div class="seat-map-scrollable">
                                                    <div id="duffel-seatmap" class="duffel-seatmap-container"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Selected Seats Column -->
                                        <div class="col-lg-5">
                                            <div class="selected-seats-card h-100">
                                                <div class="card border-primary border-opacity-25 h-100">
                                                    <div class="card-header bg-primary bg-opacity-10 py-2">
                                                        <h6 class="mb-0 text-primary d-flex align-items-center" style="font-size: 14px;">
                                                            <i class="isax isax-tick-circle me-2"></i>
                                                            Selected Seats 
                                                            <span class="badge bg-primary ms-auto" id="seatCountBadge">0 / {{ $totalPassengers }}</span>
                                                        </h6>
                                                    </div>
                                                    <div class="card-body p-2 selected-seats-body">
                                                        <div id="selectedSeatsSummary">
                                                            <div class="text-center text-muted py-4">
                                                                <i class="isax isax-airplane fs-2 d-block mb-2 opacity-50"></i>
                                                                <p class="mb-0" style="font-size: 12px;">Click on seats to select</p>
                                                                <small class="text-muted">{{ $totalPassengers }} seat(s) needed</small>
                                                            </div>
                                                        </div>
                                                        <input type="hidden" name="selected_seats" id="selectedSeatsInput" value="[]">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-3">
                                        <a href="{{ route('flight-details', ['provider' => $provider, 'flightId' => $flight['id']]) }}" class="btn btn-outline-primary btn-lg flex-grow-1">
                                            <i class="isax isax-arrow-left-3 me-2"></i>
                                            Back
                                        </a>
                                        <button type="button" class="btn btn-secondary btn-lg" id="skipSeatsBtn">
                                            Skip
                                        </button>
                                        <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                            Continue to Booking
                                            <i class="isax isax-arrow-right-3 ms-2"></i>
                                        </button>
                                    </div>
                                </form>

                                <!-- Duffel Seat Selection Component Script -->
                                <script src="https://component.duffel.com/duffel-components.js"></script>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const totalPassengers = {{ $totalPassengers }};
                                        const baseFare = {{ $flight['raw_price'] ?? 0 }};
                                        
                                        // Initialize Duffel Seat Selection Component
                                        try {
                                            const duffelComponent = new window.DuffelComponents.SeatMapComponent({
                                                container: '#duffel-seatmap',
                                                seatMaps: @json($seatMaps),
                                                onSeatsSelected: function(selectedSeats) {
                                                    handleSeatsSelected(selectedSeats);
                                                }
                                            });
                                        } catch (e) {
                                            console.error('Failed to initialize Duffel seat map:', e);
                                            document.getElementById('duffel-seatmap').innerHTML = `
                                                <div class="alert alert-warning text-center py-4">
                                                    <i class="isax isax-warning-2 fs-2 d-block mb-2"></i>
                                                    <p class="mb-0">Unable to load seat map. Please try again or skip seat selection.</p>
                                                </div>
                                            `;
                                        }

                                        // Handle skip button
                                        document.getElementById('skipSeatsBtn').addEventListener('click', function() {
                                            if (confirm('Skip seat selection? You can choose seats on the airline website after booking.')) {
                                                const skipForm = document.createElement('form');
                                                skipForm.method = 'POST';
                                                skipForm.action = '{{ route("flight-seat-selection.save") }}';
                                                skipForm.innerHTML = `
                                                    @csrf
                                                    <input type="hidden" name="skip_seats" value="1">
                                                `;
                                                document.body.appendChild(skipForm);
                                                skipForm.submit();
                                            }
                                        });

                                        function handleSeatsSelected(selectedSeats) {
                                            const selectedArray = selectedSeats.map(seat => ({
                                                service_id: seat.service_id,
                                                designator: seat.designator || seat.cabin_class_name,
                                                price: parseFloat(seat.total_amount_value) || 0
                                            }));

                                            // Update hidden input
                                            document.getElementById('selectedSeatsInput').value = JSON.stringify(selectedArray);

                                            // Update seat count badge
                                            const seatCountBadge = document.getElementById('seatCountBadge');
                                            seatCountBadge.textContent = `${selectedArray.length} / ${totalPassengers}`;
                                            seatCountBadge.className = selectedArray.length === totalPassengers 
                                                ? 'badge bg-success ms-2' 
                                                : 'badge bg-primary ms-2';

                                            // Update summary display
                                            const summary = document.getElementById('selectedSeatsSummary');
                                            let totalSeatCharges = 0;

                                            if (selectedArray.length > 0) {
                                                let html = '<div class="selected-seats-list">';
                                                selectedArray.forEach((seat, idx) => {
                                                    const passType = idx < {{ $searchParams['adults'] ?? 1 }} ? 'Adult' : 
                                                        (idx < ({{ $searchParams['adults'] ?? 1 }} + {{ $searchParams['children'] ?? 0 }}) ? 'Child' : 'Infant');
                                                    totalSeatCharges += seat.price;
                                                    
                                                    html += `
                                                        <div class="selected-seat-item">
                                                            <div class="seat-badge">
                                                                <span class="seat-designator">${seat.designator}</span>
                                                            </div>
                                                            <div class="seat-details">
                                                                <span class="passenger-type">${passType}</span>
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
                                                        <div class="seat-charges-total mt-3 pt-3 border-top">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <span class="text-muted">Total Seat Charges</span>
                                                                <strong class="text-primary">$${totalSeatCharges.toFixed(2)}</strong>
                                                            </div>
                                                        </div>
                                                    `;
                                                }

                                                if (selectedArray.length < totalPassengers) {
                                                    html += `
                                                        <div class="seats-remaining mt-2">
                                                            <small class="text-warning">
                                                                <i class="isax isax-info-circle me-1"></i>
                                                                ${totalPassengers - selectedArray.length} more seat(s) needed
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
                                                    <div class="text-center text-muted py-3">
                                                        <i class="isax isax-airplane fs-3 d-block mb-2 opacity-50"></i>
                                                        <p class="mb-0">Click on seats in the map above to select</p>
                                                    </div>
                                                `;
                                            }

                                            // Update price summary sidebar
                                            const seatChargeAmount = document.getElementById('seatChargeAmount');
                                            const totalPerPassenger = document.getElementById('totalPerPassenger');
                                            const grandTotal = document.getElementById('grandTotal');

                                            if (seatChargeAmount) {
                                                seatChargeAmount.textContent = '$' + totalSeatCharges.toFixed(2);
                                            }
                                            if (totalPerPassenger) {
                                                const perPerson = baseFare + (totalSeatCharges / Math.max(selectedArray.length, 1));
                                                totalPerPassenger.textContent = '$' + perPerson.toFixed(2);
                                            }
                                            if (grandTotal) {
                                                const total = (baseFare * totalPassengers) + totalSeatCharges;
                                                grandTotal.textContent = '$' + total.toFixed(2);
                                            }
                                        }
                                    });
                                </script>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="card sticky-top shadow-sm">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="mb-0 d-flex align-items-center">
                                <i class="isax isax-receipt-1 text-primary me-2"></i>
                                Price Summary
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="price-item mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Base Fare</span>
                                    <strong>${{ number_format($flight['raw_price'] ?? 0, 2) }}</strong>
                                </div>
                                <small class="text-muted">per passenger</small>
                            </div>
                            @if(!$noSeatMapMessage)
                            <div class="price-item mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Seat Charges</span>
                                    <span id="seatChargeAmount" class="text-primary">$0.00</span>
                                </div>
                                <small class="text-muted">Based on seat selection</small>
                            </div>
                            @endif
                            <hr>
                            <div class="price-total mb-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>Per Passenger</span>
                                    <strong class="text-primary fs-5" id="totalPerPassenger">${{ number_format($flight['raw_price'] ?? 0, 2) }}</strong>
                                </div>
                            </div>
                            <div class="grand-total p-3 bg-primary bg-opacity-10 rounded-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="d-block">Grand Total</span>
                                        <small class="text-muted">{{ $totalPassengers }} passenger{{ $totalPassengers != 1 ? 's' : '' }}</small>
                                    </div>
                                    <strong class="text-primary fs-4" id="grandTotal">${{ number_format(($flight['raw_price'] ?? 0) * $totalPassengers, 2) }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Important Info -->
                    <div class="card mt-3 shadow-sm border-0">
                        <div class="card-header bg-white border-bottom py-3">
                            <h6 class="mb-0 d-flex align-items-center">
                                <i class="isax isax-info-circle text-primary me-2"></i>
                                Important Information
                            </h6>
                        </div>
                        <div class="card-body">
                            <ul class="info-list list-unstyled mb-0">
                                <li class="mb-3 d-flex">
                                    <i class="isax isax-tick-circle text-success me-2 mt-1"></i>
                                    <small>Seat selection is optional. You can skip this step and continue to booking.</small>
                                </li>
                                <li class="mb-3 d-flex">
                                    <i class="isax isax-money text-warning me-2 mt-1"></i>
                                    <small>Premium seats (extra legroom, exit rows) may have additional charges.</small>
                                </li>
                                <li class="mb-3 d-flex">
                                    <i class="isax isax-edit-2 text-primary me-2 mt-1"></i>
                                    <small>You can modify your seat selection on the airline website after booking.</small>
                                </li>
                                <li class="mb-3 d-flex">
                                    <i class="isax isax-warning-2 text-danger me-2 mt-1"></i>
                                    <small>Children under 15 cannot be seated in exit rows.</small>
                                </li>
                                <li class="d-flex">
                                    <i class="isax isax-heart text-danger me-2 mt-1"></i>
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

    <!-- Seat Selection Styles -->
    <style>
        /* Flight Summary Card */
        .flight-summary-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e0e0e0;
        }
        
        .flight-icon {
            width: 48px;
            height: 48px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .airport-code {
            font-size: 18px;
            font-weight: 700;
            color: #333;
        }
        
        .route-line {
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, var(--bs-primary), var(--bs-primary));
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .route-line i {
            background: white;
            padding: 0 5px;
            color: var(--bs-primary);
        }

        /* Seat Legend */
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
        
        .legend-label {
            font-size: 13px;
            color: #555;
            font-weight: 500;
        }

        /* Seat Map Wrapper */
        .seat-map-wrapper {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 16px;
            border: 1px solid #e0e0e0;
        }
        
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
        
        .seat-map-scrollable {
            max-height: 450px;
            overflow-y: auto;
            overflow-x: hidden;
            border-radius: 8px;
            background: white;
            padding: 10px;
            border: 1px solid #e9ecef;
            /* Custom scrollbar */
            scrollbar-width: thin;
            scrollbar-color: var(--bs-primary) #e9ecef;
        }
        
        .seat-map-scrollable::-webkit-scrollbar {
            width: 8px;
        }
        
        .seat-map-scrollable::-webkit-scrollbar-track {
            background: #e9ecef;
            border-radius: 4px;
        }
        
        .seat-map-scrollable::-webkit-scrollbar-thumb {
            background: var(--bs-primary);
            border-radius: 4px;
        }
        
        .seat-map-scrollable::-webkit-scrollbar-thumb:hover {
            background: #0056b3;
        }
        
        .duffel-seatmap-container {
            min-height: 300px;
            /* Scale down the Duffel component slightly */
            transform: scale(0.9);
            transform-origin: top center;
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
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
        
        .seat-badge {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--bs-primary), #0056b3);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
        }
        
        .seat-designator {
            color: white;
            font-weight: 700;
            font-size: 14px;
        }
        
        .seat-details {
            flex: 1;
        }
        
        .passenger-type {
            font-weight: 600;
            color: #333;
        }
        
        .seat-cost .price {
            font-weight: 600;
            color: var(--bs-primary);
        }
        
        .seat-cost .free {
            font-weight: 500;
            color: #28a745;
        }

        /* No Seat Map Card */
        .no-seatmap-card {
            background: #f8f9fa;
            border-radius: 12px;
            border: 2px dashed #dee2e6;
        }
        
        .no-seatmap-icon {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        /* Price Summary */
        .price-item {
            padding-bottom: 12px;
            border-bottom: 1px dashed #e9ecef;
        }

        /* Info List */
        .info-list li {
            padding-bottom: 12px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .info-list li:last-child {
            padding-bottom: 0;
            border-bottom: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .flight-summary-card {
                padding: 15px;
            }
            
            .route-display {
                margin: 15px 0;
            }
            
            .seat-map-wrapper {
                padding: 12px;
            }
            
            .seat-map-scrollable {
                max-height: 380px;
            }
            
            .duffel-seatmap-container {
                transform: scale(0.85);
            }
            
            .legend-seat {
                width: 24px;
                height: 28px;
            }
            
            .legend-label {
                font-size: 11px;
            }
            
            .seat-map-scroll-hint {
                padding: 6px;
            }
            
            .seat-map-scroll-hint small {
                font-size: 11px;
            }
        }
        
        @media (max-width: 576px) {
            .seat-map-scrollable {
                max-height: 350px;
            }
            
            .duffel-seatmap-container {
                transform: scale(0.8);
            }
        }
    </style>

    <!-- ========================
        End Page Content
    ========================= -->

@endsection
