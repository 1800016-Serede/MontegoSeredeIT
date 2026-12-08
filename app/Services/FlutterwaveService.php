<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FlutterwaveService
{
    protected string $baseUrl;
    protected string $secretKey;
    protected string $publicKey;
    protected string $encryptionKey;

    public function __construct()
    {
        // Cast to string: a missing key must leave the gateway unconfigured,
        // not throw a TypeError while the container builds this service.
        $this->secretKey = (string) $this->getConfig('secret_key');
        $this->publicKey = (string) $this->getConfig('public_key');
        $this->encryptionKey = (string) $this->getConfig('encryption_key');

        $environment = (string) $this->getConfig('environment', 'sandbox');
        $this->baseUrl = $environment === 'production' 
            ? 'https://api.flutterwave.com/v3'
            : 'https://api.flutterwave.com/v3'; // Flutterwave uses same URL for both
    }

    /**
     * Get config from database or env
     */
    protected function getConfig(string $key, $default = null)
    {
        // Try database first
        $gateway = \App\Models\PaymentGateway::where('name', 'flutterwave')->first();
        if ($gateway) {
            $settings = $gateway->settings ?? $gateway->config ?? [];
            if (isset($settings[$key])) {
                return $settings[$key];
            }
        }
        
        // Fall back to env
        $envMap = [
            'public_key' => 'FLUTTERWAVE_PUBLIC_KEY',
            'secret_key' => 'FLUTTERWAVE_SECRET_KEY',
            'encryption_key' => 'FLUTTERWAVE_ENCRYPTION_KEY',
            'environment' => 'FLUTTERWAVE_ENVIRONMENT',
        ];
        
        return env($envMap[$key] ?? '', $default);
    }

    /**
     * Initialize a payment
     */
    public function initializePayment(array $data): array
    {
        $payload = [
            'tx_ref' => $data['reference'] ?? 'FLW-' . uniqid(),
            'amount' => $data['amount'],
            'currency' => $data['currency'] ?? 'USD',
            'redirect_url' => $data['redirect_url'] ?? url('/payment/flutterwave/callback'),
            'payment_options' => $data['payment_options'] ?? 'card,mobilemoney,ussd,banktransfer',
            'meta' => [
                'booking_id' => $data['booking_id'] ?? null,
                'booking_type' => $data['booking_type'] ?? null,
            ],
            'customer' => [
                'email' => $data['email'],
                'phonenumber' => $data['phone'] ?? null,
                'name' => $data['name'] ?? null,
            ],
            'customizations' => [
                'title' => $data['title'] ?? 'MilesTour Payment',
                'description' => $data['description'] ?? 'Payment for booking',
                'logo' => $data['logo'] ?? url('/build/img/logo.png'),
            ],
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/payments', $payload);

            $result = $response->json();

            if ($response->successful() && ($result['status'] ?? '') === 'success') {
                return [
                    'success' => true,
                    'payment_link' => $result['data']['link'] ?? null,
                    'tx_ref' => $payload['tx_ref'],
                ];
            }

            Log::error('Flutterwave payment initialization failed', [
                'response' => $result,
                'payload' => $payload,
            ]);

            return [
                'success' => false,
                'message' => $result['message'] ?? 'Payment initialization failed',
            ];
        } catch (\Exception $e) {
            Log::error('Flutterwave payment error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Connection error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Verify a payment
     */
    public function verifyPayment(string $transactionId): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
            ])->get($this->baseUrl . '/transactions/' . $transactionId . '/verify');

            $result = $response->json();

            if ($response->successful() && ($result['status'] ?? '') === 'success') {
                $data = $result['data'] ?? [];
                
                return [
                    'success' => true,
                    'status' => $data['status'] ?? 'unknown',
                    'amount' => $data['amount'] ?? 0,
                    'currency' => $data['currency'] ?? 'USD',
                    'tx_ref' => $data['tx_ref'] ?? null,
                    'flw_ref' => $data['flw_ref'] ?? null,
                    'payment_type' => $data['payment_type'] ?? null,
                ];
            }

            return [
                'success' => false,
                'message' => $result['message'] ?? 'Verification failed',
            ];
        } catch (\Exception $e) {
            Log::error('Flutterwave verification error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Verification error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Verify payment by tx_ref
     */
    public function verifyByTxRef(string $txRef): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
            ])->get($this->baseUrl . '/transactions', [
                'tx_ref' => $txRef,
            ]);

            $result = $response->json();

            if ($response->successful() && ($result['status'] ?? '') === 'success') {
                $data = $result['data'][0] ?? [];
                
                return [
                    'success' => true,
                    'status' => $data['status'] ?? 'unknown',
                    'amount' => $data['amount'] ?? 0,
                    'currency' => $data['currency'] ?? 'USD',
                    'tx_ref' => $data['tx_ref'] ?? null,
                    'flw_ref' => $data['flw_ref'] ?? null,
                    'transaction_id' => $data['id'] ?? null,
                    'payment_type' => $data['payment_type'] ?? null,
                ];
            }

            return [
                'success' => false,
                'message' => $result['message'] ?? 'Transaction not found',
            ];
        } catch (\Exception $e) {
            Log::error('Flutterwave tx_ref verification error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Verification error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Mobile Money Payment (for M-Pesa Kenya, Ghana MoMo, etc.)
     */
    public function initiateMobileMoneyPayment(array $data): array
    {
        $payload = [
            'tx_ref' => $data['reference'] ?? 'FLW-MM-' . uniqid(),
            'amount' => $data['amount'],
            'currency' => $data['currency'] ?? 'KES',
            'email' => $data['email'],
            'phone_number' => $data['phone'],
            'fullname' => $data['name'] ?? '',
        ];

        $endpoint = '/charges?type=mpesa'; // Default to M-Pesa Kenya
        
        // Adjust endpoint based on country/currency
        if (in_array($data['currency'] ?? '', ['GHS'])) {
            $endpoint = '/charges?type=mobile_money_ghana';
        } elseif (in_array($data['currency'] ?? '', ['UGX'])) {
            $endpoint = '/charges?type=mobile_money_uganda';
        } elseif (in_array($data['currency'] ?? '', ['TZS'])) {
            $endpoint = '/charges?type=mobile_money_tanzania';
        } elseif (in_array($data['currency'] ?? '', ['RWF'])) {
            $endpoint = '/charges?type=mobile_money_rwanda';
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . $endpoint, $payload);

            $result = $response->json();

            if ($response->successful() && ($result['status'] ?? '') === 'success') {
                return [
                    'success' => true,
                    'message' => $result['message'] ?? 'STK Push sent',
                    'tx_ref' => $payload['tx_ref'],
                    'flw_ref' => $result['data']['flw_ref'] ?? null,
                ];
            }

            return [
                'success' => false,
                'message' => $result['message'] ?? 'Mobile money payment failed',
            ];
        } catch (\Exception $e) {
            Log::error('Flutterwave mobile money error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Connection error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get public key for frontend
     */
    public function getPublicKey(): string
    {
        return $this->publicKey;
    }

    /**
     * Check if Flutterwave is configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->secretKey) && !empty($this->publicKey);
    }
}
