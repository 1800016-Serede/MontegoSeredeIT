<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Agent;
use App\Models\Booking;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{

    /**
     * Get the current authenticated agent
     */
    protected function getCurrentAgent()
    {
        return Agent::where('user_id', Auth::id())->first();
    }

    /**
     * Show agent dashboard
     */
    public function dashboard()
    {
        $agent = $this->getCurrentAgent();

        // Get dashboard statistics
        $recentBookings = Booking::where('agent_id', $agent ? $agent->id : null)
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        $totalBookings = Booking::where('agent_id', $agent ? $agent->id : null)->count();
        $totalEarnings = Booking::where('agent_id', $agent ? $agent->id : null)
            ->sum('total_price');

        $monthlyBookings = Booking::where('agent_id', $agent ? $agent->id : null)
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->count();

        // Get bookings statistics by service type
        $bookingsStats = [
            'hotels' => Booking::where('agent_id', $agent ? $agent->id : null)
                ->where('bookable_type', 'App\\Models\\Hotel')
                ->count(),
            'flights' => Booking::where('agent_id', $agent ? $agent->id : null)
                ->where('bookable_type', 'App\\Models\\Flight')
                ->count(),
            'cars' => Booking::where('agent_id', $agent ? $agent->id : null)
                ->where('bookable_type', 'App\\Models\\Car')
                ->count(),
            'cruises' => Booking::where('agent_id', $agent ? $agent->id : null)
                ->where('bookable_type', 'App\\Models\\Cruise')
                ->count(),
            'tours' => Booking::where('agent_id', $agent ? $agent->id : null)
                ->where('bookable_type', 'App\\Models\\Tour')
                ->count(),
            'buses' => Booking::where('agent_id', $agent ? $agent->id : null)
                ->where('bookable_type', 'App\\Models\\Bus')
                ->count(),
        ];

        // Get earnings statistics
        $currentYear = date('Y');
        $totalEarningsThisYear = Booking::where('agent_id', $agent ? $agent->id : null)
            ->whereYear('created_at', $currentYear)
            ->sum('total_price');

        $lastYearEarnings = Booking::where('agent_id', $agent ? $agent->id : null)
            ->whereYear('created_at', $currentYear - 1)
            ->sum('total_price');

        $earningsGrowth = $lastYearEarnings > 0 ? (($totalEarningsThisYear - $lastYearEarnings) / $lastYearEarnings) * 100 : 0;

        // Get monthly earnings data for the current year
        $monthlyEarnings = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyEarnings[$month] = Booking::where('agent_id', $agent ? $agent->id : null)
                ->whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $month)
                ->sum('total_price');
        }

        // Get recent invoices (using recent bookings as invoice data)
        $recentInvoices = Booking::where('agent_id', $agent ? $agent->id : null)
            ->latest()
            ->take(4)
            ->get()
            ->map(function ($booking) {
                // Format booking as invoice-like data
                $serviceType = str_replace('App\\Models\\', '', $booking->bookable_type);
                $serviceName = match($serviceType) {
                    'Flight' => 'Flight Booking',
                    'Hotel' => 'Hotel Reservation',
                    'Car' => 'Car Rental',
                    'Tour' => 'Tour Package',
                    'Cruise' => 'Cruise Booking',
                    'Bus' => 'Bus Ticket',
                    default => ucfirst($serviceType) . ' Service'
                };

                return [
                    'id' => 'INV' . str_pad($booking->id, 5, '0', STR_PAD_LEFT),
                    'date' => $booking->created_at->format('d M Y'),
                    'service' => $serviceName,
                    'amount' => $booking->total_price ?? 0,
                    'status' => $booking->status ?? 'Paid'
                ];
            });

        return view('agent-dashboard', compact(
            'agent',
            'recentBookings',
            'totalBookings',
            'totalEarnings',
            'monthlyBookings',
            'bookingsStats',
            'totalEarningsThisYear',
            'earningsGrowth',
            'monthlyEarnings',
            'recentInvoices'
        ));
    }

    /**
     * Show agent profile
     */
    public function profile()
    {
        $agent = $this->getCurrentAgent();
        return view('agent-profile', compact('agent'));
    }

    /**
     * Update agent profile
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'country' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $agent = $this->getCurrentAgent();
        if ($agent) {
            $data = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'company' => $request->company,
                'address' => $request->address,
                'country' => $request->country,
                'state' => $request->state,
                'city' => $request->city,
                'postal_code' => $request->postal_code,
            ];

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                $file = $request->file('avatar');
                $filename = 'agent_' . $agent->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('avatars', $filename, 'public');
                $data['avatar'] = 'storage/avatars/' . $filename;
            }

            $agent->update($data);

            // Also update the associated user account
            $agent->user->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);
        }

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Change agent password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Password changed successfully.');
    }

    /**
     * Show agent bookings
     */
    public function bookings()
    {
        $agent = $this->getCurrentAgent();
        $bookings = Booking::where('agent_id', $agent ? $agent->id : null)
            ->with(['user', 'bookable'])
            ->latest()
            ->paginate(20);

        return view('agent-bookings', compact('bookings'));
    }

    /**
     * Show agent earnings
     */
    public function earnings()
    {
        $agent = $this->getCurrentAgent();

        // Get earnings data
        $totalEarnings = Booking::where('agent_id', $agent ? $agent->id : null)
            ->sum('total_price');

        $totalBookings = Booking::where('agent_id', $agent ? $agent->id : null)->count();

        $monthlyEarnings = Booking::where('agent_id', $agent ? $agent->id : null)
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('total_price');

        $yearlyEarnings = Booking::where('agent_id', $agent ? $agent->id : null)
            ->whereYear('created_at', date('Y'))
            ->sum('total_price');

        // Get earnings by month for the current year
        $monthlyData = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyData[$month] = Booking::where('agent_id', $agent ? $agent->id : null)
                ->whereMonth('created_at', $month)
                ->whereYear('created_at', date('Y'))
                ->sum('total_price');
        }

        return view('agent-earnings', compact('agent', 'totalEarnings', 'totalBookings', 'monthlyEarnings', 'yearlyEarnings', 'monthlyData'));
    }

    /**
     * Show agent enquiries
     */
    public function enquiries()
    {
        $agent = $this->getCurrentAgent();
        // For now, return empty - this would need an enquiries table
        $enquiries = collect([]);

        return view('agent-enquirers', compact('agent', 'enquiries'));
    }

    /**
     * Show enquiry details
     */
    public function enquiryDetails($id = null)
    {
        $agent = $this->getCurrentAgent();
        // For now, return empty - this would need an enquiries table
        $enquiry = null;

        return view('agent-enquiry-details', compact('agent', 'enquiry'));
    }

    /**
     * Show agent reviews
     */
    public function reviews()
    {
        $agent = $this->getCurrentAgent();
        $agentId = $agent ? $agent->id : null;
        
        // Get all listings owned by this agent
        $hotelIds = \App\Models\Hotel::where('agent_id', $agentId)->pluck('id')->toArray();
        $carIds = \App\Models\Car::where('agent_id', $agentId)->pluck('id')->toArray();
        $cruiseIds = \App\Models\Cruise::where('agent_id', $agentId)->pluck('id')->toArray();
        $tourIds = \App\Models\Tour::where('agent_id', $agentId)->pluck('id')->toArray();
        $flightIds = \App\Models\Flight::where('agent_id', $agentId)->pluck('id')->toArray();
        $busIds = \App\Models\Bus::where('agent_id', $agentId)->pluck('id')->toArray();
        
        // Build query to get reviews for all agent's listings
        $reviews = \App\Models\Review::where(function($query) use ($hotelIds, $carIds, $cruiseIds, $tourIds, $flightIds, $busIds) {
            $query->where(function($q) use ($hotelIds) {
                $q->where('reviewable_type', 'App\\Models\\Hotel')->whereIn('reviewable_id', $hotelIds);
            })->orWhere(function($q) use ($carIds) {
                $q->where('reviewable_type', 'App\\Models\\Car')->whereIn('reviewable_id', $carIds);
            })->orWhere(function($q) use ($cruiseIds) {
                $q->where('reviewable_type', 'App\\Models\\Cruise')->whereIn('reviewable_id', $cruiseIds);
            })->orWhere(function($q) use ($tourIds) {
                $q->where('reviewable_type', 'App\\Models\\Tour')->whereIn('reviewable_id', $tourIds);
            })->orWhere(function($q) use ($flightIds) {
                $q->where('reviewable_type', 'App\\Models\\Flight')->whereIn('reviewable_id', $flightIds);
            })->orWhere(function($q) use ($busIds) {
                $q->where('reviewable_type', 'App\\Models\\Bus')->whereIn('reviewable_id', $busIds);
            });
        })
        ->with(['user', 'reviewable'])
        ->latest()
        ->paginate(10);
        
        // Calculate statistics
        $totalReviews = $reviews->total();
        $averageRating = \App\Models\Review::where(function($query) use ($hotelIds, $carIds, $cruiseIds, $tourIds, $flightIds, $busIds) {
            $query->where(function($q) use ($hotelIds) {
                $q->where('reviewable_type', 'App\\Models\\Hotel')->whereIn('reviewable_id', $hotelIds);
            })->orWhere(function($q) use ($carIds) {
                $q->where('reviewable_type', 'App\\Models\\Car')->whereIn('reviewable_id', $carIds);
            })->orWhere(function($q) use ($cruiseIds) {
                $q->where('reviewable_type', 'App\\Models\\Cruise')->whereIn('reviewable_id', $cruiseIds);
            })->orWhere(function($q) use ($tourIds) {
                $q->where('reviewable_type', 'App\\Models\\Tour')->whereIn('reviewable_id', $tourIds);
            })->orWhere(function($q) use ($flightIds) {
                $q->where('reviewable_type', 'App\\Models\\Flight')->whereIn('reviewable_id', $flightIds);
            })->orWhere(function($q) use ($busIds) {
                $q->where('reviewable_type', 'App\\Models\\Bus')->whereIn('reviewable_id', $busIds);
            });
        })->avg('rating') ?? 0;

        return view('agent-reviews', compact('agent', 'reviews', 'totalReviews', 'averageRating'));
    }

    /**
     * Show agent listings
     */
    public function listings()
    {
        $agent = $this->getCurrentAgent();
        $agentId = $agent ? $agent->id : null;

        // Get hotels owned by this agent (paginated)
        $hotels = \App\Models\Hotel::where('agent_id', $agentId)->latest()->paginate(9, ['*'], 'hotels_page');
        
        // Get cars owned by this agent (paginated)
        $cars = \App\Models\Car::where('agent_id', $agentId)->latest()->paginate(9, ['*'], 'cars_page');
        
        // Get cruises owned by this agent (paginated)
        $cruises = \App\Models\Cruise::where('agent_id', $agentId)->latest()->paginate(9, ['*'], 'cruises_page');
        
        // Get tours owned by this agent (paginated)
        $tours = \App\Models\Tour::where('agent_id', $agentId)->latest()->paginate(9, ['*'], 'tours_page');
        
        // Get flights owned by this agent (paginated)
        $flights = \App\Models\Flight::where('agent_id', $agentId)->latest()->paginate(9, ['*'], 'flights_page');
        
        // Get buses owned by this agent (paginated)
        $buses = \App\Models\Bus::where('agent_id', $agentId)->latest()->paginate(9, ['*'], 'buses_page');
        
        // Get villas/airbnbs owned by this agent (paginated)
        $airbnbs = \App\Models\Villa::where('agent_id', $agentId)->latest()->paginate(9, ['*'], 'airbnbs_page');

        return view('agent-listings', compact('agent', 'hotels', 'cars', 'cruises', 'tours', 'flights', 'buses', 'airbnbs'));
    }

    /**
     * Show agent settings page
     */
    public function settings()
    {
        $agent = $this->getCurrentAgent();

        return view('agent-settings', compact('agent'));
    }

    /**
     * Show agent plans settings page
     */
    public function plansSettings()
    {
        $agent = $this->getCurrentAgent();
        
        // Get available plans
        $plans = \App\Models\AgentPlan::active()->ordered()->get();
        
        // Get agent's current subscription
        $currentSubscription = $agent->activeSubscription;
        $currentPlan = $agent->currentPlan;
        
        // Get agent's wallet
        $wallet = \App\Models\AgentWallet::getOrCreateForAgent($agent);
        
        // Get transaction history (wallet transactions + subscriptions)
        $transactions = \App\Models\AgentWalletTransaction::where('agent_id', $agent->id)
            ->latest()
            ->take(20)
            ->get();
        
        // Get subscription history
        $subscriptions = \App\Models\AgentSubscription::where('agent_id', $agent->id)
            ->with('plan')
            ->latest()
            ->take(10)
            ->get();

        return view('agent-plans-settings', compact(
            'agent', 
            'plans', 
            'currentSubscription', 
            'currentPlan', 
            'wallet', 
            'transactions',
            'subscriptions'
        ));
    }

    /**
     * Show agent security settings page
     */
    public function securitySettings()
    {
        $agent = $this->getCurrentAgent();

        return view('agent-security-settings', compact('agent'));
    }
}
