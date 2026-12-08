<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPartnersController extends Controller
{
    /**
     * Display a listing of partners.
     */
    public function index()
    {
        $partners = Partner::ordered()->get();
        return view('admin.partners.index', compact('partners'));
    }

    /**
     * Show the form for creating a new partner.
     */
    public function create()
    {
        return view('admin.partners.create');
    }

    /**
     * Store a newly created partner.
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'logo_url' => 'nullable|url|max:500',
            'website_url' => 'nullable|url|max:500',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];

        // Only validate logo if a file was actually uploaded
        // Note: Using 'mimes' instead of 'image' because SVG files don't pass image validation
        if ($request->hasFile('logo')) {
            $rules['logo'] = 'file|mimes:jpeg,png,jpg,gif,svg,webp|max:2048';
        }

        $request->validate($rules);

        $data = $request->only(['name', 'website_url', 'sort_order']);
        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $request->sort_order ?? 0;

        // Handle logo upload or URL
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('partners', 'public');
            $data['logo'] = $logoPath;
        } elseif ($request->filled('logo_url')) {
            $data['logo'] = $request->logo_url;
        }

        Partner::create($data);

        return redirect()->route('admin.partners.index')
            ->with('success', 'Partner created successfully.');
    }

    /**
     * Show the form for editing the specified partner.
     */
    public function edit(Partner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    /**
     * Update the specified partner.
     */
    public function update(Request $request, Partner $partner)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'logo_url' => 'nullable|url|max:500',
            'website_url' => 'nullable|url|max:500',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ];

        // Only validate logo if a file was actually uploaded
        // Note: Using 'mimes' instead of 'image' because SVG files don't pass image validation
        if ($request->hasFile('logo')) {
            $rules['logo'] = 'file|mimes:jpeg,png,jpg,gif,svg,webp|max:2048';
        }

        $request->validate($rules);

        $data = $request->only(['name', 'website_url', 'sort_order']);
        $data['is_active'] = $request->has('is_active');
        $data['sort_order'] = $request->sort_order ?? 0;

        // Handle logo upload or URL
        if ($request->hasFile('logo')) {
            // Delete old logo if it was uploaded (not a URL)
            if ($partner->logo && !filter_var($partner->logo, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($partner->logo);
            }
            $logoPath = $request->file('logo')->store('partners', 'public');
            $data['logo'] = $logoPath;
        } elseif ($request->filled('logo_url')) {
            // Delete old uploaded logo if exists
            if ($partner->logo && !filter_var($partner->logo, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($partner->logo);
            }
            $data['logo'] = $request->logo_url;
        } elseif ($request->has('remove_logo')) {
            // Remove logo if requested
            if ($partner->logo && !filter_var($partner->logo, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($partner->logo);
            }
            $data['logo'] = null;
        }

        $partner->update($data);

        return redirect()->route('admin.partners.index')
            ->with('success', 'Partner updated successfully.');
    }

    /**
     * Remove the specified partner.
     */
    public function destroy(Partner $partner)
    {
        // Delete logo if it was uploaded
        if ($partner->logo && !filter_var($partner->logo, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($partner->logo);
        }

        $partner->delete();

        return redirect()->route('admin.partners.index')
            ->with('success', 'Partner deleted successfully.');
    }

    /**
     * Update partner sort order (AJAX)
     */
    public function updateOrder(Request $request)
    {
        $request->validate([
            'partners' => 'required|array',
            'partners.*.id' => 'required|exists:partners,id',
            'partners.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->partners as $partnerData) {
            Partner::where('id', $partnerData['id'])->update(['sort_order' => $partnerData['sort_order']]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Toggle partner active status (AJAX)
     */
    public function toggleStatus(Partner $partner)
    {
        $partner->update(['is_active' => !$partner->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $partner->is_active
        ]);
    }
}
