<?php $page="esim";?>
@extends('layout.mainlayout')

@section('content')

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-01 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">{{ $destination->name }} eSIM</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('esim.index') }}">eSIM</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $destination->name }}</li>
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

            <!-- Destination Header -->
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <div class="mb-4">
                        @if($destination->country_code)
                        <img src="https://flagcdn.com/w160/{{ strtolower($destination->country_code) }}.png" 
                             alt="{{ $destination->name }}" 
                             class="rounded shadow" 
                             width="120">
                        @elseif($destination->flag_url)
                        <img src="{{ $destination->flag_url }}" 
                             alt="{{ $destination->name }}" 
                             class="rounded shadow" 
                             width="120">
                        @else
                        <div class="bg-primary-transparent rounded-circle p-4 d-inline-block">
                            <i class="isax isax-global fs-1 text-primary"></i>
                        </div>
                        @endif
                    </div>
                    <h1 class="display-5 fw-bold mb-3">{{ $destination->name }} eSIM Plans</h1>
                    @if($destination->description)
                    <p class="lead text-muted">{{ $destination->description }}</p>
                    @else
                    <p class="lead text-muted">Stay connected in {{ $destination->name }} with instant mobile data. Choose the plan that fits your travel needs.</p>
                    @endif
                </div>
            </div>

            <!-- Plans -->
            @if($bundles->count() > 0)
            <div class="row mb-5">
                <div class="col-12">
                    <h3 class="fw-bold mb-4 text-center">Choose Your Plan</h3>
                </div>
                
                @foreach($bundles as $bundle)
                @php
                    // Extract country name from bundle description (format: "eSIM, 1GB, 7 Days, CountryName, V2")
                    $countryName = null;
                    if ($bundle->description) {
                        $parts = explode(',', $bundle->description);
                        if (count($parts) >= 4) {
                            $countryName = trim($parts[3]);
                        }
                    }
                    $pricePerDay = ($bundle->validity_days > 0) ? ($bundle->retail_price ?? $bundle->price) / $bundle->validity_days : 0;
                    
                    // Handle unlimited plans (0GB means unlimited)
                    $isUnlimited = $bundle->data_amount_gb == 0 || stripos($bundle->bundle_name, '_UL_') !== false;
                    $dataDisplay = $isUnlimited ? 'Unlimited' : number_format($bundle->data_amount_gb, 0) . 'GB';
                @endphp
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 plan-card {{ $bundle->is_popular ?? false ? 'border-primary border-2' : '' }}">
                        @if($countryName && $destination->type === 'region')
                        <div class="card-header bg-light text-dark text-center py-2 border-0">
                            <i class="isax isax-location me-1"></i> {{ $countryName }}
                        </div>
                        @elseif($bundle->is_popular ?? false)
                        <div class="card-header bg-primary text-white text-center py-2 border-0">
                            <i class="isax isax-star me-1"></i> Most Popular
                        </div>
                        @endif
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <div class="d-inline-flex align-items-center justify-content-center {{ $isUnlimited ? 'bg-success-transparent' : 'bg-primary-transparent' }} rounded-circle mb-3" style="width: {{ $isUnlimited ? '130px' : '100px' }}; height: {{ $isUnlimited ? '130px' : '100px' }};">
                                    <span class="{{ $isUnlimited ? '' : 'fs-3' }} fw-bold {{ $isUnlimited ? 'text-success' : 'text-primary' }}" style="{{ $isUnlimited ? 'font-size: 1.65rem;' : '' }}">{{ $dataDisplay }}</span>
                                </div>
                                <h5 class="fw-bold mb-1">{{ $bundle->formatted_validity ?? $bundle->validity_days . ' Days' }}</h5>
                                <p class="text-muted small mb-0">${{ number_format($pricePerDay, 2) }}/day</p>
                            </div>
                            
                            <!-- Features -->
                            <ul class="list-unstyled mb-4">
                                <li class="d-flex align-items-center mb-2">
                                    <i class="isax isax-tick-circle text-success me-2"></i>
                                    <span>{{ $dataDisplay }} High-speed data</span>
                                </li>
                                @if($bundle->speed)
                                <li class="d-flex align-items-center mb-2">
                                    <i class="isax isax-tick-circle text-success me-2"></i>
                                    <span>{{ $bundle->speed }} network coverage</span>
                                </li>
                                @endif
                                <li class="d-flex align-items-center mb-2">
                                    <i class="isax isax-tick-circle text-success me-2"></i>
                                    <span>Instant QR code activation</span>
                                </li>
                                <li class="d-flex align-items-center mb-2">
                                    <i class="isax isax-tick-circle text-success me-2"></i>
                                    <span>No roaming charges</span>
                                </li>
                            </ul>
                            
                            <!-- Price -->
                            <div class="text-center mb-3">
                                <span class="display-6 fw-bold text-primary">
                                    {{ $bundle->formatted_price ?? '$' . number_format($bundle->retail_price ?? $bundle->price, 2) }}
                                </span>
                            </div>
                            
                            <!-- Purchase Button -->
                            <form action="{{ route('esim.purchase') }}" method="POST">
                                @csrf
                                <input type="hidden" name="bundle_name" value="{{ $bundle->bundle_name }}">
                                
                                <div class="mb-3">
                                    <input type="email" name="email" class="form-control" placeholder="Your email address" required 
                                           value="{{ auth()->user()->email ?? '' }}">
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100 btn-lg">
                                    <i class="isax isax-shopping-cart me-2"></i>Buy Now
                                </button>
                            </form>
                        </div>
                        
                        @if(isset($bundle->price_per_day))
                        <div class="card-footer bg-light text-center border-0 py-2">
                            <small class="text-muted">Only ${{ number_format($bundle->price_per_day, 2) }}/day</small>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto">
                    <div class="alert alert-info text-center">
                        <i class="isax isax-info-circle fs-4 me-2"></i>
                        <strong>No plans available at the moment.</strong>
                        <p class="mb-0 mt-2">Please check back later or <a href="{{ route('esim.index') }}">browse other destinations</a>.</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Features Section -->
            <div class="row mb-5">
                <div class="col-12">
                    <h3 class="fw-bold mb-4 text-center">Why Choose Our {{ $destination->name }} eSIM?</h3>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-3 text-center p-4">
                        <div class="bg-success-transparent rounded-circle p-3 d-inline-block mx-auto mb-3" style="width: 70px; height: 70px;">
                            <i class="isax isax-flash fs-3 text-success"></i>
                        </div>
                        <h6 class="fw-bold">Instant Activation</h6>
                        <p class="text-muted small mb-0">Activate immediately with a QR code scan</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-3 text-center p-4">
                        <div class="bg-info-transparent rounded-circle p-3 d-inline-block mx-auto mb-3" style="width: 70px; height: 70px;">
                            <i class="isax isax-security-safe fs-3 text-info"></i>
                        </div>
                        <h6 class="fw-bold">Secure Connection</h6>
                        <p class="text-muted small mb-0">Protected network coverage</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-3 text-center p-4">
                        <div class="bg-warning-transparent rounded-circle p-3 d-inline-block mx-auto mb-3" style="width: 70px; height: 70px;">
                            <i class="isax isax-support fs-3 text-warning"></i>
                        </div>
                        <h6 class="fw-bold">24/7 Support</h6>
                        <p class="text-muted small mb-0">Help available anytime you need it</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-3 text-center p-4">
                        <div class="bg-primary-transparent rounded-circle p-3 d-inline-block mx-auto mb-3" style="width: 70px; height: 70px;">
                            <i class="isax isax-wallet-money fs-3 text-primary"></i>
                        </div>
                        <h6 class="fw-bold">Best Prices</h6>
                        <p class="text-muted small mb-0">Save up to 90% vs roaming fees</p>
                    </div>
                </div>
            </div>

            <!-- Back Button -->
            <div class="row">
                <div class="col-12 text-center">
                    <a href="{{ route('esim.index') }}" class="btn btn-outline-primary">
                        <i class="isax isax-arrow-left me-2"></i>Browse All Destinations
                    </a>
                </div>
            </div>

        </div>
    </div>

@endsection

@push('styles')
<style>
.plan-card {
    transition: all 0.3s ease;
}
.plan-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.12) !important;
}
.bg-success-transparent {
    background-color: rgba(25, 135, 84, 0.1);
}
.bg-info-transparent {
    background-color: rgba(13, 202, 240, 0.1);
}
.bg-warning-transparent {
    background-color: rgba(255, 193, 7, 0.1);
}
.bg-primary-transparent {
    background-color: rgba(13, 110, 253, 0.1);
}
</style>
@endpush
