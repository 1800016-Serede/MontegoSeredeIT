@php
    // Dynamic notifications - fetch recent activity
    $recentBookings = \App\Models\Booking::latest()->take(3)->get();
    $recentUsers = \App\Models\User::latest()->take(3)->get();
    
    $adminNotifications = collect();
    
    // Add recent bookings as notifications
    foreach($recentBookings as $booking) {
        $adminNotifications->push([
            'type' => 'booking',
            'icon' => 'isax-ticket5',
            'icon_class' => 'text-white',
            'bg_class' => 'bg-success',
            'message' => 'New booking #' . ($booking->booking_reference ?? $booking->id),
            'time' => $booking->created_at,
            'url' => url('admin-flight-booking')
        ]);
    }
    
    // Add recent users as notifications
    foreach($recentUsers as $user) {
        $adminNotifications->push([
            'type' => 'user',
            'icon' => 'isax-user-add5',
            'icon_class' => 'text-white',
            'bg_class' => 'bg-info',
            'message' => 'New user: ' . $user->name,
            'time' => $user->created_at,
            'url' => route('admin.users.index')
        ]);
    }
    
    // Sort by time and take latest 5
    $adminNotifications = $adminNotifications->sortByDesc('time')->take(5);
    $notificationCount = $adminNotifications->count();
    
    // Get unread message count (admin messages)
    $unreadMessages = \App\Models\Message::where('receiver_id', auth()->id())
        ->where('is_read', false)
        ->count();
        
    // Get pending counts for quick stats
    $pendingAgentApplications = \App\Models\ExpertApplication::where('status', 'pending')->count();
@endphp

<!-- Admin Header Bar -->
<div class="admin-header-bar">
    <div class="container-fluid px-4">
        <div class="admin-header-content">
            <!-- Logo & Page Title -->
            <div class="admin-header-left">
                <a href="{{ route('admin-dashboard') }}" class="admin-logo me-3">
                    <img src="{{ URL::asset(\App\Models\Setting::getValue('system_logo_dark', 'build/img/logo-dark.svg')) }}" alt="Logo" height="32">
                </a>
                <h4 class="admin-page-title mb-0">
                    @if(isset($pageTitle))
                        {{ $pageTitle }}
                    @elseif(isset($page))
                        {{ ucwords(str_replace(['-', '_'], ' ', str_replace('admin-', '', $page))) }}
                    @else
                        Admin Panel
                    @endif
                </h4>
            </div>

            <!-- Search Bar -->
            <div class="admin-header-center">
                <div class="admin-search-box">
                    <i class="isax isax-search-normal-15"></i>
                    <input type="text" class="form-control" id="adminGlobalSearch" placeholder="Search bookings, users, settings...">
                </div>
            </div>

            <!-- Right Side: Quick Actions, Notifications & User -->
            <div class="admin-header-right">
                <!-- Quick Actions -->
                <div class="dropdown">
                    <a href="javascript:void(0);" class="admin-header-btn btn btn-primary btn-sm" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="isax isax-add me-1"></i>
                        <span class="d-none d-md-inline">Quick Actions</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <h6 class="dropdown-header">Manage</h6>
                        <a class="dropdown-item" href="{{ route('admin.users.index') }}"><i class="isax isax-user-octagon5 me-2"></i> Users</a>
                        <a class="dropdown-item" href="{{ route('admin.expert-applications.index') }}">
                            <i class="isax isax-user-tick5 me-2"></i> Agent Applications
                            @if($pendingAgentApplications > 0)
                            <span class="badge bg-warning ms-auto">{{ $pendingAgentApplications }}</span>
                            @endif
                        </a>
                        <a class="dropdown-item" href="{{ route('admin-promotions') }}"><i class="isax isax-discount-shape5 me-2"></i> Promotions</a>
                        <div class="dropdown-divider"></div>
                        <h6 class="dropdown-header">Bookings</h6>
                        <a class="dropdown-item" href="{{ url('admin-hotel-booking') }}"><i class="isax isax-building-45 me-2"></i> Hotel Bookings</a>
                        <a class="dropdown-item" href="{{ url('admin-flight-booking') }}"><i class="isax isax-airplane5 me-2"></i> Flight Bookings</a>
                        <a class="dropdown-item" href="{{ url('admin-tour-booking') }}"><i class="isax isax-map-15 me-2"></i> Tour Bookings</a>
                        <div class="dropdown-divider"></div>
                        <h6 class="dropdown-header">Settings</h6>
                        <a class="dropdown-item" href="{{ route('admin-settings') }}"><i class="isax isax-setting-25 me-2"></i> General Settings</a>
                        <a class="dropdown-item" href="{{ route('admin-payment-gateways') }}"><i class="isax isax-card5 me-2"></i> Payment Gateways</a>
                    </div>
                </div>

                <!-- Messages -->
                <a href="{{ url('admin-messages') }}" class="admin-header-icon" title="Messages">
                    <i class="isax isax-message-square5"></i>
                    @if($unreadMessages > 0)
                    <span class="notification-badge">{{ $unreadMessages > 9 ? '9+' : $unreadMessages }}</span>
                    @endif
                </a>

                <!-- Notifications -->
                <div class="admin-notifications dropdown">
                    <a href="javascript:void(0);" class="admin-header-icon" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="isax isax-notification5"></i>
                        @if($notificationCount > 0)
                        <span class="notification-badge" id="notificationBadge">{{ $notificationCount }}</span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-end notifications-dropdown">
                        <div class="dropdown-header">
                            <h6 class="mb-0">Notifications</h6>
                            <a href="javascript:void(0);" class="text-primary fs-12" id="markAllRead">Mark all as read</a>
                        </div>
                        <div class="dropdown-body" id="notificationsBody">
                            @forelse($adminNotifications as $index => $notification)
                            <a href="{{ $notification['url'] }}" class="notification-item unread" data-notification-id="{{ $index }}">
                                <div class="notification-icon {{ $notification['bg_class'] }}">
                                    <i class="isax {{ $notification['icon'] }} {{ $notification['icon_class'] }}"></i>
                                </div>
                                <div class="notification-content">
                                    <p class="mb-1">{{ $notification['message'] }}</p>
                                    <span class="text-muted fs-12">{{ $notification['time']->diffForHumans() }}</span>
                                </div>
                            </a>
                            @empty
                            <div class="notification-item">
                                <div class="notification-content text-center w-100">
                                    <p class="mb-0 text-muted">No new notifications</p>
                                </div>
                            </div>
                            @endforelse
                        </div>
                        <div class="dropdown-footer">
                            <a href="{{ route('admin-dashboard') }}#recent-activity">View All Activity</a>
                        </div>
                    </div>
                </div>

                <!-- User Dropdown -->
                <div class="admin-user-dropdown dropdown">
                    <a href="javascript:void(0);" class="admin-user-btn" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="admin-user-avatar">
                            @if(Auth::check() && Auth::user()->profile_image)
                                <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="Admin">
                            @else
                                <span class="avatar-initials">{{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 1)) : 'A' }}</span>
                            @endif
                        </div>
                        <div class="admin-user-info d-none d-md-block">
                            <span class="admin-user-name">{{ Auth::check() ? Auth::user()->name : 'Admin' }}</span>
                            <span class="admin-user-role">Administrator</span>
                        </div>
                        <i class="isax isax-arrow-down-15 ms-1"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end user-dropdown">
                        <div class="dropdown-header">
                            <h6 class="mb-0">{{ Auth::check() ? Auth::user()->name : 'Admin' }}</h6>
                            <span class="text-muted fs-12">{{ Auth::check() ? Auth::user()->email : '' }}</span>
                        </div>
                        <a class="dropdown-item" href="{{ route('admin-dashboard') }}">
                            <i class="isax isax-grid-55 me-2"></i> Dashboard
                        </a>
                        <a class="dropdown-item" href="{{ route('admin-account-settings') }}">
                            <i class="isax isax-user5 me-2"></i> My Profile
                        </a>
                        <a class="dropdown-item" href="{{ route('admin-settings') }}">
                            <i class="isax isax-setting-25 me-2"></i> Settings
                        </a>
                        <a class="dropdown-item" href="{{ route('admin-security-settings') }}">
                            <i class="isax isax-shield-tick5 me-2"></i> Security
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ url('/') }}">
                            <i class="isax isax-home5 me-2"></i> Back to Website
                        </a>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                            <i class="isax isax-logout5 me-2"></i> Logout
                        </a>
                        <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Admin Layout Styles */
.admin-header-bar {
    background: #fff;
    border-bottom: 1px solid #e9ecef;
    padding: 12px 24px;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1020;
    box-shadow: 0 2px 4px rgba(0,0,0,0.04);
}

/* Admin page content wrapper - add top padding for fixed header */
body.admin-page .content {
    padding-top: 70px;
    min-height: 100vh;
}

/* Override container for admin pages */
body.admin-page .content > .container {
    max-width: 100%;
    padding-left: 0;
    padding-right: 0;
}

/* Admin sidebar sticky behavior */
body.admin-page .theiaStickySidebar {
    position: fixed !important;
    top: 70px !important;
    left: 0;
    width: 280px;
    height: calc(100vh - 70px);
    overflow-y: auto;
    padding: 20px;
    background: #f8f9fa;
    border-right: 1px solid #e9ecef;
    z-index: 1010;
    transform: none !important;
}

/* Admin main content area */
body.admin-page .content > .container > .row {
    margin: 0;
    flex-wrap: nowrap;
}

body.admin-page .content .col-xl-3.col-lg-4.theiaStickySidebar {
    flex: 0 0 280px;
    max-width: 280px;
    padding: 0;
}

body.admin-page .content .col-xl-9.col-lg-8 {
    flex: 1;
    max-width: calc(100% - 280px);
    margin-left: 280px;
    padding: 20px 24px;
    overflow-x: hidden;
}

/* Fix card layouts in admin content area */
body.admin-page .content .col-xl-9.col-lg-8 .card {
    width: 100%;
    max-width: 100%;
    margin-bottom: 1.5rem;
}

body.admin-page .content .col-xl-9.col-lg-8 .row {
    flex-wrap: wrap !important;
    margin-left: -12px;
    margin-right: -12px;
}

body.admin-page .content .col-xl-9.col-lg-8 .row > [class*="col-"] {
    padding-left: 12px;
    padding-right: 12px;
}

/* Sidebar card styling for admin */
body.admin-page .user-sidebar.agent-sidebar {
    border-radius: 0;
    border: none;
    margin-bottom: 0 !important;
    box-shadow: none;
}

body.admin-page .user-sidebar .card-header {
    border-radius: 0;
}

/* Scrollbar styling for sidebar */
body.admin-page .theiaStickySidebar::-webkit-scrollbar {
    width: 6px;
}

body.admin-page .theiaStickySidebar::-webkit-scrollbar-track {
    background: transparent;
}

body.admin-page .theiaStickySidebar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

body.admin-page .theiaStickySidebar::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

.admin-header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.admin-header-left {
    display: flex;
    align-items: center;
    flex: 0 0 auto;
}

.admin-logo img {
    height: 32px;
}

.admin-page-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1a1a2e;
    margin: 0;
    padding-left: 16px;
    border-left: 1px solid #e9ecef;
}

.admin-header-center {
    flex: 1 1 auto;
    max-width: 400px;
}

.admin-search-box {
    position: relative;
}

.admin-search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 18px;
}

.admin-search-box .form-control {
    padding: 10px 16px 10px 44px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    background: #f8f9fa;
    font-size: 14px;
    transition: all 0.2s;
}

.admin-search-box .form-control:focus {
    background: #fff;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.admin-header-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

.admin-header-btn {
    display: flex;
    align-items: center;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
}

.admin-header-btn .dropdown-menu {
    min-width: 240px;
}

.admin-header-btn .dropdown-header {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #6c757d;
    padding: 8px 16px 4px;
}

/* Notifications */
.admin-header-icon {
    position: relative;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #f8f9fa;
    color: #495057;
    font-size: 20px;
    transition: all 0.2s;
}

.admin-header-icon:hover {
    background: #e9ecef;
    color: #0d6efd;
}

.notification-badge {
    position: absolute;
    top: 4px;
    right: 4px;
    min-width: 18px;
    height: 18px;
    background: #dc3545;
    color: #fff;
    font-size: 10px;
    font-weight: 600;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 4px;
}

.notifications-dropdown {
    width: 340px;
    padding: 0;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    border-radius: 12px;
}

.notifications-dropdown .dropdown-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px;
    border-bottom: 1px solid #e9ecef;
}

.notifications-dropdown .dropdown-body {
    max-height: 300px;
    overflow-y: auto;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 16px;
    border-bottom: 1px solid #f1f3f5;
    transition: background 0.2s;
}

.notification-item:hover {
    background: #f8f9fa;
}

.notification-item.unread {
    background: #f0f7ff;
}

.notification-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.notification-icon i {
    font-size: 18px;
}

.notification-content p {
    font-size: 13px;
    color: #212529;
    line-height: 1.4;
}

.notifications-dropdown .dropdown-footer {
    padding: 12px 16px;
    text-align: center;
    border-top: 1px solid #e9ecef;
}

.notifications-dropdown .dropdown-footer a {
    color: #0d6efd;
    font-size: 13px;
    font-weight: 500;
}

/* User Dropdown */
.admin-user-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 12px 6px 6px;
    border-radius: 8px;
    background: #f8f9fa;
    transition: all 0.2s;
}

.admin-user-btn:hover {
    background: #e9ecef;
}

.admin-user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    overflow: hidden;
    background: linear-gradient(135deg, #dc3545, #fd7e14);
    display: flex;
    align-items: center;
    justify-content: center;
}

.admin-user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-initials {
    color: #fff;
    font-weight: 600;
    font-size: 14px;
}

.admin-user-info {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.admin-user-name {
    font-size: 13px;
    font-weight: 600;
    color: #212529;
}

.admin-user-role {
    font-size: 11px;
    color: #6c757d;
}

.user-dropdown {
    width: 220px;
    padding: 0;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    border-radius: 12px;
}

.user-dropdown .dropdown-header {
    padding: 16px;
    border-bottom: 1px solid #e9ecef;
}

.user-dropdown .dropdown-item {
    padding: 10px 16px;
    font-size: 13px;
    display: flex;
    align-items: center;
}

.user-dropdown .dropdown-item:hover {
    background: #f8f9fa;
}

.user-dropdown .dropdown-divider {
    margin: 0;
}

/* Responsive */
@media (max-width: 991px) {
    body.admin-page .theiaStickySidebar {
        width: 260px;
    }
    
    body.admin-page .content .col-xl-3.col-lg-4.theiaStickySidebar {
        flex: 0 0 260px;
        max-width: 260px;
    }
    
    body.admin-page .content .col-xl-9.col-lg-8 {
        max-width: calc(100% - 260px);
        margin-left: 260px;
    }
}

@media (max-width: 768px) {
    .admin-header-bar {
        padding: 10px 16px;
    }
    
    .admin-header-center {
        display: none;
    }
    
    .admin-page-title {
        font-size: 1rem;
        padding-left: 12px;
    }
    
    .admin-logo {
        display: none;
    }
    
    body.admin-page .theiaStickySidebar {
        position: relative !important;
        top: 0 !important;
        width: 100%;
        height: auto;
        padding: 15px;
    }
    
    body.admin-page .content .col-xl-3.col-lg-4.theiaStickySidebar {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    body.admin-page .content .col-xl-9.col-lg-8 {
        max-width: 100%;
        margin-left: 0;
        padding: 15px;
    }
    
    body.admin-page .content > .container > .row {
        flex-wrap: wrap;
    }
}
</style>

<script>
// Add admin-page class to body for styling
document.body.classList.add('admin-page');

// Notification management using localStorage
const NOTIFICATION_STORAGE_KEY = 'admin_read_notifications';
const NOTIFICATION_TIMESTAMP_KEY = 'admin_notifications_cleared_at';

// Get read notifications from localStorage
function getReadNotifications() {
    const stored = localStorage.getItem(NOTIFICATION_STORAGE_KEY);
    return stored ? JSON.parse(stored) : [];
}

// Save read notifications to localStorage
function saveReadNotifications(notifications) {
    localStorage.setItem(NOTIFICATION_STORAGE_KEY, JSON.stringify(notifications));
}

// Check if notifications were cleared recently (within last 24 hours)
function wasRecentlyCleared() {
    const clearedAt = localStorage.getItem(NOTIFICATION_TIMESTAMP_KEY);
    if (!clearedAt) return false;
    const clearedTime = new Date(clearedAt).getTime();
    const now = new Date().getTime();
    const hoursSinceCleared = (now - clearedTime) / (1000 * 60 * 60);
    return hoursSinceCleared < 24;
}

// Mark all notifications as read
document.getElementById('markAllRead')?.addEventListener('click', function() {
    // Store current timestamp as "cleared at"
    localStorage.setItem(NOTIFICATION_TIMESTAMP_KEY, new Date().toISOString());
    
    // Remove unread class from all notification items
    document.querySelectorAll('.notification-item.unread').forEach(item => {
        item.classList.remove('unread');
    });
    
    // Hide the notification badge
    const badge = document.getElementById('notificationBadge');
    if (badge) {
        badge.style.display = 'none';
    }
    
    // Update the "Mark all as read" link
    this.textContent = 'All caught up!';
    this.style.color = '#198754';
});

// Initialize notifications on page load
document.addEventListener('DOMContentLoaded', function() {
    // If cleared recently, hide badge and mark all as read
    if (wasRecentlyCleared()) {
        document.querySelectorAll('.notification-item.unread').forEach(item => {
            item.classList.remove('unread');
        });
        const badge = document.getElementById('notificationBadge');
        if (badge) badge.style.display = 'none';
        
        const markAllLink = document.getElementById('markAllRead');
        if (markAllLink) {
            markAllLink.textContent = 'All caught up!';
            markAllLink.style.color = '#198754';
        }
    }
    
    // Add click handlers to notification items
    document.querySelectorAll('.notification-item[data-notification-id]').forEach(item => {
        item.addEventListener('click', function() {
            this.classList.remove('unread');
            
            // Update badge count
            const unreadCount = document.querySelectorAll('.notification-item.unread').length;
            const badge = document.getElementById('notificationBadge');
            if (badge) {
                if (unreadCount === 0) {
                    badge.style.display = 'none';
                } else {
                    badge.textContent = unreadCount;
                }
            }
        });
    });
});
</script>
