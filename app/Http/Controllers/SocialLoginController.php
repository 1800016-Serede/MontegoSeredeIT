<?php

namespace App\Http\Controllers;

use App\Models\SocialLoginSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialLoginController extends Controller
{
    /**
     * Supported providers
     */
    protected array $supportedProviders = ['google', 'facebook'];

    /**
     * Redirect to provider for authentication
     */
    public function redirect(string $provider)
    {
        // Validate provider
        if (!in_array($provider, $this->supportedProviders)) {
            return redirect()->route('login')
                ->with('error', 'Invalid login provider.');
        }

        // Check if provider is enabled
        $setting = SocialLoginSetting::where('provider', $provider)->first();
        
        if (!$setting || !$setting->is_enabled || !$setting->client_id || !$setting->client_secret) {
            return redirect()->route('login')
                ->with('error', ucfirst($provider) . ' login is not configured.');
        }

        // Configure Socialite dynamically
        $this->configureSocialite($setting);

        try {
            return Socialite::driver($provider)->redirect();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Unable to connect to ' . ucfirst($provider) . '. Please try again.');
        }
    }

    /**
     * Handle callback from provider
     */
    public function callback(string $provider)
    {
        // Validate provider
        if (!in_array($provider, $this->supportedProviders)) {
            return redirect()->route('login')
                ->with('error', 'Invalid login provider.');
        }

        // Check if provider is enabled
        $setting = SocialLoginSetting::where('provider', $provider)->first();
        
        if (!$setting || !$setting->is_enabled) {
            return redirect()->route('login')
                ->with('error', ucfirst($provider) . ' login is not available.');
        }

        // Configure Socialite dynamically
        $this->configureSocialite($setting);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Authentication failed. Please try again.');
        }

        // Check if user exists by email
        $user = User::where('email', $socialUser->getEmail())->first();

        if ($user) {
            // Update user's social login info
            $user->update([
                'social_provider' => $provider,
                'social_id' => $socialUser->getId(),
                'avatar' => $socialUser->getAvatar() ?? $user->avatar,
            ]);
        } else {
            // Create new user
            $user = User::create([
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'User',
                'email' => $socialUser->getEmail(),
                'password' => Hash::make(Str::random(24)), // Random password for social users
                'social_provider' => $provider,
                'social_id' => $socialUser->getId(),
                'avatar' => $socialUser->getAvatar(),
                'email_verified_at' => now(), // Consider email verified via social login
            ]);
        }

        // Log the user in
        Auth::login($user, true);

        // Redirect based on user role
        if ($user->role === 'admin') {
            return redirect()->intended('/admin-dashboard');
        }

        return redirect()->intended('/user-dashboard');
    }

    /**
     * Configure Socialite with database settings
     */
    protected function configureSocialite(SocialLoginSetting $setting): void
    {
        config([
            "services.{$setting->provider}.client_id" => $setting->client_id,
            "services.{$setting->provider}.client_secret" => $setting->client_secret,
            "services.{$setting->provider}.redirect" => $setting->redirect_url ?: url("/auth/{$setting->provider}/callback"),
        ]);
    }
}
