<?php $page = "events"; ?>
@extends('layout.mainlayout')

@section('body_class', 'header-solid')

@section('content')
<style>
body { background: #f8f9fc; }
.aw-wrap { padding: 40px 0 90px; }
.aw-panel {
    background: #fff; border: 1px solid #e9ebf0; border-radius: 18px;
    padding: 36px 28px; max-width: 560px; margin: 0 auto; text-align: center;
}
.aw-panel h1 { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.5rem; margin-bottom: 8px; }
.aw-panel p { color: #5b6270; font-size: .94rem; }
.aw-spinner {
    width: 46px; height: 46px; margin: 0 auto 20px;
    border: 3px solid #ffe0d3; border-top-color: #fc4c00;
    border-radius: 50%; animation: aw-spin .9s linear infinite;
}
@keyframes aw-spin { to { transform: rotate(360deg); } }
.aw-state { font-size: .86rem; color: #878a99; margin-top: 14px; }
.aw-ref {
    font-family: monospace; background: #f1f2f6; border-radius: 8px;
    padding: 3px 8px; font-size: .82rem; color: #14161c;
}
.btn-aw { background: #fc4c00; color: #fff; border: 0; border-radius: 10px; padding: 11px 22px; font-weight: 600; text-decoration: none; display: inline-block; }
.btn-aw:hover { background: #e04300; color: #fff; }
.btn-aw-ghost { background: transparent; color: #14161c; border: 1px solid #e9ebf0; border-radius: 10px; padding: 11px 22px; font-weight: 600; text-decoration: none; display: inline-block; }
</style>

<section class="aw-wrap">
    <div class="container">
        <div class="aw-panel">
            @if(session('error'))
                <div class="alert alert-danger text-start">{{ session('error') }}</div>
            @endif

            <div class="aw-spinner" id="spinner"></div>

            <h1 id="headline">
                {{ $type === 'vote' ? 'Confirming your votes' : 'Confirming your nomination' }}
            </h1>

            <p id="message">
                {{ session('pending_message', 'Approve the payment prompt on your phone. This page updates automatically.') }}
            </p>

            @if($type === 'vote')
                <p style="font-size:.9rem;">
                    <strong>{{ $record->votes }}</strong> vote(s) &middot;
                    {{ $record->currency }} {{ number_format((float) $record->amount, 0) }}
                    @if($record->nominee)
                        &middot; for <strong>{{ $record->nominee->name }}</strong>
                    @endif
                </p>
            @else
                <p style="font-size:.9rem;">
                    Nomination for <strong>{{ $record->name }}</strong>
                    @if($record->category)
                        &middot; {{ $record->category->name }}
                    @endif
                </p>
            @endif

            <p class="aw-state">
                Reference <span class="aw-ref">{{ $ref }}</span>
            </p>

            <div class="mt-4 d-flex gap-2 justify-content-center">
                <a href="{{ $type === 'vote' && $record->category
                        ? route('awards.category', ['event' => $record->category->event->slug, 'category' => $record->category->slug])
                        : route('events.index') }}"
                   class="btn-aw-ghost">Back</a>
                <a href="{{ route('awards.payment.status', ['ref' => $ref]) }}" class="btn-aw" id="checkBtn">Check now</a>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const statusUrl = @js(route('awards.payment.status', ['ref' => $ref]));
    const headline  = document.getElementById('headline');
    const message   = document.getElementById('message');
    const spinner   = document.getElementById('spinner');
    let attempts = 0;

    async function poll() {
        attempts++;

        try {
            const res  = await fetch(statusUrl, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();

            if (data.status === 'completed' || data.payment_status === 'paid') {
                spinner.style.display = 'none';
                headline.textContent = 'Payment confirmed';
                message.textContent  = data.type === 'vote'
                    ? 'Thank you. Your votes for ' + (data.nominee || 'your nominee') + ' have been counted.'
                    : 'Thank you. Your nomination has been received and will be reviewed.';

                if (data.redirect) {
                    setTimeout(function () { window.location.href = data.redirect; }, 2500);
                }
                return;
            }

            if (data.status === 'failed' || data.payment_status === 'failed') {
                spinner.style.display = 'none';
                headline.textContent = 'Payment not completed';
                message.textContent  = 'The payment did not go through. You can go back and try again.';
                return;
            }
        } catch (e) {
            // network hiccup: keep polling
        }

        // Stop polling after ~5 minutes, leave the manual check button available.
        if (attempts < 75) {
            setTimeout(poll, 4000);
        } else {
            message.textContent = 'Still waiting for confirmation. Use "Check now" if you have completed the payment.';
        }
    }

    setTimeout(poll, 3000);
})();
</script>
@endsection
