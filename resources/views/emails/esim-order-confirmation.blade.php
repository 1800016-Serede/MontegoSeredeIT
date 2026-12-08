<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eSIM Order Confirmation</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #CF3425; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
        .qr-code { text-align: center; margin: 30px 0; }
        .qr-code img { max-width: 250px; border: 2px solid #ddd; padding: 10px; background: white; }
        .details { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .detail-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .detail-row:last-child { border-bottom: none; }
        .label { font-weight: bold; color: #666; }
        .value { color: #333; }
        .activation-code { background: #fff3cd; border: 2px dashed #ffc107; padding: 15px; margin: 20px 0; border-radius: 8px; text-align: center; }
        .activation-code code { font-size: 16px; font-weight: bold; color: #856404; display: block; margin: 10px 0; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .button { display: inline-block; padding: 12px 30px; background: #CF3425; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .instructions { background: #e7f3ff; border-left: 4px solid #2196F3; padding: 15px; margin: 20px 0; }
        .instructions ol { margin: 10px 0; padding-left: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0;">✓ eSIM Order Confirmed!</h1>
            <p style="margin: 10px 0 0 0;">Order #{{ $order->order_reference }}</p>
        </div>
        
        <div class="content">
            <p>Dear {{ $order->customer_name ?? 'Customer' }},</p>
            
            <p>Thank you for your eSIM purchase! Your order has been confirmed and your eSIM is ready to use.</p>
            
            <div class="details">
                <h3 style="margin-top: 0; color: #CF3425;">Order Details</h3>
                <div class="detail-row">
                    <span class="label">Plan:</span>
                    <span class="value">{{ $order->bundle_name }}</span>
                </div>
                @if($order->bundle)
                <div class="detail-row">
                    <span class="label">Data:</span>
                    <span class="value">{{ $order->bundle->formatted_data ?? $order->bundle->data_amount_gb . ' GB' }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Validity:</span>
                    <span class="value">{{ $order->bundle->formatted_validity ?? $order->bundle->validity_days . ' Days' }}</span>
                </div>
                @endif
                <div class="detail-row">
                    <span class="label">Amount Paid:</span>
                    <span class="value">{{ $order->currency }} {{ number_format($order->amount_paid, 2) }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Payment Method:</span>
                    <span class="value">{{ ucfirst($order->payment_method) }}</span>
                </div>
            </div>
            
            @if($order->qr_code_url)
            <div class="qr-code">
                <h3 style="color: #CF3425;">Your eSIM QR Code</h3>
                <img src="{{ $order->qr_code_url }}" alt="eSIM QR Code">
                <p style="color: #666; font-size: 14px;">Scan this QR code with your phone to install the eSIM</p>
            </div>
            @endif
            
            @if($order->activation_code)
            <div class="activation-code">
                <strong>Manual Installation Details</strong>
                <p style="margin: 10px 0; font-size: 12px; color: #856404;">Use these if QR code scanning doesn't work</p>
                <div style="text-align: left; margin: 10px 0;">
                    <strong>SM-DP+ Address:</strong>
                    <code>{{ $order->smdp_address }}</code>
                </div>
                <div style="text-align: left;">
                    <strong>Activation Code:</strong>
                    <code>{{ $order->activation_code }}</code>
                </div>
            </div>
            @endif
            
            <div class="instructions">
                <h4 style="margin-top: 0; color: #2196F3;">📱 Installation Instructions</h4>
                <ol>
                    <li>Go to your phone's <strong>Settings</strong></li>
                    <li>Select <strong>Cellular</strong> or <strong>Mobile Data</strong></li>
                    <li>Tap <strong>Add eSIM</strong> or <strong>Add Data Plan</strong></li>
                    <li>Scan the QR code above with your camera</li>
                    <li>Follow the on-screen prompts to complete installation</li>
                </ol>
                <p style="margin: 10px 0 0 0; font-size: 12px;"><strong>Note:</strong> Your eSIM will activate when you connect to a network in your destination country.</p>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ route('esim.order', $order->id) }}" class="button">View Order Details</a>
            </div>
            
            <p style="font-size: 14px; color: #666; margin-top: 30px;">
                Need help? Contact our support team or visit our help center for detailed installation guides.
            </p>
        </div>
        
        <div class="footer">
            <p>This email was sent to {{ $order->customer_email }}</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
