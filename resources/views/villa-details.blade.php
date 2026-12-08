<?php $page="stays";?>
@extends('layout.mainlayout')
@section('content')

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-01 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Find Your Next Stay</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{ url('index') }}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('stays.index') }}">Stays</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($villa->name, 30) }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Villa Details -->
                <div class="col-xl-8">

                    <!-- Header -->
                    <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                        <div class="mb-2">
                            <h4 class="mb-1 d-flex align-items-center flex-wrap">
                                {{ $villa->name }}
                                @if($villa->is_featured)
                                    <span class="badge badge-xs bg-success rounded-pill ms-2"><i class="isax isax-ticket-star me-1"></i>Featured</span>
                                @endif
                            </h4>
                            <div class="d-flex align-items-center flex-wrap">
                                <p class="fs-14 mb-2 me-3 pe-3 border-end">
                                    <i class="isax isax-{{ $villa->property_type === 'airbnb' ? 'home-2' : 'building' }} me-2"></i>
                                    {{ ucfirst($villa->property_type) }}
                                </p>
                                <p class="fs-14 mb-2 me-3 pe-3 border-end">
                                    <i class="isax isax-location5 me-2"></i>{{ $villa->city }}, {{ $villa->country }}
                                    <a href="#location" class="link-primary text-decoration-underline fw-medium ms-2">View Location</a>
                                </p>
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge badge-warning badge-xs text-gray-9 fs-13 fw-medium me-2">{{ number_format($villa->rating, 1) }}</span>
                                    <p class="fs-14">({{ number_format($villa->review_count) }} Reviews)</p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <a href="javascript:void(0);" onclick="navigator.share ? navigator.share({title: '{{ $villa->name }}', url: window.location.href}) : alert('Share not supported')" class="btn btn-outline-light btn-icon btn-sm d-flex align-items-center justify-content-center me-2"><i class="isax isax-share"></i></a>
                            <a href="javascript:void(0);" class="btn btn-outline-light btn-sm d-inline-flex align-items-center"><i class="isax isax-heart5 text-danger me-1"></i>Save</a>
                        </div>
                    </div>

                    <!-- Property Info -->
                    <div class="d-flex align-items-center justify-content-between flex-wrap mb-3">
                        <div class="d-flex align-items-center flex-wrap">
                            @if($villa->max_guests)
                                <p class="fs-14 me-3 mb-2"><i class="isax isax-profile-2user me-2"></i>{{ $villa->max_guests }} Guests</p>
                            @endif
                            @if($villa->bedrooms)
                                <p class="fs-14 me-3 mb-2"><i class="isax isax-lamp-1 me-2"></i>{{ $villa->bedrooms }} Bedrooms</p>
                            @endif
                            @if($villa->bathrooms)
                                <p class="fs-14 me-3 mb-2"><i class="isax isax-drop me-2"></i>{{ $villa->bathrooms }} Bathrooms</p>
                            @endif
                        </div>
                        @if($villa->ranking)
                            <span class="badge badge-primary badge-md fs-13 fw-medium rounded-pill mb-2">#{{ $villa->ranking }} in {{ $villa->city }}</span>
                        @endif
                    </div>

                    <!-- Image Gallery -->
                    <div class="border-bottom pb-4 mb-4">
                        <div class="service-wrap mb-4">
                            <div class="slider-wrap">
                                <div class="owl-carousel service-carousel nav-center mb-4" id="large-img">
                                    @php
                                        $images = $villa->images ?? [];
                                        
                                        // Handle case where images might be a JSON string
                                        if (is_string($images)) {
                                            $decoded = json_decode($images, true);
                                            $images = is_array($decoded) ? $decoded : [$images];
                                        }
                                        
                                        // Ensure it's an array
                                        if (!is_array($images)) {
                                            $images = [];
                                        }
                                        
                                        // Fallback to single image field
                                        if (empty($images) && $villa->image) {
                                            $images = is_array($villa->image) ? $villa->image : [$villa->image];
                                        }
                                        
                                        // Merge with Google Places photos if available
                                        $googlePhotos = $googlePlacesData['photos'] ?? [];
                                        if (!empty($googlePhotos)) {
                                            foreach ($googlePhotos as $gPhoto) {
                                                $images[] = $gPhoto['large'] ?? $gPhoto['medium'] ?? '';
                                            }
                                        }
                                        
                                        // Remove empty entries and duplicates
                                        $images = array_filter(array_unique($images));
                                        
                                        // Final fallback to placeholder
                                        if (empty($images)) {
                                            $images = ['https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80'];
                                        }
                                    @endphp
                                    @foreach($images as $image)
                                        <div class="service-img">
                                            <img src="{{ is_array($image) ? ($image['url'] ?? $image['large'] ?? $image[0] ?? '') : $image }}"
                                                 class="img-fluid"
                                                 alt="{{ $villa->name }}"
                                                 style="width: 100%; height: 450px; object-fit: cover; border-radius: 10px;"
                                                 onerror="this.src='https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80'">
                                        </div>
                                    @endforeach
                                </div>
                                @php
                                    $firstImage = is_array($images[0] ?? null) ? ($images[0]['url'] ?? $images[0]['large'] ?? '') : ($images[0] ?? '');
                                @endphp
                                @if(count($images) > 1)
                                    <a href="{{ $firstImage }}" data-fancybox="gallery" class="btn btn-white btn-xs view-btn"><i class="isax isax-image me-1"></i>See All</a>
                                @endif
                            </div>
                            @if(count($images) > 1)
                                <div class="owl-carousel slider-nav-thumbnails nav-center" id="small-img">
                                    @foreach($images as $image)
                                        <div><img src="{{ is_array($image) ? ($image['url'] ?? $image[0] ?? '') : $image }}"
                                                  class="img-fluid"
                                                  alt="Thumbnail"
                                                  style="width: 100%; height: 80px; object-fit: cover; border-radius: 6px; cursor: pointer;"
                                                  onerror="this.src='https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80'"></div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Description -->
                        <h5 class="mb-3 fs-18">Description</h5>
                        <div>
                            <p>{{ $villa->description ?? 'Experience the perfect getaway at this stunning ' . $villa->property_type . ' in ' . $villa->city . '. Ideal for travelers seeking comfort, style, and convenience.' }}</p>
                        </div>
                    </div>

                    <!-- Amenities -->
                    @php
                        $amenitiesData = $villa->amenities ?? [];
                        // Handle case where amenities might be a JSON string
                        if (is_string($amenitiesData)) {
                            $decoded = json_decode($amenitiesData, true);
                            $amenitiesData = is_array($decoded) ? $decoded : [];
                        }
                        if (!is_array($amenitiesData)) {
                            $amenitiesData = [];
                        }
                    @endphp
                    @if(!empty($amenitiesData))
                    <div class="border-bottom pb-4 mb-4">
                        <h5 class="mb-3 fs-18">Amenities</h5>
                        <div class="row">
                            @php
                                $amenityIcons = [
                                    'wifi' => 'wifi',
                                    'pool' => 'swimming',
                                    'parking' => 'car',
                                    'kitchen' => 'coffee',
                                    'air conditioning' => 'wind-2',
                                    'ac' => 'wind-2',
                                    'tv' => 'monitor',
                                    'washer' => 'lamp-1',
                                    'dryer' => 'lamp-1',
                                    'gym' => 'activity',
                                    'beach' => 'sun-1',
                                    'garden' => 'tree',
                                    'bbq' => 'lamp-charge',
                                    'fireplace' => 'flash-1',
                                    'workspace' => 'monitor',
                                    'security' => 'shield-tick',
                                    'elevator' => 'arrow-up-2',
                                ];
                            @endphp
                            @foreach($amenitiesData as $amenity)
                                @php
                                    // Handle both array/object format and plain string format
                                    if (is_array($amenity) || is_object($amenity)) {
                                        $amenityText = $amenity['name'] ?? $amenity['text'] ?? $amenity->name ?? $amenity->text ?? '';
                                    } else {
                                        $amenityText = $amenity;
                                    }
                                    
                                    $icon = 'tick-circle5';
                                    foreach ($amenityIcons as $key => $iconName) {
                                        if (str_contains(strtolower($amenityText), $key)) {
                                            $icon = $iconName;
                                            break;
                                        }
                                    }
                                @endphp
                                <div class="col-md-4 col-6 mb-3">
                                    <p class="fs-14"><i class="isax isax-{{ $icon }} text-primary me-2"></i>{{ $amenityText }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Highlights -->
                    @php
                        $highlightsData = $villa->highlights ?? [];
                        // Handle case where highlights might be a JSON string
                        if (is_string($highlightsData)) {
                            $decoded = json_decode($highlightsData, true);
                            $highlightsData = is_array($decoded) ? $decoded : [];
                        }
                        if (!is_array($highlightsData)) {
                            $highlightsData = [];
                        }
                    @endphp
                    @if(!empty($highlightsData))
                    <div class="border-bottom pb-4 mb-4">
                        <h5 class="mb-3 fs-18">Highlights</h5>
                        <ul class="list-unstyled">
                            @foreach($highlightsData as $highlight)
                                @php
                                    // Handle both array/object format and plain string format
                                    if (is_array($highlight) || is_object($highlight)) {
                                        $highlightText = $highlight['text'] ?? $highlight->text ?? '';
                                        $highlightIcon = $highlight['icon'] ?? $highlight->icon ?? 'star5';
                                    } else {
                                        $highlightText = $highlight;
                                        $highlightIcon = 'star5';
                                    }
                                @endphp
                                <li class="mb-2"><i class="isax isax-{{ $highlightIcon }} text-warning me-2"></i>{{ $highlightText }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Location Map -->
                    <div class="border-bottom pb-4 mb-4" id="location">
                        <h5 class="mb-3 fs-18">Location</h5>
                        <p class="mb-3"><i class="isax isax-location me-2"></i>{{ $villa->location ?? ($villa->city . ', ' . $villa->country) }}</p>
                        @if($googlePlacesData && isset($googlePlacesData['maps_url']))
                            <a href="{{ $googlePlacesData['maps_url'] }}" target="_blank" class="btn btn-sm btn-outline-primary mb-3">
                                <i class="isax isax-export-1 me-1"></i>View on Google Maps
                            </a>
                        @endif
                        @if($villa->latitude && $villa->longitude)
                            <div class="map-wrap">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d15955.277444357954!2d{{ $villa->longitude }}!3d{{ $villa->latitude }}!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sus!4v1600000000000!5m2!1sen!2sus"
                                    width="100%"
                                    height="350"
                                    style="border:0; border-radius: 10px;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        @else
                            <div class="map-wrap">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.8190!2d36.8219!3d-1.2921!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2z{{ urlencode($villa->city . ', ' . $villa->country) }}!5e0!3m2!1sen!2sus"
                                    width="100%"
                                    height="350"
                                    style="border:0; border-radius: 10px;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        @endif
                    </div>

                    <!-- Nearby Places (Google Places) -->
                    @if(!empty($nearbyPlaces))
                    <div class="border-bottom pb-4 mb-4">
                        <h5 class="mb-3 fs-18">What's Nearby</h5>
                        
                        <!-- Restaurants -->
                        @if(!empty($nearbyPlaces['restaurants']))
                        <div class="mb-4">
                            <h6 class="mb-3"><i class="isax isax-coffee text-primary me-2"></i>Restaurants & Dining</h6>
                            <div class="row g-2">
                                @foreach($nearbyPlaces['restaurants'] as $place)
                                <div class="col-6">
                                    <div class="nearby-place-card p-2 border rounded">
                                        @if($place['photo'])
                                        <img src="{{ $place['photo'] }}" alt="{{ $place['name'] }}" class="img-fluid rounded mb-2" style="height: 80px; width: 100%; object-fit: cover;">
                                        @endif
                                        <h6 class="fs-13 mb-1 text-truncate" title="{{ $place['name'] }}">{{ $place['name'] }}</h6>
                                        @if($place['rating'])
                                        <div class="d-flex align-items-center">
                                            <i class="isax isax-star5 text-warning fs-12 me-1"></i>
                                            <span class="fs-12">{{ number_format($place['rating'], 1) }}</span>
                                            <span class="fs-11 text-muted ms-1">({{ $place['total_reviews'] }})</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        
                        <!-- Attractions -->
                        @if(!empty($nearbyPlaces['attractions']))
                        <div class="mb-4">
                            <h6 class="mb-3"><i class="isax isax-flag text-primary me-2"></i>Attractions & Activities</h6>
                            <div class="row g-2">
                                @foreach($nearbyPlaces['attractions'] as $place)
                                <div class="col-6">
                                    <div class="nearby-place-card p-2 border rounded">
                                        @if($place['photo'])
                                        <img src="{{ $place['photo'] }}" alt="{{ $place['name'] }}" class="img-fluid rounded mb-2" style="height: 80px; width: 100%; object-fit: cover;">
                                        @endif
                                        <h6 class="fs-13 mb-1 text-truncate" title="{{ $place['name'] }}">{{ $place['name'] }}</h6>
                                        @if($place['rating'])
                                        <div class="d-flex align-items-center">
                                            <i class="isax isax-star5 text-warning fs-12 me-1"></i>
                                            <span class="fs-12">{{ number_format($place['rating'], 1) }}</span>
                                            <span class="fs-11 text-muted ms-1">({{ $place['total_reviews'] }})</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        
                        <!-- Shopping -->
                        @if(!empty($nearbyPlaces['shopping']))
                        <div class="mb-3">
                            <h6 class="mb-3"><i class="isax isax-shopping-bag text-primary me-2"></i>Shopping</h6>
                            <ul class="list-unstyled mb-0">
                                @foreach($nearbyPlaces['shopping'] as $place)
                                <li class="mb-2 d-flex align-items-center">
                                    <i class="isax isax-shop text-muted me-2"></i>
                                    <span class="fs-14">{{ $place['name'] }}</span>
                                    @if($place['rating'])
                                    <span class="badge bg-light text-dark ms-auto"><i class="isax isax-star5 text-warning fs-11 me-1"></i>{{ number_format($place['rating'], 1) }}</span>
                                    @endif
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                    @endif

                    <!-- Google Reviews -->
                    @if(!empty($googlePlacesData['reviews']))
                    <div class="border-bottom pb-4 mb-4">
                        <h5 class="mb-3 fs-18">
                            <i class="isax isax-message-text me-2"></i>Guest Reviews
                            @if($googlePlacesData['rating'])
                            <span class="badge bg-warning text-dark ms-2">
                                <i class="isax isax-star5 me-1"></i>{{ number_format($googlePlacesData['rating'], 1) }}
                            </span>
                            @endif
                        </h5>
                        @if($googlePlacesData['total_reviews'])
                        <p class="text-muted fs-14 mb-3">Based on {{ number_format($googlePlacesData['total_reviews']) }} reviews</p>
                        @endif
                        
                        <div class="reviews-list">
                            @foreach($googlePlacesData['reviews'] as $review)
                            <div class="review-item mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <div class="d-flex align-items-start mb-2">
                                    @if($review['author_photo'])
                                    <img src="{{ $review['author_photo'] }}" alt="{{ $review['author_name'] }}" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                    @else
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                        {{ strtoupper(substr($review['author_name'], 0, 1)) }}
                                    </div>
                                    @endif
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 fs-14">{{ $review['author_name'] }}</h6>
                                        <div class="d-flex align-items-center">
                                            @for($i = 0; $i < 5; $i++)
                                            <i class="isax isax-star{{ $i < $review['rating'] ? '5 text-warning' : '1 text-muted' }} fs-12"></i>
                                            @endfor
                                            <span class="text-muted fs-12 ms-2">{{ $review['time'] }}</span>
                                        </div>
                                    </div>
                                </div>
                                <p class="fs-14 mb-0 text-muted">{{ Str::limit($review['text'], 200) }}</p>
                                @if(strlen($review['text']) > 200)
                                <a href="javascript:void(0);" class="fs-13 text-primary read-more-review" data-full-text="{{ $review['text'] }}">Read more</a>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        
                        @if($googlePlacesData['maps_url'])
                        <a href="{{ $googlePlacesData['maps_url'] }}" target="_blank" class="btn btn-outline-primary btn-sm w-100 mt-2">
                            <i class="isax isax-message-text-1 me-1"></i>See All Reviews on Google
                        </a>
                        @endif
                    </div>
                    @endif

                    <!-- Host/Agent Info -->
                    @if($villa->agent)
                    <div class="border-bottom pb-4 mb-4">
                        <h5 class="mb-3 fs-18">Hosted By</h5>
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-lg me-3">
                                <img src="{{ $villa->agent->avatar ?? URL::asset('build/img/user/user-01.jpg') }}" alt="{{ $villa->agent->name }}" class="rounded-circle">
                            </div>
                            <div>
                                <h6 class="mb-1">{{ $villa->agent->name }}</h6>
                                <p class="fs-14 text-muted mb-0">
                                    <i class="isax isax-verify me-1 text-primary"></i>Verified Host
                                    @if($villa->agent->expert_verified_at)
                                        <span class="badge bg-success ms-2">Expert</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
                <!-- /Villa Details -->

                <!-- Sidebar -->
                <div class="col-xl-4 theiaStickySidebar">
                    <div class="card price-card">
                        <div class="card-body">
                            <!-- Price -->
                            <div class="d-flex align-items-center justify-content-between mb-4 pb-4 border-bottom">
                                <div>
                                    <h3 class="text-primary mb-1">{{ $currencySymbol }}{{ number_format($villa->price, 0) }}</h3>
                                    <p class="fs-14 text-muted mb-0">per night</p>
                                </div>
                                <div class="text-end">
                                    <div class="d-flex align-items-center justify-content-end">
                                        @for($i = 0; $i < 5; $i++)
                                            <i class="isax isax-star{{ $i < round($villa->rating / 2) ? '5 text-warning' : '1 text-muted' }} fs-14"></i>
                                        @endfor
                                    </div>
                                    <p class="fs-14 text-muted mb-0">{{ number_format($villa->review_count) }} reviews</p>
                                </div>
                            </div>

                            <!-- Booking Form -->
                            <form action="{{ route('stays.check-availability', $villa) }}" method="POST" class="booking-form">
                                @csrf
                                
                                @if($errors->any())
                                <div class="alert alert-danger mb-3">
                                    <ul class="mb-0 ps-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                                
                                <div class="row g-3">
                                    <div class="col-6">
                                        <label class="form-label">Check-in</label>
                                        <div class="input-icon-start">
                                            <span class="icon-addon"><i class="isax isax-calendar-1"></i></span>
                                            <input type="date" class="form-control" name="check_in" value="{{ old('check_in') }}" min="{{ date('Y-m-d') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Check-out</label>
                                        <div class="input-icon-start">
                                            <span class="icon-addon"><i class="isax isax-calendar-1"></i></span>
                                            <input type="date" class="form-control" name="check_out" value="{{ old('check_out') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Guests</label>
                                        <div class="input-icon-start">
                                            <span class="icon-addon"><i class="isax isax-profile-2user"></i></span>
                                            <select class="form-select" name="guests" required>
                                                @for($i = 1; $i <= ($villa->max_guests ?? 10); $i++)
                                                    <option value="{{ $i }}" {{ old('guests') == $i ? 'selected' : '' }}>{{ $i }} {{ $i === 1 ? 'Guest' : 'Guests' }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    @if(!empty($googleMapsApiKey))
                                    <div class="col-12">
                                        <label class="form-label">Your Address <span class="text-muted fs-12">(for booking confirmation)</span></label>
                                        <div class="input-icon-start">
                                            <span class="icon-addon"><i class="isax isax-location"></i></span>
                                            <input type="text" class="form-control" id="billing-address" name="billing_address" value="{{ old('billing_address') }}" placeholder="Start typing your address..." autocomplete="off">
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary w-100 mb-3">
                                        <i class="isax isax-calendar-tick me-2"></i>Check Availability
                                    </button>
                                    <a href="mailto:info@milestour.com?subject=Inquiry about {{ urlencode($villa->name) }}" class="btn btn-outline-primary w-100">
                                        <i class="isax isax-message me-2"></i>Contact Host
                                    </a>
                                </div>
                            </form>

                            <!-- Key Info -->
                            <div class="mt-4 pt-4 border-top">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="isax isax-tick-circle5 text-success me-2"></i>
                                    <span class="fs-14">Free cancellation available</span>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <i class="isax isax-shield-tick text-success me-2"></i>
                                    <span class="fs-14">Secure booking</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="isax isax-heart5 text-danger me-2"></i>
                                    <span class="fs-14">{{ number_format($villa->saved_count) }} travelers saved this</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Badge -->
                    @if($villa->badge_text)
                    <div class="card mt-4">
                        <div class="card-body text-center">
                            <span class="badge bg-warning text-dark fs-14 px-3 py-2">{{ $villa->badge_text }}</span>
                        </div>
                    </div>
                    @endif
                </div>
                <!-- /Sidebar -->

            </div>

            <!-- Similar Stays -->
            @if($similarVillas->isNotEmpty())
            <div class="row mt-5">
                <div class="col-12">
                    <h4 class="mb-4">Similar Stays in {{ $villa->city }}</h4>
                </div>
                @foreach($similarVillas as $similar)
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card h-100 villa-card">
                            <a href="{{ route('stays.show', $similar) }}">
                                @php
                                    $similarImage = $similar->main_image;
                                @endphp
                                <img src="{{ $similarImage }}"
                                     class="card-img-top"
                                     alt="{{ $similar->name }}"
                                     style="height: 200px; object-fit: cover;"
                                     onerror="this.src='https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=400&q=80'">
                            </a>
                            <div class="card-body">
                                <span class="badge {{ $similar->property_type === 'airbnb' ? 'bg-info' : 'bg-primary' }} mb-2">{{ ucfirst($similar->property_type) }}</span>
                                <h6 class="card-title mb-1">
                                    <a href="{{ route('stays.show', $similar) }}" class="text-dark">{{ Str::limit($similar->name, 25) }}</a>
                                </h6>
                                <p class="text-muted fs-14 mb-2"><i class="isax isax-location me-1"></i>{{ $similar->city }}</p>
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="text-primary fw-bold">{{ $similar->formatted_price }}/night</span>
                                    <div class="d-flex align-items-center">
                                        <i class="isax isax-star5 text-warning me-1"></i>
                                        <span class="fs-14">{{ number_format($similar->rating, 1) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif

        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- ========================
        End Page Content
    ========================= -->

@endsection

@push('styles')
<style>
    .nearby-place-card {
        transition: all 0.2s ease;
        background: #fff;
    }
    .nearby-place-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    .review-item {
        transition: background 0.2s ease;
    }
    .review-item:hover {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 12px;
        margin: -12px;
        margin-bottom: 12px;
    }
    .read-more-review {
        cursor: pointer;
    }
    /* Address autocomplete dropdown styling */
    .pac-container {
        z-index: 10000 !important;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        border: none;
        margin-top: 4px;
    }
    .pac-item {
        padding: 8px 12px;
        cursor: pointer;
    }
    .pac-item:hover {
        background: #f0f0f0;
    }
    .pac-item-query {
        font-size: 14px;
    }
</style>
@endpush

@push('scripts')
<!-- Google Places API for address autocomplete -->
@if(!empty($googleMapsApiKey))
<script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&libraries=places&callback=initPlacesAutocomplete" async defer></script>
@endif

<script>
    // Initialize Google Places Autocomplete
    function initPlacesAutocomplete() {
        const addressInput = document.getElementById('billing-address');
        if (addressInput && google && google.maps && google.maps.places) {
            const autocomplete = new google.maps.places.Autocomplete(addressInput, {
                types: ['address'],
                fields: ['address_components', 'formatted_address', 'geometry']
            });
            
            autocomplete.addListener('place_changed', function() {
                const place = autocomplete.getPlace();
                if (place.formatted_address) {
                    addressInput.value = place.formatted_address;
                }
            });
        }
    }

    // Initialize owl carousel for image gallery
    $(document).ready(function() {
        if ($('#large-img').length) {
            $('#large-img').owlCarousel({
                loop: true,
                nav: true,
                dots: false,
                items: 1,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>']
            });
        }
        
        if ($('#small-img').length) {
            $('#small-img').owlCarousel({
                loop: true,
                nav: false,
                dots: false,
                items: 4,
                margin: 10,
                responsive: {
                    0: { items: 3 },
                    768: { items: 4 }
                }
            });
        }

        // Sync carousels
        $('#large-img').on('changed.owl.carousel', function(e) {
            $('#small-img').trigger('to.owl.carousel', [e.item.index, 300]);
        });
        
        $('#small-img').on('click', '.owl-item', function() {
            var i = $(this).index();
            $('#large-img').trigger('to.owl.carousel', [i, 300]);
        });
        
        // Read more for reviews
        $(document).on('click', '.read-more-review', function() {
            const fullText = $(this).data('full-text');
            $(this).prev('p').text(fullText);
            $(this).remove();
        });
    });
</script>
@endpush
