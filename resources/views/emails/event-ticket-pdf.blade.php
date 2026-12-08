<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: DejaVu Sans, Arial, sans-serif;
    background: #f4f4f4;
    color: #1A1A1A;
    font-size: 11px;
    padding: 24px;
}

/* ── Outer ticket shell ─────────────────────────── */
.ticket {
    width: 100%;
    border: 2px solid #C9A84C;
    border-radius: 14px;
    overflow: hidden;
    background: #fff;
    /* DomPDF table trick for side-by-side columns */
    display: table;
    table-layout: fixed;
}

/* ── Left stub (dark, ~30% width) ──────────────── */
.stub {
    display: table-cell;
    width: 28%;
    background: #0A0A0A;
    padding: 24px 20px;
    vertical-align: top;
    border-right: 2px dashed #C9A84C;
    position: relative;
}

/* Notch circles on the dashed tear line */
.notch-top, .notch-bottom {
    position: absolute;
    right: -10px;
    width: 18px;
    height: 18px;
    background: #f4f4f4;
    border-radius: 50%;
    border: 2px solid #C9A84C;
}
.notch-top    { top: -2px; }
.notch-bottom { bottom: -2px; }

.stub-logo img  { max-height: 32px; max-width: 120px; }
.stub-logo-text { color: #C9A84C; font-size: 16px; font-weight: bold; letter-spacing: 1px; }
.stub-logo-sub  { color: #7A7468; font-size: 8px; letter-spacing: .5px; margin-top: 2px; }

.stub-event {
    margin-top: 18px;
    color: #F5F0E8;
    font-size: 13px;
    font-weight: bold;
    line-height: 1.35;
}
.stub-meta {
    margin-top: 10px;
    color: #7A7468;
    font-size: 9px;
    line-height: 1.7;
}
.stub-meta .gold { color: #C9A84C; }

.stub-ref {
    margin-top: 18px;
    background: rgba(201,168,76,.1);
    border: 1px solid rgba(201,168,76,.3);
    border-radius: 6px;
    padding: 8px 10px;
    text-align: center;
}
.stub-ref .ref-lbl  { font-size: 8px; color: #7A7468; text-transform: uppercase; letter-spacing: 1px; }
.stub-ref .ref-code { font-size: 13px; font-weight: bold; color: #C9A84C; letter-spacing: 2px; font-family: monospace; margin-top: 3px; }

/* ── Main body (white, ~72% width) ─────────────── */
.body {
    display: table-cell;
    width: 72%;
    vertical-align: top;
    background: #fff;
}

/* Top bar inside body */
.body-header {
    background: #1a1a2e;
    padding: 14px 24px;
    display: table;
    width: 100%;
}
.body-header-left  { display: table-cell; vertical-align: middle; }
.body-header-right { display: table-cell; vertical-align: middle; text-align: right; }
.body-header .tier-badge {
    background: rgba(201,168,76,.15);
    border: 1px solid rgba(201,168,76,.3);
    color: #C9A84C;
    font-size: 9px;
    font-weight: bold;
    padding: 3px 10px;
    border-radius: 50px;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.body-header .status-badge {
    background: rgba(10,179,156,.15);
    border: 1px solid rgba(10,179,156,.3);
    color: #0ab39c;
    font-size: 9px;
    font-weight: bold;
    padding: 3px 10px;
    border-radius: 50px;
    text-transform: uppercase;
    letter-spacing: .5px;
    margin-left: 6px;
}

/* Details grid — 3 columns */
.body-content {
    padding: 18px 24px 14px;
    display: table;
    width: 100%;
}

.details-cols {
    display: table;
    width: 100%;
    margin-bottom: 14px;
}
.col-third {
    display: table-cell;
    width: 33.33%;
    vertical-align: top;
    padding-right: 16px;
}
.col-third:last-child { padding-right: 0; }

.field-lbl {
    font-size: 8px;
    color: #7A7468;
    text-transform: uppercase;
    letter-spacing: .6px;
    margin-bottom: 3px;
}
.field-val {
    font-size: 11px;
    font-weight: bold;
    color: #1A1A1A;
    line-height: 1.3;
}
.field-val.gold { color: #C9A84C; }
.field-val.mono { font-family: monospace; font-size: 9px; word-break: break-all; }

.divider-h { border: none; border-top: 1px dashed rgba(201,168,76,.3); margin: 12px 0; }

/* Bottom row: attendee + QR side by side */
.bottom-row { display: table; width: 100%; }
.bottom-left  { display: table-cell; vertical-align: middle; width: 70%; padding-right: 16px; }
.bottom-right { display: table-cell; vertical-align: middle; width: 30%; text-align: center; }

.bottom-right img.qr { width: 100px; height: 100px; }
.bottom-right .qr-lbl { font-size: 7px; color: #7A7468; margin-top: 4px; }
.bottom-right .qr-url { font-size: 6px; color: #C9A84C; font-family: monospace; margin-top: 2px; word-break: break-all; }

/* Footer bar */
.body-footer {
    background: #0A0A0A;
    padding: 8px 24px;
    display: table;
    width: 100%;
}
.body-footer-left  { display: table-cell; vertical-align: middle; color: #7A7468; font-size: 8px; }
.body-footer-right { display: table-cell; vertical-align: middle; text-align: right; color: #7A7468; font-size: 8px; }
.body-footer span  { color: #C9A84C; }

/* Watermark */
.watermark {
    position: fixed;
    bottom: 30px;
    right: 60px;
    font-size: 80px;
    color: rgba(201,168,76,.04);
    font-weight: bold;
    transform: rotate(-25deg);
    pointer-events: none;
}
</style>
</head>
<body>

@php
    /* ── Logo (base64 for DomPDF) ── */
    $logoBase64 = null;
    $logoMime   = 'image/svg+xml';
    try {
        $logoPath = \App\Models\Setting::getValue('system_logo_light');
        if ($logoPath) {
            $fp = public_path('storage/' . $logoPath);
            if (!file_exists($fp)) $fp = public_path($logoPath);
            if (file_exists($fp)) {
                $logoBase64 = base64_encode(file_get_contents($fp));
                $ext = strtolower(pathinfo($fp, PATHINFO_EXTENSION));
                $logoMime = match($ext) {
                    'png'  => 'image/png',
                    'jpg','jpeg' => 'image/jpeg',
                    default => 'image/svg+xml',
                };
            }
        }
        if (!$logoBase64) {
            $fb = public_path('build/img/logo.svg');
            if (file_exists($fb)) { $logoBase64 = base64_encode(file_get_contents($fb)); $logoMime = 'image/svg+xml'; }
        }
    } catch (\Throwable $e) {}

    /* ── QR Code ── */
    // $qrPngBase64 and $ticketUrl are passed in from EventTicketService::generatePdfTicket()
@endphp

<div class="ticket">

    {{-- ── LEFT STUB ── --}}
    <div class="stub">
        <div class="notch-top"></div>
        <div class="notch-bottom"></div>

        <div class="stub-logo">
            @if($logoBase64)
                <img src="data:{{ $logoMime }};base64,{{ $logoBase64 }}" alt="Logo">
            @else
                <div class="stub-logo-text">MilesMontego</div>
            @endif
            <div class="stub-logo-sub">Event Ticket</div>
        </div>

        <div class="stub-event">{{ $event->name }}</div>

        <div class="stub-meta">
            <span class="gold">Date:</span> {{ $event->start_date->format('D, d M Y') }}<br>
            <span class="gold">Time:</span> {{ $event->start_date->format('g:i A') }}<br>
            <span class="gold">Venue:</span> {{ $event->venue }}@if($event->city), {{ $event->city }}@endif
        </div>

        <div class="stub-ref">
            <div class="ref-lbl">Booking Ref</div>
            <div class="ref-code">{{ $booking->booking_ref }}</div>
        </div>
    </div>

    {{-- ── MAIN BODY ── --}}
    <div class="body">

        {{-- Top bar --}}
        <div class="body-header">
            <div class="body-header-left">
                <span class="tier-badge">{{ $tier->name }}</span>
                <span class="status-badge">CONFIRMED</span>
            </div>
            <div class="body-header-right" style="color:#7A7468;font-size:9px;">
                {{ $booking->quantity }} × ticket{{ $booking->quantity > 1 ? 's' : '' }}
                &nbsp;·&nbsp;
                {{ strtoupper($booking->payment_method ?? '') }}
            </div>
        </div>

        {{-- Details --}}
        <div class="body-content">

            {{-- Row 1: Event details --}}
            <div class="details-cols">
                <div class="col-third">
                    <div class="field-lbl">Event</div>
                    <div class="field-val">{{ $event->name }}</div>
                </div>
                <div class="col-third">
                    <div class="field-lbl">Date &amp; Time</div>
                    <div class="field-val">{{ $event->start_date->format('D, d M Y') }}</div>
                    <div class="field-val" style="font-size:10px;color:#7A7468;">{{ $event->start_date->format('g:i A') }}</div>
                </div>
                <div class="col-third">
                    <div class="field-lbl">Venue</div>
                    <div class="field-val">{{ $event->venue }}@if($event->city)<br><span style="font-size:10px;color:#7A7468;">{{ $event->city }}</span>@endif</div>
                </div>
            </div>

            <hr class="divider-h">

            {{-- Row 2: Attendee + payment + QR --}}
            <div class="bottom-row">
                <div class="bottom-left">
                    <div class="details-cols" style="margin-bottom:0;">
                        <div class="col-third">
                            <div class="field-lbl">Attendee</div>
                            <div class="field-val">{{ $booking->full_name }}</div>
                            <div style="margin-top:8px;">
                                <div class="field-lbl">Email</div>
                                <div class="field-val" style="font-size:9px;">{{ $booking->email }}</div>
                            </div>
                        </div>
                        <div class="col-third">
                            <div class="field-lbl">Phone</div>
                            <div class="field-val">{{ $booking->phone }}</div>
                            <div style="margin-top:8px;">
                                <div class="field-lbl">Total Paid</div>
                                <div class="field-val gold">{{ $booking->currency }} {{ number_format($booking->total_amount) }}</div>
                            </div>
                        </div>
                        <div class="col-third">
                            <div class="field-lbl">Payment Ref</div>
                            <div class="field-val mono">{{ $booking->payment_reference ?? '—' }}</div>
                            <div style="margin-top:8px;">
                                <div class="field-lbl">Issued</div>
                                <div class="field-val" style="font-size:9px;">{{ $booking->created_at->format('d M Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- QR Code --}}
                <div class="bottom-right">
                    @if($qrPngBase64)
                        <img class="qr" src="data:image/png;base64,{{ $qrPngBase64 }}" alt="QR Code" style="width:100px;height:100px;">
                    @endif
                    <div class="qr-lbl">Scan to view &amp; download</div>
                    <div class="qr-url">{{ $ticketUrl }}</div>
                </div>
            </div>

        </div>

        {{-- Footer bar --}}
        <div class="body-footer">
            <div class="body-footer-left">Valid for one-time entry only · Non-transferable without authorisation</div>
            <div class="body-footer-right">© {{ date('Y') }} <span>MilesMontego</span></div>
        </div>

    </div>{{-- end .body --}}

</div>{{-- end .ticket --}}

<div class="watermark">MM</div>

</body>
</html>
