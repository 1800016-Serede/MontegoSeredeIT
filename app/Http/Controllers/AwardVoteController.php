<?php

namespace App\Http\Controllers;

use App\Models\AwardNominee;
use App\Models\AwardVote;
use App\Models\Event;
use App\Services\AwardVoteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * Public vote purchase, payment callbacks and status polling.
 */
class AwardVoteController extends Controller
{
    public function __construct(
        protected AwardVoteService $awardVotes,
    ) {}

    /**
     * POST /events/{event}/awards/{category}/vote
     */
    public function store(Event $event, string $category, Request $request)
    {
        $awardCategory = $event->awardCategories()->where('slug', $category)->first();

        if (!$awardCategory || !$awardCategory->is_active) {
            abort(404);
        }

        $validator = Validator::make($request->all(), [
            'nominee_id'     => ['required', 'integer'],
            'votes'          => ['required', 'integer', 'min:1', 'max:500'],
            'voter_name'     => ['nullable', 'string', 'max:120'],
            'voter_email'    => ['required', 'email', 'max:190'],
            'voter_phone'    => ['required', 'string', 'regex:/^(\+?254|0)[17]\d{8}$/'],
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
                'votes'          => $request->integer('votes'),
                'voter_name'     => $request->get('voter_name'),
                'voter_email'    => $request->get('voter_email'),
                'voter_phone'    => $request->get('voter_phone'),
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
    public function pending(string $ref)
    {
        $resolved = $this->awardVotes->resolveReference($ref);

        if (!$resolved) {
            abort(404);
        }

        return view('awards.pending', [
            'ref'    => $ref,
            'type'   => $resolved['type'],
            'record' => $resolved['model'],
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

            return response()->json([
                'found'          => true,
                'type'           => 'vote',
                'status'         => $vote->status,
                'payment_status' => $vote->payment_status,
                'votes'          => $vote->votes,
                'nominee'        => $vote->nominee?->name,
                'category'       => $vote->category?->name,
                'votes_count'    => $vote->nominee?->votes_count,
                'redirect'       => $vote->status === 'completed'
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

        return response()->json([
            'found'          => true,
            'type'           => 'nomination',
            'status'         => $nominee->status,
            'payment_status' => $nominee->payment_status,
            'nominee'        => $nominee->name,
            'category'       => $nominee->category?->name,
            'redirect'       => $nominee->is_paid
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
            $body       = $payload['Body']['stkCallback'] ?? null;
            $code       = $body['ResultCode'] ?? -1;
            $checkoutId = $body['CheckoutRequestID'] ?? null;
            $items      = $body['CallbackMetadata']['Item'] ?? [];

            $ref = null;
            $receipt = null;
            $amount = null;

            foreach ($items as $item) {
                switch ($item['Name'] ?? null) {
                    case 'AccountReference':
                        $ref = $item['Value'] ?? null;
                        break;
                    case 'MpesaReceiptNumber':
                        $receipt = $item['Value'] ?? null;
                        break;
                    case 'Amount':
                        $amount = $item['Value'] ?? null;
                        break;
                }
            }

            // Fall back to the stored checkout id when the account reference
            // was truncated or missing.
            if (!$ref && $checkoutId) {
                $vote = AwardVote::where('payment_reference', $checkoutId)->first();
                $ref  = $vote?->vote_ref
                    ?? AwardNominee::where('payment_reference', $checkoutId)->value('nomination_ref');
            }

            if (!$ref) {
                Log::warning('Award M-Pesa callback could not identify a record', $payload);
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }

            $resolved = $this->awardVotes->resolveReference($ref);

            if (!$resolved) {
                Log::warning('Award M-Pesa callback: unknown reference', ['ref' => $ref]);
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }

            if ($resolved['type'] === 'vote') {
                /** @var AwardVote $vote */
                $vote = $resolved['model'];

                if ((int) $code === 0) {
                    $this->awardVotes->confirmVote($vote, $checkoutId ?? $ref, [
                        'mpesa_receipt' => $receipt,
                        'mpesa_amount'  => $amount,
                        'checkout_id'   => $checkoutId,
                    ]);
                } else {
                    $this->awardVotes->failVote($vote, $body['ResultDesc'] ?? 'M-Pesa payment failed');
                }
            } else {
                /** @var AwardNominee $nominee */
                $nominee = $resolved['model'];

                if ((int) $code === 0) {
                    $this->awardVotes->confirmNomination($nominee, $checkoutId ?? $ref, [
                        'mpesa_receipt' => $receipt,
                        'mpesa_amount'  => $amount,
                        'checkout_id'   => $checkoutId,
                    ]);
                } else {
                    $this->awardVotes->failNomination($nominee, $body['ResultDesc'] ?? 'M-Pesa payment failed');
                }
            }
        } catch (\Throwable $e) {
            Log::error('Award M-Pesa callback processing error', ['error' => $e->getMessage()]);
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------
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
