<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Agent;
use App\Models\Booking;
use App\Models\EventBooking;
use App\Models\ExpertApplication;
use App\Models\Hotel;
use App\Models\Flight;
use App\Models\Tour;
use App\Models\Villa;
use App\Models\Car;
use App\Models\Cruise;
use App\Models\Event;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Statuses that represent a completed/paid booking (revenue was received).
     */
    private const PAID_STATUSES = ['confirmed', 'completed', 'partially_confirmed'];

    public function index()
    {
        // ── Service counts ────────────────────────────────────────────────────
        $totalHotels  = Hotel::count();
        $totalFlights = Flight::count();
        $totalTours   = Tour::count() + Villa::count(); // tours stored as both Tour and Villa
        $totalCars    = Car::count();
        $totalCruises = Cruise::count();
        $totalEvents  = Event::count();

        // ── Earnings by service type — PAID bookings only ─────────────────────
        $earningsByType = Booking::select('bookable_type', DB::raw('SUM(total_price) as earnings'))
            ->whereIn('status', self::PAID_STATUSES)
            ->groupBy('bookable_type')
            ->get()
            ->mapWithKeys(fn ($row) => [class_basename($row->bookable_type) => (float) $row->earnings]);

        $hotelEarnings  = $earningsByType['Hotel']  ?? 0;
        $flightEarnings = $earningsByType['Flight'] ?? 0;
        // Tours may be stored as 'Tour' or 'Villa' in bookable_type
        $tourEarnings   = ($earningsByType['Tour']  ?? 0) + ($earningsByType['Villa'] ?? 0);
        $carEarnings    = $earningsByType['Car']    ?? 0;
        $cruiseEarnings = $earningsByType['Cruise'] ?? 0;

        // Events use a separate table — confirmed = paid
        $eventEarnings = (float) EventBooking::where('status', 'confirmed')->sum('total_amount');

        // ── Totals ────────────────────────────────────────────────────────────
        $totalBookings = Booking::whereIn('status', self::PAID_STATUSES)->count()
                       + EventBooking::where('status', 'confirmed')->count();

        $totalUsers  = User::count();
        $totalAgents = Agent::count();

        $totalEarnings = Booking::whereIn('status', self::PAID_STATUSES)->sum('total_price')
                       + $eventEarnings;

        // ── Month-over-month booking growth ───────────────────────────────────
        $currentMonthBookings = Booking::whereIn('status', self::PAID_STATUSES)
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->count()
            + EventBooking::where('status', 'confirmed')
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->count();

        $lastMonthBookings = Booking::whereIn('status', self::PAID_STATUSES)
            ->whereMonth('created_at', date('m', strtotime('-1 month')))
            ->whereYear('created_at', date('Y', strtotime('-1 month')))
            ->count()
            + EventBooking::where('status', 'confirmed')
                ->whereMonth('created_at', date('m', strtotime('-1 month')))
                ->whereYear('created_at', date('Y', strtotime('-1 month')))
                ->count();

        $bookingGrowth = $lastMonthBookings > 0
            ? round((($currentMonthBookings - $lastMonthBookings) / $lastMonthBookings) * 100, 1)
            : 0;

        // ── Month-over-month earnings growth ──────────────────────────────────
        $currentMonthEarnings =
            (float) Booking::whereIn('status', self::PAID_STATUSES)
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->sum('total_price')
            + (float) EventBooking::where('status', 'confirmed')
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->sum('total_amount');

        $lastMonthEarnings =
            (float) Booking::whereIn('status', self::PAID_STATUSES)
                ->whereMonth('created_at', date('m', strtotime('-1 month')))
                ->whereYear('created_at', date('Y', strtotime('-1 month')))
                ->sum('total_price')
            + (float) EventBooking::where('status', 'confirmed')
                ->whereMonth('created_at', date('m', strtotime('-1 month')))
                ->whereYear('created_at', date('Y', strtotime('-1 month')))
                ->sum('total_amount');

        $earningsGrowth = $lastMonthEarnings > 0
            ? round((($currentMonthEarnings - $lastMonthEarnings) / $lastMonthEarnings) * 100, 1)
            : 0;

        // ── Bookings by type (paid only) for donut chart ──────────────────────
        $bookingsByType = Booking::select('bookable_type', DB::raw('count(*) as count'))
            ->whereIn('status', self::PAID_STATUSES)
            ->groupBy('bookable_type')
            ->get()
            ->map(fn ($item) => [
                'type'  => class_basename($item->bookable_type) === 'Villa' ? 'Tour' : class_basename($item->bookable_type),
                'count' => (int) $item->count,
            ])
            // Merge Villa + Tour rows if both exist
            ->groupBy('type')
            ->map(fn ($group) => ['type' => $group->first()['type'], 'count' => $group->sum('count')])
            ->values();

        $eventBookingCount = EventBooking::where('status', 'confirmed')->count();
        if ($eventBookingCount > 0) {
            $bookingsByType->push(['type' => 'Event', 'count' => $eventBookingCount]);
        }

        // ── Recent bookings — merge Booking + EventBooking, newest 8 overall ────
        $recentRegular = Booking::with(['user', 'bookable'])
            ->latest()->take(8)->get()
            ->map(fn ($b) => [
                'id'         => $b->id,
                'ref'        => '#' . strtoupper(substr(class_basename($b->bookable_type), 0, 1)) . '-' . $b->id,
                'service'    => $b->bookable?->name ?? class_basename($b->bookable_type) . ' Booking',
                'location'   => $b->bookable?->location ?? '',
                'image'      => $b->bookable?->image ?? null,
                'customer'   => $b->user?->name ?? 'Guest',
                'email'      => $b->user?->email ?? '',
                'type'       => class_basename($b->bookable_type) === 'Villa' ? 'Tour' : class_basename($b->bookable_type),
                'amount'     => (float) $b->total_price,
                'currency'   => 'KSh',
                'booked_at'  => $b->created_at,
                'status'     => $b->status ?? 'pending',
                'is_event'   => false,
            ]);

        $recentEvents = EventBooking::with(['event', 'user'])
            ->latest()->take(8)->get()
            ->map(fn ($eb) => [
                'id'         => $eb->id,
                'ref'        => '#E-' . $eb->id,
                'service'    => $eb->event?->name ?? 'Event',
                'location'   => $eb->event?->venue ?? ($eb->event?->city ?? ''),
                'image'      => $eb->event?->thumbnail ?? null,
                'customer'   => trim(($eb->first_name ?? '') . ' ' . ($eb->last_name ?? '')) ?: ($eb->user?->name ?? 'Guest'),
                'email'      => $eb->email ?? $eb->user?->email ?? '',
                'type'       => 'Event',
                'amount'     => (float) $eb->total_amount,
                'currency'   => strtoupper($eb->currency ?? 'KSh'),
                'booked_at'  => $eb->created_at,
                'status'     => $eb->status ?? 'pending',
                'is_event'   => true,
            ]);

        $recentBookings = $recentRegular->concat($recentEvents)
            ->sortByDesc('booked_at')
            ->take(8)
            ->values();

        // ── Yearly earnings (paid only) ───────────────────────────────────────
        $yearlyBookingEarnings = Booking::whereIn('status', self::PAID_STATUSES)
            ->select(DB::raw('YEAR(created_at) as year'), DB::raw('SUM(total_price) as total'))
            ->whereYear('created_at', '>=', date('Y') - 2)
            ->groupBy('year')
            ->pluck('total', 'year');

        $yearlyEventEarnings = EventBooking::where('status', 'confirmed')
            ->select(DB::raw('YEAR(created_at) as year'), DB::raw('SUM(total_amount) as total'))
            ->whereYear('created_at', '>=', date('Y') - 2)
            ->groupBy('year')
            ->pluck('total', 'year');

        $yearlyEarnings = collect(range((int) date('Y') - 2, (int) date('Y')))->map(fn ($y) => [
            'year'  => $y,
            'total' => (float) ($yearlyBookingEarnings[$y] ?? 0) + (float) ($yearlyEventEarnings[$y] ?? 0),
        ]);

        // ── Monthly earnings for current year (paid only) ─────────────────────
        $monthlyEarnings = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyEarnings[$month] =
                (float) Booking::whereIn('status', self::PAID_STATUSES)
                    ->whereMonth('created_at', $month)
                    ->whereYear('created_at', date('Y'))
                    ->sum('total_price')
                + (float) EventBooking::where('status', 'confirmed')
                    ->whereMonth('created_at', $month)
                    ->whereYear('created_at', date('Y'))
                    ->sum('total_amount');
        }

        // ── Recently added services ───────────────────────────────────────────
        $recentHotels = Hotel::with('bookings')->latest()->take(2)->get()
            ->map(fn ($h) => [
                'id'            => $h->id,
                'name'          => $h->name ?? 'Hotel',
                'type'          => 'Hotels',
                'image'         => $h->image ?? 'build/img/hotels/hotel-01.jpg',
                'location'      => $h->location ?? 'Location',
                'booking_count' => $h->bookings->count(),
                'last_booked'   => $h->bookings->max('created_at')?->diffForHumans() ?? 'Never',
            ]);

        $recentTours = Villa::with('bookings')->latest()->take(2)->get()
            ->map(fn ($t) => [
                'id'            => $t->id,
                'name'          => $t->name ?? 'Tour Package',
                'type'          => 'Tour',
                'image'         => $t->image ?? 'build/img/tours/tours-28.jpg',
                'location'      => $t->location ?? 'Location',
                'booking_count' => $t->bookings->count(),
                'last_booked'   => $t->bookings->max('created_at')?->diffForHumans() ?? 'Never',
            ]);

        $recentCars = Car::with('bookings')->latest()->take(2)->get()
            ->map(fn ($c) => [
                'id'            => $c->id,
                'name'          => $c->name ?? 'Car Rental',
                'type'          => 'Cars',
                'image'         => $c->image ?? 'build/img/cars/car-01.jpg',
                'location'      => $c->location ?? 'Location',
                'booking_count' => $c->bookings->count(),
                'last_booked'   => $c->bookings->max('created_at')?->diffForHumans() ?? 'Never',
            ]);

        $recentlyAdded = $recentHotels->concat($recentTours)->concat($recentCars)->take(6);

        // ── Latest invoices ───────────────────────────────────────────────────
        try {
            $latestInvoices = \App\Models\Invoice::with(['booking.bookable', 'user'])
                ->latest()->take(5)->get()
                ->map(function ($invoice) {
                    $serviceName = 'Service';
                    if ($invoice->booking && $invoice->booking->bookable) {
                        $serviceName = $invoice->booking->bookable->name
                            ?? class_basename($invoice->booking->bookable_type) . ' Service';
                    }
                    return [
                        'id'             => $invoice->id,
                        'invoice_number' => $invoice->invoice_number,
                        'amount'         => $invoice->amount,
                        'date'           => $invoice->invoice_date->format('d M Y'),
                        'service'        => $serviceName,
                        'status'         => $invoice->status,
                        'booking'        => $invoice->booking,
                        'user'           => $invoice->user,
                    ];
                });
        } catch (\Exception $e) {
            $latestInvoices = collect();
        }

        // ── Pending expert applications ───────────────────────────────────────
        $pendingExpertApplications = ExpertApplication::pending()->latest()->take(5)->get();

        // ── Filter years for dropdowns ────────────────────────────────────────
        $currentYear = (int) date('Y');
        $filterYears = [$currentYear, $currentYear + 1, $currentYear + 2];

        return view('admin-dashboard', compact(
            'totalBookings', 'totalUsers', 'totalEarnings', 'totalAgents',
            'totalHotels', 'totalFlights', 'totalTours', 'totalCars', 'totalCruises', 'totalEvents',
            'hotelEarnings', 'flightEarnings', 'tourEarnings', 'carEarnings', 'cruiseEarnings', 'eventEarnings',
            'bookingGrowth', 'earningsGrowth',
            'bookingsByType', 'recentBookings',
            'yearlyEarnings', 'monthlyEarnings',
            'recentlyAdded', 'latestInvoices', 'pendingExpertApplications',
            'filterYears'
        ));
    }
}
