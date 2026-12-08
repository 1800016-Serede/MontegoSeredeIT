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
                        <h2 class="mb-2">Search Results</h2>
                        <p class="sub-title">Find the perfect travel deal for your next adventure</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-header-bg">
            <img src="{{URL::asset('build/img/bg/page-header-bg.svg')}}" alt="img">
        </div>
    </section>
    <!-- /Page Header -->

    <!-- Search Results Section -->
    <section class="section search-results-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="search-results-header mb-4">
                        <h4>Showing {{ $deals->count() }} results for your search</h4>
                        <p class="text-muted">Found {{ $deals->total() }} deals matching your criteria</p>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse($deals as $deal)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="deal-card h-100">
                            <div class="deal-img">
                                <a href="{{ route('deals.show', $deal->id) }}">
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
                                <h5 class="mb-2"><a href="{{ route('deals.show', $deal->id) }}">{{ $deal->destination }}</a></h5>
                                <p class="text-muted fs-14 mb-2">From: {{ $deal->from_location }} ({{ $deal->from_code }})</p>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <span class="text-primary fw-bold fs-20">${{ number_format($deal->price, 2) }}</span>
                                        <span class="fs-12 text-muted">/person</span>
                                    </div>
                                    <span class="badge bg-success fs-12">Save {{ rand(10, 60) }}%</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="{{ $deal->url }}" target="_blank" class="btn btn-primary btn-sm">Book Now</a>
                                    <span class="fs-12 text-muted">{{ $deal->provider ?? 'Travel Partner' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <div class="alert alert-info">
                            <h4>No deals found</h4>
                            <p>We couldn't find any deals matching your search criteria. Try adjusting your filters or check back later.</p>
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
    <!-- /Search Results Section -->

    <!-- Search Filters Section -->
    <section class="section search-filters-section bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="search-filters-card">
                        <h5 class="mb-4">Refine Your Search</h5>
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
                                    <button type="submit" class="btn btn-primary w-100">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Search Filters Section -->

    <!-- Popular Destinations Section -->
    <section class="section popular-destinations-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-10 text-center">
                    <div class="section-header">
                        <h2 class="mb-2">Popular Destinations</h2>
                        <p class="sub-title">Explore our most popular travel destinations</p>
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
                            <a href="{{ route('deals.index') }}?country=France" class="btn btn-sm btn-outline-primary">View Deals</a>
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
                            <a href="{{ route('deals.index') }}?country=Indonesia" class="btn btn-sm btn-outline-primary">View Deals</a>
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
                            <a href="{{ route('deals.index') }}?country=USA" class="btn btn-sm btn-outline-primary">View Deals</a>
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
                            <a href="{{ route('deals.index') }}?country=Japan" class="btn btn-sm btn-outline-primary">View Deals</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Popular Destinations Section -->

    <!-- ========================
        End Page Content
    ========================= -->
@endsection