<?php $page="agent-plans-settings";?>
@extends('layout.mainlayout')
@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'plans-settings'])
                <!-- /Sidebar -->

                <!-- Profile Settings -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card settings mb-0">
                        <div class="card-header">
                            <h6>Settings</h6>
                        </div>
                        <div class="card-body">
                            <div class="settings-link d-flex align-items-center flex-wrap">
                                <a href="{{route('agent.settings')}}"><i class="isax isax-user-octagon me-2"></i>Edit Profile</a>
                                <a href="{{route('agent.account-settings')}}"><i class="isax isax-wallet-money me-2"></i>Account Settings</a>
                                <a href="{{route('agent.security-settings')}}"><i class="isax isax-shield-tick me-2"></i>Security</a>
                                <a href="{{route('agent.plans-settings')}}" class="active"><i class="isax isax-star me-2"></i>Plans & Billing</a>
                            </div>

                            <div>
                                <div>
                                    <h6 class="mb-3">Plans & Billing</h6>
                                </div>
                                <div class="row">
                                    <div class="col-xl-5 d-flex">
                                        <div class="card shadow-none bg-gray-transparent flex-fill">
                                            <div class="card-body">
                                                <div class="border-bottom d-flex align-items-center justify-content-between mb-3 pb-3">
                                                    <h6 class="fw-medium">Active Plan</h6>
                                                </div>
                                                @if($currentPlan)
                                                <div class="d-flex align-items-center justify-content-between border-bottom mb-4 pb-4">
                                                    <div>
                                                        <h5 class="mb-1 fs-18">{{ $currentPlan->name }} Plan</h5>
                                                        <p class="fs-14">
                                                            @if($currentSubscription && $currentSubscription->ends_at)
                                                                Valid till: {{ $currentSubscription->ends_at->format('M d, Y') }}
                                                            @else
                                                                No expiry
                                                            @endif
                                                        </p>
                                                        <span class="badge bg-soft-primary text-primary">{{ $currentPlan->commission_rate }}% Commission</span>
                                                    </div>
                                                    <div class="text-end">
                                                        @if($currentPlan->is_free)
                                                            <h4>Free</h4>
                                                        @else
                                                            <h4>{{ $currentPlan->currency }} {{ number_format($currentPlan->monthly_price) }}</h4>
                                                            <span class="d-block fs-14">per month</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-end">
                                                    @if(!$currentPlan->is_free)
                                                    <a href="#" class="btn btn-light btn-sm me-2" onclick="cancelSubscription()">Cancel Subscription</a>
                                                    @endif
                                                    <a href="#" data-bs-toggle="modal" data-bs-target="#choosePlanModal" class="btn btn-primary btn-sm">
                                                        {{ $currentPlan->is_free ? 'Upgrade Plan' : 'Change Plan' }}
                                                    </a>
                                                </div>
                                                @else
                                                <div class="text-center py-4">
                                                    <i class="isax isax-star-1 fs-48 text-muted mb-3"></i>
                                                    <h6 class="mb-2">No Active Plan</h6>
                                                    <p class="fs-14 text-muted mb-3">Subscribe to a plan to unlock premium features</p>
                                                    <a href="#" data-bs-toggle="modal" data-bs-target="#choosePlanModal" class="btn btn-primary btn-sm">Choose a Plan</a>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-7 d-flex">
                                        <div class="card shadow-none bg-gray-transparent flex-fill">
                                            <div class="card-body">
                                                <div class="border-bottom d-flex align-items-center justify-content-between mb-3 pb-3">
                                                    <h6 class="fw-medium">Wallet Balance</h6>
                                                    <a href="#" class="btn btn-primary btn-sm d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#topupWalletModal">
                                                        <i class="isax isax-add me-1"></i>Top Up via M-Pesa
                                                    </a>
                                                </div>
                                                <div class="d-flex align-items-center justify-content-between mb-3">
                                                    <div>
                                                        <h3 class="mb-1">{{ $wallet->currency ?? 'KES' }} {{ number_format($wallet->balance ?? 0, 2) }}</h3>
                                                        <p class="fs-14 text-muted mb-0">Available Balance</p>
                                                    </div>
                                                    @if($wallet && $wallet->isLowBalance())
                                                    <span class="badge bg-soft-warning text-warning">Low Balance</span>
                                                    @endif
                                                </div>
                                                <p class="fs-14 text-muted">
                                                    <i class="isax isax-info-circle me-1"></i>
                                                    Top up your wallet via M-Pesa to pay for subscriptions. Auto-deduct will charge this balance on renewal.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subscription History -->
                                <div class="card hotel-list mb-0">
                                    <div class="card-body p-0">
                                        <div class="list-header d-flex align-items-center justify-content-between flex-wrap">
                                            <h6>Subscription & Transaction History</h6>
                                        </div>
    
                                        <div class="custom-datatable-filter table-responsive">
                                            <table class="table datatable">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Description</th>
                                                        <th>Type</th>
                                                        <th>Amount</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if(isset($transactions) && count($transactions) > 0)
                                                        @foreach($transactions as $transaction)
                                                        <tr>
                                                            <td>{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                                                            <td>{{ $transaction->description }}</td>
                                                            <td>
                                                                <span class="badge {{ $transaction->type == 'credit' ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">
                                                                    {{ ucfirst($transaction->type) }}
                                                                </span>
                                                            </td>
                                                            <td class="{{ $transaction->type == 'credit' ? 'text-success' : 'text-danger' }}">
                                                                {{ $transaction->type == 'credit' ? '+' : '-' }}{{ $transaction->currency }} {{ number_format($transaction->amount, 2) }}
                                                            </td>
                                                            <td>
                                                                <span class="badge {{ $transaction->status == 'completed' ? 'bg-soft-success text-success' : ($transaction->status == 'pending' ? 'bg-soft-warning text-warning' : 'bg-soft-danger text-danger') }}">
                                                                    {{ ucfirst($transaction->status) }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="5" class="text-center py-4">
                                                                <i class="isax isax-receipt-item fs-48 text-muted d-block mb-3"></i>
                                                                <h6 class="mb-2">No Transaction History</h6>
                                                                <p class="fs-14 text-muted">Your transaction history will appear here</p>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Profile Settings -->
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- Choose Plan Modal -->
    <div class="modal fade" id="choosePlanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Choose a Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-center justify-content-center mb-4">
                        <span class="me-2 {{ request('cycle') != 'yearly' ? 'fw-bold' : '' }}">Monthly</span>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="billingCycleToggle">
                        </div>
                        <span class="ms-2 {{ request('cycle') == 'yearly' ? 'fw-bold' : '' }}">Yearly <span class="badge bg-success ms-1">Save up to 20%</span></span>
                    </div>
                    
                    @if(isset($plans) && $plans->count() > 0)
                    <div class="row g-3">
                        @foreach($plans as $plan)
                        <div class="col-lg-4">
                            <div class="card h-100 {{ $plan->is_featured ? 'border-primary' : '' }} {{ $currentPlan && $currentPlan->id == $plan->id ? 'bg-light' : '' }}">
                                @if($plan->is_featured)
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge bg-primary">Recommended</span>
                                </div>
                                @endif
                                @if($currentPlan && $currentPlan->id == $plan->id)
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-success">Current Plan</span>
                                </div>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $plan->name }}</h5>
                                    <p class="text-muted fs-14">{{ $plan->best_for }}</p>
                                    
                                    <div class="mb-3">
                                        @if($plan->is_free)
                                            <h3 class="mb-0">Free</h3>
                                            <small class="text-muted">Forever</small>
                                        @else
                                            <h3 class="mb-0 monthly-price">{{ $plan->currency }} {{ number_format($plan->monthly_price) }}<span class="fs-14 fw-normal">/mo</span></h3>
                                            <h3 class="mb-0 yearly-price d-none">{{ $plan->currency }} {{ number_format($plan->yearly_price / 12) }}<span class="fs-14 fw-normal">/mo</span></h3>
                                            <small class="text-muted yearly-price d-none">Billed {{ $plan->currency }} {{ number_format($plan->yearly_price) }}/year</small>
                                        @endif
                                    </div>

                                    <ul class="list-unstyled mb-3">
                                        <li class="mb-2">
                                            <i class="isax isax-building text-primary me-2"></i>
                                            @if($plan->max_listings == -1 || $plan->max_listings > 1000000)
                                                Unlimited Listings
                                            @else
                                                Up to {{ $plan->max_listings }} Listings
                                            @endif
                                        </li>
                                        <li class="mb-2">
                                            <i class="isax isax-percentage-circle text-primary me-2"></i>
                                            {{ $plan->commission_rate }}% Commission
                                        </li>
                                        @if($plan->has_featured_badge)
                                        <li class="mb-2">
                                            <i class="isax isax-medal-star text-primary me-2"></i>
                                            Featured Badge
                                        </li>
                                        @endif
                                        @if($plan->has_analytics)
                                        <li class="mb-2">
                                            <i class="isax isax-chart text-primary me-2"></i>
                                            Advanced Analytics
                                        </li>
                                        @endif
                                        @if($plan->has_priority_support)
                                        <li class="mb-2">
                                            <i class="isax isax-message-favorite text-primary me-2"></i>
                                            Priority Support
                                        </li>
                                        @endif
                                    </ul>

                                    @if(!$currentPlan || $currentPlan->id != $plan->id)
                                    <button type="button" 
                                        class="btn {{ $plan->is_featured ? 'btn-primary' : 'btn-outline-primary' }} w-100 subscribe-btn"
                                        data-plan-id="{{ $plan->id }}"
                                        data-plan-name="{{ $plan->name }}"
                                        data-monthly-price="{{ $plan->monthly_price }}"
                                        data-yearly-price="{{ $plan->yearly_price }}"
                                        data-is-free="{{ $plan->is_free ? '1' : '0' }}">
                                        {{ $plan->is_free ? 'Start Free' : 'Subscribe' }}
                                    </button>
                                    @else
                                    <button type="button" class="btn btn-secondary w-100" disabled>Current Plan</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="isax isax-star-1 fs-48 text-muted mb-3"></i>
                        <h5>No Plans Available</h5>
                        <p class="text-muted">Please contact support for subscription options.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Method Modal -->
    <div class="modal fade" id="paymentMethodModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="paymentModalTitle">Choose Payment Method</h5>
                    <button type="button" class="btn-close" id="paymentCloseBtn" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Step 1: Payment Form -->
                    <div id="paymentStep1">
                        <div class="text-center mb-4">
                            <h6 id="selectedPlanName">Pro Plan</h6>
                            <h3 id="selectedPlanPrice">KES 2,500</h3>
                            <small class="text-muted" id="selectedPlanCycle">per month</small>
                        </div>

                        <form id="subscribeForm">
                            <input type="hidden" name="plan_id" id="paymentPlanId">
                            <input type="hidden" name="billing_cycle" id="paymentBillingCycle" value="monthly">

                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <div class="d-grid gap-2">
                                    @if(isset($wallet) && $wallet->balance > 0)
                                    <div class="form-check border rounded p-3">
                                        <input class="form-check-input" type="radio" name="payment_method" id="payWallet" value="wallet">
                                        <label class="form-check-label w-100" for="payWallet">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span><i class="isax isax-wallet me-2"></i>Wallet Balance</span>
                                                <span class="badge bg-soft-success text-success">KES {{ number_format($wallet->balance, 2) }}</span>
                                            </div>
                                        </label>
                                    </div>
                                    @endif
                                    <div class="form-check border rounded p-3">
                                        <input class="form-check-input" type="radio" name="payment_method" id="payMpesa" value="mpesa" checked>
                                        <label class="form-check-label w-100" for="payMpesa">
                                            <i class="isax isax-mobile me-2"></i>M-Pesa (STK Push)
                                        </label>
                                    </div>
                                    <div class="form-check border rounded p-3">
                                        <input class="form-check-input" type="radio" name="payment_method" id="payCard" value="card">
                                        <label class="form-check-label w-100" for="payCard">
                                            <i class="isax isax-card me-2"></i>Credit/Debit Card
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div id="mpesaPhoneField" class="mb-3">
                                <label class="form-label">M-Pesa Phone Number</label>
                                <input type="text" class="form-control" name="phone" id="mpesaPhone" 
                                       placeholder="07XXXXXXXX" value="{{ $agent->mpesa_phone_number ?? $agent->phone ?? '' }}">
                                <small class="text-muted">You'll receive an STK push on this number</small>
                            </div>

                            <button type="submit" class="btn btn-primary w-100" id="payNowBtn">
                                <span class="spinner-border spinner-border-sm d-none me-2" id="paySpinner"></span>
                                Pay Now
                            </button>
                        </form>
                    </div>

                    <!-- Step 2: Waiting for M-Pesa Payment -->
                    <div id="paymentStep2" class="d-none text-center py-4">
                        <div class="mb-4">
                            <div class="spinner-border text-success" style="width: 4rem; height: 4rem;" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <h5 class="mb-2">Check your phone</h5>
                        <p class="text-muted mb-1">Enter your M-Pesa PIN to complete payment</p>
                        <p class="mb-3"><strong id="paymentWaitingPlan"></strong> - <strong id="paymentWaitingAmount">KES 0</strong></p>
                        <p class="small text-muted" id="paymentWaitingPhone"></p>
                        <div class="mt-4">
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="paymentCancelWait">Cancel</button>
                        </div>
                    </div>

                    <!-- Step 3: Success -->
                    <div id="paymentStep3" class="d-none text-center py-4">
                        <div class="mb-4">
                            <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-check text-white" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="text-success mb-2">Subscription Activated!</h5>
                        <p class="mb-1">Plan: <strong id="paymentSuccessPlan"></strong></p>
                        <p class="mb-3">Amount: <strong id="paymentSuccessAmount">KES 0</strong></p>
                        <p class="small text-muted" id="paymentReceipt"></p>
                        <button type="button" class="btn btn-success mt-3" onclick="location.reload()">Continue</button>
                    </div>

                    <!-- Step 4: Failed -->
                    <div id="paymentStep4" class="d-none text-center py-4">
                        <div class="mb-4">
                            <div class="rounded-circle bg-danger d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-times text-white" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="text-danger mb-2">Payment Failed</h5>
                        <p class="text-muted mb-3" id="paymentErrorMessage">The transaction was cancelled or failed. Please try again.</p>
                        <button type="button" class="btn btn-primary mt-2" id="paymentTryAgain">Try Again</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Up Wallet Modal -->
    <div class="modal fade" id="topupWalletModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="topupModalTitle">Top Up Wallet via M-Pesa</h5>
                    <button type="button" class="btn-close" id="topupCloseBtn" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Step 1: Form -->
                    <div id="topupStep1">
                        <form id="topupForm">
                            <div class="mb-3">
                                <label class="form-label">Amount (KES)</label>
                                <input type="number" class="form-control" name="amount" id="topupAmount" 
                                       min="{{ \App\Models\Setting::getValue('min_topup_amount', 500) }}" 
                                       placeholder="Enter amount" required>
                                <small class="text-muted">Minimum: KES {{ \App\Models\Setting::getValue('min_topup_amount', 500) }}</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">M-Pesa Phone Number</label>
                                <input type="text" class="form-control" name="phone" id="topupPhone" 
                                       placeholder="07XXXXXXXX" value="{{ $agent->mpesa_phone_number ?? $agent->phone ?? '' }}" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" id="topupBtn">
                                <span class="spinner-border spinner-border-sm d-none me-2" id="topupSpinner"></span>
                                Send STK Push
                            </button>
                        </form>
                    </div>

                    <!-- Step 2: Waiting for Payment -->
                    <div id="topupStep2" class="d-none text-center py-4">
                        <div class="mb-4">
                            <div class="spinner-border text-success" style="width: 4rem; height: 4rem;" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <h5 class="mb-2">Check your phone</h5>
                        <p class="text-muted mb-3">Enter your M-Pesa PIN to complete the payment of <strong id="topupWaitingAmount">KES 0</strong></p>
                        <p class="small text-muted" id="topupWaitingPhone"></p>
                        <div class="mt-4">
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="topupCancelWait">Cancel</button>
                        </div>
                    </div>

                    <!-- Step 3: Success -->
                    <div id="topupStep3" class="d-none text-center py-4">
                        <div class="mb-4">
                            <div class="rounded-circle bg-success d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-check text-white" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="text-success mb-2">Payment Successful!</h5>
                        <p class="mb-1">Amount: <strong id="topupSuccessAmount">KES 0</strong></p>
                        <p class="mb-3 text-muted">New Balance: <strong id="topupNewBalance">KES 0</strong></p>
                        <p class="small text-muted" id="topupReceipt"></p>
                        <button type="button" class="btn btn-success mt-3" data-bs-dismiss="modal" onclick="location.reload()">Done</button>
                    </div>

                    <!-- Step 4: Failed -->
                    <div id="topupStep4" class="d-none text-center py-4">
                        <div class="mb-4">
                            <div class="rounded-circle bg-danger d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-times text-white" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                        <h5 class="text-danger mb-2">Payment Failed</h5>
                        <p class="text-muted mb-3" id="topupErrorMessage">The transaction was cancelled or failed. Please try again.</p>
                        <button type="button" class="btn btn-primary mt-2" id="topupTryAgain">Try Again</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const billingToggle = document.getElementById('billingCycleToggle');
    const monthlyPrices = document.querySelectorAll('.monthly-price');
    const yearlyPrices = document.querySelectorAll('.yearly-price');

    // Toggle billing cycle display
    billingToggle?.addEventListener('change', function() {
        monthlyPrices.forEach(el => el.classList.toggle('d-none', this.checked));
        yearlyPrices.forEach(el => el.classList.toggle('d-none', !this.checked));
    });

    // Handle subscribe button clicks
    document.querySelectorAll('.subscribe-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const planId = this.dataset.planId;
            const planName = this.dataset.planName;
            const isFree = this.dataset.isFree === '1';
            const isYearly = billingToggle?.checked;
            const price = isYearly ? this.dataset.yearlyPrice : this.dataset.monthlyPrice;

            if (isFree) {
                // Subscribe to free plan directly
                subscribeToPlan(planId, 'monthly', 'free');
                return;
            }

            // Show payment modal
            document.getElementById('paymentPlanId').value = planId;
            document.getElementById('paymentBillingCycle').value = isYearly ? 'yearly' : 'monthly';
            document.getElementById('selectedPlanName').textContent = planName + ' Plan';
            document.getElementById('selectedPlanPrice').textContent = 'KES ' + Number(price).toLocaleString();
            document.getElementById('selectedPlanCycle').textContent = isYearly ? 'per year' : 'per month';

            bootstrap.Modal.getInstance(document.getElementById('choosePlanModal'))?.hide();
            new bootstrap.Modal(document.getElementById('paymentMethodModal')).show();
        });
    });

    // Toggle M-Pesa phone field visibility
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.getElementById('mpesaPhoneField').style.display = 
                this.value === 'mpesa' ? 'block' : 'none';
        });
    });

    // Handle subscription form submission
    document.getElementById('subscribeForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const planId = document.getElementById('paymentPlanId').value;
        const billingCycle = document.getElementById('paymentBillingCycle').value;
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
        const phone = document.getElementById('mpesaPhone').value;

        subscribeToPlan(planId, billingCycle, paymentMethod, phone);
    });

    // Wallet top-up state
    let topupPollingInterval = null;
    let topupCheckoutRequestId = null;

    function showTopupStep(step) {
        document.getElementById('topupStep1').classList.add('d-none');
        document.getElementById('topupStep2').classList.add('d-none');
        document.getElementById('topupStep3').classList.add('d-none');
        document.getElementById('topupStep4').classList.add('d-none');
        document.getElementById('topupStep' + step).classList.remove('d-none');
        
        // Hide close button during waiting
        document.getElementById('topupCloseBtn').classList.toggle('d-none', step === 2);
    }

    function resetTopupModal() {
        // Clear polling interval
        if (topupPollingInterval) {
            clearInterval(topupPollingInterval);
            topupPollingInterval = null;
        }
        topupCheckoutRequestId = null;
        
        // Reset UI to step 1
        showTopupStep(1);
        
        // Re-enable button
        const btn = document.getElementById('topupBtn');
        const spinner = document.getElementById('topupSpinner');
        if (btn) btn.disabled = false;
        if (spinner) spinner.classList.add('d-none');
        
        // Ensure close button is visible
        const closeBtn = document.getElementById('topupCloseBtn');
        if (closeBtn) closeBtn.classList.remove('d-none');
        
        // Clean up any stuck backdrop
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
    }

    function checkTransactionStatus() {
        if (!topupCheckoutRequestId) return;

        fetch('{{ route("agent.wallet.transaction.status") }}?checkout_request_id=' + topupCheckoutRequestId, {
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'completed') {
                clearInterval(topupPollingInterval);
                document.getElementById('topupSuccessAmount').textContent = 'KES ' + Number(data.amount).toLocaleString();
                document.getElementById('topupNewBalance').textContent = 'KES ' + Number(data.new_balance).toLocaleString();
                if (data.receipt) {
                    document.getElementById('topupReceipt').textContent = 'Receipt: ' + data.receipt;
                }
                showTopupStep(3);
            } else if (data.status === 'failed') {
                clearInterval(topupPollingInterval);
                showTopupStep(4);
            }
            // If still pending, keep polling
        })
        .catch(error => console.error('Status check error:', error));
    }

    // Handle wallet top-up form
    document.getElementById('topupForm')?.addEventListener('submit', function(e) {
        e.preventDefault();

        const amount = document.getElementById('topupAmount').value;
        const phone = document.getElementById('topupPhone').value;
        const btn = document.getElementById('topupBtn');
        const spinner = document.getElementById('topupSpinner');

        btn.disabled = true;
        spinner.classList.remove('d-none');

        fetch('{{ route("agent.wallet.topup") }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ amount, phone })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.checkout_request_id) {
                topupCheckoutRequestId = data.checkout_request_id;
                
                // Show waiting state
                document.getElementById('topupWaitingAmount').textContent = 'KES ' + Number(amount).toLocaleString();
                document.getElementById('topupWaitingPhone').textContent = 'Sent to: ' + phone;
                showTopupStep(2);
                
                // Start polling for status every 3 seconds
                topupPollingInterval = setInterval(checkTransactionStatus, 3000);
                
                // Timeout after 2 minutes
                setTimeout(() => {
                    if (topupPollingInterval) {
                        clearInterval(topupPollingInterval);
                        document.getElementById('topupErrorMessage').textContent = 'Payment timed out. If you completed the payment, your balance will be updated shortly.';
                        showTopupStep(4);
                    }
                }, 120000);
            } else {
                document.getElementById('topupErrorMessage').textContent = data.error || 'Failed to initiate payment';
                showTopupStep(4);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('topupErrorMessage').textContent = 'Network error. Please try again.';
            showTopupStep(4);
        })
        .finally(() => {
            btn.disabled = false;
            spinner.classList.add('d-none');
        });
    });

    // Cancel waiting
    document.getElementById('topupCancelWait')?.addEventListener('click', resetTopupModal);

    // Try again button
    document.getElementById('topupTryAgain')?.addEventListener('click', resetTopupModal);

    // Reset modal when closed
    document.getElementById('topupWalletModal')?.addEventListener('hidden.bs.modal', resetTopupModal);

    // ============================================
    // Subscription Payment State (global scope)
    // ============================================
    var subscriptionPollingInterval = null;
    var subscriptionCheckoutRequestId = null;
    var currentSubscriptionData = {};

    window.showPaymentStep = function(step) {
        document.getElementById('paymentStep1').classList.add('d-none');
        document.getElementById('paymentStep2').classList.add('d-none');
        document.getElementById('paymentStep3').classList.add('d-none');
        document.getElementById('paymentStep4').classList.add('d-none');
        document.getElementById('paymentStep' + step).classList.remove('d-none');
        
        // Hide close button during waiting
        document.getElementById('paymentCloseBtn').classList.toggle('d-none', step === 2);
    };

    window.resetPaymentModal = function() {
        // Clear polling interval
        if (subscriptionPollingInterval) {
            clearInterval(subscriptionPollingInterval);
            subscriptionPollingInterval = null;
        }
        subscriptionCheckoutRequestId = null;
        currentSubscriptionData = {};
        
        // Reset UI to step 1
        showPaymentStep(1);
        
        // Re-enable button
        const btn = document.getElementById('payNowBtn');
        const spinner = document.getElementById('paySpinner');
        if (btn) btn.disabled = false;
        if (spinner) spinner.classList.add('d-none');
        
        // Ensure close button is visible
        const closeBtn = document.getElementById('paymentCloseBtn');
        if (closeBtn) closeBtn.classList.remove('d-none');
        
        // Clean up any stuck backdrop
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('overflow');
        document.body.style.removeProperty('padding-right');
    };

    window.checkSubscriptionStatus = function() {
        if (!subscriptionCheckoutRequestId) return;

        fetch('{{ route("agent.subscription.status") }}?checkout_request_id=' + subscriptionCheckoutRequestId, {
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'active') {
                clearInterval(subscriptionPollingInterval);
                document.getElementById('paymentSuccessPlan').textContent = data.plan_name;
                document.getElementById('paymentSuccessAmount').textContent = 'KES ' + Number(data.amount).toLocaleString();
                if (data.receipt) {
                    document.getElementById('paymentReceipt').textContent = 'Receipt: ' + data.receipt;
                }
                showPaymentStep(3);
            } else if (data.status === 'failed') {
                clearInterval(subscriptionPollingInterval);
                showPaymentStep(4);
            }
            // If still pending, keep polling
        })
        .catch(error => console.error('Subscription status check error:', error));
    };

    // Cancel subscription payment waiting
    document.getElementById('paymentCancelWait')?.addEventListener('click', resetPaymentModal);

    // Try again button for subscription
    document.getElementById('paymentTryAgain')?.addEventListener('click', resetPaymentModal);

    // Reset payment modal when closed
    document.getElementById('paymentMethodModal')?.addEventListener('hidden.bs.modal', resetPaymentModal);
});

function subscribeToPlan(planId, billingCycle, paymentMethod, phone = '') {
    const btn = document.getElementById('payNowBtn');
    const spinner = document.getElementById('paySpinner');

    if (btn) {
        btn.disabled = true;
        spinner?.classList.remove('d-none');
    }

    // Store for use in UI
    const planName = document.getElementById('selectedPlanName')?.textContent || '';
    const planPrice = document.getElementById('selectedPlanPrice')?.textContent || '';

    fetch(`{{ url('agent/subscription/subscribe') }}/${planId}`, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        },
        body: JSON.stringify({ 
            billing_cycle: billingCycle, 
            payment_method: paymentMethod,
            phone: phone 
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.redirect_url) {
                // Stripe redirect
                window.location.href = data.redirect_url;
            } else if (data.checkout_request_id && paymentMethod === 'mpesa') {
                // M-Pesa STK Push sent - show waiting UI
                subscriptionCheckoutRequestId = data.checkout_request_id;
                
                document.getElementById('paymentWaitingPlan').textContent = planName;
                document.getElementById('paymentWaitingAmount').textContent = planPrice;
                document.getElementById('paymentWaitingPhone').textContent = 'Sent to: ' + phone;
                showPaymentStep(2);
                
                // Start polling for status every 3 seconds
                subscriptionPollingInterval = setInterval(checkSubscriptionStatus, 3000);
                
                // Timeout after 2 minutes
                setTimeout(() => {
                    if (subscriptionPollingInterval) {
                        clearInterval(subscriptionPollingInterval);
                        document.getElementById('paymentErrorMessage').textContent = 'Payment timed out. If you completed the payment, your subscription will be activated shortly.';
                        showPaymentStep(4);
                    }
                }, 120000);
            } else if (paymentMethod === 'wallet' || paymentMethod === 'free') {
                // Wallet/free payment successful - show success
                document.getElementById('paymentSuccessPlan').textContent = planName;
                document.getElementById('paymentSuccessAmount').textContent = planPrice;
                showPaymentStep(3);
            } else if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                window.location.reload();
            }
        } else {
            document.getElementById('paymentErrorMessage').textContent = data.error || 'Subscription failed';
            showPaymentStep(4);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('paymentErrorMessage').textContent = 'Network error. Please try again.';
        showPaymentStep(4);
    })
    .finally(() => {
        if (btn) {
            btn.disabled = false;
            spinner?.classList.add('d-none');
        }
    });
}

function cancelSubscription() {
    if (!confirm('Are you sure you want to cancel your subscription? You will still have access until the end of your billing period.')) {
        return;
    }

    fetch('{{ route("agent.subscription.cancel.post") }}', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert(data.error || 'Failed to cancel subscription');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to cancel subscription');
    });
}
</script>
@endpush