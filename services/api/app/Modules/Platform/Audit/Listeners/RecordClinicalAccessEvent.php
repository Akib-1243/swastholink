<?php

declare(strict_types=1);

namespace App\Modules\Platform\Audit\Listeners;

use App\Modules\Platform\Audit\Actions\RecordAuditEvent;
use App\Modules\Platform\Audit\Contracts\ClinicalAccessEvent;
use App\Modules\Platform\Audit\DTOs\AuditEventData;
use App\Modules\Platform\Audit\Enums\AuditAction;

final class RecordClinicalAccessEvent
{
    public function __construct(private RecordAuditEvent $record) {}

    public function handle(ClinicalAccessEvent $event): void
    {
        $this->record->handle(new AuditEventData(AuditAction::ClinicalRecordAccess, 'clinical_record', $event->recordId(),
            $event->outcome(), $event->actorUserId(), $event->workspaceId()));
    }
}
