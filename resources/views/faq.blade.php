<?php $page="faq";?>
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
                    <h2 class="breadcrumb-title mb-2">FAQ & Help Center</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item">Support</li>
                            <li class="breadcrumb-item active" aria-current="page">FAQ</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    @php
        $searchQuery = request('q');
        $category = request('category');
        
        // Get FAQs from database
        $faqsQuery = \App\Models\Faq::active()->whereNull('hotel_id')->ordered();
        
        // Apply search filter with improved matching
        if ($searchQuery) {
            $searchTerms = str_replace('+', ' ', $searchQuery);
            // Split search into individual words for better matching
            $words = array_filter(explode(' ', $searchTerms), fn($w) => strlen(trim($w)) >= 2);
            
            if (!empty($words)) {
                $faqsQuery->where(function($q) use ($words, $searchTerms) {
                    // First try exact phrase match
                    $q->where('question', 'LIKE', "%{$searchTerms}%")
                      ->orWhere('answer', 'LIKE', "%{$searchTerms}%");
                    
                    // Then match each word individually (OR logic)
                    foreach ($words as $word) {
                        $word = trim($word);
                        $q->orWhere('question', 'LIKE', "%{$word}%")
                          ->orWhere('answer', 'LIKE', "%{$word}%")
                          ->orWhere('category', 'LIKE', "%{$word}%");
                    }
                });
            }
        }
        
        // Apply category filter
        if ($category) {
            $faqsQuery->where('category', $category);
        }
        
        $faqs = $faqsQuery->get();
        
        // Group by category for display
        $faqsByCategory = $faqs->groupBy('category');
        
        // Category display names
        $categoryNames = [
            'booking' => 'Booking Travel',
            'bags' => 'Bag Info',
            'requirements' => 'Travel Requirements',
            'traveling-together' => 'Traveling Together',
            'baggage' => 'Baggage',
            'special-passengers' => 'Accessibility',
            'pets' => 'Pets',
            'check-in' => 'Check-In',
            'flights' => 'Flights',
            'international' => 'International',
            'hotels' => 'Hotels',
            'cars' => 'Cars',
            'trains' => 'Trains',
            'cruises' => 'Cruises',
            'tours' => 'Tours',
            'bookings' => 'Bookings',
            'rewards' => 'Rewards',
            'support' => 'Support',
            'general' => 'General',
        ];
        
        // Category icons mapping
        $categoryIcons = [
            'booking' => 'fa-solid fa-ticket',
            'bags' => 'fa-solid fa-suitcase',
            'requirements' => 'fa-solid fa-passport',
            'traveling-together' => 'fa-solid fa-users',
            'baggage' => 'fa-solid fa-suitcase',
            'special-passengers' => 'fa-solid fa-wheelchair',
            'pets' => 'fa-solid fa-paw',
            'check-in' => 'fa-solid fa-desktop',
            'flights' => 'fa-solid fa-plane',
            'international' => 'fa-solid fa-globe',
            'hotels' => 'fa-solid fa-hotel',
            'cars' => 'fa-solid fa-car',
            'trains' => 'fa-solid fa-train',
            'cruises' => 'fa-solid fa-ship',
            'tours' => 'fa-solid fa-map-location-dot',
            'bookings' => 'fa-solid fa-ticket',
            'rewards' => 'fa-solid fa-gift',
            'support' => 'fa-solid fa-headset',
            'general' => 'fa-solid fa-circle-info',
        ];
    @endphp

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">
            
            <!-- Search Section -->
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <div class="faq-search-wrapper bg-light rounded-4 p-4 p-lg-5 text-center">
                        <h3 class="mb-3">How can we help you?</h3>
                        <form action="{{ url('faq') }}" method="GET" class="faq-search-form">
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                                <input type="text" name="q" class="form-control border-start-0" placeholder="Search for help with flights, hotels, baggage, pets..." value="{{ request('q') }}">
                                <button type="submit" class="btn btn-primary px-4">Search</button>
                            </div>
                        </form>
                        @if(request('q'))
                            <div class="mt-3">
                                <span class="text-muted">Showing results for: </span>
                                <strong>"{{ str_replace('+', ' ', request('q')) }}"</strong>
                                <span class="text-muted ms-2">({{ $faqs->count() ?? 0 }} result{{ ($faqs->count() ?? 0) != 1 ? 's' : '' }})</span>
                                <a href="{{ url('faq') }}" class="ms-2 text-danger small"><i class="fa-solid fa-times"></i> Clear</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Category Quick Links -->
            <div class="row justify-content-center mb-5">
                <div class="col-lg-12">
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ url('faq') }}" class="btn btn-outline-secondary rounded-pill px-3 {{ !request('category') && !request('q') ? 'active' : '' }}">
                            <i class="fa-solid fa-list me-1"></i>All
                        </a>
                        
                        {{-- Travel Info Categories --}}
                        <a href="{{ url('faq?category=booking') }}" class="btn btn-outline-primary rounded-pill px-3 {{ request('category') == 'booking' ? 'active' : '' }}">
                            <i class="fa-solid fa-ticket me-1"></i>Booking Travel
                        </a>
                        <a href="{{ url('faq?category=bags') }}" class="btn btn-outline-primary rounded-pill px-3 {{ request('category') == 'bags' ? 'active' : '' }}">
                            <i class="fa-solid fa-suitcase me-1"></i>Bag Info
                        </a>
                        <a href="{{ url('faq?category=requirements') }}" class="btn btn-outline-primary rounded-pill px-3 {{ request('category') == 'requirements' ? 'active' : '' }}">
                            <i class="fa-solid fa-passport me-1"></i>Travel Requirements
                        </a>
                        <a href="{{ url('faq?category=traveling-together') }}" class="btn btn-outline-primary rounded-pill px-3 {{ request('category') == 'traveling-together' ? 'active' : '' }}">
                            <i class="fa-solid fa-users me-1"></i>Traveling Together
                        </a>
                        
                        {{-- General Categories --}}
                        <a href="{{ url('faq?category=flights') }}" class="btn btn-outline-primary rounded-pill px-3 {{ request('category') == 'flights' ? 'active' : '' }}">
                            <i class="fa-solid fa-plane me-1"></i>Flights
                        </a>
                        <a href="{{ url('faq?category=hotels') }}" class="btn btn-outline-primary rounded-pill px-3 {{ request('category') == 'hotels' ? 'active' : '' }}">
                            <i class="fa-solid fa-hotel me-1"></i>Hotels
                        </a>
                        <a href="{{ url('faq?category=cars') }}" class="btn btn-outline-primary rounded-pill px-3 {{ request('category') == 'cars' ? 'active' : '' }}">
                            <i class="fa-solid fa-car me-1"></i>Cars
                        </a>
                        <a href="{{ url('faq?category=tours') }}" class="btn btn-outline-primary rounded-pill px-3 {{ request('category') == 'tours' ? 'active' : '' }}">
                            <i class="fa-solid fa-map-location-dot me-1"></i>Tours
                        </a>
                        <a href="{{ url('faq?category=support') }}" class="btn btn-outline-primary rounded-pill px-3 {{ request('category') == 'support' ? 'active' : '' }}">
                            <i class="fa-solid fa-headset me-1"></i>Support
                        </a>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="faq">
                <div class="container">
                    <div class="faq-sec p-0">
                        <div class="row">
                            <div class="col-lg-10 mx-auto">
                                
                                @if($faqs->isEmpty())
                                    <div class="text-center py-5">
                                        <i class="fa-solid fa-magnifying-glass fa-3x text-muted mb-3"></i>
                                        @if($searchQuery)
                                            <h4>No results found for "{{ str_replace('+', ' ', $searchQuery) }}"</h4>
                                            <p class="text-muted">Try different keywords or browse our FAQ categories above.</p>
                                        @elseif($category)
                                            <h4>No FAQs found in "{{ $categoryNames[$category] ?? ucfirst(str_replace('-', ' ', $category)) }}" category</h4>
                                            <p class="text-muted">This category doesn't have any FAQs yet. Browse other categories above.</p>
                                        @else
                                            <h4>No FAQs found</h4>
                                            <p class="text-muted">There are no FAQs available at the moment.</p>
                                        @endif
                                        <a href="{{ url('faq') }}" class="btn btn-primary mt-3">View All FAQs</a>
                                    </div>
                                @else
                                
                                    <div class="accordion" id="accordionFaq">
                                        @php $faqIndex = 0; @endphp
                                        @foreach($faqsByCategory as $categoryName => $categoryFaqs)
                                            <h5 class="text-uppercase text-muted mb-3 mt-4 d-flex align-items-center">
                                                <i class="{{ $categoryIcons[$categoryName] ?? 'fa-solid fa-circle-question' }} me-2"></i>
                                                {{ $categoryNames[$categoryName] ?? ucfirst(str_replace('-', ' ', $categoryName)) }}
                                                <span class="badge bg-secondary ms-2">{{ $categoryFaqs->count() }}</span>
                                            </h5>
                                            
                                            @foreach($categoryFaqs as $faq)
                                                <div class="accordion-item mb-3 wow fadeInUp" data-wow-delay="{{ 0.1 + ($faqIndex * 0.03) }}s">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button {{ $faqIndex !== 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse"
                                                            data-bs-target="#faq-{{ $faq->id }}" aria-expanded="{{ $faqIndex === 0 ? 'true' : 'false' }}"
                                                            aria-controls="faq-{{ $faq->id }}">
                                                            <i class="{{ $categoryIcons[$categoryName] ?? 'fa-solid fa-circle-question' }} me-3 text-primary"></i>
                                                            {{ $faq->question }}
                                                        </button>
                                                    </h2>
                                                    <div id="faq-{{ $faq->id }}" class="accordion-collapse collapse {{ $faqIndex === 0 ? 'show' : '' }}" data-bs-parent="#accordionFaq">
                                                        <div class="accordion-body">
                                                            {!! nl2br($faq->answer) !!}
                                                        </div>
                                                    </div>
                                                </div>
                                                @php $faqIndex++; @endphp
                                            @endforeach
                                        @endforeach
                                    </div>
                                    
                                @endif
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /FAQ Section -->

            <div class="row justify-content-center mt-5">
                <div class="col-lg-6">
                    <div class="que-sec text-center bg-light rounded-4 p-4 p-lg-5">
                        <h4 class="mb-3">Still Have Questions?</h4>
                        <p class="mb-4">Our customer support team is available 24/7 to assist you with any questions or concerns.</p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <a href="{{url('contact-us')}}" class="btn btn-primary d-flex align-items-center justify-content-center">
                                <i class="fa-solid fa-envelope me-2"></i>Contact Us
                            </a>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', \App\Models\Setting::getValue('header_phone', '+254 7927 24009')) }}" class="btn btn-outline-primary d-flex align-items-center justify-content-center">
                                <i class="fa-solid fa-phone me-2"></i>{{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->
    
    <!-- ========================
        End Page Content
    ========================= -->

<style>
.faq-search-wrapper {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}
.faq-search-form .input-group {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-radius: 50px;
    overflow: hidden;
}
.faq-search-form .form-control {
    border: none;
    padding: 15px 20px;
}
.faq-search-form .form-control:focus {
    box-shadow: none;
}
.faq-search-form .input-group-text {
    padding: 15px 20px;
}
.accordion-button:not(.collapsed) {
    background-color: #fff5f4;
    color: #CF3425;
}
.accordion-button:focus {
    box-shadow: none;
    border-color: rgba(207, 52, 37, 0.25);
}
.accordion-body {
    padding: 20px 25px;
    line-height: 1.8;
}
.accordion-body strong {
    color: #333;
}
.btn-outline-primary.active {
    background-color: #CF3425;
    border-color: #CF3425;
    color: #fff;
}
</style>

@endsection