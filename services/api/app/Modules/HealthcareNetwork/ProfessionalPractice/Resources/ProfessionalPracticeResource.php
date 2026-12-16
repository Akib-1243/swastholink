<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\ProfessionalPractice\Resources;

use App\Modules\HealthcareNetwork\ProfessionalPractice\Models\ProfessionalAffiliation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ProfessionalAffiliation
 */
final class ProfessionalPracticeResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ProfessionalAffiliation $affiliation */
        $affiliation = $this->resource;

        return [
            'id' => $affiliation->id,
            'professional' => ['id' => $affiliation->professional_id, 'name' => $affiliation->professional?->public_name],
            'workspace' => ['id' => $affiliation->workspace_id, 'name' => $affiliation->workspace?->name],
            'facility' => $affiliation->facility_id === null ? null : ['id' => $affiliation->facility_id, 'name' => $affiliation->facility?->name],
            'department' => $affiliation->department_id === null ? null : ['id' => $affiliation->department_id, 'name' => $affiliation->department?->name],
            'affiliationType' => $affiliation->affiliation_type->value,
            'status' => $affiliation->status->value,
            'startsOn' => $affiliation->starts_on?->toDateString(),
            'endsOn' => $affiliation->ends_on?->toDateString(),
            'version' => $affiliation->version,
        ];
    }
}
