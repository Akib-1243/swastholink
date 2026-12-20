<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Listeners;

use App\Modules\Clinical\PatientRecords\Events\ClinicalRecordSigned;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use App\Modules\Platform\Audit\Actions\RecordAuditEvent;
use App\Modules\Platform\Audit\DTOs\AuditEventData;
use App\Modules\Platform\Audit\Enums\AuditAction;

/**
 * Writes the provenance trail for a signed record: who signed which record
 * version, in which workspace, and when — through the append-only audit log.
 *
 * The signature row itself keeps the content hash; this listener adds the
 * durable `clinical.record.sign` audit event for the same signature.
 */
final class RecordClinicalProvenance
{
    public function __construct(private RecordAuditEvent $record) {}

    public function handle(ClinicalRecordSigned $event): void
    {
        $signature = $event->signature;
        $record = PatientRecord::query()->findOrFail($signature->record_id);

        $this->record->handle(new AuditEventData(AuditAction::ClinicalRecordSign, 'clinical_record', $record->id,
            actorUserId: $signature->signed_by, workspaceId: $record->workspace_id));
    }
}
