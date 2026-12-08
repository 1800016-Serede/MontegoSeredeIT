<?php

namespace App\Services;

use App\Models\Event;
use App\Models\GenericTicket;
use App\Models\GenericTicketScan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class GenericTicketService
{
    // -------------------------------------------------------
    // Generate unique ticket code
    // -------------------------------------------------------

    /**
     * Generate a unique generic ticket code.
     * Format: MM-GEN-{8 uppercase hex chars}
     * Example: MM-GEN-4F9A2B1C
     */
    public function generateUniqueTicketCode(): string
    {
        do {
            $hex = strtoupper(bin2hex(random_bytes(4))); // 8 hex chars
            $code = "MM-GEN-{$hex}";
        } while (GenericTicket::where('ticket_code', $code)->exists());

        return $code;
    }

    // -------------------------------------------------------
    // Create generic ticket
    // -------------------------------------------------------

    /**
     * Create a new generic ticket for an event tier.
     * Auto-generates unique ticket code and creates QR code.
     */
    public function createGenericTicket(array $data): GenericTicket
    {
        return DB::transaction(function () use ($data) {
            $ticketCode = $this->generateUniqueTicketCode();

            $ticket = GenericTicket::create([
                'ticket_code' => $ticketCode,
                'event_id'    => $data['event_id'],
                'tier_id'     => $data['tier_id'],
                'label'       => $data['label'],
                'max_uses'    => $data['max_uses'],
                'used_count'  => 0,
                'is_active'   => true,
                'notes'       => $data['notes'] ?? null,
            ]);

            // Generate QR code
            $this->generateQrCode($ticket);

            Log::info('Generic ticket created', [
                'ticket_id'   => $ticket->id,
                'ticket_code' => $ticketCode,
                'event_id'    => $data['event_id'],
                'tier_id'     => $data['tier_id'],
                'max_uses'    => $data['max_uses'],
            ]);

            return $ticket;
        });
    }

    // -------------------------------------------------------
    // QR Code generation
    // -------------------------------------------------------

    /**
     * Generate QR code SVG for a generic ticket.
     * Encodes the ticket code.
     */
    public function generateQrCode(GenericTicket $ticket): string
    {
        $dir = 'generic-tickets/qr/' . $ticket->event_id;
        $path = $dir . '/' . $ticket->ticket_code . '.svg';

        // Ensure directory exists before writing SVG
        $fullPath = Storage::disk('public')->path($path);
        $fullDir  = dirname($fullPath);
        if (!is_dir($fullDir)) {
            @mkdir($fullDir, 0755, true);
        }

        QrCode::format('svg')
            ->size(400)
            ->generate($ticket->ticket_code, $fullPath);

        return $path;
    }

    // -------------------------------------------------------
    // Check-in / Scan generic ticket
    // -------------------------------------------------------

    /**
     * Scan a generic ticket at the gate.
     * Increments used_count, logs scan, auto-deactivates if exhausted.
     *
     * @return array with keys: success, status, message, ticket_code, label, tier, used, max_uses, remaining
     */
    public function scanGenericTicket(
        string $ticketCode,
        int $eventId,
        ?string $assistantName = null,
        ?string $location = null,
        ?string $ip = null,
        ?string $gateToken = null,
    ): array {
        try {
            return DB::transaction(function () use ($ticketCode, $eventId, $assistantName, $location, $ip, $gateToken) {

                $ticket = GenericTicket::with('event', 'tier')
                    ->where('ticket_code', $ticketCode)
                    ->lockForUpdate()
                    ->first();

                if (!$ticket) {
                    Log::warning('Generic ticket scan: ticket not found', [
                        'ticket_code' => $ticketCode,
                        'event_id'    => $eventId,
                        'ip'          => $ip,
                        'gate_token'  => $gateToken,
                    ]);
                    return [
                        'success' => false,
                        'status'  => 'not_found',
                        'message' => 'Generic ticket not found.',
                    ];
                }

                // Verify ticket belongs to this event
                if ($ticket->event_id !== $eventId) {
                    Log::warning('Generic ticket scan: wrong event', [
                        'ticket_code'  => $ticketCode,
                        'ticket_event' => $ticket->event_id,
                        'gate_event'   => $eventId,
                        'ip'           => $ip,
                        'gate_token'   => $gateToken,
                    ]);
                    return [
                        'success' => false,
                        'status'  => 'wrong_event',
                        'message' => 'This ticket is for a different event.',
                    ];
                }

                // Check if deactivated
                if (!$ticket->is_active) {
                    Log::warning('Generic ticket scan: ticket deactivated', [
                        'ticket_code' => $ticketCode,
                        'event_id'    => $eventId,
                        'ip'          => $ip,
                        'gate_token'  => $gateToken,
                    ]);
                    return [
                        'success' => false,
                        'status'  => 'deactivated',
                        'message' => 'Ticket deactivated.',
                        'ticket_code' => $ticketCode,
                        'label'       => $ticket->label,
                        'tier'        => $ticket->tier->name,
                    ];
                }

                // Check if quota exhausted
                if ($ticket->used_count >= $ticket->max_uses) {
                    Log::warning('Generic ticket scan: quota exhausted', [
                        'ticket_code' => $ticketCode,
                        'event_id'    => $eventId,
                        'used_count'  => $ticket->used_count,
                        'max_uses'    => $ticket->max_uses,
                        'ip'          => $ip,
                        'gate_token'  => $gateToken,
                    ]);
                    return [
                        'success'    => false,
                        'status'     => 'quota_full',
                        'message'    => sprintf(
                            'Quota full — %d/%d uses exhausted',
                            $ticket->used_count,
                            $ticket->max_uses
                        ),
                        'ticket_code' => $ticketCode,
                        'label'       => $ticket->label,
                        'tier'        => $ticket->tier->name,
                        'used'        => $ticket->used_count,
                        'max_uses'    => $ticket->max_uses,
                    ];
                }

                // Increment usage
                $ticket->increment('used_count');

                // Log this scan
                GenericTicketScan::create([
                    'generic_ticket_id' => $ticket->id,
                    'scanned_at'        => now(),
                    'scanned_by'        => $assistantName,
                    'location'          => $location,
                ]);

                // Auto-deactivate if quota reached
                if ($ticket->used_count >= $ticket->max_uses) {
                    $ticket->update(['is_active' => false]);
                    Log::info('Generic ticket auto-deactivated (quota reached)', [
                        'ticket_code' => $ticketCode,
                        'event_id'    => $eventId,
                    ]);
                }

                Log::info('Generic ticket scanned successfully', [
                    'ticket_code' => $ticketCode,
                    'event_id'    => $eventId,
                    'used_count'  => $ticket->used_count,
                    'max_uses'    => $ticket->max_uses,
                    'assistant'   => $assistantName,
                    'ip'          => $ip,
                    'gate_token'  => $gateToken,
                ]);

                return [
                    'success'      => true,
                    'status'       => 'ok',
                    'message'      => 'Entry Granted',
                    'ticket_code'  => $ticketCode,
                    'label'        => $ticket->label,
                    'tier'         => $ticket->tier->name,
                    'used'         => $ticket->used_count,
                    'max_uses'     => $ticket->max_uses,
                    'remaining'    => $ticket->remaining,
                    'is_exhausted' => $ticket->is_exhausted,
                ];
            });
        } catch (\Exception $e) {
            Log::error('Generic ticket scan error', [
                'ticket_code' => $ticketCode,
                'error'       => $e->getMessage(),
            ]);
            return [
                'success' => false,
                'status'  => 'error',
                'message' => 'An error occurred during scan.',
            ];
        }
    }

    // -------------------------------------------------------
    // PDF Ticket generation
    // -------------------------------------------------------

    /**
     * Generate a printable PDF for a generic ticket.
     * Uses Miles Montego branding.
     * Returns the PDF filename for download/storage.
     */
    public function generatePdfTicket(GenericTicket $ticket): string
    {
        $dir = 'generic-tickets/pdf/' . $ticket->event_id;

        $filename = $ticket->ticket_code . '.pdf';
        $filepath = $dir . '/' . $filename;

        // Create view data
        $viewData = [
            'ticket'     => $ticket,
            'event'      => $ticket->event,
            'tier'       => $ticket->tier,
            'qrCodePath' => Storage::disk('public')->path('generic-tickets/qr/' . $ticket->event_id . '/' . $ticket->ticket_code . '.svg'),
        ];

        // Generate PDF
        $pdf = Pdf::loadView('pdfs.generic-ticket', $viewData)
            ->setOption('enable-local-file-access', true)
            ->setPaper('A4', 'landscape');

        // Store in storage
        Storage::disk('public')->put($filepath, $pdf->stream());

        Log::info('Generic ticket PDF generated', [
            'ticket_id'   => $ticket->id,
            'ticket_code' => $ticket->ticket_code,
            'filepath'    => $filepath,
        ]);

        return $filepath;
    }

    /**
     * Generate multiple tickets on a single sheet.
     * Returns a DomPDF PDF instance for the controller to stream/download.
     */
    public function generateMultiTicketPdf(GenericTicket $ticket, int $perPage = 2)
    {
        // Generate a multi-ticket PDF by repeating the SAME ticket N times.
        // This is the core use case: print multiple copies of the same generic ticket
        // so you can hand them out one at a time.

        $layout = match ($perPage) {
            4 => 'four', // 2x2 layout
            default => 'two', // 1x2 layout
        };

        // Repeat the same ticket N times
        $multiTickets = collect(array_fill(0, $perPage, $ticket));

        // Generate the same QR path for all copies
        $qrPath = Storage::disk('public')->path(
            'generic-tickets/qr/' . $ticket->event_id . '/' . $ticket->ticket_code . '.svg'
        );
        $qrCodePaths = collect(array_fill(0, $perPage, $qrPath));

        $viewData = [
            'tickets'     => $multiTickets,
            'event'       => $ticket->event,
            'perPage'     => $perPage,
            'layout'      => $layout,
            'qrCodePaths' => $qrCodePaths,
        ];

        return Pdf::loadView('pdfs.generic-ticket-multi', $viewData)
            ->setOption('enable-local-file-access', true)
            ->setPaper('A4', 'landscape');
    }

    // -------------------------------------------------------
    // Admin operations
    // -------------------------------------------------------

    /**
     * Deactivate a generic ticket.
     */
    public function deactivateTicket(GenericTicket $ticket): void
    {
        $ticket->update(['is_active' => false]);

        Log::info('Generic ticket deactivated', [
            'ticket_id'   => $ticket->id,
            'ticket_code' => $ticket->ticket_code,
        ]);
    }

    /**
     * Increase max_uses for a ticket (Admin).
     */
    public function increaseMaxUses(GenericTicket $ticket, int $newMax): void
    {
        if ($newMax <= $ticket->max_uses) {
            throw new \Exception('New max_uses must be greater than current max_uses.');
        }

        $oldMax = $ticket->max_uses;
        $ticket->update(['max_uses' => $newMax]);

        // Re-activate if it was auto-deactivated due to reaching quota
        if (!$ticket->is_active && $ticket->used_count < $newMax) {
            $ticket->update(['is_active' => true]);
        }

        Log::info('Generic ticket max_uses increased', [
            'ticket_id'   => $ticket->id,
            'ticket_code' => $ticket->ticket_code,
            'old_max'     => $oldMax,
            'new_max'     => $newMax,
        ]);
    }

    /**
     * Delete a generic ticket.
     */
    public function deleteTicket(GenericTicket $ticket): void
    {
        $code = $ticket->ticket_code;
        $ticket->delete();

        Log::info('Generic ticket deleted', [
            'ticket_code' => $code,
        ]);
    }

    /**
     * Get scan history for a ticket.
     */
    public function getScanHistory(GenericTicket $ticket)
    {
        return $ticket->scans()->orderByDesc('scanned_at')->get();
    }
}
