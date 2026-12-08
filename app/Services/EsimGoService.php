<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Exception;

class EsimGoService
{
    protected string $apiKey;
    protected string $baseUrl;
    protected int $timeout = 120; // Increased timeout for large catalogue requests

    public function __construct()
    {
        $this->apiKey = (string) config('services.esim_go.api_key', '');
        $this->baseUrl = (string) config('services.esim_go.base_url', 'https://api.esim-go.com/v2.4');
    }

    /**
     * Make an authenticated request to the eSIM Go API
     */
    protected function request(string $method, string $endpoint, array $data = [], array $headers = [])
    {
        $defaultHeaders = [
            'X-API-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        $headers = array_merge($defaultHeaders, $headers);

        try {
            // Log request for debugging
            Log::info('eSIM Go API request', [
                'method' => $method,
                'endpoint' => $endpoint,
                'data' => $data,
            ]);

            $response = Http::withHeaders($headers)
                ->timeout($this->timeout)
                ->{$method}($this->baseUrl . $endpoint, $data);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('eSIM Go API error', [
                'endpoint' => $endpoint,
                'status' => $response->status(),
                'body' => $response->body(),
                'sent_data' => $data,
            ]);

            throw new Exception('eSIM Go API error: ' . $response->body());
        } catch (Exception $e) {
            Log::error('eSIM Go API exception', [
                'endpoint' => $endpoint,
                'message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Get the catalogue of available bundles
     * Cached for 1 hour to reduce API calls
     * Fetches all pages of results
     */
    public function getCatalogue(array $filters = []): array
    {
        $cacheKey = 'esim_go_catalogue_' . md5(json_encode($filters));

        return Cache::remember($cacheKey, 3600, function () use ($filters) {
            $allBundles = [];
            $page = 1;
            $pageSize = 50;
            
            do {
                $queryParams = array_merge($filters, [
                    'page' => $page,
                    'pageSize' => $pageSize,
                ]);
                $queryString = '?' . http_build_query($queryParams);
                $response = $this->request('get', '/catalogue' . $queryString);
                
                // API returns { bundles: [...], pageCount, rows, pageSize }
                if (isset($response['bundles']) && is_array($response['bundles'])) {
                    $allBundles = array_merge($allBundles, $response['bundles']);
                    $totalPages = $response['pageCount'] ?? 1;
                } else {
                    // Fallback if structure is different
                    return $response;
                }
                
                $page++;
            } while ($page <= $totalPages);
            
            return $allBundles;
        });
    }

    /**
     * Get bundles for a specific country
     */
    public function getBundlesByCountry(string $countryCode): array
    {
        $cacheKey = 'esim_go_bundles_' . strtoupper($countryCode);

        return Cache::remember($cacheKey, 3600, function () use ($countryCode) {
            $catalogue = $this->getCatalogue();
            $upperCode = strtoupper($countryCode);
            
            return array_values(array_filter($catalogue, function ($bundle) use ($upperCode) {
                // Check if bundle covers this country
                if (isset($bundle['countries']) && is_array($bundle['countries'])) {
                    foreach ($bundle['countries'] as $country) {
                        // Countries can be objects with 'iso' key or strings
                        $iso = is_array($country) ? ($country['iso'] ?? null) : $country;
                        if ($iso && strtoupper($iso) === $upperCode) {
                            return true;
                        }
                    }
                    return false;
                }
                // Check bundle name for country code
                return stripos($bundle['name'] ?? '', $upperCode) !== false;
            }));
        });
    }

    /**
     * Get organisation/account details
     */
    public function getOrganisation(): array
    {
        return $this->request('get', '/organisation');
    }

    /**
     * Get account balance
     */
    public function getBalance(): array
    {
        $org = $this->getOrganisation();
        return [
            'balance' => $org['organisations'][0]['balance'] ?? 0,
            'currency' => $org['organisations'][0]['currency'] ?? 'USD',
        ];
    }

    /**
     * Validate an order (test without purchasing)
     */
    public function validateOrder(string $bundleName, int $quantity = 1): array
    {
        return $this->request('post', '/orders', [
            'type' => 'validate',
            'items' => [
                [
                    'item' => $bundleName,
                    'quantity' => $quantity,
                ]
            ],
        ]);
    }

    /**
     * Create an order for eSIM bundles
     * 
     * @param string $bundleName The bundle name (e.g., 'esim_1GB_7D_NL_V2')
     * @param int $quantity Number of eSIMs to order
     * @param bool $assign Whether to assign bundle to new eSIM immediately
     * @param string|null $iccid Existing ICCID to apply bundle to (null for new eSIM)
     */
    public function createOrder(string $bundleName, int $quantity = 1, bool $assign = true, ?string $iccid = null): array
    {
        $orderData = [
            'type' => 'transaction',
            'items' => [
                [
                    'item' => $bundleName,
                    'quantity' => $quantity,
                ]
            ],
        ];

        if ($assign) {
            $orderData['assign'] = $assign;
        }

        if ($iccid) {
            $orderData['iccids'] = [$iccid];
        }

        $response = $this->request('post', '/orders', $orderData);

        Log::info('eSIM Go order created', [
            'bundle' => $bundleName,
            'quantity' => $quantity,
            'orderReference' => $response['orderReference'] ?? null,
        ]);

        return $response;
    }

    /**
     * Get order details by reference
     */
    public function getOrder(string $orderReference): array
    {
        return $this->request('get', '/orders/' . $orderReference);
    }

    /**
     * Get eSIM assignments (including QR codes) for an order
     */
    public function getEsimAssignments(string $orderReference): array
    {
        return $this->request('get', '/esims/assignments', [
            'orderReference' => $orderReference,
        ]);
    }

    /**
     * Download QR codes as ZIP for an order
     */
    public function downloadQrCodesZip(string $orderReference): string
    {
        $headers = [
            'X-API-Key' => $this->apiKey,
            'Accept' => 'application/zip',
        ];

        $response = Http::withHeaders($headers)
            ->timeout($this->timeout)
            ->get($this->baseUrl . '/esims/assignments', [
                'orderReference' => $orderReference,
            ]);

        if ($response->successful()) {
            return $response->body();
        }

        throw new Exception('Failed to download QR codes: ' . $response->body());
    }

    /**
     * Get eSIM details by ICCID
     */
    public function getEsim(string $iccid): array
    {
        return $this->request('get', '/esims/' . $iccid);
    }

    /**
     * Get bundles applied to an eSIM
     */
    public function getEsimBundles(string $iccid): array
    {
        return $this->request('get', '/esims/' . $iccid . '/bundles');
    }

    /**
     * Get specific bundle status on an eSIM
     */
    public function getEsimBundleStatus(string $iccid, string $bundleName): array
    {
        return $this->request('get', '/esims/' . $iccid . '/bundles/' . $bundleName);
    }

    /**
     * Get eSIM usage data
     */
    public function getEsimUsage(string $iccid): array
    {
        return $this->request('get', '/esims/' . $iccid . '/usage');
    }

    /**
     * Apply a bundle from inventory to an existing eSIM
     */
    public function applyBundle(string $iccid, string $bundleName): array
    {
        return $this->request('post', '/esims/' . $iccid . '/bundles', [
            'name' => $bundleName,
        ]);
    }

    /**
     * Get list of supported countries
     */
    public function getCountries(): array
    {
        $cacheKey = 'esim_go_countries';

        return Cache::remember($cacheKey, 86400, function () {
            return $this->request('get', '/countries');
        });
    }

    /**
     * Get network info for a country
     */
    public function getNetworks(string $countryCode): array
    {
        return $this->request('get', '/networks/' . strtoupper($countryCode));
    }

    /**
     * Parse bundle name to extract data size and validity
     * Bundle names follow pattern: esim_1GB_7D_NL_V2
     */
    public function parseBundleName(string $bundleName): array
    {
        $parts = explode('_', $bundleName);
        
        $dataSize = null;
        $validityDays = null;
        $countryCode = null;

        foreach ($parts as $part) {
            if (preg_match('/^(\d+)(GB|MB)$/i', $part, $matches)) {
                $dataSize = (int)$matches[1];
                $dataSizeUnit = strtoupper($matches[2]);
                if ($dataSizeUnit === 'MB') {
                    $dataSize = $dataSize / 1024; // Convert to GB
                }
            } elseif (preg_match('/^(\d+)D$/i', $part, $matches)) {
                $validityDays = (int)$matches[1];
            } elseif (preg_match('/^[A-Z]{2}$/', $part)) {
                $countryCode = $part;
            }
        }

        return [
            'name' => $bundleName,
            'data_gb' => $dataSize,
            'validity_days' => $validityDays,
            'country_code' => $countryCode,
        ];
    }

    /**
     * Clear cached data
     */
    public function clearCache(): void
    {
        Cache::forget('esim_go_catalogue_' . md5(json_encode([])));
        Cache::forget('esim_go_countries');
    }

    /**
     * Test API connection
     */
    public function testConnection(): bool
    {
        try {
            $this->getOrganisation();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
