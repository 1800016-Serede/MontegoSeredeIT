<?php
/**
 * Fix Currency Symbols Script
 * Updates all currencies with proper Unicode symbols
 * Run: php scripts/fix_currency_symbols.php
 */

require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Currency;
use Illuminate\Support\Facades\DB;

// Complete currency data with proper Unicode symbols
$currencies = [
    // Major Currencies
    ['code' => 'USD', 'symbol' => '$', 'name' => 'US Dollar', 'exchange_rate' => 1.00],
    ['code' => 'EUR', 'symbol' => '€', 'name' => 'Euro', 'exchange_rate' => 0.92],
    ['code' => 'GBP', 'symbol' => '£', 'name' => 'British Pound', 'exchange_rate' => 0.79],
    ['code' => 'JPY', 'symbol' => '¥', 'name' => 'Japanese Yen', 'exchange_rate' => 149.50],
    ['code' => 'CNY', 'symbol' => '¥', 'name' => 'Chinese Yuan', 'exchange_rate' => 7.24],
    ['code' => 'CHF', 'symbol' => 'CHF', 'name' => 'Swiss Franc', 'exchange_rate' => 0.88],
    ['code' => 'CAD', 'symbol' => 'C$', 'name' => 'Canadian Dollar', 'exchange_rate' => 1.36],
    ['code' => 'AUD', 'symbol' => 'A$', 'name' => 'Australian Dollar', 'exchange_rate' => 1.53],
    ['code' => 'NZD', 'symbol' => 'NZ$', 'name' => 'New Zealand Dollar', 'exchange_rate' => 1.65],
    ['code' => 'HKD', 'symbol' => 'HK$', 'name' => 'Hong Kong Dollar', 'exchange_rate' => 7.82],
    
    // Asian Currencies
    ['code' => 'INR', 'symbol' => '₹', 'name' => 'Indian Rupee', 'exchange_rate' => 83.12],
    ['code' => 'SGD', 'symbol' => 'S$', 'name' => 'Singapore Dollar', 'exchange_rate' => 1.34],
    ['code' => 'MYR', 'symbol' => 'RM', 'name' => 'Malaysian Ringgit', 'exchange_rate' => 4.47],
    ['code' => 'THB', 'symbol' => '฿', 'name' => 'Thai Baht', 'exchange_rate' => 35.50],
    ['code' => 'PHP', 'symbol' => '₱', 'name' => 'Philippine Peso', 'exchange_rate' => 56.20],
    ['code' => 'IDR', 'symbol' => 'Rp', 'name' => 'Indonesian Rupiah', 'exchange_rate' => 15850.00],
    ['code' => 'VND', 'symbol' => '₫', 'name' => 'Vietnamese Dong', 'exchange_rate' => 24500.00],
    ['code' => 'KRW', 'symbol' => '₩', 'name' => 'South Korean Won', 'exchange_rate' => 1320.00],
    ['code' => 'BDT', 'symbol' => '৳', 'name' => 'Bangladeshi Taka', 'exchange_rate' => 110.00],
    ['code' => 'PKR', 'symbol' => '₨', 'name' => 'Pakistani Rupee', 'exchange_rate' => 278.50],
    ['code' => 'LKR', 'symbol' => 'Rs', 'name' => 'Sri Lankan Rupee', 'exchange_rate' => 323.00],
    ['code' => 'NPR', 'symbol' => 'Rs', 'name' => 'Nepalese Rupee', 'exchange_rate' => 133.00],
    ['code' => 'MMK', 'symbol' => 'K', 'name' => 'Myanmar Kyat', 'exchange_rate' => 2100.00],
    
    // Middle East Currencies
    ['code' => 'AED', 'symbol' => 'د.إ', 'name' => 'UAE Dirham', 'exchange_rate' => 3.67],
    ['code' => 'SAR', 'symbol' => 'ر.س', 'name' => 'Saudi Riyal', 'exchange_rate' => 3.75],
    ['code' => 'QAR', 'symbol' => 'ر.ق', 'name' => 'Qatari Riyal', 'exchange_rate' => 3.64],
    ['code' => 'KWD', 'symbol' => 'د.ك', 'name' => 'Kuwaiti Dinar', 'exchange_rate' => 0.31],
    ['code' => 'BHD', 'symbol' => 'د.ب', 'name' => 'Bahraini Dinar', 'exchange_rate' => 0.38],
    ['code' => 'OMR', 'symbol' => 'ر.ع', 'name' => 'Omani Rial', 'exchange_rate' => 0.39],
    ['code' => 'JOD', 'symbol' => 'د.أ', 'name' => 'Jordanian Dinar', 'exchange_rate' => 0.71],
    ['code' => 'ILS', 'symbol' => '₪', 'name' => 'Israeli Shekel', 'exchange_rate' => 3.65],
    ['code' => 'TRY', 'symbol' => '₺', 'name' => 'Turkish Lira', 'exchange_rate' => 32.50],
    ['code' => 'IRR', 'symbol' => '﷼', 'name' => 'Iranian Rial', 'exchange_rate' => 42000.00],
    
    // African Currencies
    ['code' => 'ZAR', 'symbol' => 'R', 'name' => 'South African Rand', 'exchange_rate' => 18.50],
    ['code' => 'NGN', 'symbol' => '₦', 'name' => 'Nigerian Naira', 'exchange_rate' => 1550.00],
    ['code' => 'KES', 'symbol' => 'KSh', 'name' => 'Kenyan Shilling', 'exchange_rate' => 153.00],
    ['code' => 'EGP', 'symbol' => 'E£', 'name' => 'Egyptian Pound', 'exchange_rate' => 30.90],
    ['code' => 'ETB', 'symbol' => 'Br', 'name' => 'Ethiopian Birr', 'exchange_rate' => 56.50],
    ['code' => 'MAD', 'symbol' => 'د.م.', 'name' => 'Moroccan Dirham', 'exchange_rate' => 10.05],
    ['code' => 'TZS', 'symbol' => 'TSh', 'name' => 'Tanzanian Shilling', 'exchange_rate' => 2520.00],
    ['code' => 'UGX', 'symbol' => 'USh', 'name' => 'Ugandan Shilling', 'exchange_rate' => 3780.00],
    ['code' => 'GHS', 'symbol' => 'GH₵', 'name' => 'Ghanaian Cedi', 'exchange_rate' => 12.50],
    ['code' => 'RWF', 'symbol' => 'FRw', 'name' => 'Rwandan Franc', 'exchange_rate' => 1250.00],
    ['code' => 'XOF', 'symbol' => 'CFA', 'name' => 'West African CFA', 'exchange_rate' => 605.00],
    ['code' => 'XAF', 'symbol' => 'FCFA', 'name' => 'Central African CFA', 'exchange_rate' => 605.00],
    ['code' => 'DZD', 'symbol' => 'د.ج', 'name' => 'Algerian Dinar', 'exchange_rate' => 134.50],
    ['code' => 'TND', 'symbol' => 'د.ت', 'name' => 'Tunisian Dinar', 'exchange_rate' => 3.12],
    ['code' => 'BWP', 'symbol' => 'P', 'name' => 'Botswana Pula', 'exchange_rate' => 13.60],
    ['code' => 'MUR', 'symbol' => '₨', 'name' => 'Mauritian Rupee', 'exchange_rate' => 45.50],
    ['code' => 'ZMW', 'symbol' => 'ZK', 'name' => 'Zambian Kwacha', 'exchange_rate' => 25.80],
    ['code' => 'MWK', 'symbol' => 'MK', 'name' => 'Malawian Kwacha', 'exchange_rate' => 1680.00],
    
    // European Currencies
    ['code' => 'NOK', 'symbol' => 'kr', 'name' => 'Norwegian Krone', 'exchange_rate' => 10.55],
    ['code' => 'SEK', 'symbol' => 'kr', 'name' => 'Swedish Krona', 'exchange_rate' => 10.35],
    ['code' => 'DKK', 'symbol' => 'kr', 'name' => 'Danish Krone', 'exchange_rate' => 6.90],
    ['code' => 'PLN', 'symbol' => 'zł', 'name' => 'Polish Zloty', 'exchange_rate' => 4.02],
    ['code' => 'CZK', 'symbol' => 'Kč', 'name' => 'Czech Koruna', 'exchange_rate' => 23.20],
    ['code' => 'HUF', 'symbol' => 'Ft', 'name' => 'Hungarian Forint', 'exchange_rate' => 358.00],
    ['code' => 'RON', 'symbol' => 'lei', 'name' => 'Romanian Leu', 'exchange_rate' => 4.60],
    ['code' => 'BGN', 'symbol' => 'лв', 'name' => 'Bulgarian Lev', 'exchange_rate' => 1.81],
    ['code' => 'HRK', 'symbol' => 'kn', 'name' => 'Croatian Kuna', 'exchange_rate' => 7.05],
    ['code' => 'RUB', 'symbol' => '₽', 'name' => 'Russian Ruble', 'exchange_rate' => 92.50],
    ['code' => 'UAH', 'symbol' => '₴', 'name' => 'Ukrainian Hryvnia', 'exchange_rate' => 37.50],
    ['code' => 'ISK', 'symbol' => 'kr', 'name' => 'Icelandic Krona', 'exchange_rate' => 138.00],
    
    // Americas Currencies
    ['code' => 'MXN', 'symbol' => 'MX$', 'name' => 'Mexican Peso', 'exchange_rate' => 17.15],
    ['code' => 'BRL', 'symbol' => 'R$', 'name' => 'Brazilian Real', 'exchange_rate' => 4.97],
    ['code' => 'ARS', 'symbol' => 'AR$', 'name' => 'Argentine Peso', 'exchange_rate' => 850.00],
    ['code' => 'CLP', 'symbol' => 'CL$', 'name' => 'Chilean Peso', 'exchange_rate' => 880.00],
    ['code' => 'COP', 'symbol' => 'CO$', 'name' => 'Colombian Peso', 'exchange_rate' => 3950.00],
    ['code' => 'PEN', 'symbol' => 'S/', 'name' => 'Peruvian Sol', 'exchange_rate' => 3.72],
    ['code' => 'UYU', 'symbol' => '$U', 'name' => 'Uruguayan Peso', 'exchange_rate' => 39.50],
    ['code' => 'VES', 'symbol' => 'Bs', 'name' => 'Venezuelan Bolivar', 'exchange_rate' => 36.20],
    ['code' => 'DOP', 'symbol' => 'RD$', 'name' => 'Dominican Peso', 'exchange_rate' => 57.00],
    ['code' => 'JMD', 'symbol' => 'J$', 'name' => 'Jamaican Dollar', 'exchange_rate' => 155.00],
    ['code' => 'TTD', 'symbol' => 'TT$', 'name' => 'Trinidad Dollar', 'exchange_rate' => 6.78],
    ['code' => 'BBD', 'symbol' => 'Bds$', 'name' => 'Barbadian Dollar', 'exchange_rate' => 2.00],
    ['code' => 'BSD', 'symbol' => 'B$', 'name' => 'Bahamian Dollar', 'exchange_rate' => 1.00],
    
    // Pacific Currencies
    ['code' => 'FJD', 'symbol' => 'FJ$', 'name' => 'Fijian Dollar', 'exchange_rate' => 2.25],
    ['code' => 'PGK', 'symbol' => 'K', 'name' => 'Papua New Guinean Kina', 'exchange_rate' => 3.75],
    ['code' => 'WST', 'symbol' => 'WS$', 'name' => 'Samoan Tala', 'exchange_rate' => 2.75],
    ['code' => 'TOP', 'symbol' => 'T$', 'name' => 'Tongan Paʻanga', 'exchange_rate' => 2.38],
    ['code' => 'VUV', 'symbol' => 'VT', 'name' => 'Vanuatu Vatu', 'exchange_rate' => 120.00],
];

echo "Fixing currency symbols and adding missing currencies...\n\n";

$updated = 0;
$added = 0;

DB::beginTransaction();

try {
    foreach ($currencies as $currencyData) {
        $existing = Currency::where('code', $currencyData['code'])->first();
        
        if ($existing) {
            // Update existing currency
            $existing->update([
                'symbol' => $currencyData['symbol'],
                'name' => $currencyData['name'],
                'exchange_rate' => $currencyData['exchange_rate'],
                'is_active' => true,
            ]);
            echo "✓ Updated: {$currencyData['code']} - {$currencyData['symbol']} - {$currencyData['name']}\n";
            $updated++;
        } else {
            // Add new currency
            Currency::create([
                'code' => $currencyData['code'],
                'symbol' => $currencyData['symbol'],
                'name' => $currencyData['name'],
                'exchange_rate' => $currencyData['exchange_rate'],
                'is_active' => true,
            ]);
            echo "+ Added: {$currencyData['code']} - {$currencyData['symbol']} - {$currencyData['name']}\n";
            $added++;
        }
    }
    
    DB::commit();
    
    echo "\n========================================\n";
    echo "SUMMARY\n";
    echo "========================================\n";
    echo "Updated: {$updated} currencies\n";
    echo "Added: {$added} new currencies\n";
    echo "Total: " . ($updated + $added) . " currencies\n";
    echo "\nDone!\n";
    
} catch (Exception $e) {
    DB::rollBack();
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
