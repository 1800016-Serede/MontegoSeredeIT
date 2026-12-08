<div class="card user-sidebar agent-sidebar mb-4 mb-lg-0 sidebar-gradient">
    <style>
        .sidebar-gradient {
            background-color: #00002E;
            border: none;
        }
        
        .user-sidebar-header {
            background: rgba(255, 255, 255, 0.15) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .user-sidebar-header h6,
        .user-sidebar-header p {
            color: white;
        }
        
        .user-sidebar-body {
            background: rgba(255, 255, 255, 0.08);
            padding: 0 !important;
        }
        
        .user-sidebar-body ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .user-sidebar-body > ul > li:first-child {
            border-top: none;
        }
        
        .sidebar-category-header {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 16px 8px;
            margin: 8px 0 0 0;
            display: block;
        }
        
        .user-sidebar-body > ul > li {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .user-sidebar-body > ul > li:last-child {
            border-bottom: none;
        }
        
        .user-sidebar-body a {
            color: rgba(255, 255, 255, 0.85);
            padding: 12px 16px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            text-decoration: none;
        }
        
        .user-sidebar-body a:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
            padding-left: 20px;
        }
        
        .user-sidebar-body a.active {
            background-color: rgba(255, 255, 255, 0.25);
            color: white;
            font-weight: 500;
            border-left: 3px solid white;
            padding-left: 16px;
        }
        
        .user-sidebar-body .submenu a {
            padding: 12px 16px;
        }
        
        .user-sidebar-body .submenu a.subdrop {
            background-color: rgba(255, 255, 255, 0.15);
        }
        
        .user-sidebar-body .submenu > ul {
            background-color: rgba(0, 0, 0, 0.15);
            padding: 0;
        }
        
        .user-sidebar-body .submenu > ul li {
            border-top: none !important;
        }
        
        .user-sidebar-body .submenu > ul a {
            color: rgba(255, 255, 255, 0.8);
            padding-left: 32px;
            font-size: 0.9rem;
        }
        
        .user-sidebar-body .submenu > ul a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            padding-left: 36px;
        }
        
        .user-sidebar-body .submenu > ul a.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        .menu-arrow {
            margin-left: auto;
            transition: transform 0.3s ease;
            display: inline-block;
        }
        
        .submenu a.subdrop .menu-arrow {
            transform: rotate(180deg);
        }
        
        .user-sidebar-body i {
            width: 20px;
            text-align: center;
        }
        
        .logout-link {
            border-top: 2px solid rgba(255, 255, 255, 0.2);
            margin-top: 8px;
        }
        
        .logout-link button {
            color: rgba(255, 255, 255, 0.9);
            padding: 12px 16px;
            width: 100%;
            justify-content: flex-start;
        }
        
        .logout-link button:hover {
            background-color: rgba(255, 0, 0, 0.2);
            color: white;
        }
    </style>

    <div class="card-header user-sidebar-header text-center">
        <div class="agent-profile d-inline-flex">
            <img src="{{ Auth::user()->avatar ? asset('storage/avatars/' . Auth::user()->avatar) : URL::asset('build/img/users/user-01.jpg') }}" alt="Profile Image" class="img-fluid rounded-circle" style="border: 3px solid rgba(255, 255, 255, 0.3);">
            <a href="{{url('admin-settings')}}" class="avatar avatar-sm rounded-circle btn d-flex align-items-center justify-content-center p-0" style="background-color: rgba(255, 255, 255, 0.2); color: white; margin-left: -10px; border: 2px solid rgba(255, 255, 255, 0.3);"><i class="isax isax-edit-2 fs-14"></i></a>
        </div>
        <h6 class="fs-16 mt-3">{{ Auth::user()->name }}</h6>
        <p class="fs-14 mb-2">Member Since {{ Auth::user()->created_at->format('d M Y') }}</p>
        <div class="d-flex align-items-center justify-content-center notify-item gap-2">
            <a href="{{url('admin-notifications')}}" class="rounded-circle btn d-flex align-items-center justify-content-center p-0 position-relative" style="background-color: rgba(255, 255, 255, 0.2); color: white; width: 36px; height: 36px;">
                <i class="isax isax-notification-bing5 fs-20"></i>
                <span class="position-absolute p-1 bg-danger rounded-circle" style="width: 8px; height: 8px;"></span>
            </a>
            <a href="{{url('admin-chat')}}" class="rounded-circle btn d-flex align-items-center justify-content-center p-0 position-relative" style="background-color: rgba(255, 255, 255, 0.2); color: white; width: 36px; height: 36px;">
                <i class="isax isax-message-square5 fs-20"></i>
                <span class="position-absolute p-1 bg-danger rounded-circle" style="width: 8px; height: 8px;"></span>
            </a>
        </div>
    </div>

    <div class="card-body user-sidebar-body">
        <ul>
            <!-- Dashboard Section -->
            <li>
                <a href="{{url('admin-dashboard')}}" class="d-flex align-items-center {{ (isset($page) && $page === 'admin-dashboard') ? 'active' : '' }}">
                    <i class="isax isax-grid-55 me-2"></i><span>Dashboard</span>
                </a>
            </li>

            <!-- Products & Marketplace Section -->
            <span class="sidebar-category-header">Products & Marketplace</span>
            <li class="submenu">
                <a href="#" class="d-block {{ (isset($page) && in_array($page, ['admin-marketplace-products', 'admin-product-categories', 'admin-product-attributes', 'admin-product-reviews'])) ? 'active subdrop' : '' }}"><i class="isax isax-shopping-bag me-2"></i><span>Product Management</span><span class="menu-arrow">▼</span></a>
                <ul>
                    <!-- Product Home -->
                    <li>
                        <a href="{{ route('admin.marketplace.dashboard') }}" class="d-inline-flex align-items-center">Product Home</a>
                    </li>
                    
                    <!-- Products Submenu -->
                    <li class="submenu">
                        <a href="javascript:void(0);" class="d-block"><i class="isax isax-box me-2"></i>Products<span class="menu-arrow">▼</span></a>
                        <ul>
                            <li>
                                <a href="{{ route('admin.marketplace.products.all') }}" class="d-inline-flex align-items-center">All Products</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.marketplace.products.in-house') }}" class="d-inline-flex align-items-center">In-House Products</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.marketplace.products.marketplace') }}" class="d-inline-flex align-items-center">Marketplace Products</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.marketplace.products.create') }}" class="d-inline-flex align-items-center">Add New Product</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.marketplace.digital-products.create') }}" class="d-inline-flex align-items-center">Add Digital Product</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Product Setup -->
                    <li class="submenu">
                        <a href="javascript:void(0);" class="d-block"><i class="isax isax-setting me-2"></i>Product Setup<span class="menu-arrow">▼</span></a>
                        <ul>
                            <li>
                                <a href="{{ route('admin.product-categories.index') }}" class="d-inline-flex align-items-center">Categories</a>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="d-block">Brands<span class="menu-arrow">▼</span></a>
                                <ul>
                                    <li>
                                        <a href="{{ route('admin.product-brands.index') }}" class="d-inline-flex align-items-center">All Brands</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.product-brands.bulk-import') }}" class="d-inline-flex align-items-center">Bulk Import</a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{ route('admin.product-colors.index') }}" class="d-inline-flex align-items-center">Colors</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.product-attributes.index') }}" class="d-inline-flex align-items-center">Attributes</a>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="d-block">Size Guide<span class="menu-arrow">▼</span></a>
                                <ul>
                                    <li>
                                        <a href="{{ route('admin.size-charts.index') }}" class="d-inline-flex align-items-center">Size Charts</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.measurement-points.index') }}" class="d-inline-flex align-items-center">Measurement Points</a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{ route('admin.product-warranties.index') }}" class="d-inline-flex align-items-center">Warranties</a>
                            </li>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="d-block">Notes<span class="menu-arrow">▼</span></a>
                                <ul>
                                    <li>
                                        <a href="{{ route('admin.product-notes.create') }}" class="d-inline-flex align-items-center">Add Note</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('admin.product-notes.index') }}" class="d-inline-flex align-items-center">Notes List</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>

                    <!-- Product Operations -->
                    <li class="submenu">
                        <a href="javascript:void(0);" class="d-block"><i class="isax isax-activity me-2"></i>Product Operations<span class="menu-arrow">▼</span></a>
                        <ul>
                            <li>
                                <a href="{{ route('admin.marketplace.reviews.index') }}" class="d-inline-flex align-items-center">Product Reviews</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.smart-bar') }}" class="d-inline-flex align-items-center">Smart Bar</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.custom-labels.index') }}" class="d-inline-flex align-items-center">Custom Labels</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.marketplace.products.bulk-import') }}" class="d-inline-flex align-items-center">Bulk Import</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.marketplace.products.bulk-export') }}" class="d-inline-flex align-items-center">Bulk Export</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.marketplace.inventory.index') }}" class="d-inline-flex align-items-center">Inventory</a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>

            <!-- Management Section -->
            <span class="sidebar-category-header">Management</span>
            <li class="submenu">
                <a href="#" class="d-block {{ (isset($page) && in_array($page, ['admin-users', 'admin-agents', 'admin-staff'])) ? 'active subdrop' : '' }}"><i class="isax isax-key-square5 me-2"></i><span>User Management</span><span class="menu-arrow">▼</span></a>
                <ul>
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-users') ? 'active' : '' }}">Users</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.agents.index') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-agents') ? 'active' : '' }}">Agents</a>
                    </li>
                    <li>
                        <a href="{{url('admin-staff')}}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-staff') ? 'active' : '' }}">Staff</a>
                    </li>
                </ul>
            </li>

            <!-- Bookings Section -->
            <span class="sidebar-category-header">Bookings & Services</span>
            <li class="submenu">
                <a href="#" class="d-block {{ (isset($page) && in_array($page, ['admin-hotel-booking','admin-car-booking','admin-cruise-booking','admin-tour-booking','admin-flight-booking','admin-bus-booking'])) ? 'active subdrop' : '' }}"><i class="isax isax-calendar-tick5 me-2"></i><span>Bookings</span><span class="menu-arrow">▼</span></a>
                <ul>
                    <li>
                        <a href="{{url('admin-hotel-booking')}}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-hotel-booking') ? 'active' : '' }}">Hotels</a>
                    </li>
                    <li>
                        <a href="{{url('admin-car-booking')}}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-car-booking') ? 'active' : '' }}">Cars</a>
                    </li>
                    <li>
                        <a href="{{url('admin-cruise-booking')}}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-cruise-booking') ? 'active' : '' }}">Cruise</a>
                    </li>
                    <li>
                        <a href="{{url('admin-tour-booking')}}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-tour-booking') ? 'active' : '' }}">Tours</a>
                    </li>
                    <li>
                        <a href="{{url('admin-flight-booking')}}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-flight-booking') ? 'active' : '' }}">Flights</a>
                    </li>
                    <li>
                        <a href="{{url('admin-bus-booking')}}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-bus-booking') ? 'active' : '' }}">Buses</a>
                    </li>
                    <li>
                        <a href="{{url('admin-montego-foods')}}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-montego-foods') ? 'active' : '' }}">
                            <i class="isax isax-shop-15 me-1"></i>Montego Foods
                        </a>
                    </li>
                </ul>
            </li>
            <li class="submenu">
                <a href="#" class="d-block {{ (isset($page) && in_array($page, ['admin-events', 'admin-event-bookings', 'admin-events-revenue', 'admin-event-checkin'])) ? 'active subdrop' : '' }}">
                    <i class="isax isax-ticket-25 me-2"></i><span>Events</span><span class="menu-arrow">▼</span>
                </a>
                <ul>
                    <li>
                        <a href="{{ route('admin.events.index') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-events') ? 'active' : '' }}">All Events</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.events.create') }}" class="d-inline-flex align-items-center">Create Event</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.events.bookings') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-event-bookings') ? 'active' : '' }}">Event Bookings</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.events.revenue') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-events-revenue') ? 'active' : '' }}">Revenue</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.events.checkin') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-event-checkin') ? 'active' : '' }}">Gate Check-In</a>
                    </li>
                </ul>
            </li>

            <!-- Business Section -->
            <span class="sidebar-category-header">Business</span>
            <li>
                <a href="{{url('admin-payment-gateways')}}" class="d-flex align-items-center {{ (isset($page) && $page === 'admin-payment-gateways') ? 'active' : '' }}">
                    <i class="isax isax-credit-card-15 me-2"></i>Payment Gateways
                </a>
            </li>
            <li>
                <a href="{{url('admin-promotions')}}" class="d-flex align-items-center {{ (isset($page) && $page === 'admin-promotions') ? 'active' : '' }}">
                    <i class="isax isax-ticket-discount5 me-2"></i>Promotions
                </a>
            </li>
            <li>
                <a href="{{ route('admin.expert-applications.index') }}" class="d-flex align-items-center {{ (isset($page) && in_array($page, ['admin-expert-applications', 'admin-expert-application-detail'])) ? 'active' : '' }}">
                    <i class="isax isax-user-tick5 me-2"></i>Expert Applications
                </a>
            </li>

            <!-- Settings & Setup -->
            <span class="sidebar-category-header">Settings & Setup</span>
            <li>
                <a href="{{url('admin-currencies')}}" class="d-flex align-items-center {{ (isset($page) && $page === 'admin-currencies') ? 'active' : '' }}">
                    <i class="isax isax-money-send5 me-2"></i>Currencies
                </a>
            </li>
            <li>
                <a href="{{url('admin-countries')}}" class="d-flex align-items-center {{ (isset($page) && $page === 'admin-countries') ? 'active' : '' }}">
                    <i class="isax isax-global5 me-2"></i>Countries
                </a>
            </li>
            <li class="submenu">
                <a href="#" class="d-block {{ (isset($page) && in_array($page, ['admin-providers', 'admin-mail-settings', 'admin-email-templates', 'admin-auth-settings'])) ? 'active subdrop' : '' }}"><i class="isax isax-setting-25 me-2"></i><span>Configurations</span><span class="menu-arrow">▼</span></a>
                <ul>
                    <li>
                        <a href="{{ route('admin.providers.index') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-providers') ? 'active' : '' }}">API Providers</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.mail-settings.index') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-mail-settings') ? 'active' : '' }}">Mail Settings</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.email-templates.index') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-email-templates') ? 'active' : '' }}">Email Templates</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.auth-settings.index') }}" class="d-inline-flex align-items-centers {{ (isset($page) && $page === 'admin-auth-settings') ? 'active' : '' }}">Auth Settings</a>
                    </li>
                </ul>
            </li>
            <li class="submenu">
                <a href="#" class="d-block {{ (isset($page) && in_array($page, ['admin-website-settings', 'admin-section-settings'])) ? 'active subdrop' : '' }}"><i class="isax isax-image5 me-2"></i><span>Website Settings</span><span class="menu-arrow">▼</span></a>
                <ul>
                    <li>
                        <a href="{{ route('admin.website-settings') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-website-settings') ? 'active' : '' }}">Page Sliders</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.section-settings.index') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-section-settings') ? 'active' : '' }}">Section Settings</a>
                    </li>
                </ul>
            </li>

            <!-- Marketing Section -->
            <span class="sidebar-category-header">Marketing & Content</span>
            <li class="submenu">
                <a href="#" class="d-block {{ (isset($page) && in_array($page, ['admin-corner-notifications', 'admin-marketing-banners', 'admin-partners', 'admin-esim-destinations'])) ? 'active subdrop' : '' }}"><i class="isax isax-magicpen5 me-2"></i><span>Marketing</span><span class="menu-arrow">▼</span></a>
                <ul>
                    <li>
                        <a href="{{ route('admin.corner-notifications.index') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-corner-notifications') ? 'active' : '' }}">
                            <i class="isax isax-notification me-2"></i>Corner Notifications
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.marketing-banners.index') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-marketing-banners') ? 'active' : '' }}">
                            <i class="isax isax-gallery me-2"></i>Marketing Banners
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.esim-destinations.index') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-esim-destinations') ? 'active' : '' }}">
                            <i class="isax isax-simcard me-2"></i>eSIM Destinations
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.partners.index') }}" class="d-inline-flex align-items-center {{ (isset($page) && $page === 'admin-partners') ? 'active' : '' }}">
                            <i class="isax isax-people me-2"></i>Partners
                        </a>
                    </li>
                </ul>
            </li>

            <!-- System Section -->
            <span class="sidebar-category-header">System</span>
            <li>
                <a href="{{url('admin-settings')}}" class="d-flex align-items-center {{ (isset($page) && $page === 'admin-settings') ? 'active' : '' }}">
                    <i class="isax isax-setting-2 me-2"></i> System Settings
                </a>
            </li>
            <li class="logout-link">
                <form method="POST" action="{{ route('logout') }}" class="d-inline w-100">
                    @csrf
                    <button type="submit" class="btn btn-link d-flex align-items-center pb-0 text-decoration-none w-100">
                        <i class="isax isax-logout-15 me-2"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>
