<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promotion;
use App\Models\UserPromotion;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AdminPromotionsController extends Controller
{
    /**
     * Display the promotions management page
     */
    public function index()
    {
        $promotions = Promotion::withCount(['userPromotions', 'userPromotions as used_count' => function($query) {
            $query->whereNotNull('used_at');
        }])->orderBy('created_at', 'desc')->paginate(15);
        
        // Get stats
        $stats = [
            'total' => Promotion::count(),
            'active' => Promotion::where('is_active', true)
                ->where(function($q) {
                    $q->whereNull('valid_from')->orWhere('valid_from', '<=', now());
                })
                ->where(function($q) {
                    $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
                })
                ->count(),
            'total_claims' => UserPromotion::count(),
            'total_used' => UserPromotion::whereNotNull('used_at')->count(),
            'total_discount_given' => UserPromotion::whereNotNull('used_at')->sum('discount_applied') ?? 0,
        ];
        
        return view('admin-promotions', compact('promotions', 'stats'));
    }

    /**
     * Store a new promotion
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:20|unique:promotions,code',
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_booking_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'service_type' => 'nullable|in:hotels,flights,tours,cars,all',
            'new_users_only' => 'boolean',
            'requires_login' => 'boolean',
            'usage_limit_per_user' => 'nullable|integer|min:1',
            'total_usage_limit' => 'nullable|integer|min:1',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $promotion = Promotion::create([
            'code' => strtoupper($request->code),
            'title' => $request->title,
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_booking_amount' => $request->min_booking_amount ?? 0,
            'max_discount_amount' => $request->max_discount_amount,
            'service_type' => $request->service_type ?? 'all',
            'new_users_only' => $request->boolean('new_users_only'),
            'requires_login' => $request->boolean('requires_login', true),
            'usage_limit_per_user' => $request->usage_limit_per_user ?? 1,
            'total_usage_limit' => $request->total_usage_limit,
            'valid_from' => $request->valid_from,
            'valid_until' => $request->valid_until,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Promotion created successfully',
            'promotion' => $promotion
        ]);
    }

    /**
     * Get a single promotion for editing
     */
    public function show(Promotion $promotion)
    {
        $promotion->load(['userPromotions' => function($query) {
            $query->with('user:id,name,email')->latest()->limit(10);
        }]);
        
        return response()->json([
            'success' => true,
            'promotion' => $promotion,
            'claims_count' => $promotion->userPromotions->count(),
            'used_count' => $promotion->userPromotions->whereNotNull('used_at')->count(),
        ]);
    }

    /**
     * Update an existing promotion
     */
    public function update(Request $request, Promotion $promotion)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:20|unique:promotions,code,' . $promotion->id,
            'title' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_booking_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'service_type' => 'nullable|in:hotels,flights,tours,cars,all',
            'new_users_only' => 'boolean',
            'requires_login' => 'boolean',
            'usage_limit_per_user' => 'nullable|integer|min:1',
            'total_usage_limit' => 'nullable|integer|min:1',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $promotion->update([
            'code' => strtoupper($request->code),
            'title' => $request->title,
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_booking_amount' => $request->min_booking_amount ?? 0,
            'max_discount_amount' => $request->max_discount_amount,
            'service_type' => $request->service_type ?? 'all',
            'new_users_only' => $request->boolean('new_users_only'),
            'requires_login' => $request->boolean('requires_login', true),
            'usage_limit_per_user' => $request->usage_limit_per_user ?? 1,
            'total_usage_limit' => $request->total_usage_limit,
            'valid_from' => $request->valid_from,
            'valid_until' => $request->valid_until,
            'is_active' => $request->boolean('is_active'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Promotion updated successfully',
            'promotion' => $promotion
        ]);
    }

    /**
     * Toggle promotion active status
     */
    public function toggleStatus(Promotion $promotion)
    {
        $promotion->is_active = !$promotion->is_active;
        $promotion->save();

        return response()->json([
            'success' => true,
            'message' => $promotion->is_active ? 'Promotion activated' : 'Promotion deactivated',
            'is_active' => $promotion->is_active
        ]);
    }

    /**
     * Delete a promotion
     */
    public function destroy(Promotion $promotion)
    {
        // Check if promotion has been used
        $usedCount = $promotion->userPromotions()->whereNotNull('used_at')->count();

        if ($usedCount > 0) {
            // Soft delete - just deactivate it
            $promotion->is_active = false;
            $promotion->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Promotion has been deactivated (cannot delete as it has been used ' . $usedCount . ' times)',
                'deactivated' => true
            ]);
        }

        // Delete associated user promotions (unclaimed/unused)
        $promotion->userPromotions()->delete();
        
        // Delete the promotion
        $promotion->delete();

        return response()->json([
            'success' => true,
            'message' => 'Promotion deleted successfully'
        ]);
    }

    /**
     * Duplicate a promotion
     */
    public function duplicate(Promotion $promotion)
    {
        $newPromotion = $promotion->replicate();
        $newPromotion->code = $promotion->code . '_COPY';
        $newPromotion->is_active = false;
        $newPromotion->save();

        return response()->json([
            'success' => true,
            'message' => 'Promotion duplicated successfully. Please update the code.',
            'promotion' => $newPromotion
        ]);
    }

    /**
     * Get usage statistics for a promotion
     */
    public function getUsageStats(Promotion $promotion)
    {
        $stats = [
            'total_claims' => $promotion->userPromotions()->count(),
            'total_used' => $promotion->userPromotions()->whereNotNull('used_at')->count(),
            'total_discount' => $promotion->userPromotions()->whereNotNull('used_at')->sum('discount_applied'),
            'recent_uses' => $promotion->userPromotions()
                ->with('user:id,name,email')
                ->whereNotNull('used_at')
                ->latest('used_at')
                ->limit(10)
                ->get(),
            'usage_by_day' => $promotion->userPromotions()
                ->whereNotNull('used_at')
                ->where('used_at', '>=', now()->subDays(30))
                ->selectRaw('DATE(used_at) as date, COUNT(*) as count, SUM(discount_applied) as total_discount')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Export promotions to CSV
     */
    public function export()
    {
        $promotions = Promotion::withCount(['userPromotions', 'userPromotions as used_count' => function($query) {
            $query->whereNotNull('used_at');
        }])->get();

        $filename = 'promotions_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($promotions) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, [
                'Code', 'Title', 'Description', 'Type', 'Value', 
                'Min Amount', 'Max Discount', 'Service', 'New Users Only',
                'Claims', 'Used', 'Status', 'Valid From', 'Valid Until'
            ]);
            
            foreach ($promotions as $promo) {
                fputcsv($file, [
                    $promo->code,
                    $promo->title,
                    $promo->description,
                    $promo->discount_type,
                    $promo->discount_value,
                    $promo->min_booking_amount,
                    $promo->max_discount_amount,
                    $promo->service_type,
                    $promo->new_users_only ? 'Yes' : 'No',
                    $promo->user_promotions_count,
                    $promo->used_count,
                    $promo->is_active ? 'Active' : 'Inactive',
                    $promo->valid_from,
                    $promo->valid_until,
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
