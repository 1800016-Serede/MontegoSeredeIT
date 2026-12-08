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
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: clamp(2.2rem, 5vw, 3.6rem);
    line-height: 1.05;
    margin-bottom: 14px;
}
.aw-hero h1 span { color: var(--aw-accent); }
.aw-hero p { color: rgba(255,255,255,.72); max-width: 620px; }
.aw-pill {
    display: inline-flex; align-items: center; gap: 8px;
    border: 1px solid rgba(255,255,255,.18);
    background: rgba(255,255,255,.06);
    border-radius: 50px; padding: 6px 16px;
    font-size: .82rem; letter-spacing: .4px;
    color: rgba(255,255,255,.85);
}
.aw-pill strong { color: #fff; }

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
</style>

<!-- Hero -->
<section class="aw-hero">
    <div class="container position-relative">
        <span class="aw-pill"><i class="isax isax-cup"></i> {{ $event->name }} &middot; Awards</span>
        <h1 class="mt-3">Vote for the <span>best of the year</span></h1>
        <p class="mb-0">
            {{ $event->venue }}@if($event->city), {{ $event->city }}@endif
            &middot; {{ optional($event->start_date)->format('j M Y') }}
        </p>
        <p class="mt-2 mb-0">
            <strong>{{ number_format($totalVotes) }}</strong> votes cast across
            <strong>{{ $categories->count() }}</strong> categories.
        </p>
    </div>
</section>

<section class="aw-section">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-4">
            @foreach($categories as $category)
                @php
                    $top = $category->approvedNominees->take(3);
                    $votingOpen = $category->votingOpen();
                    $nominationsOpen = $category->nominationsOpen();
                @endphp
                <div class="col-lg-4 col-md-6">
                    <div class="aw-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5>{{ $category->name }}</h5>
                            <span class="aw-badge {{ $votingOpen ? '' : 'closed' }}">
                                {{ $votingOpen ? 'Voting open' : $category->voting_status_label }}
                            </span>
                        </div>

                        @if($category->description)
                            <p class="aw-desc">{{ \Illuminate\Support\Str::limit($category->description, 110) }}</p>
                        @endif

                        @forelse($top as $nominee)
                            <div class="aw-nominee">
                                <span class="aw-rank {{ $loop->iteration === 1 ? 'top' : '' }}">{{ $loop->iteration }}</span>
                                <span>{{ $nominee->name }}</span>
                                <span class="aw-votes">{{ number_format($nominee->votes_count) }}</span>
                            </div>
                        @empty
                            <p class="aw-desc mb-0">No nominees on the ballot yet.</p>
                        @endforelse

                        <div class="aw-actions">
                            <a class="btn-aw" href="{{ route('awards.category', ['event' => $event->slug, 'category' => $category->slug]) }}">
                                {{ $votingOpen ? 'Vote now' : 'View ballot' }}
                            </a>
                            @if($nominationsOpen)
                                <a class="btn-aw-ghost" href="{{ route('awards.nominate', ['event' => $event->slug, 'category' => $category->slug]) }}">
                                    Nominate
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
