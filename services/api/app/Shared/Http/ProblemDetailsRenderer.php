<?php

declare(strict_types=1);

namespace App\Shared\Http;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

final class ProblemDetailsRenderer
{
    public static function render(\Throwable $e, Request $request): ?JsonResponse
    {
        if (! $request->is('api/*')) {
            return null;
        }
        $status = match (true) {
            $e instanceof ValidationException => 422, $e instanceof AuthenticationException => 401, $e instanceof AuthorizationException => 403, $e instanceof HttpExceptionInterface => $e->getStatusCode(), default => 500
        };
        $id = (string) ($request->attributes->get('request_id') ?? Str::uuid());
        $headers = ['Content-Type' => 'application/problem+json', 'Cache-Control' => 'no-store, private', 'X-Request-ID' => $id, 'X-Content-Type-Options' => 'nosniff', 'X-Frame-Options' => 'DENY', 'Referrer-Policy' => 'no-referrer'];
        if ($e instanceof HttpExceptionInterface) {
            foreach ($e->getHeaders() as $key => $value) {
                if (in_array(strtolower($key), ['retry-after', 'allow', 'www-authenticate'], true)) {
                    $headers[$key] = $value;
                }
            }
        }

        return response()->json(ProblemDetails::payload($status, $id), $status, $headers);
    }
}
