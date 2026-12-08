<?php

namespace App\Http\Controllers;

use App\Mail\EventTicketConfirmation;
use App\Models\Event;
use App\Models\EventBooking;
use App\Services\EventTicketService;
use App\Services\MpesaService;
use App\Services\PesapalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class EventBookingController extends Controller
{
    public function __construct(
        protected EventTicketService $ticketService,
        protected MpesaService $mpesaService,
        protected PesapalService $pesapalService,
        protected \App\Services\JengaService $jengaService,
    ) {}

    // -------------------------------------------------------
    // GET /events/{slug}/checkout
    // -------------------------------------------------------
    public function checkout(Event $event, Request $request)
    {
        if (!$event->is_active) {
            abort(404);
        }

        if ($event->is_ended) {
            abort(403, 'This event has ended.');
        }

        $event->load(['ticketTiers' => fn ($q) => $q->active()]);

        $selectedTierId = $request->get('tier');
        $selectedTier   = $selectedTierId
            ? $event->ticketTiers->firstWhere('id', $selectedTierId)
            : $event->ticketTiers->first();

        // Pass Pesapal iframe URL to view if we're returning from a Pesapal initiation
        return view('events.checkout', array_filter([
            'event'             => $event,
            'selectedTier'      => $selectedTier,
            'pesapalIframeUrl'  => session('pesapalIframeUrl'),
            'pesapalBookingRef' => session('pesapalBookingRef'),
        ]));
    }

    // -------------------------------------------------------
    // POST /events/{slug}/checkout
    // -------------------------------------------------------
    public function store(Event $event, Request $request)
    {
        if ($event->is_ended) {
            return back()->withErrors(['general' => 'This event has already ended. Booking is not allowed.']);
        }

        $validator = Validator::make($request->all(), [
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'email'          => 'required|email|max:255',
            'phone'          => ['required', 'string', 'regex:/^(\+?254|0)[17]\d{8}$/'],
            'id_number'      => 'nullable|string|max:50',
            'ticket_tier_id' => 'required|exists:ticket_tiers,id',
            'quantity'       => 'required|integer|min:1|max:10',
            'payment_method' => 'required|in:mpesa,equity,card,pesapal',
        ], [
            'phone.regex' => 'Please enter a valid Kenyan phone number (e.g. 0712345678 or +254712345678).',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $booking = $this->ticketService->createPendingBooking([
                'ticket_tier_id' => $request->ticket_tier_id,
                'user_id'        => auth()->id(),
                'first_name'     => $request->first_name,
                'last_name'      => $request->last_name,
                'email'          => $request->email,
                'phone'          => $request->phone,
                'id_number'      => $request->id_number,
                'quantity'       => $request->quantity,
                'payment_method' => $request->payment_method,
            ]);
        } catch (\Exception $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }

        return match ($request->payment_method) {
            'mpesa'   => $this->initiateMpesa($booking, $request),
            'equity'  => $this->initiateEquity($booking),
            'card'    => $this->initiateCard($booking),
            'pesapal' => $this->initiatePesapal($booking),
            default   => back()->withErrors(['general' => 'Unknown payment method.']),
        };
    }

    // -------------------------------------------------------
    // M-Pesa STK Push
    // -------------------------------------------------------
    protected function initiateMpesa(EventBooking $booking, Request $request)
    {
        try {
            $phone  = $this->formatMpesaPhone($booking->phone);
            $amount = (int) ceil($booking->total_amount);

            $response = $this->mpesaService->stkPush(
                $phone,
                $amount,
                $booking->booking_ref,
                'Event ticket: ' . $booking->event->name,
                route('events.payment.mpesa.callback')
            );

            $checkoutRequestId = $response['checkout_request_id'] ?? null;

            $this->ticketService->logPayment(
                $booking->id,
                $booking->booking_ref,
                'mpesa',
                'outbound',
                'stkpush',
                ['phone' => $phone, 'amount' => $amount],
                $response ?? [],
                $checkoutRequestId,
                $response['success'] ? 'initiated' : 'failed',
                $response['success'] ? null : ($response['message'] ?? 'STK push failed')
            );

            if (!($response['success'] ?? false)) {
                $this->ticketService->cancelBooking($booking, 'M-Pesa STK push failed: ' . ($response['message'] ?? 'unknown error'));
                return back()->withErrors(['general' => 'M-Pesa error: ' . ($response['message'] ?? 'Could not send payment prompt. Please try again.')])->withInput();
            }

            $booking->update(['payment_reference' => $checkoutRequestId]);

            return redirect()->route('events.booking.pending', $booking->booking_ref)
                ->with('mpesa_message', '📱 An M-Pesa payment request has been initiated for ' . $booking->phone . '. Please approve the prompt on your phone and enter your PIN to complete payment.');

        } catch (\Exception $e) {
            Log::error('M-Pesa STK push failed', ['error' => $e->getMessage(), 'booking' => $booking->booking_ref]);
            $this->ticketService->cancelBooking($booking, 'M-Pesa initiation failed');
            return back()->withErrors(['general' => 'M-Pesa payment could not be initiated. Please try again.'])->withInput();
        }
    }

    // -------------------------------------------------------
    // Equity / Jenga
    // -------------------------------------------------------
    protected function initiateEquity(EventBooking $booking)
    {
        if (!$this->jengaService->isConfigured()) {
            Log::info('Jenga not configured — showing manual payment instructions', [
                'booking' => $booking->booking_ref,
            ]);

            $this->ticketService->logPayment(
                $booking->id, $booking->booking_ref,
                'equity', 'outbound', 'manual-fallback',
                [], ['note' => 'Jenga not configured — manual payment instructions shown'],
                null, 'pending'
            );

            return redirect()->route('events.booking.pending', $booking->booking_ref)
                ->with('equity_message', $this->buildManualPaymentMessage($booking));
        }

        try {
            $response   = $this->jengaService->stkPush(
                $booking->phone,
                (float) $booking->total_amount,
                $booking->booking_ref,
                'Event ticket: ' . $booking->event->name
            );
            $paymentRef = $response['_payment_ref'] ?? $this->jengaService->shortRef($booking->booking_ref);

            $this->ticketService->logPayment(
                $booking->id, $booking->booking_ref,
                'equity', 'outbound', 'stk-push',
                ['phone' => $booking->phone, 'amount' => $booking->total_amount],
                $response, $paymentRef, 'initiated'
            );

            $booking->update(['payment_reference' => $paymentRef]);

            return redirect()->route('events.booking.pending', $booking->booking_ref)
                ->with('equity_message', 'An M-Pesa prompt has been sent to ' . $booking->phone . ' via Equity/Jenga. Enter your PIN to complete payment.');

        } catch (\Exception $e) {
            Log::error('Jenga STK push failed', ['error' => $e->getMessage(), 'booking' => $booking->booking_ref]);
            $this->ticketService->logPayment(
                $booking->id, $booking->booking_ref,
                'equity', 'outbound', 'api-failed-manual-fallback',
                [], ['error' => $e->getMessage()], null, 'pending'
            );

            return redirect()->route('events.booking.pending', $booking->booking_ref)
                ->with('equity_message', $this->buildManualPaymentMessage($booking))
                ->with('equity_warning', 'Automatic payment prompt could not be sent. Please use the manual payment details below.');
        }
    }

    protected function buildManualPaymentMessage(EventBooking $booking): string
    {
        $merchantCode = config('services.jenga.merchant_code') ?: env('JENGA_MERCHANT_CODE', '');
        $amount       = number_format($booking->total_amount, 2);
        $currency     = $booking->currency;
        $ref          = $booking->booking_ref;

        if ($merchantCode) {
            return "Please pay {$currency} {$amount} to Equity Bank Merchant Code <strong>{$merchantCode}</strong> "
                 . "using your Equity Mobile app or EazzyPay. "
                 . "Use reference: <strong>{$ref}</strong>. "
                 . "Your booking will be confirmed once payment is verified.";
        }

        return "Please pay {$currency} {$amount} via Equity Bank and use reference <strong>{$ref}</strong>. "
             . "Contact us at " . config('mail.from.address', 'support@milesmontego.com')
             . " with your payment confirmation to complete your booking.";
    }

    // -------------------------------------------------------
    // Card (Flutterwave / Stripe)
    // -------------------------------------------------------
    protected function initiateCard(EventBooking $booking)
    {
        return redirect()->route('events.booking.pending', $booking->booking_ref)
            ->with('card_message', 'Card payment coming soon. Your booking reference is: ' . $booking->booking_ref);
    }

    // -------------------------------------------------------
    // Pesapal v3 — submit order, get iframe URL, show in checkout view
    // -------------------------------------------------------
    protected function initiatePesapal(EventBooking $booking)
    {
        try {
            $booking->loadMissing(['event', 'ticketTier']);

            $result = $this->pesapalService->submitOrder([
                'amount'       => (float) $booking->total_amount,
                'currency'     => $booking->currency ?? 'KES',
                'merchant_ref' => $booking->booking_ref,
                'description'  => 'Event ticket: ' . $booking->event->name,
                'callback_url' => route('events.payment.pesapal.callback'),
                'first_name'   => $booking->first_name,
                'last_name'    => $booking->last_name,
                'email'        => $booking->email,
                'phone'        => $booking->phone,
            ]);

            // Store the Pesapal order tracking ID on the booking
            $booking->update([
                'payment_reference' => $result['order_tracking_id'] ?? $booking->booking_ref,
            ]);

            $this->ticketService->logPayment(
                $booking->id,
                $booking->booking_ref,
                'pesapal',
                'outbound',
                'order-submitted',
                ['amount' => $booking->total_amount, 'currency' => $booking->currency],
                $result,
                $result['order_tracking_id'] ?? null,
                'initiated'
            );

            // Flash the iframe URL into session and redirect back to the checkout
            // page — the blade will detect pesapalIframeUrl in session and show the iframe
            return redirect()
                ->route('events.checkout', $booking->event)
                ->with('pesapalIframeUrl',  $result['redirect_url'])
                ->with('pesapalBookingRef', $booking->booking_ref);

        } catch (\Throwable $e) {
            Log::error('Pesapal initiation failed', [
                'error'   => $e->getMessage(),
                'booking' => $booking->booking_ref,
            ]);

            $this->ticketService->cancelBooking($booking, 'Pesapal initiation failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->withErrors(['general' => 'Pesapal payment could not be initiated: ' . $e->getMessage()]);
        }
    }

    // -------------------------------------------------------
    // GET /events/booking/{ref}/pending
    // -------------------------------------------------------
    public function pending(string $ref)
    {
        $booking = EventBooking::with('event', 'ticketTier')
            ->where('booking_ref', $ref)
            ->firstOrFail();

        return view('events.booking-pending', compact('booking'));
    }

    // -------------------------------------------------------
    // GET /events/booking/{ref}/status — AJAX status poll
    // -------------------------------------------------------
    public function status(string $ref)
    {
        $booking = EventBooking::where('booking_ref', $ref)->firstOrFail();

        if ($booking->status === 'pending' && $booking->payment_method === 'mpesa' && $booking->payment_reference) {
            try {
                $result = $this->mpesaService->stkQuery($booking->payment_reference);
                $status = $result['status'] ?? null;

                if (($result['success'] ?? false) && $status === 'completed') {
                    $transactionId = $result['transaction_id'] ?? $booking->payment_reference;
                    $this->ticketService->confirmBooking($booking, $transactionId);

                    try {
                        $booking->load('event', 'ticketTier');
                        Mail::to($booking->email)->send(new EventTicketConfirmation($booking));
                    } catch (\Throwable $e) {
                        Log::error('M-Pesa poll confirm email failed', ['error' => $e->getMessage()]);
                    }

                    $booking->refresh();
                } elseif (in_array($status, ['cancelled', 'timeout', 'failed'], true)) {
                    $this->ticketService->cancelBooking($booking, 'M-Pesa payment failed on poll: ' . ($result['message'] ?? $status));
                    $booking->refresh();
                }
            } catch (\Throwable $e) {
                Log::debug('M-Pesa status query failed during poll', ['error' => $e->getMessage()]);
            }
        }

        if ($booking->status === 'pending' && $booking->payment_method === 'equity' && $booking->payment_reference) {
            try {
                $result = $this->jengaService->queryStatus($booking->payment_reference);
                $code   = $result['code'] ?? null;

                if (in_array($code, [2, 3, 4], true)) {
                    $transactionId = $result['telcoReference'] ?? $result['transactionReference'] ?? $booking->payment_reference;
                    $this->ticketService->confirmBooking($booking, $transactionId);
                    try {
                        $booking->load('event', 'ticketTier');
                        Mail::to($booking->email)->send(new EventTicketConfirmation($booking));
                    } catch (\Throwable $e) {
                        Log::error('Jenga poll confirm email failed', ['error' => $e->getMessage()]);
                    }
                    $booking->refresh();
                } elseif (in_array($code, [1, 5, 6, 7], true)) {
                    $this->ticketService->cancelBooking($booking, 'Jenga payment failed on poll: code ' . $code);
                    $booking->refresh();
                }
            } catch (\Throwable $e) {
                Log::debug('Jenga status query failed during poll', ['error' => $e->getMessage()]);
            }
        }

        return response()->json([
            'status'      => $booking->status,
            'booking_ref' => $booking->booking_ref,
            'redirect'    => $booking->status === 'confirmed'
                ? route('events.booking.confirmation', $booking->booking_ref)
                : null,
        ]);
    }

    // -------------------------------------------------------
    // GET /events/booking/{ref}/confirmation
    // -------------------------------------------------------
    public function confirmation(string $ref)
    {
        $booking = EventBooking::with('event', 'ticketTier')
            ->where('booking_ref', $ref)
            ->firstOrFail();

        if ($booking->status !== 'confirmed') {
            return redirect()->route('events.booking.pending', $ref);
        }

        return view('events.booking-confirmation', compact('booking'));
    }

    // -------------------------------------------------------
    // GET /my-tickets
    // -------------------------------------------------------
    public function myTickets(Request $request)
    {
        $bookings = EventBooking::with('event', 'ticketTier')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('events.my-tickets', compact('bookings'));
    }

    // -------------------------------------------------------
    // GET /my-tickets/{ref}/download
    // -------------------------------------------------------
    public function downloadTicket(string $ref)
    {
        $booking = EventBooking::where('booking_ref', $ref)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($booking->status !== 'confirmed') {
            abort(403, 'Ticket not confirmed.');
        }

        if (!$booking->pdf_ticket_path) {
            $this->ticketService->generatePdfTicket($booking);
            $booking->refresh();
        }

        return response()->download(
            storage_path('app/private/' . $booking->pdf_ticket_path),
            'ticket-' . $booking->booking_ref . '.pdf'
        );
    }

    // -------------------------------------------------------
    // POST /my-tickets/{ref}/transfer
    // -------------------------------------------------------
    public function transferTicket(Request $request, string $ref)
    {
        $request->validate(['email' => 'required|email']);

        $booking = EventBooking::where('booking_ref', $ref)
            ->where('user_id', auth()->id())
            ->where('status', 'confirmed')
            ->firstOrFail();

        $newUser = \App\Models\User::where('email', $request->email)->first();

        $booking->update([
            'email'   => $request->email,
            'user_id' => $newUser?->id,
        ]);

        return back()->with('success', 'Ticket transferred to ' . $request->email);
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------
    protected function formatMpesaPhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }
        if (str_starts_with($phone, '+')) {
            $phone = ltrim($phone, '+');
        }
        return $phone;
    }

    // -------------------------------------------------------
    // GET /ticket/{ref}  — public QR scan landing page
    // -------------------------------------------------------
    public function publicTicket(string $ref)
    {
        $booking = EventBooking::with('event', 'ticketTier')
            ->where('booking_ref', strtoupper($ref))
            ->firstOrFail();

        if ($booking->status !== 'confirmed') {
            abort(404);
        }

        // Regenerate PDF if missing so download always works
        if (!$booking->pdf_ticket_path || !\Illuminate\Support\Facades\Storage::disk('local')->exists($booking->pdf_ticket_path)) {
            $this->ticketService->generatePdfTicket($booking);
            $booking->refresh();
        }

        return view('events.ticket-public', compact('booking'));
    }

    // -------------------------------------------------------
    // GET /ticket/{ref}/download  — public PDF download (no auth)
    // -------------------------------------------------------
    public function publicDownload(string $ref)
    {
        $booking = EventBooking::where('booking_ref', strtoupper($ref))->firstOrFail();

        if ($booking->status !== 'confirmed') {
            abort(404);
        }

        // Regenerate if missing
        if (!$booking->pdf_ticket_path || !\Illuminate\Support\Facades\Storage::disk('local')->exists($booking->pdf_ticket_path)) {
            $booking->load('event', 'ticketTier');
            $this->ticketService->generatePdfTicket($booking);
            $booking->refresh();
        }

        $path = storage_path('app/private/' . $booking->pdf_ticket_path);

        if (!file_exists($path)) {
            abort(404, 'Ticket PDF not found. Please contact support.');
        }

        return response()->download($path, 'ticket-' . $booking->booking_ref . '.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }
}