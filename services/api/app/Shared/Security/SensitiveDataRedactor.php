<?php

declare(strict_types=1);

namespace App\Shared\Security;

use Illuminate\Support\Str;
use Monolog\LogRecord;
use Monolog\Processor\ProcessorInterface;

/** Operational log fields are opt-in. Audit evidence stays on its separate database path. */
final class SensitiveDataRedactor implements ProcessorInterface
{
    public function __invoke(LogRecord $record): LogRecord
    {
        $event = match ($record->message) {
            'http.completed', 'database.slow_query', 'ai.health_probe_failed' => $record->message,
            default => isset($record->context['exception']) ? 'application.exception' : 'application.event',
        };

        $context = [
            'service' => 'api',
            'environment' => config('app.env'),
            'release' => config('app.release'),
            'event' => $event,
        ];
        $request = app()->bound('request') ? request() : null;
        $id = $request?->attributes->get('request_id') ?? $record->context['request_id'] ?? null;
        if (is_string($id) && Str::isUuid($id)) {
            $context['request_id'] = $id;
        }
        if ($route = $request?->route()) {
            $context['route'] = $route->uri();
        }
        foreach (['status', 'duration_ms'] as $field) {
            $value = $record->context[$field] ?? null;
            if (is_int($value) && $value >= 0) {
                $context[$field] = $value;
            }
        }

        return $record->with(message: $event, context: $context, extra: []);
    }
}
