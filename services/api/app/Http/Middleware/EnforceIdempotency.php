<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class EnforceIdempotency
{
    private const array MUTATING_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    private const int TTL_HOURS = 24;

    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->getMethod(), self::MUTATING_METHODS, true)) {
            return $next($request);
        }

        $rawKey = $request->header('Idempotency-Key');
        if (! is_string($rawKey) || trim($rawKey) === '') {
            return $next($request);
        }

        $key = trim($rawKey);
        if (strlen($key) > 128 || preg_match('/^[\x21-\x7E]+$/', $key) !== 1) {
            abort(400, 'Invalid Idempotency-Key header.');
        }

        $actorId = (int) ($request->user()?->getAuthIdentifier() ?? 0);
        $method = $request->getMethod();
        $path = $request->path();
        $payloadHash = $this->hashPayload($request->all());

        /** @var object{id: string, payload_hash: string, status_code: int, response_body: string, expires_at: string}|null $existing */
        $existing = DB::table('idempotency_keys')
            ->where('actor_id', $actorId)
            ->where('method', $method)
            ->where('path', $path)
            ->where('idempotency_key', $key)
            ->where('expires_at', '>', now())
            ->first();

        if ($existing !== null) {
            if (! hash_equals($existing->payload_hash, $payloadHash)) {
                abort(409, 'Idempotency key was already used with a different request payload.');
            }

            return response($existing->response_body, (int) $existing->status_code, [
                'Content-Type' => 'application/json',
                'X-Idempotency-Replayed' => 'true',
            ]);
        }

        $response = $next($request);

        if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300) {
            $now = now();
            $body = $response->getContent();

            try {
                DB::table('idempotency_keys')->insert([
                    'id' => (string) Str::uuid(),
                    'actor_id' => $actorId,
                    'method' => $method,
                    'path' => $path,
                    'idempotency_key' => $key,
                    'payload_hash' => $payloadHash,
                    'status_code' => $response->getStatusCode(),
                    'response_body' => is_string($body) ? $body : '',
                    'expires_at' => $now->copy()->addHours(self::TTL_HOURS),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            } catch (UniqueConstraintViolationException) {
                // Concurrent identical request won the race; return the current response safely.
            }
        }

        return $response;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function hashPayload(array $payload): string
    {
        $normalized = $this->normalizeArray($payload);

        return hash('sha256', (string) json_encode($normalized, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    /**
     * @param  array<int|string, mixed>  $data
     * @return array<int|string, mixed>
     */
    private function normalizeArray(array $data): array
    {
        if (! array_is_list($data)) {
            ksort($data);
        }

        foreach ($data as $k => $v) {
            if (is_array($v)) {
                $data[$k] = $this->normalizeArray($v);
            }
        }

        return $data;
    }
}
