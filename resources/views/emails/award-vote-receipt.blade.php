<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your votes are counted</title>
</head>
<body style="margin:0;padding:0;background:#f4f5f8;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#14161c;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f5f8;padding:28px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e9ebf0;">

                <tr>
                    <td style="background:#10131a;padding:26px 28px;">
                        <div style="font-size:11px;letter-spacing:1.4px;text-transform:uppercase;color:rgba(255,255,255,.55);margin-bottom:8px;">
                            Miles Montego &middot; Awards
                        </div>
                        <div style="font-size:22px;font-weight:800;color:#ffffff;line-height:1.25;">
                            Your votes are counted
                        </div>
                        <div style="font-size:13px;color:rgba(255,255,255,.7);margin-top:6px;">
                            {{ $event?->name ?? 'Miles Montego Awards' }}
                        </div>
                    </td>
                </tr>

                <tr>
                    <td style="padding:26px 28px 8px;">
                        <p style="margin:0 0 6px;font-size:15px;line-height:1.6;">
                            Hi {{ $vote->voter_name ?: 'there' }},
                        </p>
                        <p style="margin:0 0 20px;font-size:14px;line-height:1.65;color:#5b6270;">
                            Your payment came through and your
                            <strong style="color:#14161c;">{{ $vote->votes }} {{ \Illuminate\Support\Str::plural('vote', (int) $vote->votes) }}</strong>
                            for <strong style="color:#14161c;">{{ $nominee?->name ?? 'your nominee' }}</strong>
                            in <strong style="color:#14161c;">{{ $category?->name ?? 'the awards' }}</strong>
                            {{ (int) $vote->votes === 1 ? 'is' : 'are' }} on the leaderboard now.
                        </p>

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                               style="border:1px solid #e9ebf0;border-radius:12px;overflow:hidden;">
                            <tr>
                                <td style="padding:12px 16px;font-size:13px;color:#5b6270;background:#fcfcfe;border-bottom:1px solid #e9ebf0;">Votes</td>
                                <td style="padding:12px 16px;font-size:13px;font-weight:700;text-align:right;background:#fcfcfe;border-bottom:1px solid #e9ebf0;">{{ $vote->votes }}</td>
                            </tr>
                            <tr>
                                <td style="padding:12px 16px;font-size:13px;color:#5b6270;border-bottom:1px solid #e9ebf0;">Amount paid</td>
                                <td style="padding:12px 16px;font-size:13px;font-weight:700;text-align:right;border-bottom:1px solid #e9ebf0;">
                                    {{ $vote->currency }} {{ number_format((float) $vote->amount, 2) }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:12px 16px;font-size:13px;color:#5b6270;border-bottom:1px solid #e9ebf0;">Paid with</td>
                                <td style="padding:12px 16px;font-size:13px;text-align:right;border-bottom:1px solid #e9ebf0;">
                                    {{ $vote->payment_method === 'card' ? 'Card' : 'M-Pesa' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:12px 16px;font-size:13px;color:#5b6270;border-bottom:1px solid #e9ebf0;">Payment reference</td>
                                <td style="padding:12px 16px;font-size:12px;text-align:right;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;border-bottom:1px solid #e9ebf0;">
                                    {{ $vote->payment_reference ?: '—' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:12px 16px;font-size:13px;color:#5b6270;border-bottom:1px solid #e9ebf0;">Vote reference</td>
                                <td style="padding:12px 16px;font-size:12px;text-align:right;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;border-bottom:1px solid #e9ebf0;">
                                    {{ $vote->vote_ref }}
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:12px 16px;font-size:13px;color:#5b6270;">Paid on</td>
                                <td style="padding:12px 16px;font-size:13px;text-align:right;">
                                    {{ optional($vote->paid_at)->format('j M Y, H:i') ?? now()->format('j M Y, H:i') }}
                                </td>
                            </tr>
                        </table>

                        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:24px 0 6px;">
                            <tr>
                                <td style="border-radius:50px;background:#fc4c00;">
                                    <a href="{{ $resultsUrl }}"
                                       style="display:inline-block;padding:12px 24px;font-size:14px;font-weight:700;color:#ffffff;text-decoration:none;">
                                        See the leaderboard
                                    </a>
                                </td>
                            </tr>
                        </table>

                        <p style="margin:18px 0 0;font-size:12.5px;line-height:1.6;color:#878a99;">
                            Keep this email as your receipt. If anything looks wrong, reply to this message with the
                            vote reference above and our team will check it against the payment gateway.
                        </p>
                    </td>
                </tr>

                <tr>
                    <td style="padding:20px 28px 26px;">
                        <div style="border-top:1px solid #e9ebf0;padding-top:16px;font-size:11.5px;color:#9aa0ae;line-height:1.6;">
                            Miles Montego &middot; Nairobi, Kenya<br>
                            You are receiving this because you paid for votes at {{ config('app.url') }}.
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
