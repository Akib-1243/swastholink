<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Resources;

use App\Modules\Platform\Audit\Models\AuditEvent;
use Illuminate\Http\Request;

/**
 * An audit event with the fields needed to trace it: its workspace and request.
 *
 * @mixin AuditEvent
 */
final class AuditLogResource extends AuditEventResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var AuditEvent $event */
        $event = $this->resource;

        return [...parent::toArray($request), 'workspaceId' => $event->workspace_id, 'correlationId' => $event->correlation_id];
    }
}
