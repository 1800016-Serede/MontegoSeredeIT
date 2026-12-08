<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #INV-BB-{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }} | {{ \App\Models\Setting::getValue('site_name', 'Miles Montego') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #CF3425;
            --primary-light: #E04A3C;
            --accent: #98AA30;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --gray-900: #111827;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.5;
            color: var(--gray-700);
            background: var(--gray-100);
            font-size: 14px;
        }
        .invoice-wrapper { max-width: 900px; margin: 0 auto; padding: 20px; }
        .invoice-container { background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden; }
        
        /* Header Section */
        .invoice-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 40px;
            position: relative;
        }
        .invoice-header::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 4px; background: var(--accent); }
        .header-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; }
        .company-brand { display: flex; align-items: center; gap: 15px; }
        .company-logo {
            height: 70px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            overflow: hidden;
            padding: 10px 20px;
        }
        .company-logo img { height: 100%; width: auto; max-width: 200px; object-fit: contain; }
        .company-logo-initials { width: 70px; height: 70px; padding: 10px; }
        .company-name { font-size: 28px; font-weight: 700; letter-spacing: -0.5px; }
        .company-tagline { font-size: 13px; opacity: 0.85; margin-top: 2px; }
        .invoice-type { text-align: right; }
        .invoice-type h1 { font-size: 42px; font-weight: 700; letter-spacing: 2px; margin-bottom: 5px; }
        .invoice-number { font-size: 15px; opacity: 0.9; font-weight: 500; }
        .header-details { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; background: rgba(255,255,255,0.1); border-radius: 8px; padding: 20px; }
        .header-detail-item { text-align: center; }
        .header-detail-label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.7; margin-bottom: 5px; }
        .header-detail-value { font-size: 15px; font-weight: 600; }
        
        /* Status Badge */
        .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 50px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .status-badge::before { content: ''; width: 8px; height: 8px; border-radius: 50%; }
        .status-confirmed { background: rgba(16, 185, 129, 0.9); color: #ffffff; }
        .status-confirmed::before { background: #ffffff; }
        .status-pending { background: rgba(251, 191, 36, 0.95); color: #78350f; }
        .status-pending::before { background: #78350f; }
        .status-cancelled { background: rgba(239, 68, 68, 0.9); color: #ffffff; }
        .status-cancelled::before { background: #ffffff; }
        .status-completed { background: rgba(59, 130, 246, 0.9); color: #ffffff; }
        .status-completed::before { background: #ffffff; }

        /* Main Content */
        .invoice-body { padding: 40px; }
        
        /* Info Cards */
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 35px; }
        .info-card { background: var(--gray-50); border-radius: 10px; padding: 25px; border: 1px solid var(--gray-200); }
        .info-card-header { display: flex; align-items: center; gap: 10px; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid var(--gray-200); }
        .info-card-icon { width: 36px; height: 36px; background: var(--primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 16px; }
        .info-card-title { font-size: 14px; font-weight: 600; color: var(--gray-900); text-transform: uppercase; letter-spacing: 0.5px; }
        .info-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed var(--gray-200); }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: var(--gray-500); font-size: 13px; }
        .info-value { color: var(--gray-900); font-weight: 500; font-size: 13px; text-align: right; }
        
        /* Bus/Route Section */
        .bus-section {
            background: linear-gradient(135deg, var(--gray-50) 0%, white 100%);
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 35px;
            position: relative;
            overflow: hidden;
        }
        .bus-section::before { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: var(--accent); }
        .bus-header { display: flex; gap: 20px; margin-bottom: 20px; }
        .bus-image { width: 140px; height: 100px; border-radius: 8px; object-fit: cover; border: 2px solid white; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .bus-info { flex: 1; }
        .bus-route-name { font-size: 20px; font-weight: 700; color: var(--gray-900); margin-bottom: 6px; }
        .bus-route { display: flex; align-items: center; gap: 10px; color: var(--gray-700); font-size: 15px; margin-bottom: 12px; }
        .route-arrow { color: var(--primary); font-weight: 600; }
        .bus-features { display: flex; gap: 15px; flex-wrap: wrap; }
        .bus-feature { display: flex; align-items: center; gap: 6px; background: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; color: var(--gray-700); border: 1px solid var(--gray-200); }
        .bus-feature svg { color: var(--primary); }
        
        /* Seat Details */
        .seat-details { background: var(--gray-50); border-radius: 8px; padding: 15px; margin-top: 15px; }
        .seat-label { font-size: 12px; color: var(--gray-500); margin-bottom: 8px; }
        .seat-numbers { display: flex; gap: 8px; flex-wrap: wrap; }
        .seat-number { background: var(--primary); color: white; padding: 4px 12px; border-radius: 4px; font-size: 13px; font-weight: 600; }
        
        /* Items Table */
        .items-section { margin-bottom: 35px; }
        .section-title { font-size: 16px; font-weight: 600; color: var(--gray-900); margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .section-title::after { content: ''; flex: 1; height: 1px; background: var(--gray-200); }
        .items-table { width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid var(--gray-200); border-radius: 10px; overflow: hidden; }
        .items-table thead { background: var(--primary); color: white; }
        .items-table th { padding: 14px 16px; text-align: left; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .items-table th:last-child { text-align: right; }
        .items-table td { padding: 16px; border-bottom: 1px solid var(--gray-100); vertical-align: top; }
        .items-table tbody tr:last-child td { border-bottom: none; }
        .items-table tbody tr:hover { background: var(--gray-50); }
        .item-name { font-weight: 600; color: var(--gray-900); margin-bottom: 4px; }
        .item-description { font-size: 12px; color: var(--gray-500); }
        .items-table td:last-child { text-align: right; font-weight: 600; color: var(--gray-900); }
        
        /* Totals Section */
        .totals-section { display: flex; justify-content: flex-end; margin-bottom: 35px; }
        .totals-card { width: 350px; background: var(--gray-50); border-radius: 10px; overflow: hidden; border: 1px solid var(--gray-200); }
        .totals-row { display: flex; justify-content: space-between; padding: 12px 20px; border-bottom: 1px solid var(--gray-200); }
        .totals-row:last-of-type { border-bottom: none; }
        .totals-label { color: var(--gray-600); }
        .totals-value { font-weight: 500; color: var(--gray-900); }
        .totals-grand { background: var(--primary); color: white; padding: 16px 20px; }
        .totals-grand .totals-label { color: rgba(255,255,255,0.8); font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        .totals-grand .totals-value { color: white; font-size: 24px; font-weight: 700; }
        
        /* Payment & Notes Grid */
        .bottom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 35px; }
        .payment-card { background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border: 1px solid #a7f3d0; border-radius: 10px; padding: 25px; }
        .payment-card.pending { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-color: #fcd34d; }
        .payment-card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; }
        .payment-card-title { font-weight: 600; color: var(--gray-900); display: flex; align-items: center; gap: 8px; }
        .payment-method-badge { background: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 13px; color: var(--gray-700); display: flex; align-items: center; gap: 8px; }
        .notes-card { background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: 10px; padding: 25px; }
        .notes-card-title { font-weight: 600; color: var(--gray-900); margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
        .notes-content { color: var(--gray-600); font-size: 13px; line-height: 1.7; }
        
        /* Verification */
        .verification-section { background: var(--gray-50); border: 1px dashed var(--gray-300); border-radius: 10px; padding: 25px; display: flex; align-items: center; gap: 25px; margin-bottom: 35px; }
        .qr-code { width: 100px; height: 100px; background: white; border: 1px solid var(--gray-200); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .qr-code svg { width: 80px; height: 80px; }
        .verification-info h4 { font-size: 14px; font-weight: 600; color: var(--gray-900); margin-bottom: 6px; }
        .verification-info p { color: var(--gray-500); font-size: 12px; margin-bottom: 8px; }
        .verification-code { font-family: monospace; background: white; padding: 8px 14px; border-radius: 6px; border: 1px solid var(--gray-200); font-size: 14px; font-weight: 600; color: var(--primary); display: inline-block; }
        
        /* Terms */
        .terms-section { background: var(--gray-50); border-radius: 10px; padding: 25px; margin-bottom: 35px; }
        .terms-title { font-weight: 600; color: var(--gray-900); margin-bottom: 12px; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        .terms-list { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 25px; }
        .terms-item { display: flex; align-items: flex-start; gap: 8px; font-size: 12px; color: var(--gray-600); }
        .terms-item svg { color: var(--primary); flex-shrink: 0; margin-top: 2px; }
        
        /* Footer */
        .invoice-footer { background: var(--gray-900); color: white; padding: 30px 40px; }
        .footer-content { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 30px; }
        .footer-brand h3 { font-size: 18px; margin-bottom: 8px; }
        .footer-brand p { font-size: 12px; color: var(--gray-300); line-height: 1.7; }
        .footer-contact h4, .footer-support h4 { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; color: var(--gray-300); }
        .footer-contact p, .footer-support p { font-size: 13px; margin-bottom: 6px; color: white; }
        .footer-bottom { margin-top: 25px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); display: flex; justify-content: space-between; align-items: center; font-size: 11px; color: var(--gray-400); }
        
        /* Print Styles */
        @media print {
            body { background: white; }
            .invoice-wrapper { padding: 0; max-width: none; }
            .invoice-container { box-shadow: none; border-radius: 0; }
            .no-print { display: none !important; }
            .invoice-header { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .invoice-footer { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
        
        /* Action Buttons */
        .action-buttons { position: fixed; top: 20px; right: 20px; display: flex; gap: 10px; z-index: 100; }
        .action-btn { display: flex; align-items: center; gap: 8px; padding: 12px 20px; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; border: none; transition: all 0.2s; }
        .btn-print { background: var(--primary); color: white; }
        .btn-print:hover { background: var(--primary-light); }
        .btn-download { background: white; color: var(--gray-700); border: 1px solid var(--gray-300); }
        .btn-download:hover { background: var(--gray-50); }
        .btn-back { background: var(--gray-100); color: var(--gray-600); }
        .btn-back:hover { background: var(--gray-200); }
    </style>
</head>
<body>
    <!-- Action Buttons -->
    <div class="action-buttons no-print">
        <button class="action-btn btn-back" onclick="window.history.back()">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5m0 0l7 7m-7-7l7-7"/></svg>
            Back
        </button>
        <button class="action-btn btn-download" onclick="window.print()">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4m4-5l5 5 5-5m-5 5V3"/></svg>
            Download PDF
        </button>
        <button class="action-btn btn-print" onclick="window.print()">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-4 0H8v4h8v-4z"/></svg>
            Print Invoice
        </button>
    </div>

    <div class="invoice-wrapper">
        <div class="invoice-container">
            <!-- Header -->
            <div class="invoice-header">
                <div class="header-top">
                    <div class="company-brand">
                        @php
                            $siteName = \App\Models\Setting::getValue('site_name', 'Miles Montego');
                            $logoPath = \App\Models\Setting::getValue('system_logo_dark', 'build/img/logo-dark.svg');
                        @endphp
                        @if($logoPath && file_exists(public_path($logoPath)))
                            <div class="company-logo">
                                <img src="{{ asset($logoPath) }}" alt="{{ $siteName }}">
                            </div>
                        @else
                            <div class="company-logo company-logo-initials">
                                @php
                                    $initials = collect(explode(' ', $siteName))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
                                @endphp
                                {{ $initials }}
                            </div>
                            <div>
                                <div class="company-name">{{ $siteName }}</div>
                                <div class="company-tagline">{{ \App\Models\Setting::getValue('site_tagline', 'Your Journey, Our Passion') }}</div>
                            </div>
                        @endif
                    </div>
                    <div class="invoice-type">
                        <h1>INVOICE</h1>
                        <div class="invoice-number">#INV-BB-{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</div>
                    </div>
                </div>
                <div class="header-details">
                    <div class="header-detail-item">
                        <div class="header-detail-label">Invoice Date</div>
                        <div class="header-detail-value">{{ now()->format('M d, Y') }}</div>
                    </div>
                    <div class="header-detail-item">
                        <div class="header-detail-label">Booking Reference</div>
                        <div class="header-detail-value">{{ $booking->booking_reference ?? 'BB-' . str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="header-detail-item">
                        <div class="header-detail-label">Travel Date</div>
                        <div class="header-detail-value">{{ \Carbon\Carbon::parse($booking->departure_date ?? $booking->created_at)->format('M d, Y') }}</div>
                    </div>
                    <div class="header-detail-item">
                        <div class="header-detail-label">Status</div>
                        <div class="header-detail-value">
                            <span class="status-badge status-{{ $booking->status ?? 'pending' }}">
                                {{ ucfirst($booking->status ?? 'pending') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="invoice-body">
                <!-- Customer & Booking Info -->
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-card-header">
                            <div class="info-card-icon">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8z"/></svg>
                            </div>
                            <div class="info-card-title">Passenger Information</div>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Full Name</span>
                            <span class="info-value">{{ $booking->user->name ?? 'Guest Customer' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Email Address</span>
                            <span class="info-value">{{ $booking->user->email ?? 'N/A' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Phone Number</span>
                            <span class="info-value">{{ $booking->user->phone ?? 'N/A' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Customer ID</span>
                            <span class="info-value">#{{ $booking->user->id ?? 'Guest' }}</span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-card-header">
                            <div class="info-card-icon">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </div>
                            <div class="info-card-title">Journey Details</div>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Travel Date</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($booking->departure_date ?? $booking->created_at)->format('M d, Y') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Departure Time</span>
                            <span class="info-value">{{ $booking->bookable->departure_time ?? 'See ticket' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Arrival Time</span>
                            <span class="info-value">{{ $booking->bookable->arrival_time ?? 'See ticket' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Booking Type</span>
                            <span class="info-value">Bus Ticket</span>
                        </div>
                    </div>
                </div>

                <!-- Bus/Route Details -->
                @if($booking->bookable)
                <div class="bus-section">
                    <div class="bus-header">
                        <img src="{{ asset($booking->bookable->image ?? 'build/img/buses/bus-01.jpg') }}" alt="{{ $booking->bookable->name ?? 'Bus' }}" class="bus-image">
                        <div class="bus-info">
                            <div class="bus-route-name">{{ $booking->bookable->operator_name ?? $booking->bookable->operator ?? 'Bus Service' }}</div>
                            <div class="bus-route">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M12 2v4m0 12v4M2 12h4m12 0h4"/></svg>
                                <span>{{ $booking->bookable->route_from ?? $booking->bookable->origin_city ?? 'Origin' }}</span>
                                <span class="route-arrow">→</span>
                                <span>{{ $booking->bookable->route_to ?? $booking->bookable->destination_city ?? 'Destination' }}</span>
                            </div>
                            <div class="bus-features">
                                @if($booking->bookable->bus_type)
                                <div class="bus-feature">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                                    {{ ucfirst($booking->bookable->bus_type) }}
                                </div>
                                @endif
                                @if($booking->bookable->duration_hours || $booking->bookable->duration_minutes)
                                <div class="bus-feature">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    @if($booking->bookable->duration_hours)
                                        {{ $booking->bookable->duration_hours }}h
                                    @elseif($booking->bookable->duration_minutes)
                                        {{ round($booking->bookable->duration_minutes / 60, 1) }}h
                                    @endif
                                    Journey
                                </div>
                                @endif
                                @if($booking->bookable->distance_km)
                                <div class="bus-feature">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    {{ $booking->bookable->distance_km }} km
                                </div>
                                @endif
                                @if($booking->bookable->bus_number)
                                <div class="bus-feature">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>
                                    Bus #{{ $booking->bookable->bus_number }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @php 
                        $seatDetails = is_array($booking->seat_details) ? $booking->seat_details : json_decode($booking->seat_details, true);
                        $details = is_array($booking->details) ? $booking->details : json_decode($booking->details, true);
                        $seats = $seatDetails['seats'] ?? $details['seats'] ?? [];
                    @endphp
                    @if(!empty($seats))
                    <div class="seat-details">
                        <div class="seat-label">Assigned Seat(s)</div>
                        <div class="seat-numbers">
                            @foreach((array)$seats as $seat)
                            <span class="seat-number">{{ is_array($seat) ? ($seat['number'] ?? $seat['seat_number'] ?? $seat) : $seat }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                @endif

                <!-- Line Items -->
                <div class="items-section">
                    <div class="section-title">Invoice Details</div>
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th style="width: 50%">Description</th>
                                <th>Seats</th>
                                <th>Price/Seat</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $seatCount = !empty($seats) ? count($seats) : ($booking->guests ?? 1); @endphp
                            <tr>
                                <td>
                                    <div class="item-name">
                                        {{ $booking->bookable->route_from ?? 'Origin' }} → {{ $booking->bookable->route_to ?? 'Destination' }}
                                    </div>
                                    <div class="item-description">
                                        {{ \Carbon\Carbon::parse($booking->departure_date ?? $booking->created_at)->format('M d, Y') }}
                                        @if($booking->bookable->departure_time) at {{ $booking->bookable->departure_time }} @endif
                                        • {{ $booking->bookable->operator_name ?? $booking->bookable->operator ?? 'Bus Service' }}
                                    </div>
                                </td>
                                <td>{{ $seatCount }}</td>
                                <td>${{ number_format(($booking->total_price ?? 0) / max(1, $seatCount), 2) }}</td>
                                <td>${{ number_format($booking->total_price ?? 0, 2) }}</td>
                            </tr>
                            @if(isset($details['extras']) && is_array($details['extras']))
                            @foreach($details['extras'] as $extra)
                            <tr>
                                <td>
                                    <div class="item-name">{{ $extra['name'] ?? 'Additional Service' }}</div>
                                    <div class="item-description">Extra Luggage / Service</div>
                                </td>
                                <td>{{ $extra['quantity'] ?? 1 }}</td>
                                <td>${{ number_format($extra['price'] ?? 0, 2) }}</td>
                                <td>${{ number_format(($extra['price'] ?? 0) * ($extra['quantity'] ?? 1), 2) }}</td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- Totals -->
                <div class="totals-section">
                    <div class="totals-card">
                        <div class="totals-row">
                            <span class="totals-label">Subtotal</span>
                            <span class="totals-value">${{ number_format($booking->total_price ?? 0, 2) }}</span>
                        </div>
                        @if(($booking->discount ?? 0) > 0)
                        <div class="totals-row">
                            <span class="totals-label">Discount</span>
                            <span class="totals-value" style="color: var(--success);">-${{ number_format($booking->discount, 2) }}</span>
                        </div>
                        @endif
                        <div class="totals-row">
                            <span class="totals-label">Service Fee</span>
                            <span class="totals-value">${{ number_format($booking->tax ?? 0, 2) }}</span>
                        </div>
                        <div class="totals-grand">
                            <span class="totals-label">Total Amount</span>
                            <span class="totals-value">${{ number_format(($booking->total_price ?? 0) + ($booking->tax ?? 0) - ($booking->discount ?? 0), 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Payment & Notes -->
                <div class="bottom-grid">
                    <div class="payment-card {{ ($booking->payment_status ?? 'pending') !== 'paid' ? 'pending' : '' }}">
                        <div class="payment-card-header">
                            <div class="payment-card-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                                Payment Information
                            </div>
                            <span class="status-badge status-{{ ($booking->payment_status ?? 'pending') === 'paid' ? 'confirmed' : 'pending' }}">
                                {{ ucfirst($booking->payment_status ?? 'Pending') }}
                            </span>
                        </div>
                        <div class="payment-method-badge">
                            @php $method = strtolower($booking->payment_method ?? 'card'); @endphp
                            @if($method === 'mpesa')
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/></svg>
                                M-Pesa
                            @elseif($method === 'paypal')
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M7.076 21.337H2.47a.641.641 0 01-.633-.74L4.944 2.62A.859.859 0 015.79 2h6.567c2.169 0 3.893.475 5.077 1.423 1.255 1.01 1.841 2.577 1.732 4.646-.18 3.405-2.442 5.482-6.013 5.482H10.47l-.974 5.786a.859.859 0 01-.846.713H7.076z"/></svg>
                                PayPal
                            @elseif($method === 'stripe' || $method === 'card')
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                                Credit Card
                            @else
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                                {{ ucfirst($booking->payment_method ?? 'Not Specified') }}
                            @endif
                        </div>
                        @if($booking->transaction_id)
                        <p style="margin-top: 12px; font-size: 12px; color: var(--gray-600);">
                            <strong>Transaction ID:</strong> {{ $booking->transaction_id }}
                        </p>
                        @endif
                    </div>
                    
                    <div class="notes-card">
                        <div class="notes-card-title">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                            Special Requests / Notes
                        </div>
                        <div class="notes-content">
                            {{ $booking->special_requests ?? 'No special requests or notes provided for this booking.' }}
                        </div>
                    </div>
                </div>

                <!-- Verification -->
                <div class="verification-section">
                    <div class="qr-code">
                        <svg viewBox="0 0 100 100" fill="currentColor">
                            <rect x="10" y="10" width="25" height="25" fill="var(--gray-900)"/>
                            <rect x="65" y="10" width="25" height="25" fill="var(--gray-900)"/>
                            <rect x="10" y="65" width="25" height="25" fill="var(--gray-900)"/>
                            <rect x="15" y="15" width="15" height="15" fill="white"/>
                            <rect x="70" y="15" width="15" height="15" fill="white"/>
                            <rect x="15" y="70" width="15" height="15" fill="white"/>
                            <rect x="18" y="18" width="9" height="9" fill="var(--gray-900)"/>
                            <rect x="73" y="18" width="9" height="9" fill="var(--gray-900)"/>
                            <rect x="18" y="73" width="9" height="9" fill="var(--gray-900)"/>
                            <rect x="40" y="40" width="20" height="20" fill="var(--gray-900)"/>
                            <rect x="45" y="45" width="10" height="10" fill="white"/>
                            <rect x="47" y="47" width="6" height="6" fill="var(--gray-900)"/>
                            <rect x="65" y="70" width="25" height="20" fill="var(--gray-900)"/>
                            <rect x="70" y="75" width="5" height="5" fill="white"/>
                            <rect x="80" y="75" width="5" height="5" fill="white"/>
                        </svg>
                    </div>
                    <div class="verification-info">
                        <h4>Ticket Verification</h4>
                        <p>Scan the QR code or use the verification code below to verify this ticket at boarding.</p>
                        <span class="verification-code">{{ strtoupper(substr(md5($booking->id . $booking->created_at), 0, 12)) }}</span>
                    </div>
                </div>

                <!-- Terms -->
                <div class="terms-section">
                    <div class="terms-title">Terms & Conditions</div>
                    <div class="terms-list">
                        <div class="terms-item">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Valid ID required at boarding</span>
                        </div>
                        <div class="terms-item">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Arrive at departure point 30 min early</span>
                        </div>
                        <div class="terms-item">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Luggage allowance per operator policy</span>
                        </div>
                        <div class="terms-item">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>No refunds for missed departures</span>
                        </div>
                        <div class="terms-item">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Cancellation/rescheduling fees may apply</span>
                        </div>
                        <div class="terms-item">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>Keep ticket/receipt until journey completion</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="invoice-footer">
                <div class="footer-content">
                    <div class="footer-brand">
                        <h3>{{ \App\Models\Setting::getValue('site_name', 'Miles Montego') }}</h3>
                        <p>Thank you for choosing us for your travel needs. We're committed to providing safe and comfortable journeys. If you have any questions, please don't hesitate to reach out.</p>
                    </div>
                    <div class="footer-contact">
                        <h4>Contact Us</h4>
                        <p>📧 {{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}</p>
                        <p>📞 {{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}</p>
                        <p>🌐 {{ request()->getHost() }}</p>
                    </div>
                    <div class="footer-support">
                        <h4>Support Hours</h4>
                        <p>Monday - Friday</p>
                        <p>9:00 AM - 6:00 PM EAT</p>
                        <p style="margin-top: 8px;">24/7 Travel Support</p>
                    </div>
                </div>
                <div class="footer-bottom">
                    <span>© {{ date('Y') }} {{ \App\Models\Setting::getValue('site_name', 'Miles Montego') }}. All rights reserved.</span>
                    <span>Invoice generated on {{ now()->format('F d, Y \a\t h:i A') }}</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
