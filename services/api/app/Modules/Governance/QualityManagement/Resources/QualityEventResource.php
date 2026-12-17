<?php

declare(strict_types=1);

namespace App\Modules\Governance\QualityManagement\Resources;

use App\Modules\Governance\QualityManagement\Models\QualityEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin QualityEvent
 */
final class QualityEventResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var QualityEvent $event */
        $event = $this->resource;

        return [
            'id' => $event->id,
            'version' => $event->version,
            'workspaceId' => $event->workspace_id,
            'category' => $event->category,
            'title' => $event->title,
            'details' => $event->details,
            'occurredAt' => $event->occurred_at?->toIso8601ZuluString(),
            'status' => $event->status->value,
            'createdAt' => $event->created_at?->toIso8601ZuluString(),
        ];
    }
}
