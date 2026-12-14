<?php

// Hosted deployments use explicit browser origins, never wildcard credentialed CORS.
$production = env('APP_ENV') === 'production';
$default = $production ? '' : 'http://localhost:3000,http://localhost:3001,http://localhost:3002,http://localhost:3003,http://localhost:3004';
$origins = array_values(array_unique(array_filter(array_map(
    'trim', explode(',', (string) env('CORS_ALLOWED_ORIGINS', $default)),
), static fn (string $value): bool => $value !== '')));

foreach ($origins as $origin) {
    $parts = parse_url($origin);
    if (! is_array($parts) || ! isset($parts['scheme'], $parts['host'])
        || ! in_array($parts['scheme'], $production ? ['https'] : ['http', 'https'], true)
        || isset($parts['user']) || isset($parts['pass']) || isset($parts['path'])
        || isset($parts['query']) || isset($parts['fragment'])
        || str_contains($origin, '*') || filter_var($origin, FILTER_VALIDATE_URL) === false) {
        throw new InvalidArgumentException('CORS_ALLOWED_ORIGINS must contain exact browser origins without paths or wildcards.');
    }
}

return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => $origins,
    'allowed_origins_patterns' => [],
    'allowed_headers' => [
        'Accept',
        'Authorization',
        'Content-Type',
        'Idempotency-Key',
        'X-CSRF-TOKEN',
        'X-Request-ID',
        'X-XSRF-TOKEN',
    ],
    'exposed_headers' => ['X-Request-ID'],
    'max_age' => 600,
    'supports_credentials' => true,
];
