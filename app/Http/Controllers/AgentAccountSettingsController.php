<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\UserTwoFactor;
use App\Models\UserLinkedAccount;
use App\Models\UserSocialProfile;
use App\Models\SocialLoginSetting;
use App\Mail\TwoFactorCode;

class AgentAccountSettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $agent = \App\Models\Agent::where('user_id', $user->id)->first();

        // Get 2FA settings
        $emailTwoFactor = $user->getTwoFactorFor('email');
        $smsTwoFactor = $user->getTwoFactorFor('sms');

        // Get linked accounts
        $linkedAccounts = $user->linkedAccounts()->get()->keyBy('provider');

        // Get social profiles as object for easy access in blade
        $socialProfilesCollection = $user->socialProfiles()->get()->keyBy('platform');
        $socialProfiles = (object) [
            'facebook' => $socialProfilesCollection->get('facebook')?->url ?? '',
            'twitter' => $socialProfilesCollection->get('twitter')?->url ?? '',
            'instagram' => $socialProfilesCollection->get('instagram')?->url ?? '',
            'linkedin' => $socialProfilesCollection->get('linkedin')?->url ?? '',
        ];

        // Get enabled social login providers for linking
        $socialLoginProviders = SocialLoginSetting::where('is_enabled', true)
            ->whereNotNull('client_id')
            ->whereNotNull('client_secret')
            ->get();

        return view('agent-account-settings', compact(
            'user',
            'agent',
            'emailTwoFactor',
            'smsTwoFactor',
            'linkedAccounts',
            'socialProfiles',
            'socialLoginProviders'
        ));
    }

    // Two-Factor Authentication Methods
    public function sendTwoFactorCode(Request $request, $type)
    {
        $request->validate([
            'identifier' => 'required',
        ]);

        $user = Auth::user();
        $identifier = $request->identifier;

        // Generate 6-digit code
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store in database temporarily
        UserTwoFactor::updateOrCreate(
            ['user_id' => $user->id, 'type' => $type],
            [
                'identifier' => $identifier,
                'secret' => Hash::make($code),
                'enabled' => false,
                'verified_at' => null,
            ]
        );

        // Store expiry in session
        session(['2fa_expires_' . $type => now()->addMinutes(10)]);

        if ($type === 'email') {
            try {
                Mail::to($identifier)->send(new TwoFactorCode($code));
                return response()->json(['success' => true, 'message' => 'Verification code sent to your email']);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Failed to send email: ' . $e->getMessage()], 500);
            }
        } elseif ($type === 'sms') {
            // For SMS, you'd integrate with an SMS service like Twilio
            // For demo purposes, return the code (remove in production)
            return response()->json([
                'success' => true, 
                'message' => 'Verification code sent to your phone',
                'debug_code' => app()->environment('local') ? $code : null
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid verification type'], 400);
    }

    public function verifyTwoFactorCode(Request $request, $type)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();
        $twoFactor = $user->getTwoFactorFor($type);

        if (!$twoFactor || !$twoFactor->secret) {
            return response()->json(['success' => false, 'message' => 'Please request a code first'], 400);
        }

        $expiresAt = session('2fa_expires_' . $type);
        if (!$expiresAt || now()->greaterThan($expiresAt)) {
            return response()->json(['success' => false, 'message' => 'Code has expired. Please request a new one.'], 400);
        }

        if (!Hash::check($request->code, $twoFactor->secret)) {
            return response()->json(['success' => false, 'message' => 'Invalid verification code'], 400);
        }

        // Enable 2FA
        $twoFactor->update([
            'enabled' => true,
            'verified_at' => now(),
            'backup_codes' => $this->generateBackupCodes(),
        ]);

        session()->forget('2fa_expires_' . $type);

        return response()->json([
            'success' => true, 
            'message' => 'Two-factor authentication enabled successfully',
            'backup_codes' => $twoFactor->backup_codes
        ]);
    }

    public function disableTwoFactor(Request $request, $type)
    {
        $user = Auth::user();

        UserTwoFactor::where('user_id', $user->id)
            ->where('type', $type)
            ->update(['enabled' => false, 'verified_at' => null]);

        return response()->json(['success' => true, 'message' => 'Two-factor authentication disabled']);
    }

    // Linked Accounts Methods
    public function connectLinkedAccount(Request $request, $provider)
    {
        // Validate provider is supported
        $validProviders = ['google', 'google_calendar', 'google_maps', 'facebook'];
        if (!in_array($provider, $validProviders)) {
            return response()->json(['success' => false, 'message' => 'Invalid provider'], 400);
        }

        $user = Auth::user();

        // For OAuth providers (Google, Facebook), redirect to OAuth flow
        if (in_array($provider, ['google', 'facebook'])) {
            $socialSetting = SocialLoginSetting::where('provider', $provider)
                ->where('is_enabled', true)
                ->first();

            if (!$socialSetting) {
                return response()->json([
                    'success' => false, 
                    'message' => ucfirst($provider) . ' login is not enabled. Please contact administrator.'
                ], 400);
            }

            // Store that we want to link (not login) after OAuth
            session(['social_link_mode' => true, 'social_link_provider' => $provider]);

            return response()->json([
                'success' => true,
                'redirect' => route('social.redirect', $provider)
            ]);
        }

        // For other providers like Google Calendar, Maps - just mark as connected for now
        UserLinkedAccount::updateOrCreate(
            ['user_id' => $user->id, 'provider' => $provider],
            [
                'connected' => true,
                'name' => $user->name,
                'email' => $user->email,
            ]
        );

        return response()->json([
            'success' => true, 
            'message' => ucfirst(str_replace('_', ' ', $provider)) . ' connected successfully'
        ]);
    }

    public function disconnectLinkedAccount($provider)
    {
        $user = Auth::user();

        UserLinkedAccount::where('user_id', $user->id)
            ->where('provider', $provider)
            ->update([
                'connected' => false,
                'access_token' => null,
                'refresh_token' => null,
                'token_expires_at' => null,
            ]);

        return response()->json([
            'success' => true, 
            'message' => ucfirst(str_replace('_', ' ', $provider)) . ' disconnected'
        ]);
    }

    // Social Media Profiles Methods
    public function updateSocialProfiles(Request $request)
    {
        $user = Auth::user();

        $platforms = ['facebook', 'twitter', 'instagram', 'youtube', 'linkedin', 'tiktok'];

        foreach ($platforms as $platform) {
            $profileUrl = $request->input($platform);

            if ($profileUrl) {
                UserSocialProfile::updateOrCreate(
                    ['user_id' => $user->id, 'platform' => $platform],
                    [
                        'profile_url' => $profileUrl,
                        'profile_id' => $this->extractProfileId($platform, $profileUrl),
                        'verified' => false,
                    ]
                );
            } else {
                UserSocialProfile::where('user_id', $user->id)
                    ->where('platform', $platform)
                    ->delete();
            }
        }

        return redirect()->back()->with('success', 'Social media profiles updated successfully');
    }

    // Helper Methods
    private function generateBackupCodes()
    {
        $codes = [];
        for ($i = 0; $i < 10; $i++) {
            $codes[] = strtoupper(Str::random(8));
        }
        return $codes;
    }

    private function extractProfileId($platform, $url)
    {
        $patterns = [
            'facebook' => '/facebook\.com\/([^\/\?]+)/',
            'twitter' => '/(?:twitter|x)\.com\/([^\/\?]+)/',
            'instagram' => '/instagram\.com\/([^\/\?]+)/',
            'youtube' => '/youtube\.com\/(?:@|channel\/|user\/)([^\/\?]+)/',
            'linkedin' => '/linkedin\.com\/in\/([^\/\?]+)/',
            'tiktok' => '/tiktok\.com\/@([^\/\?]+)/',
        ];

        if (isset($patterns[$platform]) && preg_match($patterns[$platform], $url, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
