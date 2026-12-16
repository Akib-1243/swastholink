<?php

declare(strict_types=1);

namespace App\Integrations\AI;

use Illuminate\Support\Facades\Http;
use Throwable;

final class SyntheticDocumentTranscription
{
    public function extract(string $image, string $mime, string $requestId): ?string
    {
        $url = rtrim((string) config('intelligence.url'), '/');
        $token = (string) config('intelligence.token');
        if ($url !== 'http://127.0.0.1:8001' || ! preg_match('/\A[!-~]{32,512}\z/', $token)
            || hash_equals($token, (string) config('intelligence.probe_token'))) {
            return null;
        }

        try {
            $response = Http::withToken($token)->acceptJson()->withHeader('X-Request-ID', $requestId)
                ->withoutRedirecting()->connectTimeout(2)->timeout(22)->withOptions(['proxy' => '', 'stream' => true])
                ->withBody($image, $mime)->post($url.'/v1/extraction/extract');
            $stream = $response->toPsrResponse()->getBody();
            try {
                if (! $response->ok() || $response->header('X-Request-ID') !== $requestId
                    || ! str_starts_with($response->header('Content-Type'), 'application/json')) {
                    return null;
                }
                $body = '';
                while (! $stream->eof() && strlen($body) <= 96000) {
                    $chunk = $stream->read(96001 - strlen($body));
                    if ($chunk === '') {
                        break;
                    }
                    $body .= $chunk;
                }
                if (strlen($body) > 96000) {
                    return null;
                }
                $payload = json_decode($body, true);

                return is_array($payload) && array_keys($payload) === ['text'] && is_string($payload['text']) && mb_strlen($payload['text']) <= 12000
                    ? $payload['text'] : null;
            } finally {
                $stream->close();
            }
        } catch (Throwable) {
            return null;
        }
    }
}
