<?php
/**
 * Service level checks for PaymentCallbackVerifier: a forged callback must be
 * refused, a genuine one accepted, and a gateway outage must leave the record
 * pending rather than confirmed or cancelled.
 *
 * Run: php tests/Manual/verify-payment-callbacks.php
 */

$base = dirname(__DIR__, 2);
require $base . '/vendor/autoload.php';

$app = require $base . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\PaymentCallbackVerifier;
use Illuminate\Support\Facades\Http;

// ---------------------------------------------------------------
// Gateway simulation. Http::fake() appends stubs rather than replacing
// them, so one closure is registered and driven by these globals.
// ---------------------------------------------------------------
$GLOBALS['daraja']   = ['code' => '0', 'http' => 200, 'desc' => 'ok'];
$GLOBALS['flutter']  = ['status' => 'success', 'data' => []];

Http::fake(function ($request) {
    $url = $request->url();

    if (str_contains($url, '/oauth/')) {
        return Http::response(['access_token' => 'fake-token', 'expires_in' => 3599]);
    }

    if (str_contains($url, '/mpesa/stkpushquery/')) {
        if ($GLOBALS['daraja']['http'] !== 200) {
            return Http::response([
                'requestId'    => '11728-2929992-1',
                'errorCode'    => '500.001.1001',
                'errorMessage' => $GLOBALS['daraja']['desc'],
            ], $GLOBALS['daraja']['http']);
        }

        return Http::response([
            'ResponseCode' => '0',
            'ResultCode'   => $GLOBALS['daraja']['code'],
            'ResultDesc'   => $GLOBALS['daraja']['desc'],
        ], 200);
    }

    if (str_contains($url, 'api.flutterwave.com')) {
        return Http::response($GLOBALS['flutter']);
    }

    return Http::response(['unexpected' => $url], 500);
});

function daraja(string $code, int $http = 200, string $desc = 'ok'): void
{
    $GLOBALS['daraja'] = ['code' => $code, 'http' => $http, 'desc' => $desc];
}

function flutterwave(array $body): void
{
    $GLOBALS['flutter'] = $body;
}

config([
    'services.mpesa.consumer_key'    => 'test-key',
    'services.mpesa.consumer_secret' => 'test-secret',
    'services.mpesa.shortcode'       => '174379',
    'services.mpesa.passkey'         => 'test-passkey',
    'services.mpesa.environment'     => 'sandbox',
]);

/** FlutterwaveService reads DB settings then env(); set the keys directly. */
function flutterwaveService(bool $configured = true): \App\Services\FlutterwaveService
{
    $service = app(\App\Services\FlutterwaveService::class);
    $ref     = new ReflectionClass($service);

    foreach (['secretKey' => 'FLWSECK_TEST', 'publicKey' => 'FLWPUBK_TEST'] as $property => $value) {
        $prop = $ref->getProperty($property);
        $prop->setAccessible(true);
        $prop->setValue($service, $configured ? $value : '');
    }

    return $service;
}

$pass = 0;
$fail = 0;

function check(string $label, $actual, $expected): void
{
    global $pass, $fail;

    if ($actual === $expected) {
        $pass++;
        echo "  ok   {$label}\n";

        return;
    }

    $fail++;
    echo "  FAIL {$label}: expected " . var_export($expected, true) . ', got ' . var_export($actual, true) . "\n";
}

function stk(string $checkoutId, int $code, float $amount = 500, ?string $receipt = 'QK123ABC'): array
{
    return [
        'CheckoutRequestID' => $checkoutId,
        'ResultCode'        => $code,
        'ResultDesc'        => $code === 0 ? 'Success' : 'Failed',
        'CallbackMetadata'  => [
            'Item' => [
                ['Name' => 'Amount', 'Value' => $amount],
                ['Name' => 'MpesaReceiptNumber', 'Value' => $receipt],
                ['Name' => 'AccountReference', 'Value' => 'BK-1234'],
            ],
        ],
    ];
}

$verifier = new PaymentCallbackVerifier($app->make(\App\Services\MpesaService::class), flutterwaveService());

echo "M-Pesa STK verification\n";

$r = $verifier->verifyMpesaStk(['ResultCode' => 0], 'ws_CO_1', 500);
check('missing checkout id is rejected', $r['reason'], 'missing_checkout_id');

$r = $verifier->verifyMpesaStk(stk('ws_CO_1', 0), null, 500);
check('no stored checkout id is rejected', $r['reason'], 'no_stored_checkout_id');

$r = $verifier->verifyMpesaStk(stk('ws_CO_ATTACKER', 0), 'ws_CO_VICTIM', 500);
check('checkout id mismatch is rejected', $r['reason'], 'checkout_id_mismatch');

$r = $verifier->verifyMpesaStk(stk('ws_CO_1', 0, 1), 'ws_CO_1', 500);
check('amount mismatch is rejected', str_starts_with($r['reason'], 'amount_mismatch'), true);

$r = $verifier->verifyMpesaStk(stk('ws_CO_1', 1), 'ws_CO_1', 500);
check('failed ResultCode is not confirmed', $r['status'], 'failed');
check('failed ResultCode names the code', str_starts_with($r['reason'], 'result_code_1'), true);

daraja('0');
$r = $verifier->verifyMpesaStk(stk('ws_CO_1', 0, 500), 'ws_CO_1', 500);
check('genuine callback is verified', $r['verified'], true);
check('genuine callback status paid', $r['status'], 'paid');
check('genuine callback keeps receipt', $r['receipt'], 'QK123ABC');
check('genuine callback reports amount', $r['amount'], 500.0);

// The exploit: post a fake success. Daraja says the user cancelled.
daraja('1032', 200, 'Request cancelled by user');
$r = $verifier->verifyMpesaStk(stk('ws_CO_2', 0, 500), 'ws_CO_2', 500);
check('forged success rejected when Daraja says cancelled', $r['verified'], false);
check('forged success marked failed', $r['status'], 'failed');

// Daraja down: never confirm, never cancel.
daraja('0', 500, 'upstream error');
$r = $verifier->verifyMpesaStk(stk('ws_CO_3', 0, 500), 'ws_CO_3', 500);
check('daraja outage is not verified', $r['verified'], false);
check('daraja outage stays pending', $r['status'], 'pending');

daraja('0');
check('mpesaCheckoutWasPaid true when Daraja says paid', $verifier->mpesaCheckoutWasPaid('ws_CO_9'), true);
daraja('1032');
check('mpesaCheckoutWasPaid false when Daraja says cancelled', $verifier->mpesaCheckoutWasPaid('ws_CO_9'), false);

$savedKey = config('services.mpesa.consumer_key');
config(['services.mpesa.consumer_key' => null]);
$r = $verifier->verifyMpesaStk(stk('ws_CO_4', 0, 500), 'ws_CO_4', 500);
check('unconfigured Daraja refuses', $r['reason'], 'mpesa_not_configured');
config(['services.mpesa.consumer_key' => $savedKey]);

echo "\nCard verification\n";

$r = $verifier->verifyCardPayment('TX-1', null, 1200, 'KES');
check('card without stored reference is rejected', $r['reason'], 'no_stored_reference');

$r = $verifier->verifyCardPayment('TX-1', 'TX-OTHER', 1200, 'KES');
check('card reference mismatch is rejected', $r['reason'], 'reference_mismatch');

flutterwave([
    'status' => 'success',
    'data'   => [[
        'status'   => 'successful',
        'amount'   => 1200,
        'currency' => 'KES',
        'tx_ref'   => 'TX-1',
        'flw_ref'  => 'FLW-REF-1',
    ]],
]);
$r = $verifier->verifyCardPayment('TX-1', 'TX-1', 1200, 'KES');
check('genuine card payment is verified', $r['verified'], true);
check('card payment keeps gateway reference', $r['transaction_id'], 'FLW-REF-1');

$r = $verifier->verifyCardPayment('TX-1', 'TX-1', 50, 'KES');
check('card amount mismatch is rejected', str_starts_with($r['reason'], 'amount_mismatch'), true);

$r = $verifier->verifyCardPayment('TX-1', 'TX-1', 1200, 'USD');
check('card currency mismatch is rejected', str_starts_with($r['reason'], 'currency_mismatch'), true);

flutterwave(['status' => 'success', 'data' => [['status' => 'failed', 'amount' => 1200, 'currency' => 'KES']]]);
$r = $verifier->verifyCardPayment('TX-1', 'TX-1', 1200, 'KES');
check('failed card transaction is not confirmed', $r['verified'], false);
check('failed card transaction marked failed', $r['status'], 'failed');

flutterwave(['status' => 'error', 'message' => 'not found']);
$r = $verifier->verifyCardPayment('TX-1', 'TX-1', 1200, 'KES');
check('unknown card transaction stays pending', $r['status'], 'pending');

// A service built while the gateway had no keys must refuse, not crash.
$unconfigured = new PaymentCallbackVerifier($app->make(\App\Services\MpesaService::class), flutterwaveService(false));
$r = $unconfigured->verifyCardPayment('TX-1', 'TX-1', 1200, 'KES');
check('unconfigured card gateway refuses', $r['reason'], 'card_gateway_not_configured');

echo "\n{$pass} passed, {$fail} failed\n";
exit($fail === 0 ? 0 : 1);
