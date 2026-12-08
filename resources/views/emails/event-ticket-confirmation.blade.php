<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Ticket — {{ $event->name }}</title>
<style>
  body { margin:0; padding:0; background:#0A0A0A; font-family:'DM Sans',Arial,sans-serif; color:#F5F0E8; }
  .wrapper { max-width:600px; margin:0 auto; background:#111; border:1px solid rgba(201,168,76,.2); border-radius:16px; overflow:hidden; }
  .header { background:linear-gradient(135deg,#0A0A0A,#1A1A1A); padding:28px 40px; border-bottom:1px solid rgba(201,168,76,.2); }
  .logo-text { font-size:1.4rem; font-weight:800; letter-spacing:1px; color:#F5F0E8; }
  .logo-text span { color:#C9A84C; }
  .hero { background:#1A1A1A; padding:32px 40px; text-align:center; }
  .hero h1 { font-size:1.6rem; font-weight:800; color:#F5F0E8; margin:0 0 8px; }
  .hero p  { color:#7A7468; font-size:.9rem; margin:0; }
  .ref-box { background:rgba(201,168,76,.08); border:1px solid rgba(201,168,76,.25); border-radius:10px; padding:16px; text-align:center; margin:24px 40px; font-family:monospace; font-size:1.3rem; color:#C9A84C; letter-spacing:2px; }
  .details { padding:0 40px 32px; }
  .detail-row { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid rgba(255,255,255,.05); font-size:.88rem; }
  .detail-row .lbl { color:#7A7468; }
  .detail-row .val { color:#F5F0E8; font-weight:600; text-align:right; }
  .cta { text-align:center; padding:0 40px 32px; }
  .btn { display:inline-block; background:#C9A84C; color:#000; text-decoration:none; border-radius:10px; padding:14px 32px; font-weight:700; font-size:.95rem; }
  .footer { background:#0A0A0A; padding:24px 40px; text-align:center; font-size:.78rem; color:#7A7468; border-top:1px solid rgba(255,255,255,.05); }
</style>
</head>
<body>
<div class="wrapper">
  <div class="header">
    @php
      $emailLogoUrl = null;
      try {
          $lp = \App\Models\Setting::getValue('system_logo_light');
          if ($lp) {
              $emailLogoUrl = str_starts_with($lp, 'http') ? $lp : asset('storage/' . $lp);
          }
      } catch (\Throwable $e) {}
    @endphp
    @if($emailLogoUrl)
      <img src="{{ $emailLogoUrl }}" alt="{{ config('app.name') }}" style="max-height:40px;max-width:160px;">
    @else
      <div class="logo-text">Miles<span>Montego</span></div>
    @endif
  </div>

  <div class="hero">
    <div style="font-size:2.5rem;margin-bottom:12px;">🎟️</div>
    <h1>You're In!</h1>
    <p>Your booking for <strong style="color:#C9A84C">{{ $event->name }}</strong> is confirmed.</p>
  </div>

  <div class="ref-box">{{ $booking->booking_ref }}</div>

  <div class="details">
    <div class="detail-row"><span class="lbl">Event</span><span class="val">{{ $event->name }}</span></div>
    <div class="detail-row"><span class="lbl">Date & Time</span><span class="val">{{ $event->start_date->format('D, d M Y · g:i A') }}</span></div>
    <div class="detail-row"><span class="lbl">Venue</span><span class="val">{{ $event->venue }}@if($event->city), {{ $event->city }}@endif</span></div>
    <div class="detail-row"><span class="lbl">Ticket Tier</span><span class="val">{{ $tier->name }}</span></div>
    <div class="detail-row"><span class="lbl">Quantity</span><span class="val">{{ $booking->quantity }}</span></div>
    <div class="detail-row"><span class="lbl">Attendee</span><span class="val">{{ $booking->full_name }}</span></div>
    <div class="detail-row"><span class="lbl">Total Paid</span><span class="val" style="color:#C9A84C">{{ $booking->currency }} {{ number_format($booking->total_amount) }}</span></div>
    <div class="detail-row"><span class="lbl">Payment</span><span class="val">{{ strtoupper($booking->payment_method) }}</span></div>
  </div>

  <div class="cta">
    <a href="{{ url('/ticket/' . $booking->booking_ref) }}" class="btn">View &amp; Download Ticket →</a>
    <p style="font-size:.78rem;color:#7A7468;margin-top:12px;">Your PDF ticket is also attached to this email.</p>
  </div>

  <div class="footer">
    <p>© {{ date('Y') }} {{ config('app.name', 'Miles Montego') }}. All rights reserved.</p>
    <p>Questions? <a href="mailto:{{ config('mail.from.address') }}" style="color:#C9A84C">{{ config('mail.from.address') }}</a></p>
  </div>
</div>
</body>
</html>
