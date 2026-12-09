<?php $page = "events"; ?>
@extends('layout.mainlayout')

@section('body_class', 'header-solid')

@section('meta_description', 'Payment status for your Miles Montego awards payment.')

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

/* state icon */
.aw-icon { width: 56px; height: 56px; margin: 0 auto 20px; display: grid; place-items: center; border-radius: 50%; }
.aw-icon svg { width: 26px; height: 26px; }
.aw-spinner {
    width: 46px; height: 46px; margin: 0 auto 20px;
    border: 3px solid #ffe0d3; border-top-color: #fc4c00;
    border-radius: 50%; animation: aw-spin .9s linear infinite;
}
@keyframes aw-spin { to { transform: rotate(360deg); } }
.aw-icon-paid   { background: #e7f7ef; color: #0f9d58; }
.aw-icon-failed { background: #fdeaea; color: #d92d20; }

.aw-state { font-size: .86rem; color: #878a99; margin-top: 14px; }
.aw-ref {
    font-family: monospace; background: #f1f2f6; border-radius: 8px;
    padding: 3px 8px; font-size: .82rem; color: #14161c;
}
.aw-reason {
    font-size: .82rem; color: #8b6470; background: #fdf4f5; border: 1px solid #f7e3e5;
    border-radius: 10px; padding: 10px 12px; margin-top: 14px; text-align: left;
}
.aw-actions { margin-top: 22px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
.btn-aw { background: #fc4c00; color: #fff; border: 0; border-radius: 10px; padding: 11px 22px; font-weight: 600; text-decoration: none; display: inline-block; }
.btn-aw:hover { background: #e04300; color: #fff; }
.btn-aw[disabled] { opacity: .65; cursor: default; }
.btn-aw-ghost { background: transparent; color: #14161c; border: 1px solid #e9ebf0; border-radius: 10px; padding: 11px 22px; font-weight: 600; text-decoration: none; display: inline-block; }
.btn-aw-ghost:hover { background: #f5f6f9; color: #14161c; }
</style>

<section class="aw-wrap">
    <div class="container">
        <div class="aw-panel">
            @if(session('error'))
                <div class="alert alert-danger text-start">{{ session('error') }}</div>
            @endif

            {{-- icon: one of the three, picked server-side --}}
            <div id="iconPending" class="aw-spinner" @if($state !== 'pending') style="display:none" @endif></div>
            <div id="iconPaid" class="aw-icon aw-icon-paid" @if($state !== 'paid') style="display:none" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            </div>
            <div id="iconFailed" class="aw-icon aw-icon-failed" @if($state !== 'failed') style="display:none" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5"/><path d="M12 16.5h.01"/><circle cx="12" cy="12" r="9"/></svg>
            </div>

            <h1 id="headline">
                @if($state === 'paid')
                    Payment confirmed
                @elseif($state === 'failed')
                    Payment not completed
                @else
                    {{ $type === 'vote' ? 'Confirming your votes' : 'Confirming your nomination' }}
                @endif
            </h1>

            <p id="message">
                @if($state === 'paid')
                    @if($type === 'vote')
                        Thank you. Your votes for {{ $record->nominee->name ?? 'your nominee' }} have been counted.
                    @else
                        Thank you. Your nomination has been received and will be reviewed.
                    @endif
                @elseif($state === 'failed')
                    @if($type === 'vote')
                        M-Pesa did not complete this payment, so no votes were added.
                        If money left your account, send us the reference below and we will trace it.
                    @else
                        The nomination fee was not paid, so the nomination was not submitted.
                        You can start it again below.
                    @endif
                @else
                    {{ session('pending_message', 'Approve the payment prompt on your phone. This page updates automatically.') }}
                @endif
            </p>

            @if($state === 'failed' && $reason)
                <div class="aw-reason" id="reasonBox">
                    <strong>What the gateway said:</strong> {{ \Illuminate\Support\Str::limit(preg_replace('/^M-Pesa payment failed:\s*/i', '', $reason), 180) }}
                </div>
            @else
                <div class="aw-reason" id="reasonBox" style="display:none"></div>
            @endif

            @if($type === 'vote')
                <p style="font-size:.9rem;" class="mt-3">
                    <strong>{{ $record->votes }}</strong> vote(s) &middot;
                    {{ $record->currency }} {{ number_format((float) $record->amount, 0) }}
                    @if($record->nominee)
                        &middot; for <strong>{{ $record->nominee->name }}</strong>
                    @endif
                </p>
            @else
                <p style="font-size:.9rem;" class="mt-3">
                    Nomination for <strong>{{ $record->name }}</strong>
                    @if($record->category)
                        &middot; {{ $record->category->name }}
                    @endif
                </p>
            @endif

            <p class="aw-state">
                Reference <span class="aw-ref">{{ $ref }}</span>
            </p>

            <div class="aw-actions">
                <a href="{{ $backUrl }}" class="btn-aw-ghost">Back</a>

                <button type="button" class="btn-aw" id="checkBtn"
                        @if($state !== 'pending') style="display:none" @endif>Check now</button>

                <a href="{{ $retryUrl ?: '#' }}" class="btn-aw" id="retryBtn"
                   @if($state !== 'failed' || !$retryUrl) style="display:none" @endif>
                    {{ $type === 'vote' ? 'Try again' : 'Nominate again' }}
                </a>
            </div>
        </div>
    </div>
</section>

<script>
(function () {
    const statusUrl = @js(route('awards.payment.status', ['ref' => $ref]));
    const type      = @js($type);
    const nominee   = @js($type === 'vote' ? ($record->nominee->name ?? null) : null);

    const el = {
        pending: document.getElementById('iconPending'),
        paid:    document.getElementById('iconPaid'),
        failed:  document.getElementById('iconFailed'),
        head:    document.getElementById('headline'),
        msg:     document.getElementById('message'),
        reason:  document.getElementById('reasonBox'),
        check:   document.getElementById('checkBtn'),
        retry:   document.getElementById('retryBtn'),
    };

    let state = @js($state);
    let attempts = 0;
    let busy = false;

    function show(next) {
        state = next;
        el.pending.style.display = next === 'pending' ? '' : 'none';
        el.paid.style.display    = next === 'paid' ? '' : 'none';
        el.failed.style.display  = next === 'failed' ? '' : 'none';
        el.check.style.display   = next === 'pending' ? '' : 'none';
        el.retry.style.display   = next === 'failed' && el.retry.getAttribute('href') !== '#' ? '' : 'none';
    }

    function apply(data) {
        if (data.state === 'paid' || data.status === 'completed' || data.payment_status === 'paid') {
            show('paid');
            el.head.textContent = 'Payment confirmed';
            el.msg.textContent = type === 'vote'
                ? 'Thank you. Your votes for ' + (data.nominee || nominee || 'your nominee') + ' have been counted.'
                : 'Thank you. Your nomination has been received and will be reviewed.';

            if (data.redirect) {
                setTimeout(function () { window.location.href = data.redirect; }, 2500);
            }
            return true;
        }

        if (data.state === 'failed' || data.status === 'failed' || data.payment_status === 'failed') {
            show('failed');
            el.head.textContent = 'Payment not completed';
            el.msg.textContent = type === 'vote'
                ? 'M-Pesa did not complete this payment, so no votes were added. If money left your account, send us the reference below and we will trace it.'
                : 'The nomination fee was not paid, so the nomination was not submitted. You can start it again below.';

            if (data.retry) {
                el.retry.setAttribute('href', data.retry);
                el.retry.style.display = '';
            }

            if (data.reason) {
                el.reason.innerHTML = '';
                const label = document.createElement('strong');
                label.textContent = 'What the gateway said: ';
                el.reason.appendChild(label);
                el.reason.appendChild(document.createTextNode(data.reason.replace(/^M-Pesa payment failed:\s*/i, '')));
                el.reason.style.display = '';
            }
            return true;
        }

        show('pending');
        return false;
    }

    async function refresh(manual) {
        if (busy) return;
        busy = true;

        if (manual) {
            el.check.disabled = true;
            el.check.textContent = 'Checking...';
        }

        try {
            const res  = await fetch(statusUrl, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();

            if (data.found === false) {
                if (manual) {
                    el.head.textContent = 'Reference not found';
                    el.msg.textContent  = 'We could not find this payment. Check the link or start again.';
                    show('failed');
                }
                return;
            }

            apply(data);
        } catch (e) {
            if (manual) {
                el.msg.textContent = 'We could not reach the server just now. Try "Check now" again in a moment.';
            }
        } finally {
            busy = false;
            if (manual) {
                el.check.disabled = false;
                el.check.textContent = 'Check now';
            }
        }
    }

    el.check.addEventListener('click', function () { refresh(true); });

    function loop() {
        if (state !== 'pending') return;

        attempts++;
        refresh(false);

        if (attempts < 75) {
            setTimeout(loop, 4000);
        } else {
            el.msg.textContent = 'Still waiting for confirmation. Use "Check now" once you have approved the prompt.';
        }
    }

    if (state === 'pending') {
        setTimeout(loop, 3000);
    }
})();
</script>
@endsection
