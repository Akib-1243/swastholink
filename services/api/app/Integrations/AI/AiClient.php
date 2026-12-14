<?php

declare(strict_types=1);

namespace App\Integrations\AI;

use App\Modules\Intelligence\Assistance\Contracts\IntelligenceGateway;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class AiClient implements IntelligenceGateway
{
    public function health(?string $requestId = null): bool
    {
        $url = config('intelligence.url');
        $token = config('intelligence.token');
        if (! config('intelligence.enabled') || ! is_string($url) || ! is_string($token) || trim($token) === '') {
            return false;
        }
        $parts = parse_url($url);
        if (! $parts || ! in_array($parts['scheme'] ?? '', ['http', 'https'], true) || empty($parts['host']) || isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment']) || ! in_array($parts['path'] ?? '', ['', '/'], true) || preg_match('/[\x00-\x20\x7f]/', $url)) {
            return false;
        }
        try {
            $client = Http::connectTimeout((float) config('intelligence.connect_timeout'))
                ->timeout((float) config('intelligence.timeout'))
                ->withToken($token)
                ->acceptJson()
                ->withoutRedirecting()
                ->withOptions(['stream' => true]);
            if ($requestId && preg_match('/^[0-9a-f-]{36}$/iD', $requestId)) {
                $client = $client->withHeaders(['X-Request-ID' => $requestId]);
            }
            $response = $client->get(rtrim($url, '/').'/v1/health');
            $body = $response->toPsrResponse()->getBody();
            try {
                if ($response->status() !== 200 || ! str_starts_with(strtolower($response->header('Content-Type')), 'application/json')) {
                    return false;
                }
                $data = '';
                while (! $body->eof() && strlen($data) <= 4096) {
                    $chunk = $body->read(4097 - strlen($data));
                    if ($chunk === '') {
                        break;
                    }
                    $data .= $chunk;
                }

                return $body->eof() && strlen($data) <= 4096 && json_decode($data, true, 8, JSON_THROW_ON_ERROR) === ['status' => 'ok'];
            } finally {
                $body->close();
            }
        } catch (ConnectionException|RequestException|\JsonException|\RuntimeException $e) {
            Log::warning('ai.health_probe_failed', [
                'request_id' => $requestId,
                'exception' => $e::class,
            ]);

            return false;
        }
    }
}
