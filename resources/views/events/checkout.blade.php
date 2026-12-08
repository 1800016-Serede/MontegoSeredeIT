<?php $page = "events"; ?>
@extends('layout.mainlayout')

@section('content')
<style>
/* ─── Google Fonts ─────────────────────────────── */
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap');

/* ─── Design Tokens ─────────────────────────────── */
:root {
    --mm-primary:    #fc4c00;
    --mm-primary-dk: #e04300;
    --mm-primary-lt: #fff1ec;
    --mm-navy:       #1a1a2e;
    --mm-white:      #ffffff;
    --mm-bg:         #f8f9fc;
    --mm-border:     #e9ebf0;
    --mm-text:       #212529;
    --mm-sub:        #495057;
    --mm-muted:      #878a99;
    --mm-success:    #0ab39c;
    --mm-danger:     #dc3545;
    --mm-shadow-sm:  0 2px 8px rgba(56,65,74,.07);
    --mm-shadow-md:  0 4px 24px rgba(56,65,74,.11);
    --mm-radius-sm:  8px;
    --mm-radius:     14px;
    --mm-radius-lg:  20px;
    --ff-display:    'Syne', sans-serif;
    --ff-body:       'DM Sans', sans-serif;
}

body { font-family: var(--ff-body); background: var(--mm-bg); color: var(--mm-text); }

/* ─── Page wrapper ──────────────────────────────── */
.checkout-page {
    padding: 0 0 72px;
    /* push content below the absolutely-positioned navbar (matches .breadcrumb-bar) */
    padding-top: 150px;
    background: linear-gradient(to bottom, #1a1a2e 0%, var(--mm-bg) 180px);
}
@media (max-width: 767.98px) { .checkout-page { padding-top: 90px; } }

/* ─── Top header band ───────────────────────────── */
.checkout-header-band {
    background: #0A0A0A;
    border-bottom: 1px solid rgba(201,168,76,.18);
    padding: 14px 0;
    margin-bottom: 28px;
    width: 100%;
}
.checkout-header-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}

/* ─── Breadcrumb trail ──────────────────────────── */
.checkout-breadcrumb {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: .82rem;
    font-weight: 500;
    flex-wrap: wrap;
}
.checkout-breadcrumb a {
    color: rgba(201,168,76,.75);
    text-decoration: none;
    transition: color .15s;
}
.checkout-breadcrumb a:hover { color: #C9A84C; }
.checkout-breadcrumb .bc-sep {
    color: rgba(201,168,76,.35);
    font-size: .75rem;
}
.checkout-breadcrumb .bc-current {
    color: #F5F0E8;
    font-weight: 600;
}

/* ─── Back link ─────────────────────────────────── */
.checkout-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: rgba(201,168,76,.75);
    font-size: .84rem;
    font-weight: 500;
    text-decoration: none;
    transition: color .15s;
}
.checkout-back:hover { color: #C9A84C; }

/* ─── Page title + step badge ───────────────────── */
.checkout-title-row {
    display: flex;
    align-items: center;
    gap: 10px;
}
.checkout-title-row h4 {
    font-family: var(--ff-display);
    font-size: 1.2rem;
    font-weight: 800;
    color: #F5F0E8;
    margin: 0;
}
.step-badge {
    font-size: .72rem;
    font-weight: 700;
    background: rgba(201,168,76,.15);
    color: #C9A84C;
    border: 1px solid rgba(201,168,76,.3);
    padding: 3px 10px;
    border-radius: 50px;
    text-transform: uppercase;
    letter-spacing: .5px;
    white-space: nowrap;
}

/* ─── Section card ──────────────────────────────── */
.co-card {
    background: var(--mm-white);
    border: 1px solid var(--mm-border);
    border-radius: var(--mm-radius);
    box-shadow: var(--mm-shadow-sm);
    padding: 24px 26px;
    margin-bottom: 18px;
}
.co-card-title {
    font-family: var(--ff-display);
    font-size: .95rem;
    font-weight: 700;
    color: var(--mm-text);
    margin-bottom: 18px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--mm-primary-lt);
    display: flex;
    align-items: center;
    gap: 8px;
}
.co-card-title i { color: var(--mm-primary); }

/* ─── Form controls ─────────────────────────────── */
.form-label {
    font-size: .8rem;
    font-weight: 600;
    color: var(--mm-sub);
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: .4px;
}
.form-label .optional {
    font-weight: 400;
    color: var(--mm-muted);
    text-transform: none;
    letter-spacing: 0;
}
.form-control,
.form-select {
    background: var(--mm-bg) !important;
    border: 1.5px solid var(--mm-border) !important;
    color: var(--mm-text) !important;
    border-radius: var(--mm-radius-sm) !important;
    padding: 10px 14px !important;
    font-size: .9rem !important;
    font-family: var(--ff-body) !important;
    transition: border-color .18s, box-shadow .18s !important;
    box-shadow: none !important;
}
.form-control:focus,
.form-select:focus {
    border-color: var(--mm-primary) !important;
    box-shadow: 0 0 0 3px rgba(252,76,0,.1) !important;
    outline: none !important;
    background: var(--mm-white) !important;
}
.form-control::placeholder { color: var(--mm-muted) !important; }
.form-control.is-invalid,
.form-select.is-invalid {
    border-color: var(--mm-danger) !important;
}
.invalid-feedback {
    font-size: .78rem !important;
    color: var(--mm-danger) !important;
    margin-top: 4px !important;
}

/* ─── Alert ─────────────────────────────────────── */
.co-alert {
    background: #fff5f5;
    border: 1px solid #fecaca;
    border-left: 4px solid var(--mm-danger);
    border-radius: var(--mm-radius-sm);
    padding: 14px 18px;
    color: #b91c1c;
    font-size: .88rem;
    margin-bottom: 20px;
}
.co-alert ul { margin: 0; padding-left: 16px; }

/* ─── Payment method cards ──────────────────────── */
.payment-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 10px;
}
.pm-card {
    border: 1.5px solid var(--mm-border);
    border-radius: var(--mm-radius-sm);
    padding: 14px 16px;
    cursor: pointer;
    transition: border-color .18s, background .18s, box-shadow .18s;
    display: flex;
    align-items: center;
    gap: 12px;
    position: relative;
    background: var(--mm-white);
}
.pm-card:hover { border-color: rgba(252,76,0,.4); background: var(--mm-primary-lt); }
.pm-card.selected {
    border-color: var(--mm-primary);
    background: var(--mm-primary-lt);
    box-shadow: 0 0 0 3px rgba(252,76,0,.08);
}
.pm-card input[type=radio] {
    position: absolute;
    opacity: 0;
    width: 0; height: 0;
}
.pm-radio-dot {
    width: 16px; height: 16px;
    border-radius: 50%;
    border: 2px solid var(--mm-border);
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    transition: border-color .15s, background .15s;
}
.pm-card.selected .pm-radio-dot {
    border-color: var(--mm-primary);
    background: var(--mm-primary);
}
.pm-card.selected .pm-radio-dot::after {
    content: '';
    width: 5px; height: 5px;
    background: #fff;
    border-radius: 50%;
}
.pm-icon-wrap {
    width: 36px; height: 36px;
    border-radius: var(--mm-radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}
.pm-mpesa   { background: #dcfce7; }
.pm-equity  { background: #fef9c3; }
.pm-card-bg { background: #ede9fe; }
.pm-pesapal { background: #dbeafe; }

.pm-info .pm-label { font-size: .85rem; font-weight: 700; color: var(--mm-text); line-height: 1.2; }
.pm-info .pm-sub   { font-size: .73rem; color: var(--mm-muted); margin-top: 2px; line-height: 1.3; }

/* ─── Order Summary sidebar ─────────────────────── */
.order-summary {
    background: var(--mm-white);
    border: 1px solid var(--mm-border);
    border-radius: var(--mm-radius-lg);
    box-shadow: var(--mm-shadow-md);
    overflow: hidden;
    position: sticky;
    top: 80px;
}
.os-header {
    background: linear-gradient(135deg, var(--mm-navy) 0%, #2d2d4e 100%);
    padding: 20px 22px;
    color: #fff;
}
.os-header .event-name {
    font-family: var(--ff-display);
    font-size: 1rem;
    font-weight: 700;
    line-height: 1.3;
    margin-bottom: 6px;
}
.os-header .event-meta {
    font-size: .76rem;
    opacity: .65;
    line-height: 1.6;
}
.os-body { padding: 18px 22px; }

.os-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 0;
    border-bottom: 1px solid var(--mm-border);
    font-size: .86rem;
}
.os-row:last-of-type { border-bottom: none; }
.os-row .os-label { color: var(--mm-muted); font-weight: 500; }
.os-row .os-value { color: var(--mm-text); font-weight: 600; text-align: right; max-width: 55%; }

.os-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--mm-primary-lt);
    border: 1px solid rgba(252,76,0,.15);
    border-radius: var(--mm-radius-sm);
    padding: 12px 14px;
    margin-top: 14px;
}
.os-total-row .os-label {
    font-size: .82rem;
    font-weight: 700;
    color: var(--mm-sub);
    text-transform: uppercase;
    letter-spacing: .4px;
}
.os-total-row .os-total-amount {
    font-family: var(--ff-display);
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--mm-primary);
}

/* ─── CTA button ────────────────────────────────── */
.btn-pay {
    display: block;
    width: 100%;
    background: var(--mm-primary);
    color: #fff !important;
    border: none;
    border-radius: var(--mm-radius-sm);
    padding: 13px 20px;
    font-size: .95rem;
    font-weight: 700;
    font-family: var(--ff-body);
    letter-spacing: .2px;
    margin-top: 16px;
    cursor: pointer;
    transition: background .18s, transform .15s, box-shadow .18s;
    text-align: center;
}
.btn-pay:hover:not(:disabled) {
    background: var(--mm-primary-dk);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(252,76,0,.28);
}
.btn-pay:disabled {
    background: #c8ccd8;
    color: #7a7e92 !important;
    cursor: not-allowed;
    transform: none;
}

.os-security {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    font-size: .72rem;
    color: var(--mm-muted);
    margin-top: 10px;
}
.os-security i { color: var(--mm-success); }

.sign-in-note {
    text-align: center;
    font-size: .78rem;
    color: var(--mm-muted);
    margin-top: 10px;
}
.sign-in-note a { color: var(--mm-primary); font-weight: 600; text-decoration: none; }

/* ─── Pesapal panel ─────────────────────────────── */
.pesapal-panel {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: var(--mm-radius);
    padding: 20px 22px;
}
.pesapal-panel h6 {
    font-family: var(--ff-display);
    font-size: .95rem;
    font-weight: 700;
    color: var(--mm-text);
    margin-bottom: 6px;
}
.pesapal-panel p { color: var(--mm-muted); font-size: .85rem; margin: 0; }

.pesapal-iframe-wrap {
    margin-top: 16px;
    border-radius: var(--mm-radius-sm);
    overflow: hidden;
    border: 1px solid var(--mm-border);
    background: #fff;
    position: relative;
    min-height: 220px;
}
.pesapal-iframe-wrap iframe {
    width: 100%;
    height: 540px;
    border: 0;
    display: block;
    transition: height .25s ease;
}

.pesapal-spinner {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    background: #f8f9fc;
    z-index: 5;
    transition: opacity .35s;
}
.pesapal-spinner.hidden { opacity: 0; pointer-events: none; }
.pesapal-spinner .spin {
    width: 38px; height: 38px;
    border-radius: 50%;
    border: 3px solid rgba(252,76,0,.15);
    border-top-color: var(--mm-primary);
    animation: spin .8s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
.pesapal-spinner .spin-msg { font-size: .84rem; color: var(--mm-muted); }

.pesapal-error {
    display: none;
    margin-top: 14px;
    background: #fff5f5;
    border: 1px solid #fecaca;
    border-radius: var(--mm-radius-sm);
    padding: 14px 18px;
    color: #b91c1c;
    font-size: .85rem;
}
.pesapal-error.visible { display: block; }
.pesapal-error a { color: var(--mm-primary); font-weight: 600; }

/* ─── Responsive ────────────────────────────────── */
@media (max-width: 991px) {
    .order-summary { position: static; margin-top: 4px; }
}
@media (max-width: 576px) {
    .co-card { padding: 18px 16px; }
    .payment-grid { grid-template-columns: 1fr 1fr; }
    .checkout-title-row h4 { font-size: 1.1rem; }
}
@media (max-width: 400px) {
    .payment-grid { grid-template-columns: 1fr; }
}
</style>

<div class="checkout-page">

<div class="checkout-header-band">
    <div class="container">
        <div class="checkout-header-inner">
            <nav class="checkout-breadcrumb" aria-label="breadcrumb">
                <a href="{{ route('events.index') }}">Events</a>
                <span class="bc-sep">›</span>
                <a href="{{ route('events.show', $event) }}">{{ Str::limit($event->name, 40) }}</a>
                <span class="bc-sep">›</span>
                <span class="bc-current">Checkout</span>
            </nav>
            <div class="checkout-title-row">
                <h4>Checkout</h4>
                <span class="step-badge" id="stepBadge">Step 1 of 2</span>
            </div>
        </div>
    </div>
</div>

<div class="container">

    <!-- Errors -->
    @if($errors->any())
    <div class="co-alert">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @php
        $pesapalIframeUrl  = $pesapalIframeUrl  ?? session('pesapalIframeUrl');
        $pesapalPostData   = $pesapalPostData   ?? session('pesapalPostData');
        $pesapalEndpoint   = $pesapalEndpoint   ?? session('pesapalEndpoint') ?? 'https://www.pesapal.com/API/PostPesapalDirectOrderV4';
        $pesapalBookingRef = $pesapalBookingRef ?? session('pesapalBookingRef');
        $showPesapal       = !empty($pesapalIframeUrl) || !empty($pesapalPostData);
    @endphp

    @if($showPesapal)
    {{-- ── PESAPAL EMBEDDED CHECKOUT ── --}}

    <div class="co-card">
        <div class="co-card-title"><i class="isax isax-security-safe-1"></i> Pesapal Secure Checkout</div>

        @if($pesapalBookingRef)
        <div style="background:var(--mm-bg);border:1px solid var(--mm-border);border-radius:var(--mm-radius-sm);padding:10px 14px;margin-bottom:18px;font-size:.84rem;color:var(--mm-sub);">
            Booking reference: <strong style="color:var(--mm-text);font-family:monospace;font-size:.9rem;">{{ $pesapalBookingRef }}</strong>
        </div>
        @endif

        <div class="pesapal-panel">
            <h6>🔒 Secure Payment</h6>
            <p>Complete your payment in the window below. Do not refresh or close this page.</p>

            <div class="pesapal-error" id="pesapalError">
                ⚠️ The Pesapal payment window could not load.
                @if($pesapalBookingRef)
                    You can pay directly at
                    <a href="https://www.pesapal.com" target="_blank" rel="noopener">pesapal.com</a>
                    using reference <strong>{{ $pesapalBookingRef }}</strong>.
                @endif
                <br><br>
                <a href="{{ url()->current() }}">← Try again</a>
            </div>

            <div class="pesapal-iframe-wrap" id="pesapalWrap">
                <div class="pesapal-spinner" id="pesapalSpinner">
                    <div class="spin"></div>
                    <div class="spin-msg">Loading secure checkout…</div>
                </div>

                @if(!empty($pesapalIframeUrl))
                <iframe id="pesapalFrame" src="{{ $pesapalIframeUrl }}"
                        title="Pesapal Checkout" allowpaymentrequest allow="payment"></iframe>
                @else
                <form id="pesapalPostForm" method="POST" action="{{ $pesapalEndpoint }}"
                      target="pesapalFrameTarget" style="display:none;">
                    @foreach($pesapalPostData as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                </form>
                <iframe id="pesapalFrame" name="pesapalFrameTarget"
                        title="Pesapal Checkout" allowpaymentrequest allow="payment"></iframe>
                @endif
            </div>
        </div>

        <div style="margin-top:16px;text-align:center;">
            <a href="{{ route('events.show', $event) }}" class="checkout-back">← Back to {{ Str::limit($event->name, 40) }}</a>
        </div>
    </div>

    @else
    {{-- ── NORMAL CHECKOUT FORM ── --}}

    <div class="row g-4 align-items-start">

        <!-- ── Left: form ──────────────────────── -->
        <div class="col-lg-8">
            <form method="POST" action="{{ route('events.checkout.store', $event) }}" id="checkoutForm">
                @csrf

                {{-- Attendee details --}}
                <div class="co-card">
                    <div class="co-card-title"><i class="isax isax-user-1"></i> Attendee Details</div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name"
                                   class="form-control @error('first_name') is-invalid @enderror"
                                   value="{{ old('first_name', auth()->user()?->name ? explode(' ', auth()->user()->name)[0] : '') }}"
                                   placeholder="John" required>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name"
                                   class="form-control @error('last_name') is-invalid @enderror"
                                   value="{{ old('last_name', auth()->user()?->name ? (explode(' ', auth()->user()->name)[1] ?? '') : '') }}"
                                   placeholder="Doe" required>
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', auth()->user()?->email) }}"
                                   placeholder="john@example.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Phone <span class="optional">(M-Pesa number)</span></label>
                            <input type="tel" name="phone"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone') }}"
                                   placeholder="0712 345 678" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">ID / Passport <span class="optional">(optional)</span></label>
                            <input type="text" name="id_number"
                                   class="form-control"
                                   value="{{ old('id_number') }}" placeholder="12345678">
                        </div>
                    </div>
                </div>

                {{-- Ticket details --}}
                <div class="co-card">
                    <div class="co-card-title"><i class="isax isax-ticket-1"></i> Ticket Details</div>
                    <div class="row g-3">
                        <div class="col-sm-8">
                            <label class="form-label">Ticket Tier</label>
                            <select name="ticket_tier_id" id="tierSelect"
                                    class="form-select @error('ticket_tier_id') is-invalid @enderror" required>
                                @foreach($event->ticketTiers as $tier)
                                <option value="{{ $tier->id }}"
                                        data-price="{{ $tier->price }}"
                                        data-max="{{ $tier->max_per_order }}"
                                        {{ (old('ticket_tier_id', $selectedTier?->id) == $tier->id) ? 'selected' : '' }}
                                        {{ $tier->is_sold_out ? 'disabled' : '' }}>
                                    {{ $tier->name }} — KSh {{ number_format($tier->price) }}
                                    {{ $tier->is_sold_out ? '(Sold Out)' : '(' . $tier->remaining . ' left)' }}
                                </option>
                                @endforeach
                            </select>
                            @error('ticket_tier_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label">Quantity</label>
                            <select name="quantity" id="qtySelect"
                                    class="form-select @error('quantity') is-invalid @enderror" required>
                                @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ old('quantity', 1) == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Payment method --}}
                <div class="co-card">
                    <div class="co-card-title"><i class="isax isax-card-1"></i> Payment Method</div>

                    @php
                        $paymentGatewayService = new \App\Services\PaymentGatewayService();
                        $gateMap = [
                            'mpesa'   => 'mpesa',
                            'equity'  => 'jenga',
                            'card'    => 'stripe',
                            'pesapal' => 'pesapal',
                        ];
                        $enabledPaymentMethods = [];
                        foreach ($gateMap as $uiValue => $gatewayName) {
                            if ($paymentGatewayService->isEnabled($gatewayName)) {
                                $enabledPaymentMethods[] = $uiValue;
                            }
                        }
                        $preferred = old('payment_method', 'mpesa');
                        $selectedPaymentMethod = in_array($preferred, $enabledPaymentMethods, true)
                            ? $preferred
                            : ($enabledPaymentMethods[0] ?? null);
                    @endphp

                    @if(!empty($enabledPaymentMethods))
                    <div class="payment-grid">
                        @foreach(['mpesa','equity','card','pesapal'] as $uiMethod)
                            @if(in_array($uiMethod, $enabledPaymentMethods, true))
                            <label class="pm-card {{ $selectedPaymentMethod === $uiMethod ? 'selected' : '' }}">
                                <input type="radio" name="payment_method" value="{{ $uiMethod }}"
                                       {{ $selectedPaymentMethod === $uiMethod ? 'checked' : '' }}>
                                <div class="pm-radio-dot"></div>

                                @if($uiMethod === 'mpesa')
                                    <div class="pm-icon-wrap pm-mpesa">📱</div>
                                    <div class="pm-info">
                                        <div class="pm-label">M-Pesa</div>
                                        <div class="pm-sub">STK Push</div>
                                    </div>
                                @elseif($uiMethod === 'equity')
                                    <div class="pm-icon-wrap pm-equity">🏦</div>
                                    <div class="pm-info">
                                        <div class="pm-label">Equity</div>
                                        <div class="pm-sub">Jenga / Online</div>
                                    </div>
                                @elseif($uiMethod === 'card')
                                    <div class="pm-icon-wrap pm-card-bg">💳</div>
                                    <div class="pm-info">
                                        <div class="pm-label">Card</div>
                                        <div class="pm-sub">Visa / Mastercard</div>
                                    </div>
                                @elseif($uiMethod === 'pesapal')
                                    <div class="pm-icon-wrap pm-pesapal">🌐</div>
                                    <div class="pm-info">
                                        <div class="pm-label">Pesapal</div>
                                        <div class="pm-sub">Card, Mobile, Bank</div>
                                    </div>
                                @endif
                            </label>
                            @endif
                        @endforeach
                    </div>
                    @else
                    <p style="color:var(--mm-muted);font-size:.88rem;margin:0;">
                        No payment methods are currently available. Please contact support.
                    </p>
                    @endif
                </div>

                <button type="submit" class="btn-pay" id="payBtn">
                    Proceed to Payment →
                </button>

                @if(!auth()->check())
                <p class="sign-in-note">
                    <a href="{{ route('login') }}">Sign in</a> to save your tickets to your account.
                </p>
                @endif
            </form>
        </div>

        <!-- ── Right: Order summary ─────────────── -->
        <div class="col-lg-4">
            <div class="order-summary">
                <div class="os-header">
                    <div class="event-name">{{ $event->name }}</div>
                    <div class="event-meta">
                        {{ $event->start_date->format('D, d M Y · g:i A') }}<br>
                        {{ $event->venue }}@if($event->city), {{ $event->city }}@endif
                    </div>
                </div>
                <div class="os-body">
                    <div class="os-row">
                        <span class="os-label">Tier</span>
                        <span class="os-value" id="summaryTier">{{ $selectedTier?->name ?? '—' }}</span>
                    </div>
                    <div class="os-row">
                        <span class="os-label">Unit price</span>
                        <span class="os-value" id="summaryUnit">KSh {{ number_format($selectedTier?->price ?? 0) }}</span>
                    </div>
                    <div class="os-row">
                        <span class="os-label">Quantity</span>
                        <span class="os-value" id="summaryQty">{{ old('quantity', 1) }}</span>
                    </div>

                    <div class="os-total-row">
                        <span class="os-label">Total</span>
                        <span class="os-total-amount" id="summaryTotal">KSh {{ number_format($selectedTier?->price ?? 0) }}</span>
                    </div>

                    <button type="submit" form="checkoutForm" class="btn-pay">
                        Proceed to Payment →
                    </button>

                    <div class="os-security">
                        <i class="isax isax-lock-1"></i> Secure &amp; encrypted checkout
                    </div>

                    @if(!auth()->check())
                    <p class="sign-in-note">
                        <a href="{{ route('login') }}">Sign in</a> to save tickets to your account.
                    </p>
                    @endif
                </div>
            </div>
        </div>

    </div>
    @endif {{-- end $showPesapal --}}

</div>
</div>

<script>
/* ── Set step badge if pesapal is showing ───────── */
(function() {
    const frame = document.getElementById('pesapalFrame');
    const badge = document.getElementById('stepBadge');
    if (frame && badge) badge.textContent = 'Step 2 of 2';
})();

/* ── Form JS ────────────────────────────────────── */
const tierSelect = document.getElementById('tierSelect');
const qtySelect  = document.getElementById('qtySelect');

if (tierSelect && qtySelect) {
    function updateSummary() {
        const opt   = tierSelect.options[tierSelect.selectedIndex];
        const price = parseFloat(opt.dataset.price || 0);
        const max   = parseInt(opt.dataset.max || 10);
        const curQty = parseInt(qtySelect.value);

        qtySelect.innerHTML = '';
        for (let i = 1; i <= Math.min(max, 10); i++) {
            const o = document.createElement('option');
            o.value = i; o.textContent = i;
            if (i === Math.min(curQty, max)) o.selected = true;
            qtySelect.appendChild(o);
        }

        const qty   = parseInt(qtySelect.value);
        const total = price * qty;

        const el = id => document.getElementById(id);
        el('summaryTier').textContent  = opt.textContent.split('—')[0].trim();
        el('summaryUnit').textContent  = 'KSh ' + price.toLocaleString('en-KE');
        el('summaryQty').textContent   = qty;
        el('summaryTotal').textContent = 'KSh ' + total.toLocaleString('en-KE');
    }

    tierSelect.addEventListener('change', updateSummary);
    qtySelect.addEventListener('change', updateSummary);
    updateSummary();

    /* Payment method card highlight */
    document.querySelectorAll('.pm-card input[type=radio]').forEach(radio => {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.pm-card').forEach(c => c.classList.remove('selected'));
            this.closest('.pm-card').classList.add('selected');
        });
    });

    /* Prevent double-submit */
    document.getElementById('checkoutForm')?.addEventListener('submit', function () {
        const btn = document.getElementById('payBtn');
        if (btn) { btn.disabled = true; btn.textContent = 'Processing…'; }
    });
}

/* ── Pesapal iframe JS ─────────────────────────── */
(function () {
    const frame    = document.getElementById('pesapalFrame');
    const spinner  = document.getElementById('pesapalSpinner');
    const errBox   = document.getElementById('pesapalError');
    const postForm = document.getElementById('pesapalPostForm');

    if (!frame) return;

    const hideSpinner = () => spinner?.classList.add('hidden');
    const showError   = () => { hideSpinner(); errBox?.classList.add('visible'); };

    if (postForm) postForm.submit();

    frame.addEventListener('load', () => setTimeout(hideSpinner, 300));

    window.addEventListener('message', function (e) {
        if (!/pesapal\.com$/i.test(e.origin)) return;
        let h = null;
        if (typeof e.data === 'number') h = e.data;
        else if (typeof e.data === 'string' && /^\d+$/.test(e.data.trim())) h = parseInt(e.data.trim(), 10);
        else if (e.data && typeof e.data === 'object') h = e.data.height || e.data.frameHeight || e.data.iframeHeight || null;
        if (h && h > 100) frame.style.height = (h + 24) + 'px';
    });

    let polls = 0;
    const poller = setInterval(() => {
        if (++polls > 50) { clearInterval(poller); return; }
        try {
            const doc = frame.contentDocument || frame.contentWindow?.document;
            if (doc?.body?.scrollHeight > 100) frame.style.height = (doc.body.scrollHeight + 24) + 'px';
        } catch (_) {}
    }, 600);

    const timeout = setTimeout(() => {
        if (spinner && !spinner.classList.contains('hidden')) showError();
    }, 25000);

    if (spinner) {
        new MutationObserver((_, obs) => {
            if (spinner.classList.contains('hidden')) { clearTimeout(timeout); obs.disconnect(); }
        }).observe(spinner, { attributes: true, attributeFilter: ['class'] });
    }
})();
</script>
@endsection