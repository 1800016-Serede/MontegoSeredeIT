<?php

namespace App\Services;

use App\Models\PaymentGateway;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use ZipArchive;

class PaymentGatewayService
{
    /**
     * Default gateway configurations
     */
    protected array $defaultGateways = [
        'stripe' => [
            'display_name' => 'Credit/Debit Card',
            'description' => 'Pay securely with Visa, Mastercard, or American Express',
            'icon' => 'isax isax-card',
            'supports_cards' => true,
            'supports_mobile' => false,
            'supports_bank' => false,
            'sort_order' => 1,
            'fields' => [
                'publishable_key' => ['label' => 'Publishable Key', 'type' => 'text', 'required' => true],
                'secret' => ['label' => 'Secret Key', 'type' => 'password', 'required' => true],
                'webhook_secret' => ['label' => 'Webhook Secret', 'type' => 'password', 'required' => false],
            ],
            'env_mapping' => [
                'publishable_key' => 'STRIPE_KEY',
                'secret' => 'STRIPE_SECRET',
                'webhook_secret' => 'STRIPE_WEBHOOK_SECRET',
            ],
        ],
        'mpesa' => [
            'display_name' => 'M-Pesa',
            'description' => 'Pay with M-Pesa mobile money',
            'icon' => 'isax isax-mobile',
            'supports_cards' => false,
            'supports_mobile' => true,
            'supports_bank' => false,
            'sort_order' => 2,
            'countries' => ['KE', 'TZ', 'UG'],
            'currencies' => ['KES', 'TZS', 'UGX'],
            'fields' => [
                'consumer_key' => ['label' => 'Consumer Key', 'type' => 'text', 'required' => true],
                'consumer_secret' => ['label' => 'Consumer Secret', 'type' => 'password', 'required' => true],
                'shortcode' => ['label' => 'Business Shortcode', 'type' => 'text', 'required' => true],
                'passkey' => ['label' => 'Passkey', 'type' => 'password', 'required' => true],
                'environment' => ['label' => 'Environment', 'type' => 'select', 'options' => ['sandbox', 'production'], 'required' => true],
            ],
            'env_mapping' => [
                'consumer_key' => 'MPESA_CONSUMER_KEY',
                'consumer_secret' => 'MPESA_CONSUMER_SECRET',
                'shortcode' => 'MPESA_SHORTCODE',
                'passkey' => 'MPESA_PASSKEY',
                'environment' => 'MPESA_ENVIRONMENT',
            ],
        ],
        'paypal' => [
            'display_name' => 'PayPal',
            'description' => 'Pay securely with your PayPal account',
            'icon' => 'fab fa-paypal',
            'supports_cards' => true,
            'supports_mobile' => false,
            'supports_bank' => false,
            'sort_order' => 3,
            'fields' => [
                'client_id' => ['label' => 'Client ID', 'type' => 'text', 'required' => true],
                'secret' => ['label' => 'Client Secret', 'type' => 'password', 'required' => true],
                'environment' => ['label' => 'Environment', 'type' => 'select', 'options' => ['sandbox', 'live'], 'required' => true],
            ],
            'env_mapping' => [
                'client_id' => 'PAYPAL_CLIENT_ID',
                'secret' => 'PAYPAL_SECRET',
                'environment' => 'PAYPAL_ENVIRONMENT',
            ],
        ],
        'flutterwave' => [
            'display_name' => 'Flutterwave',
            'description' => 'Pay with Card, Mobile Money, or Bank Transfer across Africa',
            'icon' => 'isax isax-global',
            'supports_cards' => true,
            'supports_mobile' => true,
            'supports_bank' => true,
            'sort_order' => 4,
            'countries' => ['NG', 'KE', 'GH', 'ZA', 'TZ', 'UG', 'RW'],
            'currencies' => ['NGN', 'KES', 'GHS', 'ZAR', 'TZS', 'UGX', 'RWF', 'USD'],
            'fields' => [
                'public_key' => ['label' => 'Public Key', 'type' => 'text', 'required' => true],
                'secret_key' => ['label' => 'Secret Key', 'type' => 'password', 'required' => true],
                'encryption_key' => ['label' => 'Encryption Key', 'type' => 'password', 'required' => true],
                'environment' => ['label' => 'Environment', 'type' => 'select', 'options' => ['sandbox', 'production'], 'required' => true],
            ],
            'env_mapping' => [
                'public_key' => 'FLUTTERWAVE_PUBLIC_KEY',
                'secret_key' => 'FLUTTERWAVE_SECRET_KEY',
                'encryption_key' => 'FLUTTERWAVE_ENCRYPTION_KEY',
                'environment' => 'FLUTTERWAVE_ENVIRONMENT',
            ],
        ],
        'pesapal' => [
            'display_name' => 'Pesapal',
            'description' => 'Pesapal payments (Kenya, Uganda, Tanzania) — iframe or redirect integration',
            'icon' => 'isax isax-payment',
            'supports_cards' => true,
            'supports_mobile' => true,
            'supports_bank' => false,
            'sort_order' => 5,
            'countries' => ['KE', 'UG', 'TZ'],
            'currencies' => ['KES', 'UGX', 'TZS', 'USD'],
            'fields' => [
                'consumer_key' => ['label' => 'Consumer Key', 'type' => 'text', 'required' => true],
                'consumer_secret' => ['label' => 'Consumer Secret', 'type' => 'password', 'required' => true],
                'environment' => ['label' => 'Environment', 'type' => 'select', 'options' => ['sandbox', 'production'], 'required' => true],
                'use_iframe' => ['label' => 'Use iframe (true/false)', 'type' => 'select', 'options' => ['true', 'false'], 'required' => false],
            ],
            'env_mapping' => [
                'consumer_key' => 'PESAPAL_CONSUMER_KEY',
                'consumer_secret' => 'PESAPAL_CONSUMER_SECRET',
                'environment' => 'PESAPAL_ENVIRONMENT',
            ],
        ],
        'jenga' => [
            'display_name' => 'Equity Bank (Jenga)',
            'description'  => 'Pay via Equity Bank — M-Pesa STK push, Equitel, or card. Kenya, Uganda, Tanzania, Rwanda, DRC, South Sudan.',
            'icon'         => 'isax isax-bank',
            'supports_cards'  => true,
            'supports_mobile' => true,
            'supports_bank'   => true,
            'sort_order'   => 5,
            'countries'    => ['KE', 'UG', 'TZ', 'RW', 'CD', 'SS'],
            'currencies'   => ['KES', 'UGX', 'TZS', 'RWF', 'USD'],
            'fields' => [
                'api_key'        => ['label' => 'API Key',                    'type' => 'text',     'required' => true],
                'consumer_secret'=> ['label' => 'Consumer Secret',            'type' => 'password', 'required' => true],
                'merchant_code'  => ['label' => 'Merchant Code',              'type' => 'text',     'required' => true],
                'account_number' => ['label' => 'Equity Account Number (to credit)', 'type' => 'text', 'required' => true],
                'bank_code'      => ['label' => 'Bank Code',                  'type' => 'text',     'required' => true],
                'merchant_name'  => ['label' => 'Merchant Name',              'type' => 'text',     'required' => true],
                'private_key'    => ['label' => 'Private Key (PEM content)',  'type' => 'password', 'required' => true],
                'environment'    => ['label' => 'Environment',                'type' => 'select',   'options' => ['sandbox', 'production'], 'required' => true],
                'currency'       => ['label' => 'Default Currency',           'type' => 'select',   'options' => ['KES', 'UGX', 'TZS', 'RWF', 'USD'], 'required' => false],
                'country_code'   => ['label' => 'Country Code',               'type' => 'text',     'required' => false],
            ],
            'env_mapping' => [
                'api_key'        => 'JENGA_API_KEY',
                'consumer_secret'=> 'JENGA_CONSUMER_SECRET',
                'merchant_code'  => 'JENGA_MERCHANT_CODE',
                'account_number' => 'JENGA_ACCOUNT_NUMBER',
                'bank_code'      => 'JENGA_BANK_CODE',
                'merchant_name'  => 'JENGA_MERCHANT_NAME',
                'private_key'    => 'JENGA_PRIVATE_KEY',
                'environment'    => 'JENGA_ENVIRONMENT',
                'currency'       => 'JENGA_CURRENCY',
                'country_code'   => 'JENGA_COUNTRY_CODE',
            ],
        ],
        'bank_transfer' => [
            'display_name' => 'Bank Transfer',
            'description' => 'Pay via direct bank transfer',
            'icon' => 'isax isax-bank',
            'supports_cards' => false,
            'supports_mobile' => false,
            'supports_bank' => true,
            'sort_order' => 5,
            'fields' => [
                'bank_name' => ['label' => 'Bank Name', 'type' => 'text', 'required' => true],
                'account_name' => ['label' => 'Account Name', 'type' => 'text', 'required' => true],
                'account_number' => ['label' => 'Account Number', 'type' => 'text', 'required' => true],
                'swift_code' => ['label' => 'SWIFT/BIC Code', 'type' => 'text', 'required' => false],
                'branch_code' => ['label' => 'Branch Code', 'type' => 'text', 'required' => false],
            ],
            'env_mapping' => [],
        ],
    ];

    /**
     * Get all enabled gateways for frontend display
     */
    public function getEnabledGateways(): \Illuminate\Support\Collection
    {
        return Cache::remember('enabled_payment_gateways', 300, function () {
            return PaymentGateway::where(function ($q) {
                $q->where('enabled', true)->orWhere('is_active', true);
            })->orderBy('sort_order')->get();
        });
    }

    /**
     * Get all gateways for admin panel
     */
    public function getAllGateways(): \Illuminate\Support\Collection
    {
        return PaymentGateway::orderBy('sort_order')->get();
    }

    /**
     * Get gateway by name
     */
    public function getGateway(string $name): ?PaymentGateway
    {
        return PaymentGateway::where('name', $name)->first();
    }

    /**
     * Get gateway configuration (from DB or defaults)
     */
    public function getGatewayConfig(string $name): array
    {
        $gateway = $this->getGateway($name);
        $defaults = $this->defaultGateways[$name] ?? [];
        
        if (!$gateway) {
            return $defaults;
        }

        $config = $gateway->settings ?? $gateway->config ?? [];
        return array_merge($defaults, ['settings' => $config]);
    }

    /**
     * Check if gateway is enabled
     */
    public function isEnabled(string $name): bool
    {
        $gateway = $this->getGateway($name);
        if (!$gateway) {
            return false;
        }
        return $gateway->enabled || $gateway->is_active;
    }

    /**
     * Get setting value from gateway config
     */
    public function getSetting(string $gatewayName, string $key, $default = null)
    {
        $gateway = $this->getGateway($gatewayName);
        if (!$gateway) {
            return $default;
        }

        $settings = $gateway->settings ?? $gateway->config ?? [];
        return $settings[$key] ?? $default;
    }

    /**
     * Initialize default gateways in database
     */
    public function initializeDefaults(): void
    {
        foreach ($this->defaultGateways as $name => $config) {
            $existing = PaymentGateway::where('name', $name)->first();
            
            if (!$existing) {
                PaymentGateway::create([
                    'name' => $name,
                    'provider' => ucfirst($name), // Required field
                    'display_name' => $config['display_name'],
                    'description' => $config['description'],
                    'icon' => $config['icon'],
                    'enabled' => false,
                    'is_active' => false,
                    'supports_cards' => $config['supports_cards'],
                    'supports_mobile' => $config['supports_mobile'],
                    'supports_bank' => $config['supports_bank'],
                    'countries' => $config['countries'] ?? null,
                    'currencies' => $config['currencies'] ?? null,
                    'sort_order' => $config['sort_order'],
                    'is_module' => false,
                    'settings' => [],
                    'config' => [],
                ]);
            }
        }
        
        Cache::forget('enabled_payment_gateways');
    }

    /**
     * Update gateway settings
     */
    public function updateGateway(string $name, array $data): PaymentGateway
    {
        $gateway = PaymentGateway::firstOrNew(['name' => $name]);
        $defaults = $this->defaultGateways[$name] ?? [];
        
        // Set basic info
        $gateway->name = $name;
        $gateway->provider = ucfirst($name); // Required field
        $gateway->display_name = $data['display_name'] ?? $defaults['display_name'] ?? ucfirst($name);
        $gateway->description = $data['description'] ?? $defaults['description'] ?? '';
        $gateway->icon = $data['icon'] ?? $defaults['icon'] ?? 'isax isax-card';
        
        // Set enabled status
        $enabled = isset($data['enabled']) && $data['enabled'];
        $gateway->enabled = $enabled;
        $gateway->is_active = $enabled;
        
        // Set support flags
        $gateway->supports_cards = $data['supports_cards'] ?? $defaults['supports_cards'] ?? false;
        $gateway->supports_mobile = $data['supports_mobile'] ?? $defaults['supports_mobile'] ?? false;
        $gateway->supports_bank = $data['supports_bank'] ?? $defaults['supports_bank'] ?? false;
        
        // Build settings from field values
        $settings = [];
        $fields = $defaults['fields'] ?? [];
        foreach ($fields as $fieldKey => $fieldConfig) {
            if (isset($data[$fieldKey])) {
                $settings[$fieldKey] = $data[$fieldKey];
            }
        }
        
        $gateway->settings = $settings;
        $gateway->config = $settings;
        $gateway->sort_order = $data['sort_order'] ?? $defaults['sort_order'] ?? 99;
        
        $gateway->save();
        
        // Sync to .env if enabled
        if ($enabled && !empty($defaults['env_mapping'])) {
            $this->syncToEnv($settings, $defaults['env_mapping']);
        }
        
        Cache::forget('enabled_payment_gateways');
        
        return $gateway;
    }

    /**
     * Sync settings to .env file
     */
    protected function syncToEnv(array $settings, array $mapping): void
    {
        $envPath = base_path('.env');
        if (!file_exists($envPath)) {
            return;
        }

        try {
            $contents = file_get_contents($envPath);
            
            foreach ($mapping as $settingKey => $envKey) {
                $value = $settings[$settingKey] ?? '';
                if (empty($value)) continue;
                
                $escaped = preg_quote($envKey, '/');
                $line = $envKey . '="' . str_replace('"', '\\"', $value) . '"';
                
                if (preg_match('/^' . $escaped . '=.*$/m', $contents)) {
                    $contents = preg_replace('/^' . $escaped . '=.*$/m', $line, $contents);
                } else {
                    $contents .= PHP_EOL . $line;
                }
            }
            
            file_put_contents($envPath, $contents);
        } catch (\Exception $e) {
            Log::error('Failed to sync payment gateway to .env: ' . $e->getMessage());
        }
    }

    /**
     * Get default gateway configuration (for admin UI)
     */
    public function getDefaultConfig(string $name): array
    {
        return $this->defaultGateways[$name] ?? [];
    }

    /**
     * Get all default gateways
     */
    public function getDefaultGateways(): array
    {
        return $this->defaultGateways;
    }

    /**
     * Install a payment module from ZIP file
     */
    public function installModule(string $zipPath): array
    {
        $zip = new ZipArchive();
        
        if ($zip->open($zipPath) !== true) {
            return ['success' => false, 'message' => 'Failed to open ZIP file'];
        }

        // Read module manifest
        $manifest = $zip->getFromName('manifest.json');
        if (!$manifest) {
            $zip->close();
            return ['success' => false, 'message' => 'Module manifest not found'];
        }

        $config = json_decode($manifest, true);
        if (!$config || empty($config['name'])) {
            $zip->close();
            return ['success' => false, 'message' => 'Invalid module manifest'];
        }

        $moduleName = $config['name'];
        $moduleDir = storage_path('app/payment_modules/' . $moduleName);

        // Create module directory
        if (!File::exists($moduleDir)) {
            File::makeDirectory($moduleDir, 0755, true);
        }

        // Extract module files
        $zip->extractTo($moduleDir);
        $zip->close();

        // Register module in database
        $gateway = PaymentGateway::updateOrCreate(
            ['name' => $moduleName],
            [
                'display_name' => $config['display_name'] ?? ucfirst($moduleName),
                'description' => $config['description'] ?? '',
                'icon' => $config['icon'] ?? 'isax isax-card',
                'enabled' => false,
                'is_active' => false,
                'is_module' => true,
                'module_path' => $moduleDir,
                'module_class' => $config['class'] ?? null,
                'supports_cards' => $config['supports_cards'] ?? false,
                'supports_mobile' => $config['supports_mobile'] ?? false,
                'supports_bank' => $config['supports_bank'] ?? false,
                'countries' => $config['countries'] ?? null,
                'currencies' => $config['currencies'] ?? null,
                'version' => $config['version'] ?? '1.0.0',
                'settings' => [],
                'config' => [],
            ]
        );

        Cache::forget('enabled_payment_gateways');

        return [
            'success' => true,
            'message' => 'Module installed successfully',
            'gateway' => $gateway,
        ];
    }

    /**
     * Uninstall a payment module
     */
    public function uninstallModule(string $name): array
    {
        $gateway = PaymentGateway::where('name', $name)->where('is_module', true)->first();
        
        if (!$gateway) {
            return ['success' => false, 'message' => 'Module not found'];
        }

        // Remove module files
        if ($gateway->module_path && File::exists($gateway->module_path)) {
            File::deleteDirectory($gateway->module_path);
        }

        // Remove from database
        $gateway->delete();
        
        Cache::forget('enabled_payment_gateways');

        return ['success' => true, 'message' => 'Module uninstalled successfully'];
    }

    /**
     * Get module-specific fields (from manifest)
     */
    public function getModuleFields(string $name): array
    {
        $gateway = $this->getGateway($name);
        
        if (!$gateway || !$gateway->is_module || !$gateway->module_path) {
            return $this->defaultGateways[$name]['fields'] ?? [];
        }

        $manifestPath = $gateway->module_path . '/manifest.json';
        if (!File::exists($manifestPath)) {
            return [];
        }

        $manifest = json_decode(File::get($manifestPath), true);
        return $manifest['fields'] ?? [];
    }
}
