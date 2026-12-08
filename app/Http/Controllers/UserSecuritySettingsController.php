<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use App\Models\UserTwoFactor;
use App\Models\UserLinkedAccount;
use App\Models\UserSocialProfile;
use App\Mail\TwoFactorCode;
use App\Models\UserActivity;
use Illuminate\Support\Facades\DB;

class UserSecuritySettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get 2FA settings
        $emailTwoFactor = $user->getTwoFactorFor('email');
        $smsTwoFactor = $user->getTwoFactorFor('sms');

        // Get password last changed info
        $passwordLastChanged = $user->updated_at->format('d M Y, H:i A');

        // Get linked accounts
        $linkedAccounts = UserLinkedAccount::where('user_id', $user->id)->get()->keyBy('provider');

        // Get social profiles
        $socialProfiles = UserSocialProfile::where('user_id', $user->id)->first();

        return view('security-settings', compact(
            'user',
            'emailTwoFactor',
            'smsTwoFactor',
            'passwordLastChanged',
            'linkedAccounts',
            'socialProfiles'
        ));
    }

    // Password Change Methods
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Current password is incorrect'], 400);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json(['success' => true, 'message' => 'Password changed successfully']);
    }

    // Two-Factor Authentication Methods
    public function sendTwoFactorCode(Request $request, $type)
    {
        if ($type === 'email') {
            $request->validate(['identifier' => 'required|email']);
        } else {
            $request->validate(['identifier' => 'required|string']);
        }

        $user = Auth::user();
        $identifier = $request->identifier;

        // Generate 6-digit code
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store in session temporarily
        session(['2fa_code_' . $type => [
            'code' => Hash::make($code),
            'identifier' => $identifier,
            'expires' => now()->addMinutes(10)
        ]]);

        if ($type === 'email') {
            try {
                Mail::to($identifier)->send(new TwoFactorCode($code));
                return response()->json(['success' => true, 'message' => 'Verification code sent to your email']);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Failed to send email: ' . $e->getMessage()], 500);
            }
        } elseif ($type === 'sms') {
            // SMS integration (Twilio, etc.)
            // For now, return the code for testing
            return response()->json(['success' => true, 'message' => 'Code sent to your phone', 'debug_code' => $code]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid type'], 400);
    }

    public function verifyTwoFactorCode(Request $request, $type)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();
        $sessionKey = '2fa_code_' . $type;
        $sessionData = session($sessionKey);

        if (!$sessionData || now()->greaterThan($sessionData['expires'])) {
            return response()->json(['success' => false, 'message' => 'Code expired. Please request a new one.'], 400);
        }

        if (!Hash::check($request->code, $sessionData['code'])) {
            return response()->json(['success' => false, 'message' => 'Invalid code'], 400);
        }

        // Enable 2FA
        UserTwoFactor::updateOrCreate(
            ['user_id' => $user->id, 'type' => $type],
            [
                'identifier' => $sessionData['identifier'],
                'enabled' => true,
                'verified_at' => now(),
                'backup_codes' => $this->generateBackupCodes(),
            ]
        );

        session()->forget($sessionKey);

        return response()->json(['success' => true, 'message' => 'Two-factor authentication enabled successfully']);
    }

    public function toggleTwoFactor($type)
    {
        $user = Auth::user();
        $twoFactor = $user->getTwoFactorFor($type);

        if ($twoFactor && $twoFactor->isEnabled()) {
            $twoFactor->update(['enabled' => false, 'verified_at' => null]);
            return response()->json(['success' => true, 'message' => 'Two-factor authentication disabled']);
        }

        return response()->json(['success' => false, 'message' => 'Please verify your email/phone first'], 400);
    }

    public function disableTwoFactor($type)
    {
        $user = Auth::user();

        UserTwoFactor::where('user_id', $user->id)
            ->where('type', $type)
            ->update(['enabled' => false, 'verified_at' => null]);

        return response()->json(['success' => true, 'message' => 'Two-factor authentication disabled']);
    }

    // Linked Account Methods
    public function connectLinkedAccount(Request $request, $provider)
    {
        $validProviders = ['google', 'google_calendar', 'google_maps', 'facebook', 'twitter', 'instagram'];
        
        if (!in_array($provider, $validProviders)) {
            return response()->json(['success' => false, 'message' => 'Invalid provider'], 400);
        }

        $user = Auth::user();

        // For OAuth-based providers, redirect to OAuth flow
        if (in_array($provider, ['google', 'facebook', 'twitter', 'instagram'])) {
            // Store intent in session for callback
            session(['link_account_provider' => $provider]);
            return response()->json([
                'success' => true,
                'redirect' => route('social.redirect', ['provider' => $provider])
            ]);
        }

        // For API-based connections (like Google Calendar/Maps)
        UserLinkedAccount::updateOrCreate(
            ['user_id' => $user->id, 'provider' => $provider],
            [
                'connected' => true,
                'connected_at' => now(),
            ]
        );

        return response()->json(['success' => true, 'message' => ucfirst(str_replace('_', ' ', $provider)) . ' connected successfully']);
    }

    public function disconnectLinkedAccount($provider)
    {
        $user = Auth::user();

        UserLinkedAccount::where('user_id', $user->id)
            ->where('provider', $provider)
            ->delete();

        return response()->json(['success' => true, 'message' => ucfirst(str_replace('_', ' ', $provider)) . ' disconnected']);
    }

    // Social Media Profile Methods
    public function updateSocialProfiles(Request $request)
    {
        $request->validate([
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'instagram' => 'nullable|url',
            'youtube' => 'nullable|url',
            'linkedin' => 'nullable|url',
        ]);

        $user = Auth::user();

        UserSocialProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'instagram' => $request->instagram,
                'youtube' => $request->youtube,
                'linkedin' => $request->linkedin,
            ]
        );

        return response()->json(['success' => true, 'message' => 'Social profiles updated successfully']);
    }

    // Phone Verification Methods
    public function sendPhoneVerificationCode(Request $request)
    {
        $request->validate(['phone' => 'required|string']);

        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        session(['phone_verification' => [
            'code' => Hash::make($code),
            'phone' => $request->phone,
            'expires' => now()->addMinutes(10)
        ]]);

        // SMS integration would go here
        return response()->json(['success' => true, 'message' => 'Code sent to your phone', 'debug_code' => $code]);
    }

    public function verifyPhoneNumber(Request $request)
    {
        $request->validate(['code' => 'required|string|size:6']);

        $sessionData = session('phone_verification');

        if (!$sessionData || now()->greaterThan($sessionData['expires'])) {
            return response()->json(['success' => false, 'message' => 'Code expired'], 400);
        }

        if (!Hash::check($request->code, $sessionData['code'])) {
            return response()->json(['success' => false, 'message' => 'Invalid code'], 400);
        }

        $user = Auth::user();
        $user->phone = $sessionData['phone'];
        $user->phone_verified_at = now();
        $user->save();

        session()->forget('phone_verification');

        return response()->json(['success' => true, 'message' => 'Phone number verified']);
    }

    public function removePhoneNumber()
    {
        $user = Auth::user();
        $user->phone = null;
        $user->phone_verified_at = null;
        $user->save();

        return response()->json(['success' => true, 'message' => 'Phone number removed']);
    }

    // Email Verification Methods
    public function sendEmailVerificationCode(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        session(['email_change_verification' => [
            'code' => Hash::make($code),
            'email' => $request->email,
            'expires' => now()->addMinutes(10)
        ]]);

        try {
            Mail::to($request->email)->send(new TwoFactorCode($code));
            return response()->json(['success' => true, 'message' => 'Code sent to your email']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to send email'], 500);
        }
    }

    public function verifyEmailChange(Request $request)
    {
        $request->validate(['code' => 'required|string|size:6']);

        $sessionData = session('email_change_verification');

        if (!$sessionData || now()->greaterThan($sessionData['expires'])) {
            return response()->json(['success' => false, 'message' => 'Code expired'], 400);
        }

        if (!Hash::check($request->code, $sessionData['code'])) {
            return response()->json(['success' => false, 'message' => 'Invalid code'], 400);
        }

        $user = Auth::user();
        $user->email = $sessionData['email'];
        $user->email_verified_at = now();
        $user->save();

        session()->forget('email_change_verification');

        return response()->json(['success' => true, 'message' => 'Email updated and verified']);
    }

    // Helper Methods
    private function generateBackupCodes()
    {
        $codes = [];
        for ($i = 0; $i < 10; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(4)));
        }
        return json_encode($codes);
    }

    // Device Management Methods
    public function getDevices()
    {
        $user = Auth::user();
        $currentSessionId = session()->getId();

        $sessions = DB::table('sessions')
            ->where('user_id', $user->id)
            ->orderBy('last_activity', 'desc')
            ->get()
            ->map(function ($session) use ($currentSessionId) {
                $agent = new \Jenssegers\Agent\Agent();
                $agent->setUserAgent($session->user_agent);

                return [
                    'id' => $session->id,
                    'ip_address' => $session->ip_address,
                    'browser' => $agent->browser() ?: 'Unknown',
                    'platform' => $agent->platform() ?: 'Unknown',
                    'device' => $agent->isDesktop() ? 'Desktop' : ($agent->isMobile() ? 'Mobile' : ($agent->isTablet() ? 'Tablet' : 'Unknown')),
                    'last_activity' => \Carbon\Carbon::createFromTimestamp($session->last_activity)->diffForHumans(),
                    'last_activity_raw' => $session->last_activity,
                    'is_current' => $session->id === $currentSessionId,
                ];
            });

        return response()->json(['success' => true, 'devices' => $sessions]);
    }

    public function revokeDevice($deviceId)
    {
        $user = Auth::user();
        $currentSessionId = session()->getId();

        if ($deviceId === $currentSessionId) {
            return response()->json(['success' => false, 'message' => 'Cannot revoke current session'], 400);
        }

        $deleted = DB::table('sessions')
            ->where('id', $deviceId)
            ->where('user_id', $user->id)
            ->delete();

        if ($deleted) {
            UserActivity::log('device_revoked', 'Logged out from another device');
            return response()->json(['success' => true, 'message' => 'Device logged out successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Session not found'], 404);
    }

    public function revokeAllDevices()
    {
        $user = Auth::user();
        $currentSessionId = session()->getId();

        DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', '!=', $currentSessionId)
            ->delete();

        UserActivity::log('all_devices_revoked', 'Logged out from all other devices');

        return response()->json(['success' => true, 'message' => 'All other devices logged out']);
    }

    // Account Activity Methods
    public function getAccountActivity()
    {
        $user = Auth::user();

        $activities = UserActivity::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'action' => $activity->action,
                    'description' => $activity->description,
                    'ip_address' => $activity->ip_address,
                    'created_at' => $activity->created_at->format('M d, Y H:i'),
                    'time_ago' => $activity->created_at->diffForHumans(),
                ];
            });

        return response()->json(['success' => true, 'activities' => $activities]);
    }

    // Delete Account Methods
    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required',
            'confirmation' => 'required|in:DELETE',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Password is incorrect'], 400);
        }

        // Log the deletion
        UserActivity::log('account_deleted', 'User initiated account deletion');

        // Clear all sessions
        DB::table('sessions')->where('user_id', $user->id)->delete();

        // Delete user
        $user->delete();

        return response()->json(['success' => true, 'message' => 'Account deleted successfully', 'redirect' => url('/')]);
    }
}
