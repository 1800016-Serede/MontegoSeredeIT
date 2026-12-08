<?php

namespace App\Console\Commands;

use App\Services\JengaService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestJengaConnection extends Command
{
    protected $signature   = 'jenga:test {--phone=254712345678 : Test phone number} {--amount=10 : Test amount}';
    protected $description = 'Test Jenga API connection step by step';

    public function handle(): int
    {
        $service = new JengaService();

        $this->info('');
        $this->info('═══════════════════════════════════════');
        $this->info('  Jenga API Connection Diagnostic');
        $this->info('═══════════════════════════════════════');

        // ── Step 1: Config check ──────────────────────────
        $this->info('');
        $this->info('STEP 1: Configuration');

        $apiKey         = config('services.jenga.api_key')        ?: env('JENGA_API_KEY');
        $consumerSecret = config('services.jenga.consumer_secret') ?: env('JENGA_CONSUMER_SECRET');
        $merchantCode   = config('services.jenga.merchant_code')   ?: env('JENGA_MERCHANT_CODE');
        $accountNumber  = config('services.jenga.account_number')  ?: env('JENGA_ACCOUNT_NUMBER');
        $bankCode       = config('services.jenga.bank_code')       ?: env('JENGA_BANK_CODE');
        $merchantName   = config('services.jenga.merchant_name')   ?: env('JENGA_MERCHANT_NAME');
        $environment    = config('services.jenga.environment')     ?: env('JENGA_ENVIRONMENT', 'sandbox');
        $privateKey     = config('services.jenga.private_key')     ?: env('JENGA_PRIVATE_KEY');
        $callbackUrl    = config('services.jenga.callback_url')    ?: env('JENGA_CALLBACK_URL');

        $this->line('  API Key:         ' . ($apiKey         ? substr($apiKey, 0, 8)         . '...' : '❌ MISSING'));
        $this->line('  Consumer Secret: ' . ($consumerSecret ? substr($consumerSecret, 0, 8) . '...' : '❌ MISSING'));
        $this->line('  Merchant Code:   ' . ($merchantCode   ?: '❌ MISSING'));
        $this->line('  Account Number:  ' . ($accountNumber  ?: '❌ MISSING'));
        $this->line('  Bank Code:       ' . ($bankCode       ?: '❌ MISSING'));
        $this->line('  Merchant Name:   ' . ($merchantName   ?: '❌ MISSING'));
        $this->line('  Environment:     ' . $environment);

        // Resolve private key (inline, path, or storage file)
        $resolvedKey = '';
        if (!empty($privateKey)) {
            if (str_contains($privateKey, '-----BEGIN')) {
                $resolvedKey = str_replace('\n', "\n", $privateKey);
                $this->line('  Private Key:     ✓ inline PEM (' . strlen($resolvedKey) . ' chars)');
            } elseif (file_exists($privateKey)) {
                $resolvedKey = $this->normalizeKey(file_get_contents($privateKey));
                $this->line('  Private Key:     ✓ file: ' . $privateKey);
            } else {
                $this->line('  Private Key:     ❌ value set but not a PEM and file not found: ' . $privateKey);
            }
        } else {
            $storagePath = storage_path('jenga/private.pem');
            if (file_exists($storagePath)) {
                $resolvedKey = $this->normalizeKey(file_get_contents($storagePath));
                $this->line('  Private Key:     ✓ storage/jenga/private.pem');
            } else {
                $this->line('  Private Key:     ❌ MISSING (set JENGA_PRIVATE_KEY or place at storage/jenga/private.pem)');
            }
        }

        $this->line('  Callback URL:    ' . ($callbackUrl    ?: '❌ MISSING'));

        $baseUrl = $environment === 'production'
            ? 'https://api.finserve.africa'
            : 'https://uat.finserve.africa';
        $this->line('  Base URL:        ' . $baseUrl);

        if ($environment !== 'production') {
            $this->warn('  ⚠ Environment is "' . $environment . '" — using sandbox URL. Set JENGA_ENVIRONMENT=production for live.');
        }

        if (!$apiKey || !$merchantCode || !$accountNumber) {
            $this->error('  ✗ Missing required credentials (api_key, merchant_code, account_number). Aborting.');
            return 1;
        }
        if (empty($resolvedKey)) {
            $this->error('  ✗ Private key not resolved. Aborting.');
            return 1;
        }
        $this->info('  ✓ All credentials present');

        // ── Step 2: DNS / network reachability ───────────
        $this->info('');
        $this->info('STEP 2: Network reachability');
        $host = parse_url($baseUrl, PHP_URL_HOST);
        $ip   = gethostbyname($host);
        if ($ip === $host) {
            $this->error("  ✗ Cannot resolve DNS for {$host}");
            $this->warn('    → Your server cannot reach the Jenga API. Check firewall/outbound rules.');
            return 1;
        }
        $this->info("  ✓ DNS resolved: {$host} → {$ip}");

        // ── Step 3: Authentication ────────────────────────
        $this->info('');
        $this->info('STEP 3: Authentication');
        $authUrl = $baseUrl . '/authentication/api/v3/authenticate/merchant';
        $this->line('  POST ' . $authUrl);
        $this->line('  Sending merchantCode: ' . $merchantCode);
        $this->line('  Sending consumerSecret: ' . substr($consumerSecret, 0, 8) . '... (len=' . strlen($consumerSecret) . ')');
        $this->line('  Api-Key header: ' . substr($apiKey, 0, 8) . '... (len=' . strlen($apiKey) . ')');

        try {
            $authResponse = Http::timeout(15)->withHeaders([
                'Api-Key'      => $apiKey,
                'Content-Type' => 'application/json',
            ])->post($authUrl, [
                'merchantCode'   => $merchantCode,
                'consumerSecret' => $consumerSecret ?: $apiKey,
            ]);

            $this->line('  HTTP Status: ' . $authResponse->status());
            $this->line('  Response:    ' . $authResponse->body());

            if (!$authResponse->successful()) {
                $this->error('  ✗ Authentication failed with consumerSecret');
                $this->warn('  → Trying with API key as consumerSecret...');

                // Some Jenga accounts use the API key as the consumer secret
                $authResponse2 = Http::timeout(15)->withHeaders([
                    'Api-Key'      => $apiKey,
                    'Content-Type' => 'application/json',
                ])->post($authUrl, [
                    'merchantCode'   => $merchantCode,
                    'consumerSecret' => $apiKey,
                ]);

                $this->line('  Retry HTTP Status: ' . $authResponse2->status());
                $this->line('  Retry Response:    ' . $authResponse2->body());

                if (!$authResponse2->successful()) {
                    $this->error('  ✗ Both attempts failed. Check credentials on JengaHQ.');
                    return 1;
                }

                $token = $authResponse2->json('accessToken')
                    ?? $authResponse2->json('access_token')
                    ?? $authResponse2->json('token');

                if (!$token) {
                    $this->error('  ✗ No token in retry response');
                    return 1;
                }

                $this->info('  ✓ Token obtained using API key as consumerSecret');
                $this->warn('  → Set JENGA_CONSUMER_SECRET to the same value as JENGA_API_KEY in your .env');
            } else {
                $token = $authResponse->json('accessToken')
                    ?? $authResponse->json('access_token')
                    ?? $authResponse->json('token');

                if (!$token) {
                    $this->error('  ✗ No token in response. Full body: ' . $authResponse->body());
                    return 1;
                }

                $this->info('  ✓ Token obtained: ' . substr($token, 0, 20) . '...');
            }

        } catch (\Exception $e) {
            $this->error('  ✗ Auth exception: ' . $e->getMessage());
            return 1;
        }

        // ── Step 4: Private key / signature ──────────────
        $this->info('');
        $this->info('STEP 4: Private key & signature');

        $pem = $resolvedKey;

        $key = openssl_pkey_get_private($pem);
        if (!$key) {
            $this->error('  ✗ Invalid private key: ' . openssl_error_string());
            $this->warn('    → Make sure the PEM is the PRIVATE key (not public), and has no extra whitespace.');
            return 1;
        }

        // Signature formula: merchantCode + accountNumber + mobileNumber + amount
        $testData = $merchantCode . $accountNumber . '254712345678' . '10.00';
        openssl_sign($testData, $sig, $key, OPENSSL_ALGO_SHA256);
        $this->info('  ✓ Signature generated: ' . substr(base64_encode($sig), 0, 20) . '...');

        // ── Step 5: STK push (dry run) ────────────────────
        $this->info('');
        $this->info('STEP 5: STK Push — trying all known signature formulas');

        $phone  = trim($this->option('phone'));
        $amount = $this->option('amount');
        $ref    = 'T' . strtoupper(substr(md5(uniqid()), 0, 5));
        $amountFormatted = number_format((float)$amount, 2, '.', '');

        // ── Key mismatch check ────────────────────────────
        $this->info('');
        $this->info('KEY MISMATCH CHECK:');
        $pubKeyDetails = openssl_pkey_get_details($key);
        $derivedPub    = $pubKeyDetails['key'] ?? '';
        $this->line('  Public key derived from your private key:');
        $this->line('  ' . substr(str_replace("\n", '', $derivedPub), 26, 40) . '...');
        $this->line('  Compare this with what is uploaded on JengaHQ.');
        $this->line('  If they differ → re-upload the public key below to JengaHQ:');
        $this->line('');
        $this->line($derivedPub);

        $this->line('  Values being signed:');
        $this->line('    merchantCode:  [' . $merchantCode . ']');
        $this->line('    accountNumber: [' . $accountNumber . ']');
        $this->line('    bankCode:      [' . $bankCode . ']');
        $this->line('    phone:         [' . $phone . ']');
        $this->line('    amount(2dp):   [' . $amountFormatted . ']');
        $this->line('    ref:           [' . $ref . ']');

        $payload = [
            'merchant' => [
                'accountNumber' => $accountNumber,
                'bankCode'      => $bankCode,
                'countryCode'   => 'KE',
                'name'          => $merchantName ?: 'Miles Montego',
            ],
            'payment' => [
                'ref'          => $ref,
                'amount'       => $amountFormatted,
                'currency'     => 'KES',
                'telco'        => 'Safaricom',
                'mobileNumber' => $phone,
                'date'         => now()->format('Y-m-d'),
                'callBackUrl'  => $callbackUrl ?: 'https://milesmontego.com/payments/events/jenga/callback',
                'pushType'     => 'STK',
            ],
        ];

        $stkUrl = $baseUrl . '/v3-apis/payment-api/v3.0/stkussdpush/initiate';
        $sigString = $accountNumber . $ref . $phone . 'Safaricom' . $amountFormatted . 'KES';
        openssl_sign($sigString, $rawSig, $key, OPENSSL_ALGO_SHA256);
        $sig = base64_encode($rawSig);

        $this->line('  Trying official formula only:');
        $this->line('    accountNumber + ref + mobileNumber + telco + amount + currency');

        try {
            $resp = Http::timeout(120)->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Api-Key'       => $apiKey,
                'Signature'     => $sig,
                'Content-Type'  => 'application/json',
            ])->post($stkUrl, $payload);

            $body = $resp->json() ?? [];
            $code = $body['code'] ?? null;
            $msg  = $body['message'] ?? '';

            $status = $resp->status();
            $this->line('  [Signature] official formula → HTTP ' . $status . ' code=' . $code . ' ' . substr($msg, 0, 80));

            // code -1 or 400101 = success (acknowledged)
            if ($code === -1 || $code === '400101' || ($status === 200 && ($code === -1 || $code === 400101))) {
                $this->info('  ✓ STK push accepted with the official formula.');
                $this->info('  Signature validation is now working.');
            } else {
                $this->error('  STK push did not validate.');
                $this->warn('  → If JengaHQ still shows the request but returns 900101, the active merchant subscription is not linked to this key pair.');
                $this->warn('  → Reconfirm the public key is uploaded after resubscribe, then ask Jenga support to verify the merchant-account binding.');
            }
        } catch (\Exception $e) {
            $this->line('  [Signature] official formula → Exception: ' . substr($e->getMessage(), 0, 120));
            $this->error('  STK push request could not complete.');
        }

        $this->info('');
        $this->info('═══════════════════════════════════════');
        $this->info('TROUBLESHOOTING: If this still fails');
        $this->info('═══════════════════════════════════════');
        $this->line('1. Confirm the public key was uploaded after the unsubscribe/resubscribe step.');
        $this->line('2. Confirm the active merchant account in JengaHQ is using account number ' . $accountNumber . ' and bank code ' . $bankCode . '.');
        $this->line('3. Ask Jenga support to verify the public key is bound to the active subscription for this merchant.');
        $this->line('4. If needed, clear config cache and retest: php artisan config:clear');

        $this->info('');
        $this->info('═══════════════════════════════════════');
        $this->info('  Diagnostic complete');
        $this->info('═══════════════════════════════════════');
        $this->info('');

        return 0;
    }

    /**
     * Normalize line endings in PEM file (handle Windows/Unix differences)
     */
    private function normalizeKey(string $content): string
    {
        // Convert Windows line endings (CRLF) to Unix (LF)
        $content = str_replace("\r\n", "\n", $content);
        // Remove any extra whitespace at start/end
        return trim($content);
    }
}
