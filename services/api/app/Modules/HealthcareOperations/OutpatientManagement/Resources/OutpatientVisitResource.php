<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\OutpatientManagement\Resources;

use App\Modules\HealthcareOperations\OutpatientManagement\Models\OutpatientVisit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin OutpatientVisit
 */
final class OutpatientVisitResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var OutpatientVisit $visit */
        $visit = $this->resource;

        return [
            'id' => $visit->id,
            'version' => $visit->version,
            'encounterId' => $visit->encounter_id,
            'departmentId' => $visit->department_id,
            'queueTicketId' => $visit->queue_ticket_id,
            'disposition' => $visit->disposition,
            'status' => $visit->status->value,
            'createdAt' => $visit->created_at?->toIso8601ZuluString(),
        ];
    }
}
