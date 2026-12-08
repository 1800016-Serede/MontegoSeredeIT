<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Multiple Tickets</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
        }

        .page {
            width: 210mm;
            height: 297mm;
            padding: 10mm;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(90mm, 1fr));
            gap: 10mm;
            page-break-after: always;
        }

        /* 2 per page layout */
        .layout-two {
            grid-template-rows: repeat(2, 1fr);
            grid-template-columns: 1fr;
        }

        /* 4 per page layout */
        .layout-four {
            grid-template-rows: repeat(2, 1fr);
            grid-template-columns: repeat(2, 1fr);
        }

        .ticket-mini {
            background: linear-gradient(135deg, #0A0A0A 0%, #1a1a1a 100%);
            color: #ffffff;
            border-radius: 8px;
            padding: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        /* Premium gold accent */
        .ticket-mini::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #C9A84C 0%, #D4AF37 50%, #C9A84C 100%);
        }

        .ticket-mini::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #C9A84C 0%, #D4AF37 50%, #C9A84C 100%);
        }

        .header-mini {
            margin-bottom: 8px;
            font-size: 10px;
        }

        .logo-text {
            font-weight: bold;
            color: #C9A84C;
            letter-spacing: 1px;
            font-size: 11px;
            margin-bottom: 2px;
        }

        .event-name-mini {
            font-size: 11px;
            font-weight: bold;
            color: #C9A84C;
            margin-top: 4px;
        }

        .event-details-mini {
            font-size: 8px;
            color: #ccc;
            line-height: 1.4;
            margin-top: 2px;
        }

        .tier-badge-mini {
            display: inline-block;
            background: #C9A84C;
            color: #0A0A0A;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            margin-top: 3px;
        }

        .qr-section {
            text-align: center;
            margin: 8px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex: 1;
        }

        .qr-code-mini {
            width: 50mm;
            height: 50mm;
            background: white;
            padding: 3mm;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-code-mini img,
        .qr-code-mini svg {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .ticket-code-mini {
            font-family: 'Courier New', monospace;
            font-size: 9px;
            font-weight: bold;
            color: #C9A84C;
            letter-spacing: 1px;
            text-align: center;
            margin-top: 4px;
            word-break: break-all;
        }

        .footer-mini {
            font-size: 7px;
            color: #888;
            text-transform: uppercase;
            text-align: center;
            margin-top: 4px;
            letter-spacing: 0.5px;
        }

        /* Print optimization */
        @media print {
            body {
                margin: 0;
                padding: 0;
                background: white;
            }

            .page {
                box-shadow: none;
                page-break-after: always;
            }

            .ticket-mini {
                box-shadow: none;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="page layout-{{ $layout }}">
        @foreach ($tickets as $idx => $t)
            <div class="ticket-mini">
                <div class="header-mini">
                    <div class="logo-text">MILES MONTEGO</div>
                    <div class="event-name-mini">{{ $event->name }}</div>
                    <div class="event-details-mini">
                        Venue: {{ $event->venue }}<br>
                        Date: {{ $event->start_date->format('M d, Y') }}
                    </div>
                    <div class="tier-badge-mini">{{ $t->tier->name }}</div>
                </div>

                <div class="qr-section">
                    <div class="qr-code-mini">
                        @php
                            $qrPath = $qrCodePaths[$idx] ?? null;
                        @endphp
                        {!! $qrPath && file_exists($qrPath) ? file_get_contents($qrPath) : '' !!}
                    </div>
                    <div class="ticket-code-mini">{{ $t->ticket_code }}</div>
                </div>

                <div class="footer-mini">
                    {{ $t->label }}<br>
                    VALID FOR SINGLE ENTRY
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>

