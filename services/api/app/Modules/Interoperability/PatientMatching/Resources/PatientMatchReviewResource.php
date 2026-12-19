<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\PatientMatching\Resources;

use App\Modules\Interoperability\PatientMatching\Models\PatientMatchReview;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A patient match review as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin PatientMatchReview
 */
final class PatientMatchReviewResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var PatientMatchReview $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'externalSystemId' => $record->external_system_id,
            'externalKey' => $record->external_key_encrypted,
            'firstPatientId' => $record->first_patient_id,
            'candidatePatientId' => $record->candidate_patient_id,
            'matchReasons' => $record->match_reasons,
            'reviewerId' => $record->reviewer_id,
            'reviewedAt' => $record->reviewed_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
