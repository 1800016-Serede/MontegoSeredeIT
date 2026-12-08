<?php $page="agent-add-bus";?>
@extends('layout.mainlayout')

@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'add-bus'])
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    <form action="{{ route('agent.add-bus.store') }}" method="POST" enctype="multipart/form-data" id="addBusForm">
                        @csrf

                        {{-- Section 1: Vehicle & Operator Details --}}
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-bus me-2"></i>1. Vehicle & Operator Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Bus Operator Name <span class="text-danger">*</span></label>
                                            <select class="form-select @error('operator_name') is-invalid @enderror" 
                                                    name="operator_name" id="operatorSelect" required>
                                                <option value="">Select Operator</option>
                                                @php
                                                    $operators = [
                                                        'EasyCoach', 'Modern Coast', 'Dreamline', 'Mash East Africa',
                                                        'Tahmeed', 'Crown Bus', 'Simba Coach', 'Guardian Angel',
                                                        'Buscar', 'Ena Coach', 'North Rift Shuttle', 'Transline',
                                                        'Kenya Bus Service', 'Coast Bus', 'Super Metro',
                                                    ];
                                                @endphp
                                                @foreach($operators as $op)
                                                    <option value="{{ $op }}" {{ old('operator_name') == $op ? 'selected' : '' }}>{{ $op }}</option>
                                                @endforeach
                                                <option value="__other__">Other (Type Below)</option>
                                            </select>
                                            <input type="text" class="form-control mt-2 d-none" id="customOperator" 
                                                   placeholder="Enter operator name">
                                            @error('operator_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Bus Type/Category <span class="text-danger">*</span></label>
                                            <select class="form-select @error('bus_type') is-invalid @enderror" name="bus_type" required>
                                                <option value="">Select Type</option>
                                                @foreach($busTypes as $value => $label)
                                                    <option value="{{ $value }}" {{ old('bus_type') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            @error('bus_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Plate Number</label>
                                            <input type="text" class="form-control" name="plate_number" 
                                                   value="{{ old('plate_number') }}" placeholder="e.g., KDD 123A">
                                            <small class="text-muted">For internal tracking & manifests</small>
                                        </div>
                                    </div>

                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label">Amenities</label>
                                            <div class="row">
                                                @foreach($commonAmenities as $key => $label)
                                                    <div class="col-md-4 col-6">
                                                        <div class="form-check mb-2">
                                                            <input class="form-check-input" type="checkbox" 
                                                                   name="amenities[]" value="{{ $key }}" 
                                                                   id="amenity_{{ $key }}"
                                                                   {{ in_array($key, old('amenities', ['ac'])) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="amenity_{{ $key }}">{{ $label }}</label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 2: Route & Logistics --}}
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-routing me-2"></i>2. Route & Logistics</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Origin City <span class="text-danger">*</span></label>
                                            <select class="form-select @error('origin_city') is-invalid @enderror" 
                                                    name="origin_city" id="originCitySelect" required>
                                                <option value="">Select City</option>
                                                @foreach($cities as $city)
                                                    <option value="{{ $city->name }}" {{ old('origin_city') == $city->name ? 'selected' : '' }}>
                                                        {{ $city->name }}
                                                    </option>
                                                @endforeach
                                                <option value="__add_new__">+ Add New City</option>
                                            </select>
                                            <input type="text" class="form-control mt-2 d-none" id="newOriginCity" 
                                                   placeholder="Enter city name">
                                            @error('origin_city')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Origin Country <span class="text-danger">*</span></label>
                                            <select class="form-select @error('origin_country_id') is-invalid @enderror" 
                                                    name="origin_country_id" required>
                                                <option value="">Select Country</option>
                                                @foreach($countries as $country)
                                                    <option value="{{ $country->id }}" {{ old('origin_country_id') == $country->id ? 'selected' : '' }}>
                                                        {{ $country->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('origin_country_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Destination City <span class="text-danger">*</span></label>
                                            <select class="form-select @error('destination_city') is-invalid @enderror" 
                                                    name="destination_city" id="destCitySelect" required>
                                                <option value="">Select City</option>
                                                @foreach($cities as $city)
                                                    <option value="{{ $city->name }}" {{ old('destination_city') == $city->name ? 'selected' : '' }}>
                                                        {{ $city->name }}
                                                    </option>
                                                @endforeach
                                                <option value="__add_new__">+ Add New City</option>
                                            </select>
                                            <input type="text" class="form-control mt-2 d-none" id="newDestCity" 
                                                   placeholder="Enter city name">
                                            @error('destination_city')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Destination Country <span class="text-danger">*</span></label>
                                            <select class="form-select @error('destination_country_id') is-invalid @enderror" 
                                                    name="destination_country_id" required>
                                                <option value="">Select Country</option>
                                                @foreach($countries as $country)
                                                    <option value="{{ $country->id }}" {{ old('destination_country_id') == $country->id ? 'selected' : '' }}>
                                                        {{ $country->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('destination_country_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Distance (km)</label>
                                            <input type="number" class="form-control" name="distance_km" 
                                                   value="{{ old('distance_km') }}" step="0.1" min="0"
                                                   placeholder="e.g., 485">
                                        </div>
                                    </div>
                                </div>

                                {{-- Boarding Points Repeater --}}
                                <div class="border-top pt-3 mt-3">
                                    <h6 class="text-muted mb-3"><i class="isax isax-location-tick me-2"></i>Boarding Points</h6>
                                    <div id="boardingPointsContainer">
                                        <!-- Boarding points will be added here -->
                                    </div>
                                    <button type="button" class="btn btn-outline-success btn-sm mt-2" id="addBoardingPoint">
                                        <i class="isax isax-add-circle me-1"></i>Add Boarding Point
                                    </button>
                                </div>

                                {{-- Drop-off Points Repeater --}}
                                <div class="border-top pt-3 mt-3">
                                    <h6 class="text-muted mb-3"><i class="isax isax-location-minus me-2"></i>Drop-off Points</h6>
                                    <div id="dropoffPointsContainer">
                                        <!-- Drop-off points will be added here -->
                                    </div>
                                    <button type="button" class="btn btn-outline-info btn-sm mt-2" id="addDropoffPoint">
                                        <i class="isax isax-add-circle me-1"></i>Add Drop-off Point
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Section 3: Schedule & Timing --}}
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-clock me-2"></i>3. Schedule & Timing</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Departure Time <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control @error('departure_time') is-invalid @enderror" 
                                                   name="departure_time" value="{{ old('departure_time') }}" required>
                                            @error('departure_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Est. Arrival Time <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control @error('arrival_time') is-invalid @enderror" 
                                                   name="arrival_time" value="{{ old('arrival_time') }}" required>
                                            @error('arrival_time')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Check-in Policy</label>
                                            <input type="text" class="form-control" name="checkin_policy" 
                                                   value="{{ old('checkin_policy', 'Arrive 30 minutes before departure') }}"
                                                   placeholder="e.g., Arrive 30 minutes before">
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Days of Operation <span class="text-danger">*</span></label>
                                            <div class="d-flex flex-wrap gap-3">
                                                @foreach(['monday' => 'Mon', 'tuesday' => 'Tue', 'wednesday' => 'Wed', 'thursday' => 'Thu', 'friday' => 'Fri', 'saturday' => 'Sat', 'sunday' => 'Sun'] as $value => $label)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="days_of_operation[]" value="{{ $value }}" 
                                                               id="day_{{ $value }}"
                                                               {{ in_array($value, old('days_of_operation', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="day_{{ $value }}">{{ $label }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                            @error('days_of_operation')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 4: Pricing & Inventory --}}
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="card-title mb-0"><i class="isax isax-wallet-money me-2"></i>4. Pricing & Inventory</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Standard Ticket Price <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                                   name="price" value="{{ old('price') }}" step="0.01" min="0" required
                                                   placeholder="e.g., 1500">
                                            @error('price')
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
                                            <label class="form-label">VIP/Executive Price</label>
                                            <input type="number" class="form-control" name="vip_price" 
                                                   value="{{ old('vip_price') }}" step="0.01" min="0"
                                                   placeholder="Premium seat price">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Child Fare (if different)</label>
                                            <input type="number" class="form-control" name="child_price" 
                                                   value="{{ old('child_price') }}" step="0.01" min="0"
                                                   placeholder="Leave blank if same as adult">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Child Max Age</label>
                                            <input type="number" class="form-control" name="child_age_max" 
                                                   value="{{ old('child_age_max', 12) }}" min="0" max="17">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Total Seat Capacity <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('total_seats') is-invalid @enderror" 
                                                   name="total_seats" value="{{ old('total_seats', 42) }}" min="1" max="200" required>
                                            @error('total_seats')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12"><hr class="my-3"><h6 class="text-muted mb-3">Luggage Policy</h6></div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Free Luggage (kg)</label>
                                            <input type="number" class="form-control" name="free_luggage_kg" 
                                                   value="{{ old('free_luggage_kg', 15) }}" min="0" max="100">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Extra Luggage Rate (per kg)</label>
                                            <input type="number" class="form-control" name="extra_luggage_rate" 
                                                   value="{{ old('extra_luggage_rate', 50) }}" step="0.01" min="0"
                                                   placeholder="e.g., KES 50">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Luggage Policy Note</label>
                                            <input type="text" class="form-control" name="luggage_policy" 
                                                   value="{{ old('luggage_policy') }}"
                                                   placeholder="e.g., 15kg free, extra at KES 50/kg">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 5: Seat Layout (Busbud-Ready) --}}
                        <div class="card mb-4">
                            <div class="card-header bg-danger text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-user-square me-2"></i>5. Seat Layout (Busbud-Ready)</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Seat Layout Template <span class="text-danger">*</span></label>
                                            <select class="form-select @error('seat_layout') is-invalid @enderror" 
                                                    name="seat_layout" id="seatLayoutSelect" required>
                                                @foreach($seatLayouts as $value => $label)
                                                    <option value="{{ $value }}" {{ old('seat_layout', '2x2') == $value ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('seat_layout')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">VIP Seats (front rows)</label>
                                            <input type="number" class="form-control" name="vip_seats" 
                                                   value="{{ old('vip_seats', 0) }}" min="0" max="50"
                                                   placeholder="Number of premium seats">
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Seat Map Preview</label>
                                            <div id="seatMapPreview" class="border rounded p-3 bg-light">
                                                <div class="text-center mb-3">
                                                    <span class="badge bg-dark">🚌 DRIVER</span>
                                                </div>
                                                <div id="seatGrid" class="seat-grid">
                                                    <!-- Seat grid will be generated by JavaScript -->
                                                </div>
                                                <div class="mt-3 d-flex justify-content-center gap-3">
                                                    <span><span class="badge bg-success">◻</span> Available</span>
                                                    <span><span class="badge bg-warning">◻</span> VIP</span>
                                                    <span><span class="badge bg-secondary">◻</span> Aisle</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 6: Payment & Operator --}}
                        <div class="card mb-4">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-card me-2"></i>6. Payment & Operator Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info mb-3">
                                    <i class="isax isax-info-circle me-2"></i>Add M-Pesa details for this operator to handle direct payments. Leave blank to use the global payment gateway.
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">M-Pesa Till Number</label>
                                            <input type="text" class="form-control" name="mpesa_till_number" 
                                                   value="{{ old('mpesa_till_number') }}" placeholder="e.g., 123456">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">M-Pesa Paybill</label>
                                            <input type="text" class="form-control" name="mpesa_paybill" 
                                                   value="{{ old('mpesa_paybill') }}" placeholder="e.g., 888880">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Account Name</label>
                                            <input type="text" class="form-control" name="mpesa_account_name" 
                                                   value="{{ old('mpesa_account_name') }}" placeholder="M-Pesa account name">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Bank Name</label>
                                            <input type="text" class="form-control" name="bank_name" 
                                                   value="{{ old('bank_name') }}" placeholder="e.g., KCB, Equity">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Bank Account #</label>
                                            <input type="text" class="form-control" name="bank_account" 
                                                   value="{{ old('bank_account') }}" placeholder="For B2B transfers">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <div class="form-check mt-4">
                                                <input class="form-check-input" type="checkbox" name="use_global_gateway" 
                                                       value="1" id="useGlobalGateway" {{ old('use_global_gateway', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="useGlobalGateway">
                                                    Use Global Payment Gateway
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Booking Office Address</label>
                                            <input type="text" class="form-control" name="booking_office" 
                                                   value="{{ old('booking_office') }}" 
                                                   placeholder="Main office for ticket collection">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 7: Media & Contact --}}
                        <div class="card mb-4">
                            <div class="card-header bg-dark text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-gallery me-2"></i>7. Media & Contact</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Main Bus Image <span class="text-danger">*</span></label>
                                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                                   name="image" accept="image/*" required id="mainImageInput">
                                            @error('image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div id="mainImagePreview" class="mt-2"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Interior Photos</label>
                                            <input type="file" class="form-control" name="interior_images[]" 
                                                   accept="image/*" multiple id="interiorImagesInput">
                                            <small class="text-muted">Seats, aisle, amenities</small>
                                            <div id="interiorPreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Exterior Photos</label>
                                            <input type="file" class="form-control" name="exterior_images[]" 
                                                   accept="image/*" multiple id="exteriorImagesInput">
                                            <small class="text-muted">Bus exterior views</small>
                                            <div id="exteriorPreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                                        </div>
                                    </div>

                                    <div class="col-12"><hr class="my-3"><h6 class="text-muted mb-3">Contact Information</h6></div>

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
                                                   placeholder="bookings@operator.com">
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

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Description</label>
                                            <textarea class="form-control" name="description" rows="3"
                                                      placeholder="Additional information about this bus service...">{{ old('description') }}</textarea>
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
                                                <strong>Feature this route</strong> (appears in homepage carousels)
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('agent.listings') }}" class="btn btn-secondary">
                                                <i class="isax isax-close-circle me-1"></i>Cancel
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="isax isax-tick-circle me-1"></i>Add Bus Route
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

    <style>
        .seat-grid {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
        }
        .seat-row {
            display: flex;
            gap: 5px;
            align-items: center;
        }
        .seat {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            font-size: 10px;
            font-weight: bold;
            cursor: pointer;
        }
        .seat-available {
            background-color: #28a745;
            color: white;
        }
        .seat-vip {
            background-color: #ffc107;
            color: #000;
        }
        .seat-aisle {
            background-color: transparent;
            width: 20px;
        }
        .boarding-point, .dropoff-point {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
        }
    </style>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ========== Operator Selection ==========
            const operatorSelect = document.getElementById('operatorSelect');
            const customOperator = document.getElementById('customOperator');
            
            operatorSelect.addEventListener('change', function() {
                if (this.value === '__other__') {
                    customOperator.classList.remove('d-none');
                    customOperator.required = true;
                    customOperator.focus();
                    this.name = '';
                    customOperator.name = 'operator_name';
                } else {
                    customOperator.classList.add('d-none');
                    customOperator.required = false;
                    customOperator.value = '';
                    this.name = 'operator_name';
                    customOperator.name = '';
                }
            });

            // ========== City Selection with Add New ==========
            function setupCitySelect(selectId, inputId) {
                const select = document.getElementById(selectId);
                const input = document.getElementById(inputId);
                
                select.addEventListener('change', function() {
                    if (this.value === '__add_new__') {
                        input.classList.remove('d-none');
                        input.required = true;
                        input.focus();
                        const originalName = this.name;
                        this.name = '';
                        input.name = originalName;
                    } else {
                        input.classList.add('d-none');
                        input.required = false;
                        input.value = '';
                        input.name = '';
                        this.name = selectId === 'originCitySelect' ? 'origin_city' : 'destination_city';
                    }
                });
            }
            
            setupCitySelect('originCitySelect', 'newOriginCity');
            setupCitySelect('destCitySelect', 'newDestCity');

            // ========== Boarding Points Repeater ==========
            let boardingCount = 0;
            const boardingContainer = document.getElementById('boardingPointsContainer');
            const addBoardingBtn = document.getElementById('addBoardingPoint');

            function createBoardingPoint(index) {
                const div = document.createElement('div');
                div.className = 'boarding-point';
                div.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-success">Stop ${index + 1}</span>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-stop">
                            <i class="isax isax-trash"></i>
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-5">
                            <input type="text" class="form-control form-control-sm" 
                                   name="boarding_stops[${index}][name]" 
                                   placeholder="Stop name (e.g., River Road Office)" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control form-control-sm" 
                                   name="boarding_stops[${index}][address]" 
                                   placeholder="Full address">
                        </div>
                        <div class="col-md-2">
                            <input type="time" class="form-control form-control-sm" 
                                   name="boarding_stops[${index}][time]" 
                                   title="Pickup time">
                        </div>
                    </div>
                `;

                div.querySelector('.remove-stop').addEventListener('click', function() {
                    div.remove();
                    updateBoardingNumbers();
                });

                return div;
            }

            function updateBoardingNumbers() {
                const stops = document.querySelectorAll('.boarding-point');
                stops.forEach((stop, i) => {
                    stop.querySelector('.badge').textContent = 'Stop ' + (i + 1);
                    stop.querySelectorAll('input').forEach(input => {
                        input.name = input.name.replace(/\[\d+\]/, `[${i}]`);
                    });
                });
            }

            addBoardingBtn.addEventListener('click', function() {
                boardingContainer.appendChild(createBoardingPoint(boardingCount));
                boardingCount++;
            });

            // Add first boarding point by default
            addBoardingBtn.click();

            // ========== Drop-off Points Repeater ==========
            let dropoffCount = 0;
            const dropoffContainer = document.getElementById('dropoffPointsContainer');
            const addDropoffBtn = document.getElementById('addDropoffPoint');

            function createDropoffPoint(index) {
                const div = document.createElement('div');
                div.className = 'dropoff-point';
                div.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-info">Stop ${index + 1}</span>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-stop">
                            <i class="isax isax-trash"></i>
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-md-5">
                            <input type="text" class="form-control form-control-sm" 
                                   name="dropoff_stops[${index}][name]" 
                                   placeholder="Stop name (e.g., Bus Park Terminal)" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control form-control-sm" 
                                   name="dropoff_stops[${index}][address]" 
                                   placeholder="Full address">
                        </div>
                        <div class="col-md-2">
                            <input type="time" class="form-control form-control-sm" 
                                   name="dropoff_stops[${index}][time]" 
                                   title="Arrival time">
                        </div>
                    </div>
                `;

                div.querySelector('.remove-stop').addEventListener('click', function() {
                    div.remove();
                    updateDropoffNumbers();
                });

                return div;
            }

            function updateDropoffNumbers() {
                const stops = document.querySelectorAll('.dropoff-point');
                stops.forEach((stop, i) => {
                    stop.querySelector('.badge').textContent = 'Stop ' + (i + 1);
                    stop.querySelectorAll('input').forEach(input => {
                        input.name = input.name.replace(/\[\d+\]/, `[${i}]`);
                    });
                });
            }

            addDropoffBtn.addEventListener('click', function() {
                dropoffContainer.appendChild(createDropoffPoint(dropoffCount));
                dropoffCount++;
            });

            // Add first drop-off point by default
            addDropoffBtn.click();

            // ========== Seat Map Preview ==========
            const seatLayoutSelect = document.getElementById('seatLayoutSelect');
            const totalSeatsInput = document.querySelector('input[name="total_seats"]');
            const vipSeatsInput = document.querySelector('input[name="vip_seats"]');
            const seatGrid = document.getElementById('seatGrid');

            function generateSeatMap() {
                const layout = seatLayoutSelect.value;
                const totalSeats = parseInt(totalSeatsInput.value) || 42;
                const vipSeats = parseInt(vipSeatsInput.value) || 0;
                
                const layoutConfig = {
                    '2x2': { left: 2, right: 2, perRow: 4 },
                    '2x1': { left: 2, right: 1, perRow: 3 },
                    '1x1x1': { left: 1, middle: 1, right: 1, perRow: 3 },
                    '2x2x2': { left: 2, right: 2, perRow: 4 },
                    '3x2': { left: 3, right: 2, perRow: 5 },
                    'custom': { left: 2, right: 2, perRow: 4 },
                };
                
                const config = layoutConfig[layout] || layoutConfig['2x2'];
                const rows = Math.ceil(totalSeats / config.perRow);
                const rowLabels = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');
                
                let html = '';
                let seatNum = 0;
                
                for (let r = 0; r < rows && r < 15; r++) {
                    html += '<div class="seat-row">';
                    
                    // Left seats
                    for (let s = 0; s < config.left && seatNum < totalSeats; s++) {
                        const isVip = seatNum < vipSeats;
                        html += `<div class="seat ${isVip ? 'seat-vip' : 'seat-available'}">${rowLabels[r]}${s + 1}</div>`;
                        seatNum++;
                    }
                    
                    // Aisle
                    html += '<div class="seat seat-aisle">|</div>';
                    
                    // Middle seats (if any)
                    if (config.middle) {
                        for (let s = 0; s < config.middle && seatNum < totalSeats; s++) {
                            const isVip = seatNum < vipSeats;
                            html += `<div class="seat ${isVip ? 'seat-vip' : 'seat-available'}">${rowLabels[r]}${config.left + s + 1}</div>`;
                            seatNum++;
                        }
                        html += '<div class="seat seat-aisle">|</div>';
                    }
                    
                    // Right seats
                    for (let s = 0; s < config.right && seatNum < totalSeats; s++) {
                        const isVip = seatNum < vipSeats;
                        const seatLabel = config.middle ? config.left + config.middle + s + 1 : config.left + s + 1;
                        html += `<div class="seat ${isVip ? 'seat-vip' : 'seat-available'}">${rowLabels[r]}${seatLabel}</div>`;
                        seatNum++;
                    }
                    
                    html += '</div>';
                }
                
                seatGrid.innerHTML = html;
            }

            seatLayoutSelect.addEventListener('change', generateSeatMap);
            totalSeatsInput.addEventListener('input', generateSeatMap);
            vipSeatsInput.addEventListener('input', generateSeatMap);
            
            // Generate initial seat map
            generateSeatMap();

            // ========== Image Previews ==========
            function setupImagePreview(inputId, previewId, maxHeight = '100px') {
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

            setupImagePreview('mainImageInput', 'mainImagePreview', '150px');
            setupImagePreview('interiorImagesInput', 'interiorPreview', '80px');
            setupImagePreview('exteriorImagesInput', 'exteriorPreview', '80px');

            // ========== Form Validation ==========
            document.getElementById('addBusForm').addEventListener('submit', function(e) {
                // Check custom operator
                if (operatorSelect.value === '__other__' && !customOperator.value.trim()) {
                    e.preventDefault();
                    customOperator.focus();
                    alert('Please enter the operator name');
                    return;
                }

                // Check at least one day selected
                const daysChecked = document.querySelectorAll('input[name="days_of_operation[]"]:checked');
                if (daysChecked.length === 0) {
                    e.preventDefault();
                    alert('Please select at least one day of operation');
                    return;
                }
            });
        });
    </script>
    @endpush
@endsection
