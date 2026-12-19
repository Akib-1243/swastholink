<?php

declare(strict_types=1);

namespace App\Modules\MedicalResponse\ResponseRequests\Resources;

use App\Modules\MedicalResponse\ResponseRequests\Models\ResponseRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A response request as the API returns it. Hashes and secrets are never returned.
 *
 * @mixin ResponseRequest
 */
final class ResponseRequestResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ResponseRequest $record */
        $record = $this->resource;

        return [
            'id' => $record->id,
            'patientId' => $record->patient_id,
            'requesterId' => $record->requester_id,
            'requestNumber' => $record->request_number,
            'callbackPhone' => $record->callback_phone_encrypted,
            'locationText' => $record->location_text_encrypted,
            'areaId' => $record->area_id,
            'latitude' => $record->latitude,
            'longitude' => $record->longitude,
            'accuracyM' => $record->accuracy_m,
            'situationText' => $record->situation_text_encrypted,
            'requestedAt' => $record->requested_at?->toIso8601ZuluString(),
            'cancelledAt' => $record->cancelled_at?->toIso8601ZuluString(),
            'status' => $record->status->value,
            'version' => $record->version,
            'createdAt' => $record->created_at,
            'updatedAt' => $record->updated_at,
        ];
    }
}
