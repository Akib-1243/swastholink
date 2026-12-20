<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Resources;

use App\Modules\SharedServices\Webhooks\Models\WebhookDelivery;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * One webhook delivery as the API returns it. The target URL is shown; the signing secret never is.
 *
 * @mixin WebhookDelivery
 */
final class WebhookDeliveryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var WebhookDelivery $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'subscriptionId' => $record->subscription_id,
            'outboxEventId' => $record->outbox_event_id,
            'eventType' => $record->event?->event_type,
            'targetUrl' => $record->subscription?->target_url,
            'status' => $record->status,
            'attempts' => $record->attempts,
            'responseCode' => $record->response_code,
            'nextAttemptAt' => $record->next_attempt_at?->toIso8601ZuluString(),
            'deliveredAt' => $record->delivered_at?->toIso8601ZuluString(),
            'createdAt' => $record->created_at?->toIso8601ZuluString(),
        ];
    }
}
