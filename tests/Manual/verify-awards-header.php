<?php

/**
 * The site header is a transparent overlay written for a dark hero: white
 * text and a white logo. On the award vote checkout and the payment status
 * page the top of the page is light, so the header disappeared. Those pages
 * now ask for the solid header via @section('body_class', 'header-solid').
 */

$base = dirname(__DIR__, 2);
require $base . '/vendor/autoload.php';

$app = require $base . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\AwardCategory;
use App\Models\AwardNominee;
use App\Models\AwardVote;
use App\Models\Event;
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

function get($kernel, string $url): string
{
    return $kernel->handle(Request::create('http://127.0.0.1:8899' . $url, 'GET'))->getContent();
}

function bodyTag(string $html): string
{
    preg_match('/<body[^>]*>/', $html, $m);

    return $m[0] ?? '';
}

// An open category with a nominee and a pending vote to look at.
$category = AwardCategory::where('is_active', 1)
    ->where('voting_open_at', '<=', now())
    ->where('voting_close_at', '>=', now())
    ->whereHas('nominees', fn ($q) => $q->where('status', 'approved'))
    ->firstOrFail();

$nominee = $category->nominees()->where('status', 'approved')->firstOrFail();
$event = Event::findOrFail($category->event_id);
$vote = AwardVote::where('award_category_id', $category->id)->first();

echo "1. Vote checkout gets a visible header\n";
$voteHtml = get($kernel, '/events/' . $event->slug . '/awards/' . $category->slug . '/vote/' . $nominee->id);
check('page loads', str_contains($voteHtml, 'Your vote') || str_contains($voteHtml, 'Your details'));
check('body asks for the solid header', str_contains(bodyTag($voteHtml), 'header-solid'), bodyTag($voteHtml));
check('header stylesheet is linked', str_contains($voteHtml, 'header-solid.css'));
check('content clears the header', str_contains($voteHtml, '.pv-wrap { max-width: 1080px; margin: 0 auto; padding: 30px 20px 72px; }'));

echo "2. Payment status page too\n";
if ($vote) {
    $pendingHtml = get($kernel, '/awards/payment/' . $vote->vote_ref);
    check('body asks for the solid header', str_contains(bodyTag($pendingHtml), 'header-solid'), bodyTag($pendingHtml));
    check('content clears the header', str_contains($pendingHtml, '.aw-wrap { padding: 40px 0 90px; }'));
} else {
    check('payment status page has a vote to show', false, 'no award vote in this database');
}

echo "3. Dark-hero pages keep the transparent header\n";
$categoryHtml = get($kernel, '/events/' . $event->slug . '/awards/' . $category->slug);
check('category page has no solid header', !str_contains(bodyTag($categoryHtml), 'header-solid'), bodyTag($categoryHtml));
check('category page still has its dark hero', str_contains($categoryHtml, 'aw-head'));

$hubHtml = get($kernel, '/awards');
check('hub has no solid header', !str_contains(bodyTag($hubHtml), 'header-solid'), bodyTag($hubHtml));
check('hub still has its dark hero', str_contains($hubHtml, 'hub-hero'));

echo "4. The stylesheet itself\n";
$css = (string) @file_get_contents($base . '/public/build/css/header-solid.css');
check('css file exists', $css !== '');
check('header turns solid', str_contains($css, 'body.header-solid .main-header') && str_contains($css, 'background: #ffffff'));
check('header is in flow', str_contains($css, 'position: relative'));
check('dark logo is shown', str_contains($css, 'body.header-solid .header-logo.logo-dark { display: block; }'));
check('menu links go dark', str_contains($css, 'color: #111827'));
check('dark mode keeps a light logo', str_contains($css, '[data-theme-mode="dark"] body.header-solid .header-logo.logo-white { display: block; }'));

echo "\nPASS: {$pass}   FAIL: " . count($fail) . "\n";
foreach ($fail as $f) {
    echo " - {$f}\n";
}

exit(count($fail) ? 1 : 0);
