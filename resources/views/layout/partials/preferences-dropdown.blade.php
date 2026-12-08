{{--
    Preferences Dropdowns Partial
    Contains: Language Switcher, Currency Switcher (Mega), Wishlist Icon
    Include this in topbar sections
--}}

@php
    // Get current preferences from session (middleware sets these)
    $currentLocale = $currentLocale ?? session('locale', 'en');
    $currentLanguage = $currentLanguage ?? session('language', ['name' => 'English', 'flag' => 'us-flag.svg', 'code' => 'ENG']);
    $currentCurrency = $currentCurrency ?? session('currency', ['code' => 'USD', 'symbol' => '$', 'name' => 'US Dollar']);
    
    // Get available currencies from database - group by popular/other
    $allCurrencies = \App\Models\Currency::where('is_active', true)->orderBy('code')->get();
    
    // Popular currencies (most commonly used)
    $popularCodes = ['USD', 'EUR', 'GBP', 'KES', 'CAD', 'AUD', 'JPY', 'CNY', 'INR', 'CHF', 'ZAR', 'AED'];
    $popularCurrencies = $allCurrencies->filter(fn($c) => in_array($c->code, $popularCodes))->sortBy(function($c) use ($popularCodes) {
        return array_search($c->code, $popularCodes);
    });
    $otherCurrencies = $allCurrencies->filter(fn($c) => !in_array($c->code, $popularCodes));
    
    if ($allCurrencies->isEmpty()) {
        $popularCurrencies = collect([
            (object)['code' => 'USD', 'symbol' => '$', 'name' => 'US Dollar'],
            (object)['code' => 'EUR', 'symbol' => '€', 'name' => 'Euro'],
            (object)['code' => 'GBP', 'symbol' => '£', 'name' => 'British Pound'],
            (object)['code' => 'KES', 'symbol' => 'KSh', 'name' => 'Kenyan Shilling'],
        ]);
        $otherCurrencies = collect([]);
    }
    
    // Available languages (from middleware or fallback)
    $languages = $supportedLocales ?? [
        'en' => ['name' => 'English', 'flag' => 'us-flag.svg', 'code' => 'ENG', 'dir' => 'ltr'],
        'ar' => ['name' => 'Arabic', 'flag' => 'arab-flag.svg', 'code' => 'ARA', 'dir' => 'rtl'],
        'fr' => ['name' => 'French', 'flag' => 'france-flag.svg', 'code' => 'FRA', 'dir' => 'ltr'],
        'es' => ['name' => 'Spanish', 'flag' => 'es.png', 'code' => 'ESP', 'dir' => 'ltr'],
        'sw' => ['name' => 'Swahili', 'flag' => 'ke.png', 'code' => 'SWA', 'dir' => 'ltr'],
    ];
    
    // Get wishlist count
    $wishlistCount = 0;
    if (auth()->check()) {
        $wishlistCount = \App\Models\Wishlist::where('user_id', auth()->id())->count();
    } else {
        $wishlistCount = count(session('guest_wishlist', []));
    }
@endphp

{{-- Language Dropdown --}}
<div class="dropdown flag-dropdown mb-2 me-3" style="background: transparent !important;">
    <a href="#" class="dropdown-toggle d-inline-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false" id="languageDropdown" style="background: transparent !important;">
        <img src="{{ URL::asset('build/img/flags/' . $currentLanguage['flag']) }}" class="me-2" alt="flag" style="width: 20px; height: 14px; object-fit: cover;">
        <span class="current-language-code">{{ $currentLanguage['code'] }}</span>
    </a>
    <ul class="dropdown-menu p-2 mt-2">
        @foreach($languages as $locale => $lang)
            <li>
                <a class="dropdown-item rounded d-flex align-items-center language-option {{ $currentLocale === $locale ? 'active' : '' }}" 
                   href="#" 
                   data-locale="{{ $locale }}"
                   data-flag="{{ $lang['flag'] }}"
                   data-code="{{ $lang['code'] }}">
                    <img src="{{ URL::asset('build/img/flags/' . $lang['flag']) }}" class="me-2" alt="flag" style="width: 20px; height: 14px; object-fit: cover;">
                    {{ $lang['code'] }}
                    @if($currentLocale === $locale)
                        <i class="ti ti-check ms-auto text-primary"></i>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</div>

{{-- Currency Mega Dropdown --}}
<div class="dropdown currency-dropdown currency-mega-dropdown mb-2 me-3" style="background: transparent !important;">
    <a href="#" class="dropdown-toggle d-inline-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false" id="currencyDropdown" style="background: transparent !important;">
        <span class="current-currency-symbol me-1">{{ $currentCurrency['symbol'] }}</span>
        <span class="current-currency-code">{{ $currentCurrency['code'] }}</span>
    </a>
    <div class="dropdown-menu currency-mega-menu p-3 mt-2">
        {{-- Search Box --}}
        <div class="currency-search-box mb-3">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0"><i class="ti ti-search"></i></span>
                <input type="text" class="form-control border-start-0 currency-search-input" placeholder="Search currency..." autocomplete="off">
            </div>
        </div>
        
        {{-- Popular Currencies --}}
        <div class="currency-section mb-3">
            <h6 class="currency-section-title text-muted fs-12 fw-semibold mb-2 text-uppercase">Popular</h6>
            <div class="currency-grid popular-currencies">
                @foreach($popularCurrencies as $currency)
                    <a href="#" class="currency-item currency-option {{ $currentCurrency['code'] === $currency->code ? 'active' : '' }}" 
                       data-currency="{{ $currency->code }}"
                       data-symbol="{{ $currency->symbol }}"
                       data-name="{{ $currency->name ?? $currency->code }}"
                       title="{{ $currency->name ?? $currency->code }}">
                        <span class="currency-symbol">{{ $currency->symbol }}</span>
                        <span class="currency-code">{{ $currency->code }}</span>
                        @if($currentCurrency['code'] === $currency->code)
                            <i class="ti ti-check currency-check"></i>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
        
        {{-- All Other Currencies --}}
        @if($otherCurrencies->count() > 0)
        <div class="currency-section">
            <h6 class="currency-section-title text-muted fs-12 fw-semibold mb-2 text-uppercase">All Currencies</h6>
            <div class="currency-grid other-currencies" style="max-height: 200px; overflow-y: auto;">
                @foreach($otherCurrencies as $currency)
                    <a href="#" class="currency-item currency-option {{ $currentCurrency['code'] === $currency->code ? 'active' : '' }}" 
                       data-currency="{{ $currency->code }}"
                       data-symbol="{{ $currency->symbol }}"
                       data-name="{{ $currency->name ?? $currency->code }}"
                       title="{{ $currency->name ?? $currency->code }}">
                        <span class="currency-symbol">{{ $currency->symbol }}</span>
                        <span class="currency-code">{{ $currency->code }}</span>
                        @if($currentCurrency['code'] === $currency->code)
                            <i class="ti ti-check currency-check"></i>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
        @endif
        
        {{-- No Results Message --}}
        <div class="currency-no-results text-center text-muted py-3 d-none">
            <i class="ti ti-mood-sad fs-24 d-block mb-2"></i>
            No currencies found
        </div>
    </div>
</div>

{{-- Wishlist Icon --}}
<div class="fav-dropdown mb-2" style="background: transparent !important;">
    <a href="{{ url('wishlist') }}" class="position-relative" title="Wishlist" style="background: transparent !important;">
        <i class="isax isax-heart"></i>
        <span class="count-icon wishlist-count bg-secondary text-gray-9" id="wishlistCount">{{ $wishlistCount }}</span>
    </a>
</div>
