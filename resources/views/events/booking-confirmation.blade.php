<?php $page = "events"; ?>
@extends('layout.mainlayout')

@section('content')
<style>
:root { --gold:#C9A84C; --dark:#0A0A0A; --dark3:#1A1A1A; --text:#F5F0E8; --muted:#7A7468; --border:rgba(201,168,76,.18); }
.confirm-page { background: var(--dark); min-height: 80vh; padding: 60px 0; }
.confirm-card {
    background: var(--dark3);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 48px 40px;
    max-width: 640px;
    margin: 0 auto;
}
.confirm-icon { font-size: 3.5rem; text-align: center; margin-bottom: 20px; }
.confirm-card h2 { color: var(--text); font-weight: 800; text-align: center; margin-bottom: 6px; }
.confirm-card .sub { color: var(--muted); text-align: center; font-size: .95rem; margin-bottom: 30px; }
.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid rgba(255,255,255,.05);
    font-size: .9rem;
}
.detail-row .lbl { color: var(--muted); }
.detail-row .val { color: var(--text); font-weight: 600; text-align: right; }
.ref-box {
    background: rgba(201,168,76,.08);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 16px;
    text-align: center;
    font-family: monospace;
    font-size: 1.3rem;
    color: var(--gold);
    letter-spacing: 2px;
    margin: 24px 0;
}
.action-btns { display: flex; gap: 12px; margin-top: 28px; flex-wrap: wrap; }
.btn-gold {
    background: var(--gold);
    color: #000;
    border: none;
    border-radius: 10px;
    padding: 12px 24px;
    font-weight: 700;
    font-size: .9rem;
    text-decoration: none;
    flex: 1;
    text-align: center;
    transition: background .2s;
}
.btn-gold:hover { background: #E8C96A; color: #000; }
.btn-outline-gold {
    background: transparent;
    color: var(--gold);
    border: 1px solid var(--gold);
    border-radius: 10px;
    padding: 12px 24px;
    font-weight: 600;
    font-size: .9rem;
    text-decoration: none;
    flex: 1;
    text-align: center;
    transition: all .2s;
}
.btn-outline-gold:hover { background: var(--gold); color: #000; }
</style>

<div class="confirm-page">
    <div class="container">
        <div class="confirm-card">
            <div class="confirm-icon">🎟️</div>
            <h2>You're In!</h2>
            <p class="sub">Your booking is confirmed. Check your email for the e-ticket PDF.</p>

            <div class="ref-box">{{ $booking->booking_ref }}</div>

            <div class="detail-row">
                <span class="lbl">Event</span>
                <span class="val">{{ $booking->event->name }}</span>
            </div>
            <div class="detail-row">
                <span class="lbl">Date & Time</span>
                <span class="val">{{ $booking->event->start_date->format('D, d M Y · g:i A') }}</span>
            </div>
            <div class="detail-row">
                <span class="lbl">Venue</span>
                <span class="val">{{ $booking->event->venue }}</span>
            </div>
            <div class="detail-row">
                <span class="lbl">Ticket Tier</span>
                <span class="val">{{ $booking->ticketTier->name }}</span>
            </div>
            <div class="detail-row">
                <span class="lbl">Quantity</span>
                <span class="val">{{ $booking->quantity }} ticket{{ $booking->quantity > 1 ? 's' : '' }}</span>
            </div>
            <div class="detail-row">
                <span class="lbl">Attendee</span>
                <span class="val">{{ $booking->full_name }}</span>
            </div>
            <div class="detail-row">
                <span class="lbl">Email</span>
                <span class="val">{{ $booking->email }}</span>
            </div>
            <div class="detail-row">
                <span class="lbl">Total Paid</span>
                <span class="val" style="color:var(--gold)">{{ $booking->currency }} {{ number_format($booking->total_amount) }}</span>
            </div>
            <div class="detail-row">
                <span class="lbl">Payment Method</span>
                <span class="val">{{ strtoupper($booking->payment_method) }}</span>
            </div>

            <div class="action-btns">
                @if(auth()->check())
                <a href="{{ route('events.ticket.download', $booking->booking_ref) }}" class="btn-gold">
                    ⬇ Download PDF Ticket
                </a>
                <a href="{{ route('events.my-tickets') }}" class="btn-outline-gold">
                    My Tickets
                </a>
                @else
                <a href="{{ route('register') }}" class="btn-gold">
                    Create Account to Manage Tickets
                </a>
                @endif
            </div>

            <p style="text-align:center;margin-top:20px;font-size:.8rem;color:var(--muted);">
                A confirmation email has been sent to <strong style="color:var(--text)">{{ $booking->email }}</strong>
            </p>
        </div>
    </div>
</div>
@endsection
