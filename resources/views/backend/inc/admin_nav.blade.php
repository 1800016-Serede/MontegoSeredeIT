<div class="aiz-topbar px-15px px-lg-25px d-flex align-items-stretch justify-content-between">
    <div class="d-flex">
        <div class="aiz-topbar-nav-toggler d-flex align-items-center justify-content-start ml-0 mr-2" data-toggle="aiz-mobile-nav">
            <a class="btn btn-topbar has-transition btn-icon p-0 d-flex align-items-center" href="javascript:void(0)">
                <i class="las la-bars fs-20 text-muted"></i>
            </a>
        </div>
    </div>
    <div class="d-flex justify-content-end align-items-center flex-grow-1">
        <div class="aiz-topbar-item">
            <div class="align-items-stretch d-flex dropdown">
                <a class="dropdown-toggle no-arrow text-dark" data-toggle="dropdown" href="javascript:void(0);" role="button">
                    <span class="d-flex align-items-center">
                        <span class="d-none d-md-block mr-2">
                            <span class="d-block fw-500">{{ Auth::user()->name }}</span>
                        </span>
                        <span class="size-40px rounded-circle overflow-hidden bg-primary d-flex align-items-center justify-content-center">
                            <i class="las la-user text-white fs-18"></i>
                        </span>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-animated dropdown-menu-md">
                    <a href="{{ route('admin-dashboard') }}" class="dropdown-item">
                        <i class="las la-home mr-2"></i>
                        <span>Dashboard</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('logout') }}" class="dropdown-item"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="las la-sign-out-alt mr-2"></i>
                        <span>Logout</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
