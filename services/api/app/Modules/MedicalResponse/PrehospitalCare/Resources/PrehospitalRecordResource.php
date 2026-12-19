<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\PrehospitalCare\Resources;

use App\Modules\MedicalResponse\PrehospitalCare\Models\PrehospitalRecord;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A prehospital record as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin PrehospitalRecord
 */
final class PrehospitalRecordResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var PrehospitalRecord $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'recordId' => $record->record_id,
            'responseId' => $record->response_id,
            'authorId' => $record->author_id,
            'findings' => $record->findings,
            'treatment' => $record->treatment,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
