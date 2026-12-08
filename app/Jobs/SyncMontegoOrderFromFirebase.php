<?php

namespace App\Jobs;

use App\Models\MontegoOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncMontegoOrderFromFirebase implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $orderData;
    protected string $firebaseId;

    /**
     * Create a new job instance.
     */
    public function __construct(array $orderData, string $firebaseId)
    {
        $this->orderData = $orderData;
        $this->firebaseId = $firebaseId;
        $this->queue = 'default';
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $syncData = [
                'customer_name' => $this->orderData['customerName'] ?? 'Guest',
                'customer_email' => $this->orderData['customerEmail'] ?? null,
                'customer_phone' => $this->orderData['customerPhone'] ?? null,
                'item_count' => $this->orderData['itemCount'] ?? count($this->orderData['items'] ?? []),
                'total' => $this->orderData['total'] ?? 0,
                'status' => $this->orderData['status'] ?? 'pending',
                'items' => $this->orderData['items'] ?? [],
                'notes' => $this->orderData['notes'] ?? null,
                'firebase_id' => $this->firebaseId,
            ];

            // Check if order exists by firebase_id
            $order = MontegoOrder::where('firebase_id', $this->firebaseId)->first();

            if ($order) {
                // Update existing order (mainly status updates)
                $order->update($syncData);
                Log::info("Synced order from Firebase (Update): {$this->firebaseId}");
            } else {
                // Create new order
                MontegoOrder::create($syncData);
                Log::info("Synced order from Firebase (Create): {$this->firebaseId}");
            }
        } catch (\Exception $e) {
            Log::error("Failed to sync order from Firebase: {$this->firebaseId}", [
                'error' => $e->getMessage(),
                'data' => $this->orderData,
            ]);

            // Retry failed jobs
            if ($this->attempts() < 3) {
                $this->release(60); // Release after 60 seconds
            }
        }
    }

    /**
     * Get the middleware the job should pass through.
     */
    public function middleware(): array
    {
        return [];
    }
}
