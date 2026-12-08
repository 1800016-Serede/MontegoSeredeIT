@extends('layout.mainlayout')

@section('title', 'Review & Pay')

@section('content')
<div class="breadcrumb-bar breadcrumb-bg-05 text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-12">
                <h2 class="breadcrumb-title mb-2">Review & Pay</h2>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="mb-3">
                            <h5 class="mb-2">1. Traveler Details <a href="{{ route('checkout.traveller_details') }}" class="small ms-2">Edit</a></h5>
                            @if(empty($passengersData))
                                <p class="text-muted">No traveler details provided. <a href="{{ route('checkout.traveller_details') }}">Add passengers</a></p>
                            @else
                                @foreach($passengersData as $i => $p)
                                    <div class="border-bottom py-2">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <strong>{{ $p['first_name'] ?? ($p['name'] ?? 'Passenger') }} {{ $p['last_name'] ?? '' }}</strong>
                                                <div class="small text-muted">{{ $p['email'] ?? '' }}</div>
                                                <div class="small text-muted">Passport: {{ $p['passport_number'] ?? '—' }} @if(!empty($p['passport_country'])) ({{ optional(\App\Models\Country::find($p['passport_country']))->iso ?? '' }}) @endif</div>
                                            </div>
                                            <div class="small text-muted">{{ $p['age'] ?? '' }} yrs</div>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="mt-2 small text-muted border-top pt-2">
                                    <div><strong>Contact:</strong> {{ $contactEmail ?? '' }} {{ $contactPhone ? '• ' . $contactPhone : '' }}</div>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <h5 class="mb-2">2. Seats & Extras <a href="{{ route('checkout.seats') }}" class="small ms-2">Edit</a></h5>
                            @if(empty($selected))
                                <p class="text-muted">No flights selected.</p>
                            @else
                                @foreach($selected as $idx => $leg)
                                    <div class="border-bottom py-2">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <strong>Leg {{ $idx+1 }}:</strong>
                                                <div class="small text-muted">{{ $leg['flight']['origin_code'] ?? '' }} → {{ $leg['flight']['destination_code'] ?? '' }} • {{ $leg['flight']['airline_name'] ?? '—' }}</div>
                                                @if(!empty($selectedSeats[$idx]))
                                                    <div class="small text-success">Seats: {{ implode(', ', array_column($selectedSeats[$idx], 'seat_code')) }}</div>
                                                @else
                                                    <div class="small text-muted">No seats selected</div>
                                                @endif
                                            </div>
                                            <div class="text-end">
                                                <a href="{{ route('checkout.seats.leg', ['index' => $idx, 'provider' => $leg['provider'], 'flightId' => $leg['flight']['id'] ?? $leg['flightId'] ]) }}" class="btn btn-sm btn-outline-primary">Choose Seats</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="py-2">
                                    <strong>Extras</strong>
                                    <div class="small text-muted">Checked bags: {{ $extras['checked_bags'] ?? 0 }} • Priority: {{ !empty($extras['priority_security']) ? 'Yes' : 'No' }} • Pets: {{ !empty($extras['pets']) ? 'Yes' : 'No' }}</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="mb-3">Price Summary</h5>
                                @foreach($selected as $idx => $leg)
                                    <div class="d-flex justify-content-between mb-2">
                                        <div class="small">{{ $leg['flight']['origin_code'] ?? '' }} - {{ $leg['flight']['destination_code'] ?? '' }} {{ isset($leg['flight']['departure_time']) ? '• ' . \Carbon\Carbon::parse($leg['flight']['departure_time'])->format('M j') : '' }}</div>
                                        <div class="small">{{ $leg['flight']['currency'] ?? '$' }} {{ number_format($leg['flight']['raw_price'] ?? 0, 2) }}</div>
                                    </div>
                                @endforeach

                                <hr>
                                <div class="d-flex justify-content-between">
                                    <div>Extras</div>
                                    <div>{{ $currency ?? '$' }} {{ number_format($extrasCost, 2) }}</div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <div>Taxes & Fees</div>
                                    <div>{{ $currency ?? '$' }} {{ number_format($taxes, 2) }}</div>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div><strong>Total</strong></div>
                                    <div><h4 class="text-primary">{{ $currency ?? '$' }} {{ number_format($total, 2) }}</h4></div>
                                </div>

                                <form action="{{ route('checkout.confirm') }}" method="post" class="mt-3">
                                    @csrf
                                    <button type="submit" class="btn btn-primary w-100">Pay & Book</button>
                                    <a href="{{ route('checkout.seats') }}" class="btn btn-outline-secondary w-100 mt-2">Back</a>
                                </form>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h6>Secure Payment</h6>
                                <p class="small text-muted">We support Stripe, PayPal and others. You will be redirected to the payment provider.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection