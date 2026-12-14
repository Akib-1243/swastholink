<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class VerifyGateway
{
    public static function configuredSecret(): ?string
    {
        $secret = config('app.gateway_shared_secret');
        if (! is_string($secret) || strlen(trim($secret)) < 32
            || in_array($secret, [config('app.key'), config('intelligence.token'), config('intelligence.probe_token')], true)) {
            return null;
        }

        return $secret;
    }

    public function handle(Request $request, Closure $next): Response
    {
        $secret = self::configuredSecret();
        $credential = $request->headers->get('X-Gateway-Secret');
        $address = $request->headers->get('X-Gateway-Client-IP');
        $request->headers->remove('X-Gateway-Secret');
        $request->headers->remove('X-Gateway-Client-IP');

        if (config('app.require_gateway')) {
            $trusted = $secret !== null && is_string($credential) && hash_equals($secret, $credential);
            if (! $trusted) {
                $request->headers->remove('X-Request-ID');
                $probe = in_array($request->method(), ['GET', 'HEAD'], true)
                    && $request->is('up', 'ready', 'api/health', 'api/health/live', 'api/health/ready');
                abort_unless($probe, 403);
            } elseif (filter_var($address, FILTER_VALIDATE_IP) !== false) {
                $request->server->set('REMOTE_ADDR', $address);
            }
        }

        return $next($request);
    }
}
