<?php $page = "awards"; ?>
@extends('layout.mainlayout')

@section('meta_description', 'Nominate and vote in the Miles Montego awards. See every awards event, its categories, the nominees and the dates nominations and voting open.')

@section('content')
<style>
:root {
    --aw-accent: #fc4c00;
    --aw-ink:    #ffffff;
    --aw-sub:    rgba(255,255,255,.62);
    --aw-muted:  rgba(255,255,255,.42);
    --aw-line:   rgba(255,255,255,.08);
    --aw-panel:  #11151c;
    --aw-bg:     #0b0e13;
    --aw-green:  #46d68a;
}
body { background: var(--aw-bg); }

/* ---------- hero ---------- */
.hub-hero {
    background:
        radial-gradient(ellipse 60% 80% at 82% 20%, rgba(252,76,0,.22) 0%, transparent 68%),
        linear-gradient(140deg, #10141b 0%, #171c25 55%, #0d1117 100%);
    color: #fff;
    padding: 120px 0 54px;
    position: relative;
    overflow: hidden;
    border-bottom: 1px solid var(--aw-line);
}
.hub-hero h1 {
    color: #fff; font-family: 'Syne', sans-serif; font-weight: 800;
    font-size: clamp(2rem, 4.6vw, 3.2rem); line-height: 1.06;
    letter-spacing: -.5px; margin-bottom: 14px;
}
.hub-hero p { color: rgba(255,255,255,.76) !important; max-width: 620px; font-size: 1.02rem; margin: 0; }
.hub-pill {
    display: inline-flex; align-items: center; gap: 8px;
    border: 1px solid rgba(255,255,255,.18); background: rgba(255,255,255,.06);
    border-radius: 50px; padding: 6px 16px; font-size: .82rem; letter-spacing: .4px;
    color: rgba(255,255,255,.85);
}
.hub-pill i { color: var(--aw-accent); }
.hub-stats { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 26px; }
.hub-stat {
    border: 1px solid rgba(255,255,255,.14);
    background: rgba(255,255,255,.05);
    border-radius: 14px; padding: 13px 18px; min-width: 132px;
    backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
}
.hub-stat span { display: block; font-size: .7rem; letter-spacing: .7px; text-transform: uppercase; color: rgba(255,255,255,.55); }
.hub-stat strong { font-size: 1.5rem; color: #fff; line-height: 1.2; font-family: 'Syne', sans-serif; font-weight: 800; }
.hub-stat.is-live strong { color: var(--aw-green); }

/* ---------- layout ---------- */
.hub-section { padding: 34px 0 76px; background: var(--aw-bg); }
.hub-jump { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 26px; }
.hub-jump a {
    background: rgba(255,255,255,.05); border: 1px solid var(--aw-line); border-radius: 50px;
    padding: 8px 16px; font-size: .84rem; font-weight: 600; color: rgba(255,255,255,.82); text-decoration: none;
    transition: background .18s ease, border-color .18s ease, color .18s ease;
}
.hub-jump a:hover { background: rgba(252,76,0,.16); border-color: rgba(252,76,0,.5); color: #fff; }

/* ---------- event panel ---------- */
.hub-event {
    background: var(--aw-panel);
    border: 1px solid var(--aw-line);
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 24px;
}
.hub-event-head {
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
    gap: 14px; padding: 22px 24px;
    border-bottom: 1px solid var(--aw-line);
    background: linear-gradient(180deg, rgba(255,255,255,.04) 0%, rgba(255,255,255,0) 100%);
}
.hub-event-head h2 {
    color: #fff; font-family: 'Syne', sans-serif; font-weight: 800;
    font-size: clamp(1.15rem, 2.2vw, 1.45rem); margin: 0 0 6px; letter-spacing: -.2px;
}
.hub-event-meta { color: var(--aw-sub); font-size: .86rem; margin: 0; }
.hub-event-meta i { color: var(--aw-muted); margin-right: 5px; }
.hub-event-meta .sep { color: rgba(255,255,255,.2); margin: 0 8px; }
.hub-event-side { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.hub-event-link {
    display: inline-flex; align-items: center; gap: 6px;
    border: 1px solid rgba(255,255,255,.18); background: rgba(255,255,255,.06);
    border-radius: 50px; padding: 7px 15px;
    color: #fff; font-weight: 600; font-size: .82rem; text-decoration: none; white-space: nowrap;
    transition: background .18s ease, border-color .18s ease;
}
.hub-event-link:hover { background: #fc4c00; border-color: #fc4c00; color: #fff; }

/* ---------- chips ---------- */
.hub-chip {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: .73rem; font-weight: 600; letter-spacing: .2px;
    border: 1px solid rgba(255,255,255,.14);
    background: rgba(255,255,255,.05);
    color: rgba(255,255,255,.78);
    border-radius: 50px; padding: 4px 11px;
    white-space: nowrap;
}
.hub-chip.is-open { color: #7ff0b0; border-color: rgba(70,214,138,.35); background: rgba(30,120,74,.2); }
.hub-chip.is-soon { color: #ffd479; border-color: rgba(240,165,0,.32); background: rgba(120,84,0,.22); }
.hub-chip.is-closed { color: rgba(255,255,255,.5); }
.hub-chip .dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

/* ---------- category block ---------- */
.hub-cat { padding: 20px 24px 22px; border-top: 1px solid var(--aw-line); }
.hub-cat:first-of-type { border-top: 0; }
.hub-cat-head {
    display: flex; align-items: flex-start; justify-content: space-between;
    gap: 14px 22px; flex-wrap: wrap; margin-bottom: 14px;
}
.hub-cat h3 {
    color: #fff; font-family: 'Syne', sans-serif; font-weight: 700;
    font-size: 1.02rem; margin: 0 0 7px;
}
.hub-cat .hub-desc { color: var(--aw-sub); font-size: .85rem; margin: 0 0 8px; max-width: 640px; }
.hub-chips { display: flex; flex-wrap: wrap; gap: 6px; }
.hub-windows { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
.hub-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.hub-btn, .hub-btn-ghost, .hub-btn-off {
    border-radius: 50px; padding: 9px 18px; font-weight: 600; font-size: .83rem;
    text-align: center; text-decoration: none; display: inline-flex; align-items: center; gap: 7px;
    white-space: nowrap; line-height: 1.2;
}
.hub-btn { background: var(--aw-accent); color: #fff; }
.hub-btn:hover { background: #e04400; color: #fff; }
.hub-btn-ghost { border: 1px solid rgba(255,255,255,.18); background: rgba(255,255,255,.06); color: #fff; }
.hub-btn-ghost:hover { background: #fff; border-color: #fff; color: #11151c; }
.hub-btn-off {
    background: rgba(255,255,255,.04); color: rgba(255,255,255,.45);
    border: 1px dashed rgba(255,255,255,.14); cursor: not-allowed;
}
.hub-btn-off small { font-size: .72rem; font-weight: 600; color: rgba(255,255,255,.35); }

/* ---------- nominee row ---------- */
.hub-noms {
    display: flex; gap: 14px;
    overflow-x: auto; overflow-y: hidden;
    padding: 4px 2px 6px;
    scrollbar-width: none;
    -ms-overflow-style: none;
    scroll-snap-type: x proximity;
}
.hub-noms::-webkit-scrollbar { display: none; }
.hub-nom {
    flex: 0 0 auto;
    width: 84px;
    text-align: center;
    text-decoration: none;
    scroll-snap-align: start;
}
.hub-nom-ava {
    position: relative;
    display: block;
    width: 66px; height: 66px;
    margin: 0 auto 7px;
    border-radius: 50%;
    padding: 2px;
    background: rgba(255,255,255,.12);
    transition: transform .2s ease, background .2s ease;
}
.hub-nom:hover .hub-nom-ava { transform: translateY(-2px); background: var(--aw-accent); }
.hub-nom-ava img,
.hub-nom-ava .hub-nom-ph {
    width: 100%; height: 100%;
    border-radius: 50%;
    object-fit: cover;
    object-position: center top;
    display: grid; place-items: center;
    background: linear-gradient(160deg, #262c38 0%, #141821 100%);
    color: rgba(255,255,255,.8);
    font-family: 'Syne', sans-serif; font-weight: 800; font-size: .95rem; letter-spacing: .5px;
}
.hub-nom-ava.rank-1 { background: linear-gradient(135deg, #ffd66b 0%, #e6a91c 100%); }
.hub-nom-ava.rank-2 { background: linear-gradient(135deg, #eef2f7 0%, #b7c0cc 100%); }
.hub-nom-ava.rank-3 { background: linear-gradient(135deg, #efb68c 0%, #c07b47 100%); }
.hub-nom-rank {
    position: absolute; right: -3px; bottom: -3px;
    width: 20px; height: 20px; border-radius: 50%;
    display: grid; place-items: center;
    background: #0b0e13; border: 1px solid rgba(255,255,255,.2);
    color: #fff; font-size: .62rem; font-weight: 800;
}
.hub-nom-name {
    display: flex; align-items: center; justify-content: center; gap: 3px;
    color: #fff; font-size: .76rem; font-weight: 600; line-height: 1.25;
    overflow: hidden;
}
.hub-nom-name span {
    overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}
.hub-nom-name svg { width: 11px; height: 11px; flex: 0 0 11px; color: var(--aw-green); }
.hub-nom-votes { display: block; margin-top: 2px; font-size: .68rem; color: var(--aw-muted); font-weight: 600; }
.hub-nom-see {
    flex: 0 0 auto; align-self: center;
    width: 66px;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    height: 66px; border-radius: 50%;
    border: 1px dashed rgba(255,255,255,.22);
    color: rgba(255,255,255,.72); font-size: .7rem; font-weight: 700;
    text-decoration: none; text-align: center; line-height: 1.15;
}
.hub-nom-see:hover { border-color: var(--aw-accent); color: #fff; }
.hub-noms-empty {
    color: var(--aw-muted); font-size: .85rem; margin: 0;
    border: 1px dashed rgba(255,255,255,.14); border-radius: 12px; padding: 16px; text-align: center;
}

.hub-empty {
    background: var(--aw-panel); border: 1px dashed rgba(255,255,255,.14); border-radius: 20px;
    padding: 56px 24px; text-align: center;
}
.hub-empty h4 { color: #fff; }
.hub-empty p { color: var(--aw-sub); }

@media (max-width: 991px) {
    .hub-cat-head { flex-direction: column; }
    .hub-actions { width: 100%; }
    .hub-actions > * { flex: 1 1 150px; justify-content: center; }
}
@media (max-width: 575px) {
    .hub-hero { padding: 104px 0 42px; }
    .hub-section { padding: 24px 0 56px; }
    .hub-event-head { padding: 18px 16px; }
    .hub-cat { padding: 18px 16px 20px; }
    .hub-event-side { width: 100%; }
    .hub-event-link { flex: 1 1 auto; justify-content: center; }
    .hub-noms { gap: 12px; }
    .hub-nom { width: 74px; }
    .hub-nom-ava { width: 58px; height: 58px; }
    .hub-nom-see { width: 58px; height: 58px; font-size: .66rem; }
    .hub-stat { flex: 1 1 30%; min-width: 0; padding: 11px 14px; }
    .hub-stat strong { font-size: 1.25rem; }
}
</style>

<section class="hub-hero">
    <div class="container position-relative">
        <span class="hub-pill"><i class="isax isax-cup"></i> Awards &amp; nominations</span>
        <h1 class="mt-3">Nominate. Vote. Celebrate.</h1>
        <p class="mb-0">
            Every Miles Montego awards event in one place. Pick a category to nominate someone you rate,
            or to vote for your favourite. Each category shows exactly when nominations and voting run.
        </p>
        <div class="hub-stats">
            <div class="hub-stat {{ $openNominations ? 'is-live' : '' }}"><span>Open for nominations</span><strong>{{ $openNominations }}</strong></div>
            <div class="hub-stat {{ $openVoting ? 'is-live' : '' }}"><span>Open for voting</span><strong>{{ $openVoting }}</strong></div>
            <div class="hub-stat"><span>Categories</span><strong>{{ $categories->count() }}</strong></div>
        </div>
    </div>
</section>

<section class="hub-section">
    <div class="container">
        @if($events->isEmpty())
            <div class="hub-empty">
                <h4 class="mb-2">No awards are open yet</h4>
                <p class="mb-4">When an awards event opens nominations or voting, its categories appear here.</p>
                <a class="hub-btn" href="{{ route('events.index') }}">Browse events</a>
            </div>
        @else
            @if($events->count() > 1)
                <div class="hub-jump">
                    @foreach($events as $row)
                        <a href="#event-{{ $row['event']->id }}">{{ $row['event']->name }}</a>
                    @endforeach
                </div>
            @endif

            @foreach($events as $row)
                @php
                    $event        = $row['event'];
                    $eventCats    = $row['categories'];
                    $anyNominate  = $eventCats->contains(fn ($c) => $c->nominationsWindow()['state'] === 'open');
                    $anyVote      = $eventCats->contains(fn ($c) => $c->votingWindow()['state'] === 'open');
                    $nomineeCount = $eventCats->sum('approved_nominees_count');
                @endphp
                <div class="hub-event" id="event-{{ $event->id }}">
                    <div class="hub-event-head">
                        <div>
                            <h2>{{ $event->name }}</h2>
                            <p class="hub-event-meta">
                                <i class="isax isax-location"></i>{{ $event->venue }}@if($event->city), {{ $event->city }}@endif
                                <span class="sep">|</span>
                                <i class="isax isax-calendar"></i>{{ optional($event->start_date)->format('j M Y') }}
                                <span class="sep">|</span>
                                {{ $eventCats->count() }} {{ \Illuminate\Support\Str::plural('category', $eventCats->count()) }},
                                {{ $nomineeCount }} {{ \Illuminate\Support\Str::plural('nominee', $nomineeCount) }}
                            </p>
                        </div>
                        <div class="hub-event-side">
                            @if($anyNominate)
                                <span class="hub-chip is-open"><span class="dot"></span> Nominations open</span>
                            @endif
                            @if($anyVote)
                                <span class="hub-chip is-open"><span class="dot"></span> Voting open</span>
                            @endif
                            @if(!$anyNominate && !$anyVote)
                                <span class="hub-chip is-closed">Between rounds</span>
                            @endif
                            <a class="hub-event-link" href="{{ route('awards.index', $event->slug) }}">Event awards page &rarr;</a>
                        </div>
                    </div>

                    @foreach($eventCats as $category)
                        @php
                            $nom      = $category->nominationsWindow();
                            $vot      = $category->votingWindow();
                            $count    = (int) ($category->approved_nominees_count ?? 0);
                            $preview  = $category->approvedNominees;
                            $catUrl   = route('awards.category', ['event' => $event->slug, 'category' => $category->slug]);
                        @endphp
                        <div class="hub-cat">
                            <div class="hub-cat-head">
                                <div>
                                    <h3>{{ $category->name }}</h3>
                                    @if($category->description)
                                        <p class="hub-desc">{{ \Illuminate\Support\Str::limit($category->description, 130) }}</p>
                                    @endif
                                    <div class="hub-chips">
                                        <span class="hub-chip">{{ $count }} {{ \Illuminate\Support\Str::plural('nominee', $count) }}</span>
                                        <span class="hub-chip">
                                            @if((float) $category->vote_price > 0)
                                                {{ $category->currency }} {{ number_format((float) $category->vote_price) }} per vote
                                            @else
                                                Free votes
                                            @endif
                                        </span>
                                    </div>
                                    <div class="hub-windows">
                                        <span class="hub-chip is-{{ $nom['state'] }}">
                                            <i class="isax isax-user-add"></i> Nominations {{ $nom['label'] }}
                                        </span>
                                        <span class="hub-chip is-{{ $vot['state'] }}">
                                            <i class="isax isax-cup"></i> Voting {{ $vot['label'] }}
                                        </span>
                                    </div>
                                </div>

                                <div class="hub-actions">
                                    @if($nom['state'] === 'open')
                                        <a class="hub-btn" href="{{ route('awards.nominate', ['event' => $event->slug, 'category' => $category->slug]) }}">
                                            <i class="isax isax-user-add"></i> Nominate someone
                                        </a>
                                    @else
                                        <span class="hub-btn-off" title="{{ $nom['label'] }}">
                                            Nominate <small>{{ $nom['label'] }}</small>
                                        </span>
                                    @endif

                                    <a class="hub-btn-ghost" href="{{ $catUrl }}">
                                        {{ $vot['state'] === 'open' ? 'Vote now' : ($vot['state'] === 'soon' ? 'See the ballot' : 'See results') }}
                                    </a>
                                </div>
                            </div>

                            @if($preview->isEmpty())
                                <p class="hub-noms-empty">No nominees on this ballot yet.</p>
                            @else
                                <div class="hub-noms">
                                    @foreach($preview as $nominee)
                                        @php $rank = $loop->iteration; @endphp
                                        <a class="hub-nom" href="{{ $catUrl }}#nominee-{{ $nominee->id }}" title="{{ $nominee->name }}">
                                            <span class="hub-nom-ava {{ $rank <= 3 ? 'rank-' . $rank : '' }}">
                                                @if($nominee->image_url)
                                                    <img src="{{ $nominee->image_url }}" alt="{{ $nominee->name }}" loading="lazy" decoding="async">
                                                @else
                                                    <span class="hub-nom-ph">{{ $nominee->initials }}</span>
                                                @endif
                                                @if($rank <= 3)
                                                    <span class="hub-nom-rank">{{ $rank }}</span>
                                                @endif
                                            </span>
                                            <span class="hub-nom-name">
                                                <span>{{ $nominee->name }}</span>
                                                <svg viewBox="0 0 24 24" fill="currentColor" aria-label="Approved nominee">
                                                    <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm4.7 7.7-5.4 5.4a1 1 0 0 1-1.4 0l-2.6-2.6 1.4-1.4 1.9 1.9 4.7-4.7 1.4 1.4Z"/>
                                                </svg>
                                            </span>
                                            <span class="hub-nom-votes">{{ number_format($nominee->votes_count) }} {{ \Illuminate\Support\Str::plural('vote', (int) $nominee->votes_count) }}</span>
                                        </a>
                                    @endforeach

                                    @if($count > $preview->count())
                                        <a class="hub-nom-see" href="{{ $catUrl }}">
                                            See all<br>{{ $count }}
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        @endif
    </div>
</section>
@endsection
