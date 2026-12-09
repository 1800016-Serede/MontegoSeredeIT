<?php $page = "events"; ?>
@extends('layout.mainlayout')

@section('content')
<style>
:root {
    --aw-accent: #fc4c00;
    --aw-ink:    #14161c;
    --aw-sub:    #5b6270;
    --aw-muted:  #878a99;
    --aw-border: #e9ebf0;
    --aw-bg:     #f8f9fc;
    --aw-gold:   #c9a84c;
}
body { background: var(--aw-bg); }

.aw-head {
    background: #10131a; color: #fff;
    padding: 110px 0 46px;
}
.aw-head h1 { font-family: 'Syne', sans-serif; font-weight: 800; font-size: clamp(1.9rem, 4vw, 2.8rem); margin-bottom: 8px; }
.aw-head .crumb { font-size: .82rem; color: rgba(255,255,255,.6); margin-bottom: 10px; }
.aw-head .crumb a { color: rgba(255,255,255,.85); text-decoration: none; }
.aw-stat {
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 12px; padding: 12px 16px;
    background: rgba(255,255,255,.05);
}
.aw-stat .k { font-size: .72rem; text-transform: uppercase; letter-spacing: .5px; color: rgba(255,255,255,.55); }
.aw-stat .v { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.25rem; }

.aw-body { padding: 40px 0 72px; }

.aw-panel {
    background: #fff; border: 1px solid var(--aw-border);
    border-radius: 16px; padding: 22px;
}
.aw-panel h4 { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.05rem; margin-bottom: 14px; }

.aw-nom {
    display: flex; gap: 14px; align-items: flex-start;
    background: #fff; border: 1px solid var(--aw-border);
    border-radius: 14px; padding: 16px; height: 100%;
}
.aw-avatar {
    width: 54px; height: 54px; border-radius: 50%;
    background: #fff1ec; color: var(--aw-accent);
    display: flex; align-items: center; justify-content: center;
    font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1rem;
    flex: 0 0 54px; overflow: hidden;
}
.aw-avatar img { width: 100%; height: 100%; object-fit: cover; }
.aw-nom h6 { font-weight: 700; margin-bottom: 2px; }
.aw-nom .org { color: var(--aw-muted); font-size: .84rem; }
.aw-nom .bio { color: var(--aw-sub); font-size: .86rem; margin: 8px 0 10px; }
.aw-tally { font-family: 'Syne', sans-serif; font-weight: 700; color: var(--aw-accent); font-size: .95rem; }

.aw-rank-row {
    display: flex; align-items: center; gap: 10px;
    padding: 9px 0; border-top: 1px dashed var(--aw-border);
    font-size: .9rem;
}
.aw-rank-row:first-child { border-top: 0; }
.aw-rank {
    width: 22px; height: 22px; border-radius: 50%;
    background: #f1f2f6; color: var(--aw-sub);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: .72rem; font-weight: 700;
}
.aw-rank.top { background: var(--aw-gold); color: #fff; }

.btn-vote {
    background: var(--aw-accent); color: #fff; border: 0;
    border-radius: 9px; padding: 8px 16px; font-weight: 600; font-size: .85rem;
}
.btn-vote:hover { background: #e04300; color: #fff; }
.btn-vote[disabled] { background: #d7d9e0; cursor: not-allowed; }


</style>

<!-- Header -->
<section class="aw-head">
    <div class="container">
        <div class="crumb">
            <a href="{{ route('events.show', $event) }}">{{ $event->name }}</a>
            &nbsp;/&nbsp;
            <a href="{{ route('awards.index', $event) }}">Awards</a>
            &nbsp;/&nbsp; {{ $category->name }}
        </div>
        <h1>{{ $category->name }}</h1>
        @if($category->description)
            <p class="mb-3" style="color:rgba(255,255,255,.72);max-width:640px;">{{ $category->description }}</p>
        @endif

        <div class="row g-2 mt-3" style="max-width:640px;">
            <div class="col-6 col-md-3">
                <div class="aw-stat">
                    <div class="k">Nominees</div>
                    <div class="v">{{ $nominees->count() }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="aw-stat">
                    <div class="k">Votes</div>
                    <div class="v">{{ number_format($totalVotes) }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="aw-stat">
                    <div class="k">Status</div>
                    <div class="v" style="font-size:.95rem;">{{ $votingOpen ? 'Voting open' : $category->voting_status_label }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="aw-stat">
                    <div class="k">Per vote</div>
                    <div class="v" style="font-size:.95rem;">
                        @if($category->is_free_voting)
                            Free
                        @else
                            {{ $category->currency }} {{ number_format((float) $category->vote_price, 0) }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="aw-body">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <!-- Ballot -->
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0" style="font-family:'Syne',sans-serif;font-weight:700;">The ballot</h4>
                    @if($nominationsOpen)
                        <a class="btn-vote" style="text-decoration:none;"
                           href="{{ route('awards.nominate', ['event' => $event->slug, 'category' => $category->slug]) }}">
                            <i class="isax isax-user-add me-1"></i> Nominate someone
                        </a>
                    @else
                        <span class="btn-vote" style="text-decoration:none;opacity:.5;cursor:not-allowed;"
                              title="{{ $category->nominationsWindow()['label'] }}">
                            Nominate · {{ $category->nominationsWindow()['label'] }}
                        </span>
                    @endif
                </div>

                @forelse($nominees as $nominee)
                    <div class="aw-nom mb-3">
                        <div class="aw-avatar">
                            @if($nominee->image_url)
                                <img src="{{ $nominee->image_url }}" alt="{{ $nominee->name }}" loading="lazy">
                            @else
                                {{ $nominee->initials }}
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0">{{ $nominee->name }}</h6>
                            <div class="org">
                                {{ $nominee->role_title ? $nominee->role_title : '' }}
                                @if($nominee->role_title && $nominee->organisation) &middot; @endif
                                {{ $nominee->organisation }}
                            </div>
                            @if($nominee->bio)
                                <div class="bio">{{ \Illuminate\Support\Str::limit($nominee->bio, 160) }}</div>
                            @endif
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="aw-tally">{{ number_format($nominee->votes_count) }} votes</span>
                                @if($votingOpen)
                                    <a class="btn-vote" style="text-decoration:none;"
                                       href="{{ route('awards.vote.create', ['event' => $event->slug, 'category' => $category->slug, 'nominee' => $nominee->id]) }}">
                                        Vote
                                    </a>
                                @else
                                    <button type="button" class="btn-vote" disabled>Voting closed</button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="aw-panel text-center" style="color:var(--aw-muted);">
                        No approved nominees yet. Check back soon.
                    </div>
                @endforelse
            </div>

            <!-- Leaderboard -->
            <div class="col-lg-4">
                <div class="aw-panel">
                    <h4>Leaderboard</h4>
                    @forelse($leaderboard as $nominee)
                        <div class="aw-rank-row">
                            <span class="aw-rank {{ $loop->iteration <= 3 ? 'top' : '' }}">{{ $loop->iteration }}</span>
                            <span class="text-truncate">{{ $nominee->name }}</span>
                            <span class="ms-auto fw-semibold">{{ number_format($nominee->votes_count) }}</span>
                        </div>
                    @empty
                        <p class="mb-0" style="color:var(--aw-muted);">No votes yet. Be the first.</p>
                    @endforelse
                </div>

                @if(!$category->is_free_voting)
                    <div class="aw-panel mt-3" style="background:#fff8f4;border-color:#ffe0d3;">
                        <h4 style="font-size:.95rem;">How voting works</h4>
                        <p class="mb-1" style="font-size:.86rem;color:var(--aw-sub);">
                            Buy votes with M-Pesa or card. Votes are credited the moment payment is confirmed.
                        </p>
                        <p class="mb-0" style="font-size:.86rem;color:var(--aw-sub);">
                            Minimum {{ $category->min_votes_per_order }} vote(s), maximum {{ $category->max_votes_per_order }} per order.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
