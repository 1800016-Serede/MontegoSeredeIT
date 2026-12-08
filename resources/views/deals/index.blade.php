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
                        <h2 class="mb-2">Amazing Travel Deals</h2>
                        <p class="sub-title">Discover exclusive deals on flights, hotels, and vacation packages</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-header-bg">
            <img src="{{URL::asset('build/img/bg/page-header-bg.svg')}}" alt="img">
        </div>
    </section>
    <!-- /Page Header -->

    <!-- Deals Search Section -->
    <section class="section deals-search-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="deals-search-form">
                        <form action="{{ route('deals.search') }}" method="GET">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div class="form-item">
                                        <label class="form-label fs-14 text-default mb-1">Destination</label>
                                        <input type="text" class="form-control" name="destination" placeholder="Enter destination" value="{{ request('destination') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-item">
                                        <label class="form-label fs-14 text-default mb-1">Country</label>
                                        <input type="text" class="form-control" name="country" placeholder="Enter country" value="{{ request('country') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-item">
                                        <label class="form-label fs-14 text-default mb-1">From Code</label>
                                        <input type="text" class="form-control" name="from_code" placeholder="e.g. NBO" value="{{ request('from_code') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-item">
                                        <label class="form-label fs-14 text-default mb-1">To Code</label>
                                        <input type="text" class="form-control" name="to_code" placeholder="e.g. LAX" value="{{ request('to_code') }}">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-item">
                                        <label class="form-label fs-14 text-default mb-1">Min Price</label>
                                        <input type="number" class="form-control" name="min_price" placeholder="Min" value="{{ request('min_price') }}">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-item">
                                        <label class="form-label fs-14 text-default mb-1">Max Price</label>
                                        <input type="number" class="form-control" name="max_price" placeholder="Max" value="{{ request('max_price') }}">
                                    </div>
                                </div>
                                <div class="col-md-1 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Deals Search Section -->

    <!-- Deals Grid Section -->
    <section class="section deals-grid-section">
        <div class="container">
            <div class="row">
                @forelse($deals as $deal)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="deal-card h-100">
                            <div class="deal-img">
                                <a href="{{ $deal->search_url }}">
                                    @if($deal->image)
                                        <img src="{{ $deal->image }}" alt="{{ $deal->destination }}" class="img-fluid">
                                    @else
                                        <img src="{{URL::asset('build/img/deals/deal-placeholder.jpg')}}" alt="{{ $deal->destination }}" class="img-fluid">
                                    @endif
                                </a>
                                @if($deal->is_featured)
                                    <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">Featured</span>
                                @endif
                            </div>
                            <div class="deal-content p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary fs-12">{{ $deal->country }}</span>
                                    <div class="rating d-flex align-items-center">
                                        <i class="fa-solid fa-star text-warning me-1"></i>
                                        <span class="fs-12">4.5</span>
                                    </div>
                                </div>
                                <h5 class="mb-2"><a href="{{ $deal->search_url }}">{{ $deal->destination }}</a></h5>
                                <p class="text-muted fs-14 mb-2">From: {{ $deal->from_location }} ({{ $deal->from_code }})</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <span class="text-primary fw-bold fs-20">${{ number_format($deal->price, 2) }}</span>
                                        <span class="fs-12 text-muted">/person</span>
                                    </div>
                                    <span class="badge bg-success fs-12">Save {{ rand(10, 60) }}%</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="{{ $deal->search_url }}" class="btn btn-primary btn-sm">Book Now</a>
                                    <span class="fs-12 text-muted">{{ $deal->provider ?? 'Travel Partner' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <div class="alert alert-info">
                            <h4>No deals found</h4>
                            <p>Try adjusting your search criteria or check back later for new deals.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="row mt-4">
                <div class="col-12">
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            {{ $deals->links() }}
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <!-- /Deals Grid Section -->

    <!-- Featured Deals Section -->
    <section class="section featured-deals-section bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-10 text-center">
                    <div class="section-header">
                        <h2 class="mb-2">Featured Deals</h2>
                        <p class="sub-title">Handpicked offers you won't want to miss</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="featured-deal-card">
                        <div class="featured-deal-img">
                            <img src="{{URL::asset('build/img/deals/featured-01.jpg')}}" alt="Paris Deal" class="img-fluid">
                            <div class="featured-deal-overlay">
                                <div class="featured-deal-content text-center text-white">
                                    <h3 class="text-white mb-2">Paris Getaway</h3>
                                    <p class="mb-3">5 Nights, 4-Star Hotel + Flights</p>
                                    <h2 class="text-white mb-3">$1,299</h2>
                                    <a href="#" class="btn btn-light">View Deal</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="featured-deal-card">
                        <div class="featured-deal-img">
                            <img src="{{URL::asset('build/img/deals/featured-02.jpg')}}" alt="Bali Deal" class="img-fluid">
                            <div class="featured-deal-overlay">
                                <div class="featured-deal-content text-center text-white">
                                    <h3 class="text-white mb-2">Bali Escape</h3>
                                    <p class="mb-3">7 Nights, Beach Resort + Flights</p>
                                    <h2 class="text-white mb-3">$1,899</h2>
                                    <a href="#" class="btn btn-light">View Deal</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="featured-deal-card">
                        <div class="featured-deal-img">
                            <img src="{{URL::asset('build/img/deals/featured-03.jpg')}}" alt="New York Deal" class="img-fluid">
                            <div class="featured-deal-overlay">
                                <div class="featured-deal-content text-center text-white">
                                    <h3 class="text-white mb-2">New York Adventure</h3>
                                    <p class="mb-3">4 Nights, Times Square Hotel + Flights</p>
                                    <h2 class="text-white mb-3">$999</h2>
                                    <a href="#" class="btn btn-light">View Deal</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Featured Deals Section -->

    <!-- Newsletter Section -->
    <section class="section newsletter-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="newsletter-card text-center">
                        <h3 class="mb-2">Subscribe for Exclusive Deals</h3>
                        <p class="mb-4">Get the latest travel deals and special offers delivered to your inbox</p>
                        <form action="#" method="POST">
                            <div class="input-group mb-3">
                                <input type="email" class="form-control" placeholder="Enter your email" required>
                                <button class="btn btn-primary" type="submit">Subscribe</button>
                            </div>
                        </form>
                        <p class="fs-12 text-muted mb-0">We respect your privacy. No spam, ever.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Newsletter Section -->

    <!-- ========================
        End Page Content
    ========================= -->
@endsection