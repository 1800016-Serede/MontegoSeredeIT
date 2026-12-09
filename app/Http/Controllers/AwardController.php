<?php

namespace App\Http\Controllers;

use App\Models\AwardCategory;
use App\Models\Event;
use App\Services\AwardVoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * Public awards pages: category overview, nominee leaderboard, nominations.
 */
class AwardController extends Controller
{
    public function __construct(
        protected AwardVoteService $awardVotes,
    ) {}

    /**
     * GET /events/{event}/awards
     */
    public function index(Event $event)
    {
        $this->guardEvent($event);

        // Eight nominees per category fills one row of poster cards on a wide
        // screen; the count alongside comes from withCount so it stays true.
        $categories = $event->awardCategories()
            ->where('is_active', true)
            ->with(['approvedNominees' => fn ($q) => $q->limit(8)])
            ->withCount(['nominees as approved_count' => fn ($q) => $q->where('status', 'approved')])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        if ($categories->isEmpty()) {
            abort(404);
        }

        $totalVotes = $event->awardCategories()
            ->join('award_nominees', 'award_nominees.award_category_id', '=', 'award_categories.id')
            ->sum('award_nominees.votes_count');

        // Straight-line entry points: the first category someone can actually
        // nominate in or vote in, plus plain-language windows for the hero.
        $nominateCategory = $categories->first(fn ($c) => $c->nominationsOpen());
        $voteCategory     = $categories->first(fn ($c) => $c->votingOpen());

        $nominateLink = $nominateCategory
            ? route('awards.nominate', ['event' => $event->slug, 'category' => $nominateCategory->slug])
            : null;

        $voteLink = $voteCategory
            ? route('awards.category', ['event' => $event->slug, 'category' => $voteCategory->slug])
            : ($categories->first()
                ? route('awards.category', ['event' => $event->slug, 'category' => $categories->first()->slug])
                : null);

        $nominationWindow = $this->windowLabel($categories, 'nominations');
        $votingWindow     = $this->windowLabel($categories, 'voting');

        return view('awards.index', compact(
            'event', 'categories', 'totalVotes',
            'nominateLink', 'voteLink', 'nominationWindow', 'votingWindow'
        ));
    }

    /**
     * GET /awards
     *
     * Every awards event in one place, so anyone on the site can find the
     * categories open for nominations or voting without knowing an event URL.
     */
    public function hub()
    {
        $categories = AwardCategory::query()
            ->where('is_active', true)
            ->whereHas('event', fn ($q) => $q->where('is_active', true))
            // The hub shows a row of nominee avatars per category, so eight
            // keeps a full row without loading every ballot.
            ->with(['event', 'approvedNominees' => fn ($q) => $q->limit(8)])
            ->withCount('approvedNominees')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $events = $categories->groupBy('event_id')->map(function ($group) {
            return [
                'event'      => $group->first()->event,
                'categories' => $group,
            ];
        })->sortByDesc(fn ($row) => optional($row['event']->start_date)->timestamp ?? 0);

        $openNominations = $categories->filter(fn ($c) => $c->nominationsOpen())->count();
        $openVoting      = $categories->filter(fn ($c) => $c->votingOpen())->count();

        return view('awards.hub', compact('events', 'categories', 'openNominations', 'openVoting'));
    }

    /**
     * GET /events/{event}/awards/{category}
     */
    public function show(Event $event, string $category)
    {
        $this->guardEvent($event);

        $awardCategory = $this->resolveCategory($event, $category);

        $nominees = $awardCategory->approvedNominees()->get();

        $packages = $awardCategory->effectiveVotePackages();

        return view('awards.category', [
            'event'         => $event,
            'category'      => $awardCategory,
            'nominees'      => $nominees,
            'packages'      => $packages,
            'leaderboard'   => $nominees->take(10),
            'totalVotes'    => $nominees->sum('votes_count'),
            'votingOpen'    => $awardCategory->votingOpen(),
            'nominationsOpen' => $awardCategory->nominationsOpen(),
        ]);
    }

    /**
     * GET /events/{event}/awards/{category}/nominate
     */
    public function createNomination(Event $event, string $category)
    {
        $this->guardEvent($event);

        $awardCategory = $this->resolveCategory($event, $category);

        if (!$awardCategory->nominationsOpen()) {
            return redirect()
                ->route('awards.category', ['event' => $event->slug, 'category' => $awardCategory->slug])
                ->with('error', 'Nominations are closed for this category.');
        }

        return view('awards.nominate', [
            'event'    => $event,
            'category' => $awardCategory,
        ]);
    }

    /**
     * POST /events/{event}/awards/{category}/nominate
     */
    public function storeNomination(Event $event, string $category, Request $request)
    {
        $this->guardEvent($event);

        $awardCategory = $this->resolveCategory($event, $category);

        if (!$awardCategory->nominationsOpen()) {
            return back()->withErrors(['general' => 'Nominations are closed for this category.'])->withInput();
        }

        $validator = Validator::make($request->all(), [
            'name'             => ['required', 'string', 'max:150'],
            'organisation'     => ['nullable', 'string', 'max:150'],
            'role_title'       => ['nullable', 'string', 'max:150'],
            'bio'              => ['nullable', 'string', 'max:1500'],
            'photo'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image'            => ['nullable', 'string', 'max:500'],
            'contact_email'    => ['nullable', 'email', 'max:190'],
            'contact_phone'    => ['nullable', 'string', 'max:30'],
            'nominator_name'   => ['required', 'string', 'max:150'],
            'nominator_email'  => ['required', 'email', 'max:190'],
            'nominator_phone'  => ['required', 'string', 'regex:/^(\+?254|0)[17]\d{8}$/'],
            'payment_method'   => ['nullable', 'in:mpesa,card'],
            'consent'          => ['accepted'],
        ], [
            'nominator_phone.regex' => 'Please enter a valid Kenyan phone number (e.g. 0712345678).',
            'consent.accepted'      => 'Please confirm you have permission to nominate this person or business.',
            'photo.image'           => 'That file is not an image. Use a JPG, PNG or WebP photo.',
            'photo.mimes'           => 'Use a JPG, PNG or WebP photo.',
            'photo.max'             => 'That photo is larger than 4 MB. Please choose a smaller one.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();

        // A photo the nominator uploads wins over a pasted URL.
        if ($request->hasFile('photo')) {
            $data['image'] = $request->file('photo')->store('awards/nominees', 'public');
        }

        try {
            $nominee = $this->awardVotes->submitNomination($awardCategory, $data);
        } catch (\Throwable $e) {
            Log::error('Nomination failed', [
                'category' => $awardCategory->id,
                'error'    => $e->getMessage(),
            ]);

            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }

        $categoryUrl = route('awards.category', ['event' => $event->slug, 'category' => $awardCategory->slug]);

        // Free nominations: done.
        if (!$awardCategory->requires_nomination_payment) {
            return redirect($categoryUrl)->with(
                'success',
                $awardCategory->require_approval
                    ? 'Nomination received. It will appear on the ballot once approved.'
                    : 'Nomination received and added to the ballot.'
            );
        }

        // Paid nomination: collect the fee before it is considered submitted.
        $method = $request->get('payment_method', 'mpesa');

        if ($method === 'card') {
            $url = $this->awardVotes->createNominationStripeSession($nominee);

            if (!$url) {
                return redirect($categoryUrl)->with('error', 'Card payment is not available right now. Please try M-Pesa.');
            }

            return redirect()->away($url);
        }

        $result = $this->awardVotes->initiateNominationMpesa($nominee);

        if (!($result['success'] ?? false)) {
            return redirect($categoryUrl)->with('error', $result['message'] ?? 'M-Pesa payment could not be started.');
        }

        return redirect()
            ->route('awards.payment.pending', ['ref' => $nominee->nomination_ref])
            ->with('pending_message', 'Approve the M-Pesa prompt on your phone to submit your nomination.');
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    /**
     * "Open now, closes 14 Dec 00:00" / "Opens 14 Dec 00:00" for a date pair.
     */
    protected function windowLabel($categories, string $kind): string
    {
        $opens = $categories->map(fn ($c) => $kind === 'nominations'
                ? $c->effectiveNominationsOpenAt()
                : $c->effectiveVotingOpenAt())
            ->filter()->sort()->first();

        $closes = $categories->map(fn ($c) => $kind === 'nominations'
                ? $c->effectiveNominationsCloseAt()
                : $c->effectiveVotingCloseAt())
            ->filter()->sort()->last();

        $now = now();

        if (!$opens && !$closes) {
            return 'Dates to be announced';
        }

        if ($opens && $now->lt($opens)) {
            return 'Opens ' . $opens->format('j M, H:i');
        }

        if ($closes && $now->gt($closes)) {
            return 'Closed ' . $closes->format('j M');
        }

        return $closes
            ? 'Open now, closes ' . $closes->format('j M, H:i')
            : 'Open now';
    }

    protected function guardEvent(Event $event): void
    {
        if (!$event->is_active) {
            abort(404);
        }
    }

    protected function resolveCategory(Event $event, string $slug): AwardCategory
    {
        $category = $event->awardCategories()->where('slug', $slug)->first();

        if (!$category || !$category->is_active) {
            abort(404);
        }

        return $category;
    }
}
