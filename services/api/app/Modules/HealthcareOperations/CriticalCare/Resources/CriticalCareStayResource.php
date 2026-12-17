<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\CriticalCare\Resources;

use App\Modules\HealthcareOperations\CriticalCare\Models\CriticalCareStay;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin CriticalCareStay
 */
final class CriticalCareStayResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var CriticalCareStay $stay */
        $stay = $this->resource;

        return [
            'id' => $stay->id,
            'version' => $stay->version,
            'stayId' => $stay->stay_id,
            'wardId' => $stay->ward_id,
            'startedAt' => $stay->started_at?->toIso8601ZuluString(),
            'endedAt' => $stay->ended_at?->toIso8601ZuluString(),
            'ventilated' => $stay->ventilated,
            'status' => $stay->status->value,
            'createdAt' => $stay->created_at?->toIso8601ZuluString(),
        ];
    }
}
