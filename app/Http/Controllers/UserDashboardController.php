<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Booking statistics
        $totalBookings = $user->bookings()->count();
        $completedBookings = $user->bookings()->where('status', 'completed')->count();
        $pendingBookings = $user->bookings()->where('status', 'pending')->count();
        $cancelledBookings = $user->bookings()->where('status', 'cancelled')->count();
        $upcomingBookings = $user->bookings()
            ->where('status', 'confirmed')
            ->where(function($q) {
                $q->where('check_in', '>=', now())
                  ->orWhere('departure_date', '>=', now());
            })
            ->count();

        // Recent bookings (last 5)
        $recentBookings = $user->bookings()
            ->with('bookable')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Upcoming trips (next 3)
        $upcomingTrips = $user->bookings()
            ->with('bookable')
            ->where('status', 'confirmed')
            ->where(function($q) {
                $q->where('check_in', '>=', now())
                  ->orWhere('departure_date', '>=', now());
            })
            ->orderBy('check_in', 'asc')
            ->orderBy('departure_date', 'asc')
            ->take(3)
            ->get();

        // Messages count
        $unreadMessages = 0;
        if (method_exists($user, 'receivedMessages')) {
            $unreadMessages = $user->receivedMessages()->where('is_read', false)->count();
        }

        // Notifications count
        $unreadNotifications = 0;
        if (method_exists($user, 'unreadNotifications')) {
            $unreadNotifications = $user->unreadNotifications()->count();
        }

        // Wishlist count
        $wishlistCount = 0;
        if (method_exists($user, 'wishlist')) {
            $wishlistCount = $user->wishlist()->count();
        }

        // Reviews count
        $reviewsCount = 0;
        if (method_exists($user, 'reviews')) {
            $reviewsCount = $user->reviews()->count();
        }

        // Total spent (from completed bookings)
        $totalSpent = $user->bookings()
            ->where('status', 'completed')
            ->sum('total_price');

        // Wallet balance (placeholder - can be expanded)
        $walletBalance = 0;

        // Recent activity combining bookings, reviews, etc.
        $recentActivity = collect();

        // Add recent bookings to activity
        foreach ($recentBookings as $booking) {
            $bookableType = class_basename($booking->bookable_type ?? 'Unknown');
            $recentActivity->push([
                'type' => 'booking',
                'icon' => $this->getBookingIcon($bookableType),
                'title' => "Booked a {$bookableType}",
                'description' => $booking->bookable?->name ?? 'Booking',
                'status' => $booking->status,
                'date' => $booking->created_at,
            ]);
        }

        // Sort activity by date
        $recentActivity = $recentActivity->sortByDesc('date')->take(10);

        return view('dashboard', compact(
            'user',
            'totalBookings',
            'completedBookings',
            'pendingBookings',
            'cancelledBookings',
            'upcomingBookings',
            'recentBookings',
            'upcomingTrips',
            'unreadMessages',
            'unreadNotifications',
            'wishlistCount',
            'reviewsCount',
            'totalSpent',
            'walletBalance',
            'recentActivity'
        ));
    }

    private function getBookingIcon($type)
    {
        return match (strtolower($type)) {
            'flight' => 'isax-airplane',
            'hotel' => 'isax-building-4',
            'car' => 'isax-car',
            'tour' => 'isax-map-1',
            'cruise' => 'isax-ship',
            'bus' => 'isax-bus',
            'villa' => 'isax-house',
            default => 'isax-calendar-tick',
        };
    }
}
