@extends('layout.mainlayout')

@section('content')
    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10 text-center">
                    <div class="section-header">
                        <h2 class="mb-2">{{ $deal->destination }} Deal</h2>
                        <p class="sub-title">Exclusive offer from {{ $deal->from_location }} to {{ $deal->destination }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-header-bg">
            <img src="{{URL::asset('build/img/bg/page-header-bg.svg')}}" alt="img">
        </div>
    </section>
    <!-- /Page Header -->

    <!-- Deal Detail Section -->
    <section class="section deal-detail-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="deal-detail-card">
                        <div class="deal-detail-header">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3>{{ $deal->destination }}</h3>
                                @if($deal->is_featured)
                                    <span class="badge bg-warning text-dark">Featured Deal</span>
                                @endif
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <span class="badge bg-primary fs-12 me-2">{{ $deal->country }}</span>
                                <div class="rating d-flex align-items-center">
                                    <i class="fa-solid fa-star text-warning me-1"></i>
                                    <span class="fs-12">4.5 (128 Reviews)</span>
                                </div>
                            </div>
                        </div>

                        <div class="deal-detail-image mb-4">
                            @if($deal->image)
                                <img src="{{ $deal->image }}" alt="{{ $deal->destination }}" class="img-fluid rounded">
                            @else
                                <img src="{{URL::asset('build/img/deals/deal-placeholder.jpg')}}" alt="{{ $deal->destination }}" class="img-fluid rounded">
                            @endif
                        </div>

                        <div class="deal-detail-content">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="deal-info-item mb-3">
                                        <h6 class="text-muted fs-14 mb-1">From Location</h6>
                                        <p class="fw-medium">{{ $deal->from_location }} ({{ $deal->from_code }})</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="deal-info-item mb-3">
                                        <h6 class="text-muted fs-14 mb-1">To Location</h6>
                                        <p class="fw-medium">{{ $deal->destination }} ({{ $deal->to_code }})</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="deal-info-item mb-3">
                                        <h6 class="text-muted fs-14 mb-1">Price</h6>
                                        <p class="fw-bold text-primary fs-20">${{ number_format($deal->price, 2) }} {{ $deal->currency }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="deal-info-item mb-3">
                                        <h6 class="text-muted fs-14 mb-1">Provider</h6>
                                        <p class="fw-medium">{{ $deal->provider ?? 'Travel Partner' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="deal-description mb-4">
                                <h5 class="mb-3">Deal Description</h5>
                                <p>{{ $deal->description ?? 'This amazing travel deal offers you the opportunity to visit ' . $deal->destination . ' at an unbeatable price. Includes flights, accommodation, and special perks.' }}</p>
                            </div>

                            <div class="deal-features mb-4">
                                <h5 class="mb-3">What's Included</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li class="mb-2 d-flex align-items-center">
                                                <i class="isax isax-airplane text-primary me-2"></i>
                                                Round-trip flights
                                            </li>
                                            <li class="mb-2 d-flex align-items-center">
                                                <i class="isax isax-buildings text-primary me-2"></i>
                                                4-star hotel accommodation
                                            </li>
                                            <li class="mb-2 d-flex align-items-center">
                                                <i class="isax isax-breakfast text-primary me-2"></i>
                                                Daily breakfast
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li class="mb-2 d-flex align-items-center">
                                                <i class="isax isax-airport text-primary me-2"></i>
                                                Airport transfers
                                            </li>
                                            <li class="mb-2 d-flex align-items-center">
                                                <i class="isax isax-ticket text-primary me-2"></i>
                                                City tour included
                                            </li>
                                            <li class="mb-2 d-flex align-items-center">
                                                <i class="isax isax-wifi text-primary me-2"></i>
                                                Free Wi-Fi
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="deal-booking-actions">
                                <a href="{{ $deal->search_url }}" class="btn btn-primary btn-lg me-3">Book This Deal</a>
                                <button class="btn btn-outline-secondary btn-lg">Save to Wishlist</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="deal-sidebar">
                        <div class="deal-booking-card mb-4">
                            <h5 class="mb-3">Booking Summary</h5>
                            <div class="booking-item mb-2">
                                <span class="text-muted fs-14">Destination:</span>
                                <span class="fw-medium">{{ $deal->destination }}</span>
                            </div>
                            <div class="booking-item mb-2">
                                <span class="text-muted fs-14">Departure:</span>
                                <span class="fw-medium">{{ $deal->from_location }} ({{ $deal->from_code }})</span>
                            </div>
                            <div class="booking-item mb-2">
                                <span class="text-muted fs-14">Price:</span>
                                <span class="fw-bold text-primary">${{ number_format($deal->price, 2) }}</span>
                            </div>
                            <div class="booking-item mb-3">
                                <span class="text-muted fs-14">Currency:</span>
                                <span class="fw-medium">{{ $deal->currency }}</span>
                            </div>
                            <a href="{{ $deal->search_url }}" class="btn btn-primary w-100">Book Now</a>
                        </div>

                        <div class="deal-map-card mb-4">
                            <h5 class="mb-3">Destination Map</h5>
                            <div class="map-placeholder bg-light rounded" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                                <i class="isax isax-location text-primary fs-24"></i>
                                <span class="ms-2">Map of {{ $deal->destination }}</span>
                            </div>
                        </div>

                        <div class="similar-deals-card">
                            <h5 class="mb-3">Similar Deals</h5>
                            @forelse($similarDeals as $similarDeal)
                                <div class="similar-deal-item mb-3 p-3 border rounded">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            @if($similarDeal->image)
                                                <img src="{{ $similarDeal->image }}" alt="{{ $similarDeal->destination }}" class="img-fluid" style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                                            @else
                                                <img src="{{URL::asset('build/img/deals/deal-placeholder.jpg')}}" alt="{{ $similarDeal->destination }}" class="img-fluid" style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                                            @endif
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><a href="{{ route('deals.show', $similarDeal->id) }}">{{ $similarDeal->destination }}</a></h6>
                                            <p class="text-muted fs-12 mb-1">From {{ $similarDeal->from_location }}</p>
                                            <p class="fw-bold text-primary fs-14 mb-0">${{ number_format($similarDeal->price, 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="alert alert-info">No similar deals found</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Deal Detail Section -->

    <!-- Related Destinations Section -->
    <section class="section related-destinations-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-10 text-center">
                    <div class="section-header">
                        <h2 class="mb-2">Explore More Destinations</h2>
                        <p class="sub-title">Discover other amazing places to visit</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="destination-card">
                        <div class="destination-img">
                            <img src="{{URL::asset('build/img/destination/destination-01.jpg')}}" alt="Paris" class="img-fluid">
                        </div>
                        <div class="destination-content p-3">
                            <h5 class="mb-1">Paris, France</h5>
                            <p class="text-muted fs-14 mb-2">City of Love</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">View Deals</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="destination-card">
                        <div class="destination-img">
                            <img src="{{URL::asset('build/img/destination/destination-02.jpg')}}" alt="Bali" class="img-fluid">
                        </div>
                        <div class="destination-content p-3">
                            <h5 class="mb-1">Bali, Indonesia</h5>
                            <p class="text-muted fs-14 mb-2">Tropical Paradise</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">View Deals</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="destination-card">
                        <div class="destination-img">
                            <img src="{{URL::asset('build/img/destination/destination-03.jpg')}}" alt="New York" class="img-fluid">
                        </div>
                        <div class="destination-content p-3">
                            <h5 class="mb-1">New York, USA</h5>
                            <p class="text-muted fs-14 mb-2">The Big Apple</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">View Deals</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="destination-card">
                        <div class="destination-img">
                            <img src="{{URL::asset('build/img/destination/destination-04.jpg')}}" alt="Tokyo" class="img-fluid">
                        </div>
                        <div class="destination-content p-3">
                            <h5 class="mb-1">Tokyo, Japan</h5>
                            <p class="text-muted fs-14 mb-2">Modern Metropolis</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">View Deals</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Related Destinations Section -->

    <!-- ========================
        End Page Content
    ========================= -->
@endsection