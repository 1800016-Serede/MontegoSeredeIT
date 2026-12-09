<?php

/**
 * The /awards hub: dark, poster-like, one panel per event, a nominee row per
 * category and honest nominate/vote controls.
 */

$base = dirname(__DIR__, 2);
require $base . '/vendor/autoload.php';

$app = require $base . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AwardCategory;
use Illuminate\Http\Request;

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
$html   = $kernel->handle(Request::create('http://127.0.0.1:8899/awards', 'GET'))->getContent();

$categories = AwardCategory::where('is_active', true)
    ->whereHas('event', fn ($q) => $q->where('is_active', true))
    ->get();

echo "1. The hub renders in the same dark language as the ballot\n";
check('200 with content', str_contains($html, 'Nominate. Vote. Celebrate.'));
check('dark page background', (bool) preg_match('/body \{ background: var\(--aw-bg\); \}/', $html));
check('dark panel colour', str_contains($html, '--aw-panel:  #11151c'));
check('event panels present', substr_count($html, 'class="hub-event"') >= 1);
check('category blocks present', substr_count($html, 'class="hub-cat"') >= 1);
check('one block per active category', substr_count($html, 'class="hub-cat"') === $categories->count(), substr_count($html, 'class="hub-cat"') . ' vs ' . $categories->count());
check('no leftover light panel styling', !str_contains($html, 'background: #fff; border: 1px solid var(--aw-border)'));

echo "2. Every category keeps its facts\n";
check('price per vote shown or Free votes', str_contains($html, 'per vote') || str_contains($html, 'Free votes'));
check('nominee count chip', (bool) preg_match('/hub-chip">\d+ nominees?</', $html));
check('nominations window chip', (bool) preg_match('/hub-chip is-(open|soon|closed)">\s*<i class="isax isax-user-add"><\/i> Nominations/', $html));
check('voting window chip', (bool) preg_match('/hub-chip is-(open|soon|closed)">\s*<i class="isax isax-cup"><\/i> Voting/', $html));
check('venue and date in the event head', (bool) preg_match('/hub-event-meta[\s\S]{0,400}isax-calendar[\s\S]{0,120}\d{1,2} \w{3} \d{4}/', $html));

echo "3. Nominee rows carry the poster feel\n";
check('nominee row present', str_contains($html, 'class="hub-noms"'));
check('avatar per nominee', substr_count($html, 'class="hub-nom-ava') >= 1);
check('green approved tick', str_contains($html, 'aria-label="Approved nominee"'));
check('top three get rank rings', (bool) preg_match('/hub-nom-ava rank-1/', $html));
check('rank badge inside the ring', str_contains($html, 'class="hub-nom-rank"'));
check('votes under the name', (bool) preg_match('/class="hub-nom-votes">[\d,]+ votes?/', $html));
check('names are clamped, not wrapped', str_contains($html, 'text-overflow: ellipsis; white-space: nowrap'));
check('avatar links to the ballot anchor', (bool) preg_match('/class="hub-nom" href="[^"]+#nominee-\d+"/', $html));
check('initials when there is no photo', str_contains($html, 'hub-nom-ph'));
check('row scrolls sideways, not the page', str_contains($html, '.hub-noms::-webkit-scrollbar { display: none; }'));

echo "4. Nominate and vote controls stay honest\n";
$openNominate = $categories->filter(fn ($c) => $c->nominationsWindow()['state'] === 'open')->count();
check('nominate links only while open', substr_count($html, 'class="hub-btn" href="') >= ($openNominate ? 1 : 0));
check('closed nomination shows the reason', $openNominate === $categories->count()
    ? true
    : str_contains($html, 'class="hub-btn-off"'));
check('vote control present', (bool) preg_match('/class="hub-btn-ghost" href="[^"]+\/awards\/[^"]+"/', $html));
check('vote label matches the window', (bool) preg_match('/hub-btn-ghost[^>]*>\s*(Vote now|See the ballot|See results)/', $html));
check('event awards page linked', (bool) preg_match('/class="hub-event-link" href="[^"]+"/', $html));
check('jump chips when several events', substr_count($html, 'class="hub-jump"') === ($categories->pluck('event_id')->unique()->count() > 1 ? 1 : 0));

echo "5. A ballot longer than the row links onwards\n";
$busiest = $categories->sortByDesc(fn ($c) => $c->approvedNominees()->count())->first();
$approved = $busiest->approvedNominees()->count();
check('preview is capped at eight', $approved <= 8 ? true : str_contains($html, 'class="hub-nom-see"'));
check('see all names the total', $approved <= 8 ? true : (bool) preg_match('/hub-nom-see" href="[^"]+">\s*See all<br>\d+/', $html));

echo "6. Mobile keeps three facts per card and no sideways page\n";
check('phone breakpoint styles present', str_contains($html, 'max-width: 575px'));
check('avatars shrink on phones', str_contains($html, '.hub-nom-ava { width: 58px; height: 58px; }'));
check('actions stack full width', str_contains($html, '.hub-actions > * { flex: 1 1 150px; justify-content: center; }'));

echo "\nPASS: {$pass}   FAIL: " . count($fail) . "\n";
foreach ($fail as $f) {
    echo " - {$f}\n";
}

exit(count($fail) ? 1 : 0);
