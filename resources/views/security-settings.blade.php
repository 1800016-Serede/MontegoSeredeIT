<?php $page="security-settings";?>
@extends('layout.mainlayout')
@section('content')	

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-04 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Settings</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-grid-55"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Security</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                    <div class="card user-sidebar mb-4 mb-lg-0">
                        <div class="card-header user-sidebar-header">
                            <div class="profile-content rounded-pill">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class=" d-flex align-items-center justify-content-center">
                                        <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : URL::asset('build/img/users/user-01.jpg') }}" alt="image" class="img-fluid avatar avatar-lg rounded-circle me-1">
                                        <div>
                                            <h6 class="fs-16">{{ $user->name }}</h6>
                                            <span class="fs-14 text-gray-6">Since {{ $user->created_at->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-center justify-content-center">
                                            <a href="{{url('profile-settings')}}" class="p-1 rounded-circle btn btn-light d-flex align-items-center justify-content-center"><i class="isax isax-edit-2 fs-14"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body user-sidebar-body">
                            <ul>
                                <li>
                                    <span class="fs-14 text-gray-3 fw-medium mb-2">Main</span>
                                </li>
                                <li>
                                    <a href="{{url('dashboard')}}" class="d-flex align-items-center">
                                        <i class="isax isax-grid-55"></i> Dashboard
                                    </a>
                                </li>
                                <li class="submenu">
                                    <a href="#" class="d-block"><i
											class="isax isax-calendar-tick5"></i><span>My Bookings</span><span
											class="menu-arrow"></span></a>
                                    <ul>
                                        <li>
                                            <a href="{{url('customer-flight-booking')}}" class="fs-14 d-inline-flex align-items-center">Flights</a>
                                        </li>
                                        <li>
                                            <a href="{{url('customer-hotel-booking')}}" class="fs-14 d-inline-flex align-items-center">Hotels</a>
                                        </li>
                                        <li>
                                            <a href="{{url('customer-car-booking')}}" class="fs-14 d-inline-flex align-items-center">Cars</a>
                                        </li>
                                        <li>
                                            <a href="{{url('customer-cruise-booking')}}" class="fs-14 d-inline-flex align-items-center">Cruise</a>
                                        </li>
                                        <li>
                                            <a href="{{url('customer-tour-booking')}}" class="fs-14 d-inline-flex align-items-center">Tour</a>
                                        </li>
                                        <li>
                                            <a href="{{url('customer-bus-booking')}}" class="fs-14 d-inline-flex align-items-center">Bus</a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="{{url('review')}}" class="d-flex align-items-center">
                                        <i class="isax isax-magic-star5"></i> My Reviews
                                    </a>
                                </li>
                                <li>
                                    <div class="message-content">
                                        <a href="{{url('chat')}}" class="d-flex align-items-center">
                                            <i class="isax isax-message-square5"></i> Messages
                                        </a>
                                    </div>
                                </li>
                                <li class="mb-2">
                                    <a href="{{url('wishlist')}}" class="d-flex align-items-center">
                                        <i class="isax isax-heart5"></i> Wishlist
                                    </a>
                                </li>
                                <li>
                                    <span class="fs-14 text-gray-3 fw-medium mb-2">Finance</span>
                                </li>
                                <li>
                                    <a href="{{url('wallet')}}" class="d-flex align-items-center">
                                        <i class="isax isax-wallet-add-15"></i> Wallet
                                    </a>
                                </li>
                                <li class="mb-2">
                                    <a href="{{url('payment')}}" class="d-flex align-items-center">
                                        <i class="isax isax-money-recive5"></i> Payments
                                    </a>
                                </li>
                                <li>
                                    <span class="fs-14 text-gray-3 fw-medium mb-2">Account</span>
                                </li>
                                <li>
                                    <a href="{{url('my-profile')}}" class="d-flex align-items-center">
                                        <i class="isax isax-profile-tick5"></i> My Profile
                                    </a>
                                </li>
                                <li>
                                    <div class="message-content">
                                        <a href="{{url('notification')}}" class="d-flex align-items-center">
                                            <i class="isax isax-notification-bing5"></i> Notifications
                                        </a>
                                    </div>
                                </li>
                                <li>
                                    <a href="{{url('profile-settings')}}" class="d-flex align-items-center active">
                                        <i class="isax isax-setting-25"></i> Settings
                                    </a>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="d-flex align-items-center pb-0 bg-transparent border-0 p-0 w-100 text-start">
                                            <i class="isax isax-logout-15"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- /Sidebar -->

                <!-- Profile Settings -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card settings mb-0">
                        <div class="card-header">
                            <h6>Settings</h6>
                        </div>
                        <div class="card-body pb-1">
                            <div class="settings-link d-flex align-items-center flex-wrap">
                                <a href="{{url('profile-settings')}}"><i class="isax isax-user-octagon me-2"></i>Profile Settings</a>
                                <a href="{{url('security-settings')}}" class="active ps-3"><i class="isax isax-shield-tick me-2"></i>Security</a>
                                <a href="{{url('notification-settings')}}"><i class="isax isax-notification me-2"></i>Notifications</a>
                                <a href="{{url('integration-settings')}}" class="pe-3"><i class="isax isax-hierarchy me-2"></i>Integrations</a>
                            </div>

                            <!-- Security Content -->
                            <div class="row gy-2">
                                <div class="col-lg-6 d-flex">
                                    <div class="security-content flex-fill">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <h6 class="fs-14 mb-1">Email Two-Factor Authentication</h6>
                                            <div class="d-flex align-items-center">
                                                @if(isset($emailTwoFactor) && $emailTwoFactor && $emailTwoFactor->isEnabled())
                                                    <span class="badge bg-success me-2">Enabled</span>
                                                    <button class="btn btn-danger btn-xs" id="disable-email-2fa">Disable</button>
                                                @else
                                                    <button class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#setup-email-2fa">Setup</button>
                                                @endif
                                            </div>
                                        </div>
                                        <p class="fs-14 text-gray-6 fw-normal">Receive 6-digit codes via email for secure login</p>
                                    </div>
                                </div>
                                <div class="col-lg-6 d-flex">
                                    <div class="security-content flex-fill">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <h6 class="fs-14 mb-1">Password</h6>
                                            <a href="#" class="btn btn-primary btn-xs mb-1" data-bs-toggle="modal" data-bs-target="#changePassword">Change</a>
                                        </div>
                                        <p class="fs-14 text-gray-6 fw-normal">Last Changed {{ $passwordLastChanged ?? 'Never' }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-6 d-flex">
                                    <div class="security-content flex-fill">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <h6 class="fs-14 mb-1">SMS Two-Factor Authentication</h6>
                                            <div class="d-flex align-items-center">
                                                @if(isset($smsTwoFactor) && $smsTwoFactor && $smsTwoFactor->isEnabled())
                                                    <span class="badge bg-success me-2">Enabled</span>
                                                    <button class="btn btn-danger btn-xs" id="disable-sms-2fa">Disable</button>
                                                @else
                                                    <button class="btn btn-primary btn-xs" data-bs-toggle="modal" data-bs-target="#setup-sms-2fa">Setup</button>
                                                @endif
                                            </div>
                                        </div>
                                        <p class="fs-14 text-gray-6 fw-normal">Receive codes via SMS every time you login</p>
                                    </div>
                                </div>
                                <div class="col-lg-6 d-flex">
                                    <div class="security-content flex-fill">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <h6 class="fs-14 mb-1">Phone Number Verification</h6>
                                            <div>
                                                @if($user->phone)
                                                    <button class="btn btn-light btn-xs me-2 mb-1" id="remove-phone">Remove</button>
                                                @endif
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#change-phone" class="btn btn-primary btn-xs mb-1">{{ $user->phone ? 'Change' : 'Add' }}</a>
                                            </div>
                                        </div>
                                        <p class="fs-14 text-gray-6 fw-normal">{{ $user->phone ? 'Verified: ' . $user->phone : 'No phone number added' }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-6 d-flex">
                                    <div class="security-content flex-fill">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <h6 class="fs-14 mb-1">Email Verification</h6>
                                            <div>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#change-email" class="btn btn-primary btn-xs mb-1">Change</a>
                                            </div>
                                        </div>
                                        <p class="fs-14 text-gray-6 fw-normal">Verified Email: {{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="col-lg-6 d-flex">
                                    <div class="security-content flex-fill">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <h6 class="fs-14 mb-1">Device Management</h6>
                                            <div>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#device-management" class="btn btn-primary btn-xs mb-1">Manage</a>
                                            </div>
                                        </div>
                                        <p class="fs-14 text-gray-6 fw-normal">Manage your logged-in devices</p>
                                    </div>
                                </div>
                                <div class="col-lg-6 d-flex">
                                    <div class="security-content flex-fill border-0">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <h6 class="fs-14 mb-1">Account Activity</h6>
                                            <div>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#acc-activity" class="btn btn-primary btn-xs mb-1">View</a>
                                            </div>
                                        </div>
                                        <p class="fs-14 text-gray-6 fw-normal">View recent account activity</p>
                                    </div>
                                </div>
                                <div class="col-lg-6 d-flex">
                                    <div class="security-content flex-fill border-0">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <h6 class="fs-14 mb-1">Delete Account</h6>
                                            <div>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#delete-account" class="btn btn-primary btn-xs mb-1">Delete</a>
                                            </div>
                                        </div>
                                        <p class="fs-14 text-gray-6 fw-normal">Permanently delete your account and data</p>
                                    </div>
                                </div>
                            </div>
                            <!-- /Security Content-->
                        </div>
                    </div>
                </div>
                <!-- /Profile Settings -->
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->
    
    <!-- ========================
        End Page Content
    ========================= -->

    <!-- Email 2FA Setup Modal -->
    <div class="modal fade" id="setup-email-2fa" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Setup Email Two-Factor Authentication</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="email-2fa-form">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <div class="input-group">
                                <input type="email" class="form-control" id="email-2fa-input" value="{{ $user->email ?? '' }}" required>
                                <button type="button" class="btn btn-primary" id="send-email-code">Send Code</button>
                            </div>
                        </div>
                        <div id="email-code-section" style="display: none;">
                            <label class="form-label">Enter the 6-digit code sent to your email</label>
                            <div class="d-flex align-items-center mb-3">
                                <input type="text" class="form-control me-2 email-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 email-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 email-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 email-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 email-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control email-digit text-center" maxlength="1" style="width: 45px;">
                            </div>
                            <button type="button" class="btn btn-primary w-100" id="verify-email-code">Verify & Enable</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SMS 2FA Setup Modal -->
    <div class="modal fade" id="setup-sms-2fa" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Setup SMS Two-Factor Authentication</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="sms-2fa-form">
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <div class="input-group">
                                <input type="tel" class="form-control" id="sms-2fa-input" value="{{ $user->phone ?? '' }}" placeholder="+1234567890" required>
                                <button type="button" class="btn btn-primary" id="send-sms-code">Send Code</button>
                            </div>
                        </div>
                        <div id="sms-code-section" style="display: none;">
                            <label class="form-label">Enter the 6-digit code sent to your phone</label>
                            <div class="d-flex align-items-center mb-3">
                                <input type="text" class="form-control me-2 sms-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 sms-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 sms-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 sms-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 sms-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control sms-digit text-center" maxlength="1" style="width: 45px;">
                            </div>
                            <button type="button" class="btn btn-primary w-100" id="verify-sms-code">Verify & Enable</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePassword" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="change-password-form">
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" class="form-control" name="password" required>
                            <small class="text-muted">Min 8 chars, mixed case, numbers, symbols</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" name="password_confirmation" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Phone Modal -->
    <div class="modal fade" id="change-phone" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $user->phone ? 'Change' : 'Add' }} Phone Number</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="phone-form">
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <div class="input-group">
                                <input type="tel" class="form-control" id="phone-input" placeholder="+1234567890" required>
                                <button type="button" class="btn btn-primary" id="send-phone-code">Send Code</button>
                            </div>
                        </div>
                        <div id="phone-code-section" style="display: none;">
                            <label class="form-label">Enter verification code</label>
                            <div class="d-flex align-items-center mb-3">
                                <input type="text" class="form-control me-2 phone-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 phone-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 phone-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 phone-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 phone-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control phone-digit text-center" maxlength="1" style="width: 45px;">
                            </div>
                            <button type="button" class="btn btn-primary w-100" id="verify-phone-code">Verify</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Email Modal -->
    <div class="modal fade" id="change-email" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change Email Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="email-form">
                        <div class="mb-3">
                            <label class="form-label">New Email Address</label>
                            <div class="input-group">
                                <input type="email" class="form-control" id="new-email-input" required>
                                <button type="button" class="btn btn-primary" id="send-new-email-code">Send Code</button>
                            </div>
                        </div>
                        <div id="new-email-code-section" style="display: none;">
                            <label class="form-label">Enter verification code</label>
                            <div class="d-flex align-items-center mb-3">
                                <input type="text" class="form-control me-2 new-email-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 new-email-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 new-email-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 new-email-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control me-2 new-email-digit text-center" maxlength="1" style="width: 45px;">
                                <input type="text" class="form-control new-email-digit text-center" maxlength="1" style="width: 45px;">
                            </div>
                            <button type="button" class="btn btn-primary w-100" id="verify-new-email-code">Verify & Update Email</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Device Management Modal -->
    <div class="modal fade" id="device-management" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Device Management</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3">Manage devices where you're currently logged in. You can log out from any device except your current session.</p>
                    <div id="devices-list">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <button type="button" class="btn btn-danger" id="revoke-all-devices">
                        <i class="isax isax-logout me-2"></i>Log Out All Other Devices
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Account Activity Modal -->
    <div class="modal fade" id="acc-activity" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Account Activity</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3">Recent activity on your account.</p>
                    <div id="activity-list">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Account Modal -->
    <div class="modal fade" id="delete-account" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="isax isax-warning-2 me-2"></i>Delete Account</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <strong>Warning!</strong> This action is permanent and cannot be undone. All your data, bookings, and preferences will be permanently deleted.
                    </div>
                    <form id="delete-account-form">
                        <div class="mb-3">
                            <label class="form-label">Enter your password to confirm</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type <strong>DELETE</strong> to confirm</label>
                            <input type="text" class="form-control" name="confirmation" placeholder="DELETE" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="isax isax-trash me-2"></i>Permanently Delete My Account
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Auto-focus helper for digit inputs
        function setupDigitInputs(selector) {
            document.querySelectorAll(selector).forEach((input, index, inputs) => {
                input.addEventListener('input', function() {
                    if (this.value.length === 1 && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                });
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && this.value === '' && index > 0) {
                        inputs[index - 1].focus();
                    }
                });
            });
        }

        setupDigitInputs('.email-digit');
        setupDigitInputs('.sms-digit');
        setupDigitInputs('.phone-digit');
        setupDigitInputs('.new-email-digit');

        function getCode(selector) {
            let code = '';
            document.querySelectorAll(selector).forEach(d => code += d.value);
            return code;
        }

        // Email 2FA
        document.getElementById('send-email-code')?.addEventListener('click', function() {
            const email = document.getElementById('email-2fa-input').value;
            if (!email) { alert('Please enter an email address'); return; }

            this.disabled = true;
            this.textContent = 'Sending...';

            fetch('{{ route("security-settings.2fa.send", "email") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ identifier: email })
            })
            .then(r => r.json())
            .then(data => {
                this.disabled = false;
                this.textContent = 'Resend';
                if (data.success) {
                    document.getElementById('email-code-section').style.display = 'block';
                    alert(data.message + (data.debug_code ? ' (Debug: ' + data.debug_code + ')' : ''));
                } else {
                    alert(data.message);
                }
            })
            .catch(() => { this.disabled = false; this.textContent = 'Send Code'; alert('Error'); });
        });

        document.getElementById('verify-email-code')?.addEventListener('click', function() {
            const code = getCode('.email-digit');
            if (code.length !== 6) { alert('Please enter all 6 digits'); return; }

            this.disabled = true;
            fetch('{{ route("security-settings.2fa.verify", "email") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ code: code })
            })
            .then(r => r.json())
            .then(data => {
                this.disabled = false;
                alert(data.message);
                if (data.success) location.reload();
            });
        });

        document.getElementById('disable-email-2fa')?.addEventListener('click', function() {
            if (!confirm('Disable email 2FA?')) return;
            fetch('{{ route("security-settings.2fa.disable", "email") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            })
            .then(r => r.json())
            .then(data => { alert(data.message); if (data.success) location.reload(); });
        });

        // SMS 2FA
        document.getElementById('send-sms-code')?.addEventListener('click', function() {
            const phone = document.getElementById('sms-2fa-input').value;
            if (!phone) { alert('Please enter a phone number'); return; }

            this.disabled = true;
            this.textContent = 'Sending...';

            fetch('{{ route("security-settings.2fa.send", "sms") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ identifier: phone })
            })
            .then(r => r.json())
            .then(data => {
                this.disabled = false;
                this.textContent = 'Resend';
                if (data.success) {
                    document.getElementById('sms-code-section').style.display = 'block';
                    alert(data.message + (data.debug_code ? ' (Debug: ' + data.debug_code + ')' : ''));
                } else {
                    alert(data.message);
                }
            })
            .catch(() => { this.disabled = false; this.textContent = 'Send Code'; alert('Error'); });
        });

        document.getElementById('verify-sms-code')?.addEventListener('click', function() {
            const code = getCode('.sms-digit');
            if (code.length !== 6) { alert('Please enter all 6 digits'); return; }

            this.disabled = true;
            fetch('{{ route("security-settings.2fa.verify", "sms") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ code: code })
            })
            .then(r => r.json())
            .then(data => {
                this.disabled = false;
                alert(data.message);
                if (data.success) location.reload();
            });
        });

        document.getElementById('disable-sms-2fa')?.addEventListener('click', function() {
            if (!confirm('Disable SMS 2FA?')) return;
            fetch('{{ route("security-settings.2fa.disable", "sms") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            })
            .then(r => r.json())
            .then(data => { alert(data.message); if (data.success) location.reload(); });
        });

        // Change Password
        document.getElementById('change-password-form')?.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = {};
            formData.forEach((v, k) => data[k] = v);

            fetch('{{ route("security-settings.change-password") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(data)
            })
            .then(r => r.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('changePassword')).hide();
                    this.reset();
                }
            });
        });

        // Phone verification
        document.getElementById('send-phone-code')?.addEventListener('click', function() {
            const phone = document.getElementById('phone-input').value;
            if (!phone) { alert('Please enter a phone number'); return; }

            this.disabled = true;
            fetch('{{ route("security-settings.phone.send-code") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ phone: phone })
            })
            .then(r => r.json())
            .then(data => {
                this.disabled = false;
                this.textContent = 'Resend';
                if (data.success) {
                    document.getElementById('phone-code-section').style.display = 'block';
                    alert(data.message + (data.debug_code ? ' (Debug: ' + data.debug_code + ')' : ''));
                }
            });
        });

        document.getElementById('verify-phone-code')?.addEventListener('click', function() {
            const code = getCode('.phone-digit');
            if (code.length !== 6) { alert('Please enter all 6 digits'); return; }

            fetch('{{ route("security-settings.phone.verify") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ code: code })
            })
            .then(r => r.json())
            .then(data => {
                alert(data.message);
                if (data.success) location.reload();
            });
        });

        document.getElementById('remove-phone')?.addEventListener('click', function() {
            if (!confirm('Remove phone number?')) return;
            fetch('{{ route("security-settings.phone.remove") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            })
            .then(r => r.json())
            .then(data => { alert(data.message); if (data.success) location.reload(); });
        });

        // Email change
        document.getElementById('send-new-email-code')?.addEventListener('click', function() {
            const email = document.getElementById('new-email-input').value;
            if (!email) { alert('Please enter an email'); return; }

            this.disabled = true;
            fetch('{{ route("security-settings.email.send-code") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ email: email })
            })
            .then(r => r.json())
            .then(data => {
                this.disabled = false;
                this.textContent = 'Resend';
                if (data.success) {
                    document.getElementById('new-email-code-section').style.display = 'block';
                    alert(data.message);
                }
            });
        });

        document.getElementById('verify-new-email-code')?.addEventListener('click', function() {
            const code = getCode('.new-email-digit');
            if (code.length !== 6) { alert('Please enter all 6 digits'); return; }

            fetch('{{ route("security-settings.email.verify") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ code: code })
            })
            .then(r => r.json())
            .then(data => {
                alert(data.message);
                if (data.success) location.reload();
            });
        });

        // Device Management
        const deviceModal = document.getElementById('device-management');
        deviceModal?.addEventListener('show.bs.modal', function() {
            loadDevices();
        });

        function loadDevices() {
            const devicesList = document.getElementById('devices-list');
            devicesList.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>';

            fetch('{{ route("security-settings.devices") }}')
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.devices.length > 0) {
                        let html = '<div class="list-group">';
                        data.devices.forEach(device => {
                            html += `
                                <div class="list-group-item d-flex justify-content-between align-items-start">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold">
                                            <i class="isax isax-${device.device === 'Mobile' ? 'mobile' : (device.device === 'Tablet' ? 'tablet' : 'monitor')} me-2"></i>
                                            ${device.browser} on ${device.platform}
                                            ${device.is_current ? '<span class="badge bg-success ms-2">Current</span>' : ''}
                                        </div>
                                        <small class="text-muted">
                                            IP: ${device.ip_address} • Last active: ${device.last_activity}
                                        </small>
                                    </div>
                                    ${!device.is_current ? `<button class="btn btn-sm btn-outline-danger revoke-device" data-id="${device.id}">Log Out</button>` : ''}
                                </div>
                            `;
                        });
                        html += '</div>';
                        devicesList.innerHTML = html;

                        // Add event listeners for revoke buttons
                        document.querySelectorAll('.revoke-device').forEach(btn => {
                            btn.addEventListener('click', function() {
                                if (!confirm('Log out from this device?')) return;
                                revokeDevice(this.dataset.id);
                            });
                        });
                    } else {
                        devicesList.innerHTML = '<p class="text-muted text-center">No active sessions found.</p>';
                    }
                })
                .catch(() => {
                    devicesList.innerHTML = '<p class="text-danger text-center">Failed to load devices.</p>';
                });
        }

        function revokeDevice(deviceId) {
            fetch(`/security-settings/devices/${deviceId}/revoke`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            })
            .then(r => r.json())
            .then(data => {
                alert(data.message);
                if (data.success) loadDevices();
            });
        }

        document.getElementById('revoke-all-devices')?.addEventListener('click', function() {
            if (!confirm('Log out from all other devices?')) return;

            fetch('{{ route("security-settings.devices.revoke-all") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
            })
            .then(r => r.json())
            .then(data => {
                alert(data.message);
                if (data.success) loadDevices();
            });
        });

        // Account Activity
        const activityModal = document.getElementById('acc-activity');
        activityModal?.addEventListener('show.bs.modal', function() {
            loadActivity();
        });

        function loadActivity() {
            const activityList = document.getElementById('activity-list');
            activityList.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>';

            fetch('{{ route("security-settings.activity") }}')
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.activities.length > 0) {
                        let html = '<div class="list-group">';
                        data.activities.forEach(activity => {
                            const icon = getActivityIcon(activity.action);
                            html += `
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <i class="isax ${icon} me-2"></i>
                                            <strong>${formatAction(activity.action)}</strong>
                                            ${activity.description ? `<span class="text-muted">- ${activity.description}</span>` : ''}
                                        </div>
                                        <small class="text-muted">${activity.time_ago}</small>
                                    </div>
                                    <small class="text-muted">IP: ${activity.ip_address} • ${activity.created_at}</small>
                                </div>
                            `;
                        });
                        html += '</div>';
                        activityList.innerHTML = html;
                    } else {
                        activityList.innerHTML = '<p class="text-muted text-center">No activity recorded yet.</p>';
                    }
                })
                .catch(() => {
                    activityList.innerHTML = '<p class="text-danger text-center">Failed to load activity.</p>';
                });
        }

        function getActivityIcon(action) {
            const icons = {
                'login': 'isax-login',
                'logout': 'isax-logout',
                'password_change': 'isax-key',
                '2fa_enabled': 'isax-shield-tick',
                '2fa_disabled': 'isax-shield-cross',
                'device_revoked': 'isax-monitor',
                'all_devices_revoked': 'isax-monitor',
                'phone_verified': 'isax-call',
                'email_changed': 'isax-sms',
                'account_deleted': 'isax-trash'
            };
            return icons[action] || 'isax-activity';
        }

        function formatAction(action) {
            return action.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        }

        // Delete Account
        document.getElementById('delete-account-form')?.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = {};
            formData.forEach((v, k) => data[k] = v);

            if (data.confirmation !== 'DELETE') {
                alert('Please type DELETE to confirm');
                return;
            }

            if (!confirm('Are you absolutely sure? This cannot be undone!')) return;

            fetch('{{ route("security-settings.delete-account") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(data)
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    window.location.href = data.redirect || '/';
                } else {
                    alert(data.message);
                }
            });
        });
    });
    </script>

@endsection