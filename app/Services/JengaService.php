<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Equity Bank / Finserve Jenga API Service
 *
 * Docs: https://developer.jengahq.io/
 *
 * Auth:   POST {base}/authentication/api/v3/authenticate/merchant
 * STK:    POST {base}/v3-apis/payment-api/v3.0/stkussdpush/initiate
 * Status: GET  {base}/api-checkout/mpesa-stk-push/v3.0/status/order/{ref}
 */
class JengaService
{
    protected string $apiKey;
    protected string $merchantCode;
    protected string $consumerSecret;
    protected string $privateKey;
    protected string $accountNumber;   // Equity account to credit on payment
    protected string $merchantName;
    protected string $environment;
    protected string $currency;
    protected string $countryCode;
    protected string $baseUrl;

    const SANDBOX_URL    = 'https://uat.finserve.africa';
    const PRODUCTION_URL = 'https://api.finserve.africa';

    public function __construct()
    {
        $this->apiKey         = (string) $this->getSetting('api_key',         env('JENGA_API_KEY', ''));
        $this->merchantCode   = (string) $this->getSetting('merchant_code',   env('JENGA_MERCHANT_CODE', ''));
        $this->consumerSecret = (string) $this->getSetting('consumer_secret', env('JENGA_CONSUMER_SECRET', ''));
        $this->privateKey     = (string) $this->getSetting('private_key',     env('JENGA_PRIVATE_KEY', ''));
        $this->accountNumber  = (string) $this->getSetting('account_number',  env('JENGA_ACCOUNT_NUMBER', ''));
        $this->merchantName   = (string) $this->getSetting('merchant_name',   env('JENGA_MERCHANT_NAME', 'Miles Montego Vacations'));
        $this->environment    = (string) $this->getSetting('environment',    env('JENGA_ENVIRONMENT', 'sandbox'));
        $this->currency       = (string) $this->getSetting('currency',        env('JENGA_CURRENCY', 'KES'));
        $this->countryCode    = (string) $this->getSetting('country_code',    env('JENGA_COUNTRY_CODE', 'KE'));

        $this->baseUrl = $this->environment === 'production'
            ? self::PRODUCTION_URL
            : self::SANDBOX_URL;
    }

    /**
     * Config: DB first, env fallback
     */
    protected function getSetting(string $key, $default = null)
    {
        try {
            $gw = \App\Models\PaymentGateway::where('name', 'jenga')->first();
            if ($gw) {
                $settings = $gw->settings ?? $gw->config ?? [];
                if (isset($settings[$key]) && $settings[$key] !== '') {
                    return $settings[$key];
                }
            }
        } catch (\Throwable $e) {
            // DB not ready/accessible
        }
        return $default;
    }

    /**
     * Authentication — Bearer token
     * Endpoint: POST /authentication/api/v3/authenticate/merchant
     */
    public function getAccessToken(): string
    {
        $cacheKey = 'jenga_token_' . md5($this->apiKey . $this->merchantCode);

        return Cache::remember($cacheKey, 3000, function () {
            $url = $this->baseUrl . '/authentication/api/v3/authenticate/merchant';

            $response = Http::timeout(15)->withHeaders([
                'Api-Key'      => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($url, [
                'merchantCode'   => $this->merchantCode,
                'consumerSecret' => $this->consumerSecret ?: $this->apiKey,
            ]);

            Log::info('Jenga auth response', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            if ($response->successful()) {
                $token = $response->json('accessToken')
                    ?? $response->json('access_token')
                    ?? $response->json('token');

                if ($token) {
                    return $token;
                }
            }

            throw new \Exception(
                'Jenga auth failed [' . $response->status() . ']: ' . $response->body()
            );
        });
    }

    /**
     * RSA signature generation
     */
    protected function generateSignature(string $data): string
    {
        $pem = $this->resolvePrivateKey();

        if (empty($pem)) {
            throw new \Exception('Jenga private key is not configured.');
        }

        $key = openssl_pkey_get_private($pem);
        if (!$key) {
            throw new \Exception('Invalid Jenga private key: ' . openssl_error_string());
        }

        openssl_sign($data, $signature, $key, OPENSSL_ALGO_SHA256);

        return base64_encode($signature);
    }

    /**
     * Resolve private key string from file structure or variables
     */
    protected function resolvePrivateKey(): string
    {
        $value = $this->privateKey;

        if (str_contains($value, '-----BEGIN')) {
            return str_replace('\n', "\n", $value);
        }

        if (!empty($value) && str_starts_with($value, '/') && file_exists($value)) {
            return $this->normalizeKeyFile(file_get_contents($value));
        }

        if (!empty($value)) {
            $storagePath = storage_path($value);
            if (file_exists($storagePath)) {
                return $this->normalizeKeyFile(file_get_contents($storagePath));
            }
            $basePath = base_path($value);
            if (file_exists($basePath)) {
                return $this->normalizeKeyFile(file_get_contents($basePath));
            }
        }

        $defaultPath = storage_path('jenga/private.pem');
        if (file_exists($defaultPath)) {
            return $this->normalizeKeyFile(file_get_contents($defaultPath));
        }

        return '';
    }

    protected function normalizeKeyFile(string $content): string
    {
        $content = str_replace("\r\n", "\n", $content);
        return trim($content);
    }

    /**
     * STK / USSD Push (M-Pesa via Jenga)
     * Endpoint: POST /v3-apis/payment-api/v3.0/stkussdpush/initiate
     */
    public function stkPush(
        string $phone,
        float  $amount,
        string $bookingRef,
        string $description = 'Flight Ticket'
    ): array {
        $token    = $this->getAccessToken();
        $phone    = $this->formatPhone($phone);
        $currency = $this->currency;
        $date     = now()->format('Y-m-d');
        $telco    = 'Safaricom';

        $paymentRef = $this->shortRef($bookingRef);

        // Official signature logic: accountNumber + ref + mobileNumber + telco + amount + currency
        $sigData = $this->accountNumber
                 . $paymentRef
                 . $phone
                 . $telco
                 . number_format($amount, 2, '.', '')
                 . $currency;

        $signature = $this->generateSignature($sigData);

        // Fixed: Removed 'bankCode' parameter completely to meet the required JSON schema schema
        $payload = [
            'merchant' => [
                'accountNumber' => $this->accountNumber,
                'countryCode'   => $this->countryCode,
                'name'          => $this->merchantName,
            ],
            'payment' => [
                'ref'          => $paymentRef,
                'amount'       => number_format($amount, 2, '.', ''),
                'currency'     => $currency,
                'telco'        => $telco,
                'mobileNumber' => $phone,
                'date'         => $date,
                'callBackUrl'  => config('services.jenga.callback_url')
                                 ?: env('JENGA_CALLBACK_URL')
                                 ?: 'https://milesmontego.com/payments/events/jenga/callback',
                'pushType'     => 'STK',
            ],
        ];

        $url = $this->baseUrl . '/v3-apis/payment-api/v3.0/stkussdpush/initiate';

        // Optimized timeout down to a predictable 30s limit
        $response = Http::timeout(30)->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Signature'     => $signature,
            'Content-Type'  => 'application/json',
        ])->post($url, $payload);

        Log::info('Jenga STK push invocation', [
            'booking_ref' => $bookingRef,
            'payment_ref' => $paymentRef,
            'status'      => $response->status(),
            'response'    => $response->json(),
        ]);

        if (!$response->successful()) {
            throw new \Exception(
                'Jenga STK push connection failure [' . $response->status() . ']: ' . $response->body()
            );
        }

        $body = $response->json() ?? [];

        if (isset($body['code']) && $body['code'] === 106201) {
            throw new \Exception('Jenga STK push rejected: ' . ($body['message'] ?? 'Validation failure'));
        }

        $body['_payment_ref'] = $paymentRef;

        return $body;
    }

    /**
     * Query transaction status
     */
    public function queryStatus(string $paymentRef): array
    {
        $token = $this->getAccessToken();
        $url = $this->baseUrl . '/api-checkout/mpesa-stk-push/v3.0/status/order/' . $paymentRef;

        $response = Http::timeout(20)->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Content-Type'  => 'application/json',
        ])->get($url);

        return $response->json() ?? [];
    }

    /**
     * Verify callback data properties
     */
    public function verifyCallback(array $payload, string $signature): bool
    {
        return !empty($payload['transactionReference'])
            || !empty($payload['reference'])
            || !empty($payload['orderReference']);
    }

    public function shortRef(string $bookingRef): string
    {
        $clean = preg_replace('/[^A-Z0-9]/i', '', strtoupper($bookingRef));
        return substr($clean, -6);
    }

    protected function formatPhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }
        return $phone;
    }

    public function isConfigured(): bool
    {
        return !empty($this->apiKey)
            && !empty($this->merchantCode)
            && !empty($this->accountNumber)
            && !empty($this->resolvePrivateKey());
    }
}