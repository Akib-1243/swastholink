<?php

declare(strict_types=1);

namespace App\Modules\Finance\Coverage\Resources;

use App\Modules\Finance\Coverage\Models\InsuranceCoverage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A insurance coverage as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin InsuranceCoverage
 */
final class InsuranceCoverageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var InsuranceCoverage $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'patientId' => $record->patient_id,
            'insurerId' => $record->insurer_id,
            'planName' => $record->plan_name,
            'memberReference' => $record->member_reference_encrypted,
            'validFrom' => $record->valid_from?->toDateString(),
            'validUntil' => $record->valid_until?->toDateString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
