<?php
/**
 * End-to-end check of the public payment callbacks: a forged POST to the real
 * route must not credit a vote or confirm a booking. Uses an in-memory style
 * SQLite file and faked gateways, so it touches nothing real.
 *
 * Run: php tests/Manual/verify-callback-endpoints.php
 */

$base = dirname(__DIR__, 2);
require $base . '/vendor/autoload.php';

$app = require $base . '/bootstrap/app.php';

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

// Boot providers first so config() and the container exist.
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$dbFile = '/tmp/callbacks.sqlite';
@unlink($dbFile);
touch($dbFile);

config([
    'database.default'                          => 'sqlite',
    'database.connections.sqlite.database'      => $dbFile,
    'services.mpesa.consumer_key'               => 'test-key',
    'services.mpesa.consumer_secret'            => 'test-secret',
    'services.mpesa.shortcode'                  => '174379',
    'services.mpesa.passkey'                    => 'test-passkey',
    'services.mpesa.environment'                => 'sandbox',
]);

$GLOBALS['daraja']   = ['code' => '0', 'http' => 200, 'desc' => 'ok'];
$GLOBALS['flutter']  = ['status' => 'error', 'message' => 'not found'];

Http::fake(function ($request) {
    $url = $request->url();

    if (str_contains($url, '/oauth/')) {
        return Http::response(['access_token' => 'fake-token', 'expires_in' => 3599]);
    }

    if (str_contains($url, '/mpesa/stkpushquery/')) {
        if ($GLOBALS['daraja']['http'] !== 200) {
            return Http::response(['errorCode' => '500.001.1001', 'errorMessage' => $GLOBALS['daraja']['desc']], 500);
        }

        return Http::response([
            'ResponseCode' => '0',
            'ResultCode'   => $GLOBALS['daraja']['code'],
            'ResultDesc'   => $GLOBALS['daraja']['desc'],
        ]);
    }

    if (str_contains($url, 'api.flutterwave.com')) {
        return Http::response($GLOBALS['flutter']);
    }

    return Http::response(['unexpected' => $url], 500);
});

DB::purge('sqlite');

// ---------------------------------------------------------------
// Minimal schema for the tables these callbacks touch
// ---------------------------------------------------------------
Schema::create('events', function (Blueprint $t) {
    $t->id();
    $t->string('name')->nullable();
    $t->string('slug')->nullable();
    $t->boolean('is_active')->default(true);
    $t->timestamps();
});

Schema::create('award_categories', function (Blueprint $t) {
    $t->id();
    $t->unsignedBigInteger('event_id')->nullable();
    $t->string('name')->nullable();
    $t->string('slug')->nullable();
    $t->decimal('nomination_fee', 10, 2)->default(0);
    $t->decimal('vote_price', 10, 2)->default(0);
    $t->string('currency', 3)->default('KES');
    $t->boolean('require_approval')->default(true);
    $t->boolean('is_active')->default(true);
    $t->timestamps();
});

Schema::create('award_nominees', function (Blueprint $t) {
    $t->id();
    $t->string('uuid')->nullable();
    $t->unsignedBigInteger('award_category_id')->nullable();
    $t->unsignedBigInteger('event_id')->nullable();
    $t->string('name')->nullable();
    $t->string('slug')->nullable();
    $t->string('nomination_ref')->nullable();
    $t->string('status')->default('approved');
    $t->boolean('is_paid')->default(false);
    $t->string('payment_method')->nullable();
    $t->string('payment_reference')->nullable();
    $t->string('payment_status')->nullable();
    $t->integer('votes_count')->default(0);
    $t->timestamps();
});

Schema::create('award_votes', function (Blueprint $t) {
    $t->id();
    $t->string('uuid')->nullable();
    $t->string('vote_ref')->nullable();
    $t->unsignedBigInteger('award_category_id')->nullable();
    $t->unsignedBigInteger('award_nominee_id')->nullable();
    $t->unsignedBigInteger('award_vote_package_id')->nullable();
    $t->integer('votes')->default(1);
    $t->decimal('unit_price', 10, 2)->default(0);
    $t->decimal('amount', 10, 2)->default(0);
    $t->string('currency', 3)->default('KES');
    $t->string('voter_name')->nullable();
    $t->string('voter_email')->nullable();
    $t->string('voter_phone')->nullable();
    $t->string('payment_method')->nullable();
    $t->string('payment_reference')->nullable();
    $t->string('payment_status')->default('pending');
    $t->string('failure_reason')->nullable();
    $t->string('status')->default('pending');
    $t->boolean('counted')->default(false);
    $t->text('gateway_payload')->nullable();
    $t->string('ip_address')->nullable();
    $t->string('user_agent')->nullable();
    $t->timestamp('paid_at')->nullable();
    $t->timestamps();
});

Schema::create('event_bookings', function (Blueprint $t) {
    $t->id();
    $t->string('uuid')->nullable();
    $t->string('booking_ref')->nullable();
    $t->unsignedBigInteger('event_id')->nullable();
    $t->unsignedBigInteger('ticket_tier_id')->nullable();
    $t->unsignedBigInteger('user_id')->nullable();
    $t->string('first_name')->nullable();
    $t->string('last_name')->nullable();
    $t->string('email')->nullable();
    $t->string('phone')->nullable();
    $t->string('id_number')->nullable();
    $t->integer('quantity')->default(1);
    $t->decimal('unit_price', 10, 2)->default(0);
    $t->decimal('total_amount', 10, 2)->default(0);
    $t->string('currency', 3)->default('KES');
    $t->string('payment_method')->nullable();
    $t->string('payment_reference')->nullable();
    $t->string('payment_status')->default('pending');
    $t->string('mpesa_receipt_number')->nullable();
    $t->string('status')->default('pending');
    $t->string('qr_code_path')->nullable();
    $t->string('pdf_ticket_path')->nullable();
    $t->boolean('ticket_used')->default(false);
    $t->timestamp('checked_in_at')->nullable();
    $t->unsignedBigInteger('checked_in_by')->nullable();
    $t->boolean('refund_requested')->default(false);
    $t->timestamp('refunded_at')->nullable();
    $t->text('notes')->nullable();
    $t->timestamps();
});

Schema::create('currencies', function (Blueprint $t) {
    $t->id();
    $t->string('name')->nullable();
    $t->string('code', 3)->nullable();
    $t->string('symbol', 10)->nullable();
    $t->decimal('exchange_rate', 15, 6)->default(1);
    $t->boolean('is_base')->default(false);
    $t->boolean('is_active')->default(true);
    $t->timestamps();
});

Schema::create('payment_gateways', function (Blueprint $t) {
    $t->id();
    $t->string('name')->nullable();
    $t->text('settings')->nullable();
    $t->text('config')->nullable();
    $t->boolean('is_active')->default(true);
    $t->timestamps();
});

Schema::create('event_payment_logs', function (Blueprint $t) {
    $t->id();
    $t->unsignedBigInteger('event_booking_id')->nullable();
    $t->string('booking_ref')->nullable();
    $t->string('provider')->nullable();
    $t->string('direction')->nullable();
    $t->string('endpoint')->nullable();
    $t->text('request_payload')->nullable();
    $t->text('response_payload')->nullable();
    $t->string('transaction_id')->nullable();
    $t->string('status')->nullable();
    $t->text('error_message')->nullable();
    $t->timestamps();
});

// ---------------------------------------------------------------
// Fixtures
// ---------------------------------------------------------------
$eventId = DB::table('events')->insertGetId(['name' => 'Awards Night', 'slug' => 'awards-night', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]);

$categoryId = DB::table('award_categories')->insertGetId([
    'event_id' => $eventId, 'name' => 'Best Brand', 'slug' => 'best-brand',
    'nomination_fee' => 0, 'vote_price' => 10, 'currency' => 'KES',
    'require_approval' => 0, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now(),
]);

$nomineeId = DB::table('award_nominees')->insertGetId([
    'award_category_id' => $categoryId, 'event_id' => $eventId, 'name' => 'Acme', 'slug' => 'acme',
    'nomination_ref' => 'NM0001', 'status' => 'approved', 'is_paid' => 1, 'votes_count' => 0,
    'created_at' => now(), 'updated_at' => now(),
]);

$voteId = DB::table('award_votes')->insertGetId([
    'vote_ref' => 'VT0000000001', 'award_category_id' => $categoryId, 'award_nominee_id' => $nomineeId,
    'votes' => 10, 'unit_price' => 10, 'amount' => 100, 'currency' => 'KES',
    'voter_name' => 'Voter', 'voter_email' => 'voter@example.com', 'voter_phone' => '254712345678',
    'payment_method' => 'mpesa', 'payment_reference' => 'ws_CO_VOTE', 'payment_status' => 'pending',
    'status' => 'pending', 'counted' => 0, 'created_at' => now(), 'updated_at' => now(),
]);

$bookingId = DB::table('event_bookings')->insertGetId([
    'booking_ref' => 'EVT0001', 'event_id' => $eventId, 'first_name' => 'T', 'last_name' => 'Buyer',
    'email' => 'buyer@example.com', 'phone' => '254712345678', 'quantity' => 1,
    'unit_price' => 500, 'total_amount' => 500, 'currency' => 'KES',
    'payment_method' => 'mpesa', 'payment_reference' => 'ws_CO_BOOK',
    'payment_status' => 'pending', 'status' => 'pending',
    'created_at' => now(), 'updated_at' => now(),
]);

// ---------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------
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

function post(string $uri, array $body): int
{
    $request = Request::create($uri, 'POST', [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_ACCEPT'  => 'application/json',
    ], json_encode($body));

    $response = app(Illuminate\Contracts\Http\Kernel::class)->handle($request);

    if ($response->getStatusCode() >= 500) {
        echo "  ... {$uri} returned {$response->getStatusCode()}\n";
    }

    return $response->getStatusCode();
}

function stk(string $checkoutId, int $code = 0, float $amount = 100): array
{
    return ['Body' => ['stkCallback' => [
        'MerchantRequestID' => 'mr-1',
        'CheckoutRequestID' => $checkoutId,
        'ResultCode'        => $code,
        'ResultDesc'        => $code === 0 ? 'Success' : 'Failed',
        'CallbackMetadata'  => ['Item' => [
            ['Name' => 'Amount', 'Value' => $amount],
            ['Name' => 'MpesaReceiptNumber', 'Value' => 'QK999'],
            ['Name' => 'AccountReference', 'Value' => 'VT0000000001'],
        ]],
    ]]];
}

function vote(): array
{
    global $voteId;

    return (array) DB::table('award_votes')->where('id', $voteId)->first();
}

function votesCount(): int
{
    global $nomineeId;

    return (int) DB::table('award_nominees')->where('id', $nomineeId)->value('votes_count');
}

echo "Awards M-Pesa callback\n";

// The exploit: a forged success posted by the buyer.
$GLOBALS['daraja'] = ['code' => '1032', 'http' => 200, 'desc' => 'Request cancelled by user'];
$status = post('/payments/awards/mpesa/callback', stk('ws_CO_VOTE'));
check('forged callback answered 200', $status, 200);
check('cancelled transaction is not credited', vote()['status'], 'failed');
check('forged callback credits nothing', votesCount(), 0);
check('forged callback marks vote failed', vote()['payment_status'], 'failed');

// Reset to pending, as a fresh purchase would be.
DB::table('award_votes')->where('id', $voteId)->update(['status' => 'pending', 'payment_status' => 'pending']);

// Wrong checkout id: must not match the vote at all.
$GLOBALS['daraja'] = ['code' => '0', 'http' => 200, 'desc' => 'ok'];
post('/payments/awards/mpesa/callback', stk('ws_CO_SOMEONE_ELSE'));
check('callback for another checkout id is ignored', votesCount(), 0);

// Right checkout id, wrong amount.
post('/payments/awards/mpesa/callback', stk('ws_CO_VOTE', 0, 1));
check('underpaid callback credits nothing', votesCount(), 0);

// Genuine callback.
post('/payments/awards/mpesa/callback', stk('ws_CO_VOTE'));
check('genuine callback completes the vote', vote()['status'], 'completed');
check('genuine callback credits the votes', votesCount(), 10);
check('genuine callback records the receipt', vote()['payment_status'], 'paid');

// Replay of the genuine callback.
post('/payments/awards/mpesa/callback', stk('ws_CO_VOTE'));
check('replayed callback does not double-credit', votesCount(), 10);

echo "\nEvents M-Pesa callback\n";

$GLOBALS['daraja'] = ['code' => '1032', 'http' => 200, 'desc' => 'Request cancelled by user'];
post('/payments/events/mpesa/callback', stk('ws_CO_BOOK', 0, 500));
$booking = (array) DB::table('event_bookings')->where('id', $bookingId)->first();
check('forged event callback does not confirm the booking', $booking['status'], 'pending');
check('forged event callback marks payment failed', $booking['payment_status'], 'failed');

DB::table('event_bookings')->where('id', $bookingId)->update(['status' => 'pending', 'payment_status' => 'pending']);

$GLOBALS['daraja'] = ['code' => '0', 'http' => 200, 'desc' => 'ok'];
post('/payments/events/mpesa/callback', stk('ws_CO_BOOK', 0, 500));
$booking = (array) DB::table('event_bookings')->where('id', $bookingId)->first();
check('genuine event callback confirms the booking', $booking['status'], 'confirmed');
check('genuine event callback marks it paid', $booking['payment_status'], 'paid');
check('genuine event callback stores the receipt', $booking['mpesa_receipt_number'], 'QK999');

echo "\nEvents card callback\n";

// Configure Flutterwave through the gateway table, as the app does in production.
DB::table('payment_gateways')->insert([
    'name'       => 'flutterwave',
    'settings'   => json_encode(['public_key' => 'FLWPUBK_TEST', 'secret_key' => 'FLWSECK_TEST']),
    'is_active'  => 1,
    'created_at' => now(),
    'updated_at' => now(),
]);

DB::table('event_bookings')->where('id', $bookingId)->update([
    'payment_method'    => 'card',
    'payment_reference' => 'TX-CARD-1',
    'status'            => 'pending',
    'payment_status'    => 'pending',
    'mpesa_receipt_number' => null,
]);

$GLOBALS['flutter'] = ['status' => 'success', 'data' => [['status' => 'failed', 'amount' => 500, 'currency' => 'KES']]];
post('/payments/events/card/callback', ['tx_ref' => 'TX-CARD-1', 'status' => 'successful']);
$booking = (array) DB::table('event_bookings')->where('id', $bookingId)->first();
check('forged card success is not confirmed', $booking['status'], 'pending');

$GLOBALS['flutter'] = ['status' => 'success', 'data' => [['status' => 'successful', 'amount' => 1, 'currency' => 'KES']]];
post('/payments/events/card/callback', ['tx_ref' => 'TX-CARD-1', 'status' => 'successful']);
$booking = (array) DB::table('event_bookings')->where('id', $bookingId)->first();
check('card callback with wrong amount is not confirmed', $booking['status'], 'pending');

$GLOBALS['flutter'] = ['status' => 'success', 'data' => [['status' => 'successful', 'amount' => 500, 'currency' => 'KES', 'flw_ref' => 'FLW-1']]];
post('/payments/events/card/callback', ['tx_ref' => 'TX-CARD-1', 'status' => 'successful']);
$booking = (array) DB::table('event_bookings')->where('id', $bookingId)->first();
check('genuine card payment confirms the booking', $booking['status'], 'confirmed');
check('genuine card payment marks it paid', $booking['payment_status'], 'paid');

echo "\n{$pass} passed, {$fail} failed\n";
exit($fail === 0 ? 0 : 1);
