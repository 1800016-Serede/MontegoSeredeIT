<?php $page="agent-add-hotel";?>
@extends('layout.mainlayout')

@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'add-hotel'])
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    <form action="{{ route('agent.add-hotel.store') }}" method="POST" enctype="multipart/form-data" id="addHotelForm">
                        @csrf

                        {{-- Section 1: Basic Information --}}
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-building-3 me-2"></i>1. Basic Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Hotel Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   name="name" value="{{ old('name') }}" required
                                                   placeholder="e.g., Diani Reef Beach Resort">
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Hotel Type <span class="text-danger">*</span></label>
                                            <select class="form-select @error('hotel_type') is-invalid @enderror" name="hotel_type" required>
                                                <option value="">Select Type</option>
                                                <option value="hotel" {{ old('hotel_type') == 'hotel' ? 'selected' : '' }}>Hotel</option>
                                                <option value="resort" {{ old('hotel_type') == 'resort' ? 'selected' : '' }}>Resort</option>
                                                <option value="boutique" {{ old('hotel_type') == 'boutique' ? 'selected' : '' }}>Boutique Hotel</option>
                                                <option value="business" {{ old('hotel_type') == 'business' ? 'selected' : '' }}>Business Hotel</option>
                                                <option value="budget" {{ old('hotel_type') == 'budget' ? 'selected' : '' }}>Budget Hotel</option>
                                                <option value="apartment" {{ old('hotel_type') == 'apartment' ? 'selected' : '' }}>Serviced Apartment</option>
                                                <option value="lodge" {{ old('hotel_type') == 'lodge' ? 'selected' : '' }}>Safari Lodge</option>
                                                <option value="guesthouse" {{ old('hotel_type') == 'guesthouse' ? 'selected' : '' }}>Guest House</option>
                                            </select>
                                            @error('hotel_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Star Rating <span class="text-danger">*</span></label>
                                            <select class="form-select @error('stars') is-invalid @enderror" name="stars" required>
                                                <option value="">Select Stars</option>
                                                @for($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}" {{ old('stars') == $i ? 'selected' : '' }}>
                                                        {{ $i }} Star{{ $i > 1 ? 's' : '' }} {{ str_repeat('⭐', $i) }}
                                                    </option>
                                                @endfor
                                            </select>
                                            @error('stars')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Brand/Chain</label>
                                            <input type="text" class="form-control" name="brand_chain" 
                                                   value="{{ old('brand_chain') }}" placeholder="e.g., Marriott, Serena">
                                            <small class="text-muted">Optional - for branded properties</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Total Rooms</label>
                                            <input type="number" class="form-control" name="total_rooms" 
                                                   value="{{ old('total_rooms') }}" min="1" placeholder="e.g., 120">
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Description <span class="text-danger">*</span></label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                                      name="description" rows="5" required
                                                      placeholder="Write a compelling description of your property. Include unique features, atmosphere, and what makes it special...">{{ old('description') }}</textarea>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Minimum 100 characters recommended for better visibility</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 2: Location & Geodata --}}
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-location me-2"></i>2. Location & Geodata</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Full Address <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('full_address') is-invalid @enderror" 
                                                   name="full_address" value="{{ old('full_address') }}" required
                                                   placeholder="e.g., Beach Road, Diani Beach, Kwale County">
                                            @error('full_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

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
                                            <label class="form-label">Postal Code</label>
                                            <input type="text" class="form-control" name="postal_code" 
                                                   value="{{ old('postal_code') }}" placeholder="e.g., 80400">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Latitude</label>
                                            <input type="text" class="form-control" name="latitude" 
                                                   value="{{ old('latitude') }}" placeholder="e.g., -4.3167"
                                                   pattern="-?\d+\.?\d*">
                                            <small class="text-muted">For map placement</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Longitude</label>
                                            <input type="text" class="form-control" name="longitude" 
                                                   value="{{ old('longitude') }}" placeholder="e.g., 39.5667"
                                                   pattern="-?\d+\.?\d*">
                                            <small class="text-muted">For map placement</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Nearest Airport (IATA Code) <span class="text-danger">*</span></label>
                                            <select class="form-select @error('nearest_airport_code') is-invalid @enderror" name="nearest_airport_code" required>
                                                <option value="">Select Airport</option>
                                                @foreach($airports as $airport)
                                                    <option value="{{ $airport->iata }}" {{ old('nearest_airport_code') == $airport->iata ? 'selected' : '' }}>
                                                        {{ $airport->iata }} - {{ $airport->name }} ({{ $airport->city }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('nearest_airport_code')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Helps pair with flight packages</small>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Location Description</label>
                                            <input type="text" class="form-control" name="location" 
                                                   value="{{ old('location') }}" 
                                                   placeholder="e.g., Beachfront, 5 mins from Ukunda Airstrip">
                                            <small class="text-muted">Brief location highlight shown on listings</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Section 3: Media Gallery --}}
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-gallery me-2"></i>3. Media Gallery</h5>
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
                                            <small class="text-muted">Primary image for carousel (recommended: 1200x800px)</small>
                                            <div id="featuredImagePreview" class="mt-2"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Gallery Images</label>
                                            <input type="file" class="form-control" name="gallery_images[]" 
                                                   accept="image/*" multiple id="galleryImagesInput">
                                            <small class="text-muted">Upload 5-10 additional photos (hold Ctrl to select multiple)</small>
                                            <div id="galleryPreview" class="mt-2 d-flex flex-wrap gap-2"></div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label">Video URL</label>
                                            <input type="url" class="form-control" name="video_url" 
                                                   value="{{ old('video_url') }}" 
                                                   placeholder="https://www.youtube.com/watch?v=...">
                                            <small class="text-muted">Optional YouTube or Vimeo video tour URL</small>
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
                                            <label class="form-label">Base Price per Night <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" class="form-control @error('price_per_night') is-invalid @enderror" 
                                                       name="price_per_night" value="{{ old('price_per_night') }}" 
                                                       step="0.01" min="0" required placeholder="e.g., 150">
                                                @error('price_per_night')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <small class="text-muted">"Starting from" price displayed</small>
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
                                            <label class="form-label">Minimum Nights</label>
                                            <input type="number" class="form-control" name="minimum_nights" 
                                                   value="{{ old('minimum_nights', 1) }}" min="1" max="30">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Check-in Time</label>
                                            <input type="time" class="form-control" name="check_in_time" 
                                                   value="{{ old('check_in_time', '14:00') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Check-out Time</label>
                                            <input type="time" class="form-control" name="check_out_time" 
                                                   value="{{ old('check_out_time', '10:00') }}">
                                        </div>
                                    </div>
                                </div>

                                {{-- Room Types Repeater --}}
                                <div class="mt-4">
                                    <h6 class="mb-3"><i class="isax isax-bed me-2"></i>Room Types</h6>
                                    <div id="roomTypesContainer">
                                        <div class="room-type-item border rounded p-3 mb-3">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-2">
                                                        <label class="form-label">Room Name</label>
                                                        <input type="text" class="form-control" name="room_types[0][name]" 
                                                               placeholder="e.g., Deluxe Ocean View">
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-2">
                                                        <label class="form-label">Max Adults</label>
                                                        <input type="number" class="form-control" name="room_types[0][capacity_adults]" 
                                                               min="1" max="10" value="2">
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="mb-2">
                                                        <label class="form-label">Max Children</label>
                                                        <input type="number" class="form-control" name="room_types[0][capacity_children]" 
                                                               min="0" max="10" value="1">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="mb-2">
                                                        <label class="form-label">Price/Night</label>
                                                        <input type="number" class="form-control" name="room_types[0][price]" 
                                                               step="0.01" min="0" placeholder="Leave blank for base price">
                                                    </div>
                                                </div>
                                                <div class="col-md-1 d-flex align-items-end">
                                                    <button type="button" class="btn btn-outline-danger btn-sm mb-2 remove-room-type" style="display:none;">
                                                        <i class="isax isax-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm" id="addRoomType">
                                        <i class="isax isax-add me-1"></i>Add Another Room Type
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Section 5: Amenities & Facilities --}}
                        <div class="card mb-4">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-cpu me-2"></i>5. Amenities & Facilities</h5>
                            </div>
                            <div class="card-body">
                                <h6 class="mb-3">Property-wide Amenities</h6>
                                <div class="row mb-4">
                                    @php
                                        $propertyAmenities = [
                                            'pool' => 'Swimming Pool',
                                            'gym' => 'Fitness Center/Gym',
                                            'spa' => 'Spa & Wellness',
                                            'wifi' => 'Free Wi-Fi',
                                            'restaurant' => 'Restaurant',
                                            'bar' => 'Bar/Lounge',
                                            'parking' => 'Free Parking',
                                            'airport_shuttle' => 'Airport Shuttle',
                                            'beach_access' => 'Beach Access',
                                            'business_center' => 'Business Center',
                                            'conference' => 'Conference Rooms',
                                            'kids_club' => 'Kids Club',
                                            'laundry' => 'Laundry Service',
                                            'concierge' => '24/7 Concierge',
                                            'room_service' => '24/7 Room Service',
                                            'garden' => 'Garden/Outdoor Area',
                                        ];
                                    @endphp
                                    @foreach($propertyAmenities as $key => $label)
                                        <div class="col-md-3 col-6">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="property_amenities[]" value="{{ $key }}" 
                                                       id="prop_{{ $key }}"
                                                       {{ in_array($key, old('property_amenities', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="prop_{{ $key }}">{{ $label }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <h6 class="mb-3">In-room Amenities</h6>
                                <div class="row">
                                    @php
                                        $roomAmenities = [
                                            'ac' => 'Air Conditioning',
                                            'minibar' => 'Minibar',
                                            'safe' => 'In-room Safe',
                                            'balcony' => 'Balcony/Terrace',
                                            'workspace' => 'Work Desk',
                                            'tv' => 'Flat-screen TV',
                                            'coffee_maker' => 'Coffee/Tea Maker',
                                            'hairdryer' => 'Hair Dryer',
                                            'bathtub' => 'Bathtub',
                                            'rain_shower' => 'Rain Shower',
                                            'bathrobes' => 'Bathrobes & Slippers',
                                            'iron' => 'Iron & Board',
                                        ];
                                    @endphp
                                    @foreach($roomAmenities as $key => $label)
                                        <div class="col-md-3 col-6">
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="room_amenities[]" value="{{ $key }}" 
                                                       id="room_{{ $key }}"
                                                       {{ in_array($key, old('room_amenities', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="room_{{ $key }}">{{ $label }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- Section 6: Contact & Policies --}}
                        <div class="card mb-4">
                            <div class="card-header bg-dark text-white">
                                <h5 class="card-title mb-0"><i class="isax isax-document-text me-2"></i>6. Contact & Policies</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Contact Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control @error('contact_email') is-invalid @enderror" 
                                                   name="contact_email" value="{{ old('contact_email') }}" required
                                                   placeholder="reservations@hotel.com">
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

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Website URL</label>
                                            <input type="url" class="form-control" name="website_url" 
                                                   value="{{ old('website_url') }}" placeholder="https://www.hotel.com">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Cancellation Policy <span class="text-danger">*</span></label>
                                            <select class="form-select @error('cancellation_policy') is-invalid @enderror" 
                                                    name="cancellation_policy" required>
                                                <option value="flexible" {{ old('cancellation_policy') == 'flexible' ? 'selected' : '' }}>
                                                    Flexible - Free cancellation up to 24h before
                                                </option>
                                                <option value="moderate" {{ old('cancellation_policy', 'moderate') == 'moderate' ? 'selected' : '' }}>
                                                    Moderate - Free cancellation up to 5 days before
                                                </option>
                                                <option value="strict" {{ old('cancellation_policy') == 'strict' ? 'selected' : '' }}>
                                                    Strict - 50% refund up to 7 days before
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

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Pet Policy</label>
                                            <select class="form-select" name="pet_policy">
                                                <option value="0" {{ old('pet_policy') == '0' ? 'selected' : '' }}>No Pets Allowed</option>
                                                <option value="1" {{ old('pet_policy') == '1' ? 'selected' : '' }}>Pets Allowed</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Smoking Policy</label>
                                            <select class="form-select" name="smoking_policy">
                                                <option value="0" {{ old('smoking_policy') == '0' ? 'selected' : '' }}>Non-smoking Property</option>
                                                <option value="1" {{ old('smoking_policy') == '1' ? 'selected' : '' }}>Smoking Areas Available</option>
                                            </select>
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
                                                <strong>Feature this property</strong> (appears in homepage carousels)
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
                                                <i class="isax isax-tick-circle me-1"></i>Publish Hotel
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
            // Room types repeater
            let roomTypeIndex = 1;
            const container = document.getElementById('roomTypesContainer');
            const addBtn = document.getElementById('addRoomType');

            addBtn.addEventListener('click', function() {
                const template = `
                    <div class="room-type-item border rounded p-3 mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <label class="form-label">Room Name</label>
                                    <input type="text" class="form-control" name="room_types[${roomTypeIndex}][name]" 
                                           placeholder="e.g., Suite">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-2">
                                    <label class="form-label">Max Adults</label>
                                    <input type="number" class="form-control" name="room_types[${roomTypeIndex}][capacity_adults]" 
                                           min="1" max="10" value="2">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-2">
                                    <label class="form-label">Max Children</label>
                                    <input type="number" class="form-control" name="room_types[${roomTypeIndex}][capacity_children]" 
                                           min="0" max="10" value="1">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-2">
                                    <label class="form-label">Price/Night</label>
                                    <input type="number" class="form-control" name="room_types[${roomTypeIndex}][price]" 
                                           step="0.01" min="0">
                                </div>
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-danger btn-sm mb-2 remove-room-type">
                                    <i class="isax isax-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', template);
                roomTypeIndex++;
                updateRemoveButtons();
            });

            container.addEventListener('click', function(e) {
                if (e.target.closest('.remove-room-type')) {
                    e.target.closest('.room-type-item').remove();
                    updateRemoveButtons();
                }
            });

            function updateRemoveButtons() {
                const items = container.querySelectorAll('.room-type-item');
                items.forEach((item, index) => {
                    const btn = item.querySelector('.remove-room-type');
                    btn.style.display = items.length > 1 ? 'block' : 'none';
                });
            }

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
                    newCityInput.name = 'city_name';
                } else {
                    newCityInput.classList.add('d-none');
                    newCityInput.required = false;
                    newCityInput.value = '';
                    this.name = 'city_name';
                    newCityInput.name = '';
                }
            });

            // Handle form submission to ensure city name is captured
            document.getElementById('addHotelForm').addEventListener('submit', function(e) {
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
