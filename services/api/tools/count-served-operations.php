<?php

declare(strict_types=1);

/**
 * Counts the served business operations against the registry.
 *
 * Run from services/api: php tools/count-served-operations.php
 * Temporary verification helper for the Phase 0 reconciliation.
 */
$root = dirname(__DIR__, 3);

require $root.'/services/api/vendor/autoload.php';
$app = require_once $root.'/services/api/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$registry = json_decode(
    (string) file_get_contents($root.'/docs/api/registry/business-operations.json'),
    true,
    flags: JSON_THROW_ON_ERROR,
);

$routes = [];
foreach (Illuminate\Support\Facades\Route::getRoutes() as $route) {
    foreach (array_diff($route->methods(), ['HEAD']) as $method) {
        $routes[$method.' /'.$route->uri()] = true;
    }
}

$active = array_values(array_filter($registry, fn (array $op): bool => $op['approval'] !== 'REPLACED'));

$served = 0;
$moduleTotals = [];
$moduleServed = [];

foreach ($active as $op) {
    $key = $op['domain'].'/'.$op['module'];
    $moduleTotals[$key] = ($moduleTotals[$key] ?? 0) + 1;

    if (isset($routes[$op['method'].' /'.ltrim($op['path'], '/')])) {
        $served++;
        $moduleServed[$key] = ($moduleServed[$key] ?? 0) + 1;
    }
}

$full = 0;
foreach ($moduleTotals as $key => $total) {
    if (($moduleServed[$key] ?? 0) === $total) {
        $full++;
    }
}

printf(
    "active=%d served=%d unserved=%d modules_total=%d modules_full=%d\n",
    count($active),
    $served,
    count($active) - $served,
    count($moduleTotals),
    $full,
);
