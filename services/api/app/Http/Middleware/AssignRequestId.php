<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Modules\Platform\Audit\Services\AuditService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class AssignRequestId
{
    public function handle(Request $request, Closure $next): Response
    {
        $incoming = $request->header('X-Request-ID');
        $id = is_string($incoming) && Str::isUuid($incoming) ? $incoming : (string) Str::uuid();
        $request->attributes->set('request_id', $id);
        $startedAt = hrtime(true);
        if ($request->isJson() && strlen($request->getContent()) > 256 * 1024) {
            abort(413);
        }
        $response = $next($request);
        if ($request->is('api/v1/*') && in_array($response->getStatusCode(), [403, 419, 429], true)) {
            app(AuditService::class)->denied($request);
        }
        $response->headers->set('X-Request-ID', $id);
        Log::info('http.completed', [
            'request_id' => $id,
            'status' => $response->getStatusCode(),
            'duration_ms' => (int) ((hrtime(true) - $startedAt) / 1_000_000),
        ]);

        return $response;
    }
}
