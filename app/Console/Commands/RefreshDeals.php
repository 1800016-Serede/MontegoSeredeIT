<?php

namespace App\Console\Commands;

use App\Jobs\RefreshDealPrices;
use App\Services\DealsService;
use Illuminate\Console\Command;

class RefreshDeals extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deals:refresh 
                            {--sync : Run synchronously instead of dispatching to queue}
                            {--prices : Only refresh prices}
                            {--images : Only refresh images}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refresh deal prices from Duffel API and images from Viator API';

    /**
     * Execute the console command.
     */
    public function handle(DealsService $dealsService): int
    {
        if ($this->option('sync')) {
            $this->info('Running refresh synchronously...');
            
            if (!$this->option('images')) {
                $this->info('Refreshing prices from Duffel API...');
                $priceResults = $dealsService->refreshAllPrices();
                $this->info("Prices: {$priceResults['updated']} updated, {$priceResults['failed']} failed out of {$priceResults['total']} deals");
            }
            
            if (!$this->option('prices')) {
                $this->info('Refreshing images from Viator API...');
                $imageResults = $dealsService->refreshViatorImages();
                $this->info("Images: {$imageResults['updated']} updated out of {$imageResults['total']} deals");
            }
            
            $this->info('Done!');
        } else {
            RefreshDealPrices::dispatch();
            $this->info('RefreshDealPrices job dispatched to queue.');
        }
        
        return Command::SUCCESS;
    }
}
