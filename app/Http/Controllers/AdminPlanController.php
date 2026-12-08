<?php

namespace App\Http\Controllers;

use App\Models\AgentPlan;
use App\Models\Agent;
use App\Models\AgentSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminPlanController extends Controller
{
    /**
     * Display the plans management page
     */
    public function index()
    {
        $plans = AgentPlan::withCount(['agents', 'subscriptions'])
            ->ordered()
            ->get();

        $stats = [
            'total_plans' => AgentPlan::count(),
            'active_plans' => AgentPlan::active()->count(),
            'total_subscribers' => Agent::whereNotNull('current_plan_id')->count(),
            'active_subscriptions' => AgentSubscription::active()->count(),
            'revenue_this_month' => AgentSubscription::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('price'),
            'expiring_soon' => AgentSubscription::expiringSoon(7)->count(),
        ];

        // Get recent subscriptions
        $recentSubscriptions = AgentSubscription::with(['agent', 'plan'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin-plans-settings', compact('plans', 'stats', 'recentSubscriptions'));
    }

    /**
     * Store a new plan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'best_for' => 'nullable|string|max:255',
            'monthly_price' => 'required|numeric|min:0',
            'yearly_price' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'max_listings' => 'required|integer|min:-1',
            'max_hotels' => 'nullable|integer|min:0',
            'max_cars' => 'nullable|integer|min:0',
            'max_tours' => 'nullable|integer|min:0',
            'max_flights' => 'nullable|integer|min:0',
            'max_cruises' => 'nullable|integer|min:0',
            'max_buses' => 'nullable|integer|min:0',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'features' => 'nullable|array',
            'has_featured_badge' => 'boolean',
            'has_analytics' => 'boolean',
            'has_api_access' => 'boolean',
            'has_account_manager' => 'boolean',
            'has_priority_support' => 'boolean',
            'has_instant_payouts' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_free' => 'boolean',
            'trial_days' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // Handle custom features from textarea
        if ($request->has('custom_features')) {
            $customFeatures = array_filter(
                array_map('trim', explode("\n", $request->custom_features))
            );
            $validated['features'] = $customFeatures;
        }

        $plan = AgentPlan::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Plan created successfully',
                'plan' => $plan
            ]);
        }

        return redirect()->route('admin-plans-settings')
            ->with('success', 'Plan created successfully');
    }

    /**
     * Get a single plan for editing (JSON)
     */
    public function show(AgentPlan $plan)
    {
        return response()->json($plan);
    }

    /**
     * Update a plan
     */
    public function update(Request $request, AgentPlan $plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'best_for' => 'nullable|string|max:255',
            'monthly_price' => 'required|numeric|min:0',
            'yearly_price' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'max_listings' => 'required|integer|min:-1',
            'max_hotels' => 'nullable|integer|min:0',
            'max_cars' => 'nullable|integer|min:0',
            'max_tours' => 'nullable|integer|min:0',
            'max_flights' => 'nullable|integer|min:0',
            'max_cruises' => 'nullable|integer|min:0',
            'max_buses' => 'nullable|integer|min:0',
            'commission_rate' => 'required|numeric|min:0|max:100',
            'features' => 'nullable|array',
            'has_featured_badge' => 'boolean',
            'has_analytics' => 'boolean',
            'has_api_access' => 'boolean',
            'has_account_manager' => 'boolean',
            'has_priority_support' => 'boolean',
            'has_instant_payouts' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_free' => 'boolean',
            'trial_days' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Update slug if name changed
        if ($validated['name'] !== $plan->name) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // Handle custom features from textarea
        if ($request->has('custom_features')) {
            $customFeatures = array_filter(
                array_map('trim', explode("\n", $request->custom_features))
            );
            $validated['features'] = $customFeatures;
        }

        $plan->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Plan updated successfully',
                'plan' => $plan->fresh()
            ]);
        }

        return redirect()->route('admin-plans-settings')
            ->with('success', 'Plan updated successfully');
    }

    /**
     * Delete a plan
     */
    public function destroy(AgentPlan $plan)
    {
        // Check if plan has active subscribers
        $activeSubscribers = $plan->agents()->count();
        
        if ($activeSubscribers > 0) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete plan with {$activeSubscribers} active subscribers. Please migrate them first."
            ], 422);
        }

        $plan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Plan deleted successfully'
        ]);
    }

    /**
     * Toggle plan active status
     */
    public function toggleActive(AgentPlan $plan)
    {
        $plan->update(['is_active' => !$plan->is_active]);

        return response()->json([
            'success' => true,
            'message' => $plan->is_active ? 'Plan activated' : 'Plan deactivated',
            'is_active' => $plan->is_active
        ]);
    }

    /**
     * Get plan subscribers
     */
    public function subscribers(AgentPlan $plan)
    {
        $subscribers = Agent::where('current_plan_id', $plan->id)
            ->with(['user', 'activeSubscription'])
            ->paginate(20);

        return response()->json($subscribers);
    }

    /**
     * Get all agent subscriptions for admin view
     */
    public function allSubscriptions(Request $request)
    {
        $query = AgentSubscription::with(['agent', 'plan']);

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by plan
        if ($request->plan_id) {
            $query->where('agent_plan_id', $request->plan_id);
        }

        // Search
        if ($request->search) {
            $query->whereHas('agent', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('business_name', 'like', "%{$request->search}%");
            });
        }

        $subscriptions = $query->latest()->paginate(20);

        return response()->json($subscriptions);
    }

    /**
     * Seed default plans
     */
    public function seedDefaultPlans()
    {
        $defaultPlans = [
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'description' => 'Perfect for new hosts getting started on the platform',
                'best_for' => 'New Airbnb hosts',
                'monthly_price' => 0,
                'yearly_price' => 0,
                'currency' => 'KES',
                'max_listings' => 2,
                'commission_rate' => 15.00,
                'is_free' => true,
                'is_active' => true,
                'sort_order' => 1,
                'trial_days' => 0,
                'has_featured_badge' => false,
                'has_analytics' => false,
                'has_api_access' => false,
                'has_account_manager' => false,
                'has_priority_support' => false,
                'has_instant_payouts' => false,
                'features' => ['Up to 2 Listings', 'Standard Support', '15% Commission']
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'description' => 'For growing businesses ready to scale',
                'best_for' => 'Full-time Villa/Car owners',
                'monthly_price' => 2500,
                'yearly_price' => 25000,
                'currency' => 'KES',
                'max_listings' => 10,
                'commission_rate' => 10.00,
                'is_free' => false,
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 2,
                'trial_days' => 14,
                'has_featured_badge' => true,
                'has_analytics' => true,
                'has_api_access' => false,
                'has_account_manager' => false,
                'has_priority_support' => true,
                'has_instant_payouts' => false,
                'features' => ['Up to 10 Listings', 'Featured Badge', 'Advanced Analytics', '10% Commission', 'Priority Support']
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'description' => 'For large operations needing full platform access',
                'best_for' => 'Car Rental Fleets / Hotel Groups',
                'monthly_price' => 10000,
                'yearly_price' => 100000,
                'currency' => 'KES',
                'max_listings' => -1, // Unlimited
                'commission_rate' => 5.00,
                'is_free' => false,
                'is_active' => true,
                'sort_order' => 3,
                'trial_days' => 30,
                'has_featured_badge' => true,
                'has_analytics' => true,
                'has_api_access' => true,
                'has_account_manager' => true,
                'has_priority_support' => true,
                'has_instant_payouts' => true,
                'features' => ['Unlimited Listings', '5% Commission', 'API Access', 'Dedicated Account Manager', 'Instant Payouts', 'White-label Options']
            ],
        ];

        foreach ($defaultPlans as $planData) {
            AgentPlan::firstOrCreate(
                ['slug' => $planData['slug']],
                $planData
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Default plans created successfully'
        ]);
    }
}
