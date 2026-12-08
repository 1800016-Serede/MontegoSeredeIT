<?php

namespace App\Http\Controllers;

use App\Models\SocialLoginSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminAuthSettingsController extends Controller
{
    /**
     * Display authentication settings
     */
    public function index()
    {
        $socialLoginSettings = SocialLoginSetting::all()->keyBy('provider');
        
        // Ensure default providers exist
        $defaultProviders = ['google', 'facebook'];
        foreach ($defaultProviders as $provider) {
            if (!isset($socialLoginSettings[$provider])) {
                $socialLoginSettings[$provider] = SocialLoginSetting::create([
                    'provider' => $provider,
                    'is_enabled' => false,
                ]);
            }
        }

        return view('admin.auth-settings', compact('socialLoginSettings'));
    }

    /**
     * Update social login settings
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'google_enabled' => 'nullable|boolean',
            'google_client_id' => 'nullable|string|max:255',
            'google_client_secret' => 'nullable|string|max:500',
            'facebook_enabled' => 'nullable|boolean',
            'facebook_client_id' => 'nullable|string|max:255',
            'facebook_client_secret' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update Google settings
        SocialLoginSetting::updateOrCreate(
            ['provider' => 'google'],
            [
                'client_id' => $request->google_client_id,
                'client_secret' => $request->google_client_secret,
                'is_enabled' => $request->has('google_enabled'),
                'redirect_url' => url('/auth/google/callback'),
            ]
        );

        // Update Facebook settings
        SocialLoginSetting::updateOrCreate(
            ['provider' => 'facebook'],
            [
                'client_id' => $request->facebook_client_id,
                'client_secret' => $request->facebook_client_secret,
                'is_enabled' => $request->has('facebook_enabled'),
                'redirect_url' => url('/auth/facebook/callback'),
            ]
        );

        return redirect()->back()->with('success', 'Authentication settings updated successfully!');
    }

    /**
     * Test social login connection
     */
    public function testConnection(Request $request, string $provider)
    {
        $setting = SocialLoginSetting::where('provider', $provider)->first();

        if (!$setting || !$setting->client_id || !$setting->client_secret) {
            return response()->json([
                'success' => false,
                'message' => 'Provider credentials not configured',
            ]);
        }

        // For now, just verify credentials are set
        // In production, you might want to make an actual API call to verify
        return response()->json([
            'success' => true,
            'message' => ucfirst($provider) . ' credentials are configured. Enable the provider to allow social login.',
        ]);
    }
}
