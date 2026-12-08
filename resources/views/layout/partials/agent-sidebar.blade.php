{{-- Agent Sidebar Partial --}}
{{-- Usage: @include('layout.partials.agent-sidebar', ['activePage' => 'dashboard']) --}}
{{-- activePage options: dashboard, listings, hotel-booking, car-booking, cruise-booking, tour-booking, flight-booking, bus-booking, enquiries, earnings, reviews, profile, settings, account-settings, security-settings, plans-settings --}}

<div class="col-xl-3 col-lg-4 theiaStickySidebar">
    <div class="card user-sidebar agent-sidebar mb-4 mb-lg-0">
        <div class="card-header user-sidebar-header text-center bg-gray-transparent">
            <div class="agent-profile d-inline-flex">
                <img src="{{ $agent && $agent->avatar ? asset($agent->avatar) : URL::asset('build/img/users/user-43.jpg') }}" alt="image" class="img-fluid rounded-circle">
                <a href="{{ route('agent.settings') }}" class="avatar avatar-sm rounded-circle btn btn-primary d-flex align-items-center justify-content-center p-0"><i class="isax isax-edit-2 fs-14"></i></a>
            </div>
            <h6 class="fs-16">{{ $agent->name ?? auth()->user()->name }}</h6>
            <p class="fs-14 mb-2">Member Since {{ $agent ? $agent->created_at->format('d M Y') : auth()->user()->created_at->format('d M Y') }}</p>
            <div class="d-flex align-items-center justify-content-center notify-item">
                <a href="{{ route('agent.notifications') }}" class="rounded-circle btn btn-white d-flex align-items-center justify-content-center p-0 me-2 position-relative">
                    <i class="isax isax-notification-bing5 fs-20"></i>
                    <span class="position-absolute p-1 bg-secondary rounded-circle"></span>
                </a>
                <a href="{{ route('agent.chat') }}" class="rounded-circle btn btn-white d-flex align-items-center justify-content-center p-0 position-relative">
                    <i class="isax isax-message-square5 fs-20"></i>
                    <span class="position-absolute p-1 bg-danger rounded-circle"></span>
                </a>
            </div>
        </div>
        <div class="card-body user-sidebar-body">
            <ul>
                {{-- Main Section --}}
                <li class="menu-title"><span>Main</span></li>
                <li>
                    <a href="{{ route('agent.dashboard') }}" class="d-flex align-items-center {{ ($activePage ?? '') == 'dashboard' ? 'active' : '' }}">
                        <i class="isax isax-grid-55 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="submenu {{ in_array($activePage ?? '', ['hotel-booking', 'car-booking', 'cruise-booking', 'tour-booking', 'flight-booking', 'bus-booking']) ? 'active' : '' }}">
                    <a href="#" class="d-block"><i class="isax isax-calendar-tick5 me-2"></i><span>My Bookings</span><span class="menu-arrow"></span></a>
                    <ul>
                        <li>
                            <a href="{{ route('agent.hotel-booking') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'hotel-booking' ? 'active' : '' }}">Hotels</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.car-booking') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'car-booking' ? 'active' : '' }}">Cars</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.cruise-booking') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'cruise-booking' ? 'active' : '' }}">Cruise</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.tour-booking') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'tour-booking' ? 'active' : '' }}">Tour</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.flight-booking') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'flight-booking' ? 'active' : '' }}">Flights</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.bus-booking') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'bus-booking' ? 'active' : '' }}">Bus</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="{{ route('agent.reviews') }}" class="d-flex align-items-center {{ ($activePage ?? '') == 'reviews' ? 'active' : '' }}">
                        <i class="isax isax-star-15 me-2"></i>My Reviews
                    </a>
                </li>
                <li>
                    <a href="{{ route('agent.chat') }}" class="d-flex align-items-center {{ ($activePage ?? '') == 'messages' ? 'active' : '' }}">
                        <i class="isax isax-message-square5 me-2"></i>Messages
                    </a>
                </li>
                <li>
                    <a href="{{ route('agent.listings') }}" class="d-flex align-items-center {{ ($activePage ?? '') == 'listings' ? 'active' : '' }}">
                        <i class="isax isax-building-3 me-2"></i>My Listings
                    </a>
                </li>
                <li class="submenu {{ in_array($activePage ?? '', ['add-hotel', 'add-car', 'add-flight', 'add-tour', 'add-cruise', 'add-bus', 'add-airbnb']) ? 'active' : '' }}">
                    <a href="#" class="d-block"><i class="isax isax-add-circle5 me-2"></i><span>Add Listing</span><span class="menu-arrow"></span></a>
                    <ul>
                        <li>
                            <a href="{{ route('agent.add-hotel') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'add-hotel' ? 'active' : '' }}">Hotel</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.add-airbnb') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'add-airbnb' ? 'active' : '' }}">Airbnb / Rental</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.add-car') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'add-car' ? 'active' : '' }}">Car</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.add-tour') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'add-tour' ? 'active' : '' }}">Tour</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.add-cruise') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'add-cruise' ? 'active' : '' }}">Cruise</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.add-flight') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'add-flight' ? 'active' : '' }}">Flight</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.add-bus') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'add-bus' ? 'active' : '' }}">Bus</a>
                        </li>
                    </ul>
                </li>

                {{-- Finance Section --}}
                <li class="menu-title"><span>Finance</span></li>
                <li>
                    <a href="{{ route('agent.earnings') }}" class="d-flex align-items-center {{ ($activePage ?? '') == 'earnings' ? 'active' : '' }}">
                        <i class="isax isax-wallet-add-15 me-2"></i>Wallet
                    </a>
                </li>
                <li>
                    <a href="{{ route('agent.plans-settings') }}" class="d-flex align-items-center {{ ($activePage ?? '') == 'plans-settings' ? 'active' : '' }}">
                        <i class="isax isax-card5 me-2"></i>Payments
                    </a>
                </li>

                {{-- Account Section --}}
                <li class="menu-title"><span>Account</span></li>
                <li>
                    <a href="{{ route('agent.profile') }}" class="d-flex align-items-center {{ ($activePage ?? '') == 'profile' ? 'active' : '' }}">
                        <i class="isax isax-user5 me-2"></i>My Profile
                    </a>
                </li>
                <li>
                    <a href="{{ route('agent.notifications') }}" class="d-flex align-items-center {{ ($activePage ?? '') == 'notifications' ? 'active' : '' }}">
                        <i class="isax isax-notification-bing5 me-2"></i>Notifications
                    </a>
                </li>
                <li class="submenu {{ in_array($activePage ?? '', ['settings', 'account-settings', 'security-settings', 'plans-settings']) ? 'active' : '' }}">
                    <a href="#" class="d-block"><i class="isax isax-setting-25 me-2"></i><span>Settings</span><span class="menu-arrow"></span></a>
                    <ul>
                        <li>
                            <a href="{{ route('agent.settings') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'settings' ? 'active' : '' }}">Edit Profile</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.account-settings') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'account-settings' ? 'active' : '' }}">Account Settings</a>
                        </li>
                        <li>
                            <a href="{{ route('agent.security-settings') }}" class="fs-14 d-inline-flex align-items-center {{ ($activePage ?? '') == 'security-settings' ? 'active' : '' }}">Security</a>
                        </li>
                    </ul>
                </li>
                <li class="logout-link">
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link d-flex align-items-center pb-0 text-decoration-none">
                            <i class="isax isax-logout-15 me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Agent sidebar submenu toggle handler
    const sidebar = document.querySelector('.user-sidebar.agent-sidebar');
    if (!sidebar) return;
    
    // Handle submenu toggle clicks
    sidebar.querySelectorAll('li.submenu > a').forEach(function(trigger) {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const parentLi = this.parentElement;
            const submenuUl = this.nextElementSibling;
            
            if (!submenuUl || submenuUl.tagName !== 'UL') return;
            
            // Toggle current submenu
            if (this.classList.contains('subdrop')) {
                // Close this submenu
                this.classList.remove('subdrop');
                submenuUl.style.display = 'none';
            } else {
                // Close all other submenus first
                sidebar.querySelectorAll('li.submenu > a.subdrop').forEach(function(otherTrigger) {
                    otherTrigger.classList.remove('subdrop');
                    const otherUl = otherTrigger.nextElementSibling;
                    if (otherUl) otherUl.style.display = 'none';
                });
                
                // Open this submenu
                this.classList.add('subdrop');
                submenuUl.style.display = 'block';
            }
        });
    });
    
    // Auto-expand active submenus on page load
    sidebar.querySelectorAll('li.submenu.active > a').forEach(function(trigger) {
        const submenuUl = trigger.nextElementSibling;
        if (submenuUl && submenuUl.tagName === 'UL') {
            trigger.classList.add('subdrop');
            submenuUl.style.display = 'block';
        }
    });
});
</script>
@endpush
