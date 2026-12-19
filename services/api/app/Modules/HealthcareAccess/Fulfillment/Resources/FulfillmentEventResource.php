<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Fulfillment\Resources;

use App\Modules\HealthcareAccess\Fulfillment\Models\FulfillmentEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A fulfillment event as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin FulfillmentEvent
 */
final class FulfillmentEventResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var FulfillmentEvent $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'orderItemId' => $record->order_item_id,
            'eventType' => $record->event_type,
            'note' => $record->note,
            'actorId' => $record->actor_id,
            'occurredAt' => $record->occurred_at?->toIso8601ZuluString(),
            'createdAt' => $record->created_at,
        ];
    }
}
