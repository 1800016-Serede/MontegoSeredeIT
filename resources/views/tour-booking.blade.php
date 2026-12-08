<?php $page="tour-booking";?>
@extends('layout.mainlayout')
@section('content')

    @php
        $basePrice = $tour['price'] ?? 0;
        $quantity = $travelers;
        $subtotal = $basePrice * $quantity;
        $serviceFee = \App\Models\Setting::getValue('tour_service_fee', 15.50);
        $discount = 0.00;
        $totalAmount = $subtotal + $serviceFee - $discount;
        $currencyCode = $tour['currency'] ?? 'USD';
        $currencySymbol = $currencyCode === 'KES' ? 'KSh' : ($currencyCode === 'USD' ? '$' : $currencyCode . ' ');
        $bookingRef = 'TOUR-' . strtoupper(substr(md5(time() . rand()), 0, 8));
        
        // KES conversion for M-Pesa
        $kesRate = \App\Models\Setting::getValue('kes_exchange_rate', 129);
        $isKes = strtoupper($currencyCode) === 'KES';
        $kesAmount = $isKes ? $totalAmount : round($totalAmount * $kesRate);
        
        // Get enabled payment gateways
        $enabledGateways = \App\Models\PaymentGateway::where(function($q) {
            $q->where('enabled', true)->orWhere('is_active', true);
        })->orderBy('sort_order')->get();
        
        $gatewayIcons = [
            'stripe' => ['icon' => 'isax isax-card', 'label' => 'Card', 'value' => 'card'],
            'flutterwave' => ['icon' => 'isax isax-card', 'label' => 'Flutterwave', 'value' => 'flutterwave'],
            'mpesa' => ['icon' => 'isax isax-mobile', 'label' => 'M-Pesa', 'value' => 'mpesa'],
            'paypal' => ['icon' => 'fab fa-paypal', 'label' => 'PayPal', 'value' => 'paypal'],
            'bank_transfer' => ['icon' => 'isax isax-bank', 'label' => 'Bank', 'value' => 'bank'],
        ];
        $firstGateway = $enabledGateways->first();
    @endphp

    <!-- Payment Method Button Styles -->
    <style>
    .payment-radio {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .payment-method-btn {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 100% !important;
        padding: 10px 8px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #CF3425 !important;
        background-color: #fff !important;
        border: 2px solid #CF3425 !important;
        border-radius: 6px !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
    }
    .payment-method-btn:hover {
        background-color: #fef2f1 !important;
    }
    .payment-radio:checked + .payment-method-btn {
        background-color: #CF3425 !important;
        color: #fff !important;
        border-color: #CF3425 !important;
    }
    .payment-radio:checked + .payment-method-btn i,
    .payment-radio:checked + .payment-method-btn span {
        color: #fff !important;
    }
    .sticky-sidebar {
        position: sticky;
        top: 100px;
    }
    </style>

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-02 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Tour Booking</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{url('tours')}}">Tours</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Booking</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="isax isax-warning-2 me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="row">
                <!-- Left Column - Booking Form -->
                <div class="col-xl-8">
                    <form action="{{ url('tour-booking/process') }}" method="POST" id="tour-booking-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $tour['id'] }}">
                        <input type="hidden" name="tour_name" value="{{ $tour['title'] ?? $tour['name'] }}">
                        <input type="hidden" name="tour_price" value="{{ $tour['price'] ?? 0 }}">
                        <input type="hidden" name="tour_currency" value="{{ $currencyCode }}">
                        <input type="hidden" name="start_date" value="{{ $startDate }}">
                        <input type="hidden" name="end_date" value="{{ $endDate }}">
                        <input type="hidden" name="adults" value="{{ session('tour_adults', 2) }}">
                        <input type="hidden" name="children" value="{{ session('tour_children', 0) }}">
                        <input type="hidden" name="infants" value="{{ session('tour_infants', 0) }}">
                        <input type="hidden" name="total_travelers" value="{{ $travelers }}">
                        <input type="hidden" name="booking_reference" value="{{ $bookingRef }}">
                        <input type="hidden" name="total_amount" value="{{ $totalAmount }}">

                        <!-- Contact Info Card -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0"><i class="isax isax-user me-2 text-primary"></i>Contact Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Email <span class="text-danger">*</span></label>
                                            <input type="email" name="email" class="form-control" required placeholder="your@email.com">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Phone <span class="text-danger">*</span></label>
                                            <input type="text" name="phone" class="form-control" required placeholder="+254 7XX XXX XXX">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Traveler Details Card -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0"><i class="isax isax-people me-2 text-primary"></i>Traveler Details</h5>
                            </div>
                            <div class="card-body">
                                @php
                                    $totalTravelers = session('tour_adults', 2) + session('tour_children', 0) + session('tour_infants', 0);
                                @endphp

                                @for($i = 0; $i < $totalTravelers; $i++)
                                <div class="border rounded p-3 mb-3 {{ $i === 0 ? 'border-primary' : '' }}">
                                    <h6 class="mb-3">
                                        <i class="isax isax-user me-1"></i>
                                        Traveler {{ $i + 1 }}
                                        @if($i < session('tour_adults', 2))
                                            <span class="badge bg-primary ms-2">Adult</span>
                                        @elseif($i < session('tour_adults', 2) + session('tour_children', 0))
                                            <span class="badge bg-info ms-2">Child (2-12 yrs)</span>
                                        @else
                                            <span class="badge bg-warning ms-2">Infant (0-2 yrs)</span>
                                        @endif
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                                <input type="text" name="travelers[{{ $i }}][first_name]" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                                <input type="text" name="travelers[{{ $i }}][last_name]" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Country <span class="text-danger">*</span></label>
                                                <select name="travelers[{{ $i }}][country]" class="form-select" required>
                                                    <option value="">Select Country</option>
                                                    @foreach($countries as $country)
                                                    <option value="{{ $country->iso2 }}">{{ $country->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        @if($i >= session('tour_adults', 2))
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Age <span class="text-danger">*</span></label>
                                                <input type="number" name="travelers[{{ $i }}][age]" class="form-control" min="0" max="17" required>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endfor

                                <div class="mb-0">
                                    <label class="form-label">Special Requirements (Optional)</label>
                                    <textarea name="special_requirements" class="form-control" rows="3" placeholder="Any dietary requirements, accessibility needs, or other requests..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method Card -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0"><i class="isax isax-wallet me-2 text-primary"></i>Payment Method</h5>
                            </div>
                            <div class="card-body">
                                <!-- Booking Reference -->
                                <div class="alert alert-info mb-4">
                                    <div class="d-flex align-items-center">
                                        <i class="isax isax-document-text fs-20 me-3"></i>
                                        <div>
                                            <span class="d-block text-muted fs-12">Booking Reference</span>
                                            <strong class="fs-16">{{ $bookingRef }}</strong>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Method Selection -->
                                @if($enabledGateways->count() > 0)
                                <h6 class="mb-3"><i class="isax isax-wallet-2 me-2"></i>Select Payment Method</h6>
                                <div class="row g-2 mb-4">
                                    @php $colSize = min(4, max(3, floor(12 / $enabledGateways->count()))); @endphp
                                    @foreach($enabledGateways as $gateway)
                                        @php 
                                            $info = $gatewayIcons[$gateway->name] ?? ['icon' => $gateway->icon ?? 'isax isax-card', 'label' => $gateway->display_name ?? ucfirst($gateway->name), 'value' => $gateway->name];
                                            $isFirst = $loop->first;
                                        @endphp
                                        <div class="col-{{ $colSize }}">
                                            <input type="radio" class="payment-radio" name="payment_method" id="{{ $info['value'] }}" value="{{ $info['value'] }}" {{ $isFirst ? 'checked' : '' }}>
                                            <label class="payment-method-btn" for="{{ $info['value'] }}">
                                                <i class="{{ $info['icon'] }} me-1"></i>
                                                <span>{{ $info['label'] }}</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                @else
                                <div class="alert alert-warning">
                                    <i class="isax isax-warning-2 me-2"></i>No payment methods available. Please contact support.
                                </div>
                                @endif

                                <!-- Credit Card Details (Stripe) -->
                                @if($enabledGateways->where('name', 'stripe')->count() > 0)
                                <div id="card-details" style="display: {{ $firstGateway && $firstGateway->name === 'stripe' ? 'block' : 'none' }};">
                                    <h6 class="mb-3"><i class="isax isax-card-tick me-2"></i>Card Information</h6>
                                    <div class="row g-3 mb-4">
                                        <div class="col-12">
                                            <label class="form-label">Cardholder Name</label>
                                            <input type="text" class="form-control" name="card_holder" placeholder="Name on card" id="card-holder-name">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Card Details</label>
                                            <div id="stripe-card-element" class="form-control" style="padding: 12px; min-height: 44px;"></div>
                                            <div id="stripe-card-errors" class="text-danger mt-2 small"></div>
                                            <small class="text-muted mt-2 d-block">
                                                <i class="isax isax-shield-tick text-success me-1"></i>
                                                Your card details are secured by Stripe.
                                            </small>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center justify-content-start gap-2">
                                                <i class="fab fa-cc-visa text-primary fs-4"></i>
                                                <i class="fab fa-cc-mastercard text-danger fs-4"></i>
                                                <i class="fab fa-cc-amex text-info fs-4"></i>
                                                <i class="fab fa-cc-discover text-warning fs-4"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Flutterwave -->
                                @if($enabledGateways->where('name', 'flutterwave')->count() > 0)
                                <div id="flutterwave-details" style="display: {{ $firstGateway && $firstGateway->name === 'flutterwave' ? 'block' : 'none' }};">
                                    <h6 class="mb-3"><i class="isax isax-card me-2"></i>Flutterwave Payment</h6>
                                    <div class="alert alert-light border text-center py-4">
                                        <img src="https://flutterwave.com/images/logo/full.svg" alt="Flutterwave" style="height: 40px;" class="mb-3">
                                        <p class="mb-2">Pay securely with Flutterwave</p>
                                        <p class="text-muted fs-12 mb-3">Card, Mobile Money, Bank Transfer & more</p>
                                        <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                            <i class="fab fa-cc-visa text-primary fs-4"></i>
                                            <i class="fab fa-cc-mastercard text-danger fs-4"></i>
                                            <span class="badge bg-success-subtle text-success">M-Pesa</span>
                                            <span class="badge bg-info-subtle text-info">Bank</span>
                                        </div>
                                        <small class="text-muted">You'll be redirected to Flutterwave's secure checkout</small>
                                    </div>
                                </div>
                                @endif

                                <!-- M-Pesa Details -->
                                @if($enabledGateways->where('name', 'mpesa')->count() > 0)
                                <div id="mpesa-details" style="display: {{ $firstGateway && $firstGateway->name === 'mpesa' ? 'block' : 'none' }};">
                                    <h6 class="mb-3"><i class="isax isax-mobile me-2"></i>M-Pesa Payment</h6>
                                    
                                    @if(!$isKes)
                                    <div class="alert alert-info py-2 mb-3">
                                        <small>
                                            <i class="isax isax-info-circle me-1"></i>
                                            <strong>M-Pesa processes in KES only</strong><br>
                                            {{ $currencySymbol }}{{ number_format($totalAmount) }} {{ $currencyCode }} 
                                            ≈ <strong>KSh {{ number_format($kesAmount) }}</strong>
                                            <span class="text-muted">(Rate: 1 {{ $currencyCode }} = {{ number_format($kesRate, 2) }} KES)</span>
                                        </small>
                                    </div>
                                    @endif
                                    
                                    <div id="mpesa-step-phone">
                                        <div class="mb-3">
                                            <label class="form-label">M-Pesa Phone Number</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white">+254</span>
                                                <input type="tel" class="form-control" id="mpesa-phone" name="mpesa_phone"
                                                       placeholder="7XX XXX XXX" maxlength="9" pattern="[0-9]{9}">
                                            </div>
                                            <small class="text-muted">Enter your Safaricom M-Pesa number</small>
                                        </div>
                                        <button type="button" class="btn btn-success w-100" id="mpesa-send-stk">
                                            <i class="isax isax-send-2 me-2"></i>Pay KSh {{ number_format($kesAmount) }} via M-Pesa
                                        </button>
                                        <input type="hidden" id="mpesa-kes-amount" value="{{ $kesAmount }}">
                                    </div>
                                    
                                    <div id="mpesa-step-waiting" style="display: none;">
                                        <div class="text-center py-4">
                                            <div class="spinner-border text-success mb-3" role="status" style="width: 3rem; height: 3rem;"></div>
                                            <h6 class="mb-2">STK Push Sent!</h6>
                                            <p class="text-muted mb-2">Check your phone for the M-Pesa prompt</p>
                                            <p class="fs-14 mb-3"><i class="isax isax-mobile me-1"></i><span id="mpesa-display-phone"></span></p>
                                            <div class="alert alert-warning py-2 mb-3">
                                                <small><i class="isax isax-info-circle me-1"></i>Enter your M-Pesa PIN on your phone to complete payment</small>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-center mb-3">
                                                <span class="text-muted me-2">Time remaining:</span>
                                                <span id="mpesa-timer" class="fw-bold text-danger">120</span>
                                                <span class="text-muted ms-1">seconds</span>
                                            </div>
                                            <div class="progress mb-3" style="height: 6px;">
                                                <div class="progress-bar bg-success" id="mpesa-progress" role="progressbar" style="width: 100%"></div>
                                            </div>
                                            <input type="hidden" id="mpesa-checkout-id" name="mpesa_checkout_id">
                                        </div>
                                    </div>
                                    
                                    <div id="mpesa-step-complete" style="display: none;">
                                        <div class="text-center py-4">
                                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle mb-3" style="width: 60px; height: 60px;">
                                                <i class="isax isax-tick-circle text-success fs-28"></i>
                                            </div>
                                            <h6 class="mb-2 text-success">Payment Received!</h6>
                                            <p class="text-muted mb-1">M-Pesa Transaction ID:</p>
                                            <p class="fw-bold mb-3" id="mpesa-transaction-id">-</p>
                                            <input type="hidden" id="mpesa-confirmed" name="mpesa_confirmed" value="0">
                                        </div>
                                    </div>
                                    
                                    <div id="mpesa-step-failed" style="display: none;">
                                        <div class="text-center py-4">
                                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle mb-3" style="width: 60px; height: 60px;">
                                                <i class="isax isax-close-circle text-danger fs-28"></i>
                                            </div>
                                            <h6 class="mb-2 text-danger" id="mpesa-error-title">Payment Not Completed</h6>
                                            <p class="text-muted mb-3" id="mpesa-error-message">The payment was not completed. Please try again.</p>
                                            <button type="button" class="btn btn-outline-success" id="mpesa-retry">
                                                <i class="isax isax-refresh me-2"></i>Try Again
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- PayPal -->
                                @if($enabledGateways->where('name', 'paypal')->count() > 0)
                                <div id="paypal-details" style="display: {{ $firstGateway && $firstGateway->name === 'paypal' ? 'block' : 'none' }};">
                                    <h6 class="mb-3"><i class="fab fa-paypal me-2"></i>PayPal Payment</h6>
                                    <div class="alert alert-light border text-center py-4">
                                        <i class="fab fa-paypal text-primary fs-40 mb-3 d-block"></i>
                                        <p class="mb-0">You will be redirected to PayPal to complete your payment securely.</p>
                                        <p class="text-muted fs-12 mt-2 mb-0">Click the button below to proceed to PayPal checkout.</p>
                                    </div>
                                </div>
                                @endif

                                <!-- Bank Transfer -->
                                @if($enabledGateways->where('name', 'bank_transfer')->count() > 0)
                                <div id="bank-details" style="display: {{ $firstGateway && $firstGateway->name === 'bank_transfer' ? 'block' : 'none' }};">
                                    <h6 class="mb-3"><i class="isax isax-bank me-2"></i>Bank Transfer</h6>
                                    <div class="alert alert-light border">
                                        <p class="mb-2">Please transfer the total amount to:</p>
                                        <ul class="mb-3">
                                            <li>Bank: <strong>{{ \App\Models\Setting::getValue('bank_name', 'International Bank') }}</strong></li>
                                            <li>Account Name: <strong>{{ \App\Models\Setting::getValue('account_name', \App\Models\Setting::getValue('company_name', 'MilesTour Travel Ltd')) }}</strong></li>
                                            <li>Account Number: <strong>{{ \App\Models\Setting::getValue('account_number', '1234567890') }}</strong></li>
                                            <li>SWIFT/BIC: <strong>{{ \App\Models\Setting::getValue('swift_code', \App\Models\Setting::getValue('ifsc_code', 'INTLXXXX')) }}</strong></li>
                                            @if(\App\Models\Setting::getValue('branch_code'))
                                            <li>Branch Code: <strong>{{ \App\Models\Setting::getValue('branch_code') }}</strong></li>
                                            @endif
                                            <li>Reference: <strong>{{ $bookingRef }}</strong></li>
                                        </ul>
                                        <p class="mb-0 text-muted fs-12">
                                            <i class="isax isax-warning-2 me-1"></i>
                                            Your booking will be confirmed once payment is received (1-3 business days)
                                        </p>
                                    </div>
                                </div>
                                @endif

                                <!-- Security Info -->
                                <div class="bg-light rounded-3 p-3 mb-4">
                                    <div class="d-flex align-items-center">
                                        <i class="isax isax-shield-tick text-success fs-28 me-3"></i>
                                        <div>
                                            <h6 class="mb-1">Your payment is secure</h6>
                                            <p class="mb-0 fs-12 text-muted">All transactions are encrypted with 256-bit SSL security</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-primary btn-lg w-100" id="submit-btn">
                                    <i class="isax isax-card me-2"></i>
                                    <span class="btn-text">Confirm & Pay {{ $currencySymbol }}{{ number_format($totalAmount, 2) }}</span>
                                    <span class="btn-loading d-none">
                                        <span class="spinner-border spinner-border-sm me-2"></span>Processing...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Right Column - Order Summary -->
                <div class="col-xl-4">
                    <div class="sticky-sidebar">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0"><i class="isax isax-receipt me-2 text-primary"></i>Order Summary</h5>
                            </div>
                            <div class="card-body">
                                <!-- Tour Info -->
                                <div class="mb-3">
                                    <img src="{{ $tour['image'] ?? ($tour['images'][0] ?? asset('build/img/tours/tours-07.jpg')) }}" alt="{{ $tour['title'] ?? $tour['name'] ?? 'Tour' }}" class="img-fluid rounded mb-3" style="width: 100%; height: 150px; object-fit: cover;">
                                    <h6 class="mb-1">{{ $tour['title'] ?? $tour['name'] ?? 'Tour Package' }}</h6>
                                    @if(isset($tour['location']) || isset($tour['destination']))
                                    <p class="fs-12 text-muted mb-1">
                                        <i class="isax isax-location5 me-1"></i>{{ $tour['location'] ?? $tour['destination'] }}
                                    </p>
                                    @endif
                                    @if(isset($tour['duration']))
                                    <p class="fs-12 text-muted mb-1">
                                        <i class="isax isax-clock me-1"></i>{{ $tour['duration'] }}
                                    </p>
                                    @endif
                                    @if(isset($tour['rating']) && $tour['rating'] > 0)
                                    <p class="fs-12 text-muted mb-0">
                                        <span class="text-warning"><i class="fas fa-star"></i></span>
                                        {{ number_format($tour['rating'], 1) }} ({{ $tour['reviews_count'] ?? 0 }} reviews)
                                    </p>
                                    @endif
                                </div>

                                <hr>

                                <!-- Booking Details -->
                                <h6 class="text-primary mb-3 fs-14"><i class="isax isax-calendar me-1"></i> Booking Details</h6>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted fs-14">Tour Date</span>
                                    <span class="fs-14">{{ $startDate ? date('d M Y', strtotime($startDate)) : 'TBD' }}</span>
                                </div>
                                @if($endDate)
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted fs-14">Return Date</span>
                                    <span class="fs-14">{{ date('d M Y', strtotime($endDate)) }}</span>
                                </div>
                                @endif
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted fs-14">Adults</span>
                                    <span class="fs-14">{{ session('tour_adults', 2) }}</span>
                                </div>
                                @if(session('tour_children', 0) > 0)
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted fs-14">Children (2-12)</span>
                                    <span class="fs-14">{{ session('tour_children', 0) }}</span>
                                </div>
                                @endif
                                @if(session('tour_infants', 0) > 0)
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted fs-14">Infants (0-2)</span>
                                    <span class="fs-14">{{ session('tour_infants', 0) }}</span>
                                </div>
                                @endif

                                <hr>

                                <!-- Price Breakdown -->
                                <h6 class="text-primary mb-3 fs-14"><i class="isax isax-money me-1"></i> Price Breakdown</h6>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted fs-14">{{ $currencySymbol }}{{ number_format($basePrice, 2) }} × {{ $quantity }} travelers</span>
                                    <span class="fs-14">{{ $currencySymbol }}{{ number_format($subtotal, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted fs-14">Service Fee</span>
                                    <span class="fs-14">{{ $currencySymbol }}{{ number_format($serviceFee, 2) }}</span>
                                </div>
                                @if($discount > 0)
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted fs-14">Discount</span>
                                    <span class="fs-14 text-success">-{{ $currencySymbol }}{{ number_format($discount, 2) }}</span>
                                </div>
                                @endif

                                <hr>

                                <!-- Total -->
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-0">Total</h6>
                                    <h5 class="text-primary mb-0">{{ $currencySymbol }}{{ number_format($totalAmount, 2) }}</h5>
                                </div>
                            </div>
                        </div>

                        <!-- Coupon Card -->
                        <div class="card shadow-sm border-0 mt-4">
                            <div class="card-body">
                                <h6 class="mb-3"><i class="isax isax-discount-shape me-2 text-primary"></i>Have a coupon?</h6>
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Enter coupon code" id="coupon-code">
                                    <button class="btn btn-outline-primary" type="button" id="apply-coupon">Apply</button>
                                </div>
                                <div id="coupon-message" class="mt-2"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<!-- Stripe.js -->
<script src="https://js.stripe.com/v3/"></script>
<!-- Flutterwave -->
<script src="https://checkout.flutterwave.com/v3.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Payment method switching
    var cardDetails = document.getElementById('card-details');
    var mpesaDetails = document.getElementById('mpesa-details');
    var paypalDetails = document.getElementById('paypal-details');
    var bankDetails = document.getElementById('bank-details');
    var flutterwaveDetails = document.getElementById('flutterwave-details');
    var submitBtn = document.getElementById('submit-btn');
    
    function switchPaymentMethod(value) {
        if (cardDetails) cardDetails.style.display = 'none';
        if (mpesaDetails) mpesaDetails.style.display = 'none';
        if (paypalDetails) paypalDetails.style.display = 'none';
        if (bankDetails) bankDetails.style.display = 'none';
        if (flutterwaveDetails) flutterwaveDetails.style.display = 'none';
        
        if (submitBtn) submitBtn.style.display = 'block';
        
        if (value === 'card' && cardDetails) {
            cardDetails.style.display = 'block';
        } else if (value === 'mpesa' && mpesaDetails) {
            mpesaDetails.style.display = 'block';
            if (submitBtn) submitBtn.style.display = 'none';
        } else if (value === 'paypal' && paypalDetails) {
            paypalDetails.style.display = 'block';
        } else if (value === 'bank' && bankDetails) {
            bankDetails.style.display = 'block';
        } else if (value === 'flutterwave' && flutterwaveDetails) {
            flutterwaveDetails.style.display = 'block';
        }
    }
    
    document.querySelectorAll('.payment-method-btn').forEach(function(label) {
        label.onclick = function(e) {
            var radioId = this.getAttribute('for');
            var radio = document.getElementById(radioId);
            if (radio) {
                radio.checked = true;
                switchPaymentMethod(radio.value);
            }
        };
    });
    
    document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
        radio.onchange = function() {
            switchPaymentMethod(this.value);
        };
    });

    // Stripe initialization
    var stripePublicKey = '{{ env("STRIPE_KEY", "") }}';
    var stripe = null;
    var cardElement = null;
    var cardErrors = document.getElementById('stripe-card-errors');
    var cardContainer = document.getElementById('stripe-card-element');
    
    if (!stripePublicKey) {
        if (cardContainer) {
            cardContainer.innerHTML = '<div class="text-danger py-2"><i class="isax isax-warning-2 me-1"></i>Card payments not configured. Please contact support or use another payment method.</div>';
        }
    } else if (typeof Stripe !== 'undefined') {
        try {
            stripe = Stripe(stripePublicKey);
            var elements = stripe.elements();
            var style = {
                base: {
                    color: '#32325d',
                    fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                    fontSmoothing: 'antialiased',
                    fontSize: '16px',
                    '::placeholder': { color: '#aab7c4' }
                },
                invalid: { color: '#fa755a', iconColor: '#fa755a' }
            };
            
            if (cardContainer) {
                cardElement = elements.create('card', {style: style});
                cardElement.mount('#stripe-card-element');
                cardElement.on('change', function(event) {
                    if (cardErrors) {
                        cardErrors.textContent = event.error ? event.error.message : '';
                    }
                });
            }
        } catch(e) {
            console.error('Stripe initialization error:', e);
            if (cardContainer) {
                cardContainer.innerHTML = '<div class="text-danger py-2"><i class="isax isax-warning-2 me-1"></i>Failed to initialize card payment.</div>';
            }
        }
    }

    // Form submission
    var form = document.getElementById('tour-booking-form');
    if (form) {
        form.addEventListener('submit', async function(e) {
            var paymentMethod = document.querySelector('input[name="payment_method"]:checked');
            
            // Card payment via Stripe
            if (paymentMethod && paymentMethod.value === 'card' && stripe && cardElement) {
                e.preventDefault();
                
                var btnText = submitBtn.querySelector('.btn-text');
                var btnLoading = submitBtn.querySelector('.btn-loading');
                submitBtn.disabled = true;
                btnText.classList.add('d-none');
                btnLoading.classList.remove('d-none');
                
                try {
                    var totalAmount = {{ $totalAmount ?? 0 }};
                    var bookingRef = '{{ $bookingRef }}';
                    
                    var response = await fetch('{{ route("payment.stripe.create_intent") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            amount: Math.round(totalAmount * 100),
                            currency: '{{ strtolower($currencyCode) }}',
                            booking_id: bookingRef
                        })
                    });
                    
                    var data = await response.json();
                    if (data.error) throw new Error(data.error);
                    
                    var cardHolderName = document.getElementById('card-holder-name');
                    var result = await stripe.confirmCardPayment(data.client_secret, {
                        payment_method: {
                            card: cardElement,
                            billing_details: { name: cardHolderName ? cardHolderName.value : '' }
                        }
                    });
                    
                    if (result.error) throw new Error(result.error.message);
                    
                    if (result.paymentIntent.status === 'succeeded') {
                        var confirmInput = document.createElement('input');
                        confirmInput.type = 'hidden';
                        confirmInput.name = 'stripe_payment_intent';
                        confirmInput.value = result.paymentIntent.id;
                        form.appendChild(confirmInput);
                        form.submit();
                    }
                } catch(error) {
                    console.error('Payment error:', error);
                    if (cardErrors) cardErrors.textContent = error.message || 'Payment failed. Please try again.';
                    submitBtn.disabled = false;
                    btnText.classList.remove('d-none');
                    btnLoading.classList.add('d-none');
                }
            }
            
            // PayPal
            if (paymentMethod && paymentMethod.value === 'paypal') {
                e.preventDefault();
                
                var btnText = submitBtn.querySelector('.btn-text');
                var btnLoading = submitBtn.querySelector('.btn-loading');
                submitBtn.disabled = true;
                btnText.classList.add('d-none');
                btnLoading.classList.remove('d-none');
                
                try {
                    var response = await fetch('{{ route("payment.paypal.create") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            amount: Math.round({{ $totalAmount }} * 100),
                            currency: 'USD',
                            booking_id: '{{ $bookingRef }}',
                            success_url: window.location.origin + '/payment/paypal/return?booking_id={{ $bookingRef }}',
                            cancel_url: window.location.href
                        })
                    });
                    
                    var data = await response.json();
                    if (data.error) throw new Error(data.error);
                    if (data.approve_link) {
                        window.location.href = data.approve_link;
                    } else {
                        throw new Error('No PayPal approval link received');
                    }
                } catch(error) {
                    console.error('PayPal error:', error);
                    alert('Failed to redirect to PayPal: ' + (error.message || 'Please try again.'));
                    submitBtn.disabled = false;
                    btnText.classList.remove('d-none');
                    btnLoading.classList.add('d-none');
                }
            }
            
            // Bank Transfer
            if (paymentMethod && paymentMethod.value === 'bank') {
                var bankInput = document.createElement('input');
                bankInput.type = 'hidden';
                bankInput.name = 'payment_status';
                bankInput.value = 'pending_bank_transfer';
                form.appendChild(bankInput);
            }
        });
    }

    // M-Pesa STK Push
    var mpesaSendBtn = document.getElementById('mpesa-send-stk');
    var mpesaPhone = document.getElementById('mpesa-phone');
    var mpesaStepPhone = document.getElementById('mpesa-step-phone');
    var mpesaStepWaiting = document.getElementById('mpesa-step-waiting');
    var mpesaStepComplete = document.getElementById('mpesa-step-complete');
    var mpesaStepFailed = document.getElementById('mpesa-step-failed');
    var mpesaRetryBtn = document.getElementById('mpesa-retry');
    var mpesaTimer = document.getElementById('mpesa-timer');
    var mpesaProgress = document.getElementById('mpesa-progress');
    var timerInterval, pollInterval;
    
    if (mpesaSendBtn) {
        mpesaSendBtn.addEventListener('click', function() {
            var phone = mpesaPhone.value.replace(/\D/g, '');
            if (phone.length !== 9) {
                alert('Please enter a valid 9-digit phone number');
                return;
            }
            
            var fullPhone = '254' + phone;
            var amount = document.getElementById('mpesa-kes-amount').value;
            var bookingRef = '{{ $bookingRef }}';
            
            mpesaSendBtn.disabled = true;
            mpesaSendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending STK Push...';
            
            fetch('{{ route("mpesa.stk-push") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    phone: fullPhone,
                    amount: amount,
                    booking_reference: bookingRef,
                    account_reference: bookingRef
                })
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    mpesaStepPhone.style.display = 'none';
                    mpesaStepWaiting.style.display = 'block';
                    document.getElementById('mpesa-display-phone').textContent = '+' + fullPhone;
                    document.getElementById('mpesa-checkout-id').value = data.checkout_request_id;
                    startMpesaTimer(120, data.checkout_request_id);
                } else {
                    throw new Error(data.message || 'Failed to initiate M-Pesa payment');
                }
            })
            .catch(function(error) {
                console.error('M-Pesa error:', error);
                alert('Failed to send STK push: ' + error.message);
                mpesaSendBtn.disabled = false;
                mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Pay via M-Pesa';
            });
        });
    }
    
    function startMpesaTimer(seconds, checkoutRequestId) {
        var remaining = seconds;
        mpesaTimer.textContent = remaining;
        mpesaProgress.style.width = '100%';
        
        pollInterval = setInterval(function() {
            checkPaymentStatus(checkoutRequestId, false);
        }, 5000);
        
        timerInterval = setInterval(function() {
            remaining--;
            mpesaTimer.textContent = remaining;
            mpesaProgress.style.width = ((remaining / seconds) * 100) + '%';
            
            if (remaining <= 0) {
                clearInterval(timerInterval);
                clearInterval(pollInterval);
                checkPaymentStatus(checkoutRequestId, true);
            }
        }, 1000);
    }
    
    function checkPaymentStatus(checkoutRequestId, isFinal) {
        fetch('{{ route("mpesa.query") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ checkout_request_id: checkoutRequestId })
        })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success && data.status === 'completed') {
                clearInterval(timerInterval);
                clearInterval(pollInterval);
                mpesaStepWaiting.style.display = 'none';
                mpesaStepComplete.style.display = 'block';
                document.getElementById('mpesa-transaction-id').textContent = data.transaction_id || 'Confirmed';
                document.getElementById('mpesa-confirmed').value = '1';
                if (submitBtn) {
                    submitBtn.style.display = 'block';
                    submitBtn.innerHTML = '<i class="isax isax-tick-circle me-2"></i>Confirm Booking';
                }
            } else if (isFinal || data.status === 'failed' || data.status === 'cancelled') {
                clearInterval(timerInterval);
                clearInterval(pollInterval);
                mpesaStepWaiting.style.display = 'none';
                showMpesaError(
                    data.status === 'cancelled' ? 'Payment Cancelled' : 'Payment Timeout',
                    data.message || 'The payment was not completed within the time limit.'
                );
            }
        })
        .catch(function(error) {
            console.error('Error checking status:', error);
            if (isFinal) {
                showMpesaError('Status Check Failed', 'Could not verify payment. Please check your M-Pesa messages.');
            }
        });
    }
    
    function showMpesaError(title, message) {
        document.getElementById('mpesa-error-title').textContent = title;
        document.getElementById('mpesa-error-message').textContent = message;
        mpesaStepFailed.style.display = 'block';
    }
    
    if (mpesaRetryBtn) {
        mpesaRetryBtn.addEventListener('click', function() {
            mpesaStepFailed.style.display = 'none';
            mpesaStepWaiting.style.display = 'none';
            mpesaStepComplete.style.display = 'none';
            mpesaStepPhone.style.display = 'block';
            mpesaSendBtn.disabled = false;
            mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Pay via M-Pesa';
        });
    }

    // Coupon functionality
    var applyCouponBtn = document.getElementById('apply-coupon');
    var couponCodeInput = document.getElementById('coupon-code');
    var couponMessage = document.getElementById('coupon-message');
    
    if (applyCouponBtn) {
        applyCouponBtn.addEventListener('click', function() {
            var code = couponCodeInput.value.trim();
            if (!code) {
                couponMessage.innerHTML = '<div class="alert alert-warning py-2 fs-12">Please enter a coupon code</div>';
                return;
            }
            
            applyCouponBtn.disabled = true;
            applyCouponBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
            
            fetch('{{ route("tour-booking.validate-coupon") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ code: code, amount: {{ $subtotal }} })
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    couponMessage.innerHTML = '<div class="alert alert-success py-2 fs-12"><i class="isax isax-tick-circle me-1"></i>Coupon applied: ' + data.coupon.formatted_discount + ' off</div>';
                } else {
                    couponMessage.innerHTML = '<div class="alert alert-danger py-2 fs-12"><i class="isax isax-close-circle me-1"></i>' + data.message + '</div>';
                }
            })
            .catch(function(error) {
                couponMessage.innerHTML = '<div class="alert alert-danger py-2 fs-12">Error validating coupon</div>';
            })
            .finally(function() {
                applyCouponBtn.disabled = false;
                applyCouponBtn.innerHTML = 'Apply';
            });
        });
    }
});
</script>
@endpush