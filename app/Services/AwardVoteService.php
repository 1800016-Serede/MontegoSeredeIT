<?php

namespace App\Services;

use App\Models\AwardCategory;
use App\Models\AwardNominee;
use App\Models\AwardVote;
use App\Models\AwardVotePackage;
use App\Mail\AwardVoteReceipt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Nominations and paid voting for awards events.
 *
 * Money flow is deliberately narrow: a vote (or a paid nomination) is written
 * as a pending record first, the gateway is asked for payment, and votes are
 * only credited when the payment is confirmed. Crediting is idempotent, so a
 * repeated callback cannot double-count.
 */
class AwardVoteService
{
    public function __construct(
        protected MpesaService $mpesaService,
    ) {}

    // =================================================================
    // Nominations
    // =================================================================

    /**
     * Create a nominee from a public nomination form.
     *
     * @param  array<string, mixed>  $data
     */
    public function submitNomination(AwardCategory $category, array $data): AwardNominee
    {
        if (!$category->nominationsOpen()) {
            throw new \RuntimeException('Nominations are closed for this category.');
        }

        $fee = (float) $category->nomination_fee;

        return AwardNominee::create([
            'award_category_id' => $category->id,
            'event_id'          => $category->event_id,
            'name'              => $data['name'],
            'organisation'      => $data['organisation'] ?? null,
            'role_title'        => $data['role_title'] ?? null,
            'bio'               => $data['bio'] ?? null,
            'image'             => $data['image'] ?? null,
            'contact_email'     => $data['contact_email'] ?? null,
            'contact_phone'     => $data['contact_phone'] ?? null,
            'nominator_name'    => $data['nominator_name'] ?? null,
            'nominator_email'   => $data['nominator_email'] ?? null,
            'nominator_phone'   => $data['nominator_phone'] ?? null,
            // Paid nominations stay pending until the fee clears.
            'status'            => $fee > 0
                ? 'pending'
                : ($category->require_approval ? 'pending' : 'approved'),
            'is_paid'           => $fee <= 0,
            'payment_status'    => $fee > 0 ? 'pending' : 'not_required',
            'approved_at'       => ($fee <= 0 && !$category->require_approval) ? now() : null,
        ]);
    }

    // =================================================================
    // Votes
    // =================================================================

    /**
     * Validate the requested vote count and create a pending vote record.
     *
     * @param  array<string, mixed>  $data
     */
    public function createVoteIntent(AwardCategory $category, AwardNominee $nominee, array $data): AwardVote
    {
        if (!$category->votingOpen()) {
            throw new \RuntimeException('Voting is not open for this category.');
        }

        if ($nominee->status !== 'approved') {
            throw new \RuntimeException('This nominee is not open for voting yet.');
        }

        // "Pay any amount" is converted to whole votes at the per-vote rate.
        if (isset($data['custom_amount']) && $data['custom_amount'] !== null && $data['custom_amount'] !== '') {
            $data['votes'] = $category->votesForAmount((float) $data['custom_amount']);
        }

        $votes = (int) ($data['votes'] ?? 1);
        $min   = max(1, (int) ($category->min_votes_per_order ?: 1));
        $max   = (int) ($category->max_votes_per_order ?: 100);

        if ($votes < $min) {
            throw new \RuntimeException('The minimum is ' . $min . ' vote(s) per order.');
        }

        if ($votes > $max) {
            throw new \RuntimeException('The maximum is ' . $max . ' votes per order.');
        }

        $package = $category->effectiveVotePackages()->firstWhere('votes', $votes);
        $amount  = $category->priceForVotes($votes);

        $method = $data['payment_method'] ?? 'mpesa';

        return AwardVote::create([
            'award_category_id'     => $category->id,
            'award_nominee_id'      => $nominee->id,
            'award_vote_package_id' => $package?->id,
            'votes'                 => $votes,
            'unit_price'            => $votes > 0 ? round($amount / $votes, 2) : 0,
            'amount'                => $amount,
            'currency'              => $category->currency ?: 'KES',
            'voter_name'            => $data['voter_name'] ?? null,
            'voter_email'           => $data['voter_email'] ?? null,
            'voter_phone'           => $data['voter_phone'] ?? null,
            'referral_code'         => $data['referral_code'] ?? null,
            'payment_method'        => $method,
            'payment_status'        => 'pending',
            'status'                => 'pending',
            'ip_address'            => $data['ip_address'] ?? null,
            'user_agent'            => isset($data['user_agent']) ? Str::limit($data['user_agent'], 250, '') : null,
        ]);
    }

    /**
     * Free vote: credit immediately, respecting the per-email daily cap.
     */
    public function completeFreeVote(AwardVote $vote): AwardVote
    {
        $category = $vote->category;

        $email = $vote->voter_email;
        if ($email && $category) {
            $usedToday = AwardVote::where('award_category_id', $category->id)
                ->where('payment_method', 'free')
                ->where('status', 'completed')
                ->where('voter_email', $email)
                ->whereDate('created_at', now()->toDateString())
                ->count();

            if ($usedToday >= max(1, (int) $category->free_votes_per_email_per_day)) {
                throw new \RuntimeException('You have used today\'s free vote for this category.');
            }
        }

        return $this->confirmVote($vote, 'FREE-' . $vote->vote_ref, ['source' => 'free']);
    }

    // =================================================================
    // Payments
    // =================================================================

    /**
     * Push an M-Pesa prompt for a pending vote.
     *
     * @return array{success: bool, message: string}
     */
    public function initiateVoteMpesa(AwardVote $vote): array
    {
        try {
            $phone  = $vote->voter_phone;
            $amount = (int) ceil((float) $vote->amount);

            if ($amount < 1) {
                throw new \RuntimeException('This order has no payable amount.');
            }

            $response = $this->mpesaService->stkPush(
                $phone,
                $amount,
                $vote->vote_ref,
                'Award votes',
                route('awards.payment.mpesa.callback')
            );

            $checkoutId = $response['checkout_request_id'] ?? null;

            $vote->update([
                'payment_reference' => $checkoutId,
                'gateway_payload'   => $response,
            ]);

            if (!($response['success'] ?? false)) {
                $this->failVote($vote, 'M-Pesa STK push failed: ' . ($response['message'] ?? 'unknown error'));

                return [
                    'success' => false,
                    'message' => $response['message'] ?? 'M-Pesa could not send the prompt. Please try again.',
                ];
            }

            Log::info('Award vote STK push initiated', ['vote_ref' => $vote->vote_ref, 'amount' => $amount]);

            return ['success' => true, 'message' => 'Approve the M-Pesa prompt on your phone to complete your vote.'];
        } catch (\Throwable $e) {
            Log::error('Award vote M-Pesa initiation failed', ['vote_ref' => $vote->vote_ref, 'error' => $e->getMessage()]);
            $this->failVote($vote, $e->getMessage());

            return ['success' => false, 'message' => 'M-Pesa payment could not be started. Please try again.'];
        }
    }

    /**
     * Push an M-Pesa prompt for a paid nomination.
     *
     * @return array{success: bool, message: string}
     */
    public function initiateNominationMpesa(AwardNominee $nominee): array
    {
        try {
            $category = $nominee->category;
            $amount   = (int) ceil((float) ($category->nomination_fee ?? 0));

            if ($amount < 1) {
                throw new \RuntimeException('This nomination has no payable fee.');
            }

            $response = $this->mpesaService->stkPush(
                $nominee->nominator_phone ?: $nominee->contact_phone,
                $amount,
                $nominee->nomination_ref,
                'Nomination',
                route('awards.payment.mpesa.callback')
            );

            $checkoutId = $response['checkout_request_id'] ?? null;

            $nominee->update([
                'payment_method'    => 'mpesa',
                'payment_reference' => $checkoutId,
                'payment_status'    => ($response['success'] ?? false) ? 'pending' : 'failed',
            ]);

            if (!($response['success'] ?? false)) {
                return [
                    'success' => false,
                    'message' => $response['message'] ?? 'M-Pesa could not send the prompt. Please try again.',
                ];
            }

            return ['success' => true, 'message' => 'Approve the M-Pesa prompt to submit your nomination.'];
        } catch (\Throwable $e) {
            Log::error('Award nomination M-Pesa initiation failed', [
                'nomination_ref' => $nominee->nomination_ref,
                'error'          => $e->getMessage(),
            ]);

            return ['success' => false, 'message' => 'M-Pesa payment could not be started. Please try again.'];
        }
    }

    /**
     * Create a Stripe Checkout session for a pending vote.
     */
    public function createVoteStripeSession(AwardVote $vote): ?string
    {
        $secret = env('STRIPE_SECRET');

        if (empty($secret) || !class_exists('\\Stripe\\StripeClient')) {
            Log::error('Stripe unavailable for award vote', ['vote_ref' => $vote->vote_ref]);
            return null;
        }

        try {
            $stripe = new \Stripe\StripeClient($secret);

            $nomineeName = $vote->nominee?->name ?? 'nominee';
            $currency    = strtolower($vote->currency ?: 'kes');

            $session = $stripe->checkout->sessions->create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency'     => $currency,
                        'product_data' => [
                            'name' => $vote->votes . ' award vote' . ($vote->votes === 1 ? '' : 's') . ' for ' . $nomineeName,
                        ],
                        'unit_amount' => (int) round(((float) $vote->amount) * 100),
                    ],
                    'quantity' => 1,
                ]],
                'mode'        => 'payment',
                'success_url' => route('awards.payment.card.success', ['ref' => $vote->vote_ref]) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'  => route('awards.payment.card.cancel', ['ref' => $vote->vote_ref]),
                'metadata'    => [
                    'vote_ref'  => $vote->vote_ref,
                    'nominee_id'=> (string) $vote->award_nominee_id,
                ],
            ]);

            $vote->update([
                'payment_reference' => $session->id,
                'gateway_payload'   => ['stripe_session_id' => $session->id],
            ]);

            return $session->url;
        } catch (\Throwable $e) {
            Log::error('Stripe session for award vote failed', ['vote_ref' => $vote->vote_ref, 'error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Create a Stripe Checkout session for a paid nomination fee.
     */
    public function createNominationStripeSession(AwardNominee $nominee): ?string
    {
        $secret = env('STRIPE_SECRET');

        if (empty($secret) || !class_exists('\\Stripe\\StripeClient')) {
            Log::error('Stripe unavailable for award nomination', ['nomination_ref' => $nominee->nomination_ref]);
            return null;
        }

        try {
            $stripe   = new \Stripe\StripeClient($secret);
            $category = $nominee->category;
            $currency = strtolower($category->currency ?: 'kes');

            $session = $stripe->checkout->sessions->create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency'     => $currency,
                        'product_data' => [
                            'name' => 'Nomination fee: ' . $nominee->name . ' (' . ($category->name ?? 'Award') . ')',
                        ],
                        'unit_amount' => (int) round(((float) $category->nomination_fee) * 100),
                    ],
                    'quantity' => 1,
                ]],
                'mode'        => 'payment',
                'success_url' => route('awards.payment.card.success', ['ref' => $nominee->nomination_ref]) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'  => route('awards.payment.card.cancel', ['ref' => $nominee->nomination_ref]),
                'metadata'    => [
                    'nomination_ref' => $nominee->nomination_ref,
                ],
            ]);

            $nominee->update([
                'payment_method'    => 'card',
                'payment_reference' => $session->id,
                'payment_status'    => 'pending',
            ]);

            return $session->url;
        } catch (\Throwable $e) {
            Log::error('Stripe session for award nomination failed', [
                'nomination_ref' => $nominee->nomination_ref,
                'error'          => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Verify a returning Stripe checkout session and credit the votes.
     */
    public function confirmVoteFromStripe(AwardVote $vote, string $sessionId): bool
    {
        $secret = env('STRIPE_SECRET');

        if (empty($secret) || !class_exists('\\Stripe\\StripeClient')) {
            return false;
        }

        try {
            $stripe  = new \Stripe\StripeClient($secret);
            $session = $stripe->checkout->sessions->retrieve($sessionId, []);

            $paid = ($session->payment_status ?? null) === 'paid';

            if (!$paid) {
                return false;
            }

            // Guard against a session being replayed onto another vote record.
            if (($session->metadata->vote_ref ?? null) !== $vote->vote_ref) {
                Log::warning('Stripe session vote_ref mismatch', [
                    'expected' => $vote->vote_ref,
                    'session'  => $session->metadata->vote_ref ?? null,
                ]);
                return false;
            }

            $this->confirmVote($vote, $sessionId, ['stripe_session_id' => $sessionId, 'payment_status' => $session->payment_status]);

            return true;
        } catch (\Throwable $e) {
            Log::error('Stripe session verification failed', ['vote_ref' => $vote->vote_ref, 'error' => $e->getMessage()]);
            return false;
        }
    }

    // =================================================================
    // Confirmation (idempotent)
    // =================================================================

    public function confirmVote(AwardVote $vote, string $reference, array $payload = []): AwardVote
    {
        $justCredited = false;

        $credited = DB::transaction(function () use ($vote, $reference, $payload, &$justCredited) {
            /** @var AwardVote|null $locked */
            $locked = AwardVote::whereKey($vote->getKey())->lockForUpdate()->first();

            if (!$locked) {
                return $vote;
            }

            // Already credited: do nothing, so repeated callbacks are safe.
            if ($locked->counted) {
                return $locked;
            }

            $locked->forceFill([
                'payment_status'    => 'paid',
                'status'            => 'completed',
                'counted'           => true,
                'payment_reference' => $locked->payment_reference ?: $reference,
                'gateway_payload'   => array_merge((array) ($locked->gateway_payload ?? []), $payload),
                'paid_at'           => now(),
            ])->save();

            AwardNominee::whereKey($locked->award_nominee_id)->increment('votes_count', $locked->votes);

            $justCredited = true;

            Log::info('Award votes credited', [
                'vote_ref'  => $locked->vote_ref,
                'nominee'   => $locked->award_nominee_id,
                'votes'     => $locked->votes,
            ]);

            return $locked;
        });

        // Receipt goes out once, outside the transaction, and only for the call
        // that actually credited the votes (gateways retry callbacks).
        if ($justCredited) {
            $this->sendVoteReceipt($credited);
        }

        return $credited;
    }

    /**
     * Email the voter their receipt. A mail failure must never undo a payment.
     */
    protected function sendVoteReceipt(AwardVote $vote): void
    {
        if (!$vote->voter_email) {
            return;
        }

        try {
            $vote->loadMissing('nominee', 'category.event');

            Mail::to($vote->voter_email)->send(new AwardVoteReceipt($vote));
        } catch (\Throwable $e) {
            Log::error('Award vote receipt failed', [
                'vote_ref' => $vote->vote_ref,
                'error'    => $e->getMessage(),
            ]);
        }
    }

    public function confirmNomination(AwardNominee $nominee, string $reference, array $payload = []): AwardNominee
    {
        return DB::transaction(function () use ($nominee, $reference, $payload) {
            /** @var AwardNominee|null $locked */
            $locked = AwardNominee::whereKey($nominee->getKey())->lockForUpdate()->first();

            if (!$locked) {
                return $nominee;
            }

            if ($locked->is_paid) {
                return $locked;
            }

            $category = $locked->category;

            $locked->forceFill([
                'is_paid'           => true,
                'payment_status'    => 'paid',
                'payment_reference' => $locked->payment_reference ?: $reference,
                'status'            => $category && !$category->require_approval ? 'approved' : 'pending',
                'approved_at'       => $category && !$category->require_approval ? now() : null,
            ])->save();

            Log::info('Award nomination fee confirmed', [
                'nomination_ref' => $locked->nomination_ref,
                'payload'        => $payload,
            ]);

            return $locked;
        });
    }

    public function failVote(AwardVote $vote, string $reason): void
    {
        if ($vote->counted) {
            return;
        }

        $attributes = [
            'payment_status' => 'failed',
            'status'         => 'failed',
        ];

        // The reason column arrives with migration 2026_12_09_000006; a vote
        // must still be marked failed if that has not been run yet.
        if (Schema::hasColumn($vote->getTable(), 'failure_reason')) {
            $attributes['failure_reason'] = Str::limit($reason, 240);
        }

        $vote->update($attributes);

        Log::warning('Award vote failed', ['vote_ref' => $vote->vote_ref, 'reason' => $reason]);
    }

    public function failNomination(AwardNominee $nominee, string $reason): void
    {
        $nominee->update([
            'payment_status' => 'failed',
            'status'         => 'rejected',
            'rejection_reason' => Str::limit($reason, 240),
        ]);
    }

    // =================================================================
    // Lookups
    // =================================================================

    /**
     * Resolve a payment reference to the record it belongs to.
     *
     * @return array{type: string, model: AwardVote|AwardNominee}|null
     */
    public function resolveReference(string $ref): ?array
    {
        $ref = trim($ref);

        if ($ref === '') {
            return null;
        }

        $vote = AwardVote::where('vote_ref', $ref)->first();
        if ($vote) {
            return ['type' => 'vote', 'model' => $vote];
        }

        $nominee = AwardNominee::where('nomination_ref', $ref)->first();
        if ($nominee) {
            return ['type' => 'nomination', 'model' => $nominee];
        }

        return null;
    }
}
