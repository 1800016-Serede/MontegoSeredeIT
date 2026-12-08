<?php $page="esim";?>
@extends('layout.mainlayout')

@section('content')

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-01 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Travel eSIM</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item">Explore</li>
                            <li class="breadcrumb-item active" aria-current="page">eSIM</li>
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

            <!-- Hero Section -->
            <div class="row mb-5">
                <div class="col-lg-6 d-flex align-items-center">
                    <div class="esim-hero-content">
                        <span class="badge bg-primary-transparent text-primary mb-3">Stay Connected Worldwide</span>
                        <h1 class="display-5 fw-bold mb-4">Travel eSIM for Global Connectivity</h1>
                        <p class="lead text-muted mb-4">Get instant mobile data in 200+ countries. No physical SIM needed, no roaming charges. Activate your eSIM before you travel and stay connected from the moment you land.</p>
                        <div class="d-flex flex-wrap gap-3 mb-4">
                            <div class="d-flex align-items-center">
                                <i class="isax isax-tick-circle text-success fs-4 me-2"></i>
                                <span>Instant Activation</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="isax isax-tick-circle text-success fs-4 me-2"></i>
                                <span>No Physical SIM</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="isax isax-tick-circle text-success fs-4 me-2"></i>
                                <span>No Roaming Fees</span>
                            </div>
                        </div>
                        <a href="#destinations" class="btn btn-primary btn-lg">
                            <i class="isax isax-global me-2"></i>Browse Destinations
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-3">How It Works</h4>
                            <div class="d-flex flex-column gap-3">
                                <div class="d-flex align-items-start">
                                    <div class="bg-primary rounded-circle p-2 me-3 text-white d-flex align-items-center justify-content-center" style="min-width: 36px; height: 36px;">
                                        <span class="fw-bold">1</span>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Choose Your Destination</h6>
                                        <p class="text-muted small mb-0">Select from 200+ countries and regional plans</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start">
                                    <div class="bg-primary rounded-circle p-2 me-3 text-white d-flex align-items-center justify-content-center" style="min-width: 36px; height: 36px;">
                                        <span class="fw-bold">2</span>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Purchase & Install</h6>
                                        <p class="text-muted small mb-0">Scan the QR code on your eSIM-compatible device</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start">
                                    <div class="bg-primary rounded-circle p-2 me-3 text-white d-flex align-items-center justify-content-center" style="min-width: 36px; height: 36px;">
                                        <span class="fw-bold">3</span>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Activate & Connect</h6>
                                        <p class="text-muted small mb-0">Turn on mobile data when you arrive - instant connection!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Popular Destinations -->
            @if($popularDestinations->count() > 0)
            <div class="row mb-5" id="destinations">
                <div class="col-12">
                    <h3 class="fw-bold mb-4"><i class="isax isax-star me-2 text-warning"></i>Popular Destinations</h3>
                </div>
                @foreach($popularDestinations as $destination)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <a href="{{ route('esim.destination', $destination->country_code) }}" class="card h-100 border-0 shadow-sm rounded-3 text-decoration-none destination-card">
                        <div class="card-body text-center p-4">
                            @if($destination->country_code)
                            <img src="https://flagcdn.com/w80/{{ strtolower($destination->country_code) }}.png" 
                                 alt="{{ $destination->name }}" 
                                 class="rounded mb-3" 
                                 width="60">
                            @elseif($destination->flag_url)
                            <img src="{{ $destination->flag_url }}" 
                                 alt="{{ $destination->name }}" 
                                 class="rounded mb-3" 
                                 width="60">
                            @else
                            <div class="bg-light rounded p-3 mb-3 d-inline-block">
                                <i class="isax isax-global fs-2 text-primary"></i>
                            </div>
                            @endif
                            <h5 class="fw-bold mb-1">{{ $destination->name }}</h5>
                            @if($destination->starting_price)
                            <span class="badge bg-success-transparent text-success">From ${{ number_format($destination->starting_price, 2) }}</span>
                            @endif
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            @endif

            <!-- All Countries -->
            <div class="row mb-5">
                <div class="col-12">
                    <h3 class="fw-bold mb-4"><i class="isax isax-flag me-2 text-primary"></i>Browse by Country</h3>
                    
                    <!-- Search with Autocomplete -->
                    <div class="mb-4 position-relative">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white border-end-0"><i class="isax isax-search-normal"></i></span>
                            <input type="text" id="country-search" class="form-control border-start-0" placeholder="Search {{ count($allCountries ?? []) }} countries..." autocomplete="off">
                        </div>
                        <!-- Search Results Dropdown -->
                        <div id="search-results" class="position-absolute w-100 bg-white shadow-lg rounded-3 mt-1 d-none" style="z-index: 1050; max-height: 400px; overflow-y: auto;">
                        </div>
                    </div>
                    
                    <div class="row" id="countries-list">
                        @foreach($allCountries ?? [] as $index => $country)
                        <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-3 country-item {{ $index >= 24 ? 'd-none' : '' }}" data-name="{{ strtolower($country['name']) }}" data-code="{{ $country['code'] }}" data-index="{{ $index }}">
                            <a href="{{ route('esim.destination', $country['code']) }}" class="card h-100 border-0 shadow-sm rounded-3 text-decoration-none destination-card p-3 text-center">
                                <img src="https://flagcdn.com/w40/{{ strtolower($country['code']) }}.png" 
                                     alt="{{ $country['name'] }}" 
                                     class="rounded mx-auto mb-2" 
                                     width="32"
                                     onerror="this.style.display='none'">
                                <small class="fw-semibold text-dark">{{ $country['name'] }}</small>
                            </a>
                        </div>
                        @endforeach
                    </div>
                    
                    @if(count($allCountries ?? []) > 24)
                    <div class="text-center mt-3">
                        <button type="button" id="show-all-countries" class="btn btn-outline-primary btn-lg">
                            <i class="isax isax-arrow-down me-2"></i>Show All {{ count($allCountries) }} Countries
                        </button>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Regional Plans -->
            @if($regionalPlans->count() > 0)
            <div class="row mb-5">
                <div class="col-12">
                    <h3 class="fw-bold mb-4"><i class="isax isax-global-edit me-2 text-info"></i>Regional Plans</h3>
                    <p class="text-muted mb-4">Perfect for multi-country trips. One eSIM, multiple countries covered.</p>
                </div>
                @foreach($regionalPlans as $region)
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="{{ route('esim.destination', $region->country_code ?? $region->slug ?? strtolower(str_replace(' ', '-', $region->name))) }}" class="card h-100 border-0 shadow-sm rounded-3 text-decoration-none destination-card">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                @if($region->flag_url)
                                <img src="{{ $region->flag_url }}" alt="{{ $region->name }}" class="rounded me-3" width="48">
                                @else
                                <div class="bg-info-transparent rounded p-3 me-3">
                                    <i class="isax isax-map fs-4 text-info"></i>
                                </div>
                                @endif
                                <div>
                                    <h5 class="fw-bold mb-0">{{ $region->name }}</h5>
                                    @if($region->coverage_countries)
                                    <small class="text-muted">{{ $region->coverage_countries }} countries</small>
                                    @endif
                                </div>
                            </div>
                            @if($region->description)
                            <p class="text-muted small mb-3">{{ Str::limit($region->description, 80) }}</p>
                            @endif
                            @if($region->starting_price)
                            <span class="badge bg-success-transparent text-success">From ${{ number_format($region->starting_price, 2) }}</span>
                            @endif
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Global Plans -->
            @if($globalPlans->count() > 0)
            <div class="row mb-5">
                <div class="col-12">
                    <h3 class="fw-bold mb-4"><i class="isax isax-global me-2 text-success"></i>Global Plans</h3>
                    <p class="text-muted mb-4">One eSIM for worldwide travel. Stay connected in 100+ countries.</p>
                </div>
                @foreach($globalPlans as $global)
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="{{ route('esim.destination', $global->country_code ?? 'global') }}" class="card h-100 border-0 shadow-lg rounded-3 text-decoration-none destination-card border-2 border-success">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success-transparent rounded-circle p-3 me-3">
                                    <i class="isax isax-global fs-3 text-success"></i>
                                </div>
                                <div>
                                    <span class="badge bg-success mb-1">Best Value</span>
                                    <h5 class="fw-bold mb-0">{{ $global->name }}</h5>
                                </div>
                            </div>
                            @if($global->description)
                            <p class="text-muted small mb-3">{{ $global->description }}</p>
                            @endif
                            <div class="d-flex justify-content-between align-items-center">
                                @if($global->starting_price)
                                <span class="h5 fw-bold text-success mb-0">${{ number_format($global->starting_price, 2) }}</span>
                                @endif
                                <span class="text-primary fw-semibold">View Plans <i class="isax isax-arrow-right-3"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            @endif

            <!-- FAQ Section -->
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto">
                    <h3 class="fw-bold mb-4 text-center"><i class="isax isax-message-question me-2 text-primary"></i>Frequently Asked Questions</h3>
                    <div class="accordion" id="esimFaq">
                        <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    What is an eSIM?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#esimFaq">
                                <div class="accordion-body text-muted">
                                    An eSIM (embedded SIM) is a digital SIM that allows you to activate a cellular plan without needing a physical SIM card. It's built into your phone and can be activated instantly by scanning a QR code.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Is my device compatible?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#esimFaq">
                                <div class="accordion-body text-muted">
                                    Most newer smartphones support eSIM, including iPhone XS and later, Samsung Galaxy S20 and later, Google Pixel 3 and later, and many others. Check your device settings for "Add Cellular Plan" or "Add eSIM" option.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    When should I activate my eSIM?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#esimFaq">
                                <div class="accordion-body text-muted">
                                    You can install your eSIM before your trip while connected to WiFi. The data plan typically starts when you first connect to a network in your destination country. We recommend installing it 24 hours before departure.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    What happens when my data runs out?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#esimFaq">
                                <div class="accordion-body text-muted">
                                    You can easily top up your eSIM by purchasing an additional plan. Your existing eSIM profile stays active, and new data will be added automatically.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('country-search');
    const searchResults = document.getElementById('search-results');
    const countryItems = document.querySelectorAll('.country-item');
    const showAllBtn = document.getElementById('show-all-countries');
    let allCountriesShown = false;
    
    // Build country data from DOM
    const countries = [];
    countryItems.forEach(function(item) {
        countries.push({
            name: item.getAttribute('data-name'),
            code: item.getAttribute('data-code'),
            index: parseInt(item.getAttribute('data-index')),
            element: item
        });
    });
    
    // Show All Countries button
    if (showAllBtn) {
        showAllBtn.addEventListener('click', function() {
            allCountriesShown = true;
            countryItems.forEach(item => {
                item.classList.remove('d-none');
                item.style.display = '';
            });
            showAllBtn.style.display = 'none';
        });
    }
    
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        
        if (query.length === 0) {
            // Reset to initial state - hide dropdown
            searchResults.classList.add('d-none');
            
            // Show first 24 countries if "Show All" wasn't clicked
            if (!allCountriesShown) {
                countryItems.forEach(function(item) {
                    const index = parseInt(item.getAttribute('data-index'));
                    if (index < 24) {
                        item.classList.remove('d-none');
                        item.style.display = '';
                    } else {
                        item.classList.add('d-none');
                        item.style.display = 'none';
                    }
                });
                if (showAllBtn) showAllBtn.style.display = '';
            } else {
                // Keep all shown
                countryItems.forEach(item => item.style.display = '');
            }
            return;
        }
        
        // Hide "Show All" button during search
        if (showAllBtn) showAllBtn.style.display = 'none';
        
        // Filter countries (search through ALL countries, not just visible ones)
        const matches = countries.filter(c => c.name.includes(query));
        
        // Update visibility of grid items - show all matches regardless of index
        countryItems.forEach(function(item) {
            const name = item.getAttribute('data-name');
            if (name.includes(query)) {
                item.classList.remove('d-none');
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
        
        // Show dropdown with results for quick selection
        if (matches.length > 0 && query.length >= 2) {
            let html = '';
            matches.slice(0, 10).forEach(function(country) {
                html += `
                    <a href="{{ url('esim/destination') }}/${country.code}" 
                       class="d-flex align-items-center p-3 text-decoration-none text-dark border-bottom search-result-item">
                        <img src="https://flagcdn.com/w40/${country.code.toLowerCase()}.png" 
                             alt="${country.name}" 
                             class="rounded me-3" 
                             width="24"
                             onerror="this.style.display='none'">
                        <span class="fw-medium">${country.name.charAt(0).toUpperCase() + country.name.slice(1)}</span>
                    </a>
                `;
            });
            if (matches.length > 10) {
                html += `<div class="p-3 text-center text-muted small">And ${matches.length - 10} more countries...</div>`;
            }
            searchResults.innerHTML = html;
            searchResults.classList.remove('d-none');
        } else if (matches.length === 0) {
            searchResults.innerHTML = '<div class="p-3 text-center text-muted">No countries found matching "' + query + '"</div>';
            searchResults.classList.remove('d-none');
        }
    });
    
    // Hide dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('d-none');
        }
    });
    
    // Show dropdown on focus if there's text
    searchInput.addEventListener('focus', function() {
        if (this.value.trim().length >= 2) {
            searchResults.classList.remove('d-none');
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.destination-card {
    transition: all 0.3s ease;
}
.destination-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
}
.search-result-item:hover {
    background-color: rgba(13, 110, 253, 0.1);
}
.bg-success-transparent {
    background-color: rgba(25, 135, 84, 0.1);
}
.bg-info-transparent {
    background-color: rgba(13, 202, 240, 0.1);
}
.bg-primary-transparent {
    background-color: rgba(13, 110, 253, 0.1);
}
</style>
@endpush
