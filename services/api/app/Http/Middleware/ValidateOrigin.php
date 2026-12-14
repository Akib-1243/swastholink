<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ValidateOrigin
{
    private const array UNSAFE_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->getMethod(), self::UNSAFE_METHODS, true)) {
            return $next($request);
        }

        $origin = $request->headers->get('Origin');
        if (! is_string($origin) || trim($origin) === '') {
            return $next($request);
        }

        $normalizedOrigin = $this->normalizeOrigin($origin);
        if ($normalizedOrigin === null || ! in_array($normalizedOrigin, $this->allowedOrigins($request), true)) {
            abort(403, 'Request origin is not allowed.');
        }

        return $next($request);
    }

    /**
     * @return list<string>
     */
    private function allowedOrigins(Request $request): array
    {
        $candidates = [];

        $corsOrigins = config('cors.allowed_origins', []);
        if (is_array($corsOrigins)) {
            foreach ($corsOrigins as $item) {
                if (is_string($item)) {
                    $candidates[] = $item;
                }
            }
        }

        foreach (['app.url', 'app.account_url'] as $configKey) {
            $value = config($configKey);
            if (is_string($value)) {
                $candidates[] = $value;
            }
        }

        $candidates[] = $request->getSchemeAndHttpHost();

        $allowed = [];
        foreach ($candidates as $candidate) {
            $normalized = $this->normalizeOrigin($candidate);
            if ($normalized !== null && ! in_array($normalized, $allowed, true)) {
                $allowed[] = $normalized;
            }
        }

        return $allowed;
    }

    private function normalizeOrigin(string $url): ?string
    {
        $parts = parse_url(trim($url));
        if (! is_array($parts) || ! isset($parts['scheme'], $parts['host'])) {
            return null;
        }

        $scheme = strtolower($parts['scheme']);
        $host = strtolower($parts['host']);
        $port = isset($parts['port']) ? ':'.$parts['port'] : '';

        return "{$scheme}://{$host}{$port}";
    }
}
