<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\IntegrationGateway\Resources;

use App\Modules\Interoperability\IntegrationGateway\Models\IntegrationIngressEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A integration ingress event as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin IntegrationIngressEvent
 */
final class IntegrationIngressEventResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var IntegrationIngressEvent $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'connectionId' => $record->connection_id,
            'correlationId' => $record->correlation_id,
            'outcome' => $record->outcome,
            'errorCode' => $record->error_code,
            'receivedAt' => $record->received_at?->toIso8601ZuluString(),
            'createdAt' => $record->created_at,
        ];
    }
}
