<?php $page = "events"; ?>
@extends('layout.mainlayout')

@section('meta_description', 'Vote for ' . $nominee->name . ' in ' . $category->name . ' at ' . $event->name . '.')
@section('body_class', 'header-solid')

@section('content')
<style>
:root {
    --pv-green:      #0f9d58;
    --pv-green-dark: #0b7c44;
    --pv-green-soft: #e9f7f0;
    --pv-green-line: #cfe9dc;
    --pv-ink:        #0f1b16;
    --pv-sub:        #5c6b64;
    --pv-muted:      #8b978f;
    --pv-line:       #e4eae7;
    --pv-bg:         #f5f8f6;
}
body { background: var(--pv-bg); }

/* ---------- shell ---------- */
.pv-wrap { max-width: 1080px; margin: 0 auto; padding: 30px 20px 72px; }
.pv-crumb { font-size: .82rem; color: var(--pv-muted); margin-bottom: 14px; }
.pv-crumb a { color: var(--pv-sub); text-decoration: none; }
.pv-crumb a:hover { color: var(--pv-ink); }
.pv-grid { display: grid; grid-template-columns: minmax(0, 1fr) 360px; gap: 26px; align-items: start; }
.pv-main { min-width: 0; }

/* ---------- cards ---------- */
.pv-card {
    background: #fff; border: 1px solid var(--pv-line); border-radius: 16px;
    padding: 24px; margin-bottom: 18px;
}
.pv-step { display: flex; gap: 14px; align-items: flex-start; margin-bottom: 18px; }
.pv-num {
    flex: 0 0 36px; width: 36px; height: 36px; border-radius: 50%;
    background: var(--pv-green-soft); color: var(--pv-green-dark);
    display: grid; place-items: center; font-weight: 800; font-size: .82rem; letter-spacing: .5px;
}
.pv-step h2 { font-family: 'Syne', sans-serif; font-size: 1.18rem; font-weight: 700; margin: 0 0 3px; color: var(--pv-ink); }
.pv-step p { margin: 0; font-size: .87rem; color: var(--pv-sub); }
.pv-step p strong { color: var(--pv-ink); font-weight: 600; }

/* ---------- tiers ---------- */
.pv-tiers { display: grid; gap: 10px; }
.pv-tier {
    position: relative; display: flex; align-items: center; gap: 14px;
    border: 1.5px solid var(--pv-line); border-radius: 12px;
    padding: 14px 16px; cursor: pointer; margin: 0;
    transition: border-color .15s, background .15s, box-shadow .15s;
}
.pv-tier:hover { border-color: #c9d8d1; background: #fbfdfc; }
.pv-tier.is-selected {
    border-color: var(--pv-green); background: #f6fdf9;
    box-shadow: 0 0 0 3px rgba(15,157,88,.1);
}
.pv-tier input[type="radio"] { position: absolute; opacity: 0; pointer-events: none; }
.pv-tier-body { flex: 1 1 auto; min-width: 0; }
.pv-tier-title {
    display: flex; align-items: center; gap: 8px; flex-wrap: wrap;
    font-weight: 700; font-size: .98rem; color: var(--pv-ink); line-height: 1.2;
}
.pv-tier-sub { display: block; font-size: .8rem; color: var(--pv-muted); margin-top: 3px; }
.pv-badge {
    background: var(--pv-green-soft); color: var(--pv-green-dark);
    font-size: .62rem; font-weight: 800; letter-spacing: .9px; text-transform: uppercase;
    padding: 3px 8px; border-radius: 50px; border: 1px solid var(--pv-green-line);
}
.pv-tier-price { font-weight: 700; font-size: .95rem; color: var(--pv-ink); white-space: nowrap; }
.pv-radio {
    flex: 0 0 20px; width: 20px; height: 20px; border-radius: 50%;
    border: 2px solid #cbd6d1; position: relative; transition: border-color .15s;
}
.pv-tier.is-selected .pv-radio { border-color: var(--pv-green); }
.pv-tier.is-selected .pv-radio::after {
    content: ''; position: absolute; inset: 3px; border-radius: 50%; background: var(--pv-green);
}

/* custom amount */
.pv-or { display: flex; align-items: center; gap: 12px; margin: 18px 0 12px; }
.pv-or::before, .pv-or::after { content: ''; height: 1px; background: var(--pv-line); flex: 1; }
.pv-or span { font-size: .7rem; letter-spacing: 1.2px; text-transform: uppercase; color: var(--pv-muted); font-weight: 700; }
.pv-tier-custom { align-items: flex-start; }
.pv-amount {
    display: flex; align-items: center; gap: 8px; margin-top: 10px;
    border: 1.5px solid var(--pv-line); border-radius: 10px; padding: 10px 12px; background: #fff;
    max-width: 260px;
}
.pv-amount:focus-within { border-color: var(--pv-green); box-shadow: 0 0 0 3px rgba(15,157,88,.1); }
.pv-amount .cur { font-size: .85rem; font-weight: 700; color: var(--pv-sub); }
.pv-amount input {
    border: 0; outline: 0; width: 100%; font-size: .95rem; font-weight: 600;
    color: var(--pv-ink); background: transparent; padding: 0;
}
.pv-amount input::placeholder { color: #b8c3bd; font-weight: 500; }
.pv-min { font-size: .76rem; color: var(--pv-muted); margin-top: 6px; }
.pv-warn {
    display: none; font-size: .8rem; color: #b3261e; margin-top: 8px; font-weight: 600;
}
.pv-warn.show { display: block; }

/* ---------- fields ---------- */
.pv-field { margin-bottom: 14px; }
.pv-field label { display: block; font-size: .82rem; font-weight: 600; color: var(--pv-sub); margin-bottom: 6px; }
.pv-field label .req { color: #d33f00; }
.pv-field input {
    width: 100%; border: 1.5px solid var(--pv-line); border-radius: 10px;
    padding: 12px 14px; font-size: .94rem; color: var(--pv-ink); background: #fff;
}
.pv-field input::placeholder { color: #b8c3bd; }
.pv-field input:focus {
    outline: 0; border-color: var(--pv-green); box-shadow: 0 0 0 3px rgba(15,157,88,.1);
}
.pv-field .help { font-size: .76rem; color: var(--pv-muted); margin-top: 5px; }

/* ---------- pay ---------- */
.pv-total {
    display: flex; justify-content: space-between; align-items: center;
    border-top: 1px dashed var(--pv-line); margin-top: 20px; padding-top: 16px;
}
.pv-total span { font-size: .72rem; letter-spacing: 1.2px; text-transform: uppercase; color: var(--pv-muted); font-weight: 700; }
.pv-total strong { font-size: 1.15rem; color: var(--pv-ink); }
.pv-pay {
    width: 100%; margin-top: 14px; border: 0; border-radius: 12px;
    background: var(--pv-green); color: #fff; font-weight: 700; font-size: 1rem;
    padding: 15px 20px; display: flex; align-items: center; justify-content: center; gap: 10px;
    transition: background .15s, transform .05s;
}
.pv-pay:hover { background: var(--pv-green-dark); color: #fff; }
.pv-pay:active { transform: translateY(1px); }
.pv-pay[disabled] { background: #c8d6ce; cursor: not-allowed; }
.pv-pay .m {
    width: 26px; height: 26px; border-radius: 7px; background: rgba(255,255,255,.18);
    display: grid; place-items: center; font-size: .78rem; font-weight: 800;
}
.pv-pay .arrow { margin-left: auto; }
.pv-card-pay {
    width: 100%; margin-top: 10px; background: #fff; border: 1.5px solid var(--pv-line);
    border-radius: 12px; padding: 13px 18px; font-weight: 600; font-size: .92rem; color: var(--pv-ink);
    display: flex; align-items: center; justify-content: center; gap: 8px;
}
.pv-card-pay:hover { border-color: var(--pv-green); color: var(--pv-green-dark); }
.pv-card-pay[disabled] { opacity: .5; cursor: not-allowed; }
.pv-note {
    display: flex; align-items: flex-start; gap: 7px; margin: 12px 0 0;
    font-size: .78rem; color: var(--pv-sub);
}
.pv-note i { color: var(--pv-green); margin-top: 1px; }

/* ---------- summary ---------- */
.pv-side { position: sticky; top: 96px; }
.pv-summary {
    background: #fff; border: 1px solid var(--pv-line); border-radius: 16px; padding: 22px;
}
.pv-sum-head {
    font-size: .68rem; letter-spacing: 1.4px; text-transform: uppercase;
    color: var(--pv-muted); font-weight: 800; margin-bottom: 16px;
}
.pv-sum-who { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
.pv-sum-avatar {
    flex: 0 0 46px; width: 46px; height: 46px; border-radius: 10px; overflow: hidden;
    background: var(--pv-green); color: #fff; display: grid; place-items: center;
    font-weight: 800; font-size: 1rem;
}
.pv-sum-avatar img { width: 100%; height: 100%; object-fit: cover; }
.pv-sum-name { font-weight: 700; font-size: .95rem; color: var(--pv-ink); line-height: 1.25; }
.pv-sum-cat { font-size: .78rem; color: var(--pv-muted); margin-top: 2px; }
.pv-row {
    display: flex; justify-content: space-between; gap: 12px;
    padding: 10px 0; border-top: 1px solid var(--pv-line); font-size: .86rem;
}
.pv-row span { color: var(--pv-sub); }
.pv-row strong { color: var(--pv-ink); font-weight: 700; }
.pv-row.total strong { font-size: 1rem; }
.pv-stk {
    display: flex; gap: 10px; align-items: flex-start;
    background: var(--pv-green-soft); border: 1px solid var(--pv-green-line);
    border-radius: 12px; padding: 12px 14px; margin-top: 16px;
    font-size: .79rem; color: #1d5c3f; line-height: 1.5;
}
.pv-stk i { color: var(--pv-green-dark); margin-top: 2px; }
.pv-learn {
    display: inline-flex; align-items: center; gap: 6px; margin-top: 16px;
    font-size: .82rem; font-weight: 600; color: var(--pv-sub); text-decoration: none;
}
.pv-learn:hover { color: var(--pv-green-dark); }

/* ---------- responsive ---------- */
@media (max-width: 991px) {
    .pv-grid { grid-template-columns: minmax(0, 1fr); }
    .pv-side { position: static; order: 2; }
    .pv-main { order: 1; }
}
@media (max-width: 575px) {
    .pv-wrap { padding: 92px 14px 56px; }
    .pv-card { padding: 18px; border-radius: 14px; }
    .pv-tier { padding: 13px 14px; gap: 10px; }
    .pv-tier-price { font-size: .9rem; }
    .pv-tier-sub { font-size: .76rem; }
    .pv-pay { font-size: .95rem; }
    .pv-amount { max-width: none; }
}
</style>

<div class="pv-wrap">
    <div class="pv-crumb">
        <a href="{{ route('awards.hub') }}">Awards</a> &nbsp;/&nbsp;
        <a href="{{ route('awards.category', ['event' => $event->slug, 'category' => $category->slug]) }}">{{ $category->name }}</a>
        &nbsp;/&nbsp; Vote
    </div>

    @if(session('error'))
        <div class="alert alert-danger" style="border-radius:12px;">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" style="border-radius:12px;">
            <strong class="d-block mb-1" style="font-size:.9rem;">Please check these:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="pv-grid">
        <div class="pv-main">
            <form method="POST"
                  action="{{ route('awards.vote.store', ['event' => $event->slug, 'category' => $category->slug]) }}"
                  id="pvForm">
                @csrf
                <input type="hidden" name="nominee_id" value="{{ $nominee->id }}">
                <input type="hidden" name="votes" id="pvVotes" value="{{ $packages->first()->votes ?? $minVotes }}">
                <input type="hidden" name="custom_amount" id="pvCustomAmount" value="">
                @unless($isFree)
                    <input type="hidden" name="payment_method" id="pvMethod" value="mpesa">
                @endunless

                <!-- 01 -->
                <section class="pv-card">
                    <div class="pv-step">
                        <span class="pv-num">01</span>
                        <div>
                            <h2>Your vote</h2>
                            <p>For <strong>{{ $nominee->name }}</strong> &middot; {{ $category->name }}</p>
                        </div>
                    </div>

                    <div class="pv-tiers" id="pvTiers">
                        @foreach($packages as $package)
                            <label class="pv-tier {{ $loop->first ? 'is-selected' : '' }}"
                                   data-votes="{{ $package->votes }}"
                                   data-price="{{ (float) $package->price }}">
                                <input type="radio" name="tier" value="pkg-{{ $package->id }}" @checked($loop->first)>
                                <span class="pv-tier-body">
                                    <span class="pv-tier-title">
                                        {{ $package->votes }} {{ \Illuminate\Support\Str::plural('vote', (int) $package->votes) }}
                                        @if($popularId === $package->id)
                                            <span class="pv-badge">Popular</span>
                                        @endif
                                    </span>
                                    <span class="pv-tier-sub">
                                        {{ $package->votes }} {{ \Illuminate\Support\Str::plural('vote', (int) $package->votes) }} for {{ $event->name }}
                                    </span>
                                </span>
                                <span class="pv-tier-price">{{ $currency }} {{ number_format((float) $package->price) }}</span>
                                <span class="pv-radio"></span>
                            </label>
                        @endforeach

                        @if(!$isFree)
                            <div class="pv-or"><span>or choose your own amount</span></div>

                            <label class="pv-tier pv-tier-custom {{ $packages->isEmpty() ? 'is-selected' : '' }}" id="pvCustomTier">
                                <input type="radio" name="tier" value="custom" @checked($packages->isEmpty())>
                                <span class="pv-tier-body">
                                    <span class="pv-tier-title">Enter any amount</span>
                                    <span class="pv-tier-sub">
                                        Each {{ $currency }} {{ number_format($votePrice) }} adds one vote
                                    </span>
                                    <span class="pv-amount">
                                        <span class="cur">{{ $currency }}</span>
                                        <input type="text" inputmode="numeric" id="pvAmount" placeholder="e.g. 500"
                                               value="{{ old('custom_amount') }}" autocomplete="off">
                                    </span>
                                    <span class="pv-min">Minimum {{ $currency }} {{ number_format($votePrice * $minVotes) }}</span>
                                </span>
                                <span class="pv-tier-price" id="pvCustomPrice"></span>
                                <span class="pv-radio"></span>
                            </label>

                            <div class="pv-warn" id="pvWarn"></div>
                        @endif
                    </div>
                </section>

                <!-- 02 -->
                <section class="pv-card">
                    <div class="pv-step">
                        <span class="pv-num">02</span>
                        <div>
                            <h2>Your details</h2>
                            <p>
                                @if($isFree)
                                    Free voting, so we only need your email.
                                @else
                                    Enter the name and number for your {{ $currency === 'KES' ? 'M-Pesa' : 'mobile money' }} payment.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="pv-field">
                        <label for="pvName">Full name <span class="req">*</span></label>
                        <input type="text" id="pvName" name="voter_name" value="{{ old('voter_name') }}"
                               placeholder="Your full name" maxlength="120" required>
                    </div>

                    <div class="pv-field">
                        <label for="pvEmail">Email address <span class="req">*</span></label>
                        <input type="email" id="pvEmail" name="voter_email" value="{{ old('voter_email') }}"
                               placeholder="you@example.com" maxlength="190" required>
                        <div class="help">Your receipt and vote reference go here.</div>
                    </div>

                    <div class="pv-field">
                        <label for="pvPhone">M-Pesa phone number <span class="req">*</span></label>
                        <input type="text" id="pvPhone" name="voter_phone" value="{{ old('voter_phone') }}"
                               placeholder="07XX XXX XXX" maxlength="20" required>
                        <div class="help">Kenyan number, e.g. 0712345678.</div>
                    </div>

                    <div class="pv-field">
                        <label for="pvReferral">Referral code (optional)</label>
                        <input type="text" id="pvReferral" name="referral_code" value="{{ old('referral_code') }}"
                               placeholder="e.g. JANE24" maxlength="40" style="text-transform:uppercase;">
                        <div class="help">If a creator told you to use their code, enter it here.</div>
                    </div>

                    <div class="pv-total">
                        <span>Your total</span>
                        <strong id="pvTotalMobile">{{ $currency }} {{ number_format((float) ($packages->first()->price ?? $votePrice * $minVotes)) }}</strong>
                    </div>

                    @if($isFree)
                        <button type="submit" class="pv-pay" id="pvPayFree">
                            <span>Cast free vote</span>
                            <i class="isax isax-arrow-right arrow"></i>
                        </button>
                    @else
                        <button type="submit" class="pv-pay" data-method="mpesa" id="pvPay">
                            <span class="m">M</span>
                            <span>Pay with M-Pesa</span>
                            <i class="isax isax-arrow-right arrow"></i>
                        </button>
                        <button type="submit" class="pv-card-pay" data-method="card" id="pvPayCard">
                            <i class="isax isax-card"></i>
                            <span>Pay by card instead</span>
                        </button>
                        <p class="pv-note">
                            <i class="isax isax-tick-circle"></i>
                            <span>Votes are added only after M-Pesa confirms your payment.</span>
                        </p>
                    @endif
                </section>
            </form>
        </div>

        <aside class="pv-side">
            <div class="pv-summary">
                <div class="pv-sum-head">Your selection</div>
                <div class="pv-sum-who">
                    <span class="pv-sum-avatar">
                        @if($nominee->image_url)
                            <img src="{{ $nominee->image_url }}" alt="{{ $nominee->name }}">
                        @else
                            {{ $nominee->initials }}
                        @endif
                    </span>
                    <span>
                        <span class="pv-sum-name">{{ $nominee->name }}</span>
                        <span class="pv-sum-cat">{{ $category->name }}</span>
                    </span>
                </div>

                <div class="pv-row">
                    <span>Votes selected</span>
                    <strong id="pvSumVotes">{{ $packages->first()->votes ?? $minVotes }} {{ \Illuminate\Support\Str::plural('vote', (int) ($packages->first()->votes ?? $minVotes)) }}</strong>
                </div>
                <div class="pv-row">
                    <span>Rate</span>
                    <strong id="pvSumRate">{{ $currency }} {{ number_format((float) ($packages->first() ? $packages->first()->price / max(1, (int) $packages->first()->votes) : $votePrice)) }} / vote</strong>
                </div>
                <div class="pv-row total">
                    <span>Total to pay</span>
                    <strong id="pvSumTotal">{{ $currency }} {{ number_format((float) ($packages->first()->price ?? $votePrice * $minVotes)) }}</strong>
                </div>

                <div class="pv-stk">
                    <i class="isax isax-call"></i>
                    <span>
                        @if($isFree)
                            Free votes are added straight away, one per email each day.
                        @else
                            We'll send an STK prompt to the phone number you enter. Check the amount and approve it to complete your vote.
                        @endif
                    </span>
                </div>

                <a class="pv-learn" href="{{ route('awards.hub') }}">
                    Learn about the awards <i class="isax isax-arrow-up-right"></i>
                </a>
            </div>
        </aside>
    </div>
</div>

<script>
(function () {
    var currency  = @json($currency);
    var votePrice = Number(@json($votePrice));
    var minVotes  = Number(@json($minVotes));
    var maxVotes  = Number(@json($maxVotes));
    var packages  = @json($packages->map(fn ($p) => ['votes' => (int) $p->votes, 'price' => (float) $p->price])->values());

    var tiers     = Array.prototype.slice.call(document.querySelectorAll('.pv-tier'));
    var customTier = document.getElementById('pvCustomTier');
    var amount    = document.getElementById('pvAmount');
    var warn      = document.getElementById('pvWarn');
    var votesField = document.getElementById('pvVotes');
    var customField = document.getElementById('pvCustomAmount');
    var sumVotes  = document.getElementById('pvSumVotes');
    var sumRate   = document.getElementById('pvSumRate');
    var sumTotal  = document.getElementById('pvSumTotal');
    var totalMobile = document.getElementById('pvTotalMobile');
    var customPrice = document.getElementById('pvCustomPrice');
    var payBtns   = [document.getElementById('pvPay'), document.getElementById('pvPayCard')].filter(Boolean);

    function money(n) {
        return currency + ' ' + Number(n).toLocaleString('en-KE', { maximumFractionDigits: 2 });
    }

    function priceFor(votes) {
        var match = packages.filter(function (p) { return p.votes === votes; })[0];
        return match ? Number(match.price) : votes * votePrice;
    }

    function plural(n) { return n + ' ' + (Number(n) === 1 ? 'vote' : 'votes'); }

    function paint(state) {
        tiers.forEach(function (t) { t.classList.remove('is-selected'); });
        if (state.custom) {
            if (customTier) customTier.classList.add('is-selected');
            if (customTier) customTier.querySelector('input[type=radio]').checked = true;
        } else {
            var row = tiers.filter(function (t) { return Number(t.dataset.votes) === state.votes; })[0];
            if (row) {
                row.classList.add('is-selected');
                row.querySelector('input[type=radio]').checked = true;
            }
        }

        votesField.value = state.votes > 0 ? state.votes : '';
        customField.value = state.custom && state.amount > 0 ? state.amount : '';

        sumVotes.textContent = plural(state.votes || 0);
        sumRate.textContent  = state.votes > 0 ? money((state.price / state.votes).toFixed(state.price % state.votes === 0 ? 0 : 2)) + ' / vote' : '—';
        sumTotal.textContent = money(state.price || 0);
        if (totalMobile) totalMobile.textContent = money(state.price || 0);
        if (customPrice) customPrice.textContent = state.custom && state.votes > 0 ? money(state.price) : '';

        var problem = '';
        if (state.custom) {
            if (!state.amount) problem = 'Enter an amount to continue.';
            else if (state.votes < minVotes) problem = 'The minimum is ' + money(votePrice * minVotes) + ' (' + plural(minVotes) + ').';
            else if (state.votes > maxVotes) problem = 'The maximum is ' + plural(maxVotes) + ' per order.';
        }

        if (warn) {
            warn.textContent = problem;
            warn.classList.toggle('show', !!problem);
        }

        payBtns.forEach(function (b) { b.disabled = !!problem; });
    }

    var state = { custom: false, votes: 0, price: 0, amount: 0 };
    var first = packages[0];

    if (first) {
        state.votes = first.votes;
        state.price = Number(first.price);
    } else if (customTier) {
        // No bundles: the voter must type an amount, so nothing is chosen yet.
        state.custom = true;
    } else {
        state.votes = minVotes;
        state.price = votePrice * minVotes;
    }

    paint(state);

    // Arriving from a failed payment with the same number of votes.
    var preselect = Number(@json($preselectVotes ?? 0));
    if (preselect > 0 && preselect !== state.votes) {
        var preset = priceFor(preselect);
        var presetRow = tiers.filter(function (t) { return Number(t.dataset.votes) === preselect; })[0];

        if (presetRow) {
            paint({ custom: false, votes: preselect, price: preset, amount: 0 });
        } else if (customTier) {
            if (amount) amount.value = preset;
            paint({ custom: true, votes: preselect, price: preset, amount: preset });
        }
    }

    tiers.forEach(function (tier) {
        tier.addEventListener('click', function (e) {
            if (e.target === amount) return;

            if (tier === customTier) {
                state.custom = true;
                state.amount = parseFloat((amount.value || '').replace(/[^0-9.]/g, '')) || 0;
                state.votes = state.amount > 0 ? Math.floor(state.amount / votePrice) : 0;
                state.price = state.votes > 0 ? priceFor(state.votes) : 0;
            } else {
                state.custom = false;
                state.amount = 0;
                state.votes = Number(tier.dataset.votes);
                state.price = Number(tier.dataset.price);
            }
            paint(state);

            if (tier === customTier && amount) {
                amount.focus();
                amount.select();
            }
        });
    });

    if (amount) {
        amount.addEventListener('input', function () {
            var raw = amount.value.replace(/[^0-9.]/g, '');
            amount.value = raw;
            state.custom = true;
            state.amount = parseFloat(raw) || 0;
            state.votes = state.amount > 0 ? Math.floor(state.amount / votePrice) : 0;
            state.price = state.votes > 0 ? priceFor(state.votes) : 0;
            paint(state);
        });
        amount.addEventListener('focus', function () {
            state.custom = true;
            state.amount = parseFloat((amount.value || '').replace(/[^0-9.]/g, '')) || 0;
            state.votes = state.amount > 0 ? Math.floor(state.amount / votePrice) : 0;
            state.price = state.votes > 0 ? priceFor(state.votes) : 0;
            paint(state);
        });
    }

    var methodField = document.getElementById('pvMethod');

    [document.getElementById('pvPay'), document.getElementById('pvPayCard')].filter(Boolean).forEach(function (b) {
        b.addEventListener('click', function () {
            if (methodField) methodField.value = b.dataset.method;
        });
    });

    var form = document.getElementById('pvForm');
    form.addEventListener('submit', function () {
        payBtns.forEach(function (b) { b.disabled = true; });
        var btn = document.getElementById('pvPay') || document.getElementById('pvPayFree');
        if (btn) {
            btn.innerHTML = '<span>Starting payment…</span>';
        }
    });
})();
</script>
@endsection
