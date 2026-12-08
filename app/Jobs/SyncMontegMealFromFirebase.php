<?php

namespace App\Jobs;

use App\Models\MontegMeal;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncMontegMealFromFirebase implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $mealData;
    protected string $firebaseId;

    /**
     * Create a new job instance.
     */
    public function __construct(array $mealData, string $firebaseId)
    {
        $this->mealData = $mealData;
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
                'name' => $this->mealData['name'] ?? null,
                'category' => $this->mealData['category'] ?? 'Mains',
                'price' => $this->mealData['price'] ?? 0,
                'delivery_price' => $this->mealData['deliveryPrice'] ?? null,
                'delivery_minutes' => $this->mealData['deliveryMinutes'] ?? 30,
                'restaurant' => $this->mealData['restaurant'] ?? 'Montego Foods',
                'description' => $this->mealData['description'] ?? null,
                'image_url' => $this->mealData['imageUrl'] ?? null,
                'cuisine_tag' => $this->mealData['cuisineTag'] ?? null,
                'customization_groups' => $this->mealData['customizationGroups'] ?? [],
                'available' => $this->mealData['available'] ?? true,
                'featured' => $this->mealData['featured'] ?? false,
                'firebase_id' => $this->firebaseId,
            ];

            // Check if meal exists by firebase_id
            $meal = MontegMeal::where('firebase_id', $this->firebaseId)->first();

            if ($meal) {
                // Update existing meal
                $meal->update($syncData);
                Log::info("Synced meal from Firebase (Update): {$this->firebaseId}");
            } else {
                // Create new meal
                MontegMeal::create($syncData);
                Log::info("Synced meal from Firebase (Create): {$this->firebaseId}");
            }
        } catch (\Exception $e) {
            Log::error("Failed to sync meal from Firebase: {$this->firebaseId}", [
                'error' => $e->getMessage(),
                'data' => $this->mealData,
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
