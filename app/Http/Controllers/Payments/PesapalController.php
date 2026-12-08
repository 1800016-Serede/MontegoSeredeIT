<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Services\PesapalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PesapalController extends Controller
{
    protected PesapalService $service;

    public function __construct(PesapalService $service)
    {
        $this->service = $service;
    }

    /* ─────────────────────────────────────────────────────────────
     | POST /pesapal/pay
     |
     | Call this from your CheckoutController (or directly via form).
     | Expects request data:
     |   amount        (required)
     |   merchant_ref  (required) — your booking/order reference
     |   description   (optional)
     |   currency      (optional, default KES)
     |   first_name, last_name, email, phone (optional but recommended)
     |   callback_url  (optional override)
     |────────────────────────────────────────────────────────────*/
    public function create(Request $request)
    {
        $request->validate([
            'amount'       => ['required', 'numeric', 'min:1'],
            'merchant_ref' => ['required', 'string', 'max:50'],
        ]);

        try {
            $result = $this->service->submitOrder([
                'amount'       => $request->amount,
                'currency'     => $request->input('currency', 'KES'),
                'merchant_ref' => $request->merchant_ref,
                'description'  => $request->input('description', 'Payment'),
                'callback_url' => $request->input('callback_url'),
                'first_name'   => $request->input('first_name'),
                'last_name'    => $request->input('last_name'),
                'email'        => $request->input('email'),
                'phone'        => $request->input('phone'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Pesapal create error', ['message' => $e->getMessage()]);

            // Return JSON for AJAX callers, redirect back for form submits
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 502);
            }

            return back()->withErrors(['pesapal' => 'Could not initiate Pesapal payment. Please try again.']);
        }

        // Store tracking ID in session so the callback can cross-reference
        session([
            'pesapal_order_tracking_id' => $result['order_tracking_id'],
            'pesapal_merchant_ref'      => $result['merchant_ref'],
        ]);

        // Return JSON for AJAX / fetch callers
        if ($request->expectsJson()) {
            return response()->json($result);
        }

        // Render blade with iframe — blade reads $pesapalIframeUrl
        return view('payments.pesapal_iframe', [
            'iframe_url'   => $result['redirect_url'],
            'merchant_ref' => $result['merchant_ref'],
        ]);
    }

    /* ─────────────────────────────────────────────────────────────
     | GET /pesapal/callback
     |
     | Pesapal redirects the user here after payment attempt.
     | Query string: OrderTrackingId, OrderMerchantReference, OrderNotificationType
     |────────────────────────────────────────────────────────────*/
    public function callback(Request $request)
    {
        $orderTrackingId  = $request->query('OrderTrackingId');
        $merchantRef      = $request->query('OrderMerchantReference');

        Log::info('Pesapal callback', $request->query());

        if (empty($orderTrackingId)) {
            Log::warning('Pesapal callback missing OrderTrackingId');
            return redirect()->route('home')->withErrors(['payment' => 'Invalid payment callback.']);
        }

        try {
            $status = $this->service->getTransactionStatus($orderTrackingId);
        } catch (\Throwable $e) {
            Log::error('Pesapal status check failed in callback', ['error' => $e->getMessage()]);
            return redirect()->route('home')->withErrors(['payment' => 'Could not verify payment status.']);
        }

        Log::info('Pesapal transaction status', [
            'merchant_ref'      => $merchantRef,
            'order_tracking_id' => $orderTrackingId,
            'status'            => $status,
        ]);

        $completed = $this->service->isCompleted($status);

        // ── TODO: find your Booking/Order by $merchantRef and update it ──
        // Example:
        // $booking = Booking::where('reference', $merchantRef)->first();
        // if ($booking) {
        //     $booking->update([
        //         'payment_status'      => $completed ? 'paid' : 'failed',
        //         'payment_reference'   => $orderTrackingId,
        //         'payment_method'      => $status['payment_method'] ?? 'pesapal',
        //     ]);
        //     if ($completed) {
        //         // fire TicketIssued event, send confirmation email, etc.
        //     }
        // }

        if ($completed) {
            return redirect()->route('booking.confirmation', ['ref' => $merchantRef])
                ->with('success', 'Payment successful! Your booking is confirmed.');
        }

        return redirect()->route('events.index')
            ->withErrors(['payment' => 'Payment was not completed. Status: ' . ($status['payment_status_description'] ?? 'Unknown')]);
    }

    /* ─────────────────────────────────────────────────────────────
     | GET /pesapal/ipn
     |
     | Pesapal hits this server-to-server to notify of payment events.
     | Must return "OK" with HTTP 200. Do NOT redirect.
     | Query string: orderTrackingId, orderMerchantReference, orderNotificationType
     |────────────────────────────────────────────────────────────*/
    public function ipn(Request $request)
    {
        $orderTrackingId = $request->query('orderTrackingId');
        $merchantRef     = $request->query('orderMerchantReference');

        Log::info('Pesapal IPN received', $request->query());

        if (empty($orderTrackingId)) {
            Log::warning('Pesapal IPN missing orderTrackingId');
            return response('MISSING_TRACKING_ID', 400);
        }

        try {
            $status    = $this->service->getTransactionStatus($orderTrackingId);
            $completed = $this->service->isCompleted($status);

            Log::info('Pesapal IPN status resolved', [
                'merchant_ref'      => $merchantRef,
                'order_tracking_id' => $orderTrackingId,
                'completed'         => $completed,
                'status'            => $status['payment_status_description'] ?? null,
            ]);

            // ── TODO: update your Booking/Order here ──
            // $booking = Booking::where('reference', $merchantRef)->first();
            // if ($booking && $completed && $booking->payment_status !== 'paid') {
            //     $booking->update([
            //         'payment_status'    => 'paid',
            //         'payment_reference' => $orderTrackingId,
            //         'payment_method'    => $status['payment_method'] ?? 'pesapal',
            //     ]);
            //     // dispatch(new SendTicketEmail($booking));
            // }

        } catch (\Throwable $e) {
            Log::error('Pesapal IPN processing error', ['error' => $e->getMessage()]);
            // Still return 200 so Pesapal doesn't keep retrying for our own errors
        }

        return response('OK', 200);
    }

    /* ─────────────────────────────────────────────────────────────
     | POST /pesapal/register-ipn   (protected — admin/artisan only)
     |
     | Run once to register your IPN URL with Pesapal.
     | Copy the returned ipn_id into PESAPAL_IPN_ID in .env
     |────────────────────────────────────────────────────────────*/
    public function registerIpn(Request $request)
    {
        try {
            $result = $this->service->registerIpn(route('pesapal.ipn'));
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 502);
        }

        return response()->json([
            'message' => 'IPN registered. Copy ipn_id into PESAPAL_IPN_ID in your .env',
            'data'    => $result,
        ]);
    }
}