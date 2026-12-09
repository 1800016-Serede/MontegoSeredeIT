<!DOCTYPE html>
<html lang="{{ $currentLocale ?? app()->getLocale() }}" dir="{{ $textDirection ?? 'ltr' }}">
<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\Models\Setting::getValue('system_title', 'Miles Tour - Travel and Tour Booking') }}</title>
    <meta name="description" content="@yield('meta_description', 'Miles Montego - A premium Bootstrap 5 template crafted for travel and tour booking. Tailored for travel agencies and booking platforms, it features flight, hotel, and tour reservations, and holiday packages.')">
    <meta name="keywords" content="travel booking template, tour booking, Bootstrap 5 travel template, Miles Montego, hotel booking, flights booking, holiday packages, tour agency website, travel agency template, travel HTML template, booking system, responsive travel template, Bootstrap travel website">
    <meta name="author" content="Dreams Technologies">
    <meta name="robots" content="index, follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ url('/') }}">
    
    <!-- Currency Data for JavaScript -->
    <script>
        window.currentCurrency = @json($currentCurrency ?? ['code' => 'USD', 'symbol' => '$', 'exchange_rate' => 1]);
        window.currentLocale = "{{ $currentLocale ?? 'en' }}";
    </script>

@php
    $__isAdminPage = request()->is('admin/*') || request()->routeIs('admin*') || (isset($page) && str_starts_with($page, 'admin'));
@endphp
@include('layout.partials.head-css')
@if($__isAdminPage)
<link rel="stylesheet" href="{{ URL::asset('build/css/admin-ui.css') }}">
@endif
</head>

@php $__bodyClass = trim(View::yieldContent('body_class')); @endphp
@if(!Route::is(['login','register','forgot-password','change-password','error-404','error-500','under-maintenance','coming-soon']))
<body @class(['mm-admin' => $__isAdminPage, $__bodyClass => $__bodyClass !== ''])>
@endif

@if(Route::is(['index','index-2','index-3','index-4','index-5','index-6', 'index-7']))
 <!-- Loader -->
 <div id="loader-wrapper">
    <div id="loader">
        <div class="loader-brand">
            <span class="brand-miles">Miles</span>
            <span class="brand-montego">Montego</span>
        </div>
        <div class="loader-plane">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
            </svg>
        </div>
        <div class="loader-tagline">Your Journey Awaits...</div>
    </div>
</div>
<!-- /Loader -->
@endif	

@if(Route::is(['login','register','forgot-password','change-password']))
<body class="bg-light-200">
@endif
@if(Route::is(['error-404','error-500','under-maintenance','coming-soon']))
<body class="bg-primary-transparent">
@endif   
@if(Route::is(['coming-soon']))
<body class="coming-soon-bg">
@endif  

@php
    $isAdminPage = $__isAdminPage;
    $isAgentPage = request()->is('agent/*') || request()->routeIs('agent.*') || (isset($page) && str_starts_with($page, 'agent'));
    $isDashboardPage = $isAdminPage || $isAgentPage;
    $excludeHeaderFooter = Route::is(['login','register','forgot-password','change-password','error-404','error-500','under-maintenance','coming-soon']) || $isDashboardPage;
@endphp

@if(!$excludeHeaderFooter)
@include('layout.partials.topbar')
@endif
@if($isAdminPage)
@include('admin-header')
@endif
@if($isAgentPage)
@include('agent-header')
@endif
@yield('content')
@if($isAdminPage)
    </div>{{-- /.mm-main --}}
</div>{{-- /.mm-shell --}}
@endif
@if(!$excludeHeaderFooter)
@include('layout.partials.footer')
@endif

@if(!$isDashboardPage)
 <!-- Cursor -->
 <div class="xb-cursor tx-js-cursor">
  <div class="xb-cursor-wrapper">
      <div class="xb-cursor--follower xb-js-follower"></div>
  </div>
</div>
<!-- /Cursor -->

<div class="back-to-top">
<a class="back-to-top-icon align-items-center justify-content-center d-flex"  href="#top"><i class="fa-solid fa-arrow-up"></i></a>
</div>
@endif

{{-- Corner Notification Widgets (Flash Deals, Social Proof) --}}
@if(!$excludeHeaderFooter)
@include('components.corner-notifications')
@endif

@if(!$isDashboardPage)
@component('components.modal-popup')
@endcomponent
@endif

@include('layout.partials.vendor-scripts')

@if($isAdminPage)
<script src="{{ URL::asset('build/js/admin-ui.js') }}"></script>
@endif

@stack('scripts')

</body>
</html>
