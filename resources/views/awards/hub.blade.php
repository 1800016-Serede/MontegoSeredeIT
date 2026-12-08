<?php $page = "awards"; ?>
@extends('layout.mainlayout')

@section('meta_description', 'Nominate and vote in the Miles Montego awards. See every awards event, its categories and the dates nominations and voting open.')

@section('content')
<style>
:root {
    --aw-accent: #fc4c00;
    --aw-ink:    #14161c;
    --aw-sub:    #5b6270;
    --aw-muted:  #878a99;
    --aw-border: #e9ebf0;
    --aw-bg:     #f8f9fc;
}
body { background: var(--aw-bg); }

.hub-hero {
    background: linear-gradient(135deg, #10131a 0%, #191d26 60%, #10131a 100%);
    color: #fff;
    padding: 120px 0 64px;
    position: relative;
    overflow: hidden;
}
.hub-hero::after {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 55% 70% at 78% 35%, rgba(252,76,0,.18) 0%, transparent 70%);
    pointer-events: none;
}
.hub-hero h1 {
    color: #fff;
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: clamp(2rem, 4.4vw, 3.1rem);
    line-height: 1.1;
    margin-bottom: 12px;
}
.hub-hero p { color: rgba(255,255,255,.78) !important; max-width: 640px; font-size: 1.02rem; }
.hub-pill {
    display: inline-flex; align-items: center; gap: 8px;
    border: 1px solid rgba(255,255,255,.18);
    background: rgba(255,255,255,.06);
    border-radius: 50px; padding: 6px 16px;
    font-size: .82rem; letter-spacing: .4px;
    color: rgba(255,255,255,.85);
}
.hub-stat {
    border: 1px solid rgba(255,255,255,.14);
    background: rgba(255,255,255,.06);
    border-radius: 14px; padding: 14px 18px;
    min-width: 132px;
}
.hub-stat span { display: block; font-size: .74rem; letter-spacing: .6px; text-transform: uppercase; color: rgba(255,255,255,.6); }
.hub-stat strong { font-size: 1.5rem; color: #fff; }

.hub-section { padding: 52px 0 76px; }
.hub-event { margin-bottom: 40px; }
.hub-event-head { display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 10px; margin-bottom: 16px; }
.hub-event-head h2 { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.35rem; margin: 0; }
.hub-event-head a { color: var(--aw-accent); font-weight: 600; font-size: .9rem; text-decoration: none; }
.hub-card {
    background: #fff;
    border: 1px solid var(--aw-border);
    border-radius: 16px;
    padding: 22px;
    height: 100%;
    display: flex; flex-direction: column;
}
.hub-card h5 { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.05rem; margin-bottom: 8px; }
.hub-card .hub-desc { color: var(--aw-sub); font-size: .9rem; margin-bottom: 14px; }
.hub-badge {
    display: inline-block; font-size: .7rem; font-weight: 600; letter-spacing: .4px;
    text-transform: uppercase; padding: 4px 10px; border-radius: 50px;
    background: #fff1ec; color: var(--aw-accent);
}
.hub-badge.closed { background: #f1f2f6; color: var(--aw-muted); }
.hub-window { font-size: .82rem; color: var(--aw-sub); margin-bottom: 14px; }
.hub-window i { color: var(--aw-muted); margin-right: 6px; }
.hub-actions { margin-top: auto; display: flex; gap: 8px; flex-wrap: wrap; }
.hub-btn {
    background: var(--aw-accent); color: #fff; border-radius: 50px;
    padding: 9px 18px; font-weight: 600; font-size: .86rem; text-decoration: none;
}
.hub-btn:hover { background: #e04400; color: #fff; }
.hub-btn-ghost {
    border: 1px solid var(--aw-border); color: var(--aw-ink);
    border-radius: 50px; padding: 9px 18px; font-weight: 600; font-size: .86rem; text-decoration: none;
}
.hub-btn-ghost:hover { border-color: var(--aw-ink); color: var(--aw-ink); }
.hub-empty {
    background: #fff; border: 1px dashed var(--aw-border); border-radius: 16px;
    padding: 56px 24px; text-align: center;
}
</style>

<section class="hub-hero">
    <div class="container position-relative">
        <span class="hub-pill"><i class="isax isax-cup"></i> Awards &amp; nominations</span>
        <h1 class="mt-3">Nominate. Vote. Celebrate.</h1>
        <p class="mb-4">
            Every Miles Montego awards event in one place. Open a category to nominate someone you rate
            or to vote for your favourite. Nominations and voting open and close on the dates shown.
        </p>
        <div class="d-flex flex-wrap gap-3">
            <div class="hub-stat"><span>Open for nominations</span><strong>{{ $openNominations }}</strong></div>
            <div class="hub-stat"><span>Open for voting</span><strong>{{ $openVoting }}</strong></div>
            <div class="hub-stat"><span>Categories</span><strong>{{ $categories->count() }}</strong></div>
        </div>
    </div>
</section>

<section class="hub-section">
    <div class="container">
        @if($events->isEmpty())
            <div class="hub-empty">
                <h4 class="mb-2">No awards are open yet</h4>
                <p class="text-muted mb-4">When an awards event opens nominations or voting, its categories appear here.</p>
                <a class="hub-btn" href="{{ route('events.index') }}">Browse events</a>
            </div>
        @else
            @foreach($events as $row)
                @php
                    $event = $row['event'];
                    $categories = $row['categories'];
                @endphp
                <div class="hub-event">
                    <div class="hub-event-head">
                        <div>
                            <h2>{{ $event->name }}</h2>
                            <p class="text-muted mb-0 fs-14">
                                {{ $event->venue }}@if($event->city), {{ $event->city }}@endif
                                &middot; {{ optional($event->start_date)->format('j M Y') }}
                            </p>
                        </div>
                        <a href="{{ route('awards.index', $event->slug) }}">Open awards page →</a>
                    </div>

                    <div class="row g-4">
                        @foreach($categories as $category)
                            @php
                                $nominationsOpen = $category->nominationsOpen();
                                $votingOpen      = $category->votingOpen();
                            @endphp
                            <div class="col-lg-4 col-md-6">
                                <div class="hub-card">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="mb-0">{{ $category->name }}</h5>
                                        <span class="hub-badge {{ $nominationsOpen || $votingOpen ? '' : 'closed' }}">
                                            {{ $nominationsOpen ? 'Nominations open' : ($votingOpen ? 'Voting open' : 'Closed') }}
                                        </span>
                                    </div>

                                    @if($category->description)
                                        <p class="hub-desc">{{ \Illuminate\Support\Str::limit($category->description, 100) }}</p>
                                    @endif

                                    <div class="hub-window">
                                        <i class="isax isax-user-add"></i>
                                        Nominations
                                        {{ optional($category->effectiveNominationsOpenAt())->format('j M H:i') ?? 'TBA' }}
                                        – {{ optional($category->effectiveNominationsCloseAt())->format('j M H:i') ?? 'TBA' }}
                                    </div>
                                    <div class="hub-window">
                                        <i class="isax isax-cup"></i>
                                        Voting
                                        {{ optional($category->effectiveVotingOpenAt())->format('j M H:i') ?? 'TBA' }}
                                        – {{ optional($category->effectiveVotingCloseAt())->format('j M H:i') ?? 'TBA' }}
                                    </div>

                                    <div class="hub-actions">
                                        @if($nominationsOpen)
                                            <a class="hub-btn" href="{{ route('awards.nominate', ['event' => $event->slug, 'category' => $category->slug]) }}">
                                                Nominate someone
                                            </a>
                                        @endif
                                        <a class="hub-btn-ghost" href="{{ route('awards.category', ['event' => $event->slug, 'category' => $category->slug]) }}">
                                            {{ $votingOpen ? 'Vote now' : 'View ballot' }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</section>
@endsection
