<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\OrganizationTypes\Resources;

use App\Modules\HealthcareNetwork\OrganizationTypes\Models\OrganizationType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin OrganizationType
 */
final class OrganizationTypeResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var OrganizationType $type */
        $type = $this->resource;

        return [
            'id' => $type->id,
            'code' => $type->code,
            'name' => $type->name,
            'slug' => $type->slug,
            'status' => $type->status,
            'version' => $type->version,
        ];
    }
}
