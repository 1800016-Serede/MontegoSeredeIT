<?php

namespace App\Console\Commands;

use App\Models\EsimBundle;
use App\Services\EsimGoService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Exception;

class SyncEsimBundles extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'esim:sync-bundles {--force : Force sync even if recently synced}';

    /**
     * The console command description.
     */
    protected $description = 'Sync eSIM bundles from eSIM Go API to local database';

    /**
     * Execute the console command.
     */
    public function handle(EsimGoService $esimService): int
    {
        $this->info('Starting eSIM bundle sync...');

        try {
            // Test connection first
            if (!$esimService->testConnection()) {
                $this->error('Failed to connect to eSIM Go API. Check your API key.');
                return Command::FAILURE;
            }

            $this->info('Connected to eSIM Go API successfully.');

            // Sync directly, page by page (bypass cache for full sync)
            $this->info('Fetching catalogue directly (page by page)...');
            
            $apiKey = config('services.esim_go.api_key');
            $baseUrl = config('services.esim_go.base_url', 'https://api.esim-go.com/v2.4');
            
            $page = 1;
            $pageSize = 50;
            $totalPages = 1;
            $synced = 0;
            $errors = 0;
            $totalBundles = 0;
            
            // Get first page to know total
            $response = Http::withHeaders([
                'X-API-Key' => $apiKey,
                'Accept' => 'application/json',
            ])->timeout(60)->get($baseUrl . '/catalogue?page=1&pageSize=' . $pageSize);
            
            if (!$response->successful()) {
                $this->error('Failed to fetch catalogue: ' . $response->status());
                return Command::FAILURE;
            }
            
            $data = $response->json();
            $totalPages = $data['pageCount'] ?? 1;
            $totalBundles = $data['rows'] ?? 0;
            
            $this->info("Found {$totalBundles} bundles across {$totalPages} pages.");
            
            $bar = $this->output->createProgressBar($totalPages);
            $bar->start();
            
            do {
                $response = Http::withHeaders([
                    'X-API-Key' => $apiKey,
                    'Accept' => 'application/json',
                ])->timeout(60)->get($baseUrl . '/catalogue?page=' . $page . '&pageSize=' . $pageSize);
                
                if (!$response->successful()) {
                    $this->newLine();
                    $this->warn("Error fetching page $page: " . $response->status());
                    $errors++;
                    $page++;
                    $bar->advance();
                    continue;
                }
                
                $data = $response->json();
                $bundles = $data['bundles'] ?? [];
                
                foreach ($bundles as $bundle) {
                    try {
                        if (empty($bundle['name'])) {
                            continue;
                        }

                        // Extract country ISO codes and region
                        $countriesData = $bundle['countries'] ?? [];
                        $countryCodes = [];
                        $region = 'Single Country';
                        
                        if (is_array($countriesData)) {
                            foreach ($countriesData as $country) {
                                if (isset($country['iso'])) {
                                    $countryCodes[] = $country['iso'];
                                }
                                if (isset($country['region']) && count($countriesData) === 1) {
                                    $region = $country['region'];
                                }
                            }
                        }

                        // Convert data amount from MB to GB
                        $dataAmountMb = $bundle['dataAmount'] ?? 0;
                        $dataAmountGb = $dataAmountMb / 1000;

                        // Determine region for multi-country bundles
                        if (count($countryCodes) > 20) {
                            $region = 'Global';
                        } elseif (count($countryCodes) > 1) {
                            $region = 'Regional';
                        }

                        EsimBundle::updateOrCreate(
                            ['bundle_name' => $bundle['name']],
                            [
                                'description' => $bundle['description'] ?? null,
                                'data_amount_gb' => $dataAmountGb,
                                'validity_days' => $bundle['duration'] ?? 0,
                                'countries' => $countryCodes,
                                'region' => $region,
                                'price' => $bundle['price'] ?? 0,
                                'price_currency' => 'USD',
                                'retail_price' => ($bundle['price'] ?? 0) * 1.3, // 30% markup
                                'retail_currency' => 'USD',
                                'image_url' => $bundle['imageUrl'] ?? null,
                                'speed' => is_array($bundle['speed'] ?? null) ? implode(', ', $bundle['speed']) : null,
                                'is_active' => true,
                                'last_synced_at' => now(),
                            ]
                        );
                        $synced++;
                    } catch (Exception $e) {
                        $errors++;
                    }
                }
                
                $bar->advance();
                $page++;
                
                // Small delay to avoid rate limiting
                usleep(100000); // 100ms
                
            } while ($page <= $totalPages);

            $bar->finish();
            $this->newLine(2);

            $this->info("Sync completed!");
            $this->info("  Pages processed: {$totalPages}");
            $this->info("  Bundles synced: {$synced}");
            if ($errors > 0) {
                $this->warn("  Errors: {$errors}");
            }

            // Show balance
            try {
                $balance = $esimService->getBalance();
                $this->info("Account balance: {$balance['balance']} {$balance['currency']}");
            } catch (Exception $e) {
                // Balance check optional
            }

            return Command::SUCCESS;

        } catch (Exception $e) {
            $this->error('Sync failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
