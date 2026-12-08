<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\EventTicketService;
use Illuminate\Http\Request;

class GateCheckInController extends Controller
{
    public function __construct(protected EventTicketService $ticketService) {}

    /**
     * Show the public gate check-in page.
     *
     * The 'signed' + 'gate.notrevoked' middleware stack has already validated
     * the URL by the time we get here, so we can trust the request is legit.
     */
    public function show(Event $event, Request $request)
    {
        $gateLink = $request->attributes->get('gate_link');

        $assistantName = $gateLink
            ? $gateLink->name
            : ucwords(str_replace('-', ' ', $request->query('assistant', 'Gate Staff')));

        $checkedInCount = $event->confirmedBookings()->where('ticket_used', true)->count();
        $totalCount     = $event->confirmedBookings()->count();

        return view('gate.checkin', compact('event', 'assistantName', 'checkedInCount', 'totalCount', 'gateLink'));
    }

    /**
     * Process a scan from the public gate page.
     *
     * Uses the same atomic lockForUpdate() logic as the admin check-in,
     * but scoped to this specific event so a ticket for Event A cannot
     * be accepted at Event B's gate.
     */
    public function scan(Event $event, Request $request)
    {
        $request->validate([
            'booking_ref' => 'required|string|max:30|regex:/^[A-Z0-9\-]+$/',
        ]);

        $gateLink = $request->attributes->get('gate_link');

        // Use a sentinel operator ID of 0 for gate assistants (no user account).
        // The gate_link token is stored in the audit log so we know who scanned.
        $result = $this->ticketService->checkInForEvent(
            eventId:     $event->id,
            bookingRef:  strtoupper(trim($request->booking_ref)),
            operatorId:  null,
            ip:          $request->ip(),
            gateToken:   $gateLink?->token,
            assistantName: $gateLink?->name,
        );

        $httpStatus = match ($result['status'] ?? null) {
            'already_used'  => 409,
            'not_found'     => 404,
            'wrong_event'   => 422,
            'not_confirmed' => 422,
            'error'         => 500,
            default         => 200,
        };

        return response()->json($result, $httpStatus);
    }
}
