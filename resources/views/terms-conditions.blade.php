<?php $page="terms-conditions";?>
@extends('layout.mainlayout')
@section('content')	

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-02 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Terms & Conditions</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item">Pages</li>
                            <li class="breadcrumb-item active" aria-current="page">Terms & Conditions</li>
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
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Introduction Card -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <span class="avatar avatar-lg bg-primary rounded-circle me-3">
                                    <i class="ti ti-file-description text-white fs-24"></i>
                                </span>
                                <div>
                                    <h4 class="mb-1">Terms & Conditions</h4>
                                    <p class="text-muted mb-0 fs-14">Last Updated: {{ date('F Y') }}</p>
                                </div>
                            </div>
                            <p class="text-gray-6 mb-0">
                                Welcome to {{ \App\Models\Setting::getValue('site_name', 'MilesMontego') }}! By accessing or using our website and services, you agree to comply with and be bound by the following terms and conditions. Please read these carefully before making any bookings.
                            </p>
                        </div>
                    </div>

                    <!-- Terms Sections -->
                    <div class="accordion terms-accordion" id="termsAccordion">
                        
                        <!-- Section 1: Acceptance of Terms -->
                        <div class="accordion-item border mb-3 rounded overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#terms1" aria-expanded="true">
                                    <span class="badge bg-primary me-3">1</span>
                                    <strong>Acceptance of Terms</strong>
                                </button>
                            </h2>
                            <div id="terms1" class="accordion-collapse collapse show" data-bs-parent="#termsAccordion">
                                <div class="accordion-body bg-light-200">
                                    <p class="mb-0">By using our services, you confirm that you are at least 18 years old and have the legal capacity to enter into agreements. Your continued use of our platform constitutes acceptance of these terms.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Services Offered -->
                        <div class="accordion-item border mb-3 rounded overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#terms2">
                                    <span class="badge bg-primary me-3">2</span>
                                    <strong>Services Offered</strong>
                                </button>
                            </h2>
                            <div id="terms2" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body bg-light-200">
                                    <p class="mb-3">{{ \App\Models\Setting::getValue('site_name', 'MilesMontego') }} provides a comprehensive platform for booking travel-related services:</p>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center">
                                                <i class="ti ti-plane text-primary me-2 fs-20"></i>
                                                <span>Flight Bookings</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center">
                                                <i class="ti ti-building text-primary me-2 fs-20"></i>
                                                <span>Hotel Reservations</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center">
                                                <i class="ti ti-car text-primary me-2 fs-20"></i>
                                                <span>Car Rentals</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center">
                                                <i class="ti ti-shield-check text-primary me-2 fs-20"></i>
                                                <span>Travel Insurance</span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-muted mt-3 mb-0"><small>All bookings are subject to availability and confirmation from service providers.</small></p>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Pricing and Payments -->
                        <div class="accordion-item border mb-3 rounded overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#terms3">
                                    <span class="badge bg-primary me-3">3</span>
                                    <strong>Pricing and Payments</strong>
                                </button>
                            </h2>
                            <div id="terms3" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body bg-light-200">
                                    <ul class="list-unstyled mb-0">
                                        <li class="d-flex mb-3">
                                            <span class="avatar avatar-sm bg-primary-transparent rounded-circle me-3 flex-shrink-0">
                                                <i class="ti ti-currency-dollar text-primary"></i>
                                            </span>
                                            <div>
                                                <strong>Dynamic Pricing</strong>
                                                <p class="text-muted mb-0">Prices displayed on our website are subject to change and may not include taxes, fees, or surcharges until final checkout.</p>
                                            </div>
                                        </li>
                                        <li class="d-flex mb-3">
                                            <span class="avatar avatar-sm bg-primary-transparent rounded-circle me-3 flex-shrink-0">
                                                <i class="ti ti-credit-card text-primary"></i>
                                            </span>
                                            <div>
                                                <strong>Payment Requirements</strong>
                                                <p class="text-muted mb-0">Payment must be made in full at the time of booking. We accept various payment methods including credit cards, debit cards, and digital wallets.</p>
                                            </div>
                                        </li>
                                        <li class="d-flex">
                                            <span class="avatar avatar-sm bg-primary-transparent rounded-circle me-3 flex-shrink-0">
                                                <i class="ti ti-lock text-primary"></i>
                                            </span>
                                            <div>
                                                <strong>Payment Security</strong>
                                                <p class="text-muted mb-0">You are responsible for ensuring that your payment information is accurate. All transactions are secured with industry-standard encryption.</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Booking Modifications and Cancellations -->
                        <div class="accordion-item border mb-3 rounded overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#terms4">
                                    <span class="badge bg-primary me-3">4</span>
                                    <strong>Booking Modifications & Cancellations</strong>
                                </button>
                            </h2>
                            <div id="terms4" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body bg-light-200">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <div class="card border-0 h-100">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-edit text-warning me-2 fs-24"></i>
                                                        <h6 class="mb-0">Modifications</h6>
                                                    </div>
                                                    <p class="text-muted mb-0 fs-14">Any modifications to bookings must be requested through customer support and are subject to applicable fees and availability.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border-0 h-100">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-x text-danger me-2 fs-24"></i>
                                                        <h6 class="mb-0">Cancellations</h6>
                                                    </div>
                                                    <p class="text-muted mb-0 fs-14">Cancellations are governed by the policies of respective service providers (airlines, hotels, etc.). Please review their policies carefully before booking.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 5: User Responsibilities -->
                        <div class="accordion-item border mb-3 rounded overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#terms5">
                                    <span class="badge bg-primary me-3">5</span>
                                    <strong>User Responsibilities</strong>
                                </button>
                            </h2>
                            <div id="terms5" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body bg-light-200">
                                    <div class="alert alert-light border mb-3">
                                        <div class="d-flex">
                                            <i class="ti ti-info-circle text-primary me-2 fs-20"></i>
                                            <p class="mb-0">You agree to provide accurate and complete information during the booking process. Inaccurate information may result in booking issues or cancellations.</p>
                                        </div>
                                    </div>
                                    <div class="alert alert-light border mb-0">
                                        <div class="d-flex">
                                            <i class="ti ti-passport text-primary me-2 fs-20"></i>
                                            <p class="mb-0">You are responsible for ensuring that you have the necessary travel documents (passports, visas, health certificates) and comply with all relevant regulations of your destination.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 6: Limitation of Liability -->
                        <div class="accordion-item border mb-3 rounded overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#terms6">
                                    <span class="badge bg-primary me-3">6</span>
                                    <strong>Limitation of Liability</strong>
                                </button>
                            </h2>
                            <div id="terms6" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body bg-light-200">
                                    <p class="mb-0">{{ \App\Models\Setting::getValue('site_name', 'MilesMontego') }} acts as an intermediary between you and third-party service providers. We are not liable for any acts, errors, omissions, or negligence of these providers. Our liability is limited to the amount paid for our services.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Section 7: Privacy -->
                        <div class="accordion-item border mb-3 rounded overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#terms7">
                                    <span class="badge bg-primary me-3">7</span>
                                    <strong>Privacy & Data Protection</strong>
                                </button>
                            </h2>
                            <div id="terms7" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body bg-light-200">
                                    <p>Your use of our services is also governed by our Privacy Policy, which explains how we collect, use, and protect your personal information.</p>
                                    <a href="{{ url('privacy-policy') }}" class="btn btn-outline-primary btn-sm">
                                        <i class="ti ti-shield-lock me-1"></i> View Privacy Policy
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Section 8: Contact Information -->
                        <div class="accordion-item border rounded overflow-hidden">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#terms8">
                                    <span class="badge bg-primary me-3">8</span>
                                    <strong>Contact Information</strong>
                                </button>
                            </h2>
                            <div id="terms8" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body bg-light-200">
                                    <p class="mb-3">If you have any questions about these Terms & Conditions, please contact us:</p>
                                    <div class="d-flex flex-wrap gap-3">
                                        <a href="mailto:{{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}" class="btn btn-primary">
                                            <i class="ti ti-mail me-1"></i> Email Us
                                        </a>
                                        <a href="{{ url('contact-us') }}" class="btn btn-outline-primary">
                                            <i class="ti ti-message-circle me-1"></i> Contact Form
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- /Terms Sections -->

                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->
    
    <!-- ========================
        End Page Content
    ========================= -->

@endsection