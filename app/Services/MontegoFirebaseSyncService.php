<?php

namespace App\Services;

use App\Jobs\SyncMontegMealFromFirebase;
use App\Jobs\SyncMontegoOrderFromFirebase;
use Illuminate\Support\Facades\Log;

class MontegoFirebaseSyncService
{
    /**
     * Sync meal data from Firebase to MySQL
     * 
     * @param array $mealData
     * @param string $firebaseId
     * @return void
     */
    public static function syncMeal(array $mealData, string $firebaseId): void
    {
        try {
            SyncMontegMealFromFirebase::dispatch($mealData, $firebaseId);
        } catch (\Exception $e) {
            Log::error("Failed to dispatch meal sync job", [
                'firebase_id' => $firebaseId,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Sync order data from Firebase to MySQL
     * 
     * @param array $orderData
     * @param string $firebaseId
     * @return void
     */
    public static function syncOrder(array $orderData, string $firebaseId): void
    {
        try {
            SyncMontegoOrderFromFirebase::dispatch($orderData, $firebaseId);
        } catch (\Exception $e) {
            Log::error("Failed to dispatch order sync job", [
                'firebase_id' => $firebaseId,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Bulk sync meals from Firebase data
     * 
     * @param array $mealsData Array of meal data from Firebase
     * @return void
     */
    public static function bulkSyncMeals(array $mealsData): void
    {
        foreach ($mealsData as $firebaseId => $mealData) {
            self::syncMeal($mealData, $firebaseId);
        }
    }

    /**
     * Bulk sync orders from Firebase data
     * 
     * @param array $ordersData Array of order data from Firebase
     * @return void
     */
    public static function bulkSyncOrders(array $ordersData): void
    {
        foreach ($ordersData as $firebaseId => $orderData) {
            self::syncOrder($orderData, $firebaseId);
        }
    }
}
