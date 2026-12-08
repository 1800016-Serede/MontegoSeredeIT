@php
    $adminUser = auth()->user();
    $currentPath = trim(request()->path(), '/');

    $navGroups = [
        'Overview' => [
            ['Dashboard', 'admin-dashboard', 'isax-element-3'],
        ],
        'Bookings' => [
            ['Flights', 'admin-flight-booking', 'isax-airplane'],
            ['Hotels', 'admin-hotel-booking', 'isax-buildings-2'],
            ['Cars', 'admin-car-booking', 'isax-car'],
            ['Tours', 'admin-tour-booking', 'isax-camera'],
            ['Cruises', 'admin-cruise-booking', 'isax-ship'],
            ['Buses', 'admin-bus-booking', 'isax-bus'],
        ],
        'Content' => [
            ['Events', 'admin/events', 'isax-calendar-1'],
            ['Event bookings', 'admin/event-bookings', 'isax-ticket'],
            ['Awards', 'admin/awards', 'isax-cup'],
            ['Deals', 'admin/deals', 'isax-percentage-circle'],
            ['Destinations', 'admin/destinations', 'isax-location'],
            ['eSIM destinations', 'admin/esim-destinations', 'isax-simcard'],
            ['Marketing banners', 'admin/marketing-banners', 'isax-gallery'],
            ['Partners', 'admin/partners', 'isax-profile-2user'],
            ['Corner notifications', 'admin/corner-notifications', 'isax-notification'],
        ],
        'Commerce' => [
            ['Products', 'admin/products', 'isax-box'],
            ['Categories', 'admin/product-categories', 'isax-category'],
            ['Reviews', 'admin/product-reviews', 'isax-star'],
            ['Montego Foods', 'admin-montego-foods', 'isax-cup'],
            ['Promotions', 'admin-promotions', 'isax-discount-shape'],
            ['Payment gateways', 'admin-payment-gateways', 'isax-card'],
            ['Plans', 'admin-plans-settings', 'isax-crown'],
        ],
        'People' => [
            ['Users', 'admin/users', 'isax-user'],
            ['Agents', 'admin/agents', 'isax-people'],
            ['Agent permissions', 'admin/agent-permissions', 'isax-shield-tick'],
            ['Staff', 'admin-staff', 'isax-profile-tick'],
            ['Expert applications', 'admin/expert-applications', 'isax-teacher'],
        ],
        'Settings' => [
            ['Website settings', 'admin/website-settings', 'isax-setting-2'],
            ['Account settings', 'admin-account-settings', 'isax-user-square'],
            ['Security', 'admin-security-settings', 'isax-security'],
            ['Auth settings', 'admin/auth-settings', 'isax-lock'],
            ['Countries', 'admin-countries', 'isax-global'],
            ['Currencies', 'admin-currencies', 'isax-money'],
            ['Email templates', 'admin/email-templates', 'isax-sms'],
            ['Mail settings', 'admin/mail-settings', 'isax-sms-tracking'],
            ['Providers', 'admin/providers', 'isax-plugin'],
        ],
    ];

    $isActivePath = function (string $path) use ($currentPath) {
        return $currentPath === $path || str_starts_with($currentPath, $path . '/');
    };

    $pageTitle = 'Admin dashboard';
    foreach ($navGroups as $items) {
        foreach ($items as [$label, $path]) {
            if ($isActivePath($path)) {
                $pageTitle = $label;
                break 2;
            }
        }
    }
@endphp

{{-- Sidebar rail --}}
<aside class="mm-rail" aria-label="Admin navigation">
    <div class="mm-rail__brand">
        <span class="mm-rail__mark" aria-hidden="true">MM</span>
        <span>
            <span class="mm-rail__name d-block">Miles Montego</span>
            <span class="mm-rail__role">Admin console</span>
        </span>
    </div>

    <div class="mm-rail__filter">
        <label class="visually-hidden" for="mm-nav-filter">Filter navigation</label>
        <input type="text" id="mm-nav-filter" placeholder="Jump to…" autocomplete="off">
    </div>

    <div class="mm-rail__scroll">
        @foreach ($navGroups as $group => $items)
            <div class="mm-nav__group">
                <div class="mm-nav__label">{{ $group }}</div>
                @foreach ($items as [$label, $path, $icon])
                    <a href="{{ url($path) }}"
                       class="mm-nav__item {{ $isActivePath($path) ? 'is-active' : '' }}"
                       @if ($isActivePath($path)) aria-current="page" @endif>
                        <i class="{{ $icon }}" aria-hidden="true"></i>
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </div>

    <div class="mm-rail__foot">
        <a href="{{ url('/') }}" target="_blank" rel="noopener">
            <i class="isax isax-export me-1" aria-hidden="true"></i> View storefront
        </a>
    </div>
</aside>

<div class="mm-rail-backdrop" aria-hidden="true"></div>

{{-- Top bar --}}
<div class="mm-shell">
    <header class="mm-topbar">
        <button type="button" class="mm-topbar__toggle" aria-label="Toggle navigation" aria-expanded="false">
            <i class="isax isax-menu-1" aria-hidden="true"></i>
        </button>

        <div class="mm-topbar__title">
            <strong>{{ $pageTitle }}</strong>
            <span class="mm-topbar__crumb">{{ str_replace('/', ' / ', $currentPath ?: 'admin') }}</span>
        </div>

        <div class="mm-topbar__spacer"></div>

        <div class="mm-topbar__actions">
            <a href="{{ url('admin/events') }}" class="mm-icon-btn" title="Events">
                <i class="isax isax-calendar-1" aria-hidden="true"></i>
            </a>
            <a href="{{ url('admin/corner-notifications') }}" class="mm-icon-btn" title="Notifications">
                <i class="isax isax-notification" aria-hidden="true"></i>
            </a>
            <a href="{{ url('admin/users') }}" class="mm-icon-btn" title="Users">
                <i class="isax isax-user" aria-hidden="true"></i>
            </a>

            <div class="dropdown">
                <a href="#" class="mm-profile" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="mm-profile__avatar">{{ strtoupper(substr($adminUser->name ?? 'A', 0, 1)) }}</span>
                    <span class="d-none d-lg-flex flex-column">
                        <span class="mm-profile__name">{{ $adminUser->name ?? 'Administrator' }}</span>
                        <span class="mm-profile__role">Administrator</span>
                    </span>
                    <i class="isax isax-arrow-down-1 fs-12 ms-1" aria-hidden="true"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="{{ url('admin-account-settings') }}">Account settings</a></li>
                    <li><a class="dropdown-item" href="{{ url('admin-security-settings') }}">Security</a></li>
                    <li><a class="dropdown-item" href="{{ url('/') }}" target="_blank" rel="noopener">View storefront</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">Sign out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <div class="mm-main">
