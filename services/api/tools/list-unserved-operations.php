<?php

declare(strict_types=1);

/**
 * Lists the active registry operations that no route serves, grouped by module.
 *
 * Run from services/api: php tools/list-unserved-operations.php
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

$unserved = [];
foreach ($registry as $op) {
    if ($op['approval'] === 'REPLACED') {
        continue;
    }

    if (isset($routes[$op['method'].' /'.ltrim($op['path'], '/')])) {
        continue;
    }

    $unserved[] = $op;
}

$byModule = [];
foreach ($unserved as $op) {
    $byModule[$op['domain'].'/'.$op['module']][] = $op;
}

ksort($byModule);

$showAll = in_array('--all', $argv, true);

foreach ($byModule as $module => $ops) {
    if (! $showAll && ! in_array('--module='.$module, $argv, true)) {
        continue;
    }

    printf("%s (%d unserved)\n", $module, count($ops));
    foreach ($ops as $op) {
        printf(
            "  %-6s %-62s %s\n",
            $op['method'],
            $op['path'],
            $op['purpose'] ?? $op['operation_id'] ?? ''
        );
    }
}

printf("\nunserved=%d modules=%d\n", count($unserved), count($byModule));
