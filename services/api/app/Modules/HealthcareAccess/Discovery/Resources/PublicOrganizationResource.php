<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\Discovery\Resources;

use App\Modules\HealthcareNetwork\HealthcareFacilities\Models\HealthcareFacility;
use App\Modules\HealthcareNetwork\HealthcareOrganizations\Models\HealthcareOrganization;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

/**
 * @mixin HealthcareOrganization
 */
final class PublicOrganizationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var HealthcareOrganization $organization */
        $organization = $this->resource;
        /** @var array{float, float}|null $point */
        $point = $organization->getAttribute('visitor_point');
        $now = now('Asia/Dhaka');
        $places = $organization->facilities->map(fn (HealthcareFacility $facility): array => [
            'name' => $facility->name,
            'city' => $facility->city,
            'district' => $facility->district,
            'address' => $facility->address,
            'phone' => $facility->phone,
            'openingHours' => $facility->opening_hours ?? [],
            'open24Hours' => (bool) $facility->open_24_hours,
            'openNow' => $this->isOpen($facility, $now),
            'latitude' => $facility->latitude === null ? null : (float) $facility->latitude,
            'longitude' => $facility->longitude === null ? null : (float) $facility->longitude,
            'distanceKm' => $this->distanceKm($facility, $point),
        ])->values();

        return [
            'id' => $organization->id,
            'name' => $organization->organization?->name,
            'organizationType' => $organization->organization_type,
            'slug' => $organization->organization?->slug,
            'summary' => $organization->summary,
            // Selected by the discovery query; a picture that is not published has no URL.
            'logoUrl' => $organization->logo_version === null
                ? null : '/api/v1/media/'.$organization->logo_media_id.'?v='.$organization->logo_version,
            'coverUrl' => $organization->cover_version === null
                ? null : '/api/v1/media/'.$organization->cover_media_id.'?v='.$organization->cover_version,
            'emergency' => $organization->getAttribute('emergency_flag') !== null,
            'departments' => $organization->getAttribute('public_departments') ?? [],
            'openNow' => $places->contains(fn (array $place): bool => $place['openNow']),
            // Only when the visitor sent their point; the closest place counts.
            'distanceKm' => $places->pluck('distanceKm')->filter(fn (?float $km): bool => $km !== null)->min(),
            'facilities' => $places->all(),
        ];
    }

    private function isOpen(HealthcareFacility $facility, Carbon $now): bool
    {
        if ($facility->open_24_hours) {
            return true;
        }
        $time = $now->format('H:i');

        return collect($facility->opening_hours ?? [])->contains(fn (mixed $window): bool => is_array($window)
            && (int) ($window['weekday'] ?? -1) === $now->dayOfWeek
            && ($window['opens'] ?? '') <= $time && $time < ($window['closes'] ?? ''));
    }

    /**
     * Great-circle distance in kilometres, rounded to one decimal.
     *
     * @param  array{float, float}|null  $point
     */
    private function distanceKm(HealthcareFacility $facility, ?array $point): ?float
    {
        if ($point === null || $facility->latitude === null || $facility->longitude === null) {
            return null;
        }
        [$lat1, $lng1, $lat2, $lng2] = array_map('deg2rad', [$point[0], $point[1], (float) $facility->latitude, (float) $facility->longitude]);
        $a = sin(($lat2 - $lat1) / 2) ** 2 + cos($lat1) * cos($lat2) * sin(($lng2 - $lng1) / 2) ** 2;

        return round(6371 * 2 * asin(min(1.0, sqrt($a))), 1);
    }
}
