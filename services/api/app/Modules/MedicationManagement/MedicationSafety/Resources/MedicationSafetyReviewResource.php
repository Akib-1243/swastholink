<?php

declare(strict_types=1);

namespace App\Modules\MedicationManagement\MedicationSafety\Resources;

use App\Modules\CareDelivery\CareEpisodes\Resources\CareRecordResource;
use App\Modules\MedicationManagement\MedicationSafety\Models\MedicationSafetyReview;

final class MedicationSafetyReviewResource extends CareRecordResource
{
    protected function content(): array
    {
        /** @var MedicationSafetyReview $review */
        $review = $this->resource;

        return [
            'prescriptionId' => $review->prescription_id,
            'prescriptionItemId' => $review->prescription_item_id,
            'patientId' => $review->patientId(),
            'workspaceId' => $review->workspaceId(),
            'alertCode' => $review->alert_code,
            'severity' => $review->severity->value,
            'reviewerProfessionalId' => $review->reviewer?->professional?->id,
            'reviewedAt' => $review->reviewed_at?->toIso8601ZuluString(),
            'overrideReason' => $review->override_reason,
        ];
    }
}
