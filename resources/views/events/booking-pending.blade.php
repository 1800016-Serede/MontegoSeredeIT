<?php $page = "events"; ?>
@extends('layout.mainlayout')

@section('content')
<style>
:root { --gold:#C9A84C; --dark:#0A0A0A; --dark3:#1A1A1A; --dark4:#222; --text:#F5F0E8; --muted:#7A7468; --border:rgba(201,168,76,.18); }
.pending-page { background: var(--dark); min-height: 80vh; display: flex; align-items: center; padding: 80px 0 60px; }
.pending-card {
    background: var(--dark3);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 44px 36px;
    text-align: center;
    max-width: 580px;
    margin: 0 auto;
}

/* Spinner — only shown for auto-payment methods */
.spinner-ring {
    width: 60px; height: 60px;
    border: 4px solid rgba(201,168,76,.15);
    border-top-color: var(--gold);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 20px;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Status icon for manual payments */
.status-icon { font-size: 3rem; margin-bottom: 16px; }

.pending-card h3 { color: var(--text); font-weight: 700; margin-bottom: 8px; font-size: 1.4rem; }
.pending-card .sub { color: var(--muted); font-size: .9rem; line-height: 1.7; margin-bottom: 0; }

.status-badge {
    display: inline-block;
    padding: 5px 16px;
    border-radius: 50px;
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    margin-bottom: 18px;
}
.badge-pending  { background: rgba(255,193,7,.12); color: #ffc107; border: 1px solid rgba(255,193,7,.25); }
.badge-manual   { background: rgba(201,168,76,.12); color: var(--gold); border: 1px solid var(--border); }
.badge-confirmed{ background: rgba(25,135,84,.12);  color: #4ade80;  border: 1px solid rgba(25,135,84,.25); }
.badge-failed   { background: rgba(220,53,69,.12);  color: #f87171;  border: 1px solid rgba(220,53,69,.25); }

/* Ref box */
.ref-box {
    background: rgba(201,168,76,.07);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 13px 18px;
    margin: 18px 0;
    font-family: monospace;
    font-size: 1.15rem;
    color: var(--gold);
    letter-spacing: 1.5px;
    cursor: pointer;
    position: relative;
    transition: background .15s;
}
.ref-box:hover { background: rgba(201,168,76,.12); }
.ref-box .copy-hint {
    position: absolute;
    right: 12px; top: 50%;
    transform: translateY(-50%);
    font-size: .7rem;
    color: var(--muted);
    font-family: sans-serif;
    letter-spacing: 0;
}

/* Payment instruction box */
.payment-instruction {
    border-radius: 12px;
    padding: 16px 18px;
    margin: 16px 0;
    text-align: left;
    font-size: .88rem;
    line-height: 1.7;
}
.pi-mpesa  { background: rgba(0,150,57,.08);  border: 1px solid rgba(0,150,57,.2);  color: #4ade80; }
.pi-equity { background: rgba(201,168,76,.08); border: 1px solid var(--border);      color: var(--gold); }
.pi-card   { background: rgba(99,102,241,.08); border: 1px solid rgba(99,102,241,.2);color: #a5b4fc; }
.pi-warning {
    background: rgba(255,193,7,.08);
    border: 1px solid rgba(255,193,7,.2);
    color: #ffc107;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: .82rem;
    margin-bottom: 10px;
    display: flex;
    align-items: flex-start;
    gap: 8px;
    text-align: left;
}

/* Steps for manual payment */
.steps { text-align: left; margin: 14px 0 0; }
.step {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 8px 0;
    border-bottom: 1px solid rgba(255,255,255,.04);
    font-size: .85rem;
    color: rgba(245,240,232,.75);
}
.step:last-child { border-bottom: none; }
.step-num {
    width: 22px; height: 22px;
    background: var(--gold);
    color: #000;
    border-radius: 50%;
    font-size: .7rem;
    font-weight: 800;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    margin-top: 1px;
}

/* CTA button */
.btn-gold {
    display: inline-block;
    background: var(--gold);
    color: #000;
    border: none;
    border-radius: 10px;
    padding: 12px 28px;
    font-weight: 700;
    font-size: .9rem;
    text-decoration: none;
    transition: background .2s;
    margin-top: 6px;
}
.btn-gold:hover { background: #E8C96A; color: #000; }

.divider { border: none; border-top: 1px solid rgba(255,255,255,.06); margin: 20px 0; }
</style>

@php
    $isManualEquity = $booking->payment_method === 'equity'
                   && $booking->status === 'pending'
                   && empty($booking->payment_reference);   // no ref = truly manual
    $isAutoEquity   = $booking->payment_method === 'equity'
                   && $booking->status === 'pending'
                   && !empty($booking->payment_reference);  // has ref = STK was sent
    $isAutoPayment  = (in_array($booking->payment_method, ['mpesa']) || $isAutoEquity)
                   && $booking->status === 'pending';
    $isFailed       = $booking->status === 'cancelled';
    $isConfirmed    = $booking->status === 'confirmed';

    // Jenga merchant code for manual instructions
    $merchantCode = config('services.jenga.merchant_code') ?: env('JENGA_MERCHANT_CODE', '');
    $supportEmail = config('mail.from.address', 'support@milesmontego.com');
@endphp

<div class="pending-page">
    <div class="container">
        <div class="pending-card">

            {{-- ── CONFIRMED ─────────────────────────────── --}}
            @if($isConfirmed)
                <div class="status-icon">✅</div>
                <span class="status-badge badge-confirmed">Payment Confirmed</span>
                <h3>Booking Confirmed!</h3>
                <p class="sub">Your tickets have been confirmed. Check your email for the e-ticket PDF.</p>
                <div class="ref-box" onclick="copyRef(this)" title="Click to copy">
                    {{ $booking->booking_ref }}
                    <span class="copy-hint">copy</span>
                </div>
                <a href="{{ route('events.booking.confirmation', $booking->booking_ref) }}" class="btn-gold">
                    View Confirmation →
                </a>

            {{-- ── CANCELLED / FAILED ────────────────────── --}}
            @elseif($isFailed)
                <div class="status-icon">❌</div>
                <span class="status-badge badge-failed">Payment Failed</span>
                <h3>Booking Cancelled</h3>
                <p class="sub">Your payment was not completed and the booking has been cancelled. No charge was made.</p>
                <hr class="divider">
                <a href="{{ route('events.show', $booking->event) }}" class="btn-gold">Try Again →</a>

            {{-- ── AUTO EQUITY (STK sent, polling) ─────── --}}
            @elseif($isAutoEquity)
                <div class="spinner-ring"></div>
                <span class="status-badge badge-pending">Awaiting Payment</span>
                <h3>Check Your Phone</h3>
                <div class="payment-instruction pi-equity">
                    📱 An M-Pesa prompt has been sent to <strong style="color:var(--text)">{{ $booking->phone }}</strong> via Equity/Jenga.<br>
                    Enter your M-Pesa PIN to complete the payment.
                </div>
                <p class="sub">Your booking reference is:</p>
                <div class="ref-box" onclick="copyRef(this)" title="Click to copy">
                    {{ $booking->booking_ref }}
                    <span class="copy-hint">copy</span>
                </div>
                <p style="font-size:.82rem;color:var(--muted);">
                    This page updates automatically. Do not close this tab.
                </p>

            {{-- ── MANUAL EQUITY PAYMENT ─────────────────── --}}
            @elseif($isManualEquity)
                <div class="status-icon">🏦</div>
                <span class="status-badge badge-manual">Manual Payment Required</span>
                <h3>Complete Your Payment</h3>
                <p class="sub">Follow the steps below to pay via Equity Bank. Your booking is reserved for <strong style="color:var(--gold)">30 minutes</strong>.</p>

                <div class="ref-box" onclick="copyRef(this)" title="Click to copy">
                    {{ $booking->booking_ref }}
                    <span class="copy-hint">copy</span>
                </div>

                @if(session('equity_warning'))
                <div class="pi-warning">
                    <span>⚠️</span>
                    <span>{{ session('equity_warning') }}</span>
                </div>
                @endif

                {{-- Payment instructions --}}
                <div class="payment-instruction pi-equity">
                    <strong style="display:block;margin-bottom:8px;">💳 Amount to Pay</strong>
                    <span style="font-size:1.3rem;font-weight:800;color:var(--gold)">
                        {{ $booking->currency }} {{ number_format($booking->total_amount, 2) }}
                    </span>
                </div>

                @if($merchantCode)
                <div class="steps">
                    <div class="step">
                        <div class="step-num">1</div>
                        <div>Open your <strong style="color:var(--text)">Equity Mobile</strong> app or dial <strong style="color:var(--text)">*247#</strong></div>
                    </div>
                    <div class="step">
                        <div class="step-num">2</div>
                        <div>Select <strong style="color:var(--text)">Pay Bill / EazzyPay</strong></div>
                    </div>
                    <div class="step">
                        <div class="step-num">3</div>
                        <div>Enter Merchant Code: <strong style="color:var(--gold);font-family:monospace;font-size:1rem;">{{ $merchantCode }}</strong></div>
                    </div>
                    <div class="step">
                        <div class="step-num">4</div>
                        <div>Enter Account/Reference: <strong style="color:var(--gold);font-family:monospace;font-size:.95rem;">{{ $booking->booking_ref }}</strong></div>
                    </div>
                    <div class="step">
                        <div class="step-num">5</div>
                        <div>Enter Amount: <strong style="color:var(--text)">{{ $booking->currency }} {{ number_format($booking->total_amount, 2) }}</strong></div>
                    </div>
                    <div class="step">
                        <div class="step-num">6</div>
                        <div>Confirm with your PIN. You'll receive an SMS confirmation.</div>
                    </div>
                </div>
                @else
                <div class="payment-instruction pi-equity" style="margin-top:10px;">
                    Please pay <strong>{{ $booking->currency }} {{ number_format($booking->total_amount, 2) }}</strong>
                    via Equity Bank and use reference <strong>{{ $booking->booking_ref }}</strong>.
                    Email your payment confirmation to
                    <a href="mailto:{{ $supportEmail }}" style="color:var(--gold)">{{ $supportEmail }}</a>.
                </div>
                @endif

                <hr class="divider">
                <p style="font-size:.8rem;color:var(--muted);">
                    Once payment is received, our team will confirm your booking and send your e-ticket to
                    <strong style="color:var(--text)">{{ $booking->email }}</strong> within a few minutes.
                </p>
                <p style="font-size:.78rem;color:var(--muted);margin-top:6px;">
                    Questions? Email <a href="mailto:{{ $supportEmail }}" style="color:var(--gold)">{{ $supportEmail }}</a>
                </p>

            {{-- ── AUTO PAYMENT (M-Pesa / card) ──────────── --}}
            @else
                <div class="spinner-ring"></div>
                <span class="status-badge badge-pending">Awaiting Payment</span>
                <h3>Waiting for Payment</h3>

                @if(session('mpesa_message'))
                <div class="payment-instruction pi-mpesa">
                    📱 {{ session('mpesa_message') }}
                </div>
                @endif

                @if(session('card_message'))
                <div class="payment-instruction pi-card">
                    💳 {{ session('card_message') }}
                </div>
                @endif

                <p class="sub">Your booking reference is:</p>
                <div class="ref-box" onclick="copyRef(this)" title="Click to copy">
                    {{ $booking->booking_ref }}
                    <span class="copy-hint">copy</span>
                </div>
                <p style="font-size:.82rem;color:var(--muted);">
                    This page updates automatically. Do not close this tab.
                </p>
            @endif

            <hr class="divider">
            <a href="{{ route('events.index') }}" style="color:var(--muted);font-size:.82rem;text-decoration:none;">
                ← Browse more events
            </a>
        </div>
    </div>
</div>

{{-- Poll for auto-payment methods (M-Pesa, equity STK) — NOT for manual equity --}}
@if($isAutoPayment)
<script>
const pollUrl    = '{{ route("events.booking.status", $booking->booking_ref) }}';
let attempts     = 0;
const maxAttempts = 72; // 6 min (every 5s)

function pollStatus() {
    if (attempts >= maxAttempts) {
        // Timed out — show message but don't crash
        const h3 = document.querySelector('.pending-card h3');
        if (h3) h3.textContent = 'Still waiting…';
        const spinner = document.querySelector('.spinner-ring');
        if (spinner) spinner.style.opacity = '0.3';
        return;
    }
    attempts++;

    fetch(pollUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'confirmed' && data.redirect) {
                window.location.href = data.redirect;
            } else if (data.status === 'cancelled') {
                window.location.reload();
            } else {
                setTimeout(pollStatus, 5000);
            }
        })
        .catch(() => setTimeout(pollStatus, 8000));
}

// Start polling after 5s
setTimeout(pollStatus, 5000);
</script>
@endif

<script>
function copyRef(el) {
    const text = el.textContent.replace('copy', '').trim();
    navigator.clipboard.writeText(text).then(() => {
        const hint = el.querySelector('.copy-hint');
        if (hint) { hint.textContent = 'copied!'; setTimeout(() => hint.textContent = 'copy', 2000); }
    }).catch(() => {});
}
</script>
@endsection
