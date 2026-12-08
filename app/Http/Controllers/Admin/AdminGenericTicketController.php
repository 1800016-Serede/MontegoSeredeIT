<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GenericTicket;
use App\Models\TicketTier;
use App\Services\GenericTicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminGenericTicketController extends Controller
{
    public function __construct(protected GenericTicketService $ticketService) {}

    // -------------------------------------------------------
    // List generic tickets for an event
    // -------------------------------------------------------

    /**
     * Show all generic tickets for an event.
     * GET /admin/events/{event}/generic-tickets
     */
    public function index(Event $event)
    {
        $tickets = $event->genericTickets()
            ->with('tier')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.generic-tickets.index', compact('event', 'tickets'));
    }

    // -------------------------------------------------------
    // Create new generic ticket
    // -------------------------------------------------------

    /**
     * Show form to create a new generic ticket.
     * GET /admin/events/{event}/generic-tickets/create
     */
    public function create(Event $event)
    {
        $event->load('ticketTiers');
        $tiers = $event->ticketTiers;

        return view('admin.generic-tickets.create', compact('event', 'tiers'));
    }

    /**
     * Store a new generic ticket.
     * POST /admin/events/{event}/generic-tickets
     */
    public function store(Event $event, Request $request)
    {
        $data = $request->validate([
            'label'    => 'required|string|max:255',
            'tier_id'  => 'required|exists:ticket_tiers,id',
            'max_uses' => 'required|integer|min:1|max:100000',
            'notes'    => 'nullable|string|max:1000',
        ]);

        // Verify tier belongs to this event
        $tier = TicketTier::findOrFail($data['tier_id']);
        if ($tier->event_id !== $event->id) {
            abort(403, 'This tier does not belong to this event.');
        }

        // Create the ticket
        $ticket = $this->ticketService->createGenericTicket([
            'event_id'  => $event->id,
            'tier_id'   => $tier->id,
            'label'     => $data['label'],
            'max_uses'  => $data['max_uses'],
            'notes'     => $data['notes'] ?? null,
        ]);

        // Generate PDF for immediate download
        $pdfPath = $this->ticketService->generatePdfTicket($ticket);

        return redirect()
            ->route('admin.events.generic-tickets.show', [$event, $ticket])
            ->with('success', "Generic ticket {$ticket->ticket_code} generated successfully")
            ->with('pdf_download_path', $pdfPath);
    }

    // -------------------------------------------------------
    // Show a single ticket
    // -------------------------------------------------------

    /**
     * Show details of a single generic ticket.
     * GET /admin/events/{event}/generic-tickets/{ticket}
     */
    public function show(Event $event, GenericTicket $ticket)
    {
        // Verify ticket belongs to this event
        if ($ticket->event_id !== $event->id) {
            abort(404);
        }

        $ticket->load('tier', 'scans');
        $scanHistory = $this->ticketService->getScanHistory($ticket);

        return view('admin.generic-tickets.show', compact('event', 'ticket', 'scanHistory'));
    }

    // -------------------------------------------------------
    // Update max_uses
    // -------------------------------------------------------

    /**
     * Show form to update ticket max_uses.
     * GET /admin/events/{event}/generic-tickets/{ticket}/edit
     */
    public function edit(Event $event, GenericTicket $ticket)
    {
        if ($ticket->event_id !== $event->id) {
            abort(404);
        }

        $ticket->load('tier');

        return view('admin.generic-tickets.edit', compact('event', 'ticket'));
    }

    /**
     * Update ticket max_uses.
     * PUT /admin/events/{event}/generic-tickets/{ticket}
     */
    public function update(Event $event, GenericTicket $ticket, Request $request)
    {
        if ($ticket->event_id !== $event->id) {
            abort(404);
        }

        $data = $request->validate([
            'max_uses' => 'required|integer|min:1|max:100000',
        ]);

        try {
            $this->ticketService->increaseMaxUses($ticket, (int) $data['max_uses']);

            return redirect()
                ->route('admin.events.generic-tickets.show', [$event, $ticket])
                ->with('success', 'Ticket max_uses updated successfully');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // -------------------------------------------------------
    // Deactivate ticket
    // -------------------------------------------------------

    /**
     * Deactivate a ticket (stop accepting scans).
     * POST /admin/events/{event}/generic-tickets/{ticket}/deactivate
     */
    public function deactivate(Event $event, GenericTicket $ticket)
    {
        if ($ticket->event_id !== $event->id) {
            abort(404);
        }

        $this->ticketService->deactivateTicket($ticket);

        return back()->with('success', "Ticket {$ticket->ticket_code} deactivated");
    }

    // -------------------------------------------------------
    // Delete ticket
    // -------------------------------------------------------

    /**
     * Delete a generic ticket.
     * DELETE /admin/events/{event}/generic-tickets/{ticket}
     */
    public function destroy(Event $event, GenericTicket $ticket)
    {
        if ($ticket->event_id !== $event->id) {
            abort(404);
        }

        $code = $ticket->ticket_code;
        $this->ticketService->deleteTicket($ticket);

        return redirect()
            ->route('admin.events.generic-tickets.index', $event)
            ->with('success', "Ticket {$code} deleted successfully");
    }

    // -------------------------------------------------------
    // PDF Download / Print
    // -------------------------------------------------------

    /**
     * Download single ticket PDF.
     * GET /admin/events/{event}/generic-tickets/{ticket}/pdf
     */
    public function downloadPdf(Event $event, GenericTicket $ticket)
    {
        if ($ticket->event_id !== $event->id) {
            abort(404);
        }

        $filename = $ticket->ticket_code . '.pdf';
        $filepath = 'generic-tickets/pdf/' . $event->id . '/' . $filename;

        if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($filepath)) {
            $this->ticketService->generatePdfTicket($ticket);
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->download($filepath, $filename);
    }

    /**
     * Download multi-ticket PDF.
     * GET /admin/events/{event}/generic-tickets/{ticket}/pdf-multi
     * Query params: per_page=2|4
     */
    public function downloadMultiPdf(Event $event, GenericTicket $ticket, Request $request)
    {
        if ($ticket->event_id !== $event->id) {
            abort(404);
        }

        $perPage = (int) $request->query('per_page', 2);
        if (!in_array($perPage, [2, 4])) {
            $perPage = 2;
        }

        $pdf = $this->ticketService->generateMultiTicketPdf($ticket, $perPage);
        $filename = $ticket->ticket_code . "_x{$perPage}.pdf";

        return $pdf->download($filename);
    }

    // -------------------------------------------------------
    // Batch operations
    // -------------------------------------------------------

    /**
     * Bulk deactivate tickets by status.
     * POST /admin/events/{event}/generic-tickets/bulk-deactivate
     */
    public function bulkDeactivate(Event $event, Request $request)
    {
        $data = $request->validate([
            'status' => 'required|in:exhausted,inactive',
        ]);

        $query = $event->genericTickets();

        if ($data['status'] === 'exhausted') {
            // Deactivate all exhausted tickets
            $query->where(DB::raw('used_count >= max_uses'))
                ->update(['is_active' => false]);
        }

        return back()->with('success', 'Bulk operation completed');
    }

    /**
     * Export generic tickets data (CSV).
     * GET /admin/events/{event}/generic-tickets/export
     */
    public function export(Event $event)
    {
        $tickets = $event->genericTickets()->with('tier')->get();

        $filename = "generic-tickets-{$event->slug}-" . date('Ymd-His') . '.csv';

        $handle = fopen('php://output', 'w');
        header('Content-Type: text/csv');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");

        fputcsv($handle, [
            'Ticket Code',
            'Label',
            'Tier',
            'Max Uses',
            'Used',
            'Remaining',
            'Status',
            'Created At',
        ]);

        foreach ($tickets as $ticket) {
            fputcsv($handle, [
                $ticket->ticket_code,
                $ticket->label,
                $ticket->tier->name,
                $ticket->max_uses,
                $ticket->used_count,
                $ticket->remaining,
                $ticket->is_active ? 'Active' : 'Inactive',
                $ticket->created_at->format('Y-m-d H:i:s'),
            ]);
        }

        fclose($handle);
        exit;
    }
}
