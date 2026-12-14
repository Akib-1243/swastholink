<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Resources;

use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin AuditEvent
 */
final class AuditEventResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AuditEvent $event */
        $event = $this->resource;

        return [
            'id' => $event->id,
            'category' => AuditAction::tryFrom($event->action)?->category(),
            'action' => $event->action,
            'targetType' => $event->target_type,
            'targetId' => $event->target_id,
            'outcome' => $event->outcome,
            'occurredAt' => $event->occurred_at->toIso8601ZuluString(),
            'reasonCode' => $event->reason_code,
        ];
    }
}
