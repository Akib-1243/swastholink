<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataExchange\Resources;

use App\Modules\Interoperability\DataExchange\Models\Exchange;
use App\Modules\Interoperability\DataTransformation\Resources\TransformationOutcomeResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * How an import went. It never holds the bundle.
 *
 * @mixin Exchange
 */
final class ExchangeResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Exchange $exchange */
        $exchange = $this->resource;

        return [
            'id' => $exchange->id,
            'connectionId' => $exchange->connection_id,
            'externalSystem' => ['id' => $exchange->connection?->external_system_id, 'name' => $exchange->connection?->system?->name],
            'direction' => $exchange->direction,
            'status' => $exchange->status->value,
            'errorCode' => $exchange->error_code?->value,
            'attempts' => $exchange->attempts,
            'retryable' => $exchange->isRetryable(),
            'correlationId' => $exchange->correlation_id,
            'receivedAt' => $exchange->received_at->toIso8601ZuluString(),
            'completedAt' => $exchange->completed_at?->toIso8601ZuluString(),
            'transformations' => $this->whenLoaded('outcomes', fn (): array => TransformationOutcomeResource::collection($exchange->outcomes)->resolve($request)),
        ];
    }
}
