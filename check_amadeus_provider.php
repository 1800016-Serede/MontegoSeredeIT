<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Provider;

echo "Checking Amadeus Hotel Provider...\n\n";

$provider = Provider::where('name', 'Amadeus')->where('type', 'hotels')->first();

if ($provider) {
    echo "✅ Amadeus Hotel Provider Found:\n";
    echo "ID: " . $provider->id . "\n";
    echo "Name: " . $provider->name . "\n";
    echo "Type: " . $provider->type . "\n";
    echo "Active: " . ($provider->is_active ? 'Yes' : 'No') . "\n";
    echo "API Key: " . substr($provider->api_key, 0, 10) . "...\n";
    echo "API Secret: " . substr($provider->api_secret, 0, 10) . "...\n";
    echo "Endpoint: " . $provider->endpoint . "\n";
} else {
    echo "❌ Amadeus Hotel Provider Not Found\n";
    echo "Need to create or enable the provider\n";
}

echo "\nChecking all providers...\n";
$allProviders = Provider::all();
foreach ($allProviders as $p) {
    echo "- " . $p->name . " (" . $p->type . "): " . ($p->is_active ? 'Active' : 'Inactive') . "\n";
}
?>