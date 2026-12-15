<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Actions;

use App\Modules\Platform\Audit\Contracts\AuditLogger;
use App\Modules\Platform\Audit\DTOs\AuditEventData;
use App\Modules\Platform\Audit\Models\AuditEvent;

/**
 * Record an event announced by another module, for listeners that have no request of their own.
 *
 * Time, request and network details always come from the server, never from the announcer.
 */
final class RecordAuditEvent
{
    public function __construct(private AuditLogger $audit) {}

    public function handle(AuditEventData $event): AuditEvent
    {
        return $this->audit->record(request(), $event->action->value, $event->targetType, $event->targetId, $event->outcome,
            $event->actorUserId, $event->workspaceId, $event->reasonCode, $event->roleCode);
    }
}
