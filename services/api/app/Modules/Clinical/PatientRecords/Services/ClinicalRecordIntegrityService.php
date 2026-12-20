<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Services;

use App\Modules\Clinical\PatientRecords\Models\PatientRecord;

/**
 * A deterministic fingerprint of a clinical record at one version.
 *
 * The same record state always hashes to the same value; any change to the
 * record's identity, timing, status, version or loaded content changes it.
 */
final class ClinicalRecordIntegrityService
{
    public function hash(PatientRecord $record): string
    {
        $payload = [
            'id' => $record->id,
            'patientId' => $record->patient_id,
            'workspaceId' => $record->workspace_id,
            'recordKind' => $record->record_kind->value,
            'authoredBy' => $record->authored_by,
            'sourceKind' => $record->source_kind,
            'eventAt' => $record->event_at?->toIso8601ZuluString(),
            'recordedAt' => $record->recorded_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
        ];

        if ($record->content !== null) {
            $payload['content'] = $record->content;
        }

        return hash('sha256', json_encode($payload, JSON_THROW_ON_ERROR));
    }
}
