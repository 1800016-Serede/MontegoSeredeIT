<?php $page="admin-plans-settings";?>
@extends('layout.mainlayout')
@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                    @include('admin-settings-sidebar')
                </div>
                <!-- /Sidebar -->

                <!-- Plans & Billing Settings -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card settings mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h6>Plans & Billing Management</h6>
                            <div class="d-flex gap-2">
                                @if(!isset($plans) || $plans->isEmpty())
                                <button type="button" class="btn btn-outline-primary btn-sm" id="seedDefaultPlansBtn">
                                    <i class="isax isax-magic-star me-1"></i> Create Default Plans
                                </button>
                                @endif
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPlanModal">
                                    <i class="isax isax-add me-1"></i> Add New Plan
                                </button>
                            </div>
                        </div>
                        <div class="card-body pb-3">
                            <div class="settings-link d-flex align-items-center flex-wrap">
                                <a href="{{url('admin-settings')}}"><i class="isax isax-user-octagon me-2"></i>Edit Profile</a>
                                <a href="{{url('admin-account-settings')}}"><i class="isax isax-wallet-money me-2"></i>Account Settings</a>
                                <a href="{{url('admin-security-settings')}}"><i class="isax isax-shield-tick me-2"></i>Security</a>
                                <a href="{{url('admin-plans-settings')}}" class="active ps-3"><i class="isax isax-star me-2"></i>Plans & Billing</a>
                                <a href="{{url('admin-settings')}}#system-settings"><i class="isax isax-setting-25 me-2"></i>System Settings</a>
                            </div>

                            <!-- Stats Overview -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-4 col-sm-6">
                                    <div class="card bg-primary text-white mb-0">
                                        <div class="card-body py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="isax isax-star fs-32"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h3 class="text-white mb-0">{{ $stats['total_subscribers'] ?? 0 }}</h3>
                                                    <span class="fs-14">Total Subscribers</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card bg-success text-white mb-0">
                                        <div class="card-body py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="isax isax-chart-2 fs-32"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h3 class="text-white mb-0">KES {{ number_format($stats['revenue_this_month'] ?? 0) }}</h3>
                                                    <span class="fs-14">Revenue This Month</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="card bg-warning text-white mb-0">
                                        <div class="card-body py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <i class="isax isax-timer-1 fs-32"></i>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h3 class="text-white mb-0">{{ $stats['expiring_soon'] ?? 0 }}</h3>
                                                    <span class="fs-14">Expiring in 7 Days</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Plans List -->
                            <h6 class="fs-16 mb-3">Billing Plans</h6>
                            <p class="text-muted fs-14 mb-3">Configure subscription plans for your agents. Set pricing, features, and commission rates for each tier.</p>
                            
                            @if(isset($plans) && $plans->count() > 0)
                            <div class="row g-3 mb-4">
                                @foreach($plans as $plan)
                                <div class="col-lg-4 col-md-6">
                                    <div class="card h-100 {{ $plan->is_featured ? 'border-primary' : '' }} {{ !$plan->is_active ? 'opacity-50' : '' }}">
                                        @if($plan->is_featured)
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-primary">Recommended</span>
                                        </div>
                                        @endif
                                        @if(!$plan->is_active)
                                        <div class="position-absolute top-0 start-0 m-2">
                                            <span class="badge bg-secondary">Inactive</span>
                                        </div>
                                        @endif
                                        <div class="card-body">
                                            <h5 class="card-title">{{ $plan->name }}</h5>
                                            <p class="text-muted fs-14 mb-2">{{ $plan->best_for }}</p>
                                            
                                            <div class="mb-3">
                                                @if($plan->is_free)
                                                    <h3 class="mb-0">Free</h3>
                                                @else
                                                    <h3 class="mb-0">{{ $plan->currency }} {{ number_format($plan->monthly_price) }}<span class="fs-14 fw-normal">/mo</span></h3>
                                                    <small class="text-muted">{{ $plan->currency }} {{ number_format($plan->yearly_price) }}/year</small>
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
                                                @if($plan->has_api_access)
                                                <li class="mb-2">
                                                    <i class="isax isax-code text-primary me-2"></i>
                                                    API Access
                                                </li>
                                                @endif
                                                @if($plan->has_account_manager)
                                                <li class="mb-2">
                                                    <i class="isax isax-user-tick text-primary me-2"></i>
                                                    Account Manager
                                                </li>
                                                @endif
                                                @if($plan->trial_days > 0)
                                                <li class="mb-2">
                                                    <i class="isax isax-clock text-primary me-2"></i>
                                                    {{ $plan->trial_days }}-day Free Trial
                                                </li>
                                                @endif
                                            </ul>

                                            <div class="d-flex align-items-center justify-content-between border-top pt-3">
                                                <span class="badge bg-soft-primary text-primary">{{ $plan->agents_count ?? 0 }} subscribers</span>
                                                <div class="d-flex gap-1">
                                                    <button class="btn btn-sm btn-light" onclick="editPlan({{ $plan->id }})" title="Edit">
                                                        <i class="isax isax-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-light" onclick="togglePlanActive({{ $plan->id }})" title="{{ $plan->is_active ? 'Deactivate' : 'Activate' }}">
                                                        <i class="isax isax-{{ $plan->is_active ? 'eye-slash' : 'eye' }}"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-light text-danger" onclick="deletePlan({{ $plan->id }})" title="Delete">
                                                        <i class="isax isax-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="text-center py-5">
                                <i class="isax isax-star-1 fs-48 text-muted mb-3"></i>
                                <h5>No Plans Created</h5>
                                <p class="text-muted mb-3">Create billing plans to start monetizing your platform with agent subscriptions.</p>
                                <button type="button" class="btn btn-primary" id="seedDefaultPlansBtn2">
                                    <i class="isax isax-magic-star me-1"></i> Create Default Plans
                                </button>
                            </div>
                            @endif

                            <!-- Recent Subscriptions -->
                            @if(isset($recentSubscriptions) && $recentSubscriptions->count() > 0)
                            <h6 class="fs-16 mb-3">Recent Subscriptions</h6>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Agent</th>
                                            <th>Plan</th>
                                            <th>Price</th>
                                            <th>Status</th>
                                            <th>Ends</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentSubscriptions as $subscription)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm me-2">
                                                        <img src="{{ $subscription->agent->avatar ?? URL::asset('build/img/users/user-01.jpg') }}" alt="" class="rounded-circle">
                                                    </div>
                                                    <div>
                                                        <h6 class="fs-14 mb-0">{{ $subscription->agent->name ?? 'N/A' }}</h6>
                                                        <small class="text-muted">{{ $subscription->agent->email ?? '' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $subscription->plan->name ?? 'N/A' }}</td>
                                            <td>{{ $subscription->getFormattedPrice() }}</td>
                                            <td>
                                                <span class="badge {{ $subscription->getStatusBadgeClass() }}">
                                                    {{ ucfirst($subscription->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $subscription->ends_at ? $subscription->ends_at->format('M d, Y') : 'N/A' }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
                                                        <i class="isax isax-more-circle fs-18"></i>
                                                    </a>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><a class="dropdown-item" href="#"><i class="isax isax-eye me-2"></i>View Details</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="isax isax-refresh me-2"></i>Renew</a></li>
                                                        <li><a class="dropdown-item text-danger" href="#"><i class="isax isax-close-circle me-2"></i>Cancel</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Wallet & M-Pesa Settings -->
                    <div class="card settings mb-0">
                        <div class="card-header">
                            <h6>Wallet & M-Pesa Settings</h6>
                        </div>
                        <div class="card-body">
                            <p class="text-muted fs-14 mb-4">Configure wallet top-up settings for agents. This allows agents to fund their wallet via M-Pesa and have subscription fees auto-deducted.</p>
                            
                            <form action="{{ route('admin.settings.wallet.update') }}" method="POST" id="walletSettingsForm">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">M-Pesa Shortcode/Paybill *</label>
                                        <input type="text" class="form-control" name="mpesa_shortcode" 
                                            value="{{ \App\Models\Setting::getValue('mpesa_shortcode', '') }}" 
                                            placeholder="e.g., 174379">
                                        <small class="text-muted">The Paybill/Till number agents will send to</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Account Number Prefix</label>
                                        <input type="text" class="form-control" name="mpesa_account_prefix" 
                                            value="{{ \App\Models\Setting::getValue('mpesa_account_prefix', 'AGENT') }}" 
                                            placeholder="e.g., AGENT">
                                        <small class="text-muted">Prefix for agent account numbers (e.g., AGENT123)</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Minimum Top-up Amount (KES)</label>
                                        <input type="number" class="form-control" name="min_topup_amount" 
                                            value="{{ \App\Models\Setting::getValue('min_topup_amount', '500') }}" 
                                            min="100">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Low Balance Alert Threshold (KES)</label>
                                        <input type="number" class="form-control" name="low_balance_threshold" 
                                            value="{{ \App\Models\Setting::getValue('low_balance_threshold', '500') }}" 
                                            min="0">
                                        <small class="text-muted">Alert agents when balance falls below this</small>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="autoDeductSubscription" name="auto_deduct_subscription"
                                                {{ \App\Models\Setting::getValue('auto_deduct_subscription', 'true') == 'true' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="autoDeductSubscription">
                                                Auto-deduct subscription from wallet
                                            </label>
                                        </div>
                                        <small class="text-muted">Automatically charge wallet on subscription renewal date</small>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="hideListingsOnZero" name="hide_listings_on_zero"
                                                {{ \App\Models\Setting::getValue('hide_listings_on_zero', 'true') == 'true' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="hideListingsOnZero">
                                                Hide listings when balance is zero
                                            </label>
                                        </div>
                                        <small class="text-muted">Automatically hide agent listings if wallet is empty and subscription unpaid</small>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary">Save Wallet Settings</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /Plans & Billing Settings -->
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- Add/Edit Plan Modal -->
    <div class="modal fade" id="addPlanModal" tabindex="-1" aria-labelledby="addPlanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addPlanModalLabel">Add New Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="planForm" method="POST" action="{{ route('admin.plans.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="planFormMethod" value="POST">
                    <div class="modal-body">
                        <div class="row g-3">
                            <!-- Basic Info -->
                            <div class="col-md-6">
                                <label class="form-label">Plan Name *</label>
                                <input type="text" class="form-control" name="name" id="planName" required placeholder="e.g., Pro">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Best For</label>
                                <input type="text" class="form-control" name="best_for" id="planBestFor" placeholder="e.g., Full-time Villa owners">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" name="description" id="planDescription" rows="2" placeholder="Brief description of the plan"></textarea>
                            </div>

                            <!-- Pricing -->
                            <div class="col-md-4">
                                <label class="form-label">Currency</label>
                                <select class="form-select" name="currency" id="planCurrency">
                                    <option value="KES">KES</option>
                                    <option value="USD">USD</option>
                                    <option value="EUR">EUR</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Monthly Price *</label>
                                <input type="number" class="form-control" name="monthly_price" id="planMonthlyPrice" required min="0" step="0.01" value="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Yearly Price *</label>
                                <input type="number" class="form-control" name="yearly_price" id="planYearlyPrice" required min="0" step="0.01" value="0">
                            </div>

                            <!-- Limits -->
                            <div class="col-md-4">
                                <label class="form-label">Max Listings *</label>
                                <input type="number" class="form-control" name="max_listings" id="planMaxListings" required min="-1" value="2">
                                <small class="text-muted">Use -1 for unlimited</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Commission Rate (%) *</label>
                                <input type="number" class="form-control" name="commission_rate" id="planCommissionRate" required min="0" max="100" step="0.01" value="15">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Trial Days</label>
                                <input type="number" class="form-control" name="trial_days" id="planTrialDays" min="0" value="0">
                            </div>

                            <!-- Features -->
                            <div class="col-12">
                                <label class="form-label">Features</label>
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="has_featured_badge" id="planFeaturedBadge" value="1">
                                            <label class="form-check-label" for="planFeaturedBadge">Featured Badge</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="has_analytics" id="planAnalytics" value="1">
                                            <label class="form-check-label" for="planAnalytics">Advanced Analytics</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="has_api_access" id="planApiAccess" value="1">
                                            <label class="form-check-label" for="planApiAccess">API Access</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="has_account_manager" id="planAccountManager" value="1">
                                            <label class="form-check-label" for="planAccountManager">Account Manager</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="has_priority_support" id="planPrioritySupport" value="1">
                                            <label class="form-check-label" for="planPrioritySupport">Priority Support</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="has_instant_payouts" id="planInstantPayouts" value="1">
                                            <label class="form-check-label" for="planInstantPayouts">Instant Payouts</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Custom Features (one per line)</label>
                                <textarea class="form-control" name="custom_features" id="planCustomFeatures" rows="3" placeholder="Enter additional features, one per line"></textarea>
                            </div>

                            <!-- Status -->
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="planIsActive" value="1" checked>
                                    <label class="form-check-label" for="planIsActive">Active</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="planIsFeatured" value="1">
                                    <label class="form-check-label" for="planIsFeatured">Featured/Recommended</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_free" id="planIsFree" value="1">
                                    <label class="form-check-label" for="planIsFree">Free Plan</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Plan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    // Seed Default Plans
    document.querySelectorAll('#seedDefaultPlansBtn, #seedDefaultPlansBtn2').forEach(btn => {
        btn?.addEventListener('click', function() {
            if (confirm('This will create the default Starter, Pro, and Enterprise plans. Continue?')) {
                fetch('{{ route("admin.plans.seed") }}', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                })
                .then(response => {
                    if (!response.ok) throw new Error('Request failed');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        window.location.reload();
                    } else {
                        alert(data.message || 'Failed to create plans');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to create default plans');
                });
            }
        });
    });

    // Edit Plan
    function editPlan(planId) {
        fetch(`{{ url('admin/plans') }}/${planId}`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(plan => {
            document.getElementById('addPlanModalLabel').textContent = 'Edit Plan';
            document.getElementById('planForm').action = `{{ url('admin/plans') }}/${planId}`;
            document.getElementById('planFormMethod').value = 'PUT';
            
            // Populate form fields
            document.getElementById('planName').value = plan.name;
            document.getElementById('planBestFor').value = plan.best_for || '';
            document.getElementById('planDescription').value = plan.description || '';
            document.getElementById('planCurrency').value = plan.currency;
            document.getElementById('planMonthlyPrice').value = plan.monthly_price;
            document.getElementById('planYearlyPrice').value = plan.yearly_price;
            document.getElementById('planMaxListings').value = plan.max_listings;
            document.getElementById('planCommissionRate').value = plan.commission_rate;
            document.getElementById('planTrialDays').value = plan.trial_days || 0;
            
            document.getElementById('planFeaturedBadge').checked = plan.has_featured_badge;
            document.getElementById('planAnalytics').checked = plan.has_analytics;
            document.getElementById('planApiAccess').checked = plan.has_api_access;
            document.getElementById('planAccountManager').checked = plan.has_account_manager;
            document.getElementById('planPrioritySupport').checked = plan.has_priority_support;
            document.getElementById('planInstantPayouts').checked = plan.has_instant_payouts;
            
            document.getElementById('planIsActive').checked = plan.is_active;
            document.getElementById('planIsFeatured').checked = plan.is_featured;
            document.getElementById('planIsFree').checked = plan.is_free;
            
            if (plan.features) {
                document.getElementById('planCustomFeatures').value = plan.features.join('\n');
            }
            
            new bootstrap.Modal(document.getElementById('addPlanModal')).show();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load plan data');
        });
    }

    // Toggle Plan Active
    function togglePlanActive(planId) {
        fetch(`{{ url('admin/plans') }}/${planId}/toggle-active`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Request failed');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert(data.message || 'Failed to toggle status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to toggle plan status');
        });
    }

    // Delete Plan
    function deletePlan(planId) {
        if (confirm('Are you sure you want to delete this plan? This action cannot be undone.')) {
            fetch(`{{ url('admin/plans') }}/${planId}`, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Request failed');
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Failed to delete plan');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to delete plan');
            });
        }
    }

    // Reset form when modal is closed
    document.getElementById('addPlanModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('addPlanModalLabel').textContent = 'Add New Plan';
        document.getElementById('planForm').action = '{{ route("admin.plans.store") }}';
        document.getElementById('planFormMethod').value = 'POST';
        document.getElementById('planForm').reset();
    });

    // Handle form submission via AJAX
    document.getElementById('planForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const method = document.getElementById('planFormMethod').value;
        const url = form.action;
        
        // Convert checkbox values
        ['has_featured_badge', 'has_analytics', 'has_api_access', 'has_account_manager', 
         'has_priority_support', 'has_instant_payouts', 'is_active', 'is_featured', 'is_free'].forEach(field => {
            formData.set(field, form.querySelector(`[name="${field}"]`)?.checked ? '1' : '0');
        });

        fetch(url, {
            method: method === 'PUT' ? 'POST' : 'POST',
            credentials: 'same-origin',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(data => { throw data; });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('addPlanModal')).hide();
                window.location.reload();
            } else {
                alert(data.message || 'Operation failed');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (error.errors) {
                const messages = Object.values(error.errors).flat().join('\n');
                alert('Validation errors:\n' + messages);
            } else {
                alert('Failed to save plan: ' + (error.message || 'Unknown error'));
            }
        });
    });
</script>
@endpush
