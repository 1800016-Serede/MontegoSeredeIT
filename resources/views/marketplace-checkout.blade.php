@extends('layout.mainlayout')

@push('styles')
<link rel="stylesheet" href="{{ asset('nexa-assets/css/vendors.css') }}">
<link rel="stylesheet" href="{{ asset('nexa-assets/css/aiz-core.css') }}">
<link rel="stylesheet" href="{{ asset('nexa-assets/css/custom-style.css') }}">
<style>
.mp-checkout-page{ background:#f5f5f8; padding-top:90px; padding-bottom:60px; min-height:80vh; }

/* ── Two-column layout ── */
.mp-checkout-layout {
    display: flex;
    align-items: flex-start;
    gap: 24px;
}
.mp-checkout-left {
    flex: 0 0 calc(66.666% - 12px);
    min-width: 0;
}
.mp-checkout-right {
    flex: 0 0 calc(33.333% - 12px);
    min-width: 0;
    position: sticky;
    top: 90px;
}
@media (max-width: 767px) {
    .mp-checkout-layout { flex-direction: column; }
    .mp-checkout-left,
    .mp-checkout-right { flex: 0 0 100%; width: 100%; }
    .mp-checkout-right { position: static; }
}

/* ── Accordion card ── */
.checkout-card{ border:1px solid #e8e8e8; border-radius:0; background:#fff; margin-bottom:2rem; box-shadow:none; }
.checkout-card .card-header{
    display:flex; align-items:center; justify-content:space-between;
    padding:16px 20px; cursor:pointer; background:#fff; border-bottom:0;
}
.checkout-card .card-header .section-title{ display:flex; align-items:center; gap:8px; }
.checkout-card .card-header svg *{ transition:fill .2s; }
.checkout-card .card-header.done svg *{ fill:#15a405 !important; }
.checkout-card .card-body{ padding:20px; }

/* ── aiz-megabox ── */
.aiz-megabox{ display:block; cursor:pointer; margin-bottom:12px; }
.aiz-megabox input[type=radio]{ display:none; }
.aiz-megabox-elem{
    display:flex; align-items:center; justify-content:space-between;
    border:1px solid #dfdfe6; padding:12px 16px; transition:.15s; background:#fff;
}
.aiz-megabox input:checked + .aiz-megabox-elem{
    border-color:var(--primary,#d43533); background:#fff8f8;
}
.aiz-rounded-check{
    width:18px; height:18px; border:2px solid #dfdfe6; border-radius:50%; flex-shrink:0; transition:.15s;
    display:inline-flex; align-items:center; justify-content:center;
}
.aiz-megabox input:checked + .aiz-megabox-elem .aiz-rounded-check{
    border-color:var(--primary,#d43533); background:var(--primary,#d43533);
}
.aiz-megabox input:checked + .aiz-megabox-elem .aiz-rounded-check::after{
    content:''; width:6px; height:6px; background:#fff; border-radius:50%;
}

/* ── aiz-checkbox ── */
.aiz-checkbox{ display:inline-flex; align-items:center; gap:8px; cursor:pointer; user-select:none; }
.aiz-checkbox input[type=checkbox]{ display:none; }
.aiz-square-check{
    width:18px; height:18px; border:2px solid #dfdfe6; border-radius:3px; flex-shrink:0;
    display:inline-flex; align-items:center; justify-content:center; transition:.15s; background:#fff;
}
.aiz-checkbox input:checked ~ .aiz-square-check{ background:var(--primary,#d43533); border-color:var(--primary,#d43533); }
.aiz-checkbox input:checked ~ .aiz-square-check::after{
    content:''; width:4px; height:8px; border:2px solid #fff; border-top:0; border-left:0;
    transform:rotate(45deg) translateY(-1px);
}

/* ── Summary card ── */
.mp-order-summary{ background:#fff; border:1px solid #e8e8e8; border-radius:0; }
.mp-order-summary .card-header{ background:#fff; border-bottom:0; padding:16px 16px 4px; }
.mp-order-summary .card-body{ padding:8px 16px 20px; }
.summary-stat{ display:flex; align-items:center; justify-content:space-between; padding:8px; }
.summary-table th,.summary-table td{ font-size:14px; padding:6px 0; border-top:0 !important; color:#292933; }
.summary-table th{ font-weight:400; }
.summary-table .total th{ font-weight:700; text-transform:uppercase; padding-top:12px; font-size:14px; }
.summary-table .total td{ font-weight:700; font-size:16px; color:var(--primary,#d43533); padding-top:12px; }

/* ── Delivery options ── */
.delivery-radio-group{ display:flex; flex-wrap:wrap; gap:8px; }
.delivery-option{ display:inline-flex; }
.delivery-option input[type=radio]{ display:none; }
.delivery-option label{
    border:1px solid #dfdfe6; padding:8px 16px; font-size:14px; cursor:pointer;
    border-radius:4px; transition:.15s; background:#fff; display:inline-flex; align-items:center; gap:6px;
}
.delivery-option input:checked + label{ border-color:var(--primary,#d43533); background:#fff8f8; color:var(--primary,#d43533); font-weight:600; }

/* ── Payment method tiles ── */
.payment-tile{ display:block; cursor:pointer; }
.payment-tile input[type=radio]{ display:none; }
.payment-tile-inner{
    border:2px solid #dfdfe6; border-radius:4px; padding:12px; display:flex;
    align-items:center; justify-content:space-between; transition:.15s; background:#fff;
}
.payment-tile input:checked + .payment-tile-inner{ border-color:var(--primary,#d43533); background:#fff8f8; }
.payment-tile-inner .tile-img{ width:70px; height:40px; object-fit:contain; }

/* ── Complete Order button ── */
.btn-complete-order{
    background:var(--primary,#d43533); color:#fff; border:0; border-radius:0;
    font-size:14px; font-weight:700; padding:14px 32px; transition:.2s;
}
.btn-complete-order:hover{ opacity:.85; color:#fff; }
.btn-complete-order:disabled{ opacity:.6; cursor:not-allowed; }

/* ── loading bar ── */
.loading-bar{ height:4px; background:#e8e8e8; border-radius:4px; overflow:hidden; position:relative; margin:12px auto 0; }
.loading-bar::after{ content:''; position:absolute; left:-40%; width:40%; height:100%;
    background:var(--primary,#d43533); border-radius:4px; animation:loadbar 1.4s ease-in-out infinite; }
@keyframes loadbar{ 0%{left:-40%}100%{left:100%} }

/* ── Address box ── */
.address-box{ border:1px solid #e8e8e8; padding:16px; margin-bottom:12px; }
.address-box.selected{ border-color:var(--primary,#d43533); }

/* ── M-Pesa status box ── */
.mpesa-status-box{
    border-radius:8px; padding:20px; text-align:center;
}
.mpesa-status-box.pending{
    background:#f0fdf4; border:1px solid #bbf7d0;
}
.mpesa-status-box.success{
    background:#f0fdf4; border:1px solid #86efac;
}
.mpesa-status-box.cancelled{
    background:#fff7ed; border:1px solid #fed7aa;
}
.mpesa-status-box.failed{
    background:#fef2f2; border:1px solid #fecaca;
}
.mpesa-status-icon{
    width:52px; height:52px; border-radius:50%; display:flex; align-items:center;
    justify-content:center; margin:0 auto 12px;
}
.mpesa-status-icon.pending  { background:#dcfce7; }
.mpesa-status-icon.success  { background:#dcfce7; }
.mpesa-status-icon.cancelled{ background:#ffedd5; }
.mpesa-status-icon.failed   { background:#fee2e2; }
.mpesa-dots span{
    display:inline-block; width:6px; height:6px; border-radius:50%;
    background:#4caf50; margin:0 2px;
    animation:mpDot 1.2s ease-in-out infinite;
}
.mpesa-dots span:nth-child(2){ animation-delay:.2s; }
.mpesa-dots span:nth-child(3){ animation-delay:.4s; }
@keyframes mpDot{ 0%,80%,100%{transform:scale(0)}40%{transform:scale(1)} }
</style>
@endpush

@section('content')
<div class="mp-checkout-page">
<div class="container">

    {{-- breadcrumb --}}
    <nav class="mb-3">
        <ol class="breadcrumb bg-transparent p-0 m-0" style="font-size:12px;">
            <li class="breadcrumb-item"><a href="{{ route('marketplace') }}" class="text-secondary">Marketplace</a></li>
            <li class="breadcrumb-item"><a href="{{ route('marketplace.cart') }}" class="text-secondary">Cart</a></li>
            <li class="breadcrumb-item active text-dark">Checkout</li>
        </ol>
    </nav>

    {{-- ── Two-column layout ── --}}
    <div class="mp-checkout-layout">

        {{-- ══════════════════════════════════════
             LEFT COLUMN — accordion sections
        ══════════════════════════════════════ --}}
        <div class="mp-checkout-left">
        <form id="mp-checkout-form" onsubmit="return false;">
        <div id="mp-checkout-accordion">

            {{-- ═══════════════════════════════════════
                 SECTION 1 — Shipping Info
            ═══════════════════════════════════════ --}}
            <div class="checkout-card">
                <div class="card-header" id="hd-shipping" onclick="mpToggle('sec-shipping','hd-shipping')">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                            <path d="M58,48A10,10,0,1,0,68,58,10,10,0,0,0,58,48ZM56.457,61.543a.663.663,0,0,1-.423.212.693.693,0,0,1-.428-.216l-2.692-2.692.856-.856,2.269,2.269,6-6.043.841.87Z" transform="translate(-48 -48)" fill="#9d9da6"/>
                        </svg>
                        <span class="fs-19 fw-700">Shipping Info</span>
                    </div>
                    <i class="las la-angle-down fs-18" id="ico-shipping"></i>
                </div>
                <div id="sec-shipping" class="card-body">

                    {{-- address tabs --}}
                    <ul class="nav border-0 mb-3" style="gap:24px;">
                        <li><a href="#" class="fs-14 fw-700 pb-1 text-dark border-bottom-2" style="border-bottom:2px solid var(--primary,#d43533);text-decoration:none;">Shipping Address</a></li>
                    </ul>

                    @auth
                    {{-- Logged-in address selection --}}
                    @php
                        // Some environments/models might not have an addresses() relation.
                        // Keep checkout working without hard-crashing.
                        $user = auth()->user();
                        // Prefer marketplace address relation if it exists.
                        // Fallback to flat profile fields used in /my-profile (address, city, phone/email, etc.).
                        $addressesRel = null;
                        if ($user && method_exists($user, 'addresses')) {
                            $addressesRel = $user->addresses();
                        }
                        $firstAddr = $addressesRel ? $addressesRel->first() : null;
                        if (!$firstAddr && $user) {
                            // Create a lightweight object to reuse the template.
                            $firstAddr = (object) [
                                'id' => null,
                                'address' => $user->address ?? null,
                                'city' => $user->city ?? null,
                            ];
                        }
                    @endphp
                    <div id="mp-address-list" class="mb-3">
                        <div class="address-box selected" id="mp-default-addr">
                            <div class="d-flex align-items-start" style="gap:12px;">
                                <div class="aiz-rounded-check flex-shrink-0 mt-1" style="border-color:var(--primary,#d43533);background:var(--primary,#d43533);">
                                    <span style="width:6px;height:6px;background:#fff;border-radius:50%;display:block;"></span>
                                </div>
                                <div>
                                    <p class="mb-0 fs-14 text-dark" id="mp-addr-display">
                                        {{ $firstAddr?->address ?? 'No address saved.' }}
                                        @if($firstAddr)
                                            , {{ $firstAddr->city?->name }}
                                        @endif
                                    </p>
                                    <p class="mb-0 fs-13 text-secondary">{{ $user->phone ?? $user->email }}</p>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="address_id" id="mp-addr-id" value="{{ $firstAddr?->id }}">
                    </div>

                    <div class="d-flex align-items-center justify-content-between flex-wrap mt-3" style="gap:8px;">
                        <div class="form-group form-check px-0 py-1 m-0">
                            <label class="aiz-checkbox m-0">
                                <input type="checkbox" id="use-as-billing" name="same_as_shipping" value="1" checked>
                                <span class="aiz-square-check"></span>
                                <span class="fs-14 fw-400">Use this as billing address</span>
                            </label>
                        </div>
                        <button type="button" class="border-0 bg-transparent fs-13 fw-700 px-0" style="color:#0080fe;"
                            onclick="mpShowAddressModal()">+ Add / Change Address</button>
                    </div>
                    <input type="hidden" name="checkout_type" value="logged">

                    @else
                    {{-- Guest shipping form --}}
                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label class="fs-14 fw-600 text-dark mb-1">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control rounded-0 fs-14" required placeholder="Your full name">
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="fs-14 fw-600 text-dark mb-1">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control rounded-0 fs-14" required placeholder="you@email.com">
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="fs-14 fw-600 text-dark mb-1">Phone <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control rounded-0 fs-14" required placeholder="+1 234 567 890">
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="fs-14 fw-600 text-dark mb-1">Country <span class="text-danger">*</span></label>
                            <select name="country" class="form-control rounded-0 fs-14" required>
                                <option value="">-- Select Country --</option>
                                <option>Kenya</option><option>United States</option><option>United Kingdom</option>
                                <option>Canada</option><option>Australia</option><option>Nigeria</option>
                                <option>Ghana</option><option>South Africa</option><option>Tanzania</option>
                                <option>Uganda</option><option>Rwanda</option><option>Ethiopia</option>
                            </select>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="fs-14 fw-600 text-dark mb-1">City <span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control rounded-0 fs-14" required placeholder="City">
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="fs-14 fw-600 text-dark mb-1">Postal Code</label>
                            <input type="text" name="postal_code" class="form-control rounded-0 fs-14" placeholder="00100">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="fs-14 fw-600 text-dark mb-1">Address <span class="text-danger">*</span></label>
                            <input type="text" name="address" class="form-control rounded-0 fs-14" required placeholder="Street address">
                        </div>
                        <div class="col-12 mb-2">
                            <div class="form-group form-check px-0 py-1 m-0">
                                <label class="aiz-checkbox m-0">
                                    <input type="checkbox" id="sameAsShipping" name="same_as_shipping" value="1">
                                    <span class="aiz-square-check"></span>
                                    <span class="fs-14 fw-400">Use this as billing address</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-2"></div>
                        <div class="col-md-10">
                            <div class="p-2" style="background:#e8f4fd;font-size:14px;">
                                If you have already used the same mail address or phone number before, please
                                <a href="{{ route('login') }}" class="fw-700">Login</a>
                                first to continue
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="checkout_type" value="guest">
                    @endauth

                </div>{{-- end #sec-shipping --}}
            </div>{{-- end .checkout-card (Shipping) --}}

            {{-- ═══════════════════════════════════════
                 SECTION 2 — Delivery Info
            ═══════════════════════════════════════ --}}
            <div class="checkout-card">
                <div class="card-header" id="hd-delivery" onclick="mpToggle('sec-delivery','hd-delivery')">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                            <path d="M58,48A10,10,0,1,0,68,58,10,10,0,0,0,58,48ZM56.457,61.543a.663.663,0,0,1-.423.212.693.693,0,0,1-.428-.216l-2.692-2.692.856-.856,2.269,2.269,6-6.043.841.87Z" transform="translate(-48 -48)" fill="#9d9da6"/>
                        </svg>
                        <span class="fs-19 fw-700">Delivery Info</span>
                    </div>
                    <i class="las la-angle-down fs-18" id="ico-delivery"></i>
                </div>
                <div id="sec-delivery" class="card-body">
                    <div id="mp-delivery-items">
                        {{-- populated by JS from localStorage cart --}}
                    </div>
                    <div class="mt-3">
                        <p class="fs-14 fw-700 text-dark mb-2">Shipping Method</p>
                        <div class="delivery-radio-group">
                            <div class="delivery-option">
                                <input type="radio" name="shipping_method" id="ship-standard" value="home_delivery" checked onchange="mpCalcTotal()">
                                <label for="ship-standard">
                                    <i class="las la-home fs-16"></i> Home Delivery
                                </label>
                            </div>
                            <div class="delivery-option">
                                <input type="radio" name="shipping_method" id="ship-pickup" value="pickup_point" onchange="mpCalcTotal()">
                                <label for="ship-pickup">
                                    <i class="las la-map-marker fs-16"></i> Pickup Point
                                </label>
                            </div>
                        </div>
                        <div id="mp-pickup-field" class="mt-3" style="display:none;">
                            <label class="fs-14 fw-600 mb-1">Select Pickup Point</label>
                            <select name="pickup_point" class="form-control rounded-0 fs-14">
                                <option>Main Warehouse – Nairobi CBD</option>
                                <option>Westlands Branch – Nairobi</option>
                                <option>Mombasa Branch</option>
                            </select>
                        </div>
                    </div>
                </div>{{-- end #sec-delivery --}}
            </div>{{-- end .checkout-card (Delivery) --}}

            {{-- ═══════════════════════════════════════
                 SECTION 3 — Payment
            ═══════════════════════════════════════ --}}
            <div class="checkout-card mb-0">
                <div class="card-header" id="hd-payment" onclick="mpToggle('sec-payment','hd-payment')">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                            <path d="M58,48A10,10,0,1,0,68,58,10,10,0,0,0,58,48ZM56.457,61.543a.663.663,0,0,1-.423.212.693.693,0,0,1-.428-.216l-2.692-2.692.856-.856,2.269,2.269,6-6.043.841.87Z" transform="translate(-48 -48)" fill="#9d9da6"/>
                        </svg>
                        <span class="fs-19 fw-700">Payment</span>
                    </div>
                    <i class="las la-angle-down fs-18" id="ico-payment"></i>
                </div>
                <div id="sec-payment" class="card-body">

                    {{-- Additional info --}}
                    <div class="mb-4">
                        <h3 class="fs-16 fw-700 text-dark mb-2">Any additional info?</h3>
                        <textarea name="additional_info" rows="3" class="form-control rounded-0 fs-14" placeholder="Type your notes here..."></textarea>
                    </div>

                    {{-- Payment options --}}
                    <div class="mb-4">
                        <h3 class="fs-16 fw-700 text-dark mb-3">Select a payment option</h3>
                        <div class="row gutters-10">
                            @php
                                $gateways = \App\Models\PaymentGateway::where(function($q){
                                    $q->where('enabled', true)->orWhere('is_active', true);
                                })->orderBy('sort_order')->get();
                                $gatewayImgs = [
                                    'stripe'       => asset('nexa-assets/img/pay-stripe.svg'),
                                    'paypal'       => asset('nexa-assets/img/pay-paypal.svg'),
                                    'mpesa'        => asset('nexa-assets/img/pay-mpesa.svg'),
                                    'flutterwave'  => asset('nexa-assets/img/pay-flutterwave.svg'),
                                    'bank_transfer'=> asset('nexa-assets/img/pay-bank.svg'),
                                ];
                                $gatewayLabels = [
                                    'stripe'       => 'Credit / Debit Card',
                                    'paypal'       => 'PayPal',
                                    'mpesa'        => 'M-Pesa',
                                    'flutterwave'  => 'Flutterwave',
                                    'bank_transfer'=> 'Bank Transfer',
                                    'cash_on_delivery' => 'Cash on Delivery',
                                ];
                            @endphp

                            @forelse($gateways as $gw)
                            <div class="col-xl-4 col-md-6">
                                <label class="payment-tile d-block mb-3">
                                    <input type="radio" name="payment_option" value="{{ $gw->name }}"
                                        {{ $loop->first ? 'checked' : '' }} onchange="mpPaymentChange(this.value)">
                                    <span class="payment-tile-inner">
                                        <span class="fs-14 fw-400">{{ $gatewayLabels[$gw->name] ?? ucfirst($gw->name) }}</span>
                                        <img src="{{ $gatewayImgs[$gw->name] ?? '' }}" class="tile-img"
                                             onerror="this.style.display='none'">
                                    </span>
                                </label>
                            </div>
                            @empty
                            {{-- fallback payment options --}}
                            <div class="col-xl-4 col-md-6">
                                <label class="payment-tile d-block mb-3">
                                    <input type="radio" name="payment_option" value="card" checked onchange="mpPaymentChange(this.value)">
                                    <span class="payment-tile-inner">
                                        <span class="fs-14 fw-400">Credit / Debit Card</span>
                                        <span class="d-flex" style="gap:4px;">
                                            <i class="fab fa-cc-visa fs-20 text-primary"></i>
                                            <i class="fab fa-cc-mastercard fs-20 text-danger"></i>
                                        </span>
                                    </span>
                                </label>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <label class="payment-tile d-block mb-3">
                                    <input type="radio" name="payment_option" value="mpesa" onchange="mpPaymentChange(this.value)">
                                    <span class="payment-tile-inner">
                                        <span class="fs-14 fw-400">M-Pesa</span>
                                        <span class="fw-700 fs-13" style="color:#4caf50;">M-PESA</span>
                                    </span>
                                </label>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <label class="payment-tile d-block mb-3">
                                    <input type="radio" name="payment_option" value="cash_on_delivery" onchange="mpPaymentChange(this.value)">
                                    <span class="payment-tile-inner">
                                        <span class="fs-14 fw-400">Cash on Delivery</span>
                                        <i class="las la-money-bill-wave fs-24 text-success"></i>
                                    </span>
                                </label>
                            </div>
                            @endforelse

                        </div>

                        {{-- payment-specific fields --}}
                        <div id="mp-card-fields" class="mt-2" style="display:none;">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="fs-14 fw-600">Cardholder Name</label>
                                    <input type="text" name="card_holder" class="form-control rounded-0 fs-14 mt-1" placeholder="Name on card">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="fs-14 fw-600">Card Number</label>
                                    <input type="text" name="card_number" class="form-control rounded-0 fs-14 mt-1" placeholder="1234 5678 9012 3456" maxlength="19">
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="fs-14 fw-600">Expiry</label>
                                    <input type="text" name="card_expiry" class="form-control rounded-0 fs-14 mt-1" placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="fs-14 fw-600">CVV</label>
                                    <input type="text" name="card_cvv" class="form-control rounded-0 fs-14 mt-1" placeholder="123" maxlength="4">
                                </div>
                            </div>
                            <div class="d-flex align-items-center" style="gap:6px;">
                                <i class="fab fa-cc-visa text-primary fs-24"></i>
                                <i class="fab fa-cc-mastercard text-danger fs-24"></i>
                                <i class="fab fa-cc-amex text-info fs-24"></i>
                            </div>
                        </div>

                        {{-- ── M-Pesa fields (phone input + live status) ── --}}
                        <div id="mp-mpesa-fields" class="mt-2" style="display:none;">
                            {{-- Phone entry (shown by default; hidden while waiting) --}}
                            <div id="mpesa-phone-wrap">
                                <label class="fs-14 fw-600">M-Pesa Phone Number</label>
                                <div class="input-group mt-1">
                                    <span class="input-group-text rounded-0 bg-white fs-14">+254</span>
                                    <input type="tel" name="mpesa_phone" id="mpesa-phone-input"
                                        class="form-control rounded-0 fs-14"
                                        placeholder="7XX XXX XXX" maxlength="9"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                </div>
                                <small class="text-muted">An STK push will be sent to this number</small>
                            </div>
                            {{-- Status panel (hidden until STK push sent) --}}
                            <div id="mpesa-status-wrap" style="display:none;"></div>
                        </div>

                        <div id="mp-bank-fields" class="mt-2" style="display:none;">
                            <div class="alert alert-light border fs-14">
                                <p class="mb-1 fw-700">Bank Transfer Details:</p>
                                <ul class="mb-2 ps-3">
                                    <li>Bank: <strong>{{ \App\Models\Setting::getValue('bank_name','International Bank') }}</strong></li>
                                    <li>Account: <strong>{{ \App\Models\Setting::getValue('account_number','XXXXXXXXXX') }}</strong></li>
                                    <li>SWIFT: <strong>{{ \App\Models\Setting::getValue('ifsc_code','XXXXXXXXX') }}</strong></li>
                                    <li>Reference: <strong id="mp-order-ref">MP-{{ strtoupper(substr(md5(time()),0,8)) }}</strong></li>
                                </ul>
                                <small class="text-muted">Order confirmed after payment receipt (1–3 business days)</small>
                            </div>
                        </div>

                    </div>{{-- end payment options --}}

                    {{-- Agree checkbox --}}
                    <div class="pt-2 fs-14 mb-4">
                        <label class="aiz-checkbox">
                            <input type="checkbox" id="mp-agree" required onchange="mpCheckAgree()">
                            <span class="aiz-square-check"></span>
                            <span>I agree to the</span>
                        </label>
                        <a href="{{ route('terms-conditions') }}" class="fw-700 text-dark">terms and conditions</a>,
                        <a href="{{ route('privacy-policy') }}" class="fw-700 text-dark">return policy</a> &amp;
                        <a href="{{ route('privacy-policy') }}" class="fw-700 text-dark">privacy policy</a>
                    </div>

                    <div class="row align-items-center pt-3 mb-4">
                        <div class="col-6">
                            <a href="{{ route('marketplace.cart') }}" class="btn btn-link fs-14 fw-700 px-0 text-dark">
                                <i class="las la-arrow-left fs-16"></i> Return to Cart
                            </a>
                        </div>
                        <div class="col-6 text-right">
                            <button type="button" id="mp-complete-btn" class="btn-complete-order" onclick="mpSubmitOrder(this)" disabled>
                                <span class="btn-text">Complete Order</span>
                                <span class="btn-loader d-none">
                                    <i class="las la-spinner la-spin"></i> Processing...
                                </span>
                            </button>
                        </div>
                    </div>

                </div>{{-- end #sec-payment --}}
            </div>{{-- end .checkout-card (Payment) --}}

        </div>{{-- end #mp-checkout-accordion --}}
        </form>
        </div>{{-- end .mp-checkout-left --}}

        {{-- ══════════════════════════════════════
             RIGHT COLUMN — Order Summary
        ══════════════════════════════════════ --}}
        <div class="mp-checkout-right">
            <div class="mp-order-summary card rounded-0 border">

                <div class="card-header pt-4 pb-1 border-bottom-0">
                    <h3 class="fs-16 fw-700 mb-0">Order Summary</h3>
                </div>
                <div class="card-body pt-2">

                    {{-- Total Products + Total Clubpoint --}}
                    <div class="row gutters-5 mb-2">
                        <div class="col-6">
                            <div class="summary-stat" style="background:var(--primary,#d43533);">
                                <span class="fs-13 text-white">Total Products</span>
                                <span class="fs-13 fw-700 text-white" id="co-stat-products">00</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="summary-stat" style="background:#6c757d;">
                                <span class="fs-13 text-white">Total Clubpoint</span>
                                <span class="fs-13 fw-700 text-white" id="co-stat-points">00</span>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" id="co-sub-val" value="0">

                    {{-- items list --}}
                    <div id="co-items-list" class="mb-2 border-bottom pb-2" style="font-size:13px;max-height:200px;overflow-y:auto;"></div>

                    <table class="table summary-table my-2">
                        <tfoot>
                            <tr><th>Subtotal (<span id="co-sub-count">0</span> Products)</th><td class="text-right" id="co-subtotal">$0.00</td></tr>
                            <tr><th>Tax</th><td class="text-right" id="co-tax">$0.00</td></tr>
                            <tr><th>Shipping</th><td class="text-right" id="co-shipping">Free</td></tr>
                            <tr id="co-coupon-row" style="display:none;">
                                <th class="fw-600" style="color:var(--primary,#d43533);">Coupon Discount</th>
                                <td class="text-right fw-700" id="co-coupon-val" style="color:var(--primary,#d43533);">-$0.00</td>
                            </tr>
                            <tr class="total"><th>Total</th><td class="text-right" id="co-total">$0.00</td></tr>
                        </tfoot>
                    </table>

                    {{-- Coupon --}}
                    <div id="co-coupon-wrap" class="mt-2">
                        <div class="input-group">
                            <input type="text" id="co-coupon-code" class="form-control rounded-0 fs-14"
                                placeholder="Have coupon code? Apply here"
                                onkeydown="return event.key !== 'Enter';">
                            <div class="input-group-append">
                                <button type="button" class="btn rounded-0 fs-14 fw-700 text-white" style="background:var(--primary,#d43533);" onclick="coApplyCoupon()">Apply</button>
                            </div>
                        </div>
                        @guest
                        <small class="text-muted d-block mt-1">You must <a href="{{ route('login') }}">Login</a> as customer to apply coupon</small>
                        @endguest
                    </div>
                    <div id="co-coupon-applied-wrap" style="display:none;" class="mt-2">
                        <div class="input-group">
                            <div class="form-control rounded-0 fs-14" id="co-coupon-applied-code"></div>
                            <div class="input-group-append">
                                <button type="button" class="btn rounded-0 fs-14 fw-700 text-white" style="background:var(--primary,#d43533);" onclick="coRemoveCoupon()">Change Coupon</button>
                            </div>
                        </div>
                    </div>

                </div>{{-- end .card-body --}}
            </div>{{-- end .mp-order-summary --}}
        </div>{{-- end .mp-checkout-right --}}

    </div>{{-- end .mp-checkout-layout --}}
</div>{{-- end .container --}}
</div>{{-- end .mp-checkout-page --}}


{{-- ══ ORDER SUCCESS MODAL ══ --}}
<div id="mp-order-success-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:9999;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:12px;padding:40px 32px;max-width:480px;width:90%;text-align:center;">
        <div style="width:60px;height:60px;background:#e8fff3;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <svg xmlns="http://www.w3.org/2000/svg" height="32px" viewBox="0 -960 960 960" width="32px" fill="#50cd89"><path d="M480-62q-87 0-162.99-32.58Q239.03-127.16 182.1-184.09q-56.93-56.93-89.52-132.91Q59.99-393 59.99-480q0-88 32.59-163.49 32.59-75.48 89.52-132.41 56.93-56.93 132.41-89.52Q390.99-897.91 480-897.91q63 0 120 17t107 50l-87 87q-31-18-66.34-27-35.33-9-73.66-9-125.01 0-212.51 87Q180-606 180-480t87.49 213q87.49 87 212.5 87t212.51-87Q780-354 780-480q0-14.66-2-28.82-2-14.17-5-28.18l96-96q15 35 22 73.45 7 38.46 7 79.12 0 87.43-32.58 163.42-32.59 75.98-89.52 132.91-56.93 56.93-132.41 89.52Q568-62.09 480-62Zm-58-225L246-463l79-80 98 98 396-396 79 79-476 475Z"/></svg>
        </div>
        <h4 class="fw-700 text-dark mb-2">Order Placed Successfully!</h4>
        <p class="text-secondary fs-14 mb-1">Your order reference:</p>
        <p class="fw-700 fs-18 mb-3" id="success-order-ref" style="color:var(--primary,#d43533);"></p>
        <p class="fs-14 text-secondary mb-4">A confirmation will be sent to your email. We'll process your order shortly.</p>
        <div class="d-flex flex-column" style="gap:10px;">
            <a href="{{ route('marketplace') }}" class="btn rounded-1 fw-700 fs-14 text-white" style="background:var(--primary,#d43533);">Continue Shopping</a>
            <a href="{{ route('marketplace.cart') }}" class="btn rounded-1 fw-700 fs-14 border text-dark" onclick="localStorage.removeItem('mp_cart');localStorage.removeItem('mp_coupon');">View Orders</a>
        </div>
    </div>
</div>

{{-- Processing modal --}}
<div id="mp-proc-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9998;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:12px;padding:40px;text-align:center;min-width:280px;">
        <h5 class="mb-0">Processing ...</h5>
        <div class="loading-bar" style="width:220px;"></div>
    </div>
</div>

{{-- Address modal (for logged-in users) --}}
@auth
<div id="mp-addr-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9997;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:8px;width:90%;max-width:560px;overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid #e8e8e8;display:flex;justify-content:space-between;align-items:center;">
            <h5 class="m-0 fs-16 fw-700">Choose Address</h5>
            <button onclick="document.getElementById('mp-addr-modal').style.display='none';" class="border-0 bg-transparent fs-20 text-secondary">&times;</button>
        </div>
        <div style="padding:20px;max-height:60vh;overflow-y:auto;">
            @php
                $u = auth()->user();
                        $addressesList = [];
                if ($u && method_exists($u, 'addresses')) {
                    $addressesList = $u->addresses ?? [];
                } elseif ($u) {
                    // Fallback to flat profile fields used in /my-profile
                    $addressesList = [ (object) [
                        'id' => null,
                        'address' => $u->address ?? null,
                        'city' => $u->city ?? null,
                    ] ];
                }
            @endphp
            @foreach($addressesList as $addr)
            <div class="address-box mb-3" style="cursor:pointer;" onclick="mpSelectAddress({{ $addr->id }}, '{{ addslashes($addr->address) }}, {{ $addr->city?->name }}', '{{ $u->phone ?? '' }}')">
                <p class="mb-0 fs-14 text-dark">{{ $addr->address }}, {{ $addr->city?->name }}</p>
                <p class="mb-0 fs-13 text-secondary">{{ $u->phone ?? $u->email }}</p>
            </div>
            @endforeach
            @if(!isset($addressesList) || empty($addressesList))
            <p class="text-secondary fs-14">No saved addresses. Please add one from your <a href="{{ route('my-profile') }}">profile</a>.</p>
            @endif
        </div>
    </div>
</div>
@endauth

@endsection

@push('scripts')
<script src="{{ asset('nexa-assets/js/vendors.js') }}"></script>
<script>
var MP_CART_KEY   = 'mp_cart';
var MP_COUPON_KEY = 'mp_coupon';
var TAX_RATE      = 0.00;
var POINTS_PER_DOLLAR = 1;

function getCart()   { try{ return JSON.parse(localStorage.getItem(MP_CART_KEY)||'[]'); }catch(e){ return []; } }
function getCoupon() { try{ return JSON.parse(localStorage.getItem(MP_COUPON_KEY)||'null'); }catch(e){ return null; } }
function saveCoupon(c){ localStorage.setItem(MP_COUPON_KEY, JSON.stringify(c)); renderSummary(); }
function setText(id,v){ var e=document.getElementById(id); if(e) e.textContent=v; }
function showEl(id){ var e=document.getElementById(id); if(e){ e.style.display='flex'; } }
function hideEl(id){ var e=document.getElementById(id); if(e){ e.style.display='none'; } }

// ── Accordion toggle ──
function mpToggle(secId, hdId){
    var sec = document.getElementById(secId);
    var ico = document.getElementById('ico-' + secId.replace('sec-',''));
    if (!sec) return;
    var open = sec.style.display !== 'none';
    sec.style.display = open ? 'none' : '';
    if (ico) ico.className = open ? 'las la-angle-right fs-18' : 'las la-angle-down fs-18';
}

// ── Build delivery items from cart ──
function buildDeliveryItems(){
    var cart = getCart();
    var el = document.getElementById('mp-delivery-items');
    if (!el) return;
    if (!cart.length){ el.innerHTML = '<p class="text-secondary fs-14">Your cart is empty.</p>'; return; }
    var html = '<p class="fs-14 fw-700 text-dark mb-2">Products ('+cart.length+')</p>';
    html += '<ul class="list-unstyled mb-0">';
    cart.forEach(function(item){
        html += '<li class="d-flex align-items-center mb-2" style="gap:10px;">' +
            '<img src="'+(item.img||'')+'" style="width:40px;height:40px;object-fit:cover;border-radius:4px;flex-shrink:0;">' +
            '<span class="fs-13 text-dark">'+ esc(item.name) +
                (item.variant ? ' <span class="text-secondary">('+esc(item.variant)+')</span>' : '') +
                ' &times;'+item.qty +
            '</span>' +
            '</li>';
    });
    html += '</ul>';
    el.innerHTML = html;
}

// ── Summary calculation ──
function renderSummary(){
    var cart   = getCart();
    var sub    = cart.reduce(function(s,i){ return s + i.price * i.qty; }, 0);
    var tax    = sub * TAX_RATE;
    var points = Math.floor(sub * POINTS_PER_DOLLAR);
    var count  = cart.reduce(function(s,i){ return s + i.qty; }, 0);
    var coupon = getCoupon();
    var disc   = coupon ? Math.min(coupon.discount, sub) : 0;
    var total  = Math.max(0, sub + tax - disc);

    var subInp = document.getElementById('co-sub-val');
    if (subInp) subInp.value = sub;

    setText('co-stat-products', String(count).padStart(2,'0'));
    setText('co-stat-points',   String(points).padStart(2,'0'));
    setText('co-sub-count',     String(cart.length));
    setText('co-subtotal',      '$'+sub.toFixed(2));
    setText('co-tax',           '$'+tax.toFixed(2));
    setText('co-total',         '$'+total.toFixed(2));

    var cr = document.getElementById('co-coupon-row');
    if (cr) cr.style.display = disc > 0 ? '' : 'none';
    setText('co-coupon-val', '-$'+disc.toFixed(2));

    var aw = document.getElementById('co-coupon-wrap');
    var apw = document.getElementById('co-coupon-applied-wrap');
    if (coupon && coupon.code){
        if(aw) aw.style.display = 'none';
        if(apw) apw.style.display = '';
        setText('co-coupon-applied-code', coupon.code);
    } else {
        if(aw) aw.style.display = '';
        if(apw) apw.style.display = 'none';
    }

    var il = document.getElementById('co-items-list');
    if (il){
        var html = '';
        cart.forEach(function(item){
            html += '<div class="d-flex justify-content-between mb-1">' +
                '<span class="text-dark" style="max-width:70%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' +
                    esc(item.name) + (item.variant ? ' <small class="text-secondary">('+esc(item.variant)+')</small>' : '') +
                    ' &times;' + item.qty +
                '</span>' +
                '<span class="fw-700">$'+(item.price*item.qty).toFixed(2)+'</span>' +
                '</div>';
        });
        il.innerHTML = html || '<span class="text-secondary">No items</span>';
    }
}

// ── Coupon ──
function coApplyCoupon(){
    var code = (document.getElementById('co-coupon-code').value || '').trim().toUpperCase();
    if (!code) return;
    @auth
    var sub = parseFloat(document.getElementById('co-sub-val').value) || 0;
    var disc = parseFloat((sub * 0.10).toFixed(2));
    saveCoupon({ code: code, discount: disc });
    @else
    mpNotify('danger', 'You must login as a customer to apply coupon.');
    @endauth
}
function coRemoveCoupon(){
    localStorage.removeItem(MP_COUPON_KEY);
    var inp = document.getElementById('co-coupon-code');
    if (inp) inp.value = '';
    renderSummary();
}

// ── Payment field toggling ──
function mpPaymentChange(val){
    hideEl('mp-card-fields');
    hideEl('mp-mpesa-fields');
    hideEl('mp-bank-fields');
    // Reset M-Pesa state when switching away and back
    mpResetMpesaUI();
    if (val === 'card' || val === 'stripe')     showEl('mp-card-fields');
    else if (val === 'mpesa')                   showEl('mp-mpesa-fields');
    else if (val === 'bank_transfer')           showEl('mp-bank-fields');
}

// ── Shipping method toggle ──
document.querySelectorAll('input[name="shipping_method"]').forEach(function(r){
    r.addEventListener('change', function(){
        var pf = document.getElementById('mp-pickup-field');
        if (pf) pf.style.display = this.value === 'pickup_point' ? '' : 'none';
    });
});

// ── Agree checkbox ──
function mpCheckAgree(){
    var btn = document.getElementById('mp-complete-btn');
    var agree = document.getElementById('mp-agree');
    if (btn && agree) btn.disabled = !agree.checked;
}

// ── Section validation ──
function validateShipping(){
    @auth
    // If our fallback address object has no id (mpSelectAddress fallback), then
    // treat presence of address text as “complete shipping info”.
    var addrId  = document.getElementById('mp-addr-id') ? document.getElementById('mp-addr-id').value : '';
    var addrTxt = document.getElementById('mp-addr-display') ? document.getElementById('mp-addr-display').textContent.trim() : '';
    var ok = (addrId && addrId.trim() !== '') || (addrTxt && addrTxt !== 'No address saved.');
    @else
    var ok = ['name','email','phone','country','city','address'].every(function(n){
        var el = document.querySelector('[name="'+n+'"]');
        return el && el.value.trim();
    });
    @endauth
    var hd = document.getElementById('hd-shipping');
    if (hd) hd.classList.toggle('done', ok);
    return ok;
}
function validateDelivery(){
    var ok = !!document.querySelector('input[name="shipping_method"]:checked');
    var hd = document.getElementById('hd-delivery');
    if (hd) hd.classList.toggle('done', ok);
    return ok;
}
function validatePayment(){
    var ok = !!document.querySelector('input[name="payment_option"]:checked') &&
             document.getElementById('mp-agree').checked;
    var hd = document.getElementById('hd-payment');
    if (hd) hd.classList.toggle('done', ok);
    return ok;
}

// ── Button loader helpers ──
function activateButtonLoader(el){
    if(!el) return;
    el.disabled = true;
    var btnText = el.querySelector('.btn-text');
    var btnLoader = el.querySelector('.btn-loader');
    if(btnText) btnText.classList.add('d-none');
    if(btnLoader) btnLoader.classList.remove('d-none');
}
function deactivateButtonLoader(el){
    if(!el) return;
    el.disabled = false;
    var btnText = el.querySelector('.btn-text');
    var btnLoader = el.querySelector('.btn-loader');
    if(btnText) btnText.classList.remove('d-none');
    if(btnLoader) btnLoader.classList.add('d-none');
    // Re-check agree so button state is correct
    mpCheckAgree();
}

function mpGetOrderTotal(){
    var cart = getCart();
    var coupon = getCoupon();
    var sub = cart.reduce(function(s,i){ return s + i.price * i.qty; }, 0);
    var tax = sub * TAX_RATE;
    var disc = coupon ? Math.min(coupon.discount, sub) : 0;
    return Math.max(0, sub + tax - disc);
}

function mpCsrf(){
    var el = document.querySelector('meta[name="csrf-token"]');
    return el ? el.content : '';
}

function mpNotify(type, msg){
    if (window.AIZ && AIZ.plugins && typeof AIZ.plugins.notify === 'function') {
        AIZ.plugins.notify(type, msg);
        return;
    }
    var n = document.createElement('div');
    var bg = type === 'success' ? '#28a745' : type === 'warning' ? '#ff9800' : '#0080fe';
    if (type === 'danger') bg = '#d43533';
    n.style.cssText = 'position:fixed;top:20px;right:20px;z-index:99999;background:' + bg +
        ';color:#fff;padding:12px 18px;border-radius:8px;box-shadow:0 8px 20px rgba(0,0,0,.18);font-size:14px;max-width:340px;line-height:1.5;opacity:1;transition:opacity .3s ease;';
    n.textContent = msg;
    document.body.appendChild(n);
    setTimeout(function(){ n.style.opacity = '0'; }, 3200);
    setTimeout(function(){ if (n.parentNode) n.parentNode.removeChild(n); }, 3600);
}

// ─────────────────────────────────────────────────────────────────
//  M-PESA UI helpers
// ─────────────────────────────────────────────────────────────────

/**
 * Safaricom result code → human-readable message.
 * Reference: Daraja API documentation result codes.
 */
var MPESA_RESULT_MESSAGES = {
    '0':    { type: 'success',   msg: 'Payment received successfully.' },
    // User-side cancellations / wrong PIN
    '1032': { type: 'cancelled', msg: 'You cancelled the payment request.' },
    '1':    { type: 'failed',    msg: 'Payment failed. Please try again.' },
    // Insufficient balance
    '1037': { type: 'failed',    msg: 'Insufficient M-Pesa balance to complete this payment.' },
    // Wrong PIN / exceeded retries
    '17':   { type: 'failed',    msg: 'Wrong M-Pesa PIN entered or retry limit exceeded. Please try again.' },
    // Request timeout
    '1036': { type: 'cancelled', msg: 'The payment request timed out. Please try again.' },
    // Transaction expired
    '2001': { type: 'failed',    msg: 'The payment request has expired. Please try again.' },
    // Duplicate request
    '26':   { type: 'failed',    msg: 'Duplicate request detected. Please wait a moment and try again.' },
    // System internal error from Safaricom
    '1001': { type: 'failed',    msg: 'M-Pesa system error. Please try again shortly.' },
    // Request in process (still pending)
    '500.001.1001': { type: 'pending', msg: 'Payment is still being processed…' },
};

/** Return a { type, msg } for any result code or status string. */
function mpesaDecodeResult(d) {
    // Explicit success flags from our backend
    if (d.success === true || d.paid === true) {
        return { type: 'success', msg: 'Payment received successfully.' };
    }

    var code = String(d.ResultCode !== undefined ? d.ResultCode : (d.result_code !== undefined ? d.result_code : '')).trim();
    if (code && MPESA_RESULT_MESSAGES[code]) {
        return MPESA_RESULT_MESSAGES[code];
    }

    var status = String(d.status || '').toLowerCase();
    if (status === 'completed' || status === 'success') return { type: 'success',   msg: 'Payment received successfully.' };
    if (status === 'cancelled')                          return { type: 'cancelled', msg: 'You cancelled the payment request.' };
    if (status === 'timeout')                            return { type: 'cancelled', msg: 'The payment request timed out. Please try again.' };
    if (status === 'failed' || status === 'error')       return { type: 'failed',    msg: d.ResultDesc || d.message || 'Payment failed. Please try again.' };
    if (status === 'insufficient_balance')               return { type: 'failed',    msg: 'Insufficient M-Pesa balance to complete this payment.' };

    // Use backend message if provided and status is an explicit terminal word
    if (d.message && (status === 'failed' || status === 'error' || status === 'cancelled')) {
        return { type: status === 'cancelled' ? 'cancelled' : 'failed', msg: d.message };
    }

    // Still pending / unknown → keep polling
    return { type: 'pending', msg: d.ResultDesc || d.message || 'Waiting for M-Pesa confirmation…' };
}

/** Render the status panel inside #mpesa-status-wrap */
function mpesaRenderStatus(type, headline, detail, amountKes, tryAgainCb) {
    var wrap = document.getElementById('mpesa-status-wrap');
    if (!wrap) return;

    var icons = {
        pending: '<div class="mpesa-dots" style="margin:0 auto 4px;"><span></span><span></span><span></span></div>',
        success: '<svg xmlns="http://www.w3.org/2000/svg" height="26" viewBox="0 -960 960 960" width="26" fill="#16a34a"><path d="M382-240 154-468l57-57 171 171 367-367 57 57-424 424Z"/></svg>',
        cancelled: '<svg xmlns="http://www.w3.org/2000/svg" height="26" viewBox="0 -960 960 960" width="26" fill="#ea580c"><path d="M480-424 284-228q-11 11-28 11t-28-11q-11-11-11-28t11-28l196-196-196-196q-11-11-11-28t11-28q11-11 28-11t28 11l196 196 196-196q11-11 28-11t28 11q11 11 11 28t-11 28L536-480l196 196q11 11 11 28t-11 28q-11 11-28 11t-28-11L480-424Z"/></svg>',
        failed:    '<svg xmlns="http://www.w3.org/2000/svg" height="26" viewBox="0 -960 960 960" width="26" fill="#dc2626"><path d="M480-280q17 0 28.5-11.5T520-320q0-17-11.5-28.5T480-360q-17 0-28.5 11.5T440-320q0 17 11.5 28.5T480-280Zm0-160q17 0 28.5-11.5T520-480v-160q0-17-11.5-28.5T480-680q-17 0-28.5 11.5T440-640v160q0 17 11.5 28.5T480-440Zm0 360q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Z"/></svg>',
    };

    var retryBtn = (type === 'cancelled' || type === 'failed')
        ? '<button type="button" onclick="mpesaTryAgain()" class="btn btn-sm fw-700 mt-3 text-white" style="background:var(--primary,#d43533);border:0;border-radius:4px;padding:8px 20px;font-size:13px;">Try Again</button>'
        : '';

    var amountLine = (amountKes && type === 'pending')
        ? '<p class="fs-14 fw-700 mt-1 mb-0" style="color:#16a34a;">KSh ' + Number(amountKes).toLocaleString() + '</p>'
        : '';

    wrap.innerHTML =
        '<div class="mpesa-status-box ' + type + '">' +
            '<div class="mpesa-status-icon ' + type + '">' + icons[type] + '</div>' +
            '<p class="fs-14 fw-700 mb-1 text-dark">' + esc(headline) + '</p>' +
            amountLine +
            '<p class="fs-13 text-secondary mb-0" style="line-height:1.5;">' + esc(detail) + '</p>' +
            retryBtn +
        '</div>';
    wrap.style.display = 'block';
}

/** Reset the M-Pesa panel back to the phone-entry state */
function mpResetMpesaUI() {
    var phoneWrap  = document.getElementById('mpesa-phone-wrap');
    var statusWrap = document.getElementById('mpesa-status-wrap');
    if (phoneWrap)  phoneWrap.style.display  = '';
    if (statusWrap) { statusWrap.innerHTML = ''; statusWrap.style.display = 'none'; }
}

/** Called by the "Try Again" button rendered inside the status box */
function mpesaTryAgain() {
    mpResetMpesaUI();
    deactivateButtonLoader(document.getElementById('mp-complete-btn'));
}

// ─────────────────────────────────────────────────────────────────
//  Submit Order
// ─────────────────────────────────────────────────────────────────
function mpSubmitOrder(el){
    activateButtonLoader(el);

    if (!document.getElementById('mp-agree').checked){
        mpNotify('warning', 'You need to agree with our policies.');
        deactivateButtonLoader(el);
        return;
    }
    if (!validateShipping()){
        mpNotify('warning', 'Please complete your shipping information.');
        deactivateButtonLoader(el);
        return;
    }

    var payEl = document.querySelector('input[name="payment_option"]:checked');
    var pay = payEl ? payEl.value : '';
    if (!pay){
        mpNotify('warning', 'Please select a payment method.');
        deactivateButtonLoader(el);
        return;
    }

    if (pay === 'mpesa') {
        mpProcessMpesa(el);
        return;
    }

    var ref = 'MP-' + Date.now().toString(36).toUpperCase().slice(-8);
    setText('success-order-ref', ref);

    if (pay === 'stripe' || pay === 'paypal' || pay === 'flutterwave') {
        var url = '{{ route("marketplace.checkout", []) }}' + '?ref=' + encodeURIComponent(ref) + '&payment=' + pay;
        setTimeout(function(){
            window.location.href = url;
        }, 500);
        return;
    }

    if (pay === 'cash_on_delivery' || pay === 'bank_transfer') {
        mpCompleteOrder(el);
        return;
    }

    deactivateButtonLoader(el);
    mpNotify('danger', 'Unsupported payment method.');
}

// ─────────────────────────────────────────────────────────────────
//  M-Pesa STK push
// ─────────────────────────────────────────────────────────────────
function mpProcessMpesa(el) {
    var phoneEl = document.getElementById('mpesa-phone-input');
    var phone   = phoneEl ? phoneEl.value.trim() : '';
    if (!phone || phone.length < 9) {
        mpNotify('warning', 'Please enter a valid 9-digit M-Pesa number (e.g. 7XXXXXXXX).');
        deactivateButtonLoader(el);
        return;
    }

    var ref       = 'MP-' + Date.now().toString(36).toUpperCase().slice(-8);
    var totalKes  = Math.round(mpGetOrderTotal() * 129);

    setText('success-order-ref', ref);

    // Hide phone input, show pending status
    var phoneWrap = document.getElementById('mpesa-phone-wrap');
    if (phoneWrap) phoneWrap.style.display = 'none';

    mpesaRenderStatus(
        'pending',
        'Payment Request Sent',
        'Check your phone for the M-Pesa prompt and enter your PIN to complete payment.',
        totalKes
    );

    fetch('{{ route("mpesa.stk-push") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': mpCsrf()
        },
        body: JSON.stringify({
            phone: '254' + phone,
            amount: totalKes,
            booking_reference: ref,
            account_reference: ref
        })
    })
    .then(function(r){ return r.json(); })
    .then(function(d){
        if (d.success && (d.checkout_request_id || d.CheckoutRequestID)) {
            mpPollMpesa(el, d.checkout_request_id || d.CheckoutRequestID, 0);
        } else {
            // STK push itself failed (wrong number format, service down, etc.)
            var msg = d.message || d.errorMessage || 'Could not send payment request. Please try again.';
            mpesaRenderStatus('failed', 'Request Failed', msg);
            deactivateButtonLoader(el);
        }
    })
    .catch(function(){
        mpesaRenderStatus('failed', 'Network Error', 'Could not reach the payment server. Check your connection and try again.');
        deactivateButtonLoader(el);
    });
}

// ─────────────────────────────────────────────────────────────────
//  M-Pesa polling (max 12 × 5 s = 60 s)
// ─────────────────────────────────────────────────────────────────
function mpPollMpesa(el, checkoutId, attempts) {
    // Hard timeout: 60 seconds
    if (attempts >= 12) {
        mpesaRenderStatus(
            'cancelled',
            'Payment Request Timed Out',
            'We did not receive confirmation within 60 seconds. Please try again.'
        );
        deactivateButtonLoader(el);
        return;
    }

    setTimeout(function() {
        fetch('{{ route("mpesa.query") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': mpCsrf()
            },
            body: JSON.stringify({ checkout_request_id: checkoutId })
        })
        .then(function(r){ return r.json(); })
        .then(function(d){
            var result = mpesaDecodeResult(d);

            if (result.type === 'success') {
                // ── SUCCESS ──
                mpesaRenderStatus(
                    'success',
                    'Payment Confirmed!',
                    'Your M-Pesa payment was received. Completing your order…'
                );
                // Short delay so user sees the success state before the order modal
                setTimeout(function(){ mpCompleteOrder(el); }, 1200);

            } else if (result.type === 'cancelled') {
                // ── USER CANCELLED / TIMED OUT ──
                mpesaRenderStatus(
                    'cancelled',
                    'Payment Cancelled',
                    result.msg
                );
                deactivateButtonLoader(el);

            } else if (result.type === 'failed') {
                // ── DEFINITIVE FAILURE (wrong PIN, insufficient funds, etc.) ──
                mpesaRenderStatus(
                    'failed',
                    'Payment Failed',
                    result.msg
                );
                deactivateButtonLoader(el);

            } else {
                // ── STILL PENDING — update message and keep polling ──
                mpesaRenderStatus(
                    'pending',
                    'Waiting for Confirmation…',
                    'Still waiting for your M-Pesa confirmation. Please check your phone.',
                    Math.round(mpGetOrderTotal() * 129)
                );
                mpPollMpesa(el, checkoutId, attempts + 1);
            }
        })
        .catch(function() {
            // Network hiccup — keep trying silently
            mpPollMpesa(el, checkoutId, attempts + 1);
        });
    }, 5000);
}

// ─────────────────────────────────────────────────────────────────
//  Complete order (non-M-Pesa or after M-Pesa success)
// ─────────────────────────────────────────────────────────────────
function mpCompleteOrder(el) {
    var pm = document.getElementById('mp-proc-modal');
    if (pm) pm.style.display = 'flex';

    setTimeout(function() {
        if (pm) pm.style.display = 'none';
        localStorage.removeItem(MP_CART_KEY);
        localStorage.removeItem(MP_COUPON_KEY);
        var sm = document.getElementById('mp-order-success-modal');
        if (sm) sm.style.display = 'flex';
        deactivateButtonLoader(el);
    }, 1200);
}

// ── Address modal ──
function mpShowAddressModal(){
    var m = document.getElementById('mp-addr-modal');
    if (m) {
        m.style.display = 'flex';
        // Ensure there is at least one selectable option.
        // If we only have the fallback address (no id), set the hidden input/display.
        mpUpdateSelectedAddressUI();
    }
}
function mpUpdateSelectedAddressUI(){
    // Mark selection in the modal (best-effort; works for fallback too)
    var currentId = document.getElementById('mp-addr-id') ? document.getElementById('mp-addr-id').value : '';
    var boxes = document.querySelectorAll('#mp-addr-modal .address-box');
    boxes.forEach(function(b){
        var onclick = b.getAttribute('onclick') || '';
        // If address is rendered without id, we just keep the modal visible.
        b.style.opacity = '1';
    });
}
function mpSelectAddress(id, display, phone){
    document.getElementById('mp-addr-id').value = id;
    document.getElementById('mp-addr-display').textContent = display;
    var m = document.getElementById('mp-addr-modal');
    if (m) m.style.display = 'none';
    validateShipping();
}

function esc(s){ return String(s).replace(/[&<>"']/g,function(c){return({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]);}); }

// ── Init ──
document.addEventListener('DOMContentLoaded', function(){
    var cart = getCart();
    if (!cart.length){
        window.location.href = '{{ route("marketplace.cart") }}';
        return;
    }
    buildDeliveryItems();
    renderSummary();
    validateShipping();
    validateDelivery();

    var firstPay = document.querySelector('input[name="payment_option"]:checked');
    if (firstPay) mpPaymentChange(firstPay.value);
});
</script>
@endpush