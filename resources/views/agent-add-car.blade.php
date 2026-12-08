<?php $page="agent-add-car";?>
@extends('layout.mainlayout')

@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'add-car'])
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    <form action="{{ route('agent.add-car.store') }}" method="POST" enctype="multipart/form-data" id="addCarForm">
                        @csrf

                        {{-- Section 1: Vehicle Specifications --}}
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-car me-2"></i>1. Vehicle Specifications</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Make <span class="text-danger">*</span></label>
                                            <select class="form-select @error('make') is-invalid @enderror" name="make" id="carMake" required>
                                                <option value="">Select Make</option>
                                                @php
                                                    $makes = ['Toyota', 'Nissan', 'Honda', 'Mazda', 'Mitsubishi', 'Suzuki', 'Subaru', 'Isuzu', 
                                                              'Mercedes-Benz', 'BMW', 'Audi', 'Volkswagen', 'Land Rover', 'Range Rover', 
                                                              'Jeep', 'Ford', 'Chevrolet', 'Hyundai', 'Kia', 'Peugeot', 'Lexus', 'Porsche'];
                                                @endphp
                                                @foreach($makes as $make)
                                                    <option value="{{ $make }}" {{ old('make') == $make ? 'selected' : '' }}>{{ $make }}</option>
                                                @endforeach
                                                <option value="other">Other (Type Below)</option>
                                            </select>
                                            <input type="text" class="form-control mt-2 d-none" id="customMake" placeholder="Enter make">
                                            @error('make')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Model <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                                   name="model" value="{{ old('model') }}" required
                                                   placeholder="e.g., Land Cruiser, Prado, Note">
                                            @error('model')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Category <span class="text-danger">*</span></label>
                                            <select class="form-select @error('car_category') is-invalid @enderror" name="car_category" required>
                                                <option value="">Select Category</option>
                                                @foreach($categories as $value => $label)
                                                    <option value="{{ $value }}" {{ old('car_category') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            @error('car_category')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Year <span class="text-danger">*</span></label>
                                            <select class="form-select @error('year') is-invalid @enderror" name="year" required>
                                                <option value="">Select Year</option>
                                                @for($y = date('Y') + 1; $y >= 2000; $y--)
                                                    <option value="{{ $y }}" {{ old('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                                @endfor
                                            </select>
                                            @error('year')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Transmission <span class="text-danger">*</span></label>
                                            <select class="form-select @error('transmission') is-invalid @enderror" name="transmission" required>
                                                <option value="">Select</option>
                                                <option value="automatic" {{ old('transmission') == 'automatic' ? 'selected' : '' }}>Automatic</option>
                                                <option value="manual" {{ old('transmission') == 'manual' ? 'selected' : '' }}>Manual</option>
                                            </select>
                                            @error('transmission')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Fuel Type <span class="text-danger">*</span></label>
                                            <select class="form-select @error('fuel_type') is-invalid @enderror" name="fuel_type" required>
                                                <option value="">Select</option>
                                                <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                                <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                                <option value="hybrid" {{ old('fuel_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                                <option value="electric" {{ old('fuel_type') == 'electric' ? 'selected' : '' }}>Electric</option>
                                            </select>
                                            @error('fuel_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Engine (cc)</label>
                                            <input type="number" class="form-control" name="engine_capacity_cc" 
                                                   value="{{ old('engine_capacity_cc') }}" placeholder="e.g., 2500" min="500" max="10000">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Color</label>
                                            <input type="text" class="form-control" name="color" 
                                                   value="{{ old('color') }}" placeholder="e.g., White Pearl">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 2: Capacity & Features --}}
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-people me-2"></i>2. Capacity & Features</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Passengers <span class="text-danger">*</span></label>
                                            <select class="form-select @error('seats') is-invalid @enderror" name="seats" required>
                                                @for($i = 2; $i <= 15; $i++)
                                                    <option value="{{ $i }}" {{ old('seats', 5) == $i ? 'selected' : '' }}>{{ $i }}-seater</option>
                                                @endfor
                                            </select>
                                            @error('seats')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Doors <span class="text-danger">*</span></label>
                                            <select class="form-select @error('doors') is-invalid @enderror" name="doors" required>
                                                <option value="2" {{ old('doors') == 2 ? 'selected' : '' }}>2-door</option>
                                                <option value="3" {{ old('doors') == 3 ? 'selected' : '' }}>3-door</option>
                                                <option value="4" {{ old('doors', 4) == 4 ? 'selected' : '' }}>4-door</option>
                                                <option value="5" {{ old('doors') == 5 ? 'selected' : '' }}>5-door</option>
                                            </select>
                                            @error('doors')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Large Bags</label>
                                            <input type="number" class="form-control" name="large_bags" 
                                                   value="{{ old('large_bags', 2) }}" min="0" max="10">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Small Bags</label>
                                            <input type="number" class="form-control" name="small_bags" 
                                                   value="{{ old('small_bags', 1) }}" min="0" max="10">
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Amenities & Features</label>
                                        <div class="row">
                                            @php
                                                $amenities = [
                                                    'ac' => 'Air Conditioning (A/C)',
                                                    'gps' => 'GPS Navigation',
                                                    'bluetooth' => 'Bluetooth',
                                                    'apple_carplay' => 'Apple CarPlay',
                                                    'android_auto' => 'Android Auto',
                                                    'usb_charger' => 'USB Charger',
                                                    'roof_rack' => 'Roof Rack',
                                                    'child_seat' => 'Child Seat Available',
                                                    'sunroof' => 'Sunroof',
                                                    'leather_seats' => 'Leather Seats',
                                                    'heated_seats' => 'Heated Seats',
                                                    'cruise_control' => 'Cruise Control',
                                                    'reverse_camera' => 'Reverse Camera',
                                                    'parking_sensors' => 'Parking Sensors',
                                                    'airbags' => 'Airbags',
                                                    'abs' => 'ABS Brakes',
                                                    '4wd' => '4WD / AWD',
                                                    'spare_tire' => 'Spare Tire',
                                                    'first_aid' => 'First Aid Kit',
                                                    'fire_extinguisher' => 'Fire Extinguisher',
                                                ];
                                            @endphp
                                            @foreach($amenities as $key => $label)
                                                <div class="col-md-3 col-6">
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="amenities[]" value="{{ $key }}" 
                                                               id="amenity_{{ $key }}"
                                                               {{ in_array($key, old('amenities', ['ac', 'airbags'])) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="amenity_{{ $key }}">{{ $label }}</label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 3: Location & Availability --}}
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-location me-2"></i>3. Location & Availability</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">City <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <select class="form-select @error('city_name') is-invalid @enderror" 
                                                        name="city_name" id="citySelect" required>
                                                    <option value="">Select City</option>
                                                    @foreach($cities as $city)
                                                        <option value="{{ $city->name }}" {{ old('city_name') == $city->name ? 'selected' : '' }}>
                                                            {{ $city->name }}
                                                        </option>
                                                    @endforeach
                                                    <option value="__add_new__">+ Add New City</option>
                                                </select>
                                            </div>
                                            <input type="text" class="form-control mt-2 d-none" id="newCityInput" 
                                                   placeholder="Enter new city name">
                                            @error('city_name')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Country <span class="text-danger">*</span></label>
                                            <select class="form-select @error('country_id') is-invalid @enderror" name="country_id" required>
                                                <option value="">Select Country</option>
                                                @foreach($countries as $country)
                                                    <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                                        {{ $country->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('country_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Nearest Airport (IATA)</label>
                                            <select class="form-select" name="nearest_airport_code">
                                                <option value="">Select Airport</option>
                                                @foreach($airports as $airport)
                                                    <option value="{{ $airport->iata }}" {{ old('nearest_airport_code') == $airport->iata ? 'selected' : '' }}>
                                                        {{ $airport->iata }} - {{ $airport->name }} ({{ $airport->city }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Branch / Pickup Point <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('branch_name') is-invalid @enderror" 
                                                   name="branch_name" value="{{ old('branch_name') }}" required
                                                   placeholder="e.g., JKIA Airport, Westlands, Mombasa CBD">
                                            @error('branch_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Branch Address</label>
                                            <input type="text" class="form-control" name="branch_address" 
                                                   value="{{ old('branch_address') }}" 
                                                   placeholder="Full address for GPS and directions">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Latitude</label>
                                            <input type="text" class="form-control" name="latitude" 
                                                   value="{{ old('latitude') }}" placeholder="e.g., -1.3192">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Longitude</label>
                                            <input type="text" class="form-control" name="longitude" 
                                                   value="{{ old('longitude') }}" placeholder="e.g., 36.9278">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Delivery Options</label>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="airport_pickup" 
                                                               value="1" id="airportPickup" {{ old('airport_pickup') ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="airportPickup">
                                                            <i class="isax isax-airplane me-1"></i>Airport Pickup
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="hotel_delivery" 
                                                               value="1" id="hotelDelivery" {{ old('hotel_delivery') ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="hotelDelivery">
                                                            <i class="isax isax-building me-1"></i>Hotel Delivery
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 4: Pricing & Policies --}}
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="card-title mb-0"><i class="isax isax-wallet-money me-2"></i>4. Pricing & Policies</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Daily Rate <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('daily_rate') is-invalid @enderror" 
                                                   name="daily_rate" value="{{ old('daily_rate') }}" step="0.01" min="0" required
                                                   placeholder="e.g., 5000">
                                            @error('daily_rate')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Currency <span class="text-danger">*</span></label>
                                            <select class="form-select @error('currency_id') is-invalid @enderror" name="currency_id" required>
                                                <option value="">Select Currency</option>
                                                @foreach($currencies as $currency)
                                                    <option value="{{ $currency->id }}" {{ old('currency_id') == $currency->id ? 'selected' : '' }}>
                                                        {{ $currency->code }} - {{ $currency->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('currency_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Weekly Rate</label>
                                            <input type="number" class="form-control" name="weekly_rate" 
                                                   value="{{ old('weekly_rate') }}" step="0.01" min="0"
                                                   placeholder="7+ day rate">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Weekly Discount (%)</label>
                                            <input type="number" class="form-control" name="weekly_discount_percent" 
                                                   value="{{ old('weekly_discount_percent') }}" step="0.01" min="0" max="100"
                                                   placeholder="e.g., 10">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Monthly Rate</label>
                                            <input type="number" class="form-control" name="monthly_rate" 
                                                   value="{{ old('monthly_rate') }}" step="0.01" min="0"
                                                   placeholder="30+ day rate">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Monthly Discount (%)</label>
                                            <input type="number" class="form-control" name="monthly_discount_percent" 
                                                   value="{{ old('monthly_discount_percent') }}" step="0.01" min="0" max="100"
                                                   placeholder="e.g., 20">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Min. Rental Days</label>
                                            <input type="number" class="form-control" name="minimum_rental_days" 
                                                   value="{{ old('minimum_rental_days', 1) }}" min="1" max="30">
                                        </div>
                                    </div>

                                    <div class="col-12"><hr class="my-3"><h6 class="text-muted mb-3">Security Deposit</h6></div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Deposit Amount</label>
                                            <input type="number" class="form-control" name="security_deposit" 
                                                   value="{{ old('security_deposit') }}" step="0.01" min="0"
                                                   placeholder="e.g., 50000">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Deposit Currency</label>
                                            <select class="form-select" name="deposit_currency">
                                                <option value="KES" {{ old('deposit_currency', 'KES') == 'KES' ? 'selected' : '' }}>KES (Kenya Shilling)</option>
                                                <option value="USD" {{ old('deposit_currency') == 'USD' ? 'selected' : '' }}>USD (US Dollar)</option>
                                                <option value="EUR" {{ old('deposit_currency') == 'EUR' ? 'selected' : '' }}>EUR (Euro)</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Payment Options</label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="mpesa_deposit_accepted" 
                                                       value="1" id="mpesaDeposit" {{ old('mpesa_deposit_accepted', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="mpesaDeposit">
                                                    <span class="badge bg-success me-1">M-Pesa</span> Deposit Accepted
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12"><hr class="my-3"><h6 class="text-muted mb-3">Mileage Policy</h6></div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Mileage Policy <span class="text-danger">*</span></label>
                                            <select class="form-select @error('mileage_policy') is-invalid @enderror" 
                                                    name="mileage_policy" id="mileagePolicy" required>
                                                <option value="unlimited" {{ old('mileage_policy', 'unlimited') == 'unlimited' ? 'selected' : '' }}>Unlimited Mileage</option>
                                                <option value="limited" {{ old('mileage_policy') == 'limited' ? 'selected' : '' }}>Limited Mileage</option>
                                            </select>
                                            @error('mileage_policy')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4" id="mileageLimitGroup" style="{{ old('mileage_policy') == 'limited' ? '' : 'display:none' }}">
                                        <div class="mb-3">
                                            <label class="form-label">Daily Limit (km)</label>
                                            <input type="number" class="form-control" name="daily_mileage_limit" 
                                                   value="{{ old('daily_mileage_limit', 200) }}" min="50" max="1000"
                                                   placeholder="e.g., 200">
                                        </div>
                                    </div>

                                    <div class="col-md-4" id="excessRateGroup" style="{{ old('mileage_policy') == 'limited' ? '' : 'display:none' }}">
                                        <div class="mb-3">
                                            <label class="form-label">Excess Rate (per km)</label>
                                            <input type="number" class="form-control" name="excess_mileage_rate" 
                                                   value="{{ old('excess_mileage_rate') }}" step="0.01" min="0"
                                                   placeholder="e.g., 15">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 5: Driver Options (Kenya Specific) --}}
                        <div class="card mb-4">
                            <div class="card-header bg-danger text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-driver me-2"></i>5. Driver & Rental Requirements</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Rental Options</label>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="checkbox" name="self_drive_available" 
                                                               value="1" id="selfDrive" {{ old('self_drive_available', true) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="selfDrive">
                                                            <strong>Self-Drive</strong>
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="checkbox" name="chauffeur_available" 
                                                               value="1" id="chauffeurAvailable" {{ old('chauffeur_available') ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="chauffeurAvailable">
                                                            <strong>With Chauffeur</strong>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6" id="chauffeurRateGroup" style="{{ old('chauffeur_available') ? '' : 'display:none' }}">
                                        <div class="mb-3">
                                            <label class="form-label">Chauffeur Daily Rate</label>
                                            <input type="number" class="form-control" name="chauffeur_daily_rate" 
                                                   value="{{ old('chauffeur_daily_rate') }}" step="0.01" min="0"
                                                   placeholder="e.g., 3000 (additional per day)">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Min. Driver Age</label>
                                            <input type="number" class="form-control" name="minimum_driver_age" 
                                                   value="{{ old('minimum_driver_age', 21) }}" min="18" max="70">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Min. License Years</label>
                                            <input type="number" class="form-control" name="minimum_license_years" 
                                                   value="{{ old('minimum_license_years', 1) }}" min="0" max="10">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Cross-Border</label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="cross_border_allowed" 
                                                       value="1" id="crossBorder" {{ old('cross_border_allowed') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="crossBorder">
                                                    Allow cross-border travel (Tanzania, Uganda, Rwanda, etc.)
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 6: Insurance & Documentation (Admin) --}}
                        <div class="card mb-4">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-document me-2"></i>6. Insurance & Documentation <small>(Internal Use)</small></h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info mb-3">
                                    <i class="isax isax-info-circle me-2"></i>This information is for your records only and will not be displayed to customers.
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">License Plate</label>
                                            <input type="text" class="form-control" name="license_plate" 
                                                   value="{{ old('license_plate') }}" placeholder="e.g., KDD 123A">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">VIN Number</label>
                                            <input type="text" class="form-control" name="vin_number" 
                                                   value="{{ old('vin_number') }}" placeholder="Vehicle ID Number">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Insurance Type</label>
                                            <select class="form-select" name="insurance_type">
                                                <option value="basic" {{ old('insurance_type') == 'basic' ? 'selected' : '' }}>Basic</option>
                                                <option value="comprehensive" {{ old('insurance_type', 'comprehensive') == 'comprehensive' ? 'selected' : '' }}>Comprehensive</option>
                                                <option value="full_coverage" {{ old('insurance_type') == 'full_coverage' ? 'selected' : '' }}>Full Coverage</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Insurance Provider</label>
                                            <input type="text" class="form-control" name="insurance_provider" 
                                                   value="{{ old('insurance_provider') }}" placeholder="e.g., Britam, Jubilee">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Insurance Expiry</label>
                                            <input type="date" class="form-control" name="insurance_expiry" 
                                                   value="{{ old('insurance_expiry') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Inspection Expiry</label>
                                            <input type="date" class="form-control" name="inspection_expiry" 
                                                   value="{{ old('inspection_expiry') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 7: Media --}}
                        <div class="card mb-4">
                            <div class="card-header bg-dark text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-gallery me-2"></i>7. Photos & Media</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Featured Image <span class="text-danger">*</span></label>
                                            <input type="file" class="form-control @error('featured_image') is-invalid @enderror" 
                                                   name="featured_image" accept="image/*" required id="featuredImageInput">
                                            @error('featured_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Main photo (exterior front view recommended)</small>
                                            <div id="featuredImagePreview" class="mt-2"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Video URL</label>
                                            <input type="url" class="form-control" name="video_url" 
                                                   value="{{ old('video_url') }}" 
                                                   placeholder="https://www.youtube.com/watch?v=...">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Exterior Photos</label>
                                            <input type="file" class="form-control" name="exterior_images[]" 
                                                   accept="image/*" multiple id="exteriorImagesInput">
                                            <small class="text-muted">Front, side, rear views</small>
                                            <div id="exteriorPreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Interior Photos</label>
                                            <input type="file" class="form-control" name="interior_images[]" 
                                                   accept="image/*" multiple id="interiorImagesInput">
                                            <small class="text-muted">Dashboard, seats, cargo area</small>
                                            <div id="interiorPreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 8: Description & Contact --}}
                        <div class="card mb-4">
                            <div class="card-header" style="background-color: #6f42c1; color: white;">
                                <h5 class="card-title mb-0"><i class="isax isax-edit-2 me-2"></i>8. Description & Contact</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Vehicle Description</label>
                                            <textarea class="form-control" name="description" rows="4"
                                                      placeholder="Describe the vehicle condition, special features, what makes it great for rentals...">{{ old('description') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Rental Terms & Conditions</label>
                                            <textarea class="form-control" name="rental_terms" rows="3"
                                                      placeholder="Fuel policy, cleaning fees, late return charges, accident procedures...">{{ old('rental_terms') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Pickup Instructions</label>
                                            <textarea class="form-control" name="pickup_instructions" rows="2"
                                                      placeholder="Directions to pickup location, parking info, what to bring (ID, license, deposit)...">{{ old('pickup_instructions') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Contact Phone <span class="text-danger">*</span></label>
                                            <input type="tel" class="form-control @error('contact_phone') is-invalid @enderror" 
                                                   name="contact_phone" value="{{ old('contact_phone') }}" required
                                                   placeholder="+254 700 123456">
                                            @error('contact_phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Contact Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control @error('contact_email') is-invalid @enderror" 
                                                   name="contact_email" value="{{ old('contact_email') }}" required
                                                   placeholder="rentals@yourcompany.com">
                                            @error('contact_email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">WhatsApp</label>
                                            <input type="tel" class="form-control" name="contact_whatsapp" 
                                                   value="{{ old('contact_whatsapp') }}" 
                                                   placeholder="+254 700 123456">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Submit Section --}}
                        <div class="card">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_featured" 
                                                   value="1" id="isFeatured" {{ old('is_featured') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="isFeatured">
                                                <strong>Feature this vehicle</strong> (appears in homepage carousels)
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('agent.listings') }}" class="btn btn-secondary">
                                                <i class="isax isax-close-circle me-1"></i>Cancel
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="isax isax-tick-circle me-1"></i>Add Vehicle
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Make selection with custom input
            const carMakeSelect = document.getElementById('carMake');
            const customMake = document.getElementById('customMake');
            
            carMakeSelect.addEventListener('change', function() {
                if (this.value === 'other') {
                    customMake.classList.remove('d-none');
                    customMake.required = true;
                    customMake.name = 'make';
                    this.name = '';
                    customMake.focus();
                } else {
                    customMake.classList.add('d-none');
                    customMake.required = false;
                    customMake.name = '';
                    this.name = 'make';
                }
            });

            // City selection with "Add New" option
            const citySelect = document.getElementById('citySelect');
            const newCityInput = document.getElementById('newCityInput');
            
            citySelect.addEventListener('change', function() {
                if (this.value === '__add_new__') {
                    newCityInput.classList.remove('d-none');
                    newCityInput.required = true;
                    newCityInput.focus();
                    this.name = '';
                    newCityInput.name = 'city_name';
                } else {
                    newCityInput.classList.add('d-none');
                    newCityInput.required = false;
                    newCityInput.value = '';
                    this.name = 'city_name';
                    newCityInput.name = '';
                }
            });

            // Mileage policy toggle
            const mileagePolicy = document.getElementById('mileagePolicy');
            const mileageLimitGroup = document.getElementById('mileageLimitGroup');
            const excessRateGroup = document.getElementById('excessRateGroup');
            
            mileagePolicy.addEventListener('change', function() {
                if (this.value === 'limited') {
                    mileageLimitGroup.style.display = '';
                    excessRateGroup.style.display = '';
                } else {
                    mileageLimitGroup.style.display = 'none';
                    excessRateGroup.style.display = 'none';
                }
            });

            // Chauffeur toggle
            const chauffeurCheckbox = document.getElementById('chauffeurAvailable');
            const chauffeurRateGroup = document.getElementById('chauffeurRateGroup');
            
            chauffeurCheckbox.addEventListener('change', function() {
                chauffeurRateGroup.style.display = this.checked ? '' : 'none';
            });

            // Image previews
            function setupImagePreview(inputId, previewId, maxHeight = '150px') {
                const input = document.getElementById(inputId);
                const preview = document.getElementById(previewId);
                
                if (input && preview) {
                    input.addEventListener('change', function(e) {
                        preview.innerHTML = '';
                        Array.from(this.files).forEach(file => {
                            const img = document.createElement('img');
                            img.src = URL.createObjectURL(file);
                            img.className = 'img-thumbnail';
                            img.style.maxHeight = maxHeight;
                            img.style.maxWidth = '120px';
                            preview.appendChild(img);
                        });
                    });
                }
            }

            setupImagePreview('featuredImageInput', 'featuredImagePreview');
            setupImagePreview('exteriorImagesInput', 'exteriorPreview', '80px');
            setupImagePreview('interiorImagesInput', 'interiorPreview', '80px');

            // Form validation
            document.getElementById('addCarForm').addEventListener('submit', function(e) {
                // Check custom make
                if (carMakeSelect.value === 'other' && !customMake.value.trim()) {
                    e.preventDefault();
                    customMake.focus();
                    alert('Please enter the car make');
                    return;
                }

                // Check city
                if (citySelect.value === '__add_new__' && !newCityInput.value.trim()) {
                    e.preventDefault();
                    newCityInput.focus();
                    alert('Please enter the new city name');
                    return;
                }
            });
        });
    </script>
    @endpush
@endsection
