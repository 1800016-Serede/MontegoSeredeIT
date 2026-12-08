@extends('layout.mainlayout')

@section('title', 'Checkout')

@section('content')
<div class="breadcrumb-bar breadcrumb-bg-05 text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-12">
                <h2 class="breadcrumb-title mb-2">Checkout</h2>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Confirm & Add Extras</h5>
                    <div>
                        @foreach($steps as $step)
                            <span class="badge bg-light text-dark me-1">{{ $step }}</span>
                        @endforeach
                    </div>
                </div>

                <form method="post" action="{{ route('checkout.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <h6>Selected Flights</h6>
                        @if(empty($selected))
                            <p class="text-muted">No flights in cart. <a href="{{ route('flight-list') }}">Search flights</a></p>
                        @else
                            <div class="row g-3">
                                <div class="col-lg-8">
                                    <div class="row g-3">
                                    @foreach($selected as $idx => $leg)
                                        @php
                                            $flight = $leg['flight'] ?? null;
                                            $dep = $flight['departure_time'] ?? null;
                                            $arr = $flight['arrival_time'] ?? null;
                                            $durationText = 'N/A';
                                            try {
                                                if ($dep && $arr) {
                                                    $depC = \Carbon\Carbon::parse($dep);
                                                    $arrC = \Carbon\Carbon::parse($arr);
                                                    $mins = $depC->diffInMinutes($arrC);
                                                    $h = intdiv($mins, 60);
                                                    $m = $mins % 60;
                                                    $durationText = sprintf('%02dh %02dmin', $h, $m);
                                                } elseif (!empty($flight['duration'])) {
                                                    // fallback if duration provided as minutes or string
                                                    $d = $flight['duration'];
                                                    if (is_numeric($d)) {
                                                        $h = intdiv(intval($d), 60);
                                                        $m = intval($d) % 60;
                                                        $durationText = sprintf('%02dh %02dmin', $h, $m);
                                                    } else {
                                                        $durationText = $d;
                                                    }
                                                }
                                            } catch (\Exception $e) {
                                                $durationText = $flight['duration'] ?? 'N/A';
                                            }
                                            $stops = $flight['stops'] ?? ($flight['segments'] ? count($flight['segments']) - 1 : 0);
                                            $route = ($flight['origin_code'] ?? ($leg['origin'] ?? '')) . ' → ' . ($flight['destination_code'] ?? ($leg['destination'] ?? ''));
                                            $dateText = $dep ? (\Carbon\Carbon::parse($dep)->format('D, M j')) : '';
                                            $cabin = isset($searchParams['cabin_class']) ? ucwords(str_replace('_',' ', $searchParams['cabin_class'])) : 'Any';
                                        @endphp
                                        <div class="col-md-6">
                                            <div class="card h-100">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-start">
                                                        <div class="me-3">
                                                            @if(isset($flight['airline_logo']))
                                                                <img src="{{ $flight['airline_logo'] }}" alt="logo" style="height:30px;object-fit:contain;" onerror="this.style.display='none'" />
                                                            @else
                                                                <div class="fw-bold text-primary fs-4">✈</div>
                                                            @endif
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <div class="d-flex justify-content-between align-items-start">
                                                                <div>
                                                                    <h6 class="mb-1">{{ $flight['airline_name'] ?? 'Unknown Airline' }}</h6>
                                                                    <div class="small text-muted">{{ $dateText }}</div>
                                                                </div>
                                                                <div class="text-end small">
                                                                    <div class="fw-bold">{{ $durationText }}</div>
                                                                    <div class="text-muted">{{ $stops == 0 ? 'Direct' : $stops . ' transfer' . ($stops>1 ? 's' : '') }}</div>
                                                                </div>
                                                            </div>
                                                            <p class="mb-1 mt-2"><strong>{{ $flight['origin_code'] ?? '' }}</strong> → <strong>{{ $flight['destination_code'] ?? '' }}</strong></p>
                                                            <p class="small text-muted mb-0">Flight duration: {{ $durationText }} • Cabin: {{ $cabin }}</p>
                                                            <div class="mt-2">
                                                                @if(isset($leg['flight']))
                                                                    <a href="{{ route('flight-details', ['provider' => $leg['provider'], 'flightId' => $leg['flight']['id'] ?? $leg['flightId'] ]) }}" class="btn btn-sm btn-outline-secondary me-1">Fare Selection</a>
                                                                    <a href="{{ route('flight-seat-selection', ['provider' => $leg['provider'], 'flightId' => $leg['flight']['id'] ?? $leg['flightId'] ]) }}" class="btn btn-sm btn-outline-secondary">Seat Selection</a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <h6 class="mb-2">Trip Summary</h6>
                                            @php
                                                $earliest = null; $latest = null; $totalMins = 0;
                                                foreach($selected as $leg) {
                                                    $f = $leg['flight'] ?? null;
                                                    if ($f && (!empty($f['departure_time']) || !empty($f['arrival_time']))) {
                                                        try {
                                                            if (!empty($f['departure_time'])) {
                                                                $d = \Carbon\Carbon::parse($f['departure_time']);
                                                                if (!$earliest || $d->lessThan($earliest)) $earliest = $d;
                                                            }
                                                            if (!empty($f['arrival_time'])) {
                                                                $a = \Carbon\Carbon::parse($f['arrival_time']);
                                                                if (!$latest || $a->greaterThan($latest)) $latest = $a;
                                                            }
                                                            if (!empty($f['departure_time']) && !empty($f['arrival_time'])) {
                                                                $totalMins += \Carbon\Carbon::parse($f['departure_time'])->diffInMinutes(\Carbon\Carbon::parse($f['arrival_time']));
                                                            }
                                                        } catch (\Exception $e) { }
                                                    }
                                                }
                                                $overallDuration = 'N/A';
                                                if ($earliest && $latest) {
                                                    $mins = $earliest->diffInMinutes($latest);
                                                    $h = intdiv($mins, 60);
                                                    $m = $mins % 60;
                                                    $overallDuration = sprintf('%02dh %02dmin', $h, $m);
                                                }
                                            @endphp

                                            <p class="mb-1 small text-muted">Date Range: <strong>{{ $earliest ? $earliest->format('D, M j') . ' — ' . $latest->format('D, M j') : '—' }}</strong></p>
                                            <p class="mb-1 small text-muted">Total journey length: <strong>{{ $overallDuration }}</strong></p>
                                            <p class="mb-1 small text-muted">Legs: <strong>{{ count($selected) }}</strong></p>
                                            <hr>
                                            <p class="mb-1 small text-muted">Cabin class: <strong>{{ isset($searchParams['cabin_class']) ? ucwords(str_replace('_',' ', $searchParams['cabin_class'])) : 'Any' }}</strong></p>

                                            <div class="d-grid gap-2 mt-3">
                                                <a href="{{ route('checkout.seats') }}" class="btn btn-primary">Choose Seats & Add Extras</a>
                                                <a href="{{ route('flight-list') }}" class="btn btn-outline-secondary">Back to search</a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card">
                                        <div class="card-body">
                                            <h6>Price Estimate</h6>
                                            @php
                                                $priceEstimate = 0; $currency = '$';
                                                foreach($selected as $leg) {
                                                    if (isset($leg['flight']['raw_price'])) { $priceEstimate += floatval($leg['flight']['raw_price']); $currency = $leg['flight']['currency'] ?? $currency; }
                                                }
                                                $priceEstimate = $priceEstimate * (isset($searchParams['passengers']) ? intval($searchParams['passengers']) : 1);
                                            @endphp
                                            <p class="mb-1">Passengers: {{ $searchParams['passengers'] ?? 1 }}</p>
                                            <h4 class="text-primary">{{ $currency }} {{ number_format($priceEstimate, 2) }}</h4>
                                            <div class="small text-muted">Taxes & fees calculated at checkout</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <h6>Add Extras</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="number" min="0" max="5" name="checked_bags" id="checked_bags" value="{{ $extras['checked_bags'] ?? 0 }}">
                            <label class="form-check-label ms-2" for="checked_bags">Checked Bags <small class="text-muted">(Add before check-in to save time & money)</small></label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="priority_security" id="priority_security" {{ !empty($extras['priority_security']) ? 'checked' : '' }}>
                            <label class="form-check-label ms-2" for="priority_security">Priority Security <small class="text-muted">(Skip lines at security)</small></label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="pets" id="pets" {{ !empty($extras['pets']) ? 'checked' : '' }}>
                            <label class="form-check-label ms-2" for="pets">Pets <small class="text-muted">(Dog or cat, 20 lbs or less. One per traveler)</small></label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('flights.multiway.cart') }}" class="btn btn-outline-secondary">Back to Cart</a>
                        <button class="btn btn-primary" type="submit">Continue</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection