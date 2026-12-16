<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationReconciliation\Resources;

use App\Modules\Clinical\PatientRecords\Resources\ClinicalEntryResource;
use App\Modules\MedicationManagement\MedicationReconciliation\Models\MedicationReconciliation;
use App\Modules\MedicationManagement\MedicationReconciliation\Models\MedicationReconciliationItem;

final class MedicationReconciliationResource extends ClinicalEntryResource
{
    public function content(): array
    {
        /** @var MedicationReconciliation $review */
        $review = $this->resource;

        return [
            'encounterId' => $review->encounter_id,
            'reviewerProfessionalId' => $review->reviewer_id,
            'point' => $review->point->value,
            'status' => $review->status->value,
            'reconciledAt' => $review->reconciled_at?->toIso8601ZuluString(),
            'items' => $review->items->map(fn (MedicationReconciliationItem $item): array => [
                'id' => $item->id,
                'prescriptionItemId' => $item->prescription_item_id,
                'medicationName' => $item->medication_name,
                'doseText' => $item->dose_text,
                'source' => $item->source,
                'decision' => $item->decision,
                'reason' => $item->reason,
            ])->all(),
        ];
    }
}
