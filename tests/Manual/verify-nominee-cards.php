<?php

/**
 * Nominee poster cards and the event poster cards.
 *
 * The event awards page and the category ballot show nominees as poster cards:
 * ranking badge, share, photo, name and a vote button, three across on a phone.
 */

$base = dirname(__DIR__, 2);
require $base . '/vendor/autoload.php';

$app = require $base . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AwardCategory;
use App\Models\AwardNominee;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

function get($kernel, string $url): string
{
    return $kernel->handle(Request::create('http://127.0.0.1:8899' . $url, 'GET'))->getContent();
}

// The busiest category, so the page carries every ranking badge.
$category = AwardCategory::where('is_active', 1)
    ->withCount(['nominees as approved_count' => fn ($q) => $q->where('status', 'approved')])
    ->orderByDesc('approved_count')
    ->firstOrFail();

$event = $category->event;
$awardsUrl = '/events/' . $event->slug . '/awards';
$ballotUrl = $awardsUrl . '/' . $category->slug;

echo "1. The event awards page renders poster cards\n";
$html = get($kernel, $awardsUrl);
check('grid present', str_contains($html, 'class="nm-grid"'));
check('cards present', substr_count($html, 'class="nm-card"') >= 1);
check('rank badge first', (bool) preg_match('/nm-rank nm-rank-1">1st</', $html));
check('rank badge second', (bool) preg_match('/nm-rank nm-rank-2">2nd</', $html));
check('third is bronze', (bool) preg_match('/nm-rank nm-rank-3">3rd</', $html));
check('fourth is neutral', (bool) preg_match('/nm-rank nm-rank-x">4th</', $html));
check('share button present', str_contains($html, 'class="nm-share"'));
check('share carries a deep link', (bool) preg_match('/data-share-url="[^"]+#nominee-\d+"/', $html));
check('share has an accessible label', (bool) preg_match('/aria-label="Share [^"]+"/', $html));
check('vote button present', (bool) preg_match('/class="nm-vote"[^>]*href="[^"]+\/vote\/\d+"/', $html));
check('card is clickable', (bool) preg_match('/class="nm-hit" href="[^"]+\/vote\/\d+"/', $html));
check('votes are shown', (bool) preg_match('/class="nm-votes">[\d,]+ votes?/', $html));
check('no legacy list rows', !str_contains($html, 'class="aw-nominee"'));

echo "2. Card markup is valid and shareable\n";
check('share button is not inside a link', !preg_match('/<a[^>]*>\s*<button[^>]*nm-share/', $html));
check('share icon is inline svg', (bool) preg_match('/class="nm-share"[\s\S]{0,400}<svg/', $html));
check('toast helper is wired', str_contains($html, "document.addEventListener('click'"));
check('clipboard fallback exists', str_contains($html, 'navigator.clipboard'));
check('native share used when available', str_contains($html, 'navigator.share'));
check('ordinal helper is local', !str_contains($html, 'Str::ordinal'));

echo "3. Three cards across on a phone, no sideways scroll\n";
check('mobile 3-column rule', (bool) preg_match('/max-width: 767\.98px\)\s*\{\s*\.nm-grid \{ grid-template-columns: repeat\(3, minmax\(0, 1fr\)\)/', $html));
check('tiny phones fall back to 2', str_contains($html, 'max-width: 359.98px'));
check('card ratio is portrait', str_contains($html, 'aspect-ratio: 3 / 4'));
check('placeholder styling exists', str_contains($html, '.nm-ph'));
check('share touch target is padded', str_contains($html, '.nm-share::after'));

echo "4. The ballot page uses the same cards\n";
$ballot = get($kernel, $ballotUrl);
check('ballot grid', str_contains($ballot, 'class="nm-grid"'));
check('ballot heading', str_contains($ballot, 'The ballot'));
check('ballot shows a nominee count', (bool) preg_match('/aw-ballot-sub">[\s\S]{0,120}nominee/', $ballot));
check('ballot keeps the leaderboard', str_contains($ballot, 'Leaderboard'));
check('ballot card links to checkout', (bool) preg_match('/class="nm-vote"[^>]*\/vote\/\d+/', $ballot));

echo "5. Closed voting is honest, not a dead link\n";
$window = [$category->voting_open_at, $category->voting_close_at];
try {
    $category->forceFill(['voting_close_at' => now()->subDay()])->save();
    $closed = get($kernel, $awardsUrl);
    $open  = strpos($closed, 'id="category-' . $category->id . '"');
    $next  = strpos($closed, '<div class="aw-block"', $open + 10);
    $block = substr($closed, $open, $next === false ? 20000 : $next - $open);
    check('closed card says so', str_contains($block, 'Voting closed'));
    check('closed card is not a link', !preg_match('/class="nm-hit"/', $block));
    check('closed card has no vote href', !preg_match('/class="nm-vote"[^>]*href=/', $block));
    check('share still offered', str_contains($block, 'class="nm-share"'));
} finally {
    $category->forceFill(['voting_open_at' => $window[0], 'voting_close_at' => $window[1]])->save();
}
check('voting window restored', $category->fresh()->votingOpen());

echo "6. Long ballots are capped at eight with a way through\n";
$stamp = Str::upper(Str::random(5));
$extra = AwardCategory::create([
    'event_id'              => $event->id,
    'name'                  => 'Card Test Category ' . $stamp,
    'slug'                  => 'card-test-' . strtolower($stamp),
    'is_active'             => 1,
    'currency'              => 'KES',
    'vote_price'            => 10,
    'min_votes_per_order'   => 1,
    'max_votes_per_order'   => 100,
    'nominations_open_at'   => now()->subDay(),
    'nominations_close_at'  => now()->addDay(),
    'voting_open_at'        => now()->subDay(),
    'voting_close_at'       => now()->addDay(),
]);
$made = [];
foreach (range(1, 10) as $i) {
    $made[] = $extra->nominees()->create([
        'event_id'   => $event->id,
        'name'       => 'Card Nominee ' . $i . ' ' . $stamp,
        'slug'       => 'card-nominee-' . $i . '-' . strtolower($stamp),
        'status'     => 'approved',
        'votes_count'=> 100 - $i,
    ])->id;
}
try {
    $capped = get($kernel, $awardsUrl);
    $open   = (int) strpos($capped, 'id="category-' . $extra->id . '"');
    $next   = strpos($capped, '<div class="aw-block"', $open + 10);
    $block  = substr($capped, $open, $next === false ? 30000 : $next - $open);
    check('only eight cards rendered', substr_count($block, 'class="nm-card"') === 8, 'saw ' . substr_count($block, 'class="nm-card"'));
    check('a link to the full ballot', str_contains($block, 'See all 10 nominees'));
} finally {
    AwardNominee::whereIn('id', $made)->delete();
    $extra->delete();
}
check('test category removed', !AwardCategory::where('slug', 'card-test-' . strtolower($stamp))->exists());

echo "7. Event cards share the same language\n";
$eventsHtml = get($kernel, '/events');
check('event card present', str_contains($eventsHtml, 'class="event-card"'));
check('date chip present', str_contains($eventsHtml, 'class="event-date-chip"'));
check('image scrim present', str_contains($eventsHtml, 'class="event-scrim"'));
check('category chip present', str_contains($eventsHtml, 'class="category-badge"'));
check('availability chip present', str_contains($eventsHtml, 'avail-badge'));
check('poster image ratio', str_contains($eventsHtml, 'aspect-ratio: 16 / 10'));
check('price still shown', (bool) preg_match('/class="event-price">\s*From\s*<strong>KSh [\d,]+/', $eventsHtml));
check('whole card links to the event', (bool) preg_match('/class="event-hit" href="[^"]+\/events\/[^"]+"/', $eventsHtml));
check('cta present (link or sold out)', (bool) preg_match('/class="btn-get-tickets"/', $eventsHtml));
check('date and time on one line', (bool) preg_match('/event-meta-item[\s\S]{0,240}\d{1,2}:\d{2} [AP]M/', $eventsHtml));

echo "\nPASS: {$pass}   FAIL: " . count($fail) . "\n";
foreach ($fail as $f) {
    echo " - {$f}\n";
}

exit(count($fail) ? 1 : 0);
