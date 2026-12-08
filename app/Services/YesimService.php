<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

/**
 * Yesim Partner API Service
 * 
 * This service handles integration with the Yesim Partner API for eSIM products.
 * 
 * API Documentation: https://yesim.notion.site/Yesim-Partner-API-documentation-public-5cb8afe394634fe58f1eba2f00ea19bd
 * 
 * Required environment variables:
 * - YESIM_API_KEY: Your Yesim Partner API key
 * - YESIM_PARTNER_ID: Your Yesim Partner ID
 * - YESIM_API_BASE_URL: API base URL (default: https://api.yesim.app)
 */
class YesimService
{
    protected string $apiKey;
    protected string $partnerId;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = (string) config('services.yesim.api_key', env('YESIM_API_KEY', ''));
        $this->partnerId = (string) config('services.yesim.partner_id', env('YESIM_PARTNER_ID', ''));
        $this->baseUrl = (string) config('services.yesim.base_url', env('YESIM_API_BASE_URL', 'https://api.yesim.app'));
    }

    /**
     * Check if the service is configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->apiKey) && !empty($this->partnerId);
    }

    /**
     * Get available countries/regions for eSIM
     * 
     * @return array
     */
    public function getCountries(): array
    {
        $cacheKey = 'yesim_countries';
        
        return Cache::remember($cacheKey, 3600, function () {
            try {
                $response = $this->makeRequest('GET', '/v1/countries');
                
                if ($response['success']) {
                    return $response['data'] ?? [];
                }
                
                return [];
            } catch (\Exception $e) {
                Log::error('Yesim API Error (getCountries): ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Get available eSIM packages/plans
     * 
     * @param string|null $countryCode ISO country code (optional)
     * @return array
     */
    public function getPackages(?string $countryCode = null): array
    {
        $cacheKey = 'yesim_packages_' . ($countryCode ?? 'all');
        
        return Cache::remember($cacheKey, 1800, function () use ($countryCode) {
            try {
                $endpoint = '/v1/packages';
                $params = [];
                
                if ($countryCode) {
                    $params['country'] = $countryCode;
                }
                
                $response = $this->makeRequest('GET', $endpoint, $params);
                
                if ($response['success']) {
                    return $response['data'] ?? [];
                }
                
                return [];
            } catch (\Exception $e) {
                Log::error('Yesim API Error (getPackages): ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Get package details by ID
     * 
     * @param string $packageId
     * @return array|null
     */
    public function getPackageDetails(string $packageId): ?array
    {
        try {
            $response = $this->makeRequest('GET', "/v1/packages/{$packageId}");
            
            if ($response['success']) {
                return $response['data'] ?? null;
            }
            
            return null;
        } catch (\Exception $e) {
            Log::error('Yesim API Error (getPackageDetails): ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Purchase an eSIM package
     * 
     * @param string $packageId The package ID to purchase
     * @param array $customerInfo Customer information
     * @return array
     */
    public function purchaseEsim(string $packageId, array $customerInfo): array
    {
        try {
            $payload = [
                'package_id' => $packageId,
                'customer_email' => $customerInfo['email'] ?? '',
                'customer_name' => $customerInfo['name'] ?? '',
                'reference_id' => $customerInfo['reference_id'] ?? uniqid('esim_'),
            ];
            
            $response = $this->makeRequest('POST', '/v1/orders', $payload);
            
            return [
                'success' => $response['success'] ?? false,
                'order_id' => $response['data']['order_id'] ?? null,
                'qr_code' => $response['data']['qr_code'] ?? null,
                'activation_code' => $response['data']['activation_code'] ?? null,
                'message' => $response['message'] ?? 'Purchase completed',
                'data' => $response['data'] ?? [],
            ];
        } catch (\Exception $e) {
            Log::error('Yesim API Error (purchaseEsim): ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to purchase eSIM: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get order status
     * 
     * @param string $orderId
     * @return array|null
     */
    public function getOrderStatus(string $orderId): ?array
    {
        try {
            $response = $this->makeRequest('GET', "/v1/orders/{$orderId}");
            
            if ($response['success']) {
                return $response['data'] ?? null;
            }
            
            return null;
        } catch (\Exception $e) {
            Log::error('Yesim API Error (getOrderStatus): ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get eSIM usage/balance for an order
     * 
     * @param string $orderId
     * @return array|null
     */
    public function getEsimUsage(string $orderId): ?array
    {
        try {
            $response = $this->makeRequest('GET', "/v1/orders/{$orderId}/usage");
            
            if ($response['success']) {
                return $response['data'] ?? null;
            }
            
            return null;
        } catch (\Exception $e) {
            Log::error('Yesim API Error (getEsimUsage): ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Top-up an existing eSIM
     * 
     * @param string $orderId Original order ID
     * @param string $packageId Top-up package ID
     * @return array
     */
    public function topUpEsim(string $orderId, string $packageId): array
    {
        try {
            $payload = [
                'order_id' => $orderId,
                'package_id' => $packageId,
            ];
            
            $response = $this->makeRequest('POST', '/v1/topup', $payload);
            
            return [
                'success' => $response['success'] ?? false,
                'message' => $response['message'] ?? 'Top-up completed',
                'data' => $response['data'] ?? [],
            ];
        } catch (\Exception $e) {
            Log::error('Yesim API Error (topUpEsim): ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to top-up eSIM: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get regional packages (Europe, Asia, etc.)
     * 
     * @param string $region Region code (europe, asia, africa, americas, global)
     * @return array
     */
    public function getRegionalPackages(string $region): array
    {
        $cacheKey = 'yesim_regional_' . $region;
        
        return Cache::remember($cacheKey, 1800, function () use ($region) {
            try {
                $response = $this->makeRequest('GET', '/v1/packages/regional', ['region' => $region]);
                
                if ($response['success']) {
                    return $response['data'] ?? [];
                }
                
                return [];
            } catch (\Exception $e) {
                Log::error('Yesim API Error (getRegionalPackages): ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Make API request to Yesim
     * 
     * @param string $method HTTP method (GET, POST, etc.)
     * @param string $endpoint API endpoint
     * @param array $data Request data/params
     * @return array
     */
    protected function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Yesim API is not configured',
            ];
        }

        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($endpoint, '/');
        
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'X-Partner-ID' => $this->partnerId,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        try {
            $http = Http::withHeaders($headers)->timeout(30);
            
            if ($method === 'GET') {
                $response = $http->get($url, $data);
            } else {
                $response = $http->$method($url, $data);
            }
            
            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }
            
            Log::warning('Yesim API Response Error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            
            return [
                'success' => false,
                'message' => 'API request failed with status: ' . $response->status(),
                'data' => $response->json(),
            ];
        } catch (\Exception $e) {
            Log::error('Yesim API Request Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Format package data for display
     * 
     * @param array $package Raw package data from API
     * @return array Formatted package data
     */
    public function formatPackageForDisplay(array $package): array
    {
        return [
            'id' => $package['id'] ?? '',
            'name' => $package['name'] ?? '',
            'description' => $package['description'] ?? '',
            'data_amount' => $this->formatDataAmount($package['data_mb'] ?? 0),
            'validity_days' => $package['validity_days'] ?? 0,
            'price' => $package['price'] ?? 0,
            'currency' => $package['currency'] ?? 'USD',
            'countries' => $package['countries'] ?? [],
            'country_count' => count($package['countries'] ?? []),
            'is_unlimited' => $package['is_unlimited'] ?? false,
            'network_type' => $package['network_type'] ?? '4G/LTE',
        ];
    }

    /**
     * Format data amount for display (e.g., 1024 MB -> "1 GB")
     * 
     * @param int $mb Data amount in megabytes
     * @return string Formatted data amount
     */
    protected function formatDataAmount(int $mb): string
    {
        if ($mb >= 1024) {
            return round($mb / 1024, 1) . ' GB';
        }
        return $mb . ' MB';
    }

    /**
     * Clear cached data
     */
    public function clearCache(): void
    {
        Cache::forget('yesim_countries');
        // Clear all package caches
        Cache::flush(); // Be careful with this in production
    }
}
