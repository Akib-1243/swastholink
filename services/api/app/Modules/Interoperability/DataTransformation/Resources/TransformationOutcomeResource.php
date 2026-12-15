<?php

declare(strict_types=1);

namespace App\Modules\Interoperability\DataTransformation\Resources;

use App\Modules\Interoperability\DataTransformation\Models\TransformationOutcome;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin TransformationOutcome
 */
final class TransformationOutcomeResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var TransformationOutcome $outcome */
        $outcome = $this->resource;

        return [
            'id' => $outcome->id,
            'exchangeId' => $outcome->exchange_id,
            'attempt' => $outcome->attempt,
            'resourceType' => $outcome->resource_type,
            'externalId' => $outcome->external_id,
            'status' => $outcome->status,
            'errorCode' => $outcome->error_code?->value,
            'mappingVersion' => $outcome->mapping_version,
            // Opening this record still needs the patient's consent.
            'recordId' => $outcome->record_id,
        ];
    }
}
