<?php $page = "awards"; ?>
@extends('layout.mainlayout')

@section('meta_description', 'Nominate and vote in the Miles Montego awards. See every awards event, its categories, the nominees and the dates nominations and voting open.')

@section('content')
<style>
:root {
    --aw-accent: #fc4c00;
    --aw-accent-soft: #fff1ec;
    --aw-ink:    #14161c;
    --aw-sub:    #5b6270;
    --aw-muted:  #878a99;
    --aw-border: #e9ebf0;
    --aw-bg:     #f8f9fc;
    --aw-green:  #0f9d58;
}
body { background: var(--aw-bg); }

/* ---------- hero ---------- */
.hub-hero {
    background: linear-gradient(135deg, #10131a 0%, #191d26 60%, #10131a 100%);
    color: #fff; padding: 120px 0 60px; position: relative; overflow: hidden;
}
.hub-hero::after {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(ellipse 55% 70% at 78% 35%, rgba(252,76,0,.18) 0%, transparent 70%);
    pointer-events: none;
}
.hub-hero h1 {
    color: #fff; font-family: 'Syne', sans-serif; font-weight: 800;
    font-size: clamp(2rem, 4.4vw, 3.1rem); line-height: 1.1; margin-bottom: 12px;
}
.hub-hero p { color: rgba(255,255,255,.78) !important; max-width: 620px; font-size: 1.02rem; }
.hub-pill {
    display: inline-flex; align-items: center; gap: 8px;
    border: 1px solid rgba(255,255,255,.18); background: rgba(255,255,255,.06);
    border-radius: 50px; padding: 6px 16px; font-size: .82rem; letter-spacing: .4px;
    color: rgba(255,255,255,.85);
}
.hub-stat {
    border: 1px solid rgba(255,255,255,.14); background: rgba(255,255,255,.06);
    border-radius: 14px; padding: 14px 18px; min-width: 130px;
}
.hub-stat span { display: block; font-size: .72rem; letter-spacing: .6px; text-transform: uppercase; color: rgba(255,255,255,.6); }
.hub-stat strong { font-size: 1.5rem; color: #fff; line-height: 1.2; }

/* ---------- layout ---------- */
.hub-section { padding: 48px 0 76px; }
.hub-jump { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 30px; }
.hub-jump a {
    background: #fff; border: 1px solid var(--aw-border); border-radius: 50px;
    padding: 8px 16px; font-size: .86rem; font-weight: 600; color: var(--aw-ink); text-decoration: none;
}
.hub-jump a:hover { border-color: var(--aw-ink); }

.hub-event {
    background: #fff; border: 1px solid var(--aw-border); border-radius: 18px;
    overflow: hidden; margin-bottom: 26px;
}
.hub-event-head {
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
    gap: 12px; padding: 20px 22px; border-bottom: 1px solid var(--aw-border);
    background: linear-gradient(180deg, #fcfcfe 0%, #ffffff 100%);
}
.hub-event-head h2 { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.22rem; margin: 0 0 4px; }
.hub-event-meta { color: var(--aw-sub); font-size: .88rem; margin: 0; }
.hub-event-meta i { color: var(--aw-muted); margin-right: 5px; }
.hub-event-link { color: var(--aw-accent); font-weight: 600; font-size: .88rem; text-decoration: none; white-space: nowrap; }
.hub-event-link:hover { color: #d33f00; }

/* ---------- category rows ---------- */
.hub-cat {
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr) auto;
    gap: 18px; align-items: center;
    padding: 20px 22px; border-top: 1px solid var(--aw-border);
}
.hub-cat:first-of-type { border-top: 0; }
.hub-cat:hover { background: #fcfcfe; }
.hub-cat h3 { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1rem; margin: 0 0 5px; }
.hub-cat .hub-desc { color: var(--aw-sub); font-size: .88rem; margin: 0; }
.hub-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 9px; }
.hub-chip {
    font-size: .74rem; font-weight: 600; letter-spacing: .2px;
    background: #f4f5f9; color: var(--aw-sub); border-radius: 50px; padding: 4px 11px;
}
.hub-chip.nominees { background: var(--aw-accent-soft); color: #c23c00; }

.hub-windows { display: flex; flex-direction: column; gap: 7px; }
.hub-window { display: flex; align-items: center; gap: 8px; font-size: .84rem; color: var(--aw-sub); }
.hub-window i { color: var(--aw-muted); font-size: .95rem; }
.hub-window b { color: var(--aw-ink); font-weight: 600; }
.hub-window .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--aw-muted); flex: 0 0 auto; }
.hub-window.is-open .dot { background: var(--aw-green); }
.hub-window.is-soon .dot { background: #f0a500; }
.hub-window.is-closed .dot { background: #c9ccd6; }
.hub-window.is-open b { color: var(--aw-green); }
.hub-window.is-soon b { color: #b87900; }
.hub-window.is-closed b { color: var(--aw-muted); }

.hub-actions { display: flex; flex-direction: column; gap: 8px; min-width: 176px; }
.hub-btn, .hub-btn-ghost, .hub-btn-off {
    border-radius: 50px; padding: 10px 18px; font-weight: 600; font-size: .86rem;
    text-align: center; text-decoration: none; display: block; white-space: nowrap;
}
.hub-btn { background: var(--aw-accent); color: #fff; }
.hub-btn:hover { background: #e04400; color: #fff; }
.hub-btn-ghost { border: 1px solid var(--aw-border); color: var(--aw-ink); background: #fff; }
.hub-btn-ghost:hover { border-color: var(--aw-ink); color: var(--aw-ink); }
.hub-btn-off {
    background: #f4f5f9; color: var(--aw-muted); border: 1px dashed #dfe2ea;
    font-weight: 500; cursor: not-allowed;
}
.hub-btn-off small { display: block; font-size: .72rem; font-weight: 600; color: #9aa0ae; }

.hub-empty {
    background: #fff; border: 1px dashed var(--aw-border); border-radius: 18px;
    padding: 56px 24px; text-align: center;
}

@media (max-width: 991px) {
    .hub-cat { grid-template-columns: 1fr; gap: 14px; }
    .hub-actions { flex-direction: row; flex-wrap: wrap; min-width: 0; }
    .hub-actions > * { flex: 1 1 160px; }
}
@media (max-width: 575px) {
    .hub-hero { padding: 104px 0 48px; }
    .hub-event-head { padding: 16px 16px; }
    .hub-cat { padding: 16px; }
}
</style>

<section class="hub-hero">
    <div class="container position-relative">
        <span class="hub-pill"><i class="isax isax-cup"></i> Awards &amp; nominations</span>
        <h1 class="mt-3">Nominate. Vote. Celebrate.</h1>
        <p class="mb-4">
            Every Miles Montego awards event in one place. Pick a category to nominate someone you rate,
            or to vote for your favourite. Each category shows exactly when nominations and voting run.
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
                <a class="hub-btn d-inline-block" href="{{ route('events.index') }}">Browse events</a>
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
                    $event      = $row['event'];
                    $categories = $row['categories'];
                    $anyNominate = $categories->contains(fn ($c) => $c->nominationsWindow()['state'] === 'open');
                    $anyVote     = $categories->contains(fn ($c) => $c->votingWindow()['state'] === 'open');
                    $nomineeCount = $categories->sum('approved_nominees_count');
                @endphp
                <div class="hub-event" id="event-{{ $event->id }}">
                    <div class="hub-event-head">
                        <div>
                            <h2>{{ $event->name }}</h2>
                            <p class="hub-event-meta">
                                <i class="isax isax-location"></i>{{ $event->venue }}@if($event->city), {{ $event->city }}@endif
                                <span class="mx-2">|</span>
                                <i class="isax isax-calendar"></i>{{ optional($event->start_date)->format('j M Y') }}
                                <span class="mx-2">|</span>
                                {{ $categories->count() }} {{ \Illuminate\Support\Str::plural('category', $categories->count()) }},
                                {{ $nomineeCount }} {{ \Illuminate\Support\Str::plural('nominee', $nomineeCount) }}
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="hub-chip {{ $anyNominate ? 'nominees' : '' }}">
                                {{ $anyNominate ? 'Nominations open' : ($anyVote ? 'Voting open' : 'Between rounds') }}
                            </span>
                            <a class="hub-event-link" href="{{ route('awards.index', $event->slug) }}">Event awards page →</a>
                        </div>
                    </div>

                    @foreach($categories as $category)
                        @php
                            $nom = $category->nominationsWindow();
                            $vot = $category->votingWindow();
                            $count = (int) ($category->approved_nominees_count ?? 0);
                        @endphp
                        <div class="hub-cat">
                            <div>
                                <h3>{{ $category->name }}</h3>
                                @if($category->description)
                                    <p class="hub-desc">{{ \Illuminate\Support\Str::limit($category->description, 110) }}</p>
                                @endif
                                <div class="hub-chips">
                                    <span class="hub-chip nominees">{{ $count }} {{ \Illuminate\Support\Str::plural('nominee', $count) }}</span>
                                    @if($category->vote_price)
                                        <span class="hub-chip">{{ $category->currency }} {{ rtrim(rtrim(number_format((float) $category->vote_price, 2), '0'), '.') }} per vote</span>
                                    @endif
                                </div>
                            </div>

                            <div class="hub-windows">
                                <div class="hub-window is-{{ $nom['state'] }}">
                                    <span class="dot"></span>
                                    <i class="isax isax-user-add"></i>
                                    Nominations <b>{{ $nom['label'] }}</b>
                                </div>
                                <div class="hub-window is-{{ $vot['state'] }}">
                                    <span class="dot"></span>
                                    <i class="isax isax-cup"></i>
                                    Voting <b>{{ $vot['label'] }}</b>
                                </div>
                            </div>

                            <div class="hub-actions">
                                @if($nom['state'] === 'open')
                                    <a class="hub-btn" href="{{ route('awards.nominate', ['event' => $event->slug, 'category' => $category->slug]) }}">
                                        Nominate someone
                                    </a>
                                @else
                                    <span class="hub-btn-off">
                                        Nominate
                                        <small>{{ $nom['label'] }}</small>
                                    </span>
                                @endif

                                <a class="hub-btn-ghost" href="{{ route('awards.category', ['event' => $event->slug, 'category' => $category->slug]) }}">
                                    {{ $vot['state'] === 'open' ? 'Vote now' : ($vot['state'] === 'soon' ? 'See the ballot' : 'See results') }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        @endif
    </div>
</section>
@endsection
