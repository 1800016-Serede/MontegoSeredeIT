<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CornerNotification;
use App\Models\CornerNotificationSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CornerNotificationController extends Controller
{
    /**
     * Display listing of notifications
     */
    public function index()
    {
        $notifications = CornerNotification::ordered()->paginate(15);
        $settings = CornerNotificationSetting::getAllSettings();
        
        // Stats
        $stats = [
            'total' => CornerNotification::count(),
            'active' => CornerNotification::active()->valid()->count(),
            'total_displays' => CornerNotification::sum('display_count'),
            'total_clicks' => CornerNotification::sum('click_count'),
        ];

        return view('admin.corner-notifications.index', compact('notifications', 'settings', 'stats'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.corner-notifications.create');
    }

    /**
     * Store new notification
     */
    public function store(Request $request)
    {
        // Fix checkbox value before validation
        $request->merge(['is_active' => $request->boolean('is_active')]);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:flash_deal,social_proof,promo,info',
            'title' => 'required|string|max:255',
            'text' => 'required|string',
            'icon' => 'nullable|string|max:100',
            'image' => 'nullable|url|max:500',
            'discount' => 'nullable|string|max:50',
            'promo_code' => 'nullable|string|max:50',
            'cta_text' => 'nullable|string|max:100',
            'cta_link' => 'nullable|string|max:500',
            'display_duration' => 'nullable|integer|min:1000|max:30000',
            'priority' => 'nullable|integer|min:0|max:100',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'target_pages' => 'nullable|string',
            'excluded_pages' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        
        // Convert page strings to arrays
        if (!empty($data['target_pages'])) {
            $data['target_pages'] = array_filter(array_map('trim', explode("\n", $data['target_pages'])));
        }
        if (!empty($data['excluded_pages'])) {
            $data['excluded_pages'] = array_filter(array_map('trim', explode("\n", $data['excluded_pages'])));
        }

        $data['is_active'] = $request->boolean('is_active');

        CornerNotification::create($data);

        return redirect()->route('admin.corner-notifications.index')
            ->with('success', 'Notification created successfully!');
    }

    /**
     * Show edit form
     */
    public function edit(CornerNotification $cornerNotification)
    {
        return view('admin.corner-notifications.edit', ['notification' => $cornerNotification]);
    }

    /**
     * Update notification
     */
    public function update(Request $request, CornerNotification $cornerNotification)
    {
        // Fix checkbox value before validation
        $request->merge(['is_active' => $request->boolean('is_active')]);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:flash_deal,social_proof,promo,info',
            'title' => 'required|string|max:255',
            'text' => 'required|string',
            'icon' => 'nullable|string|max:100',
            'image' => 'nullable|url|max:500',
            'discount' => 'nullable|string|max:50',
            'promo_code' => 'nullable|string|max:50',
            'cta_text' => 'nullable|string|max:100',
            'cta_link' => 'nullable|string|max:500',
            'display_duration' => 'nullable|integer|min:1000|max:30000',
            'priority' => 'nullable|integer|min:0|max:100',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'target_pages' => 'nullable|string',
            'excluded_pages' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        
        // Convert page strings to arrays
        if (!empty($data['target_pages'])) {
            $data['target_pages'] = array_filter(array_map('trim', explode("\n", $data['target_pages'])));
        } else {
            $data['target_pages'] = null;
        }
        if (!empty($data['excluded_pages'])) {
            $data['excluded_pages'] = array_filter(array_map('trim', explode("\n", $data['excluded_pages'])));
        } else {
            $data['excluded_pages'] = null;
        }

        $data['is_active'] = $request->boolean('is_active');

        $cornerNotification->update($data);

        return redirect()->route('admin.corner-notifications.index')
            ->with('success', 'Notification updated successfully!');
    }

    /**
     * Delete notification
     */
    public function destroy(CornerNotification $cornerNotification)
    {
        $cornerNotification->delete();

        return redirect()->route('admin.corner-notifications.index')
            ->with('success', 'Notification deleted successfully!');
    }

    /**
     * Toggle active status
     */
    public function toggle(CornerNotification $cornerNotification)
    {
        $cornerNotification->update(['is_active' => !$cornerNotification->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $cornerNotification->is_active,
            'message' => $cornerNotification->is_active ? 'Notification activated' : 'Notification deactivated'
        ]);
    }

    /**
     * Update settings
     */
    public function updateSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'enabled' => 'boolean',
            'display_interval' => 'required|integer|min:10000|max:300000',
            'initial_delay' => 'required|integer|min:1000|max:60000',
            'max_visible' => 'required|integer|min:1|max:5',
            'social_proof_enabled' => 'boolean',
            'social_proof_names' => 'nullable|string',
            'social_proof_locations' => 'nullable|string',
            'social_proof_actions' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Update each setting
        CornerNotificationSetting::setValue('enabled', $request->boolean('enabled'), 'boolean');
        CornerNotificationSetting::setValue('display_interval', $request->display_interval, 'integer');
        CornerNotificationSetting::setValue('initial_delay', $request->initial_delay, 'integer');
        CornerNotificationSetting::setValue('max_visible', $request->max_visible, 'integer');
        CornerNotificationSetting::setValue('social_proof_enabled', $request->boolean('social_proof_enabled'), 'boolean');
        
        // Handle arrays
        if ($request->filled('social_proof_names')) {
            $names = array_filter(array_map('trim', explode("\n", $request->social_proof_names)));
            CornerNotificationSetting::setValue('social_proof_names', $names, 'json');
        }
        if ($request->filled('social_proof_locations')) {
            $locations = array_filter(array_map('trim', explode("\n", $request->social_proof_locations)));
            CornerNotificationSetting::setValue('social_proof_locations', $locations, 'json');
        }
        if ($request->filled('social_proof_actions')) {
            $actions = array_filter(array_map('trim', explode("\n", $request->social_proof_actions)));
            CornerNotificationSetting::setValue('social_proof_actions', $actions, 'json');
        }

        CornerNotificationSetting::clearCache();

        return redirect()->route('admin.corner-notifications.index')
            ->with('success', 'Settings updated successfully!');
    }

    /**
     * Reset statistics
     */
    public function resetStats(CornerNotification $cornerNotification)
    {
        $cornerNotification->update([
            'display_count' => 0,
            'click_count' => 0,
        ]);

        return redirect()->back()->with('success', 'Statistics reset successfully!');
    }

    /**
     * Duplicate notification
     */
    public function duplicate(CornerNotification $cornerNotification)
    {
        $newNotification = $cornerNotification->replicate();
        $newNotification->name = $cornerNotification->name . ' (Copy)';
        $newNotification->is_active = false;
        $newNotification->display_count = 0;
        $newNotification->click_count = 0;
        $newNotification->save();

        return redirect()->route('admin.corner-notifications.edit', $newNotification)
            ->with('success', 'Notification duplicated! Edit the copy below.');
    }

    /**
     * Preview notification (AJAX)
     */
    public function preview(Request $request)
    {
        return response()->json([
            'type' => $request->type,
            'title' => $request->title,
            'text' => $request->text,
            'icon' => $request->icon,
            'discount' => $request->discount,
            'promo_code' => $request->promo_code,
            'cta_text' => $request->cta_text,
            'cta_link' => $request->cta_link,
        ]);
    }

    /**
     * API: Get active notifications for frontend
     */
    public function api(Request $request)
    {
        $page = $request->get('page', '/');
        
        $notifications = CornerNotification::forPage($page)
            ->map(function ($n) {
                return [
                    'id' => $n->id,
                    'type' => str_replace('_', '', ucwords($n->type, '_')),
                    'title' => $n->title,
                    'text' => $n->text,
                    'icon' => $n->icon,
                    'image' => $n->image,
                    'discount' => $n->discount,
                    'code' => $n->promo_code,
                    'cta' => $n->cta_text,
                    'link' => $n->cta_link,
                    'duration' => $n->display_duration,
                ];
            });

        $settings = CornerNotificationSetting::getAllSettings();

        return response()->json([
            'notifications' => $notifications,
            'settings' => $settings,
        ]);
    }

    /**
     * API: Track display
     */
    public function trackDisplay(Request $request)
    {
        $notification = CornerNotification::find($request->id);
        if ($notification) {
            $notification->incrementDisplayCount();
        }
        return response()->json(['success' => true]);
    }

    /**
     * API: Track click
     */
    public function trackClick(Request $request)
    {
        $notification = CornerNotification::find($request->id);
        if ($notification) {
            $notification->incrementClickCount();
        }
        return response()->json(['success' => true]);
    }
}
