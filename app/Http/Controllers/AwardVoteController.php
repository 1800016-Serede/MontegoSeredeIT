<?php

namespace App\Http\Controllers;

use App\Models\AwardNominee;
use App\Models\AwardVote;
use App\Models\Event;
use App\Services\AwardVoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * Public vote purchase, payment callbacks and status polling.
 */
class AwardVoteController extends Controller
{
    public function __construct(
        protected AwardVoteService $awardVotes,
        protected \App\Services\PaymentCallbackVerifier $callbackVerifier,
    ) {}

    /**
     * POST /events/{event}/awards/{category}/vote
     */
    /**
     * GET /events/{event}/awards/{category}/vote/{nominee} — the checkout page.
     *
     * Two steps on one page: choose the votes, then pay. Everything the totals
     * need is rendered server side, the browser only recalculates as you type.
     */
    public function create(Event $event, string $category, int $nominee)
    {
        $awardCategory = $event->awardCategories()->where('slug', $category)->first();

        if (!$awardCategory || !$awardCategory->is_active) {
            abort(404);
        }

        $nomineeModel = $awardCategory->nominees()
            ->where('id', $nominee)
            ->where('status', 'approved')
            ->first();

        if (!$nomineeModel) {
            abort(404);
        }

        $categoryUrl = route('awards.category', ['event' => $event->slug, 'category' => $awardCategory->slug]);

        if (!$awardCategory->votingOpen()) {
            return redirect($categoryUrl)
                ->with('error', 'Voting is ' . $awardCategory->votingWindow()['label'] . ' for this category.');
        }

        $packages = $awardCategory->effectiveVotePackages()->sortBy('votes')->values();

        // The best price per vote gets the POPULAR badge, but only when there is
        // a real choice to make.
        $popularId = null;
        if ($packages->count() >= 2) {
            $popularId = $packages
                ->sortBy(fn ($p) => ((float) $p->price) / max(1, (int) $p->votes))
                ->first()?->id;
        }

        $minVotes = max(1, (int) ($awardCategory->min_votes_per_order ?: 1));
        $maxVotes = max($minVotes, (int) ($awardCategory->max_votes_per_order ?: 100));

        return view('awards.vote', [
            'page'           => 'events',
            'event'          => $event,
            'category'       => $awardCategory,
            'nominee'        => $nomineeModel,
            'packages'       => $packages,
            'popularId'      => $popularId,
            'minVotes'       => $minVotes,
            'maxVotes'       => $maxVotes,
            'votePrice'      => (float) ($awardCategory->vote_price ?: 0),
            'currency'       => $awardCategory->currency ?: 'KES',
            'isFree'         => (bool) $awardCategory->is_free_voting,
            // "Try again" from a failed payment comes back with the same count.
            'preselectVotes' => min($maxVotes, max(0, (int) request()->query('votes', 0))),
        ]);
    }

    public function store(Event $event, string $category, Request $request)
    {
        $awardCategory = $event->awardCategories()->where('slug', $category)->first();

        if (!$awardCategory || !$awardCategory->is_active) {
            abort(404);
        }

        $validator = Validator::make($request->all(), [
            'nominee_id'     => ['required', 'integer'],
            'votes'          => ['nullable', 'integer', 'min:1', 'max:500'],
            'custom_amount'  => ['nullable', 'numeric', 'min:1', 'max:1000000'],
            'voter_name'     => ['nullable', 'string', 'max:120'],
            'voter_email'    => ['required', 'email', 'max:190'],
            'voter_phone'    => ['required', 'string', 'regex:/^(\+?254|0)[17]\d{8}$/'],
            'referral_code'  => ['nullable', 'string', 'max:40'],
            'payment_method' => ['required', 'in:mpesa,card,free'],
        ], [
            'voter_phone.regex' => 'Please enter a valid Kenyan phone number (e.g. 0712345678).',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $nominee = $awardCategory->nominees()
            ->where('id', $request->integer('nominee_id'))
            ->where('status', 'approved')
            ->first();

        if (!$nominee) {
            return back()->withErrors(['nominee_id' => 'That nominee is not on the ballot.'])->withInput();
        }

        $categoryUrl = route('awards.category', ['event' => $event->slug, 'category' => $awardCategory->slug]);

        try {
            $vote = $this->awardVotes->createVoteIntent($awardCategory, $nominee, [
                'votes'          => $request->integer('votes') ?: null,
                'custom_amount'  => $request->filled('custom_amount') ? $request->float('custom_amount') : null,
                'voter_name'     => $request->get('voter_name'),
                'voter_email'    => $request->get('voter_email'),
                'voter_phone'    => $request->get('voter_phone'),
                'referral_code'  => $this->normaliseReferral($request->get('referral_code')),
                'payment_method' => $request->get('payment_method'),
                'ip_address'     => $request->ip(),
                'user_agent'     => (string) $request->userAgent(),
            ]);
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }

        // Free voting categories skip the gateway entirely.
        if ((float) $vote->amount <= 0 || $request->get('payment_method') === 'free') {
            try {
                $this->awardVotes->completeFreeVote($vote);
            } catch (\Throwable $e) {
                return back()->withErrors(['general' => $e->getMessage()])->withInput();
            }

            return redirect($categoryUrl)->with('success', 'Your vote for ' . $nominee->name . ' has been recorded.');
        }

        if ($request->get('payment_method') === 'card') {
            $url = $this->awardVotes->createVoteStripeSession($vote);

            if (!$url) {
                return back()->withErrors(['general' => 'Card payment is not available right now. Please use M-Pesa.'])->withInput();
            }

            return redirect()->away($url);
        }

        $result = $this->awardVotes->initiateVoteMpesa($vote);

        if (!($result['success'] ?? false)) {
            return back()->withErrors(['general' => $result['message'] ?? 'M-Pesa payment could not be started.'])->withInput();
        }

        return redirect()
            ->route('awards.payment.pending', ['ref' => $vote->vote_ref])
            ->with('pending_message', $result['message']);
    }

    /**
     * GET /awards/payment/{ref} — waiting screen with polling.
     */
    /**
     * Creator codes are free text, but keep them tidy: JANE24, not " jane 24 ".
     */
    protected function normaliseReferral(?string $code): ?string
    {
        if (!$code) {
            return null;
        }

        $clean = strtoupper(preg_replace('/[^A-Za-z0-9_-]/', '', $code));

        return $clean === '' ? null : substr($clean, 0, 40);
    }

    public function pending(string $ref)
    {
        $resolved = $this->awardVotes->resolveReference($ref);

        if (!$resolved) {
            abort(404);
        }

        $record = $resolved['model'];
        $record->loadMissing('category.event');

        return view('awards.pending', [
            'ref'      => $ref,
            'type'     => $resolved['type'],
            'record'   => $record,
            'state'    => $this->paymentState($record, $resolved['type']),
            'reason'   => $this->paymentFailureReason($record, $resolved['type']),
            'backUrl'  => $this->paymentBackUrl($record, $resolved['type']),
            'retryUrl' => $this->paymentRetryUrl($record, $resolved['type']),
        ]);
    }

    /**
     * paid | failed | pending, for both votes and nominations.
     */
    protected function paymentState($record, string $type): string
    {
        $paid = $type === 'vote'
            ? ($record->payment_status === 'paid' || $record->status === 'completed')
            : (bool) $record->is_paid;

        if ($paid) {
            return 'paid';
        }

        $failed = $type === 'vote'
            ? ($record->status === 'failed' || $record->payment_status === 'failed')
            : ($record->status === 'rejected' || $record->payment_status === 'failed');

        return $failed ? 'failed' : 'pending';
    }

    protected function paymentFailureReason($record, string $type): ?string
    {
        if ($this->paymentState($record, $type) !== 'failed') {
            return null;
        }

        $reason = $type === 'vote'
            ? ($record->failure_reason ?? null)
            : ($record->rejection_reason ?? null);

        return $reason ?: null;
    }

    protected function paymentBackUrl($record, string $type): string
    {
        $category = $record->category ?? null;

        if ($category && $category->event) {
            return route('awards.category', [
                'event'    => $category->event->slug,
                'category' => $category->slug,
            ]);
        }

        return route('awards.hub');
    }

    /**
     * Where a voter goes to start the payment again. Null when the window has
     * closed in the meantime, so the page does not offer a dead end.
     */
    protected function paymentRetryUrl($record, string $type): ?string
    {
        $category = $record->category ?? null;

        if (!$category || !$category->event) {
            return null;
        }

        if ($type === 'vote') {
            $nominee = $record->nominee ?? null;

            if (!$nominee || !$category->votingOpen()) {
                return null;
            }

            return route('awards.vote.create', [
                'event'    => $category->event->slug,
                'category' => $category->slug,
                'nominee'  => $nominee->id,
                'votes'    => (int) $record->votes,
            ]);
        }

        if (!$category->nominationsOpen()) {
            return null;
        }

        return route('awards.nominate', [
            'event'    => $category->event->slug,
            'category' => $category->slug,
        ]);
    }

    /**
     * GET /awards/payment/{ref}/status — JSON for the polling screen.
     */
    public function status(string $ref)
    {
        $resolved = $this->awardVotes->resolveReference($ref);

        if (!$resolved) {
            return response()->json(['found' => false], 404);
        }

        if ($resolved['type'] === 'vote') {
            /** @var AwardVote $vote */
            $vote = $resolved['model'];
            $vote->loadMissing('nominee', 'category');

            $vote = $this->reconcileVote($vote);

            $state = $this->paymentState($vote, 'vote');

            return response()->json([
                'found'          => true,
                'type'           => 'vote',
                'state'          => $state,
                'status'         => $vote->status,
                'payment_status' => $vote->payment_status,
                'votes'          => $vote->votes,
                'nominee'        => $vote->nominee?->name,
                'category'       => $vote->category?->name,
                'votes_count'    => $vote->nominee?->votes_count,
                'reason'         => $this->paymentFailureReason($vote, 'vote'),
                'retry'          => $state === 'failed' ? $this->paymentRetryUrl($vote, 'vote') : null,
                'back'           => $this->paymentBackUrl($vote, 'vote'),
                'redirect'       => $state === 'paid'
                    ? route('awards.category', [
                        'event'    => $vote->category?->event?->slug,
                        'category' => $vote->category?->slug,
                    ])
                    : null,
            ]);
        }

        /** @var AwardNominee $nominee */
        $nominee = $resolved['model'];
        $nominee->loadMissing('category.event');

        $nominee = $this->reconcileNomination($nominee);

        $state = $this->paymentState($nominee, 'nomination');

        return response()->json([
            'found'          => true,
            'type'           => 'nomination',
            'state'          => $state,
            'status'         => $nominee->status,
            'payment_status' => $nominee->payment_status,
            'nominee'        => $nominee->name,
            'category'       => $nominee->category?->name,
            'reason'         => $this->paymentFailureReason($nominee, 'nomination'),
            'retry'          => $state === 'failed' ? $this->paymentRetryUrl($nominee, 'nomination') : null,
            'back'           => $this->paymentBackUrl($nominee, 'nomination'),
            'redirect'       => $state === 'paid'
                ? route('awards.category', [
                    'event'    => $nominee->category?->event?->slug,
                    'category' => $nominee->category?->slug,
                ])
                : null,
        ]);
    }

    /**
     * GET /awards/payment/card/success
     */
    public function cardSuccess(Request $request, string $ref)
    {
        $resolved = $this->awardVotes->resolveReference($ref);

        if (!$resolved) {
            abort(404);
        }

        $sessionId = (string) $request->get('session_id', '');

        if ($resolved['type'] === 'vote') {
            $ok = $this->awardVotes->confirmVoteFromStripe($resolved['model'], $sessionId);

            return redirect()
                ->route('awards.payment.pending', ['ref' => $ref])
                ->with($ok ? 'pending_message' : 'error', $ok
                    ? 'Payment received. Your votes are being credited.'
                    : 'We could not confirm that card payment yet.');
        }

        $ok = $this->confirmNominationFromStripe($resolved['model'], $sessionId);

        return redirect()
            ->route('awards.payment.pending', ['ref' => $ref])
            ->with($ok ? 'pending_message' : 'error', $ok
                ? 'Payment received. Your nomination is being submitted.'
                : 'We could not confirm that card payment yet.');
    }

    /**
     * GET /awards/payment/card/cancel
     */
    public function cardCancel(string $ref)
    {
        $resolved = $this->awardVotes->resolveReference($ref);

        if ($resolved && $resolved['type'] === 'vote') {
            $this->awardVotes->failVote($resolved['model'], 'Card checkout cancelled by voter');
        }

        return redirect()
            ->route('awards.payment.pending', ['ref' => $ref])
            ->with('error', 'Payment was cancelled. No votes were added.');
    }

    /**
     * POST /payments/awards/mpesa/callback
     */
    public function mpesaCallback(Request $request)
    {
        $payload = $request->all();

        Log::info('Award M-Pesa callback received', $payload);

        try {
            $body = $payload['Body']['stkCallback'] ?? null;

            if (!is_array($body)) {
                Log::warning('Award M-Pesa callback: missing stkCallback body', $payload);
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }

            $checkoutId = $body['CheckoutRequestID'] ?? null;

            if (!$checkoutId) {
                Log::warning('Award M-Pesa callback: missing checkout id', $payload);
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }

            // Bind the callback to a record by the checkout id we stored when
            // the STK push was sent. The vote_ref / nomination_ref is printed
            // on the payment screen, so it must never be trusted to identify
            // the record a callback is for.
            $vote    = AwardVote::where('payment_reference', $checkoutId)->first();
            $nominee = $vote ? null : AwardNominee::where('payment_reference', $checkoutId)->first();

            if (!$vote && !$nominee) {
                Log::warning('Award M-Pesa callback: no record for checkout id', [
                    'checkout_id' => $checkoutId,
                ]);
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }

            $record   = $vote ?? $nominee;
            $expected = $vote
                ? (float) ceil((float) $vote->amount)
                : (float) ceil((float) ($nominee->category?->nomination_fee ?? 0));

            $verification = $this->callbackVerifier->verifyMpesaStk(
                $body,
                $record->payment_reference,
                $expected
            );

            if ($verification['verified']) {
                if ($vote) {
                    $this->awardVotes->confirmVote($vote, $checkoutId, [
                        'mpesa_receipt' => $verification['receipt'],
                        'mpesa_amount'  => $verification['amount'],
                        'checkout_id'   => $checkoutId,
                        'verified_by'   => 'daraja_query',
                    ]);
                } else {
                    $this->awardVotes->confirmNomination($nominee, $checkoutId, [
                        'mpesa_receipt' => $verification['receipt'],
                        'mpesa_amount'  => $verification['amount'],
                        'checkout_id'   => $checkoutId,
                        'verified_by'   => 'daraja_query',
                    ]);
                }

                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }

            if ($verification['status'] === 'failed') {
                $reason = 'M-Pesa payment failed: ' . $verification['reason'];

                if ($vote) {
                    $this->awardVotes->failVote($vote, $reason);
                } else {
                    $this->awardVotes->failNomination($nominee, $reason);
                }
            } else {
                // Unproven: leave it pending. The payment screen re-checks
                // Daraja and confirms once the transaction settles.
                Log::warning('Award M-Pesa callback not confirmed', [
                    'checkout_id' => $checkoutId,
                    'reason'      => $verification['reason'],
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Award M-Pesa callback processing error', ['error' => $e->getMessage()]);
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------
    /**
     * A callback may be late, lost, or arrive while Daraja is still settling.
     * The payment screen polls here, so this is the natural place to ask Daraja
     * directly whether the stored checkout id was paid.
     *
     * Throttled per reference so a 4 second poll does not hammer Daraja.
     */
    protected function reconcileVote(AwardVote $vote): AwardVote
    {
        if ($vote->counted || !$vote->payment_reference) {
            return $vote;
        }

        $cacheKey = 'award-vote-recheck:' . $vote->vote_ref;

        if (Cache::has($cacheKey)) {
            return $vote;
        }

        Cache::put($cacheKey, true, 6);

        if (!$this->callbackVerifier->mpesaCheckoutWasPaid($vote->payment_reference)) {
            return $vote;
        }

        return $this->awardVotes->confirmVote($vote, $vote->payment_reference, [
            'checkout_id' => $vote->payment_reference,
            'verified_by' => 'daraja_query_on_poll',
        ]);
    }

    protected function reconcileNomination(AwardNominee $nominee): AwardNominee
    {
        if ($nominee->is_paid || !$nominee->payment_reference) {
            return $nominee;
        }

        $cacheKey = 'award-nomination-recheck:' . $nominee->nomination_ref;

        if (Cache::has($cacheKey)) {
            return $nominee;
        }

        Cache::put($cacheKey, true, 6);

        if (!$this->callbackVerifier->mpesaCheckoutWasPaid($nominee->payment_reference)) {
            return $nominee;
        }

        return $this->awardVotes->confirmNomination($nominee, $nominee->payment_reference, [
            'checkout_id' => $nominee->payment_reference,
            'verified_by' => 'daraja_query_on_poll',
        ]);
    }

    protected function confirmNominationFromStripe(AwardNominee $nominee, string $sessionId): bool
    {
        $secret = env('STRIPE_SECRET');

        if (empty($secret) || !class_exists('\\Stripe\\StripeClient')) {
            return false;
        }

        try {
            $stripe  = new \Stripe\StripeClient($secret);
            $session = $stripe->checkout->sessions->retrieve($sessionId, []);

            if (($session->payment_status ?? null) !== 'paid') {
                return false;
            }

            if (($session->metadata->nomination_ref ?? null) !== $nominee->nomination_ref) {
                Log::warning('Stripe session nomination_ref mismatch', [
                    'expected' => $nominee->nomination_ref,
                    'session'  => $session->metadata->nomination_ref ?? null,
                ]);
                return false;
            }

            $this->awardVotes->confirmNomination($nominee, $sessionId, [
                'stripe_session_id' => $sessionId,
                'payment_status'    => $session->payment_status,
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::error('Stripe nomination verification failed', [
                'nomination_ref' => $nominee->nomination_ref,
                'error'          => $e->getMessage(),
            ]);
            return false;
        }
    }
}
