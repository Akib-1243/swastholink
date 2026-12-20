<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Resources;

use App\Modules\HealthcareNetwork\Professionals\Models\Professional;
use App\Modules\HealthcareNetwork\Specialties\Models\Specialty;
use App\Shared\ValueObjects\Money;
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
        /** @var list<array{place: ?array<string, ?string>, visitMode: string, feeMinor: ?int, followUpFeeMinor: ?int, currency: string}> $plans */
        $plans = $professional->getAttribute('public_practices') ?? [];
        $practices = collect($plans)->map(fn (array $plan): array => [
            'place' => $plan['place'],
            'visitMode' => $plan['visitMode'],
            'fee' => $plan['feeMinor'] === null ? null : Money::fromMinor($plan['feeMinor'], $plan['currency'])->jsonSerialize(),
            'followUpFee' => ($plan['followUpFeeMinor'] ?? null) === null ? null : Money::fromMinor($plan['followUpFeeMinor'], $plan['currency'])->jsonSerialize(),
        ]);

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
            // Everything below is optional: a professional who has not filled in a
            // profile still appears in search, just without these.
            'bio' => $professional->bio,
            'qualificationsSummary' => $professional->qualifications_summary,
            'practiceSinceYear' => $professional->practice_since_year,
            // Empty unless the professional chose to publish it, so a visitor cannot
            // infer gender from a blank field being absent.
            'publicGender' => $professional->public_gender,
            // Selected by the discovery query, so a list of professionals costs no
            // extra query per row.
            'photoUrl' => $professional->photo_version === null
                ? null
                : '/api/v1/media/'.$professional->photo_media_id.'?v='.$professional->photo_version,
            'languages' => $professional->language_codes,
            // The lowest published fee, so a card can say "from".
            'feeFrom' => $practices->pluck('fee')->filter()->first(),
            'visitModes' => $practices->pluck('visitMode')->unique()->sort()->values()->all(),
            'practices' => $practices->all(),
        ];
    }
}
