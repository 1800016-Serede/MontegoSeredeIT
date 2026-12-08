<?php $page="agent-add-tour";?>
@extends('layout.mainlayout')

@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'add-tour'])
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    <form action="{{ route('agent.add-tour.store') }}" method="POST" enctype="multipart/form-data" id="addTourForm">
                        @csrf

                        {{-- Section 1: Experience Identity --}}
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-magic-star me-2"></i>1. The Experience Identity</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Tour Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   name="name" value="{{ old('name') }}" required
                                                   placeholder="e.g., Full-Day Nairobi National Park & Giraffe Centre Safari">
                                            <small class="text-muted">Catchy and keyword-rich title that describes the experience</small>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Subtitle / Tagline</label>
                                            <input type="text" class="form-control" name="title" value="{{ old('title') }}"
                                                   placeholder="e.g., Experience the Big 5 just minutes from the city">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Tour Type / Category <span class="text-danger">*</span></label>
                                            <select class="form-select @error('tour_type') is-invalid @enderror" name="tour_type" required>
                                                <option value="">Select Type</option>
                                                @foreach($tourTypes as $value => $label)
                                                    <option value="{{ $value }}" {{ old('tour_type') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            @error('tour_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Duration <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" class="form-control @error('duration_value') is-invalid @enderror" 
                                                       name="duration_value" value="{{ old('duration_value') }}" 
                                                       step="0.5" min="0.5" max="365" required placeholder="e.g., 4">
                                                <select class="form-select" name="duration_unit" style="max-width: 120px;">
                                                    <option value="hours" {{ old('duration_unit', 'hours') == 'hours' ? 'selected' : '' }}>Hours</option>
                                                    <option value="days" {{ old('duration_unit') == 'days' ? 'selected' : '' }}>Days</option>
                                                    <option value="minutes" {{ old('duration_unit') == 'minutes' ? 'selected' : '' }}>Minutes</option>
                                                </select>
                                            </div>
                                            @error('duration_value')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label">Languages Offered</label>
                                            <div class="row">
                                                @php
                                                    $languageOptions = [
                                                        'english' => 'English',
                                                        'swahili' => 'Swahili',
                                                        'french' => 'French',
                                                        'german' => 'German',
                                                        'spanish' => 'Spanish',
                                                        'italian' => 'Italian',
                                                        'chinese' => 'Chinese',
                                                        'japanese' => 'Japanese',
                                                        'arabic' => 'Arabic',
                                                    ];
                                                @endphp
                                                @foreach($languageOptions as $code => $name)
                                                    <div class="col-md-4 col-6">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" 
                                                                   name="languages[]" value="{{ $code }}" 
                                                                   id="lang_{{ $code }}"
                                                                   {{ in_array($code, old('languages', ['english'])) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="lang_{{ $code }}">{{ $name }}</label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 2: Location & Logistics --}}
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-location me-2"></i>2. Location & Logistics</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Destination City <span class="text-danger">*</span></label>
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
                                            <input type="text" class="form-control mt-2 d-none" id="newCityInput" 
                                                   placeholder="Enter new city name">
                                            @error('city_name')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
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

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Meeting Point <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('meeting_point') is-invalid @enderror" 
                                                   name="meeting_point" value="{{ old('meeting_point') }}" required
                                                   placeholder="Specific address or landmark where the tour starts">
                                            @error('meeting_point')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Meeting Point Coordinates</label>
                                            <div class="row">
                                                <div class="col-6">
                                                    <input type="text" class="form-control" name="meeting_point_lat" 
                                                           value="{{ old('meeting_point_lat') }}" placeholder="Latitude">
                                                </div>
                                                <div class="col-6">
                                                    <input type="text" class="form-control" name="meeting_point_lng" 
                                                           value="{{ old('meeting_point_lng') }}" placeholder="Longitude">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Meeting Instructions</label>
                                            <textarea class="form-control" name="meeting_point_instructions" rows="2"
                                                      placeholder="e.g., Look for guide with yellow umbrella near entrance">{{ old('meeting_point_instructions') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Pickup Available?</label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="pickup_available" 
                                                       value="1" id="pickupAvailable" {{ old('pickup_available') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="pickupAvailable">Yes, hotel pickup is available</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6" id="pickupAreasGroup" style="{{ old('pickup_available') ? '' : 'display:none' }}">
                                        <div class="mb-3">
                                            <label class="form-label">Pickup Areas Covered</label>
                                            <input type="text" class="form-control" name="pickup_areas" 
                                                   value="{{ old('pickup_areas') }}"
                                                   placeholder="e.g., Nairobi CBD, Westlands, Karen">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">End Point</label>
                                            <input type="text" class="form-control" name="end_point" 
                                                   value="{{ old('end_point') }}"
                                                   placeholder="Where tour ends (leave blank if same as meeting point)">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-check mt-4">
                                                <input class="form-check-input" type="checkbox" name="ends_at_meeting_point" 
                                                       value="1" id="endsAtMeeting" {{ old('ends_at_meeting_point', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="endsAtMeeting">
                                                    Tour ends at the meeting point
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 3: The Itinerary (Repeater) --}}
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-routing-2 me-2"></i>3. The Itinerary (Step-by-Step)</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-3">Add each stop or activity in your tour. Drag to reorder.</p>
                                
                                <div id="itineraryContainer">
                                    <!-- Itinerary stops will be added here -->
                                </div>
                                
                                <button type="button" class="btn btn-outline-info mt-3" id="addItineraryStop">
                                    <i class="isax isax-add-circle me-2"></i>Add Stop
                                </button>
                            </div>
                        </div>

                        {{-- Section 4: Inclusions & Exclusions --}}
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="card-title mb-0"><i class="isax isax-tick-circle me-2"></i>4. Inclusions & Exclusions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-success">What's Included</label>
                                        <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto;">
                                            @foreach($commonInclusions as $key => $label)
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="inclusions[]" value="{{ $key }}" 
                                                           id="incl_{{ $key }}"
                                                           {{ in_array($key, old('inclusions', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="incl_{{ $key }}">
                                                        <i class="isax isax-tick-circle text-success me-1"></i>{{ $label }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-danger">What's NOT Included</label>
                                        <div class="border rounded p-3" style="max-height: 250px; overflow-y: auto;">
                                            @foreach($commonExclusions as $key => $label)
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="exclusions[]" value="{{ $key }}" 
                                                           id="excl_{{ $key }}"
                                                           {{ in_array($key, old('exclusions', ['tips', 'travel_insurance', 'personal_expenses'])) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="excl_{{ $key }}">
                                                        <i class="isax isax-close-circle text-danger me-1"></i>{{ $label }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="col-12 mt-3">
                                        <label class="form-label">What to Bring (Recommendations)</label>
                                        <div class="row">
                                            @php
                                                $bringItems = [
                                                    'comfortable_shoes' => 'Comfortable Walking Shoes',
                                                    'sunscreen' => 'Sunscreen',
                                                    'hat' => 'Hat/Cap',
                                                    'sunglasses' => 'Sunglasses',
                                                    'camera' => 'Camera',
                                                    'light_jacket' => 'Light Jacket',
                                                    'insect_repellent' => 'Insect Repellent',
                                                    'water_bottle' => 'Reusable Water Bottle',
                                                    'cash' => 'Cash for Tips/Souvenirs',
                                                    'passport' => 'Passport/ID',
                                                ];
                                            @endphp
                                            @foreach($bringItems as $key => $label)
                                                <div class="col-md-4 col-6">
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="what_to_bring[]" value="{{ $key }}" 
                                                               id="bring_{{ $key }}"
                                                               {{ in_array($key, old('what_to_bring', [])) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="bring_{{ $key }}">{{ $label }}</label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 5: Pricing & Availability --}}
                        <div class="card mb-4">
                            <div class="card-header bg-danger text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-wallet-money me-2"></i>5. Pricing & Availability</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Adult Price <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('adult_price') is-invalid @enderror" 
                                                   name="adult_price" value="{{ old('adult_price') }}" 
                                                   step="0.01" min="0" required placeholder="e.g., 150">
                                            @error('adult_price')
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
                                            <label class="form-label">Child Price (Age 3-12)</label>
                                            <input type="number" class="form-control" name="child_price" 
                                                   value="{{ old('child_price') }}" step="0.01" min="0"
                                                   placeholder="Leave blank if same as adult">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Child Age Min</label>
                                            <input type="number" class="form-control" name="child_age_min" 
                                                   value="{{ old('child_age_min', 3) }}" min="0" max="17">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Child Age Max</label>
                                            <input type="number" class="form-control" name="child_age_max" 
                                                   value="{{ old('child_age_max', 12) }}" min="1" max="17">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <div class="form-check mt-4">
                                                <input class="form-check-input" type="checkbox" name="infant_free" 
                                                       value="1" id="infantFree" {{ old('infant_free', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="infantFree">
                                                    Infants (0-2) Free
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12"><hr class="my-3"><h6 class="text-muted mb-3">Private Tour Option</h6></div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="private_tour_available" 
                                                       value="1" id="privateTour" {{ old('private_tour_available') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="privateTour">
                                                    <strong>Private Tour Available</strong> (flat rate for entire group)
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6" id="privatePriceGroup" style="{{ old('private_tour_available') ? '' : 'display:none' }}">
                                        <div class="mb-3">
                                            <label class="form-label">Private Tour Price</label>
                                            <input type="number" class="form-control" name="private_tour_price" 
                                                   value="{{ old('private_tour_price') }}" step="0.01" min="0"
                                                   placeholder="Flat rate for private booking">
                                        </div>
                                    </div>

                                    <div class="col-12"><hr class="my-3"><h6 class="text-muted mb-3">Group Size</h6></div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Min Travelers <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('min_travelers') is-invalid @enderror" 
                                                   name="min_travelers" value="{{ old('min_travelers', 1) }}" 
                                                   min="1" max="100" required>
                                            @error('min_travelers')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Max Travelers <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('max_travelers') is-invalid @enderror" 
                                                   name="max_travelers" value="{{ old('max_travelers', 12) }}" 
                                                   min="1" max="500" required>
                                            @error('max_travelers')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Group Discount %</label>
                                            <input type="number" class="form-control" name="group_discount_percent" 
                                                   value="{{ old('group_discount_percent') }}" step="0.01" min="0" max="50"
                                                   placeholder="e.g., 10">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Min for Discount</label>
                                            <input type="number" class="form-control" name="group_discount_min_size" 
                                                   value="{{ old('group_discount_min_size') }}" min="2" max="100"
                                                   placeholder="e.g., 6">
                                        </div>
                                    </div>

                                    <div class="col-12"><hr class="my-3"><h6 class="text-muted mb-3">Booking Policies</h6></div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="instant_confirmation" 
                                                       value="1" id="instantConfirm" {{ old('instant_confirmation', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="instantConfirm">
                                                    <span class="badge bg-success me-1">⚡</span>Instant Confirmation
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="free_cancellation" 
                                                       value="1" id="freeCancellation" {{ old('free_cancellation') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="freeCancellation">
                                                    <span class="badge bg-info me-1">✓</span>Free Cancellation
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Cancel Before (hours)</label>
                                            <input type="number" class="form-control" name="cancellation_hours" 
                                                   value="{{ old('cancellation_hours', 24) }}" min="0" max="168">
                                        </div>
                                    </div>

                                    <div class="col-12"><hr class="my-3"><h6 class="text-muted mb-3">Availability Schedule</h6></div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Available Days</label>
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach(['monday' => 'Mon', 'tuesday' => 'Tue', 'wednesday' => 'Wed', 'thursday' => 'Thu', 'friday' => 'Fri', 'saturday' => 'Sat', 'sunday' => 'Sun'] as $value => $label)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="available_days[]" value="{{ $value }}" 
                                                               id="day_{{ $value }}"
                                                               {{ in_array($value, old('available_days', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="day_{{ $value }}">{{ $label }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Departure Times</label>
                                            <div class="row">
                                                <div class="col-4">
                                                    <input type="time" class="form-control" name="departure_times[]" 
                                                           value="{{ old('departure_times.0', '08:00') }}">
                                                </div>
                                                <div class="col-4">
                                                    <input type="time" class="form-control" name="departure_times[]" 
                                                           value="{{ old('departure_times.1') }}">
                                                </div>
                                                <div class="col-4">
                                                    <input type="time" class="form-control" name="departure_times[]" 
                                                           value="{{ old('departure_times.2') }}">
                                                </div>
                                            </div>
                                            <small class="text-muted">Add up to 3 departure times per day</small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Seasonal Availability</label>
                                            <input type="text" class="form-control" name="seasonal_availability" 
                                                   value="{{ old('seasonal_availability', 'Year-round') }}"
                                                   placeholder="e.g., Year-round, June - September">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 6: Media & Trust --}}
                        <div class="card mb-4">
                            <div class="card-header bg-dark text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-gallery me-2"></i>6. Media & Trust</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Hero Image <span class="text-danger">*</span></label>
                                            <input type="file" class="form-control @error('hero_image') is-invalid @enderror" 
                                                   name="hero_image" accept="image/*" required id="heroImageInput">
                                            @error('hero_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">High-quality cover photo (landscape recommended)</small>
                                            <div id="heroImagePreview" class="mt-2"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Physical Intensity <span class="text-danger">*</span></label>
                                            <select class="form-select @error('physical_intensity') is-invalid @enderror" 
                                                    name="physical_intensity" required>
                                                @foreach($intensityLevels as $value => $label)
                                                    <option value="{{ $value }}" {{ old('physical_intensity', 'moderate') == $value ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('physical_intensity')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Gallery Images (6-9 photos recommended)</label>
                                            <input type="file" class="form-control" name="gallery_images[]" 
                                                   accept="image/*" multiple id="galleryImagesInput">
                                            <small class="text-muted">Candid photos showing the activity, views, interactions</small>
                                            <div id="galleryPreview" class="mt-2 d-flex flex-wrap gap-2"></div>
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
                                            <label class="form-label">Age Restriction</label>
                                            <input type="text" class="form-control" name="age_restriction" 
                                                   value="{{ old('age_restriction') }}"
                                                   placeholder="e.g., 12+ years, All ages welcome">
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Accessibility & Special Notes</label>
                                        <div class="row">
                                            <div class="col-md-3 col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="wheelchair_accessible" 
                                                           value="1" id="wheelchair" {{ old('wheelchair_accessible') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="wheelchair">Wheelchair Accessible</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="stroller_accessible" 
                                                           value="1" id="stroller" {{ old('stroller_accessible') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="stroller">Stroller Accessible</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="service_animals_allowed" 
                                                           value="1" id="serviceAnimals" {{ old('service_animals_allowed', true) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="serviceAnimals">Service Animals</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="weather_dependent" 
                                                           value="1" id="weatherDependent" {{ old('weather_dependent') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="weatherDependent">Weather Dependent</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 7: Description & Contact --}}
                        <div class="card mb-4">
                            <div class="card-header" style="background-color: #6f42c1; color: white;">
                                <h5 class="card-title mb-0"><i class="isax isax-edit-2 me-2"></i>7. Description & Contact</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Full Description</label>
                                            <textarea class="form-control" name="description" rows="5"
                                                      placeholder="Tell the story of this experience. What makes it special? What will travelers see and do?">{{ old('description') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Cancellation Policy Details</label>
                                            <textarea class="form-control" name="cancellation_policy" rows="2"
                                                      placeholder="Full refund if canceled 24 hours before. 50% refund if canceled 12 hours before.">{{ old('cancellation_policy') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Special Requirements / Important Info</label>
                                            <textarea class="form-control" name="special_requirements" rows="2"
                                                      placeholder="e.g., Passport required for park entry, minimum fitness level, dress code for religious sites">{{ old('special_requirements') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Accessibility Information</label>
                                            <textarea class="form-control" name="accessibility_info" rows="2"
                                                      placeholder="Details about wheelchair access, mobility requirements, terrain type">{{ old('accessibility_info') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Operator Name</label>
                                            <input type="text" class="form-control" name="operator_name" 
                                                   value="{{ old('operator_name') }}"
                                                   placeholder="Your company/business name">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Operator License #</label>
                                            <input type="text" class="form-control" name="operator_license" 
                                                   value="{{ old('operator_license') }}"
                                                   placeholder="Tourism board license number">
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
                                                   placeholder="tours@yourcompany.com">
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
                                                <strong>Feature this tour</strong> (appears in homepage carousels)
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('agent.listings') }}" class="btn btn-secondary">
                                                <i class="isax isax-close-circle me-1"></i>Cancel
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="isax isax-tick-circle me-1"></i>Add Tour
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
            // ========== City Selection ==========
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

            // ========== Pickup Toggle ==========
            const pickupCheckbox = document.getElementById('pickupAvailable');
            const pickupAreasGroup = document.getElementById('pickupAreasGroup');
            
            pickupCheckbox.addEventListener('change', function() {
                pickupAreasGroup.style.display = this.checked ? '' : 'none';
            });

            // ========== Private Tour Toggle ==========
            const privateTourCheckbox = document.getElementById('privateTour');
            const privatePriceGroup = document.getElementById('privatePriceGroup');
            
            privateTourCheckbox.addEventListener('change', function() {
                privatePriceGroup.style.display = this.checked ? '' : 'none';
            });

            // ========== Itinerary Repeater ==========
            let itineraryCount = 0;
            const itineraryContainer = document.getElementById('itineraryContainer');
            const addItineraryBtn = document.getElementById('addItineraryStop');

            function createItineraryStop(index) {
                const div = document.createElement('div');
                div.className = 'card mb-3 itinerary-stop';
                div.innerHTML = `
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0"><span class="badge bg-info me-2">${index + 1}</span>Stop/Activity</h6>
                            <button type="button" class="btn btn-sm btn-outline-danger remove-stop">
                                <i class="isax isax-trash"></i>
                            </button>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Stop Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="itinerary_stops[${index}][name]" 
                                           placeholder="e.g., David Sheldrick Elephant Orphanage" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Duration at Stop</label>
                                    <input type="text" class="form-control" name="itinerary_stops[${index}][duration]" 
                                           placeholder="e.g., 1 hour">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label class="form-label">Admission</label>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" 
                                               name="itinerary_stops[${index}][admission_included]" value="1">
                                        <label class="form-check-label">Included</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-0">
                                    <label class="form-label">What happens here?</label>
                                    <textarea class="form-control" name="itinerary_stops[${index}][description]" 
                                              rows="2" placeholder="Describe the activity at this stop..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                // Add remove functionality
                div.querySelector('.remove-stop').addEventListener('click', function() {
                    div.remove();
                    updateItineraryNumbers();
                });

                return div;
            }

            function updateItineraryNumbers() {
                const stops = document.querySelectorAll('.itinerary-stop');
                stops.forEach((stop, i) => {
                    stop.querySelector('.badge').textContent = i + 1;
                    // Update input names
                    stop.querySelectorAll('input, textarea').forEach(input => {
                        input.name = input.name.replace(/\[\d+\]/, `[${i}]`);
                    });
                });
            }

            addItineraryBtn.addEventListener('click', function() {
                const stop = createItineraryStop(itineraryCount);
                itineraryContainer.appendChild(stop);
                itineraryCount++;
            });

            // Add first stop by default
            addItineraryBtn.click();

            // ========== Image Previews ==========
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
                            img.style.maxWidth = '150px';
                            preview.appendChild(img);
                        });
                    });
                }
            }

            setupImagePreview('heroImageInput', 'heroImagePreview');
            setupImagePreview('galleryImagesInput', 'galleryPreview', '80px');

            // ========== Form Validation ==========
            document.getElementById('addTourForm').addEventListener('submit', function(e) {
                // Check city
                if (citySelect.value === '__add_new__' && !newCityInput.value.trim()) {
                    e.preventDefault();
                    newCityInput.focus();
                    alert('Please enter the new city name');
                    return;
                }

                // Check at least one itinerary stop
                const stops = document.querySelectorAll('.itinerary-stop input[name*="[name]"]');
                let hasValidStop = false;
                stops.forEach(input => {
                    if (input.value.trim()) hasValidStop = true;
                });

                if (!hasValidStop) {
                    e.preventDefault();
                    alert('Please add at least one itinerary stop');
                    return;
                }
            });
        });
    </script>
    @endpush
@endsection
