<?php

declare(strict_types=1);

namespace App\Modules\SharedServices\Webhooks\Resources;

use App\Modules\SharedServices\Webhooks\Models\WebhookSubscription;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A webhook subscription as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin WebhookSubscription
 */
final class WebhookSubscriptionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var WebhookSubscription $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'connectionId' => $record->connection_id,
            'eventType' => $record->event_type,
            'targetUrl' => $record->target_url,
            'status' => $record->status->value,
            'secretRotatedAt' => $record->secret_rotated_at?->toIso8601ZuluString(),
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
