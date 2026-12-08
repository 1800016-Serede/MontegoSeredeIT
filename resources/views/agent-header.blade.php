@php
    // Get current agent
    $currentAgent = \App\Models\Agent::where('user_id', auth()->id())->first();
    
    // Dynamic notifications for agent
    $agentNotifications = \App\Models\Notification::where('user_id', auth()->id())
        ->where('is_read', false)
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();
    $notificationCount = $agentNotifications->count();
    
    // Get unread message count
    $unreadMessages = \App\Models\Message::where('receiver_id', auth()->id())
        ->where('is_read', false)
        ->count();
@endphp

<!-- Agent Header Bar -->
<div class="agent-header-bar">
    <div class="container-fluid px-4">
        <div class="agent-header-content">
            <!-- Logo & Page Title -->
            <div class="agent-header-left">
                <a href="{{ route('agent.dashboard') }}" class="agent-logo me-3">
                    <img src="{{ URL::asset(\App\Models\Setting::getValue('system_logo_dark', 'build/img/logo-dark.svg')) }}" alt="Logo" height="32">
                </a>
                <h4 class="agent-page-title mb-0">
                    @if(isset($pageTitle))
                        {{ $pageTitle }}
                    @elseif(isset($page))
                        {{ ucwords(str_replace(['-', '_'], ' ', str_replace('agent-', '', $page))) }}
                    @else
                        Agent Dashboard
                    @endif
                </h4>
            </div>

            <!-- Search Bar -->
            <div class="agent-header-center">
                <div class="agent-search-box">
                    <i class="isax isax-search-normal-15"></i>
                    <input type="text" class="form-control" id="agentGlobalSearch" placeholder="Search listings, bookings...">
                </div>
            </div>

            <!-- Right Side: Quick Actions, Notifications & User -->
            <div class="agent-header-right">
                <!-- Add New Listing -->
                <div class="dropdown">
                    <a href="javascript:void(0);" class="agent-header-btn btn btn-primary btn-sm" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="isax isax-add me-1"></i>
                        <span class="d-none d-md-inline">Add Listing</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="{{ route('agent.add-hotel') }}"><i class="isax isax-building-45 me-2"></i> Hotel</a>
                        <a class="dropdown-item" href="{{ route('agent.add-flight') }}"><i class="isax isax-airplane5 me-2"></i> Flight</a>
                        <a class="dropdown-item" href="{{ route('agent.add-tour') }}"><i class="isax isax-map-15 me-2"></i> Tour</a>
                        <a class="dropdown-item" href="{{ route('agent.add-car') }}"><i class="isax isax-car5 me-2"></i> Car</a>
                        <a class="dropdown-item" href="{{ route('agent.add-cruise') }}"><i class="isax isax-ship5 me-2"></i> Cruise</a>
                        <a class="dropdown-item" href="{{ route('agent.add-bus') }}"><i class="isax isax-bus5 me-2"></i> Bus</a>
                        <a class="dropdown-item" href="{{ route('agent.add-airbnb') }}"><i class="isax isax-home-25 me-2"></i> Airbnb</a>
                    </div>
                </div>

                <!-- Messages -->
                <a href="{{ route('agent.chat') }}" class="agent-header-icon" title="Messages">
                    <i class="isax isax-message-square5"></i>
                    @if($unreadMessages > 0)
                    <span class="notification-badge">{{ $unreadMessages > 9 ? '9+' : $unreadMessages }}</span>
                    @endif
                </a>

                <!-- Notifications -->
                <div class="agent-notifications dropdown">
                    <a href="javascript:void(0);" class="agent-header-icon" data-bs-toggle="dropdown" aria-expanded="false">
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
                            @forelse($agentNotifications as $notification)
                            <a href="{{ $notification->action_url ?? route('agent.notifications') }}" class="notification-item unread" data-notification-id="{{ $notification->id }}">
                                <div class="notification-icon {{ \App\Http\Controllers\AgentNotificationController::getBadgeColor($notification->type) }}">
                                    <i class="isax {{ \App\Http\Controllers\AgentNotificationController::getIconClass($notification->type) }}"></i>
                                </div>
                                <div class="notification-content">
                                    <p class="mb-1">{{ $notification->message }}</p>
                                    <span class="text-muted fs-12">{{ $notification->created_at->diffForHumans() }}</span>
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
                            <a href="{{ route('agent.notifications') }}">View All Notifications</a>
                        </div>
                    </div>
                </div>

                <!-- User Dropdown -->
                <div class="agent-user-dropdown dropdown">
                    <a href="javascript:void(0);" class="agent-user-btn" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="agent-user-avatar">
                            @if($currentAgent && $currentAgent->avatar)
                                <img src="{{ asset($currentAgent->avatar) }}" alt="Agent">
                            @elseif(Auth::user()->profile_image)
                                <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="User">
                            @else
                                <span class="avatar-initials">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            @endif
                        </div>
                        <div class="agent-user-info d-none d-md-block">
                            <span class="agent-user-name">{{ $currentAgent ? $currentAgent->name : Auth::user()->name }}</span>
                            <span class="agent-user-role">Travel Agent</span>
                        </div>
                        <i class="isax isax-arrow-down-15 ms-1"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end user-dropdown">
                        <div class="dropdown-header">
                            <h6 class="mb-0">{{ $currentAgent ? $currentAgent->name : Auth::user()->name }}</h6>
                            <span class="text-muted fs-12">{{ Auth::user()->email }}</span>
                        </div>
                        <a class="dropdown-item" href="{{ route('agent.dashboard') }}">
                            <i class="isax isax-grid-55 me-2"></i> Dashboard
                        </a>
                        <a class="dropdown-item" href="{{ route('agent.profile') }}">
                            <i class="isax isax-user5 me-2"></i> My Profile
                        </a>
                        <a class="dropdown-item" href="{{ route('agent.settings') }}">
                            <i class="isax isax-setting-25 me-2"></i> Settings
                        </a>
                        <a class="dropdown-item" href="{{ route('agent.earnings') }}">
                            <i class="isax isax-wallet-add-15 me-2"></i> Earnings
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ url('/') }}">
                            <i class="isax isax-home5 me-2"></i> Back to Website
                        </a>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('agent-logout-form').submit();">
                            <i class="isax isax-logout5 me-2"></i> Logout
                        </a>
                        <form id="agent-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Agent Layout Styles */
.agent-header-bar {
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

/* Agent page content wrapper - add top padding for fixed header */
body.agent-page .content {
    padding-top: 70px;
    min-height: 100vh;
}

/* Override container for agent pages */
body.agent-page .content > .container {
    max-width: 100%;
    padding-left: 0;
    padding-right: 0;
}

/* Agent sidebar sticky behavior */
body.agent-page .theiaStickySidebar {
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

/* Agent main content area */
body.agent-page .content > .container > .row {
    margin: 0;
    flex-wrap: nowrap;
}

body.agent-page .content .col-xl-3.col-lg-4.theiaStickySidebar {
    flex: 0 0 280px;
    max-width: 280px;
    padding: 0;
}

body.agent-page .content .col-xl-9.col-lg-8 {
    flex: 1;
    max-width: calc(100% - 280px);
    margin-left: 280px;
    padding: 20px 24px;
    overflow-x: hidden;
}

/* Fix card layouts in agent content area */
body.agent-page .content .col-xl-9.col-lg-8 .card {
    width: 100%;
    max-width: 100%;
    margin-bottom: 1.5rem;
}

body.agent-page .content .col-xl-9.col-lg-8 .row {
    flex-wrap: wrap !important;
    margin-left: -12px;
    margin-right: -12px;
}

body.agent-page .content .col-xl-9.col-lg-8 .row > [class*="col-"] {
    padding-left: 12px;
    padding-right: 12px;
}

/* Sidebar card styling for agent */
body.agent-page .user-sidebar.agent-sidebar {
    border-radius: 0;
    border: none;
    margin-bottom: 0 !important;
    box-shadow: none;
}

body.agent-page .user-sidebar .card-header {
    border-radius: 0;
}

/* Scrollbar styling for sidebar */
body.agent-page .theiaStickySidebar::-webkit-scrollbar {
    width: 6px;
}

body.agent-page .theiaStickySidebar::-webkit-scrollbar-track {
    background: transparent;
}

body.agent-page .theiaStickySidebar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

body.agent-page .theiaStickySidebar::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

.agent-header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.agent-header-left {
    display: flex;
    align-items: center;
    flex: 0 0 auto;
}

.agent-logo img {
    height: 32px;
}

.agent-page-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1a1a2e;
    margin: 0;
    padding-left: 16px;
    border-left: 1px solid #e9ecef;
}

.agent-header-center {
    flex: 1 1 auto;
    max-width: 400px;
}

.agent-search-box {
    position: relative;
}

.agent-search-box i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 18px;
}

.agent-search-box .form-control {
    padding: 10px 16px 10px 44px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    background: #f8f9fa;
    font-size: 14px;
    transition: all 0.2s;
}

.agent-search-box .form-control:focus {
    background: #fff;
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}

.agent-header-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

.agent-header-btn {
    display: flex;
    align-items: center;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
}

/* Notifications */
.agent-header-icon {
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

.agent-header-icon:hover {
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
    color: #fff;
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
.agent-user-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 12px 6px 6px;
    border-radius: 8px;
    background: #f8f9fa;
    transition: all 0.2s;
}

.agent-user-btn:hover {
    background: #e9ecef;
}

.agent-user-avatar {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    overflow: hidden;
    background: linear-gradient(135deg, #0d6efd, #6610f2);
    display: flex;
    align-items: center;
    justify-content: center;
}

.agent-user-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-initials {
    color: #fff;
    font-weight: 600;
    font-size: 14px;
}

.agent-user-info {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.agent-user-name {
    font-size: 13px;
    font-weight: 600;
    color: #212529;
}

.agent-user-role {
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
    body.agent-page .theiaStickySidebar {
        width: 260px;
    }
    
    body.agent-page .content .col-xl-3.col-lg-4.theiaStickySidebar {
        flex: 0 0 260px;
        max-width: 260px;
    }
    
    body.agent-page .content .col-xl-9.col-lg-8 {
        max-width: calc(100% - 260px);
        margin-left: 260px;
    }
}

@media (max-width: 768px) {
    .agent-header-bar {
        padding: 10px 16px;
    }
    
    .agent-header-center {
        display: none;
    }
    
    .agent-page-title {
        font-size: 1rem;
        padding-left: 12px;
    }
    
    .agent-logo {
        display: none;
    }
    
    body.agent-page .theiaStickySidebar {
        position: relative !important;
        top: 0 !important;
        width: 100%;
        height: auto;
        padding: 15px;
    }
    
    body.agent-page .content .col-xl-3.col-lg-4.theiaStickySidebar {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    body.agent-page .content .col-xl-9.col-lg-8 {
        max-width: 100%;
        margin-left: 0;
        padding: 15px;
    }
    
    body.agent-page .content > .container > .row {
        flex-wrap: wrap;
    }
}
</style>

<script>
// Add agent-page class to body for styling
document.body.classList.add('agent-page');

// Mark all notifications as read
document.getElementById('markAllRead')?.addEventListener('click', function() {
    fetch('{{ route("agent.notifications.mark-all-read") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelectorAll('.notification-item.unread').forEach(item => {
                item.classList.remove('unread');
            });
            const badge = document.getElementById('notificationBadge');
            if (badge) badge.style.display = 'none';
            this.textContent = 'All caught up!';
            this.style.color = '#198754';
        }
    });
});

// Mark single notification as read when clicked
document.querySelectorAll('.notification-item[data-notification-id]').forEach(item => {
    item.addEventListener('click', function() {
        const id = this.getAttribute('data-notification-id');
        fetch(`{{ url('agent/notifications/mark-read') }}/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            }
        });
    });
});
</script>
