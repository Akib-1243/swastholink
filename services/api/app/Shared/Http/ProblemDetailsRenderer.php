<?php

declare(strict_types=1);

namespace App\Shared\Http;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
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
            $e instanceof ValidationException => 422,
            $e instanceof AuthenticationException => 401,
            $e instanceof AuthorizationException => 403,
            $e instanceof TokenMismatchException => 419,
            $e instanceof ModelNotFoundException => 404,
            $e instanceof UniqueConstraintViolationException => 409,
            $e instanceof QueryException && in_array((string) $e->getCode(), ['55P03', '40001', '40P01'], true) => 409,
            $e instanceof QueryException && in_array((string) $e->getCode(), ['57014', '08006', '08001'], true) => 503,
            $e instanceof HttpExceptionInterface => $e->getStatusCode(),
            default => 500,
        };

        $id = (string) ($request->attributes->get('request_id') ?? Str::uuid());
        $headers = [
            'Content-Type' => 'application/problem+json',
            'Cache-Control' => 'no-store, private',
            'X-Request-ID' => $id,
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'no-referrer',
        ];

        if ($e instanceof HttpExceptionInterface) {
            foreach ($e->getHeaders() as $key => $value) {
                if (in_array(strtolower($key), ['retry-after', 'allow', 'www-authenticate'], true)) {
                    $headers[$key] = $value;
                }
            }
        }

        $payload = ProblemDetails::payload($status, $id);

        if ($e instanceof ValidationException) {
            $payload['message'] = $e->getMessage();
            $payload['errors'] = $e->errors();
        } elseif ($e instanceof HttpExceptionInterface && in_array($status, [400, 403, 409, 422], true) && $e->getMessage() !== '') {
            $payload['detail'] = $e->getMessage();
        }

        return response()->json($payload, $status, $headers);
    }
}
