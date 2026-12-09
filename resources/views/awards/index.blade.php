<?php $page = "events"; ?>
@extends('layout.mainlayout')

@section('content')
<style>
:root {
    --aw-accent:  #fc4c00;
    --aw-ink:     #14161c;
    --aw-sub:     #5b6270;
    --aw-muted:   #878a99;
    --aw-border:  #e9ebf0;
    --aw-bg:      #f8f9fc;
    --aw-gold:    #c9a84c;
}
body { background: var(--aw-bg); }

.aw-hero {
    background: linear-gradient(135deg, #10131a 0%, #191d26 60%, #10131a 100%);
    color: #fff;
    padding: 120px 0 70px;
    position: relative;
    overflow: hidden;
}
.aw-hero::after {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 55% 70% at 75% 40%, rgba(252,76,0,.18) 0%, transparent 70%);
    pointer-events: none;
}
.aw-hero h1 {
    color: #fff;
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: clamp(2.2rem, 5vw, 3.6rem);
    line-height: 1.05;
    margin-bottom: 14px;
}
.aw-hero h1 span { color: var(--aw-accent); }
.aw-hero p,
.aw-hero .aw-lede { color: rgba(255,255,255,.78) !important; max-width: 640px; }
.aw-pill {
    display: inline-flex; align-items: center; gap: 8px;
    border: 1px solid rgba(255,255,255,.18);
    background: rgba(255,255,255,.06);
    border-radius: 50px; padding: 6px 16px;
    font-size: .82rem; letter-spacing: .4px;
    color: rgba(255,255,255,.85);
}
.aw-pill strong { color: #fff; }

.aw-hero .aw-lede { font-size: 1.02rem; line-height: 1.6; }
.aw-hero-card {
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 16px;
    padding: 18px 20px;
}
.aw-hero-row {
    display: flex; justify-content: space-between; gap: 14px;
    padding: 9px 0;
    border-bottom: 1px dashed rgba(255,255,255,.12);
    font-size: .9rem;
    color: rgba(255,255,255,.7);
}
.aw-hero-row:last-child { border-bottom: 0; }
.aw-hero-row strong { color: #fff; font-weight: 600; text-align: right; }
.btn-aw-light {
    display: inline-flex; align-items: center; gap: 8px;
    background: #fff; color: var(--aw-ink);
    border-radius: 50px; padding: 12px 24px;
    font-weight: 600; font-size: .92rem; text-decoration: none;
    border: 1px solid #fff;
}
.btn-aw-light:hover { background: #f1f2f6; color: var(--aw-ink); }
.btn-aw-outline {
    display: inline-flex; align-items: center; gap: 8px;
    background: transparent; color: #fff;
    border: 1px solid rgba(255,255,255,.35);
    border-radius: 50px; padding: 12px 24px;
    font-weight: 600; font-size: .92rem; text-decoration: none;
}
.btn-aw-outline:hover { background: rgba(255,255,255,.1); color: #fff; }

.aw-section { padding: 56px 0 72px; }
.aw-card {
    background: #fff;
    border: 1px solid var(--aw-border);
    border-radius: 16px;
    padding: 24px;
    height: 100%;
    display: flex; flex-direction: column;
    transition: transform .18s ease, box-shadow .18s ease;
}
.aw-card:hover { transform: translateY(-3px); box-shadow: 0 10px 34px rgba(20,22,28,.09); }
.aw-card h5 {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: 1.12rem;
    margin-bottom: 6px;
}
.aw-card .aw-desc { color: var(--aw-sub); font-size: .92rem; margin-bottom: 14px; }
.aw-badge {
    display: inline-block;
    font-size: .72rem; font-weight: 600; letter-spacing: .4px;
    text-transform: uppercase;
    padding: 4px 10px; border-radius: 50px;
    background: #fff1ec; color: var(--aw-accent);
}
.aw-badge.closed { background: #f1f2f6; color: var(--aw-muted); }
.aw-nominee {
    display: flex; align-items: center; gap: 10px;
    padding: 8px 0;
    border-top: 1px dashed var(--aw-border);
    font-size: .9rem;
}
.aw-nominee:first-of-type { border-top: 0; }
.aw-rank {
    width: 22px; height: 22px; border-radius: 50%;
    background: #f1f2f6; color: var(--aw-sub);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: .72rem; font-weight: 700;
}
.aw-rank.top { background: var(--aw-gold); color: #fff; }
.aw-votes { margin-left: auto; font-weight: 700; color: var(--aw-ink); font-size: .86rem; }
.aw-actions { margin-top: auto; padding-top: 16px; display: flex; gap: 8px; }
.btn-aw {
    background: var(--aw-accent); color: #fff; border: 0;
    border-radius: 10px; padding: 10px 18px;
    font-weight: 600; font-size: .9rem;
    text-decoration: none; display: inline-block;
}
.btn-aw:hover { background: #e04300; color: #fff; }
.btn-aw-ghost {
    background: transparent; color: var(--aw-ink);
    border: 1px solid var(--aw-border);
    border-radius: 10px; padding: 10px 18px;
    font-weight: 600; font-size: .9rem;
    text-decoration: none; display: inline-block;
}
.btn-aw-ghost:hover { border-color: var(--aw-accent); color: var(--aw-accent); }
.aw-empty {
    background: #fff; border: 1px dashed var(--aw-border);
    border-radius: 16px; padding: 48px 24px; text-align: center;
    color: var(--aw-muted);
}

/* Categories: one dark block per category, nominee poster cards inside */
#categories { background: #0b0e13; padding: 8px 0 76px; }
.aw-block {
    padding: 34px 0 6px;
    border-top: 1px solid rgba(255,255,255,.08);
}
.aw-block:first-of-type { border-top: 0; padding-top: 26px; }
.aw-block-head {
    display: flex; align-items: flex-end; justify-content: space-between;
    gap: 16px 24px; flex-wrap: wrap;
    margin-bottom: 18px;
}
.aw-block-title h3 {
    color: #fff;
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: clamp(1.15rem, 2.2vw, 1.55rem);
    line-height: 1.15;
    margin: 0 0 6px;
    letter-spacing: -.2px;
}
.aw-block-title p {
    color: rgba(255,255,255,.58);
    font-size: .88rem;
    margin: 0;
    max-width: 620px;
}
.aw-block-side { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.aw-chip {
    display: inline-flex; align-items: center; gap: 6px;
    border: 1px solid rgba(255,255,255,.14);
    background: rgba(255,255,255,.05);
    color: rgba(255,255,255,.8);
    border-radius: 50px;
    padding: 5px 12px;
    font-size: .74rem;
    font-weight: 600;
    letter-spacing: .2px;
    white-space: nowrap;
}
.aw-chip.is-open {
    color: #7ff0b0;
    border-color: rgba(70,214,138,.35);
    background: rgba(30,120,74,.2);
}
.aw-chip.is-shut { color: rgba(255,255,255,.55); }
.aw-block-link {
    display: inline-flex; align-items: center; gap: 6px;
    color: #fff;
    font-size: .8rem;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid rgba(255,255,255,.18);
    background: rgba(255,255,255,.06);
    border-radius: 50px;
    padding: 6px 14px;
    transition: background .18s ease, border-color .18s ease, color .18s ease;
}
.aw-block-link:hover { background: #fc4c00; border-color: #fc4c00; color: #fff; }
.aw-block-link.is-off { opacity: .45; cursor: not-allowed; }
.aw-block-link.is-off:hover { background: rgba(255,255,255,.06); border-color: rgba(255,255,255,.18); color: #fff; }
.aw-more {
    display: inline-block;
    margin-top: 14px;
    color: rgba(255,255,255,.72);
    font-size: .82rem;
    font-weight: 600;
    text-decoration: none;
}
.aw-more:hover { color: #fff; }
.aw-block-empty {
    border: 1px dashed rgba(255,255,255,.14);
    border-radius: 16px;
    padding: 30px 22px;
    text-align: center;
    color: rgba(255,255,255,.6);
    font-size: .9rem;
    margin: 0;
}

@media (max-width: 767.98px) {
    #categories { padding-bottom: 56px; }
    .aw-block { padding-top: 26px; }
    .aw-block-head { align-items: flex-start; margin-bottom: 14px; gap: 12px; }
    .aw-block-title p { font-size: .82rem; }
    .aw-chip { font-size: .7rem; padding: 4px 10px; }
    .aw-block-link { font-size: .76rem; padding: 5px 12px; }
}
</style>

<!-- Hero -->
<section class="aw-hero">
    <div class="container position-relative">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <span class="aw-pill"><i class="isax isax-cup"></i> {{ $event->name }} &middot; Awards</span>
                <h1 class="mt-3">Awards &amp; voting</h1>
                <p class="aw-lede mb-4">
                    Nominate the people and brands doing great work, then vote for your favourites.
                    Votes are counted live and the leaderboard updates as they come in.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @if($nominateLink)
                        <a class="btn-aw-light" href="{{ $nominateLink }}">
                            <i class="isax isax-user-add"></i> Nominate someone
                        </a>
                    @else
                        @php $firstWindow = $categories->first()?->nominationsWindow(); @endphp
                        <span class="btn-aw-light" style="opacity:.55;cursor:not-allowed;"
                              title="Nominations are not open right now">
                            <i class="isax isax-user-add"></i>
                            Nominate · {{ $firstWindow['label'] ?? 'dates to be announced' }}
                        </span>
                    @endif
                    @if($voteLink)
                        <a class="btn-aw-outline" href="{{ $voteLink }}">
                            <i class="isax isax-cup"></i> {{ $categories->contains(fn ($c) => $c->votingOpen()) ? 'Vote now' : 'See the ballot' }}
                        </a>
                    @endif
                    <a class="btn-aw-outline" href="#categories">
                        Browse {{ $categories->count() }} {{ \Illuminate\Support\Str::plural('category', $categories->count()) }}
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="aw-hero-card">
                    <div class="aw-hero-row">
                        <span>Nominations</span>
                        <strong>{{ $nominationWindow }}</strong>
                    </div>
                    <div class="aw-hero-row">
                        <span>Voting</span>
                        <strong>{{ $votingWindow }}</strong>
                    </div>
                    <div class="aw-hero-row">
                        <span>Categories</span>
                        <strong>{{ $categories->count() }}</strong>
                    </div>
                    <div class="aw-hero-row">
                        <span>Votes cast</span>
                        <strong>{{ number_format($totalVotes) }}</strong>
                    </div>
                    <div class="aw-hero-row">
                        <span>Event</span>
                        <strong>{{ optional($event->start_date)->format('j M Y') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="aw-section" id="categories">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @forelse($categories as $category)
            @php
                $nominees       = $category->approvedNominees;
                $votingOpen     = $category->votingOpen();
                $nominationsOpen = $category->nominationsOpen();
                $catUrl         = route('awards.category', ['event' => $event->slug, 'category' => $category->slug]);
            @endphp
            <div class="aw-block" id="category-{{ $category->id }}">
                <div class="aw-block-head">
                    <div class="aw-block-title">
                        <h3>{{ $category->name }}</h3>
                        @if($category->description)
                            <p>{{ \Illuminate\Support\Str::limit($category->description, 120) }}</p>
                        @endif
                    </div>
                    <div class="aw-block-side">
                        @php $approvedCount = (int) ($category->approved_count ?? $nominees->count()); @endphp
                        <span class="aw-chip">{{ $approvedCount }} {{ \Illuminate\Support\Str::plural('nominee', $approvedCount) }}</span>
                        <span class="aw-chip {{ $votingOpen ? 'is-open' : 'is-shut' }}">
                            {{ $votingOpen ? 'Voting open' : $category->voting_status_label }}
                        </span>
                        <a class="aw-block-link" href="{{ $catUrl }}">See the ballot</a>
                        @if($nominationsOpen)
                            <a class="aw-block-link" href="{{ route('awards.nominate', ['event' => $event->slug, 'category' => $category->slug]) }}">Nominate</a>
                        @else
                            <span class="aw-block-link is-off" title="{{ $category->nominationsWindow()['label'] }}">Nominate</span>
                        @endif
                    </div>
                </div>

                @if($nominees->isEmpty())
                    <p class="aw-block-empty">No nominees on the ballot yet. Be the first to nominate someone.</p>
                @else
                    @include('awards.partials.nominee-cards', [
                        'nominees'   => $nominees,
                        'event'      => $event,
                        'category'   => $category,
                        'votingOpen' => $votingOpen,
                        'limit'      => 8,
                    ])

                    @if($approvedCount > $nominees->count())
                        <a class="aw-more" href="{{ $catUrl }}">
                            See all {{ $approvedCount }} nominees &rarr;
                        </a>
                    @endif
                @endif
            </div>
        @empty
            <div class="aw-block">
                <p class="aw-block-empty">No award categories have been published for this event yet.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection
