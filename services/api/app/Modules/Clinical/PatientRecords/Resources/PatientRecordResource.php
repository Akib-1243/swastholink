<?php

declare(strict_types=1);

namespace App\Modules\Clinical\PatientRecords\Resources;

use App\Modules\Clinical\PatientRecords\Models\ClinicalRecordAmendment;
use App\Modules\Clinical\PatientRecords\Models\PatientRecord;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin PatientRecord
 */
final class PatientRecordResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var PatientRecord $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'patientId' => $record->patient_id,
            'recordKind' => $record->record_kind->value,
            'status' => $record->status->value,
            'sourceKind' => $record->source_kind,
            // Null when it was written here.
            'source' => $record->source === null ? null : [
                'system' => $record->source->system?->name,
                'resourceType' => $record->source->resource_type,
                'externalId' => $record->source->external_id,
                'importedAt' => $record->source->imported_at->toIso8601ZuluString(),
            ],
            'eventAt' => $record->event_at->toIso8601ZuluString(),
            'recordedAt' => $record->recorded_at->toIso8601ZuluString(),
            'workspace' => ['id' => $record->workspace_id, 'name' => $record->workspace?->name],
            'author' => $record->author === null ? null : ['name' => $record->author->professional->public_name ?? $record->author->name],
            'version' => $record->version,
            'hasContent' => $record->has_content,
            'amendments' => $this->whenLoaded('amendments', fn (): array => $record->amendments->map(fn (ClinicalRecordAmendment $amendment): array => [
                'reasonCode' => $amendment->reason_code,
                'previousEventAt' => $amendment->previous_event_at->toIso8601ZuluString(),
                'previousStatus' => $amendment->previous_status,
                'previousContent' => $amendment->previous_content,
                'amendedAt' => $amendment->amended_at->toIso8601ZuluString(),
                'amendedBy' => $amendment->author->professional->public_name ?? $amendment->author?->name,
            ])->values()->all()),
        ];
    }
}
