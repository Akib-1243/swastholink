<?php

declare(strict_types=1);

namespace App\Modules\Intelligence\AIUsage\Resources;

use App\Modules\Intelligence\AIUsage\Models\AiUsageEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AiUsageEvent
 */
final class AiUsageEventResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AiUsageEvent $event */
        $event = $this->resource;

        return [
            'id' => $event->id,
            'aiRequestId' => $event->ai_request_id,
            'inputTokens' => $event->input_tokens,
            'outputTokens' => $event->output_tokens,
            'durationMs' => $event->duration_ms,
            'costMicro' => $event->cost_micro,
            'occurredAt' => $event->occurred_at?->toIso8601ZuluString(),
        ];
    }
}
