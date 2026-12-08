<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class MpesaService
{
    protected $consumerKey;
    protected $consumerSecret;
    protected $shortcode;
    protected $partyB;
    protected $passkey;
    protected $callbackUrl;
    protected $environment;
    protected $baseUrl;
    protected $transactionType;

    public function __construct()
    {
        $this->consumerKey = config('services.mpesa.consumer_key');
        $this->consumerSecret = config('services.mpesa.consumer_secret');
        $this->shortcode = config('services.mpesa.shortcode');
        $this->partyB = config('services.mpesa.party_b', $this->shortcode);
        $this->passkey = config('services.mpesa.passkey');
        $this->callbackUrl = config('services.mpesa.callback_url');
        $this->environment = config('services.mpesa.environment', 'sandbox');
        $this->transactionType = config('services.mpesa.transaction_type', 'CustomerBuyGoodsOnline');
        
        $this->baseUrl = $this->environment === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    /**
     * Get OAuth access token
     */
    public function getAccessToken()
    {
        $cacheKey = 'mpesa_access_token';
        
        return Cache::remember($cacheKey, 3500, function () {
            $credentials = base64_encode($this->consumerKey . ':' . $this->consumerSecret);
            
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . $credentials,
            ])->timeout(30)->get($this->baseUrl . '/oauth/v1/generate?grant_type=client_credentials');

            $body = $response->body();
            $json = $response->json() ?? [];

            Log::info('M-Pesa OAuth Response', ['status' => $response->status(), 'response' => $json, 'raw' => $body]);

            if ($response->successful()) {
                return $json['access_token'] ?? $response->json('access_token');
            }

            Log::error('M-Pesa OAuth failed', ['status' => $response->status(), 'response' => $json, 'raw' => $body]);
            throw new \Exception('Failed to get M-Pesa access token: HTTP ' . $response->status());
        });
    }

    /**
     * Generate password for STK Push
     */
    protected function generatePassword()
    {
        $timestamp = date('YmdHis');
        $password = base64_encode($this->shortcode . $this->passkey . $timestamp);
        
        return [
            'password' => $password,
            'timestamp' => $timestamp,
        ];
    }

    /**
     * Initiate STK Push (Lipa Na M-Pesa Online)
     */
    public function stkPush($phone, $amount, $accountReference, $description = 'Payment', ?string $callbackUrl = null)
    {
        try {
            $accessToken = $this->getAccessToken();
            $passwordData = $this->generatePassword();
            
            // Format phone number (ensure 254 format)
            $phone = $this->formatPhoneNumber($phone);
            
            $payload = [
                'BusinessShortCode' => $this->shortcode,
                'Password' => $passwordData['password'],
                'Timestamp' => $passwordData['timestamp'],
                'TransactionType' => $this->transactionType,
                'Amount' => (int) $amount,
                'PartyA' => $phone,
                'PartyB' => $this->partyB,
                'PhoneNumber' => $phone,
                'CallBackURL' => $callbackUrl ?: $this->callbackUrl,
                'AccountReference' => substr($accountReference, 0, 12),
                'TransactionDesc' => substr($description, 0, 13),
            ];
            
            Log::info('M-Pesa STK Push Request', ['phone' => $phone, 'amount' => $amount, 'reference' => $accountReference]);
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->baseUrl . '/mpesa/stkpush/v1/processrequest', $payload);

            $body = $response->body();
            $result = $response->json() ?? [];

            Log::info('M-Pesa STK Push Response', ['status' => $response->status(), 'response' => $result, 'raw' => $body]);
            
            if (isset($result['ResponseCode']) && $result['ResponseCode'] === '0') {
                return [
                    'success' => true,
                    'checkout_request_id' => $result['CheckoutRequestID'],
                    'merchant_request_id' => $result['MerchantRequestID'],
                    'response_description' => $result['ResponseDescription'] ?? 'Success',
                ];
            }
            
            return [
                'success' => false,
                'message' => $result['errorMessage'] ?? $result['ResponseDescription'] ?? 'STK Push failed',
                'error_code' => $result['errorCode'] ?? $result['ResponseCode'] ?? null,
            ];
            
        } catch (\Exception $e) {
            Log::error('M-Pesa STK Push Error', ['error' => $e->getMessage()]);
            
            return [
                'success' => false,
                'message' => 'Service error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Query STK Push status
     */
    public function stkQuery($checkoutRequestId)
    {
        try {
            $accessToken = $this->getAccessToken();
            $passwordData = $this->generatePassword();
            
            $payload = [
                'BusinessShortCode' => $this->shortcode,
                'Password' => $passwordData['password'],
                'Timestamp' => $passwordData['timestamp'],
                'CheckoutRequestID' => $checkoutRequestId,
            ];
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->baseUrl . '/mpesa/stkpushquery/v1/query', $payload);

            $body = $response->body();
            $result = $response->json() ?? [];

            Log::info('M-Pesa STK Query Response', ['checkout_id' => $checkoutRequestId, 'status' => $response->status(), 'response' => $result, 'raw' => $body]);
            
            // Response code 0 means successful transaction
            if (isset($result['ResultCode'])) {
                $resultCode = $result['ResultCode'];
                
                if ($resultCode === '0' || $resultCode === 0) {
                    return [
                        'success' => true,
                        'status' => 'completed',
                        'message' => 'Payment successful',
                        'transaction_id' => $result['MpesaReceiptNumber'] ?? null,
                    ];
                } elseif ($resultCode === '1032') {
                    return [
                        'success' => false,
                        'status' => 'cancelled',
                        'message' => 'Transaction cancelled by user',
                    ];
                } elseif ($resultCode === '1037') {
                    return [
                        'success' => false,
                        'status' => 'timeout',
                        'message' => 'Transaction timed out',
                    ];
                } elseif ($resultCode === '1') {
                    return [
                        'success' => false,
                        'status' => 'failed',
                        'message' => 'Insufficient balance',
                    ];
                } else {
                    return [
                        'success' => false,
                        'status' => 'failed',
                        'message' => $result['ResultDesc'] ?? 'Transaction failed',
                    ];
                }
            }
            
            // If no ResultCode, transaction might still be pending
            if (isset($result['ResponseCode']) && $result['ResponseCode'] === '0') {
                return [
                    'success' => true,
                    'status' => 'pending',
                    'message' => 'Transaction is being processed',
                ];
            }
            
            return [
                'success' => false,
                'status' => 'unknown',
                'message' => $result['errorMessage'] ?? 'Could not determine transaction status',
            ];
            
        } catch (\Exception $e) {
            Log::error('M-Pesa STK Query Error', ['error' => $e->getMessage()]);
            
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'Service error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Format phone number to 254 format
     */
    protected function formatPhoneNumber($phone)
    {
        // Remove any non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // If starts with 0, replace with 254
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }
        
        // If starts with +, remove it
        if (str_starts_with($phone, '+')) {
            $phone = substr($phone, 1);
        }
        
        // If doesn't start with 254, add it
        if (!str_starts_with($phone, '254')) {
            $phone = '254' . $phone;
        }
        
        return $phone;
    }

    /**
     * Process callback from M-Pesa
     */
    public function processCallback($callbackData)
    {
        try {
            Log::info('M-Pesa Callback Received', ['data' => $callbackData]);
            
            $body = $callbackData['Body']['stkCallback'] ?? null;
            
            if (!$body) {
                Log::error('M-Pesa Callback: Invalid body');
                return ['success' => false, 'message' => 'Invalid callback data'];
            }
            
            $merchantRequestId = $body['MerchantRequestID'] ?? null;
            $checkoutRequestId = $body['CheckoutRequestID'] ?? null;
            $resultCode = $body['ResultCode'] ?? null;
            $resultDesc = $body['ResultDesc'] ?? '';
            
            if ($resultCode === 0 || $resultCode === '0') {
                // Successful transaction
                $callbackMetadata = $body['CallbackMetadata']['Item'] ?? [];
                $metadata = [];
                
                foreach ($callbackMetadata as $item) {
                    $metadata[$item['Name']] = $item['Value'] ?? null;
                }
                
                return [
                    'success' => true,
                    'status' => 'completed',
                    'checkout_request_id' => $checkoutRequestId,
                    'merchant_request_id' => $merchantRequestId,
                    'amount' => $metadata['Amount'] ?? null,
                    'transaction_id' => $metadata['MpesaReceiptNumber'] ?? null,
                    'phone' => $metadata['PhoneNumber'] ?? null,
                    'transaction_date' => $metadata['TransactionDate'] ?? null,
                ];
            }
            
            return [
                'success' => false,
                'status' => 'failed',
                'checkout_request_id' => $checkoutRequestId,
                'message' => $resultDesc,
                'result_code' => $resultCode,
            ];
            
        } catch (\Exception $e) {
            Log::error('M-Pesa Callback Processing Error', ['error' => $e->getMessage()]);
            
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
