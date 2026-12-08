<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PreferencesController extends Controller
{
    /**
     * Available languages with their flags and labels
     */
    protected $languages = [
        'en' => ['name' => 'English', 'flag' => 'us-flag.svg', 'code' => 'ENG'],
        'ar' => ['name' => 'Arabic', 'flag' => 'arab-flag.svg', 'code' => 'ARA'],
        'fr' => ['name' => 'French', 'flag' => 'france-flag.svg', 'code' => 'FRA'],
        'es' => ['name' => 'Spanish', 'flag' => 'es.png', 'code' => 'ESP'],
        'sw' => ['name' => 'Swahili', 'flag' => 'ke.png', 'code' => 'SWA'],
    ];

    /**
     * Switch the current language/locale
     */
    public function switchLanguage(Request $request)
    {
        $request->validate([
            'locale' => 'required|string|in:en,ar,fr,es,sw'
        ]);

        $locale = $request->input('locale');
        
        // Store in session
        Session::put('locale', $locale);
        Session::put('language', $this->languages[$locale] ?? $this->languages['en']);

        // Set application locale
        app()->setLocale($locale);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Language changed successfully',
                'locale' => $locale,
                'language' => $this->languages[$locale] ?? $this->languages['en']
            ]);
        }

        return back()->with('success', 'Language changed successfully');
    }

    /**
     * Switch the current currency
     */
    public function switchCurrency(Request $request)
    {
        $request->validate([
            'currency' => 'required|string|max:3'
        ]);

        $currencyCode = strtoupper($request->input('currency'));
        
        // Find currency from database
        $currency = Currency::where('code', $currencyCode)
            ->where('is_active', true)
            ->first();

        if (!$currency) {
            // Fallback to USD if currency not found
            $currency = Currency::where('code', 'USD')->first();
            if (!$currency) {
                // Create default USD currency if none exists
                $currency = (object)[
                    'id' => 0,
                    'code' => 'USD',
                    'symbol' => '$',
                    'name' => 'US Dollar',
                    'exchange_rate' => 1.00
                ];
            }
        }

        // Store in session
        Session::put('currency', [
            'id' => $currency->id ?? 0,
            'code' => $currency->code,
            'symbol' => $currency->symbol ?? '$',
            'name' => $currency->name ?? 'US Dollar',
            'exchange_rate' => $currency->exchange_rate ?? 1.00
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Currency changed to ' . $currency->code,
                'currency' => Session::get('currency')
            ]);
        }

        return back()->with('success', 'Currency changed to ' . $currency->code);
    }

    /**
     * Get current preferences (language, currency, wishlist count)
     */
    public function getPreferences(Request $request)
    {
        $locale = Session::get('locale', 'en');
        $currency = Session::get('currency', [
            'code' => 'USD',
            'symbol' => '$',
            'name' => 'US Dollar',
            'exchange_rate' => 1.00
        ]);

        $wishlistCount = $this->getWishlistCountValue();

        return response()->json([
            'locale' => $locale,
            'language' => $this->languages[$locale] ?? $this->languages['en'],
            'currency' => $currency,
            'wishlist_count' => $wishlistCount,
            'available_languages' => $this->languages,
            'available_currencies' => Currency::where('is_active', true)->get(['id', 'code', 'symbol', 'name'])
        ]);
    }

    /**
     * Get all available currencies
     */
    public function getCurrencies()
    {
        $currencies = Currency::where('is_active', true)->get(['id', 'code', 'symbol', 'name', 'exchange_rate']);
        
        return response()->json([
            'success' => true,
            'currencies' => $currencies,
            'current' => Session::get('currency.code', 'USD')
        ]);
    }

    /**
     * Get all available languages
     */
    public function getLanguages()
    {
        return response()->json([
            'success' => true,
            'languages' => $this->languages,
            'current' => Session::get('locale', 'en')
        ]);
    }

    /**
     * Add item to wishlist
     */
    public function addToWishlist(Request $request)
    {
        $request->validate([
            'type' => 'required|string|in:hotel,flight,tour,car,cruise,bus,villa,deal',
            'id' => 'required|integer'
        ]);

        $type = $request->input('type');
        $itemId = $request->input('id');
        
        // Map type to model class
        $modelMap = [
            'hotel' => 'App\\Models\\Hotel',
            'flight' => 'App\\Models\\Flight',
            'tour' => 'App\\Models\\Villa',
            'car' => 'App\\Models\\Car',
            'cruise' => 'App\\Models\\Cruise',
            'bus' => 'App\\Models\\Bus',
            'villa' => 'App\\Models\\Villa',
            'deal' => 'App\\Models\\Deal',
        ];

        $modelClass = $modelMap[$type] ?? null;
        
        if (!$modelClass) {
            return response()->json(['success' => false, 'message' => 'Invalid item type'], 400);
        }

        if (auth()->check()) {
            // For authenticated users, save to database
            $exists = Wishlist::where('user_id', auth()->id())
                ->where('wishlistable_type', $modelClass)
                ->where('wishlistable_id', $itemId)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Item already in wishlist',
                    'wishlist_count' => $this->getWishlistCountValue()
                ]);
            }

            Wishlist::create([
                'user_id' => auth()->id(),
                'wishlistable_type' => $modelClass,
                'wishlistable_id' => $itemId,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Added to wishlist',
                'wishlist_count' => $this->getWishlistCountValue()
            ]);
        } else {
            // For guests, save to session
            $sessionWishlist = Session::get('guest_wishlist', []);
            $key = $type . '_' . $itemId;

            if (isset($sessionWishlist[$key])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Item already in wishlist',
                    'wishlist_count' => count($sessionWishlist)
                ]);
            }

            $sessionWishlist[$key] = [
                'type' => $type,
                'id' => $itemId,
                'added_at' => now()->toISOString()
            ];

            Session::put('guest_wishlist', $sessionWishlist);

            return response()->json([
                'success' => true,
                'message' => 'Added to wishlist',
                'wishlist_count' => count($sessionWishlist)
            ]);
        }
    }

    /**
     * Remove item from wishlist
     */
    public function removeFromWishlist(Request $request)
    {
        $request->validate([
            'type' => 'required|string|in:hotel,flight,tour,car,cruise,bus,villa,deal',
            'id' => 'required|integer'
        ]);

        $type = $request->input('type');
        $itemId = $request->input('id');

        $modelMap = [
            'hotel' => 'App\\Models\\Hotel',
            'flight' => 'App\\Models\\Flight',
            'tour' => 'App\\Models\\Villa',
            'car' => 'App\\Models\\Car',
            'cruise' => 'App\\Models\\Cruise',
            'bus' => 'App\\Models\\Bus',
            'villa' => 'App\\Models\\Villa',
            'deal' => 'App\\Models\\Deal',
        ];

        $modelClass = $modelMap[$type] ?? null;

        if (auth()->check()) {
            Wishlist::where('user_id', auth()->id())
                ->where('wishlistable_type', $modelClass)
                ->where('wishlistable_id', $itemId)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Removed from wishlist',
                'wishlist_count' => $this->getWishlistCountValue()
            ]);
        } else {
            $sessionWishlist = Session::get('guest_wishlist', []);
            $key = $type . '_' . $itemId;
            
            unset($sessionWishlist[$key]);
            Session::put('guest_wishlist', $sessionWishlist);

            return response()->json([
                'success' => true,
                'message' => 'Removed from wishlist',
                'wishlist_count' => count($sessionWishlist)
            ]);
        }
    }

    /**
     * Toggle wishlist item (add if not exists, remove if exists)
     */
    public function toggleWishlist(Request $request)
    {
        $request->validate([
            'type' => 'required|string|in:hotel,flight,tour,car,cruise,bus,villa,deal',
            'id' => 'required|integer'
        ]);

        $type = $request->input('type');
        $itemId = $request->input('id');

        $modelMap = [
            'hotel' => 'App\\Models\\Hotel',
            'flight' => 'App\\Models\\Flight',
            'tour' => 'App\\Models\\Villa',
            'car' => 'App\\Models\\Car',
            'cruise' => 'App\\Models\\Cruise',
            'bus' => 'App\\Models\\Bus',
            'villa' => 'App\\Models\\Villa',
            'deal' => 'App\\Models\\Deal',
        ];

        $modelClass = $modelMap[$type] ?? null;

        if (auth()->check()) {
            $existing = Wishlist::where('user_id', auth()->id())
                ->where('wishlistable_type', $modelClass)
                ->where('wishlistable_id', $itemId)
                ->first();

            if ($existing) {
                $existing->delete();
                $added = false;
                $message = 'Removed from wishlist';
            } else {
                Wishlist::create([
                    'user_id' => auth()->id(),
                    'wishlistable_type' => $modelClass,
                    'wishlistable_id' => $itemId,
                ]);
                $added = true;
                $message = 'Added to wishlist';
            }

            return response()->json([
                'success' => true,
                'added' => $added,
                'message' => $message,
                'wishlist_count' => $this->getWishlistCountValue()
            ]);
        } else {
            $sessionWishlist = Session::get('guest_wishlist', []);
            $key = $type . '_' . $itemId;

            if (isset($sessionWishlist[$key])) {
                unset($sessionWishlist[$key]);
                $added = false;
                $message = 'Removed from wishlist';
            } else {
                $sessionWishlist[$key] = [
                    'type' => $type,
                    'id' => $itemId,
                    'added_at' => now()->toISOString()
                ];
                $added = true;
                $message = 'Added to wishlist';
            }

            Session::put('guest_wishlist', $sessionWishlist);

            return response()->json([
                'success' => true,
                'added' => $added,
                'message' => $message,
                'wishlist_count' => count($sessionWishlist)
            ]);
        }
    }

    /**
     * Get wishlist count (for route - returns JSON)
     */
    public function getWishlistCount(Request $request)
    {
        $count = $this->getWishlistCountValue();
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'count' => $count
            ]);
        }
        
        return $count;
    }

    /**
     * Get wishlist count value (helper method)
     */
    protected function getWishlistCountValue()
    {
        if (auth()->check()) {
            return Wishlist::where('user_id', auth()->id())->count();
        }
        
        return count(Session::get('guest_wishlist', []));
    }

    /**
     * Check if item is in wishlist
     */
    public function checkWishlist(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'id' => 'required|integer'
        ]);

        $type = $request->input('type');
        $itemId = $request->input('id');

        $modelMap = [
            'hotel' => 'App\\Models\\Hotel',
            'flight' => 'App\\Models\\Flight',
            'tour' => 'App\\Models\\Villa',
            'car' => 'App\\Models\\Car',
            'cruise' => 'App\\Models\\Cruise',
            'bus' => 'App\\Models\\Bus',
            'villa' => 'App\\Models\\Villa',
            'deal' => 'App\\Models\\Deal',
        ];

        $modelClass = $modelMap[$type] ?? null;
        $inWishlist = false;

        if (auth()->check()) {
            $inWishlist = Wishlist::where('user_id', auth()->id())
                ->where('wishlistable_type', $modelClass)
                ->where('wishlistable_id', $itemId)
                ->exists();
        } else {
            $sessionWishlist = Session::get('guest_wishlist', []);
            $key = $type . '_' . $itemId;
            $inWishlist = isset($sessionWishlist[$key]);
        }

        return response()->json([
            'success' => true,
            'in_wishlist' => $inWishlist
        ]);
    }

    /**
     * Convert price to current currency
     */
    public function convertPrice(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'from' => 'nullable|string|max:3'
        ]);

        $amount = $request->input('amount');
        $fromCurrency = strtoupper($request->input('from', 'USD'));
        
        $currentCurrency = Session::get('currency', ['code' => 'USD', 'exchange_rate' => 1.00]);
        
        // Get the from currency exchange rate
        $fromRate = 1.00;
        if ($fromCurrency !== 'USD') {
            $from = Currency::where('code', $fromCurrency)->first();
            $fromRate = $from ? $from->exchange_rate : 1.00;
        }

        // Convert to USD first, then to target currency
        $usdAmount = $amount / $fromRate;
        $targetRate = $currentCurrency['exchange_rate'] ?? 1.00;
        $convertedAmount = $usdAmount * $targetRate;

        return response()->json([
            'success' => true,
            'original_amount' => $amount,
            'original_currency' => $fromCurrency,
            'converted_amount' => round($convertedAmount, 2),
            'target_currency' => $currentCurrency['code'],
            'symbol' => $currentCurrency['symbol'] ?? '$'
        ]);
    }
}

