<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gate · {{ $event->name }}</title>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:       #0f172a;
            --surface:  #1e293b;
            --border:   #334155;
            --text:     #f1f5f9;
            --muted:    #94a3b8;
            --accent:   #f59e0b;
            --success:  #16a34a;
            --danger:   #dc2626;
            --warn:     #ca8a04;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
        }

        /* ── Header ─────────────────────────────────────────── */
        .header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-shrink: 0;
        }
        .header-left { min-width: 0; }
        .event-name {
            font-size: .95rem;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .event-date { font-size: .72rem; color: var(--muted); margin-top: 2px; }
        .assistant-badge {
            font-size: .72rem;
            font-weight: 600;
            background: rgba(245,158,11,.15);
            color: var(--accent);
            border: 1px solid rgba(245,158,11,.3);
            padding: 4px 12px;
            border-radius: 50px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* ── Stats bar ──────────────────────────────────────── */
        .stats {
            display: flex;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }
        .stat {
            flex: 1;
            padding: 10px 8px;
            text-align: center;
            border-right: 1px solid var(--border);
        }
        .stat:last-child { border-right: none; }
        .stat-val { font-size: 1.5rem; font-weight: 800; color: var(--accent); line-height: 1; }
        .stat-lbl { font-size: .65rem; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; margin-top: 3px; }

        /* ── Main scroll area ───────────────────────────────── */
        .main { flex: 1; overflow-y: auto; padding: 12px 14px; display: flex; flex-direction: column; gap: 12px; }

        /* ── Scanner ────────────────────────────────────────── */
        #reader {
            border-radius: 14px;
            overflow: hidden;
            border: 2px solid var(--border);
            background: #000;
        }
        /* Override html5-qrcode default styles */
        #reader video { border-radius: 12px; }
        #reader__scan_region { border-radius: 12px; }

        /* ── Manual input ───────────────────────────────────── */
        .manual-row {
            display: flex;
            gap: 8px;
        }
        .manual-input {
            flex: 1;
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            padding: 12px 14px;
            color: var(--text);
            font-size: .9rem;
            font-family: monospace;
            letter-spacing: 1px;
            text-transform: uppercase;
            outline: none;
            transition: border-color .15s;
        }
        .manual-input:focus { border-color: var(--accent); }
        .manual-input::placeholder { text-transform: none; letter-spacing: 0; color: var(--muted); font-family: system-ui; }
        .manual-btn {
            background: var(--accent);
            color: #000;
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            font-weight: 700;
            font-size: .9rem;
            cursor: pointer;
            transition: opacity .15s;
            white-space: nowrap;
        }
        .manual-btn:active { opacity: .8; }
        .manual-btn:disabled { opacity: .5; cursor: not-allowed; }

        /* ── Result banner ──────────────────────────────────── */
        .result {
            border-radius: 14px;
            padding: 18px 16px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            background: var(--surface);
            border: 1px solid var(--border);
            transition: background .2s, border-color .2s;
            min-height: 90px;
            justify-content: center;
        }
        .result.idle   { background: var(--surface); border-color: var(--border); }
        .result.ok     { background: #052e16; border-color: var(--success); }
        .result.used   { background: #450a0a; border-color: var(--danger); }
        .result.warn   { background: #1c1400; border-color: var(--warn); }
        .result-icon   { font-size: 2.2rem; line-height: 1; }
        .result-title  { font-size: 1rem; font-weight: 700; }
        .result-sub    { font-size: .82rem; color: var(--muted); }
        .result-detail { font-size: .8rem; margin-top: 4px; line-height: 1.6; }
        .result-detail strong { color: var(--text); }

        /* ── Scan log ───────────────────────────────────────── */
        .log-header {
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--muted);
            font-weight: 600;
            padding: 0 2px;
        }
        .log-list { display: flex; flex-direction: column; gap: 6px; }
        .log-item {
            background: var(--surface);
            border-radius: 8px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .log-name  { font-weight: 600; font-size: .85rem; }
        .log-ref   { font-size: .72rem; color: var(--muted); font-family: monospace; }
        .log-time  { font-size: .72rem; color: var(--muted); white-space: nowrap; }
        .log-badge {
            font-size: .68rem;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 50px;
            white-space: nowrap;
        }
        .badge-ok   { background: #14532d; color: #86efac; }
        .badge-dupe { background: #450a0a; color: #fca5a5; }
        .badge-warn { background: #1c1400; color: #fde68a; }

        /* ── Expired / revoked overlay ──────────────────────── */
        .error-screen {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 24px;
            text-align: center;
            gap: 12px;
        }
        .error-screen .icon { font-size: 3rem; }
        .error-screen h2 { font-size: 1.2rem; font-weight: 700; }
        .error-screen p  { font-size: .88rem; color: var(--muted); }
    </style>
</head>
<body>

{{-- ── Header ──────────────────────────────────────────────────────── --}}
<div class="header">
    <div class="header-left">
        <div class="event-name">{{ $event->name }}</div>
        <div class="event-date">{{ $event->start_date->format('D, d M Y · g:i A') }} · {{ $event->venue }}</div>
    </div>
    <div class="assistant-badge">{{ $assistantName }}</div>
</div>

{{-- ── Stats ───────────────────────────────────────────────────────── --}}
<div class="stats">
    <div class="stat">
        <div class="stat-val" id="statIn">{{ $checkedInCount }}</div>
        <div class="stat-lbl">Checked In</div>
    </div>
    <div class="stat">
        <div class="stat-val" id="statLeft">{{ $totalCount - $checkedInCount }}</div>
        <div class="stat-lbl">Remaining</div>
    </div>
    <div class="stat">
        <div class="stat-val">{{ $totalCount }}</div>
        <div class="stat-lbl">Total</div>
    </div>
</div>

{{-- ── Main content ─────────────────────────────────────────────────── --}}
<div class="main">

    {{-- Camera scanner --}}
    <div id="reader"></div>

    {{-- Manual entry --}}
    <div class="manual-row">
        <input class="manual-input" id="manualInput" placeholder="Or type booking ref…" autocomplete="off" spellcheck="false">
        <button class="manual-btn" id="manualBtn" type="button">Go</button>
    </div>

    {{-- Result --}}
    <div class="result idle" id="result">
        <div class="result-icon">📷</div>
        <div class="result-title">Point camera at ticket QR</div>
    </div>

    {{-- Scan log --}}
    <div class="log-header">Recent Scans</div>
    <div class="log-list" id="logList"></div>

</div>

<script>
(function () {
    'use strict';

    // ── Config ────────────────────────────────────────────────────────────
    const SCAN_URL = @json(route('gate.checkin.scan', ['event' => $event->slug]) . '?' . http_build_query(request()->except('_token')));
    const CSRF     = document.querySelector('meta[name=csrf-token]').content;
    const DEBOUNCE = 3000; // ms — ignore same code within this window

    // ── State ─────────────────────────────────────────────────────────────
    let checkedIn  = {{ $checkedInCount }};
    let remaining  = {{ $totalCount - $checkedInCount }};
    let inFlight   = false;
    const recent   = new Map(); // code → timestamp

    // ── DOM ───────────────────────────────────────────────────────────────
    const resultEl  = document.getElementById('result');
    const logList   = document.getElementById('logList');
    const statIn    = document.getElementById('statIn');
    const statLeft  = document.getElementById('statLeft');
    const manualIn  = document.getElementById('manualInput');
    const manualBtn = document.getElementById('manualBtn');

    // ── QR Scanner ────────────────────────────────────────────────────────
    const scanner = new Html5QrcodeScanner('reader', {
        fps: 10,
        qrbox: { width: 240, height: 240 },
        rememberLastUsedCamera: true,
        showTorchButtonIfSupported: true,
    });

    scanner.render(
        (decoded) => handleCode(decoded),
        () => { /* per-frame decode error — ignore */ }
    );

    // ── Manual entry ──────────────────────────────────────────────────────
    manualBtn.addEventListener('click', () => handleCode(manualIn.value));
    manualIn.addEventListener('keydown', e => { if (e.key === 'Enter') handleCode(manualIn.value); });
    manualIn.addEventListener('input', () => {
        const p = manualIn.selectionStart;
        manualIn.value = manualIn.value.toUpperCase();
        manualIn.setSelectionRange(p, p);
    });

    // ── Core handler ──────────────────────────────────────────────────────
    function handleCode(raw) {
        // Extract booking ref from a full ticket URL if the QR encodes one
        // e.g. https://milesmontego.com/ticket/MM-2026-ABCDEFG
        let code = (raw || '').trim().toUpperCase();
        const m  = code.match(/\/TICKET\/([A-Z0-9\-]+)/);
        if (m) code = m[1];

        if (!code) return;

        // Debounce — same code within DEBOUNCE ms is ignored
        const now = Date.now();
        if (recent.has(code) && (now - recent.get(code)) < DEBOUNCE) return;
        recent.set(code, now);

        if (inFlight) return;
        inFlight = true;

        manualBtn.disabled    = true;
        manualBtn.textContent = '…';

        fetch(SCAN_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ booking_ref: code }),
        })
        .then(r => r.json())
        .then(data => render(data, code))
        .catch(() => render({ status: 'error', message: 'Connection error — try again.' }, code))
        .finally(() => {
            inFlight              = false;
            manualBtn.disabled    = false;
            manualBtn.textContent = 'Go';
            manualIn.value        = '';
        });
    }

    // ── Render result ─────────────────────────────────────────────────────
    function render(data, code) {
        const status = data.status ?? (data.success ? 'ok' : 'error');

        const cfg = {
            ok:            { cls: 'ok',   icon: '✅', title: 'Welcome in!',    badge: 'badge-ok' },
            already_used:  { cls: 'used', icon: '🚫', title: 'Already Used',   badge: 'badge-dupe' },
            not_found:     { cls: 'warn', icon: '⚠️', title: 'Not Found',      badge: 'badge-warn' },
            wrong_event:   { cls: 'warn', icon: '⚠️', title: 'Wrong Event',    badge: 'badge-warn' },
            not_confirmed: { cls: 'warn', icon: '⏳', title: 'Not Confirmed',  badge: 'badge-warn' },
            error:         { cls: 'warn', icon: '❌', title: 'Error',          badge: 'badge-warn' },
        };
        const c = cfg[status] ?? cfg.error;

        let detail = '';
        if (status === 'ok') {
            detail = `<div class="result-detail">
                <strong>${esc(data.attendee)}</strong><br>
                ${esc(data.tier)} · Qty ${esc(String(data.quantity))}<br>
                <span style="opacity:.6;font-size:.75rem;">${esc(data.checked_in_at)}</span>
            </div>`;
        } else if (status === 'already_used') {
            detail = `<div class="result-detail" style="color:#fca5a5;">
                <strong>${esc(data.attendee ?? '—')}</strong><br>
                First scanned: ${esc(data.first_checked_in_at ?? '—')}<br>
                By: ${esc(data.first_checked_in_by ?? '—')}
            </div>`;
        } else if (data.message) {
            detail = `<div class="result-detail">${esc(data.message)}</div>`;
        }

        resultEl.className = `result ${c.cls}`;
        resultEl.innerHTML = `
            <div class="result-icon">${c.icon}</div>
            <div class="result-title">${c.title}</div>
            ${detail}
        `;

        // Update live stats
        if (status === 'ok') {
            checkedIn++;
            remaining = Math.max(0, remaining - 1);
            statIn.textContent   = checkedIn;
            statLeft.textContent = remaining;
        }

        // Add to log
        addLog(status, code, data, c.badge);

        // Audio
        playTone(status === 'ok' ? 'ok' : 'bad');

        // Auto-reset after 4 s
        setTimeout(() => {
            resultEl.className = 'result idle';
            resultEl.innerHTML = '<div class="result-icon">📷</div><div class="result-title">Ready for next scan</div>';
        }, 4000);
    }

    // ── Scan log ──────────────────────────────────────────────────────────
    function addLog(status, code, data, badgeCls) {
        const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        const name = data.attendee ?? (status === 'not_found' ? 'Unknown' : data.message ?? '—');
        const label = { ok: 'In', already_used: 'Duplicate', not_found: 'Invalid', wrong_event: 'Wrong event', not_confirmed: 'Unconfirmed', error: 'Error' }[status] ?? '?';

        const item = document.createElement('div');
        item.className = 'log-item';
        item.innerHTML = `
            <div style="min-width:0;flex:1;">
                <div class="log-name">${esc(name)}</div>
                <div class="log-ref">${esc(code)}</div>
            </div>
            <div style="text-align:right;flex-shrink:0;">
                <div><span class="log-badge ${badgeCls}">${label}</span></div>
                <div class="log-time">${time}</div>
            </div>
        `;
        logList.prepend(item);
        // Keep last 30 entries
        while (logList.children.length > 30) logList.removeChild(logList.lastChild);
    }

    // ── Audio ─────────────────────────────────────────────────────────────
    function playTone(type) {
        try {
            const ctx  = new (window.AudioContext || window.webkitAudioContext)();
            const osc  = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.type = 'sine';
            gain.gain.setValueAtTime(0.3, ctx.currentTime);
            if (type === 'ok') {
                osc.frequency.setValueAtTime(880, ctx.currentTime);
                osc.frequency.setValueAtTime(1100, ctx.currentTime + 0.1);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);
                osc.start(); osc.stop(ctx.currentTime + 0.35);
            } else {
                osc.frequency.setValueAtTime(280, ctx.currentTime);
                osc.frequency.setValueAtTime(200, ctx.currentTime + 0.15);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.4);
                osc.start(); osc.stop(ctx.currentTime + 0.4);
            }
        } catch (_) {}
    }

    // ── XSS-safe escaping ─────────────────────────────────────────────────
    function esc(s) {
        if (s == null) return '';
        return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

})();
</script>
</body>
</html>
