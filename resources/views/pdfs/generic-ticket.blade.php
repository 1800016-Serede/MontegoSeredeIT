<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $ticket->ticket_code }} - Miles Montego</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: #f5f5f5;
        }

        .page {
            width: 210mm;
            height: 297mm;
            margin: 0 auto;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ticket {
            width: 180mm;
            height: 100mm;
            background: linear-gradient(135deg, #0A0A0A 0%, #1a1a1a 100%);
            color: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Premium gold accent */
        .ticket::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #C9A84C 0%, #D4AF37 50%, #C9A84C 100%);
        }

        .ticket::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #C9A84C 0%, #D4AF37 50%, #C9A84C 100%);
        }

        .left {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding-right: 15px;
            border-right: 2px solid rgba(201, 168, 76, 0.3);
        }

        .logo-section {
            margin-bottom: 10px;
        }

        .logo-text {
            font-size: 14px;
            font-weight: bold;
            color: #C9A84C;
            letter-spacing: 2px;
            margin-bottom: 4px;
        }

        .tagline {
            font-size: 9px;
            color: #888;
            font-style: italic;
            line-height: 1.3;
        }

        .event-info {
            margin: 15px 0;
        }

        .event-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 6px;
            color: #C9A84C;
        }

        .event-details {
            font-size: 10px;
            color: #ccc;
            line-height: 1.5;
            margin-bottom: 6px;
        }

        .tier-badge {
            display: inline-block;
            background: #C9A84C;
            color: #0A0A0A;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            margin-top: 4px;
        }

        .entry-text {
            font-size: 11px;
            color: #888;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .right {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 10px;
        }

        .qr-container {
            text-align: center;
            margin-bottom: 10px;
        }

        .qr-code {
            width: 70mm;
            height: 70mm;
            background: white;
            padding: 5mm;
            border-radius: 6px;
        }

        .qr-code img,
        .qr-code svg {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .ticket-code {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            font-weight: bold;
            color: #C9A84C;
            letter-spacing: 2px;
            word-break: break-all;
            text-align: center;
        }

        /* Print optimization */
        @media print {
            body {
                margin: 0;
                padding: 0;
                background: white;
            }

            .page {
                margin: 0;
                box-shadow: none;
            }

            .ticket {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="ticket">
            <div class="left">
                <div>
                    <div class="logo-section">
                        <div class="logo-text">⚽ MILES MONTEGO</div>
                        <div class="tagline">Come for football.<br>Leave as a legend.</div>
                    </div>

                    <div class="event-info">
                        <div class="event-name">{{ $event->name }}</div>
                        <div class="event-details">
                            <strong>📍</strong> {{ $event->venue }}<br>
                            <strong>📅</strong> {{ $event->start_date->format('M d, Y') }}<br>
                            <strong>🎟️</strong> {{ $ticket->label }}
                        </div>
                        <div class="tier-badge">{{ $tier->name }}</div>
                    </div>
                </div>

                <div>
                    <div class="entry-text">✓ Valid for Single Entry</div>
                </div>
            </div>

            <div class="right">
                <div class="qr-container">
                    <div class="qr-code">
                        {!! file_get_contents($qrCodePath) !!}
                    </div>
                </div>
                <div class="ticket-code">{{ $ticket->ticket_code }}</div>
            </div>
        </div>
    </div>
</body>
</html>
