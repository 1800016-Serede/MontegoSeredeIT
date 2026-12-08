<?php $page="esim";?>
@extends('layout.mainlayout')

@section('content')

    @php
        // Get enabled payment gateways
        $enabledGateways = \App\Models\PaymentGateway::where(function($q) {
            $q->where('enabled', true)->orWhere('is_active', true);
        })->orderBy('sort_order')->get();
        
        $gatewayIcons = [
            'stripe' => ['icon' => 'isax isax-card', 'label' => 'Card', 'value' => 'stripe'],
            'mpesa' => ['icon' => 'isax isax-mobile', 'label' => 'M-Pesa', 'value' => 'mpesa'],
            'paypal' => ['icon' => 'fab fa-paypal', 'label' => 'PayPal', 'value' => 'paypal'],
        ];
        $firstGateway = $enabledGateways->first();
    @endphp

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-01 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Complete Your Purchase</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('esim.index') }}">eSIM</a></li>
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
            <div class="row">
                <!-- Order Summary -->
                <div class="col-lg-4 order-lg-2 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px;">
                        <div class="card-header bg-primary text-white py-3 border-0 rounded-top-4">
                            <h5 class="mb-0"><i class="isax isax-receipt me-2"></i>Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Plan:</span>
                                <strong>{{ $order->bundle_name }}</strong>
                            </div>
                            @if($order->bundle)
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Data:</span>
                                <span>{{ $order->bundle->formatted_data ?? $order->bundle->data_amount_gb . 'GB' }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Validity:</span>
                                <span>{{ $order->bundle->formatted_validity ?? $order->bundle->validity_days . ' Days' }}</span>
                            </div>
                            @endif
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Quantity:</span>
                                <span>{{ $order->quantity }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-0">Total</h6>
                                <h5 class="text-primary mb-0">${{ number_format($order->amount_paid, 2) }}</h5>
                            </div>
                        </div>
                        <div class="card-footer bg-light border-0 rounded-bottom-4">
                            <small class="text-muted">
                                <i class="isax isax-shield-tick me-1 text-success"></i>
                                Secure payment. Your data is protected.
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Form -->
                <div class="col-lg-8 order-lg-1">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-4"><i class="isax isax-card me-2 text-primary"></i>Payment Details</h4>
                            
                            @if(session('error'))
                            <div class="alert alert-danger mb-4">
                                <i class="isax isax-warning-2 me-2"></i>{{ session('error') }}
                            </div>
                            @endif
                            
                            <form action="{{ route('esim.complete-payment', $order) }}" method="POST" id="payment-form">
                                @csrf
                                
                                <!-- Contact Info -->
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-3"><i class="isax isax-user me-2"></i>Contact Information</h6>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Email Address</label>
                                            <input type="email" class="form-control" value="{{ $order->customer_email }}" readonly>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control" 
                                                   value="{{ $order->customer_name ?? auth()->user()->name ?? '' }}"
                                                   placeholder="Enter your name" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Payment Method Selection -->
                                @if($enabledGateways->count() > 0)
                                <div class="mb-4">
                                    <h6 class="mb-3"><i class="isax isax-wallet-2 me-2"></i>Select Payment Method</h6>
                                    <div class="row g-2">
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
                                </div>
                                @else
                                <div class="alert alert-warning">
                                    <i class="isax isax-warning-2 me-2"></i>No payment methods available. Please contact support.
                                </div>
                                @endif
                                
                                <!-- Card Details (Stripe) -->
                                @if($enabledGateways->where('name', 'stripe')->count() > 0)
                                <div id="card-details" class="mb-4" style="display: {{ $firstGateway && $firstGateway->name === 'stripe' ? 'block' : 'none' }};">
                                    <h6 class="mb-3"><i class="isax isax-card-tick me-2"></i>Card Information</h6>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label">Cardholder Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="card_holder" placeholder="Name on card" id="card-holder-name" required>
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
                                
                                <!-- PayPal Details -->
                                @if($enabledGateways->where('name', 'paypal')->count() > 0)
                                <div id="paypal-details" class="mb-4" style="display: {{ $firstGateway && $firstGateway->name === 'paypal' ? 'block' : 'none' }};">
                                    <div class="alert alert-light border text-center py-4">
                                        <i class="fab fa-paypal fs-1 text-primary mb-3 d-block"></i>
                                        <p class="mb-2 fw-semibold">Pay securely with PayPal</p>
                                        <small class="text-muted">You'll be redirected to PayPal's secure checkout</small>
                                    </div>
                                </div>
                                @endif
                                
                                <!-- M-Pesa Details -->
                                @if($enabledGateways->where('name', 'mpesa')->count() > 0)
                                <div id="mpesa-details" class="mb-4" style="display: {{ $firstGateway && $firstGateway->name === 'mpesa' ? 'block' : 'none' }};">
                                    <h6 class="mb-3"><i class="isax isax-mobile me-2"></i>M-Pesa Payment</h6>
                                    
                                    @php
                                        $currencyCode = $order->currency ?? 'USD';
                                        $isKes = strtoupper($currencyCode) === 'KES';
                                        $kesRate = \App\Models\Setting::getValue('kes_exchange_rate', 129);
                                        $kesAmount = $isKes ? $order->amount_paid : round($order->amount_paid * $kesRate);
                                        $currencySymbol = $currencyCode === 'KES' ? 'KSh' : ($currencyCode === 'USD' ? '$' : $currencyCode . ' ');
                                    @endphp
                                    
                                    @if(!$isKes)
                                    <div class="alert alert-info py-2 mb-3">
                                        <small>
                                            <i class="isax isax-info-circle me-1"></i>
                                            <strong>M-Pesa processes in KES only</strong><br>
                                            {{ $currencySymbol }}{{ number_format($order->amount_paid) }} {{ $currencyCode }} 
                                            ≈ <strong>KSh {{ number_format($kesAmount) }}</strong>
                                            <span class="text-muted">(Rate: 1 {{ $currencyCode }} = {{ number_format($kesRate, 2) }} KES)</span>
                                        </small>
                                    </div>
                                    @endif
                                    
                                    <div id="mpesa-step-phone">
                                        <div class="mb-3">
                                            <label class="form-label">M-Pesa Phone Number <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white">+254</span>
                                                <input type="tel" class="form-control" id="mpesa-phone" name="mpesa_phone"
                                                       placeholder="7XX XXX XXX" maxlength="9" pattern="[0-9]{9}" required>
                                            </div>
                                            <small class="text-muted">Enter your Safaricom M-Pesa number</small>
                                        </div>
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
                                                <span id="mpesa-timer" class="fw-bold text-danger">60</span>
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
                                            <h6 class="mb-2 text-danger">Payment Failed</h6>
                                            <p class="text-muted mb-3" id="mpesa-error-message">Transaction was cancelled or timed out</p>
                                            <button type="button" class="btn btn-outline-success" id="mpesa-retry">
                                                <i class="isax isax-refresh me-2"></i>Try Again
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                <!-- Terms -->
                                <div class="mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="terms" required>
                                        <label class="form-check-label" for="terms">
                                            I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Hidden payment reference (would be set by payment processor) -->
                                <input type="hidden" name="payment_reference" id="payment-reference" value="SIM-{{ uniqid() }}">
                                
                                <!-- M-Pesa STK Button (shown only when M-Pesa is selected) -->
                                @if($enabledGateways->where('name', 'mpesa')->count() > 0)
                                <button type="button" class="btn btn-success btn-lg w-100 py-3 mb-3" id="mpesa-send-stk" style="display: none;">
                                    <i class="isax isax-send-2 me-2"></i>Pay KSh {{ number_format($kesAmount ?? 0) }} via M-Pesa
                                </button>
                                <input type="hidden" id="mpesa-kes-amount" value="{{ $kesAmount ?? 0 }}">
                                <input type="hidden" id="mpesa-order-id" value="{{ $order->id }}">
                                @endif
                                
                                <!-- Submit Button (hidden when M-Pesa is selected) -->
                                <button type="submit" class="btn btn-primary btn-lg w-100 py-3" id="submit-btn">
                                    <i class="isax isax-shield-tick me-2"></i>Complete Payment - ${{ number_format($order->amount_paid, 2) }}
                                </button>
                                
                                <div class="text-center mt-3">
                                    <small class="text-muted">
                                        <i class="isax isax-lock-1 me-1"></i>
                                        Your payment is secured with 256-bit SSL encryption
                                    </small>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Security Badges -->
                    <div class="text-center mt-4">
                        <div class="d-flex justify-content-center gap-4 flex-wrap">
                            <div class="d-flex align-items-center text-muted">
                                <i class="isax isax-shield-tick fs-4 me-2 text-success"></i>
                                <small>SSL Encrypted</small>
                            </div>
                            <div class="d-flex align-items-center text-muted">
                                <i class="isax isax-lock fs-4 me-2 text-primary"></i>
                                <small>Secure Payment</small>
                            </div>
                            <div class="d-flex align-items-center text-muted">
                                <i class="isax isax-verify fs-4 me-2 text-info"></i>
                                <small>Money-Back Guarantee</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Terms Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Terms & Conditions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>eSIM Terms of Service</h6>
                    <p>By purchasing an eSIM from our platform, you agree to the following:</p>
                    <ul>
                        <li>The eSIM is for personal use only and cannot be resold.</li>
                        <li>Data plans begin when you first connect to a network in the destination country.</li>
                        <li>Unused data does not roll over after the validity period expires.</li>
                        <li>Refunds are only available for unused eSIMs within 30 days of purchase.</li>
                        <li>You are responsible for ensuring your device is eSIM compatible.</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">I Understand</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('styles')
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
@endpush

<!-- Load Stripe.js before scripts that use it -->
@if($enabledGateways->where('name', 'stripe')->count() > 0)
<script src="https://js.stripe.com/v3/"></script>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Payment method switching
    var cardDetails = document.getElementById('card-details');
    var mpesaDetails = document.getElementById('mpesa-details');
    var paypalDetails = document.getElementById('paypal-details');
    var submitBtn = document.getElementById('submit-btn');
    var mpesaStkBtn = document.getElementById('mpesa-send-stk');
    
    function switchPaymentMethod(value) {
        if (cardDetails) cardDetails.style.display = 'none';
        if (mpesaDetails) mpesaDetails.style.display = 'none';
        if (paypalDetails) paypalDetails.style.display = 'none';
        
        // Show/hide appropriate buttons
        if (submitBtn) submitBtn.style.display = 'block';
        if (mpesaStkBtn) mpesaStkBtn.style.display = 'none';
        
        if (value === 'stripe' && cardDetails) {
            cardDetails.style.display = 'block';
        } else if (value === 'mpesa' && mpesaDetails) {
            mpesaDetails.style.display = 'block';
            if (submitBtn) submitBtn.style.display = 'none';
            if (mpesaStkBtn) mpesaStkBtn.style.display = 'block';
        } else if (value === 'paypal' && paypalDetails) {
            paypalDetails.style.display = 'block';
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
    
    // Initialize first selected payment method
    var checkedRadio = document.querySelector('input[name="payment_method"]:checked');
    if (checkedRadio) {
        switchPaymentMethod(checkedRadio.value);
    }
    
    // ===================================
    // M-PESA STK PUSH INTEGRATION
    // ===================================
    @if($enabledGateways->where('name', 'mpesa')->count() > 0)
    var mpesaSendBtn = document.getElementById('mpesa-send-stk');
    var mpesaPhone = document.getElementById('mpesa-phone');
    var mpesaStepPhone = document.getElementById('mpesa-step-phone');
    var mpesaStepWaiting = document.getElementById('mpesa-step-waiting');
    var mpesaStepComplete = document.getElementById('mpesa-step-complete');
    var mpesaStepFailed = document.getElementById('mpesa-step-failed');
    var mpesaDisplayPhone = document.getElementById('mpesa-display-phone');
    var mpesaTimer = document.getElementById('mpesa-timer');
    var mpesaProgress = document.getElementById('mpesa-progress');
    var mpesaRetryBtn = document.getElementById('mpesa-retry');
    
    var timerInterval = null;
    var pollInterval = null;
    
    // M-Pesa phone formatting
    if (mpesaPhone) {
        mpesaPhone.addEventListener('input', function(e) {
            var value = e.target.value.replace(/\D/g, '');
            e.target.value = value.substring(0, 9);
        });
    }
    
    // M-Pesa Send STK Button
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
            
            // Get order details
            var orderId = document.getElementById('mpesa-order-id').value;
            var kesAmount = document.getElementById('mpesa-kes-amount').value;
            
            // Send STK Push request
            fetch('{{ route("esim.mpesa.stk-push") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    phone: '254' + phone,
                    amount: kesAmount,
                    order_id: orderId
                })
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    document.getElementById('mpesa-checkout-id').value = data.checkout_request_id;
                    mpesaStepPhone.style.display = 'none';
                    mpesaStepWaiting.style.display = 'block';
                    
                    // Reset button (it will be hidden but reset state for next use)
                    mpesaSendBtn.disabled = false;
                    var kesAmount = document.getElementById('mpesa-kes-amount').value;
                    mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Pay KSh ' + Number(kesAmount).toLocaleString() + ' via M-Pesa';
                    
                    startMpesaTimer(60, data.checkout_request_id);
                } else {
                    showMpesaError(data.message || 'Failed to send STK Push. Please try again.');
                    mpesaSendBtn.disabled = false;
                    mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Pay KSh ' + Number(kesAmount).toLocaleString() + ' via M-Pesa';
                }
            })
            .catch(function(error) {
                console.error('Error:', error);
                showMpesaError('Failed to connect. Please try again.');
                mpesaSendBtn.disabled = false;
                var kesAmount = document.getElementById('mpesa-kes-amount').value;
                mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Pay KSh ' + Number(kesAmount).toLocaleString() + ' via M-Pesa';
            });
        });
    }
    
    function startMpesaTimer(seconds, checkoutRequestId) {
        // Clear any existing intervals first
        if (timerInterval) clearInterval(timerInterval);
        if (pollInterval) clearInterval(pollInterval);
        
        var remaining = seconds;
        mpesaTimer.textContent = remaining;
        mpesaProgress.style.width = '100%';
        
        // Poll for payment status every 5 seconds
        pollInterval = setInterval(function() {
            checkMpesaStatus(checkoutRequestId);
        }, 5000);
        
        // Update timer every second
        timerInterval = setInterval(function() {
            remaining--;
            mpesaTimer.textContent = remaining;
            mpesaProgress.style.width = ((remaining / seconds) * 100) + '%';
            
            if (remaining <= 0) {
                clearInterval(timerInterval);
                clearInterval(pollInterval);
                timerInterval = null;
                pollInterval = null;
                checkMpesaStatus(checkoutRequestId, true);
            }
        }, 1000);
    }
    
    function checkMpesaStatus(checkoutRequestId, isFinal) {
        fetch('{{ route("esim.mpesa.query") }}', {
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
                timerInterval = null;
                pollInterval = null;
                mpesaStepWaiting.style.display = 'none';
                mpesaStepComplete.style.display = 'block';
                document.getElementById('mpesa-transaction-id').textContent = data.transaction_id || 'Confirmed';
                document.getElementById('mpesa-confirmed').value = '1';
                
                // Redirect to success page after 2 seconds
                setTimeout(function() {
                    window.location.href = '{{ url("esim/order") }}/' + data.order_id;
                }, 2000);
            } else if (data.status === 'cancelled') {
                // Only stop timer if user explicitly cancelled
                clearInterval(timerInterval);
                clearInterval(pollInterval);
                timerInterval = null;
                pollInterval = null;
                mpesaStepWaiting.style.display = 'none';
                showMpesaError('The payment was cancelled on your phone.');
            } else if (isFinal) {
                // Only show timeout/failed if our timer has actually expired
                clearInterval(timerInterval);
                clearInterval(pollInterval);
                timerInterval = null;
                pollInterval = null;
                mpesaStepWaiting.style.display = 'none';
                var message = data.status === 'failed' 
                    ? (data.message || 'Transaction failed. Please try again.')
                    : 'Transaction timed out. Please try again.';
                showMpesaError(message);
            }
            // If status is 'pending', 'timeout', or anything else but not isFinal, keep waiting
        })
        .catch(function(error) {
            console.error('Error checking status:', error);
            if (isFinal) {
                showMpesaError('Could not verify payment. Please check your M-Pesa messages.');
            }
        });
    }
    
    function showMpesaError(message) {
        mpesaStepFailed.style.display = 'block';
        document.getElementById('mpesa-error-message').textContent = message;
    }
    
    if (mpesaRetryBtn) {
        mpesaRetryBtn.addEventListener('click', function() {
            // Clear any running intervals
            if (timerInterval) clearInterval(timerInterval);
            if (pollInterval) clearInterval(pollInterval);
            timerInterval = null;
            pollInterval = null;
            
            mpesaStepFailed.style.display = 'none';
            mpesaStepWaiting.style.display = 'none';
            mpesaStepComplete.style.display = 'none';
            mpesaStepPhone.style.display = 'block';
            mpesaSendBtn.disabled = false;
            var kesAmount = document.getElementById('mpesa-kes-amount').value;
            mpesaSendBtn.innerHTML = '<i class="isax isax-send-2 me-2"></i>Pay KSh ' + Number(kesAmount).toLocaleString() + ' via M-Pesa';
        });
    }
    @endif
    
    // Stripe initialization
    @if($enabledGateways->where('name', 'stripe')->count() > 0)
    var stripePublicKey = '{{ config("payment_gateways.stripe.publishable_key", env("STRIPE_KEY", "")) }}';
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
    @endif
});
</script>

@endpush
