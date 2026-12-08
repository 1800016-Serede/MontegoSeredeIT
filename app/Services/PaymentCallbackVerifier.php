<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

/**
 * Verifies inbound payment callbacks before any money-adjacent state changes.
 *
 * Every callback endpoint is publicly reachable and the reference shown on the
 * payment screen is known to the buyer, so a posted body proves nothing by
 * itself. Each claim is re-checked with the gateway that is supposed to have
 * made it:
 *
 *   M-Pesa  — Daraja STK query for the stored checkout id, plus a match on the
 *             checkout id and the amount.
 *   Card    — Flutterwave transaction lookup by tx_ref, plus a match on the
 *             amount and currency.
 *
 * A result is only ever "verified" when the gateway confirms the payment. A
 * gateway that cannot be reached yields "pending", never "verified" and never
 * a failure that would cancel a booking that may in fact be paid.
 */
class PaymentCallbackVerifier
{
    public function __construct(
        protected MpesaService $mpesa,
        protected FlutterwaveService $flutterwave,
    ) {}

    // -------------------------------------------------------
    // M-Pesa / Daraja
    // -------------------------------------------------------

    public function mpesaConfigured(): bool
    {
        return filled(config('services.mpesa.consumer_key'))
            && filled(config('services.mpesa.consumer_secret'))
            && filled(config('services.mpesa.shortcode'))
            && filled(config('services.mpesa.passkey'));
    }

    /**
     * Verify a Daraja STK callback against Daraja and the stored record.
     *
     * @param  array       $body             The stkCallback node from the posted body.
     * @param  string|null $storedCheckoutId CheckoutRequestID saved when the STK push was sent.
     * @param  float|null  $expectedAmount   Amount we asked Safaricom to collect.
     *                                       Null skips the amount gate (used for
     *                                       records created before the amount was
     *                                       recorded at initiation).
     * @return array{verified:bool,status:string,reason:string,receipt:?string,amount:?float,checkout_id:?string}
     */
    public function verifyMpesaStk(array $body, ?string $storedCheckoutId, ?float $expectedAmount = null): array
    {
        $checkoutId = $body['CheckoutRequestID'] ?? null;
        $resultCode = $body['ResultCode'] ?? null;

        if (empty($checkoutId)) {
            return $this->mpesaResult(false, 'rejected', 'missing_checkout_id');
        }

        if (!$this->mpesaConfigured()) {
            // Nothing can be proven without Daraja credentials. Refusing is the
            // safe default: no votes, no tickets.
            return $this->mpesaResult(false, 'rejected', 'mpesa_not_configured', $checkoutId);
        }

        // A non-zero result code is Safaricom reporting a failure. That claim
        // can only be used to cancel, never to confirm.
        if ((int) $resultCode !== 0) {
            return $this->mpesaResult(
                false,
                'failed',
                'result_code_' . (int) $resultCode . ': ' . ($body['ResultDesc'] ?? 'no description'),
                $checkoutId
            );
        }

        // Reference match: the callback must be for the checkout this record
        // initiated. Without this, a paid callback for one record could be
        // replayed against another.
        if (empty($storedCheckoutId)) {
            return $this->mpesaResult(false, 'rejected', 'no_stored_checkout_id', $checkoutId);
        }

        if (!hash_equals((string) $storedCheckoutId, (string) $checkoutId)) {
            return $this->mpesaResult(false, 'rejected', 'checkout_id_mismatch', $checkoutId);
        }

        // Amount match: what Safaricom reports collecting must equal what we
        // asked for. M-Pesa collects whole shillings, so the caller passes the
        // same rounded figure it sent to the STK push.
        $paid = $this->mpesaMetadata($body, 'Amount');

        if ($paid === null) {
            return $this->mpesaResult(false, 'rejected', 'missing_amount', $checkoutId);
        }

        if ($expectedAmount === null) {
            Log::warning('M-Pesa callback: no expected amount on record, skipping amount gate', [
                'checkout_id' => $checkoutId,
                'paid'        => (float) $paid,
            ]);
        } elseif (abs((float) $paid - $expectedAmount) > 0.01) {
            return $this->mpesaResult(
                false,
                'rejected',
                sprintf('amount_mismatch expected=%.2f paid=%.2f', $expectedAmount, (float) $paid),
                $checkoutId
            );
        }

        // The decisive check: ask Safaricom whether this checkout was paid.
        $query  = $this->mpesa->stkQuery($checkoutId);
        $status = $query['status'] ?? 'unknown';

        if ($status === 'completed') {
            return $this->mpesaResult(
                true,
                'paid',
                'daraja_confirmed',
                $checkoutId,
                $this->mpesaMetadata($body, 'MpesaReceiptNumber') ?? ($query['transaction_id'] ?? null),
                (float) $paid
            );
        }

        // Daraja could not confirm yet (still processing, or the query itself
        // failed). Leave the record pending so the status page can retry.
        if (in_array($status, ['pending', 'unknown', 'error'], true)) {
            Log::info('M-Pesa callback awaiting Daraja confirmation', [
                'checkout_id' => $checkoutId,
                'query'       => $query,
            ]);

            return $this->mpesaResult(
                false,
                'pending',
                'daraja_' . $status . ': ' . ($query['message'] ?? 'no detail'),
                $checkoutId
            );
        }

        // A real negative verdict from Daraja.
        return $this->mpesaResult(
            false,
            'failed',
            'daraja_' . $status . ': ' . ($query['message'] ?? 'no detail'),
            $checkoutId
        );
    }

    /**
     * Ask Daraja directly whether a stored checkout id was paid.
     *
     * Used by the payment status pages so a callback that was never delivered
     * (or arrived while Daraja was still settling) still ends up confirmed.
     */
    public function mpesaCheckoutWasPaid(string $checkoutId): bool
    {
        if (!$this->mpesaConfigured() || $checkoutId === '') {
            return false;
        }

        $query = $this->mpesa->stkQuery($checkoutId);

        return ($query['status'] ?? null) === 'completed';
    }

    // -------------------------------------------------------
    // Card / Flutterwave
    // -------------------------------------------------------

    public function cardGatewayConfigured(): bool
    {
        return $this->flutterwave->isConfigured();
    }

    /**
     * Verify a card callback by asking Flutterwave about the transaction.
     *
     * @return array{verified:bool,status:string,reason:string,amount:?float,currency:?string,transaction_id:?string}
     */
    public function verifyCardPayment(
        string $reference,
        ?string $storedReference,
        float $expectedAmount,
        ?string $expectedCurrency = null
    ): array {
        if (!$this->cardGatewayConfigured()) {
            return $this->cardResult(false, 'rejected', 'card_gateway_not_configured');
        }

        if (empty($storedReference)) {
            return $this->cardResult(false, 'rejected', 'no_stored_reference');
        }

        if (!hash_equals((string) $storedReference, $reference)) {
            return $this->cardResult(false, 'rejected', 'reference_mismatch');
        }

        $result = $this->flutterwave->verifyByTxRef($reference);

        if (!($result['success'] ?? false)) {
            // Lookup failed or the transaction is unknown. Never confirm on a
            // failed lookup, and never cancel a payment that may exist.
            Log::info('Card callback could not be verified with Flutterwave', [
                'reference' => $reference,
                'result'    => $result,
            ]);

            return $this->cardResult(false, 'pending', 'gateway_lookup_failed');
        }

        $status = strtolower((string) ($result['status'] ?? ''));

        if ($status !== 'successful') {
            $terminal = in_array($status, ['failed', 'cancelled', 'reversed'], true);

            return $this->cardResult(
                false,
                $terminal ? 'failed' : 'pending',
                'gateway_status_' . ($status ?: 'unknown')
            );
        }

        $paid = (float) ($result['amount'] ?? 0);

        if (abs($paid - $expectedAmount) > 0.01) {
            return $this->cardResult(
                false,
                'rejected',
                sprintf('amount_mismatch expected=%.2f paid=%.2f', $expectedAmount, $paid),
                $paid,
                $result['currency'] ?? null
            );
        }

        if ($expectedCurrency && strcasecmp((string) ($result['currency'] ?? ''), $expectedCurrency) !== 0) {
            return $this->cardResult(
                false,
                'rejected',
                sprintf('currency_mismatch expected=%s paid=%s', $expectedCurrency, $result['currency'] ?? 'unknown'),
                $paid,
                $result['currency'] ?? null
            );
        }

        return $this->cardResult(
            true,
            'paid',
            'gateway_confirmed',
            $paid,
            $result['currency'] ?? null,
            $result['flw_ref'] ?? $result['transaction_id'] ?? null
        );
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    /**
     * Read a value out of Daraja's CallbackMetadata item list.
     */
    protected function mpesaMetadata(array $body, string $name): mixed
    {
        foreach ($body['CallbackMetadata']['Item'] ?? [] as $item) {
            if (($item['Name'] ?? null) === $name) {
                return $item['Value'] ?? null;
            }
        }

        return null;
    }

    protected function mpesaResult(
        bool $verified,
        string $status,
        string $reason,
        ?string $checkoutId = null,
        ?string $receipt = null,
        ?float $amount = null
    ): array {
        return [
            'verified'    => $verified,
            'status'      => $status,
            'reason'      => $reason,
            'receipt'     => $receipt,
            'amount'      => $amount,
            'checkout_id' => $checkoutId,
        ];
    }

    protected function cardResult(
        bool $verified,
        string $status,
        string $reason,
        ?float $amount = null,
        ?string $currency = null,
        ?string $transactionId = null
    ): array {
        return [
            'verified'       => $verified,
            'status'         => $status,
            'reason'         => $reason,
            'amount'         => $amount,
            'currency'       => $currency,
            'transaction_id' => $transactionId,
        ];
    }
}
