<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Consultations\Resources;

use App\Modules\CareDelivery\Consultations\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Consultation
 */
final class ConsultationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Consultation $consultation */
        $consultation = $this->resource;

        return [
            'id' => $consultation->id,
            'version' => $consultation->version,
            'patientId' => $consultation->patient_id,
            'appointmentId' => $consultation->appointment_id,
            'modality' => $consultation->modality,
            'status' => $consultation->status->value,
            'statusLabel' => $consultation->status->label(),
            'startsAt' => $consultation->starts_at->toIso8601ZuluString(),
            'endedAt' => $consultation->ended_at?->toIso8601ZuluString(),
            'summary' => $consultation->summary,
            'professional' => $consultation->professional === null ? null : [
                'id' => $consultation->professional->id,
                'name' => $consultation->professional->public_name,
            ],
        ];
    }
}
