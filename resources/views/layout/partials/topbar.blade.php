@if (!Route::is(['index-2', 'index-3', 'index-4', 'index-5', 'index-6', 'index-7', 'index', 'index-rtl']))
    <div class="main-header">
        <!-- Header Topbar-->
        <div class="header-topbar text-center bg-transparent">
            <div class="container">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <p class="d-flex align-items-center fw-medium fs-14 mb-2"><i class="isax isax-call5 me-2"></i>{{ __('messages.customer_support') }} : {{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}</p>
                    <div class="d-flex align-items-center">
                        <p class="mb-2 me-3 d-flex align-items-center fw-medium fs-14"><i class="isax isax-message-text-15 me-2"></i>{{ __('messages.email') }} : {{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}</p>
                        @include('layout.partials.preferences-dropdown')
                    </div>
                </div>
            </div>
        </div>
        <!-- /Header Topbar-->

        <!-- Header -->
        <header>
            <div class="container">
                <div class="offcanvas-info">
                    <div class="offcanvas-wrap">
                        <div class="offcanvas-detail">
                            <div class="offcanvas-head">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <a href="{{url('index')}}" class="black-logo-responsive">
                                        <img src="{{ URL::asset(\App\Models\Setting::getValue('system_logo_dark', 'build/img/logo-dark.svg')) }}" alt="logo-img">
                                    </a>
                                    <a href="{{url('index')}}" class="white-logo-responsive">
                                        <img src="{{ URL::asset(\App\Models\Setting::getValue('system_logo_light', 'build/img/logo.svg')) }}" alt="logo-img">
                                    </a>
                                    <div class="offcanvas-close">
                                        <i class="ti ti-x"></i>
                                    </div>
                                </div>
                                <div class="wishlist-info d-flex justify-content-between align-items-center">
                                    <h6 class="fs-16 fw-medium">Wishlist</h6>
                                    <div class="d-flex align-items-center">
                                        <div class="fav-dropdown">
                                            <a href="{{url('wishlist')}}" class="position-relative">
                                                <i class="isax isax-heart"></i><span class="count-icon wishlist-count bg-secondary text-gray-9">@php echo auth()->check() ? \App\Models\Wishlist::where('user_id', auth()->id())->count() : count(session('guest_wishlist', [])) @endphp</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mobile-menu fix mb-3"></div>
                            <div class="offcanvas__contact">
                                <div class="mt-4">
                                    <div class="header-dropdown d-flex flex-fill">
                                        <div class="w-100">
                                            @include('layout.partials.preferences-dropdown')
                                        </div>
                                    </div>
                                    <div><a href="#" class="text-white btn btn-dark w-100 mb-3" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a></div>
                                    <a href="{{url('become-an-expert')}}" class="btn btn-primary w-100">List your property</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="offcanvas-overlay"></div>
                <div class="header-nav">
                    <div class="main-menu-wrapper">
                        <div class="navbar-logo">
                            <a class="logo-white header-logo" href="{{url('index')}}">
                                <img src="{{ URL::asset(\App\Models\Setting::getValue('system_logo_light', 'build/img/logo.svg')) }}" class="logo" alt="Logo">
                            </a>
                            <a class="logo-dark header-logo" href="{{url('index')}}">
                                <img src="{{ URL::asset(\App\Models\Setting::getValue('system_logo_dark', 'build/img/logo-dark.svg')) }}" class="logo" alt="Logo">
                            </a>
                        </div>
                        <nav id="mobile-menu">
                            <ul class="main-nav">

                                <li class="has-submenu mega-innermenu {{ Request::is('faq') ? 'active' : '' }}">
                                    <a href="#">Travel Info<i class="fa-solid fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <h6 class="mb-3"><i class="ti ti-ticket me-2"></i>Booking Travel</h6>
                                                        <ul>
                                                            <li><a href="{{url('faq')}}?q=our+fares">Our Fares</a></li>
                                                            <li><a href="{{url('faq')}}?q=ground+transfers">Ground Transfers</a></li>
                                                            <li><a href="{{url('faq')}}?q=group+bookings">Group Bookings</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <h6 class="mb-3"><i class="ti ti-briefcase me-2"></i>Bag Info</h6>
                                                        <ul>
                                                            <li><a href="{{url('faq')}}?q=carry-on+bags">Carry-on Bags</a></li>
                                                            <li><a href="{{url('faq')}}?q=checked+bags">Checked Bags</a></li>
                                                            <li><a href="{{url('faq')}}?q=prohibited+items">Prohibited Items</a></li>
                                                            <li><a href="{{url('faq')}}?q=bag+claims">Bag Claims</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <h6 class="mb-3"><i class="ti ti-file-certificate me-2"></i>Travel Requirements</h6>
                                                        <ul>
                                                            <li><a href="{{url('faq')}}?q=international+travel">International Travel</a></li>
                                                            <li><a href="{{url('faq')}}?q=immigration+forms">Immigration Forms</a></li>
                                                            <li><a href="{{url('faq')}}?q=real+id">REAL ID</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <h6 class="mb-3"><i class="ti ti-users me-2"></i>Traveling Together</h6>
                                                        <ul>
                                                            <li><a href="{{url('faq')}}?q=group+travel">Group Travel</a></li>
                                                            <li><a href="{{url('faq')}}?q=traveling+with+kids">Traveling with Kids</a></li>
                                                            <li><a href="{{url('faq')}}?q=traveling+with+pets">Traveling with Pets</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                <li class="{{ Request::is('flight-grid', 'flight-list', 'flight-details', 'flight-booking-confirmation', 'add-flight') ? 'active' : ''; }}">
                                    <a href="{{url('flight-grid')}}">{{ __('messages.flights') }}</a>
                                </li>
                                <li class="{{ Request::is('hotels', 'hotel-grid', 'hotel-list', 'hotel-map', 'hotel-details', 'booking-confirmation', 'add-hotel') ? 'active' : ''; }}">
                                    <a href="{{url('hotels')}}">{{ __('messages.hotels') }}</a>
                                </li>
                                <li class="{{ Request::is('car-grid', 'car-list', 'car-map', 'car-details', 'car-booking-confirmation', 'add-car') ? 'active' : ''; }}">
                                    <a href="{{url('car-grid')}}">{{ __('messages.cars') }}</a>
                                </li>
                                <li class="{{ Request::is('tour-grid', 'tour-list', 'tour-map', 'tour-details', 'tour-booking-confirmation', 'add-tour') ? 'active' : ''; }}">
                                    <a href="{{url('tour-grid')}}">{{ __('messages.tours') }}</a>
                                </li>
                                <li class="{{ Request::is('marketplace*') ? 'active' : '' }}">
                                    <a href="{{ route('marketplace') }}">Marketplace</a>
                                </li>

                                <li class="{{ Request::is('awards', 'awards/*') ? 'active' : '' }}">
                                    <a href="{{ route('awards.hub') }}">Awards</a>
                                </li>
                                <li class="has-submenu mega-innermenu {{ Request::is('about-us', 'esim', 'testimonial', 'pricing-plan', 'team', 'invoices', 'blog-grid', 'blog-list', 'blog-details', 'contact-us', 'booking-confirmation', 'destination', 'dashboard', 'customer-bus-booking', 'customer-flight-booking', 'customer-cruise-booking', 'customer-hotel-booking', 'customer-tour-booking', 'customer-car-booking', 'review', 'chat', 'notification', 'wishlist', 'wallet', 'payment', 'my-profile', 'profile-settings', 'security-settings', 'notification-settings', 'support-fixes', 'integration-settings', 'agent-dashboard', 'agent-listings', 'agent-bus-booking', 'agent-flight-booking', 'agent-hotel-booking', 'agent-tour-booking', 'agent-cruise-booking', 'agent-car-booking', 'agent-enquirers', 'agent-earnings', 'agent-review', 'agent-settings', 'agent-account-settings', 'agent-security-settings', 'agent-plans-settings', 'agent-dashboard', 'terms-conditions', 'privacy-policy', 'login', 'register', 'forgot-password', 'change-password', 'error-404', 'error-500', 'under-maintenance', 'coming-soon', 'index-rtl') ? 'active subdrop' : ''; }}">
                                    <a href="#">{{ __('messages.pages') }}<i class="fa-solid fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <div class="row">
                                                    <div class="col-lg-5"><h6 class="mb-3">Discover More</h6>
                                                        <ul>
                                                            <li><a href="{{url('about-us')}}"><i class="ti ti-info-circle me-2"></i>About Us</a></li>
                                                            <li><a href="{{url('destination')}}"><i class="ti ti-map-pin me-2"></i>Destinations</a></li>
                                                            <li><a href="{{url('esim')}}"><i class="ti ti-device-sim me-2"></i>Travel eSIM</a></li>
                                                            <li><a href="{{route('montego-foods')}}"><i class="ti ti-tools-kitchen-2 me-2"></i>Order Food</a></li>
                                                            <li><a href="{{url('faq')}}"><i class="ti ti-help me-2"></i>FAQ & Help</a></li>
                                                            <li><a href="{{url('contact-us')}}"><i class="ti ti-mail me-2"></i>{{ __('messages.contact_us') }}</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-7">
                                                        <div class="menu-dest-grid">
                                                            @forelse($menuDestinations ?? [] as $dest)
                                                            <a href="{{url('destination')}}?q={{ $dest->name }}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/{{ Str::slug($dest->name) }}/200/100" alt="{{ $dest->name }}" loading="lazy">
                                                                <div class="menu-dest-overlay"><span>{{ $dest->name }}</span></div>
                                                            </a>
                                                            @empty
                                                            <a href="{{url('destination')}}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/travel/200/100" alt="Explore">
                                                                <div class="menu-dest-overlay"><span>Explore</span></div>
                                                            </a>
                                                            @endforelse
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                        <div class="header-btn d-flex align-items-center">
                            <div class="me-3">
                                <a href="#" id="dark-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-moon"></i>
                                </a>
                                <a href="#" id="light-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-sun-1"></i>
                                </a>
                            </div>
                            @auth
                            <div class="dropdown profile-dropdown">
                                <a href="#" class="d-flex align-items-center" data-bs-toggle="dropdown">
                                    <span class="avatar avatar-md">
                                        <i class="isax isax-user"></i>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end p-3">
                                    @if(auth()->user()->role && auth()->user()->role->name === 'agent')
                                    {{-- Agent Menu --}}
                                    <li>
                                        <a class="dropdown-item d-inline-flex align-items-center rounded fw-medium p-2" href="{{ route('agent.dashboard') }}">Dashboard</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-inline-flex align-items-center rounded fw-medium p-2" href="{{ route('agent.hotel-booking') }}">My Bookings</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-inline-flex align-items-center rounded fw-medium p-2" href="{{ route('agent.profile') }}">My Profile</a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider my-2">
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-inline-flex align-items-center rounded fw-medium p-2" href="{{ route('agent.settings') }}">Settings</a>
                                    </li>
                                    @elseif(auth()->user()->role && auth()->user()->role->name === 'admin')
                                    {{-- Admin Menu --}}
                                    <li>
                                        <a class="dropdown-item d-inline-flex align-items-center rounded fw-medium p-2" href="{{ url('admin-dashboard') }}">Dashboard</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-inline-flex align-items-center rounded fw-medium p-2" href="{{ url('admin-settings') }}">Settings</a>
                                    </li>
                                    @else
                                    {{-- Regular User Menu --}}
                                    <li>
                                        <a class="dropdown-item d-inline-flex align-items-center rounded fw-medium p-2" href="{{ auth()->check() && auth()->user()->role && auth()->user()->role->name === 'agent' ? route('agent.dashboard') : (auth()->check() && auth()->user()->role && auth()->user()->role->name === 'admin' ? url('admin-dashboard') : url('dashboard')) }}">Dashboard</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-inline-flex align-items-center rounded fw-medium p-2" href="{{url('customer-hotel-booking')}}">My Booking</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-inline-flex align-items-center rounded fw-medium p-2" href="{{url('my-profile')}}">My Profile</a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider my-2">
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-inline-flex align-items-center rounded fw-medium p-2" href="{{url('profile-settings')}}">Settings</a>
                                    </li>
                                    @endif
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item d-inline-flex align-items-center rounded fw-medium p-2 w-100 text-start">Logout</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                            @endauth
                            @guest
                            <a href="#" class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a>
                            @endguest
                            <a href="{{url('add-hotel')}}" class="btn btn-primary me-0">{{ __('messages.add_to_wishlist') }}</a>
                            <div class="header__hamburger d-xl-none my-auto">
                                <div class="sidebar-menu">
                                    <i class="isax isax-menu5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- /Header -->
    </div>
@endif

@if (Route::is(['index', 'index-rtl']))
    <div class="main-header" style="background: transparent !important;">
        <!-- Header Topbar-->
        <div class="header-topbar text-center bg-transparent" style="background: transparent !important; background-color: transparent !important;">
            <div class="container" style="background: transparent !important; background-color: transparent !important;">
                <div class="d-flex align-items-center justify-content-between flex-wrap" style="background: transparent !important;">
                    <p class="d-flex align-items-center fw-medium fs-14 mb-2" style="background: transparent !important;"><i class="isax isax-call5 me-2"></i>Contact Support : {{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}</p>
                    <div class="d-flex align-items-center" style="background: transparent !important;">
                        <p class="mb-2 me-3 d-flex align-items-center fw-medium fs-14" style="background: transparent !important;"><i class="isax isax-message-text-15 me-2"></i>Email : {{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}</p>
                        @include('layout.partials.preferences-dropdown')
                    </div>
                </div>
            </div>
        </div>
        <!-- /Header Topbar-->

        <!-- Header -->
        <header>
            <div class="container">
                <div class="offcanvas-info">
                    <div class="offcanvas-wrap">
                        <div class="offcanvas-detail">
                            <div class="offcanvas-head">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <a href="{{url('index')}}" class="black-logo-responsive">
                                        <img src="{{ URL::asset(\App\Models\Setting::getValue('system_logo_dark', 'build/img/logo-dark.svg')) }}" alt="logo-img">
                                    </a>
                                    <a href="{{url('index')}}" class="white-logo-responsive">
                                        <img src="{{ URL::asset(\App\Models\Setting::getValue('system_logo_light', 'build/img/logo.svg')) }}" alt="logo-img">
                                    </a>
                                    <div class="offcanvas-close">
                                        <i class="ti ti-x"></i>
                                    </div>
                                </div>
                                <div class="wishlist-info d-flex justify-content-between align-items-center">
                                    <h6 class="fs-16 fw-medium">Wishlist</h6>
                                    <div class="d-flex align-items-center">
                                        <div class="fav-dropdown">
                                            <a href="{{url('wishlist')}}" class="position-relative">
                                                <i class="isax isax-heart"></i><span class="count-icon wishlist-count bg-secondary text-gray-9">@php echo auth()->check() ? \App\Models\Wishlist::where('user_id', auth()->id())->count() : count(session('guest_wishlist', [])) @endphp</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mobile-menu fix mb-3"></div>
                            <div class="offcanvas__contact">
                                <div class="mt-4">
                                    <div class="header-dropdown d-flex flex-fill">
                                        <div class="w-100">
                                            @include('layout.partials.preferences-dropdown')
                                        </div>
                                    </div>
                                    <div><a href="#" class="text-white btn btn-dark w-100 mb-3" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a></div>
                                    <a href="{{url('become-an-expert')}}" class="btn btn-primary w-100">List your property</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="offcanvas-overlay"></div>
                <div class="header-nav">
                    <div class="main-menu-wrapper">
                        <div class="navbar-logo">
                            <a class="logo-white header-logo" href="{{url('index')}}">
                                <img src="{{ URL::asset(\App\Models\Setting::getValue('system_logo_light', 'build/img/logo.svg')) }}" class="logo" alt="Logo">
                            </a>
                            <a class="logo-dark header-logo" href="{{url('index')}}">
                                <img src="{{ URL::asset(\App\Models\Setting::getValue('system_logo_dark', 'build/img/logo-dark.svg')) }}" class="logo" alt="Logo">
                            </a>
                        </div>
                        <nav id="mobile-menu">
                            <ul class="main-nav">

                                <li class="has-submenu mega-innermenu {{ Request::is('faq') ? 'active' : '' }}">
                                    <a href="#">Travel Info<i class="fa-solid fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <div class="row">
                                                    <div class="col-lg-3">
                                                        <h6 class="mb-3"><i class="ti ti-ticket me-2"></i>Booking Travel</h6>
                                                        <ul>
                                                            <li><a href="{{url('faq')}}?q=our+fares">Our Fares</a></li>
                                                            <li><a href="{{url('faq')}}?q=ground+transfers">Ground Transfers</a></li>
                                                            <li><a href="{{url('faq')}}?q=group+bookings">Group Bookings</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <h6 class="mb-3"><i class="ti ti-briefcase me-2"></i>Bag Info</h6>
                                                        <ul>
                                                            <li><a href="{{url('faq')}}?q=carry-on+bags">Carry-on Bags</a></li>
                                                            <li><a href="{{url('faq')}}?q=checked+bags">Checked Bags</a></li>
                                                            <li><a href="{{url('faq')}}?q=prohibited+items">Prohibited Items</a></li>
                                                            <li><a href="{{url('faq')}}?q=bag+claims">Bag Claims</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <h6 class="mb-3"><i class="ti ti-file-certificate me-2"></i>Travel Requirements</h6>
                                                        <ul>
                                                            <li><a href="{{url('faq')}}?q=international+travel">International Travel</a></li>
                                                            <li><a href="{{url('faq')}}?q=immigration+forms">Immigration Forms</a></li>
                                                            <li><a href="{{url('faq')}}?q=real+id">REAL ID</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <h6 class="mb-3"><i class="ti ti-users me-2"></i>Traveling Together</h6>
                                                        <ul>
                                                            <li><a href="{{url('faq')}}?q=group+travel">Group Travel</a></li>
                                                            <li><a href="{{url('faq')}}?q=traveling+with+kids">Traveling with Kids</a></li>
                                                            <li><a href="{{url('faq')}}?q=traveling+with+pets">Traveling with Pets</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                <li class="{{ Request::is('flight-grid', 'flight-list', 'flight-details', 'flight-booking-confirmation', 'add-flight') ? 'active' : ''; }}">
                                    <a href="{{url('flight-grid')}}">{{ __('messages.flights') }}</a>
                                </li>
                                <li class="{{ Request::is('hotels', 'hotel-grid', 'hotel-list', 'hotel-map', 'hotel-details', 'booking-confirmation', 'add-hotel') ? 'active' : ''; }}">
                                    <a href="{{url('hotels')}}">{{ __('messages.hotels') }}</a>
                                </li>
                                <li class="{{ Request::is('car-grid', 'car-list', 'car-map', 'car-details', 'car-booking-confirmation', 'add-car') ? 'active' : ''; }}">
                                    <a href="{{url('car-grid')}}">{{ __('messages.cars') }}</a>
                                </li>
                                <li class="{{ Request::is('tour-grid', 'tour-list', 'tour-map', 'tour-details', 'tour-booking-confirmation', 'add-tour') ? 'active' : ''; }}">
                                    <a href="{{url('tour-grid')}}">{{ __('messages.tours') }}</a>
                                </li>

                                <li class="{{ Request::is('awards', 'awards/*') ? 'active' : '' }}">
                                    <a href="{{ route('awards.hub') }}">Awards</a>
                                </li>
                                <li class="has-submenu mega-innermenu {{ Request::is('about-us', 'esim', 'testimonial', 'pricing-plan', 'team', 'invoices', 'blog-grid', 'blog-list', 'blog-details', 'contact-us', 'booking-confirmation', 'destination', 'dashboard', 'customer-bus-booking', 'customer-flight-booking', 'customer-cruise-booking', 'customer-hotel-booking', 'customer-tour-booking', 'customer-car-booking', 'review', 'chat', 'notification', 'wishlist', 'wallet', 'payment', 'my-profile', 'profile-settings', 'security-settings', 'notification-settings', 'support-fixes', 'integration-settings', 'agent-dashboard', 'agent-listings', 'agent-bus-booking', 'agent-flight-booking', 'agent-hotel-booking', 'agent-tour-booking', 'agent-cruise-booking', 'agent-car-booking', 'agent-enquirers', 'agent-earnings', 'agent-review', 'agent-settings', 'agent-account-settings', 'agent-security-settings', 'agent-plans-settings', 'agent-dashboard', 'terms-conditions', 'privacy-policy', 'login', 'register', 'forgot-password', 'change-password', 'error-404', 'error-500', 'under-maintenance', 'coming-soon', 'index-rtl') ? 'active subdrop' : ''; }}">
                                    <a href="#">{{ __('messages.pages') }}<i class="fa-solid fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <div class="row">
                                                    <div class="col-lg-5"><h6 class="mb-3">Discover More</h6>
                                                        <ul>
                                                            <li><a href="{{url('about-us')}}"><i class="ti ti-info-circle me-2"></i>About Us</a></li>
                                                            <li><a href="{{url('destination')}}"><i class="ti ti-map-pin me-2"></i>Destinations</a></li>
                                                            <li><a href="{{url('esim')}}"><i class="ti ti-device-sim me-2"></i>Travel eSIM</a></li>
                                                            <li><a href="{{route('montego-foods')}}"><i class="ti ti-tools-kitchen-2 me-2"></i>Order Food</a></li>
                                                            <li><a href="{{url('faq')}}"><i class="ti ti-help me-2"></i>FAQ & Help</a></li>
                                                            <li><a href="{{url('contact-us')}}"><i class="ti ti-mail me-2"></i>{{ __('messages.contact_us') }}</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-7">
                                                        <div class="menu-dest-grid">
                                                            @forelse($menuDestinations ?? [] as $dest)
                                                            <a href="{{url('destination')}}?q={{ $dest->name }}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/{{ Str::slug($dest->name) }}/200/100" alt="{{ $dest->name }}" loading="lazy">
                                                                <div class="menu-dest-overlay"><span>{{ $dest->name }}</span></div>
                                                            </a>
                                                            @empty
                                                            <a href="{{url('destination')}}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/travel/200/100" alt="Explore">
                                                                <div class="menu-dest-overlay"><span>Explore</span></div>
                                                            </a>
                                                            @endforelse
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                        <div class="header-btn d-flex align-items-center">
                            <div class="me-3">
                                <a href="#" id="dark-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-moon"></i>
                                </a>
                                <a href="#" id="light-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-sun-1"></i>
                                </a>
                            </div>
                            <div><a href="#" class="btn btn-white me-3" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a></div>
                            <a href="{{url('become-an-expert')}}" class="btn btn-primary me-0">List your property</a>
                            <div class="header__hamburger d-xl-none my-auto">
                                <div class="sidebar-menu">
                                    <i class="isax isax-menu5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- /Header -->
    </div>
@endif

@if (Route::is(['index-2']))
    <div class="main-header main-header-four">
        <!-- Header -->
        <header class="header-four">
            <div class="container">
                <div class="offcanvas-info">
                    <div class="offcanvas-wrap">
                        <div class="offcanvas-detail">
                            <div class="offcanvas-head">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <a href="{{url('index')}}" class="black-logo-responsive">
                                        <img src="{{URL::asset('build/img/logo-dark.svg')}}" alt="logo-img">
                                    </a>
                                    <a href="{{url('index')}}" class="white-logo-responsive">
                                        <img src="{{ \Illuminate\Support\Facades\Cache::get('system_logo', URL::asset('build/img/logo.svg')) }}" alt="logo-img">
                                    </a>
                                    <div class="offcanvas-close">
                                        <i class="ti ti-x"></i>
                                    </div>
                                </div>
                                <div class="wishlist-info d-flex justify-content-between align-items-center">
                                    <h6 class="fs-16 fw-medium">Wishlist</h6>
                                    <div class="d-flex align-items-center">
                                        <div class="fav-dropdown">
                                            <a href="{{url('wishlist')}}" class="position-relative">
                                                <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mobile-menu fix mb-3"></div>
                            <div class="offcanvas__contact">
                                <div class="mt-4">
                                    <div class="header-dropdown d-flex flex-fill">
                                        <div class="w-100">
                                            <div class="dropdown flag-dropdown mb-2">
                                                <a href="#" class="dropdown-toggle bg-white border d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                                </a>
                                                <ul class="dropdown-menu p-2">
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/arab-flag.svg')}}" class="me-2" alt="flag">ARA
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/france-flag.svg')}}" class="me-2" alt="flag">FRE
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle bg-white border d-block" data-bs-toggle="dropdown" aria-expanded="false">
													USD
												</a>
                                                <ul class="dropdown-menu p-2">
                                                    <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="btn btn-dark w-100 mb-3"><a href="#" class="text-white" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a> / <a href="#" class="text-white" data-bs-toggle="modal" data-bs-target="#register-modal">{{ __('messages.sign_up') }}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="offcanvas-overlay"></div>
                <div class="header-nav">
                    <div class="main-menu-wrapper">
                        <div class="navbar-logo">
                            <a class="logo-white header-logo" href="{{url('index')}}">
                                <img src="{{URL::asset('build/img/logo-dark.svg')}}" class="logo" alt="Logo">
                            </a>
                            <a class="logo-dark header-logo" href="{{url('index')}}">
                                <img src="{{URL::asset('build/img/logo.svg')}}" class="logo" alt="Logo">
                            </a>
                        </div>
                        <nav id="mobile-menu">
                            <ul class="main-nav">

                                <li class="{{ Request::is('flight-grid', 'flight-list', 'flight-details', 'flight-booking-confirmation', 'add-flight') ? 'active' : ''; }}">
                                    <a href="{{url('flight-grid')}}">Flight</a>
                                </li>
                                <li class="{{ Request::is('hotels', 'hotel-grid', 'hotel-list', 'hotel-map', 'hotel-details', 'booking-confirmation', 'add-hotel') ? 'active' : ''; }}">
                                    <a href="{{url('hotels')}}">Hotel</a>
                                </li>
                                <li class="{{ Request::is('car-grid', 'car-list', 'car-map', 'car-details', 'car-booking-confirmation', 'add-car') ? 'active' : ''; }}">
                                    <a href="{{url('car-grid')}}">Car</a>
                                </li>
                                <li class="{{ Request::is('cruise-grid', 'cruise-list', 'cruise-map', 'cruise-details', 'cruise-booking-confirmation', 'add-cruise') ? 'active' : ''; }}">
                                    <a href="{{url('cruise-grid')}}">{{ __('messages.cruises') }}</a>
                                </li>
                                <li class="{{ Request::is('tour-grid', 'tour-list', 'tour-map', 'tour-details', 'tour-booking-confirmation', 'add-tour') ? 'active' : ''; }}">
                                    <a href="{{url('tour-grid')}}">{{ __('messages.tours') }}</a>
                                </li>
                                <li class="{{ Request::is('bus-list', 'edit-bus', 'bus-left-sidebar', 'bus-right-sidebar', 'bus-details', 'bus-booking', 'bus-booking-confirmation', 'add-bus') ? 'active' : ''; }}">
                                    <a href="{{url('bus-list')}}">Bus</a>
                                </li>

                                <li class="{{ Request::is('awards', 'awards/*') ? 'active' : '' }}">
                                    <a href="{{ route('awards.hub') }}">Awards</a>
                                </li>
                                <li class="has-submenu mega-innermenu {{ Request::is('about-us', 'esim', 'testimonial', 'faq', 'pricing-plan', 'team', 'invoices', 'blog-grid', 'blog-list', 'blog-details', 'contact-us', 'booking-confirmation', 'destination', 'dashboard', 'customer-bus-booking', 'customer-flight-booking', 'customer-cruise-booking', 'customer-hotel-booking', 'customer-tour-booking', 'customer-car-booking', 'review', 'chat', 'notification', 'wishlist', 'wallet', 'payment', 'my-profile', 'profile-settings', 'security-settings', 'notification-settings', 'support-fixes', 'integration-settings', 'agent-dashboard', 'agent-listings', 'agent-bus-booking', 'agent-flight-booking', 'agent-hotel-booking', 'agent-tour-booking', 'agent-cruise-booking', 'agent-car-booking', 'agent-enquirers', 'agent-earnings', 'agent-review', 'agent-settings', 'agent-account-settings', 'agent-security-settings', 'agent-plans-settings', 'agent-dashboard', 'terms-conditions', 'privacy-policy', 'login', 'register', 'forgot-password', 'change-password', 'error-404', 'error-500', 'under-maintenance', 'coming-soon', 'index-rtl') ? 'active subdrop' : ''; }}">
                                    <a href="#">{{ __('messages.pages') }}<i class="fa-solid fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <div class="row">
                                                    <div class="col-lg-5"><h6 class="mb-3">Discover More</h6>
                                                        <ul>
                                                            <li><a href="{{url('about-us')}}"><i class="ti ti-info-circle me-2"></i>About Us</a></li>
                                                            <li><a href="{{url('destination')}}"><i class="ti ti-map-pin me-2"></i>Destinations</a></li>
                                                            <li><a href="{{url('esim')}}"><i class="ti ti-device-sim me-2"></i>Travel eSIM</a></li>
                                                            <li><a href="{{route('montego-foods')}}"><i class="ti ti-tools-kitchen-2 me-2"></i>Order Food</a></li>
                                                            <li><a href="{{url('faq')}}"><i class="ti ti-help me-2"></i>FAQ & Help</a></li>
                                                            <li><a href="{{url('contact-us')}}"><i class="ti ti-mail me-2"></i>{{ __('messages.contact_us') }}</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-7">
                                                        <div class="menu-dest-grid">
                                                            @forelse($menuDestinations ?? [] as $dest)
                                                            <a href="{{url('destination')}}?q={{ $dest->name }}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/{{ Str::slug($dest->name) }}/200/100" alt="{{ $dest->name }}" loading="lazy">
                                                                <div class="menu-dest-overlay"><span>{{ $dest->name }}</span></div>
                                                            </a>
                                                            @empty
                                                            <a href="{{url('destination')}}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/travel/200/100" alt="Explore">
                                                                <div class="menu-dest-overlay"><span>Explore</span></div>
                                                            </a>
                                                            @endforelse
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                        <div class="header-btn d-flex align-items-center">
                            <div class="dropdown flag-dropdown me-3">
                                <a href="#" class="d-inline-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" alt="flag">
                                </a>
                                <ul class="dropdown-menu p-2 mt-2">
                                    <li>
                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                            <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                            <img src="{{URL::asset('build/img/flags/arab-flag.svg')}}" class="me-2" alt="flag">ARA
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                            <img src="{{URL::asset('build/img/flags/france-flag.svg')}}" class="me-2" alt="flag">FRE
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="dropdown me-3">
                                <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
									USD
								</a>
                                <ul class="dropdown-menu p-2 mt-2">
                                    <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                    <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                    <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                                </ul>
                            </div>
                            <div class="me-3">
                                <a href="{{ auth()->check() && auth()->user()->role && auth()->user()->role->name === 'agent' ? route('agent.dashboard') : (auth()->check() && auth()->user()->role && auth()->user()->role->name === 'admin' ? url('admin-dashboard') : url('dashboard')) }}">
                                    <i class="isax isax-user"></i>
                                </a>
                            </div>
                            <div class="me-3">
                                <a href="#" id="dark-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-moon"></i>
                                </a>
                                <a href="#" id="light-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-sun-1"></i>
                                </a>
                            </div>
                            <div class="fav-dropdown me-3">
                                <a href="{{url('wishlist')}}" class="position-relative">
                                    <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                                </a>
                            </div>
                            <a href="{{url('become-an-expert')}}" class="btn btn-primary">List your property</a>
                            <div class="header__hamburger d-xl-none my-auto">
                                <div class="sidebar-menu">
                                    <i class="isax isax-menu5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- /Header -->
    </div>
@endif

@if (Route::is(['index-3']))
    <div class="main-header">
        <!-- Header -->
        <header class="header-three wow fadeInDown" data-wow-delay="0.3">
            <div class="container">
                <div class="offcanvas-info">
                    <div class="offcanvas-wrap">
                        <div class="offcanvas-detail">
                            <div class="offcanvas-head">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <a href="{{url('index')}}" class="black-logo-responsive">
                                        <img src="{{URL::asset('build/img/logo-dark.svg')}}" alt="logo-img">
                                    </a>
                                    <a href="{{url('index')}}" class="white-logo-responsive">
                                        <img src="{{URL::asset('build/img/logo.svg')}}" alt="logo-img">
                                    </a>
                                    <div class="offcanvas-close">
                                        <i class="ti ti-x"></i>
                                    </div>
                                </div>
                                <div class="wishlist-info d-flex justify-content-between align-items-center">
                                    <h6 class="fs-16 fw-medium">Wishlist</h6>
                                    <div class="d-flex align-items-center">
                                        <div class="fav-dropdown">
                                            <a href="{{url('wishlist')}}" class="position-relative">
                                                <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mobile-menu fix mb-3"></div>
                            <div class="offcanvas__contact">
                                <div class="mt-4">
                                    <div class="header-dropdown d-flex flex-fill">
                                        <div class="w-100">
                                            <div class="dropdown flag-dropdown mb-2">
                                                <a href="#" class="dropdown-toggle bg-white border d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                                </a>
                                                <ul class="dropdown-menu p-2">
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/arab-flag.svg')}}" class="me-2" alt="flag">ARA
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/france-flag.svg')}}" class="me-2" alt="flag">FRA
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle bg-white border d-block" data-bs-toggle="dropdown" aria-expanded="false">
													USD
												</a>
                                                <ul class="dropdown-menu p-2">
                                                    <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div><a href="#" class="text-white btn btn-dark w-100 mb-3" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="offcanvas-overlay"></div>
                <div class="header-nav">
                    <div class="main-menu-wrapper">
                        <div class="navbar-logo">
                            <a class="logo-white header-logo" href="{{url('index')}}">
                                <img src="{{URL::asset('build/img/logo-dark.svg')}}" class="logo" alt="Logo">
                            </a>
                            <a class="logo-dark header-logo" href="{{url('index')}}">
                                <img src="{{URL::asset('build/img/logo.svg')}}" class="logo" alt="Logo">
                            </a>
                        </div>
                        <nav id="mobile-menu">
                            <ul class="main-nav">

                                <li class="{{ Request::is('flight-grid', 'flight-list', 'flight-details', 'flight-booking-confirmation', 'add-flight') ? 'active' : ''; }}">
                                    <a href="{{url('flight-grid')}}">Flight</a>
                                </li>
                                <li class="{{ Request::is('hotels', 'hotel-grid', 'hotel-list', 'hotel-map', 'hotel-details', 'booking-confirmation', 'add-hotel') ? 'active' : ''; }}">
                                    <a href="{{url('hotels')}}">Hotel</a>
                                </li>
                                <li class="{{ Request::is('car-grid', 'car-list', 'car-map', 'car-details', 'car-booking-confirmation', 'add-car') ? 'active' : ''; }}">
                                    <a href="{{url('car-grid')}}">Car</a>
                                </li>
                                <li class="{{ Request::is('cruise-grid', 'cruise-list', 'cruise-map', 'cruise-details', 'cruise-booking-confirmation', 'add-cruise') ? 'active' : ''; }}">
                                    <a href="{{url('cruise-grid')}}">{{ __('messages.cruises') }}</a>
                                </li>
                                <li class="{{ Request::is('tour-grid', 'tour-list', 'tour-map', 'tour-details', 'tour-booking-confirmation', 'add-tour') ? 'active' : ''; }}">
                                    <a href="{{url('tour-grid')}}">{{ __('messages.tours') }}</a>
                                </li>
                                <li class="{{ Request::is('bus-list', 'edit-bus', 'bus-left-sidebar', 'bus-right-sidebar', 'bus-details', 'bus-booking', 'bus-booking-confirmation', 'add-bus') ? 'active' : ''; }}">
                                    <a href="{{url('bus-list')}}">Bus</a>
                                </li>

                                <li class="{{ Request::is('awards', 'awards/*') ? 'active' : '' }}">
                                    <a href="{{ route('awards.hub') }}">Awards</a>
                                </li>
                                <li class="has-submenu mega-innermenu {{ Request::is('about-us', 'esim', 'testimonial', 'faq', 'pricing-plan', 'team', 'invoices', 'blog-grid', 'blog-list', 'blog-details', 'contact-us', 'booking-confirmation', 'destination', 'dashboard', 'customer-bus-booking', 'customer-flight-booking', 'customer-cruise-booking', 'customer-hotel-booking', 'customer-tour-booking', 'customer-car-booking', 'review', 'chat', 'notification', 'wishlist', 'wallet', 'payment', 'my-profile', 'profile-settings', 'security-settings', 'notification-settings', 'support-fixes', 'integration-settings', 'agent-dashboard', 'agent-listings', 'agent-bus-booking', 'agent-flight-booking', 'agent-hotel-booking', 'agent-tour-booking', 'agent-cruise-booking', 'agent-car-booking', 'agent-enquirers', 'agent-earnings', 'agent-review', 'agent-settings', 'agent-account-settings', 'agent-security-settings', 'agent-plans-settings', 'agent-dashboard', 'terms-conditions', 'privacy-policy', 'login', 'register', 'forgot-password', 'change-password', 'error-404', 'error-500', 'under-maintenance', 'coming-soon', 'index-rtl') ? 'active subdrop' : ''; }}">
                                    <a href="#">{{ __('messages.pages') }}<i class="fa-solid fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <div class="row">
                                                    <div class="col-lg-5"><h6 class="mb-3">Discover More</h6>
                                                        <ul>
                                                            <li><a href="{{url('about-us')}}"><i class="ti ti-info-circle me-2"></i>About Us</a></li>
                                                            <li><a href="{{url('destination')}}"><i class="ti ti-map-pin me-2"></i>Destinations</a></li>
                                                            <li><a href="{{url('esim')}}"><i class="ti ti-device-sim me-2"></i>Travel eSIM</a></li>
                                                            <li><a href="{{route('montego-foods')}}"><i class="ti ti-tools-kitchen-2 me-2"></i>Order Food</a></li>
                                                            <li><a href="{{url('faq')}}"><i class="ti ti-help me-2"></i>FAQ & Help</a></li>
                                                            <li><a href="{{url('contact-us')}}"><i class="ti ti-mail me-2"></i>{{ __('messages.contact_us') }}</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-7">
                                                        <div class="menu-dest-grid">
                                                            @forelse($menuDestinations ?? [] as $dest)
                                                            <a href="{{url('destination')}}?q={{ $dest->name }}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/{{ Str::slug($dest->name) }}/200/100" alt="{{ $dest->name }}" loading="lazy">
                                                                <div class="menu-dest-overlay"><span>{{ $dest->name }}</span></div>
                                                            </a>
                                                            @empty
                                                            <a href="{{url('destination')}}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/travel/200/100" alt="Explore">
                                                                <div class="menu-dest-overlay"><span>Explore</span></div>
                                                            </a>
                                                            @endforelse
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                        <div class="header-btn d-flex align-items-center">
                            <div class="cart-dropdown me-3">
                                <a href="{{ auth()->check() && auth()->user()->role && auth()->user()->role->name === 'agent' ? route('agent.dashboard') : (auth()->check() && auth()->user()->role && auth()->user()->role->name === 'admin' ? url('admin-dashboard') : url('dashboard')) }}" class="position-relative">
                                    <i class="isax isax-user"></i>
                                </a>
                            </div>
                            <div class="me-3">
                                <a href="#" id="dark-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-moon"></i>
                                </a>
                                <a href="#" id="light-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-sun-1"></i>
                                </a>
                            </div>
                            <div class="fav-dropdown me-3">
                                <a href="{{url('wishlist')}}" class="position-relative">
                                    <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                                </a>
                            </div>
                            <div><a href="#" class="text-white fs-13 btn btn-dark btn-md" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a></div>
                            <div class="header__hamburger d-xl-none my-auto">
                                <div class="sidebar-menu">
                                    <i class="isax isax-menu5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- /Header -->
    </div>
@endif

@if (Route::is(['index-4']))
    <div class="main-header main-header-four">
        <!-- Header Topbar-->
        <div class="header-topbar topbar-four text-center bg-transparent">
            <div class="container-fluid">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <div class="d-flex align-items-center flex-wrap">
                        <p class="d-flex align-items-center fs-14 mb-2 me-3 "><i class="isax isax-call5 me-2"></i>Customer Support : {{ \App\Models\Setting::getValue('header_phone', '+1 56565 56594') }}</p>
                        <p class="mb-2 d-flex align-items-center fs-14"><i class="isax isax-message-text-15 me-2"></i>Email : {{ \App\Models\Setting::getValue('contact_email', 'info@example.com') }}</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="dropdown flag-dropdown mb-2 me-3">
                            <a href="#" class="dropdown-toggle d-inline-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                            </a>
                            <ul class="dropdown-menu p-2 mt-2">
                                <li>
                                    <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                        <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                        <img src="{{URL::asset('build/img/flags/arab-flag.svg')}}" class="me-2" alt="flag">ARA
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                        <img src="{{URL::asset('build/img/flags/france-flag.svg')}}" class="me-2" alt="flag">FRA
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="dropdown mb-2">
                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
								USD
							</a>
                            <ul class="dropdown-menu p-2 mt-2">
                                <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Header Topbar-->

        <!-- Header -->
        <header class="header-four">
            <div class="container-fluid">
                <div class="offcanvas-info">
                    <div class="offcanvas-wrap">
                        <div class="offcanvas-detail">
                            <div class="offcanvas-head">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <a href="{{url('index')}}" class="black-logo-responsive">
                                        <img src="{{URL::asset('build/img/logo-dark.svg')}}" alt="logo-img">
                                    </a>
                                    <a href="{{url('index')}}" class="white-logo-responsive">
                                        <img src="{{URL::asset('build/img/logo.svg')}}" alt="logo-img">
                                    </a>
                                    <div class="offcanvas-close">
                                        <i class="ti ti-x"></i>
                                    </div>
                                </div>
                                <div class="wishlist-info d-flex justify-content-between align-items-center">
                                    <h6 class="fs-16 fw-medium">Wishlist</h6>
                                    <div class="d-flex align-items-center">
                                        <div class="fav-dropdown">
                                            <a href="{{url('wishlist')}}" class="position-relative">
                                                <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mobile-menu fix mb-3"></div>
                            <div class="offcanvas__contact">
                                <div class="mt-4">
                                    <div class="header-dropdown d-flex flex-fill">
                                        <div class="w-100">
                                            <div class="dropdown flag-dropdown mb-2">
                                                <a href="#" class="dropdown-toggle bg-white border d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                                </a>
                                                <ul class="dropdown-menu p-2">
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/arab-flag.svg')}}" class="me-2" alt="flag">ARA
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/france-flag.svg')}}" class="me-2" alt="flag">FRA
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle bg-white border d-block" data-bs-toggle="dropdown" aria-expanded="false">
													USD
												</a>
                                                <ul class="dropdown-menu p-2">
                                                    <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="btn btn-dark w-100 mb-3"><a href="#" class="text-white" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a> / <a href="#" class="text-white" data-bs-toggle="modal" data-bs-target="#register-modal">{{ __('messages.sign_up') }}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="offcanvas-overlay"></div>
                <div class="header-nav">
                    <div class="main-menu-wrapper">
                        <div class="navbar-logo">
                            <a class="logo-white header-logo" href="{{url('index')}}">
                                <img src="{{URL::asset('build/img/logo-dark.svg')}}" class="logo" alt="Logo">
                            </a>
                            <a class="logo-dark header-logo" href="{{url('index')}}">
                                <img src="{{URL::asset('build/img/logo.svg')}}" class="logo" alt="Logo">
                            </a>
                        </div>
                        <nav id="mobile-menu">
                            <ul class="main-nav">

                                <li class="{{ Request::is('flight-grid', 'flight-list', 'flight-details', 'flight-booking-confirmation', 'add-flight') ? 'active' : ''; }}">
                                    <a href="{{url('flight-grid')}}">Flight</a>
                                </li>
                                <li class="{{ Request::is('hotels', 'hotel-grid', 'hotel-list', 'hotel-map', 'hotel-details', 'booking-confirmation', 'add-hotel') ? 'active' : ''; }}">
                                    <a href="{{url('hotels')}}">Hotel</a>
                                </li>
                                <li class="{{ Request::is('car-grid', 'car-list', 'car-map', 'car-details', 'car-booking-confirmation', 'add-car') ? 'active' : ''; }}">
                                    <a href="{{url('car-grid')}}">Car</a>
                                </li>
                                <li class="{{ Request::is('cruise-grid', 'cruise-list', 'cruise-map', 'cruise-details', 'cruise-booking-confirmation', 'add-cruise') ? 'active' : ''; }}">
                                    <a href="{{url('cruise-grid')}}">{{ __('messages.cruises') }}</a>
                                </li>
                                <li class="{{ Request::is('tour-grid', 'tour-list', 'tour-map', 'tour-details', 'tour-booking-confirmation', 'add-tour') ? 'active' : ''; }}">
                                    <a href="{{url('tour-grid')}}">{{ __('messages.tours') }}</a>
                                </li>
                                <li class="{{ Request::is('bus-list', 'edit-bus', 'bus-left-sidebar', 'bus-right-sidebar', 'bus-details', 'bus-booking', 'bus-booking-confirmation', 'add-bus') ? 'active' : ''; }}">
                                    <a href="{{url('bus-list')}}">Bus</a>
                                </li>

                                <li class="{{ Request::is('awards', 'awards/*') ? 'active' : '' }}">
                                    <a href="{{ route('awards.hub') }}">Awards</a>
                                </li>
                                <li class="has-submenu mega-innermenu {{ Request::is('about-us', 'esim', 'testimonial', 'faq', 'team', 'blog-grid', 'blog-list', 'blog-details', 'contact-us', 'destination', 'become-an-expert', 'montego-vacations', 'terms-conditions', 'privacy-policy') ? 'active subdrop' : ''; }}">
                                    <a href="#">Explore<i class="fa-solid fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <h6 class="mb-3">Discover More</h6>
                                                <div class="row g-2">
                                                    <div class="col-lg-4">
                                                        <a href="{{url('about-us')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('about-us') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2"><i class="ti ti-info-circle"></i></span>
                                                                <span class="fw-medium text-dark">About Us</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{url('destination')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('destination') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2"><i class="ti ti-map-pin"></i></span>
                                                                <span class="fw-medium text-dark">Destinations</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{url('montego-vacations')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('montego-vacations') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2"><i class="ti ti-beach"></i></span>
                                                                <span class="fw-medium text-dark">Vacation Packages</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{route('marketplace')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('marketplace*') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-danger me-2"><i class="ti ti-shopping-bag"></i></span>
                                                                <span class="fw-medium text-dark">Marketplace</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{route('marketplace')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('marketplace*') ? 'bg-danger bg-opacity-10 border-danger' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-danger me-2"><i class="ti ti-shopping-bag"></i></span>
                                                                <span class="fw-medium text-dark">Marketplace</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{url('esim')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('esim') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2"><i class="ti ti-device-sim"></i></span>
                                                                <span class="fw-medium text-dark">Travel eSIM</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{url('testimonial')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('testimonial') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2"><i class="ti ti-star"></i></span>
                                                                <span class="fw-medium text-dark">Testimonials</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{url('blog-grid')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('blog-grid') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2"><i class="ti ti-news"></i></span>
                                                                <span class="fw-medium text-dark">Travel Blog</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{url('become-an-expert')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('become-an-expert') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2"><i class="ti ti-briefcase"></i></span>
                                                                <span class="fw-medium text-dark">Become a Partner</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{url('team')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('team') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2"><i class="ti ti-users"></i></span>
                                                                <span class="fw-medium text-dark">Our Team</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{url('faq')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('faq') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2"><i class="ti ti-help"></i></span>
                                                                <span class="fw-medium text-dark">FAQ & Help</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{url('contact-us')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('contact-us') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2"><i class="ti ti-mail"></i></span>
                                                                <span class="fw-medium text-dark">Contact Us</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{url('terms-conditions')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('terms-conditions') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2"><i class="ti ti-file-text"></i></span>
                                                                <span class="fw-medium text-dark">Terms & Conditions</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <a href="{{url('privacy-policy')}}" class="menu-item-card text-decoration-none d-block p-3 rounded border border-light transition-all {{ Request::is('privacy-policy') ? 'bg-primary bg-opacity-10 border-primary' : 'hover-bg-light' }}">
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-primary me-2"><i class="ti ti-shield-lock"></i></span>
                                                                <span class="fw-medium text-dark">Privacy Policy</span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                        <div class="header-btn d-flex align-items-center">
                            <div class="me-3">
                                <a href="#" id="dark-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-moon"></i>
                                </a>
                                <a href="#" id="light-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-sun-1"></i>
                                </a>
                            </div>
                            <div class="fav-dropdown me-3">
                                <a href="{{url('wishlist')}}" class="position-relative">
                                    <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                                </a>
                            </div>
                            <a href="{{url('add-flight')}}" class="btn btn-dark d-inline-flex align-items-center me-3"><i class="isax isax-lock me-2"></i>Add Your Listing</a>
                            <a href="{{url('register')}}" class="btn btn-dark d-inline-flex align-items-center me-0"><i class="isax isax-lock me-2"></i>{{ __('messages.sign_up') }}</a>
                            <div class="header__hamburger d-xl-none my-auto">
                                <div class="sidebar-menu">
                                    <i class="isax isax-menu5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- /Header -->
    </div>
@endif

@if (Route::is(['index-5']))
    <div class="main-header">
        <!-- Header -->
        <header class="header-five wow fadeInDown" data-wow-delay="0.3">
            <div class="container">
                <div class="offcanvas-info">
                    <div class="offcanvas-wrap">
                        <div class="offcanvas-detail">
                            <div class="offcanvas-head">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <a href="{{url('index')}}" class="black-logo-responsive">
                                        <img src="{{URL::asset('build/img/logo-dark.svg')}}" alt="logo-img">
                                    </a>
                                    <a href="{{url('index')}}" class="white-logo-responsive">
                                        <img src="{{URL::asset('build/img/logo.svg')}}" alt="logo-img">
                                    </a>
                                    <div class="offcanvas-close">
                                        <i class="ti ti-x"></i>
                                    </div>
                                </div>
                                <div class="wishlist-info d-flex justify-content-between align-items-center">
                                    <h6 class="fs-16 fw-medium">Wishlist</h6>
                                    <div class="d-flex align-items-center">
                                        <div class="fav-dropdown">
                                            <a href="{{url('wishlist')}}" class="position-relative">
                                                <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mobile-menu fix mb-3"></div>
                            <div class="offcanvas__contact">
                                <div class="mt-4">
                                    <div class="header-dropdown d-flex flex-fill">
                                        <div class="w-100">
                                            <div class="dropdown flag-dropdown mb-2">
                                                <a href="#" class="dropdown-toggle bg-white border d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                                </a>
                                                <ul class="dropdown-menu p-2">
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/arab-flag.svg')}}" class="me-2" alt="flag">ARA
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/france-flag.svg')}}" class="me-2" alt="flag">FRA
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle bg-white border d-block" data-bs-toggle="dropdown" aria-expanded="false">
													USD
												</a>
                                                <ul class="dropdown-menu p-2">
                                                    <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div><a href="#" class="text-white btn btn-dark w-100 mb-2" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="offcanvas-overlay"></div>
                <div class="header-nav">
                    <div class="main-menu-wrapper">
                        <div class="navbar-logo">
                            <a class="logo-white header-logo" href="{{url('index')}}">
                                <img src="{{URL::asset('build/img/logo-dark.svg')}}" class="logo" alt="Logo">
                            </a>
                            <a class="logo-dark header-logo" href="{{url('index')}}">
                                <img src="{{URL::asset('build/img/logo.svg')}}" class="logo" alt="Logo">
                            </a>
                        </div>
                        <nav id="mobile-menu">
                            <ul class="main-nav">
                                <li class="has-submenu megamenu {{ Request::is('index', '/', 'index-2', 'index-3', 'index-4', 'index-5', 'index-6', 'index-7') ? 'active' : '' }}">
                                    <a href="#">Home<i class="fa-solid fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <div class="d-none d-lg-flex align-items-center justify-content-between flex-wrap">
                                                    <h6 class="mb-3">Home Pages</h6>
                                                    <a href="#" class="btn btn-dark btn-md mb-3 text-white d-inline-block w-auto">Purchase Template</a>
                                                </div>
                                                <div class="row g-lg-4">
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index')}}"><img src="{{URL::asset('build/img/menu/home-01.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index')}}">All Bookings</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index-2') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index-2')}}"><img src="{{URL::asset('build/img/menu/home-02.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index-2')}}">{{ __('messages.hotels') }}</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index-3') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index-3')}}"><img src="{{URL::asset('build/img/menu/home-03.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index-3')}}">{{ __('messages.cars') }}</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index-4') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index-4')}}"><img src="{{URL::asset('build/img/menu/home-04.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index-4')}}">Flight</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index-5') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index-5')}}"><img src="{{URL::asset('build/img/menu/home-05.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index-5')}}">Cruise</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index-6') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index-6')}}"><img src="{{URL::asset('build/img/menu/home-06.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index-6')}}">Tours</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index-7') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index-7')}}"><img src="{{URL::asset('build/img/menu/home-07.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index-7')}}">Bus</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo coming-soon-item">
                                                            <div class="demo-img">
                                                               <img src="{{ URL::asset('build/img/bg/coming-soon.jpg')}}" class="img-fluid" alt="img">
                                                            </div>
                                                            <div class="demo-info">
                                                                <h6>Coming Soon</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo coming-soon-item">
                                                            <div class="demo-img">
                                                               <img src="{{ URL::asset('build/img/bg/coming-soon.jpg')}}" class="img-fluid" alt="img">
                                                            </div>
                                                            <div class="demo-info">
                                                                <h6>Coming Soon</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo coming-soon-item">
                                                            <div class="demo-img">
                                                               <img src="{{ URL::asset('build/img/bg/coming-soon.jpg')}}" class="img-fluid" alt="img">
                                                            </div>
                                                            <div class="demo-info">
                                                                <h6>Coming Soon</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo coming-soon-item">
                                                            <div class="demo-img">
                                                               <img src="{{ URL::asset('build/img/bg/coming-soon.jpg')}}" class="img-fluid" alt="img">
                                                            </div>
                                                            <div class="demo-info">
                                                                <h6>Coming Soon</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo coming-soon-item">
                                                            <div class="demo-img">
                                                               <img src="{{ URL::asset('build/img/bg/coming-soon.jpg')}}" class="img-fluid" alt="img">
                                                            </div>
                                                            <div class="demo-info">
                                                                <h6>Coming Soon</h6>
                                                            </div>
                                                        </div>
                                                    </div>                                                                                                         
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                <li class="{{ Request::is('flight-grid', 'flight-list', 'flight-details', 'flight-booking-confirmation', 'add-flight') ? 'active' : ''; }}">
                                    <a href="{{url('flight-grid')}}">Flight</a>
                                </li>
                                <li class="{{ Request::is('hotels', 'hotel-grid', 'hotel-list', 'hotel-map', 'hotel-details', 'booking-confirmation', 'add-hotel') ? 'active' : ''; }}">
                                    <a href="{{url('hotels')}}">Hotel</a>
                                </li>
                                <li class="{{ Request::is('car-grid', 'car-list', 'car-map', 'car-details', 'car-booking-confirmation', 'add-car') ? 'active' : ''; }}">
                                    <a href="{{url('car-grid')}}">Car</a>
                                </li>
                                <li class="{{ Request::is('cruise-grid', 'cruise-list', 'cruise-map', 'cruise-details', 'cruise-booking-confirmation', 'add-cruise') ? 'active' : ''; }}">
                                    <a href="{{url('cruise-grid')}}">{{ __('messages.cruises') }}</a>
                                </li>
                                <li class="{{ Request::is('tour-grid', 'tour-list', 'tour-map', 'tour-details', 'tour-booking-confirmation', 'add-tour') ? 'active' : ''; }}">
                                    <a href="{{url('tour-grid')}}">{{ __('messages.tours') }}</a>
                                </li>
                                <li class="{{ Request::is('bus-list', 'edit-bus', 'bus-left-sidebar', 'bus-right-sidebar', 'bus-details', 'bus-booking', 'bus-booking-confirmation', 'add-bus') ? 'active' : ''; }}">
                                    <a href="{{url('bus-list')}}">Bus</a>
                                </li>

                                <li class="{{ Request::is('awards', 'awards/*') ? 'active' : '' }}">
                                    <a href="{{ route('awards.hub') }}">Awards</a>
                                </li>
                                <li class="has-submenu mega-innermenu {{ Request::is('about-us', 'esim', 'testimonial', 'faq', 'pricing-plan', 'team', 'invoices', 'blog-grid', 'blog-list', 'blog-details', 'contact-us', 'booking-confirmation', 'destination', 'dashboard', 'customer-bus-booking', 'customer-flight-booking', 'customer-cruise-booking', 'customer-hotel-booking', 'customer-tour-booking', 'customer-car-booking', 'review', 'chat', 'notification', 'wishlist', 'wallet', 'payment', 'my-profile', 'profile-settings', 'security-settings', 'notification-settings', 'support-fixes', 'integration-settings', 'agent-dashboard', 'agent-listings', 'agent-bus-booking', 'agent-flight-booking', 'agent-hotel-booking', 'agent-tour-booking', 'agent-cruise-booking', 'agent-car-booking', 'agent-enquirers', 'agent-earnings', 'agent-review', 'agent-settings', 'agent-account-settings', 'agent-security-settings', 'agent-plans-settings', 'agent-dashboard', 'terms-conditions', 'privacy-policy', 'login', 'register', 'forgot-password', 'change-password', 'error-404', 'error-500', 'under-maintenance', 'coming-soon', 'index-rtl') ? 'active subdrop' : ''; }}">
                                    <a href="#">{{ __('messages.pages') }}<i class="fa-solid fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <div class="row">
                                                    <div class="col-lg-5"><h6 class="mb-3">Discover More</h6>
                                                        <ul>
                                                            <li><a href="{{url('about-us')}}"><i class="ti ti-info-circle me-2"></i>About Us</a></li>
                                                            <li><a href="{{url('destination')}}"><i class="ti ti-map-pin me-2"></i>Destinations</a></li>
                                                            <li><a href="{{url('esim')}}"><i class="ti ti-device-sim me-2"></i>Travel eSIM</a></li>
                                                            <li><a href="{{route('montego-foods')}}"><i class="ti ti-tools-kitchen-2 me-2"></i>Order Food</a></li>
                                                            <li><a href="{{url('faq')}}"><i class="ti ti-help me-2"></i>FAQ & Help</a></li>
                                                            <li><a href="{{url('contact-us')}}"><i class="ti ti-mail me-2"></i>{{ __('messages.contact_us') }}</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-7">
                                                        <div class="menu-dest-grid">
                                                            @forelse($menuDestinations ?? [] as $dest)
                                                            <a href="{{url('destination')}}?q={{ $dest->name }}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/{{ Str::slug($dest->name) }}/200/100" alt="{{ $dest->name }}" loading="lazy">
                                                                <div class="menu-dest-overlay"><span>{{ $dest->name }}</span></div>
                                                            </a>
                                                            @empty
                                                            <a href="{{url('destination')}}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/travel/200/100" alt="Explore">
                                                                <div class="menu-dest-overlay"><span>Explore</span></div>
                                                            </a>
                                                            @endforelse
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                        <div class="header-btn d-flex align-items-center">
                            <div class="cart-dropdown me-3">
                                <a href="{{ auth()->check() && auth()->user()->role && auth()->user()->role->name === 'agent' ? route('agent.dashboard') : (auth()->check() && auth()->user()->role && auth()->user()->role->name === 'admin' ? url('admin-dashboard') : url('dashboard')) }}" class="position-relative">
                                    <i class="isax isax-user"></i>
                                </a>
                            </div>
                            <div class="me-3">
                                <a href="#" id="dark-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-moon"></i>
                                </a>
                                <a href="#" id="light-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-sun-1"></i>
                                </a>
                            </div>
                            <div class="fav-dropdown me-3">
                                <a href="{{url('wishlist')}}" class="position-relative">
                                    <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                                </a>
                            </div>
                            <div>
                                <a href="#" class="text-white btn btn-dark w-100" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a>
                            </div>
                            <div class="header__hamburger d-xl-none my-auto">
                                <div class="sidebar-menu">
                                    <i class="isax isax-menu5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- /Header -->
    </div>
@endif

@if (Route::is(['index-6']))
    <div class="main-header main-header-four">
        <!-- Header Topbar-->
        <div class="header-topbar header-top-six text-center bg-transparent">
            <div class="container">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <div class="d-flex align-items-center flex-wrap">
                        <p class="d-flex align-items-center fs-14 mb-2 me-3 "><i class="isax isax-call5 me-2"></i>Customer Support : {{ \App\Models\Setting::getValue('header_phone', '+254 7927 24009') }}</p>
                        <p class="mb-2 d-flex align-items-center fs-14"><i class="isax isax-message-text-15 me-2"></i>Email : {{ \App\Models\Setting::getValue('contact_email', 'info@milesmontego.com') }}</p>
                    </div>
                    <div class="navbar-logo mb-2">
                        <a class="logo-dark header-logo" href="{{url('index')}}">
                            <img src="{{URL::asset('build/img/logo-dark.svg')}}" class="logo" alt="Logo">
                        </a>
                        <a class="logo-white header-logo" href="{{url('index')}}">
                            <img src="{{ \Illuminate\Support\Facades\Cache::get('system_logo', URL::asset('build/img/logo.svg')) }}" class="logo" alt="Logo">
                        </a>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="dropdown mb-2 me-3">
                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
								USD
							</a>
                            <ul class="dropdown-menu p-2 mt-2">
                                <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                            </ul>
                        </div>
                        <div class="me-3 mb-2">
                            <a href="#" id="dark-mode-toggle" class="theme-toggle">
                                <i class="isax isax-moon"></i>
                            </a>
                            <a href="#" id="light-mode-toggle" class="theme-toggle">
                                <i class="isax isax-sun-1"></i>
                            </a>
                        </div>
                        <div class="fav-dropdown mb-2 me-3">
                            <a href="{{url('wishlist')}}" class="position-relative">
                                <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                            </a>
                        </div>
                        <div>
                            <a href="#" class="text-white btn btn-dark w-100 mb-2" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Header Topbar-->

        <!-- Header -->
        <header class="header-six">
            <div class="container">
                <div class="offcanvas-info">
                    <div class="offcanvas-wrap">
                        <div class="offcanvas-detail">
                            <div class="offcanvas-head">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <a href="{{url('index')}}" class="black-logo-responsive">
                                        <img src="{{URL::asset('build/img/logo-dark.svg')}}" alt="logo-img">
                                    </a>
                                    <a href="{{url('index')}}" class="white-logo-responsive">
                                        <img src="{{URL::asset('build/img/logo.svg')}}" alt="logo-img">
                                    </a>
                                    <div class="offcanvas-close">
                                        <i class="ti ti-x"></i>
                                    </div>
                                </div>
                                <div class="wishlist-info d-flex justify-content-between align-items-center">
                                    <h6 class="fs-16 fw-medium">Wishlist</h6>
                                    <div class="d-flex align-items-center">
                                        <div class="fav-dropdown">
                                            <a href="{{url('wishlist')}}" class="position-relative">
                                                <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mobile-menu fix mb-3"></div>
                            <div class="offcanvas__contact">
                                <div class="mt-4">
                                    <div class="header-dropdown d-flex flex-fill">
                                        <div class="w-100">
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle bg-white border d-block" data-bs-toggle="dropdown" aria-expanded="false">
													USD
												</a>
                                                <ul class="dropdown-menu p-2">
                                                    <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div><a href="#" class="text-white btn btn-dark w-100 mb-3" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="offcanvas-overlay"></div>
                <div class="header-nav">
                    <div class="main-menu-wrapper">
                        <div class="navbar-logo">
                            <a class="logo-white header-logo" href="{{url('index')}}">
                                <img src="{{URL::asset('build/img/logo.svg')}}" class="logo" alt="Logo">
                            </a>
                        </div>
                        <nav id="mobile-menu">
                            <ul class="main-nav">
                                <li class="has-submenu megamenu {{ Request::is('index', '/', 'index-2', 'index-3', 'index-4', 'index-5', 'index-6', 'index-7') ? 'active' : '' }}">
                                    <a href="#">Home<i class="fa-solid fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <div class="d-none d-lg-flex align-items-center justify-content-between flex-wrap">
                                                    <h6 class="mb-3">Home Pages</h6>
                                                    <a href="#" class="btn btn-dark btn-md mb-3 text-white d-inline-block w-auto">Purchase Template</a>
                                                </div>
                                                <div class="row g-lg-4">
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index')}}"><img src="{{URL::asset('build/img/menu/home-01.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index')}}">All Bookings</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index-2') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index-2')}}"><img src="{{URL::asset('build/img/menu/home-02.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index-2')}}">{{ __('messages.hotels') }}</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index-3') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index-3')}}"><img src="{{URL::asset('build/img/menu/home-03.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index-3')}}">{{ __('messages.cars') }}</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index-4') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index-4')}}"><img src="{{URL::asset('build/img/menu/home-04.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index-4')}}">Flight</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index-5') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index-5')}}"><img src="{{URL::asset('build/img/menu/home-05.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index-5')}}">Cruise</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index-6') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index-6')}}"><img src="{{URL::asset('build/img/menu/home-06.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index-6')}}">Tours</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo {{ Request::is('index-7') ? 'active' : '' }}">
                                                            <div class="demo-img">
                                                                <a href="{{url('index-7')}}"><img src="{{URL::asset('build/img/menu/home-07.jpg')}}" class="img-fluid" alt="img"></a>
                                                            </div>
                                                            <div class="demo-info">
                                                                <a href="{{url('index-7')}}">Bus</a>
                                                            </div>
                                                        </div>
                                                    </div>  
                                                    <div class="col-lg-2">
                                                        <div class="single-demo coming-soon-item">
                                                            <div class="demo-img">
                                                               <img src="{{ URL::asset('build/img/bg/coming-soon.jpg')}}" class="img-fluid" alt="img">
                                                            </div>
                                                            <div class="demo-info">
                                                                <h6>Coming Soon</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo coming-soon-item">
                                                            <div class="demo-img">
                                                               <img src="{{ URL::asset('build/img/bg/coming-soon.jpg')}}" class="img-fluid" alt="img">
                                                            </div>
                                                            <div class="demo-info">
                                                                <h6>Coming Soon</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo coming-soon-item">
                                                            <div class="demo-img">
                                                               <img src="{{ URL::asset('build/img/bg/coming-soon.jpg')}}" class="img-fluid" alt="img">
                                                            </div>
                                                            <div class="demo-info">
                                                                <h6>Coming Soon</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo coming-soon-item">
                                                            <div class="demo-img">
                                                               <img src="{{ URL::asset('build/img/bg/coming-soon.jpg')}}" class="img-fluid" alt="img">
                                                            </div>
                                                            <div class="demo-info">
                                                                <h6>Coming Soon</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2">
                                                        <div class="single-demo coming-soon-item">
                                                            <div class="demo-img">
                                                               <img src="{{ URL::asset('build/img/bg/coming-soon.jpg')}}" class="img-fluid" alt="img">
                                                            </div>
                                                            <div class="demo-info">
                                                                <h6>Coming Soon</h6>
                                                            </div>
                                                        </div>
                                                    </div>                                                                                                       
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                <li class="{{ Request::is('flight-grid', 'flight-list', 'flight-details', 'flight-booking-confirmation', 'add-flight') ? 'active' : ''; }}">
                                    <a href="{{url('flight-grid')}}">Flight</a>
                                </li>
                                <li class="{{ Request::is('hotels', 'hotel-grid', 'hotel-list', 'hotel-map', 'hotel-details', 'booking-confirmation', 'add-hotel') ? 'active' : ''; }}">
                                    <a href="{{url('hotels')}}">Hotel</a>
                                </li>
                                <li class="{{ Request::is('car-grid', 'car-list', 'car-map', 'car-details', 'car-booking-confirmation', 'add-car') ? 'active' : ''; }}">
                                    <a href="{{url('car-grid')}}">Car</a>
                                </li>
                                <li class="{{ Request::is('cruise-grid', 'cruise-list', 'cruise-map', 'cruise-details', 'cruise-booking-confirmation', 'add-cruise') ? 'active' : ''; }}">
                                    <a href="{{url('cruise-grid')}}">{{ __('messages.cruises') }}</a>
                                </li>
                                <li class="{{ Request::is('tour-grid', 'tour-list', 'tour-map', 'tour-details', 'tour-booking-confirmation', 'add-tour') ? 'active' : ''; }}">
                                    <a href="{{url('tour-grid')}}">{{ __('messages.tours') }}</a>
                                </li>
                                <li class="{{ Request::is('bus-list', 'edit-bus', 'bus-left-sidebar', 'bus-right-sidebar', 'bus-details', 'bus-booking', 'bus-booking-confirmation', 'add-bus') ? 'active' : ''; }}">
                                    <a href="{{url('bus-list')}}">Bus</a>
                                </li>

                                <li class="{{ Request::is('awards', 'awards/*') ? 'active' : '' }}">
                                    <a href="{{ route('awards.hub') }}">Awards</a>
                                </li>
                                <li class="has-submenu mega-innermenu {{ Request::is('about-us', 'esim', 'testimonial', 'faq', 'pricing-plan', 'team', 'invoices', 'blog-grid', 'blog-list', 'blog-details', 'contact-us', 'booking-confirmation', 'destination', 'dashboard', 'customer-bus-booking', 'customer-flight-booking', 'customer-cruise-booking', 'customer-hotel-booking', 'customer-tour-booking', 'customer-car-booking', 'review', 'chat', 'notification', 'wishlist', 'wallet', 'payment', 'my-profile', 'profile-settings', 'security-settings', 'notification-settings', 'support-fixes', 'integration-settings', 'agent-dashboard', 'agent-listings', 'agent-bus-booking', 'agent-flight-booking', 'agent-hotel-booking', 'agent-tour-booking', 'agent-cruise-booking', 'agent-car-booking', 'agent-enquirers', 'agent-earnings', 'agent-review', 'agent-settings', 'agent-account-settings', 'agent-security-settings', 'agent-plans-settings', 'agent-dashboard', 'terms-conditions', 'privacy-policy', 'login', 'register', 'forgot-password', 'change-password', 'error-404', 'error-500', 'under-maintenance', 'coming-soon', 'index-rtl') ? 'active subdrop' : ''; }}">
                                    <a href="#">{{ __('messages.pages') }}<i class="fa-solid fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <div class="row">
                                                    <div class="col-lg-5"><h6 class="mb-3">Discover More</h6>
                                                        <ul>
                                                            <li><a href="{{url('about-us')}}"><i class="ti ti-info-circle me-2"></i>About Us</a></li>
                                                            <li><a href="{{url('destination')}}"><i class="ti ti-map-pin me-2"></i>Destinations</a></li>
                                                            <li><a href="{{url('esim')}}"><i class="ti ti-device-sim me-2"></i>Travel eSIM</a></li>
                                                            <li><a href="{{route('montego-foods')}}"><i class="ti ti-tools-kitchen-2 me-2"></i>Order Food</a></li>
                                                            <li><a href="{{url('faq')}}"><i class="ti ti-help me-2"></i>FAQ & Help</a></li>
                                                            <li><a href="{{url('contact-us')}}"><i class="ti ti-mail me-2"></i>{{ __('messages.contact_us') }}</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-7">
                                                        <div class="menu-dest-grid">
                                                            @forelse($menuDestinations ?? [] as $dest)
                                                            <a href="{{url('destination')}}?q={{ $dest->name }}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/{{ Str::slug($dest->name) }}/200/100" alt="{{ $dest->name }}" loading="lazy">
                                                                <div class="menu-dest-overlay"><span>{{ $dest->name }}</span></div>
                                                            </a>
                                                            @empty
                                                            <a href="{{url('destination')}}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/travel/200/100" alt="Explore">
                                                                <div class="menu-dest-overlay"><span>Explore</span></div>
                                                            </a>
                                                            @endforelse
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                        <div class="header-btn align-items-center">
                            <div class="dropdown me-3">
                                <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
									USD
								</a>
                                <ul class="dropdown-menu p-2 mt-2">
                                    <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                    <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                    <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                                </ul>
                            </div>
                            <div class="me-3">
                                <a href="{{ auth()->check() && auth()->user()->role && auth()->user()->role->name === 'agent' ? route('agent.dashboard') : (auth()->check() && auth()->user()->role && auth()->user()->role->name === 'admin' ? url('admin-dashboard') : url('dashboard')) }}">
                                    <i class="isax isax-user"></i>
                                </a>
                            </div>
                            <div class="fav-dropdown  me-3">
                                <a href="{{url('wishlist')}}" class="position-relative">
                                    <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                                </a>
                            </div>
                            <div>
                                <a href="#" class="text-white btn btn-dark w-100 mb-2" data-bs-toggle="modal" data-bs-target="#register-modal">{{ __('messages.sign_in') }}</a>
                            </div>
                        </div>
                        <div class="header__hamburger d-xl-none my-auto">
                            <div class="sidebar-menu">
                                <i class="isax isax-menu5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- /Header -->
    </div>
@endif

@if (Route::is(['index-7']))
    <div class="main-header main-header-four">
        <!-- Header -->
        <header class="header-four header-seven">
            <div class="container">
                <div class="offcanvas-info">
                    <div class="offcanvas-wrap">
                        <div class="offcanvas-detail">
                            <div class="offcanvas-head">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <a href="{{url('index')}}" class="black-logo-responsive">
                                        <img src="{{URL::asset('build/img/logo-dark.svg')}}" alt="logo-img">
                                    </a>
                                    <a href="{{url('index')}}" class="white-logo-responsive">
                                        <img src="{{URL::asset('build/img/logo.svg')}}" alt="logo-img">
                                    </a>
                                    <div class="offcanvas-close">
                                        <i class="ti ti-x"></i>
                                    </div>
                                </div>
                                <div class="wishlist-info d-flex justify-content-between align-items-center">
                                    <h6 class="fs-16 fw-medium">Wishlist</h6>
                                    <div class="d-flex align-items-center">
                                        <div class="fav-dropdown">
                                            <a href="{{url('wishlist')}}" class="position-relative">
                                                <i class="isax isax-heart"></i><span class="count-icon bg-secondary text-gray-9">0</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mobile-menu fix mb-3"></div>
                            <div class="offcanvas__contact">
                                <div class="mt-4">
                                    <div class="header-dropdown d-flex flex-fill">
                                        <div class="w-100">
                                            <div class="dropdown flag-dropdown mb-2">
                                                <a href="#" class="dropdown-toggle bg-white border d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                                </a>
                                                <ul class="dropdown-menu p-2">
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/arab-flag.svg')}}" class="me-2" alt="flag">ARA
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                                            <img src="{{URL::asset('build/img/flags/france-flag.svg')}}" class="me-2" alt="flag">FRE
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle bg-white border d-block" data-bs-toggle="dropdown" aria-expanded="false">
													USD
												</a>
                                                <ul class="dropdown-menu p-2">
                                                    <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                                    <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="btn btn-dark w-100 mb-3"><a href="#" class="text-white" data-bs-toggle="modal" data-bs-target="#login-modal">{{ __('messages.sign_in') }}</a> / <a href="#" class="text-white" data-bs-toggle="modal" data-bs-target="#register-modal">{{ __('messages.sign_up') }}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="offcanvas-overlay"></div>
                <div class="header-nav">
                    <div class="main-menu-wrapper">
                        <div class="navbar-logo">
                            <a class="logo-white header-logo" href="{{url('index')}}">
                                <img src="{{URL::asset('build/img/logo-dark.svg')}}" class="logo" alt="Logo">
                            </a>
                            <a class="logo-dark header-logo" href="{{url('index')}}">
                                <img src="{{URL::asset('build/img/logo.svg')}}" class="logo" alt="Logo">
                            </a>
                        </div>
                        <nav id="mobile-menu">
                            <ul class="main-nav">
                                <li class="{{ Request::is('flight-grid', 'flight-list', 'flight-details', 'flight-booking-confirmation', 'add-flight') ? 'active' : ''; }}">
                                    <a href="{{url('flight-grid')}}">Flight</a>
                                </li>
                                <li class="{{ Request::is('hotels', 'hotel-grid', 'hotel-list', 'hotel-map', 'hotel-details', 'booking-confirmation', 'add-hotel') ? 'active' : ''; }}">
                                    <a href="{{url('hotels')}}">Hotel</a>
                                </li>
                                <li class="{{ Request::is('car-grid', 'car-list', 'car-map', 'car-details', 'car-booking-confirmation', 'add-car') ? 'active' : ''; }}">
                                    <a href="{{url('car-grid')}}">Car</a>
                                </li>
                                <li class="{{ Request::is('cruise-grid', 'cruise-list', 'cruise-map', 'cruise-details', 'cruise-booking-confirmation', 'add-cruise') ? 'active' : ''; }}">
                                    <a href="{{url('cruise-grid')}}">{{ __('messages.cruises') }}</a>
                                </li>
                                <li class="{{ Request::is('tour-grid', 'tour-list', 'tour-map', 'tour-details', 'tour-booking-confirmation', 'add-tour') ? 'active' : ''; }}">
                                    <a href="{{url('tour-grid')}}">{{ __('messages.tours') }}</a>
                                </li>
                                <li class="{{ Request::is('bus-list', 'edit-bus', 'bus-left-sidebar', 'bus-right-sidebar', 'bus-details', 'bus-booking', 'bus-booking-confirmation', 'add-bus') ? 'active' : ''; }}">
                                    <a href="{{url('bus-list')}}">Bus</a>
                                </li>

                                <li class="{{ Request::is('awards', 'awards/*') ? 'active' : '' }}">
                                    <a href="{{ route('awards.hub') }}">Awards</a>
                                </li>
                                <li class="has-submenu mega-innermenu {{ Request::is('about-us', 'esim', 'testimonial', 'faq', 'pricing-plan', 'team', 'invoices', 'blog-grid', 'blog-list', 'blog-details', 'contact-us', 'booking-confirmation', 'destination', 'dashboard', 'customer-bus-booking', 'customer-flight-booking', 'customer-cruise-booking', 'customer-hotel-booking', 'customer-tour-booking', 'customer-car-booking', 'review', 'chat', 'notification', 'wishlist', 'wallet', 'payment', 'my-profile', 'profile-settings', 'security-settings', 'notification-settings', 'support-fixes', 'integration-settings', 'agent-dashboard', 'agent-listings', 'agent-bus-booking', 'agent-flight-booking', 'agent-hotel-booking', 'agent-tour-booking', 'agent-cruise-booking', 'agent-car-booking', 'agent-enquirers', 'agent-earnings', 'agent-review', 'agent-settings', 'agent-account-settings', 'agent-security-settings', 'agent-plans-settings', 'agent-dashboard', 'terms-conditions', 'privacy-policy', 'login', 'register', 'forgot-password', 'change-password', 'error-404', 'error-500', 'under-maintenance', 'coming-soon', 'index-rtl') ? 'active subdrop' : ''; }}">
                                    <a href="#">{{ __('messages.pages') }}<i class="fa-solid fa-angle-down"></i></a>
                                    <ul class="submenu mega-submenu">
                                        <li>
                                            <div class="megamenu-wrapper">
                                                <div class="row">
                                                    <div class="col-lg-5"><h6 class="mb-3">Discover More</h6>
                                                        <ul>
                                                            <li><a href="{{url('about-us')}}"><i class="ti ti-info-circle me-2"></i>About Us</a></li>
                                                            <li><a href="{{url('destination')}}"><i class="ti ti-map-pin me-2"></i>Destinations</a></li>
                                                            <li><a href="{{url('esim')}}"><i class="ti ti-device-sim me-2"></i>Travel eSIM</a></li>
                                                            <li><a href="{{route('montego-foods')}}"><i class="ti ti-tools-kitchen-2 me-2"></i>Order Food</a></li>
                                                            <li><a href="{{url('faq')}}"><i class="ti ti-help me-2"></i>FAQ & Help</a></li>
                                                            <li><a href="{{url('contact-us')}}"><i class="ti ti-mail me-2"></i>{{ __('messages.contact_us') }}</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-lg-7">
                                                        <div class="menu-dest-grid">
                                                            @forelse($menuDestinations ?? [] as $dest)
                                                            <a href="{{url('destination')}}?q={{ $dest->name }}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/{{ Str::slug($dest->name) }}/200/100" alt="{{ $dest->name }}" loading="lazy">
                                                                <div class="menu-dest-overlay"><span>{{ $dest->name }}</span></div>
                                                            </a>
                                                            @empty
                                                            <a href="{{url('destination')}}" class="menu-dest-card">
                                                                <img src="https://picsum.photos/seed/travel/200/100" alt="Explore">
                                                                <div class="menu-dest-overlay"><span>Explore</span></div>
                                                            </a>
                                                            @endforelse
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                        <div class="header-btn d-flex align-items-center">
                            <div class="dropdown me-3">
                                <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
									USD
								</a>
                                <ul class="dropdown-menu p-2 mt-2">
                                    <li><a class="dropdown-item rounded" href="#">USD</a></li>
                                    <li><a class="dropdown-item rounded" href="#">YEN</a></li>
                                    <li><a class="dropdown-item rounded" href="#">EURO</a></li>
                                </ul>
                            </div>
                            <div class="dropdown flag-dropdown me-3">
                                <a href="#" class="d-inline-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" alt="flag">
                                </a>
                                <ul class="dropdown-menu p-2 mt-2">
                                    <li>
                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                            <img src="{{URL::asset('build/img/flags/us-flag.svg')}}" class="me-2" alt="flag">ENG
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                            <img src="{{URL::asset('build/img/flags/arab-flag.svg')}}" class="me-2" alt="flag">ARA
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded d-flex align-items-center" href="#">
                                            <img src="{{URL::asset('build/img/flags/france-flag.svg')}}" class="me-2" alt="flag">FRE
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="me-3">
                                <a href="#" id="dark-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-moon"></i>
                                </a>
                                <a href="#" id="light-mode-toggle" class="theme-toggle">
                                    <i class="isax isax-sun-1"></i>
                                </a>
                            </div>
                            <a href="#" class="btn btn-primary">Login</a>
                            <a href="#" class="btn btn-dark">Register</a>
                            <div class="header__hamburger d-xl-none my-auto">
                                <div class="sidebar-menu">
                                    <i class="isax isax-menu5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- /Header -->
    </div>
@endif


