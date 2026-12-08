<?php

namespace App\Jobs;

use App\Services\DealsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * RefreshDealPrices Job
 * 
 * Background job that refreshes flight prices for active deals from Duffel API.
 * This ensures users see fresh prices without slow page loads.
 * 
 * Schedule this job to run every 6-12 hours via the console kernel.
 */
class RefreshDealPrices implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The number of seconds the job can run before timing out.
     */
    public int $timeout = 600; // 10 minutes

    /**
     * Indicate if the job should be marked as failed on timeout.
     */
    public bool $failOnTimeout = true;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(DealsService $dealsService): void
    {
        Log::info('Starting RefreshDealPrices job');
        
        try {
            // Refresh prices from Duffel API
            $priceResults = $dealsService->refreshAllPrices();
            
            Log::info('Price refresh completed', $priceResults);
            
            // Also refresh Viator images for deals missing them
            $imageResults = $dealsService->refreshViatorImages();
            
            Log::info('Image refresh completed', $imageResults);
            
        } catch (\Exception $e) {
            Log::error('RefreshDealPrices job failed: ' . $e->getMessage(), [
                'exception' => $e,
            ]);
            
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('RefreshDealPrices job failed permanently', [
            'exception' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);
    }
}
