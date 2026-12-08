<?php

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\AmadeusHotelService;

echo "Testing Amadeus Hotel Service...\n\n";

// Create service instance
$hotelService = new AmadeusHotelService();

// First, test API keys
echo "=== API KEY TEST ===\n";
$apiTestResult = $hotelService->testApiKeys();
echo "API Key Test Result:\n";
echo json_encode($apiTestResult, JSON_PRETTY_PRINT) . "\n\n";

if ($apiTestResult['success']) {
    echo "✅ API keys are working! Proceeding with hotel search...\n\n";
} else {
    echo "❌ API keys test failed. Hotel search may not work.\n\n";
    echo "Error details: " . $apiTestResult['message'] . "\n\n";
}

// Only proceed with hotel search if API keys are working
if (!$apiTestResult['success']) {
    echo "Skipping hotel search due to API key issues.\n";
    echo "Test completed.\n";
    exit;
}

// Test parameters - using closer dates and NYC for better results
$searchParams = [
    'destination' => 'NYC',           // New York City
    'checkin'     => date('Y-m-d', strtotime('+7 days')),
    'checkout'    => date('Y-m-d', strtotime('+9 days')),
    'adults'      => 2,
    'rooms'       => 1,
];

echo "Search Parameters:\n";
echo json_encode($searchParams, JSON_PRETTY_PRINT) . "\n\n";

try {
    $results = $hotelService->searchHotels($searchParams);

    echo "Search Results:\n";
    echo "Total hotels found: " . $results['total'] . "\n";
    echo "API results: " . $results['api_count'] . "\n";
    echo "Database results: " . $results['database_count'] . "\n\n";

    if ($results['api_count'] == 0) {
        echo "⚠️  No hotels found from Amadeus API. Check logs for connection errors.\n\n";
    } else {
        echo "✅ Amadeus API is working! Found " . $results['api_count'] . " hotels.\n\n";
    }

    if (!empty($results['data'])) {
        echo "Sample Hotel Results:\n";
        foreach (array_slice($results['data'], 0, 2) as $index => $hotel) {
            echo ($index + 1) . ". " . ($hotel['name'] ?? 'Unknown') . " (" . ($hotel['source_name'] ?? 'Unknown') . ")\n";
            echo "   Price: " . ($hotel['price_per_night'] ?? 'N/A') . " " . ($hotel['currency'] ?? 'USD') . "\n";
            echo "   Rating: " . ($hotel['rating'] ?? 'N/A') . "\n";
            echo "   Images: " . (isset($hotel['images']) && is_array($hotel['images']) ? count($hotel['images']) : 0) . " available\n";
            if (isset($hotel['images']) && is_array($hotel['images']) && count($hotel['images']) > 0) {
                echo "   Sample Image: " . (is_array($hotel['images'][0]) ? ($hotel['images'][0]['url'] ?? 'N/A') : 'N/A') . "\n";
            }
            echo "   ID: " . ($hotel['id'] ?? 'N/A') . "\n";

            // Show room types information
            echo "   Room Types: " . (isset($hotel['room_types']) && is_array($hotel['room_types']) ? count($hotel['room_types']) : 0) . " available\n";
            if (isset($hotel['room_types']) && is_array($hotel['room_types']) && count($hotel['room_types']) > 0) {
                foreach (array_slice($hotel['room_types'], 0, 2) as $roomIndex => $room) {
                    echo "     - " . ($room['type'] ?? 'Unknown') . ": " . ($room['price_per_night'] ?? $room['price'] ?? 'N/A') . " " . ($room['currency'] ?? 'USD') . " (" . ($room['occupancy'] ?? 'N/A') . ")\n";
                }
            }

            // Show amenities information
            echo "   Amenities: " . (isset($hotel['amenities']) && is_array($hotel['amenities']) ? count($hotel['amenities']) : 0) . " available\n";
            if (isset($hotel['amenities']) && is_array($hotel['amenities']) && count($hotel['amenities']) > 0) {
                echo "     - " . implode(", ", array_slice($hotel['amenities'], 0, 5)) . (count($hotel['amenities']) > 5 ? "..." : "") . "\n";
            }

            echo "\n";
        }
    } else {
        echo "No hotels found from any source.\n";
    }

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "Test completed.\n";
