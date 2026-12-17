<?php

declare(strict_types=1);

namespace App\Modules\CareDelivery\Telehealth\Resources;

use App\Modules\CareDelivery\Telehealth\Models\TelehealthSession;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin TelehealthSession
 */
final class TelehealthSessionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var TelehealthSession $session */
        $session = $this->resource;

        return [
            'id' => $session->id,
            'version' => $session->version,
            'consultationId' => $session->consultation_id,
            'providerKey' => $session->provider_key,
            'status' => $session->status->value,
            'startsAt' => $session->starts_at?->toIso8601ZuluString(),
            'endsAt' => $session->ends_at?->toIso8601ZuluString(),
            'recordingAllowed' => $session->recording_allowed,
            'createdAt' => $session->created_at?->toIso8601ZuluString(),
            'updatedAt' => $session->updated_at?->toIso8601ZuluString(),
        ];
    }
}
