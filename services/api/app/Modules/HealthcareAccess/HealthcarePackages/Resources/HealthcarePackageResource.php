<?php

declare(strict_types=1);

namespace App\Modules\HealthcareAccess\HealthcarePackages\Resources;

use App\Modules\HealthcareAccess\HealthcarePackages\Models\HealthcarePackage;
use App\Modules\HealthcareAccess\HealthcarePackages\Models\PackageItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin HealthcarePackage
 */
final class HealthcarePackageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var HealthcarePackage $package */
        $package = $this->resource;

        return [
            ...self::publicDetails($package),
            'workspaceId' => $package->workspace_id,
            'publicationStatus' => $package->publication_status,
            'version' => $package->version,
        ];
    }

    /**
     * What anyone may read. Public discovery returns only this.
     *
     * @return array<string, mixed>
     */
    public static function publicDetails(HealthcarePackage $package): array
    {
        $organization = $package->workspace?->organization;
        $professional = $organization === null ? $package->workspace?->owner?->professional : null;

        return [
            'id' => $package->id,
            'name' => $package->name,
            'slug' => $package->slug,
            'price' => $package->price()?->jsonSerialize(),
            'provider' => [
                'kind' => $organization === null ? 'professional' : 'organization',
                'name' => $organization->name ?? $professional?->public_name,
                'type' => $organization === null ? $professional?->profession_code : $organization->healthcareOrganization?->organization_type,
                'slug' => $organization->slug ?? $professional?->slug,
            ],
            'items' => $package->items->map(fn (PackageItem $item): array => [
                'kind' => $item->service_id === null ? 'test' : 'service',
                'id' => $item->service_id ?? $item->test_id,
                'name' => $item->service->name ?? $item->test?->name,
                'quantity' => $item->quantity,
            ])->values()->all(),
        ];
    }
}
