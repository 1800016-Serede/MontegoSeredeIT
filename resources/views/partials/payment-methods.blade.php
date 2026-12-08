{{-- 
    Reusable Payment Methods Partial
    Required variables:
    - $bookingRef: Booking reference number
    - $totalAmount: Total amount to pay
    - $currencySymbol: Currency symbol (e.g., $, KSh)
    - $currencyCode: Currency code (e.g., USD, KES)
    - $kesRate: Exchange rate to KES (optional, defaults to 129)
--}}

@php
    $kesExchangeRate = $kesRate ?? 129;
    $isKes = strtoupper($currencyCode ?? 'USD') === 'KES';
    $kesAmount = $isKes ? $totalAmount : round($totalAmount * $kesExchangeRate);
    
    // Get enabled payment gateways from database
    $enabledGateways = \App\Models\PaymentGateway::where(function($q) {
        $q->where('enabled', true)->orWhere('is_active', true);
    })->orderBy('sort_order')->get();
    
    // Map gateways to their display info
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
</style>

<!-- Payment Method Selection -->
@if($enabledGateways->count() > 0)
<h6 class="mb-3"><i class="isax isax-wallet me-2"></i>Select Payment Method</h6>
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

<!-- Credit Card Details (Stripe Elements) -->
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
@endif

<!-- Flutterwave Payment Details -->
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
            <i class="fab fa-cc-amex text-info fs-4"></i>
            <span class="badge bg-success-subtle text-success">M-Pesa</span>
            <span class="badge bg-info-subtle text-info">Bank</span>
        </div>
        <small class="text-muted">You'll be redirected to Flutterwave's secure checkout</small>
    </div>
    <input type="hidden" id="flutterwave-email" name="flutterwave_email" value="">
    <input type="hidden" id="flutterwave-phone" name="flutterwave_phone" value="">
</div>
@endif

<!-- M-Pesa Details -->
@if($enabledGateways->where('name', 'mpesa')->count() > 0)
<div id="mpesa-details" style="display: {{ $firstGateway && $firstGateway->name === 'mpesa' ? 'block' : 'none' }};">
    <h6 class="mb-3"><i class="isax isax-mobile me-2"></i>M-Pesa Payment</h6>
    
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
    
    <!-- Step 2: Waiting for Payment -->
    <div id="mpesa-step-waiting" style="display: none;">
        <div class="text-center py-4">
            <div class="spinner-border text-success mb-3" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <h6 class="mb-2">Payment Request Initiated!</h6>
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
@endif

<!-- PayPal Notice -->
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

<!-- Bank Transfer Notice -->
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
