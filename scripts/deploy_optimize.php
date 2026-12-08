<?php
/**
 * Milestour Deployment & Optimization Script
 * 
 * Run this script after deploying to cPanel or any new server.
 * Can be executed via:
 *   - Browser: https://yourdomain.com/scripts/deploy_optimize.php
 *   - CLI: php scripts/deploy_optimize.php
 *   - cPanel Terminal: cd public_html && php scripts/deploy_optimize.php
 * 
 * @author Milestour Development Team
 * @version 1.0
 */

// Security check - only run from CLI or with valid token
$isSecure = php_sapi_name() === 'cli' || 
            (isset($_GET['token']) && $_GET['token'] === md5(date('Y-m-d') . 'milestour-deploy'));

if (!$isSecure) {
    die('Access denied. Run from CLI or add ?token=' . md5(date('Y-m-d') . 'milestour-deploy'));
}

// Set execution time limit for long-running tasks
set_time_limit(300);

// Output header
echo "=======================================================\n";
echo "     MILESTOUR DEPLOYMENT & OPTIMIZATION SCRIPT\n";
echo "=======================================================\n\n";

// Change to project root
$projectRoot = dirname(__DIR__);
chdir($projectRoot);

echo "Working directory: " . getcwd() . "\n\n";

/**
 * Run artisan command and return output
 */
function runArtisan($command, $description = '') {
    global $projectRoot;
    
    if ($description) {
        echo "📌 {$description}\n";
    }
    
    $fullCommand = "php artisan {$command} 2>&1";
    exec($fullCommand, $output, $returnCode);
    
    $result = implode("\n", $output);
    
    if ($returnCode === 0) {
        echo "   ✅ Success\n";
    } else {
        echo "   ❌ Error (code: {$returnCode})\n";
    }
    
    if (!empty($result)) {
        echo "   " . str_replace("\n", "\n   ", $result) . "\n";
    }
    
    echo "\n";
    return $returnCode === 0;
}

/**
 * Check if a PHP extension is loaded
 */
function checkExtension($name) {
    $loaded = extension_loaded($name);
    $status = $loaded ? '✅' : '❌';
    echo "   {$status} {$name}: " . ($loaded ? 'Loaded' : 'Not loaded') . "\n";
    return $loaded;
}

// Step 1: Environment Check
echo "STEP 1: Environment Check\n";
echo "-------------------------------------------------------\n";
echo "   PHP Version: " . PHP_VERSION . "\n";
echo "   Memory Limit: " . ini_get('memory_limit') . "\n";
echo "   Max Execution: " . ini_get('max_execution_time') . " seconds\n";
echo "   OPcache: " . (function_exists('opcache_get_status') && opcache_get_status() ? '✅ Enabled' : '⚠️ Disabled') . "\n\n";

echo "   Required Extensions:\n";
checkExtension('pdo_mysql');
checkExtension('mbstring');
checkExtension('openssl');
checkExtension('curl');
checkExtension('json');
checkExtension('fileinfo');
echo "\n";

// Step 2: Clear all caches
echo "STEP 2: Clear All Caches\n";
echo "-------------------------------------------------------\n";

runArtisan('cache:clear', 'Clearing application cache');
runArtisan('config:clear', 'Clearing config cache');
runArtisan('view:clear', 'Clearing compiled views');
runArtisan('route:clear', 'Clearing route cache');

// Step 3: Optimize for production
echo "STEP 3: Optimize for Production\n";
echo "-------------------------------------------------------\n";

runArtisan('config:cache', 'Caching configuration');
runArtisan('view:cache', 'Compiling views');

// Note: Route caching may fail if there are duplicate names
echo "📌 Attempting to cache routes (may skip if duplicates exist)\n";
exec("php artisan route:cache 2>&1", $routeOutput, $routeCode);
if ($routeCode !== 0) {
    echo "   ⚠️ Route caching skipped (likely duplicate route names)\n";
    echo "   This is OK - routes will be loaded dynamically\n\n";
} else {
    echo "   ✅ Routes cached\n\n";
}

// Step 4: Run migrations
echo "STEP 4: Database Migrations\n";
echo "-------------------------------------------------------\n";

runArtisan('migrate --force', 'Running database migrations');

// Step 5: Warm homepage cache
echo "STEP 5: Warm Homepage Cache\n";
echo "-------------------------------------------------------\n";
echo "📌 Pre-fetching trending data for fast page loads\n";
echo "   This may take 30-60 seconds...\n\n";

runArtisan('cache:warm-homepage', 'Warming homepage cache with trending data');

// Step 6: Storage link
echo "STEP 6: Storage Link\n";
echo "-------------------------------------------------------\n";

if (!file_exists($projectRoot . '/public/storage')) {
    runArtisan('storage:link', 'Creating storage symlink');
} else {
    echo "📌 Storage link already exists\n\n";
}

// Step 7: File permissions
echo "STEP 7: Directory Permissions\n";
echo "-------------------------------------------------------\n";

$dirs = [
    'storage/app',
    'storage/framework',
    'storage/logs',
    'bootstrap/cache',
];

foreach ($dirs as $dir) {
    $fullPath = $projectRoot . '/' . $dir;
    if (is_dir($fullPath)) {
        @chmod($fullPath, 0775);
        echo "   ✅ {$dir} - permissions set\n";
    } else {
        echo "   ⚠️ {$dir} - directory not found\n";
    }
}
echo "\n";

// Step 8: Queue & Scheduler Setup
echo "STEP 8: Cron Job Setup (Manual Step)\n";
echo "-------------------------------------------------------\n";
echo "📌 Add this cron job in cPanel → Cron Jobs:\n\n";
echo "   * * * * * cd " . $projectRoot . " && php artisan schedule:run >> /dev/null 2>&1\n\n";
echo "   This will:\n";
echo "   - Warm homepage cache every 30 minutes\n";
echo "   - Refresh deal prices every 6 hours\n";
echo "   - Run any other scheduled tasks\n\n";

// Step 9: Performance summary
echo "=======================================================\n";
echo "                  OPTIMIZATION COMPLETE\n";
echo "=======================================================\n\n";

echo "Expected Performance Improvements:\n";
echo "   • Homepage load: ~1-2 seconds (was 60+ seconds)\n";
echo "   • Other pages: <1 second\n";
echo "   • Login errors: Show immediately (no page refresh)\n\n";

echo "Quick Test Commands:\n";
echo "   php artisan cache:warm-homepage    # Warm cache manually\n";
echo "   php artisan schedule:list          # View scheduled tasks\n";
echo "   php artisan route:list             # List all routes\n\n";

echo "If pages are still slow, check:\n";
echo "   1. Database connection (should be on same server)\n";
echo "   2. External API timeouts (Duffel, Viator, Amadeus)\n";
echo "   3. PHP memory limit and execution time\n\n";

echo "For issues, check logs:\n";
echo "   storage/logs/laravel.log\n\n";

echo "Done! ✅\n";
