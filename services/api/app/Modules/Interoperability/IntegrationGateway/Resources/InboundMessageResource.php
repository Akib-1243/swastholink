<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Resources;

use App\Modules\Interoperability\IntegrationGateway\Models\InboundMessage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A message received from a connected system. Its content is never returned.
 *
 * @mixin InboundMessage
 */
final class InboundMessageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var InboundMessage $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'connectionId' => $record->connection_id,
            'externalSystem' => ['id' => $record->connection?->external_system_id, 'name' => $record->connection?->system?->name],
            'channel' => $record->channel,
            'messageType' => $record->message_type,
            'status' => $record->status->value,
            'errorCode' => $record->error_code,
            'errorDetail' => $record->error_detail,
            'attempts' => $record->attempts,
            'replayable' => $record->isReplayable(),
            'correlationId' => $record->correlation_id,
            'exchangeId' => $record->exchange_id,
            'exchangeStatus' => $record->exchange?->status?->value,
            'receivedAt' => $record->received_at->toIso8601ZuluString(),
            'processedAt' => $record->processed_at?->toIso8601ZuluString(),
        ];
    }
}
