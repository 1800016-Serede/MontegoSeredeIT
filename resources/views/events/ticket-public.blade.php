<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ticket · {{ $booking->booking_ref }}</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600&display=swap');
*{box-sizing:border-box;margin:0;padding:0;}
body{background:#0A0A0A;font-family:'DM Sans',sans-serif;color:#F5F0E8;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:flex-start;padding:32px 16px 64px;}
.logo{font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;letter-spacing:1px;margin-bottom:28px;color:#F5F0E8;}
.logo span{color:#C9A84C;}
.ticket{width:100%;max-width:480px;border:2px solid rgba(201,168,76,.35);border-radius:18px;overflow:hidden;background:#111;}
.t-header{background:linear-gradient(135deg,#0A0A0A,#1a1a2e);padding:22px 26px;border-bottom:1px solid rgba(201,168,76,.2);}
.t-header .event-name{font-family:'Syne',sans-serif;font-size:1.15rem;font-weight:800;color:#F5F0E8;line-height:1.3;margin-bottom:6px;}
.t-header .event-meta{font-size:.8rem;color:rgba(245,240,232,.55);line-height:1.7;}
.t-header .event-meta span{color:#C9A84C;margin-right:4px;}
.t-body{padding:22px 26px;}
.ref-box{background:rgba(201,168,76,.08);border:1px solid rgba(201,168,76,.25);border-radius:10px;padding:12px 16px;text-align:center;margin-bottom:20px;}
.ref-box .ref-label{font-size:.68rem;color:#7A7468;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;}
.ref-box .ref-code{font-family:monospace;font-size:1.2rem;font-weight:700;color:#C9A84C;letter-spacing:2px;}
.badge-confirmed{display:inline-block;background:rgba(10,179,156,.15);border:1px solid rgba(10,179,156,.3);color:#0ab39c;font-size:.72rem;font-weight:700;padding:3px 12px;border-radius:50px;text-transform:uppercase;letter-spacing:.5px;margin-bottom:16px;}
.detail-grid{width:100%;border-collapse:collapse;margin-bottom:18px;}
.detail-grid tr td{padding:8px 0;border-bottom:1px solid rgba(255,255,255,.05);font-size:.86rem;vertical-align:top;}
.detail-grid tr:last-child td{border-bottom:none;}
.detail-grid .lbl{color:#7A7468;width:38%;font-weight:500;}
.detail-grid .val{color:#F5F0E8;font-weight:600;}
.divider{border:none;border-top:1px dashed rgba(201,168,76,.25);margin:18px 0;}
.btn-download{display:block;width:100%;background:#C9A84C;color:#000;text-decoration:none;border-radius:10px;padding:14px;font-weight:700;font-size:.95rem;text-align:center;margin-top:20px;transition:background .2s;}
.btn-download:hover{background:#E8C96A;}
.t-footer{background:#0A0A0A;padding:14px 26px;text-align:center;font-size:.72rem;color:#7A7468;border-top:1px solid rgba(255,255,255,.05);}
.used-banner{background:rgba(220,53,69,.12);border:1px solid rgba(220,53,69,.3);border-radius:8px;padding:10px 14px;text-align:center;color:#dc3545;font-size:.82rem;font-weight:600;margin-bottom:16px;}
</style>
</head>
<body>

<div class="logo">Miles<span>Montego</span></div>

<div class="ticket">
    <div class="t-header">
        <div class="event-name">{{ $booking->event->name }}</div>
        <div class="event-meta">
            <span>📅</span>{{ $booking->event->start_date->format('D, d M Y · g:i A') }}<br>
            <span>📍</span>{{ $booking->event->venue }}@if($booking->event->city), {{ $booking->event->city }}@endif
            @if($booking->event->organiser)
            <br><span>👤</span>{{ $booking->event->organiser }}
            @endif
        </div>
    </div>

    <div class="t-body">
        <div style="text-align:center;margin-bottom:4px;">
            <span class="badge-confirmed">✓ Confirmed</span>
        </div>

        @if($booking->ticket_used)
        <div class="used-banner">⚠ This ticket has already been used for entry</div>
        @endif

        <div class="ref-box">
            <div class="ref-label">Booking Reference</div>
            <div class="ref-code">{{ $booking->booking_ref }}</div>
        </div>

        <table class="detail-grid">
            <tr><td class="lbl">Attendee</td><td class="val">{{ $booking->full_name }}</td></tr>
            <tr><td class="lbl">Email</td><td class="val">{{ $booking->email }}</td></tr>
            <tr><td class="lbl">Phone</td><td class="val">{{ $booking->phone }}</td></tr>
        </table>

        <hr class="divider">

        <table class="detail-grid">
            <tr><td class="lbl">Ticket Tier</td><td class="val">{{ $booking->ticketTier->name }}</td></tr>
            <tr><td class="lbl">Quantity</td><td class="val">{{ $booking->quantity }} ticket{{ $booking->quantity > 1 ? 's' : '' }}</td></tr>
            <tr><td class="lbl">Total Paid</td><td class="val" style="color:#C9A84C;">{{ $booking->currency }} {{ number_format($booking->total_amount) }}</td></tr>
            <tr><td class="lbl">Payment</td><td class="val">{{ strtoupper($booking->payment_method ?? '—') }}</td></tr>
            <tr><td class="lbl">Payment Ref</td><td class="val" style="font-family:monospace;font-size:.78rem;word-break:break-all;">{{ $booking->payment_reference ?? '—' }}</td></tr>
            <tr><td class="lbl">Booked</td><td class="val">{{ $booking->created_at->format('d M Y, g:i A') }}</td></tr>
        </table>

        <a href="{{ route('events.ticket.public.download', $booking->booking_ref) }}" class="btn-download">
            ⬇ Download PDF Ticket
        </a>
    </div>

    <div class="t-footer">
        Valid for one-time entry only &nbsp;·&nbsp; Non-transferable without authorisation
    </div>
</div>

</body>
</html>
