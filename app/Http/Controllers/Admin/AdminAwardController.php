<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AwardCategory;
use App\Models\AwardNominee;
use App\Models\AwardVote;
use App\Models\AwardVotePackage;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Admin screens for awards: categories, nominees, vote bundles and results.
 */
class AdminAwardController extends Controller
{
    /**
     * GET /admin/awards
     */
    public function index(Request $request)
    {
        $categories = AwardCategory::with('event')
            ->withCount([
                'nominees',
                'nominees as approved_count' => fn ($q) => $q->where('status', 'approved'),
            ])
            ->when($request->filled('event_id'), fn ($q) => $q->where('event_id', $request->integer('event_id')))
            ->orderByDesc('id')
            ->get();

        $editing = $request->filled('edit')
            ? AwardCategory::find($request->integer('edit'))
            : null;

        $events = Event::orderByDesc('start_date')->get([
            'id', 'name', 'start_date',
            'awards_nominations_open_at', 'awards_nominations_close_at',
            'awards_voting_open_at', 'awards_voting_close_at',
        ]);

        // The event carries the nomination and voting window, so a new category
        // is prefilled from it and never has to ask for the same dates again.
        $dateDefaults = $events->mapWithKeys(function (Event $event) {
            return [$event->id => [
                'nominations_open_at'  => optional($event->awards_nominations_open_at)->format('Y-m-d\TH:i'),
                'nominations_close_at' => optional($event->awards_nominations_close_at)->format('Y-m-d\TH:i'),
                'voting_open_at'       => optional($event->awards_voting_open_at)->format('Y-m-d\TH:i'),
                'voting_close_at'      => optional($event->awards_voting_close_at)->format('Y-m-d\TH:i'),
                'event_start'          => optional($event->start_date)->format('Y-m-d\TH:i'),
            ]];
        });

        return view('admin.awards.index', [
            'categories'    => $categories,
            'events'        => $events,
            'editing'       => $editing,
            'dateDefaults'  => $dateDefaults,
        ]);
    }

    /**
     * POST /admin/awards/categories
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = AwardCategory::generateUniqueSlug($data['name'], $data['event_id']);

        $category = AwardCategory::create($data);

        Log::info('Award category created', ['id' => $category->id, 'admin' => auth()->id()]);

        return redirect()->route('admin.awards.index', ['event_id' => $category->event_id])
            ->with('success', 'Category "' . $category->name . '" created.');
    }

    /**
     * PUT /admin/awards/categories/{category}
     */
    public function update(Request $request, AwardCategory $category)
    {
        $data = $this->validated($request);

        if ($data['name'] !== $category->name) {
            $data['slug'] = AwardCategory::generateUniqueSlug($data['name'], $data['event_id']);
        }

        $category->update($data);

        return redirect()->route('admin.awards.index', ['event_id' => $category->event_id])
            ->with('success', 'Category updated.');
    }

    /**
     * DELETE /admin/awards/categories/{category}
     */
    public function destroy(AwardCategory $category)
    {
        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.awards.index')
            ->with('success', 'Category "' . $name . '" and its nominees were removed.');
    }

    /**
     * GET /admin/awards/categories/{category}
     */
    public function nominees(Request $request, AwardCategory $category)
    {
        $category->load('event');

        $status = $request->get('status', 'all');

        $nominees = $category->nominees()
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->orderByDesc('votes_count')
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        $stats = [
            'total'    => $category->nominees()->count(),
            'pending'  => $category->nominees()->where('status', 'pending')->count(),
            'approved' => $category->nominees()->where('status', 'approved')->count(),
            'votes'    => (int) $category->nominees()->sum('votes_count'),
            'revenue'  => (float) AwardVote::where('award_category_id', $category->id)
                ->where('payment_status', 'paid')
                ->sum('amount'),
        ];

        $packages = $category->votePackages()->get();

        // ---- Recent votes: filterable, searchable, flaggable ------------
        $voteFilter = $request->get('votes', 'all');
        $voteSearch = trim((string) $request->get('q', ''));

        $votesBase = fn () => AwardVote::where('award_category_id', $category->id);

        $voteStats = [
            'all'       => (clone $votesBase())->count(),
            'confirmed' => (clone $votesBase())->where('payment_status', 'paid')->count(),
            'pending'   => (clone $votesBase())->where('payment_status', 'pending')->count(),
            'failed'    => (clone $votesBase())->where('payment_status', 'failed')->count(),
            'flagged'   => (clone $votesBase())->whereNotNull('flagged_at')->count(),
            'votes'     => (int) (clone $votesBase())->where('counted', true)->sum('votes'),
            'revenue'   => (float) (clone $votesBase())->where('payment_status', 'paid')->sum('amount'),
        ];

        $recentVotes = AwardVote::with(['nominee', 'category'])
            ->where('award_category_id', $category->id)
            ->when($voteFilter === 'confirmed', fn ($q) => $q->where('payment_status', 'paid'))
            ->when($voteFilter === 'pending', fn ($q) => $q->where('payment_status', 'pending'))
            ->when($voteFilter === 'failed', fn ($q) => $q->where('payment_status', 'failed'))
            ->when($voteFilter === 'flagged', fn ($q) => $q->whereNotNull('flagged_at'))
            ->when($voteSearch !== '', function ($q) use ($voteSearch) {
                $like = '%' . $voteSearch . '%';

                // Phones are stored as 2547XXXXXXXX and typed as 07XXXXXXXX,
                // so a numeric search matches the last nine digits of either.
                $digits = preg_replace('/\D+/', '', $voteSearch);
                $tail = strlen($digits) >= 7 ? substr($digits, -9) : null;

                $q->where(function ($w) use ($like, $tail) {
                    $w->where('voter_name', 'like', $like)
                        ->orWhere('voter_email', 'like', $like)
                        ->orWhere('voter_phone', 'like', $like)
                        ->orWhere('vote_ref', 'like', $like)
                        ->orWhere('payment_reference', 'like', $like)
                        ->orWhere('referral_code', 'like', $like)
                        ->orWhereHas('nominee', fn ($n) => $n->where('name', 'like', $like));

                    if ($tail !== null) {
                        $w->orWhere('voter_phone', 'like', '%' . $tail . '%');
                    }
                });
            })
            ->orderByDesc('id')
            ->paginate(20, ['*'], 'vpage')
            ->withQueryString();

        return view('admin.awards.nominees', compact(
            'category', 'nominees', 'stats', 'packages', 'recentVotes', 'status',
            'voteStats', 'voteFilter', 'voteSearch'
        ));
    }

    /**
     * POST /admin/awards/votes/{vote}/flag
     *
     * Marks a vote for review, or clears the mark. Nothing is deleted and the
     * tally is untouched, so a flagged vote keeps its audit trail.
     */
    public function flagVote(Request $request, AwardVote $vote)
    {
        $data = $request->validate([
            'action' => 'required|in:flag,unflag',
            'reason' => 'nullable|string|max:255',
        ]);

        if ($data['action'] === 'unflag') {
            $vote->forceFill([
                'flagged_at'  => null,
                'flagged_by'  => null,
                'flag_reason' => null,
            ])->save();

            return back()->with('success', 'Vote ' . $vote->vote_ref . ' is no longer flagged.');
        }

        $vote->forceFill([
            'flagged_at'  => $vote->flagged_at ?: now(),
            'flagged_by'  => $vote->flagged_by ?: auth()->id(),
            'flag_reason' => $data['reason'] ?: $vote->flag_reason,
        ])->save();

        Log::warning('Award vote flagged for review', [
            'vote_ref' => $vote->vote_ref,
            'votes'    => $vote->votes,
            'amount'   => $vote->amount,
            'by'       => auth()->id(),
            'reason'   => $data['reason'] ?? null,
        ]);

        return back()->with('success', 'Vote ' . $vote->vote_ref . ' flagged for review.');
    }

    /**
     * POST /admin/awards/nominees/{nominee}/approve
     */
    /**
     * POST /admin/awards/categories/{category}/nominees
     *
     * Admins add shortlisted nominees directly; they are approved on creation
     * so they appear on the public ballot without going through the queue.
     */
    public function storeNominee(Request $request, AwardCategory $category)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'organisation' => 'nullable|string|max:255',
            'role_title'   => 'nullable|string|max:255',
            'bio'          => 'nullable|string|max:2000',
            'image'        => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('awards/nominees', 'public');
        }

        $nominee = AwardNominee::create([
            'award_category_id' => $category->id,
            'event_id'          => $category->event_id,
            'name'              => $data['name'],
            'slug'              => AwardNominee::generateUniqueSlug($data['name'], $category->id),
            'organisation'      => $data['organisation'] ?? null,
            'role_title'        => $data['role_title'] ?? null,
            'bio'               => $data['bio'] ?? null,
            'image'             => $data['image'] ?? null,
            'status'            => 'approved',
            'approved_at'       => now(),
        ]);

        Log::info('Award nominee added by admin', [
            'nominee'  => $nominee->id,
            'category' => $category->id,
            'admin'    => auth()->id(),
        ]);

        return redirect()->route('admin.awards.nominees', $category->id)
            ->with('success', '"' . $nominee->name . '" added to ' . $category->name . '.');
    }

    public function approve(AwardNominee $nominee)
    {
        $nominee->update([
            'status'           => 'approved',
            'approved_at'      => now(),
            'rejection_reason' => null,
        ]);

        return back()->with('success', $nominee->name . ' is now on the ballot.');
    }

    /**
     * POST /admin/awards/nominees/{nominee}/reject
     */
    public function reject(Request $request, AwardNominee $nominee)
    {
        $request->validate([
            'reason' => ['nullable', 'string', 'max:240'],
        ]);

        $nominee->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->get('reason'),
        ]);

        return back()->with('success', $nominee->name . ' was rejected.');
    }

    /**
     * DELETE /admin/awards/nominees/{nominee}
     */
    public function destroyNominee(AwardNominee $nominee)
    {
        $name = $nominee->name;
        $nominee->delete();

        return back()->with('success', $name . ' removed from the ballot.');
    }

    /**
     * POST /admin/awards/categories/{category}/packages
     */
    public function storePackage(Request $request, AwardCategory $category)
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:120'],
            'votes'      => ['required', 'integer', 'min:1', 'max:10000'],
            'price'      => ['required', 'numeric', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $category->votePackages()->create([
            'name'       => $data['name'],
            'votes'      => $data['votes'],
            'price'      => $data['price'],
            'currency'   => $category->currency,
            'is_active'  => true,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        return back()->with('success', 'Vote bundle added.');
    }

    /**
     * DELETE /admin/awards/packages/{package}
     */
    public function destroyPackage(AwardVotePackage $package)
    {
        $package->delete();

        return back()->with('success', 'Vote bundle removed.');
    }

    /**
     * GET /admin/awards/categories/{category}/export
     */
    public function exportVotes(AwardCategory $category)
    {
        $filename = 'award-votes-' . Str::slug($category->name) . '-' . now()->format('Ymd-His') . '.csv';

        $rows = AwardVote::with('nominee')
            ->where('award_category_id', $category->id)
            ->orderByDesc('id')
            ->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['vote_ref', 'nominee', 'votes', 'amount', 'currency', 'method', 'payment_status', 'status', 'voter_email', 'voter_phone', 'referral_code', 'payment_reference', 'flagged', 'flag_reason', 'created_at']);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->vote_ref,
                    $row->nominee?->name,
                    $row->votes,
                    $row->amount,
                    $row->currency,
                    $row->payment_method,
                    $row->payment_status,
                    $row->status,
                    $row->voter_email,
                    $row->voter_phone,
                    $row->referral_code,
                    $row->payment_reference,
                    $row->flagged_at ? 'yes' : 'no',
                    $row->flag_reason,
                    optional($row->created_at)->toDateTimeString(),
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------
    protected function validated(Request $request, bool $requireDates = false): array
    {
        $dateRule = 'nullable';

        $data = $request->validate([
            'event_id'                     => ['required', 'integer', 'exists:events,id'],
            'name'                         => ['required', 'string', 'max:150'],
            'description'                  => ['nullable', 'string', 'max:2000'],
            'image'                        => ['nullable', 'string', 'max:500'],
            'nominations_open_at'          => [$dateRule, 'date'],
            'nominations_close_at'         => [$dateRule, 'date', 'after_or_equal:nominations_open_at'],
            'voting_open_at'               => [$dateRule, 'date', 'after_or_equal:nominations_open_at'],
            'voting_close_at'              => [$dateRule, 'date', 'after_or_equal:voting_open_at'],
            'nomination_fee'               => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'vote_price'                   => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'currency'                     => ['required', 'string', 'size:3', 'alpha'],
            'min_votes_per_order'          => ['nullable', 'integer', 'min:1', 'max:1000'],
            'max_votes_per_order'          => ['nullable', 'integer', 'min:1', 'max:10000'],
            'free_votes_per_email_per_day' => ['nullable', 'integer', 'min:0', 'max:100'],
            'sort_order'                   => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        return [
            'event_id'                     => (int) $data['event_id'],
            'name'                         => $data['name'],
            'description'                  => $data['description'] ?? null,
            'image'                        => $data['image'] ?? null,
            'nominations_open_at'          => $data['nominations_open_at'] ?? null,
            'nominations_close_at'         => $data['nominations_close_at'] ?? null,
            'voting_open_at'               => $data['voting_open_at'] ?? null,
            'voting_close_at'              => $data['voting_close_at'] ?? null,
            'nomination_fee'               => $data['nomination_fee'] ?? 0,
            'vote_price'                   => $data['vote_price'] ?? 0,
            'currency'                     => Str::upper($data['currency']),
            'min_votes_per_order'          => (int) ($data['min_votes_per_order'] ?? 1),
            'max_votes_per_order'          => (int) ($data['max_votes_per_order'] ?? 100),
            'free_votes_per_email_per_day' => (int) ($data['free_votes_per_email_per_day'] ?? 1),
            'require_approval'             => $request->boolean('require_approval'),
            'is_active'                    => $request->boolean('is_active'),
            'sort_order'                   => (int) ($data['sort_order'] ?? 0),
        ];
    }
}
