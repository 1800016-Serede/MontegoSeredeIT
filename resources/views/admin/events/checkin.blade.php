<?php $page = "admin-events"; $pageTitle = "Gate Check-In"; ?>
@extends('layout.mainlayout')

@section('content')
<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                @include('admin-settings-sidebar')
            </div>
            <div class="col-xl-9 col-lg-8">
                <h4 class="mb-1">🚪 Gate Check-In</h4>
                <p class="text-muted small mb-4">Scan or type a booking reference to validate entry.</p>

                <div class="row g-3">
                    {{-- ── Scan / Input card ─────────────────────────────── --}}
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">

                                {{-- Manual input --}}
                                <label class="form-label fw-semibold small text-uppercase text-muted mb-1">Booking Reference</label>
                                <div class="input-group mb-3">
                                    <input type="text" id="refInput" class="form-control form-control-lg"
                                           placeholder="MM-2026-XXXXXXX" autocomplete="off" spellcheck="false"
                                           style="text-transform:uppercase;letter-spacing:1px;font-family:monospace;font-size:1rem;">
                                    <button class="btn btn-warning fw-bold px-4" id="checkInBtn" type="button">
                                        Check In
                                    </button>
                                </div>

                                {{-- QR / Barcode camera scanner --}}
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <button class="btn btn-outline-secondary btn-sm" id="toggleCameraBtn" type="button">
                                        📷 Use Camera Scanner
                                    </button>
                                    <span class="text-muted small" id="cameraStatus"></span>
                                </div>

                                <div id="cameraContainer" style="display:none;">
                                    <div id="qr-reader" style="width:100%;border-radius:10px;overflow:hidden;"></div>
                                    <button class="btn btn-outline-danger btn-sm mt-2" id="stopCameraBtn" type="button">
                                        ✕ Stop Camera
                                    </button>
                                </div>

                                {{-- Result box --}}
                                <div id="resultBox" style="display:none;border-radius:12px;padding:20px;margin-top:16px;transition:all .2s;"></div>
                            </div>
                        </div>
                    </div>

                    {{-- ── Recent scans log ──────────────────────────────── --}}
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-semibold small text-uppercase text-muted">Recent Scans</span>
                                    <button class="btn btn-outline-secondary btn-sm" id="clearLogBtn" type="button">Clear</button>
                                </div>
                                <div id="scanLog" style="max-height:340px;overflow-y:auto;font-size:.82rem;">
                                    <div class="text-muted text-center py-4" id="logEmpty">No scans yet this session.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ── Stats row ─────────────────────────────────────────── --}}
                <div class="row g-3 mt-1">
                    <div class="col-4">
                        <div class="card text-center py-3">
                            <div class="fw-bold fs-4 text-success" id="statSuccess">0</div>
                            <div class="small text-muted">Checked In</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card text-center py-3">
                            <div class="fw-bold fs-4 text-danger" id="statDuplicate">0</div>
                            <div class="small text-muted">Duplicates</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card text-center py-3">
                            <div class="fw-bold fs-4 text-warning" id="statInvalid">0</div>
                            <div class="small text-muted">Invalid</div>
                        </div>
                    </div>
                </div>

                {{-- ── Gate Links ────────────────────────────────────────── --}}
                <div class="card mt-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-1">🔗 Gate Links</h6>
                        <p class="text-muted small mb-3">
                            Generate a signed link to share with a gate assistant. They open it on their phone — no login needed.
                            Links expire automatically and can be revoked instantly.
                        </p>

                        {{-- Generate form --}}
                        <div class="row g-2 align-items-end mb-4">
                            <div class="col-sm-4">
                                <label class="form-label small fw-semibold">Event</label>
                                <select class="form-select form-select-sm" id="glEvent">
                                    <option value="">— select event —</option>
                                    @foreach($events as $ev)
                                    <option value="{{ $ev->slug }}" data-id="{{ $ev->id }}">{{ $ev->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <label class="form-label small fw-semibold">Assistant Name</label>
                                <input type="text" class="form-control form-control-sm" id="glName" placeholder="e.g. John Kamau" maxlength="60">
                            </div>
                            <div class="col-sm-3">
                                <label class="form-label small fw-semibold">Expires</label>
                                <input type="datetime-local" class="form-control form-control-sm" id="glExpires">
                            </div>
                            <div class="col-sm-2">
                                <button class="btn btn-warning btn-sm w-100 fw-bold" id="glGenerateBtn" type="button">Generate</button>
                            </div>
                        </div>

                        {{-- Generated link output --}}
                        <div id="glOutput" style="display:none;" class="mb-4">
                            <label class="form-label small fw-semibold text-success">✅ Link Generated</label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control font-monospace" id="glUrl" readonly>
                                <button class="btn btn-outline-secondary" id="glCopyBtn" type="button">Copy</button>
                                <button class="btn btn-outline-success" id="glWhatsAppBtn" type="button">WhatsApp</button>
                            </div>
                            <div class="text-muted small mt-1" id="glMeta"></div>
                        </div>

                        {{-- Existing links table --}}
                        <div id="glLinksWrap" style="display:none;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-semibold text-muted text-uppercase">Links for this Event</span>
                                <button class="btn btn-outline-secondary btn-sm" id="glRefreshBtn" type="button">↻ Refresh</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover mb-0" style="font-size:.82rem;">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Assistant</th>
                                            <th>Expires</th>
                                            <th>Created by</th>
                                            <th>Status</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="glLinksBody">
                                        <tr><td colspan="5" class="text-center text-muted py-3">Select an event above to see its links.</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- html5-qrcode library (MIT, loaded from CDN) --}}
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
(function () {
    'use strict';

    const csrf = '{{ csrf_token() }}';

    // =========================================================================
    // Admin check-in scanner
    // =========================================================================

    const btn             = document.getElementById('checkInBtn');
    const input           = document.getElementById('refInput');
    const resultBox       = document.getElementById('resultBox');
    const scanLog         = document.getElementById('scanLog');
    const logEmpty        = document.getElementById('logEmpty');
    const clearLogBtn     = document.getElementById('clearLogBtn');
    const toggleCameraBtn = document.getElementById('toggleCameraBtn');
    const stopCameraBtn   = document.getElementById('stopCameraBtn');
    const cameraContainer = document.getElementById('cameraContainer');
    const cameraStatus    = document.getElementById('cameraStatus');
    const statSuccess     = document.getElementById('statSuccess');
    const statDuplicate   = document.getElementById('statDuplicate');
    const statInvalid     = document.getElementById('statInvalid');

    const endpoint = '{{ route("admin.events.checkin.process") }}';

    let stats      = { success: 0, duplicate: 0, invalid: 0 };
    let inFlight   = false;
    let lastCode   = null;
    let lastCodeTs = 0;
    const DEBOUNCE = 3000;
    let html5QrCode = null;

    function doCheckIn(rawCode) {
        const ref = rawCode.trim().toUpperCase();
        if (!ref) return;
        const now = Date.now();
        if (ref === lastCode && (now - lastCodeTs) < DEBOUNCE) return;
        lastCode = ref; lastCodeTs = now;
        if (inFlight) return;
        inFlight = true;
        btn.disabled = true; btn.textContent = 'Checking…';
        resultBox.style.display = 'none';

        fetch(endpoint, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ booking_ref: ref }),
        })
        .then(r => r.json())
        .then(data => showResult(data, ref))
        .catch(() => showResult({ success: false, status: 'error', message: 'Network error. Please try again.' }, ref))
        .finally(() => {
            inFlight = false; btn.disabled = false; btn.textContent = 'Check In'; input.focus();
        });
    }

    function showResult(data, ref) {
        resultBox.style.display = 'block';
        const status = data.status ?? (data.success ? 'ok' : 'error');
        const themes = {
            ok:            { bg:'rgba(25,135,84,.12)',   border:'rgba(25,135,84,.35)',  color:'#0a3622', icon:'✅', label:'Check-In Successful' },
            already_used:  { bg:'rgba(220,53,69,.12)',   border:'rgba(220,53,69,.35)',  color:'#58151c', icon:'🚫', label:'Already Used' },
            not_found:     { bg:'rgba(255,193,7,.15)',   border:'rgba(255,193,7,.4)',   color:'#664d03', icon:'⚠️', label:'Not Found' },
            not_confirmed: { bg:'rgba(255,193,7,.15)',   border:'rgba(255,193,7,.4)',   color:'#664d03', icon:'⏳', label:'Not Confirmed' },
            error:         { bg:'rgba(108,117,125,.12)', border:'rgba(108,117,125,.3)', color:'#343a40', icon:'❌', label:'Error' },
        };
        const t = themes[status] ?? themes.error;
        let extra = '';
        if (status === 'ok') {
            extra = `<div style="margin-top:10px;font-size:.88rem;line-height:1.7;">
                <div><strong>Attendee:</strong> ${esc(data.attendee)}</div>
                <div><strong>Event:</strong> ${esc(data.event)}</div>
                <div><strong>Tier:</strong> ${esc(data.tier)} &nbsp;·&nbsp; Qty: ${esc(String(data.quantity))}</div>
                <div style="opacity:.65;font-size:.8rem;margin-top:4px;">Checked in at ${esc(data.checked_in_at)}</div>
            </div>`;
        } else if (status === 'already_used') {
            extra = `<div style="margin-top:10px;font-size:.88rem;line-height:1.7;">
                <div><strong>Attendee:</strong> ${esc(data.attendee ?? '—')}</div>
                <div><strong>Event:</strong> ${esc(data.event ?? '—')}</div>
                <div style="color:#dc3545;font-weight:600;margin-top:6px;">First scanned: ${esc(data.first_checked_in_at ?? '—')}</div>
                <div style="color:#dc3545;">By: ${esc(data.first_checked_in_by ?? '—')}</div>
            </div>`;
        }
        resultBox.style.cssText = `display:block;background:${t.bg};border:1px solid ${t.border};border-radius:12px;padding:18px 20px;color:${t.color};margin-top:16px;`;
        resultBox.innerHTML = `
            <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-size:1.8rem;line-height:1;">${t.icon}</span>
                <span style="font-weight:700;font-size:1rem;">${t.label}</span>
            </div>
            <div style="font-size:.85rem;margin-top:4px;opacity:.8;">${esc(data.message ?? '')}</div>
            ${extra}`;

        if (status === 'ok')                { stats.success++;   statSuccess.textContent   = stats.success; }
        else if (status === 'already_used') { stats.duplicate++; statDuplicate.textContent = stats.duplicate; }
        else                                { stats.invalid++;   statInvalid.textContent   = stats.invalid; }

        addLogEntry(status, ref, data);
        const delay = status === 'ok' ? 5000 : 7000;
        setTimeout(() => { resultBox.style.display = 'none'; if (status === 'ok') input.value = ''; }, delay);
        playTone(status === 'ok' ? 'success' : 'fail');
    }

    function addLogEntry(status, ref, data) {
        logEmpty.style.display = 'none';
        const colors = { ok:'#198754', already_used:'#dc3545', not_found:'#856404', not_confirmed:'#856404', error:'#6c757d' };
        const icons  = { ok:'✅', already_used:'🚫', not_found:'⚠️', not_confirmed:'⏳', error:'❌' };
        const row = document.createElement('div');
        row.style.cssText = 'display:flex;align-items:flex-start;gap:8px;padding:6px 0;border-bottom:1px solid rgba(0,0,0,.06);';
        const time = new Date().toLocaleTimeString([], { hour:'2-digit', minute:'2-digit', second:'2-digit' });
        row.innerHTML = `
            <span style="font-size:1rem;line-height:1.4;">${icons[status] ?? '❓'}</span>
            <div style="flex:1;min-width:0;">
                <div style="font-family:monospace;font-weight:600;color:${colors[status] ?? '#333'};word-break:break-all;">${esc(ref)}</div>
                <div style="color:#6c757d;">${esc(data.attendee ?? data.message ?? '')} <span style="float:right;opacity:.6;">${time}</span></div>
            </div>`;
        scanLog.insertBefore(row, scanLog.firstChild);
    }

    clearLogBtn.addEventListener('click', () => {
        [...scanLog.children].forEach(c => { if (c !== logEmpty) c.remove(); });
        logEmpty.style.display = '';
        stats = { success: 0, duplicate: 0, invalid: 0 };
        statSuccess.textContent = statDuplicate.textContent = statInvalid.textContent = '0';
    });

    function playTone(type) {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator(); const gain = ctx.createGain();
            osc.connect(gain); gain.connect(ctx.destination);
            if (type === 'success') {
                osc.frequency.setValueAtTime(880, ctx.currentTime); osc.frequency.setValueAtTime(1100, ctx.currentTime + 0.1);
                gain.gain.setValueAtTime(0.3, ctx.currentTime); gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);
                osc.start(ctx.currentTime); osc.stop(ctx.currentTime + 0.35);
            } else {
                osc.frequency.setValueAtTime(300, ctx.currentTime); osc.frequency.setValueAtTime(200, ctx.currentTime + 0.15);
                gain.gain.setValueAtTime(0.3, ctx.currentTime); gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.4);
                osc.start(ctx.currentTime); osc.stop(ctx.currentTime + 0.4);
            }
        } catch (_) {}
    }

    toggleCameraBtn.addEventListener('click', () => {
        cameraContainer.style.display = 'block'; toggleCameraBtn.style.display = 'none';
        cameraStatus.textContent = 'Starting camera…';
        html5QrCode = new Html5Qrcode('qr-reader');
        html5QrCode.start({ facingMode: 'environment' }, { fps: 10, qrbox: { width: 250, height: 250 } },
            (decoded) => {
                let ref = decoded.trim();
                const m = ref.match(/\/ticket\/([A-Z0-9\-]+)/i);
                if (m) ref = m[1].toUpperCase();
                cameraStatus.textContent = 'Scanned: ' + ref;
                input.value = ref; doCheckIn(ref);
            }, () => {}
        ).then(() => { cameraStatus.textContent = '📷 Camera active'; })
        .catch(err => { cameraStatus.textContent = 'Camera error: ' + err; cameraContainer.style.display = 'none'; toggleCameraBtn.style.display = ''; });
    });

    stopCameraBtn.addEventListener('click', () => {
        if (html5QrCode) {
            html5QrCode.stop().catch(() => {}).finally(() => {
                html5QrCode = null; cameraContainer.style.display = 'none';
                toggleCameraBtn.style.display = ''; cameraStatus.textContent = '';
            });
        }
    });

    btn.addEventListener('click', () => doCheckIn(input.value));
    input.addEventListener('keydown', e => { if (e.key === 'Enter') doCheckIn(input.value); });
    input.addEventListener('input', () => { const p = input.selectionStart; input.value = input.value.toUpperCase(); input.setSelectionRange(p, p); });
    input.focus();

    // =========================================================================
    // Gate Links management
    // =========================================================================

    const glEvent       = document.getElementById('glEvent');
    const glName        = document.getElementById('glName');
    const glExpires     = document.getElementById('glExpires');
    const glGenerateBtn = document.getElementById('glGenerateBtn');
    const glOutput      = document.getElementById('glOutput');
    const glUrl         = document.getElementById('glUrl');
    const glCopyBtn     = document.getElementById('glCopyBtn');
    const glWhatsAppBtn = document.getElementById('glWhatsAppBtn');
    const glMeta        = document.getElementById('glMeta');
    const glLinksWrap   = document.getElementById('glLinksWrap');
    const glLinksBody   = document.getElementById('glLinksBody');
    const glRefreshBtn  = document.getElementById('glRefreshBtn');

    // Default expiry to end of today
    const eod = new Date(); eod.setHours(23, 59, 0, 0);
    glExpires.value = eod.toISOString().slice(0, 16);

    glEvent.addEventListener('change', () => {
        glOutput.style.display = 'none';
        if (glEvent.value) { glLinksWrap.style.display = 'block'; loadLinks(); }
        else               { glLinksWrap.style.display = 'none'; }
    });

    glRefreshBtn.addEventListener('click', loadLinks);

    function loadLinks() {
        const slug = glEvent.value;
        if (!slug) return;
        glLinksBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Loading…</td></tr>';
        fetch(`/admin/events/${slug}/gate-links`, { headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(data => {
            if (!data.links || !data.links.length) {
                glLinksBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">No links yet for this event.</td></tr>';
                return;
            }
            glLinksBody.innerHTML = data.links.map(l => {
                const badge = l.is_revoked
                    ? '<span class="badge bg-danger">Revoked</span>'
                    : l.is_expired ? '<span class="badge bg-secondary">Expired</span>'
                    : '<span class="badge bg-success">Active</span>';
                const action = l.is_active
                    ? `<button class="btn btn-outline-danger btn-sm" onclick="revokeLink(${l.id}, this)">Revoke</button>`
                    : '—';
                return `<tr>
                    <td class="fw-semibold">${esc(l.name)}</td>
                    <td>${esc(l.expires_at)}</td>
                    <td>${esc(l.created_by)}</td>
                    <td>${badge}</td>
                    <td>${action}</td>
                </tr>`;
            }).join('');
        })
        .catch(() => { glLinksBody.innerHTML = '<tr><td colspan="5" class="text-center text-danger py-3">Failed to load links.</td></tr>'; });
    }

    glGenerateBtn.addEventListener('click', () => {
        const slug = glEvent.value;
        if (!slug)              { alert('Please select an event first.'); return; }
        if (!glName.value.trim()) { alert("Please enter the assistant's name."); return; }
        if (!glExpires.value)   { alert('Please set an expiry date/time.'); return; }

        glGenerateBtn.disabled = true; glGenerateBtn.textContent = 'Generating…';

        fetch(`/admin/events/${slug}/gate-links`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ name: glName.value.trim(), expires_at: glExpires.value }),
        })
        .then(r => r.json())
        .then(data => {
            if (!data.success) throw new Error(data.message ?? 'Failed');
            glUrl.value = data.url;
            glMeta.textContent = `For: ${data.gate_link.name} · Expires: ${data.gate_link.expires_at}`;
            glOutput.style.display = 'block';
            glLinksWrap.style.display = 'block';
            loadLinks();
            glName.value = '';
        })
        .catch(err => alert('Error: ' + err.message))
        .finally(() => { glGenerateBtn.disabled = false; glGenerateBtn.textContent = 'Generate'; });
    });

    glCopyBtn.addEventListener('click', () => {
        navigator.clipboard.writeText(glUrl.value).then(() => {
            glCopyBtn.textContent = 'Copied!';
            setTimeout(() => glCopyBtn.textContent = 'Copy', 2000);
        });
    });

    glWhatsAppBtn.addEventListener('click', () => {
        const text = encodeURIComponent("Here's your gate check-in link. Open it on your phone to start scanning tickets:\n" + glUrl.value);
        window.open('https://wa.me/?text=' + text, '_blank');
    });

    window.revokeLink = function (id, btn) {
        if (!confirm('Revoke this gate link? The assistant will immediately lose access.')) return;
        btn.disabled = true; btn.textContent = 'Revoking…';
        fetch(`/admin/gate-links/${id}/revoke`, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        })
        .then(r => r.json())
        .then(data => { if (data.success) loadLinks(); else { btn.disabled = false; btn.textContent = 'Revoke'; } })
        .catch(() => { btn.disabled = false; btn.textContent = 'Revoke'; });
    };

    // ── XSS-safe escaping ─────────────────────────────────────────────────
    function esc(str) {
        if (str == null) return '';
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

})();
</script>
@endsection
