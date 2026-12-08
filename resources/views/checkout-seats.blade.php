@extends('layout.mainlayout')

@section('title', 'Seats & Extras')

@section('content')
<div class="breadcrumb-bar breadcrumb-bg-05 text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-12">
                <h2 class="breadcrumb-title mb-2">Seats & Extras</h2>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="mb-3">Selected Flights & Seat Selection</h5>
                        <style>
                            .checkout-seat-card { border-radius:8px; padding:12px; background:linear-gradient(180deg,#ffffff,#fbfdff); box-shadow:0 1px 2px rgba(16,24,40,0.03); }
                            .checkout-seat-card .logo img { height:40px; max-width:140px; object-fit:contain; }
                            .checkout-seat-card .route { font-weight:600; display:flex; align-items:center; gap:12px; }
                            .checkout-seat-card .route .city { font-weight:700; }
                            .route-line { position:relative; flex:1; display:flex; align-items:center; overflow:hidden; }
                            .route-line .line { height:2px; background:#e6eef8; width:100%; border-radius:2px; position:relative; z-index:1; }
                            .route-line .plane { position:absolute; left:2%; top:50%; transform:translate(-50%,-50%); background:#fff; border:2px solid #e6f2ff; color:#0d6efd; width:30px; height:30px; display:flex; align-items:center; justify-content:center; border-radius:50%; box-shadow:0 1px 2px rgba(16,24,40,0.06); animation:plane-slide 4s linear infinite; z-index:2; }
                            @keyframes plane-slide { 0%{ left:2%; transform:translate(-50%,-50%) rotate(-12deg);} 50%{ left:98%; transform:translate(-50%,-50%) rotate(12deg);} 100%{ left:2%; transform:translate(-50%,-50%) rotate(-12deg);} }
                            .route { margin-top:-12px; }
                            .route .arrival { min-width:110px; display:flex; flex-direction:column; justify-content:center; align-items:flex-end; }                            .departure-inline { min-width:120px; display:flex; flex-direction:column; justify-content:center; align-items:flex-start; }                            .route .arrival .fw-bold { line-height:1; font-size:1rem; }
                            .checkout-seat-card .sub { font-size:13px; color:#6b7280; }
                            .seat-badge { background:#eef7ff; color:#0d6efd; padding:4px 8px; border-radius:6px; font-size:12px; }
                            .seat-selected-list span { display:inline-block; margin-right:6px; margin-bottom:6px; padding:4px 8px; background:#f1f5f9; border-radius:6px; font-size:13px; }
                        </style>

                        @if(empty($selected))
                            <p class="text-muted">No flights selected. <a href="{{ route('flight-list') }}">Search flights</a></p>
                        @else
                            @foreach($selected as $idx => $leg)
                                @php
                                    $flight = $leg['flight'] ?? null;
                                    $dep = $flight['departure_time'] ?? null;
                                    $arr = $flight['arrival_time'] ?? null;
                                    $depTime = $dep ? \Carbon\Carbon::parse($dep)->format('h:i A') : '';
                                    $arrTime = $arr ? \Carbon\Carbon::parse($arr)->format('h:i A') : '';
                                    $stops = $flight['stops'] ?? (isset($flight['segments']) ? max(0, count($flight['segments']) - 1) : 0);
                                    $stopCities = [];
                                    if (isset($flight['segments']) && is_array($flight['segments']) && count($flight['segments']) > 1) {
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
                                                if (isset($seg['origin'])) {
                                                    if (is_array($seg['origin'])) {
                                                        $candidates[] = $seg['origin']['iata'] ?? null;
                                                        $candidates[] = $seg['origin']['iataCode'] ?? null;
                                                    } else { $candidates[] = $seg['origin']; }
                                                }
                                                $found = null; foreach ($candidates as $cand) { if (!empty($cand)) { $found = $cand; break; } }
                                                if (!empty($found)) $stopCities[] = strtoupper($found);
                                            }
                                        }
                                    }
                                    if (empty($stopCities) && !empty($flight['stopovers']) && is_array($flight['stopovers'])) {
                                        foreach ($flight['stopovers'] as $s) {
                                            $code = $s['iata'] ?? $s['airport'] ?? $s['iata_code'] ?? $s['code'] ?? null;
                                            if (!empty($code)) $stopCities[] = strtoupper($code);
                                        }
                                    }
                                @endphp
                                <div class="mb-3 checkout-seat-card">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <div class="logo me-3">
                                                @if(isset($flight['airline_logo']))
                                                    <img src="{{ $flight['airline_logo'] }}" alt="logo" onerror="this.style.display='none'" />
                                                @else
                                                    <div class="fw-bold text-primary fs-4">✈</div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="route">
                                                    <div class="d-flex align-items-center">
                                                        <div class="departure-inline me-3 text-start">
                                                            <div class="fw-bold">{{ $depTime }}</div>
                                                            <div class="small text-muted">{{ $flight['origin_code'] ?? '' }}</div>
                                                        </div>
                                                        <div class="flex-fill">
                                                            <div class="w-100 text-center small text-muted mb-1 duration">{{ $durationText ?? ($flight['duration'] ?? '') }}</div>
                                                            <div class="route-line position-relative mx-auto" style="max-width:420px;">
                                                                <div class="line"></div>
                                                                <div class="plane"><i class="isax isax-airplane"></i></div>
                                                            </div>
                                                        </div>
                                                        <div class="ms-1 arrival-inline text-end">
                                                            <div class="fw-bold">{{ $arrTime }}</div>
                                                            <div class="small text-muted">{{ $flight['destination_code'] ?? '' }}</div>
                                                        </div>
                                                    </div>
                                                    <div class="w-100 text-center small text-muted mt-1 stops">@if($stops > 0 && !empty($stopCities)){{ implode(' → ', $stopCities) }}@elseif($stops > 0){{ $stops }} {{ $stops>1 ? 'stops' : 'stop' }}@endif</div>   
                                                </div>
                                                <div class="sub mt-1">{{ $flight['airline_name'] ?? 'Unknown Airline' }}</div>
                                            </div>
                                        </div>
                                        <div class="text-end d-flex flex-column justify-content-center align-items-end">
                                            @if(isset($selectedSeats[$idx]) && !empty($selectedSeats[$idx]))
                                                <div class="seat-selected-list mb-2">@foreach($selectedSeats[$idx] as $s)<span>{{ $s['seat_code'] ?? '' }}</span>@endforeach</div>
                                            @else
                                                <div class="small text-muted mb-2">No seats selected</div>
                                            @endif
                                            <div>
                                                <button data-provider="{{ $leg['provider'] ?? '' }}" data-flightid="{{ $leg['flight']['id'] ?? $leg['flightId'] ?? '' }}" data-idx="{{ $idx }}" class="btn btn-sm btn-outline-primary select-seats">Choose Seats</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Extras</h5>
                        <form action="{{ route('checkout.seats.save') }}" method="post">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">Checked Bags (per passenger)</label>
                                <input type="number" name="checked_bags" min="0" max="5" value="{{ $extras['checked_bags'] ?? 0 }}" class="form-control" />
                            </div>
                            <div class="form-check mb-2">
                                <input type="checkbox" name="priority_security" id="priority_security" class="form-check-input" {{ !empty($extras['priority_security']) ? 'checked' : '' }}>
                                <label for="priority_security" class="form-check-label">Priority Security <small class="text-muted">Add before check-in to save time</small></label>
                            </div>
                            <div class="form-check mb-2">
                                <input type="checkbox" name="pets" id="pets" class="form-check-input" {{ !empty($extras['pets']) ? 'checked' : '' }}>
                                <label for="pets" class="form-check-label">Pets <small class="text-muted">Dog or cat, 20 lbs or less. One per traveler</small></label>
                            </div>

                            <hr>
                            <div>
                                <p class="mb-1">Subtotal: {{ $currency ?? '$' }} {{ number_format($subtotal, 2) }}</p>
                                <p class="mb-1">Extras: {{ $currency ?? '$' }} {{ number_format($extrasCost, 2) }}</p>
                                <p class="mb-1">Taxes: {{ $currency ?? '$' }} {{ number_format($taxes, 2) }}</p>
                                <h4>Total: {{ $currency ?? '$' }} {{ number_format($total, 2) }}</h4>
                            </div>

                            <div class="d-flex justify-content-between mt-3">
                                <a href="{{ route('checkout.traveller_details') }}" class="btn btn-outline-secondary">Back</a>
                                <button type="submit" class="btn btn-primary">Continue to Review</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-body">
                        <h6>Extras pricing</h6>
                        <p class="small mb-1">Checked Bags: {{ $currency ?? '$' }} {{ number_format($bagPrice, 2) }} each</p>
                        <p class="small mb-1">Priority Security: {{ $currency ?? '$' }} {{ number_format($priorityPrice, 2) }} per passenger</p>
                        <p class="small mb-1">Pet fee: {{ $currency ?? '$' }} {{ number_format($petPrice, 2) }} per pet</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h6>Price Summary</h6>
                        <p class="mb-1">Subtotal: {{ $currency ?? '$' }} {{ number_format($subtotal, 2) }}</p>
                        <p class="mb-1">Extras: {{ $currency ?? '$' }} {{ number_format($extrasCost, 2) }}</p>
                        <p class="mb-1">Taxes: {{ $currency ?? '$' }} {{ number_format($taxes, 2) }}</p>
                        <hr>
                        <h5>Total: {{ $currency ?? '$' }} {{ number_format($total, 2) }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Seat selection modal -->
        <div class="modal fade" id="seatModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Select Seats</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="seatModalBody">
                        <div class="text-center py-4">
                            <div class="spinner-border" role="status"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.select-seats').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                const provider = this.dataset.provider;
                const flightId = this.dataset.flightid;
                const idx = this.dataset.idx;
                const url = `{{ url('/checkout/seats/leg') }}/${idx}/${provider}/${flightId}`;

                const modal = new bootstrap.Modal(document.getElementById('seatModal'));
                const body = document.getElementById('seatModalBody');
                body.innerHTML = '<div class="text-center py-4"><div class="spinner-border" role="status"></div></div>';
                modal.show();

                fetch(url).then(r => {
                    if (!r.ok) throw new Error('Network error');
                    return r.text();
                }).then(html => {
                    body.innerHTML = html;
                }).catch(err => {
                    body.innerHTML = '<div class="alert alert-danger">Failed to load seat map.</div>';
                });
            });
        });
    });
</script>

@endsection