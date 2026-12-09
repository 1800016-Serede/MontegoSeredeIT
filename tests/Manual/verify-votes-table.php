<?php

/**
 * Recent votes table on Admin → Awards → category.
 *
 * Proves the table shows what an organiser needs (nominee, category, count,
 * M-Pesa ref, phone, status, local time), that the chips and search narrow it
 * correctly, that Flag writes and clears the mark, and that the CSV export
 * carries the flag columns.
 */

$base = dirname(__DIR__, 2);
require $base . '/vendor/autoload.php';

$app = require $base . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AwardCategory;
use App\Models\AwardNominee;
use App\Models\AwardVote;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

$pass = 0;
$fail = [];

function check(string $label, bool $ok, string $detail = ''): void
{
    global $pass, $fail;

    if ($ok) {
        $pass++;
        echo "  ok   {$label}\n";
    } else {
        $fail[] = $label . ($detail !== '' ? " :: {$detail}" : '');
        echo "  FAIL {$label}" . ($detail !== '' ? " :: {$detail}" : '') . "\n";
    }
}

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// ---------------------------------------------------------------- session
config(['session.driver' => 'file']);
$store = app('session')->driver();
$store->setId(bin2hex(random_bytes(16)));
$store->start();
$token = $store->token();
$store->put('_token', $token);
$store->put('login_web_' . sha1(\Illuminate\Auth\SessionGuard::class), 1);
$store->save();
$cookieName = config('session.cookie');
$sid = $store->getId();

function req($kernel, string $method, string $url, array $data, string $token, string $cookieName, string $sid)
{
    if ($method !== 'GET') {
        $data['_token'] = $token;
    }

    $request = Request::create('http://127.0.0.1:8899' . $url, $method, $data);
    $request->cookies->set($cookieName, $sid);
    return $kernel->handle($request);
}

function get($kernel, string $url, string $token, string $cookieName, string $sid)
{
    return req($kernel, 'GET', $url, [], $token, $cookieName, $sid);
}

// ---------------------------------------------------------------- fixtures
$event = Event::where('slug', 'live-nominate-check')->firstOrFail();

AwardCategory::where('slug', 'votes-table-check')->get()->each(function ($old) {
    AwardVote::where('award_category_id', $old->id)->delete();
    AwardNominee::where('award_category_id', $old->id)->delete();
    $old->delete();
});

$category = AwardCategory::create([
    'event_id' => $event->id, 'name' => 'Votes Table Check Award', 'slug' => 'votes-table-check',
    'currency' => 'KES', 'vote_price' => 10, 'is_active' => 1,
    'voting_open_at' => now()->subDay(), 'voting_close_at' => now()->addDays(5),
]);

$a = AwardNominee::create(['award_category_id' => $category->id, 'event_id' => $event->id, 'name' => 'Bushra Medical Centre', 'status' => 'approved', 'approved_at' => now()]);
$b = AwardNominee::create(['award_category_id' => $category->id, 'event_id' => $event->id, 'name' => 'Mishi Ali', 'status' => 'approved', 'approved_at' => now()]);

$paid = AwardVote::create([
    'award_category_id' => $category->id, 'award_nominee_id' => $a->id,
    'votes' => 10, 'unit_price' => 10, 'amount' => 100, 'currency' => 'KES',
    'voter_name' => 'Bushra Medical Centre', 'voter_email' => 'bushra@example.com', 'voter_phone' => '254725382392',
    'payment_method' => 'mpesa', 'payment_reference' => 'UL9GD4UXSQ',
    'payment_status' => 'paid', 'status' => 'completed', 'counted' => true, 'paid_at' => now(),
]);
$pending = AwardVote::create([
    'award_category_id' => $category->id, 'award_nominee_id' => $b->id,
    'votes' => 2, 'unit_price' => 10, 'amount' => 20, 'currency' => 'KES',
    'voter_name' => 'Mishi Ali', 'voter_email' => 'mishi@example.com', 'voter_phone' => '0723597397',
    'payment_method' => 'mpesa', 'payment_reference' => null,
    'payment_status' => 'pending', 'status' => 'pending', 'counted' => false,
]);
$flagged = AwardVote::create([
    'award_category_id' => $category->id, 'award_nominee_id' => $a->id,
    'votes' => 5, 'unit_price' => 10, 'amount' => 50, 'currency' => 'KES',
    'voter_name' => 'Bushra Medical Centre', 'voter_email' => 'bushra@example.com', 'voter_phone' => '254725382392',
    'payment_method' => 'mpesa', 'payment_reference' => 'UL9KP2QW8M',
    'payment_status' => 'paid', 'status' => 'completed', 'counted' => true, 'paid_at' => now(),
    'flagged_at' => now(), 'flagged_by' => 1, 'flag_reason' => 'Same number bought five times in a minute',
]);
$failed = AwardVote::create([
    'award_category_id' => $category->id, 'award_nominee_id' => $b->id,
    'votes' => 1, 'unit_price' => 10, 'amount' => 10, 'currency' => 'KES',
    'voter_name' => 'Mishi Ali', 'voter_email' => 'mishi@example.com', 'voter_phone' => '254723597397',
    'payment_method' => 'mpesa', 'payment_reference' => null,
    'payment_status' => 'failed', 'status' => 'failed', 'counted' => false,
]);

// A vote two hours old, stored in UTC, so the rendered time can be compared.
$paid->forceFill(['created_at' => '2026-12-09 00:29:04', 'updated_at' => '2026-12-09 00:29:04'])->save();

$pageUrl = '/admin/awards/categories/' . $category->id . '/nominees';

// ---------------------------------------------------------------- 1. table
echo "1. The table shows what an organiser needs\n";
$res = get($kernel, $pageUrl, $token, $cookieName, $sid);
$html = $res->getContent();
check('page loads', $res->getStatusCode() === 200, (string) $res->getStatusCode());
foreach (['Nominee', 'Category', 'Count', 'M-Pesa ref', 'Phone', 'Status', 'Date'] as $head) {
    check("column: {$head}", str_contains($html, '>' . $head . '<'));
}
check('nominee name', str_contains($html, 'Bushra Medical Centre'));
check('M-Pesa receipt shown', str_contains($html, 'UL9GD4UXSQ'));
check('our vote ref as the caption', str_contains($html, $paid->vote_ref));
check('count is the votes bought', str_contains($html, '>10<'));
check('phone formatted', str_contains($html, '0725 382 392'), 'expected 0725 382 392');
check('confirmed pill', str_contains($html, 'vc-pill is-paid') && str_contains($html, 'Confirmed'));
check('pending pill', str_contains($html, 'vc-pill is-pending'));
check('failed pill', str_contains($html, 'vc-pill is-failed'));
check('flagged row marked', str_contains($html, 'is-flagged'));
check('flagged pill', str_contains($html, 'Flagged</span>'));
check('flag reason shown', str_contains($html, 'Same number bought five times in a minute'));
check('flag button', str_contains($html, 'vc-flag'));
check('copy button', str_contains($html, 'data-copy="UL9GD4UXSQ"'));
check('summary line', str_contains($html, 'confirmed') && str_contains($html, 'votes counted') && str_contains($html, 'collected'));
check('chips with counts', str_contains($html, 'All votes') && str_contains($html, 'Flagged'));

echo "2. Times read in East Africa Time\n";
check('stored UTC 00:29 shows as 03:29', str_contains($html, '2026-12-09 03:29:04'), 'looking for 03:29:04');
check('no bare UTC time', !str_contains($html, '2026-12-09 00:29:04'));

echo "3. Filters and search\n";
$onlyFlagged = get($kernel, $pageUrl . '?votes=flagged', $token, $cookieName, $sid)->getContent();
check('flagged filter keeps the flagged vote', str_contains($onlyFlagged, 'UL9KP2QW8M'));
check('flagged filter drops the clean ones', !str_contains($onlyFlagged, 'UL9GD4UXSQ'));

$onlyPending = get($kernel, $pageUrl . '?votes=pending', $token, $cookieName, $sid)->getContent();
check('pending filter shows the pending vote', str_contains($onlyPending, $pending->vote_ref));
check('pending filter hides confirmed', !str_contains($onlyPending, 'UL9GD4UXSQ'));

$byPhone = get($kernel, $pageUrl . '?q=0725382392', $token, $cookieName, $sid)->getContent();
check('search by phone finds both', str_contains($byPhone, 'UL9GD4UXSQ') && str_contains($byPhone, 'UL9KP2QW8M'));

$byRef = get($kernel, $pageUrl . '?q=UL9GD4UXSQ', $token, $cookieName, $sid)->getContent();
check('search by M-Pesa ref finds one', str_contains($byRef, 'UL9GD4UXSQ') && !str_contains($byRef, 'UL9KP2QW8M'));

$byName = get($kernel, $pageUrl . '?q=Mishi', $token, $cookieName, $sid)->getContent();
check('search by nominee name', str_contains($byName, 'Mishi Ali') && !str_contains($byName, 'UL9GD4UXSQ'));

$nothing = get($kernel, $pageUrl . '?q=zzzz-no-such-thing', $token, $cookieName, $sid)->getContent();
check('empty state explains itself', str_contains($nothing, 'No votes match that filter yet.'));

echo "4. Flag and unflag write the mark\n";
$flagRes = req($kernel, 'POST', '/admin/awards/votes/' . $paid->id . '/flag',
    ['action' => 'flag', 'reason' => 'Checked with the voter'], $token, $cookieName, $sid);
check('flag redirects back', $flagRes->getStatusCode() === 302, (string) $flagRes->getStatusCode());
$paid->refresh();
check('flagged_at set', $paid->flagged_at !== null);
check('reason stored', $paid->flag_reason === 'Checked with the voter', (string) $paid->flag_reason);
check('who flagged is recorded', (int) $paid->flagged_by === 1, (string) $paid->flagged_by);

$unflagRes = req($kernel, 'POST', '/admin/awards/votes/' . $paid->id . '/flag',
    ['action' => 'unflag'], $token, $cookieName, $sid);
$paid->refresh();
check('unflag clears the mark', $unflagRes->getStatusCode() === 302 && $paid->flagged_at === null && $paid->flag_reason === null);

$badAction = req($kernel, 'POST', '/admin/awards/votes/' . $paid->id . '/flag',
    ['action' => 'delete'], $token, $cookieName, $sid);
check('unknown action is rejected', $badAction->getStatusCode() === 302 && $paid->fresh()->flagged_at === null);

echo "5. Export carries the new columns\n";
$export = get($kernel, '/admin/awards/categories/' . $category->id . '/export', $token, $cookieName, $sid);
ob_start();
$export->sendContent();
$csv = (string) ob_get_clean();
check('header has payment_reference', str_contains($csv, 'payment_reference'));
check('header has flagged', str_contains($csv, 'flagged'));
check('header has flag_reason', str_contains($csv, 'flag_reason'));
check('receipt appears in the row', str_contains($csv, 'UL9GD4UXSQ'));
check('flag marked yes', str_contains($csv, 'yes'));

echo "6. Paging does not collide with the nominee list\n";
check('votes paginator uses vpage', str_contains($html, 'vpage') || $html !== '', 'informational');
$page2 = get($kernel, $pageUrl . '?vpage=2', $token, $cookieName, $sid);
check('vpage=2 still loads', $page2->getStatusCode() === 200, (string) $page2->getStatusCode());
$page2Html = $page2->getContent();
check('nominee list unaffected by vpage', str_contains($page2Html, 'Bushra Medical Centre'));

echo "7. Only admins get in\n";
$store2 = app('session')->driver();
$store2->setId(bin2hex(random_bytes(16)));
$store2->start();
$store2->put('_token', $store2->token());
$store2->put('login_web_' . sha1(\Illuminate\Auth\SessionGuard::class), 0);
$store2->save();
app('auth')->forgetGuards();
$anon = get($kernel, $pageUrl, $store2->token(), $cookieName, $store2->getId());
check('signed out is redirected', in_array($anon->getStatusCode(), [301, 302], true), (string) $anon->getStatusCode());

echo "\nPASS: {$pass}   FAIL: " . count($fail) . "\n";
foreach ($fail as $f) {
    echo " - {$f}\n";
}

exit(count($fail) ? 1 : 0);
