<?php

namespace App\Http\Controllers;

use App\Models\MarketingBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMarketingBannerController extends Controller
{
    /**
     * Display a listing of marketing banners.
     */
    public function index()
    {
        $banners = MarketingBanner::ordered()->get();
        return view('admin.marketing-banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new banner.
     */
    public function create()
    {
        return view('admin.marketing-banners.create');
    }

    /**
     * Store a newly created banner.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'feature_tags' => 'nullable|string',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'side_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'qr_code_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'qr_code_text' => 'nullable|string|max:255',
            'stats' => 'nullable|string',
            'app_store_url' => 'nullable|url|max:500',
            'google_play_url' => 'nullable|url|max:500',
            'cta_text' => 'nullable|string|max:100',
            'cta_url' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle file uploads
        if ($request->hasFile('background_image')) {
            $validated['background_image'] = $request->file('background_image')->store('marketing-banners', 'public');
        }

        if ($request->hasFile('side_image')) {
            $validated['side_image'] = $request->file('side_image')->store('marketing-banners', 'public');
        }

        if ($request->hasFile('qr_code_image')) {
            $validated['qr_code_image'] = $request->file('qr_code_image')->store('marketing-banners', 'public');
        }

        // Parse feature tags (comma-separated)
        if (!empty($validated['feature_tags'])) {
            $validated['feature_tags'] = array_map('trim', explode(',', $validated['feature_tags']));
        }

        // Parse stats (JSON)
        if (!empty($validated['stats'])) {
            $validated['stats'] = json_decode($validated['stats'], true);
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['display_order'] = MarketingBanner::max('display_order') + 1;

        // If this banner is active, deactivate others
        if ($validated['is_active']) {
            MarketingBanner::where('is_active', true)->update(['is_active' => false]);
        }

        MarketingBanner::create($validated);

        return redirect()->route('admin.marketing-banners.index')
            ->with('success', 'Marketing banner created successfully.');
    }

    /**
     * Show the form for editing a banner.
     */
    public function edit(MarketingBanner $marketingBanner)
    {
        return view('admin.marketing-banners.edit', compact('marketingBanner'));
    }

    /**
     * Update the specified banner.
     */
    public function update(Request $request, MarketingBanner $marketingBanner)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'feature_tags' => 'nullable|string',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'side_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'qr_code_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'qr_code_text' => 'nullable|string|max:255',
            'stats' => 'nullable|string',
            'app_store_url' => 'nullable|url|max:500',
            'google_play_url' => 'nullable|url|max:500',
            'cta_text' => 'nullable|string|max:100',
            'cta_url' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle file uploads
        if ($request->hasFile('background_image')) {
            // Delete old file
            if ($marketingBanner->background_image) {
                Storage::disk('public')->delete($marketingBanner->background_image);
            }
            $validated['background_image'] = $request->file('background_image')->store('marketing-banners', 'public');
        }

        if ($request->hasFile('side_image')) {
            if ($marketingBanner->side_image) {
                Storage::disk('public')->delete($marketingBanner->side_image);
            }
            $validated['side_image'] = $request->file('side_image')->store('marketing-banners', 'public');
        }

        if ($request->hasFile('qr_code_image')) {
            if ($marketingBanner->qr_code_image) {
                Storage::disk('public')->delete($marketingBanner->qr_code_image);
            }
            $validated['qr_code_image'] = $request->file('qr_code_image')->store('marketing-banners', 'public');
        }

        // Parse feature tags
        if (!empty($validated['feature_tags'])) {
            $validated['feature_tags'] = array_map('trim', explode(',', $validated['feature_tags']));
        } else {
            $validated['feature_tags'] = null;
        }

        // Parse stats
        if (!empty($validated['stats'])) {
            $validated['stats'] = json_decode($validated['stats'], true);
        } else {
            $validated['stats'] = null;
        }

        $validated['is_active'] = $request->has('is_active');

        // If this banner is being activated, deactivate others
        if ($validated['is_active'] && !$marketingBanner->is_active) {
            MarketingBanner::where('is_active', true)->update(['is_active' => false]);
        }

        $marketingBanner->update($validated);

        return redirect()->route('admin.marketing-banners.index')
            ->with('success', 'Marketing banner updated successfully.');
    }

    /**
     * Remove the specified banner.
     */
    public function destroy(MarketingBanner $marketingBanner)
    {
        // Delete associated files
        if ($marketingBanner->background_image) {
            Storage::disk('public')->delete($marketingBanner->background_image);
        }
        if ($marketingBanner->side_image) {
            Storage::disk('public')->delete($marketingBanner->side_image);
        }
        if ($marketingBanner->qr_code_image) {
            Storage::disk('public')->delete($marketingBanner->qr_code_image);
        }

        $marketingBanner->delete();

        return redirect()->route('admin.marketing-banners.index')
            ->with('success', 'Marketing banner deleted successfully.');
    }

    /**
     * Toggle the active status of a banner.
     */
    public function toggleStatus(MarketingBanner $marketingBanner)
    {
        // If activating this banner, deactivate all others first
        if (!$marketingBanner->is_active) {
            MarketingBanner::where('is_active', true)->update(['is_active' => false]);
        }

        $marketingBanner->update(['is_active' => !$marketingBanner->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $marketingBanner->is_active,
            'message' => $marketingBanner->is_active ? 'Banner activated' : 'Banner deactivated'
        ]);
    }

    /**
     * Delete an image from a banner.
     */
    public function deleteImage(Request $request, MarketingBanner $marketingBanner)
    {
        $field = $request->input('field');
        
        if (!in_array($field, ['background_image', 'side_image', 'qr_code_image'])) {
            return response()->json(['success' => false, 'message' => 'Invalid field'], 400);
        }

        if ($marketingBanner->$field) {
            Storage::disk('public')->delete($marketingBanner->$field);
            $marketingBanner->update([$field => null]);
        }

        return response()->json(['success' => true]);
    }
}
