<?php $page="agent-add-airbnb";?>
@extends('layout.mainlayout')

@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'add-airbnb'])
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    <form action="{{ route('agent.add-airbnb.store') }}" method="POST" enctype="multipart/form-data" id="addAirbnbForm">
                        @csrf

                        {{-- Section 1: Basic Information --}}
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-home-2 me-2"></i>1. Property Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label">Property Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   name="name" value="{{ old('name') }}" required
                                                   placeholder="e.g., Cozy Beach House with Ocean Views">
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Create a catchy title that describes your space</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Property Type <span class="text-danger">*</span></label>
                                            <select class="form-select @error('property_type') is-invalid @enderror" name="property_type" required>
                                                <option value="">Select Type</option>
                                                <option value="apartment" {{ old('property_type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                                                <option value="house" {{ old('property_type') == 'house' ? 'selected' : '' }}>House</option>
                                                <option value="villa" {{ old('property_type') == 'villa' ? 'selected' : '' }}>Villa</option>
                                                <option value="condo" {{ old('property_type') == 'condo' ? 'selected' : '' }}>Condo</option>
                                                <option value="loft" {{ old('property_type') == 'loft' ? 'selected' : '' }}>Loft</option>
                                                <option value="studio" {{ old('property_type') == 'studio' ? 'selected' : '' }}>Studio</option>
                                                <option value="cabin" {{ old('property_type') == 'cabin' ? 'selected' : '' }}>Cabin</option>
                                                <option value="cottage" {{ old('property_type') == 'cottage' ? 'selected' : '' }}>Cottage</option>
                                                <option value="bungalow" {{ old('property_type') == 'bungalow' ? 'selected' : '' }}>Bungalow</option>
                                                <option value="townhouse" {{ old('property_type') == 'townhouse' ? 'selected' : '' }}>Townhouse</option>
                                                <option value="guesthouse" {{ old('property_type') == 'guesthouse' ? 'selected' : '' }}>Guest House</option>
                                                <option value="farm_stay" {{ old('property_type') == 'farm_stay' ? 'selected' : '' }}>Farm Stay</option>
                                                <option value="boat" {{ old('property_type') == 'boat' ? 'selected' : '' }}>Boat</option>
                                                <option value="treehouse" {{ old('property_type') == 'treehouse' ? 'selected' : '' }}>Treehouse</option>
                                            </select>
                                            @error('property_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Description <span class="text-danger">*</span></label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                                      name="description" rows="5" required
                                                      placeholder="Describe what makes your place special. Mention the space, the neighborhood, and what guests will love about staying here...">{{ old('description') }}</textarea>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Minimum 100 characters. Be detailed and highlight unique features.</small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">The Neighborhood</label>
                                            <textarea class="form-control" name="neighborhood_description" rows="3"
                                                      placeholder="Describe what's nearby: restaurants, shops, attractions...">{{ old('neighborhood_description') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Getting Around</label>
                                            <textarea class="form-control" name="getting_around" rows="3"
                                                      placeholder="Transport options: public transit, parking, bike rentals...">{{ old('getting_around') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 2: Property Details --}}
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-home-hashtag me-2"></i>2. Property Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Max Guests <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('max_guests') is-invalid @enderror" 
                                                   name="max_guests" value="{{ old('max_guests', 2) }}" min="1" max="50" required>
                                            @error('max_guests')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Bedrooms <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('bedrooms') is-invalid @enderror" 
                                                   name="bedrooms" value="{{ old('bedrooms', 1) }}" min="0" max="50" required>
                                            @error('bedrooms')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">0 for studio</small>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Beds <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('beds') is-invalid @enderror" 
                                                   name="beds" value="{{ old('beds', 1) }}" min="1" max="100" required>
                                            @error('beds')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label">Bathrooms <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('bathrooms') is-invalid @enderror" 
                                                   name="bathrooms" value="{{ old('bathrooms', 1) }}" min="0" max="50" step="0.5" required>
                                            @error('bathrooms')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Use 0.5 for half bath</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Property Size</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" name="property_size" 
                                                       value="{{ old('property_size') }}" min="1" placeholder="e.g., 1200">
                                                <select class="form-select" name="property_size_unit" style="max-width: 100px;">
                                                    <option value="sqft" {{ old('property_size_unit') == 'sqft' ? 'selected' : '' }}>sq ft</option>
                                                    <option value="sqm" {{ old('property_size_unit') == 'sqm' ? 'selected' : '' }}>sq m</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 3: Location --}}
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-location me-2"></i>3. Location</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Full Address <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('full_address') is-invalid @enderror" 
                                                   name="full_address" value="{{ old('full_address') }}" required
                                                   placeholder="Street address (only shared with confirmed guests)">
                                            @error('full_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">City <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <select class="form-select @error('city') is-invalid @enderror" 
                                                        name="city" id="citySelect" required>
                                                    <option value="">Select City</option>
                                                    @foreach($cities as $city)
                                                        <option value="{{ $city->name }}" {{ old('city') == $city->name ? 'selected' : '' }}>
                                                            {{ $city->name }}
                                                        </option>
                                                    @endforeach
                                                    <option value="__add_new__">+ Add New City</option>
                                                </select>
                                            </div>
                                            <input type="text" class="form-control mt-2 d-none" id="newCityInput" 
                                                   placeholder="Enter new city name">
                                            @error('city')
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
                                            <label class="form-label">Postal Code</label>
                                            <input type="text" class="form-control" name="postal_code" 
                                                   value="{{ old('postal_code') }}" placeholder="e.g., 00100">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Latitude</label>
                                            <input type="text" class="form-control" name="latitude" 
                                                   value="{{ old('latitude') }}" placeholder="e.g., -1.2921">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Longitude</label>
                                            <input type="text" class="form-control" name="longitude" 
                                                   value="{{ old('longitude') }}" placeholder="e.g., 36.8219">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Nearest Airport</label>
                                            <select class="form-select" name="nearest_airport_code">
                                                <option value="">Select Airport</option>
                                                @foreach($airports as $airport)
                                                    <option value="{{ $airport->iata }}" {{ old('nearest_airport_code') == $airport->iata ? 'selected' : '' }}>
                                                        {{ $airport->iata }} - {{ $airport->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 4: Media Gallery --}}
                        <div class="card mb-4">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="card-title mb-0"><i class="isax isax-gallery me-2"></i>4. Photos & Media</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Cover Photo <span class="text-danger">*</span></label>
                                            <input type="file" class="form-control @error('featured_image') is-invalid @enderror" 
                                                   name="featured_image" accept="image/*" required id="featuredImageInput">
                                            @error('featured_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">This is the first photo guests will see (recommended: 2048x1536px)</small>
                                            <div id="featuredImagePreview" class="mt-2"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Gallery Photos</label>
                                            <input type="file" class="form-control" name="gallery_images[]" 
                                                   accept="image/*" multiple id="galleryImagesInput">
                                            <small class="text-muted">Upload at least 5 photos (living area, bedrooms, kitchen, bathrooms, exterior)</small>
                                            <div id="galleryPreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Video Tour URL</label>
                                            <input type="url" class="form-control" name="video_url" 
                                                   value="{{ old('video_url') }}" placeholder="https://www.youtube.com/watch?v=...">
                                            <small class="text-muted">Optional video walkthrough</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 5: Pricing --}}
                        <div class="card mb-4">
                            <div class="card-header bg-danger text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-wallet-money me-2"></i>5. Pricing & Availability</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Price per Night <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                                   name="price" value="{{ old('price') }}" step="0.01" min="0" required
                                                   placeholder="e.g., 75">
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
                                            <label class="form-label">Cleaning Fee</label>
                                            <input type="number" class="form-control" name="cleaning_fee" 
                                                   value="{{ old('cleaning_fee') }}" step="0.01" min="0" placeholder="e.g., 25">
                                            <small class="text-muted">One-time fee per stay</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Service Fee (%)</label>
                                            <input type="number" class="form-control" name="service_fee_percent" 
                                                   value="{{ old('service_fee_percent') }}" step="0.01" min="0" max="100" placeholder="e.g., 10">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Security Deposit</label>
                                            <input type="number" class="form-control" name="security_deposit" 
                                                   value="{{ old('security_deposit') }}" step="0.01" min="0" placeholder="e.g., 200">
                                            <small class="text-muted">Refundable damage deposit</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Min. Nights <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('minimum_nights') is-invalid @enderror" 
                                                   name="minimum_nights" value="{{ old('minimum_nights', 1) }}" min="1" max="365" required>
                                            @error('minimum_nights')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Max. Nights</label>
                                            <input type="number" class="form-control" name="maximum_nights" 
                                                   value="{{ old('maximum_nights') }}" min="1" max="365" placeholder="e.g., 30">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Check-in Time</label>
                                            <input type="time" class="form-control" name="check_in_time" 
                                                   value="{{ old('check_in_time', '15:00') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Check-out Time</label>
                                            <input type="time" class="form-control" name="check_out_time" 
                                                   value="{{ old('check_out_time', '11:00') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 6: Amenities --}}
                        <div class="card mb-4">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-cpu me-2"></i>6. Amenities</h5>
                            </div>
                            <div class="card-body">
                                <h6 class="mb-3">Popular Amenities</h6>
                                <div class="row mb-4">
                                    @php
                                        $popularAmenities = [
                                            'wifi' => 'Wi-Fi',
                                            'tv' => 'TV',
                                            'kitchen' => 'Kitchen',
                                            'washer' => 'Washer',
                                            'dryer' => 'Dryer',
                                            'ac' => 'Air Conditioning',
                                            'heating' => 'Heating',
                                            'workspace' => 'Dedicated Workspace',
                                            'parking' => 'Free Parking',
                                            'pool' => 'Pool',
                                            'hot_tub' => 'Hot Tub',
                                            'patio' => 'Patio/Balcony',
                                            'bbq' => 'BBQ Grill',
                                            'fire_pit' => 'Fire Pit',
                                            'gym' => 'Gym',
                                            'beach_access' => 'Beach Access',
                                        ];
                                    @endphp
                                    @foreach($popularAmenities as $key => $label)
                                        <div class="col-md-3 col-6">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="amenities[]" value="{{ $key }}" 
                                                       id="amenity_{{ $key }}"
                                                       {{ in_array($key, old('amenities', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="amenity_{{ $key }}">{{ $label }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <h6 class="mb-3">Safety & Security</h6>
                                <div class="row mb-4">
                                    @php
                                        $safetyAmenities = [
                                            'smoke_alarm' => 'Smoke Alarm',
                                            'co_alarm' => 'Carbon Monoxide Alarm',
                                            'fire_extinguisher' => 'Fire Extinguisher',
                                            'first_aid' => 'First Aid Kit',
                                            'security_cameras' => 'Security Cameras',
                                            'safe' => 'Safe/Lockbox',
                                        ];
                                    @endphp
                                    @foreach($safetyAmenities as $key => $label)
                                        <div class="col-md-3 col-6">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="amenities[]" value="{{ $key }}" 
                                                       id="amenity_{{ $key }}"
                                                       {{ in_array($key, old('amenities', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="amenity_{{ $key }}">{{ $label }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <h6 class="mb-3">Kitchen & Dining</h6>
                                <div class="row">
                                    @php
                                        $kitchenAmenities = [
                                            'refrigerator' => 'Refrigerator',
                                            'microwave' => 'Microwave',
                                            'oven' => 'Oven',
                                            'stove' => 'Stove',
                                            'dishwasher' => 'Dishwasher',
                                            'coffee_maker' => 'Coffee Maker',
                                            'cooking_basics' => 'Cooking Basics',
                                            'dishes_silverware' => 'Dishes & Silverware',
                                        ];
                                    @endphp
                                    @foreach($kitchenAmenities as $key => $label)
                                        <div class="col-md-3 col-6">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="amenities[]" value="{{ $key }}" 
                                                       id="amenity_{{ $key }}"
                                                       {{ in_array($key, old('amenities', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="amenity_{{ $key }}">{{ $label }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- Section 7: Host Info & Policies --}}
                        <div class="card mb-4">
                            <div class="card-header bg-dark text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-user me-2"></i>7. Host Info & Policies</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Host Name</label>
                                            <input type="text" class="form-control" name="host_name" 
                                                   value="{{ old('host_name', $agent->name ?? '') }}" 
                                                   placeholder="Your name as the host">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Contact Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control @error('contact_email') is-invalid @enderror" 
                                                   name="contact_email" value="{{ old('contact_email') }}" required
                                                   placeholder="your@email.com">
                                            @error('contact_email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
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

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Cancellation Policy <span class="text-danger">*</span></label>
                                            <select class="form-select @error('cancellation_policy') is-invalid @enderror" 
                                                    name="cancellation_policy" required>
                                                <option value="flexible" {{ old('cancellation_policy') == 'flexible' ? 'selected' : '' }}>
                                                    Flexible - Full refund 24h before check-in
                                                </option>
                                                <option value="moderate" {{ old('cancellation_policy', 'moderate') == 'moderate' ? 'selected' : '' }}>
                                                    Moderate - Full refund 5 days before check-in
                                                </option>
                                                <option value="strict" {{ old('cancellation_policy') == 'strict' ? 'selected' : '' }}>
                                                    Strict - 50% refund up to 7 days before check-in
                                                </option>
                                                <option value="non_refundable" {{ old('cancellation_policy') == 'non_refundable' ? 'selected' : '' }}>
                                                    Non-refundable - No refunds
                                                </option>
                                            </select>
                                            @error('cancellation_policy')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">House Rules</label>
                                            <div class="row">
                                                <div class="col-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="pet_policy" value="1" id="petPolicy"
                                                               {{ old('pet_policy') ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="petPolicy">Pets OK</label>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="smoking_policy" value="1" id="smokingPolicy"
                                                               {{ old('smoking_policy') ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="smokingPolicy">Smoking OK</label>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="party_policy" value="1" id="partyPolicy"
                                                               {{ old('party_policy') ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="partyPolicy">Events OK</label>
                                                    </div>
                                                </div>
                                            </div>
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
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="instant_book" 
                                                   value="1" id="instantBook" {{ old('instant_book') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="instantBook">
                                                <strong>Enable Instant Book</strong> (guests can book without approval)
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_featured" 
                                                   value="1" id="isFeatured" {{ old('is_featured') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="isFeatured">
                                                <strong>Feature this listing</strong> (appears in homepage carousels)
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('agent.listings') }}" class="btn btn-secondary">
                                                <i class="isax isax-close-circle me-1"></i>Cancel
                                            </a>
                                            <button type="submit" name="action" value="draft" class="btn btn-outline-primary">
                                                <i class="isax isax-document me-1"></i>Save as Draft
                                            </button>
                                            <button type="submit" name="action" value="publish" class="btn btn-primary">
                                                <i class="isax isax-tick-circle me-1"></i>Publish Listing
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
            // Image previews
            document.getElementById('featuredImageInput').addEventListener('change', function(e) {
                const preview = document.getElementById('featuredImagePreview');
                preview.innerHTML = '';
                if (this.files[0]) {
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(this.files[0]);
                    img.className = 'img-thumbnail';
                    img.style.maxHeight = '150px';
                    preview.appendChild(img);
                }
            });

            document.getElementById('galleryImagesInput').addEventListener('change', function(e) {
                const preview = document.getElementById('galleryPreview');
                preview.innerHTML = '';
                Array.from(this.files).forEach(file => {
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.className = 'img-thumbnail';
                    img.style.maxHeight = '80px';
                    img.style.maxWidth = '100px';
                    preview.appendChild(img);
                });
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
                    newCityInput.name = 'city';
                } else {
                    newCityInput.classList.add('d-none');
                    newCityInput.required = false;
                    newCityInput.value = '';
                    this.name = 'city';
                    newCityInput.name = '';
                }
            });

            // Handle form submission to ensure city name is captured
            document.getElementById('addAirbnbForm').addEventListener('submit', function(e) {
                if (citySelect.value === '__add_new__' && !newCityInput.value.trim()) {
                    e.preventDefault();
                    newCityInput.focus();
                    alert('Please enter the new city name');
                }
            });
        });
    </script>
    @endpush
@endsection
