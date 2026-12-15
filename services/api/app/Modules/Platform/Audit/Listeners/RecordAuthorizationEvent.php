<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Listeners;

use App\Modules\Platform\Audit\Actions\RecordAuditEvent;
use App\Modules\Platform\Audit\DTOs\AuditEventData;
use App\Modules\Platform\Audit\Enums\AuditAction;
use App\Modules\Platform\Authorization\Events\BreakGlassAccessGranted;
use App\Modules\Platform\Authorization\Events\PermissionGranted;
use App\Modules\Platform\Authorization\Events\PermissionRevoked;

/** Runs inside the change's transaction: if the audit fails, the change is undone. */
final class RecordAuthorizationEvent
{
    public function __construct(private RecordAuditEvent $record) {}

    public function handle(PermissionGranted|PermissionRevoked|BreakGlassAccessGranted $event): void
    {
        $this->record->handle(match (true) {
            $event instanceof PermissionGranted => new AuditEventData(AuditAction::PermissionGrant, 'capability',
                $event->capability->id, reasonCode: 'administrative', roleCode: $event->role->code),
            $event instanceof PermissionRevoked => new AuditEventData(AuditAction::PermissionRevoke, 'capability',
                $event->capability->id, reasonCode: 'administrative', roleCode: $event->role->code),
            default => new AuditEventData(AuditAction::EmergencyAccessGrant, 'emergency_access', $event->access->id,
                actorUserId: $event->access->user_id, workspaceId: $event->access->workspace_id, reasonCode: 'emergency_care'),
        });
    }
}
