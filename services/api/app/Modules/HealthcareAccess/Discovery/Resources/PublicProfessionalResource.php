<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Resources;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

/**
 * @mixin Professional
 */
final class PublicProfessionalResource extends JsonResource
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
            'name' => $professional->public_name,
            'professionCode' => $professional->profession_code,
            'slug' => $professional->slug,
            'specialties' => $professional->specialties->map(fn (Specialty $specialty): array => [
                'slug' => $specialty->slug, 'name' => $specialty->name,
            ])->values()->all(),
            // Only published professionals reach this resource, and publishing needs a valid credential.
            'verified' => true,
            'nextAvailableAt' => $professional->next_available_at === null
                ? null
                : Carbon::parse((string) $professional->next_available_at)->utc()->toIso8601ZuluString(),
        ];
    }
}
