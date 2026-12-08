<?php $page="esim";?>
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
                        <a href="#esim-plans" class="btn btn-primary btn-lg">
                            <i class="isax isax-global me-2"></i>Browse eSIM Plans
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="esim-destinations-card card border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-3">Popular destinations</h4>
                            
                            <!-- Tabs -->
                            <ul class="nav nav-pills esim-tabs mb-3" id="esimDestTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="countries-tab" data-bs-toggle="pill" data-bs-target="#countries-content" type="button" role="tab">Countries</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="regions-tab" data-bs-toggle="pill" data-bs-target="#regions-content" type="button" role="tab">Regions</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="global-tab" data-bs-toggle="pill" data-bs-target="#global-content" type="button" role="tab">Global</button>
                                </li>
                            </ul>
                            
                            <!-- Promo Banner -->
                            <a href="#esim-plans" class="d-flex align-items-center p-3 bg-light rounded-3 mb-3 text-decoration-none text-dark hover-bg-light">
                                <div class="me-3">
                                    <img src="https://em-content.zobj.net/source/apple/391/globe-showing-americas_1f30e.png" alt="Globe" width="40">
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-bold">Tired of planning small details?</h6>
                                    <small class="text-muted">Save your time and money with one eSIM for all your trips this year</small>
                                </div>
                                <i class="isax isax-arrow-right-3 text-muted"></i>
                            </a>
                            
                            <!-- Tab Content -->
                            <div class="tab-content" id="esimDestTabsContent">
                                <!-- Countries Tab -->
                                <div class="tab-pane fade show active" id="countries-content" role="tabpanel">
                                    <div class="row g-2">
                                        @forelse($countries as $destination)
                                        <div class="col-6">
                                            <a href="#" class="esim-dest-item d-flex align-items-center p-2 rounded-3 text-decoration-none" data-bs-toggle="modal" data-bs-target="#esim-modal">
                                                @if($destination->country_code)
                                                <img src="https://flagcdn.com/w40/{{ strtolower($destination->country_code) }}.png" alt="{{ $destination->name }}" class="rounded me-2" width="32">
                                                @elseif($destination->flag_url)
                                                <img src="{{ $destination->flag_url }}" alt="{{ $destination->name }}" class="rounded me-2" width="32">
                                                @endif
                                                <div class="flex-grow-1">
                                                    <span class="fw-medium text-dark d-block">{{ $destination->name }}</span>
                                                    <small class="text-primary">from ${{ number_format($destination->price_per_day, 2) }} / day</small>
                                                </div>
                                                <i class="isax isax-arrow-right-3 text-muted"></i>
                                            </a>
                                        </div>
                                        @empty
                                        <div class="col-12 text-center py-4">
                                            <p class="text-muted mb-0">Popular destinations coming soon!</p>
                                        </div>
                                        @endforelse
                                    </div>
                                </div>
                                
                                <!-- Regions Tab -->
                                <div class="tab-pane fade" id="regions-content" role="tabpanel">
                                    <div class="row g-2">
                                        @forelse($regions as $destination)
                                        <div class="col-6">
                                            <a href="#" class="esim-dest-item d-flex align-items-center p-2 rounded-3 text-decoration-none" data-bs-toggle="modal" data-bs-target="#esim-modal">
                                                @if($destination->flag_url)
                                                <span class="fs-4 me-2">{{ $destination->flag_url }}</span>
                                                @elseif($destination->country_code)
                                                <img src="https://flagcdn.com/w40/{{ strtolower($destination->country_code) }}.png" alt="{{ $destination->name }}" class="rounded me-2" width="32">
                                                @else
                                                <span class="fs-4 me-2">🌍</span>
                                                @endif
                                                <div class="flex-grow-1">
                                                    <span class="fw-medium text-dark d-block">{{ $destination->name }}</span>
                                                    <small class="text-primary">{{ $destination->coverage_info ?? $destination->countries_count . '+ countries' }}</small>
                                                </div>
                                                <i class="isax isax-arrow-right-3 text-muted"></i>
                                            </a>
                                        </div>
                                        @empty
                                        <div class="col-12 text-center py-4">
                                            <p class="text-muted mb-0">Regional plans coming soon!</p>
                                        </div>
                                        @endforelse
                                    </div>
                                </div>
                                
                                <!-- Global Tab -->
                                <div class="tab-pane fade" id="global-content" role="tabpanel">
                                    @forelse($global as $destination)
                                    <div class="text-center p-4">
                                        <span class="fs-1 d-block mb-3">{{ $destination->flag_url ?? '🌐' }}</span>
                                        <h5 class="fw-bold">{{ $destination->name }}</h5>
                                        <p class="text-muted mb-3">{{ $destination->coverage_info ?? 'One eSIM for 200+ countries worldwide' }}</p>
                                        <div class="d-inline-block bg-primary-transparent rounded-pill px-3 py-2 mb-3">
                                            <span class="text-primary fw-bold">from ${{ number_format($destination->price_per_day, 2) }}</span>
                                        </div>
                                        <br>
                                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#esim-modal">
                                            <i class="isax isax-global me-2"></i>Get Global eSIM
                                        </a>
                                    </div>
                                    @empty
                                    <div class="text-center p-4">
                                        <span class="fs-1 d-block mb-3">🌐</span>
                                        <h5 class="fw-bold">Global eSIM</h5>
                                        <p class="text-muted mb-3">One eSIM for 200+ countries worldwide</p>
                                        <div class="d-inline-block bg-primary-transparent rounded-pill px-3 py-2 mb-3">
                                            <span class="text-primary fw-bold">from $29.99</span>
                                        </div>
                                        <br>
                                        <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#esim-modal">
                                            <i class="isax isax-global me-2"></i>Get Global eSIM
                                        </a>
                                    </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- How It Works -->
            <div class="row mb-5">
                <div class="col-12 text-center mb-4">
                    <h2 class="fw-bold">How It Works</h2>
                    <p class="text-muted">Get connected in 3 simple steps</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="step-icon bg-primary-transparent rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="isax isax-search-normal-1 text-primary fs-1"></i>
                            </div>
                            <span class="badge bg-primary rounded-pill mb-3">Step 1</span>
                            <h5 class="fw-bold">Choose Your Plan</h5>
                            <p class="text-muted mb-0">Select a data plan that fits your travel destination and data needs. We offer plans for single countries and regions.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="step-icon bg-success-transparent rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="isax isax-scan-barcode text-success fs-1"></i>
                            </div>
                            <span class="badge bg-success rounded-pill mb-3">Step 2</span>
                            <h5 class="fw-bold">Scan QR Code</h5>
                            <p class="text-muted mb-0">Receive your eSIM QR code instantly via email. Simply scan it with your phone to install the eSIM profile.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="step-icon bg-warning-transparent rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="isax isax-global text-warning fs-1"></i>
                            </div>
                            <span class="badge bg-warning rounded-pill mb-3">Step 3</span>
                            <h5 class="fw-bold">Stay Connected</h5>
                            <p class="text-muted mb-0">Activate your eSIM when you arrive at your destination. Enjoy high-speed mobile data without roaming charges!</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Popular Destinations -->
            <div class="row mb-5" id="esim-plans">
                <div class="col-12 text-center mb-4">
                    <h2 class="fw-bold">Popular eSIM Destinations</h2>
                    <p class="text-muted">Choose from our most popular travel eSIM packages</p>
                </div>
                
                <!-- Regional Plans -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card esim-card h-100 border-0 shadow-sm hover-shadow transition-all">
                        <div class="card-img-top position-relative">
                            <img src="https://images.unsplash.com/photo-1485081669829-bacb8c7bb1f3?w=400&h=200&fit=crop" alt="Europe" class="w-100" style="height: 150px; object-fit: cover;">
                            <span class="badge bg-primary position-absolute top-0 end-0 m-2">Popular</span>
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-2">Europe eSIM</h5>
                            <p class="text-muted small mb-3">Coverage in 40+ European countries</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="text-muted small">Starting from</span>
                                    <h4 class="text-primary mb-0">$9.99</h4>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-light text-dark">1GB - 20GB</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#esim-modal" data-region="europe">
                                <i class="isax isax-shopping-cart me-2"></i>View Plans
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card esim-card h-100 border-0 shadow-sm hover-shadow transition-all">
                        <div class="card-img-top position-relative">
                            <img src="https://images.unsplash.com/photo-1480796927426-f609979314bd?w=400&h=200&fit=crop" alt="Asia" class="w-100" style="height: 150px; object-fit: cover;">
                            <span class="badge bg-success position-absolute top-0 end-0 m-2">Best Value</span>
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-2">Asia eSIM</h5>
                            <p class="text-muted small mb-3">Coverage in 30+ Asian countries</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="text-muted small">Starting from</span>
                                    <h4 class="text-primary mb-0">$7.99</h4>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-light text-dark">1GB - 20GB</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#esim-modal" data-region="asia">
                                <i class="isax isax-shopping-cart me-2"></i>View Plans
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card esim-card h-100 border-0 shadow-sm hover-shadow transition-all">
                        <div class="card-img-top position-relative">
                            <img src="https://images.unsplash.com/photo-1534430480872-3498386e7856?w=400&h=200&fit=crop" alt="USA" class="w-100" style="height: 150px; object-fit: cover;">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-2">USA eSIM</h5>
                            <p class="text-muted small mb-3">Nationwide coverage across USA</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="text-muted small">Starting from</span>
                                    <h4 class="text-primary mb-0">$11.99</h4>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-light text-dark">1GB - 50GB</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#esim-modal" data-region="usa">
                                <i class="isax isax-shopping-cart me-2"></i>View Plans
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card esim-card h-100 border-0 shadow-sm hover-shadow transition-all">
                        <div class="card-img-top position-relative">
                            <img src="https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?w=400&h=200&fit=crop" alt="Africa" class="w-100" style="height: 150px; object-fit: cover;">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-2">Africa eSIM</h5>
                            <p class="text-muted small mb-3">Coverage in 25+ African countries</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="text-muted small">Starting from</span>
                                    <h4 class="text-primary mb-0">$12.99</h4>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-light text-dark">1GB - 10GB</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#esim-modal" data-region="africa">
                                <i class="isax isax-shopping-cart me-2"></i>View Plans
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Single Country Plans -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card esim-card h-100 border-0 shadow-sm hover-shadow transition-all">
                        <div class="card-img-top position-relative">
                            <img src="https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=400&h=200&fit=crop" alt="Japan" class="w-100" style="height: 150px; object-fit: cover;">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-2">Japan eSIM</h5>
                            <p class="text-muted small mb-3">High-speed 4G/5G coverage</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="text-muted small">Starting from</span>
                                    <h4 class="text-primary mb-0">$5.99</h4>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-light text-dark">1GB - 30GB</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#esim-modal" data-region="japan">
                                <i class="isax isax-shopping-cart me-2"></i>View Plans
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card esim-card h-100 border-0 shadow-sm hover-shadow transition-all">
                        <div class="card-img-top position-relative">
                            <img src="https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=400&h=200&fit=crop" alt="UK" class="w-100" style="height: 150px; object-fit: cover;">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-2">UK eSIM</h5>
                            <p class="text-muted small mb-3">Great Britain & Northern Ireland</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="text-muted small">Starting from</span>
                                    <h4 class="text-primary mb-0">$6.99</h4>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-light text-dark">1GB - 20GB</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#esim-modal" data-region="uk">
                                <i class="isax isax-shopping-cart me-2"></i>View Plans
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card esim-card h-100 border-0 shadow-sm hover-shadow transition-all">
                        <div class="card-img-top position-relative">
                            <img src="https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?w=400&h=200&fit=crop" alt="Australia" class="w-100" style="height: 150px; object-fit: cover;">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-2">Australia eSIM</h5>
                            <p class="text-muted small mb-3">Coverage across all states</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="text-muted small">Starting from</span>
                                    <h4 class="text-primary mb-0">$8.99</h4>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-light text-dark">1GB - 30GB</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#esim-modal" data-region="australia">
                                <i class="isax isax-shopping-cart me-2"></i>View Plans
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card esim-card h-100 border-0 shadow-sm hover-shadow transition-all">
                        <div class="card-img-top position-relative">
                            <img src="https://images.unsplash.com/photo-1518684079-3c830dcef090?w=400&h=200&fit=crop" alt="UAE" class="w-100" style="height: 150px; object-fit: cover;">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-bold mb-2">UAE eSIM</h5>
                            <p class="text-muted small mb-3">Dubai, Abu Dhabi & more</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="text-muted small">Starting from</span>
                                    <h4 class="text-primary mb-0">$9.99</h4>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-light text-dark">1GB - 20GB</span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#esim-modal" data-region="uae">
                                <i class="isax isax-shopping-cart me-2"></i>View Plans
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Global Plans -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card bg-primary text-white border-0 shadow-lg">
                        <div class="card-body p-5">
                            <div class="row align-items-center">
                                <div class="col-lg-8">
                                    <h2 class="fw-bold text-white mb-3">
                                        <i class="isax isax-global-search me-2"></i>Global eSIM Plan
                                    </h2>
                                    <p class="mb-4 opacity-75">Perfect for frequent travelers! Get one eSIM that works in 200+ countries worldwide. No need to buy separate plans for each destination.</p>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-4">
                                            <div class="d-flex align-items-center">
                                                <i class="isax isax-tick-circle fs-4 me-2"></i>
                                                <span>200+ Countries</span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="d-flex align-items-center">
                                                <i class="isax isax-tick-circle fs-4 me-2"></i>
                                                <span>30-Day Validity</span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="d-flex align-items-center">
                                                <i class="isax isax-tick-circle fs-4 me-2"></i>
                                                <span>Data Top-up</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 text-lg-end text-center">
                                    <div class="mb-3">
                                        <span class="opacity-75">Starting from</span>
                                        <h1 class="display-4 fw-bold text-white mb-0">$29.99</h1>
                                        <span class="opacity-75">for 5GB</span>
                                    </div>
                                    <a href="#" class="btn btn-light btn-lg" data-bs-toggle="modal" data-bs-target="#esim-modal" data-region="global">
                                        <i class="isax isax-shopping-cart me-2"></i>Get Global eSIM
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Compatible Devices -->
            <div class="row mb-5">
                <div class="col-12 text-center mb-4">
                    <h2 class="fw-bold">Compatible Devices</h2>
                    <p class="text-muted">Check if your device supports eSIM</p>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fa-brands fa-apple fs-1 text-dark me-3"></i>
                                <h5 class="fw-bold mb-0">Apple iPhone</h5>
                            </div>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="isax isax-tick-circle text-success me-2"></i>iPhone XR, XS, XS Max and newer</li>
                                <li class="mb-2"><i class="isax isax-tick-circle text-success me-2"></i>iPhone SE (2020) and newer</li>
                                <li class="mb-2"><i class="isax isax-tick-circle text-success me-2"></i>All iPhone 11, 12, 13, 14, 15, 16 series</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fa-brands fa-android fs-1 text-success me-3"></i>
                                <h5 class="fw-bold mb-0">Samsung Galaxy</h5>
                            </div>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="isax isax-tick-circle text-success me-2"></i>Galaxy S20, S21, S22, S23, S24 series</li>
                                <li class="mb-2"><i class="isax isax-tick-circle text-success me-2"></i>Galaxy Z Flip & Z Fold series</li>
                                <li class="mb-2"><i class="isax isax-tick-circle text-success me-2"></i>Galaxy Note 20 and newer</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="isax isax-mobile fs-1 text-primary me-3"></i>
                                <h5 class="fw-bold mb-0">Other Brands</h5>
                            </div>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="isax isax-tick-circle text-success me-2"></i>Google Pixel 3 and newer</li>
                                <li class="mb-2"><i class="isax isax-tick-circle text-success me-2"></i>Huawei P40 and newer</li>
                                <li class="mb-2"><i class="isax isax-tick-circle text-success me-2"></i>OnePlus, Xiaomi, OPPO (select models)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Why Choose Us -->
            <div class="row mb-5">
                <div class="col-12 text-center mb-4">
                    <h2 class="fw-bold">Why Choose Our eSIM</h2>
                    <p class="text-muted">Benefits of traveling with our eSIM service</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="feature-icon bg-primary-transparent rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="isax isax-flash-1 text-primary fs-2"></i>
                        </div>
                        <h5 class="fw-bold">Instant Delivery</h5>
                        <p class="text-muted small">Receive your eSIM QR code instantly via email after purchase</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="feature-icon bg-success-transparent rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="isax isax-money-4 text-success fs-2"></i>
                        </div>
                        <h5 class="fw-bold">Affordable Rates</h5>
                        <p class="text-muted small">Save up to 90% compared to traditional roaming charges</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="feature-icon bg-warning-transparent rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="isax isax-24-support text-warning fs-2"></i>
                        </div>
                        <h5 class="fw-bold">24/7 Support</h5>
                        <p class="text-muted small">Our support team is always ready to help you</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="text-center">
                        <div class="feature-icon bg-info-transparent rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="isax isax-add-circle text-info fs-2"></i>
                        </div>
                        <h5 class="fw-bold">Easy Top-up</h5>
                        <p class="text-muted small">Run low on data? Top-up easily through our platform</p>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="row mb-5">
                <div class="col-12 text-center mb-4">
                    <h2 class="fw-bold">Frequently Asked Questions</h2>
                    <p class="text-muted">Everything you need to know about eSIM</p>
                </div>
                <div class="col-lg-8 mx-auto">
                    <div class="accordion" id="esimFaq">
                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    What is an eSIM?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#esimFaq">
                                <div class="accordion-body">
                                    An eSIM (embedded SIM) is a digital SIM that allows you to activate a cellular plan without having to use a physical SIM card. It's built into your phone and can be programmed with your carrier information.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    How do I install an eSIM?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#esimFaq">
                                <div class="accordion-body">
                                    After purchase, you'll receive a QR code via email. Go to your phone's Settings > Cellular/Mobile > Add eSIM and scan the QR code. Follow the on-screen instructions to complete the installation.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Can I keep my regular SIM card?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#esimFaq">
                                <div class="accordion-body">
                                    Yes! Most phones support both a physical SIM and eSIM simultaneously. You can keep your regular number active while using the eSIM for data when traveling.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    When does my eSIM plan start?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#esimFaq">
                                <div class="accordion-body">
                                    Your eSIM plan starts when you first connect to a supported network at your destination. You can install the eSIM before you travel, and it will activate automatically when you arrive.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                    What happens if I run out of data?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#esimFaq">
                                <div class="accordion-body">
                                    You can easily purchase a data top-up through our platform. The additional data will be added to your existing eSIM profile without needing to install a new one.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="row">
                <div class="col-12">
                    <div class="card bg-dark text-white border-0 text-center p-5">
                        <h2 class="fw-bold text-white mb-3">Ready to Travel Connected?</h2>
                        <p class="opacity-75 mb-4">Get your eSIM now and enjoy seamless connectivity on your next adventure</p>
                        <div>
                            <a href="#esim-plans" class="btn btn-primary btn-lg me-2">
                                <i class="isax isax-shopping-cart me-2"></i>Browse Plans
                            </a>
                            <a href="{{url('contact-us')}}" class="btn btn-outline-light btn-lg">
                                <i class="isax isax-message-question me-2"></i>Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- eSIM Modal -->
    <div class="modal fade" id="esim-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Select Your eSIM Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="isax isax-info-circle me-2"></i>
                        <strong>Coming Soon!</strong> Our eSIM store is currently under development. We're integrating with Yesim Partner API to bring you the best eSIM plans. Check back soon!
                    </div>
                    <div class="text-center py-4">
                        <i class="isax isax-mobile fs-1 text-primary mb-3 d-block"></i>
                        <h5>eSIM Plans Loading...</h5>
                        <p class="text-muted">We're working on bringing you competitive eSIM packages for your travels.</p>
                        <a href="{{url('contact-us')}}" class="btn btn-primary">
                            <i class="isax isax-message-question me-2"></i>Contact Us for More Info
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<style>
.esim-card:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease;
}
.hover-shadow:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
.transition-all {
    transition: all 0.3s ease;
}
.bg-primary-transparent {
    background-color: rgba(var(--bs-primary-rgb), 0.1);
}
.bg-success-transparent {
    background-color: rgba(var(--bs-success-rgb), 0.1);
}
.bg-warning-transparent {
    background-color: rgba(var(--bs-warning-rgb), 0.1);
}
.bg-info-transparent {
    background-color: rgba(var(--bs-info-rgb), 0.1);
}

/* eSIM Destinations Card Styles */
.esim-destinations-card {
    background: #fff;
    border-left: 4px solid #ff6b35 !important;
}
.esim-tabs .nav-link {
    color: #666;
    font-weight: 500;
    font-size: 14px;
    padding: 8px 16px;
    border-radius: 20px;
    background: transparent;
    border: none;
}
.esim-tabs .nav-link:hover {
    color: #333;
    background: #f5f5f5;
}
.esim-tabs .nav-link.active {
    color: #333;
    background: #f0f0f0;
    font-weight: 600;
}
.esim-dest-item {
    transition: all 0.2s ease;
    border: 1px solid transparent;
}
.esim-dest-item:hover {
    background: #f8f9fa;
    border-color: #e9ecef;
}
.esim-dest-item img {
    height: 24px;
    width: auto;
    object-fit: contain;
}
.esim-dest-item .flex-grow-1 span {
    font-size: 13px;
    line-height: 1.3;
}
.esim-dest-item small {
    font-size: 12px;
}
</style>
@endsection
