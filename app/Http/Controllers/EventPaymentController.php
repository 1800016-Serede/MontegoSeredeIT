<?php

namespace App\Http\Controllers;

use App\Mail\EventTicketConfirmation;
use App\Models\EventBooking;
use App\Services\EventTicketService;
use App\Services\PesapalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EventPaymentController extends Controller
{
    public function __construct(
        protected EventTicketService $ticketService,
        protected \App\Services\JengaService $jengaService,
        protected PesapalService $pesapalService,
        protected \App\Services\PaymentCallbackVerifier $callbackVerifier,
    ) {}

    // -------------------------------------------------------
    // POST /payments/events/mpesa/callback
    // Daraja sends this after STK push completes
    // -------------------------------------------------------
    public function mpesaCallback(Request $request)
    {
        $payload = $request->all();

        Log::info('M-Pesa event callback received', $payload);

        $this->ticketService->logPayment(
            null, null, 'mpesa', 'inbound', 'callback',
            [], $payload
        );

        try {
            $body = $payload['Body']['stkCallback'] ?? null;

            if (!is_array($body)) {
                Log::warning('M-Pesa event callback: missing stkCallback body', $payload);
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }

            $checkoutId = $body['CheckoutRequestID'] ?? null;

            // Identify the booking by the checkout id we stored when the STK
            // push was sent. The AccountReference is shown on the payment
            // screen, so it is public knowledge and cannot be used to decide
            // which booking a callback belongs to.
            $booking = $checkoutId
                ? EventBooking::where('payment_reference', $checkoutId)->first()
                : null;

            if (!$booking) {
                Log::warning('M-Pesa event callback: no booking for checkout id', [
                    'checkout_id' => $checkoutId,
                ]);
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }

            // Already settled: acknowledge and stop. A replayed callback must
            // not re-issue tickets or confirmation emails.
            if ($booking->status === 'confirmed' || $booking->payment_status === 'paid') {
                Log::info('M-Pesa event callback: booking already settled', [
                    'booking_ref' => $booking->booking_ref,
                ]);
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }

            // Never trust the posted ResultCode: re-check the checkout id, the
            // amount and the payment itself with Daraja.
            $verification = $this->callbackVerifier->verifyMpesaStk(
                $body,
                $booking->payment_reference,
                (float) ceil((float) $booking->total_amount)
            );

            $this->ticketService->logPayment(
                $booking->id,
                $booking->booking_ref,
                'mpesa',
                'inbound',
                'callback',
                ['verification' => $verification],
                $payload,
                $verification['receipt'] ?? $checkoutId,
                $verification['verified'] ? 'verified' : $verification['status'] . ' (' . $verification['reason'] . ')'
            );

            if ($verification['verified']) {
                $this->ticketService->confirmBooking($booking, $checkoutId ?? $booking->booking_ref, [
                    'payment_status'        => 'paid',
                    'mpesa_receipt_number'  => $verification['receipt'],
                    'payment_method'        => 'mpesa',
                ]);
                $this->sendConfirmationEmail($booking);
            } elseif ($verification['status'] === 'failed') {
                $booking->update([
                    'payment_status' => 'failed',
                    'notes'          => trim(($booking->notes ? $booking->notes . "\n" : '') . 'M-Pesa payment failed: ' . $verification['reason']),
                ]);
                $this->ticketService->cancelBooking($booking, 'M-Pesa payment failed: ' . $verification['reason']);
            } else {
                // Not proven and not refused: leave the booking pending so the
                // status page can confirm it once Daraja settles.
                Log::warning('M-Pesa event callback not confirmed', [
                    'booking_ref' => $booking->booking_ref,
                    'reason'      => $verification['reason'],
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('M-Pesa event callback processing error', ['error' => $e->getMessage()]);
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    // -------------------------------------------------------
    // POST /payments/events/jenga/callback
    // -------------------------------------------------------
    public function jengaCallback(Request $request)
    {
        $payload   = $request->all();
        $signature = $request->header('Signature', '');

        Log::info('Jenga event callback received', $payload);

        $this->ticketService->logPayment(
            null, null, 'equity', 'inbound', 'callback',
            [], $payload
        );

        try {
            if (!$this->jengaService->verifyCallback($payload, $signature)) {
                Log::warning('Jenga callback signature verification failed', $payload);
                return response()->json(['status' => 'rejected'], 400);
            }

            $ref           = $payload['transactionReference'] ?? $payload['reference'] ?? $payload['orderReference'] ?? null;
            $transactionId = $payload['telcoReference'] ?? $payload['transactionReference'] ?? null;
            $code          = $payload['code'] ?? null;

            if (!$ref) {
                Log::warning('Jenga callback: missing reference', $payload);
                return response()->json(['status' => 'ok']);
            }

            $booking = EventBooking::where('payment_reference', $ref)
                ->orWhere('booking_ref', $ref)
                ->first();

            if (!$booking) {
                Log::warning('Jenga callback: booking not found', ['ref' => $ref]);
                return response()->json(['status' => 'ok']);
            }

            $this->ticketService->logPayment(
                $booking->id, $booking->booking_ref,
                'equity', 'inbound', 'callback',
                [], $payload, $transactionId, (string) $code
            );

            $successCodes = [2, 3, 4];
            $failedCodes  = [1, 5, 6, 7];

            if (in_array($code, $successCodes, true)) {
                $this->ticketService->confirmBooking($booking, $transactionId ?? $ref);
                $this->sendConfirmationEmail($booking);
            } elseif (in_array($code, $failedCodes, true)) {
                $this->ticketService->cancelBooking($booking,
                    'Jenga payment failed: ' . ($payload['message'] ?? 'code ' . $code));
            }
        } catch (\Throwable $e) {
            Log::error('Jenga event callback error', ['error' => $e->getMessage()]);
        }

        return response()->json(['status' => 'ok']);
    }

    // -------------------------------------------------------
    // POST /payments/events/card/callback
    // -------------------------------------------------------
    public function cardCallback(Request $request)
    {
        $payload = $request->all();

        Log::info('Card event callback received', $payload);

        $this->ticketService->logPayment(
            null, null, 'card', 'inbound', 'callback',
            [], $payload
        );

        try {
            $reference = $payload['tx_ref'] ?? $payload['reference'] ?? null;

            if (!$reference) {
                Log::warning('Card event callback: missing reference', $payload);
                return response()->json(['status' => 'ok']);
            }

            $booking = EventBooking::where('payment_reference', $reference)
                ->orWhere('booking_ref', $reference)
                ->first();

            if (!$booking) {
                Log::warning('Card event callback: booking not found', ['reference' => $reference]);
                return response()->json(['status' => 'ok']);
            }

            if ($booking->status === 'confirmed' || $booking->payment_status === 'paid') {
                Log::info('Card event callback: booking already settled', [
                    'booking_ref' => $booking->booking_ref,
                ]);
                return response()->json(['status' => 'ok']);
            }

            // The posted "status" field is worthless on its own: anyone can
            // post status=successful. Verify the transaction with the gateway
            // and match it against the amount and currency we are owed.
            $verification = $this->callbackVerifier->verifyCardPayment(
                (string) $reference,
                $booking->payment_reference,
                (float) $booking->total_amount,
                $booking->currency
            );

            $this->ticketService->logPayment(
                $booking->id,
                $booking->booking_ref,
                'card',
                'inbound',
                'callback',
                ['verification' => $verification],
                $payload,
                $verification['transaction_id'] ?? $reference,
                $verification['verified'] ? 'verified' : $verification['status'] . ' (' . $verification['reason'] . ')'
            );

            if ($verification['verified']) {
                $this->ticketService->confirmBooking(
                    $booking,
                    $verification['transaction_id'] ?? $reference,
                    ['payment_status' => 'paid', 'payment_method' => 'card']
                );
                $this->sendConfirmationEmail($booking);
            } elseif ($verification['status'] === 'failed') {
                $this->ticketService->cancelBooking($booking, 'Card payment failed: ' . $verification['reason']);
            } else {
                Log::warning('Card event callback not confirmed', [
                    'booking_ref' => $booking->booking_ref,
                    'reason'      => $verification['reason'],
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Card event callback error', ['error' => $e->getMessage()]);
        }

        return response()->json(['status' => 'ok']);
    }

    // -------------------------------------------------------
    // GET /payments/events/pesapal/callback
    //
    // Pesapal v3 redirects the user here after payment.
    // Query string: OrderTrackingId, OrderMerchantReference, OrderNotificationType
    // -------------------------------------------------------
    public function pesapalCallback(Request $request)
    {
        $orderTrackingId = $request->query('OrderTrackingId');
        $merchantRef     = $request->query('OrderMerchantReference');

        Log::info('Pesapal event callback received', $request->query());

        $this->ticketService->logPayment(
            null, null, 'pesapal', 'inbound', 'callback',
            [], $request->query()
        );

        if (empty($orderTrackingId) || empty($merchantRef)) {
            Log::warning('Pesapal callback: missing OrderTrackingId or OrderMerchantReference', $request->query());
            return redirect()->route('events.index')
                ->withErrors(['payment' => 'Invalid payment callback received.']);
        }

        try {
            // Verify with Pesapal — never trust the redirect alone
            $status    = $this->pesapalService->getTransactionStatus($orderTrackingId);
            $completed = $this->pesapalService->isCompleted($status);

            Log::info('Pesapal transaction status', [
                'merchant_ref'      => $merchantRef,
                'order_tracking_id' => $orderTrackingId,
                'status'            => $status['payment_status_description'] ?? null,
                'completed'         => $completed,
            ]);

            $booking = EventBooking::where('booking_ref', $merchantRef)
                ->orWhere('payment_reference', $merchantRef)
                ->first();

            if (!$booking) {
                Log::warning('Pesapal callback: booking not found', ['merchant_ref' => $merchantRef]);
                return redirect()->route('events.index')
                    ->withErrors(['payment' => 'Booking not found for this payment.']);
            }

            $this->ticketService->logPayment(
                $booking->id,
                $booking->booking_ref,
                'pesapal',
                'inbound',
                'callback',
                [],
                $status,
                $orderTrackingId,
                $status['payment_status_description'] ?? 'unknown'
            );

            if ($completed) {
                $this->ticketService->confirmBooking($booking, $orderTrackingId);
                $this->sendConfirmationEmail($booking);

                return redirect()->route('booking.confirmation', ['ref' => $booking->booking_ref])
                    ->with('success', 'Payment successful! Your booking is confirmed.');
            }

            $this->ticketService->cancelBooking(
                $booking,
                'Pesapal payment not completed: ' . ($status['payment_status_description'] ?? 'unknown')
            );

            return redirect()->route('events.show', $booking->event_id)
                ->withErrors(['payment' => 'Payment was not completed. Please try again.']);

        } catch (\Throwable $e) {
            Log::error('Pesapal event callback error', ['error' => $e->getMessage()]);

            return redirect()->route('events.index')
                ->withErrors(['payment' => 'Could not verify payment. Please contact support.']);
        }
    }

    // -------------------------------------------------------
    // GET /payments/events/pesapal/ipn
    //
    // Pesapal hits this server-to-server for every payment event.
    // Must return plain "OK" with HTTP 200 — no redirects.
    // -------------------------------------------------------
    public function pesapalIpn(Request $request)
    {
        $orderTrackingId = $request->query('orderTrackingId');
        $merchantRef     = $request->query('orderMerchantReference');

        Log::info('Pesapal IPN received', $request->query());

        if (empty($orderTrackingId)) {
            Log::warning('Pesapal IPN: missing orderTrackingId');
            return response('MISSING_TRACKING_ID', 400);
        }

        try {
            $status    = $this->pesapalService->getTransactionStatus($orderTrackingId);
            $completed = $this->pesapalService->isCompleted($status);

            Log::info('Pesapal IPN status resolved', [
                'merchant_ref'      => $merchantRef,
                'order_tracking_id' => $orderTrackingId,
                'completed'         => $completed,
                'status'            => $status['payment_status_description'] ?? null,
            ]);

            if (empty($merchantRef)) {
                Log::warning('Pesapal IPN: missing orderMerchantReference');
                return response('OK', 200);
            }

            $booking = EventBooking::where('booking_ref', $merchantRef)
                ->orWhere('payment_reference', $merchantRef)
                ->first();

            if (!$booking) {
                Log::warning('Pesapal IPN: booking not found', ['merchant_ref' => $merchantRef]);
                return response('OK', 200);
            }

            $this->ticketService->logPayment(
                $booking->id,
                $booking->booking_ref,
                'pesapal',
                'inbound',
                'ipn',
                [],
                $status,
                $orderTrackingId,
                $status['payment_status_description'] ?? 'unknown'
            );

            // Idempotent — only act if not already confirmed
            if ($completed && $booking->payment_status !== 'paid') {
                $this->ticketService->confirmBooking($booking, $orderTrackingId);
                $this->sendConfirmationEmail($booking);
            }

        } catch (\Throwable $e) {
            Log::error('Pesapal IPN processing error', ['error' => $e->getMessage()]);
            // Return 200 anyway — Pesapal will retry on non-200, causing duplicate processing
        }

        return response('OK', 200);
    }

    // -------------------------------------------------------
    // Helper: send confirmation email
    // -------------------------------------------------------
    protected function sendConfirmationEmail(EventBooking $booking): void
    {
        try {
            $booking->load('event', 'ticketTier');
            Mail::to($booking->email)->queue(new EventTicketConfirmation($booking));
        } catch (\Throwable $e) {
            Log::error('Failed to send event ticket email', [
                'booking_ref' => $booking->booking_ref,
                'error'       => $e->getMessage(),
            ]);
        }
    }
}