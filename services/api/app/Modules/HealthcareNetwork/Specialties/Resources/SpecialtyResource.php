<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Specialties\Resources;

use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Specialty
 */
final class SpecialtyResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Specialty $specialty */
        $specialty = $this->resource;

        return [
            'id' => $specialty->id,
            'code' => $specialty->code,
            'name' => $specialty->name,
            'slug' => $specialty->slug,
            'status' => $specialty->status,
            'description' => $specialty->description,
            'iconKey' => $specialty->icon_key,
            'commonProblems' => $specialty->commonProblems(),
            'position' => $specialty->position,
            'parentId' => $specialty->parent_id,
            'version' => $specialty->version,
        ];
    }
}
