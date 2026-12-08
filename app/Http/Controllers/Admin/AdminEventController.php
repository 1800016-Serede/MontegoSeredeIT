<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventBooking;
use App\Models\TicketTier;
use App\Services\EventTicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminEventController extends Controller
{
    public function __construct(protected EventTicketService $ticketService) {}

    // -------------------------------------------------------
    // Events CRUD
    // -------------------------------------------------------

    public function index()
    {
        $events = Event::withCount(['bookings', 'confirmedBookings'])
            ->with('ticketTiers')
            ->latest()
            ->paginate(20);

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'category'          => 'required|in:sports,travel,music,networking,corporate',
            'description'       => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'venue'             => 'required|string|max:255',
            'city'              => 'nullable|string|max:100',
            'country'           => 'nullable|string|max:100',
            'start_date'        => 'required|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
            'organiser'         => 'nullable|string|max:255',
            'organiser_email'   => 'nullable|email',
            'is_active'         => 'boolean',
            'is_featured'       => 'boolean',
            'has_awards'        => 'boolean',
            'awards_nominations_open_at'  => 'nullable|date',
            'awards_nominations_close_at' => 'nullable|date|after_or_equal:awards_nominations_open_at',
            'awards_voting_open_at'       => 'nullable|date',
            'awards_voting_close_at'      => 'nullable|date|after_or_equal:awards_voting_open_at',
            'what_to_expect'    => 'nullable|string',
            'thumbnail'         => 'nullable|image|max:4096',
            'banner'            => 'nullable|image|max:8192',
        ]);

        // Handle image uploads
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('events/thumbnails', 'public');
        }
        if ($request->hasFile('banner')) {
            $data['banner'] = $request->file('banner')->store('events/banners', 'public');
        }

        // Parse what_to_expect as JSON array
        if (!empty($data['what_to_expect'])) {
            $data['what_to_expect'] = array_filter(array_map('trim', explode("\n", $data['what_to_expect'])));
        }

        $data['created_by'] = auth()->id();
        $data['is_active']  = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['has_awards'] = $request->boolean('has_awards', false);
        $data = $this->normaliseAwardsDates($data);

        $event = Event::create($data);

        if ($event->has_awards) {
            return redirect()->route('admin.awards.index', ['event_id' => $event->id])
                ->with('success', 'Awards event created. Add the categories and nominees people will vote on.');
        }

        return redirect()->route('admin.events.tiers', $event)
            ->with('success', 'Event created. Now add ticket tiers.');
    }


    /**
     * Empty date inputs arrive as "" and must be stored as null so a category
     * can fall back to the event window.
     */
    protected function normaliseAwardsDates(array $data): array
    {
        foreach ([
            'awards_nominations_open_at',
            'awards_nominations_close_at',
            'awards_voting_open_at',
            'awards_voting_close_at',
        ] as $field) {
            if (array_key_exists($field, $data) && $data[$field] === '') {
                $data[$field] = null;
            }
        }

        return $data;
    }

    public function edit(Event $event)
    {
        $event->load('ticketTiers');
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'category'          => 'required|in:sports,travel,music,networking,corporate',
            'description'       => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'venue'             => 'required|string|max:255',
            'city'              => 'nullable|string|max:100',
            'country'           => 'nullable|string|max:100',
            'start_date'        => 'required|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
            'organiser'         => 'nullable|string|max:255',
            'organiser_email'   => 'nullable|email',
            'is_active'         => 'boolean',
            'is_featured'       => 'boolean',
            'has_awards'        => 'boolean',
            'awards_nominations_open_at'  => 'nullable|date',
            'awards_nominations_close_at' => 'nullable|date|after_or_equal:awards_nominations_open_at',
            'awards_voting_open_at'       => 'nullable|date',
            'awards_voting_close_at'      => 'nullable|date|after_or_equal:awards_voting_open_at',
            'what_to_expect'    => 'nullable|string',
            'thumbnail'         => 'nullable|image|max:4096',
            'banner'            => 'nullable|image|max:8192',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($event->thumbnail) Storage::disk('public')->delete($event->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('events/thumbnails', 'public');
        }
        if ($request->hasFile('banner')) {
            if ($event->banner) Storage::disk('public')->delete($event->banner);
            $data['banner'] = $request->file('banner')->store('events/banners', 'public');
        }

        if (!empty($data['what_to_expect'])) {
            $data['what_to_expect'] = array_filter(array_map('trim', explode("\n", $data['what_to_expect'])));
        }

        $data['is_active']   = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured', false);
        $data['has_awards']  = $request->boolean('has_awards', false);
        $data = $this->normaliseAwardsDates($data);

        $event->update($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        if ($event->confirmedBookings()->count() > 0) {
            return back()->withErrors(['general' => 'Cannot delete an event with confirmed bookings.']);
        }
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event deleted.');
    }

    // -------------------------------------------------------
    // Ticket Tiers management
    // -------------------------------------------------------

    public function tiers(Event $event)
    {
        $event->load('ticketTiers');
        return view('admin.events.tiers', compact('event'));
    }

    public function storeTier(Request $request, Event $event)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'description'   => 'nullable|string',
            'inclusions'    => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'currency'      => 'required|string|max:10',
            'capacity'      => 'required|integer|min:1',
            'max_per_order' => 'required|integer|min:1|max:20',
            'is_active'     => 'boolean',
            'sort_order'    => 'integer',
        ]);

        if (!empty($data['inclusions'])) {
            $data['inclusions'] = array_filter(array_map('trim', explode("\n", $data['inclusions'])));
        }

        $data['event_id']   = $event->id;
        $data['is_active']  = $request->boolean('is_active', true);
        $data['sort_order'] = $request->integer('sort_order', 0);

        TicketTier::create($data);

        return redirect()->route('admin.events.tiers', $event)
            ->with('success', 'Ticket tier added.');
    }

    public function updateTier(Request $request, Event $event, TicketTier $tier)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'description'   => 'nullable|string',
            'inclusions'    => 'nullable|string',
            'price'         => 'required|numeric|min:0',
            'currency'      => 'required|string|max:10',
            'capacity'      => 'required|integer|min:1',
            'max_per_order' => 'required|integer|min:1|max:20',
            'is_active'     => 'boolean',
            'sort_order'    => 'integer',
        ]);

        if (!empty($data['inclusions'])) {
            $data['inclusions'] = array_filter(array_map('trim', explode("\n", $data['inclusions'])));
        }

        $data['is_active']  = $request->boolean('is_active', true);
        $data['sort_order'] = $request->integer('sort_order', 0);

        $tier->update($data);

        return redirect()->route('admin.events.tiers', $event)
            ->with('success', 'Tier updated.');
    }

    public function destroyTier(Event $event, TicketTier $tier)
    {
        if ($tier->bookings()->where('status', 'confirmed')->count() > 0) {
            return back()->withErrors(['general' => 'Cannot delete a tier with confirmed bookings.']);
        }
        $tier->delete();
        return redirect()->route('admin.events.tiers', $event)->with('success', 'Tier deleted.');
    }

    // -------------------------------------------------------
    // Bookings management
    // -------------------------------------------------------

    public function bookings(Request $request)
    {
        $query = EventBooking::with('event', 'ticketTier', 'user')->latest();

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('booking_ref', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('first_name', 'like', "%{$q}%")
                    ->orWhere('last_name', 'like', "%{$q}%");
            });
        }

        $bookings = $query->paginate(25)->withQueryString();
        $events   = Event::orderBy('name')->get(['id', 'name']);

        return view('admin.events.bookings', compact('bookings', 'events'));
    }

    public function exportBookings(Request $request)
    {
        $query = EventBooking::with('event', 'ticketTier')->latest();

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->get();

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="event-bookings-' . now()->format('Ymd-His') . '.csv"',
        ];

        $callback = function () use ($bookings) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Booking Ref', 'Event', 'Tier', 'First Name', 'Last Name',
                'Email', 'Phone', 'Qty', 'Unit Price', 'Total', 'Currency',
                'Payment Method', 'Payment Ref', 'Status', 'Booked At',
            ]);
            foreach ($bookings as $b) {
                fputcsv($handle, [
                    $b->booking_ref,
                    $b->event->name ?? '',
                    $b->ticketTier->name ?? '',
                    $b->first_name,
                    $b->last_name,
                    $b->email,
                    $b->phone,
                    $b->quantity,
                    $b->unit_price,
                    $b->total_amount,
                    $b->currency,
                    $b->payment_method,
                    $b->payment_reference,
                    $b->status,
                    $b->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function refundBooking(Request $request, EventBooking $booking)
    {
        $booking->update(['refund_requested' => true, 'refunded_at' => now()]);
        $this->ticketService->cancelBooking($booking, 'Admin refund');
        return back()->with('success', 'Booking marked as refunded and capacity released.');
    }

    public function confirmBooking(Request $request, EventBooking $booking)
    {
        if ($booking->status === 'confirmed') {
            return back()->with('success', 'Booking is already confirmed.');
        }

        $ref = $request->input('payment_reference', 'MANUAL-' . strtoupper(substr(md5($booking->booking_ref), 0, 8)));

        $this->ticketService->confirmBooking($booking, $ref);

        // Send confirmation email
        try {
            $booking->load('event', 'ticketTier');
            \Illuminate\Support\Facades\Mail::to($booking->email)
                ->send(new \App\Mail\EventTicketConfirmation($booking));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send confirmation email after manual confirm', [
                'booking' => $booking->booking_ref,
                'error'   => $e->getMessage(),
            ]);
        }

        return back()->with('success', 'Booking ' . $booking->booking_ref . ' confirmed and email sent.');
    }

    // -------------------------------------------------------
    // View ticket (inline preview with QR)
    // -------------------------------------------------------

    public function viewTicket(EventBooking $booking)
    {
        if ($booking->status !== 'confirmed') {
            return back()->withErrors(['general' => 'Ticket is only available for confirmed bookings.']);
        }

        $booking->load('event', 'ticketTier');

        // Always regenerate QR so it encodes the latest URL format
        $this->ticketService->generateQrCode($booking);
        $this->ticketService->generatePdfTicket($booking);

        $booking->refresh();

        $qrSvg = null;
        if ($booking->qr_code_path && Storage::disk('public')->exists($booking->qr_code_path)) {
            $qrSvg = Storage::disk('public')->get($booking->qr_code_path);
        }

        return view('admin.events.ticket-preview', compact('booking', 'qrSvg'));
    }

    // -------------------------------------------------------
    // Download ticket PDF
    // -------------------------------------------------------

    public function downloadTicket(EventBooking $booking)
    {
        if ($booking->status !== 'confirmed') {
            abort(403, 'Ticket only available for confirmed bookings.');
        }

        $booking->load('event', 'ticketTier');

        if (!$booking->pdf_ticket_path || !Storage::disk('local')->exists($booking->pdf_ticket_path)) {
            $this->ticketService->generatePdfTicket($booking);
            $booking->refresh();
        }

        return Storage::disk('local')->download(
            $booking->pdf_ticket_path,
            'ticket-' . $booking->booking_ref . '.pdf'
        );
    }

    // -------------------------------------------------------
    // Resend ticket email
    // -------------------------------------------------------

    public function resendTicket(EventBooking $booking)
    {
        if ($booking->status !== 'confirmed') {
            return back()->withErrors(['general' => 'Can only resend tickets for confirmed bookings.']);
        }

        $booking->load('event', 'ticketTier');

        // Regenerate assets if missing
        if (!$booking->qr_code_path || !Storage::disk('public')->exists($booking->qr_code_path)) {
            $this->ticketService->generateQrCode($booking);
        }
        if (!$booking->pdf_ticket_path || !Storage::disk('local')->exists($booking->pdf_ticket_path)) {
            $this->ticketService->generatePdfTicket($booking);
        }

        try {
            \Illuminate\Support\Facades\Mail::to($booking->email)
                ->send(new \App\Mail\EventTicketConfirmation($booking));

            \Illuminate\Support\Facades\Log::info('Admin resent ticket email', [
                'booking_ref' => $booking->booking_ref,
                'email'       => $booking->email,
                'admin'       => auth()->id(),
            ]);

            return back()->with('success', "Ticket resent to {$booking->email} for booking {$booking->booking_ref}.");
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to resend ticket email', [
                'booking' => $booking->booking_ref,
                'error'   => $e->getMessage(),
            ]);
            return back()->withErrors(['general' => 'Failed to send email: ' . $e->getMessage()]);
        }
    }

    // -------------------------------------------------------
    // Revenue dashboard
    // -------------------------------------------------------

    public function revenue()
    {
        $byEvent = EventBooking::confirmed()
            ->select('event_id', DB::raw('SUM(total_amount) as revenue'), DB::raw('SUM(quantity) as tickets'))
            ->groupBy('event_id')
            ->with('event')
            ->get();

        $byTier = EventBooking::confirmed()
            ->select('ticket_tier_id', DB::raw('SUM(total_amount) as revenue'), DB::raw('SUM(quantity) as tickets'))
            ->groupBy('ticket_tier_id')
            ->with('ticketTier.event')
            ->get();

        $totalRevenue = EventBooking::confirmed()->sum('total_amount');
        $totalTickets = EventBooking::confirmed()->sum('quantity');

        return view('admin.events.revenue', compact('byEvent', 'byTier', 'totalRevenue', 'totalTickets'));
    }

    // -------------------------------------------------------
    // Gate check-in
    // -------------------------------------------------------

    public function checkin()
    {
        $events = \App\Models\Event::orderBy('start_date', 'desc')->get(['id', 'name', 'slug', 'start_date']);
        return view('admin.events.checkin', compact('events'));
    }

    public function processCheckin(Request $request)
    {
        $request->validate([
            'booking_ref' => 'required|string|max:30|regex:/^[A-Z0-9\-]+$/',
        ]);

        $result = $this->ticketService->checkIn(
            strtoupper(trim($request->booking_ref)),
            auth()->id(),
            $request->ip()
        );

        // Return 409 for already-used so the frontend can style it distinctly
        $httpStatus = match ($result['status'] ?? null) {
            'already_used' => 409,
            'not_found'    => 404,
            'not_confirmed'=> 422,
            'error'        => 500,
            default        => 200,
        };

        return response()->json($result, $httpStatus);
    }

    // -------------------------------------------------------
    // Gate link management (signed URLs for external assistants)
    // -------------------------------------------------------

    /**
     * Generate a signed, expiring gate link for a specific event.
     * The link can be shared with a gate assistant — no login required.
     */
    public function generateGateLink(Request $request, \App\Models\Event $event)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:60',
            'expires_at' => 'required|date|after:now',
        ]);

        $token = \Illuminate\Support\Str::random(40);

        $expiresAt = \Carbon\Carbon::parse($data['expires_at'])->endOfDay();

        // Store the link record first so the revocation middleware can find it
        $gateLink = \App\Models\GateLink::create([
            'event_id'   => $event->id,
            'name'       => $data['name'],
            'token'      => $token,
            'is_revoked' => false,
            'expires_at' => $expiresAt,
            'created_by' => auth()->id(),
        ]);

        // Build a signed URL — Laravel embeds the expiry + HMAC in the URL itself
        $url = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'gate.checkin',
            $expiresAt,
            [
                'event' => $event->slug,
                'token' => $token,
                'name'  => \Illuminate\Support\Str::slug($data['name']),
            ]
        );

        return response()->json([
            'success'    => true,
            'url'        => $url,
            'gate_link'  => [
                'id'         => $gateLink->id,
                'name'       => $gateLink->name,
                'expires_at' => $expiresAt->format('d M Y · g:i A'),
                'token'      => $token,
            ],
        ]);
    }

    /**
     * Return all gate links for a given event (for the admin UI).
     */
    public function gateLinks(\App\Models\Event $event)
    {
        $links = \App\Models\GateLink::where('event_id', $event->id)
            ->with('creator')
            ->latest()
            ->get()
            ->map(fn ($l) => [
                'id'         => $l->id,
                'name'       => $l->name,
                'is_revoked' => $l->is_revoked,
                'is_expired' => $l->isExpired(),
                'is_active'  => $l->isActive(),
                'expires_at' => $l->expires_at->format('d M Y · g:i A'),
                'created_by' => $l->creator?->name ?? '—',
                'created_at' => $l->created_at->format('d M Y'),
                'token'      => $l->token,
            ]);

        return response()->json(['links' => $links]);
    }

    /**
     * Revoke a gate link immediately — the next request using that URL will be rejected.
     */
    public function revokeGateLink(\App\Models\GateLink $gateLink)
    {
        $gateLink->update(['is_revoked' => true]);

        \Illuminate\Support\Facades\Log::info('Gate link revoked', [
            'gate_link_id' => $gateLink->id,
            'event_id'     => $gateLink->event_id,
            'name'         => $gateLink->name,
            'revoked_by'   => auth()->id(),
        ]);

        return response()->json(['success' => true]);
    }
}
