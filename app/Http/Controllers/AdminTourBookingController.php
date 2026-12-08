<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Villa;
use Illuminate\Support\Facades\Log;

class AdminTourBookingController extends Controller
{
    /**
     * Display tour bookings management page
     */
    public function index()
    {
        // Get tour bookings with related data (using Villa model for tours)
        $tourBookings = Booking::with(['user', 'bookable'])
            ->where('bookable_type', Villa::class)
            ->latest()
            ->paginate(15);

        // Get available tour packages
        $tours = Villa::all();

        return view('admin-tour-booking', compact('tourBookings', 'tours'));
    }

    /**
     * Show booking details
     */
    public function show($id)
    {
        $booking = Booking::with(['user', 'bookable'])
            ->where('bookable_type', Villa::class)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'booking' => [
                'id' => $booking->id,
                'reference' => $booking->booking_reference ?? 'TB-' . str_pad($booking->id, 6, '0', STR_PAD_LEFT),
                'tour' => $booking->bookable ? [
                    'name' => $booking->bookable->name,
                    'location' => $booking->bookable->location,
                    'image' => asset($booking->bookable->image ?? 'build/img/tours/tours-01.jpg'),
                ] : null,
                'customer' => $booking->user ? [
                    'name' => $booking->user->name,
                    'email' => $booking->user->email,
                    'phone' => $booking->user->phone ?? 'N/A',
                ] : ['name' => 'Guest', 'email' => 'N/A', 'phone' => 'N/A'],
                'travel_date' => $booking->travel_date ?? $booking->created_at->format('Y-m-d'),
                'duration' => $booking->duration ?? '7 Days',
                'guests' => $booking->guests ?? 1,
                'total_price' => number_format($booking->total_price, 2),
                'status' => $booking->status ?? 'pending',
                'payment_method' => $booking->payment_method ?? 'N/A',
                'payment_status' => $booking->payment_status ?? 'pending',
                'special_requests' => $booking->special_requests ?? 'None',
                'created_at' => $booking->created_at->format('M d, Y H:i'),
                'updated_at' => $booking->updated_at->format('M d, Y H:i'),
            ]
        ]);
    }

    /**
     * Show edit form for booking
     */
    public function edit($id)
    {
        $booking = Booking::with(['user', 'bookable'])
            ->where('bookable_type', Villa::class)
            ->findOrFail($id);

        $tours = Villa::all();

        return response()->json([
            'success' => true,
            'booking' => [
                'id' => $booking->id,
                'tour_id' => $booking->bookable_id,
                'user_id' => $booking->user_id,
                'travel_date' => $booking->travel_date ?? $booking->created_at->format('Y-m-d'),
                'duration' => $booking->duration ?? '7',
                'guests' => $booking->guests ?? 1,
                'total_price' => $booking->total_price,
                'status' => $booking->status ?? 'pending',
                'special_requests' => $booking->special_requests ?? '',
            ],
            'tours' => $tours->map(function($tour) {
                return [
                    'id' => $tour->id,
                    'name' => $tour->name,
                    'price' => $tour->price,
                ];
            })
        ]);
    }

    /**
     * Update booking
     */
    public function update(Request $request, $id)
    {
        $booking = Booking::where('bookable_type', Villa::class)->findOrFail($id);

        $validated = $request->validate([
            'travel_date' => 'nullable|date',
            'duration' => 'nullable|string',
            'guests' => 'nullable|integer|min:1',
            'total_price' => 'nullable|numeric|min:0',
            'special_requests' => 'nullable|string',
        ]);

        $booking->update(array_filter($validated, fn($v) => $v !== null));

        Log::info('Tour booking updated', ['booking_id' => $id, 'changes' => $validated]);

        return response()->json([
            'success' => true,
            'message' => 'Booking updated successfully',
        ]);
    }

    /**
     * Confirm booking
     */
    public function confirm($id)
    {
        $booking = Booking::where('bookable_type', Villa::class)->findOrFail($id);

        if ($booking->status === 'confirmed') {
            return response()->json([
                'success' => false,
                'message' => 'Booking is already confirmed',
            ], 400);
        }

        $booking->update(['status' => 'confirmed']);

        Log::info('Tour booking confirmed', ['booking_id' => $id]);

        return response()->json([
            'success' => true,
            'message' => 'Booking confirmed successfully',
        ]);
    }

    /**
     * Cancel booking
     */
    public function cancel($id)
    {
        $booking = Booking::where('bookable_type', Villa::class)->findOrFail($id);

        if ($booking->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'Booking is already cancelled',
            ], 400);
        }

        $booking->update(['status' => 'cancelled']);

        Log::info('Tour booking cancelled', ['booking_id' => $id]);

        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully',
        ]);
    }

    /**
     * Generate invoice for booking
     */
    public function invoice($id)
    {
        $booking = Booking::with(['user', 'bookable'])
            ->where('bookable_type', Villa::class)
            ->findOrFail($id);

        return view('admin.tour-booking-invoice', compact('booking'));
    }
}
