<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\AgentPlan;
use App\Models\AgentSubscription;
use App\Models\AgentWallet;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;

class AgentSubscriptionController extends Controller
{
    /**
     * Get the current authenticated agent
     */
    protected function getCurrentAgent()
    {
        return Agent::where('user_id', Auth::id())->first();
    }

    /**
     * Display pricing/plans page for agents
     */
    public function plans()
    {
        $plans = AgentPlan::active()->ordered()->get();
        $agent = $this->getCurrentAgent();
        $currentSubscription = $agent?->activeSubscription;
        
        return view('agent-subscription-plans', compact('plans', 'agent', 'currentSubscription'));
    }

    /**
     * Show subscription checkout page
     */
    public function checkout(AgentPlan $plan)
    {
        $agent = $this->getCurrentAgent();
        
        if (!$agent) {
            return redirect()->route('agent.login')->with('error', 'Please login to subscribe');
        }

        $wallet = AgentWallet::getOrCreateForAgent($agent->id);
        $billingCycle = request('cycle', 'monthly');
        $price = $billingCycle === 'yearly' ? $plan->yearly_price : $plan->monthly_price;

        return view('agent-subscription-checkout', compact('plan', 'agent', 'wallet', 'billingCycle', 'price'));
    }

    /**
     * Process subscription with selected payment method
     */
    public function subscribe(Request $request, AgentPlan $plan)
    {
        $agent = $this->getCurrentAgent();
        
        if (!$agent) {
            return response()->json(['error' => 'Please login to subscribe'], 401);
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:wallet,mpesa,card,pesapal',
            'billing_cycle' => 'required|in:monthly,yearly',
            'phone' => 'required_if:payment_method,mpesa|nullable|string',
        ]);

        $billingCycle = $validated['billing_cycle'];
        $price = $billingCycle === 'yearly' ? $plan->yearly_price : $plan->monthly_price;
        $paymentMethod = $validated['payment_method'];

        // Handle free plan
        if ($plan->is_free || $price <= 0) {
            return $this->activateSubscription($agent, $plan, $billingCycle, 'free', []);
        }

        // Handle wallet payment
        if ($paymentMethod === 'wallet') {
            return $this->payWithWallet($agent, $plan, $billingCycle, $price);
        }

        // Handle M-Pesa STK Push
        if ($paymentMethod === 'mpesa') {
            return $this->initiateMpesaPayment($agent, $plan, $billingCycle, $price, $validated['phone']);
        }

        // Handle card payment via Stripe
        if ($paymentMethod === 'card') {
            return $this->initiateStripePayment($agent, $plan, $billingCycle, $price);
        }

        // Handle Pesapal
        if ($paymentMethod === 'pesapal') {
            return $this->initiatePesapalPayment($agent, $plan, $billingCycle, $price);
        }

        return response()->json(['error' => 'Invalid payment method'], 400);
    }

    /**
     * Pay for subscription using wallet balance
     */
    protected function payWithWallet(Agent $agent, AgentPlan $plan, string $billingCycle, float $price)
    {
        $wallet = AgentWallet::getOrCreateForAgent($agent->id);

        if (!$wallet->canPay($price)) {
            return response()->json([
                'error' => 'Insufficient wallet balance',
                'balance' => $wallet->balance,
                'required' => $price,
                'shortfall' => $price - $wallet->balance,
            ], 400);
        }

        // Debit wallet
        $transaction = $wallet->debit(
            $price,
            "Subscription to {$plan->name} ({$billingCycle})",
            'subscription_fee',
            ['plan_id' => $plan->id, 'billing_cycle' => $billingCycle]
        );

        return $this->activateSubscription($agent, $plan, $billingCycle, 'wallet', [
            'transaction_id' => $transaction->id,
        ]);
    }

    /**
     * Initiate M-Pesa STK Push for subscription
     */
    protected function initiateMpesaPayment(Agent $agent, AgentPlan $plan, string $billingCycle, float $price, string $phone)
    {
        $consumerKey = env('MPESA_CONSUMER_KEY');
        $consumerSecret = env('MPESA_CONSUMER_SECRET');
        $shortcode = env('MPESA_SHORTCODE');
        $passkey = env('MPESA_PASSKEY');
        $env = env('MPESA_ENVIRONMENT', 'sandbox');

        if (empty($consumerKey) || empty($consumerSecret) || empty($shortcode) || empty($passkey)) {
            return response()->json(['error' => 'M-Pesa not configured'], 500);
        }

        // Format phone number
        $phone = preg_replace('/^0/', '254', preg_replace('/^\+/', '', $phone));
        if (!preg_match('/^254\d{9}$/', $phone)) {
            return response()->json(['error' => 'Invalid phone number format. Use 07XXXXXXXX or 254XXXXXXXXX'], 400);
        }

        $base = $env === 'production' ? 'https://api.safaricom.co.ke' : 'https://sandbox.safaricom.co.ke';
        
        // SSL verification: disable in development if needed (common XAMPP issue)
        $sslVerify = app()->environment('production') ? true : env('MPESA_SSL_VERIFY', false);

        try {
            $g = new Client(['verify' => $sslVerify]);

            // Get access token
            $tokenResp = $g->get($base . '/oauth/v1/generate?grant_type=client_credentials', [
                'auth' => [$consumerKey, $consumerSecret]
            ]);
            $tokenData = json_decode((string) $tokenResp->getBody(), true);
            $accessToken = $tokenData['access_token'] ?? null;

            if (!$accessToken) {
                return response()->json(['error' => 'Unable to obtain M-Pesa access token'], 500);
            }

            $timestamp = date('YmdHis');
            $password = base64_encode($shortcode . $passkey . $timestamp);

            // Create pending subscription record
            $subscription = AgentSubscription::create([
                'agent_id' => $agent->id,
                'agent_plan_id' => $plan->id,
                'billing_cycle' => $billingCycle,
                'price' => $price,
                'currency' => $plan->currency,
                'status' => 'pending',
                'payment_method' => 'mpesa',
            ]);

            // Use configured callback URL (must be publicly accessible HTTPS)
            $callbackUrl = env('MPESA_CALLBACK_URL');
            if (empty($callbackUrl) || str_contains($callbackUrl, 'localhost') || str_contains($callbackUrl, '127.0.0.1')) {
                $callbackUrl = 'https://mydomain.com/api/agent/subscription/mpesa-callback';
            } else {
                // Append subscription callback path if base URL provided
                $callbackUrl = rtrim($callbackUrl, '/');
                if (!str_contains($callbackUrl, 'subscription')) {
                    $callbackUrl = str_replace('/wallet/', '/subscription/', $callbackUrl);
                    if (!str_contains($callbackUrl, 'mpesa-callback')) {
                        $callbackUrl = preg_replace('/\/api\/agent\/.*$/', '/api/agent/subscription/mpesa-callback', $callbackUrl);
                    }
                }
            }
            
            // Get business name for M-Pesa display (max 12 chars for AccountReference)
            $businessName = \App\Models\Setting::getValue('company_name', config('app.name', 'Milestour'));
            $shortBusinessName = substr(preg_replace('/[^A-Za-z0-9]/', '', $businessName), 0, 12);
            
            // AccountReference shows on phone - use business name
            $accountRef = $shortBusinessName;
            // TransactionDesc - descriptive text about the payment
            $transactionDesc = $plan->name . ' ' . ucfirst($billingCycle);

            $stkPayload = [
                'BusinessShortCode' => $shortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => (int) $price,
                'PartyA' => $phone,
                'PartyB' => $shortcode,
                'PhoneNumber' => $phone,
                'CallBackURL' => $callbackUrl,
                'AccountReference' => $accountRef,
                'TransactionDesc' => $transactionDesc,
            ];

            $resp = $g->post($base . '/mpesa/stkpush/v1/processrequest', [
                'headers' => ['Authorization' => 'Bearer ' . $accessToken],
                'json' => $stkPayload,
            ]);

            $result = json_decode((string) $resp->getBody(), true);
            $respCode = $result['ResponseCode'] ?? '1';

            if ($respCode === '0') {
                // Store checkout request ID
                $subscription->update([
                    'mpesa_subscription_id' => $result['CheckoutRequestID'],
                ]);

                return response()->json([
                    'success' => true,
                    'subscription_id' => $subscription->id,
                    'checkout_request_id' => $result['CheckoutRequestID'],
                ]);
            }

            $subscription->update(['status' => 'failed']);
            Log::error('M-Pesa STK Push failed for subscription', ['response' => $result]);
            return response()->json(['error' => $result['errorMessage'] ?? $result['ResponseDescription'] ?? 'Failed to initiate payment'], 500);

        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $errorBody = $e->hasResponse() ? (string) $e->getResponse()->getBody() : '';
            Log::error('M-Pesa subscription request failed', [
                'message' => $e->getMessage(),
                'response' => $errorBody,
            ]);
            $errorMsg = 'M-Pesa service unavailable';
            if ($errorBody) {
                $decoded = json_decode($errorBody, true);
                $errorMsg .= ': ' . ($decoded['errorMessage'] ?? 'Request failed');
            }
            return response()->json(['error' => $errorMsg], 500);
        } catch (\Exception $e) {
            Log::error('M-Pesa subscription payment failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Payment initiation failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Check subscription payment status
     */
    public function checkSubscriptionStatus(Request $request)
    {
        $agent = $this->getCurrentAgent();
        if (!$agent) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $checkoutRequestId = $request->input('checkout_request_id');
        $subscriptionId = $request->input('subscription_id');
        
        if (!$checkoutRequestId && !$subscriptionId) {
            return response()->json(['error' => 'Missing checkout_request_id or subscription_id'], 400);
        }

        $query = AgentSubscription::where('agent_id', $agent->id);
        if ($checkoutRequestId) {
            $query->where('mpesa_subscription_id', $checkoutRequestId);
        } else {
            $query->where('id', $subscriptionId);
        }
        
        $subscription = $query->first();

        if (!$subscription) {
            return response()->json(['error' => 'Subscription not found'], 404);
        }

        return response()->json([
            'status' => $subscription->status,
            'plan_name' => $subscription->plan->name ?? 'Unknown',
            'amount' => $subscription->price,
            'billing_cycle' => $subscription->billing_cycle,
            'receipt' => $subscription->mpesa_receipt_number ?? null,
        ]);
    }

    /**
     * Handle M-Pesa callback for subscription
     */
    public function mpesaCallback(Request $request)
    {
        Log::info('Agent Subscription M-Pesa Callback', ['payload' => $request->all()]);

        $payload = $request->all();
        $stk = $payload['Body']['stkCallback'] ?? null;

        if (!$stk) {
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Invalid payload']);
        }

        $resultCode = $stk['ResultCode'] ?? 1;
        $checkoutRequestID = $stk['CheckoutRequestID'] ?? null;

        $subscription = AgentSubscription::where('mpesa_subscription_id', $checkoutRequestID)->first();

        if (!$subscription) {
            Log::warning('No subscription found for CheckoutRequestID: ' . $checkoutRequestID);
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        if ($resultCode == 0) {
            // Payment successful
            $meta = collect($stk['CallbackMetadata']['Item'] ?? []);
            $receiptNumber = $meta->firstWhere('Name', 'MpesaReceiptNumber')['Value'] ?? null;
            $amount = $meta->firstWhere('Name', 'Amount')['Value'] ?? $subscription->price;
            $phone = $meta->firstWhere('Name', 'PhoneNumber')['Value'] ?? null;

            // Activate subscription
            $subscription->update([
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => $subscription->billing_cycle === 'yearly' ? now()->addYear() : now()->addMonth(),
            ]);

            // Update agent's current plan
            $subscription->agent->update([
                'current_plan_id' => $subscription->agent_plan_id,
                'subscription_status' => 'active',
                'mpesa_phone_number' => $phone,
            ]);

            // Log wallet transaction for records
            $wallet = AgentWallet::getOrCreateForAgent($subscription->agent_id);
            $wallet->credit($amount, "M-Pesa payment for subscription", 'mpesa_topup', [
                'mpesa_receipt_number' => $receiptNumber,
                'mpesa_phone_number' => $phone,
            ]);
            $wallet->debit($amount, "Subscription to {$subscription->plan->name}", 'subscription_fee', [
                'subscription_id' => $subscription->id,
            ]);

            Log::info("Agent subscription {$subscription->id} activated via M-Pesa");
        } else {
            $subscription->update(['status' => 'failed']);
            Log::warning("Agent subscription {$subscription->id} M-Pesa payment failed: " . ($stk['ResultDesc'] ?? 'Unknown'));
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    /**
     * Initiate Stripe payment for subscription
     */
    protected function initiateStripePayment(Agent $agent, AgentPlan $plan, string $billingCycle, float $price)
    {
        $secret = env('STRIPE_SECRET');
        if (empty($secret) || !class_exists('\\Stripe\\StripeClient')) {
            return response()->json(['error' => 'Card payments not configured'], 500);
        }

        // Create pending subscription
        $subscription = AgentSubscription::create([
            'agent_id' => $agent->id,
            'agent_plan_id' => $plan->id,
            'billing_cycle' => $billingCycle,
            'price' => $price,
            'currency' => $plan->currency,
            'status' => 'pending',
            'payment_method' => 'stripe',
        ]);

        try {
            $stripe = new \Stripe\StripeClient($secret);

            // Convert to cents/smallest unit
            $amountInCents = $plan->currency === 'KES' ? (int)$price : (int)($price * 100);

            $session = $stripe->checkout->sessions->create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => strtolower($plan->currency),
                        'product_data' => ['name' => "{$plan->name} Subscription ({$billingCycle})"],
                        'unit_amount' => $amountInCents,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => url("/agent/subscription/success?subscription_id={$subscription->id}&session_id={CHECKOUT_SESSION_ID}"),
                'cancel_url' => url("/agent/subscription/cancel?subscription_id={$subscription->id}"),
                'metadata' => [
                    'subscription_id' => $subscription->id,
                    'agent_id' => $agent->id,
                    'plan_id' => $plan->id,
                ],
            ]);

            $subscription->update(['stripe_subscription_id' => $session->id]);

            return response()->json([
                'success' => true,
                'redirect_url' => $session->url,
                'session_id' => $session->id,
            ]);

        } catch (\Exception $e) {
            $subscription->update(['status' => 'failed']);
            Log::error('Stripe subscription payment failed: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to create payment session'], 500);
        }
    }

    /**
     * Handle successful Stripe payment redirect
     */
    public function stripeSuccess(Request $request)
    {
        $subscriptionId = $request->get('subscription_id');
        $sessionId = $request->get('session_id');

        $subscription = AgentSubscription::find($subscriptionId);

        if (!$subscription || $subscription->stripe_subscription_id !== $sessionId) {
            return redirect()->route('agent.subscription.plans')->with('error', 'Invalid payment session');
        }

        // Verify payment with Stripe
        $secret = env('STRIPE_SECRET');
        if ($secret && class_exists('\\Stripe\\StripeClient')) {
            try {
                $stripe = new \Stripe\StripeClient($secret);
                $session = $stripe->checkout->sessions->retrieve($sessionId);

                if ($session->payment_status === 'paid') {
                    $this->activateSubscriptionRecord($subscription);
                    return redirect()->route('agent.dashboard')->with('success', 'Subscription activated successfully!');
                }
            } catch (\Exception $e) {
                Log::error('Stripe verification failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('agent.subscription.plans')->with('error', 'Payment verification failed');
    }

    /**
     * Handle Stripe payment cancellation
     */
    public function stripeCancel(Request $request)
    {
        $subscriptionId = $request->get('subscription_id');
        $subscription = AgentSubscription::find($subscriptionId);
        
        if ($subscription) {
            $subscription->update(['status' => 'canceled']);
        }

        return redirect()->route('agent.subscription.plans')->with('warning', 'Payment was cancelled');
    }

    /**
     * Initiate Pesapal payment for subscription
     */
    protected function initiatePesapalPayment(Agent $agent, AgentPlan $plan, string $billingCycle, float $price)
    {
        $consumerKey = env('PESAPAL_CONSUMER_KEY');
        $consumerSecret = env('PESAPAL_CONSUMER_SECRET');

        if (empty($consumerKey) || empty($consumerSecret)) {
            return response()->json(['error' => 'Pesapal not configured'], 500);
        }

        // Create pending subscription
        $subscription = AgentSubscription::create([
            'agent_id' => $agent->id,
            'agent_plan_id' => $plan->id,
            'billing_cycle' => $billingCycle,
            'price' => $price,
            'currency' => $plan->currency,
            'status' => 'pending',
            'payment_method' => 'pesapal',
        ]);

        // Pesapal implementation would go here
        // For now, return a placeholder
        return response()->json([
            'success' => true,
            'message' => 'Pesapal integration pending',
            'subscription_id' => $subscription->id,
        ]);
    }

    /**
     * Top up wallet via M-Pesa
     */
    public function topUpWallet(Request $request)
    {
        $agent = $this->getCurrentAgent();

        if (!$agent) {
            return response()->json(['error' => 'Please login'], 401);
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:' . (\App\Models\Setting::getValue('min_topup_amount', 500)),
            'phone' => 'required|string',
        ]);

        $consumerKey = env('MPESA_CONSUMER_KEY');
        $consumerSecret = env('MPESA_CONSUMER_SECRET');
        $shortcode = env('MPESA_SHORTCODE');
        $passkey = env('MPESA_PASSKEY');
        $env = env('MPESA_ENVIRONMENT', 'sandbox');

        if (empty($consumerKey) || empty($consumerSecret) || empty($shortcode) || empty($passkey)) {
            return response()->json(['error' => 'M-Pesa not configured'], 500);
        }

        $phone = preg_replace('/^0/', '254', preg_replace('/^\+/', '', $validated['phone']));
        if (!preg_match('/^254\d{9}$/', $phone)) {
            return response()->json(['error' => 'Invalid phone number'], 400);
        }

        $amount = (int) $validated['amount'];
        $base = $env === 'production' ? 'https://api.safaricom.co.ke' : 'https://sandbox.safaricom.co.ke';

        // SSL verification: disable in development if needed (common XAMPP issue)
        $sslVerify = app()->environment('production') ? true : env('MPESA_SSL_VERIFY', false);

        try {
            $g = new Client(['verify' => $sslVerify]);

            $tokenResp = $g->get($base . '/oauth/v1/generate?grant_type=client_credentials', [
                'auth' => [$consumerKey, $consumerSecret]
            ]);
            $tokenData = json_decode((string) $tokenResp->getBody(), true);
            $accessToken = $tokenData['access_token'] ?? null;

            if (!$accessToken) {
                return response()->json(['error' => 'Unable to obtain M-Pesa access token'], 500);
            }

            $timestamp = date('YmdHis');
            $password = base64_encode($shortcode . $passkey . $timestamp);

            $wallet = AgentWallet::getOrCreateForAgent($agent->id);
            
            // Get business name for M-Pesa display (max 12 chars for AccountReference)
            $businessName = \App\Models\Setting::getValue('company_name', config('app.name', 'Milestour'));
            $shortBusinessName = substr(preg_replace('/[^A-Za-z0-9]/', '', $businessName), 0, 12);
            
            // AccountReference shows on phone - use business name
            $accountRef = $shortBusinessName;
            // TransactionDesc - descriptive text about the payment
            $transactionDesc = 'Wallet Topup';
            
            // Use configured callback URL (must be publicly accessible HTTPS)
            // For development: use ngrok or similar tunneling service
            $callbackUrl = env('MPESA_CALLBACK_URL', url('/api/agent/wallet/mpesa-callback'));
            if (empty($callbackUrl) || str_contains($callbackUrl, 'localhost') || str_contains($callbackUrl, '127.0.0.1')) {
                // Use Safaricom's test callback URL for sandbox testing
                $callbackUrl = 'https://mydomain.com/api/agent/wallet/mpesa-callback';
            }

            $stkPayload = [
                'BusinessShortCode' => $shortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => $amount,
                'PartyA' => $phone,
                'PartyB' => $shortcode,
                'PhoneNumber' => $phone,
                'CallBackURL' => $callbackUrl,
                'AccountReference' => $accountRef,
                'TransactionDesc' => $transactionDesc,
            ];

            $resp = $g->post($base . '/mpesa/stkpush/v1/processrequest', [
                'headers' => ['Authorization' => 'Bearer ' . $accessToken],
                'json' => $stkPayload,
            ]);

            $result = json_decode((string) $resp->getBody(), true);

            if (($result['ResponseCode'] ?? '1') === '0') {
                // Store pending transaction
                \App\Models\AgentWalletTransaction::create([
                    'agent_wallet_id' => $wallet->id,
                    'agent_id' => $agent->id,
                    'type' => 'credit',
                    'amount' => $amount,
                    'balance_before' => $wallet->balance,
                    'balance_after' => $wallet->balance, // Will be updated on success
                    'description' => 'M-Pesa wallet top-up (pending)',
                    'reference' => $result['CheckoutRequestID'],
                    'source' => 'mpesa_topup',
                    'status' => 'pending',
                    'mpesa_phone_number' => $phone,
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'STK Push sent. Enter your M-Pesa PIN to complete.',
                    'checkout_request_id' => $result['CheckoutRequestID'],
                ]);
            }

            Log::error('M-Pesa STK Push failed', ['response' => $result]);
            return response()->json(['error' => $result['errorMessage'] ?? 'Failed to initiate M-Pesa payment'], 500);

        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $errorBody = $e->hasResponse() ? (string) $e->getResponse()->getBody() : '';
            Log::error('Wallet top-up M-Pesa request failed', [
                'message' => $e->getMessage(),
                'response' => $errorBody,
            ]);
            return response()->json(['error' => 'M-Pesa service unavailable: ' . ($errorBody ? json_decode($errorBody, true)['errorMessage'] ?? 'Request failed' : 'Connection error')], 500);
        } catch (\Exception $e) {
            Log::error('Wallet top-up M-Pesa failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Payment failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Check wallet transaction status
     */
    public function checkTransactionStatus(Request $request)
    {
        $agent = $this->getCurrentAgent();
        if (!$agent) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $checkoutRequestId = $request->input('checkout_request_id');
        if (!$checkoutRequestId) {
            return response()->json(['error' => 'Missing checkout_request_id'], 400);
        }

        $transaction = \App\Models\AgentWalletTransaction::where('reference', $checkoutRequestId)
            ->where('agent_id', $agent->id)
            ->first();

        if (!$transaction) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        $wallet = AgentWallet::getOrCreateForAgent($agent->id);

        return response()->json([
            'status' => $transaction->status,
            'amount' => $transaction->amount,
            'receipt' => $transaction->mpesa_receipt_number,
            'new_balance' => $wallet->balance,
        ]);
    }

    /**
     * Handle M-Pesa callback for wallet top-up
     */
    public function walletMpesaCallback(Request $request)
    {
        Log::info('Wallet M-Pesa Callback', ['payload' => $request->all()]);

        $stk = $request->input('Body.stkCallback');
        if (!$stk) {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        $resultCode = $stk['ResultCode'] ?? 1;
        $checkoutRequestID = $stk['CheckoutRequestID'] ?? null;

        $transaction = \App\Models\AgentWalletTransaction::where('reference', $checkoutRequestID)
            ->where('status', 'pending')
            ->first();

        if (!$transaction) {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        if ($resultCode == 0) {
            $meta = collect($stk['CallbackMetadata']['Item'] ?? []);
            $receiptNumber = $meta->firstWhere('Name', 'MpesaReceiptNumber')['Value'] ?? null;
            $amount = $meta->firstWhere('Name', 'Amount')['Value'] ?? $transaction->amount;

            $wallet = $transaction->wallet;
            $newBalance = $wallet->balance + $amount;

            $transaction->update([
                'status' => 'completed',
                'balance_after' => $newBalance,
                'mpesa_receipt_number' => $receiptNumber,
                'description' => 'M-Pesa wallet top-up',
            ]);

            $wallet->update(['balance' => $newBalance]);

            Log::info("Wallet {$wallet->id} topped up with {$amount}. New balance: {$newBalance}");
        } else {
            $transaction->update(['status' => 'failed']);
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    /**
     * Activate subscription after successful payment
     */
    protected function activateSubscription(Agent $agent, AgentPlan $plan, string $billingCycle, string $paymentMethod, array $paymentData)
    {
        $subscription = AgentSubscription::create([
            'agent_id' => $agent->id,
            'agent_plan_id' => $plan->id,
            'billing_cycle' => $billingCycle,
            'price' => $billingCycle === 'yearly' ? $plan->yearly_price : $plan->monthly_price,
            'currency' => $plan->currency,
            'status' => 'active',
            'payment_method' => $paymentMethod,
            'starts_at' => now(),
            'ends_at' => $billingCycle === 'yearly' ? now()->addYear() : now()->addMonth(),
            'stripe_subscription_id' => $paymentData['stripe_id'] ?? null,
            'mpesa_subscription_id' => $paymentData['mpesa_id'] ?? null,
        ]);

        // Update agent's current plan
        $agent->update([
            'current_plan_id' => $plan->id,
            'subscription_status' => 'active',
        ]);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Subscription activated successfully',
                'subscription' => $subscription,
                'redirect' => route('agent.dashboard'),
            ]);
        }

        return redirect()->route('agent.dashboard')->with('success', 'Subscription activated!');
    }

    /**
     * Activate an existing subscription record
     */
    protected function activateSubscriptionRecord(AgentSubscription $subscription)
    {
        $subscription->update([
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => $subscription->billing_cycle === 'yearly' ? now()->addYear() : now()->addMonth(),
        ]);

        $subscription->agent->update([
            'current_plan_id' => $subscription->agent_plan_id,
            'subscription_status' => 'active',
        ]);
    }

    /**
     * Cancel agent's subscription
     */
    public function cancel(Request $request)
    {
        $agent = $this->getCurrentAgent();
        $subscription = $agent?->activeSubscription;

        if (!$subscription) {
            return response()->json(['error' => 'No active subscription found'], 404);
        }

        $subscription->cancel();

        return response()->json([
            'success' => true,
            'message' => 'Subscription cancelled. You can continue using features until ' . $subscription->ends_at->format('M d, Y'),
        ]);
    }

    /**
     * Get agent's wallet balance and recent transactions
     */
    public function wallet()
    {
        $agent = $this->getCurrentAgent();
        
        if (!$agent) {
            return redirect()->route('agent.login');
        }

        $wallet = AgentWallet::getOrCreateForAgent($agent->id);
        $transactions = $wallet->transactions()->latest()->paginate(20);
        
        return view('agent-wallet', compact('agent', 'wallet', 'transactions'));
    }
}
