<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Services;

use App\Modules\Interoperability\ConnectionManagement\Models\IntegrationConnection;
use App\Modules\Interoperability\DataExchange\Enums\ExchangeStatus;
use App\Modules\Interoperability\DataExchange\Models\Exchange;
use App\Modules\Interoperability\IntegrationGateway\Enums\InboundMessageStatus;
use App\Modules\Interoperability\IntegrationGateway\Models\InboundMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Keeps one row per message a connected system sent, whatever became of it (gap G-19). */
final class InboundMessageService
{
    /**
     * Stores the message once per connection and key. The same key with the same content returns the first.
     *
     * @return array{InboundMessage, bool} the message, and whether it is new
     */
    public function accept(IntegrationConnection $connection, string $key, string $channel, string $raw, ?string $messageType = null, ?string $correlationId = null): array
    {
        return DB::transaction(function () use ($connection, $key, $channel, $raw, $messageType, $correlationId): array {
            // Locking the connection makes two sends with one key see each other.
            IntegrationConnection::query()->whereKey($connection->id)->lockForUpdate()->sole();
            $digest = hash('sha256', $raw);
            $existing = InboundMessage::query()->where(['connection_id' => $connection->id, 'message_key' => $key])->first();
            if ($existing !== null) {
                abort_unless(hash_equals($existing->payload_digest, $digest), 409, 'This key was already used for another message.');

                return [$existing, false];
            }

            return [InboundMessage::query()->create([
                'connection_id' => $connection->id,
                'message_key' => $key,
                'channel' => $channel,
                'message_type' => $messageType,
                'payload_digest' => $digest,
                'payload' => $raw,
                'status' => InboundMessageStatus::Received,
                'attempts' => 0,
                'correlation_id' => $correlationId ?? (string) Str::uuid(),
                'received_at' => now(),
            ]), true];
        });
    }

    /**
     * Stores a message refused before it could become an exchange (bad shape, too large).
     * The payload is kept only when a replay could make sense of it.
     */
    public function fail(IntegrationConnection $connection, string $key, string $channel, string $raw, string $errorCode, string $detail, bool $keepPayload = true): InboundMessage
    {
        return DB::transaction(function () use ($connection, $key, $channel, $raw, $errorCode, $detail, $keepPayload): InboundMessage {
            IntegrationConnection::query()->whereKey($connection->id)->lockForUpdate()->sole();

            return InboundMessage::query()->create([
                'connection_id' => $connection->id,
                'message_key' => $key,
                'channel' => $channel,
                'message_type' => null,
                'payload_digest' => hash('sha256', $raw),
                'payload' => $keepPayload ? $raw : null,
                'status' => InboundMessageStatus::Failed,
                'error_code' => $errorCode,
                'error_detail' => $detail,
                'attempts' => 1,
                'correlation_id' => (string) Str::uuid(),
                'received_at' => now(),
                'processed_at' => now(),
            ]);
        });
    }

    /** Records what the import behind this message did. The payload is kept only while a replay could still help. */
    public function complete(InboundMessage $message, Exchange $exchange): InboundMessage
    {
        $processed = $exchange->status === ExchangeStatus::Completed;
        $message->fill([
            'status' => $processed ? InboundMessageStatus::Processed : InboundMessageStatus::Failed,
            'error_code' => $exchange->error_code?->value,
            'error_detail' => $processed ? null : $this->detail($exchange),
            'attempts' => $message->attempts + 1,
            'exchange_id' => $exchange->id,
            'correlation_id' => $exchange->correlation_id,
            'processed_at' => now(),
        ]);
        if (! $exchange->isRetryable()) {
            $message->payload = null;
        }
        $message->save();

        return $message;
    }

    /** A short, code-only account of the row that stopped the import: no medical content is ever copied here. */
    private function detail(Exchange $exchange): ?string
    {
        if ($exchange->error_code === null) {
            return null;
        }
        $outcome = $exchange->outcomes()->where('attempt', $exchange->attempts)->whereNotNull('error_code')->first();
        $where = $outcome === null ? 'Bundle' : trim($outcome->resource_type.' '.($outcome->external_id ?? ''));

        return $where.' — '.$exchange->error_code->value;
    }
}
