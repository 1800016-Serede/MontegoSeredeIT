<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use App\Models\Currency;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleAndCurrency
{
    /**
     * Supported locales with their configurations
     */
    protected array $supportedLocales = [
        'en' => ['name' => 'English', 'flag' => 'us-flag.svg', 'code' => 'ENG', 'dir' => 'ltr'],
        'ar' => ['name' => 'Arabic', 'flag' => 'arab-flag.svg', 'code' => 'ARA', 'dir' => 'rtl'],
        'fr' => ['name' => 'French', 'flag' => 'france-flag.svg', 'code' => 'FRA', 'dir' => 'ltr'],
        'es' => ['name' => 'Spanish', 'flag' => 'es.png', 'code' => 'ESP', 'dir' => 'ltr'],
        'sw' => ['name' => 'Swahili', 'flag' => 'ke.png', 'code' => 'SWA', 'dir' => 'ltr'],
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Set locale from session or default
        $locale = Session::get('locale', config('app.locale', 'en'));
        
        // Validate locale is supported
        if (!array_key_exists($locale, $this->supportedLocales)) {
            $locale = 'en';
        }
        
        // Set application locale
        App::setLocale($locale);
        
        // Get language configuration for views
        $language = Session::get('language', $this->supportedLocales[$locale]);
        
        // Set currency from session or default to USD
        $currency = Session::get('currency');
        
        if (!$currency) {
            // Use cached currency to avoid DB query on every request
            $currency = Cache::remember('default_currency_usd', 3600, function () {
                $usd = Currency::where('code', 'USD')->where('is_active', true)->first();
                
                if ($usd) {
                    return [
                        'id' => $usd->id,
                        'code' => $usd->code,
                        'symbol' => $usd->symbol,
                        'name' => $usd->name,
                        'exchange_rate' => (float) $usd->exchange_rate,
                    ];
                }
                
                // Fallback default
                return [
                    'id' => 0,
                    'code' => 'USD',
                    'symbol' => '$',
                    'name' => 'US Dollar',
                    'exchange_rate' => 1.00,
                ];
            });
            
            Session::put('currency', $currency);
        }
        
        // Share locale and currency data with all views
        View::share('currentLocale', $locale);
        View::share('currentLanguage', $language);
        View::share('currentCurrency', $currency);
        View::share('supportedLocales', $this->supportedLocales);
        View::share('textDirection', $this->supportedLocales[$locale]['dir'] ?? 'ltr');
        
        return $next($request);
    }
}
