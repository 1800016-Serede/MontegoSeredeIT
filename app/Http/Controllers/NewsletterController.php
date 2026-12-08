<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NewsletterController extends Controller
{
    /**
     * Subscribe to newsletter
     */
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:50',
            'interest' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please enter a valid email address.',
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $email = strtolower(trim($request->email));
        
        // Check if already subscribed
        $existing = NewsletterSubscriber::where('email', $email)->first();
        
        if ($existing) {
            // If they unsubscribed before, reactivate
            if ($existing->unsubscribed_at) {
                $existing->update([
                    'is_active' => true,
                    'unsubscribed_at' => null,
                    'source' => $request->source ?? $existing->source,
                    'interest' => $request->interest ?? $existing->interest,
                ]);
                
                $message = 'Welcome back! You have been re-subscribed to our newsletter.';
            } else {
                // Already subscribed and active
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'You are already subscribed to our newsletter!',
                        'already_subscribed' => true
                    ]);
                }
                return back()->with('info', 'You are already subscribed to our newsletter!');
            }
        } else {
            // Create new subscriber
            $subscriber = NewsletterSubscriber::create([
                'email' => $email,
                'name' => $request->name,
                'source' => $request->source ?? 'website',
                'interest' => $request->interest ?? 'general',
                'verification_token' => NewsletterSubscriber::generateVerificationToken(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            
            $message = 'Thank you for subscribing! We\'ll notify you when we launch.';
            
            // Optionally send verification email here
            // $this->sendVerificationEmail($subscriber);
        }

        Log::info('Newsletter subscription', [
            'email' => $email,
            'source' => $request->source ?? 'website',
            'interest' => $request->interest ?? 'general',
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Unsubscribe from newsletter
     */
    public function unsubscribe(Request $request, $token = null)
    {
        $email = $request->email;
        
        if ($token) {
            $subscriber = NewsletterSubscriber::where('verification_token', $token)->first();
        } elseif ($email) {
            $subscriber = NewsletterSubscriber::where('email', strtolower(trim($email)))->first();
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid request'], 400);
        }

        if (!$subscriber) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Subscription not found.'
                ], 404);
            }
            return back()->with('error', 'Subscription not found.');
        }

        $subscriber->update([
            'is_active' => false,
            'unsubscribed_at' => now(),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'You have been successfully unsubscribed.'
            ]);
        }

        return view('newsletter.unsubscribed');
    }

    /**
     * Verify email subscription
     */
    public function verify($token)
    {
        $subscriber = NewsletterSubscriber::where('verification_token', $token)
            ->where('is_verified', false)
            ->first();

        if (!$subscriber) {
            return redirect('/')->with('error', 'Invalid or expired verification link.');
        }

        $subscriber->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        return redirect('/')->with('success', 'Your email has been verified. Thank you for subscribing!');
    }

    /**
     * Send verification email (optional)
     */
    protected function sendVerificationEmail(NewsletterSubscriber $subscriber)
    {
        try {
            // You can implement email sending here
            // Mail::to($subscriber->email)->send(new NewsletterVerification($subscriber));
        } catch (\Exception $e) {
            Log::error('Failed to send newsletter verification email', [
                'email' => $subscriber->email,
                'error' => $e->getMessage()
            ]);
        }
    }
}
