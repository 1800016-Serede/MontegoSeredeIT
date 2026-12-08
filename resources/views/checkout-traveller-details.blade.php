@extends('layout.mainlayout')

@section('title', 'Traveller Details')

@section('content')
<div class="breadcrumb-bar breadcrumb-bg-05 text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-12">
                <h2 class="breadcrumb-title mb-2">Traveller Details</h2>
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
                    @php
                        $stored = $passengers ?? null;
                        $searchParams = session('flight_search_params', []);
                        $adults = (int)($searchParams['adults'] ?? 1);
                        $children = (int)($searchParams['children'] ?? 0);
                        $infants = (int)($searchParams['infants'] ?? 0);
                        $totalPassengers = max(1, $adults + $children + $infants, $passengersCount);
                    @endphp

                    <form action="{{ route('checkout.seats') }}" method="post">
                        @csrf
                        <h5 class="mb-3">Passengers ({{ $totalPassengers }})</h5>

                        @for($p = 0; $p < $totalPassengers; $p++)
                            @php
                                $pref = $stored[$p] ?? [];
                                if ($p < $adults) { $ptype = 'adult'; $pdefaultAge = 30; }
                                elseif ($p < $adults + $children) { $ptype = 'child'; $pdefaultAge = 8; }
                                else { $ptype = 'infant'; $pdefaultAge = 1; }
                                $pSelectedAge = $pref['age'] ?? $pdefaultAge;
                            @endphp

                            <div class="col-12 passenger-block mb-3 border rounded p-3">
                                <h6 class="mb-2">Passenger {{ $p + 1 }} <small class="text-muted">({{ ucfirst($ptype) }})</small></h6>
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-6">
                                        <label class="form-label">First Name</label>
                                        <input type="text" class="form-control" name="passengers[{{ $p }}][first_name]" value="{{ $pref['first_name'] ?? ($pref['name'] ?? '') }}" required>
                                        @error('passengers.' . $p . '.first_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-control" name="passengers[{{ $p }}][last_name]" value="{{ $pref['last_name'] ?? '' }}" required>
                                        @error('passengers.' . $p . '.last_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <label class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" name="passengers[{{ $p }}][date_of_birth]" value="{{ $pref['date_of_birth'] ?? '' }}">
                                        @error('passengers.' . $p . '.date_of_birth')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-2 mt-2">
                                        <label class="form-label">Age</label>
                                        <select class="form-select" name="passengers[{{ $p }}][age]">
                                            @for($i = 0; $i <= 100; $i++)
                                            <option value="{{ $i }}" @if($i == $pSelectedAge) selected @endif>{{ $i }}</option>
                                            @endfor
                                        </select>
                                        @error('passengers.' . $p . '.age')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-3 mt-2">
                                        <label class="form-label">Gender</label>
                                        <select class="form-select" name="passengers[{{ $p }}][gender]">
                                            <option value="">Select</option>
                                            <option value="male" @if(($pref['gender'] ?? '')=='male') selected @endif>Male</option>
                                            <option value="female" @if(($pref['gender'] ?? '')=='female') selected @endif>Female</option>
                                            <option value="other" @if(($pref['gender'] ?? '')=='other') selected @endif>Other</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4 mt-2">
                                        <label class="form-label">Nationality</label>
                                        <select class="form-select" name="passengers[{{ $p }}][nationality]">
                                            <option value="">Select</option>
                                            @foreach($countries as $c)
                                            <option value="{{ $c->id }}" @if(($pref['nationality'] ?? '') == $c->id) selected @endif>{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('passengers.' . $p . '.nationality')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-5 mt-2">
                                        <label class="form-label">Passport Number</label>
                                        <input type="text" class="form-control" name="passengers[{{ $p }}][passport_number]" value="{{ $pref['passport_number'] ?? '' }}">
                                        @error('passengers.' . $p . '.passport_number')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-3 mt-2">
                                        <label class="form-label">Passport Country</label>
                                        <select class="form-select" name="passengers[{{ $p }}][passport_country]">
                                            <option value="">Select</option>
                                            @foreach($countries as $c)
                                            <option value="{{ $c->id }}" @if(($pref['passport_country'] ?? '') == $c->id) selected @endif>{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('passengers.' . $p . '.passport_country')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-4 mt-2">
                                        <label class="form-label">Passport Expiry</label>
                                        <input type="date" class="form-control" name="passengers[{{ $p }}][passport_expiry]" value="{{ $pref['passport_expiry'] ?? '' }}">
                                        <div class="small text-muted mt-1">Must be valid after your final arrival date.</div>
                                        @error('passengers.' . $p . '.passport_expiry')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        @endfor

                        <div class="d-flex justify-content-between mt-2">
                            <a href="{{ route('checkout.entry') }}" class="btn btn-outline-secondary">Back</a>
                            <button class="btn btn-primary" type="submit">Proceed to Seats & Extras</button>
                        </div>
                    </form>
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

                                <div class="mt-2 small text-muted">Contact email: {{ session('checkout_contact_email', '') }}</div>
                                <div class="mt-1 small text-muted">Phone: {{ session('checkout_phone', '') }}</div>

                            </div>
                        </div>
                    </div>
                </div>

                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label">Contact Email</label>
                                <input type="email" class="form-control" name="contact_email" value="{{ $user ? $user->email : '' }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" value="{{ $user ? $user->phone : '' }}">
                            </div>
                        </div>

                        <div class="col-lg-12 mt-2">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('checkout.entry') }}" class="btn btn-outline-secondary">Back</a>
                                <button class="btn btn-primary" type="submit">Proceed to Seats & Extras</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection