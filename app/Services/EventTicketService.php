<?php

namespace App\Services;

use App\Models\Event;
use App\Models\EventBooking;
use App\Models\EventPaymentLog;
use App\Models\GenericTicket;
use App\Models\TicketTier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EventTicketService
{
    // -------------------------------------------------------
    // Booking creation (with DB transaction + row locking)
    // -------------------------------------------------------

    /**
     * Create a pending booking, decrement tier capacity atomically.
     *
     * @throws \Exception on overbooking or validation failure
     */
    public function createPendingBooking(array $data): EventBooking
    {
        return DB::transaction(function () use ($data) {
            // Lock the tier row to prevent race conditions
            /** @var TicketTier $tier */
            $tier = TicketTier::lockForUpdate()->findOrFail($data['ticket_tier_id']);

            if (!$tier->is_active) {
                throw new \Exception('This ticket tier is no longer available.');
            }

            $qty = (int) $data['quantity'];

            if ($qty < 1 || $qty > $tier->max_per_order) {
                throw new \Exception("Quantity must be between 1 and {$tier->max_per_order}.");
            }

            if ($tier->remaining < $qty) {
                throw new \Exception('Not enough tickets remaining for this tier.');
            }

            // Increment sold count
            $tier->increment('tickets_sold', $qty);

            // Create booking
            $booking = EventBooking::create([
                'event_id'       => $tier->event_id,
                'ticket_tier_id' => $tier->id,
                'user_id'        => $data['user_id'] ?? null,
                'first_name'     => $data['first_name'],
                'last_name'      => $data['last_name'],
                'email'          => $data['email'],
                'phone'          => $data['phone'],
                'id_number'      => $data['id_number'] ?? null,
                'quantity'       => $qty,
                'unit_price'     => $tier->price,
                'total_amount'   => $tier->price * $qty,
                'currency'       => $tier->currency,
                'payment_method' => $data['payment_method'] ?? null,
                'status'         => 'pending',
            ]);

            return $booking;
        });
    }

    // -------------------------------------------------------
    // Confirm booking + generate e-ticket assets
    // -------------------------------------------------------

    public function confirmBooking(EventBooking $booking, string $paymentReference, array $paymentData = []): void
    {
        if ($booking->status === 'confirmed') {
            return; // idempotent
        }

        $booking->update(array_filter([
            'status'                => 'confirmed',
            'payment_reference'     => $booking->payment_reference ?: $paymentReference,
            'payment_status'        => $paymentData['payment_status'] ?? 'paid',
            'mpesa_receipt_number'  => $paymentData['mpesa_receipt_number'] ?? null,
            'notes'                 => $paymentData['notes'] ?? $booking->notes,
        ], static fn ($value) => $value !== null));

        // Generate QR + PDF
        $this->generateQrCode($booking);
        $this->generatePdfTicket($booking);
    }

    // -------------------------------------------------------
    // QR Code generation
    // -------------------------------------------------------

    public function generateQrCode(EventBooking $booking): string
    {
        $dir  = 'event-tickets/qr/' . $booking->event_id;
        $path = $dir . '/' . $booking->booking_ref . '.svg';

        Storage::disk('public')->makeDirectory($dir);

        // Encode the public ticket URL so scanning opens full booking details
        $url = url('/ticket/' . $booking->booking_ref);

        $svg = QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->generate($url);

        Storage::disk('public')->put($path, $svg);

        $booking->update(['qr_code_path' => $path]);

        return $path;
    }

    // -------------------------------------------------------
    // PDF ticket generation
    // -------------------------------------------------------

    /**
     * Generate a QR code as a PNG using GD (no imagick required).
     * Draws each module (black/white square) directly onto a GD canvas.
     */
    public function generateQrPngBase64(string $url, int $size = 200): ?string
    {
        try {
            // Get the raw QR matrix from BaconQrCode
            $encoder = new \BaconQrCode\Encoder\Encoder();
            $qrCode  = $encoder->encode($url, \BaconQrCode\Common\ErrorCorrectionLevel::H());
            $matrix  = $qrCode->getMatrix();
            $modules = $matrix->getWidth(); // number of modules (cells)

            $quiet   = 4;                          // quiet zone in modules
            $total   = $modules + $quiet * 2;
            $scale   = max(2, (int) floor($size / $total));
            $imgSize = $total * $scale;

            $img   = imagecreatetruecolor($imgSize, $imgSize);
            $white = imagecolorallocate($img, 255, 255, 255);
            $black = imagecolorallocate($img, 0, 0, 0);
            imagefill($img, 0, 0, $white);

            for ($y = 0; $y < $modules; $y++) {
                for ($x = 0; $x < $modules; $x++) {
                    if ($matrix->get($x, $y) === 1) {
                        $px = ($x + $quiet) * $scale;
                        $py = ($y + $quiet) * $scale;
                        imagefilledrectangle($img, $px, $py, $px + $scale - 1, $py + $scale - 1, $black);
                    }
                }
            }

            ob_start();
            imagepng($img);
            $png = ob_get_clean();
            imagedestroy($img);

            return base64_encode($png);
        } catch (\Throwable $e) {
            Log::warning('QR PNG generation failed: ' . $e->getMessage());
            return null;
        }
    }

    public function generatePdfTicket(EventBooking $booking): string
    {
        $booking->load(['event', 'ticketTier']);

        $ticketUrl   = url('/ticket/' . $booking->booking_ref);
        $qrPngBase64 = $this->generateQrPngBase64($ticketUrl, 300);

        $pdf = Pdf::loadView('emails.event-ticket-pdf', [
            'booking'     => $booking,
            'event'       => $booking->event,
            'tier'        => $booking->ticketTier,
            'qrPngBase64' => $qrPngBase64,
            'ticketUrl'   => $ticketUrl,
        ])->setPaper('a4', 'landscape');

        $dir  = 'event-tickets/pdf/' . $booking->event_id;
        $path = $dir . '/' . $booking->booking_ref . '.pdf';

        Storage::disk('local')->makeDirectory($dir);
        Storage::disk('local')->put($path, $pdf->output());

        $booking->update(['pdf_ticket_path' => $path]);

        return $path;
    }

    // -------------------------------------------------------
    // Gate check-in
    // -------------------------------------------------------

    /**
     * Atomically validate and mark a ticket as used.
     *
     * Uses a DB transaction + pessimistic row lock (SELECT … FOR UPDATE) so
     * that two simultaneous scans of the same booking reference cannot both
     * succeed — the second request will block until the first commits, then
     * see ticket_used = true and return the "already used" response.
     */
    public function checkIn(string $bookingRef, int $operatorId, ?string $ip = null): array
    {
        try {
            return DB::transaction(function () use ($bookingRef, $operatorId, $ip) {

                // Lock the row for the duration of this transaction.
                // Any concurrent request for the same booking_ref will wait here.
                $booking = EventBooking::with('event', 'ticketTier')
                    ->where('booking_ref', $bookingRef)
                    ->lockForUpdate()
                    ->first();

                if (!$booking) {
                    Log::warning('Gate check-in: booking not found', [
                        'booking_ref' => $bookingRef,
                        'operator_id' => $operatorId,
                        'ip'          => $ip,
                    ]);
                    return ['success' => false, 'status' => 'not_found', 'message' => 'Booking not found.'];
                }

                if ($booking->status !== 'confirmed') {
                    Log::info('Gate check-in: booking not confirmed', [
                        'booking_ref' => $bookingRef,
                        'status'      => $booking->status,
                        'operator_id' => $operatorId,
                        'ip'          => $ip,
                    ]);
                    return [
                        'success' => false,
                        'status'  => 'not_confirmed',
                        'message' => 'Booking is not confirmed (status: ' . $booking->status . ').',
                    ];
                }

                // Ticket already used — return details of the original check-in
                if ($booking->ticket_used) {
                    Log::warning('Gate check-in: duplicate scan attempt', [
                        'booking_ref'    => $bookingRef,
                        'first_checkin'  => $booking->checked_in_at?->toIso8601String(),
                        'operator_id'    => $operatorId,
                        'ip'             => $ip,
                    ]);

                    $checkedInByName = $booking->checkedInBy?->name ?? 'Unknown';

                    return [
                        'success'           => false,
                        'status'            => 'already_used',
                        'message'           => 'Ticket already used.',
                        'booking_ref'       => $booking->booking_ref,
                        'attendee'          => $booking->full_name,
                        'event'             => $booking->event->name,
                        'tier'              => $booking->ticketTier->name,
                        'first_checked_in_at'  => $booking->checked_in_at?->format('d M Y · g:i A'),
                        'first_checked_in_by'  => $checkedInByName,
                    ];
                }

                // All clear — mark as used atomically within this transaction
                $booking->update([
                    'ticket_used'   => true,
                    'checked_in_at' => now(),
                    'checked_in_by' => $operatorId,
                ]);

                Log::info('Gate check-in: success', [
                    'booking_ref' => $bookingRef,
                    'attendee'    => $booking->full_name,
                    'event'       => $booking->event->name,
                    'operator_id' => $operatorId,
                    'ip'          => $ip,
                ]);

                return [
                    'success'       => true,
                    'status'        => 'ok',
                    'message'       => 'Check-in successful.',
                    'booking_ref'   => $booking->booking_ref,
                    'attendee'      => $booking->full_name,
                    'event'         => $booking->event->name,
                    'tier'          => $booking->ticketTier->name,
                    'quantity'      => $booking->quantity,
                    'checked_in_at' => now()->format('d M Y · g:i A'),
                ];
            });
        } catch (\Throwable $e) {
            Log::error('Gate check-in: unexpected error', [
                'booking_ref' => $bookingRef,
                'error'       => $e->getMessage(),
            ]);
            return ['success' => false, 'status' => 'error', 'message' => 'Server error. Please try again.'];
        }
    }

    /**
     * Atomic check-in scoped to a specific event — used by the public gate page.
     *
     * Identical to checkIn() but adds an event_id scope so a ticket for
     * Event A cannot be accepted at Event B's gate, and accepts a nullable
     * operatorId (gate assistants have no user account).
     */
    public function checkInForEvent(
        int $eventId,
        string $bookingRef,
        ?int $operatorId,
        ?string $ip = null,
        ?string $gateToken = null,
        ?string $assistantName = null,
    ): array {
        try {
            return DB::transaction(function () use ($eventId, $bookingRef, $operatorId, $ip, $gateToken, $assistantName) {

                $booking = EventBooking::with('event', 'ticketTier')
                    ->where('booking_ref', $bookingRef)
                    ->lockForUpdate()
                    ->first();

                if (!$booking) {
                    // If not found in event_bookings, try generic_tickets
                    $genericTicket = GenericTicket::with('event', 'tier')
                        ->where('ticket_code', $bookingRef)
                        ->lockForUpdate()
                        ->first();

                    if ($genericTicket) {
                        // Handle generic ticket scan
                        $genService = new GenericTicketService();
                        return $genService->scanGenericTicket(
                            ticketCode: $bookingRef,
                            eventId: $eventId,
                            assistantName: $assistantName,
                            location: null,
                            ip: $ip,
                            gateToken: $gateToken,
                        );
                    }

                    Log::warning('Public gate check-in: booking not found', [
                        'booking_ref' => $bookingRef,
                        'event_id'    => $eventId,
                        'gate_token'  => $gateToken,
                        'ip'          => $ip,
                    ]);
                    return ['success' => false, 'status' => 'not_found', 'message' => 'Ticket not recognised'];
                }

                // Ensure the ticket belongs to this event
                if ($booking->event_id !== $eventId) {
                    Log::warning('Public gate check-in: wrong event', [
                        'booking_ref'    => $bookingRef,
                        'booking_event'  => $booking->event_id,
                        'gate_event'     => $eventId,
                        'gate_token'     => $gateToken,
                        'ip'             => $ip,
                    ]);
                    return [
                        'success' => false,
                        'status'  => 'wrong_event',
                        'message' => 'This ticket is for a different event.',
                    ];
                }

                if ($booking->status !== 'confirmed') {
                    return [
                        'success' => false,
                        'status'  => 'not_confirmed',
                        'message' => 'Booking is not confirmed (status: ' . $booking->status . ').',
                    ];
                }

                if ($booking->ticket_used) {
                    Log::warning('Public gate check-in: duplicate scan', [
                        'booking_ref'   => $bookingRef,
                        'first_checkin' => $booking->checked_in_at?->toIso8601String(),
                        'gate_token'    => $gateToken,
                        'ip'            => $ip,
                    ]);

                    $checkedInByName = $booking->checkedInBy?->name ?? 'Gate staff';

                    return [
                        'success'              => false,
                        'status'               => 'already_used',
                        'message'              => 'Ticket already used.',
                        'booking_ref'          => $booking->booking_ref,
                        'attendee'             => $booking->full_name,
                        'tier'                 => $booking->ticketTier->name,
                        'first_checked_in_at'  => $booking->checked_in_at?->format('d M Y · g:i A'),
                        'first_checked_in_by'  => $checkedInByName,
                    ];
                }

                $booking->update([
                    'ticket_used'   => true,
                    'checked_in_at' => now(),
                    'checked_in_by' => $operatorId, // null for gate assistants
                ]);

                Log::info('Public gate check-in: success', [
                    'booking_ref'    => $bookingRef,
                    'attendee'       => $booking->full_name,
                    'event_id'       => $eventId,
                    'gate_token'     => $gateToken,
                    'assistant_name' => $assistantName,
                    'ip'             => $ip,
                ]);

                return [
                    'success'       => true,
                    'status'        => 'ok',
                    'message'       => 'Welcome in!',
                    'booking_ref'   => $booking->booking_ref,
                    'attendee'      => $booking->full_name,
                    'tier'          => $booking->ticketTier->name,
                    'quantity'      => $booking->quantity,
                    'checked_in_at' => now()->format('d M Y · g:i A'),
                ];
            });
        } catch (\Throwable $e) {
            Log::error('Public gate check-in: unexpected error', [
                'booking_ref' => $bookingRef,
                'error'       => $e->getMessage(),
            ]);
            return ['success' => false, 'status' => 'error', 'message' => 'Server error. Please try again.'];
        }
    }

    // -------------------------------------------------------
    // Payment log helper
    // -------------------------------------------------------

    public function logPayment(
        ?int $bookingId,
        ?string $bookingRef,
        string $provider,
        string $direction,
        string $endpoint,
        array $request,
        array $response,
        ?string $transactionId = null,
        ?string $status = null,
        ?string $error = null
    ): void {
        try {
            EventPaymentLog::create([
                'event_booking_id'  => $bookingId,
                'booking_ref'       => $bookingRef,
                'provider'          => $provider,
                'direction'         => $direction,
                'endpoint'          => $endpoint,
                'request_payload'   => $request,
                'response_payload'  => $response,
                'transaction_id'    => $transactionId,
                'status'            => $status,
                'error_message'     => $error,
            ]);
        } catch (\Throwable $e) {
            Log::error('EventPaymentLog write failed', ['error' => $e->getMessage()]);
        }
    }

    // -------------------------------------------------------
    // Cancel booking (release capacity)
    // -------------------------------------------------------

    public function cancelBooking(EventBooking $booking, string $reason = ''): void
    {
        if (in_array($booking->status, ['cancelled', 'refunded'])) {
            return;
        }

        DB::transaction(function () use ($booking, $reason) {
            // Release capacity
            TicketTier::where('id', $booking->ticket_tier_id)
                ->decrement('tickets_sold', $booking->quantity);

            $booking->update([
                'status' => 'cancelled',
                'notes'  => $reason ?: $booking->notes,
            ]);
        });
    }
}
