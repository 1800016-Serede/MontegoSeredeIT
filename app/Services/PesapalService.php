<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * PesapalService — Pesapal v3 REST API
 *
 * Required .env keys:
 *   PESAPAL_CONSUMER_KEY=
 *   PESAPAL_CONSUMER_SECRET=
 *   PESAPAL_ENVIRONMENT=sandbox        # or "production"
 *   PESAPAL_IPN_ID=                    # set after running registerIpn() once
 *   PESAPAL_CALLBACK_URL=              # e.g. https://yoursite.com/pesapal/callback
 *
 * Required config/services.php entry:
 *   'pesapal' => [
 *       'consumer_key'    => env('PESAPAL_CONSUMER_KEY'),
 *       'consumer_secret' => env('PESAPAL_CONSUMER_SECRET'),
 *       'environment'     => env('PESAPAL_ENVIRONMENT', 'sandbox'),
 *       'ipn_id'          => env('PESAPAL_IPN_ID'),
 *       'callback_url'    => env('PESAPAL_CALLBACK_URL'),
 *   ],
 */
class PesapalService
{
    protected string $consumerKey;
    protected string $consumerSecret;
    protected string $callbackUrl;
    protected string $environment;
    protected string $ipnId;

    public function __construct()
    {
        // config() returns null when a key is missing; fall back to env() directly
        // so the typed string properties are always assigned a string.
        $this->consumerKey    = (string) (config('services.pesapal.consumer_key')    ?? env('PESAPAL_CONSUMER_KEY',    ''));
        $this->consumerSecret = (string) (config('services.pesapal.consumer_secret') ?? env('PESAPAL_CONSUMER_SECRET', ''));
        $this->callbackUrl    = (string) (config('services.pesapal.callback_url')    ?? env('PESAPAL_CALLBACK_URL',    ''));
        $this->environment    = (string) (config('services.pesapal.environment')     ?? env('PESAPAL_ENVIRONMENT',     'sandbox'));
        $this->ipnId          = (string) (config('services.pesapal.ipn_id')          ?? env('PESAPAL_IPN_ID',          ''));

        // Warn early in non-production so misconfiguration is obvious in logs
        if (empty($this->consumerKey) || empty($this->consumerSecret)) {
            \Illuminate\Support\Facades\Log::warning('PesapalService: PESAPAL_CONSUMER_KEY or PESAPAL_CONSUMER_SECRET is not set.');
        }
    }

    /* ─────────────────────────────────────────────────────────────
     | API base URL
     |────────────────────────────────────────────────────────────*/
    protected function apiBase(): string
    {
        return $this->environment === 'production'
            ? 'https://pay.pesapal.com/v3'
            : 'https://cybqa.pesapal.com/pesapalv3';
    }

    /* ─────────────────────────────────────────────────────────────
     | Step 1 — Bearer token (cached for 4 minutes; tokens last 5)
     |────────────────────────────────────────────────────────────*/
    public function getToken(): string
    {
        return Cache::remember('pesapal_token_' . $this->environment, 240, function () {
            $response = Http::withHeaders(['Accept' => 'application/json'])
                ->post($this->apiBase() . '/api/Auth/RequestToken', [
                    'consumer_key'    => $this->consumerKey,
                    'consumer_secret' => $this->consumerSecret,
                ]);

            if ($response->failed()) {
                Log::error('Pesapal auth failed', ['body' => $response->body()]);
                throw new \RuntimeException('Pesapal authentication failed: ' . $response->body());
            }

            $responseJson = $response->json();

            if (!empty($responseJson['error'])) {
                $errCode = $responseJson['error']['code'] ?? 'unknown_error';
                $errMsg  = $responseJson['error']['message'] ?? json_encode($responseJson['error']);

                throw new \RuntimeException('Pesapal authentication error: ' . $errCode . ' - ' . $errMsg);
            }

            $token = $responseJson['token'] ?? null;

            if (empty($token)) {
                throw new \RuntimeException('Pesapal returned empty token. Check your consumer key/secret.');
            }

            return $token;
        });
    }

    /* ─────────────────────────────────────────────────────────────
     | Step 2 — Register IPN URL (run once; store result in .env)
     |
     | Call this from a one-off artisan command or tinker:
     |   app(PesapalService::class)->registerIpn(route('pesapal.ipn'));
     |   // Copy the returned ipn_id into PESAPAL_IPN_ID in .env
     |────────────────────────────────────────────────────────────*/
    public function registerIpn(string $ipnUrl): array
    {
        $token = $this->getToken();

        $response = Http::withToken($token)
            ->withHeaders(['Accept' => 'application/json'])
            ->post($this->apiBase() . '/api/URLSetup/RegisterIPN', [
                'url'                    => $ipnUrl,
                'ipn_notification_type'  => 'GET',
            ]);

        if ($response->failed()) {
            Log::error('Pesapal IPN registration failed', ['body' => $response->body()]);
            throw new \RuntimeException('Pesapal IPN registration failed: ' . $response->body());
        }

        return $response->json(); // ['url' => ..., 'ipn_id' => ..., 'status' => ...]
    }

    /* ─────────────────────────────────────────────────────────────
     | Step 3 — Submit order → get redirect/iframe URL
     |
     | $data keys:
     |   amount        (required) float
     |   currency      (optional) default 'KES'
     |   description   (optional) string
     |   merchant_ref  (required) unique order/booking reference
     |   callback_url  (optional) overrides config default
     |   first_name    (optional)
     |   last_name     (optional)
     |   email         (optional)
     |   phone         (optional)
     |
     | Returns: ['order_tracking_id' => ..., 'redirect_url' => ...]
     |────────────────────────────────────────────────────────────*/
    public function submitOrder(array $data): array
    {
        $token = $this->getToken();

        if (empty($this->ipnId)) {
            throw new \RuntimeException(
                'PESAPAL_IPN_ID is not set. Run PesapalService::registerIpn() once and store the returned ipn_id.'
            );
        }

        $payload = [
            'id'               => $data['merchant_ref'] ?? ('ORD-' . strtoupper(Str::random(8))),
            'currency'         => $data['currency'] ?? 'KES',
            'amount'           => (float) ($data['amount'] ?? 0),
            'description'      => $data['description'] ?? 'Payment',
            'callback_url'     => $data['callback_url'] ?? $this->callbackUrl,
            'notification_id'  => $this->ipnId,
            'billing_address'  => [
                'email_address' => $data['email']      ?? '',
                'phone_number'  => $data['phone']      ?? '',
                'first_name'    => $data['first_name'] ?? '',
                'last_name'     => $data['last_name']  ?? '',
            ],
        ];

        $response = Http::withToken($token)
            ->withHeaders(['Accept' => 'application/json'])
            ->post($this->apiBase() . '/api/Transactions/SubmitOrderRequest', $payload);

        if ($response->failed()) {
            Log::error('Pesapal order submission failed', [
                'payload' => $payload,
                'body'    => $response->body(),
            ]);
            throw new \RuntimeException('Pesapal order submission failed: ' . $response->body());
        }

        $json = $response->json();

        // Pesapal returns error info inside a 200 response sometimes
        if (!empty($json['error'])) {
            Log::error('Pesapal order error in response', $json);
            throw new \RuntimeException('Pesapal error: ' . ($json['error']['message'] ?? json_encode($json['error'])));
        }

        Log::info('Pesapal order submitted', [
            'merchant_ref'      => $payload['id'],
            'order_tracking_id' => $json['order_tracking_id'] ?? null,
            'redirect_url'      => $json['redirect_url'] ?? null,
        ]);

        return [
            'order_tracking_id' => $json['order_tracking_id'] ?? null,
            'redirect_url'      => $json['redirect_url'] ?? null,   // ← load this in iframe
            'merchant_ref'      => $payload['id'],
        ];
    }

    /* ─────────────────────────────────────────────────────────────
     | Step 4 — Query transaction status (for IPN / callback verify)
     |
     | Pass the order_tracking_id that Pesapal returned in submitOrder,
     | or that arrives in the IPN/callback query string.
     |
     | Returns Pesapal's status object, e.g.:
     |   payment_method, amount, created_date, confirmation_code,
     |   payment_status_description ('Completed', 'Failed', 'Invalid', 'Pending')
     |────────────────────────────────────────────────────────────*/
    public function getTransactionStatus(string $orderTrackingId): array
    {
        $token = $this->getToken();

        $response = Http::withToken($token)
            ->withHeaders(['Accept' => 'application/json'])
            ->get($this->apiBase() . '/api/Transactions/GetTransactionStatus', [
                'orderTrackingId' => $orderTrackingId,
            ]);

        if ($response->failed()) {
            Log::error('Pesapal status query failed', [
                'orderTrackingId' => $orderTrackingId,
                'body'            => $response->body(),
            ]);
            throw new \RuntimeException('Pesapal status query failed: ' . $response->body());
        }

        return $response->json();
    }

    /* ─────────────────────────────────────────────────────────────
     | Helper — is a status response a successful payment?
     |────────────────────────────────────────────────────────────*/
    public function isCompleted(array $statusResponse): bool
    {
        return strtolower($statusResponse['payment_status_description'] ?? '') === 'completed';
    }
}