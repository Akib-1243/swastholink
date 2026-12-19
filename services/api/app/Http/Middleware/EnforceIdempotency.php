<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class EnforceIdempotency
{
    /** Runs inside TransactionalWrite, after account authentication and before the domain write. */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('Idempotency-Key');
        if ($key === null || $request->isMethodSafe()) {
            return $next($request);
        }

        if (preg_match('/^[\x21-\x7E]{1,128}$/D', $key) !== 1 || $request->allFiles() !== []) {
            abort(400);
        }

        $scope = [
            'actor_id' => $request->user()->getAuthIdentifier(),
            'method' => $request->method(),
            'path' => $request->path(),
            'idempotency_key' => $key,
        ];
        $hash = hash('sha256', json_encode($this->normalizeArray($request->all()), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        if (DB::transactionLevel() < 1) {
            throw new \LogicException('Idempotency requires a database transaction.');
        }

        $now = now();
        DB::table('idempotency_keys')->where($scope)->where('expires_at', '<=', $now)->delete();
        // A competing insert waits for the writer's transaction. A rollback frees the key.
        $reserved = DB::table('idempotency_keys')->insertOrIgnore($scope + [
            'id' => (string) Str::uuid(),
            'payload_hash' => $hash,
            'status_code' => 0,
            'response_body' => '',
            'expires_at' => $now->copy()->addDay(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        if (! $reserved) {
            $existing = DB::table('idempotency_keys')->where($scope)->lockForUpdate()->first();
            abort_if($existing === null || ! hash_equals($existing->payload_hash, $hash), 409);
            // A reservation whose response was never stored cannot be replayed; never decode an empty body.
            abort_if((int) $existing->status_code === 0, 409, 'This request is still being processed. Retry shortly.');
            $body = json_decode($existing->response_body, true, flags: JSON_THROW_ON_ERROR);
            Gate::authorize('replay', [$request->route()->uri(), $body]);

            return response($existing->response_body, (int) $existing->status_code, [
                'Content-Type' => 'application/json',
                'X-Idempotency-Replayed' => 'true',
            ]);
        }

        $response = $next($request);
        if ($response->isSuccessful()) {
            DB::table('idempotency_keys')->where($scope)->update([
                'status_code' => $response->getStatusCode(),
                'response_body' => $response->getContent(),
                'expires_at' => now()->addDay(),
                'updated_at' => now(),
            ]);
        } else {
            // Nothing was stored for replay: release the key so a corrected retry may execute.
            DB::table('idempotency_keys')->where($scope)->where('status_code', 0)->delete();
        }

        return $response;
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
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->normalizeArray($value);
            }
        }

        return $data;
    }
}
