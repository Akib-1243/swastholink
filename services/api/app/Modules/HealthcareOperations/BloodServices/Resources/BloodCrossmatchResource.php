<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\BloodServices\Resources;

use App\Modules\HealthcareOperations\BloodServices\Models\BloodCrossmatch;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BloodCrossmatch
 */
final class BloodCrossmatchResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var BloodCrossmatch $crossmatch */
        $crossmatch = $this->resource;

        return [
            'id' => $crossmatch->id,
            'version' => $crossmatch->version,
            'requestId' => $crossmatch->request_id,
            'unitId' => $crossmatch->unit_id,
            'testedBy' => $crossmatch->tested_by,
            'result' => $crossmatch->result,
            'testedAt' => $crossmatch->tested_at?->toIso8601ZuluString(),
            'reservedUntil' => $crossmatch->reserved_until?->toIso8601ZuluString(),
            'issuedAt' => $crossmatch->issued_at?->toIso8601ZuluString(),
            'issuedBy' => $crossmatch->issued_by,
            'emergencyReleaseReason' => $crossmatch->emergency_release_reason,
            'status' => $crossmatch->status->value,
            'createdAt' => $crossmatch->created_at?->toIso8601ZuluString(),
        ];
    }
}
