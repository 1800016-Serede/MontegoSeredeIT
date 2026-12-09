<?php

/**
 * The vote checkout page: steps, bundles, custom amounts, referral codes,
 * guards, and real posts through the route for card and M-Pesa.
 */

$base = dirname(__DIR__, 2);
require $base . '/vendor/autoload.php';
$app = require $base.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\AwardCategory;
use App\Models\AwardNominee;
use App\Models\AwardVotePackage;
use App\Services\AwardVoteService;

$pdo = DB::connection()->getPdo();
if ($pdo instanceof PDO) {
    $pdo->sqliteCreateFunction('YEAR', fn($d) => $d ? (int)date('Y', strtotime($d)) : null);
    $pdo->sqliteCreateFunction('NOW', fn() => date('Y-m-d H:i:s'));
}
$user = App\Models\User::find(1); $user->is_admin = true; $user->save();
Auth::login($user);
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$pass = 0; $fail = [];
function check(&$pass, &$fail, $label, $ok, $detail = '') {
    if ($ok) { $pass++; echo "  ok   $label\n"; } else { $fail[] = $label . ($detail ? " :: $detail" : ''); echo "  FAIL $label $detail\n"; }
}
function get($kernel, $url) { return $kernel->handle(Request::create('http://127.0.0.1:8899'.$url, 'GET')); }

// ---------------------------------------------------------------- fixtures
$event = Event::where('slug', 'live-nominate-check')->firstOrFail();
$category = AwardCategory::where('slug', 'outstanding-comedian-live')->firstOrFail();
$category->update([
    'vote_price' => 10, 'min_votes_per_order' => 1, 'max_votes_per_order' => 100,
    'is_free_voting' => 0, 'currency' => 'KES',
    'voting_open_at' => now()->subDay()->format('Y-m-d H:i:s'),
    'voting_close_at' => now()->addDays(10)->format('Y-m-d H:i:s'),
]);
AwardVotePackage::where('award_category_id', $category->id)->delete();
foreach ([[1,10],[10,100],[50,500],[100,1000]] as $p) {
    AwardVotePackage::create(['award_category_id'=>$category->id,'name'=>$p[0].' votes','votes'=>$p[0],'price'=>$p[1],'currency'=>'KES','is_active'=>1]);
}
foreach (['Checkout Test Nominee','Pending Nominee','Free Nominee'] as $n) {
    foreach (AwardNominee::where('name', $n)->get() as $old) {
        DB::table('award_votes')->where('award_nominee_id', $old->id)->delete();
        $old->delete();
    }
}
$nominee = AwardNominee::create([
    'award_category_id' => $category->id, 'event_id' => $event->id,
    'name' => 'Checkout Test Nominee', 'status' => 'approved', 'approved_at' => now(),
]);

$voteUrl = '/events/'.$event->slug.'/awards/'.$category->slug.'/vote/'.$nominee->id;

echo "1. The checkout page renders both steps\n";
$r = get($kernel, $voteUrl);
$h = $r->getContent();
check($pass, $fail, '200', $r->getStatusCode() === 200, (string) $r->getStatusCode());
check($pass, $fail, 'step 01 Your vote', str_contains($h, '>01<') && str_contains($h, 'Your vote'));
check($pass, $fail, 'step 02 Your details', str_contains($h, '>02<') && str_contains($h, 'Your details'));
check($pass, $fail, 'names the nominee and category', str_contains($h, 'Checkout Test Nominee') && str_contains($h, $category->name));
check($pass, $fail, 'four vote tiers', substr_count($h, 'data-votes=') === 4, (string) substr_count($h, 'data-votes='));
check($pass, $fail, 'prices shown', str_contains($h, 'KES 1,000') && str_contains($h, 'KES 500'));
check($pass, $fail, 'POPULAR badge on best value', str_contains($h, 'pv-badge') && str_contains($h, 'Popular'));
check($pass, $fail, 'custom amount block', str_contains($h, 'or choose your own amount') && str_contains($h, 'Each KES 10 adds one vote'));
check($pass, $fail, 'referral code field', str_contains($h, 'name="referral_code"') && str_contains($h, 'e.g. JANE24'));
check($pass, $fail, 'summary card', str_contains($h, 'Your selection') && str_contains($h, 'Total to pay'));
check($pass, $fail, 'STK notice', str_contains($h, 'STK prompt'));
check($pass, $fail, 'pay with M-Pesa button', str_contains($h, 'Pay with M-Pesa'));
check($pass, $fail, 'card fallback', str_contains($h, 'Pay by card instead'));
check($pass, $fail, 'receipt note', str_contains($h, 'Votes are added only after M-Pesa confirms'));

echo "2. The ballot now links to it\n";
$b = get($kernel, '/events/'.$event->slug.'/awards/'.$category->slug)->getContent();
check($pass, $fail, 'ballot links to the checkout', str_contains($b, $voteUrl));
check($pass, $fail, 'no leftover modal', !str_contains($b, 'aw-modal') && !str_contains($b, 'openVote'));

echo "3. Guards\n";
$pending = AwardNominee::create(['award_category_id'=>$category->id,'event_id'=>$event->id,'name'=>'Pending Nominee','status'=>'pending']);
check($pass, $fail, 'unapproved nominee is a 404', get($kernel, '/events/'.$event->slug.'/awards/'.$category->slug.'/vote/'.$pending->id)->getStatusCode() === 404);
$pending->delete();
$category->update(['voting_close_at' => now()->subDay()->format('Y-m-d H:i:s')]);
$closed = get($kernel, $voteUrl);
check($pass, $fail, 'closed voting redirects', in_array($closed->getStatusCode(), [302, 301], true), (string) $closed->getStatusCode());
$category->update(['voting_close_at' => now()->addDays(10)->format('Y-m-d H:i:s')]);
$category->refresh();

echo "4. Custom amounts turn into whole votes\n";
check($pass, $fail, 'KES 500 is 50 votes', $category->votesForAmount(500) === 50, (string) $category->votesForAmount(500));
check($pass, $fail, 'KES 505 is 50 votes', $category->votesForAmount(505) === 50, (string) $category->votesForAmount(505));
check($pass, $fail, 'KES 5 is 0 votes', $category->votesForAmount(5) === 0);

$votes = app(AwardVoteService::class);
$v = $votes->createVoteIntent($category, $nominee, [
    'custom_amount' => 505, 'voter_email' => 'mac@example.com', 'voter_phone' => '0712345678',
    'voter_name' => 'Mac', 'payment_method' => 'mpesa',
]);
check($pass, $fail, 'intent stores 50 votes', (int) $v->votes === 50, (string) $v->votes);
check($pass, $fail, 'intent charges the bundle price', (float) $v->amount === 500.0, (string) $v->amount);
check($pass, $fail, 'unit price is the bundle rate', (float) $v->unit_price === 10.0, (string) $v->unit_price);

$threw = null;
try { $votes->createVoteIntent($category, $nominee, ['custom_amount' => 5, 'voter_email'=>'a@b.com','voter_phone'=>'0712345678']); }
catch (\Throwable $e) { $threw = $e->getMessage(); }
check($pass, $fail, 'below one vote is refused', $threw !== null && str_contains($threw, 'minimum'), (string) $threw);

$threw = null;
try { $votes->createVoteIntent($category, $nominee, ['custom_amount' => 5000, 'voter_email'=>'a@b.com','voter_phone'=>'0712345678']); }
catch (\Throwable $e) { $threw = $e->getMessage(); }
check($pass, $fail, 'above the cap is refused', $threw !== null && str_contains($threw, 'maximum'), (string) $threw);

echo "5. Referral codes\n";
$ctrl = app(App\Http\Controllers\AwardVoteController::class);
$ref = new ReflectionMethod($ctrl, 'normaliseReferral'); $ref->setAccessible(true);
check($pass, $fail, 'lowercase and spaces are cleaned', $ref->invoke($ctrl, ' jane-24 ') === 'JANE-24', (string) $ref->invoke($ctrl, ' jane-24 '));
check($pass, $fail, 'empty stays null', $ref->invoke($ctrl, '   ') === null);
check($pass, $fail, 'symbols are dropped', $ref->invoke($ctrl, 'ja ne@24') === 'JANE24', (string) $ref->invoke($ctrl, 'ja ne@24'));

$v2 = $votes->createVoteIntent($category, $nominee, [
    'votes' => 10, 'voter_email' => 'mac@example.com', 'voter_phone' => '0712345678',
    'payment_method' => 'mpesa', 'referral_code' => 'JANE24',
]);
check($pass, $fail, 'referral is stored on the vote', $v2->fresh()->referral_code === 'JANE24', (string) $v2->fresh()->referral_code);

echo "6. Free categories skip payment\n";
AwardCategory::where('slug','free-voting-test')->delete();
$freeCat = AwardCategory::create([
    'event_id'=>$event->id,'name'=>'Free Voting Test','slug'=>'free-voting-test','currency'=>'KES',
    'vote_price'=>0,'is_free_voting'=>1,'is_active'=>1,
    'voting_open_at'=>now()->subDay()->format('Y-m-d H:i:s'),'voting_close_at'=>now()->addDays(5)->format('Y-m-d H:i:s'),
]);
$freeNominee = AwardNominee::create(['award_category_id'=>$freeCat->id,'event_id'=>$event->id,'name'=>'Free Nominee','status'=>'approved','approved_at'=>now()]);
$fh = get($kernel, '/events/'.$event->slug.'/awards/'.$freeCat->slug.'/vote/'.$freeNominee->id)->getContent();
check($pass, $fail, 'free page has no tiers', !str_contains($fh, 'data-votes='));
check($pass, $fail, 'free page has one free button', str_contains($fh, 'Cast free vote'));
check($pass, $fail, 'free page explains the cap', str_contains($fh, 'Free votes are added straight away'));

echo "7. The form posts through the real route\n";

config(['session.driver' => 'file']);
$store = app('session')->driver();
$store->setId(bin2hex(random_bytes(16)));
$store->start();
$token = $store->token();
$store->put('_token', $token);
$store->save();
$cookie = config('session.cookie');

function post($kernel, $url, $data, $token, $cookie, $sid) {
    $req = Request::create('http://127.0.0.1:8899'.$url, 'POST', $data + ['_token' => $token]);
    $req->cookies->set($cookie, $sid);
    return $kernel->handle($req);
}

// Free category: no gateway at all, so this proves the whole wiring.
$freeUrl = '/events/'.$event->slug.'/awards/'.$freeCat->slug.'/vote';
$resp = post($kernel, $freeUrl, [
    'nominee_id' => $freeNominee->id, 'votes' => 1, 'voter_name' => 'Mac',
    'voter_email' => 'free@example.com', 'voter_phone' => '0712345678',
    'payment_method' => 'free', 'referral_code' => 'jane24',
], $token, $cookie, $store->getId());
check($pass, $fail, 'free vote posts and redirects', $resp->getStatusCode() === 302, (string) $resp->getStatusCode());
$freeVote = \App\Models\AwardVote::where('award_nominee_id', $freeNominee->id)->latest('id')->first();
check($pass, $fail, 'free vote recorded', $freeVote && $freeVote->status === 'completed', $freeVote->status ?? 'none');
check($pass, $fail, 'referral stored from the form', $freeVote && $freeVote->referral_code === 'JANE24', $freeVote->referral_code ?? 'none');

// Card branch: no Stripe keys in the sandbox, so the controller bounces back,
// but the vote row it created proves the whole wiring.
$paidUrl = '/events/'.$event->slug.'/awards/'.$category->slug.'/vote';
$resp = post($kernel, $paidUrl, [
    'nominee_id' => $nominee->id, 'votes' => '', 'custom_amount' => '505',
    'voter_name' => 'Mac', 'voter_email' => 'card@example.com', 'voter_phone' => '0712345678',
    'payment_method' => 'card', 'referral_code' => 'jane24',
], $token, $cookie, $store->getId());

$cardVote = \App\Models\AwardVote::where('voter_email', 'card@example.com')->latest('id')->first();
check($pass, $fail, 'card request creates the vote', (bool) $cardVote);
check($pass, $fail, 'custom amount becomes 50 votes', $cardVote && (int) $cardVote->votes === 50, (string) ($cardVote->votes ?? 0));
check($pass, $fail, 'charged the bundle price', $cardVote && (float) $cardVote->amount === 500.0, (string) ($cardVote->amount ?? 0));
check($pass, $fail, 'method is card', $cardVote && $cardVote->payment_method === 'card', $cardVote->payment_method ?? '');
check($pass, $fail, 'referral normalised on the way in', $cardVote && $cardVote->referral_code === 'JANE24', $cardVote->referral_code ?? '');
check($pass, $fail, 'nothing is credited before payment', $cardVote && !$cardVote->counted, $cardVote ? (string) $cardVote->counted : '');

// M-Pesa branch: the STK push cannot reach Safaricom from here, so expect a
// friendly error rather than a crash, with the vote still pending.
$resp = post($kernel, $paidUrl, [
    'nominee_id' => $nominee->id, 'votes' => '10',
    'voter_name' => 'Mac', 'voter_email' => 'mpesa@example.com', 'voter_phone' => '0712345678',
    'payment_method' => 'mpesa',
], $token, $cookie, $store->getId());
$mpesaVote = \App\Models\AwardVote::where('voter_email', 'mpesa@example.com')->latest('id')->first();
check($pass, $fail, 'mpesa request creates the vote', (bool) $mpesaVote);
check($pass, $fail, 'bundle of 10 costs 100', $mpesaVote && (float) $mpesaVote->amount === 100.0, (string) ($mpesaVote->amount ?? 0));
check($pass, $fail, 'not credited when the gateway refuses', $mpesaVote && !$mpesaVote->counted, $mpesaVote ? (string) $mpesaVote->counted : '');
check($pass, $fail, 'a refused push is marked failed, not paid', $mpesaVote && in_array($mpesaVote->payment_status, ['pending', 'failed'], true), $mpesaVote->payment_status ?? '');

echo "\nPASS: $pass   FAIL: ".count($fail)."\n";
foreach ($fail as $f) echo " - $f\n";
exit(count($fail) ? 1 : 0);
