<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataExchange\Controllers;

use App\Modules\Interoperability\ConnectionManagement\Services\IntegrationCredentialService;
use App\Modules\Interoperability\DataExchange\Services\ExchangeService;
use App\Modules\Interoperability\IntegrationGateway\Models\InboundMessage;
use App\Modules\Interoperability\IntegrationGateway\Services\InboundMessageService;
use App\Modules\Interoperability\Synchronization\Services\SynchronizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

/** The only endpoint for another system. It signs in with its own credential and can read nothing. */
final class FhirIngressController
{
    private const int MAX_BYTES = 512 * 1024;

    public function store(Request $request, IntegrationCredentialService $credentials, ExchangeService $exchanges, SynchronizationService $runs, InboundMessageService $inbound): JsonResponse
    {
        $connection = $credentials->connectionFor($request->bearerToken()) ?? throw new UnauthorizedHttpException('Bearer');
        $key = $request->header('Idempotency-Key');
        $content = $request->getContent();

        // Every message from a known connection is kept, even when it is refused, so it can be looked at and replayed (gap G-19).
        if (! is_string($key) || preg_match('/^[\x21-\x7E]{1,128}$/D', $key) !== 1) {
            $inbound->fail($connection, (string) Str::uuid(), InboundMessage::CHANNEL_FHIR, $content, 'invalid_key', 'Send an Idempotency-Key header.', keepPayload: false);
            abort(400, 'Send an Idempotency-Key header.');
        }
        if (strlen($content) > self::MAX_BYTES) {
            $inbound->fail($connection, $key, InboundMessage::CHANNEL_FHIR, $content, 'too_large', 'The message is larger than 512 KiB.', keepPayload: false);
            abort(413);
        }

        // Read from the raw body: the framework would trim text and turn empty text into null.
        $body = json_decode($content, true, 64);
        if (! is_array($body) || ! is_array($body['bundle'] ?? null)) {
            $inbound->fail($connection, $key, InboundMessage::CHANNEL_FHIR, $content, 'invalid_request', 'Send a JSON object with connectionId and bundle.');
            abort(400, 'Send a JSON object with connectionId and bundle.');
        }
        if (! is_string($body['connectionId'] ?? null) || ! hash_equals($connection->id, strtolower($body['connectionId']))) {
            $inbound->fail($connection, $key, InboundMessage::CHANNEL_FHIR, $content, 'connection_mismatch', 'This credential is for another connection.');
            abort(403, 'This credential is for another connection.');
        }

        $bundle = json_encode($body['bundle'], JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
        $id = $request->attributes->get('request_id');
        [$message, $new] = $inbound->accept($connection, $key, InboundMessage::CHANNEL_FHIR, $bundle, 'Bundle', is_string($id) && Str::isUuid($id) ? $id : null);

        if ($new || $message->exchange_id === null) {
            [$exchange, $exchangeNew] = $exchanges->receive($request, $connection, $key, $bundle);
            if ($exchangeNew || $exchange->isRetryable()) {
                $runs->run($request, $connection, [$exchange]);
                $exchange->refresh();
            }
            $inbound->complete($message->refresh(), $exchange);
        } else {
            $exchange = $message->exchange;
        }

        return response()->json([
            'id' => $exchange->id,
            'status' => $exchange->status->value,
            'errorCode' => $exchange->error_code?->value,
            'receivedAt' => $exchange->received_at->toIso8601ZuluString(),
        ], 202);
    }
}
