<?php

namespace App\Console\Commands;

use App\Models\EventBooking;
use App\Services\EventTicketService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ExpireEventBookings extends Command
{
    protected $signature = 'events:expire-bookings
                            {--minutes=30 : Cancel pending/cancelled bookings older than this many minutes}
                            {--dry-run    : Show what would be cancelled without actually doing it}';

    protected $description = 'Cancel pending or stale-cancelled event bookings older than N minutes and return tickets to inventory';

    public function handle(EventTicketService $ticketService): int
    {
        $minutes = (int) $this->option('minutes');
        $dryRun  = $this->option('dry-run');
        $cutoff  = now()->subMinutes($minutes);

        // Pending bookings older than the cutoff that were never confirmed
        $stale = EventBooking::whereIn('status', ['pending'])
            ->where('created_at', '<=', $cutoff)
            ->get();

        if ($stale->isEmpty()) {
            $this->info('No stale bookings found.');
            return Command::SUCCESS;
        }

        $this->info("Found {$stale->count()} stale pending booking(s) older than {$minutes} minutes.");

        if ($dryRun) {
            foreach ($stale as $booking) {
                $this->line("  [dry-run] Would cancel: {$booking->booking_ref} (created {$booking->created_at})");
            }
            return Command::SUCCESS;
        }

        $cancelled = 0;
        $failed    = 0;

        foreach ($stale as $booking) {
            try {
                $ticketService->cancelBooking(
                    $booking,
                    "Auto-expired: no payment received within {$minutes} minutes."
                );
                $cancelled++;
                Log::info('ExpireEventBookings: cancelled stale booking', [
                    'booking_ref' => $booking->booking_ref,
                    'created_at'  => $booking->created_at,
                    'qty'         => $booking->quantity,
                    'tier_id'     => $booking->ticket_tier_id,
                ]);
            } catch (\Throwable $e) {
                $failed++;
                Log::error('ExpireEventBookings: failed to cancel booking', [
                    'booking_ref' => $booking->booking_ref,
                    'error'       => $e->getMessage(),
                ]);
            }
        }

        $this->info("Done. Cancelled: {$cancelled}, Failed: {$failed}.");

        return Command::SUCCESS;
    }
}
