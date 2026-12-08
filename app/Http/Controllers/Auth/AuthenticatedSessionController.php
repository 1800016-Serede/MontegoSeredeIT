<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse|JsonResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Determine redirect URL based on user role (use url() for proper base path)
        $redirectUrl = route('dashboard');
        
        // Check if user is admin (legacy support)
        if ($user->is_admin) {
            $redirectUrl = url('/admin-dashboard');
        } elseif ($user->role) {
            // Check user role for redirection
            switch ($user->role->name) {
                case 'super_admin':
                case 'admin':
                    $redirectUrl = url('/admin-dashboard');
                    break;
                case 'agent':
                    $redirectUrl = url('/agent-dashboard');
                    break;
                case 'customer':
                default:
                    $redirectUrl = route('dashboard');
                    break;
            }
        }

        // Return JSON for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Login successful!',
                'redirect' => $redirectUrl
            ]);
        }

        // Regular redirect for form submissions
        return redirect()->intended($redirectUrl);
    }

    /**
     * Handle AJAX login request (always returns JSON)
     */
    public function ajaxLogin(Request $request): JsonResponse
    {
        // Validate the request
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Find user
        $user = \App\Models\User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'The provided email address is incorrect.',
                'errors' => ['email' => ['The provided email address is incorrect.']]
            ], 422);
        }

        // Check password
        if (!\Illuminate\Support\Facades\Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'The provided password is incorrect.',
                'errors' => ['password' => ['The provided password is incorrect.']]
            ], 422);
        }

        // Login successful
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Determine redirect URL based on user role
        $redirectUrl = url('/dashboard');
        
        if ($user->is_admin) {
            $redirectUrl = url('/admin-dashboard');
        } elseif ($user->role) {
            switch ($user->role->name) {
                case 'super_admin':
                case 'admin':
                    $redirectUrl = url('/admin-dashboard');
                    break;
                case 'agent':
                    $redirectUrl = url('/agent-dashboard');
                    break;
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Login successful!',
            'redirect' => $redirectUrl
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
