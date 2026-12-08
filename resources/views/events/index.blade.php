<?php $page = "events"; ?>
@extends('layout.mainlayout')

@section('content')
<style>
/* ── Events Listing ─────────────────────────────────────── */
:root {
    --gold:   #C9A84C;
    --gold-lt:#E8C96A;
    --dark:   #0A0A0A;
    --dark2:  #111111;
    --dark3:  #1A1A1A;
    --dark4:  #222222;
    --text:   #F5F0E8;
    --muted:  #7A7468;
    --border: rgba(201,168,76,.18);
}

.events-hero {
    background: linear-gradient(135deg, var(--dark) 0%, #0d0d0d 50%, #0a0a0a 100%);
    padding: 120px 0 60px; /* top padding accounts for fixed site header (~70px) */
    border-bottom: 1px solid var(--border);
    position: relative;
    overflow: hidden;
}
.events-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 60% 80% at 70% 50%, rgba(201,168,76,.06) 0%, transparent 70%);
    pointer-events: none;
}
.events-hero h1 {
    font-family: 'Bebas Neue', sans-serif;
    font-size: clamp(2.8rem, 6vw, 5rem);
    color: var(--text);
    letter-spacing: 2px;
    line-height: 1;
}
.events-hero h1 span { color: var(--gold); }
.events-hero p { color: var(--muted); font-size: 1.05rem; }
.live-count {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(201,168,76,.12);
    border: 1px solid var(--border);
    border-radius: 50px;
    padding: 6px 18px;
    color: var(--gold);
    font-size: .85rem;
    font-weight: 600;
    letter-spacing: .5px;
}
.live-count .dot {
    width: 8px; height: 8px;
    background: var(--gold);
    border-radius: 50%;
    animation: pulse 1.5s infinite;
}
@keyframes pulse {
    0%,100% { opacity: 1; transform: scale(1); }
    50%      { opacity: .5; transform: scale(1.3); }
}

/* Filter bar */
.filter-bar {
    background: var(--dark2);
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 100;
    padding: 14px 0;
}
.filter-bar .container { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.filter-btn {
    background: transparent;
    border: 1px solid rgba(255,255,255,.1);
    color: var(--muted);
    border-radius: 50px;
    padding: 7px 20px;
    font-size: .85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all .2s;
    text-decoration: none;
}
.filter-btn:hover, .filter-btn.active {
    background: var(--gold);
    border-color: var(--gold);
    color: #000;
}
.search-box {
    margin-left: auto;
    position: relative;
}
.search-box input {
    background: var(--dark3);
    border: 1px solid rgba(255,255,255,.1);
    color: var(--text);
    border-radius: 50px;
    padding: 8px 18px 8px 40px;
    font-size: .85rem;
    width: 220px;
    transition: border-color .2s;
}
.search-box input:focus {
    outline: none;
    border-color: var(--gold);
    background: var(--dark3);
    color: var(--text);
}
.search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 15px;
}

/* Event cards */
.events-grid { padding: 50px 0; background: var(--dark); min-height: 60vh; }
.event-card {
    background: var(--dark3);
    border: 1px solid rgba(255,255,255,.06);
    border-radius: 16px;
    overflow: hidden;
    transition: border-color .25s, transform .25s, box-shadow .25s;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.event-card:hover {
    border-color: var(--gold);
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(201,168,76,.15);
}
.event-card-img {
    position: relative;
    height: 200px;
    overflow: hidden;
}
.event-card-img img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform .4s;
}
.event-card:hover .event-card-img img { transform: scale(1.05); }
.category-badge {
    position: absolute;
    top: 12px; left: 12px;
    background: rgba(0,0,0,.75);
    backdrop-filter: blur(6px);
    border: 1px solid var(--border);
    border-radius: 50px;
    padding: 4px 12px;
    font-size: .75rem;
    font-weight: 600;
    color: var(--gold);
    text-transform: uppercase;
    letter-spacing: .5px;
}
.avail-badge {
    position: absolute;
    top: 12px; right: 12px;
    border-radius: 50px;
    padding: 4px 12px;
    font-size: .72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.avail-badge.available  { background: rgba(25,135,84,.85); color: #fff; }
.avail-badge.almost     { background: rgba(255,193,7,.85);  color: #000; }
.avail-badge.sold-out   { background: rgba(220,53,69,.85);  color: #fff; }
.avail-badge.ended      { background: rgba(108,117,125,.85); color: #fff; }

.event-card-body { padding: 20px; flex: 1; display: flex; flex-direction: column; }
.event-name {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 6px;
    line-height: 1.3;
}
.event-organiser { font-size: .8rem; color: var(--muted); margin-bottom: 12px; }
.event-meta { display: flex; flex-direction: column; gap: 5px; margin-bottom: 16px; }
.event-meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: .82rem;
    color: var(--muted);
}
.event-meta-item i { color: var(--gold); font-size: 14px; width: 16px; }
.event-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: auto;
    padding-top: 16px;
    border-top: 1px solid rgba(255,255,255,.06);
}
.event-price { font-size: .8rem; color: var(--muted); }
.event-price strong { font-size: 1.1rem; color: var(--gold); display: block; }
.btn-get-tickets {
    background: var(--gold);
    color: #000;
    border: none;
    border-radius: 8px;
    padding: 9px 20px;
    font-size: .82rem;
    font-weight: 700;
    text-decoration: none;
    transition: background .2s, transform .15s;
    letter-spacing: .3px;
}
.btn-get-tickets:hover {
    background: var(--gold-lt);
    color: #000;
    transform: scale(1.03);
}

.no-events {
    text-align: center;
    padding: 80px 20px;
    color: var(--muted);
}
.no-events i { font-size: 3rem; color: var(--border); margin-bottom: 16px; display: block; }
</style>

<!-- Hero -->
<section class="events-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="live-count mb-3">
                    <span class="dot"></span>
                    {{ $totalCount }} Live {{ Str::plural('Event', $totalCount) }}
                </div>
                <h1>Discover <span>Events</span><br>Worth Attending</h1>
                <p class="mt-3 mb-0">Sports, music, travel, networking and more — book your tickets in seconds.</p>
            </div>
        </div>
    </div>
</section>

<!-- Sticky filter bar -->
<div class="filter-bar">
    <div class="container">
        @foreach($categories as $cat)
            <a href="{{ route('events.index', array_merge(request()->except('category','page'), ['category' => $cat])) }}"
               class="filter-btn {{ request('category', 'all') === $cat ? 'active' : '' }}">
                @if($cat !== 'all'){{ ucfirst($cat) }}@else All @endif
            </a>
        @endforeach

        <div class="search-box">
            <i class="isax isax-search-normal-1"></i>
            <input type="text" id="eventSearch" placeholder="Search events…"
                   value="{{ request('q') }}" autocomplete="off">
        </div>
    </div>
</div>

<!-- Grid -->
<section class="events-grid">
    <div class="container">
        @if($events->isEmpty())
            <div class="no-events">
                <i class="isax isax-ticket-2"></i>
                <h5 style="color: var(--text)">No events found</h5>
                <p>Try a different category or search term.</p>
            </div>
        @else
        <div class="row g-4" id="eventsGrid">
            @foreach($events as $event)
            <div class="col-lg-4 col-md-6 event-item">
                <div class="event-card">
                    <div class="event-card-img">
                        @if($event->thumbnail)
                            <img src="{{ asset('storage/' . $event->thumbnail) }}" alt="{{ $event->name }}">
                        @else
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&q=80" alt="{{ $event->name }}">
                        @endif
                        <span class="category-badge">{{ $event->category_emoji }} {{ ucfirst($event->category) }}</span>
                        <span class="avail-badge {{ $event->availability_label === 'Sold Out' ? 'sold-out' : ($event->availability_label === 'Almost Full' ? 'almost' : ($event->availability_label === 'Ended' ? 'ended' : 'available')) }}">
                            {{ $event->availability_label }}
                        </span>
                    </div>
                    <div class="event-card-body">
                        <div class="event-name">{{ $event->name }}</div>
                        @if($event->organiser)
                        <div class="event-organiser">by {{ $event->organiser }}</div>
                        @endif
                        <div class="event-meta">
                            <div class="event-meta-item">
                                <i class="isax isax-calendar-1"></i>
                                {{ $event->start_date->format('D, d M Y') }}
                            </div>
                            <div class="event-meta-item">
                                <i class="isax isax-clock-1"></i>
                                {{ $event->start_date->format('g:i A') }}
                            </div>
                            <div class="event-meta-item">
                                <i class="isax isax-location-1"></i>
                                {{ $event->venue }}@if($event->city), {{ $event->city }}@endif
                            </div>
                        </div>
                        <div class="event-card-footer">
                            <div class="event-price">
                                From
                                <strong>KSh {{ number_format($event->min_price) }}</strong>
                            </div>
                            @if($event->availability_label === 'Ended')
                                <span class="btn-get-tickets" style="background:#555;color:#aaa;cursor:not-allowed;">Event Ended</span>
                            @elseif($event->availability_label !== 'Sold Out')
                                <a href="{{ route('events.show', $event) }}" class="btn-get-tickets">Get Tickets</a>
                            @else
                                <span class="btn-get-tickets" style="background:#444;cursor:not-allowed;">Sold Out</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-5 d-flex justify-content-center">
            {{ $events->links() }}
        </div>
        @endif
    </div>
</section>

<script>
// Client-side search filter
const searchInput = document.getElementById('eventSearch');
let searchTimer;

searchInput?.addEventListener('input', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        const q = this.value.trim();
        const url = new URL(window.location.href);
        if (q) {
            url.searchParams.set('q', q);
        } else {
            url.searchParams.delete('q');
        }
        url.searchParams.delete('page');
        window.location.href = url.toString();
    }, 500);
});
</script>
@endsection
