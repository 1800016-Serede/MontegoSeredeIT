@extends('layout.mainlayout')

@section('title', 'Multi-City Cart')

@section('content')
<div class="breadcrumb-bar breadcrumb-bg-05 text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-12">
                <h2 class="breadcrumb-title mb-2">Shopping Cart</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('index') }}"><i class="isax isax-home5"></i></a></li>
                        <li class="breadcrumb-item">Flights</li>
                        <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-3">Selected Flights</h4>

                <style>
                    .flight-card .logo img { height:38px; width:auto; }
                    .flight-card .timeline { align-items:center; }
                    .flight-card .timeline .line { position:relative; height:6px; background:linear-gradient(90deg,#e9f2ff,#eef7ff); border-radius:4px; }
                    .flight-card .timeline .line::after { content:''; position:absolute; left:50%; top:50%; transform:translate(-50%,-50%); width:10px; height:10px; background:#0d6efd; border-radius:50%; box-shadow:0 0 0 4px rgba(13,110,253,0.08); }
                    .flight-card .time { min-width:80px; }
                    .flight-card .flight-meta { font-size:13px; }
                    .flight-card .badge-stop { background:#f8f9fa; color:#495057; padding:4px 6px; border-radius:4px; font-size:12px; }
                </style>

                @if(empty($selected))
                    <p class="text-muted">No selected flights. <a href="{{ route('flight-list') }}">Search flights</a></p>
                @else
                    <div class="row">
                        <div class="col-lg-8">
                            @foreach($selected as $idx => $leg)
                                @php
                                    $flight = $leg['flight'] ?? null;
                                    $dep = $flight['departure_time'] ?? null;
                                    $arr = $flight['arrival_time'] ?? null;
                                    $depTime = $dep ? \Carbon\Carbon::parse($dep)->format('h:i A') : '';
                                    $arrTime = $arr ? \Carbon\Carbon::parse($arr)->format('h:i A') : '';
                                    $dateText = $dep ? (\Carbon\Carbon::parse($dep)->format('D, M j')) : '';
                                    $durationText = 'N/A';
                                    try {
                                        if ($dep && $arr) {
                                            $mins = \Carbon\Carbon::parse($dep)->diffInMinutes(\Carbon\Carbon::parse($arr));
                                            $h = intdiv($mins, 60);
                                            $m = $mins % 60;
                                            $durationText = sprintf('%02dh %02dmin', $h, $m);
                                        } elseif (!empty($flight['duration'])) {
                                            $d = $flight['duration'];
                                            if (is_numeric($d)) {
                                                $h = intdiv(intval($d), 60);
                                                $m = intval($d) % 60;
                                                $durationText = sprintf('%02dh %02dmin', $h, $m);
                                            } else {
                                                $durationText = $d;
                                            }
                                        }
                                    } catch (\Exception $e) { }
                                    $stops = $flight['stops'] ?? (isset($flight['segments']) ? max(0, count($flight['segments']) - 1) : 0);
                                    $cabin = $flight['cabin_class'] ?? ($searchParams['cabin_class'] ?? 'Economy');
                                @endphp
                                <div class="card mb-3 flight-card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start">
                                            <div class="logo me-3">
                                                @if(isset($flight['airline_logo']))
                                                    <img src="{{ $flight['airline_logo'] }}" alt="logo" onerror="this.style.display='none'" />
                                                @else
                                                    <div class="fs-3 text-primary">✈</div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="mb-0">{{ $flight['airline_name'] ?? 'Unknown Airline' }} <small class="text-muted">@if(isset($leg['provider'])){{ $leg['provider'] }}@endif</small></h6>
                                                        <div class="small text-muted">{{ $dateText }}</div>
                                                    </div>
                                                    <div class="text-end">
                                                        <div class="fw-bold">{{ $durationText }}</div>
                                                        <div class="small badge-stop">{{ $stops == 0 ? 'Direct' : $stops . ' stop' . ($stops>1 ? 's' : '') }}</div>
                                                    </div>
                                                </div>

                                                <div class="timeline d-flex my-3">
                                                    <div class="time text-start me-3">
                                                        <div class="fw-bold">{{ $depTime }}</div>
                                                        <div class="small text-muted">{{ $flight['origin_code'] ?? '' }}</div>
                                                    </div>
                                                    <div class="line flex-grow-1 mx-2"></div>
                                                    <div class="time text-end ms-3">
                                                        <div class="fw-bold">{{ $arrTime }}</div>
                                                        <div class="small text-muted">{{ $flight['destination_code'] ?? '' }}</div>
                                                    </div>
                                                </div>

                                                @php
                                                    // Build stop details (airport + layover duration) from slices or segments
                                                    $stopDetails = [];
                                                    if (!empty($flight['slices']) && is_array($flight['slices']) && count($flight['slices']) > 1) {
                                                        $slices = $flight['slices'];
                                                        for ($si = 0; $si < count($slices) - 1; $si++) {
                                                            $lastSegs = $slices[$si]['segments'] ?? [];
                                                            $nextSegs = $slices[$si+1]['segments'] ?? [];
                                                            $lastSeg = !empty($lastSegs) ? end($lastSegs) : null;
                                                            $nextSeg = !empty($nextSegs) ? $nextSegs[0] : null;
                                                            $arrival = $lastSeg['arriving_at'] ?? null;
                                                            $nextDep = $nextSeg['departing_at'] ?? null;
                                                            $stopAirport = $lastSeg['destination']['iata_code'] ?? ($nextSeg['origin']['iata_code'] ?? '—');
                                                            if ($arrival && $nextDep) {
                                                                try {
                                                                    $diff = \Carbon\Carbon::parse($arrival)->diffInMinutes(\Carbon\Carbon::parse($nextDep));
                                                                    $h = intdiv($diff, 60); $m = $diff % 60;
                                                                    $dur = sprintf('%02dh %02dmin', $h, $m);
                                                                } catch (\Exception $e) { $dur = '—'; }
                                                            } else { $dur = '—'; }
                                                            $stopDetails[] = ['airport' => $stopAirport, 'dur' => $dur];
                                                        }
                                                    } elseif (!empty($flight['segments']) && is_array($flight['segments']) && count($flight['segments']) > 1) {
                                                        $segs = $flight['segments'];
                                                        for ($si = 0; $si < count($segs) - 1; $si++) {
                                                            $arrival = $segs[$si]['arriving_at'] ?? null;
                                                            $nextDep = $segs[$si+1]['departing_at'] ?? null;
                                                            $stopAirport = $segs[$si]['destination']['iata_code'] ?? ($segs[$si+1]['origin']['iata_code'] ?? '—');
                                                            if ($arrival && $nextDep) {
                                                                try { $diff = \Carbon\Carbon::parse($arrival)->diffInMinutes(\Carbon\Carbon::parse($nextDep)); $h = intdiv($diff,60); $m = $diff % 60; $dur = sprintf('%02dh %02dmin', $h, $m); } catch (\Exception $e) { $dur = '—'; }
                                                            } else { $dur = '—'; }
                                                            $stopDetails[] = ['airport' => $stopAirport, 'dur' => $dur];
                                                        }
                                                    }
                                                @endphp

                                                @php
                                                    // Build a unified segments list with layovers for a detailed view
                                                    $segmentList = [];
                                                    if (!empty($flight['slices']) && is_array($flight['slices'])) {
                                                        foreach ($flight['slices'] as $si => $slice) {
                                                            $segs = $slice['segments'] ?? [];
                                                            foreach ($segs as $s) {
                                                                $segmentList[] = ['type' => 'segment', 'depart' => $s['departing_at'] ?? ($s['departing_at'] ?? null), 'arrive' => $s['arriving_at'] ?? null, 'origin' => $s['origin']['iata_code'] ?? ($s['origin']['icao'] ?? ($s['origin']['code'] ?? '')), 'destination' => $s['destination']['iata_code'] ?? ($s['destination']['icao'] ?? ($s['destination']['code'] ?? '')), 'carrier' => $s['operating_carrier']['name'] ?? ($s['carrier'] ?? null), 'flight_no' => $s['marketing_carrier']['number'] ?? ($s['number'] ?? ($s['marketing_flight_number'] ?? null)), 'aircraft' => $s['aircraft']['name'] ?? ($s['aircraft'] ?? null)];
                                                            }
                                                            // If there is a next slice, compute layover between slices
                                                            if (isset($flight['slices'][$si+1])) {
                                                                $lastSeg = !empty($segs) ? end($segs) : null;
                                                                $nextFirst = !empty($flight['slices'][$si+1]['segments']) ? $flight['slices'][$si+1]['segments'][0] : null;
                                                                if ($lastSeg && $nextFirst) {
                                                                    try {
                                                                        $a = \Carbon\Carbon::parse($lastSeg['arriving_at']);
                                                                        $d = \Carbon\Carbon::parse($nextFirst['departing_at']);
                                                                        $mins = $a->diffInMinutes($d);
                                                                        $h = intdiv($mins, 60); $m = $mins % 60;
                                                                        $dur = sprintf('%02dh %02dmin', $h, $m);
                                                                    } catch (\Exception $e) { $dur = '—'; }
                                                                    $segmentList[] = ['type' => 'layover', 'airport' => $lastSeg['destination']['iata_code'] ?? '', 'dur' => $dur];
                                                                }
                                                            }
                                                        }
                                                    } elseif (!empty($flight['segments']) && is_array($flight['segments'])) {
                                                        $segs = $flight['segments'];
                                                        for ($i = 0; $i < count($segs); $i++) {
                                                            $s = $segs[$i];
                                                            $segmentList[] = ['type' => 'segment', 'depart' => $s['departing_at'] ?? null, 'arrive' => $s['arriving_at'] ?? null, 'origin' => $s['origin']['iata_code'] ?? '', 'destination' => $s['destination']['iata_code'] ?? '', 'carrier' => $s['operating_carrier']['name'] ?? ($s['carrier'] ?? null), 'flight_no' => $s['marketing_carrier']['number'] ?? ($s['number'] ?? null), 'aircraft' => $s['aircraft']['name'] ?? null];
                                                            if (isset($segs[$i+1])) {
                                                                try {
                                                                    $a = \Carbon\Carbon::parse($s['arriving_at']);
                                                                    $d = \Carbon\Carbon::parse($segs[$i+1]['departing_at']);
                                                                    $mins = $a->diffInMinutes($d);
                                                                    $h = intdiv($mins,60); $m = $mins % 60; $dur = sprintf('%02dh %02dmin', $h, $m);
                                                                } catch (\Exception $e) { $dur = '—'; }
                                                                $segmentList[] = ['type' => 'layover', 'airport' => $s['destination']['iata_code'] ?? '', 'dur' => $dur];
                                                            }
                                                        }
                                                    }
                                                @endphp

                                                @if(!empty($segmentList))
                                                    <div class="mt-2 small text-muted">
                                                        @foreach($segmentList as $seg)
                                                            @if($seg['type'] === 'segment')
                                                                <div class="d-flex justify-content-between align-items-center py-1">
                                                                    <div><strong>{{ \Carbon\Carbon::parse($seg['depart'])->format('h:i A') ?? '' }}</strong> {{ $seg['origin'] ?? '' }} <span class="small text-muted">→</span> <strong>{{ \Carbon\Carbon::parse($seg['arrive'])->format('h:i A') ?? '' }}</strong> {{ $seg['destination'] ?? '' }}</div>
                                                                    <div class="text-end small text-muted">{{ $seg['carrier'] ?? '' }} {{ $seg['flight_no'] ?? '' }} {{ $seg['aircraft'] ? '• ' . $seg['aircraft'] : '' }}</div>
                                                                </div>
                                                            @else
                                                                <div class="text-center py-1"><span class="small text-muted">Layover at <strong>{{ $seg['airport'] }}</strong> — {{ $seg['dur'] }}</span></div>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @endif

                                                <div class="d-flex justify-content-between align-items-center flight-meta">
                                                    <div class="text-muted">Cabin: <strong>{{ ucwords(str_replace('_',' ',$cabin)) }}</strong></div>
                                                    <div class="text-end">
                                                        <div class="fw-bold">{{ $flight['currency'] ?? '$' }} {{ number_format($flight['raw_price'] ?? 0, 2) }}</div>
                                                        <div class="mt-2">
                                                            @if(isset($leg['flight']))
                                                                <a href="{{ route('flight-details', ['provider' => $leg['provider'], 'flightId' => $leg['flight']['id'] ?? $leg['flightId'] ]) }}" class="btn btn-sm btn-outline-secondary me-1">Fare</a>
                                                                <a href="{{ route('flight-seat-selection', ['provider' => $leg['provider'], 'flightId' => $leg['flight']['id'] ?? $leg['flightId'] ]) }}" class="btn btn-sm btn-outline-secondary">Seats</a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="ms-3 text-end">
                                                <form action="{{ route('flights.multiway.cart.remove') }}" method="post">
                                                    @csrf
                                                    <input type="hidden" name="index" value="{{ $idx }}">
                                                    <button class="btn btn-outline-danger btn-sm">Remove</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="col-lg-4">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h5>Price Summary</h5>
                                    <p class="mb-1">Passengers: {{ $passengers }}</p>
                                    <p class="mb-1">Subtotal: {{ $currency ?? '$' }} {{ number_format($subtotal, 2) }}</p>
                                    <p class="mb-1">Taxes (est): {{ $currency ?? '$' }} {{ number_format($taxes, 2) }}</p>
                                    <hr>
                                    <h4 class="text-primary">Total: {{ $currency ?? '$' }} {{ number_format($total, 2) }}</h4>
                                    <div class="d-grid gap-2 mt-3">
                                        <a href="{{ url('/checkout') }}" class="btn btn-primary">Continue to Checkout</a>
                                        <a href="{{ route('flight-list') }}" class="btn btn-outline-secondary">Back to search</a>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <h6>{{ $packageTile['title'] }}</h6>
                                    <p class="small text-muted">{{ $packageTile['description'] }}</p>
                                    <a href="{{ $packageTile['cta'] }}" class="btn btn-sm btn-outline-primary">Explore Packages</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>

@endsection