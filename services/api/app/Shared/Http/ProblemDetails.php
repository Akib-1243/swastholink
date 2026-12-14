<?php

declare(strict_types=1);

namespace App\Shared\Http;

final class ProblemDetails
{
    public static function payload(int $status, string $requestId): array
    {
        $title = match ($status) {
            400 => 'Bad request',401 => 'Authentication required',403 => 'Access denied',404 => 'Not found',405 => 'Method not allowed',409 => 'Conflict',419 => 'Session or CSRF failure',422 => 'Validation failed',429 => 'Too many requests',503 => 'Service unavailable',default => $status >= 500 ? 'Internal server error' : 'Request failed'
        };

        return ['type' => 'about:blank', 'title' => $title, 'status' => $status, 'request_id' => $requestId];
    }
}
