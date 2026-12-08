<?php $page = "events"; ?>
@extends('layout.mainlayout')

@section('content')
<style>
/* ─── Google Fonts ─────────────────────────────── */
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap');

/* ─── Design Tokens (Miles Montego palette) ────── */
:root {
    --mm-teal:      #fc4c00;
    --mm-teal-dk:   #e04300;
    --mm-teal-lt:   #fff1ec;
    --mm-blue:      #1a1a2e;
    --mm-orange:    #fc4c00;
    --mm-amber:     #f7b84b;
    --mm-white:     #ffffff;
    --mm-bg:        #f8f9fc;
    --mm-surface:   #ffffff;
    --mm-border:    #e9ebf0;
    --mm-text:      #212529;
    --mm-sub:       #495057;
    --mm-muted:     #878a99;
    --mm-shadow-sm: 0 2px 8px rgba(56,65,74,.08);
    --mm-shadow-md: 0 4px 24px rgba(56,65,74,.12);
    --mm-shadow-lg: 0 8px 40px rgba(56,65,74,.16);
    --mm-radius-sm: 8px;
    --mm-radius:    14px;
    --mm-radius-lg: 20px;
    --ff-display:   'Syne', sans-serif;
    --ff-body:      'DM Sans', sans-serif;
}

body { font-family: var(--ff-body); background: var(--mm-bg); color: var(--mm-text); }

/* ─── Breadcrumb bar ────────────────────────────── */
.event-breadcrumb {
    background: var(--mm-white);
    border-bottom: 1px solid var(--mm-border);
    padding: 12px 0;
}
.event-breadcrumb .breadcrumb {
    margin: 0;
    font-size: .82rem;
    color: var(--mm-muted);
}
.event-breadcrumb .breadcrumb-item + .breadcrumb-item::before { color: var(--mm-muted); }
.event-breadcrumb .breadcrumb-item a { color: var(--mm-teal); text-decoration: none; }
.event-breadcrumb .breadcrumb-item.active { color: var(--mm-sub); font-weight: 500; }

/* ─── Hero ──────────────────────────────────────── */
.event-hero {
    position: relative;
    height: clamp(340px, 46vw, 540px);
    overflow: hidden;
    background: #1a2340;
}
.event-hero img {
    width: 100%; height: 100%;
    object-fit: cover;
    opacity: .72;
    transition: transform 6s ease;
}
.event-hero:hover img { transform: scale(1.03); }
.event-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to top,
        rgba(10,14,30,.92) 0%,
        rgba(10,14,30,.45) 50%,
        rgba(10,14,30,.1) 100%
    );
    display: flex;
    align-items: flex-end;
    padding: 48px;
}
.event-hero-content { width: 100%; max-width: 780px; }

.category-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--mm-teal);
    color: #fff;
    font-size: .72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .8px;
    padding: 5px 14px;
    border-radius: 50px;
    margin-bottom: 14px;
}

.event-hero-content h1 {
    font-family: var(--ff-display);
    font-size: clamp(1.9rem, 4.5vw, 3.4rem);
    color: #fff;
    line-height: 1.1;
    margin-bottom: 16px;
    letter-spacing: -.3px;
}

.hero-meta-row {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.hero-meta-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(255,255,255,.12);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.18);
    color: rgba(255,255,255,.92);
    font-size: .82rem;
    font-weight: 500;
    padding: 6px 14px;
    border-radius: 50px;
}
.hero-meta-badge i { color: var(--mm-teal); font-size: .85rem; }

/* ─── Layout wrapper ────────────────────────────── */
.event-body { padding: 36px 0 64px; }

/* ─── Section card ──────────────────────────────── */
.info-card {
    background: var(--mm-white);
    border: 1px solid var(--mm-border);
    border-radius: var(--mm-radius);
    box-shadow: var(--mm-shadow-sm);
    padding: 28px 30px;
    margin-bottom: 20px;
}
.info-card h5 {
    font-family: var(--ff-display);
    font-size: 1rem;
    font-weight: 700;
    color: var(--mm-text);
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--mm-teal-lt);
    display: flex;
    align-items: center;
    gap: 8px;
}
.info-card h5 i { color: var(--mm-teal); font-size: 1rem; }

.event-description {
    color: var(--mm-sub);
    line-height: 1.85;
    font-size: .93rem;
}

/* ─── What's included list ──────────────────────── */
.expect-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 10px;
}
.expect-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    background: var(--mm-teal-lt);
    border-radius: var(--mm-radius-sm);
    padding: 10px 14px;
    font-size: .85rem;
    color: var(--mm-sub);
    font-weight: 500;
    line-height: 1.4;
}
.expect-item .check {
    width: 20px; height: 20px;
    background: var(--mm-teal);
    border-radius: 50%;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: .65rem;
    margin-top: 1px;
}

/* ─── Ticket Tier Cards ─────────────────────────── */
.tier-card {
    background: var(--mm-white);
    border: 1.5px solid var(--mm-border);
    border-radius: var(--mm-radius-sm);
    padding: 13px 15px;
    cursor: pointer;
    transition: border-color .2s, box-shadow .2s, transform .18s;
    position: relative;
    margin-bottom: 9px;
    display: flex;
    gap: 12px;
    align-items: center;
}
.tier-card:hover:not(.sold-out) {
    border-color: var(--mm-teal);
    box-shadow: 0 0 0 3px rgba(252,76,0,.07);
    transform: translateY(-1px);
}
.tier-card.selected {
    border-color: var(--mm-teal);
    background: #fff6f2;
    box-shadow: 0 0 0 3px rgba(252,76,0,.1);
    transform: translateY(-1px);
}
.tier-card.sold-out { opacity: .55; cursor: not-allowed; }

.tier-radio {
    width: 17px; height: 17px;
    border-radius: 50%;
    border: 2px solid var(--mm-border);
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    transition: border-color .2s, background .2s;
}
.tier-card.selected .tier-radio {
    border-color: var(--mm-teal);
    background: var(--mm-teal);
}
.tier-card.selected .tier-radio::after {
    content: '';
    width: 6px; height: 6px;
    background: #fff;
    border-radius: 50%;
}

.tier-body { flex: 1; min-width: 0; }
.tier-name {
    font-family: var(--ff-display);
    font-size: .88rem;
    font-weight: 700;
    color: var(--mm-text);
    margin-bottom: 2px;
    line-height: 1.3;
}
.tier-desc { font-size: .78rem; color: var(--mm-muted); margin-bottom: 5px; line-height: 1.4; }
.tier-inclusions { margin: 0; padding: 0; list-style: none; display: flex; flex-wrap: wrap; gap: 0 12px; }
.tier-inclusions li {
    font-size: .75rem;
    color: var(--mm-sub);
    padding: 1px 0;
    display: flex; align-items: center; gap: 5px;
}
.tier-inclusions li::before {
    content: '✓';
    font-weight: 800;
    color: var(--mm-teal);
    font-size: .68rem;
}

.tier-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 5px;
    flex-shrink: 0;
}
.tier-price {
    font-family: var(--ff-display);
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--mm-teal-dk);
    white-space: nowrap;
    line-height: 1.2;
}
.tier-price small { font-size: .66rem; color: var(--mm-muted); font-weight: 400; font-family: var(--ff-body); }

.tier-badge {
    font-size: .67rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 50px;
    white-space: nowrap;
}
.tier-badge.available { background: #d1fae5; color: #065f46; }
.tier-badge.low       { background: #fff3cd; color: #92400e; }
.tier-badge.sold      { background: #fee2e2; color: #991b1b; }

/* ─── Sidebar ───────────────────────────────────── */
.booking-sidebar {
    position: sticky;
    top: 80px;
}
.booking-card {
    background: var(--mm-white);
    border: 1px solid var(--mm-border);
    border-radius: var(--mm-radius-lg);
    box-shadow: var(--mm-shadow-md);
    overflow: hidden;
}
.booking-card-header {
    background: linear-gradient(135deg, #1a1a2e 0%, #2d2d4e 100%);
    padding: 22px 24px;
    color: #fff;
}
.booking-card-header .label {
    font-size: .75rem;
    text-transform: uppercase;
    letter-spacing: .8px;
    opacity: .7;
    font-weight: 600;
    margin-bottom: 4px;
}
.booking-card-header .from-price {
    font-family: var(--ff-display);
    font-size: 1.7rem;
    font-weight: 800;
    line-height: 1;
}
.booking-card-header .from-price span { font-size: .8rem; font-weight: 400; opacity: .7; font-family: var(--ff-body); }
.booking-card-body { padding: 22px 24px; }

/* Tier mini display in sidebar */
.selected-tier-chip {
    background: var(--mm-teal-lt);
    border: 1px solid rgba(10,179,156,.2);
    border-radius: var(--mm-radius-sm);
    padding: 10px 14px;
    margin-bottom: 18px;
    display: none;
}
.selected-tier-chip .label { font-size: .72rem; color: var(--mm-muted); margin-bottom: 2px; text-transform: uppercase; letter-spacing: .5px; }
.selected-tier-chip .name  { font-weight: 700; font-size: .9rem; color: var(--mm-teal-dk); }

/* Quantity */
.qty-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
.qty-label { font-size: .85rem; font-weight: 600; color: var(--mm-sub); }
.qty-control {
    display: flex;
    align-items: center;
    border: 1.5px solid var(--mm-border);
    border-radius: var(--mm-radius-sm);
    overflow: hidden;
    background: var(--mm-bg);
}
.qty-btn {
    width: 36px; height: 36px;
    background: transparent;
    border: none;
    color: var(--mm-sub);
    font-size: 1.1rem;
    cursor: pointer;
    transition: background .15s, color .15s;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700;
}
.qty-btn:hover { background: var(--mm-teal); color: #fff; }
.qty-input {
    width: 44px; height: 36px;
    border: none;
    background: var(--mm-white);
    border-left: 1.5px solid var(--mm-border);
    border-right: 1.5px solid var(--mm-border);
    text-align: center;
    font-size: .95rem;
    font-weight: 700;
    color: var(--mm-text);
}
.qty-input:focus { outline: none; }

/* Divider */
.sidebar-divider { border: none; border-top: 1px solid var(--mm-border); margin: 14px 0; }

/* Total row */
.total-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; }
.total-label { font-size: .9rem; font-weight: 600; color: var(--mm-sub); }
.total-amount {
    font-family: var(--ff-display);
    font-size: 1.55rem;
    font-weight: 800;
    color: var(--mm-text);
}

/* Checkout button */
.btn-checkout {
    display: block;
    width: 100%;
    padding: 14px 24px;
    background: var(--mm-teal);
    color: #fff !important;
    border: none;
    border-radius: var(--mm-radius-sm);
    font-size: .95rem;
    font-weight: 700;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: background .2s, transform .15s, box-shadow .2s;
    letter-spacing: .2px;
}
.btn-checkout:hover:not(.disabled) {
    background: var(--mm-teal-dk);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(252,76,0,.3);
}
.btn-checkout.disabled {
    background: #c8ccd8;
    color: #7a7e92 !important;
    cursor: not-allowed;
    transform: none !important;
    box-shadow: none !important;
    pointer-events: none;
}

/* Payment icons row */
.payment-icons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 14px;
}
.payment-icons .pay-tag {
    font-size: .72rem;
    background: var(--mm-bg);
    border: 1px solid var(--mm-border);
    border-radius: 6px;
    padding: 4px 10px;
    color: var(--mm-muted);
    font-weight: 600;
}

/* ─── Security strip ────────────────────────────── */
.security-strip {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: .75rem;
    color: var(--mm-muted);
    margin-top: 10px;
}
.security-strip i { color: var(--mm-teal); }

/* ─── Responsive ────────────────────────────────── */
@media (max-width: 768px) {
    .event-hero-overlay { padding: 24px 20px; }
    .tier-card { gap: 10px; }
    .tier-right { flex-direction: row; align-items: center; gap: 8px; }
}
</style>

<!-- Breadcrumb -->
<div class="event-breadcrumb">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/events') }}">Events</a></li>
                <li class="breadcrumb-item active">{{ Str::limit($event->name, 40) }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Hero -->
<div class="event-hero">
    @if($event->banner)
        <img src="{{ asset('storage/' . $event->banner) }}" alt="{{ $event->name }}">
    @elseif($event->thumbnail)
        <img src="{{ asset('storage/' . $event->thumbnail) }}" alt="{{ $event->name }}">
    @else
        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1400&q=80" alt="{{ $event->name }}">
    @endif
    <div class="event-hero-overlay">
        <div class="event-hero-content">
            <div class="category-pill">{{ $event->category_emoji }} {{ ucfirst($event->category) }}</div>
            <h1>{{ $event->name }}</h1>
            <div class="hero-meta-row">
                <span class="hero-meta-badge">
                    <i class="isax isax-calendar-1"></i>
                    {{ $event->start_date->format('D, d M Y') }}
                </span>
                <span class="hero-meta-badge">
                    <i class="isax isax-clock-1"></i>
                    {{ $event->start_date->format('g:i A') }}
                </span>
                <span class="hero-meta-badge">
                    <i class="isax isax-location-1"></i>
                    {{ $event->venue }}@if($event->city), {{ $event->city }}@endif
                </span>
                @if($event->organiser)
                <span class="hero-meta-badge">
                    <i class="isax isax-user-1"></i>
                    {{ $event->organiser }}
                </span>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Body -->
<div class="event-body">
    <div class="container">

        @if($event->is_ended)
        <div class="alert" style="background:#f8f9fa;border:1.5px solid #dee2e6;border-radius:12px;padding:16px 22px;margin-bottom:24px;display:flex;align-items:center;gap:12px;">
            <span style="font-size:1.4rem;">🚫</span>
            <div>
                <strong style="color:#495057;">This event has ended.</strong>
                <span style="color:#6c757d;font-size:.9rem;"> Ticket booking is no longer available. Browse other upcoming events below.</span>
                <a href="{{ route('events.index') }}" style="margin-left:10px;color:var(--mm-teal);font-weight:600;font-size:.9rem;">View Events →</a>
            </div>
        </div>
        @endif

        <div class="row g-4 align-items-start">

            <!-- ── Left column ───────────────────── -->
            <div class="col-lg-8">

                @if($event->description)
                <div class="info-card">
                    <h5><i class="isax isax-info-circle-1"></i> About This Event</h5>
                    <div class="event-description">{!! nl2br(e($event->description)) !!}</div>
                </div>
                @endif

                @if($event->what_to_expect && count($event->what_to_expect))
                <div class="info-card">
                    <h5><i class="isax isax-tick-circle-1"></i> What's Included</h5>
                    <div class="expect-grid">
                        @foreach($event->what_to_expect as $item)
                        <div class="expect-item">
                            <div class="check">✓</div>
                            <span>{{ $item }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($event->awardCategories->isNotEmpty())
                <div class="info-card" id="awards">
                    <h5><i class="isax isax-cup"></i> Awards &amp; Voting</h5>
                    <p style="color:var(--mm-sub);font-size:.92rem;margin-bottom:14px;">
                        This event hosts {{ $event->awardCategories->count() }} award
                        {{ \Illuminate\Support\Str::plural('category', $event->awardCategories->count()) }}.
                        Nominate someone or vote for your favourite.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($event->awardCategories as $awardCategory)
                            <a href="{{ route('awards.category', ['event' => $event->slug, 'category' => $awardCategory->slug]) }}"
                               class="badge"
                               style="background:var(--mm-teal-lt);color:var(--mm-teal);font-weight:600;text-decoration:none;padding:8px 14px;border-radius:50px;">
                                {{ $awardCategory->name }}
                            </a>
                        @endforeach
                    </div>
                    @php
                        $openNomination = $event->awardCategories->first(fn ($c) => $c->nominationsOpen());
                    @endphp
                    <div class="d-flex flex-wrap gap-2">
                        @if($openNomination)
                            <a href="{{ route('awards.nominate', ['event' => $event->slug, 'category' => $openNomination->slug]) }}"
                               class="btn btn-primary btn-sm">
                                <i class="isax isax-user-add me-1"></i> Nominate someone
                            </a>
                        @endif
                        <a href="{{ route('awards.index', $event) }}"
                           class="btn btn-outline-secondary btn-sm">
                            Open the awards ballot →
                        </a>
                    </div>
                </div>
                @elseif($event->has_awards)
                <div class="info-card" id="awards">
                    <h5><i class="isax isax-cup"></i> Awards &amp; Voting</h5>
                    <p style="color:var(--mm-sub);font-size:.92rem;margin-bottom:0;">
                        This is an awards event. Categories, nominees and the ballot will appear here as soon as
                        they are published.
                    </p>
                </div>
                @endif

                <!-- Ticket Tiers -->
                <div class="info-card">
                    <h5><i class="isax isax-ticket-1"></i> Select Your Ticket</h5>
                    @forelse($event->ticketTiers as $tier)
                    <div class="tier-card {{ $tier->is_sold_out ? 'sold-out' : '' }}"
                         data-tier-id="{{ $tier->id }}"
                         data-price="{{ $tier->price }}"
                         data-max="{{ $tier->max_per_order }}"
                         data-sold-out="{{ $tier->is_sold_out ? 'true' : 'false' }}"
                         onclick="selectTier(this)">

                        <div class="tier-radio"></div>

                        <div class="tier-body">
                            <div class="tier-name">{{ $tier->name }}</div>
                            @if($tier->description)
                            <div class="tier-desc">{{ $tier->description }}</div>
                            @endif
                            @if($tier->inclusions && count($tier->inclusions))
                            <ul class="tier-inclusions">
                                @foreach($tier->inclusions as $inc)
                                <li>{{ $inc }}</li>
                                @endforeach
                            </ul>
                            @endif
                        </div>

                        <div class="tier-right">
                            <div class="tier-price">
                                KSh {{ number_format($tier->price) }}<small> /ticket</small>
                            </div>
                            @if($tier->is_sold_out)
                                <span class="tier-badge sold">Sold Out</span>
                            @elseif($tier->remaining <= 10)
                                <span class="tier-badge low">{{ $tier->remaining }} left</span>
                            @else
                                <span class="tier-badge available">Available</span>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p style="color:var(--mm-muted);font-size:.9rem;text-align:center;padding:20px 0;">
                        No ticket tiers available yet.
                    </p>
                    @endforelse
                </div>

            </div>

            <!-- ── Right: Booking sidebar ─────────── -->
            <div class="col-lg-4">
                <div class="booking-sidebar">
                    <div class="booking-card">

                        <!-- Header with from-price -->
                        <div class="booking-card-header">
                            <div class="label">Starting from</div>
                            <div class="from-price">
                                KSh {{ number_format($event->ticketTiers->where('is_sold_out', false)->min('price') ?? 0) }}
                                <span>/ ticket</span>
                            </div>
                        </div>

                        <div class="booking-card-body">

                            <!-- Selected tier chip -->
                            <div class="selected-tier-chip" id="selectedTierDisplay">
                                <div class="label">Selected Tier</div>
                                <div class="name" id="selectedTierName"></div>
                            </div>

                            <!-- Quantity -->
                            <div class="qty-row">
                                <span class="qty-label">Quantity</span>
                                <div class="qty-control">
                                    <button class="qty-btn" type="button" onclick="changeQty(-1)">−</button>
                                    <input class="qty-input" type="number" id="qtyInput" value="1" min="1" max="10" readonly>
                                    <button class="qty-btn" type="button" onclick="changeQty(1)">+</button>
                                </div>
                            </div>

                            <hr class="sidebar-divider">

                            <!-- Total -->
                            <div class="total-row">
                                <span class="total-label">Total</span>
                                <span class="total-amount" id="totalAmount">KSh 0</span>
                            </div>

                            <!-- CTA -->
                            @if($event->is_ended)
                            <div class="btn-checkout disabled" style="background:#6c757d;color:#fff;text-align:center;padding:14px 24px;border-radius:8px;font-weight:700;cursor:not-allowed;">
                                🚫 Event Has Ended
                            </div>
                            @else
                            <a href="#"
                               id="checkoutBtn"
                               class="btn-checkout disabled">
                                Select a Ticket Tier
                            </a>
                            @endif

                            <!-- Payment options -->
                            <div class="payment-icons">
                                <span class="pay-tag">M-Pesa</span>
                                <span class="pay-tag">Equity</span>
                                <span class="pay-tag">Visa</span>
                            </div>

                            <!-- Security note -->
                            <div class="security-strip">
                                <i class="isax isax-lock-1"></i>
                                Secure &amp; encrypted checkout
                            </div>
                        </div>
                    </div>

                    <!-- Quick event meta card -->
                    <div class="info-card mt-3">
                        <h5><i class="isax isax-calendar-2"></i> Event Details</h5>
                        <div style="display:flex;flex-direction:column;gap:12px;">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:36px;height:36px;background:var(--mm-teal-lt);border-radius:var(--mm-radius-sm);display:flex;align-items:center;justify-content:center;color:var(--mm-teal);flex-shrink:0;">
                                    <i class="isax isax-calendar-1"></i>
                                </div>
                                <div>
                                    <div style="font-size:.7rem;color:var(--mm-muted);text-transform:uppercase;letter-spacing:.5px;font-weight:600;">Date & Time</div>
                                    <div style="font-size:.88rem;font-weight:600;color:var(--mm-text);">{{ $event->start_date->format('D, d M Y · g:i A') }}</div>
                                </div>
                            </div>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:36px;height:36px;background:var(--mm-teal-lt);border-radius:var(--mm-radius-sm);display:flex;align-items:center;justify-content:center;color:var(--mm-teal);flex-shrink:0;">
                                    <i class="isax isax-location-1"></i>
                                </div>
                                <div>
                                    <div style="font-size:.7rem;color:var(--mm-muted);text-transform:uppercase;letter-spacing:.5px;font-weight:600;">Venue</div>
                                    <div style="font-size:.88rem;font-weight:600;color:var(--mm-text);">{{ $event->venue }}@if($event->city), {{ $event->city }}@endif</div>
                                </div>
                            </div>
                            @if($event->organiser)
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:36px;height:36px;background:var(--mm-teal-lt);border-radius:var(--mm-radius-sm);display:flex;align-items:center;justify-content:center;color:var(--mm-teal);flex-shrink:0;">
                                    <i class="isax isax-user-1"></i>
                                </div>
                                <div>
                                    <div style="font-size:.7rem;color:var(--mm-muted);text-transform:uppercase;letter-spacing:.5px;font-weight:600;">Organiser</div>
                                    <div style="font-size:.88rem;font-weight:600;color:var(--mm-text);">{{ $event->organiser }}</div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
let selectedTierId = null;
let selectedPrice  = 0;
let selectedMax    = 10;

function selectTier(el) {
    if (el.dataset.soldOut === 'true') return;
    @if($event->is_ended) return; @endif

    document.querySelectorAll('.tier-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');

    selectedTierId = el.dataset.tierId;
    selectedPrice  = parseFloat(el.dataset.price);
    selectedMax    = parseInt(el.dataset.max);

    const qtyInput = document.getElementById('qtyInput');
    qtyInput.max   = selectedMax;
    if (parseInt(qtyInput.value) > selectedMax) qtyInput.value = selectedMax;

    const chipEl = document.getElementById('selectedTierDisplay');
    chipEl.style.display = 'block';
    document.getElementById('selectedTierName').textContent =
        el.querySelector('.tier-name').textContent.trim();

    updateTotal();
    updateCheckoutBtn();
}

function changeQty(delta) {
    const input = document.getElementById('qtyInput');
    let val = parseInt(input.value) + delta;
    val = Math.max(1, Math.min(selectedMax || 10, val));
    input.value = val;
    updateTotal();
    updateCheckoutBtn();
}

function updateTotal() {
    const qty   = parseInt(document.getElementById('qtyInput').value) || 1;
    const total = selectedPrice * qty;
    document.getElementById('totalAmount').textContent =
        'KSh ' + total.toLocaleString('en-KE', { minimumFractionDigits: 0 });
}

function updateCheckoutBtn() {
    const btn = document.getElementById('checkoutBtn');
    if (!selectedTierId) {
        btn.className = 'btn-checkout disabled';
        btn.textContent = 'Select a Ticket Tier';
        btn.removeAttribute('href');
        return;
    }
    const qty = document.getElementById('qtyInput').value;
    btn.className = 'btn-checkout';
    btn.textContent = 'Get Tickets →';
    btn.href = '{{ route("events.checkout", $event) }}?tier=' + selectedTierId + '&qty=' + qty;
}

document.getElementById('qtyInput').addEventListener('change', function () {
    updateTotal();
    updateCheckoutBtn();
});

// Auto-select first available tier
document.addEventListener('DOMContentLoaded', function () {
    const first = document.querySelector('.tier-card:not(.sold-out)');
    if (first) selectTier(first);
});
</script>
@endsection