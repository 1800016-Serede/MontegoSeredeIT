<?php

/**
 * The payment status screen after a vote fails.
 *
 * "Check now" used to be a plain link to the JSON endpoint, so pressing it
 * replaced the page with raw JSON. It now checks in place, shows a failed
 * state with the gateway reason and a way to try again.
 */

$base = dirname(__DIR__, 2);
require $base . '/vendor/autoload.php';

$app = require $base . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AwardCategory;
use App\Models\AwardNominee;
use App\Models\AwardVote;
use App\Services\AwardVoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

$pass = 0;
$fail = [];
$made = [];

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

function get($kernel, string $url): string
{
    return $kernel->handle(Request::create('http://127.0.0.1:8899' . $url, 'GET'))->getContent();
}

function jsonGet($kernel, string $url): array
{
    $res = $kernel->handle(Request::create('http://127.0.0.1:8899' . $url, 'GET', [], [], [], ['HTTP_ACCEPT' => 'application/json']));

    return json_decode($res->getContent(), true) ?: [];
}

function makeVote(AwardVote $like, string $ref, array $attrs): AwardVote
{
    global $made;

    $vote = $like->replicate();
    $vote->vote_ref = $ref;
    $vote->uuid = (string) Str::uuid();
    $vote->counted = false;
    $vote->paid_at = null;
    $vote->failure_reason = null;
    foreach ($attrs as $k => $v) {
        $vote->{$k} = $v;
    }
    $vote->save();
    $made[] = $vote->id;

    return $vote;
}

// An open category with a nominee, and a template row to copy.
$category = AwardCategory::where('is_active', 1)
    ->where('voting_open_at', '<=', now())
    ->where('voting_close_at', '>=', now())
    ->whereHas('nominees', fn ($q) => $q->where('status', 'approved'))
    ->firstOrFail();

$nominee = $category->nominees()->where('status', 'approved')->firstOrFail();
$template = AwardVote::where('award_category_id', $category->id)->firstOrFail();

$stamp = Str::upper(Str::random(6));

$failed = makeVote($template, 'VTTFAIL' . $stamp, [
    'payment_status' => 'failed',
    'status'         => 'failed',
    'failure_reason' => 'M-Pesa payment failed: DS-1211 The transaction was cancelled by the user',
]);

$pending = makeVote($template, 'VTTPEND' . $stamp, [
    'payment_status' => 'pending',
    'status'         => 'pending',
    'payment_reference' => 'ws_CO_TEST' . $stamp,
]);

$paid = makeVote($template, 'VTTPAID' . $stamp, [
    'payment_status' => 'paid',
    'status'         => 'completed',
    'counted'        => true,
    'paid_at'        => now(),
]);

echo "1. A failed vote shows a failed page, not a spinner\n";
$html = get($kernel, '/awards/payment/' . $failed->vote_ref);
check('headline says payment not completed', str_contains($html, 'Payment not completed'));
check('failed icon is shown', (bool) preg_match('/id="iconFailed" class="aw-icon aw-icon-failed"\s*>/', $html));
check('spinner is hidden', (bool) preg_match('/id="iconPending" class="aw-spinner"\s+style="display:none"/', $html));
check('check now is hidden', (bool) preg_match('/id="checkBtn"\s+style="display:none"/', $html));
check('try again is offered', !preg_match('/id="retryBtn"[^>]*style="display:none"/', $html)
    && str_contains($html, '/vote/' . $nominee->id));
check('gateway reason is shown', str_contains($html, 'The transaction was cancelled by the user'));
check('gateway prefix is stripped', !str_contains($html, 'M-Pesa payment failed: DS-1211'));
check('voter is told no votes were added', str_contains($html, 'no votes were added'));

echo "2. Check now no longer links to the JSON endpoint\n";
check('check now is a button', str_contains($html, 'id="checkBtn"'));
check('no anchor to /status on the page', !preg_match('/<a[^>]+href="[^"]*\/status"/', $html));
check('the button is wired to fetch', str_contains($html, "el.check.addEventListener('click'"));
$failedBranch = substr($html, (int) strpos($html, "data.state === 'failed'"), 700);
check('the failure branch never navigates', !str_contains($failedBranch, 'location.href'));

echo "3. The status endpoint explains the failure\n";
$json = jsonGet($kernel, '/awards/payment/' . $failed->vote_ref . '/status');
check('found', ($json['found'] ?? false) === true);
check('state is failed', ($json['state'] ?? null) === 'failed');
check('reason is passed through', str_contains((string) ($json['reason'] ?? ''), 'cancelled by the user'));
check('retry points at the vote page', str_contains((string) ($json['retry'] ?? ''), '/vote/' . $nominee->id));
check('back points at the category', str_contains((string) ($json['back'] ?? ''), $category->slug));
check('no redirect while failed', array_key_exists('redirect', $json) && $json['redirect'] === null);

echo "3b. Try again carries the same number of votes\n";
check('retry keeps the vote count', str_contains((string) ($json['retry'] ?? ''), 'votes=' . $failed->votes));
$retryHtml = get($kernel, '/events/' . $category->event->slug . '/awards/' . $category->slug . '/vote/' . $nominee->id . '?votes=' . $failed->votes);
check('checkout reads the count back', str_contains($retryHtml, 'var preselect = Number(' . $failed->votes . ')'));

echo "4. Pending and paid states are unchanged in spirit\n";
$pendingHtml = get($kernel, '/awards/payment/' . $pending->vote_ref);
check('pending shows the spinner', (bool) preg_match('/id="iconPending" class="aw-spinner"\s*>/', $pendingHtml));
check('pending shows check now', (bool) preg_match('/id="checkBtn"\s*>/', $pendingHtml));
check('pending hides try again', (bool) preg_match('/id="retryBtn"[^>]*style="display:none"/', $pendingHtml));

$paidHtml = get($kernel, '/awards/payment/' . $paid->vote_ref);
check('paid says payment confirmed', str_contains($paidHtml, 'Payment confirmed'));
check('paid hides check now', (bool) preg_match('/id="checkBtn"\s+style="display:none"/', $paidHtml));
check('paid hides try again', (bool) preg_match('/id="retryBtn"[^>]*style="display:none"/', $paidHtml));

$paidJson = jsonGet($kernel, '/awards/payment/' . $paid->vote_ref . '/status');
check('paid json redirects', str_contains((string) ($paidJson['redirect'] ?? ''), $category->slug));
check('paid json state', ($paidJson['state'] ?? null) === 'paid');

echo "5. Failing a vote keeps the reason\n";
$victim = makeVote($template, 'VTTWHY' . $stamp, ['payment_status' => 'pending', 'status' => 'pending']);
app(AwardVoteService::class)->failVote($victim, 'M-Pesa payment failed: Insufficient funds on the account');
$victim->refresh();
check('marked failed', $victim->status === 'failed' && $victim->payment_status === 'failed');
check('reason stored', str_contains((string) $victim->failure_reason, 'Insufficient funds'));
check('long reasons are trimmed', strlen((string) $victim->failure_reason) <= 240);

$counted = makeVote($template, 'VTTKEEP' . $stamp, [
    'payment_status' => 'paid', 'status' => 'completed', 'counted' => true, 'paid_at' => now(),
]);
app(AwardVoteService::class)->failVote($counted, 'late failure');
$counted->refresh();
check('a counted vote is never failed', $counted->status === 'completed' && $counted->payment_status === 'paid');

echo "6. No dead ends when the window has closed\n";
$closedVote = makeVote($template, 'VTTCLOS' . $stamp, [
    'payment_status' => 'failed',
    'status'         => 'failed',
]);
// Close this category for a moment, then put it back exactly as it was.
$before = [$category->voting_open_at, $category->voting_close_at];
try {
    $category->forceFill(['voting_close_at' => now()->subDay()])->save();
    $closedJson = jsonGet($kernel, '/awards/payment/' . $closedVote->vote_ref . '/status');
    check('no retry once voting closed', array_key_exists('retry', $closedJson) && $closedJson['retry'] === null);
    $closedHtml = get($kernel, '/awards/payment/' . $closedVote->vote_ref);
    check('try again is not rendered', (bool) preg_match('/id="retryBtn"[^>]*style="display:none"/', $closedHtml));
    check('back link is still there', str_contains($closedHtml, 'aw-actions'));
} finally {
    $category->forceFill(['voting_open_at' => $before[0], 'voting_close_at' => $before[1]])->save();
}
check('window restored', $category->fresh()->votingOpen());

echo "7. A failed nomination gets the same treatment\n";
$nomineeRow = $category->nominees()->create([
    'event_id'         => $category->event_id,
    'name'             => 'Status Test ' . $stamp,
    'slug'             => 'status-test-' . strtolower($stamp),
    'status'           => 'rejected',
    'payment_status'   => 'failed',
    'rejection_reason' => 'Nomination fee was not paid',
    'nomination_ref'   => 'NTST' . $stamp,
]);
$nomHtml = get($kernel, '/awards/payment/' . $nomineeRow->nomination_ref);
check('nomination page says payment not completed', str_contains($nomHtml, 'Payment not completed'));
check('nomination reason shown', str_contains($nomHtml, 'Nomination fee was not paid'));
check('nomination offers another try', str_contains($nomHtml, 'Nominate again'));
$nomineeRow->delete();

echo "\nCleaning up\n";
AwardVote::whereIn('id', $made)->delete();
check('test votes removed', AwardVote::whereIn('id', $made)->count() === 0);

echo "\nPASS: {$pass}   FAIL: " . count($fail) . "\n";
foreach ($fail as $f) {
    echo " - {$f}\n";
}

exit(count($fail) ? 1 : 0);
