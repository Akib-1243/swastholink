<?php

declare(strict_types=1);

namespace App\Integrations\AI;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/** An operator-only check of the inference path. No user content or live providers. */
final class SyntheticEvaluation
{
    public function run(): bool
    {
        $url = rtrim((string) config('intelligence.url'), '/');
        $token = (string) config('intelligence.token');
        if (! config('intelligence.enabled')
            || ! preg_match('/\A[!-~]{32,}\z/', $token)
            || hash_equals($token, (string) config('intelligence.probe_token'))
            || (! preg_match('#\Ahttps://[a-z0-9.-]+(:[0-9]+)?\z#i', $url)
                && ! in_array($url, ['http://ai:8001', 'http://127.0.0.1:8001'], true))) {
            return false;
        }

        // Shared database leases outlive the 25-second request budget.
        foreach ([0, 1] as $slot) {
            $lock = Cache::lock('ai:admission:'.$slot, 30);
            if (! $lock->get()) {
                continue;
            }
            try {
                $id = (string) Str::uuid();
                $response = Http::withToken($token)->acceptJson()
                    ->withHeaders(['X-Request-ID' => $id])->withoutRedirecting()
                    ->connectTimeout(3)->timeout(25)
                    ->withOptions(['progress' => static function ($total, $received): void {
                        if (max($total, $received) > 4096) {
                            throw new \LengthException;
                        }
                    }])
                    ->post($url.'/v1/evaluation/evaluate', ['fixture' => 'synthetic-source-check']);

                if (! $response->ok() || $response->header('X-Request-ID') !== $id
                    || ! str_starts_with($response->header('Content-Type'), 'application/json')
                    || strlen($response->body()) > 4096) {
                    return false;
                }
                $data = $response->json();

                return is_array($data) && count($data) === 3
                    && ($data['mode'] ?? null) === 'synthetic'
                    && ($data['result'] ?? null) === 'passed'
                    && ($data['sources'] ?? null) === ['synthetic:alpha'];
            } catch (Throwable) {
                return false;
            } finally {
                $lock->release();
            }
        }

        return false;
    }
}
