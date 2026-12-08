# Payment Gateways Configuration Guide

## Overview

MilesTour now supports multiple payment gateways that can be enabled/disabled from the admin panel. The system is designed to be extensible through a module-based architecture.

## Available Payment Gateways

### 1. Stripe (Card Payments)
- **Supported Currencies**: All major currencies
- **Payment Types**: Credit/Debit Cards
- **Required Credentials**:
  - Publishable Key (STRIPE_KEY)
  - Secret Key (STRIPE_SECRET)
  - Webhook Secret (STRIPE_WEBHOOK_SECRET) - optional

### 2. M-Pesa (Kenya Mobile Money)
- **Supported Countries**: Kenya
- **Supported Currencies**: KES (auto-converts from other currencies)
- **Required Credentials**:
  - Consumer Key (MPESA_CONSUMER_KEY)
  - Consumer Secret (MPESA_CONSUMER_SECRET)
  - Shortcode (MPESA_SHORTCODE)
  - Passkey (MPESA_PASSKEY)
  - Environment: sandbox or production

### 3. PayPal
- **Supported Currencies**: All major currencies
- **Payment Types**: PayPal account, Cards via PayPal
- **Required Credentials**:
  - Client ID (PAYPAL_CLIENT_ID)
  - Secret (PAYPAL_SECRET)
  - Environment: sandbox or live

### 4. Flutterwave (Africa-focused)
- **Supported Countries**: Nigeria, Kenya, Ghana, Uganda, Tanzania, Rwanda, South Africa
- **Supported Currencies**: NGN, KES, GHS, UGX, TZS, RWF, ZAR, USD
- **Payment Types**: Cards, Mobile Money, Bank Transfer, USSD
- **Required Credentials**:
  - Public Key (FLUTTERWAVE_PUBLIC_KEY)
  - Secret Key (FLUTTERWAVE_SECRET_KEY)
  - Encryption Key (FLUTTERWAVE_ENCRYPTION_KEY) - optional
  - Secret Hash (FLUTTERWAVE_SECRET_HASH) - for webhooks
  - Environment: sandbox or live

### 5. Bank Transfer (Manual)
- **Supported Currencies**: All
- **Payment Types**: Direct bank transfer
- **Required Configuration**: Bank details set in Settings (bank_name, account_number, ifsc_code)

## Admin Panel Configuration

1. Navigate to **Admin > Payment Gateways** (`/admin-payment-gateways`)
2. Toggle gateways ON/OFF using the switch
3. Enter the required credentials when enabling a gateway
4. Click **Save All Gateways**

## Environment Variables

The admin panel automatically syncs credentials to `.env` file. You can also set them manually:

```env
# Stripe
STRIPE_KEY=pk_test_xxx
STRIPE_SECRET=sk_test_xxx
STRIPE_WEBHOOK_SECRET=whsec_xxx

# M-Pesa
MPESA_CONSUMER_KEY=xxx
MPESA_CONSUMER_SECRET=xxx
MPESA_SHORTCODE=174379
MPESA_PASSKEY=xxx
MPESA_ENVIRONMENT=sandbox

# PayPal
PAYPAL_CLIENT_ID=xxx
PAYPAL_SECRET=xxx
PAYPAL_ENVIRONMENT=sandbox

# Flutterwave
FLUTTERWAVE_PUBLIC_KEY=FLWPUBK_TEST-xxx
FLUTTERWAVE_SECRET_KEY=FLWSECK_TEST-xxx
FLUTTERWAVE_ENCRYPTION_KEY=xxx
FLUTTERWAVE_SECRET_HASH=xxx
FLUTTERWAVE_ENVIRONMENT=sandbox
```

## Callback URLs

Configure these URLs in your payment provider dashboards:

| Gateway | Callback URL |
|---------|--------------|
| Stripe Webhook | `https://yoursite.com/payment/stripe/webhook` |
| M-Pesa Callback | `https://yoursite.com/payment/mpesa/callback` |
| PayPal Return | `https://yoursite.com/payment/paypal/return` |
| Flutterwave Callback | `https://yoursite.com/payment/flutterwave/callback` |
| Flutterwave Webhook | `https://yoursite.com/payment/flutterwave/webhook` |

## Module System (Future)

The system supports installing additional payment gateways as modules:

### Module Structure
```
module.zip
├── manifest.json
├── Service.php
└── (optional) views/
```

### manifest.json Example
```json
{
    "name": "paystack",
    "display_name": "Paystack",
    "description": "Accept payments via Paystack (Nigeria)",
    "version": "1.0.0",
    "icon": "isax isax-card",
    "supports_cards": true,
    "supports_mobile": false,
    "supports_bank": true,
    "countries": ["NG", "GH"],
    "currencies": ["NGN", "GHS", "USD"],
    "fields": {
        "public_key": {
            "label": "Public Key",
            "type": "text",
            "required": true
        },
        "secret_key": {
            "label": "Secret Key",
            "type": "password",
            "required": true
        }
    },
    "env_mapping": {
        "public_key": "PAYSTACK_PUBLIC_KEY",
        "secret_key": "PAYSTACK_SECRET_KEY"
    }
}
```

### Installing Modules
1. Go to Admin > Payment Gateways
2. Use the "Install Payment Module" section
3. Upload the module ZIP file
4. Configure credentials and enable the gateway

## Frontend Display

Payment methods are automatically shown/hidden on the frontend based on:
- Whether the gateway is enabled in admin
- Whether the gateway is active

Only enabled gateways appear in the payment method selection during checkout.

## API Routes

### Flutterwave
- `POST /payment/flutterwave/initialize` - Initialize payment
- `GET /payment/flutterwave/callback` - Handle redirect callback
- `POST /payment/flutterwave/webhook` - Handle webhooks

### Stripe
- `POST /payment/stripe/create-intent` - Create payment intent
- `POST /payment/stripe/confirm` - Confirm payment
- `POST /payment/stripe/webhook` - Handle webhooks

### M-Pesa
- `POST /payment/mpesa/create` - Initiate STK Push
- `POST /payment/mpesa/callback` - Handle callback

### PayPal
- `POST /payment/paypal/create` - Create order
- `GET /payment/paypal/return` - Handle return

## Troubleshooting

### Gateway not appearing on frontend
1. Check if gateway is enabled in admin panel
2. Check if `enabled` and `is_active` flags are both true in database
3. Clear cache: `php artisan config:clear && php artisan view:clear`

### Payment failing
1. Check credentials are correct in admin panel
2. Verify callback URLs are correctly configured in provider dashboard
3. Check Laravel logs: `storage/logs/laravel.log`
4. Ensure SSL is enabled for production webhooks

### M-Pesa currency conversion
M-Pesa only processes KES. The system automatically converts other currencies using the exchange rate from settings or a default rate of 129 KES per USD.
