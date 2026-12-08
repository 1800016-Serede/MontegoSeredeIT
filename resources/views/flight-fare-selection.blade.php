<?php $page="flight-fare-selection";?>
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
                    <h2 class="breadcrumb-title mb-2">Select Your Fare</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item">Flight</li>
                            <li class="breadcrumb-item active" aria-current="page">Fare Selection</li>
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

            @if(!empty($isRoundTrip))
            <div class="alert alert-info mb-4">
                <i class="isax isax-repeat me-2"></i>
                <strong>Round Trip Flight</strong> - Your fare includes both outbound and return flights shown below.
            </div>
            @endif

            <!-- Outbound Flight Info -->
            <div class="card mb-4">
                <div class="card-body">
                    @if(!empty($isRoundTrip))
                    <div class="mb-2">
                        <span class="badge bg-primary"><i class="isax isax-arrow-right-3 me-1"></i> Outbound Flight</span>
                    </div>
                    @endif
                    <div class="d-flex align-items-center justify-content-between flex-wrap mb-3">
                        <div>
                            <h4 class="mb-1 d-flex align-items-center flex-wrap">{{ $baseFlight['aircraft_type'] ?? $baseFlight['airline_name'] ?? 'Flight' }}
                                <span class="badge badge-xs bg-success rounded-pill ms-2">
                                    <i class="isax isax-ticket-star5 me-1"></i>
                                    Verified
                                </span>
                            </h4>
                            <div class="d-flex align-items-center flex-wrap">
                                <p class="fs-14 mb-2 me-3 pe-3 border-end d-flex align-items-center">
                                    <img src="{{ filter_var($baseFlight['airline_logo'] ?? '', FILTER_VALIDATE_URL) ? $baseFlight['airline_logo'] : URL::asset($baseFlight['airline_logo'] ?? 'build/img/icons/airindia.svg') }}" class="me-2" width="20" height="20" alt="{{ $baseFlight['airline_name'] ?? 'Airline' }}"> {{ $baseFlight['airline_name'] ?? 'Unknown Airline' }}
                                    <span class="bg-primary divide-point mx-2"></span> {{ $baseFlight['stops'] ?? 0 }}-stop{{ ($baseFlight['stops'] ?? 0) !== 1 ? 's' : '' }}
                                </p>
                                <p class="fs-14 mb-2 me-3 pe-3 border-end"><i class="isax isax-location5 me-2"></i>{{ $baseFlight['origin_code'] ?? 'N/A' }} to {{ $baseFlight['destination_code'] ?? 'N/A' }}</p>
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-2">{{ $baseFlight['rating'] ?? '4.0' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="text-end">
                                <p class="fs-12 mb-1">Departure</p>
                                <h6 class="mb-0">{{ date('M d, Y', strtotime($searchParams['departure_date'])) }}</h6>
                            </div>
                        </div>
                    </div>
                    <div class="flight-loc d-flex align-items-center justify-content-center">
                        <span class="loc-name d-inline-flex justify-content-center align-items-center w-100"><i class="isax isax-airplane rotate-45 me-2"></i>{{ $baseFlight['origin_code'] ?? 'N/A' }}</span>
                        <a href="#" class="arrow-icon flex-shrink-0 mx-2"><i class="isax isax-arrow-2"></i></a>
                        <span class="loc-name d-inline-flex justify-content-center align-items-center w-100"><i class="isax isax-airplane rotate-135 me-2"></i>{{ $baseFlight['destination_code'] ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
            <!-- /Outbound Flight Info -->

            @if(!empty($isRoundTrip) && !empty($returnFlight))
            <!-- Return Flight Info -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="mb-2">
                        <span class="badge bg-success"><i class="isax isax-arrow-left-3 me-1"></i> Return Flight</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between flex-wrap mb-3">
                        <div>
                            <h4 class="mb-1 d-flex align-items-center flex-wrap">{{ $returnFlight['airline_name'] ?? $baseFlight['airline_name'] ?? 'Flight' }}
                                <span class="badge badge-xs bg-success rounded-pill ms-2">
                                    <i class="isax isax-ticket-star5 me-1"></i>
                                    Verified
                                </span>
                            </h4>
                            <div class="d-flex align-items-center flex-wrap">
                                <p class="fs-14 mb-2 me-3 pe-3 border-end d-flex align-items-center">
                                    <img src="{{ filter_var($returnFlight['airline_logo'] ?? $baseFlight['airline_logo'] ?? '', FILTER_VALIDATE_URL) ? ($returnFlight['airline_logo'] ?? $baseFlight['airline_logo']) : URL::asset($baseFlight['airline_logo'] ?? 'build/img/icons/airindia.svg') }}" class="me-2" width="20" height="20" alt="{{ $returnFlight['airline_name'] ?? 'Airline' }}"> {{ $returnFlight['airline_name'] ?? $baseFlight['airline_name'] ?? 'Unknown Airline' }}
                                    <span class="bg-primary divide-point mx-2"></span> {{ $returnFlight['stops'] ?? 0 }}-stop{{ ($returnFlight['stops'] ?? 0) !== 1 ? 's' : '' }}
                                </p>
                                <p class="fs-14 mb-2 me-3 pe-3 border-end"><i class="isax isax-location5 me-2"></i>{{ $returnFlight['origin_code'] ?? 'N/A' }} to {{ $returnFlight['destination_code'] ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="text-end">
                                <p class="fs-12 mb-1">Return</p>
                                <h6 class="mb-0">{{ date('M d, Y', strtotime($searchParams['return_date'])) }}</h6>
                            </div>
                        </div>
                    </div>
                    <div class="flight-loc d-flex align-items-center justify-content-center">
                        <span class="loc-name d-inline-flex justify-content-center align-items-center w-100"><i class="isax isax-airplane rotate-45 me-2"></i>{{ $returnFlight['origin_code'] ?? 'N/A' }}</span>
                        <a href="#" class="arrow-icon flex-shrink-0 mx-2"><i class="isax isax-arrow-2"></i></a>
                        <span class="loc-name d-inline-flex justify-content-center align-items-center w-100"><i class="isax isax-airplane rotate-135 me-2"></i>{{ $returnFlight['destination_code'] ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
            <!-- /Return Flight Info -->
            @endif

            <!-- Fare Options -->
            @php
                // Deduplicate fares by id (or fallback to name+price) to avoid repeated tiles
                $uniqueMap = [];
                $uniqueFares = [];
                foreach($fareFamilies as $fare) {
                    $key = $fare['id'] ?? ($fare['name'] . '|' . ($fare['price'] ?? ''));
                    if (!isset($uniqueMap[$key])) {
                        $uniqueMap[$key] = true;
                        $uniqueFares[] = $fare;
                    }
                }
            @endphp

            <div class="row">
                @foreach($uniqueFares as $index => $fare)
                <div class="col-md-6 col-lg-4 mb-3">
                    @php
                        $condsB64 = base64_encode(json_encode($fare['conditions'] ?? []));
                        $providerNameAttr = e($fare['provider_name'] ?? $fare['name'] ?? '');
                    @endphp
                    <div class="card fare-card compact {{ $index === 0 ? 'border-primary' : '' }} {{ !empty($fare['is_recommended']) ? 'recommended' : '' }}" data-group-key="{{ $fare['group_key'] ?? '' }}" data-conditions-b64="{{ $condsB64 }}" data-provider-name="{{ $providerNameAttr }}">
                        <div class="card-body py-2 px-3 d-flex align-items-center justify-content-between">
                            <div class="fare-meta">
                                <h6 class="mb-0 small {{ $index === 0 ? 'text-primary' : '' }}">{{ $fare['provider_name'] ?? $fare['name'] }}</h6>
                                @if(!empty($fare['provider_name']) && ($fare['provider_name'] !== ($fare['name'] ?? '')))
                                    <small class="d-block text-muted small">{{ $fare['name'] }}</small>
                                @endif
                                <p class="mb-0 text-muted small">per person</p>
                            </div>
                            <div class="fare-price text-end">
                                <div class="h5 mb-0">${{ $fare['price'] }}</div>
                                @if(!empty($fare['is_recommended']))
                                    <small class="text-success">Best value</small>
                                @endif
                            </div>
                        </div>

                        <div class="fare-full-summary px-3 py-2 d-flex align-items-center justify-content-between">
                            <small class="text-muted mb-0">
                                @php
                                    $summaryItems = [];
                                    $baggage = $fare['conditions']['baggage'] ?? [];
                                    
                                    // Baggage
                                    if(!empty($baggage['carry_on']) && $baggage['carry_on'] > 0) {
                                        $summaryItems[] = '<i class="isax isax-bag-2 text-success"></i> ' . $baggage['carry_on'] . ' carry-on';
                                    }
                                    if(!empty($baggage['checked']) && $baggage['checked'] > 0) {
                                        $summaryItems[] = '<i class="isax isax-bag text-success"></i> ' . $baggage['checked'] . ' checked';
                                    }
                                    
                                    // Changes/Refunds
                                    if(!empty($fare['inclusions']['flexible'])) {
                                        $summaryItems[] = '<i class="isax isax-refresh text-success"></i> changeable';
                                    }
                                    if(!empty($fare['inclusions']['refundable'])) {
                                        $summaryItems[] = '<i class="isax isax-money-recive text-success"></i> refundable';
                                    }
                                    
                                    // Amenities
                                    $amenities = $fare['conditions']['amenities'] ?? [];
                                    if(!empty($amenities['wifi'])) {
                                        $summaryItems[] = '<i class="isax isax-wifi text-success"></i> WiFi';
                                    }
                                @endphp
                                {!! implode(' · ', array_slice($summaryItems, 0, 4)) !!}
                                @if(count($summaryItems) > 4) · +{{ count($summaryItems)-4 }} more @endif
                            </small>

                            <div class="d-flex align-items-center">
                                <button class="btn btn-sm btn-link small me-2 fare-toggle-details" aria-expanded="false">View details <i class="isax isax-arrow-down ms-1"></i></button>
                                <form action="{{ route('flight-fare-selection.select', ['provider' => $provider, 'fareId' => $fare['id']]) }}" method="POST" class="mb-0 ms-1">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">{{ $index === 0 ? 'Select' : 'Choose' }}</button>
                                </form>
                            </div>
                        </div>

                        <div class="fare-full-details px-3 py-2" style="display:none;">
                            <div class="mb-2 small text-muted">
                                @php
                                    $baggage = $fare['conditions']['baggage'] ?? [];
                                    $amenities = $fare['conditions']['amenities'] ?? [];
                                @endphp
                                
                                <strong>Baggage:</strong>
                                <ul class="mb-2" style="padding-left:18px; margin-bottom:6px;">
                                    @if(!empty($baggage['carry_on']) && $baggage['carry_on'] > 0)
                                        <li><i class="isax isax-bag-2 text-success me-1"></i>{{ $baggage['carry_on'] }} carry-on bag{{ $baggage['carry_on'] > 1 ? 's' : '' }}</li>
                                    @else
                                        <li class="text-muted"><i class="isax isax-bag-cross text-danger me-1"></i>No carry-on included</li>
                                    @endif
                                    @if(!empty($baggage['checked']) && $baggage['checked'] > 0)
                                        <li><i class="isax isax-bag text-success me-1"></i>{{ $baggage['checked'] }} checked bag{{ $baggage['checked'] > 1 ? 's' : '' }}</li>
                                    @else
                                        <li class="text-muted"><i class="isax isax-bag-cross text-danger me-1"></i>No checked bag included</li>
                                    @endif
                                </ul>

                                <strong>Flexibility:</strong>
                                <ul class="mb-2" style="padding-left:18px; margin-bottom:6px;">
                                    @if(!empty($fare['inclusions']['flexible']))
                                        <li><i class="isax isax-refresh text-success me-1"></i>Changes allowed
                                            @php
                                                $changeInfo = $fare['conditions']['change_before_departure'] ?? null;
                                                if (is_array($changeInfo) && !empty($changeInfo['penalty_amount'])) {
                                                    echo '<span class="text-muted">(Fee: ' . strtoupper($changeInfo['penalty_currency'] ?? '') . ' ' . number_format($changeInfo['penalty_amount'], 2) . ')</span>';
                                                }
                                            @endphp
                                        </li>
                                    @else
                                        <li class="text-muted"><i class="isax isax-close-circle text-danger me-1"></i>No changes allowed</li>
                                    @endif
                                    @if(!empty($fare['inclusions']['refundable']))
                                        <li><i class="isax isax-money-recive text-success me-1"></i>Refundable
                                            @php
                                                $refundInfo = $fare['conditions']['refund_before_departure'] ?? null;
                                                if (is_array($refundInfo) && !empty($refundInfo['penalty_amount'])) {
                                                    echo '<span class="text-muted">(Fee: ' . strtoupper($refundInfo['penalty_currency'] ?? '') . ' ' . number_format($refundInfo['penalty_amount'], 2) . ')</span>';
                                                }
                                            @endphp
                                        </li>
                                    @else
                                        <li class="text-muted"><i class="isax isax-close-circle text-danger me-1"></i>Non-refundable</li>
                                    @endif
                                </ul>

                                <strong>Extras:</strong>
                                <ul class="mb-2" style="padding-left:18px; margin-bottom:6px;">
                                    @if(!empty($fare['inclusions']['seat_selection']))
                                        <li><i class="isax isax-document text-success me-1"></i>Seat selection included</li>
                                    @elseif(isset($fare['conditions']['advance_seat_selection']))
                                        <li class="text-muted"><i class="isax isax-document text-warning me-1"></i>Seat selection (extra fee)</li>
                                    @else
                                        <li class="text-muted"><i class="isax isax-document text-muted me-1"></i>Seat selection not available</li>
                                    @endif
                                    @if(!empty($fare['inclusions']['priority_boarding']))
                                        <li><i class="isax isax-flash text-success me-1"></i>Priority boarding</li>
                                    @endif
                                    @if(!empty($fare['inclusions']['priority_check_in']))
                                        <li><i class="isax isax-ticket text-success me-1"></i>Priority check-in</li>
                                    @endif
                                    @if(!empty($amenities['wifi']))
                                        <li><i class="isax isax-wifi text-success me-1"></i>WiFi {{ !empty($amenities['wifi_cost']) && $amenities['wifi_cost'] !== 'n/a' ? '(' . $amenities['wifi_cost'] . ')' : '(free)' }}</li>
                                    @endif
                                    @if(!empty($amenities['power']))
                                        <li><i class="isax isax-electricity text-success me-1"></i>Power outlets</li>
                                    @endif
                                    @if(!empty($amenities['seat_pitch']))
                                        <li><i class="isax isax-ruler text-info me-1"></i>{{ $amenities['seat_pitch'] }}" seat pitch</li>
                                    @endif
                                </ul>

                                <div class="fare-conditions small text-muted mt-2">
                                    <a href="#" class="fare-show-rules small" role="button" data-conditions-b64="{{ base64_encode(json_encode($fare['conditions'] ?? [])) }}" data-provider-name="{{ e($fare['provider_name'] ?? $fare['name'] ?? '') }}">
                                        <i class="isax isax-document-text me-1"></i>View full fare rules
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div> 
                @endforeach
            </div>
            <!-- /Fare Options -->

            <!-- Fare Rules Modal -->
            <div class="modal fade" id="fareRulesModal" tabindex="-1" aria-labelledby="fareRulesModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="fareRulesModalLabel">Fare rules</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" id="fareRulesModalBody">
                            <p class="text-muted small">Loading...</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Why Choose Section -->
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-3">Why Choose the Right Fare?</h5>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="avatar avatar-sm bg-primary rounded-circle me-3">
                                    <i class="isax isax-bag text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Baggage Allowance</h6>
                                    <p class="mb-0 fs-14 text-muted">Higher fare classes include more baggage allowance and priority services.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="avatar avatar-sm bg-success rounded-circle me-3">
                                    <i class="isax isax-money-recive text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Refund & Changes</h6>
                                    <p class="mb-0 fs-14 text-muted">Premium fares offer flexibility for changes and cancellations.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="avatar avatar-sm bg-warning rounded-circle me-3">
                                    <i class="isax isax-star text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Rewards & Benefits</h6>
                                    <p class="mb-0 fs-14 text-muted">Earn more miles and enjoy premium services with higher fare classes.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Why Choose Section -->

        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection

@push('styles')
<style>
.fare-card {
    transition: all 0.15s ease;
    border: 1px solid #e9ecef;
}

/* Compact variant for fare list */
.fare-card.compact { }
.fare-card.compact .card-body { padding: .5rem .75rem; }
.fare-card.compact .card-footer { padding: .4rem .75rem; background: transparent; }
.fare-card.compact .fare-meta h6 { font-size: .9rem; margin-bottom: 0; }
.fare-card.compact .fare-meta p { margin-bottom: 0; font-size: .75rem; }
.fare-card.compact .fare-price .h5 { font-size: 1.05rem; margin-bottom: 0; }
.fare-card.compact .btn-sm { padding: .25rem .6rem; font-size: .85rem; }

/* Subtle hover only */
.fare-card:hover { transform: none; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }

.fare-card.border-primary { border-color: #007bff !important; }

.fare-inclusions .text-muted { opacity: 0.6; }

.fare-card .card-footer { border-top: none; background: transparent; padding-top: 0; }

/* Details panel */
.fare-full-details { display: none; border-top: 1px solid #eee; background: #fafafa; }
.fare-full-details ul { margin: 0; padding-left: 18px; }

@media (max-width: 768px) {
    .fare-card { margin-bottom: 0.5rem; }
    .fare-card.compact .card-body { padding: .45rem .6rem; }
}
</style>
@endpush

@push('scripts')
<script>
    // Utility helpers
    function safeParseB64(b64) {
        try {
            if (!b64) return {};
            var json = atob(b64);
            return JSON.parse(json);
        } catch (err) {
            return {};
        }
    }

    function escapeHtml(str) {
        return String(str === null || typeof str === 'undefined' ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function buildRulesHtml(conditions, flightData, providerName) {
        var html = '<h6 class="mb-3">' + escapeHtml(providerName || 'Fare rules') + '</h6>';
        var anyShown = false;

        // Fare brand name
        if (conditions && conditions.fare_brand_name) {
            html += '<div class="alert alert-light py-2 px-3 mb-3"><strong>Fare Type:</strong> ' + escapeHtml(conditions.fare_brand_name) + '</div>';
            anyShown = true;
        }

        // Baggage - show in a nicer format
        if (conditions && conditions.baggage) {
            var baggage = conditions.baggage;
            html += '<h6 class="fs-6 text-primary"><i class="isax isax-bag me-1"></i>Baggage Allowance</h6>';
            html += '<ul class="mb-3">';
            if (baggage.carry_on && baggage.carry_on > 0) { 
                html += '<li><i class="isax isax-tick-circle text-success me-1"></i>' + baggage.carry_on + ' carry-on bag' + (baggage.carry_on > 1 ? 's' : '') + '</li>'; 
                anyShown = true; 
            } else {
                html += '<li class="text-muted"><i class="isax isax-close-circle text-danger me-1"></i>No carry-on bag included</li>';
            }
            if (baggage.checked && baggage.checked > 0) { 
                html += '<li><i class="isax isax-tick-circle text-success me-1"></i>' + baggage.checked + ' checked bag' + (baggage.checked > 1 ? 's' : '') + '</li>'; 
                anyShown = true; 
            } else {
                html += '<li class="text-muted"><i class="isax isax-close-circle text-danger me-1"></i>No checked bag included</li>';
            }
            html += '</ul>';
        }

        // Common boolean-like amenities (from slice conditions)
        var extrasList = [];
        if (conditions) {
            if (conditions.advance_seat_selection === true || (typeof conditions.advance_seat_selection === 'string' && conditions.advance_seat_selection !== 'no')) {
                extrasList.push('<li><i class="isax isax-tick-circle text-success me-1"></i>Advance seat selection</li>');
            } else if (conditions.advance_seat_selection === null) {
                extrasList.push('<li class="text-muted"><i class="isax isax-info-circle text-warning me-1"></i>Seat selection (extra fee may apply)</li>');
            }
            if (conditions.priority_check_in) {
                extrasList.push('<li><i class="isax isax-tick-circle text-success me-1"></i>Priority check-in</li>');
            }
            if (conditions.priority_boarding) {
                extrasList.push('<li><i class="isax isax-tick-circle text-success me-1"></i>Priority boarding</li>');
            }
        }
        
        // Amenities from extracted data
        if (conditions && conditions.amenities) {
            var amenities = conditions.amenities;
            if (amenities.wifi) {
                var wifiText = 'WiFi available';
                if (amenities.wifi_cost && amenities.wifi_cost !== 'n/a') {
                    wifiText += ' (' + amenities.wifi_cost + ')';
                }
                extrasList.push('<li><i class="isax isax-tick-circle text-success me-1"></i>' + wifiText + '</li>');
            }
            if (amenities.power) {
                extrasList.push('<li><i class="isax isax-tick-circle text-success me-1"></i>Power outlets at seat</li>');
            }
            if (amenities.seat_pitch) {
                extrasList.push('<li><i class="isax isax-info-circle text-info me-1"></i>Seat pitch: ' + amenities.seat_pitch + '"</li>');
            }
        }
        
        if (extrasList.length) {
            html += '<h6 class="fs-6 text-primary"><i class="isax isax-star me-1"></i>Extras & Amenities</h6>';
            html += '<ul class="mb-3">' + extrasList.join('') + '</ul>';
            anyShown = true;
        }

        // Change/cancellation
        html += '<h6 class="fs-6 text-primary"><i class="isax isax-refresh me-1"></i>Change Policy</h6>';
        if (conditions && conditions.change_before_departure !== undefined) {
            var change = conditions.change_before_departure;
            if (change === null) {
                html += '<p class="small mb-3"><i class="isax isax-close-circle text-danger me-1"></i><strong>Changes not allowed</strong></p>';
            } else if (typeof change === 'object') {
                if (change.allowed) {
                    html += '<p class="small mb-3"><i class="isax isax-tick-circle text-success me-1"></i><strong>Changes allowed</strong>';
                    if (change.penalty_amount) {
                        html += ' — Fee: ' + (change.penalty_currency ? change.penalty_currency.toUpperCase() + ' ' : '') + parseFloat(change.penalty_amount).toFixed(2);
                    }
                    html += '</p>';
                } else {
                    html += '<p class="small mb-3"><i class="isax isax-close-circle text-danger me-1"></i><strong>Changes not allowed</strong></p>';
                }
            }
            anyShown = true;
        } else {
            html += '<p class="small text-muted mb-3">Change policy information not available</p>';
        }

        // Refund
        html += '<h6 class="fs-6 text-primary"><i class="isax isax-money-recive me-1"></i>Refund Policy</h6>';
        if (conditions && conditions.refund_before_departure !== undefined) {
            var refund = conditions.refund_before_departure;
            if (refund === null) {
                html += '<p class="small mb-3"><i class="isax isax-close-circle text-danger me-1"></i><strong>Non-refundable</strong></p>';
            } else if (typeof refund === 'object') {
                if (refund.allowed) {
                    html += '<p class="small mb-3"><i class="isax isax-tick-circle text-success me-1"></i><strong>Refundable</strong>';
                    if (refund.penalty_amount) {
                        html += ' — Fee: ' + (refund.penalty_currency ? refund.penalty_currency.toUpperCase() + ' ' : '') + parseFloat(refund.penalty_amount).toFixed(2);
                    }
                    html += '</p>';
                } else {
                    html += '<p class="small mb-3"><i class="isax isax-close-circle text-danger me-1"></i><strong>Non-refundable</strong></p>';
                }
            }
            anyShown = true;
        } else {
            html += '<p class="small text-muted mb-3">Refund policy information not available</p>';
        }

        // If server provided a pre-rendered summary (sanitized), prefer that
        if (conditions && conditions.conditions_html) {
            html += '<div class="small text-muted mb-2">' + conditions.conditions_html + '</div>';
            anyShown = true;
        } else {
            // Provider textual notes: prefer sanitized HTML (from conditions.provider_notes_html) when available
            var providerNotesHtml = (conditions && (conditions.provider_notes_html || conditions.provider_notes)) || (flightData && (flightData.rules_text || flightData.fare_rules || flightData.conditions_text || flightData.notes)) || null;
            if (providerNotesHtml) {
                if (conditions && conditions.provider_notes_html) {
                    // provider_notes_html is trusted (sanitized server-side)
                    html += '<h6 class="fs-6">Provider notes</h6><div class="small text-muted mb-2">' + conditions.provider_notes_html + '</div>';
                } else {
                    // Otherwise produce simple safe HTML (escape & preserve line breaks and auto-link any URLs client-side)
                    var text = (typeof providerNotesHtml === 'object') ? JSON.stringify(providerNotesHtml) : String(providerNotesHtml);
                    text = escapeHtml(text);
                    // simple client-side autolink for raw text
                    text = text.replace(/(https?:\/\/[\w\-\.%@\/~\?&=+#:,;\(\)\[\]]+)/gi, function(m) { return '<a href="'+m+'" target="_blank" rel="noopener noreferrer">'+m+'</a>'; });
                    text = text.replace(/\n/g, '<br/>');
                    html += '<h6 class="fs-6">Provider notes</h6><p class="small text-muted mb-2">' + text + '</p>';
                }
                anyShown = true;
            }
        }

        if (!anyShown) {
            html += '<p class="small text-muted">No detailed rules available from provider.</p>';
        }

        return html;
    }

    // Toggle details and populate rules on open
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.fare-toggle-details');
        if (!btn) return;
        e.preventDefault();
        var card = btn.closest('.fare-card');
        var details = card.querySelector('.fare-full-details');
        if (!details) return;
        var isOpen = details.style.display && details.style.display !== 'none';
        if (isOpen) {
            details.style.display = 'none';
            btn.setAttribute('aria-expanded', 'false');
            var icon = btn.querySelector('i');
            if (icon) { icon.classList.remove('isax-arrow-up'); icon.classList.add('isax-arrow-down'); }
            return;
        }
        // opening
        details.style.display = 'block';
        btn.setAttribute('aria-expanded', 'true');
        var icon = btn.querySelector('i');
        if (icon) { icon.classList.remove('isax-arrow-down'); icon.classList.add('isax-arrow-up'); }

        var contentEl = details.querySelector('.fare-conditions-content');
        if (!contentEl) return;
        if (contentEl.innerHTML.trim() === '' || contentEl.innerHTML.trim() === 'Loading fare rules...') {
            var condB64 = card.getAttribute('data-conditions-b64');
            var providerName = card.getAttribute('data-provider-name') || (card.querySelector('.fare-meta h6') ? card.querySelector('.fare-meta h6').textContent : 'Fare rules');
            var conditions = safeParseB64(condB64);
            var flightData = {}; // raw flight data not included in the UI; use server-provided conditions_html/provider_notes_html instead
            contentEl.innerHTML = buildRulesHtml(conditions, flightData, providerName);
        }
    });

    // Keep the modal handler as fallback (legacy link) — it now uses the same renderer
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.fare-show-rules');
        if (!btn) return;
        e.preventDefault();
        var conditions = safeParseB64(btn.getAttribute('data-conditions-b64'));
        var flightData = {}; // raw flight data not included in the UI; use server-provided conditions_html/provider_notes_html instead
        var providerName = btn.getAttribute('data-provider-name') || 'Fare rules';
        var html = buildRulesHtml(conditions, flightData, providerName);
        var modalBody = document.getElementById('fareRulesModalBody');
        if (modalBody) modalBody.innerHTML = html;
        // set a helpful modal title showing the fare type/provider
        var modalTitle = document.getElementById('fareRulesModalLabel');
        if (modalTitle) modalTitle.textContent = escapeHtml(providerName) + ' — Fare rules';
        try { var bsModal = new bootstrap.Modal(document.getElementById('fareRulesModal')); bsModal.show(); } catch(err) { document.getElementById('fareRulesModal').classList.add('show'); document.getElementById('fareRulesModalBody').scrollIntoView(); }
    });
</script>
@endpush
