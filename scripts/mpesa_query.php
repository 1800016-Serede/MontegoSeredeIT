<?php
// scripts/mpesa_query.php
// Usage: php scripts/mpesa_query.php <checkout_request_id>

// Support multiple ways of passing the checkout id because some hosts disable
// argv/register_argc_argv. Order of precedence:
// 1) $argv (CLI normal)
// 2) $_SERVER['argv']
// 3) CHECKOUT_ID env var
// 4) STDIN

$checkoutId = null;
if (!empty($argv) && isset($argv[1])) {
    $checkoutId = $argv[1];
} elseif (!empty($_SERVER['argv']) && isset($_SERVER['argv'][1])) {
    $checkoutId = $_SERVER['argv'][1];
} elseif (getenv('CHECKOUT_ID')) {
    $checkoutId = getenv('CHECKOUT_ID');
} else {
    // Try reading from STDIN (useful when piping)
    $stdin = trim(stream_get_contents(STDIN));
    if ($stdin !== '') {
        $checkoutId = $stdin;
    }
}

if (empty($checkoutId)) {
    echo "Usage: php scripts/mpesa_query.php <checkout_request_id>\n";
    echo "Or: export CHECKOUT_ID=... && php scripts/mpesa_query.php\n";
    echo "Or: echo ws_CO_... | php scripts/mpesa_query.php\n";
    exit(1);
}

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    /** @var \App\Services\MpesaService $mp */
    $mp = $app->make(\App\Services\MpesaService::class);
    $result = $mp->stkQuery($checkoutId);

    echo "STK Query result for: {$checkoutId}\n";
    echo str_repeat('=', 60) . "\n";
    print_r($result);
    echo str_repeat('=', 60) . "\n";
} catch (\Throwable $e) {
    echo "Error running stkQuery: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
