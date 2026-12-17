<?php

declare(strict_types=1);

namespace App\Modules\HealthcareOperations\WardManagement\Resources;

use App\Modules\HealthcareOperations\WardManagement\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Ward
 */
final class WardResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Ward $ward */
        $ward = $this->resource;

        return [
            'id' => $ward->id,
            'version' => $ward->version,
            'facilityId' => $ward->facility_id,
            'departmentId' => $ward->department_id,
            'code' => $ward->code,
            'name' => $ward->name,
            'wardType' => $ward->ward_type,
            'genderRule' => $ward->gender_rule,
            'status' => $ward->status->value,
            'createdAt' => $ward->created_at?->toIso8601ZuluString(),
        ];
    }
}
