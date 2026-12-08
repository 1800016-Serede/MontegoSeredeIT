<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DestinationRecommendationService;
use Illuminate\Support\Facades\Log;

class RefreshCachedFlightPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:refresh-cached-flight-prices 
                            {origin=NBO : The origin city code (e.g., NBO for Nairobi)}
                            {--force : Force refresh even if prices are recent}
                            {--details : Show detailed output}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refresh cached flight prices from Duffel API for popular destinations';

    /**
     * Execute the console command.
     */
    public function handle(DestinationRecommendationService $destinationRecommendationService)
    {
        $originCityCode = $this->argument('origin');
        $forceRefresh = $this->option('force');
        $verbose = $this->option('verbose');

        $this->info("Refreshing cached flight prices for origin: {$originCityCode}");

        if ($verbose) {
            $this->info("Force refresh: " . ($forceRefresh ? 'Yes' : 'No'));
        }

        try {
            // Cache the flight prices
            $success = $destinationRecommendationService->cacheFlightPrices($originCityCode);

            if ($success) {
                $this->info("✅ Successfully refreshed cached flight prices for {$originCityCode}");
                
                if ($verbose) {
                    $count = \App\Models\CachedFlightPrice::where('origin_city_code', $originCityCode)
                        ->where('cached_at', '>=', now()->subHours(1))
                        ->count();
                    $this->info("📊 Cached {$count} flight prices");
                }
            } else {
                $this->error("❌ Failed to refresh cached flight prices");
            }

        } catch (\Exception $e) {
            $this->error("❌ Error refreshing cached flight prices: " . $e->getMessage());
            Log::error('Failed to refresh cached flight prices: ' . $e->getMessage());
            
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
