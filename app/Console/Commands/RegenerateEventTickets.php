<?php

namespace App\Console\Commands;

use App\Models\EventBooking;
use App\Services\EventTicketService;
use Illuminate\Console\Command;

class RegenerateEventTickets extends Command
{
    protected $signature = 'events:regenerate-tickets
                            {--ref=    : Regenerate a single booking by ref}
                            {--qr-only : Only regenerate QR codes, skip PDF}';

    protected $description = 'Regenerate QR codes (and PDFs) for all confirmed event bookings';

    public function handle(EventTicketService $service): int
    {
        $qrOnly = $this->option('qr-only');
        $ref    = $this->option('ref');

        $query = EventBooking::with('event', 'ticketTier')->where('status', 'confirmed');

        if ($ref) {
            $query->where('booking_ref', strtoupper($ref));
        }

        $bookings = $query->get();

        if ($bookings->isEmpty()) {
            $this->warn('No confirmed bookings found.');
            return Command::SUCCESS;
        }

        $this->info("Regenerating tickets for {$bookings->count()} booking(s)…");
        $bar = $this->output->createProgressBar($bookings->count());
        $bar->start();

        $ok = 0; $fail = 0;

        foreach ($bookings as $booking) {
            try {
                $service->generateQrCode($booking);
                if (!$qrOnly) {
                    $service->generatePdfTicket($booking);
                }
                $ok++;
            } catch (\Throwable $e) {
                $fail++;
                $this->newLine();
                $this->error("Failed {$booking->booking_ref}: {$e->getMessage()}");
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Done. OK: {$ok}, Failed: {$fail}.");

        return Command::SUCCESS;
    }
}
