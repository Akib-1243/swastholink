<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataExchange\Controllers;

use App\Modules\Interoperability\ConnectionManagement\Services\IntegrationCredentialService;
use App\Modules\Interoperability\DataExchange\Services\ExchangeService;
use App\Modules\Interoperability\Synchronization\Services\SynchronizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

/** The only endpoint for another system. It signs in with its own credential and can read nothing. */
final class FhirIngressController
{
    private const int MAX_BYTES = 512 * 1024;

    public function store(Request $request, IntegrationCredentialService $credentials, ExchangeService $exchanges, SynchronizationService $runs): JsonResponse
    {
        $connection = $credentials->connectionFor($request->bearerToken()) ?? throw new UnauthorizedHttpException('Bearer');
        $key = $request->header('Idempotency-Key');
        abort_if(! is_string($key) || preg_match('/^[\x21-\x7E]{1,128}$/D', $key) !== 1, 400, 'Send an Idempotency-Key header.');
        $content = $request->getContent();
        abort_if(strlen($content) > self::MAX_BYTES, 413);

        // Read from the raw body: the framework would trim text and turn empty text into null.
        $body = json_decode($content, true, 64);
        abort_unless(is_array($body) && is_array($body['bundle'] ?? null), 400, 'Send a JSON object with connectionId and bundle.');
        abort_unless(is_string($body['connectionId'] ?? null) && hash_equals($connection->id, strtolower($body['connectionId'])), 403, 'This credential is for another connection.');

        [$exchange, $new] = $exchanges->receive($request, $connection, $key, json_encode($body['bundle'], JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION));
        if ($new) {
            $runs->run($request, $connection, [$exchange]);
            $exchange->refresh();
        }

        return response()->json([
            'id' => $exchange->id,
            'status' => $exchange->status->value,
            'errorCode' => $exchange->error_code?->value,
            'receivedAt' => $exchange->received_at->toIso8601ZuluString(),
        ], 202);
    }
}
