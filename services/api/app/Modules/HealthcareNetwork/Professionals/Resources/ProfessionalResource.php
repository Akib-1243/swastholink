<?php

declare(strict_types=1);

namespace App\Modules\HealthcareNetwork\Professionals\Resources;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Professional
 */
final class ProfessionalResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Professional $professional */
        $professional = $this->resource;

        return [
            'id' => $professional->id,
            'publicName' => $professional->public_name,
            'slug' => $professional->slug,
            'professionCode' => $professional->profession_code,
            'publicationStatus' => $professional->publication_status,
            'bio' => $professional->bio,
            'qualificationsSummary' => $professional->qualifications_summary,
            'practiceSinceYear' => $professional->practice_since_year,
            'publicGender' => $professional->public_gender,
            'languages' => $professional->language_codes,
            'registrationPublic' => (bool) $professional->registration_public,
            'verified' => (bool) $professional->verified,
            'specialties' => $professional->specialties->map(fn (Specialty $specialty): array => [
                'id' => $specialty->id, 'code' => $specialty->code, 'name' => $specialty->name,
            ])->values()->all(),
            'isMine' => $professional->user_id === $request->user()?->getKey(),
            'version' => $professional->version,
        ];
    }
}
