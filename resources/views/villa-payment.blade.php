<?php $page="stays";?>
@extends('layout.mainlayout')
@section('content')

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
    </style>

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-01 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Complete Payment</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{ url('index') }}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('stays.index') }}">Stays</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('stays.show', $villa) }}">{{ Str::limit($villa->name, 20) }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Payment</li>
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
            
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="isax isax-warning-2 me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="row">

                <!-- Payment Form -->
                <div class="col-xl-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="isax isax-card me-2 text-primary"></i>Payment Details</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('stays.confirm', $villa) }}" method="POST" id="payment-form">
                                @csrf
                                <input type="hidden" name="booking_reference" value="{{ $bookingRef }}">
                                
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
                                <h6 class="mb-3"><i class="isax isax-wallet me-2"></i>Select Payment Method</h6>
                                <div class="row g-2 mb-4">
                                    <div class="col-3">
                                        <input type="radio" class="payment-radio" name="payment_method" id="card" value="card" checked>
                                        <label class="payment-method-btn" for="card">
                                            <i class="isax isax-card me-1"></i>
                                            <span>Card</span>
                                        </label>
                                    </div>
                                    <div class="col-3">
                                        <input type="radio" class="payment-radio" name="payment_method" id="mpesa" value="mpesa">
                                        <label class="payment-method-btn" for="mpesa">
                                            <i class="isax isax-mobile me-1"></i>
                                            <span>M-Pesa</span>
                                        </label>
                                    </div>
                                    <div class="col-3">
                                        <input type="radio" class="payment-radio" name="payment_method" id="paypal" value="paypal">
                                        <label class="payment-method-btn" for="paypal">
                                            <i class="fab fa-paypal me-1"></i>
                                            <span>PayPal</span>
                                        </label>
                                    </div>
                                    <div class="col-3">
                                        <input type="radio" class="payment-radio" name="payment_method" id="bank" value="bank">
                                        <label class="payment-method-btn" for="bank">
                                            <i class="isax isax-bank me-1"></i>
                                            <span>Bank</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Credit Card Details (Stripe Elements) -->
                                <div id="card-details" style="display: block;">
                                    <h6 class="mb-3"><i class="isax isax-card-tick me-2"></i>Card Information</h6>
                                    <div class="row g-3 mb-4">
                                        <div class="col-12">
                                            <label class="form-label">Cardholder Name</label>
                                            <input type="text" class="form-control" name="card_holder" placeholder="Name on card" id="card-holder-name">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Card Details</label>
                                            <!-- Stripe Elements Card Input -->
                                            <div id="stripe-card-element" class="form-control" style="padding: 12px; min-height: 44px;">
                                                <!-- Stripe will inject the card input here -->
                                            </div>
                                            <div id="stripe-card-errors" class="text-danger mt-2 small"></div>
                                            <small class="text-muted mt-2 d-block">
                                                <i class="isax isax-shield-tick text-success me-1"></i>
                                                Your card details are secured by Stripe. We never store your card information.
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
                                
                                <!-- M-Pesa Details -->
                                <div id="mpesa-details" style="display: none;">
                                    <h6 class="mb-3"><i class="isax isax-mobile me-2"></i>M-Pesa Payment</h6>
                                    
                                    @php
                                        $totalAmount = $priceBreakdown['total'] ?? $booking->total_price;
                                        // Use dynamic rate from controller, fallback to 129 if not set
                                        $kesExchangeRate = $kesRate ?? 129;
                                        $isKes = strtoupper($currencyCode) === 'KES';
                                        $kesAmount = $isKes ? $totalAmount : round($totalAmount * $kesExchangeRate);
                                    @endphp
                                    
                                    <!-- Currency Conversion Notice -->
                                    @if(!$isKes)
                                    <div class="alert alert-info py-2 mb-3">
                                        <small>
                                            <i class="isax isax-info-circle me-1"></i>
                                            <strong>M-Pesa processes in KES only</strong><br>
                                            {{ $currencySymbol }}{{ number_format($totalAmount) }} {{ $currencyCode }} 
                                            ≈ <strong>KSh {{ number_format($kesAmount) }}</strong>
                                            <span class="text-muted">(Rate: 1 {{ $currencyCode }} = {{ number_format($kesExchangeRate, 2) }} KES)</span>
                                        </small>
                                    </div>
                                    @endif
                                    
                                    <!-- Step 1: Enter Phone -->
                                    <div id="mpesa-step-phone">
                                        <div class="mb-3">
                                            <label class="form-label">M-Pesa Phone Number</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white">+254</span>
                                                <input type="tel" class="form-control" id="mpesa-phone" 
                                                       placeholder="7XX XXX XXX" maxlength="9" pattern="[0-9]{9}">
                                            </div>
                                            <small class="text-muted">Enter your Safaricom M-Pesa number</small>
                                        </div>
                                        <button type="button" class="btn btn-success w-100" id="mpesa-send-stk">
                                            <i class="isax isax-send-2 me-2"></i>Pay KSh {{ number_format($kesAmount) }} via M-Pesa
                                        </button>
                                        <input type="hidden" id="mpesa-kes-amount" value="{{ $kesAmount }}">
                                    </div>
                                    
                                    <!-- Step 2: Waiting for Payment -->
                                    <div id="mpesa-step-waiting" style="display: none;">
                                        <div class="text-center py-4">
                                            <div class="spinner-border text-success mb-3" role="status" style="width: 3rem; height: 3rem;">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <h6 class="mb-2">STK Push Sent!</h6>
                                            <p class="text-muted mb-2">Check your phone for the M-Pesa prompt</p>
                                            <p class="fs-14 mb-3">
                                                <i class="isax isax-mobile me-1"></i>
                                                <span id="mpesa-display-phone"></span>
                                            </p>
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
                                    
                                    <!-- Step 3: Payment Complete -->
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
                                    
                                    <!-- Step 4: Payment Failed/Timeout -->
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
                                
                                <!-- PayPal Notice -->
                                <div id="paypal-details" style="display: none;">
                                    <div class="alert alert-light border text-center py-4">
                                        <i class="fab fa-paypal text-primary fs-40 mb-3"></i>
                                        <p class="mb-0">You will be redirected to PayPal to complete your payment securely.</p>
                                    </div>
                                </div>
                                
                                <!-- Bank Transfer Notice -->
                                <div id="bank-details" style="display: none;">
                                    <div class="alert alert-light border">
                                        <h6><i class="isax isax-bank me-2"></i>Bank Transfer Details</h6>
                                        <p class="mb-2">Please transfer the total amount to:</p>
                                        <ul class="mb-0">
                                            <li>Bank: <strong>{{ \App\Models\Setting::getValue('bank_name', 'International Bank') }}</strong></li>
                                            <li>Account Name: <strong>{{ \App\Models\Setting::getValue('account_name', \App\Models\Setting::getValue('company_name', 'MilesTour Travel Ltd')) }}</strong></li>
                                            <li>Account Number: <strong>{{ \App\Models\Setting::getValue('account_number', '1234567890') }}</strong></li>
                                            <li>SWIFT/BIC: <strong>{{ \App\Models\Setting::getValue('swift_code', \App\Models\Setting::getValue('ifsc_code', 'INTLXXXX')) }}</strong></li>
                                            @if(\App\Models\Setting::getValue('branch_code'))
                                            <li>Branch Code: <strong>{{ \App\Models\Setting::getValue('branch_code') }}</strong></li>
                                            @endif
                                            <li>Reference: <strong>{{ $bookingRef }}</strong></li>
                                        </ul>
                                        <p class="mt-3 mb-0 text-muted fs-12">
                                            <i class="isax isax-warning-2 me-1"></i>
                                            Your booking will be confirmed once payment is received (1-3 business days)
                                        </p>
                                    </div>
                                </div>
                                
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
                                
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="isax isax-tick-circle me-2"></i>Pay {{ $currencySymbol }}{{ number_format($priceBreakdown['total'] ?? $booking->total_price) }}
                                </button>
                                
                                <p class="text-center text-muted fs-12 mt-3">
                                    By completing this payment, you agree to our <a href="#">Terms of Service</a>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary Sidebar -->
                <div class="col-xl-4">
                    <div class="card shadow-sm border-0 sticky-sidebar">
                        <div class="card-body">
                            <!-- Property Preview -->
                            <div class="d-flex mb-4">
                                @php
                                    $images = $villa->images;
                                    if (is_string($images)) {
                                        $images = json_decode($images, true);
                                    }
                                    $firstImage = is_array($images) && !empty($images) ? $images[0] : null;
                                @endphp
                                <div class="flex-shrink-0 me-3">
                                    @if($firstImage)
                                        <img src="{{ $firstImage }}" alt="{{ $villa->name }}" 
                                             class="rounded-3" style="width: 100px; height: 80px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" 
                                             style="width: 100px; height: 80px;">
                                            <i class="isax isax-image text-muted fs-24"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ Str::limit($villa->name, 30) }}</h6>
                                    <p class="fs-12 text-muted mb-1">
                                        <i class="isax isax-location me-1"></i>
                                        {{ $villa->city }}, {{ $villa->country }}
                                    </p>
                                    <div class="d-flex align-items-center">
                                        <i class="isax isax-star-15 text-warning me-1"></i>
                                        <span class="fs-12">{{ number_format($villa->rating ?? 0, 1) }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <!-- Booking Details -->
                            <h6 class="mb-3">Booking Summary</h6>
                            <div class="d-flex justify-content-between mb-2 fs-14">
                                <span class="text-muted">Check-in</span>
                                <span>{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 fs-14">
                                <span class="text-muted">Check-out</span>
                                <span>{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 fs-14">
                                <span class="text-muted">Guests</span>
                                <span>{{ $details['guests'] ?? 1 }}</span>
                            </div>
                            
                            <hr>
                            
                            <!-- Price Breakdown -->
                            <h6 class="mb-3">Price Details</h6>
                            @if(!empty($priceBreakdown))
                            <div class="d-flex justify-content-between mb-2 fs-14">
                                <span>{{ $currencySymbol }}{{ number_format($priceBreakdown['per_night'] ?? 0) }} × {{ $priceBreakdown['nights'] ?? 1 }} nights</span>
                                <span>{{ $currencySymbol }}{{ number_format($priceBreakdown['subtotal'] ?? 0) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 fs-14 text-muted">
                                <span>Cleaning fee</span>
                                <span>{{ $currencySymbol }}{{ number_format($priceBreakdown['cleaning_fee'] ?? 0) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 fs-14 text-muted">
                                <span>Service fee</span>
                                <span>{{ $currencySymbol }}{{ number_format($priceBreakdown['service_fee'] ?? 0) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 fs-14 text-muted">
                                <span>Taxes</span>
                                <span>{{ $currencySymbol }}{{ number_format($priceBreakdown['taxes'] ?? 0) }}</span>
                            </div>
                            @endif
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-0">
                                <strong>Total ({{ $currencyCode }})</strong>
                                <strong class="text-primary fs-18">{{ $currencySymbol }}{{ number_format($priceBreakdown['total'] ?? $booking->total_price) }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- Stripe.js for card payments -->
    <script src="https://js.stripe.com/v3/"></script>

    <!-- Payment Method Switching Script -->
    <script>
    (function() {
        function initPaymentMethods() {
            var cardDetails = document.getElementById('card-details');
            var mpesaDetails = document.getElementById('mpesa-details');
            var paypalDetails = document.getElementById('paypal-details');
            var bankDetails = document.getElementById('bank-details');
            var submitBtn = document.querySelector('button[type="submit"]');
            
            function switchPaymentMethod(value) {
                // Hide all payment details
                if (cardDetails) cardDetails.style.display = 'none';
                if (mpesaDetails) mpesaDetails.style.display = 'none';
                if (paypalDetails) paypalDetails.style.display = 'none';
                if (bankDetails) bankDetails.style.display = 'none';
                
                // Show submit button by default
                if (submitBtn) submitBtn.style.display = 'block';
                
                // Show selected payment method
                if (value === 'card' && cardDetails) {
                    cardDetails.style.display = 'block';
                } else if (value === 'mpesa' && mpesaDetails) {
                    mpesaDetails.style.display = 'block';
                    if (submitBtn) submitBtn.style.display = 'none';
                } else if (value === 'paypal' && paypalDetails) {
                    paypalDetails.style.display = 'block';
                } else if (value === 'bank' && bankDetails) {
                    bankDetails.style.display = 'block';
                }
            }
            
            // Add click handlers to payment method labels
            var paymentLabels = document.querySelectorAll('.payment-method-btn');
            paymentLabels.forEach(function(label) {
                label.onclick = function(e) {
                    var radioId = this.getAttribute('for');
                    var radio = document.getElementById(radioId);
                    if (radio) {
                        radio.checked = true;
                        switchPaymentMethod(radio.value);
                    }
                };
            });
            
            // Also listen to radio change events
            var radios = document.querySelectorAll('input[name="payment_method"]');
            radios.forEach(function(radio) {
                radio.onchange = function() {
                    switchPaymentMethod(this.value);
                };
            });
        }
        
        // Run on DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initPaymentMethods);
        } else {
            initPaymentMethods();
        }
    })();
    </script>

    <!-- M-Pesa and Form Formatting Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Card number formatting
        var cardNumber = document.getElementById('card-number');
        if (cardNumber) {
            cardNumber.addEventListener('input', function(e) {
                var value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
                var formatted = value.match(/.{1,4}/g);
                e.target.value = formatted ? formatted.join(' ') : value;
            });
        }
        
        // Expiry date formatting
        var expiry = document.getElementById('expiry');
        if (expiry) {
            expiry.addEventListener('input', function(e) {
                var value = e.target.value.replace(/\D/g, '');
                if (value.length >= 2) {
                    value = value.slice(0, 2) + '/' + value.slice(2);
                }
                e.target.value = value;
            });
        }
        
        // M-Pesa phone formatting
        var mpesaPhone = document.getElementById('mpesa-phone');
        if (mpesaPhone) {
            mpesaPhone.addEventListener('input', function(e) {
                var value = e.target.value.replace(/\D/g, '');
                e.target.value = value.substring(0, 9);
            });
        }
        
        // M-Pesa STK Push
        var mpesaSendBtn = document.getElementById('mpesa-send-stk');
        var mpesaStepPhone = document.getElementById('mpesa-step-phone');
        var mpesaStepWaiting = document.getElementById('mpesa-step-waiting');
        var mpesaStepComplete = document.getElementById('mpesa-step-complete');
        var mpesaStepFailed = document.getElementById('mpesa-step-failed');
        var mpesaDisplayPhone = document.getElementById('mpesa-display-phone');
        var mpesaTimer = document.getElementById('mpesa-timer');
        var mpesaProgress = document.getElementById('mpesa-progress');
        var mpesaRetryBtn = document.getElementById('mpesa-retry');
        var submitBtn = document.querySelector('button[type="submit"]');
        
        var timerInterval = null;
        var pollInterval = null;
        
        if (mpesaSendBtn) {
            mpesaSendBtn.addEventListener('click', function() {
                var phone = mpesaPhone.value.trim();
                
                if (phone.length !== 9) {
                    alert('Please enter a valid 9-digit phone number');
                    return;
                }
                
                // Format phone for display
                var formattedPhone = '+254 ' + phone.substring(0, 3) + ' ' + phone.substring(3, 6) + ' ' + phone.substring(6);
                mpesaDisplayPhone.textContent = formattedPhone;
                
                // Show loading on button
                mpesaSendBtn.disabled = true;
                mpesaSendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';
                
                // Send STK Push request
                fetch('{{ route("mpesa.stk-push") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        phone: '254' + phone,
                        amount: document.getElementById('mpesa-kes-amount').value,
                        booking_reference: '{{ $bookingRef }}',
                        account_reference: '{{ $bookingRef }}'
                    })
                })
                .then(function(response) { return response.json(); })
                .then(function(data) {
                    if (data.success) {
                        document.getElementById('mpesa-checkout-id').value = data.checkout_request_id;
                        mpesaStepPhone.style.display = 'none';
                        mpesaStepWaiting.style.display = 'block';
                        startTimer(120, data.checkout_request_id);
                    } else {
                        showMpesaError('Failed to send STK Push', data.message || 'Please try again');
                        mpesaSendBtn.disabled = false;
                        mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Pay via M-Pesa';
                    }
                })
                .catch(function(error) {
                    console.error('Error:', error);
                    showMpesaError('Connection Error', 'Failed to connect. Please try again.');
                    mpesaSendBtn.disabled = false;
                    mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Send STK Push';
                });
            });
        }
        
        function startTimer(seconds, checkoutRequestId) {
            var remaining = seconds;
            mpesaTimer.textContent = remaining;
            mpesaProgress.style.width = '100%';
            
            pollInterval = setInterval(function() {
                checkPaymentStatus(checkoutRequestId);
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
                mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Send STK Push';
            });
        }
        
        // ===============================
        // STRIPE CARD PAYMENT INTEGRATION
        // ===============================
        var stripePublicKey = '{{ env("STRIPE_KEY", "") }}';
        var stripe = null;
        var cardElement = null;
        var cardErrors = document.getElementById('stripe-card-errors');
        var cardContainer = document.getElementById('stripe-card-element');
        
        if (!stripePublicKey) {
            // Show error if Stripe key is not configured
            if (cardContainer) {
                cardContainer.innerHTML = '<div class="text-danger py-2"><i class="isax isax-warning-2 me-1"></i>Card payments not configured. Please contact support or use another payment method.</div>';
            }
            console.warn('Stripe public key not configured. Card payments will not work.');
        } else if (typeof Stripe === 'undefined') {
            // Stripe.js didn't load
            if (cardContainer) {
                cardContainer.innerHTML = '<div class="text-danger py-2"><i class="isax isax-warning-2 me-1"></i>Payment system failed to load. Please refresh the page.</div>';
            }
            console.error('Stripe.js failed to load');
        } else {
            try {
                stripe = Stripe(stripePublicKey);
                var elements = stripe.elements();
                
                // Custom styling for the card element
                var style = {
                    base: {
                        color: '#32325d',
                        fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                        fontSmoothing: 'antialiased',
                        fontSize: '16px',
                        '::placeholder': {
                            color: '#aab7c4'
                        }
                    },
                    invalid: {
                        color: '#fa755a',
                        iconColor: '#fa755a'
                    }
                };
                
                // Create and mount the card element
                if (cardContainer) {
                    cardElement = elements.create('card', {style: style});
                    cardElement.mount('#stripe-card-element');
                    
                    // Handle real-time validation errors
                    cardElement.on('change', function(event) {
                        if (cardErrors) {
                            if (event.error) {
                                cardErrors.textContent = event.error.message;
                            } else {
                                cardErrors.textContent = '';
                            }
                        }
                    });
                    
                    console.log('Stripe card element mounted successfully');
                }
            } catch(e) {
                console.error('Stripe initialization error:', e);
                if (cardContainer) {
                    cardContainer.innerHTML = '<div class="text-danger py-2"><i class="isax isax-warning-2 me-1"></i>Failed to initialize card payment: ' + e.message + '</div>';
                }
            }
        }
        
        // Intercept form submission for card payments
        var form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', async function(e) {
                var paymentMethod = document.querySelector('input[name="payment_method"]:checked');
                
                if (paymentMethod && paymentMethod.value === 'card' && stripe && cardElement) {
                    e.preventDefault();
                    
                    var submitBtn = document.querySelector('button[type="submit"]');
                    var originalBtnText = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
                    
                    try {
                        // Create payment intent
                        var totalAmount = {{ $priceBreakdown['total'] ?? ($booking->total_price ?? 0) }};
                        var bookingRef = '{{ $booking->booking_reference ?? "" }}';
                        
                        var response = await fetch('{{ route("payment.stripe.create_intent") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                amount: Math.round(totalAmount * 100), // Convert to cents
                                currency: 'usd',
                                booking_id: bookingRef
                            })
                        });
                        
                        var data = await response.json();
                        
                        if (data.error) {
                            throw new Error(data.error);
                        }
                        
                        // Confirm card payment
                        var cardHolderName = document.getElementById('card-holder-name');
                        var result = await stripe.confirmCardPayment(data.client_secret, {
                            payment_method: {
                                card: cardElement,
                                billing_details: {
                                    name: cardHolderName ? cardHolderName.value : ''
                                }
                            }
                        });
                        
                        if (result.error) {
                            throw new Error(result.error.message);
                        }
                        
                        if (result.paymentIntent.status === 'succeeded') {
                            // Set payment confirmation in hidden field
                            var confirmInput = document.createElement('input');
                            confirmInput.type = 'hidden';
                            confirmInput.name = 'stripe_payment_intent';
                            confirmInput.value = result.paymentIntent.id;
                            form.appendChild(confirmInput);
                            
                            // Submit the form
                            form.submit();
                        }
                    } catch(error) {
                        console.error('Payment error:', error);
                        if (cardErrors) {
                            cardErrors.textContent = error.message || 'Payment failed. Please try again.';
                        }
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnText;
                    }
                }
                
                // PayPal handling
                if (paymentMethod && paymentMethod.value === 'paypal') {
                    e.preventDefault();
                    
                    var submitBtn = document.querySelector('button[type="submit"]');
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Redirecting to PayPal...';
                    
                    try {
                        var totalAmount = {{ $priceBreakdown['total'] ?? ($booking->total_price ?? 0) }};
                        var bookingRef = '{{ $booking->booking_reference ?? "" }}';
                        
                        var response = await fetch('{{ route("payment.paypal.create") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                amount: Math.round(totalAmount * 100), // Convert to cents
                                currency: 'USD',
                                booking_id: bookingRef,
                                success_url: window.location.origin + '/payment/paypal/return?booking_id=' + bookingRef,
                                cancel_url: window.location.href
                            })
                        });
                        
                        var data = await response.json();
                        
                        if (data.error) {
                            throw new Error(data.error);
                        }
                        
                        if (data.approve_link) {
                            window.location.href = data.approve_link;
                        } else {
                            throw new Error('No PayPal approval link received');
                        }
                    } catch(error) {
                        console.error('PayPal error:', error);
                        alert('Failed to redirect to PayPal: ' + (error.message || 'Please try again.'));
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="isax isax-card me-2"></i>Confirm & Pay';
                    }
                }
                
                // Bank transfer - just submit the form with payment method
                if (paymentMethod && paymentMethod.value === 'bank') {
                    // Set a hidden field to indicate bank transfer pending
                    var bankInput = document.createElement('input');
                    bankInput.type = 'hidden';
                    bankInput.name = 'payment_status';
                    bankInput.value = 'pending_bank_transfer';
                    form.appendChild(bankInput);
                }
            });
        }
    });
    </script>

    <style>
    .sticky-sidebar {
        position: sticky;
        top: 100px;
    }
    </style>

@endsection
